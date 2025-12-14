<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingPayment;
use App\Models\Schedule;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Str;

use function Symfony\Component\Clock\now;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $userId = Auth::id();

        $bookingBooked = Booking::with(['schedule.class', 'schedule.trainer'])
            ->where('user_id', $userId)
            ->where('status', 'booked')
            ->get();

        $bookingAttended = Booking::with(['schedule.class', 'schedule.trainer'])
            ->where('user_id', $userId)
            ->where('status', 'attended')
            ->get();

        return view('booking.index', compact('bookingBooked', 'bookingAttended'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
        ]);

        $userId = Auth::id();
        $schedule = Schedule::with('class')->findOrFail($request->schedule_id);

        // CEK: user sudah booking schedule ini?
        $alreadyBooked = Booking::where('user_id', $userId)
            ->where('schedule_id', $schedule->id)
            ->exists();

        if ($alreadyBooked) {
            return response()->json([
                'message' => 'Kamu sudah pernah booking kelas ini.'
            ], 400);
        }

        // CEK KAPASITAS
        $currentBookings = Booking::where('schedule_id', $schedule->id)->count();
        $capacity = $schedule->class->capacity;
        $remainingCapacity = max($capacity - $currentBookings, 0);

        if ($remainingCapacity <= 0) {
            return response()->json([
                'message' => 'Kapasitas kelas sudah penuh.'
            ], 400);
        }

        // BUAT BOOKING
        $booking = Booking::create([
            'user_id' => $userId,
            'schedule_id' => $schedule->id,
            'date' => $schedule->date,
            'status' => 'booked',
        ]);

        return response()->json([
            'message' => 'Booking berhasil dibuat',
            'data' => $booking
        ]);
    }

    public function orderFromSchedule($scheduleId)
    {
        $schedule = Schedule::with(['class', 'trainer'])->findOrFail($scheduleId);

        // hitung kapasitas
        $currentBookings = Booking::where('schedule_id', $schedule->id)->count();
        $capacity = $schedule->class->capacity;
        $remainingCapacity = max($capacity - $currentBookings, 0);

        if ($remainingCapacity <= 0) {
            return redirect()->back()->with('error', 'Kelas sudah penuh.');
        }

        // TIDAK CREATE BOOKING DI SINI
        return view('schedule.order', compact(
            'schedule',
            'remainingCapacity'
        ));
    }


    public function createQrcode(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id'
        ]);

        $booking = Booking::with(['schedule.class'])->findOrFail($request->booking_id);
        $schedule = $booking->schedule;

        // Validasi kapasitas terbaru (meskipun booking sudah dibuat sebelumnya)
        $currentBookings = Booking::where('schedule_id', $schedule->id)->count();
        $capacity = $schedule->class->capacity;
        $remainingCapacity = max($capacity - $currentBookings, 0);

        // Jika booking dibuat baru saja dan sudah masuk hitungan, remainingCapacity diperhitungkan.
        // Jika kapasitas terlanjur terlampaui => return error.
        if ($remainingCapacity < 0) {
            return response()->json([
                'message' => 'Kapasitas tidak mencukupi.'
            ], 400);
        }

        // Jika BookingPayment sudah ada untuk booking ini, return existing (idempotent)
        $existing = BookingPayment::where('booking_id', $booking->id)->first();
        if ($existing) {
            return response()->json([
                'message' => 'QR sudah dibuat sebelumnya.',
                'data' => $existing
            ]);
        }

        // generate qr content & simpan
        $kodeQr = 'BOOKING' . $booking->id . '-' . Str::random(6);

        $qrImage = QrCode::format('svg')
            ->size(300)
            ->margin(2)
            ->errorCorrection('H')
            ->generate($kodeQr);

        $fileName = $kodeQr . '.svg';
        $path = 'qrcodes/' . $fileName;

        Storage::disk('public')->put($path, $qrImage);

        $createData = BookingPayment::create([
            'booking_id' => $booking->id,
            'qrcode' => $path,
            'status' => 'process',
            'booked_date' => now(),
        ]);

        return response()->json([
            'message' => 'Berhasil membuat QR & booking sementara!',
            'data' => $createData
        ]);
    }

    public function bookingPaymentPage($bookingId)
    {
        $booking = Booking::where('id', $bookingId)->with(['schedule', 'bookingPayment'])->first();
        return view('schedule.payment', compact('booking'));
    }

    public function updateStatusBooking($bookingId)
    {
        $updateBooking = BookingPayment::where('booking_id', $bookingId)->update(['paid_date' => now()]);

        return redirect()->route('bookings.show', $bookingId);
    }

    /**
     * Display the specified resource.
     */
    public function show($bookingId)
    {
        $booking = Booking::where('id', $bookingId)->with(['schedule', 'schedule.class', 'schedule.trainer', 'bookingPayment'])->first();
        return view('schedule.booking', compact('booking'));
    }

    public function exportPdf($bookingId)
    {
        $booking = Booking::with(['bookingPayment', 'schedule.class', 'schedule.trainer'])->find($bookingId);

        $booking->qr_path = public_path('storage/' . $booking->bookingPayment->qrcode);
        $pdf = Pdf::loadView('schedule.export-pdf', compact('booking'))->setPaper('A5', 'portrait');

        return $pdf->download('booking-ticket-' . $booking->id . '.pdf');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Booking $booking)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Booking $booking)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking)
    {
        //
    }

    public function trainerBookings()
    {
        $trainerId = Auth::id();

        $bookings = Booking::with(['user', 'schedule.class'])
            ->whereHas('schedule.class', function ($q) use ($trainerId) {
                $q->where('trainer_id', $trainerId);
            })
            ->orderBy('date', 'desc')
            ->get();

        return view('trainer.bookings', compact('bookings'));
    }


    public function markAttended(Booking $booking)
    {
        $booking->status = $booking->status == 'booked' ? 'attended' : 'booked';
        $booking->save();

        return redirect()->route('trainer.bookings')->with('success', 'Status berhasil diubah');
    }

    public function dataChart()
    {
        $month = now()->format('m');
        $bookings = Booking::where('status', 'booked')->whereHas('bookingPayment', function ($q) use ($month) {
            $q->whereMonth('booked_date', $month);
        })->get()->groupBy(function ($booking) {
            return Carbon::parse($booking->bookingPayment->booked_date)->format('d F Y');
        })->toArray();
        // dd($bookings);
        $labels = array_keys($bookings);
        $data = [];
        foreach ($bookings as $bookingGroup) {
            array_push($data, count($bookingGroup));
        }

        return response()->json([
            'labels' => $labels,
            'data' => $data
        ]);
    }
}
