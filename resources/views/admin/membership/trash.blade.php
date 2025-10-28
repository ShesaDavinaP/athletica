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
                <h4 class="text-light m-0">Data Membership</h4>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.memberships.index') }}" class="btn btn-outline-light px-4 shadow-sm">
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
                            <th>Package</th>
                            <th>Price</th>
                            <th>Duration</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($membershipTrash as $key => $membership)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $membership['package_name'] }}</td>
                                <td>Rp {{ number_format($membership['price'], 0, ',', '.') }}</td>
                                <td>{{ $membership['duration'] }} Bulan</td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn btn-sm btn-secondary"
                                            onclick="toggleDetail({{ $membership->id }})">Detail</button>
                                        <form method="POST" action="{{ route('admin.memberships.restore', $membership['id']) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-sm btn-info">Restore</button>
                                        </form>
                                        <form action="{{ route('admin.memberships.delete_permanent', $membership['id']) }}"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Permanently Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <tr id="detail-{{ $membership->id }}" style="display:none; background-color:#333;">
                                <td colspan="5" class="text-start">
                                    <h6><strong>Users with this Membership:</strong></h6>
                                    <ul>
                                        @forelse ($membership->users as $user)
                                            <li> {{ $user->name }} — Start: {{ $user->membership_start ?? '-' }}, End:
                                            {{ $user->membership_end ?? '-' }} </li> @empty <li><em>No users yet.</em>
                                            </li>
                                        @endforelse
                                    </ul>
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
