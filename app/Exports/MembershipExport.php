<?php

namespace App\Exports;

use App\Models\Membership;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MembershipExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Membership::all();
    }

    public function headings(): array
    {
        return ['No', 'Package', 'Price', 'Duration', 'User'];
    }

    public function map($membership): array
    {
        return [
            ++$this->key,
            $membership->package_name,
            "Rp " . number_format($membership->price, 0, ',', '.'),
            $membership->duration . " Bulan",
            $membership->users && $membership->users->count() > 0
                ? implode(', ', $membership->users->pluck('name')->toArray())
                : '-'
        ];
    }
}
