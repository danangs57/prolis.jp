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
                'charge_admin_id' => 1,
                'room_number' => '101',
                'area' => 45.5,
                'owner_id' => 1,
                'contract_price' => 25000000,
                'status_type_id' => 1,  // 荷電管理用のステータス Enum ID 例: 1は販売中
                'free_note' => 'この部屋は日当たりが良いです。',
                'co_owner_name' => '田中 花子',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'building_id' => 2,  // レジデンス赤坂のID
                'charge_admin_id' => 1,
                'room_number' => '203',
                'area' => 55.0,
                'owner_id' => 1,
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
                'charge_admin_id' => 1,
                'room_number' => '102',
                'area' => 50.0,
                'owner_id' => 1,
                'contract_price' => 26000000,
                'status_type_id' => 1,  // 荷電管理用のステータス Enum ID 例: 1は販売中
                'free_note' => '収納スペースが広い部屋。',
                'co_owner_name' => '鈴木 次郎',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
