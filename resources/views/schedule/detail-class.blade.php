@extends('template.app')

@section('content')
    <div class="container mt-5 pt-4 mb-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-10">

                <div class="card text-light border-0 shadow-sm rounded-3" style="background-color: #343A40">

                    {{-- IMAGE --}}
                    <div class="position-relative">
                        @if ($class->image)
                            <img src="{{ asset('storage/' . $class->image) }}" alt="{{ $class->class_name }}"
                                class="card-img-top" style="height: 260px; object-fit: cover;">
                        @else
                            <div class="d-flex align-items-center justify-content-center bg-secondary text-light"
                                style="height: 260px;">
                                <span>No Image</span>
                            </div>
                        @endif
                    </div>

                    {{-- BODY --}}
                    <div class="card-body">
                        <h3 class="text-light fw-bold mb-2">{{ $class->class_name }}</h3>

                        <p class="small text-light mb-4">
                            {{ $class->description ?? '-' }}
                        </p>

                        <hr class="border-secondary">

                        {{-- AVAILABLE SCHEDULE --}}
                        <h5 class="fw-bold mb-3 text-light">Available Schedules</h5>

                        <div class="mb-5">
                            <div class="w-100 my-3">

                                {{-- LOOP DATE GROUP --}}
                                @foreach ($groupedSchedules as $date => $items)
                                    <div class="bg-dark rounded-3 px-3 py-2 mb-2 pb-3">
                                        <div class="d-flex justify-content-between">
                                            <div class="mt-3 ms-2">
                                                <b>{{ \Carbon\Carbon::parse($date)->format('d F Y') }}</b>
                                            </div>
                                            <div class="mt-3 ms-2">
                                                <b>Rp. {{ number_format($items->first()->price, 0, ',', '.') }}</b>
                                            </div>
                                        </div>

                                        <div class="d-flex gap-2 ps-3 mt-2 flex-wrap">
                                            @foreach ($items as $item)
                                                <div class="btn btn-outline-secondary"
                                                    onclick="selectSchedule('{{ $item->id }}', '{{ $item->date }} {{ $item->start_time }}', this)">
                                                    {{ substr($item->start_time, 0, 5) }} -
                                                    {{ substr($item->end_time, 0, 5) }}
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach

                                <hr>
                            </div>
                        </div>

                        {{-- BOOKING BUTTON --}}
                        <div class="text-center mt-4" id="wrapper-btn">
                            <button id="btn-booking" class="btn btn-outline-light px-4" disabled onclick="createBooking()">
                                <i class="fa-solid fa-book"></i> BOOK NOW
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
        let selectedDate = null;
        let selectedSchedule = null;
        let lastClickedElement = null;

        function selectSchedule(scheduleId, dateTime, el) {
            selectedSchedule = scheduleId;

            if (lastClickedElement) {
                lastClickedElement.style.background = "";
                lastClickedElement.style.color = "";
                lastClickedElement.style.borderColor = "";
            }

            el.style.background = "#5f6874";
            el.style.color = "white";
            el.style.borderColor = "#5f6874";
            lastClickedElement = el;

            document.getElementById("btn-booking").disabled = false;
        }

        function createBooking() {
            if (!selectedSchedule) {
                alert("Pilih jadwal dulu ya!");
                return;
            }

            $.ajax({
                url: "{{ route('bookings.store') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    schedule_id: selectedSchedule
                },
                success: function(response) {
                    let bookingId = response.data.id;
                    window.location.href = `/bookings/${bookingId}/order`;
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                    alert("Gagal membuat booking!");
                }
            });
        }
    </script>
@endpush
