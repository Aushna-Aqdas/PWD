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

                        <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>

                        <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>

                        <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'>
                        <link rel="stylesheet" href="/css/style1.css">


                        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
                        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
                        <!-- Google tag (gtag.js) -->
                        <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
                        <script>
                            window.dataLayer = window.dataLayer || [];

                            function gtag() {
                                dataLayer.push(arguments);
                            }
                            gtag('js', new Date());
                            gtag('config', 'G-MEJMNHHFKH');
                        </script>

                    </head>


                    <header style="background-color:#2d3748;;  padding : 5px;">


                        <nav aria-label="breadcrumb" class="main-breadcrumb">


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

                    @foreach ($olddata as $oldda)
                    <form class="form-register" id="form-register" action="{{ route('thqsave.show') }}" method="post" enctype="multipart/form-data">
                        @csrf



                        <div class="container-fluid">

                            <div class="card mb-4">

                                <div class="card-body">

                                    <div class="row">
                                        <div class="col-md-9">

                                            <img src="/thqdata/{{ $oldda->certificate_image }}" alt="Old Certificate" width="100%">

                                            <input type="hidden" value="{{ $oldda->province }}" class="form-control" id="province" name="province">
                                            <input type="hidden" value="{{ $oldda->district }}" class="form-control" id="district" name="district">
                                            <input type="hidden" value="{{ $oldda->board }}" class="form-control" id="board" name="board">
                                            <input type="hidden" name="roles" value="user">



                                        </div>
                                        <div class="col-md-3" style="border: 1px solid black">

                                            <h4 class="pt-3 pb-4 text-center font-bold font-up danger-text">THQ
                                                Certificates </h4>




                                            <div class="table">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <input type="text" id="remarks" name="remarks" value="{{ $oldda->remarks }}" style=width:250px; placeholder="Remarks:">
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <input type="text" id="bform" name="bform" value="{{ $oldda->cnic }}" style=width:250px; placeholder="NIC/CNIC/B-Form/NICOP NO:" onblur="fetchData()">
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <input type="text" id="phone" name="phone" value="{{ $oldda->phone }}" style=width:250px; placeholder="Phone NO:">
                                                    </div>
                                                </div>
                                                @endforeach
                                                <div class="row">

                                                    <div class="col-md-8" style="padding-top:4px;">

                                                        <label for="image">Upload Profile Picture:</label>

                                                        <input type="file" id="image" name="image" accept="image/*" onchange="validateFile(event, this)">

                                                    </div>
                                                </div>
                                                @if ($errors->any())
                                                <h4>{{ $errors->first() }}</h4>
                                                @endif
                                                <div class="row">

                                                    <div class="col-4">
                                                        <p>PCRDP</p>

                                                    </div>
                                                    <div class="col-4">
                                                        <select required class="form-control" id="regdt" name="regdt">
                                                            <option value="">Select</option>
                                                            @foreach (App\Models\Regdt::all() as $key => $value)
                                                            <option value="{{ $value->name }}">{{ $value->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-4">
                                                        <select required class="form-control" id="regd" name="regd">
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-4">
                                                        <select required class="form-control" id="regb" name="regb">
                                                        </select>
                                                    </div>

                                                    <div class="col-3">-PB-</div>
                                                    <div class="col-5">
                                                        <input required type="text" placeholder="Reg No." class="form-control" id="regn" name="regn" style="height:5px;" pattern="^\d{1,5}(-\d{0,4})?$">
                                                        <script>
                                                            document.getElementById('regn').addEventListener('input', function(e) {
                                                                let value = e.target.value;
                                                                value = value.replace(/[^0-9-]/g, '');
                                                                if (value.startsWith('-')) {
                                                                    value = value.slice(1);
                                                                }
                                                                let parts = value.split('-');
                                                                if (parts.length > 2) {
                                                                    value = parts[0] + '-' + parts[1];
                                                                }
                                                                if (parts[0].length > 5) {
                                                                    value = parts[0].slice(0, 5) + (parts[1] ? '-' + parts[1] : '');
                                                                }
                                                                if (parts[1] && parts[1].length > 4) {
                                                                    value = parts[0] + '-' + parts[1].slice(0, 4);
                                                                }
                                                                e.target.value = value;
                                                            });
                                                        </script>
                                                    </div>
                                                </div>


                                                <div class="row">
                                                    <div class="col-md-4"> Reg Date:</div>
                                                    <input type="date" id="date" name="date" placeholder="Date" style=width:150px; max="2023-06-30">
                                                </div>
                                                <div class="col-md-6">
                                                    <input type="text" id="name" name="name" placeholder="First Name:" style=width:250px;>
                                                </div>

                                                <div class="col-md-6">
                                                    <input type="text" id="lname" name="lname" placeholder="Last Name:" style=width:250px;>
                                                </div>

                                                <div class="col-md-6">
                                                    <label for="relationship" class="required">Relationship:</label> <br>
                                                    <input type="radio" id="rel" name="relationship" value="Father_Name" checked autocomplete="off" required>Father
                                                    <input type="radio" id="rel" name="relationship" value="Spouse_Name" autocomplete="off" required>
                                                    Spouse
                                                </div>
                                                <div class="col-md-6">
                                                    <input type="text" id="fname" name="father_spouse_name" required pattern="[a-zA-Z\s]+" style=width:250px; placeholder="Father's/ Spouse's Name:">
                                                </div>
                                                <div class="col-md-6">
                                                    <!-- <input type="text" id="quali" name="quali"  style = width:250px; placeholder = "Qualification:"> -->
                                                    <select type="text" name="quali" id="quali" style=width:250px; class="form-control" autocomplete="off" required>
                                                        <option>Please Select Qualification</option>
                                                        <option value="18 years">18 years</option>
                                                        <option value="16 years">16 years</option>
                                                        <option value="14 years">14 years</option>
                                                        <option value="12 years">12 years</option>
                                                        <option value="10 years">10 years</option>
                                                        <option value="8 years">8 years</option>
                                                        <option value="5 years">5 years</option>
                                                        <option value="4 years">4 years</option>
                                                        <option value="3 years">3 years</option>
                                                        <option value="2 years">2 years</option>
                                                        <option value="1 years">1 years</option>
                                                        <option value="Prep">Prep</option>
                                                        <option value="Nursery">Nursery</option>
                                                        <option value="None">None</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-6">
                                                    <!-- <input type="text" id="religion" name="religion"  style = width:250px; placeholder = "Religion:"> -->
                                                    <select name="religion" id="religion" style=width:250px; class="form-control" autocomplete="off" required>
                                                        <option value="" selected disabled>Please Select religion</option>
                                                        <option value="Muslim">Muslim</option>
                                                        <option value="Non-Muslim">Non-Muslim</option>
                                                        <option value="Christian">Christian</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-6">
                                                    <!-- <input type="text" id="nationality" name="nationality"  style = width:250px; placeholder = "Nationality:"> -->
                                                    <select for="nationality" name="nationality" id="nationality" style=width:250px; class="form-control" autocomplete="off" required>
                                                        <option value="" disabled selected>Select nationality</option>
                                                        <option value="Pakistani">Pakistani</option>
                                                        <option value="Double Pakistani and Other">Double Pakistani and Other</option>
                                                    </select>
                                                </div>




                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label for="aboutcnic" style="margin-left:20px;">CNIC Belongs:</label>
                                                    </div>
                                                    <select name="aboutcnic" id="aboutcnic" required>
                                                        <option selected>Select one</option>
                                                        <option value="Mother CNIC">Mother CNIC</option>
                                                        <option value="Father CNIC">Father CNIC</option>
                                                        <option value="Own CNIC">Own CNIC</option>
                                                        <option value="Birth Certificate">Birth Certificate</option>
                                                        <option value="BForm">B-Form</option>
                                                        <option value="Not Defined">Not Defined</option>
                                                    </select>
                                                </div>



                                                <div class="col-md-6" style="line-height:3em;">
                                                    <select name="gender" id="gender" style=width:250px; placeholder="" required>
                                                        <option selected>Gender:</option>
                                                        <option value="Male">Male</option>
                                                        <option value="Female">Female</option>
                                                        <option value="Transgender">Transgender</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6" style="line-height:3em;">
                                                    <select name="mstatus" id="mstatus" style=width:250px; placeholder="Married Status:" required>
                                                        <option selected disabled>Select Marital Status</option>
                                                        <option value="Single">Single</option>
                                                        <option value="Married">Married</option>
                                                        <option value="Divorced">Divorced</option>
                                                        <option value="Widow">Widow</option>
                                                    </select>

                                                </div>

                                                <div class="row">
                                                    <div class="col-md-5"> Birth Date:</div>
                                                    <input type="date" id="dob" name="dob" style=width:150px;>
                                                </div>



                                                <div class="form-row mt-3 ml-1 mb-2">
                                                    <div id="radio">
                                                        <label for="gender" class="required">Source of Travel:</label>
                                                        <br>
                                                        <input type="radio" id="travel_own" name="vehicle" value="own" autocomplete="off" required {{ isset($travelFromDatabase) && $travelFromDatabase === 'own' ? 'checked' : '' }}>
                                                        Own Vehicle
                                                        <input type="radio" id="travel_public" name="vehicle" value="public" autocomplete="off" required {{ isset($travelFromDatabase) && $travelFromDatabase === 'public' ? 'checked' : '' }}>
                                                        Public Transport
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-holder form-holder-2 mt-2 ml-2 mb-2" id="vehicleDropdown" style="display: none;">
                                                        <select id="vehiclelist_ownlist" name="vehicle_own" required>
                                                            <option value="" selected>Select Vehicle</option>
                                                            @foreach (App\Models\Vehicle::all() as $key => $value)
                                                            @if ($value->type == "own")
                                                            <option value="{{ $value->id }}" data-document="{{ $value->document }}">
                                                                {{ $value->name }}
                                                            </option>
                                                            @endif
                                                            @endforeach
                                                        </select>
                                                        <div id="licensecheck" style="display: none;">
                                                            <label for="" class="required">Attach your license:</label>
                                                            <input type="file" name="license" id="license" class="form-control" style="border-radius: 2px solid black;" accept=".pdf,.png,.jpeg,.jpg" onchange="validateFile(event, this)">
                                                        </div>

                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-holder form-holder-2 mt-2 ml-2 mb-2" id="vehiclepublicDropdown" style="display: none;">
                                                        <select id="vehiclelist_public" name="vehicle_public" required>
                                                            <option value="" selected>Select Vehicle</option>
                                                            @foreach (App\Models\Vehicle::all() as $key => $value)
                                                            @if ($value->type == "public")
                                                            <option value="{{ $value->id }}" data-document="{{ $value->document }}">
                                                                {{ $value->name }}
                                                            </option>
                                                            @endif
                                                            @endforeach
                                                        </select>

                                                    </div>
                                                </div>
                                                <script>
                                                    document.querySelectorAll('input[name="vehicle"]').forEach(function(radio) {
                                                        radio.addEventListener('change', function() {
                                                            var vehicleDropdown = document.getElementById('vehicleDropdown');
                                                            var vehiclepublicDropdown = document.getElementById('vehiclepublicDropdown');
                                                            var licenseCheck = document.getElementById('licensecheck');
                                                            var licenseInput = document.getElementById('license');

                                                            if (this.value === 'own') {
                                                                vehicleDropdown.style.display = 'block';
                                                                vehiclepublicDropdown.style.display = 'none';
                                                                document.getElementById('vehiclelist_ownlist').required = true;
                                                                document.getElementById('vehiclelist_public').required = false;

                                                                // Reset public transport dropdown selection
                                                                document.getElementById('vehiclelist_public').value = '';

                                                                var selectedOption = document.getElementById('vehiclelist_ownlist').selectedOptions[0];
                                                                if (selectedOption && selectedOption.getAttribute('data-document') === 'required') {
                                                                    licenseCheck.style.display = 'block';
                                                                    licenseInput.required = true;
                                                                } else {
                                                                    licenseCheck.style.display = 'none';
                                                                    licenseInput.required = false;
                                                                }
                                                            } else if (this.value === 'public') {
                                                                vehicleDropdown.style.display = 'none';
                                                                vehiclepublicDropdown.style.display = 'block';
                                                                document.getElementById('vehiclelist_ownlist').required = false;
                                                                document.getElementById('vehiclelist_public').required = true;

                                                                // Reset own vehicle dropdown selection
                                                                document.getElementById('vehiclelist_ownlist').value = '';
                                                                licenseCheck.style.display = 'none';
                                                                licenseInput.required = false;
                                                                licenseInput.value = '';
                                                            }
                                                        });
                                                    });

                                                    // Handle initial state
                                                    var selectedRadio = document.querySelector('input[name="vehicle"]:checked');
                                                    if (selectedRadio) {
                                                        selectedRadio.dispatchEvent(new Event('change'));
                                                    }

                                                    document.getElementById('vehiclelist_ownlist').addEventListener('change', function() {
                                                        var selectedOption = this.selectedOptions[0];
                                                        var licenseCheck = document.getElementById('licensecheck');
                                                        var licenseInput = document.getElementById('license');
                                                        if (selectedOption.getAttribute('data-document') === 'required') {
                                                            licenseCheck.style.display = 'block';
                                                            licenseInput.required = true;
                                                        } else {
                                                            licenseCheck.style.display = 'none';
                                                            licenseInput.required = false;
                                                        }
                                                    });
                                                </script>

                                                <script>
                                                    function validateFile(event, fileInput) {
                                                        //const fileInput = document.getElementById(fileId);
                                                        const file = fileInput.files[0];

                                                        if (file) {
                                                            const fileType = file.type;
                                                            const validTypes = ['image/png', 'image/jpeg', 'image/jpg', 'application/pdf'];
                                                            if (!validTypes.includes(fileType)) {
                                                                alert('Invalid file type. Only PDF, JPEG, JPG, and PNG are allowed.');
                                                                event.preventDefault();
                                                                fileInput.value = '';
                                                                return false;
                                                            }
                                                        }

                                                        return true;
                                                    }
                                                </script>


                                                <div class="col-md-6">
                                                    <select class="form-control" id="typeofd" name="typeofd" style=width:250px;>
                                                        <option value="">Select Type of Disability</option>
                                                        @foreach (App\Models\Type::all() as $key => $value)
                                                        <option value="{{ $value->id }}">{{ $value->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-6">
                                                    <select class="form-control" id="causeofd" name="causeofd" style="width:250px;">
                                                    </select>
                                                </div>

                                                <div class="col-md-6">
                                                    <select class="form-control" id="natureofd" name="natureofd" style=width:250px;>
                                                    </select>
                                                </div>

                                                <div class="col-md-6">
                                                    <td> <select class="form-control" id="prosthisis" name="prosthisis" style=width:250px;>
                                                        </select>
                                                </div>

                                                <div class="col-md-6">
                                                    <select class="form-control" id="mequip" name="mequip" style=width:250px;>
                                                    </select>
                                                </div>


                                                <div class="col-md-6">
                                                    <input type="text" id="pmaddress" name="pmaddress" style=width:250px; placeholder="Permanent Address:">
                                                </div>

                                                <div class="col-md-6">
                                                    <input type="text" id="praddress" name="praddress" style=width:250px; placeholder="Present Address:">
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label for="regdep" style="margin-left:20px; line-height:2em;">Disbaled/Not
                                                            Disabled:</label>
                                                    </div>

                                                    <select name="regdep" id="regdepk" required>

                                                        <option value="Disabled">Disabled</option>
                                                        <option value="Not Disabled">Not Disabled</option>

                                                    </select>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label for="fittowork" style="margin-left:20px; line-height:2em;">Fit To Work:</label>
                                                    </div>

                                                    <select name="fittowork" id="fittowork" required>

                                                        <option value="Yes">Yes</option>
                                                        <option value="No">No</option>

                                                    </select>
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label for="job" style="margin-left:20px;">Fit For Job :</label>
                                                    </div>
                                                    <select name="job" id="job" required>
                                                        <option selected>select one</option>
                                                        <option value="Yes">Yes</option>
                                                        <option value="No">No</option>
                                                        <option value="Not Defined">Not Defined</option>
                                                    </select>
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label for="training" style="margin-left:20px;">Need Training:</label>
                                                    </div>
                                                    <select name="training" id="training" required>
                                                        <option selected>Select one</option>
                                                        <option value="YES">Yes</option>
                                                        <option value="NO">No</option>
                                                        <option value="Not Defined">Not Defined</option>
                                                    </select>
                                                </div>

                                            </div>
                                            <input type="submit" value="Submit" style="margin-left:45%; text-align:center; padding:5px; margin-top:10px; margin-bottom:10px; background-color:#0e3e65; color:white;">





                                            <script>
                                                $(document).ready(function() {
                                                    $('#typeofd').on('change', function() {
                                                        var type_id = this.value;
                                                        console.log('type_id');
                                                        $("#causeofd").html('');
                                                        $.ajax({

                                                            url: "{{ url('get-sdisabilityt-by-mdisability') }}",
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
                                                                        value.name_id + '</option>');
                                                                });

                                                            }
                                                        });
                                                    });
                                                    $('#typeofd').on('change', function() {
                                                        var type_id = this.value;
                                                        $("#natureofd").html('');
                                                        $.ajax({
                                                            url: "{{ url('get-typet-by-disability') }}",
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
                                                                        value.name_id + '</option>');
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
                                            <script type="text/javascript">
                                                function fetchData() {
                                                    const cnic = document.getElementById('bform').value;

                                                    if (cnic) {
                                                        const xhr = new XMLHttpRequest();
                                                        xhr.open('GET', `/fetch-data?cnic=${cnic}`, true);
                                                        xhr.setRequestHeader('Content-Type', 'application/json');

                                                        xhr.onreadystatechange = function() {
                                                            if (xhr.readyState === 4 && xhr.status === 200) {
                                                                const data = JSON.parse(xhr.responseText);

                                                                if (data) {
                                                                    document.getElementById('date').value = data.date || '';
                                                                    document.getElementById('name').value = data.name || '';
                                                                    document.getElementById('lname').value = data.lname || '';
                                                                    document.getElementById('image').value = data.image || '';
                                                                    document.getElementById('rel').value = data.relationship || '';
                                                                    document.getElementById('fname').value = data.father_spouse_name || '';
                                                                    document.getElementById('quali').value = data.quali || '';
                                                                    document.getElementById('religion').value = data.religion || '';
                                                                    document.getElementById('nationality').value = data.nationality || '';
                                                                    document.getElementById('aboutcnic').value = data.aboutcnic || '';
                                                                    document.getElementById('gender').value = data.gender || '';
                                                                    document.getElementById('mstatus').value = data.mstatus || '';
                                                                    document.getElementById('dob').value = data.dob || '';
                                                                    document.getElementById('typeofd').value = data.typeofd || '';
                                                                    document.getElementById('causeofd').value = data.causeofd || '';
                                                                    document.getElementById('natureofd').value = data.natureofd || '';
                                                                    document.getElementById('prosthisis').value = data.prosthisis || '';
                                                                    document.getElementById('mequip').value = data.mequip || '';
                                                                    document.getElementById('pmaddress').value = data.pmaddress || '';
                                                                    document.getElementById('praddress').value = data.praddress || '';
                                                                    document.getElementById('regdepk').value = data.regdep || '';
                                                                    document.getElementById('fittowork').value = data.fittowork || '';
                                                                    document.getElementById('job').value = data.job || '';
                                                                    document.getElementById('training').value = data.training || '';

                                                                } else {
                                                                    console.log('No data found for the provided CNIC.');
                                                                }
                                                            }
                                                        };

                                                        xhr.send();
                                                    }
                                                }
                                            </script>
                                            @endsection

                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>









</x-app-layout>