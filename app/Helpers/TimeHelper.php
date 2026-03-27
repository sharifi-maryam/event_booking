<?php

namespace App\Helpers;

use Carbon\Carbon;
use Morilog\Jalali\Jalalian;


class TimeHelper
{
    /**
     * Convert a date to Jalali (Shamsi) format.
     *
     * @param Carbon|string|null $date
     * @param string $format
     * @return string|null
     */
    public static function convertToJalali(Carbon|string|null $date, string $format = 'Y/m/d H:i'): ?string
    {
        if (!$date) {
            return null;
        }

        if (is_string($date)) {
            $date = Carbon::parse($date);
        }

        return Jalalian::fromCarbon($date)->format($format);
    }
}
