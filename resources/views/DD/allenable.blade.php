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

  <?php
 $i = 1;
?>


<div class="container mt-4">
<div class="card mb-4">
    <div class="card-body">
        <!-- Grid row -->
        <div class="row">
            <!-- Grid column -->
            <div  class="col-md-12">
                <h2 class="pt-3 pb-4 text-center font-bold font-up danger-text">Registered Applicants</h2>
            </div>
            <!-- Grid column -->
        </div>
        <!-- Grid row -->
           <!------------->
           <div class="row">
        <div class="col-lg-12 margin-tb">

            <div class="pull-right">
                <a class="btn btn-primary" href="/enable"> Back</a>
            </div>
        </div>
    </div>

         <!------------->
        <table class="table table-bordered red-border text-center">
            <thead>
                <tr style="background-color:#6286C2;color:white;">
                    <th>#</th>
                    <th>Full Name</th>
                    <th>CNIC</th>
                    <th>PCRDP</th>
                    <th>Product</th>
                    <th>PMT Code</th>
                    <th>Time Left</th>
                    <th>Action</th>

                </tr>
            </thead>


<tbody>

@forelse($pwd as $dds)

@if($dds->ddverify == null && $dds->swd_swoname != null)

<tr>
        <th>{{$i}}</th>

        <td>{{$dds->fullname}}</td>

        <td>{{$dds->cnic}}</td>
        <td>{{$dds->mention}}</td>

        <td>
 @foreach ($product as $key => $value)
                     @if($dds->product == $value->id)
                     {{$value->name}}
                     @endif
                    @endforeach
                </td>

          <td>
            {{$dds->pmtcode}}
          </td>
{{-- {{$dds->swodate}} --}}
@php
    $swodatePlusTwoDays = Carbon\Carbon::parse($dds->swodate)->addDays(2);
    $today = Carbon\Carbon::today();

    // echo $swodatePlusTwoDays;
@endphp

          <td>
            @if($swodatePlusTwoDays < $today)
            <p style="color:red"> TIME EXPIRED</p>
              @elseif($swodatePlusTwoDays > $today)
               <p style="color:blue"> 2 DAYS </p>
               @else
               <p>1 DAYS </p>

            @endif
          </td>

        <td>
<a href="/index/{{$dds->pwd_id}}/detail">
<button class="button" style="background-color:goldenrod;border-radius:10px; padding: 3px;color:white" >Go to Verification</button></a>




        </td>
         <?php $i++; ?>
    </tr>

@endif

    @empty

<li>No data found</li>
@endforelse

                        </tbody>

                    </table>

                </div>
            </div>


</p>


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
