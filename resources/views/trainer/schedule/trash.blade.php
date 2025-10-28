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

            <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                <h4 class="text-light m-0">Data Classes</h4>
                <div class="d-flex gap-2">
                    <a href="{{ route('trainer.schedules.index') }}" class="btn btn-outline-light px-4 shadow-sm">
                        Back
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-dark table-hover align-middle text-center mb-5"
                    style="border-color: #444;">
                    <thead class="table-secondary text-dark">
                        <tr>
                            <th></th>
                            <th>Class Name</th>
                            <th>Date</th>
                            <th>Start Time & End Time</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($scheduleTrash as $key => $schedule)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $schedule['class']['class_name'] ?? '-' }}</td>
                                <td>{{ $schedule['date'] }}</td>
                                <td>{{ $schedule['start_time'] . ' - ' . $schedule['end_time'] }}</td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn btn-sm btn-secondary"
                                            onclick="toggleDetail({{ $key }})">Detail</button>
                                        <form method="POST"
                                            action="{{ route('trainer.schedules.restore', $schedule['id']) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-sm btn-info">Restore</button>
                                        </form>
                                        <form action="{{ route('trainer.schedules.delete_permanent', $schedule['id']) }}"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Permanently Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <tr id="detail-{{ $key }}" style="display:none; background-color:#333;">
                                <td colspan="5" class="text-start">
                                    <h5><strong>Detail</strong></h5>
                                    <strong>Trainer:</strong> {{ $schedule['class']['trainer']['name'] ?? '-' }} <br>
                                    <strong>Description:</strong> {{ $schedule['class']['description'] ?? '-' }} <br>
                                    <strong>Capacity:</strong> {{ $schedule['class']['capacity'] ?? '-' }} Members
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
