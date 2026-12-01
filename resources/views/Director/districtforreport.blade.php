<x-app-layout>

    <x-slot name="header">
   
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
          
        </h2>
        
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class=" overflow-hidden shadow-xl sm:rounded-lg" style="background-color:#00FF7F">
                <x-jet-welcome />
                
            </div>
          
        </div>
    </div>
    @section('content')
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Deputy Director</title>
    

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" >

<link href="https://netdna.bootstrapcdn.com/bootstrap/2.3.2/css/bootstrap.min.css" rel="">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/css/datepicker.min.css" rel="stylesheet">


<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
<script src="https://netdna.bootstrapcdn.com/bootstrap/2.3.2/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/js/bootstrap-datepicker.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>

</head>

</head>
<style>
     
      .footerlogo {
        text-align: center;
        height: 30px;
        width: 30px;
        margin: 20px;
      }
     
     
      .box {
        direction: rtl;
        display: flex;
        justify-content: center;
}
@media screen and (max-width: 2000px){

  .contain{
    width:600px;
    margin-left:250px;
    

}

.row{
 
    margin-left:50px;

}
}
@media screen and (max-width: 500px){

  .contain{
    width:280px;
    margin-left:0px;

  }
  .row{
 
 margin-left:0px;

}
.mon{
    font-size:24px;
}
}



    </style>
	
<body>
	
  <div class="wizard">
  
    <div class="wizard-form">
    
                  <div class="alert alert-success alert-block" style = "">
                      <button type="button" class="close" data-dismiss="alert"></button>
                          
                  </div>
                        
<div class="container">
<div class="" style = "">
<div class= "contain" style = "margin-top:30px; margin-bottom:50px;">
<div class="card">
<div class="card-header "style="background-color:#2d3748; text-align:center; ">
<h2 class="mon text-success text-light">MONTHLY REPORT</h2>
</div>
 
  
<div class="card-body"> 
  
<form class="form-register" id="form-register" action="/dmreport" method="get" enctype="multipart/form-data">
@csrf
<div class="form-group">
<label for="aprovince" class="required">Province</label>
<select class="form-control" id="aprovince" name="aprovince">
<option value="">Select Province</option>
@foreach (App\Models\Province::all() as $key => $value)
@if ($value->id == 1)
<option value="{{ $value->id }}">{{ $value->name }}</option>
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



<div class= "row">
<div class= "col-md-6">
   <b> Select Month & Year:</b></div>
   <div class= "col-md-4">
<input type="text" name="date" id="date" value= " Select Month "style = "border:1px solid black;  width:160px;"/>
</div>
</div>

<input type="submit" value="Submit"  style = "margin-left:45%; text-align:center; padding:5px; margin-top:20px;">
</div>
</div>
</div>
</form>
</div>   
<script>
  $.noConflict();
$("#date").datepicker( {
    format: "mm-yyyy",
    viewMode: "months", 
    minViewMode: "months"
});
        </script>

<div class="box col-sm-12 pb-0px margin-bottom:0px" style="">
        <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" />
        <small style="margin-top: 15px"><b>A Project of Government of Punjab</b></small>
        <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" />
      </div>

    </div>
  </body>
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
    $(document).ready(() => {
      $(document.body).on("click", ".card[data-clickable=true]", (e) => {
        var href = $(e.currentTarget).data("href");
        window.location = href;
      });
    });
  </script>
<script>
    $(document).ready(() => {
      $(document.body).on("click", ".card[data-clickable=true]", (e) => {
        var href = $(e.currentTarget).data("href");
        window.location = href;
      });
    });
  </script>

<script>
        $(document).ready(() => {
          $(document.body).on("click", ".card[data-clickable=true]", (e) => {
            var href = $(e.currentTarget).data("href");
            window.location = href;
          });
        });
        jQuery(document).ready(function (e) {
        function t(t) {
            e(t).bind("click", function (t) {
                t.preventDefault();
                e(this).parent().fadeOut()
            })
        }
        e(".dropdown-toggle").click(function () {
            var t = e(this).parents(".button-dropdown").children(".dropdown-menu").is(":hidden");
            e(".button-dropdown .dropdown-menu").hide();
            e(".button-dropdown .dropdown-toggle").removeClass("active");
            if (t) {
                e(this).parents(".button-dropdown").children(".dropdown-menu").toggle().parents(".button-dropdown").children(".dropdown-toggle").addClass("active")
            }
        });
        e(document).bind("click", function (t) {
            var n = e(t.target);
            if (!n.parents().hasClass("button-dropdown")) e(".button-dropdown .dropdown-menu").hide();
        });
        e(document).bind("click", function (t) {
            var n = e(t.target);
            if (!n.parents().hasClass("button-dropdown")) e(".button-dropdown .dropdown-toggle").removeClass("active");
        })
    });
      </script>

      <!-- Script for dependency -->


@endsection
</x-app-layout>
