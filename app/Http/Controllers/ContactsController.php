<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactsController extends Controller
{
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
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|min:4',
            'last_name' => 'required',
            'address' => 'required',
            'telephone' => 'required|max:10|min:10',
            'birthdate' => 'required',
            'email' => 'email'
        ]);
        $date = date('Y-m-d', strtotime($request->birthdate));
        Contact::create(['first_name' => $request->first_name, 'last_name' => $request->last_name, 'email' => $request->email, 'birthdate' => $date, 'telephone' => $request->telephone, 'address' => $request->address ]);
        return redirect(route('contacts.index'));
    }
    public function edit($id)
    {
        $contact = Contact::findOrFail($id);
        return view('contacts.edit', compact('contact'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'first_name' => 'required|min:4',
            'last_name' => 'required',
            'address' => 'required',
            'telephone' => 'required|max:10|min:10',
            'birthdate' => 'required',
            'email' => 'email'
        ]);
        $date = date('Y-m-d', strtotime($request->birthdate));
        Contact::findOrFail($id)->update(['first_name' => $request->first_name, 'last_name' => $request->last_name, 'email' => $request->email, 'birthdate' => $date, 'telephone' => $request->telephone, 'address' => $request->address ]);
        return redirect(route('contacts.index'));
    }

    public function delete($id)
    {
        Contact::findOrFail($id)->delete();
        return redirect()->route('contacts.index');
    }
}
