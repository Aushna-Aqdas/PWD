@extends('frontside.layouts.app')
@section('style')
    <style>
    </style>
@endsection
@section('content')
    {{-- Header --}}
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.3.1/css/all.min.css" rel="stylesheet">
    {{-- End Header --}}

    {{-- Style --}}
    <style>
        h2,
        h5,
        .h2,
        .h5 {
            font-family: inherit;
            font-weight: 600;
            line-height: 1.5;
            margin-bottom: .5rem;
            color: #32325d;
        }

        h5,
        .h5 {
            font-size: .8125rem;
        }

        @media (min-width: 992px) {

            .col-lg-6 {
                max-width: 50%;
                flex: 0 0 50%;
            }
        }

        @media (min-width: 1200px) {

            .col-xl-6 {
                max-width: 25%;
                flex: 0 0 25%;
            }

            .col-xl-6 {
                max-width: 50%;
                flex: 0 0 50%;
            }
        }


        .bg-danger {
            background-color: #f5365c !important;
        }



        @media (min-width: 1200px) {

            .justify-content-xl-between {
                justify-content: space-between !important;
            }
        }


        .pt-5 {
            padding-top: 3rem !important;
        }

        .pb-8 {
            padding-bottom: 8rem !important;
        }

        @media (min-width: 768px) {

            .pt-md-8 {
                padding-top: 8rem !important;
            }
        }

        @media (min-width: 1200px) {

            .mb-xl-0 {
                margin-bottom: 0 !important;
            }
        }




        .font-weight-bold {
            font-weight: 600 !important;
        }


        a.text-success:hover,
        a.text-success:focus {
            color: #24a46d !important;
        }

        .text-warning {
            color: #fb6340 !important;
        }

        a.text-warning:hover,
        a.text-warning:focus {
            color: #fa3a0e !important;
        }

        .text-danger {
            color: #f5365c !important;
        }

        a.text-danger:hover,
        a.text-danger:focus {
            color: #ec0c38 !important;
        }

        .text-white {
            color: #fff !important;
        }

        a.text-white:hover,
        a.text-white:focus {
            color: #e6e6e6 !important;
        }

        .text-muted {
            color: #8898aa !important;
        }

        @media print {

            *,
            *::before,
            *::after {
                box-shadow: none !important;
                text-shadow: none !important;
            }

            a:not(.btn) {
                text-decoration: underline;
            }

            p,
            h2 {
                orphans: 3;
                widows: 3;
            }

            h2 {
                page-break-after: avoid;
            }

            @ page {
                size: a3;
            }

            body {
                min-width: 992px !important;
            }
        }

        figcaption,
        main {
            display: block;
        }

        main {
            overflow: hidden;
        }

        .bg-yellow {
            background-color: #ffd600 !important;
        }






        .icon {
            width: 5rem;
            height: 5rem;
        }

        .icon i {
            font-size: 3.25rem;
        }

        .icon-shape {
            display: inline-flex;
            padding: 12px;
            text-align: center;
            border-radius: 50%;
            align-items: center;
            justify-content: center;
        }
        .container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
}

.card {
    border: 1px solid #ccc;
    border-radius: 5px;
    padding: 10px;
    height: 200px;
    margin: 10px;
    width: calc(20% - 20px); /* Adjust the width according to your preference */
    box-sizing: border-box;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
}

.card a img {
    /* max-width: 80px; */
    height: 80px;
    display: inline-block;
    justify-content: center;
    align-items: center;
    text-align: center;

}


.card a h4 {
    color: black;
    padding: 20px 0px 0px 0px;
    margin: 0;
    margin-top: auto; /* Align text to the bottom */
}

@media (max-width: 768px) {
    .card {
        width: calc(50% - 20px); /* Adjust the width for smaller screens */
    }
}

    </style>
    {{-- End Style --}}
    <div class="container mt-5">
        
        <div class="card">
            <a href="/pwddashboard1">
                <img src="{{ asset('images/dpmis.jpeg') }}" alt="Image 1">
                <h4>DMPIS</h4>
            </a>
        </div>
        
        
        
        <div class="card ">
            <a href="https://enabled.punjab.gov.pk/dgdash1">
                <img src="{{ asset('images/enabled.jpeg') }}" alt="Image 1" style="width: 100px; height: 70px">
                <h4>#Enabled</h4>
            </a>
        </div>
        
        <div class="card">
            <a href="/minister/bmdashboard">

                <img src="{{ asset('images/2918116.png') }}" alt="Image 1">
              <h4>Bait-ul-Maal</h4>
            </a>
          
        </div>
      
        <div class="card">
            <a href="/minister/mchdashboard">
                <img src="{{ asset('images/1.png') }}" alt="Image 1">
              <h4>MCH</h4>
            </a>
          
        </div>
        
        <div class="card">
            <a href="/minister/duadashboard">
                <img src="{{ asset('images/dua.jpeg') }}" alt="Image 1" style="width: 90px; height: 90px">
              <h4>DUA</h4>
            </a>
          
        </div>
        
        <div class="card">
            <a href="/minister/nashemandashboard">
                <img src="{{ asset('images/nasheman.jpeg') }}" alt="Image 1" style="width: 90px; height: 90px">
              <h4>Skill Development Center For (PWD)</h4>
            </a>
        </div>
        
        <div class="card">
            <a href="/minister/wccdashboard">
                <img src="{{ asset('images/wcc.png') }}" alt="Image 1" >
              <h4>WCC</h4>
            </a>
          
        </div>
      
        <div class="card">
            <a href="/minister/drtcdashboard">
                <img src="{{ asset('images/services.png') }}" alt="Image 1" style="width: 90px; height: 90px">
              <h4>DRTC</h4>
            </a>
          
        </div>
        
        <div class="card">
            <a href="/minister/sanatzardashboard">
                <img src="{{ asset('images/sanatzar.png') }}" alt="Image 1" >
              <h4>Sanatzar</h4>
            </a>
          
        </div>
        <div class="card">
            <a href="/minister/aafiatdashboard">
                <img src="{{ asset('images/old-house.png') }}" alt="Image 1" >
                <h4>Old Age Home</h4>
            </a>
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

    <script>


@endsection
