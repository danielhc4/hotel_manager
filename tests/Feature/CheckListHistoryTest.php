<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->activityId = DB::table('activities')->insertGetId([
        'name' => 'Revisar alberca',
        'description' => 'Revisión diaria',
        'frecuency' => 'daily',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
});

function createChecklistAt(int $activityId, DateTimeInterface $createdAt): int
{
    return DB::table('checklist')->insertGetId([
        'activities_id' => $activityId,
        'created_at' => $createdAt,
        'updated_at' => $createdAt,
    ]);
}

test('history excludes records from today', function () {
    $yesterdayId = createChecklistAt($this->activityId, now()->subDay());
    createChecklistAt($this->activityId, now()->startOfDay()->addMinute());

    $response = $this->getJson('/api/checkList_history');

    $response->assertSuccessful()
        ->assertJsonPath('total', 1)
        ->assertJsonPath('data.0.checklist_id', $yesterdayId)
        ->assertJsonPath('data.0.activities_name', 'Revisar alberca');
});

test('history is paginated by 10 from newest to oldest', function () {
    $ids = collect(range(1, 12))
        ->map(fn (int $daysAgo): int => createChecklistAt($this->activityId, now()->subDays($daysAgo)));

    $firstPage = $this->getJson('/api/checkList_history')->assertSuccessful();

    $firstPage->assertJsonPath('last_page', 2)
        ->assertJsonCount(10, 'data')
        ->assertJsonPath('data.0.checklist_id', $ids[0]);

    $this->getJson('/api/checkList_history?page=2')
        ->assertSuccessful()
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('data.1.checklist_id', $ids[11]);
});

test('history includes the date of the first note of each record', function () {
    $withNotesId = createChecklistAt($this->activityId, now()->subDays(2));
    $withoutNotesId = createChecklistAt($this->activityId, now()->subDays(3));

    DB::table('checklist_notes')->insert([
        ['checklist_id' => $withNotesId, 'note' => 'Segunda', 'created_at' => '2026-01-02 10:00:00', 'updated_at' => '2026-01-02 10:00:00'],
        ['checklist_id' => $withNotesId, 'note' => 'Primera', 'created_at' => '2026-01-01 09:00:00', 'updated_at' => '2026-01-01 09:00:00'],
    ]);

    $this->getJson('/api/checkList_history')
        ->assertSuccessful()
        ->assertJsonPath('data.0.checklist_id', $withNotesId)
        ->assertJsonPath('data.0.first_note_created_at', '2026-01-01 09:00:00')
        ->assertJsonPath('data.1.checklist_id', $withoutNotesId)
        ->assertJsonPath('data.1.first_note_created_at', null);
});
