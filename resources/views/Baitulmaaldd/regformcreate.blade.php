<link rel='stylesheet' href='https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css'>
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.0.3/css/font-awesome.css'>
<link rel="stylesheet" href="./style.css">
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">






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
        width: 25%;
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

    #progressbar #payment:before {
        font-family: FontAwesome;
        content: "\f030"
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

    @media only screen and (max-width:425px) {
        .card {
            margin: 0 20px !important;
        }
    }

    @media only screen and (max-width:576px) {
        .card {
            margin: 0 20px !important;
        }
    }
</style>

<!-- partial:index.partial.html -->
<div class="container-fluid" style="font-family: Jameel Noori Nastaleeq Regular;">
    @if (isset($status))
        <div class="row">
            <div class="col">
                <div class="alert alert-block" style="background:#1b540096;">
                    <button type="button" class="close" data-dismiss="alert"></button>
                    <strong>{{ $status }}</strong>
                </div>
            </div>

        </div>
    @endif
    <div class="row justify-content-center">
        <div class="col-xs-2 col-sm-2 col-md-2 text-center p-0 mt-3 mb-2"></div>
        <div class="col-xs-8 col-sm-8 col-md-8 text-center p-0 mt-3 mb-2">
            <div class="card px-0 pt-4 pb-0 mt-3 mb-3" style="border-radius:10px; border-style:none;">
                <h2 id="heading" style="color:#000000">رجسٹریشن فارم</h2>
                <p style="color:#000000">تمام فیلڈ کو بھریں اور اگلے مرحلے پر جائیں۔
                </p>
                <form id="msform" action="/registration-form-update/{{ $id }}" method="POST"
                    enctype="multipart/form-data" style="margin:25px;">
                    @csrf
                    <!-- progressbar -->
                    <ul id="progressbar">
                        <li id="confirm" style="color:#000000"><strong>جمع</strong></li>
                        <li id="personal" style="color:#000000"><strong>درخواست</strong></li>
                        <li id="personal" style="color:#000000"><strong>ذاتی معلومات</strong></li>
                        <li class="active" id="account" style="color:#000000"><strong>کوئی ایک قسم منتخب کریں</strong>
                        </li>
                    </ul>

                    <div class="progress" style=" direction: rtl;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div> <br> <!-- fieldsets -->


                    <script>
                        function myFunction() {
                            var x = document.getElementById("mySelect").value;
                            document.cookie = "name = " + x;
                            console.log(document.cookie)
                            // console.log(x)
                            sessionStorage.setItem("SelItem", x);
                            console.log(sessionStorage.setItem);
                            location.reload(true);
                        }
                    </script>

                    <?php
                    if (isset($_COOKIE['name'])) {
                        $name = $_COOKIE['name'];
                        //  echo $name;
                    } else {
                        $name = '';
                    }
                    ?>

                    <fieldset style="display:none;">
                        <div class="form-card">
                            <div class="row">
                                <div class="col-7">
                                    <h2 class="fs-title" style="text-align:left;color:black;">Submit:</h2>
                                </div>
                                <div class="col-5">
                                    <h2 class="steps" style="color:#1B5400;">Step 4 - 4</h2>
                                </div>
                            </div> <br><br>
                            <!-- <h2 class="purple-text text-center"><strong>!کامیابی</strong></h2>  -->




                            <br>

                            <div class="row justify-content-center">
                                <button type="submit" class="btn btn-primary" style="float:centre;"><b>Submit
                                        Application</b></button>
                            </div>
                        </div> <br><br>
                        <div class="row justify-content-center">
                            <div class="col-7 text-center">
                                <h5 class="purple-text text-center" style="color:black;">برائے مہربانی اپنی درخواست جمع
                                    کروائیں</h5>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset style="display:none;">
                        <div class="form-card">
                            <div class="row">
                                <input type="hidden" id="cat" value="{{ $name }}">

                                <?php if ($name == '2') {
        ?>
                                @if ($marriage != '[]')
                                    @foreach ($marriage as $key => $value)
                                        <script>
                                            var married = @json($value->marriedy);
                                            if (married == 'Yes') {
                                                document.getElementById("amdate").style.display = "inline-block";
                                                document.getElementById("adate").style.display = "inline-block";
                                                document.getElementById("regname").style.display = "inline-block";
                                                document.getElementById("mregname").style.display = "inline-block";
                                                document.getElementById("regaddress").style.display = "inline-block";
                                                document.getElementById("mregaddress").style.display = "inline-block";
                                                document.getElementById("mnikahnama").style.display = "inline-block";
                                                document.getElementById("nikahnama").style.display = "inline-block";
                                            }
                                        </script>

                                        <div class="col-5">
                                            <h2 class="steps" style="text-align:left;" style="color:#1B5400;">Step 3 -
                                                4</h2>
                                        </div>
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
                                                        <strong><label class="" for="sourceofincome">درخواست
                                                                دہندگان کی
                                                                آمدنی
                                                                کا ذریعہ</label></strong>
                                                        <input value="{{ $value->sourceofincome }}" type="text"
                                                            class="form-control" id="sourceofincome"
                                                            name="sourceofincome" placeholder="">
                                                    </div>

                                                </div>
                                            </div>
                                            <strong> <label class="required"><u>دلہن کی معلومات</u>
                                                </label></strong>


                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <strong><label class="required" for="bridename">پورا
                                                                    نام</label></strong>
                                                            <input value="{{ $value->bridename }}" type="text"
                                                                class="form-control" id="bridename" name="bridename"
                                                                placeholder="">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <strong><label class="required" for="bridecnic">شناختی
                                                                    کارڈ
                                                                    نمبر</label></strong>
                                                            <input type="text" value="{{ $value->bridecnic }}"
                                                                class="form-control" id="bridecnic" name="bridecnic"
                                                                placeholder="">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <strong><label class="required"
                                                                    for="brideage">عمر</label></strong>
                                                            <input type="number" value="{{ $value->brideage }}"
                                                                class="form-control" id="shbrideage" name="brideage"
                                                                placeholder="">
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
                                                            <strong><label class="required" for="groomname">دولہا کا
                                                                    نام</label></strong>
                                                            <input type="text" class="form-control"
                                                                value="{{ $value->groomname }}" id="groomname"
                                                                name="groomname" placeholder="">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <strong><label class="required" for="groomfathername">والد
                                                                    کا
                                                                    نام</label></strong>
                                                            <input type="text" class="form-control"
                                                                id="groomfathername" name="groomfathername"
                                                                value="{{ $value->groomfathername }}" placeholder="">
                                                        </div>
                                                    </div>
                                                </div>


                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <strong><label class="required" for="groomcnic">شناختی
                                                                    کارڈ
                                                                    نمبر</label></strong>
                                                            <input type="text" class="form-control" id="groomcnic"
                                                                name="groomcnic" value="{{ $value->groomcnic }}"
                                                                placeholder="">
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
                                                            <input type="text" value="{{ $value->groomaddress }}"
                                                                class="form-control" id="groomaddress"
                                                                name="groomaddress" placeholder="">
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
                                                            <select name="income" class="form-control"
                                                                id="income" placeholder="Select Income Range">
                                                                <option disabled selected value
                                                                    style="text-align: right;">واحد
                                                                    آپشن منتخب کریں</option>
                                                                <option
                                                                    {{ $value->income == '0-20k' ? 'selected' : '' }}>
                                                                    0-20k</option>
                                                                <option
                                                                    {{ $value->income == '21k-40k' ? 'selected' : '' }}>
                                                                    21k-40k</option>
                                                                <option
                                                                    {{ $value->income == '41k-60k' ? 'selected' : '' }}>
                                                                    41k-60k</option>
                                                                <option
                                                                    {{ $value->income == '60k and above' ? 'selected' : '' }}>
                                                                    61k and above</option>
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
                                                        <input type="date" value="{{ $value->margdate }}"
                                                            class="form-control" id="margdate" name="margdate"
                                                            placeholder="">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-4">
                                                </div>
                                                <div class="col-md-8">
                                                    <div class="form-group">
                                                        <div id="radioButtons">
                                                            <label for="married"><b>اگر پہلے سے شادی شدہ
                                                                    ہے</b></label><br>
                                                            <div class="form-check form-check-inline"
                                                                style="margin-left:30px; line-height: 0.5;">
                                                                <input onchange="yesnoCheck2(this);"
                                                                    {{ $value->married == 'Yes' ? 'checked' : '' }}
                                                                    class="form-check-input" name="married"
                                                                    type="radio" id="marriedy" value="Yes">
                                                                <label class="form-check-label" for="marriedy"
                                                                    style="margin-bottom: 25px;">{{ __('جی') }}</label><br>
                                                            </div>
                                                            <div class="form-check form-check-inline"
                                                                style="margin-left:30px; line-height: 0.5;">
                                                                <input onchange="yesnoCheck2(this);"
                                                                    {{ $value->married == 'No' ? 'checked' : '' }}
                                                                    class="form-check-input" name="married"
                                                                    type="radio" id="marriedn" value="No">
                                                                <label class="form-check-label" for="marriedn"
                                                                    style="margin-bottom: 25px;">{{ __('نہیں') }}</label><br>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <strong><label class="" for="regname" id="mregname"
                                                                name="mregname" style="display:none;">رجسٹرار کا
                                                                نام</label></strong>
                                                        <input type="text" class="form-control" id="regname"
                                                            name="regname" value={{ $value->mregname }}
                                                            placeholder="" style="display:none">

                                                    </div>
                                                </div>


                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <strong><label for="regaddress" style="display:none;"
                                                                id="mregaddress" name="mregaddress">رجسٹرار کا
                                                                پتہ</label></strong>
                                                        <input type="text" value={{ $value->regaddress }}
                                                            class="form-control" id="regaddress" name="regaddress"
                                                            placeholder="" style="display:none">
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <strong><label for="adate" id="amdate" name="amdate"
                                                                style="display:none;">نکاح کی تاریخ</label></strong>
                                                        <input type="date" class="form-control" id="adate"
                                                            onchange="checkdat()" name="adate" placeholder=""
                                                            value={{ $value->adate }} style="display:none">
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="row">

                                                <div class="col-md-6">
                                                    <input type="hidden" id="mdata" value="exist">

                                                    <input type="hidden" name="nikahnama"
                                                        value="{{ $value->nikahnama }}">
                                                    <input type="hidden" id="bridecnicfrontcopy"
                                                        name="bridecnicfront" value="{{ $value->bridecnicfront }}">
                                                    <input type="hidden" id="bridecnicbackcopy" name="bridecnicback"
                                                        value="{{ $value->bridecnicback }}">
                                                    <input type="hidden" id="groomcnicfrontcopy"
                                                        name="groomcnicfront" value="{{ $value->groomcnicfront }}">
                                                    <input type="hidden" id="groomcnicbackcopy"
                                                        name="groomcnicback" value="{{ $value->groomcnicback }}">
                                                    <input type="file" id="nikahnama" name="nikahnama"
                                                        style="display:none">
                                                        <script>
                                                            document.getElementById('nikahnama').addEventListener('change', function() {
                                                                var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                                var fileInput = document.getElementById('nikahnama');
                                                                var filePath = fileInput.value;
        
                                                                if (!allowedExtensions.exec(filePath)) {
                                                                    alert('Please upload png jpeg and jpg file.');
                                                                    fileInput.value = '';
                                                                    return false;
                                                                }
                                                            });
                                                        </script>
                                                </div>
                                                <div class="col-md-6">
                                                    @if ($value->nikahnama != null)
                                                        <a
                                                            href="{{ asset('https://bm.punjab.gov.pk/uploads/nikahnama/' . $value->nikahnama) }}">نکاح
                                                            نامہ دیکھیں</a>
                                                    @endif
                                                    <label for="nikahnama" id="mnikahnama" name="mnikahnama"
                                                        style="display:none;"><b> نکاح نامہ اپ لوڈ کریں</b></label>
                                                </div>
                                            </div>


                                            <b style="line-height:2em;"><u> مطلوبہ دستاویزات</u></b><br>
                                            <!---------------------------------->
                                            <div class="row" style="line-height:2em;">
                                                <div class="col-md-6">
                                                    @if ($value->bridecnicfront != null)
                                                        <a
                                                            href="{{ asset('https://bm.punjab.gov.pk/uploads/bridecnic/' . $value->bridecnicfront) }}">دلہن
                                                            شناختی کارڈ فرنٹ سائیڈ دیکھیں</a>
                                                    @endif
                                                    <input type="file" id="bridecnicfront" name="bridecnicfront">
                                                    <script>
                                                        document.getElementById('bridecnicfront').addEventListener('change', function() {
                                                            var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                            var fileInput = document.getElementById('bridecnicfront');
                                                            var filePath = fileInput.value;
    
                                                            if (!allowedExtensions.exec(filePath)) {
                                                                alert('Please upload png jpeg and jpg file.');
                                                                fileInput.value = '';
                                                                return false;
                                                            }
                                                        });
                                                    </script>
                                                </div>
                                                <div class="col-md-6">
                                                    <strong><label class="required" for="bridecnicfront"
                                                            style="text-align: right;">دلہن کے شناختی کارڈ سامنے سے
                                                            تصویر
                                                        </label></strong>
                                                </div>
                                            </div>
                                            <!---------------------------------->
                                            <div class="row" style="line-height:2em;">
                                                <div class="col-md-6">
                                                    @if ($value->bridecnicback != null)
                                                        <a
                                                            href="{{ asset('https://bm.punjab.gov.pk/uploads/bridecnic/' . $value->bridecnicback) }}">دلہن
                                                            کا شناختی کارڈ بیک سائیڈ دیکھیں</a>
                                                    @endif
                                                    <input type="file" id="bridecnicback" name="bridecnicback">
                                                    <script>
                                                        document.getElementById('bridecnicback').addEventListener('change', function() {
                                                            var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                            var fileInput = document.getElementById('bridecnicback');
                                                            var filePath = fileInput.value;
    
                                                            if (!allowedExtensions.exec(filePath)) {
                                                                alert('Please upload png jpeg and jpg file.');
                                                                fileInput.value = '';
                                                                return false;
                                                            }
                                                        });
                                                    </script>
                                                </div>
                                                <div class="col-md-6">
                                                    <strong><label for="bridecnicback" class="required"
                                                            style="text-align: right;">دلہن کے
                                                            شناختی کارڈ کی پچھلی جانب سے
                                                            تصویر </label></strong>
                                                </div>
                                            </div>
                                            <!---------------------------------->
                                            <div class="row" style="line-height:2em;">
                                                <div class="col-md-6">
                                                    @if ($value->groomcnicfront != null)
                                                        <a
                                                            href="{{ asset('https://bm.punjab.gov.pk/uploads/groomcnic/' . $value->groomcnicfront) }}">دولہا
                                                            شناختی کارڈ فرنٹ سائیڈ دیکھیں</a>
                                                    @endif
                                                    <input type="file" id="groomcnicfront" name="groomcnicfront">
                                                    <script>
                                                        document.getElementById('groomcnicfront').addEventListener('change', function() {
                                                            var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                            var fileInput = document.getElementById('groomcnicfront');
                                                            var filePath = fileInput.value;
    
                                                            if (!allowedExtensions.exec(filePath)) {
                                                                alert('Please upload png jpeg and jpg file.');
                                                                fileInput.value = '';
                                                                return false;
                                                            }
                                                        });
                                                    </script>
                                                </div>
                                                <div class="col-md-6">
                                                    <strong><label class="required" for="groomcnicfront"
                                                            style="text-align: right;">دولہے کے شناختی کارڈ سامنے سے
                                                            تصویر
                                                        </label></strong>
                                                </div>
                                            </div>
                                            <!---------------------------------->
                                            <div class="row" style="line-height:2em;">
                                                <div class="col-md-6">
                                                    @if ($value->groomcnicfront != null)
                                                        <a
                                                            href="{{ asset('https://bm.punjab.gov.pk/uploads/groomcnic/' . $value->groomcnicback) }}">دولہا
                                                            شناختی کارڈ بیک سائیڈ دیکھیں</a>
                                                    @endif
                                                    <input type="file" id="groomcnicback" name="groomcnicback">
                                                    <script>
                                                        document.getElementById('groomcnicback').addEventListener('change', function() {
                                                            var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                            var fileInput = document.getElementById('groomcnicback');
                                                            var filePath = fileInput.value;
    
                                                            if (!allowedExtensions.exec(filePath)) {
                                                                alert('Please upload png jpeg and jpg file.');
                                                                fileInput.value = '';
                                                                return false;
                                                            }
                                                        });
                                                    </script>
                                                </div>
                                                <div class="col-md-6">
                                                    <strong><label for="groomcnicback" class="required"
                                                            style="text-align: right;">دولہے کے
                                                            شناختی کارڈ
                                                            کی پچھلی جانب سے تصویر </label></strong>
                                                </div>
                                            </div>
                                            <!---------------------------------->

                                            <!-- <button type="submit" class="btn btn-primary" style="margin-top:20px; margin-bottom:20px;">Submit</button> -->

                                            {{-- </form>  --}}
                                        </div>
                                    @endforeach
                                @else
                                    <input type="hidden" id="mdata" value="">

                                    <div class="col-5">
                                        <h2 class="steps" style="text-align:left;" style="color:#1B5400;">Step 3 - 4
                                        </h2>
                                    </div>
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
                                                    <strong><label class="" for="sourceofincome">درخواست دہندگان
                                                            کی
                                                            آمدنی
                                                            کا ذریعہ</label></strong>
                                                    <input type="text" class="form-control" id="sourceofincome"
                                                        name="sourceofincome" placeholder="">
                                                </div>

                                            </div>
                                        </div>
                                        <strong> <label class="required"><u>دلہن کی معلومات</u>
                                            </label></strong>


                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label class="required" for="bridename">پورا
                                                                نام</label></strong>
                                                        <input type="text" class="form-control" id="bridename"
                                                            name="bridename" placeholder="">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label class="required" for="bridecnic">شناختی کارڈ
                                                                نمبر</label></strong>
                                                        <input type="text" class="form-control" id="bridecnic"
                                                            name="bridecnic" placeholder="">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label class="required"
                                                                for="brideage">عمر</label></strong>
                                                        <input type="number" class="form-control" id="shbrideage"
                                                            name="brideage" placeholder="">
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
                                                        <strong><label class="required" for="groomname">دولہا کا
                                                                نام</label></strong>
                                                        <input type="text" class="form-control" id="groomname"
                                                            name="groomname" placeholder="">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label class="required" for="groomfathername">والد کا
                                                                نام</label></strong>
                                                        <input type="text" class="form-control"
                                                            id="groomfathername" name="groomfathername"
                                                            placeholder="">
                                                    </div>
                                                </div>
                                            </div>


                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label class="required" for="groomcnic">شناختی کارڈ
                                                                نمبر</label></strong>
                                                        <input type="text" class="form-control" id="groomcnic"
                                                            name="groomcnic" placeholder="">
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
                                                            name="groomaddress" placeholder="">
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
                                                                آپشن منتخب کریں</option>
                                                            <option>0-20k</option>
                                                            <option>21k-40k</option>
                                                            <option>41k-60k</option>
                                                            <option>61k and above</option>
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
                                                        name="margdate" placeholder="">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4">
                                            </div>
                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    <div id="radioButtons">
                                                        <label for="married"><b>اگر پہلے سے شادی شدہ
                                                                ہے</b></label><br>
                                                        <div class="form-check form-check-inline"
                                                            style="margin-left:30px; line-height: 0.5;">
                                                            <input onchange="yesnoCheck2(this);"
                                                                class="form-check-input" name="married"
                                                                type="radio" id="marriedy" value="Yes">
                                                            <label class="form-check-label" for="marriedy"
                                                                style="margin-bottom: 25px;">{{ __('جی') }}</label><br>
                                                        </div>
                                                        <div class="form-check form-check-inline"
                                                            style="margin-left:30px; line-height: 0.5;">
                                                            <input onchange="yesnoCheck2(this);"
                                                                class="form-check-input" name="married"
                                                                type="radio" id="marriedn" value="No">
                                                            <label class="form-check-label" for="marriedn"
                                                                style="margin-bottom: 25px;">{{ __('نہیں') }}</label><br>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <strong><label class="" for="regname" id="mregname"
                                                            name="mregname" style="display:none;">رجسٹرار کا
                                                            نام</label></strong>
                                                    <input type="text" class="form-control" id="regname"
                                                        name="regname" placeholder="" style="display:none">

                                                </div>
                                            </div>


                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <strong><label for="regaddress" style="display:none;"
                                                            id="mregaddress" name="mregaddress">رجسٹرار کا
                                                            پتہ</label></strong>
                                                    <input type="text" class="form-control" id="regaddress"
                                                        name="regaddress" placeholder="" style="display:none">
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <strong><label for="adate" id="amdate" name="amdate"
                                                            style="display:none;">نکاح کی تاریخ</label></strong>
                                                    <input type="date" class="form-control" id="adate"
                                                        onchange="checkdat()" name="adate" placeholder=""
                                                        style="display:none">
                                                </div>
                                            </div>

                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <input type="file" id="nikahnama" name="nikahnama"
                                                    style="display:none">
                                                <script>
                                                    document.getElementById('nikahnama').addEventListener('change', function() {
                                                        var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                        var fileInput = document.getElementById('nikahnama');
                                                        var filePath = fileInput.value;

                                                        if (!allowedExtensions.exec(filePath)) {
                                                            alert('Please upload png jpeg and jpg file.');
                                                            fileInput.value = '';
                                                            return false;
                                                        }
                                                    });
                                                </script>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="nikahnama" id="mnikahnama" name="mnikahnama"
                                                    style="display:none;"><b> نکاح نامہ اپ لوڈ کریں</b></label>
                                            </div>
                                        </div>


                                        <b style="line-height:2em;"><u> مطلوبہ دستاویزات</u></b><br>
                                        <!---------------------------------->
                                        <div class="row" style="line-height:2em;">
                                            <div class="col-md-6">
                                                <input type="file" id="bridecnicfront" name="bridecnicfront">
                                                <script>
                                                    document.getElementById('bridecnicfront').addEventListener('change', function() {
                                                        var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                        var fileInput = document.getElementById('bridecnicfront');
                                                        var filePath = fileInput.value;

                                                        if (!allowedExtensions.exec(filePath)) {
                                                            alert('Please upload png jpeg and jpg file.');
                                                            fileInput.value = '';
                                                            return false;
                                                        }
                                                    });
                                                </script>
                                            </div>
                                            <div class="col-md-6">
                                                <strong><label class="required" for="bridecnicfront"
                                                        style="text-align: right;">دلہن کے شناختی کارڈ سامنے سے تصویر
                                                    </label></strong>
                                            </div>
                                        </div>
                                        <!---------------------------------->
                                        <div class="row" style="line-height:2em;">
                                            <div class="col-md-6">
                                                <input type="file" id="bridecnicback" name="bridecnicback">
                                                <script>
                                                    document.getElementById('bridecnicback').addEventListener('change', function() {
                                                        var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                        var fileInput = document.getElementById('bridecnicback');
                                                        var filePath = fileInput.value;

                                                        if (!allowedExtensions.exec(filePath)) {
                                                            alert('Please upload png jpeg and jpg file.');
                                                            fileInput.value = '';
                                                            return false;
                                                        }
                                                    });
                                                </script>
                                            </div>
                                            <div class="col-md-6">
                                                <strong><label for="bridecnicback" class="required"
                                                        style="text-align: right;">دلہن کے
                                                        شناختی کارڈ کی پچھلی جانب سے
                                                        تصویر </label></strong>
                                            </div>
                                        </div>
                                        <!---------------------------------->
                                        <div class="row" style="line-height:2em;">
                                            <div class="col-md-6">
                                                <input type="file" id="groomcnicfront" name="groomcnicfront">
                                                <script>
                                                    document.getElementById('groomcnicfront').addEventListener('change', function() {
                                                        var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                        var fileInput = document.getElementById('groomcnicfront');
                                                        var filePath = fileInput.value;

                                                        if (!allowedExtensions.exec(filePath)) {
                                                            alert('Please upload png jpeg and jpg file.');
                                                            fileInput.value = '';
                                                            return false;
                                                        }
                                                    });
                                                </script>
                                            </div>
                                            <div class="col-md-6">
                                                <strong><label class="required" for="groomcnicfront"
                                                        style="text-align: right;">دولہے کے شناختی کارڈ سامنے سے تصویر
                                                    </label></strong>
                                            </div>
                                        </div>
                                        <!---------------------------------->
                                        <div class="row" style="line-height:2em;">
                                            <div class="col-md-6">
                                                <input type="file" id="groomcnicback" name="groomcnicback">
                                                <script>
                                                    document.getElementById('groomcnicback').addEventListener('change', function() {
                                                        var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                        var fileInput = document.getElementById('groomcnicback');
                                                        var filePath = fileInput.value;

                                                        if (!allowedExtensions.exec(filePath)) {
                                                            alert('Please upload png jpeg and jpg file.');
                                                            fileInput.value = '';
                                                            return false;
                                                        }
                                                    });
                                                </script>
                                            </div>
                                            <div class="col-md-6">
                                                <strong><label for="groomcnicback" class="required"
                                                        style="text-align: right;">دولہے کے
                                                        شناختی کارڈ
                                                        کی پچھلی جانب سے تصویر </label></strong>
                                            </div>
                                        </div>
                                        <!---------------------------------->

                                        <!-- <button type="submit" class="btn btn-primary" style="margin-top:20px; margin-bottom:20px;">Submit</button> -->

                                        {{-- </form>  --}}
                                    </div>
                                @endif

                                <?php } elseif ($name == '3') {

        ?>

                                @if ($medical != '[]')
                                    @foreach ($medical as $key => $value)
                                        <div class="col-5">
                                            <h2 class="steps" style="text-align:left;color:#1B5400;">Step 3 - 4</h2>
                                        </div>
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
                                                        <label class="ml-3" for="residence"><b>رہائش
                                                                گاہ</b></label><br>
                                                        <div class="form-check form-check-inline"
                                                            style="margin-left:30px; line-height: 0.5;">
                                                            <input onchange="yesnoCheck(this);"
                                                                {{ $value->residence == 'own' ? 'checked' : '' }}
                                                                class="form-check-input" name="residence"
                                                                type="radio" id="residencez" value="own">
                                                            <label class="form-check-label" for="residence"
                                                                style="margin-bottom: 25px;">ذاتی گھر</label><br>
                                                        </div>
                                                        <div class="form-check form-check-inline"
                                                            style="margin-left:30px; line-height: 0.5;">
                                                            <input onchange="yesnoCheck(this);"
                                                                class="form-check-input" name="residence"
                                                                type="radio"
                                                                {{ $value->residence == 'rent' ? 'checked' : '' }}
                                                                id="residencek" value="rent">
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
                                                            <strong><label for="houserent" id="house"
                                                                    name="house" style="display:none;">اگر کرایہ دار
                                                                    ہیں تو کتنا کرایہ ادا
                                                                    کررہے ہیں</label></strong>
                                                            <input type="number" class="form-control" id="houserent"
                                                                name="houserent" value="{{ $value->houserent }}"
                                                                style="display:none" placeholder="">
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
                                                                value="{{ $value->disease }}">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <strong><label style="" class="required"
                                                                    for="treatmentfrom">کہاں سے علاج
                                                                    کروا رہے ہیں</label></strong>
                                                            <input type="text" class="form-control"
                                                                value="{{ $value->treatmentfrom }}"
                                                                id="treatmentfrom" name="treatmentfrom"
                                                                placeholder="">
                                                        </div>
                                                    </div>
                                                </div>


                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <strong><label style="" class="required"
                                                                    for="treatmentexpense">آپ کے علاج
                                                                    کے اخراجات</label></strong>
                                                            <input type="number" class="form-control"
                                                                value="{{ $value->treatmentexpense }}"
                                                                id="treatmentexpense" name="treatmentexpense"
                                                                placeholder="">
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
                                                            <input type="text" class="form-control"
                                                                value="{{ $value->expensedetail }}"
                                                                id="expensedetail" name="expensedetail"
                                                                placeholder="">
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
                                                            <input type="text" class="form-control"
                                                                value="{{ $value->cnic }}" id="cnic"
                                                                name="cnic" placeholder="">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <strong><label for="fname">والد کا
                                                                    نام</label></strong>
                                                            <input type="text" class="form-control"
                                                                value="{{ $value->fname }}" id="fname"
                                                                name="fname" placeholder="">

                                                        </div>
                                                    </div>


                                                </div>


                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <strong><label for="name"
                                                                    style="">نام</label></strong>
                                                            <input type="text" class="form-control"
                                                                value="{{ $value->name }}" id="name"
                                                                name="name" placeholder="">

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
                                                            <input type="text" class="form-control"
                                                                value="{{ $value->address }}" id="address"
                                                                name="address" placeholder="">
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
                                                            <input type="text" class="form-control"
                                                                value="{{ $value->paddress }}" id="paddress"
                                                                name="paddress" placeholder="">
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
                                                            <select name="relation" class="form-control"
                                                                id="relation" placeholder="">
                                                                <option disabled selected value
                                                                    style="text-align: right;">واحد
                                                                    آپشن منتخب کریں
                                                                </option>
                                                                <option
                                                                    {{ $value->relation == 'Mother' ? 'selected' : '' }}>
                                                                    Mother</option>
                                                                <option
                                                                    {{ $value->relation == 'Father' ? 'selected' : '' }}>
                                                                    Father</option>
                                                                <option
                                                                    {{ $value->relation == 'Husband/wife' ? 'selected' : '' }}>
                                                                    Husband/wife</option>
                                                                <option
                                                                    {{ $value->relation == 'Son' ? 'selected' : '' }}>
                                                                    Son</option>
                                                                <option
                                                                    {{ $value->relation == 'Daughter' ? 'selected' : '' }}>
                                                                    Daughter</option>
                                                                <option
                                                                    {{ $value->relation == 'Sister' ? 'selected' : '' }}>
                                                                    Sister</option>
                                                                <option
                                                                    {{ $value->relation == 'Brother' ? 'selected' : '' }}>
                                                                    Brother</option>
                                                                <option
                                                                    {{ $value->relation == 'Close Relative' ? 'selected' : '' }}>
                                                                    Close Relative</option>
                                                                <option
                                                                    {{ $value->relation == 'Friend' ? 'selected' : '' }}>
                                                                    Friend</option>
                                                                <option
                                                                    {{ $value->relation == 'Guardian' ? 'selected' : '' }}>
                                                                    Gaurdian</option>

                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <b style=" line-height:2em;"><u> دستاویزات اپ لوڈ کریں</u></b><br>
                                            <!--------------------------->
                                            @if ($value->fcnic != null)
                                                <a href="{{ asset('https://bm.punjab.gov.pk/uploads/cnic/' . $value->fcnic) }}">شناختی کارڈ
                                                    فرنٹ
                                                    سائیڈ دیکھیں</a>
                                            @endif
                                            <div class="row" style="line-height:2em;">
                                                <input type="hidden" id="medata" value="exist">

                                                <input type="hidden" id="pfcniccopy" name="fcnic"
                                                    value="{{ $value->fcnic }}">
                                                <input type="hidden" id="pfcnicbackcopy" name="fcnicback"
                                                    value="{{ $value->fcnicback }}">

                                                <div class="col-md-6">
                                                    <input type="file" id="Pfcnic" name="fcnic">
                                                    <script>
                                                        document.getElementById('Pfcnic').addEventListener('change', function() {
                                                            var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                            var fileInput = document.getElementById('Pfcnic');
                                                            var filePath = fileInput.value;
    
                                                            if (!allowedExtensions.exec(filePath)) {
                                                                alert('Please upload png jpeg and jpg file.');
                                                                fileInput.value = '';
                                                                return false;
                                                            }
                                                        });
                                                    </script>
                                                </div>
                                                <div class="col-md-6">
                                                    <strong><label style="" for="fcnic"
                                                            class="required">اپنا /والد/سرپرست کے شناختی
                                                            کارڈ کی سامنے سے
                                                            تصویر</label></strong>
                                                </div>
                                            </div>
                                            <!--------------------------->
                                            @if ($value->fcnicback != null)
                                                <a href="{{ asset('https://bm.punjab.gov.pk/uploads/cnic/' . $value->fcnicback) }}">شناختی کارڈ
                                                    بیک سائیڈ دیکھیں</a>
                                            @endif
                                            <div class="row" style="line-height:2em;">

                                                <div class="col-md-6">
                                                    <input type="file" id="Pfcnicback" name="fcnicback">
                                                    <script>
                                                        document.getElementById('Pfcnicback').addEventListener('change', function() {
                                                            var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                            var fileInput = document.getElementById('Pfcnicback');
                                                            var filePath = fileInput.value;
    
                                                            if (!allowedExtensions.exec(filePath)) {
                                                                alert('Please upload png jpeg and jpg file.');
                                                                fileInput.value = '';
                                                                return false;
                                                            }
                                                        });
                                                    </script>
                                                </div>
                                                <div class="col-md-6">
                                                    <strong><label for="fcnicback" class="required">اپنا /والد/سرپرست
                                                            کے شناختی کارڈ کی پچھلی
                                                            جانب سے تصویر</label></strong>
                                                </div>
                                            </div>



                                            @if ($value->medicalreport != null)
                                            <a href="{{asset('https://bm.punjab.gov.pk/uploads/medicalreport/' . $value->medicalreport) }}">دیکھیں
                                                میڈیکل رپورٹ اپ لوڈ کریں</a>
                                        @endif
                                        <div class="row" style="line-height:2em;">


                                            <div class="col-md-6">
                                                <input type="file" id="medicalreport" name="medicalreport"
                                                    value="{{ $value->medicalreport }}">
                                                    <script>
                                                        document.getElementById('medicalreport').addEventListener('change', function() {
                                                            var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                            var fileInput = document.getElementById('backcnic');
                                                            var filePath = fileInput.value;
    
                                                            if (!allowedExtensions.exec(filePath)) {
                                                                alert('Please upload png jpeg and jpg file.');
                                                                fileInput.value = '';
                                                                return false;
                                                            }
                                                        });
                                                    </script>
                                            </div>
                                            <div class="col-md-6">
                                                <strong><label for="cnic" class="required">اپنی میڈیکل رپورٹ اپ لوڈ کریں</label></strong>
                                            </div>
                                        </div>

                                            <!-- <button type="submit" class="btn btn-primary" style="margin-bottom:20px;">Submit</button> -->

                                            <!-- </form> -->
                                        </div>

                                        <script>
                                            var house = @json($value->residencez);
                                            console.log(house, 'rented house ');
                                            if (house == 'rent') {

                                                document.getElementById("house").style.display = "inline-block";
                                                document.getElementById("houserent").style.display = "inline-block";

                                            }
                                        </script>
                                    @endforeach
                                @else
                                    <input type="hidden" id="medata" value="">
                                    <div class="col-5">
                                        <h2 class="steps" style="text-align:left;color:#1B5400;">Step 3 - 4</h2>
                                    </div>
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
                                                            value="own">
                                                        <label class="form-check-label" for="residence"
                                                            style="margin-bottom: 25px;">ذاتی گھر</label><br>
                                                    </div>
                                                    <div class="form-check form-check-inline"
                                                        style="margin-left:30px; line-height: 0.5;">
                                                        <input onchange="yesnoCheck(this);" class="form-check-input"
                                                            name="residence" type="radio" id="residencek"
                                                            value="rent">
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
                                                        <strong><label for="houserent" id="house" name="house"
                                                                style="display:none;">اگر کرایہ دار ہیں تو کتنا کرایہ
                                                                ادا
                                                                کررہے ہیں</label></strong>
                                                        <input type="number" class="form-control" id="houserent"
                                                            name="houserent" style="display:none" placeholder="">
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
                                                            name="disease" placeholder="">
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
                                                            name="treatmentfrom" placeholder="">
                                                    </div>
                                                </div>
                                            </div>


                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label style="" class="required"
                                                                for="treatmentexpense">آپ کے علاج
                                                                کے اخراجات</label></strong>
                                                        <input type="number" class="form-control"
                                                            id="treatmentexpense" name="treatmentexpense"
                                                            placeholder="">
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
                                                            name="expensedetail" placeholder="">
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
                                                        <input type="text" class="form-control" id="cnic"
                                                            name="cnic" placeholder="">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label for="fname">والد کا
                                                                نام</label></strong>
                                                        <input type="text" class="form-control" id="fname"
                                                            name="fname" placeholder="">

                                                    </div>
                                                </div>


                                            </div>


                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label for="name"
                                                                style="">نام</label></strong>
                                                        <input type="text" class="form-control" id="name"
                                                            name="name" placeholder="">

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
                                                        <input type="text" class="form-control" id="address"
                                                            name="address" placeholder="">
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
                                                        <input type="text" class="form-control" id="paddress"
                                                            name="paddress" placeholder="">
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
                                                            <option>Mother</option>
                                                            <option>Father</option>
                                                            <option>Husband/wife</option>
                                                            <option>Son</option>
                                                            <option>Daughter</option>
                                                            <option>Sister</option>
                                                            <option>Brother</option>
                                                            <option>Close Relative</option>
                                                            <option>Friend</option>
                                                            <option>Gaurdian</option>

                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <b style=" line-height:2em;"><u> دستاویزات اپ لوڈ کریں</u></b><br>
                                        <!--------------------------->
                                        <div class="row" style="line-height:2em;">
                                            <div class="col-md-6">
                                                <input type="file" id="Pfcnic" name="fcnic">
                                                <script>
                                                    document.getElementById('Pfcnic').addEventListener('change', function() {
                                                        console.log('this is front cnic')
                                                        var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                        var fileInput = document.getElementById('Pfcnic');
                                                        var filePath = fileInput.value;

                                                        if (!allowedExtensions.exec(filePath)) {
                                                            alert('Please upload png jpeg and jpg file.');
                                                            fileInput.value = '';
                                                            return false;
                                                        }
                                                    });
                                                </script>
                                            </div>
                                            <div class="col-md-6">
                                                <strong><label style="" for="fcnic" class="required">اپنا
                                                        /والد/سرپرست کے شناختی
                                                        کارڈ کی سامنے سے
                                                        تصویر</label></strong>
                                            </div>
                                        </div>
                                        <!--------------------------->
                                        <div class="row" style="line-height:2em;">

                                            <div class="col-md-6">
                                                <input type="file" id="Pfcnicback" name="fcnicback">
                                                <script>
                                                    document.getElementById('Pfcnicback').addEventListener('change', function() {
                                                        console.log('this is back cnic')
                                                        var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                        var fileInput = document.getElementById('Pfcnicback');
                                                        var filePath = fileInput.value;

                                                        if (!allowedExtensions.exec(filePath)) {
                                                            alert('Please upload png jpeg and jpg file.');
                                                            fileInput.value = '';
                                                            return false;
                                                        }
                                                    });
                                                </script>
                                            </div>
                                            <div class="col-md-6">
                                                <strong><label for="fcnicback" class="required">اپنا /والد/سرپرست کے
                                                        شناختی کارڈ کی پچھلی
                                                        جانب سے تصویر</label></strong>
                                            </div>
                                        </div>

                                        <!-- <button type="submit" class="btn btn-primary" style="margin-bottom:20px;">Submit</button> -->

                                        <!-- </form> -->
                                    </div>
                                @endif
                                <?php } elseif ($name == '4' || $name == '8') {
        ?>
                                @if ($disable != '[]')
                                    @foreach ($disable as $key => $value)
                                        <div class="col-5">
                                            <h2 class="steps" style="text-align:left;color:#1B5400;">Step 3 - 4
                                            </h2>
                                        </div>
                                        <div class="col-7">
                                            <h2 class="fs-title" style="color:black;">ضرورت مند/معذور افراد کے لیے
                                                مالی امداد
                                            </h2>
                                        </div>
                                        <div class="container" style="">

                                            {{-- <form action="/dissave" method="post" enctype="multipart/form-data">
                    @csrf --}}
                                            {{-- <h2 style="color:#ffffff; text-align:center"><u>معذور/ضرورت مند افراد</u></h2> --}}
                                            <!--------------------------------------------------------------2.DISABLED FORM-------------------------------------------------------------->
                                            <!-- <strong> <label style="color:blue; margin-top:20px;"><u>ضرورت مند/معذور افراد کے لیے مالی امداد
                                                                    </u> </label></strong> -->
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
                                                                        value="own"
                                                                        {{ $value->residence == 'own' ? 'checked' : '' }}>
                                                                    <label class="form-check-label"
                                                                        for="residencey">{{ __('ذاتی گھر') }}</label><br>
                                                                </div>
                                                                <div class="form-check form-check-inline"
                                                                    style="margin-left:30px; line-height: 0.5;">
                                                                    <input onchange="yesnoCheck(this);"
                                                                        class="form-check-input" name="residence"
                                                                        type="radio" id="residencen"
                                                                        value="rent"
                                                                        {{ $value->residence == 'rent' ? 'checked' : '' }}>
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
                                                            <strong><label for="houserent" id="house1"
                                                                    name="house" style="display:none;">اگر کرایہ
                                                                    دار ہیں تو
                                                                    کتنا کرایہ ادا کررہے ہیں</label></strong>
                                                            <input type="number" class="form-control"
                                                                value="{{ $value->houserent }}" id="houserent1"
                                                                name="houserent1" style="display:none"
                                                                placeholder="">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <script>
                                                var house1 = @json($value->residence);
                                                if (house1 == 'rent') {
                                                    document.getElementById('house1').style.display = 'inline-block';
                                                    document.getElementById('houserent1').style.display = 'inline-block';
                                                }
                                            </script>

                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <strong><label style="" class="required"
                                                                    for="expensedetail">اگر آپ بے
                                                                    روزگار ہیں تو آپ کے اخراجات کی
                                                                    تفصیل</label></strong>
                                                            <input type="text" class="form-control"
                                                                value="{{ $value->expensedetail }}"
                                                                id="expensedetailber" name="expensedetail"
                                                                placeholder="">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <strong><label class="required" for="skill"
                                                                    style="">کیا
                                                                    درخواست دہندہ
                                                                    کوئی اضافی ہنر جانتا ہے؟</label></strong>
                                                            <select name="skill" class="form-control"
                                                                id="skill" placeholder="Sواحد آپشن منتخب کریں">
                                                                <option disabled selected value>واحد آپشن منتخب کریں
                                                                </option>
                                                                <option {{ $value->skill == 'Yes' ? 'selected' : '' }}>
                                                                    Yes</option>
                                                                <option {{ $value->skill == 'No' ? 'selected' : '' }}>
                                                                    No</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>


                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <strong><label class="required" for="need">آپ کو
                                                                    مالی امداد کی
                                                                    ضرورت کیوں ہے؟</label></strong>
                                                            <select name="need" class="form-control"
                                                                id="need" placeholder="واحد آپشن منتخب کریں">
                                                                <option disabled selected value>واحد آپشن منتخب کریں
                                                                </option>
                                                                <option
                                                                    {{ $value->need == 'Incase Of Emergency' ? 'selected' : '' }}>
                                                                    Incase Of Emergency</option>
                                                                    @if($name == '4')
                                                                <option
                                                                    {{ $value->need == 'Widow' ? 'selected' : '' }}>
                                                                    Widow</option>
                                                                    @endif
                                                                    @if($name == '4')
                                                                <option
                                                                    {{ $value->need == 'Divorced' ? 'selected' : '' }}>
                                                                    Divorced</option>
                                                                    @endif
                                                                    @if($name == '4')
                                                                <option
                                                                    {{ $value->need == 'Separated' ? 'selected' : '' }}>
                                                                    Seperated</option>
                                                                    @endif
                                                                <option
                                                                    {{ $value->need == 'UnSupported' ? 'selected' : '' }}>
                                                                    UnSupported</option>
                                                                <option {{ $value->need == 'Old' ? 'selected' : '' }}>
                                                                    Old</option>
                                                                <option
                                                                    {{ $value->need == 'Disable' ? 'selected' : '' }}>
                                                                    Disable</option>
                                                                <option
                                                                    {{ $value->need == 'Orphan' ? 'selected' : '' }}>
                                                                    Orphan</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>



                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <strong><label class="required" for="purpose">آپ کو
                                                                    مالی امداد کی
                                                                    ضرورت کیوں ہے؟</label></strong>
                                                            <input type="text" class="form-control"
                                                                value="{{ $value->purpose }}" id="purpose"
                                                                name="purpose" placeholder="">

                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <strong><label for="property">درخواست گزار/ فیملی
                                                                    ممبر کی ذاتی جائیداد</label></strong>
                                                            <select name="property" class="form-control"
                                                                id="property" placeholder="">
                                                                <option disabled selected value>واحد آپشن منتخب کریں
                                                                </option>
                                                                <option
                                                                    {{ $value->property == 'Yes' ? 'selected' : '' }}>
                                                                    Yes</option>
                                                                <option
                                                                    {{ $value->property == 'No' ? 'selected' : '' }}>No
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <b style="">دستاویزات اپ لوڈ کریں</b><br>
                                            <br>
                                            <!--------->
                                            <input type="hidden" id="ddata" value="exist">
                                            <input type="hidden" id="deathcerticopy" name="deathcerti"
                                                value="{{ $value->deathcerti }}">
                                            <input type="hidden" id="disablecerticopy" name="disablecerti"
                                                value="{{ $value->disablecerti }}">
                                            <input type="hidden" id="frontcniccopy" name="cnicfront"
                                                value="{{ $value->cnicfront }}">
                                            <input type="hidden" id="backcniccopy" name="backcnic"
                                                value="{{ $value->backcnic }}">
                                                @if($name !='8')
                                            @if ($value->deathcerti != null)
                                                <a href="{{ asset('https://bm.punjab.gov.pk/uploads/death/' . $value->deathcerti) }}">ڈیتھ
                                                    سرٹیفکیٹ دیکھیں
                                                </a>
                                            @endif
                                            <div class="row" style="line-height:2em;">
                                                <div class="col-md-6">
                                                    <input type="file" id="deathcerti" name="deathcerti"
                                                        value="{{ $value->deathcerti }}">
                                                        <script>
                                                            document.getElementById('deathcerti').addEventListener('change', function() {
                                                                var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                                var fileInput = document.getElementById('deathcerti');
                                                                var filePath = fileInput.value;
        
                                                                if (!allowedExtensions.exec(filePath)) {
                                                                    alert('Please upload png jpeg and jpg file.');
                                                                    fileInput.value = '';
                                                                    return false;
                                                                }
                                                            });
                                                        </script>

                                                </div>
                                                <div class="col-md-6">

                                                    <strong><label style="" for="deathcerti">بیوہ ہونے کی صورت
                                                            میں خاوند
                                                            کی وفات کا سرٹیفیکیٹ</label></strong>
                                                </div>
                                            </div>
                                                @endif
                                            <!--------->
                                            @if ($value->disablecerti != null)
                                                <a href="{{ asset('https://bm.punjab.gov.pk/uploads/disability/' . $value->disablecerti) }}">غیر
                                                    فعال سرٹیفکیٹ دیکھیں</a>
                                            @endif
                                            <div class="row" style="line-height:2em;">

                                                <div class="col-md-6">
                                                    <input type="file" id="disablecerti" name="disablecerti"
                                                        value="{{ $value->disablecerti }}">
                                                        <script>
                                                            document.getElementById('disablecerti').addEventListener('change', function() {
                                                                var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                                var fileInput = document.getElementById('disablecerti');
                                                                var filePath = fileInput.value;
        
                                                                if (!allowedExtensions.exec(filePath)) {
                                                                    alert('Please upload png jpeg and jpg file.');
                                                                    fileInput.value = '';
                                                                    return false;
                                                                }
                                                            });
                                                        </script>

                                                </div>
                                                <div class="col-md-6">

                                                    <strong><label for="disablecerti">معذور ہونے کی صورت میں
                                                            معذوری کا سرٹیفیکیٹ </label></strong>
                                                </div>
                                            </div>
                                            <!--------->
                                            @if ($value->cnicfront != null)
                                                <a href="{{ asset('https://bm.punjab.gov.pk/uploads/cnic/' . $value->cnicfront) }}">دیکھیں
                                                    شناختی کارڈ فرنٹ سائیڈ</a>
                                            @endif
                                            <div class="row" style="line-height:2em;">


                                                <div class="col-md-6">
                                                    <input type="file" id="cnicfront" name="cnicfront"
                                                        value="{{ $value->cnicfront }}">
                                                        <script>
                                                            document.getElementById('cnicfront').addEventListener('change', function() {
                                                                var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                                var fileInput = document.getElementById('cnicfront');
                                                                var filePath = fileInput.value;
        
                                                                if (!allowedExtensions.exec(filePath)) {
                                                                    alert('Please upload png jpeg and jpg file.');
                                                                    fileInput.value = '';
                                                                    return false;
                                                                }
                                                            });
                                                        </script>
                                                </div>
                                                <div class="col-md-6">
                                                    <strong><label for="cnicfront" class="required">درخواست گزار کے
                                                            شناختی کارڈ
                                                            کی سامنے سے تصویر</label></strong>
                                                </div>
                                            </div>
                                            <!--------->
                                            @if ($value->backcnic != null)
                                                <a href="{{ asset('https://bm.punjab.gov.pk/uploads/cnic/' . $value->backcnic) }}">دیکھیں
                                                    شناختی
                                                    کارڈ بیک سائیڈ</a>
                                            @endif
                                            <div class="row" style="line-height:2em;">


                                                <div class="col-md-6">
                                                    <input type="file" id="backcnic" name="backcnic"
                                                        value="{{ $value->backcnic }}">
                                                        <script>
                                                            document.getElementById('backcnic').addEventListener('change', function() {
                                                                var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                                var fileInput = document.getElementById('backcnic');
                                                                var filePath = fileInput.value;
        
                                                                if (!allowedExtensions.exec(filePath)) {
                                                                    alert('Please upload png jpeg and jpg file.');
                                                                    fileInput.value = '';
                                                                    return false;
                                                                }
                                                            });
                                                        </script>
                                                </div>
                                                <div class="col-md-6">
                                                    <strong><label for="cnic" class="required">درخواست گزار کے
                                                            شناختی کارڈ
                                                            کی پیچھلی طرف سے تصویر</label></strong>
                                                </div>
                                            </div>

                                            @if ($value->needymedicalreport != null)
                                                <a href="{{asset('https://bm.punjab.gov.pk/uploads//medicalreport/' . $value->needymedicalreport) }}">دیکھیں
                                                    میڈیکل رپورٹ اپ لوڈ کریں</a>
                                            @endif
                                            <div class="row" style="line-height:2em;">


                                                <div class="col-md-6">
                                                    <input type="file" id="needymedicalreport" name="needymedicalreport"
                                                        value="{{ $value->needymedicalreport }}">
                                                        <script>
                                                            document.getElementById('needymedicalreport').addEventListener('change', function() {
                                                                var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                                var fileInput = document.getElementById('backcnic');
                                                                var filePath = fileInput.value;
        
                                                                if (!allowedExtensions.exec(filePath)) {
                                                                    alert('Please upload png jpeg and jpg file.');
                                                                    fileInput.value = '';
                                                                    return false;
                                                                }
                                                            });
                                                        </script>
                                                </div>
                                                <div class="col-md-6">
                                                    <strong><label for="cnic" class="required">اپنی میڈیکل رپورٹ اپ لوڈ کریں</label></strong>
                                                </div>
                                            </div>
                                            <!-- <button type="submit" class="btn btn-primary" style="margin-bottom:20px; margin-top:20px;">Submit</button> -->
                                            {{-- </form> --}}
                                        </div>
                                    @endforeach
                                @else
                                    <input type="hidden" id="ddata" value="">
                                    <div class="col-5">
                                        <h2 class="steps" style="text-align:left;color:#1B5400;">Step 3 - 4</h2>
                                    </div>
                                    <div class="col-7">
                                        <h2 class="fs-title" style="color:black;">ضرورت مند/معذور افراد کے لیے مالی
                                            امداد
                                        </h2>
                                    </div>
                                    <div class="container" style="">

                                        {{-- <form action="/dissave" method="post" enctype="multipart/form-data">
                    @csrf --}}
                                        {{-- <h2 style="color:#ffffff; text-align:center"><u>معذور/ضرورت مند افراد</u></h2> --}}
                                        <!--------------------------------------------------------------2.DISABLED FORM-------------------------------------------------------------->
                                        <!-- <strong> <label style="color:blue; margin-top:20px;"><u>ضرورت مند/معذور افراد کے لیے مالی امداد
                                                                    </u> </label></strong> -->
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
                                                                    type="radio" id="residencey" value="own">
                                                                <label class="form-check-label"
                                                                    for="residencey">{{ __('ذاتی گھر') }}</label><br>
                                                            </div>
                                                            <div class="form-check form-check-inline"
                                                                style="margin-left:30px; line-height: 0.5;">
                                                                <input onchange="yesnoCheck(this);"
                                                                    class="form-check-input" name="residence"
                                                                    type="radio" id="residencen" value="rent">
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
                                                                name="house" style="display:none;">اگر کرایہ دار
                                                                ہیں تو
                                                                کتنا کرایہ ادا کررہے ہیں</label></strong>
                                                        <input type="number" class="form-control" id="houserent"
                                                            name="houserent" style="display:none" placeholder="">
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
                                                        <input type="text" class="form-control"
                                                            id="expensedetailber" name="expensedetail"
                                                            placeholder="">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label class="required" for="skill"
                                                                style="">کیا
                                                                درخواست دہندہ
                                                                کوئی اضافی ہنر جانتا ہے؟</label></strong>
                                                        <select name="skill" class="form-control" id="skill"
                                                            placeholder="Sواحد آپشن منتخب کریں">
                                                            <option disabled selected value>واحد آپشن منتخب کریں
                                                            </option>
                                                            <option>Yes</option>
                                                            <option>No</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>


                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label class="required" for="need">آپ کو مالی
                                                                امداد کی
                                                                ضرورت کیوں ہے؟</label></strong>
                                                        <select name="need" class="form-control" id="need"
                                                            placeholder="واحد آپشن منتخب کریں">
                                                            <option disabled selected value>واحد آپشن منتخب کریں
                                                            </option>
                                                            <option>Incase Of Emergency</option>
                                                            <option>Widow</option>
                                                            <option>Divorced</option>
                                                            <option>Seperated</option>
                                                            <option>UnSupported</option>
                                                            <option>Old</option>
                                                            <option>Disable</option>
                                                            <option>Orphan</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>



                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label class="required" for="purpose">آپ کو مالی
                                                                امداد کی
                                                                ضرورت کیوں ہے؟</label></strong>
                                                        <input type="text" class="form-control" id="purpose"
                                                            name="purpose" placeholder="">

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label for="property">درخواست گزار/ فیملی
                                                                ممبر کی ذاتی جائیداد</label></strong>
                                                        <select name="property" class="form-control"
                                                            id="property" placeholder="">
                                                            <option disabled selected value>واحد آپشن منتخب کریں
                                                            </option>
                                                            <option>Yes</option>
                                                            <option>No</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <b style="">دستاویزات اپ لوڈ کریں</b><br>
                                        <br>
                                        <!--------->
                                        <div class="row" style="line-height:2em;">
                                            <div class="col-md-6">
                                                <input type="file" id="deathcerti" name="deathcerti">

                                                <script>
                                                    document.getElementById('deathcerti').addEventListener('change', function() {
                                                        var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                        var fileInput = document.getElementById('deathcerti');
                                                        var filePath = fileInput.value;

                                                        if (!allowedExtensions.exec(filePath)) {
                                                            alert('Please upload png jpeg and jpg file.');
                                                            fileInput.value = '';
                                                            return false;
                                                        }
                                                    });
                                                </script>


                                            </div>
                                            <div class="col-md-6">
                                                <strong><label style="" for="deathcerti">بیوہ ہونے کی صورت میں
                                                        خاوند
                                                        کی وفات کا سرٹیفیکیٹ</label></strong>
                                            </div>
                                        </div>
                                        <!--------->
                                        <div class="row" style="line-height:2em;">

                                            <div class="col-md-6">
                                                <input type="file" id="disablecerti" name="disablecerti">

                                                <script>
                                                    document.getElementById('disablecerti').addEventListener('change', function() {
                                                        var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                        var fileInput = document.getElementById('disablecerti');
                                                        var filePath = fileInput.value;

                                                        if (!allowedExtensions.exec(filePath)) {
                                                            alert('Please upload png jpeg and jpg file.');
                                                            fileInput.value = '';
                                                            return false;
                                                        }
                                                    });
                                                </script>


                                            </div>
                                            <div class="col-md-6">
                                                <strong><label for="disablecerti">معذور ہونے کی صورت میں
                                                        معذوری کا سرٹیفیکیٹ </label></strong>
                                            </div>
                                        </div>
                                        <!--------->
                                        <div class="row" style="line-height:2em;">

                                            <div class="col-md-6">
                                                <input type="file" id="cnicfront" name="cnicfront">
                                                <script>
                                                    document.getElementById('cnicfront').addEventListener('change', function() {
                                                        var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                        var fileInput = document.getElementById('cnicfront');
                                                        var filePath = fileInput.value;

                                                        if (!allowedExtensions.exec(filePath)) {
                                                            alert('Please upload png jpeg and jpg file.');
                                                            fileInput.value = '';
                                                            return false;
                                                        }
                                                    });
                                                </script>
                                            </div>
                                            <div class="col-md-6">
                                                <strong><label for="cnicfront" class="required">درخواست گزار کے
                                                        شناختی کارڈ
                                                        کی سامنے سے تصویر</label></strong>
                                            </div>
                                        </div>
                                        <!--------->
                                        <div class="row" style="line-height:2em;">

                                            <div class="col-md-6">
                                                <input type="file" id="backcnic" name="backcnic">
                                                <script>
                                                    document.getElementById('backcnic').addEventListener('change', function() {
                                                        var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                        var fileInput = document.getElementById('backcnic');
                                                        var filePath = fileInput.value;

                                                        if (!allowedExtensions.exec(filePath)) {
                                                            alert('Please upload png jpeg and jpg file.');
                                                            fileInput.value = '';
                                                            return false;
                                                        }
                                                    });
                                                </script>
                                            </div>
                                            <div class="col-md-6">
                                                <strong><label for="cnic" class="required">درخواست گزار کے
                                                        شناختی کارڈ
                                                        کی پیچھلی طرف سے تصویر</label></strong>
                                            </div>
                                        </div>
                                        <!-- <button type="submit" class="btn btn-primary" style="margin-bottom:20px; margin-top:20px;">Submit</button> -->
                                        {{-- </form> --}}
                                    </div>
                                @endif
                                <?php } elseif ($name == '1') {
        ?>
                                @if ($education != '[]'){
                                    @foreach ($education as $key => $value)
                                        <div class="col-5">
                                            <h2 class="steps" style="text-align:left;color:#1B5400;">Step 3 - 4
                                            </h2>
                                        </div>
                                        <div class="col-7">
                                            <h2 class="fs-title" style="color:black;">تعلیمی وظائف</h2>
                                        </div>
                                        <div class="container" style="">
                                            {{-- <form action="/edusave" method="post" enctype="multipart/form-data">
                        @csrf --}}

                                            <input type="hidden" id="regform_id" name="regform_id"
                                                value="">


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

                                                            <select name="relation" class="form-control"
                                                                id="relation" placeholder="">
                                                                <option disabled selected value
                                                                    style="text-align: right;">واحد
                                                                    آپشن منتخب کریں
                                                                </option>
                                                                <option
                                                                    {{ $value->relation == 'Mother' ? 'selected' : '' }}>
                                                                    Mother</option>
                                                                <option
                                                                    {{ $value->relation == 'Father' ? 'selected' : '' }}>
                                                                    Father</option>
                                                                <option
                                                                    {{ $value->relation == 'Husband/wife' ? 'selected' : '' }}>
                                                                    Husband/wife</option>
                                                                <option
                                                                    {{ $value->relation == 'Son' ? 'selected' : '' }}>
                                                                    Son</option>
                                                                <option
                                                                    {{ $value->relation == 'Daughter' ? 'selected' : '' }}>
                                                                    Daughter</option>
                                                                <option
                                                                    {{ $value->relation == 'Sister' ? 'selected' : '' }}>
                                                                    Sister</option>
                                                                <option
                                                                    {{ $value->relation == 'Brother' ? 'selected' : '' }}>
                                                                    Brother</option>
                                                                <option
                                                                    {{ $value->relation == 'Close Relative' ? 'selected' : '' }}>
                                                                    Close Relative</option>
                                                                <option
                                                                    {{ $value->relation == 'Friend' ? 'selected' : '' }}>
                                                                    Friend</option>
                                                                <option
                                                                    {{ $value->relation == 'Guardian' ? 'selected' : '' }}>
                                                                    Gaurdian</option>


                                                            </select>






                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <strong><label class="required"
                                                                    for="studentcnic">طالبعلم
                                                                    کاشناختی کارڈ/بے فارم</label></strong>
                                                            <br>
                                                            <br>
                                                            <input type="number" class="form-control"
                                                                value="{{ $value->studentcnic }}" id="studentcnic"
                                                                name="studentcnic" placeholder="">
                                                        </div>
                                                    </div>
                                                </div>


                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <strong><label class="required"
                                                                    for="studentname">طالبعلم ک
                                                                    کانام</label></strong>
                                                            <br>
                                                            <br>
                                                            <input type="text" class="form-control"
                                                                value="{{ $value->studentname }}" id="studentname"
                                                                name="studentname" placeholder="">
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>

                                            <div class="row">
                                                <div class="col-md-4">
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <strong><label class="required" for="rollnumber">کلاس
                                                                    رول
                                                                    نمبر</label></strong>
                                                            <input type="number" class="form-control"
                                                                id="rollnumber" name="rollnumber"
                                                                value="{{ $value->rollnumber }}" placeholder=" ">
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
                                                            <input type="text" value="{{ $value->schoolname }}"
                                                                class="form-control" id="schoolname"
                                                                name="schoolname" placeholder="">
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
                                                            <select name="grade" class="form-control"
                                                                id="grade" name="grade"
                                                                placeholder="Select Income Range">
                                                                <option disabled selected value>واحد آپشن منتخب کریں
                                                                </option>
                                                                <option
                                                                    {{ $value->grade == 'First Year' ? 'selected' : '' }}>
                                                                    First year</option>
                                                                <option
                                                                    {{ $value->grade == 'Second Year' ? 'selected' : '' }}>
                                                                    Second year</option>
                                                                <option
                                                                    {{ $value->grade == 'Third Year' ? 'selected' : '' }}>
                                                                    Third Year</option>
                                                                <option
                                                                    {{ $value->grade == 'Fourth Year' ? 'selected' : '' }}>
                                                                    Fourth year</option>
                                                                <option
                                                                    {{ $value->grade == 'Masters' ? 'selected' : '' }}>
                                                                    Masters</option>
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
                                                            <input type="number" class="form-control"
                                                                value="{{ $value->tmarks }}" id="tmarks"
                                                                name="tmarks" placeholder="">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <strong><label class="required" for="obmarks">حاصل کردہ
                                                                    نمبر</label></strong>
                                                            <input type="number" class="form-control"
                                                                value="{{ $value->obmarks }}" id="obmarks"
                                                                name="obmarks" placeholder="">
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>


                                            <b style=" line-height:2em;"><u>دستاویزات/سرٹیفکیٹ اپ لوڈ
                                                    کریں</u></b><br>
                                            <br>
                                            <input type="hidden" id="sdata" value="exist">
                                            <input type="hidden" id="fcniccopy" name="fcnic"
                                                value="{{ $value->fcnic }}">
                                            <input type="hidden" id="fcnicbackcopy" name="fcnicback"
                                                value="{{ $value->fcnicback }}">
                                            <input type="hidden" name="scnic" value="{{ $value->scnic }}">
                                            <input type="hidden" name="scnicback"
                                                value="{{ $value->scnicback }}">
                                            <input type="hidden" name="slip" value="{{ $value->slip }}">
                                            <input type="hidden" name="deathcerti"
                                                value="{{ $value->deathcerti }}">
                                            <input type="hidden" name="disablecerti"
                                                value="{{ $value->disablecerti }}">
                                            <input type="hidden" name="admcerti"
                                                value="{{ $value->admcerti }}">
                                            <input type="hidden" name="resultcard"
                                                value="{{ $value->resultcard }}">
                                            <input type="hidden" name="scholcerti"
                                                value="{{ $value->scholcerti }}">
                                            <input type="hidden" name="hostelcerti"
                                                value="{{ $value->scholcerti }}">
                                            <input type="hidden" name="nohostelcerti"
                                                value="{{ $value->scholcerti }}">
                                            @if ($value->fcnic != null)
                                                <a href="{{ asset('https://bm.punjab.gov.pk/uploads/fathercnic/' . $value->fcnic) }}">والد
                                                    شناختی کارڈ فرنٹ سائیڈ دیکھیں</a>
                                            @endif
                                            <div class="row" style="line-height:2em;">
                                                <div class="col-md-4">
                                                    <input type="file" id="fcnic" name="fcnic">
                                                    <script>
                                                        document.getElementById('fcnic').addEventListener('change', function() {
                                                            var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                            var fileInput = document.getElementById('fcnic');
                                                            var filePath = fileInput.value;
    
                                                            if (!allowedExtensions.exec(filePath)) {
                                                                alert('Please upload png jpeg and jpg file.');
                                                                fileInput.value = '';
                                                                return false;
                                                            }
                                                        });
                                                    </script>

                                                </div>
                                                <div class="col-md-8">
                                                    <strong><label class="required" for="fcnic">والد/سرپرست کے
                                                            شناختی
                                                            کارڈ کی سامنے سے تصویر</label></strong>
                                                </div>

                                            </div>
                                            <!------------>

                                            <div class="row" style="line-height:2em;">

                                                <div class="col-md-4">
                                                    @if ($value->fcnicback != null)
                                                        <a
                                                            href="{{ asset('https://bm.punjab.gov.pk/uploads/fathercnic/' . $value->fcnicback) }}">والد
                                                            شناختی کارڈ بیک سائیڈ دیکھیں</a>
                                                    @endif
                                                    <input type="file" id="fcnicback" name="fcnicback">
                                                    <script>
                                                        document.getElementById('fcnicback').addEventListener('change', function() {
                                                            var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                            var fileInput = document.getElementById('fcnicback');
                                                            var filePath = fileInput.value;
    
                                                            if (!allowedExtensions.exec(filePath)) {
                                                                alert('Please upload png jpeg and jpg file.');
                                                                fileInput.value = '';
                                                                return false;
                                                            }
                                                        });
                                                    </script>
                                                </div>
                                                <div class="col-md-8">
                                                    <strong><label class="required" for="fcnicback">والد/سرپرست کے
                                                            شناختی کارڈ کی پچھلی جانب سے تصویر</label></strong>
                                                </div>

                                            </div>
                                            <!------------>
                                            <div class="row" style="line-height:2em;">

                                                <div class="col-md-4">
                                                    @if ($value->scnic != null)
                                                        <a
                                                            href="{{ asset('https://bm.punjab.gov.pk/uploads/studentcnic/' . $value->fcnicback) }}">اسٹوڈنٹ
                                                            سینیک فرنٹ سائیڈ ملاحظہ کریں</a>
                                                    @endif
                                                    <input type="file" id="scnic" name="scnic">
                                                    <script>
                                                        document.getElementById('scnic').addEventListener('change', function() {
                                                            var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                            var fileInput = document.getElementById('scnic');
                                                            var filePath = fileInput.value;
    
                                                            if (!allowedExtensions.exec(filePath)) {
                                                                alert('Please upload png jpeg and jpg file.');
                                                                fileInput.value = '';
                                                                return false;
                                                            }
                                                        });
                                                    </script>
                                                </div>
                                                <div class="col-md-8">
                                                    <strong><label class="" for="scnic">(اگر بنا ہوا
                                                            ہے)طالبعلم کے شناختی کارڈ کی۔
                                                            سامنے سے تصویر</label></strong>
                                                </div>
                                            </div>
                                            <!------------>
                                            <div class="row" style="line-height:2em;">

                                                <div class="col-md-4">
                                                    @if ($value->scnicback != null)
                                                        <a
                                                            href="{{ asset('https://bm.punjab.gov.pk/uploads/studentcnic/' . $value->scnicback) }}">اسٹوڈنٹ
                                                            سینیک بیک سائیڈ دیکھیں</a>
                                                    @endif
                                                    <input type="file" id="scnicback" name="scnicback">
                                                    <script>
                                                        document.getElementById('scnicback').addEventListener('change', function() {
                                                            var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                            var fileInput = document.getElementById('scnicback');
                                                            var filePath = fileInput.value;
    
                                                            if (!allowedExtensions.exec(filePath)) {
                                                                alert('Please upload png jpeg and jpg file.');
                                                                fileInput.value = '';
                                                                return false;
                                                            }
                                                        });
                                                    </script>
                                                </div>
                                                <div class="col-md-8">
                                                    <strong><label for="scnic">(اگر بنا ہوا ہے)طالبعلم کے شناختی
                                                            کارڈ کی۔
                                                            پچھلی جانب سے تصویر</label></strong>
                                                </div>
                                            </div>
                                            <!------------>
                                            <div class="row" style="line-height:2em;">

                                                <div class="col-md-4">
                                                    @if ($value->slip != null)
                                                        <a
                                                            href="{{ asset('https://bm.punjab.gov.pk/uploads/sallaryslip/' . $value->slip) }}">تنخواہ
                                                            کی پرچی دیکھیں</a>
                                                    @endif
                                                    <input type="file" id="slip" name="slip">
                                                    <script>
                                                        document.getElementById('slip').addEventListener('change', function() {
                                                            var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                            var fileInput = document.getElementById('slip');
                                                            var filePath = fileInput.value;
    
                                                            if (!allowedExtensions.exec(filePath)) {
                                                                alert('Please upload png jpeg and jpg file.');
                                                                fileInput.value = '';
                                                                return false;
                                                            }
                                                        });
                                                    </script>
                                                </div>
                                                <div class="col-md-8">

                                                    <strong><label for="slip">والد/سرپرست کی تنخواہ کی
                                                            رسید</label></strong>
                                                </div>

                                            </div>
                                            <!------------>

                                            <div class="row" style="line-height:2em;">


                                                <div class="col-md-4">
                                                    @if ($value->deathcerti != null)
                                                        <a
                                                            href="{{ asset('https://bm.punjab.gov.pk/uploads/death/' . $value->deathcerti) }}">ڈیتھ
                                                            سرٹیفکیٹ دیکھیں</a>
                                                    @endif
                                                    <input type="file" id="deathcerti" name="deathcerti">
                                                    <script>
                                                        document.getElementById('deathcerti').addEventListener('change', function() {
                                                            var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                            var fileInput = document.getElementById('deathcerti');
                                                            var filePath = fileInput.value;
    
                                                            if (!allowedExtensions.exec(filePath)) {
                                                                alert('Please upload png jpeg and jpg file.');
                                                                fileInput.value = '';
                                                                return false;
                                                            }
                                                        });
                                                    </script>
                                                </div>
                                                <div class="col-md-8">

                                                    <strong><label class="" for="deathcerti">والد کی وفات کا
                                                            سرٹیفیکیٹ</label></strong>
                                                </div>

                                            </div>
                                            <!------------>

                                            <div class="row" style="line-height:2em;">

                                                <div class="col-md-4">
                                                    @if ($value->disablecerti != null)
                                                        <a
                                                            href="{{ asset('https://bm.punjab.gov.pk/uploads/disability/' . $value->disablecerti) }}">غیر
                                                            فعال سرٹیفکیٹ دیکھیں</a>
                                                    @endif
                                                    <input type="file" id="disablecerti" name="disablecerti">
                                                    <script>
                                                        document.getElementById('disablecerti').addEventListener('change', function() {
                                                            var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                            var fileInput = document.getElementById('disablecerti');
                                                            var filePath = fileInput.value;
    
                                                            if (!allowedExtensions.exec(filePath)) {
                                                                alert('Please upload png jpeg and jpg file.');
                                                                fileInput.value = '';
                                                                return false;
                                                            }
                                                        });
                                                    </script>
                                                </div>
                                                <div class="col-md-8">

                                                    <strong><label class="" for="disablecerti">معذوری
                                                            سرٹیفیکیٹ(اگر
                                                            معذور ہیں)</label></strong>
                                                </div>
                                            </div>
                                            <!------------>

                                            <div class="row" style="line-height:2em;">

                                                <div class="col-md-4">
                                                    @if ($value->admcerti != null)
                                                        <a
                                                            href="{{ asset('https://bm.punjab.gov.pk/uploads/admission/' . $value->admcerti) }}">داخلہ
                                                            سرٹیفکیٹ دیکھیں</a>
                                                    @endif
                                                    <input type="file" id="admcerti" name="admcerti">
                                                    <script>
                                                        document.getElementById('admcerti').addEventListener('change', function() {
                                                            var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                            var fileInput = document.getElementById('admcerti');
                                                            var filePath = fileInput.value;
    
                                                            if (!allowedExtensions.exec(filePath)) {
                                                                alert('Please upload png jpeg and jpg file.');
                                                                fileInput.value = '';
                                                                return false;
                                                            }
                                                        });
                                                    </script>
                                                </div>
                                                <div class="col-md-8">
                                                    <strong><label for="admcerti">ادارے کا داخلہ
                                                            سرٹیفیکیٹ</label></strong>
                                                </div>
                                            </div>
                                            <!------------>

                                            <div class="row" style="line-height:2em;">

                                                <div class="col-md-4">
                                                    @if ($value->resultcard != null)
                                                        <a
                                                            href="{{ asset('https://bm.punjab.gov.pk/uploads/resultcard/' . $value->resultcard) }}">نتائج
                                                            کا کارڈ دیکھیں</a>
                                                    @endif
                                                    <input type="file" id="resultcard" name="resultcard">
                                                    <script>
                                                        document.getElementById('resultcard').addEventListener('change', function() {
                                                            var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                            var fileInput = document.getElementById('resultcard');
                                                            var filePath = fileInput.value;
    
                                                            if (!allowedExtensions.exec(filePath)) {
                                                                alert('Please upload png jpeg and jpg file.');
                                                                fileInput.value = '';
                                                                return false;
                                                            }
                                                        });
                                                    </script>
                                                </div>

                                                <div class="col-md-8">

                                                    <strong><label class="" for="resultcard">سابقہ سالانہ
                                                            امتحان
                                                            کارزلٹ کارڈ</label></strong>
                                                </div>
                                            </div>
                                            <!------------>

                                            <div class="row" style="line-height:2em;">

                                                <div class="col-md-4">
                                                    @if ($value->scholcerti != null)
                                                        <a
                                                            href="{{ asset('https://bm.punjab.gov.pk/uploads/scholarship/' . $value->scholcerti) }}">اسکالرشپ
                                                            سرٹیفکیٹ دیکھیں</a>
                                                    @endif
                                                    <input type="file" id="scholcerti" name="scholcerti">
                                                    <script>
                                                        document.getElementById('scholcerti').addEventListener('change', function() {
                                                            var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                            var fileInput = document.getElementById('scholcerti');
                                                            var filePath = fileInput.value;
    
                                                            if (!allowedExtensions.exec(filePath)) {
                                                                alert('Please upload png jpeg and jpg file.');
                                                                fileInput.value = '';
                                                                return false;
                                                            }
                                                        });
                                                    </script>
                                                </div>

                                                <div class="col-md-8">

                                                    <strong><label class="" for="scholcerti">وظیفے کا
                                                            سرٹیفکیٹ</label></strong>
                                                </div>
                                            </div>
                                            <!------------>

                                            <div class="row" style="line-height:2em;">

                                                <div class="col-md-4">
                                                    @if ($value->hostelcerti != null)
                                                        <a
                                                            href="{{ asset('https://bm.punjab.gov.pk/uploads/hostel/' . $value->hostelcerti) }}">ہاسٹل
                                                            سرٹیفکیٹ دیکھیں </a>
                                                    @endif
                                                    <input type="file" id="hostelcerti" name="hostelcerti">
                                                    <script>
                                                        document.getElementById('hostelcerti').addEventListener('change', function() {
                                                            var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                            var fileInput = document.getElementById('hostelcerti');
                                                            var filePath = fileInput.value;
    
                                                            if (!allowedExtensions.exec(filePath)) {
                                                                alert('Please upload png jpeg and jpg file.');
                                                                fileInput.value = '';
                                                                return false;
                                                            }
                                                        });
                                                    </script>
                                                </div>
                                                <div class="col-md-8">

                                                    <strong><label class="" for="hostelcerti">ہاسٹل کی رہائش
                                                            کا
                                                            سرٹیفکیٹ</label></strong>
                                                </div>
                                            </div>
                                            <!------------>

                                            <div class="row" style="line-height:2em;">

                                                <div class="col-md-4">
                                                    @if ($value->nohostelcerti != null)
                                                        <a
                                                            href="{{ asset('https://bm.punjab.gov.pk/uploads/noshostel/' . $value->nohostelcerti) }}">View
                                                            No Hostel Certificate</a>
                                                    @endif
                                                    <input type="file" id="nohostelcerti" name="nohostelcerti">
                                                    <script>
                                                        document.getElementById('nohostelcerti').addEventListener('change', function() {
                                                            var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                            var fileInput = document.getElementById('nohostelcerti');
                                                            var filePath = fileInput.value;
    
                                                            if (!allowedExtensions.exec(filePath)) {
                                                                alert('Please upload png jpeg and jpg file.');
                                                                fileInput.value = '';
                                                                return false;
                                                            }
                                                        });
                                                    </script>
                                                </div>
                                                <div class="col-md-8">

                                                    <strong><label class="" for="nohostelcerti">اگر تعلیمی
                                                            ادارہ ہاسٹل
                                                            میں رہائش کی پیشکش نہیں کرتا تو سرٹیفکیٹ منسلک
                                                            کریں</label></strong>
                                                </div>
                                            </div>
                                            <!------------>

                                            <!-- <button type="submit" class="btn btn-primary" style="float:right; margin-bottom:20px; margin-top:20px;">Submit</button> -->
                                            {{-- </form> --}}
                                        </div>
                                    @endforeach
                                    }
                                @else
                                    <input type="hidden" id="sdata" value="">
                                    <div class="col-5">
                                        <h2 class="steps" style="text-align:left;color:#1B5400;">Step 3 - 4</h2>
                                    </div>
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

                                                        <select name="relation" class="form-control"
                                                            id="relation" placeholder="">
                                                            <option disabled selected value
                                                                style="text-align: right;">واحد
                                                                آپشن منتخب کریں
                                                            </option>
                                                            <option>Mother</option>
                                                            <option>Father</option>
                                                            <!-- <option>Husband/wife</option> -->
                                                            <!-- <option>Son</option>
                                                            <option>Daughter</option> -->
                                                            <option>Sister</option>
                                                            <option>Brother</option>
                                                            <option>Close Relative</option>
                                                            <option>Friend</option>
                                                            <option>Gaurdian</option>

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
                                                        <input type="number" class="form-control"
                                                            id="studentcnic" name="studentcnic" placeholder="">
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
                                                        <input type="text" class="form-control"
                                                            id="studentname" name="studentname" placeholder="">
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="row">
                                            <div class="col-md-4">
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label class="required" for="rollnumber">کلاس رول
                                                                نمبر</label></strong>
                                                        <input type="number" class="form-control" id="rollnumber"
                                                            name="rollnumber" placeholder=" ">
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
                                                            name="schoolname" placeholder="">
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
                                                            name="grade" placeholder="Select Income Range">
                                                            <option disabled selected value>واحد آپشن منتخب کریں
                                                            </option>
                                                            <option>First year</option>
                                                            <option>Second year</option>
                                                            <option>Third Year</option>
                                                            <option>Fourth year</option>
                                                            <option>Masters</option>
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
                                                        <input type="number" class="form-control" id="tmarks"
                                                            name="tmarks" placeholder="">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <strong><label class="required" for="obmarks">حاصل کردہ
                                                                نمبر</label></strong>
                                                        <input type="number" class="form-control" id="obmarks"
                                                            name="obmarks" placeholder="">
                                                    </div>
                                                </div>
                                            </div>

                                        </div>


                                        <b style=" line-height:2em;"><u>دستاویزات/سرٹیفکیٹ اپ لوڈ
                                                کریں</u></b><br>
                                        <br>

                                        <div class="row" style="line-height:2em;">
                                            <div class="col-md-4">
                                                <input type="file" id="fcnic" name="fcnic">
                                                <script>
                                                    document.getElementById('fcnic').addEventListener('change', function() {
                                                        var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                        var fileInput = document.getElementById('fcnic');
                                                        var filePath = fileInput.value;

                                                        if (!allowedExtensions.exec(filePath)) {
                                                            alert('Please upload png jpeg and jpg file.');
                                                            fileInput.value = '';
                                                            return false;
                                                        }
                                                    });
                                                </script>

                                            </div>
                                            <div class="col-md-8">
                                                <strong><label class="required" for="fcnic">والد/سرپرست کے شناختی
                                                        کارڈ کی سامنے سے تصویر</label></strong>
                                            </div>

                                        </div>
                                        <!------------>

                                        <div class="row" style="line-height:2em;">
                                            <div class="col-md-4">
                                                <input type="file" id="fcnicback" name="fcnicback">
                                                <script>
                                                    document.getElementById('fcnicback').addEventListener('change', function() {
                                                        var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                        var fileInput = document.getElementById('fcnicback');
                                                        var filePath = fileInput.value;

                                                        if (!allowedExtensions.exec(filePath)) {
                                                            alert('Please upload png jpeg and jpg file.');
                                                            fileInput.value = '';
                                                            return false;
                                                        }
                                                    });
                                                </script>
                                            </div>
                                            <div class="col-md-8">
                                                <strong><label class="required" for="fcnicback">والد/سرپرست کے
                                                        شناختی کارڈ کی پچھلی جانب سے تصویر</label></strong>
                                            </div>

                                        </div>
                                        <!------------>
                                        <div class="row" style="line-height:2em;">

                                            <div class="col-md-4">
                                                <input type="file" id="scnic" name="scnic">
                                                <script>
                                                    document.getElementById('scnic').addEventListener('change', function() {
                                                        var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                        var fileInput = document.getElementById('scnic');
                                                        var filePath = fileInput.value;

                                                        if (!allowedExtensions.exec(filePath)) {
                                                            alert('Please upload png jpeg and jpg file.');
                                                            fileInput.value = '';
                                                            return false;
                                                        }
                                                    });
                                                </script>
                                            </div>
                                            <div class="col-md-8">
                                                <strong><label class="" for="scnic">(اگر بنا ہوا ہے)طالبعلم
                                                        کے شناختی کارڈ کی۔
                                                        سامنے سے تصویر</label></strong>
                                            </div>
                                        </div>
                                        <!------------>
                                        <div class="row" style="line-height:2em;">

                                            <div class="col-md-4">
                                                <input type="file" id="scnicback" name="scnicback">
                                                <script>
                                                    document.getElementById('scnicback').addEventListener('change', function() {
                                                        var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                        var fileInput = document.getElementById('scnicback');
                                                        var filePath = fileInput.value;

                                                        if (!allowedExtensions.exec(filePath)) {
                                                            alert('Please upload png jpeg and jpg file.');
                                                            fileInput.value = '';
                                                            return false;
                                                        }
                                                    });
                                                </script>
                                            </div>
                                            <div class="col-md-8">
                                                <strong><label for="scnic">(اگر بنا ہوا ہے)طالبعلم کے شناختی کارڈ
                                                        کی۔
                                                        پچھلی جانب سے تصویر</label></strong>
                                            </div>
                                        </div>
                                        <!------------>
                                        <div class="row" style="line-height:2em;">

                                            <div class="col-md-4">
                                                <input type="file" id="slip" name="slip">
                                                <script>
                                                    document.getElementById('slip').addEventListener('change', function() {
                                                        var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                        var fileInput = document.getElementById('slip');
                                                        var filePath = fileInput.value;

                                                        if (!allowedExtensions.exec(filePath)) {
                                                            alert('Please upload png jpeg and jpg file.');
                                                            fileInput.value = '';
                                                            return false;
                                                        }
                                                    });
                                                </script>

                                            </div>
                                            <div class="col-md-8">

                                                <strong><label for="slip">والد/سرپرست کی تنخواہ کی
                                                        رسید</label></strong>
                                            </div>

                                        </div>
                                        <!------------>

                                        <div class="row" style="line-height:2em;">


                                            <div class="col-md-4">
                                                <input type="file" id="deathcerti" name="deathcerti">
                                                <script>
                                                    document.getElementById('deathcerti').addEventListener('change', function() {
                                                        var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                        var fileInput = document.getElementById('deathcerti');
                                                        var filePath = fileInput.value;

                                                        if (!allowedExtensions.exec(filePath)) {
                                                            alert('Please upload png jpeg and jpg file.');
                                                            fileInput.value = '';
                                                            return false;
                                                        }
                                                    });
                                                </script>
                                            </div>
                                            <div class="col-md-8">

                                                <strong><label class="" for="deathcerti">والد کی وفات کا
                                                        سرٹیفیکیٹ</label></strong>
                                            </div>

                                        </div>
                                        <!------------>

                                        <div class="row" style="line-height:2em;">

                                            <div class="col-md-4">
                                                <input type="file" id="disablecerti" name="disablecerti">
                                                <script>
                                                    document.getElementById('disablecerti').addEventListener('change', function() {
                                                        var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                        var fileInput = document.getElementById('disablecerti');
                                                        var filePath = fileInput.value;

                                                        if (!allowedExtensions.exec(filePath)) {
                                                            alert('Please upload png jpeg and jpg file.');
                                                            fileInput.value = '';
                                                            return false;
                                                        }
                                                    });
                                                </script>
                                            </div>
                                            <div class="col-md-8">

                                                <strong><label class="" for="disablecerti">معذوری
                                                        سرٹیفیکیٹ(اگر
                                                        معذور ہیں)</label></strong>
                                            </div>
                                        </div>
                                        <!------------>

                                        <div class="row" style="line-height:2em;">

                                            <div class="col-md-4">
                                                <input type="file" id="admcerti" name="admcerti">
                                                <script>
                                                    document.getElementById('admcerti').addEventListener('change', function() {
                                                        var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                        var fileInput = document.getElementById('admcerti');
                                                        var filePath = fileInput.value;

                                                        if (!allowedExtensions.exec(filePath)) {
                                                            alert('Please upload png jpeg and jpg file.');
                                                            fileInput.value = '';
                                                            return false;
                                                        }
                                                    });
                                                </script>

                                            </div>
                                            <div class="col-md-8">
                                                <strong><label for="admcerti">ادارے کا داخلہ
                                                        سرٹیفیکیٹ</label></strong>
                                            </div>
                                        </div>
                                        <!------------>

                                        <div class="row" style="line-height:2em;">

                                            <div class="col-md-4">
                                                <input type="file" id="resultcard" name="resultcard">
                                                <script>
                                                    document.getElementById('resultcard').addEventListener('change', function() {
                                                        var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                        var fileInput = document.getElementById('resultcard');
                                                        var filePath = fileInput.value;

                                                        if (!allowedExtensions.exec(filePath)) {
                                                            alert('Please upload png jpeg and jpg file.');
                                                            fileInput.value = '';
                                                            return false;
                                                        }
                                                    });
                                                </script>
                                            </div>

                                            <div class="col-md-8">

                                                <strong><label class="" for="resultcard">سابقہ سالانہ امتحان
                                                        کارزلٹ کارڈ</label></strong>
                                            </div>
                                        </div>
                                        <!------------>

                                        <div class="row" style="line-height:2em;">

                                            <div class="col-md-4">
                                                <input type="file" id="scholcerti" name="scholcerti">
                                                <script>
                                                    document.getElementById('scholcerti').addEventListener('change', function() {
                                                        var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                        var fileInput = document.getElementById('scholcerti');
                                                        var filePath = fileInput.value;

                                                        if (!allowedExtensions.exec(filePath)) {
                                                            alert('Please upload png jpeg and jpg file.');
                                                            fileInput.value = '';
                                                            return false;
                                                        }
                                                    });
                                                </script>
                                            </div>

                                            <div class="col-md-8">

                                                <strong><label class="" for="scholcerti">وظیفے کا
                                                        سرٹیفکیٹ</label></strong>
                                            </div>
                                        </div>
                                        <!------------>

                                        <div class="row" style="line-height:2em;">

                                            <div class="col-md-4">
                                                <input type="file" id="hostelcerti" name="hostelcerti">
                                                <script>
                                                    document.getElementById('hostelcerti').addEventListener('change', function() {
                                                        var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                        var fileInput = document.getElementById('hostelcerti');
                                                        var filePath = fileInput.value;

                                                        if (!allowedExtensions.exec(filePath)) {
                                                            alert('Please upload png jpeg and jpg file.');
                                                            fileInput.value = '';
                                                            return false;
                                                        }
                                                    });
                                                </script>

                                            </div>
                                            <div class="col-md-8">

                                                <strong><label class="" for="hostelcerti">ہاسٹل کی رہائش کا
                                                        سرٹیفکیٹ</label></strong>
                                            </div>
                                        </div>
                                        <!------------>

                                        <div class="row" style="line-height:2em;">

                                            <div class="col-md-4">
                                                <input type="file" id="nohostelcerti" name="nohostelcerti">
                                                <script>
                                                    document.getElementById('nohostelcerti').addEventListener('change', function() {
                                                        var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                        var fileInput = document.getElementById('nohostelcerti');
                                                        var filePath = fileInput.value;

                                                        if (!allowedExtensions.exec(filePath)) {
                                                            alert('Please upload png jpeg and jpg file.');
                                                            fileInput.value = '';
                                                            return false;
                                                        }
                                                    });
                                                </script>
                                            </div>
                                            <div class="col-md-8">

                                                <strong><label class="" for="nohostelcerti">اگر تعلیمی ادارہ
                                                        ہاسٹل
                                                        میں رہائش کی پیشکش نہیں کرتا تو سرٹیفکیٹ منسلک
                                                        کریں</label></strong>
                                            </div>
                                        </div>
                                        <!------------>

                                        <!-- <button type="submit" class="btn btn-primary" style="float:right; margin-bottom:20px; margin-top:20px;">Submit</button> -->
                                        {{-- </form> --}}
                                    </div>
                                @endif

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
                        <input type="button" name="next" class="next action-button" value="Next" /> <input
                            type="button" name="previous" class="previous action-button-previous"
                            value="Previous" />
                        <!-- <input type="button" name="next" class="next action-button" value="Next" /> <input type="button" name="previous" class="previous action-button-previous" value="Previous" /> -->
                    </fieldset>
                    @foreach ($regform as $reg)
                        <fieldset style="display: none;">
                            <div class="container">
                                <div class="form-card">
                                    <div class="row">
                                        <div class="col-5 mt-3">
                                            <h2 class="steps" style="text-align:left;color:#1B5400;">Step 2 - 3
                                            </h2>
                                        </div>
                                        <div class="col-7 mt-3">
                                            <h2 class="fs-title" style="color:black;">ذاتی معلومات</h2>
                                        </div>
                                    </div>

                                    <br>
                                    <br>

                                    <input type="hidden" id="user_id" name="user_id"
                                        value="{{ auth()->user()->id }}">
                                    {{-- Profile Image --}}

                                    <div class="row">

                                        <div class="col-md-6">
                                        </div>


                                        <div class="col-md-6">
                                            <label><b>اپنی تصویر اپ لوڈ کریں۔</b></label><br>
                                            <!-- partial:index.partial.html -->
                                            <input type="hidden" name="image" value="{{ $reg->image }}">
                                            @if ($reg->image == null || $reg->image == 'N/A')
                                                <img id="blah" src="http://placehold.it/180" width="127px"
                                                    alt="No image Selected" />
                                            @else
                                                <img id="blah"
                                                    src="{{ asset('https://bm.punjab.gov.pk/uploads/profileimage/' . $reg->image) }}"
                                                    width="127px" --}} alt="No image Selected" />
                                            @endif
                                            <input type="file" id="image" name="image"
                                                style="width: 70%;" onchange="readURL(this);" />

                                                <script>
                                                    document.getElementById('image').addEventListener('change', function() {
                                                        var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
                                                        var fileInput = document.getElementById('image'); // Corrected ID
                                                        var filePath = fileInput.value;
                                                
                                                        if (!allowedExtensions.exec(filePath)) {
                                                            alert('Please upload files with extensions .png, .jpeg, or .jpg only.');
                                                            fileInput.value = ''; // Reset the file input value
                                                            return false;
                                                        }
                                                    });
                                                </script>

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
                                                        name="disable" {{ $reg->disable == 'Yes' ? 'checked' : '' }}
                                                        type="radio" id="disable" value="Yes">
                                                    <label class="form-check-label" for="Yes"
                                                        style="margin-bottom: 25px;">جی ہاں</label><br>
                                                </div><br>
                                                <div class="form-check form-check-inline"
                                                    style="margin-left:30px;line-height: 1.5;">
                                                    <input onchange="yesnoCheck3(this);"
                                                        {{ $reg->disable == 'No' ? 'checked' : '' }}
                                                        class="form-check-input" name="disable" type="radio"
                                                        id="disable2" value="No">
                                                    <label class="form-check-label" for="No"
                                                        style="margin-bottom: 25px;">نہیں</label><br>
                                                </div><br>
                                            </div>
                                            @error('disable')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>



                                    <div class="row" style="margin-top:20px;">
                                        <div id="reg" name="reg" class="col-8" style="display:none">
                                            <h5>اگر معذوری ہے تو اپنارجسٹریشن نمبر درج کریں۔</h5>
                                        </div>
                                    </div>
                                    <br>
                                    <div style="color:red" id="result"></div>

                                    <div class="row" style="margin-top:10px;" id="pcrdp">
                                        <div class="col-2" style="display:none" id="regnum" name="regnum">
                                            <p>PCRDP</p>

                                        </div>
                                        <?php
                                        if ($reg->pcrdp == 'NO' || $reg->pcrdp == '' || $reg->pcrdp == 'N/A') {
                                            $regnum = null;
                                            $regdt = null;
                                            $regd = null;
                                            $regb = null;
                                            $pb = null;
                                        } else {
                                            $pcrdpno = explode('/', $reg->pcrdp);
                                            $regnum = explode('-', $pcrdpno[3]);
                                            $regdt = $pcrdpno[1];
                                            $regd = $pcrdpno[2];
                                            $regb = $pcrdpno[3];
                                            $pb = $regnum[2];
                                        }
                                        ?>
                                        <div class="col-2">
                                            <select class="form-control" id="regdt" name="regdt"
                                                style="display:none">
                                                <option value="">Select</option>
                                                @foreach (App\Models\Regdt::all() as $key => $value)
                                                    <option {{ $regdt == $value->name ? 'selected' : '' }}
                                                        value="{{ $value->name }}">{{ $value->name }}</option>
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
                                            <p style="display:none;" id="pb" name="pb">-PB-</p>
                                        </div>
                                        <div class="col-2">
                                            <input type="number" placeholder="Type Registration Number"
                                                class="form-control" value="{{ $pb }}" id="regn"
                                                name="regn" style="display:none">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <div class="form-group">
                                                    <strong><label for="district"
                                                            style="text-align: right;">ضلع</label></strong>
                                                    @foreach ($district as $dist)
                                                        @if ($reg->district == $dist->id)
                                                            <input readonly type="text" class="form-control"
                                                                value="{{ $dist->dname }}">
                                                            <input readonly type="hidden" class="form-control"
                                                                id="district" name="district"
                                                                value="{{ $dist->id }}">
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
                                                        @if ($reg->tehsil == $teh->id)
                                                            <input readonly type="text" class="form-control"
                                                                value="{{ $teh->tname }}">
                                                            <input readonly type="hidden" class="form-control"
                                                                id="tehsil" name="tehsil"
                                                                value="{{ $teh->id }}">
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
                                                        value="{{ $reg->applicantname }}">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="form-group">
                                                    <strong><label class="required" for="contact"
                                                            style="text-align: right;">رابطہ نمبر</label></strong>
                                                    <input readonly type="text" class="form-control"
                                                        id="contact" name="contact"
                                                        value="{{ $reg->contact }}">
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="form-group">
                                                    <strong><label class="required" for="cnic"
                                                            style="text-align: right;">شناختی کارڈ/بے
                                                            فارم</label></strong>

                                                    <input readonly type="number" class="form-control"
                                                        id="cnic" name="cnic"
                                                        value="{{ $reg->cnic }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="form-group">
                                                    <strong><label for="fathername"
                                                            style="text-align: right;">والد/سرپرست کا
                                                            نام</label></strong>
                                                    <input type="text" class="form-control" id="fathername"
                                                        name="fathername" placeholder=""
                                                        value="{{ $reg->fathername }}">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="form-group">
                                                    <strong><label class="required" for="dob"
                                                            style="text-align: right;">تاریخ پیدائش</label></strong>
                                                    <input type="date" class="form-control"
                                                        value="{{ $reg->dob }}" id="dob"
                                                        name="dob">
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
                                                    <option {{ $reg->agegroup == '5-10' ? 'selected' : '' }}>5-10
                                                    </option>
                                                    <option {{ $reg->agegroup == '11-15' ? 'selected' : '' }}>11-15
                                                    </option>
                                                    <option {{ $reg->agegroup == '16-20' ? 'selected' : '' }}>16-20
                                                    </option>
                                                    <option {{ $reg->agegroup == '21-25' ? 'selected' : '' }}>21-25
                                                    </option>
                                                    <option {{ $reg->agegroup == '26-30' ? 'selected' : '' }}>26-30
                                                    </option>
                                                    <option {{ $reg->agegroup == '31-35' ? 'selected' : '' }}>31-35
                                                    </option>
                                                    <option {{ $reg->agegroup == '36-40' ? 'selected' : '' }}>36-40
                                                    </option>
                                                    <option {{ $reg->agegroup == '41-45' ? 'selected' : '' }}>41-45
                                                    </option>
                                                    <option {{ $reg->agegroup == '46-50' ? 'selected' : '' }}>46-50
                                                    </option>
                                                    <option {{ $reg->agegroup == '51-55' ? 'selected' : '' }}>51-55
                                                    </option>
                                                    <option {{ $reg->agegroup == '56-60' ? 'selected' : '' }}>56-60
                                                    </option>
                                                    <option {{ $reg->agegroup == '61-65' ? 'selected' : '' }}>61-65
                                                    </option>
                                                    <option {{ $reg->agegroup == '66-70' ? 'selected' : '' }}>66-70
                                                    </option>
                                                    <option {{ $reg->agegroup == '71-75' ? 'selected' : '' }}>71-75
                                                    </option>
                                                    <option {{ $reg->agegroup == '76-80' ? 'selected' : '' }}>76-80
                                                    </option>
                                                    <option {{ $reg->agegroup == '81-85' ? 'selected' : '' }}>81-85
                                                    </option>
                                                    <option {{ $reg->agegroup == '86-90' ? 'selected' : '' }}>86-90
                                                    </option>
                                                    <option {{ $reg->agegroup == '91-95' ? 'selected' : '' }}>91-95
                                                    </option>
                                                    <option {{ $reg->agegroup == '96-100' ? 'selected' : '' }}>96-100
                                                    </option>
                                                    <option {{ $reg->agegroup == '101-105' ? 'selected' : '' }}>
                                                        101-105</option>
                                                    <option {{ $reg->agegroup == '106-110' ? 'selected' : '' }}>
                                                        106-110</option>
                                                    <option {{ $reg->agegroup == '111-120' ? 'selected' : '' }}>
                                                        111-120</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <strong><label class="required" for="gender"
                                                        style="text-align: right;">جنس</label></strong>
                                                <select type="text" name="gender" class="form-control"
                                                    id="gender" placeholder="">
                                                    <option disabled value>واحد آپشن منتخب کریں</option>
                                                    <option {{ $reg->gender == 'Male' ? 'selected' : '' }}>Male
                                                    </option>
                                                    <option {{ $reg->gender == 'Female' ? 'selected' : '' }}>Female
                                                    </option>
                                                    <option {{ $reg->gender == 'Transgender' ? 'selected' : '' }}>
                                                        Transgender</option>
                                                </select>
                                            </div>
                                        </div>


                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="form-group">
                                                    <strong><label class="required" for="parentincome"
                                                            style="text-align: right;">آپ کی ماہانہ
                                                            آمدنی</label></strong>
                                                    <!-- <input type="text" class="form-control" id="parentincome" name="parentincome" placeholder="Enter Address"> -->
                                                    <select name="yourincome" class="form-control" id="yourincome"
                                                        placeholder="">
                                                        <option disabled selected value>واحد آپشن منتخب کریں</option>
                                                        <option {{ $reg->yourincome == '0' ? 'selected' : '' }}>0
                                                        </option>
                                                        <option {{ $reg->yourincome == '1-20k' ? 'selected' : '' }}>
                                                            1-20k</option>
                                                        <option {{ $reg->yourincome == '21k-40k' ? 'selected' : '' }}>
                                                            21k-40k</option>
                                                        <option {{ $reg->yourincome == '41k-60k' ? 'selected' : '' }}>
                                                            41k-60k</option>
                                                        <option
                                                            {{ $reg->yourincome == '60k and above' ? 'selected' : '' }}>
                                                            60k and above</option>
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
                                                    <select name="parentincome" class="form-control"
                                                        id="parentincome" placeholder="">
                                                        <option disabled selected value>واحد آپشن منتخب کریں</option>
                                                        <option {{ $reg->parentincome == '0' ? 'selected' : '' }}>0
                                                        </option>
                                                        <option {{ $reg->parentincome == '1-20k' ? 'selected' : '' }}>
                                                            1-20k</option>
                                                        <option
                                                            {{ $reg->parentincome == '21k-40k' ? 'selected' : '' }}>
                                                            21k-40k</option>
                                                        <option
                                                            {{ $reg->parentincome == '41k-60k' ? 'selected' : '' }}>
                                                            41k-60k</option>
                                                        <option
                                                            {{ $reg->parentincome == '60k and above' ? 'selected' : '' }}>
                                                            61k and above</option>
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
                                                            style="text-align: right;">موجودہ پتہ</label></strong>
                                                    <input type="text" class="form-control" id="present"
                                                        name="address" placeholder=""
                                                        value="{{ $reg->address }}">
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
                                                        value="{{ $reg->paddress }}" name="paddress"
                                                        placeholder="" required>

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
                                            <input type="date" class="form-control" id="reg_date"
                                                name="reg_date" disabled>

                                            <script>
                                                // Get today's date
                                                let today = new Date();

                                                // Format date to YYYY-MM-DD (required by input type="date")
                                                let formattedDate = today.toISOString().substr(0, 10);

                                                // Set the value of the input field
                                                document.getElementById('reg_date').value = formattedDate;
                                            </script>

                                        </div>
                                    </div>
                                    <label style="text-align:right;"><b> نوٹ: ان درخواست گزار کو ترجیح دی جائے گی
                                            جنہیں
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
                                                                {{ $reg->service == 'Yes' ? 'checked' : '' }}
                                                                class="form-check-input" name="service"
                                                                type="radio" id="serviceyes" value="Yes">
                                                            <label class="form-check-label" for="service"
                                                                style="margin-bottom: 25px;">جی ہاں</label><br>
                                                        </div><br>
                                                        <div class="form-check form-check-inline"
                                                            style="margin-left:30px; line-height: 0.5;">
                                                            <input onchange="yesnoCheck22(this);"
                                                                {{ $reg->service == 'No' ? 'checked' : '' }}
                                                                class="form-check-input" name="service"
                                                                type="radio" id="serviceno" value="No">
                                                            <label class="form-check-label" for="service"
                                                                style="margin-bottom: 25px;">نہیں</label><br>
                                                        </div><br>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                        </div>
                                        <div class="col-md-6">
                                            <?php
                                            $services = json_decode($reg->otherservice);
                                            if (is_array($services)) {
                                            } else {
                                                $services = [];
                                            }
                                            ?>
                                            <strong><label for="otherservice" name="otherser" id="otherser"
                                                    style="display:none;">سرکاری خدمات</label></strong>
                                            <select multiple class="select2-multiple form-control" id="otherservice"
                                                placeholder="Select Multiple Option" name="otherservice[]"
                                                multiple="multiple" style="display:none">
                                                <!-- <select name="otherservice" class="form-control" id="otherservice" style = "display:none"> -->
                                                <option disabled selected value style="text-align: right;"> ایک سے
                                                    زیادہ
                                                    منتخب کر سکتے ہیں</option>
                                                <!-- <option  id="devices" name="devices[]"  value="{{ $value->name }}">{{ $value->name }}</option> -->
                                                <option {{ in_array('Health Card', $services) ? 'selected' : '' }}
                                                    value="Health Card" style="text-align: right;">Health Card
                                                </option>
                                                <option {{ in_array('Khidmat Card', $services) ? 'selected' : '' }}
                                                    value="Khidmat Card" style="text-align: right;">Khidmat Card
                                                </option>
                                                <option {{ in_array('Government Job', $services) ? 'selected' : '' }}
                                                    value="Government Job" style="text-align: right;">Government Job
                                                </option>
                                                <option {{ in_array('Ehsaas Program', $services) ? 'selected' : '' }}
                                                    value="Ehsaas Program" style="text-align: right;">Ehsaas Program
                                                </option>
                                                <option {{ in_array('BISP', $services) ? 'selected' : '' }}
                                                    value="BISP" style="text-align: right;">BISP</option>
                                                <option {{ in_array('Bait-ul-Maal', $services) ? 'selected' : '' }}
                                                    value="Bait-ul-Maal" style="text-align: right;">Bait-ul-Maal
                                                </option>
                                                <option {{ in_array('Other', $services) ? 'selected' : '' }}
                                                    value="Other" style="text-align: right;">Other</option>
                                            </select>
                                        </div>
                                    </div>
                                    <br>

                                    <br>
                            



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
                                                                id="inlineCheckbox1" value="Yes"
                                                                name="affidavite">
                                                            <label class="form-check-label" for="inlineCheckbox1"
                                                                style="margin-left:20px;margin-top:-3px;">Yes</label>
                                                        </div>
                                                        <div class="col-md-2"></div>
                                                        <div class="col-md-4">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="inlineCheckbox2" value=""
                                                                name="affidavite" data-dismiss="modal">
                                                            <label class="form-check-label" for="inlineCheckbox2"
                                                                style="margin-left:20px;margin-top:-3px;">No</label>

                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-holder col-lg-12" id="childdetail" style=" width:100%;">
                                            <label for="children" style=""><u>آپ کے خاندان کی
                                                    تفصیل</u></label>
                                            <div class="" style="align-content:center;">
                                                <div class="table-responsive" style="overflow:auto">
                                                    <table id="test-table" class="table table-condensed">
                                                        <thead>
                                                            <tr>
                                                                <th style="text-align: right;" class="required">رشتہ
                                                                </th>
                                                                <th style="text-align: right;" class="required">نام
                                                                </th>

                                                            </tr>

                                                        </thead>
                                                        <tbody id="test-body">
                                                            @if ($relative == [])
                                                                <tr id="row">
                                                                    <td>
                                                                        <select name="rrelation[]"
                                                                            id="familyrelation" class="form-control"
                                                                            placeholder="">
                                                                            <option disabled selected value
                                                                                style="text-align: right;">واحد آپشن
                                                                                منتخب کریں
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
                                                                        <input name='rname[]' id="familyname"
                                                                            class="form-control" type='text'
                                                                            placeholder="نام" size="14"
                                                                            style="text-align: right;" />
                                                                    </td>

                                                                <tr>
                                                                    <th style="text-align: right;" class="required">
                                                                        عمر</th>
                                                                    <th style="text-align: right;" class="required">
                                                                        پیشہ</th>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <select name="rage[]" id="familyage"
                                                                            class="form-control" placeholder=""
                                                                            style="text-align: right;">
                                                                            <option disabled selected
                                                                                style="text-align: right;">واحد آپشن
                                                                                منتخب کریں
                                                                            </option>
                                                                            <option
                                                                                {{ $value->rage == '5-10' ? 'selected' : '' }}>
                                                                                5-10</option>
                                                                            <option>11-15</option>
                                                                            <option>16-20</option>
                                                                            <option>21-25</option>
                                                                            <option>26-30</option>
                                                                            <option>31-35</option>
                                                                            <option>36-40</option>
                                                                            <option>41-45</option>
                                                                            <option>46-50</option>
                                                                            <option>51-55</option>
                                                                            <option>56-60</option>
                                                                            <option>61-65</option>
                                                                            <option>66-70</option>
                                                                            <option>71-75</option>
                                                                            <option>76-80</option>
                                                                            <option>81-85</option>
                                                                            <option>86-90</option>
                                                                            <option>91-95</option>
                                                                            <option>96-100</option>
                                                                            <option>101-105</option>
                                                                            <option>106-110</option>
                                                                            <option>111-120</option>
                                                                        </select>
                                                                    </td>
                                                                    <td>
                                                                        <input name='roccupation[]'
                                                                            id="familyoccupation"
                                                                            class="form-control" value=''
                                                                            type='text' placeholder="پیشہ"
                                                                            size="14"
                                                                            style="text-align: right;" />

                                                                    </td>

                                                                </tr>
                                                                <tr>
                                                                    <th style="text-align: right;" class="required">
                                                                        تعلیم</th>
                                                                    <th style="text-align: right;" class="required">
                                                                        ماہانہ آمدنی</th>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <select name="reducation[]"
                                                                            id="familyeducation"
                                                                            class="form-control" placeholder="">
                                                                            <option disabled selected
                                                                                style="text-align: right;">واحد آپشن
                                                                                منتخب کریں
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

                                                                        <select name="rincome[]" id="familyincome"
                                                                            class="form-control" placeholder="">
                                                                            <option disabled selected
                                                                                style="text-align: right;">واحد آپشن
                                                                                منتخب کریں
                                                                            </option>
                                                                            <option value="0">0</option>
                                                                            <option value="1-20k">1-20k</option>
                                                                            <option value="21k-40k">21k-40k</option>
                                                                            <option value="41k-60k">41k-60k</option>
                                                                            <option value="61k and above">61k and
                                                                                above</option>
                                                                        </select>

                                                                    </td>

                                                                </tr>

                                                                <tr>
                                                                    <td style="text-align: center;">

                                                                    </td>
                                                                </tr>
                                                                </tr>
                                                            @else
                                                                @foreach ($relative as $key => $value)
                                                                    <input type="hidden" name="id[]"
                                                                        value="{{ $value->id }}">
                                                                    <tr id="row">
                                                                        <td>
                                                                            <select name="rrelation[]"
                                                                                id="familyrelation"
                                                                                class="form-control" placeholder="">
                                                                                <option disabled selected value
                                                                                    style="text-align: right;">واحد
                                                                                    آپشن منتخب کریں
                                                                                </option>
                                                                                <option
                                                                                    {{ $value->rrelation == 'Father' ? 'selected' : '' }}
                                                                                    value="Father">Father</option>
                                                                                <option
                                                                                    {{ $value->rrelation == 'Mother' ? 'selected' : '' }}
                                                                                    value="Mother">Mother</option>
                                                                                <option
                                                                                    {{ $value->rrelation == 'Son' ? 'selected' : '' }}
                                                                                    value="Son">Son</option>
                                                                                <option
                                                                                    {{ $value->rrelation == 'Wife' ? 'selected' : '' }}
                                                                                    value="Wife">Wife</option>
                                                                                <option
                                                                                    {{ $value->rrelation == 'Husband' ? 'selected' : '' }}
                                                                                    value="Husband">Husband</option>
                                                                                <option
                                                                                    {{ $value->rrelation == 'Daughter' ? 'selected' : '' }}
                                                                                    value="Daughter">Daughter</option>
                                                                                <option
                                                                                    {{ $value->rrelation == 'Brother' ? 'selected' : '' }}
                                                                                    value="Brother">Brother</option>
                                                                                <option
                                                                                    {{ $value->rrelation == 'Sister' ? 'selected' : '' }}
                                                                                    value="Sistet">Sister</option>

                                                                            </select>
                                                                        </td>
                                                                        <td>
                                                                            <input name='rname[]' id="familyname"
                                                                                class="form-control"
                                                                                value='{{ $value->rname }}'
                                                                                type='text' placeholder="نام"
                                                                                size="14"
                                                                                style="text-align: right;" />
                                                                        </td>

                                                                    <tr>
                                                                        <th style="text-align: right;">عمر</th>
                                                                        <th style="text-align: right;">پیشہ</th>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>
                                                                            <select name="rage[]" id="familyage"
                                                                                class="form-control" placeholder=""
                                                                                style="text-align: right;">
                                                                                <option disabled selected
                                                                                    style="text-align: right;">واحد
                                                                                    آپشن منتخب کریں
                                                                                </option>
                                                                                <option
                                                                                    {{ $value->rage == '5-10' ? 'selected' : '' }}>
                                                                                    5-10</option>
                                                                                <option
                                                                                    {{ $value->rage == '11-15' ? 'selected' : '' }}>
                                                                                    11-15</option>
                                                                                <option
                                                                                    {{ $value->rage == '16-20' ? 'selected' : '' }}>
                                                                                    16-20</option>
                                                                                <option
                                                                                    {{ $value->rage == '21-25' ? 'selected' : '' }}>
                                                                                    21-25</option>
                                                                                <option
                                                                                    {{ $value->rage == '26-30' ? 'selected' : '' }}>
                                                                                    26-30</option>
                                                                                <option
                                                                                    {{ $value->rage == '31-35' ? 'selected' : '' }}>
                                                                                    31-35</option>
                                                                                <option
                                                                                    {{ $value->rage == '36-40' ? 'selected' : '' }}>
                                                                                    36-40</option>
                                                                                <option
                                                                                    {{ $value->rage == '41-45' ? 'selected' : '' }}>
                                                                                    41-45</option>
                                                                                <option
                                                                                    {{ $value->rage == '46-50' ? 'selected' : '' }}>
                                                                                    46-50</option>
                                                                                <option
                                                                                    {{ $value->rage == '51-55' ? 'selected' : '' }}>
                                                                                    51-55</option>
                                                                                <option
                                                                                    {{ $value->rage == '56-60' ? 'selected' : '' }}>
                                                                                    56-60</option>
                                                                                <option
                                                                                    {{ $value->rage == '61-65' ? 'selected' : '' }}>
                                                                                    61-65</option>
                                                                                <option
                                                                                    {{ $value->rage == '66-70' ? 'selected' : '' }}>
                                                                                    66-70</option>
                                                                                <option
                                                                                    {{ $value->rage == '71-75' ? 'selected' : '' }}>
                                                                                    71-75</option>
                                                                                <option
                                                                                    {{ $value->rage == '76-80' ? 'selected' : '' }}>
                                                                                    76-80</option>
                                                                                <option
                                                                                    {{ $value->rage == '81-85' ? 'selected' : '' }}>
                                                                                    81-85</option>
                                                                                <option
                                                                                    {{ $value->rage == '86-90' ? 'selected' : '' }}>
                                                                                    86-90</option>
                                                                                <option
                                                                                    {{ $value->rage == '91-95' ? 'selected' : '' }}>
                                                                                    91-95</option>
                                                                                <option
                                                                                    {{ $value->rage == '96-100' ? 'selected' : '' }}>
                                                                                    96-100</option>
                                                                                <option
                                                                                    {{ $value->rage == '101-105' ? 'selected' : '' }}>
                                                                                    101-105</option>
                                                                                <option
                                                                                    {{ $value->rage == '106-110' ? 'selected' : '' }}>
                                                                                    106-110</option>
                                                                                <option
                                                                                    {{ $value->rage == '111-120' ? 'selected' : '' }}>
                                                                                    111-120</option>
                                                                            </select>
                                                                        </td>
                                                                        <td>
                                                                            <input name='roccupation[]'
                                                                                id="familyoccupation"
                                                                                class="form-control" type='text'
                                                                                value="{{ $value->roccupation }}"
                                                                                placeholder="پیشہ" size="14"
                                                                                style="text-align: right;" />

                                                                        </td>

                                                                    </tr>
                                                                    <tr>
                                                                        <th style="text-align: right;">تعلیم</th>
                                                                        <th style="text-align: right;">ماہانہ آمدنی
                                                                        </th>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>
                                                                            <select name="reducation[]"
                                                                                id="familyeducation"
                                                                                class="form-control" placeholder="">
                                                                                <option disabled selected
                                                                                    style="text-align: right;">واحد
                                                                                    آپشن منتخب کریں
                                                                                </option>
                                                                                <option
                                                                                    {{ $value->reducation == '18' ? 'selected' : '' }}
                                                                                    value="18">18 Years</option>
                                                                                <option
                                                                                    {{ $value->reducation == '16' ? 'selected' : '' }}
                                                                                    value="16">16 Years</option>
                                                                                <option
                                                                                    {{ $value->reducation == '14' ? 'selected' : '' }}
                                                                                    value="14">14 Years</option>
                                                                                <option
                                                                                    {{ $value->reducation == '12' ? 'selected' : '' }}
                                                                                    value="12">12 Years</option>
                                                                                <option
                                                                                    {{ $value->reducation == '10' ? 'selected' : '' }}
                                                                                    value="10">10 Years</option>
                                                                                <option
                                                                                    {{ $value->reducation == '8' ? 'selected' : '' }}
                                                                                    value="8">8 Years</option>
                                                                                <option
                                                                                    {{ $value->reducation == '5' ? 'selected' : '' }}
                                                                                    value="5">5 Years</option>
                                                                                <option
                                                                                    {{ $value->reducation == '4' ? 'selected' : '' }}
                                                                                    value="4">4 Years</option>
                                                                                <option
                                                                                    {{ $value->reducation == '3' ? 'selected' : '' }}
                                                                                    value="3">3 Years</option>
                                                                                <option
                                                                                    {{ $value->reducation == '2' ? 'selected' : '' }}
                                                                                    value="2">2 Years</option>
                                                                                <option
                                                                                    {{ $value->reducation == '1' ? 'selected' : '' }}
                                                                                    value="1">1 Years</option>
                                                                                <option
                                                                                    {{ $value->reducation == 'prep' ? 'selected' : '' }}
                                                                                    value="Prep">Prep</option>
                                                                                <option
                                                                                    {{ $value->reducation == 'nursery' ? 'selected' : '' }}
                                                                                    value="Nursery">Nursery</option>
                                                                                <option
                                                                                    {{ $value->reducation == 'None' ? 'selected' : '' }}
                                                                                    value="None">None</option>
                                                                            </select>
                                                                        </td>

                                                                        <td>

                                                                            <select name="rincome[]"
                                                                                id="familyincome"
                                                                                class="form-control" placeholder="">
                                                                                <option disabled selected
                                                                                    style="text-align: right;">واحد
                                                                                    آپشن منتخب کریں
                                                                                </option>
                                                                                <option
                                                                                    {{ $value->rincome == '0' ? 'selected' : '' }}
                                                                                    value="0">0</option>
                                                                                <option
                                                                                    {{ $value->rincome == '1-20k' ? 'selected' : '' }}
                                                                                    value="1-20k">1-20k</option>
                                                                                <option
                                                                                    {{ $value->rincome == '21k-40k' ? 'selected' : '' }}
                                                                                    value="21k-40k">21k-40k</option>
                                                                                <option
                                                                                    {{ $value->rincome == '41k-60k' ? 'selected' : '' }}
                                                                                    value="41k-60k">41k-60k</option>
                                                                                <option
                                                                                    {{ $value->rincome == '61k and above' ? 'selected' : '' }}
                                                                                    value="61k and above">61k and
                                                                                    above</option>
                                                                            </select>

                                                                        </td>

                                                                    </tr>

                                                                    <tr>
                                                                        <td style="text-align: center;">

                                                                        </td>
                                                                    </tr>
                                                                    </tr>
                                                                @endforeach
                                                            @endif
                                                        </tbody>
                                                    </table>
                                                    <input id='add-row' class='btn' type='button'
                                                        style="font-weight:700;" value='مزید شامل کریں' />
                                                </div>
                                            </div>
                                        </div>
                                    </div><br>

                                </div>

                            </div>

                            <input type="button" id="next" name="next" class="next action-button"
                                value="Next" />
                            <input type="button" name="previous" class="previous action-button-previous"
                                value="Previous" />
                        </fieldset>



                        <fieldset style="display:block;">
                            <div class="container">
                                <div class="form-card">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h2 class="steps" style="text-align:left;color:#1B5400;">Step 1 - 2
                                            </h2>
                                        </div>
                                        <div class="col-md-6">
                                            <h2 class="fs-title" style="font-size:2rem;color:black;">زمرہ منتخب
                                                کریں۔
                                            </h2>
                                        </div>
                                    </div>
                                    <label class="required" style="font-size:1.5rem;"><b>پہلے اپنی کیٹیگری منتخب
                                            کریں۔
                                            :</b></label><br>

                                    <div class="row">
                                        <div class="col-md-6">
                                        </div>
                                        <div class="col-md-6">

                                            <select id="mySelect" class="form-control" name="cat"
                                                style="height:40px;" onchange="myFunction()">
                                                <option value="0" style="text-align: right;">واحد آپشن منتخب
                                                    کریں
                                                </option>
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
                                                    معذور/ضرورت مند افراد</option>
                                                    <option class="multiple" value="8" style="text-align: right;"
                                                    <?php if ($name == '8') {
                                                        echo 'selected="selected"';
                                                    } ?>>
                                                 خواجہ سرا کیلئے مالی امداد
                                                                                                        </option>
                                                <option disabled class="multiple" value="5"
                                                    style="text-align: right;"<?php if ($name == '5') {
                                                        echo 'selected="selected"';
                                                    } ?>>
                                                    این جی او</option>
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
                                <input type="submit" form="form1" name="next" class="next action-button"
                                    value="Next" />
                            @endif
                        </fieldset>



                        <!-- <fieldset>
                                                                                                                                                <div class="form-card">
                                                                                                                                                    <div class="row">
                                                                                                                                                        <div class="col-7">
                                                                                                                                                            <h2 class="fs-title">Marriage Grant Form:</h2>
                                                                                                                                                        </div>
                                                                                                                                                        <div class="col-5">
                                                                                                                                                            <h2 class="steps">Step 3 - 4</h2>
                                                                                                                                                        </div>
                                                                                                                                                    </div>
                                                                                                                                                </div>

                                                                                                                                                <input type="button" name="next" class="next action-button" value="Submit" /> <input type="button"
                                                                                                                                                    name="previous" class="previous action-button-previous" value="Previous" />
                                                                                                                                            </fieldset> -->

                </form>

            </div>
        </div>
        <div class="col-xs-2 col-sm-2 col-md-2 text-center p-0 mt-3 mb-2"></div>
    </div>
