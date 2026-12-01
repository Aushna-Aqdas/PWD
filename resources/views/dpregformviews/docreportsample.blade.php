
                <html>
                    <body>

<head>
<title>DPMIS</title>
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

</head>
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
<h2 class="text-success text-light">Medical Report</h2>
</div>
<div class="card-body"> 
<form class="form-register" id="form-register" action="/disability-type-cause-nature"  method="Get" enctype="multipart/form-data">
@csrf

<div class="form-group">
    

  <div class="form-group">
  <label for="disability" class="required">Select Disability</label>
  <select class="form-control" id="disability" name="disability">
  <option value="">Select Disability</option>
  @foreach (App\Models\Disability::all() as $key => $value)
  <option value="{{ $value->id }}">{{ $value->name }}</option>
                                  @endforeach
  </select>
  </div>
  <div class="form-group">
  <label for="type" class="required">Select Type of Disability</label>
  <select class="form-control" id="type" name="type">
  </select>
  </div>
  <div class="form-group">
  <label for="cause" class="required">Select Cause of Disability </label>
  <select class="form-control" id="cause" name="cause">
  </select>
  </div>
  <div class="form-group">
    <label for="nature" class="required">Select Nature of Disability </label>
    <select class="form-control" id="nature" name="nature">
    </select>
    </div>
</div>
<button type="submit" class="btn btn-dark">Submit</button>
</form>
</div>
</div>
</div>
</div>
</div>
</div>

{{-- script for province --}}
<script>
  $(document).ready(function() {
  $('#disability').on('change', function() {
  var disability_id = this.value;
  $("#type").html('');
  $.ajax({
  url:"{{url('get-type-by-disability')}}",
  type: "POST",
  data: {
  disability_id: disability_id,
  _token: '{{csrf_token()}}'
  },
  dataType : 'json',
  success: function(result){
  $('#type').html('<option value="">Select Type of Disability</option>');
  $.each(result.types,function(key,value){
  $("#type").append('<option value="'+value.id+'">'+value.name+'</option>');
  });
  $('#cause').html('<option value="">Select Type First</option>');
  $('#nature').html('<option value="">Select Type First</option>');
  }
  });
  });
  $('#type').on('change', function() {
  var type_id = this.value;
  $("#cause").html('');
  $.ajax({
  url:"{{url('get-causes-by-type')}}",
  type: "POST",
  data: {
  type_id: type_id,
  _token: '{{csrf_token()}}'
  },
  dataType : 'json',
  success: function(result){
  $('#cause').html('<option value="">Select Cause of Disability</option>');
  $.each(result.causes,function(key,value){
  $("#cause").append('<option value="'+value.id+'">'+value.name+'</option>');
  });
  }
  });
  });
  
  
  $('#type').on('change', function() {
  var type_id = this.value;
  $("#nature").html('');
  $.ajax({
  url:"{{url('get-natures-by-type')}}",
  type: "POST",
  data: {
  type_id: type_id,
  _token: '{{csrf_token()}}'
  },
  dataType : 'json',
  success: function(result){
   $('#nature').html('<option value="">Select Nature of Disability</option>');
  $.each(result.natures,function(key,value){
  $("#nature").append('<option value="'+value.id+'">'+value.name+'</option>');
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
</html>



