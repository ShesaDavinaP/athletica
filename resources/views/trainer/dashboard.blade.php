@extends('template.app')

@section('content')
    <div class="container mt-5 pt-4">
        @if (Session::get('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ Session::get('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <h4 class="mb-5">Welcome, {{ Auth::user()->name }}</h5>

        <h4 class="mb-4 text-center fw-bold">Your Schedules</h4>

        <div class="row g-4 justify-content-center">
            @forelse ($schedules as $schedule)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="card h-100 bg-dark text-light border-0 shadow-sm rounded-3 overflow-hidden schedule-card">
                        <div class="position-relative">
                            @if ($schedule->class && $schedule->class->image)
                                <img src="{{ asset('storage/' . $schedule->class->image) }}"
                                    alt="{{ $schedule->class->class_name }}" class="card-img-top"
                                    style="height: 200px; object-fit: cover;">
                            @else
                                <div class="bg-secondary d-flex align-items-center justify-content-center"
                                    style="height: 200px;">
                                    <span class="text-light">No Image</span>
                                </div>
                            @endif
                        </div>

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-center mb-2">
                                {{ $schedule->class->class_name ?? 'Unknown Class' }}
                            </h5>

                            <p class="text-center mb-1 small">
                                <strong>Date:</strong> {{ $schedule->date }}
                            </p>
                            <p class="text-center mb-1 small">
                                <strong>Time:</strong> {{ $schedule->start_time }} - {{ $schedule->end_time }}
                            </p>
                            <p class="text-center mb-3 small">
                                <strong>Capacity:</strong> {{ $schedule->class->capacity ?? '-' }} Members
                            </p>
                        </div>
                    </div>

                    {{-- Detail section (expandable) --}}
                    <div id="detail-{{ $schedule->id }}"
                        class="detail-card bg-dark text-light p-3 mt-2 rounded-3 shadow-sm"
                        style="display: none; transition: all 0.3s ease;">
                        <p><strong>Description:</strong> {{ $schedule->class->description ?? 'No description.' }}</p>
                        <p><strong>Trainer:</strong> {{ $schedule->class->trainer->name ?? '-' }}</p>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-light">
                    <p>No schedules available yet.</p>
                </div>
            @endforelse
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('trainer.schedules.index') }}" class="btn btn-outline-light px-4">Manage Schedules</a>
        </div>
    </div>
@endsection
