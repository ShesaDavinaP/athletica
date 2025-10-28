@extends('template.app')

@section('content')
    <div class="container mt-5 pt-4">
        @if (Session::get('success'))
            <div class="alert alert-success w-100">
                {{ Session::get('success') }} <b>Selamat Datang, {{ Auth::user()->name }}</b>
            </div>
        @endif

        <h3 class="text-light mb-4">Admin Dashboard</h3>
    </div>

    <div class="container my-5">
        <h3 class="text-center text-warning mb-4 fw-bold">All Classes</h3>
        <div class="row g-4 justify-content-center">
            @forelse ($classes as $class)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="card h-100 shadow-sm border-0 bg-dark text-light rounded-3 overflow-hidden dashboard-card">
                        <div class="position-relative">
                            @if ($class->image)
                                <img src="{{ asset('storage/' . $class->image) }}" alt="{{ $class->class_name }}"
                                    class="card-img-top" style="height: 220px; object-fit: cover;">
                            @else
                                <div class="d-flex align-items-center justify-content-center bg-secondary text-light"
                                    style="height: 220px;">
                                    <span>No Image</span>
                                </div>
                            @endif
                        </div>

                        <div class="card-body d-flex flex-column justify-content-between">
                            <div class="mb-3">
                                <h5 class="card-title text-warning text-center mb-2">{{ $class->class_name }}</h5>
                                <p class="text-center mb-1 small">
                                    Trainer: {{ $class->trainer->name ?? '-' }}
                                </p>
                                <p class="text-center mb-0 small">
                                    Capacity: {{ $class->capacity }} Members
                                </p>
                            </div>
                            <div class="text-center mt-auto">
                                <a href="#" class="btn btn-outline-warning btn-sm px-4">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-light">
                    <p>No classes available at the moment.</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="container my-5">
        <h3 class="text-center text-warning mb-4 fw-bold">All Trainers</h3>
        <div class="row g-4 justify-content-center">
            @forelse ($trainers as $trainer)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="card bg-dark text-light border-0 shadow-sm rounded-3 text-center p-3 h-100 dashboard-card">
                        <div class="mb-3">
                            <i class="bi bi-person-circle fs-1 text-warning"></i>
                        </div>
                        <h5 class="mb-1 text-warning">{{ $trainer->name }}</h5>
                        <p class="small mb-0">{{ $trainer->email }}</p>
                        <p class="small mb-0 text-secondary">{{ $trainer->phone ?? '-' }}</p>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-light">
                    <p>No trainers found.</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="container my-5">
        <h3 class="text-center text-warning mb-4 fw-bold">All Membership Packages</h3>
        <div class="row g-4 justify-content-center">
            @forelse ($memberships as $membership)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="card bg-dark text-light border-0 shadow-sm rounded-3 h-100 dashboard-card">
                        <div class="card-body text-center">
                            <h5 class="text-warning">{{ $membership->package_name }}</h5>
                            <p class="mb-1">Rp {{ number_format($membership->price, 0, ',', '.') }}</p>
                            <p class="small mb-2">Duration: {{ $membership->duration }} Bulan</p>
                            <p class="small">{{ $membership->description }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-light">
                    <p>No memberships available.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection

@push('script')
    <script>
        function toggleDetail(id) {
            const el = document.getElementById(id);
            if (el.style.display === "none" || el.style.display === "") {
                el.style.display = "block";
                el.style.opacity = 0;
                setTimeout(() => el.style.opacity = 1, 100);
            } else {
                el.style.opacity = 0;
                setTimeout(() => el.style.display = "none", 300);
            }
        }
    </script>

    <style>
        .dashboard-card {
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 20px rgba(255, 255, 255, 0.1);
        }

        .detail-card {
            animation: fadeIn 0.4s ease forwards;
            opacity: 0;
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
            }
        }
    </style>
@endpush
