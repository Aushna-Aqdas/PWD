
<html>
<head>
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'><link rel="stylesheet" href="/css/style1.css">
<style>
       .required:after {
            content: "*";
            color: red;
        }
</style>
</head>

@foreach($regform as $reg)
<form method="get" action="/saveddverify/{{$reg->id}}" enctype="multipart/form-data">

<div class="container mt-4">  
<div class="card mb-4">
    <div class="card-body">
      
        <div class="row">
            <div class="col-md-12">
                <h3  style="color:#588739"; class="pt-3 pb-4 text-center font-bold font-up danger-text">Applicant Details</h3>
            </div>
        </div>
            
        <table class="table table-bordered red-border text-center">
                <thead>
                <tr style="background-color:#588739;color:white;">
                     <th style="text-align: left;"><strong>APPLICANT DETAILS</strong></th>
                     <th style="text-align: left;"><strong></strong></th>
                </tr>
            
                <tr>
                     <th style="text-align: left;"><strong>Your Selected Category:</strong></th>
                     @foreach($category as $categ)
                  @if($reg->category == $categ->id)
                     <th style="text-align: left;"><strong>
                     {{$categ->name}}
                     
                     </strong>
                     @endif
                @endforeach
              </th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>If Disable: Do you have PCRDP Number?</strong></th>
                     <th style="text-align: left;"><strong>{{$reg->pcrdp}}</strong></th>
                </tr>

                <thead>
                <!-- <tr style="background-color:#6286C2;color:white;">
                     <th style="text-align: left;"><strong>PARENT/GUARDIAN INFORMATION:</strong></th>
                     <th style="text-align: left;"><strong></strong></th>
                </tr> -->
                <tr>
                     <th style="text-align: left;"><strong>Name</strong></th>
                     <th style="text-align: left;"><strong>{{$reg->applicantname}}</strong></th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong> Contact No.</strong></th>
                     <th style="text-align: left;"><strong>{{$reg->contact}}</strong></th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>CNIC/B-Form</strong></th>
                     <th style="text-align: left;"><strong>{{$reg->cnic}}</strong></th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>Father/Husband Name</strong></th>
                     <th style="text-align: left;"><strong>{{$reg->fathername}}</strong></th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>Date Of Birth</strong></th>
                     <th style="text-align: left;"><strong>{{$reg->dob}}</strong></th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>Age</strong></th>
                     <th style="text-align: left;"><strong>{{$reg->agegroup}}</strong></th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>Gender</strong></th>
                     <th style="text-align: left;"><strong>{{$reg->gender}}</strong></th>
                </tr>

                <tr>
                     <th style="text-align: left;"><strong>District</strong></th>
                     <th style="text-align: left;"><strong>{{$reg->district}}</strong></th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>Tehsil</strong></th>
                     <th style="text-align: left;"><strong>{{$reg->tehsil}}</strong></th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>Monthly Income(Parent/Gaurdian)</strong></th>
                     <th style="text-align: left;"><strong>{{$reg->parentincome}}</strong></th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>Your Monthly Income</strong></th>
                     <th style="text-align: left;"><strong>{{$reg->yourincome}}</strong></th>
                </tr>

                <tr>
                     <th style="text-align: left;"><strong>Postal Address</strong></th>
                     <th style="text-align: left;"><strong>{{$reg->address}}</strong></th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>Permanent Address</strong></th>
                     <th style="text-align: left;"><strong>{{$reg->paddress}}</strong></th>
                </tr>  
                <tr>
                     <th style="text-align: left;"><strong>Availed Service</strong></th>
                     <th style="text-align: left;"><strong>{{$reg->otherservice}}</strong></th>
                </tr>  
               

                <tr>
                <th style="text-align: left;"><strong>Affidavite</strong></th>
                <th style="text-align: left;"><strong>
                <a href="{{asset('/uploads/affidavite/'.$reg->affidavite)}}"  target="blank" alt="{{$reg->affidavite}}" style="max-width:100px;">{{$reg->affidavite}}</a><br>
 
                </strong></th>
               </tr>
               @endforeach
                </thead>

                <table class="table table-bordered red-border text-center">
                <thead>
                <tr style="background-color:#588739;color:white;">
                     <th style="text-align: left;"><strong>FAMILY DETAILS</strong></th>
                     <th style="text-align: left;"><strong></strong></th>
                </tr>
                @foreach($relative as $relatives)
                <tr>
                     <th style="text-align: left;"><strong>Name</strong></th>
                     <th style="text-align: left;"><strong>{{$relatives->rname}}
                  
                     
                     </strong>
            
              </th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>Relation</strong></th>
                     <th style="text-align: left;"><strong>{{$relatives->rrelation}}</strong></th>
                </tr>

                <tr>
                     <th style="text-align: left;"><strong>Age</strong></th>
                     <th style="text-align: left;"><strong>{{$relatives->rage}}</strong></th>
                </tr>

                <tr>
                     <th style="text-align: left;"><strong>Occupation</strong></th>
                     <th style="text-align: left;"><strong>{{$relatives->roccupation}}</strong></th>
                </tr>

                <tr>
                     <th style="text-align: left;"><strong>Education</strong></th>
                     <th style="text-align: left;"><strong>{{$relatives->reducation}}</strong></th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>Monthly Income</strong></th>
                     <th style="text-align: left;"><strong>{{$relatives->rincome}}</strong></th>
                </tr>
                @endforeach
