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
    public $count = 0;
    public function index()
    {
        $contacts = Contact::latest('updated_at')->paginate(10);
        return view('index', compact('contacts'));
    }
    public function create()
    {
        return view('contacts.add');
    }
    public function modal($id)
    {
        $contact = Contact::findOrFail($id);
        return view('contacts.show', compact('contact'));
    }
    public function store(CreateContactRequest $request)
    {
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
        $collection = collect($request->emails);
        dd($this->syncMails($emails, $collection, $request->primary_email, $id));
        $emails->each(function(Email $email) use($request, $collection){

            if($collection->contains($email->email_address)){
                dd('same hai toh no update');
            }else if(!$collection->contains($email->email_address)){
                dd('new entry karna hai raja, '. $email->email_address);
            }
        });
        dd($request->emails);
        $date = date('Y-m-d', strtotime($request->birthdate));
        Contact::findOrFail($id)->update(['first_name' => $request->first_name, 'last_name' => $request->last_name, 'birthdate' => $date, 'telephone' => $request->telephone, 'address' => $request->address ]);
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
            $this->count = 0;
            $original_emails->each(function(Email $email, int $key) use($new_emails, $new_count){
                if($this->count != $new_count){
                    $email->email_address = $new_emails[$key];
                    $email->made_primary_at = null;
                    $email->save();
                    $this->count += 1;
                }else{
                    Email::findOrFail($email->id)->delete();
                }
            });
        }
        else if($original_count < $new_count)
        {
            $this->count = 0;
            $new_emails->each(function(string $email, int $key) use($id, $original_emails, $original_count){
                if($this->count != $original_count){
                    $original_emails[$key]->email_address = $email;
                    $original_emails[$key]->made_primary_at = null;
                    $original_emails[$key]->save();
                    $this->count += 1;
                }else{
                    Email::create([
                        'contact_id' => $id,
                        'email_address' => $email,
                    ]);
                }
            });
        }
        $email = Email::where('email_address', $primary_email)->first();

        $email->made_primary_at = now();

        $email->save();
    }
}
