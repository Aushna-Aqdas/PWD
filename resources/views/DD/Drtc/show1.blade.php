<!DOCTYPE html>
<html lang="en">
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
    
</body>
</html>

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
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.8.0/dist/leaflet.css"
   integrity="sha512-hoalWLoI8r4UszCkZ5kL8vayOGVae1oxXe/2A4AO6J9+580uKHDO3JdHb7NzwwzK5xr/Fs0W40kiNHxM9vyTtQ=="
   crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.8.0/dist/leaflet.js"
   integrity="sha512-BB3hKbKWOc9Ez/TAwyWxNXeoV9c1v6FIeYiBieIWkpLjauysF18NzgR1MBNBXf8/KABdlkX68nAhlwcDFLGPCQ=="
   crossorigin=""></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://use.fontawesome.com/releases/v5.15.1/js/all.js" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
     <!-- webcame link -->
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.25/webcam.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" />
	<link rel="stylesheet" href="{{asset('cam/assets/css/bootstrap.min.css')}}" />
    <link rel="stylesheet" href="{{asset('cam/assets/css/layout.css')}}" />
    
    <link rel="stylesheet" href="{{asset('cam/assets/css/font-awesome.min.css')}}" />
    <link rel="stylesheet" href="{{asset('cam/cropper/cropper.css')}}" /> -->
    <style>
    .form-check-inline .form-check-input {
  position: absolute;
   margin-top: .5rem;
   margin-right: 2.0rem;
   margin-left: -2rem;
}
</style>
<style>
        #map { height:180px;
        
        
        /* width:50%; */
        }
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
                <div class="col">
                  <label class="form-label"><B>Type of Disability</B></label>
                  <input disabled type="text" class="form-control" value="{{$pwdpinfo->typeofd}}">
                </div>
                </div>
                <div class="form-row">
                <div class="col">
                  <label class="form-label"><B> Type of Disability</B></label>
                  @foreach ($typeofds as $typeofd)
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
                @endforeach
                @foreach($assessmentreports as $assessmentreports)
                <div class="col">
                  <label class="form-label"><B> Reg. No. PCRDP </B></label>
                 
                    <input disabled type="text" class="form-control" value="{{$assessmentreports->regnum}}">
                   
               
                </div>
                
                </div>
                @endforeach
                @foreach($formdrtcs as $formdrtcs)
                <div class="form-row">
                <div class="col">
                  <label class="form-label"><B> Requested for: </B></label>
                 
                    <input disabled type="text" class="form-control" value="{{$formdrtcs->aid}}">
                   
               
                </div>
                <div class="col">
                  <label class="form-label"><B>Device Name (In case of Assistive Device)</B></label>
                  <input disabled type="text" class="form-control" value="{{$formdrtcs->dname}}">
                </div>
                <div class="col">
                  <label class="form-label"><B>Device File (Recommended By Doctor)</B></label>
                  <a  id="dfile" alt="" href="{{asset('/uploadfiles/Assistive'.$formdrtcs->dfile)}}" target="_blank" rel="noopener noreferrer">{{$formdrtcs->dfile}}</a>
                </div>
                
                </div>
                <div class="form-row">
                
                <div class="col">
                  <label class="form-label"><B>Monthly income(In Rs.)</B></label>
                  <input disabled type="text" class="form-control" value="{{$formdrtcs->dincome}}">
                </div>
                <div class="col">
                  <label class="form-label"><B>Residence</B></label>
                  <input disabled type="text" class="form-control" value="{{$formdrtcs->residence}}">
                </div>
            
                </div>
                <div class="form-row">
                
           
                <div class="col">
                  <label class="form-label"><B>Government Jobs/Daily wages</B></label>
                  <input disabled type="text" class="form-control" value="{{$formdrtcs->gc}}">
                </div>
                <div class="col">
                  <label class="form-label"><B>Affidavit</B></label>
                  
                  <a id="afile" alt="" href="{{asset('/uploadfiles/Affidavit'.$formdrtcs->afile)}}" target="_blank" rel="noopener noreferrer">{{$formdrtcs->afile}}</a>
                </div>
                </div>
                <div class="form-row">
                
                <div class="col">
                  <label class="form-label"><B>Status By SWO</B></label>
                  <input disabled type="text" class="form-control" value="{{$formdrtcs->status}}">
                </div>
                <div class="col">
                  <label class="form-label"><B>Remarks By SWO</B></label>
                  <input disabled type="textbox" class="form-control" value="{{$formdrtcs->remarks}}">
                </div>
                
                </div>
              
                <div class="form-row">
                
                <div class="col">
                  <label class="form-label"><B>Name Of SWO</B></label>
                  <input disabled type="text" class="form-control" value="{{$formdrtcs->swoname}}">
                </div>
                <div class="col">
                  <label class="form-label"><B>CNIC# Of SWO</B></label>
                  <input disabled type="text" class="form-control" value="{{$formdrtcs->swocnic}}">
                </div>
                
                </div>
                <div class="form-row">
                
                <div class="col">
                  <label class="form-label"><B>Attachment By SWO</B></label>
                  <a  id="swofile" alt="" href="{{asset('/uploadfiles/Assistive'.$formdrtcs->dfile)}}" target="_blank" rel="noopener noreferrer">{{$formdrtcs->swofile}}</a>
                </div>
                <div class="col">
               
                </div>
                
             
                @endforeach
                </div>
                <h1>SWO Location</h1>
  <div class="col-md-12" id="map"></div>
 <br>

 <div class="col-md-4">
 </div>
  &nbsp;
                <h6><U>Detail Of Family</U></h6>
