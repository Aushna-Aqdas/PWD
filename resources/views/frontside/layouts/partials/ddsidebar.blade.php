@php
    $last_segment = 'http://127.0.0.1:8000/calendar';
@endphp
@if ($last_segment)
    <style>
        /* CSS for white color on initial state and black color on hover */
        #sidebar a.active.text-font-size.p-2.d-flex.text-justify.hover-black {
            color: white;
        }

        #sidebar a.active.text-font-size.p-2.d-flex.text-justify.hover-black:hover {
            color: black;
        }

        /* CSS to adjust spacing for specific links */
        #sidebar .adjust-spacing {
            margin-right: 10px;
            /* Change this value as needed to adjust the spacing */
        }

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
    transform: translateY(0);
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

        #sidebar .mydropdown-submenu>.dropdown-toggle {
            background-color: transparent;
            box-shadow: none;
            color: white;
            border: none;
        }

        .mydropdown-submenu.show>button.dropdown-toggle {
            box-shadow: none;
            border: none;
        }

        #sidebar .mydropdown-menu li a {
            color: black;
        }

        #sidebar .mydropdown-menu li a:hover {
            color: black;
            background-color: #f1f1f1;
        }

        .mydropdown-submenu {
            position: relative;
        }

        .mydropdown-submenu>.mydropdown-menu {
            top: 0%;
            left: 0;
            border-radius: 4px;
            opacity: 1;
            margin-top: -5px !important;
            padding: 0;
        }

        .mydropdown-submenu.show>button.dropdown-toggle {
            box-shadow: none;
            border: none;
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

        #sidebar .mydropdown-submenu>.dropdown-toggle {
            background-color: transparent;
            box-shadow: none;
            color: white;
            border: none;
        }

        .mydropdown-submenu.show>button.dropdown-toggle {
            box-shadow: none;
            border: none;
        }

        #sidebar .mydropdown-menu li a {
            color: black;
        }

        #sidebar .mydropdown-menu li a:hover {
            color: black;
            background-color: #f1f1f1;
        }

        .mydropdown-submenu {
            position: relative;
        }

        .mydropdown-submenu>.mydropdown-menu {
            top: 0%;
            left: 0;
            border-radius: 4px;
            opacity: 1;
            margin-top: -5px !important;
            padding: 0;
        }

        .mydropdown-submenu.show>button.dropdown-toggle {
            box-shadow: none;
            border: none;
        }

        .dropdown-toggle:hover {
            background-color: white;
            color: black;
        }
    </style>
@endif
<div id="sidebar" class="sidbarContainer m-0 p-0 position-absolute" style="overflow-x:hidden;">
    @if (Route::has('login'))
        @auth
            <?php
            $array = ['haseebmovo@gmail.com', 'ddoucdo5@gmail.com', 'sh.imdadssw@gmail.com', 'asifdogsr123@gmail.com'];
            ?>
            @if (auth()->user()->hasRole('DD') && in_array(auth()->user()->email, $array))
                <div class="dropdown dropright mt-4">
                    <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
                        data-toggle="dropdown" aria-expanded="false">Bait-Ul-Maal</a>
                    <ul class="dropdown-menu animate slideIn ml-6">
                        <li><a class="p-2 dropdown-item" href="/ddbmdashboard" style="color: black">BM Dashboard</a></li>
                        <li><a class="p-2 dropdown-item" href="/financialinput" style="color: black">Financial Input</a>
                        </li>
                        <li><a class="p-2 dropdown-item" href="/financialview" style="color: black">Financial View</a></li>
                        <li><a class="p-2 dropdown-item" href="/fundreappropriation" style="color: black">Fund
                                Re-Appropriation</a></li>
                        <li><a class="p-2 dropdown-item" href="/reappropriationlist" style="color: black">Re-Appropriation
                                List</a></li>
                        <li><a class="p-2 dropdown-item" href="/bmcomplaint" style="color: black">BM Complaints List</a>
                        </li>
                        <li><a class="p-2 dropdown-item" href="/monthlyreport" style="color: black">Monthly Report</a></li>
                        <li><a class="p-2 dropdown-item" href="/mkbapplications" style="color: black">MKB Applications</a></li>





                    </ul>
                </div>

                <div class="row ml-2" style="">
                    <form id="msform" action="/trackinguser" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="text" name="cnic" placeholder="CNIC BM Tracking" id="cnic" required
                            style="width:150px;">
                        <button type="submit">Track</button>
                    </form>
                </div>
                <div class="row">
                    <div class="col-md-1"></div>
                    @if (session('trackinginfo'))
                        <div class="" style="color:white;font-size:15px;">
                            {{ session('trackinginfo') }}
                        </div>
                    @endif
                </div>




    </div>
