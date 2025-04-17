<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            Admin::create([
                'email' => 'test' . $i . '@test.com',
                'password' => Hash::make('test' . $i . '@test.com'),
                'avatar_image_path' => null,
                'company' => '株式会社テスト',
                'address' => '大阪市中央区1-2-3',
                'invoice_no' => 'T1234567890123',
                'tel' => '06-1234-5678',
                'terms_file_path' => null,
                'rule' => 'https://example.com/terms',
                'agent_image_path' => null,
                'contact_email' => 'support@example.com',
                'manager_name' => '管理 太郎',
                'product_delivery_time' => 'ご注文から5営業日以内に発送します。',
                'payment_method_and_timing' => 'クレジットカード決済：即時',
                'about_returns_exchanges_cancellations' => '商品到着後7日以内にご連絡ください。',
                'return_date' => '商品到着後7日以内',
                'return_shipping' => 'お客様負担',
                'product_information_etc' => '特になし',
                'secondhand_dealer' => '大阪府公安委員会 第123456789012号',
                'is_sale_passed_to_parent' => false,
            ]);
        }
    }
}
