<?php

namespace Tests\Unit;

use App\Enums\DelaySeverity;
use App\Services\EtaService;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class EtaServiceTest extends TestCase
{
    public function test_on_time_arrival_evaluates_as_not_delayed(): void
    {
        $service = new EtaService;
        $expected = Carbon::parse('2026-12-10 10:00:00');
        $actual = Carbon::parse('2026-12-10 09:00:00');

        $result = $service->evaluate($expected, $actual, 12.0);

        $this->assertFalse($result['is_delayed']);
        $this->assertSame(0.0, $result['delay_hours']);
        $this->assertSame(DelaySeverity::None, $result['delay_severity']);
    }

    public function test_low_medium_and_high_delay_severity_rules(): void
    {
        $service = new EtaService;
        $expected = Carbon::parse('2026-12-10 10:00:00');

        // 4 hours late -> LOW severity, within 12h threshold (not SLA-delayed), but delayed under 0h threshold
        $low = $service->evaluate($expected, $expected->copy()->addHours(4), 0.0);
        $this->assertTrue($low['is_delayed']);
        $this->assertSame(4.0, $low['delay_hours']);
        $this->assertSame(DelaySeverity::Low, $low['delay_severity']);

        // 16 hours late -> MEDIUM severity, exceeds 12h threshold
        $medium = $service->evaluate($expected, $expected->copy()->addHours(16), 12.0);
        $this->assertTrue($medium['is_delayed']);
        $this->assertSame(16.0, $medium['delay_hours']);
        $this->assertSame(DelaySeverity::Medium, $medium['delay_severity']);

        // 28 hours late -> HIGH severity, exceeds 24h threshold too
        $high = $service->evaluate($expected, $expected->copy()->addHours(28), 24.0);
        $this->assertTrue($high['is_delayed']);
        $this->assertSame(28.0, $high['delay_hours']);
        $this->assertSame(DelaySeverity::High, $high['delay_severity']);
    }

    public function test_configurable_group_threshold_changes_delayed_flag(): void
    {
        $service = new EtaService;
        $expected = Carbon::parse('2026-12-10 10:00:00');
        $projected = $expected->copy()->addHours(15);

        $groupA = $service->evaluate($expected, $projected, 12.0);
        $groupB = $service->evaluate($expected, $projected, 18.0);

        $this->assertTrue($groupA['is_delayed']);
        $this->assertFalse($groupB['is_delayed']);
        $this->assertSame(DelaySeverity::Medium, $groupB['delay_severity']);
    }
}
