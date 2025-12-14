<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class TrainerExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return User::all();
    }

    public function headings(): array
    {
        return ['No', 'Name', 'Email', 'Role', 'Join Date'];
    }

    public function map($trainer): array
    {
        return [
            ++$this->key,
            $trainer->name,
            $trainer->email,
            $trainer->role,
            Carbon::parse($trainer->created_at)->format("d F Y")
        ];
    }
}
