<?php

namespace App\Exports;

use App\Interfaces\ExcelConstantHelper;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ValidationFailureExport implements FromCollection, ShouldAutoSize, WithStyles, ExcelConstantHelper, WithHeadings, WithEvents
{
    use Exportable;

    private $failures;
    public function __construct($failures)
    {
        $this->failures = $failures;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return collect();
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event){
                $event->sheet->getDelegate()->getColumnDimension('B');
            },
        ];
    }

    public function styles(Worksheet $sheet)
    {
        foreach ($this->failures as $key => $failure) {
            $row = $failure->row();
            $attribute = $failure->attribute();
            $errors = $failure->errors();
            $values = $failure->values();
            $this->setValues($values, $row, $sheet);
            if($attribute === 'first_name'){
                // $sheet->mergeCells('B'.$row.':B'.$row+1);;
                $sheet->getComment('B'.$row)->getText()->createTextRun(implode($errors));
                $sheet->getStyle('B'.$row)
                                ->getFont()
                                ->getColor()
                                ->setARGB('FF2400');
                // $sheet->getCell('B'.$row)->setValue($values[$attribute]);
                $sheet->getStyle('B'.$row)->getAlignment()->setWrapText(true);
            }else if($attribute === 'last_name'){
                // $sheet->mergeCells('C'.$row.':C'.$row+1);;
                $sheet->getComment('C'.$row)->getText()->createTextRun(implode($errors));
                $sheet->getStyle('C'.$row)
                                ->getFont()
                                ->getColor()
                                ->setARGB('FF2400');
                // $sheet->getCell('C'.$row)->setValue($values[$attribute]);
                $sheet->getStyle('C'.$row)->getAlignment()->setWrapText(true);
            }else if($attribute === 'secondary_emails'){
                // $sheet->mergeCells('D'.$row.':D'.$row+1);;
                $sheet->getComment('D'.$row)->getText()->createTextRun(implode($errors));
                $sheet->getStyle('D'.$row)
                                ->getFont()
                                ->getColor()
                                ->setARGB('FF2400');
                // $sheet->getCell('D'.$row)->setValue($values[$attribute]);
                $sheet->getStyle('D'.$row)->getAlignment()->setWrapText(true);
            }else if($attribute === 'primary_email'){
                // $sheet->mergeCells('E'.$row.':E'.$row+1);;
                $sheet->getComment('E'.$row)->getText()->createTextRun(implode($errors));
                $sheet->getStyle('E'.$row)
                                ->getFont()
                                ->getColor()
                                ->setARGB('FF2400');
                // $sheet->getCell('E'.$row)->setValue($values[$attribute]);
                $sheet->getStyle('E'.$row)->getAlignment()->setWrapText(true);
            }else if($attribute === 'secondary_telephones'){
                // $sheet->mergeCells('F'.$row.':F'.$row+1);;
                $sheet->getComment('F'.$row)->getText()->createTextRun(implode($errors));
                $sheet->getStyle('F'.$row)
                                ->getFont()
                                ->getColor()
                                ->setARGB('FF2400');
                // $sheet->getCell('F'.$row)->setValue($values[$attribute]);
                $sheet->getStyle('F'.$row)->getAlignment()->setWrapText(true);
            }else if($attribute === 'primary_telephone'){
                // $sheet->mergeCells('G'.$row.':G'.$row+1);;
                $sheet->getComment('G'.$row)->getText()->createTextRun(implode($errors));
                $sheet->getStyle('G'.$row)
                                ->getFont()
                                ->getColor()
                                ->setARGB('FF2400');
                // $sheet->getCell('G'.$row)->setValue($values[$attribute]);
                $sheet->getStyle('G'.$row)->getAlignment()->setWrapText(true);
            }else if($attribute === 'address'){
                // $sheet->mergeCells('H'.$row.':H'.$row+1);;
                $sheet->getComment('H'.$row)->getText()->createTextRun(implode($errors));
                $sheet->getStyle('H'.$row)
                                ->getFont()
                                ->getColor()
                                ->setARGB('FF2400');
                // $sheet->getCell('H'.$row)->setValue($values[$attribute]);
                $sheet->getStyle('H'.$row)->getAlignment()->setWrapText(true);
            }else if($attribute === 'birthdate'){
                // $sheet->mergeCells('I'.$row.':I'.$row+1);;
                $sheet->getComment('I'.$row)->getText()->createTextRun(implode($errors));
                $sheet->getStyle('I'.$row)
                                ->getFont()
                                ->getColor()
                                ->setARGB('FF2400');
                // $sheet->getCell('I'.$row)->setValue($values[$attribute]);
                $sheet->getStyle('I'.$row)->getAlignment()->setWrapText(true);
            }

        }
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
            'birthdate'
        ];
    }

    private function setValues($values, $row_no, Worksheet $sheet){
        foreach ($values as $key => $value) {
            if($key == 'first_name'){
                if($value == null){
                    $sheet->getCell('B'.$row_no)->setValue('');
                }else{
                    $sheet->getCell('B'.$row_no)->setValue($value);
                }
            }else if($key == 'last_name'){
                if($value == null){
                    $sheet->getCell('C'.$row_no)->setValue('');
                }else{
                    $sheet->getCell('C'.$row_no)->setValue($value);
                }
            }else if($key == 'secondary_emails'){
                if($value == null){
                    $sheet->getCell('D'.$row_no)->setValue('');
                }else{
                    $sheet->getCell('D'.$row_no)->setValue($value);
                }
            }else if($key == 'primary_email'){
                if($value == null){
                    $sheet->getCell('E'.$row_no)->setValue('');
                }else{
                    $sheet->getCell('E'.$row_no)->setValue($value);
                }
            }else if($key == 'secondary_telephones'){
                if($value == null){
                    $sheet->getCell('F'.$row_no)->setValue('');
                }else{
                    $sheet->getCell('F'.$row_no)->setValue($value);
                }
            }else if($key == 'primary_telephone'){
                if($value == null){
                    $sheet->getCell('G'.$row_no)->setValue('');
                }else{
                    $sheet->getCell('G'.$row_no)->setValue($value);
                }
            }else if($key == 'address'){
                if($value == null){
                    $sheet->getCell('H'.$row_no)->setValue('');
                }else{
                    $sheet->getCell('H'.$row_no)->setValue($value);
                }
            }else if($key == 'birthdate'){
                if($value == null){
                    $sheet->getCell('I'.$row_no)->setValue('');
                }else{
                    $carbon_date = Carbon::instance(Date::excelToDateTimeObject(((int)$value)));
                    $date = substr($carbon_date, 0, 10);
                    $sheet->getCell('I'.$row_no)->setValue($date);
                }
            }
        }
        // $sheet->getCell('B'.$row_no)->setValue($values[$attribute]);
    }
}
