<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UserExport;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index()
    {
        $pengguna = User::all();
        return view('admin.pengguna.index', compact('pengguna'));
    }

    public function home()
    {
        $users = User::where('actived', 1)->orderBy('created_at', 'DESC')->limit(4)->get();
        return view('home', compact('users'));
    }

    public function homeAllUsers()
    {
        $users = User::where('actived', 1)->orderBy('created_at', 'DESC')->get();
        return view('home_users', compact('users'));
    }

    public function create()
    {
        return view('admin.pengguna.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:10',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'staff',
        ]);

        return redirect()->route('admin.pengguna.index')->with('success', 'User berhasil dibuat!');
    }

    public function edit(string $id)
    {
        $pengguna = User::find($id);
        return view('admin.pengguna.edit', compact('pengguna'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:10',
        ], [
            'name.required' => 'Nama Lengkap Harus diisi',
            'name.min' => 'Nama Lengkap harus minimal 3 karakter',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Email harus valid',
            'password.min' => 'Password harus minimal 10 karakter',
        ]);

        $user = User::find($id);
        if (!$user) {
            return redirect()->back()->with('failed', 'User tidak ditemukan');
        }

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->role = 'staff'; // jika mau dinamis, sesuaikan disini
        $user->save();

        return redirect()->route('admin.pengguna.index')->with('success', 'Berhasil mengubah data Admin & Staff!');
    }

    public function destroy(string $id)
    {
        $deleteData = User::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->route('admin.pengguna.index')->with('success', 'Berhasil menghapus data Admin & Staff!');
        } else {
            return redirect()->back()->with('failed', 'Gagal menghapus data Admin & Staff!');
        }
    }

    public function signUp(Request $request)
    {
        $request->validate([
            'first_name' => 'required|min:3',
            'last_name' => 'required|min:3',
            'email' => 'required|email:dns',
            'password' => 'required|min:3'
        ], [
            'first_name.required' => "Nama depan wajib diisi",
            'first_name.min' => 'Nama depan minimal 3 huruf',
            'last_name.required' => 'Nama belakang wajib diisi',
            'last_name.min' => 'Nama belakang minimal 3 huruf',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 3 karakter',
        ]);

        $createUser = User::create([
            'name' => $request->first_name . " " . $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user'
        ]);

        if ($createUser) {
            return redirect()->route('login')->with('success', 'Silahkan login!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    public function loginAuth(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ], [
            'email.required' => 'Email harus diisi',
            'password.required' => 'Password harus diisi',
        ]);

        $data = $request->only(['email', 'password']);

        if(Auth::attempt($data)) {
            if(Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Login Berhasil!');
            } elseif(Auth::user()->role == 'staff') {
                return redirect()->route('staff.dashboard')->with('success', 'Login Berhasil!');
            } else {
                return redirect()->route('home')->with('success', 'Login Berhasil!');
            }
        } else {
            return redirect()->back()->with('error', 'Login Gagal, pastikan email atau password benar');
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('home')->with('logout', 'Berhasil logout! Silahkan login kembali untuk akses lengkap');
    }

    public function export()
    {
        $fileName = 'data-user.csv';
        return Excel::download(new UserExport, $fileName);
    }

    public function trash()
    {
        $usersTrash = User::onlyTrashed()->get();
        return view('admin.pengguna.trash', compact('usersTrash'));
    }

    public function restore($id)
    {
        $user = User::onlyTrashed()->find($id);
        if ($user) {
            $user->restore();
            return redirect()->route('admin.pengguna.index')->with('success', 'Berhasil mengembalikan data');
        }
        return redirect()->route('admin.pengguna.index')->with('failed', 'Data tidak ditemukan');
    }

    public function deletePermanent($id)
    {
        $user = User::onlyTrashed()->find($id);
        if ($user) {
            $user->forceDelete();
            return redirect()->route('admin.pengguna.index')->with('success', 'Berhasil menghapus data secara permanen!');
        }
        return redirect()->route('admin.pengguna.index')->with('failed', 'Data tidak ditemukan');
    }
    public function datatables(Request $request)
{
    $users = User::query();

    return DataTables::of($users)
        ->addIndexColumn() // untuk nomor urut
        ->addColumn('action', function ($user) {
            $edit = '<a href="'.route('admin.pengguna.edit', $user->id).'" class="btn btn-info btn-sm">Edit</a>';
            $delete = '<form action="'.route('admin.pengguna.delete', $user->id).'" method="POST" style="display:inline-block;">
                        '.csrf_field().method_field('DELETE').'
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                       </form>';
            return $edit . ' ' . $delete;
        })
        ->editColumn('role', function($user) {
            if ($user->role == 'admin') {
                return '<span style="color: blue;">'.$user->role.'</span>';
            } elseif ($user->role == 'staff') {
                return '<span style="color: green;">'.$user->role.'</span>';
            } else {
                return $user->role;
            }
        })
        ->rawColumns(['action', 'role']) // agar HTML di kolom diparsing
        ->make(true);
}
}
