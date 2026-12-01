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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css?family=Raleway" rel="stylesheet">
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
<link rel="stylesheet" href="{{asset('css/Bootstrap1.css')}}">
<link rel='stylesheet' href='https://maxcdn.bootstrapcdn.com/font-awesome/4.6.3/css/font-awesome.min.css'>
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>

 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>
 
    <title>Document</title>
    </head>
    <style>
    body{
    background: #6286c2;
    margin-top:40px;
    border: 3px solid  #5ca58f!important;
    margin: 20px auto;
  font-size: 14px;
  font-family: Raleway;
  padding: 15px;
  width: 70% ;
  height:10%;
  min-width: 300px;
}

.ui-w-80 {
    width: 100px !important;
    height: auto;
}
.ui-w-100 {
    width:150px !important;
    height: auto;
}
.btn-default {
    border-color: rgba(24,28,33,0.1);
    background: rgba(0,0,0,0);
    color: #4E5155;
}

label.btn {
    margin-bottom: 0;
}

.btn-outline-primary {
    border-color: #26B4FF;
    background: transparent;
    color: #26B4FF;
}

.btn {
    cursor: pointer;
}

.text-light {
    color: #babbbc !important;

}

.btn-facebook {
    border-color: rgba(0,0,0,0);
    background: #3B5998;
    color: #fff;
}

.btn-instagram {
    border-color: rgba(0,0,0,0);
    background: #000;
    color: #fff;
}

.card {
    background-clip: padding-box;
    box-shadow: 0 1px 4px rgba(24,28,33,0.012);
}

.row-bordered {
    overflow: hidden;
}

.account-settings-fileinput {
    position: absolute;
    visibility: hidden;
    width: 1px;
    height: 1px;
    opacity: 0;
}
.account-settings-links .list-group-item.active {
    font-weight: bold !important;
}
html:not(.dark-style) .account-settings-links .list-group-item.active {
    background: transparent !important;
}
.account-settings-multiselect ~ .select2-container {
    width: 100% !important;
}
.light-style .account-settings-links .list-group-item {
    padding: 0.85rem 1.5rem;
    border-color: rgba(24, 28, 33, 0.03) !important;
}
.light-style .account-settings-links .list-group-item.active {
    color: #4e5155 !important;
}
.material-style .account-settings-links .list-group-item {
    padding: 0.85rem 1.5rem;
    border-color: rgba(24, 28, 33, 0.03) !important;
}
.material-style .account-settings-links .list-group-item.active {
    color: #4e5155 !important;
}
.dark-style .account-settings-links .list-group-item {
    padding: 0.85rem 1.5rem;
    border-color: rgba(255, 255, 255, 0.03) !important;
}
.dark-style .account-settings-links .list-group-item.active {
    color: #fff !important;
}
.light-style .account-settings-links .list-group-item.active {
    color: #4E5155 !important;
}
.light-style .account-settings-links .list-group-item {
    padding: 0.85rem 1.5rem;
    border-color: rgba(24,28,33,0.03) !important;
}





</style>

    <div class="tab-content">
        <div class="primary" id="Personal Information" style="background-color:  #6cc3d5">
        <h4 class="font-weight-bold py-3 mb-4">
        @foreach ($directdeposit as $sanat)


 <U> Details of Direct Deposits</U>
</h4>


<body>
<div class="container light-style flex-grow-1 container-p-y mb-4">


    <div class="form-row">

            <label class="form-label"><B>Instrument / Memo No</B></label>
            <input disabled type="text" class="form-control mb-1" value="{{$sanat->instrumentORmemo}}">
          </div>
          <div class="form-row">
            <label class="form-label"><B>Amount</B></label>
            <input disabled type="number" class="form-control"value="{{$sanat->ammount}}">
          </div>

    <div class="form-row pb-5">

            <label class="form-label"><B>date</B></label>
            <input disabled  type="text" class="form-control mb-1" value="{{$sanat->date}}">
          </div>





      @endforeach
</div>
    </div>






        </body>
        @endsection
</x-app-layout>