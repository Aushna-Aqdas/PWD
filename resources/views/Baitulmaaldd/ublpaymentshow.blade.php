<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Account Detail</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">

</head>
<body>
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">UBL ACCOUNT DETAIL</h5>
            @foreach($regform as $data)
              <div class="mb-3">
                <label for="dateInput" class="form-label">Disbursement Date:</label>
                <input type="date" class="form-control" id="dateInput" placeholder="" value="{{$data->ubldate}}">
              </div>
              <div class="mb-3">
                <label for="numberInput" class="form-label">Transaction Number:</label>
                <input type="number" class="form-control" id="numberInput" placeholder="" value="{{$data->tnumber}}">
              </div>
              @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS (optional) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-b4gt1jrGC7Jh4AgTPSdUtOBvfO8shJQlzbh7d3rUQusMj2imZ6jBiXgiACdk+Txr" crossorigin="anonymous"></script>
</body>
</html>
