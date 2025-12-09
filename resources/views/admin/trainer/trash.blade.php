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

            <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                <h4 class="m-0">Data Trainers Trash</h4>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.trainers.index') }}" class="btn btn-outline-dark px-4 shadow-sm">
                        Back
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table
                    class="table table-bordered table-dark table-hover table-striped align-middle text-center mb-5 tabel-data"
                    style="border-color: #444;" id="tableTrainer">
                    <thead class="table-secondary text-dark fw-bold">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($trainerTrash as $key => $trainer)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $trainer['name'] }}</td>
                                <td>{{ $trainer['email'] }}</td>
                                <td>
                                    @if ($trainer['role'] == 'admin')
                                        <span class="badge bg-primary">{{ $trainer['role'] }}</span>
                                    @else
                                        <span class="badge bg-info text-dark">{{ $trainer['role'] }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <form method="POST" action="{{ route('admin.trainers.restore', $trainer['id']) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-sm btn-info">Restore</button>
                                        </form>
                                        <form action="{{ route('admin.trainers.delete_permanent', $trainer['id']) }}"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Permanently Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
