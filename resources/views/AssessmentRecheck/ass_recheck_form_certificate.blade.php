<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('') }}
        </h2>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <x-jet-welcome />
                    @section('content')

                        <head>

                            <link rel='stylesheet'
                                href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>

                            <link rel='stylesheet'
                                href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>

                            <link rel='stylesheet'
                                href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'>
                            <link rel="stylesheet" href="/css/style1.css">

                            {{-- code for multiple select options --}}
                            {{-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.7.5/css/bootstrap-select.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.7.5/js/bootstrap-select.min.js"></script> --}}

                            {{-- end  code for multiple select options --}}

                            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
                            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
                             <!-- Google tag (gtag.js) -->
                             <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
                             <script>
                               window.dataLayer = window.dataLayer || [];
                               function gtag(){dataLayer.push(arguments);}
                               gtag('js', new Date());
                               gtag('config', 'G-MEJMNHHFKH');
                             </script>

                        </head>


                        <header style="background-color:#2d3748;;  padding : 5px;">


                            <nav aria-label="breadcrumb" class="main-breadcrumb">

                                <!-- <img src="{{ asset('/images/logo.jpg') }}" style="width:45px;height:45px;"> -->

                                {{-- <a href="{{ route('dashboard') }}"><button class="btn btn-outline-primary">Home</button></a> --}}


                            </nav>
                            <!-- registration <button> css -->
                            <style>
                                .button {
                                    border: none;
                                    color: white;
                                    padding: 5px 10px;
                                    text-align: center;
                                    text-decoration: none;
                                    display: inline-block;
                                    font-size: 14px;
                                    margin: 2px 1.5px;
                                    transition-duration: 0.4s;
                                    cursor: pointer;
                                }
                            </style>
                            <!-- <button> registration css -->
                        </header>
                        <?php
                        
                        $i = 1;
                        
                        ?>


                        <form class="form-register" id="form-register"
                            action="/assessmentRecheckUpdate/{{$id}}"
                            method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="container-fluid">

                                <div class="card mb-4">

                                    <div class="card-body">

                                        <div class="row">
                                            <div class="col-md-9">
                                                @foreach ($query as $da)
                                                    <iframe id="fred" title=""
                                                        src="{{ asset('verificationc/certificate/' . $da->reportfile2) }}"
                                                        frameborder="1" height="100%;" width="100%"></iframe>
                                                    <input type="hidden" value="{{ $da->board_id }}" class="form-control"
                                                        id="board" name="board">
                                                    <input type="hidden" name="roles" value="assessmentrechecking">
                                                @endforeach
                                            </div>
                                            <div class="col-md-3" style="border: 1px solid black">

                                                <h3 class="pt-3 pb-4 text-center font-bold font-up text-success">
                                                    <strong>
                                                        Form
                                                        Certificates 
                                                    </strong>
                                                </h3>

                                                <div class="table">
                                                    @foreach ($formquery as $data)
                                                        <div class="col-md-12">

                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <strong>
                                                                        <p>PCRDP</p>
                                                                    </strong>
                                                                </div>
                                                                <div class="col-12">
                                                                    <input type="text" name="pcrdp"
                                                                        value="{{ $data->regnum }}" class="form-control"
                                                                        id="pcrdp" readonly>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12">

                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <strong>

                                                                        <p>Name</p>
                                                                    </strong>
                                                                </div>
                                                                <div class="col-12">
                                                                    <input type="text" name="name"
                                                                        value="{{ $data->firstname }} {{ $data->lastname }}"
                                                                        class="form-control" id="" readonly>
                                                                </div>
                                                            </div>
                                                        </div>


                                                        <div class="col-md-12">
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <strong>

                                                                        <p>Type </p>
                                                                    </strong>
                                                                </div>
                                                                {{-- <div class="col-12">
                                                                    @foreach (App\Models\Type::all() as $key => $value)
                                                                        @if ($data->typeofd == $value->id)
                                                                            <input type="text" name="name"
                                                                                value="{{ $value->name }}"class="form-control"
                                                                                id="" readonly>
                                                                        @endif
                                                                    @endforeach
                                                                </div> --}}
                                                            </div>
                                                            <select class="form-control" id="typeofd" name="typeofd"
                                                                style="padding: 0px;">
                                                                <option value="">Select Type of Disability</option>
                                                                @foreach (App\Models\Type::all() as $key => $value)
                                                                <option value="{{ $value->id }}" {{ ($data->typeofd == $value->id ? "selected":"") }}>{{ $value->name }}</option>
                                                                @endforeach
                                                                
                                                            </select>
                                                        </div>

                                                        <div class="col-md-12">

                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <strong>

                                                                        <p>Cause </p>
                                                                    </strong>
                                                                </div>
                                                                {{-- <div class="col-12">
                                                                    @foreach (App\Models\Cause::all() as $key => $value)
                                                                        @if ($data->causeofd == $value->id)
                                                                            <input type="text" name="name"
                                                                                value="{{ $value->name }}"class="form-control"
                                                                                id="" readonly>
                                                                        @endif
                                                                    @endforeach
                                                                </div> --}}
                                                            </div>
                                                            <select class="form-control" id="causeofd" name="causeofd"
                                                                style="padding: 0px;">
                                                            </select>
                                                        </div>

                                                        <div class="col-md-12">
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <strong>
                                                                        <p>Nature</p>
                                                                    </strong>
                                                                </div>
                                                                {{-- <div class="col-12">
                                                                    @foreach (App\Models\Nature::all() as $key => $value)
                                                                        @if ($data->natureofd == $value->id)
                                                                            <input type="text" name="name"
                                                                                value="{{ $value->name }}"class="form-control"
                                                                                id="" readonly>
                                                                        @endif
                                                                    @endforeach
                                                                </div> --}}
                                                            </div>

                                                            <select class="form-control" id="natureofd" name="natureofd"
                                                            style="padding: 0px;">
                                                            </select>
                                                        </div>

                                                        {{-- <div class="col-md-6">
                                <td> <select class="form-control" id="prosthisis" name="prosthisis" style=width:250px;>
                                    </select>
                            </div>

                            <div class="col-md-6">
                                <select class="form-control" id="mequip" name="mequip" style=width:250px;>
                                </select>
                            </div> --}}
                                                    @endforeach
                                                </div>
                                                <div style=" margin-left:30%;">

                                                    <input type="submit" value="Submit" class="btn btn-primary"
                                                        style=" text-align:center;">
                                                </div>
                                            </form>
                                                <script>
                                                    // On Change
                                                    $(document).ready(function() {
                                                        $('#typeofd').on('change', function() {
                                                            var type_id = this.value;
                                                            console.log('type_id');
                                                            $('#causeofd').html('');
                                                                    
                                                            $.ajax({
                                                                url: "{{ url('get-sdisability-by-mdisability') }}",
                                                                type: "post",
                                                                data: {
                                                                    type_id: type_id,
                                                                    _token: '{{ csrf_token() }}'
                                                                },
                                                                dataType: 'json',
                                                                success: function(result) {
                                                                    $('#causeofd').html(
                                                                        '<option value="">Select Cause of Disability</option>');
                                                                    $.each(result.causes, function(key, value) {
                                                                        $("#causeofd").append('<option value="' + value.id + '">' +
                                                                            value.name + '</option>');
                                                                    });

                                                                }
                                                            });
                                                        });
                                                        $('#typeofd').on('change', function() {
                                                            var type_id = this.value;
                                                            $("#natureofd").html('');
                                                            $.ajax({
                                                                url: "{{ url('get-type-by-disability') }}",
                                                                type: "post",
                                                                data: {
                                                                    type_id: type_id,
                                                                    _token: '{{ csrf_token() }}'
                                                                },
                                                                dataType: 'json',
                                                                success: function(result) {
                                                                    $('#natureofd').html(
                                                                        '<option value="">Select Nature of Disability</option>');
                                                                    $.each(result.natures, function(key, value) {
                                                                        $("#natureofd").append('<option value="' + value.id + '">' +
                                                                            value.name + '</option>');
                                                                    });
                                                                }
                                                            });
                                                        });

                                                        $('#typeofd').on('change', function() {
                                                            var type_id = this.value;
                                                            $("#prosthisis").html('');
                                                            $.ajax({
                                                                url: "{{ url('get-causes-by-type') }}",
                                                                type: "POST",
                                                                data: {
                                                                    type_id: type_id,
                                                                    _token: '{{ csrf_token() }}'
                                                                },
                                                                dataType: 'json',
                                                                success: function(result) {
                                                                    $('#prosthisis').html('<option value="">Select Prosthesis</option>');
                                                                    $.each(result.prothesiss, function(key, value) {
                                                                        $("#prosthisis").append('<option value="' + value.id +
                                                                            '">' + value.name + '</option>');
                                                                    });
                                                                }
                                                            });
                                                        });


                                                        $('#typeofd').on('change', function() {
                                                            var type_id = this.value;
                                                            $("#mtreat").html('');
                                                            $.ajax({
                                                                url: "{{ url('get-natures-by-type') }}",
                                                                type: "POST",
                                                                data: {
                                                                    type_id: type_id,
                                                                    _token: '{{ csrf_token() }}'
                                                                },
                                                                dataType: 'json',
                                                                success: function(result) {
                                                                    $('#mtreat').html('<option value="">Select Medical Treatment</option>');
                                                                    $.each(result.mtreatments, function(key, value) {
                                                                        $("#mtreat").append('<option value="' + value.id + '">' +
                                                                            value.name + '</option>');
                                                                    });
                                                                }
                                                            });
                                                        });
                                                        $('#typeofd').on('change', function() {
                                                            var type_id = this.value;
                                                            $("#mequip").html('');
                                                            $.ajax({
                                                                url: "{{ url('get-equip-by-type') }}",
                                                                type: "POST",
                                                                data: {
                                                                    type_id: type_id,
                                                                    _token: '{{ csrf_token() }}'
                                                                },
                                                                dataType: 'json',
                                                                success: function(result) {
                                                                    $('#mequip').html(
                                                                        '<option value="">Select Medical Equipments</option>');
                                                                    $.each(result.mequipments, function(key, value) {
                                                                        $("#mequip").append('<option value="' + value.id + '">' +
                                                                            value.name + '</option>');
                                                                    });
                                                                }
                                                            });
                                                        });
                                                    });
                                                    // Ready 
                                                    $(document).ready(function() {
                                                        
                                                        $('#typeofd').ready( function() {
                                                            var type_id = "{{$data->typeofd}}";
                                                            var c ="{{$data->causeofd}}";
                                                            $('#causeofd').html('');
                                                            $.ajax({
                                                                url: "{{ url('get-sdisability-by-mdisability') }}",
                                                                type: "post",
                                                                data: {
                                                                    type_id: type_id,
                                                                    _token: '{{ csrf_token() }}'
                                                                },
                                                                dataType: 'json',
                                                                success: function(result) {
                                                                    
                                                                    $('#causeofd').html(
                                                                        '<option value="Not Fill">Select Cause of Disability</option>');
                                                                    $.each(result.causes, function(key, value) {
                                                                            if (c == value.id) {
                                                                                $("#causeofd").append('<option selected="selected" value="' + value.id + '"   >' +
                                                                            value.name +  '</option>');
                                                                            }
                                                                            else {
                                                                                $("#causeofd").append('<option  value="' + value.id + '"   >' +
                                                                            value.name +  '</option>');
                                                                            }
                                                                    });
                                                                }
                                                            });
                                                        });
                                                        $('#typeofd').ready( function() {
                                                            var type_id = "{{$data->typeofd}}";
                                                            var nature ="{{$data->natureofd}}";
                                                            $("#natureofd").html('');
                                                            $.ajax({
                                                                url: "{{ url('get-type-by-disability') }}",
                                                                type: "post",
                                                                data: {
                                                                    type_id: type_id,
                                                                    _token: '{{ csrf_token() }}'
                                                                },
                                                                dataType: 'json',
                                                                success: function(result) {
                                                                    $('#natureofd').html(
                                                                        '<option value="Not Fill">Select Nature of Disability</option>');
                                                                    $.each(result.natures, function(key, value) {
                                                                        // $("#natureofd").append('<option value="' + value.id + '">' +
                                                                        //     value.name + '</option>');

                                                                        if (nature == value.id) {
                                                                            $("#natureofd").append('<option selected="selected" value="' +value.id + '"   >' +
                                                                        value.name +  '</option>');
                                                                        }
                                                                        else {
                                                                            $("#natureofd").append('<option  value="' + value.id + '"   >' +
                                                                        value.name +  '</option>');
                                                                        }
                                                                    });
                                                                }
                                                            });
                                                        });

                                                        $('#typeofd').ready( function() {
                                                            var type_id = this.value;
                                                            $("#prosthisis").html('');
                                                            $.ajax({
                                                                url: "{{ url('get-causes-by-type') }}",
                                                                type: "POST",
                                                                data: {
                                                                    type_id: type_id,
                                                                    _token: '{{ csrf_token() }}'
                                                                },
                                                                dataType: 'json',
                                                                success: function(result) {
                                                                    $('#prosthisis').html('<option value="">Select Prosthesis</option>');
                                                                    $.each(result.prothesiss, function(key, value) {
                                                                        $("#prosthisis").append('<option value="' + value.id +
                                                                            '">' + value.name + '</option>');
                                                                    });
                                                                }
                                                            });
                                                        });
                                                        $('#typeofd').ready( function() {
                                                            var type_id = this.value;
                                                            $("#mtreat").html('');
                                                            $.ajax({
                                                                url: "{{ url('get-natures-by-type') }}",
                                                                type: "POST",
                                                                data: {
                                                                    type_id: type_id,
                                                                    _token: '{{ csrf_token() }}'
                                                                },
                                                                dataType: 'json',
                                                                success: function(result) {
                                                                    $('#mtreat').html('<option value="">Select Medical Treatment</option>');
                                                                    $.each(result.mtreatments, function(key, value) {
                                                                        $("#mtreat").append('<option value="' + value.id + '">' +
                                                                            value.name + '</option>');
                                                                    });
                                                                }
                                                            });
                                                        });
                                                        $('#typeofd').ready(function() {
                                                            var type_id = this.value;
                                                            $("#mequip").html('');
                                                            $.ajax({
                                                                url: "{{ url('get-equip-by-type') }}",
                                                                type: "POST",
                                                                data: {
                                                                    type_id: type_id,
                                                                    _token: '{{ csrf_token() }}'
                                                                },
                                                                dataType: 'json',
                                                                success: function(result) {
                                                                    $('#mequip').html(
                                                                        '<option value="">Select Medical Equipments</option>');
                                                                    $.each(result.mequipments, function(key, value) {
                                                                        $("#mequip").append('<option value="' + value.id + '">' +
                                                                            value.name + '</option>');
                                                                    });
                                                                }
                                                            });
                                                        });
                                                    });
                                                </script>

                                                <script>
                                                    $(document).ready(function() {
                                                        $('#regdt').on('change', function() {
                                                            var regdt_id = this.value;
                                                            $("#regd").html('');
                                                            $.ajax({
                                                                url: "{{ url('REGD-B') }}",
                                                                type: "POST",
                                                                data: {
                                                                    regdt_id: regdt_id,
                                                                    _token: '{{ csrf_token() }}'
                                                                },
                                                                dataType: 'json',
                                                                success: function(result) {
                                                                    $('#regd').html('<option value="">Select District</option>');
                                                                    $.each(result.regds, function(key, value) {
                                                                        $("#regd").append('<option value="' + value.name + '">' +
                                                                            value.name + '</option>');
                                                                    });
                                                                    $('#regb').html('<option value="">Select District First</option>');
                                                                }
                                                            });
                                                        });
                                                        $('#regd').on('change', function() {
                                                            var regd_id = this.value;
                                                            $("#regb").html('');
                                                            $.ajax({
                                                                url: "{{ url('REGB') }}",
                                                                type: "POST",
                                                                data: {
                                                                    regd_id: regd_id,
                                                                    _token: '{{ csrf_token() }}'
                                                                },
                                                                dataType: 'json',
                                                                success: function(result) {
                                                                    $('#regb').html('<option value="">Select Medical Board</option>');
                                                                    $.each(result.regbs, function(key, value) {
                                                                        $("#regb").append('<option value="' + value.name + '">' +
                                                                            value.name + '</option>');
                                                                    });
                                                                }
                                                            });
                                                        });
                                                    });
                                                </script>
                                            @endsection

                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>









</x-app-layout>
