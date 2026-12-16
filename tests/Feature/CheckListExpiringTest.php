<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

/**
 * Crea una actividad con su elemento de checklist y, opcionalmente, una nota.
 */
function createExpiringChecklistItem(string $frequency, string $createdAt, bool $withNote = false, bool $isActive = true): int
{
    $activityId = DB::table('activities')->insertGetId([
        'name' => "Actividad {$frequency}",
        'description' => 'Descripción',
        'frecuency' => $frequency,
        'is_active' => $isActive,
        'created_at' => $createdAt,
        'updated_at' => $createdAt,
    ]);

    $checklistId = DB::table('checklist')->insertGetId([
        'activities_id' => $activityId,
        'completed' => false,
        'created_at' => $createdAt,
        'updated_at' => $createdAt,
    ]);

    if ($withNote) {
        DB::table('checklist_notes')->insert([
            'checklist_id' => $checklistId,
            'note' => 'Nota de prueba',
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);
    }

    return $checklistId;
}

test('returns pending activities of the current period with the end of their period', function () {
    $this->travelTo(now()->setDate(2026, 12, 16)->setTime(10, 0));

    $dailyId = createExpiringChecklistItem('daily', '2026-12-16 08:00:00');
    $weeklyId = createExpiringChecklistItem('weekly', '2026-12-14 08:00:00');

    $response = $this->getJson('/api/checkList_expiring')->assertOk();

    expect($response->json())->toBe([
        ['checklist_id' => $dailyId, 'activities_name' => 'Actividad daily', 'expires_at' => '2026-12-16 23:59:59'],
        ['checklist_id' => $weeklyId, 'activities_name' => 'Actividad weekly', 'expires_at' => '2026-12-20 23:59:59'],
    ]);
});

test('does not return performed, inactive or previous period activities', function () {
    $this->travelTo(now()->setDate(2026, 12, 16)->setTime(10, 0));

    createExpiringChecklistItem('daily', '2026-12-16 08:00:00', withNote: true);
    createExpiringChecklistItem('daily', '2026-12-16 08:00:00', isActive: false);
    createExpiringChecklistItem('daily', '2026-12-15 08:00:00');

    $this->getJson('/api/checkList_expiring')->assertOk()->assertExactJson([]);
});
