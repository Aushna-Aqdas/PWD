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
  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-MEJMNHHFKH');
  </script>
</head>  

</head>

<header style="background-color:#2d3748;;  padding : 5px;" >


<nav aria-label="breadcrumb" class="main-breadcrumb">
           
<!-- <img src="{{asset('/images/logo.jpg')}}" style="width:45px;height:45px;"> -->
              
              {{-- <a href="{{ route('dashboard') }}"><button class="btn btn-outline-primary">Home</button></a> --}}
              
            
          </nav>  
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
#sidebar{
                          
                          min-width:250px;
                          ;
                          max-width:250px;
                          
                          transition:0.5s;
                          background:#1e4d72;
                          overflow: hidden;

                      }
                      
                      .sidebar .container ul{
                          list-style: none;
                          
                      
                      }
                      .sidebar .container ul li {
                          font-size: 20px;
                          font-weight:600;
                          color:white; 
                  
                          padding: 15px;   
                  
                      }
                      .sidebar .container ul li a{
                          color:white;
                          text-decoration:none;

                      }
                      
                      .sidebar .container ul li:hover{
                          background: #286899;
                      }
                      
                      #show{
                          display: none;
                      }
                      .icon{
                          position:absolute;
                          right:20px;
                          top:20px;
                      }
                      
                      #cancel{
                              display: none;
                          }
                      #dropdown a{
                          font-size: 20px;
                          font-weight: 600;
                          color:rgb(139, 134, 134);

                      }
                      
                      
                      @media screen and (max-width: 668px) {

                          .sidebar .container ul li{
                              font-size: 15px;
                              font-weight: 600;

                          }
                          #dropdown a{
                          font-size: 16px;
                          font-weight: 600;
                          color:rgb(139, 134, 134);

                      }
                      
                          #cancel{
                              display: block;
                              cursor:pointer;
                          }
                          #sidebar.show{
                          margin-left:0px;
                          }
                          #sidebar.hide{
                          margin-left:-250px;
                          }
                          #sidebar{
                           position:fixed;
                           min-height:100vh;
                          z-index:999;
                          margin-left:-250px;
                           }
                          #show{
                              display: block;
                          }
                          .dropbtn {
                          font-size: 15px !important; 
                
                            }
                          
                          
                      }
                      .dropbtn {
                background-color: ;
                color: rgb(247, 247, 247);
                font-size: 21px;
                font-weight:600;
                border: none;
                cursor: pointer;
              }
              
              .dropdown {
                position: relative;
                display: inline-block;
              }
              
              .dropdown-content {
                display: none;
                position: absolute;
                background-color: #ffffff;
                min-width: 230px;
                box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
                z-index: 1;
              }
              
              .dropdown-content a {
                color: rgb(216, 33, 33);
                padding:10px 5px;
                text-decoration: none;
                display: block;
              }
              
              .dropdown-content a:hover{
                background-color:lightgray;
              }
              
              
              .dropdown:hover .dropdown-content {
                display: block;
              }
              
              .dropdown:hover .dropbtn {
                background-color: ;
              }
              .dropbtn1 {
                background-color: ;
                color: rgb(247, 247, 247);
                font-size: 21px;
                font-weight:600;
                border: none;
                cursor: pointer;
              }
              
              .dropdown1 {
                position: relative;
                display: inline-block;
              }
              
              .dropdown-content1 {
                display: none;
                position: absolute;
                background-color: #ffffff;
                min-width: 200px;
                box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
                z-index: 1;
              }
              
              .dropdown-content1 a {
                color: rgb(216, 33, 33);
                padding:10px 5px;
                text-decoration: none;
                display: block;
              }
              
              .dropdown-content1 a:hover{
                background-color:lightgray;
              }
              
              
              .dropdown1:hover .dropdown-content1 {
                display: block;
              }
              
              .dropdown1:hover .dropbtn {
                background-color: ;
              }
              .section{
                width:100vw;

                display: flex !important;
                flex-direction: row !important;
              }

</style>
<!-- <button> registration css -->
</header>
<?php

 $i = 1;

?> 


<section class="section" style="min-height:100vh;">



