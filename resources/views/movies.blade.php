@extends('templates.app')

@section('content')
    <div class="container my-3">
        <h5 class="mb-3">Seluruh Film Yang Sedang Tayang</h5>
        {{--  form untuk search : method="get" karna akan menampilkan data bukan menambah data,
        action="" karna di proses ke fungsi halaman yang sama --}}
        <form action ="" method="GET">
            <div class="row">
                <div class="col-10">
                    <input type="text" class="form-control" placeholder="Cari judul film..." name="search_movie">
                </div>
                <div class="col-2">
                    <button type="submit" class="btn btn-primary">Cari</button>
                </div>
            </div>
        </form>
        <div class="d-flex justify-content-center flex-wrap gap-3 my-3">
            @foreach ($movies as $item)
                <!-- Card 1 -->
                <div class="card" style="width: 15rem; margin: 5px">
                    <img src="{{ asset('storage/' . $item['poster']) }}" class="card-img-top" alt="Poster Film 1"
                        style="object-fit: cover; height: 350px;">
                    <div class="card-body p-0">
                        <p class="card-text text-center bg-primary py-2 mb-0">
                            <a href="{{ route('schedules.detail', $item['id']) }}" class="text-warning"><b>Beli Tiket</b></a>
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
