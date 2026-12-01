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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">
    <title>DP Details</title>

</head>
<body>

<div class="container">
    <div class="main-body">
    
          <!-- Breadcrumb -->
          <nav aria-label="breadcrumb" class="main-breadcrumb">
            <ol class="breadcrumb">
@foreach($pwdpinfos as $pwdpinfo)
    

              <!-- <li class="breadcrumb-item"><a href="/index"><button class="btn btn-outline-primary">Back</button></a></li>
              <li> <a href="{{ route('dashboard') }}"><button class="btn btn-outline-primary">Home</button></a></li> -->
              @if(auth()->user()->hasrole('DD'))
             @else
             <li> <a href="{{ route('user-registration.show1',$pwdpinfo->id)}}"><button class="btn btn-outline-primary">Manual-Submission</button></a></li>
             @endif

              @if($docformCheck == '0')

              <a href="{{ route('user-registration.edit',$pwdpinfo->id)}}"><button class="btn btn-outline-primary">Edit</button></a>

              @endif
              <!-- <a href="{{ route('user-registration.show1',$pwdpinfo->id)}}">
<button class="button" style="background-color:#008CBA; border-radius: 10px" >View Details</button></a> -->
             <li> 
              @auth
    @if(auth()->user()->hasrole('Assessment Board'))
      <a href="{{ route('user-registration.edit',$pwdpinfo->id)}}"><button class="btn btn-outline-primary">Edit</button></a>
    @endif
@endauth
 @auth
    @if(auth()->user()->hasrole('DD'))
    {{-- <a href="{{ route('user-registration.edit',$pwdpinfo->id)}}"><button class="btn btn-outline-primary">Edit</button></a> --}}
    @endif
@endauth
 @auth
@if(auth()->user()->hasrole('QA role'))
    <a href="{{ route('user-registration.edit',$pwdpinfo->id)}}"><button class="btn btn-outline-primary">Edit</button></a>
    @endif
@endauth
@auth
@if(auth()->user()->hasrole('vendor'))
    <a href="{{ route('user-registration.edit',$pwdpinfo->id)}}"><button class="btn btn-outline-primary">Edit</button></a>
    @endif
@endauth
  </li>
     
      <li>        

<!-- <form action="{{ route('user-registration.destroy',$pwdpinfo->id)}}" method="post">
@method('delete')
@csrf
<button class="btn btn-outline-primary">Delete</button></li>

                                                                    </form> -->
                                                                    
            </ol>
          </nav>
          
     </body>
</html> 



<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">

<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
<style>
  ol, ul {
    padding-left: 0rem;
  }
    .bs-example{
        margin: 20px;
    }
    .accordion .fa{
        margin-right: 0.5rem;
    }
</style>
<script>
    $(document).ready(function(){
        // Add minus icon for collapse element which is open by default
        $(".collapse.show").each(function(){
        	$(this).prev(".card-header").find(".fa").addClass("fa-minus").removeClass("fa-plus");
        });
        
        // Toggle plus minus icon on show hide of collapse element
        $(".collapse").on('show.bs.collapse', function(){
        	$(this).prev(".card-header").find(".fa").removeClass("fa-plus").addClass("fa-minus");
        }).on('hide.bs.collapse', function(){
        	$(this).prev(".card-header").find(".fa").removeClass("fa-minus").addClass("fa-plus");
        });
    });
</script>
<style>
.accordion {
  background-color: #eee;
  color: #444;
  cursor: pointer;
  padding: 18px;
  width: 100%;
  border: none;
  text-align: left;
  outline: none;
  font-size: 15px;
  transition: 0.4s;
}

.active, .accordion:hover {
  background-color: #ccc;
}

.panel {
  padding: 0 18px;
  background-color: white;
  max-height: 0;
  overflow: hidden;
  transition: max-height 0.2s ease-out;
}
</style>
</head>
<body>

<h2>Profile</h2>


<button class="accordion" ><i class="fa fa-plus"></i>Personal Information</button>

