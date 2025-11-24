<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BreederStockingLog;
use App\Models\Net;

class BreederStockingLogController extends Controller
{
    // ✅ Create a new breeder stocking log
    public function store(Request $request)
    {
        $request->validate([
            'user_id'        => 'required|exists:users,id',
            'pond_id'        => 'required|exists:ponds,id',
            'species'        => 'required|string',
            'male_quantity'  => 'required|integer|min:0',
            'female_quantity'=> 'required|integer|min:0',
            'action_type'    => 'required|string',
            'action_date'    => 'required|date',
            'hapa_name'      => 'nullable|string',
        ]);

        // ✅ Create breeder stocking log (no net used)
        $log = BreederStockingLog::create([
            'user_id'         => $request->user_id,
            'pond_id'         => $request->pond_id,
            'species'         => $request->species,
            'male_quantity'   => $request->male_quantity,
            'female_quantity' => $request->female_quantity,
            'action_type'     => $request->action_type,
            'action_date'     => $request->action_date,
        ]);

        return response()->json([
            'message' => 'Breeder stocking log created successfully.',
            'log'     => $log
        ], 201);
    }

    // ✅ Get all breeder stocking logs
    public function index(Request $request)
    {
        $query = BreederStockingLog::with('pond', 'user');

        if ($request->has('pond_id')) {
            $query->where('pond_id', $request->pond_id);
        }

        $logs = $query->orderBy('action_date', 'desc')->get();

        return response()->json(['data' => $logs]);
    }

    // ✅ Get logs by worker
    public function getByWorker($pond_id, $user_id)
    {
        $logs = BreederStockingLog::with('pond', 'user')
            ->where('pond_id', $pond_id)
            ->where('user_id', $user_id)
            ->orderBy('action_date', 'desc')
            ->get();

        return response()->json(['data' => $logs]);
    }

    // ✅ Delete breeder stocking log
    public function destroy($id)
    {
        $log = BreederStockingLog::find($id);

        if (!$log) {
            return response()->json(['message' => 'Breeder stocking not found'], 404);
        }

        $log->delete();

        return response()->json(['message' => 'Breeder stocking deleted successfully.']);
    }
}
