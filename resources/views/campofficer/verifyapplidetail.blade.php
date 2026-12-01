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
<link rel="stylesheet" href="/stepwise/style.css">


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


</head>

@extends('serviceprovider.dheerani_design.master')
@section('content')

    <style>
      #map { height:180px;


  /* width:50%; */
  }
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


        .cardimages {
                margin-top: 20px;
                height: 80px;
                width: 80px;
            }

            .colstyle {
                text-align: center;
                padding: 10px;
            }

            .card-body label {
                font-weight: bold;
            }

            .card-body .form-control {
                display: inline-block;
                /* width: auto; */
                margin-left: 10px;
                border: none;
                border-bottom: 1px solid black;
                border-radius: 0;
            }

            .card-body .form-control-inline {
                display: inline-block;
                /* width: auto; */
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

            .card-body {
                padding: 0.10rem;
            }

            h5 {
                background-color: #4c0604;
                color: white;
                padding: 10px;
                margin-bottom:10px;
                width: max-content;
                border-radius: 5px;
            }

            h1 {
                font-size:30px;
            }

    .hide {
        display: none;
    }

    .pdf-layout .form-control {
    border: none;
    border-bottom: none;
    padding: 0; /* Remove padding for cleaner layout in PDF */
}

    </style>
  </head>
  <body>


  <div class="container mt-4" id = "pdfContent">
<div class="card mb-4">
    <div class= "card-body">

       <!------------->
            {{-- <div class="row">
        <div class="col-lg-12 margin-tb">

            <div class="pull-right">
                <a class="btn" style="background-color: #4c0604; color:white" href="{{ url()->previous() }}"> Back</a>

            </div>
        </div>
    </div> --}}
    @foreach ($data as $d)

    <div class="export-toolbar">
      <a href="/generatepdf/{{$d->uid}}">  <button class="btn" style="background-color: #4c0604; color:white" class="btn btn-primary mt-3">Download PDF</button></a>
    </div>
      <!------------->

    <div class="row">
           <!------------->

                               @foreach ($account as $acc )

                       <div class="container mt-3 col-md-9">
                           <h1 class="text-center font-bold font-up danger-text"><u>{{$d->bride_name}}</u></h1>
                           <div>
                               <h5>Bride Information:</h5>
                           </div>
                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Profile Image: </label>
                               </div>
                               <div class="col-md-3">
                                   <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->bride_profile) }}" alt="Image {{ $d->bride_profile }}"
                                       style="max-width:100px;" />
                               </div>

                               <div class="col-md-3">
                                   <label>Full Name:</label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly dtype="text" class="form-control form-control-inline" value="{{ $acc->name }}">

                               </div>
                           </div>

                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>CNIC: </label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $acc->cnic }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Date of Birth : </label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $d->bridedob }}">

                               </div>
                           </div>

                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Age: </label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $d->bage }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Qualification : </label>
                               </div>
                               <div class="col-md-3">
                                @if($d->bqualification == NULL)
                                <input readonly type="text" class="form-control form-control-inline" value="NULL">
                                @else
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $d->bqualification }}">
                                   @endif

                               </div>
                           </div>
                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Applicant Type: </label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $d->selectone }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Place of Birth : </label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $acc->placeofbirth }}">

                               </div>
                           </div>
                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Nationality: </label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $acc->nationality }}">
                               </div>
                           </div>
                           <div>
                               <h5>Bride Parents Information:</h5>
                           </div>

                           @if($d->guardian_type == 'Father')
                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Father Name: </label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $d->bride_father_name }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Father CNIC : </label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $d->bride_father_cnic }}">

                               </div>
                           </div>
                           @endif

                           @if($d->guardian_type == 'Mother')


                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Mother Name : </label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $d->bride_mother_name }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Mother CNIC : </label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $d->bride_mother_cnic }}">

                               </div>
                           </div>
                           @endif

                           @if($d->guardian_type == 'Guardian')

                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Guardian Name : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" readonly
                                       value="{{ $d->bride_guardian_name }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Guardian CNIC : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" readonly
                                       value="{{ $d->bride_guardian_cnic }}">

                               </div>
                           </div>

                           @endif

                           <div class="row card-body">

                            @if($d->guardian_type == 'Guardian')

                               <div class="col-md-3">
                                   <label>Guardian Relation : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" readonly class="form-control form-control-inline" value="{{ $d->brelation }}">
                               </div>
