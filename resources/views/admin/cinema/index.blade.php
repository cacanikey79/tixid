@extends('templates.app')

@section('content')
<div class="container mt-5">

    @if(Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif
    @if(Session::get('failed'))
        <div class="alert alert-danger">{{ Session::get('failed') }}</div>
    @endif

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.cinemas.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
        <a href="{{ route('admin.cinemas.export') }}" class="btn btn-secondary me-2">Export</a>
        <a href="{{ route('admin.cinemas.create') }}" class="btn btn-success">Tambah Bioskop</a>
    </div>

    <h5>Daftar Bioskop</h5>
    <table class="table table-bordered" id="cinemaTable">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Bioskop</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>
@endsection

@push('script')
<script>
$(function(){
    $('#cinemaTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.cinemas.datatables') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'name', name: 'name' },
            { data: 'location', name: 'location' },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ]
    });
});
</script>
@endpush
