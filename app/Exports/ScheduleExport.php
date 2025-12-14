<?php

namespace App\Exports;

use App\Models\Schedule;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class ScheduleExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;

    /**
     * Ambil jadwal milik trainer yang login
     */
    public function collection()
    {
        return Schedule::with([
                'class.trainer',
                'bookings.user'
            ])
            ->whereHas('class', function ($query) {
                $query->where('trainer_id', Auth::id());
            })
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Class Name',
            'Date',
            'Time',
            'Members'
        ];
    }

    public function map($schedule): array
    {
        // format member: nama1, nama2, ...
        $members = $schedule->bookings->isEmpty()
            ? 'Belum ada member'
            : $schedule->bookings
                ->pluck('user.name')
                ->implode(', ');

        return [
            ++$this->key,
            $schedule->class->class_name,
            Carbon::parse($schedule->date)->format('d F Y'),
            $schedule->start_time . ' - ' . $schedule->end_time,
            $members
        ];
    }
}
