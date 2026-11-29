<?php

namespace Tests\Unit;

use App\Support\DurationHelper;
use PHPUnit\Framework\TestCase;

class DurationHelperTest extends TestCase
{
    public function test_format_zero_returns_0min(): void
    {
        $this->assertEquals('0min', DurationHelper::format(0));
    }

    public function test_format_60_seconds_returns_1min(): void
    {
        $this->assertEquals('1min', DurationHelper::format(60));
    }

    public function test_format_3600_seconds_returns_1h(): void
    {
        $this->assertEquals('1h', DurationHelper::format(3600));
    }

    public function test_format_5400_seconds_returns_1h_30min(): void
    {
        $this->assertEquals('1h 30min', DurationHelper::format(5400));
    }

    public function test_format_3720_seconds_returns_1h_2min(): void
    {
        $this->assertEquals('1h 2min', DurationHelper::format(3720));
    }

    public function test_format_7200_seconds_returns_2h(): void
    {
        $this->assertEquals('2h', DurationHelper::format(7200));
    }

    public function test_format_90_seconds_returns_1min(): void
    {
        $this->assertEquals('1min', DurationHelper::format(90));
    }

    public function test_format_45_seconds_returns_0min(): void
    {
        $this->assertEquals('0min', DurationHelper::format(45));
    }
}
