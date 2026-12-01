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
           
@foreach($pwdpinfos as $pwdpinfo)

             
            


                                                                    
           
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
    .print-button {
  text-align: center;
  
  display: inline-block;
    cursor: pointer;
    margin-top: 1em;
    padding: .5em 1em;
    color: white;
    text-decoration: none;
    font-size: 25px;
    border-radius: 3px;
    transition: .3s;
    background: #a60b0f;
    margin-left:40%;
    }

  .hover {
      background-color: #c40004;
    }
  .box {
  width:200px;
  height:200px;
  background:#DC403B;
  &:after {
    content:'';
    position:absolute;
    top:50px;
    left:50px;
    width:100px;
    height:100px;
    background-color:#fff;
    z-index:2;
  }
}

// Not needed for the box, just to center it vertically and horizontally
.center-center {
  margin:0 auto;
  position:absolute;
  top:50%;
  left:50%;
  margin-top:-100px;
  margin-left:-100px;
}
  

</style>

<style>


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
<div class="print-button">
  
  <button><span style="background-color:#a60b0f;" class="print-button__content  js__action--print" title="Print this page">
    Print Button
</button></span>
  
</div>
<h3><U>Personal Information</U></h3>





            
                  <!-- <div class="row">
                  <!-- <div class="d-flex flex-column align-items-center text-center">
                   <img src="{{asset('/uploads/profileimg/'.$pwdpinfo->image)}}" alt="Image {{$pwdpinfo->image}}" class="rounded-circle" width="150"> 
                    <div class="mt-3">
                    {{$pwdpinfo->firstname}}  {{$pwdpinfo->lastname}}
              
                    </div>
                  </div> -->
                  </div>
                  @if($pcrdpno != null)
                  <div class="form-row">
                    <div class="col">
                      <label class="form-label"><B>PCRDPNO</B></label>
                      <input disabled type="text" class="form-control mb-1" value="{{ $pcrdpno }}">
                    </div>
                  </div>
                  @endif
                  
                  <div class="form-row">
                <div class="col">
                  <label class="form-label"><B>First_Name</B></label>
                  <input disabled type="text" class="form-control mb-1" value="{{ $pwdpinfo->firstname }}">
                </div>
                <div class="col">
                  <label class="form-label"><B>Last_Name</B></label>
                  <input disabled type="text" class="form-control" value="{{ $pwdpinfo->lastname }}">
                </div>
                <div class="col">
                  <label class="form-label"><B>{{ $pwdpinfo->relationship }}</B></label>
                  <input disabled type="text" class="form-control" value="{{ $pwdpinfo->father_spouse_name }}">
                </div>
                </div>
                <div class="form-row">
                <div class="col">
                  <label class="form-label"><B>Gender</B></label>
                  <input disabled type="text" class="form-control mb-1" value="{{ $pwdpinfo->gender }}">
                </div>
                <div class="col">
                  <label class="form-label"><B>CNIC</B></label>
                  <input disabled type="text" class="form-control" value="{{ $pwdpinfo->cnic }}">
                </div>
                <div class="col">
                  <label class="form-label"><B>Age Group</B></label>
                  <input disabled type="text" class="form-control" value="{{ $pwdpinfo->agegroup}}">
                </div>
                </div>
                <div class="form-row">
                <div class="col">
                  <label class="form-label"><B> Date of Birth</B></label>
                  <input disabled type="text" class="form-control mb-1" value="{{ $pwdpinfo->dob }}">
                </div>
                <div class="col">
                  <label class="form-label"><B>Qualification</B></label>
                  <input disabled type="text" class="form-control" value="{{ $pwdpinfo->qualification }}">
                </div>
                <div class="col">
                  <label class="form-label"><B>Marital Status</B></label>
                  <input disabled type="text" class="form-control" value="{{$pwdpinfo->maritalstatus}}">
                </div>
                </div>
                <div class="form-row">
                <div class="col">
                  <label class="form-label"><B> No. of dependent family</B></label>
                  <input disabled type="text" class="form-control mb-1" value="{{ $pwdpinfo->depfamily}}">
                </div>
                <div class="col">
                  <label class="form-label"><B>Religion</B></label>
                  <input disabled type="text" class="form-control" value="{{ $pwdpinfo->religion}}">
                </div>
                <!-- <div class="col">
                  <label class="form-label"><B>Type of Disability</B></label>
                  <input disabled type="text" class="form-control" value="{{$pwdpinfo->typeofd}}">
                </div> -->
                </div>
                <div class="form-row">
                <div class="col">
                  <label class="form-label"><B> Type of Disability</B></label>
                  @foreach (App\Models\Mso_type::all() as $key => $typeofd)
                    @if($pwdpinfo->typeofd == $typeofd->id)
                    <input disabled type="text" class="form-control" value="{{$typeofd->name}}">
                 @endif
                 @endforeach
                </div>
                <div class="col">
                  <label class="form-label"><B>Cause of Disability</B></label>
                  @foreach ($causeofds as $causeofd)
                  @if($pwdpinfo->causeofd == $causeofd->id)
                    <input disabled type="text" class="form-control" value="{{$causeofd->name}}">
                   
                 @endif
                 @endforeach
                </div>
                <div class="col">
                  <label class="form-label"><B>Nationality</B></label>
                  <input disabled type="text" class="form-control" value="{{$pwdpinfo->nationality}}">
                </div>
                </div>
                <div class="form-row">
                <div class="col">
                  <label class="form-label"><B> District of Domicile</B></label>
                  @foreach ($districtofds as $districtofd)
                  @if($pwdpinfo->district == $districtofd->id)
                    <input disabled type="text" class="form-control" value="{{$districtofd->name}}">
                 @endif
                 @endforeach
                </div>
                <div class="col">
                  <label class="form-label"><B>Phone no</B></label>
                 
                    <input disabled type="text" class="form-control" value="{{$pwdpinfo->phone}}">
                   
               
                </div>
                <div class="col">
                  <label class="form-label"><B>Registration date</B></label>
                  <input disabled type="text" class="form-control" value="{{$pwdpinfo->regdate}}">
                </div>
                </div>
                <div class="form-row">
                <div class="col">
                  <label class="form-label"><B> Permanent Address </B></label>
                 
                    <input disabled type="text" class="form-control" value="{{$pwdpinfo->paddress}}">
                   
               
                </div>
                <div class="col">
                  <label class="form-label"><B>Present Address</B></label>
                  <input disabled type="text" class="form-control" value="{{$pwdpinfo->ppaddress}}">
                </div>
                </div>
                <h2><U>Educational Information</U></h2>


 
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


    
<h2><U>Job Experience</U></h2>

