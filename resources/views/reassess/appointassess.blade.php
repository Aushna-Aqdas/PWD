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


                            {{--  jquery datapicker specific code --}}
                            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
                            <link href="http://code.jquery.com/ui/1.9.2/themes/smoothness/jquery-ui.css" rel="stylesheet" />
                            <script src="http://code.jquery.com/ui/1.9.2/jquery-ui.js"></script>

                            {{-- NEW: Bootstrap JS + Popper (needed for data-toggle="modal" to work) --}}
                            <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
                            <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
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

                            {{--  end jquery datapicker specific code --}}
                        </head>
                        {{-- <nav aria-label="breadcrumb" class="main-breadcrumb">
          <ol class="breadcrumb">

            <li> <a href="/index"><button class="btn btn-outline-primary">Back</button></a></li>
            <li> <a href="{{ route('dashboard') }}"><button class="btn btn-outline-primary">Home</button></a></li>

          </ol>
        </nav> --}}

                        <body>
                            <div class="container mt-5">
                                <div class="row justify-content-center">
                                    <div class="col-md-8">
                                        <!-- info notes -->
                                        <div style="background: pink; padding-left:5px; border-radius:5px; border: 1px solid black;"
                                            class="mb-2">

                                            <h4 class=""><b>Important Note:</b> </h4>

                                            <div class="">

                                                <p>Please Re-Schedule your Appointment first before going to hospital for
                                                    Medical
                                                    checkup.</p>

                                            </div>

                                        </div>
                                        <!-- end -->
                                        @if (session('status'))
                                            <div class="mb-4 font-medium text-sm text-green-600">
                                                {{ session('status') }}
                                            </div>
                                        @endif
                                        @if (session('msg'))
                                        <div class="mb-4 font-large text-md text-red-600">
                                            {{ session('msg') }}
                                        </div>
                                    @endif
                                        <div class="card">
                                            <div class="card-header"style="background-color:#2d3748;">
                                                <h2 class="text-success text-light">PWD's Re-Schedule Appointment</h2>
                                            </div>
                                            <div class="card-body">
                                                @foreach ($pwdpinfo as $pwdpinfo)
                                                    <form class="form-register" id="form-register"
                                                        action="{{ route('appointment.update', $pwdpinfo->id) }}"
                                                        method="post" enctype="multipart/form-data">
                                                        @csrf
                                                        @method ('patch')
                                                        <table class="table table-bordered">
                                                            <thead>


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
                                                        <input type="hidden" name="pwdpinfos_id"
                                                            value="{{ $pwdpinfo->id }}">
                                                @endforeach
                                                <div class="form-group">
                                                    <label for="aprovince" class="required">Province</label>
                                                    <select class="form-control" id="aprovince" name="aprovince">

                                                        @foreach (App\Models\Province::all() as $key => $value)
                                                            @if ($value->id == $usrp)
                                                                <option value="{{ $value->id }}">{{ $value->name }}
                                                                </option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                </div>
                                                {{-- NEW: Division --}}
                                                <div class="form-group">
                                                    <label for="adivision" class="required">Select Division</label>
                                                    <select class="form-control" id="adivision" name="adivision">
                                                        @foreach (App\Models\BDivision::where('province_id', $usrp)->get() as $key => $value)
                                                            @if ($value->id == $usrdivision)
                                                                <option value="{{ $value->id }}">{{ $value->name }}
                                                                </option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label for="adistrict" class="required">Select District</label>
                                                    <select class="form-control" id="adistrict" name="adistrict">
                                                        @foreach (App\Models\Bdistrict::where('division_id', $usrdivision)->get() as $key => $value)
                                                            @if ($value->id == $usrd)
                                                                <option value="{{ $value->id }}">{{ $value->name }}
                                                                </option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label for="aboard" class="required">Select Medical Board </label>
                                                    <select class="form-control" id="aboard" name="aboard">
                                                        @foreach (App\Models\Mboard::all() as $key => $value)
                                                            @if ($value->id == $usrb)
                                                                <option value="{{ $value->id }}">{{ $value->name }}
                                                                </option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label for="adate">Appointment date:</label>
                                                    <select class="form-control" id="dateid" name="dateid">
                                                        @forelse ($date as $key => $value)
                                                            <option value="{{ $value->id }}">
                                                                {{ $value->start_datetime }} </option>
                                                        @empty
                                                            <option value="">New appointment dates are not available
                                                            </option>
                                                        @endforelse
                                                    </select>

                                                    <div>
                                                        <!-- <button type="submit" class="btn btn-success" style="margin-top:10px">save data</button>									 -->

                                                        <button type="submit" onclick="showDiv()"
                                                            class="button submit btn btn-success" style="margin-top:10px">
                                                            <span class="btn-txt">{{ __('Submit') }}</span></button>

                                                        {{-- NEW: Change Board button --}}
                                                        <button type="button" class="btn btn-warning"
                                                            style="margin-top:10px" data-toggle="modal"
                                                            data-target="#changeBoardModal">
                                                            Change Board
                                                        </button>

                                                        {{-- NEW: Change District button --}}
                                                        <button type="button" class="btn btn-info"
                                                            style="margin-top:10px" data-toggle="modal"
                                                            data-target="#changeDistrictModal">
                                                            Change District
                                                        </button>

                                                    </div>
                                                    <div id="welcomeDiv" style="display:none;" class="answer_list"> Kindly
                                                        do not refresh the page and not click on any button</div>
                                                </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- NEW: Change Board Modal --}}
                            <div class="modal fade" id="changeBoardModal" tabindex="-1" role="dialog"
                                aria-labelledby="changeBoardModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <form id="changeBoardForm"
                                        action="{{ route('appointment.changeBoard', $usrAppointmentId ?? $pwdpinfo->id) }}"
                                        method="post">
                                        @csrf
                                        <div class="modal-content">
                                            <div class="modal-header" style="background-color:#2d3748;">
                                                <h5 class="modal-title text-light" id="changeBoardModalLabel">Change Board
                                                </h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true" style="color:#fff;">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="text-muted">District remains unchanged. Please select the new
                                                    board.</p>
                                                <div class="form-group">
                                                    <label class="required">New Board</label>
                                                    <select class="form-control" name="new_board_id" required>
                                                        <option value="">Select Medical Board</option>
                                                        @foreach (App\Models\Mboard::where('bdistrict_id', $usrd)->get() as $key => $value)
                                                            <option value="{{ $value->id }}">{{ $value->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label>Remarks (optional)</label>
                                                    <textarea class="form-control" name="remarks" rows="2"></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-success">Confirm Change</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            {{-- NEW: Change District Modal --}}
                            <div class="modal fade" id="changeDistrictModal" tabindex="-1" role="dialog"
                                aria-labelledby="changeDistrictModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <form id="changeDistrictForm"
                                        action="{{ route('appointment.changeDistrict', $usrAppointmentId ?? $pwdpinfo->id) }}"
                                        method="post">
                                        @csrf
                                        <div class="modal-content">
                                            <div class="modal-header" style="background-color:#2d3748;">
                                                <h5 class="modal-title text-light" id="changeDistrictModalLabel">Change
                                                    District</h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true" style="color:#fff;">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                {{-- NEW: Division select drives the district list below --}}
                                                <div class="form-group">
                                                    <label class="required">New Division</label>
                                                    <select class="form-control" id="cdDivision" name="new_division_id"
                                                        required>
                                                        <option value="">Select Division</option>
                                                        @foreach (App\Models\BDivision::where('province_id', $usrp)->get() as $key => $value)
                                                            <option value="{{ $value->id }}">{{ $value->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label class="required">New District</label>
                                                    <select class="form-control" id="cdDistrict" name="new_district_id"
                                                        required>
                                                        <option value="">Select Division First</option>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label class="required">New Board</label>
                                                    <select class="form-control" id="cdBoard" name="new_board_id"
                                                        required>
                                                        <option value="">Select District First</option>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label>Remarks (optional)</label>
                                                    <textarea class="form-control" name="remarks" rows="2"></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-success">Confirm Change</button>
                                            </div>
                                        </div>
                                    </form>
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
                                $(document).ready(function() {
                                    // NEW: province -> division (was province -> district)
                                    $('#aprovince').on('change', function() {
                                        var province_id = this.value;
                                        $("#adivision").html('');
                                        $.ajax({
                                            url: "{{ url('get-divisions-by-province') }}",
                                            type: "POST",
                                            data: {
                                                province_id: province_id,
                                                _token: '{{ csrf_token() }}'
                                            },
                                            dataType: 'json',
                                            success: function(result) {
                                                $('#adivision').html('<option value="">Select Division</option>');
                                                $.each(result.divisions, function(key, value) {
                                                    $("#adivision").append('<option value="' + value.id + '">' +
                                                        value.name + '</option>');
                                                });
                                                $('#adistrict').html('<option value="">Select Division First</option>');
                                                $('#aboard').html('<option value="">Select District First</option>');
                                                $('#adate').html('<option value="">Select board First</option>');
                                            }
                                        });
                                    });

                                    // NEW: division -> district
                                    $('#adivision').on('change', function() {
                                        var division_id = this.value;
                                        $("#adistrict").html('');
                                        $.ajax({
                                            url: "{{ url('get-bdistricts-by-division') }}",
                                            type: "POST",
                                            data: {
                                                division_id: division_id,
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


                                    $('#aboard').on('change', function() {
                                        var mboard_id = this.value;
                                        $("#adate").html('');
                                        $.ajax({
                                            url: "{{ url('get-adates-by-aboard') }}",
                                            type: "POST",
                                            data: {
                                                mboard_id: mboard_id,
                                                _token: '{{ csrf_token() }}'
                                            },
                                            dataType: 'json',
                                            success: function(result) {
                                                $('#adate').html('<option value="">Select date</option>');
                                                let i = 1;
                                                var x = "Board";
                                                $.each(result.adates, function(key, value) {

                                                    if (regdate < '2021-10-01') {
                                                        if (value.boardnum == 'Board 0') {
                                                            $("#adate").append('<option value="' + value.name +
                                                                '">' + value.boardnum + '</option>');
                                                        }
                                                    }
                                                    if (regdate > '2021-10-01') {
                                                        if (value.boardnum != 'Board 0') {
                                                            $("#adate").append('<option value="' + value.name +
                                                                '">' + value.boardnum + '</option>');
                                                        }


                                                    }
                                                    i++;
                                                });
                                            }
                                        });
                                    });

                                });
                            </script>

                            {{-- NEW: script for Change District modal division -> district -> board cascading --}}
                            <script>
                                $(document).ready(function() {
                                    $('#cdDivision').on('change', function() {
                                        var division_id = this.value;
                                        $("#cdDistrict").html('<option value="">Loading...</option>');
                                        $("#cdBoard").html('<option value="">Select District First</option>');
                                        $.ajax({
                                            url: "{{ url('get-bdistricts-by-division') }}",
                                            type: "POST",
                                            data: {
                                                division_id: division_id,
                                                _token: '{{ csrf_token() }}'
                                            },
                                            dataType: 'json',
                                            success: function(result) {
                                                $('#cdDistrict').html('<option value="">Select District</option>');
                                                $.each(result.bdistricts, function(key, value) {
                                                    $("#cdDistrict").append('<option value="' + value.id + '">' +
                                                        value.name + '</option>');
                                                });
                                            },
                                            error: function() {
                                                $('#cdDistrict').html('<option value="">Could not load districts</option>');
                                            }
                                        });
                                    });

                                    $('#cdDistrict').on('change', function() {
                                        var bdistrict_id = this.value;
                                        $("#cdBoard").html('<option value="">Loading...</option>');
                                        $.ajax({
                                            url: "{{ url('get-mboards-by-bdistrict') }}",
                                            type: "POST",
                                            data: {
                                                bdistrict_id: bdistrict_id,
                                                _token: '{{ csrf_token() }}'
                                            },
                                            dataType: 'json',
                                            success: function(result) {
                                                $('#cdBoard').html('<option value="">Select Medical Board</option>');
                                                $.each(result.mboards, function(key, value) {
                                                    $("#cdBoard").append('<option value="' + value.id + '">' +
                                                        value.name + '</option>');
                                                });
                                            },
                                            error: function() {
                                                $('#cdBoard').html('<option value="">Could not load boards</option>');
                                            }
                                        });
                                    });
                                });
                            </script>

                            {{--  jquery script for date picking --}}

                            <script>
                                document.getElementById("dateid").addEventListener("change", myFunction);

                                function myFunction() {
                                    var x = document.getElementById("dateid").value;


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
                        </body>
                    @endsection
                </div>

            </div>
        </div>




</x-app-layout>