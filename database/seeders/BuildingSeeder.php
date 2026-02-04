<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BuildingSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('buildings')->insert([
            [
                'name' => 'グリーンハイツ',
                'postal_code' => '123-4567',
                'prefecture_type_id' => 1,  // 都道府県 Enum ID 例: 1は東京
                'address1' => '東京都新宿区',
                'address2' => '西新宿1丁目',
                'built_date' => '2005-04-01',
                'structure' => "鉄筋コンクリート",  // 構造 Enum ID 例: 1は鉄筋コンクリート
                'floor_count' => 10,
                'unit_count' => 50,
                'nearest_station' => '新宿駅',
                'brochure_file_path' => 'storage/brochures/green_heights.pdf',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'レジデンス赤坂',
                'postal_code' => '987-6543',
                'prefecture_type_id' => 13,  // 都道府県 Enum ID 例: 13は東京都
                'address1' => '東京都港区',
                'address2' => '赤坂2丁目',
                'built_date' => '2010-10-10',
                'structure_type_id' => 2,  // 構造 Enum ID 例: 2は鉄骨造
                'floor_count' => 8,
                'unit_count' => 30,
                'nearest_station' => '赤坂駅',
                'brochure_file_path' => 'storage/brochures/residence_akasaka.pdf',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
