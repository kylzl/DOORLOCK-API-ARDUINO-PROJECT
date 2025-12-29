<!DOCTYPE html>
<html>
<head>
    <title>Room Status Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Door Lock with API Integration System</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>Room Number</th>
            <th>Status</th>
            <th>Door</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($rooms as $room)
            @php
                $latestQr = $room->doorlockQrCodes()->latest()->first();
            @endphp
            <tr>
                <td>{{ $room->room_number }}</td>
                <td>
                    <form method="POST" action="{{ route('rooms.updateStatus', $room->id) }}">
                        @csrf
                        <select name="status" class="form-select">
                            <option value="vacant" {{ $room->status === 'vacant' ? 'selected' : '' }}>Vacant</option>
                            <option value="occupied" {{ $room->status === 'occupied' ? 'selected' : '' }}>Occupied</option>
                            <option value="maintenance" {{ $room->status === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                        </select>
                </td>
                <td>{{ ucfirst($room->door_status) }}</td>
                <td class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm">Update</button>
                    </form>

                    <!-- Only show View QR button if QR exists -->
                    @if($latestQr)
                        <a href="{{ route('qr.view', $latestQr->id) }}" class="btn btn-success btn-sm">View QR</a>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
</body>
</html>
