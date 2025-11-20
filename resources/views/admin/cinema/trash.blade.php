@extends('templates.app')

@section('content')
<div class="container mt-5">

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('failed'))
        <div class="alert alert-danger">{{ session('failed') }}</div>
    @endif

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.cinemas.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <h3>Data Bioskop yang Dihapus (Trash)</h3>
    <table class="table table-bordered mt-3">
        <thead class="text-center">
            <tr>
                <th>#</th>
                <th>Nama Bioskop</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($cinemasTrash as $key => $cinema)
            <tr>
                <td class="text-center">{{ $key + 1 }}</td>
                <td>{{ $cinema->name }}</td>
                <td>{{ $cinema->location }}</td>
                <td class="d-flex justify-content-center gap-2">
                    <form action="{{ route('admin.cinemas.restore', $cinema->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success">Kembalikan</button>
                    </form>
                    <form action="{{ route('admin.cinemas.delete_permanent', $cinema->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus permanen?');">Hapus Permanen</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">Tidak ada data di Trash.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
