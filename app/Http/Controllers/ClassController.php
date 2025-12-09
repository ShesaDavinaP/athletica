<?php

namespace App\Http\Controllers;

use App\Exports\ClassExport;
use App\Models\ClassModel;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;


class ClassController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $classes = ClassModel::all();
        return view('admin.class.index', compact('classes'));
    }

    public function datatables()
    {
        $classes = ClassModel::with('trainer')->get();
        return DataTables::of($classes)
            ->addIndexColumn()
            ->addColumn('trainer_id', function ($class) {
                return $class->trainer ? $class['trainer']['name'] : '-';
            })
            ->addColumn('btnActions', function ($class) {
                $btnDetail = '<button class="btn btn-sm btn-secondary" onclick=\'showModal(' . json_encode($class) . ')\'>Detail</button>';
                $btnEdit = '<a href="' . route('admin.classes.edit', $class['id']) . '" class="btn btn-sm btn-info">Edit</a>';
                $btnDelete = '<form action="' . route('admin.classes.delete', $class['id']) . '" method="POST" class="d-inline">' .
                    csrf_field() . method_field('DELETE') . '<button type="submit" class="btn btn-sm btn-danger">Delete</button></form>';
                return '<div class="d-flex align-items-center gap-2">' . $btnDetail . $btnEdit . $btnDelete . '</div>';
            })
            ->rawColumns(['trainer_id', 'btnActions'])
            ->make(true);
    }

    public function classSchedule($classId)
    {
        $class = ClassModel::with(['schedules', 'schedules.trainer'])
            ->findOrFail($classId);

        // kelompokkan berdasarkan tanggal
        $groupedSchedules = $class->schedules
            ->sortBy(['date', 'start_time'])
            ->groupBy('date');

        return view('schedule.detail-class', compact('class', 'groupedSchedules'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $trainers = User::where('role', 'trainer')->get();
        return view('admin.class.create', compact('trainers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'class_name' => 'required|in:Yoga,Zumba,Weight Training',
            'description' => 'required|min:10',
            'capacity' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,svg,webp',
        ], [
            'class_name.required' => 'Nama Kelas harus diisi',
            'description.required' => 'Deskripsi Kelas harus diisi',
            'description.min' => 'Deskripsi harus diisi minimal 10 karakter',
            'capacity.required' => 'Kapasitas Kelas harus diisi',
            'image.mimes' => 'Format foto wajib berupa jpg, jpeg, png, svg, webp',
        ]);
        if ($request->class_name === 'Yoga' && $request->capacity > 21) {
            return redirect()->back()->withInput()->with('error', 'Kapasitas kelas yoga tidak boleh lebih dari 20 orang');
        }
        if ($request->class_name === 'Zumba' && $request->capacity > 31) {
            return redirect()->back()->withInput()->with('error', 'Kapasitas kelas zumba tidak boleh lebih dari 30 orang');
        }
        if ($request->class_name === 'Weight Training' && $request->capacity > 16) {
            return redirect()->back()->withInput()->with('error', 'Kapasitas kelas weight training tidak boleh lebih dari 15 orang');
        }

        $image = $request->file('image');
        $namaFile = rand(1, 10) . "-image." . $image->getClientOriginalExtension();
        $path = $image->storeAs("images", $namaFile, "public");

        $createData = ClassModel::create([
            'class_name' => $request->class_name,
            'description' => $request->description,
            'capacity' => $request->capacity,
            'trainer_id' => $request->trainer_id,
            'image' => $path
        ]);
        if ($createData) {
            return redirect()->route('admin.classes.index')->with('success', 'Berhasil tambah data kelas!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silakan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $class = ClassModel::find($id);
        return view('admin.class.edit', compact('class'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'class_name' => 'required|in:Yoga,Zumba,Weight Training',
            'description' => 'required|min:10',
            'capacity' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,svg,webp',
        ], [
            'class_name.required' => 'Nama Kelas harus diisi',
            'description.required' => 'Deskripsi Kelas harus diisi',
            'description.min' => 'Deskripsi harus diisi minimal 10 karakter',
            'capacity.required' => 'Kapasitas Kelas harus diisi',
            'image.mimes' => 'Format foto wajib berupa jpg, jpeg, png, svg, webp',
        ]);
        if ($request->class_name === 'Yoga' && $request->capacity > 21) {
            return redirect()->back()->withInput()->with('error', 'Kapasitas kelas yoga tidak boleh lebih dari 20 orang');
        }
        if ($request->class_name === 'Zumba' && $request->capacity > 31) {
            return redirect()->back()->withInput()->with('error', 'Kapasitas kelas zumba tidak boleh lebih dari 30 orang');
        }
        if ($request->class_name === 'Weight Training' && $request->capacity > 16) {
            return redirect()->back()->withInput()->with('error', 'Kapasitas kelas weight training tidak boleh lebih dari 15 orang');
        }

        $class = ClassModel::find($id);
        // cek jika ada image baru
        if ($request->file('image')) {
            // ambil lokasi image lama
            $imageSebelumnya = storage_path('app/public/' . $class->image);
            // cek jika file ada di lokasi tsb
            if (file_exists($imageSebelumnya)) {
                // hapus file lama
                unlink($imageSebelumnya);
            }

            // ambil data file dari input
            $image = $request->file('image');
            // buat nama file di public /storage
            // nama dibuat baru dan unik untuk menghindari nama file yang sama : <acak>_<waktu>.<ekstensi file>
            // getClientOriginalExtension() : mengambil ekstensi file asli
            $namaFile = rand(1, 10) . "-image." . $image->getClientOriginalExtension();
            // simpan file ke public/storage
            // storeAs('folder tujuan', 'nama file')
            // visibility('public') : agar file dapat di akses publik
            $path = $image->storeAs("images", $namaFile, "public");
        }

        $updateData = ClassModel::where('id', $id)->update([
            'class_name' => $request->class_name,
            'description' => $request->description,
            'capacity' => $request->capacity,
            'trainer_id' => $request->trainer_id,
            'image' => $path ?? $class->image,
        ]);
        if ($updateData) {
            return redirect()->route('admin.classes.index')->with('success', 'Berhasil mengedit kelas!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silakan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $schedules = Schedule::where('class_id', $id)->count();
        if ($schedules) {
            return redirect()->route('admin.classes.index')->with('error', 'Tidak dapat menghapus data kelas! Data tertaut dengan data jadwal');
        }
        ClassModel::where('id', $id)->delete();
        return redirect()->route('admin.classes.index')->with('success', 'Berhasil Menghapus Data Kelas');
    }

    public function trash()
    {
        $classTrash = ClassModel::onlyTrashed()->get();
        return view('admin.class.trash', compact('classTrash'));
    }

    public function restore($id)
    {
        $class = ClassModel::onlyTrashed()->find($id);
        $class->restore();
        return redirect()->route('admin.classes.index')->with('success', 'Berhasil mengembalikan data');
    }

    public function deletePermanent($id)
    {
        $deletePermanent = ClassModel::onlyTrashed()->find($id);
        $deletePermanent->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus seutuhnya');
    }

    public function exportExcel()
    {
        $fileName = 'data-kelas.xlsx';
        return Excel::download(new ClassExport, $fileName);
    }
}
