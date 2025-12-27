<?php

namespace App\Http\Controllers;

use App\Models\Connection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ConnectionController extends Controller
{
    public function index()
    {
        $connection = Connection::all();

        if ($connection->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No connections found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Connections retrieved successfully',
            'data' => $connection
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kol_id' => 'required|exists:users,id',
            'talent_id' => 'required|exists:users,id',
            'status' => 'required|string|in:connected,disconnected,none',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $connection = Connection::create([
            'kol_id' => $request->kol_id,
            'talent_id' => $request->talent_id,
            'status' => $request->status,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Connection created successfully',
            'data' => $connection
        ], 201);
    }

    public function show($id)
    {
        $connection = Connection::find($id);

        if (!$connection) {
            return response()->json([
                'success' => false,
                'message' => 'Connection not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Connection retrieved successfully',
            'data' => $connection
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $connection = Connection::find($id);

        if (!$connection) {
            return response()->json([
                'success' => false,
                'message' => 'Connection not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'kol_id' => 'required|exists:users,id',
            'talent_id' => 'required|exists:users,id',
            'status' => 'required|string|in:connected,disconnected,none',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $connection->update($request->only([
            'kol_id',
            'talent_id',
            'status'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Connection updated successfully',
            'data' => $connection
        ], 200);
    }

    public function destroy($id)
    {
        $connection = Connection::find($id);

        if (!$connection) {
            return response()->json([
                'success' => false,
                'message' => 'Connection not found'
            ], 404);
        }

        $connection->delete();

        return response()->json([
            'success' => true,
            'message' => 'Connection deleted successfully'
        ], 200);
    }
}
