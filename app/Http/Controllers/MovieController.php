<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MovieExport;
use Yajra\DataTables\Facades\DataTables;

class MovieController extends Controller
{
    // List semua film
    public function index()
    {
        return view('admin.movie.index');
    }
    public function chartData()
    {
        $movieActive = Movie::where('actived',1)->count();
        $movieNonActive = Movie::where('actived',0)->count();
        $data = [$movieActive,$movieNonActive];
        return response()->json([
            'data' =>$data
        ]);
    }

    // Home: tampilkan film aktif terbaru (limit 4)
    public function home()
    {
        $movies = Movie::where('actived', 1)->latest()->limit(4)->get();
        return view('home', compact('movies'));
    }

    // Home: semua film aktif (dengan pencarian)
    public function homeAllMovies(Request $request)
    {
        $title = $request->search_movie;
        if ($title != "") {
            $movies = Movie::where("title", "LIKE", "%" . $title . "%")
                ->where('actived', 1)
                ->orderBy('created_at', 'DESC')
                ->get();
        } else {
            $movies = Movie::where('actived', 1)
                ->orderBy('created_at', 'DESC')
                ->get();
        }

        return view('home_movies', compact('movies'));
    }

    // Detail jadwal film
    public function movieSchedules($movie_id, Request $request)
    {
        $priceSort = $request->price;

        if ($priceSort) {
            $movie = Movie::where('id', $movie_id)
                ->with(['schedules' => function ($q) use ($priceSort) {
                    $q->orderBy('price', $priceSort);
                }, 'schedules.cinema'])
                ->first();
        } else {
            $movie = Movie::where('id', $movie_id)
                ->with(['schedules', 'schedules.cinema'])
                ->first();
        }

        return view('schedule.detail-film', compact('movie'));
    }

    // Form tambah film
    public function create()
    {
        return view('admin.movie.create');
    }

    // Simpan data film baru
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'genre' => 'required',
            'duration' => 'required',
            'director' => 'required',
            'age_rating' => 'required|numeric',
            'poster' => 'required|mimes:png,jpg,jpeg|max:2048',
            'description' => 'required|min:10',
        ]);

        $gambar = $request->file('poster');
        $namaGambar = Str::random(5) . "-poster." . $gambar->getClientOriginalExtension();
        $path = $gambar->storeAs('poster', $namaGambar, 'public');

        Movie::create([
            'title' => $request->title,
            'genre' => $request->genre,
            'duration' => $request->duration,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            'description' => $request->description,
            'poster' => $path,
            'actived' => 1,
        ]);

        return redirect()->route('admin.movies.index')->with('success', 'Berhasil membuat data film!');
    }

    // Edit film
    public function edit($id)
    {
        $movie = Movie::findOrFail($id);
        return view('admin.movie.edit', compact('movie'));
    }

    // Update film
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'genre' => 'required',
            'duration' => 'required',
            'director' => 'required',
            'age_rating' => 'required|numeric',
            'poster' => 'mimes:png,jpg,jpeg|max:2048',
            'description' => 'required|min:10',
        ]);

        $movie = Movie::findOrFail($id);

        if ($request->file('poster')) {
            if ($movie->poster && Storage::disk('public')->exists($movie->poster)) {
                Storage::disk('public')->delete($movie->poster);
            }
            $gambar = $request->file('poster');
            $namaGambar = Str::random(5) . "-poster." . $gambar->getClientOriginalExtension();
            $path = $gambar->storeAs('poster', $namaGambar, 'public');
            $movie->poster = $path;
        }

        $movie->update([
            'title' => $request->title,
            'genre' => $request->genre,
            'duration' => $request->duration,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.movies.index')->with('success', 'Berhasil mengubah data film!');
    }

    // Soft delete (Trash)
    public function destroy($id)
    {
        $schedules = Schedule::where('movie_id', $id)->count();
        if ($schedules) {
            return redirect()->route('admin.movies.index')->with('failed', 'Tidak dapat menghapus film! Tertaut dengan jadwal tayang.');
        }

        $movie = Movie::findOrFail($id);
        $movie->delete(); // masuk trash
        return redirect()->route('admin.movies.index')->with('success', 'Film berhasil dipindahkan ke Trash');
    }

    // Toggle status aktif/nonaktif
    public function toggleStatus($id)
    {
        $movie = Movie::findOrFail($id);
        $movie->actived = !$movie->actived;
        $movie->save();

        return redirect()->route('admin.movies.index')->with('success', 'Status film berhasil diubah!');
    }

    // Export film
    public function export()
    {
        return Excel::download(new MovieExport, 'data-film.xlsx');
    }

    // Halaman Trash
    public function trash()
    {
        $moviesTrash = Movie::onlyTrashed()->get();
        return view('admin.movie.trash', compact('moviesTrash'));
    }

    // Restore film
    public function restore($id)
    {
        $movie = Movie::onlyTrashed()->findOrFail($id);
        $movie->restore();
        return redirect()->route('admin.movies.index')->with('success', 'Film berhasil dikembalikan!');
    }

    // Hapus permanen
    public function deletePermanent($id)
    {
        $movie = Movie::onlyTrashed()->findOrFail($id);

        if ($movie->poster && Storage::disk('public')->exists($movie->poster)) {
            Storage::disk('public')->delete($movie->poster);
        }

        $movie->forceDelete();

        return redirect()->route('admin.movies.index')->with('success', 'Film berhasil dihapus permanen!');
    }

        public function datatables()
    {
        $movies = Movie::query();

        return DataTables::of($movies)
            ->addIndexColumn()
            ->addColumn('poster_img', function ($movie) {
                $url = asset('storage/' . $movie->poster);
                return '<img src="' . $url . '" width="70">';
            })
            ->addColumn('actived_badge', function ($movie) {
                return $movie->actived
                    ? '<span class="badge bg-success">Aktif</span>'
                    : '<span class="badge bg-secondary">Non-Aktif</span>';
            })
            ->addColumn('action', function ($movie) {
                $btnDetail = '<button type="button" class="btn btn-secondary me-1" onclick=\'showModal(' . json_encode($movie) . ')\'>Detail</button>';
                $btnEdit = '<a href="' . route('admin.movies.edit', $movie->id) . '" class="btn btn-primary me-1">Edit</a>';
                $btnDelete = '<form action="' . route('admin.movies.delete', $movie->id) . '" method="POST" style="display:inline-block">'
                    . csrf_field() . method_field('DELETE') . '
                    <button type="submit" class="btn btn-danger me-1">Hapus</button>
                </form>';

                $btnToggle = '<form action="' . route('admin.movies.toggleStatus', $movie->id) . '" method="POST" style="display:inline-block">'
                    . csrf_field() . method_field('PUT') . '
                    <button type="submit" class="btn btn-warning">'
                    . ($movie->actived ? 'Nonaktifkan' : 'Aktifkan')
                    . '</button>
                </form>';

                return '<div class="d-flex justify-content-center align-items-center flex-wrap">'
                    . $btnDetail . $btnEdit . $btnDelete . $btnToggle . '</div>';
            })
            ->rawColumns(['poster_img', 'actived_badge', 'action'])
            ->make(true);
    }
}
