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
     <!-- Google tag (gtag.js) -->
     <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
     <script>
       window.dataLayer = window.dataLayer || [];
       function gtag(){dataLayer.push(arguments);}
       gtag('js', new Date());
       gtag('config', 'G-MEJMNHHFKH');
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


<body>
<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-8">
<div class="card">
<div class="card-header"style="background-color:#2d3748;">
<h2 class="text-success text-light">Assessment Report</h2>
</div>
<div class="card-body"> 
<form class="form-register" id="form-register" action="{{route('consultantdoc.storeconsultantar')}}" method="post" enctype="multipart/form-data">
@csrf

<table class="table table-bordered">
  <thead>
    <tr>@forelse($pwdpinfos as $pwdpinfo)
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
      <td>{{$pwdpinfo->paddress}} <br> <b>Phone no:</b> {{$pwdpinfo->phone}}</td>
    </tr>
    <tr>

        <th >Medical Report:</th>
       

     {{-- code for multiple selection nature of d--}}

     
    <td> 
      
      @if(($pwdpinfo->created_at > '2022-02-25'))
     
      @foreach ($types as $type)
      @if($pwdpinfo->typeofd == $type->id)
      <br><strong>Type of Disability:</strong>
      {{$type->name}}
       @endif
       @endforeach
       @foreach ($causes as $cause)
       @if($pwdpinfo->causeofd == $cause->id)
       <br><strong>Cause of Disability:</strong>
       {{$cause->name}}
        @endif
        @endforeach
        @foreach ($natures as $nature)
        @if($pwdpinfo->natureofd == $nature->id)
        <br><strong>Nature of Disability:</strong>
        {{$nature->name}}
         @endif
         @endforeach

      
     @else


     @foreach ($typeofds as $typeof)
     @if($pwdpinfo->typeofd == $typeof->id)
     <br><strong>Type of Disability:</strong>
     {{$typeof->name}}
      @endif
      @endforeach

     @foreach ($natureofds as $natureofd)
     @if($pwdpinfo->natureofd == $natureofd->id)
     <br><strong>Nature of Disability:</strong>
     {{$natureofd->name}}
      @endif
      @endforeach

      @foreach ($causeofds as $causeofd)
      @if($pwdpinfo->causeofd == $causeofd->id)
      <br><strong>Cause of Disability:</strong>
      {{$causeofd->name}}
       @endif
       @endforeach
     @endif
        
        </td>

        <th >Qualification:</th>

        <td>
        
          @foreach ($degreenames as $degreename)
    @if($pwdpinfo->degreename == $degreename->id)
    <br><strong>Degree Name:</strong>
    {{$degreename->name}}
     @endif
     @endforeach
          <br>
          @foreach ($majorsubs as $majorsub)
          @if($pwdpinfo->majorsub == $majorsub->id)
          <br><strong>Major Subject:</strong>
          {{$majorsub->name}}
           @endif
           @endforeach
          <br>

           @foreach ($grades as $grade)
          @if($pwdpinfo->grade == $grade->id)
          <br><strong>Grade:</strong>
          {{$grade->name}}
           @endif
           @endforeach</td>
      </tr>
    

  </tbody>
</table>

<input type="hidden" name="pwdpinfos_id" value="{{$pwdpinfo->pwdpinfos_id}}">
<div class="row justify-content-center">
  <iframe src="{{ asset('/verificationc/certificate/'.$pwdpinfo->reportfile2) }}" width="120%" height="400%">
      This browser does not support PDFs. Please download the PDF to view it: <a href="{{ asset('folder/file_name.pdf') }}">Download PDF</a>
  </iframe>
</div>
@empty
    <p>No users</p>
@endforelse

<input type="hidden" name="aprovince" value="{{$aprovince}}"  id="aprovince">
<input type="hidden" name="adistrict" value="{{$adistrict}}"  id="adistrict">
<input type="hidden" name="aboard" value="{{$aboard}}"  id="aboard">


 
<input type="hidden" name="regdep" value="Disabled"  id="regdep">
<input type="hidden" name="cmdhq" value="MS"  id="cmdhq"> 	
<input type="hidden" name="cmdhqverified" value="Yes"  id="cmdhqverified">
<input type="hidden" name="vocationalm" value="Labour"  id="vocationalm">
<input type="hidden" name="vocationalmverified" value="Yes"  id="vocationalmverified">
<input type="hidden" name="technicalm" value="Tevta"  id="technicalm">
<input type="hidden" name="technicalmverified" value="Yes"  id="technicalmverified">
<input type="hidden" name="swofficer" value="MSO"  id="swofficer">
<input type="hidden" name="swofficerverified" value="Yes"  id="swofficerverified">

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
        
                                    
  <div class="form-group">
    
    <input type="hidden" placeholder="Type Registration Number" value="PCRDP" class="form-control" id="regnum" name="regnum" >
    
    <div class="form-group">
      <label for="adate" class="required">Registration No:</label>
                           
  </div>
    
   
      
      <div class="row" >
      <div class="col-2">
      <p>PCRDP</p>
  
      </div>
    <div class="col-2">
    @foreach($regds as $regd)
  <input  required type="text" value= "{{$regd->regdt_id}}" class="form-control" id="regdt" name="regdt" readonly>
                              </div>  
@endforeach 
@foreach($regbs as $regb)
    <div class="col-2">
    
    <input  required type="text" value="{{$regb->regd_id}}"  class="form-control" id="regd" name="regd" readonly>
    </div>  
    <div class="col-2">
    <input  required type="text" value="{{$regb->name}}"  class="form-control" id="regb" name="regb" readonly></div> 
  </div> 
  @endforeach
  <div class="col-2">
    <input required type="text" placeholder="Type Registration Number"  class="form-control" id="regn" name="regn" ></div> 
  <div class="col-2"> <p>-PB-</p></div> 
  </div>
  {{-- comment temporary --}}
  {{-- <input type="hidden" placeholder="Type Registration Number"  class="form-control" id="regn" name="regn" > --}}
  {{-- comment temporary --}}
   
  </div>
  <div class="form-group">
    <label for="adate" class="required">Select Assessment Date:</label>
    
    <input required type="date" placeholder="select date"  class="form-control" class='date' id="adate" name="adate" >
                         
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

























