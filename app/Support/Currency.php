<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class Currency
{
    public static function rate(): float
    {
        return (float) Cache::remember('settings.usd_to_khr_rate', 3600, function () {
            return Setting::query()->value('usd_to_khr_rate') ?? 4100;
        });
    }

    public static function khr(float $usd): int
    {
        $khr = $usd * static::rate();

        return (int) (round($khr / 100) * 100);
    }

    public static function formatKhr(float $usd): string
    {
        return number_format(static::khr($usd)).' ៛';
    }
}