</head>
</table>
      

@if($reg->category == '1')
<table class="table table-bordered red-border text-center">
                <thead>
                <tr style="background-color:#1B5400;color:white;">
                     <th style="text-align: left;"><strong>STUDENT DETAIL INFORMATION:</strong></th>
                     <th style="text-align: left;"><strong></strong></th>
                </tr>
                @foreach($education as $edu) 
                <tr>
                     <th style="text-align: left;"><strong>Student Name</strong></th>
                     <th style="text-align: left;"><strong>{{$edu->studentname}}  
                     </strong>
            
              </th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>Student CNIC</strong></th>
                     <th style="text-align: left;"><strong>{{$edu->studentcnic}}</strong></th>
                </tr>

                <tr>
                     <th style="text-align: left;"><strong>Relation With Student</strong></th>
                     <th style="text-align: left;"><strong>{{$edu->relation}}</strong></th>
                </tr>

                <tr>
                     <th style="text-align: left;"><strong>Class Roll Number</strong></th>
                     <th style="text-align: left;"><strong>{{$edu->rollnumber}}</strong></th>
                </tr>

                <tr>
                     <th style="text-align: left;"><strong>Institution Name</strong></th>
                     <th style="text-align: left;"><strong>{{$edu->schoolname}}</strong></th>
                </tr>
              
            

                <tr style="background-color:#1B5400;color:white;">
                     <th style="text-align: left;"><strong>DETAIL OF LAST FINAL EXAM:</strong></th>
                     <th style="text-align: left;"><strong></strong></th>
                </tr>
            
                <tr>
                     <th style="text-align: left;"><strong>Grade</strong></th>
                     <th style="text-align: left;"><strong>{{$edu->grade}}
                  
                     
                     </strong>
            
              </th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>Total Marks</strong></th>
                     <th style="text-align: left;"><strong>{{$edu->tmarks}}</strong></th>
                </tr>

                <tr>
                     <th style="text-align: left;"><strong>Obtained Marks</strong></th>
                     <th style="text-align: left;"><strong>{{$edu->obmarks}}</strong></th>
                </tr>


                <tr style="background-color:#1B5400;color:white;">
                     <th style="text-align: left;"><strong>ATTACHED DOCUMENTS:</strong></th>
                     <th style="text-align: left;"><strong></strong></th>
                </tr>

                <tr>
                     <th style="text-align: left;"><strong>1.Father/Guardian CNIC Front</strong></th>
                     <th style="text-align: left;"><strong>  
                     <img src="{{('https://bm.punjab.gov.pk/uploads/fathercnic/'.$edu->fcnic)}}" alt="Image {{$edu->fcnic}}" style="max-width:100px;" />
                        <!-- <a href="{{asset('/uploads/fathercnic/'.$edu->fcnic)}}"  target="blank" alt="{{$edu->fcnic}}" style="max-width:100px;"> {{$edu->fcnic}}</a> -->
                     </strong>
            
              </th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>2.Father/Guardian CNIC Back</strong></th>
                     <th style="text-align: left;"><strong>
                     <img src="{{('https://bm.punjab.gov.pk/uploads/fathercnic/'.$edu->fcnicback)}}" alt="Image {{$edu->fcnicback}}" style="max-width:100px;" />
                     <!-- <a href="{{asset('/uploads/fathercnic/'.$edu->fcnicback)}}"  target="blank" alt="{{$edu->fcnicback}}" style="max-width:100px;">{{ $edu->fcnicback}}</a><br> -->

                     </strong></th>
                </tr>

                <tr>
                     <th style="text-align: left;"><strong>3.Student CNIC Front</strong></th>
                     <th style="text-align: left;"><strong>
                     <img src="{{('https://bm.punjab.gov.pk/uploads/studentcnic/'.$edu->scnic)}}" alt="Image {{$edu->scnic}}" style="max-width:100px;" />
                     <!-- <a href="{{asset('/uploads/studentcnic/'.$edu->scnic)}}"  target="blank" alt="{{$edu->scnic}}" style="max-width:100px;"> {{$edu->scnic}}</a><br> -->
                     </strong></th>
                </tr>

                <tr>
                     <th style="text-align: left;"><strong>4. Student CNIC Back</strong></th>
                     <th style="text-align: left;"><strong>
                     <img src="{{('https://bm.punjab.gov.pk/uploads/studentcnic/'.$edu->scnicback)}}" alt="Image {{$edu->scnicback}}" style="max-width:100px;" />         
         <!-- <a href="{{asset('/uploads/studentcnic/'.$edu->scnicback)}}"  target="blank" alt="{{$edu->scnicback}}" style="max-width:100px;"> {{$edu->scnicback}}</a><br> -->