</div>
<!-- </div> -->
<script>
    var service = @json($reg->service);
    if (service == 'Yes') {
        document.getElementById("otherservice").style.display = "inline-block";
        document.getElementById("otherser").style.display = "inline-block";

    }
    var checkadmin = @json($reg->dgoffice);
    var dropdown = document.getElementById("under");
    var label = document.getElementById("underLabel");
    if (checkadmin == 'Yes') {
        dropdown.style.display = "block";
        label.style.display = "block";
    }
</script>
@endforeach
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
    $(document).ready(function() {

        var current_fs, next_fs, previous_fs;
        var opacity;
        var current = 1;
        var steps = $("fieldset").length;

        setProgressBar(current);



        $(".next").click(function() {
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
            var age = document.getElementById('agegroup');
            var regn = document.getElementById('regn');
           
            if (current == 2) {
                if (date == null && madd == null && add == null && gen == null && yincome ==
                    null && pincome == null && fname == null && birth == null && age == null && regn ==null) {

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

                if ((yesCheckbox.checked || noCheckbox.checked) && modalcheckbox.checked && age != '' &&
                    birth != '' && fname != '' && pincome != '' && yincome != '' && gen != '' && add !=
                    '' && madd != '' && date != '' && (checkyes.checked ||
                        checkno.checked)) {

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
                        step: function(now) {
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
                        step: function(now) {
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

                } else {
                    alert('Please fill in all required fields before proceeding.');
                }
            } else if (current == 3) {
                //married
                var cat = document.getElementById('cat').value;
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
                var checkshy = document.getElementById('marriedy');
                var checkshn = document.getElementById('marriedn');
                if (cat == 2) {

                    var mdata = document.getElementById('mdata').value;
                    if (mdata == 'exist') {
                        var bridefront = document.getElementById('bridecnicfrontcopy');
                        var brideback = document.getElementById('bridecnicbackcopy');
                        var groomfront = document.getElementById('groomcnicfrontcopy');
                        var groomback = document.getElementById('groomcnicbackcopy');
                    } else {
                        var bridefront = document.getElementById('bridecnicfront');
                        var brideback = document.getElementById('bridecnicback');
                        var groomfront = document.getElementById('groomcnicfront');
                        var groomback = document.getElementById('groomcnicback');
                    }
                } else {

                    var bridefront = document.getElementById('bridecnicfront');
                    var brideback = document.getElementById('bridecnicback');
                    var groomfront = document.getElementById('groomcnicfront');
                    var groomback = document.getElementById('groomcnicback');
                }

                //need
                var nproperty = document.getElementById('property');
                var npurpos = document.getElementById('purpose');
                var nneed = document.getElementById('need');
                var nskill = document.getElementById('skill');
                var yresidence = document.getElementById('residencey');
                var nresidence = document.getElementById('residencen');
                var mexpense = document.getElementById('expensedetailber');
                if (cat == 4) {

                    var ddata = document.getElementById('ddata').value;
                    console.log(ddata)
                    if (ddata == 'exist') {
                        var ncnic = document.getElementById('frontcniccopy');
                        var nbackcnic = document.getElementById('backcniccopy');
                    } else {
                        var ncnic = document.getElementById('cnicfront');
                        var nbackcnic = document.getElementById('backcnic');
                    }
                } else {

                    var ncnic = document.getElementById('cnicfront');
                    var nbackcnic = document.getElementById('backcnic');
                }
                // student
                var stname = document.getElementById('studentname');
                var stroll = document.getElementById('rollnumber');
                var stschool = document.getElementById('schoolname');
                var stcnic = document.getElementById('studentcnic');
                var stgrade = document.getElementById('grade');
                var sttmarks = document.getElementById('tmarks');
                var stobmarks = document.getElementById('obmarks');
                if (cat == 1) {

                    var sdata = document.getElementById('sdata').value;
                    if (sdata == 'exist') {
                        var fathercnic = document.getElementById('fcniccopy');
                        var fatherback = document.getElementById('fcnicbackcopy');
                    } else {
                        var fathercnic = document.getElementById('fcnic');
                        var fatherback = document.getElementById('fcnicback');
                    }
                } else {

                    var fathercnic = document.getElementById('fcnic');
                    var fatherback = document.getElementById('fcnicback');
                }
                console.log(fathercnic, fatherback)

                //medical
                var meresidz = document.getElementById('residencez');
                var meresidk = document.getElementById('residencek');
                var metreat = document.getElementById('treatmentexpense');
                var medexpense = document.getElementById('expensedetail');
                var metreatfrom = document.getElementById('treatmentfrom');
                var medis = document.getElementById('disease');
                if (cat == 3) {
                    var medata = document.getElementById('medata').value;
                    if (medata == 'exist') {
                        var medcnic = document.getElementById('pfcniccopy');
                        var medcnicback = document.getElementById('pfcnicbackcopy');
                    } else {

                        var medcnic = document.getElementById('Pfcnic');
                        var medcnicback = document.getElementById('Pfcnicback');
                    }

                } else {

                    var medcnic = document.getElementById('Pfcnic');
                    var medcnicback = document.getElementById('Pfcnicback');
                }

                console.log(medcnic, medcnicback);

                if (shage == null && shcnic == null && shname == null && grcnic == null && grfname ==
                    null && grname == null && graddress == null && grincome == null && grdate == null &&
                    bridefront == null && brideback == null && groomfront == null && groomback == null
                ) {
                    shage = shcnic = shname = grcnic = grfname = grname = graddress = grincome =
                        bridefront = brideback = groomfront = groomback =
                        grdate = '';
                } else {
                    shage = shage.value;
                    shcnic = shcnic.value;
                    shname = shname.value;
                    grcnic = grcnic.value;
                    grfname = grfname.value;
                    grname = grname.value;
                    graddress = graddress.value;
                    grincome = grincome.value;
                    grdate = grdate.value;
                    bridefront = bridefront.value;
                    brideback = brideback.value;
                    groomfront = groomfront.value;
                    groomback = groomback.value;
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


                }
                if (stname == null && stroll == null && stschool == null && stcnic == null && stgrade ==
                    null && sttmarks == null && stobmarks == null && fathercnic == null && fatherback ==
                    null) {
                    stname = stroll = stschool = stcnic = stgrade = sttmarks = stobmarks = fathercnic =
                        fatherback = '';
                } else {
                    stname = stname.value;
                    stroll = stroll.value;
                    stschool = stschool.value;
                    stcnic = stcnic.value;
                    stgrade = stgrade.value;
                    sttmarks = sttmarks.value;
                    stobmarks = stobmarks.value;
                    fathercnic = fathercnic.value;
                    fatherback = fatherback.value;
                }
                if (metreat == null && medexpense == null && metreatfrom == null && medis == null &&
                    medcnic == null && medcnicback == null) {
                    metreat = medexpense = metreatfrom = medis = medcnic = medcnicback = '';
                } else {
                    metreat = metreat.value;
                    medexpense = medexpense.value;
                    metreatfrom = metreatfrom.value;
                    medis = medis.value;
                    medcnic = medcnic.value;
                    medcnicback = medcnicback.value;

                }


                if (shage != '' && shcnic != '' && shname != '' && grcnic != '' && grfname != '' &&
                    bridefront != '' && brideback != '' && groomfront != '' && groomback != '' &&
                    grname != '' && grincome != '' && graddress != '' && grdate != '') {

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
                        step: function(now) {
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
                    nskill != '' && ncnic != '' && nbackcnic != '' && (yresidence.checked || nresidence
                        .checked)) {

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
                        step: function(now) {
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
                    stroll != '' && stschool != '' && sttmarks != '' && fathercnic != '' &&
                    fatherback != '') {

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
                        step: function(now) {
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
                } else if (metreat != '' && medexpense != '' && medcnic != '' && medcnicback != '' &&
                    metreatfrom != '' && medis != '' && (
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
                        step: function(now) {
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
                    step: function(now) {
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

        $(".previous").click(function() {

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
            console.log("percent" + percent)
            $(".progress-bar")
                .css("width", percent + "%")
        }

        $(".submit").click(function() {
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
                step: function(now) {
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
<script src="./script.js"></script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>



<script>
    $(document).ready(function() {
        var regdt_id;
        var regd_id;
        var regb;
        $('#regdt').on('change', function() {
            regdt_id = this.value;
            $("#regd").html('');
            $.ajax({
                url: "{{ url('Regd-b') }}",
                type: "POST",
                data: {
                    regdt_id: regdt_id,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(result) {
                    $('#regd').html('<option value="">Select District</option>');
                    $.each(result.regds, function(key, value) {
                        $("#regd").append('<option value="' + value.name + '">' +
                            value.name + '</option>');
                    });
                    $('#regb').html('<option value="">Select District First</option>');
                }
            });
        });
        $('#regd').on('change', function() {
            regd_id = this.value;
            $("#regb").html('');
            $.ajax({
                url: "{{ url('Regb') }}",
                type: "POST",
                data: {
                    regd_id: regd_id,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(result) {
                    $('#regb').html('<option value="">Select Medical Board</option>');
                    $.each(result.regbs, function(key, value) {
                        $("#regb").append('<option value="' + value.name + '">' +
                            value.name + '</option>');
                    });

                }
            });
        });
        $('#regb').on('change', function() {
            regb = this.value;
            document.getElementById("regn").style.display = "inline-block";
        });
        $('#regn').on('change', function() {
            regdt_id = regdt_id;
            regd_id = regd_id;
            regb = regb;
            var regn = this.value;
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
                success: function(result) {
                    if (result.pcrdp.length === 0) {
                        resultElement.innerText =
                            'You are not a verified disabled. Please visit https://dpmis.punjab.gov.pk for disability certificate.If you have disability certificate and your record not found in the system visit the above link and register your complaint there.';
                    } else {
                        resultElement.innerText = 'Verified you can proceed further';
                    }


                }
            });
        });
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
            ;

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
<script src="js/jquery-3.3.1.min.js"></script>
<script src="js/jquery.steps.js"></script>
<script src="js/main.js"></script>
<script src="/js/webcam.js"></script>
<script src="/js/webcam.min.js"></script>
<script src="{{ asset('cam/assets/js/jquery-1.12.4.min.js') }}"></script>
<script src="{{ asset('cam/assets/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('cam/assets/js/dropzone.js') }}"></script>
<!-- Script -->
<script src="{{ asset('cam/webcamjs/webcam.min.js') }}"></script>
<script src="{{ asset('cam/cropper/cropper.js') }}"></script>


{{-- <script>
    var e = document.getElementById("ddlViewBy");
    var value = e.value;
    console.log(value)
</script> --}}

<script>
    $(document).ready(function() {
        $('#dob').on('change', function() {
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

        });
    });
</script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    // Add row relatives
    var row = 1;

    $(document).on("click", "#add-row", function() {
        var new_row = '<tr id="row' + row + '"><td><select name="rrelation[]' + row +
            '" class="form-control"  placeholder=""><option disabled selected value>واحد آپشن منتخب کریں</option><option>Father</option><option>Mother</option><option>Son</option><option>Wife</option><option>Husband</option><option>Daughter</option></select></td><td><input name="rname[]' +
            row +
            '" type="text" placeholder="نام" size="14" value=""></td><td style="text-align: center;"></td></tr><tr id="row' +
            row + '"><td><select name="rage[]' + row +
            '" class="form-control"  placeholder=""><option disabled selected value>واحد آپشن منتخب کریں</option> <option>0-5</option><option>6-10</option><option>11-15</option><option>16-20</option><option>21-25</option><option>26-30</option><option>31-35</option><option>36-40</option><option>41-45</option><option>46-50</option><option>51-55</option><option>56-60</option><option>61-65</option><option>66-70</option><option>71-75</option><option>76-100</option><option>101-120</option></select></td><td><input name="roccupation[]' +
            row +
            '" type="text" placeholder="پیشہ" size="14" value=""></td><td style="text-align: center;"></td></tr><tr id="row' +
            row + '"><td><select name="reducation[]' + row +
            '" class="form-control" placeholder=""><option disabled selected value>واحد آپشن منتخب کریں</option><option>18 Years</option><option>16 Years</option><option>14 Years</option><option>12 Years</option><option>10 Years</option> <option>8 Years</option><option>5 Years</option><option>4 Years</option><option>3 Years</option> <option>2 Years</option> <option>1 Years</option><option>Prep</option><option>Nursery</option><option>None</option></select></td><td><select name="rincome[]' +
            row +
            '" class="form-control"  placeholder=""><option disabled selected value>واحد آپشن منتخب کریں</option><option>0</option><option>1-20k</option><option>21k-40k</option><option>41k-60k</option><option>61k and above</option></select></td><td style="text-align: center;"></td><tr id="row' +
            row + '"><td><input class="delete-row btn btn-primary" type="button" value="Delete" /></td></tr>';

        $('#test-body').append(new_row);

        row++;

        return false;
    });


    // Remove criterion

    $(document).on("click", ".delete-row", function() {

        if (row > 1) {
            let val = row - 1
            $('tr#row' + val).remove();
            row--

        }

        return false;

    });
</script>

<script type="text/javascript">
    $(document).ready(function() {
        $('#otherservice').selectpicker();
    });
    $("#otherservice").chosen({
        no_results_text: "Oops, nothing found!"
    });
</script>

<script>
    $(document).ready(function() {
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

            ;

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
        
            document.getElementById("house1").style.display = "inline-block";
            document.getElementById("houserent1").style.display = "inline-block";

            

        } else {

            document.getElementById("house1").style.display = "none";
            document.getElementById("houserent1").style.display = "none";


        }
    }
</script>

{{-- Education Stipend Form --}}
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<link rel="stylesheet" type="text/css" href="/css/nunito-font.css">
<link rel="stylesheet" type="text/css"
    href="/fonts/material-design-iconic-font/css/material-design-iconic-font.min.css">
<!-- Main Style Css -->
<link rel="stylesheet" href="/css/style.css" />

<script src="/js/jquery-3.3.1.min.js"></script>
<script src="/js/jquery.steps.js"></script>
<script src="/js/main.js"></script>

<!-- for next validations -->
<script>
    $(document).ready(function() {
        $('.btn-next').click(function(event) {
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

 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>
