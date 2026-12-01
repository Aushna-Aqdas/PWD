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
        body {
            padding: 15px;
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

        .circle {
            width: 100%;
            height: 200px;
            border-radius: 50%;
            background: blue;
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

        .fc-left h2 {
            color: #0e3e66 !important;
        }

        .btn {
            width: 100% !important;
            font-size: 18px;
            background-color: white;


            color: #0e3e66;
            border-radius: 0%;
        }

        .btn:hover {
            background-color: #0e3e66;
            outline-color: white;
            color: white;
        }

        .fc-row .fc-week .fc-widget-content {
            height: 20px !important;
        }

        .color {
            background-color: #331270;
            color: white;
        }

        .colorTotal {
            background-color: #3a2a5a;
            color: white;
            font-weight: 700;
            text-align: center;
        }
        .subcol {
            background-color: #491885;
            color: white;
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
        .datacell,.color{
            text-align: center;
        }
        .btn-link:hover {
            color: black;
        }
    </style>
@endsection
@section('content')
    <div class="container">

        <div class="card margin-left rounded-0 top">

            <div class="card-header d-flex justify-content-center text-white" style="background-color:#280848;">
                <h2 class="" style="font-weight: bold;"> Update Information PWDs Summary </h2>
            </div>
            <div class="card-header" style="background-color:#260846;">
            </div>

            <div class="table-wrapper-2">
                <table class="table table-condensed table-hover table-bordered table-striped table-hideable">
                    <style>
                        thead tr:nth-child(1) th { position: sticky; top: 0; }
                        thead tr:nth-child(2) th { position: sticky; top: 38px; }
                        thead tr:nth-child(3) th { position: sticky; top: 108px; }
                    </style>
                    <thead>
                        <tr class="sticky-top position-sticky">
                            <th colspan="1" class="color" >District</th>
                            <th colspan="2" class="color" >DAB</th>
                            <th colspan="2" class="color" >Total </th>
                            <th colspan="1" class="color" >Pending</th>
                            <th colspan="1" class="color" >Rejected</th>
                            <th colspan="1" class="color" >DD Approved</th>
                        </tr>
                        <?php
                            $total= $approved = $pending = $rejected = 0;
                            foreach ($totaldabs as $t) {
                                $total += $t->totalUpdatePwd;
                                $approved += $t->approved;
                                $pending += $t->pending;
                                $rejected += $t->rejected;
                            }
                        ?>
                        <tr class="sticky-top position-sticky">
                            <th colspan="3" class="colorTotal" >Total Count</th>
                            <th colspan="2" class="colorTotal">
                                <form action="/director/totalUpdatedInfoPwd" method="get">
                                    @csrf
                                    <input type="hidden" name="updatePwd" value="total">
                                    <button type="submit" class="mt-2 " style="background: transparent;">{{$total}}</button>
                                </form>
                            </th>
                            <th colspan="1" class="colorTotal">
                                <form action="/director/totalUpdatedInfoPwd" method="get">
                                    @csrf
                                    <input type="hidden" name="updatePwd" value="pending">
                                    <button type="submit" class="mt-2" style="background: transparent;">{{$pending}}</button>
                                </form>
                            </th>
                            <th colspan="1" class="colorTotal">
                                <form action="/director/totalUpdatedInfoPwd" method="get">
                                    @csrf
                                    <input type="hidden" name="updatePwd" value="rejected">
                                    <button type="submit" class="mt-2" style="background: transparent;">{{$rejected}}</button>
                                </form>
                            </th>
                            <th colspan="1" class="colorTotal">
                                <form action="/director/totalUpdatedInfoPwd" method="get">
                                    @csrf
                                    <input type="hidden" name="updatePwd" value="approved">
                                    <button type="submit" class="mt-2" style="background: transparent;">{{$approved}}</button>
                                </form>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($totaldabs as $totaldab)
                                {{-- @if ($totaldab->totalpwd == '0') --}}
                                {{-- @else --}}
                                <tr>
                                    <td colspan="1" class="datacell">{{ $totaldab->dname }}</td>
                                    <td colspan="2" class="datacell">{{ $totaldab->bname }}</td>
                                    <td colspan="2" class="datacell">
                                        <form action="/director/boardUpdatedInfoPwd/{{$totaldab->bid}}" method="get">
                                            @csrf
                                            <input type="hidden" name="updatePwd" value="boardtotal">
                                            <button type="submit" class=" btn btn-link" style="background: transparent; margin-bottom:-20px;">{{$totaldab->totalUpdatePwd}}</button>
                                        </form>
                                    </td>
                                    <td colspan="1" class="datacell">
                                        <form action="/director/boardUpdatedInfoPwd/{{$totaldab->bid}}" method="get">
                                            @csrf
                                            <input type="hidden" name="updatePwd" value="boardpending">
                                            <button type="submit" class=" btn btn-link" style="background: transparent; margin-bottom:-20px;">{{ $totaldab->pending }}</button>
                                        </form>
                                    </td>
                                    <td colspan="1" class="datacell">
                                        <form action="/director/boardUpdatedInfoPwd/{{$totaldab->bid}}" method="get">
                                            @csrf
                                            <input type="hidden" name="updatePwd" value="boardreject">
                                            <button type="submit" class=" btn btn-link" style="background: transparent; margin-bottom:-20px;">{{ $totaldab->rejected }}</button>
                                        </form>
                                    </td>
                                    <td colspan="1" class="datacell">
                                        <form action="/director/boardUpdatedInfoPwd/{{$totaldab->bid}}" method="get">
                                            @csrf
                                            <input type="hidden" name="updatePwd" value="boardapproved">
                                            <button type="submit" class=" btn btn-link" style="background: transparent; margin-bottom:-20px;">{{ $totaldab->approved }}</button>
                                        </form>
                                    </td>

                                </tr>
                                {{-- @endif --}}
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    </div>

@endsection

