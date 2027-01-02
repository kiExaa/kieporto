<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = collect(config('admin_menu'))->map(fn ($item) => [
            'label' => $item['label'],
            'route' => $item['route'],
            'count' => $item['model']::count(),
        ]);

        return view('admin.dashboard', ['stats' => $stats]);
    }
}