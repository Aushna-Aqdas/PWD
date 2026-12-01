<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
 <title>SW&BM</title>
  <link rel="icon" type="image/x-icon" href="images/Logo png-01.png" />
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

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" >


{{-- dependent dropdown --}}
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-MEJMNHHFKH');
  </script>
</head>
<body>
<nav aria-label="breadcrumb" class="main-breadcrumb">
            <ol class="breadcrumb">

              {{-- <li> <a href="/index"><button class="btn btn-outline-primary">Back</button></a></li>
              <li> <a href="{{ route('dashboard') }}"><button class="btn btn-outline-primary">Home</button></a></li> --}}

            </ol>
          </nav>
<body>
<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-8">
<div class="card">
<div class="card-header"style="background-color:#2d3748;">
<h2 class="text-success text-light">Verification</h2>
</div>
<div class="card-body"> 
<form class="form-register" id="form-register" action="/verificationresultold2015" method="post" enctype="multipart/form-data">
@csrf

<div class="form-group">
    
  <input type="hidden" placeholder="Type Registration Number" value="PCRDP" class="form-control" id="regnum" name="regnum" >
  <div class="row" >
    
        
      <p>Registration</p> &nbsp;
    
    
    <p>PCRDP</p>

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
</select></div> <p>-PB-</p>
<div class="col-2"> <input  type="Text" placeholder="Reg num"  class="form-control" id="regn" name="regn" > </div> 
</div> 
<small id="regnum" class="form-text text-muted">Please Enter Your Registration Number for Verification.</small>

  
</div>
<button type="submit" class="btn btn-dark">Submit</button>
</form>



</div>
</div>
</div>
</div>
</div>
</div>

<script>
  $(document).ready(function() {
  $('#regdt').on('change', function() {
  var regdt_id = this.value;
  $("#regd").html('');
  $.ajax({
  url:"{{url('Regd-b')}}",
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
  url:"{{url('Regb')}}",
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

</body>
</html>



