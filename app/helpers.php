<?php

use Carbon\CarbonInterface;

if (! function_exists('format_date')) {
    /** "12 Des 2026" in WITA (Asia/Makassar). */
    function format_date(?CarbonInterface $date, string $format = 'j M Y'): string
    {
        return $date ? $date->copy()->setTimezone(config('app.timezone'))->locale(config('app.locale'))->translatedFormat($format) : '';
    }
}

if (! function_exists('format_datetime')) {
    /** "12 Des 2026, 14.05 WITA". */
    function format_datetime(?CarbonInterface $date): string
    {
        return $date ? format_date($date, 'j M Y, H.i').' WITA' : '';
    }
}
