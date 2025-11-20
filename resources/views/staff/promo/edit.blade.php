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
                    <li class="breadcrumb-item"><a href="{{ route('staff.promo.index') }}">Promo</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('staff.promo.index') }}">Data</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit</li>
                </ol>
            </nav>
        </div>
    </nav>
</div>

<div class="card w-75 mx-auto my-3 p-4">
    <h5 class="text-center my-3">Edit Promo</h5>

    <form action="{{ route('staff.promo.update', $promo->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Promo --}}
        <div class="mb-3">
            <label for="promo" class="form-label">Nama Promo</label>
            <input type="text"
                   class="form-control @error('promo') is-invalid @enderror"
                   id="promo"
                   name="promo"
                   value="{{ old('promo', $promo->promo) }}">
            @error('promo')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Tipe Promo --}}
        <div class="mb-3">
            <label for="tipe_promo" class="form-label">Tipe Promo</label>
            <select class="form-select @error('tipe_promo') is-invalid @enderror" id="tipe_promo" name="tipe_promo">
                <option value="percent" {{ old('tipe_promo', $promo->tipe_promo) == 'percent' ? 'selected' : '' }}>Persentase (%)</option>
                <option value="fixed" {{ old('tipe_promo', $promo->tipe_promo) == 'fixed' ? 'selected' : '' }}>Nominal Tetap</option>
            </select>
            @error('tipe_promo')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Diskon --}}
        <div class="mb-3">
            <label for="diskon" class="form-label">Diskon</label>
            <input type="number"
                   class="form-control @error('diskon') is-invalid @enderror"
                   id="diskon"
                   name="diskon"
                   value="{{ old('diskon', $promo->diskon) }}"
                   min="0">
            @error('diskon')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Active --}}
        <div class="mb-3 form-check">
            <input type="checkbox"
                   class="form-check-input @error('active') is-invalid @enderror"
                   id="active"
                   name="active"
                   value="1"
                   {{ old('active', $promo->active) ? 'checked' : '' }}>
            <label class="form-check-label" for="active">Aktif</label>
            @error('active')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>
@endsection
