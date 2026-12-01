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
                </div>

                <head>
                    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
                    <style>
                        #sidebar {

                            min-width: 250px;
                            max-width: 250px;
                            min-height: 100vh;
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

                        .some {
                            width: calc(86%);
                        }

                        @media screen and (max-width: 900px) {
                            .some {
                                width: 100%;
                            }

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
                            min-width: 200px;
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
                    </style>
                </head>

                <body>

                    <div style="display:flex;" class="container-fluid m-0 p-0">
                        @foreach ($pwdpinfo_id as $pwdpid)
                        @if (auth()->user()->hasRole('serviceprovider'))
                        <div class="sidebar" id="sidebar" style="background: #383a4f;">
                        </div>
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



                                    @if ($reg != null || $dist1 != '')
                                    <li>
                                        <div class="dropdown" style="width:210px;">
                                            <button class="dropbtn p-0 ml-n2">Update Information<i class="fa fa-caret-down ml-1 "></i></button>
                                            <div class="dropdown-content">
                                                <a class="" style="color:gray" href="/basicInformationUpdate/{{ $pwdpid->id }}">Basic
                                                    Information</a>

                                                <a class="" style="color:gray" href="/userUpdate/{{ $pwdpid->id }}">Personal
                                                    Information</a>
                                                <a class="" style="color:gray" href="/educationupdate/{{ $pwdpid->id }}">Education
                                                    Information </a></a>
                                                <a class="" style="color:gray" href="/experienceupdate/{{ $pwdpid->id }}">Experience
                                                    Information</a>
                                                @php
                                                $assrpt = DB::select(
                                                "SELECT * FROM assessmentreports WHERE pwdpinfos_id = $pwdpid->id",
                                                );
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

                                    <li>
                                        <a href="/requestDetails">Update Request <br>Tracking</a>

                                        <div class="dropdown">
                                            <button class="dropbtn">DRTC Services <i class="fa fa-caret-down ml-2 mt-1"></i></button>
                                            <div class="dropdown-content">
                                                <a class="" style="color:gray" href="{{ route('drtc.certificate') }}">Application Form</a>
                                                <a class="" style="color:gray" href="{{ route('DrtcAAccepted') }}">Accepted Applicant</a>
                                                <a class="" style="color:gray" href="{{ route('DrtcARejected') }}">Rejected Applicant</a>
                                            </div>
                                        </div>
                                    </li>
                                    </li>
                                    <li><a href="/concessions">Concessions</a></li>
                                    <li><a href="/complaintfrom">Complaint</a></li>
                                    <li>

                                </ul>
                            </div>
                        </div>
                        @endif


                        <div style="background:#383a4f;" class="row p-0 m-0 some">
                            <div class="col-2"></div>
                            <div class="col border border-2 border-dark pt-5 ">
                                <div class="row" id="show">
                                    <div class="col">
                                        @if (auth()->user()->hasRole('serviceprovider'))
                                        @else
                                        <button id="SideBar" class="btn btn-primary mt-n5" type="button">Show
                                            Side Bar</button>
                                        @endif

                                    </div>
                                </div>
                                <form class="form-register" action="/updateeducation/{{ $pwdpid->id }}" method="POST" enctype="multipart/form-data">

                                    @csrf
                                    <div style="border:2px solid ;border-color: #7a7daa;border-radius:15px; background:#4f5384a9;" class="container border-3 border-dark py-5 px-5 border">
                                        <div style="display: flex;justify-content:center" class="form-row text-center p-4">
                                            <h3 class="text-white text-center">Education Edit</h3>
                                        </div>
                                        @forelse ($pwdpedus as $pwdpedu)
                                        <div class="form-row">

                                            <label for="qualification" class="special-label" style="color:white
                  ">Latest Qualification (For
                                                Disability Certificate):</label>
                                            <select type="text" name="qualification" id="qualification" class="form-control" autocomplete="off" value="{{ old('qualification') ?? $pwdpedu->qualification }}">
                                                <option disabled selected>Please Select any option</option>
                                                <option {{ $pwdpedu->qualification == '18 years' ? 'selected' : '' }} value="18 years">18 years</option>
                                                <option {{ $pwdpedu->qualification == '16 years' ? 'selected' : '' }} value="16 years">16 years</option>
                                                <option {{ $pwdpedu->qualification == '14 years' ? 'selected' : '' }} value="14 years">14 years</option>
                                                <option {{ $pwdpedu->qualification == '12 years' ? 'selected' : '' }} value="12 years">12 years</option>
                                                <option {{ $pwdpedu->qualification == '10 years' ? 'selected' : '' }} value="10 years">10 years</option>
                                                <option {{ $pwdpedu->qualification == '8 years' ? 'selected' : '' }} value="8 years">8 years</option>
                                                <option {{ $pwdpedu->qualification == '5 years' ? 'selected' : '' }} value="5 years">5 years</option>
                                                <option {{ $pwdpedu->qualification == '4 years' ? 'selected' : '' }} value="4 years">4 years</option>
                                                <option {{ $pwdpedu->qualification == '3 years' ? 'selected' : '' }} value="3 years">3 years</option>
                                                <option {{ $pwdpedu->qualification == '2 years' ? 'selected' : '' }} value="2 years">2 years</option>
                                                <option {{ $pwdpedu->qualification == '1 years' ? 'selected' : '' }} value="1 years">1 years</option>
                                                <option {{ $pwdpedu->qualification == 'Prep' ? 'selected' : '' }} value="Prep">Prep</option>
                                                <option {{ $pwdpedu->qualification == 'Nursery' ? 'selected' : '' }} value="Nursery">Nursery</option>
                                                <option {{ $pwdpedu->qualification == 'None' ? 'selected' : '' }} value="None">None</option>
                                            </select>

                                        </div>

                                        <div class="form-row mb-2">
                                            <label for="University" class="text-white">Institute Name</label>
                                            <select class="form-control m-0" name="uniname" id="uniname">
                                                <option>Select Institute Name</option>
                                                @foreach ($uninames as $uni)
                                                <option {{ $pwdpedu->uniname == $uni->id ? 'selected' : '' }} value="{{ $uni->id }}">{{ $uni->name }}</option>
                                                @endforeach


                                            </select>
                                        </div>
                                        <div class="form-row mb-2">
                                            <label for="Degrees" class="text-white">Degree Name</label>
                                            <select class="form-control" name="degreename" id="degreename">
                                                <option>Select Degree Name</option>
                                                @foreach ($degreenames as $uni)
                                                <option {{ $pwdpedu->degreename == $uni->id ? 'selected' : '' }} value="{{ $uni->id }}">{{ $uni->name }}</option>
                                                @endforeach


                                            </select>
                                        </div>
                                        <div class="form-row mb-2">
                                            <label for="Subjects" class="text-white">Subjects</label>
                                            <select class="form-control" name="majorsub" id="majorsub">
                                                <option>Select Subjects</option>
                                                @foreach ($majorsubs as $uni)
                                                <option {{ $pwdpedu->majorsub == $uni->id ? 'selected' : '' }} value="{{ $uni->id }}">{{ $uni->name }}</option>
                                                @endforeach


                                            </select>
                                        </div>
                                        <div class="form-row mb-2">
                                            <label for="Grades" class="text-white">Grades</label>
                                            <select class="form-control" name="grade" id="grade">
                                                <option>Select Grades</option>
                                                @foreach ($grades as $uni)
                                                <option {{ $pwdpedu->grade == $uni->id ? 'selected' : '' }} value="{{ $uni->id }}">{{ $uni->name }}</option>
                                                @endforeach


                                            </select>
                                        </div>
                                        <div class="form_row" id="changed">


                                        </div>
                                        <div class="form-row mb-2">
                                            <label for="passingyear" class="text-white">Passing Year</label>
                                            <input type="text" name="passingyear" id="passingyear" class="form-control" value="{{ $pwdpedu->passingyear }}" placeholder="Select Passing Year">
                                        </div>
                                        <div class="form-row mb-5">
                                            <label for="passingyear" class="text-white">Education
                                                Attachements</label>
                                            <input type="file" name="certifile" id="certifile" class="form-control" required accept=".png,.jpg,.jpeg,.pdf" onchange="validateFile(event, this)"/>
                                        </div>

                                        <div style="display:flex;justify-content:center"><button class="btn btn-lg text-dark btn-light text-center">Request for
                                                Updation</button>
                                        </div>

                                        @empty



                                        <div class="form-row">

                                            <label for="qualification" class="special-label" style="color:white">Latest Qualification (For Disability
                                                Certificate)
                                                :</label>
                                            <select type="text" name="qualification" id="qualification" class="form-control" autocomplete="off">
                                                <option selected>Please Select any option</option>
                                                <option value="18 years">18 years</option>
                                                <option value="16 years">16 years</option>
                                                <option value="14 years">14 years</option>
                                                <option value="12 years">12 years</option>
                                                <option value="10 years">10 years</option>
                                                <option value="8 years">8 years</option>
                                                <option value="5 years">5 years</option>
                                                <option value="4 years">4 years</option>
                                                <option value="3 years">3 years</option>
                                                <option value="2 years">2 years</option>
                                                <option value="1 years">1 years</option>
                                                <option value="Prep">Prep</option>
                                                <option value="Nursery">Nursery</option>
                                                <option value="None">None</option>
                                            </select>

                                        </div>

                                        <div class="form-row mb-2">
                                            <label for="University" class="text-white">Institute Name</label>
                                            <select class="form-control m-0" name="uniname" id="uniname">
                                                <option>Select Institute Name</option>
                                                @foreach ($uninames as $uni)
                                                <option value="{{ $uni->id }}">{{ $uni->name }}
                                                </option>
                                                @endforeach


                                            </select>
                                        </div>
                                        <div class="form-row mb-2">
                                            <label for="Degrees" class="text-white">Degree Name</label>
                                            <select class="form-control" name="degreename" id="degreename">
                                                <option>Select Degree Name</option>
                                                @foreach ($degreenames as $uni)
                                                <option value="{{ $uni->id }}">{{ $uni->name }}
                                                </option>
                                                @endforeach


                                            </select>
                                        </div>
                                        <div class="form-row mb-2">
                                            <label for="Subjects" class="text-white">Subjects</label>
                                            <select class="form-control" name="majorsub" id="majorsub">
                                                <option>Select Subjects</option>
                                                @foreach ($majorsubs as $uni)
                                                <option value="{{ $uni->id }}">{{ $uni->name }}
                                                </option>
                                                @endforeach


                                            </select>
                                        </div>
                                        <div class="form-row mb-2">
                                            <label for="Grades" class="text-white">Grades</label>
                                            <select class="form-control" name="grade" id="grade">
                                                <option disabled selected>Select Grades</option>
                                                @foreach ($grades as $uni)
                                                <option value="{{ $uni->id }}">{{ $uni->name }}
                                                </option>
                                                @endforeach


                                            </select>
                                        </div>
                                        <div class="form_row" id="changed">


                                        </div>
                                        <div class="form-row mb-2">
                                            <label for="passingyear" class="text-white">Passing Year</label>
                                            <input type="text" name="passingyear" id="passingyear" class="form-control" placeholder="Select Passing Year">
                                        </div>
                                        <div class="form-row mb-5">
                                            <label for="passingyear" class="text-white">Education
                                                Attachements</label>
                                            <input type="file" name="certifile" id="certifile" class="form-control" required accept=".png,.jpg,.jpeg,.pdf" onchange="validateFile(event, this)" />
                                        </div>

                                        <div style="display:flex;justify-content:center"><button class="btn btn-lg text-dark btn-light text-center">Request for
                                                Updation</button>
                                        </div>
                                        @endforelse
                                    </div>
                                </form>
                                @endforeach
                            </div>
                            <div class="col-2"></div>
                        </div>

                    </div>
                </body>
                <script src="/js/jquery-3.3.1.min.js"></script>
                <script src="/js/jquery.steps.js"></script>
                <script src="/js/main.js"></script>
                <script>
                    var changings = [];
                    $(function() {
                        $('.form-register :input').change(function(e) {

                            $('#changed').append(
                                $('<input>', {
                                    type: 'hidden',
                                    name: "changings[" + $(e.target).attr('id') + "]",
                                    val: $(e.target).val()
                                })
                            );
                            console.log("may be working or not");

                        });


                    });
                </script>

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
                @endsection





</x-app-layout>