@extends('template.app')

@section('content')
    <div class="container mt-3">
        <div class="container mt-5 pt-4" style="margin-top: 6rem !important;">
            @if (Session::get('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ Session::get('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if (Session::get('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ Session::get('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="text-start mb-4 px-2">
                <h4 class="m-0">Member List</h4>
            </div>
        </div>

        <div class="table-responsive">
            <table
                class="table table-bordered table-dark table-hover table-striped align-middle text-center mb-5 tabel-data"
                style="border-color: #444;" id="tableTrainer">
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Kelas</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($bookings as $booking)
                        <tr>
                            <td>{{ $booking->user->name }}</td>
                            <td>{{ $booking->schedule->class->class_name ?? '-'}}</td>
                            <td>{{ \Carbon\Carbon::parse($booking->date)->format('d F Y') }}</td>
                            <td>{{ substr($booking->schedule->start_time, 0, 5) }} -
                                {{ substr($booking->schedule->end_time, 0, 5) }}</td>

                            <td>
                                @if ($booking->status === 'attended')
                                    <span class="badge bg-success">Attended</span>
                                @else
                                    <span class="badge bg-warning text-dark">{{ ucfirst($booking->status) }}</span>
                                @endif
                            </td>

                            <td>
                                @if ($booking->status !== 'attended')
                                    <form method="POST" action="{{ route('trainer.bookings.attend', $booking->id) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">Attend</button>
                                    </form>
                                @else
                                    <span class="badge bg-secondary">Done</span>
                                @endif

                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
