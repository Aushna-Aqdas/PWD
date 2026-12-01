{{-- @extends('design.master') --}}
@extends('frontside.layouts.app')

@section('content')
    <link rel='stylesheet' href='https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css'>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.0.3/css/font-awesome.css'>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <script>
        var urlAssets = 'https://bm.punjab.gov.pk/uploads';
    </script>
    <style>
        /* body {
                                font-family: Jameel Noori Nastaleeq Regular;
                            } */

        .required:after {
            content: "*";
            color: red;
        }

        /* profile image */

        img {
            max-width: 180px;
        }

        input[type=file] {
            padding: 10px;
            background: #2d2d2d;
        }

        /* Prgress Bar */
        * {
            margin: 0;
            padding: 0
        }

        html {
            height: 100%
        }

        p {
            color: grey
        }

        #heading {
            text-transform: uppercase;
            color: #673AB7;
            font-weight: 700;
            letter-spacing: 1px;
        }

        #msform {
            text-align: center;
            position: relative;
            margin-top: 20px;
        }

        #msform fieldset {
            background: white;
            border: 0 none;
            border-radius: 0.5rem;
            box-sizing: border-box;
            width: 100%;
            margin: 0;
            padding-bottom: 20px;
            position: relative
        }

        .form-card {
            text-align: right
        }

        #msform fieldset:not(:first-of-type) {
            display: none
        }

        #msform input,
        #msform textarea {
            padding: 8px 15px 8px 15px;
            border: 1px solid #ccc;
            border-radius: 0px;
            margin-bottom: 25px;
            margin-top: 2px;
            width: 100%;
            box-sizing: border-box;
            font-family: montserrat;
            color: #2C3E50;
            background-color: #ECEFF1;
            font-size: 16px;
            letter-spacing: 1px
        }

        #msform input:focus,
        #msform textarea:focus {
            -moz-box-shadow: none !important;
            -webkit-box-shadow: none !important;
            box-shadow: none !important;
            border: 1px solid #673AB7;
            outline-width: 0
        }

        #msform .action-button {
            width: 100px;
            /*   background: #673AB7;*/
            background: #588739;
            font-weight: bold;
            color: white;
            border: 0 none;
            border-radius: 0px;
            cursor: pointer;
            padding: 10px 5px;
            margin: 10px 0px 10px 5px;
            float: right
        }

        #msform .action-button:hover,
        #msform .action-button:focus {
            /* background-color: #311B92*/
            background-color: #1B5400
        }

        #msform .action-button-previous {
            width: 100px;
            background: #616161;
            font-weight: bold;
            color: white;
            border: 0 none;
            border-radius: 0px;
            cursor: pointer;
            padding: 10px 5px;
            margin: 10px 5px 10px 0px;
            float: right
        }

        #msform .action-button-previous:hover,
        #msform .action-button-previous:focus {
            background-color: #000000
        }

        .card {
            z-index: 0;
            border: none;
            position: relative;
            /* width:50rem; */
        }

        .fs-title {
            font-size: 25px;
            color: #673AB7;
            margin-bottom: 15px;
            font-weight: normal;
            text-align: right
        }

        .purple-text {
            color: #673AB7;
            font-weight: normal
        }

        .steps {
            font-size: 25px;
            color: gray;
            margin-bottom: 10px;
            font-weight: normal;
            text-align: right
        }

        .fieldlabels {
            color: gray;
            text-align: left
        }

        #progressbar {
            margin-bottom: 30px;
            overflow: hidden;
            color: lightgrey
        }

        #progressbar .active {
            color: #673AB7
        }

        #progressbar li {
            list-style-type: none;
            font-size: 15px;
            width: 20%;
            float: left;
            position: relative;
            font-weight: 400
        }

        #progressbar #account:before {
            font-family: FontAwesome;
            content: "\f13e"
        }

        #progressbar #personal:before {
            font-family: FontAwesome;
            content: "\f007"
        }

        #progressbar #relative:before {
            font-family: FontAwesome;
            content: "\f007"
        }

        #progressbar #application:before {
            font-family: FontAwesome;
            content: "\f007"
        }

        #progressbar #confirm:before {
            font-family: FontAwesome;
            content: "\f00c"
        }

        #progressbar li:before {
            width: 50px;
            height: 50px;
            line-height: 45px;
            display: block;
            font-size: 20px;
            color: #ffffff;
            background: lightgray;
            border-radius: 50%;
            margin: 0 auto 10px auto;
            padding: 2px
        }

        #progressbar li:after {
            content: '';
            width: 100%;
            height: 2px;
            background: lightgray;
            position: absolute;
            left: 0;
            top: 25px;
            z-index: -1
        }

        #progressbar li.active:before,
        #progressbar li.active:after {
            /* background: #673AB7 */

            background: #588739
        }

        .progress {
            height: 20px
        }

        .progress-bar {
            background-color: #588739;

        }

        .fit-image {
            width: 100%;
            object-fit: cover
        }

        #mySelect option.multiple {
            font-size: 20px;
        }

        @media only screen and (max-width: 425px) {
            .card {
                margin: 0 20px !important;
            }
        }

        @media only screen and (max-width: 576px) {
            .card {
                margin: 0 20px !important;
            }
        }

        .showSpanner {
            visibility: visible !important;
        }

        .hideSpanner {
            visibility: hidden !important;
        }

        .spanner {
            position: fixed;
            top: 50%;
            left: 0;
            background: #2a2a2a55;
            width: 100%;
            display: block;
            text-align: center;
            height: 300px;
            color: #ffffff;
            transform: translateY(-50%);
            z-index: 10000;
            visibility: hidden;
            opacity: 0;
            -webkit-transition: all 0.3s;
            -moz-transition: all 0.3s;
            transition: all 0.3s;
        }

        .spanner p {
            color: blue;
            /*color: #588739;*/
            padding-top: 100px;
        }

        .spanner.showSpanner {
            opacity: 1
        }

    </style>

    <!-- partial:index.partial.html -->
    <div class="container-fluid" style="font-family: Jameel Noori Nastaleeq Regular;">
  
       
        <div class="row justify-content-center">
            <div class="col-xs-2 col-sm-2 col-md-2 text-center p-0 mt-3 mb-2"></div>
            <div class="col-xs-8 col-sm-8 col-md-8 text-center p-0 mt-3 mb-2">
                @if(isset($status))
                <div class="row">
                    <div class="col">
                        <div class="alert alert-block" style="background:#1b540096;color:white;">
                            <button type="button" class="close" data-dismiss="alert"></button>
                            <strong>{{ $status }}</strong>
                        </div>
                    </div>
    
                </div>
            @endif
            @if(isset($bmstatus))
            <div class="row">
                <div class="col">
                    <div class="alert alert-block" style="background:#1b540096;color:white;">
                        <button type="button" class="close" data-dismiss="alert"></button>
                            <strong>{{ $bmstatus }}</strong>
                    </div>
                </div>
               
            </div>
            @endif
                 @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif
@if(session('status'))
    <div class="alert alert-danger">
        {{ session('status') }}
    </div>
