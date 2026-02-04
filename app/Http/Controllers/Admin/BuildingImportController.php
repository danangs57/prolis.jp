<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\BuildingRoomService;
use App\Http\Requests\Managements\BuildingRoom\UpsertRequest;
use App\Services\BuildingService;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\Http;
use App\Services\OwnerService;
use App\Services\BuildingRoomOwnerService;
use App\Services\BuildingImportService;
use App\Services\BuildingImportFileService;
use App\Services\BuildingOwnerExportService;
use App\Services\BuildingRoomMemoService;
use App\Models\BuildingRoomMemo;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class BuildingImportController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            /** @var \App\Models\Admin|null $adminUser */
            $adminUser = Auth::guard('admin')->user();
            // 物件取り込みはマスター管理者とサブ管理者のみに許可
            if (!$adminUser || !$adminUser->canBuildingImport()) {
                return redirect()->route('admin.dashboard')->with('error', '権限がありません');
            }

            return $next($request);
        });
    }

    /**
     * 物件インポート画面の表示
     */
    public function index()
    {
        // 管理画面の物件インポートページビューを返す
        return view('admin.building_import.index');
    }

    /**
     * アップロードされたファイルから建物・所有者情報を取り込み、プレビュー画面を表示
     */
    public function import(Request $request)
    {
        // 大きいファイルや処理時間用に設定変更（50分 → 30分に短縮）
        ini_set('max_execution_time', 1800);
        ini_set('memory_limit', '512M');

        return \ModelHelper::handle_action(null, function () use ($request) {
            // ファイル選択チェック
            if (!$request->hasFile('import_files')) {
                return redirect()->route('admin.building_import.index')->with('error', 'ファイルが選択されていません');
            }

            $folder_name = $request->input('import_folder_name');

            // ファイルアップロードを配列で取得
            $uploaded_files = $request->file('import_files');
            if (!is_array($uploaded_files)) {
                $uploaded_files = [$uploaded_files];
            }
            // 空要素など除去
            $uploaded_files = array_values(array_filter($uploaded_files));

            if (count($uploaded_files) === 0) {
                return redirect()->route('admin.building_import.index')->with('error', 'ファイルが選択されていません');
            }

            // Excelファイルか判定する拡張子リスト
            $excel_extensions = ['xlsx', 'xls', 'csv'];
            $excel_file = null;
            // アップロードファイル群からExcelファイルを探す
            foreach ($uploaded_files as $uploaded_file) {
                $extension = strtolower($uploaded_file->getClientOriginalExtension());
                if (in_array($extension, $excel_extensions, true)) {
                    $excel_file = $uploaded_file;
                    break;
                }
            }

            // アップロードファイル情報をpayloadとして保存するため前処理
            $import_files_payload_array = BuildingImportService::prepare_import_files_payload($uploaded_files, $excel_file, $folder_name);
            // → base64エンコードして画面側へ渡す
            $imported_files_payload = $import_files_payload_array ? base64_encode(json_encode($import_files_payload_array, JSON_UNESCAPED_UNICODE)) : null;

            // ExcelファイルがなければPDFを探してそちらで処理
            if (!$excel_file) {
                // PDFファイルの抽出
                $pdf_files = array_filter($uploaded_files, function ($uploaded_file) {
                    return strtolower($uploaded_file->getClientOriginalExtension()) === 'pdf';
                });

                if (count($pdf_files) === 0) {
                    // PDFもなければエラー
                    return redirect()->route('admin.building_import.index')->with('error', '読み取り可能なファイルが見つかりませんでした');
                }

                // PDF解析し、建物・所有者配列を作成
                [$create_data, $share_owners] = BuildingImportService::create_data_from_pdf_files($pdf_files, $folder_name);
                // 所有者が一人もいない等エラー
                if (empty($create_data['building_room'] ?? [])) {
                    return redirect()->route('admin.building_import.index')->with('error', 'PDFから情報を取得できませんでした');
                }

                // プレビュー画面を表示
                return view('admin.building_import.result', compact('create_data', 'share_owners', 'folder_name', 'imported_files_payload'));
            }

            // Excelの場合
            $file = $excel_file->getPathname();

            // サービスでExcel/CSVファイル読み込み（各行配列で返る）
            $rows = BuildingImportService::read_import_file($file);

            $is_loop = false;    // データ部分の判定フラグ
            $building_name = null; // 最初の物件名
            $header = [];        // ヘッダー情報

            // 共有名義者カウンタ: 最大10名
            $share_owners = [];
            for ($i = 1; $i <= 10; $i++) {
                $share_owners[$i] = false;
            }
            // 取り込み結果初期化
            $create_data = [];
            // 各行ループ
            foreach ($rows as $index => $row) {
                // ヘッダー行の特定: 0列目が「物件名」かつ3列目（所有者名？）が「所有者」含む場合
                if ($row[0] == '物件名' && strpos($row[3], '所有者') !== false) {
                    $is_loop = true;
                    // サービスで日本語→英語キー変換
                    $header = BuildingImportService::format_row_to_en($row);
                    continue;
                }

                // ヘッダーより後のデータのみ対象
                if (!$is_loop) continue;

                // 主要カラムすべて空→スキップ
                $is_data = false;
                foreach ($row as $key => $value) {
                    if ($key > 16) continue; // 最大16列まで
                    $value = trim($value);
                    if ($value) $is_data = true;
                }
                if (!$is_data) continue;

                // キーを日本語→英語で変換した連想配列に整形
                $formatted_row = [];
                foreach ($row as $key => $value) {
                    foreach ($header as $key_header => $value_header) {
                        if ($key == $key_header) {
                            $formatted_row[$value_header] = $value;
                        }
                    }
                }

                // 無効物件判定: 物件名にNGワードがあったらスキップ
                $ng_words = ['売却済み', '当社成約'];
                if (in_array($formatted_row['building_name'], $ng_words)) continue;

                // 物件情報登録（1行目のみ）
                if (!$building_name) {
                    $building_name = $formatted_row['building_name'];

                    // 住所→郵便番号/都道府県等リゾルブ
                    $buildingAddress = $formatted_row['building_address'] ?? null;
                    $postal_code_and_pref = BuildingImportService::get_address_info($buildingAddress);

                    // 築年数の正規化（Excel日付変換含む）
                    $rawBuiltDate = $formatted_row['built_date'] ?? null;
                    $normalizedBuiltDate = null;
                    if ($rawBuiltDate !== null && $rawBuiltDate !== '') {
                        if (is_numeric($rawBuiltDate)) {
                            try {
                                // Excelシリアル値→日付
                                $normalizedBuiltDate = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($rawBuiltDate)->format('Y-m-d');
                            } catch (\Throwable $th) {
                                $normalizedBuiltDate = $rawBuiltDate;
                            }
                        } else {
                            $normalizedBuiltDate = $rawBuiltDate;
                        }
                    }

                    // 物件情報格納
                    $create_data['building'] = [
                        'name' => $formatted_row['building_name'] ?? null,
                        'postal_code' => $postal_code_and_pref['postal'] ?? null,
                        'prefecture_type_id' => BuildingImportService::resolvePrefectureTypeId($postal_code_and_pref['prefecture'] ?? null),
                        'address1' => BuildingImportService::stripPrefectureFromAddress($buildingAddress, $postal_code_and_pref['prefecture'] ?? null),
                        'nearest_station' => $formatted_row['nearest_station'] ?? null,
                        'built_date' => $normalizedBuiltDate,
                        'unit_count' => $formatted_row['unit_count'] ?? null,
                        'floor_count' => $formatted_row['floor_count'] ?? null,
                        'structure' => $formatted_row['structure'] ?? null,
                    ];
                }

                // 所有者住所→郵便番号/都道府県等リゾルブ
                $ownerAddress = $formatted_row['owner_address'] ?? null;
                $postal_code_and_pref = BuildingImportService::get_address_info($ownerAddress);
                // 所有者情報格納
                $create_data['building_room'][$index]['owner'] = [
                    'name' => $formatted_row['owner_name'] ?? null,
                    'postal_code' => $postal_code_and_pref['postal'] ?? null,
                    'prefecture_type_id' => BuildingImportService::resolvePrefectureTypeId($postal_code_and_pref['prefecture'] ?? null),
                    'address1' => BuildingImportService::stripPrefectureFromAddress($ownerAddress, $postal_code_and_pref['prefecture'] ?? null),
                    'home_phone_number' => $formatted_row['home_phone_number'] ?? null,
                    'mobile_phone_number' => $formatted_row['mobile_phone_number'] ?? null,
                    'employer_name' => $formatted_row['employer_name'] ?? null,
                    'employer_phone_number' => $formatted_row['employer_phone_number'] ?? null,
                ];

                // 部屋固有情報格納
                $create_data['building_room'][$index]['data'] = [
                    'building_name' => $formatted_row['building_name'] ?? null,
                    'room_number' => $formatted_row['room_number'] ?? null,
                    'area' => $formatted_row['area'] ?? null,
                    'free_note' => $formatted_row['free_note'] ?? null,
                ];

                // 共有名義者情報判定・格納（最大5名分）
                for ($i = 1; $i <= 5; $i++) {
                    // co_owner{i}_nameキーが存在すれば
                    if ($formatted_row['co_owner' . $i . '_name'] ?? null) {
                        $share_owners[$i] = true;
                        $coOwnerAddress = $formatted_row['co_owner' . $i . '_address'] ?? null;
                        $postal_code_and_pref = BuildingImportService::get_address_info($coOwnerAddress);
                        $create_data['building_room'][$index]['share_owners'][$i] = [
                            'name' => $formatted_row['co_owner' . $i . '_name'] ?? null,
                            'postal_code' => $postal_code_and_pref['postal'] ?? null,
                            'prefecture_type_id' => BuildingImportService::resolvePrefectureTypeId($postal_code_and_pref['prefecture'] ?? null),
                            'address1' => BuildingImportService::stripPrefectureFromAddress($coOwnerAddress, $postal_code_and_pref['prefecture'] ?? null),
                            'home_phone_number' => $formatted_row['co_owner' . $i . '_phone'] ?? null,
                        ];
                    }
                }
            }

            if (empty($create_data['building_room'] ?? [])) {
                return redirect()->route('admin.building_import.index')->with('error', '登録できる物件/部屋がありません');
            }

            // 文字数上限チェック（メモ欄を除く／100文字超でNG）
            $maxLen = 100;
            $checkLength = fn($value) => is_string($value) && mb_strlen($value) > $maxLen;

            $hasTooLong =
                $checkLength($create_data['building']['name'] ?? null) ||
                collect($create_data['building_room'])->contains(function ($room) use ($checkLength) {
                    $dataTargets = [
                        $room['data']['building_name'] ?? null,
                        $room['data']['room_number'] ?? null,
                        $room['data']['area'] ?? null,
                    ];
                    $ownerTargets = [
                        $room['owner']['name'] ?? null,
                        $room['owner']['postal_code'] ?? null,
                        $room['owner']['address1'] ?? null,
                        $room['owner']['home_phone_number'] ?? null,
                        $room['owner']['mobile_phone_number'] ?? null,
                        $room['owner']['employer_name'] ?? null,
                        $room['owner']['employer_phone_number'] ?? null,
                    ];
                    $shareTargets = collect($room['share_owners'] ?? [])
                        ->flatMap(fn($share) => [
                            $share['name'] ?? null,
                            $share['postal_code'] ?? null,
                            $share['address1'] ?? null,
                            $share['home_phone_number'] ?? null,
                            $share['employer_name'] ?? null,
                            $share['employer_phone_number'] ?? null,
                        ])
                        ->all();

                    $values = array_merge($dataTargets, $ownerTargets, $shareTargets);
                    foreach ($values as $v) {
                        if ($checkLength($v)) {
                            return true;
                        }
                    }
                    return false;
                });

            if ($hasTooLong) {
                return redirect()->route('admin.building_import.index')->with('error', '取り込みするファイルになんらかの問題があります');
            }

            // プレビュー画面を表示
            return view('admin.building_import.result', compact('create_data', 'share_owners', 'folder_name', 'imported_files_payload'));
        });
    }

    /**
     * プレビュー画面で決定された内容をDB登録
     */
    public function store(Request $request)
    {
        return \ModelHelper::handle_action(null, function () use ($request) {
            // POSTデータ全取得
            $post_data = $request->all();
            $adminUser = Auth::guard('admin')->user();
            // インポートファイル情報ペイロード取得＆一時外す
            $imported_files_payload = $post_data['imported_files_payload'] ?? null;
            unset($post_data['imported_files_payload']);
            // データをデコード
            $import_files_data = $this->decodeImportFilesPayload($imported_files_payload);

            // 建物有無チェック→なければ新規作成
            $building = BuildingService::get_data(null, [
                'name' => $post_data['building']['name'],
                'address1' => $post_data['building']['address1'],
            ]);
            if (!$building) {
                $building = BuildingService::create_data($post_data['building']);
            }

            // 部屋ごとにループ
            foreach ($post_data['building_room'] as $building_room_post_data) {
                // 未チェック（is_register=false）行はスキップ
                if (!($building_room_post_data['is_register'] ?? false)) continue;

                // 建物IDをセット
                $building_room_post_data['data']['building_id'] = $building->id;

                // オーナーと共有オーナーまとめて処理
                $register_owners = [];
                $register_owners[] = $building_room_post_data['owner'];
                foreach ($building_room_post_data['share_owners'] ?? [] as $share_owner) {
                    $register_owners[] = $share_owner;
                }
                // 事前に全オーナーを作成/取得しておく
                $resolvedOwners = collect();
                foreach ($register_owners as $register_owner_index => $register_owner) {
                    $owner = OwnerService::get_data(null, [
                        'name' => $register_owner['name'],
                        'address1' => $register_owner['address1'],
                    ]);
                    if (!$owner) {
                        $register_owner['name'] = $register_owner['name'] ? $register_owner['name'] : '不明';
                        $owner = OwnerService::create_data($register_owner);
                    } else {
                        OwnerService::update_data($owner->id, $register_owner);
                        $owner = OwnerService::get_data($owner->id);
                    }
                    $resolvedOwners->push($owner);
                }

                $mainOwnerId = optional($resolvedOwners->first())->id;

                // 部屋存在確認（なければ新規、それ以外は更新）
                $building_room = BuildingRoomService::get_data(null, [
                    'building_id' => $building->id,
                    'room_number' => $building_room_post_data['data']['room_number'],
                ]);

                if (!$building_room) {
                    $roomCreateData = $building_room_post_data['data'];
                    $roomCreateData['owner_id'] = $mainOwnerId;
                    $building_room = BuildingRoomService::create_data($roomCreateData);

                    $freeNoteContent = trim((string) ($roomCreateData['free_note'] ?? ''));
                    if ($freeNoteContent !== '' && $adminUser) {
                        $hasSameMemo = BuildingRoomMemo::query()
                            ->where('building_room_id', $building_room->id)
                            ->where('memo_content', $freeNoteContent)
                            ->exists();

                        if (!$hasSameMemo) {
                            BuildingRoomMemoService::create_data([
                                'building_room_id' => $building_room->id,
                                'admin_id' => $adminUser->id,
                                'memo_content' => "Excel備考欄からの転記\n" . $freeNoteContent,
                            ], [], false);
                        }
                    }
                } else {
                    $update_room_data = $building_room_post_data['data'];
                    $update_room_data['owner_id'] = $mainOwnerId;
                    // 備考が「空文字」ならDB更新禁止（nullになるの防止）
                    if (($update_room_data['free_note'] ?? '') === '') {
                        unset($update_room_data['free_note']);
                    }
                    BuildingRoomService::update_data($building_room->id, $update_room_data);
                    // 更新後取得し直し
                    $building_room = BuildingRoomService::get_data($building_room->id);
                }

                BuildingRoomOwnerService::archive_current_by_building_room($building_room->id);

                foreach ($resolvedOwners as $register_owner_index => $owner) {
                    // 建物部屋-所有者の紐付けレコード（中間テーブル）作成
                    BuildingRoomOwnerService::create_data(
                        [
                            'building_room_id' => $building_room->id,
                            'owner_id' => $owner->id,
                            'is_main_owner' => $register_owner_index == 0,
                        ],
                        [],
                        false // 取り込み時は担当者を自動設定しない
                    );
                    // メイン所有者はbuilding_room側にもセット
                    if ($register_owner_index == 0) {
                        $building_room->owner_id = $owner->id;
                        $building_room->save();
                    }
                }
            }

            // インポートファイル情報を物件に紐づけて保存
            if ($import_files_data) {
                $this->persistImportFilesForBuilding($building->id, $import_files_data);
            }
            // 完了後、物件・所有者一覧画面へリダイレクト
            return redirect()->route('admin.building_room.index')->with('success', '物件・所有者情報を登録しました');
        });
    }

    /**
     * 一時プレビュー状態のインポートデータをExcelとしてダウンロード
     */
    public function previewDownload(Request $request)
    {
        $payload = $request->all();
        // ペイロードからエクスポート用データをサービスで生成
        $prepared = BuildingOwnerExportService::prepareFromImportPayload($payload);

        if (empty($prepared['rows'])) {
            return back()->with('error', 'ダウンロード対象のデータがありません');
        }

        // ファイル名生成（ビル名入り、日付付き）
        $baseName = $payload['building']['name'] ?? 'building_import_preview';
        $safeName = preg_replace('/[\\\\\/\:\*\?\"<>\|]/', '_', $baseName);
        $fileName = $safeName . '_' . now()->format('Ymd') . '.xlsx';

        // サービスでストリームレスポンス返却
        return BuildingOwnerExportService::stream($prepared, $fileName);
    }

    /**
     * base64エンコードされたインポートファイル情報を復元
     *
     * @param string|null $payload
     * @return array|null
     */
    private function decodeImportFilesPayload(?string $payload): ?array
    {
        if (!$payload) {
            return null;
        }

        // base64デコード
        $decoded = base64_decode($payload, true);
        if ($decoded === false) {
            return null;
        }

        // JSONパース
        $data = json_decode($decoded, true);

        return is_array($data) ? $data : null;
    }

    /**
     * 実際の物件IDにひも付いて、アップロード一時ファイルを管理パスに移動＆DBへ記録
     *
     * @param int $buildingId
     * @param array $payload
     * @return void
     */
    private function persistImportFilesForBuilding(int $buildingId, array $payload): void
    {
        $disk = Storage::disk('public');
        $targetDir = 'building_imports/building_' . $buildingId;

        // 物件IDディレクトリなければ作成
        if (!$disk->exists($targetDir)) {
            $disk->makeDirectory($targetDir);
        }

        // Excelファイルの処理
        if (!empty($payload['excel']['stored_path']) && $disk->exists($payload['excel']['stored_path'])) {
            $newPath = $this->moveFileWithinDisk(
                $disk,
                $payload['excel']['stored_path'],
                $targetDir,
                $payload['excel']['original_name'] ?? 'import_excel',
                'excel'
            );

            if ($newPath) {
                BuildingImportFileService::create_data([
                    'building_id' => $buildingId,
                    'file_name' => $payload['excel']['original_name'] ?? basename($newPath),
                    'stored_file_path' => $newPath,
                    'file_type' => 'excel',
                    'folder_name' => $payload['folder_name'] ?? null,
                    'file_size' => $disk->exists($newPath) ? $disk->size($newPath) : ($payload['excel']['file_size'] ?? null),
                ]);
            }
        }

        // ZIP(フォルダ)ファイルの処理
        if (!empty($payload['zip']['stored_path']) && $disk->exists($payload['zip']['stored_path'])) {
            $newPath = $this->moveFileWithinDisk(
                $disk,
                $payload['zip']['stored_path'],
                $targetDir,
                $payload['zip']['original_name'] ?? 'import_folder.zip',
                'folder'
            );

            if ($newPath) {
                BuildingImportFileService::create_data([
                    'building_id' => $buildingId,
                    'file_name' => $payload['zip']['original_name'] ?? basename($newPath),
                    'stored_file_path' => $newPath,
                    'file_type' => 'zip',
                    'folder_name' => $payload['folder_name'] ?? null,
                    'file_size' => $disk->exists($newPath) ? $disk->size($newPath) : ($payload['zip']['file_size'] ?? null),
                ]);
            }
        }

        // 一時ディレクトリの掃除
        $this->cleanupTempDirectory($disk, $payload['temp_dir'] ?? null);
    }

    /**
     * Storage Disk内でファイル移動し、新パスを返す
     *
     * @param FilesystemAdapter $disk
     * @param string $source
     * @param string $targetDir
     * @param string $originalName
     * @param string $prefix
     * @return string|null
     */
    private function moveFileWithinDisk(
        FilesystemAdapter $disk,
        string $source,
        string $targetDir,
        string $originalName,
        string $prefix
    ): ?string {
        // 移動元存在確認
        if (!$disk->exists($source)) {
            return null;
        }

        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
        $extension = $extension ? '.' . $extension : '';

        // 重複回避のためUUIDファイル名で保存
        do {
            $fileName = $prefix . '_' . Str::uuid()->toString() . $extension;
            $destination = rtrim($targetDir, '/') . '/' . $fileName;
        } while ($disk->exists($destination));

        if (!$disk->exists($targetDir)) {
            $disk->makeDirectory($targetDir);
        }

        // Storage::move→boolなので成功時新パスを返す
        return $disk->move($source, $destination) ? $destination : null;
    }

    /**
     * 一時ディレクトリの削除
     *
     * @param FilesystemAdapter $disk
     * @param string|null $tempDir
     * @return void
     */
    private function cleanupTempDirectory(FilesystemAdapter $disk, ?string $tempDir): void
    {
        if (!$tempDir || !$disk->exists($tempDir)) {
            return;
        }

        $disk->deleteDirectory($tempDir);
    }

    /**
     * PDFテスト用: サンプルPDFをテキスト抽出してパースしプレビュー
     */
    public function pdf_get()
    {
        $pdfPath = public_path('sample_2.pdf');
        $binPath = '/usr/bin/pdftotext';

        // PDFが無ければ404
        if (!file_exists($pdfPath)) {
            abort(404, 'PDF file not found');
        }

        // pdftotextのバイナリ存在チェック（なければnull）
        if (!file_exists($binPath)) {
            $binPath = null;
        }

        // PDFからテキスト抽出 → サービスで内容解析
        $text = Pdf::getText($pdfPath, $binPath, ['layout']);
        $parsed[] = BuildingImportService::parse_building_register($text);

        $create_data = [];
        // 共有名義者配列（最大10名分）
        for ($i = 1; $i <= 10; $i++) {
            $share_owners[$i] = false;
        }

        // パース済みデータを整形
        foreach ($parsed as $index => $parsed_data) {
            // 物件基本情報（一度だけ）
            if (!$index) {
                $buildingAddress = $parsed_data['building_address'] ?? null;
                $postal_code_and_pref = BuildingImportService::get_address_info($buildingAddress);
                $create_data['building'] = [
                    'name' => $parsed_data['building_name'] ?? null,
                    'postal_code' => $postal_code_and_pref['postal'] ?? null,
                    'prefecture_type_id' => BuildingImportService::resolvePrefectureTypeId($postal_code_and_pref['prefecture'] ?? null),
                    'address1' => BuildingImportService::stripPrefectureFromAddress($buildingAddress, $postal_code_and_pref['prefecture'] ?? null),
                ];
            }
            // 部屋データ
            $create_data['building_room'][$index]['data'] = [
                'building_name' => $parsed_data['building_name'] ?? null,
                'room_number' => $parsed_data['room_number'] ?? null,
            ];

            // 所有者毎ループ
            foreach ($parsed_data['owners'] as $owner_index => $owner) {
                $ownerAddress = $owner['address'] ?? null;
                $postal_code_and_pref = BuildingImportService::get_address_info($ownerAddress);
                $owner_data = [
                    'name' => $owner['name'] ?? null,
                    'postal_code' => $postal_code_and_pref['postal'] ?? null,
                    'prefecture_type_id' => BuildingImportService::resolvePrefectureTypeId($postal_code_and_pref['prefecture'] ?? null),
                    'address1' => BuildingImportService::stripPrefectureFromAddress($ownerAddress, $postal_code_and_pref['prefecture'] ?? null),
                ];
                // 先頭: 所有者, 2名目以降: 共有名義者
                if (!$owner_index) {
                    $create_data['building_room'][$index]['owner'] = $owner_data;
                } else {
                    $share_owners[$owner_index] = true;
                    $create_data['building_room'][$index]['share_owners'][$owner_index] = $owner_data;
                }
            }
        }

        // プレビュー画面表示
        return view('admin.building_import.result', compact('create_data', 'share_owners'));
    }
}
