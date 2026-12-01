<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>PWD's</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/img/icon.png" />
        <!-- Font Awesome icons (free version)-->
        <script src="https://use.fontawesome.com/releases/v5.15.1/js/all.js" crossorigin="anonymous"></script>
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css" />
        <link href="https://fonts.googleapis.com/css?family=Lato:400,700,400italic,700italic" rel="stylesheet" type="text/css" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles.css" rel="stylesheet"/>
         <!-- Google tag (gtag.js) -->
     <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
     <script>
       window.dataLayer = window.dataLayer || [];
       function gtag(){dataLayer.push(arguments);}
       gtag('js', new Date());
       gtag('config', 'G-MEJMNHHFKH');
     </script>

    </head>
    <body id="page-top">
<div class="d-flex  flex-row justify-content-center flex-wrap text-white bg-dark  " style ="   height :30px; font-size:130%;padding-bottom:30px;padding-top:10px">
    <div  class="d-flex"style="color:white">
    <div class="align-self-end">Model Children Home (MCH)</div>

      </div>
  <div class="px-1 py-1 " style="padding-right:2px">


   </div>
   </div>







        <div class="d-flex flex-row-reverse  bg-success sm:items-center  sm:pt-0"style="background-color:#fff!important ;color:#0E3E65!important;padding-right:30px">
        @if (Route::has('login'))

                @auth
                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">

                 @if(auth()->user()->hasrole('Admin'))
                 <x-jet-nav-link class="mobileheader" href="{{ route('home') }}" :active="request()->routeIs('home')" style="color:#202933; font-size: 20px; text-decoration: none">

                 <B>{{ __('Dashboard') }}</B>
                    </x-jet-nav-link>
                     @elseif(auth()->user()->hasrole('Incharge'))
                     <x-jet-nav-link href="{{ route('inchargedashboard') }}" :active="request()->routeIs('inchargedashboard')" style="color: #202933">

                     <B>{{ __('Dashboard') }}</B>
                        </x-jet-nav-link>
                     @elseif(auth()->user()->hasrole('DEO'))
                     <x-jet-nav-link href="{{ route('deodashboard') }}" :active="request()->routeIs('deodashboard')" style="color: #202933">

                     <B>{{ __('Dashboard') }}</B>
                        </x-jet-nav-link>

                     @elseif(auth()->user()->hasrole('user'))
                     <x-jet-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')" style="color:#202933">
                     <B>{{ __('Dashboard') }}</B>
                        </x-jet-nav-link>





                        @endauth
                        @else
                        <x-jet-nav-link href="{{ route('login') }}" :active="request()->routeIs('login')" style="color:#202933">
                     <B>{{ __('Login') }}</B>
                        </x-jet-nav-link>

                        @if (Route::has('register'))
                            <!-- <a href="{{ route('register') }}" class="ml-4  text-sm text-dark underline "style="color:white"><B>Register</B></a> -->
                        @endif
                    @endif
                </div>

            @endif

            </div>
            <?php

$i = 1;

?>
            <table class="table table-bordered center" style="background-color:#cef7c0;">
  <thead>
  <tr>

   @foreach($orphansm as $orphans)
    @endforeach
    <!-- <th style="background-color:#0E3E65;  padding : 5px;"colspan="1"><b style="color:#fff;">MCH for Male {{$orphans->totalm}}/8</b></th>  -->
     @foreach($orphansf as $orphans)
    @endforeach
    <!-- <th style="background-color:#0E3E65;  padding : 5px;"colspan="1"><b style="color:#fff;">MCH for Female {{$orphans->totalf}}/4</b></th>  -->
    @foreach($female as $orphans)
    @endforeach
    <!-- <th style="background-color:#0E3E65;  padding : 5px;"colspan="4"><b style="color:#fff;">Girls= {{$orphans->totalf}}</b></th> -->
    @foreach($male as $orphans)
    @endforeach
    <!-- <th style="background-color:#0E3E65;  padding : 5px;" colspan="4"><b style="color:#fff;">Boys= {{$orphans->totalm}}</b></th> -->
        </tr>
 <tr class="table-primary sticky-top">
      <th style="color:black;background-color:#ebb434; width:5px" scope="">#</th>
      <th class="text-left"style="text-align:left;color:black;background-color:#ebb434;width:5px"  scope="">Division</th>
      <th class="text-left"style="text-align:left;color:black;background-color:#ebb434;width:5px"  scope="">District</th>
      <th class="text-left"style="color:black;background-color:#ebb434;width:5px"  scope="">MCH</th>
      <th class="text-left"style="color:black;background-color:#ebb434;width:20px" scope="">Registered Residents</th>
      <th class="text-left"style="color:black;background-color:#ebb434;width:20px" scope="">pending</th>
      <th class="text-left"style="color:black;background-color:#ebb434;width:20px" scope="">Current Residents(On station)</th>
      <th class="text-left"style="color:black;background-color:#ebb434;width:20px" scope="">Residents(On Leave)</th>
      <th class="text-left"style="color:black;background-color:#ebb434;width:5px"  scope="">Daily Visits</th>
      <th class="text-left"style="color:black;background-color:#ebb434;width:20px" scope="">Monthly Visits</th>

    </tr>
  </thead>
  <tbody>
  @foreach($provinces as $province)
  @if($province->Resident>0)
  <tr style="color:#fff;background-color:#0E3E65">
  @else($province->Resident=0)
  <tr style="background-color:#fff;color:#6286C2">
  @endif

      <th style="border: solid rgb(86, 155, 211);"scope="row">{{$province->ID}}</th>
      <td style="border: solid rgb(86, 155, 211);" class="text-left" >{{$province->divisionname}}</td>
      <td style="border: solid rgb(86, 155, 211);" class="text-left" >{{$province->districtsname}}</td>
      <td style="border: solid rgb(86, 155, 211);"class="text-left"> {{$province->Model_Children_Home}} </td>
      <td style="border: solid rgb(86, 155, 211);"class="text-left">{{$province->Resi}}</td>
      <td style="border: solid rgb(86, 155, 211);"class="text-left">{{$province->pending}}</td>
      <td style="border: solid rgb(86, 155, 211);"class="text-left">{{$province->Resident}}</td>
      <td style="border: solid rgb(86, 155, 211);"class="text-left"> <a href="/orphan.vdetail/{{$province->d_admission}}/{{$province->Model_Children_Home}}">{{$province->lResident}} </a></td>
      <td style="border: solid rgb(86, 155, 211);"class="text-left">{{$province->visi}}</td>
      <td style="border: solid rgb(86, 155, 211);"class="text-left">{{$province->visia}}</td>


    </tr>
    <?php  ?>
   @endforeach
  </tbody>
</table>

<div class="row" style="background-color:white;">
        <div
          class="col-sm-0 col-md-4"
          style="text-align: center; margin-top: 40px"
        ></div>
        <div
          class="col-sm-12 col-md-4"
          style="text-align: center; margin-top: 40px"
        >
          <img style="width: 60px" src="{!! asset('assets/images/PITBLOGO.png') !!}" />
          <small><b>A project of Government of the Punjab</b></small>
          <img style="width: 40px" src="{!! asset('assets/images/swd.png') !!}" />
        </div>
        <div
          class="col-sm-0 col-md-4"
          style="text-align: center; margin-top: 40px"
        ></div>
      </div>
    </body>
    </html>