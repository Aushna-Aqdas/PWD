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
            @if (auth()->user()->hasRole('Medical Board'))
                <?php
                $user_district = auth()->user()->district;
                $user_district_name = DB::select('Select name from bdistricts where id = ' . $user_district . '');
                $user_district_name = $user_district_name[0]->name;
                ?>
                {{-- Add Board Date --}}
                @if ($user == '')
                <a class="active text-font-size p-2 d-flex text-justify" href="{{ route('doctor-profile.create') }}">Add new
                        Board Date</a>
                @else
                    <a class="active text-font-size p-2 d-flex text-justify" href="{{ route('doctor-profile.index') }}">Board Date Submitted</a>
                @endif

                {{-- Add new Board Date --}}
                <a class="active text-font-size p-2 d-flex text-justify" href="{{ route('doctor-profile.index') }}">Add new
                    Board Date</a>

                {{-- Appointment --}}
                <div class="dropdown dropright">
                    <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
                        data-toggle="dropdown" aria-expanded="false">Appointment</a>
                    <ul class="dropdown-menu animate slideIn ml-6">
                        <li><a style="cursor: default;" href="{{ route('appointment.aindex') }}">View Appointment</a></li>
                        <li><a style="cursor: default;" href="{{ route('appointment.aindex') }}">Create Medical Report</a>
                        </li>
                        <li><a style="cursor: default;" href="{{ route('medicalreport.mbindex') }}">Create Assessment
                                Report</a></li>
                    </ul>
                </div>

                {{-- Re-Assessment --}}
                <div class="dropdown dropright">
                    <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
                        data-toggle="dropdown" aria-expanded="false">Re-Assessment</a>
                    <ul class="dropdown-menu animate slideIn ml-6">
                        <li><a style="cursor: default;" href="{{ route('reassessappoint.indexcopy') }}">View Appointment</a>
                        </li>
                    </ul>
                </div>

                {{-- Solved by PAC --}}
                <div class="dropdown dropright">
                    <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
                        data-toggle="dropdown" aria-expanded="false">Solved by PAC</a>
                    <ul class="dropdown-menu animate slideIn ml-6">
                        <li><a style="cursor: default;" href="/pacsolcs">Cause Cases</a></li>
                        <li><a style="cursor: default;" href="/medicalreport/pacsolvedcases">Referral Cases</a></li>
                    </ul>
                </div>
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