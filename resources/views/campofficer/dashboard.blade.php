@extends('frontside.layouts.app')
@section('style')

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

.icon-btn__title{
	color: black;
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
@endsection
@section('content')
    <div class="container">

        <div class="card rounded-0 top mt-5"
        style="    margin-left:165px; margin-bottom:20px; border:1px solid black; box-shadow: 0px 0px 8px 0px rgba(0, 0, 0, 0.5); border-radius:10px; background: #ffffff9f;">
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
                    <div style="text-align: center;">
                        <button class="icon-btn icon-btn--green" type="button" style="border: none;">
                            <span class="icon-btn__back"></span>
                            <span class="icon-btn__front">
                                <img class="icon-btn__icon" width="100px" height="54px" src="{{ asset('assets/hc/icon/card.jpg') }}" alt="Icon">
                            </span>
                        </button>
                        <span class="icon-btn__title card p-2" style="display: block; font-size: 18px; font-weight: 900; border-radius:10px; margin-top: 10px; border:1px solid #1f2d3d;">HimmatCard</span>
                    </div>
					{{-- <div style="text-align: center;">
						<a href="{{ route('SPED.campofficer') }}" target="_blank" 
						style="text-decoration: none; display: inline-block; border: none;">
						
							<span class="icon-btn icon-btn--green" style="border: none; display: inline-block;">
								<span class="icon-btn__back"></span>
								<span class="icon-btn__front">
									<img class="icon-btn__icon" width="100px" height="54px" src="{{ asset('assets/hc/icon/card.jpg') }}" alt="Icon">
								</span>
							</span>

							<span class="icon-btn__title card p-2" 
								style="display: block; font-size: 18px; font-weight: 900; border-radius:10px; margin-top: 10px; border:1px solid #1f2d3d;">
								SPED HimmatCard
							</span>
						</a> --}}
					{{-- </div> --}}

                <!-- Button 2 -->
                <a href="/campofficer/cmpdash">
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
				<!-- Button 3 -->
				<a href="/campofficer/adwcdash">
					<div style="text-align: center;">
						<button class="icon-btn icon-btn--blue" type="button" style="border: none;">
							<span class="icon-btn__back"></span>
							<span class="icon-btn__front">
								<img class="icon-btn__icon" width="100px" height="auto" src="{{ asset('images/wheelchair.png') }}" alt="ADWC Icon">
							</span>
						</button>
						<span class="icon-btn__title card p-2" style="display: block; font-size: 18px; font-weight: 900; border-radius:10px; margin-top: 10px; border:1px solid #1f2d3d;">ADWC Programme</span>
					</div>
				</a>

            </div>

        </div>
        </div>


        <div class="" style="margin-left:15%;">
            <img class="card-image-top" width="100%" height="auto;" src="{{asset('frontside/app_advertisement.jpg')}}" alt="">
        </div>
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

