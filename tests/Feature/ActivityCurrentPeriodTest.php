<?php

use App\Models\Activity;
use Carbon\CarbonImmutable;

dataset('periods', [
    'diaria' => ['daily', null, '2026-12-12 00:00:00', '2026-12-12 23:59:59'],
    'semanal' => ['weekly', null, '2026-12-07 00:00:00', '2026-12-13 23:59:59'],
    'mensual' => ['monthly', null, '2026-12-01 00:00:00', '2026-12-31 23:59:59'],
    'bimestral sin mes de inicio' => ['bimonthly', null, '2026-11-01 00:00:00', '2026-12-31 23:59:59'],
    'bimestral que cruza de año' => ['bimonthly', 2, '2026-12-01 00:00:00', '2027-01-31 23:59:59'],
    'trimestral' => ['quarterly', 1, '2026-10-01 00:00:00', '2026-12-31 23:59:59'],
    'semestral sin mes de inicio' => ['semiannual', null, '2026-07-01 00:00:00', '2026-12-31 23:59:59'],
    'semestral que cruza de año' => ['semiannual', 3, '2026-09-01 00:00:00', '2027-02-28 23:59:59'],
    'anual' => ['annual', 4, '2026-04-01 00:00:00', '2027-03-31 23:59:59'],
]);

test('returns the period of the activity frequency that contains the given date', function (string $frequency, ?int $startMonth, string $expectedStart, string $expectedEnd) {
    $activity = new Activity(['frecuency' => $frequency, 'start_month' => $startMonth]);

    [$start, $end] = $activity->currentPeriod(CarbonImmutable::parse('2026-12-12 08:15:00'));

    expect($start->toDateTimeString())->toBe($expectedStart)
        ->and($end->toDateTimeString())->toBe($expectedEnd);
})->with('periods');

test('returns null for an unknown frequency', function () {
    expect((new Activity(['frecuency' => 'other']))->currentPeriod())->toBeNull();
});
