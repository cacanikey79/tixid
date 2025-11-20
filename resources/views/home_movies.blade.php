@extends('templates.app')

@section('content')
<div class="container my-5">
    <form action="" method="GET">
        @csrf
        <div class="row">
            <div class="col-10">
                <input type="text" name="search_movie" placeholder="Cari judul film" class="form-control">
            </div>
            <div class="col-2">
                <button type="submit" class="btn btn-primary">Cari</button>
            </div>
        </div>
    </form>
<div class=" mt-3 d-flex justify-content-center container d-flex flex-wrap gap-3">
    @foreach ($movies as $movie)
    <div class="card" style="width: 20rem;">
        <img src="{{ asset('storage/' . $movie->poster) }}" class="card-img-top" alt="{{ $movie->title }}" style="height: 280px; object-fit: cover;">
        <div class="card-body text-center p-3">
            <h5 class="fw-bold mb-3">{{ $movie->title }}</h5>
            <a href="{{ route('schedules.detail',$movie['id']) }}" class="btn btn-primary w-100 fw-bold text-warning">Beli tiket</a>
        </div>
    </div>
    @endforeach
</div>
</div>
@endsection
