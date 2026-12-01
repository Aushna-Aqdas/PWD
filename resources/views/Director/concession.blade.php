@extends('frontside.layouts.app')

                    @section('content')
                        <style>
                            .grid-item {
                                margin-left: .5%;
                                height: 200px;
                            }

                            .margin-left-bottom {
                                margin-left: 4.8%;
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

                            .w-75 {
                                width: 75% !important;
                            }

                            .card-image-top {
                                display: flex;
                                justify-content: center;
                                height: 65%;
                                width: 37%;
                            }

                            .fontsize {
                                font-size: 20px !important;
                                font-weight: 600
                            }

                            #logo {
                                display: none !important;
                            }

                            .margin-left-badge {
                                margin-left: 2.9rem;
                            }
                        </style>
                        <div class="">
                            <header style="background-color:#2d3748;;  padding : 5px;">
                        </div>
                        <div >

                            <head>
                                <link rel='stylesheet'
                                    href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>

                                <link rel='stylesheet'
                                    href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>

                                <link rel='stylesheet'
                                    href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'>
                                <link rel="stylesheet" href="/css/style1.css">

                                {{-- /Table --}}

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
       function gtag(){dataLayer.push(arguments);}
       gtag('js', new Date());
       gtag('config', 'G-MEJMNHHFKH');
     </script>
                            </head>

                            <style>
                                .dxcaption {
                                    font-weight: 900;
                                }

                                .button {
                                    border: none;
                                    color: white;
                                    padding: 5px 10px;
                                    text-align: center;
                                    text-decoration: none;
                                    display: inline-block;
                                    font-size: 14px;
                                    margin: 2px 1.5px;
                                    transition-duration: 0.4s;
                                    cursor: pointer;
                                }

                                .button1 {
                                    background-color: white;
                                    color: black;
                                    border: 2px solid #4CAF50;
                                    border-radius: 6px;
                                }

                                .button1:hover {
                                    background-color: #4CAF50;
                                    color: white;
                                    border-radius: 6px;
                                }
                            </style>
                            <!-- <button> registration css -->
                            </header>



                            <div class="container mt-4" style="width:75%;float:right; background-color:#fff;" >
                                <div class="card mb-4" style="background-color: transparent;border:none;box-shadow:none;">
                                    <div class="card-body" >

                                        <!-- Grid row -->

                                        <div class="row">

                                            <!-- Grid column -->

                                            <div class="col-md-12">

                                                <h1 class="pt-3 pb-4 text-center font-bold font-up">
                                                    Concession PWD`S CASES
                                                </h1>

                                            </div>
                                            <div class="col-md-12 mt-8">
                                                <div class="row ">
                                                    <div class="col-md-3">
                                                        <div class="grid-item">
                                                            <div class="card rounded  m-0 p-0 intellect">
                                                                <div class="d-flex justify-content-center mt-2">
                                                                    <img class="card-image-top" width="35%"
                                                                        height="75px;"
                                                                        src="images\3.png"
                                                                        alt="">
                                                                </div>
                                                                <p
                                                                    class="card-title d-flex justify-content-center mt-3 fontsize">
                                                                    Total</p>
                                                                <a href="{{ route('concessionservices', ['type' => 'total']) }}"
                                                                    target="_blank">
                                                                    <p class="card-title d-flex justify-content-center badge badge-light margin-left-badge"
                                                                        style="background-color: #0e3e66;width:50%;color:white;">
                                                                        {{ $concession[0]->total }}
                                                                    </p>
                                                                </a>

                                                               
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="grid-item">
                                                            <div class="card rounded  m-0 p-0 intellect">
                                                                <div class="d-flex justify-content-center mt-2">
                                                                    <img class="card-image-top"
                                                                        src="images\services.png"
                                                                        alt="">
                                                                </div>
                                                                <p
                                                                    class="card-title d-flex justify-content-center mt-3 fontsize">
                                                                    DRTC</p>
                                                                <a href="{{ route('concessionservices', ['type' => 'drtc']) }}"
                                                                    target="_blank">
                                                                    <p class="card-title d-flex justify-content-center badge badge-light margin-left-badge"
                                                                        style="background-color: #0e3e66;width:50%;color:white;">
                                                                        {{ $concession[0]->drtc }}
                                                                    </p>
                                                                </a>

                                                              
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="grid-item">
                                                            <div class="card rounded  m-0 p-0 intellect">
                                                                <div class="d-flex justify-content-center mt-2">
                                                                    <img class="card-image-top" width="40%"
                                                                        height="72px;"
                                                                        src="images\pspa.png"
                                                                        alt="">
                                                                </div>
                                                                <p
                                                                    class="card-title d-flex justify-content-center mt-3 fontsize">
                                                                    PSPA</p>
                                                                <a href="{{ route('concessionservices', ['type' => 'pspa']) }}"
                                                                    target="_blank">
                                                                    <p class="card-title d-flex justify-content-center badge badge-light margin-left-badge"
                                                                        style="background-color: #0e3e66;width:50%;color:white;">
                                                                        {{ $concession[0]->pspa }}
                                                                    </p>
                                                                </a>

                                                               
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="grid-item">
                                                            <div class="card rounded m-0 p-0 intellect">
                                                                <div class="d-flex justify-content-center mt-2">
                                                                    <img class="card-image-top" width="40%"
                                                                        height="72px;"
                                                                        src="images\bisp.png"
                                                                        alt="">
                                                                </div>
                                                                <p
                                                                    class="card-title d-flex justify-content-center mt-3 fontsize">
                                                                    BISP</p>
                                                                <a href="{{ route('concessionservices', ['type' => 'bisp']) }}"
                                                                    target="_blank">
                                                                    <p class="card-title d-flex justify-content-center badge badge-light margin-left-badge"
                                                                        style="background-color: #0e3e66;width:50%;color:white;">
                                                                        {{ $concession[0]->bisp }}
                                                                    </p>
                                                                </a>

                                                               
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="grid-item">
                                                            <div class="card rounded  m-0 p-0 intellect">
                                                                <div class="d-flex justify-content-center mt-2">
                                                                    <img class="card-image-top" width="40%"
                                                                        height="72px;"
                                                                        src="images\zakat.png"
                                                                        alt="">
                                                                </div>
                                                                <p
                                                                    class="card-title d-flex justify-content-center mt-3 fontsize">
                                                                    Zakat</p>
                                                                <a href="{{ route('concessionservices', ['type' => 'zakat']) }}"
                                                                    target="_blank">
                                                                    <p class="card-title d-flex justify-content-center badge badge-light margin-left-badge"
                                                                        style="background-color: #0e3e66;width:50%;color:white;">
                                                                        {{ $concession[0]->zakat }}
                                                                    </p>
                                                                </a>

                                                               
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="grid-item">
                                                            <div class="card rounded  m-0 p-0 intellect">
                                                                <div class="d-flex justify-content-center mt-2">
                                                                    <img class="card-image-top" width="40%"
                                                                        height="72px;"
                                                                        src="images\2918116.png"
                                                                        alt="">
                                                                </div>
                                                                <p
                                                                    class="card-title d-flex justify-content-center mt-3 fontsize">
                                                                    Bait-UL-Maal</p>
                                                                <a href="{{ route('concessionservices', ['type' => 'bm']) }}"
                                                                    target="_blank">
                                                                    <p class="card-title d-flex justify-content-center badge badge-light margin-left-badge"
                                                                        style="background-color: #0e3e66;width:50%;color:white;">
                                                                        {{ $concession[0]->bm }}
                                                                    </p>
                                                                </a>

                                                               
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                            <!-- Grid column -->

                                        </div>

                                        {{-- <!-- Grid row -->
                                        <div class="dx-viewport demo-container">
                                            <div class="table-responsive p-0 m-4" id="gridContainer">
                                            </div>
                                        </div> --}}


                                    </div>

                                </div>
                                </p>
                                &nbsp;
                            </div>
                            <script src="https://code.jquery.com/qunit/qunit-2.16.0.js"></script>
                            <script src="https://code.jquery.com/jquery-3.6.0.min.js"
                                integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>

                            <script>
                                window.onresize = function() {
                                    window.location.reload()
                                }
                            </script>
                            <style>
                                .bullet {
                                    background-color: #cfdaf5;
                                }

                                .profileImage {
                                    max-width: 70px;
                                    height: auto;
                                    display: block;
                                    margin-left: auto;
                                    margin-right: auto;
                                }
                            </style>
                           
                        @endsection
                   
