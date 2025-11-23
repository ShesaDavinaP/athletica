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
                    <a href="{{ route('admin.trainers.trash') }}" class="btn btn-outline-light px-4 shadow-sm">
                        Trash Bin
                    </a>
                    <a href="{{ route('admin.trainers.export') }}" class="btn btn-outline-light px-4 shadow-sm">
                        Export (.xlsx)
                    </a>
                    <a href="{{ route('admin.trainers.create') }}" class="btn btn-outline-light px-4 shadow-sm">
                        + Add Data
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-dark table-hover table-striped align-middle text-center mb-5"
                    style="border-color: #444;" id="tableTrainer">
                    <thead class="table-secondary text-dark fw-bold">
                        <tr>
                            <th>#</th>  <!-- Ubah dari kosong ke # untuk lebih jelas -->
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(function() {
            $("#tableTrainer").DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.trainers.datatables') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'name',
                        name: 'name',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'email',
                        name: 'email',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'role',
                        name: 'role',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'btnActions',
                        name: 'btnActions',
                        orderable: false,
                        searchable: false
                    },
                ],
                // Tambahkan opsi untuk styling pagination dan kontrol
                dom: '<"d-flex justify-content-between align-items-center mb-3"l<"d-flex gap-2"f>>rt<"d-flex justify-content-between align-items-center mt-3"ip>',  // Layout: length, search, table, info, pagination
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data per halaman",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    paginate: {
                        first: "Pertama",
                        last: "Terakhir",
                        next: "Selanjutnya",
                        previous: "Sebelumnya"
                    }
                },
                pageLength: 10,  // Default 10 baris per halaman
                responsive: true  // Pastikan responsif
            });
        });
    </script>
@endpush
