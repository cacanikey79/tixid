@extends('templates.app')
@section('content')

<div class="mt-5 w-75 d-block m-auto">
    @if (Session::get('failed'))
        <div class="alert alert-danger">{{ Session::get('failed') }}</div>
    @endif

    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('staff.promo.index') }}">Pengguna</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('staff.promo.index') }}">Data</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tambah</li>
                </ol>
            </nav>
        </div>
    </nav>
</div>

<div class="card w-75 mx-auto my-3 p-4">
    <h5 class="text-center my-3">Buat Data Promo</h5>
    <form action="{{ route('staff.promo.store') }}" method="POST">
        @csrf

        <!-- Nama Promo -->
        <div class="mb-3">
            <label for="promo" class="form-label">Nama Promo</label>
            <input type="text" class="form-control @error('promo') is-invalid @enderror"
                id="promo" name="promo" value="{{ old('promo') }}">
            @error('promo')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Diskon -->
        <div class="mb-3">
            <label for="diskon" class="form-label">Diskon</label>
            <input type="number" class="form-control @error('diskon') is-invalid @enderror"
                id="diskon" name="diskon" value="{{ old('diskon') }}">
            @error('diskon')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Tipe Promo -->
        <div class="mb-3">
            <label for="tipe_promo" class="form-label">Tipe Promo</label>
            <select id="tipe_promo" name="tipe_promo" class="form-control @error('tipe_promo') is-invalid @enderror">
                <option value="">Pilih tipe promo</option>
                <option value="percent" {{ old('tipe_promo') == 'percent' ? 'selected' : '' }}>Persentase</option>
                <option value="fixed" {{ old('tipe_promo') == 'fixed' ? 'selected' : '' }}>Nominal Tetap</option>
            </select>
            @error('tipe_promo')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Buat Promo</button>
    </form>
</div>


@endsection