@endif

                               <div class="col-md-3">
                                   <label>Contact No : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="number" readonly class="form-control form-control-inline" value="{{ $d->bcontact }}">

                               </div>
                           </div>
                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Source of Income : </label>
                               </div>
                               <div class="col-md-3">
                                @if($d->bsource == NULL)
                                <input readonly type="text" class="form-control form-control-inline" value="NULL">
                                @else
                                   <input type="text" readonly class="form-control form-control-inline" value="{{ $d->bsource }}">
                                @endif
                               </div>

                               <div class="col-md-3">
                                   <label>Monthly Income : </label>
                               </div>
                               <div class="col-md-3">
                                @if($d->bincome == NULL)
                                <input readonly type="text" class="form-control form-control-inline" value="NULL">
                                @else
                                   <input type="text" readonly class="form-control form-control-inline" value="{{ $d->bincome }}">
                                @endif

                               </div>
                           </div>
                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Permanent Address : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" readonly class="form-control form-control-inline" value="{{ $d->bpaddress }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Residential Address : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" readonly class="form-control form-control-inline" value="{{ $acc->address }}">

                               </div>
                           </div>
                           <h5>Groom Information : </h5>

                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Profile Image : </label>
                               </div>
                               <div class="col-md-3">
                                   <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->groom_profile) }}" alt="Image {{ $d->groom_profile }}"
                                       style="max-width:100px;" />
                               </div>

                               <div class="col-md-3">
                                   <label>Full Name : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" readonly class="form-control form-control-inline" value="{{ $d->groom_name }}">
                               </div>
                           </div>
                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>CNIC : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" readonly class="form-control form-control-inline" value="{{ $d->groom_cnic }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Date of Birth : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" readonly class="form-control form-control-inline" value="{{ $d->groomdob }}">
                               </div>
                           </div>
                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Age : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" readonly class="form-control form-control-inline" value="{{ $d->gage }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Qualification : </label>
                               </div>
                               <div class="col-md-3">
                                @if($d->gqualification == NULL)
                                <input readonly type="text" class="form-control form-control-inline" value="NULL">
                                @else
                                   <input type="text" readonly class="form-control form-control-inline" value="{{ $d->gqualification }}">
                                   @endif
                               </div>
                           </div>
                           <h5>Groom Parents Information : </h5>

                           @if($d->groom_guardian_type == 'Father')


                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Father Name : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" readonly
                                       value="{{ $d->groom_father_name }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Father CNIC : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" readonly
                                       value="{{ $d->groom_father_cnic }}">
                               </div>
                           </div>
                           @endif

                           @if($d->groom_guardian_type == 'Mother')

                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Mother Name : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" readonly
                                       value="{{ $d->groom_mother_name }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Mother CNIC : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" readonly
                                       value="{{ $d->groom_mother_cnic }}">
                               </div>
                           </div>
                           @endif

                           @if($d->groom_guardian_type == 'Guardian')

                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Guardian Name : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" readonly
                                       value="{{ $d->groom_guardian_name }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Guardian CNIC : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" readonly
                                       value="{{ $d->groom_guardian_cnic }}">
                               </div>
                           </div>
@endif



                           <div class="row card-body">

                            @if($d->groom_guardian_type == 'Guardian')

                               <div class="col-md-3">
                                   <label>Guardian Relation : </label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $d->grelation }}">
                               </div>

                               @endif

                               <div class="col-md-3">
                                   <label>Contact No : </label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $d->gcontact }}">
                               </div>
                           </div>
                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Source of Income : </label>
                               </div>
                               <div class="col-md-3">
                                @if($d->gsource == NULL)
                                <input readonly type="text" class="form-control form-control-inline" value="NULL">
                                @else
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $d->gsource }}">
                                @endif
                               </div>

                               <div class="col-md-3">
                                   <label>Monthly Income : </label>
                               </div>
                               <div class="col-md-3">
                                @if($d->gincome == NULL)
                                <input readonly type="text" class="form-control form-control-inline" value="NULL">
                                @else
                                   <input  readonly type="text" class="form-control form-control-inline" value="{{ $d->gincome }}">
                                @endif
                               </div>
                           </div>
                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Permanent Address : </label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $d->gpaddress }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Residential Address : </label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $d->graddress }}">
                               </div>
                           </div>

                           <h5>Attachments : </h5>
                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Bride CNIC : </label>
                               </div>
                               <div class="col-md-3">
                                   <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->bridecnic) }}" alt="Image {{ $d->bridecnic }}"
                                       style="max-width:100px;" />
                               </div>


                               <div class="col-md-3">
                                   <label>Bride CNIC Back: </label>
                               </div>
                               <div class="col-md-3">
                                   <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->bridecnicback) }}" alt="Image {{ $d->bridecnicback }}"
                                       style="max-width:100px;" />
                               </div>

                           </div>

                           @if($d->guardian_type == 'Father')

                           <div class="row card-body">
                            <div class="col-md-3">
                                <label>Bride Father CNIC : </label>
                            </div>
                            <div class="col-md-3">
                                <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->bridefathercnic) }}" alt="Image {{ $d->bridefathercnic }}"
                                    style="max-width:100px;" />
                            </div>


                            <div class="col-md-3">
                                <label>Bride Father's CNIC Back : </label>
                            </div>
                            <div class="col-md-3">
                                <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->bridefathercnicback) }}" alt="Image {{ $d->bridefathercnicback }}"
                                    style="max-width:100px;" />
                            </div>

                        </div>
                        @endif

                        @if($d->guardian_type == 'Mother')

                        <div class="row card-body">
                            <div class="col-md-3">
                                <label>Bride Mother CNIC : </label>
                            </div>
                            <div class="col-md-3">
                                <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->bridemothercnic) }}" alt="Image {{ $d->bridemothercnic }}"
                                    style="max-width:100px;" />
                            </div>


                            <div class="col-md-3">
                                <label>Bride Mother's CNIC Back : </label>
                            </div>
                            <div class="col-md-3">
                                <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->bridemothercnicback) }}" alt="Image {{ $d->bridemothercnicback }}"
                                    style="max-width:100px;" />
                            </div>

                        </div>
