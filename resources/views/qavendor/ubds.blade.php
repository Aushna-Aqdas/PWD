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
<title>Appointment</title>
{{-- Code for asterisk --}}
<style>
.required:after {
  content:" *";
  color: red;
}
</style>
{{-- end --}}
<meta charset="utf-8">
<meta name="csrf-token" content="content">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Appointment Booking</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" >


{{--  jquery datapicker specific code --}}
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>
<link href="http://code.jquery.com/ui/1.9.2/themes/smoothness/jquery-ui.css" rel="stylesheet" />
  <script src="http://code.jquery.com/jquery-1.8.3.min.js"></script>
  <script src="http://code.jquery.com/ui/1.9.2/jquery-ui.js"></script>
  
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
<div class="card">
<div class="card-header"style="background-color:#2d3748;">
<h2 class="text-success text-light">Data Uploading Board </h2>
</div>
<div class="card-body">
  @foreach($olddata as $old)
<form class="form-register" id="form-register" action="{{ route('updatebd.update',$old->id) }}" method="post" enctype="multipart/form-data">
@endforeach
@csrf

<table class="table table-bordered">


<div class="form-group">
<label for="aprovince" class="required">Province</label>
<select class="form-control" id="aprovince" name="province">
<option value="">Select Province</option>
@foreach (App\Models\Province::all() as $key => $value)
@if ($value->id == 1)
<option value="{{ $value->id }}">{{ $value->name }}</option>
@endif
@endforeach
</select>
</div>
<div class="form-group">
<label for="adistrict" class="required">Select District</label>
<select class="form-control" id="adistrict" name="district">
</select>
</div>
<div class="form-group">
<label for="aboard" class="required">Select Medical Board </label>
<select class="form-control" id="aboard" name="board">
</select>
</div>
<div> <button type="submit" class="btn btn-success" style="margin-top:10px">save data</button>									</div>
</div>
</form>
</div>
</div>
</div>
</div>
</div>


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
$('#adate').html('<option value="">Select board First</option>');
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
 let i=1;
 var x= "Week";
$.each(result.adates,function(key,value){

$("#adate").append('<option value="'+value.name+'">' +x+ +i+ '</option>');
i++;
});
}
});
});

});
</script>


{{--  jquery script for date picking --}}

<script>




</script>
</body>
@endsection
          </div>
        
      </div>
  </div>
  



</x-app-layout>


