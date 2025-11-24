<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    // 🟢 Get all reports
    public function index()
    {
        $reports = Report::join('ponds', 'reports.pond_id', '=', 'ponds.id')
            ->join('users', 'reports.worker_id', '=', 'users.id')
            ->select(
                'reports.*',
                'ponds.name as pond_name',
                'users.fullname as worker_name'
            )
            ->orderBy('reports.created_at', 'desc')
            ->get();

        return response()->json(['data' => $reports]);
    }

    // 🟡 Create new report
    public function store(Request $request)
    {
        $request->validate([
            'pond_id' => 'required|integer',
            'worker_id' => 'required|integer',
            'reason' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('reports', 'public');
        }

        $report = Report::create([
            'pond_id' => $request->pond_id,
            'worker_id' => $request->worker_id,
            'reason' => $request->reason,
            'image' => $imagePath,
        ]);

        return response()->json([
            'message' => 'Report submitted successfully!',
            'data' => $report
        ], 201);
    }

    // 🟠 Update report status
    public function update(Request $request, $id)
    {
        $report = Report::findOrFail($id);

        $request->validate([
            'status' => 'required|in:Pending,Reviewed,Resolved',
        ]);

        $report->update([
            'status' => $request->status,
        ]);

        return response()->json(['message' => 'Report updated successfully', 'data' => $report]);
    }

    // 🔴 Delete a report
    public function destroy($id)
    {
        $report = Report::findOrFail($id);
        $report->delete();

        return response()->json(['message' => 'Report deleted successfully']);
    }
}
