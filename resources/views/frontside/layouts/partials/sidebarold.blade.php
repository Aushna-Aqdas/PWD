@php
$last_segment = 'http://127.0.0.1:8000/calendar';
//dd($last_segment);
@endphp

@if($last_segment)
<style>
    .sidbarContainer{
        
        width: 17%;
        height: 170%;
        overflow: auto;
        margin-top:20%;
        background-color:#0e3e66;
    }
  
    .sidbarContainer a{
        display:flex;
        /*justify-content:center;*/
        padding: 5px;
        text-decoration: none;
        color:white;
        
    }
    .custom-font-size{
        font-size:10px;
    }
    .sidbarContainer > a:hover {
        background-color: #fff;
        color:#0e3e66
    }
    @media (min-width: 768px) {
        .animate {
            animation-duration: 0.3s !important;
            -webkit-animation-duration: 0.3s !important;
            animation-fill-mode: both !important;
            -webkit-animation-fill-mode: both;
        }
    }
    @keyframes slideIn {
        0% {
            transform: translateY(1rem);
            opacity: 0;
        }

        100% {
            transform: translateY(3rem);
            opacity: 1;
        }

        0% {
            transform: translateY(1rem);
            opacity: 0;
        }
    }

    @-webkit-keyframes slideIn {
        0% {
            -webkit-transform: transform;
            -webkit-opacity: 0;
        }

        100% {
            -webkit-transform: translateY(0);
            -webkit-opacity: 1;
        }

        0% {
            -webkit-transform: translateY(1rem);
            -webkit-opacity: 0;
        }
    }

    .slideIn {
        -webkit-animation-name: slideIn;
        animation-name: slideIn;
    }
    ul.animate > li:hover  {
        /* color:#0e3e66; */
    }
    ul.animate > li > a{

        color:black;
        /* background-color:#0e3e66 */
    }
    ul.animate > li > a:hover{

        color:#0e3e66;
        /* background-color:#0e3e66 */
    }
    /* .text-font-size{
      font-size:14px;
    } */
    .dropdown-menu{
        padding:0 !important;
        min-width:9rem !important;
    }
    @media screen and (max-width: 700px) {
        .sidbarContainer {
            width: 100%;
            height: auto;
            position: relative;
            margin-top:0% !important;
        }
        .sidbarContainer a {float: left;}
        div.content {margin-left: 0;}
    }
    @media (min-width: 768px) and (max-width:1024px){
        .sidbarContainer {
            height:156% !important;
        }
    }
    @media screen and (max-width: 400px) {
        .sidbarContainer a {
            text-align: center;
            float: none;
        }
    }

</style>
@else
<style>
    .sidbarContainer{
        
        width: 17%;
        height: 122%;
        overflow: auto;
        margin-top:20%;
        background-color:#0e3e66;
    }
  
    .sidbarContainer a{
        display:flex;
        /*justify-content:center;*/
        padding: 5px;
        text-decoration: none;
        color:white;
        
    }
    .custom-font-size{
        font-size:10px;
    }
    .sidbarContainer > a:hover {
        background-color: #fff;
        color:#0e3e66
    }
    @media (min-width: 768px) {
        .animate {
            animation-duration: 0.3s !important;
            -webkit-animation-duration: 0.3s !important;
            animation-fill-mode: both !important;
            -webkit-animation-fill-mode: both;
        }
    }
    @keyframes slideIn {
        0% {
            transform: translateY(1rem);
            opacity: 0;
        }

        100% {
            transform: translateY(3rem);
            opacity: 1;
        }

        0% {
            transform: translateY(1rem);
            opacity: 0;
        }
    }

    @-webkit-keyframes slideIn {
        0% {
            -webkit-transform: transform;
            -webkit-opacity: 0;
        }

        100% {
            -webkit-transform: translateY(0);
            -webkit-opacity: 1;
        }

        0% {
            -webkit-transform: translateY(1rem);
            -webkit-opacity: 0;
        }
    }

    .slideIn {
        -webkit-animation-name: slideIn;
        animation-name: slideIn;
    }
    ul.animate > li:hover  {
        /* color:#0e3e66; */
    }
    ul.animate > li > a{

        color:black;
        /* background-color:#0e3e66 */
    }
    ul.animate > li > a:hover{

        color:#0e3e66;
        /* background-color:#0e3e66 */
    }
    /* .text-font-size{
      font-size:14px;
    } */
    .dropdown-menu{
        padding:0 !important;
        min-width:9rem !important;
    }
    @media screen and (max-width: 700px) {
        .sidbarContainer {
            width: 100%;
            height: auto;
            position: relative;
            margin-top:0% !important;
        }
        .sidbarContainer a {float: left;}
        div.content {margin-left: 0;}
    }
    @media (min-width: 768px) and (max-width:1024px){
        .sidbarContainer {
            height:143% !important;
        }
    }
    @media screen and (max-width: 400px) {
        .sidbarContainer a {
            text-align: center;
            float: none;
        }
    }

