@extends('templates.app')

@section('content')
<div class="container mt-5">
    {{-- Alert --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('failed'))
        <div class="alert alert-danger">{{ session('failed') }}</div>
    @endif

    {{-- Tombol Kembali --}}
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.movies.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <h3>Data Film yang Dihapus (Trash)</h3>

    <table class="table table-bordered">
        <thead class="text-center">
            <tr>
                <th>#</th>
                <th>Poster</th>
                <th>Judul Film</th>
                <th>Genre</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($moviesTrash as $movie)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>

                    {{-- Poster --}}
                    <td class="text-center">
                        <img src="{{ $movie->poster_url }}" width="120" alt="{{ $movie->title }}">
                    </td>

                    {{-- Judul & Genre --}}
                    <td>{{ $movie->title }}</td>
                    <td>{{ $movie->genre }}</td>

                    {{-- Aksi --}}
                    <td class="text-center d-flex gap-2 justify-content-center">
                        {{-- Restore --}}
                        <form action="{{ route('admin.movies.restore', $movie->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-success">Kembalikan</button>
                        </form>

                        {{-- Hapus Permanen --}}
                        <form action="{{ route('admin.movies.delete_permanent', $movie->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus film ini secara permanen?')">
                                Hapus Permanen
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Tidak ada film di Trash.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
