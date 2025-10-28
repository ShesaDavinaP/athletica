@extends('template.app')

@section('content')
    <div class="container mt-5 pt-4">
        @if (Session::get('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ Session::get('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4 px-2">
            <h4 class="text-light m-0">Schedules</h4>
            <div class="d-flex gap-2">
                <a href="{{ route('trainer.schedules.trash') }}" class="btn btn-outline-light px-4 shadow-sm">Trash Bin</a>
                <a href="{{ route('trainer.schedules.export') }}" class="btn btn-outline-light px-4 shadow-sm">Export
                    (.xlsx)</a>
                <a href="{{ route('trainer.schedules.create') }}" class="btn btn-outline-light px-4 shadow-sm">+ Add
                    Data</a>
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
                        <th>Start & End Time</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($schedules as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $item['class']['class_name'] ?? '-' }}</td>
                            <td>{{ $item['date'] }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->start_time)->format('H:i') }}
                                    - {{ \Carbon\Carbon::parse($item->end_time)->format('H:i') }}</td>
                            <td>
                                <button class="btn btn-sm btn-secondary"
                                    onclick="toggleDetail({{ $key }})">Detail</button>
                                <a href="{{ route('trainer.schedules.edit', $item['id']) }}"
                                    class="btn btn-sm btn-info">Edit</a>
                                <form action="{{ route('trainer.schedules.delete', $item['id']) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <tr id="detail-{{ $key }}" style="display:none; background-color:#333;">
                            <td colspan="5" class="text-start">
                                <h5><strong>Detail</strong></h5>

                                <strong>Class Image:</strong> <br>
                                @if (!empty($item['class']['image']))
                                    <img src="{{ asset('storage/' . $item['class']['image']) }}" width="120"
                                        alt="Class Image" class="rounded mb-2"><br>
                                @else
                                    <em>No image available</em><br>
                                @endif

                                <strong>Trainer:</strong> {{ $item['class']['trainer']['name'] ?? '-' }} <br>
                                <strong>Description:</strong> {{ $item['class']['description'] ?? '-' }} <br>
                                <strong>Capacity:</strong> {{ $item['class']['capacity'] ?? '-' }} Members
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <style>
        .detail-row {
            height: 0;
            overflow: hidden;
            opacity: 0;
            transition: all 0.4s ease;
        }

        .detail-row.show {
            height: auto;
            opacity: 1;
            padding: 15px 10px;
        }
    </style>
@endsection

@push('script')
<script>
    function toggleDetail(index) {
        const row = document.getElementById('detail-' + index);

        if (!row.classList.contains('show')) {
            row.classList.add('show');
            row.style.display = 'table-row';
        } else {
            // buat smooth hide, tunggu transisi dulu baru disembunyiin
            row.classList.remove('show');
            setTimeout(() => {
                if (!row.classList.contains('show')) {
                    row.style.display = 'none';
                }
            }, 400); // sama kayak durasi transition di CSS
        }
    }
</script>
@endpush

