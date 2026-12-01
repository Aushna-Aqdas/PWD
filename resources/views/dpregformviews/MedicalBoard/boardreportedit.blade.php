<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('')}}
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
	  content:" *";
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

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" >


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
              <li> <a href="{{ route('dashboard') }}"><button class="btn btn-outline-primary">Home</button></a></li>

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
  @forelse($pwdpinfos as $pwdpinfo)
<form class="form-register" id="form-register"  action="/assessmentrepshow/{{$pwdpinfo->id}}" method ="post" enctype="multipart/form-data">
  @method ('patch')
  
<table class="table table-bordered">
  <thead>
    <tr>
      <th scope="col">Full Name: </th>
      <td>{{$pwdpinfo->firstname}} {{$pwdpinfo->lastname}}</td>
      <th scope="col">{{$pwdpinfo->relationship}}</th>
      <td>{{$pwdpinfo->father_spouse_name}}</td>
    </tr>
  </thead>
  <tbody>
    <tr>

      <th>CNIC:</th>
      <td>{{$pwdpinfo->cnic}}</td>
      <th>Date of Birth:</th>
      <td>{{$pwdpinfo->dob}}</td>
    </tr>
    <tr>

      <th>Education Status:</th>
      <td>{{$pwdpinfo->qualification}}</td>
      <th >Permanent Address:</th>
      <td>{{$pwdpinfo->paddress}}</td>
    </tr>
    <tr>

        <th >Nature of Disability Claimed:</th>
        <td>{{$pwdpinfo->typeofd}}</td>
        <th >Phone no:</th>
        <td colspan="3">{{$pwdpinfo->phone}}</td>
      </tr>
    

  </tbody>
</table>

<input type="hidden" name="pwdpinfos_id" value="{{$pwdpinfo->id}}">
@empty
    <p>No users</p>
@endforelse
<div class="form-group">
<label for="aprovince" class="required">Medical Board Province</label>
<select class="form-control" id="aprovince" name="aprovince">
<option value="">Select Province</option>
@foreach (App\Models\Province::all() as $key => $value)
@if ($value->id == 1)
<option value="{{ $value->id }}">{{ $value->name }}</option>
@endif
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
                                           
</div>
<div class="form-group">
    
  <input type="hidden" placeholder="Type Registration Number" value="PRCDP" class="form-control" id="regnum" name="regnum" >
  <div class="row" >
    <div class=col-2>
      <p>Registration</p>
    </div>
    <div class="col-2">
    <h5>PCRDP</h5>

    </div>
  <div class="col-2">
 <select class="form-control" id="regdt" name="regdt">
<option value="">Select</option>
  @foreach (App\Models\Regdt::all() as $key => $value)
<option value="{{ $value->name }}">{{ $value->name }}</option>
                                @endforeach
                                </select>
                              </div>  

  <div class="col-2">
  
<select class="form-control" id="regd" name="regd">
</select>
  </div>  
  <div class="col-2">
<select class="form-control" id="regb" name="regb">
</select></div> 
<div class="col-2"> <h3>-PB-</h3></div> 
</div>
<input type="hidden" placeholder="Type Registration Number"  class="form-control" id="regn" name="regn" >
  
</div>
<div class="form-group">
    <label for="regdep" class="required">Name of Registration Department:</label>

    <input type="text" placeholder="Type Registration Department" class="form-control" id="regdep" name="regdep" >
  
</div>
  

  

  

<div >

  <label class="required">Fit to Work </label>

</div>

