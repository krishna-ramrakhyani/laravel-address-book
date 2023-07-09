@extends('layouts.app')
@section('add-btn')
<!-- Add a New Contact Link-->
<div class="row mt50">
    <div class="col s12 right-align">
        <a class="btn waves-effect waves-light blue lighten-2" href="{{ route('contacts.add') }}"><i
                class="material-icons left">add</i> Add
            New</a>
    </div>
</div>
<!-- /Add a New Contact Link-->
@endsection
@section('page-content')

<!-- Table of Contacts -->
<div class="row">
    <div class="col s12">
        <table class="highlight centered">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email ID</th>
                    <th>Date Of Birth</th>
                    <th>Phone Number</th>
                    <th>Address</th>
                    <th></th>
                    <th></th>
                </tr>
            </thead>

            <tbody>
                @foreach ($contacts as $contact)
                <tr>
                    <td>{{ $contact->first_name}} {{ $contact->last_name }}</td>
                    <td>{{ $contact->email }}</td>
                    <td>{{ $contact->birthdate }}</td>
                    <td>{{ $contact->telephone }}</td>
                    <td>{{ $contact->address }}</td>
                    <td><a class="btn btn-floating green lighten-2" href="{{route('contacts.edit', $contact->id)}}"><i class="material-icons">edit</i></a></td>
                    <td><form action="{{route('contacts.delete', $contact->id)}}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-floating red lighten-2 modal-trigger">
                            <i class="material-icons">delete_forever</i>
                        </button>
                    </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<!-- /Table of Contacts -->
<!-- Pagination -->
{{$contacts->links()}}
<!-- /Pagination -->

@endsection
