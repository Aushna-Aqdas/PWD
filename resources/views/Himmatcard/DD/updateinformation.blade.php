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
  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-MEJMNHHFKH');
  </script>
{{-- End Links for pagination --}}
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

                <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">PWD'S REQUEST FOR UPDATE INFORMATION</h1>

            </div>

            <div class="col-md-12">

                @if ($message = Session::get('Error'))
                <div class="alert alert-danger alert-block">
                    <button type="button" class="close" data-dismiss="alert"></button>
                    <strong>{{ $message }}</strong>
                </div>
                @endif
                <h4 class="text-center">When nothing to update in this list then you can change the verifier's status.</h4>
            </div>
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
                    <th><strong>Attachments</strong></th>
                    
                     <th><strong>Action</strong></th>

                </tr>

            </thead>

<tbody>


    @foreach ($pwdpinfos as $pwdpinfo)
    @if ( $pwdpinfo->field_name == 'phone' || $pwdpinfo->field_name == 'ppaddress' || $pwdpinfo->field_name == 'image')
        @else 
       
        <tr>
            <?php if(empty($pwdpinfo->approval)){
    
             ?>
            <td>{{$i}}</td>
    
            <td>
                    <?php $item = $pwdpinfo->field_name; ?>
                    @if($item == 'uniname' ||$item == 'degreename' ||$item == 'majorsub' ||$item == 'passingyear' ||$item == 'grade' || $item == 'qualification')
                    Education
                    @elseif ($item == 'companyname' ||$item == 'designation' ||$item == 'jobtype' ||$item == 'jobfrom' ||$item == 'jobto' )
                    Job Experience
                    @elseif ($item == 'causeofd' ||$item == 'typeofd' ||$item == 'natureofd' ||$item == 'fittowork' )
                    Medical
                    @else
                    Personal
                    @endif
                
            </td>
    
            <td>
                @if($pwdpinfo->field_name == 'cnic')
                    @if($pwdpinfo->cnic == null || $pwdpinfo->cnic == '')
                    CNIC/CRMS
                    @else
                    {{$pwdpinfo->field_name}}
                    @endif
                @elseif($pwdpinfo->field_name == 'certifile')
                    Bform
                @else
                {{$pwdpinfo->field_name}}
                @endif
                </td>
            
            
            
            <td>
                @foreach($pwdpinfo as $item => $pwd)
                    @if ($item == $pwdpinfo->field_name)
                        @if($item == 'district')
                        <?php
                         $district = App\Models\Districtofd::where('id', $pwd)->get();
                         echo $district[0]['name']
                         ?>
                        @elseif ($item == 'tehsil')
                        <?php
                        $tehsil = App\Models\Tehsil::where('id', $pwd)->get();
                        // echo $tehsil[0]['name']
                        if($tehsil == '[]'){
                            echo '';
                        }
                        else{
                            echo $tehsil[0]['name'];
                        }
                        ?>
                        @elseif ($item == 'typeofd')
                        <?php
                        $typeofd = App\Models\Type::where('id', $pwd)->get();
                        // echo $typeofd[0]['name']
                        if($typeofd == '[]'){
                            echo '';
                        }
                        else{
                            echo $typeofd[0]['name'];
                        }
                        ?>
                        @elseif ($item == 'causeofd')
                        <?php
                        $causeofd = App\Models\Cause::where('id', $pwd)->get();
                        // echo $causeofd[0]['name']
                        if($causeofd == '[]'){
                            echo '';
                        }
                        else{
                            echo $causeofd[0]['name'];
                        }
                        ?>
                         @elseif ($item == 'natureofd')
                         <?php
                         $natureofd = App\Models\Nature::where('id', $pwd)->get();
                        //  echo $natureofd[0]['name']
                         if($natureofd == '[]'){
                            echo '';
                        }
                        else{
                            echo $natureofd[0]['name'];
                        }
                         ?>
                        @elseif ($item == 'province')
                        <?php
                        $province = App\Models\Province::where('id', $pwd)->get();
                        echo $province[0]['name']
                        ?>
                        @elseif ($item == 'uniname')
                        <?php
                        $uniname = App\Models\Uniname::where('id', $pwd)->get();
                        
                        if($uniname == '[]'){
                            echo '';
                        }
                        else{
                            echo $uniname[0]['name'];
                        }
                            
                        ?>
                        @elseif ($item == 'degreename')
                        <?php
    
                        $degreename = App\Models\Degreename::where('id', $pwd)->get();
                        
                        if($degreename == '[]'){
                            echo '';
                        }
                        else{
                            echo $degreename[0]['name'];
                        }
                    
                        ?>
                        @elseif ($item == 'grade')
                        <?php
                        $grade = App\Models\Grade::where('id', $pwd)->get();
                        if($grade == '[]'){
                            echo '';
                        }
                        else{
                            echo $grade[0]['name'];
                        }
                        ?>
                        @elseif ($item == 'majorsub')
                        <?php
                        $grade = App\Models\Majorsub::where('id', $pwd)->get();
                        if($grade == '[]'){
                            echo '';
                        }
                        else{
                            echo $grade[0]['name'];
                        }
                        ?>
                        @elseif($item == 'image')
                        <img src="{{ asset('/uploads/profileimg/'.$pwd)}}" height="200" width="200" title="Iframe Example"><br>
                        <a href="{{ asset('/uploads/profleimg/'.$pwd)}}" target="blank" style="max-width:100px;  padding-top:5%;">{{$pwd}}</a>
                        @elseif($item == 'imagecnicf' || $item == 'imagecnicb')
                        <img src="{{ asset('uploadfiles/cnic/'.$pwd)}}" height="200" width="200" title="Not exist" /><br>
                        <a href="{{ asset('uploadfiles/cnic/'.$pwd)}}" target="blank" style="max-width:100px;  padding-top:5%;">{{$pwd}}</a>
    
                        @elseif($item == 'certifile')
                        <img src="{{ asset('uploadfiles/bform/'.$pwd)}}" height="200" width="200" title="Not exist" /><br>
                        <a href="{{ asset('uploadfiles/bform/'.$pwd)}}" target="blank" style="max-width:100px;  padding-top:5%;">{{$pwd}}</a>
                        @elseif($item == 'cnic')
                            
                            @if($pwdpinfo->cnic == null || $pwdpinfo->cnic == '')
                                {{$pwdpinfo->crms}}
                            @else
                            {{$pwd}}
                            @endif
                        @else
                            {{$pwd}}
                        @endif
                        
                    @endif
                @endforeach
                {{-- @foreach ($pwd as $pw)
                    @foreach ($pw as $p => $item)
                        @if($p == $pwdpinfo->field_name)
                            {{$item}}
                        @endif
                    @endforeach
                @endforeach --}}
                
            </td>
            
            <td> 
                {{-- {{$pwdpinfo->field_newvalue}} --}}
                @foreach($pwdpinfo as $item => $pwd)
                @if ($item == $pwdpinfo->field_name)
                    @if($item == 'district')
                    <?php
                     $district = App\Models\Districtofd::where('id', $pwdpinfo->field_newvalue)->get();
                     if($district == '[]'){

                     }
                     else{

                         echo $district[0]['name'];
                     }
                     ?>
                    @elseif ($item == 'tehsil')
                    <?php
                    $tehsil = App\Models\Tehsil::where('id', $pwdpinfo->field_newvalue)->get();
                    if($tehsil == '[]'){

                    }
                    else{
                    echo $tehsil[0]['name'];
                    }
                    ?>
                    @elseif ($item == 'typeofd')
                    <?php
                    $typeofd = App\Models\Type::where('id', $pwdpinfo->field_newvalue)->get();
                    if($typeofd == '[]'){

                    }
                    else{
                    echo $typeofd[0]['name'];
                    }
                    ?>
                    
                    @elseif ($item == 'causeofd')
                    <?php
                    $causeofd = App\Models\Cause::where('id', $pwdpinfo->field_newvalue)->get();
                    if($causeofd == '[]'){

                    }
                    else{
                    echo $causeofd[0]['name'];
                    }
                    ?>
                    @elseif ($item == 'natureofd')
                    <?php
                    $natureofd = App\Models\Nature::where('id', $pwdpinfo->field_newvalue)->get();
                    if($natureofd == '[]'){

                    }
                    else{
                    echo $natureofd[0]['name'];
                    }
                    ?>
                    
                    @elseif ($item == 'province')
                    <?php
                    $province = App\Models\Province::where('id', $pwdpinfo->field_newvalue)->get();
                    if($province == '[]'){

                    }
                    else{
                    echo $province[0]['name'];
                    }
                    ?>
                    @elseif ($item == 'uniname')
                    
                    <?php
                    $uniname = App\Models\Uniname::where('id', $pwdpinfo->field_newvalue)->get();
                    if($uniname == '[]'){

                    }
                    else{
                    echo $uniname[0]['name'];
                    }
                    ?>
                    
                    
                    @elseif ($item == 'degreename')
                    <?php
                    $degreename = App\Models\Degreename::where('id', $pwdpinfo->field_newvalue)->get();
                    if($degreename == '[]'){

                    }
                    else{
                    echo $degreename[0]['name'];
                    }
                    ?>
                    
                    @elseif ($item == 'grade')
                    <?php
                    $grade = App\Models\Grade::where('id', $pwdpinfo->field_newvalue)->get();
                    if($grade == '[]'){

                    }
                    else{
                    echo $grade[0]['name'];
                    }
                    ?>
                    
                    @elseif ($item == 'majorsub')
                    <?php
                    $grade = App\Models\Majorsub::where('id', $pwdpinfo->field_newvalue)->get();
                    if($grade == '[]'){

                    }
                    else{
                    echo $grade[0]['name'];
                    }
                    ?>
                    
                    @elseif($item == 'companyname' || $item == 'designation' || $item == 'jobto' || $item == 'jobfrom' || $item == 'jobtype')
                        {{$pwdpinfo->field_newvalue}}
                    
                    @elseif ($item == 'cnic' ||$item == 'dob' ||$item == 'ppaddress' ||$item == 'lastname' ||$item == 'firstname')
                    {{$pwdpinfo->field_newvalue}}
                       
                    
                    @elseif ($item == 'image')
                    <img src="{{ asset('/uploads/temporary/'.$pwdpinfo->field_newvalue)}}" height="200" width="200" title="Not exist" /><br>
                    <a href="{{ asset('/uploads/temporary/'.$pwdpinfo->field_newvalue)}}" target="blank" style="max-width:100px;  padding-top:5%;">{{$pwdpinfo->field_newvalue}}</a>
                    @elseif ($item == 'imagecnicf' || $item == 'imagecnicb')
                    <img src="{{ asset('/uploads/temporary/'.$pwdpinfo->field_newvalue)}}" height="200" width="200" title="Not exist" /><br>
                    <a href="{{ asset('/uploads/temporary/'.$pwdpinfo->field_newvalue)}}" target="blank" style="max-width:100px;  padding-top:5%;">{{$pwdpinfo->field_newvalue}}</a>
                    @elseif($item == 'certifile')
                    <img src="{{ asset('uploads/temporary/'.$pwdpinfo->field_newvalue)}}" height="200" width="200" title="Not exist" /><br>
                    <a href="{{ asset('uploads/temporrary/'.$pwdpinfo->field_newvalue)}}" target="blank" style="max-width:100px;  padding-top:5%;">{{$pwdpinfo->field_newvalue}}</a>
                    @elseif($item == 'crms')
                        {{$pwdpinfo->field_newvalue}}
                    @else
                        {{$pwdpinfo->field_newvalue}}
                    @endif
                    
                @endif
            
                @endforeach
            </td>
            <td>
                @foreach($pwdpinfo as $item => $pwd)
                @if ($item == $pwdpinfo->field_name)
                    @if ($item == 'uniname' || $item == 'degreename' || $item == 'grade' || $item == 'majorsub' || $item == 'passingyear' || $item == 'qualification')
                    <?php
                            $extension = substr($pwdpinfo->edu_attach, strpos($pwdpinfo->edu_attach, ".") + 1);
                        
                        ?>
                        @if ($extension == 'pdf')
                        <iframe src="{{ asset('/uploads/temporary/'.$pwdpinfo->edu_attach)}}" height="200" width="200" title="Iframe Example"></iframe><br>
                        <a href="{{ asset('/uploads/temporary/'.$pwdpinfo->edu_attach)}}" target="blank" style="max-width:100px;  padding-top:5%;">{{$pwdpinfo->field_newvalue}}</a>
                        
                        @else
                        <img src="{{ asset('/uploads/temporary/'.$pwdpinfo->edu_attach)}}" height="200" width="200" title="Iframe Example"><br>
                        <a href="{{ asset('/uploads/temporary/'.$pwdpinfo->edu_attach)}}" target="blank" style="max-width:100px;  padding-top:5%;">{{$pwdpinfo->edu_attach}}</a>
                        @endif
                        
                    @elseif ($item == 'typeofd' || $item == 'causeofd' || $item ==  'natureofd' || $item == "fittowork" || $item == "regnum")
    
                    <?php
                            $extension = substr($pwdpinfo->med_attach, strpos($pwdpinfo->med_attach, ".") + 1);
                            
                        ?>
                        @if ($extension == 'pdf')
                        <iframe src="{{ asset('/uploads/temporary/'.$pwdpinfo->med_attach)}}" height="200" width="200" title="Iframe Example"></iframe><br>
                        <a href="{{ asset('/uploads/temporary/'.$pwdpinfo->med_attach)}}" target="blank" style="max-width:100px;  padding-top:5%;">{{$pwdpinfo->med_attach}}</a>
                        @else
                        <img src="{{ asset('/uploads/temporary/'.$pwdpinfo->med_attach)}}" height="200" width="200" title="Iframe Example"><br>
                        <a href="{{ asset('/uploads/temporary/'.$pwdpinfo->med_attach)}}" target="blank" style="max-width:100px;  padding-top:5%;">{{$pwdpinfo->med_attach}}</a>
                        
                        @endif
                        @elseif ($item == 'firstname' || $item == 'cnic' || $item == 'lastname' || $item == 'ppaddress' || $item == 'dob' || $item == 'image' || $item == 'father_spouse_name' || $item == 'gender' || $item == 'crms')
                    
                        
                        
                        <?php
    
                                // $extension = substr($pwdpinfo->bform_attach, strpos($pwdpinfo->bform_attach, ".") + 1);
    
                            // if($pwdpinfo->cnicf_attach == null){
                            //     $extension = substr($pwdpinfo->bform_attach, strpos($pwdpinfo->bform_attach, ".") + 1);
                            //     $extension1 = '';
                            //     $extension2 = '';
                                
                        
                            // }
                            // else {
                                
                                
                            //     $extension = '';
                            //     $extension1 = substr($pwdpinfo->cnicf_attach, strpos($pwdpinfo->cnicf_attach, ".") + 1);
                                
                            //     $extension2 = substr($pwdpinfo->cnicb_attach, strpos($pwdpinfo->cnicb_attach, ".") + 1);
                                
                            // }
                            $extension = '';
                            $extension3 = '';
                            $extension1 = '';
                            $extension2 = '';
                            if($pwdpinfo->cnicf_attach == null){
                                if($pwdpinfo->bform_attach == null){
                                    $extension1 = '';
                                $extension2 = '';
                                $extension = ''; 
                                $extension3 = substr($pwdpinfo->bcertificate, strpos($pwdpinfo->bcertificate, ".") + 1);
                                }
                                else if($pwdpinfo->bcertificate == null){
                                    $extension = substr($pwdpinfo->bform_attach, strpos($pwdpinfo->bform_attach, ".") + 1);
                                $extension1 = '';
                                $extension2 = '';
                                $extension3 = '';
                                }
                                
                                
                        
                            }
                            else if($pwdpinfo->bform_attach == null) {
                                
                                if($pwdpinfo->cnicf_attach == null){
                                    
                                $extension1 = '';
                                $extension2 = '';
                                $extension = ''; 
                                $extension3 = substr($pwdpinfo->bcertificate, strpos($pwdpinfo->bcertificate, ".") + 1);
                                }
                                else if($pwdpinfo->bcertificate == null){
                                    
                                    $extension = '';
                                    $extension3 = '';
                                    $extension1 = substr($pwdpinfo->cnicf_attach, strpos($pwdpinfo->cnicf_attach, ".") + 1);
                                    
                                    $extension2 = substr($pwdpinfo->cnicb_attach, strpos($pwdpinfo->cnicb_attach, ".") + 1);
                                }
                                
                                
                            }
                            else{
                                $extension1 = '';
                                $extension2 = '';
                                $extension = ''; 
                                $extension3 = substr($pwdpinfo->bcertificate, strpos($pwdpinfo->bcertificate, ".") + 1);
                            }
                            
                        
                        ?>
                    
                        @if($extension != '')
                        
                        @if ($extension == 'pdf')
                        
                        <iframe src="{{ asset('/uploads/temporary/'.$pwdpinfo->bform_attach)}}" height="200" width="200" title="Iframe Example"></iframe><br>
                        <a href="{{ asset('/uploads/temporary/'.$pwdpinfo->bform_attach)}}" target="blank" style="max-width:100px;  padding-top:5%;">{{$pwdpinfo->field_newvalue}}</a>
                    
                        @else
                        <img src="{{ asset('/uploads/temporary/'.$pwdpinfo->bform_attach)}}" height="200" width="200" title="Iframe Example"><br>
                        <a href="{{ asset('/uploads/temporary/'.$pwdpinfo->bform_attach)}}" target="blank" style="max-width:100px;  padding-top:5%;">{{$pwdpinfo->bform_attach}}</a>
                        
                        @endif
                        @endif
                        @if($extension3 != '')
                        @if ($extension3 == 'pdf')
                        
    
                        <iframe src="{{ asset('/uploads/temporary/'.$pwdpinfo->bcertificate)}}" height="200" width="200" title="Iframe Example"></iframe><br>
                        <a href="{{ asset('/uploads/temporary/'.$pwdpinfo->bcertificate)}}" target="blank" style="max-width:100px;  padding-top:5%;">{{$pwdpinfo->field_newvalue}}</a>
                        @else
                    
    
                        <img src="{{ asset('/uploads/temporary/'.$pwdpinfo->bcertificate)}}" height="200" width="200" title="Iframe Example"><br>
                        <a href="{{ asset('/uploads/temporary/'.$pwdpinfo->bcertificate)}}" target="blank" style="max-width:100px;  padding-top:5%;">{{$pwdpinfo->bcertificate}}</a>
                        
                        @endif
                        @endif
                        @if($extension1 != '' || $extension2 != '')
                        <p>{{$extension}}{{$extension1}}{{$extension2}}{{$extension3}}</p>
                        @if ($extension1 == 'pdf')
                        
                        <iframe src="{{ asset('/uploads/temporary/'.$pwdpinfo->cnicf_attach)}}" height="200" width="200" title="Iframe Example"></iframe><br>
                        <a href="{{ asset('/uploads/temporary/'.$pwdpinfo->cnicf_attach)}}" target="blank" style="max-width:100px;  padding-top:5%;">{{$pwdpinfo->cnicf_attach}}</a>
                        @else
                    
                        <img src="{{ asset('/uploads/temporary/'.$pwdpinfo->cnicf_attach)}}" height="200" width="200" title="Iframe Example"><br>
                        <a href="{{ asset('/uploads/temporary/'.$pwdpinfo->cnicf_attach)}}" target="blank" style="max-width:100px;  padding-top:5%;">{{$pwdpinfo->cnicf_attach}}</a>
                        
                        @endif
                        @if ($extension2 == 'pdf')
                        
                        <iframe src="{{ asset('/uploads/temporary/'.$pwdpinfo->cnicb_attach)}}" height="200" width="200" title="Iframe Example"></iframe><br>
                        <a href="{{ asset('/uploads/temporary/'.$pwdpinfo->cnicb_attach)}}" target="blank" style="max-width:100px;  padding-top:5%;">{{$pwdpinfo->cnicb_attach}}</a>
                        @else
                        
                        <img src="{{ asset('/uploads/temporary/'.$pwdpinfo->cnicb_attach)}}" height="200" width="200" title="Iframe Example"><br>
                        <a href="{{ asset('/uploads/temporary/'.$pwdpinfo->cnicb_attach)}}" target="blank" style="max-width:100px;  padding-top:5%;">{{$pwdpinfo->cnicb_attach}}</a>
                        @endif
                        @endif
                        @elseif ($item == 'companyname' || $item == 'designation' || $item == 'jobto' || $item == 'jobfrom' || $item == 'jobtype')
                        <?php
                            $extension = substr($pwdpinfo->exp_attach, strpos($pwdpinfo->exp_attach, ".") + 1);
                            
                        ?>
                        @if ($extension == 'pdf')
                        <iframe src="{{ asset('/uploads/temporary/'.$pwdpinfo->exp_attach)}}" height="200" width="200" title="Iframe Example"></iframe><br>
                        <a href="{{ asset('/uploads/temporary/'.$pwdpinfo->exp_attach)}}" target="blank" style="max-width:100px;  padding-top:5%;">{{$pwdpinfo->exp_attach}}</a>
                        @else
                    
                        <img src="{{ asset('/uploads/temporary/'.$pwdpinfo->exp_attach)}}" height="200" width="200" title="Iframe Example"><br>
                        <a href="{{ asset('/uploads/temporary/'.$pwdpinfo->exp_attach)}}" target="blank" style="max-width:100px;  padding-top:5%;">{{$pwdpinfo->exp_attach}}</a>
                        @endif
                            
                        @elseif($item == 'crms')
                            <?php
                            $extension = substr($pwdpinfo->bcertificate, strpos($pwdpinfo->bcertificate, ".") + 1);
                            
                        ?>
                        @if ($extension == 'pdf')
                        <iframe src="{{ asset('/uploads/temporary/'.$pwdpinfo->bcertificate)}}" height="200" width="200" title="Iframe Example"></iframe><br>
                        <a href="{{ asset('/uploads/temporary/'.$pwdpinfo->bcertificate)}}" target="blank" style="max-width:100px;  padding-top:5%;">{{$pwdpinfo->bcertificate}}</a>
                        @else
                    
                        <img src="{{ asset('/uploads/temporary/'.$pwdpinfo->bcertificate)}}" height="200" width="200" title="Iframe Example"><br>
                        <a href="{{ asset('/uploads/temporary/'.$pwdpinfo->bcertificate)}}" target="blank" style="max-width:100px;  padding-top:5%;">{{$pwdpinfo->bcertificate}}</a>
                        @endif 
                        
    
                    @endif
                        
                    
    
                        
                    @endif
                    @endforeach
            </td>
                
            
            
            {{-- @if ($appointment->appointments_id == $appointment->id) --}}
           
          
            
        
             <td>
            @if (is_null($pwdpinfo->approval))
            <div>
                <a class="text-white" href="/himmatcard/updateinformation/{{$pwdpinfo->id}}/1" ><button class="btn  btn-primary text-white ">Approve</button></a>
            </div>
            <div>
                <a class="text-white" href="/himmatcard/updateinformation/{{$pwdpinfo->id}}/0" > <button class="btn  btn-danger ">Disapprove</button></a>
    
            </div>
            
            @endif
            
            <?php $i++; ?>
    
            </td>
        </tr>
        <?php }?>
    @endif
        @endforeach

         

    

    

    

                        </tbody>



                    </table>
                
                
                  @if(count($pwdpinfos) == 0 )
                  <form action="/DD/verifier-status/{{$id}}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-check form-check-inline p-2">
                                <input class="form-check-input" type="radio" name="verifier_status" id="radio1" value="Verified">
                                <label class="form-check-label ml-2" for="radio1">
                                    Verified
                                </label>
                            </div>
                            <div class="form-check form-check-inline p-2 ">
                                <input class="form-check-input" type="radio" name="verifier_status" id="radio2" value="Not Verified">
                                <label class="form-check-label ml-2" for="radio2">
                                    Not Verified
                                </label>
                            </div>
                            <div class="form-check form-check-inline p-2 ">

                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                            
                        </div>
                    </form>
                    </div>
                    @endif
                        
                        
                </div>

            </div>
</p> 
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