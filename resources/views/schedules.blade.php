@extends('template.app')

@section('content')
    <div class="container mt-5 pt-4">
        <h3 class="text-center text-warning mb-4 fw-bold">Class Schedules</h3>
        <div class="row g-4 justify-content-center">
            @forelse ($schedules as $schedule)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="card bg-dark text-light border-0 shadow-sm rounded-3 h-100 dashboard-card">
                        <div class="position-relative">
                            @if ($schedule->class && $schedule->class->image)
                                <img src="{{ asset('storage/' . $schedule->class->image) }}"
                                    alt="{{ $schedule->class->class_name }}" class="card-img-top"
                                    style="height: 200px; object-fit: cover;">
                            @else
                                <div class="d-flex align-items-center justify-content-center bg-secondary text-light"
                                    style="height: 200px;">
                                    <span>No Image</span>
                                </div>
                            @endif
                        </div>

                        <div class="card-body d-flex flex-column justify-content-between">
                            <div class="mb-3 text-center">
                                <h5 class="text-warning">{{ $schedule->class->class_name ?? 'Unknown Class' }}</h5>
                                <p class="small mb-1">Trainer: {{ $schedule->class->trainer->name ?? '-' }}</p>
                                <p class="small mb-1">Date: {{ \Carbon\Carbon::parse($schedule->date)->format('d M Y') }}
                                </p>
                                <p class="small mb-1">
                                    Time: {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}
                                    - {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                                </p>
                            </div>
                            @if (Auth::check())
                                <div class="text-center mt-auto">
                                <a href="#" class="btn btn-outline-warning btn-sm px-4">
                                    View Details
                                </a>
                            </div>
                            @else
                                <div class="text-center mt-auto">
                                <a href="{{ route('login.auth')}}" class="btn btn-outline-warning btn-sm px-4">
                                    View Details
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-light">
                    <p>No schedules available right now.</p>
                </div>
            @endforelse
        </div>
    </div>

    <style>
        .dashboard-card {
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 20px rgba(255, 255, 255, 0.1);
        }
    </style>
@endsection
