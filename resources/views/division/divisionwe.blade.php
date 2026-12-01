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
    <link href="https://fonts.googleapis.com/css?family=Lato:400,700,400italic,700italic" rel="stylesheet"
        type="text/css" />
    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="css/styles.css" rel="stylesheet" />
</head>
<body>
  <style>
      .my-custom-scrollbar {
      position: relative;
      height: 200px;
      overflow: auto;
      }
      .table-wrapper-scroll-y {
      display: block;
      }
  </style>
</body>

<body id="page-top">
    <style>
        .table-wrapper-2 {
          position: relative;
            display: block;
            max-height: 600px;
            overflow-y: auto;
            overflow-x: auto;
            -ms-overflow-style: -ms-autohiding-scrollbar;
            width: 100%;
        }
    </style>
    <?php
    $i = 1;
    ?>
    <div style="line-height: normal; flex-wrap-reverse ">
        <div class="row justify-content-center">
            <div class="col-md-12">

                <div class="card" style="margin-top: 100px">
                    <!-- <div class="card-body" > -->

                    <!------------District Statistics--------->
                    <div class="table-wrapper-2">
                        <table class="table table-bordered center"
                            style="background-color:white;border-color: hsl(0, 0%, 73%);">
                            <thead>
                                @foreach ($users as $user)
                                    <tr>
                                        <th style="background-color:white;color:black;text-align:center;border:1px solid #6286C2"
                                            colspan="10">
                                            <h2> Stats of In-Process DAB Report : PWD's(DAB & TAB)</h2>
                                        </th>
                                @endforeach
                                </tr>
                                <!-- {{ $user->dabtab }} -->
                                {{-- @foreach ($assessmentreports as $assessmentreport)
                             <tr>
                            <th style="background-color:white;color:black;text-align:center;border:1px solid #6286C2" colspan="7">   <h5>Certificate Generated: {{$assessmentreport->totalcerti}}/115</h5></th>
                            @endforeach
                            </tr> --}}
                                <tr class="table-primary sticky-top">
                                    <th style="width:5px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211);"
                                        scope="">#</th>
                                    <th style="width:5px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); "
                                        scope="">DAB/TAB</th>
                                    <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); "
                                        scope="">Old Applications</th>
                                    <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:left;border: solid rgb(86, 155, 211);"
                                        scope="">Old File complete</th>
                                    <!-- <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:left;border: solid rgb(86, 155, 211);" scope="">Total Old File</th> -->
                                    <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); "
                                        scope="">Total Online Applications(TOA)</th>
                                    <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); "
                                        scope="">Pending Applications(PA)</th>
                                    {{-- <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:left;border: solid rgb(86, 155, 211);" scope="">Medical Assessment(MA)</th> --}}
                                    <th colspan="2"
                                        style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); "
                                        scope="">Assessment Report(AR)</th>
                                    <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); "
                                        scope="">Disability Certificate(DC)</th>
                                </tr>
                                <tr class="table-primary sticky-top">
                                    <th style="width:5px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211);  "
                                        scope=""></th>
                                    <th style="width:5px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); "
                                        scope=""></th>
                                    <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); "
                                        scope=""></th>
                                    <!-- <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); " scope=""></th> -->
                                    <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); "
                                        scope=""></th>
                                    <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); "
                                        scope="">Monthy Stats</th>
                                    <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); "
                                        scope="">TOA-MA-OMA=PA</th>
                                    <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); "
                                        scope="">Medical Assessment(MA) <br> TOA-PA-OMA=MA </th>
                                    <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); "
                                        scope="">Other Member's Assessment(OMA) <br> TOA-PA-MA=OMA</th>
                                    <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); "
                                        scope=""></th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($pwd as $mboard)
                                    @if ($mboard->pwdform > 0)
                                        <tr
                                            style="background-color:#3864b1;color:white;text-align:left border: solid black;">
                                        @else
                                        <tr
                                            style="background-color: #0E3E65 ;color:white;text-align:left border: solid black;">
                                    @endif
                                    <?php
                                    $totalnew = 0;
                                    $totalnew += $mboard->pwdform + $mboard->appoc + $mboard->assessreport;
                                    
                                    ?>
                                    @if ($mboard->id == '1')
                                        <th style="text-align:left; border: solid rgb(86, 155, 211);" scope="row">
                                            {{ $i }}</th>
                                        <td style="text-align:left;border: solid rgb(86, 155, 211);">{{ $mboard->name }}
                                        </td>
                                        <td style="text-align:left;border: solid rgb(86, 155, 211);">
                                            {{ $mboard->totalf }}</td>
                                        <td style="text-align:left;border: solid rgb(86, 155, 211);">
                                            {{ $mboard->oldfile }}</td>
                                        <!-- <td style="text-align:left;border: solid rgb(86, 155, 211);"></td> -->
                                        <td style="text-align:left;border: solid rgb(86, 155, 211);">{{ $totalnew }}
                                        </td>
                                        <td style="text-align:left;border: solid rgb(86, 155, 211);">
                                            {{ $mboard->pwdform }}</td>
                                        <td style="text-align:left;border: solid rgb(86, 155, 211);">
                                            {{ $mboard->appoc }}</td>
                                        <td style="text-align:left;border: solid rgb(86, 155, 211);">
                                            {{ $mboard->assessreport }}</td>
                                        <td style="text-align:left;border: solid rgb(86, 155, 211);">
                                            {{ $mboard->certi }}</td>
                                    @else
                                        @if (str_contains($mboard->name, 'THQ') === false)
                                            <th style="text-align:left; border: solid rgb(86, 155, 211);"
                                                scope="row">{{ $i }}</th>
                                            <td style="text-align:left;border: solid rgb(86, 155, 211);">
                                                {{ $mboard->name }}</td>
                                            <td style="text-align:left;border: solid rgb(86, 155, 211);">
                                                {{ $mboard->totalf }}</td>
                                            <td style="text-align:left;border: solid rgb(86, 155, 211);">
                                                {{ $mboard->oldfile }}</td>
                                            <!-- <td style="text-align:left;border: solid rgb(86, 155, 211);"></td> -->
                                            <td style="text-align:left;border: solid rgb(86, 155, 211);">
                                                {{ $totalnew }}</td>
                                            <td style="text-align:left;border: solid rgb(86, 155, 211);">
                                                {{ $mboard->pwdform }}</td>
                                            @if (is_null($mboard->appoc))
                                                <td style="text-align:left;border: solid rgb(86, 155, 211);">0</td>
                                            @else
                                                <td style="text-align:left;border: solid rgb(86, 155, 211);">
                                                    {{ $mboard->appoc }}</td>
                                            @endif
                                            <td style="text-align:left;border: solid rgb(86, 155, 211);">
                                                {{ $mboard->assessreport }}</td>
                                            <td style="text-align:left;border: solid rgb(86, 155, 211);">
                                                {{ $mboard->certi }}</td>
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
