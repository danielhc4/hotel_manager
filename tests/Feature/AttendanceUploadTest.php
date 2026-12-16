<?php

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;

uses(RefreshDatabase::class);

/**
 * Genera un .xlsx mínimo con el mismo formato que exporta el checador.
 *
 * @param  array<int, array{0: string, 1: string}>  $punches  [ID de Usuario, Tiempo]
 * @param  array<int, string>  $header
 */
function checadorFile(array $punches, array $header = ['ID de Usuario', 'Nombre', 'Tiempo']): UploadedFile
{
    $strings = [];
    $stringIndex = function (string $value) use (&$strings): int {
        $position = array_search($value, $strings, true);
        if ($position === false) {
            $strings[] = $value;
            $position = count($strings) - 1;
        }

        return $position;
    };

    $rows = [$header];
    foreach ($punches as [$userId, $time]) {
        $rows[] = [$userId, 'Empleado', $time];
    }

    $sheetRows = '';
    foreach ($rows as $rowIndex => $row) {
        $cells = '';
        foreach (array_values($row) as $columnIndex => $value) {
            $reference = chr(65 + $columnIndex).($rowIndex + 1);
            $cells .= '<c r="'.$reference.'" t="s"><v>'.$stringIndex($value).'</v></c>';
        }
        $sheetRows .= '<row r="'.($rowIndex + 1).'">'.$cells.'</row>';
    }

    $sharedStrings = implode('', array_map(fn (string $value): string => '<si><t>'.htmlspecialchars($value).'</t></si>', $strings));

    $path = tempnam(sys_get_temp_dir(), 'checador').'.xlsx';
    $zip = new ZipArchive;
    $zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE);
    $zip->addFromString('xl/workbook.xml', '<?xml version="1.0"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Hoja" sheetId="1" r:id="rId1"/></sheets></workbook>');
    $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet0.xml"/></Relationships>');
    $zip->addFromString('xl/sharedStrings.xml', '<?xml version="1.0"?><sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'.$sharedStrings.'</sst>');
    $zip->addFromString('xl/worksheets/sheet0.xml', '<?xml version="1.0"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>'.$sheetRows.'</sheetData></worksheet>');
    $zip->close();

    return new UploadedFile($path, 'Entradas_salidas.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);
}

test('pairs entry and ending punches using the employee schedule', function () {
    $employee = Employee::factory()->create([
        'company_employee_id' => '0000003',
        'monday_entry' => '08:00:00',
        'monday_ending' => '16:00:00',
    ]);

    $response = $this->postJson('/api/attendance_upload', [
        'file' => checadorFile([
            ['03', '12/07/2026 07:52:10'],
            ['03', '12/07/2026 16:05:44'],
        ]),
    ]);

    $response->assertSuccessful()->assertJsonPath('created', 1);

    $attendance = Attendance::sole();
    expect($attendance->employees_id)->toBe($employee->id)
        ->and($attendance->real_entry)->toBe('2026-12-07 07:52:10')
        ->and($attendance->real_ending)->toBe('2026-12-07 16:05:44')
        ->and($attendance->employee_shift_entry)->toBe('2026-12-07 08:00:00')
        ->and($attendance->employee_shift_ending)->toBe('2026-12-07 16:00:00');
});

test('assigns the morning punch of a night shift to the previous day', function () {
    Employee::factory()->create([
        'company_employee_id' => '0000042',
        'monday_entry' => '20:00:00',
        'monday_ending' => '08:00:00',
        'tuesday_entry' => '20:00:00',
        'tuesday_ending' => '08:00:00',
    ]);

    $this->postJson('/api/attendance_upload', [
        'file' => checadorFile([
            ['42', '12/07/2026 19:31:55'],
            ['42', '12/08/2026 07:39:43'],
            ['42', '12/08/2026 19:51:11'],
        ]),
    ])->assertSuccessful()->assertJsonPath('created', 2);

    $records = Attendance::orderBy('id')->get(['employee_shift_entry', 'employee_shift_ending', 'real_entry', 'real_ending'])->toArray();

    expect($records)->toBe([
        ['employee_shift_entry' => '2026-12-07 20:00:00', 'employee_shift_ending' => '2026-12-08 08:00:00', 'real_entry' => '2026-12-07 19:31:55', 'real_ending' => '2026-12-08 07:39:43'],
        ['employee_shift_entry' => '2026-12-08 20:00:00', 'employee_shift_ending' => '2026-12-09 08:00:00', 'real_entry' => '2026-12-08 19:51:11', 'real_ending' => null],
    ]);
});

