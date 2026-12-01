@extends('layouts.app1')

        {{-- @include('frontside.layouts.partials.serviceproviderSidebar') --}}

@section('content')
<div class="">

    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>Create New User</h2>
            </div>
            <div class="pull-right">
                <a class="btn btn-primary" href="/serviceprovider/pwdfiller"> Back</a>
            </div>
        </div>
    </div>

    @if (count($errors) > 0)
        <div class="alert alert-danger">
            <strong>Whoops!</strong> There were some problems with your input.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if($errors->has('error'))
        <div class="alert alert-danger">
            {{ $errors->first('error') }}
        </div>
    @endif
    {!! Form::open(['route' => 'serviceprovider.storepwduser', 'method' => 'POST']) !!}

    @if (session('message'))
    <div class="alert alert-warning">
        {{ session('message') }}
    </div>
    @endif

    <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Name:</strong>
                {!! Form::text('name', null, ['placeholder' => 'Name', 'class' => 'form-control', 'required' => 'required']) !!}
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Select the option which you want to register with:</strong>
                <div class="mt-3">
                    <select class="form-control" id="optr" name="optr">
                    <option value="">Select the option which you want to Register with</option>
                    <option value="optrcnic">CNIC/B-Form</option>
                    <option value="optrcrms">CRMS</option>
                    <option value="optrboth">Both</option>
                    </select>
                    <small style="align-content: center;">Only selected options will be enabled</small>
                </div>
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>CNIC:</strong>
                <input type="text" name="cnic" placeholder="Enter CNIC" maxlength="13"
                    data-inputmask="'mask': '9999999999999'" class="form-control" id="cnic" required>

            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>CRMS:</strong>
                <input type="text" name="crms" placeholder="Please enter your CRMS without dashes" maxlength="14" class="form-control"id="crms" name="crms" required>
            </div>
        </div>
        <script>
            document.getElementById('crms').addEventListener('blur', function() {
                var crmsInput = document.getElementById('crms');
                var crmsValue = crmsInput.value;
                var pattern = /^[a-zA-Z0-9]{10,14}$/;

                if (crmsValue && !pattern.test(crmsValue)) {
                   alert('Please enter a valid CRMS number. It should be between 10 and 14 alphanumeric characters.');
                }
            });
        </script>
        {{-- Script for province dropdown --}}
<script>
    $('#optr').on('change', function(e) {
            let val = $(this).val();
            $('#cnic').attr('disabled', (val == 'optrcrms'));
            $('#crms').attr('disabled', (val == 'optrcnic'));
        });
    </script>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Email:</strong>
                {!! Form::text('email', null, ['placeholder' => 'Email', 'class' => 'form-control']) !!}
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Phone Number:</strong>

                <input type="text" name="phoneno" placeholder="Enter Phone No." minlength="11" maxlength="12"
                   class="form-control" id="" required>
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">

            <div class="form-group">

                <strong>Province of board:</strong>

                <select class="form-control col-xs-12 col-sm-12 col-md-12" id="province" name="province" >

                    {{-- <option value="">Select Province First</option> --}}

                    @foreach (App\Models\Province::all() as $key => $value)
                        @if (auth()->user()->province == $value->id)
                            <option value="{{ $value->id }}" selected>{{ $value->name }}</option>
                        @endif
                    @endforeach

                </select>

            </div>

        </div>

        <div class="col-xs-12 col-sm-12 col-md-12">

            <div class="form-group">

                <strong>Division of board:</strong>

                <select class="form-control col-xs-12 col-sm-12 col-md-12" id="division" name="division" >
                    @foreach (DB::table('divisions')->get() as $key => $value)
                        @if (auth()->user()->division == $value->id)
                            <option value="{{ $value->id }}" selected>{{ $value->name }}</option>
                        @endif
                    @endforeach
                </select>

            </div>

        </div>

        <div class="col-xs-12 col-sm-12 col-md-12">

            <div class="form-group">

                <strong>District of board:</strong>

                <select class="form-control" id="district" name="district">
                    @foreach (App\Models\Bdistrict::all() as $key => $value)
                        @if (auth()->user()->district == $value->id)
                            <option value="{{ $value->id }}" selected>{{ $value->name }}</option>
                        @endif
                    @endforeach
                </select>

            </div>

        </div>

        <div class="col-xs-12 col-sm-12 col-md-12">

            <div class="form-group">

                <strong>Board:</strong>

                <select class="form-control" id="board" name="board" required>
                    <option value=""  selected>Select Medical Board</option>
                    @foreach (App\Models\Mboard::all() as $key => $value)
                        @if (auth()->user()->district == $value->bdistrict_id)
                            <option value="{{ $value->id }}" >{{ $value->name }}</option>
                        @endif
                    @endforeach
                </select>

            </div>

        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Password:</strong>
                {!! Form::password('password', ['placeholder' => 'Password', 'class' => 'form-control']) !!}
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Confirm Password:</strong>
                {!! Form::password('confirm-password', ['placeholder' => 'Confirm Password', 'class' => 'form-control']) !!}
            </div>
        </div>

        <input type="hidden" name="roles" value="user">
        <div class="col-xs-12 col-sm-12 col-md-12 text-center">
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </div>
    {!! Form::close() !!}
</div>

    <script>
        $(document).ready(function() {



            $('#province').on('change', function() {

                var province_id = this.value;



                $("#division").html('');

                $.ajax({

                    url: "{{ url('get-divisions-by-province') }}",

                    type: "POST",

                    data: {

                        province_id: province_id,

                        _token: '{{ csrf_token() }}'

                    },

                    dataType: 'json',

                    success: function(result) {

                        $('#division').html('<option value="">Select Division</option>');

                        $.each(result.bdivisions, function(key, value) {

                            $("#division").append('<option value="' + value.id + '">' +

                                value.name + '</option>');

                        });

                    }

                });

            });

            $('#division').on('change', function() {

                var division_id = this.value;

                $("#district").html('');

                $.ajax({

                    url: "{{ url('get-districts-by-division') }}",

                    type: "POST",

                    data: {

                        division_id: division_id,

                        _token: '{{ csrf_token() }}'

                    },

                    dataType: 'json',

                    success: function(result) {

                        $('#district').html('<option value="">Select District</option>');

                        $.each(result.bdistricts, function(key, value) {

                            $("#district").append('<option value="' + value.id + '">' +

                                value.name + '</option>');

                        });

                    }

                });

            });

            $('#district').on('change', function() {

                var bdistrict_id = this.value;

                $("#board").html('');

                $.ajax({

                    url: "{{ url('get-board-by-bdistrict') }}",

                    type: "POST",

                    data: {

                        bdistrict_id: bdistrict_id,

                        _token: '{{ csrf_token() }}'

                    },

                    dataType: 'json',

                    success: function(result) {

                        $('#board').html('<option value="">Select Medical Board</option>');

                        $.each(result.mboards, function(key, value) {

                            $("#board").append('<option value="' + value.id + '">' +

                                value.name + '</option>');

                        });

                    }

                });

            });

        });
    </script>

    <script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/3/jquery.inputmask.bundle.js"></script>

    <script>
        $(":input").inputmask();
    </script>

      <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>


@endsection
