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



  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Deputy Director</title>
     <link rel="stylesheet" href="https://unpkg.com/leaflet@1.8.0/dist/leaflet.css"
   integrity="sha512-hoalWLoI8r4UszCkZ5kL8vayOGVae1oxXe/2A4AO6J9+580uKHDO3JdHb7NzwwzK5xr/Fs0W40kiNHxM9vyTtQ=="
   crossorigin=""/>
    <!-- Make sure you put this AFTER Leaflet's CSS -->
 <script src="https://unpkg.com/leaflet@1.8.0/dist/leaflet.js"
   integrity="sha512-BB3hKbKWOc9Ez/TAwyWxNXeoV9c1v6FIeYiBieIWkpLjauysF18NzgR1MBNBXf8/KABdlkX68nAhlwcDFLGPCQ=="
   crossorigin=""></script>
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
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" >

    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.3/css/font-awesome.min.css" rel="stylesheet">

        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap.min.css">


        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>

         <!-- Google tag (gtag.js) -->
         <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
         <script>
           window.dataLayer = window.dataLayer || [];
           function gtag(){dataLayer.push(arguments);}
           gtag('js', new Date());
           gtag('config', 'G-MEJMNHHFKH');
         </script>


    <style>
      #map { height:180px;


  /* width:50%; */
  }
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


  <div class="container mt-4" >
<div class="card mb-4">
    <div class= "card-body">

        <div class="row">

            <div class="col-md-12">
                <h2 class="pt-3 pb-4 text-center font-bold font-up danger-text">Vendor Information</h2>
            </div>
        </div>
       <!------------->
            <div class="row">
        <div class="col-lg-12 margin-tb">

            <div class="pull-right">
                {{-- <a class="btn btn-primary" href="{{ route('dds.index') }}"> Back</a> --}}
            </div>
        </div>
    </div>
      <!------------->
    @foreach($pwd as $pwd)

    <div class="row">
           <!------------->
        <table class="table table-bordered red-border text-center">
                <thead>

                </tr>

                <tr style="background-color:#6286C2">
                     <th style="text-align:left;color:white; width:300px;">Vendor Information</th>
                     <th style="text-align:left;color:white;">Details</th>
                </tr>

                <tr>
                     <th style="text-align: left;">Full Name</th>
                     <th style="text-align: left;">{{$pwd->focalname}}</th>
                </tr>
                <tr>
                     <th style="text-align: left;">Authorized POC Detail</th>
                     <th style="text-align: left;">{{$pwd->pocdetail}}</th>
                </tr>
                <tr>
               <th style="text-align: left;">Contact No.</th>
               <th style="text-align: left;">{{$pwd->focalcontact}}</th>
                </tr>

                <tr>
                    <th style="text-align: left;">District</th>
                    @foreach ($districts as $dist)
                    @if($pwd->district == $dist->id)
                    <th style="text-align: left;">{{$dist->dis_name}}</th>
                    @endif
                   @endforeach
               </tr>

               <tr>
                   <th style="text-align: left;">Tehsil</th>
                   @foreach ($tehsil as $teh)
                   @if($pwd->tehsil == $teh->id)
                   <th style="text-align: left;">{{$teh->tehsil_name}}</th>
                   @endif
                  @endforeach
              </tr>

              <tr>
                <th style="text-align: left;">Owner Detail</th>
                <th style="text-align: left;">{{$pwd->ownerdetail}}</th>
           </tr>

                <tr>
                     <th style="text-align: left;">Company Name</th>
                     <th style="text-align: left;">{{$pwd->company}}</th>
                </tr>
                <tr>
                     <th style="text-align: left;">Company Address</th>
                     <th style="text-align: left;">{{$pwd->companyaddress}}</th>
                </tr>


                <tr>
                     <th style="text-align: left;">Account Title</th>
                     <th style="text-align: left;">{{$pwd->accounttitle}}</th>
                </tr>
                <tr>
                     <th style="text-align: left;">Account Number</th>
                     <th style="text-align: left;">{{$pwd->accountnumber}}</th>
                </tr>
                <tr>
                     <th style="text-align: left;">IBAN Number</th>
                     <th style="text-align: left;">{{$pwd->ibannumber}}</th>
                </tr>


                <tr>
                     <th style="text-align: left;">Bank Name</th>
                     <th style="text-align: left;">{{$pwd->bankname}}</th>
                </tr>
                <tr>
                     <th style="text-align: left;">Devices</th>
                     <th style="text-align: left;">{{$pwd->devices}}</th>
                </tr>

                <tr>
                    <th style="text-align: left;">Product Price Range</th>
                    <th style="text-align: left;">{{$pwd->productprice}}</th>
               </tr>

               <tr>
                <th style="text-align: left;">Other Related Information</th>
                <th style="text-align: left;">{{$pwd->otherinfo}}</th>
           </tr>


       </thead>

  </table>

@endforeach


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
