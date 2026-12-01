<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <!-- Font Awesome icons (free version)-->
     <script src="https://use.fontawesome.com/releases/v5.15.1/js/all.js" crossorigin="anonymous"></script>
    <!-- for pop-up-->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>

 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>

    <style>
        * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}
  

body {
  font-family: 'Oswald', sans-serif;
  background-color: #34495e;
}

.container {
    
  width: 80%;
  margin: auto;
  max-width: 796px;
}
  
  
.section-title {
  color: #fff;
  text-align: center;
  font-size: 3rem;
  text-transform: uppercase;
  letter-spacing: 1px;
  margin: 50px 0 0 0;
}
.section-title:after {
    content: "";
    display: block;
    height: 2px;
    background-color: #2ecc71;
    margin-bottom: 80px;
  }

  
  
.services-inner {
  display: grid;
  grid-template-rows: 1fr 1fr;
  grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
  grid-row-gap: 50px;
  grid-column-gap: 20px;
}
  
  
.services-box {
  color: #fff;
  text-align: center;
  text-transform: capitalize;
  border: 1px solid #2ecc71;
  padding: 35px;
}
  
  
.icon {
  display: block;
  background-color: #2ecc71;
  border-radius: 50%;
  width: 70px;
  height: 70px;
  padding: 25px;
  margin: 0 auto 10px auto;
}
  
  
.icon i {
  color: #333;
  font-size: 1.2rem;
  
}
  
  
.services-title {
  font-weight: normal;
  font-size: 1.2rem;
}
.modal-body {
    position: relative;
    -ms-flex: 1 1 auto;
    flex: 1 1 auto;
    padding: 1rem;
   
}  
        </style>
</head>
<body>
<div class="container">

  <h2 class="section-title">DRTC Services</h2>
  <div class="services-inner">
  @foreach ($pwdpinfos as $pwdpinfos)
  @if($pwdpinfos->fittowork =='No') 
    <div  class="services-box">
      <span class="icon">
        <i style="color: #000;"class="fas fa-solid fa-wheelchair fa-lg"></i>
      </span>
      <a style="color: #fff;" href="{{ route('drtc.certificate') }}"> <h3 class="services-title">Application Form<br>(For Assistive Devices/Financial Assistance)</h3></a>
    </div>
   
    <!-- <div class="services-box">
      <span class="icon">
        <i style="color: #000;" class="fas fa-solid fa-wheelchair fa-lg"></i>
      </span>
      <h3 class="services-title">Assistive Devices</h3>
    </div> -->
    @else 
    <div class="services-box">
      <span class="icon">
        <i style="color: #000;" class="fas fa-solid fa-chalkboard "></i>
      </span>
      <h3 class="services-title">Application Form<br>Disable Persons Training</h3>
    </div>
    @endif
    @endforeach
    <!-- <div class="services-box">
      <span class="icon">
        <i class="fas fa-server"></i>
      </span>
      <h3 class="services-title">hosting</h3>
    </div>
    
    <div class="services-box">
      <span class="icon">
        <i class="fab fa-searchengin"></i>
      </span>
      <h3 class="services-title">SEO optimization</h3>
    </div>
    
    <div class="services-box">
      <span class="icon">
        <i class="fas fa-mobile-alt"></i>
      </span>
      <h3 class="services-title">responsive design</h3>
    </div> -->
    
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