@endif

@if($d->guardian_type == 'Guardian')

<div class="row card-body">
    <div class="col-md-3">
        <label>Bride Guardian CNIC : </label>
    </div>
    <div class="col-md-3">
        <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->brideguardiancnic) }}" alt="Image {{ $d->brideguardiancnic }}"
            style="max-width:100px;" />
    </div>


    <div class="col-md-3">
        <label>Bride Guardian CNIC Back : </label>
    </div>
    <div class="col-md-3">
        <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->brideguardiancnicback) }}" alt="Image {{ $d->brideguardiancnicback }}"
            style="max-width:100px;" />
    </div>

</div>
@endif


                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Groom CNIC : </label>
                               </div>
                               <div class="col-md-3">
                                   <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->groomcnic) }}" alt="Image {{ $d->groomcnic }}"
                                       style="max-width:100px;" />
                               </div>

                               <div class="col-md-3">
                                   <label>Groom CNIC Back : </label>
                               </div>
                               <div class="col-md-3">
                                   <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->groomcnicback) }}" alt="Image {{ $d->groomcnicback }}"
                                       style="max-width:100px;" />
                               </div>
                           </div>

                           @if($d->groom_guardian_type == 'Father')

                           <div class="row card-body">
                            <div class="col-md-3">
                                <label>Groom Father CNIC : </label>
                            </div>
                            <div class="col-md-3">
                                <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->groomfathercnic) }}" alt="Image {{ $d->groomfathercnic }}"
                                    style="max-width:100px;" />
                            </div>


                            <div class="col-md-3">
                                <label>Groom Father's CNIC Back : </label>
                            </div>
                            <div class="col-md-3">
                                <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->groomfathercnicback) }}" alt="Image {{ $d->groomfathercnicback }}"
                                    style="max-width:100px;" />
                            </div>

                        </div>
                        @endif

                        @if($d->groom_guardian_type == 'Mother')

                        <div class="row card-body">
                            <div class="col-md-3">
                                <label>Groom Mother CNIC : </label>
                            </div>
                            <div class="col-md-3">
                                <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->groommothercnic) }}" alt="Image {{ $d->groommothercnic }}"
                                    style="max-width:100px;" />
                            </div>


                            <div class="col-md-3">
                                <label>Groom Mother's CNIC Back : </label>
                            </div>
                            <div class="col-md-3">
                                <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->groommothercnicback) }}" alt="Image {{ $d->groommothercnicback }}"
                                    style="max-width:100px;" />
                            </div>

                        </div>