</style>
@endif
@if (Route::has('login'))
                
        @auth

        @if(auth()->user()->hasrole('Directorpcrdp'))
<div id="sidebar" class="sidbarContainer m-0 p-0 position-absolute">
    
  <!--   <span class="navbar-brand d-flex" href="{{url('/')}}" id="logo">
        <img class="rounded float-left mx-auto" height="20" src="{{asset('frontside/dist/img/LOGO.png')}}" id="navbar-logo">
    </span> -->
    <a class="active text-font-size text-uppercase p-3 d-flex text-justify  dropdown dropright" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Dab
        <i class="fa fa-chevron-down custom-font-size mt-1 p-1"></i>
    </a>
    <ul class="dropdown-menu animate slideIn ml-6">
        {{-- <li><a class="p-2" href="{{route('district.board.details')}}">
        District</a></li> --}}
        <li><a style="
  cursor: default;"  href="">Individual DAB</a></li>
        <li><a style="
  cursor: default;"  href="">Data after Completion (Punjab)</a></li>
        <li><a style="
  cursor: default;" href="">Data In-Process (Punjab) </a></li>
    </ul>
    <a class="active text-font-size p-3 d-flex text-justify " style="color: #20c997"  title="Coming Soon">TABs</a>
    <a style="
  cursor: default;" class="active text-font-size p-3 d-flex text-justify " href="{{route('assessmentreport.dpcrdpdistrict')}}">Doctor</a>
     <a class="active text-font-size p-3 d-flex text-justify "  style="color: #20c997"  title="Coming Soon" >Labor</a>
    <a class="active text-font-size p-3 d-flex text-justify " style="color: #20c997"  title="Coming Soon">Tevta</a>
    <a  class="active text-font-size p-3 d-flex text-justify " href="">PAC</a>
      <a class="active text-font-size p-3 d-flex text-justify " target="blank" href="/nadra">NADRA</a>
        
<div class="dropdown">
  <a class=" dropdown-toggle active text-font-size text-uppercase p-3 d-flex text-justify " href="#" role="button" data-toggle="dropdown" aria-expanded="false">
    Recommendations
  </a>

  <div class="dropdown-menu">
    <a class="p-2 dropdown-item" href="" style="color: #20c997"  title="Coming Soon">
        Training</a>
     <a class="p-2 dropdown-item" href="" style="color: #20c997"  title="Coming Soon">
        Assistive Devices</a>
        <a class="p-2 dropdown-item" href="" style="color: #20c997"  title="Coming Soon">
        Jobs</a>
  </div>
</div>




@elseif(auth()->user()->hasrole('Vocational Trainer'))

