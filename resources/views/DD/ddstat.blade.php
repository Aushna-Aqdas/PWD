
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
                                            <div class="col-md-12">
                                             
                                                <div class="card" >
                                                   <!-- <div class="card-body" > -->
                        
                                                     <!------------District Statistics--------->
                                                     <div class="table-wrapper-2" style="justify-content: center;">
                          <table class="table table-bordered center" style="background-color:white; width: 100% ">
                          <thead>@foreach($users as $user)
                            @foreach($us as $us)
                            <tr>
                            <th style="background-color:white;color:black;text-align:center;border:1px solid #6286C2" colspan="7">   <h2>PWD's(DAB & TAB) in District: {{$user->dabtab}}/{{$us->dabtab}}</h2></th>
                            @endforeach
                             @endforeach
                            </tr>
                            
                            {{-- @foreach($assessmentreports as $assessmentreport)
                             <tr>
                            <th style="background-color:white;color:black;text-align:center;border:1px solid #6286C2" colspan="7">   <h5>Certificate Generated: {{$assessmentreport->totalcerti}}/115</h5></th>
                            @endforeach
                            </tr> --}}
                            <tr class="table-primary sticky-top">
                              <th style="background-color:#0E3E65;color:white;text-align:left " scope="">#</th>
                              <th style="background-color:#0E3E65;color:white;text-align:left"  scope="">DAB/TAB</th>
                              <th style="background-color:#0E3E65;color:white;text-align:left" scope="">Old Forms</th>
                              <th style="background-color:#0E3E65;color:white;text-align:left" scope="">Submitted Forms</th>
                              <th style="background-color:#0E3E65;color:white;text-align:left" scope="">Medical Reports</th>
                              <th style="background-color:#0E3E65;color:white;text-align:left" scope="">Assessment Reports</th>
                              <th style="background-color:#0E3E65;color:white;text-align:left" scope="">Certificate</th>
                      
                            </tr>
                           
                          </thead>
                          <tbody>
                            @foreach($mboards as $mboard)
                            @if($mboard->pwdform>0)
                          <tr style="background-color:#f7f8f8;color:rgb(17, 6, 6);text-align:left">
                          @else
                          <tr style="background-color: #6286C2;color:black;text-align:left">
                            @endif
                            
                            @if($mboard->id=='1')
                            <th style="text-align:left; border: solid rgb(86, 155, 211);" scope="row">{{$i}}</th>
                             <td style="text-align:left;border: solid rgb(86, 155, 211);">{{$mboard->name}}</td>
                            <td style="text-align:left;border: solid rgb(86, 155, 211);">{{$mboard->totalf}}</td>
                            <td style="text-align:left;border: solid rgb(86, 155, 211);">{{$mboard->pwdform}}</td>
                            <td style="text-align:left;border: solid rgb(86, 155, 211);">{{$mboard->medicalform}}</td>
                            <td style="text-align:left;border: solid rgb(86, 155, 211);">{{$mboard->assessreport}}</td>
                            <td style="text-align:left;border: solid rgb(86, 155, 211);">{{$mboard->certi}}</td>
                            @else
                            <th style="text-align:left; border: solid rgb(86, 155, 211);" scope="row">{{$i}}</th>
                            <td style="text-align:left;border: solid rgb(86, 155, 211);">{{$mboard->name}}</td>
                            <td style="text-align:left;border: solid rgb(86, 155, 211);">{{$mboard->total}}</td>
                            <td style="text-align:left;border: solid rgb(86, 155, 211);">{{$mboard->pwdform}}</td>
                            <td style="text-align:left;border: solid rgb(86, 155, 211);">{{$mboard->medicalform}}</td>
                            <td style="text-align:left;border: solid rgb(86, 155, 211);">{{$mboard->assessreport}}</td>
                            <td style="text-align:left;border: solid rgb(86, 155, 211);">{{$mboard->certi}}</td>
                            @endif
                              {{-- <td style="text-align:left;"></td> --}}
                             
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

                     <!-- Google tag (gtag.js) -->
                     <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
                     <script>
                       window.dataLayer = window.dataLayer || [];
                       function gtag(){dataLayer.push(arguments);}
                       gtag('js', new Date());
                       gtag('config', 'G-MEJMNHHFKH');
                     </script>
                </body>
            </html>
            