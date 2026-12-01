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
        @media print {
        body               { background-color: #fff !important; }
        .no-print          { display: none !important; }
        .card-header.bg-dark { background: #343a40 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        label              { color: #000 !important; }
        h1                 { color: #000 !important; }
    }
        
    </style>
</head>
<script>
function downloadForm() {
    var originalTitle = document.title;
    document.title = 'SDC_PWD_Form';
    window.print();
    document.title = originalTitle;
}
</script>
<body>
    <div class="container py-3">
        <div class="row">
          <div class="col-md-12"> 
            <h1 class="text-center mb-3">Skill Development Center For (PWD) FORM</h1>
            <div class="row justify-content-center">
              <div class="col-md-12">
                <span class="anchor" id="formUserEdit"></span>
                <hr class="my-5">
                <!-- form user info -->
                <style>
                  label{
                    font-weight: 400;
                    font-size: 22px;
                    color: white;
                  }
                </style>
                <div class="card card-outline-secondary">
                  <div class="card-header bg-dark text-center">
                    <h3 class="mb-3 text-light">
                      <b>
                        SDC (PWD) FORM
                      </b>
                    </h3>
                    <form action="/snasheman/store/{{$id}}" role="form" method="POST">
                      @csrf
                      <div class="form-group row">
                        <div class="col-lg-12">
                          <div class="row">
                            <div class="col-lg-2">
                              <label class="">Trainee :</label>
                            </div>
                            <div class="col-lg-4">
                              <input class="form-control" type="text" name="trainee" value="{{$pwdpinfos->firstname}} {{ $pwdpinfos->lastname}}" readonly>
                            </div>
                            <div class="col-lg-2">
                              <label class="">District :</label>
                            </div>
                            <div class="col-lg-4">
                              @foreach (App\Models\Bdistrict::all() as $key => $value)
                                @if ($pwdpinfos->district == $value->id)
                                <input class="form-control" type="text" id="district" name="district" value="{{$value->name}}" readonly>
                                @endif
                              @endforeach
                            </div>
                          </div>
                        </div>
                      </div>
                      
                      <div class="form-group row">
                        <div class="col-lg-12">
                          <div class="row">
                            <div class="col-lg-2">
                              <label class="">Gender/Sex :</label>
                            </div>
                            <div class="col-lg-4">
                              <input class="form-control" type="text" name="gender" value="{{$pwdpinfos->gender}}" readonly>
                            </div>
                            <div class="col-lg-2">
                              <label for="">
                                D.O.B :
                              </label>
                            </div>
                            <div class="col-lg-4">
                              <input class="form-control" type="text" id="birthday" name="birthday" value="{{$pwdpinfos->dob}}" readonly>
                            </div>
                          </div>
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-lg-2 ">Type of Disability :</label>
                        <div class="col-lg-4">
                          @foreach (App\Models\Type::all() as $key => $value)
                            @if ($pwdpinfos->typeofd == $value->id)
                              <input class="form-control" type="text" id="typeofd" name="typeofd" value="{{$value->name}}" readonly>
                            @endif
                          @endforeach
                        </div>
                        
                        <label class="col-lg-2">Marital Status :</label>
                        <div class="col-lg-4">
                          <input class="form-control" type="text" id="marital_status" name="marital_status" value="{{$pwdpinfos->maritalstatus}}" readonly>
                        </div>
                      </div>
                      
                      <div class="form-group row">
                        <label class="col-lg-2">Contact No. of Trainee :</label>
                        <div class="col-lg-4">
                          <input class="form-control" type="number" name="contacttrainee" value="{{$pwdpinfos->phone}}" readonly>
                        </div>
                        <label class="col-lg-2">CNIC No. :</label>
                        <div class="col-lg-4">
                          <input class="form-control" type="number" name="cnic" value="{{$pwdpinfos->cnic}}" readonly>
                        </div>
                      </div>

                      <input type="hidden" name="pcrdp" value="{{$pwdpinfos->id}}">
                      <div class="form-group row">
                        

                        <label class="col-lg-2">Course :</label>
                        <div class="col-lg-4">
                          <input type="text" readonly value="{{$course->name}}" class="form-control">
                        </div>  
                        <label class="col-lg-2">Duration of Course :</label>
                        <div class="col-lg-4">
                            <input type="text" readonly value="{{$courseduration->name}}" class="form-control">
                        </div>  
                      </div>

                      <div class="form-group row">
                       
                        <label class="col-lg-2">Year of Completion :</label>
                        <div class="col-lg-4">
                          <input class="form-control" type="text" value="{{$pwdpinfos->registrationdate}}" readonly>
                        </div> 
                        <label class="col-lg-2">Status of Trainee :</label>
                        <div class="col-lg-4">
                          <select class="form-control" id="statustrainee" name="statustrainee" required>
                            <option value="">Select Status</option>
                            <option value="Employed">Employed</option>
                            <option value="Self Employed">Self Employed</option>
                            <option value="Student">Student</option>
                            <option value="UnEmployed">UnEmployed</option>
                            <option value="UnContacted">UnContacted</option>
                            <option value="Higher Studies">Selected Higher Studies</option>
                          </select>
                        </div>
                          
                      </div>

                      <div class="form-group row">
                        <label class="col-lg-2">Name of Employer :</label>
                        <div class="col-lg-4">
                          <input type="text" name="nameemployer" id="" class="form-control" required>
                        </div>

                        <label class="col-lg-2">Contact No. of Employmentment Place :</label>
                        <div class="col-lg-4">
                          <input type="text" name="placecontact" id="" class="form-control">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label class="col-lg-2">District :</label>
                        <div class="col-lg-4">
                          <select class="form-control" id="district" name="district" required>
                            <option value="">Select district</option>
                            @foreach (App\Models\Bdistrict::all() as $key => $value)
                              <option value="{{ $value->id }}">{{ $value->name }}</option>
                            @endforeach
                          </select>
                        </div>

                        <label class="col-lg-2">Urban-Rural :</label>
                        <div class="col-lg-4">
                          <select class="form-control" id="regional" name="regional" required>
                            <option value="">Select Regional Status</option>
                            <option value="Urban">Urban</option>
                            <option value="Rural">Rural</option>
                          </select>
                        </div>
                      </div>
                      <div class="form-group row no-print">
                    <div class="col-lg-12 text-center" style="display:flex; align-items:center; justify-content:center; gap:16px; flex-wrap:wrap;">

                        <button type="submit" class="btn btn-lg btn-success">
                            SUBMIT FORM
                        </button>

                        <button type="button" onclick="downloadForm()"
                          style="background:linear-gradient(135deg,#c49a2a,#a87d1a);
                                color:#fff; border:none; border-radius:9px;
                                font-weight:600; font-size:1rem;
                                padding:0.7rem 2.4rem; cursor:pointer;
                                display:inline-flex; align-items:center; gap:9px;
                                box-shadow:0 4px 14px rgba(196,154,42,0.35);">
                          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                              <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                              <polyline points="7 10 12 15 17 10"/>
                              <line x1="12" y1="15" x2="12" y2="3"/>
                          </svg>
                          Download / Print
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
        $(document).ready(function() {
            $('#adistrict').on('change', function() {
                var bdistrict_id = this.value;
                console.log(bdistrict_id);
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
                    
                    $('#courseduration').html('<option value="">Select Course Duration</option>');
                    $.each(result.durations, function(key, value) {
                      $("#courseduration").append('<option value="' + value.name + '">' +
                        value.name + '</option>');
                      });
                    }
                });
            });

            $('#courseduration').on('change', function() {
              var duration = this.value;
              var currentDate = new Date();
              
              var month = duration.split(' ')[0];
                // Add 6 months to the current date
                currentDate.setMonth(currentDate.getMonth() + (+month));
              
                // Format the result as "dd-mm-yyyy"
                var day = currentDate.getDate();
                var month = currentDate.getMonth() + 1; // Months are zero-based
                var year = currentDate.getFullYear();

                // Pad single-digit day or month with a leading zero
                day = day < 10 ? '0' + day : day;
                month = month < 10 ? '0' + month : month;

                var formattedDate = day + '-' + month + '-' + year;
                
                $('#cyear').val(formattedDate);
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
    
    {{-- <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script> --}}
    
</body>
</html>