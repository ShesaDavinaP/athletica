@extends('template.app')

@section('content')
    <div class="container mt-5 pt-4 mb-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-10">
                <div class="card text-light border-0 shadow-sm rounded-3" style="background-color:#343A40">

                    {{-- GAMBAR --}}
                    @if ($booking->schedule->class->image)
                        <img src="{{ asset('storage/' . $booking->schedule->class->image) }}" class="card-img-top"
                            style="height:260px; object-fit:cover;">
                    @else
                        <div class="d-flex justify-content-center align-items-center bg-secondary" style="height:260px;">No
                            Image</div>
                    @endif

                    <div class="card-body">
                        <h3 class="fw-bold text-light">
                            {{ $booking->schedule->class->class_name }}
                        </h3>
                        <p class="text-warning mb-1">
                            Trainer: <b>{{ $booking->schedule->trainer->name ?? '-' }}</b>
                        </p>
                        <p class="small text-light">{{ $booking->schedule->class->description }}</p>
                        <hr class="border-secondary">

                        <h5 class="fw-bold mb-3 text-light">Order Summary</h5>
                        <div class="bg-dark rounded-3 p-3">

                            <div class="d-flex justify-content-between">
                                <span class="text-secondary">Date</span>
                                <span class="text-light fw-bold">
                                    {{ \Carbon\Carbon::parse($booking->date)->format('d M Y') }}
                                </span>
                            </div>

                            <div class="d-flex justify-content-between mt-2">
                                <span class="text-secondary">Time</span>
                                <span class="text-light fw-bold">
                                    {{ $booking->schedule->start_time }} - {{ $booking->schedule->end_time }}
                                </span>
                            </div>

                            <div class="d-flex justify-content-between mt-2">
                                <span class="text-secondary">Price</span>
                                <span class="text-success fw-bold">
                                    Rp {{ number_format($booking->schedule->price, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="d-flex justify-content-between mt-2">
                                <span class="text-secondary">Remaining Capacity</span>
                                <span class="text-light fw-bold">
                                    {{ $remainingCapacity }} / {{ $booking->schedule->class->capacity }}
                                </span>
                            </div>
                        </div>

                        <input type="hidden" name="booking_id" value="{{ $booking['id'] }}" id="booking_id">
                        <div class="text-center mt-4">
                            <button class="btn btn-outline-light px-4" onclick="createQR()">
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
        function createQR() {
            let data = {
                _token: "{{ csrf_token() }}",
                booking_id: $("#booking_id").val()
            }
            $.ajax({
                url: "{{ route('bookings.qrcode') }}",
                type: "POST",
                data: data,
                success: function(response) {
                    const bookingId = response.data.booking_id;
                    window.location.href = `/bookings/${bookingId}/payment`;
                },
                error: function(xhr) {
                    alert("Terjadi kesalahan saat mengirim data!")
                    console.error(xhr.responseText);
                }
            })
        }
    </script>
@endpush