</strong>
                    </th>
                </tr>
              
                <tr>
                     <th style="text-align: left;"><strong>5. Father/Guardian Salary Slip</strong></th>
                     <th style="text-align: left;"><strong>
                     <img src="{{('https://bm.punjab.gov.pk/uploads/salaryslip/'.$edu->slip)}}" alt="Image {{$edu->slip}}" style="max-width:100px;" />                   
         <!-- <a href="{{asset('/uploads/salaryslip/'.$edu->slip)}}"  target="blank" alt="{{$edu->slip}}" style="max-width:100px;">{{$edu->slip}}</a><br> -->
</strong> </th>
                </tr>

                <tr>
                     <th style="text-align: left;"><strong>6. Death Certificate Of Father(If Orphan)</strong></th>
                     <th style="text-align: left;"><strong>
                     <img src="{{('https://bm.punjab.gov.pk/uploads/death/'.$edu->deathcerti)}}" alt="Image {{$edu->deathcerti}}" style="max-width:100px;" />                
          <!-- <a href="{{asset('/uploads/death/'.$edu->deathcerti)}}"  target="blank" alt="{{$edu->deathcerti}}" style="max-width:100px;">{{$edu->deathcerti}}</a><br> -->
</strong> </th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>7. Disability Certificate (If Disable)</strong></th>
                     <th style="text-align: left;"><strong>
      <img src="{{('https://bm.punjab.gov.pk/uploads/death/'.$edu->deathcerti)}}" alt="Image {{$edu->deathcerti}}" style="max-width:100px;" />             
          <!-- <a href="{{asset('/uploads/disability/'.$edu->disablecerti)}}"  target="blank" alt="{{$edu->disablecerti}}" style="max-width:100px;">{{$edu->disablecerti}}"</a><br> -->
</strong> </th>
                </tr>
                
                <tr>
                     <th style="text-align: left;"><strong>8. Admission Certificate Of Institute</strong></th>
                     <th style="text-align: left;"><strong> 
                     <img src="{{('https://bm.punjab.gov.pk/uploads/admission/'.$edu->admcerti)}}" alt="Image {{$edu->admcerti}}" style="max-width:100px;" />                 
                       <!-- <a href="{{asset('/uploads/admission/'.$edu->admcerti)}}"  target="blank" alt="{{$edu->admcerti}}" style="max-width:100px;">{{$edu->admcerti}}</a><br> -->
