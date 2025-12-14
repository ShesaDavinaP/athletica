@extends('template.app')

@section('content')
    <div class="container mt-5 pt-4 mb-5">
        @if (Session::get('error'))
            <div class="alert alert-danger">{{ Session::get('error') }}</div>
        @endif
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-10">
                <div class="card text-light border-0 shadow-sm rounded-3" style="background-color:#343A40">

                    {{-- GAMBAR --}}
                    @if (isset($schedule) && $schedule->class->image)
                        <img src="{{ asset('storage/' . $schedule->class->image) }}" class="card-img-top"
                            style="height:260px; object-fit:cover;">
                    @elseif(isset($booking) && $booking->schedule->class->image)
                        <img src="{{ asset('storage/' . $booking->schedule->class->image) }}" class="card-img-top"
                            style="height:260px; object-fit:cover;">
                    @else
                        <div class="d-flex justify-content-center align-items-center bg-secondary" style="height:260px;">No
                            Image</div>
                    @endif

                    <div class="card-body">
                        <h3 class="fw-bold text-light">
                            {{ $schedule->class->class_name ?? $booking->schedule->class->class_name }}
                        </h3>
                        <p class="text-warning mb-1">
                            Trainer: <b>{{ $schedule->trainer->name ?? $booking->schedule->trainer->name ?? '-' }}</b>
                        </p>
                        <p class="small text-light">{{ $schedule->class->description ?? $booking->schedule->class->description }}</p>
                        <hr class="border-secondary">

                        <h5 class="fw-bold mb-3 text-light">Order Summary</h5>
                        <div class="bg-dark rounded-3 p-3">

                            <div class="d-flex justify-content-between">
                                <span class="text-secondary">Date</span>
                                <span class="text-light fw-bold">
                                    {{ \Carbon\Carbon::parse($schedule->date ?? $booking->date)->format('d F Y') }}
                                </span>
                            </div>

                            <div class="d-flex justify-content-between mt-2">
                                <span class="text-secondary">Time</span>
                                <span class="text-light fw-bold">
                                    {{ ($schedule->start_time ?? $booking->schedule->start_time) }} - {{ ($schedule->end_time ?? $booking->schedule->end_time) }}
                                </span>
                            </div>

                            <div class="d-flex justify-content-between mt-2">
                                <span class="text-secondary">Price</span>
                                <span class="text-success fw-bold">
                                    Rp {{ number_format(($schedule->price ?? $booking->schedule->price), 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="d-flex justify-content-between mt-2">
                                <span class="text-secondary">Remaining Capacity</span>
                                <span class="text-light fw-bold">
                                    {{ $remainingCapacity }} / {{ ($schedule->class->capacity ?? $booking->schedule->class->capacity) }}
                                </span>
                            </div>
                        </div>

                        {{-- Jika datang dari schedule (belum ada booking) -> booking null --}}
                        @php
                            $bookingId = $booking->id ?? null;
                            $scheduleId = $schedule->id ?? ($booking->schedule->id ?? null);
                        @endphp

                        <input type="hidden" name="booking_id" value="{{ $bookingId }}" id="booking_id">
                        <input type="hidden" name="schedule_id" value="{{ $scheduleId }}" id="schedule_id">

                        <div class="text-center mt-4">
                            <button id="btn-pay" class="btn btn-outline-light px-4" onclick="payNow()">
                                Pay Now
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('script')
    <script>
        function payNow() {
            const bookingId = $("#booking_id").val();
            const scheduleId = $("#schedule_id").val();

            // helper: buat QR
            function createQRFor(bookingIdInner) {
                $.ajax({
                    url: "{{ route('bookings.qrcode') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        booking_id: bookingIdInner
                    },
                    success: function(response) {
                        // booking_id mungkin ada di response.data.booking_id atau response.data.booking_id
                        // tapi buat redirect ke halaman payment berdasarkan bookingIdInner
                        window.location.href = `/bookings/${bookingIdInner}/payment`;
                    },
                    error: function(xhr) {
                        if (xhr.status === 400 && xhr.responseJSON) {
                            alert(xhr.responseJSON.message || 'Kapasitas tidak mencukupi.');
                            // reload biar angka kapasitas terbaru terlihat
                            location.reload();
                        } else {
                            alert("Terjadi kesalahan saat membuat QR!");
                            console.error(xhr.responseText);
                        }
                    }
                });
            }

            // Jika booking sudah ada -> langsung buat QR
            if (bookingId) {
                createQRFor(bookingId);
                return;
            }

            // Kalau belum ada booking: buat booking dulu
            if (!scheduleId) {
                alert("Gagal: schedule tidak ditemukan.");
                return;
            }

            $("#btn-pay").prop('disabled', true).text('Processing...');

            $.ajax({
                url: "{{ route('bookings.store') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    schedule_id: scheduleId
                },
                success: function(response) {
                    const newBookingId = response.data.id;
                    // lalu generate QR
                    createQRFor(newBookingId);
                },
                error: function(xhr) {
                    $("#btn-pay").prop('disabled', false).text('Pay Now');
                    if (xhr.status === 400 && xhr.responseJSON) {
                        alert(xhr.responseJSON.message || 'Kapasitas tidak mencukupi.');
                        // reload biar kapasitas terupdate
                        location.reload();
                    } else {
                        alert("Gagal membuat booking!");
                        console.error(xhr.responseText);
                    }
                }
            });
        }
    </script>
@endpush
