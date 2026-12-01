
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
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>

<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>

<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'><link rel="stylesheet" href="{{asset('css/Bootstrap1.css')}}">
 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>
</head>
<style>
th {
  text-align:left;
}

.middle {
  text-align:center;
}
</style>
<!-- <header style="background-color:#25b45b;  padding : 5px;" >


<div  class="d-flex flex-row justify-content-between flex-wrap"style=""><img class="d-flex"
                  src=
                  "/icons/logo.png"
                  alt=""  />
                  <div class="px-1 py-1 " style="padding-right:2px">

                  <a  href="{{('dashboard') }}"><i class="fa fa-Home fa-3x"style="px=2 font-size:15px;color:green"></i></a>
 </div>
</header> -->
<!-- <div class="form-row">
<div class="form-col">
<a  href="{{('index') }}"><button  type="submit" value=" New register" class="btn-btn-primary btn-lg">New register</button> </a>
      </div>


      </div> -->




<div style="background-color:#0E3E65" class="container mt-4">









<div class="card mb-4">

    <div class="card-body">

        <!-- Grid row -->

        <div class="row">

            <!-- Grid column -->

            <div class="col-md-12">

                <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">Basic Information Of Direct Deposit</h1>

            </div>

            <!-- Grid column -->

        </div>

        <!-- Grid row -->


        <div  class="table-responsive">
        <table class="table  table-bordered red-border text-center">

            <thead>

                <tr>

                    <th  style="color:black;background-color:#ebb434;width:20px;"><strong>#</strong></th>
                    <th  style="color:black;background-color:#ebb434;width:30%"><strong>instrument / Memo No</strong></th>
                    <th  style="color:black;background-color:#ebb434;width:30%"><strong>Ammount</strong></th>


                    <th  style="color:black;background-color:#ebb434;width:30%"><strong>Date</strong></th>



                <th  style="color:black;background-color:#ebb434;;width:30%"><strong>Action</strong></th>

                </tr>

            </thead>





<tbody>



    <?php $i = 1 ?>
@foreach ($directdeposit as $item)


<tr>



        <th >{{$i}}</th>
        <td > {{$item->instrumentORmemo}}</td>
        <td >{{$item->ammount}}</td>
        <td >{{$item->date}}</td>
        <td style="">
            <div id="div">
                <style>
                    #div{
                        display: flex;
                        flex-direction:row;
                        width:100%;
                    }
                    @media screen and (max-width:800px){
                        #div{
                            flex-direction: column;
                        }
                        .button{
                            margin-top:5px;
                        }
                    }
                </style>
            <a href="/directdepostviewdetail/{{$item->id}}">

                <button class="button" style="background-color:#6cc3d5;width:120px;" ><B>View_Details</B></button></a>
                <a href="/directdpositedit/{{$item->id}}" ><button class="button ml-md-2" style="background-color:#dd451b;width:100px; " ><B>EDIT</B></button></a>
            </div>
                    </td>


<div>

    </tr>
    <?php $i++ ?>
    @endforeach



                        </tbody>



                    </table>



                    </div>
                    @endsection
</x-app-layout>
