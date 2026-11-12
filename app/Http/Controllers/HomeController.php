<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\OpeningHour;
use App\Models\Setting;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $settings = Setting::first();

        $featuredDishes = MenuItem::with('category')
            ->where('is_featured', true)
            ->where('is_available', true)
            ->whereHas('category', function ($query) {
                $query->where('menu_type', 'restaurant')
                    ->where('is_active', true);
            })
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        $openingHours = OpeningHour::where('is_special', false)
            ->orderByRaw("
                FIELD(
                    day_of_week,
                    'Monday',
                    'Tuesday',
                    'Wednesday',
                    'Thursday',
                    'Friday',
                    'Saturday',
                    'Sunday'
                )
            ")
            ->get();

        $today = now()->format('Y-m-d');

        $todaySpecialHours = OpeningHour::where('is_special', true)
            ->whereDate('special_date', $today)
            ->first();

        return view('pages.home', compact(
            'settings',
            'featuredDishes',
            'openingHours',
            'todaySpecialHours'
        ));
    }
}
