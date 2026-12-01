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
                            <title>Appointment</title>
                            {{-- Code for asterisk --}}
                            <style>
                                .required:after {
                                    content: " *";
                                    color: red;
                                }
                            </style>
                            {{-- end --}}
                            <meta charset="utf-8">
                            <meta name="csrf-token" content="content">
                            <meta name="viewport" content="width=device-width, initial-scale=1">
                            <meta name="csrf-token" content="{{ csrf_token() }}">
                            <title>Appointment Booking</title>
                            <link rel="stylesheet"
                                href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">


                            {{-- jquery datapicker specific code --}}
                            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
                            <link href="http://code.jquery.com/ui/1.9.2/themes/smoothness/jquery-ui.css" rel="stylesheet" />
                            <script src="http://code.jquery.com/jquery-1.8.3.min.js"></script>
                            <script src="http://code.jquery.com/ui/1.9.2/jquery-ui.js"></script>

                            {{-- end jquery datapicker specific code --}}
                        </head>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif


                        <body>
                            <div class="container mt-5">
                                <div class="row justify-content-center">
                                    <div class="col-md-8">
                                        <!-- info notes -->
                                        <div style="background: pink; padding-left:5px; border-radius:5px; border: 1px solid black;"
                                            class="mb-2">

                                            <h4 class=""><b>Important Note:</b> </h4>

                                            <div class="">

                                                <p>Please book your Appointment first before going to hospital for Medical
                                                    checkup.</p>

                                            </div>

                                        </div>
                                        <!-- end -->
                                        @if (session('status'))
                                            <div class="mb-4 font-medium text-sm text-green-600">
                                                {{ session('status') }}
                                            </div>
                                        @endif


                                        <div class="card">
                                            <div class="card-header" style="background-color:#2d3748;">
                                                <h2 class="text-success text-light">PWD's Appointment Booking </h2>
                                            </div>
                                            <div class="card-body">
                                                <form class="form-register" id="form-register"
                                                    action="{{ route('appointment.store') }}" method="post"
                                                    enctype="multipart/form-data">
                                                    @csrf

                                                    <table class="table table-bordered">
                                                        <thead>
                                                            @foreach ($pwdpinfo as $pwdpinfo)
                                                                <tr>
                                                                    <th scope="col">Full Name: </th>
                                                                    <td>{{ $pwdpinfo->firstname }} {{ $pwdpinfo->lastname }}
                                                                    </td>
                                                                    <th scope="col">{{ $pwdpinfo->relationship }}</th>
                                                                    <td>{{ $pwdpinfo->father_spouse_name }}</td>
                                                                </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>

                                                                <th>Gender:</th>
                                                                <td>{{ $pwdpinfo->gender }}</td>
                                                                <th>CNIC:</th>
                                                                <td>{{ $pwdpinfo->cnic }}</td>
                                                            </tr>
                                                            <tr>

                                                                <th>Age Group:</th>
                                                                <td>{{ $pwdpinfo->agegroup }}</td>
                                                                <th>Type of Disability:</th>

                                                                @foreach (App\Models\Mso_type::all() as $key => $typeofd)
                                                                    @if ($pwdpinfo->typeofd == $typeofd->id)
                                                                        <td> {{ $typeofd->name }}</td>
                                                                        <?php $ty = $pwdpinfo->typeofd; ?>
                                                                    @endif
                                                                @endforeach
                                                            </tr>
                                                            <tr>

                                                                <th>Cause of Disability:</th>
                                                                @foreach ($causeofds as $causeofd)
                                                                    @if ($pwdpinfo->causeofd == $causeofd->id)
                                                                        <td>{{ $causeofd->name }}</td>
                                                                    @endif
                                                                @endforeach
                                                                <th>Phone no:</th>
                                                                <td colspan="3">{{ $pwdpinfo->phone }}</td>
                                                            </tr>

                                                        </tbody>
                                                    </table>
                                                    @if ($errors->any())
                                                        <h4>{{ $errors->first() }}</h4>
                                                    @endif
                                                    <input type="hidden" name="pwdpinfos_id" value="{{ $pwdpinfo->id }}">
                                                    @endforeach
                                                    @if (auth()->user()->hasRole('serviceprovider'))
                                                        @php
                                                            $user_id = DB::table('pwdpinfos')
                                                                ->where('id', $pwdpinfo->id)
                                                                ->first();
                                                            $user_id = $user_id->user_id;
                                                            $user = DB::table('users')->where('id', $user_id)->first();
                                                        @endphp
                                                        <div class="form-group">
                                                            <label for="aprovince" class="required">Province</label>
                                                            <select class="form-control" id="aprovince" name="aprovince">
                                                                @foreach (App\Models\Province::all() as $key => $value)
                                                                    @if ($value->id == $user->province)
                                                                        <option value="{{ $value->id }}" selected>
                                                                            {{ $value->name }}
                                                                        </option>
                                                                    @endif
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="adistrict" class="required">Select District</label>
                                                            <select class="form-control" name="adistrict">
                                                                @foreach (App\Models\Bdistrict::all() as $key => $value)
                                                                    @if ($value->id == $user->district)
                                                                        <option value="{{ $value->id }}" selected>
                                                                            {{ $value->name }}
                                                                        </option>
                                                                    @endif
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="aboard" class="required">Select Medical Board
                                                            </label>
                                                            <select class="form-control" id="aboard" name="aboard"
                                                                required>
                                                                @foreach (App\Models\Mboard::all() as $key => $value)
                                                                    @if ($value->id == $user->board)
                                                                        <option value="{{ $value->id }}" selected>
                                                                            {{ $value->name }}
                                                                        </option>
                                                                    @endif
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        {{-- <div class="form-group">
                                                    <label for="adistrict" class="required">District</label>
                                                    <input type="text" class="form-control" name="adistrict" id="adistrict" 
                                                           value="{{ App\Models\Bdistrict::find($user->district)->name }}" readonly>
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label for="aboard" class="required">Medical Board</label>
                                                    <input type="text" class="form-control" name="aboard" id="aboard" 
                                                           value="{{ App\Models\Mboard::find($user->board)->name }}" readonly>
                                                </div> --}}

                                                        <div class="form-group">
                                                            <label for="adate">Appointment in:</label>
                                                            <select class="form-control" name="adate" id="adate">
                                                            </select>
                                                            <script>
                                                                $(document).ready(function() {
                                                                    var mboard_id = {{ $user->board }};
                                                                    var regdate = <?php print_r(json_encode($reg)); ?>;
                                                                    var typeofd = <?php print_r(json_encode($type)); ?>;

                                                                    $("#adate").html('');
                                                                    $.ajax({
                                                                        url: "{{ url('get-ddates-by-aboard') }}",
                                                                        type: "POST",
                                                                        data: {
                                                                            mboard_id: mboard_id,
                                                                            typeofd: typeofd,
                                                                            reg: regdate,
                                                                            _token: '{{ csrf_token() }}'
                                                                        },
                                                                        dataType: 'json',
                                                                        success: function(result) {
                                                                            if (result.ddates.length == 0) {
                                                                                $('#adate').html(
                                                                                    '<option  selected style="color :white:background-color: #f54e42;" value="">New appointment dates are not available</option>'
                                                                                );
                                                                                alert(
                                                                                    'Note:All available dates at the selected DAB/TAB are booked and have reached their limits. Please wait for new available dates to book an appointment.'
                                                                                );

                                                                            } else {

                                                                                $('#adate').html('<option value="">Select date</option>');
                                                                                $.each(result.ddates, function(key, value) {
                                                                                    $("#adate").append('<option value="' + value.id + '">' +
                                                                                        value.start_datetime + '</option>');
                                                                                });
                                                                            }
                                                                        }
                                                                    });
                                                                });
                                                            </script>
                                                            <p id="demo" hidden></p>
                                                            <div class="text-center">
                                                                <button type="submit" id="appointmentsubmit"
                                                                    onclick="showDiv()"
                                                                    class="button submit btn btn-success"
                                                                    style="margin-top:10px;">
                                                                    <span
                                                                        class="btn-txt">{{ __('Submit') }}</span></button>
                                                            </div>
                                                            <div id="welcomeDiv" style="display:none;" class="answer_list">
                                                                Kindly do not refresh the page and not click on any button
                                                            </div>

                                                        </div>
                                                    @else
                                                        <div class="form-group">
                                                            <label for="aprovince" class="required">Province</label>
                                                            <select class="form-control" id="aprovince" name="aprovince">
                                                                @foreach (App\Models\Province::all() as $key => $value)
                                                                    @if ($value->id == auth()->user()->province)
                                                                        <option value="{{ $value->id }}" selected>
                                                                            {{ $value->name }}
                                                                        </option>
                                                                    @endif
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="adistrict" class="required">Select District</label>
                                                            <select class="form-control" name="adistrict">
                                                                @foreach (App\Models\Bdistrict::all() as $key => $value)
                                                                    @if ($value->id == auth()->user()->district)
                                                                        <option value="{{ $value->id }}" selected>
                                                                            {{ $value->name }}
                                                                        </option>
                                                                    @endif
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="aboard" class="required">Select Medical Board
                                                            </label>
                                                            <select class="form-control" id="aboard" name="aboard"
                                                                required>
                                                                @foreach (App\Models\Mboard::all() as $key => $value)
                                                                    @if ($value->id == auth()->user()->board)
                                                                        <option value="{{ $value->id }}" selected>
                                                                            {{ $value->name }}
                                                                        </option>
                                                                    @endif
                                                                @endforeach
                                                            </select>
                                                        </div>


                                                        <div class="form-group">
                                                            <label for="adate">Appointment in:</label>
                                                            <select class="form-control" id="adate" name="adate">
                                                            </select>
                                                            <p id="demo" hidden></p>
                                                            <div class="text-center">
                                                                <button type="submit" onclick="showDiv()"
                                                                    class="button submit btn btn-success"
                                                                    style="margin-top:10px;">
                                                                    <i class="czi-user mr-2 ml-n1"></i>
                                                                    <span
                                                                        class="btn-txt">{{ __('Submit') }}</span></button>



                                                            </div>
                                                            <div id="welcomeDiv" style="display:none;"
                                                                class="answer_list">
                                                                Kindly do not refresh the page and not click on any button
                                                            </div>


                                                        </div>
                                                    @endif

                                            </div>
                                        </div>
                                        </form>
                                        <hr class="">
                                        <div class="">
                                            <p>
                                                <b>
                                                    Note:
                                                </b>
                                                If you're facing any issue regarding Booking
                                                Appointment, Kindly do Complaint from here:
                                            </p>
                                            <div class="text-center modal_parent">
                                                <button type="button"
                                                    class="modal_open_button btn btn-primary">Complaint</button>
                                                <div class="modal">
                                                    <div class="modal-content">
                                                        <span class="close">
                                                            &times;
                                                        </span>
                                                        <p>
                                                        <div class="card">
                                                            <h2>Appointment Complaint Form</h2>
                                                            <form class="" action="/complaintStore" method="POST"
                                                                enctype="multipart/form-data">
                                                                @csrf
                                                                <input type="hidden" name="category" value="2">
                                                                <input type="hidden" name="subcategory" value="1">
                                                                <input type="hidden" name="complaint_audio"
                                                                    value="">
                                                                <input type="hidden" name="complain_pic" value="">
                                                                <input type="hidden" name="complaint_video"
                                                                    value="">
                                                                <div class="row">
                                                                    <div class="col-md-4 my-3">
                                                                        <label for="colFormLabelLg"
                                                                            class="col-form-label font-weight-bold"
                                                                            id="textLable">District<span
                                                                                style="color: red;">*</span>
                                                                            :</label>
                                                                    </div>
                                                                    <div class="col-md-8 my-3">
                                                                        <select class="form-control" id="districts"
                                                                            name="districts" required>
                                                                            <option value="">
                                                                                Select District</option>
                                                                            @foreach ($districts as $value)
                                                                                <option value="{{ $value->id }}">
                                                                                    {{ $value->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-4 my-3">
                                                                        <label for="colFormLabelLg"
                                                                            class="col-form-label font-weight-bold"
                                                                            id="textLable">CNIC<span
                                                                                style="color: red;">*</span>
                                                                            :</label>
                                                                    </div>
                                                                    <div class="col-md-8 my-3">
                                                                        <input type="number" class="form-control"
                                                                            id="colFormLabelLg" placeholder=""
                                                                            value="{{ $pwdpinfo->cnic }}" name="cnic"
                                                                            readonly>
                                                                    </div>

                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-4 my-3">
                                                                        <label for="colFormLabelLg"
                                                                            class="col-form-label font-weight-bold"
                                                                            id="textLable">Contact
                                                                            Number<span
                                                                                style="color: red;">*</span>:</label>
                                                                    </div>
                                                                    <div class="col-md-8 my-3">
                                                                        <input type="number" class="form-control"
                                                                            id="colFormLabelLg" placeholder=""
                                                                            name="phoneno" required>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-4 my-3">
                                                                        <label for="colFormLabelLg"
                                                                            class="col-form-label font-weight-bold"
                                                                            id="textLable">Complaint
                                                                            Details (max
                                                                            2000 words)<span style="color: red;">*</span>
                                                                            :</label>
                                                                    </div>
                                                                    <div class="col-md-8 my-3">
                                                                        <textarea class="form-control" id="colFormLabelLg" rows="5" name="complaint_details" maxlength="2000"
                                                                            style="padding:5px;" required></textarea>
                                                                    </div>
                                                                </div>

                                                                <div class="row mb-5">

                                                                    <div class="col-md-12 ">
                                                                        <div class="text-center m-5">
                                                                            <button type="submit" style=""
                                                                                name="submit"
                                                                                class="btn btn-lg btn-primary">SUBMIT</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                        </p>
                                                    </div>
                                                </div>
                                                <style>
                                                    /* The Modal (background) */
                                                    .modal {
                                                        display: none;
                                                        /* Hidden by default */
                                                        position: fixed;
                                                        /* Stay in place */
                                                        z-index: 1;
                                                        /* Sit on top */
                                                        left: 0;
                                                        top: 0;
                                                        width: 100%;
                                                        /* Full width */
                                                        height: 100%;
                                                        /* Full height */
                                                        overflow: auto;
                                                        /* Enable scroll if needed */
                                                        background-color: rgb(0, 0, 0);
                                                        /* Fallback color */
                                                        background-color: rgba(0, 0, 0, 0.4);
                                                        /* Black w/ opacity */
                                                    }

                                                    /* Modal Content/Box */
                                                    .modal-content {
                                                        background-color: #fefefe;
                                                        margin: 15% auto;
                                                        /* 15% from the top and centered */
                                                        padding: 20px;
                                                        border: 1px solid #888;
                                                        width: 80%;
                                                        /* Could be more or less, depending on screen size */
                                                    }

                                                    /* The Close Button */
                                                    .close {
                                                        color: #aaa;
                                                        float: right;
                                                        font-size: 28px;
                                                        font-weight: bold;
                                                    }

                                                    .close:hover,
                                                    .close:focus {
                                                        color: black;
                                                        text-decoration: none;
                                                        cursor: pointer;
                                                    }
                                                </style>
                                                <script>
                                                    var btns = document.querySelectorAll(".modal_open_button");
                                                    for (let b of btns) {
                                                        b.onclick = () => {
                                                            let modal = b.parentElement.querySelector(".modal")
                                                            let span = modal.querySelector(".close");
                                                            modal.style.display = "block";

                                                            span.onclick = () => {
                                                                modal.style.display = "none";
                                                            }

                                                            window.onclick = (event) => {
                                                                if (event.target == modal) {
                                                                    modal.style.display = "none";
                                                                }
                                                            }
                                                        }
                                                    }
                                                </script>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>


                            {{-- script for province --}}
                            <script>
                                $(document).ready(function() {
                                    $("#form-register").submit(function() {
                                        $(".result").text("");
                                        $(".loading-icon").removeClass("hide");
                                        $(".submit").attr("disabled", true);
                                        $(".btn-txt").text("Processing ... ");
                                    });
                                });

                                function showDiv() {
                                    document.getElementById('welcomeDiv').style.display = "block";

                                }
                            </script>
                            <script>
                                var regdate = <?php print_r(json_encode($reg)); ?>;
                                var typeofd = <?php print_r(json_encode($type)); ?>;
                                $(document).ready(function() {
                                    $('#aprovince').on('change', function() {
                                        var province_id = this.value;
                                        $("#adistrict").html('');
                                        $.ajax({
                                            url: "{{ url('get-bdistricts-by-province') }}",
                                            type: "POST",
                                            data: {
                                                province_id: province_id,
                                                _token: '{{ csrf_token() }}'
                                            },
                                            dataType: 'json',
                                            success: function(result) {
                                                $('#adistrict').html('<option value="">Select District</option>');
                                                $.each(result.bdistricts, function(key, value) {
                                                    $("#adistrict").append('<option value="' + value.id + '">' +
                                                        value.name + '</option>');
                                                });
                                                $('#aboard').html('<option value="">Select District First</option>');
                                                $('#adate').html('<option value="">Select board First</option>');
                                            }
                                        });
                                    });
                                    $('#adistrict').on('change', function() {
                                        var bdistrict_id = this.value;
                                        $("#aboard").html('');
                                        $.ajax({
                                            url: "{{ url('get-mboards-by-bdistrict') }}",
                                            type: "POST",
                                            data: {
                                                bdistrict_id: bdistrict_id,
                                                _token: '{{ csrf_token() }}'
                                            },
                                            dataType: 'json',
                                            success: function(result) {
                                                $('#aboard').html('<option value="">Select Medical Board</option>');
                                                $.each(result.mboards, function(key, value) {
                                                    $("#aboard").append('<option value="' + value.id + '">' +
                                                        value.name + '</option>');
                                                });
                                            }
                                        });
                                    });

                                    $(document).ready(function() {
                                        var mboard_id = $('#aboard').val(); // Get the current value of the aboard element
                                        console.log(mboard_id);

                                        if (mboard_id) {
                                            $("#adate").html(''); // Clear existing options
                                            $.ajax({
                                                url: "{{ url('get-ddates-by-aboard') }}",
                                                type: "POST",
                                                data: {
                                                    mboard_id: mboard_id,
                                                    typeofd: typeofd,
                                                    reg: regdate,
                                                    _token: '{{ csrf_token() }}'
                                                },
                                                dataType: 'json',
                                                success: function(result) {
                                                    console.log('result', result);

                                                    if (result.ddates.length == 0) {
                                                        $('#adate').html(
                                                            '<option selected style="color: white; background-color: #f54e42;" value="">New appointment dates are not available</option>'
                                                        );
                                                        alert(
                                                            'Note: All available dates at the selected DAB/TAB are booked and have reached their limits. Please wait for new available dates to book an appointment.'
                                                        );
                                                    } else {
                                                        $('#adate').html('<option value="">Select date</option>');
                                                        $.each(result.ddates, function(key, value) {
                                                            $("#adate").append('<option value="' + value.id +
                                                                '">' +
                                                                value.start_datetime + '</option>');
                                                        });
                                                    }
                                                }
                                            });
                                        }
                                    });


                                });
                            </script>


                            {{-- jquery script for date picking --}}

                            <script>
                                document.getElementById("adate").addEventListener("change", myFunction);

                                function myFunction() {
                                    var x = document.getElementById("adate").value;

                                    var temp = new Array();
                                    temp = x.split(',');
                                    document.getElementById("demo").innerHTML = temp;
                                    $('.ddlASN').html($.map(x.split(','), function(item) {
                                        return $('<option></option>').val(item).html(item)[0].outerHTML
                                    }).join(''));


                                    // $('input').datepicker({
                                    //     beforeShowDay: function(date){
                                    //         var string = jQuery.datepicker.formatDate('mm/dd/yyyy hh:mm A', date);
                                    //         return [ temp.indexOf(string) != -1 ]
                                    //     }
                                    // });
                                }
                            </script>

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

                        </body>
                    @endsection
                </div>

            </div>
        </div>

</x-app-layout>
