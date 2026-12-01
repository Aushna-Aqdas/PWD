<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __(' ') }}
        </h2>


    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <x-jet-welcome />
                @section('content')
                <head>
                    <link rel="stylesheet" href="{{ asset('css/Bootstrap.min.css') }}">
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
                            background-color: transparent;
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
                            background-color: transparent;
                        }

                        .alert-warning-custom {
                            background-color: #fff3cd;
                            border-color: #ffecb5;
                            color: #856404;
                            font-size: 16px;
                            font-weight: 500;
                            padding: 15px;
                            margin-bottom: 20px;
                            border-radius: 5px;
                            position: relative;
                        }

                        .alert-warning-custom .btn-close {
                            font-size: 20px;
                            color: #856404;
                            opacity: 0.8;
                            position: absolute;
                            right: 15px;
                            top: 15px;
                        }
                    </style>
                </head>

                <body>
                    <div style="display:flex;" class="container-fluid m-0 p-0">
                        @if (auth()->user()->hasRole('serviceprovider'))
                        <div class="sidebar" id="sidebar" style="background: #383a4f;">
                        </div>
                        @else
                        <div class="sidebar" id="sidebar">
                            <div class="container">
                                <div class="icon">
                                    <div class="row1 text-white" id="cancel" type="button">✖</div>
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
                                                <a class="" style="color:gray" href="/basicInformationUpdate/{{ $pwdpid->id }}">Basic Information</a>
                                                <a class="" style="color:gray" href="/userUpdate/{{ $pwdpid->id }}">Personal Information</a>
                                                <a class="" style="color:gray" href="/educationupdate/{{ $pwdpid->id }}">Education Information</a>
                                                <a class="" style="color:gray" href="/experienceupdate/{{ $pwdpid->id }}">Experience Information</a>
                                                @php
                                                $assrpt = DB::select(
                                                "SELECT * FROM assessmentreports WHERE pwdpinfos_id = $pwdpid->id",
                                                );
                                                @endphp
                                                @if (strtotime($pwdpid->regdate) < strtotime('2021-10-01') && $assrpt[0]->regb != 'THQ')
                                                    <a class="dropdown-item" href="/medicalupdate/{{ $pwdpid->id }}">Medical Information</a>
                                                @elseif (strtotime($pwdpid->regdate) < strtotime('2023-07-01') && $assrpt[0]->regb == 'THQ')
                                                    <a class="dropdown-item" href="/medicalupdate/{{ $pwdpid->id }}">Medical Information</a>
                                                @endif
                                            </div>
                                        </div>
                                    </li>
                                    @endif
                                    @endforeach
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
                                    <li><a href="/requestDetails">Update Request <br> Tracking</a></li>
                                    <li><a href="/concessions">Concessions</a></li>
                                    <li><a href="/complaintfrom">Complaint</a></li>
                                </ul>
                            </div>
                        </div>
                        @endif
                        <div style="background:#383a4f;" class="row p-0 m-0 some">
                            <div class="col-2"></div>
                            <div class="col border border-2 border-dark pt-5">
                                <div class="row" id="show">
                                    <div class="col">
                                        @if (auth()->user()->hasRole('serviceprovider'))
                                        @else
                                        <button id="SideBar" class="btn btn-primary mt-n5" type="button">Show Side Bar</button>
                                        @endif
                                    </div>
                                </div>
                                @foreach ($pwdpinfo as $pwdpinfo)
                                <?php foreach ($pcrdpno as $value) {
                                    $pcrdp = explode('/', $value->regnum);
                                    $rempcrdp = explode('-', $pcrdp[3]);
                                }
                                ?>
                                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                    <strong>Warning:</strong> Medical information changes may lead to Himmat Card suspension or cancellation. Ensure accuracy and consult authorities if needed.<br>
                                    <strong>انتباہ:</strong> میڈیکل انفارمیشن میں تبدیلی سے ہمت کارڈ کی معطلی یا منسوخی ہو سکتی ہے۔ درستگی یقینی بنائیں اور ضرورت پر متعلقہ حکام سے رجوع کریں۔
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                                <form class="form-register" action="/updatemedical/{{ $pwdpinfo->pwdpinfos_id }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div style="border:2px solid ;border-color: #7a7daa;border-radius:15px; background:#4f5384a9;" class="container border-3 border-dark py-5 px-5 border">
                                        <div style="display: flex;justify-content:center" class="form-row text-center p-4">
                                            <h3 class="text-white text-center">Medical Edit</h3>
                                        </div>
                                        <div class="form-row mb-2">
                                            <label for="University" class="text-white">Type of Disability</label>
                                            <select class="form-control m-0" name="typeofd" id="typeofd">
                                                <option value="">Select Type of Disability</option>
                                                @foreach ($typeofd as $uni)
                                                <option {{ $pwdpinfo->typeofd == $uni->id ? 'selected' : '' }} value="{{ $uni->id }}">{{ $uni->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-row mb-2">
                                            <label for="Degrees" class="text-white">Cause of Disability</label>
                                            <select class="form-control" name="causeofd" id="causeofd">
                                                <option value="">Select Cause of Disability</option>
                                                @foreach ($causeofd as $uni)
                                                <option {{ $pwdpinfo->causeofd == $uni->id ? 'selected' : '' }} value="{{ $uni->id }}">{{ $uni->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-row" id="changed"></div>
                                        <div class="form-row mb-2">
                                            <label for="Subjects" class="text-white">Nature Of Disability</label>
                                            <select class="form-control" name="natureofd" id="natureofd">
                                                <option value="">Select Nature of Disability</option>
                                                @foreach ($natureofd as $uni)
                                                <option {{ $pwdpinfo->natureofd == $uni->id ? 'selected' : '' }} value="{{ $uni->id }}">{{ $uni->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @foreach ($fitornot as $fit)
                                        @endforeach
                                        <div class="form-row mb-2">
                                            <label for="Grades" class="text-white">Fit To Work:</label>
                                            <select class="form-control" name="fittowork" id="fittowork">
                                                <option value="">Select Fit To Work</option>
                                                <option {{ $fit->fittowork == 'Yes' ? 'selected' : '' }} value="Yes">Yes</option>
                                                <option {{ $fit->fittowork == 'No' ? 'selected' : '' }} value="No">No</option>
                                            </select>
                                        </div>
                                        <div class="form-row mb-5">
                                            <label for="passingyear" class="text-white">Medical Certificate Attachments</label>
                                            <input type="file" name="med_attach" id="med_attach" class="form-control" required accept=".png,.jpg,.jpeg,.pdf" onchange="validateFile(event, 'med_attach')" />
                                        </div>
                                        <div style="display:flex;justify-content:center">
                                            <button class="btn btn-lg text-dark btn-light text-center">Request for Updation</button>
                                        </div>
                                    </div>
                                </form>
                                @endforeach
                            </div>
                            <div class="col-2"></div>
                        </div>
                    </div>
                </body>
                <script src="{{ asset('js/jquery-3.3.1.min.js') }}"></script>
                <script src="{{ asset('js/bootstrap.min.js') }}"></script>
                <script src="/js/jquery.steps.js"></script>
                <script src="/js/main.js"></script>
                <script>
                    const sidebar = document.getElementById('sidebar');
                    const SideBar = document.getElementById('SideBar');
                    const cancel = document.getElementById('cancel');

                    SideBar.addEventListener("click", myFunction);

                    function myFunction() {
                        console.log('clicked');
                        sidebar.classList.remove('hide');
                        sidebar.classList.add('show');
                    }

                    cancel.addEventListener('click', abc);

                    function abc() {
                        console.log('cancel button is clicked');
                        sidebar.classList.remove('show');
                        sidebar.classList.add('hide');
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
                    var changings = [];
                    $(function() {
                        var regdt;
                        var regd;
                        var regb;
                        var regnum;
                        var pcrdpno;
                        $('.form-register :input').change(function(e) {
                            if ($(e.target).attr('id') == 'regdt') {
                                regdt = $('#regdt').val();
                                regd = '';
                                regb = '';
                                regnum = $('#regnum').val();
                                pcrdpno = 'PCRDP/' + regdt + '/' + regd + '/' + regb + '-PB-' + regnum;
                            } else if ($(e.target).attr('id') == 'regd') {
                                regdt = $('#regdt').val();
                                regd = $('#regd').val();
                                regb = '';
                                regnum = $('#regnum').val();
                                pcrdpno = 'PCRDP/' + regdt + '/' + regd + '/' + regb + '-PB-' + regnum;
                                console.log(pcrdpno);
                            } else if ($(e.target).attr('id') == 'regb') {
                                regdt = $('#regdt').val();
                                regd = $('#regd').val();
                                regb = $('#regb').val();
                                regnum = $('#regnum').val();
                                pcrdpno = 'PCRDP/' + regdt + '/' + regd + '/' + regb + '-PB-' + regnum;
                                $('#changed').append(
                                    $('<input>', {
                                        type: 'hidden',
                                        name: "changings[regnum]",
                                        val: pcrdpno
                                    })
                                );
                            } else if ($(e.target).attr('id') == 'regnum') {
                                regdt = $('#regdt').val();
                                regd = $('#regd').val();
                                regb = $('#regb').val();
                                regnum = $('#regnum').val();
                                pcrdpno = 'PCRDP/' + regdt + '/' + regd + '/' + regb + '-PB-' + regnum;
                                $('#changed').append(
                                    $('<input>', {
                                        type: 'hidden',
                                        name: "changings[regnum]",
                                        val: pcrdpno
                                    })
                                );
                            } else {
                                $('#changed').append(
                                    $('<input>', {
                                        type: 'hidden',
                                        name: "changings[" + $(e.target).attr('id') + "]",
                                        val: $(e.target).val()
                                    })
                                );
                            }
                        });
                    });
                </script>
                <script>
                    $(document).ready(function() {
                        var regnum1 = @json($pcrdp);
                        var regnum2 = @json($rempcrdp);
                        console.log(regnum1);
                        $('#regdt').on('change', function() {
                            var regdt_id = this.value;
                            $("#regd").html('');
                            $.ajax({
                                url: "{{ url('Regd-b') }}",
                                type: "POST",
                                data: {
                                    regdt_id: regdt_id,
                                    _token: '{{ csrf_token() }}'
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

                        var regdt_id = $('#regdt').val();
                        $("#regd").html('');
                        console.log(regdt_id, regnum1[2]);
                        $.ajax({
                            url: "{{ url('Regd-b') }}",
                            type: "POST",
                            data: {
                                regdt_id: regdt_id,
                                _token: '{{ csrf_token() }}'
                            },
                            dataType: 'json',
                            success: function(result) {
                                $('#regd').html('<option value="">Select District</option>');
                                $.each(result.regds, function(key, value) {
                                    $("#regd").append('<option ' + (value.name == regnum1[2] ? 'selected' : '') + ' value="' + value.name + '">' + value.name + '</option>');
                                });
                                $('#regb').html('<option value="">Select District First</option>');
                            }
                        });

                        var regd_id = regnum1[2];
                        $("#regb").html('');
                        $.ajax({
                            url: "{{ url('Regb') }}",
                            type: "POST",
                            data: {
                                regd_id: regd_id,
                                _token: '{{ csrf_token() }}'
                            },
                            dataType: 'json',
                            success: function(result) {
                                $('#regb').html('<option value="">Select Medical Board</option>');
                                $.each(result.regbs, function(key, value) {
                                    $("#regb").append('<option ' + (value.name == regnum2[0] ? 'selected' : '') + ' value="' + value.name + '">' + value.name + '</option>');
                                });
                            }
                        });

                        $('#regd').on('change', function() {
                            var regd_id = this.value;
                            $("#regb").html('');
                            $.ajax({
                                url: "{{ url('Regb') }}",
                                type: "POST",
                                data: {
                                    regd_id: regd_id,
                                    _token: '{{ csrf_token() }}'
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
            </div>
        </div>
    </div>
</x-app-layout>
