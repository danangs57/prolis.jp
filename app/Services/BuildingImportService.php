<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\Http;
use App\Enums\PrefTypeEnum;
use Spatie\PdfToText\Pdf;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use ZipArchive;

/**
 * 建物の各種インポート・データ生成処理サービス
 */
class BuildingImportService
{

    // 各カラムの意味（インデックス -> 日本語カラム名）
    // 0 => "物件名"
    // 1 => "号室"
    // 2 => "㎡数"
    // 3 => "所有者"
    // 4 => "自宅番号"
    // 5 => "勤務先"
    // 6 => "勤務先番号"
    // 7 => "勤務先メモ"
    // 8 => "メモ"
    // 9 => "本人携帯"
    // 10 => "所有者住所"
    // 11 => "物件住所"
    // 12 => "最寄駅"
    // 13 => "築年数"
    // 14 => "戸数"
    // 15 => "規模"
    // 16 => "構造"

    /**
     * 住所文字列から郵便番号・都道府県名・市区町村名を取得する
     * Google Maps Geocoding APIを用いる。失敗時は自前抽出
     *
     * @param string $address
     * @return array|null
     */
    public static function get_address_info($address)
    {
        // 空のときはnull返却
        if (!$address || trim($address) === '') {
            return null;
        }

        // Google APIキー（.envから取得）、APIエンドポイントURL
        $apiKey = env('GOOGLE_MAPS_API_KEY'); // .envに設定
        $url = 'https://maps.googleapis.com/maps/api/geocode/json';

        // APIリクエスト送信
        $response = Http::withOptions([
            'handler' => \GuzzleHttp\HandlerStack::create(new \GuzzleHttp\Handler\StreamHandler()),
        ])->get($url, [
            'address'  => $address,
            'key'      => $apiKey,
            'language' => 'ja',
        ]);
        $data = $response->json();

        // 住所情報をパース
        if (!empty($data['results'][0])) {
            $components = $data['results'][0]['address_components'];

            $postal = null;      // 郵便番号
            $prefecture = null;  // 都道府県名
            $city = null;        // 市区町村名

            // 各コンポーネントをループして情報抽出
            foreach ($components as $comp) {
                if (in_array('postal_code', $comp['types'])) {
                    $postal = $comp['long_name'];
                }
                if (in_array('administrative_area_level_1', $comp['types'])) {
                    $prefecture = $comp['long_name'];
                }
                if (in_array('locality', $comp['types'])) {
                    $city = $comp['long_name'];
                }
            }

            // 抽出結果返却
            return [
                'postal' => $postal,
                'prefecture' => $prefecture,
                'city' => $city,
            ];
        }

        // Geocoding失敗時は都道府県抽出だけ自前
        return self::detectPrefectureFromAddress($address);
    }

    /**
     * 手動で住所文字列から都道府県を検出する（Google API失敗時用）
     *
     * @param string|null $address
     * @return array|null
     */
    protected static function detectPrefectureFromAddress(?string $address): ?array
    {
        if (!$address) {
            return null;
        }

        // Enum全ての都道府県名ラベルで前方一致検出
        foreach (PrefTypeEnum::cases() as $pref) {
            $label = $pref->label();
            if ($label && mb_strpos($address, $label) !== false) {
                return [
                    'postal' => null,
                    'prefecture' => $label,
                    'city' => null,
                ];
            }
        }

        // 見つからなければnull
        return null;
    }

    /**
     * 住所文字列の先頭から都道府県部分を削除する
     *
     * @param string|null $address
     * @param string|null $prefecture
     * @return string|null
     */
    public static function stripPrefectureFromAddress(?string $address, ?string $prefecture): ?string
    {
        // どちらか空ならそのまま返す
        if (!$address || !$prefecture) {
            return $address;
        }

        // 先頭の全角・半角空白除去
        $trimmedAddress = ltrim($address);
        // 正規表現で都道府県名（先頭）+空白を除去
        $pattern = '/^' . preg_quote($prefecture, '/') . '[\s　]*/u';
        $stripped = preg_replace($pattern, '', $trimmedAddress);

        // preg_replaceの返却値考慮
        return $stripped === null ? $trimmedAddress : ltrim($stripped);
    }

