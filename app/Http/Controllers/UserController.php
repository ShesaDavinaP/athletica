<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TrainerExport;
use App\Models\ClassModel;
use App\Models\Schedule;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{

    public function register(Request $request)
    {
        $request->validate([
            'first_name' => 'required|min:3',
            'last_name' => 'required|min:3',
            'email' => 'required',
            'password' => 'required'
        ], [
            'first_name.required' => 'Nama depan wajib diisi',
            'first_name.min' => 'Nama depan diisi minimal 3 karakter',
            'last_name.required' => 'Nama belakang wajib diisi',
            'last_name.min' => 'Nama belakang diisi minimal 3 karakter',
            'email.required' => 'Email wajib diisi',
            'password.required' => 'Password wajib diisi'
        ]);

        $createData = User::create([
            'name' => $request->first_name . " " . $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'member'
        ]);

        if ($createData) {
            return redirect()->route('login')->with('success', 'Berhasil membuat akun. Silakan login!');
        } else {
            return redirect()->back()->with('error', 'Gagal! Silakan coba lagi');
        }
    }

    public function loginAuth(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ], [
            'email.required' => 'Email harus diisi',
            'password.required' => 'Password harus diisi'
        ]);
        $data = $request->only(['email', 'password']);
        if (Auth::attempt($data)) {
            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Berhasil login!');
            } elseif (Auth::user()->role == 'trainer') {
                return redirect()->route('trainer.dashboard')->with('success', 'Berhasil login!');
            } else {
                return redirect()->route('home')->with('success', 'Berhasil login!');
            }
            return redirect()->route('home')->with('success', 'Berhasil login!');
        } else {
            return redirect()->back()->with('error', 'Gagal! pastikan email dan password sesuai');
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('home')->with('logout', 'Anda sudah log out! Silakan login kembali untuk akses lengkap');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $trainers = User::where('role', 'trainer')->get();
        return view('admin.trainer.index', compact('trainers'));
    }

    public function datatables()
    {
        $trainers = User::whereIn('role', ['trainer']);
        return DataTables::of($trainers)
        ->addIndexColumn()
        ->addColumn('role', function($trainer) {
            if ($trainer['role'] == 'trainer') {
                return '<span class="badge bg-info text-dark">Trainer</span>';
            }
        })
        ->addColumn('btnActions', function($trainer) {
            $btnEdit = '<a href="'. route('admin.trainers.edit', $trainer['id']) .'" class="btn btn-sm btn-info">Edit</a>';
            $btnDelete = '<form action="'. route('admin.trainers.delete', $trainer['id']) .'" method="POST">'.
                            csrf_field() .
                            method_field('DELETE') .'
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>';

            return '<div class="d-flex align-items-center gap-2">' . $btnEdit . $btnDelete . '</div>';
        })
        ->rawColumns(['role', 'btnActions'])
        ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.trainer.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|unique:users,email',
            'password' => 'required|min:6'
        ], [
            'name.required' => 'Nama harus diisi',
            'name.min' => 'Nama harus lebih dari 3 huruf',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Gunakan format email yang valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 6 karakter',
        ]);

        $createData = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'trainer'
        ]);

        if ($createData) {
            return redirect()->route('admin.trainers.index')->with('success', 'Berhasil membuat data pelatih!');
        } else {
            return redirect()->back()->with('error', 'Gagal menambah data! Silakan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $trainer = User::find($id);
        return view('admin.trainer.edit', compact('trainer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required'
        ], [
            'name.required' => 'Nama harus diisi',
            'name.min' => 'Nama harus diisi minimal 3 karakter',
            'email.required' => 'Email harus diisi'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $updateData = User::where('id', $id)->update($data);

        if ($updateData) {
            return redirect()->route('admin.trainers.index')->with('success', 'Berhasil mengubah data!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silakan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $schedules = Schedule::where('trainer_id', $id)->count();
        if ($schedules) {
            return redirect()->route('admin.trainers.index')->with('error', 'Tidak dapat menghapus data trainer! Data tertaut dengan jadwal');
        }
        $classes = ClassModel::where('trainer_id', $id)->count();
        if ($classes) {
            return redirect()->route('admin.trainers.index')->with('error', 'Tidak dapat menghapus data kelas! Data tertaut dengan data trainer');
        }
        User::where('id', $id)->delete();
        return redirect()->route('admin.trainers.index')->with('success', 'Berhasil Menghapus Data User');
    }

    public function trash()
    {
        $trainerTrash = User::onlyTrashed()->get();
        return view('admin.trainer.trash', compact('trainerTrash'));
    }

    public function restore($id)
    {
        $trainer = User::onlyTrashed()->find($id);
        $trainer->restore();
        return redirect()->route('admin.trainers.index')->with('success', 'Berhasil mengembalikan data');
    }

    public function deletePermanent($id)
    {
        $deletePermanent = User::onlyTrashed()->find($id);
        $deletePermanent->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus seutuhnya');
    }

    public function exportExcel()
    {
        $fileName = 'data-petugas.xlsx';
        return Excel::download(new TrainerExport, $fileName);
    }
}
