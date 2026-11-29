<?php

namespace App\Support;

class DurationHelper
{
    /**
     * Format seconds into a human-friendly Brazilian string.
     *
     * Examples:
     *   0     → "0min"
     *   60    → "1min"
     *   3600  → "1h"
     *   5400  → "1h 30min"
     *   3720  → "1h 2min"
     */
    public static function format(int $seconds): string
    {
        if ($seconds <= 0) return '0min';

        $h = intdiv($seconds, 3600);
        $m = intdiv($seconds % 3600, 60);

        if ($h > 0 && $m > 0) return "{$h}h {$m}min";
        if ($h > 0) return "{$h}h";
        return "{$m}min";
    }
}
