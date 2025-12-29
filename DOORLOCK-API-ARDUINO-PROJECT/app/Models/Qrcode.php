<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Qrcode extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id',
        'qr_code_id',
        'qr_payload',
        'qr_hash',
        'valid_from',
        'valid_until',
        'status',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
