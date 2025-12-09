@extends('template.app')

@section('content')
    <div class="container mt-5 pt-4">
        @if (Session::get('success'))
            <div class="alert alert-success w-100">
                {{ Session::get('success') }} <b>Selamat Datang, {{ Auth::user()->name }}</b>
            </div>
        @endif
    </div>

    <div class="container my-5">
        <h3 class="text-center mb-4 fw-bold">Bookings Graphic</h3>
        <div class="row g-4 justify-content-center">
            <div class="row mt-5 justify-content-center">
                <div class="col-6">
                    <canvas id="chartBar"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="container my-5">
        <h3 class="text-center mb-4 fw-bold">All Classes</h3>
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
                                <h5 class="card-title text-light text-center mb-2">{{ $class->class_name }}</h5>
                                <p class="text-center mb-1 small">
                                    Trainer: {{ $class->trainer->name ?? '-' }}
                                </p>
                                <p class="text-center mb-0 small">
                                    Capacity: {{ $class->capacity }} Members
                                </p>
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
        <h3 class="text-center mb-4 fw-bold">All Trainers</h3>
        <div class="row g-4 justify-content-center">
            @forelse ($trainers as $trainer)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="card bg-dark text-light border-0 shadow-sm rounded-3 text-center p-3 h-100 dashboard-card">
                        <div class="mb-3">
                            <i class="bi bi-person-circle fs-1 text-light"></i>
                        </div>
                        <h5 class="mb-1 text-light">{{ $trainer->name }}</h5>
                        <p class="small mb-0">{{ $trainer->email }}</p>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-light">
                    <p>No trainers found.</p>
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
        };

        let labels = null;
        let data = null;
        $(function() {
            $.ajax({
                url: "{{ route('admin.chart') }}",
                method: "GET",
                success: function(response) {
                    labels = response.labels;
                    data = response.data;
                    chartBar();
                },
                error: function(err) {
                    alert('Gagal mengambil data untuk grafik!');
                }
            })
        });

        const ctx = document.getElementById('chartBar');

        function chartBar() {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Booking Bulan Ini',
                        data: data,
                        borderWidht: 1,
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            })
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
