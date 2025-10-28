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
                <h4 class="text-light m-0">Data Classes</h4>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.classes.trash') }}" class="btn btn-outline-light px-4 shadow-sm">
                        Trash Bin
                    </a>
                    <a href="{{ route('admin.classes.export') }}" class="btn btn-outline-light px-4 shadow-sm">
                        Export (.xlsx)
                    </a>
                    <a href="{{ route('admin.classes.create') }}" class="btn btn-outline-light px-4 shadow-sm">
                        + Add Data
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
                        @foreach ($classes as $key => $item)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $item['class_name'] }}</td>
                                <td>{{ $item['trainer'] ? $item['trainer']['name'] : '-' }}</td>
                                <td>{{ $item['capacity'] }} Members</td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn btn-sm btn-secondary"
                                            onclick="toggleDetail({{ $key }})">Detail</button>
                                        <a href="{{ route('admin.classes.edit', $item['id']) }}"
                                            class="btn btn-sm btn-info">Edit</a>
                                        <form action="{{ route('admin.classes.delete', $item['id']) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <tr id="detail-{{ $key }}" style="display:none; background-color:#333;">
                                <td colspan="5" class="text-start">
                                    <h5><strong>Detail</strong></h5>
                                <strong>Description:</strong> {{ $item['description'] }} <br>
                                <strong>Class Image:</strong> <br>
                                    @if ($item->image)
                                        <img src="{{ asset('storage/' . $item->image) }}" width="120" class="rounded">
                                    @else
                                        <em>No image</em>
                                    @endif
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
