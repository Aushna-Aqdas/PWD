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
            @if (auth()->user()->hasRole('serviceprovider'))
                <div class="dropdown">
                    <a class=" dropdown-toggle active text-font-size  p-2 d-flex align-items-center" href="#" role="button"
                        data-toggle="dropdown" aria-expanded="false">
                        Bait-ul-Maal
                    </a>
                    <div class="dropdown-menu">
                        <a class=" text-font-size p-2 dropdown-item d-flex text-dark"
                            href="/serviceprovider/baitulmaalfiller">Bait-ul-Maal</a>
                        <a class=" text-font-size p-2 dropdown-item d-flex  text-dark"
                            href="/serviceprovider/baitulmaalotplist">Bait-ul-Maal OTP</a>
                    </div>
                </div>
                <div class="dropdown">
                    <a class=" dropdown-toggle active text-font-size  p-2 d-flex align-items-center" href="#"
                        role="button" data-toggle="dropdown" aria-expanded="false">
                        DPMIS
                    </a>
                    <div class="dropdown-menu">
                        <a class=" text-font-size p-2 dropdown-item d-flex text-dark text-justify"
                            href="/serviceprovider/pwdfiller">Registration</a>
                        <a class=" text-font-size p-2 dropdown-item d-flex text-dark text-justify"
                            href="/serviceprovider/pwdpinfoslist">Do Appointment</a>
                        <a class=" text-font-size p-2 dropdown-item d-flex text-dark text-justify"
                            href="/serviceprovider/idlepwdlist">Idle PWD`s</a>
                        <a class=" text-font-size p-2 dropdown-item d-flex text-dark text-justify"
                            href="/serviceprovider/otp-list-by-district/getOTPofPWDs">OTP of PWD`s</a>
                        {{-- <a class=" text-font-size p-2 dropdown-item d-flex text-dark text-justify" href="/serviceprovider/appoitmentslist">Pwd`s In-process</a> --}}
                    </div>
                </div>
                <div class="dropdown">
                    <a class=" dropdown-toggle active text-font-size  p-2 d-flex align-items-center" href="#"
                        role="button" data-toggle="dropdown" aria-expanded="false">
                        DRTC
                    </a>
                    <div class="dropdown-menu">
                        <a class=" text-font-size p-2 dropdown-item d-flex text-dark align-items-center"
                            href="/serviceprovider/drtcrequestfiller">DRTC Request</a>
                    </div>
                </div>
                <div class="dropdown">
                    <a class=" dropdown-toggle active text-font-size  p-2 d-flex align-items-center" href="#"
                        role="button" data-toggle="dropdown" aria-expanded="false">
                        #Enabled
                    </a>
                    <div class="dropdown-menu">
                        <a class=" text-font-size p-2 dropdown-item d-flex text-dark"
                            href="/serviceprovider/enabledrequestfiller">#Enabled Request</a>
                        <a class=" text-font-size p-2 dropdown-item d-flex  text-dark"
                            href="/serviceprovider/enabledrequestsubmitted">#Enabled Submitted List</a>
                    </div>
                </div>
                <div class="dropdown">
                    <a class=" dropdown-toggle active text-font-size  p-2 d-flex align-items-center" href="#"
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
                <a class="active text-font-size p-2 d-flex text-justify" href="/verification">Verification</a>
                <a class="active text-font-size p-2 d-flex text-justify" href="/serviceprovider/updateRequest">Update
                    Request</a>

                {{-- <a class="active text-font-size p-2 d-flex text-justify" href="#" onclick="comingsoon()">DRTC</a> --}}
                {{-- <a class="active text-font-size p-2 d-flex text-justify"  >#Enabled</a> --}}

                <script>
                    function comingsoon() {
                        alert("COMING SOON...!");
                    }
                </script>
            @endif
        @endauth
        {{-- <a class="active text-font-size p-2 d-flex text-justify" href="/serviceprovider/oldCertificateLive">Old Certificate Live</a> --}}
        <div class="dropdown">
            <a class=" dropdown-toggle active text-font-size  p-2 d-flex align-items-center" href="#" role="button"
                data-toggle="dropdown" aria-expanded="false">
                Old Certificate
            </a>
            <div class="dropdown-menu">
                <a class=" text-font-size p-2 dropdown-item d-flex text-dark text-justify"
                    href="/serviceprovider/oldCertificateLive">Old Certificate Live</a>
                <a class=" text-font-size p-2 dropdown-item d-flex text-dark text-justify"
                    href="/serviceprovider/livedCertificates">Lived</a>
            </div>
        </div>

        <div class="dropdown">
            <a class=" dropdown-toggle active text-font-size  p-2 d-flex align-items-center" href="#" role="button"
                data-toggle="dropdown" aria-expanded="false">
                Punjab Dhee Rani Programme
            </a>
            <div class="dropdown-menu">
                <a class=" text-font-size p-2 dropdown-item d-flex text-dark"
                    href="/serviceprovider/dheerani">Dhee Rani Form</a>

                <a class=" text-font-size p-2 dropdown-item d-flex text-dark"
                    href="/serviceprovider/viewapplilist">View Applications</a>
            </div>
        </div>

        <a class="active text-font-size p-2 d-flex text-justify" href="/serviceprovider/duplicateCertificatePwds">Duplicate PCRDP</a>

        {{-- submit person --}}
        <style>
            .form-popup-bg {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                display: flex;
                flex-direction: column;
                align-content: center;
                justify-content: center;
            }

            .form-popup-bg {
                position: fixed;
                left: 0;
                top: 0;
                height: 100%;
                width: 100%;
                background-color: rgba(73, 102, 159, 0.9);
                opacity: 0;
                visibility: hidden;
                -webkit-transition: opacity 0.3s 0s, visibility 0s 0.3s;
                -moz-transition: opacity 0.3s 0s, visibility 0s 0.3s;
                transition: opacity 0.3s 0s, visibility 0s 0.3s;
                overflow-y: auto;
                z-index: 10000;
            }

            .form-popup-bg.is-visible {
                opacity: 1;
                visibility: visible;
                -webkit-transition: opacity 0.3s 0s, visibility 0s 0s;
                -moz-transition: opacity 0.3s 0s, visibility 0s 0s;
                transition: opacity 0.3s 0s, visibility 0s 0s;
            }

            .form-container {
                background-color: #425b61;
                border-radius: 10px;
                box-shadow: 0 10px 20px rgba(101, 99, 99, 0.19), 0 6px 6px rgba(0, 0, 0, 0.23);
                display: flex;
                flex-direction: column;
                width: 100%;
                max-width: 700px;
                margin-left: auto;
                margin-right: auto;
                position: relative;
                padding: 40px;
                color: #fff;
            }

            .close-button {
                background: none;
                color: #fff;
                width: 40px;
                height: 40px;
                position: absolute;
                top: 0;
                right: 0;
                border: solid 1px #fff;
            }

            .form-popup-bg:before {
                content: '';
                background-color: #fff;
                opacity: .25;
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
            }
        </style>
        <div class="form-popup-bg">
            <div class="form-container">
                <button id="btnCloseForm" class="close-button">X</button>
                <h1>Current Service Provider</h1>
                <p>Kindly fill this Form before going to submit any PWD`s Bait-ul-Maal Form.</p>
                <form method="GET" action="/serviceprovider/whofiller">
                    @csrf
                    <div class="form-group">
                        <label for="">Name</label>
                        <input type="text" class="form-control" name="name" />
                    </div>
                    <div class="form-group">
                        <label for="">CNIC</label>
                        <input class="form-control" type="text" name="cnic" />
                    </div>
                    <div class="form-group">
                        <label for="">Phone No#</label>
                        <input class="form-control" type="text" name="phone" />
                    </div>
                    <div class="form-group">
                        <label for="">District</label>
                        <select class="form-control" id="province" name="district">
                            <option value="">Select District</option>
                            @foreach (App\Models\Bdistrict::all() as $key => $value)
                                <option value="{{ $value->id }}">{{ $value->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn-success">Submit</button>
                </form>
            </div>
        </div>
        <script>
            function closeForm() {
                $('.form-popup-bg').removeClass('is-visible');
            }

            $(document).ready(function($) {

                /* Contact Form Interactions */
                $('#btnOpenForm').on('click', function(event) {
                    event.preventDefault();

                    $('.form-popup-bg').addClass('is-visible');
                });

                //close popup when clicking x or off popup
                $('.form-popup-bg').on('click', function(event) {
                    if ($(event.target).is('.form-popup-bg') || $(event.target).is('#btnCloseForm')) {
                        event.preventDefault();
                        $(this).removeClass('is-visible');
                    }
                });



            });
        </script>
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
