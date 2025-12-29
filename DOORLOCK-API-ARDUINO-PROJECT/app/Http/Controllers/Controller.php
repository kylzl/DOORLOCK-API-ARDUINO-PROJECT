<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\DoorlockQrCode;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

abstract class Controller {
    /**
     * Mark a room as occupied and generate a QR code.
     */
    public function checkIn(Request $request, $roomId)
    {
        $roomId = 101;
        $room = Room::findOrFail($roomId);

        if ($room->status === 'vacant') {

            $room->status = 'occupied';
            $room->save(); 

            DoorlockQrCode::create([
                'room_id' => $room->id,
                'qr_code_id' => Str::uuid(),
                'qr_payload' => encrypt("room:{$room->id}"),
                'qr_hash' => hash('sha256', "room:{$room->id}"),
                'valid_from' => now(),
                'valid_until' => now()->addDays(1),
                'status' => 'active',
            ]);

            return response()->json([
                'message' => "Room {$room->room_number} is now occupied and QR code generated."
            ]);
        }

        return response()->json([
            'message' => "Room {$room->room_number} is already occupied."
        ], 400);
    }
}
