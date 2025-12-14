@extends('template.app')

@section('content')
    <div class="container d-flex justify-content-center mt-5 pt-4 mb-5">
        <div class="ticket-card shadow-lg">
            <div class="ticket-header">
                <h3 class="fw-bold m-0 text-light">{{ $booking->schedule->class->class_name ?? '-' }}</h3>
                <p class="m-0">Booking ID: #{{ $booking->id }}</p>
            </div>
            <div class="ticket-body">
                <div class="row">
                    <div class="col-md-6 text-center border-end">
                        <img src="{{ asset('storage/' . $booking['bookingPayment']['qrcode']) }}" width="180"
                            class="my-5">
                    </div>

                    <div class="col-md-6 ps-4">
                        <p><b>Date:</b><br>{{ \Carbon\Carbon::parse($booking->date)->format('d F Y') }}</p>
                        <p><b>Time:</b><br>{{ $booking->schedule->start_time }} - {{ $booking->schedule->end_time }}</p>
                        <p><b>Trainer:</b><br>{{ $booking->schedule->trainer->name ?? '-' }}</p>
                        <p><b>Price:</b><br>Rp {{ number_format($booking->schedule->price, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
            <div class="ticket-footer text-center">
                <p class="small text-muted m-0">Tunjukkan tiket ini saat memasuki kelas</p>
            </div>
        </div>
    </div>
    <div class="text-center text-dark mt-4">
        <a href="{{ route('bookings.export.pdf', $booking['id']) }}" class="btn btn-outline-dark px-4">Download (.pdf)</a>
    </div>
    <style>
        .ticket-card {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            width: 500px;
            position: relative;
        }

        .ticket-header {
            background: #343A40;
            color: #fff;
            text-align: center;
            padding: 20px;
        }

        .ticket-body {
            padding: 20px 25px;
            background: #f9f9f9;
        }

        .ticket-footer {
            background: #e9ecef;
            padding: 10px;
            position: relative;
        }
    </style>
@endsection
