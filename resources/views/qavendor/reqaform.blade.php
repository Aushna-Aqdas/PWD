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
  
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Assessment Board</title>
    <link
      rel="stylesheet"
      href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
      integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T"
      crossorigin="anonymous"
    />
    <script
      src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
      integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
      integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
      integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM"
      crossorigin="anonymous"
    ></script>
	 <!-- Google tag (gtag.js) -->
	 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
	 <script>
	   window.dataLayer = window.dataLayer || [];
	   function gtag(){dataLayer.push(arguments);}
	   gtag('js', new Date());
	   gtag('config', 'G-MEJMNHHFKH');
	 </script>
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
    </style>



	{{-- code for multiple select options --}}
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.7.5/css/bootstrap-select.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.7.5/js/bootstrap-select.min.js"></script>

	{{--end  code for multiple select options --}}

 <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>  -->


	<!-- Font-->
	<link rel="stylesheet" type="text/css" href="/css/nunito-font.css">
	<link rel="stylesheet" type="text/css" href="/fonts/material-design-iconic-font/css/material-design-iconic-font.min.css">
	<!-- Main Style Css -->
    <link rel="stylesheet" href="/css/style.css"/>
	
	<style>
table, th, td {
  border: 1px solid white;
}
</style>
{{-- Code for asterisk --}}
<style>
	.required:after {
	  content:" *";
	  color: red;
	}
	</style>
	{{-- end --}}
<!-- submit <button> css -->
<style>
.button {
  background-color: #4CAF50; /* Green */
  border: none;
  color: white;
  padding: 8px 16px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 14px;
  margin: 3px 1px;
  transition-duration: 0.4s;
  cursor: pointer;
}

.button1 {
  background-color: white;
  color: black;
  border: 2px solid #4CAF50;
  border-radius: 8px;
}

.button1:hover {
  background-color: #383a4f;
  color: white;
  border-radius: 8px;
}
tr {
  background-color: #383a4f;
  color: white;
}

</style>
<!-- <button> submit css -->
</head>
<body>

<div class="page-content">
		<div class="wizard-v5-content">
			<div class="wizard-form">
				<div class="container" style = "width:600px;">
					<div class="">
						@if ($message = Session::get('success'))
							<div class="alert alert-success alert-block">
								<button type="button" class="close" data-dismiss="alert">×</button>
									<strong>{{ $message }}</strong>
							</div>
						@endif
						@if (count($errors) > 0)
							<div class="alert alert-danger">
								<strong>Whoops!</strong> There were some problems with your input.
								<ul>
									@foreach ($errors->all() as $error)
										<li>{{ $error }}</li>
									@endforeach
								</ul>
							</div>
						@endif
		        <form class="form-register" id="form-register" action="{{route('reqa.qastore',$id)}}" method="post" enctype="multipart/form-data">
@csrf
					<div id="form-total">

		        	
			            <section>
                                     <input type="hidden" name="pwdinfo_id" id="pwdinfo_id" value="{{$id}}">
									 <input type="hidden" name="board_id" id="board_id" value="{{$board}}">
									<h2 style="color:white;"> All Documents Submitted </h2> 
									<input type="checkbox" onchange="yesnoCheck1(this);" onclick="onlyOne8(this);" class="button button1" name="all_doc_s" id="all_doc_s" value = "YES" >
									<label for="all_doc_s" > Yes</label>
									<input type="checkbox"  onchange="yesnoCheck1(this);" onclick="onlyOne8(this);" class="button button1" name="all_doc_s" id="all_doc_s" value = "NO" >
									<label for="all_doc_s"> No</label>

									<div class="missing" id="missing_data" style = "display:none">
									<div class = "row">
									<div class = "col-md-6">
							<h4 style ="color:white">1.	DC  </h4>
						<input type="checkbox" id="DC" name="DC" value="Yes" onclick="onlyOne(this);" checked="checked">
  						<label for="document"> Yes</label>
 						 <input type="checkbox" id="DC" name="DC" value="No" onclick="onlyOne(this);">
 						 <label for="document"> No</label></div>
						  <div class = "col-md-6">
						  <h4 style ="color:white">2. AR </h4>
						<input type="checkbox" id="AR" name="AR" value="Yes" onclick="onlyOne1(this);" checked="checked">
  						<label for="document"> Yes</label>
 						 <input type="checkbox" id="AR" name="AR" value="No" onclick="onlyOne1(this);">
 						 <label for="document"> No</label>
</div>
</div>

