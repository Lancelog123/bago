<?php

namespace App\Http\Controllers;

use App\Models\PondSupply;
use Illuminate\Http\Request;

class PondSupplyController extends Controller
{
    /**
     * List pond supplies
     * - Workers see only their requests (based on worker_id passed from frontend)
     * - Admin sees all (if worker_id not provided)
     */
    public function index(Request $request)
    {
        $query = PondSupply::with(['pond', 'user']); // eager load relationships

        if ($request->worker_id) {
            $query->where('user_id', $request->worker_id);
        }

        if ($request->pond_id) {
            $query->where('pond_id', $request->pond_id);
        }

        return response()->json($query->orderBy('created_at', 'desc')->get());
    }

    /**
     * Worker submits a new pond supply request
     */
    public function store(Request $request)
    {
        $request->validate([
            'worker_id' => 'required|exists:users,id',
            'pond_id'   => 'required|exists:ponds,id',
            'item'      => 'required|string|max:255',
            'quantity'  => 'required|numeric|min:0.1',
        ]);

        $supply = PondSupply::create([
            'pond_id'   => $request->pond_id,
            'user_id'   => $request->worker_id,
            'item'      => $request->item,
            'quantity'  => $request->quantity,
            'status'    => 'pending',
        ]);

        $supply->load(['pond', 'user']);

        return response()->json($supply, 201);
    }

    /**
     * Admin approves or rejects a pond supply request
     */
    public function updateStatus(Request $request, PondSupply $supply)
    {
        $request->validate([
            'status'     => 'required|in:approved,rejected',
            'unit_price' => 'required_if:status,approved|numeric|min:0',
        ]);

        if ($request->status === 'approved' && is_null($request->unit_price)) {
            return response()->json(['error' => 'Unit price is required to approve'], 422);
        }

        $supply->update([
            'status'     => $request->status,
            'unit_price' => $request->unit_price ?? $supply->unit_price,
        ]);

        $supply->load(['pond', 'user']);
        return response()->json($supply);
    }
}