@elseif(auth()->user()->hasRole('DD'))
    <?php
    $user_district = auth()->user()->district;
    $user_district_name = DB::select('Select name from bdistricts where id = ' . $user_district . '');
    $user_district_name = $user_district_name[0]->name;
    ?>
    {{-- <a class="active text-font-size p-2 d-flex text-justify" href="{{ route('deputy_director.stats.dashboard') }}" target="_blank">
                            ADWC Stats
                        </a> --}}

    <div class="dropdown dropright">
          <a href="{{ route('cnicdashboard') }}" class="btn btn-primary btn-sm">
                            HC Priority Case({{ Auth::user()->district ?? 'Not Set' }})
                        </a>
        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
            data-toggle="dropdown" aria-expanded="false">ADWC</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li><a class="p-2 dropdown-item" href="{{ route('deputy_director.stats.dashboard') }}" style="color: black">ADWC
                    Stats</a></li>
            <li><a class="p-2 dropdown-item" href="{{ route('ddComplaintADWC') }}" style="color: black">ADWC Complaints</a>
            </li>
            <li><a class="p-2 dropdown-item" href="{{ route('ddDevice') }}" style="color: black">Device Stats</a>
            </li>

        </ul>
    </div>
   <div class="dropdown dropright">
    <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
        data-toggle="dropdown" aria-expanded="false">Anti Beggars</a>
    <ul class="dropdown-menu animate slideIn ml-6">
        <li><a class="p-2 dropdown-item" href="{{ route('dd.antiBeggars.dashboard') }}" style="color: black">Dashboard</a></li>
        <li><a class="p-2 dropdown-item" href="{{ route('dd.voluntary.pending') }}" style="color: black">Pending Approval</a></li>
        <li><a class="p-2 dropdown-item" href="{{ route('dd.voluntary.approved') }}" style="color: black">Approved Cases</a></li>
        <li><a class="p-2 dropdown-item" href="{{ route('dd.voluntary.rejected') }}" style="color: black">Rejected Cases</a></li>
        <li><a class="p-2 dropdown-item" href="{{ route('dd.voluntary.discharge') }}" style="color: black">Discharge Approvals</a></li>
        {{-- OLD WORK TEMPORARILY HIDDEN
        <li><a class="p-2 dropdown-item" href="{{ route('dd.antiBeggars.publicReports.list') }}" style="color: black">Public Reports</a></li>
        <li><a class="p-2 dropdown-item" href="{{ route('dd.antiBeggars.capture.index') }}" style="color: black">Captures List</a></li>
        <li><a class="p-2 dropdown-item" href="{{ route('dd.antiBeggars.capture.create') }}" style="color: black">Capture Form</a></li>
        <li><a class="p-2 dropdown-item" href="{{ route('dd.antiBeggars.handover.create') }}" style="color: black">Handover Form</a></li>
        <li><a class="p-2 dropdown-item" href="{{ route('dd.antiBeggars.universalForm.index') }}" style="color: black">Rehabilitation Registrations</a></li>
        <li><a class="p-2 dropdown-item" href="{{ route('dd.antiBeggars.universalForm.create') }}" style="color: black">New Registration</a></li>
        <li><a class="p-2 dropdown-item" href="{{ route('dd.antiBeggars.activities.index') }}" style="color: black">Activities List</a></li>
        <li><a class="p-2 dropdown-item" href="{{ route('dd.antiBeggars.activities.create') }}" style="color: black">Activities Form</a></li>
        <li><a class="p-2 dropdown-item" href="{{ route('dd.antiBeggars.discharge.create') }}" style="color: black">Discharge Form</a></li>
        --}}
    </ul>