<div style="page-break-after: always;">
               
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
                                                  <br>
                                              @endforeach
</div>
                <div class="container"style="border:solid;">
                                              <p>I certify that the above particulars mentioned by me are correct,I undertake to inform the Manager,Employment Exchange/Lahore where my name is registered as disabled person,of any change in my postal address and profession.I further submit that I have neither APPLIED for registration nor am already registered under the Ordinance with any other Employment Exchange and shall not make any application in this respect to any other Employment Exchange/without intimation to the Employment Exchange/ to which the present application is being made.</p>   
                                            </div>
                                            <div class="form-row">
                <div class="col">
                  <label class="form-label"><B> Signature of Attesting Officer<br> with seal of office </B></label>
                 
                   
                   
               
                </div>
                <div class="col">
                  <label class="form-label"><B>Yours faithfully,</B></label>
                 
                </div>
                </div>
                <div class="form-row">
                <div class="col">
                  <label class="form-label"><B> </B></label>
                 
                   
                   
               
                </div>
                <div class="col">
                  <label class="form-label"><B>Signature/thumb Impression____________________________</B></label>
                 
                </div>
                </div>
                <div class="form-row">
                <div class="col">
                  <label class="form-label"><B> </B></label>
                 
                   
                   
               
                </div>
                <div class="col">
                  <label class="form-label"><B>Indentity Card No.____________________________________</B></label>
                 
                </div>
                </div>
                <div class="form-row">
                <div class="col">
                  <label class="form-label"><B> </B></label>
                 
                   
                   
               
                </div>
                <div class="col">
                  <label class="form-label"><B>Dated_______________________________________________</B></label>
                 
                </div>
                </div>
                <div class="container"style="border:solid;">
                <h2>Instructions</h2>
                                              <p>As far possible this application form will be filled by the applicant in his own handwriting or typed.The form and the certificates attached shall be attested by a Gazetted Officer of the Provincial/Federal Government.Photostat attested copies are to be enclosed as under.<br><B>I)</B>Copies of the Degrees/Diplomas/Certificates and experience Certificates.<br><b>ii)</B>Copies of the National Identity Card.In case,the identity card has not been obtained for any reason a Photostat copy of the receipt of application form for identity card as issued by the Regional Officer concerned may be submitted.<br><B>iii)</B>Two copies of passport size photographs duly attested by a Gazetted Officer. </p>   
                                            </div>
                                            </div>



                


              

                 
                 
            
                </div>
              </div>

</div>
</div>
</div>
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
<script>
$('.js__action--print').click(function() {
    window.print();
    return false;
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

</body>
@endsection
            </div>
          
        </div>
    </div>
    



</x-app-layout>
