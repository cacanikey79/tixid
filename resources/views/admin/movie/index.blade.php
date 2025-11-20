@extends('templates.app')

@section('content')
<div class="container mt-5">
    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif
    @if (Session::get('failed'))
        <div class="alert alert-danger">{{ Session::get('failed') }}</div>
    @endif

    <div class="d-flex justify-content-end mb-3 mt-4">
        <a href="{{ route('admin.movies.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
        <a href="{{ route('admin.movies.export') }}" class="btn btn-secondary me-2">Export (.csv)</a>
        <a href="{{ route('admin.movies.create') }}" class="btn btn-success">Tambah Data</a>
    </div>

    <h5>Data Film</h5>

    <table class="table table-bordered" id="moviesTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Poster</th>
                <th>Judul Film</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>

    <!-- Modal Detail -->
    <div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Detail Film</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modalDetailBody">...</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
    function showModal(item) {
        let image = "{{ asset('storage/') }}/" + item.poster;
        let content = `
            <div class="d-block mx-auto my-2">
                <img src="${image}" width="120" alt="Poster">
            </div>
            <ol>
                <li>Judul: ${item.title}</li>
                <li>Durasi: ${item.duration}</li>
                <li>Genre: ${item.genre}</li>
                <li>Sutradara: ${item.director}</li>
                <li>Usia Minimal: <span class="badge bg-danger">${item.age_rating}+</span></li>
                <li>Sinopsis: ${item.description}</li>
            </ol>
        `;
        document.querySelector("#modalDetailBody").innerHTML = content;
        new bootstrap.Modal(document.querySelector("#modalDetail")).show();
    }

    $(function() {
        $('#moviesTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.movies.datatables') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'poster_img', name: 'poster_img', orderable: false, searchable: false },
                { data: 'title', name: 'title' },
                { data: 'actived_badge', name: 'actived_badge', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false },
            ]
        });
    });
</script>
@endpush