</div>
    <a class="active text-font-size p-2 d-flex text-justify" href="{{ route('dd.HCstats') }}" target="_blank">
        HC Stats
    </a>
    <a class="active text-font-size p-2 d-flex text-justify" href="{{ route('dddashboardStats') }}">View PWD's
        Statistics</a>

    <a class="active text-font-size p-2 d-flex text-justify" href="/GetDpmisSOP">DPMIS SOP's</a>

    <div class="mydropdown-submenu">
        <button class="btn btn-default dropdown-toggle" type="button" data-toggle="mydropdown-submenu">PWD`s Module
            <span class="right-caret"></span></button>
        <ul class="mydropdown-menu dropdown-menu animate slideIn ml-6">
            <li><a tabindex="-1" href="{{ route('PWDSTAT.show', @auth::user()->district) }}">View PWD`s Stats</a></li>
            <li class="mydropdown-submenu">
                <a class="test" tabindex="-1" href="#">Assessment Reports &raquo;<span class="caret"></span></a>
                <ul class="mydropdown-menu dropdown-menu animate slideIn ml-6">
                    <li style="background-color: #f0eeee;"><a tabindex="-1"
                            href="{{ route('assessmentreport.ddstatindex') }}">View&nbsp;Assessment Reports</a>
                        <hr>
                    </li>
                    <li style="background-color: #f0eeee;"><a tabindex="-1"
                            href="{{ route('assessmentreport.msobackstatindex') }}">Resolved Cases</a>
                        <hr>
                    </li>
                </ul>
            </li>
            <li><a tabindex="-1" href="{{ route('medicalreport.mbindex') }}">View Medical Reports</a></li>
            <li><a tabindex="-1" href="{{ route('assessmentreport.ddcertiindex') }}">View Certificates</a></li>
            <li><a tabindex="-1" href="{{ route('dd.pwdsWithoutPMTScore') }}">PWD`s Without PMT</a></li>
            <li><a tabindex="-1" href="{{ route('tabcertificate') }}">Certificate Registered</a></li>
            <li><a tabindex="-1" href="{{ route('director.assessmentreport.notdisabledindex') }}">Not-Disabled PWD`s</a>
            </li>
            <li><a tabindex="-1" href="{{ route('dd.idlepwdlist') }}">Idle/InActive PWD`s</a></li>
            <li class="mydropdown-submenu">
                <a class="test" tabindex="-1" href="#">PWDs Tracking &raquo;<span class="caret"></span></a>
                <ul class="mydropdown-menu dropdown-menu animate slideIn ml-6">
                    <li><a tabindex="-1">
                            <form action="/statuspwd" method="get">
                                @csrf
                                <input class="submit_on_enter" type="text" name="q"
                                    placeholder="Enter CNIC/PCRDP Number" style="border: none;">
                            </form>
                        </a></li>
                </ul>
            </li>
        </ul>
    </div>

    <div class="dropdown dropright">
        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
            data-toggle="dropdown" aria-expanded="false">DAB Dashboard</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li><a style="cursor: default;" href="{{ route('director.dabsdashboard') }}">Data after Completion
                    ({{ $user_district_name }})</a></li>
            <li><a style="cursor: default;" href="{{ route('we') }}">Data In-Process ({{ $user_district_name }})</a>
            </li>
        </ul>
    </div>

    <div class="dropdown dropright">
        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
            data-toggle="dropdown" aria-expanded="false">OLD Data</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li><a class="p-2 dropdown-item" href="{{ route('tdata') }}" style="color: black;">Tehsil's Old Data</a>
            </li>
            <li><a class="p-2 dropdown-item" href="#" style="color: black; cursor: not-allowed;">Missing DC</a>
            </li>
            <li><a class="p-2 dropdown-item" href="/dd/missingdata" style="color: black">Live Missing Data</a></li>
            <li><a class="p-2 dropdown-item" href="{{ route('ddold') }}" style="color: black">OLD Data</a></li>
            <li><a class="p-2 dropdown-item" href="{{ route('ddoldl') }}" style="color: black">Live OLD Data</a></li>
        </ul>
    </div>

    @auth
        <?php
        $ta = DB::Table('mboards')
            ->where('bdistrict_id', auth()->user()->district)
            ->where('name', 'like', 'T%')
            ->get();
        $i = 0;
        ?>

        <?php
        $tab = DB::Table('mboards')
            ->where('bdistrict_id', auth()->user()->district)
            ->where('name', 'like', 'T%')
            ->get();
        $ii = 0;
        ?>
    @endauth

    <div class="mydropdown-submenu">
        <button class="btn btn-default dropdown-toggle" type="button" data-toggle="mydropdown-submenu">TAB
            <span class="caret"></span></button>
        <ul class="mydropdown-menu dropdown-menu animate slideIn ml-6">
            @while ($i < count($ta))
                <li><a tabindex="-1"
                        href="{{ route('assessmentreport.tabcertiindex', $ta[$i]->id) }}">{{ $ta[$i]->name }}</a></li>
                <?php $i++; ?>
            @endwhile
            <li class="mydropdown-submenu">
                <a class="test" tabindex="-1" href="#">TAB Certificate Verify&raquo;<span
                        class="caret"></span></a>
                <ul class="mydropdown-menu dropdown-menu animate slideIn ml-6">
                    @while ($ii < count($tab))
                        <li><a tabindex="-1" href="{{ route('tabcerti', $tab[$ii]->id) }}">{{ $tab[$ii]->name }}</a>
                        </li>
                        <?php $ii++; ?>
                    @endwhile
                </ul>
            </li>
        </ul>
    </div>

    {{-- Edit Basic Info PWDs --}}
    <a class="active text-font-size p-2 d-flex text-justify" href="/editBasicInfo">Edit Basic Info PWDs</a>
    <a class="active text-font-size p-2 d-flex text-justify" href="/PwdsHimmatCardStatus">PWD's Himmat Card Status</a>

    <a class="active text-font-size p-2 d-flex text-justify" href="{{ route('addBoardType') }}">Add Board Types</a>

    <div class="dropdown dropright">
        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
            data-toggle="dropdown" aria-expanded="false">Re-Assessment</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li><a class="p-2 dropdown-item" href="{{ route('ddindex') }}" style="color: black">Request For
                    Re-Assement</a></li>
            <li><a class="p-2 dropdown-item" href="{{ route('assessreport.ddstatincopy') }}" style="color: black">Verify
                    Re-Assessment report</a></li>
            <li><a class="p-2 dropdown-item" href="/director/reassessment" style="color: black">Reassessment Cases</a>
            </li>
        </ul>
    </div>

    <div class="dropdown dropright">
        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
            data-toggle="dropdown" aria-expanded="false">Update Requests</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li><a class="p-2 dropdown-item" href="{{ route('appovedRequests') }}" style="color: black">Approved
                    Requests</a></li>
            <li><a class="p-2 dropdown-item" href="{{ route('basicChanges') }}" style="color: black">Pending
                    Requests</a></li>
            <li><a class="p-2 dropdown-item" href="/director/updatedInfoPwd" style="color: black">Update-Info&nbsp;PWDs
                    Cases</a></li>
        </ul>
    </div>
    <div class="dropdown dropright">
        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
            data-toggle="dropdown" aria-expanded="false">Fit to Work</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li><a class="p-2 dropdown-item" href="/unresolved-fit-to-work" style="color: black"
                    title = "You are not authorized to view this">Unresolved Cases</a></li>
            <li><a class="p-2 dropdown-item" href="/resolved-fit-to-work" style="color: black"
                    title = "You are not authorized to view this">Resolved Cases</a></li>
        </ul>
    </div>
               {{-- Public Department Enrollment Form --}}
    <div class="dropdown dropright">
            <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
                data-toggle="dropdown" aria-expanded="false">Private Department Enrollment Form</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li>
                <a class="p-2 dropdown-item" 
                 href="{{ route('DD.enrollment.form') }}" 
                 target="_blank" 
                    style="color: black">
                    Enrollment Form
                </a>
            </li>
            <li>
                <a class="p-2 dropdown-item" 
                 href="{{ route('DD.establishments.index') }}" 
                 target="_blank" 
                 style="color: black">
                    Update/Edit Form
                </a>
            </li>
        </ul>
    </div>
    <div class="dropdown dropright">
        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
            data-toggle="dropdown" aria-expanded="false">MPRs</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li><a class="p-2 dropdown-item" href="{{ route('monthlyform.create') }}" style="color: black">Monthly
                    Report Form</a></li>
            <li><a class="p-2 dropdown-item" href="\allreportsearch" style="color: black">View Reports</a></li>
            <li><a class="p-2 dropdown-item" href="/dcrcreports" style="color: black">DCRCs Reports</a></li>
            <li><a class="p-2 dropdown-item" href="/dmcreports" style="color: black">DMCs Reports</a></li>
            <li><a class="p-2 dropdown-item" href="/dfcreports" style="color: black">DFC Reports</a></li>
        </ul>
    </div>

    <div class="dropdown dropright">
        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
            data-toggle="dropdown" aria-expanded="false">Stakeholder's Dashboard</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li><a class="p-2 dropdown-item" href="{{ route('assessmentreport.dpcrdpdistrict') }}"
                    style="color: black">Doctor</a></li>
            <li><a class="p-2 dropdown-item" href="/labour" style="color: black">Labor</a></li>
            <li><a class="p-2 dropdown-item" href="/Tevta" style="color: black">TEVTA</a></li>
            <li><a class="p-2 dropdown-item" href="/director/directordistrict" style="color: black">PAC</a></li>
            {{-- <li><a class="p-2 dropdown-item" href="{{route('naddra.getAge')}}" style="color: black">NADRA</a></li> --}}
        </ul>
    </div>

    <div class="dropdown dropright">
        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
            data-toggle="dropdown" aria-expanded="false">Recommendations</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li><a class="p-2 dropdown-item" href="#" style="color: #20c997; cursor: not-allowed;"
                    title="Coming Soon">Training</a></li>
            <li><a class="p-2 dropdown-item" href="#" style="color: #20c997; cursor: not-allowed;"
                    title="Coming Soon">Assistive Devices</a></li>
            <li><a class="p-2 dropdown-item" href="#" style="color: #20c997; cursor: not-allowed;"
                    title="Coming Soon">Jobs</a></li>
        </ul>
    </div>

    <div class="dropdown dropright">
        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
            data-toggle="dropdown" aria-expanded="false">DRTC Modules</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li><a class="p-2 dropdown-item" href="{{ route('ddswo') }}" style="color: black">DRTC Application</a></li>
            <li><a class="p-2 dropdown-item" href="{{ route('dd') }}" style="color: black">Verify Application</a></li>
            <li><a class="p-2 dropdown-item" href="{{ route('ddreport') }}" style="color: black">District DRTC
                    Report</a></li>
            <li>
                <a class="p-2 dropdown-item" href="{{ route('entityform') }}" style="color: black">Private Entity
                    Form</a>
            </li>
            <li>
                <a class="p-2 dropdown-item" href="{{ route('form.output') }}" style="color: black">PEF Funds Detail</a>
            </li>
            <li><a class="p-2 dropdown-item" href="{{ route('finalaccepted') }}" style="color: black">Accepted
                    Applicant</a></li>
            <li><a class="p-2 dropdown-item" href="{{ route('DrtcAccepted') }}" style="color: black">Attach Scan Copy
                    of<br>Cheque</a></li>
            <li><a class="p-2 dropdown-item" href="{{ route('DrtcRejected') }}" style="color: black">Rejected
                    Applicant</a></li>
            <li>
                <a class="p-2 dropdown-item" href="/fundutilization" style="color: black">Profit Funds</a>
            </li>
            <li>
                <a class="p-2 dropdown-item" href="fundutililist" style="color: black">Profit Funds List</a>
            </li>
        </ul>
    </div>

    @if ($errors->any())
        <h4>{{ $errors->first() }}</h4>
    @endif

    <div class="dropdown dropright">
        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
            data-toggle="dropdown" aria-expanded="false">Bait-Ul-Maal</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li><a class="p-2 dropdown-item" href="/ddbmdashboard" style="color: black">BM Dashboard</a></li>
            <li><a class="p-2 dropdown-item" href="/financialinput" style="color: black">Financial Input</a></li>
            <li><a class="p-2 dropdown-item" href="/financialview" style="color: black">Financial View</a></li>
            <li><a class="p-2 dropdown-item" href="/fundreappropriation" style="color: black">Fund Re-Appropriation</a>
            </li>
            <li><a class="p-2 dropdown-item" href="/reappropriationlist" style="color: black">Re-Appropriation List</a>
            </li>
            <li><a class="p-2 dropdown-item" href="/bmcomplaint" style="color: black">BM Complaints List</a></li>
            <li><a class="p-2 dropdown-item" href="/monthlyreport" style="color: black">Monthly Report</a></li>
            <li><a class="p-2 dropdown-item" href="/mkbapplications" style="color: black">MKB Applications</a></li>



        </ul>


    </div>

    <div class="dropdown dropright">
        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
            data-toggle="dropdown" aria-expanded="false">Himmat Card</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li><a class="p-2 dropdown-item" href="/DD/himmatcard-stats" style="color: black">Eligible Users Stats</a>
            </li>
            <li><a class="p-2 dropdown-item" href="/DD/assign-verifiers" style="color: black">Assign Verifiers</a></li>
            <li><a class="p-2 dropdown-item" href="/DD/reassign-verifiers" style="color: black">Re-assign Verifiers</a>
            </li>
            <li><a class="p-2 dropdown-item" href="/DD/verifier-stats/{{ auth()->user()->district }}"
                    style="color: black">Verified Applications</a></li>
            <li><a class="p-2 dropdown-item" href="/DD/assistive-devices" style="color: black">Assistive Device Stats</a>
            </li>
            <li><a class="p-2 dropdown-item" href="/DD/verified-pwds" style="color: black">DD's Verified</a></li>
            <li><a class="p-2 dropdown-item" href="/DD/himmatcard-missing-data" style="color: black">Missing Data</a>
            </li>
            <li><a class="p-2 dropdown-item" href="/DD/himmatcard-dummy-phoneno" style="color: black">Dummy Phoneno</a>
            </li>
            <li><a class="p-2 dropdown-item" href="/himmatcard/distributedcards" style="color: black">Top-up</a></li>
        </ul>
    </div>

    <div class="dropdown dropright">
        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
            data-toggle="dropdown" aria-expanded="false">PWD Complaints</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li><a class="p-2 dropdown-item" href="/dd/dd-complain" style="color: black">Complaints</a></li>
            <li><a class="p-2 dropdown-item" href="/dd/dd-complain-stats" style="color: black">Complaint Stats</a></li>
        </ul>
    </div>

    <a class="active text-font-size p-2 d-flex text-justify" href="/cmp">Punjab Dhee Rani Programme</a>



    <!-- user tracking bm -->
    <br>
    <div class="row ml-2" style="">
        <form id="msform" action="/trackinguser" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="text" name="cnic" placeholder="CNIC BM Tracking" id="cnic" required
                style="width:150px;">
            <button type="submit">Track</button>
        </form>
    </div>
    <div class="row">
        <div class="col-md-1"></div>
        @if (session('trackinginfo'))
            <div class="" style="color:white;font-size:15px;">
                {{ session('trackinginfo') }}
            </div>
        @endif
    </div>
    <!-- user tracking bm end -->

    {{-- <a class="active text-font-size p-2 d-flex text-justify hover-black" title="Coming Soon">TABs</a> --}}
    {{-- <a class="active text-font-size p-2 d-flex text-justify " target="blank" href="/verification">Verification</a> --}}
    {{-- <a class="active text-font-size p-2 d-flex text-justify "  target="blank" href="/pwdAbsentCases">Absent Cases</a>  --}}
@else
    <?php
    $user_district = auth()->user()->district;
    $user_district_name = DB::select('Select name from bdistricts where id = ' . $user_district . '');
    $user_district_name = $user_district_name[0]->name;
    ?>
    <a class="active text-font-size p-2 d-flex text-justify" href=""
        title = "You are not authorized to view this">DPMIS SOP's</a>

    <div class="mydropdown-submenu">
        <button class="btn btn-default dropdown-toggle" type="button" data-toggle="mydropdown-submenu">PWD Module
            <span class="caret"></span></button>
        <ul class="mydropdown-menu dropdown-menu">
            <li><a tabindex="-1" href="" title ="You are not authorized to view this">View PWD Stats</a></li>
            <li><a tabindex="-1" href="" title ="You are not authorized to view this">View&nbsp;Assessment
                    Reports</a></li>
            <li><a tabindex="-1" href="" title ="You are not authorized to view this">View Medical Reports</a>
            </li>
            <li><a tabindex="-1" href="" title ="You are not authorized to view this">View Certificates</a></li>
            <li><a tabindex="-1" href="" title ="You are not authorized to view this">Certificate Registered</a>
            </li>
            <li><a tabindex="-1" href="" title ="You are not authorized to view this">Not-Disabled PWDs</a></li>
            <li class="mydropdown-submenu">
                <a class="test" tabindex="-1" href="#">PWDs Tracking &raquo;<span class="caret"></span></a>
                <ul class="mydropdown-menu dropdown-menu">
                    <li><a tabindex="-1">
                            <form action="" method="get">
                                @csrf
                                <input class="submit_on_enter" type="text" name="q"
                                    placeholder="Enter CNIC/PCRDP Number" style="border: none;">
                            </form>
                        </a></li>
                </ul>
            </li>
        </ul>
    </div>

    <div class="dropdown dropright">
        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
            data-toggle="dropdown" aria-expanded="false">DAB Dashboard</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li><a style="cursor: default;" href="" title ="You are not authorized to view this">Data after
                    Completion ({{ $user_district_name }})</a></li>
            <li><a style="cursor: default;" href="" title ="You are not authorized to view this">Data In-Process
                    ({{ $user_district_name }})</a></li>
        </ul>
    </div>

    <div class="dropdown dropright">
        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
            data-toggle="dropdown" aria-expanded="false">OLD Data</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li><a class="p-2 dropdown-item" href="" style="color: black;"
                    title="You are not authorized to view this">Tehsil's Old Data</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black; cursor: not-allowed;"
                    title="You are not authorized to view this">Missing DC</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title="You are not authorized to view this">Live Missing Data</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title="You are not authorized to view this">OLD Data</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title="You are not authorized to view this">Live OLD Data</a></li>
        </ul>
    </div>

    @auth
        <?php
        $ta = DB::Table('mboards')
            ->where('bdistrict_id', auth()->user()->district)
            ->where('name', 'like', 'T%')
            ->get();
        $i = 0;
        ?>

        <?php
        $tab = DB::Table('mboards')
            ->where('bdistrict_id', auth()->user()->district)
            ->where('name', 'like', 'T%')
            ->get();
        $ii = 0;
        ?>
    @endauth

    <div class="mydropdown-submenu">
        <button class="btn btn-default dropdown-toggle" type="button" data-toggle="mydropdown-submenu">TAB
            <span class="caret"></span></button>
        <ul class="mydropdown-menu dropdown-menu">
            @while ($i < count($ta))
                <li><a tabindex="-1" href="">{{ $ta[$i]->name }}</a></li>
                <?php $i++; ?>
            @endwhile
            <li class="mydropdown-submenu">
                <a class="test" tabindex="-1" href="#">TAB Certificate Verify&raquo;<span
                        class="caret"></span></a>
                <ul class="mydropdown-menu dropdown-menu">
                    @while ($ii < count($tab))
                        <li><a tabindex="-1" href="">{{ $tab[$ii]->name }}</a></li>
                        <?php $ii++; ?>
                    @endwhile
                </ul>
            </li>
        </ul>
    </div>

    <a class="active text-font-size p-2 d-flex text-justify" href="{{ route('addBoardType') }}}">Add Board Types</a>

    <div class="dropdown dropright">
        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
            data-toggle="dropdown" aria-expanded="false">Re-Assessment</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title ="You are not authorised to view this">Request For Re-Assement</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title ="You are not authorised to view this">Verify Re-Assessment<br>report</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title ="You are not authorised to view this">Reassessment Cases</a></li>
        </ul>
    </div>

    <div class="dropdown dropright">
        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
            data-toggle="dropdown" aria-expanded="false">Update Requests</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title = "You are not authorized to view this">Approved Requests</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title = "You are not authorized to view this">Pending Requests</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title = "You are not authorized to view this">Update-Info&nbsp;PWDs Cases</a></li>
        </ul>
    </div>

    <div class="dropdown dropright">
        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
            data-toggle="dropdown" aria-expanded="false">Fit to Work</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li><a class="p-2 dropdown-item" href="/unresolved-fit-to-work" style="color: black"
                    title = "You are not authorized to view this">Unresolved Cases</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title = "You are not authorized to view this">Resolved Cases</a></li>
        </ul>
    </div>

    <div class="dropdown dropright">
        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
            data-toggle="dropdown" aria-expanded="false">MPRs</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title = "You are not authorized to view this">Monthly Report Form</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title = "You are not authorized to view this">View Reports</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title = "You are not authorized to view this">DCRCs Reports</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title = "You are not authorized to view this">DMCs Reports</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title = "You are not authorized to view this">DFC Reports</a></li>
        </ul>
    </div>

    <div class="dropdown dropright">
        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
            data-toggle="dropdown" aria-expanded="false">Stakeholder's Dashboard</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title ="You are not authorized to view this">Doctor</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title ="You are not authorized to view this">Labor</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title ="You are not authorized to view this">TEVTA</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title ="You are not authorized to view this">PAC</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title ="You are not authorized to view this">NADRA</a></li>
        </ul>
    </div>

    <div class="dropdown dropright">
        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
            data-toggle="dropdown" aria-expanded="false">Recommendations</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li><a class="p-2 dropdown-item" href="#" style="color: #20c997; cursor: not-allowed;"
                    title="You are not authorized to view this">Training</a></li>
            <li><a class="p-2 dropdown-item" href="#" style="color: #20c997; cursor: not-allowed;"
                    title="You are not authorized to view this">Assistive Devices</a></li>
            <li><a class="p-2 dropdown-item" href="#" style="color: #20c997; cursor: not-allowed;"
                    title="You are not authorized to view this">Jobs</a></li>
        </ul>
    </div>

    <div class="dropdown dropright">
        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
            data-toggle="dropdown" aria-expanded="false">DRTC Modules</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title = "You are not authorized to view this">DRTC Application</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title = "You are not authorized to view this">Verify Application</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title = "You are not authorized to view this">District DRTC Report</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title = "You are not authorized to view this">Accepted Applicant</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title = "You are not authorized to view this">Attach Scan Copy of Cheque</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title = "You are not authorized to view this">Rejected Applicant</a></li>
        </ul>
    </div>

    @if ($errors->any())
        <h4>{{ $errors->first() }}</h4>
    @endif

    <a class="active text-font-size p-2 d-flex text-justify" href=""
        title = "You are not athorized to view this">Bait-Ul-Maal</a>


    {{-- <a class="active text-font-size p-2 d-flex text-justify hover-black" title="You are not authorized to view this">TABs</a> --}}
    {{-- <a class="active text-font-size p-2 d-flex text-justify " target="blank" href=""  title = "You are not authorized to view this">Verification</a> --}}
    {{-- <a class="active text-font-size p-2 d-flex text-justify "  target="blank" href="" title = "You are not authorized to view this">Absent Cases</a>  --}}
    @endif
@else
    <?php
    $user_district = auth()->user()->district;
    $user_district_name = DB::select('Select name from bdistricts where id = ' . $user_district . '');
    $user_district_name = $user_district_name[0]->name;
    ?>
    <a class="active text-font-size p-2 d-flex text-justify" href=""
        title = "You are not authorized to view this">DPMIS SOP's</a>

    <div class="mydropdown-submenu">
        <button class="btn btn-default dropdown-toggle" type="button" data-toggle="mydropdown-submenu">PWD Module
            <span class="caret"></span></button>
        <ul class="mydropdown-menu dropdown-menu">
            <li><a tabindex="-1" href="" title ="You are not authorized to view this">View PWD Stats</a></li>
            <li><a tabindex="-1" href="" title ="You are not authorized to view this">View&nbsp;Assessment
                    Reports</a></li>
            <li><a tabindex="-1" href="" title ="You are not authorized to view this">View Medical Reports</a>
            </li>
            <li><a tabindex="-1" href="" title ="You are not authorized to view this">View Certificates</a></li>
            <li><a tabindex="-1" href="" title ="You are not authorized to view this">Certificate Registered</a>
            </li>
            <li><a tabindex="-1" href="" title ="You are not authorized to view this">Not-Disabled PWDs</a></li>
            <li class="mydropdown-submenu">
                <a class="test" tabindex="-1" href="#">PWDs Tracking &raquo;<span class="caret"></span></a>
                <ul class="mydropdown-menu dropdown-menu">
                    <li><a tabindex="-1">
                            <form action="" method="get">
                                @csrf
                                <input class="submit_on_enter" type="text" name="q"
                                    placeholder="Enter CNIC/PCRDP Number" style="border: none;">
                            </form>
                        </a></li>
                </ul>
            </li>
        </ul>
    </div>

    <div class="dropdown dropright">
        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
            data-toggle="dropdown" aria-expanded="false">DAB Dashboard</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li><a style="cursor: default;" href="" title ="You are not authorized to view this">Data after
                    Completion ({{ $user_district_name }})</a></li>
            <li><a style="cursor: default;" href="" title ="You are not authorized to view this">Data In-Process
                    ({{ $user_district_name }})</a></li>
        </ul>
    </div>

    <div class="dropdown dropright">
        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
            data-toggle="dropdown" aria-expanded="false">OLD Data</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li><a class="p-2 dropdown-item" href="" style="color: black;"
                    title="You are not authorized to view this">Tehsil's Old Data</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black; cursor: not-allowed;"
                    title="You are not authorized to view this">Missing DC</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title="You are not authorized to view this">Live Missing Data</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title="You are not authorized to view this">OLD Data</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title="You are not authorized to view this">Live OLD Data</a></li>
        </ul>
    </div>

    @auth
        <?php
        $ta = DB::Table('mboards')
            ->where('bdistrict_id', auth()->user()->district)
            ->where('name', 'like', 'T%')
            ->get();
        $i = 0;
        ?>

        <?php
        $tab = DB::Table('mboards')
            ->where('bdistrict_id', auth()->user()->district)
            ->where('name', 'like', 'T%')
            ->get();
        $ii = 0;
        ?>
    @endauth

    <div class="mydropdown-submenu">
        <button class="btn btn-default dropdown-toggle" type="button" data-toggle="mydropdown-submenu">TAB
            <span class="caret"></span></button>
        <ul class="mydropdown-menu dropdown-menu">
            @while ($i < count($ta))
                <li><a tabindex="-1" href="">{{ $ta[$i]->name }}</a></li>
                <?php $i++; ?>
            @endwhile
            <li class="mydropdown-submenu">
                <a class="test" tabindex="-1" href="#">TAB Certificate Verify &raquo;<span
                        class="caret"></span></a>
                <ul class="mydropdown-menu dropdown-menu">
                    @while ($ii < count($tab))
                        <li><a tabindex="-1" href="">{{ $tab[$ii]->name }}</a></li>
                        <?php $ii++; ?>
                    @endwhile
                </ul>
            </li>
        </ul>
    </div>

    <a class="active text-font-size p-2 d-flex text-justify" href="{{ route('addBoardType') }}}">Add Board Types</a>

    <div class="dropdown dropright">
        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
            data-toggle="dropdown" aria-expanded="false">Re-Assessment</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title ="You are not authorised to view this">Request For Re-Assement</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title ="You are not authorised to view this">Verify Re-Assessment report</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title ="You are not authorised to view this">Reassessment Cases</a></li>
        </ul>
    </div>

    <div class="dropdown dropright">
        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
            data-toggle="dropdown" aria-expanded="false">Update Requests</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title = "You are not authorized to view this">Approved Requests</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title = "You are not authorized to view this">Pending Requests</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title = "You are not authorized to view this">Update-Info&nbsp;PWDs Cases</a></li>
        </ul>
    </div>

    <div class="dropdown dropright">
        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
            data-toggle="dropdown" aria-expanded="false">MPRs</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title = "You are not authorized to view this">Monthly Report Form</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title = "You are not authorized to view this">View Reports</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title = "You are not authorized to view this">DCRCs Reports</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title = "You are not authorized to view this">DMCs Reports</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title = "You are not authorized to view this">DFC Reports</a></li>
        </ul>
    </div>

    <div class="dropdown dropright">
        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
            data-toggle="dropdown" aria-expanded="false">Stakeholder's Dashboard</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title ="You are not authorized to view this">Doctor</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title ="You are not authorized to view this">Labor</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title ="You are not authorized to view this">TEVTA</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title ="You are not authorized to view this">PAC</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title ="You are not authorized to view this">NADRA</a></li>
        </ul>
    </div>

    <div class="dropdown dropright">
        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
            data-toggle="dropdown" aria-expanded="false">Recommendations</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li><a class="p-2 dropdown-item" href="#" style="color: #20c997; cursor: not-allowed;"
                    title="You are not authorized to view this">Training</a></li>
            <li><a class="p-2 dropdown-item" href="#" style="color: #20c997; cursor: not-allowed;"
                    title="You are not authorized to view this">Assistive Devices</a></li>
            <li><a class="p-2 dropdown-item" href="#" style="color: #20c997; cursor: not-allowed;"
                    title="You are not authorized to view this">Jobs</a></li>
        </ul>
    </div>

    <div class="dropdown dropright">
        <a class="active text-font-size p-2 d-flex text-justify dropdown-toggle" href="#" role="button"
            data-toggle="dropdown" aria-expanded="false">DRTC Modules</a>
        <ul class="dropdown-menu animate slideIn ml-6">
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title = "You are not authorized to view this">DRTC Application</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title = "You are not authorized to view this">Verify Application</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title = "You are not authorized to view this">District DRTC Report</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title = "You are not authorized to view this">Accepted Applicant</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title = "You are not authorized to view this">Attach Scan Copy of Cheque</a></li>
            <li><a class="p-2 dropdown-item" href="" style="color: black"
                    title = "You are not authorized to view this">Rejected Applicant</a></li>
        </ul>
    </div>

    @if ($errors->any())
        <h4>{{ $errors->first() }}</h4>
    @endif

    <a class="active text-font-size p-2 d-flex text-justify" href=""
        title = "You are not athorized to view this">Bait-Ul-Maal</a>

    {{-- <a class="active text-font-size p-2 d-flex text-justify hover-black" title="You are not authorized to view this">TABs</a> --}}
    {{-- <a class="active text-font-size p-2 d-flex text-justify " target="blank" href=""  title = "You are not authorized to view this">Verification</a> --}}
    {{-- <a class="active text-font-size p-2 d-flex text-justify "  target="blank" href="" title = "You are not authorized to view this">Absent Cases</a>  --}}
@endauth
@endif
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
{{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
<script>
    $(document).ready(function() {
        // Submit form on pressing Enter in input fields with class 'submit_on_enter'
        $('.submit_on_enter').keydown(function(event) {
            if (event.keyCode == 13) {
                this.form.submit();
                return false;
            }
        });

        // Close mydropdown-menu when clicking outside
        $(document).on("click", function(e) {
    var target = $(e.target);
    if (
        !target.is('.mydropdown-submenu > button.dropdown-toggle') &&
        !target.closest('.mydropdown-menu').length &&
        !target.closest('.dropdown.dropright').length
    ) {
        $('.mydropdown-menu').hide();
    }
});

        // Toggle submenu items
        $('.mydropdown-submenu a.test').on("click", function(e) {
            $(this).next('ul').toggle();
            e.stopPropagation();
            e.preventDefault();
        });

        // Close mydropdown-menu when clicking outside
        $(document).on("click", function(e) {
    var target = $(e.target);
    if (
        !target.is('.mydropdown-submenu > button.dropdown-toggle') &&
        !target.closest('.mydropdown-menu').length &&
        !target.closest('.dropdown.dropright').length
    ) {
        $('.mydropdown-menu').hide();
        $('.mydropdown-submenu').removeClass('show');
        $('.dropdown.dropright .dropdown-menu.animate.slideIn.ml-6').hide();
        $('.dropdown.dropright').removeClass('show');
    }
});

        // Toggle submenu items and parent dropdowns
        $('.mydropdown-submenu > button.dropdown-toggle, .dropdown.dropright > .dropdown-toggle').on("click",
            function(e) {
                var dropdownMenu = $(this).next('.mydropdown-menu, .dropdown-menu.animate.slideIn.ml-6');
                var parentMenu = $(this).parent('.mydropdown-submenu, .dropdown.dropright');

                if (dropdownMenu.is(":visible")) {
                    dropdownMenu.hide();
                    parentMenu.removeClass('show');
                } else {
                    $('.mydropdown-menu, .dropdown-menu.animate.slideIn.ml-6').hide();
                    $('.mydropdown-submenu, .dropdown.dropright').removeClass('show');
                    dropdownMenu.show();
                    parentMenu.addClass('show');
                }
                e.stopPropagation();
       e.preventDefault(); 
            });

        // Close open "mydropdown" when other dropdown is shown
        $(".dropdown, .dropdown1").on('show.bs.dropdown', function() {
            console.log("tell me why");
            $('.mydropdown-menu').hide();
            $('.mydropdown-submenu').removeClass('show');
            $(this).find('.fa-chevron-right').removeClass('fa-chevron-right').addClass(
                'fa-chevron-down');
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
