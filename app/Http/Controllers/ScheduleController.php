<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Movie;
use App\Models\Cinema;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ScheduleController extends Controller
{

    public function index(Request $request)
    {
        $search = $request->input('search');

        $cinemas = Cinema::all();
        $movies = Movie::all();

        $schedules = Schedule::with(['cinema', 'movie']);

        if ($search) {
            $schedules = $schedules->whereHas('cinema', function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%");
            })->orWhereHas('movie', function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%");
            })->orWhereJsonContains('hours', $search);
        }

        $schedules = $schedules->get();

        return view('staff.schedule.index', compact('cinemas', 'movies', 'schedules', 'search'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'cinema_id'=> 'required',
            'movie_id'=>'required',
            'price'=>'required|numeric',
            'hours.*'=>'required',
        ],[
            'cinema_id.required'=>'Bioskop harus dipilih',
            'movie_id.required'=>'Film harus dipilih',
            'price.required'=>'Harga harus diisi',
            'price.numeric'=>'Harga harus diisi dengan angka',
            'hours.*.required'=>'Jam harus diisi minimal satu data jam',
        ]);

        $schedule = Schedule::where('cinema_id', $request->cinema_id)
            ->where('movie_id', $request->movie_id)
            ->first();

        $hours = $schedule ? $schedule['hours'] : [];

        $newHours = array_unique(array_merge($hours, $request->hours));

        $createdData = Schedule::updateOrCreate([
            'cinema_id' => $request->cinema_id,
            'movie_id' => $request->movie_id,
        ],[
            'price' => $request->price,
            'hours' => $newHours,
        ]);

        return $createdData
            ? redirect()->route('staff.schedules.index')->with('success','Berhasil menambah data!')
            : redirect()->back()->with('error',"Gagal! coba lagi");
    }

        public function edit($id)
    {
        $schedule = Schedule::where('id',$id)->with(['cinema','movie'])->first();
        return view('staff.schedule.edit',compact('schedule'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'price'=>'required|numeric',
            'hours.*'=> 'required|date_format:H:i'
        ],[
            'price.required'=>'Harga harus diisi',
            'price.numeric'=>'Harga harus diisi dengan angka',
            'hours.*.required'=>'Jam tayang harus diisi',
            'hours.*.date_format'=>'Jam tayang harus diisi dengan format jam:menit',
        ]);

        $updateData = Schedule::where('id',$id)->update([
            'price'=>$request->price,
            'hours'=> $request->hours
        ]);

        return $updateData
            ? redirect()->route('staff.schedules.index')->with('success','Berhasil mengubah data!')
            : redirect()->back()->with('error','Gagal! coba lagi!');
    }


    public function destroy($id)
    {
        Schedule::where('id',$id)->delete();
        return redirect()->route('staff.schedules.index')->with('success',"Berhasil");
    }


    public function trash()
    {
        $scheduleTrash = Schedule::with(['cinema','movie'])->onlyTrashed()->get();
        return view('staff.schedule.trash',compact('scheduleTrash'));
    }

    public function restore($id)
    {
        $schedule = Schedule::onlyTrashed()->findOrFail($id);
        $schedule->restore();
        return redirect()->route('staff.schedules.index')->with('success','Berhasil mengembalikan data');
    }

    public function deletePermanent($id)
    {
        $schedule = Schedule::onlyTrashed()->findOrFail($id);
        $schedule->forceDelete();
        return redirect()->route('staff.schedules.index')->with('success','Berhasil menghapus data secara permanen!');
    }


    public function datatables(Request $request)
{
    $schedules = Schedule::with(['cinema', 'movie']);

    return DataTables::of($schedules)
        ->addIndexColumn()
        ->addColumn('cinema_name', function($row){
            return $row->cinema->name;
        })
        ->addColumn('movie_title', function($row){
            return $row->movie->title;
        })
        ->addColumn('hours_list', function($row){
            return '<ul class="list-unstyled"><li>'.implode('</li><li>', $row->hours).'</li></ul>';
        })
        ->addColumn('action', function($row){
            $btnEdit = '<a href="'.route('staff.schedules.edit', $row->id).'" class="btn btn-primary btn-sm me-1">Edit</a>';
            $btnDelete = '<form method="POST" action="'.route('staff.schedules.delete', $row->id).'" style="display:inline-block;">
                               '.csrf_field().method_field('DELETE').'
                               <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm(\'Yakin ingin menghapus?\')">Hapus</button>
                           </form>';
            return '<div class="d-flex justify-content-center flex-wrap">'.$btnEdit.$btnDelete.'</div>';
        })
        ->rawColumns(['hours_list','action'])
        ->make(true);
}
}
