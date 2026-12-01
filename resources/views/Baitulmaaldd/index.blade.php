
<?php
 $i = 1;
?> 

<div class="container mt-4">    
<div class="card mb-4">
    <div class="card-body">
        <!-- Grid row -->
        <div class="row">
            <!-- Grid column -->
            <div  class="col-md-12">
                <h2 class="pt-3 pb-4 text-center font-bold font-up danger-text">Applicant Information</h2>
            </div>
            <!-- Grid column -->
        </div>
        <form action="/indexsearch" method="get" role="search">
            {{ csrf_field() }}
            
            <!-- <div class="input-group pb-3">
                <input type="text" class="form-control" name="q"
                    placeholder="Search residents"> <span class="input-group-btn">
                    <button type="submit" class="btn btn-primary text-dark">
                   
                        <span>SEARCH</span>
                    </button>
                </span>
            </div> -->
        </form>
        <!-- Grid row -->
        <div style="overflow-x:auto;">   
        <table class="table table-bordered red-border text-center">
            <thead>
                <tr style="background-color:#1B5400;color:white;">
                    <th><strong>#</strong></th>
                    <th><strong>Full Name</strong></th>
                    <th><strong>CNIC</strong></th>
                    <th><strong>Category</strong></th>
                 
                    <!-- <th><strong>Disable</strong></th> -->
                   
                    <th><strong>Action</strong></th>
                </tr>
            </thead>


<tbody>

@forelse($regform as $regforms)
@if(auth()->user()->id == $regforms->user_id)
<tr>
        
        <th>{{$i}}</th>
 
        <td>{{$regforms->applicantname}}
       
        </td>
  
        <td>{{$regforms->cnic}}</td>
    
            @foreach($category as $categ)
    @if($regforms->category == $categ->id)
    <td> {{$categ->name}} </td>
    @endif
    @endforeach
    
        
         
        
        <td>
       
        <div>
<a href="/showform/{{$regforms->id}}">
<button class="button" style="background-color:#1B5400;border-radius:10px; padding: 3px; color:white" >View Detail</button></a>
<!-- <a href="/editform/{{$regforms->id}}">
<button class="button" style="background-color:#4CAF50;border-radius:10px; padding: 3px;color:white">Edit</button></a> -->
<!-- <form action="/index/{{$regforms->id}}" method="post">
 @method('delete')
 @csrf

 <input name="_method" type="hidden" value="DELETE">
      <button type="submit" class="btn btn-xs btn-danger btn-flat show_confirm" data-toggle="tooltip" title="Delete" style="background-color:#f44336;border-radius:10px;padding: 3px; color:white; margin-top:5px">Delete</button>

 </form> -->
         
            </div>
        </td>
         <?php $i++; ?>
    </tr>

    @endif
    
    @empty

<li>No data found</li>
@endforelse

                        </tbody>

                    </table>
                 

                    </div>    
                </div>
            </div>
   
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

</p> 

