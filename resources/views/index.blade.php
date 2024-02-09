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
<div class="row mt50">
    <div class="col s2 left-align">
        <a class="btn waves-effect waves-light blue lighten-2" href="{{ route('contacts.export') }}"><i
                class="material-icons left">file_download</i> Export Contacts</a>
    </div>
    <div class="col s2 left-align">
        <a class="btn waves-effect waves-light blue lighten-2 modal-trigger" href="#modal1"><i
                class="material-icons left">file_upload</i> Import Contacts</a>
    </div>
</div>
<!-- Table of Contacts -->
@if (count($errors) > 0)
<div class="row">
    <div class="materialert error">
        <div class="material-icons">error_outline</div>
        <li>{{ $errors->first() }}</li>
        {{-- @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach --}}
        <button type="button" class="close-alert">×</button>
    </div>
</div>
@endif
<div class="row">
    <div class="col s12">
        <table class="highlight centered">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Date Of Birth</th>
                    <th>Address</th>
                    <th>Primary Phone-No</th>
                    <th>Primary Email</th>
                    <th></th>
                    <th></th>
                </tr>
            </thead>

            <tbody>
                @foreach ($contacts as $contact)
                <tr>
                    <td>{{ $contact->first_name}} {{ $contact->last_name }}</td>
                    <td>{{ $contact->birthdate }}</td>
                    <td>{{ $contact->address }}</td>
                    <td>{{ $contact->getPrimaryPhone() }}</td>
                    <td>{{ $contact->getPrimaryEmail() }}</td>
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

<!-- Modal Structure -->
<!-- Modal Structure -->
<div id="modal1" class="modal modal-fixed-footer">
    <div class="modal-content">
      <h4>Import Contacts</h4>
      <p>Step 1:  Download skeleton</p>
      <p>
        <div>
            <a class="btn waves-effect waves-light blue lighten-2" href="{{ route('contacts.skeleton') }}"><i
                    class="material-icons left">file_download</i> Download Skeleton</a>
        </div>
      </p>
      <p class="mt-40">Step 2:  Import your data</p>
      <p>
        <div>
            <form action="{{route('contacts.import')}}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="file-field input-field">
                    <div class="btn">
                      <span>File</span>
                      <input type="file" name="excel" id="excel">
                    </div>
                    <div class="file-path-wrapper">
                      <input class="file-path validate" type="text">
                    </div>
                  </div>
                <button type="submit" class="btn waves-effect waves-light blue lighten-2" name="submit">
                    <i class="material-icons left">file_download</i> Import File
                </button>
            </form>
        </div>
      </p>
    </div>
    <div class="modal-footer">
        <a href="#!" class="modal-close btn blue-grey lighten-2 waves-effect">Cancel</a>
    </div>
  </div>
@endsection
