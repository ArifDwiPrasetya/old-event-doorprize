<?php

namespace App\Http\Controllers;

use App\Models\PrizeWinner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrizeWinnerController extends Controller
{
    public function storeWinners(Request $request, $id)
    {
        $data = $request->validate([
            'winners' => 'required|array',
            'winners.*.registration_id' => 'required|exists:registrations,id',
        ]);

        DB::beginTransaction();
        try {
            foreach ($data['winners'] as $winnerData) {
                PrizeWinner::create([
                    'registration_id' => $winnerData['registration_id'],
                    'prize_id' => $id,
                ]);
            }

            DB::commit();
            return response()->json(['message' => 'Winners saved successfully'], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to save winners', 'details' => $e->getMessage()], 500);
        }
    }
}
