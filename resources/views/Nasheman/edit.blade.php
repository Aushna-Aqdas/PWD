<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
    {{-- dropdown dependent link --}}
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
     <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>


    <title>SDC (PWD) Form</title>
    <style>
        body {
        margin: 0;
        background-color: rgb(91, 91, 255);
        }

    </style>
</head>
<body>
    <div class="container py-3">
        <div class="row">
          <div class="col-md-12">
            <h1 class="text-center mb-3">SDC (PWD) TRAINEE FORM</h1>
            <div class="row justify-content-center">
              <div class="col-md-12">
                <span class="anchor" id="formUserEdit"></span>
                <hr class="my-5">
                <!-- form user info -->
                <style>
                  label{
                    font-weight: 900;
                  }
                </style>
                <div class="card card-outline-secondary">
                  <div class="card-header bg-dark text-center">
                    <h3 class="mb-0 text-light">
                      <b>
                        Skill Development Center For (PWD) FORM
                      </b>
                    </h3>
                  </div>
                  <div class="card-body">
                    <form action="/nasheman/update/{{$id}}" autocomplete="off" class="form" role="form" method="POST">
                      @csrf
                      <?php $date = date("Y-m-d");
                      ?>
                      <input type="hidden" name="registrationdate" class="registrationdate" value=" {{$date}}">
                      <div class="form-group row">
                        <label class="col-lg-2 col-form-label form-control-label">Trainee :</label>
                        <div class="col-lg-4">
                          <input class="form-control" type="text" name="trainee" value="{{$pwdpinfos->firstname}} {{ $pwdpinfos->lastname}}" readonly>
                        </div>
                        <label class="col-lg-2 col-form-label form-control-label">District :</label>
                        <div class="col-lg-4">
                          @foreach (App\Models\Bdistrict::all() as $key => $value)
                            @if ($pwdpinfos->district == $value->id)
                            <input class="form-control" type="text" id="district" name="district" value="{{$value->name}}" readonly>
                            @endif
                          @endforeach
                        </div>
                      </div>
                      <div class="form-group row">
                        <label class="col-lg-2 col-form-label form-control-label">Gender/Sex :</label>
                        <div class="col-lg-4">
                          <input class="form-control" type="text" name="gender" value="{{$pwdpinfos->gender}}" readonly>
                        </div>
                        <label class="col-lg-2 col-form-label form-control-label">D.O.B :</label>
                        <div class="col-lg-4">
                          <input class="form-control" type="text" id="birthday" name="birthday" value="{{$pwdpinfos->dob}}" readonly>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label class="col-lg-2 col-form-label form-control-label">Type of Disability :</label>
                        <div class="col-lg-4">
                          @foreach (App\Models\Typeofd::all() as $key => $value)
                            @if ($pwdpinfos->typeofd == $value->id)
                              <input class="form-control" type="text" id="typeofd" name="typeofd" value="{{$value->name}}" readonly>
                            @endif
                          @endforeach
                        </div>

                        <label class="col-lg-2 col-form-label form-control-label">Marital Status :</label>
                        <div class="col-lg-4">
                          <input class="form-control" type="text" id="marital_status" name="marital_status" value="{{$pwdpinfos->maritalstatus}}" readonly>
                          {{--  --}}
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-lg-2 col-form-label form-control-label">Contact No. of Trainee :</label>
                        <div class="col-lg-4">
                          <input class="form-control" type="number" name="contacttrainee" value="{{auth()->user()->phoneno}}" readonly>
                        </div>
                        <label class="col-lg-2 col-form-label form-control-label">CNIC No. :</label>
                        <div class="col-lg-4">
                          <input class="form-control" type="number" name="cnic" value="{{$pwdpinfos->cnic}}" readonly>
                        </div>
                      </div>
                      <input type="hidden" name="pcrdp" value="{{$pwdpinfos->id}}">
                      <div class="form-group row">
