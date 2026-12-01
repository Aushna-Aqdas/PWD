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



<div class="container mt-4">
<div class="card mb-4">
    <div class="card-body">
        <!-- Grid row -->
        <div class="row">
            <!-- Grid column -->
            <div  class="col-md-12">
                <h2 class="pt-3 pb-4 text-center font-bold font-up danger-text">Applicants Information</h2>
            </div>
            <!-- Grid column -->
        </div>

        <form action="{{ route('enable.storeswddata') }}" method="post" enctype='multipart/form-data'>
            @csrf

          {{-- <input type="hidden" class="form-control" name="ip" id="ip" value='{{$ip->query}}'> --}}
                    <input type="hidden" class="form-control" name="latitude" id="latitude">
                    <input type="hidden" class="form-control" name="longitude" id="longitude">
                    {{-- <input type="hidden" class="form-control" name="city" id="city" value='{{$ip->city}}'> --}}

       @foreach($pwd as $pwd)
        <div class="row">
               <!------------->
            <table class="table table-bordered red-border text-center">
                    <thead>

                    <input type="hidden" name="user_id" id="user_id" value="{{Auth::user()->id}}">
                    <input type="hidden" name="d_id" id="d_id" value="{{$pwd->d_id}}" >
                    <input type="hidden" name="pwd_id" id="pwd_id" value="{{$pwd->id}}" >
                    </tr>

                    <tr style="background-color:#6286C2">
                         <th style="text-align:left;color:white;">Applicant Information</th>
                         <th style="text-align:left;color:white;">Details</th>
                    </tr>
                    @if(!empty($pwdpinfo))
                             <tr>
                                  <th style="text-align: left;">Profile Image</th>
                                  <td><img src="https://dpmis.punjab.gov.pk/uploads/profileimg/{{$pwd->image}}" alt="Image {{$pwd->image}}" style="max-width:100px;" /></td>
                                  <!-- <th style="text-align: left;">{{$pwd->image}}</th> -->
                             </tr>

                             @else
                             <tr>
                                  <th style="text-align: left;">Profile Image</th>
                                  <!-- <a id="image" alt="" href="{{asset('uploads/profileimage/'.$pwd->image)}}" target="_blank" rel="noopener noreferrer">{{$pwd->image}}</a>  -->
                                  <td><img src="{{asset('uploads/profileimg/'.$pwd->image)}}" alt="Image {{$pwd->image}}" style="max-width:100px;" /></td>
                                  <!-- <th style="text-align: left;">{{$pwd->image}}</th> -->
                             </tr>

                             @endif

                    <!-- <tr>
                         <th style="text-align: left;">Profile Image</th>
                         <td><img src="https://dpmis.punjab.gov.pk/uploads/profileimg/{{$pwd->image}}"alt="Image {{$pwd->image}}" style="max-width:100px;" /></td>  -->
                         <!-- <th style="text-align: left;">{{$pwd->image}}</th> -->
                    <!-- </tr> -->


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
                   <th style="text-align: left;">{{$pwd->age}}</th>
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
                        <th style="text-align: left;">Email</th>
                        <th style="text-align: left;">{{$pwd->email}}</th>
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
                         @foreach ($district as $key => $value)
                         @if($pwd->district == $value->id)
                         <th style="text-align: left;">{{$value->dis_name}}</th>
                         @endif
                        @endforeach
                    </tr>

                    <tr>
                        <th style="text-align: left;">Tehsil</th>
                        @foreach ($tehsil as $key => $value)
                        @if($pwd->tehsil == $value->id)
                        <th style="text-align: left;">{{$value->tehsil_name}}</th>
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


                        @foreach ($productpwd as $prod)

                   <tr>
                    <th style="text-align: left;">Postal Code</th>
                    <th style="text-align: left;">{{$prod->postalcode}}</th>
               </tr>

               <tr>
                <th style="text-align: left;">Applicant Occupation</th>
                <th style="text-align: left;">{{$prod->occupation}}</th>
           </tr>
           <tr>
                <th style="text-align: left;">Family Monthly Income</th>
                <th style="text-align: left;">{{$prod->income}}</th>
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


                    <!--------------SWO verification--------------------->
                    <tr style="background-color:#6286C2">
                         <th style="text-align:left;color:white;">Verify credentials of the Applicant </th>
                         <th style="text-align:left;color:white;"></th>
                        </tr>

                        <tr>
                         <th style="text-align: left;">a. Is he/she is a Persons with Disability?</th>

                         <th style="text-align: left;">  <label><input type="checkbox" name="a" value="Yes">Yes </label>
                         <label><input type="checkbox" name="a" value="No">No </label></th>
                    </tr>
                    <tr>
                         <th style="text-align: left;">b. Is the Address verified through location?</th>
                         <th style="text-align: left;"><label><input type="checkbox" name="b" value="Yes">Yes
                         <input type="checkbox" name="b" value="No">No</label></th>
                    </tr>
                    <tr>
                         <th style="text-align: left;">c. Does the type of disability mentioned in the application match with disability on ground?</th>
                         <th style="text-align: left;"><label><input type="checkbox" name="c" value="Yes">Yes
                         <input type="checkbox" name="c" value="No">No</label>
                        </th>

                    </tr>
                    <tr>
                         <th style="text-align: left;">d. Is the need of Assistive Device given in the appication form is verified? </th>
                         <th style="text-align: left;"><label><input type="checkbox" name="d" value="Yes ">Yes
                         <input type="checkbox" name="d" value="No"> No</label></th>
                    </tr>
                    <tr>
                         <th style="text-align: left;">e. Is the Disability Registration No./PCRDP No. given in the application is verified?</th>
                         <th style="text-align: left;"><label><input type="checkbox" name="e" value="Yes"> Yes
                       <input type="checkbox" name="e" value="No"> No</label></th>
                    </tr>

                    <tr>
                         <th style="text-align: left;">Verified By:SW Officer Name</th>
                         <th style="text-align: left;"> <input type="text" class="form-control" name="swoname" id="swoname" value=""></th>

                    </tr>
                    <!-- <tr>
                         <th style="text-align: left;">Select Option to Verify or Unverify</th>
                         <th style="text-align: left;"> <input type="text" onchange="yesnoCheck(this);" class="form-control" name="swocomments" id="swocomments" value=""></th>

                    </tr> -->
                    <!-------MOM--------------------------------------------->
            <tr>
          <th style="text-align: left;">Select Option to Verify or Unverify</th>

        </th>
        <th>
        <div class="radio">
          <label>
            <input  onchange="yesnoCheck(this);" class="form-check-input"type="checkbox" name="swocomments" id="swocomments" value="verified">Verified
          </label>
          &nbsp;
          &nbsp;
          <label>
            <input  onchange="yesnoCheck(this);" class="form-check-input"type="checkbox" name="swocomments" id="swocomments" value="unverified">Unverified
          </label>
          &nbsp;
          &nbsp;
          <label>
            <input class="form-check-input"type="checkbox" name="swocomments" id="swocomments" value="Not Found">Not Found
          </label>
        </div>
       </th>
        </tr>

        <tr>
            <th style="text-align: left;">Remarks </th>
            <th style="text-align: left;" ><label>
                <input type="text" class="form-control" name="remarks" id="remarks" value="" placeholder="Write Remarks Here..." style="width:300px;"></label>

            </th>
       </tr>

    <tr>
           <th>
          <div class="form-holder"  id="ifYes" style="display: none;">
            <label>I have personally visited the applicant on given address,he/she is in need of Assistive Device demanded in the application.</label>
            <!-- <input type="hidden" placeholder="" id="verified" name="verified" autocomplete="off" value="{{old('verified')}}"> -->
         </div>

        </th>
        <th> <div class="form-holder" id="ifNo" style="display: none;">
            <label>I have personally visited the applicant on given address, the applicant and his/her demand is not verified.</label>
            <!-- <input type="hidden" placeholder="" id="unverified" name="unverified"autocomplete="off" value="{{old('unverified')}}">	 -->
         </div>  </th>

          </tr>


       <!-------------------------------------------------MOM changes end----------------------------->


                     <!--------------SWO verification END--------------------->

                    <tr style="background-color:#6286C2">
                         <th style="text-align:left;color:white;">Remarks after Verification by DD</th>
                         <th style="text-align:left;color:white;"></th>
                    </tr>
                    <tr  style="background-color:#a6a6a6;color:white;">
                    {{-- <input type="hidden" name="status" id="status" value="{{$prod->ddverify}}" > --}}
                         <th style="text-align: left;">Applicant Status</th>
                         <th style="text-align: left;"></th>
                    </tr>
                    <tr  style="background-color:#a6a6a6;color:white;">
                    {{-- <input type="hidden" name="product" id="comments" value="{{$prod->comments}}" > --}}
                         <th style="text-align: left;"> DD Comments</th>
                         <th style="text-align: left;"></th>
                    </tr>
               </thead>


                <!-------------------------------------------------->
    <tbody>
     </tbody>
      </table>


      @endforeach

    <button type="submit" class="btn" style="background-color:#095ff3; color:white;">Submit</button>



    </form>
    @endforeach




                </div>
            </div>


            <script>
                function yesnoCheck(that) {

     if (that.value == "verified") {



         document.getElementById("ifYes").style.display = "block";
         document.getElementById("ifNo").style.display = "none";
     } else {

       document.getElementById("swocomments").value == "";

         document.getElementById("ifYes").style.display = "none";
         document.getElementById("ifNo").style.display = "block";

     }

     }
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
  </script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    var latitudeInput = document.getElementById('latitude');
    var longitudeInput = document.getElementById('longitude');

    if ("geolocation" in navigator) {
    navigator.geolocation.getCurrentPosition(function(position) {
    var latitude = position.coords.latitude;
    var longitude = position.coords.longitude;

    // Populate the input fields with latitude and longitude
    latitudeInput.value = latitude;
    longitudeInput.value = longitude;

    // You can also send the coordinates to your Laravel route using AJAX if needed
    });
    } else {
    console.log("Geolocation is not available in this browser.");
    }
    });
    </script>

@endsection
</x-app-layout>
