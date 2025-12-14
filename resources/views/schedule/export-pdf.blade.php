<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Ticket</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 20px;
        }

        .ticket-card {
            width: 100%;
            max-width: 480px;
            margin: auto;
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.15);
        }

        .ticket-header {
            background: #343A40;
            padding: 18px;
            text-align: center;
            color: #fff;
        }

        .ticket-header h2 {
            margin: 0;
            font-size: 20px;
            font-weight: bold;
        }

        .ticket-header small {
            font-size: 12px;
            opacity: .8;
        }

        .ticket-body {
            padding: 20px;
            background: #fafafa;
        }

        .row {
            width: 100%;
        }

        .col-left,
        .col-right {
            align-items: center;
        }

        .col-left img {
            width: 150px;
            margin-top: 20px;
        }

        .col-right p {
            margin: 5px 0 10px;
            font-size: 14px;
        }

        .label {
            font-weight: bold;
            color: #333;
        }

        .ticket-footer {
            background: #eeeeee;
            text-align: center;
            padding: 10px;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>

<body>
    <div class="ticket-card">
        <div class="ticket-header">
            <h2>{{ $booking->schedule->class->class_name }}</h2>
            <small>Booking ID: #{{ $booking->id }}</small>
        </div>
        <div class="ticket-body">
            <div class="row">
                <div class="col-left" style="text-align: center;">
                    <img src="{{ $booking->qr_path }}">
                </div>

                <div class="col-right">
                    <p><span class="label">Date:</span><br>
                        {{ \Carbon\Carbon::parse($booking->date)->format('d F Y') }}</p>

                    <p><span class="label">Time:</span><br>
                        {{ $booking->schedule->start_time }} - {{ $booking->schedule->end_time }}</p>

                    <p><span class="label">Trainer:</span><br>
                        {{ $booking->schedule->trainer->name ?? '-' }}</p>

                    <p><span class="label">Price:</span><br>
                        Rp {{ number_format($booking->schedule->price, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
        <div class="ticket-footer">
            Tunjukkan tiket ini saat memasuki kelas.
        </div>
    </div>
</body>
</html>
