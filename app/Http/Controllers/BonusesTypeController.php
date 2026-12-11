<?php

namespace App\Http\Controllers;

use App\Models\BonusesType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class BonusesTypeController extends Controller
{
    public function index(Request $request): JsonResponse|View
    {
        $bonusesTypes = BonusesType::all();
        if ($request->wantsJson()) {
            return response()->json($bonusesTypes);
        }

        return view('bonusestypes');
    }

    public function show(Request $request, int $id): JsonResponse|BonusesType|null
    {
        $bonusesType = BonusesType::find($id);

        if ($request->wantsJson()) {
            if (! $bonusesType) {
                return response()->json(['message' => 'Tipo de bono no encontrado'], 404);
            }

            return response()->json($bonusesType);
        }

        return $bonusesType;
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'int'],
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'amount' => ['required', 'numeric', 'min:0', 'max:99999999.99', 'decimal:0,2'],
        ]);
        $bonusesType = BonusesType::findOrFail($validated['id']);
        $bonusesType->update($validated);

        return response()->json($bonusesType, 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'amount' => ['required', 'numeric', 'min:0', 'max:99999999.99', 'decimal:0,2'],
        ]);
        $bonusesType = BonusesType::create($validated);

        return response()->json($bonusesType, 200);
    }

    public function destroy(BonusesType $bonusesType): Response
    {
        $bonusesType->delete();

        return response()->noContent();
    }
}
