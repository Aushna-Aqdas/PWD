<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('') }}
        </h2>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <x-jet-welcome />
                    @section('content')

                    {{-- <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">

                <x-jet-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
                    <i class="fas fa-wheelchair fa-3x"></i>{{ __('Home') }}
                    </x-jet-nav-link>


                </div> --}}
            </div>
            <style>
                table,
                th,
                td {
                    border: 1px solid white;
                }
            </style>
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

                .updatebtn {
                    color: black;
                    background-color: white;
                    margin-bottom: 10px;
                }
            </style>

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
                    table,
                    th,
                    td {
                        border: 1px solid white;
                    }

                    #sidebar {

                        min-width: 250px;
                        max-width: 250px;

                        transition: 0.5s;
                        background: #1e4d72;


                    }

                    .sidebar .container ul {
                        list-style: none;

                    }

                    .sidebar .container ul li {
                        font-size: 20px;
                        font-weight: 600;
                        color: white;

                        padding: 15px;

                    }

                    .sidebar .container ul li a {
                        color: white;
                        text-decoration: none;

                    }

                    .sidebar .container ul li:hover {
                        background: #286899;
                    }

                    #show {
                        display: none;
                    }

                    .icon {
                        position: absolute;
                        right: 20px;
                        top: 20px;
                    }

                    #cancel {
                        display: none;
                    }

                    #dropdown a {
                        font-size: 20px;
                        font-weight: 600;
                        color: rgb(139, 134, 134);

                    }


                    @media screen and (max-width: 668px) {

                        .sidebar .container ul li {
                            font-size: 15px;
                            font-weight: 600;

                        }

                        #dropdown a {
                            font-size: 16px;
                            font-weight: 600;
                            color: rgb(139, 134, 134);

                        }

                        #cancel {
                            display: block;
                            cursor: pointer;
                        }

                        #sidebar.show {
                            margin-left: 0px;
                        }

                        #sidebar.hide {
                            margin-left: -250px;
                        }

                        #sidebar {
                            position: fixed;
                            min-height: 100vh;
                            z-index: 999;
                            margin-left: -250px;
                        }

                        #show {
                            display: block;
                        }

                        .dropbtn {
                            font-size: 15px !important;

                        }


                    }

                    .dropbtn {
                        background-color: ;
                        color: rgb(247, 247, 247);
                        font-size: 21px;
                        font-weight: 600;
                        border: none;
                        cursor: pointer;
                    }

                    .dropdown {
                        position: relative;
                        display: inline-block;
                    }

                    .dropdown-content {
                        display: none;
                        position: absolute;
                        background-color: #ffffff;
                        min-width: 230px;
                        box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
                        z-index: 1;
                    }

                    .dropdown-content a {
                        color: rgb(216, 33, 33);
                        padding: 10px 5px;
                        text-decoration: none;
                        display: block;
                    }

                    .dropdown-content a:hover {
                        background-color: lightgray;
                    }


                    .dropdown:hover .dropdown-content {
                        display: block;
                    }

                    .dropdown:hover .dropbtn {
                        background-color: ;
                    }

                    .dropbtn1 {
                        background-color: ;
                        color: rgb(247, 247, 247);
                        font-size: 21px;
                        font-weight: 600;
                        border: none;
                        cursor: pointer;
                    }

                    .dropdown1 {
                        position: relative;
                        display: inline-block;
                    }

                    .dropdown-content1 {
                        display: none;
                        position: absolute;
                        background-color: #ffffff;
                        min-width: 200px;
                        box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
                        z-index: 1;
                    }

                    .dropdown-content1 a {
                        color: rgb(216, 33, 33);
                        padding: 10px 5px;
                        text-decoration: none;
                        display: block;
                    }

                    .dropdown-content1 a:hover {
                        background-color: lightgray;
                    }


                    .dropdown1:hover .dropdown-content1 {
                        display: block;
                    }

                    .dropdown1:hover .dropbtn {
                        background-color: ;
                    }
                </style>
            </head>

            <body>
                @if(auth()->user()->hasRole('serviceprovider'))

                @else
                <div class="sidebar" id="sidebar">

                    <div class="container">
                        <div class="icon">
                            <div class="row1 text-white" id="cancel" type="button">&#10006;</div>

                        </div>
                        <ul>
                            <br>
                            <br>
                            <li><a href="/status" class="text-left">PWD Tracking</a></li>
                            @if ($nasheman == 1)
                            <li><a href="/nashemantracking" class="text-left">Nasheman</a></li>
                            @endif


                            @foreach ($pwdpinfo_id as $pwdpid)
                            @if ($reg != null || $dist1 != '')
                            <li>
                                <div class="dropdown" style="width:210px;">
                                    <button class="dropbtn p-0 ml-n2">Update Information<i class="fa fa-caret-down ml-1 "></i></button>
                                    <div class="dropdown-content">
                                        <a style="color:gray" href="/basicInformationUpdate/{{ $pwdpid->id }}">Basic
                                            Information</a>
                                        <a class="" style="color:gray" href="/userUpdate/{{ $pwdpid->id }}">Peronal Information</a>
                                        <a class="" style="color:gray" href="/educationupdate/{{ $pwdpid->id }}">Education
                                            Information </a></a>
                                        <a class="" style="color:gray" href="/experienceupdate/{{ $pwdpid->id }}">Experience
                                            Information</a>
                                        @php
                                        $assrpt = DB::select("SELECT * FROM assessmentreports WHERE pwdpinfos_id = $pwdpid->id");
                                        @endphp

                                        @if (strtotime($pwdpid->regdate) < strtotime('2021-10-01') && $assrpt[0]->regb != 'THQ')
                                            <a class="dropdown-item" href="/medicalupdate/{{ $pwdpid->id }}">
                                                Medical Information
                                            </a>
                                            @elseif (strtotime($pwdpid->regdate) < strtotime('2023-07-01') && $assrpt[0]->regb == 'THQ')
                                                <a class="dropdown-item" href="/medicalupdate/{{ $pwdpid->id }}">
                                                    Medical Information
                                                </a>
                                                          @endif
                                    </div>
                                </div>
                            </li>
                            @endif
                            @endforeach

                            <li>
                                <a href="/requestDetails">Update Request <br> Tracking</a>
                            </li>

                            <li>
                                <div class="dropdown">
                                    <button class="dropbtn">DRTC Services <i class="fa fa-caret-down ml-2 mt-1"></i></button>
                                    <div class="dropdown-content">
                                        <a class="" style="color:gray" href="{{ route('drtc.certificate') }}">Application Form</a>
                                        <a class="" style="color:gray" href="{{ route('DrtcAAccepted') }}">Accepted Applicant</a>
                                        <a class="" style="color:gray" href="{{ route('DrtcARejected') }}">Rejected Applicant</a>
                                    </div>
                                </div>
                            </li>
                            <li><a href="/concessions">Concessions</a></li>
                            <li><a href="/complaintfrom">Complaint</a></li>
                        </ul>
                    </div>
                </div>
                @endif




                <div class="page-content">
                    <div class="wizard-v5-content">
                        <div class="wizard-form">
                            <div class="container mt-4 mb-4" id="show">
                                <div class="row mt-n3">
                                    <div class="col-3">
                                        @if(auth()->user()->hasRole('serviceprovider'))
                                        @else
                                        <button id="SideBar" style="background:#286899;color:#fff" class="btn btn-primary" type="button">Show Side Bar</button>
                                        @endif
                                    </div>
                                </div>
                            </div>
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
                                    @if ($otpcheck == 0)
                                    <form class="form-register " id="form-register" action="/basicInformationChanges/{{ $pwdpinfo->id }}" method="post" enctype="multipart/form-data">
                                        @method ('post')
                                        <input type="hidden" name="id" value="{{ $pwdpinfo->id }}" />
                                        @csrf
                                        <div style="padding:5%;" id="form-totl">

                                            <!-- SECTION 1 -->
                                            <h2 class="mb-5" style="display:flex;justify-content:center;background:#fff;padding:10px;border-radius:5px;">
                                                <span class="">Basic Information </span>
                                            </h2>
                                            <section>

                                                {{-- Personal information --}}



                                                <div class="inner">


                                                    <div class="form-row">

                                                        <div class="form-holder">
                                                            <label>Choose Profile Image </label>
                                                        </div>
                                                    </div>
                                                    <div class="form-row">
                                                        <div class="form-holder">
                                                            <input style="color: white;" type="file" name="image" id="image" class="form-control" accept=".png,.jpg,.jpeg" onchange="previewFile(this) ; validateFile(event, 'image')" />
                                                        </div>
                                                    </div>

                                                    <div class="form-row">
                                                        <div class="form-holder">
                                                            <img id="previewImg" alt="profile image" src="{{ asset('/uploads/profileimg/' . $pwdpinfo->image) }}" style="max-width: 130px; margin-top: 20px;" />
                                                        </div>
                                                    </div>

                                                    <div class="form-row">
                                                        <div class="form-holder form-holder-2">
                                                            <label for="paddress">Present Address:</label>
                                                            <input type="text" placeholder="house no, street, city" class="form-control" id="paddress" name="ppaddress" autocomplete="off" value="{{ old('ppaddress') ?? $pwdpinfo->ppaddress }}">
                                                            <span><i class="zmdi zmdi-pin"></i></span>
                                                        </div>
                                                    </div>



                                                    <div class="form-row">
                                                        <div class="form-holder form-holder-3">
                                                            <label for="phone">Phone Number:</label>
                                                            <input type="text" placeholder="+92xxxxxxxxxx" class="form-control" id="phone" name="phone" autocomplete="off" value="{{ old('phone') ?? $pwdpinfo->phone }}">
                                                        </div>

                                                    </div>
                                            </section>



                                            <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha256-4+XzXVhsDmqanXGHaHvgh1gMQKX40OUvDEBTu8JcmNs=" crossorigin="anonymous"></script>
                                            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.6.0/dist/umd/popper.min.js" integrity="sha384-KsvD1yqQ1/1+IA7gi3P0tyJcT3vR+NdBTt13hSJ2lnve8agRGXTTyNaBYmCR/Nwi" crossorigin="anonymous">
                                            </script>
                                            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.min.js" integrity="sha384-nsg8ua9HAw1y0W1btsyWgBklPnCUAFLuTMS2G72MMONqmOymq585AcH49TLBQObG" crossorigin="anonymous">
                                            </script>
                                            <script>
                                                function previewFile(input) {
                                                    var file = $("input[type=file]").get(0).files[0];
                                                    if (file) {
                                                        var render = new FileReader();
                                                        render.onload = function() {
                                                            $('#previewImg').attr("src", render.result);
                                                        }
                                                        render.readAsDataURL(file);
                                                    }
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
                                                            alert('Invalid file type. Only JPEG, JPG, and PNG are allowed.');
                                                            event.preventDefault();
                                                            fileInput.value = '';
                                                            return false;
                                                        }
                                                    }

                                                    return true;
                                                }
                                            </script>


                                        </div>




                                        <button type="submit" style="border-radius: 10px;" class="updatebtn btn btn-primary vertical-center mx-auto">Request for
                                            Data Updation</button>

                                </div>
                                </form>
                                @elseif ($otpcheck == 1)
                                <form class="form-register " id="form-register" action="/updateOTPverify/{{ $pwdpinfo->id }}" method="post" enctype="multipart/form-data">
                                    @method ('post')
                                    <input type="hidden" name="id" value="{{ $pwdpinfo->id }}" />
                                    @csrf
                                    <div style="padding:5%;" id="form-totl">
                                        <!-- SECTION 1 -->
                                        <h2 class="mb-5" style="display:flex;justify-content:center;background:#fff;padding:10px;border-radius:5px;">
                                            <span class="">OTP Verification</span>
                                        </h2>
                                        <section>
                                            <div class="row">
                                                <div class="form-row">
                                                    <div class="form-holder">
                                                        <label>Enter Your 5 Digit OTP That is send to Your Updated Number 03**********</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <input type="hidden" name="phone" value="{{$phone}}">
                                            <input style="color: black;" type="text" maxlength="5" name="otp" id="otp" class="form-control" placeholder="Enter Your 5 digit OTP Here" />

                                        </section>
                                    </div>
                                    <button type="submit" style="border-radius: 10px;" class="updatebtn btn btn-primary vertical-center mx-auto">Confirm OTP</button>
                            </div>
                            </form>
                            @endif
                        </div>

                    </div>

                </div>


        </div>
        {{-- </form> --}}

        </div>

        </div>

        </div>

        <script src="/js/jquery-3.3.1.min.js"></script>
        <script src="/js/jquery.steps.js"></script>
        <script src="/js/main.js"></script>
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
            const sidebar = document.getElementById('sidebar');
            const SideBar = document.getElementById('SideBar');
            const cancel = document.getElementById('cancel');

            SideBar.addEventListener("click", myFunction)

            function myFunction() {
                console.log('clicked')
                sidebar.classList.remove('hide');
                sidebar.classList.add('show');
            }
            cancel.addEventListener('click', abc)

            function abc() {
                console.log('cancel button is clicked')

                sidebar.classList.remove('show');
                sidebar.classList.add('hide');
            }
        </script>
        @csrf

        @endsection
        </div>

        </div>
        </div>




</x-app-layout>