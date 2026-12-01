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

     <!-- Google tag (gtag.js) -->
     <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
     <script>
       window.dataLayer = window.dataLayer || [];
       function gtag(){dataLayer.push(arguments);}
       gtag('js', new Date());
       gtag('config', 'G-MEJMNHHFKH');
     </script>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" >

    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.3/css/font-awesome.min.css" rel="stylesheet">

        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap.min.css">


        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>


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
                <h2 class="pt-3 pb-4 text-center font-bold font-up danger-text">Applicant Information</h2>
            </div>
        </div>
       <!------------->
            <div class="row">
        <div class="col-lg-12 margin-tb">

            <div class="pull-right">
                <a class="btn btn-primary" href="{{ route('dds.index') }}"> Back</a>
            </div>
        </div>
    </div>
      <!------------->
    @foreach($pwd as $pwd)
    <form action="{{ route('dds.update',$pwd->id) }}" method="post">
    	@csrf
         @method('PUT')
    <div class="row">
           <!------------->
        <table class="table table-bordered red-border text-center">
                <thead>

                {{-- <input type="hidden" name="user_id" id="user_id" value="{{$pwd->user_id}}" > --}}


                </tr>

                <tr style="background-color:#6286C2">
                     <th style="text-align:left;color:white;">Applicant Information</th>
                     <th style="text-align:left;color:white;">Details</th>
                </tr>


                @if(!empty($pwdpinfo))
                         <tr>
                              <th style="text-align: left;">Profile Image</th>
                              <td><img src="/uploads/profileimg/{{$pwd->image}}" alt="Image {{$pwd->image}}" style="max-width:100px;" /></td>
                              <!-- <th style="text-align: left;">{{$pwd->image}}</th> -->
                         </tr>

                         @else
                         <tr>
                              <th style="text-align: left;">Profile Image</th>
                              <!-- <a id="image" alt="" href="{{asset('uploads/profileimage/'.$pwd->image)}}" target="_blank" rel="noopener noreferrer">{{$pwd->image}}</a>  -->
                              <td><img src="/uploads/profileimg/{{$pwd->image}}" alt="Image {{$pwd->image}}" style="max-width:100px;" /></td>
                              <!-- <th style="text-align: left;">{{$pwd->image}}</th> -->
                         </tr>

                         @endif
                <tr>
                     <th style="text-align: left;">Registration Number</th>
                     <th style="text-align: left;">{{$pwd->mention}}</th>
                </tr>

                <tr>
                     <th style="text-align: left;">Full Name</th>
                     <th style="text-align: left;">{{$pwd->fullname}}</th>
                </tr>
                <tr>
                     <th style="text-align: left;">Date of Birth</th>
                     <th style="text-align: left;">{{$pwd->dob}}</th>
                </tr>
                <tr>
               <th style="text-align: left;">Age</th>
               <th style="text-align: left;" id="result" ></th>
                </tr>
                <tr>
                     <th style="text-align: left;">Gender</th>
                     <th style="text-align: left;">{{$pwd->gender}}</th>
                </tr>
                <tr>
                     <th style="text-align: left;">Father Name</th>
                     <th style="text-align: left;">{{$pwd->fname}}</th>
                </tr>


                <tr>
                     <th style="text-align: left;">Contact Number</th>
                     <th style="text-align: left;">{{$pwd->contact}}</th>
                </tr>
                <tr>
                     <th style="text-align: left;">Residential Address</th>
                     <th style="text-align: left;">{{$pwd->raddress}}</th>
                </tr>
                <tr>
                     <th style="text-align: left;">Permanent Address</th>
                     <th style="text-align: left;">{{$pwd->paddress}}</th>
                </tr>


                <tr>
                     <th style="text-align: left;">District</th>
                     @foreach (App\Models\Bdistrict::all() as $key => $value)
                     @if($pwd->district == $value->id)
                     <th style="text-align: left;">{{$value->name}}</th>
                     @endif
                    @endforeach
                </tr>

                <tr>
                    <th style="text-align: left;">Tehsil</th>
                    @foreach (App\Models\Tehsil::all() as $key => $value)
                    @if($pwd->tehsil == $value->id)
                    <th style="text-align: left;">{{$value->tname}}</th>
                    @endif
                   @endforeach
               </tr>

                <tr>
                     <th style="text-align: left;">CNIC/B-Form</th>
                     <th style="text-align: left;">{{$pwd->cnic}}</th>
                </tr>
                <tr>
                     <th style="text-align: left;">Disability Type</th>
                     <th style="text-align: left;">{{$pwd->dtype}}</th>
                </tr>


@foreach ($productpwd as $prod )
<input type="hidden" name="id" id="id" value="{{$prod->id}}" >

<tr>
    <th style="text-align: left;">Postal Code</th>
    <th style="text-align: left;">{{$prod->postalcode}}</th>
