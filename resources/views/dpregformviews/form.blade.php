<!DOCTYPE html>
<html>

<head>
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
</head>

<body>
	<div class="page-content">
		<div class="wizard-v5-content">
			<div class="wizard-form">
				<form class="form-register" id="form-register" action="#" method="post">
					<div id="form-total">

						<!-- SECTION 1 -->
						<h2>
							<span class="step-icon"><i class="zmdi zmdi-check"></i></span>
							<span class="step-text">1: Personal Information</span>
						</h2>
						<section>

							<!-- imageupload section -->

							<br>
							<div class="container">
								<div class="row">
									<div class="col-sm-2 imgUp">
										<div class="imagePreview"></div>
										<label class="btn btn-primary">
											Upload<input type="file" class="uploadFile img" value="Upload Photo" id="img" accept=".png,.jpg,.jpeg" onchange="validateFile(event, 'img')">
										</label>
									</div><!-- col-2 -->
									<i class="fa fa-plus imgAdd"></i>
								</div><!-- row -->
							</div><!-- container -->


							<!-- imageupload section -->




							<div class="inner">
								<div class="form-row">
									<div class="form-holder">
										<label for="firstname">First Name</label>
										<input type="text" placeholder="Please enter your firstname" class="form-control" id="firstname" name="firstname" autocomplete="off" value="{{old('firstname') ?? $pwdpinfo->firstname}}">
									</div>
									<div class="form-holder">
										<label for="lastname">Last Name</label>
										<input type="text" placeholder="Please enter your lastname" class="form-control" id="lastname" name="lastname">
									</div>
									<div class="form-holder">
										<label for="fathername">Father Name</label>
										<input type="text" placeholder="Please enter your fathertname" class="form-control" id="fathername" name="fathername">
									</div>
									<div class="form-holder">
										<label for="spousename">Spouse Name</label>
										<input type="text" placeholder="Please enter your spousename" class="form-control" id="spousename" name="spousename">
									</div>
								</div>
								<div class="form-row">
									<div id="radio">
										<label for="gender">Gender:</label>
										<input type="radio" name="gender" value="Male" checked> Male
										<input type="radio" name="gender" value="Female"> Female
									</div>
								</div>
								<div class="form-row form-row-date">
									<div class="form-holder form-holder-2">
										<label for="cnic" class="special-label">CNIC</label>
										<input type="text" data-inputmask="'mask': '99999-9999999-9'" placeholder="XXXXXXXXXXXXX" name="cnic" required="">
									</div>
								</div>
								<div class="form-row">
									<div class="form-holder form-holder-2">
										<label for="agrgroup" class="special-label">Age Group:</label>
										<select name="agegroup" id="agegroup" class="form-control">
											<option selected disabled>Please Select your Age</option>
											<option value="0-5">0-5</option>
											<option value="6-10">6-10</option>
											<option value="11-15">11-15</option>
											<option value="16-20">16-20</option>
											<option value="21-25">21-25</option>
											<option value="26-30">26-30</option>
											<option value="31-35">31-35</option>
											<option value="36-40">36-40</option>
											<option value="41-45">41-45</option>
											<option value="46-50">46-50</option>
											<option value="51-55">51-55</option>
											<option value="56-60">56-60</option>
											<option value="61-65">61-65</option>
											<option value="66-70">66-70</option>
											<option value="71-75">71-75</option>
											<option value="76-100">76-100</option>
											<option value="101-120">101-120</option>
										</select>
									</div>
								</div>
								<div class="form-row form-row-date">
									<div class="form-holder form-holder-2">
										<label for="dobdate" class="special-label">Date of Birth:</label>
										<select name="dobdate" id="dobdate" class="form-control">
											<option value="15" selected>15</option>
											<option value="16">16</option>
											<option value="17">17</option>
											<option value="18">18</option>
											<option value="19">19</option>
										</select>
										<select name="dobmonth" id="dobmonth" class="form-control">
											<option value="Jan" selected>Jan</option>
											<option value="Feb">Feb</option>
											<option value="Mar">Mar</option>
											<option value="Apr">Apr</option>
											<option value="May">May</option>
										</select>
										<select name="dobyear" id="dobyear" class="form-control">
											<option value="2018" selected>2018</option>
											<option value="2017">2017</option>
											<option value="2016">2016</option>
											<option value="2015">2015</option>
											<option value="2014">2014</option>
											<option value="2013">2013</option>
										</select>
									</div>
								</div>
								<div class="form-row">
									<div class="form-holder form-holder-2">
										<label for="qualification" class="special-label">Qualification:</label>
										<select name="qualification" id="qualification" class="form-control">
											<option disabled selected>Please Select any option</option>
											<option value="16">18 years</option>
											<option value="17">16 years</option>
											<option value="18">14 years</option>
											<option value="19">12 years</option>
										</select>
									</div>
								</div>
								<div class="form-row">
									<div class="form-holder form-holder-2">
										<label for="maritalstatus" class="special-label">Marital Status:</label>
										<select name="maritalstatus" id="maritalstatus" class="form-control">
											<option disabled selected>Please Select any option</option>
											<option value="16">Married</option>
											<option value="17">widow</option>
											<option value="18">Divorced</option>
											<option value="19">Single</option>
										</select>
									</div>
								</div>
								<div class="form-row">
									<div class="form-holder form-holder-2">
										<label for="depfamily" class="special-label">No. of dependent family:</label>
										<select name="depfamily" id="depfamily" class="form-control">
											<option disabled selected>Please Select any option</option>
											<option value="16">1</option>
											<option value="17">2</option>
											<option value="18">3</option>
											<option value="19">4</option>
										</select>
									</div>
								</div>
								<div class="form-row">
									<div class="form-holder form-holder-2">
										<label for="religion" class="special-label">Religion:</label>
										<select name="religion" id="religion" class="form-control">
											<option disabled selected>Please Select any option</option>
											<option value="16">Muslim</option>
											<option value="17">Non-Muslim</option>
										</select>
									</div>
								</div>
								<div class="form-row">
									<div class="form-holder form-holder-2">
										<label for="typeofd">Type of Disability:</label>
										<select for="typeofd" name="typeofd" id="address" class="form-control">
											<option disabled selected>Select the Type</option>
											<option value="15">Vision Impairment</option>
											<option value="16">Deaf or Dard of Hearing</option>
											<option value="17">Mental Health Conditions</option>
											<option value="18">Intellectual Disability</option>
											<option value="19">Acquired Brain Injury</option>
											<option value="19">Autism Spectrum Disorder</option>
											<option value="19">Physical Disability</option>
										</select>
									</div>
								</div>
								<div class="form-row">
									<div class="form-holder form-holder-2">
										<label for="causeofd">Cause of Disability:</label>
										<select for="causeofd" name="causeofd" id="causeofd" class="form-control">
											<option disabled selected>Select the Cause</option>
											<option value="15">Cancer</option>
											<option value="16">Accident</option>
											<option value="17">Diabetes</option>
											<option value="18">Heart Disease</option>
											<option value="19">Mental Health Problems</option>
											<option value="19">Depression</option>
											<option value="19">Disorder</option>
										</select>
									</div>
								</div>
								<div class="form-row">
									<div class="form-holder form-holder-2">
										<label for="paddress">Permanent Address</label>
										<input type="text" placeholder="house no, street, city" class="form-control" id="paddress" name="paddress">
										<span><i class="zmdi zmdi-pin"></i></span>
									</div>
								</div>
								<div class="form-row">
									<div class="form-holder form-holder-2">
										<label for="nationality">Natinality:</label>
										<select for="nationality" name="nationality" id="nationality" class="form-control">
											<option disabled selected>Select the Natinality</option>
											<option value="15">Pakistan</option>
											<option value="16">Afghanistan</option>
											<option value="17">Australia</option>
											<option value="18">Belgium</option>
											<option value="19">Brazil</option>
											<option value="19">Canada</option>
											<option value="19">Egypt</option>
										</select>
									</div>
								</div>
								<div class="form-row">
									<div class="form-holder form-holder-2">
										<label for="district">District of Domicile:</label>
										<select for="district" name="district" id="district" class="form-control">
											<option selected>Select the District</option>
											<option value="15">Lahore</option>
											<option value="16">Gujranwala</option>
											<option value="17">Sargodha</option>
											<option value="18">Mandibahaudin</option>
											<option value="19">Sialkot</option>
											<option value="19">Gujrat</option>
											<option value="19">Vehari</option>
										</select>
									</div>
								</div>

								<div class="form-row">
									<div class="form-holder form-holder-3">
										<label for="phone">Phone Number</label>
										<input type="text" placeholder="+92xxxxxxxxxx" class="form-control" id="phone" name="phone">
									</div>

									<div class="form-row form-row-date">
										<div class="form-holder form-holder-2">
											<label for="regdate" class="special-label">Date of Registration:</label>
											<select name="regdate" id="regdate" class="form-control">
												<option value="15" selected>15</option>
												<option value="16">16</option>
												<option value="17">17</option>
												<option value="18">18</option>
												<option value="19">19</option>
											</select>
											<select name="regmonth" id="regmonth" class="form-control">
												<option value="Jan" selected>Jan</option>
												<option value="Feb">Feb</option>
												<option value="Mar">Mar</option>
												<option value="Apr">Apr</option>
												<option value="May">May</option>
											</select>
											<select name="regyear" id="regyear" class="form-control">
												<option value="2018" selected>2018</option>
												<option value="2017">2017</option>
												<option value="2016">2016</option>
												<option value="2015">2015</option>
												<option value="2014">2014</option>
												<option value="2013">2013</option>
											</select>
										</div>
									</div>
								</div>
						</section>
						<!-- SECTION 2 -->
						<h2>
							<span class="step-icon"><i class="zmdi zmdi-check"></i></span>
							<span class="step-text">2: Education</span>
						</h2>
						<section>
							<div class="inner">
								<div class="form-row">
									<div class="form-holder">
										<label for="uniname">Name of Institute:</label>
										<input type="text" placeholder="Enter University/Board name" class="form-control input-step-2" id="uniname" name="uniname">
										<span><i class="zmdi zmdi-search"></i></span>
									</div>
									<div class="form-holder">
										<label for="degreename">Degree Title:</label>
										<input type="text" placeholder="Please enter degree title" class="form-control input-step-2" id="degreename" name="degreename">
									</div>
								</div>
								<div class="form-row">
									<div class="form-holder form-holder-2">
										<label for="majorsub">Major Subject:</label>
										<input type="text" placeholder="Please enter major subjects" class="form-control input-step-2" id="majorsub" name="majorsub">
									</div>
								</div>

								<div class="form-row">
									<div class="form-holder form-holder-2">
										<label for="grade">Divion Grade:</label>
										<input type="text" placeholder="Grade/CGPA" class="form-control input-step-2" id="grade" name="grade">

									</div>
								</div>
								<div class="form-row form-row-date form-row-step-2">
									<div class="form-holder form-holder-2">
										<label for="passingyear" class="special-label">Passing Year:</label>

										<select name="passingyearyear" id="passingyearyear" class="form-control">
											<option value="2018" selected>2018</option>
											<option value="2017">2017</option>
											<option value="2016">2016</option>
											<option value="2015">2015</option>
											<option value="2014">2014</option>
											<option value="2013">2013</option>
										</select>
									</div>
								</div>
							</div>
							<div class="inner">
								<h2>Qualification</h2>
							</div>



							<div class="form-row table-responsive">
								<table id="productTable" class="table table-bordered table-condensed table-striped" style="width:100%">
									<thead>
										<tr>
											<th>Name of Institute</th>
											<th>Degree Title</th>
											<th>Major Subject</th>
											<th>Divion Grade</th>
											<th>Passing Year</th>
										</tr>
									</thead>
								</table>
							</div>



							<div class="col-xs-12">
								<button type="button" id="updateButton" class="btn btn-primary" onclick="productUpdate();">
									Add
								</button>
							</div>


							<script>
								function validateMultipleFile(event, fileId) {
									const fileInput = document.getElementById(fileId);
									const files = fileInput.files;

									const validTypes = ['image/png', 'image/jpeg', 'image/jpg'];

									for (let i = 0; i < files.length; i++) {
										const file = files[i];
										const fileType = file.type;

										if (!validTypes.includes(fileType)) {
											alert('Invalid file type. Only JPEG, JPG, and PNG are allowed.');
											event.preventDefault();
											fileInput.value = '';
											return false;
										}
									}

									return true;
								}
							</script>


							<script>
								function validateFile(event, fileId) {
									const fileInput = document.getElementById(fileId);
									const file = fileInput.files[0];


									if (file) {
										const fileType = file.type;
										const validTypes = ['image/png', 'image/jpeg', 'image/jpg', 'application/pdf'];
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


							<script>
								function productUpdate() {
									if ($("#uniname").val() != null &&
										$("#uniname").val() != '') {
										// Add product to Table
										productAddToTable();

										// Clear form fields
										formClear();

										// Focus to product name field
										$("#productname").focus();
									}
								}

								// Add product to <table>
								function productAddToTable() {
									// First check if a <tbody> tag exists, add one if not
									if ($("#productTable tbody").length == 0) {
										$("#productTable").append("<tbody></tbody>");
									}

									// Append product to the table
									$("#productTable tbody").append(
										"<tr>" +
										"<td>" + $("#uniname").val() + "</td>" +

										"<td>" + $("#degreename").val() + "</td>" +
										"<td>" + $("#majorsub").val() + "</td>" +
										"<td>" + $("#grade").val() + "</td>" +
										"<td>" + $("#passingyearyear").val() + "</td>" +
										"</tr>"
									);
								}

								// Clear form fields
								function formClear() {
									$("#uniname").val("");
									$("#degreename").val("");
									$("#majorsub").val("");
									$("#grade").val("");
									$("#passingyear").val("");

								}
							</script>
						</section>
						<!-- SECTION 3 -->
						<h2>
							<span class="step-icon"><i class="zmdi zmdi-check"></i></span>
							<span class="step-text">Experience</span>
						</h2>
						<section>
							<div class="inner">
								<div class="form-row">
									<div class="form-holder">
										<label for="companyname">Company/Institute Name:</label>
										<input type="text" placeholder="Enter Company/Institute name" class="form-control input-step-2" id="companyname" name="companyname">
										<span><i class="zmdi zmdi-search"></i></span>
									</div>
									<div class="form-holder">
										<label for="specializtion">Detail of Specialization:</label>
										<input type="text" placeholder="Please enter detail of Specialization" class="form-control input-step-2" id="specializtion" name="specializtion">
									</div>
								</div>
								<div class="form-row">
									<div class="form-holder form-holder-2">
										<label for="occupation">Detail of Occupation:</label>
										<input type="text" placeholder="Please enter detail of Occupation" class="form-control input-step-2" id="occupation" name="occupation">
									</div>
								</div>

								<div class="form-row form-row-date form-row-step-2">
									<div class="form-holder form-holder-2">
										<label for="passingyear" class="special-label">Post Held Year:</label>
									</div>
								</div>
								<div class="form-row form-row-date form-row-step-2">
									<div class="form-holder form-holder-2">
										<label for="passingyear" class="special-label">From:</label>
										<!-- <select name="passingyeardate" id="passingyeardate" class="form-control">
											<option value="15" selected>15</option>
											<option value="16">16</option>
											<option value="17">17</option>
											<option value="18">18</option>
											<option value="19">19</option>
										</select>
										<select name="passingyearmonth" id="passingyearmonth" class="form-control">
											<option value="Jan" selected>Jan</option>
											<option value="Feb">Feb</option>
											<option value="Mar">Mar</option>
											<option value="Apr">Apr</option>
											<option value="May">May</option>
										</select> -->
										<select name="passingyearyear" id="postheldyearf" class="form-control">
											<option value="2018" selected>2018</option>
											<option value="2017">2017</option>
											<option value="2016">2016</option>
											<option value="2015">2015</option>
											<option value="2014">2014</option>
											<option value="2013">2013</option>
										</select>


										<label for="passingyear" class="special-label">
											To:</label>
										<!-- <select name="passingyeardate" id="passingyeardate" class="form-control">
											<option value="15" selected>15</option>
											<option value="16">16</option>
											<option value="17">17</option>
											<option value="18">18</option>
											<option value="19">19</option>
										</select>
										<select name="passingyearmonth" id="passingyearmonth" class="form-control">
											<option value="Jan" selected>Jan</option>
											<option value="Feb">Feb</option>
											<option value="Mar">Mar</option>
											<option value="Apr">Apr</option>
											<option value="May">May</option>
										</select> -->
										<select name="passingyearyear" id="postheldyeart" class="form-control">
											<option value="2018" selected>2018</option>
											<option value="2017">2017</option>
											<option value="2016">2016</option>
											<option value="2015">2015</option>
											<option value="2014">2014</option>
											<option value="2013">2013</option>
										</select>
									</div>
								</div>
								<div class="form-row">
									<div class="form-holder form-holder-2">
										<label for="achivements">Achivements:</label>
										<input type="text" placeholder="Please enter detail of Achivements" class="form-control input-step-2" id="achivements" name="achivements">
									</div>
								</div>
								<div class="form-row">
									<div class="form-holder form-holder-2">
										<label for="suitablejob">Job for which you consider yourself fit:</label>
										<input type="text" placeholder="Job name for which you consider yourself fit" class="form-control input-step-2" id="suitablejob" name="suitablejob">
									</div>
								</div>



							</div>
							<div class="inner">
								<h2>3: Experience</h2>
							</div>



							<div class="form-row table-responsive">
								<table id="productTable1" class="table table-bordered table-condensed table-striped" style="width:100%">
									<thead>
										<tr>
											<th>Company/Institute Name</th>
											<th>Detail of Specialization</th>
											<th>Detail of Occupation</th>
											<th>Post Held Year From:</th>
											<th>Post Held Year To:</th>
											<th>Achivements</th>
											<th>Suitable Job</th>
										</tr>
									</thead>
								</table>
							</div>



							<div class="col-xs-12">
								<button type="button" id="updateButton" class="btn btn-primary" onclick="productUpdate1();">
									Add
								</button>
							</div>

							<script>
								function productUpdate1() {
									if ($("#companyname").val() != null &&
										$("#companyname").val() != '') {
										// Add product to Table
										productAddToTable1();

										// Clear form fields
										formClear();

										// Focus to product name field
										$("#companyname").focus();
									}
								}

								// Add product to <table>
								function productAddToTable1() {
									// First check if a <tbody> tag exists, add one if not
									if ($("#productTable1 tbody").length == 0) {
										$("#productTable1").append("<tbody></tbody>");
									}

									// Append product to the table
									$("#productTable1 tbody").append(
										"<tr>" +
										"<td>" + $("#companyname").val() + "</td>" +

										"<td>" + $("#specializtion").val() + "</td>" +
										"<td>" + $("#occupation").val() + "</td>" +
										"<td>" + $("#postheldyearf").val() + "</td>" +
										"<td>" + $("#postheldyeart").val() + "</td>" +
										"<td>" + $("#achivements").val() + "</td>" +
										"<td>" + $("#suitablejob").val() + "</td>" +
										"</tr>"
									);
								}

								// Clear form fields
								function formClear() {
									$("#companyname").val("");
									$("#specializtion").val("");
									$("#occupation").val("");
									$("#postheldyearf").val("");
									$("#postheldyeart").val("");
									$("#achivements").val("");
									$("#suitablejob").val("");
								}
							</script>





						</section>
						<!-- SECTION 4 -->
						<h2>
							<span class="step-icon"><i class="zmdi zmdi-check"></i></span>
							<span class="step-text">4: Files</span>
						</h2>
						<section>

							<body style="background: #fff;">
								<div class="container">
									<div class="row">

										<h4 style="color: #fff;">Please Upload CNIC Front and Back</h4>
										<form method="POST" action="upload.php" enctype="multipart/form-data">
											<input type="file" id="cnic" name="file[]" multiple accept=".png,.jpg,.jpeg,.pdf" onchange="validateMultipleFile(event, 'cnic')">
											<input class="button-primary" type="submit" value="Submit">
										</form>
									</div>
									<h4 style="color: #fff;">Please Upload Degrees/ Diploma</h4>
									<form method="POST" action="upload.php" enctype="multipart/form-data">
										<input type="file" name="file[]" id="degree" multiple accept=".png,.jpg,.jpeg,.pdf" onchange="validateMultipleFile(event, 'degree')">
										<input class="button-primary" type="submit" value="Submit">
									</form>
									<h4 style="color: #fff;">Please Upload Certificates</h4>
									<form method="POST" action="upload.php" enctype="multipart/form-data">
										<input type="file" id="certifile" name="file" accept=".png,.jpg,.jpeg,.pdf" onchange="validateFile(event, 'certifile')">
										<input class="button-primary" type="submit" value="Submit">
									</form>
									<h4 style="color: #fff;">Please Upload Experience letter</h4>
									<form method="POST" action="upload.php" enctype="multipart/form-data">
										<input type="file" id="exp" name="file[]" multiple accept=".png,.jpg,.jpeg,.pdf" onchange="validateMultipleFile(event, 'exp')">
										<input class="button-primary" type="submit" value="Submit">
									</form>
									<!-- <h4>Only PDF Upload Form</h4>
                <form method="POST" action="upload.php" enctype="multipart/form-data">
                    <input type="file" multiple name="file[]" accept="application/pdf">
                    <input class="button-primary" type="submit" value="Submit">
                </form>
                <h4>Only Files Less than 5 Mb</h4>
                <form method="POST" action="upload.php" enctype="multipart/form-data">
                    <input type="file" multiple name="file[]" data-maxfilesize="5000000">
                    <input class="button-primary" type="submit" value="Submit">
                </form>
                <h4>File List Layout</h4>
                <form method="POST" action="upload.php" enctype="multipart/form-data">
                    <input type="file" name="file[]" multiple data-layout="list">
                    <input class="button-primary" type="submit" value="Submit">
                </form> -->
								</div>
					</div>
			</div>

		</div>

		</section>
	</div>
	</form>

	</div>
	</div>
	</div>
	<script src="/js/jquery-3.3.1.min.js"></script>
	<script src="/js/jquery.steps.js"></script>
	<script src="/js/main.js"></script>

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

</body>

</html>