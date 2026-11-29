<?php

namespace App\Support;

use Carbon\Carbon;

class WorkoutDayHelper
{
    /**
     * Current day of the week in Portuguese (full name).
     */
    public static function currentWeekDay(): string
    {
        return static::dayByNumber((int) Carbon::now()->format('w'));
    }

    /**
     * Day name by ISO week number (1=Mon..7=Sun).
     */
    public static function dayByNumber(int $dayNumber): string
    {
        $map = [
            0 => 'Domingo',
            1 => 'Segunda-feira',
            2 => 'Terça-feira',
            3 => 'Quarta-feira',
            4 => 'Quinta-feira',
            5 => 'Sexta-feira',
            6 => 'Sábado',
        ];

        return $map[$dayNumber] ?? 'Domingo';
    }

    /**
     * Long name → short abbreviation.
     */
    public static function shortDay(string $long): string
    {
        $map = [
            'Segunda-feira' => 'Seg',
            'Terça-feira'   => 'Ter',
            'Quarta-feira'  => 'Qua',
            'Quinta-feira'  => 'Qui',
            'Sexta-feira'   => 'Sex',
            'Sábado'        => 'Sáb',
            'Domingo'       => 'Dom',
        ];

        return $map[$long] ?? substr($long, 0, 3);
    }

    /**
     * Full day name → sort order (1=Mon..7=Sun).
     */
    public static function dayOrderMap(): array
    {
        return [
            'Segunda-feira' => 1,
            'Terça-feira'   => 2,
            'Quarta-feira'  => 3,
            'Quinta-feira'  => 4,
            'Sexta-feira'   => 5,
            'Sábado'        => 6,
            'Domingo'       => 7,
        ];
    }
}
