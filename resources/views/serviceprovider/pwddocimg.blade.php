<!doctype html>
<html lang="en">

<head>

    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">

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

        form {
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


        .dropdown-toggle {
            height: 40px;
            width: 400px !important;
        }

        @media (max-width: 576px) {
            .navcenter {
                margin-left: 60px;
            }
        }

        @media (min-width: 576px) {
            .navcenter {
                margin-left: 260px;
            }
        }

        .submit {

            background-color: white;
            border-radius: 10px;
            padding: 5px;
            color: black;
            font-size: 20px;
            margin-left: 82%;
            width: 114px;
        }

        .submit:hover {
            background-color: #0E3E65;
            color: white;

        }
    </style>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <!-- Font-->
    <link rel="stylesheet" type="text/css" href="/css/nunito-font.css">
    <link rel="stylesheet" type="text/css"
        href="/fonts/material-design-iconic-font/css/material-design-iconic-font.min.css">
    <!-- {{ url('css/app.css') }} -->
    <!-- Main Style Css -->
    <link rel="stylesheet" href="/css/style.css" />
    <!-- webcame link -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.25/webcam.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" />
    <link rel="stylesheet" href="cam/assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="cam/assets/css/layout.css" />
    <link rel="stylesheet" href="cam/assets/css/font-awesome.min.css" />
    <link rel="stylesheet" href="cam/cropper/cropper.css" />

      <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>

</head>


<body>
    <nav style="background:#0E3E65" class="nav">
        <a style="text-align:center;" class="navbar-brand" href="{{ route('home') }}">
            <i class="fa fa-home" style="color: white;"></i>
            <!-- <img src="{!! asset('images/logo.png') !!}" alt=""> -->
        </a>


        <div class="" id="navbarSupportedContent">
            <!-- Left Side Of Navbar -->
            <ul class="navbar-nav mr-auto">

            </ul>
            <span class="navcenter mt-4"
                style="color: white; font-size: 2.5vw; text-align: center; padding:30px;">PWD's</span>

            </ul>
        </div>
        </div>
    </nav>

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
                <form class="form-register" enctype="multipart/form-data" action="{!! route('servicepwddoccnicf') !!}"
                    method="Post">
                    {{ csrf_field() }}
                    <div id="form-total">
                        <!------------------------ SECTION 1 ------------------------------------------->
                        <h4>
                            <span class="step-icon" style ='color:white'><i class="zmdi zmdi-check"></i></span>
                            <span class="step-text" style ='color:white'> Upload Documents</span>
                        </h4>
                        <section>

                            <div class="inner" style="margin-left: 10px; margin-right: 10px;">
                                <input type="hidden" name="pwdpinfos_id" value = "{{ Session::get('pwdpinfos_id') }}">
                                <input type="hidden" name="users_id" value = "{{ Session::get('users_id') }}">
                                <input type="hidden" name="cnic" value = "{{ Session::get('cnic') }}">
                                <input type="hidden" name="firstname" value = "{{ Session::get('firstname') }}">
                                <input type="hidden" name="lastname" value = "{{ Session::get('lastname') }}">
                                <input type="hidden" name="relationship" value = "{{ Session::get('relationship') }}">
                                <input type="hidden" name="father_spouse_name"
                                    value = "{{ Session::get('father_spouse_name') }}">
                                <input type="hidden" name="gender" value = "{{ Session::get('gender') }}">
                                <input type="hidden" name="agegroup" value = "{{ Session::get('agegroup') }}">
                                <input type="hidden" name="dob" value = "{{ Session::get('dob') }}">
                                <input type="hidden" name="qualification"
                                    value = "{{ Session::get('qualification') }}">
                                <input type="hidden" name="maritalstatus"
                                    value = "{{ Session::get('maritalstatus') }}">
                                <input type="hidden" name="depfamily" value = "{{ Session::get('depfamily') }}">
                                <input type="hidden" name="religion" value = "{{ Session::get('religion') }}">
                                <input type="hidden" name="typeofd" value = "{{ Session::get('typeofd') }}">
                                <input type="hidden" name="causeofd" value = "{{ Session::get('causeofd') }}">
                                <input type="hidden" name="paddress" value = "{{ Session::get('paddress') }}">
                                <input type="hidden" name="ppaddress" value = "{{ Session::get('ppaddress') }}">
                                <input type="hidden" name="nationality"
                                    value = "{{ Session::get('nationality') }}">
                                <input type="hidden" name="province" value = "{{ Session::get('province') }}">
                                <input type="hidden" name="district" value = "{{ Session::get('district') }}">
                                <input type="hidden" name="tehsil" value = "{{ Session::get('tehsil') }}">
                                <input type="hidden" name="phone" value = "{{ Session::get('phone') }}">
                                <input type="hidden" name="regdate" value = "{{ Session::get('regdate') }}">
                                <input type="hidden" name="disabiltycnic"
                                    value = "{{ Session::get('disabiltycnic') }}">
                                <input type="hidden" name="aboutcnic" value = "{{ Session::get('aboutcnic') }}">
                                {{-- // Education --}}
                                <input type="hidden" name="uniname" value = "{{ Session::get('uniname') }}">
                                <input type="hidden" name="degreename" value = "{{ Session::get('degreename') }}">
                                <input type="hidden" name="majorsub" value = "{{ Session::get('majorsub') }}">
                                <input type="hidden" name="grade" value = "{{ Session::get('grade') }}">
                                <input type="hidden" name="passingyear"
                                    value = "{{ Session::get('passingyear') }}">
                                {{-- // job  --}}
                                <input type="hidden" name="companyname"
                                    value = "{{ Session::get('companyname') }}">
                                <input type="hidden" name="jobtype" value = "{{ Session::get('jobtype') }}">
                                <input type="hidden" name="designation"
                                    value = "{{ Session::get('designation') }}">
                                <input type="hidden" name="jobfrom" value = "{{ Session::get('jobfrom') }}">
                                <input type="hidden" name="jobto" value = "{{ Session::get('jobto') }}">
                                {{-- // Experience  --}}
                                <input type="hidden" name="experience" value = "{{ Session::get('experience') }}">
                                <input type="hidden" name="achivements"
                                    value = "{{ Session::get('achivements') }}">
                                <input type="hidden" name="suitablejob"
                                    value = "{{ Session::get('suitablejob') }}">

                                {{-- //   profile image   --}}
                                <input type="hidden" name="image" value = "{{ Session::get('image') }}">



                                <label style="color:white;">Files Status</label>
                                <br>

                                <div class="form-holder">
                                    @if (Session::get('image') != '')
                                        <input type="checkbox" checked="checked">
                                        <label style="color:white;">Profile Picture Uploaded Successfully</label>
                                    @endif
                                    <br>


                                </div>


                                </select><br>
                                <section class="a2z-area">
                                    <div class="container">
                                        <div class="row justify-content-center">
                                            <div class="col-lg-9">
                                                <div class="avatararea">
                                                    <label><b>ATTACH CNIC FRONT SIDE(THEN SELECT CNIC BACK SIDE) (شناختی
                                                            کارڈ کی سیدھی سائیڈ لگائیں)</b></label>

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
                                                            <input type="number" class="img-w" value="300"
                                                                min="100" max="1200" />

                                                            <!-- save btn -->
                                                            <button id="saveBtn" class="btn save hide">Save</button>
                                                        </div>
                                                        <div style="width:100%">
                                                            <!-- add autoplay muted playsinline for iOS -->
                                                            <video id="cam" autoplay muted playsinline>Not
                                                                available</video>
                                                            <canvas id="canvas" style="display:none"></canvas>
                                                            <img id="photo" style="display:none"
                                                                alt="The screen capture will appear in this box.">
                                                        </div>
                                                        <div class="row">
                                                            <div class="imagearea col-lg-5 col-md-5 col-sm-12">
                                                                <div class="avatarimage hide" id="drop-area">
                                                                    <img width="200" id="output" name="output"
                                                                        src="cam/assets/img/avatar.jpg"
                                                                        alt="avatar" />
                                                                    <p>Drop your document here</p>
                                                                    <input type="hidden" name="imagecnicf"
                                                                        class="image-tag">
                                                                </div>

                                                                <div class="buttonarea">
                                                                    <label class="btn upload" style="display:none">
                                                                        <i class="fa fa-upload"></i> &nbsp;
                                                                        Upload<input type="file" class="sr-only"
                                                                            id="file-input" name="image"
                                                                            accept="image/*" onchange="validateFile(event , 'file-input')"/></label>

                                                                    <div class="btn-group" role="group"
                                                                        aria-label="Basic example">
                                                                        <button type="button" id="switchFrontBtn"
                                                                            class="btn btn-secondary">Front
                                                                            Camera</button>
                                                                        <button type="button" id="switchBackBtn"
                                                                            class="btn btn-secondary">2Back
                                                                            Camera</button>
                                                                        <button type="button" id="snapBtn"
                                                                            class="btn btn-secondary">Snap</button>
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
                                                    <div class="progress-bar progress-bar-striped progress-bar-animated"
                                                        role="progressbar" aria-valuenow="0" aria-valuemin="0"
                                                        aria-valuemax="100">
                                                        0%
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Modal footer -->
                                            <div class="modal-footer">
                                                <div class="btngroup">
                                                    <button type="button" class="btn upload1 float-left"
                                                        data-dismiss="modal">
                                                        Close
                                                    </button>
                                                    <button type="button" class="btn btnsmall" id="rotateL"
                                                        title="Rotate Left">
                                                        <i class="fa fa-undo"></i>
                                                    </button>
                                                    <button type="button" class="btn btnsmall" id="rotateR"
                                                        title="Rotate Right">
                                                        <i class="fa fa-repeat"></i>
                                                    </button>
                                                    <button type="button" class="btn btnsmall" id="scaleX"
                                                        title="Flip Horizontal">
                                                        <i class="fa fa-arrows-h"></i>
                                                    </button>
                                                    <button type="button" class="btn btnsmall" id="scaleY"
                                                        title="Flip Vertical">
                                                        <i class="fa fa-arrows-v"></i>
                                                    </button>
                                                    <button type="button" class="btn btnsmall" id="reset"
                                                        title="Reset">
                                                        <i class="fa fa-refresh"></i>
                                                    </button>
                                                    <button type="button" class="btn camera1 float-right"
                                                        id="saveAvatar">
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
                                                <input type="hidden" name="imagecnicf"class="image-tag">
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



                                <button type="submit" class="button submit">NEXT</button>
                                <!-- <button type="submit" style="background-color:royalblue;margin-left:60%; width:110px; margin-top: 400px"  class="btn">SAVE DATA</button> -->

                        </section>
                    </div>
            </div>
        </div>

        </form>
        <!--<button type="submit" class="btn">Submit</button>-->
    </div>
    </div>
    </div>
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
        var mediaStream = null;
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

</body>

</html>
