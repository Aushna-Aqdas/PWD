<x-app-layout>
    <x-slot name="header">

        <h2 class="font-semibold text-xl text-gray-800 leading-tight" style="background-color: #0E3E65">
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

        <head>

            <meta charset="UTF-8" />
            <meta http-equiv="X-UA-Compatible" content="IE=edge" />
            <meta name="viewport" content="width=device-width, initial-scale=1.0" />
            <link rel="stylesheet" href="{{asset('css/Bootstrap.min.css')}}">
            <script src="{{asset('js/jquery.slim.min.js')}}"></script>
            <script src="{{asset('js/popper.min.js')}}"></script>
            <script src="{{asset('js/bootstrap.bundle.min.js')}}"></script>
             <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>


            <title>Status</title>
            <style>
                .wrapper {
                    background: #259BDB !important;
                    min-height: 100vh;
                    padding-top: 30px;

                }

                .container-fluid {

                    color: white;
                    background: #259BDB !important;
                    width: 90% !important;

                }

                .image {
                    width: 80px;
                    height: 80px;
                    background: white;
                    border-radius: 50%;
                }

                .image img {
                    width: 100%;
                    height: 100%;
                    border-radius: 50%;
                }

            </style>
            <style>
                .hh-grayBox {

                    margin-bottom: 20px;
                    padding: 35px;
                    margin-top: 20px;
                }

                .pt45 {
                    padding-top: 45px;
                }

                .order-tracking {
                    text-align: center;
                    width: 33.33%;
                    position: relative;
                    display: block;
                }

                .order-tracking .is-complete {
                    display: block;
                    position: relative;
                    border-radius: 50%;
                    height: 30px;
                    width: 30px;
                    border: 0px solid #AFAFAF;
                    background-color: #f9f9f9;
                    margin: 0 auto;
                    transition: background 0.25s linear;
                    -webkit-transition: background 0.25s linear;
                    z-index: 2;
                }
                .order-tracking.not-complete .is-complete{
                    background: red;
                }

                .order-tracking .is-complete:after {
                    display: block;
                    position: absolute;
                    content: '';
                    height: 14px;
                    width: 7px;
                    top: -2px;
                    bottom: 0;
                    left: 5px;
                    margin: auto 0;
                    border: 0px solid #ffffff;
                    border-width: 0px 2px 2px 0;
                    transform: rotate(45deg);
                    opacity: 0;
                }

                .order-tracking.completed .is-complete {
                    border-color: #27aa80;
                    border-width: 0px;
                    background-color: green;
                }

                .order-tracking.completed:nth-child(2) .is-complete:after {

                    border-width: 0px 3px 3px 0;
                    width: 7px;
                    left: 11px;

                    opacity: 1;
                }

                .order-tracking p {
                    color: white;
                    font-size: 16px;
                    margin-top: 8px;
                    margin-bottom: 0;
                    line-height: 20px;
                }

                .order-tracking p span {
                    font-size: 14px;
                }

                .order-tracking.completed p {
                    color: #ffffff;
                }

                .order-tracking::before {
                    content: '';
                    display: block;
                    height: 3px;
                    width: calc(100% - 40px);
                    background-color: white;
                    top: 13px;
                    position: absolute;
                    left: calc(-50% + 20px);
                    z-index: 0;
                }

                .order-tracking:first-child:before {
                    display: none;
                }

                .order-tracking.completed:before {
                    /* background-color: #27aa80; */
                }

                .null-track {
                    /* background-color: #ccc; */
                    color: #555;
                }

                .btn {
                    color: white;
                    padding: 10px;
                    background: #0E3E65;
                    margin-left: 5px;
                    margin-right: 5px;
                }
                .block{
                    display: none;
                }

                label {
                    color: black;
                }
                #education{
                    display: none;
                }
                .table-hidden{
                    display: none;
                }

            </style>
            <style>
                body {
                    font-family: Arial, sans-serif;
                }
                .step{
                    width: 20%;
                }
                .processing {
                    display: none;
                    position: relative;
                    margin-left: 8px;
                    text-align: center;
                   width:100%;
                    
                }
                .processing.active {
                    display: inline-block;
                }
                .loader {
                    border: 4px solid #f3f3f3;
                    border-radius: 50%;
                    border-top: 4px solid #3498db;
                    width: 18px;
                    height: 18px;
                    animation: spin 1s linear infinite;
                    display: inline-block;
                }
                @keyframes spin {
                    0% { transform: rotate(0deg); }
                    100% { transform: rotate(360deg); }
                }
                .country-list {
                    margin-top: 20px;
                }
            </style>
        </head>
        <body>
            <div class="wrapper">

                <div class="container-fluid">
                    {{-- <div class="row">
                        <h1>Step-by-Step check zakat and bisp</h1>

                        <div class="step">
                            <input type="checkbox" id="step1" disabled>
                            <label for="step1">Step 1: Fetch Zakat</label>
                            <span id="processing1" class="processing">
                                <div class="loader"></div>
                                Processing...
                            </span>
                        </div>
                    
                        <div class="step">
                            <input type="checkbox" id="step2" disabled>
                            <label for="step2">Step 2: Fetch BISP</label>
                            <span id="processing2" class="processing">
                                <div class="loader"></div>
                                Processing...
                            </span>
                        </div>
                    
                        
                    
                        <div class="country-list" id="countryList"></div>
                    
                    </div> --}}
                    <div class="row">

                        <div class="col-md-5" style="">
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="image">
                                        @foreach($personal as $key => $value)
                                            
                                        <img src="{{asset('uploads/profileimg/'.$value->image)}}" alt=""></div>
                                        @endforeach
                                </div>
                                <div class="col-md-8 flex flex-col justify-center ">
                                    @foreach($medical as $key => $value)
                                        
                                    <div>
                                        <h6>PCRDP No : {{$value->regnum}}</h6>
                                    </div>
                                    <div>
                                        <h6>Fit To Work : {{$value->fittowork}}</h6>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="row flex flex-col justify-end" style="min-height:300px; ">
                                <div class="col-md-12">

                                    <div class="row" style="">
                                        <div class="col-lg-12 col-md-12 hh-grayBox pt45 pb20">
                                            <div class="row justify-content-between mb-2" style="flex-wrap:nowrap ">
                                                <div class="step">

                                                    <span id="processing1" class="processing" >
                                                        <div class="loader" style="margin-left:-10px"></div>
                                                    </span>
                                                </div>
                                                <div class="step">
                                                <span id="processing2" class="processing" >
                                                    <div class="loader" style="margin-left:-10px"></div>
                                                </span>
                                                </div>
                                                <div class="step">
                                                <span id="processing3" class="processing" >
                                                    <div class="loader" style="margin-left:-10px"></div>
                                                </span>
                                                </div>
                                                <div class="step">
                                                <span id="processing4" class="processing" >
                                                    <div class="loader" style="margin-left:-10px"></div>
                                                </span>
                                                </div>
                                                <div class="step">
                                                <span id="processing5" class="processing" >
                                                    <div class="loader" style="margin-left:-10px"></div>
                                                </span>
                                                </div>
                                            </div>
                                            <div class="row justify-content-between" style="flex-wrap:nowrap;">

                                               
                                                <div class="order-tracking" id="step1">
                                                    <span class="is-complete" style="padding-top:2px;" id="score" ></span>
                                                    <p>BISP (PMT)</p>
                                                </div>

                                                <div class="order-tracking" id="step2">
                                                    
                                                    <span class="is-complete" ></span>
                                                    
                                                    <p>Zakat</p>
                                                </div>
                                                <div class="order-tracking " id="step3">
                                                    <span class="is-complete"></span>
                                                    <p>DRTC</p>
                                                </div>
                                                <div class="order-tracking " id="step4">
                                                    <span class="is-complete"></span>
                                                    <p>Bait-ul-Maal</p>
                                                </div>
                                                <div class="order-tracking " id="step5">
                                                    <span class="is-complete"></span>
                                                    <p>PSPA</p>
                                                </div>

                                            </div>
                                            <div class="row ">
                                                <div class="table mt-5 table-hidden" id="table" >
                                                    <table class="table table-bordered" style="background:#259BDB;text-align:center;">
                                                        <thead>
                                                          <tr>
                                                              <th>Service Name</th>
                                                              <th>Amount</th>
                                                            <th>Service Availed in Year</th>
                                                          </tr>
                                                        </thead>
                                                        <tbody id="tbody">
                                                        </tbody>
                                                      </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="col-md-7 flex justify-center flex-col mb-5">

                            <h5 class="text-center"><B>PWD's Information</B></h5>
                            <div class="row bg-white text-dark flex justify-center py-4 ">
                                <div class="col-8 flex justify-center">
                                    <button class="btn " style="background:#259BDB;" onclick="navigate(this)">Personal Info</button>
                                    <button class="btn" onclick="navigate(this)">Education Info</button>
                                    <button class="btn" onclick="navigate(this)">Medical Info</button>
                                </div>
                            </div>
                            <div class="row bg-white pb-4" id="personal">
                                @foreach($personal as $key => $value)
                                <div class="col-md-4">
                                    <label for="">First Name</label>
                                    <input type="text" class="form-control" value="{{$value->firstname}}" readonly>
                                </div>
                                <div class="col-md-4">
                                    <label for="">Last Name</label>
                                    <input type="text" class="form-control" value="{{$value->lastname}}" readonly>
                                </div>


                                <div class="col-md-4">
                                    <label for="">Relationship</label>
                                    <input type="text" class="form-control" value="{{$value->relationship}}" readonly>
                                </div>
                                <div class="col-md-4">
                                    <label for="">Father_spouse Name</label>
                                    <input type="text" class="form-control" value="{{$value->father_spouse_name}}" readonly>
                                </div>


                                <div class="col-md-4">
                                    <label for="">Gender</label>
                                    <input type="text" class="form-control" value="{{$value->gender}}" readonly>
                                </div>
                                <div class="col-md-4">
                                    <label for="">Age Group</label>
                                    <input type="text" class="form-control" value="{{$value->agegroup}}" readonly>
                                </div>
                                <div class="col-md-12">
                                    <label for="">Permanent Address</label>
                                    <input type="text" class="form-control" value="{{$value->ppaddress}}" readonly>
                                </div>
                                <div class="col-md-12">
                                    <label for="">Current Address</label>
                                    <input type="text" class="form-control" value="{{$value->paddress}}" readonly>
                                </div>
                                <div class="col-md-4">
                                    <label for="">District</label>
                                    <?php  $district =  DB::select("SELECT name from bdistricts where id = $value->district");
                                    if($district == []){
                                        $district = '';
                                    }
                                    else{
                                        $district = $district[0]->name;
                                    }
                                    
                                    ?>
                                    <input type="text" class="form-control" value="{{$district}}" readonly>
                                </div>
                                <div class="col-md-4">
                                    <label for="">Tehsil</label>
                                    <?php  $tehsil =  DB::select("SELECT name from btehsils where id = '$value->tehsil'");

                                    if($tehsil == []){
                                    
                                        $tehsil = '';
                                    }
                                    else{
                                        $tehsil = $tehsil[0]->name;
                                    }
                                    
                                    ?>
                                    <input type="text" class="form-control" value="" readonly>
                                </div>
                                <div class="col-md-4">
                                    <label for="">Phone No</label>
                                    <input type="text" class="form-control" value="{{$value->phone}}" readonly>
                                </div>
                                <div class="col-md-4">
                                    <label for="">Date of Birth</label>
                                    <input type="text" class="form-control" value="{{$value->dob}}" readonly>
                                </div>

                                <div class="col-md-4">
                                    <label for="">Marital Status</label>
                                    <input type="text" class="form-control" value="{{$value->maritalstatus}}" readonly>
                                </div>
                                <div class="col-md-4">
                                    <label for="">No of dependent Family</label>
                                    <input type="text" class="form-control" value="{{$value->depfamily}}" readonly>
                                </div>
                                <div class="col-md-4">
                                    <label for="">Religion</label>
                                    <input type="text" class="form-control" value="{{$value->religion}}" readonly>
                                </div>


                                <div class="col-md-4">
                                    <label for="">Nationality</label>
                                    <input type="text" class="form-control" value="{{$value->nationality}}" readonly>
                                </div>
                                <div class="col-md-4">
                                    <label for="">Registration Date</label>
                                    <input type="text" class="form-control" value="{{$value->regdate}}" readonly>
                                </div>
                                <div class="col-md-12 mt-3 ">
                                    <p class="text-danger mt-2 edit"> Wait, The "Edit" button will be clickable after the completion of the verification</p>
                                   <a class="form-control" href="/basicInformationUpdate/{{$value->id}}"> <button class="bg-primary form-control text-white btn" disabled>EDIT</button></a>
                                </div>
                                @endforeach
                            </div>
                            <div class="row bg-white pb-4 text-dark" id="education">
                                <table class="table">
                                    <thead>
                                      <tr>
                                        <th>#</th>
                                        <th>University Name</th>
                                        <th>Degree Name</th>
                                        <th>Major Subject</th>
                                        <th>Grade</th>
                                        <th>Passing Year</th>
                                      </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($education as $key => $value)
                                      <tr>
                                        <td>1</td>
                                        <td>
                                            <?php
                                            $uniname = DB::select("SELECT name from uninames where id = $value->uniname");
                                            if($uniname == []){
                                                $uniname = '';
                                            }else{
                                                $uniname = $uniname[0]->name;
                                            }
                                            ?>
                                            {{$uniname}}</td>
                                        <td>
                                            <?php
                                            $degreename = DB::select("SELECT name from uninames where id = $value->degreename");
                                            if($degreename == []){
                                                $degreename = '';
                                            }else{
                                                $degreename = $degreename[0]->name;
                                            }
                                            ?>
                                            {{$degreename}}</td>
                                        <td>
                                            <?php
                                            $majorsub = DB::select("SELECT name from uninames where id = $value->majorsub");
                                            if($majorsub == []){
                                                $majorsub = '';
                                            }else{
                                                $majorsub = $majorsub[0]->name;
                                            }
                                            ?>
                                            {{$majorsub}}</td>
                                        <td>{{$value->grade}}</td>
                                        <td>{{$value->passingyear}}</td>
                                      </tr>
                                      @endforeach
                                    </tbody>
                                  </table>
                                  <div class="col-md-12 mt-3 ">
                                    <p class="text-danger mt-2 edit"> Wait, The "Edit" button will be clickable after the completion of the verification</p>
                                    <a class="form-control" href="/educationupdate/{{$value->pwdpinfos_id}}"><button class="bg-primary form-control text-white btn" disabled>EDIT</button></a>
                                </div>  
                            </div>
                            <div class="row bg-white pb-4 text-dark block" id="medical">
                                @foreach($medical as $key => $value)
                                    
                               
                                <div class="col-md-4">
                                    <label for="">Reg District</label>
                                    <?php
                                            $district = DB::select("SELECT name from bdistricts where id = $value->adistrict");
                                            if($district == []){
                                                $district = '';
                                            }else{
                                                $district = $district[0]->name;
                                            }
                                            ?>
                                    <input type="text" class="form-control" value="{{$district}}" readonly>
                                </div>
                                <div class="col-md-4">
                                    <label for="">Reg Board</label>
                                    <?php
                                            $board = DB::select("SELECT name from mboards where id = $value->aboard");
                                            if($board == []){
                                                $board = '';
                                            }else{
                                                $board = $board[0]->name;
                                            }
                                            ?>
                                    <input type="text" class="form-control" value="{{$board}}" readonly>
                                </div>
                                <div class="col-md-4">
                                    <label for="">Reg Date</label>
                                    <input type="text" class="form-control" value="{{$value->adate}}" readonly>
                                </div>
                                <div class="col-md-12">
                                    <label for="">PCRDP No</label>
                                    <input type="text" class="form-control" value="{{$value->regnum}}" readonly>
                                </div>
                                <div class="col-md-4">
                                    <label for="">Disable/Not Disable</label>
                                    <input type="text" class="form-control" value="{{$value->regdep}}" readonly>
                                </div>
                                <div class="col-md-4">
                                    <label for="">Fit to work</label>
                                    <input type="text" class="form-control" value="{{$value->fittowork}}" readonly>
                                </div>
                                <div class="col-md-4">
                                    <label for="">Fit to job</label>
                                    <input type="text" class="form-control" value="{{$value->fitjob}}" readonly>
                                </div>
                                <div class="col-md-4">
                                    <label for="">Prosthesis</label>
                                    <?php
                                    $pro = DB::select("SELECT name from prothesiss where id = '$value->prosthesis'");
                                    if($pro == []){
                                        $pro = '';
                                    }else{
                                        $pro = $pro[0]->name;
                                    }
                                    ?>
                                    <input type="text" class="form-control" value="{{$pro}}" readonly>
                                </div>
                                <div class="col-md-4">
                                    <label for="">Medical Equipment</label>
                                    <?php
                                    $medical = DB::select("SELECT name from mequipments where id = '$value->equipment'");
                                    if($medical == []){
                                        $medical = '';
                                    }else{
                                        $medical = $medical[0]->name;
                                    }
                                    ?>
                                    <input type="text" class="form-control" value="{{$medical}}" readonly>
                                </div>
                                <div class="col-md-4">
                                    <label for="">Type of Disability</label>
                                    <?php
                                    $type = DB::select("SELECT name from typeofds where id = '$value->typeofd'");
                                    if($type == []){
                                        $type = '';
                                    }else{
                                        $type = $type[0]->name;
                                    }
                                    ?>
                                    <input type="text" class="form-control" value="{{$type}}" readonly>
                                </div>
                                <div class="col-md-4">
                                    <label for="">Cause of Disability</label>
                                    <?php
                                    $cause = DB::select("SELECT name from causeofds where id = '$value->causeofd'");
                                    if($cause == []){
                                        $cause = '';
                                    }else{
                                        $cause = $cause[0]->name;
                                    }
                                    ?>
                                    <input type="text" class="form-control" value="{{$cause}}" readonly>
                                </div>
                                <div class="col-md-4">
                                    <label for="">Nature of Disaility</label>
                                    <?php
                                    $nature = DB::select("SELECT name from natureofds where id = '$value->natureofd'");
                                    if($nature == []){
                                        $nature = '';
                                    }else{
                                        $nature = $nature[0]->name;
                                    }
                                    ?>
                                    <input type="text" class="form-control" value="{{$nature}}" readonly>
                                </div>
                                <div class="col-md-12 mt-3 ">
                                    <p class="text-danger mt-2 edit"> Wait, The "Edit" button will be clickable after the completion of the verification</p>
                                    <a class="form-control" href="/medicalupdate/{{$value->pwdpinfos_id}}"> <button class="bg-primary form-control text-white btn" disabled>EDIT</button></a>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <script>
                function navigate(that) {
                    if (that.innerText === 'Education Info') {
                        document.querySelectorAll('.btn').forEach(element => {
                            element.style.background = '#0E3E65';
                        });
                        that.style.background = '#259BDB';
                        document.getElementById('personal').classList.add('block');
                        document.getElementById('medical').classList.add('block');
                        document.getElementById('education').style.display = 'block';

                    } else if (that.innerText === 'Personal Info') {
                        document.querySelectorAll('.btn').forEach(element => {
                            element.style.background = '#0E3E65';
                        });
                        that.style.background = '#259BDB';
                        document.getElementById('personal').classList.remove('block');
                        document.getElementById('medical').classList.add('block');
                        document.getElementById('education').style.display = 'none';
                    } else if (that.innerText === 'Medical Info') {
                        document.querySelectorAll('.btn').forEach(element => {
                            element.style.background = '#0E3E65';
                        });
                        that.style.background = '#259BDB';
                        document.getElementById('personal').classList.add('block');
                        document.getElementById('medical').classList.remove('block');;
                        document.getElementById('education').style.display = 'none';
                    }
                }

            </script>
             <script>
                
                document.addEventListener("DOMContentLoaded", function() {
                    startProcess();
                });
        
                function startProcess() {
                    callApiStep(1);

                }
        
                function callApiStep(step) {
                    const checkbox = document.getElementById(`step${step}`);
                    let processingIndicator = document.getElementById(`processing${step}`);
                    processingIndicator.classList.add('active');
                    
        
                    let apiUrl;
                    switch(step) {
                        case 1:
                        apiUrl = 'https://dpmis.punjab.gov.pk/api/bisp/'+{{auth()->user()->cnic}};
                            break;
                        case 2:
                            
                            apiUrl = 'https://dpmis.punjab.gov.pk/api/zakat/'+{{auth()->user()->cnic}};
                            break;
                        case 3:
                            apiUrl = 'https://dpmis.punjab.gov.pk/api/drtc/'+{{auth()->user()->cnic}};
                            break;
                        case 4:
                            apiUrl = 'https://bm.punjab.gov.pk/bmcheck/'+{{auth()->user()->cnic}};
                            break;
                        case 4:
                            apiUrl = 'https://dpmis.punjab.gov.pk/api/pspacheck/'+{{auth()->user()->cnic}};
                            break;

                            
                        default:
                            apiUrl = '';
                    }
        
                    // Fetch data from the public API
                    fetch(apiUrl)
                        .then(response => response.json())
                        .then(data => {
                            processingIndicator.classList.remove('active');
                           
        
                            // Display the data
                            displayCountries(data, step);
        
                            if (step < 5) {
                                
                                callApiStep(step + 1);
                            } else {
                               document.querySelectorAll('.edit').forEach(item=>{
                                item.display.none;
                               });
                               document.querySelectorAll('.btn').forEach(item=>{
                                item.disabled = false;;
                               });
                            }
                        })
                        .catch(error => {
                            console.log(error);
                            document.getElementById(`processing${step}`).innerText = 'Error Occured';
                            document.getElementById(`processing${step}`).style.color = 'red';
                            // processingIndicator.classList.remove('active');
                            
                            if (step < 5) {
                              callApiStep(step + 1);
                            } else {
                                console.log()
                                document.querySelectorAll('.edit').forEach(item=>{
                                item.style.display = 'none';
                               });
                               document.querySelectorAll('.btn').forEach(item=>{
                                item.disabled = false;;
                               });  
                            }
                        });
                }
        
                function displayCountries(data, step) {
                    
                    const countryList = document.getElementById('countryList');
                    const stepTitle = document.createElement('h2');
                    let titleText;
                    switch(step) {
                        case 1:
                            document.getElementById(`score`).innerText = data.pmT_SCALED;
                            document.getElementById(`step${step}`).classList.add('completed');
                            
                            break;
                        case 2:
                            
                            if(data.length == 0){
                                document.getElementById(`step${step}`).classList.add('completed');
                            }
                            else{
                                lastIndex  = data.length - 1;
                                console.log(data[0].releases_guzara_allowance);
                                if(data[lastIndex].releases_guzara_allowance.length == 0){
                                    document.getElementById(`step${step}`).classList.add('completed');
                                }
                                else{
                                    document.getElementById(`step${step}`).classList.add('not-complete');
                                    let tbody = document.getElementById('tbody');
                                    let tr = document.createElement('tr');
                                    let td1 = document.createElement('td');
                                    let td2 = document.createElement('td');
                                    let td3 = document.createElement('td');
                                    td2.innerText = 'ZAKAT';
                                    td1.innerText = data[lastIndex].releases_guzara_allowance[0].approved_amount;
                                    td3.innerText = data[lastIndex].releases_guzara_allowance[0].complete_financial_year.split(' ')[0];
                                     let date = td3.innerText.split('-');
                                     td3.innerText = date[2]+'-'+date[1]+'-'+date[0];
                                     tr.appendChild(td2);
                                    tr.appendChild(td1);
                                    tr.appendChild(td3);
                                    tbody.appendChild(tr);
                                    document.getElementById('table').classList.remove('table-hidden');
                                }
                            }
                            
                            break;
                            case 3:
                                
                            if(data.length == 0){
                                document.getElementById(`step${step}`).classList.add('completed');
                            }
                            else{
                                lastIndex  = data.length - 1;
                                    document.getElementById(`step${step}`).classList.add('not-complete');
                                    let tbody = document.getElementById('tbody');
                                    let tr = document.createElement('tr');
                                    let td1 = document.createElement('td');
                                    let td2 = document.createElement('td');
                                    let td3 = document.createElement('td');
                                    td2.innerText = 'DRTC';
                                    td1.innerText = data[lastIndex].remarkd;
                                    td3.innerText = data[lastIndex].md.split(' ')[0];
                                     let date = td3.innerText.split('-');
                                     td3.innerText = date[2]+'-'+date[1]+'-'+date[0];
                                     tr.appendChild(td2);
                                     tr.appendChild(td1);
                                    tr.appendChild(td3);
                                    tbody.appendChild(tr);
                                    document.getElementById('table').classList.remove('table-hidden');
                                
                            }
                            
                            break;
                            case 4: 
                            if(data.length == 0){
                                document.getElementById(`step${step}`).classList.add('completed');
                            }
                            else{
                                lastIndex  = data.length - 1;
                                    document.getElementById(`step${step}`).classList.add('not-complete');
                                    let tbody = document.getElementById('tbody');
                                    let tr = document.createElement('tr');
                                    let td1 = document.createElement('td');
                                    let td2 = document.createElement('td');
                                    let td3 = document.createElement('td');
                                    td2.innerText = 'DRTC';
                                    td1.innerText = data[lastIndex].amount;
                                    td3.innerText = data[lastIndex].meeting_date.split(' ')[0];
                                     let date = td3.innerText.split('-');
                                     td3.innerText = date[2]+'-'+date[1]+'-'+date[0];
                                     tr.appendChild(td2);
                                     tr.appendChild(td1);
                                    tr.appendChild(td3);
                                    tbody.appendChild(tr);
                                    document.getElementById('table').classList.remove('table-hidden');
                                
                            }
                            break;
                            case 5: console.log(data);
                        default:
                            titleText = "";
                    }
                    stepTitle.innerText = titleText;
                    const ul = document.createElement('ul');
        
                    let countries;
                    switch(step) {
                        case 1:
                            countries = [data]; // Top 5 countries
                            break;
                        case 2:
                            // Check if data is an array
                            if (Array.isArray(data)) {
                               
                                // Sort by population if data is an array of countries
                                countries =  [data]
                            } else {
                                // Use the data directly if it's a single country
                                countries = [data];
                            }
                            break;
                        case 3:
                            // As it's a single country, display only the first one
                            countries =  data.slice(0, 5);
                            break;
                        default:
                            countries = [];
                    }
        
                    countries.forEach(country => {
                        const li = document.createElement('li');
                        switch(step) {
                            case 1:
                                li.innerText = country[0].name;
                                break;
                            case 2:
                                li.innerText = country.pmT_SCALED;
                                break;
                          
                            default:
                                li.innerText = "";
                        }
                        ul.appendChild(li);
                    });
        
                    countryList.appendChild(stepTitle);
                    countryList.appendChild(ul);
                }
            </script>
        </body>
        @endsection
</x-app-layout>
