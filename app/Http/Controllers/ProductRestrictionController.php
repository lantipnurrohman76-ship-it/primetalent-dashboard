<?php

namespace App\Http\Controllers;

use App\Models\Product_restriction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductRestrictionController extends Controller
{
    public function index()
    {
        $restriction = Product_restriction::all();

        if ($restriction->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No restrictions found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Restrictions retrieved successfully',
            'data' => $restriction
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kol_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'is_allowed' => 'sometimes|string|in:allowed,not allowed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $restriction = Product_restriction::create([
            'kol_id' => $request->kol_id,
            'product_id' => $request->product_id,
            'is_allowed' => $request->is_allowed,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Restriction created successfully',
            'data' => $restriction
        ], 201);
    }

    public function show($id)
    {
        $restriction = Product_restriction::find($id);

        if (!$restriction) {
            return response()->json([
                'success' => false,
                'message' => 'Restriction not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Restriction retrieved successfully',
            'data' => $restriction
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $restriction = Product_restriction::find($id);

        if (!$restriction) {
            return response()->json([
                'success' => false,
                'message' => 'Restriction not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'kol_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'is_allowed' => 'sometimes|string|in:allowed,not allowed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->only([
            'kol_id',
            'product_id',
            'is_allowed',
        ]);

        $restriction->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Restriction updated successfully',
            'data' => $restriction
        ], 200);
    }

    public function destroy($id)
    {
        $restriction = Product_restriction::find($id);

        if (!$restriction) {
            return response()->json([
                'success' => false,
                'message' => 'Restriction not found'
            ], 404);
        }

        $restriction->delete();

        return response()->json([
            'success' => true,
            'message' => 'Restriction deleted successfully'
        ], 200);
    }
}
