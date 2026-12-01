<x-app-layout>

  <x-slot name="header">

    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Dashboard') }}

    </h2>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class=" overflow-hidden shadow-xl sm:rounded-lg" style="background-color:#00FF7F">
          <x-jet-welcome />

        </div>

      </div>
    </div>
    @section('content')

    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
      <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
      <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
      <script src="https://use.fontawesome.com/releases/v5.15.1/js/all.js" crossorigin="anonymous"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
      <!-- webcame link -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.25/webcam.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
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
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" />
      <link rel="stylesheet" href="{{asset('cam/assets/css/bootstrap.min.css')}}" />
      <link rel="stylesheet" href="{{asset('cam/assets/css/layout.css')}}" />

      <link rel="stylesheet" href="{{asset('cam/assets/css/font-awesome.min.css')}}" />
      <link rel="stylesheet" href="{{asset('cam/cropper/cropper.css')}}" />
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Document</title>
      <link rel="stylesheet" href="{{asset('css/Bootstrap1.css')}}">
      {{-- form validation --}}
      <style>
        label {
          display: block;
          margin: 1px;
          padding: 1px;
        }

        .field {
          margin: 1px;
          padding: 1px;
        }

        input:focus:required:invalid {
          background-color: pink;
          color: white;
        }

        input:required:valid {
          background-color: white;
          color: black;
        }

        /* input:invalid {
  background-color: #ffdddd;
} */
        select:invalid {
          background-color: #ffdddd;
        }

        /* form:invalid {
  border: 5px solid #ffdddd;
} */

        /* input:valid {
  background-color:  white;
} */
        select:valid {
          background-color: white;
        }

        /* form:valid {
  border: 5px solid #ddffdd;
} */

        input:required {
          border-color: #800000;
          border-width: 3px;
        }

        input:required:invalid {
          border-color: #c00000;
        }
      </style>
      <style>
      {{-- Code for asterisk --}}
      <style>
        .required:after {
          content: " *";
          color: red;
        }
      </style>
      {{-- for ading education table --}}

      {{-- form validation --}}
    </head>

    <body>
      <?php

      $i = 1;

      ?>

      <div style="background-color:#0E3E65" class="container mt-4">









        <div class="card mb-4">

          <div class="card-body">

            <!-- Grid row -->

            <div class="row">

              <!-- Grid column -->

              <div class="col-md-12">

                <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">Recommended For DRTC Fund </h1>

              </div>

              <!-- Grid column -->

            </div>

            <!-- Grid row -->


            <div class="table-responsive">
              <table class="table table-responsive table-bordered red-border text-center">

                <thead>

                  <tr>

                    <th style="color:white;background-color:#0E3E65;">#</th>

                    <th style="color:white;background-color:#0E3E65;">Name</th>

                    <th style="color:white;background-color:#0E3E65;">Father/Spouse Name</th>

                    <th style="color:white;background-color:#0E3E65;">PCRDP#</th>
                    <th style="color:white;background-color:#0E3E65;">Fit-To-Work(Yes/No)</th>
                    <th style="color:white;background-color:#0E3E65;">Status By SWO</th>
                    <th style="color:white;background-color:#0E3E65;">Status By<br> DRTC</th>
                    <th style="color:white;background-color:#0E3E65;">Suggested Amount <br>By DRTC</th>
                    <th style="color:white;background-color:#0E3E65;"></th>
                  </tr>

                </thead>





                <tbody>





                  @forelse($pwdpinfos as $pwdpinfo)

                  <tr>



                    <th>{{$i}}</th>

                    <td>{{$pwdpinfo->firstname}} {{$pwdpinfo->lastname}}</a>
                    </td>

                    <td>{{$pwdpinfo->father_spouse_name}}</a></td>

                    <td>{{$pwdpinfo->regnum}}</a></td>

                    <td>{{$pwdpinfo->fittowork}}</a></td>
                    <td>{{$pwdpinfo->status}}</a><a href="/Drtc.dd/{{$pwdpinfo->pwdpinfos_id}}">

                        <button class="button" style="border:0px;width:30%;"><B><i class="fas fa-info-circle"></i></B></button></a></td>

                    <td>

                      {{$pwdpinfo->status1}}</a>


                      <!-- <a href="/Applicationdrtc/{{$pwdpinfo->id}}/edit" ><button class="button" style="background-color:#dd451b;width:40%;" ><B>Edit</B></button></a> -->
                    </td>
                    <td>


                      {{$pwdpinfo->remarkd}}</a>

                      <!-- <a href="/Applicationdrtc/{{$pwdpinfo->id}}/edit" ><button class="button" style="background-color:#dd451b;width:40%;" ><B>Edit</B></button></a> -->
                    </td>
                    <td>

                    </td>
                    <div>
                      <?php $i++; ?>

                  </tr>



                  @empty



                  <li>No data found</li>

                  @endforelse

                </tbody>



              </table>
              @foreach($pwdpinfos as $pwdpinfo)

              <form action="/Drtc.ddmom/{{$pwdpinfo->id}}" method="post" enctype="multipart/form-data">
                @method('patch')
                @csrf
                @endforeach
                <div class="row">
                  <div class="col-6">
                    <h4 style="text-align:left;" for=""><span class="badge badge-dark"><span style="color:red">*</span>Select Meeting Date:</span></h4>
                    @error('dfile')
                    <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                  </div>
                  <div class=" col-6">

                    <input type="date" name="md" id="md" required />
                  </div>
                  <div class="col-6">
                    <h4 style="text-align:left;" for=""><span class="badge badge-dark"><span style="color:red">*</span>Attach Minutes Of Meeting:</span></h4>
                    @error('dfile')
                    <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                  </div>
                  <div class=" col-6">

                    <input type="file" name="min" id="min" required accept=".pdf,.png,.jpeg,.pdf" onchange="validateFile(event, 'min')" />
                  </div>
                </div><br>

                @foreach ($bdistricts as $bdistricts)
                @if(Auth::user()->district == $bdistricts->id)
                <input name="mdistrict" readonly type="hidden" class="form-control" value="{{$bdistricts->name}}">
                @endif
                @endforeach

                <script>
                  function validateFile(event, fileId) {
                    const fileInput = document.getElementById(fileId);
                    const file = fileInput.files[0];


                    if (file) {
                      const fileType = file.type;
                      const validTypes = ['image/png', 'image/jpeg', 'image/jpg'];
                      if (!validTypes.includes(fileType)) {
                        alert('Invalid file type. Only JPEG, JPG, and PNG are allowed.');
                        event.preventDefault();
                        fileInput.value = '';
                        return false;
                      }
                    }

                    return true;
                  }
                </script>
                <script>
                  function yesnoCheck(that) {
                    if (that.value == "Yes") {
                      //alert("check");
                      document.getElementById("ifYes").style.display = "block";
                      document.getElementById("ifNo").style.display = "none";

                    } else {

                      document.getElementById("ifNo").style.display = "block";
                      document.getElementById("ifYes").style.display = "none";

                    }



                    //alert("check");

                  }
                </script>
                <!------ close------>
                <button type="submitt" class="btn btn-success">Submitt</button>
            </div>
          </div>
          </form>





        </div>
      </div>

      <script>
        var acc = document.getElementsByClassName("accordion");
        var i;

        for (i = 0; i < acc.length; i++) {
          acc[i].addEventListener("click", function() {
            this.classList.toggle("active");
            var panel = this.nextElementSibling;
            if (panel.style.maxHeight) {
              panel.style.maxHeight = null;
            } else {
              panel.style.maxHeight = panel.scrollHeight + "px";
            }
          });
        }
      </script>
      <script>
        $('.js__action--print').click(function() {
          window.print();
          return false;
        });
      </script>





      </div>
      </div>
      <script>
        var acc = document.getElementsByClassName("accordion");
        var i;

        for (i = 0; i < acc.length; i++) {
          acc[i].addEventListener("click", function() {
            this.classList.toggle("active");
            var panel = this.nextElementSibling;
            if (panel.style.maxHeight) {
              panel.style.maxHeight = null;
            } else {
              panel.style.maxHeight = panel.scrollHeight + "px";
            }
          });
        }
      </script>
      <script>
        $('.js__action--print').click(function() {
          window.print();
          return false;
        });
      </script>


      </form>
      </div>
      @endsection
</x-app-layout>