@endif
                <div class="card px-0 pt-4 pb-0 mt-3 mb-3" style="border-radius:10px; border-style:none;">
                    <h2 id="heading" style="color:#000000">رجسٹریشن فارم</h2>
                    <p style="color:#000000">تمام فیلڈ کو بھریں اور اگلے مرحلے پر جائیں۔
                    </p>
                    <form id="msform" action="/serviceprovider/regsave" method="POST" enctype="multipart/form-data"
                          style="margin:25px;">
                        @csrf
                        <?php
                        //                        if (isset($_COOKIE['name'])) {
                        //                            $name = $_COOKIE['name'];
                        //                        } else
                        if (isset($temp['category'])) {
                            $name = $temp['category'];
//                            $tempData = $temp;
                        } elseif (isset($_COOKIE['name'])) {
                                                   $name = $_COOKIE['name'];
                                               
                        }else {
                            $name = '';
                        }
                        ?>
                            <!-- progressbar -->
                        <ul id="progressbar">
                            <li id="confirm" style="color:#000000"><strong>جمع</strong></li>
                            <li
                                {{--                                class="active"--}}
                                id="application" style="color:#000000"><strong>درخواست</strong></li>
                            <li id="relative" style="color:#000000"><strong>خاندان کی تفصیل</strong></li>
                            <li id="personal" style="color:#000000"><strong>ذاتی معلومات</strong></li>
                            <li
                                class="active"
                                id="account" style="color:#000000"><strong>کوئی ایک قسم منتخب
                                    کریں</strong>
                            </li>
                        </ul>
                        <div class="progress" style=" direction: rtl;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar"
                                 aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <br> <!-- fieldsets -->
                        
                        <script></script>
                        <fieldset style="display:none;">
                            <div class="form-card">
                                <div class="row">
                                    <div class="col-7">
                                        <h2 class="fs-title" style="text-align:left;color:black;">Submit:</h2>
                                    </div>
                                    <div class="col-5">
                                        <h2 class="steps" style="color:#1B5400;">Step 5 - 5</h2>
                                    </div>
                                </div>
                                <br><br>
                                <!-- <h2 class="purple-text text-center"><strong>!کامیابی</strong></h2>  -->
                                <br>
                                <div id="displayData"></div>
                                <div class="row justify-content-center" style="padding-top: 10px;">
                                    <button type="submit" class="btn btn-primary" style="float: centre;"><b>Submit
                                            Application</b></button>
                                    <button type="button" class="btn btn-warning"
                                            style="float: centre; margin-left: 10px;" name="previous"
                                            onclick="reloadPage()"><b>Edit</b></button>
                                </div>
                            </div>
                            <br><br>
                            <div class="row justify-content-center">
                                <div class="col-7 text-center">
                                    <h5 class="purple-text text-center" style="color:black;">درخواست جمع کرانے سے پہلے آپ کی طرف سے دی گئی معلومات کی دوبارہ جانچ پڑتال کریں اور جمع کرانے کے بٹن پر کلک کریں
                                    </h5>
                                </div>
                            </div>
                        </fieldset>
                        <fieldset style="display: none;">
                            <div class="form-card">
                                <div class="row">
                                    <div class="col-5">
                                        <h2 class="steps" style="text-align:left;color:#1B5400;">Step 4 - 5</h2>
                                    </div>
                                    <?php if ($name == '2') {
                                    ?>
                                    <div class="col-7">
                                        <h2 class="fs-title" style="color:black;">شادی کے لیے عطیہ</h2>
                                    </div>
                                    <div class="container" style="">
                                        {{-- <form action="/margsave" method="post" enctype="multipart/form-data">
                    @csrf  --}}
                                        <input type="hidden" id="regform_id" name="regform_id" value="">

                                        <!-- <h2 style="color:blue; text-align:center"><u>Marraiage FORM</u></h2> -->
                                        <!-----------------------------------------1. Marriage FORM------------------------------------------------------------------------------------>
                                        <br>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <strong><label class="" for="sourceofincome">درخواست دہندگان کی
                                                            آمدنی
                                                            کا ذریعہ</label></strong>
                                                    <input type="text" class="form-control" id="sourceofincome"
                                                           name="sourceofincome" placeholder=""
                                                           @if(isset($tempmarriage['sourceofincome']) and $tempmarriage['sourceofincome'] != null)
                                                               value="{{ $tempmarriage['sourceofincome'] }}"
                                                        @endif
                                                    >
                                                </div>
                                            </div>
                                        </div>
                                              <!-- new field added -->
                                              <div class="row">
                                                <div class="col-md-6"></div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <strong><label class="" for="fgcnicnumber">دلہن کے والد/ سرپرست کا شناختی کارڈ نمبر</label></strong>
                                                        <input type="number" class="form-control" id="fgcnicnumber" name="fgcnicnumber" placeholder=""
                                                               @if(isset($tempmarriage['fgcnicnumber']) and $tempmarriage['fgcnicnumber'] != null)
                                                               value="{{ $tempmarriage['fgcnicnumber'] }}"
                                                               @endif
                                                               min="0" step="1" oninput="validity.valid||(value='');">
                                                        
                                                    </div>
                                                </div>
                                            </div>
                                            
                                        <strong> <label class="required"><u>دلہن کی معلومات</u>
                                            </label></strong>
                                        <div class="row">
                                           
                                           

                                          
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label class="required"
                                                                       for="brideage">عمر</label></strong>
                                                        <input type="number" class="form-control" id="shbrideage"
                                                               name="brideage" placeholder=""
                                                               @if(isset($tempmarriage['brideage']) and $tempmarriage['brideage'] != null)
                                                                   value="{{ $tempmarriage['brideage'] }}"
                                                            @endif
                                                        >
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label class="required" for="bridename">پورا
                                                                نام</label></strong>
                                                        <input type="text" class="form-control" id="bridename"
                                                               name="bridename" placeholder=""
                                                               @if(isset($tempmarriage['bridename']) and $tempmarriage['bridename'] != null)
                                                                   value="{{ $tempmarriage['bridename'] }}"
                                                            @endif
                                                        >
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label class="required" for="bridecnic">شناختی کارڈ
                                                                نمبر</label></strong>
                                                        <input type="text" class="form-control" id="bridecnic"
                                                               name="bridecnic" placeholder=""
                                                               @if(isset($tempmarriage['bridecnic']) and $tempmarriage['bridecnic'] != null)
                                                                   value="{{ $tempmarriage['bridecnic'] }}"
                                                            @endif
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <label class="required"><b><u>دولہا کی معلومات:</u></b>
                                        </label>
                                        <div class="row">
                                           
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label class="required" for="groomfathername">والد کا
                                                                نام</label></strong>
                                                        <input type="text" class="form-control" id="groomfathername"
                                                               name="groomfathername" placeholder=""
                                                               @if(isset($tempmarriage['groomfathername']) and $tempmarriage['groomfathername'] != null)
                                                                   value="{{ $tempmarriage['groomfathername'] }}"
                                                            @endif
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label class="required" for="groomname">دولہا کا
                                                                نام</label></strong>
                                                        <input type="text" class="form-control" id="groomname"
                                                               name="groomname" placeholder=""
                                                               @if(isset($tempmarriage['groomname']) and $tempmarriage['groomname'] != null)
                                                                   value="{{ $tempmarriage['groomname'] }}"
                                                            @endif
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label class="required" for="groomcnic">شناختی کارڈ
                                                                نمبر</label></strong>
                                                        <input type="text" class="form-control" id="groomcnic"
                                                               name="groomcnic" placeholder=""
                                                               @if(isset($tempmarriage['groomcnic']) and $tempmarriage['groomcnic'] != null)
                                                                   value="{{ $tempmarriage['groomcnic'] }}"
                                                            @endif
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label class="required" for="groomaddress">موجودہ
                                                                پتہ</label></strong>
                                                        <input type="text" class="form-control" id="groomaddress"
                                                               name="groomaddress" placeholder=""
                                                               @if(isset($tempmarriage['groomaddress']) and $tempmarriage['groomaddress'] != null)
                                                                   value="{{ $tempmarriage['groomaddress'] }}"
                                                            @endif
                                                        >
                                                        @error('groomaddress')
                                                        <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label class="required" for="income">ماہانہ
                                                                آمدنی</label></strong>
                                                        <!-- <input type="text" class="form-control" id="parentincome" name="parentincome" placeholder="Enter Address"> -->
                                                        <select name="income" class="form-control" id="income"
                                                                placeholder="Select Income Range">
                                                            <option disabled selected value style="text-align: right;">
                                                                واحد
                                                                آپشن منتخب کریں
                                                            </option>
                                                            <option {{ (isset($tempmarriage['income'])and $tempmarriage['income'] === '0-20k' )? " selected" : "" }}>
                                                                0-20k
                                                            </option>
                                                            <option {{ (isset($tempmarriage['income'])and $tempmarriage['income'] === '21k-40k' )? " selected" : "" }}>
                                                                21k-40k
                                                            </option>
                                                            <option {{ (isset($tempmarriage['income'])and $tempmarriage['income'] === '41k-60k' )? " selected" : "" }}>
                                                                41k-60k
                                                            </option>
                                                            <option {{ (isset($tempmarriage['income'])and $tempmarriage['income'] === '61k and above' )? " selected" : "" }}>
                                                                61k and above
                                                            </option>
                                                        </select>
                                                        @error('parentincome')
                                                        <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <strong><label class="required" for="margdate">شادی کی
                                                            تاریخ</label></strong>
                                                    <input type="date" class="form-control" id="margdate"
                                                           name="margdate" placeholder=""
                                                           @if(isset($tempmarriage['margdate']) and $tempmarriage['margdate'] != null)
                                                               value="{{ $tempmarriage['margdate'] }}"
                                                        @endif
                                                    >
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">

                                        <div class="col-md-4">
                                                <div class="form-group">
                                                    <strong><label for="regaddress" style="display:none;"
                                                                   id="mregaddress">رجسٹرار کا
                                                            پتہ</label></strong>
                                                    <input type="text" class="form-control" id="regaddress"
                                                           name="regaddress" placeholder="" style="display:none"
                                                           @if(isset($tempmarriage['regaddress']) and $tempmarriage['regaddress'] != null)
                                                               value="{{ $tempmarriage['regaddress'] }}"
                                                        @endif>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <strong><label class="" for="regname" id="mregname"
                                                                   style="display:none;">رجسٹرار کا
                                                            نام</label></strong>
                                                    <input type="text" class="form-control" id="regname"
                                                           name="regname" placeholder="" style="display:none"
                                                           @if(isset($tempmarriage['regname']) and $tempmarriage['regname'] != null)
                                                               value="{{ $tempmarriage['regname'] }}"
                                                        @endif>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <strong><label for="adate" id="amdate" style="display:none;">نکاح کی
                                                            تاریخ</label></strong>
                                                    <input type="date" class="form-control" id="adate"
                                                           onchange="checkdat()"
                                                           name="adate" placeholder="" style="display:none"
                                                           @if(isset($tempmarriage['adate']) and $tempmarriage['adate'] != null)
                                                               value="{{ $tempmarriage['adate'] }}"
                                                        @endif>
                                                </div>
                                            </div>
                                        </div>
                                        <input type="hidden" id="nikahnamap" name="nikahnamap" value="">
                                        @if(isset($tempmarriage['nikahnama']) and $tempmarriage['nikahnama'] != null)
                                        <input type="hidden" id="nikahnamap" name="nikahnamap" value="{{$tempmarriage['nikahnama']}}">
                                        @endif
                                        <div class="row">
                                            <div class="col-md-6">
                                                <img id="imgnikahnama"
                                                     @if(isset($tempmarriage['nikahnama']) and $tempmarriage['nikahnama'] != null)
                                                            src="https://bm.punjab.gov.pk/uploads/profileimage/{{ $tempmarriage['nikahnama'] }}"
                                                     @endif
                                                     width="50px" alt=""/>
                                                <input type="file" id="nikahnama" name="nikahnama" accept="image/jpeg, image/jpg, image/png"
                                                       style="display:none" onchange="validateFile(this)">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="nikahnama" id="mnikahnama" name="mnikahnama"
                                                       style="display:none;"><b> نکاح نامہ اپ لوڈ کریں</b></label>
                                            </div>
                                        </div>
                                        <b style="line-height:2em;"><u> مطلوبہ دستاویزات</u></b><br>
                                        <!---------------------------------->
                                        <input type="hidden" id="bridecnicfrontp" name="bridecnicfrontp" value="">
                                        @if(isset($tempmarriage['bridecnicfront']) and $tempmarriage['bridecnicfront'] != null)
                                        <input type="hidden" id="bridecnicfrontp" name="bridecnicfrontp" value="{{$tempmarriage['bridecnicfront']}}">
                                        @endif

                                        <div class="row" style="line-height:2em;">
                                            <div class="col-md-6">
                                                <img id="imgbridecnicfront"
                                                     @if(isset($tempmarriage['bridecnicfront']) and $tempmarriage['bridecnicfront'] != null)
                                                         src="https://bm.punjab.gov.pk/uploads/bridecnic/{{ $tempmarriage['bridecnicfront'] }}"
                                                         
                                                     @endif

                                                     width="50px" alt=""/>
                                                <input type="file" id="bridecnicfront" name="bridecnicfront" accept="image/jpeg, image/jpg, image/png"
                                                       onchange="validateFile(this)">
                                            </div>
                                            <div class="col-md-6">
                                                <strong><label class="required" for="bridecnicfront"
                                                               style="text-align: right;">دلہن کے شناختی کارڈ سامنے سے
                                                        تصویر
                                                    </label></strong>
                                            </div>
                                        </div>
                                        <!---------------------------------->
                                        <input type="hidden" id="bridecnicbackp" name="bridecnicbackp" value="">
                                        @if(isset($tempmarriage['bridecnicback']) and $tempmarriage['bridecnicback'] != null)
                                        <input type="hidden" id="bridecnicbackp" name="bridecnicbackp" value="{{$tempmarriage['bridecnicback']}}">
                                        @endif

                                        <div class="row" style="line-height:2em;">
                                            <div class="col-md-6">
                                                <img id="imgbridecnicback"
                                                     @if(isset($tempmarriage['bridecnicback']) and $tempmarriage['bridecnicback'] != null)
                                                         src="https://bm.punjab.gov.pk/uploads/bridecnic/{{ $tempmarriage['bridecnicback'] }}"

                                                     @endif
                                                     width="50px" alt=""/>
                                                <input type="file" id="bridecnicback" name="bridecnicback" accept="image/jpeg, image/jpg, image/png"
                                                     onchange="validateFile(this)">
                                            </div>
                                            <div class="col-md-6">
                                                <strong><label for="bridecnicback" class="required"
                                                               style="text-align: right;">دلہن کے
                                                        شناختی کارڈ کی پچھلی جانب سے
                                                        تصویر </label></strong>
                                            </div>
                                        </div>
                                        <!---------------------------------->
                                        <input type="hidden" id="groomcnicfrontp" name="groomcnicfrontp" value="">
                                        @if(isset($tempmarriage['groomcnicfront']) and $tempmarriage['groomcnicfront'] != null)
                                        <input type="hidden" id="groomcnicfrontp" name="groomcnicfrontp" value="{{$tempmarriage['groomcnicfront']}}">
                                        @endif

                                        <div class="row" style="line-height:2em;">
                                            <div class="col-md-6">
                                                <img id="imggroomcnicfront"
                                                     @if(isset($tempmarriage['groomcnicfront']) and $tempmarriage['groomcnicfront'] != null)
                                                         src="https://bm.punjab.gov.pk/uploads/groomcnic/{{ $tempmarriage['groomcnicfront'] }}"
                                                         
                                                     @endif
                                                     width="50px" alt=""/>
                                                <input type="file" id="groomcnicfront" name="groomcnicfront" accept="image/jpeg, image/jpg, image/png"
                                                     onchange="validateFile(this)">
                                            </div>
                                            <div class="col-md-6">
                                                <strong><label class="required" for="groomcnicfront"
                                                               style="text-align: right;">دولہے کے شناختی کارڈ سامنے سے
                                                        تصویر
                                                    </label></strong>
                                            </div>
                                        </div>
                                        <!---------------------------------->
                                        @if(isset($tempmarriage['groomcnicback']) and $tempmarriage['groomcnicback'] != null)
                                        <input type="hidden" id="groomcnicbackp" name="groomcnicbackp" value="{{$tempmarriage['groomcnicback']}}">
                                        @endif

                                        <div class="row" style="line-height:2em;">
                                            <div class="col-md-6">
                                                <img id="imggroomcnicback"
                                                     @if(isset($tempmarriage['groomcnicback']) and $tempmarriage['groomcnicback'] != null)
                                                         src="https://bm.punjab.gov.pk/uploads/groomcnic/{{ $tempmarriage['groomcnicback'] }}"
                                                     @endif
                                                     width="50px" alt=""/>
                                                <input type="file" id="groomcnicback" name="groomcnicback" accept="image/jpeg, image/jpg, image/png"
                                                     onchange="validateFile(this)">
                                            </div>
                                            <div class="col-md-6">
                                                <strong><label for="groomcnicback" class="required"
                                                               style="text-align: right;">دولہے کے
                                                        شناختی کارڈ
                                                        کی پچھلی جانب سے تصویر </label></strong>
                                            </div>
                                        </div>


                                        @if(isset($tempmarriage['weddingcard']) and $tempmarriage['weddingcard'] != null)
                                        <input type="hidden" id="weddingcardp" name="weddingcardp" value="{{$tempmarriage['weddingcard']}}">
                                        @endif

                                        <div class="row" style="line-height:2em;">
                                            <div class="col-md-6">
                                                <img id="imgweddingcard"
                                                     @if(isset($tempmarriage['weddingcard']) and $tempmarriage['weddingcard'] != null)
                                                         src="https://bm.punjab.gov.pk/uploads/groomcnic/{{ $tempmarriage['weddingcard'] }}"
                                                     @endif
                                                     width="50px" alt=""/>
                                                <input type="file" id="weddingcard" name="weddingcard" accept="image/jpeg, image/jpg, image/png"
                                                     onchange="validateFile(this)">
                                            </div>
                                            <div class="col-md-6">
                                                <strong><label for="weddingcard" class="required"
                                                               style="text-align: right;">شادی کارڈ کی تصویر</label></strong>
                                            </div>
                                        </div>
                                        <!---------------------------------->
                                        <!-- <button type="submit" class="btn btn-primary" style="margin-top:20px; margin-bottom:20px;">Submit</button> -->
                                        {{-- </form>  --}}
                                    </div>
                                    <?php } elseif ($name == '3') {
                                    ?>
                                    <div class="col-7">
                                        <h2 class="fs-title" style="color:black;">طبی علاج معالجہ</h2>
                                    </div>
                                    <div class="container" style="">
                                        {{-- <form action="/medsave" method="post" enctype="multipart/form-data">
                                                    @csrf --}}
                                        <input type="hidden" id="regform_id" name="regform_id" value="">
                                        <!-- <h2 style="color:blue; text-align:center"><u></u></h2> -->
                                        <!---------------------------------------------------MEDICAL FORM-------------------------------------------------------------------------------------->
                                        <!-- <strong> <label class = "required"style="color:blue;"><u>Select category:</u> </label></strong> -->
                                        <strong> <label class="required my-3" style="color:black;"><u>مریض کی
                                                    معلومات</u>
                                            </label></strong>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div id="radioButtons">
                                                    <label class="ml-3" for="residence"><b>رہائش گاہ</b></label><br>
                                                    <div class="form-check form-check-inline"
                                                         style="margin-left:30px; line-height: 0.5;">
                                                        <input onchange="yesnoCheck(this);" class="form-check-input"
                                                               name="residence" type="radio" id="residencez"
                                                               value="own" {{ (isset($tempmedical['residence'])and $tempmedical['residence'] === 'own' )? " checked" : "" }}>
                                                        <label class="form-check-label" for="residence"
                                                               style="margin-bottom: 25px;">ذاتی گھر</label><br>
                                                    </div>
                                                    <div class="form-check form-check-inline"
                                                         style="margin-left:30px; line-height: 0.5;">
                                                        <input onchange="yesnoCheck(this);" class="form-check-input"
                                                               name="residence" type="radio" id="residencek"
                                                               value="rent" {{ (isset($tempmedical['residence'])and $tempmedical['residence'] === 'rent' )? " checked" : "" }}>
                                                        <label class="form-check-label" for="residence"
                                                               style="margin-bottom: 25px;">کرایہ</label><br>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label for="houserent" id="house" style="display:none;">اگر
                                                                کرایہ دار ہیں تو کتنا
                                                                کرایہ ادا
                                                                کررہے ہیں</label></strong>
                                                        <input type="number" class="form-control" id="houserent"
                                                               name="houserent" style="display:none" placeholder=""
                                                               @if(isset($tempmedical['houserent']) and $tempmedical['houserent'] != null)
                                                                   value="{{ $tempmedical['houserent'] }}"
                                                            @endif
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label style="" class="required"
                                                                       for="disease">بیماری کی
                                                                قسم</label></strong>
                                                        <input type="text" class="form-control" id="disease"
                                                               name="disease" placeholder=""
                                                               @if(isset($tempmedical['disease']) and $tempmedical['disease'] != null)
                                                                   value="{{ $tempmedical['disease'] }}"
                                                            @endif
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label style="" class="required"
                                                                       for="treatmentfrom">کہاں سے علاج
                                                                کروا رہے ہیں</label></strong>
                                                        <input type="text" class="form-control" id="treatmentfrom"
                                                               name="treatmentfrom" placeholder=""
                                                               @if(isset($tempmedical['treatmentfrom']) and $tempmedical['treatmentfrom'] != null)
                                                                   value="{{ $tempmedical['treatmentfrom'] }}"
                                                            @endif
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label style="" class="required"
                                                                       for="treatmentexpense">آپ کے علاج
                                                                کے اخراجات</label></strong>
                                                        <input type="number" class="form-control" id="treatmentexpense"
                                                               name="treatmentexpense" placeholder=""
                                                               @if(isset($tempmedical['treatmentexpense']) and $tempmedical['treatmentexpense'] != null)
                                                                   value="{{ $tempmedical['treatmentexpense'] }}"
                                                            @endif
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label style="" class="required"
                                                                       for="expensedetail">اگر آپ بے
                                                                روزگار ہیں تو آپ کے اخراجات کی تفصیل
                                                            </label></strong>
                                                        <input type="text" class="form-control" id="expensedetail"
                                                               name="expensedetail" placeholder=""
                                                               @if(isset($tempmedical['expensedetail']) and $tempmedical['expensedetail'] != null)
                                                                   value="{{ $tempmedical['expensedetail'] }}"
                                                            @endif
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <label style="color:black;"><b>مریض یتیم یا بے ہوش ہونے کی صورت
                                                میں</b> </label>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label style="" for="cnic">شناختی کارڈ
                                                                نمبر</label></strong>
                                                        <input type="text" class="form-control" id="concnic"
                                                               name="concnic" placeholder=""
                                                               @if(isset($tempmedical['cnic']) and $tempmedical['cnic'] != null)
                                                                   value="{{ $tempmedical['cnic'] }}"
                                                            @endif
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label for="fname">والد کا
                                                                نام</label></strong>
                                                        <input type="text" class="form-control" id="fname"
                                                               name="fname" placeholder=""
                                                               @if(isset($tempmedical['fname']) and $tempmedical['fname'] != null)
                                                                   value="{{ $tempmedical['fname'] }}"
                                                            @endif
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label for="name" style="">نام</label></strong>
                                                        <input type="text" class="form-control" id="name"
                                                               name="name" placeholder=""
                                                               @if(isset($tempmedical['name']) and $tempmedical['name'] != null)
                                                                   value="{{ $tempmedical['name'] }}"
                                                            @endif
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label for="address">موجودہ
                                                                پتہ</label></strong>
                                                        <input type="text" class="form-control" id="conaddress"
                                                               name="conaddress" placeholder=""
                                                               @if(isset($tempmedical['address']) and $tempmedical['address'] != null)
                                                                   value="{{ $tempmedical['address'] }}"
                                                            @endif
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label style="" for="paddress">مستقل پتہ
                                                            </label></strong>
                                                        <input type="text" class="form-control" id="conpaddress"
                                                               name="conpaddress" placeholder=""
                                                               @if(isset($tempmedical['paddress']) and $tempmedical['paddress'] != null)
                                                                   value="{{ $tempmedical['paddress'] }}"
                                                            @endif
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                            </div>
                                            <div class="col-md-4">
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label style="" for="relation">مریض کے ساتھ
                                                                رشتہ</label></strong>
                                                        <select name="relation" class="form-control" id="relation"
                                                                placeholder="">
                                                            <option disabled selected value style="text-align: right;">
                                                                واحد
                                                                آپشن منتخب کریں
                                                            </option>
                                                            <option {{ (isset($tempmedical['relation'])and $tempmedical['relation'] === 'Mother' )? " selected" : "" }}>
                                                                Mother
                                                            </option>
                                                            <option {{ (isset($tempmedical['relation'])and $tempmedical['relation'] === 'Father' )? " selected" : "" }}>
                                                                Father
                                                            </option>
                                                            <option {{ (isset($tempmedical['relation'])and $tempmedical['relation'] === 'Husband/wife' )? " selected" : "" }}>
                                                                Husband/wife
                                                            </option>
                                                            <option {{ (isset($tempmedical['relation'])and $tempmedical['relation'] === 'Son' )? " selected" : "" }}>
                                                                Son
                                                            </option>
                                                            <option {{ (isset($tempmedical['relation'])and $tempmedical['relation'] === 'Daughter' )? " selected" : "" }}>
                                                                Daughter
                                                            </option>
                                                            <option {{ (isset($tempmedical['relation'])and $tempmedical['relation'] === 'Sister' )? " selected" : "" }}>
                                                                Sister
                                                            </option>
                                                            <option {{ (isset($tempmedical['relation'])and $tempmedical['relation'] === 'Brother' )? " selected" : "" }}>
                                                                Brother
                                                            </option>
                                                            <option {{ (isset($tempmedical['relation'])and $tempmedical['relation'] === 'Close Relative' )? " selected" : "" }}>
                                                                Close Relative
                                                            </option>
                                                            <option {{ (isset($tempmedical['relation'])and $tempmedical['relation'] === 'Friend' )? " selected" : "" }}>
                                                                Friend
                                                            </option>
                                                            <option {{ (isset($tempmedical['relation'])and $tempmedical['relation'] === 'Gaurdian' )? " selected" : "" }}>
                                                                Gaurdian
                                                            </option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <b style=" line-height:2em;"><u> دستاویزات اپ لوڈ کریں</u></b><br>
                                        <!-------------medical attachments -------------->
                                      
                                                   
                                         @if(isset($tempmedical['fcnic']) and $tempmedical['fcnic'] != null)
                                        <input type="hidden" id="fcnicp" name="fcnicp" value="{{$tempmedical['fcnic']}}">
                                        @endif

                                        <div class="row" style="line-height:2em;">
                                            <div class="col-md-6">
                                                <img id="imgfcnic"
                                                     @if(isset($tempmedical['fcnic']) and $tempmedical['fcnic'] != null)
                                                         src="https://bm.punjab.gov.pk/uploads/cnic/{{ $tempmedical['fcnic'] }}"

                                                     @endif
                                                     width="50px" alt=""/>
                                                <input type="file" id="Pfcnic" name="fcnic" accept="image/jpeg, image/jpg, image/png"
                                                     onchange="validateFile(this)">
                                            </div>
                                            <div class="col-md-6">
                                                <strong><label style="" for="fcnic" class="required">اپنا /والد/سرپرست
                                                        کے شناختی
                                                        کارڈ کی سامنے سے
                                                        تصویر</label></strong>
                                            </div>
                                        </div>
                                        <!--------------------------->
                                        @if(isset($tempmedical['fcnicback']) and $tempmedical['fcnicback'] != null)
                                        <input type="hidden" id="fcnicbackp" name="fcnicbackp" value="{{$tempmedical['fcnicback']}}">
                                        @endif

                                        <div class="row" style="line-height:2em;">
                                            <div class="col-md-6">
                                                <img id="imgfcnicback"
                                                     @if(isset($tempmedical['fcnicback']) and $tempmedical['fcnicback'] != null)
                                                         src="https://bm.punjab.gov.pk/uploads/cnic/{{ $tempmedical['fcnicback'] }}"

                                                   @endif
                                                     width="50px" alt=""/>  
                                                <input type="file" id="Pfcnicback" name="fcnicback" accept="image/jpeg, image/jpg, image/png"
                                                     onchange="validateFile(this)">
                                            </div>
                                            <div class="col-md-6">
                                                <strong><label for="fcnicback" class="required">اپنا /والد/سرپرست کے
                                                        شناختی کارڈ کی پچھلی
                                                        جانب سے تصویر</label></strong>
                                            </div>
                                        </div>
                                        @if(isset($tempmedical['medicalreport']) and $tempmedical['medicalreport'] != null)
                                        <input type="hidden" id="medicalreportp" name="medicalreportp" value="{{$tempmedical['medicalreport']}}">
                                        @endif

<div class="row" style="line-height:2em;">
    <div class="col-md-6">
        <img id="imgmedicalreport"
             @if(isset($tempmedical['medicalreport']) and $tempmedical['medicalreport'] != null)
                 src="{{ asset('/uploads/temp/medicalreport/'.$tempmedical['medicalreport']) }}"
           @endif
             width="50px" alt=""/>  
        <input type="file" id="Pmedicalreport" name="medicalreport">
          
    </div>
    <div class="col-md-6">
        <strong><label for="medicalreport" class="">(لازمی نہیں)اپنی میڈیکل رپورٹ اپ لوڈ کریں۔
        </label></strong>
    </div>
</div>
<script>
    document.getElementById('Pmedicalreport').addEventListener('change', function() {
        var fileInput = this;
        var file = fileInput.files[0];
        var allowedTypes = ['image/png', 'image/jpeg', 'image/jpg'];
        // var imgElement = document.querySelector('#imgbridecnicfront');

        if (!file.type || allowedTypes.indexOf(file.type) === -1) {
            alert('Please select a PNG, JPEG, or JPG file.');
            setTimeout(function() {
                fileInput.value = ''; // Clear the input field
                imgElement.src = ''; // Remove the image
            }, 0);
        } else {
            // Call the readURL function passing 'this' and the image element ID
            readURL(fileInput, '#imgmedicalreport');
            // imgElement.style.display = 'block'; // Show the image element
        }
    });
</script>
                                        <!-- <button type="submit" class="btn btn-primary" style="margin-bottom:20px;">Submit</button> -->
                                        <!-- </form> -->
                                    </div>
                                    <?php } elseif ($name == '4' || $name == '8') {
                                        ?>
                                        <!-- <div class="col-7">
                                            <h2 class="fs-title" style="color:black;">ضرورت مند/معذور افراد کے لیے مالی
                                                امداد
                                            </h2>
                                        </div> -->
    
    
             @switch($name)
        @case('4')
            <div class="col-7">
                <h2 class="fs-title" style="color:black;">ضرورت مند/معذور افراد کے لیے مالی امداد</h2>
            </div>
            @break
    
        @case('8')
            <div class="col-7">
                <h2 class="fs-title" style="color:black;">خواجہ سرا کے لیے مالی امداد</h2>
            </div>
            @break
    
        @default
            <!-- Optionally handle other cases or do nothing -->
    @endswitch
    
    
    
    
                                        <div class="container" style="">
                                
                                          
                                            <br>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <div id="radioButtons">
                                                                <label class="required" style=""><b>رہائش
                                                                        گاہ</b></label><br>
                                                                <br>
                                                                <div class="form-check form-check-inline"
                                                                     style="margin-left:30px; line-height: 0.5;">
                                                                    <input onchange="yesnoCheck(this);"
                                                                           class="form-check-input" name="residence"
                                                                           type="radio" id="residencey"
                                                                           value="own" {{ (isset($tempdisable['residence'])and $tempdisable['residence'] === 'own' )? " checked" : "" }}>
                                                                    <label class="form-check-label"
                                                                           for="residencey">{{ __('ذاتی گھر') }}</label><br>
                                                                </div>
                                                                <div class="form-check form-check-inline"
                                                                     style="margin-left:30px; line-height: 0.5;">
                                                                    <input onchange="yesnoCheck(this);"
                                                                           class="form-check-input" name="residence"
                                                                           type="radio" id="residencen"
                                                                           value="rent" {{ (isset($tempdisable['residence'])and $tempdisable['residence'] === 'rent' )? " checked" : "" }}>
                                                                    <label class="form-check-label"
                                                                           for="residencen">{{ __('کرایہ') }}</label><br>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <strong><label for="houserent" id="house"
                                                                           style="display:none;">اگر کرایہ دار ہیں تو
                                                                    کتنا کرایہ ادا کررہے ہیں</label></strong>
                                                            <input type="number" class="form-control" id="houserent"
                                                                   name="houserent" style="display:none" placeholder=""
                                                                   @if(isset($tempdisable['houserent']) and $tempdisable['houserent'] != null)
                                                                       value="{{ $tempdisable['houserent'] }}"
                                                                @endif
                                                            >
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <strong><label style="" class="required"
                                                                           for="expensedetail">اگر آپ بے
                                                                    روزگار ہیں تو آپ کے اخراجات کی تفصیل</label></strong>
                                                            <input type="text" class="form-control" id="expensedetailber"
                                                                   name="expensedetail" placeholder=""
                                                                   @if(isset($tempdisable['expensedetail']) and $tempdisable['expensedetail'] != null)
                                                                       value="{{ $tempdisable['expensedetail'] }}"
                                                                @endif
                                                            >
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <strong><label class="required" for="skill" style="">کیا
                                                                    درخواست دہندہ
                                                                    کوئی اضافی ہنر جانتا ہے؟</label></strong>
                                                            <select name="skill" class="form-control" id="skill"
                                                                    placeholder="Sواحد آپشن منتخب کریں">
                                                                <option disabled selected value>واحد آپشن منتخب کریں
                                                                </option>
                                                                <option {{ (isset($tempdisable['skill'])and $tempdisable['skill'] === 'Yes' )? " selected" : "" }}>
                                                                    Yes
                                                                </option>
                                                                <option {{ (isset($tempdisable['skill'])and $tempdisable['skill'] === 'No' )? " selected" : "" }}>
                                                                    No
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <strong><label class="required" for="need">آپ کو مالی امداد کی
                                                                    ضرورت کیوں ہے؟</label></strong>
                                                            <select name="need" class="form-control" id="need"
                                                                    placeholder="واحد آپشن منتخب کریں">
                                                                <option disabled selected value>واحد آپشن منتخب کریں
                                                                </option>
                                                                <option {{ (isset($tempdisable['need'])and $tempdisable['need'] === 'Incase Of Emergency' )? " selected" : "" }}>
                                                                    Incase Of Emergency
                                                                </option>
                                                                @if($name == '4')
                                                                <option {{ (isset($tempdisable['need'])and $tempdisable['need'] === 'Widow' )? " selected" : "" }}>
                                                                    Widow
                                                                </option>
                                                                @endif
                                                                @if($name == '4')
                                                                <option {{ (isset($tempdisable['need'])and $tempdisable['need'] === 'Divorced' )? " selected" : "" }}>
                                                                    Divorced
                                                                </option>
                                                                @endif
                                                                @if($name == '4')
                                                                <option {{ (isset($tempdisable['need'])and $tempdisable['need'] === 'Seperated' )? " selected" : "" }}>
                                                                    Seperated
                                                                </option>
                                                                @endif
                                                                <option {{ (isset($tempdisable['need'])and $tempdisable['need'] === 'UnSupported' )? " selected" : "" }}>
                                                                    UnSupported
                                                                </option>
                                                                <option {{ (isset($tempdisable['need'])and $tempdisable['need'] === 'Old' )? " selected" : "" }}>
                                                                    Old
                                                                </option>
                                                                <option {{ (isset($tempdisable['need'])and $tempdisable['need'] === 'Disable' )? " selected" : "" }}>
                                                                    Disable
                                                                </option>
                                                                <option {{ (isset($tempdisable['need'])and $tempdisable['need'] === 'Orphan' )? " selected" : "" }}>
                                                                    Orphan
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <strong><label class="required" for="purpose">مالی امداد لینا کا مقصد</label></strong>
                                                            <input type="text" class="form-control" id="purpose"
                                                                   name="purpose" placeholder="" @if(isset($tempdisable['purpose']) and $tempdisable['purpose'] != null)
                                                                       value="{{ $tempdisable['purpose'] }}"
                                                                @endif>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <strong><label for="property">درخواست گزار/ فیملی
                                                                    ممبر کی ذاتی جائیداد</label></strong>
                                                            <select name="property" class="form-control" id="property"
                                                                    placeholder="">
                                                                <option disabled selected value>واحد آپشن منتخب کریں
                                                                </option>
                                                                <option {{ (isset($tempdisable['property'])and $tempdisable['property'] === 'Yes' )? " selected" : "" }}>
                                                                    Yes
                                                                </option>
                                                                <option {{ (isset($tempdisable['property'])and $tempdisable['property'] === 'No' )? " selected" : "" }}>
                                                                    No
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <b style="">دستاویزات اپ لوڈ کریں</b><br>
                                            <br>
                                            <!--------->
                                            @if(isset($tempdisable['deathcerti']) and $tempdisable['deathcerti'] != null)
                                            <input type="hidden" id="deathcertip" name="deathcertip" value="{{$tempdisable['deathcerti']}}">
                                            @endif
    
                                            @if($name == '4')
    
                                            <div class="row" style="line-height:2em;">
                                                <div class="col-md-6">
                                                    <img id="imgdeathcerti"
                                                         @if(isset($tempdisable['deathcerti']) and $tempdisable['deathcerti'] != null)
                                                             src="{{ asset('https://bm.punjab.gov.pk/uploads/temp/death/'.$tempdisable['deathcerti']) }}"
                                                         @endif
                                                         width="50px" alt=""/>
                                                    <input type="file" id="deathcerti" name="deathcerti">
                                                      
                                                </div>
                                                <div class="col-md-6">
                                                    <strong><label style="" for="deathcerti">بیوہ ہونے کی صورت میں خاوند
                                                            کی وفات کا سرٹیفیکیٹ</label></strong>
                                                </div>
                                            </div>
                                             
                                            <script>
        document.getElementById('deathcerti').addEventListener('change', function() {
            var fileInput = this;
            var file = fileInput.files[0];
            var allowedTypes = ['image/png', 'image/jpeg', 'image/jpg'];
            // var imgElement = document.querySelector('#imgbridecnicfront');
    
            if (!file.type || allowedTypes.indexOf(file.type) === -1) {
                alert('Please select a PNG, JPEG, or JPG file.');
                setTimeout(function() {
                    fileInput.value = ''; // Clear the input field
                    imgElement.src = ''; // Remove the image
                }, 0);
            } else {
                // Call the readURL function passing 'this' and the image element ID
                readURL(fileInput, '#imgdeathcerti');
                // imgElement.style.display = 'block'; // Show the image element
            }
        });
    </script>
 @endif
    
                                            <!--------->
                                            @if(isset($tempdisable['disablecerti']) and $tempdisable['disablecerti'] != null)
                                            <input type="hidden" id="disablecertip" name="disablecertip" value="{{$tempdisable['disablecerti']}}">
                                            @endif
                                         
                                            <div class="row" style="line-height:2em;">
                                                <div class="col-md-6">
                                                    <img id="imgdisablecerti"
                                                         @if(isset($tempdisable['disablecerti']) and $tempdisable['disablecerti'] != null)
                                                             src="{{ asset('https://bm.punjab.gov.pk/uploads/temp/disability/'.$tempdisable['disablecerti']) }}" 
                                                            
                                                             @endif
                                                             width="50px" alt=""/>
                                                    <input type="file" id="disablecerti" name="disablecerti">
                                                        
                                                </div>
                                                <div class="col-md-6">
                                                    <strong><label for="disablecerti">معذور ہونے کی صورت میں
                                                            معذوری کا سرٹیفیکیٹ </label></strong>
                                                </div>
                                            </div>
                                            <script>
        document.getElementById('disablecerti').addEventListener('change', function() {
            var fileInput = this;
            var file = fileInput.files[0];
            var allowedTypes = ['image/png', 'image/jpeg', 'image/jpg'];
            // var imgElement = document.querySelector('#imgbridecnicfront');
    
            if (!file.type || allowedTypes.indexOf(file.type) === -1) {
                alert('Please select a PNG, JPEG, or JPG file.');
                setTimeout(function() {
                    fileInput.value = ''; // Clear the input field
                    imgElement.src = ''; // Remove the image
                }, 0);
            } else {
                // Call the readURL function passing 'this' and the image element ID
                readURL(fileInput, '#imgdisablecerti');
                // imgElement.style.display = 'block'; // Show the image element
            }
        });
    </script>
    
                                            <!--------->
    
                                            @if(isset($tempdisable['cnicfront']) and $tempdisable['cnicfront'] != null)
                                            <input type="hidden" id="cnicfrontp" name="cnicfrontp" value="{{$tempdisable['cnicfront']}}">
                                            @endif
    
                                            <div class="row" style="line-height:2em;">
                                                <div class="col-md-6">
                                                    <img id="imgcnicfront"
                                                         @if(isset($tempdisable['cnicfront']) and $tempdisable['cnicfront'] != null)
                                                             src="{{ asset('https://bm.punjab.gov.pk/uploads/temp/cnic/'.$tempdisable['cnicfront']) }}"
                                                         @endif
                                                         width="50px" alt=""/>
                                                    <input type="file" id="cnicfront" name="cnicfront">
                                                        
                                                </div>
                                                <div class="col-md-6">
                                                    <strong><label for="cnicfront" class="required">درخواست گزار کے شناختی
                                                            کارڈ
                                                            کی سامنے سے تصویر</label></strong>
                                                </div>
                                            </div>
    
                                            <script>
        document.getElementById('cnicfront').addEventListener('change', function() {
            var fileInput = this;
            var file = fileInput.files[0];
            var allowedTypes = ['image/png', 'image/jpeg', 'image/jpg'];
            // var imgElement = document.querySelector('#imgbridecnicfront');
    
            if (!file.type || allowedTypes.indexOf(file.type) === -1) {
                alert('Please select a PNG, JPEG, or JPG file.');
                setTimeout(function() {
                    fileInput.value = ''; // Clear the input field
                    imgElement.src = ''; // Remove the image
                }, 0);
            } else {
                // Call the readURL function passing 'this' and the image element ID
                readURL(fileInput, '#imgcnicfront');
                // imgElement.style.display = 'block'; // Show the image element
            }
        });
    </script>
    
                                            <!--------->
    
                                            @if(isset($tempdisable['backcnic']) and $tempdisable['backcnic'] != null)
                                            <input type="hidden" id="backcnicp" name="backcnicp" value="{{$tempdisable['backcnic']}}">
                                            @endif
                                            <div class="row" style="line-height:2em;">
                                                <div class="col-md-6">
                                                    <img id="imgbackcnic"
                                                @if(isset($tempdisable['backcnic']) and $tempdisable['backcnic'] != null)
                                                     
                                                         src="https://bm.punjab.gov.pk/uploads/cnic/{{ $tempdisable['backcnic'] }}"

                                                     @endif
                                                     width="50px" alt=""/>
                                                    <input type="file" id="backcnic" name="backcnic">
                                                         
                                                </div>
                                                <div class="col-md-6">
                                                    <strong><label for="backcnic" class="required">درخواست گزار کے شناختی کارڈ
                                                            کی پیچھلی طرف سے تصویر</label></strong>
                                                </div>
                                            </div>
    
                                            <script>
        document.getElementById('backcnic').addEventListener('change', function() {
            var fileInput = this;
            var file = fileInput.files[0];
            var allowedTypes = ['image/png', 'image/jpeg', 'image/jpg'];
            // var imgElement = document.querySelector('#imgbridecnicfront');
    
            if (!file.type || allowedTypes.indexOf(file.type) === -1) {
                alert('Please select a PNG, JPEG, or JPG file.');
                setTimeout(function() {
                    fileInput.value = ''; // Clear the input field
                    imgElement.src = ''; // Remove the image
                }, 0);
            } else {
                // Call the readURL function passing 'this' and the image element ID
                readURL(fileInput, '#imgbackcnic');
                // imgElement.style.display = 'block'; // Show the image element
            }
        });
    </script>
    @if(isset($tempdisable['needymedicalreport']) and $tempdisable['needymedicalreport'] != null)
    <input type="hidden" id="needymedicalreportp" name="needymedicalreportp" value="{{$tempdisable['needymedicalreport']}}">
    @endif
    <div class="row" style="line-height:2em;">
        <div class="col-md-6">
            <img id="imgneedymedicalreport"
              
                 width="50px" alt=""/>
            <input type="file" id="needymedicalreport" name="needymedicalreport">
                 
        </div>
        <div class="col-md-6">
            <strong><label for="needymedicalreport" class="">(لازمی نہیں)اپنی میڈیکل رپورٹ اپ لوڈ کریں۔
                </label></strong>
        </div>
    </div>
    
    <script>
    document.getElementById('needymedicalreport').addEventListener('change', function() {
    var fileInput = this;
    var file = fileInput.files[0];
    var allowedTypes = ['image/png', 'image/jpeg', 'image/jpg'];
    // var imgElement = document.querySelector('#imgbridecnicfront');
    
    if (!file.type || allowedTypes.indexOf(file.type) === -1) {
    alert('Please select a PNG, JPEG, or JPG file.');
    setTimeout(function() {
    fileInput.value = ''; // Clear the input field
    imgElement.src = ''; // Remove the image
    }, 0);
    } else {
    // Call the readURL function passing 'this' and the image element ID
    readURL(fileInput, '#imgneedymedicalreport');
    // imgElement.style.display = 'block'; // Show the image element
    }
    });
    </script>
    

    
                                            <!-- <button type="submit" class="btn btn-primary" style="margin-bottom:20px; margin-top:20px;">Submit</button> -->
                                            {{-- </form> --}}
                                        </div>
                                    <?php } elseif ($name == '1') {
                                    ?>
                                    <div class="col-7">
                                        <h2 class="fs-title" style="color:black;">تعلیمی وظائف</h2>
                                    </div>
                                    <div class="container" style="">
                                        {{-- <form action="/edusave" method="post" enctype="multipart/form-data">
                    @csrf --}}
                                        <input type="hidden" id="regform_id" name="regform_id" value="">
                                        {{-- <h2 style="color:#ffffff; text-align:center"><u>EDUCATIONAL FORM</u></h2> --}}
                                        <!-------------------------------------------------------3. -EDUCATION FORM---------------------------------------------------------------------------------------->
                                        <strong> <label style=""><u>طالب علم کی
                                                    معلومات</u> </label></strong>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label for="relation"> (طالب علم کے ساتھ
                                                                تعلق)فارم بھرنے والے کے کوائف</label></strong>
                                                        <!-- <input type="text" class="form-control" id="relation"
                                                            name="relation" placeholder=""> -->
                                                        <select name="relation" class="form-control" id="relation"
                                                                placeholder="">
                                                            <option disabled selected value style="text-align: right;">
                                                                واحد
                                                                آپشن منتخب کریں
                                                            </option>
                                                            <option {{ (isset($tempeducation['relation'])and $tempeducation['relation'] === 'Mother' )? " selected" : "" }}>
                                                                Mother
                                                            </option>
                                                            <option {{ (isset($tempeducation['relation'])and $tempeducation['relation'] === 'Father' )? " selected" : "" }}>
                                                                Father
                                                            </option>
                                                            <!-- <option {{ (isset($tempeducation['relation'])and $tempeducation['relation'] === 'Husband' )? " selected" : "" }}>Husband/wife</option> -->
                                                            <!-- <option {{ (isset($tempeducation['relation'])and $tempeducation['relation'] === 'Son' )? " selected" : "" }}>Son</option>
                                                            <option {{ (isset($tempeducation['relation'])and $tempeducation['relation'] === 'Daughter' )? " selected" : "" }}>Daughter</option> -->
                                                            <option {{ (isset($tempeducation['relation'])and $tempeducation['relation'] === 'Sister' )? " selected" : "" }}>
                                                                Sister
                                                            </option>
                                                            <option {{ (isset($tempeducation['relation'])and $tempeducation['relation'] === 'Brother' )? " selected" : "" }}>
                                                                Brother
                                                            </option>
                                                            <option {{ (isset($tempeducation['relation'])and $tempeducation['relation'] === 'Close Relative' )? " selected" : "" }}>
                                                                Close Relative
                                                            </option>
                                                            <option {{ (isset($tempeducation['relation'])and $tempeducation['relation'] === 'Friend' )? " selected" : "" }}>
                                                                Friend
                                                            </option>
                                                            <option {{ (isset($tempeducation['relation'])and $tempeducation['relation'] === 'Gaurdian' )? " selected" : "" }}>
                                                                Gaurdian
                                                            </option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label class="required" for="studentcnic">طالبعلم
                                                                کاشناختی کارڈ/بے فارم</label></strong>
                                                        <br>
                                                        <br>
                                                        <input type="number" class="form-control" id="studentcnic"
                                                               name="studentcnic" placeholder=""
                                                               @if(isset($tempeducation['studentcnic']) and $tempeducation['studentcnic'] != null)
                                                                   value="{{$tempeducation['studentcnic']}}"
                                                            @endif
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label class="required" for="studentname">طالبعلم ک
                                                                کانام</label></strong>
                                                        <br>
                                                        <br>
                                                        <input type="text" class="form-control" id="studentname"
                                                               name="studentname" placeholder=""
                                                               @if(isset($tempeducation['studentname']) and $tempeducation['studentname'] != null)
                                                                   value="{{$tempeducation['studentname']}}"
                                                            @endif
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label class="required" for="challan"> چالان کی آخری تاریخ</label></strong>
                                                        <input type="date" class="form-control" id="challandate"
                                                               name="challandate" placeholder=""
                                                               @if(isset($tempeducation['challandate']) and $tempeducation['challandate'] != null)
                                                                   value="{{$tempeducation['challandate']}}"
                                                            @endif
                                                        >
                                                        @error('challandate')
                                                        <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label class="required" for="rollnumber">کلاس رول
                                                                نمبر</label></strong>
                                                        <input type="number" class="form-control" id="rollnumber"
                                                               name="rollnumber" placeholder=" "
                                                               @if(isset($tempeducation['rollnumber']) and $tempeducation['rollnumber'] != null)
                                                                   value="{{$tempeducation['rollnumber']}}"
                                                            @endif
                                                        >
                                                        @error('rollnumber')
                                                        <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label class="required" for="school">ادارے کا
                                                                نام</label></strong>
                                                        <input type="text" class="form-control" id="schoolname"
                                                               name="schoolname" placeholder=""
                                                               @if(isset($tempeducation['schoolname']) and $tempeducation['schoolname'] != null)
                                                                   value="{{$tempeducation['schoolname']}}"
                                                            @endif
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <label class="required"><u>پچھلے سال کے امتحان کی
                                                تفصیلات</u>
                                        </label>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label class="required"
                                                                       for="grade">جماعت</label></strong>
                                                        <!-- <input type="text" class="form-control" id="grade" name="grade" placeholder="Enter Class"> -->
                                                        <select name="grade" class="form-control" id="grade"
                                                                placeholder="Select Income Range">
                                                            <option disabled selected value>واحد آپشن منتخب کریں
                                                            </option>
                                                            <option {{ (isset($tempeducation['grade'])and $tempeducation['grade'] === 'First year' )? " selected" : "" }}>
                                                                First year
                                                            </option>
                                                            <option {{ (isset($tempeducation['grade'])and $tempeducation['grade'] === 'Second year' )? " selected" : "" }}>
                                                                Second year
                                                            </option>
                                                            <option {{ (isset($tempeducation['grade'])and $tempeducation['grade'] === 'Third Year' )? " selected" : "" }}>
                                                                Third Year
                                                            </option>
                                                            <option {{ (isset($tempeducation['grade'])and $tempeducation['grade'] === 'Fourth year' )? " selected" : "" }}>
                                                                Fourth year
                                                            </option>
                                                            <option {{ (isset($tempeducation['grade'])and $tempeducation['grade'] === 'Masters' )? " selected" : "" }}>
                                                                Masters
                                                            </option>
                                                        </select>
                                                        @error('grade')
                                                        <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label class="required" for="tmarks">کُل
                                                                نمبر</label></strong>
                                                        <input type="text"  class="form-control" id="tmarks"
                                                               name="tmarks" placeholder=""
                                                               @if(isset($tempeducation['tmarks']) and $tempeducation['tmarks'] != null)
                                                                   value="{{$tempeducation['tmarks']}}"
                                                            @endif
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label class="required" for="obmarks">حاصل کردہ
                                                                نمبر</label></strong>
                                                        <input type="text"  class="form-control" id="obmarks"
                                                               name="obmarks" placeholder=""
                                                               @if(isset($tempeducation['obmarks']) and $tempeducation['obmarks'] != null)
                                                                   value="{{$tempeducation['obmarks']}}"
                                                            @endif
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <b style=" line-height:2em;"><u>دستاویزات/سرٹیفکیٹ اپ لوڈ
                                                کریں</u></b><br>
                                        <br>
                                        <!--------------------father cnic of student----------------->

                                        @if(isset($tempeducation['fcnic']) and $tempeducation['fcnic'] != null)
                                        <input type="hidden" id="fcnicp" name="fcnicp" value="{{$tempeducation['fcnic']}}">
                                        @endif


                                        <div class="row" style="line-height:2em;">
                                            <div class="col-md-4">
                                                <img id="imgfcnic"
                                                     @if(isset($tempeducation['fcnic']) and $tempeducation['fcnic'] != null)
                                                         src="https://bm.punjab.gov.pk/uploads/fathercnic/{{$tempeducation['fcnic'] }}"


                                                     @endif
                                                     width="50px" alt=""/>
                                                <input type="file" id="fcnic" name="fcnic" accept="image/jpeg, image/jpg, image/png"
                                                     onchange="validateFile(this)">
                                            </div>
                                            <div class="col-md-8">
                                                <strong><label class="required" for="fcnic">والد/سرپرست کے شناختی
                                                        کارڈ کی سامنے سے تصویر</label></strong>
                                            </div>
                                        </div>
                                        <!------------------------>
                                        @if(isset($tempeducation['fcnicback']) and $tempeducation['fcnicback'] != null)
                                        <input type="hidden" id="fcnicbackp" name="fcnicbackp" value="{{$tempeducation['fcnicback']}}">
                                        @endif


                                        <div class="row" style="line-height:2em;">
                                            <div class="col-md-4">
                                                <img id="imgfcnicback"
                                                     @if(isset($tempeducation['fcnicback']) and $tempeducation['fcnicback'] != null)
                                                         src="https://bm.punjab.gov.pk/uploads/fathercnic/{{ $tempeducation['fcnicback'] }}"

                                                     @endif
                                                     width="50px" alt=""/>
                                                <input type="file" id="fcnicback" name="fcnicback" accept="image/jpeg, image/jpg, image/png"
                                                     onchange="validateFile(this)">
                                            </div>
                                            <div class="col-md-8">
                                                <strong><label class="required" for="fcnicback">والد/سرپرست کے
                                                        شناختی کارڈ کی پچھلی جانب سے تصویر</label></strong>
                                            </div>
                                        </div>
                                        <!-----studentcnic------->

                                        @if(isset($tempeducation['scnic']) and $tempeducation['scnic'] != null)
                                        <input type="hidden" id="scnicp" name="scnicp" value="{{$tempeducation['scnic']}}">
                                        @endif


                                        <div class="row" style="line-height:2em;">
                                            <div class="col-md-4">
                                                <img id="imgscnic"
                                                     @if(isset($tempeducation['scnic']) and $tempeducation['scnic'] != null)
                                                         src="https://bm.punjab.gov.pk/uploads/studentcnic/{{ $tempeducation['scnic']}}"

                                                     @endif
                                                     width="50px" alt=""/>
                                                <input type="file" id="scnic" name="scnic" accept="image/jpeg, image/jpg, image/png"
                                                     onchange="validateFile(this)">
                                            </div>
                                            <div class="col-md-8">
                                                <strong><label class="" for="scnic">(اگر بنا ہوا ہے)طالبعلم کے شناختی
                                                        کارڈ کی۔
                                                        سامنے سے تصویر</label></strong>
                                            </div>
                                        </div>
                                        <!-------------Studentcnic back------->

                                        @if(isset($tempeducation['scnicback']) and $tempeducation['scnicback'] != null)
                                        <input type="hidden" id="scnicbackp" name="scnicbackp" value="{{$tempeducation['scnicback']}}">
                                        @endif

                                        <div class="row" style="line-height:2em;">
                                            <div class="col-md-4">
                                                <img id="imgscnicback"
                                                     @if(isset($tempeducation['scnicback']) and $tempeducation['scnicback'] != null)
                                                         src="https://bm.punjab.gov.pk/uploads/studentcnic/{{ $tempeducation['scnicback'] }}"

                                                     @endif
                                                     width="50px" alt=""/>
                                                <input type="file" id="scnicback" name="scnicback" accept="image/jpeg, image/jpg, image/png"
                                                     onchange="validateFile(this)">
                                            </div>
                                            <div class="col-md-8">
                                                <strong><label for="scnic">(اگر بنا ہوا ہے)طالبعلم کے شناختی کارڈ کی۔
                                                        پچھلی جانب سے تصویر</label></strong>
                                            </div>
                                        </div>
                                        <!------------SLIP------------>
                                        @if(isset($tempeducation['slip']) and $tempeducation['slip'] != null)
                                        <input type="hidden" id="slipp" name="slipp" value="{{$tempeducation['slip']}}">
                                        @endif
                                        <div class="row" style="line-height:2em;">
                                            <div class="col-md-4">
                                                <img id="imgslip"
                                                     @if(isset($tempeducation['slip']) and $tempeducation['slip'] != null)
                                                         src="https://bm.punjab.gov.pk/uploads/salaryslip/{{ $tempeducation['slip'] }}"

                                                     @endif
                                                     width="50px" alt=""/>
                                                <input type="file" id="slip" name="slip" accept="image/jpeg, image/jpg, image/png"
                                                     onchange="validateFile(this)">
                                            </div>
                                            <div class="col-md-8">
                                                <strong><label for="slip">والد/سرپرست کی تنخواہ کی
                                                        رسید</label></strong>
                                            </div>
                                        </div>
                                        <!---------------Death Certi education-------------------------->
                                        @if(isset($tempeducation['deathcerti']) and $tempeducation['deathcerti'] != null)
                                        <input type="hidden" id="deathcertip" name="deathcertip" value="{{$tempeducation['deathcerti']}}">
                                        @endif
                                        <div class="row" style="line-height:2em;">
                                            <div class="col-md-4">
                                                <img id="imgdeathcerti"
                                                     @if(isset($tempeducation['deathcerti']) and $tempeducation['deathcerti'] != null)
                                                         src="{{ asset('/uploads/temp/death/'.$tempeducation['deathcerti']) }}"
                                                         src="https://bm.punjab.gov.pk/uploads/death/{{ $tempeducation['deathcerti'] }}"

                                                     @endif
                                                     width="50px" alt=""/>
                                                <input type="file" id="deathcerti" name="deathcerti" accept="image/jpeg, image/jpg, image/png"
                                                     onchange="validateFile(this)">
                                            </div>
                                            <div class="col-md-8">
                                                <strong><label class="" for="deathcerti">والد کی وفات کا
                                                        سرٹیفیکیٹ</label></strong>
                                            </div>
                                        </div>
                                        <!------------------Disable certi----------------------------->
                                        @if(isset($tempeducation['disablecerti']) and $tempeducation['disablecerti'] != null)
                                        <input type="hidden" id="disablecertip" name="disablecertip" value="{{$tempeducation['disablecerti']}}">
                                        @endif
                                        <div class="row" style="line-height:2em;">
                                            <div class="col-md-4">
                                                <img id="imgdisablecerti"
                                                     @if(isset($tempeducation['disablecerti']) and $tempeducation['disablecerti'] != null)
                                                         src="https://bm.punjab.gov.pk/uploads/disability/{{ $tempeducation['disablecerti'] }}"

                                                     @endif
                                                     width="50px" alt=""/>
                                                <input type="file" id="disablecerti" name="disablecerti" accept="image/jpeg, image/jpg, image/png"
                                                     onchange="validateFile(this)">
                                            </div>
                                            <div class="col-md-8">
                                                <strong><label class="" for="disablecerti">معذوری سرٹیفیکیٹ(اگر
                                                        معذور ہیں)</label></strong>
                                            </div>
                                        </div>
                                        <!--------------------Admission Certificate----------------------------->
                                        @if(isset($tempeducation['admcerti']) and $tempeducation['admcerti'] != null)
                                        <input type="hidden" id="admcertip" name="admcertip" value="{{$tempeducation['admcerti']}}">
                                        @endif
                                        <div class="row" style="line-height:2em;">
                                            <div class="col-md-4">
                                                <img id="imgadmcerti"
                                                     @if(isset($tempeducation['admcerti']) and $tempeducation['admcerti'] != null)
                                                         src="{{ asset('/uploads/temp/admission/'.$tempeducation['admcerti']) }}"
                                                         src="https://bm.punjab.gov.pk/uploads/admission/{{ $tempeducation['admcerti'] }}"

                                                     @endif
                                                     width="50px" alt=""/>
                                                <input type="file" id="admcerti" name="admcerti" accept="image/jpeg, image/jpg, image/png"
                                                     onchange="validateFile(this)">
                                            </div>
                                            <div class="col-md-8">
                                                <strong><label for="admcerti">ادارے کا داخلہ
                                                        سرٹیفیکیٹ</label></strong>
                                            </div>
                                        </div>
                                        <!-----------------------Result Card-------------------------------->
                                        @if(isset($tempeducation['resultcard']) and $tempeducation['resultcard'] != null)
                                        <input type="hidden" id="resultcardp" name="resultcardp" value="{{$tempeducation['resultcard']}}">
                                        @endif
                                        <div class="row" style="line-height:2em;">
                                            <div class="col-md-4">
                                                <img id="imgresultcard"
                                                     @if(isset($tempeducation['resultcard']) and $tempeducation['resultcard'] != null)
                                                         src="https://bm.punjab.gov.pk/uploads/resultcard/{{ $tempeducation['resultcard'] }}"
                                                     @endif
                                                     width="50px" alt=""/>
                                                <input type="file" id="resultcard" name="resultcard" accept="image/jpeg, image/jpg, image/png"
                                                     onchange="validateFile(this)">
                                            </div>
                                            <div class="col-md-8">
                                                <strong><label class="" for="resultcard">سابقہ سالانہ امتحان
                                                        کارزلٹ کارڈ</label></strong>
                                            </div>
                                        </div>
                                        <!----------------------Scholorship certi------------------------------>
                                        @if(isset($tempeducation['scholcerti']) and $tempeducation['scholcerti'] != null)
                                        <input type="hidden" id="scholcertip" name="scholcertip" value="{{$tempeducation['scholcerti']}}">
                                        @endif

                                        <div class="row" style="line-height:2em;">
                                            <div class="col-md-4">
                                                <img id="imgscholcerti"
                                                     @if(isset($tempeducation['scholcerti']) and $tempeducation['scholcerti'] != null)
                                                         src="https://bm.punjab.gov.pk/uploads/scholarship/{{ $tempeducation['scholcerti'] }}"

                                                     @endif
                                                     width="50px" alt=""/>
                                                <input type="file" id="scholcerti" name="scholcerti" accept="image/jpeg, image/jpg, image/png"
                                                     onchange="validateFile(this)">
                                            </div>
                                            <div class="col-md-8">
                                                <strong><label class="" for="scholcerti">وظیفے کا
                                                        سرٹیفکیٹ</label></strong>
                                            </div>
                                        </div>
                                        <!------------------------Hostel certificate-------------------------------->
                                        @if(isset($tempeducation['hostelcerti']) and $tempeducation['hostelcerti'] != null)
                                        <input type="hidden" id = "hostelcertip" name="hostelcertip" value="{{$tempeducation['hostelcerti']}}">
                                        @endif

                                        <div class="row" style="line-height:2em;">
                                            <div class="col-md-4">
                                                <img id="imghostelcerti"
                                                     @if(isset($tempeducation['hostelcerti']) and $tempeducation['hostelcerti'] != null)
                                                         src="https://bm.punjab.gov.pk/uploads/hostel/{{ $tempeducation['hostelcerti'] }}"

                                                     @endif
                                                     width="50px" alt=""/>
                                                <input type="file" id="hostelcerti" name="hostelcerti" accept="image/jpeg, image/jpg, image/png"
                                                     onchange="validateFile(this)">
                                            </div>
                                            <div class="col-md-8">
                                                <strong><label class="" for="hostelcerti">ہاسٹل کی رہائش کا
                                                        سرٹیفکیٹ</label></strong>
                                            </div>
                                        </div>
                                        <!------------>

                                        @if(isset($tempeducation['nohostelcerti']) and $tempeducation['nohostelcerti'] != null)
                                        <input type="hidden" id = "nohostelcertip" name="nohostelcertip" value="{{$tempeducation['nohostelcerti']}}">
                                        @endif
                                        <div class="row" style="line-height:2em;">
                                            <div class="col-md-4">
                                                <img id="imgnohostelcerti"
                                                     @if(isset($tempeducation['nohostelcerti']) and $tempeducation['nohostelcerti'] != null)
                                                         src="https://bm.punjab.gov.pk/uploads/nohostel/{{ $tempeducation['nohostelcerti'] }}"
                                                     @endif
                                                     width="50px" alt=""/>
                                                <input type="file" id="nohostelcerti" name="nohostelcerti" accept="image/jpeg, image/jpg, image/png"
                                                     onchange="validateFile(this)">
                                            </div>
                                            <div class="col-md-8">
                                                <strong><label class="" for="nohostelcerti">اگر تعلیمی ادارہ ہاسٹل
                                                        میں رہائش کی پیشکش نہیں کرتا تو سرٹیفکیٹ منسلک
                                                        کریں</label></strong>
                                            </div>
                                        </div>



                                        @if(isset($tempeducation['challanattachment']) and $tempeducation['challanattachment'] != null)
                                        <input type="hidden" id = "challanattachmentp" name="challanattachmentp" value="{{$tempeducation['challanattachment']}}">
                                        @endif
                                        <div class="row" style="line-height:2em;">
                                            <div class="col-md-4">
                                                <img id="imgchallanattachment"
                                                     @if(isset($tempeducation['challanattachment']) and $tempeducation['challanattachment'] != null)
                                                         src="https://bm.punjab.gov.pk/uploads/challanform/{{ $tempeducation['challanattachment'] }}"
                                                     @endif
                                                     width="50px" alt=""/>
                                                <input type="file" id="challanattachment" name="challanattachment" accept="image/jpeg, image/jpg, image/png"
                                                     onchange="validateFile(this)">
                                            </div>
                                            <div class="col-md-8">
                                                <strong><label class="required" for="challanattachment">فیس چالان منسلک کریں</label></strong>
                                            </div>
                                        </div>
                                      
                                    </div>
                                    <?php } else {
                                    ?>
                                    <div class="col-7">
                                        {{-- <h2 class="fs-title" style="color:#ffffff";>needy Information:</h2> --}}
                                    </div>
                                    <?php
                                    }
                                    ?>
                                    {{-- <div class="col-5">
                <h2 class="steps" style="color:#ffffff";>Step 3 - 4</h2>
            </div> --}}
                                </div>
                            </div>
                            <input type="button" name="next" id="next" class="next action-button" value="Next"/> <input
                                type="button" name="previous" class="previous action-button-previous"
                                value="Previous"/>
                            <!-- <input type="button" name="next" class="next action-button" value="Next" /> <input type="button" name="previous" class="previous action-button-previous" value="Previous" /> -->
                        </fieldset>
                        <fieldset style="display: none;">
                            <div class="container">
                                <div class="form-card">
                                    <div class="row">
                                        <div class="col-5 mt-3">
                                            <h2 class="steps" style="text-align:left;color:#1B5400;">Step 3 - 5</h2>
                                        </div>
                                        <div class="col-7 mt-3">
                                            <h2 class="fs-title" style="color:black;">خاندان کی تفصیل</h2>
                                        </div>
                                    </div>
                                    <br>
                                    <br>
                                    <input type="hidden" id="user_id" name="user_id"
                                           value="{{ $users->id }}">
                                    <div class="form-row">
                                        <div class="form-holder col-lg-12" id="childdetail" style=" width:100%;">
                                            <label for="children" class=""><u>آپ کے خاندان کی تفصیل</u></label>
                                            <div class="" style="align-content:center;">
                                                <div class="table-responsive" style="overflow:auto">
                                                    <table id="test-table" class="table table-condensed">
                                                        <thead>
                                                        <tr>
                                                            <th style="text-align: right;" class="">رشتہ</th>
                                                            <th style="text-align: right;"class="">نام</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody id="test-body">
                                                        @if(count($temprelatives) > 0)
                                                            @foreach ($temprelatives as $key => $value)
                                                                <input type="hidden" name="tempRelativeId[]"
                                                                       value="{{$value->id}}"/>
                                                                <tr id="row{{$key}}">
                                                                    <td>
                                                                        <select id="famrelation" name="rrelation[]" class="form-control"
                                                                                placeholder="">
                                                                            <option disabled selected value
                                                                                    style="text-align: right;" value="">واحد آپشن
                                                                                منتخب
                                                                                کریں
                                                                            </option>
                                                                            <option
                                                                                value="Father" {{ (isset($value->rrelation) and $value->rrelation ===  'Father')? " selected" : "" }}>
                                                                                Father
                                                                            </option>
                                                                            <option
                                                                                value="Mother" {{ (isset($value->rrelation) and $value->rrelation ===  'Mother')? " selected" : "" }}>
                                                                                Mother
                                                                            </option>
                                                                            <option
                                                                                value="Son" {{ (isset($value->rrelation) and $value->rrelation ===  'Son')? " selected" : "" }}>
                                                                                Son
                                                                            </option>
                                                                            <option
                                                                                value="Wife" {{ (isset($value->rrelation) and $value->rrelation ===  'Wife')? " selected" : "" }}>
                                                                                Wife
                                                                            </option>
                                                                            <option
                                                                                value="Husband" {{ (isset($value->rrelation) and $value->rrelation ===  'Husband')? " selected" : "" }}>
                                                                                Husband
                                                                            </option>
                                                                            <option
                                                                                value="Daughter" {{ (isset($value->rrelation) and $value->rrelation ===  'Daughter')? " selected" : "" }}>
                                                                                Daughter
                                                                            </option>
                                                                            <option
                                                                                value="Brother" {{ (isset($value->rrelation) and $value->rrelation ===  'Brother')? " selected" : "" }}>
                                                                                Brother
                                                                            </option>
                                                                            <option
                                                                                value="Sistet" {{ (isset($value->rrelation) and $value->rrelation ===  'Sister')? " selected" : "" }}>
                                                                                Sister
                                                                            </option>
                                                                        </select>
                                                                    </td>
                                                                    <td>
                                                                        <input id="famname" name='rname[]' class="form-control"
                                                                               type='text' placeholder="نام" size="14"
                                                                               style="text-align: right;" 
                                                                               @if(isset($value->rname) and $value->rname != null)
                                                                                   value="{{$value->rname}}"
                                                                            @endif
                                                                        />
                                                                    </td>
                                                                </tr>
                                                                <tr id="row{{$key}}">
                                                                    <th style="text-align: right;" class="">عمر</th>
                                                                    <th style="text-align: right;" class="">پیشہ</th>
                                                                </tr>
                                                                <tr id="row{{$key}}">
                                                                    <td>
                                                                        <select id="famage" name="rage[]" class="form-control"
                                                                                placeholder=""
                                                                                style="text-align: right;">
                                                                            <option disabled selected
                                                                                    style="text-align: right;">واحد آپشن
                                                                                منتخب
                                                                                کریں
                                                                            </option>
                                                                            <option
                                                                                value="0-5" {{ (isset($value->rage)and $value->rage ===  '0-5')? " selected" : "" }}>
                                                                                0-5
                                                                            </option>
                                                                            <option
                                                                                value="6-10" {{ (isset($value->rage)and $value->rage ===  '6-10')? " selected" : "" }}>
                                                                                6-10
                                                                            </option>
                                                                            <option
                                                                                value="11-15" {{ (isset($value->rage)and $value->rage ===  '11-15')? " selected" : "" }}>
                                                                                11-15
                                                                            </option>
                                                                            <option
                                                                                value="16-20" {{ (isset($value->rage)and $value->rage ===  '16-20')? " selected" : "" }}>
                                                                                16-20
                                                                            </option>
                                                                            <option
                                                                                value="21-25" {{ (isset($value->rage)and $value->rage ===  '21-25')? " selected" : "" }}>
                                                                                21-25
                                                                            </option>
                                                                            <option
                                                                                value="26-30" {{ (isset($value->rage)and $value->rage ===  '26-30')? " selected" : "" }}>
                                                                                26-30
                                                                            </option>
                                                                            <option
                                                                                value="31-35" {{ (isset($value->rage)and $value->rage ===  '31-35')? " selected" : "" }}>
                                                                                31-35
                                                                            </option>
                                                                            <option
                                                                                value="36-40" {{ (isset($value->rage)and $value->rage ===  '36-40')? " selected" : "" }}>
                                                                                36-40
                                                                            </option>
                                                                            <option
                                                                                value="41-45" {{ (isset($value->rage)and $value->rage ===  '41-45')? " selected" : "" }}>
                                                                                41-45
                                                                            </option>
                                                                            <option
                                                                                value="46-50" {{ (isset($value->rage)and $value->rage ===  '46-50')? " selected" : "" }}>
                                                                                46-50
                                                                            </option>
                                                                            <option
                                                                                value="51-55" {{ (isset($value->rage)and $value->rage ===  '51-55')? " selected" : "" }}>
                                                                                51-55
                                                                            </option>
                                                                            <option
                                                                                value="56-60" {{ (isset($value->rage)and $value->rage ===  '56-60')? " selected" : "" }}>
                                                                                56-60
                                                                            </option>
                                                                            <option
                                                                                value="61-65" {{ (isset($value->rage)and $value->rage ===  '61-65')? " selected" : "" }}>
                                                                                61-65
                                                                            </option>
                                                                            <option
                                                                                value="66-70" {{ (isset($value->rage)and $value->rage ===  '66-70')? " selected" : "" }}>
                                                                                66-70
                                                                            </option>
                                                                            <option
                                                                                value="71-75" {{ (isset($value->rage)and $value->rage ===  '71-75')? " selected" : "" }}>
                                                                                71-75
                                                                            </option>
                                                                            <option
                                                                                value="76-100" {{ (isset($value->rage)and $value->rage ===  '76-100')? " selected" : "" }}>
                                                                                76-100
                                                                            </option>
                                                                            <option
                                                                                value="101-120" {{ (isset($value->rage)and $value->rage ===  '101-120')? " selected" : "" }}>
                                                                                101-120
                                                                            </option>
                                                                        </select>
                                                                    </td>
                                                                    <td>
                                                                        <input id="famoccupation" name='roccupation[]' class="form-control"
                                                                               type='text' placeholder="پیشہ" size="14"
                                                                               style="text-align: right;"
                                                                               @if(isset($value->roccupation) and $value->roccupation != null)
                                                                                   value="{{$value->roccupation}}"
                                                                            @endif
                                                                        />
                                                                    </td>
                                                                </tr>
                                                                <tr id="row{{$key}}">
                                                                    <th style="text-align: right;" class="">تعلیم</th>
                                                                    <th style="text-align: right;" class="">ماہانہ آمدنی</th>
                                                                </tr>
                                                                <tr id="row{{$key}}">
                                                                    <td>
                                                                        <select id="fameducation" name="reducation[]" class="form-control"
                                                                                placeholder="">
                                                                            <option disabled selected
                                                                                    style="text-align: right;" value="">واحد آپشن
                                                                                منتخب
                                                                                کریں
                                                                            </option>
                                                                            <option
                                                                                value="18" {{ (isset($value->reducation)and $value->reducation ===  '18')? " selected" : "" }}>
                                                                                18 Years
                                                                            </option>
                                                                            <option
                                                                                value="16" {{ (isset($value->reducation)and $value->reducation ===  '16')? " selected" : "" }}>
                                                                                16 Years
                                                                            </option>
                                                                            <option
                                                                                value="14" {{ (isset($value->reducation)and $value->reducation ===  '14')? " selected" : "" }}>
                                                                                14 Years
                                                                            </option>
                                                                            <option
                                                                                value="12" {{ (isset($value->reducation)and $value->reducation ===  '12')? " selected" : "" }}>
                                                                                12 Years
                                                                            </option>
                                                                            <option
                                                                                value="10" {{ (isset($value->reducation)and $value->reducation ===  '10')? " selected" : "" }}>
                                                                                10 Years
                                                                            </option>
                                                                            <option
                                                                                value="8" {{ (isset($value->reducation)and $value->reducation ===  '8')? " selected" : "" }}>
                                                                                8 Years
                                                                            </option>
                                                                            <option
                                                                                value="5" {{ (isset($value->reducation)and $value->reducation ===  '5')? " selected" : "" }}>
                                                                                5 Years
                                                                            </option>
                                                                            <option
                                                                                value="4" {{ (isset($value->reducation)and $value->reducation ===  '4')? " selected" : "" }}>
                                                                                4 Years
                                                                            </option>
                                                                            <option
                                                                                value="3" {{ (isset($value->reducation)and $value->reducation ===  '3')? " selected" : "" }}>
                                                                                3 Years
                                                                            </option>
                                                                            <option
                                                                                value="2" {{ (isset($value->reducation)and $value->reducation ===  '2')? " selected" : "" }}>
                                                                                2 Years
                                                                            </option>
                                                                            <option
                                                                                value="1" {{ (isset($value->reducation)and $value->reducation ===  '1')? " selected" : "" }}>
                                                                                1 Years
                                                                            </option>
                                                                            <option
                                                                                value="Prep" {{ (isset($value->reducation)and $value->reducation ===  'Prep')? " selected" : "" }}>
                                                                                Prep
                                                                            </option>
                                                                            <option
                                                                                value="Nursery" {{ (isset($value->reducation)and $value->reducation ===  'Nursery')? " selected" : "" }}>
                                                                                Nursery
                                                                            </option>
                                                                            <option
                                                                                value="None" {{ (isset($value->reducation)and $value->reducation ===  'None')? " selected" : "" }}>
                                                                                None
                                                                            </option>
                                                                        </select>
                                                                    </td>
                                                                    <td>
                                                                        <select id="famincome" name="rincome[]" class="form-control"
                                                                                placeholder="">
                                                                            <option disabled selected
                                                                                    style="text-align: right;" value="">واحد آپشن
                                                                                منتخب
                                                                                کریں
                                                                            </option>
                                                                            <option
                                                                                value="0" {{ (isset($value->rincome)and $value->rincome ===  '0')? " selected" : "" }}>
                                                                                0
                                                                            </option>
                                                                            <option
                                                                                value="1-20k" {{ (isset($value->rincome)and $value->rincome ===  '1-20k')? " selected" : "" }}>
                                                                                1-20k
                                                                            </option>
                                                                            <option
                                                                                value="21k-40k" {{ (isset($value->rincome)and $value->rincome ===  '21k-40k')? " selected" : "" }}>
                                                                                21k-40k
                                                                            </option>
                                                                            <option
                                                                                value="41k-60k" {{ (isset($value->rincome)and $value->rincome ===  '41k-60k')? " selected" : "" }}>
                                                                                41k-60k
                                                                            </option>
                                                                            <option
                                                                                value="61k and above" {{ (isset($value->rincome)and $value->rincome ===  '61k and above')? " selected" : "" }}>
                                                                                61k and
                                                                                above
                                                                            </option>
                                                                        </select>
                                                                    </td>
                                                                </tr>
                                                                <tr id="row{{$key}}">
                                                                    @if($key !=0)
                                                                        <td><input class="delete-row btn btn-primary"
                                                                                   type="button" value="Delete"/></td>
                                                                    @else
                                                                        <td style="text-align: center;">
                                                                        </td>
                                                                    @endif
                                                                </tr>
                                                            @endforeach
                                                        @else
                                                            <tr id="row">
                                                                <td>
                                                                    <select id="famrelation" name="rrelation[]" class="form-control"
                                                                            placeholder="">
                                                                        <option disabled selected value
                                                                                style="text-align: right;" value="">واحد آپشن
                                                                            منتخب
                                                                            کریں
                                                                        </option>
                                                                        <option value="Father">Father</option>
                                                                        <option value="Mother">Mother</option>
                                                                        <option value="Son">Son</option>
                                                                        <option value="Wife">Wife</option>
                                                                        <option value="Husband">Husband</option>
                                                                        <option value="Daughter">Daughter</option>
                                                                        <option value="Brother">Brother</option>
                                                                        <option value="Sistet">Sister</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <input id="famname" name='rname[]' class="form-control"
                                                                           value='' type='text'
                                                                           placeholder="نام" size="14"
                                                                           style="text-align: right;"/>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th style="text-align: right;" class="">عمر</th>
                                                                <th style="text-align: right;" class="">پیشہ</th>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <select id="famage" name="rage[]" class="form-control"
                                                                            placeholder="" style="text-align: right;">
                                                                        <option disabled selected
                                                                                style="text-align: right;"  value="">واحد آپشن
                                                                            منتخب
                                                                            کریں
                                                                        </option>
                                                                        <option value="0-5">0-5</option>
                                                                        <option value="6-10">6-10</option>
                                                                        <option value="11-15">11-15</option>
                                                                        <option value="16-20">16-20</option>
                                                                        <option value="21-25">21-25</option>
                                                                        <option value="26-30">26-30</option>
                                                                        <option value="31-35">31-35</option>
                                                                        <option value="36-40">36-40</option>
                                                                        <option value="41-45">41-45</option>
                                                                        <option value="46-50">46-50</option>
                                                                        <option value="51-55">51-55</option>
                                                                        <option value="56-60">56-60</option>
                                                                        <option value="61-65">61-65</option>
                                                                        <option value="66-70">66-70</option>
                                                                        <option value="71-75">71-75</option>
                                                                        <option value="76-100">76-100</option>
                                                                        <option value="101-120">101-120</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <input id="famoccupation" name='roccupation[]' class="form-control"
                                                                           value='' type='text' placeholder="پیشہ"
                                                                           size="14" style="text-align: right;"/>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th style="text-align: right;" class="">تعلیم</th>
                                                                <th style="text-align: right;" class="">ماہانہ آمدنی</th>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <select  id="fameducation" name="reducation[]" class="form-control"
                                                                            placeholder="">
                                                                        <option disabled selected
                                                                                style="text-align: right;" value="">واحد آپشن
                                                                            منتخب
                                                                            کریں
                                                                        </option>
                                                                        <option value="18">18 Years</option>
                                                                        <option value="16">16 Years</option>
                                                                        <option value="14">14 Years</option>
                                                                        <option value="12">12 Years</option>
                                                                        <option value="10">10 Years</option>
                                                                        <option value="8">8 Years</option>
                                                                        <option value="5">5 Years</option>
                                                                        <option value="4">4 Years</option>
                                                                        <option value="3">3 Years</option>
                                                                        <option value="2">2 Years</option>
                                                                        <option value="1">1 Years</option>
                                                                        <option value="Prep">Prep</option>
                                                                        <option value="Nursery">Nursery</option>
                                                                        <option value="None">None</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select id="famincome" name="rincome[]" class="form-control"
                                                                            placeholder="">
                                                                        <option disabled selected
                                                                                style="text-align: right;" value="">واحد آپشن
                                                                            منتخب
                                                                            کریں
                                                                        </option>
                                                                        <option value="0">0</option>
                                                                        <option value="1-20k">1-20k</option>
                                                                        <option value="21k-40k">21k-40k</option>
                                                                        <option value="41k-60k">41k-60k</option>
                                                                        <option value="61k and above">61k and above
                                                                        </option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="text-align: center;">
                                                                </td>
                                                            </tr>
                                                        @endif
                                                        </tbody>
                                                    </table>
                                                    <input id='add-row' class='btn' type='button'
                                                           style="font-weight:700;" value='مزید شامل کریں'/>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <br>
                                </div>
                            </div>
                            <input type="button" id="next" name="next" class="next action-button"
                                   value="Next"/>
                            <input type="button" name="previous" class="previous action-button-previous"
                                   value="Previous"/>
                        </fieldset>
                        <fieldset style="display: none;">
                            <div class="container">
                                <div class="form-card">
                                    <div class="row">
                                        <div class="col-5 mt-3">
                                            <h2 class="steps" style="text-align:left;color:#1B5400;">Step 2 - 5</h2>
                                        </div>
                                        <div class="col-7 mt-3">
                                            <h2 class="fs-title" style="color:black;">ذاتی معلومات</h2>
                                        </div>
                                    </div>
                                    <br>
                                    <br>
                                    <input type="hidden" id="user_id" name="user_id"
                                           value="{{ $users->id }}">
                                    {{-- Profile Image --}}


                                     @if(isset($temp['image']) and $temp['image'] != null)
                                        <input type="hidden" id="imagep" name="imagep" value="{{$temp['image']}}">
                                        @else
                                        <input type="hidden" id="imagep" name="imagep" value="">
                                        @endif

                                    <div class="row">
                                        <div class="col-md-6">
                                        </div>
                                        <div class="col-md-6">
                                            <label><b>اپنی تصویر اپ لوڈ کریں۔</b></label><br>
                                            <!-- partial:index.partial.html -->
                                            <img id="image1"
                                                @if(isset($temp['image']) && $temp['image'] != null)
                                                    src="https://bm.punjab.gov.pk/uploads/profileimage/{{ $temp['image'] }}"
                                                @else
                                                    src="http://placehold.it/180"
                                                @endif
                                                width="127px"
                                                alt=""/>
                                            <input type="file" id="image" name="image" style="width: 70%;" accept="image/jpeg, image/jpg, image/png"

                                                   onchange="validateFile(this)"
                                                   @if(isset($temp['image']) && $temp['image'] != null)
                                                       value="{{ asset('https://bm.punjab.gov.pk/uploads/profileimage/'.$temp['image']) }}"
                                                @endif
                                            />
                                        </div>
                                    </div>
                                    <!-----select category in dropdown--------->
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div id="radioButtons">
                                                <label class="required"><b>کوئی معذوری</b></label><br>
                                                <div class="form-check form-check-inline"
                                                     style="margin-left:30px; line-height: 1.5;">
                                                    <input onchange="yesnoCheck3(this);" class="form-check-input"
                                                           name="disable" type="radio" id="disable" value="Yes"
                                                        {{ (isset($temp['disable'])and $temp['disable'] === 'Yes')? "checked" : "" }}
                                                    >
                                                    <label class="form-check-label" for="Yes"
                                                           style="margin-bottom: 25px;">جی ہاں</label><br>
                                                </div>
                                                <br>
                                                <div class="form-check form-check-inline"
                                                     style="margin-left:30px;line-height: 1.5;">
                                                    <input onchange="yesnoCheck3(this);" class="form-check-input"
                                                           name="disable" type="radio" id="disable2" value="No"
                                                        {{ (isset($temp['disable'])and $temp['disable'] === 'No')? "checked" : "" }}
                                                    >
                                                    <label class="form-check-label" for="No"
                                                           style="margin-bottom: 25px;">نہیں</label><br>
                                                </div>
                                                <br>
                                            </div>
                                            @error('disable')
                                            <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row" style="margin-top:20px;">
                                        <div id="reg" class="col-8" style="display:none">
                                            <h5>اگر معذوری ہے تو اپنارجسٹریشن نمبر درج کریں۔</h5>
                                        </div>
                                    </div>
                                    <br>
                                    <div style="color:red" id="result"></div>
                                    <div class="row" style="margin-top:10px;">
                                        <div class="col-2" style="display:none" id="regnum">
                                            <p>PCRDP</p>
                                        </div>
                                        <?php
                                        if (isset($temp['pcrdp']) and $temp['pcrdp'] != '') {
                                            $pcrdp = explode('/', $temp['pcrdp']);
                                            $pb = explode('-', $pcrdp[3]);
                                        }
                                        ?>
                                        <div class="col-2">
                                            <select class="form-control" id="regdt" name="regdt"
                                                    style="display:none">
                                                <option value="">Select</option>
                                                @foreach (App\Models\Regdt::all() as $key => $value)
                                                    <option
                                                        value="{{ $value->name }}" {{ (isset($pcrdp) and $pcrdp[1] === $value->name)? " selected" : "" }}
                                                    >{{ $value->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-2">
                                            <select class="form-control" id="regd" name="regd"
                                                    style="display:none">
                                            </select>
                                        </div>
                                        <div class="col-2">
                                            <select class="form-control" id="regb" name="regb"
                                                    style="display:none">
                                            </select>
                                        </div>
                                        <div class="col-1">
                                            <p style="display:none;" id="pb">-PB-</p>
                                        </div>
                                        <div class="col-2">
                                            <input type="number" placeholder="Type Registration Number"
                                                   class="form-control" id="regn" name="regn" style="display:none"
                                                   @if(isset($pb) and isset($pb[2]))
                                                       value="{{ $pb[2] }}"
                                                @endif
                                            >
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <div class="form-group">
                                                    <strong><label for="district"
                                                                   style="text-align: right;">ضلع</label></strong>
                                                    @foreach ($district as $dist)
                                                        @if ($users->district_id == $dist->id)
                                                            <input readonly type="text" class="form-control"
                                                                   value="{{ $dist->dname }}" {{ (isset($temp['district'])and $temp['district'] === $dist->id )? " selected" : "" }}>
                                                            <input readonly type="hidden" class="form-control"
                                                                   id="district" name="district"
                                                                   value="{{ $dist->id }}" {{ (isset($temp['district'])and $temp['district'] === $dist->id )? " selected" : "" }}>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <div class="form-group">
                                                    <strong><label for="tehsil"
                                                                   style="text-align: right;">تحصیل</label></strong>
                                                    @foreach ($tehsil as $teh)
                                                        @if ($users->tehsil_id == $teh->id)
                                                            <input readonly type="text" class="form-control"
                                                                   value="{{ $teh->tname }}"{{ (isset($temp['tehsil'])and $temp['tehsil'] === $teh->id )? " selected" : "" }}>
                                                            <input readonly type="hidden" class="form-control"
                                                                   id="tehsil" name="tehsil"
                                                                   value="{{ $teh->id }}"{{ (isset($temp['tehsil'])and $temp['tehsil'] === $teh->id )? " selected" : "" }}>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="form-group">
                                                    <strong><label class="required" for="applicantname"
                                                                   style="text-align: right;">پورا نام</label></strong>
                                                    <input readonly type="text" class="form-control"
                                                           id="applicantname" name="applicantname"
                                                           value="{{ $users->name }}">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="form-group">
                                                    <strong><label class="required" for="contact"
                                                                   style="text-align: right;">رابطہ
                                                            نمبر</label></strong>
                                                    <input readonly type="text" class="form-control" id="contact"
                                                           name="contact" value="{{ $users->contact }}">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="form-group">
                                                    <strong><label class="required" for="cnic"
                                                                   style="text-align: right;">شناختی کارڈ/بے
                                                            فارم</label></strong>
                                                    <input readonly type="number" class="form-control" id="cnic"
                                                           name="cnic" value="{{ $users->cnic }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="form-group">
                                                    <strong><label for="fathername"
                                                                   style="text-align: right;">والد/سرپرست کا نام</label></strong>
                                                    <input type="text" class="form-control" id="fathername"
                                                           name="fathername"
                                                           placeholder=""
                                                           @if(isset($temp['fathername']) and $temp['fathername'] != null)
                                                               value="{{ $temp['fathername'] }}"
                                                        @endif
                                                    >
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="form-group">
                                                    <strong><label class="required" for="dob"
                                                                   style="text-align: right;">تاریخ
                                                            پیدائش</label></strong>
                                                    <input type="date" class="form-control" id="dob"
                                                           name="dob"
                                                           @if(isset($temp['dob']) and $temp['dob'] != null)
                                                               value="{{ $temp['dob'] }}"
                                                        @endif>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <strong><label class="required" for="age"
                                                               style="text-align: right;">عمر</label></strong>
                                                <select type="text" name="agegroup" class="form-control"
                                                        id="agegroup" placeholder="">
                                                    <option disabled selected value>واحد آپشن منتخب کریں</option>
                                                    <option {{ (isset($temp['agegroup'])and $temp['agegroup'] === '5-10' )? " selected" : "" }}>
                                                        5-10
                                                    </option>
                                                    <option {{ (isset($temp['agegroup'])and $temp['agegroup'] === '11-15' )? " selected" : "" }}>
                                                        11-15
                                                    </option>
                                                    <option {{ (isset($temp['agegroup'])and $temp['agegroup'] === '16-20' )? " selected" : "" }}>
                                                        16-20
                                                    </option>
                                                    <option {{ (isset($temp['agegroup'])and $temp['agegroup'] === '21-25' )? " selected" : "" }}>
                                                        21-25
                                                    </option>
                                                    <option {{ (isset($temp['agegroup'])and $temp['agegroup'] === '26-30' )? " selected" : "" }}>
                                                        26-30
                                                    </option>
                                                    <option {{ (isset($temp['agegroup'])and $temp['agegroup'] === '31-35' )? " selected" : "" }}>
                                                        31-35
                                                    </option>
                                                    <option {{ (isset($temp['agegroup'])and $temp['agegroup'] === '36-40' )? " selected" : "" }}>
                                                        36-40
                                                    </option>
                                                    <option {{ (isset($temp['agegroup'])and $temp['agegroup'] === '41-45' )? " selected" : "" }}>
                                                        41-45
                                                    </option>
                                                    <option {{ (isset($temp['agegroup'])and $temp['agegroup'] === '46-50' )? " selected" : "" }}>
                                                        46-50
                                                    </option>
                                                    <option {{ (isset($temp['agegroup'])and $temp['agegroup'] === '51-55' )? " selected" : "" }}>
                                                        51-55
                                                    </option>
                                                    <option {{ (isset($temp['agegroup'])and $temp['agegroup'] === '56-60' )? " selected" : "" }}>
                                                        56-60
                                                    </option>
                                                    <option {{ (isset($temp['agegroup'])and $temp['agegroup'] === '61-65' )? " selected" : "" }}>
                                                        61-65
                                                    </option>
                                                    <option {{ (isset($temp['agegroup'])and $temp['agegroup'] === '66-70' )? " selected" : "" }}>
                                                        66-70
                                                    </option>
                                                    <option {{ (isset($temp['agegroup'])and $temp['agegroup'] === '71-75' )? " selected" : "" }}>
                                                        71-75
                                                    </option>
                                                    <option {{ (isset($temp['agegroup'])and $temp['agegroup'] === '76-80' )? " selected" : "" }}>
                                                        76-80
                                                    </option>
                                                    <option {{ (isset($temp['agegroup'])and $temp['agegroup'] === '81-85' )? " selected" : "" }}>
                                                        81-85
                                                    </option>
                                                    <option {{ (isset($temp['agegroup'])and $temp['agegroup'] === '86-90' )? " selected" : "" }}>
                                                        86-90
                                                    </option>
                                                    <option {{ (isset($temp['agegroup'])and $temp['agegroup'] === '91-95' )? " selected" : "" }}>
                                                        91-95
                                                    </option>
                                                    <option {{ (isset($temp['agegroup'])and $temp['agegroup'] === '96-100' )? " selected" : "" }}>
                                                        96-100
                                                    </option>
                                                    <option {{ (isset($temp['agegroup'])and $temp['agegroup'] === '101-105' )? " selected" : "" }}>
                                                        101-105
                                                    </option>
                                                    <option {{ (isset($temp['agegroup'])and $temp['agegroup'] === '106-110' )? " selected" : "" }}>
                                                        106-110
                                                    </option>
                                                    <option {{ (isset($temp['agegroup'])and $temp['agegroup'] === '111-120' )? " selected" : "" }}>
                                                        111-120
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="form-group">
                                                    <strong><label class="required" for="gender"
                                                                   style="text-align: right;">جنس</label></strong>
                                                                   <select type="text" name="gender" class="form-control"
                                                                   id="gender" placeholder="">
                                                               <option disabled selected value>واحد آپشن منتخب کریں</option>
                                                               @if($name == '1' || $name == '3' || $name == '4' )
                                                                   <option{{ (isset($temp['gender'])and $temp['gender'] === 'Male' )? " selected" : "" }}>
                                                                       Male
                                                                   </option>
                                                               @endif
                                                               @if($name != '8')
                                                              
                                                               <option{{ (isset($temp['gender'])and $temp['gender'] === 'Female' )? " selected" : "" }}>
                                                                   Female
                                                               </option>
                                                               @endif
                                                               @if($name != '2')
                                                                   <option{{ (isset($temp['gender'])and $temp['gender'] === 'Transgender' )? " selected" : "" }}>
                                                                       Transgender
                                                                   </option>
                                                               @endif
                                                           </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="form-group">
                                                    <strong><label class="required" for="parentincome"
                                                                   style="text-align: right;">آپ کی ماہانہ آمدنی</label></strong>
                                                    <!-- <input type="text" class="form-control" id="parentincome" name="parentincome" placeholder="Enter Address"> -->
                                                    <select name="yourincome" class="form-control" id="yourincome"
                                                            placeholder="">
                                                        <option disabled selected value>واحد آپشن منتخب کریں</option>
                                                        <option {{ (isset($temp['yourincome'])and $temp['yourincome'] === '0' )? " selected" : "" }}>
                                                            0
                                                        </option>
                                                        <option {{ (isset($temp['yourincome'])and $temp['yourincome'] === '1-20k' )? " selected" : "" }}>
                                                            1-20k
                                                        </option>
                                                        <option {{ (isset($temp['yourincome'])and $temp['yourincome'] === '21k-40k' )? " selected" : "" }}>
                                                            21k-40k
                                                        </option>
                                                        <option {{ (isset($temp['yourincome'])and $temp['yourincome'] === '41k-60k' )? " selected" : "" }}>
                                                            41k-60k
                                                        </option>
                                                        <option {{ (isset($temp['yourincome'])and $temp['yourincome'] === '60k and above' )? " selected" : "" }}>
                                                            60k and above
                                                        </option>
                                                    </select>
                                                    @error('yourincome')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="form-group">
                                                    <strong><label class="required" for="parentincome"
                                                                   style="text-align: right;">والدین کی
                                                            آمدنی</label></strong>
                                                    <!-- <input type="text" class="form-control" id="parentincome" name="parentincome" placeholder="Enter Address"> -->
                                                    <select name="parentincome" class="form-control" id="parentincome"
                                                            placeholder="">
                                                        <option disabled selected value>واحد آپشن منتخب کریں</option>
                                                        <option {{ (isset($temp['parentincome'])and $temp['parentincome'] === '0' )? " selected" : "" }}>
                                                            0
                                                        </option>
                                                        <option {{ (isset($temp['parentincome'])and $temp['parentincome'] === '1-20k' )? " selected" : "" }}>
                                                            1-20k
                                                        </option>
                                                        <option {{ (isset($temp['parentincome'])and $temp['parentincome'] === '21k-40k' )? " selected" : "" }}>
                                                            21k-40k
                                                        </option>
                                                        <option {{ (isset($temp['parentincome'])and $temp['parentincome'] === '41k-60k' )? " selected" : "" }}>
                                                            41k-60k
                                                        </option>
                                                        <option {{ (isset($temp['parentincome'])and $temp['parentincome'] === '61k and above' )? " selected" : "" }}>
                                                            61k and above
                                                        </option>
                                                    </select>
                                                    @error('parentincome')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <div class="form-group">
                                                    <strong><label class="required" for="address"
                                                                   style="text-align: right;">موجودہ
                                                            پتہ</label></strong>
                                                    <input type="text" class="form-control" id="present"
                                                           name="address" placeholder=""
                                                           @if(isset($temp['address']) and $temp['address'] != null)
                                                               value="{{ $temp['address'] }}"
                                                        @endif
                                                    >
                                                    @error('address')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <div class="form-group">
                                                    <strong><label class="required" for="paddress"
                                                                   style="text-align: right;">مستقل پتہ</label></strong>
                                                    <input type="text" class="form-control" id="permanent"
                                                           name="paddress" placeholder=""
                                                           @if(isset($temp['paddress']) and $temp['paddress'] != null)
                                                               value="{{ $temp['paddress'] }}"
                                                           @endif
                                                           required>
                                                    @error('paddress')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                        </div>
                                        <div class="col-md-6">
                                            <strong><label class="required" for="reg_date"
                                                           style="text-align: right;">تاریخ درخواست</label></strong>
                                                           <?php
                                                           $currentDate = date('Y-m-d')
                                                           ?>
                                            <input type="date" readonly class="form-control" id="reg_date"
                                                   name="reg_date"
                                                   @if(isset($temp['reg_date']) and $temp['reg_date'] != null)
                                                       value="{{ $temp['reg_date'] }}"
                                                    @else
                                                    value="{{$currentDate}}"
                                                   @endif
                                                   >
                                               <script>
                                                  if(temp['reg_date'] && temp['reg_date'] != null && temp['reg_date'] != 'undefine' ) {
                                                    document.getElementById('reg_date').value = temp['reg_date'];
                                                } else {
                                                    // Get today's date
                                                    let today = new Date();
                                                    // Format date to YYYY-MM-DD (required by input type="date")
                                                    let formattedDate = today.toISOString().substr(0, 10);
                                                    // Set the value of the input field
                                                    document.getElementById('reg_date').value = formattedDate;
                                                }

                                            </script>
                                        </div>
                                    </div>
                                    <label style="text-align:right;"><b> نوٹ: ان درخواست گزار کو ترجیح دی جائے گی جنہیں
                                            حکومت کی طرف سے کوئی اور سہولت میسر نہیں *</b></label>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <div class="form-group">
                                                    <div id="radioButtons">
                                                        <label class="" for="service" style=""><b
                                                                class="required">کوئی سرکاری خدمات حاصل
                                                                ہیں</b></label><br>
                                                        <div class="form-check form-check-inline"
                                                             style="margin-left:30px; line-height: 0.5;">
                                                            <input onchange="yesnoCheck22(this);"
                                                                   class="form-check-input" name="service" type="radio"
                                                                   id="serviceyes" value="Yes"
                                                                {{ (isset($temp['service'])and $temp['service'] === 'Yes')? "checked" : "" }}>
                                                            <label class="form-check-label" for="service"
                                                                   style="margin-bottom: 25px;">جی ہاں</label><br>
                                                        </div>
                                                        <br>
                                                        <div class="form-check form-check-inline"
                                                             style="margin-left:30px; line-height: 0.5;">
                                                            <input onchange="yesnoCheck22(this);"
                                                                   class="form-check-input" name="service" type="radio"
                                                                   id="serviceno" value="No"
                                                                {{ (isset($temp['service'])and $temp['service'] === 'No')? "checked" : "" }}>
                                                            <label class="form-check-label" for="service"
                                                                   style="margin-bottom: 25px;">نہیں</label><br>
                                                        </div>
                                                        <br>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                        </div>
                                        <div class="col-md-6">
                                            <strong><label for="otherservice" name="otherser" id="otherser"
                                                           style="display:none;">سرکاری خدمات</label></strong>
                                            <select multiple class="select2-multiple form-control" id="otherservice"
                                                    placeholder="Select Multiple Option" name="otherservice[]"
                                                    multiple="multiple" style="display:none">
                                                <!-- <select name="otherservice" class="form-control" id="otherservice" style = "display:none"> -->
                                                <option disabled selected value style="text-align: right;"> ایک سے زیادہ
                                                    منتخب کر سکتے ہیں
                                                </option>
                                                <!-- <option  id="devices" name="devices[]"  value="{{ $value->name }}">{{ $value->name }}</option> -->
                                                <option value="Health Card" style="text-align: right;">Health Card
                                                </option>
                                                <option value="Khidmat Card" style="text-align: right;">Khidmat Card
                                                </option>
                                                <option value="Government Job" style="text-align: right;">Government Job
                                                </option>
                                                <option value="Ehsaas Program" style="text-align: right;">Ehsaas Program
                                                </option>
                                                <option value="BISP" style="text-align: right;">BISP</option>
                                                <option value="Bait-ul-Maal" style="text-align: right;">Bait-ul-Maal
                                                </option>
                                                <option value="Other" style="text-align: right;">Other</option>
                                            </select>
                                        </div>
                                    </div>
                                    <br>

<!------------------------------------------Admin start-------------------------------------------------------------------->
<!-- zakat check -->
 <input type="hidden" name="zakatcheck" value="{{$zakatcheck}}"> 


     <div class="row" >
    <div class="col-md-12">
        <div class="form-group" id="locationContent" style="display: none;">
            <div id="radioButtons">
                <label><b>کیا آپ سوشل ویلفیئر اور بیت المال لاہور سے درخواست بھرتے ہیں؟</b></label><br>

                <div class="form-check form-check-inline" style="margin-left:30px;">
                    <input onchange="yesnoCheckadmin(this);" class="form-check-input" name="dgoffice" type="radio" id="dgofficeno" value="0">
                    <label class="form-check-label" for="dgofficeno">نہیں</label><br>
                </div>

                <div class="form-check form-check-inline" style="margin-left:30px;">
                    <input onchange="yesnoCheckadmin(this);" class="form-check-input" name="dgoffice" type="radio" id="dgofficeyes" value="Yes">
                    <label class="form-check-label" for="dgofficeyes">جی ہاں</label><br>
                </div>

            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6"></div>
    <div class="col-md-6">
        <strong><label for="under" id="underLabel" style="display:none;">سرکاری خدمات</label></strong>
        <select class="form-control" id="under" name="under" style="display:none">
            <option disabled selected value> ایک منتخب کر سکتے ہیں</option>
            <option value="1">Refer to Admin Committee</option>
            <option value="2">Refer to Ameen</option>
        </select>
    </div>
</div>

<br>
<!--------------------Admin End---------------------------------------------------------------->



                                    <div class="modal " id="exampleModal" data-backdrop="false">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header text-center">
                                                    <h5 class="modal-title text-center" id="exampleModalLabel"
                                                        style="margin-left:200px;">بیان حلفی</h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body"
                                                     style="font-family: Jameel Noori Nastaleeq Regular;">
                                                    بیان حلفی ھے کہ درج بالا کوائف میرے علم کے مطابق بلکل صحیی ھیں اور
                                                    کوئی
                                                    بات پوشیدھ نھیں رکھی گئی۔اگر یہ کوائف غلط پائے جائیں تو میں وصول شدھ
                                                    رقم
                                                    واپس کرنے کا پابند ھوں گا/گی۔میں اقرار کرتا کرتی ھوں کاغزات کی مصدقہ
                                                    نقل
                                                    ایک ماہ کے اندر سیکٹری ضلعی بیت المال کمیٹی کو فراہم کردوں گا/گی
                                                </div>
                                                <div class="modal-footer">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <input class="form-check-input " type="checkbox"
                                                                   id="inlineCheckbox1" value="Yes" name="affidavite"
                                                                {{ (isset($temp['affidavite']) and $temp['affidavite'] === 'Yes' )? " checked" : "" }}>
                                                            <label class="form-check-label" for="inlineCheckbox1"
                                                                   style="margin-left:20px;margin-top:-3px;">Yes</label>
                                                        </div>
                                                        <div class="col-md-2"></div>
                                                        <div class="col-md-4">
                                                            <input class="form-check-input" type="checkbox"
                                                                   id="inlineCheckbox2" value="" name="affidavite"
                                                                   data-dismiss="modal">
                                                            <label class="form-check-label" for="inlineCheckbox2"
                                                                   style="margin-left:20px;margin-top:-3px;">No</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <br>
                                </div>
                            </div>
                            <input type="button" id="next" name="next" class="next action-button"
                                   value="Next"/>
                            <input type="button" name="previous" class="previous action-button-previous"
                                   value="Previous"/>
                        </fieldset>
                        <fieldset style="display:block;">
                            <div class="container">
                                <div class="form-card">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h2 class="steps" style="text-align:left;color:#1B5400;">Step 1 - 5</h2>
                                        </div>
                                        <div class="col-md-6">
                                            <h2 class="fs-title" style="font-size:2rem;color:black;">زمرہ منتخب کریں۔
                                            </h2>
                                        </div>
                                    </div>
                                    <label class="required" style="font-size:1.5rem;"><b>پہلے اپنی کیٹیگری منتخب کریں۔
                                            :</b></label><br>
                                            <div class="row">
                                                <div class="col-md-6">
                                                </div>
                                                <div class="col-md-6">
                                                    <select id="mySelect" class="form-control" name="cat"
                                                            style="height:40px;" onchange="myFunction()">
                                                        <option value="0" style="text-align: right;">واحد آپشن منتخب کریں</option>
                                                        <option class="multiple" value="1"
                                                                style="text-align: right;"<?php if ($name == '1') {
                                                            echo 'selected="selected"';
                                                        } ?>>تعلیمی وظائف
                                                        </option>
                                                        <option class="multiple" value="2"
                                                                style="text-align: right;"<?php if ($name == '2') {
                                                            echo 'selected="selected"';
                                                        } ?>>شادی کے لیے عطیہ
                                                        </option>
                                                        <option class="multiple" value="3"
                                                                style="text-align: right;"<?php if ($name == '3') {
                                                            echo 'selected="selected"';
                                                        } ?>>طبی علاج معالجہ
                                                        </option>
                                                        <option class="multiple" value="4" style="text-align: right;"
                                                        <?php if ($name == '4') {
                                                            echo 'selected="selected"';
                                                        } ?>>
                                                            معذور/ضرورت مند افراد
                                                        </option>
                                                    </select>
                                                    <?php
                                                    //   echo $name;
                                                    ?>
                                                </div>
                                            </div>
                                            
                                </div>
                                <br>
                                <br>
                                <br>
                                <br>
                                <br>
                                <br>
                                <br>
                            </div>
                            @if ($name == '0' || $name == '')
                            @else
                                <input type="submit" form="form1" name="next" class="next action-button" value="Next"/>
                            @endif
                        </fieldset>
                        <input type="hidden" id="stepNumber" name="stepNumber" value="1"/>
                        {{--                        <input type="hidden" id="stepNumber" name="stepNumber" value="1"/>--}}

                        <!---->
                    </form>
                    {{--                    <fieldset>--}}
                    {{--                        <div class="form-card">--}}
                    {{--                            <div class="row">--}}
                    {{--                                <div class="col-7">--}}
                    {{--                                    <h2 class="fs-title">Marriage Grant Form:</h2>--}}
                    {{--                                </div>--}}
                    {{--                                <div class="col-5">--}}
                    {{--                                    <h2 class="steps">Step 3 - 4</h2>--}}
                    {{--                                </div>--}}
                    {{--                            </div>--}}
                    {{--                        </div>--}}

                    {{--                        <input type="button" name="next" class="next action-button" value="Submit" /> <input type="button"--}}
                    {{--                                                                                                             name="previous" class="previous action-button-previous" value="Previous" />--}}
                    {{--                    </fieldset>--}}
                </div>
            </div>
            <div class="col-xs-2 col-sm-2 col-md-2 text-center p-0 mt-3 mb-2"></div>
        </div>
    </div>

    <div class="spanner">
        <div class="loader"></div>
        <p>Please be patient.</p>
    </div>
    <!-- </div> -->
    {{-- Personal Information Image --}}
    <script>
        var datevar;

        function checkdat() {
            // Get today's date
            const todayDate = new Date();
            // Calculate the date 90 days ago from today
            const ninetyDaysAgo = new Date();
            ninetyDaysAgo.setDate(todayDate.getDate() - 90);
            // Get the user-input target date from the HTML input field
            const targetDateInput = document.getElementById('adate');
            const targetDate = new Date(targetDateInput.value);
            // Check if the target date is within the previous 90 days
            if (ninetyDaysAgo <= targetDate && targetDate <= todayDate) {
                alert("The Nikkah date is within the previous 90 days you are eligible to proceed.");
                datevar = 'Yes';
            } else {
                alert("The Nikkah date is not within the previous 90 days you are not eligible to proceed.");
                datevar = 'No'
            }
            console.log(datevar);
        }
    </script>
    <script src='//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js'></script>

    {{-- Progress Bar Script --}}
    <script>
        var temp = {!! json_encode($temp) !!};
        var tempdisable = {!! json_encode($tempdisable) !!};
        var tempeducation = {!! json_encode($tempeducation) !!};
        var tempmarriage = {!! json_encode($tempmarriage) !!};
        var tempmedical = {!! json_encode($tempmedical) !!};
        var district = {!! json_encode($district) !!};
        var tehsil = {!! json_encode($tehsil) !!};
        var urlAssets = 'https://bm.punjab.gov.pk/uploads';
    </script>
<script>
        $(document).ready(function () {
            var current_fs, next_fs, previous_fs;
            var opacity;
            var current = 1;
            var steps = $("fieldset").length;
            setProgressBar(current);
            $(".next").click(function () {
                var yesCheckbox = document.getElementById('disable');
                var noCheckbox = document.getElementById('disable2');
                var modalcheckbox = document.getElementById('inlineCheckbox1');
                var modalcheckbox2 = document.getElementById('inlineCheckbox2');
                var checkyes = document.getElementById('serviceyes');
                var checkno = document.getElementById('serviceno');
                var date = document.getElementById('reg_date');
                var madd = document.getElementById('permanent');
                var add = document.getElementById('present');
                var gen = document.getElementById('gender');
                var yincome = document.getElementById('yourincome');
                var pincome = document.getElementById('parentincome');
                var fname = document.getElementById('fathername');
                var birth = document.getElementById('dob');
                var image = document.getElementById('image');
                var age = document.getElementById('agegroup');
                var regn = document.getElementById('regn');
                
                if (current == 2) {
                    if (date == null && madd == null && add == null && gen == null && yincome ==
                        null && pincome == null && fname == null && birth == null && age == null && regn == null ) {
                        date = madd = add = gen = yincome = pincome = fname = birth = age = regn = '';
                    } else {
                        date = date.value;
                        madd = madd.value;
                        add = add.value;
                        gen = gen.value;
                        yincome = yincome.value;
                        pincome = pincome.value;
                        fname = fname.value;
                        birth = birth.value;
                        age = age.value;
                        regn = regn.value;
                    }
                    if (yesCheckbox.checked && regn == '') {
                        alert('Please Enter Your Pcrdp No')
                    } else {
                        if ((yesCheckbox.checked || noCheckbox.checked) && modalcheckbox.checked && age != '' &&
                            birth != '' && fname != '' && pincome != '' && yincome != '' && gen != '' && add !=
                            '' && madd != '' && date != '' && (checkyes.checked || checkno.checked)) {
                            current_fs = $(this).parent();
                            console.log('za');
                            next_fs = $(this).parent().prev();
                            console.log(current_fs, next_fs);
                            //Add Class Active
                            $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");
                            //show the next fieldset
                            next_fs.show();
                            // console.log(next_fs.show());
                            //hide the current fieldset with style
                            current_fs.animate({
                                opacity: 0
                            }, {
                                step: function (now) {
                                    // for making fielset appear animation
                                    opacity = 1 - now;

                                    // console.log("opacity", opacity);

                                    current_fs.css({
                                        'display': 'none',
                                        'position': 'relative'
                                    });
                                    next_fs.css({
                                        'opacity': opacity
                                    });
                                },
                                duration: 500
                            });
                            setProgressBar(++current);
                        } else if ((yesCheckbox.checked || noCheckbox.checked) && age != '' && birth != '' &&
                            fname != '' && pincome != '' && yincome != '' && gen != '' && add != '' && madd !=
                            '' && date != '' && (checkyes.checked || checkno.checked)) {
                            console.log('in');
                            $('#exampleModal').modal('show');
                        } else {
                            alert('Please fill in all required fields before proceeding.');
                        }
                    }
                }
                // else if(current == 3 ){
                //     var famname=document.getElementById('famname');
                // var famrelation=document.getElementById('famrelation');
                // var famoccupation=document.getElementById('famoccupation');
                // var famage=document.getElementById('famage');
                
                // var famincome=document.getElementById('famincome');
                // var fameducation=document.getElementById('fameducation');
               
                //     if ( famname == null & famage == null & fameducation == null & famincome == null & famoccupation == null & famrelation == null) {
                //         famname='';
                //         famrelation ='';
                //         famoccupation = '';
                //         famage='';
                //         famincome='';
                //         fameducation='';
                //     } else {
                //         famname=famname.value;
                //         famrelation =famrelation.value;
                //         famoccupation=famoccupation.value;
                //         famage=famage.value;
                //         famincome=famincome.value;
                //         fameducation=fameducation.value;
                //     }
                    
                    
                //         if ( famname != '' &&
                //             famrelation != '' && famoccupation != '' && famage != '' && famincome != '' && fameducation != '' ) {
                //                 console.log(famname,famrelation,famage,famoccupation,famincome,fameducation);
                //             current_fs = $(this).parent();
                //             console.log('za');
                //             next_fs = $(this).parent().prev();
                //             console.log(current_fs, next_fs);
                //             //Add Class Active
                //             $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");
                //             //show the next fieldset
                //             next_fs.show();
                //             // console.log(next_fs.show());
                //             //hide the current fieldset with style
                //             current_fs.animate({
                //                 opacity: 0
                //             }, {
                //                 step: function (now) {
                //                     // for making fielset appear animation
                //                     opacity = 1 - now;

                //                     // console.log("opacity", opacity);

                //                     current_fs.css({
                //                         'display': 'none',
                //                         'position': 'relative'
                //                     });
                //                     next_fs.css({
                //                         'opacity': opacity
                //                     });
                //                 },
                //                 duration: 500
                //             });
                //             setProgressBar(++current);
                //         }  else {
                //             alert('Please fill in all required fields before proceeding.');
                //         }
                //     }
                else if (current == 4) {
                    //married
                    var nikdate = document.getElementById('adate');
                    var shage = document.getElementById('shbrideage');
                    var shcnic = document.getElementById('bridecnic');
                    var shname = document.getElementById('bridename');
                    var grcnic = document.getElementById('groomcnic');
                    var grfname = document.getElementById('groomfathername');
                    var grname = document.getElementById('groomname');
                    var graddress = document.getElementById('groomaddress');
                    var grincome = document.getElementById('income');
                    var grdate = document.getElementById('margdate');
                    // var checkshy = document.getElementById('marriedy');
                    // var checkshn = document.getElementById('marriedn');
                    var bridefront = document.getElementById('bridecnicfront');
                    var brideback = document.getElementById('bridecnicback');
                    var groomfront = document.getElementById('groomcnicfront');
                    var groomback = document.getElementById('groomcnicback');
                    var weddingcard = document.getElementById('weddingcard');
                    //need
                    var nproperty = document.getElementById('property');
                    var npurpos = document.getElementById('purpose');
                    var nneed = document.getElementById('need');
                    var nskill = document.getElementById('skill');
                    var yresidence = document.getElementById('residencey');
                    var nresidence = document.getElementById('residencen');
                    var mexpense = document.getElementById('expensedetailber');
                    var ncnic = document.getElementById('cnicfront');
                    var nbackcnic = document.getElementById('backcnic');
                    // student
                    var stname = document.getElementById('studentname');
                    var stchallandate = document.getElementById('challandate');
                    var stchallanattach = document.getElementById('challanattachment');
                    var stroll = document.getElementById('rollnumber');
                    var stschool = document.getElementById('schoolname');
                    var stcnic = document.getElementById('studentcnic');
                    var stgrade = document.getElementById('grade');
                    var sttmarks = document.getElementById('tmarks');
                    var stobmarks = document.getElementById('obmarks');
                    var fathercnic = document.getElementById('fcnic');
                    var fatherback = document.getElementById('fcnicback');
                    //medical
                    var meresidz = document.getElementById('residencez');
                    var meresidk = document.getElementById('residencek');
                    var metreat = document.getElementById('treatmentexpense');
                    var medexpense = document.getElementById('expensedetail');
                    var metreatfrom = document.getElementById('treatmentfrom');
                    var medis = document.getElementById('disease');
                    var medcnic = document.getElementById('Pfcnic');
                    var medcnicback = document.getElementById('Pfcnicback');
                    if (shage == null && shcnic == null && shname == null && grcnic == null && grfname ==
                        null && grname == null && graddress == null && grincome == null && grdate == null && bridefront == null && brideback == null && groomfront == null && groomback == null && weddingcard == null) {
                        shage = shcnic = shname = grcnic = grfname = grname = graddress = grincome = bridefront = brideback = groomfront = groomback =
                            grdate=weddingcard = '';
                    } else {
                        shage = shage.value;
                        shcnic = shcnic.value;
                        shname = shname.value;
                        grcnic = grcnic.value;
                        grfname = grfname.value;
                        grname = grname.value;
                        weddingcard = weddingcard.value;
                        graddress = graddress.value;
                        grincome = grincome.value;
                        grdate = grdate.value;
                        bridefront = bridefront.value;
                        brideback = brideback.value;
                        groomfront = groomfront.value;
                        groomback = groomback.value;
                        if (bridefront === "" && tempmarriage['bridecnicfront'] !== 'undefined') {
                            bridefront = tempmarriage['bridecnicfront'];
                        }
                        if (brideback === "" && tempmarriage['bridecnicback'] !== 'undefined') {
                            brideback = tempmarriage['bridecnicback'];
                        }
                        if (groomfront === "" && tempmarriage['groomcnicfront'] !== 'undefined') {
                            groomfront = tempmarriage['groomcnicfront'];
                        }
                        if (groomback === "" && tempmarriage['groomcnicback'] !== 'undefined') {
                            groomback = tempmarriage['groomcnicback'];
                        }
                        if (weddingcard === "" && tempmarriage['weddingcard'] !== 'undefined') {
                            weddingcard = tempmarriage['weddingcard'];
                        }
                    }
                    if (nproperty == null && npurpos == null && nneed == null && nskill == null &&
                        mexpense == null && ncnic == null && nbackcnic == null) {
                        nproperty = npurpos = nneed = nskill = mexpense = ncnic = nbackcnic = '';
                    } else {
                        nproperty = nproperty.value;
                        npurpos = npurpos.value;
                        nneed = nneed.value;
                        nskill = nskill.value;
                        mexpense = mexpense.value;
                        ncnic = ncnic.value;
                        nbackcnic = nbackcnic.value;
                        if (ncnic === "" && tempdisable['cnicfront'] !== 'undefined') {
                            ncnic = tempdisable['cnicfront'];
                        }
                        if (nbackcnic === "" && tempdisable['backcnic'] !== 'undefined') {
                            nbackcnic = tempdisable['backcnic'];
                        }
                    }
                    if (stname == null && stroll == null && stschool == null && stcnic == null && stgrade ==
                        null && sttmarks == null && stobmarks == null && fathercnic == null && fatherback == null) {
                        stname = stroll = stschool = stcnic = stgrade = sttmarks = stobmarks = fathercnic = fatherback = stchallandate = stchallanattach='';
                    } else {
                        stname = stname.value;
                        stroll = stroll.value;
                        stschool = stschool.value;
                        stchallandate = stchallandate.value;
                        stchallanattach = stchallanattach.value;
                        stcnic = stcnic.value;
                        stgrade = stgrade.value;
                        sttmarks = sttmarks.value;
                        stobmarks = stobmarks.value;
                        fathercnic = fathercnic.value;
                        fatherback = fatherback.value;
                        if (fathercnic === "" && tempeducation['fcnic'] !== 'undefined') {
                            fathercnic = tempeducation['fcnic'];
                        }
                        if (fatherback === "" && tempeducation['fcnicback'] !== 'undefined') {
                            fatherback = tempeducation['fcnicback'];
                        }
                        if (stchallanattach === "" && tempeducation['challanattachment'] !== 'undefined') {
                            stchallanattach = tempeducation['challanattachment'];
                        }
                    }
                    if (metreat == null && medexpense == null && metreatfrom == null && medis == null && medcnic == null && medcnicback == null) {
                        metreat = medexpense = metreatfrom = medis = medcnic = medcnicback = '';
                    } else {
                        metreat = metreat.value;
                        medexpense = medexpense.value;
                        metreatfrom = metreatfrom.value;
                        medis = medis.value;
                        medcnic = medcnic.value;
                        medcnicback = medcnicback.value;
                        if (medcnic === "" && tempmedical['Pfcnic'] !== 'undefined') {
                            medcnic = tempmedical['Pfcnic'];
                        }
                        if (medcnicback === "" && tempmedical['Pfcnicback'] !== 'undefined') {
                            medcnicback = tempmedical['Pfcnicback'];
                        }
                    }
                    if (shage != '' && weddingcard && shcnic != '' && shname != '' && grcnic != '' && grfname != '' &&
                        bridefront != '' && brideback != '' && groomfront != '' && groomback != '' && grname != '' && grincome != '' && graddress != '' && grdate != '' && (datevar == 'Yes' || nikdate.value == '')) {
                        current_fs = $(this).parent();
                        // console.log(current_fs);
                        next_fs = $(this).parent().prev();
                        console.log(current_fs, next_fs);
                        //Add Class Active
                        $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");
                        //show the next fieldset
                        next_fs.show();
                        // console.log(next_fs.show());
                        //hide the current fieldset with style
                        current_fs.animate({
                            opacity: 0
                        }, {
                            step: function (now) {
                                // for making fielset appear animation
                                opacity = 1 - now;
                                // console.log("opacity", opacity);
                                current_fs.css({
                                    'display': 'none',
                                    'position': 'relative'
                                });
                                next_fs.css({
                                    'opacity': opacity
                                });
                            },
                            duration: 500
                        });
                        setProgressBar(++current);
                    } else if (nproperty != '' && npurpos != '' && nneed != '' && mexpense != '' &&
                        nskill != '' && ncnic != '' && nbackcnic != '' && (yresidence.checked || nresidence.checked)) {
                        current_fs = $(this).parent();
                        // console.log(current_fs);
                        next_fs = $(this).parent().prev();
                        console.log(current_fs, next_fs);
                        //Add Class Active
                        $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");
                        //show the next fieldset
                        next_fs.show();
                        // console.log(next_fs.show());
                        //hide the current fieldset with style
                        current_fs.animate({
                            opacity: 0
                        }, {
                            step: function (now) {
                                // for making fielset appear animation
                                opacity = 1 - now;
                                // console.log("opacity", opacity);
                                current_fs.css({
                                    'display': 'none',
                                    'position': 'relative'
                                });
                                next_fs.css({
                                    'opacity': opacity
                                });
                            },
                            duration: 500
                        });
                        setProgressBar(++current);
                    } else if (stname != '' && stcnic != '' && stgrade != '' && stobmarks != '' &&
                        stroll != '' && stchallandate !='' && stschool != '' && sttmarks != '' && fathercnic && fatherback && stchallanattach) {
                        current_fs = $(this).parent();
                        // console.log(current_fs);
                        next_fs = $(this).parent().prev();
                        console.log(current_fs, next_fs);
                        //Add Class Active
                        $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");
                        //show the next fieldset
                        next_fs.show();
                        // console.log(next_fs.show());
                        //hide the current fieldset with style
                        current_fs.animate({
                            opacity: 0
                        }, {
                            step: function (now) {
                                // for making fielset appear animation
                                opacity = 1 - now;
                                // console.log("opacity", opacity);
                                current_fs.css({
                                    'display': 'none',
                                    'position': 'relative'
                                });
                                next_fs.css({
                                    'opacity': opacity
                                });
                            },
                            duration: 500
                        });
                        setProgressBar(++current);
                    } else if (metreat != '' && medexpense != '' && medcnic != '' && medcnicback != '' && metreatfrom != '' && medis != '' && (
                        meresidz.checked || meresidk.checked)) {
                        current_fs = $(this).parent();
                        // console.log(current_fs);
                        next_fs = $(this).parent().prev();
                        console.log(current_fs, next_fs);
                        //Add Class Active
                        $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");
                        //show the next fieldset
                        next_fs.show();
                        // console.log(next_fs.show());
                        //hide the current fieldset with style
                        current_fs.animate({
                            opacity: 0
                        }, {
                            step: function (now) {
                                // for making fielset appear animation
                                opacity = 1 - now;
                                // console.log("opacity", opacity);
                                current_fs.css({
                                    'display': 'none',
                                    'position': 'relative'
                                });
                                next_fs.css({
                                    'opacity': opacity
                                });
                            },
                            duration: 500
                        });
                        setProgressBar(++current);
                    } else if (datevar == 'No') {
                        alert('Only 90 days get grant');
                    } else {
                        alert('Please fill in all required fields before proceeding.');
                    }
                } else {
                   
                    current_fs = $(this).parent();
                    // console.log(current_fs);
                    next_fs = $(this).parent().prev();
                    console.log(current_fs, next_fs);
                    //Add Class Active
                    $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");
                    //show the next fieldset
                    next_fs.show();
                    // console.log(next_fs.show());
                    //hide the current fieldset with style
                    current_fs.animate({
                        opacity: 0
                    }, {
                        step: function (now) {
                            // for making fielset appear animation
                            opacity = 1 - now;
                            // console.log("opacity", opacity);
                            current_fs.css({
                                'display': 'none',
                                'position': 'relative'
                            });
                            next_fs.css({
                                'opacity': opacity
                            });
                        },
                        duration: 500
                    });
                    setProgressBar(++current);
                }

                tempUploadData();
            });

            $(".previous").click(function () {
                current_fs = $(this).parent();
                previous_fs = $(this).parent().next();
                console.log(current_fs, previous_fs);
                //Remove class active
                $("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active");
                //show the previous fieldset
                previous_fs.show();
                console.log(previous_fs.show());
                //hide the current fieldset with style
                current_fs.animate({
                    opacity: 0
                }, {
                    step: function (now) {
                        // for making fielset appear animation
                        opacity = 1 - now;
                        current_fs.css({
                            'display': 'none',
                            'position': 'relative'
                        });
                        previous_fs.css({
                            'opacity': opacity
                        });
                    },
                    duration: 500
                });
                setProgressBar(--current);

                var stepNumber = document.getElementById('stepNumber').value;
                document.getElementById('stepNumber').value = +stepNumber - +1;
            });

            function setProgressBar(curStep) {
                var percent = parseFloat(100 / steps) * curStep;
                percent = percent.toFixed();
                console.log("percent" + percent)
                $(".progress-bar")
                    .css("width", percent + "%")
            }

            $(".submit").click(function () {
                return false;
            })

            function yourFunction() {
                console.log('zain')
                current_fs = $(this).parent();
                // console.log(current_fs);
                next_fs = $(this).parent().prev();
                console.log(current_fs, next_fs);
                //Add Class Active
                $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");
                //show the next fieldset
                next_fs.show();
                // console.log(next_fs.show());
                //hide the current fieldset with style
                current_fs.animate({
                    opacity: 0
                }, {
                    step: function (now) {
                        // for making fielset appear animation
                        opacity = 1 - now;
                        // console.log("opacity", opacity);
                        current_fs.css({
                            'display': 'none',
                            'position': 'relative'
                        });
                        next_fs.css({
                            'opacity': opacity
                        });
                    },
                    duration: 500
                });
                setProgressBar(++current);
            }
        });
    </script>

    <!-- partial -->
    <script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js'></script>
    {{--    <script src="./script.js"></script>--}}
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    <script>
        $(document).ready(function () {
            var regdt_id;
            var regd_id;
            var regb;

            function regdtChange(t, s) {
                regdt_id = t.value;
                $("#regd").html('');
                $.ajax({
                    url: "{{ url('Regd-b') }}",
                    type: "POST",
                    data: {
                        regdt_id: regdt_id,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function (result) {
                        $('#regd').html('<option value="">Select District</option>');
                        $.each(result.regds, function (key, value) {
                            var a = '<option value="' + value.name + '"';
                            if (s != '' && s != null && s === value.name) {
                                a += ' selected ';
                            }
                            a += '>' + value.name + '</option>';
                            $("#regd").append(a);
                        });
                        $('#regb').html('<option value="">Select District First</option>');
                    }
                });
            }

            $('#regdt').on('change', function () {
                regdtChange(this, '');
            });

            function regdChange(t, v, s) {
                if (v != '' && v != null) {
                    regd_id = v;
                } else {
                    regd_id = t.value;
                }
                $("#regb").html('');
                $.ajax({
                    url: "{{ url('Regb') }}",
                    type: "POST",
                    data: {
                        regd_id: regd_id,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function (result) {
                        $('#regb').html('<option value="">Select Medical Board</option>');
                        $.each(result.regbs, function (key, value) {
                            var a = '<option value="' + value.name + '"';
                            if (s != '' && s != null && s === value.name) {
                                a += ' selected ';
                            }
                            a += '>' + value.name + '</option>';
                            $("#regb").append(a);
                        });

                    }
                });
            }

            $('#regd').on('change', function () {
                regdChange(this, '', '');
            });

            function regbChange(t) {
                regb = t.value;
                document.getElementById("regn").style.display = "inline-block";
            }

            $('#regb').on('change', function () {
                regbChange(this);
            });

            function regnChange(t) {
                regdt_id = regdt_id;
                regd_id = regd_id;
                regb = regb;
                var regn = t.value;
                var resultElement = document.getElementById('result');

                $.ajax({
                    url: "{{ url('pcrdpv') }}",
                    type: "get",
                    data: {
                        regdt_id: regdt_id,
                        regd_id: regd_id,
                        regb: regb,
                        regn: regn,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function (result) {
                        if (result.pcrdp.length === 0) {
                            resultElement.innerText = 'You are not a verified disabled. Please visit https://dpmis.punjab.gov.pk for disability certificate.If you have disability certificate and your record not found in the system visit the above link and register your complaint there.';
                        } else {
                            resultElement.innerText = 'Verified you can proceed further';
                        }
                    }
                });
            }

            $('#regn').on('change', function () {
                regnChange(this);
            });

            if (temp['disable'] !== 'undefined') {
                var disable;
                if (temp['disable'] === 'Yes') {
                    disable = document.getElementById("disable");
                } else if (temp['disable'] === 'No') {
                    disable = document.getElementById("disable2");
                }
                disable.value = temp['disable'];
                yesnoCheck3(disable);
                if (temp['pcrdp'] !== 'undefined' && temp['pcrdp'] !== null) {
                    var pcrdp = temp['pcrdp'].split('/');
                    var pb = pcrdp[3].split('-');
                    var regdt = document.getElementById("regdt");
                    regdt.value = pcrdp[1];
                    regdtChange(regdt, pcrdp[2]);
                    var regd = document.getElementById("regd");
                    regdChange(regd, pcrdp[2], pb[0]);
                    var regb = document.getElementById("regb");
                    regbChange(regb);
                }
            }
            if (temp['service'] !== 'undefined') {
                var service;
                if (temp['service'] === 'Yes') {
                    service = document.getElementById("serviceyes");
                } else if (temp['service'] === 'No') {
                    service = document.getElementById("serviceno");
                }
                service.value = temp['service'];
                yesnoCheck22(service);
            }
            if (temp['otherservice'] != 'undefined' && temp['otherservice'] != null && temp['otherservice'] != 'null') {
                var otherservice = JSON.parse(temp['otherservice']);
                $("#otherservice option:selected").removeAttr("selected");
                for (var i = 0; i < otherservice.length; i++) {
                    $("#otherservice option[value='" + otherservice[i] + "']").prop("selected", true);
                }
            }
            if (tempmarriage['married'] !== 'undefined') {
                var marriage;
                if (tempmarriage['married'] === 'Yes') {
                    marriage = document.getElementById("marriedy");
                } else if (tempmarriage['married'] === 'No') {
                    marriage = document.getElementById("marriedn");
                }
                marriage.value = tempmarriage['married'];
                yesnoCheck2(marriage);
            }
            if (tempmarriage['adate'] !== 'undefined' && tempmarriage['adate'] != null) {
                checkdat();
            }
            if (tempmedical['residence'] !== 'undefined') {
                var residence;
                if (tempmedical['residence'] === 'own') {
                    residence = document.getElementById("residencez");
                } else if (tempmedical['residence'] === 'rent') {
                    residence = document.getElementById("residencek");
                }
                residence.value = tempmedical['residence'];
                yesnoCheck(residence);
            }
        });
    </script>

    <script>
        function yesnoCheck3(that) {
            if (that.value == "Yes") {
                $('#disable').prop('checked', true);
                $('#disable2').prop('checked', false);
                document.getElementById("reg").style.display = "inline-block";
                // document.getElementById("regn").style.display = "inline-block";
                document.getElementById("regnum").style.display = "inline-block";
                document.getElementById("regdt").style.display = "inline-block";
                document.getElementById("regb").style.display = "inline-block";
                document.getElementById("regd").style.display = "inline-block";
                document.getElementById("pb").style.display = "inline-block";
            } else {
                $('#disable').prop('checked', false);
                $('#disable2').prop('checked', true);
                document.getElementById("reg").style.display = "none";
                document.getElementById("regn").style.display = "none";
                document.getElementById("regnum").style.display = "none";
                document.getElementById("regdt").style.display = "none";
                document.getElementById("regb").style.display = "none";
                document.getElementById("regd").style.display = "none";
                document.getElementById("pb").style.display = "none";
            }
        }
    </script>
    <script>
        function onlyOne2(checkbox) {
            var checkboxes = document.getElementsByName('service')
            checkboxes.forEach((item) => {
                if (item !== checkbox) item.checked = false
            })
            checkbox.checked = true;
        }

        function yesnoCheck22(that) {
            if (that.value == "Yes") {
                document.getElementById("otherservice").style.display = "inline-block";
                document.getElementById("otherser").style.display = "inline-block";
                // document.getElementById("affidavitefile").style.display = "none";
                // document.getElementById("affidavite").style.display = "none";
            } else {
                document.getElementById("otherservice").style.display = "none";
                document.getElementById("otherser").style.display = "none";
            }
        }

        function yesnoCheck5(that) {
            if (that.value == "Yes") {
                document.getElementById("productcomments").style.display = "block";
            } else {
                document.getElementById("productcomments").style.display = "none";
            }
        }
    </script>
    {{--    <script src="js/jquery-3.3.1.min.js"></script>--}}
    {{--    <script src="js/jquery.steps.js"></script>--}}
    {{--    <script src="js/main.js"></script>--}}
    {{--    <script src="/js/webcam.js"></script>--}}
    {{--    <script src="/js/webcam.min.js"></script>--}}
    <script src="{{ asset('cam/assets/js/jquery-1.12.4.min.js') }}"></script>
    <script src="{{ asset('cam/assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('cam/assets/js/dropzone.js') }}"></script>
    <!-- Script -->
    <script src="{{ asset('cam/webcamjs/webcam.min.js') }}"></script>
    <script src="{{ asset('cam/cropper/cropper.js') }}"></script>

    {{--    <script>--}}
    {{--        var e = document.getElementById("ddlViewBy");--}}
    {{--        var value = e.value;--}}
    {{--        console.log(value)--}}
    {{--    </script>--}}
    <script>
        

        function loaderOpen() {
            $(".spanner").removeClass("hideSpanner");
            $(".spanner").addClass("showSpanner");
        }

        function loaderClose() {
            $(".spanner").removeClass("showSpanner");
            $(".spanner").addClass("hideSpanner");
        }

        function tempUploadData() {
            loaderOpen();
            var user_id = {{$users->id}}
            console.log(user_id);
            document.getElementById("next").disabled = true;
            var liStep = $('ul#progressbar').find('li.active')[0]['id'];
            var c = "<?php echo $name; ?>";
            var no = "";
            if (liStep === "personal") {
                no = "1";
            } else if (liStep === "relative") {
                no = "2";
            } else if (liStep === "application") {
                no = "3";
            } else if (liStep === "confirm") {
                no = "4";
            }
            var dataDisplay1 = '';
            document.getElementById('stepNumber').value = no;
            if (no === "2" && document.getElementById("inlineCheckbox1").checked != true) {
            } else if(no === "3" && c === "8" ){
                                           loaderClose();
                                            document.getElementById("next").disabled = false;
                                        
                                }
             else {
                let msform = document.getElementById("msform");
                let formData = new FormData(msform);
                formData['user_id'] = user_id;
                $.ajax({
                    url: '/serviceprovider/regsavetemp',
                    method: 'post',
                    processData: false,
                    contentType: false,
                    cache: false,
                    data: formData,
                    enctype: 'multipart/form-data',
                    success: function (re) {
                        console.log(re);
                        if (liStep === "confirm") {
                            temp = re['temp'];
                            var cat = re['cat'];
                            var temprelatives = re['temprelatives'];
                            tempdisable = re['tempdisable'];
                            tempeducation = re['tempeducation'];
                            tempmarriage = re['tempmarriage'];
                            tempmedical = re['tempmedical'];
                            var dataDisplay = `<div class="row"><div class="col-md-12"><h1 style="color:#588739;" class="pt-3 pb-4 text-center font-bold font-up danger-text">Application</h1></div></div>`;
                            dataDisplay += `<table class="table table-bordered red-border text-center"><thead><tr style="background-color:#588739; color:white;">
                            <th style="text-align: left;"><strong>APPLICATION</strong></th><th style="text-align: left;"><strong></strong></th></tr>
                            <tr style="background-color:mintcream"><th style="text-align: left;"><strong>Profile Image:</strong></th><th style="text-align: left;"><img src="`;
                            dataDisplay += urlAssets;
                            dataDisplay += `/profileimage/`;
                            dataDisplay += temp['image'];
                            dataDisplay += `" alt="profile image"/></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Your Selected Category:</strong></th><th style="text-align: left;"><strong>`;
                            dataDisplay += cat[0]['name'];

                            dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Disable</strong></th><th style="text-align: left;"><strong>`;
                            dataDisplay += temp['disable'];
                            dataDisplay += `</strong></th></tr></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Disable</strong></th><th style="text-align: left;"><strong>`;
                            dataDisplay += temp['disable'];
                            dataDisplay += `</strong></th></tr></tr>`;
                            if (temp['disable'] === 'Yes') {
                                dataDisplay += `<tr style="background-color:mintcream"><th style="text-align: left;"><strong>If Disable: Do you have PCRDP Number?</strong></th><th style="text-align: left;"><strong>`;
                                dataDisplay += temp['pcrdp'];
                                dataDisplay += `</strong></th></tr>`;
                            }
                            dataDisplay += `<tr style="background-color:mintcream"><th style="text-align: left;"><strong>Name</strong></th><th style="text-align: left;"><strong>`;
                            dataDisplay += temp['applicantname'];
                            dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong> Contact No.</strong></th><th style="text-align: left;"><strong>`;
                            dataDisplay += temp['contact']
                            dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>CNIC/B-Form</strong></th><th style="text-align: left;"><strong>`;
                            dataDisplay += temp['cnic']
                            dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Father/Husband Name</strong></th><th style="text-align: left;"><strong>`;
                            dataDisplay += temp['fathername'];
                            dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Date Of Birth</strong></th><th style="text-align: left;"><strong>`;
                            dataDisplay += temp['dob'];
                            dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Age</strong></th><th style="text-align: left;"><strong>`;
                            dataDisplay += temp['agegroup'];
                            dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Gender</strong></th><th style="text-align: left;"><strong>`;
                            dataDisplay += temp['gender'];
                            dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>District</strong></th><th style="text-align: left;"><strong>`;
                                for (let d = 0; d < district.length; d++) {
                                                    if (temp['district'] === String(district[d]['id'])) {
                                                        dataDisplay += district[d]['dname'];
                                                    }
                                                }
                                                dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Tehsil</strong></th><th style="text-align: left;"><strong>`;
                                                for (let t = 0; t < tehsil.length; t++) {
                                                    if (temp['tehsil'] === String(tehsil[t]['id'])) {
                                                        dataDisplay += tehsil[t]['tname'];
                                                    }
                                                }
                                                dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Monthly Income(Parent/Gaurdian)</strong></th><th style="text-align: left;"><strong>`;
                                                dataDisplay += temp['parentincome'];
                                                dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Your Monthly Income</strong></th><th style="text-align: left;"><strong>`;
                                                dataDisplay += temp['yourincome'];
                                                dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Postal Address</strong></th><th style="text-align: left;"><strong>`;
                                                dataDisplay += temp['address'];
                                                dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Permanent Address</strong></th><th style="text-align: left;"><strong>`;
                                                dataDisplay += temp['paddress'];
                                                dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Availed Service</strong></th><th style="text-align: left;"><strong>`;
                                                dataDisplay += temp['otherservice'];
                                                dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Affidavite</strong></th><th style="text-align: left;"><strong>`;
                                                dataDisplay += temp['affidavite'];
                                                dataDisplay += `</strong></th></tr></thead></table>`;                                                
                                               dataDisplay1 += dataDisplay;
                                               
                                               dataDisplay = `<table class="table table-bordered red-border text-center"><thead><tr style="background-color:#588739;color:white;"><th style="text-align: left;"><strong>FAMILY DETAILS</strong></th><th style="text-align: left;"><strong></strong></th></tr> <tr style="background-color:mintcream"><th style="text-align: left;"><strong>Your Selected Category:</strong></th><th style="text-align: left;"><strong>`;
                                                for (let r = 0; r < temprelatives.length; r++) {
                                                    dataDisplay += `<tr style="background-color:mintcream"><th style="text-align: left;"><strong>Name</strong></th><th style="text-align: left;"><strong>`;
                                                    dataDisplay += temprelatives[r]['rname'];
                                                    dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Relation</strong></th><th style="text-align: left;"><strong>`;
                                                    dataDisplay += temprelatives[r]['rrelation'];
                                                    dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Age</strong></th><th style="text-align: left;"><strong>`;
                                                    dataDisplay += temprelatives[r]['rage'];
                                                    dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Occupation</strong></th><th style="text-align: left;"><strong>`;
                                                    dataDisplay += temprelatives[r]['roccupation'];
                                                    dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Education</strong></th><th style="text-align: left;"><strong>`;
                                                    dataDisplay += temprelatives[r]['reducation'];
                                                    dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Monthly Income</strong></th><th style="text-align: left;"><strong>`;
                                                    dataDisplay += temprelatives[r]['rincome'];
                                                    dataDisplay += `</strong></th></tr>`;
                                                }
            
                                              
                                                dataDisplay += `</strong></th></tr></thead></table>`;     
                                                dataDisplay1 += dataDisplay;
                                                dataDisplay = '';
                                                if (temp['category'] === '1') {
                                                    dataDisplay = `<table class="table table-bordered red-border text-center"><thead><tr style="background-color:#588739;color:white;"><th style="text-align: left;"><strong>STUDENT INFORMATION:</strong></th><th style="text-align: left;"><strong></strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Student Name</strong></th><th style="text-align: left;"><strong>`;
                                                    dataDisplay += tempeducation['studentname'];
                                                    dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Student CNIC</strong></th><th style="text-align: left;"><strong>`;
                                                    dataDisplay += tempeducation['studentcnic'];
                                                    dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Relation With Student</strong></th><th style="text-align: left;"><strong>`;
                                                    dataDisplay += tempeducation['relation'];
                                                    dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Class Roll Number</strong></th><th style="text-align: left;"><strong>`;
                                                    dataDisplay += tempeducation['rollnumber'];
                                                    dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Challan Date</strong></th><th style="text-align: left;"><strong>`;
                                                        dataDisplay += tempeducation['challandate'];
                                                    dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Institution Name</strong></th><th style="text-align: left;"><strong>`;
                                                    dataDisplay += tempeducation['schoolname'];
                                                    dataDisplay += `</strong></th></tr></thead></table>`;
                                                    dataDisplay += `<table class="table table-bordered red-border text-center"><thead><tr style="background-color:#588739;color:white;"><th style="text-align: left;"><strong>DETAIL OF LAST FINAL EXAM:</strong></th><th style="text-align: left;"><strong></strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Grade</strong></th><th style="text-align: left;"><strong>`;
                                                    dataDisplay += tempeducation['grade'];
                                                    dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Total Marks</strong></th><th style="text-align: left;"><strong>`;
                                                    dataDisplay += tempeducation['tmarks'];
                                                    dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Obtained Marks</strong></th><th style="text-align: left;"><strong>`;
                                                    dataDisplay += tempeducation['obmarks'];
                                                    dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Detail of Funding From Institute(If Any)</strong></th><th style="text-align: left;"><strong>`;
                                                    if (tempeducation['detailoffund'] != undefined) {
                                                        dataDisplay += tempeducation['detailoffund'];
                                                    }
                                                    dataDisplay += `</strong></th></tr></thead></table>`;
                                                    dataDisplay += `<table class="table table-bordered red-border text-center"><thead><tr style="background-color:#588739;color:white;"><th style="text-align: left;"><strong>ATTACHMENTS:</strong></th><th style="text-align: left;"><strong></strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>1. Father/Guardian CNICFront</strong></th><th style="text-align: left;">`;
                                                    if (tempeducation['fcnic'] != null) {
                                                        dataDisplay += `<img src="` + urlAssets + `/fathercnic/` + tempeducation['fcnic'] + `" alt="father cnic front"/>`;
                                                    }
                                                    dataDisplay += `</th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>2. Father/Guardian CNIC Back</strong></th><th style="text-align: left;">`;
                                                    if (tempeducation['fcnicback'] != null) {
                                                        dataDisplay += `<img src="` + urlAssets + `/fathercnic/` + tempeducation['fcnicback'] + `" alt="father cnic back"/>`;
                                                    }
                                                    dataDisplay += `</th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>3. Student CNIC Front</strong></th><th style="text-align: left;">`;
                                                    if (tempeducation['scnic'] != null) {
                                                        dataDisplay += `<img src="` + urlAssets + `/studentcnic/` + tempeducation['scnic'] + `" alt="student cnic front"/>`;
                                                    }
                                                    dataDisplay += `</th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>4. Student CNIC Back</strong></th><th style="text-align: left;">`;
                                                    if (tempeducation['scnicback'] != null) {
                                                        dataDisplay += `<img src="` + urlAssets + `/studentcnic/` + tempeducation['scnicback'] + `" alt="student cnic back"/>`;
                                                    }
                                                    dataDisplay += `</th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>5. Father/Guardian Salary Slip</strong></th><th style="text-align: left;">`;
                                                    if (tempeducation['slip'] != null) {
                                                        dataDisplay += `<img src="` + urlAssets + `/salaryslip/` + tempeducation['slip'] + `" alt="salary slip"/>`;
                                                    }
                                                    dataDisplay += `</th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>6. Death Certificate Of Father(If Orphan)</strong></th><th style="text-align: left;">`;
                                                    if (tempeducation['deathcerti'] != null) {
                                                        dataDisplay += `<img src="` + urlAssets + `/death/` + tempeducation['deathcerti'] + `" alt="death certificate"/>`;
                                                    }
                                                    dataDisplay += `</th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>7. Disability Certificate (If Disable)</strong></th><th style="text-align: left;">`;
                                                    if (tempeducation['disablecerti'] != null) {
                                                        dataDisplay += `<img src="` + urlAssets + `/disability/` + tempeducation['disablecerti'] + `" alt="disable certificate"/>`;
                                                    }
                                                    dataDisplay += `</th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>8. Admission Certificate Of Institute</strong></th><th style="text-align: left;">`;
                                                    if (tempeducation['admcerti'] != null) {
                                                        dataDisplay += `<img src="` + urlAssets + `/admission/` + tempeducation['admcerti'] + `" alt="admission certificate"/>`;
                                                    }
                                                    dataDisplay += `</th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>9. Result Card Of Previous Final Exam</strong></th><th style="text-align: left;">`;
                                                    if (tempeducation['resultcard'] != null) {
                                                        dataDisplay += `<img src="` + urlAssets + `/resultcard/` + tempeducation['resultcard'] + `" alt="result card"/>`;
                                                    }
                                                    dataDisplay += `</th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>10. Scholarship Certificate</strong></th><th style="text-align: left;">`;
                                                    if (tempeducation['scholcerti'] != null) {
                                                        dataDisplay += `<img src="` + urlAssets + `/scholarship/` + tempeducation['scholcerti'] + `" alt="school certificate"/>`;
                                                    }
                                                    dataDisplay += `</th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>11. Hostel Residence Certificate</strong></th><th style="text-align: left;">`;
                                                    if (tempeducation['hostelcerti'] != null) {
                                                        dataDisplay += `<img src="` + urlAssets + `/hostel/` + tempeducation['hostelcerti'] + `" alt="hostel certificate"/>`;
                                                    }
                                                    dataDisplay += `</th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>12.Challan Form</strong></th><th style="text-align: left;">`;
                                                    if (tempeducation['challanattachment'] != null) {
                                                        dataDisplay += `<img src="` + urlAssets + `/challanform/` + tempeducation['challanattachment'] + `" alt="challan form"/>`;
                                                    }
                                                    dataDisplay += `</th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>13. If Educational Institute Do Not Offer Hostel Residence, Attach Certificate</strong></th><th style="text-align: left;">`;
                                                    if (tempeducation['nohostelcerti'] != null) {
                                                        dataDisplay += `<img src="` + urlAssets + `/nohostel/` + tempeducation['nohostelcerti'] + `" alt="no hostel certificate"/>`;
                                                    }
                                                    
                                                    dataDisplay += `</th></tr></thead></table>`;
                                                }
                                                else if (temp['category'] === '2') {
                                                   
                                                   dataDisplay = `<table class="table table-bordered red-border text-center"><thead><tr style="background-color:#588739;color:white;"><th style="text-align: left;"><strong>MARRIAGE GRANT FORM:</strong></th><th style="text-align: left;"><strong></strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Applicant's Source Of Income</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempmarriage['sourceofincome'];

                                                   dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Bride Father/Gaurdian CNIC number</strong></th><th style="text-align: left;"><strong>`;
                                                    dataDisplay += tempmarriage['fgcnicnumber'];

                                                   dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Bride's Name</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempmarriage['bridename'];
                                                   dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Bride's CNIC</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempmarriage['bridecnic'];
                                                   dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Bride's Age</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempmarriage['brideage'];
                                                   dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Groom's Name</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempmarriage['groomname'];
                                                   dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Groom's Father Name</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempmarriage['groomfathername'];
                                                   dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Groom's CNIC</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempmarriage['groomcnic'];
                                                   dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Groom's Address</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempmarriage['groomaddress'];
                                                   dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Groom's Monthly Income</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempmarriage['income'];
                                                   dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Date Of Marriage</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempmarriage['margdate'];
                                                   dataDisplay += `</strong></th></tr></table>`;
                                                   dataDisplay += `<table class="table table-bordered red-border text-center"><thead><tr style="background-color:#588739;color:white;"><th style="text-align: left;"><strong>If Already Married:</strong></th><th style="text-align: left;"><strong></strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Date Of Marriage</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempmarriage['adate'];
                                                   dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Marriage Registrar Name</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempmarriage['regname'];
                                                   dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Marriage Registrar Address</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempmarriage['regaddress'];
                                                   dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Detail of Funding From Institute(If Any)</strong></th><th style="text-align: left;"><strong>`;
                                                   if (tempmarriage['detailoffund'] != undefined) {
                                                       dataDisplay += tempmarriage['detailoffund'];
                                                   }
                                                   dataDisplay += `</strong></th></tr></thead></table>`;
                                                   dataDisplay += `<table class="table table-bordered red-border text-center"><thead><tr style="background-color:#588739;color:white;"><th style="text-align: left;"><strong>ATTACHMENTS:</strong></th><th style="text-align: left;"><strong></strong>`;
                                                   dataDisplay += `</th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>2. Groom CNIC Front</strong></th><th style="text-align: left;">`;
                                                   if (tempmarriage['groomcnicfront'] != null) {
                                                       dataDisplay += `<img src="` + urlAssets + `/groomcnic/` + tempmarriage['groomcnicfront'] + `" alt="groom cnic front"/>`;
                                                   }
                                                   dataDisplay += `</th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>3. Groom CNIC Back</strong></th><th style="text-align: left;">`;
                                                   if (tempmarriage['groomcnicback'] != null) {
                                                       dataDisplay += `<img src="` + urlAssets + `/groomcnic/` + tempmarriage['groomcnicback'] + `" alt="groom cnic back"/>`;
                                                   }
                                                   dataDisplay += `</th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>4. Bride CNIC Front</strong></th><th style="text-align: left;">`;
                                                   if (tempmarriage['bridecnicfront'] != null) {
                                                       dataDisplay += `<img src="` + urlAssets + `/bridecnic/` + tempmarriage['bridecnicfront'] + `" alt="bride cnic front"/>`;
                                                   }
                                                   dataDisplay += `</th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>5. Bride CNIC Back</strong></th><th style="text-align: left;">`;
                                                   if (tempmarriage['bridecnicback'] != null) {
                                                       dataDisplay += `<img src="` + urlAssets + `/bridecnic/` + tempmarriage['bridecnicback'] + `" alt="bride cnic back"/>`;
                                                   }
                                                   dataDisplay += `</th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>6. Wedding Card</strong></th><th style="text-align: left;">`;
                                                   if (tempmarriage['weddingcard'] != null) {
                                                       dataDisplay += `<img src="` + urlAssets + `/weddingcard/` + tempmarriage['weddingcard'] + `" alt="wedding card"/>`;
                                                   }
                                                   dataDisplay += `</th></tr></thead></table>`;
                                              
                                               } else if (temp['category'] === '3') {
                                                   dataDisplay = `<table class="table table-bordered red-border text-center"><thead><tr style="background-color:#588739;color:white;"><th style="text-align: left;"><strong>PATIENT'S INFORMATION:</strong></th><th style="text-align: left;"><strong></strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Your Residence</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempmedical['residence'];
                                                   dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>If Rent, How Much You Pay?</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempmedical['houserent'];
                                                   dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Your Disease Type</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempmedical['disease'];
                                                   dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>You Are Getting Treatment From?</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempmedical['treatmentfrom'];
                                                   dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Your Treatment Expense</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempmedical['treatmentexpense'];
                                                   dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>If You Are UnEmployed, Your Expense Detail </strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempmedical['expensedetail'];
                                                   dataDisplay += `</strong></th></tr></thead></table>`;
                                                   dataDisplay += `<table class="table table-bordered red-border text-center"><thead><tr style="background-color:#588739;color:white;"><th style="text-align: left;"><strong>Incase Patient Is Orphan Or UnConscious:</strong></th><th style="text-align: left;"><strong></strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Full Name</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempmedical['name'];
                                                   dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Father Name</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempmedical['fname'];
                                                   dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>CNIC</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempmedical['cnic'];
                                                   dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Present Address</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempmedical['address'];
                                                   dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Permanent Address</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempmedical['paddress'];
                                                   dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Relation With Patient</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempmedical['relation'];
                                                   dataDisplay += `</strong></th></tr></table>`;
                                                   dataDisplay += `<table class="table table-bordered red-border text-center"><thead><tr style="background-color:#588739;color:white;"><th style="text-align: left;"><strong>ATTACHMENTS:</strong></th><th style="text-align: left;"><strong></strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>1. Father/Guardian CNIC Front</strong></th><th style="text-align: left;">`;
                                                   if (tempmedical['fcnic'] != null) {
                                                       dataDisplay += `<img src="` + urlAssets + `/fathercnic/` + tempmedical['fcnic'] + `" alt="cnic front"/>`;
                                                   }
                                                   dataDisplay += `</th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>2. Father/Guardian CNIC Back</strong></th><th style="text-align: left;">`;
                                                   if (tempmedical['fcnicback'] != null) {
                                                       dataDisplay += `<img src="` + urlAssets + `/fathercnic/` + tempmedical['fcnicback'] + `" alt="cnic back"/>`;
                                                   }
                                                   dataDisplay += `</th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>3.Medical Report </strong></th><th style="text-align: left;">`;
                                                        if (tempmedical['medicalreport'] != null) {
                                                        dataDisplay += `<img src="` + urlAssets + `/medicalreport/` + tempmedical['medicalreport'] + `" alt="medicalreport"/>`;
                                                    }
                                                   dataDisplay += `</th></tr></thead></table>`;
                                               } else if (temp['category'] === '4' || temp['category'] === '8') {
                                                   dataDisplay = `<table class="table table-bordered red-border text-center"><thead><tr style="background-color:#588739;color:white;"><th style="text-align: left;"><strong>DISABLED PERSON INFORMATION:</strong></th><th style="text-align: left;"><strong></strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Your Residence</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempdisable['residence'];
                                                   dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>If Rent, How Much You Pay?</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempdisable['houserent'];
                                                   dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>If You Are UnEmployed, Your Expense Detail</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempdisable['expensedetail'];
                                                   dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Does the Applicant know any additional skills?</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempdisable['skill'];
                                                   dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Why You Need Financial Assisstance?</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempdisable['need'];
                                                   dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Purpose Of Financial Assisstance</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempdisable['purpose'];
                                                   dataDisplay += `</strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>Applicant's/Family Member's Property</strong></th><th style="text-align: left;"><strong>`;
                                                   dataDisplay += tempdisable['property'];
                                                   dataDisplay += `</strong></th></tr></thead></table>`;
                                                   dataDisplay += `<table class="table table-bordered red-border text-center"><thead><tr style="background-color:#588739;color:white;"><th style="text-align: left;"><strong>ATTACHMENTS:</strong></th><th style="text-align: left;"><strong></strong></th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>1. If Widow, Death Certificate Of Husband</strong></th><th style="text-align: left;">`;
                                                   if (tempdisable['deathcerti'] != null) {
                                                       dataDisplay += `<img src="` + urlAssets + `/death/` + tempdisable['deathcerti'] + `" alt="death certificate"/>`;
                                                   }
                                                   dataDisplay += `</th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>2. If Disable, Disability Certificate </strong></th><th style="text-align: left;">`;
                                                   if (tempdisable['disablecerti'] != null) {
                                                       dataDisplay += `<img src="` + urlAssets + `/disability/` + tempdisable['disablecerti'] + `" alt="disability certificate"/>`;
                                                   }
                                                   dataDisplay += `</th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>3. Applicant's CNIC Front</strong></th><th style="text-align: left;">`;
                                                   if (tempdisable['cnicfront'] != null) {
                                                       dataDisplay += `<img src="` + urlAssets + `/cnic/` + tempdisable['cnicfront'] + `" alt="cnic front"/>`;
                                                   }
                                                   dataDisplay += `</th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>4. Applicant's CNIC Back</strong></th><th style="text-align: left;">`;
                                                   if (tempdisable['backcnic'] != null) {
                                                       dataDisplay += `<img src="` + urlAssets + `/cnic/` +tempdisable['backcnic'] + `" alt="cnic back"/>`;
                                                   }
                                                   dataDisplay += `</th></tr><tr style="background-color:mintcream"><th style="text-align: left;"><strong>4. Applicant's Medical Report</strong></th><th style="text-align: left;">`;
                                                   if (tempdisable['needymedicalreport'] != null) {
                                                        dataDisplay += `<img src="` + urlAssets + `/medicalreport/` +tempdisable['needymedicalreport'] + `" alt="medical repo"/>`;
                                                    }
                                                   dataDisplay += `</th></tr></thead></table>`;
                                               
                                                   
                                                   
                                                }
                                                dataDisplay1 += dataDisplay; 

                            $('#displayData').html(dataDisplay1);
                                            }
                        
                        loaderClose();
                        document.getElementById("next").disabled = false;
                        return re;
                    },
                    error: function (XMLHttpRequest, textStatus, errorThrown) {
                        tempUploadData();
                    }
                });
            }
        }

        function myFunction() {
            var x = document.getElementById("mySelect").value;
            document.cookie = "name = " + x;
            console.log(document.cookie)                            
            location.reload(true);
        }

        function reloadPage() {
            location.reload(true);
        }
    </script>
    <script>
        $(document).ready(function () {
            function dobChange() {
                var userinput = document.getElementById("dob").value;
                var dob = new Date(userinput);
                //calculate month difference from current date in time
                var month_diff = Date.now() - dob.getTime();
                //convert the calculated difference in date format
                var age_dt = new Date(month_diff);
                //extract year from date
                var year = age_dt.getUTCFullYear();
                //now calculate the age of the user
                var age = Math.abs(year - 1970);
                return document.getElementById("age").innerHTML = +age + " years ";
            }

            $('#dob').on('change', function () {
                dobChange();
            });
        });
    </script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
    var row = 1;

    $(document).on("click", "#add-row", function () {
        var new_row = `
            <tr id="row${row}">
                <td>
                    <select name="rrelation[]" class="form-control" placeholder="">
                        <option disabled selected value>واحد آپشن منتخب کریں</option>
                        <option>Father</option>
                        <option>Mother</option>
                        <option>Son</option>
                        <option>Wife</option>
                        <option>Husband</option>
                        <option>Daughter</option>
                        <option>Brother</option>
                        <option>Sister</option>
                    </select>
                </td>
                <td>
                    <input name="rname[]" type="text" placeholder="نام" class="form-control" size="14" value="">
                </td>
                <td style="text-align: center;"></td>
            </tr>
            
            <tr id="row${row}">
                <td>
                    <select name="rage[]" class="form-control" placeholder="">
                        <option disabled selected value>واحد آپشن منتخب کریں</option>
                        <option>0-5</option><option>6-10</option><option>11-15</option>
                        <option>16-20</option><option>21-25</option><option>26-30</option>
                        <option>31-35</option><option>36-40</option><option>41-45</option>
                        <option>46-50</option><option>51-55</option><option>56-60</option>
                        <option>61-65</option><option>66-70</option><option>71-75</option>
                        <option>76-100</option><option>101-120</option>
                    </select>
                </td>
                <td>
                    <input name="roccupation[]" type="text" placeholder="پیشہ" class="form-control" size="14" value="">
                </td>
                <td style="text-align: center;"></td>
            </tr>
            
            <tr id="row${row}">
                <td>
                    <select name="reducation[]" class="form-control" placeholder="">
                        <option disabled selected value>واحد آپشن منتخب کریں</option>
                        <option>18 Years</option><option>16 Years</option><option>14 Years</option>
                        <option>12 Years</option><option>10 Years</option><option>8 Years</option>
                        <option>5 Years</option><option>4 Years</option><option>3 Years</option>
                        <option>2 Years</option><option>1 Years</option>
                        <option>Prep</option><option>Nursery</option><option>None</option>
                    </select>
                </td>
                <td>
                    <select name="rincome[]" class="form-control" placeholder="">
                        <option disabled selected value>واحد آپشن منتخب کریں</option>
                        <option>0</option><option>1-20k</option><option>21k-40k</option>
                        <option>41k-60k</option><option>61k and above</option>
                    </select>
                </td>
                <td style="text-align: center;"></td>
            </tr>
            
            <tr id="row${row}">
                <td colspan="3" style="text-align: center;">
                    <input class="delete-row btn btn-danger btn-sm" type="button" value="Delete" />
                </td>
            </tr>
        `;

        $('#test-body').append(new_row);
        row++;
        return false;
    });

    // Strong Delete Handler
    $(document).on("click", ".delete-row", function () {
        $(this).closest('tr').prevUntil('tr:has(.delete-row)').remove(); // remove previous rows of same group
        $(this).closest('tr').remove(); // remove delete button row
        return false;
    });
</script>

    <script type="text/javascript">
        $(document).ready(function () {
            $('#otherservice').selectpicker();
        });
        // $("#otherservice").chosen({
        //     no_results_text: "Oops, nothing found!"
        // });
    </script>

    <script>
        $(document).ready(function () {
            // Select2 Multiple
            $('.select2-multiple').select2({
                placeholder: "Select",
                allowClear: true
            });
        });
    </script>

    <script>
        function yesnoCheck4(that) {
            if (that.value == "1") {
                document.getElementById("submitbutton").style.display = "inline-block";
                document.getElementById("submitbutton1").style.display = "none";
                document.getElementById("submitbutton2").style.display = "none";
                document.getElementById("submitbutton3").style.display = "none";
                document.getElementById("submitbutton4").style.display = "none";
            } else if (that.value == "2") {
                document.getElementById("submitbutton1").style.display = "inline-block";
                document.getElementById("submitbutton").style.display = "none";
                document.getElementById("submitbutton2").style.display = "none";
                document.getElementById("submitbutton3").style.display = "none";
                document.getElementById("submitbutton4").style.display = "none";
            } else if (that.value == "3") {
                document.getElementById("submitbutton2").style.display = "inline-block";
                document.getElementById("submitbutton1").style.display = "none";
                document.getElementById("submitbutton").style.display = "none";
                document.getElementById("submitbutton3").style.display = "none";
                document.getElementById("submitbutton4").style.display = "none";
            } else if (that.value == "4") {
                document.getElementById("submitbutton3").style.display = "inline-block";
                document.getElementById("submitbutton").style.display = "none";
                document.getElementById("submitbutton1").style.display = "none";
                document.getElementById("submitbutton2").style.display = "none";
                document.getElementById("submitbutton4").style.display = "none";
            } else {
                document.getElementById("submitbutton4").style.display = "inline-block";
                document.getElementById("submitbutton").style.display = "none";
                document.getElementById("submitbutton2").style.display = "none";
                document.getElementById("submitbutton3").style.display = "none";
                document.getElementById("submitbutton1").style.display = "none";
            }
        }
    </script>

    {{-- <script>
        $(document).ready(function() {
            var current_fs, next_fs, previous_fs; //fieldsets
            var opacity;
            var current = 1;
            var steps = $("fieldset").length;
            setProgressBar(current);
            $(".next").click(function() {
                current_fs = $(this).parent();
                next_fs = $(this).parent().next();
                //Add Class Active
                $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");
                //show the next fieldset
                next_fs.show();
                //hide the current fieldset with style
                current_fs.animate({
                    opacity: 0
                }, {
                    step: function(now) {
                        // for making fielset appear animation
                        opacity = 1 - now;
                        current_fs.css({
                            'display': 'none',
                            'position': 'relative'
                        });
                        next_fs.css({
                            'opacity': opacity
                        });
                    },
                    duration: 500
                });
                setProgressBar(++current);
            });

            $(".previous").click(function() {
                current_fs = $(this).parent();
                previous_fs = $(this).parent().prev();
                //Remove class active
                $("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active");
                //show the previous fieldset
                previous_fs.show();
                //hide the current fieldset with style
                current_fs.animate({
                    opacity: 0
                }, {
                    step: function(now) {
                        // for making fielset appear animation
                        opacity = 1 - now;
                        current_fs.css({
                            'display': 'none',
                            'position': 'relative'
                        });
                        previous_fs.css({
                            'opacity': opacity
                        });
                    },
                    duration: 500
                });
                setProgressBar(--current);
            });

            function setProgressBar(curStep) {
                var percent = parseFloat(100 / steps) * curStep;
                percent = percent.toFixed();
                $(".progress-bar")
                    .css("width", percent + "%")
            }

            $(".submit").click(function() {
                return false;
            })
        });
    </script> --}}

    <!-- 2nd Form -->

    <script>
        function onlyOne(checkbox) {
            var checkboxes = document.getElementsByName('residence')
            checkboxes.forEach((item) => {
                if (item !== checkbox) item.checked = false
            })
        }

        function yesnoCheck(that) {
            if (that.value == "rent") {
                document.getElementById("house").style.display = "inline-block";
                document.getElementById("houserent").style.display = "inline-block";
            } else {
                document.getElementById("house").style.display = "none";
                document.getElementById("houserent").style.display = "none";
            }
        }
    </script>

    <!-- Marriage Grant Form -->

    <script>
        function onlyOne1(checkbox) {
            var checkboxes = document.getElementsByName('married')
            checkboxes.forEach((item) => {
                if (item !== checkbox) item.checked = false
            })
        }

        function yesnoCheck2(that) {
            if (that.value == "Yes") {
                document.getElementById("amdate").style.display = "inline-block";
                document.getElementById("adate").style.display = "inline-block";
                document.getElementById("regname").style.display = "inline-block";
                document.getElementById("mregname").style.display = "inline-block";
                document.getElementById("regaddress").style.display = "inline-block";
                document.getElementById("mregaddress").style.display = "inline-block";
                document.getElementById("mnikahnama").style.display = "inline-block";
                document.getElementById("nikahnama").style.display = "inline-block";
            } else {
                document.getElementById("amdate").style.display = "none";
                document.getElementById("adate").style.display = "none";
                document.getElementById("regname").style.display = "none";
                document.getElementById("mregname").style.display = "none";
                document.getElementById("regaddress").style.display = "none";
                document.getElementById("mregaddress").style.display = "none";
                document.getElementById("mnikahnama").style.display = "none";
                document.getElementById("nikahnama").style.display = "none";
            }
        }
    </script>

    {{-- Disable Person Form --}}
    <script>
        function onlyOne(checkbox) {
            var checkboxes = document.getElementsByName('residence')
            checkboxes.forEach((item) => {
                if (item !== checkbox) item.checked = false
            })
        }

        function yesnoCheck(that) {
            if (that.value == "rent") {
                document.getElementById("house").style.display = "inline-block";
                document.getElementById("houserent").style.display = "inline-block";
            } else {
                document.getElementById("house").style.display = "none";
                document.getElementById("houserent").style.display = "none";
            }
        }
    </script>

    {{-- Education Stipend Form --}}
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    {{--    <link rel="stylesheet" type="text/css" href="/css/nunito-font.css">--}}
    {{--    <link rel="stylesheet" type="text/css"--}}
    {{--          href="/fonts/material-design-iconic-font/css/material-design-iconic-font.min.css">--}}
    <!-- Main Style Css -->
    {{--    <link rel="stylesheet" href="/css/style.css"/>--}}
    {{--    <script src="/js/jquery-3.3.1.min.js"></script>--}}
    {{--    <script src="/js/jquery.steps.js"></script>--}}
    {{--    <script src="/js/main.js"></script>--}}

    <!-- for next validations -->
    <script>
        $(document).ready(function () {
            $('.btn-next').click(function (event) {
                var paddressInput = $.trim($('#paddress').val());
                if (paddressInput === '') {
                    console.log('Oops, looks like something is missing!');
                    return false;
                } else {
                    console.log("Yay, we're good to go!");
                    return true;
                }
            });
        });
    </script>
    <script src="jquery.min.js"></script>

<script>
    function yesnoCheckadmin(element) {
        var dropdown = document.getElementById("under");
        var label = document.getElementById("underLabel");
        if (element.value === "Yes") {
            dropdown.style.display = "block";
            label.style.display = "block";
        } else {
            dropdown.style.display = "none";
            label.style.display = "none";
        }
    }
</script>



    {{--    <script src="jquery.min.js"></script>--}}   
     <script>
        function validateFile(input) {
                if (!input.files || !input.files[0]) {
                    return; // No file selected
                }

                const file = input.files[0];
                const maxSizeInBytes = 2 * 1024 * 1024; // 2MB

                // Check file size
                if (file.size > maxSizeInBytes) {
                    alert("File size must be less than 2MB.");
                    input.value = ''; // Reset file input
                    return;
                }

                // Check file type
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
                if (!allowedTypes.includes(file.type)) {
                    alert("Only JPG, JPEG, and PNG files are allowed.");
                    input.value = ''; // Reset file input
                    return;
                }

                const Elementimage =document.getElementById("image");
                if(Elementimage){
                    console.log('this is me function of image');
                    const reader = new FileReader();
            reader.onload = function(e) {
                Elementimage.src = e.target.result;
            };
            reader.readAsDataURL(file);
                }

            }
        </script>
    <script>
        if(temp['reg_date'] && temp['reg_date'] != null && temp['reg_date'] != 'undefine' ) {
          document.getElementById('reg_date').value = temp['reg_date'];
      } else {
          // Get today's date
          let today = new Date();
          // Format date to YYYY-MM-DD (required by input type="date")
          let formattedDate = today.toISOString().substr(0, 10);
          // Set the value of the input field
          document.getElementById('reg_date').value = formattedDate;
      }

  </script>

    <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>
@endsection