</strong></th>
                </tr>
                
                <tr>
                     <th style="text-align: left;"><strong>9. Result Card Of Previous Final Exam</strong></th>
                     <th style="text-align: left;"><strong>
           <img src="{{('https://bm.punjab.gov.pk/uploads/resultcard/'.$edu->resultcard)}}" alt="Image {{$edu->resultcard}}" style="max-width:100px;" /> 
          <!-- <a href="{{asset('/uploads/resultcard/'.$edu->resultcard)}}"  target="blank" alt="{{$edu->resultcard}}" style="max-width:100px;">{{$edu->resultcard}}</a><br> -->
</strong>  </th>
                </tr>
                
                <tr>
                     <th style="text-align: left;"><strong>10. Scholarship Certificate</strong></th>
                     <th style="text-align: left;"><strong>
                     <img src="{{('https://bm.punjab.gov.pk/uploads/scholarship/'.$edu->scholcerti)}}" alt="Image {{$edu->scholcerti}}" style="max-width:100px;" /> 
          <!-- <a href="{{asset('/uploads/scholarship/'.$edu->scholcerti)}}"  target="blank" alt="{{$edu->scholcerti}}" style="max-width:100px;">{{$edu->scholcerti}}</a><br> -->
</strong>  </th>
                </tr>
                
                <tr>
                     <th style="text-align: left;"><strong>11. Hostel Residence Certificate</strong></th>
                     <th style="text-align: left;"><strong>
                     <img src="{{('https://bm.punjab.gov.pk/uploads/hostel/'.$edu->hostelcerti)}}" alt="Image {{$edu->hostelcerti}}" style="max-width:100px;" /> 
                     <!-- <a href="{{asset('/uploads/hostel/'.$edu->hostelcerti)}}"  target="blank" alt="{{$edu->hostelcerti}}" style="max-width:100px;">{{$edu->hostelcerti}}</a><br> -->
</strong></th>
                </tr>

                <tr>
                     <th style="text-align: left;"><strong>12. If Educational Institute Do Not Offer Hostel Residence, Attach Certificate</strong></th>
                     <th style="text-align: left;"><strong>
                     <img src="{{('https://bm.punjab.gov.pk/uploads/nohostel/'.$edu->nohostelcerti)}}" alt="Image {{$edu->nohostelcerti}}" style="max-width:100px;" /> 
                     <!-- <a href="{{asset('/uploads/nohostel/'.$edu->nohostelcerti)}}"  target="blank" alt="{{$edu->nohostelcerti}}" style="max-width:100px;">{{$edu->nohostelcerti}}</a><br> -->
</strong></th>
                </tr>
                @endforeach
</head>
</table>

@endif

@if($reg->category == '2')

<table class="table table-bordered red-border text-center">
                <thead>
                <tr style="background-color:#1B5400;color:white;">
                     <th style="text-align: left;"><strong>MARRIAGE GRANT FORM:</strong></th>
                     <th style="text-align: left;"><strong></strong></th>
                </tr>

                @foreach($marriage as $mar) 
                <tr>
                     <th style="text-align: left;"><strong>Applicant's Source Of Income</strong></th>
                     <th style="text-align: left;"><strong>{{$mar->sourceofincome}}  
                     </strong>
            
              </th>
                </tr>

            
                <tr>
                     <th style="text-align: left;"><strong> Bride Name</strong></th>
                     <th style="text-align: left;"><strong>{{$mar->bridename}}
                  
                     
                     </strong>
            
              </th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>Bride CNIC</strong></th>
                     <th style="text-align: left;"><strong>{{$mar->bridecnic}}</strong></th>
                </tr>

                <tr>
                     <th style="text-align: left;"><strong>Bride Age</strong></th>
                     <th style="text-align: left;"><strong>{{$mar->brideage}}</strong></th>
                </tr>

<!-- </table> -->

