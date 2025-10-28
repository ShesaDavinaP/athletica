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
                <h4 class="text-light m-0">Data Trainers</h4>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.trainers.index') }}" class="btn btn-outline-light px-4 shadow-sm">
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
                            <th>Name</th>
                            <th>Trainer</th>
                            <th>Capacity</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($classTrash as $key => $class)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $class['class_name'] }}</td>
                                <td>{{ $class['trainer'] ? $class['trainer']['name'] : '-' }}</td>
                                <td>{{ $class['capacity'] }} Members</td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <form method="POST" action="{{ route('admin.classes.restore', $class['id']) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-sm btn-info">Restore</button>
                                        </form>
                                        <form action="{{ route('admin.classes.delete_permanent', $class['id']) }}"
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

@push('script')
    <script>
        function toggleDetail(index) {
            let row = document.getElementById('detail-' + index);
            row.style.display = (row.style.display === 'none' || row.style.display === '') ? 'table-row' : 'none';
        }
    </script>
@endpush
