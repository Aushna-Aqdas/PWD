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
            @if (auth()->user()->hasRole('Assessment Board') ||
                    auth()->user()->hasRole('tevta') ||
                    auth()->user()->hasRole('MS DHQ') ||
                    auth()->user()->hasRole('DO Welfare') ||
                    auth()->user()->hasRole('Vocational Trainer'))
                <?php
                $user_district = auth()->user()->district;
                $user_district_name = DB::select('Select name from bdistricts where id = ' . $user_district . '');
                $user_district_name = $user_district_name[0]->name;
                ?>
                @if (auth()->user()->hasrole('Assessment Board'))
                    <div class="dropdown  dropright" >
                        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#"
                        role="button" data-toggle="dropdown" aria-expanded="false">
                            ADWC
                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="p-2 dropdown-item" href="{{ route('nac.referedTherapy') }}" target="_blank"
                                    style="cursor: default; color:#202930">
                                    Refered for <br> Therapy
                                </a>
                            </div>
                    </div>

                @endif

                <a class="active text-font-size p-2 d-flex text-justify" href="{{ route('abIndexDash') }}">View PWD's
                    Statistics</a>
<a class="active text-font-size p-2 d-flex text-justify" href="#" data-bs-toggle="modal" data-bs-target="#boardRoomModal">
     Add Board Room
