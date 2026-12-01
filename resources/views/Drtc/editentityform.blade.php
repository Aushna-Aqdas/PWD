<!doctype html>
<html lang="en">

<head>

  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">

  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
  <!-- Font-->
  <link rel="stylesheet" type="text/css" href="/css/nunito-font.css">
  <link rel="stylesheet" type="text/css" href="/fonts/material-design-iconic-font/css/material-design-iconic-font.min.css">
  <!-- {{ url('css/app.css') }} -->
  <!-- Main Style Css -->
  <link rel="stylesheet" href="/css/style.css" />
  <!-- webcame link -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.25/webcam.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" />
  <link rel="stylesheet" href="cam/assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="cam/assets/css/layout.css" />
  <link rel="stylesheet" href="cam/assets/css/font-awesome.min.css" />
  <link rel="stylesheet" href="cam/cropper/cropper.css" />
  <meta name="csrf-token" content="content">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">


  {{-- dependent dropdown --}}
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  {{-- Links for pagination --}}
  <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>
  <link rel="stylesheet" href="https://cdn.datatables.net/1.10.2/css/jquery.dataTables.min.css">
  <script type="text/javascript" src="https://cdn.datatables.net/1.10.2/js/jquery.dataTables.min.js"></script>
  <script type="text/javascript" src="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="{{asset('css/Bootstrap1.css')}}">
  {{-- End Links for pagination --}}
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


<body>
  <nav style="background:#0E3E65" class="nav">
    <a style="text-align:center;" class="navbar-brand" href="">
      <i class="fa fa-home" style="color: white;"></i>

    </a>
    <div class="" id="navbarSupportedContent">
      <span class="navcenter mt-4" style="color: white; font-size: 2vw; text-align: center; padding: 30px; border: 1px;">DRTC</span>
      </ul>
    </div>
    </div>
  </nav>



  <form class="edit-form" id="edit-form" action="/updateform/{{$formdata->id}}" enctype="multipart/form-data" method="post">

    @method('patch')
    @csrf



    <div class="container" style="">
      <div class="row justify-content-center">
        <div class="col-md-12" style="margin-top:30px; margin-bottom:50px; padding:5px;">
          <div class="card" style="">
            <div class="card-header" style="background-color:#2d3748; text-align:center;">
              <h2 class="text-success text-light">EDIT FORM</h2>
            </div>


            <div style="padding:10px; font-size:18px;">

              <h3><b>Profile Detail: </b></h3>
              <div class="row">
                <div class="col-md-3">

                  Name of Business Entity:</div>
                <div class="col-md-2">
                  <input type="text" id="name" name="name" style="width:200px;" value="{{$formdata->name}}" />
                </div>

                <div class="col-md-4" style="margin-left:20px;">
                  Location of Business Entity:</div>
                <div class="col-md-2">
                  <input type="text" id="location" name="location" style="width:250px;margin-left:-30px;" value="{{$formdata->location}}" />
                </div>
              </div>
              <div class="row mt-3">
                <div class="col-md-3">

                  Name of Principle Officer:</div>
                <div class="col-md-2">
                  <input type="text" id="poname" name="poname" style="width:200px;" value="{{$formdata->poname}}" />
                </div>

                <div class="col-md-4" style="margin-left:20px;">
                  Address of Principle Officer:</div>
                <div class="col-md-2">
                  <input type="text" id="polocation" name="polocation" style="width:250px;margin-left:-30px;" value="{{$formdata->polocation}}" />
                </div>
              </div>

              <div class="row mt-3">
                <div class="col-md-3">
                  Division:</div>
                <div class="col-md-2">
                  <select type="text" id="city" name="city" class="" style="width:200px;" placeholder="City">
                    <option disabled selected value="">Division</option>
                    @foreach (App\Models\BDivision::all() as $key => $value)
                    <option {{$formdata->city == $value->id ? 'selected' : ''}} value="{{ $value->id }}">{{ $value->name }}</option>

                    @endforeach

                  </select>
                </div>
                <div class="col-md-4" style="margin-left:20px;">
                  District:</div>
                <div class="col-md-2">
                  <select id="dad" name="dad" type="text" class="" style="width:250px;margin-left:-30px;" placeholder="District"></select>
                </div>
              </div>
              <div class="row mt-3">
                <div class="col-md-3">
                  Tehsil:</div>
                <div class="col-md-2">
                  <select id="btehsil" name="btehsil" style="width:200px;"></select>
                </div>


                <div class="col-md-4" style="margin-left:20px;">
                  Phone No/Contact No:</div>
                <div class="col-md-2">
                  <input type="number" id="phone_number" name="phone_number" style="width:200px;" value="{{$formdata->phone}}" />
                </div>
              </div>

              <div class="form-row mt-2">
                <div class="col">
                  Payment for the quarter:</div>
                <div class="col">
                  <select type="text" id="pquarter" name="pquarter" class="form-control" placeholder="">
                    <option disabled selected value="">Select Quarter</option>

                    <option {{$formdata->pquarter == "1st_Quarter(01-Jan->30-March)" ? 'selected' : '' }} value="1st_Quarter(01-Jan->30-March)">1st_Quarter(01-Jan->30-March)</option>
                    <option {{$formdata->pquarter == "2nd_Quarter(01-April->30-June)" ? 'selected' : '' }} value="2nd_Quarter(01-April->30-June)">2nd_Quarter(01-April->30-June)</option>
                    <option {{$formdata->pquarter == "3rd_Quarter(01-july->30-Sep.)" ? 'selected' : '' }} value="3rd_Quarter(01-july->30-Sep.)">3rd_Quarter(01-july->30-Sep.)</option>
                    <option {{$formdata->pquarter == "4th_Quarter(01-Oct->31-Dec.)" ? 'selected' : '' }} value="4th_Quarter(01-Oct->31-Dec.)">4th_Quarter(01-Oct->31-Dec.)</option>
                  </select>
                </div>
                <div class="col">
                  Email Address (If Any):</div>
                <div class="col-md-3">
                  <input type="text" id="email" name="email" placeholder="abc@gmail.com" value="{{$formdata->email}}" style="width:220px;" />
                </div>
              </div>

              <h3 class="mt-3"><b>Bank Detail: </b></h3>

              <div class="row mt-3">
                <div class="col-md-3">
                  Cheque No.: </div>
                <div class="col">
                  <input type="text" id="trans_no" name="trans_no" value="{{$formdata->trans_no}}" style="width:200px;" />
                </div>
                <div class="col-md-3">
                  Transaction Date:</div>
                <div class="col-md-3">
                  <input type="date" id="trans_date" name="trans_date" style="width:200px; height:30px; " value="{{$formdata->trans_date}}" />
                </div>

              </div>

              <div class="row mt-3" style="">
                <div class="col-md-3">
                  Total Amount (In Rs):</div>
                <div class="col-md-3">
                  <input type="number" id="amount" name="amount" style="width:200px; " value="{{$formdata->amount}}" />
                </div>
                <div class="col-md-3">
                  Please Attach File (If Any):</div>
                <div class="col-md-3">
                  <input type="hidden" name="photo" id="photo" value="{{$formdata->photo}}">
                  <input type="file" id="filePhoto" name="photo" accept="image/* , .pdf" onchange="validateFile(event , 'filePhoto')">
                </div>
              </div>
              <div class="row">

                <a href="{{asset('/uploads/photo/'.$formdata->photo)}}" target="blank" alt="{{$formdata->photo}}" style="margin-left:20px;">Click To View Attachement</a>
              </div>

              <div class="row" style="">



                <button type="submit" style="margin-left:30px;margin-right:30px;; margin-bottom:5%; margin-top:20px;">Update</button>
  </form>

  </div>