@endif

@if($d->groom_guardian_type == 'Guardian')

<div class="row card-body">
    <div class="col-md-3">
        <label>Groom Guardian CNIC : </label>
    </div>
    <div class="col-md-3">
        <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->groomguardiancnic) }}" alt="Image {{ $d->groomguardiancnic }}"
            style="max-width:100px;" />
    </div>


    <div class="col-md-3">
        <label>Groom Guardian CNIC Back : </label>
    </div>
    <div class="col-md-3">
        <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->groomguardiancnicback) }}" alt="Image {{ $d->groomguardiancnicback }}"
            style="max-width:100px;" />
    </div>

</div>
@endif


@if ($d->disable != null)

                           <div class="row card-body">

                               <div class="col-md-3">
                                   <label>Disability Certificate : </label>
                               </div>
                               <div class="col-md-3">
                                       <span>
                                           <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->disable) }}" alt="Image {{ $d->disable }}"
                                               style="max-width:100px;" />
                                       </span>
                               </div>
                           </div>

                           @endif



                        </div>



                           {{-- verification Data --}}

                           @foreach ($tvc as $tv )


                           <div class="container mt-3 col-md-9">
                            <h1 class="text-center font-bold font-up danger-text"><u>Tehsil Verification Data </u></h1>
                            <div>
                                <h5>Bride Information:</h5>
                            </div>
                            <div class="row card-body">
                                <div class="col-md-3">
                                    <label>Bride Age: </label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly dtype="text" class="form-control form-control-inline" value="{{ $tv->brideage }}">
                                </div>

                                <div class="col-md-3">
                                    <label>Religion:</label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly dtype="text" class="form-control form-control-inline" value="{{ $tv->religion }}">

                                </div>
                            </div>

                            <div class="row card-body">
                                <div class="col-md-3">
                                    <label>Phone Number: </label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly type="text" class="form-control form-control-inline" value="{{ $tv->phonenumber }}">
                                </div>

                                <div class="col-md-3">
                                    <label>Address : </label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly type="text" class="form-control form-control-inline" value="{{ $tv->address }}">

                                </div>
                            </div>

                            <div class="row card-body">
                                <div class="col-md-3">
                                    <label>Engaged: </label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly type="text" class="form-control form-control-inline" value="{{ $tv->engaged }}">
                                </div>

                                <div class="col-md-3">
                                    <label>Nikkah : </label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly type="text" class="form-control form-control-inline" value="{{ $tv->nikkah }}">

                                </div>
                            </div>

                            <div>
                                <h5>Bride Attachments:</h5>
                            </div>
                            <div class="row card-body">
                                <div class="col-md-3">
                                    <label>Bride Profile Image: </label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly type="text" class="form-control form-control-inline" value="{{ $tv->bride_profile }}">
                                </div>

                            </div>
                            <div class="row card-body">

                                <div class="col-md-3">
                                    <label>Bride CNIC : </label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly type="text" class="form-control form-control-inline" value="{{ $tv->bridecnic }}">

                                </div>

                                <div class="col-md-3">
                                    <label>Bride CNIC Back : </label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly type="text" class="form-control form-control-inline" value="{{ $tv->bridecnicback }}">
                                </div>
                            </div>

                            @if($d->guardian_type == 'Father')

                            <div class="row card-body">

                                <div class="col-md-3">
                                    <label>Father CNIC Front: </label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly type="text" class="form-control form-control-inline" value="{{ $tv->bridefathercnic }}">

                                </div>

                                <div class="col-md-3">
                                    <label>Father CNIC Back: </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control form-control-inline" readonly
                                        value="{{ $tv->bridefathercnicback}}">
                                </div>
                            </div>
                            @endif


                            @if($d->guardian_type == 'Mother')

                            <div class="row card-body">

                                <div class="col-md-3">
                                    <label>Mother CNIC Front: </label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly type="text" class="form-control form-control-inline" value="{{ $tv->bridemothercnic }}">

                                </div>

                                <div class="col-md-3">
                                    <label>Mother CNIC Back: </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control form-control-inline" readonly
                                        value="{{ $tv->bridemothercnicback}}">
                                </div>
                            </div>

                            @endif

                            @if($d->guardian_type == 'Guardian')

                            <div class="row card-body">

                                <div class="col-md-3">
                                    <label>Guardian CNIC Front: </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control form-control-inline" readonly
                                        value="{{ $tv->brideguardiancnic }}">

                                </div>

                                <div class="col-md-3">
                                    <label>Guardian CNIC Back: </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" readonly class="form-control form-control-inline" value="{{ $tv->brideguardiancnicback }}">
                                </div>

                            </div>
                            @endif

                            <h5>Groom Attachments : </h5>

                            <div class="row card-body">
                                <div class="col-md-3">
                                    <label>Groom Profile Image : </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" readonly class="form-control form-control-inline" value="{{ $tv->groom_profile }}">
                                </div>
                            </div>


                            <div class="row card-body">
                                <div class="col-md-3">
                                    <label>Groom CNIC : </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" readonly class="form-control form-control-inline" value="{{ $tv->groomcnic }}">
                                </div>

                                <div class="col-md-3">
                                    <label>Groom CNIC Back : </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" readonly class="form-control form-control-inline" value="{{ $tv->groomcnicback }}">
                                </div>
                            </div>

                            @if($d->groom_guardian_type == 'Father')


                            <div class="row card-body">

                                <div class="col-md-3">
                                    <label>Groom Father CNIC : </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" readonly class="form-control form-control-inline" value="{{ $tv->groomfathercnic }}">
                                </div>

                                <div class="col-md-3">
                                    <label>Groom Father CNIC Back: </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" readonly class="form-control form-control-inline" value="{{ $tv->groomfathercnicback }}">
                                </div>
                            </div>
                            @endif

                            @if($d->groom_guardian_type == 'Mother')


                            <div class="row card-body">

                                <div class="col-md-3">
                                    <label>Groom Mother CNIC : </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" readonly class="form-control form-control-inline" value="{{ $tv->groommothercnic }}">
                                </div>

                                <div class="col-md-3">
                                    <label>Groom Mother CNIC Back: </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" readonly class="form-control form-control-inline" value="{{ $tv->groommothercnicback }}">
                                </div>
                            </div>
                            @endif

                            @if($d->groom_guardian_type == 'Guardian')

                            <div class="row card-body">

                                <div class="col-md-3">
                                    <label>Groom Guardian CNIC : </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" readonly class="form-control form-control-inline" value="{{ $tv->groomguardiancnic }}">
                                </div>

                                <div class="col-md-3">
                                    <label>Groom Guardian CNIC Back: </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" readonly class="form-control form-control-inline" value="{{ $tv->groomguardiancnicback }}">
                                </div>


                            </div>
                            @endif

                            <h5>House Information : </h5>

                            <div class="row card-body">
                                <div class="col-md-3">
                                    <label>Applicant House : </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control form-control-inline" readonly
                                        value="{{ $tv->applicanthouse }}">
                                </div>

                                <div class="col-md-3">
                                    <label>House Unit : </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control form-control-inline" readonly
                                        value="{{ $tv->house_unit }}">
                                </div>
                            </div>
                            <div class="row card-body">
                                <div class="col-md-3">
                                    <label>House Structure : </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control form-control-inline" readonly
                                        value="{{ $tv->house_structure }}">
                                </div>

                                <div class="col-md-3">
                                    <label>House Rooms : </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control form-control-inline" readonly
                                        value="{{ $tv->house_rooms }}">
                                </div>
                            </div>
                            <div class="row card-body">
                                <div class="col-md-3">
                                    <label>Vehicle : </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control form-control-inline" readonly
                                        value="{{ $tv->vehicle }}">
                                </div>

                                <div class="col-md-3">
                                    <label>Comments : </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control form-control-inline" readonly
                                        value="{{ $tv->comments }}">
                                </div>
                            </div>

                        </div>

                        @endforeach




                    <div class="container mt-3 col-md-9">
                     <h1 class="text-center font-bold font-up danger-text"><u>Account Data </u></h1>
                     <div>
                         <h5>Account Information:</h5>
                     </div>

                     <div class="row card-body">
                        <div class="col-md-3">
                            <label>Name: </label>
                        </div>
                        <div class="col-md-3">
                            <input readonly dtype="text" class="form-control form-control-inline" value="{{ $acc->name }}">
                        </div>

                        <div class="col-md-3">
                            <label>Date of Birth:</label>
                        </div>
                        <div class="col-md-3">
                            <input readonly dtype="text" class="form-control form-control-inline" value="{{ $acc->dob }}">

                        </div>
                    </div>

                     <div class="row card-body">
                         <div class="col-md-3">
                             <label>CNIC: </label>
                         </div>
                         <div class="col-md-3">
                             <input readonly dtype="text" class="form-control form-control-inline" value="{{ $acc->cnic }}">
                         </div>

                         <div class="col-md-3">
                             <label>Phone Number:</label>
                         </div>
                         <div class="col-md-3">
                             <input readonly dtype="text" class="form-control form-control-inline" value="{{ $acc->phoneno }}">

                         </div>
                     </div>

                     <div class="row card-body">
                         <div class="col-md-3">
                             <label>Mother Maiden Name: </label>
                         </div>
                         <div class="col-md-3">
                             <input readonly type="text" class="form-control form-control-inline" value="{{ $acc->mother_middle_name }}">
                         </div>

                         <div class="col-md-3">
                             <label>CNIC Issue Date : </label>
                         </div>
                         <div class="col-md-3">
                             <input readonly type="text" class="form-control form-control-inline" value="{{ $acc->cnic_issue_date }}">

                         </div>
                     </div>

                     <div class="row card-body">
                         <div class="col-md-3">
                             <label>CNIC Expiry: </label>
                         </div>
                         <div class="col-md-3">
                             <input readonly type="text" class="form-control form-control-inline" value="{{ $acc->cnicexpiry }}">
                         </div>

                         <div class="col-md-3">
                             <label>Father/Husband Name : </label>
                         </div>
                         <div class="col-md-3">
                             <input readonly type="text" class="form-control form-control-inline" value="{{ $acc->fatherorhusband_name }}">

                         </div>
                     </div>


                     <div class="row card-body">
                         <div class="col-md-3">
                             <label>Nationality: </label>
                         </div>
                         <div class="col-md-3">
                             <input readonly type="text" class="form-control form-control-inline" value="{{ $acc->nationality }}">
                         </div>

                         <div class="col-md-3">
                             <label>Place of Birth : </label>
                         </div>
                         <div class="col-md-3">
                             <input readonly type="text" class="form-control form-control-inline" value="{{ $acc->placeofbirth }}">

                         </div>
                     </div>
                     <div class="row card-body">
                         <div class="col-md-3">
                             <label>Address : </label>
                         </div>
                         <div class="col-md-3">
                             <input readonly type="text" class="form-control form-control-inline" value="{{ $acc->address }}">
                         </div>

                         <div class="col-md-3">
                             <label>Province: </label>
                         </div>
                         <div class="col-md-3">
                             <input readonly type="text" class="form-control form-control-inline" value="{{'Punjab'}}">

                         </div>
                     </div>
                     <div class="row card-body">
                         <div class="col-md-3">
                             <label>Tehsil: </label>
                         </div>
                         <div class="col-md-3">
                             <input type="text" class="form-control form-control-inline" readonly
                                 value="{{ $acc->tehsil}}">
                         </div>

                         <div class="col-md-3">
                             <label>District: </label>
                         </div>
                         <div class="col-md-3">
                             <input type="text" readonly class="form-control form-control-inline" value="{{ $acc->district }}">
                         </div>

                     </div>


