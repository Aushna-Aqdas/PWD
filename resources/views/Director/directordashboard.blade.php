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
    <!-- <a href="javascript:;" class="block p-4 text-center bg-gray-900">
        <i class="fas fa-power-off text-red-500"></i>
      </a>
    </div>
    <div class="flex-1 h-full min-h-screen">
      <div class="bg-white p-3 py-2" >
      <div class="col-12  pt-3 pb-3 text-center"></div> </div> -->

      {{-- <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="https://unpkg.com/tailwindcss@1.9.6/dist/tailwind.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    </head>
      
      
      <div class="container"style="">

      <div class="bg-white m-3 p-3" style="">&nbsp;


      <div class="row">
<div class="col-2"></div>
          <div class="col" >

 
          <a href="{{ route('pwdboard') }}" ><img src="{!! asset('icondashboard/rform.png') !!}" alt="unnamed" class="img" style="width:45%"></a>
          <h5 style="">Registration Form</h5>

</div>
<div class="col-2"></div>
<div class="col" >
  <label> DD </label>
<a href="{{ route('appointment') }}" ><img src="{!! asset('icondashboard/pwddetail.png') !!}" alt="checklist" class="img" style="width:45%"></a>
<h5 style="">&nbsp; &nbsp; PWD'S Details</h5>
  

</div>

</div>


<div class="row">
<div class="col-2"></div>
<div class="col" >

 
<a href="{{ route('appointment') }}"><img src="{!! asset('icondashboard/appointment.png') !!}" alt="registered" class="doc" style="width:42%"></a>
<h5 style="">Appointment Form</h5>

</div>
<div class="col-2"></div>
          <div class="col" >
          
 
          <a href="{{ route('appointmentdetail') }}"> <img src="{!! asset('icondashboard/appointmentdetail.png') !!}" alt="rejected" class="img" style="width:42%;"></a>
          <h5 style="">Appointment Detail</h5>

</div>




</div>

   



      </div>
    </div>
  </div>
</div>
</div> --}}

  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Deputy Director</title>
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
        .var {
          font-size: 13px;
        }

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
        <div class="col-sm-12 col-md-3">
          <div
            class="card mx-auto"
            data-clickable="true"
            data-href="{{route('director.maindashboard')}}"
          >
            <img
              src="images/worker.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
            <div class="card-body">
              <p
                id="pwd"
                class="card-text"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
               Main Dashboard
              </p>
            </div>
          </div>
        </div>
        <div class="col-sm-12 col-md-3">
          <div
            class="card mx-auto"
            data-clickable="true"
            data-href="/we"
          >
            <img
              src="images/ab.png"
              class="card-img-top cardimages mx-auto logo3"
              alt="..."
            />
            <div class="card-body">
              <p
                id="mch"
                class="card-text"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
                View PWD Stats
              </p>
            </div>
          </div>
        </div>
        {{-- <div class="col-sm-12 col-md-3">
          <div
            class="card mx-auto"
            data-clickable="true" 
            data-href="{{route('medicalreport.mbindex')}}"
          >
            <img
              src="images/mr.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
            <div class="card-body">
              <p
                id="dua"
                class="card-text"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
                View Medical Reports
              </p>
            </div>
          </div>
        </div> --}}
        <div class="col-sm-12 col-md-3">
          <div
            class="card mx-auto"
            data-clickable="true"
            data-href="{{route('assessmentreport.dpcrdpdistrict')}}"
          >
            <img
              src="images/car.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
            <div class="card-body">
              <p
                class="card-text"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
                View Doctors Dashboard
              </p>
            </div>
          </div>
        </div>
        <div class="col-sm-12 col-md-3">
          <div
            class="card mx-auto"
            data-clickable="true"
            data-href="{{route('assessmentreport.directorstatindex')}}"
          >
            <img
              src="images/ar.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
            <div class="card-body">
              <p
                id="ngo"
                class="card-text var"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
                View Assessment Reports
              </p>
            </div>
          </div>
        </div>
        <div class="col-sm-12 col-md-3">
          <div
            class="card mx-auto"
            data-clickable="true"
            data-href="{{route('assessmentreport.directorcertiindex')}}"
          >
            <img
              src="images/vc.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
            <div class="card-body">
              <p
                class="card-text"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
                View Certificates
              </p>
            </div>
          </div>
        </div>
        <div class="col-sm-12 col-md-3">
          <div
            class="card mx-auto"
            data-clickable="true"
            data-href="/drtcdashboard"
          >
            <img
              src="images/ab.png"
              class="card-img-top cardimages mx-auto logo3"
              alt="..."
            />
            <div class="card-body">
              <p
                id="mch"
                class="card-text"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
                View DRTC Stats
              </p>
            </div>
          </div>
        </div>
       <div class="col-sm-12 col-md-3">
          <div
            class="card mx-auto"
            data-clickable="true"
            data-href="{{route('naddra.getAge')}}"
          >
            <img
              src="images/ar.png"
              class="card-img-top cardimages mx-auto"
              alt="..."
            />
            <div class="card-body">
              <p
                id="ngo"
                class="card-text var"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
             Nadra Data
              </p>
            </div>
          </div>
        </div>
       
        <div class="col-sm-12 col-md-3">
          <div
            class="card mx-auto"
            data-clickable="true"
            data-href="{{route('dmform.create')}}"
          >
          <img
              src="images/ab.png"
              class="card-img-top cardimages mx-auto logo3"
              alt="..."
            />
           
            <div class="card-body">
              <p
                id="ngo"
                class="card-text var"
                style="
                  text-align: center;
                  margin-top: -10px;
                  font-family: 'Segoe UI';
                "
              >
                View Monthly Reports
              </p>
            </div>
          </div>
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
  </script>


@endsection
</x-app-layout>

{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
        
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <x-jet-welcome />

                @section('content')
                <div class="bg-white p-3 py-5">&nbsp; 
      </div>
      <div class="bg-white m-3 p-3" style="min-height: calc(100vh - 75px);">
        <div class="container">

           
       <div class="form-row ">

        
           <div class="col-2"> 
          <a href="" ><img class="img-size" style="width: 15%" src="{!! asset('icondashboard/rform.png') !!}" alt="" ></a>
           
        </div>
        <div class="col-2">
         <a href=""> <img class="img-size" style="width: 15%" src="{!! asset('icondashboard/pwddetail.png') !!}" alt="" ></a>
         
        </div>

      </div>
      <div class="form-row">
        <div class="col" >
          <a href=""><img class="img-size" style="width: 15%" src="{!! asset('icondashboard/appointment.png') !!}" alt=""></a>
          <h5 style="">Appointment Form</h5>
        </div>
        <div class="col">
         <a href="" ><img  class="img-size" style="width: 15%" src="{!! asset('icondashboard/appointmentdetail.png') !!}" alt="visitor"></a>
         <h5 style="">Appointment Detail</h5>
        </div>
    </div>
    <p></p>

  </div>

    
      
      &nbsp;
      </div>

      

            </div>
        </div>
    </div>
    



    @endsection
</x-app-layout>
 --}}
