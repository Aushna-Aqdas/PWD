@extends('frontside.layouts.app')
@section('style')
<style>
   @media only screen and (max-width : 700px){
      .top{

         margin-top:20% !important;
      }
      .margin-left{
         margin-left:0% !important
      }
      .px-4{

         padding-right: 0!important;

      }
      .grid {
         display: grid !important;
         grid-template-columns: 1fr 1fr  !important;
         grid-auto-rows: minmax(50px, auto);
        /*  margin-left:15px !important; */ /* grid-gap: 10px; */
         align-items:center;
      }


   }
   .col-md-3{
      padding-left: 0px !important;
   }
  #container{
     width:100%;
     height:50%;
   }
   .w-75{
      width:90% !important;
   }
   .fontsize{
      font-size:12px !important;
   }
   #logo{
      display:none !important;
   }
</style>

@endsection
@section('content')

<div class="container">
    <div class="" style="margin-left:17%;">
        <img class="card-image-top" width="100%" height="auto;" src="{{asset('frontside/app_advertisement.jpg')}}" alt="">
    </div>
</div>
@endsection
@section('script')
<script type="text/javascript" src="https://code.jquery.com/jquery-1.8.2.js"></script>
@endsection
