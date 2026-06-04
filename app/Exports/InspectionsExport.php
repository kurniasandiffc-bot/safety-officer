<?php

namespace App\Exports;

use App\Models\Inspection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class InspectionsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Inspection::select(
            'nomor',
            'tanggal',
            'lokasi',
            'kategori',
            'temuan',
            'pic',
            'due_date',
            'status'
        )->get();
    }

    public function headings(): array
    {
        return [
            'Nomor',
            'Tanggal',
            'Lokasi',
            'Kategori',
            'Temuan',
            'PIC',
            'Due Date',
            'Status'
        ];
    }
}