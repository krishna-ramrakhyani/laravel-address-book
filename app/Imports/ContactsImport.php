<?php

namespace App\Imports;

use App\Models\Contact;
use App\Models\Email;
use App\Models\Phone;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToModel;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class ContactsImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use Importable, SkipsFailures;
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // dd($row);
        $date = date('Y-m-d', strtotime(trim($row['birthdate'])));
        $carbon_date = Carbon::instance(Date::excelToDateTimeObject(((int)$row['birthdate'])));
        $date = substr($carbon_date, 0, 10);
        $contact = Contact::create([
            'first_name' => $row['first_name'],
            'last_name' => $row['last_name'],
            'address' => $row['address'],
            'birthdate' => $date
        ]);
        $emails_array = explode(', ', $row['secondary_emails']);
        foreach ($emails_array as $address){
            Email::create([
                'contact_id' => $contact->id,
                'email_address' => $address,
            ]);
        }
        $telephones_array = explode(', ', $row['secondary_telephones']);
        foreach ($telephones_array as $number){
            Phone::create([
                'contact_id' => $contact->id,
                'number' => $number,
            ]);
        }
        $email = Email::create([
            'contact_id' => $contact->id,
            'email_address' => $row['primary_email'],
        ]);
        $email->made_primary_at = now();
        $email->save();

        $phone = Phone::create([
            'contact_id' => $contact->id,
            'number' => $row['primary_telephone'],
        ]);
        $phone->made_primary_at = now();
        $phone->save();
    }
    public function rules(): array
    {
        return [
            'first_name' => function($attribute, $value, $onFailure) {
                $validator = Validator::make(['first_name'=>$value], [
                    'first_name' => 'required|string|min:3',
                ]);
                if($validator->fails()){
                    if(empty($value)){
                        $onFailure('The '.$attribute.' field is Required');
                    }else{
                        $onFailure($validator->errors()->first());
                    }

                }
                else if(str_contains($value, 'The first_name field') || str_contains($value, 'There is an error')){
                    $onFailure($validator->errors()->first());
                }
            },
            'last_name' => function($attribute, $value, $onFailure) {
                $validator = Validator::make(['last_name'=>$value], [
                    'last_name' => 'required|string|min:3',
                ]);
                if($validator->fails()){
                    if(empty($value)){
                        $onFailure('The '.$attribute.' field is Required');
                    }else{
                        $onFailure($validator->errors()->first());
                    }

                }
                else if(str_contains($value, 'The last_name field') || str_contains($value, 'There is an error')){
                    $onFailure($validator->errors()->first());
                }
            },
            'address' => function($attribute, $value, $onFailure) {
                $validator = Validator::make(['address'=>$value], [
                    'address' => 'required',
                ]);
                if($validator->fails()){
                    if(empty($value)){
                        $onFailure('The '.$attribute.' field is Required');
                    }else{
                        $onFailure($validator->errors()->first());
                    }

                }
                else if(str_contains($value, 'The address field') || str_contains($value, 'There is an error')){
                    $onFailure($validator->errors()->first());
                }
            },
            'birthdate' => function($attribute, $value, $onFailure) {
                $validator = Validator::make(['birthdate'=>$value], [
                    'birthdate' => 'required',
                ]);
                if($validator->fails()){
                    if(empty($value)){
                        $onFailure('The '.$attribute.' field is Required');
                    }else{
                        $onFailure($validator->errors()->first());
                    }

                }
                else if(str_contains($value, 'The birthdate field') || str_contains($value, 'There is an error')){
                    $onFailure($validator->errors()->first());
                }
            },
            'primary_telephone' => function($attribute, $value, $onFailure) {
                $validator = Validator::make(['primary_telephone'=>$value], [
                    'primary_telephone' => 'required|min:10|max:10',
                ]);
                if($validator->fails()){
                    if(empty($value)){
                        $onFailure('The '.$attribute.' field is Required');
                    }else{
                        $onFailure($validator->errors()->first());
                    }

                }
                else if(str_contains($value, 'The primary_telephone field') || str_contains($value, 'There is an error')){
                    $onFailure($validator->errors()->first());
                }
            },
            'primary_email' => function($attribute, $value, $onFailure) {
                $validator = Validator::make(['primary_email'=>$value], [
                    'primary_email' => ['required', 'email', Rule::unique('emails', 'email_address')],
                ]);
                if($validator->fails()){
                    if(empty($value)){
                        $onFailure('The '.$attribute.' field is Required');
                    }else{
                        $onFailure($validator->errors()->first());
                    }

                }
                else if(str_contains($value, 'The primary_email field') || str_contains($value, 'There is an error')){
                    $onFailure($validator->errors()->first());
                }
            },
            'secondary_emails' => function($attribute, $value, $onFailure) {
                $emails_array = ['emails' => explode(', ', $value)];
                $validator = Validator::make($emails_array, [
                    'emails.*' => ['required', 'email', Rule::unique('emails', 'email_address')],
                ]);

                if($validator->fails()){
                    if(empty($emails_array)){
                        $onFailure('The '.$attribute.' is Required');
                    }else{
                        $onFailure($validator->errors()->first());
                    }

                }
            },
            'secondary_telephones' => function($attribute, $value, $onFailure) {
                $telephones_array = ['telephones' => explode(', ', $value)];
                $validator = Validator::make($telephones_array, [
                    'telephones.*' => 'required|min:10|max:10',
                ]);

                if($validator->fails()){
                    $onFailure($validator->errors()->first());
                }
            }
        ];
    }
}
