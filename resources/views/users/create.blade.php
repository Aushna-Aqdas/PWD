@extends('layouts.app1')


@section('content')
    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>Create New User</h2>
            </div>
            <div class="pull-right">
                <a class="btn btn-primary" href="{{ route('users.index') }}"> Back</a>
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



    {!! Form::open(['route' => 'users.store', 'method' => 'POST']) !!}
    {{-- <form method="POST" action="{{ route('register') }}">
    @csrf --}}

    <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Name:</strong>
                {!! Form::text('name', null, ['placeholder' => 'Name', 'class' => 'form-control']) !!}
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>CNIC:</strong>
                <input type="text" name="cnic" placeholder="Enter CNIC" maxlength="13"
                    data-inputmask="'mask': '9999999999999'" class="form-control" id="">
            </div>
        </div>

        <!-- <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <select class="col-xs-12 col-sm-12 col-md-12" id="district" name="district" required>
                    <option  class="col-xs-12 col-sm-12 col-md-12" value="">Select District</option>
                    @foreach (App\Models\Districtofd::all() as $key => $value)
    <option  class="col-xs-12 col-sm-12 col-md-12" value="{{ $value->id }}">{{ $value->name }}</option>
    @endforeach
                    </select>
                {{-- <strong>District:</strong>
            {!! Form::text('district', null, array('placeholder' => 'District','class' => 'form-control')) !!} --}}
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <select class="col-xs-12 col-sm-12 col-md-12" id="board" name="board" required>
                    <option  class="col-xs-12 col-sm-12 col-md-12" value="">Select Board</option>
                    @foreach (App\Models\Mboard::all() as $key => $value)
    <option  class="col-xs-12 col-sm-12 col-md-12" value="{{ $value->id }}">{{ $value->name }}</option>
    @endforeach
                    </select>
                {{-- <strong>District:</strong>
            {!! Form::text('district', null, array('placeholder' => 'District','class' => 'form-control')) !!} --}}
            </div>
        </div> -->
        <div class="col-xs-12 col-sm-12 col-md-12">

            <div class="form-group">

                <strong>Province:</strong>

                <select class="form-control col-xs-12 col-sm-12 col-md-12" id="province" name="province" required>

                    <option value="">Select Province First</option>

                    @foreach (App\Models\Province::all() as $key => $value)
                        @if ($value->id == 1)
                            <option value="{{ $value->id }}">{{ $value->name }}</option>
                        @endif
                    @endforeach

                </select>

            </div>

        </div>

        <div class="col-xs-12 col-sm-12 col-md-12">

            <div class="form-group">

                <strong>Division:</strong>

                <select class="form-control col-xs-12 col-sm-12 col-md-12" id="division" name="division" required>

                </select>

            </div>

        </div>

        <div class="col-xs-12 col-sm-12 col-md-12">

            <div class="form-group">

                <strong>District:</strong>

                <select class="form-control" id="district" name="district">

                </select>

            </div>

        </div>

        <div class="col-xs-12 col-sm-12 col-md-12">

            <div class="form-group">

               <div id="boardDiv">
                    <div class="form-group">
                        <strong>Board:</strong>
                        <select class="form-control" id="board" name="board"></select>
                    </div>
                </div>

            </div>
            <div id="schoolDiv" style="display:none;">
                <div class="form-group">
                    <strong>School:</strong>
                    <select class="form-control" id="school" name="school_id">
                        <option value="">Select School</option>
                    </select>
                </div>
            </div>

        </div>

        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Email:</strong>
                {!! Form::text('email', null, ['placeholder' => 'Email', 'class' => 'form-control']) !!}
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
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Role:</strong>
                {!! Form::select('roles[]', $roles, [], ['class' => 'form-control', 'multiple', 'id' => 'role']) !!}
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12 text-center">
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </div>
    {!! Form::close() !!}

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

                        var divisions = result.bdivisions || result.divisions || [];

                        $('#division').html('<option value="">Select Division</option>');

                        $.each(divisions, function(key, value) {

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
    <script>
$('#role').on('change', function () {

    let roles = $(this).val(); // multi select array

    if (roles && roles.includes('SEDverifier')) {

        // hide board
        $('#boardDiv').hide();

        // show school
        $('#schoolDiv').show();

        // load schools
        $.ajax({
            url: "{{ url('get-all-schools') }}",
            type: "GET",
            success: function(data) {

                $('#school').html('<option>Select School</option>');

                $.each(data, function(key, value) {
                    $('#school').append(
                        `<option value="${value.id}">${value.school_name}</option>`
                    );
                });

            }
        });

    } else {

        // show board
        $('#boardDiv').show();

        // hide school
        $('#schoolDiv').hide();
    }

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
