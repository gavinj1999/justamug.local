<?php

namespace Database\Seeders;
use App\Models\MenuType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        MenuType::create(['name' => 'Main Menu', 'slug' => 'main-menu']);
        MenuType::create(['name' => 'Footer Menu', 'slug' => 'footer-menu']);
        MenuType::create(['name' => 'Sidebar Menu', 'slug' => 'sidebar-menu']);
    }
}
