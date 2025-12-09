@extends('template.app')

@section('content')
    <div class="container mt-5 pt-4 mb-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-6">
                <div class="card text-light border-0 shadow-sm rounded-3" style="background-color:#343A40">
                    <div class="card-body">

                        <!-- Title -->
                        <h5 class="text-center text-light mb-4"><b>SELESAIKAN PEMBAYARAN</b></h5>

                        <!-- QR CODE -->
                        <img src="{{ asset('storage/' . $booking['bookingPayment']['qrcode']) }}" alt="QR Code"
                            class="d-block mx-auto my-3" width="220">

                        <!-- PRICE BOX -->
                        <div class="w-50 d-block mx-auto mt-4">
                            <h3 class="fw-bold text-light text-center">
                                {{ $booking->schedule->class->class_name }}
                            </h3>
                            <p class="text-warning text-center mb-1">
                                Trainer: <b>{{ $booking->schedule->trainer->name ?? '-' }}</b>
                            </p>
                            <table class="w-100">
                                <tr>
                                    <td><b>Date</b></td>
                                    <td class="text-end">
                                        <b>{{ \Carbon\Carbon::parse($booking->date)->format('d M Y') }}</b>
                                    </td>
                                </tr>
                            </table>
                            <table class="w-100">
                                <tr>
                                    <td><b>Time</b></td>
                                    <td class="text-end">
                                        <b>{{ $booking->schedule->start_time }} - {{ $booking->schedule->end_time }}</b>
                                    </td>
                                </tr>
                            </table>
                            <table class="w-100">
                                <tr>
                                    <td><b>Price</b></td>
                                    <td class="text-end">
                                        <b>Rp. {{ number_format($booking['schedule']['price'], 0, ',', '.') }}</b>
                                    </td>
                                </tr>
                            </table>

                            <hr>

                            <table class="w-100">
                                <tr>
                                    <td><b>Total</b></td>
                                    <td class="text-end">
                                        <b>Rp. {{ number_format($booking['schedule']['price'], 0, ',', '.') }}</b>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="text-center mt-4">
                            <form action="{{ route('bookings.payment.update', $booking->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-outline-light px-4"><i class="fa-solid fa-check"></i>
                                    SUDAH
                                    BAYAR</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
