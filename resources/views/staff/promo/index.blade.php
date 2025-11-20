@extends('templates.app')

@section('content')
<div class="container mt-5">

    <!-- Notifikasi -->
    @if(Session::get('success'))
        <div class="alert alert-success text-center">{{ Session::get('success') }}</div>
    @endif
    @if(Session::get('failed'))
        <div class="alert alert-danger text-center">{{ Session::get('failed') }}</div>
    @endif

    <!-- Breadcrumb dan Tombol Aksi -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary mb-3">
        <div class="container-fluid">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('staff.promo.create') }}">Promo</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Data</li>
                </ol>
            </nav>
            <div>
                <a href="{{ route('staff.promo.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
                <a href="{{ route('staff.promo.export') }}" class="btn btn-secondary me-2">Export</a>
                <a href="{{ route('staff.promo.create') }}" class="btn btn-primary ms-auto">Tambah Promo</a>
            </div>
        </div>
    </nav>

    <!-- Tabel Promo -->
    <div class="card p-3">
        <h5 class="text-center mb-3">Daftar Promo</h5>
        <table class="table table-bordered table-striped" id="promoTable">
            <thead>
                <tr class="text-center">
                    <th>No</th>
                    <th>Nama Promo</th>
                    <th>Tipe Promo</th>
                    <th>Diskon</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>
@endsection

@push('script')
<script>
$(function(){
    var table = $('#promoTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('staff.promo.datatables') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'promo', name: 'promo' },
            { data: 'tipe_promo', name: 'tipe_promo', render: function(data){
                return data === 'percent' ? 'Persentase (%)' : 'Nominal Tetap';
            }},
            { data: 'diskon', name: 'diskon', render: function(data,type,row){
                return row.tipe_promo === 'percent' ? data + '%' : 'Rp ' + data.toLocaleString();
            }},
            { data: 'active_badge', name: 'active', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });
});
</script>
@endpush
