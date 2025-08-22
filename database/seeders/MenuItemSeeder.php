<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use App\Models\MenuType;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        $mainMenu = MenuType::where('slug', 'main-menu')->first();
        $footerMenu = MenuType::where('slug', 'footer-menu')->first();
        $sidebarMenu = MenuType::where('slug', 'sidebar-menu')->first();

        MenuItem::create([
            'menu_type_id' => $mainMenu->id,
            'name' => 'Home',
            'url' => '/',
            'icon' => 'HomeIcon',
            'order' => 1,
        ]);
        MenuItem::create([
            'menu_type_id' => $mainMenu->id,
            'name' => 'About',
            'url' => '/about',
            'icon' => 'InfoIcon',
            'order' => 2,
        ]);
        MenuItem::create([
            'menu_type_id' => $mainMenu->id,
            'name' => 'Contact',
            'url' => '/contact',
            'icon' => 'MailIcon',
            'order' => 3,
        ]);

        MenuItem::create([
            'menu_type_id' => $footerMenu->id,
            'name' => 'Privacy Policy',
            'url' => '/privacy',
            'icon' => 'ShieldIcon',
            'order' => 1,
        ]);
        MenuItem::create([
            'menu_type_id' => $footerMenu->id,
            'name' => 'Terms of Service',
            'url' => '/terms',
            'icon' => 'FileTextIcon',
            'order' => 2,
        ]);

        $dashboardItem = MenuItem::create([
            'menu_type_id' => $sidebarMenu->id,
            'name' => 'Dashboard',
            'url' => '/dashboard',
            'icon' => 'LayoutGrid',
            'order' => 1,
        ]);

        $menuManagerItem = MenuItem::create([
            'menu_type_id' => $sidebarMenu->id,
            'name' => 'Menu Manager',
            'url' => '/menumanager',
            'icon' => 'MenuIcon',
            'order' => 2,
        ]);

        // Submenu items under Dashboard
        MenuItem::create([
            'menu_type_id' => $sidebarMenu->id,
            'name' => 'Overview',
            'url' => '/dashboard/overview',
            'icon' => 'InfoIcon',
            'parent_id' => $dashboardItem->id,
            'order' => 1,
        ]);
        MenuItem::create([
            'menu_type_id' => $sidebarMenu->id,
            'name' => 'Settings',
            'url' => '/dashboard/settings',
            'icon' => 'SettingsIcon',
            'parent_id' => $dashboardItem->id,
            'order' => 2,
        ]);
    }
}