<div class="sidebar" id="sidebar">
                          
    <div class="container">
        <div class="icon" >
            <div class="row1 text-white" id="cancel" type="button" >&#10006;</div>
            
        </div>
        <ul>
            <br>
            <br>
            <li><a href="/status" class="text-left">PWD Tracking</a></li>
            @if ($nasheman == 1)
              
            
            <li><a href="/nashemantracking"  class="text-left">Nasheman</a></li>@endif
            
            
            @foreach ($pwdpinfo_id as $pwdpid)
                
            
            @if($reg != null)
            <li>
                
              <div class="dropdown" style="width:210px;">
                <button class="dropbtn p-0 ml-n2">Update Information<i class="fa fa-caret-down ml-1 "></i></button>
                <div class="dropdown-content">
                <a class="" style="color:gray" href="/userUpdate/{{$pwdpid->id}}">Peronal Information</a>
                <a class="" style="color:gray" href="/educationupdate/{{$pwdpid->id}}">Education Information </a></a>
                <a class="" style="color:gray" href="/experienceupdate/{{$pwdpid->id}}">Experience Information</a>
                @if($pwdpid->regdate < '2021-10-01')
                <a class="" style="color:gray" href="{{ route('DrtcAAccepted') }}">Medical Information</a>
                @endif
                </div>
              </div>
                    
            </li>
            @endif
            @endforeach
            
            <li>
              <a href="/requestDetails">Update Request <br> Tracking</a></li> 
              <li>
                {{-- <div class="dropdown-show" id="dropdown">
                    <a class="  dropdown-toggle text-white ml-n2" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                     DRTC Services
                      
                    </a>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                      <a class="dropdown-item" href="{{ route('drtc.certificate') }}">Application Form</a>
                      <a class="dropdown-item" href="{{ route('DrtcAAccepted') }}">Accepted Applicant</a>
                      <a class="dropdown-item" href="{{ route('DrtcARejected') }}">Rejected Applicant</a>
                    </div>
                </div> --}}
                <div class="dropdown">
                    <button class="dropbtn">DRTC Services  <i class="fa fa-caret-down ml-2 mt-1"></i></button>
                    <div class="dropdown-content">
                    <a class="" style="color:gray" href="{{ route('drtc.certificate') }}">Application Form</a>
                    <a class="" style="color:gray" href="{{ route('DrtcAAccepted') }}">Accepted Applicant</a>
                    <a class="" style="color:gray" href="{{ route('DrtcARejected') }}">Rejected Applicant</a>
                    </div>
                  </div>
            </li>    
        </ul>
    </div>
  </div>
  

<div class="container mt-4">


<div class="card mb-4">

    <div class="card-body">

        <!-- Grid row -->

        <div class="row">

            <!-- Grid column -->

            <div class="col-md-12">

                <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">PWD'S REQUEST FOR UPDATE INFORMATION</h1>

            </div>

            <!-- Grid column -->

        </div>

        <!-- Grid row -->

            

        <table id="myTable" class="table table-bordered red-border text-center">

            <thead>

                <tr>

                    <th><strong>#</strong></th>

                    <th><strong>Request Name</strong></th>
                    
                    <th><strong>Request Field Name</strong></th>

                    <th><strong>Previous Value</strong></th>

                    <th><strong>New Value</strong></th>

                    
                     <th><strong>Action</strong></th>

                </tr>

            </thead>

<tbody>


<?php $i = 1; ?>
@foreach ($reqdetails as $pwdpinfo)
    