    /**
     * 都道府県名から対応するEnum値（都道府県typeId）を取得
     *
     * @param string|null $prefecture
     * @return int
     */
    public static function resolvePrefectureTypeId(?string $prefecture): int
    {
        // PrefTypeEnum::search_label()で変換（無効値はOTHER）
        return $prefecture
            ? PrefTypeEnum::search_label($prefecture) ?? PrefTypeEnum::OTHER->value
            : PrefTypeEnum::OTHER->value;
    }

    /**
     * importファイル（Excel等）読込・全行分データ抽出
     *
     * @param string $file ファイルパス（ストレージ等）
     * @return array
     */
    public static function read_import_file($file)
    {
        // メモリ不足対策：上限アップ
        ini_set('memory_limit', '1024M');

        // スプレッドシートをIOFactoryで読み込み
        // 書式情報を無視してデータのみ読み込む（メモリ節約）
        $reader = IOFactory::createReaderForFile($file);
        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($file);

        $worksheet = $spreadsheet->getActiveSheet();

        $rows = [];

        // 行ごとにループ
        try {
            foreach ($worksheet->getRowIterator() as $rowIndex => $row) {
                $cells = [];
                // 各セルをループ
                foreach ($row->getCellIterator() as $cell) {
                    $value = $cell->getValue();

                    // リッチテキストだった場合はプレーンに
                    if ($value instanceof \PhpOffice\PhpSpreadsheet\RichText\RichText) {
                        $value = $value->getPlainText();
                    }

                    $cells[] = $value;
                }
                $rows[] = $cells;
            }
        } catch (\Throwable $th) {
        }
        return $rows;
    }

    /**
     * 日本語のカラム名を英語のキーに変換するマッピング配列
     * 例: ['物件名' => 'building_name', ...]
     */
    public static $column_jp_to_en = [
        '物件名' => 'building_name',
        '号室' => 'room_number',
        '㎡数' => 'area',
        '所有者' => 'owner_name',
        '自宅番号' => 'home_phone_number',
        '勤務先' => 'employer_name',
        '勤務先番号' => 'employer_phone_number',
        'メモ' => 'free_note',
        '本人携帯' => 'mobile_phone_number',
        '所有者住所' => 'owner_address',
        '物件住所' => 'building_address',
        '最寄駅' => 'nearest_station',
        '築年数' => 'built_date',
        '総戸数' => 'unit_count',
        '規模' => 'floor_count',
        '構造' => 'structure',
        'URL1' => 'brochure_file_path',
        '共有名義人1' => 'co_owner1_name',
        '共有名義人1番号' => 'co_owner1_phone',
        '共有名義人1住所' => 'co_owner1_address',
        '共有名義人2' => 'co_owner2_name',
        '共有名義人2番号' => 'co_owner2_phone',
        '共有名義人2住所' => 'co_owner2_address',
        '共有名義人3' => 'co_owner3_name',
        '共有名義人3番号' => 'co_owner3_phone',
        '共有名義人3住所' => 'co_owner3_address',
    ];

    /**
     * 日本語カラム名を英語キーに変換する
     *
     * @param string $jp
     * @return string|null
     */
    public static function convert_column_jp_to_en($jp)
    {
        // マッピングになければnull返す
        return static::$column_jp_to_en[$jp] ?? null;
    }


    /**
     * 1行のデータ配列（日本語カラム名）を英語キー配列に変換する
     * キーは要素インデックス
     *
     * @param array $row
     * @return array
     */
    public static function format_row_to_en($row)
    {
        $result = [];
        foreach ($row as $i => $value) {
            $en = BuildingImportService::convert_column_jp_to_en($value);
            if ($en) {
                $result[$i] = $en;
                // $result[$en] = $value; // 必要により有効化
            }
        }
        return $result;
    }


