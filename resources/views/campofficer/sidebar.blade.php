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
            width: 17%;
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

        a.p-2.dropdown-item {
            color: #ffffff;
            /* Default text color */
            background-color: transparent;
            /* Default background */
            text-decoration: none;
        }

        a.p-2.dropdown-item:hover {
            background-color: #fff;
            /* Background color on hover */
            color: #0e3e66;
            /* Text color on hover */
        }
    </style>
@endif
<div id="sidebar" class="sidbarContainer m-0 p-0 position-absolute">
    @if (Route::has('login'))
        @auth
            @if (auth()->user()->hasRole('campofficer'))
                <?php
                $user_district = auth()->user()->district;
                $user_district_name = DB::select('Select name from bdistricts where id = ' . $user_district . '');
                $user_district_name = $user_district_name[0]->name;
                ?>

                {{-- <div class="dropdown">
                    <a class="dropdown-toggle active text-font-size p-2 d-flex text-justify" href="#" role="button"
                        data-toggle="dropdown" aria-expanded="false">
                        ADWC
                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="p-2 dropdown-item" href="{{ route('nac.referedTherapy') }}"
                                target="_blank" style="cursor: default; color:#202930">
                               Refered for <br> Therapy
                            </a>


                        </div>
                </div> --}}

                </a>
                <a class="p-2 dropdown-item" href="/campofficer/himmatcard/bvs/hc_accounts_submitted">
                    PWD's Life status
                    <br>
                    Verification
                </a>
                <a class="p-2 dropdown-item" href="/campofficer/himmatcard/bvs/hc_accounts">
                    PWD's Biometric
                    <br>
                    Verification
                    <a class="p-2 dropdown-item" href="/campofficer/himmatcard/bvs/hc_accounts_submitted">
                        PWD's Successful
                        <br>
                        Biometric
                    </a>
                    <a class="p-2 dropdown-item" href="/campofficer/himmatcard/bvs/hc_accounts_issues">
                        PWD's Biometric
                        <br>
                        Issues
                    </a>
                    <a class="p-2 dropdown-item" href="/campofficer/himmatcard-transaction/blocked_pwds">
                        Blocked
                        <br>
                        PWDs
                    </a>

                    <div class="dropdown">
                        <a class="dropdown-toggle active text-font-size p-2 d-flex text-justify" href="#"
                            role="button" data-toggle="dropdown" aria-expanded="false">
                            PWDs Submitted <br>Issues Applications
                        </a>

                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="p-2 dropdown-item" href="/campofficer/himmatcard/bvs/hc_accounts_issues_submitted"
                                target="_blank" style="cursor: default; color:#202930">
                                Submitted <br>Issues Applications
                            </a>

                            <a class="p-2 dropdown-item"
                                href="/campofficer/himmatcard/bvs/hc_accounts_beneficiary_issues_submitted" target="_blank"
                                style="cursor: default; color:#202930">
                                Submitted <br>Beneficiary Issues<br> Applications
                            </a>
                        </div>
                    </div>


                    <a class="p-2 dropdown-item" href="/campofficer/himmatcard/bvs/pwds_outside_campofficer">
                        PWD Transactions <br>Without Cards
                    </a>

                    <a class="p-2 dropdown-item" href="/campofficer/himmatcard/bvs/pwds_complaints">
                        PWD's Complaints
                    </a>


                    <div class="dropdown">
                        <a class="dropdown-toggle active text-font-size p-2 d-flex text-justify" href="#"
                            role="button" data-toggle="dropdown" aria-expanded="false">
                            Punjab Dhee Rani<br>
                            Program
                        </a>

                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="p-2 dropdown-item" href="/campofficer/cmp/tvc" style="cursor: default; color:#202930">
                                Tehsil Verification <br>Committee
                            </a>

                            <a class="p-2 dropdown-item" href="/campofficer/cmp/tvc/viewappli"
                                style="cursor: default; color:#202930">
                                View Applicants
                            </a>

                            <a class="p-2 dropdown-item" href="/campofficer/cmp/tvc/verifiedappli"
                                style="cursor: default; color:#202930">
                                Verified Applicants
                            </a>

                            <a class="p-2 dropdown-item" href="/campofficer/cmp/tvc/notinterested"
                                style="cursor: default; color:#202930">
                                Not Interested <br>Applicants
                            </a>

                            <a class="p-2 dropdown-item" href="/campofficer/cmp/tvc/alreadynikkahappli"
                                style="cursor: default; color:#202930">
                                Already Nikkah <br>Applicants
                            </a>
                        </div>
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

    function gtag() {
        dataLayer.push(arguments);
    }
    gtag('js', new Date());
    gtag('config', 'G-MEJMNHHFKH');
</script>
