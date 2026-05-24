<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('statuses')->insert([
            ['name' => 'Pending',   'badge_class' => 'badge-warning'],
            ['name' => 'Completed', 'badge_class' => 'badge-success'],
            ['name' => 'Delivered', 'badge_class' => 'badge-primary'],
        ]);
    }
}
