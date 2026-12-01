<head>
    <link href="css/styles.css" rel="stylesheet" />
    <style>
        @media only screen and (min-width: 576px) {
            .lrnav {
                margin-bottom: 20px
            }
        }
    </style>
    <title>DPMIS</title>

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
</head>
<nav class="navbar navbar-expand-lg bg-secondary text-uppercase text-sm-left fixed-top lrnav" id="mainNav">
    <div class="container">
        <a class="navbar-brand js-scroll-trigger" href="/"><i class=""></i>{{ "__PWD's" }} </a>
        <button class="navbar-toggler navbar-toggler-right text-uppercase font-weight-bold bg-primary text-white rounded"
            type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive"
            aria-expanded="false" aria-label="Toggle navigation">
            <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ route('register') }}"
                class="ml-4 text-sm text-gray-700 underline">Register</a>
            <i class="fas fa-bars"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav ml-auto">
                @if (Route::has('login'))
                    @auth
                        <li class="nav-item mx-0 mx-lg-1">
                            @if (auth()->user()->hasrole('Admin'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ url('/admindashboard') }}"
                                    class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('FocalPerson'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ url('/focalperson/dashboard') }}"
                                    class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('QA role'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ url('/vendordashboard') }}"
                                    class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('Medical Board'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ url('/MBdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('Assessment Board'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ url('/abdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('DD'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ url('/dddashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('AMIS'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ url('/amisdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('DO Welfare'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ route('abdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('tevta'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ url('/DSdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('Vocational Trainer'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ route('abdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('MS DHQ'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ route('abdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('Drtc Swo'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ url('/DSdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('consultantdoc'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ url('/DSdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('Directorpcrdp'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="/pwddashboard"
                                    class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('nadra'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="/dashnadra"
                                    class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('PAC'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ route('pacdashboard') }}"
                                    class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('vendor'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ url('/filesentrydashboard') }}"
                                    class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('user'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ url('/dashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                            @else
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="/"
                                    class="text-sm text-gray-700 underline">Dashboard</a>
                            @endif
                        </li>
                    @else
                        <li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                href="{{ route('login') }}" class="text-sm text-gray-700 underline">Login</a></li>

                        @if (Route::has('register'))
                            <li class="nav-item mx-0 mx-lg-1"><a
                                    class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ route('register') }}"
                                    class="ml-4 text-sm text-gray-700 underline">Register</a></li>
                        @endif
                    @endauth
                @endif
            </ul>
        </div>
    </div>
</nav>

<body style="margin-top: 130px; background-color: #6286C2;">
    <div id="wrapper">
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="wrapper">
                    <div class="col-md-12">
                        <!-- Success and Error Messages -->
                        <div class="col-md-12">
                            @if ($message = Session::get('success'))
                                <div class="alert alert-success alert-block" style= "display:block">
                                    <button type="button" class="close" data-dismiss="alert">×</button>
                                    <strong>{{ $message }}</strong>
                                </div>
                            @endif
                            @if ($message = Session::get('error'))
                                <div class="alert alert-success alert-block" style= "display:block">
                                    <button type="button" class="close" data-dismiss="alert">×</button>
                                    <strong>{{ $message }}</strong>
                                </div>
                            @endif
                        </div>
                        <!-- End of Success and Error Messages -->
                        <div class="row">
                            <div class="col-md-2"></div>
                            <div class="col-md-8" style="border-radius:20px; background:#dfe0e0;">
                                <h3 class="justify-content-center justify-align-center" style="text-align: center;">
                                    Login Issue Complaint</h3>
                                <form class="" action="/StoreOpenComplaint" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">

                                        <div class="col-md-3 my-3">
                                            <span class="font-weight-bold">Registration PCRDP No. : </span>
                                        </div>
                                        <div class="col-md-2 my-3">
                                            <select class="form-control" id="regdt" name="regdt">
                                                <option value="">Select</option>
                                                @foreach (App\Models\Regdt::all() as $key => $value)
                                                    <option value="{{ $value->name }}">{{ $value->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2 my-3">
                                            <select class="form-control" id="regd" name="regd">
                                            </select>
                                        </div>
                                        <div class="col-md-2 my-3">
                                            <select class="form-control" id="regb" name="regb">
                                            </select>
                                        </div>
                                        <div class="col-md-1 my-3">
                                            <span class="mt-2">-PB-</span>
                                        </div>
                                        <div class="col-md-2 my-3">
                                            <input type="text" placeholder="Reg num" class="form-control"
                                                id="regn" name="regn">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-2 my-3">
                                            <label for="colFormLabelLg" class="col-form-label font-weight-bold"
                                                id="textLable">CNIC<span style="color: red;">*</span> :</label>
                                        </div>
                                        <div class="col-md-4 my-3">
                                            <input type="number" class="form-control" id="colFormLabelLg"
                                                placeholder="" name="cnic" required>
                                        </div>
                                        <div class="col-md-2 my-3">
                                            <label for="colFormLabelLg" class="col-form-label font-weight-bold"
                                                id="textLable">Contact
                                                Number<span style="color: red;">*</span>:</label>
                                        </div>
                                        <div class="col-md-4 my-3">
                                            <input type="number" class="form-control" id="colFormLabelLg"
                                                placeholder="" name="phoneno" required>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12 my-3">
                                            <label for="colFormLabelLg" class="col-form-label" id="textLable"><b>
                                                    Complaint Details (max 2000 words)<span
                                                        style="color: red;">*</span> :
                                                </b>
                                            </label>
                                        </div>
                                        <div class="col-md-12 my-3">
                                            <textarea class="form-control" id="colFormLabelLg" rows="5" name="complaint_details" maxlength="2000"
                                                style="padding:5px;" required></textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <span><b>Note: </b> Attach only your disability certificate.</span>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4">
                                            @include('complain.component.audio')
                                        </div>
                                        <div class="col-md-4">
                                            @include('complain.component.camera')
                                        </div>
                                        <div class="col-md-4">
                                            @include('complain.component.video')
                                        </div>

                                        <div class="col-md-12 ">
                                            <div class="text-center m-5">
                                                <button type="submit" style="" name="submit"
                                                    class="btn btn-lg btn-primary">SUBMIT</button>
                                            </div>
                                        </div>
                                    </div>
                            </div>
                            </form>
                        </div>
                        <div class="col-md-2"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    {{-- style --}}
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins&display=swap');

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        h3 {
            font-size: 2vw;
            font-weight: bold;
            margin: 40px 0px 30px 0px;
        }

        #textLable {
            color: #222D32;
            font-size: 1vw;
        }

        #colFormLabelLg,
        #colFormSelect {
            background-color: white;
            border-style: none;
        }

        #system_name,
        #subcategory,
        #category {
            background-color: white;
            border-style: none;
        }
    </style>
    {{-- scripts --}}
    <script>
        function getCat(val) {
            //alert('val');
            $.ajax({
                type: "POST",
                url: "getsubcat.php",
                data: 'catid=' + val,
                success: function(data) {
                    $("#subcategory").html(data);

                }
            });
        }
    </script>
    <script>
        $(document).ready(function() {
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
                            $("#regb").append('<option value="' + value.name + '">' +
                                value.name + '</option>');
                        });
                    }
                });
            });
        });
    </script>


</body>
