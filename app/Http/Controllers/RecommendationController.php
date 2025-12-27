<?php

namespace App\Http\Controllers;

use App\Models\Recommendation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RecommendationController extends Controller
{
    public function index()
    {
        $recom = Recommendation::all();

        if ($recom->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No recommendations found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Recommendations retrieved successfully',
            'data' => $recom
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kol_id' => 'required|exists:users,id',
            'talent_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $recom = Recommendation::create([
            'kol_id' => $request->kol_id,
            'talent_id' => $request->talent_id,
            'product_id' => $request->product_id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Recommendation created successfully',
            'data' => $recom
        ], 201);
    }

    public function show($id)
    {
        $recom = Recommendation::find($id);

        if (!$recom) {
            return response()->json([
                'success' => false,
                'message' => 'Recommendation not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Recommendation retrieved successfully',
            'data' => $recom
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $recom = Recommendation::find($id);

        if (!$recom) {
            return response()->json([
                'success' => false,
                'message' => 'Recommendation not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'kol_id' => 'required|exists:users,id',
            'talent_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $recom->update([
            'kol_id' => $request->kol_id,
            'talent_id' => $request->talent_id,
            'product_id' => $request->product_id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Recommendation updated successfully',
            'data' => $recom
        ], 200);
    }

    public function destroy($id)
    {
        $recom = Recommendation::find($id);

        if (!$recom) {
            return response()->json([
                'success' => false,
                'message' => 'Recommendation not found'
            ], 404);
        }

        $recom->delete();

        return response()->json([
            'success' => true,
            'message' => 'Recommendation deleted successfully'
        ], 200);
    }
}
