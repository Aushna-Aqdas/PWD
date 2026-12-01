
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
    body{
        background-color: #ECF0F5;
    }
    </style>
<body>

    <div class="container mt-4">

        <div class="col-md-12" style="">
            <div class="card" style="padding:2%">
                    <div class="d-flex justify-content-center" >
                        <h1>COMMITTEE MEMBERS</h1>
                        </div>


                        @foreach ($acs as $ac)

                        <div class="form-card">

                            <div class="row align-items-center">
                                <label class="col-12 col-md-4 fieldlabels fw-bold mb-2 mb-md-0"><b>Assistant Commissioner:</b></label>

                            </div>


                            <div class="row">
                                <div class="col-md-4 mb-4">
                                    <label class="fieldlabels">Name:</label>
                                    <input type="text" name="name" readonly placeholder="Name" class="form-control" value="{{$ac->name}}"/>
                                </div>
                                <div class="col-md-4 mb-4">
                                    <label class="fieldlabels">Contact Number:</label>
                                    <input type="text" name="phoneno" readonly value="{{$ac->phoneno}}" placeholder="Contact Number" class="form-control" />
                                </div>
                                <div class="col-md-4 mb-4">
                                    <label class="fieldlabels">Designation:</label>
                                    <input type="text" name="designation" readonly value="{{$ac->designation}}" placeholder="Designation" class="form-control" />
                                </div>
                            </div>
    @endforeach


    @foreach ($ads as $ad)

    <div class="form-card">

        <div class="row align-items-center">
            <label class="col-12 col-md-4 fieldlabels fw-bold mb-2 mb-md-0"><b>Assistant Director (Social Welfare):</b></label>

        </div>


        <div class="row">
            <div class="col-md-4 mb-4">
                <label class="fieldlabels">Name:</label>
                <input type="text" name="name" readonly placeholder="Name" class="form-control" value="{{$ad->name}}"/>
            </div>
            <div class="col-md-4 mb-4">
                <label class="fieldlabels">Contact Number:</label>
                <input type="text" name="phoneno" readonly value="{{$ad->phoneno}}" placeholder="Contact Number" class="form-control" />
            </div>
            <div class="col-md-4 mb-4">
                <label class="fieldlabels">Designation:</label>
                <input type="text" name="designation" readonly value="{{$ad->designation}}" placeholder="Designation" class="form-control" />
            </div>
        </div>
@endforeach


                        @foreach ($special as $sp)

                    <div class="form-card">

                        <div class="row align-items-center">
                            <label class="col-12 col-md-4 fieldlabels fw-bold mb-2 mb-md-0"><b>Representative of Special Branch :</b></label>

                        </div>


                        <div class="row">
                            <div class="col-md-4 mb-4">
                                <label class="fieldlabels">Name:</label>
                                <input type="text" name="name" readonly placeholder="Name" class="form-control" value="{{$sp->name}}"/>
                            </div>
                            <div class="col-md-4 mb-4">
                                <label class="fieldlabels">Contact Number:</label>
                                <input type="text" name="phoneno" readonly value="{{$sp->phoneno}}" placeholder="Contact Number" class="form-control" />
                            </div>
                            <div class="col-md-4 mb-4">
                                <label class="fieldlabels">Designation:</label>
                                <input type="text" name="designation" readonly value="{{$sp->designation}}" placeholder="Designation" class="form-control" />
                            </div>
                        </div>
@endforeach


@foreach ($local as $loc)

                   <div class="row align-items-center">
                        <label class="col-12 col-md-4 fieldlabels fw-bold mb-2 mb-md-0"><b>Assistant Director (Local Government):</b></label>

                    </div>



                        <div class="row">
                            <div class="col-md-4 mb-4">
                                <label class="fieldlabels">Name:</label>
                                <input type="text" name="name" readonly placeholder="Name"  value="{{$loc->name}}" class="form-control" />
                            </div>
                            <div class="col-md-4 mb-4">
                                <label class="fieldlabels">Contact Number:</label>
                                <input type="text" name="phoneno"  readonly value="{{$loc->phoneno}}" placeholder=" Contact Number" class="form-control" />
                            </div>
                            <div class="col-md-4 mb-4">
                                <label class="fieldlabels">Designation:</label>
                                <input type="text" name="designation" readonly placeholder="Designation"  value="{{$loc->designation}}" class="form-control" />
                            </div>
                        </div>

                        @endforeach

            </div>



        <script src="{{ asset('admin/scripts/jquery-1.9.1.min.js') }}" type="text/javascript"></script>
        <script src="{{ asset('admin/scripts/jquery-ui-1.10.1.custom.min.js') }}" type="text/javascript"></script>
        <script src="{{ asset('admin/bootstrap/js/bootstrap.min.js') }}" type="text/javascript"></script>
        <script src="{{ asset('admin/scripts/flot/jquery.flot.js') }}" type="text/javascript"></script>
        <script src="{{ asset('admin/scripts/datatables/jquery.dataTables.js') }}"></script>
        <script>
            $(document).ready(function() {
                $('.datatable-1').dataTable();
                $('.dataTables_paginate').addClass("btn-group datatable-pagination");
                $('.dataTables_paginate > a').wrapInner('<span />');
                $('.dataTables_paginate > a:first-child').append('<i class="icon-chevron-left shaded"></i>');
                $('.dataTables_paginate > a:last-child').append('<i class="icon-chevron-right shaded"></i>');
            });
        </script>
        <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
            integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous">
        </script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"
            integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous">
        </script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
            integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous">
        </script>
    </body>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

@endsection
