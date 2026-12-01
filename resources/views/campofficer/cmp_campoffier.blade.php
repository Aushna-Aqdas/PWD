<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
  <meta name="description" content="Collective Marriage Program">
  <meta name="keywords" content="CM, Chief Minister, Punjab, Maryam Nawaz Sharif, Collective Marriages, Mass Wedding, Dhee Rani, Wedding Gift, Program, Social Sector, Help of deserving people, Government Initiative">
  <meta name="author" content="PITB">
  <meta name="robots" content="index, follow">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Punjab Dhee Rani</title>

  <link rel="icon" href="{{ asset('img/resize-01.png') }}" type="image/png"/>


  <link rel='stylesheet' href='https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css'>
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.0.3/css/font-awesome.css'>

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>


<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<link rel='stylesheet'
href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>
<link rel='stylesheet'
href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>
<link rel='stylesheet'
href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'>
<link rel="stylesheet" href="/css/style1.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.0.0/jspdf.umd.min.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css"
rel="stylesheet" />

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

<style>
h1 {
    background-color: #4c0604;
    color: white;
    padding: 10px;
    width: max-content;
    border-radius: 5px;
}

</style>

</head>

@extends('serviceprovider.dheerani_design.master')
@section('content')


    <style>
      .card {
        margin-top: 20px;
        margin-bottom: 20px;
        border-radius: 10px;
        box-shadow: 3px 3px 6px;
      }
      .cardimages {
        margin-top: 20px;
        height: 80px;
        width: 80px;
      }
      .colstyle {
        text-align: center;
        padding: 10px;
      }
      .footerlogo {
        text-align: center;
        height: 30px;
        width: 30px;
        margin: 20px;
      }
      .vl {
        border-left: 4px solid white;
        height: 50px;
        position: absolute;
        left: 50%;
        top: 20px;
      }
      .card[data-clickable="true"] {
        cursor: pointer;
      }
      @media (max-width: 576px) {
        .card {
          width: 195px;
          font-size: 14px;
        }
        .var {
          font-size: 13px;
        }

      }
      .box {
        direction: rtl;
        display: flex;
        justify-content: center;
}


    body{
        background-image: url("/images/hand.jpeg");
        background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    overflow:hidden;
    }

    </style>
  </head>
  <body>
    <div class="container-fluid">

        @php
    $isCmp = request()->is('campofficer/cmpdash');
    $isMkb = request()->is('campofficer/mkbcampofficer');
@endphp

      <div class="row" style="background-color: #4a1c1c; border-radius: 6px; overflow: hidden;">

    {{-- Year 2024-2025 --}}
    <div class="col-sm-3 p-0">
        <a href="{{ url('campofficer/cmpdash') }}?year=2024-2025"
           style="
               display: block;
               text-align: center;
               padding: 12px;
               font-size: 16px;
               font-weight: bold;
               text-decoration: none;
               background-color: {{ ($isCmp && request('year') == '2024-2025') ? '#059C5D' : '#f2f2f2' }} !important;
               color: {{ ($isCmp && request('year') == '2024-2025') ? '#fff' : '#4a1c1c' }} !important;
               border-right: 1px solid #fff;
           ">
            Year 2024-2025
        </a>
    </div>

    {{-- Year 2025-2026 --}}
    <div class="col-sm-3 p-0">
        <a href="{{ url('campofficer/cmpdash') }}?year=2025-2026"
           style="
               display: block;
               text-align: center;
               padding: 12px;
               font-size: 16px;
               font-weight: bold;
               text-decoration: none;
               background-color: {{ ($isCmp && request('year') == '2025-2026') ? '#059C5D' : '#f2f2f2' }} !important;
               color: {{ ($isCmp && request('year') == '2025-2026') ? '#fff' : '#4a1c1c' }} !important;
           ">
            Year 2025-2026
        </a>
    </div>

    <div class="col-sm-3 p-0">
        <a href="{{ url('campofficer/cmpdash') }}?year=2026-2027"
           style="
               display: block;
               text-align: center;
               padding: 12px;
               font-size: 16px;
               font-weight: bold;
               text-decoration: none;
               background-color: {{ ($isCmp && request('year') == '2026-2027') ? '#059C5D' : '#f2f2f2' }} !important;
               color: {{ ($isCmp && request('year') == '2026-2027') ? '#fff' : '#4a1c1c' }} !important;
           ">
            Year 2026-2027
        </a>
    </div>


    <div class="col-sm-3 p-0">
        <a href="{{ url('campofficer/mkbcampofficer') }}?source=MKB"
           style="
               display: block;
               text-align: center;
               padding: 12px;
               font-size: 16px;
               font-weight: bold;
               text-decoration: none;
         background-color: {{ request()->is('campofficer/mkbcampofficer') ? '#059C5D' : '#f2f2f2' }} !important;
        color: {{ request()->is('campofficer/mkbcampofficer') ? '#fff' : '#4a1c1c' }} !important;
           ">
            MKB Dashboard
        </a>
    </div>