<div class="col-5">

  <div class="form-check form-check-inline"> 

                        <input  onchange="yesnoCheck(this);" class="form-check-input" name="fittowork" type="radio" id="fittowork" value="Yes"autocomplete="Yes" autofocus>

                        <label class="form-check-label" for="Yes" >{{ __('Yes') }}</label>

                        </div> 

                        <div class="form-check form-check-inline">                   

                        <input  onclick="document.getElementById('fitjob'.value = 'N/A')" class="form-check-input"onchange="yesnoCheck(this);" name="fittowork"type="radio" id="fittowork" value="No" autocomplete="No" autofocus>

                        <label class="form-check-label"for="No">{{ __('No') }}</label>

                        

                        </div> 

                            @error('fittowork')

                                <span class="invalid-feedback" role="alert">

                                    <strong>{{ $message }}</strong>

                                </span>

                            @enderror

                            </div> 

                             

                            <div id="ifYes" style="display: none;"> 

                                <div class="inputfield">
                                  <div class="form-group">
        <label class="required">if Fit Specify Job</label>

         
        <input name="fitjob"  placeholder="Suitable Job" id="fitjob" type="text"  class="form-control"  autocomplete="fitjob">
                                  </div>
        <div class="form-group">
          <label for="prosthesis" class="required">Prosthesis (If any Required):</label>
      
          
          <input type="text" placeholder="Type Prosthesis" class="form-control" id="prosthesis" name="prosthesis">
        </div>
          <div class="form-group">
            <label for="dtraining" class="required">Training (If Any Required), Nature and Duration:</label>
    
            <input type="text" placeholder="Type Training" class="form-control" id="dtraining" name="dtraining">
          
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

        </div>    


        
<label style='text-align: center' class="required"><b>Verification Section</b></label>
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
</div>

    <div> <button type="submit" class="btn btn-success" style="margin-top:10px">save data</button>	</div>

</form>
</div>
</div>
</div>
</div>
</div>
</div>
{{-- script for fit to job --}}
<script>

  function yesnoCheck(that) {
  
  if (that.value == "Yes") {
  
  //alert("check");
  
      document.getElementById("ifYes").style.display = "block";
  
  } 
  
  else {
  
    document.getElementById("fitjob").value == "";
  
      document.getElementById("ifYes").style.display = "none";
  
  }
  
  }
  
  </script>
{{-- script for province --}}
<script>
$(document).ready(function() {
$('#aprovince').on('change', function() {
var province_id = this.value;
$("#adistrict").html('');
$.ajax({
url:"{{url('get-bdistricts-by-province')}}",
type: "POST",
data: {
province_id: province_id,
_token: '{{csrf_token()}}'
},
dataType : 'json',
success: function(result){
$('#adistrict').html('<option value="">Select District</option>');
$.each(result.bdistricts,function(key,value){
$("#adistrict").append('<option value="'+value.id+'">'+value.name+'</option>');
});
$('#aboard').html('<option value="">Select District First</option>');
}
});
});
$('#adistrict').on('change', function() {
var bdistrict_id = this.value;
$("#aboard").html('');
$.ajax({
url:"{{url('get-mboards-by-bdistrict')}}",
type: "POST",
data: {
bdistrict_id: bdistrict_id,
_token: '{{csrf_token()}}'
},
dataType : 'json',
success: function(result){
$('#aboard').html('<option value="">Select Medical Board</option>');
$.each(result.mboards,function(key,value){
$("#aboard").append('<option value="'+value.id+'">'+value.name+'</option>');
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
  url:"{{url('REGD-B')}}",
  type: "POST",
  data: {
    regdt_id: regdt_id,
  _token: '{{csrf_token()}}'
  },
  dataType : 'json',
  success: function(result){
  $('#regd').html('<option value="">Select District</option>');
  $.each(result.regds,function(key,value){
  $("#regd").append('<option value="'+value.name+'">'+value.name+'</option>');
  });
  $('#regb').html('<option value="">Select District First</option>');
  }
  });
  });
  $('#regd').on('change', function() {
  var regd_id = this.value;
  $("#regb").html('');
  $.ajax({
  url:"{{url('REGB')}}",
  type: "POST",
  data: {
  regd_id: regd_id,
  _token: '{{csrf_token()}}'
  },
  dataType : 'json',
  success: function(result){
  $('#regb').html('<option value="">Select Medical Board</option>');
  $.each(result.regbs,function(key,value){
  $("#regb").append('<option value="'+value.name+'">'+value.name+'</option>');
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


</body>
@endsection
            </div>
          
        </div>
    </div>
    



</x-app-layout>


