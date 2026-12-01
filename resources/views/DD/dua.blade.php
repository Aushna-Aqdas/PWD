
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
<?php
 $i = 1;
?> 
        <!-- <div class="container"> -->
          
          <!-- <div class="row mt-5"> -->
            
           <!--  <div class="col-6">
              <div class="text-center">
               
                
              </div>
          </div> -->
              <div    style="line-height: 0;  ">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                       @foreach($admissions as $admissions) 
                       @endforeach
                      
                        <div style="overflow-x:auto;" class="card" >
                           <!-- <div class="card-body" > -->

                             <!------------District Statistics--------->
  <table class="table table-bordered center" style="background-color:white;">
  <thead>
    <tr>
    <th style="background-color:white; color:black;text-align:center;border:1px solid #6286C2" colspan="6"><h2>Shelter Homes {{$admissions->total}}/36</h2></th>
    </tr>
    <tr class="table-primary sticky-top">
      <th style="width:1px;background-color:#ebb434;color:black;text-align:left" scope="">#</th>
      <th style="width:5px;height: 5px;  background-color:#ebb434;color:black;text-align:left"  scope="">District Name</th>
      <th style="width:30px;height: 5px;  background-color:#ebb434;color:black;text-align:left" scope="">pending</th>
      <th style="width:30px;height: 5px;  background-color:#ebb434;color:black;text-align:left" scope="">Residents</th>
      <th style="width:30px;height: 5px;  background-color:#ebb434;color:black;text-align:left" scope="">Children</th>
      <th style="width:30px;height: 5px;  background-color:#ebb434;color:black;text-align:left" scope="">Daily Visits</th>
      <th style="width:30px;height: 5px;  background-color:#ebb434;color:black;text-align:left" scope="">Monthly Visits</th>
    </tr>
  </thead>
  <tbody>
  @foreach($districts as $district)  
  @if($district->Resident>0)
  <tr style="background-color: #0E3E65;color:black;text-align:left">
  
  
              @else
              <tr style="background-color: #3864b1;color:white;text-align:left ;border: solid black;">
                @endif
  
      <th style="width:1px;color:white;text-align:left;border: solid rgb(86, 155, 211); " scope="">{{$i}}</th>
      <td style="width:5px;height: 5px;color:white;text-align:left;border: solid rgb(86, 155, 211); " scope="">{{$district->districtsname}}</td>
      <td style="width:5px;height: 5px;color:white;text-align:left;border: solid rgb(86, 155, 211); " scope="">{{$district->pending}}</td>
      <td style="width:5px;height: 5px;color:white;text-align:left;border: solid rgb(86, 155, 211); " scope="">{{$district->Resident}}</td>
      <td style="width:5px;height: 5px;color:white;text-align:left;border: solid rgb(86, 155, 211); " scope="">{{$district->child}}</td>
      <td style="width:5px;height: 5px;color:white;text-align:left;border: solid rgb(86, 155, 211); " scope="">{{$district->visi}}</td>
      <td style="width:5px;height: 5px;color:white;text-align:left;border: solid rgb(86, 155, 211); " scope="">{{$district->visia}}</td>
    </tr>
    <?php $i++; ?>
   @endforeach
  </tbody>
</table>



                             <!------------------>
                                
            
           
                               

                                
            </div>
                            </div>
                        </div>
                    </div>
                </div>
            <!-- </div> -->
           
            <div class="col-3">
                
          </div>
        </div>
    </body>
</html>