<div class="panel">
<div class="col-md-8">
              <div class="card mb-3">
                <div class="card-body">
                  
                  <div class="row">
                  <div class="d-flex flex-column align-items-center text-center">
                   <img src="{{asset('/uploads/profileimg/'.$pwdpinfo->image)}}" alt="Image {{$pwdpinfo->image}}" class="rounded-circle" width="150">
                    <div class="mt-3">
                      <h4><p>{{$pwdpinfo->firstname}}</p></h4>
              
                    </div>
                  </div>
                  @if($pcrdpno != null)
                 
                  <div class="row">
                    <div class="col-sm-3">
                      <h6 class="mb-0">PCRDPNO: </h6>
                    </div>
                    <div class="col-sm-9 text-secondary">
                    {{$pcrdpno}}
                    </div>
                  </div>
                  <hr>
                  @endif
                    <div class="col-sm-3">
                      
                      <h6 class="mb-0"> Full Name:</h6>
                    </div>
                    <div class="col-sm-9 text-secondary">
                    {{$pwdpinfo->firstname}}  {{$pwdpinfo->lastname}}
                    </div>
                  </div>
                  <hr>
                  <div class="row">
                    <div class="col-sm-3">
                      <h6 class="mb-0">{{$pwdpinfo->relationship}}: </h6>
                    </div>
                    <div class="col-sm-9 text-secondary">
                    {{$pwdpinfo->father_spouse_name}}
                    </div>
                  </div>
                 
                  <hr>
                  <div class="row">
                    <div class="col-sm-3">
                      <h6 class="mb-0">Gender:</h6>
                    </div>
                    <div class="col-sm-9 text-secondary">
                    {{$pwdpinfo->gender}}
                    </div>
                  </div>
                  <hr>
                  <div class="row">
                    <div class="col-sm-3">
                      <h6 class="mb-0">CNIC:</h6>
                    </div>
                    <div class="col-sm-9 text-secondary">
                    {{$pwdpinfo->cnic}}
                    </div>
                  </div>
                  <hr>
                  <div class="row">
                    <div class="col-sm-3">
                      <h6 class="mb-0">Age Group:</h6>
                    </div>
                    <div class="col-sm-9 text-secondary">
                    {{$pwdpinfo->agegroup}}
                    </div>
                  </div>
                 
                </div>
              </div>
<div class="card mt-3">
                <ul class="list-group list-group-flush">
                  <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                  <h6 class="mb-0"> Date of Birth:</h6>
                    <span class="text-secondary">{{$pwdpinfo->dob}}</span>
                  </li>
                  
                  <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                  <h6 class="mb-0"> Qualification:</h6>
                    <span class="text-secondary">{{$pwdpinfo->qualification}}</span>
                  </li>
                  <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                  <h6 class="mb-0"> Marital Status:</h6>
                    <span class="text-secondary">{{$pwdpinfo->maritalstatus}}</span>
                  </li>
                  <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                   <h6 class="mb-0"> No. of dependent family:</h6>
                    <span class="text-secondary">{{$pwdpinfo->depfamily}}</span>
                  </li>
                  <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                  <h6 class="mb-0"> Religion:</h6>
                    <span class="text-secondary">{{$pwdpinfo->religion}}</span>
                  </li>



                  {{-- <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                  <h6 class="mb-0"> Type of Disability:</h6>
                    <span class="text-secondary">{{$pwdpinfo->typeofd}}</span>
                  </li> --}}

                  <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="mb-0"> Type of Disability:</h6>
                   @foreach (App\Models\Mso_type::all() as $key => $typeofd)
                    @if($pwdpinfo->typeofd == $typeofd->id)
                    <span class="text-secondary">{{$typeofd->name}}</span>
                 @endif
                 @endforeach

                </li>

                <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                  <h6 class="mb-0"> Cause of Disability:</h6>
                  @foreach ($causeofds as $causeofd)
                  @if($pwdpinfo->causeofd == $causeofd->id)
                  <span class="text-secondary">{{$causeofd->name}}</span>
               @endif
               @endforeach

              </li>


                
                  <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                  <h6 class="mb-0">Nationality:</h6>
                    <span class="text-secondary">{{$pwdpinfo->nationality}}</span>
                  </li>

                  <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                  <h6 class="mb-0"> District of Domicile:</h6>
                  @foreach ($districtofds as $districtofd)
                  @if($pwdpinfo->district == $districtofd->id)
                  <span class="text-secondary">{{$districtofd->name}}</span>
               @endif
               @endforeach

                    {{-- <span class="text-secondary">{{$pwdpinfo-> district}}</span> --}}
                  </li>
                  <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                  <h6 class="mb-0"> Phone no:</h6>
                    <span class="text-secondary">{{$pwdpinfo->phone}}</span>
                  </li>
                  <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                  <h6 class="mb-0">Registration date:</h6>
                    <span class="text-secondary">{{$pwdpinfo->regdate}}</span>
                  </li>
                  <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                  <h6 class="mb-0"> Permanent Address:</h6>
                    <span class="text-secondary">{{$pwdpinfo->paddress}}</span>
                  </li>
                  <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="mb-0"> Present Address:</h6>
                      <span class="text-secondary">{{$pwdpinfo->ppaddress}}</span>
                    </li>
                </ul>
              </div>
            

</div>
</div>
</div>
@endforeach
<button class="accordion"><i class="fa fa-plus"></i>Education Detail</button>
<div class="panel">

 
 <li class="list-group-item d-flex justify-content-between">
    <strong>
      Degree Name:</strong>
        <strong>
          Institute:
           </strong>
            <strong>
                Major Subject:</strong>
                <strong>
                    Grade:</strong>
                    <strong>
                        Year:</strong></li>
                        @foreach ($pwdpinfo->pwdpedus as $pwdedu)
                                <li class="list-group-item d-flex justify-content-between">
                                 <div>
                                  @foreach ($degrees as $degree)
      @if($pwdedu->degreename == $degree->id)
      <td >{{$degree->name}}</td>
       @endif
       @endforeach</div><div>
                                 
                                  @foreach ($uninames as $uniname)
      @if($pwdedu->uniname == $uniname->id)
      <td >{{$uniname->name}}</td>
       @endif
       @endforeach</div>
      
       <div>
        @foreach ($majorsubs as $majorsub)
        @if($pwdedu->majorsub == $majorsub->id)
        <td >{{$majorsub->name}}</td>
         @endif
         @endforeach </div>
                                 
                                    <div>
                                      @foreach ($grades as $grade)
                                      @if($pwdedu->grade == $grade->id)
                                      <td >{{$grade->name}}</td>
                                       @endif
                                       @endforeach </div>
                                    
                                    <div>{{$pwdedu->passingyear}}</div>
                                   
                                       
                                    
                                </li>
                            @endforeach

