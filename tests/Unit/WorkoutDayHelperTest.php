<?php

namespace Tests\Unit;

use App\Support\WorkoutDayHelper;
use PHPUnit\Framework\TestCase;

class WorkoutDayHelperTest extends TestCase
{
    public function test_day_order_map_returns_7_entries(): void
    {
        $result = WorkoutDayHelper::dayOrderMap();

        $this->assertCount(7, $result);
        $this->assertEquals(1, $result['Segunda-feira']);
        $this->assertEquals(7, $result['Domingo']);
    }

    public function test_short_day_returns_correct_abbreviations(): void
    {
        $this->assertEquals('Seg', WorkoutDayHelper::shortDay('Segunda-feira'));
        $this->assertEquals('Ter', WorkoutDayHelper::shortDay('Terça-feira'));
        $this->assertEquals('Qua', WorkoutDayHelper::shortDay('Quarta-feira'));
        $this->assertEquals('Qui', WorkoutDayHelper::shortDay('Quinta-feira'));
        $this->assertEquals('Sex', WorkoutDayHelper::shortDay('Sexta-feira'));
        $this->assertEquals('Sáb', WorkoutDayHelper::shortDay('Sábado'));
        $this->assertEquals('Dom', WorkoutDayHelper::shortDay('Domingo'));
    }

    public function test_short_day_returns_fallback_for_unknown(): void
    {
        $result = WorkoutDayHelper::shortDay('Unknown Day');

        $this->assertEquals('Unk', $result);
    }

    public function test_day_by_number_returns_correct_names(): void
    {
        $this->assertEquals('Domingo', WorkoutDayHelper::dayByNumber(0));
        $this->assertEquals('Segunda-feira', WorkoutDayHelper::dayByNumber(1));
        $this->assertEquals('Terça-feira', WorkoutDayHelper::dayByNumber(2));
        $this->assertEquals('Quarta-feira', WorkoutDayHelper::dayByNumber(3));
        $this->assertEquals('Quinta-feira', WorkoutDayHelper::dayByNumber(4));
        $this->assertEquals('Sexta-feira', WorkoutDayHelper::dayByNumber(5));
        $this->assertEquals('Sábado', WorkoutDayHelper::dayByNumber(6));
    }

    public function test_day_by_number_returns_domingo_for_unknown(): void
    {
        $this->assertEquals('Domingo', WorkoutDayHelper::dayByNumber(99));
    }

    public function test_current_week_day_returns_string(): void
    {
        $result = WorkoutDayHelper::currentWeekDay();

        $this->assertIsString($result);
        $this->assertNotEmpty($result);
    }
}