</tr>
                <tr>
                     <th style="text-align: left;">Product</th>
                     @foreach ($product as $key => $value)
                     @if($prod->product == $value->id)
                     <th style="text-align: left;">{{$value->name}}</th>
                     @endif
                    @endforeach
                </tr>


                <tr>
                     <th style="text-align: left;">Any additional Information</th>
                     <th style="text-align: left;">{{$prod->addition}}</th>
                </tr>
                <tr>
                     <th style="text-align: left;">If Yes, Product Comments</th>
                     <th style="text-align: left;">{{$prod->productcomments}}</th>
                </tr>
                <tr>
                     <th style="text-align: left;">Applicant Occupation</th>
                     <th style="text-align: left;">{{$prod->occupation}}</th>
                </tr>
                <tr>
                     <th style="text-align: left;">Family Monthly Income</th>
                     <th style="text-align: left;">{{$prod->income}}</th>
                </tr>

                @endforeach
           </thead>

           <!-----------------------swo questions--------------------------->
           @foreach($swd as $sw)
           <tr style="background-color:#6286C2">
                     <th style="text-align:left;color:white;">Check Points of SWO</th>
                     <th style="text-align:left;color:white;">Details</th>
                </tr>
           <tr>
                     <th style="text-align: left;">a. Is he/she is a Persons with Disability?</th>
                     <th style="text-align: left;">{{$sw->a}}</th>

                </tr>
                <tr>
                     <th style="text-align: left;">b. Is the Address verified through location?</th>
                     <th style="text-align: left;">{{$sw->b}}</th>
                </tr>
                <tr>
                     <th style="text-align: left;">c. Does the type of disability mentioned in the application match with disability on ground?</th>
                     <th style="text-align: left;">{{$sw->c}}</th>

                </tr>
                <tr>
                     <th style="text-align: left;">d. Is the need of Assistive Device given in the appication form is verified? </th>
                     <th style="text-align: left;">{{$sw->d}}</th>
                </tr>
                <tr>
                     <th style="text-align: left;">e. Is the Disability Registration No./PCRDP No. given in the application is verified?</th>
                     <th style="text-align: left;">{{$sw->e}}</th>
                </tr>

                <tr>
                     <th style="text-align: left;">SW Officer Name</th>
                     <th style="text-align: left;">{{$sw->swoname}}</th>

                </tr>
                <tr>
                   <th style="text-align: left;">SWO Status (Verified/Unverfied/Not Found)</th>
                  <th style="text-align: left;">{{$sw->swocomments}}</th>
                  </tr>

                  <tr>
                    <th style="text-align: left;">SWO Remarks</th>
                   <th style="text-align: left;">{{$sw->remarks}}</th>
                   </tr>

                @endforeach
            <!-------------------------------------------------->

  </table>
<h1>SWO Location</h1>
  <div class="col-md-12" id="map"></div>
 <br>

 <div class="col-md-4">
 </div>
  &nbsp;
      <div class="col-md-4">
    <strong> <label class = "required" for="ddverify">Select single option</label></strong>

    <div class="radio">
      <label>
        <input type="radio" name="ddverify" id="status" value="verified">Verified
      </label>
      <label>
        <input type="radio" name="ddverify" id="status" value="rejected">Rejected
      </label>
    </div>
    </div>

    <div class="col-md-12">
        <div class="form-group">
          <label class = "required" for="comments">Your Comments</label>
          <input type="text" class="form-control" id="comments" name="comments" placeholder="Your Remarks  ">
        </div>
      </div>

  <!-- <a href="/index">
<button class="button" style="background-color:#4CAF50;border-radius:10px; padding: 3px;color:white">Verify</button></a>
<a href="">
<button class="button" style="background-color:darkred;border-radius:10px; padding: 3px;color:white">Rejected</button></a> -->



<button type="submit" class="btn btn-primary">Submit</button>
</form>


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

  
<script>

   var swd =<?php print_r(json_encode($swd))  ?>;

  $.each(swd, function( index, value ){
    console.log(value.a);
var map = L.map('map').setView([value.latitude, value.longitude], 13);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
}).addTo(map);

var marker= L.marker([value.latitude, value.longitude]).addTo(map)

    // .bindPopup(value.city)
    .openPopup();


    });
</script>
<script>

         var pw = <?php print_r(json_encode($pw)) ?>;

         $.each(pw, function(index, value) {
                  console.log(value.dob);
              var userinput = value.dob;


                   var dob = new Date(userinput);


                   //calculate month difference from current date in time
                   var month_diff = Date.now() - dob.getTime();

                   //convert the calculated difference in date format
                   var age_dt = new Date(month_diff);

                   //extract year from date
                   var year = age_dt.getUTCFullYear();

                   //now calculate the age of the user
                   var age = Math.abs(year - 1970);
                   console.log(age);
                   //display the calculated age
                   return document.getElementById("result").innerHTML = +age + " years ";
              });

         </script>

@endsection
</x-app-layout>
