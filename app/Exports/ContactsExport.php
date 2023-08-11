<?php

namespace App\Exports;

use App\Models\Contact;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ContactsExport implements FromCollection, WithMapping, WithHeadings, ShouldAutoSize, WithStyles
{
    use Exportable;

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('E')->getFill()->applyFromArray(['fillType' => 'solid','rotation' => 0, 'color' => ['rgb' => '50C878'],]);

        $sheet->getStyle('G')->getFill()->applyFromArray(['fillType' => 'solid','rotation' => 0, 'color' => ['rgb' => '50C878'],]);
    }
    public function collection()
    {
        return Contact::with('emails')->get();
    }
    public function map($contact) : array {
        return [
            $contact->id,
            $contact->first_name,
            $contact->last_name,
            implode(', ', $contact->emails->where('made_primary_at', null)->pluck('email_address')->toArray()),
            implode(', ', $contact->emails->where('made_primary_at','!=', null)->pluck('email_address')->toArray()),
            implode(', ', $contact->phones->where('made_primary_at', null)->pluck('number')->toArray()),
            implode(', ', $contact->phones->where('made_primary_at','!=', null)->pluck('number')->toArray()),
            $contact->address,
            $contact->birthdate,
            Carbon::parse($contact->updated_at)->toFormattedDateString(),
            Carbon::parse($contact->created_at)->toFormattedDateString()
        ] ;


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
            'updated_at',
            'created_at'
        ];
    }

}
