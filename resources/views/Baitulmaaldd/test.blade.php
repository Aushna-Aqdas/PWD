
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
    <div class="row justify-content-center">
        <div class="col-xs-2 col-sm-2 col-md-2 text-center p-0 mt-3 mb-2"></div>
        <div class="col-xs-8 col-sm-8 col-md-8 text-center p-0 mt-3 mb-2">
            <div class="card px-0 pt-4 pb-0 mt-3 mb-3" style="border-radius:10px; border-style:none;">
                <h2 id="heading" style="color:#000000">رجسٹریشن فارم</h2>
                <p style="color:#000000">تمام فیلڈ کو بھریں اور اگلے مرحلے پر جائیں۔
                </p>
                <form id="msform" action="/regsave" method="POST" enctype="multipart/form-data"
                    style="margin:25px;">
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
                    <script></script>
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
                                <?php if ($name == '2') {
    ?>
                                <div class="col-5">
                                    <h2 class="steps" style="text-align:left;" style="color:#1B5400;">Step 3 - 4</h2>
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
                                                <strong><label class="" for="sourceofincome">درخواست دہندگان کی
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
                                                    <input type="text" class="form-control" id="groomfathername"
                                                        name="groomfathername" placeholder="">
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
                                                        <option disabled selected value style="text-align: right;">واحد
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
                                                    <label for="married"><b>اگر پہلے سے شادی شدہ ہے</b></label><br>
                                                    <div class="form-check form-check-inline"
                                                        style="margin-left:30px; line-height: 0.5;">
                                                        <input onchange="yesnoCheck2(this);" class="form-check-input"
                                                            name="married" type="radio" id="marriedy"
                                                            value="Yes">
                                                        <label class="form-check-label" for="marriedy"
                                                            style="margin-bottom: 25px;">{{ __('جی') }}</label><br>
                                                    </div>
                                                    <div class="form-check form-check-inline"
                                                        style="margin-left:30px; line-height: 0.5;">
                                                        <input onchange="yesnoCheck2(this);" class="form-check-input"
                                                            name="married" type="radio" id="marriedn"
                                                            value="No">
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
                                                <input type="date" class="form-control" id="adate" onchange="checkdat()"
                                                    name="adate" placeholder="" style="display:none">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="file" id="nikahnama" name="nikahnama"
                                                style="display:none">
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
                                        </div>
                                        <div class="col-md-6">
                                            <strong><label for="bridecnicback" class="required" style="text-align: right;">دلہن کے
                                                    شناختی کارڈ کی پچھلی جانب سے
                                                    تصویر </label></strong>
                                        </div>
                                    </div>
                                    <!---------------------------------->
                                    <div class="row" style="line-height:2em;">
                                        <div class="col-md-6">
                                            <input type="file" id="groomcnicfront" name="groomcnicfront">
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
                                        </div>
                                        <div class="col-md-6">
                                            <strong><label for="groomcnicback" class="required" style="text-align: right;">دولہے کے
                                                    شناختی کارڈ
                                                    کی پچھلی جانب سے تصویر </label></strong>
                                        </div>
                                    </div>
                                    <!---------------------------------->

                                    <!-- <button type="submit" class="btn btn-primary" style="margin-top:20px; margin-bottom:20px;">Submit</button> -->

                                    {{-- </form>  --}}
                                </div>
                                <?php } elseif ($name == '3') {
    ?>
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


                                    <strong> <label class="required my-3" style="color:black;"><u>مریض کی معلومات</u>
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
                                                            style="display:none;">اگر کرایہ دار ہیں تو کتنا کرایہ ادا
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
                                                    <input type="number" class="form-control" id="treatmentexpense"
                                                        name="treatmentexpense" placeholder="">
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
                                                    <strong><label for="name" style="">نام</label></strong>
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
                                                        <option disabled selected value style="text-align: right;">واحد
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
                                        </div>
                                        <div class="col-md-6">
                                            <strong><label style="" for="fcnic" class="required">اپنا /والد/سرپرست کے شناختی
                                                    کارڈ کی سامنے سے
                                                    تصویر</label></strong>
                                        </div>
                                    </div>
                                    <!--------------------------->
                                    <div class="row" style="line-height:2em;">

                                        <div class="col-md-6">
                                            <input type="file" id="Pfcnicback" name="fcnicback">
                                        </div>
                                        <div class="col-md-6">
                                            <strong><label for="fcnicback" class="required">اپنا /والد/سرپرست کے شناختی کارڈ کی پچھلی
                                                    جانب سے تصویر</label></strong>
                                        </div>
                                    </div>

                                    <!-- <button type="submit" class="btn btn-primary" style="margin-bottom:20px;">Submit</button> -->

                                    <!-- </form> -->
                                </div>
                                <?php } elseif ($name == '4') {
    ?>
                                <div class="col-5">
                                    <h2 class="steps" style="text-align:left;color:#1B5400;">Step 3 - 4</h2>
                                </div>
                                <div class="col-7">
                                    <h2 class="fs-title" style="color:black;">ضرورت مند/معذور افراد کے لیے مالی امداد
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
                                                    <strong><label for="houserent" id="house" name="house"
                                                            style="display:none;">اگر کرایہ دار ہیں تو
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
                                                    <input type="text" class="form-control" id="expensedetailber"
                                                        name="expensedetail" placeholder="">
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
                                                        <option>Yes</option>
                                                        <option>No</option>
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
                                                    <strong><label class="required" for="purpose">آپ کو مالی امداد کی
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
                                                    <select name="property" class="form-control" id="property"
                                                        placeholder="">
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

                                        </div>
                                        <div class="col-md-6">
                                            <strong><label style="" for="deathcerti">بیوہ ہونے کی صورت میں خاوند
                                                    کی وفات کا سرٹیفیکیٹ</label></strong>
                                        </div>
                                    </div>
                                    <!--------->
                                    <div class="row" style="line-height:2em;">

                                        <div class="col-md-6">
                                            <input type="file" id="disablecerti" name="disablecerti">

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
                                        </div>
                                        <div class="col-md-6">
                                            <strong><label for="cnicfront" class="required">درخواست گزار کے شناختی کارڈ
                                                    کی سامنے سے تصویر</label></strong>
                                        </div>
                                    </div>
                                    <!--------->
                                    <div class="row" style="line-height:2em;">

                                        <div class="col-md-6">
                                            <input type="file" id="backcnic" name="backcnic">
                                        </div>
                                        <div class="col-md-6">
                                            <strong><label for="cnic" class="required">درخواست گزار کے شناختی کارڈ
                                                    کی پیچھلی طرف سے تصویر</label></strong>
                                        </div>
                                    </div>
                                    <!-- <button type="submit" class="btn btn-primary" style="margin-bottom:20px; margin-top:20px;">Submit</button> -->
                                    {{-- </form> --}}
                                </div>
                                <?php } elseif ($name == '1') {
    ?>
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

                                                        <select name="relation" class="form-control" id="relation"
                                                        placeholder="">
                                                        <option disabled selected value style="text-align: right;">واحد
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
                                                    <input type="number" class="form-control" id="studentcnic"
                                                        name="studentcnic" placeholder="">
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
                                        </div>
                                        <div class="col-md-8">
                                            <strong><label class="" for="scnic">(اگر بنا ہوا ہے)طالبعلم کے شناختی کارڈ کی۔
                                                   سامنے سے تصویر</label></strong>
                                        </div>
                                    </div>
                                    <!------------>
                                    <div class="row" style="line-height:2em;">

                                        <div class="col-md-4">
                                            <input type="file" id="scnicback" name="scnicback">
                                        </div>
                                        <div class="col-md-8">
                                            <strong><label for="scnic">(اگر بنا ہوا ہے)طالبعلم کے شناختی کارڈ کی۔
                                                    پچھلی جانب سے تصویر</label></strong>
                                        </div>
                                    </div>
                                    <!------------>
                                    <div class="row" style="line-height:2em;">

                                        <div class="col-md-4">
                                            <input type="file" id="slip" name="slip">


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

                                        </div>
                                        <div class="col-md-8">

                                            <strong><label class="" for="disablecerti">معذوری سرٹیفیکیٹ(اگر
                                                    معذور ہیں)</label></strong>
                                        </div>
                                    </div>
                                    <!------------>

                                    <div class="row" style="line-height:2em;">

                                        <div class="col-md-4">
                                            <input type="file" id="admcerti" name="admcerti">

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
                                        </div>
                                        <div class="col-md-8">

                                            <strong><label class="" for="nohostelcerti">اگر تعلیمی ادارہ ہاسٹل
                                                    میں رہائش کی پیشکش نہیں کرتا تو سرٹیفکیٹ منسلک کریں</label></strong>
                                        </div>
                                    </div>
                                    <!------------>

                                    <!-- <button type="submit" class="btn btn-primary" style="float:right; margin-bottom:20px; margin-top:20px;">Submit</button> -->
                                    {{-- </form> --}}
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
                        <input type="button" name="next" class="next action-button" value="Next" /> <input
                            type="button" name="previous" class="previous action-button-previous"
                            value="Previous" />
                        <!-- <input type="button" name="next" class="next action-button" value="Next" /> <input type="button" name="previous" class="previous action-button-previous" value="Previous" /> -->
                    </fieldset>
                    <fieldset style="display: none;">
                        <div class="container">
                            <div class="form-card">
                                <div class="row">
                                    <div class="col-5 mt-3">
                                        <h2 class="steps" style="text-align:left;color:#1B5400;">Step 2 - 3</h2>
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

                                   @foreach($regform as $reg)
                                   
                                   <div class="col-md-6">
                                                                               <label><b>اپنی تصویر اپ لوڈ کریں۔</b></label><br>
                                                                               <!-- partial:index.partial.html -->
                                                                               <img id="blah" src="http://placehold.it/180" width="127px"
                                                                                   alt="" />
                                                                               <input type="file" id="image" name="image" style="width: 70%;"
                                                                                   onchange="readURL(this);" />
                                                                           </div>
                                    
                                </div>
                                <!-----select category in dropdown--------->
                                <div class="row">
                                    <div class="col-md-12">
                                        <div id="radioButtons">
                                            <label class="required"><b>کوئی معذوری</b></label><br>
                                            <div class="form-check form-check-inline" style="margin-left:30px; line-height: 1.5;">
                                                <input onchange="yesnoCheck3(this);" class="form-check-input" name="disable" type="radio" id="disable" value="Yes" {{ $reg->disable == 'Yes' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="Yes" style="margin-bottom: 25px;">جی ہاں</label><br>
                                            </div><br>
                                            <div class="form-check form-check-inline" style="margin-left:30px;line-height: 1.5;">
                                                <input onchange="yesnoCheck3(this);" class="form-check-input" name="disable" type="radio" id="disable2" value="No" {{ $reg->disable == 'No' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="No" style="margin-bottom: 25px;">نہیں</label><br>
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
                                <div  style="color:red" id="result"></div>

                                <div class="row" style="margin-top:10px;">
                                    <div class="col-2" style="display:none" id="regnum" name="regnum">
                                        <p>PCRDP</p>

                                    </div>
                                    <div class="col-2">
                                        <select class="form-control" id="regdt" name="regdt"
                                            style="display:none">
                                            <option value="">Select</option>
                                            @foreach (App\Models\Regdt::all() as $key => $value)
                                                <option value="{{ $value->name }}">{{ $value->name }}</option>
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
                                            class="form-control" id="regn" name="regn" style="display:none">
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
                                                    value="{{ auth()->user()->name }}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <div class="form-group">
                                                <strong><label class="required" for="contact"
                                                        style="text-align: right;">رابطہ نمبر</label></strong>
                                                <input readonly type="text" class="form-control" id="contact"
                                                    name="contact" value="{{ $reg->contact }}">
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
                                                    name="cnic" value="{{ auth()->user()->cnic }}">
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
                                                    name="fathername" placeholder="" value="{{$reg->fathername}}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <strong><label class="required" for="dob" style="text-align: right;">تاریخ پیدائش</label></strong>
                                            <input type="date" class="form-control" id="dob" name="dob" value="{{ $reg->dob }}">
                                        </div>
                                    </div>
                                    

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <strong><label class="required" for="age"
                                                    style="text-align: right;">عمر</label></strong>
                                            <select type="text" name="agegroup" class="form-control"
                                                id="agegroup" placeholder="">
                                                <option disabled selected value>واحد آپشن منتخب کریں</option>
                                                <option {{ $reg->agegroup == '5-10' ? 'selected' : '' }}>5-10</option>
                                                <option {{ $reg->agegroup == '11-15' ? 'selected' : '' }}>11-15</option>
                                                <option {{ $reg->agegroup == '16-20' ? 'selected' : '' }}>16-20</option>
                                                <option {{ $reg->agegroup == '21-25' ? 'selected' : '' }}>21-25</option>
                                                <option {{ $reg->agegroup == '26-30' ? 'selected' : '' }}>26-30</option>
                                                <option {{ $reg->agegroup == '31-35' ? 'selected' : '' }}>31-35</option>
                                                <option {{ $reg->agegroup == '36-40' ? 'selected' : '' }}>36-40</option>
                                                <option {{ $reg->agegroup == '41-45' ? 'selected' : '' }}>41-45</option>
                                                <option {{ $reg->agegroup == '46-50' ? 'selected' : '' }}>46-50</option>
                                                <option {{ $reg->agegroup == '51-55' ? 'selected' : '' }}>51-55</option>
                                                <option {{ $reg->agegroup == '56-60' ? 'selected' : '' }}>56-60</option>
                                                <option {{ $reg->agegroup == '61-65' ? 'selected' : '' }}>61-65</option>
                                                <option {{ $reg->agegroup == '66-70' ? 'selected' : '' }}>66-70</option>
                                                <option {{ $reg->agegroup == '71-75' ? 'selected' : '' }}>71-75</option>
                                                <option {{ $reg->agegroup == '76-80' ? 'selected' : '' }}>76-80</option>
                                                <option {{ $reg->agegroup == '81-85' ? 'selected' : '' }}>81-85</option>
                                                <option {{ $reg->agegroup == '86-90' ? 'selected' : '' }}>86-90</option>
                                                <option {{ $reg->agegroup == '91-95' ? 'selected' : '' }}>91-95</option>
                                                <option {{ $reg->agegroup == '96-100' ? 'selected' : '' }}>96-100</option>
                                                <option {{ $reg->agegroup == '101-105' ? 'selected' : '' }}>101-105</option>
                                                <option {{ $reg->agegroup == '106-110' ? 'selected' : '' }}>106-110</option>
                                                <option {{ $reg->agegroup == '111-120' ? 'selected' : '' }}>111-120</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <strong><label class="required" for="gender" style="text-align: right;">جنس</label></strong>
                                            <select type="text" name="gender" class="form-control" id="gender" placeholder="">
                                                <option disabled value>واحد آپشن منتخب کریں</option>
                                                <option {{ $reg->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                                <option {{ $reg->gender == 'Female' ? 'selected' : '' }}>Female</option>
                                                <option {{ $reg->gender == 'Transgender' ? 'selected' : '' }}>Transgender</option>
                                            </select>
                                        </div>
                                    </div>
                                    

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <strong><label class="required" for="parentincome" style="text-align: right;">آپ کی ماہانہ آمدنی</label></strong>
                                            <select name="yourincome" class="form-control" id="yourincome" placeholder="">
                                                <option disabled value>واحد آپشن منتخب کریں</option>
                                                <option {{ $reg->yourincome == '0' ? 'selected' : '' }}>0</option>
                                                <option {{ $reg->yourincome == '1-20k' ? 'selected' : '' }}>1-20k</option>
                                                <option {{ $reg->yourincome == '21k-40k' ? 'selected' : '' }}>21k-40k</option>
                                                <option {{ $reg->yourincome == '41k-60k' ? 'selected' : '' }}>41k-60k</option>
                                                <option {{ $reg->yourincome == '60k and above' ? 'selected' : '' }}>60k and above</option>
                                            </select>
                                            @error('yourincome')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <strong><label class="required" for="parentincome" style="text-align: right;">والدین کی آمدنی</label></strong>
                                            <select name="parentincome" class="form-control" id="parentincome" placeholder="">
                                                <option disabled value>واحد آپشن منتخب کریں</option>
                                                <option {{ $reg->parentincome == '0' ? 'selected' : '' }}>0</option>
                                                <option {{ $reg->parentincome == '1-20k' ? 'selected' : '' }}>1-20k</option>
                                                <option {{ $reg->parentincome == '21k-40k' ? 'selected' : '' }}>21k-40k</option>
                                                <option {{ $reg->parentincome == '41k-60k' ? 'selected' : '' }}>41k-60k</option>
                                                <option {{ $reg->parentincome == '61k and above' ? 'selected' : '' }}>61k and above</option>
                                            </select>
                                            @error('parentincome')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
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
                                                    name="address" placeholder="" value="{{$reg->address}}">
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
                                                    name="paddress" placeholder="" value="{{$reg->paddress}}" required>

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

                                <label style="text-align:right;"><b> نوٹ: ان درخواست گزار کو ترجیح دی جائے گی جنہیں
                                        حکومت کی طرف سے کوئی اور سہولت میسر نہیں *</b></label>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <div id="radioButtons">
                                                            <label class="" for="service" style=""><b class="required">کوئی سرکاری خدمات حاصل ہیں</b></label><br>
                                                            <div class="form-check form-check-inline" style="margin-left:30px; line-height: 0.5;">
                                                                <input onchange="yesnoCheck22(this);" class="form-check-input" name="service" type="radio" id="serviceyes" value="Yes" {{ $reg->service == 'Yes' ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="service" style="margin-bottom: 25px;">جی ہاں</label><br>
                                                            </div><br>
                                                            <div class="form-check form-check-inline" style="margin-left:30px; line-height: 0.5;">
                                                                <input onchange="yesnoCheck22(this);" class="form-check-input" name="service" type="radio" id="serviceno" value="No" {{ $reg->service == 'No' ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="service" style="margin-bottom: 25px;">نہیں</label><br>
                                                            </div><br>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                @endforeach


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
                                                منتخب کر سکتے ہیں</option>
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
                                                بیان حلفی ھے کہ درج بالا کوائف میرے علم کے مطابق بلکل صحیی ھیں اور کوئی
                                                بات پوشیدھ نھیں رکھی گئی۔اگر یہ کوائف غلط پائے جائیں تو میں وصول شدھ رقم
                                                واپس کرنے کا پابند ھوں گا/گی۔میں اقرار کرتا کرتی ھوں کاغزات کی مصدقہ نقل
                                                ایک ماہ کے اندر سیکٹری ضلعی بیت المال کمیٹی کو فراہم کردوں گا/گی
                                            </div>
                                           
                                           <div class="modal-footer">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <input class="form-check-input " type="checkbox"
                                                            id="inlineCheckbox1" value="Yes" name="affidavite">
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
                               
                                <div class="form-row">
                                    <div class="form-holder col-lg-12" id="childdetail" style=" width:100%;">
                                        <label for="children" class="required" style=""><u>آپ کے خاندان کی تفصیل</u></label>
                                        <div class="" style="align-content:center;">
                                            @foreach($relative as $rev)
                                            <div class="table-responsive" style="overflow:auto">
                                                <table id="test-table" class="table table-condensed">
                                                    <thead>
                                                        <tr>
                                                            <th style="text-align: right;" class="required">رشتہ</th>
                                                            <th style="text-align: right;" class="required">نام</th>
                                                           
                                                        </tr>

                                                    </thead>
                                                    <tbody id="test-body">
                                                        <tr id="row">
                                                            <td>
                                                                <select name="rrelation[]" id="familyrelation" class="form-control" placeholder="">
                                                                    <option disabled value style="text-align: right;">واحد آپشن منتخب کریں</option>
                                                                    <option value="Father" {{ $rev->rrelation == 'Father' ? 'selected' : '' }}>Father</option>
                                                                    <option value="Mother" {{ $rev->rrelation == 'Mother' ? 'selected' : '' }}>Mother</option>
                                                                    <option value="Son" {{ $rev->rrelation == 'Son' ? 'selected' : '' }}>Son</option>
                                                                    <option value="Wife" {{ $rev->rrelation == 'Wife' ? 'selected' : '' }}>Wife</option>
                                                                    <option value="Husband" {{ $rev->rrelation == 'Husband' ? 'selected' : '' }}>Husband</option>
                                                                    <option value="Daughter" {{ $rev->rrelation == 'Daughter' ? 'selected' : '' }}>Daughter</option>
                                                                    <option value="Brother" {{ $rev->rrelation == 'Brother' ? 'selected' : '' }}>Brother</option>
                                                                    <option value="Sister" {{ $rev->rrelation == 'Sister' ? 'selected' : '' }}>Sister</option>
                                                                </select>
                                                            </td>
                                                            
                                                            <td>
                                                                <input name='rname[]' id="familyname" class="form-control"
                                                                value="{{$rev->rname}}" type='text'
                                                                    placeholder="نام" size="14" style="text-align: right;"/>
                                                            </td>

                                                       <tr>
                                                            <th style="text-align: right;" class="required">عمر</th>
                                                            <th style="text-align: right;" class="required">پیشہ</th>
                                                        </tr>
                                                        <tr>
                                                        <td>
                                                            <select name="rage[]" id="familyage" class="form-control"
                                                                 placeholder="" style="text-align: right;">
                                                                <option disabled selected style="text-align: right;">واحد آپشن منتخب کریں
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
                                                            <input name='roccupation[]' id="familyoccupation" class="form-control"
                                                            value='' type='text' placeholder="پیشہ"
                                                            size="14"  style="text-align: right;"/>

                                                        </td>

                                                        </tr>
                                                        <tr>
                                                            <th style="text-align: right;" class="required">تعلیم</th>
                                                            <th style="text-align: right;" class="required">ماہانہ آمدنی</th> 
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <select name="reducation[]" id="familyeducation" class="form-control"
                                                                     placeholder="">
                                                                    <option disabled selected style="text-align: right;" >واحد آپشن منتخب کریں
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

                                                                <select name="rincome[]" id="familyincome" class="form-control"
                                                                     placeholder="">
                                                                    <option disabled selected  style="text-align: right;">واحد آپشن منتخب کریں
                                                                    </option>
                                                                    <option value="0">0</option>
                                                                    <option value="1-20k">1-20k</option>
                                                                    <option value="21k-40k">21k-40k</option>
                                                                    <option value="41k-60k">41k-60k</option>
                                                                    <option value="61k and above">61k and above</option>
                                                                </select>

                                                            </td>

                                                        </tr>
                                                        
                                                        <tr>
                                                            <td style="text-align: center;">
                                                            
                                                        </td> 
                                                        </tr> 
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                @endforeach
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
                                        <h2 class="steps" style="text-align:left;color:#1B5400;">Step 1 - 2</h2>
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
                                    @foreach ($regform as $reg)
                                    <select id="mySelect" class="form-control" name="cat" style="height:40px;" onchange="myFunction()">
                                        <option value="0" style="text-align: right;">واحد آپشن منتخب کریں</option>
                                        <option class="multiple" value="1" style="text-align: right;" {{ $reg->category == 1 ? 'selected' : '' }}>تعلیمی وظائف</option>
                                        <option class="multiple" value="2" style="text-align: right;" {{ $reg->category == 2 ? 'selected' : '' }}>شادی کے لیے عطیہ</option>
                                        <option class="multiple" value="3" style="text-align: right;" {{ $reg->category == 3 ? 'selected' : '' }}>طبی علاج معالجہ</option>
                                        <option class="multiple" value="4" style="text-align: right;" {{ $reg->category == 4 ? 'selected' : '' }}>معذور/ضرورت مند افراد</option>
                                        <option disabled class="multiple" value="5" style="text-align: right;" {{ $reg->category == 5 ? 'selected' : '' }}>این جی او</option>
                                    </select>
                                        @endforeach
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
            datevar  = 'No'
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
            var famname=document.getElementById('familyname');
            var famrelation=document.getElementById('familyrelation');
            var famoccupation=document.getElementById('familyoccupation');
            var famage=document.getElementById('familyage');
            console.log(famage);
            var famincome=document.getElementById('familyincome');
            var fameducation=document.getElementById('familyeducation');
            if (current == 2) {
                if (date == null && madd == null && add == null && gen == null && yincome ==
                    null && pincome == null && fname == null && birth == null && age == null && regn == null & famname == null & famage == null & fameducation ==null & famincome ==null & famoccupation == null & famrelation == null) {

                    date = madd = add = gen = yincome = pincome = fname = birth = age = regn = famname = famrelation = famoccupation = famage = famincome = fameducation='';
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
                    famname=famname.value;
                    famrelation =famrelation.value;
                    famoccupation=famoccupation.value;
                    famage=famage.value;
                    famincome=famincome.value;
                    fameducation=fameducation.value;
                }

                if ((yesCheckbox.checked || noCheckbox.checked) && modalcheckbox.checked && age != '' &&
                    birth != '' && fname != '' && pincome != '' && yincome != '' && gen != '' && add !=
                    '' && madd != '' && famname!= '' && famrelation!= '' && famoccupation!= '' && famage!== 'واحد آپشن منتخب کریں' && famincome!== 'واحد آپشن منتخب کریں' && fameducation!== 'واحد آپشن منتخب کریں' && date != '' && (checkyes.checked || checkno.checked)) {
                   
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
                    '' && famname!= '' && famrelation!= '' && famoccupation!= '' && famage!== 'واحد آپشن منتخب کریں' && famincome!== 'واحد آپشن منتخب کریں' && fameducation!== 'واحد آپشن منتخب کریں' && date != '' && (checkyes.checked || checkno.checked)) {
                    $('#exampleModal').modal('show');
                } else {
                    alert('Please fill in all required fields before proceeding.');
                }
            }
            
          else if (current == 3) {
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
                var checkshy = document.getElementById('marriedy');
                var checkshn = document.getElementById('marriedn');
                var bridefront = document.getElementById('bridecnicfront');
                var brideback = document.getElementById('bridecnicback');
                var groomfront = document.getElementById('groomcnicfront');
                var groomback = document.getElementById('groomcnicback');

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
                    null && grname == null && graddress == null && grincome == null && grdate == null && bridefront == null && brideback == null && groomfront == null && groomback == null) {
                    shage = shcnic = shname = grcnic = grfname = grname = graddress = grincome = bridefront = brideback = groomfront = groomback =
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
                    null && sttmarks == null && stobmarks == null && fathercnic == null && fatherback == null) {
                    stname = stroll = stschool = stcnic = stgrade = sttmarks = stobmarks = fathercnic = fatherback = '';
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
                if (metreat == null && medexpense == null && metreatfrom == null && medis == null && medcnic == null && medcnicback == null) {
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
                   bridefront != '' && brideback != '' && groomfront != '' && groomback !='' && grname != '' && grincome != '' && graddress != '' && grdate != '' && (checkshy
                        .checked || checkshn.checked) && (datevar == 'Yes' || nikdate.value == '')) {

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
                    nskill != '' && ncnic != '' && nbackcnic !='' && (yresidence.checked || nresidence.checked)) {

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
                    stroll != '' && stschool != '' && sttmarks != '' && fathercnic != '' && fatherback !='') {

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
                } else if (metreat != '' && medexpense != '' && medcnic !='' && medcnicback != '' && metreatfrom != '' && medis != '' && (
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
                  } else if(datevar == 'No') {

alert('Only 90 days get grant');


} 
                else {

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
        var regdt_id ;
            var regd_id ;
            var regb ;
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
                    regdt_id : regdt_id,
            regd_id : regd_id,
             regb : regb,
             regn : regn,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(result) {
                    if (result.pcrdp.length === 0) {
                        resultElement.innerText = 'You are not a verified disabled. Please visit https://dpmis.punjab.gov.pk for disability certificate.If you have disability certificate and your record not found in the system visit the above link and register your complaint there.';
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


<script>
    var e = document.getElementById("ddlViewBy");
    var value = e.value;
    console.log(value)
</script>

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
var new_row = '<tr id="row'+ row + '"><td><select name="rrelation[]' + row +'" class="form-control"  placeholder=""><option disabled selected value>واحد آپشن منتخب کریں</option><option>Father</option><option>Mother</option><option>Son</option><option>Wife</option><option>Husband</option><option>Daughter</option></select></td><td><input name="rname[]'+ row +'" type="text" placeholder="نام" size="14" value=""></td><td style="text-align: center;"></td></tr><tr id="row'+ row + '"><td><select name="rage[]' + row +'" class="form-control"  placeholder=""><option disabled selected value>واحد آپشن منتخب کریں</option> <option>0-5</option><option>6-10</option><option>11-15</option><option>16-20</option><option>21-25</option><option>26-30</option><option>31-35</option><option>36-40</option><option>41-45</option><option>46-50</option><option>51-55</option><option>56-60</option><option>61-65</option><option>66-70</option><option>71-75</option><option>76-100</option><option>101-120</option></select></td><td><input name="roccupation[]'+ row +'" type="text" placeholder="پیشہ" size="14" value=""></td><td style="text-align: center;"></td></tr><tr id="row'+ row + '"><td><select name="reducation[]' + row +'" class="form-control" placeholder=""><option disabled selected value>واحد آپشن منتخب کریں</option><option>18 Years</option><option>16 Years</option><option>14 Years</option><option>12 Years</option><option>10 Years</option> <option>8 Years</option><option>5 Years</option><option>4 Years</option><option>3 Years</option> <option>2 Years</option> <option>1 Years</option><option>Prep</option><option>Nursery</option><option>None</option></select></td><td><select name="rincome[]' + row +'" class="form-control"  placeholder=""><option disabled selected value>واحد آپشن منتخب کریں</option><option>0</option><option>1-20k</option><option>21k-40k</option><option>41k-60k</option><option>61k and above</option></select></td><td style="text-align: center;"></td><tr id="row'+ row + '"><td><input class="delete-row btn btn-primary" type="button" value="Delete" /></td></tr>';

$('#test-body').append(new_row);

row++;

return false;
});

  
    // Remove criterion

    $(document).on("click", ".delete-row", function() {
        
        if (row > 1) {
            let val = row-1
        $('tr#row'+val).remove();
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

            document.getElementById("house").style.display = "inline-block";
            document.getElementById("houserent").style.display = "inline-block";

            ;

        } else {

            document.getElementById("house").style.display = "none";
            document.getElementById("houserent").style.display = "none";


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
<!-- dgoffice location -->
<script>
function getUserLocation() {
if (navigator.geolocation) {
navigator.geolocation.getCurrentPosition(
function(position) {
const userLatitude = position.coords.latitude;
const userLongitude = position.coords.longitude;
// const userLatitude = 31.56087022526121;
// const userLongitude =74.33579076780705;
// 31.56087022526121, 74.33579076780705
// Coordinates of the location you want to compare against
const targetLatitude = 31.56092307671501; // Replace with your target latitude
const targetLongitude = 74.33579277946374; // Replace with your target longitude
// 31.56092307671501, 74.33579277946374
// arfa 31.4757° N, 74.3428° E
// Radius in meters
const radius = 100;

// Check if the user is within the specified radius
const isWithinRadius = calculateDistance(userLatitude, userLongitude, targetLatitude, targetLongitude) <= radius;

// Show or hide content based on the result
if (isWithinRadius) {
document.getElementById('locationContent').style.display = 'block';
} else {
document.getElementById('locationContent').style.display = 'none';
}
},
function(error) {
console.error('Error getting location:', error.message);
}
);
} else {
console.error('Geolocation is not supported by this browser.');
}
}

function calculateDistance(lat1, lon1, lat2, lon2) {
const R = 6371e3; // Earth radius in meters
const φ1 = lat1 * (Math.PI / 180);
const φ2 = lat2 * (Math.PI / 180);
const Δφ = (lat2 - lat1) * (Math.PI / 180);
const Δλ = (lon2 - lon1) * (Math.PI / 180);

const a = Math.sin(Δφ / 2) * Math.sin(Δφ / 2) +
Math.cos(φ1) * Math.cos(φ2) *
Math.sin(Δλ / 2) * Math.sin(Δλ / 2);

const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));

return R * c;
}

// Call the function on page load
getUserLocation();
</script>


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

 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>
