<?php

namespace App\Exports;

use App\Models\ClassModel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ClassExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return ClassModel::all();
    }

    public function headings(): array
    {
        return ['No', 'Name', 'Trainer', 'Description', 'Capacity'];
    }

    public function map($class): array
    {
        return [
            ++$this->key,
            $class->class_name,
            $class['trainer']['name'],
            $class->description,
            $class->capacity,
        ];
    }
}
