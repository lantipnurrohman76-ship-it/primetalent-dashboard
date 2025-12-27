<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class InvitationController extends Controller
{
    public function index()
    {
        $invitation = Invitation::all();

        if ($invitation->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No invitation found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Invitation retrieved successfully',
            'data' => $invitation
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kol_id' => 'required|exists:users,id',
            'talent_user_id' => 'required|exists:users,id',
            'invited_email' => 'required|string|email|max:255|unique:invitation,invited_email',
            'invited_token' => 'required|string',
            'status' => 'required|string|in:pending,accepted,rejected',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $invite = Invitation::create([
            'kol_id' => $request->kol_id,
            'talent_user_id' => $request->talent_user_id,
            'invited_email' => $request->invited_email,
            'invited_token' => $request->token,
            'status' => $request->status,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Invitation created successfully',
            'data' => $invite
        ], 201);
    }

    public function show($id)
    {
        $invite = Invitation::find($id);

        if (!$invite) {
            return response()->json([
                'success' => false,
                'message' => 'Invitation not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Invitation retrieved successfully',
            'data' => $invite
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $invite = Invitation::find($id);

        if (!$invite) {
            return response()->json([
                'success' => false,
                'message' => 'Invitation not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'kol_id' => 'required|exists:users,id',
            'talent_user_id' => 'required|exists:users,id',
            'invited_email' => 'required|string|email|max:255|unique:invitation,invited_email,' . $id . ',id',
            'invited_token' => 'required|string',
            'status' => 'required|string|in:pending,accepted,rejected',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $invite->update($request->only([
            'kol_id',
            'talent_user_id',
            'invited_email',
            'invited_token',
            'status',
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Invitation updated successfully',
            'data' => $invite
        ], 200);
    }

    public function destroy($id)
    {
        $invite = Invitation::find($id);

        if (!$invite) {
            return response()->json([
                'success' => false,
                'message' => 'Invitation not found'
            ], 404);
        }

        $invite->delete();

        return response()->json([
            'success' => true,
            'message' => 'Invitation deleted successfully'
        ], 200);
    }
}
