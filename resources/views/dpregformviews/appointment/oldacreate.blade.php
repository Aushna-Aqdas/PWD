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
<link href="http://code.jquery.com/ui/1.9.2/themes/smoothness/jquery-ui.css" rel="stylesheet" />
  <script src="http://code.jquery.com/jquery-1.8.3.min.js"></script>
  <script src="http://code.jquery.com/ui/1.9.2/jquery-ui.js"></script>
  
   <!-- Google tag (gtag.js) -->
   <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
   <script>
     window.dataLayer = window.dataLayer || [];
     function gtag(){dataLayer.push(arguments);}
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
<div class="card">
<div class="card-header"style="background-color:#2d3748;">
<h2 class="text-success text-light">PWD's Appointment Booking </h2>
</div>
<div class="card-body">
<form class="form-register" id="form-register" action="{{ route('appointment.store') }}" method="post" enctype="multipart/form-data">
@csrf

<table class="table table-bordered">
<thead>@foreach ($pwdpinfo as $pwdpinfo)
    

  <tr>
    <th scope="col" >Full Name: </th>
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
  
  @foreach (App\Models\Type::all() as $key => $typeofd)
                    @if($pwdpinfo->typeofd == $typeofd->id)
                  
                    <td>  {{$typeofd->name}}</td>
                     @endif
                     @endforeach</tr>
  <tr>

    <th>Cause of Disability:</th>
    @foreach ($causeofds as $causeofd)
    @if($pwdpinfo->causeofd == $causeofd->id)
  
    <td>{{$causeofd->name}}</td>
     @endif
     @endforeach
    <th >Phone no:</th>
    <td colspan="3">{{$pwdpinfo->phone}}</td>
  </tr>

</tbody>
</table>
@if($errors->any())
<h4>{{$errors->first()}}</h4>
@endif
<input type="hidden" name="pwdpinfos_id" value="{{$pwdpinfo->id}}">@endforeach
<div class="form-group">
<label for="aprovince" class="required">Province</label>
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
<label for="adistrict" class="required">Select District</label>
<select class="form-control" id="adistrict" name="adistrict">
</select>
</div>
<div class="form-group">
<label for="aboard" class="required">Select Medical Board </label>
<select class="form-control" id="aboard" name="aboard">
</select>
</div>
<div class="form-group">
<label for="adate">Appointment in:</label>							
                      <select class="form-control" id="adate" name="adate" onchange="myFunction()"  >
</select>
<label for="ddate"> Select date</label>
                      <!-- <input type="text" placeholder="select date" class='date' id="ddate" name="ddate" > -->
                      <select class="ddlASN" id="ddate" name="ddate">
</select>
                      <p id="demo" hidden></p>
                                         <div> 
                                          <!-- <button type="submit" class="btn btn-success" style="margin-top:10px">save data</button>									 -->

<button type="submit" onclick="showDiv()"  class="button submit btn btn-success" style="margin-top:10px" >
                  <i class="loading-icon fa-lg fas fa-spinner fa-spin hide"></i> &nbsp; 
              <i class="czi-user mr-2 ml-n1"></i>
              <span class="btn-txt">{{ __('Submit') }}</span></button>



                                         </div>
                                         <div id="welcomeDiv"  style="display:none;" class="answer_list" > Kindly do not refresh the page and not click on any button</div>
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
   var regdate = <?php print_r(json_encode($reg)) ?>;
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
 var x= "Board";
$.each(result.adates,function(key,value){

if(regdate < '2021-10-01'){
  if(value.boardnum == 'Board 0'){
    $("#adate").append('<option value="'+value.name+'">' +value.boardnum+ '</option>');
  }
}
if(regdate > '2021-10-01'){
  if(value.boardnum != 'Board 0'){
    $("#adate").append('<option value="'+value.name+'">' +value.boardnum+ '</option>');
  }


}
i++;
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


