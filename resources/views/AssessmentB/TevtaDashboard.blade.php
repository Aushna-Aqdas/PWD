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
    <!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Assessment Board</title>
    <link
      rel="stylesheet"
      href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
      integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T"
      crossorigin="anonymous"
    />
    <script
      src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
      integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
      integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
      integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM"
      crossorigin="anonymous"
    ></script>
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
        .var {
          font-size: 13px;
        }

      }
      @media (max-width: 576px) {
        .card {
          width: 195px;
          font-size: 14px;
        }
        .var {
          font-size: 13px;
        }

      }
      .box {
        direction: rtl;
        display: flex;
        justify-content: center;
}
     /* @media (max-width: 576px) {
        .card {
          width: 195px;
          font-size: 14px;
        }
        .cartext {
          font-size: 13px;
        }
      }
      @media (min-width: 576px) {
        .webcontainer {
          height: 460px;
        }
        .webview {
          margin-top: 130px;
        }
      }
      .box {
        direction: rtl;
        display: flex;
        justify-content: center;
}*/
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
    </style>
  </head>
  <body>
    <div class="container-fluid">
      <div class="row webcontainer" style="background-color: #6286c2">
        <div class="col-sm-12 col-md-3">
          <div
            class="card webview mx-auto"
            data-clickable="true"
            data-href="{{ route('medicalreport.mbindex')}}"
          >
            <img
              src="images/mr.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
            <div class="card-body">
              <p
                id="ngo"
                class="card-text"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
                View Medical Report
              </p>
            </div>
          </div>
        </div>
        @auth

        @if(auth()->user()->hasrole('Assessment Board'))
        <div class="col-sm-12 col-md-3">
          <div
            class="card webview mx-auto"
            data-clickable="true"
            data-href="{{route('assessmentreport.notdisabledindex')}}"
          >
            <img
              src="images/car.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
            <div class="card-body">
              <p
                id="ngo"
                class="card-text cartext"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
                View Not-Disabled PWDs
              </p>
            </div>
          </div>
        </div>
        @endauth


@endif
@auth

        @if(auth()->user()->hasrole('Assessment Board'))

        <div class="col-sm-12 col-md-3">
          <div
            class="card webview mx-auto"
            data-clickable="true"
            data-href="{{route('assessmentreport.arindex')}}"
          >
            <img
              src="images/ar.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
            <div class="card-body">
              <p
                id="ngo"
                class="card-text"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
                Verify Assessment Report
              </p>
            </div>
          </div>
        </div>

@elseif(auth()->user()->hasrole('MS DHQ'))
<div class="col-sm-12 col-md-3">

                                    <div class="card mx-auto"
        data-clickable="">

                                        <img src="images/mr.png" class="card-img-top cardimages mx-auto" alt="..." />

                                        <div class="card-body">

                                            <ul class="nav">

                                                <li class="button-dropdown">

                                                    <a href="javascript:void(0)" class="dropdown-toggle">

                                                        Medical Reports

                                                    </a>

                                                    <ul class="dropdown-menu">

                                                        <li>

                                                            <a href="/listmedrep">Update Medical Reports</a>

                                                        </li>

                                                        <li>

                                                            <a href="/completemedrep">Complete Medical Reports</a>

                                                        </li>

                                                    </ul>

                                                </li>



                                        </ul>

                                        </div>

                                    </div>

                                </div>

        <div class="col-sm-12 col-md-3">
          <div
            class="card webview mx-auto"
            data-clickable="true"
            data-href="{{route('assessmentreport.msindex')}}"
          >
            <img
              src="images/ar.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
            <div class="card-body">
              <p
                id="ngo"
                class="card-text"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
                Verify Assessment Report
              </p>
            </div>
          </div>
        </div>
         <div class="col-sm-12 col-md-3">
          <div
            class="card webview mx-auto"
          >
            <img
              src="images/reassessment.jpg"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
            <div class="card-body ">
              <div class="dropdown" style="margin-left:90px;padding-left:20px;margin-bottom:-20px;">
                <p class=" dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  Re-Assessment
                </p>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                  <!-- <a class="dropdown-item" href="/reassessmentall1">Change for Basic</a> -->
                  <a class="dropdown-item" href="/assess/arindexcopy">Verify Re-Assessment Report</a>

                </div>
              </div>



            </div>
          </div>
        </div>
        @elseif(auth()->user()->hasrole('Vocational Trainer'))

        <div class="col-sm-12 col-md-3">
          <div
            class="card webview mx-auto"
            data-clickable="true"
            data-href="{{route('assessmentreport.lindex')}}"
          >
            <img
              src="images/ar.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
            <div class="card-body">
              <p
                id="ngo"
                class="card-text"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
                Verify Assessment Report
              </p>
            </div>
          </div>
        </div>
         <div class="col-sm-12 col-md-3">
          <div
            class="card webview mx-auto"
          >
            <img
              src="images/reassessment.jpg"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
            <div class="card-body ">
              <div class="dropdown" style="margin-left:90px;padding-left:20px;margin-bottom:-20px;">
                <p class=" dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  Re-Assessment
                </p>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                  <!-- <a class="dropdown-item" href="/reassessmentall1">Change for Basic</a> -->
                  <a class="dropdown-item" href="/assess/arindexcopy">Verify Re-Assessment Report</a>

                </div>
              </div>



            </div>
          </div>
        </div>
        @elseif(auth()->user()->hasrole('tevta'))

        <div class="col-sm-12 col-md-3">
          <div
            class="card webview mx-auto"
            data-clickable="true"
            data-href="{{route('assessmentreport.tindex')}}"
          >
            <img
              src="images/ar.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
            <div class="card-body">
              <p
                id="ngo"
                class="card-text"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
                Verify Assessment Report
              </p>
            </div>
          </div>
        </div>
         <div class="col-sm-12 col-md-3">
          <div
            class="card webview mx-auto"
          >
            <img
              src="images/reassessment.jpg"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
            <div class="card-body ">
              <div class="dropdown" style="margin-left:90px;padding-left:20px;margin-bottom:-20px;">
                <p class=" dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  Re-Assessment
                </p>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                  <!-- <a class="dropdown-item" href="/reassessmentall1">Change for Basic</a> -->
                  <a class="dropdown-item" href="/assess/arindexcopy">Verify Re-Assessment Report</a>

                </div>
              </div>



            </div>
          </div>
        </div>
