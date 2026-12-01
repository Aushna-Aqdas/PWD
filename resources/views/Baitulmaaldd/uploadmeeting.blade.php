<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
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

<style>
  .print-button {
    text-align: center;

    display: inline-block;
    cursor: pointer;
    margin-top: 1em;
    padding: .5em 1em;
    color: white;
    text-decoration: none;
    font-size: 25px;
    border-radius: 3px;
    transition: .3s;
    background: #0080ff;
    margin-left: 40%;
  }


  /*for mandatory  sterik*/
  .required:after {
    content: " *";
    color: red;
  }
</style>

<div class="page-content ">

  <div class="wizard-v5-content">

    <div class="wizard-form">
      @if ($message = Session::get('success'))
      <div class="alert alert-success alert-block">
        <button type="button" class="close" data-dismiss="alert"></button>
        <strong>{{ $message }}</strong>
      </div>
      @endif
      @if (count($errors) > 0)
      <div class="alert alert-danger">
        <strong>Whoops!</strong> There were some problems with your input.
        <ul>
          @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      @endif


      <form method="post" action="/saveuploadmeeting/{{$id}}" enctype="multipart/form-data">
        @csrf

        <!-- <div class="container" style="background-color:#c5f0ee; width:1200px; height:500px;"> -->
        <div class="container" style="background-color:whitesmoke; width:1200px;">

          <h2 style="color:#588739; text-align:center; padding:20px;"><u>UPLOAD MINUTES OF THE MEETING OF THE ADMINISTRATIVE COMMITEE OF THE PUNJAB BAIT-UL-MAAL COUNCIL AFTER SIGNATURES</u></h2>
          <br>
          <input type="text" value="{{$id}}" hidden>
          <br>

          <div class="form-row">
            <div class="form-holder">
              <div class="form-group">
                <strong><label for="cmeetingupload" class="required">Upload Committee Meeting Minutes</label></strong>
                <input type="file" class="form-control" name="cmeetingupload" id="cmeetingupload" accept=".png,.jpg,.jpeg,.pdf" onchange="validateFile(event, 'cmeetingupload')" />
              </div>
            </div>
          </div>
          <script>
            function validateFile(event, fileId) {
              const fileInput = document.getElementById(fileId);
              const file = fileInput.files[0];


              if (file) {
                const fileType = file.type;
                const validTypes = ['image/png', 'image/jpeg', 'image/jpg', 'application/pdf'];
                if (!validTypes.includes(fileType)) {
                  alert('Invalid file type. Only PDF , JPEG, JPG, and PNG are allowed.');
                  event.preventDefault();
                  fileInput.value = '';
                  return false;
                }
              }

              return true;
            }
          </script>
          <br>

          <br>

          <input type="submit" class="btn btn-primary" style="margin-left:400px; margin-bottom:20px;">


      </form>


    </div>
  </div>