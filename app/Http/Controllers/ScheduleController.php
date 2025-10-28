<?php

namespace App\Http\Controllers;

use App\Exports\ScheduleExport;
use App\Models\ClassModel;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $schedules = Schedule::where('trainer_id', Auth::user()->id)->get();
        return view('trainer.schedule.index', compact('schedules'));
    }

    public function homeSchedules()
    {
        $schedules = Schedule::with(['class.trainer'])->get();
        return view('schedules', compact('schedules'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classes = ClassModel::all();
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
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
        ], [
            'class_id.required' => 'Nama Kelas harus dipilih',
            'date.required' => 'Tanggal harus diisi',
            'start_time.required' => 'Waktu mulai harus diisi',
            'end_time.required' => 'Waktu selesai harus diisi',
        ]);

        $createData = Schedule::create([
            'trainer_id' => Auth::id(),
            'class_id' => $request->class_id,
            'date' => $request->date,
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
        $schedule = Schedule::find($id);
        return view('trainer.schedule.edit', compact('schedule'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Schedule $schedule, $id)
    {
        $request->validate([
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
        ], [
            'date.required' => 'Tanggal harus diisi',
            'start_time.required' => 'Waktu mulai harus diisi',
            'end_time.required' => 'Waktu selesai harus diisi',
        ]);

        $updateData = Schedule::where('id', $id)->update([
            'date' => $request->date,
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
        Schedule::where('id', $id)->delete();
        return redirect()->route('trainer.schedules.index')->with('success', 'Berhasil Menghapus Data Jadwal');
    }

    public function trash()
    {
        $scheduleTrash = Schedule::onlyTrashed()->get();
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
