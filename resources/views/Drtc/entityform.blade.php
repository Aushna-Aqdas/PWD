<!DOCTYPE html>
<html lang="en">

<head>


  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://use.fontawesome.com/releases/v5.15.1/js/all.js" crossorigin="anonymous"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="\https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>
  <!-- webcame link -->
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
  <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script> -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" />


  <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script> -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" />
  <link rel="stylesheet" href="{{asset('css/Bootstrap1.css')}}">
  <style>
    .form-check-inline .form-check-input {
      position: absolute;
      margin-top: .5rem;
      margin-right: 2.0rem;
      margin-left: -2rem;
    }

    #regForm {
      background-color: #5b3388;
      color: #fff;
      margin: 10px auto;
      font-size: 15px;
      font-family: Raleway;
      padding: 15px;
      width: 95%;
      height: 10%;
      min-width: 300px;
      border: 3px solid #5ca58f !important;
    }
  </style>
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


  <form id="regForm" action="/outputentity" method="post" enctype="multipart/form-data">
    @csrf

    <div class="card-header" style="background-color:; text-align:center;">
      <h2 class="text-success text-light"><U>Form IV (Rule Collections Of Funds Against 3% Quota)</U></h2>
      <h3 class="text-success text-light">PRIVATE ESTABLISHMENTS</h3>

    </div>



    <div style="padding:10px; font-size:18px;">
      <h3 style="color:#fff;"><b><U>Profile Detail: </U></b></h3>
      <div class="form-row">
        <div class="col">
          Name of Private Establishment:</div>
        <div class="col">
          <input type="text" id="name" name="name" style="width:150px;" />
        </div>

        <div class="col">
          Address of Private Establishment:</div>
        <div class="col">
          <input type="text" id="location" name="location" style="width:180px;" />
        </div>
      </div>
      <div class="form-row">
        <div class="col">
          Name of Principal Officer:</div>
        <div class="col ">
          <input type="text" id="poname" name="poname" style="width:150px;" />
        </div>

        <div class="col">
          Address of Principal Officer:</div>
        <div class="col">
          <input type="text" id="polocation" name="polocation" style="width:180px;" />
        </div>
      </div>
      <div class="form-row">
        <div class="col">
          Division:</div>
        <div class="col">

          <select type="text" id="city" name="city" class="form-control" placeholder="City">
            <option disabled selected value="">Division</option>
            @foreach (App\Models\BDivision::all() as $key => $value)
            <option value="{{ $value->id }}">{{ $value->name }}</option>

            @endforeach

          </select>
        </div>

        <div class="col">
          District:</div>
        <div class="col">
          <select id="dad" name="dad" type="text" class="form-control" placeholder="District"></select>
        </div>
      </div>
      <div class="row">
        <div class="col">
          Tehsil:</div>
        <div class="col">
          <select type="text" id="btehsil" name="btehsil" style="width:150px;"></select>
        </div>

        <div class="col">
          Phone No/Contact No:</div>
        <div class="col">
          <input type="number" id="phone" name="phone" placeholder="920000000000" style="width:180px;" />
        </div>
      </div>
      <div class="form-row">
        <div class="col">
          Payment for the quarter:</div>
        <div class="col">
          <select type="text" id="pquarter" name="pquarter" class="form-control" placeholder="">
            <option disabled selected value="">Select Quarter</option>

            <option value="1st_Quarter(01-Jan->30-March)">1st_Quarter(01-Jan->30-March)</option>
            <option value="2nd_Quarter(01-April->30-June)">2nd_Quarter(01-April->30-June)</option>
            <option value="3rd_Quarter(01-july->30-Sep.)">3rd_Quarter(01-july->30-Sep.)</option>
            <option value="4th_Quarter(01-Oct->31-Dec.)">4th_Quarter(01-Oct->31-Dec.)</option>
          </select>
        </div>
        <div class="col">
          Email Address (If Any):</div>
        <div class="col-md-3">
          <input type="text" id="email" name="email" placeholder="abc@gmail.com" style="width:250px;" />
        </div>
      </div>

      <h3 style="color:#fff;"><b><U>Bank Detail:</U> </b></h3>


      <div class="row" style="">


        <div class="col">
          Cheque No.: </div>
        <div class="col">
          <input type="text" id="trans_no" name="trans_no" style="width:180px;" />
        </div>
        <div class="col">
          Transaction Date:</div>
        <div class="col">
          <input type="date" id="trans_date" name="trans_date" style="width:180px; height:30px; margin-left:10px;" />
        </div>

      </div>




      <div class="row" style="">
        <div class="col">
          Total Amount (In Rs):</div>
        <div class="col">
          <input type="number" id="amount" name="amount" placeholder="Only Number" style="width:180px; margin-left:10px;" />
        </div>


        <div class="col">
          Please Attach Scan copy of Cheque:</div>
        <div class="col">
          <input type="file" id="photo" name="photo" value="{{ old('photo') }}" class="file-upload" accept=".png,.jpg,.jpeg,.pdf" onchange="validateFile(event , 'photo')">
        </div>

      </div>
      <input class="form-Control" type="hidden" value="{{auth()->user()->id}}" name="user_id" id="user_id">
      <input type="submit" value="Submit" style="width:80px; color:black;  margin-top:20px;">
  </form>
  </div>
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


</body>