<div class = "row">
									<div class = "col-md-6">
						  <h4 style ="color:white">3. Scanning</h4>
						<input type="checkbox" id="Scan" name="Scan" value="Yes" onclick="onlyOne2(this);"checked="checked">
  						<label for="document"> Yes</label>
 						 <input type="checkbox" id="Scan" name="Scan" value="No" onclick="onlyOne2(this);" >
 						 <label for="document"> No</label></div>
						  <div class = "col-md-6">
						  <h4 style ="color:white">4. Indexing </h4>
						<input type="checkbox" id="Index" name="Index" value="Yes" onclick="onlyOne3(this);" checked="checked">
  						<label for="document"> Yes</label>
 						 <input type="checkbox" id="Index" name="Index" value="No" onclick="onlyOne3(this);">
 						 <label for="document"> No</label>
</div>
</div>

						  <div class = "row">
									<div class = "col-md-6">
						  <h4 style ="color:white">5. Profile Picture </h4>
						<input type="checkbox" id="Pic" name="Pic" value="Yes" onclick="onlyOne4(this);" checked="checked">
  						<label for="document"> Yes</label>
 						 <input type="checkbox" id="Pic" name="Pic" value="No" onclick="onlyOne4(this);">
 						 <label for="document"> No</label></div>

						  <div class = "col-md-6">
						  <h4 style ="color:white">6. CNIC Front </h4>
						<input type="checkbox" id="CNIC_front" name="CNIC_front" value="Yes" onclick="onlyOne5(this);" checked="checked">
  						<label for="document"> Yes</label>
 						 <input type="checkbox" id="CNIC_front" name="CNIC_front" value="No" onclick="onlyOne5(this);">
 						 <label for="document"> No</label>
</div>
</div>

						  <div class = "row">
									<div class = "col-md-6">
						  <h4 style ="color:white">7. CNIC Back</h4>
						<input type="checkbox" id="CNIC_back" name="CNIC_back" value="Yes" onclick="onlyOne9(this);" checked="checked">
  						<label for="document"> Yes</label>
 						 <input type="checkbox" id="CNIC_back" name="CNIC_back" value="No" onclick="onlyOne9(this);">
 						 <label for="document"> No</label></div>

						  <div class = "col-md-6">
						  <h4 style ="color:white">8. B-Form </h4>
						<input type="checkbox" id="Bform" name="Bform" value="Yes" onclick="onlyOne6(this);" checked="checked">
  						<label for="document"> Yes</label>
 						 <input type="checkbox" id="Bform" name="Bform" value="No" onclick="onlyOne6(this);">
 						 <label for="document"> No</label>
</div>
</div>

						  <h4 style ="color:white">9. Birth Certificate </h4>
						<input type="checkbox" id="Bcertificate" name="Bcertificate" value="Yes" onclick="onlyOne7(this);" checked="checked">
  						<label for="document"> Yes</label>
 						 <input type="checkbox" id="Bcertificate" name="Bcertificate" value="No" onclick="onlyOne7(this);">
 						 <label for="document"> No</label>
<h4 style ="color:white">10. Pending at Department </h4>
						<input type="checkbox" id="pendingatdept" name="pendingatdept" value="Yes" onclick="onlyOne10(this);" checked="checked"> 
  						<label for="document"> Yes</label>
 						 <input type="checkbox" id="pendingatdept" name="pendingatdept" value="No" onclick="onlyOne10(this);">
 						 <label for="document"> No</label>
                 <h4 style ="color:white">11. Remarks </h4>
                 <textarea id="remarks" name="remarks" rows="4" cols="50"></textarea>
										
											</div>
				</section>

             <p align="center"> <button type="submit"   class="button button1" >Submit Form</button>
											</p>
								</div>
					</div>

					</div>
				</div>

								</form>
				<script src="/js/jquery-3.3.1.min.js"></script>
				<script src="/js/jquery.steps.js"></script>
				<!-- <script src="/js/main.js"></script> -->

				
			</body>

			</html>
<script>


	function loadPreview(input, id) {
	  id = id || '#preview_img';
	  if (input.files && input.files[0]) {
		  var reader = new FileReader();

		  reader.onload = function (e) {
			  $(id)
					  .attr('src', e.target.result)
					  .width(200)
					  .height(150);
		  };

		  reader.readAsDataURL(input.files[0]);
	  }
   }
  </script>
  <script>
	function loadPreview(input, id) {
	  id = id || '#preview_imgcf';
	  if (input.files && input.files[0]) {
		  var reader = new FileReader();

		  reader.onload = function (e) {
			  $(id)
					  .attr('src', e.target.result)
					  .width(200)
					  .height(150);
		  };

		  reader.readAsDataURL(input.files[0]);
	  }
   }
  </script>
  <script>
	function loadPreview(input, id) {
	  id = id || '#preview_imgcb';
	  if (input.files && input.files[0]) {
		  var reader = new FileReader();

		  reader.onload = function (e) {
			  $(id)
					  .attr('src', e.target.result)
					  .width(200)
					  .height(150);
		  };

		  reader.readAsDataURL(input.files[0]);
	  }
   }
  </script>
  
