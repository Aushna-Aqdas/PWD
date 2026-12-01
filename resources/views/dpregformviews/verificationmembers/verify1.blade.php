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
            <title> Board Assessment Report</title>
           
            
            {{-- code for verification radio text box --}}
           
            
            
            
            <meta charset="utf-8">
            <meta name="csrf-token" content="content">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <meta name="csrf-token" content="{{ csrf_token() }}">
            
            <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" >

             <!-- Google tag (gtag.js) -->
             <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
             <script>
               window.dataLayer = window.dataLayer || [];
               function gtag(){dataLayer.push(arguments);}
               gtag('js', new Date());
               gtag('config', 'G-MEJMNHHFKH');
             </script>
            
            
            
            </head>
            <nav aria-label="breadcrumb" class="main-breadcrumb">
                        <ol class="breadcrumb">
            
                          <li> <a href="/assessmentrepindex"><button class="btn btn-outline-primary">Back</button></a></li>
                          <li> <a href="{{ route('dashboard') }}"><button class="btn btn-outline-primary">Home</button></a></li>
            
                        </ol>
                      </nav>
            <body>
            <div class="container mt-5">
            <div class="row justify-content-center">
            <div class="col-md-8">
            <div class="card">
            <div class="card-header"style="background-color:#2d3748;">
            <h2 class="text-success text-light">Assessment Report</h2>
            </div>
            <div class="card-body">
            <form class="form-register" id="form-register" action="/assessmentrepstor/" method="post" enctype="multipart/form-data">
            @csrf
            
            <table class="table table-bordered">
              <thead>
                <tr>@foreach($pwdpinfos as $pwdpinfo)
                  <th scope="col">Full Name: </th>
                  <td>{{$pwdpinfo->firstname}} {{$pwdpinfo->lastname}}</td>
                  <th scope="col">{{$pwdpinfo->relationship}}</th>
                  <td>{{$pwdpinfo->father_spouse_name}}</td>
                </tr>
              </thead>
              <tbody>
                <tr>
            
                  <th>CNIC:</th>
                  <td>{{$pwdpinfo->cnic}}</td>
                  <th>Date of Birth:</th>
                  <td>{{$pwdpinfo->dob}}</td>
                </tr>
                <tr>
            
                  <th>Education Status:</th>
                  <td>{{$pwdpinfo->qualification}}</td>
                  <th >Permanent Address:</th>
                  <td>{{$pwdpinfo->paddress}}</td>
                </tr>
                <tr>
            
                    <th >Nature of Disability Claimed:</th>
                    <td>{{$pwdpinfo->typeofd}}</td>
                    <th >Phone no:</th>
                    <td colspan="3">{{$pwdpinfo->phone}}</td>
                  </tr>
                
            
              </tbody>
            </table>
            
            <input type="hidden" name="pwdpinfos_id" value="{{$pwdpinfo->id}}"> @endforeach
            <div class="form-group">

  <b><label for="aprovince" >Medical Board Province:</label></b>&nbsp&nbsp
            @foreach ($assessmentreports as $assessmentreport)
            @foreach ($provinces as $province)
      @if($assessmentreport->aprovince == $province->id)
      <u>{{$province->name}}</u>
       @endif
       @endforeach
            </div>
            <div class="form-group">
            <b><label for="adistrict" >Medical Board District:</label></b>&nbsp&nbsp
            @foreach ($districts as $district)
      @if($assessmentreport->adistrict == $district->id)
      <u>{{$district->name}}</u>
       @endif
       @endforeach
            </div>
            <div class="form-group">
            <b><label for="aboard" >Medical Board:</label></b>&nbsp&nbsp
            @foreach ($boards as $board)
      @if($assessmentreport->aboard == $board->id)
   <u>{{$board->name}}</u>
       @endif
       @endforeach
            </div>
            <div class="form-group">
              <b> <label for="adate" >Board Assessment Date:</label></b>&nbsp&nbsp
                                  
                                 <u> {{$assessmentreport->adate}}</u>
                                                       
            </div>
            <div class="form-group">
               <b> <label for="regnum" >Assign Registration Number:</label></b>&nbsp&nbsp
            
               <u> {{$assessmentreport->regnum}}</u>
              
            </div>
            <div class="form-group">
                <b><label for="regdep" >Name of Registration Department:</label></b>&nbsp&nbsp
            
                <u>{{$assessmentreport->regdep}}</u>
              
            </div>
            
            <h3 style="text-align:center;"> <label for="fboard">Finding of Board</label></h3>&nbsp&nbsp
        
            <div >
            
              <b><label  >Fit to Work:</label></b>&nbsp&nbsp
              <u>{{$assessmentreport->fittowork}}</u>
            </div>
            
                                            <div class="inputfield">
                                              <div class="form-group">
                    <b><label >if Fit Specify Job:</label></b>&nbsp&nbsp
            
                  <u>  {{$assessmentreport->fitjob}}</u>
                   
                                              </div>
                    <div class="form-group">
                      <b><label for="prosthesis" >Prosthesis (If any Required):</label></b>&nbsp&nbsp
                     <u> {{$assessmentreport->prosthesis}}</u>
                    </div>
                      <div class="form-group">
                       <b> <label for="dtraining" >Training (If Any Required), Nature and Duration:</label></b>&nbsp&nbsp
                       <u> {{$assessmentreport->dtraining}}</u>
                       
                    </div>
                    <div class="form-group">
                      <b><label for="equipment" >Protective Equipment (If Any) Recommended Avoid Hazard):</label></b>&nbsp&nbsp
                     <u> {{$assessmentreport->equipment}}</u>
        
                  </div>
                  <div class="form-group">
                   <b> <label for="mtreatment" >Medical Treatment (If Any) Recommended:</label></b>&nbsp&nbsp
                    <u>{{$assessmentreport->mtreatment}}</u>
                    
                </div>
                     
            
                    </div> 
            
                    </div>    
            
            
                    
            {{-- <label style='text-align: center' ><b>Verification Section</b></label>
            <div class="form-group">
              <label for="cmdhq" >Medical Superintendent, District Headquarters Hospital, Chairman of the Board :</label>
              {{$assessmentreport->cmdhq}}
              
                <div id="radio1">
                  <label for="cmdhqverified" >Verified</label>
                  {{$assessmentreport->cmdhqverified}}
                  <label for="reason" >Reason (if not Verified)</label>
                  {{$assessmentreport->reasoncmdhq}}
                </div>
              
            </div>
            <div class="form-group">
              <label for="vocationalm" >Vocational Guidance Officer/Lecturer in Applied Psychology (Member):</label>
            {{$assessmentreport->vocationalm}}
              
              <div id="radio2">
                <label for="vocationalmverified" >Verified</label>
                {{$assessmentreport->vocationalmverified}}
          <label for="reason" >Reason (if not Verified)</label>
          {{$assessmentreport->reasonvocationalm}}
                
              </div>
            </div>
            <div class="form-group">
              <label for="technicalm" >Representative of Technical Training Wing of Directorate of Manpower And Training (Mamber):</label>
            {{$assessmentreport->technicalm}}
             
              <div id="radio3">
                <label for="technicalmverified" >Verified</label>
                {{$assessmentreport->technicalmverified}}
<label for="reason" >Reason (if not Verified)</label>
               {{$assessmentreport->reasontechnicalm}}

              </div>
            </div>
            <div class="form-group">
              <label for="swofficer" >District Officer Social Welfare(Secretary Member):</label>
            {{$assessmentreport->swofficer}}
            <div id="radio4">
                <label for="swofficerverified" >Verified</label>
                {{$assessmentreport->swofficerverified}}
              <label for="reason" >Reason (if not Verified)</label>
              {{$assessmentreport->reasonswofficer}}
              
              </div>
            </div> --}}
            	</div>
                @endforeach
            </form>
            </div>
            </div>
            </div>
            </div>
            </div>
            </div>
            
           
            

            </body>
            @endsection
                        </div>
                      
                    </div>
                </div>
                
            
            
            
            </x-app-layout>
           