@endforeach
                    </div>


</div>

</div>


@endforeach


         </div>
            </div>


  </div>

<div class="box" style="background-color: white">
        <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" />
        <small style="margin-top: 15px"><b>A Project of Government of Punjab</b></small>
        <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" />
      </div>
    </div>
  </body>
  <script>
    $(document).ready(() => {
      $(document.body).on("click", ".card[data-clickable=true]", (e) => {
        var href = $(e.currentTarget).data("href");
        window.location = href;
      });
    });
  </script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>


<script>
    function downloadPDF() {
        // Select the content and button elements
        const element = document.getElementById('pdfContent');
        const downloadButton = document.getElementById('downloadButton');

        // Add classes to remove padding and hide the button
        element.classList.add('pdf-layout');
        downloadButton.classList.add('hide');

        // PDF options
        const options = {
            margin: [0, 0, 1, 0], // [top, left, bottom, right] in inches
            bottom: 10,
            filename: 'Applicant_Data.pdf',
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: { scale: 2 },
            jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
        };

        // Generate PDF and remove classes afterward
        html2pdf().set(options).from(element).save().then(() => {
            element.classList.remove('pdf-layout');
            downloadButton.classList.remove('hide');
        });
    }
</script>




{{-- <script>


   var swd =<?php print_r(json_encode($swd))  ?>;

  $.each(swd, function( index, value ){
    console.log(value.a);
var map = L.map('map').setView([value.latitude, value.longitude], 13);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
}).addTo(map);

var marker= L.marker([value.latitude, value.longitude]).addTo(map)

    // .bindPopup(value.city)
    .openPopup();


    });
</script>
<script>

         var pw = <?php print_r(json_encode($pw)) ?>;

         $.each(pw, function(index, value) {
                  console.log(value.dob);
              var userinput = value.dob;


                   var dob = new Date(userinput);


                   //calculate month difference from current date in time
                   var month_diff = Date.now() - dob.getTime();

                   //convert the calculated difference in date format
                   var age_dt = new Date(month_diff);

                   //extract year from date
                   var year = age_dt.getUTCFullYear();

                   //now calculate the age of the user
                   var age = Math.abs(year - 1970);
                   console.log(age);
                   //display the calculated age
                   return document.getElementById("result").innerHTML = +age + " years ";
              });

         </script> --}}

@endsection
