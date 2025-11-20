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

    <!-- Tombol Aksi -->
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('staff.schedules.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalAdd">Tambah Jadwal</button>
    </div>

    <h5>Daftar Jadwal Tayang</h5>

    <table class="table table-bordered table-striped" id="scheduleTable">
        <thead>
            <tr class="text-center">
                <th>No</th>
                <th>Bioskop</th>
                <th>Film</th>
                <th>Harga</th>
                <th>Jam Tayang</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>

    <!-- Modal Tambah Data -->
    <div class="modal fade" id="modalAdd" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Jadwal Tayang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('staff.schedules.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Bioskop</label>
                            <select name="cinema_id" class="form-select @error('cinema_id') is-invalid @enderror">
                                <option disabled selected>Pilih Bioskop</option>
                                @foreach($cinemas as $cinema)
                                    <option value="{{ $cinema->id }}">{{ $cinema->name }}</option>
                                @endforeach
                            </select>
                            @error('cinema_id')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                        <div class="mb-3">
                            <label>Film</label>
                            <select name="movie_id" class="form-select @error('movie_id') is-invalid @enderror">
                                <option disabled selected>Pilih Film</option>
                                @foreach($movies as $movie)
                                    <option value="{{ $movie->id }}">{{ $movie->title }}</option>
                                @endforeach
                            </select>
                            @error('movie_id')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                        <div class="mb-3">
                            <label>Harga</label>
                            <input type="number" name="price" class="form-control @error('price') is-invalid @enderror">
                            @error('price')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                        <div class="mb-3">
                            <label>Jam Tayang</label>
                            <input type="time" name="hours[]" class="form-control mb-2">
                            <div id="additionalInput"></div>
                            <span class="text-primary" style="cursor:pointer;" onclick="addInput()">+ Tambah Jam</span>
                            @if($errors->has('hours.*'))<br><small class="text-danger">{{ $errors->first('hours.*') }}</small>@endif
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection

@push('script')
<script>
function addInput() {
    let content = `<input type="time" name="hours[]" class="form-control my-2">`;
    document.querySelector('#additionalInput').innerHTML += content;
}

@if($errors->any())
    var modalAdd = document.querySelector('#modalAdd');
    new bootstrap.Modal(modalAdd).show();
@endif

// DataTables AJAX versi Cinema
$(function(){
    $('#scheduleTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('staff.schedules.datatables') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'cinema.name', name: 'cinema.name' },
            { data: 'movie.title', name: 'movie.title' },
            { data: 'price', name: 'price', render: $.fn.dataTable.render.number(',', '.', 0, 'Rp. ') },
            { data: 'hours_list', name: 'hours', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ]
    });
});
</script>
@endpush
