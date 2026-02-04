<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            \Database\Seeders\AdminSeeder::class,
            \Database\Seeders\OwnerSeeder::class,
            \Database\Seeders\BuildingSeeder::class,
            \Database\Seeders\BuildingRoomSeeder::class,
        ]);
    }
}