<label class="col-lg-2 col-form-label form-control-label">Update Qualification :</label>
                        <div class="col-lg-4">
                          <select class="form-control" id="qualification" name="qualification" onchange="qa()" required>
                            <option value="">Select Qualification</option>
                            @foreach (App\Models\Degreename::all() as $key => $value)
                                @if ($value->id == $nashemans->qualification_id)
                                <option selected value="{{ $value->id }}">{{ $value->name }}</option>
                                @endif
                                @if ($value->id != $nashemans->qualification_id )
                                <option value="{{ $value->id }}">{{ $value->name }}</option>
                                @endif
                            @endforeach
                          </select>
                          <script>
                              function qa() {
                                var id = document.getElementById('qualification').value;
                                console.log(id);
                                if (id == 36) {
                                  document.getElementById("comp").style.display = "block";
                                }
                                else
                                {
                                  document.getElementById("comp").style.display = "none";
                                }
                              }
                          </script>
                        </div>

                      </div>


                      <div class="form-group row">
                           <label class="col-lg-2 col-form-label form-control-label">Select Course Center :</label>
                        <div class="col-lg-4">
                          <select class="form-control" id="center" name="center" required>
                            @foreach (App\Models\Nashemancenter::all() as $key => $value)
                            <option value="{{ $value->id }}">{{ $value->name }}</option>
                            @endforeach
                          </select>
                        </div>

                        <label class="col-lg-2 col-form-label form-control-label">Select Course :</label>
                        <div class="col-lg-4">
                          <select class="form-control" id="course" name="courses" required>

                          </select>
                        </div>

                      </div>

                      <div class="form-group row">
                        <label class="col-lg-2 col-form-label form-control-label">Course Duration :</label>
                        <div class="col-lg-4">
                          <select class="form-control" id="duration" name="duration" required>
                          </select>
                        </div>

                        @if ($residence == 1)
                          <label class="col-lg-2 col-form-label form-control-label">Residence* :</label>
                          <div class="col-lg-1">
                            <style>
                              input[type=checkbox] {
                                  border: 0px;
                                  width: 100%;
                                  height: 2em;
                              }
                            </style>
                            <input type="checkbox" id="" name="residence" value="Yes">
                          </div>
                          <div class="col-lg-1">
                            <label for="" class="mt-2">YES</label>
                          </div>
                          <div class="col-lg-2"></div>
                        @endif
                      </div>
                      <div class="form-group row">
                        <div class="col-lg-12 text-center">
                            <button class="btn btn-lg btn-success">
                                SUBMIT FORM
                            </button>
                        </div>
                      </div>
                    </form>
                  </div>
                </div><!-- /form user info -->
              </div>
            </div>
          </div><!--/col-->
        </div><!--/row-->
      </div><!--/container-->

      <script>


                $(document).ready(function(){
                    var qualification_id = <?php echo json_encode($nashemans->qualification_id); ?>;
                    var center_id = <?php echo json_encode($nashemans->center_id); ?>;
                    var pwdp_district = <?php echo json_encode($pwdpinfos->district); ?>;
                    var qua = <?php echo json_encode($nashemans->qua); ?>;
                    var course_id = <?php echo json_encode($nashemans->course_id); ?>;
                    $("#center").html('');
                    $.ajax({
                    url: "{{ url('get-center-by-district') }}",
                    type: "POST",
                    data: {
                        bdistrict_id: pwdp_district,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(result) {
                        $('#center').html('<option value="">Select Course Center</option>');
                        $.each(result.centers, function(key, value) {
                            if (center_id == value.id ) {
                                $("#center").append('<option selected value="' + value.id + '">' +
                                value.name + '</option>');

                            }
                            else{
                                $("#center").append('<option  value="' + value.id + '">' +
                                value.name + '</option>');
                            }
                            });
                        }
                    });
                    $.ajax({
                    url: "{{ url('get-course-by-center') }}",
                    type: "POST",
                    data: {
                        center_id: center_id,
                        qua: qua,

                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(result) {
                        $('#course').html('<option value="">Select Course</option>');
                        $.each(result.courses, function(key, value) {
                            if (center_id == value.id ) {
                        $("#course").append('<option selected value="' + value.id + '">' +
                            value.name + '</option>');
                            }else{
                        $("#course").append('<option  value="' + value.id + '">' +
                            value.name + '</option>');
                            }
                        });
                        }
                    });
                    $.ajax({
                  url: "{{ url('get-duration-by-course') }}",
                  type: "POST",
                  data: {
                    course_id: course_id,
                    _token: '{{ csrf_token() }}'
                  },
                  dataType: 'json',
                  success: function(result) {
                    $('#duration').html('<option value="">Select Course Duration</option>');
                    $.each(result.durations, function(key, value) {
                        if (course_id == value.id ) {
                      $("#duration").append('<option selected value="' + value.id + '">' +
                        value.name + '</option>');
                            }else{
                      $("#duration").append('<option value="' + value.id + '">' +
                        value.name + '</option>');
                            }
                      });
                    }
                });
                })


                $(document).ready(function() {

            $('#adistrict').on('change', function() {
                var bdistrict_id = this.value;

                $("#center").html('');
                $.ajax({
                  url: "{{ url('get-center-by-district') }}",
                  type: "POST",
                  data: {
                    bdistrict_id: bdistrict_id,
                    _token: '{{ csrf_token() }}'
                  },
                  dataType: 'json',
                  success: function(result) {
                    $('#center').html('<option value="">Select Course Center</option>');
                    $.each(result.centers, function(key, value) {
                      $("#center").append('<option value="' + value.id + '">' +
                        value.name + '</option>');
                      });
                    }
                });
            });


            $('#center').on('change', function() {
                var center_id = this.value;
              var qua =$('#qualification').val();

                $("#course").html('');
                $("#duration").html('');
                $.ajax({
                  url: "{{ url('get-course-by-center') }}",
                  type: "POST",
                  data: {
                    center_id: center_id,
                    qua: qua,

                    _token: '{{ csrf_token() }}'
                  },
                  dataType: 'json',
                  success: function(result) {
                    $('#course').html('<option value="">Select Course</option>');
                    $.each(result.courses, function(key, value) {
                      $("#course").append('<option value="' + value.id + '">' +
                        value.name + '</option>');
                      });
                    }
                });
            });

            $('#course').on('change', function() {
                var course_id = this.value;
                console.log(course_id);
                $("#duration").html('');
                $.ajax({
                  url: "{{ url('get-duration-by-course') }}",
                  type: "POST",
                  data: {
                    course_id: course_id,
                    _token: '{{ csrf_token() }}'
                  },
                  dataType: 'json',
                  success: function(result) {
                    $('#duration').html('<option value="">Select Course Duration</option>');
                    $.each(result.durations, function(key, value) {
                      $("#duration").append('<option value="' + value.id + '">' +
                        value.name + '</option>');
                      });
                    }
                });
            });

            $('#aboard').on('change', function() {
                var mboard_id = this.value;
                $("#adate").html('');
                $.ajax({
                    url: "{{ url('get-adates-by-aboard') }}",
                    type: "POST",
                    data: {
                        mboard_id: mboard_id,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(result) {
                        $('#adate').html('<option value="">Select date</option>');
                        $.each(result.adates, function(key, value) {
                            $("#adate").append('<option value="' + value.name + '">' +
                                value.requestfor + '</option>');
                        });
                    }
                });
            });

        });
    </script>
</body>
</html>