</body>
<script src="\https://code.jquery.com/jquery-3.5.1.min.js"></script>

<script>
  function validateFile(event, fileId) {
    const Chequefile = document.getElementById(fileId);
    const file = Chequefile.files[0];

    
    if (file) {
      const fileType = file.type;
      const validTypes = ['image/png', 'image/jpeg', 'image/jpg' , 'application/pdf'];
      if (!validTypes.includes(fileType)) {
        alert('Invalid file type. Only PDF , JPEG, JPG, and PNG are allowed.');
        event.preventDefault();
        Chequefile.value = '';
        return false;
      }
    }

    return true;
  }
</script>


<script type="text/javascript">
  $("document").ready(function() {

    let division = @json($formdata -> city);
    let district = @json($formdata -> dad);
    let tehsil = @json($formdata -> btehsil);

    function data() {


      $.ajax({
        url: '/districts/' + division,
        type: 'GET',
        dataType: 'JSON',
        success: function(result) {
          $('select[name="dad"]').empty();
          $('select[name="dad"]').append('<option value="">SELECT District</option>')
          $.each(result.bdistricts, function(key, value) {
            if (value.id == district) {
              $('select[name="dad"]').append(
                '<option selected value=" ' + value.id + '">' + value.name + '</option>');
            } else {

              $('select[name="dad"]').append(
                '<option value=" ' + value.id + '">' + value.name + '</option>');
            }
          })
        }
      })

      $.ajax({
        url: '/tehsils/' + district,
        type: 'GET',
        dataType: 'JSON',
        success: function(result) {
          $('select[name="btehsil"]').empty();
          $('select[name="btehsil"]').append('<option value="">SELECT Tehsil</option>')

          $.each(result.btehsils, function(key, value) {
            if (value.id == tehsil) {
              $('select[name="btehsil"]').append(
                '<option selected value=" ' + value.id + '">' + value.name + '</option>');
            } else {

              $('select[name="btehsil"]').append(
                '<option value=" ' + value.id + '">' + value.name + '</option>');
            }
          })
        }
      })


    }
    data();



    $('select[name="city"]').on('change',
      function() {
        var provinceId = $(this).val();
        if (provinceId) {
          $.ajax({
            url: '/districts/' + provinceId,
            type: 'GET',
            dataType: 'JSON',
            success: function(result) {
              $('select[name="dad"]').empty();
              $('select[name="dad"]').append('<option value="">SELECT District</option>')
              $.each(result.bdistricts, function(key, value) {
                $('select[name="dad"]').append(
                  '<option value=" ' + value.id + '">' + value.name + '</option>');
              })
            }
          })
        } else {
          $('select[name="dad"]').empty();
        }
      });
    $('select[name="dad"]').on('change',
      function() {
        var districtId = $(this).val();
        console.log(districtId)
        if (districtId) {
          $.ajax({
            url: '/tehsils/' + districtId,
            type: 'GET',
            dataType: 'JSON',
            success: function(result) {
              $('select[name="btehsil"]').empty();
              $('select[name="btehsil"]').append('<option value="">SELECT Tehsil</option>')

              $.each(result.btehsils, function(key, value) {
                $('select[name="btehsil"]').append(
                  '<option value=" ' + value.id + '">' + value.name + '</option>');
              })
            }
          })
        } else {
          $('select[name="btehsil"]').empty();
        }
      });
  });
</script>