@extends('templates.app')

@section('content')
@if (Session::get('success'))
<div class="alert alert-success alert-dismissible fade show alert-top-right" role="alert">
    {{ Session::get('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="container mt-3">
    <div class="d-flex justify-content-end mb-3 mt-4">
        <a href="{{ route('admin.pengguna.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
        <a href="{{ route('admin.pengguna.export') }}" class="btn btn-secondary me-2">Export</a>
        <a href="{{ route('admin.pengguna.create') }}" class="btn btn-success">Tambah Data</a>
    </div>

    <h5>Data Admin & Staff</h5>

    <table class="table table-bordered" id="users-table">
        <thead>
            <tr>
                <th>#</th>
                <th class="text-center">Nama</th>
                <th class="text-center">Email</th>
                <th class="text-center">Role</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            {{-- DataTables akan men-generate isi tabel via Ajax --}}
        </tbody>
    </table>
</div>
@endsection

@push('script')
<!-- Pastikan sudah load jQuery & DataTables JS & CSS -->
<script>
$(function() {
    $('#users-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("admin.pengguna.datatables") }}',
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'name', name: 'name' },
            { data: 'email', name: 'email' },
            { data: 'role', name: 'role', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ]
    });
});
</script>
@endpush
