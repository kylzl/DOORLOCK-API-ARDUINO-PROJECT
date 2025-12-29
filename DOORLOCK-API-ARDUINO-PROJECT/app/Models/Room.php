<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\DoorlockQrCode;
use Illuminate\Support\Str;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_number',
        'status',
        'door_status',
    ];

        public function doorlockQrCodes()
    {
        return $this->hasMany(QrCode::class, 'room_id', 'id');
    }
}
