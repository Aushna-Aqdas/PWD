@extends('frontside.layouts.app')
@section('style')
    <style>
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
  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-MEJMNHHFKH');
  </script>
@endsection

