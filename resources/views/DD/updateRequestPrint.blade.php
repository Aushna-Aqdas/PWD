@extends('frontside.layouts.app')

<link rel="stylesheet" type="text/css"
    href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.css">
<link rel="stylesheet" type="text/css"
    href="https://cdnjs.cloudflare.com/ajax/libs/bootswatch/3.3.7/paper/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/js/bootstrap.min.js">
</script>

 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>

@section('style')
    <style>

        html,
        body {
            margin: 0px;
            background-color: #fff;
        }

        .table-hideable td,
        .table-hideable th {
            width: auto;
            transition: width .5s, margin .5s;
        }

        .btn-condensed.btn-condensed {
            padding: 0 5px;
            box-shadow: none;
        }

        /* use class to have a little animation */
        .hide-col {
            width: 0px !important;
            height: 0px !important;
            display: block !important;
            overflow: hidden !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
        }

        .sidbarContainer {

            /* height: 160% !important; */
            position: absolute !important;
            top: 0px;
        }

        @media only screen and (max-width : 700px) {
            .sidbarContainer {
                /* height:0% !important; */
                position: relative !important;
                top: 0%;
            }

            #logo {
                display: none !important;
            }

            .right-float {
                float: right !important;
            }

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
                /*  margin-left:15px !important; */
                /* grid-gap: 10px; */
                align-items: center;
            }


        }

        .col-md-3 {
            padding-left: 0px !important;
        }

        /* .margin-left{
              margin-left:17.8%;
           } */
        .margin-left-bottom {
            margin-left: 18.8%;
        }

        .top {
            margin-top: 2%;
        }

        #container {
            width: 400%;
            height: 50%;
        }

        .card-img-top {
            width: 200%;
            height: 15vw;
            object-fit: cover;
        }

        .custom-card {

            width: 200%;
            height: 40%;
            border-radius: 05%;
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

        #sub_header {
            display: none;
        }

        #calendar {
            width: 100% !important;
            height: 70% !important;
        }

        .fc-view {
            height: 400px;
            overflow-x: auto;
        }

        .fc-view-container {
            height: 400px;
            overflow-x: auto;
        }


        .btn {
            width: 100% !important;
            font-size: 18px;
            background-color: white;

            border-radius: 0%;
        }


        .fc-row .fc-week .fc-widget-content {
            height: 20px !important;
        }



        #header {
            display: none;
        }

        #sidebar {
            display: none;
        }

        .table-wrapper-2 {
            display: block;
            max-height: 600px;
            overflow-y: auto;
            overflow-x: auto;
            -ms-overflow-style: -ms-autohiding-scrollbar;
            width: 100%;
        }
    </style>
