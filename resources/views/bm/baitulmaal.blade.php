<x-app-layout>

    <x-slot name="header">

        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}

        </h2>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class=" overflow-hidden shadow-xl sm:rounded-lg" style="background-color:#00FF7F">
                    <x-jet-welcome />

                </div>

            </div>
        </div>
        @section('content')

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
                    margin: 0px;
                    padding: 0px;
                    border: 1px solid;
                }

                .hide {
                    display: none;
                }
            </style>
            <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
            <!-- Font-->
            <link rel="stylesheet" type="text/css" href="/css/nunito-font.css">
            <link rel="stylesheet" type="text/css" href="/fonts/material-design-iconic-font/css/material-design-iconic-font.min.css">
            <!-- {{ url('css/app.css') }} -->
            <!-- Main Style Css -->
            <link rel="stylesheet" href="/css/style.css" />
            <!-- webcame link -->
            <script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.25/webcam.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
            <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" />
            <link rel="stylesheet" href="cam/assets/css/bootstrap.min.css" />
            <link rel="stylesheet" href="cam/assets/css/layout.css" />
            <link rel="stylesheet" href="cam/assets/css/font-awesome.min.css" />
            <link rel="stylesheet" href="cam/cropper/cropper.css" />
            <meta name="csrf-token" content="content">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <meta name="csrf-token" content="{{ csrf_token() }}">

            <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">


            {{-- dependent dropdown --}}
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
            {{-- Links for pagination --}}
            <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap.min.css" rel="stylesheet">
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>
            <link rel="stylesheet" href="https://cdn.datatables.net/1.10.2/css/jquery.dataTables.min.css">
            <script type="text/javascript" src="https://cdn.datatables.net/1.10.2/js/jquery.dataTables.min.js"></script>
            <script type="text/javascript" src="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>
            {{-- End Links for pagination --}}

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





        <div class="page-content" style="background-color:white;">

            <div class="wizard-v5-content" style="height:500px; width:900px;">

                <div class="wizard-form">

                    <div class="alert alert-success alert-block">
                        <button type="button" class="close" data-dismiss="alert"></button>

                    </div>

                    <input type="hidden" id="user_id" name="user_id" value="{{$user_id}}">
                    <input type="hidden" id="province_id" name="province_id" value="{{$province_id}}">
                    <input type="hidden" id="district_id" name="district_id" value="{{$district_id}}">

                    <div id="form-total">
                        <div class="container mt-5">
                            <div class="row justify-content-center">
                                <div class="col-md-7" style="margin-right:220px; margin-top:30px; margin-bottom:50px;">
                                    <div class="card">
                                        <div class="card-header " style="background-color:#2d3748;  ">
                                            <h2 class="text-success text-light">Old Bait-Ul-Maal Data</h2>
                                        </div>


                                        <div class="card-body">

                                            <form class="form-register" id="form-register" action="/bmsave" method="post" enctype="multipart/form-data">
                                                @csrf

                                                <div class="form-group">



                                                    <div class="row">

                                                        <div class="col-md-3">

                                                            <b> District: </b>
                                                        </div>

                                                        @foreach($district as $dist)

                                                        @if($district_id == $dist->id)

                                                        <div class="col-md-3"> {{$dist->name}} </div>

                                                        @endif

                                                        @endforeach

                                                    </div>

                                                </div>



                                                <div class="row">

                                                    <div class="col-md-3">

                                                        <b> Select Tehsil: </b>
                                                    </div>

                                                    <div class="col-md-3">

                                                        <select id="tehsil_id" name="tehsil_id">

                                                            <option value="">Select Tehsil</option>

                                                            @foreach (App\Models\Tehsil::all() as $key => $value)

                                                            @if($value->district_id == $district_id)

                                                            <option value="{{ $value->id }}">{{ $value->tname }}</option>

                                                            @endif

                                                            @endforeach

                                                        </select>



                                                    </div>

                                                </div>
                                                <div class="form-group">
                                                    <div style="margin-top:12px">
                                                        <b> Select Year: </b>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-2"></div>
                                                        <p> From </p>
                                                        <div class="col-md-4">
                                                            <select class="form-control" id="fromyear" name="fromyear" style="height: 30px;">
                                                                <option value="2010">2010</option>
                                                                <option value="2011">2011</option>
                                                                <option value="2012">2012</option>
                                                                <option value="2013">2013</option>
                                                                <option value="2014">2014</option>
                                                                <option value="2015">2015</option>
                                                                <option value="2016">2016</option>
                                                                <option value="2017">2017</option>
                                                                <option value="2018">2018</option>
                                                                <option value="2019">2019</option>
                                                                <option value="2020">2020</option>
                                                                <option value="2021">2021</option>
                                                                <option value="2022">2022</option>
                                                                <option value="2023">2023</option>
                                                            </select>
                                                        </div>

                                                        <p> To </p>
                                                        <div class="col-md-3">
                                                            <select class="form-control" id="toyear" name="toyear" style="height: 30px;">
                                                                <option value="2010">2010</option>
                                                                <option value="2011">2011</option>
                                                                <option value="2012">2012</option>
                                                                <option value="2013">2013</option>
                                                                <option value="2014">2014</option>
                                                                <option value="2015">2015</option>
                                                                <option value="2016">2016</option>
                                                                <option value="2017">2017</option>
                                                                <option value="2018">2018</option>
                                                                <option value="2019">2019</option>
                                                                <option value="2020">2020</option>
                                                                <option value="2021">2021</option>
                                                                <option value="2022">2022</option>
                                                                <option value="2023">2023</option>
                                                            </select>
                                                        </div>

                                                    </div>

                                                    <div style="margin-top:10px;"><b>Choose File to Upload In Excel:</b></div>
                                                    <div style="margin-left:100px; margin-top:10px;"><input type="file" id="oldfile" name="oldfile" accept=".xlsx" onchange="validateFile(event, 'oldfile')" /></div>

                                                    <script>
                                                        function validateFile(event, fileId) {
                                                            const fileInput = document.getElementById(fileId);
                                                            const file = fileInput.files[0];


                                                            if (file) {
                                                                const fileType = file.type;
                                                                const validTypes = ['application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];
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




                                                    <input type="submit" value="Submit" style="margin-top:20px; margin-left:45%; text-align:center; background-color:#154c79; color:white; padding:10px;">

                                                </div>
                                        </div>
                                    </div>
                                    </form>
                                </div>







                                @endsection
</x-app-layout>