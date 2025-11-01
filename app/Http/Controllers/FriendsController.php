<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\users;
use App\Http\Controllers\Session;

class FriendsController extends Controller
{
    public function showFriends(){
        $currentUserId = session('loginUser');
        $users = users::where('user_id', '<>',$currentUserId->user_id)->get();

        return view('flashcard.friend', compact('users'));
    }

    public function sendRequest(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,user_id',
        ]);

        $sender_id = Auth::id();
        $receiver_id = $request->receiver_id;

        // Kiểm tra xem đã gửi lời mời hay đã là bạn chưa
        $exists = friends::where(function($q) use($sender_id, $receiver_id) {
            $q->where('sender_id', $sender_id)->where('receiver_id', $receiver_id);
        })->orWhere(function($q) use($sender_id, $receiver_id) {
            $q->where('sender_id', $receiver_id)->where('receiver_id', $sender_id);
        })->exists();

        if ($exists) {
            return response()->json(['message' => 'Yêu cầu đã tồn tại hoặc đã là bạn'], 400);
        }

        // Tạo lời mời kết bạn
        friends::create([
            'sender_id' => $sender_id,
            'receiver_id' => $receiver_id,
            'status' => 'pending',
        ]);

        return response()->json(['message' => 'Đã gửi lời mời kết bạn']);
    }
}