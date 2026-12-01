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
                            <title>Assessment Report</title>
                            {{-- Code for asterisk --}}
                            <style>
                                .required:after {
                                    content: " *";
                                    color: red;
                                }
                            </style>
                            {{-- end --}}

                            {{-- code for verification radio text box --}}
                            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
                            <script>
                                $(document).ready(function() {
                                    $("input[type='radio']").change(function() {
                                        if ($(this).val() == "CNo") {
                                            $("#reasoncmdhq").show();

                                        } else {
                                            $("#reasoncmdhq").hide();

                                        }
                                    });
                                });
                            </script>

                            <script>
                                $(document).ready(function() {
                                    $("input[type='radio']").change(function() {
                                        if ($(this).val() == "VNo") {
                                            $("#reasonvocationalm").show();
                                        } else {
                                            $("#reasonvocationalm").hide();
                                        }
                                    });
                                });
                            </script>
                            <script>
                                $(document).ready(function() {
                                    $("input[type='radio']").change(function() {
                                        if ($(this).val() == "TNo") {
                                            $("#reasontechnicalm").show();
                                        } else {
                                            $("#reasontechnicalm").hide();
                                        }
                                    });
                                });
                            </script>
                            <script>
                                $(document).ready(function() {
                                    $("input[type='radio']").change(function() {
                                        if ($(this).val() == "SNo") {
                                            $("#reasonswofficer").show();
                                        } else {
                                            $("#reasonswofficer").hide();
                                        }
                                    });
                                });
                            </script>
                            {{-- end --}}




                            <meta charset="utf-8">
                            <meta name="csrf-token" content="content">
                            <meta name="viewport" content="width=device-width, initial-scale=1">
                            <meta name="csrf-token" content="{{ csrf_token() }}">

                            <link rel="stylesheet"
                                href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">


                            {{--  jquery datapicker specific code --}}
                            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
                            <link href="http://code.jquery.com/ui/1.9.2/themes/smoothness/jquery-ui.css" rel="stylesheet" />
                            <script src="http://code.jquery.com/jquery-1.8.3.min.js"></script>
                            <script src="http://code.jquery.com/ui/1.9.2/jquery-ui.js"></script>

                            {{--  end jquery datapicker specific code --}}
                        </head>
                        <nav aria-label="breadcrumb" class="main-breadcrumb">
                            <ol class="breadcrumb">

                                <li> <a href="/index"><button class="btn btn-outline-primary">Back</button></a></li>
                                <li> <a href="{{ route('dashboard') }}"><button
                                            class="btn btn-outline-primary">Home</button></a></li>

                            </ol>
                        </nav>

                        <body>
                            <div class="container mt-5">
                                <div class="row justify-content-center">
                                    <div class="col-md-8">
                                        <div class="card">
                                            <div class="card-header"style="background-color:#2d3748;">
                                                <h2 class="text-success text-light">Assessment Report</h2>
                                            </div>
                                            <div class="card-body">
                                                <form class="form-register" id="form-register"
                                                    action="{{ route('assessmentreport.store') }}" method="post"
                                                    enctype="multipart/form-data">
                                                    @csrf

                                                    <table class="table table-bordered">
                                                        <thead>
                                                            <tr>
                                                                @forelse($pwdpinfos as $pwdpinfo)
                                                                    <th scope="col">Full Name: </th>
                                                                    <td>{{ $pwdpinfo->firstname }} {{ $pwdpinfo->lastname }}
                                                                    </td>
                                                                    <th scope="col">{{ $pwdpinfo->relationship }}</th>
                                                                    <td>{{ $pwdpinfo->father_spouse_name }}</td>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>

                                                                <th>CNIC:</th>
                                                                <td>{{ $pwdpinfo->cnic }}</td>
                                                                <th>Date of Birth:</th>
                                                                <td>{{ $pwdpinfo->dob }}</td>
                                                            </tr>
                                                            <tr>

                                                                <th>Education Status:</th>
                                                                <td>{{ $pwdpinfo->qualification }}</td>
                                                                <th>Permanent Address:</th>
                                                                <td>{{ $pwdpinfo->paddress }} <br> <b>Phone no:</b>
                                                                    {{ $pwdpinfo->phone }}</td>
                                                            </tr>
                                                            <tr>

                                                                <th>Medical Report:</th>


                                                                {{-- code for multiple selection nature of d --}}


                                                                <td>



                                                                    @foreach ($types as $type)
                                                                        @if ($pwdpinfo->typeofd == $type->id)
                                                                            <br><strong>Type of Disability:</strong>
                                                                            {{ $type->name }}
                                                                        @endif
                                                                    @endforeach
                                                                    @foreach ($causes as $cause)
                                                                        @if ($pwdpinfo->causeofd == $cause->id)
                                                                            <br><strong>Cause of Disability:</strong>
                                                                            {{ $cause->name }}
                                                                        @endif
                                                                    @endforeach
                                                                    @foreach ($natures as $nature)
                                                                        @if ($pwdpinfo->natureofd == $nature->id)
                                                                            <br><strong>Nature of Disability:</strong>
                                                                            {{ $nature->name }}
                                                                        @endif
                                                                    @endforeach



                                                                </td>

                                                                <th>Qualification:</th>

                                                                <td>

                                                                    @foreach ($degreenames as $degreename)
                                                                        @if ($pwdpinfo->degreename == $degreename->id)
                                                                            <br><strong>Degree Name:</strong>
                                                                            {{ $degreename->name }}
                                                                        @endif
                                                                    @endforeach
                                                                    <br>
                                                                    @foreach ($majorsubs as $majorsub)
                                                                        @if ($pwdpinfo->majorsub == $majorsub->id)
                                                                            <br><strong>Major Subject:</strong>
                                                                            {{ $majorsub->name }}
                                                                        @endif
                                                                    @endforeach
                                                                    <br>

                                                                    @foreach ($grades as $grade)
                                                                        @if ($pwdpinfo->grade == $grade->id)
                                                                            <br><strong>Grade:</strong>
                                                                            {{ $grade->name }}
                                                                        @endif
                                                                    @endforeach
                                                                </td>
                                                            </tr>


                                                        </tbody>
                                                    </table>

                                                    <input type="hidden" name="pwdpinfos_id"
                                                        value="{{ $pwdpinfo->pwdpinfos_id }}">
                                                @empty
                                                    <p>No users</p>
                                                    @endforelse



                                                    @if (Route::has('login'))
                                                        @auth

                                                            @if (auth()->user()->hasrole('Medical Board'))
                                                                @if ($tevta == 'No')
                                                                    <input type="hidden" name="technicalm" value="Absent">
                                                                    <input type="hidden" name="technicalmverified"
                                                                        value="Yes">
                                                                @endif
                                                                @if ($labor == 'No')
                                                                    <input type="hidden" name="vocationalm" value="Absent">
                                                                    <input type="hidden" name="vocationalmverified"
                                                                        value="Yes">
                                                                @endif
                                                                @foreach ($pwdpinfos as $pwdpinfo)
                                                                    <div class="form-group">
                                                                        <label for="aprovince" class="required">Medical Board
                                                                            Province</label>
                                                                            <select class="form-control" id="aprovince"
                                                                            name="aprovince">
                                                                            <option value="">Select Province</option>
                                                                            @foreach (App\Models\Province::all() as $key => $value)
                                                                                @if ($pwdpinfo->aprovince == $value->id)
                                                                                    <option
                                                                                        {{ $pwdpinfo->aprovince == $value->id ? 'selected' : '' }}
                                                                                        value="{{ $value->id }}">
                                                                                        {{ $value->name }}</option>
                                                                                @endif
                                                                            @endforeach
                                                                        </select>
                                                                    </div>


                                                                    <input type="hidden" name='id'
                                                                        value="{{ $pwdpinfo->pwdpinfos_id }}">
                                                                    <div class="form-group">
                                                                        <label for="adistrict" class="required">Medical Board
                                                                            District</label>
                                                                            <select class="form-control"
                                                                            {{-- id="adistrict"  name="adistrict" --}}
                                                                            >
                                                                                @foreach (App\Models\Bdistrict::all() as $key => $value)
                                                                                    @if ($pwdpinfo->aprovince == $value->id)
                                                                                        <option
                                                                                            {{ $pwdpinfo->adistrict == $value->id ? 'selected' : '' }}
                                                                                            value="{{ $value->id }}">
                                                                                            {{ $value->name }}</option>
                                                                                    @endif
                                                                                @endforeach
                                                                                <input type="hidden" id="district"
                                                                                    value="{{ $pwdpinfo->adistrict }}">
                                                                            </select>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label for="aboard" class="required">Medical Board
                                                                        </label>
                                                                        <input type="hidden" id="board"
                                                                            value="{{ $pwdpinfo->aboard }}">
                                                                            <select class="form-control"
                                                                            {{-- id="aboard" name="aboard"  --}}
                                                                            >
                                                                            @foreach (App\Models\Mboard::all() as $key => $value)
                                                                            @if ($pwdpinfo->aprovince == $value->id)
                                                                                <option
                                                                                    {{ $pwdpinfo->adistrict == $value->id ? 'selected' : '' }}
                                                                                    value="{{ $value->id }}">
                                                                                    {{ $value->name }}</option>
                                                                            @endif
                                                                            @endforeach
                                                                            </select>
                                                                    </div>
                                                                @endforeach

                                                                @if ($pwdpinfo->typeofd == '10')

                                                                    <div class="form-group">
                                                                        <label for="regdep" class="required">Disabled/Not-Disabled:</label><br>
                                                                        <input type="radio" name="regdep"
                                                                            onclick="selectedRadio()" value="Not Disabled" checked
                                                                            autocomplete="off" id="regdep"> Not Disabled
                                                                    </div>
                                                                    <div>
                                                                        <label class="required">Fit to Work </label>
                                                                    </div>
                                                                    <div class="col-5">
                                                                        <div class="form-check form-check-inline">
                                                                            <input onchange="yesnoCheck(this);"
                                                                                class="form-check-input" name="fittowork"
                                                                                type="radio" id="fittowork"
                                                                                value="Yes"autocomplete="Yes" checked autofocus>
                                                                            <label class="form-check-label"
                                                                                for="Yes">{{ __('Yes') }}</label>
                                                                        </div>
                                                                    </div>
                                                                @else
                                                                    <div class="form-group">
                                                                        <label for="regdep" class="required">Select Any
                                                                            Option</label><br>
                                                                        <input type="radio" name="regdep"
                                                                            onclick="selectedRadio()" value="Disabled" checked
                                                                            autocomplete="off" id="regdep"> Disabled<br>
                                                                        <input type="radio" name="regdep"
                                                                            onclick="selectedRadio()" value="Not Disabled"
                                                                            autocomplete="off" id="regdep"> Not Disabled
                                                                    </div>
                                                                    <div>
                                                                        <label class="required">Fit to Work </label>
                                                                    </div>
                                                                    <div class="col-5">
                                                                        <div class="form-check form-check-inline">
                                                                            <input onchange="yesnoCheck(this);"
                                                                                class="form-check-input" name="fittowork"
                                                                                type="radio" id="fittowork"
                                                                                value="Yes"autocomplete="Yes" autofocus>
                                                                            <label class="form-check-label"
                                                                                for="Yes">{{ __('Yes') }}</label>
                                                                        </div>
                                                                        <div class="form-check form-check-inline">
                                                                            <input
                                                                                onclick="document.getElementById('fitjob'.value = 'N/A')"
                                                                                class="form-check-input"onchange="yesnoCheck(this);"
                                                                                name="fittowork"type="radio" id="fittowork"
                                                                                value="No" autocomplete="No" autofocus>

                                                                            <label
                                                                                class="form-check-label"for="No">{{ __('No') }}</label>
                                                                        </div>
                                                                        @error('fittowork')
                                                                            <span class="invalid-feedback" role="alert">
                                                                                <strong>{{ $message }}</strong>
                                                                            </span>
                                                                        @enderror
                                                                    </div>
                                                                @endif



                                                                <div id="regno" style="display:non">



                                                                    <div class="form-row">

                                                                        <div class="col-4 " style="border:black">
                                                                            <input required type="text"
                                                                                value="{{ $regdt }}" id="dabtab"
                                                                                name="dabtab" style="background:lightgrey"
                                                                                readonly>
                                                                        </div>
                                                                        <div class="col-4">
                                                                            <input required type="text"
                                                                                value=" {{ $regds }} " id="distteh"
                                                                                name="distteh" style="background:lightgrey"
                                                                                readonly>
                                                                        </div>
                                                                    </div>
                                                                    <div class="form-row mt-2">

                                                                        <div class="col-4 ">
                                                                            <input required type="text"
                                                                                value="{{ $regbs }}" id="iboard"
                                                                                name="iboard" style="background:lightgrey"
                                                                                readonly>
                                                                        </div>
                                                                        <div class="col-4 ">
                                                                            <input required type="text"
                                                                                value="{{ $regn }}" id="regn"
                                                                                name="regn" style="background:lightgrey"
                                                                                readonly>
                                                                        </div>

                                                                    </div>

                                                                </div>


                                                                {{-- <div id="ifYes" style="display: none;"> 
        
                                        <div class="inputfield">
                                         
                <div class="form-group">
                  <label for="prosthesis" class="required">Prosthesis (If any Required):</label>
              
                  
                  <input type="text" placeholder="Type Prosthesis" class="form-control" id="prosthesis" name="prosthesis">
                </div>
                  
                <div class="form-group">
                  <label for="equipment" class="required">Protective Equipment (If Any) Recommended Avoid Hazard):</label>
            
                  <input type="text" placeholder="Type Protective Equipment" class="form-control" id="equipment" name="equipment">
                
              </div>
              <div class="form-group">
                <label for="mtreatment" class="required">Medical Treatment (If Any) Recommended:</label>
            
                <input type="text" placeholder="Type Medical Treatment" class="form-control" id="mtreatment" name="mtreatment">
              
            </div>
                  @error('fitjob')
        
                                            <span class="invalid-feedback" role="alert">
        
                                                <strong>{{ $message }}</strong>
        
                                            </span>
        
                                        @enderror
        
                                      </div> 
        
                                    </div>          --}}
                                                            @elseif(auth()->user()->hasrole('Assessment Board'))
                                                                {{-- <div class="form-group">
  <label for="aprovince" class="required">Medical Board Province</label>
  <select class="form-control" id="aprovince" name="aprovince">
  <option value="">Select Province</option>
  @foreach (App\Models\Province::all() as $key => $value)
  <option value="{{ $value->id }}">{{ $value->name }}</option>
                                    @endforeach
  </select>
  </div>
  <div class="form-group">
  <label for="adistrict" class="required">Medical Board District</label>
  <select class="form-control" id="adistrict" name="adistrict">
  </select>
  </div>
  <div class="form-group">
  <label for="aboard" class="required">Medical Board </label>
  <select class="form-control" id="aboard" name="aboard">
  </select>
  </div>
  <div class="form-group">
                        <label for="adate" class="required">Select Assessment Date:</label>
                        
                        <input type="date" placeholder="select date"  class="form-control" class='date' id="adate" name="adate" >
                                             
  </div> --}}
                                                                <div class="form-group">

                                                                    <input type="hidden"
                                                                        placeholder="Type Registration Number" value="PCRDP"
                                                                        class="form-control" id="regnum" name="regnum">

                                                                    <div class="form-group">
                                                                        <label for="adate" class="required">Registration
                                                                            No:</label>

                                                                    </div>

                                                                    {{-- <div class="row" >
      <div class=col-2>
        <p>Registration No:</p>
      </div></div> --}}

                                                                    <div class="row">
                                                                        <div class="col-2">
                                                                            <p>PCRDP</p>

                                                                        </div>
                                                                        <div class="col-2">
                                                                            <select disabled="true" class="form-control"
                                                                                id="regdt" name="regdt">
                                                                                <option disabled="true" value="">Select
                                                                                </option>
                                                                                @foreach (App\Models\Regdt::all() as $key => $value)
                                                                                    <option disabled="true"
                                                                                        value="{{ $value->name }}">
                                                                                        {{ $value->name }}</option>
                                                                                @endforeach
                                                                            </select>
                                                                        </div>

                                                                        <div class="col-2">

                                                                            <select disabled="true" class="form-control"
                                                                                id="regd" name="regd">
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-2">
                                                                            <select disabled="true" class="form-control"
                                                                                id="regb" name="regb">
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-2">
                                                                            <input readonly type="text"
                                                                                placeholder="Type Registration Number"
                                                                                class="form-control" id="regn"
                                                                                name="regn">
                                                                        </div>
                                                                        <div class="col-2">
                                                                            <p>-PB-</p>
                                                                        </div>
                                                                    </div>
                                                                    {{-- comment temporary --}}
                                                                    {{-- <input type="hidden" placeholder="Type Registration Number"  class="form-control" id="regn" name="regn" > --}}
                                                                    {{-- comment temporary --}}

                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="adate" class="required">Select Assessment
                                                                        Date:</label>

                                                                    <input type="date" placeholder="select date"
                                                                        class="form-control" class='date' id="adate"
                                                                        name="adate">

                                                                </div>

                                                                <label style='text-align: center'
                                                                    class="required"><b>Verification Section</b></label>
                                                                <div class="form-group">
                                                                    <label for="swofficer" class="required">Medical Social
                                                                        Officer (co.opt Member):</label>

                                                                    <input type="text" placeholder="Enter Name"
                                                                        class="form-control" id="swofficer" name="swofficer">
                                                                    <div id="radio4">
                                                                        <label for="swofficerverified"
                                                                            class="required">Verified</label>
                                                                        <input type="radio" name="swofficerverified"
                                                                            value="Yes" autocomplete="off">Yes
                                                                        <input type="radio" name="swofficerverified"
                                                                            value="SNo" autocomplete="off">No<br><input
                                                                            style="display:none;" type="text"
                                                                            placeholder="Enter Reason" class="form-control"
                                                                            name="reasonswofficer" id="reasonswofficer" />
                                                                    </div>
                                                                </div>
                                                            @endif

                                                        @endauth
                                                    @endif



                                                    {{-- <div class="form-group">
          <label for="prosthesis">Prosthesis (If any Required):</label>
      
          <input type="text" placeholder="Type Prosthesis" class="form-control" id="prosthesis" name="prosthesis">
        
      </div> --}}

                                                    {{-- <div class="form-group">
        <label for="dtraining">Training (If Any Required), Nature and Duration:</label>

        <input type="text" placeholder="Type Training" class="form-control" id="dtraining" name="dtraining">
      
    </div> --}}
                                                    {{-- <div class="form-group">
      <label for="equipment">Protective Equipment (If Any) Recommended Avoid Hazard):</label>

      <input type="text" placeholder="Type Protective Equipment" class="form-control" id="equipment" name="equipment">
    
  </div>
  <div class="form-group">
    <label for="mtreatment">Medical Treatment (If Any) Recommended:</label>

    <input type="text" placeholder="Type Medical Treatment" class="form-control" id="mtreatment" name="mtreatment">
  
</div> --}}
                                                    {{-- <label style='text-align: center' class="required"><b>Verification Section</b></label>
<div class="form-group">
  <label for="cmdhq" class="required">Medical Superintendent, District Headquarters Hospital, Chairman of the Board :</label>

  <input type="text" placeholder="Enter Name" class="form-control" id="cmdhq" name="cmdhq" >
  
    <div id="radio1">
      <label for="cmdhqverified" class="required">Verified</label>
      <input type="radio" name="cmdhqverified" value="Yes"  autocomplete="off" >Yes
        <input type="radio" name="cmdhqverified" value="CNo" autocomplete="off"  >No<br><input style="display:none;" type="text" placeholder="Enter Reason" class="form-control" name="reasoncmdhq" id="reasoncmdhq" />
    </div>
  
</div>
<div class="form-group">
  <label for="vocationalm" class="required">Vocational Guidance Officer/Lecturer in Applied Psychology (Member):</label>

  <input type="text" placeholder="Enter Name" class="form-control" id="vocationalm" name="vocationalm">
  <div id="radio2">
    <label for="vocationalmverified" class="required">Verified</label>
    <input type="radio" name="vocationalmverified" value="Yes"  autocomplete="off" >Yes
      <input type="radio" name="vocationalmverified" value="VNo" autocomplete="off"  >No<br><input style="display:none;" type="text"  placeholder="Enter Reason" class="form-control" name="reasonvocationalm" id="reasonvocationalm" />
  </div>
</div>
<div class="form-group">
  <label for="technicalm" class="required">Representative of Technical Training Wing of Directorate of Manpower And Training (Mamber):</label>

  <input type="text" placeholder="Enter Name" class="form-control" id="technicalm" name="technicalm">
  <div id="radio3">
    <label for="technicalmverified" class="required">Verified</label>
    <input type="radio" name="technicalmverified" value="Yes"  autocomplete="off" >Yes
      <input type="radio" name="technicalmverified" value="TNo" autocomplete="off"  >No<br><input style="display:none;" type="text" placeholder="Enter Reason" class="form-control"  name="reasontechnicalm" id="reasontechnicalm" />
  </div>
</div>
<div class="form-group">
  <label for="swofficer" class="required">District Officer Social Welfare(Secretary Member):</label>

  <input type="text" placeholder="Enter Name" class="form-control" id="swofficer" name="swofficer">
  <div id="radio4">
    <label for="swofficerverified" class="required">Verified</label>
    <input type="radio" name="swofficerverified" value="Yes" autocomplete="off" >Yes
      <input type="radio" name="swofficerverified" value="SNo" autocomplete="off"  >No<br><input style="display:none;" type="text"  placeholder="Enter Reason" class="form-control" name="reasonswofficer" id="reasonswofficer" />
  </div>
</div> --}}

                                                    <div> <button type="submit" class="btn btn-success"
                                                            style="margin-top:10px">save data</button> </div>

                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    </div>
                    {{-- script for fit to job --}}
                    <script>
                        function selectedRadio() {
                            var radioButtonValue = document.querySelector('input[name="regdep"]:checked').value;
                            if (radioButtonValue == "Not Disabled") {
                                $("#regn").hide();
                                $("#iboard").hide();
                                $("#dabtab").hide();
                                $("#distteh").hide();

                            } else {
                                $("#regn").show();
                                $("#iboard").show();
                                $("#distteh").show();
                                $("#dabtab").show();
                            }
                        };
                    </script>
                    <script>
                        function yesnoCheck(that) {

                            if (that.value == "Yes") {

                                //alert("check");

                                document.getElementById("ifYes").style.display = "block";

                            } else {

                                document.getElementById("fitjob").value == "";

                                document.getElementById("ifYes").style.display = "none";

                            }

                        }
                    </script>
                    <script>
                        $(document).ready(function() {
                            var province_id = $('#aprovince').val();
                            var bdistrict_id = $('#district').val();
                            var board = $('#board').val();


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
                                        if (bdistrict_id == value.id) {

                                            $("#adistrict").append('<option  selected  value="' + value.id +
                                                '">' + value.name + '</option>');
                                        } else {

                                            $("#adistrict").append('<option  value="' + value.id + '">' + value
                                                .name + '</option>');
                                        }
                                    });

                                }
                            });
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
                                        if (board == value.id) {

                                            $("#aboard").append('<option selected value="' + value.id + '">' +
                                                value.name + '</option>');
                                        } else {

                                            $("#aboard").append('<option  value="' + value.id + '">' + value
                                                .name + '</option>');
                                        }
                                    });
                                }
                            });

                        });
                    </script>

                    {{-- script for province --}}
                    <script>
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
                     <!-- Google tag (gtag.js) -->
                     <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
                     <script>
                       window.dataLayer = window.dataLayer || [];
                       function gtag(){dataLayer.push(arguments);}
                       gtag('js', new Date());
                       gtag('config', 'G-MEJMNHHFKH');
                     </script>


                    {{--  jquery script for date picking --}}

                    {{-- <script type="text/javascript">
  var array = ["08-08-2021","09-08-2021","03-08-2021","15-08-2021"]
  $('input').datepicker({
      beforeShowDay: function(date){
          var string = jQuery.datepicker.formatDate('dd-mm-yy', date);
          return [ array.indexOf(string) == -1 ]
      }
  });
</script> --}}
                    </body>
                @endsection
            </div>

        </div>
        </div>




</x-app-layout>
