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
        .table-wrapper-2 {
            display: block;
            max-height: 600px;
            overflow-y: auto;
            overflow-x: auto;
            -ms-overflow-style: -ms-autohiding-scrollbar;
            width: 100%;
        }
    </style>
    <!-- Navigation-->
    <nav class="navbar navbar-expand-lg bg-secondary text-uppercase text-sm-left fixed-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand js-scroll-trigger" href="/"><i
                    class="fas fa-wheelchair fa-2x"></i>{{ "__PWD's" }} </a>
            <button
                class="navbar-toggler navbar-toggler-right text-uppercase font-weight-bold bg-primary text-white rounded"
                type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive"
                aria-expanded="false" aria-label="Toggle navigation">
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
                                @if (auth()->user()->hasrole('Admin'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                        href="{{ url('/admindashboard') }}"
                                        class="text-sm text-gray-700 underline">Dashboard</a>
                                @elseif(auth()->user()->hasrole('DD'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                        href="{{ url('/dddashboard') }}"
                                        class="text-sm text-gray-700 underline">Dashboard</a>
                                @elseif(auth()->user()->hasrole('Medical Board'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                        href="{{ url('/MBdashboard') }}"
                                        class="text-sm text-gray-700 underline">Dashboard</a>
                                @elseif(auth()->user()->hasrole('AMIS'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                        href="{{ url('/amisdashboard') }}"
                                        class="text-sm text-gray-700 underline">Dashboard</a>
                                @elseif(auth()->user()->hasrole('Assessment Board'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                        href="{{ url('/abdashboard') }}"
                                        class="text-sm text-gray-700 underline">Dashboard</a>
                                @elseif(auth()->user()->hasrole('MS DHQ'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                        href="{{ url('/abdashboard') }}"
                                        class="text-sm text-gray-700 underline">Dashboard</a>
                                @elseif(auth()->user()->hasrole('DO Welfare'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                        href="{{ url('/abdashboard') }}"
                                        class="text-sm text-gray-700 underline">Dashboard</a>
                                @elseif(auth()->user()->hasrole('vendor'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                        href="{{ url('/filesentrydashboard') }}"
                                        class="text-sm text-gray-700 underline">Dashboard</a>
                                @elseif(auth()->user()->hasrole('Directorpcrdp'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="/pwddashboard"
                                        class="text-sm text-gray-700 underline">Dashboard</a>
                                @elseif(auth()->user()->hasrole('Vocational Trainer'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                        href="{{ url('/abdashboard') }}"
                                        class="text-sm text-gray-700 underline">Dashboard</a>
                                @elseif(auth()->user()->hasrole('tevta'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                        href="{{ url('/abdashboard') }}"
                                        class="text-sm text-gray-700 underline">Dashboard</a>
                                @elseif(auth()->user()->hasrole('QA role'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                        href="{{ url('/vendordashboard') }}"
                                        class="text-sm text-gray-700 underline">Dashboard</a>
                                @elseif(auth()->user()->hasrole('consultantdoc'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                        href="{{ url('/consultantdashboard') }}"
                                        class="text-sm text-gray-700 underline">Dashboard</a>
                                @else(auth()->user()->hasrole('user'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                        href="{{ url('/dashboard') }}"
                                        class="text-sm text-gray-700 underline">Dashboard</a>
                                @endif

                            </li>
                        @else
                            <li class="nav-item mx-0 mx-lg-1"><a
                                    class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ route('login') }}" class="text-sm text-gray-700 underline">Login</a></li>

                            @if (Route::has('register'))
                                <li class="nav-item mx-0 mx-lg-1"><a
                                        class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                        href="{{ route('register') }}"
                                        class="ml-4 text-sm text-gray-700 underline">Register</a></li>
                            @endif
                        @endauth


                    @endif
                </ul>
            </div>
        </div>
    </nav>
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

                                <tr>
                                    <th style="background-color:white;color:black;text-align:center;border:1px solid #6286C2"
                                        colspan="20">
                                        <h2>THQ DASHBOARD</h2>
                                    </th>

                                </tr>



                                <tr class="table-primary sticky-top">
                                    <th rowspan="3"
                                        style="width:5px;height: 5px;background-color:#ebb434;color:black;text-align:center; border: solid rgb(86, 155, 211);"
                                        scope="">Sr#</th>
                                    <th rowspan="3"
                                        style="width:5px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); "
                                        scope="">District</th>
                                    <th rowspan="3"
                                        style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); "
                                        scope="">Tehsil</th>
                                    <th colspan="2"
                                        style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); "
                                        scope="">OLD DATA</th>
                                    <th colspan="6"
                                        style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); "
                                        scope="">LIVE DATA</th>
                                </tr>

                                <tr class="table-primary sticky-top">
                                    <th rowspan="2"
                                        style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); "
                                        scope="">Upload Files</th>
                                    <th rowspan="2"style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); "
                                        scope="">Issued Disability Certificates</th>
                                    <th rowspan="2"style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); "
                                        scope="">Board Date</th>
                                    <th rowspan="2"style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); "
                                        scope="">Issued Certificates</th>
                                    <th colspan="2"
                                        style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); "
                                        scope="">Upload Files</th>
                                    <th colspan="2"
                                        style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); "
                                        scope="">Data Entry</th>
                                </tr>

                                <tr class="table-primary sticky-top">
                                    <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); "
                                        scope="">Month-Wise Files</th>
                                    <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); "
                                        scope="">Total Files</th>
                                    <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); "
                                        scope="">Month-Wise Files</th>
                                    <th style="width:30px;height: 5px;background-color:#ebb434;color:black;text-align:center;border: solid rgb(86, 155, 211); "
                                        scope="">Total DC Entered</th>
                                </tr>

                            </thead>

                            <tbody>


                                <tr style="background-color:#3864b1;color:white;text-align:left border: solid black;">
                                  <tr
                                  style="background-color: #0E3E65 ;color:white;text-align:left border: solid black;">
                                      <th style="text-align:center; border: solid rgb(86, 155, 211);"
                                          scope="row">
                                      </th>
                                      <td style="text-align:center;border: solid rgb(86, 155, 211);">
                                      </td>
                                      <td style="text-align:center;border: solid rgb(86, 155, 211);">
                                      </td>

                                      <?php
                                      $thqs_thqov = $thqs_thqovl = $thqs_thqm = $thqs_thqsv = $thqs_thqml = $thqs_thqsvl= $thqwordCount = 0;
                                      foreach ($thq as $th) {
                                          $wCount = DB::table('thqs')
                                              ->leftJoin('pwdpinfos', 'pwdpinfos.cnic', '=', 'thqs.cnic')
                                              ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
                                              ->where('board', $th->board)
                                              ->wherenotnull('assessmentreports.regn')
                                              ->whereNotIn('thqs.user_id', [2169, 2494, 2629, 3132, 3480, 3481, 8724, 9823, 9824, 10198, 10547, 13931, 13935, 13936, 19390, 19391, 19689, 20429, 20963, 20970, 20972, 20973, 32972, 34227, 45020, 65763, 74047, 74693, 74744, 78538, 81719, 81726, 97579, 97595, 97801, 108159, 108169, 109342, 114523, 114538, 114551, 116540, 119890, 122374, 122689, 122694, 126363, 126368, 126406, 126411, 127649, 132879, 133074, 133102, 139310, 148726, 148732, 12346403, 12347031, 1234574357, 1234583049, 1234585040, 1234591710, 1234596766, 18152, 18153, 18149, 18147, 18145, 1234707392])
                                              ->select('assessmentreports.regn')
                                              ->count();
                                          $thqwordCount += $wCount;
                                          $thqs_thqov += $th->thqov;
                                          $thqs_thqovl += $th->thqovl;
                                          $thqs_thqm += $th->thqm;
                                          $thqs_thqsv += $th->thqsv;
                                          $thqs_thqml += $th->thqml;
                                          $thqs_thqsvl += $th->thqsvl;
                                        }
                                      ?>

                                      <td style="text-align:center;border: solid rgb(86, 155, 211);">
                                          {{ $thqs_thqov }}</td>
                                      <td style="text-align:center;border: solid rgb(86, 155, 211);">
                                          {{ $thqs_thqovl }}</td>
                                      <td style="text-align:center;border: solid rgb(86, 155, 211);">
                                         {{-- date --}}
                                      </td>
                                      <td style="text-align:center;border: solid rgb(86, 155, 211);">
                                          {{ $thqwordCount }}
                                        </td>
                                      <td style="text-align:center;border: solid rgb(86, 155, 211);">
                                          {{ $thqs_thqm }}</td>
                                      <td style="text-align:center;border: solid rgb(86, 155, 211);">
                                          {{ $thqs_thqsv }}</td>
                                      <td style="text-align:center;border: solid rgb(86, 155, 211);">
                                          {{ $thqs_thqml }}</td>
                                      <td style="text-align:center;border: solid rgb(86, 155, 211);">
                                          {{ $thqs_thqsvl }}</td>
                                </tr>
                                <tr
                                    style="background-color: #0E3E65 ;color:white;text-align:left border: solid black;">

                                    @foreach ($thq as $thqs)
                                        <th style="text-align:center; border: solid rgb(86, 155, 211);"
                                            scope="row">{{ $i }}</th>
                                        <td style="text-align:center;border: solid rgb(86, 155, 211);">
                                            @foreach ($district as $dist)
                                                @if ($thqs->district == $dist->id)
                                                    {{ $dist->name }}
                                                @endif
                                            @endforeach
                                        </td>
                                        <td style="text-align:center;border: solid rgb(86, 155, 211);">
                                            @foreach ($tehsil as $teh)
                                                @if ($thqs->board == $teh->id)
                                                    {{ $teh->name }}
                                                @endif
                                            @endforeach
                                        </td>

                                        <?php
                                        $da = now()->format('Y-m');
                                        $y = now()->format('Y');
                                        $m = date('F');
                                        $schdate = DB::table('schedules')
                                            ->where('board_id', $thqs->board)
                                            ->select('start_datetime')
                                            ->distinct()
                                            ->where('start_datetime', 'like', $da . '%')
                                            ->where('title', 'not like', '%0%')
                                            ->get();
                                        $issuece = DB::table('tolddatas')
                                            ->where('board_tab', $thqs->board)
                                            ->select('registered_certificate')
                                            ->where('month', '=', $m)
                                            ->where('year', '=', $y)
                                            ->get();
                                        $isc = DB::table('thqs')
                                            ->leftJoin('pwdpinfos', 'pwdpinfos.cnic', '=', 'thqs.cnic')
                                            ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
                                            ->where('board', $thqs->board)
                                            ->wherenotnull('assessmentreports.regn')
                                            ->whereNotIn('thqs.user_id', [2169, 2494, 2629, 3132, 3480, 3481, 8724, 9823, 9824, 10198, 10547, 13931, 13935, 13936, 19390, 19391, 19689, 20429, 20963, 20970, 20972, 20973, 32972, 34227, 45020, 65763, 74047, 74693, 74744, 78538, 81719, 81726, 97579, 97595, 97801, 108159, 108169, 109342, 114523, 114538, 114551, 116540, 119890, 122374, 122689, 122694, 126363, 126368, 126406, 126411, 127649, 132879, 133074, 133102, 139310, 148726, 148732, 12346403, 12347031, 1234574357, 1234583049, 1234585040, 1234591710, 1234596766, 18152, 18153, 18149, 18147, 18145, 1234707392])
                                            ->select('assessmentreports.regn')
                                            ->get();
                                        $wordCount = $isc->count();
                                        ?>

                                        <td style="text-align:center;border: solid rgb(86, 155, 211);">
                                            {{ $thqs->thqov }}</td>
                                        <td style="text-align:center;border: solid rgb(86, 155, 211);">
                                            {{ $thqs->thqovl }}</td>
                                        <td style="text-align:center;border: solid rgb(86, 155, 211);">
                                            @foreach ($schdate as $sch)
                                                <?php
                                                $ss = substr($sch->start_datetime, 0, 10);
                                                
                                                ?>
                                                {{ $ss }}
                                                <br>
                                            @endforeach
                                        </td>
                                        <td style="text-align:center;border: solid rgb(86, 155, 211);">
                                            {{ $wordCount }}</td>
                                        <td style="text-align:center;border: solid rgb(86, 155, 211);">
                                            {{ $thqs->thqm }}</td>
                                        <td style="text-align:center;border: solid rgb(86, 155, 211);">
                                            {{ $thqs->thqsv }}</td>
                                        <td style="text-align:center;border: solid rgb(86, 155, 211);">
                                            {{ $thqs->thqml }}</td>
                                        <td style="text-align:center;border: solid rgb(86, 155, 211);">
                                            {{ $thqs->thqsvl }}</td>

                                        <?php $i++; ?>
                                </tr>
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
</body>

</html>
