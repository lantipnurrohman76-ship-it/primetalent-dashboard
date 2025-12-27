<?php

namespace App\Http\Controllers;

use App\Models\Performance_Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PerformanceReportController extends Controller
{
    public function index()
    {
        $performance = Performance_Report::all();

        if ($performance->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No performance reports found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Performance reports retrieved successfully',
            'data' => $performance
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kol_id' => 'required|exists:users,id',
            'talent_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'clicks' => 'required|integer|min:0',
            'commission' => 'required|numeric',
            'report_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $report = Performance_Report::create($request->only([
            'kol_id',
            'talent_id',
            'product_id',
            'clicks',
            'commission',
            'report_date',
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Performance report created successfully',
            'data' => $report
        ], 201);
    }

    public function show($id)
    {
        $report = Performance_Report::find($id);

        if (!$report) {
            return response()->json([
                'success' => false,
                'message' => 'Report not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Report retrieved successfully',
            'data' => $report
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $report = Performance_Report::find($id);

        if (!$report) {
            return response()->json([
                'success' => false,
                'message' => 'Report not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'kol_id' => 'required|exists:users,id',
            'talent_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'clicks' => 'required|integer|min:0',
            'commission' => 'required|numeric',
            'report_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $report->update($request->only([
            'kol_id',
            'talent_id',
            'product_id',
            'clicks',
            'commission',
            'report_date',
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Performance report updated successfully',
            'data' => $report
        ], 200);
    }

    public function destroy($id)
    {
        $report = Performance_Report::find($id);

        if (!$report) {
            return response()->json([
                'success' => false,
                'message' => 'Report not found'
            ], 404);
        }

        $report->delete();

        return response()->json([
            'success' => true,
            'message' => 'Performance report deleted successfully'
        ], 200);
    }
}
