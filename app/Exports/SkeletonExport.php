<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SkeletonExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles
{
    use Exportable;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return collect();
    }

    public function headings(): array
    {
        return [
            'id',
            'first_name',
            'last_name',
            'secondary_emails',
            'primary_email',
            'secondary_telephones',
            'primary_telephone',
            'address',
            'birthdate',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getCell('A12')->setValue('NOTE: Enter secondary emails and telephones comma separated');
    }
}
