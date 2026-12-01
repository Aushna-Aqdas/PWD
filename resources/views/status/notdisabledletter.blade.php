<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Not Disabled Letter</title>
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
              <a class="nav-link btn btn-primary mr-4" href="
              <?php
              try {
                if(Auth::check()){
                    echo '\status';
                }
                else{
                    echo '\verification';
                }
}

//catch exception
catch(Exception $e) {

}

              ?>
              ">Back </a>
            </li>
            <li class="nav-item">
                <button  class="nav-link btn btn-success text-light" id="pdf-generate">Download Not Disabled Letter</button>
            </li>
          </ul>
        </div>
      </nav>
    <!-- -------------PDF GENERATEOR --------------- -->
    <div id="example" class="pt-5 pb-5" style="background-color: #259bdb;">
    <div class="box wide hidden-on-narrow">
    </div>
    <div class="page-container hidden-on-narrow">
        <div class="pdf-page size-a4">
            <page size="A4" >
               <!-- PDF CONTENT START -->
               <div class="container-fluid ">
                    <div class="row pt-4" >
                        <div class="col-md-2">
                            <img  src="{{asset('images/swd.png')}}" alt="SWD Image " style="margin-left:-5px; margin-top:-15px; max-width:156px;" />
                        </div>
                        <div class="col-md-8">
                            <div style="text-align: center;"> <b style="font-size: 22px;">GOVERNMENT OF THE PUNJAB</b> <br>
                                <span style="font-size: 16px; font-weight:600;">
                                    SOCIAL WELFARE & BAIT-UL-MAAL DEPARTMENT <br>
                                    COUNCIL ON RIGHTS OF <br> PERSON WITH DISABILITY (CRPD)
                                </span>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <img  src="{{asset('images/gov2.png')}}" alt="SWD Image " style=" margin-left: -25px;max-width:130px;"/>
                        </div>
                    </div>
                    <div class="row pt-5">
                        <div class="col-md-1"></div>
                        <div class="col-md-3">
                            <p> <b> No... </b><span>{{$pwdpinfo->id}}</span></p>
                        </div>
                        <div class="col-md-4"></div>
                        <div class="col-md-4">
                            {{-- <p>
                                <b>
                                    Dated...
                                </b>
                                <span>
                                    {{$pwdpinfo->boarddate}}
                                </span>
                            </p> --}}
                            <p><b>Dated...</b><span>{{ \Carbon\Carbon::parse($pwdpinfo->boarddate)->toDateString() }}</span></p>
                        </div>
                    </div>
                    <div class="row pt-5">
                        <div class="col-lg-12">
                            <div style="text-align: center;">
                                <b style="font-size: 22px; border-bottom: 3px solid black;">INTIMATION LETTER</b>
                            </div>
                        </div>
                    </div>
                    <div class="ml-5 mr-5" >
                            <div class="row pt-5">
                                <div class="col-md-12">
                                    <style>
                                        p {
                                            line-height:2.0;
                                        }
                                    </style>
                                    <p>
                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                         Mr. / Miss. / Mst.
                                         <b style=" border-bottom:3px solid black;">{{$pwdpinfo->firstname}} {{$pwdpinfo->lastname}}</b>
                                          S/O / D/O / W/O <b style=" border-bottom:3px solid black;">{{$pwdpinfo->father_spouse_name}}</b>
                                           having CNIC / B-Form No. <b style=" border-bottom:3px solid black;">{{$pwdpinfo->cnic}}</b>
                                            appeared before the District Assessment Board (DAB), District <b style=" border-bottom:3px solid black;">@foreach ($districts as $district)
                                                @if($pwdpinfo->adistrict == $district->id)
                                                    {{$district->name}}
                                                @endif
                                                @endforeach</b>
                                             {{-- on <b style=" border-bottom:3px solid black;">{{$pwdpinfo->boarddate}}</b>. --}}
                                             on <b style=" border-bottom:3px solid black;">{{ \Carbon\Carbon::parse($pwdpinfo->boarddate)->toDateString() }}</b>.
                                             After assessment, under Section
                                             @if (\Carbon\Carbon::parse($pwdpinfo->regdate)->gt(\Carbon\Carbon::parse('2022-12-19')))
                                             27(2)
                                             @else
                                             12(2)
                                            @endif

                                              of the Punjab Empowerment of PWD ACT 2022, the board has declared him/her as <b>“Not-Disabled”</b> person. He/she is not entitled to any benefit meant for Persons with Disabilities (PWDs), envisioned under any law being operative in the field.
                                    </p>
                                    <p>
                                        <b>Remarks:</b>
                                        @if ($pwdpinfo->regdepremarks == NULL || $pwdpinfo->regdepremarks == 'Not Defined' || $pwdpinfo->regdepremarks == '')
                                            Not Defined
                                        @else
                                            {{$pwdpinfo->regdepremarks}}
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="sign" style="margin-left: auto;
                                margin-right: 40px; margin-top:100px">
                                    <h6>
                                        <b>
                                            DEPUTY DIRECTOR / SECRETARY (DAB)
                                        </b>
                                    </h6>
                                    <p>District Assessment Board (DAB)
                                        <br>
                                        @foreach ($boards as $board)
                                                        @if($pwdpinfo->board_id == $board->id)
                                                            {{$board->name}}
                                                        @endif
                                                    @endforeach
                                        <br>
                                    </p>
                                </div>
                            </div>
                            <div class="row pt-5" style="text-align: center;">
                                <span style="font-size: 10px; margin-left:auto; margin-right:auto;" >
                                    This Not Disability Letter has been Generated by MIS, therefore no signature is required & this certificate can be verified at (dpmis.punjab.gov.pk)
                                </span>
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
          kendo.drawing.pdf.saveAs(group, 'NotDisabledLetter.pdf');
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
      width: 790px;
      height: 1000px;
    }
    page {
      background: white;
      display: block;
      margin: 0 auto;
    }

</style>

</div>

<script type="text/javascript">
       $('#pdf-generate').click(function(){
         getPDF('.pdf-page');
       })
</script>
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