<tr>
        
            
        
        <td>{{$i}}</td>

        <td>
             @if($pwdpinfo->field_name == 'firstname' ||$pwdpinfo->field_name == 'lastname' ||$pwdpinfo->field_name == 'cnic' ||$pwdpinfo->field_name == 'ppaddress' ||$pwdpinfo->field_name == 'dob' ||$pwdpinfo->field_name == 'image' || $pwdpinfo->field_name == 'gender' || $pwdpinfo->field_name == 'father_spouse_name' )  

             Personal
             @elseif ($pwdpinfo->field_name == 'uniname' ||$pwdpinfo->field_name == 'degreename' ||$pwdpinfo->field_name == 'majorsub' ||$pwdpinfo->field_name == 'grade' || $pwdpinfo->field_name == 'passingyear'  )
             Education
             @elseif ($pwdpinfo->field_name == 'typeofd' || $pwdpinfo->field_name == 'natureofd' ||$pwdpinfo->field_name == 'causeofd')
             Medical
             @elseif ($pwdpinfo->field_name == 'companyname' ||$pwdpinfo->field_name == 'designation' ||$pwdpinfo->field_name == 'jobfrom' ||$pwdpinfo->field_name == 'jobto' ||$pwdpinfo->field_name == 'jobtype' )
             Experience
             @endif
        </td>

        <td>
          {{$pwdpinfo->field_name}}

        </td>
        
        
        
        <td>
             @foreach($pwdpinfo as $item => $pwd)
                @if ($item == $pwdpinfo->field_name)
                    @if($item == 'district')
                    <?php
                     $district = App\Models\Districtofd::where('id', $pwd)->get();
                     echo $district[0]['name'];
                     ?>
                    @elseif ($item == 'tehsil')
                    <?php
                    $tehsil = App\Models\Tehsil::where('id', $pwd)->get();
                    echo $tehsil[0]['name'];
                    ?>
                    @elseif ($item == 'typeofd')
                    <?php
                    $typeofd = App\Models\Typeofd::where('id', $pwd)->get();
                    echo $typeofd[0]['name']
                    ?>
                    @elseif ($item == 'causeofd')
                    <?php
                    $causeofd = App\Models\Typeofd::where('id', $pwd)->get();
                    echo $causeofd[0]['name']
                    ?>
                    @elseif ($item == 'province')
                    <?php
                    $province = App\Models\Province::where('id', $pwd)->get();
                    echo $province[0]['name']
                    ?>
                    @elseif ($item == 'uniname')
                    <?php
                    $uniname = App\Models\Uniname::where('id', $pwd)->get();
                    echo $uniname[0]['name']
                    ?>
                    @elseif ($item == 'degreename')
                    <?php
                    $degreename = App\Models\Degreename::where('id', $pwd)->get();
                    echo $degreename[0]['name']
                    ?>
                    @elseif ($item == 'grade')
                    <?php
                    $grade = App\Models\Grade::where('id', $pwd)->get();
                    echo $grade[0]['name']
                    ?>
                    @elseif ($item == 'majorsub')
                    <?php
                    $grade = App\Models\Majorsub::where('id', $pwd)->get();
                    echo $grade[0]['name']
                    ?>
                    
                    @elseif($item == 'image')
                    <img src="{{ asset('/uploads/profileimg/'.$pwd)}}" height="200" width="200" title="Iframe Example"><br>
                    <a href="{{ asset('/uploads/profleimg/'.$pwd)}}" target="blank" style="padding-top:5%;">{{$pwd}}</a>
                    @else
                        {{$pwd}}
                    @endif
                    
                @endif
            @endforeach 
             
             
        </td>
        
        
        <td> 
          @foreach($pwdpinfo as $item => $pwd)
          @if ($item == $pwdpinfo->field_name)
              @if($item == 'district')
              <?php
               $district = App\Models\Districtofd::where('id', $pwdpinfo->field_newvalue)->get();
               echo $district[0]['name']
               ?>
              @elseif ($item == 'tehsil')
              <?php
              $tehsil = App\Models\Tehsil::where('id', $pwdpinfo->field_newvalue)->get();
              echo $tehsil[0]['name']
              ?>
              @elseif ($item == 'typeofd')
              <?php
              $typeofd = App\Models\Typeofd::where('id', $pwdpinfo->field_newvalue)->get();
              echo $typeofd[0]['name'];
              ?>
              
              @elseif ($item == 'causeofd')
              <?php
              $causeofd = App\Models\Causeofd::where('id', $pwdpinfo->field_newvalue)->get();
              echo $causeofd[0]['name'];
              ?>
              
              @elseif ($item == 'province')
              <?php
              $province = App\Models\Province::where('id', $pwdpinfo->field_newvalue)->get();
              echo $province[0]['name']
              ?>
              @elseif ($item == 'uniname')
              
              <?php
              $uniname = App\Models\Uniname::where('id', $pwdpinfo->field_newvalue)->get();
              echo $uniname[0]['name'];
              ?>
              
              
              @elseif ($item == 'degreename')
              <?php
              $degreename = App\Models\Degreename::where('id', $pwdpinfo->field_newvalue)->get();
              echo $degreename[0]['name'];
              ?>
              
              @elseif ($item == 'grade')
              <?php
              $grade = App\Models\Grade::where('id', $pwdpinfo->field_newvalue)->get();
              echo $grade[0]['name'];
              ?>
              
              @elseif ($item == 'majorsub')
              <?php
              $grade = App\Models\Majorsub::where('id', $pwdpinfo->field_newvalue)->get();
              echo $grade[0]['name'];
              ?>
              
              @elseif($item == 'companyname' || $item == 'designation' || $item == 'jobto' || $item == 'jobfrom' || $item == 'jobtype')
                  {{$pwdpinfo->field_newvalue}}
              
              @elseif ($item == 'cnic' ||$item == 'dob' ||$item == 'ppaddress' ||$item == 'lastname' ||$item == 'firstname')
              {{$pwdpinfo->field_newvalue}}
                 
              
              @elseif ($item == 'image')
              <img src="{{ asset('/uploads/temporary/'.$pwdpinfo->field_newvalue)}}" height="200" width="200" title="Iframe Example"><br>
              <a href="{{ asset('/uploads/temporary/'.$pwdpinfo->bform_attach)}}" target="blank" style="max-width:100px;  padding-top:5%;">{{$pwdpinfo->field_newvalue}}</a>
              <img src="{{ asset('/uploads/temporary/'.$pwdpinfo->cnicf_attach)}}" height="200" width="200" title="Iframe Example"><br>
              <a href="{{ asset('/uploads/temporary/'.$pwdpinfo->bform_attach)}}" target="blank" style="max-width:100px;  padding-top:5%;">{{$pwdpinfo->field_newvalue}}</a>

              @else
                  {{$pwdpinfo->field_newvalue}}
              @endif
              
          @endif
      @endforeach
    </td>
        
        
        
        {{-- @if ($appointment->appointments_id == $appointment->id) --}}
       
      
        
    
     <td>@if (is_null($pwdpinfo->approval))
      <div>
        <strong>Pending</strong>
      </div>
      @elseif ($pwdpinfo->approval == '0')
      <i style="font-size:20px;" class="fa fa-close"></i>
              @else
          <input disabled checked type="checkbox">
      @endif
      
      

      </td>
        
        </td>
</tr>
{{$i++}}
@endforeach
       
        

         

    

    

    

                        </tbody>



                    </table>

                    

                </div>

            </div>
</div>
</section>
{{-- script for pagination --}}
<script>
    $(document).ready(function(){
        $('#myTable').dataTable();
    });
    </script>
    {{-- End script for pagination --}}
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
@endsection
            </div>
          
        </div>
    </div>
    



</x-app-layout>