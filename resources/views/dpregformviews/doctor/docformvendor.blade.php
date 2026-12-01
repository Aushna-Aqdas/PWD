<!DOCTYPE html>
<html>

<head>

	{{-- code for multiple select options --}}
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.7.5/css/bootstrap-select.min.css">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/js/bootstrap.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.7.5/js/bootstrap-select.min.js"></script>

	{{--end code for multiple select options --}}

	<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>  -->

	<meta charset="utf-8">
	<title>Registration Form</title>
	<!-- Mobile Specific Metas -->
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
	<!-- Font-->
	<link rel="stylesheet" type="text/css" href="/css/nunito-font.css">
	<link rel="stylesheet" type="text/css" href="/fonts/material-design-iconic-font/css/material-design-iconic-font.min.css">
	<!-- Main Style Css -->
	<link rel="stylesheet" href="/css/style.css" />

	<style>
		table,
		th,
		td {
			border: 1px solid white;
		}
	</style>
	{{-- Code for asterisk --}}
	<style>
		.required:after {
			content: " *";
			color: red;
		}
	</style>
	{{-- end --}}
	<!-- submit <button> css -->
	<style>
		.button {
			background-color: #4CAF50;
			/* Green */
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
						<form class="form-register" id="form-register" action="{{route('medicalreport.oldfilestore')}}" method="post" enctype="multipart/form-data">

							<div id="form-total">

								<!-- SECTION 1 -->
								<h2>
									<span class="step-icon" style="color: white;><i class=" zmdi zmdi-check"></i></span>
									<span class="step-text" style="color: white;">Old Record</span>
								</h2>
								<section>

									{{-- Personal information --}}
									<div class="inner">


										@foreach ($pwdpinfo as $pwdpinfo)


										<input type="hidden" id="pwdpinfos_id" name="pwdpinfos_id" value="{{$pwdpinfo->id}}">

										@endforeach
										@foreach ($docprofiles as $docprofile)
										<input type="hidden" name="docprofile_id" value="{{$docprofile->id}}">
										@endforeach
										@foreach ($adate as $adate)
										<input type="hidden" name="boardnum" value="{{$adate->adate}}">
										<input type="hidden" name="boarddate" value="{{$adate->ddate}}">
										<input type="hidden" name="board_id" value="{{$adate->aboard}}">
										@endforeach

										<input type="hidden" placeholder="Please enter your firstname" class="form-control" id="docfname" value="Not Fill" name="docfname" autocomplete="off">
										<input type="hidden" placeholder="Please enter your lastname" class="form-control" id="doclname" value="Not Fill" name="doclname" autocomplete="off">
										<input type="hidden" name="pmdc" required="" value="Not Fill" autocomplete="off">
										<input type="hidden" placeholder="select date" class="form-control" id="docdate" value="Not Fill" name="docdate" autocomplete="off">
										<input type="hidden" placeholder="natureofd[]" class="form-control" id="natureofd[]" value="Not Fill" name="natureofd[]" autocomplete="off">
										<input type="hidden" placeholder="typeofd[]" class="form-control" id="typeofd[]" value="Not Fill" name="typeofd[]" autocomplete="off">
										<input type="hidden" placeholder="causeofd[]" class="form-control" id="causeofd[]" value="Not Fill" name="causeofd[]" autocomplete="off">
										<input type="hidden" placeholder="prosthisis" class="form-control" id="prosthisis" value="Not Fill" name="prosthisis" autocomplete="off">
										<input type="hidden" placeholder="mequip" class="form-control" id="mequip" value="Not Fill" name="mequip" autocomplete="off">
										<input type="hidden" placeholder="mtreat" class="form-control" id="mtreat" value="Not Fill" name="mtreat" autocomplete="off">
										{{-- <div class="form-holder form-holder-2">
	
	<label for="natureofd" class="required" style="color: white;">Nature of Disability:</label><br>
<select  id="natureofd[]" name="natureofd[]" class="selectpicker form-control" multiple data-max-options="8">
<option value="">Select Nature of Disability</option>
@foreach (App\Models\Natureofd::all() as $key => $value)
<option value="{{ $value->id }}">{{ $value->name }}</option>
										@endforeach

										</select>


									</div> --}}

									{{-- <div class="form-holder form-holder-2">

												<label for="typeofd" class="required" style="color: white;">Type of Disability:</label>
<select  id="typeofd[]" name="typeofd[]" class="selectpicker form-control" multiple data-max-options="8">
<option value="">Select Type of Disability</option>
@foreach (App\Models\Typeofd::all() as $key => $value)
<option value="{{ $value->id }}">{{ $value->name }}</option>

									@endforeach
									</select>


							</div> --}}

							{{-- <div class="form-holder form-holder-2">

												<label for="causeofd" class="required" style="color: white;">Cause of Disability:</label>
												<select  id="causeofd[]" name="causeofd[]" class="selectpicker form-control" multiple data-max-options="5">
												<option value="">Select Cause of Disability</option>
												@foreach (App\Models\Causeofd::all() as $key => $value)
												<option value="{{ $value->id }}">{{ $value->name }}</option>
							@endforeach


					</div>
					--}}
					@csrf
				</div>



				</section>



				<!-- SECTION 4 -->
				<h2>
					<span class="step-icon" style="color: white;><i class=" zmdi zmdi-check"></i></span>
					<span class="step-text" style="color: white;">Files</span>
				</h2>
				<section>


					<body style="background: #fff;">
						<div class="container">
							<div class="row">

								<input type="hidden" name="reportimage" onchange="previewFile(this)" />



								<h4 style="color: #fff;" class="required">Please Upload Medical Report(PDF)</h4>

								<input type="file" id="reportfile" name="reportfile" accept=".pdf,.png,.jpeg,.jpg" onchange="validateFile(event, this)">


								<br>
								<h4 style="color: #fff;" class="required">Please Upload Certificate(PDF)</h4>
								<input type="file" id="reportfile2" name="reportfile2" accept=".pdf,.png,.jpeg,.jpg" onchange="validateFile(event, this)">
								<select required id="regdt" name="regdt">
									<option value="">Select</option>
									@foreach (App\Models\Regdt::all() as $key => $value)
									<option value="{{ $value->name }}">{{ $value->name }}</option>
									@endforeach
								</select>



								<select required id="regd" name="regd">
								</select>


								<select required id="regb" name="regb">
								</select>
								<input required type="text" placeholder="Reg num" id="regn" name="regn">
								<br>
								<sup style="color: antiquewhite">Type the Proper Name of File "DAB-LHR-MMHL-0000.pdf"</sup>






							</div>
						</div>
			</div>
		</div>
		<div>
			<h4 style="color:white"> All Documents Submitted </h4>
			<input type="checkbox" onchange="yesnoCheck1(this);" onclick="onlyOne8(this);" class="button button1" name="all_doc_s" id="all_doc_s" value="YES">
			<label for="all_doc_s"> Yes</label>
			<input type="checkbox" onchange="yesnoCheck1(this);" onclick="onlyOne8(this);" class="button button1" name="all_doc_s" id="all_doc_s" value="NO">
			<label for="all_doc_s"> No</label>

			<div class="missing" id="missing_data" style="display:none">
				<h4 style="color:white">1. DC </h4>
				<input type="checkbox" id="DC" name="DC" value="Yes" onclick="onlyOne(this);">
				<label for="document"> Yes</label>
				<input type="checkbox" id="DC" name="DC" value="No" onclick="onlyOne(this);">
				<label for="document"> No</label>

				<h4 style="color:white">2. AR</h4>
				<input type="checkbox" id="AR" name="AR" value="Yes" onclick="onlyOne1(this);">
				<label for="document"> Yes</label>
				<input type="checkbox" id="AR" name="AR" value="No" onclick="onlyOne1(this);">
				<label for="document"> No</label>

				<h4 style="color:white">3. Scanning</h4>
				<input type="checkbox" id="Scan" name="Scan" value="Yes" onclick="onlyOne2(this);">
				<label for="document"> Yes</label>
				<input type="checkbox" id="Scan" name="Scan" value="No" onclick="onlyOne2(this);">
				<label for="document"> No</label>

				<h4 style="color:white">4. Indexing </h4>
				<input type="checkbox" id="Index" name="Index" value="Yes" onclick="onlyOne3(this);">
				<label for="document"> Yes</label>
				<input type="checkbox" id="Index" name="Index" value="No" onclick="onlyOne3(this);">
				<label for="document"> No</label>

				<h4 style="color:white">5. Profile Picture </h4>
				<input type="checkbox" id="Pic" name="Pic" value="Yes" onclick="onlyOne4(this);">
				<label for="document"> Yes</label>
				<input type="checkbox" id="Pic" name="Pic" value="No" onclick="onlyOne4(this);">
				<label for="document"> No</label>


				<h4 style="color:white">6. CNIC Front </h4>
				<input type="checkbox" id="CNIC_front" name="CNIC_front" value="Yes" onclick="onlyOne5(this);">
				<label for="document"> Yes</label>
				<input type="checkbox" id="CNIC_front" name="CNIC_front" value="No" onclick="onlyOne5(this);">
				<label for="document"> No</label>

				<h4 style="color:white">7. CNIC Back</h4>
				<input type="checkbox" id="CNIC_back" name="CNIC_back" value="Yes" onclick="onlyOne9(this);">
				<label for="document"> Yes</label>
				<input type="checkbox" id="CNIC_back" name="CNIC_back" value="No" onclick="onlyOne9(this);">
				<label for="document"> No</label>


				<h4 style="color:white">8. B-Form </h4>
				<input type="checkbox" id="Bform" name="Bform" value="Yes" onclick="onlyOne6(this);">
				<label for="document"> Yes</label>
				<input type="checkbox" id="Bform" name="Bform" value="No" onclick="onlyOne6(this);">
				<label for="document"> No</label>

				<h4 style="color:white">9. Birth Certificate </h4>
				<input type="checkbox" id="Bcertificate" name="Bcertificate" value="Yes" onclick="onlyOne7(this);">
				<label for="document"> Yes</label>
				<input type="checkbox" id="Bcertificate" name="" value="No" onclick="onlyOne7(this);">
				<label for="document"> No</label>
				<h4 style="color:white">10. Pending at Department </h4>
				<input type="checkbox" id="pendingatdept" name="pendingatdept" value="Yes" onclick="onlyOne10(this);">
				<label for="document"> Yes</label>
				<input type="checkbox" id="pendingatdept" name="pendingatdept" value="No" onclick="onlyOne10(this);">
				<label for="document"> No</label>


			</div>

			</section>

			<p align="center"> <button type="submit" class="button button1">Submit Form</button>
			</p>
		</div>
	</div>

	</div>
	</div>

	</form>
	<script src="/js/jquery-3.3.1.min.js"></script>
	<script src="/js/jquery.steps.js"></script>
	<script>
		function validateFile(event, fileInput) {
			//const fileInput = document.getElementById(fileId);
			const file = fileInput.files[0];

			if (file) {
				const fileType = file.type;
				const validTypes = ['image/png', 'image/jpeg', 'image/jpg', 'application/pdf'];
				if (!validTypes.includes(fileType)) {
					alert('Invalid file type. Only PDF, JPEG, JPG, and PNG are allowed.');
					event.preventDefault();
					fileInput.value = '';
					return false;
				}
			}

			return true;
		}
	</script>
	<!-- <script src="/js/main.js"></script> -->
</body>

</html>
<script>
	function loadPreview(input, id) {
		id = id || '#preview_img';
		if (input.files && input.files[0]) {
			var reader = new FileReader();

			reader.onload = function(e) {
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

			reader.onload = function(e) {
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

			reader.onload = function(e) {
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
				url: "{{url('Regd-b')}}",
				type: "POST",
				data: {
					regdt_id: regdt_id,
					_token: '{{csrf_token()}}'
				},
				dataType: 'json',
				success: function(result) {
					$('#regd').html('<option value="">Select District</option>');
					$.each(result.regds, function(key, value) {
						$("#regd").append('<option value="' + value.name + '">' + value.name + '</option>');
					});
					$('#regb').html('<option value="">Select District First</option>');
				}
			});
		});
		$('#regd').on('change', function() {
			var regd_id = this.value;
			$("#regb").html('');
			$.ajax({
				url: "{{url('Regb')}}",
				type: "POST",
				data: {
					regd_id: regd_id,
					_token: '{{csrf_token()}}'
				},
				dataType: 'json',
				success: function(result) {
					$('#regb').html('<option value="">Select Medical Board</option>');
					$.each(result.regbs, function(key, value) {
						$("#regb").append('<option value="' + value.name + '">' + value.name + '</option>');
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

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
<script>
	window.dataLayer = window.dataLayer || [];

	function gtag() {
		dataLayer.push(arguments);
	}
	gtag('js', new Date());
	gtag('config', 'G-MEJMNHHFKH');
</script>