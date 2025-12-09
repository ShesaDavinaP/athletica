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
                <h4 class="m-0">Data Classes</h4>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.classes.trash') }}" class="btn btn-outline-dark px-4 shadow-sm">
                        Trash Bin
                    </a>
                    <a href="{{ route('admin.classes.export') }}" class="btn btn-outline-dark px-4 shadow-sm">
                        Export (.xlsx)
                    </a>
                    <a href="{{ route('admin.classes.create') }}" class="btn btn-outline-dark px-4 shadow-sm">
                        + Add Data
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-dark table-hover table-striped align-middle text-center mb-5 tabel-data"
                    style="border-color: #444;" id="tableClass">
                    <thead class="table-secondary text-dark fw-bold">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Trainer</th>
                            <th>Capacity</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                </table>
                <div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="modalDetail" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="modalDetail">Class Detail</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body" id="modalDetailBody">
                                ...
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(function() {
            $("#tableClass").DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.classes.datatables') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'class_name',
                        name: 'class_name',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'trainer_id',
                        name: 'trainer_id',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'capacity',
                        name: 'capacity',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'btnActions',
                        name: 'btnActions',
                        orderable: false,
                        searchable: false
                    },
                ]
            })
        })
    </script>

    <script>
        function showModal(item) {
            let image = "{{ asset('storage') }}" + "/" + item.image;
            //menyiapkan konten HTML yang akan ditambahkan
            // backtip (diatas tab) : menulis string lebih dari 1 baris
            let content = `
            <img src="${image}" width="120" class="d-block mx-auto my-3">
            <ul>
                <li>Class : ${item.class_name}</li>
                <li>Trainer : ${item.trainer.name}</li>
                <li>Capacity : ${item.capacity}</li>
                <li>Description : ${item.description}</li>
            </ul>

            `;
            //document.querySelector() mengambil element HTML, # berdasarkan id
            let modalDetailBody = document.querySelector('#modalDetailBody');
            //InnerHTML simpan konten html yang dibuat diatas ke element HTML id="modalDetailBody"
            modalDetailBody.innerHTML = content;
            let modalDetail = document.querySelector('#modalDetail');
            //Munculkan modal boostrap, modal yang id nya id="modalDetail"
            new bootstrap.Modal(modalDetail).show();
        }
    </script>
@endpush