@endif
        @endauth
          @auth

        @if(auth()->user()->hasrole('Assessment Board'))
        <div class="col-sm-12 col-md-3">
          <div
            class="card webview mx-auto"
            data-clickable="true"
            data-href="{{url('/st')}}"
          >
            <img
              src="images/status.jpg"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
            <div class="card-body">
              <p
                id="ngo"
                class="card-text cartext"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
              View Status
              </p>
            </div>
          </div>
        </div>
        <div class="col-sm-12 col-md-3">

                                    <div class="card webview mx-auto"
data-clickable="true" data-href="/GetDpmisSOP">

                                        <img src="sop/SOP.png"
class="card-img-top cardimages mx-auto"

                                            alt="..." />

                                        <div class="card-body">

                                            <p id="ngo"
class="card-text"

                                                style="

                                                        text-align: center;

                                                        margin-top: -10px;

                                                        font-family: 'Segoe UI';

                                                        ">

                                                DPMIS SOP's

                                            </p>

                                        </div>

                                    </div>

                                </div>
        @auth
@if(auth()->user()->board == '1')
<div class="col-sm-12 col-md-3">
          <div
            class="card webview mx-auto"
            data-clickable="true"
            data-href="/dt"
          >
            <img
              src="images/status.jpg"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
            <div class="card-body">
              <p
                id="ngo"
                class="card-text cartext"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
              PWDs Data With Disabiltiy Type
              </p>
            </div>
          </div>
        </div>

@endif
        @endauth
        <div class="col-sm-12 col-md-3">
          <div
            class="card webview mx-auto"
          >
            <img
              src="images/reassessment.jpg"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
            <div class="card-body ">
              <div class="dropdown" style="margin-left:90px;padding-left:20px;margin-bottom:-20px;">
                <p class=" dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  Re-Assessment
                </p>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                  <!-- <a class="dropdown-item" href="/reassessmentall1">Change for Basic</a> -->
                  <a class="dropdown-item" href="/assess/arindexcopy">Verify Re-Assessment Report</a>

                </div>
              </div>



            </div>
          </div>
        </div>
        <div class="col-sm-12 col-md-3">
          <div
            class="card"
            data-clickable="true"
            data-href="{{route('schedule.index')}}"
          >
          <img
                  src="images/ab.png"
                  class="card-img-top cardimages mx-auto"
                  alt="..."
                />
            <div class="card-body">
              <p
                id="ngo"
                class="card-text"
                style="
                  text-align: center;
                  margin-top:0px;
                  font-family: 'Segoe UI';
                "
              >
             Type Wise-Appointment
              </p>
            </div>
          </div>
        </div>
        <div class="col-sm-12 col-md-3">
          <div
            class="card webview mx-auto"
            data-clickable="true"
            data-href="{{route('passwrdpwdindex')}}"
          >
            <img
              src="images/ar.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
            <div class="card-body">
              <p
                id="ngo"
                class="card-text"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
                PWDS Account Edit
              </p>
            </div>
          </div>
        </div>
      <div class="col-sm-12 col-md-3">
          <div
            class="card webview mx-auto"
            data-clickable="true"
            data-href="{{route('swo')}}"
          >
            <img
              src="images/services.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
            <div class="card-body">
              <p
                id="ngo"
                class="card-text"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
                Verify DRTC Application
              </p>
            </div>
          </div>
        </div>
           @endauth


@endif
         </div>

      </div>
  </body>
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
  </script>
  <script>
        $(document).ready(() => {
          $(document.body).on("click", ".card[data-clickable=true]", (e) => {
            var href = $(e.currentTarget).data("href");
            window.location = href;
          });
        });
        jQuery(document).ready(function (e) {
        function t(t) {
            e(t).bind("click", function (t) {
                t.preventDefault();
                e(this).parent().fadeOut()
            })
        }
        e(".dropdown-toggle").click(function () {
            var t = e(this).parents(".button-dropdown").children(".dropdown-menu").is(":hidden");
            e(".button-dropdown .dropdown-menu").hide();
            e(".button-dropdown .dropdown-toggle").removeClass("active");
            if (t) {
                e(this).parents(".button-dropdown").children(".dropdown-menu").toggle().parents(".button-dropdown").children(".dropdown-toggle").addClass("active")
            }
        });
        e(document).bind("click", function (t) {
            var n = e(t.target);
            if (!n.parents().hasClass("button-dropdown")) e(".button-dropdown .dropdown-menu").hide();
        });
        e(document).bind("click", function (t) {
            var n = e(t.target);
            if (!n.parents().hasClass("button-dropdown")) e(".button-dropdown .dropdown-toggle").removeClass("active");
        })
    });
      </script>

       <!-- Google tag (gtag.js) -->
       <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
       <script>
         window.dataLayer = window.dataLayer || [];
         function gtag(){dataLayer.push(arguments);}
         gtag('js', new Date());
         gtag('config', 'G-MEJMNHHFKH');
       </script>
</html>

@endsection
</x-app-layout>
