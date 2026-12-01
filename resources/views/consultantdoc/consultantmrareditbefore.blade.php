<!DOCTYPE html>
<html>
<head>

	{{-- code for multiple select options --}}
	{{-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.7.5/css/bootstrap-select.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.7.5/js/bootstrap-select.min.js"></script> --}}

	{{--end  code for multiple select options --}}

	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
   <!-- Google tag (gtag.js) -->
   <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
   <script>
     window.dataLayer = window.dataLayer || [];
     function gtag(){dataLayer.push(arguments);}
     gtag('js', new Date());
     gtag('config', 'G-MEJMNHHFKH');
   </script>

	<meta charset="utf-8">
	<title>Registration Form</title>
	<!-- Mobile Specific Metas -->
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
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
				<div class="container">
					<div class="bg-light">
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
						
		        <form class="form-register" id="form-register" action="{{ route('consultantmrareditupdatebefore',$id)}}" method="post" enctype="multipart/form-data">
@csrf

<div id="form-total">
	

		        		<!-- SECTION 1 -->
			            <h2>
							<span class="step-icon"><i class="zmdi zmdi-check"></i></span>
							<span class="step-text">Personal Information</span>
			            </h2>
			            <section>

{{-- Personal information --}}
<div class="inner">
@auth
<input type="hidden" name="docfname" id="docfname" value="{{auth()->user()->name}}">
<input type="hidden" name="doclname" id="doclname" value="Vendor">
<input type="hidden" name="pmdc" id="pmdc" value="{{auth()->user()->cnic}}">
@endauth
<input type="hidden" name="regdep" value="Disabled"  id="regdep">
<input type="hidden" name="cmdhq" value="MS"  id="cmdhq"> 	
<input type="hidden" name="cmdhqverified" value="Yes"  id="cmdhqverified">
<input type="hidden" name="vocationalm" value="Labour"  id="vocationalm">
<input type="hidden" name="vocationalmverified" value="Yes"  id="vocationalmverified">
<input type="hidden" name="technicalm" value="Tevta"  id="technicalm">
<input type="hidden" name="technicalmverified" value="Yes"  id="technicalmverified">
<input type="hidden" name="swofficer" value="MSO"  id="swofficer">
<input type="hidden" name="swofficerverified" value="Yes"  id="swofficerverified">
	
	
								
							

@foreach ($doc as $doc)
	<div class="row justify-content-center">
    <?php 
    
    $extension = substr($doc->certificate_image, strpos($doc->certificate_image, ".") + 1);
    
    ?>
    @if($extension == 'pdf')
    
		<iframe src="{{ asset('/olddata/'.$doc->certificate_image) }}" width="120%" height="100%">
				This browser does not support PDFs. Please download the PDF to view it: <a href="{{ asset('folder/file_name.pdf') }}">Download PDF</a>
		</iframe>
    @else
    <div style="width:100%; height:400px; border:1px solid rgb(10, 248, 93);pposition:relative;">
    <img src="{{ asset('/olddata/'.$doc->certificate_image) }}" alt="certificate image"  style="border:1px solid red; width:inherit; height:inherit; position: relative; display:block">
  </div>
    @endif
	</div>

	<input type ="hidden" name = "board_id" value="{{$doc->board_id}}">
	<input type ="hidden" name = "pwdpinfos_id" value="{{$doc->pwdpinfos_id}}">

    <div class="form-row">
											<div class="form-holder form-holder-2">
											<label for="docdate" class="required">Date:</label>
											<input type="date" placeholder="select date" class="form-control" id="docdate" name="docdate" autocomplete="off" value="{{$doc->docdate}}">
										</div>
</div>
<div class="form-row">
	<div class="form-holder form-holder-2">
	<label for="typeofd" class="required">Select Type of Disability</label>
	<select class="form-control" id="typeofd" name="typeofd">
	<option value="">Select main Disability</option>
	 @foreach (App\Models\Type::all() as $key => $value)
                                                                <option value="{{ $value->id }}" {{ ($doc->typeofd == $value->id ? "selected":"") }}>{{ $value->name }}</option>
                                                                @endforeach
	</select>
	</div>
</div>
@auth
@if(auth()->user()->id=='16830' || auth()->user()->id=='135716' || auth()->user()->id=='140338' || auth()->user()->id=='140420' || auth()->user()->id=='145683' || auth()->user()->id=='145692')
<div class="form-row">
	<div class="form-holder form-holder-2">
	<label for="causeofd" class="required">Select Cause of Disability</label>
	<select class="form-control" id="causeofd" name="causeofd">
	</select>
	</div>
</div>
@else
<input type="hidden" id="causeofd" name="causeofd" value="Not Fill">
@endif
@endauth
<div class="form-row">
	<div class="form-holder form-holder-2">
	<label for="natureofd" class="required">Select Nature of Disability </label>
	<select class="form-control" id="natureofd" name="natureofd">
	</select>
	</div>
</div>
<div >
	@endforeach
	@foreach ($asses as $asses)
  <label style="color: white;" class="required">Fit to Work </label>

</div>

<div class="col-5">

  <div class="form-check form-check-inline"> 

                        <input  onchange="yesnoCheck(this);" class="form-check-input" name="fittowork" type="radio" id="fittowork" value="Yes"autocomplete="Yes" autofocus {{ $asses->fittowork == 'Yes' ? 'checked' : '' }}>

                        <label style="color: white;" class="form-check-label" for="Yes" >{{ __('Yes') }}</label>

                        </div> 

                        <div class="form-check form-check-inline">                   

                        <input  onclick="document.getElementById('fitjob'.value = 'N/A')" class="form-check-input"onchange="yesnoCheck(this);" name="fittowork"type="radio" id="fittowork" value="No" autocomplete="No" autofocus {{ $asses->fittowork == 'No' ? 'checked' : '' }}>

                        <label style="color: white;" class="form-check-label"for="No">{{ __('No') }}</label>

                        

                        </div> 

						<div class="form-row">
	<div class="form-holder form-holder-2">
    
    <input type="hidden" placeholder="Type Registration Number" value="PCRDP" class="form-control" id="regnum" name="regnum" >
    
    <div class="form-holder form-holder-2">
      <label for="adate" class="required">Registration No:</label>
                           
  </div>
    
   
      <div class="form-row">
  <div class="form-holder form-holder-2">
      <p style="color: white;">PCRDP</p>
  
      </div>
      <div class="form-holder form-holder-1">
    
	  @foreach($regds as $regd)
  <input  required type="text" value= "{{$regd->regdt_id}}" class="form-control" id="regdt" name="regdt" readonly>
                              </div>  
@endforeach
@foreach($regbs as $regb)
								<div class="form-holder form-holder-1">
    
								
  <input  required type="text" value="{{$regb->regd_id}}"  class="form-control" id="regd" name="regd" readonly>
    </div>  
    <div class="form-holder form-holder-1">
	<input  required type="text" value="{{$regb->name}}"  class="form-control" id="regb" name="regb" readonly></div> 
 
  </div> 
  @endforeach
  <div class="form-holder form-holder-1"> <p>-PB-</p></div> 
  <div class="form-holder form-holder-1">
    <input required type="text" placeholder="Type Registration Number"  class="form-control" id="regn" name="regn" value="{{$asses->regn}}" ></div> 
	
  </div>
  @endforeach
<!-- 	  <div class="form-holder form-holder-2">
   <select  required class="form-control" id="regdt" name="regdt">
  <option  value="">Select</option>
    @foreach (App\Models\Regdt::all() as $key => $value)
  <option  value="{{ $value->name }}">{{ $value->name }}</option>
                                  @endforeach
                                  </select>
                                </div>  
  
								<div class="form-holder form-holder-2">
    
  <select required class="form-control" id="regd" name="regd">
  </select>
    </div>  
    <div class="form-holder form-holder-2">
  <select required class="form-control" id="regb" name="regb">
  </select></div> 
  <div class="form-holder form-holder-2">
    <input required type="text" placeholder="Type Registration Number"  class="form-control" id="regn" name="regn" ></div> 
	<div style="color: white;" class="form-holder form-holder-2"> <p>-PB-</p></div> 
  </div> -->
  {{-- comment temporary --}}
  {{-- <input type="hidden" placeholder="Type Registration Number"  class="form-control" id="regn" name="regn" > --}}
  {{-- comment temporary --}}
   
  </div>
  

											@csrf
										</div>
								<p align="center"> <button type="submit" onclick="showDiv()"  class="button button1 submit" >
									<i class="loading-icon fa-lg fas fa-spinner fa-spin hide"></i> &nbsp; 
              <i class="czi-user mr-2 ml-n1"></i>
              <span class="btn-txt">{{ __('Submit') }}</span></button>

			  <div id="welcomeDiv"  style="display:none;" class="answer_list" > Kindly do not refresh the page and not click on any button</div>
									</section>

									

									


          
											</p>
								</div>
					</div>

					</div>
				</div>

								</form>
				<script src="/js/jquery-3.3.1.min.js"></script>
				<script src="/js/jquery.steps.js"></script>
				<script src="/js/main.js"></script>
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
  <script>
	$(document).ready(function() {
  $('#typeofd').on('change', function() {
  var type_id = this.value;
  $("#causeofd").html('');
  $.ajax({
	
  url:"{{url('get-sdisability-by-mdisability')}}",
  type: "post",
  data: {
  type_id: type_id,
  _token: '{{csrf_token()}}' 
  },
  dataType : 'json',
  success: function(result){
  $('#causeofd').html('<option value="">Select Cause of Disability</option>'); 
  $.each(result.causes,function(key,value){
  $("#causeofd").append('<option value="'+value.id+'">'+value.name+'</option>');
  });
//   $('#natureofd').html('<option value="">Select Nature of Disability</option>'); 
//   $.each(result.natures,function(key,value){
//   $("#natureofd").append('<option value="'+value.id+'">'+value.name+'</option>');
//   });
//   $('#prosthisis').html('<option value="">Select Prosthesis</option>'); 
//   $.each(result.natures,function(key,value){
//   $("#prosthisis").append('<option value="'+value.id+'">'+value.name+'</option>');
//   });
//   $('mequip').html('<option value="">Select Prosthesis</option>'); 
//   $.each(result.natures,function(key,value){
//   $("mequip").append('<option value="'+value.id+'">'+value.name+'</option>');
//   });
//   $('#natureofd').html('<option value="">Select Type first</option>'); 
  
//   $('#prosthisis').html('<option value="">Select Type First</option>'); 
  
//   $('#mequip').html('<option value="">Select Type First</option>'); 
  }
  });
  });    
  $('#typeofd').on('change', function() {
  var type_id = this.value;
  $("#natureofd").html('');
  $.ajax({
  url:"{{url('get-type-by-disability')}}",
  type: "post",
  data: {
  type_id: type_id,
  _token: '{{csrf_token()}}' 
  },
  dataType : 'json',
  success: function(result){
  $('#natureofd').html('<option value="">Select Nature of Disability</option>'); 
  $.each(result.natures,function(key,value){
  $("#natureofd").append('<option value="'+value.id+'">'+value.name+'</option>');
  });
  }
  });
  });
	
  $('#typeofd').on('change', function() {
	var type_id = this.value;
	$("#prosthisis").html('');
	$.ajax({
	url:"{{url('get-causes-by-type')}}",
	type: "POST",
	data: {
	type_id: type_id,
	_token: '{{csrf_token()}}'
	},
	dataType : 'json',
	success: function(result){
	$('#prosthisis').html('<option value="">Select Prosthesis</option>');
	$.each(result.prothesiss,function(key,value){
	$("#prosthisis").append('<option value="'+value.id+'">'+value.name+'</option>');
	});
	}
	});
	});
	
	
	$('#typeofd').on('change', function() {
	var type_id = this.value;
	$("#mtreat").html('');
	$.ajax({
	url:"{{url('get-natures-by-type')}}",
	type: "POST",
	data: {
	type_id: type_id,
	_token: '{{csrf_token()}}'
	},
	dataType : 'json',
	success: function(result){
	 $('#mtreat').html('<option value="">Select Medical Treatment</option>');
	$.each(result.mtreatments,function(key,value){
	$("#mtreat").append('<option value="'+value.id+'">'+value.name+'</option>');
	});
	}
	});
	});
	$('#typeofd').on('change', function() {
	var type_id = this.value;
	$("#mequip").html('');
	$.ajax({
	url:"{{url('get-equip-by-type')}}",
	type: "POST",
	data: {
	type_id: type_id,
	_token: '{{csrf_token()}}'
	},
	dataType : 'json',
	success: function(result){
	$('#mequip').html('<option value="">Select Medical Equipments</option>');
	$.each(result.mequipments,function(key,value){
	$("#mequip").append('<option value="'+value.id+'">'+value.name+'</option>');
	});
	}
	});
	});
	});
	</script>
	<script type="text/javascript">
	$(document).ready(function() {
                                                        
                                                        $('#typeofd').ready( function() {
                                                            var type_id = "{{$doc->typeofd}}";
                                                            var c ="{{$doc->causeofd}}";
                                                            $('#causeofd').html('');
                                                            $.ajax({
                                                                url: "{{ url('get-sdisability-by-mdisability') }}",
                                                                type: "post",
                                                                data: {
                                                                    type_id: type_id,
                                                                    _token: '{{ csrf_token() }}'
                                                                },
                                                                dataType: 'json',
                                                                success: function(result) {
                                                                    
                                                                    $('#causeofd').html(
                                                                        '<option value="Not Fill">Select Cause of Disability</option>');
                                                                    $.each(result.causes, function(key, value) {
                                                                            if (c == value.id) {
                                                                                $("#causeofd").append('<option selected="selected" value="' + value.id + '"   >' +
                                                                            value.name +  '</option>');
                                                                            }
                                                                            else {
                                                                                $("#causeofd").append('<option  value="' + value.id + '"   >' +
                                                                            value.name +  '</option>');
                                                                            }
                                                                    });
                                                                }
                                                            });
                                                        });
                                                        $('#typeofd').ready( function() {
                                                            var type_id = "{{$doc->typeofd}}";
                                                            var nature ="{{$doc->natureofd}}";
                                                            $("#natureofd").html('');
                                                            $.ajax({
                                                                url: "{{ url('get-type-by-disability') }}",
                                                                type: "post",
                                                                data: {
                                                                    type_id: type_id,
                                                                    _token: '{{ csrf_token() }}'
                                                                },
                                                                dataType: 'json',
                                                                success: function(result) {
                                                                    $('#natureofd').html(
                                                                        '<option value="Not Fill">Select Nature of Disability</option>');
                                                                    $.each(result.natures, function(key, value) {
                                                                        // $("#natureofd").append('<option value="' + value.id + '">' +
                                                                        //     value.name + '</option>');

                                                                        if (nature == value.id) {
                                                                            $("#natureofd").append('<option selected="selected" value="' +value.id + '"   >' +
                                                                        value.name +  '</option>');
                                                                        }
                                                                        else {
                                                                            $("#natureofd").append('<option  value="' + value.id + '"   >' +
                                                                        value.name +  '</option>');
                                                                        }
                                                                    });
                                                                }
                                                            });
                                                        });

                                                        $('#typeofd').ready( function() {
                                                            var type_id = this.value;
                                                            $("#prosthisis").html('');
                                                            $.ajax({
                                                                url: "{{ url('get-causes-by-type') }}",
                                                                type: "POST",
                                                                data: {
                                                                    type_id: type_id,
                                                                    _token: '{{ csrf_token() }}'
                                                                },
                                                                dataType: 'json',
                                                                success: function(result) {
                                                                    $('#prosthisis').html('<option value="">Select Prosthesis</option>');
                                                                    $.each(result.prothesiss, function(key, value) {
                                                                        $("#prosthisis").append('<option value="' + value.id +
                                                                            '">' + value.name + '</option>');
                                                                    });
                                                                }
                                                            });
                                                        });
                                                        $('#typeofd').ready( function() {
                                                            var type_id = this.value;
                                                            $("#mtreat").html('');
                                                            $.ajax({
                                                                url: "{{ url('get-natures-by-type') }}",
                                                                type: "POST",
                                                                data: {
                                                                    type_id: type_id,
                                                                    _token: '{{ csrf_token() }}'
                                                                },
                                                                dataType: 'json',
                                                                success: function(result) {
                                                                    $('#mtreat').html('<option value="">Select Medical Treatment</option>');
                                                                    $.each(result.mtreatments, function(key, value) {
                                                                        $("#mtreat").append('<option value="' + value.id + '">' +
                                                                            value.name + '</option>');
                                                                    });
                                                                }
                                                            });
                                                        });
                                                        $('#typeofd').ready(function() {
                                                            var type_id = this.value;
                                                            $("#mequip").html('');
                                                            $.ajax({
                                                                url: "{{ url('get-equip-by-type') }}",
                                                                type: "POST",
                                                                data: {
                                                                    type_id: type_id,
                                                                    _token: '{{ csrf_token() }}'
                                                                },
                                                                dataType: 'json',
                                                                success: function(result) {
                                                                    $('#mequip').html(
                                                                        '<option value="">Select Medical Equipments</option>');
                                                                    $.each(result.mequipments, function(key, value) {
                                                                        $("#mequip").append('<option value="' + value.id + '">' +
                                                                            value.name + '</option>');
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

@csrf

