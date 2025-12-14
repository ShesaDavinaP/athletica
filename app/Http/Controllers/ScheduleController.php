<?php

namespace App\Http\Controllers;

use App\Exports\ScheduleExport;
use App\Models\ClassModel;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $schedules = Schedule::with('class.trainer')
            ->whereHas('class', function ($query) {
                $query->where('trainer_id', Auth::id());
            })->get();
        return view('trainer.schedule.index', compact('schedules'));
    }

    public function datatables()
    {
        $schedules = Schedule::with([
            'class.trainer',
            'bookings.user'
        ])->whereHas('class', function ($query) {
            $query->where('trainer_id', Auth::id());
        })->get();

        return DataTables::of($schedules)
            ->addIndexColumn()
            ->addColumn('members', function ($schedule) {
                if ($schedule->bookings->isEmpty()) {
                    return 'Belum ada member yang booking';
                }

                return $schedule->bookings
                    ->pluck('user.name')
                    ->implode(', ');
            })
            ->addColumn('class_id', function ($schedule) {
                return $schedule->class ? $schedule['class']['class_name'] : '-';
            })
            ->addColumn('start_end_time', function ($schedule) {
                return \Carbon\Carbon::parse($schedule['start_time'])->format('H:i') . ' - ' . \Carbon\Carbon::parse($schedule['end_time'])->format('H:i');
            })
            ->addColumn('price', function ($schedule) {
                return 'Rp. ' . number_format($schedule['price'], 0, ',', '.');
            })
            ->addColumn('btnActions', function ($schedule) {
                $btnDetail = '<button class="btn btn-sm btn-secondary" onclick=\'showModal(' . json_encode($schedule) . ')\'>Detail</button>';
                $btnEdit = '<a href="' . route('trainer.schedules.edit', $schedule['id']) . '" class="btn btn-sm btn-info">Edit</a>';
                $btnDelete = '<form action="' . route('trainer.schedules.delete', $schedule['id']) . '" method="POST">' .
                    csrf_field() .
                    method_field('DELETE') . '
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>';

                return '<div class="d-flex align-items-center gap-2">' . $btnDetail . $btnEdit . $btnDelete . '</div>';
            })
            ->rawColumns(['members', 'class_id', 'start_end_time', 'price', 'btnActions'])
            ->make(true);
    }

    public function homeSchedules()
    {
        $classes = ClassModel::with(['trainer'])->get();
        return view('schedules', compact('classes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classes = ClassModel::where('trainer_id', Auth::id())->get();
        return view('trainer.schedule.create', compact('classes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'date' => 'required|date',
            'price' => 'required',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
        ], [
            'class_id.required' => 'Nama Kelas harus dipilih',
            'date.required' => 'Tanggal harus diisi',
            'price.required' => 'Harga harus diisi',
            'start_time.required' => 'Waktu mulai harus diisi',
            'end_time.required' => 'Waktu selesai harus diisi',
        ]);

        $createData = Schedule::create([
            'trainer_id' => Auth::id(),
            'class_id' => $request->class_id,
            'date' => $request->date,
            'price' => $request->price,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        if ($createData) {
            return redirect()->route('trainer.schedules.index')->with('success', 'Berhasil tambah data jadwal!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silakan coba lagi');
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
    public function edit(Schedule $schedule, $id)
    {
        $schedule = Schedule::findOrFail($id);
        return view('trainer.schedule.edit', compact('schedule'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Schedule $schedule, $id)
    {
        $schedule = Schedule::findOrFail($id);

        $request->validate([
            'date' => 'required|date',
            'price' => 'required',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
        ], [
            'date.required' => 'Tanggal harus diisi',
            'price.required' => 'Harga harus diisi',
            'start_time.required' => 'Waktu mulai harus diisi',
            'end_time.required' => 'Waktu selesai harus diisi',
        ]);

        $updateData = Schedule::where('id', $id)->update([
            'date' => $request->date,
            'price' => $request->price,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        if ($updateData) {
            return redirect()->route('trainer.schedules.index')->with('success', 'Berhasil update data jadwal!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silakan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $schedule = Schedule::findOrFail($id);
        $schedule->delete();
        return redirect()->route('trainer.schedules.index')->with('success', 'Berhasil Menghapus Data Jadwal');
    }

    public function trash()
    {
        $scheduleTrash = Schedule::with('class.trainer')
            ->whereHas('class', function ($query) {
                $query->where('trainer_id', Auth::id());
            })->onlyTrashed()->get();
        return view('trainer.schedule.trash', compact('scheduleTrash'));
    }

    public function restore($id)
    {
        $schedule = Schedule::onlyTrashed()->find($id);
        $schedule->restore();
        return redirect()->route('trainer.schedules.index')->with('success', 'Berhasil mengembalikan data');
    }

    public function deletePermanent($id)
    {
        $deletePermanent = Schedule::onlyTrashed()->find($id);
        $deletePermanent->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus seutuhnya');
    }

    public function exportExcel()
    {
        $fileName = 'data-jadwal.xlsx';
        return Excel::download(new ScheduleExport, $fileName);
    }
}
