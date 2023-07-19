@extends('layouts.app')
@section('styles')
<style>
    @media (min-width: 900px) {
        .large_screen_padding {
            padding: 0 3rem;
        }
    }

    .scrollable{
        border: 1px solid #DDD;
        border-radius: 7px;
        overflow-y: scroll;
        max-height: 200px;
    }
    .scrollable::-webkit-scrollbar {
        width: 8px;               /* width of the entire scrollbar */
    }
    .scrollable::-webkit-scrollbar-track {
        background: #EEE;        /* color of the tracking area */
        border-radius: 10px;
        width: 1px;
    }
    .scrollable::-webkit-scrollbar-thumb {
        background-color: #CCC;    /* color of the scroll thumb */
        border-radius: 10px;       /* roundness of the scroll thumb */
    }
    .px-4{
        padding-left: 4px;
        padding-right: 4px;
    }
    .email-flex{
        display: flex;
        justify-content: end;
        align-items: center;
        /* d-flex justify-content-end align-items-center */
    }
    .email-flex-between{
        display: flex;
        justify-content: space-between;

    }
    .mr-2{
        margin-right: 2px;
        margin-bottom: 2px;
    }
    .trash-button{
        /* btn-sm px-2 py-1 btn-danger mb-2 */
        height: 2.3rem;
        padding-bottom: 0.25rem;
        padding-top: 0.25rem;
        padding-left: 0.5rem;
        padding-right: 0.5rem;
        background: #dc3545;
        color: #fff;
        font-size: 0.875rem;
        border-radius: 0.25rem;
        cursor: pointer;
    }
    .btn-primary{
        background: #0d6efd;
        color: #fff;
    }
    .add-button{
        position: relative;
        top: 88px;
        left: 5px;
    }
    .email-label{
        font-size: medium;
    }
    .text-danger{
        color: #dc3545;
    }
</style>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">

