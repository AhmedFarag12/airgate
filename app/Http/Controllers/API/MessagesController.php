<?php

namespace App\Http\Controllers\API;

use App\Models\Message;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MessagesController extends Controller
{
    public function index()
    {
        $messages = Message::all();
        return response()->json($messages);
    }

    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'flight_id' => 'required|exists:flights,id',
        ]);

        $message = Message::create([
            'message' => $request->message,
            'seen' => $request->seen ?? false,
            'employee_id' => auth('employee')->id(),
            'flight_id' => $request->flight_id,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => $message,
        ], 201);
    }

    public function show($id)
    {
        $message = Message::find($id);

        if (!$message) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Message not found',
            ], 404);
        }

        return response()->json($message);
    }

    public function update(Request $request, $id)
    {
        $message = Message::find($id);

        if (!$message) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Message not found',
            ], 404);
        }

        $request->validate([
            'message' => 'sometimes|string',
            'seen' => 'sometimes|boolean',
        ]);

        $message->update($request->only(['message', 'seen']));

        return response()->json([
            'status' => 'success',
            'message' => $message,
        ]);
    }

    public function destroy($id)
    {
        $message = Message::find($id);

        if (!$message) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Message not found',
            ], 404);
        }

        $message->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Message deleted successfully',
        ]);
    }
}
