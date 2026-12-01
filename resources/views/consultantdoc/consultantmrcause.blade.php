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
						
		        <form class="form-register" id="form-register" action="{{ route('consultantmrupdate',$id)}}" method="post" enctype="multipart/form-data">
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

	
	
	
@foreach ($doc as $doc)
	<div class="row justify-content-center">
		<iframe src="{{ asset('/verificationc/certificate/'.$doc->reportfile2) }}" width="120%" height="100%">
				This browser does not support PDFs. Please download the PDF to view it: <a href="{{ asset('folder/file_name.pdf') }}">Download PDF</a>
		</iframe>
	</div>
<input type ="hidden" name = "docfname" value="{{$doc->docfname}}">
<input type ="hidden" name = "doclname" value="{{$doc->doclname}}">
<input type ="hidden" name = "pmdc" value="{{$doc->pmdc}}">
<input type ="hidden" name = "docdate" value="{{$doc->docdate}}">

<input type ="hidden" name = "prosthisis" value="{{$doc->prosthisis}}">
<input type ="hidden" name = "mequip" value="{{$doc->mequip}}">
<input type ="hidden" name = "mtreat" value="{{$doc->mtreat}}">
	<input type ="hidden" name = "board_id" value="{{$doc->board_id}}">

	<div class="form-row">
	<div class="form-holder form-holder-2">
	<label for="typeofd" class="required">Select type of Disability</label>
	<select class="form-control" id="typeofd" name="typeofd">
<option value="">Select Type of Disability</option>
                                                                @foreach (App\Models\Type::all() as $key => $value)
                                                                <option value="{{ $value->id }}" {{ ($doc->typeofd == $value->id ? "selected":"") }}>{{ $value->name }}</option>
                                                                @endforeach
							
	</select>
	</div>
</div>
<div class="form-row">
	<div class="form-holder form-holder-2">
	<label for="natureofd" class="required">Select nature of Disability</label>
	<select class="form-control" id="natureofd" name="natureofd">
	
							
	</select>
	</div>
</div>
<div class="form-row">
	<div class="form-holder form-holder-2">
	<label for="causeofd" class="required">Select Cause of Disability</label>
	<select class="form-control" id="causeofd" name="causeofd">
	
							
	</select>
	</div>
</div>





											@csrf
										</div>
						@endforeach		
										<p align="center"> <button type="submit"   class="button button1" >Submit Form</button>

									</section>

									

									<!-- SECTION 4 -->
									{{-- <h2>
										<span class="step-icon"><i class="zmdi zmdi-check"></i></span>
										<span class="step-text">Files</span>
									</h2>
									<section>
									

									<body style="background: #fff;">
				<div class="container">
					<div class="row">

					<h4 style="color: #fff;" class="required">Choose Report in JPEG/PNG</h4>
					<input type="file"  name="reportimage" id="reportimage"  onchange="previewFile(this)" accept=".png,.jpg,.jpeg" onchange="validateFile(event, 'reportimage')"/>
					<img id="previewImgcb" style="color: white;" alt="profile image" style="max-width: 130px; margin-top: 20px;" />


							<h4 style="color: #fff;" class="required">Please Upload Medical Report</h4>

								<input type="file" id="reportfile" name="reportfile" accept=".png,.jpg,.jpeg,.pdf" onchange="validateFile(event, 'reportfile')"> --}}

							{{-- <h4 style="color: #fff;" class="required">Please Upload Medical Report</h4> --}}

							

							
						</div>
					</div>
				</div>
										</div>
										<div>
									{{-- </section> --}}

          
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
                function validateFile(event, fileId) {
                    const fileInput = document.getElementById(fileId);
                    const file = fileInput.files[0];


                    if (file) {
                        const fileType = file.type;
                        const validTypes = ['image/png', 'image/jpeg', 'image/jpg' , 'application/pdf'];
                        if (!validTypes.includes(fileType)) {
                            alert('Invalid file type. Only PDF , JPEG, JPG, and PNG are allowed.');
                            event.preventDefault();
                            fileInput.value = '';
                            return false;
                        }
                    }

                    return true;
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
                                                    // On Change
                                                    $(document).ready(function() {
                                                        $('#typeofd').on('change', function() {
                                                            var type_id = this.value;
                                                            console.log('type_id');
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
                                                                        '<option value="">Select Cause of Disability</option>');
                                                                    $.each(result.causes, function(key, value) {
                                                                        $("#causeofd").append('<option value="' + value.id + '">' +
                                                                            value.name + '</option>');
                                                                    });

                                                                }
                                                            });
                                                        });
                                                        $('#typeofd').on('change', function() {
                                                            var type_id = this.value;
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
                                                                        '<option value="">Select Nature of Disability</option>');
                                                                    $.each(result.natures, function(key, value) {
                                                                        $("#natureofd").append('<option value="' + value.id + '">' +
                                                                            value.name + '</option>');
                                                                    });
                                                                }
                                                            });
                                                        });

                                                        $('#typeofd').on('change', function() {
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


                                                        $('#typeofd').on('change', function() {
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
                                                        $('#typeofd').on('change', function() {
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
                                                    // Ready 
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
                                                                url: "{{ url('REGD-B') }}",
                                                                type: "POST",
                                                                data: {
                                                                    regdt_id: regdt_id,
                                                                    _token: '{{ csrf_token() }}'
                                                                },
                                                                dataType: 'json',
                                                                success: function(result) {
                                                                    $('#regd').html('<option value="">Select District</option>');
                                                                    $.each(result.regds, function(key, value) {
                                                                        $("#regd").append('<option value="' + value.name + '">' +
                                                                            value.name + '</option>');
                                                                    });
                                                                    $('#regb').html('<option value="">Select District First</option>');
                                                                }
                                                            });
                                                        });
                                                        $('#regd').on('change', function() {
                                                            var regd_id = this.value;
                                                            $("#regb").html('');
                                                            $.ajax({
                                                                url: "{{ url('REGB') }}",
                                                                type: "POST",
                                                                data: {
                                                                    regd_id: regd_id,
                                                                    _token: '{{ csrf_token() }}'
                                                                },
                                                                dataType: 'json',
                                                                success: function(result) {
                                                                    $('#regb').html('<option value="">Select Medical Board</option>');
                                                                    $.each(result.regbs, function(key, value) {
                                                                        $("#regb").append('<option value="' + value.name + '">' +
                                                                            value.name + '</option>');
                                                                    });
                                                                }
                                                            });
                                                        });
                                                    });
                                                </script>

@csrf

