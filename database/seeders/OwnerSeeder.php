<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OwnerSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('owners')->insert([
            [
                'name' => '田中 太郎',
                'postal_code' => '123-4567',
                'prefecture_type_id' => 1,
                'address1' => '東京都新宿区',
                'address2' => '西新宿1丁目',
                'home_phone_number' => '03-1234-5678',
                'mobile_phone_number' => '090-1234-5678',
            ],

        ]);
    }
}