<!-- <table class="table table-bordered red-border text-center">
                <thead> -->
                <!-- <tr style="background-color:#6286C2;color:white;">
                     <th style="text-align: left;"><strong>GROOM'S INFORMATION:</strong></th>
                     <th style="text-align: left;"><strong></strong></th>
                </tr>
             -->
             <tr>
                     <th style="text-align: left;"><strong>Groom's Name</strong></th>
                     <th style="text-align: left;"><strong>{{$mar->groomname}} 
                     </strong>
            
              </th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>Groom's Father Name</strong></th>
                     <th style="text-align: left;"><strong>{{$mar->groomfathername}}</strong></th>
                </tr>

                <tr>
                     <th style="text-align: left;"><strong>Groom's CNIC</strong></th>
                     <th style="text-align: left;"><strong>{{$mar->groomcnic}}</strong></th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>Groom's Address</strong></th>
                     <th style="text-align: left;"><strong>{{$mar->groomaddress}}</strong></th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>Monthly Income</strong></th>
                     <th style="text-align: left;"><strong>{{$mar->income}}</strong></th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>Date Of Marriage</strong></th>
                     <th style="text-align: left;"><strong>{{$mar->margdate}}</strong></th>
                </tr>
          
<!-- </table> -->
<!-- 
<table class="table table-bordered red-border text-center"> -->
                <!-- <thead> -->
                <!-- <tr>
                     <th style="text-align: left;"><strong>If Already Married:</strong></th>
                     <th style="text-align: left;"><strong></strong></th>
                </tr> -->
            
                <tr>
                @if(!empty($mar->adate)) 
                     <th style="text-align: left;"><strong>Date Of Marriage(If Nikkafied)</strong></th>
                     <th style="text-align: left;"><strong>{{$mar->adate}}</strong>
                     
                     @elseif(empty($mar->adate)) 
            @endif      
              </th>
                </tr>
                <tr>
                @if(!empty($mar->regname)) 
                     <th style="text-align: left;"><strong>Marriage Registrar Name</strong></th>
                     <th style="text-align: left;"><strong>{{$mar->regname}}</strong></th>

                     @elseif(empty($mar->regname)) 
            @endif 
                </tr>

                <tr>
                @if(!empty($mar->regaddress)) 
                     <th style="text-align: left;"><strong>Marriage Registrar Address</strong></th>
                     <th style="text-align: left;"><strong>{{$mar->regaddress}}</strong></th>

                     @elseif(empty($mar->regaddress)) 
            @endif     
                </tr>
                <tr style="background-color:#1B5400;color:white;">
                     <th style="text-align: left;"><strong>Attached Documents</strong></th>
                     <th style="text-align: left;"><strong></strong></th>
                </tr>

                <tr>
                @if(!empty($mar->nikahnama)) 
                     <th style="text-align: left;"><strong>1.Nikkahnama(If Nikkahfied)</strong></th>
                     <th style="text-align: left;"><strong> 
                     <!-- <img src="{{asset('/uploads/bridecnic/'.$mar->bridecnicfront)}}" alt="Image {{$mar->bridecnicfront}}" style="max-width:100px;" />       -->
                        <a href="{{('https://bm.punjab.gov.pk/uploads/nikahnama/'.$mar->nikahnama)}}"  target="blank" alt="{{$mar->nikahnama}}" style="max-width:100px;"> {{$mar->nikahnama}}</a>
                     </strong></th>
                     @elseif(empty($mar->nikahnama)) 
            @endif  
                </tr>
            
                <tr>
                     <th style="text-align: left;"><strong>1.Bride CNIC Front</strong></th>
                     <th style="text-align: left;"><strong> 
                     <img src="{{('https://bm.punjab.gov.pk/uploads/bridecnic/'.$mar->bridecnicfront)}}" alt="Image {{$mar->bridecnicfront}}" style="max-width:100px;" />      
                        <!-- <a href="{{asset('/uploads/bridecnic/'.$mar->bridecnicfront)}}"  target="blank" alt="{{$mar->bridecnicfront}}" style="max-width:100px;"> {{$mar->bridecnicfront}}</a> -->
                     </strong></th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>2.Bride CNIC Back</strong></th>
                     <th style="text-align: left;"><strong>
                     <img src="{{('https://bm.punjab.gov.pk/uploads/bridecnic/'.$mar->bridecnicback)}}" alt="Image {{$mar->bridecnicback}}" style="max-width:100px;" /> 
                     <!-- <a href="{{asset('/uploads/bridecnic/'.$mar->bridecnicback)}}"  target="blank" alt="{{$mar->bridecnicback}}" style="max-width:100px;">{{ $mar->bridecnicback}}</a><br> -->

                     </strong></th>
                </tr>


                <tr>
                     <th style="text-align: left;"><strong>3.Groom CNIC Front</strong></th>
                     <th style="text-align: left;"><strong>   
                     <img src="{{('https://bm.punjab.gov.pk/uploads/groomcnic/'.$mar->groomcnicfront)}}" alt="Image {{$mar->groomcnicfront}}" style="max-width:100px;" />     
                        <!-- <a href="{{asset('/uploads/groomcnic/'.$mar->groomcnicfront)}}"  target="blank" alt="{{$mar->groomcnicfront}}" style="max-width:100px;"> {{$mar->groomcnicfront}}</a> -->
                     </strong>
            
              </th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>4.Groom  CNIC Back</strong></th>
                     <th style="text-align: left;"><strong>
                     <img src="{{('https://bm.punjab.gov.pk/uploads/groomcnic/'.$mar->groomcnicback)}}" alt="Image {{$mar->groomcnicback}}" style="max-width:100px;" /> 
                     <!-- <a href="{{asset('/uploads/groomcnic/'.$mar->groomcnicback)}}"  target="blank" alt="{{$mar->groomcnicback}}" style="max-width:100px;">{{ $mar->groomcnicback}}</a><br> -->

                     </strong></th>
                </tr>


