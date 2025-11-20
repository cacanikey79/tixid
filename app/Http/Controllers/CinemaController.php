<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CinemaExport;
use Yajra\DataTables\Facades\DataTables;

class CinemaController extends Controller
{

    public function index()
    {
        // Hanya load view, data akan diambil melalui AJAX datatables
        return view('admin.cinema.index');
    }


    public function create()
    {
        return view('admin.cinema.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'location' => 'required|min:10',
        ]);

        Cinema::create([
            'name' => $request->name,
            'location' => $request->location,
        ]);

        return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil membuat data bioskop!');
    }


    public function edit($id)
    {
        $cinema = Cinema::findOrFail($id);
        return view('admin.cinema.edit', compact('cinema'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|min:3',
            'location' => 'required|min:10',
        ]);

        Cinema::where('id', $id)->update([
            'name' => $request->name,
            'location' => $request->location,
        ]);

        return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil memperbarui data bioskop!');
    }


    public function destroy($id)
    {
        $schedules = Schedule::where('cinema_id', $id)->count();

        if ($schedules) {
            return redirect()->route('admin.cinemas.index')
                ->with('failed', 'Tidak dapat menghapus data bioskop! Data tertaut dengan jadwal.');
        }

        Cinema::where('id', $id)->delete();

        return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil menghapus data bioskop!');
    }


    public function export()
    {
        return Excel::download(new CinemaExport, 'data-bioskop.xlsx');
    }


    public function trash()
    {
        $cinemasTrash = Cinema::onlyTrashed()->orderBy('deleted_at', 'desc')->get();
        return view('admin.cinema.trash', compact('cinemasTrash'));
    }

    public function restore($id)
    {
        $cinema = Cinema::onlyTrashed()->findOrFail($id);
        $cinema->restore();

        return redirect()->route('admin.cinemas.trash')->with('success', 'Bioskop berhasil dikembalikan!');
    }

    public function deletePermanent($id)
    {
        $cinema = Cinema::onlyTrashed()->findOrFail($id);
        $cinema->forceDelete();

        return redirect()->route('admin.cinemas.trash')->with('success', 'Bioskop berhasil dihapus permanen!');
    }


    public function datatables(Request $request)
{
    $cinemas = Cinema::query();

    return DataTables::of($cinemas)
        ->addIndexColumn()
        ->addColumn('action', function ($cinema) {
            // Tombol Detail (modal)

            // Tombol Edit
            $btnEdit = '<a href="' . route('admin.cinemas.edit', $cinema->id) . '" class="btn btn-primary me-1">Edit</a>';

            // Tombol Delete
            $btnDelete = '<form action="' . route('admin.cinemas.delete', $cinema->id) . '" method="POST" style="display:inline-block">'
                . csrf_field() . method_field('DELETE') . '
                <button type="submit" class="btn btn-danger me-1">Hapus</button>
            </form>';

            return '<div class="d-flex justify-content-center align-items-center flex-wrap">'
                 . $btnEdit . $btnDelete . '</div>';
        })
        ->rawColumns(['action'])
        ->make(true);
}
public function cinemaList()
{
    $cinemas = Cinema::all();
    return view('schedule.cinemas',compact('cinemas'));
}
public function cinemaSchedules($cinema_id)
{
    $schedules = Schedule::with(['movie', 'cinema'])
        ->where('cinema_id', $cinema_id)
        ->whereHas('movie', function($q){
            $q->where('actived', 1);
        })
        ->get();

    return view('schedule.cinema-schedules', compact('schedules'));
}
}
