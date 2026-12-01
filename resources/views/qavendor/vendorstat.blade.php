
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
                      
                        overflow-y: auto;
                        overflow-x:  auto;
                        -ms-overflow-style: -ms-autohiding-scrollbar;
                    
                      }
                      </style>
                    <!-- Navigation-->
                   
                    <header class="masthead text-white text-center">
                        {{-- <div class="container d-flex align-items-center flex-column"> --}}
                            <!-- Masthead Avatar Image-->
                            {{-- <img class="masthead-avatar mb-7" src="assets/img/disable.png" alt="" /> --}}
                            <!-- Masthead Heading-->
                            {{-- <div>
                            @include('auth.login')</div> --}}
            
            
            
            
            
            
            
            
            
            
            
            
            
            
                            <!-- Icon Divider-->
                            <div class="divider-custom divider-light">
                                {{-- <div class="divider-custom-line"></div> --}}
                                {{-- <div class="divider-custom-icon"><i class="fas fa-star"></i></div> --}}
                                {{-- <div class="divider-custom-line"></div> --}}
                            </div>
                            
                        {{-- </div> --}}
                    </header>
                    <?php
                    $i = 1;
                   ?>
                                      <div    style="line-height: normal; flex-wrap-reverse ">
                                        <div class="row justify-content-center">
                                            <div class="col-md-5">
                                             
                                                <div class="card" >
                                                   <!-- <div class="card-body" > -->
                        
                                                     <!------------District Statistics--------->
                                                     <div class="table-wrapper-2" style="justify-content: center;">
                          <table class="table table-bordered center" style="background-color:#b9b4a4; width: 100% ">
                          <thead>
                            <tr>
                              @foreach($mboards as $mboards)
                            <th style="background-color:rgb(66, 62, 62);color:white;text-align:center;border:1px solid #6286C2" colspan="3">   <h2>Total Submitted Forms: <a href="/vendordashboard/qavendorprofile/{{$mboards->board}}" style="color: white"> {{$mboards->total}}</a></h2></th>
                       @endforeach
                            </tr>
                            
                            {{-- @foreach($assessmentreports as $assessmentreport)
                             <tr>
                            <th style="background-color:white;color:black;text-align:center;border:1px solid #6286C2" colspan="7">   <h5>Certificate Generated: {{$assessmentreport->totalcerti}}/115</h5></th>
                            @endforeach
                            </tr> --}}
                            <tr class="table-primary sticky-top">
                              <th style="background-color:#ecbc38;color:black;text-align:left " scope="">#</th>
                              <th style="background-color:#ecbc38;color:black;text-align:left"  scope="">Name</th>
                              <th style="background-color:#ecbc38;color:black;text-align:left" scope="">Total</th>
                        
                      
                            </tr>
                          </thead>
                          <tbody>
                            {{-- @foreach($mboards as $mboard) --}}
                            {{-- @if($mboard->pwdform>0) --}}
                          {{-- <tr style="background-color:#f7f8f8;color:rgb(17, 6, 6);text-align:left"> --}}
                          {{-- @else --}}
                          <tr style="background-color: #eeeee5;color:black;text-align:left">
                            {{-- @endif --}}
                            
                              <th style="text-align:left;" scope="row">1</th>
                              
                              <td style="text-align:left;">Missing Profile Pictures</td>
                              @foreach($totalpp as $totalpp)
                              <td style="text-align:left;"><a href="/vendordashboard/missingdataprofileview/Profile Picture/{{$mboards->board}}"> {{$totalpp->pp}} </a></td>
                              @endforeach
                          
                            </tr>
                            <tr style="background-color: #eeeee5;color:black;text-align:left">
                              {{-- @endif --}}
                              
                                <th style="text-align:left;" scope="row">2</th>
                                
                                <td style="text-align:left;">Missing CNIC(Front) + CNIC(Back)</td>
                                @foreach($totalcnicf as $totalcnicf)
                                <td style="text-align:left;"><a href="/vendordashboard/missingdataprofileview/CNIC(Front)/{{$mboards->board}}">{{$totalcnicf->cnicf}}</a>
                                @endforeach +  @foreach($totalcnicb as $totalcnicb)
                                <a href="/vendordashboard/missingdataprofileview/CNIC(Back)/{{$mboards->board}}"> {{$totalcnicb->cnicb}}</a></td> 
                                @endforeach
                            
                              </tr>
                              <tr style="background-color: #eeeee5;color:black;text-align:left">
                                {{-- @endif --}}
                                
                                  <th style="text-align:left;" scope="row">3</th>
                                  
                                  <td style="text-align:left;">Missing B-Forms</td>
                                  @foreach($totalbform as $totalbform)
                                  <td style="text-align:left;"><a href="/vendordashboard/missingdataprofileview/B-Form/{{$mboards->board}}">{{$totalbform->bform}}</a></td>
                                  @endforeach
                              
                                </tr>
                                <tr style="background-color: #eeeee5;colorblack;text-align:left">
                                  {{-- @endif --}}
                                  
                                    <th style="text-align:left;" scope="row">4</th>
                                    
                                    <td style="text-align:left;">Missing Medicalreports/Assessmentreports</td>
                                    @foreach($totalmr as $totalmr)
                                    <td style="text-align:left;"><a href="/vendordashboard/missingdataprofileview/Assessment(Medical Report)/{{$mboards->board}}">{{$totalmr->mr}}</a></td>
                                    @endforeach
                                
                                  </tr>
                                <tr style="background-color: #eeeee5;color:black;text-align:left">
                                  {{-- @endif --}}
                                  
                                    <th style="text-align:left;" scope="row">5</th>
                                    
                                    <td style="text-align:left;">Missing Certificates</td>
                                    @foreach($totaldc as $totaldc)
                                    <td style="text-align:left;"><a href="/vendordashboard/missingdataprofileview/Certificate/{{$mboards->board}}">{{$totaldc->dc}}</a></td>
                                    @endforeach
                                
                                  </tr>
                            <?php $i++; ?>
                            {{-- @endforeach --}}
                            
                           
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
            