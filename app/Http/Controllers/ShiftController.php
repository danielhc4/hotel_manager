<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shift;

class ShiftController extends Controller
{
    public function index(Request $request) {
        if($request->wantsJson()) {
            if($request->input('campo') !== null && $request->input('q') !== null ) {
                $validated = $request->validate([
					'campo' => ['required', 'in:name,monday_shift_entry,monday_shift_ending,tuesday_shift_entry,tuesday_shift_ending,wednesday_shift_entry,wednesday_shift_ending,thursday_shift_entry,thursday_shift_ending,friday_shift_entry,friday_shift_ending,saturday_shift_entry,saturday_shift_ending,sunday_shift_entry,sunday_shift_ending'],
					'q'     => ['required', 'string'],
				]);
                $shifts = Shift::query()
                ->where($validated['campo'], '=', $validated['q'])
                ->get();
                return response()->json($shifts);
            }
            else {
                $shifts = Shift::all();
                return response()->json($shifts);
            }
		}
        return view('shifts');
    }

    public function show(Request $request, int $id) {
		$shift = Shift::find($id);
		if($request->wantsJson()) {
			if (!$shift) {
				return response()->json(['message' => 'Departamento no encontrado'], 404);
			}
			return response()->json($shift);
		}
		return $shift;
	}

	public function update(Request $request) {
		$validated = $request->validate([
			'id' => 'required|int',
			'name' => 'required|string',
			'entry' => 'nullable|date_format:H:i:s',
            'ending' => 'nullable|date_format:H:i:s'
		]);
		$shift = Shift::find($validated['id']);
		$shift->update($validated);
		return response()->json($shift, 200);
	}

	public function store(Request $request) {
		$validated = $request->validate([
			'name' => 'required|string',
			'entry' => 'nullable|date_format:H:i:s',
            'ending' => 'nullable|date_format:H:i:s'
		]);
		$department = Shift::create($validated);
		return response()->json($department, 200);
	}

    public function destroy(Request $request, Shift $shift) {
        if($request->wantsJson()) {
            $shift->delete();
		    return response()->noContent();
        }
	}

    public function activeShifts() {
        $shift = Shift::query()
        ->where(function ($query) {
            $query->whereRaw('entry < ending')
                ->whereRaw('CURTIME() >= entry')
                ->whereRaw('CURTIME() < ending');
        })
        ->orWhere(function ($query) {
            $query->whereRaw('entry > ending')
                ->where(function ($query) {
                    $query->whereRaw('CURTIME() >= entry')
                        ->orWhereRaw('CURTIME() < ending');
                });
        })
        ->get();
        return $shift;
    }

    public function expiredShift() {
        /*
        $entry1 = '';
        $ending1 = '';
        switch(date('w')) {
            case 0:
                $entry1 = 'sunday_shift_entry';
                $ending1 = 'sunday_shift_ending';
            break;
            case 1:
                $entry1 = 'monday_shift_entry';
                $ending1 = 'monday_shift_ending';
            break;
            case 2:
                $entry1 = 'tuesday_shift_entry';
                $ending1 = 'tuesday_shift_ending';
            break;
            case 3:
                $entry1 = 'wednesday_shift_entry';
                $ending1 = 'wednesday_shift_ending';
            break;
            case 4:
                $entry1 = 'thursday_shift_entry';
                $ending1 = 'thursday_shift_ending';
            break;
            case 5:
                $entry1 = 'friday_shift_entry';
                $ending1 = 'friday_shift_ending';
            break;
            case 6:
                $entry1 = 'saturday_shift_entry';
                $ending1 = 'saturday_shift_ending';
            break;
        }

        $entry2 = '';
        $ending2 = '';
        switch(date('w')) {
            case 0:
                $entry2 = 'saturday_shift_entry';
                $ending2 = 'saturday_shift_ending';
            break;
            case 1:
                $entry2 = 'sunday_shift_entry';
                $ending2 = 'sunday_shift_ending';
            break;
            case 2:
                $entry2 = 'monday_shift_entry';
                $ending2 = 'monday_shift_ending';
            break;
            case 3:
                $entry2 = 'tuesday_shift_entry';
                $ending2 = 'tuesday_shift_ending';
            break;
            case 4:
                $entry2 = 'wednesday_shift_entry';
                $ending2 = 'wednesday_shift_ending';
            break;
            case 5:
                $entry2 = 'thursday_shift_entry';
                $ending2 = 'thursday_shift_ending';
            break;
            case 6:
                $entry2 = 'friday_shift_entry';
                $ending2 = 'friday_shift_ending';
            break;
        }

        $shifts1 = Shift::query()
        ->whereColumn($entry1, '<', $ending1)
        ->whereTime($ending1, '<', now()->format('H:i:s'))
        ->get();

        $shifts2 = Shift::query()
        ->whereColumn($entry2, '>', $ending2)
        ->whereTime($ending2, '<', now()->format('H:i:s'))
        ->get();

        return $shifts2->union($shifts1);
        */
        $expiredShifts = Shift::query()
    ->where(function ($query) {
        // Turnos que terminan el mismo día
        $query->whereColumn('entry', '<', 'ending')
            ->whereRaw('ending <= CURTIME()');
    })
    ->orWhere(function ($query) {
        // Turnos que cruzan la medianoche
        $query->whereColumn('entry', '>', 'ending')
            ->whereRaw('entry <= CURTIME()');
    })
    ->get();
    return $expiredShifts;
    }
}