</thead>
</table>


@endforeach 


@endif

@if($reg->category == '3')

<table class="table table-bordered red-border text-center">
                <thead>
                <tr style="background-color:#1B5400;color:white;">
                     <th style="text-align: left;"><strong>PATIENT'S INFORMATION:</strong></th>
                     <th style="text-align: left;"><strong></strong></th>
                </tr>

                @foreach($medical as $med) 
                <tr>
                     <th style="text-align: left;"><strong>Your Residence</strong></th>
                     <th style="text-align: left;"><strong>{{$med->residence}}
                    
                     
                     </strong>
            
              </th>
                </tr>
                                    
                <tr>
                     <th style="text-align: left;"><strong>If Rent, How Much You Pay?</strong></th>
                     <th style="text-align: left;"><strong>{{$med->houserent}}
                  
                     
                     </strong>
            
              </th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>Your Disease Type</strong></th>
                     <th style="text-align: left;"><strong>{{$med->disease}}</strong></th>
                </tr>

                <tr>
                     <th style="text-align: left;"><strong>You Are Getting Treatment From?</strong></th>
                     <th style="text-align: left;"><strong>{{$med->treatmentfrom}}</strong></th>
                </tr>

                <tr>
                     <th style="text-align: left;"><strong>Your Treatment Expense</strong></th>
                     <th style="text-align: left;"><strong>{{$med->treatmentexpense}}</strong></th>
                </tr>

                <tr>
                     <th style="text-align: left;"><strong>If You Are UnEmployed, Your Expense Detail </strong></th>
                     <th style="text-align: left;"><strong>{{$med->expensedetail}}</strong></th>
                </tr>

          
                 <tr style="background-color:#1B5400;color:white;">
                     <th style="text-align: left;"><strong>Incase Patient Is Orphan Or UnConscious:</strong></th>
                     <th style="text-align: left;"><strong></strong></th>
                </tr>
            
                <tr>
                     <th style="text-align: left;"><strong>Full Name</strong></th>
                     <th style="text-align: left;"><strong>{{$med->name}} </strong>
                </th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>Father Name</strong></th>
                     <th style="text-align: left;"><strong>{{$med->fname}}</strong></th>
                </tr>

                <tr>
                     <th style="text-align: left;"><strong>CNIC</strong></th>
                     <th style="text-align: left;"><strong>{{$med->cnic}}</strong></th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>Present Address</strong></th>
                     <th style="text-align: left;"><strong>{{$med->address}}</strong></th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>Permanent Address</strong></th>
                     <th style="text-align: left;"><strong>{{$med->paddress}}</strong></th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>Relation With Patient</strong></th>
                     <th style="text-align: left;"><strong>{{$med->relation}}</strong></th>
                </tr>
          



                <tr style="background-color:#1B5400;color:white;">
                     <th style="text-align: left;"><strong>Required Attachments:</strong></th>
                     <th style="text-align: left;"><strong></strong></th>
                </tr>
            
                <tr>
                     <th style="text-align: left;"><strong>1. Your CNIC Front</strong></th>
                     <th style="text-align: left;"><strong>  
                     <img src="{{('https://bm.punjab.gov.pk/uploads/cnic/'.$med->fcnic)}}" alt="Image {{$med->fcnic}}" style="max-width:100px;" />
                        <!-- <a href="{{asset('/uploads/cnic/'.$med->fcnic)}}"  target="blank" alt="{{$med->fcnic}}" style="max-width:100px;"> {{$med->fcnic}}</a> -->
                     </strong>
            
              </th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>2. Your CNIC Back</strong></th>
                     <th style="text-align: left;"><strong>
                     <img src="{{('https://bm.punjab.gov.pk/uploads/cnic/'.$med->fcnicback)}}" alt="Image {{$med->fcnicback}}" style="max-width:100px;" />
                     <!-- <a href="{{asset('/uploads/cnic/'.$med->fcnicback)}}"  target="blank" alt="{{$med->fcnicback}}" style="max-width:100px;">{{ $med->fcnicback}}</a><br> -->

                     </strong></th>
                </tr>
