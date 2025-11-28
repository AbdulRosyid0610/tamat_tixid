<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MovieExport;
use Yajra\DataTables\Facades\DataTables;

class MovieController extends Controller
{


    public function home()
    {
        //format pencarian data : where('column'), 'operator', 'value')
        //jika operator =/= operator bisa TIDAK DITULIS
        //operator yang digunakan : < kurang dari | > lebih dari | <> tidak sama dengan
        //format mengurutkan data : orderBy('column', 'DESC/ASC') -> DESC z-a/9-0 | ASC a-z/0-9
        //get(): untuk mengambil seluruh data HASIL FILTER
        //limit(angka) ; mengambil data dengan jumlah tertentu
        $movies = Movie::where('actived', 1)->orderBy('created_at', 'DESC')->limit(4)->get();
        return view('home', compact('movies'));
    }

    public function movieSchedules($movie_id, Request $request)
    {
        //Request $request : mengambil data dari form atau href="?"
        $sortPrice = $request['sort-price'];
        if ($sortPrice) {
            //karna mau mengurutkan berdasarkan price yang ada di schedules, maka sorting(orderBy) disimpan di relaso with schedules
            $movie = Movie::where('id', $movie_id)->with([
                'schedules' => function ($q) use ($sortPrice) {
                    //$q : mewakilkan model schedule
                    // 'schedules' => function($q) {...} : melakukan filter/ menjalankan eloquent di dalam relasi
                    $q->orderBy('price', $sortPrice);
                },
                'schedules.cinema'
            ])->first();

        } else {
            //mengambil relasi di dalam relasi
            //relasi cinem ada di schedule-> schedules.cinema (.)
            $movie = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->first();
            //first() : karna data file, diambilnya satu

        }

        $sortAlfabet = $request['sort-alfabet'];
        if ($sortAlfabet == "ASC") {
            //ambil collection, collection : hasil dari get, first, all
            //$movie -> schedules mengacu je data relasi schedules
            //sortBy : mengurutkan collection (ASC), orderBy : mengurutkan query eloquent
            $movie->schedules = $movie->schedules->sortBy(function ($schedule) {
                $schedule->cinema->name; //mengurutkan berdasarkan name dari relasi cinema
            })->values();
        } elseif ($sortAlfabet == 'DESC') {
            //kalau shortAlfabet bukan ASC, berarti =DESC, gunakan shortByDesc (untuk mengurutkan secara DESC)
            $movie->schedules = $movie->schedules->sortByDesc(function ($schedule) {
                return $schedule->cinema->name;
            })->values();
        }
        $searchCinema = $request['search-cinema'];
        if ($searchCinema) {
            // filter collection, ambil relasi schedules hanya yg cinema_id nya sesuai dengan search-cinema
            $movie->schedules = $movie->Schedules->where('cinema_id', $searchCinema)->values();
        }

        //list untuk dropdown bioskop
        $listCinema = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->first();

            //untuk mengambil ulang data dari collection
        return view('schedule.detail-film', compact('movie', 'listCinema'));
    }


