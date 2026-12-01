@php
    $last_segment = 'http://127.0.0.1:8000/calendar';
@endphp
@if ($last_segment)
    <style>
        #sidebar a.active.text-font-size.p-2.d-flex.text-justify.hover-black {
            color: white;
        }

        #sidebar a.active.text-font-size.p-2.d-flex.text-justify.hover-black:hover {
            color: black;
        }

        .sidbarContainer {
            width: 13%;
            height: 170%;
            overflow: auto;
            margin-top: 20%;
            background-color: #0e3e66;
        }

        .sidbarContainer a {
            display: flex;
            padding: 5px;
            text-decoration: none;
            color: white;
        }

        .custom-font-size {
            font-size: 10px;
        }

        .sidbarContainer>a:hover {
            background-color: #fff;
            color: #0e3e66
        }

        @media (min-width: 768px) {
            .animate {
                animation-duration: 0.3s !important;
                -webkit-animation-duration: 0.3s !important;
                animation-fill-mode: both !important;
                -webkit-animation-fill-mode: both;
            }
        }

        @keyframes slideIn {
            0% {
                transform: translateY(1rem);
                opacity: 0;
            }

            100% {
                transform: translateY(3rem);
                opacity: 1;
            }

            0% {
                transform: translateY(1rem);
                opacity: 0;
            }
        }

        @-webkit-keyframes slideIn {
            0% {
                -webkit-transform: transform;
                -webkit-opacity: 0;
            }

            100% {
                -webkit-transform: translateY(0);
                -webkit-opacity: 1;
            }

            0% {
                -webkit-transform: translateY(1rem);
                -webkit-opacity: 0;
            }
        }

        .slideIn {
            -webkit-animation-name: slideIn;
            animation-name: slideIn;
        }

        ul.animate>li:hover {
            /* color:#0e3e66; */
        }

        ul.animate>li>a {
            color: black;
        }

        ul.animate>li>a:hover {
            color: #0e3e66;
        }

        .dropdown-menu {
            padding: 0 !important;
            min-width: 9rem !important;
        }

        .dropdown-toggle:hover {
            background-color: white;
            color: black;
        }

        @media screen and (max-width: 700px) {
            .sidbarContainer {
                width: 100%;
                height: auto;
                position: relative;
                margin-top: 0% !important;
            }

            .sidbarContainer a {
                float: left;
            }

            div.content {
                margin-left: 0;
            }
        }

        @media (min-width: 768px) and (max-width:1024px) {
            .sidbarContainer {
                height: 156% !important;
            }
        }

        @media screen and (max-width: 400px) {
            .sidbarContainer a {
                text-align: center;
                float: none;
            }
        }
    </style>
@else
    <style>
        #sidebar a.active.text-font-size.p-2.d-flex.text-justify.hover-black {
            color: white;
        }

        #sidebar a.active.text-font-size.p-2.d-flex.text-justify.hover-black:hover {
            color: black;
        }

        #sidebar a.active.text-font-size.p-2.d-flex.text-justify {
            word-spacing: normal;
        }

        .sidbarContainer {

            width: 15%;
            height: 122%;
            overflow: auto;
            margin-top: 20%;
            background-color: #0e3e66;
        }

        .sidbarContainer a {
            display: flex;
            /*justify-content:center;*/
            padding: 5px;
            text-decoration: none;
            color: white;

        }

        .custom-font-size {
            font-size: 10px;
        }

        .sidbarContainer>a:hover {
            background-color: #fff;
            color: #0e3e66
        }

        @media (min-width: 768px) {
            .animate {
                animation-duration: 0.3s !important;
                -webkit-animation-duration: 0.3s !important;
                animation-fill-mode: both !important;
                -webkit-animation-fill-mode: both;
            }
        }

        @keyframes slideIn {
            0% {
                transform: translateY(1rem);
                opacity: 0;
            }

            100% {
                transform: translateY(3rem);
                opacity: 1;
            }

            0% {
                transform: translateY(1rem);
                opacity: 0;
            }
        }

        @-webkit-keyframes slideIn {
            0% {
                -webkit-transform: transform;
                -webkit-opacity: 0;
            }

            100% {
                -webkit-transform: translateY(0);
                -webkit-opacity: 1;
            }

            0% {
                -webkit-transform: translateY(1rem);
                -webkit-opacity: 0;
            }
        }

        .slideIn {
            -webkit-animation-name: slideIn;
            animation-name: slideIn;
        }

        ul.animate>li:hover {
            /* color:#0e3e66; */
        }

        ul.animate>li>a {
            color: black;
        }

        ul.animate>li>a:hover {
            color: #0e3e66;
        }

        .dropdown-menu {
            padding: 0 !important;
            min-width: 9rem !important;
        }

        .dropdown-toggle:hover {
            background-color: white;
            color: black;
        }

        @media screen and (max-width: 700px) {
            .sidbarContainer {
                width: 100%;
                height: auto;
                position: relative;
                margin-top: 0% !important;
            }

            .sidbarContainer a {
                float: left;
            }

            div.content {
                margin-left: 0;
            }
        }

        @media (min-width: 768px) and (max-width:1024px) {
            .sidbarContainer {
                height: 143% !important;
            }
        }

        @media screen and (max-width: 400px) {
            .sidbarContainer a {
                text-align: center;
                float: none;
            }
        }
    </style>
