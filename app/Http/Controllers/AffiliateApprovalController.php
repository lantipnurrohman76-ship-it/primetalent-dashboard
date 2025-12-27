<?php

namespace App\Http\Controllers;

use App\Models\Affiliate_Approval;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AffiliateApprovalController extends Controller
{
    public function index()
    {
        $affiliate = Affiliate_Approval::all();

        if ($affiliate->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No affiliate approvals found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Affiliate approvals retrieved successfully',
            'data' => $affiliate
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'talent_id' => 'required|exists:users,id',
            'kol_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'status' => 'required|string|in:approved,pending,rejected',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $approval = Affiliate_Approval::create([
            'talent_id' => $request->talent_id,
            'kol_id' => $request->kol_id,
            'product_id' => $request->product_id,
            'status' => $request->status,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Affiliate approval created successfully',
            'data' => $approval
        ], 201);
    }

    public function show($id)
    {
        $approval = Affiliate_Approval::find($id);

        if (!$approval) {
            return response()->json([
                'success' => false,
                'message' => 'Affiliate approval not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Affiliate approval retrieved successfully',
            'data' => $approval
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $approval = Affiliate_Approval::find($id);

        if (!$approval) {
            return response()->json([
                'success' => false,
                'message' => 'Affiliate approval not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'talent_id' => 'required|exists:users,id',
            'kol_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'status' => 'required|string|in:approved,pending,rejected',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $approval->update($request->only([
            'talent_id',
            'kol_id',
            'id',
            'status'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Affiliate approval updated successfully',
            'data' => $approval
        ], 200);
    }

    public function destroy($id)
    {
        $approval = Affiliate_Approval::find($id);

        if (!$approval) {
            return response()->json([
                'success' => false,
                'message' => 'Affiliate approval not found'
            ], 404);
        }

        $approval->delete();

        return response()->json([
            'success' => true,
            'message' => 'Affiliate approval deleted successfully'
        ], 200);
    }
}
