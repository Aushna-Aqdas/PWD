<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('')}}
        </h2>
        
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <x-jet-welcome />
                @section('content')
 <head>

<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>

<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>

<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'><link rel="stylesheet" href="/css/style1.css">
{{-- Links for pagination --}}
<link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap.min.css" rel="stylesheet">   
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.2/css/jquery.dataTables.min.css">
<script type="text/javascript" src="https://cdn.datatables.net/1.10.2/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>
{{-- End Links for pagination --}}

</head>

<!-- registration <button> css -->
<style>
.button {
  border: none;
  color: white;
  padding: 5px 10px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 14px;
  margin: 2px 1.5px;
  transition-duration: 0.4s;
  cursor: pointer;
}

.button1 {
  background-color: white; 
  color: black; 
  border: 2px solid #4CAF50;
  border-radius: 6px;
}

.button1:hover {
  background-color: #4CAF50;
  color: white;
  border-radius: 6px;
}


</style>
<!-- <button> registration css -->
</header>



<?php

 $i = 1;

?> 

<div class="container mt-4">


<div class="card mb-4">

    <div class="card-body">

        <!-- Grid row -->

        <div class="row">

            <!-- Grid column -->

            <div class="col-md-12">

                <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">Medical Reports For PAC</h1>

            </div>

            <!-- Grid column -->

        </div>

        <!-- Grid row -->

            

        <table  id="myTable" class="table table-bordered red-border text-center">

            <thead>

                <tr style="background-color:#2d3748;">
    
                <th style="color:white;"><strong>#</strong></th>
                    <th style="color:white;"><strong>Image</strong></th>
                    <th style="color:white;"><strong>Name</strong></th>
                    <th style="color:white;"><strong>CNIC</strong></th>
                    <th style="color:white;"><strong>Type od Disability</strong></th>
                    <th style="color:white;"><strong>Board</strong></th>  
                    <th style="color:white;"><strong> Suggested Cause</strong></th>  
                     <th style="color:white;"><strong>Action</strong></th>

                </tr>

            </thead>

<tbody>

@forelse($docprofiles as $docprofile)

<tr>

 <th>{{$i}}</th>
 <td><img src="{{asset('/uploads/profileimg/'.$docprofile->image)}}" alt="Image {{$docprofile->image}}" style="max-width:100px;" /></a></td>
        <td>{{$docprofile->firstname}} {{$docprofile->lastname}}</td>
        <td>{{$docprofile->cnic}}</td>
        
<td> 
    @foreach ($types as $type)
    @if($docprofile->typeofd == $type->id)
    <br><strong>Type of Disability:</strong>
    {{$type->name}}
     @endif
     @endforeach

      @foreach ($natures as $nature)
      @if($docprofile->natureofd == $nature->id)
      <br><strong>Nature of Disability:</strong>
      {{$nature->name}}
       @endif
       @endforeach 
        </td>
       
     <td> @foreach ($boards as $board)
        @if($docprofile->board_id == $board->id)
        {{$board->name}}
         @endif
         @endforeach </td> 
         
         <td>{{$docprofile->suggestcause}}</td>
         
         
         <td>

        <div>
            @if ($docprofile->pac_approval == 1)
                <button class="button" style="background-color:#1d7403; border-radius: 10px" >Solved</button>
            @else
            <a href="{{route('editpacmr',$docprofile->id)}}">
                <button class="button" style="background-color:#008CBA; border-radius: 10px" >Edit</button>
            </a>
            <br>
                <button class="button" style="background-color:#00ba9e; border-radius: 10px" data-toggle="modal" data-target="#exampleModal">
                    Refer
                </button>
                <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"    aria-hidden="true">
                    <div class="modal-dialog" role="document">
                    <div class="modal-content" style="background: rgb(243, 243, 243);">
                        <div class="modal-header">
                        <h3 class="modal-title" id="exampleModalLabel">Referred To Other PAC Members</h3 >
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        </div>
                        <form action="/referotherpac" method="post" style="margin: 2% 10%;">
                            @csrf
                            <input type="hidden" name="doc_id" value="{{$docprofile->id}}">
                            <label style="font-size: 18px;">Change Type (For review)</label>
                            <select class="form-control" name="typeofd" id="typeofd" style="padding:0px; color:black;" required>
                                <option value="">Select Type</option>
                                @foreach (App\Models\Type::all() as $key => $value)
                                    <option value="{{$value->id}}">{{$value->name}}</option>
                                @endforeach
                            </select>
                            <br>
                            <label style="font-size: 18px;">PAC Remarks (For review)</label>
                            <div style="background-color: white; border: 1px solid black;" class="col-lg-12 mb-3">
                                <input style="font-size: 18px; border:none; margin-left:-10px;" type="text"  class="form-control" id="pactyperemarks" name="pactyperemarks" autocomplete="off" value="{{$docprofile->pactyperemarks}}"  required>
                            </div>
                            <div class="col-lg-12" style="background-color: white; padding:5px; border: 1px solid black;">
                                <strong style="font-size: 16px; float:left;">Note:</strong>
                                <br>
                                <p style="font-size: 14px; float:left;">
                                    Referred to other PAC member if medical report is not relevent to your specification type.
                                </p>
                            </div>
                        <div class="modal-footer">
                        <button type="button" class="btn  btn-danger" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success">Referred</button>
                        </div>
                    </form>
                    </div>
                    </div>
                </div>
            @endif
        </div>

        </td>

         <?php $i++; ?>

    </tr>

    

    @empty



<li>No data found</li>

@endforelse

</tbody>

</table>

</div>
</div>

</p> 

<script>
    $(document).ready(function(){
        $('#myTable').dataTable();
    });
    </script>


<script type="text/javascript" src="jquery.dataTables.js"></script>
<script type="text/javascript" src="dataTables.filter.html.js"></script>
<script type="text/javascript">
$(document).ready(function() {
$('#example').dataTable( {
"columnDefs": [
{ type: "phoneNumber", targets: 0 }
]
} );
} );
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
<script type="text/javascript">
 
     $('.show_confirm').click(function(event) {
          var form =  $(this).closest("form");
          var name = $(this).data("name");
          event.preventDefault();
          swal({
              title: `Are you sure you want to delete this record?`,
              text: "If you delete this, it will be gone forever.",
              icon: "warning",
              buttons: true,
              dangerMode: true,
          })
          .then((willDelete) => {
            if (willDelete) {
              form.submit();
            }
          });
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

&nbsp;
</div>


@endsection
</div>

</div>
</div>




</x-app-layout>