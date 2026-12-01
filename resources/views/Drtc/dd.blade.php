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
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('css/Bootstrap1.css')}}">
     <!-- Google tag (gtag.js) -->
     <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
     <script>
       window.dataLayer = window.dataLayer || [];
       function gtag(){dataLayer.push(arguments);}
       gtag('js', new Date());
       gtag('config', 'G-MEJMNHHFKH');
     </script>
</head>
<body>
<?php

$i = 1;

?>

<div style="background-color:#0E3E65" class="container mt-4">









<div class="card mb-4">

   <div class="card-body">

       <!-- Grid row -->

       <div class="row">

           <!-- Grid column -->

           <div class="col-md-12">

               <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">Application Received For DRTC Fund </h1>

           </div>

           <!-- Grid column -->

       </div>

       <!-- Grid row -->


       <div  class="table-responsive">
       <table class="table table-responsive table-bordered red-border text-center">

           <thead>

               <tr>

                   <th  style="color:white;background-color:#0E3E65;">#</th>

                   <th  style="color:white;background-color:#0E3E65;">Name</th>

                   <th  style="color:white;background-color:#0E3E65;">Father/Spouse Name</th>

                   <th  style="color:white;background-color:#0E3E65;">PCRDP#</th>
                   <th  style="color:white;background-color:#0E3E65;">Fit-To-Work(Yes/No)</th>
                   <th  style="color:white;background-color:#0E3E65;">Status By SWO</th>
               <th  style="color:white;background-color:#0E3E65;">Recommendation By<br> DRTC</th>
               <th  style="color:white;background-color:#0E3E65;">Suggested Amount <br>By DRTC</th>
               <th  style="color:white;background-color:#0E3E65;"></th>
               </tr>

           </thead>





<tbody>


        
    <div class="row d-flex justify-content-center">
        <div class="col-md-2">
            <label for="" class="ml-3">Total Balance:</label>

        </div>
        <div class="col-md-3 mb-5 d-flex">
            
            <input class="form-control" type="text" id="tamount" readonly  value="{{$current->currentbalance}}" >
        </div>
    </div>

<a href="/drtcverification">
<button class="button" style="background-color:seagreen;width:30%;position:right;" ><B>Minutes Of Meeting</B></button></a></td>
@forelse($pwdpinfos as $pwdpinfo)

<tr>



       <th >{{$i}}</th>

       <td>{{$pwdpinfo->firstname}} {{$pwdpinfo->lastname}}</a>
    </td>

       <td>{{$pwdpinfo->father_spouse_name}}</a></td>

       <td>{{$pwdpinfo->regnum}}</a></td>

       <td>{{$pwdpinfo->fittowork}}</a></td>
       <td>{{$pwdpinfo->status}}</a><a href="/Drtc.dd/{{$pwdpinfo->pwdpinfos_id}}">

<button class="button" style="border:0px;width:30%;" ><B><i class="fas fa-info-circle"></i></B></button></a></td>

       <td>
       <form action="/Drtc.dd/{{$pwdpinfo->id}}"method="post">
       @method('patch')
        @csrf
        <input type="hidden" name="mindate"value="{{Carbon\Carbon::now()->format('Y-m-d')}}" />
                                    <select  id = "myListf" name="status1" onchange = ""
                                           aria-describedby="" required>
                                          <option  disabled selected value>Verification Status</option>

                                          <option  value="Recommended">
                                             Recommended </option>
                                             <option  value="Rejected ">
                                             Rejected </option>



                                        </select>

<!-- <a href="/Applicationdrtc/{{$pwdpinfo->id}}/edit" ><button class="button" style="background-color:#dd451b;width:40%;" ><B>Edit</B></button></a> -->
</td>
<td>


                             <select  id = "myListf" name="remarkd" onchange = "myfunction(this);"
                                    aria-describedby="" required>
                                   <option  disabled selected value>Suggested Amount(Rs.)</option>

                                   <option  value="3000">
                                      3000 </option>
                                      <option  value="5000">
                                     5000 </option>
                                     <option  value="7000">
                                     7000</option>
                                     <option  value="8000">
                                        8000</option>
                                     <option  value="10000">
                                     10000 </option>
                                     <option  value="15000">
                                     15000</option>
                                     <option  value="20000">
                                     20000 </option>
                                     <option  value="25000">
                                     25000</option>
                                     <option  value="30000">
                                     30000 </option>
                                 </select>

<!-- <a href="/Applicationdrtc/{{$pwdpinfo->id}}/edit" ><button class="button" style="background-color:#dd451b;width:40%;" ><B>Edit</B></button></a> -->
</td>
<td>
 <button type="submitt"style="width:100%;"  class="btn btn-success"><i class="fas fa-check-circle"></i></button>

</form>
</td>
       <div>
       <?php $i++; ?>

   </tr>



   @empty



<li>No data found</li>

@endforelse

                       </tbody>



                   </table>
                   </div>
                   <script>
                    var a =  document.getElementById('tamount').value;
                    a =+ a;
                    console.log(a,typeof(a));
                    function myfunction(that){
                        if(that.value > a){
                            alert('Please Select Amount Less Than Or Equal To Total Balance');
                          that.value = '';
                          console.log(that.value);

                        }
                    }
                   </script>
                   @endsection
</x-app-layout>