</thead>
</table>


@endforeach 
@endif


@if($reg->category == '4')

<table class="table table-bordered red-border text-center">
                <thead>
                <tr style="background-color:#1B5400;color:white;">
                     <th style="text-align: left;"><strong>NEEDY/DISABLED PERSON INFORMATION:</strong></th>
                     <th style="text-align: left;"><strong></strong></th>
                </tr>

                @foreach($disable as $dis) 
                <tr>
                     <th style="text-align: left;"><strong>Your Residence</strong></th>
                     <th style="text-align: left;"><strong>{{$dis->residence}}
                    
                     
                     </strong>
            
              </th>
                </tr>
                                    
                <tr>
                     <th style="text-align: left;"><strong>If Rent, How Much You Pay?</strong></th>
                     <th style="text-align: left;"><strong>{{$dis->houserent}}
                  
                     
                     </strong>
            
              </th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>If You Are UnEmployed, Your Expense Detail</strong></th>
                     <th style="text-align: left;"><strong>{{$dis->expensedetail}}</strong></th>
                </tr>

                <tr>
                     <th style="text-align: left;"><strong>Does the Applicant know any additional skills?</strong></th>
                     <th style="text-align: left;"><strong>{{$dis->skill}}</strong></th>
                </tr>

                <tr>
                     <th style="text-align: left;"><strong>Why You Need Financial Assisstance?</strong></th>
                     <th style="text-align: left;"><strong>{{$dis->need}}</strong></th>
                </tr>

                <tr>
                     <th style="text-align: left;"><strong>Purpose Of Financial Assisstance</strong></th>
                     <th style="text-align: left;"><strong>{{$dis->purpose}}</strong></th>
                </tr>

                <tr>
                     <th style="text-align: left;"><strong>Applicant's/Family Member's Property</strong></th>
                     <th style="text-align: left;"><strong>{{$dis->property}}</strong></th>
                </tr>

                <tr style="background-color:#1B5400;color:white;">
                     <th style="text-align: left;"><strong>Attached Documents:</strong></th>
                     <th style="text-align: left;"><strong></strong></th>
                </tr>
            
                <tr>
                     <th style="text-align: left;"><strong>1. If Widow, Death Certificate Of Husband</strong></th>
                     <th style="text-align: left;"><strong>   
                     <img src="{{('https://bm.punjab.gov.pk/uploads/death/'.$dis->deathcerti)}}" alt="Image {{$dis->deathcerti}}" style="max-width:100px;" />       
                    <!-- <a href="{{asset('/uploads/death/'.$dis->deathcerti)}}"  target="blank" alt="{{$dis->deathcerti}}" style="max-width:100px;"> {{$dis->deathcerti}}</a> -->
                     </strong>
            
              </th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>2.If Disable, Disability Certificate </strong></th>
                     <th style="text-align: left;"><strong>
                     <img src="{{('https://bm.punjab.gov.pk/uploads/disability/'.$dis->disablecerti)}}" alt="Image {{$dis->disablecerti}}" style="max-width:100px;" />  
                     <!-- <a href="{{asset('/uploads/disability/'.$dis->disablecerti)}}"  target="blank" alt="{{$dis->disablecerti}}" style="max-width:100px;">{{ $dis->disablecerti}}</a><br> -->

                     </strong></th>
                </tr>

                <tr>
                     <th style="text-align: left;"><strong>3.Applicant's CNIC Front</strong></th>
                     <th style="text-align: left;"><strong>
                     <img src="{{('https://bm.punjab.gov.pk/uploads/cnic/'.$dis->cnicfront)}}" alt="Image {{$dis->cnicfront}}" style="max-width:100px;" />      
                     
                   
                     </strong>
            
              </th>
                </tr>
                <tr>
                     <th style="text-align: left;"><strong>4.Applicant's CNIC Back</strong></th>
                     <th style="text-align: left;"><strong>
                     <img src="{{('https://bm.punjab.gov.pk/uploads/cnic/'.$dis->backcnic)}}" alt="Image {{$dis->backcnic}}" style="max-width:100px;" />    
                     <!-- <a href="{{asset('/uploads/cnic/'.$dis->backcnic)}}"  target="blank" alt="{{$dis->backcnic}}" style="max-width:100px;">{{ $dis->backcnic}}</a><br> -->

                     </strong></th>
                </tr>

                