<div id="sidebar" class="sidbarContainer m-0 p-0 position-absolute">
    
  <!--   <span class="navbar-brand d-flex" href="{{url('/')}}" id="logo">
        <img class="rounded float-left mx-auto" height="20" src="{{asset('frontside/dist/img/LOGO.png')}}" id="navbar-logo">
    </span> -->
    <a class="active text-font-size text-uppercase p-3 d-flex text-justify  dropdown dropright" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Dab
        <i class="fa fa-chevron-down custom-font-size mt-1 p-1"></i>
    </a>
    <ul class="dropdown-menu animate slideIn ml-6">
        {{-- <li><a class="p-2" href="{{route('district.board.details')}}">
        District</a></li> --}}
        <li><a style="
  cursor: default;"  href="{{route('director.board.calendar')}}">Individual DAB</a></li>
        <li><a style="
  cursor: default;"  href="{{route('director.dabsdashboard')}}">Data after Completion (Punjab)</a></li>
        <li><a style="
  cursor: default;" href="{{route('we')}}">Data In-Process (Punjab) </a></li>
    </ul>
    <a class="active text-font-size p-3 d-flex text-justify " style="color: #20c997"  title="Coming Soon">TABs</a>
    <a style="
  cursor: default;" class="active text-font-size p-3 d-flex text-justify " href="{{route('assessmentreport.dpcrdpdistrict')}}">Doctor</a>
     <a class="active text-font-size p-3 d-flex text-justify "  style="color: #20c997"  title="Coming Soon" >Labor</a>
    <a class="active text-font-size p-3 d-flex text-justify " style="color: #20c997"  title="Coming Soon">Tevta</a>
    <a  class="active text-font-size p-3 d-flex text-justify " href="">PAC</a>
      <a class="active text-font-size p-3 d-flex text-justify " target="blank" href="/nadra">NADRA</a>
        
<div class="dropdown">
  <a class=" dropdown-toggle active text-font-size text-uppercase p-3 d-flex text-justify " href="#" role="button" data-toggle="dropdown" aria-expanded="false">
    Recommendations
  </a>

  <div class="dropdown-menu">
    <a class="p-2 dropdown-item" href="" style="color: #20c997"  title="Coming Soon">
        Training</a>
     <a class="p-2 dropdown-item" href="" style="color: #20c997"  title="Coming Soon">
        Assistive Devices</a>
        <a class="p-2 dropdown-item" href="" style="color: #20c997"  title="Coming Soon">
        Jobs</a>
  </div>
</div>

@endif 
         
@endauth
@endif 

        <!-- <a class="active text-font-size text-uppercase p-3 d-flex text-justify justify-content-center dropdown1 dropright" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Recommendations
        <i class="fa fa-chevron-down custom-font-size mt-1 p-1"></i>
    </a>
    <ul class="dropdown-menu animate slideIn ml-6">
    <li><a class="p-2" href="" style="color: #20c997"  title="Coming Soon">
        Training</a></li>
        <li><a style="
  cursor: default;"  href="" style="color: #20c997"  title="Coming Soon" >Assistive Devices</a></li>
        <li><a style="
  cursor: default;"  href="" style="color: #20c997"  title="Coming Soon">Jobs</a></li>
  
    </ul> -->
      <a class="active text-font-size p-3 d-flex text-justify " style="color: #20c997"  title="Coming Soon">Referral Cases</a>
      <a class="active text-font-size p-3 d-flex text-justify " target="blank" href="/verification">Verification</a>
       <a class="active text-font-size p-3 d-flex text-justify " href="">Monthly Reports</a>
 <a class="active text-font-size p-3 d-flex text-justify " style="color: #20c997"  title="Coming Soon">Missing Data</a>
 <a class="active text-font-size p-3 d-flex text-justify "  target="blank" href="/director/dabsdashboard">Absent Cases</a>
 <a class="active text-font-size p-3 d-flex text-justify " href="">Not-Disabled PWDs</a>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    $(".dropdown").on('show.bs.dropdown', function(){
         
        $('.fa-chevron-right').removeClass()
        $('.').addClass('fa-chevron-down');
    })
    $(".dropdown1").on('show.bs.dropdown', function(){
         
        $('.fa-chevron-right').removeClass()
        $('.').addClass('fa-chevron-down');
    })
</script>

 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>