</div>
      <div class="row">


        {{-- <div class="col-sm-12 col-md-3">
            <div
              class="card mx-auto"
              data-clickable="true"
              data-href="/campofficer/cmp/tvc/releventperson"
            >
              <img
                src="/images/images/rf.png"
                class="card-img-top cardimages mx-auto"
                alt="..."
              />
              <div class="card-body">
                <p
                  id="dua"
                  class="card-text"
                  style="
                    text-align: center;
                    margin-top: -10px;
                    font-family: 'Segoe UI';
                  "
                >
                        Committee Members Contact
                </p>
              </div>
            </div>
          </div> --}}

        <div class="col-sm-12 col-md-3">
            <div
              class="card mx-auto"
              data-clickable="true"
              data-href="/campofficer/cmp/tvc?year={{ request('year') }}"
            >
              <img
                src="/images/ab.png"
                class="card-img-top cardimages mx-auto"
                alt="..."
              />
              <div class="card-body">
                <p
                  id="dua"
                  class="card-text"
                  style="
                    text-align: center;
                    margin-top: -10px;
                    font-family: 'Segoe UI';
                  "
                >
                        Tehsil Verification Committee
                </p>
              </div>
            </div>
          </div>

        <div class="col-sm-12 col-md-3">
          <div
            class="card mx-auto"
            data-clickable="true"
            data-href="/campofficer/cmp/tvc/viewappli?year={{ request('year') }}"
          >
            <img
              src="/images/worker.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
            <div class="card-body">
              <p
                id="pwd"
                class="card-text"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
               View Applicants
              </p>
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-3">
         <div
            class="card mx-auto"
            data-clickable="true"
            data-href="/campofficer/cmp/tvc/verifiedappli?year={{ request('year') }}"
          >
            <img
              src="/images/lor.png"
              class="card-img-top cardimages mx-auto logo3"
              alt="..."
            />
            <div class="card-body">
              <p
                id="mch"
                class="card-text"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
                            Verified Applicants              </p>
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-3">
            <div
              class="card mx-auto"
              data-clickable="true"
              data-href="/campofficer/cmp/tvc/verifiedappliaftertvc?year={{ request('year') }}"
            >
              <img
                src="/images/lor.png"
                class="card-img-top cardimages mx-auto logo3"
                alt="..."
              />
              <div class="card-body">
                <p
                  id="mch"
                  class="card-text"
                  style="
                    text-align: center;
                    margin-top: -10px;
                    font-family: 'Segoe UI';
                  "
                >
                              Verified Applicants  After TVC </p>
              </div>
            </div>
          </div>
    </div>


    <div class="row">

    <div class="col-sm-12 col-md-3">
            <div
              class="card mx-auto"
              data-clickable="true"
              data-href="/campofficer/cmp/tvc/rejectedappliaftertvc?year={{ request('year') }}"
            >
              <img
                src="/images/lor.png"
                class="card-img-top cardimages mx-auto logo3"
                alt="..."
              />
              <div class="card-body">
                <p
                  id="mch"
                  class="card-text"
                  style="
                    text-align: center;
                    margin-top: -10px;
                    font-family: 'Segoe UI';
                  "
                >
                              Rejected Applicants  After TVC </p>
              </div>
            </div>
          </div>

        <div class="col-sm-12 col-md-3">
          <div
            class="card mx-auto"
            data-clickable="true"
            data-href="/campofficer/cmp/tvc/alreadynikkahappli?year={{ request('year') }}"
          >
            <img
              src="/images/lor.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
            <div class="card-body">
              <p
                id="pwd"
                class="card-text"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
              Nikkahfied Applicants
              </p>
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-3">
            <div
              class="card mx-auto"
              data-clickable="true"
              data-href="/campofficer/cmp/tvc/notinterested?year={{ request('year') }}"
            >
              <img
                src="/images/lor.png"
                class="card-img-top cardimages mx-auto"
                alt="..."
              />
              <div class="card-body">
                <p
                  id="dua"
                  class="card-text"
                  style="
                    text-align: center;
                    margin-top: -10px;
                    font-family: 'Segoe UI';
                  "
                >
                Not Interested Applicants
                </p>
              </div>
            </div>
          </div>


        <div class="col-sm-12 col-md-3">
            <div
              class="card mx-auto"
              data-clickable="true"
              data-href="/campofficer/cmp/tvc/noteligible?year={{ request('year') }}"
            >
              <img
                src="/images/lor.png"
                class="card-img-top cardimages mx-auto"
                alt="..."
              />
              <div class="card-body">
                <p
                  id="dua"
                  class="card-text"
                  style="
                    text-align: center;
                    margin-top: -10px;
                    font-family: 'Segoe UI';
                  "
                >
                Not Eligible Applicants
                </p>
              </div>
            </div>
          </div>


      </div>






  <script>
    $(document).ready(() => {
      $(document.body).on("click", ".card[data-clickable=true]", (e) => {
        var href = $(e.currentTarget).data("href");
        window.location = href;
      });
    });
  </script>


@endsection