</a>
                @if (auth()->user()->hasrole('Assessment Board'))
                    <a class="active text-font-size p-2 d-flex text-justify" href="{{ route('appointment.aindex') }}">View
                        Appointment Details</a>
                @endif
                <a class="active text-font-size p-2 d-flex text-justify" href="{{ route('medicalreport.mbindex') }}">View
                    Medical Report</a>
                @if (auth()->user()->hasrole('Assessment Board'))
                    <a class="active text-font-size p-2 d-flex text-justify"
                        href="{{ route('assessmentreport.notdisabledindex') }}">View Not-Disabled PWDs</a>
                @endif
                @if (auth()->user()->hasrole('Assessment Board'))
                    <a class="active text-font-size p-2 d-flex text-justify"
                        href="{{ route('assessmentreport.arindex') }}">Verify Assessment Report</a>
                    <a class="active text-font-size p-2 d-flex text-justify"
                        href="{{ route('assessmentreport.backToMSO') }}">Backed Assessment Report</a>
                    <a class="active text-font-size p-2 d-flex text-justify" href="/assessmentreports/reject">Rejected
                        Cases</a>
                @elseif(auth()->user()->hasrole('MS DHQ'))
                    <div class="dropdown dropright">
                        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#"
                            role="button" data-toggle="dropdown" aria-expanded="false">Medical Reports</a>
                        <ul class="dropdown-menu animate slideIn ml-6">
                            <li><a class="p-2 dropdown-item" href="/listmedrep" style="color: black">Update Medical
                                    Reports</a></li>
                            <li><a class="p-2 dropdown-item" href="/completemedrep" style="color: black">Complete Medical
                                    Reports</a></li>
                        </ul>
                    </div>
                    <a class="active text-font-size p-2 d-flex text-justify"
                        href="{{ route('assessmentreport.msindex') }}">Verify Assessment Report</a>
                    <div class="dropdown dropright">
                        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#"
                            role="button" data-toggle="dropdown" aria-expanded="false">Re-Assessment</a>
                        <ul class="dropdown-menu animate slideIn ml-6">
                            <li><a class="p-2 dropdown-item" href="/assess/arindexcopy" style="color: black">Verify
                                    Re-Assessment Report</a></li>
                        </ul>
                    </div>
                @elseif(auth()->user()->hasrole('Vocational Trainer'))
                    <a class="active text-font-size p-2 d-flex text-justify"
                        href="{{ route('assessmentreport.lindex') }}">Verify Assessment Report</a>
                    <div class="dropdown dropright">
                        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#"
                            role="button" data-toggle="dropdown" aria-expanded="false">Re-Assessment</a>
                        <ul class="dropdown-menu animate slideIn ml-6">
                            <li><a class="p-2 dropdown-item" href="/assess/arindexcopy" style="color: black">Verify
                                    Re-Assessment Report</a></li>
                        </ul>
                    </div>
                @elseif(auth()->user()->hasrole('tevta'))
                    <a class="active text-font-size p-2 d-flex text-justify"
                        href="{{ route('assessmentreport.tindex') }}">Verify Assessment Report</a>
                    <div class="dropdown dropright">
                        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#"
                            role="button" data-toggle="dropdown" aria-expanded="false">Re-Assessment</a>
                        <ul class="dropdown-menu animate slideIn ml-6">
                            <li><a class="p-2 dropdown-item" href="/assess/arindexcopy" style="color: black">Verify
                                    Re-Assessment Report</a></li>
                        </ul>
                    </div>
                @endif
                @if (auth()->user()->hasrole('Assessment Board'))
                    <a class="active text-font-size p-2 d-flex text-justify" href="{{ url('/st') }}">View Status</a>
                    <a class="active text-font-size p-2 d-flex text-justify" href="/GetDpmisSOP">DPMIS SOP's</a>
                    @if (auth()->user()->board == '1')
                        <a class="active text-font-size p-2 d-flex text-justify" href="/dt">PWDs&nbsp;Data&nbsp;With
                            Disability Type</a>
                    @endif
                    <div class="dropdown dropright">
                        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#"
                            role="button" data-toggle="dropdown" aria-expanded="false">Re-Assessment</a>
                        <ul class="dropdown-menu animate slideIn ml-6">
                            <li><a class="p-2 dropdown-item" href="/assess/arindexcopy" style="color: black">Verify
                                    Re-Assessment Report</a></li>
                        </ul>
                    </div>
                    <a class="active text-font-size p-2 d-flex text-justify" href="{{ route('schedule.index') }}">Type Wise
                        Appointment</a>
                    <a class="active text-font-size p-2 d-flex text-justify" href="{{ route('passwrdpwdindex') }}">PWDs
                        Account Edit</a>
                    {{-- <a class="active text-font-size p-2 d-flex text-justify" href="{{route('swo')}}" >Verify DRTC Application</a> --}}
                    <div class="dropdown dropright">
                        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#"
                            role="button" data-toggle="dropdown" aria-expanded="false">DRTC Applicants</a>
                        <ul class="dropdown-menu animate slideIn ml-6">
                            {{--  --}}
                            <li><a class="p-2 dropdown-item" href="{{ route('swo') }}" style="color: black">Verify DRTC
                                    Application</a></li>
                            {{--  --}}
                            <li><a class="p-2 dropdown-item" href="{{ route('drtc.old') }}" style="color: black">Old
                                    DRTC Application</a></li>
                            {{--  --}}
                            <li><a class="p-2 dropdown-item" href="{{ route('olddd') }}" style="color: black">Old
                                    Application List </a></li>
                        </ul>
                        <div class="dropdown dropright">
                            <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#"
                                role="button" data-toggle="dropdown" aria-expanded="false">#Enable Registered
                                Applicants</a>
                            <ul class="dropdown-menu animate slideIn ml-6">
                                {{--  --}}
                                <li><a class="p-2 dropdown-item" href="{{ route('enable.registeredapp') }}"
                                        style="color: black">Registered Applicants</a></li>
                                {{--  --}}
                                <li><a class="p-2 dropdown-item" href="/enableswdverifiedlist"
                                        style="color: black">Verified Applicants</a></li>
                                {{--  --}}
                                <li><a class="p-2 dropdown-item" href="/enableswdrejectedlist"
                                        style="color: black">Rejected Applicants</a></li>
                            </ul>
                        </div>
                @endif
                <div class="dropdown dropright">
                    <a class="active text-font-size text-uppercase p-2 d-flex text-justify dropdown-toggle" href="#"
                        role="button" data-toggle="dropdown" aria-expanded="false">Dab</a>
                    <ul class="dropdown-menu animate slideIn ml-6">
                        <li><a style="cursor: default;" href="{{ route('director.dabsdashboard') }}">Data after
                                Completion ({{ $user_district_name }})</a></li>
                        <li><a style="cursor: default;" href="{{ route('we') }}">Data In-Process
                                ({{ $user_district_name }})</a></li>
                    </ul>
                </div>

                <div class="dropdown dropright">
                    <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#"
                        role="button" data-toggle="dropdown" aria-expanded="false">Stakeholder's Dashboard</a>
                    <ul class="dropdown-menu animate slideIn ml-6">
                        <li><a class="p-2 dropdown-item" href="{{ route('assessmentreport.dpcrdpdistrict') }}"
                                style="color: black">Doctor</a></li>
                        <li><a class="p-2 dropdown-item" href="/labour" style="color: black">Labor</a></li>
                        <li><a class="p-2 dropdown-item" href="/Tevta" style="color: black">TEVTA</a></li>
                        <li><a class="p-2 dropdown-item" href="/director/directordistrict" style="color: black">PAC</a>
                        </li>
                        <li><a class="p-2 dropdown-item" href="{{ route('naddra.getAge') }}"
                                style="color: black">NADRA</a></li>
                    </ul>
                </div>
                <a class="active text-font-size p-2 d-flex text-justify hover-black" title="Coming Soon">TABs</a>
                <a class="active text-font-size p-2 d-flex text-justify " href="/director/reassessment">Reassessment
                    Cases</a>
                <a class="active text-font-size p-2 d-flex text-justify adjust-spacing"
                    href="/director/updatedInfoPwd">Update-Info PWDs Cases</a>
                <div class="dropdown dropright">
                    <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#"
                        role="button" data-toggle="dropdown" aria-expanded="false">Recommendations</a>
                    <ul class="dropdown-menu animate slideIn ml-6">
                        <li><a class="p-2 dropdown-item" href="#" style="color: #20c997; cursor: not-allowed;"
                                title="Coming Soon">Training</a></li>
                        <li><a class="p-2 dropdown-item" href="#" style="color: #20c997; cursor: not-allowed;"
                                title="Coming Soon">Assistive Devices</a></li>
                        <li><a class="p-2 dropdown-item" href="#" style="color: #20c997; cursor: not-allowed;"
                                title="Coming Soon">Jobs</a></li>
                    </ul>
                </div>
                <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                    href="/verification">Verification</a>
                <div class="dropdown dropright">
                    <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#"
                        role="button" data-toggle="dropdown" aria-expanded="false">Monthly Reports</a>
                    <ul class="dropdown-menu animate slideIn ml-6">
                        <li><a class="p-2 dropdown-item" href="/dcrcreports"
                                style="cursor: default; color: #202930">DCRCs Reports</a></li>
                        <li><a class="p-2 dropdown-item" href="/dmcreports" style="cursor: default; color: #202930">DMCs
                                Reports</a></li>
                        <li><a class="p-2 dropdown-item" href="/dfcreports" style="cursor: default; color: #202930">DFC
                                Reports</a></li>
                    </ul>
                </div>
                {{-- <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997"  title="Coming Soon">Missing Data</a> --}}
                <a class="active text-font-size p-2 d-flex text-justify " target="blank" href="/pwdAbsentCases">Absent
                    Cases</a>
                <a class="active text-font-size p-2 d-flex text-justify "
                    href="{{ route('director.assessmentreport.notdisabledindex') }}">Not-Disabled PWDs</a>
                @if ($errors->any())
                    <h4>{{ $errors->first() }}</h4>
                @endif
                <div class="dropdown dropright">
                    <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#"
                        role="button" data-toggle="dropdown" aria-expanded="false">PWDs Tracking</a>
                    <ul class="dropdown-menu animate slideIn ml-6">
                        <li>
                            <a class="p-2 dropdown-item" style="color: #20c997;">
                                <form action="/statuspwd" method="get">
                                    @csrf
                                    <input class="submit_on_enter" type="text" name="q"
                                        placeholder="Enter CNIC/PCRDP Number" style="border: none;">
                                </form>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="dropdown dropright">
                    <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#"
                        role="button" data-toggle="dropdown" aria-expanded="false"> PWD Complaints</a>
                    <ul class="dropdown-menu animate slideIn ml-6">
                        <li><a class="p-2 dropdown-item" href="/mso/mso-complain" style="color: black">Complaints</a>
                        </li>
                        <li><a class="p-2 dropdown-item" href="/mso/mso-complain-stats" style="color: black">Complaint
                                Stats</a></li>
                    </ul>
                </div>
            @else
                <a class="active text-font-size p-2 d-flex text-justify" href=""
                    title="You are not authorised for this">View Medical Report</a>
                @if (auth()->user()->hasrole('Assessment Board'))
                    <a class="active text-font-size p-2 d-flex text-justify" href=""
                        title="You are not authorised for this">View Not-Disabled PWDs</a>
                @endif
                @if (auth()->user()->hasrole('Assessment Board'))
                    <a class="active text-font-size p-2 d-flex text-justify" href=""
                        title="You are not authorised for this">Verify Assessment Report</a>
                @elseif(auth()->user()->hasrole('MS DHQ'))
                    <div class="dropdown dropright">
                        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#"
                            role="button" data-toggle="dropdown" aria-expanded="false">Medical Reports</a>
                        <ul class="dropdown-menu animate slideIn ml-6">
                            <li><a class="p-2 dropdown-item" href="#" style="color: black; cursor: not-allowed;"
                                    title="You are not authorised for this">Update Medical Reports</a></li>
                            <li><a class="p-2 dropdown-item" href="#" style="color: black; cursor: not-allowed;"
                                    title="You are not authorised for this">Complete Medical Reports</a></li>
                        </ul>
                    </div>

                    <a class="active text-font-size p-2 d-flex text-justify" href=""
                        title="You are not authorised for this">Verify Assessment Report</a>
                    <div class="dropdown dropright">
                        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#"
                            role="button" data-toggle="dropdown" aria-expanded="false">Re-Assessment</a>
                        <ul class="dropdown-menu animate slideIn ml-6">
                            <li><a class="p-2 dropdown-item" href="#" style="color: black; cursor: not-allowed;"
                                    title="You are not authorised for this">Verify Re-Assessment Report</a></li>
                        </ul>
                    </div>
                @elseif(auth()->user()->hasrole('Vocational Trainer'))
                    <a class="active text-font-size p-2 d-flex text-justify" href=""
                        title="You are not authorised for this">Verify Assessment Report</a>
                    <div class="dropdown dropright">
                        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#"
                            role="button" data-toggle="dropdown" aria-expanded="false">Re-Assessment</a>
                        <ul class="dropdown-menu animate slideIn ml-6">
                            <li><a class="p-2 dropdown-item" href="#" style="color: black; cursor: not-allowed;"
                                    title="You are not authorised for this">Verify Re-Assessment Report</a></li>
                        </ul>
                    </div>
                @elseif(auth()->user()->hasrole('tevta'))
                    <a class="active text-font-size p-2 d-flex text-justify" href=""
                        title="You are not authorised for this">Verify Assessment Report</a>
                    <div class="dropdown dropright">
                        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#"
                            role="button" data-toggle="dropdown" aria-expanded="false">Re-Assessment</a>
                        <ul class="dropdown-menu animate slideIn ml-6">
                            <li><a class="p-2 dropdown-item" href="#" style="color: black; cursor: not-allowed;"
                                    title="You are not authorised for this">Verify Re-Assessment Report</a></li>
                        </ul>
                    </div>
                @endif
                @if (auth()->user()->hasrole('Assessment Board'))
                    <a class="active text-font-size p-2 d-flex text-justify" href=""
                        title="You are not authorised for this">View Status</a>
                    <a class="active text-font-size p-2 d-flex text-justify" href=""
                        title="You are not authorised for this">DPMIS SOP's</a>
                    @if (auth()->user()->board == '1')
                        <a class="active text-font-size p-2 d-flex text-justify" href=""
                            title="You are not authorised for this">PWDs&nbsp;Data&nbsp;With Disability Type</a>
                    @endif
                    <div class="dropdown dropright">
                        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#"
                            role="button" data-toggle="dropdown" aria-expanded="false">Re-Assessment</a>
                        <ul class="dropdown-menu animate slideIn ml-6">
                            <li><a class="p-2 dropdown-item" href="#" style="color: black; cursor: not-allowed;"
                                    title="You are not authorised for this">Verify Re-Assessment Report</a></li>
                        </ul>
                    </div>

                    <a class="active text-font-size p-2 d-flex text-justify" href=""
                        title="You are not authorised for this">Type Wise Appointment</a>
                    <a class="active text-font-size p-2 d-flex text-justify" href=""
                        title="You are not authorised for this">PWDs Account Edit</a>
                    <a class="active text-font-size p-2 d-flex text-justify" href=""
                        title="You are not authorised for this">Verify DRTC Application</a>
                @endif
                <a class="active text-font-size text-uppercase p-2 d-flex text-justify  dropdown dropright"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                    title="You are not authorised for this" href="#">Dab<i
                        class="fa fa-chevron-down custom-font-size mt-1 p-1"></i></a>
                <ul class="dropdown-menu animate slideIn ml-6">
                    {{-- <li><a class="p-2" href="{{route('district.board.details')}}">District</a></li> --}}
                    <li><a style="cursor: default;" title="You are not authorised for this">Individual DAB</a></li>
                    <li><a style="cursor: default;" title="You are not authorised for this">Data after Completion
                            (Punjab)</a></li>
                    <li><a style="cursor: default;" title="You are not authorised for this">Data In-Process (Punjab) </a>
                    </li>
                </ul>
                <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997"
                    title="Coming Soon">TABs</a>
                <a style="cursor: default;" class="active text-font-size p-2 d-flex text-justify " href="#"
                    title="You are not authorised for this">Doctor</a>
                <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997"
                    title="You are not authorised for this">Labor</a>
                <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997"
                    title="You are not authorised for this">TEVTA</a>
                <a class="active text-font-size p-2 d-flex text-justify " href="">PAC</a>
                <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                    title="You are not authorised for this" href="#">NADRA</a>
                <div class="dropdown">
                    <a class=" dropdown-toggle active text-font-size  p-2 d-flex text-justify "
                        title="You are not authorised for this" role="button" data-toggle="dropdown"
                        aria-expanded="false" href="#">Recommendations</a>
                    <div class="dropdown-menu">
                        <a class="p-2 dropdown-item" href="" style="color: #20c997"
                            title="You are not authorised for this">Training</a>
                        <a class="p-2 dropdown-item" href="" style="color: #20c997"
                            title="You are not authorised for this">Assistive Devices</a>
                        <a class="p-2 dropdown-item" href="" style="color: #20c997"
                            title="You are not authorised for this">Jobs</a>
                    </div>
                </div>
                <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997"
                    title="You are not authorised for this">Referral Cases</a>
                <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                    href="/verification">Verification</a>
                <a class="active text-font-size p-2 d-flex text-justify " href=""
                    title="You are not authorised for this">Monthly Reports</a>
                {{-- <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997"  title="You are not authorised for this">Missing Data</a> --}}
                <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                    title="You are not authorised for this"href="#">Absent Cases</a>
                <a class="active text-font-size p-2 d-flex text-justify " href=""
                    title="You are not authorised for this">Not-Disabled PWDs</a>
                <a class="active text-font-size p-2 d-flex text-justify " href="">PWDs Tracking</a>
            @endif
        @else
            <a class="active text-font-size p-2 d-flex text-justify" href=""
                title="You are not authorised for this">View Medical Report</a>
            @if (auth()->user()->hasrole('Assessment Board'))
                <a class="active text-font-size p-2 d-flex text-justify" href=""
                    title="You are not authorised for this">View Not-Disabled PWDs</a>
            @endif
            @if (auth()->user()->hasrole('Assessment Board'))
                <a class="active text-font-size p-2 d-flex text-justify" href=""
                    title="You are not authorised for this">Verify Assessment Report</a>
            @elseif(auth()->user()->hasrole('MS DHQ'))
                <div class="dropdown">
                    <a class=" dropdown-toggle active text-font-size  p-2 d-flex text-justify " href="#"
                        role="button" data-toggle="dropdown" aria-expanded="false"> Medical Reports</a>
                    <div class="dropdown-menu">
                        <a class="p-2 dropdown-item" href="" style="color: black"
                            title="You are not authorised for this">Update Medical Reports</a>
                        <a class="p-2 dropdown-item" href="" style="color: black"
                            title="You are not authorised for this">Complete Medical Reports</a>
                    </div>
                </div>
                <a class="active text-font-size p-2 d-flex text-justify" href=""
                    title="You are not authorised for this">Verify Assessment Report</a>
                <div class="dropdown">
                    <a class=" dropdown-toggle active text-font-size  p-2 d-flex text-justify " href="#"
                        role="button" data-toggle="dropdown" aria-expanded="false">Re-Assessment</a>
                    <div class="dropdown-menu">
                        <a class="p-2 dropdown-item" href="" style="color: black"
                            title="You are not authorised for this">Verify Re-Assessment Report</a>
                    </div>
                </div>
            @elseif(auth()->user()->hasrole('Vocational Trainer'))
                <a class="active text-font-size p-2 d-flex text-justify" href=""
                    title="You are not authorised for this">Verify Assessment Report</a>
                <div class="dropdown">
                    <a class=" dropdown-toggle active text-font-size  p-2 d-flex text-justify " href="#"
                        role="button" data-toggle="dropdown" aria-expanded="false">Re-Assessment</a>
                    <div class="dropdown-menu">
                        <a class="p-2 dropdown-item" href="" style="color: black"
                            title="You are not authorised for this">Verify Re-Assessment Report</a>
                    </div>
                </div>
            @elseif(auth()->user()->hasrole('tevta'))
                <a class="active text-font-size p-2 d-flex text-justify" href=""
                    title="You are not authorised for this">Verify Assessment Report</a>
                <div class="dropdown">
                    <a class=" dropdown-toggle active text-font-size  p-2 d-flex text-justify " href="#"
                        role="button" data-toggle="dropdown" aria-expanded="false">Re-Assessment</a>
                    <div class="dropdown-menu">
                        <a class="p-2 dropdown-item" href="" style="color: black"
                            title="You are not authorised for this">Verify Re-Assessment Report</a>
                    </div>
                </div>
            @endif
            @if (auth()->user()->hasrole('Assessment Board'))
                <a class="active text-font-size p-2 d-flex text-justify" href=""
                    title="You are not authorised for this">View Status</a>
                <a class="active text-font-size p-2 d-flex text-justify" href=""
                    title="You are not authorised for this">DPMIS SOP's</a>
                @if (auth()->user()->board == '1')
                    <a class="active text-font-size p-2 d-flex text-justify" href=""
                        title="You are not authorised for this">PWDs&nbsp;Data&nbsp;With Disability Type</a>
                @endif
                <div class="dropdown">
                    <a class=" dropdown-toggle active text-font-size  p-2 d-flex text-justify " href="#"
                        role="button" data-toggle="dropdown" aria-expanded="false">Re-Assessment</a>
                    <div class="dropdown-menu">
                        <a class="p-2 dropdown-item" href="" style="color: black"
                            title="You are not authorised for this">Verify Re-Assessment Report</a>
                    </div>
                </div>
                <a class="active text-font-size p-2 d-flex text-justify" href=""
                    title="You are not authorised for this">Type Wise Appointment</a>
                <a class="active text-font-size p-2 d-flex text-justify" href=""
                    title="You are not authorised for this">PWDs Account Edit</a>
                <a class="active text-font-size p-2 d-flex text-justify" href=""
                    title="You are not authorised for this">Verify DRTC Application</a>
            @endif
            <a class="active text-font-size text-uppercase p-2 d-flex text-justify  dropdown dropright"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                title="You are not authorised for this" href="#">Dab<i
                    class="fa fa-chevron-down custom-font-size mt-1 p-1"></i></a>
            <ul class="dropdown-menu animate slideIn ml-6">
                {{-- <li><a class="p-2" href="{{route('district.board.details')}}">District</a></li> --}}
                <li><a style="cursor: default;" title="You are not authorised for this">Individual DAB</a></li>
                <li><a style="cursor: default;" title="You are not authorised for this">Data after Completion (Punjab)</a>
                </li>
                <li><a style="cursor: default;" title="You are not authorised for this">Data In-Process (Punjab) </a></li>
            </ul>
            <a class="active text-font-size p-2 d-flex text-justify hover-black" title="Coming Soon">TABs</a>
            <a style="cursor: default;" class="active text-font-size p-2 d-flex text-justify " href="#"
                title="You are not authorised for this">Doctor</a>
            <a class="active text-font-size p-2 d-flex text-justify" style="color: #20c997"
                title="You are not authorised for this">Labor</a>
            <a class="active text-font-size p-2 d-flex text-justify" style="color: #20c997"
                title="You are not authorised for this">TEVTA</a>
            <a class="active text-font-size p-2 d-flex text-justify " href="">PAC</a>
            <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                title="You are not authorised for this" href="#">NADRA</a>
            <div class="dropdown">
                <a class=" dropdown-toggle active text-font-size  p-2 d-flex text-justify "
                    title="You are not authorised for this" role="button" data-toggle="dropdown" aria-expanded="false"
                    href="#">Recommendations</a>
                <div class="dropdown-menu">
                    <a class="p-2 dropdown-item" href="" style="color: #20c997"
                        title="You are not authorised for this">Training</a>
                    <a class="p-2 dropdown-item" href="" style="color: #20c997"
                        title="You are not authorised for this">Assistive Devices</a>
                    <a class="p-2 dropdown-item" href="" style="color: #20c997"
                        title="You are not authorised for this">Jobs</a>
                </div>
            </div>
            <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997"
                title="You are not authorised for this">Referral Cases</a>
            <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                href="/verification">Verification</a>
            <a class="active text-font-size p-2 d-flex text-justify " href=""
                title="You are not authorised for this">Monthly Reports</a>
            {{-- <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997"  title="You are not authorised for this">Missing Data</a> --}}
            <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                title="You are not authorised for this"href="#">Absent Cases</a>
            <a class="active text-font-size p-2 d-flex text-justify " href=""
                title="You are not authorised for this">Not-Disabled PWDs</a>
            <a class="active text-font-size p-2 d-flex text-justify " href="">PWDs Tracking</a>
        @endauth
    @endif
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

    function gtag() {
        dataLayer.push(arguments);
    }
    gtag('js', new Date());
    gtag('config', 'G-MEJMNHHFKH');
</script>
