@extends('templates.app')

@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="container mt-5">
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('staff.promo.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        <h3>Data Promo yang Dihapus (Trash)</h3>
        <table class="table table-bordered mt-3">
            <thead class="text-center">
                <tr>
                    <th>#</th>
                    <th>Promo</th>
                    <th>Tipe Promo</th>
                    <th>Diskon</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($promosTrash as $key => $promo)
                    <tr>
                        <td class="text-center">{{ $key + 1 }}</td>
                        <td>{{ $promo->promo }}</td>
                        <td class="text-center">{{ ucfirst($promo->tipe_promo) }}</td>
                        <td class="text-center">{{ $promo->diskon }}</td>
                        <td class="text-center d-flex justify-content-center gap-2">
                            <form action="{{ route('staff.promo.restore', $promo->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success me-2">Kembalikan</button>
                            </form>
                            <form action="{{ route('staff.promo.delete_permanent', $promo->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data promo secara permanen?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus Permanen</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada data promo yang dihapus.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
