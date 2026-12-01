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
    <!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Disability Data</title>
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

<link href="https://netdna.bootstrapcdn.com/bootstrap/2.3.2/css/bootstrap.min.css" rel="">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/css/datepicker.min.css" rel="stylesheet">


<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
<script src="https://netdna.bootstrapcdn.com/bootstrap/2.3.2/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/js/bootstrap-datepicker.min.js"></script>

    <style>
    
      .footerlogo {
        text-align: center;
        height: 30px;
        width: 30px;
        margin: 20px;
      }
     
     
      .box {
        direction: rtl;
        display: flex;
        justify-content: center;
}
    </style>

                
<?php
 $i = 0;
?>   
  <!--  <div class="form-group" style="margin-top:20px; padding:10px;">
   <b> Select Month & Year:</b>
<input type="text" name="date" id="date" />
</div> -->

<div class="container" style="">
<div class="card" style="width:1100px;">
    <div class="card-body" >
        <div class="row">
        <form action="" method="post">
@csrf
    

                 <div class="col-md-12">
                <h4 class="pt-2 pb-3 text-center font-bold font-up danger-text" style = "margin-left:400px;">Board Wise<br>PWDs Data with Disability Type
 
</h4></div>
</form>  <br> 



   <table id="myTable" class="table table-bordered red-border text-center"  style="">

            <thead>
       

                <tr >
               
                <th style= "text-align:center;"><strong>Sr#</strong></th>
                    <th style= "text-align:center;"><strong>Disability Types</strong></th>
                    @foreach ($date as $dat) 
                    <th style= "text-align:center; font-size:9px;"><strong >{{$dat->board}}</strong></th>
                    @endforeach
                 </tr>


               
                 </thead>
                 @while($i<count($types))
                 <tbody>
           
                 <td style = "text-align:center;"> {{$types[$i]->id}}</td> 
                
                  
                
      <td style = "text-align:left;" >{{$types[$i]->name}}</td>
      <?php 
      $j = 0; ?>
      @while($j<count($date))
      <?php
      try{
$data = DB::table('pwdpinfos')

->leftjoin('appointments', 'pwdpinfos.id', '=', 'appointments.pwdpinfos_id')
->select(DB::raw('COUNT(DISTINCT(pwdpinfos.id)) as c'))
->where('pwdpinfos.typeofd',$types[$i]->id)
->where('appointments.ddate',$date[$j]->board)
->get();
}catch (\Exception $e) {
  // Do something exceptional
  $data = 'zain';
}


  
  ?>
     @if($data=='zain')
     <td style = "text-align:center;">0</td>
     @else
       <td style = "text-align:center;"><a href="/dusd/{{$types[$i]->id}}/{{$date[$j]->board}}">{{$data[0]->c}}</a></td>
       @endif
       <?php 
       $j++;
       
       ?>
       @endwhile
       
    <?php $i++;?>
       @endwhile
       
     
 		


</tbody>
               

</table>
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
</html>

@endsection
</x-app-layout>

{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
        
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <x-jet-welcome />

                @section('content')
                <div class="bg-white p-3 py-5">&nbsp; 
      </div>
      <div class="bg-white m-3 p-3" style="min-height: calc(100vh - 75px);">
        <div class="container">

           
       <div class="form-row ">

        
           <div class="col-2"> 
          <a href="" ><img class="img-size" style="width: 15%" src="{!! asset('icondashboard/rform.png') !!}" alt="" ></a>
           
        </div>
        <div class="col-2">
         <a href=""> <img class="img-size" style="width: 15%" src="{!! asset('icondashboard/pwddetail.png') !!}" alt="" ></a>
         
        </div>

      </div>
      <div class="form-row">
        <div class="col" >
          <a href=""><img class="img-size" style="width: 15%" src="{!! asset('icondashboard/appointment.png') !!}" alt=""></a>
          <h5 style="">Appointment Form</h5>
        </div>
        <div class="col">
         <a href="" ><img  class="img-size" style="width: 15%" src="{!! asset('icondashboard/appointmentdetail.png') !!}" alt="visitor"></a>
         <h5 style="">Appointment Detail</h5>
        </div>
    </div>
    <p></p>

  </div>

    
      
      &nbsp;
      </div>

      

            </div>
        </div>
    </div>
    



    @endsection
</x-app-layout>
 --}}
 <script type="text/javascript">
        
   
        $("#date").datepicker( {
        format: "mm-yyyy",
        startView: "months", 
        minViewMode: "months"
    });
    
    
    </script>

     <!-- Google tag (gtag.js) -->
     <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
     <script>
       window.dataLayer = window.dataLayer || [];
       function gtag(){dataLayer.push(arguments);}
       gtag('js', new Date());
       gtag('config', 'G-MEJMNHHFKH');
     </script>
