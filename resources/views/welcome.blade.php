
            <!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>PWD's</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/img/icon.png" />
        <!-- Font Awesome icons (free version)-->
        <script src="https://use.fontawesome.com/releases/v5.15.1/js/all.js" crossorigin="anonymous"></script>
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css" />
        <link href="https://fonts.googleapis.com/css?family=Lato:400,700,400italic,700italic" rel="stylesheet" type="text/css" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles.css" rel="stylesheet"/>
          <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>
      
    </head>
    <body id="page-top">
        <style>
              .table-wrapper-2  {
            display: block;
            max-height: 600px;
            overflow-y: auto;
            overflow-x:  auto;
            -ms-overflow-style: -ms-autohiding-scrollbar;
            width: 100%;
          }
          </style>
        <!-- Navigation-->
        <nav class="navbar navbar-expand-lg bg-secondary text-uppercase text-sm-left fixed-top" id="mainNav">
            <div class="container">
                <a class="navbar-brand js-scroll-trigger" href="/" ><i class="fas fa-wheelchair fa-2x"></i>{{"__PWD's"}} </a>
                <button class="navbar-toggler navbar-toggler-right text-uppercase font-weight-bold bg-primary text-white rounded" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                    Menu
                    <i class="fas fa-bars"></i>
                </button>
                <div class="collapse navbar-collapse" id="navbarResponsive">
                    <ul class="navbar-nav ml-auto">
                  
                        
                        @if (Route::has('login'))
                
                        @auth
     
                         {{-- <!-- <li class="nav-item mx-0 mx-lg-1"> <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/dashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a></li> --> --}}
                          <li class="nav-item mx-0 mx-lg-1"> 
                              
                            {{-- <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"> --}}
                         @if(auth()->user()->hasrole('Admin'))
                        <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/admindashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                             @elseif(auth()->user()->hasrole('DD'))
                             <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/dddashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                             @elseif(auth()->user()->hasrole('Medical Board'))
                             <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/MBdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                             @elseif(auth()->user()->hasrole('AMIS'))
                             <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/amisdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                             @elseif(auth()->user()->hasrole('Assessment Board'))
                             <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/abdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                             @elseif(auth()->user()->hasrole('MS DHQ'))
                             <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/abdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                            
                             @elseif(auth()->user()->hasrole('DO Welfare'))
                             <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/abdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                             @elseif(auth()->user()->hasrole('vendor'))
                             <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/filesentrydashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                             @elseif(auth()->user()->hasrole('Directorpcrdp'))
                             <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="/pwddashboard" class="text-sm text-gray-700 underline">Dashboard</a>
                             @elseif(auth()->user()->hasrole('Vocational Trainer'))
                             <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/abdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                             @elseif(auth()->user()->hasrole('tevta'))
                             <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/abdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                             @elseif(auth()->user()->hasrole('QA role'))
                             <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/vendordashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                             
                             @elseif(auth()->user()->hasrole('consultantdoc'))
                             <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/consultantdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                             @else(auth()->user()->hasrole('user'))
                             <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/dashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                            
                             @endif
                         
                         </li>    
                         @else
                    <li class="nav-item mx-0 mx-lg-1"><a  class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ route('login') }}" class="text-sm text-gray-700 underline">Login</a></li>

                        @if (Route::has('register'))
                        <li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ route('register') }}" class="ml-4 text-sm text-gray-700 underline">Register</a></li>
                        @endif
                    @endauth
                
                
            @endif
                    </ul>
                </div>
            </div>
        </nav>
        <!-- Masthead-->
        {{-- <header class="masthead text-white text-center"> --}}
            {{-- <div class="container d-flex align-items-center flex-column"> --}} --}}
                 {{-- Avatar Image --}}
                {{-- <img class="masthead-avatar mb-7" src="assets/img/disable.png" alt="" /> --}}
                {{-- Masthead Heading --}}
                {{-- <div>
                @include('auth.login')</div>
                <!-- Icon Divider-->
                <div class="divider-custom divider-light">
                    <div class="divider-custom-line"></div>
                    <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
                    <div class="divider-custom-line"></div>
                </div>
                
            {{-- </div> --}}
        {{-- </header> --}}
        <?php
        $i = 1;
       ?>
                          <div    style="line-height: normal; flex-wrap-reverse ">
                            <div class="row justify-content-center">
                                <div class="col-md-12">
                                 
                                    <div class="card" style="margin-top: 100px" >
                                       <!-- <div class="card-body" > -->
            
                                         <!------------District Statistics--------->
                                         <div class="table-wrapper-2">
              <table class="table table-bordered center" style="background-color:white;border-color: hsl(0, 0%, 73%);">
              <thead>@foreach($users as $user)
                
                <tr>
                <th style="background-color:white;color:black;text-align:center;border:1px solid #6286C2" colspan="10">   <h2> Stats of In-Process DAB Report : PWD's(DAB & TAB): 38/38</h2></th>
                @endforeach
                </tr>
                <!-- {{$user->dabtab}} -->
                {{-- @foreach($assessmentreports as $assessmentreport)
                 <tr>
                <th style="background-color:white;color:black;text-align:center;border:1px solid #6286C2" colspan="7">   <h5>Certificate Generated: {{$assessmentreport->totalcerti}}/115</h5></th>
                @endforeach
                </tr> --}}
                <tr class="table-primary sticky-top">
                  <th  style="width:5px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211);" scope="">#</th>
                  <th style="width:5px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); "  scope="">DAB/TAB</th>
                  <th  style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); " scope="">Old Applications</th>
                  <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:left;border: solid rgb(86, 155, 211);" scope="">Old File complete</th>
                  <!-- <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:left;border: solid rgb(86, 155, 211);" scope="">Total Old File</th> -->
                  <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); " scope="">Total Online Applications(TOA)</th>
                  <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); " scope="">Pending Applications(PA)</th>
                  {{-- <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:left;border: solid rgb(86, 155, 211);" scope="">Medical Assessment(MA)</th> --}}
                  <th colspan="2" style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); " scope="">Assessment Report(AR)</th>
                  <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); " scope="">Disability Certificate(DC)</th>
                </tr>
                <tr class="table-primary sticky-top">
                  <th style="width:5px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211);  " scope=""></th>
                  <th style="width:5px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); "  scope=""></th>
                  <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); " scope=""></th>
                  <!-- <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); " scope=""></th> -->
                                    <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); " scope=""></th>
                  <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); " scope="">Monthy Stats</th>
                  <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); " scope="">TOA-MA-OMA=PA</th>
                  <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); " scope="">Medical Assessment(MA) <br> TOA-PA-OMA=MA </th>
                  <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); " scope="">Other Member's Assessment(OMA) <br> TOA-PA-MA=OMA</th>
                  <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); " scope=""></th>
                </tr>
              </thead>
              <tbody>
                
                @foreach($pwd as $mboard)
                @if($mboard->pwdform>0)
              <tr style="background-color:#3864b1;color:white;text-align:left border: solid black;">
              @else
              <tr style="background-color: #0E3E65 ;color:white;text-align:left border: solid black;">
                @endif
                <?php 
                $totalnew = 0;
                $totalnew += $mboard->pwdform + $mboard->appoc + $mboard->assessreport ;
                
                ?>
                @if($mboard->id=='1')
                
               
                  <th style="text-align:left; border: solid rgb(86, 155, 211);" scope="row">{{$i}}</th>
                   <td style="text-align:left;border: solid rgb(86, 155, 211);">{{$mboard->name}}</td>
                  <td style="text-align:left;border: solid rgb(86, 155, 211);">{{$mboard->totalf}}</td>
                  <td style="text-align:left;border: solid rgb(86, 155, 211);">{{$mboard->oldfile}}</td>
                  <!-- <td style="text-align:left;border: solid rgb(86, 155, 211);"></td> -->
                  <td style="text-align:left;border: solid rgb(86, 155, 211);">{{$totalnew}}</td>
                  <td style="text-align:left;border: solid rgb(86, 155, 211);">{{$mboard->pwdform}}</td>
                  <td style="text-align:left;border: solid rgb(86, 155, 211);">{{$mboard->appoc}}</td>
                  <td style="text-align:left;border: solid rgb(86, 155, 211);">{{$mboard->assessreport}}</td>
                  <td style="text-align:left;border: solid rgb(86, 155, 211);">{{$mboard->certi}}</td>
                  @else
                  @if(str_contains($mboard->name, 'THQ') === false && $mboard->id != '34' && $mboard->id != '36'  ) 
                  <th style="text-align:left; border: solid rgb(86, 155, 211);" scope="row">{{$i}}</th>
                  <td style="text-align:left;border: solid rgb(86, 155, 211);">{{$mboard->name}}</td>
                  <td style="text-align:left;border: solid rgb(86, 155, 211);">{{$mboard->totalf}}</td>
                  <td style="text-align:left;border: solid rgb(86, 155, 211);">{{$mboard->oldfile}}</td>
                  <!-- <td style="text-align:left;border: solid rgb(86, 155, 211);"></td> -->
                  <td style="text-align:left;border: solid rgb(86, 155, 211);">{{$totalnew}}</td>
                  <td style="text-align:left;border: solid rgb(86, 155, 211);">{{$mboard->pwdform}}</td>
                    @if(is_null($mboard->appoc))
                    <td style="text-align:left;border: solid rgb(86, 155, 211);">0</td>
                    @else
                  <td style="text-align:left;border: solid rgb(86, 155, 211);">{{$mboard->appoc}}</td>
                  @endif
                  <td style="text-align:left;border: solid rgb(86, 155, 211);">{{$mboard->assessreport}}</td>
                  <td style="text-align:left;border: solid rgb(86, 155, 211);">{{$mboard->certi}}</td>
                  @endif
                  @endif
                </tr>
                <?php $i++; ?>
                @endforeach
                
               
              </tbody>
            </table>
            
        </div>
            
                                         <!------------------>
                                            
                        
                                          
                        </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                </div>
            </div>
        </div>
        <!-- Bootstrap core JS-->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Third party plugin JS-->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>
        <!-- Contact form JS-->
        <script src="assets/mail/jqBootstrapValidation.js"></script>
        <script src="assets/mail/contact_me.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
    </body>
</html>