</thead>
</table>


@endforeach 
@endif


<tbody>
 </tbody>
  </table>
<br>
  @if(is_null($reg->ddverify))
  <div class="row" style = "margin-top:20px;">
  <div class="col-md-1"></div>
<div class="col-md-6">
<div class="form-group">
<div class="form-group">
<div id="checkbox">
	  <label class = "" for="ddverify"><b>Approved and Forward</b></label>
      <div class="form-check form-check-inline" style="margin-left:30px; line-height: 0.5;"> 
      <input onclick="onlyOne(this);"  onchange="yesnoCheck(this);" class="form-check-input" name="ddverify" type="checkbox" id="ddverify" value="Yes" style="margin-top:-0.25rem">
      <label class="form-check-label" style="padding-left:0.25rem" for="ddverify">{{ __('Yes') }} </label>
      </div>
      <div class="form-check form-check-inline" style="margin-left:30px; line-height: 0.5;"> 
      <input  onclick="onlyOne(this);"  onchange="yesnoCheck(this);" class="form-check-input" name="ddverify" type="checkbox" id="ddverify" value="No" style="margin-top:-0.25rem">
      <label class="form-check-label" style="padding-left:0.25rem" for="ddverify">{{ __('No') }}</label>
     </div>
</div>
</div>
</div>
</div>
</div>


<div class="col-md-6">
<div class="form-group">
<div class="form-group">
          <strong><label class = "required" for="ddremarks" id="remarks" name="remarks" style="display:none">Remarks</label></strong>
          <input type="text" class="form-control" id="ddremarks" name="ddremarks" style="display:none" placeholder="Please enter your remarks">
        </div>
      </div>
</div>
<div class="row">
     <div class="col-md-1"></div>
     <div class="col-md-3 d-flex align-items-center">
         <label for="forwarddate" class="form-label" style="white-space: nowrap; margin-right: 10px;"><strong>Forwarded Date:</strong></label>
         <input type="date" name="ddforwarddate" id="ddforwarddate" class="styled-date">
     </div>
 </div>

 
<button type="submit" class="btn btn-primary" style = "margin-left:40%; margin-bottom:5%" id="submit">Submit</button>
</form> 
         </div>
            </div>
@endif

            <script>
function onlyOne(checkbox) {
  var checkboxes = document.getElementsByName('ddverify')
  checkboxes.forEach((item) => {
      if (item !== checkbox) item.checked = false
  })
}

function yesnoCheck(that) {

if (that.value == "No") {

  document.getElementById("remarks").style.display = "inline-block";
  document.getElementById("ddremarks").style.display = "inline-block";

} else {

  document.getElementById("remarks").style.display = "none";
  document.getElementById("ddremarks").style.display = "none";
}

}
document.getElementById('submit').addEventListener('click', function(event) {
        var checkboxes = document.querySelectorAll('input[name="ddverify"]:checked');
        
        if (checkboxes.length === 0) {
            
            alert('Please select an option for approval');
            event.preventDefault();
        } else {
           
            return true;
        }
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