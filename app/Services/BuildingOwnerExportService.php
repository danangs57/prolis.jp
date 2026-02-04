<?php

namespace App\Services;

use App\Enums\PrefTypeEnum;
use App\Models\Building;
use App\Models\Owner;
use Illuminate\Support\Arr;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

class BuildingOwnerExportService
{
    /**
     * スプレッドシートをダウンロードストリームとして返す
     * @param  array{rows: array<int, array<int, string>>, max_share_owner_count: int}  $prepared
     */
    public static function stream(array $prepared, string $fileName)
    {
        // スプレッドシート作成
        $spreadsheet = self::buildSpreadsheet(
            $prepared['rows'] ?? [],
            $prepared['max_share_owner_count'] ?? 0
        );

        // Xlsx Writerを使用して出力
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

        // ストリームダウンロードを返す
        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * 建物モデルからエクスポート用配列を作成
     * @return array{rows: array<int, array<int, string>>, max_share_owner_count: int}
     */
    public static function prepareFromBuildingModel(Building $building): array
    {
        // 関連モデルを一括で取得（N+1解消）
        $building->loadMissing(
            'building_rooms.owner',
            'building_rooms.owners.owner',
            'building_rooms.building_room_memos_order_by_id_desc'
        );

        // 建物のメタ情報を配列化
        $buildingMeta = [
            'id' => $building->id,
            'name' => $building->name,
            'postal_code' => $building->postal_code,
            'prefecture_type_id' => $building->prefecture_type_id,
            'prefecture_type_label' => $building->prefecture_type_label ?? self::resolvePrefectureLabel($building->prefecture_type_id),
            'address1' => $building->address1,
            'address2' => $building->address2,
            'nearest_station' => $building->nearest_station,
            'built_date' => $building->built_date,
            'unit_count' => $building->unit_count,
            'floor_count' => $building->floor_count,
            'structure' => $building->structure,
            'brochure_file_path' => $building->brochure_file_path,
        ];

        // 各部屋について情報を整理
        $rooms = [];
        foreach ($building->building_rooms as $room) {
            $rooms[] = [
                'room_number' => $room->room_number, // 部屋番号
                'area' => $room->area . "㎡", // 面積（単位つき）
                'free_note' => $room->free_note, // 備考
                'owner' => self::normalizeOwnerModel($room->owner), // 所有者
                'memo_entries' => $room->building_room_memos_order_by_id_desc ?? collect(), // メモ
                // 共有名義人（主所有者除く）
                'share_owners' => $room->owners
                    ->where('owner_id', '!=', $room->owner_id)
                    ->values()
                    ->map(function ($relation) {
                        return self::normalizeOwnerModel($relation->owner);
                    })
                    ->toArray(),
            ];
        }

        // テーブル行データへ整形
        return self::buildRows($buildingMeta, $rooms);
    }

    /**
     * 複数のBuildingRoomコレクションからエクスポート配列を生成
     * @param  iterable<\App\Models\BuildingRoom>  $buildingRooms
     * @return array{rows: array<int, array<int, string>>, max_share_owner_count: int}
     */
    public static function prepareFromBuildingRooms(iterable $buildingRooms): array
    {
        // 空要素は除外
        $roomsCollection = collect($buildingRooms)->filter();
        if ($roomsCollection->isEmpty()) {
            return [
                'rows' => [],
                'max_share_owner_count' => 0,
            ];
        }

        // 各ルームで関連モデルをロード
        $roomsCollection->each(function ($room) {
            if ($room instanceof \App\Models\BuildingRoom) {
                $room->loadMissing(
                    'building',
                    'owner',
                    'owners.owner',
                    'building_room_memos_order_by_id_desc'
                );
            }
        });

        $rows = [];
        $maxShareOwners = 0;

        // building_idごとにグループ化
        $roomsCollection
            ->groupBy('building_id')
            ->each(function ($rooms) use (&$rows, &$maxShareOwners) {
                $firstRoom = $rooms->first();
                $building = $firstRoom?->building;
                if (!$building) {
                    return; // 建物情報がない場合は無視
                }

                // 建物メタデータ配列化
                $buildingMeta = [
                    'id' => $building->id,
                    'name' => $building->name,
                    'postal_code' => $building->postal_code,
                    'prefecture_type_id' => $building->prefecture_type_id,
                    'prefecture_type_label' => $building->prefecture_type_label ?? self::resolvePrefectureLabel($building->prefecture_type_id),
                    'address1' => $building->address1,
                    'address2' => $building->address2,
                    'nearest_station' => $building->nearest_station,
                    'built_date' => $building->built_date,
                    'unit_count' => $building->unit_count,
                    'floor_count' => $building->floor_count,
                    'structure' => $building->structure,
                    'brochure_file_path' => $building->brochure_file_path,
                ];

                // 各部屋についてペイロード化
                $roomPayload = $rooms->map(function ($room) {
                    // 共有名義人リスト作成（自分以外のowners）
                    $shareOwners = $room->owners
                        ? $room->owners
                        ->where('owner_id', '!=', $room->owner_id)
                        ->values()
                        ->map(function ($relation) {
                            return self::normalizeOwnerModel($relation->owner);
                        })
                        ->filter()
                        ->toArray()
                        : [];

                    return [
                        'room_number' => $room->room_number,
                        'area' => $room->area,
                        'free_note' => $room->free_note,
                        'owner' => self::normalizeOwnerModel($room->owner),
                        'memo_entries' => $room->building_room_memos_order_by_id_desc ?? collect(),
                        'share_owners' => $shareOwners,
                    ];
                })->toArray();

                // 行データ整形
                $prepared = self::buildRows($buildingMeta, $roomPayload);
                $rows = array_merge($rows, $prepared['rows']);
                $maxShareOwners = max($maxShareOwners, $prepared['max_share_owner_count']); // 最大数を記録
            });

        return [
            'rows' => $rows,
            'max_share_owner_count' => $maxShareOwners,
        ];
    }

    /**
     * インポート用APIペイロードからエクスポート配列を作成
     * @param  array<string, mixed>  $payload
     * @return array{rows: array<int, array<int, string>>, max_share_owner_count: int}
     */
    public static function prepareFromImportPayload(array $payload): array
    {
        // 建物の情報を抽出
        $buildingData = $payload['building'] ?? [];

        $buildingMeta = [
            'id' => null,
            'name' => $buildingData['name'] ?? '',
            'postal_code' => $buildingData['postal_code'] ?? '',
            'prefecture_type_id' => $buildingData['prefecture_type_id'] ?? null,
            'prefecture_type_label' => self::resolvePrefectureLabel($buildingData['prefecture_type_id'] ?? null),
            'address1' => $buildingData['address1'] ?? '',
            'address2' => $buildingData['address2'] ?? '',
            'nearest_station' => $buildingData['nearest_station'] ?? '',
            'built_date' => $buildingData['built_date'] ?? '',
            'unit_count' => $buildingData['unit_count'] ?? '',
            'floor_count' => $buildingData['floor_count'] ?? '',
            'structure' => $buildingData['structure'] ?? '',
            'brochure_file_path' => $buildingData['brochure_file_path'] ?? '',
        ];

        $rooms = [];
        // 各部屋要素を変換
        foreach ($payload['building_room'] ?? [] as $roomEntry) {
            if (empty($roomEntry['is_register'])) {
                continue; // is_registerが無効ならスキップ
            }

            // 共有名義人の整形とデータ判定
            $shareOwners = collect($roomEntry['share_owners'] ?? [])
                ->sortKeys()
                ->map(function ($shareOwner) {
                    return self::normalizeOwnerArray($shareOwner ?? []);
                })
                ->filter(function ($owner) {
                    return self::ownerHasData($owner);
                })
                ->values()
                ->toArray();

            $rooms[] = [
                'room_number' => Arr::get($roomEntry, 'data.room_number'),
                'area' => Arr::get($roomEntry, 'data.area'),
                'free_note' => Arr::get($roomEntry, 'data.free_note'),
                'owner' => self::normalizeOwnerArray($roomEntry['owner'] ?? []),
                'memo_entries' => [],
                'share_owners' => $shareOwners,
            ];
        }

        return self::buildRows($buildingMeta, $rooms);
    }

    /**
     * 行データを生成し最大共有名義人数も算出
     * @param  array<string, mixed>  $buildingMeta
     * @param  array<int, array<string, mixed>>  $rooms
     * @return array{rows: array<int, array<int, string>>, max_share_owner_count: int}
     */
    protected static function buildRows(array $buildingMeta, array $rooms): array
    {
        // 共有名義人最大数算出
        $maxShareOwners = 0;
        foreach ($rooms as $roomItem) {
            $shareCount = count($roomItem['share_owners'] ?? []);
            if ($shareCount > $maxShareOwners) {
                $maxShareOwners = $shareCount;
            }
        }
        // 最大でも3人まで（Excel列数レイアウト上限）
        $maxShareOwners = min($maxShareOwners, 3);

        $rows = [];
        // 各部屋分の行を生成
        foreach ($rooms as $room) {
            $rows[] = self::buildRow(
                $buildingMeta,
                $room,
                $room['owner'] ?? [],
                $room['share_owners'] ?? [],
                $maxShareOwners
            );
        }

        return [
            'rows' => $rows,
            'max_share_owner_count' => $maxShareOwners,
        ];
    }

    /**
     * テーブル一行分を生成する
     * @param  array<string, mixed>  $buildingMeta
     * @param  array<string, mixed>  $room
     * @param  array<string, mixed>  $owner
     * @param  array<int, array<string, mixed>>  $shareOwners
     * @return array<int, string>
     */
    protected static function buildRow(
        array $buildingMeta,
        array $room,
        array $owner,
        array $shareOwners,
        int $maxShareOwners
    ): array {
        // メインカラム値を配列で構成
        $rowValues = [
            $buildingMeta['name'] ?? '', // 物件名
            $room['room_number'] ?? '', // 号室
            self::formatAreaValue($room['area'] ?? null) . "㎡", // ㎡数
            $owner['name'] ?? '', // 所有者名
            $owner['home_phone_number'] ?? '', // 自宅番号
            $owner['employer_name'] ?? '', // 勤務先
            $owner['employer_phone_number'] ?? '', // 勤務先番号
            self::formatMemoEntries($room['memo_entries'] ?? []), // メモ内容まとめ
            $owner['mobile_phone_number'] ?? '', // 本人携帯
            self::composeAddress(
                $owner['prefecture_type_id'] ?? null,
                $owner['prefecture_type_label'] ?? null,
                $owner['address1'] ?? '',
                $owner['address2'] ?? ''
            ), // 所有者住所
            self::composeAddress(
                $buildingMeta['prefecture_type_id'] ?? null,
                $buildingMeta['prefecture_type_label'] ?? null,
                $buildingMeta['address1'] ?? '',
                $buildingMeta['address2'] ?? ''
            ), // 物件住所
            $buildingMeta['nearest_station'] ?? '', // 最寄駅
            $buildingMeta['built_date'] ?? '', // 築年数
            $buildingMeta['unit_count'] ?? '', // 総戸数
            $buildingMeta['floor_count'] ?? '', // 規模
            $buildingMeta['structure'] ?? '', // 構造
            $buildingMeta['brochure_file_path'] ?? '', // URL
        ];

        // 共有名義人欄を必ずmaxShareOwners分埋める
        $shareOwners = array_values(array_slice($shareOwners, 0, $maxShareOwners));
        for ($i = 0; $i < $maxShareOwners; $i++) {
            $coOwner = $shareOwners[$i] ?? [];
            $rowValues[] = $coOwner['name'] ?? ''; // 共有名義人名
            $rowValues[] = $coOwner['home_phone_number'] ?? ''; // 共有名義人自宅番号
            $rowValues[] = self::composeAddress(
                $coOwner['prefecture_type_id'] ?? null,
                $coOwner['prefecture_type_label'] ?? null,
                $coOwner['address1'] ?? '',
                $coOwner['address2'] ?? ''
            ); // 共有名義人住所
        }

        return $rowValues;
    }

    /**
     * スプレッドシート（PhpSpreadsheetオブジェクト）の生成
     */
    protected static function buildSpreadsheet(array $rows, int $maxShareOwners): Spreadsheet
    {
        // 新規スプレッドシート作成
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('部屋情報'); // シート名設定

        // ヘッダー行をセット
        $headers = self::buildHeaders($maxShareOwners);
        foreach ($headers as $index => $header) {
            $column = Coordinate::stringFromColumnIndex($index + 1);
            $sheet->setCellValue($column . '1', $header);
        }

        // データ行を2行目からセット
        foreach ($rows as $rowIndex => $rowValues) {
            $rowNumber = $rowIndex + 2;
            foreach ($rowValues as $columnIndex => $value) {
                $column = Coordinate::stringFromColumnIndex($columnIndex + 1);
                $sheet->setCellValue($column . $rowNumber, $value);
            }
        }

        // 各列の幅を自動調整
        $columnCount = count($headers);
        for ($columnIndex = 1; $columnIndex <= $columnCount; $columnIndex++) {
            $column = Coordinate::stringFromColumnIndex($columnIndex);
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        // メモ列は固定幅（50文字程度の表示を想定）
        $memoColumnIndex = 8; // ヘッダー配列の8番目がメモ列
        $memoColumn = Coordinate::stringFromColumnIndex($memoColumnIndex);
        $sheet->getColumnDimension($memoColumn)->setAutoSize(false);
        $sheet->getColumnDimension($memoColumn)->setWidth(100);

        return $spreadsheet;
    }

    /**
     * ヘッダー配列生成（共有名義人用に列追加）
     */
    protected static function buildHeaders(int $maxShareOwners): array
    {
        // 固定ヘッダー
        $headers = [
            '物件名',
            '号室',
            '㎡数',
            '所有者',
            '自宅番号',
            '勤務先',
            '勤務先番号',
            'メモ',
            '本人携帯',
            '所有者住所',
            '物件住所',
            '最寄駅',
            '築年数',
            '総戸数',
            '規模',
            '構造',
            'URL1',
        ];

        // 共有名義人ごとのヘッダーを追加
        for ($i = 1; $i <= $maxShareOwners; $i++) {
            $headers[] = "共有名義人{$i}";
            $headers[] = "共有名義人{$i}番号";
            $headers[] = "共有名義人{$i}住所";
        }

        return $headers;
    }

    /**
     * Ownerモデルからエクスポート用配列を生成
     */
    protected static function normalizeOwnerModel(?Owner $owner): array
    {
        if (!$owner) {
            return [];
        }

        // Ownerモデルから配列へ、中身が空なら空配列
        return self::normalizeOwnerArray([
            'name' => $owner->name,
            'home_phone_number' => $owner->home_phone_number,
            'employer_name' => $owner->employer_name,
            'employer_phone_number' => $owner->employer_phone_number,
            'mobile_phone_number' => $owner->mobile_phone_number,
            'postal_code' => $owner->postal_code,
            'prefecture_type_id' => $owner->prefecture_type_id,
            'prefecture_type_label' => self::resolvePrefectureLabel($owner->prefecture_type_id ?? null),
            'address1' => $owner->address1,
            'address2' => $owner->address2,
        ]);
    }

    /**
     * 配列形式の所有者情報を正規化する
     * @param  array<string, mixed>  $owner
     * @return array<string, mixed>
     */
    protected static function normalizeOwnerArray(array $owner): array
    {
        // 住所ラベルや都道府県IDなどを未設定なら補完
        $owner['prefecture_type_id'] = $owner['prefecture_type_id'] ?? null;
        $owner['prefecture_type_label'] = $owner['prefecture_type_label'] ?? self::resolvePrefectureLabel($owner['prefecture_type_id']);
        $owner['address1'] = $owner['address1'] ?? '';
        $owner['address2'] = $owner['address2'] ?? '';

        return $owner;
    }

    /**
     * 所有者情報にデータが1つでも入っていればtrue
     * @param  array<string, mixed>  $owner
     */
    protected static function ownerHasData(array $owner): bool
    {
        foreach ($owner as $key => $value) {
            // 都道府県系の値も判定対象とする
            if (in_array($key, ['prefecture_type_id', 'prefecture_type_label'], true)) {
                if ($value !== null && $value !== '') {
                    return true;
                }
                continue;
            }

            if ($value !== null && $value !== '') {
                return true;
            }
        }

        return false;
    }

    /**
     * 都道府県IDからラベル文字列へ変換
     */
    protected static function resolvePrefectureLabel($prefectureTypeId): string
    {
        if (!$prefectureTypeId) {
            return '';
        }

        try {
            // 列挙型からラベル取得
            return PrefTypeEnum::from((int) $prefectureTypeId)->label();
        } catch (\ValueError $e) {
            return '';
        }
    }

    /**
     * メモ情報をまとめて整形文字列にする（エクセル書き出し用）
     */
    protected static function formatMemoEntries(iterable $memoEntries): string
    {
        // 各メモを正規化
        $collection = collect($memoEntries)->map(function ($memo) {
            if ($memo instanceof \App\Models\BuildingRoomMemo) {
                return [
                    'date' => $memo->created_at,
                    'status' => $memo->status_type_label ?: '',
                    'content' => $memo->memo_content ?? '',
                ];
            }

            if (is_array($memo)) {
                return [
                    'date' => $memo['date'] ?? ($memo['created_at'] ?? null),
                    'status' => $memo['status'] ?? ($memo['status_label'] ?? ($memo['status_type_label'] ?? '')),
                    'content' => $memo['content'] ?? ($memo['memo_content'] ?? ''),
                ];
            }

            if (is_object($memo) && property_exists($memo, 'memo_content')) {
                $date = $memo->created_at ?? ($memo->date ?? null);
                $status = $memo->status ?? ($memo->status_type_label ?? '');
                $content = $memo->memo_content ?? ($memo->content ?? '');

                return [
                    'date' => $date,
                    'status' => $status,
                    'content' => $content,
                ];
            }

            // どれにも該当しなければ空
            return [
                'date' => null,
                'status' => '',
                'content' => '',
            ];
        });

        if ($collection->isEmpty()) {
            return '';
        }

        // 日付降順にソート&内容を整形
        $entries = $collection
            ->sortByDesc(function ($memo) {
                return self::resolveMemoTimestamp($memo['date'] ?? null);
            })
            ->map(function ($memo) {
                $dateText = self::formatMemoDate($memo['date'] ?? null);
                $status = trim((string) ($memo['status'] ?? ''));
                $content = self::sanitizeMemoContent($memo['content'] ?? '');

                // 空の内容は除外
                $parts = array_filter([$dateText, $status, $content], function ($part) {
                    return $part !== null && $part !== '';
                });

                if (empty($parts)) {
                    return null;
                }

                return implode(' ', $parts);
            })
            ->filter()
            ->values();

        // 区切り文字でまとめて返す
        return $entries->isEmpty() ? '' : $entries->implode('｜');
    }

    /**
     * メモの日付値からタイムスタンプを返却
     */
    protected static function resolveMemoTimestamp($date): int
    {
        if ($date instanceof \DateTimeInterface) {
            return $date->getTimestamp();
        }

        if (is_numeric($date)) {
            return (int) $date;
        }

        if (is_string($date) && $date !== '') {
            $timestamp = strtotime($date);
            return $timestamp ?: 0;
        }

        return 0;
    }

    /**
     * メモの日付をY/m/d形式に整形
     */
    protected static function formatMemoDate($date): string
    {
        if ($date instanceof \DateTimeInterface) {
            return $date->format('Y/m/d');
        }

        if (is_numeric($date)) {
            return date('Y/m/d', (int) $date);
        }

        if (is_string($date) && $date !== '') {
            $timestamp = strtotime($date);
            if ($timestamp) {
                return date('Y/m/d', $timestamp);
            }
            return $date;
        }

        return '';
    }

    /**
     * メモ内の改行や空白を正規化
     */
    protected static function sanitizeMemoContent(?string $content): string
    {
        if ($content === null || $content === '') {
            return '';
        }

        // 改行・タブ・全角スペース等をスペース化
        $normalized = str_replace(["\r\n", "\r", "\n"], ' ', $content);
        $normalized = preg_replace('/\s+/u', ' ', $normalized) ?? '';

        return trim($normalized);
    }

    /**
     * 面積値の書式正規化（入力値の単位・空白を除去）
     */
    protected static function formatAreaValue($area): string
    {
        if ($area === null || $area === '') {
            return '';
        }

        if (is_numeric($area)) {
            return (string) (float) $area;
        }

        // 単位など除去して妥当数値か判定
        $clean = str_replace(['㎡', 'm2', 'm²', ',', ' '], '', (string) $area);
        if (is_numeric($clean)) {
            return (string) (float) $clean;
        }

        // 変換不可ならそのまま文字列で返す
        return (string) $area;
    }

    /**
     * 住所情報を空で連結する。都道府県/市区町村と詳細住所
     */
    protected static function composeAddress($prefectureTypeId, ?string $prefectureLabel, string $address1, string $address2 = ''): string
    {
        // 都道府県名取得（省略可）
        $label = $prefectureLabel ?: self::resolvePrefectureLabel($prefectureTypeId);

        $parts = array_filter([
            $label,
            trim($address1),
            trim($address2),
        ], function ($part) {
            return $part !== '' && $part !== null;
        });

        // 半角スペース区切りで出力
        return implode(' ', $parts);
    }
}
