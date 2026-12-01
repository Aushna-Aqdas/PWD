<x-app-layout>

  <x-slot name="header">

    <h2 class="font-semibold text-xl text-gray-800 leading-tight" style="background-color: #0E3E65">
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

    <!-- <a href="javascript:;" class="block p-4 text-center bg-gray-900">
      <i class="fas fa-power-off text-red-500"></i>
    </a>
  </div>
  <div class="flex-1 h-full min-h-screen">
    <div class="bg-white p-3 py-2" >
    <div class="col-12  pt-3 pb-3 text-center"></div> </div> -->

    <head>
      <meta charset="UTF-8" />
      <meta http-equiv="X-UA-Compatible" content="IE=edge" />
      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
      <title> Board</title>
      <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous" />
      <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
      <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous" src="//ajax.googleapis.com/ajax/libs/jquery/2.0.3/jquery.min.js"></script>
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

      <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

      <link href="https://netdna.bootstrapcdn.com/bootstrap/2.3.2/css/bootstrap.min.css" rel="">
      <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/css/datepicker.min.css" rel="stylesheet">


      <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
      <script src="https://netdna.bootstrapcdn.com/bootstrap/2.3.2/js/bootstrap.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/js/bootstrap-datepicker.min.js"></script>
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
      {{-- Code for asterisk --}}
      <style>
        .required:after {
          content: " *";
          color: red;
        }
      </style>

      <style>
        .card {
          margin-top: 20px;
          margin-bottom: 20px;
          border-radius: 10px;
          box-shadow: 3px 3px 6px;
        }

        .cardimages {
          margin-top: 20px;
          height: 80px;
          width: 80px;
        }

        .colstyle {
          text-align: center;
          padding: 10px;
        }

        .footerlogo {
          text-align: center;
          height: 30px;
          width: 30px;
          margin: 20px;
        }

        .vl {
          border-left: 4px solid white;
          height: 50px;
          position: absolute;
          left: 50%;
          top: 20px;
        }

        .card[data-clickable="true"] {
          cursor: pointer;
        }

        @media (max-width: 576px) {
          .card {
            width: 195px;
            font-size: 14px;
          }
        }

        .nav {
          margin-top: -20px;
          display: block;
          text-align: center;
          font-family: 'Segoe UI';
        }

        .nav li {
          display: inline-block;
          list-style: none;
        }

        .nav .button-dropdown {
          position: relative;
        }

        .nav li a {
          display: block;
          color: #333;
          background-color: #fff;
          padding: 10px 20px;
          text-decoration: none;
        }

        .nav li a span {
          display: inline-block;
          margin-left: 5px;
          font-size: 10px;
          color: #999;
        }

        .nav li .dropdown-menu {
          display: none;
          position: absolute;
          left: 0;
          padding: 0;
          margin: 0;
          text-align: left;
        }

        .nav li .dropdown-menu.active {
          display: block;
        }

        .nav li .dropdown-menu a {
          width: 200px;
        }

        .box {
          direction: rtl;
          display: flex;
          justify-content: center;
        }
      </style>

    </head>

    <div class="wizard">

      <div class="wizard-form">

        <div class="alert alert-success alert-block" style="">
          <button type="button" class="close" data-dismiss="alert"></button>

        </div>

        <div class="container">
          <div class="" style="width:500px; margin-left:300px;">
            <div class="contain" style="margin-top:30px; margin-bottom:50px;">
              <div class="card">
                <div class="card-header " style="background-color:#2d3748; text-align:center; ">
                  <h2 class="mon text-success text-light">Re-Assessment Request</h2>
                </div>


                <div class="card-body">

                  <form class="form-register" id="form-register" action="/requestass" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">

                      <input type="hidden" value="2" id="reassessreason" name="reassessreason">
                      <div class="form-group">
                        <label for="reassessremarks" class="required"><b>
                            Remarks as Reason
                          </b> </label>
                        <input type="" class="form-control" id="reassessremarks" name="reassessremarks" required>

                      </div>
                      <div class="form-group">
                        <label for="reassessfile" class="required"><b>
                            Re-Assessment Attachment
                          </b> </label>
                        <input type="file" class="form-control" id="reassessfile" name="reassessfile" accept=".pdf,.png,.jpeg,.jpg" onchange="validateFile(event , 'reassessfile')">

                      </div>

                      <input type="submit" value="Submit" class="btn btn-success" style="margin-left:45%; text-align:center; padding:5px; margin-top:20px;">
                    </div>
                </div>
              </div>
              </form>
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

            </body>
            <script>
              $(document).ready(function() {
                $('#aprovince').on('change', function() {
                  var province_id = this.value;

                  $("#adistrict").html('');
                  $.ajax({
                    url: "{{url('get-bdistricts-by-province')}}",
                    type: "POST",
                    data: {
                      province_id: province_id,
                      _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                    success: function(result) {
                      $('#adistrict').html('<option value="">Select District</option>');
                      $.each(result.bdistricts, function(key, value) {
                        $("#adistrict").append('<option value="' + value.id + '">' + value.name + '</option>');
                      });
                      $('#aboard').html('<option value="">Select District First</option>');

                    }
                  });
                });
                $('#adistrict').on('change', function() {
                  var bdistrict_id = this.value;
                  $("#aboard").html('');
                  $.ajax({
                    url: "{{url('get-mboards-by-bdistrict')}}",
                    type: "POST",
                    data: {
                      bdistrict_id: bdistrict_id,
                      _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                    success: function(result) {
                      $('#aboard').html('<option value="">Select Medical Board</option>');
                      $.each(result.mboards, function(key, value) {
                        $("#aboard").append('<option value="' + value.id + '">' + value.name + '</option>');
                      });
                    }
                  });
                });
              });
            </script>

            <script>
              $(document).ready(() => {
                $(document.body).on("click", ".card[data-clickable=true]", (e) => {
                  var href = $(e.currentTarget).data("href");
                  window.location = href;
                });
              });
            </script>
            <script>
              $(document).ready(() => {
                $(document.body).on("click", ".card[data-clickable=true]", (e) => {
                  var href = $(e.currentTarget).data("href");
                  window.location = href;
                });
              });
            </script>

            <script>
              $(document).ready(() => {
                $(document.body).on("click", ".card[data-clickable=true]", (e) => {
                  var href = $(e.currentTarget).data("href");
                  window.location = href;
                });
              });
              jQuery(document).ready(function(e) {
                function t(t) {
                  e(t).bind("click", function(t) {
                    t.preventDefault();
                    e(this).parent().fadeOut()
                  })
                }
                e(".dropdown-toggle").click(function() {
                  var t = e(this).parents(".button-dropdown").children(".dropdown-menu").is(":hidden");
                  e(".button-dropdown .dropdown-menu").hide();
                  e(".button-dropdown .dropdown-toggle").removeClass("active");
                  if (t) {
                    e(this).parents(".button-dropdown").children(".dropdown-menu").toggle().parents(".button-dropdown").children(".dropdown-toggle").addClass("active")
                  }
                });
                e(document).bind("click", function(t) {
                  var n = e(t.target);
                  if (!n.parents().hasClass("button-dropdown")) e(".button-dropdown .dropdown-menu").hide();
                });
                e(document).bind("click", function(t) {
                  var n = e(t.target);
                  if (!n.parents().hasClass("button-dropdown")) e(".button-dropdown .dropdown-toggle").removeClass("active");
                })
              });
            </script>



            <div class="box" style="background-color: white">
              <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" />
              <small style="margin-top: 15px"><b>A Project of Government of Punjab</b></small>
              <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" />
            </div>
          </div>
          </body>
          <script>
            $(document).ready(() => {
              $(document.body).on("click", ".card[data-clickable=true]", (e) => {
                var href = $(e.currentTarget).data("href");
                window.location = href;
              });
            });
            jQuery(document).ready(function(e) {
              function t(t) {
                e(t).bind("click", function(t) {
                  t.preventDefault();
                  e(this).parent().fadeOut()
                })
              }
              e(".dropdown-toggle").click(function() {
                var t = e(this).parents(".button-dropdown").children(".dropdown-menu").is(":hidden");
                e(".button-dropdown .dropdown-menu").hide();
                e(".button-dropdown .dropdown-toggle").removeClass("active");
                if (t) {
                  e(this).parents(".button-dropdown").children(".dropdown-menu").toggle().parents(".button-dropdown").children(".dropdown-toggle").addClass("active")
                }
              });
              e(document).bind("click", function(t) {
                var n = e(t.target);
                if (!n.parents().hasClass("button-dropdown")) e(".button-dropdown .dropdown-menu").hide();
              });
              e(document).bind("click", function(t) {
                var n = e(t.target);
                if (!n.parents().hasClass("button-dropdown")) e(".button-dropdown .dropdown-toggle").removeClass("active");
              })
            });
          </script>

          @endsection
</x-app-layout>