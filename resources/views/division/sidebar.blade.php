@php
    $last_segment = 'http://127.0.0.1:8000/calendar';
    //dd($last_segment);
@endphp

@if ($last_segment)
    <style>
        .sidbarContainer {
            width: 17%;
            height: 170%;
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
            /* background-color:#0e3e66 */
        }

        ul.animate>li>a:hover {

            color: #0e3e66;
            /* background-color:#0e3e66 */
        }

        /* .text-font-size{
      font-size:14px;
        } */
        .dropdown-menu {
            padding: 0 !important;
            min-width: 9rem !important;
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
        .sidbarContainer {

            width: 10%;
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
            /* background-color:#0e3e66 */
        }

        ul.animate>li>a:hover {

            color: #0e3e66;
            /* background-color:#0e3e66 */
        }

        /* .text-font-size{
      font-size:14px;
        } */
        .dropdown-menu {
            padding: 0 !important;
            min-width: 9rem !important;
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
            @if (auth()->user()->hasrole('divisionaldirector'))
                <a class="active text-font-size p-2 d-flex text-justify" href="{{ route('division.stats.dashboard') }}"
                    target="_blank">
                    ADWC Stats
                </a>
                <a class="active text-font-size p-2 d-flex text-justify" 
               href="{{ route('alldashboard.dashboard') }}" target="_blank">
                All Dashboard
            </a>



                {{-- <div class="dropdown">
                    <a class=" dropdown-toggle active text-font-size text-uppercase p-2 d-flex text-justify " href="#"
                        role="button" data-toggle="dropdown" aria-expanded="false"   >
                        ADWC
                    </a>
                    <div class="dropdown-menu">
                        <a class="active text-font-size p-2 d-flex text-justify"
                            href="{{ route('division.stats.dashboard') }}" target="_blank"  style="color: black">
                            ADWC Stats
                        </a>
                        <a class="active text-font-size p-2 d-flex text-justify" href="#" target="_blank"  style="color: black">
                            ADWC Complaints
                        </a>
                    </div>
                </div> --}}
                <a class="active text-font-size text-uppercase p-2 d-flex text-justify  dropdown dropright" href="#"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">DAB
                    <i class="fa fa-chevron-down custom-font-size mt-1 p-1"></i>
                </a>
                <ul class="dropdown-menu animate slideIn ml-6">
                    <li><a style="cursor: default;" href="{{ route('division.dabsdashboard') }}">Data after Completion</a>
                    </li>
                    <li><a style="cursor: default;" href="{{ route('division.we') }}">Data In-Process</a>
                    </li>
                </ul>

                <div class="dropdown">
                    <a class=" dropdown-toggle active text-font-size  p-2 d-flex text-justify " href="#"
                        role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        TABs
                    </a>

                    <div class="dropdown-menu">
                        <a class="p-2 dropdown-item" href="/division/thqshow" target="_blank" style="color: black;">
                            THQ Data In-Process</a>
                    </div>
                </div>


                <a style="cursor: default;" class="active text-font-size p-2 d-flex text-justify "
                    href="{{ route('division.dpcrdpdivision') }}">Doctor</a>

                <a class="active text-font-size p-2 d-flex text-justify" target="_blank" href="/division/labour">Labor</a>
                <a class="active text-font-size p-2 d-flex text-justify " target="_blank" href="/division/Tevta">TEVTA</a>

                <a class="active text-font-size p-2 d-flex text-justify " href="/division/divisiondistrict">PAC</a>
                <a class="active text-font-size p-2 d-flex text-justify " target="blank" href="/division/nadra">NADRA</a>
                <!-- /nadra  -->
                {{-- Nasheman --}}
                <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                    href="/division/nasheman">Nasheman</a>
                <a class="active text-font-size p-2 d-flex text-justify " target="_blank"
                    href="/division/reassessment">Reassessment Cases</a>
                <a class="active text-font-size p-2 d-flex text-justify " target="_blank"
                    href="/division/updatedInfoPwd">Update-Info PWDs Cases</a>
                <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                    href="/division/concession">Concession</a>
                <!-- new button of  divisional himmat card stats for divisional director-->
                <div class="dropdown">
                    <a class=" dropdown-toggle active text-font-size text-uppercase p-2 d-flex text-justify " href="#"
                        role="button" data-toggle="dropdown" aria-expanded="false">
                        Himmat Card
                    </a>
                    <div class="dropdown-menu">
                        <a class="p-2 dropdown-item" href="{{ route('director.divisionhimmatcard') }}"
                            style="cursor: default; color:rgb(37, 30, 30);">
                            Himmat Card Stats
                        </a>
                        {{-- <a class="p-2 dropdown-item" href="/director/himmatcard/pwdVerifiedByVerifier" style="color: #202930">
                        PWD`s Verified by Verifier</a>   --}}
                    </div>
                </div>
                <div class="dropdown">
                    <a class=" dropdown-toggle active text-font-size text-uppercase p-2 d-flex text-justify " href="#"
                        role="button" data-toggle="dropdown" aria-expanded="false">
                        Recommendations
                    </a>

                    <div class="dropdown-menu">
                        <a class="p-2 dropdown-item" href="" style="color: #20c997" title="Coming Soon">
                            Training</a>
                        <a class="p-2 dropdown-item" href="" style="color: #20c997" title="Coming Soon">
                            Assistive Devices</a>
                        <a class="p-2 dropdown-item" href="" style="color: #20c997" title="Coming Soon">
                            Jobs</a>
                    </div>
                </div>

                {{-- Monthlyreports_usama --}}
                <div class="dropdown">
                    <a class=" dropdown-toggle active text-font-size text-uppercase p-2 d-flex text-justify " href="#"
                        role="button" data-toggle="dropdown" aria-expanded="false">
                        Monthly Reports
                    </a>
                    <div class="dropdown-menu">
                        <a class="p-2 dropdown-item" href="/division/dcrcreports"
                            style="cursor: default; color:rgb(37, 30, 30);">
                            DCRCs Reports
                        </a>
                        <a class="p-2 dropdown-item" href="/division/dmcreports"
                            style="cursor: default; color:rgb(37, 30, 30);">
                            DMCs Reports
                        </a>
                        <a class="p-2 dropdown-item" href="/division/dfcreports"
                            style="cursor: default; color:rgb(37, 30, 30);">
                            DFC Reports
                        </a>
                        <!--  <a class="p-2 dropdown-item" href="{{ route('dmform.create') }}" style="cursor: default; color:rgb(37, 30, 30);">
                                        All Reports
                                    </a> -->
                    </div>
                </div>
                {{-- end_monthreports --}}
                <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                    href="/division/verification">Verification</a>
                <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997"
                    title="Coming Soon">Service Provider</a>
                <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997" title="Coming Soon">3%
                    Qouta</a>
                <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                    href="/division/dabsdashboard">Absent Cases</a>
                <a class="active text-font-size p-2 d-flex text-justify " href="/division/notdisabledindex">Not-Disabled
                    PWDs</a>
                @if ($errors->any())
                    <h4>{{ $errors->first() }}</h4>
                @endif
                <div class="dropdown">
                    <a class=" dropdown-toggle active text-font-size text-uppercase p-2 d-flex text-justify "
                        href="#" role="button" data-toggle="dropdown" aria-expanded="false">
                        PWDs Tracking
                    </a>
                    <div class="dropdown-menu">
                        <a class="p-2 dropdown-item" href="">
                            <form action="/statuspwd" method="get">
                                @csrf
                                <input class="submit_on_enter" type="text" name="q" placeholder="Enter CNIC">
                            </form>
                        </a>
                    </div>
                </div>
            @else
                <a class="active text-font-size text-uppercase p-2 d-flex text-justify  dropdown dropright"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                    title="You are not authorised for this" href="#">Dab
                    <i class="fa fa-chevron-down custom-font-size mt-1 p-1"></i>
                </a>
                <ul class="dropdown-menu animate slideIn ml-6">
                    {{-- <li><a class="p-2" href="{{route('district.board.details')}}">
                      District</a></li> --}}
                    <li><a style="
                    cursor: default;"
                            title="You are not authorised for this">Individual DAB</a></li>
                    <li><a style="
                    cursor: default;" title="You are not authorised for this">Data
                            after Completion
                            (Punjab)
                        </a></li>
                    <li><a style="
                    cursor: default;" title="You are not authorised for this">Data
                            In-Process (Punjab)
                        </a></li>
                </ul>
                <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997"
                    title="Coming Soon">TABs</a>
                <a style="
                    cursor: default;" class="active text-font-size p-2 d-flex text-justify "
                    href="#" title="You are not authorised for this">Doctor</a>
                <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997"
                    title="You are not authorised for this">Labor</a>
                <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997"
                    title="You are not authorised for this">TEVTA</a>
                <a class="active text-font-size p-2 d-flex text-justify " href="">PAC</a>
                <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                    title="You are not authorised for this" href="#">NADRA</a>
                <!-- /nadra  -->
                <div class="dropdown">
                    <a class=" dropdown-toggle active text-font-size text-uppercase p-2 d-flex text-justify "
                        title="You are not authorised for this" role="button" data-toggle="dropdown"
                        aria-expanded="false" href="#">
                        Recommendations
                    </a>

                    <div class="dropdown-menu">
                        <a class="p-2 dropdown-item" href="" style="color: #20c997"
                            title="You are not authorised for this">
                            Training</a>
                        <a class="p-2 dropdown-item" href="" style="color: #20c997"
                            title="You are not authorised for this">
                            Assistive Devices</a>
                        <a class="p-2 dropdown-item" href="" style="color: #20c997"
                            title="You are not authorised for this">
                            Jobs</a>
                    </div>
                </div>

                <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997"
                    title="You are not authorised for this">Referral Cases</a>
                <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                    href="/verification">Verification</a>
                <a class="active text-font-size p-2 d-flex text-justify " href=""
                    title="You are not authorised for this">Monthly Reports</a>
                <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997"
                    title="You are not authorised for this">Missing Data</a>
                <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                    title="You are not authorised for this"href="#">Absent Cases</a>
                <a class="active text-font-size p-2 d-flex text-justify " href=""
                    title="You are not authorised for this">Not-Disabled PWDs</a>
                <a class="active text-font-size p-2 d-flex text-justify " href="">PWDs Tracking</a>
            @endif
        @else
            <a class="active text-font-size text-uppercase p-2 d-flex text-justify  dropdown dropright"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                title="You are not authorised for this"href="#">Dab
                <i class="fa fa-chevron-down custom-font-size mt-1 p-1"></i>
            </a>
            <ul class="dropdown-menu animate slideIn ml-6">
                <li><a style="
                     cursor: default;" title="You are not authorised for this">Individual
                        DAB</a></li>
                <li><a style="
                    cursor: default;" title="You are not authorised for this">Data after
                        Completion
                        (Punjab)</a></li>
                <li><a style="
                 cursor: default;" title="You are not authorised for this">Data In-Process
                        (Punjab) </a>
                </li>
            </ul>
            <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997" title="Coming Soon">TABs</a>
            <a style="
            cursor: default;" class="active text-font-size p-2 d-flex text-justify "
                title="You are not authorised for this"href="#">Doctor</a>
            <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997"
                title="You are not authorised for this">Labor</a>
            <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997"
                title="You are not authorised for this">TEVTA</a>
            <a class="active text-font-size p-2 d-flex text-justify " href="">PAC</a>
            <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                title="You are not authorised for this"href="#">NADRA</a>
            <!-- /nadra  -->
            <div class="dropdown">
                <a class=" dropdown-toggle active text-font-size text-uppercase p-2 d-flex text-justify "
                    title="You are not authorised for this" role="button" data-toggle="dropdown" aria-expanded="false"
                    href="#">
                    Recommendations
                </a>

                <div class="dropdown-menu">
                    <a class="p-2 dropdown-item" href="" style="color: #20c997"
                        title="You are not authorised for this">
                        Training</a>
                    <a class="p-2 dropdown-item" href="" style="color: #20c997"
                        title="You are not authorised for this">
                        Assistive Devices</a>
                    <a class="p-2 dropdown-item" href="" style="color: #20c997"
                        title="You are not authorised for this">
                        Jobs</a>
                </div>
            </div>
            <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997"
                title="You are not authorised for this">Referral Cases</a>
            <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                href="/division/verification">Verification</a>
            <a class="active text-font-size p-2 d-flex text-justify " href="#"
                title="You are not authorised for this">Monthly Reports</a>
            <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997"
                title="You are not authorised for this">Missing Data</a>
            <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                title="You are not authorised for this"href="#">Absent Cases</a>
            <a class="active text-font-size p-2 d-flex text-justify " href="#"
                title="You are not authorised for this">Not-Disabled PWDs</a>
            <a class="active text-font-size p-2 d-flex text-justify " href="#">PWDs Tracking</a>
        @endif
    @endauth

</div>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    $(document).ready(function() {

        $('.submit_on_enter').keydown(function(event) {
            // enter has keyCode = 13, change it if you want to use another button
            if (event.keyCode == 13) {
                this.form.submit();
                return false;
            }
        });
    });
    $(".dropdown").on('show.bs.dropdown', function() {

        $('.fa-chevron-right').removeClass()
        $('.').addClass('fa-chevron-down');
    })
    $(".dropdown1").on('show.bs.dropdown', function() {

        $('.fa-chevron-right').removeClass()
        $('.').addClass('fa-chevron-down');
    })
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
