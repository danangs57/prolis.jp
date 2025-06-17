<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BuildingRoomSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('building_rooms')->insert([
            // 既存のデータ
            [
                'building_id' => 1,  // グリーンハイツのID
                'room_number' => '101',
                'area' => 45.5,
                'owner_name' => '田中 太郎',
                'owner_home_phone_number' => '03-1234-5678',
                'owner_mobile_phone_number' => '090-1234-5678',
                'owner_employer_name' => '株式会社ABC',
                'owner_employer_phone_number' => '03-9876-5432',
                'contract_price' => 25000000,
                'status_type_id' => 1,  // 荷電管理用のステータス Enum ID 例: 1は販売中
                'free_note' => 'この部屋は日当たりが良いです。',
                'co_owner_name' => '田中 花子',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'building_id' => 2,  // レジデンス赤坂のID
                'room_number' => '203',
                'area' => 55.0,
                'owner_name' => '佐藤 次郎',
                'owner_home_phone_number' => '03-2345-6789',
                'owner_mobile_phone_number' => '080-2345-6789',
                'owner_employer_name' => '株式会社XYZ',
                'owner_employer_phone_number' => '03-8765-4321',
                'contract_price' => 30000000,
                'status_type_id' => 2,  // 荷電管理用のステータス Enum ID 例: 2は契約済み
                'free_note' => '静かな環境の部屋です。',
                'co_owner_name' => '佐藤 美咲',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 新規追加データ
            [
                'building_id' => 1,  // グリーンハイツのID
                'room_number' => '102',
                'area' => 50.0,
                'owner_name' => '鈴木 一郎',
                'owner_home_phone_number' => '03-3456-7890',
                'owner_mobile_phone_number' => '080-3456-7890',
                'owner_employer_name' => '株式会社DEF',
                'owner_employer_phone_number' => '03-2345-6789',
                'contract_price' => 26000000,
                'status_type_id' => 1,  // 荷電管理用のステータス Enum ID 例: 1は販売中
                'free_note' => '収納スペースが広い部屋。',
                'co_owner_name' => '鈴木 次郎',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'building_id' => 2,  // レジデンス赤坂のID
                'room_number' => '204',
                'area' => 60.0,
                'owner_name' => '高橋 直樹',
                'owner_home_phone_number' => '03-4567-8901',
                'owner_mobile_phone_number' => '090-4567-8901',
                'owner_employer_name' => '株式会社GHI',
                'owner_employer_phone_number' => '03-5432-7654',
                'contract_price' => 32000000,
                'status_type_id' => 1,  // 荷電管理用のステータス Enum ID 例: 1は販売中
                'free_note' => '明るいリビングの部屋。',
                'co_owner_name' => '高橋 美佐子',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'building_id' => 1,  // グリーンハイツのID
                'room_number' => '103',
                'area' => 48.5,
                'owner_name' => '山田 宏',
                'owner_home_phone_number' => '03-5678-9012',
                'owner_mobile_phone_number' => '080-5678-9012',
                'owner_employer_name' => '株式会社JKL',
                'owner_employer_phone_number' => '03-6789-1234',
                'contract_price' => 24000000,
                'status_type_id' => 2,  // 荷電管理用のステータス Enum ID 例: 2は契約済み
                'free_note' => 'リフォーム済み。',
                'co_owner_name' => '山田 由美',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'building_id' => 2,  // レジデンス赤坂のID
                'room_number' => '205',
                'area' => 52.5,
                'owner_name' => '木村 隆',
                'owner_home_phone_number' => '03-6789-0123',
                'owner_mobile_phone_number' => '080-6789-0123',
                'owner_employer_name' => '株式会社MNO',
                'owner_employer_phone_number' => '03-7890-2345',
                'contract_price' => 33000000,
                'status_type_id' => 1,  // 荷電管理用のステータス Enum ID 例: 1は販売中
                'free_note' => '人気の高いエリアに位置。',
                'co_owner_name' => '木村 華子',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
