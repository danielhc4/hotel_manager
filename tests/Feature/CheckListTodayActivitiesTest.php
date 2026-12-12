<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

/**
 * Crea un elemento de checklist (con su actividad) y, opcionalmente, una nota.
 */
function createChecklistItem(string $createdAt, ?string $reminder, bool $withNote): int
{
    $activityId = DB::table('activities')->insertGetId([
        'name' => 'Actividad de prueba',
        'description' => 'Descripción',
        'frecuency' => 'weekly',
        'is_active' => true,
        'created_at' => $createdAt,
        'updated_at' => $createdAt,
    ]);

    $checklistId = DB::table('checklist')->insertGetId([
        'activities_id' => $activityId,
        'reminder' => $reminder,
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

test('returns previous activities with notes and a future reminder as scheduled', function () {
    $this->travelTo(now()->setTime(8, 0));

    $scheduledId = createChecklistItem(now()->subDay()->toDateTimeString(), now()->addHour()->toDateTimeString(), withNote: true);

    $response = $this->getJson('/api/checkList_today')->assertOk();

    $item = collect($response->json())->firstWhere('checklist_id', $scheduledId);

    expect($item)->not->toBeNull()
        ->and($item['checklist_performed'])->toBe(1)
        ->and($item['checklist_deleyed'])->toBe(0);
});

test('does not return previous activities with notes whose reminder has passed or is missing', function () {
    $this->travelTo(now()->setTime(8, 0));

    $pastReminderId = createChecklistItem(now()->subDay()->toDateTimeString(), now()->subHour()->toDateTimeString(), withNote: true);
    $withoutReminderId = createChecklistItem(now()->subDay()->toDateTimeString(), null, withNote: true);

    $ids = collect($this->getJson('/api/checkList_today')->assertOk()->json())->pluck('checklist_id');

    expect($ids)->not->toContain($pastReminderId)
        ->and($ids)->not->toContain($withoutReminderId);
});

test('does not duplicate previous pending activities that have a future reminder', function () {
    $this->travelTo(now()->setTime(8, 0));

    $pendingId = createChecklistItem(now()->subDay()->toDateTimeString(), now()->addHour()->toDateTimeString(), withNote: false);

    $ids = collect($this->getJson('/api/checkList_today')->assertOk()->json())->pluck('checklist_id');

    expect($ids->filter(fn ($id) => $id === $pendingId))->toHaveCount(1);
});

test('returns the reminder window for the current period of the activity frequency', function () {
    $this->travelTo(now()->setDate(2026, 12, 12)->setTime(8, 15));

    $checklistId = createChecklistItem(now()->toDateTimeString(), null, withNote: false);

    $this->getJson("/api/checkList/{$checklistId}/reminder_window")
        ->assertOk()
        ->assertJson([
            'frequency' => 'weekly',
            'available' => true,
            'min' => '2026-12-12T08:16',
            'max' => '2026-12-13T23:59',
        ]);
});

test('saves a reminder inside the period of the activity frequency', function () {
    $this->travelTo(now()->setDate(2026, 12, 12)->setTime(8, 15));

    $checklistId = createChecklistItem(now()->toDateTimeString(), null, withNote: false);

    $this->putJson("/api/checkList/{$checklistId}/reminder", ['reminder' => '2026-12-13 10:30:00'])->assertOk();

    expect(DB::table('checklist')->where('id', $checklistId)->value('reminder'))->toBe('2026-12-13 10:30:00');
});

test('rejects reminders in the past or outside the period of the activity frequency', function (string $reminder) {
    $this->travelTo(now()->setDate(2026, 12, 12)->setTime(8, 15));

    $checklistId = createChecklistItem(now()->toDateTimeString(), null, withNote: false);

    $this->putJson("/api/checkList/{$checklistId}/reminder", ['reminder' => $reminder])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('reminder');

    expect(DB::table('checklist')->where('id', $checklistId)->value('reminder'))->toBeNull();
})->with([
    'pasado' => '2026-12-12 08:00:00',
    'semana siguiente' => '2026-12-14 09:00:00',
]);
