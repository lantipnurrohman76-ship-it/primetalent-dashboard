<?php

namespace App\Http\Controllers;

use App\Models\Premium_Access;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PremiumAccessController extends Controller
{
    public function index()
    {
        $premium = Premium_Access::all();

        if ($premium->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No premium access records found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Premium access retrieved successfully',
            'data' => $premium
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kol_id' => 'required|exists:users,id',
            'talent_id' => 'required|exists:users,id',
            'status' => 'required|string|in:active,revoked,none',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $premium = Premium_Access::create($request->only([
            'kol_id',
            'talent_id',
            'status',
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Premium access created successfully',
            'data' => $premium
        ], 201);
    }

    public function show($id)
    {
        $premium = Premium_Access::find($id);

        if (!$premium) {
            return response()->json([
                'success' => false,
                'message' => 'Record not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Record retrieved successfully',
            'data' => $premium
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $premium = Premium_Access::find($id);

        if (!$premium) {
            return response()->json([
                'success' => false,
                'message' => 'Record not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'kol_id' => 'required|exists:users,id',
            'talent_id' => 'required|exists:users,id',
            'status' => 'required|string|in:active,revoked,none',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $premium->update($request->only([
            'kol_id',
            'talent_id',
            'status',
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Record updated successfully',
            'data' => $premium
        ], 200);
    }

    public function destroy($id)
    {
        $premium = Premium_Access::find($id);

        if (!$premium) {
            return response()->json([
                'success' => false,
                'message' => 'Record not found'
            ], 404);
        }

        $premium->delete();

        return response()->json([
            'success' => true,
            'message' => 'Record deleted successfully'
        ], 200);
    }
}
