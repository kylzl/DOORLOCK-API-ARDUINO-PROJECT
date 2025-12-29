<?php

namespace App\Http\Controllers;
use App\Models\Room;
use App\Models\Qrcode;
use Illuminate\Support\Str;

use Illuminate\Http\Request;

class RoomsController extends Controller
{
    public function index()
{
    $rooms = Room::all();
    return view('rooms.index', compact('rooms'));
}

public function updateStatus(Request $request, Room $room)
{
    // Validate status
    $request->validate([
        'status' => 'required|in:vacant,occupied,maintenance',
    ]);

    // Update only if status actually changed
    $originalStatus = $room->status;
    $room->status = $request->status;
    $room->save(); 

    if ($room->status === 'occupied' && $originalStatus !== 'occupied') {
        Qrcode::create([
            'room_id' => $room->id,
            'qr_code_id' => Str::uuid(),
            'qr_payload' => encrypt("room:{$room->id}"),
            'qr_hash' => hash('sha256', "room:{$room->id}"),
            'valid_from' => now(),
            'valid_until' => now()->addDays(1),
            'status' => 'active',
        ]);
    }

    return redirect()->route('rooms.index')->with('success', 'Room status updated.');
}
}
