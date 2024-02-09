<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateContactRequest;
use App\Http\Requests\UpdateContactRequest;
use App\Models\Contact;
use App\Models\Email;
use App\Models\Phone;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class ContactsController extends Controller
{
    private $email_count = 0;
    private $phone_count = 0;
    public function index()
    {
        $contacts = Contact::latest('updated_at')->paginate(10);
        return view('index', compact('contacts'));
    }
    public function create()
    {
        return view('contacts.add');
    }
    public function store(CreateContactRequest $request)
    {
        dd($request);
        $date = date('Y-m-d', strtotime($request->birthdate));
        $contact = Contact::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'birthdate' => $date,
            'address' => $request->address ]);

        foreach ($request->emails as $address){
            Email::create([
                'contact_id' => $contact->id,
                'email_address' => $address,
            ]);
        }

        foreach ($request->phones as $number){
            Phone::create([
                'contact_id' => $contact->id,
                'number' => $number,
            ]);
        }

        $email = $contact->emails()->where('email_address', $request->primary_email)->first();
        $email->made_primary_at = now();
        $email->save();

        $phone = $contact->phones()->where('number', $request->primary_phone)->first();
        $phone->made_primary_at = now();
        $phone->save();

        return redirect(route('contacts.index'));
    }
    public function edit($id)
    {
        $contact = Contact::findOrFail($id);
        return view('contacts.edit', compact('contact'));
    }
    public function update(UpdateContactRequest $request, $id)
    {
        $emails = Contact::findOrFail($id)->emails()->where('contact_id', $id)->get();
        $phones = Contact::findOrFail($id)->phones()->where('contact_id', $id)->get();
        $emails_collection = collect($request->emails);
        $phones_collection = collect($request->phones);
        $this->syncMails($emails, $emails_collection, $request->primary_email, $id);
        $this->syncPhoneNumbers($phones, $phones_collection, $request->primary_phone, $id);

        // dd($request->phones);
        $date = date('Y-m-d', strtotime($request->birthdate));
        Contact::findOrFail($id)->update(['first_name' => $request->first_name, 'last_name' => $request->last_name, 'birthdate' => $date, 'address' => $request->address ]);
        return redirect(route('contacts.index'));
    }

    public function delete($id)
    {
        Contact::findOrFail($id)->delete();
        return redirect()->route('contacts.index');
    }

    private function syncMails($original_emails, $new_emails, $primary_email, $id)
    {
        $original_count = $original_emails->count();
        $new_count = $new_emails->count();
        if($original_count === $new_count)
        {
            $original_emails->each(function(Email $email, int $key) use($new_emails){
                $email->email_address = $new_emails[$key];
                $email->made_primary_at = null;
                $email->save();
            });
        }
        else if($original_count > $new_count)
        {
            $this->email_count = 0;
            $original_emails->each(function(Email $email, int $key) use($new_emails, $new_count){
                if($this->email_count != $new_count){
                    $email->email_address = $new_emails[$key];
                    $email->made_primary_at = null;
                    $email->save();
                    $this->email_count += 1;
                }else{
                    Email::findOrFail($email->id)->delete();
                }
            });
        }
        else if($original_count < $new_count)
        {
            $this->email_count = 0;
            $new_emails->each(function(string $email, int $key) use($id, $original_emails, $original_count){
                if($this->email_count != $original_count){
                    $original_emails[$key]->email_address = $email;
                    $original_emails[$key]->made_primary_at = null;
                    $original_emails[$key]->save();
                    $this->email_count += 1;
                }else{
                    Email::create([
                        'contact_id' => $id,
                        'email_address' => $email,
                    ]);
                }
            });
        }
        $email = Email::where('email_address', $primary_email)->where('contact_id', $id)->first();

        $email->made_primary_at = now();

        $email->save();
    }

    private function syncPhoneNumbers($original_numbers, $new_numbers, $primary_number, $id)
    {
        $original_count = $original_numbers->count();
        $new_count = $new_numbers->count();
        if($original_count === $new_count)
        {
            $original_numbers->each(function(Phone $phone, int $key) use($new_numbers){
                $phone->number = $new_numbers[$key];
                $phone->made_primary_at = null;
                $phone->save();
            });
        }
        else if($original_count > $new_count)
        {
            $this->phone_count = 0;
            $original_numbers->each(function(Phone $phone, int $key) use($new_numbers, $new_count){
                if($this->phone_count != $new_count){
                    $phone->number = $new_numbers[$key];
                    $phone->made_primary_at = null;
                    $phone->save();
                    $this->phone_count += 1;
                }else{
                    Phone::findOrFail($phone->id)->delete();
                }
            });
        }
        else if($original_count < $new_count)
        {
            $this->phone_count = 0;
            $new_numbers->each(function(string $phone, int $key) use($id, $original_numbers, $original_count){
                if($this->phone_count != $original_count){
                    $original_numbers[$key]->number = $phone;
                    $original_numbers[$key]->made_primary_at = null;
                    $original_numbers[$key]->save();
                    $this->phone_count += 1;
                }else{
                    phone::create([
                        'contact_id' => $id,
                        'number' => $phone,
                    ]);
                }
            });
        }
        $phone = phone::where('number', $primary_number)->where('contact_id', $id)->first();

        $phone->made_primary_at = now();

        $phone->save();
    }
}
