<?php

namespace App\Exports;

use App\Models\Schedule;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class ScheduleExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Schedule::all();
    }

    public function headings(): array
    {
        return ['No', 'Class Name', 'Date', 'Start Time & End Time'];
    }

    public function map($schedule): array
    {
        return [
            ++$this->key,
            $schedule['class']['class_name'],
            Carbon::parse($schedule->date)->format("d-m-Y"),
            $schedule->start_time . ' - ' . $schedule->end_time
        ];
    }
}
