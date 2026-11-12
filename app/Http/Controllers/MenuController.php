<?php

namespace App\Http\Controllers;

use App\Models\MenuCategory;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function restaurant(): View
    {
        $categories = MenuCategory::with([
            'items' => function ($query) {
                $query->where('is_available', true)
                    ->orderBy('sort_order');
            }
        ])
        ->where('menu_type', 'restaurant')
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->get();

        return view('pages.restaurant', compact('categories'));
    }

    public function takeaway(): View
    {
        $categories = MenuCategory::with([
            'items' => function ($query) {
                $query->where('is_available', true)
                    ->orderBy('sort_order');
            }
        ])
        ->where('menu_type', 'takeaway')
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->get();

        return view('pages.takeaway', compact('categories'));
    }
}