    public function homeAllMovie(Request $request)
    {
        //ambil data dari input name="search_movie"
        $title = $request->search_movie;
        //kalau search_movie ngga kosong, cari data
        if ($title != "") {
            //operator LIKE : mencari data yang mirip/mengandung kata tertentu
            //% digunakan untuk mengaktifkan LIKE
            // %kata ; mencari kata belakang
            // kata% : mencari kata depan
            // %kata% : mencari kata depan, tengah, belakang
            $movies = Movie::where('title', 'LIKE', '%' . $title . '%')->where(
                'actived',
                1
            )->orderBy('created_at', 'DESC')->get();

        } else {
            $movies = Movie::where('actived', 1)->orderBy('created_at', 'DESC')->get();
        }

        return view('movies', compact('movies'));
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies = Movie::all();
        return view('admin.movies.index', compact('movies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.movies.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //dd($request->all());
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required|numeric',
            'poster' => 'required|mimes:jpg,jpeg,png,svg,webp',
            'description' => 'required|min:10',

        ], [
            'title.required' => 'Judul film harus diisi',
            'duration.required' => 'Durasi film harus diisi',
            'genre.required' => 'Genre film harus diisi',
            'director.required' => 'Sutradara harus diisi',
            'age_rating.required' => 'Usia minimal harus diisi',
            'age_rating.numeric' => 'Usia minimal harus diisi dengan angka',
            'poster.required' => 'postef file harus diisi',
            'poster.mimes' => 'Poster file harus berupa JPG/JPEG/SVG/PNG/WEBP',
            'description' => 'Sinopsis harus diisi',
        ]);
        $gamnbar = $request->file('poster');
        $namaGambar = Str::random(5) . "-poster ." . $gamnbar->getClientOriginalExtension();
        $path = $gamnbar->storeAs("poster", $namaGambar, "public");

        $createData = Movie::create([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            'poster' => $path,
            'description' => $request->description,
            'actived' => 1
        ]);
        if ($createData) {
            return redirect()->route('admin.movies.index')->with('success', "Berhasil tambah data!!");
        } else {
            return redirect()->back()->with('error', "Gagal!!, silahkan coba lagi");
        }
    }



    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Movie $movie, $id)
    {
        $movie = Movie::find($id);
        return view('admin.movies.edit', compact('movie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //dd($request->all());
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required|numeric',
            'poster' => 'mimes:jpg,jpeg,png,svg,webp',
            'description' => 'required|min:10',

        ], [
            'title.required' => 'Judul film harus diisi',
            'duration.required' => 'Durasi film harus diisi',
            'genre.required' => 'Genre film harus diisi',
            'director.required' => 'Sutradara harus diisi',
            'age_rating.required' => 'Usia minimal harus diisi',
            'age_rating.numeric' => 'Usia minimal harus diisi dengan angka',
            'poster.mimes' => 'Poster file harus berupa JPG/JPEG/SVG/PNG/WEBP',
            'description' => 'Sinopsis harus diisi',
        ]);
        $movie = Movie::find($id);
        if ($request->file('poster')) {
            $fileSebelumnya = storage_path("app/public/" . $movie['poster']);
            if (file_exists($fileSebelumnya)) {
                unlink($fileSebelumnya);
            }
            $gambar = $request->file('poster');
            $namaGambar = Str::random(5) . "-poster ." . $gambar->getClientOriginalExtension();
            $path = $gambar->storeAs("poster", $namaGambar, "public");
        }

        $updateData = Movie::where('id', $id)->update([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            'poster' => $path ?? $movie['poster'],
            'description' => $request->description,
            'actived' => 1
        ]);
        if ($updateData) {
            return redirect()->route('admin.movies.index')->with('success', "Berhasil ubah data!!");
        } else {
            return redirect()->back()->with('error', "Gagal!!, silahkan coba lagi");
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $schedules = Schedule::where('movie_id', $id)->count();
        if ($schedules) {
            return redirect()->route('admin.movies.index')->with('failed', 'Tidak dapat menghapus data bioskop! Data tertaut dengan jadwal tayang');
        }
        $deleteData = Movie::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->route('admin.movies.index')->with('success', 'Berhasil Menghapus Data');
        } else {
            return redirect()->back()->with('failed', 'Gagal! Silahkan coba lagi');
        }
    }

    public function nonAktif($id)
    {
        $movie = Movie::findOrFail($id);
        $movie->actived = 0; //ubah status jadi non-aktif
        $movie->save();

        return redirect()->route('admin.movies.index')->with('success', 'Film berhasil di nonaktifkan');
    }

    public function exportExcel()
    {
        $file_name = "data-film.xlsx";
        return Excel::download(new MovieExport, $file_name);
    }

    public function trash()
    {
        $movies = Movie::onlyTrashed()->get();
        return view('admin.movies.trash', compact('movies'));
    }

    public function restore($id)
    {
        $movie = Movie::onlyTrashed()->find($id);

        $movie->restore();

        return redirect()->route('admin.movies.index')->with('success', 'Berhasil Mengembalikan Data');
    }

    public function deletePermanent($id)
    {
        $movie = Movie::onlyTrashed()->find($id);

        $movie->forceDelete();

        return redirect()->back()->with('success', 'Berhasil menghapus data secara permanen');
    }

    public function datachart(){
        $moviesactive=Movie::where('actived', 1)->count();
        $moviesnonactive=Movie::where('actived', 0)->count();
        $labels=['film aktif','film non-aktif'];
        $data= [$moviesactive,$moviesnonactive];
        return response()->json([
            'labels'=>$labels,
            'data'=>$data
        ]);
    }


public function dataForDatatables()
    {
        //siapkan query eloquent dari model Movie
        $movies = Movie::query();
        //DataTables::of($movies) : menyiapkan data untuk DataTables, data diambil dari $movie
        return DataTables::of($movies)
            ->addIndexColumn() //memberikan nomor 1, 2, dst di column table
            //addColumn : menambahkan data selain dari table movies, digunakan untuk button aksi dan data yang perlu di manipulasi
            ->addColumn('imgPoster', function ($data) {
                $urlImage = asset('storage') . "/" . $data['poster'];
                //menambahkan data baru bernama imgPoster dengan hasil tag img yang link nya udah nyambung ke storage "' untuk konten ke variable
                return '<img src="' . $urlImage . '" width="200px">';
            })

            ->addColumn('activatedBadge', function ($data) {
                //membuat data activatedBadge yang akan mengembalikan badge warna sesuai status
                if ($data->actived == 1) {
                    return '<span class="badge badge-success">Aktif</span>';
                } else {
                    return '<span class="badge badge-secondary">Non-Aktif</span>';
                }
            })
            ->addColumn('buttons', function ($data) {
                $btnDetail = '<button class="btn btn-secondary me-2" onclick=\'showModal(' . json_encode($data) . ')\'>Detail</button>';
                $btnEdit = '<a href="' . route('admin.movies.edit', $data->id) . '" class="btn btn-primary me-2">Edit</a>';
                $btnDelete = '<form class="me-2" action="' . route('admin.movies.destroy', $data->id) . '" method="POST">' .
                    csrf_field() .
                    method_field('DELETE') .
                    '<button type="submit" class="btn btn-danger">Hapus</button>
                    </form>';

                $btnNonAktif = '';
                if ($data->actived == 1) {
                    $btnNonAktif = '<form class="me-2" action="' . route('admin.movies.nonaktif', $data->id) . '" method="POST">' .
                        csrf_field() .
                        method_field('PATCH') .
                        '<button type="submit" class="btn btn-warning">Non-Aktif</button>
                    </form>';
                }
                return '<div class="d-flex justify-content-center">' . $btnDetail . $btnEdit . $btnDelete . $btnNonAktif . '</div>';
            })
            //rawColumns([]) : mendaftarkan column yang dibuat di addCOlumn
            ->rawColumns(['imgPoster', 'activatedBadge', 'buttons'])
            ->make(true); //mengubah query menjadi JSON (format yang dibaca datatables)
    }
}