</div>



<button class="accordion"><i class="fa fa-plus"></i>Job Experience</button>
<div class="panel">

               
<li class="list-group-item d-flex justify-content-between">
<strong>
                                    Name of Institute:</strong>
                                    <strong>
                                        Job Type:</strong>
                                        <strong>
                                            Designation:</strong>
                                            <strong>
                                                Post Held From:</strong>
                                                <strong>
                                                    Post Held To:</strong></li>
                                                    @foreach ($pwdpinfo->pwdpjobs as $pwdjob)
                          <li class="list-group-item d-flex justify-content-between">
                           
                          <div>{{$pwdjob->companyname}}</div>
                                                              
                                                              <div>{{$pwdjob->jobtype}}</div>
                                                           
                                                              <div>{{$pwdjob->designation}}</div>
                                                           
                                                              <div>{{$pwdjob->jobfrom}}</div>
                                                              
                                                              <div>{{$pwdjob->jobto}}</div>
                             
                                 
                              
                          </li>
                      @endforeach


                      <li class="list-group-item d-flex justify-content-between">
                        <strong>
                          Experience(years):</strong>
                                                            <strong>
                                                              Job Achivements:</strong>
                                                                <strong>
                                                                  Job for which you consider yourself fit:</strong>
                                                                   </li>
                                                                   @foreach ($pwdpjob2s as $pwdpjob2)
                                                  <li class="list-group-item d-flex justify-content-between">
                                                   
                                                  <div> {{$pwdpjob2->experience}}</div>
                                                                                      
                                                                                      <div>{{$pwdpjob2->achivements}}</div>
                                                                                   
                                                                                      <div>{{$pwdpjob2->suitablejob}}</div>
                                                                                   
                                                                                      
                                                     
                                                         
                                                      
                                                  </li>
                                              @endforeach
                
       
                                            </div>

        
<button class="accordion"><i class="fa fa-plus"></i>Files</button>
<div class="panel">
@foreach ($pwdpinfo->pwdpfiles as $pwdfile)
<li class="list-group-item d-flex justify-content-between">
<strong>
CNIC Front Side:</strong>
                                    <strong>
                                    CNIC Back Side:</strong>
                                        <strong></li>
                                            
                          <li class="list-group-item d-flex justify-content-between">
                           
                          <div><img src="{{asset('/uploadfiles/cnic/'.$pwdfile->imagecnicf)}}" alt="profile imagef {{$pwdfile->imagecnicf}}" style="max-width:100px;" /></div>
                                                              
                                                              <div><img src="{{asset('/uploadfiles/cnic/'.$pwdfile->imagecnicb)}}" alt="profile imageb {{$pwdfile->imagecnicb}}" style="max-width:100px;" /></div>
                                                              </li>
                                                              
                                                              <li class="list-group-item d-flex justify-content-between">
<strong>
Education Degress/Certificates File:</strong>
                                    <strong>
                                      B-Form:</strong>
                                    <strong>
                                    Experience Letters/Certificates File:</strong>
                                        <strong></li>
                                            
                          <li class="list-group-item d-flex justify-content-between">
                            <div><a href="{{asset('/uploadfiles/education/'.$pwdfile->degreefile)}}" target="blank" alt="{{$pwdfile->degreefile}}"style="max-width:100px;">Click here to view Educational Documents</a></div>
                          <div><a href="{{asset('/uploadfiles/bform/'.$pwdfile->certifile)}}"  target="blank"alt="{{$pwdfile->certifile}}" style="max-width:100px;" >Click here to view B-Form</a></div>
                                                              
                                                              
                                                              <div><a href="{{asset('/uploadfiles/experience/'.$pwdfile->expfile)}}"  target="blank" alt="{{$pwdfile->expfile}}" style="max-width:100px;">Click here to view Experience Documents</a></div>  
                                                            </li>          
                                 
                              
                          
                      @endforeach
</div>
</div>
<script>
var acc = document.getElementsByClassName("accordion");
var i;

for (i = 0; i < acc.length; i++) {
  acc[i].addEventListener("click", function() {
    this.classList.toggle("active");
    var panel = this.nextElementSibling;
    if (panel.style.maxHeight) {
      panel.style.maxHeight = null;
    } else {
      panel.style.maxHeight = panel.scrollHeight + "px";
    } 
  });
}
</script>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-MEJMNHHFKH');
</script>

</body>
@endsection
            </div>
          
        </div>
    </div>
    



</x-app-layout>
