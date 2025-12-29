<!DOCTYPE html>
<html>
<head>
    <title>View QR Code</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .qr-card {
            max-width: 400px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        .qr-code {
            margin: 20px 0;
        }
        .qr-info p {
            word-break: break-all;
        }
        .back-btn {
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="qr-card">
    <h3 class="mb-3">QR Code for Room #{{ $qr->room_id }}</h3>

    <!-- Generate QR Code Image -->
    <div class="qr-code">
        <img src="https://api.qrserver.com/v1/create-qr-code/?data={{ urlencode($qr->qr_payload) }}&size=200x200" alt="QR Code">
    </div>

    <div class="qr-info text-center">
        <!-- <p><strong>QR Code ID:</strong> {{ $qr->qr_code_id }}</p>
        <p><strong>Payload:</strong> {{ $qr->qr_payload }}</p> -->
        <p><strong>Valid From:</strong> {{ $qr->valid_from }}</p>
        <p><strong>Valid Until:</strong> {{ $qr->valid_until }}</p>
    </div>

    <!-- Back Button -->
    <button class="btn btn-primary back-btn" onclick="window.history.back()">Return</button>
</div>
</body>
</html>