@csrf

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
  <script>
function onlyOne8(checkbox) {

var checkboxes = document.getElementsByName('all_doc_s')

checkboxes.forEach((item) => {

	if (item !== checkbox) item.checked = false

}) 

}


// DC

function onlyOne(checkbox) {

  var checkboxes = document.getElementsByName('DC')

  checkboxes.forEach((item) => {

	  if (item !== checkbox) item.checked = false

  }) 

}

function onlyOne1(checkbox) {

var checkboxes = document.getElementsByName('AR')

checkboxes.forEach((item) => {

	if (item !== checkbox) item.checked = false

})

}
function onlyOne2(checkbox) {

var checkboxes = document.getElementsByName('Scan')

checkboxes.forEach((item) => {

	if (item !== checkbox) item.checked = false

})



}
function onlyOne3(checkbox) {

var checkboxes = document.getElementsByName('Index')

checkboxes.forEach((item) => {

	if (item !== checkbox) item.checked = false

})



}
function onlyOne4(checkbox) {

var checkboxes = document.getElementsByName('Pic')

checkboxes.forEach((item) => {

	if (item !== checkbox) item.checked = false

})



}
function onlyOne5(checkbox) {

var checkboxes = document.getElementsByName('CNIC_front')

checkboxes.forEach((item) => {

	if (item !== checkbox) item.checked = false

})



}
function onlyOne6(checkbox) {

var checkboxes = document.getElementsByName('Bform')

checkboxes.forEach((item) => {

	if (item !== checkbox) item.checked = false

})



}
function onlyOne7(checkbox) {

var checkboxes = document.getElementsByName('Bcertificate')

checkboxes.forEach((item) => {

	if (item !== checkbox) item.checked = false

})



}

function onlyOne9(checkbox) {

var checkboxes = document.getElementsByName('CNIC_back')

checkboxes.forEach((item) => {

	if (item !== checkbox) item.checked = false

})



}
function onlyOne10(checkbox) {

var checkboxes = document.getElementsByName('pendingatdept')

checkboxes.forEach((item) => {

	if (item !== checkbox) item.checked = false

})



}


function yesnoCheck1(that) {


if (that.value == "NO") {

document.getElementById("missing_data").style.display = "block";

} else {

document.getElementById("missing_data").style.display = "none"; 

}

}
</script>
</div>
</div>
<div class="box" style="background-color: white">
      <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" />
      <small style="margin-top: 15px"><b>A Project of Government of Punjab</b></small>
      <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" />
    </div>
    </div>
  </body>
  <script>
    $(document).ready(() => {
      $(document.body).on("click", ".card[data-clickable=true]", (e) => {
        var href = $(e.currentTarget).data("href");
        window.location = href;
      });
    });
  </script>
</html>

@endsection
</x-app-layout>

{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
        
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <x-jet-welcome />

                @section('content')
                <div class="bg-white p-3 py-5">&nbsp; 
      </div>
      <div class="bg-white m-3 p-3" style="min-height: calc(100vh - 75px);">
        <div class="container">

           
       <div class="form-row ">

        
           <div class="col-2"> 
          <a href="" ><img class="img-size" style="width: 15%" src="{!! asset('icondashboard/rform.png') !!}" alt="" ></a>
           
        </div>
        <div class="col-2">
         <a href=""> <img class="img-size" style="width: 15%" src="{!! asset('icondashboard/pwddetail.png') !!}" alt="" ></a>
         
        </div>

      </div>
      <div class="form-row">
        <div class="col" >
          <a href=""><img class="img-size" style="width: 15%" src="{!! asset('icondashboard/appointment.png') !!}" alt=""></a>
          <h5 style="">Appointment Form</h5>
        </div>
        <div class="col">
         <a href="" ><img  class="img-size" style="width: 15%" src="{!! asset('icondashboard/appointmentdetail.png') !!}" alt="visitor"></a>
         <h5 style="">Appointment Detail</h5>
        </div>
    </div>
    <p></p>

  </div>

    
      
      &nbsp;
      </div>

      

            </div>
        </div>
    </div>
    



    @endsection
</x-app-layout>
 --}}
