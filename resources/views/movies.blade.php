@extends('templates.app')
@section('content')
    <div class="container my-5">
        <h5 class="mb-5">Seluruh Film Sedang Tayang</h5>
        {{-- form untuk mencari / search, gunakan get,  --}}
        <form action="" method="GET">
            @csrf
            <div class="row">
                <div class="col-10">
                    <input type="text" name="search_movie" placeholder="Cari Judul Film..." class="form-control">
                </div>
                <div class="col-2">
                    <button type="submit" class="btn btn-primary">Cari</button>
                </div>
            </div>
        </form>
        <div class="d-flex justify-content-center flex-wrap gap-2 my-3">
            @foreach ($movies as $movie)
                <div class="card" >
                    <img src="{{asset('storage/'. $movie->poster)}}" class="card-img-top" alt="{{$movie->title}}" style="height: 300px; object-fit: cover;">
                    <div class="card-body" style="padding: 0 !important">
                        <p class="card-text text-center bg-primary py-2"><a href="{{route('schedule.detail', $movie['id'])}}" class="text-warning"><b>Beli Tiket</b></a></p>
                        {{-- <a href="{{route('movies.show', $movie->id)}}" class="btn btn-primary">Detail</a> --}}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
