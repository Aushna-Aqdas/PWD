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
        </div>
        <head>
         <link rel="stylesheet" href="{{asset('css/Bootstrap.min.css')}}">
          <style> 
          #sidebar{
                          
            min-width:250px;
            max-width:250px;
            min-height:100vh;
            transition:0.5s;
            background:#1e4d72;
            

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
        .some{
          width:calc(86%);
        }
        
        @media screen and (max-width: 900px) {
          .some{
            width:100%;
          }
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
  min-width: 200px;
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
</style>
        </head>
        <body>
          
          <div style="display:flex;" class="container-fluid m-0 p-0">
            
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
                            
                        
                        
                        @if($reg != null || $dist1 != '')
               <li>
                 <div class="dropdown" style="width:210px;">
                   <button class="dropbtn p-0 ml-n2">Update Information<i class="fa fa-caret-down ml-1 "></i></button>
                   <div class="dropdown-content">
                   <a class="" style="color:gray" href="/basicInformationUpdate/{{$pwdpid->id}}">Basic Information</a>
                   <a class="" style="color:gray" href="/userUpdate/{{$pwdpid->id}}">Personal Information</a>
                   <a class="" style="color:gray" href="/educationupdate/{{$pwdpid->id}}">Education Information </a></a>
                   <a class="" style="color:gray" href="/experienceupdate/{{$pwdpid->id}}">Experience Information</a>
                   @if($pwdpid->regdate < '2021-10-01')
                   <a class="" style="color:gray" href="/medicalupdate/{{$pwdpid->id}}">Medical Information</a>
                   @endif
                   </div>
                 </div>
           </li>
               
               @endif
                              @endforeach
                        
                              <li>
                                <div class="dropdown">
                                <button class="dropbtn">DRTC Services  <i class="fa fa-caret-down ml-2 mt-1"></i></button>
                                <div class="dropdown-content">
                                <a class="" style="color:gray" href="{{ route('drtc.certificate') }}">Application Form</a>
                                <a class="" style="color:gray" href="{{ route('DrtcAAccepted') }}">Accepted Applicant</a>
                                <a class="" style="color:gray" href="{{ route('DrtcARejected') }}">Rejected Applicant</a>
                              </div>
                            </div>
                          </li>
                          <li>
                            <a href="/requestDetails">Update Request <br> Tracking</a></li> 
                            @foreach ($pwdpinfo_id as $pwdpid)
                                @if ($reg != null || $dist1 != '')
                                    <li><a href="/concessions">Concessions</a></li>
                                @endif
                            @endforeach
                            
                    </ul>
                </div>
              </div>
             <div  style="background:#383a4f;" class="row p-0 m-0 some">
              <div class="col-2">
                
              </div>
            <div class="col border border-2 border-dark pt-5 ">
                <div  class="row" id="show">
                    <div class="col">
                        <button id="SideBar" class="btn btn-primary mt-n5" type="button">Show Side Bar</button>
                    </div>
                    
                </div>
                <div class="container pt-5 pb-5 card" style="margin-left:-150px;">
                            <div class="d-flex justify-content-center">
                                <h2 class="text-White">Eligibility of PWD for Services</h2>
                            </div>
                            <table class="table table-striped table-primary " >
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Service Name</th>
                                        <th scope="col">Fund Type</th>
                                        <th scope="col">Fund </th>
                                        <th scope="col">Applied Date</th>
                                        <th scope="col">Valid Till Date</th>
                                        <th scope="col">Frequency</th>
                                        <th scope="col">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1; ?>
                                    {{-- concession --}}
                                    @forelse ($concessions as $concession)
                                        <tr>
                                            <th scope="row">{{ $i }}</th>
                                            <td>{{$concession->servicename}}</td>
                                            <td>{{$concession->fundtype}}</td>
                                            <td>{{$concession->fund}}</td>
                                            <td>
                                                {{$concession->applied_date}}
                                            </td>
                                            <td>
                                                {{$concession->validtill_date}}
                                            </td>
                                            <td>{{$concession->frequency}}</td>
                                            <td>
                                                {{$concession->status}}
                                            </td>
                                        </tr>
                                        <?php $i++; ?>
                                        @empty
                                        @endforelse
                                    </tbody>
                                </table>
            </div>
            </div>
            </div>
            </div>
            </div>
            </div>
            <div class="col-2"></div>
            </div>
            
          </div>
        </body>
        <script>
            const sidebar =  document.getElementById('sidebar');
            const SideBar = document.getElementById('SideBar');
            const cancel = document.getElementById('cancel');
            
           SideBar.addEventListener("click",myFunction)
            function myFunction() { 
                        console.log('clicked')
                        sidebar.classList.remove('hide');
                        sidebar.classList.add('show');
                }
            cancel.addEventListener('click',abc)
            function abc(){
                console.log('cancel button is clicked')
                
                sidebar.classList.remove('show');
                sidebar.classList.add('hide');
            }
        </script>
        
        
        <script src="/js/jquery-3.3.1.min.js"></script>
<script src="/js/jquery.steps.js"></script>
<script src="/js/main.js"></script>

 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>

@endsection
        
   



</x-app-layout>