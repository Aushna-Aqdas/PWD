<head>
  <style type="text/css">
    body {
      font-family: Helvetica, sans-serif;
    }

    h1,
    h2,
    h3 {
      margin-top: 0;
      margin-bottom: 0;
    }

    Z form {
      margin-top: 15px;
    }

    form input {
      margin-right: 15px;
    }

    #results {
      display: inline-block;
      margin: 20px;
      padding: 20px;
      border: 1px solid;
      background: #ccc;
    }

    .hide {
      display: none;
    }
  </style>

  <!-- webcame link -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.25/webcam.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" />
  <link rel="stylesheet" href="cam/assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="cam/assets/css/layout.css" />
  <link rel="stylesheet" href="cam/assets/css/font-awesome.min.css" />
  <link rel="stylesheet" href="cam/cropper/cropper.css" />
  <link rel="stylesheet" href="{{asset('css/Bootstrap1.css')}}">
  <script>
    //for discharge candidates
    function ffavTutorial() {
      var mylistf = document.getElementById("myListf");
      document.getElementById("ffavourite").value = mylistf.options[mylistf.selectedIndex].text;
    }
  </script>
  <script>
    //for discharge candidates
    function lfavTutorial() {
      var mylistl = document.getElementById("myListl");
      document.getElementById("ffavourite").value = mylistl.options[mylistf.selectedIndex].text;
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
  <style>
    * {
      box-sizing: border-box;


    }

    body {

      background-color: #172046;
    }

    #regForm {
      background-color: ;
      margin: 20px auto;
      font-size: 14px;
      font-family: Raleway;
      padding: 15px;
      width: 80%;
      height: 10%;
      min-width: 300px;
      border: px solid #5ca58f !important;
    }

    .required:after {
      content: " *";
      color: red;
    }

    h3 {


      color: #343a40;
      padding-top: 20px;

      margin: 0px;
    }

    h6 {
      text-align: center;
      padding-bottom: 10px;
      margin: 10px;
      color: #fff;

    }

    input.text {
      display: block !important;
    }

    input {


      padding: 0.375rem 0.75rem !important;
      width: 100% !important;
      font-size: 14px !important;
      font-family: Raleway !important;
      border: 1px solid #f0cb77 !important;


    }

    input.radio {


      width: 100%;
      font-size: 12px;
      font-family: Raleway;
      border: .5px solid #aaaaaa;


    }

    /* Mark input boxes that gets an error on validation: */
    input.invalid {
      background-color: #ffdddd;
    }

    /* Hide all steps by default: */
    .tab {
      display: none;
    }

    button {
      padding: 0.375rem 0.75rem !important;
      width: 100%;
      font-size: 14px !important;
      border: 3px solid #f0cb77 !important;

      font-family: Raleway;
      cursor: pointer;
    }

    button:hover {
      opacity: 0.8;
    }

    #prevBtn {
      background-color: #bbbbbb;
    }

    /* Make circles that indicate the steps of the form: */
    .step {
      height: 50px;
      width: 200px;
      margin: 5px 5px;
      background-color: #fff;
      padding-top: 10px;
      padding-bottom: 10px;
      display: inline-block;
      opacity: 0.5;
      border: 3px solid #5ca58f !important;
    }

    .step.active {
      opacity: 1;
    }

    /* Mark the steps that are finished and valid: */
    .step.finish {
      background-color: #4CAF50;
    }

    label {
      cursor: pointer;
      color: #ffffff;
      /* Style as you please, it will become the visible UI component. */
    }


    .profile-pic {


      display: block;

      content: " *";
      color: red;

    }

    .form-valid {
      opacity: 0.5;
    }

    .form-control-label abbr {
      text-decoration: none;
      font-weight: normal;
    }

    .file-upload {
      display: none;
    }

    .circle {
      border-radius: 1000px !important;

      overflow: hidden;
      padding-top: px;
      margin-top: 10px;
      margin-bottom: 10px;
      width: 128px;
      height: 128px;
      border: 5px solid #fff;

      position: relative;

    }

    img {
      max-width: 100%;
      height: auto;
      display: block;
    }

    .p-image {
      position: relative;
      display: block;
      top: 100px;

      color: #202933;
      transition: all .3s cubic-bezier(.175, .885, .32, 1.275);
    }

    .Mcf-image {
      position: relative;
      top: 100px;
      left: 400px;
      color: #202933;
      transition: all .3s cubic-bezier(.175, .885, .32, 1.275);
    }

    .p-image:hover {
      transition: all .3s cubic-bezier(.175, .885, .32, 1.275);
    }

    .upload-button {
      font-size: 1.2em;
    }

    .upload-button:hover {
      transition: all .3s cubic-bezier(.175, .885, .32, 1.275);
      color: #999;
    }

    < !-- age calculator -- !>#main_container {
      width: 400px;
      margin: 20px;
      margin-left: auto;
      margin-right: auto;
      padding: 30px;
      font-family: sans-serif;
      border-radius: 20px;
      border: 3px solid #999;
    }

    #birth_date_input,
    #age_container {
      text-align: center;
      margin: 10px;
      margin-left: auto;
      margin-right: auto;
    }

    #age_container {

      padding-top: 0px;
      border-radius: 25px;
      border: 1px solid #000;
      height: 30px;
      background: #EEE;
      font-size: 14px;

    }

    #calculate {
      cursor: pointer;
      text-align: center;
      width: 150px;
      padding: 3px;
      margin: 15px;
      margin-left: auto;
      margin-right: auto;
      border: 1px solid #999;
      border-radius: 10px;
      background: #FFD119;
      background: -webkit-gradient(linear, left top, left bottom, from(#FFD119), to(#E6B800));
      background: -moz-linear-gradient(top, #FFD119, #E6B800);
      font-weight: bold;
      height: 28px;

    }

    #calculate:hover {
      background: -webkit-gradient(linear, left top, left bottom, from(#E6B800), to(#FFD119));
      background: -moz-linear-gradient(top, #E6B800, #FFD119);
      margin-top: 30px;
      height: 25px;

    }

    #calculate:active {

      padding-top: 10px;
      height: 28px;

    }

    #age {
      padding: 3px;


    }

    html {
      background: ;
    }

    .table-bordered {
      border-width: 1px 1px 1px 0px;
      border-style: solid solid solid none;
      border-color: #DDD #DDD #DDD -moz-use-text-color;
      border-collapse: collapse;
      border-radius: 4px;
      font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
    }

    .table-bordered th,
    .table-bordered td {
      min-width: 150px;
      padding: 8px;
      line-height: 20px;
      text-align: left;
      vertical-align: top;
      border: 1px solid #DDD;
    }

    .table-bordered th {
      background-color: #006A72;
      color: #ffffff;
    }

    td.delete_row {
      text-align: center;
    }

    .delete_row:hover {
      color: red;
      cursor: pointer;
    }
  </style>
</head>


<body>

  <!--<div>
<a href="/index"><button class="button" style="background-color:blue;">BACK</button></a>
</div>-->

  <div class="page-content">

    <div class="wizard-v5-content">

      <div class="wizard-form">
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
        <form class="form-register" id="regForm" action="{!! route('visession1') !!}" enctype="multipart/form-data" method="POST">
          {{ csrf_field() }}

          <!------------------------ SECTION 1 ------------------------------------------->
          <h3 style="text-align: center; color:#fff;">DRTC(District rehabilitation & Training Committee)</h3>

          <input type="hidden" name="pwdpinfos_id" value="{{ Session::get('pwdpinfos_id') }}">

          <!-- <input type="hidden" name="aid" value = "{{ Session::get('aid') }}">
           <input type="hidden" name="dname" value = "{{ Session::get('dname') }}"> -->

          <input type="hidden" name="district" value="{{ Session::get('district') }}">
          <input type="hidden" name="tehsil_id" value="{{ Session::get('tehsil_id') }}">
          <input type="hidden" name="dincome" value="{{ Session::get('dincome') }}">
          <input type="hidden" name="residence" value="{{ Session::get('residence') }}">
          <input type="hidden" name="accountn" value="{{ Session::get('accountn') }}">
          <input type="hidden" name="accounthn" value="{{ Session::get('accounthn') }}">
          <input type="hidden" name="accountr" value="{{ Session::get('accountr') }}">
          <input type="hidden" name="gc" value="{{json_encode( Session::get('gc')) }}">
          <input type="hidden" name="gcp" value="{{( Session::get('gcp')) }}">
          <input type="hidden" name="name1" value="{{json_encode( Session::get('name1')) }}">
          <input type="hidden" name="age1" value="{{json_encode( Session::get('age1')) }}">
          <input type="hidden" name="disable1" value="{{json_encode( Session::get('disable1')) }}">
          <input type="hidden" name="monthly1" value="{{json_encode( Session::get('monthly1')) }}">
          <input type="hidden" name="relation1" value="{{json_encode( Session::get('relation1')) }}">




          <!------------------->
          <div class="content">

            <div class="row form-row">
              <div class="col-sm-12 col-md-1">
                <h4 style="text-align:left;" for=""><span class="badge badge-dark"><span style="color:red">*</span>Requested For</span></h4>

              </div>
              <div class="meetingdatetext col-sm-12 col-md-6">



                <div class="form-check form-check-inline">


                  <input class="form-check-input" onchange="yesnoCheck5(this);" name="aid" type="radio" id="aid" value="Assistive" autocomplete="Assistive">
                  <label class="form-check-label" for="Assistive">{{ __('Assistive_Device') }}</label>
                </div>


                <div class="form-check form-check-inline">
                  <input class="form-check-input" onchange="yesnoCheck5(this);" name="aid" type="radio" id="aid" value="Financial" autocomplete="Financial">
                  <label class="form-check-label" for="Financial">{{ __('Financial_Assistance') }}</label>

                </div>
                @error('aid')
                <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
                </span>
                @enderror
              </div>
            </div>
            <div id="ifYes2" style="display:none;border: 1px solid black;margin-left:10px;margin-right:10px;">
              <div class="row form-row">
                <div class="col-sm-12 col-md-2">
                  <input name="dname" id="dname" oninput="this.className = ''" type="text" class="form-control  @error('age_group') is-invalid @enderror" placeholder="Device_Name" value="{{ old('dname') }}" autocomplete="dname" autofocus>
                  @error('faname')
                  <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                  </span>
                  @enderror
                </div>
              </div>


              <section class="a2z-area">
                <div class="container">
                  <div class="row justify-content-center">
                    <div class="col-lg-9">
                      <div class="avatararea">
                        <label style="color:#000" !important>
                          <h6 style="color:#000" !important>(In case of Assistive device Attach Assessment by specialist of respective disability if needed)</h6> (IF YOU HAVE OTHERWISE ANYOTHER DOCUMENT)
                        </label>
                        <!-- input file -->
                        <!-- <div class="box">
		<input type="file" id="file-input">
	</div> -->
                        <!-- leftbox -->
                        <div class="box-2">
                          <div class="result"></div>
                        </div>
                        <!--rightbox-->
                        <div class="box-2 img-result hide">
                          <!-- result of crop -->
                          <img class="cropped" src="" alt="">
                        </div>
                        <!-- input file -->
                        <div class="box ">
                          <div id="saveDiv" class="options hide">
                            <label> Width</label>
                            <input type="number" class="img-w" value="300" min="100" max="1200" />

                            <!-- save btn -->
                            <button style="color:#000" id="saveBtn" class="btn save hide">Save</button>
                          </div>
                          <div style="width:100%">
                            <!-- add autoplay muted playsinline for iOS -->
                            <video id="cam" autoplay muted playsinline>Not available</video>
                            <canvas id="canvas" style="display:none"></canvas>
                            <img id="photo" style="display:none" alt="The screen capture will appear in this box.">
                          </div>
                          <div class="row">
                            <div class="imagearea col-lg-5 col-md-5 col-sm-12">
                              <div class="avatarimage hide" id="drop-area">
                                <img width="200" id="output" name="output" src="cam/assets/img/avatar.jpg" alt="avatar" />
                                <p>Drop your document here</p>
                                <input type="hidden" name="dfile" class="image-tag">
                              </div>

                              <div class="buttonarea">
                                <!-- <button class="btn upload" data-toggle="modal" data-target="#myModal" onclick="cropImage()"><i class="fa fa-upload"></i> &nbsp; Upload</button> -->

                                <label class="btn upload">
                                  <i class="fa fa-upload"></i> &nbsp; Upload<input type="file" class="sr-only" id="file-input" name="image" accept="image/*" onchange="validateFile(event, 'file-input')" /></label>
                                <!-- <div class="panel"> -->
                                <!-- <label class="btn " id="switchFrontBtn"  > -->
                                <!-- <i class="fa fa-camera"></i> &nbsp; Front Camera</label> -->
                                <!-- <label class="btn " id="switchBackBtn"  > -->
                                <!-- <i class="fa fa-camera"></i> &nbsp; Back Camera</label> -->
                                <!-- <button id="switchFrontBtn">Front Camera</button>
                      <button id="switchBackBtn">Back Camera</button> -->
                                <!-- <button id="snapBtn">Snap</button> -->
                                <!-- </div> -->

                                <div class="btn-group flex-wrap" role="group" aria-label="Basic example">
                                  <button type="button" id="switchFrontBtn" class="btn btn-secondary">Front Camera</button>
                                  <button type="button" id="switchBackBtn" class="btn btn-secondary">2Back Camera</button>
                                  <button type="button" id="snapBtn" class="btn btn-secondary">Snap</button>
                                </div>

                              </div>

                              <div class="alert" role="alert"></div>
                            </div>

                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
              </section>

              <!-- The Make Selection Modal -->
              <div class="modal" id="myModal">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <!-- Modal Header -->
                    <div class="modal-header">
                      <h4 class="modal-title">Make a selection</h4>
                      <button type="button" class="close" data-dismiss="modal">
                        &times;
                      </button>
                    </div>

                    <!-- Modal body -->
                    <div class="modal-body">
                      <div id="cropimage">
                        <img id="imageprev" src="assets/img/bg.png" />
                      </div>

                      <div class="progress">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                          0%
                        </div>
                      </div>
                    </div>

                    <!-- Modal footer -->
                    <div class="modal-footer">
                      <div class="btngroup">
                        <button type="button" class="btn upload1 float-left" data-dismiss="modal">
                          Close
                        </button>
                        <button type="button" class="btn btnsmall" id="rotateL" title="Rotate Left">
                          <i class="fa fa-undo"></i>
                        </button>
                        <button type="button" class="btn btnsmall" id="rotateR" title="Rotate Right">
                          <i class="fa fa-repeat"></i>
                        </button>
                        <button type="button" class="btn btnsmall" id="scaleX" title="Flip Horizontal">
                          <i class="fa fa-arrows-h"></i>
                        </button>
                        <button type="button" class="btn btnsmall" id="scaleY" title="Flip Vertical">
                          <i class="fa fa-arrows-v"></i>
                        </button>
                        <button type="button" class="btn btnsmall" id="reset" title="Reset">
                          <i class="fa fa-refresh"></i>
                        </button>
                        <button type="button" class="btn camera1 float-right" id="saveAvatar">
                          Save
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- The Camera Modal -->
              <div class="modal" id="cameraModal">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <!-- Modal Header -->
                    <div class="modal-header">
                      <h4 class="modal-title">Take a picture</h4>
                      <button type="button" class="close" data-dismiss="modal">
                        &times;
                      </button>
                    </div>

                    <!-- Modal body -->
                    <div class="modal-body">
                      <div id="my_camera"></div>
                      <input type="hidden" name="dfile" class="image-tag">
                    </div>

                    <!-- Modal footer -->
                    <div class="modal-footer">
                      <button type="button" class="btn upload" data-dismiss="modal">
                        Close
                      </button>
                      <button type="button" class="btn camera" onclick="take_snapshot()">
                        Take a picture
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            </section>
          </div>



          <!-- <button type="submit" style="background-color:royalblue;margin-left:60%; width:110px; margin-top: 400px"  class="btn">SAVE DATA</button> -->


          <div>

            <button style="color:#000" type="submit" class="button submit">Next</button>
        </form>

      </div>


    </div>
  </div><br>




  <script src="js/jquery-3.3.1.min.js"></script>
  <script src="js/jquery.steps.js"></script>
  <script src="js/main.js"></script>
  <script src="/js/webcam.js"></script>
  <script src="/js/webcam.min.js"></script>
  <script src="cam/assets/js/jquery-1.12.4.min.js"></script>
  <script src="cam/assets/js/bootstrap.min.js"></script>
  <script src="cam/assets/js/dropzone.js"></script>
  <!-- Script -->
  <script src="cam/webcamjs/webcam.min.js"></script>
  <script src="cam/cropper/cropper.js"></script>

  <script>
    function validateFile(event, fileId) {
      const fileInput = document.getElementById(fileId);
      const file = fileInput.files[0];


      if (file) {
        const fileType = file.type;
        const validTypes = ['image/png', 'image/jpeg', 'image/jpg'];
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

  <script language="JavaScript">
    // Configure a few settings and attach camera
    function configure() {
      Webcam.set({
        width: 640,
        height: 480,
        image_format: "jpeg",
        jpeg_quality: 100,
      });
      Webcam.attach("#my_camera");
    }
    // // A button for taking snaps
    const saveBtn = document.getElementById('saveBtn');

    saveBtn.onclick = function() {
      document.getElementById('saveDiv').style.display = "none"
    }

    function take_snapshot() {
      // take snapshot and get image data

      var fileimage = document.querySelector("#output");
      let result = document.querySelector(".result");
      result.style.display = "block";

      upload = document.querySelector("#file-input");

      Webcam.snap(function(data_uri) {
        fileimage.src = data_uri;

        let img = document.createElement("img");
        img.id = "image";
        img.src = data_uri;
        // clean result before
        result.innerHTML = "";
        // append new image
        result.appendChild(img);
        save.classList.remove("hide");
        options.classList.remove("hide");
        // init cropper
        cropper = new Cropper(img);
        // display results in page
        $("#cameraModal").modal("hide");
        $("#myModal").modal({
          backdrop: "static"
        });
        $(".image-tag").val(data_uri);
        $("#cropimage").html('<img id="imageprev" src="' + data_uri + '"/>');
        // cropImage();
        $("#myModal").modal("hide");


        //document.getElementById('cropimage').innerHTML = ;
      });

      Webcam.reset();
    }

    function saveSnap() {
      // Get base64 value from <img id='imageprev'> source
      var base64image = document.getElementById("imageprev").src;
      console.log(base64image);
      Webcam.upload(base64image, "upload.php", function(code, text) {
        console.log("Save successfully");
        // console.log(text);
      });
    }

    $("#cameraModal").on("show.bs.modal", function() {
      configure();
    });

    $("#cameraModal").on("hide.bs.modal", function() {
      Webcam.reset();
      $("#cropimage").html("");
    });

    $("#myModal").on("hide.bs.modal", function() {
      $("#cropimage").html('<img id="imageprev" src="assets/img/bg.png"/>');
    });

    /* UPLOAD Image */
    var input = document.getElementById("input");
    var $alert = $(".alert");

    /* DRAG and DROP File */
    $("#drop-area").on("dragenter", function(e) {
      e.preventDefault();
    });

    $("#drop-area").on("dragover", function(e) {
      e.preventDefault();
    });

    $("#drop-area").on("drop", function(e) {
      var image = document.querySelector("#imageprev");
      var files = e.originalEvent.dataTransfer.files;
      var done = function(url) {
        input.value = "";
        image.src = url;
        $alert.hide();
        $("#myModal").modal({
          backdrop: "static"
        });
        cropImage();
      };

      var reader;
      var file;
      var url;

      if (files && files.length > 0) {
        file = files[0];

        if (URL) {
          done(URL.createObjectURL(file));
        } else if (FileReader) {
          reader = new FileReader();
          reader.onload = function(e) {
            done(reader.result);
          };
          reader.readAsDataURL(file);
        }
      }

      e.preventDefault();
    });

    /* INPUT UPLOAD FILE */
    input.addEventListener("change", function(e) {
      var image = document.querySelector("#imageprev");
      var imageFile = document.querySelector("#output");

      var files = e.target.files;
      var done = function(url) {
        input.value = "";
        image.src = url;
        imageFile.src = url;

        $alert.hide();
        $("#myModal").modal({
          backdrop: "static"
        });
        cropImage();
      };
      var reader;
      var file;
      var url;

      if (files && files.length > 0) {
        file = files[0];

        if (URL) {
          done(URL.createObjectURL(file));
        } else if (FileReader) {
          reader = new FileReader();
          reader.onload = function(e) {
            done(reader.result);
          };
          reader.readAsDataURL(file);
        }
      }
    });
    /* CROP IMAGE AFTER UPLOAD */
    function cropImage() {
      var image = document.querySelector("#imageprev");

      var minAspectRatio = 0.5;
      var maxAspectRatio = 1.5;

      var cropper = new Cropper(image, {
        aspectRatio: 11 / 12,
        minCropBoxWidth: 220,
        minCropBoxHeight: 240,

        ready: function() {
          var cropper = this.cropper;
          var containerData = cropper.getContainerData();
          var cropBoxData = cropper.getCropBoxData();
          var aspectRatio = cropBoxData.width / cropBoxData.height;
          //var aspectRatio = 4 / 3;
          var newCropBoxWidth;
          cropper.setDragMode("move");
          if (aspectRatio < minAspectRatio || aspectRatio > maxAspectRatio) {
            newCropBoxWidth =
              cropBoxData.height * ((minAspectRatio + maxAspectRatio) / 2);

            cropper.setCropBoxData({
              left: (containerData.width - newCropBoxWidth) / 2,
              width: newCropBoxWidth,
            });
          }
        },

        cropmove: function() {
          var cropper = this.cropper;
          var cropBoxData = cropper.getCropBoxData();
          var aspectRatio = cropBoxData.width / cropBoxData.height;

          if (aspectRatio < minAspectRatio) {
            cropper.setCropBoxData({
              width: cropBoxData.height * minAspectRatio,
            });
          } else if (aspectRatio > maxAspectRatio) {
            cropper.setCropBoxData({
              width: cropBoxData.height * maxAspectRatio,
            });
          }
        },
      });

      $("#scaleY").click(function() {
        var Yscale = cropper.imageData.scaleY;
        if (Yscale == 1) {
          cropper.scaleY(-1);
        } else {
          cropper.scaleY(1);
        }
      });

      $("#scaleX").click(function() {
        var Xscale = cropper.imageData.scaleX;
        if (Xscale == 1) {
          cropper.scaleX(-1);
        } else {
          cropper.scaleX(1);
        }
      });

      $("#rotateR").click(function() {
        cropper.rotate(45);
      });
      $("#rotateL").click(function() {
        cropper.rotate(-45);
      });
      $("#reset").click(function() {
        cropper.reset();
      });

      $("#saveAvatar").click(function() {
        var $progress = $(".progress");
        var $progressBar = $(".progress-bar");
        var avatar = document.getElementById("avatarimage");
        var $alert = $(".alert");
        canvas = cropper.getCroppedCanvas({
          width: 220,
          height: 240,
        });

        $progress.show();
        $alert.removeClass("alert-success alert-warning");
        canvas.toBlob(function(blob) {
          var formData = new FormData();

          formData.append("avatar", blob, "avatar.jpg");
          $.ajax("upload.php", {
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,

            xhr: function() {
              var xhr = new XMLHttpRequest();

              xhr.upload.onprogress = function(e) {
                var percent = "0";
                var percentage = "0%";

                if (e.lengthComputable) {
                  percent = Math.round((e.loaded / e.total) * 100);
                  percentage = percent + "%";
                  $progressBar
                    .width(percentage)
                    .attr("aria-valuenow", percent)
                    .text(percentage);
                }
              };

              return xhr;
            },

            success: function() {
              //$alert.show().addClass('alert-success').text('Upload success');
            },

            error: function() {
              avatar.src = initialAvatarURL;
              $alert.show().addClass("alert-warning").text("Upload error");
            },

            complete: function() {
              $("#myModal").modal("hide");

              $progress.hide();
              initialAvatarURL = avatar.src;
              avatar.src = canvas.toDataURL();
            },
          });
        });
      });
    }
  </script>
  <script>
    // vars
    let result = document.querySelector(".result"),
      img_result = document.querySelector("#output"),
      img_w = document.querySelector(".img-w"),
      img_h = document.querySelector(".img-h"),
      options = document.querySelector(".options"),
      save = document.querySelector(".save"),
      cropped = document.querySelector("#output"),
      dwn = document.querySelector(".download"),
      upload = document.querySelector("#file-input"),
      cropper = "";

    // on change show image with crop options
    upload.addEventListener("change", (e) => {
      result.style.display = "block";

      // document.getElementById("cameraModal").style.display="none";
      if (e.target.files.length) {
        // start file reader
        const reader = new FileReader();
        reader.onload = (e) => {
          if (e.target.result) {
            // create new image
            let img = document.createElement("img");
            img.id = "image";
            img.src = e.target.result;
            // clean result before
            result.innerHTML = "";
            // append new image
            result.appendChild(img);
            // show save btn and options
            save.classList.remove("hide");
            options.classList.remove("hide");
            // init cropper
            cropper = new Cropper(img);


          }
        };
        reader.readAsDataURL(e.target.files[0]);
      }
    });

    // save on click
    save.addEventListener("click", (e) => {
      result.style.display = "none";

      e.preventDefault();
      // get result to data uri
      let imgSrc = cropper
        .getCroppedCanvas({
          width: img_w.value, // input value
        })
        .toDataURL();
      // remove hide class of img
      cropped.classList.remove("hide");
      img_result.classList.remove("hide");
      // show image cropped
      cropped.src = imgSrc;
      $(".image-tag").val(imgSrc);
      dwn.classList.remove("hide");
      dwn.download = "imagename.png";
      dwn.setAttribute("href", imgSrc);
    });
  </script>
  <script>
    /*
Please try with devices with camera!
*/

    /*
    Reference:
    https://developer.mozilla.org/en-US/docs/Web/API/MediaDevices/getUserMedia
    https://developers.google.com/web/updates/2015/07/mediastream-deprecations?hl=en#stop-ended-and-active
    https://developer.mozilla.org/en-US/docs/Web/API/WebRTC_API/Taking_still_photos
    */

    // reference to the current media stream
    var mediaStream = null;

    // Prefer camera resolution nearest to 1280x720.
    var constraints = {
      audio: false,
      video: {
        width: {
          ideal: 640
        },
        height: {
          ideal: 480
        },
        facingMode: "environment"
      }
    };

    async function getMediaStream(constraints) {
      try {
        mediaStream = await navigator.mediaDevices.getUserMedia(constraints);
        let video = document.getElementById('cam');
        video.srcObject = mediaStream;
        video.onloadedmetadata = (event) => {
          video.play();
        };
      } catch (err) {
        console.error(err.message);
      }
    };

    async function switchCamera(cameraMode) {
      try {
        // stop the current video stream
        if (mediaStream != null && mediaStream.active) {
          var tracks = mediaStream.getVideoTracks();
          tracks.forEach(track => {
            track.stop();
          })
        }

        // set the video source to null
        document.getElementById('cam').srcObject = null;

        // change "facingMode"
        constraints.video.facingMode = cameraMode;

        // get new media stream
        await getMediaStream(constraints);
      } catch (err) {
        console.error(err.message);
        alert(err.message);
      }
    }
    let video = document.getElementById('cam');
    let photo = document.getElementById('photo');

    function takePicture() {
      let canvas = document.getElementById('canvas');

      let context = canvas.getContext('2d');

      const height = video.videoHeight;
      const width = video.videoWidth;

      if (width && height) {
        canvas.width = width;
        canvas.height = height;
        context.drawImage(video, 0, 0, width, height);
        var data = canvas.toDataURL('image/png');
        photo.setAttribute('src', data);

        // take snapshot and get image data

        var fileimage = document.querySelector("#output");
        let result = document.querySelector(".result");
        result.style.display = "block";

        upload = document.querySelector("#file-input");


        fileimage.src = data;
        let img = document.createElement("img");
        img.id = "image";
        img.src = data;
        // clean result before
        result.innerHTML = "";
        // append new image
        result.appendChild(img);
        save.classList.remove("hide");
        options.classList.remove("hide");
        // init cropper
        cropper = new Cropper(img);
        photo.style.display = "none";
        video.style.display = "none";



        //document.getElementById('cropimage').innerHTML = ;



      } else {
        clearphoto();
      }
    }


    function clearPhoto() {
      let canvas = document.getElementById('canvas');
      let photo = document.getElementById('photo');
      let context = canvas.getContext('2d');

      context.fillStyle = "#AAA";
      context.fillRect(0, 0, canvas.width, canvas.height);
      var data = canvas.toDataURL('image/png');
      photo.setAttribute('src', data);
    }

    document.getElementById('switchFrontBtn').onclick = (event) => {
      switchCamera("user");
      video.style.display = "block";
      video.style.maxWidth = "250px";
    }

    document.getElementById('switchBackBtn').onclick = (event) => {
      switchCamera("environment");
      video.style.display = "block";
      video.style.maxWidth = "250px";

    }

    document.getElementById('snapBtn').onclick = (event) => {
      takePicture();

      event.preventDefault();
    }

    clearPhoto();
  </script>
  <script>
    function yesnoCheck5(that) {

      if (that.value == "Assistive") {
        //alert("check");
        document.getElementById("ifYes2").style.display = "block";
      } else {
        document.getElementById("ifYes2").style.display = "none";
      }
    }
  </script>

  <!------ close------>

</body>