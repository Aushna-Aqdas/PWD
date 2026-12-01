@php
    $last_segment = 'http://127.0.0.1:8000/calendar';
    //dd($last_segment);
@endphp

@if ($last_segment)
    <style>
        .sidbarContainer {

            width: 13%;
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

    <!--   <span class="navbar-brand d-flex" href="{{ url('/') }}" id="logo">
        <img class="rounded float-left mx-auto" height="20" src="{{ asset('frontside/dist/img/LOGO.png') }}" id="navbar-logo">
    </span> -->
    @if (Route::has('login'))

        @auth


            @if (auth()->user()->hasrole('Directorpcrdp'))

                    <a href="{{ route('cnicdashboard') }}" class="btn btn-primary btn-sm">
                            HC SPECIAL CASES
                  </a>
<a href="{{ route('Director.editcredentials') }}" class="">
    Edit Credentials
</a>
                <a class="active text-font-size text-uppercase p-2 d-flex text-justify  dropdown dropright" href="#"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">ADWC </a>
                <ul class="dropdown-menu animate slideIn ml-6">
                    <li><a style="cursor: default;" href="{{ route('adwc.dashboard.director') }}" target="_blank">
                            ADWC Dashboard</a></li>
                    <li><a style="cursor: default;" href="{{ route('director.stats.dashboard') }}" target="_blank">
                            ADWC Stats</a></li>
                </ul>
                <div class="dropdown">
                    <a class="active text-font-size text-uppercase p-2 d-flex text-justify  dropdown dropright"
                        href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Dab
                        <i class="fa fa-chevron-down custom-font-size mt-1 p-1"></i>
                    </a>
                    <ul class="dropdown-menu animate slideIn ml-6">
                        {{-- <li><a class="p-2" href="{{route('district.board.details')}}">
        District</a></li> --}}
                        <li><a style="cursor: default;" href="{{ route('director.board.calendar') }}"
                                target="_blank">Individual
                                DAB</a></li>
                        <li><a style="cursor: default;" href="{{ route('director.dabsdashboard') }}" target="_blank">Data
                                after Completion (Punjab)</a></li>
                        <li><a style="cursor: default;" href="{{ route('we') }}" target="_blank">Data In-Process (Punjab)
                            </a></li>
                    </ul>
                </div>
                <div class="dropdown">
                    <a class=" dropdown-toggle active text-font-size  p-2 d-flex text-justify " href="#"
                        role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        TABs
                    </a>

                    <div class="dropdown-menu">
                        <a class="p-2 dropdown-item" href="/thqshow" target="_blank" style="color: black;">
                            THQ Data In-Process</a>
                    </div>
                </div>


                {{-- <a class="active text-font-size text-uppercase p-2 d-flex text-justify  dropdown dropright" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">TABs
                    <i class="fa fa-chevron-down custom-font-size mt-1 p-1"></i>
                </a>
                <ul class="dropdown-menu animate slideIn ml-6">
                    <li><a style="cursor: default;" href="/thqshow">THQ Data In-Process (Punjab) </a></li>
                </ul> --}}
                {{-- <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997"  title="Coming Soon">TABs</a> --}}
                <a style="cursor: default;" target="_blank" class="active text-font-size p-2 d-flex text-justify "
                    href="{{ route('assessmentreport.dpcrdpdistrict') }}">Doctor</a>
                <a class="active text-font-size p-2 d-flex text-justify" target="_blank" href="/labour">Labor</a>
                <a class="active text-font-size p-2 d-flex text-justify " target="_blank" href="/Tevta">TEVTA</a>
                <a class="active text-font-size p-2 d-flex text-justify " target="_blank"
                    href="/director/directordistrict">PAC</a>

                <div class="dropdown">
                    <a class="active text-font-size text-uppercase p-2 d-flex text-justify  dropdown dropright"
                        href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">AMM
                        <i class="fa fa-chevron-down custom-font-size mt-1 p-1"></i>
                    </a>
                    <ul class="dropdown-menu animate slideIn ml-6">

                        <li><a href="{{ route('director.categories.index') }}" style="cursor: default;" href="#" target="_blank">Category</a></li>
                        <li><a href="{{ route('director.subcategories.index') }}" style="cursor: default;" href="#" target="_blank">Sub-Catergory</a></li>
                        <li><a href="{{ route('director.amm.dashboard') }}" style="cursor: default;" href="#" target="_blank">Dashboard</a></li>
                        <li>
                            <a href="{{ route('director.amm.pending-approvals') }}" style="cursor: default;" href="#" target="_blank">
                                Pending Approvals
                            </a>
                        </li>
                    </ul>
                </div>

                <a class="active text-font-size p-2 d-flex text-justify " target="_blank"
                    href="/director/reassessment">Reassessment Cases</a>
                <a class="active text-font-size p-2 d-flex text-justify " target="_blank"
                    href="/director/updatedInfoPwd">Update-Info PWDs Cases</a>
                <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                    href="{{ route('naddra.getAge1') }}">NADRA</a>

                {{-- Nasheman --}}
                <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                    href="{{ route('nasheman') }}">Skill Development Center For (PWD)</a>

                {{-- #Enabled --}}
                {{-- <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                    href='https://enabled.punjab.gov.pk/dgdash1'>#Enabled</a> --}}

                {{-- Himmat Card --}}
                @auth
                    @if (auth()->user()->hasRole('Directorpcrdp'))
                        <div class="dropdown">
                            <a class="dropdown-toggle active text-font-size p-2 d-flex text-justify" href="#"
                                role="button" data-toggle="dropdown" aria-expanded="false">
                                Himmat Card
                            </a>

                            <div class="dropdown-menu">
                            <a class="p-2 dropdown-item" href="{{ route('himmatcard.accountOpening') }}" style="color: #202930">
    Account Opening
</a>

<a class="p-2 dropdown-item" href="/director/himmatcard" style="color: #202930">
    Himmat Card Stats
</a>
                                <a class="p-2 dropdown-item" href="/director/himmatcard/pwdVerifiedByVerifier"
                                    style="color: #202930">
                                    Verified PWD's <br> by Verifier
                                </a>
                                <a class="p-2 dropdown-item" href="/director/himmatcard/BopPushedPwds"
                                    style="color: #202930">
                                    BOP PUSHED PWD's
                                </a>
                                <a class="p-2 dropdown-item" href="{{ route('feedback.stats') }}" style="color: #202930">
                                    Feedback Stats
                                </a>

                                {{-- @if (auth()->user()->email == 'mirfangondal@gmail.com') --}}
                                <a class="p-2 dropdown-item" href="/director/himmatcard/specialpwds" style="color: #202930">
                                    Special PWD`s List
                                </a>
                                <a class="p-2 dropdown-item" href="/director/himmatcard/fund" style="color: #202930">
                                    Upload HC Fund's
                                </a>
                                <a class="p-2 dropdown-item" href="/director/himmatcard/verifier-assigned"
                                    style="color: #202930">
                                    DD Verified PWD's
                                </a>
                                <a class="p-2 dropdown-item" href="/director/himmatcard/bvs/hc_accounts"
                                    style="color: #202930">
                                    BVS PWD's Verification
                                </a>
                                <a class="p-2 dropdown-item" href="/director/himmatcard/issuedpwdstats"
                                    style="color: #202930">
                                    Issued PWD's
                                </a>
                                {{-- <a href="p-2 dropdown-item" href="/director/himmatcard/transactionforbatch1"
                                    style="color: #202930">
                                    Transaction for Batch # 1
                                </a> --}}
                                {{-- <a href="p-2 dropdown-item" href="/director/himmatcard/transactionforbatch2"
                                    style="color: #202930">
                                    Transaction for Batch #2
                                </a> --}}
                                {{-- @endif --}}
                                <a class="p-2 dropdown-item" href="/director/himmatcard/bvs_check_list"
                                    style="color: #202930">
                                    BVS Checked PWD's
                                </a>
                                   <a class="p-2 dropdown-item" href="{{ route('director.himmatcard.expiry_dormancy') }}"
                                    style="color: #202930">
                                    Expiry / Dormancy
                                </a>
                                @if (auth()->user()->email == 'mirfangondal@gmail.com')
                                    <a class="p-2 dropdown-item" href="/director/himmatcard/top_up/hc_accounts"
                                        style="color: #202930">
                                        Top-up PWD's
                                    </a>
                                    <a class="p-2 dropdown-item" href="/director/himmatcard/block_update"
                                        style="color: #202930">
                                        Update & Block <br> PWD's at BOP
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                @endauth

                {{-- Concession --}}
                <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                    href="{{ route('concession') }}">Concession</a>

                {{-- 3% job qouta --}}
                 <div class="dropdown">
                    <a class="active text-font-size p-2 d-flex text-justify  dropdown dropright"
                        href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">3% Job Qouta
                        <i class="fa fa-chevron-down custom-font-size mt-1 p-1"></i>
                    </a>
                    <ul class="dropdown-menu animate slideIn ml-6">

                        <li><a href="{{ route('jobqouta.selection') }}" style="cursor: default;" href="#" target="_blank">Dashboard</a></li>
                    </ul>
                </div>
             
                {{-- Service Provider --}}
                <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                    href="{{ route('serviceprovider') }}">Service Provider</a>

                <!-- /nadra  -->
                <div class="dropdown">
                    <a class=" dropdown-toggle active text-font-size  p-2 d-flex text-justify " href="#"
                        role="button" data-toggle="dropdown" aria-expanded="false">
                        Recommendations
                    </a>

                    <div class="dropdown-menu">
                        <a class="p-2 dropdown-item" href="#" style="color: #20c997" title="Coming Soon">
                            Training</a>
                        <a class="p-2 dropdown-item" href="#" style="color: #20c997" title="Coming Soon">
                            Assistive Devices</a>
                        <a class="p-2 dropdown-item" href="#" style="color: #20c997" title="Coming Soon">
                            Jobs</a>
                    </div>
                </div>
                <a class="active text-font-size p-2 d-flex text-justify" target="_blank"
                    href="{{ route('updatedData', 0) }}">Updated PWD`s Data</a>




                <!-- <a class="active text-font-size text-uppercase p-2 d-flex text-justify justify-content-center dropdown1 dropright" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Recommendations
                                    <i class="fa fa-chevron-down custom-font-size mt-1 p-1"></i>
                                </a>
                                <ul class="dropdown-menu animate slideIn ml-6">
                                <li><a class="p-2" href="" style="color: #20c997"  title="Coming Soon">
                                    Training</a></li>
                                    <li><a style="
  cursor: default;"  href="" style="color: #20c997"  title="Coming Soon" >Assistive Devices</a></li>
                                    <li><a style="
  cursor: default;"  href="" style="color: #20c997"  title="Coming Soon">Jobs</a></li>

                                </ul> -->
                <!-- <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997"  title="Coming Soon">Referral Cases</a> -->
                <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                    href="/verification">Verification</a>
                <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                    href="/director/pwds-without-pmt">PWDs without PMT</a>
                <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                    href="/director/pwdsBvsStatus">Himmat Card Distribution</a>
                <div class="dropdown">

                    <a class=" dropdown-toggle active text-font-size  p-2 d-flex text-justify " href="#"
                        role="button" data-toggle="dropdown" aria-expanded="false">

                        Monthly Reports

                    </a>

                    <div class="dropdown-menu">

                        <a class="p-2 dropdown-item" href="/dcrcreports" target="_blank"
                            style=" cursor: default; color:#202930">

                            DCRCs Reports

                        </a>

                        <a class="p-2 dropdown-item" href="/dmcreports" target="_blank"
                            style=" cursor: default; color:#202930">

                            DMCs Reports

                        </a>

                        <a class="p-2 dropdown-item" href="/dfcreports" target="_blank"
                            style=" cursor: default; color:#202930">

                            DFC Reports

                        </a>

                        <a class="p-2 dropdown-item" href="/pwdreports" target="_blank"
                            style=" cursor: default; color:#202930">

                            PWD Reports

                        </a>

                    </div>

                </div>
                {{-- <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997"  title="Coming Soon">Missing Data</a> --}}
                <a class="active text-font-size p-2 d-flex text-justify " target="blank" href="/pwdAbsentCases">Absent
                    Cases</a>
                <a class="active text-font-size p-2 d-flex text-justify " target="_blank"
                    href="{{ route('director.assessmentreport.notdisabledindex') }}">Not-Disabled PWDs</a>
                @if ($errors->any())
                    <h4>{{ $errors->first() }}</h4>
                @endif
                <div class="dropdown">
                    <a class=" dropdown-toggle active text-font-size  p-2 d-flex text-justify " href="#"
                        role="button" data-toggle="dropdown" aria-expanded="false">
                        PWDs Tracking
                    </a>

                    <div class="dropdown-menu">
                        <a class="p-2 dropdown-item" target="_blank" href="" style="color: #20c997">
                            <form action="/statuspwd" method="get" target="_blank">
                                @csrf
                                <input class="submit_on_enter" type="text" name="q"
                                    placeholder="Enter CNIC/PCRDP Number">

                            </form>
                        </a>

                    </div>
                </div>
                <a class="active text-font-size p-2 d-flex" target="_blank" href="/director/districtwiseHcdataIssues">HC
                    Beneficiary Data Issues</a>
                <a class="active text-font-size p-2 d-flex" target="_blank" href="/director/hcDDNotApproved">HC DD Not
                    Approved</a>


                <div class="dropdown">

                    <a class=" dropdown-toggle active text-font-size  p-2 d-flex text-justify " href="#"
                        role="button" data-toggle="dropdown" aria-expanded="false">

                        DRTC Funds(PEF)

                    </a>

                    <div class="dropdown-menu">

                        <a class="p-2 dropdown-item" href="{{ route('form.poutput') }}" target="_blank"
                            style=" cursor: default; color:#202930">

                            Private Entity Form

                        </a>

                        <a class="p-2 dropdown-item" href="{{ route('form.coutput') }}" target="_blank"
                            style=" cursor: default; color:#202930">

                            PEF Funds Detail

                        </a>

                        <a class="p-2 dropdown-item" href="{{ route('form.direct') }}" target="_blank"
                            style=" cursor: default; color:#202930">

                            Direct_Deposit

                        </a>
                        <a class="p-2 dropdown-item" href="{{ route('form.directall') }}" target="_blank"
                            style=" cursor: default; color:#202930">

                            Direct_Deposit_List

                        </a>

                        <a class="p-2 dropdown-item" href="/fundallocation" target="_blank"
                            style=" cursor: default; color:#202930">

                            Funds Allocation

                        </a>

                        <a class="p-2 dropdown-item" href="/fundlist" target="_blank"
                            style=" cursor: default; color:#202930">

                            Funds Allocation List

                        </a>
                        <a class="p-2 dropdown-item" href="/Drtc.pcrdpreport" target="_blank"
                            style=" cursor: default; color:#202930">

                            DRTC Report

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
  cursor: default;" title="You are not authorised for this">Individual DAB</a></li>
                    <li><a style="
  cursor: default;" title="You are not authorised for this">Data after Completion
                            (Punjab)
                        </a></li>
                    <li><a style="
  cursor: default;" title="You are not authorised for this">Data In-Process (Punjab)
                        </a></li>
                </ul>
                <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997"
                    title="Coming Soon">TABs</a>
                <a style="
  cursor: default;" class="active text-font-size p-2 d-flex text-justify " href="#"
                    title="You are not authorised for this">Doctor</a>
                <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997"
                    title="You are not authorised for this">Labor</a>
                <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997"
                    title="You are not authorised for this">TEVTA</a>
                <a class="active text-font-size p-2 d-flex text-justify " href="">PAC</a>
                <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                    title="You are not authorised for this" href="#">NADRA</a>
                <!-- /nadra  -->
                <div class="dropdown">
                    <a class=" dropdown-toggle active text-font-size  p-2 d-flex text-justify "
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



                <!-- <a class="active text-font-size text-uppercase p-2 d-flex text-justify justify-content-center dropdown1 dropright" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Recommendations
                                    <i class="fa fa-chevron-down custom-font-size mt-1 p-1"></i>
                                </a>
                                <ul class="dropdown-menu animate slideIn ml-6">
                                <li><a class="p-2" href="" style="color: #20c997"  title="Coming Soon">
                                    Training</a></li>
                                    <li><a style="
  cursor: default;"  href="" style="color: #20c997"  title="Coming Soon" >Assistive Devices</a></li>
                                    <li><a style="
  cursor: default;"  href="" style="color: #20c997"  title="Coming Soon">Jobs</a></li>

                                </ul> -->
                <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997"
                    title="You are not authorised for this">Referral Cases</a>
                <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                    href="/verification">Verification</a>
                <a class="active text-font-size p-2 d-flex text-justify " target="_blank" href=""
                    title="You are not authorised for this">Monthly Reports</a>
                {{-- <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997"  title="You are not authorised for this">Missing Data</a> --}}
                <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                    title="You are not authorised for this" href="#">Absent Cases</a>
                <a class="active text-font-size p-2 d-flex text-justify " href=""
                    title="You are not authorised for this">Not-Disabled PWDs</a>
                <a class="active text-font-size p-2 d-flex text-justify " href="">PWDs Tracking</a>
            @endif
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
  cursor: default;" title="You are not authorised for this">Individual DAB</a></li>
                <li><a style="
  cursor: default;" title="You are not authorised for this">Data after Completion
                        (Punjab)</a></li>
                <li><a style="
  cursor: default;" title="You are not authorised for this">Data In-Process (Punjab) </a>
                </li>
            </ul>
            <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997" title="Coming Soon">TABs</a>
            <a style="
  cursor: default;" class="active text-font-size p-2 d-flex text-justify "
                title="You are not authorised for this" href="#">Doctor</a>
            <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997"
                title="You are not authorised for this">Labor</a>
            <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997"
                title="You are not authorised for this">TEVTA</a>
            <a class="active text-font-size p-2 d-flex text-justify " href="">PAC</a>
            <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                title="You are not authorised for this" href="#">NADRA</a>
            <!-- /nadra  -->
            <div class="dropdown">
                <a class=" dropdown-toggle active text-font-size  p-2 d-flex text-justify "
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



            <!-- <a class="active text-font-size text-uppercase p-2 d-flex text-justify justify-content-center dropdown1 dropright" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Recommendations
                                    <i class="fa fa-chevron-down custom-font-size mt-1 p-1"></i>
                                </a>
                                <ul class="dropdown-menu animate slideIn ml-6">
                                <li><a class="p-2" href="" style="color: #20c997"  title="Coming Soon">
                                    Training</a></li>
                                    <li><a style="
  cursor: default;"  href="" style="color: #20c997"  title="Coming Soon" >Assistive Devices</a></li>
                                    <li><a style="
  cursor: default;"  href="" style="color: #20c997"  title="Coming Soon">Jobs</a></li>

                                </ul> -->
            <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997"
                title="You are not authorised for this">Referral Cases</a>
            <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                href="/verification">Verification</a>
            <a class="active text-font-size p-2 d-flex text-justify " href=""
                title="You are not authorised for this">Monthly Reports</a>
            {{-- <a class="active text-font-size p-2 d-flex text-justify " style="color: #20c997"  title="You are not authorised for this">Missing Data</a> --}}
            <a class="active text-font-size p-2 d-flex text-justify " target="blank"
                title="You are not authorised for this" href="#">Absent Cases</a>
            <a class="active text-font-size p-2 d-flex text-justify " href=""
                title="You are not authorised for this">Not-Disabled PWDs</a>

            <a class="active text-font-size p-2 d-flex text-justify " href="">PWDs Tracking</a>
        @endif
    @else
        @if (auth()->user()->hasrole('HCBOP'))
            <div class="dropdown">
                <a class=" dropdown-toggle active text-font-size  p-2 d-flex text-justify " href="#" role="button"
                    data-toggle="dropdown" aria-expanded="false">
                    PWDs Tracking
                </a>

                <div class="dropdown-menu">
                    <a class="p-2 dropdown-item" target="_blank" href="" style="color: #20c997">
                        <form action="/statuspwd" method="get" target="_blank">
                            @csrf
                            <input class="submit_on_enter" type="text" name="q"
                                placeholder="Enter CNIC/PCRDP Number">

                        </form>
                    </a>
                    <<<<<<< Updated upstream <a class="p-2 dropdown-item"
                        href="/director/himmatcard/pwdVerifiedByVerifier" style="color: #202930">
                        Verified PWD's <br> by Verifier
                        </a>
                        <a class="p-2 dropdown-item" href="/director/himmatcard/BopPushedPwds" style="color: #202930">
                            BOP PUSHED PWD's
                        </a>
                        @if (auth()->user()->email == 'mirfangondal@gmail.com')
                            <a class="p-2 dropdown-item" href="/director/himmatcard/specialpwds" style="color: #202930">
                                Special PWD`s List
                            </a>
                            <a class="p-2 dropdown-item" href="/director/himmatcard/fund" style="color: #202930">
                                Upload HC Fund's
                            </a>
                            <a class="p-2 dropdown-item" href="/director/himmatcard/verifier-assigned"
                                style="color: #202930">
                                DD Verified PWD's
                            </a>
                            <a class="p-2 dropdown-item" href="/director/himmatcard/bvs/hc_accounts"
                                style="color: #202930">
                                BVS PWD's Verification
                            </a>
                            <a class="p-2 dropdown-item" href="/director/himmatcard/issuedpwdstats"
                                style="color: #202930">
                                Issued PWD's
                            </a>
                        @endif
                        <a class="p-2 dropdown-item" href="/director/himmatcard/bvs_check_list" style="color: #202930">
                            BVS Checked PWD's
                        </a>
                        @if (auth()->user()->email == 'mirfangondal@gmail.com')
                            <a class="p-2 dropdown-item" href="/director/himmatcard/top_up/hc_accounts"
                                style="color: #202930">
                                Top-up PWD's
                            </a>
                            <a class="p-2 dropdown-item" href="/director/himmatcard/block_update" style="color: #202930">
                                Update & Block <br> PWD's at BOP
                            </a>
                        @endif
                        <a class="p-2 dropdown-item" href="/director/himmatcard/data_issues" style="color: #202930">
                            Data Issues with HC
                        </a>
                        =======

                        >>>>>>> Stashed changes
                </div>
            </div>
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
