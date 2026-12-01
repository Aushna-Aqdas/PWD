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
<title>DP Details</title>
<meta charset="utf-8">
<meta name="csrf-token" content="content">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Appointment Booking</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" >
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
{{--  jquery datapicker specific code --}}
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<link href="http://code.jquery.com/ui/1.9.2/themes/smoothness/jquery-ui.css" rel="stylesheet" />
  <script src="http://code.jquery.com/jquery-1.8.3.min.js"></script>
  <script src="http://code.jquery.com/ui/1.9.2/jquery-ui.js"></script>
  
  {{--  jquery datapicker specific code --}}
</head>
<div>
{{-- <nav aria-label="breadcrumb" class="main-breadcrumb">
         
<!-- <img src="{{asset('/images/logo.jpg')}}" style="width:45px;height:45px;"> -->
<a href="/aindex"><button class="btn btn-outline-primary">back</button></a>
            <a href="{{ route('dashboard') }}"><button class="btn btn-outline-primary">Home</button></a>
            
          
        </nav>  --}}
</div>
<body>
<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-8">
<div class="card">
<div class="card-header"style="background-color:#2d3748;">
<h2 class="text-success text-light">PWD's Appointment Booking </h2>
</div>
<div class="card-body">
@foreach($appointments as $appointment)
<form class="form-register" id="form-register" action="{{ route('appointment.update',$appointment->id) }}" method="post" enctype="multipart/form-data">
@csrf
@endforeach
@method ('patch')
<table class="table table-bordered">
@foreach($pwdpinfo as $pwdpinfo)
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
   
    <th>Gender:</th>
    <td>{{$pwdpinfo->gender}}</td>
    <th>CNIC:</th>
    <td>{{$pwdpinfo->cnic}}</td>
  </tr>
  <tr>
   
    <th>Age Group:</th>
    <td>{{$pwdpinfo->agegroup}}</td>
    <th >Type of Disability:</th>
    <td>{{$pwdpinfo->typeofd}}</td>
  </tr>
  <tr>
    
    <th>Cause of Disability:</th>
    <td>{{$pwdpinfo->causeofd}}</td>
    <th >Phone no:</th>
    <td colspan="3">{{$pwdpinfo->phone}}</td>
  </tr>
  
</tbody>
</table>

<input type="hidden" name="pwdpinfos_id" value="{{$pwdpinfo->id}}">
@endforeach
<div class="form-group">
@foreach ($appointments as $appointment)
<label for="province">Province</label>
<select class="form-control select2bs4" id="aprovince" name="aprovince"  autocomplete="off" value="{{old('aprovince') ? old('aprovince') :  $appointment->aprovince}}">
<option value="">Select Province</option>
@foreach (App\Models\Province::all() as $key => $value)
@if ($appointment->aprovince == $value->id)
<option  {{ ($appointment->aprovince) == $value->id ? 'selected' : '' }} value="{{ $value->id }}">
  {{ $value->name }}</option>
  @else 
  @if ($value->id == 1)
<option  value="{{ $value->id }}">
{{ $value->name }}
</option>
@endif
@endif

@endforeach
</select>
</div>
<div class="form-group">
<label for="bdistrict">Select District</label>
<select class="form-control" id="adistrict" name="adistrict">
</select>
</div>                        
<div class="form-group">
<label for="mboard">Select Medical Board </label>
<select class="form-control" id="aboard" name="aboard">
</select>
</div>
<div class="form-group">
<label for="adate">Appointment For:</label>							
                    <select class="form-control" id="adate" name="adate" onchange="myFunction()"  >
</select>
<label for="ddate"> Select date</label>
                    <!-- <input type="text" placeholder="select date" class='date' id="ddate" name="ddate" > -->
                    <select class="ddlASN" id="ddate" name="ddate">
</select>
                    <p id="demo" hidden></p>
<!-- <div class="form-group">
                    <label for="bdate">Select Date:</label>
                    
                    <input type="text" placeholder="select date" class='date' id="adate" name="adate" value="{{old('adate') ?? $appointment->adate}}" > -->
                    @endforeach                     
                    <div> <button type="submit" class="btn btn-success" style="margin-top:10px">Update data</button>									</div>
</div>
</form>
</div>
</div>
</div>
</div>
</div>
<script>
$(document).ready(function() {
var province_id = {{$appointment->aprovince}}
var bdistrict_value = 0;
var mboard_value=0;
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
if (province_id == value.id) {
  bdistrict_value = value.id;
  $("#adistrict").append('<option selected value="'+value.id+'">'+value.name+'</option>');
}
else {
  $("#adistrict").append('<option value="'+value.id+'">'+value.name+'</option>');
}
});
$('#aboard').html('<option value="">Select District First</option>'); 
$.ajax({
url:"{{url('get-mboards-by-bdistrict')}}",
type: "POST",
data: {
bdistrict_id: bdistrict_value,
_token: '{{csrf_token()}}' 
},
dataType : 'json',
success: function(result){
$('#aboard').html('<option value="">Select Medical Board</option>'); 
$.each(result.mboards,function(key,value){
if (bdistrict_value == value.id) {
$("#aboard").append('<option selected value="'+value.id+'">'+value.name+'</option>');
}
else {
$("#aboard").append('<option value="'+value.id+'">'+value.name+'</option>');
}
});

}
});
}
});

$('#aprovince').on('change', function() {
var province_id = this.value;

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


$('#aboard').on('change', function() {
var mboard_id = this.value;
$("#adate").html('');
$.ajax({
url:"{{url('get-adates-by-aboard')}}",
type: "POST",
data: {
mboard_id: mboard_id,
_token: '{{csrf_token()}}'
},
dataType : 'json',
success: function(result){
$('#adate').html('<option value="">Select date</option>');
$.each(result.adates,function(key,value){
$("#adate").append('<option value="'+value.name+'">'+value.requestfor+'</option>');
});
}
});
});

});
</script>


{{--  jquery script for date picking --}}

<script>
document.getElementById("adate").addEventListener("change", myFunction);
function myFunction() {
var x = document.getElementById("adate").value;


var temp = new Array();
temp = x.split(',');
document.getElementById("demo").innerHTML =  temp;
$('.ddlASN').html($.map(x.split(','), function(item) {
return $('<option></option>').val(item).html(item)[0].outerHTML
}).join(''));


}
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
</html>

@endsection
          </div>
        
      </div>
  </div>

</x-app-layout>