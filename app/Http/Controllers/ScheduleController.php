<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use App\Exports\ScheduleExport;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cinemas = Cinema::all();
        $movies = Movie::all();

        // with() : mengambil data detail dari relasi, tidak hanya id nya
        // isi di dlm with diambil dr nama fungsi relasi di model
        $schedules = Schedule::with(['cinema', 'movie'])->get();

        return view('staff.schedule.index', compact('cinemas', 'movies', 'schedules'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'cinema_id' => 'required',
            'movie_id' => 'required',
            'price' => 'required|numeric',
            // validasi item array (.) validasi index ke berapapun (*)
            'hours.*' => 'required|date_format:H:i',
        ], [
            'cinema_id.required' => 'Bioskop harus dipilih',
            'movie_id.required' => 'Film harus dipilih',
            'price.required' => 'Harga Harus diisi',
            'price.numeric' => 'Harga Harus diisi dengan angka',
            'hours.*.required' => 'Jam tayang harus diisi minimal satu data',
            'hours.*.date_format' => 'Jam tayang harus diisi dengan jam:menit',
        ]);

        // pengecekan data berdasarkan cinema_id dan movie_id lalu ambil hours nya
        // value('hours') : hanya mengambil hours, ga perlu data lain
        $hours = Schedule::where('cinema_id', $request->cinema_id)->where('movie_id', $request->movie_id)->value('hours');
        // jika data blm ada $hours maka akan NULL, agar tetap array gunakan ternary
        // jika $hours ada isinya ambil, kalau NULL buar array kosong
        $hoursBefore = $hours ?? [];
        // gabungkan hours sebelumnya dgn yg baru ditambahkan
        $mergeHours = array_merge($hoursBefore, $request->hours);
        // hilangkan jam yg duplikat, gunakan array ini utk database
        $newHours = array_unique($mergeHours);
        // updateOrCreate() : jika cinema_id dan movie_id uda ada di schedule (UPDATE) kalau gaada (CREATE)

        $createData = Schedule::UpdateOrCreate([
            //mencari data
            'cinema_id' => $request->cinema_id,
            'movie_id' => $request->movie_id,
        ],[
            //update ini
            'price' => $request->price,
            'hours' => $newHours,
    ]);

        if ($createData) {
            return redirect()->route('staff.schedules.index')->with('success', 'Berhasil menambahkan data!');
        } else {
            return redirect()->back()->with('error', 'Gagal! coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //first() : mengambil satu data
        $schedule = Schedule::where('id', $id)->with(['cinema', 'movie'])->first();
        return view('staff.schedule.edit', compact('schedule'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'price' => 'required|numeric',
            'hours.*' => 'required|date_format:H:i'
        ], [
            'price.required' => 'Harga Harus diisi',
            'price.numeric' => 'Harga harus diisi dengan angka',
            'hours.*.required' => "Jam tayang harus diisi minimal satu data",
            'hours.*.date_format' => 'Jam tayang harus diisi dengan jam:menit',
        ]);

        $updateData = Schedule::where('id', $id)->update([
            'price' => $request->price,
            'hours' => array_unique($request->hours),
        ]);
        if ($updateData) {
            return redirect()->route('staff.schedules.index')->with('success', 'Berhasil mengubah data');
        } else {
            return redirect()->back()->with('error', 'Gagal! coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Schedule::where('id', $id)->delete();
        return redirect()->route('staff.schedules.index')->with('success', 'Berhasil menghapus data!');
    }

    public function trash()
     //onlyTrashed() : filter data yg dihps, yg deleted_at di phpmyadmin ny ada di isi tanggal, hanya filter tetap gunakakn get
    {
    $schedules = schedule::onlyTrashed()->with('cinema','movie')->get();
    return view('staff.schedule.trash',compact('schedules'));
    }

    public function restore($id)
    {
        //sebelum dicari, difilter dl diakses hanya yg sudah diapus
        $schedule = Schedule::onlyTrashed()->find($id);
        //restore() : mengembalikan data
        $schedule->restore();
        return redirect()->route('staff.schedules.index')->with('success', 'Berhsil mengembalikan Data!');
    }

    public function deletePermanent($id)
    {
        $schedule = Schedule::onlyTrashed()->find($id);
        //forcedelete() : hapus selamanya dr db
        $schedule->ForceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus data selamanya!');
    }

    public function exportExcel()
    {
        // nama file yang akan terunduh
        $fileName = 'data-film.xlsx';
        // proses download
        return Excel::download(new ScheduleExport, $fileName);
    }

    public function dataForDataTables()
    {
        $schedules = Schedule::with(['cinema', 'movie'])->get();

        return DataTables::of($schedules)
            ->addIndexColumn()
            ->addColumn('cinema', function($schedule)  {
                return $schedule->cinema->name ?? '-';
            })
            ->addColumn('movie', function($schedule) {
                return $schedule->movie->title ?? '-';
            })
            ->addColumn('price', function($s) {
                return 'Rp ' . number_format($s->price, 0, ',', '.');
            })
            ->addColumn('hours', function ($s) {
                if (!$s->hours) return '-';
                $hours = is_array($s->hours) ? $s->hours : explode(',', $s->hours);
                $h = '<ul class="mb-0 text-center">';
                foreach ($hours as $hour) {
                    $h .= "<li>{$hour}</li>";
                }
                return $h . '</ul>';
            })
            ->addColumn('buttons', function ($s) {
                $btnEdit = '<a href="' . route('staff.schedules.edit', $s->id) . '" class="btn btn-primary btn-sm me-1">Edit</a>';
                $btnDelete = '<form action="' . route('staff.schedules.delete', $s->id) . '" method="POST" style="display:inline-block">'
                    . csrf_field() . method_field('DELETE') . '
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>';
                return '<div class="d-flex justify-content-center align-items-center">' . $btnEdit . $btnDelete . '</div>';
            })
            ->rawColumns(['hours', 'buttons'])
            ->make(true);
    }
}
