@extends('frontside.layouts.app')
@section('style')
    <style>
    </style>
     <style>
        @media only screen and (max-width : 700px) {
            .top {

                margin-top: 20% !important;
            }

            .margin-left {
                margin-left: 0% !important
            }

            .px-4 {

                padding-right: 0 !important;

            }

            .grid {
                display: grid !important;
                grid-template-columns: 1fr 1fr !important;
                grid-auto-rows: minmax(50px, auto);

                align-items: center;
            }


        }

        .col-md-3 {
            padding-left: 0px !important;
        }

        .margin-left {
            margin-left: 17.8%;
        }

        .margin-left-bottom {
            margin-left: 18.8%;
        }

        .top {
            margin-top: 2%;
        }

        .circle {
            width: 100%;
            height: 200px;
            border-radius: 50%;
            background: blue;
        }

        #container {
            width: 100%;
            height: 50%;
        }

        .card-img-top {
            width: 100%;
            height: 15vw;
            object-fit: cover;
        }

        .custom-card {

            width: 70%;
            height: 40%;
            border-radius: 10%;
            background-color: #fff;
        }

        .rounded {
            border-radius: 1.25rem !important;
        }

        .px-4 {
            padding-right: 5.5rem !important;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr 1fr;
            grid-auto-rows: minmax(100px, auto);
            grid-gap: 10px;
        }

        .w-75 {
            width: 90% !important;
        }

        .card-image-top {
            display: flex;
            justify-content: center;
        }

        .fontsize {
            font-size: 12px !important;
        }

        #logo {
            display: none !important;
        }

        .margin-left-badge {
            margin-left: 3.5rem !important;

        }


        .intellect .tooltiptext {
            visibility: hidden;
            width: 180px;
            background-color: black;
            color: #fff;
            text-align: center;
            border-radius: 6px;
            padding: 5px 0;

            /* Position the tooltip */
            position: absolute;
            z-index: 1;
        }

        .intellect:hover .tooltiptext {
            visibility: visible;
        }

        #Pieusers {
            width: 100%;
            height: 50%;
        }

        .info-box {
            height: 100px
        }

        .info-box-text {
            font: 12px;
            margin-bottom: 0;
            /* Remove space between lines */
        }

        .info-box {
            box-shadow: 0 0 1px rgba(0, 0, 0, 0.125), 0 1px 3px rgba(0, 0, 0, 0.2);
            border-radius: 0.25rem;
            background-color: #fff;
            display: -ms-flexbox;
            display: flex;
            margin-bottom: 1rem;
            min-height: 80px;
            padding: .5rem;
            position: relative;
            width: 100%;
        }

        .info-box .progress {
            background-color: rgba(0, 0, 0, 0.125);
            height: 2px;
            margin: 5px 0;
        }

        .info-box .progress .progress-bar {
            background-color: #fff;
        }

        .info-box .info-box-icon {
            border-radius: 0.25rem;
            -ms-flex-align: center;
            align-items: center;
            display: -ms-flexbox;
            display: flex;
            font-size: 1.875rem;
            -ms-flex-pack: center;
            justify-content: center;
            text-align: center;
            width: 80px;
        }

        .info-box .info-box-icon>img {
            max-width: 100%;
        }

        .info-box .info-box-content {
            display: -ms-flexbox;
            display: flex;
            -ms-flex-direction: column;
            flex-direction: column;
            -ms-flex-pack: center;
            justify-content: center;
            line-height: 1.8;
            -ms-flex: 1;
            flex: 1;
            padding: 0 10px;
            overflow: hidden;
        }

        .info-box .info-box-number {
            display: block;
            margin-top: .25rem;
            font-weight: 700;
        }

        .info-box .progress-description,
        .info-box .info-box-text {
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .info-box .info-box .bg-primary,
        .info-box .info-box .bg-gradient-primary {
            color: #fff;
        }

        .info-box .info-box .bg-primary .progress-bar,
        .info-box .info-box .bg-gradient-primary .progress-bar {
            background-color: #fff;
        }

        .info-box .info-box .bg-secondary,
        .info-box .info-box .bg-gradient-secondary {
            color: #fff;
        }

        .info-box .info-box .bg-secondary .progress-bar,
        .info-box .info-box .bg-gradient-secondary .progress-bar {
            background-color: #fff;
        }

        .info-box .info-box .bg-success,
        .info-box .info-box .bg-gradient-success {
            color: #fff;
        }

        .info-box .info-box .bg-success .progress-bar,
        .info-box .info-box .bg-gradient-success .progress-bar {
            background-color: #fff;
        }

        .info-box .info-box .bg-info,
        .info-box .info-box .bg-gradient-info {
            color: #fff;
        }

        .info-box .info-box .bg-info .progress-bar,
        .info-box .info-box .bg-gradient-info .progress-bar {
            background-color: #fff;
        }

        .info-box .info-box .bg-warning,
        .info-box .info-box .bg-gradient-warning {
            color: #1f2d3d;
        }

        .info-box .info-box .bg-warning .progress-bar,
        .info-box .info-box .bg-gradient-warning .progress-bar {
            background-color: #1f2d3d;
        }

        .info-box .info-box .bg-danger,
        .info-box .info-box .bg-gradient-danger {
            color: #fff;
        }

        .info-box .info-box .bg-danger .progress-bar,
        .info-box .info-box .bg-gradient-danger .progress-bar {
            background-color: #fff;
        }

        .info-box .info-box .bg-light,
        .info-box .info-box .bg-gradient-light {
            color: #1f2d3d;
        }

        .info-box .info-box .bg-light .progress-bar,
        .info-box .info-box .bg-gradient-light .progress-bar {
            background-color: #1f2d3d;
        }

        .info-box .info-box .bg-dark,
        .info-box .info-box .bg-gradient-dark {
            color: #fff;
        }

        .info-box .info-box .bg-dark .progress-bar,
        .info-box .info-box .bg-gradient-dark .progress-bar {
            background-color: #fff;
        }

        .info-box .info-box-more {
            display: block;
        }

        .info-box .progress-description {
            margin: 0;
        }
    </style>
@endsection
@section('content')
    <div class="container">
        @if (auth()->user()->hasRole('DD'))
        <style>
:root {
	--hue: 223;
	--bg: hsl(var(--hue),10%,90%);
	--fg: hsl(var(--hue),10%,10%);
	--trans-dur: 0.3s;
	font-size: calc(16px + (24 - 16) * (100vw - 320px) / (2560 - 320));
}
body,
button {
	color: var(--fg);
	font: 1em/1.5 Nunito, sans-serif;
}
.icon-btns {
	display: grid;
	grid-gap: 3em;
	grid-template-columns: repeat(2,1fr);
	margin: auto;
	padding: 3em 0;
}
.icon-btn {
	background-color: transparent;
	outline: transparent;
	position: relative;
	width: 5.5em;
	height: 5.5em;
	perspective: 24em;
	transform-style: preserve-3d;
	-webkit-tap-highlight-color: transparent;
}
.icon-btn__back,
.icon-btn__front,
.icon-btn__label {
	transition:
		opacity var(--trans-dur) cubic-bezier(0.83,0,0.17,1),
		transform var(--trans-dur) cubic-bezier(0.83,0,0.17,1);
}
.icon-btn__back,
.icon-btn__front {
	border-radius: 1.25em;
	position: absolute;
	top: 0;
	left: 0;
	width: 100%;
	height: 100%;
}
.icon-btn__back {
	background: linear-gradient(hsl(var(--hue),10%,50%),hsl(208,10%,50%));
	box-shadow: 0.5em -0.5em 0.75em hsla(var(--hue),10%,10%,0.15);
	display: block;
	transform: rotate(15deg);
	transform-origin: 100% 100%;
}
.icon-btn__front {
	background-color: hsla(0,0%,100%,0.3);
	box-shadow: 0 0 0 0.125em hsla(0,0%,100%,0.3) inset;
	backdrop-filter: blur(0.75em);
	-webkit-backdrop-filter: blur(0.75em);
	display: flex;
	transform-origin: 80% 50%;
}
.icon-btn--blue .icon-btn__back {
	background: linear-gradient(hsl(var(--hue),90%,50%),hsl(208,90%,50%));
}
.icon-btn--green .icon-btn__back {
	background: linear-gradient(hsl(123,90%,40%),hsl(108,90%,40%));
}
.icon-btn--indigo .icon-btn__back {
	background: linear-gradient(hsl(253,90%,50%),hsl(238,90%,50%));
}
.icon-btn--purple .icon-btn__back {
	background: linear-gradient(hsl(283,90%,50%),hsl(268,90%,50%));
}
.icon-btn--red .icon-btn__back {
	background: linear-gradient(hsl(3,90%,50%),hsl(348,90%,50%));
}
.icon-btn--orange .icon-btn__back {
	background: linear-gradient(hsl(43,90%,50%),hsl(28,90%,50%));
}
.icon-btn__icon {
	margin: auto;
}
.icon-btn__label {
	font-size: 0.75em;
	line-height: 2;
	opacity: 0;
	position: absolute;
	top: 100%;
	right: 0;
	left: 0;
	transform: translateY(0);
}
.icon-btn:focus-visible .icon-btn__back,
.icon-btn:hover .icon-btn__back {
	transform: rotate(22.5deg);
}
.icon-btn:focus-visible .icon-btn__front,
.icon-btn:hover .icon-btn__front {
	transform: translateZ(3em) rotateX(20deg) rotateY(20deg);
}
.icon-btn:focus-visible .icon-btn__label,
.icon-btn:hover .icon-btn__label {
	opacity: 1;
	transform: translateY(20%);
}
.sprites {
	display: block;
	position: fixed;
	transform: translateY(-100%);
}

/* Dark theme */
@media (prefers-color-scheme: dark) {
	:root {
		--bg: hsl(var(--hue),10%,30%);
		--fg: hsl(var(--hue),10%,90%);
	}
}

/* Beyond mobile */
@media (min-width: 768px) {
	.icon-btns {
		grid-template-columns: repeat(3,1fr);
	}
}
        </style>
        <div class="card rounded-0 top mt-5"
        style="margin-right:-150px; margin-bottom:20px; border:1px solid black; box-shadow: 0px 0px 8px 0px rgba(0, 0, 0, 0.5); border-radius:10px; background: #ffffff9f;">
        <div class="card-body">
            <svg class="sprites" display="none">
                <defs>
                    <linearGradient id="icon-grad" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0%" stop-color="#fff" />
                        <stop offset="100%" stop-color="#222" />
                    </linearGradient>
                    <mask id="icon-mask">
                        <rect x="0" y="0" width="24" height="24" fill="url(#icon-grad)" />
                    </mask>
                  
                </defs>
            </svg>
            <div class="icon-btns" style="display: flex; justify-content: space-around; align-items: center; gap: 30px; margin-top: 20px;">
                <!-- Button 1 -->
                <a href="/DD/himmatcard-stats">
                    <div style="text-align: center;">
                        <button class="icon-btn icon-btn--green" type="button" style="border: none;">
                            <span class="icon-btn__back"></span>
                            <span class="icon-btn__front">
                                <img class="icon-btn__icon" width="100px" height="54px" src="{{ asset('assets/hc/icon/card.jpg') }}" alt="Icon">
                            </span>
                        </button>
                        <span class="icon-btn__title card p-2" style="display: block; font-size: 18px; font-weight: 900; border-radius:10px; margin-top: 10px; border:1px solid #1f2d3d;">HimmatCard</span>
                    </div>
                </a>
            
                <!-- Button 2 -->
                <a href="/cmp">
                    <div style="text-align: center;">
                        <button class="icon-btn icon-btn--red" type="button" style="border: none;">
                            <span class="icon-btn__back"></span>
                            <span class="icon-btn__front">
                                <img class="icon-btn__icon" width="100px" height="auto" src="{{ asset('assets/dheerani/lo.png') }}" alt="Icon">
                            </span>
                        </button>
                        <span class="icon-btn__title card p-2" style="display: block; font-size: 18px; font-weight: 900; border-radius:10px; margin-top: 10px; border:1px solid #1f2d3d;">Dhee Rani Programme</span>
                    </div>
                </a>
            </div>
                   
        </div>
        </div>


                <div class="card rounded-0 top mt-5"
                    style="margin-right:-150px; margin-bottom:20px; border:1px solid black; box-shadow: 0px 0px 8px 0px rgba(0, 0, 0, 0.5); border-radius:10px; background: #ffffff9f;">
                    <div class="card-body">
                        <div class="row no-gutters mx-0">
                            <div class="col-md-2 col-lg-2 col-sm-2">
                            </div>
                            <div class="col-md-8 col-lg-8 col-sm-8">
                                <div class="">
                                    <div class="card"
                                        style="border: 2px solid black; background-color: #f0f0f0; padding: 20px; border-radius: 10px; 
                              box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);">
                                        <h4 class="text-center"
                                            style="color: #333; font-family: Arial, sans-serif; text-transform: uppercase;">
                                            <b> PWD's REGISTRATION / DATA UPDATION DRIVE </b>
                                        </h4>
                                    </div>

                                    <h5 class="text-center mt-5 mb-5 text-uppercase">
                                        Inauguration by Honorable <b>Minister Sohail Shaukat Butt</b>
                                        <br>
                                        (02-05-24)
                                    </h5>
                                </div>
                            </div>
                            <div class="col-md-2 col-lg-2 col-sm-2">
                                <a href="/director/disteh/processreport" style= "margin-left:70px; margin-top:125px;"
                                    class="btn btn-primary">DAB/TAB Stats</a>
                            </div>
                            <div class="col-md-3 col-sm-6 col-lg-3 p-2">
                                <!-- Card 5 -->
                                <div class="info-box">
                                    <span class="info-box-icon bg-success"><i class="fas fa-user"
                                            style="color: white;"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text"><strong>PWD`s Registration</strong></span>
                                        <div style="font-size: 16px; margin-top: -5px;">
                                            <strong>
                                                <a style="#">
                                                    {{ number_format($pwdsignin[0]->signup_pwd) }}
                                                </a>
                                            </strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 col-lg-3 p-2">
                                <div class="info-box">
                                    <span class="info-box-icon bg-warning"><i class="fas fa-edit"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text"><strong>Update Request</strong></span>
                                        <div style="font-size: 16px; margin-top: -5px;">
                                            <strong>
                                                @php
                                                    $upbasic = $pwd[0]->update_pwd1;
                                                    $updd = $pwd[0]->update_pwd2;
                                                    $updatereq = $upbasic + $updd;
                                                @endphp
                                                <a style="#">
                                                    {{ number_format($updatereq) }}
                                                </a>
                                            </strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 col-lg-3 p-2">
                                <div class="info-box" style="position:relative;">
                                    <span class="info-box-icon bg-primary"><i class="fas fa-solid fa-square-check"
                                            style="color: white;"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">
                                            <strong>
                                                DD
                                                (Update Request)
                                            </strong>
                                        </span>
                                        <div style="font-size: 16px; margin-top: -5px;">
                                            <div class="row ml-1">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                                    T :
                                                    <strong>
                                                        <a style="#">
                                                            {{ number_format($pwd[0]->ddtotal_pwd) }}
                                                        </a>
                                                    </strong>
                                                </div>
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                                    A :
                                                    <strong>
                                                        <a style="#">
                                                            {{ number_format($pwd[0]->ddapproved_pwd) }}
                                                        </a>
                                                    </strong>
                                                </div>
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                                    R :
                                                    <strong>
                                                        <a style="#">
                                                            {{ number_format($pwd[0]->ddrejected_pwd) }}
                                                        </a>
                                                    </strong>
                                                </div>
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                                    P :
                                                    <strong>
                                                        <a style="#">
                                                            {{ number_format($pwd[0]->ddpending_pwd) }}
                                                        </a>
                                                    </strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div style="position:absolute; top:110px; left:0px;">
                                    <span style="font-size:13px;">T:Total, A:Accepted, R:Rejected, P:Pending</span>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 col-lg-3 p-2">
                                <!-- Card 5 -->
                                <div class="info-box">
                                    <span class="info-box-icon bg-danger"><i class="fas fa-solid fa-certificate"
                                            style="color: white;"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text"><strong>Certified PWD`s<strong></span>
                                        <div style="font-size: 16px; margin-top: -5px;">
                                            <strong>
                                                <a style="#">
                                                    {{ number_format($pwdcertified[0]->certified_pwd) }}
                                                </a>
                                            </strong>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            @endif
        
    </div>
@endsection
@section('script')
    <script type="text/javascript" src="https://code.jquery.com/jquery-1.8.2.js"></script>

     <!-- Google tag (gtag.js) -->
     <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
     <script>
       window.dataLayer = window.dataLayer || [];
       function gtag(){dataLayer.push(arguments);}
       gtag('js', new Date());
       gtag('config', 'G-MEJMNHHFKH');
     </script>
@endsection
