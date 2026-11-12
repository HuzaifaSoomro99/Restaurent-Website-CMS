<?php

namespace App\Helpers;

use App\Models\Setting;

class SettingHelper
{
    public static function get(): ?Setting
    {
        return Setting::query()->first();
    }
}