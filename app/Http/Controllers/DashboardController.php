<?php

namespace App\Http\Controllers;

use App\Models\MenuType;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $sidebarMenu = MenuType::where('slug', 'sidebar-menu')
            ->with(['menuItems' => function ($query) {
                $query->orderBy('order');
            }])
            ->firstOrFail();

        return Inertia::render('Dashboard', [
            'sidebarMenu' => $sidebarMenu,
        ]);
    }
}