@endsection
@section('page-content')
    <div class="container">
        <div class="row mt50">
            <h2>Edit Contact</h2>
        </div>
        @if ($errors->any())
        <div class="row">
            <div class="materialert error">
                <div class="material-icons">error_outline</div>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
                <button type="button" class="close-alert">×</button>
            </div>

        </div>
        @endif
        <div class="row">
            <form class="col s12 formValidate" action="{{ route('contacts.update', $contact->id) }}" id="add-contact-form" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row mb10">
                    <div class="input-field col s6">
                        <input id="first_name" name="first_name" type="text" class="validate" data-error=".first_name_error" value="{{$contact->first_name}}">
                        <label for="first_name">First Name</label>
                        <div class="first_name_error "></div>
                    </div>
                    <div class="input-field col s6">
                        <input id="last_name" name="last_name" type="text" class="validate" data-error=".last_name_error" value="{{$contact->last_name}}">
                        <label for="last_name">Last Name</label>
                        <div class="last_name_error "></div>
                    </div>
                </div>
                <div class="row mb10">
                    <div class="input-field col s6">
                        <div>
                            <label class="email-label">Email</label>
                            <a type="button" onclick="addMoreFields(this)" data-name="emails" class="btn waves-effect waves-light right add-button"><i class="material-icons">add</i></a>
                        </div>

                        <div id="emails-container" class="scrollable px-4">

                            @if (old('emails'))
                                @foreach ( old('emails') as $i => $field)
                                    {{-- @if (dd(old('emails').length)) --}}
                                    <div class="form-group">
                                        <div class="email-flex-between">
                                            <a type="button" onclick="removeField(this)" data-name="emails" class="trash-button"><i class="material-icons">delete</i></a>
                                            <div class="email-flex">
                                                <p>
                                                    <label>
                                                        <input
                                                            type="radio"
                                                            data-id="{{$i}}" name="emails_primary[]" class="mr-2 mb-2"
                                                            @if(old('primary_email') && old('emails.'.$i) && old('primary_email') === old('emails.'.$i))
                                                                    checked
                                                            @else

                                                            @endif>
                                                        <span for="${emails_primary[]">Primary</span>
                                                    </label>
                                                </p>
                                            </div>
                                        </div>
                                        <input type="text" name="emails[]" data-id="{{$i}}" class="validate" value="{{old('emails.'.$i)}}">
                                    </div>
                                    {{-- @endif --}}

                                @endforeach
                            @elseif($contact->emails)
                                @foreach ( $contact->emails as $i => $field)
                                    <div class="form-group">
                                        <div class="email-flex-between">
                                            <a type="button" onclick="removeField(this)" data-name="emails" class="trash-button"><i class="material-icons">delete</i></a>
                                            <div class="email-flex">
                                                <p>
                                                    <label>
                                                        <input
                                                            type="radio"
                                                            data-id="{{$i}}" name="emails_primary[]" class="mr-2 mb-2"
                                                            @if ($field->made_primary_at)
                                                            checked
                                                            @else

                                                            @endif>
                                                        <span for="${emails_primary[]">Primary</span>
                                                    </label>
                                                </p>
                                            </div>
                                        </div>
                                        <input type="text" name="emails[]" data-id="{{$i}}" class="validate" value="{{$field->email_address}}">
                                    </div>
                                @endforeach
                            @else
                            <div class="input-field">
                                <div class="email-flex">
                                    <p>
                                        <label>
                                            <input
                                                type="radio"
                                                data-id="0"
                                                name="emails_primary[]"
                                                class="mr-2 mb-2"
                                                @if(old('primary_email') && old('emails.0') && old('primary_email') === old('emails.0'))
                                                checked
                                                @else

                                                @endif>
                                          <span for="emails_primary[]">Primary</span>
                                        </label>
                                    </p>

                                    {{-- <label >Primary</label> --}}
                                </div>
                                <input type="text" class="validate email-field" data-id="0" name="emails[]" id="emails" value="{{old('emails.0')}}">



                            </div>
                            @endif

                        </div>
                        @error('primary_email')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                        @error('emails')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                        @if($errors->has('emails.*'))
                            <div class="text-danger">There are errors in one or more emails</div>
                            <ul>
                                @foreach($errors->get('emails.*') as $errs)
                                    @foreach($errs as $error)
                                        <li class="text-danger">{{ $error }}</li>
                                    @endforeach
                                @endforeach
                            </ul>
                        @endif
                    </div>
                    <div class="input-field col s6">
                        <input id="birthdate" name="birthdate" type="text" class="datepicker" data-error=".birthday_error" value="{{$contact->birthdate}}">
                        <label for="birthdate">Birthdate</label>
                        <div class="birthday_error "></div>
                    </div>
                </div>
                <div class="row mb10">
                    <div class="input-field col s12">
                        <input id="telephone" name="telephone" type="tel" class="validate" data-error=".telephone_error" value="{{$contact->telephone}}">
                        <label for="telephone">Telephone</label>
                        <div class="telephone_error "></div>
                    </div>
                </div>
                <div class="row mb10">
                    <div class="input-field col s12">
                        <textarea id="address" name="address" class="materialize-textarea" data-error=".address_error" value="">{{$contact->address}}</textarea>
                        <label for="address">Addess</label>
                        <div class="address_error "></div>
                    </div>
                </div>
                <button class="btn waves-effect waves-light right" type="submit" name="action">Submit
                        <i class="material-icons right">send</i>
                    </button>
            </form>
        </div>
    </div>
    @endsection
    @section('scripts')
    <script>
        let data_counter = {'emails_primary_id':{{ $contact->emails->count() }}};
        function addMoreFields(button) {
            let name = $(button).data('name');
            let container = $("#"+name+"-container");
            console.log($(`input[name='${name}_primary[]']`));
            container.append(`
                <div class="form-group">
                    <div class="email-flex-between">
                        <a type="button" onclick="removeField(this)" data-name="emails" class="trash-button"><i class="material-icons">delete</i></a>
                        <div class="email-flex">
                            <p>
                                <label>
                                    <input type="radio" data-id="${data_counter[name+"_primary_id"]}" name="${name}_primary[]" class="mr-2 mb-2">
                                    <span for="${name}_primary[]">Primary</span>
                                </label>
                            </p>
                        </div>
                    </div>
                    <input type="text" name="${name}[]" data-id="${data_counter[name+"_primary_id"]}" class="validate" value="<?=old('emails.${data_counter[name+"_primary_id"]}') ?>">
                </div>
            `)
            data_counter[name+"_primary_id"] += 1;
        }
        function removeField(button) {
            let container = $(button).parent().parent().parent();
            $(button).parent().parent().remove();
            let childrens = container.children();
            data_counter["emails_primary_id"] = 0;

            console.log(childrens);
            for(i=0; i<childrens.length; i++){
                let field_childrens = $(childrens[i]).children();
                $(field_childrens[1]).attr('data-id', data_counter["emails_primary_id"]);
                data_counter["emails_primary_id"] += 1;
            }
            // console.log()
        }

        function getPrimaryDetail(name){
            let primary_index = $(`input[name='${name}_primary[]']:checked`).data('id');
            return  $(`input[name='${name}[]'][data-id=${primary_index}]`).val();
        }

        $('#add-contact-form').submit(function () {
            $(this).append(`<input type="hidden" name="primary_email" value="${getPrimaryDetail('emails')}" />`);
            return true;
        });
    </script>

    @endsection
