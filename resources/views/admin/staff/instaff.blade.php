@extends('templates.app')

@section('content')
    <div class="container mt-3">
        @if (Session::get('success'))
            <div class="alert alert-success"> {{ Session::get('success') }}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{route('admin.staffs.trash')}}" class="btn btn-primary me-2">Data Sampah</a>
            <a href="{{route('admin.staffs.export')}}" class="btn btn-secondary me-2">Export (.xlsx)</a>
            <a href="{{ route('admin.staffs.crstaff')}}" class="btn btn-success">Tambah Data</a>
        </div>
        <h5 class="mt-3">Data Petugas & Staff</h5>
        <table class="table table-bordered" id="tableStaff">
            <tr>
                <th>No</th>
                <th>Nama petugas</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>

        </table>
    </div>
@endsection

@push('script')
    <script>
        $(function() {
            $("#tableStaff").DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.staffs.datatables') }}",
                columns: [

                    {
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
                        data: 'roleBadge',
                        name: 'roleBadge',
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
@endpush

