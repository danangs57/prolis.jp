<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 3; $i++) {
            Admin::create([
                'email' => 'test' . $i . '@test.com',
                'employee_number' => $i,
                'password' => Hash::make('test' . $i . '@test.com'),
                'name' => '管理 太郎_' . $i,
            ]);
        }
    }
}
