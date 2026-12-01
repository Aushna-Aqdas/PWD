<!DOCTYPE html>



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
  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-MEJMNHHFKH');
  </script>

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
<h2 class="text-success text-light">Verification</h2>
</div>
<div class="card-body"> 


<div class="form-group">

    <div><a href="{{asset('verificationc/certificate/'.$oldregnum)}}" alt="{{$oldregnum}}" style="max-width:100px;" >Click to View Certificate</a></div>




</div>
</div>
</div>
</div>
</div>
</div>



</body>
</html>



