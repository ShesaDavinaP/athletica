@extends('template.app')

@section('content')
    <div class="container mt-5 pt-4">
        <h3 class="text-center mb-4 fw-bold">Your Booking Tickets</h3>
        <div class="container card my-5 p-4 bg-dark">
            <div class="card-body">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane"
                            type="button" role="tab" aria-controls="home-tab-pane" aria-selected="true">Booked Status
                            Ticket</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile-tab-pane"
                            type="button" role="tab" aria-controls="profile-tab-pane" aria-selected="false">Attended
                            Status
                            Ticket</button>
                    </li>
                </ul>

                <div class="tab-content" id="myTabContent">

                    {{-- BOOKED --}}
                    <div class="tab-pane fade show active" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab">
                        <div class="container mt-4">
                            <h5 class="text-light">Booked Status Ticket Data</h5>
                            <div class="d-flex flex-wrap gap-3">
                                @foreach ($bookingBooked as $booked)
                                    <div class="ticket-card p-3 mb-3">
                                        <h4 class="fw-bold text-dark m-0 mb-2">
                                            {{ $booked->schedule->class->class_name }}
                                        </h4>

                                        <div class="ticket-info">
                                            <p><b>Date:</b> {{ \Carbon\Carbon::parse($booked->date)->format('d F Y') }}</p>
                                            <p><b>Time:</b> {{ $booked->schedule->start_time }} -
                                                {{ $booked->schedule->end_time }}</p>
                                            <p><b>Trainer:</b> {{ $booked->schedule->trainer->name ?? '-' }}</p>
                                            <p><b>Price:</b> Rp {{ number_format($booked->schedule->price, 0, ',', '.') }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- ATTENDED --}}
                    <div class="tab-pane fade" id="profile-tab-pane" role="tabpanel" aria-labelledby="profile-tab">
                        <div class="container mt-4">
                            <h5 class="text-light">Attended Status Ticket Data</h5>
                            <div class="d-flex flex-wrap gap-3">
                                @foreach ($bookingAttended as $attended)
                                    <div class="ticket-card p-3 mb-3">
                                        <h4 class="fw-bold text-dark m-0 mb-2">
                                            {{ $attended->schedule->class->class_name }}
                                        </h4>

                                        <div class="ticket-info">
                                            <p><b>Date:</b> {{ \Carbon\Carbon::parse($attended->date)->format('d M Y') }}
                                            </p>
                                            <p><b>Time:</b> {{ $attended->schedule->start_time }} -
                                                {{ $attended->schedule->end_time }}</p>
                                            <p><b>Trainer:</b> {{ $attended->schedule->trainer->name ?? '-' }}</p>
                                            <p><b>Price:</b> Rp
                                                {{ number_format($attended->schedule->price, 0, ',', '.') }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .ticket-card {
            background: #ffffff;
            border: 1px solid #333;
            border-radius: 12px;
            width: 260px;
            color: #ddd;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .ticket-info p {
            margin: 0;
            padding: 4px 0;
            font-size: 14px;
        }

        .ticket-card b {
            color: #ffbb55;
        }

        .ticket-card h4 {
            font-size: 18px;
            color: #ffdd88;
        }

        .d-flex.gap-3 {
            gap: 1.5rem !important;
        }
    </style>
@endsection