@endsection
@section('content')
    <style>
         page {
            background: white;
            display: block;
            margin: 0 auto;
        }
        table,
        td,
        th {
            border: 1px solid;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .report_title {
            text-align: center;
            color: #fff;
        }

        .subcol {
            color: white;
            font-size: 13px;
            text-align: left;
        }

        .alignment {
            writing-mode: vertical-rl;
            text-orientation: mixed;
            text-align: center;
        }
    </style>
    </head>

    <body>
        <?php $i = 1; ?>
        <div class="pdf-page size-a4">
            <page size="A4" >
               <!-- PDF CONTENT START -->
               <div class="container">
                    <div class="row pt-4" >
                        <div class="col-md-2">
                        </div>
                        <div class="col-md-8">
                            <div style="text-align: center;"> <b style="font-size: 22px;">GOVERNMENT OF THE PUNJAB</b> <br>
                                <span style="font-size: 16px; font-weight:600;">
                                    SOCIAL WELFARE & BAIT-UL-MAAL DEPARTMENT <br>
                                    PROVINCIAL COUNCIL FOR THE REHABILITATION OF <br> DISABLED PERSONS (PCRDP)
                                </span>
                            </div>
                        </div>
                        <div class="col-md-2">
                        </div>
                    </div>
                    <div class="row pt-5">
                        <div class="col-md-1"></div>
                        <div class="col-md-3">
                            {{-- <p> <b> No... </b><span>{{$pwdpinfo->uid}}</span></p> --}}
                        </div>
                        <div class="col-md-4"></div>
                        <div class="col-md-4">
                        </div>
                    </div>
                    <div class="row pt-5">
                        <div class="col-lg-12">
                            <div style="text-align: center;">
                                <b style="font-size: 22px; border-bottom: 3px solid black;">Update Request Letter</b>
                            </div>
                        </div>
                    </div>
                    <div class="ml-5 mr-5" >
                            <div class="row ml-4 mr-4">
                                <div class="col-md-2"></div>
                                <div class="col-md-12">
                                    <style>
                                        p {
                                            line-height:2.0;
                                        }
                                    </style>
                                    <p>
                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                         Mr. / Miss. / Mst.
                                         <b style=" border-bottom:3px solid black;">{{$pwdpinfos[0]->firstname}} {{$pwdpinfos[0]->lastname}}</b>
                                          S/O / D/O / W/O <b style=" border-bottom:3px solid black;">{{$pwdpinfos[0]->father_spouse_name}}</b>
                                           having CNIC / B-Form No. <b style=" border-bottom:3px solid black;">{{$pwdpinfos[0]->cnic}}</b>
                                            appeared after the District Assessment Board (DAB), District <b style=" border-bottom:3px solid black;">
                                                @foreach ($districts as $district)
                                                    @if($pwdpinfos[0]->adistrict == $district->id)
                                                        {{$district->name}}
                                                    @endif
                                                @endforeach</b>
                                            <br>
                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; It is requested to update data according documents.
                                    </p>
                                </div>
                                <div class="col-md-2"></div>
                            </div>
                    </div>
                    <div class="">
                        <div class="" style="margin-left: 2px; margin-right:2px;">

                            <h2 class="report_title">Requests to Update Data According Documents</h2>
                            <table id="myTable" class="table table-bordered red-border text-center pt-5">
                                <thead>
                                    <tr>
                                        <th><strong>#</strong></th>
                                        <th><strong>Request Name</strong></th>
                                        <th><strong>Request Field Name</strong></th>
                                        <th><strong>Previous Value</strong></th>
                                        <th><strong>New Value</strong></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($pwdpinfos as $pwdpinfo)
                                        @if ($pwdpinfo->field_name == 'phone' || $pwdpinfo->field_name == 'ppaddress' || $pwdpinfo->field_name == 'image')
                                        @else
                                            <tr>
                                                <?php if(empty($pwdpinfo->approval)){

                                 ?>
                                                <td>{{ $i }}</td>

                                                <td>
                                                    <?php $item = $pwdpinfo->field_name; ?>
                                                    @if (
                                                        $item == 'uniname' ||
                                                            $item == 'degreename' ||
                                                            $item == 'majorsub' ||
                                                            $item == 'passingyear' ||
                                                            $item == 'grade' ||
                                                            $item == 'qualification')
                                                        Education
                                                    @elseif ($item == 'companyname' || $item == 'designation' || $item == 'jobtype' || $item == 'jobfrom' || $item == 'jobto')
                                                        Job Experience
                                                    @elseif ($item == 'causeofd' || $item == 'typeofd' || $item == 'natureofd' || $item == 'fittowork')
                                                        Medical
                                                    @else
                                                        Personal
                                                    @endif

                                                </td>

                                                <td>{{ $pwdpinfo->field_name }}</td>



                                                <td>
                                                    @foreach ($pwdpinfo as $item => $pwd)
                                                        @if ($item == $pwdpinfo->field_name)
                                                            @if ($item == 'district')
                                                                <?php
                                                                $district = App\Models\Districtofd::where('id', $pwd)->get();
                                                                echo $district[0]['name'];
                                                                ?>
                                                            @elseif ($item == 'tehsil')
                                                                <?php
                                                                $tehsil = App\Models\Tehsil::where('id', $pwd)->get();
                                                                echo $tehsil[0]['name'];
                                                                ?>
                                                            @elseif ($item == 'typeofd')
                                                                <?php
                                                                $typeofd = App\Models\Typeofd::where('id', $pwd)->get();
                                                                echo $typeofd[0]['name'];
                                                                ?>
                                                            @elseif ($item == 'causeofd')
                                                                <?php
                                                                $causeofd = App\Models\Causeofd::where('id', $pwd)->get();
                                                                echo $causeofd[0]['name'];
                                                                ?>
                                                            @elseif ($item == 'natureofd')
                                                                <?php
                                                                $natureofd = App\Models\Natureofd::where('id', $pwd)->get();
                                                                echo $natureofd[0]['name'];
                                                                ?>
                                                            @elseif ($item == 'province')
                                                                <?php
                                                                $province = App\Models\Province::where('id', $pwd)->get();
                                                                echo $province[0]['name'];
                                                                ?>
                                                            @elseif ($item == 'uniname')
                                                                <?php
                                                                $uniname = App\Models\Uniname::where('id', $pwd)->get();

                                                                if ($uniname == '[]') {
                                                                    echo '';
                                                                } else {
                                                                    echo $uniname[0]['name'];
                                                                }

                                                                ?>
                                                            @elseif ($item == 'degreename')
                                                                <?php

                                                                $degreename = App\Models\Degreename::where('id', $pwd)->get();

                                                                if ($degreename == '[]') {
                                                                    echo '';
                                                                } else {
                                                                    echo $degreename[0]['name'];
                                                                }

                                                                ?>
                                                            @elseif ($item == 'grade')
                                                                <?php
                                                                $grade = App\Models\Grade::where('id', $pwd)->get();
                                                                if ($grade == '[]') {
                                                                    echo '';
                                                                } else {
                                                                    echo $grade[0]['name'];
                                                                }
                                                                ?>
                                                            @elseif ($item == 'majorsub')
                                                                <?php
                                                                $grade = App\Models\Majorsub::where('id', $pwd)->get();
                                                                if ($grade == '[]') {
                                                                    echo '';
                                                                } else {
                                                                    echo $grade[0]['name'];
                                                                }
                                                                ?>
                                                            @elseif($item == 'image')
                                                                <img src="{{ asset('/uploads/profileimg/' . $pwd) }}" height="200"
                                                                    width="200" title="Iframe Example"><br>
                                                                <a href="{{ asset('/uploads/profleimg/' . $pwd) }}" target="blank"
                                                                    style="max-width:100px;  padding-top:5%;">{{ $pwd }}</a>
                                                            @else
                                                                {{ $pwd }}
                                                            @endif
                                                        @endif
                                                    @endforeach

                                                </td>

                                                <td>
                                                    @foreach ($pwdpinfo as $item => $pwd)
                                                        @if ($item == $pwdpinfo->field_name)
                                                            @if ($item == 'district')
                                                                <?php
                                                                $district = App\Models\Districtofd::where('id', $pwdpinfo->field_newvalue)->get();
                                                                echo $district[0]['name'];
                                                                ?>
                                                            @elseif ($item == 'tehsil')
                                                                <?php
                                                                $tehsil = App\Models\Tehsil::where('id', $pwdpinfo->field_newvalue)->get();
                                                                echo $tehsil[0]['name'];
                                                                ?>
                                                            @elseif ($item == 'typeofd')
                                                                <?php
                                                                $typeofd = App\Models\Typeofd::where('id', $pwdpinfo->field_newvalue)->get();
                                                                echo $typeofd[0]['name'];
                                                                ?>
                                                            @elseif ($item == 'causeofd')
                                                                <?php
                                                                $causeofd = App\Models\Causeofd::where('id', $pwdpinfo->field_newvalue)->get();
                                                                echo $causeofd[0]['name'];
                                                                ?>
                                                            @elseif ($item == 'natureofd')
                                                                <?php
                                                                $natureofd = App\Models\Natureofd::where('id', $pwdpinfo->field_newvalue)->get();
                                                                echo $natureofd[0]['name'];
                                                                ?>
                                                            @elseif ($item == 'province')
                                                                <?php
                                                                $province = App\Models\Province::where('id', $pwdpinfo->field_newvalue)->get();
                                                                echo $province[0]['name'];
                                                                ?>
                                                            @elseif ($item == 'uniname')
                                                                <?php
                                                                $uniname = App\Models\Uniname::where('id', $pwdpinfo->field_newvalue)->get();
                                                                echo $uniname[0]['name'];
                                                                ?>
                                                            @elseif ($item == 'degreename')
                                                                <?php
                                                                $degreename = App\Models\Degreename::where('id', $pwdpinfo->field_newvalue)->get();
                                                                echo $degreename[0]['name'];
                                                                ?>
                                                            @elseif ($item == 'grade')
                                                                <?php
                                                                $grade = App\Models\Grade::where('id', $pwdpinfo->field_newvalue)->get();
                                                                echo $grade[0]['name'];
                                                                ?>
                                                            @elseif ($item == 'majorsub')
                                                                <?php
                                                                $grade = App\Models\Majorsub::where('id', $pwdpinfo->field_newvalue)->get();
                                                                echo $grade[0]['name'];
                                                                ?>
                                                            @elseif($item == 'companyname' || $item == 'designation' || $item == 'jobto' || $item == 'jobfrom' || $item == 'jobtype')
                                                                {{ $pwdpinfo->field_newvalue }}
                                                            @elseif ($item == 'cnic' || $item == 'dob' || $item == 'ppaddress' || $item == 'lastname' || $item == 'firstname')
                                                                {{ $pwdpinfo->field_newvalue }}
                                                            @elseif ($item == 'image')
                                                                <img src="{{ asset('/uploads/temporary/' . $pwdpinfo->field_newvalue) }}"
                                                                    height="200" width="200" title="why it is not working" /><br>
                                                                <a href="{{ asset('/uploads/temporary/' . $pwdpinfo->field_newvalue) }}"
                                                                    target="blank"
                                                                    style="max-width:100px;  padding-top:5%;">{{ $pwdpinfo->field_newvalue }}</a>
                                                            @elseif($item == 'crms')
                                                                {{ $pwdpinfo->field_newvalue }}
                                                            @else
                                                                {{ $pwdpinfo->field_newvalue }}
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                </td>

                                                <?php $i++; ?>
                                            </tr>
                                            <?php }?>
                                        @endif
                                    @endforeach









                                </tbody>



                            </table>

                        </div>
                    </div>

                    <div class="row">
                        <div class="sign" style="margin-left: auto;
                        margin-right: 40px; margin-top:100px">
                            <h6>
                                <b>
                                    DEPUTY DIRECTOR / SECRETARY (DAB)
                                </b>
                            </h6>
                            <p>District Assessment Board (DAB)
                                <br>
                                    @foreach ($boards as $board)
                                        @foreach ($pwdpinfos as $pwdpinfo)
                                            @if($pwdpinfo->board_id == $board->id)
                                                {{$board->name}}
                                            @endif
                                        @endforeach
                                    @endforeach
                                <br>
                            </p>
                        </div>
                    </div>
                    <div class="row pt-5" style="text-align: center;">
                        <span style="font-size: 10px; margin-left:auto; margin-right:auto;" >
                            This Not Disability Letter has been Generated by MIS, therefore no signature is required & this certificate can be verified at (dpmis.punjab.gov.pk)
                        </span>
                    </div>
               </div>
               <!-- PDF CONTENT END -->
            </page>
        </div>
        </div>
    @endsection
