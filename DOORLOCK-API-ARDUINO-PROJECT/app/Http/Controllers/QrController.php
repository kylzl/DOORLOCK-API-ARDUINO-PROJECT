<?php

namespace App\Http\Controllers;

use App\Models\Qrcode;
use Illuminate\Http\Request;

class QrController extends Controller
{
    public function show(Qrcode $qr)
    {
        // Display the QR payload or generate a QR code image
        return view('qr.show', compact('qr'));
    }
}
