<?php

namespace App\Http\Controllers\AdminPanel;

use App\Models\Message;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MessagesController extends Controller
{
    public function index()
    {
        $messages = Message::with('employee', 'flight')->get();

        return view('AdminPanel.messages.index', get_defined_vars());
    }

    public function updateSeen($id)
    {
        $message = Message::find($id);

        if (!$message) {
            return redirect()->back()->with('error', 'Message not found.');
        }

        $message->seen = true;
        $message->save();

        return redirect()->back()->with('success', 'Message marked as seen.');
    }
    public function destroy($id)
    {
        $message = Message::findOrFail($id);
        $message->delete();

        return redirect()->back()->with('success', __('lang.message_deleted_successfully'));
    }
}