<table style="border:1px;"class="table table-bordered .table-responsive ">
  <thead class="table table-dark">
  
 
    <tr>
    
      <th style="color:#000" scope="">Name</th>
      <th  style="color:#000" scope="">Age</th>
      <th style="color:#000" scope="">Disable/Not Disable</th>
      <th style="color:#000" scope="">Monthly_Income</th>
      <th style="color:#000" scope=""> Relationship</th>
      
  
    </tr>
  </thead>
  @foreach($drtcfamilies as $drtcfamilies)
  @if($formdrtcs->id ==$drtcfamilies->formdrtc_id)
  <tbody>
    <tr>
  
    
      <td>{{$drtcfamilies->name1}}</td>
             <td>{{$drtcfamilies->age1}}</td>
             <td>{{$drtcfamilies->disable1}}</td>
             <td>{{$drtcfamilies->monthly1}}</td>
             <td>{{$drtcfamilies->relation1}}</td>
            
             
    </tr>
    @endif
    @endforeach
    
  
    
  </tbody>
</table>

  </div>
         </div>
            </div>
      
      </div>             
                
</div>
</div>
</div>


    </div>
       <!------------------->
                 


<script>
function yesnoCheck(that) {
    if (that.value == "Yes") {
  //alert("check");
        document.getElementById("ifYes").style.display = "block";
        document.getElementById("ifNo").style.display = "none";
      
    } else  {
    
        document.getElementById("ifNo").style.display = "block";
        document.getElementById("ifYes").style.display = "none";
      
    }
    
    
     
  //alert("check");
       
}
</script>
		<!------ close------>
      <button type="submitt"  class="btn btn-success">Submitt</button>
    </div> 
    </div>
        </form>



        

</div>
</div>
 <script>
    
    
    
  

    
   var swd = <?php print_r(json_encode($zin)) ?>;
   console.log(swd);
$.each(swd, function( index, value ){
  console.log(value.lat)
var map = L.map('map').setView([value.lat, value.lon], 13);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
}).addTo(map);

var marker= L.marker([value.lat, value.lon]).addTo(map)

  .bindPopup(value.swonamev)
  .openPopup();
 
    
  });
</script> 
<!-- <script type="text/javascript">
    var map = L.map('map').setView([33.7295, 73.089], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
}).addTo(map);
    var marker = L.marker([33.7295, 73.089]).addTo(map).bindPopup("zain")
    .openPopup();;
    
  </script> -->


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
</body>
