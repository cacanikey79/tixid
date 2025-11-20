<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PromoExport;
use Yajra\DataTables\Facades\DataTables;

class PromoController extends Controller
{
    /**
     * Tampilkan semua promo (index)
     * Tambah fitur search
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $promos = Promo::query();

        if ($search) {
            $promos = $promos->where('promo', 'LIKE', "%{$search}%")
                             ->orWhere('tipe_promo', 'LIKE', "%{$search}%");
        }

        $promos = $promos->orderBy('created_at', 'desc')->get();

        return view('staff.promo.index', compact('promos', 'search'));
    }

    public function create()
    {
        return view('staff.promo.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'promo' => 'required|string|max:255',
            'tipe_promo' => 'required|in:percent,fixed',
            'diskon' => 'required|integer|min:0',
        ]);

        Promo::create([
            'promo' => $validated['promo'],
            'tipe_promo' => $validated['tipe_promo'],
            'diskon' => $validated['diskon'],
            'active' => 1,
        ]);

        return redirect()->route('staff.promo.index')->with('success', 'Promo berhasil dibuat.');
    }

    public function edit($id)
    {
        $promo = Promo::findOrFail($id);
        return view('staff.promo.edit', compact('promo'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'promo' => 'required|string|max:255',
            'tipe_promo' => 'required|in:percent,fixed',
            'diskon' => 'required|integer|min:0',
        ]);

        $promo = Promo::findOrFail($id);
        $promo->update([
            'promo' => $request->promo,
            'tipe_promo' => $request->tipe_promo,
            'diskon' => $request->diskon,
        ]);

        return redirect()->route('staff.promo.index')->with('success', 'Promo berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $promo = Promo::findOrFail($id);
        $promo->delete();
        return redirect()->route('staff.promo.index')->with('success', 'Promo berhasil dipindahkan ke trash.');
    }

    public function toggle($id)
    {
        $promo = Promo::findOrFail($id);
        $promo->active = !$promo->active;
        $promo->save();

        return redirect()->route('staff.promo.index')->with('success', 'Status promo berhasil diubah!');
    }

    public function export()
    {
        return Excel::download(new PromoExport, 'data-promo.xlsx');
    }

    // Trash, Restore, Delete Permanent
    public function trash()
    {
        $promosTrash = Promo::onlyTrashed()->orderBy('deleted_at', 'desc')->get();
        return view('staff.promo.trash', compact('promosTrash'));
    }

    public function restore($id)
    {
        $promo = Promo::onlyTrashed()->findOrFail($id);
        $promo->restore();
        return redirect()->route('staff.promo.trash')->with('success', 'Promo berhasil dikembalikan!');
    }

    public function deletePermanent($id)
    {
        $promo = Promo::onlyTrashed()->findOrFail($id);
        $promo->forceDelete();
        return redirect()->route('staff.promo.trash')->with('success', 'Promo berhasil dihapus permanen!');
    }

    /**
     * DataTables untuk AJAX (opsional, bisa dipakai untuk search dinamis)
     */
    public function datatables(Request $request)
    {
        $promos = Promo::query();

        if ($request->search['value']) {
            $search = $request->search['value'];
            $promos = $promos->where('promo', 'LIKE', "%{$search}%")
                             ->orWhere('tipe_promo', 'LIKE', "%{$search}%");
        }

        return DataTables::of($promos)
            ->addIndexColumn()
            ->addColumn('active_badge', function ($promo) {
                return $promo->active
                    ? '<span class="badge bg-success">Aktif</span>'
                    : '<span class="badge bg-secondary">Nonaktif</span>';
            })
            ->addColumn('action', function ($promo) {
                $btnEdit = '<a href="' . route('staff.promo.edit', $promo->id) . '" class="btn btn-sm btn-warning me-1">Edit</a>';
                $btnToggle = '<form action="' . route('staff.promo.toggleActive', $promo->id) . '" method="POST" class="d-inline">'
                    . csrf_field() . method_field('PUT') . '
                    <button type="submit" class="btn btn-sm btn-' . ($promo->active ? 'secondary' : 'success') . '">'
                    . ($promo->active ? 'Nonaktifkan' : 'Aktifkan') . '</button>
                    </form>';
                $btnDelete = '<form action="' . route('staff.promo.delete', $promo->id) . '" method="POST" class="d-inline" onsubmit="return confirm(\'Yakin ingin menghapus promo ini?\');">'
                    . csrf_field() . method_field('DELETE') . '
                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>';

                return '<div class="d-flex flex-wrap justify-content-center">' . $btnEdit . $btnToggle . $btnDelete . '</div>';
            })
            ->rawColumns(['active_badge', 'action'])
            ->make(true);
    }
}