    /**
     * アップロードされた取り込みファイル一覧を一時保存し
     * 次工程で使うためのペイロードを生成
     *
     * @param UploadedFile[] $uploadedFiles PDF等のアップロードファイルリスト
     * @param UploadedFile|null $excelFile Excelファイル（1件まで許容可）
     * @param string|null $folderName 元のフォルダ名
     * @return array|null ペイロード
     */
    public static function prepare_import_files_payload(array $uploadedFiles, ?UploadedFile $excelFile, ?string $folderName): ?array
    {
        // null混じりを除去し再index
        $uploadedFiles = array_values(array_filter($uploadedFiles));
        if (count($uploadedFiles) === 0) {
            return null;
        }

        // 保存先Diskと一時ディレクトリ用パス生成
        $disk = Storage::disk('public');
        $tempDir = 'building_imports/tmp/' . Str::uuid()->toString();

        // 一時ディレクトリがなければ作成
        if (!$disk->exists($tempDir)) {
            $disk->makeDirectory($tempDir);
        }

        // ペイロードのベース
        $payload = [
            'temp_dir' => $tempDir,
            'folder_name' => $folderName,
            'excel' => null,
            'zip' => null,
        ];

        // Excelファイルも保存する場合
        if ($excelFile) {
            // 拡張子取得（小文字）
            $extension = strtolower($excelFile->getClientOriginalExtension());
            // 一意名付け
            $storedName = 'excel_' . Str::uuid()->toString() . ($extension ? '.' . $extension : '');
            $relativePath = $tempDir . '/' . $storedName;
            // 絶対パス解決
            $fullPath = $disk->path($relativePath);

            // ディレクトリ作成とファイルコピー
            File::ensureDirectoryExists(dirname($fullPath));
            File::copy($excelFile->getRealPath(), $fullPath);

            // 配列格納
            $payload['excel'] = [
                'original_name' => $excelFile->getClientOriginalName(),
                'stored_path' => $relativePath,
                'file_size' => $excelFile->getSize(),
                'mime_type' => $excelFile->getMimeType(),
            ];
        }

        // Excel以外のファイル（PDF等）をzip用に抽出
        $filesForZip = array_filter($uploadedFiles, function (UploadedFile $file) use ($excelFile) {
            // Excelfileでなければtrue
            return !$excelFile || $file->getPathname() !== $excelFile->getPathname();
        });

        // 圧縮ファイル作成
        if (count($filesForZip) > 0) {
            $zipStoredName = 'folder_' . Str::uuid()->toString() . '.zip';
            $zipRelativePath = $tempDir . '/' . $zipStoredName;
            $zipFullPath = $disk->path($zipRelativePath);

            File::ensureDirectoryExists(dirname($zipFullPath));

            $zip = new ZipArchive();
            // zip新規作成・上書き（OPEN失敗は処理しない）
            if ($zip->open($zipFullPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
                foreach ($filesForZip as $file) {
                    // ファイル名（オリジナル or パス名）
                    $entryName = $file->getClientOriginalName() ?: basename($file->getPathname());
                    $zip->addFile($file->getRealPath(), $entryName);
                }
                $zip->close();

                // zipファイル情報もペイロードに
                $payload['zip'] = [
                    'original_name' => ($folderName ?: 'import_files') . '.zip',
                    'stored_path' => $zipRelativePath,
                    'file_size' => file_exists($zipFullPath) ? filesize($zipFullPath) : null,
                ];
            }
        }

        return $payload;
    }


    /**
     * PDFファイル配列から取込用データを生成
     * building（建物）・building_room（部屋ごと）・共有名義人配列を生成
     *
     * @param UploadedFile[] $pdfFiles
     * @param string $folder_name フォルダ名（ビル名ベースになる）
     * @return array [create_data, share_owners]
     */
    public static function create_data_from_pdf_files(array $pdfFiles, string $folder_name): array
    {
        $building_name = $folder_name;

        // 共有名義人マーカー配列（最大10人まで）
        $share_owners = [];
        for ($i = 1; $i <= 10; $i++) {
            $share_owners[$i] = false;
        }

        // building, building_roomの枠配列
        $create_data = [
            'building' => [
                'name' => null,
                'postal_code' => null,
                'prefecture_type_id' => null,
                'address1' => null,
                'nearest_station' => null,
                'built_date' => null,
                'unit_count' => null,
                'floor_count' => null,
                'structure' => null,
            ],
            'building_room' => [],
        ];

        $index = 0;
        // 各PDFファイルを処理
        foreach ($pdfFiles as $pdfFile) {
            try {
                // レイアウト考慮でPDF->テキスト
                $text = Pdf::getText($pdfFile->getRealPath(), null, ['layout']);
            } catch (\Throwable $th) {
                // エラー時はスキップ
                continue;
            }
            if (!$text) {
                continue;
            }

            // PDFテキストから各種情報抽出
            $parsed = static::parse_building_register($text);
            $buildingAddress = $parsed['building_address'] ?? null;
            $roomNumber = $parsed['room_number'] ?? null;
            $owners = $parsed['owners'] ?? [];

            // building未セットなら一度だけ入力（最初のaddressで）
            if (!$create_data['building']['name'] && $buildingAddress) {
                $addressInfo = static::get_address_info($buildingAddress);
                $create_data['building'] = [
                    'name' => $building_name,
                    'postal_code' => $addressInfo['postal'] ?? null,
                    'prefecture_type_id' => static::resolvePrefectureTypeId($addressInfo['prefecture'] ?? null),
                    'address1' => $buildingAddress,
                    'nearest_station' => null,
                    'built_date' => null,
                    'unit_count' => null,
                    'floor_count' => null,
                    'structure' => null,
                ];
            }

            // 所有者分割
            $mainOwner = array_shift($owners);

            // ビル名未設定対応
            $roomBuildingName = $buildingAddress
                ?: ($create_data['building']['name'] ?: '未設定');

            // building_roomの基本情報
            $create_data['building_room'][$index]['data'] = [
                'building_name' => $building_name,
                'room_number' => mb_convert_kana($roomNumber, 'a'), // 半角化
                'area' => null,
                'free_note' => null,
            ];

            // 所有者情報
            $addressInfo = static::get_address_info($mainOwner['address']);
            $create_data['building_room'][$index]['owner'] = [
                'name' => $mainOwner['name'] ?? null,
                'postal_code' => $addressInfo['postal'] ?? null,
                'prefecture_type_id' => static::resolvePrefectureTypeId($addressInfo['prefecture'] ?? null),
                'address1' => $mainOwner['address'] ?? null,
                'home_phone_number' => null,
                'mobile_phone_number' => null,
                'employer_name' => null,
                'employer_phone_number' => null,
                'employer_memo' => null,
            ];

            // 共有名義人欄
            foreach ($owners as $ownerIndex => $ownerData) {
                $shareIndex = $ownerIndex + 1;
                // 11人目以降は無視
                if ($shareIndex > 10) {
                    continue;
                }
                $share_owners[$shareIndex] = true; // 共有名義人が存在
                $addressInfo = static::get_address_info($ownerData['address']);

                $create_data['building_room'][$index]['share_owners'][$shareIndex] = [
                    'name' => $ownerData['name'] ?? null,
                    'postal_code' => $addressInfo['postal'] ?? null,
                    'prefecture_type_id' => static::resolvePrefectureTypeId($addressInfo['prefecture'] ?? null),
                    'address1' => $ownerData['address'] ?? null,
                    'mobile_phone_number' => null,
                ];
            }

            $index++;
        }

        // ビル名未設定の場合は「未設定」とする
        if (!$create_data['building']['name']) {
            $create_data['building']['name'] = '未設定';
        }

        return [$create_data, $share_owners];
    }


    /**
     * 建物登記簿（pdfから抽出したテキスト）を解析
     * 建物住所・号室（部屋番号）・所有者一覧（複数ある場合あり）を取得
     *
     * @param string $text PDFから抜き出したテキスト
     * @return array パース結果（[building_address_line, building_address, room_number, owners]）
     */
    public static function parse_building_register(string $text): array
    {
        // 改行区切りで全行リスト化
        $lines = preg_split('/\r\n|\n|\r/u', $text);

        $buildingAddressLine = null;
        // 「所有者一覧表」が入る行からビル住所部取得（そこが見出し行）
        foreach ($lines as $line) {
            if (mb_strpos($line, '所有者一覧表') !== false) {
                $buildingAddressLine = trim(preg_replace('/所有者一覧表.*$/u', '', $line));
                break;
            }
        }

        $buildingAddress = $buildingAddressLine; // 初期は同じ
        $roomNumber = null;

        // 建物住所に「号室」表現（ハイフン等）があればそれ以降（右端）が部屋番号
        if ($buildingAddressLine) {
            foreach (['－', '-'] as $delimiter) {
                $pos = mb_strrpos($buildingAddressLine, $delimiter);
                if ($pos !== false) {
                    $roomNumber = trim(mb_substr($buildingAddressLine, $pos + 1));
                    $buildingAddress = trim(mb_substr($buildingAddressLine, 0, $pos));
                    break;
                }
            }
        }

        $owners = [];
        $parsingOwners = false;   // 所有者一覧パート突入フラグ
        $currentOwner = null;     // 現在処理中の所有者

        foreach ($lines as $line) {
            // 所有者一覧行の開始検出（住、氏どちらも含む行が所有者一覧表）
            if (!$parsingOwners) {
                if (mb_strpos($line, '住') !== false && mb_strpos($line, '氏') !== false) {
                    $parsingOwners = true;
                }
                continue;
            }

            // ┗・┠は区切り→そのタイミングで所有者追加
            if (mb_strpos($line, '┗') !== false) {
                if ($currentOwner) {
                    if (isset($currentOwner['address'])) {
                        $currentOwner['address'] = trim($currentOwner['address']);
                    }
                    $owners[] = $currentOwner;
                    $currentOwner = null;
                }
                break;
            }

            // ┠区切り行
            if (mb_strpos($line, '┠') !== false) {
                if ($currentOwner) {
                    if (isset($currentOwner['address'])) {
                        $currentOwner['address'] = trim($currentOwner['address']);
                    }
                    $owners[] = $currentOwner;
                    $currentOwner = null;
                }
                continue;
            }

            // 所有者データ行は「┃」必須。なければ無視
            if (mb_strpos($line, '┃') === false) {
                continue;
            }

            // 「│」で列分割。真ん中（持分）がない場合もある
            $columns = preg_split('/│/u', $line);
            if (!$columns) {
                continue;
            }

            // 左カラム = 住所 （先頭の┃除去）
            $addressPart = trim(str_replace('┃', '', $columns[0] ?? ''));
            // 氏名カラム = 3列目 or 2列目
            if (isset($columns[2])) {
                $namePart = trim(str_replace('┃', '', $columns[2]));
            } elseif (isset($columns[1])) {
                $namePart = trim(str_replace('┃', '', $columns[1]));
            } else {
                $namePart = '';
            }

            // 住所が空でなければ（複数回に分割された住所の可能性も含む）
            if ($addressPart !== '') {
                $addressPart = preg_replace('/\s+/u', '', $addressPart); // 住所内空白除去
                if (!$currentOwner) {
                    // 最初なら新規配列
                    $currentOwner = ['address' => $addressPart, 'name' => ''];
                } else {
                    // 追記
                    if (isset($currentOwner['address'])) {
                        $currentOwner['address'] .= $addressPart;
                    } else {
                        $currentOwner['address'] = $addressPart;
                    }
                }
            }

            // 氏名も空でなければセット
            if ($namePart !== '') {
                $namePart = preg_replace('/\s+/u', '', $namePart); // 空白除去
                if (!$currentOwner) {
                    $currentOwner = ['address' => '', 'name' => $namePart];
                } else {
                    $currentOwner['name'] = $namePart; // 上書き
                }
            }
        }

        // 最後に溜まっていた所有者を追加
        if ($currentOwner) {
            if (isset($currentOwner['address'])) {
                $currentOwner['address'] = trim($currentOwner['address']);
            }
            $owners[] = $currentOwner;
        }

        // まとめて返す
        return [
            'building_address_line' => $buildingAddressLine,
            'building_address' => $buildingAddress,
            'room_number' => $roomNumber,
            'owners' => $owners,
        ];
    }
}