test('stores a single punch with the missing value empty', function () {
    Employee::factory()->create([
        'company_employee_id' => '0000003',
        'tuesday_entry' => '08:00:00',
        'tuesday_ending' => '16:00:00',
    ]);

    $this->postJson('/api/attendance_upload', [
        'file' => checadorFile([['03', '12/08/2026 07:20:19']]),
    ])->assertSuccessful();

    expect(Attendance::sole()->only(['real_entry', 'real_ending']))
        ->toBe(['real_entry' => '2026-12-08 07:20:19', 'real_ending' => null]);
});

test('skips punches of unknown employees and days without schedule', function () {
    Employee::factory()->create(['company_employee_id' => '0000003']);

    $this->postJson('/api/attendance_upload', [
        'file' => checadorFile([
            ['999', '12/07/2026 08:00:00'],
            ['03', '12/07/2026 08:00:00'],
        ]),
    ])
        ->assertSuccessful()
        ->assertJsonPath('created', 0)
        ->assertJsonCount(2, 'skipped')
        ->assertJsonPath('skipped.0.row', 2)
        ->assertJsonPath('skipped.1.row', 3);

    expect(Attendance::count())->toBe(0);
});

test('does not attach a rest day punch to the previous day shift', function () {
    Employee::factory()->create([
        'company_employee_id' => '0000003',
        'friday_entry' => '08:00:00',
        'friday_ending' => '16:00:00',
    ]);

    $this->postJson('/api/attendance_upload', [
        'file' => checadorFile([
            ['03', '12/11/2026 07:33:19'],
            ['03', '12/12/2026 07:28:29'],
        ]),
    ])->assertSuccessful()->assertJsonPath('skipped.0.row', 3);

    expect(Attendance::sole()->only(['real_entry', 'real_ending']))
        ->toBe(['real_entry' => '2026-12-11 07:33:19', 'real_ending' => null]);
});

test('uploading the same file twice does not duplicate records', function () {
    Employee::factory()->create([
        'company_employee_id' => '0000003',
        'monday_entry' => '08:00:00',
        'monday_ending' => '16:00:00',
    ]);

    $this->postJson('/api/attendance_upload', [
        'file' => checadorFile([['03', '12/07/2026 07:52:10']]),
    ])->assertJsonPath('created', 1);

    $this->postJson('/api/attendance_upload', [
        'file' => checadorFile([
            ['03', '12/07/2026 07:52:10'],
            ['03', '12/07/2026 16:05:44'],
        ]),
    ])->assertJsonPath('created', 0)->assertJsonPath('updated', 1);

    expect(Attendance::sole()->real_ending)->toBe('2026-12-07 16:05:44');
});

test('rejects files without the required columns', function () {
    $this->postJson('/api/attendance_upload', [
        'file' => checadorFile([], ['Usuario', 'Nombre', 'Fecha']),
    ])->assertUnprocessable()->assertJsonValidationErrors('file');
});

/**
 * Genera un registro crudo del checador (attlog .dat): ID alineado a la derecha, fecha y banderas separadas por tabuladores.
 *
 * @param  array<int, array{0: string, 1: string}>  $punches  [ID de usuario, Y-m-d H:i:s]
 */
function attlogFile(array $punches): UploadedFile
{
    $content = implode('', array_map(
        fn (array $punch): string => str_pad($punch[0], 9, ' ', STR_PAD_LEFT)."\t{$punch[1]}\t1\t0\t1\t0\r\n",
        $punches,
    ));

    return UploadedFile::fake()->createWithContent('1_attlog.dat', $content);
}

test('imports punches from the attlog dat format', function () {
    Employee::factory()->create([
        'company_employee_id' => '0000003',
        'monday_entry' => '08:00:00',
        'monday_ending' => '16:00:00',
    ]);

    $this->postJson('/api/attendance_upload', [
        'file' => attlogFile([
            ['03', '2026-12-07 07:52:10'],
            ['03', '2026-12-07 16:05:44'],
            ['100', '2026-12-07 08:00:00'],
        ]),
    ])
        ->assertSuccessful()
        ->assertJsonPath('created', 1)
        ->assertJsonPath('skipped.0.row', 3);

    expect(Attendance::sole()->only(['real_entry', 'real_ending']))
        ->toBe(['real_entry' => '2026-12-07 07:52:10', 'real_ending' => '2026-12-07 16:05:44']);
});

test('rejects files that are not xlsx or dat', function () {
    $this->postJson('/api/attendance_upload', [
        'file' => UploadedFile::fake()->createWithContent('checadas.csv', "03,2026-12-07 07:52:10\n"),
    ])->assertUnprocessable()->assertJsonValidationErrors('file');
});
