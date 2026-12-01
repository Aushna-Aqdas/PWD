<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Skill Development Center For (PWD) Certificate</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
    <link rel="stylesheet" href="https://kendo.cdn.telerik.com/2017.1.223/styles/kendo.common.min.css" />
    <script src="https://kendo.cdn.telerik.com/2017.1.223/js/jszip.min.js"></script>
    <script src="https://kendo.cdn.telerik.com/2017.1.223/js/kendo.all.min.js"></script>
     <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>

   <link rel="stylesheet" href="{{asset('css/Bootstrap.min.css')}}">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-secondary pb-4">
        <a class="navbar-brand" href="#"></a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav">
            <li class="nav-item active">
              <a class="nav-link btn btn-primary mr-4" href="/nashemantracking">Back </a>
            </li>
            <li class="nav-item">
                <button  class="nav-link btn btn-success text-light" id="pdf-certificate">Download SDC (PWD) Certificate</button>
            </li>
          </ul>
        </div>
      </nav>
    <!-- -------------PDF GENERATEOR --------------- -->
    <div id="example" class="pt-5 pb-5" 
    {{-- style="background-color: #259bdb;" --}}
    >
    <div class="box wide hidden-on-narrow">
    </div>
    <div class="page-container hidden-on-narrow">
        <div class="pdf-page size-a4">
            <page size="A4" style="" class="A4">
            
               <!-- PDF CONTENT START -->
               <div class="certificate" style="width: 1300px;
               height: 790px; padding:68px;">
                    <div class="col-lg-12" >
                        <div class="row ">
                            <div class="col-lg-4">
                                <div class="row mt-4 mb-3">
                                    <div class="col-lg-4">
                                        <div>
                                            <span style="font-weight: 900; font-size:18px; width:50%;"><b>S.R. No.</b></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-8">
                                        <div style="border-bottom: 3px solid black; width:50%;" class="text-center">
                                            <span style="font-size:20px;">{{$pwdpinfos->nas_id}}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="centerimg">
                                    <img  src="{{asset('images/nasheman/bismillah.png')}}" alt="SWD Image " style="max-width:70px;" />
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="row mt-4">
                                    <div class="col-lg-3"></div>
                                    <div class="col-lg-3">
                                        <div>
                                            <span style="font-weight: 900; font-size:18px; "><b>Date:</b></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div style="border-bottom: 3px solid black; " class="text-center">
                                            <span style="font-size:20px;">
                                                @foreach (DB::table('nashemancoursedurations')->get() as $key => $value)
                                                    @if ($pwdpinfos->course_id == $value->id)
                                                        <?php
                                                            $dt = strtotime("$pwdpinfos->registrationdate");
                                                            $duration = $value->name[0];
                                                            echo date("Y-m-d", strtotime("+$duration month", $dt))."\n";
                                                        ?>
                                                    @endif
                                                @endforeach
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-lg-2">
                                <div class="centerimg">
                                    <img  src="{{asset('images/gov2.png')}}" alt="SWD Image " style="max-width:105px;" />
                                </div>
                            </div>
                            <div class="col-lg-8">
                                <div class="" style="text-align: center;">
                                    <span style="font-weight: 900; font-size:30px; border-bottom: 3px solid rgb(11, 116, 60); color:rgb(11, 116, 60);">
                                        <strong>

                                            GOVERNMENT OF THE PUNJAB
                                        </strong>
                                    </span>
                                    <br>
                                    <span style="font-weight: 900; font-size:24px; border-bottom: 3px solid rgb(11, 116, 60);">
                                        DIRECTORATE GENERAL OF SOCIAL WELFARE <br> & BAIT-UL-MAAL
                                    </span>
                                    <br>
                                    <span style="font-weight: 900; font-size:26px; border-bottom: 3px solid rgb(11, 116, 60); color:rgb(11, 116, 60);">
                                        Home For Disabled (SDC(PWD))
                                    </span>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="centerimg">
                                    <img  src="{{asset('images/swd.png')}}" alt="SWD Image " style="max-width:125px; margin-top:-20px;" />
                                </div>
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-lg-3">
                                <h5 style="font-weight: 700;">
                                    This is to certify that 
                                </h5>
                            </div>
                            <div class="col-lg-3 text-center" style="border-bottom: 3px solid black;">
                                <h5>{{$pwdpinfos->firstname}} {{$pwdpinfos->lastname}}</h5>
                            </div>
                            <div class="col-lg-3">
                                <h5 style="font-weight: 700;">
                                    S/o, D/o, W/o:
                                </h5>
                            </div>
                            <div class="col-lg-3 text-center" style="border-bottom: 3px solid black;">
                                <h5>{{$pwdpinfos->father_spouse_name}}</h5>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-lg-3">
                                <h5 style="font-weight: 700;">
                                    Residence
                                </h5>
                            </div>
                            <div class="col-lg-9 " style="border-bottom: 3px solid black;">
                                <h5>
                                    {{$pwdpinfos->paddress}}
                                </h5>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-lg-3">
                                <h5 class="" style="font-weight: 700;">
                                    Name of Course
                                </h5>
                            </div>
                            <div class="col-lg-3 text-center" style="border-bottom: 3px solid black;">
                                <h5 class="">
                                    @foreach (App\Models\NashemanCourse::all() as $key => $value)
                                        @if ($pwdpinfos->course_id == $value->id)
                                            {{$value->name}}
                                        @endif
                                    @endforeach
                                </h5>
                            </div>
                            <div class="col-lg-3">
                                <h5 style="font-weight: 700;">
                                        Duration of Course
                                </h5>
                            </div>
                            <div class="col-lg-3 text-center" style="border-bottom: 3px solid black;">
                                <h5 class="">
                                    @foreach (DB::table('nashemancoursedurations')->get() as $key => $value)
                                        @if ($pwdpinfos->course_id == $value->id)
                                            {{$value->name}}
                                        @endif
                                    @endforeach
                                </h5>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-lg-1">
                                <h5 style="font-weight: 700;">
                                    From
                                </h5>
                            </div>
                            <div class="col-lg-5 text-center" style="border-bottom: 3px solid black;">
                                <h5>
                                    {{$pwdpinfos->registrationdate}}
                                </h5>
                            </div>
                            <div class="col-lg-1">
                                <h5 class="" style="font-weight: 700;">
                                    To
                                </h5>
                            </div>
                            <div class="col-lg-5 text-center" style="border-bottom: 3px solid black;">
                                <h5>
                                    @foreach (DB::table('nashemancoursedurations')->get() as $key => $value)
                                        @if ($pwdpinfos->course_id == $value->id)
                                            <?php
                                                $dt = strtotime("$pwdpinfos->registrationdate");
                                                $duration = $value->name[0];
                                                echo date("Y-m-d", strtotime("+$duration month", $dt))."\n";
                                            ?>
                                        @endif
                                    @endforeach
                                </h5>
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-lg-9">
                                <h5 class="mt-2">
                                    After Completion of This Technical Course, He/She is able to work <br> in any Organization. He/She Bears a good moral character and his <br> performance was quite satisfactory during stay in this institution.
                                </h5>

                            </div>
                            <div class="col-lg-3">
                                <div style="height: 60px;">
                                    
                                </div>
                                <div class="" style="border-top:2px solid black; text-align: center; font-weight:bolder;">
                                    <span>
                                        Deputy Director /Superintendent
                                    </span>
                                    <br>
                                    <span>
                                        Home For Disabled (SDC (PWD))
                                    </span>
                                    <br>
                                    <span>
                                        Township, Lahore
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
               <!-- PDF CONTENT END -->
            </page>
        </div>
    </div>
    
    <div class="responsive-message"></div>

    <style>
        .pdf-page {
            font-family: "DejaVu Sans", "Arial", sans-serif;
        }
    </style>

    <script>
        kendo.pdf.defineFont({
            "DejaVu Sans"             : "https://kendo.cdn.telerik.com/2016.2.607/styles/fonts/DejaVu/DejaVuSans.ttf",
            "DejaVu Sans|Bold"        : "https://kendo.cdn.telerik.com/2016.2.607/styles/fonts/DejaVu/DejaVuSans-Bold.ttf",
            "DejaVu Sans|Bold|Italic" : "https://kendo.cdn.telerik.com/2016.2.607/styles/fonts/DejaVu/DejaVuSans-Oblique.ttf",
            "DejaVu Sans|Italic"      : "https://kendo.cdn.telerik.com/2016.2.607/styles/fonts/DejaVu/DejaVuSans-Oblique.ttf"
        });
    </script>
    <script>
      function getPDF(selector) {
        kendo.drawing.drawDOM($(selector)).then(function(group){
          kendo.drawing.pdf.saveAs(group, 'NashemanCertificate.pdf');
        });
      }
    </script>
<style>
    * {
        box-sizing: border-box;
    }
    body {
          font-family: 'Montserrat', sans-serif;
    }
    page[size="A4"] {  
      width: 1300px;
      height: 790px; 
    }
    page {
      background: white; 
      display: block;
      margin: 0 auto;
    }

</style>

</div>

<script type="text/javascript">
       $('#pdf-certificate').click(function(){
         getPDF('.pdf-page');
       })
</script>
<style>
    .certificate {
        /* background-image: url('images/bg_certificate.jpg'); */
        background: url('images/nasheman/certificate.png');
        background-size: 100% 100%;
        padding: 20px;
        }
    .centerimg img {
        display: block;
        margin-left: auto;
        margin-right: auto;
        }
</style>
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
{{-- ========================================================= --}}
