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

  <title>ADWC</title>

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

@extends('campofficer.adwcnavbar')
@section('content')

<style>
    .card {
        margin-top: 20px;
        margin-bottom: 20px;
        border-radius: 10px;
        box-shadow: 3px 3px 6px;
    }
    .cardimages {
        margin-top: 0px;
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
        margin-left: 250px;
        display: flex;
        justify-content: center;
    }

    body {
        background-color: #ffffff;
    }
    /* Container and Row Styles */
    .container {
        padding-top: 20px;
        margin-left: 20px;
        margin-top: 50px;
    }

    /* Box Style */
    .box-part {
        border: 1px solid #388098;
        border-radius: 10px;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        padding: 30px;
        transition: transform 0.3s, box-shadow 0.3s;
        background-color: #f9f9f9;
        cursor: pointer;
        width: 500px; /* Set a specific width */
        height: 300px;
    }
    .box-part:hover {
        transform: translateY(-5px);
        box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.2);
    }

    /* Icon Style */
    .box-part i {
        color: #388098;
        margin-bottom: 20px;
        margin-top: 20px;
    }

    /* Title Style */
    .title h4 {
        font-size: 27px;
        color: #333;
        margin: 10px 0;
        font-weight: 600;
    }

    /* Link Style */
    .tileLink {
        text-decoration: none;
        color: inherit;
    }

    /* Card Styling for Small Screens */
    @media (max-width: 576px) {
        .box-part {
            width: 90%;
            margin: auto;
            padding: 15px;
        }
        .title h4 {
            font-size: 16px;
        }
        .box-part i {
            font-size: 2.5rem;
        }
    }
     /* Additional Styles for Margin Right */
     .accepted-tile {
        margin-right: 20px; /* Right margin for accepted tile */
    }
    .rejected-tile {
        margin-right: 50px; /* Right margin for rejected tile */
    }
</style>

{{-- content --}}
<div class="box">
  <div class="container">
      <div class="row justify-content-center">
          <!-- DD Approved Applications -->
          <div class="col-lg-4 d-flex justify-content-center mb-3">
              <div class="box-part text-center">
                  <i class="fa fa-check-circle fa-3x" aria-hidden="true"></i>
                  <a class="tileLink" href="/campofficer/adwcddapplications">
                      <div class="title">
                          <h4>DD 
                              <br> Approved Applications
                          </h4>
                      </div>
                  </a>
              </div>
          </div>

          <!-- Accepted Applications -->
          <div class="col-lg-4 d-flex justify-content-center mb-3">
              <div class="box-part text-center">
                  <i class="fa fa-thumbs-up fa-3x" aria-hidden="true"></i>
                  <a class="tileLink" href="/campofficer/acceptedapplications">
                      <div class="title">
                          <h4>Accepted 
                              <br> Applications
                          </h4>
                      </div>
                  </a>
              </div>
          </div>

          <!-- Rejected Applications -->
          <div class="col-lg-4 d-flex justify-content-center mb-3">
              <div class="box-part text-center">
                  <i class="fa fa-thumbs-down fa-3x" aria-hidden="true"></i>
                  <a class="tileLink" href="/campofficer/rejectedapplications">
                      <div class="title">
                          <h4>Rejected 
                              <br> Applications
                          </h4>
                      </div>
                  </a>
              </div>
          </div>
      </div>
  </div>
</div>


{{-- content end --}}

@endsection