@endif
<div id="sidebar" class="sidbarContainer m-0 p-0 position-absolute">
    @if (Route::has('login'))
        @auth
            @if (auth()->user()->hasRole('thqswo'))
                <?php
                $user_district = auth()->user()->district;
                $user_district_name = DB::select('Select name from bdistricts where id = ' . $user_district . '');
                $user_district_name = $user_district_name[0]->name;
                ?>

                {{-- View Not-Disabled PWDs --}}
                <a class="active text-font-size p-2 d-flex text-justify"
                    href="{{ route('assessmentreport.notdisabledindex') }}">View
                    Not-Disabled PWDs</a>

                {{-- DPMIS SOP's --}}
                <a class="active text-font-size p-2 d-flex text-justify" href="/GetDpmisSOP">DPMIS SOP's</a>

                {{-- PWDs Data With Disabiltiy Type --}}
                <a class="active text-font-size p-2 d-flex text-justify" href="/dt">PWDs Data With Disabiltiy Type</a>

                {{-- Verify Re-Assessment --}}
                <div class="dropdown dropright">
                    <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
                        data-toggle="dropdown" aria-expanded="false">View Re-Assessment</a>
                    <ul class="dropdown-menu animate slideIn ml-6">
                        <li><a style="cursor: default;" href="{{ route('reappointment.reaindex') }}">Create Medical Report</a>
                        </li>
                        <li><a class="active text-font-size p-2 d-flex text-justify"
                                href="{{ route('thqreassessmentreport.rearindexthq') }}">Verify Assessment Report</a></li>
                    </ul>
                </div>
                {{-- <a class="active text-font-size p-2 d-flex text-justify" href="/assess/arindexcopy">Verify Re-Assessment</a> --}}

                {{-- Type Wise-Appointment --}}
                <a class="active text-font-size p-2 d-flex text-justify" href="{{ route('schedule.index') }}">Type
                    Wise-Appointment</a>

                {{--  DRTC Application --}}
                <div class="dropdown dropright">
                    <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
                        data-toggle="dropdown" aria-expanded="false">DRTC Application</a>
                    <ul class="dropdown-menu animate slideIn ml-6">
                        <li><a style="cursor: default;" href="{{ route('swo') }}">Verify DRTC Application</a></li>
                        <li><a style="cursor: default;" href="{{ route('drtc.old') }}">Old DRTC Application</a></li>
                    </ul>
                </div>

                <div class="dropdown dropright">
                    <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
                        data-toggle="dropdown" aria-expanded="false">View Appointments</a>
                    <ul class="dropdown-menu animate slideIn ml-6">
                        <li><a style="cursor: default;" href="{{ route('appointment.aindex') }}">Create Medical Report</a>
                        </li>
                        <li><a class="active text-font-size p-2 d-flex text-justify"
                                href="{{ route('thqassessmentreport.arindexthq') }}">Verify Assessment Report</a></li>
                    </ul>
                </div>
                <a class="active text-font-size p-2 d-flex text-justify"
                    href="{{ route('assessmentreport.thqbackToMSO') }}">Backed Assessment Reports</a>
                {{-- THQ --}}
                {{-- <div class="dropdown dropright">
                    <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
                        data-toggle="dropdown" aria-expanded="false">THQ</a>
                    <ul class="dropdown-menu animate slideIn ml-6">
                        <li><a style="cursor: default;" href="/thqmso">Upload THQ</a></li>
                        <li><a style="cursor: default;" href="/archivethqs">Update THQ Data</a></li>
                        <li><a style="cursor: default;" href="/showthqcertmso">ENTRY THQ data</a></li>
                    </ul>
                </div> --}}

                {{-- #Enable Registered Applicants --}}
                <div class="dropdown dropright">
                    <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
                        data-toggle="dropdown" aria-expanded="false"># Enabled</a>
                    <ul class="dropdown-menu animate slideIn ml-6">
                        <li><a style="cursor: default;" href="{{ route('enable.registeredapp') }}">Verified Applicants</a>
                        </li>
                        <li><a style="cursor: default;" href="/enableswdverifiedlist">Referral Cases</a></li>
                        <li><a style="cursor: default;" href="/enableswdrejectedlist">Rejected Applicants</a></li>
                    </ul>
                </div>
                <a class="active text-font-size p-2 d-flex text-justify" href="{{route('passwrdpwdindex')}}">PWD's Account Edit</a>
            @endif
        @endauth
    @endif
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        $('.submit_on_enter').keydown(function(event) {
            // enter has keyCode = 13, change xait if you want to use another button
            if (event.keyCode == 13) {
                this.form.submit();
                return false;
            }
        });
    });
    $(".dropdown").on('show.bs.dropdown', function(xa) {
        $('.fa-chevron-right').removeClass();
        $('.').addClass('fa-chevron-down');
    });
    $(".dropdown1").on('show.bs.dropdown', function() {
        $('.fa-chevron-right').removeClass();
        $('.').addClass('fa-chevron-down');
    });
</script>

 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>