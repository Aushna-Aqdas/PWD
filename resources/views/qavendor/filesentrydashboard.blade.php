

 <x-app-layout>

  <x-slot name="header" >
 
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
      <title>Doctors Board</title>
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
        src="//ajax.googleapis.com/ajax/libs/jquery/2.0.3/jquery.min.js"></script>
         <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>
     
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
    <body>
      <div class="container-fluid">
        <div class="row" style="background-color: #6286c2">
          
            
                
            
           
          
          
         <!--  <div class="col-sm-12 col-md-3">
            <div
              class="card mx-auto"
              data-clickable="true"
              data-href="{{ route('doctor-profile.index') }}"
            >
              <img
              src="images/cmr.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
              />
              <div class="card-body">
                  <ul class="nav card-text">
                      <li class="button-dropdown">
                          <a href="javascript:void(0)" class="">
                            Add new Board Date
                          </a>
                          <ul class="dropdown-menu">
                          </ul>
                        </li>
                      </ul>
              </div>
            </div>
          </div> -->

          <div class="col-sm-12 col-md-3">
            <div
              class="card mx-auto"
              data-clickable="true"
              data-href="{{ route('appointment.oldfilesentry') }}"
            >
              <img
              src="images/mr.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
              />
              <div class="card-body">
                  <ul class="nav card-text">
                      <li class="button-dropdown">
                          <a href="javascript:void(0)" class="">
                            Create Medical Report
                          </a>
                          <ul class="dropdown-menu">
                          </ul>
                        </li>
                      </ul>
              </div>
            </div>
          </div>
          <div class="col-sm-12 col-md-3">
            <div
              class="card mx-auto"
            
              
            >
              <img
              src="images/lor.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
              />
              <div class="card-body">
              <ul class="nav">
                  <li class="button-dropdown">
                      <a href="javascript:void(0)" class="dropdown-toggle">
                        Old Data
                      </a>
                      <ul class="dropdown-menu">
                      <li>
                          <a href="/binfo">Board Info</a>
                        </li>
                        <li>
                          <a href="/archive">Upload old</a>
                        </li>
                        <li>
                          <a href="/alldata">Show old data</a>
                        </li>
                         <li>
                          <a href="/archive2008">Upload old data before 2008</a>
                        </li>
                        <li>
                          <a href="/alldata2008">Show old data before 2008</a>
                        </li>
                      </ul>
                    </li>
                  </ul>
              </div>
            </div>
          </div>
           <div class="col-sm-12 col-md-3">
            <div
              class="card mx-auto"
          data-clickable="true"
              data-href="{{ route('venodr.district') }}"
              
            >
              <img
              src="images/lor.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
              />
               <div class="card-body">
                  <ul class="nav card-text">
                      <li class="button-dropdown">
                          <a href="javascript:void(0)" class="">
                          ERROR Remove
                          </a>
                          <ul class="dropdown-menu">
                          </ul>
                        </li>
                      </ul>
              </div>
            </div>
          </div>
          <div class="col-sm-12 col-md-3">
            <div
              class="card mx-auto"
              data-clickable="true"
              data-href="{{ route('oldcert.index') }}"
            ><img
              src="images/vc.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
              <div class="card-body">
                  <ul class="nav card-text">
                      <li class="button-dropdown">
                          <a href="javascript:void(0)" class="">
                          Old Certificate Before 2015
                          </a>
                          <ul class="dropdown-menu">
                          </ul>
                        </li>
                      </ul>
              </div>
            </div>
          </div>
          <div class="col-sm-12 col-md-3">
            <div
              class="card mx-auto"
              data-clickable="true"
              data-href="{{ route('oldest.index') }}"
            ><img
              src="images/vc.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
              <div class="card-body">
                  <ul class="nav card-text">
                      <li class="button-dropdown">
                          <a href="javascript:void(0)" class="">
                          2008 Oldest Certificates 
                          </a>
                          <ul class="dropdown-menu">
                          </ul>
                        </li>
                      </ul>
              </div>
            </div>
          </div>
<div class="col-sm-12 col-md-3">
            <div
              class="card mx-auto"
            
              
            >
              <img
              src="images/lor.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
              />
              <div class="card-body">
              <ul class="nav">
                  <li class="button-dropdown">
                      <a href="javascript:void(0)" class="dropdown-toggle">
                        THQ 
                      </a>
                      <ul class="dropdown-menu">
                      <li>
                          <a href="/binfo">Board Info</a>
                        </li>
                        <li>
                          <a href="/archivethq">Upload old THQ</a>
                        </li>
                           <li>
                          <a href="/archivethqs">Update old THQ</a>
                        </li>
                         <li>
                          <a href="/thqcert">ENTRY THQ data</a>
                        </li>
                        
                      </ul>
                    </li>
                  </ul>
              </div>
            </div>
          </div>

          {{-- <div class="col-sm-12 col-md-3">
            <div class="card mx-auto">
              <img
              src="images/mr.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
              />
              <div class="card-body">
                <ul class="nav">
                  <li class="button-dropdown">
                      <a href="javascript:void(0)" class="dropdown-toggle">
                        Appointment
                      </a>
                      {{-- <ul class="dropdown-menu"> --}}
                        {{-- <li>
                          <a href="{{ route('appointment.aindex') }}">View Appointment</a>
                        </li> --}}
                        {{-- <li>
                          <a href="{{ route('appointment.aindex') }}">Create Medical Report</a>
                        </li> --}}
                        {{-- <li>
                          <a href="{{ route('medicalreport.mbindex') }}">Create Assessment Report</a>
                        </li> --}}
                      {{-- </ul>
                    </li>
                  </ul>
              </div>
            </div> --}} 
          </div>

        </div>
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
    
@endsection
</x-app-layout>
