@extends('layouts.app')

@section('page-content')
    @csrf
    @method('DELETE')
    <div>
        <div class="modal-content">
            <h4>Delete Contact?</h4>
            <p>Are you sure you want to delete the record?</p>
        </div>
        <div class="modal-footer">
            <a href="#!" class="modal-close btn blue-grey lighten-2 waves-effect">Cancel</a>
            <a href="#!" class="modalDeleteBtn modal-close btn waves-effect red lighten-2">Agree</a>
        </div>
    </div>
@endsection
