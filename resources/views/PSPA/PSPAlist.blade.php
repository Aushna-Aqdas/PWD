
<x-app-layout>

    <x-slot name="header" >
   
    @section('content')

<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel 8 User Role and Permission') }}</title>
    <!-- Scripts -->
    <script src="{{ mix('js/app.js') }}" defer></script>
    <!-- Fonts -->
    <link rel="dns-prefetch" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Raleway:300,400,600" rel="stylesheet" type="text/css">
    <!-- Styles -->
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
     <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>
    <style>
       
    </style>
</head>

<body>
    <div id="app">
        <main class="py-4">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12 margin-tb">
                        <div class="pull-left">
                            <h2>PWD's Online Data (After April-2022)</h2>
                        </div>
                    </div>
                </div>
                @if ($message = Session::get('success'))
                <div class="alert alert-success">
                  <p>{{ $message }}</p>
                </div>
                @endif
                <div class="col-lg-12">
                    <div class="row">
                        <div class="col-lg-6">
                            <form action="/pspa/search" method="get" role="search" class="mt-3 mb-3">
                                {{ csrf_field() }}
                                <div class="input-group">
                                    <input type="text" class="form-control" name="q"
                                        placeholder="Search by Name or CNIC"> <span class="input-group-btn">
                                        <button type="submit" class="btn btn-secondary">
                                            Search
                                        </button>
                                    </span>
                                </div>
                            </form>
                        </div>
                        <div class="col-lg-6" class="">
                            <a href="/pspa/excel" class="btn btn-primary mt-3 mb-3" style="width: 200px;">EXCEL FILE</a>
                        </div>
                    </div>
                </div>
                    <table class="table table-bordered">
                        <tr>
                           <th style= "text-align:center;"><strong>Sr#</strong></th>
                           <th style= "text-align:center;"><strong >Full Name</strong></th>
                           <th style= "text-align:center;"><strong >Father Name</strong></th>
                           <th style= "text-align:center;"><strong>Martial Status / Gender</strong></th>
                           <th style= "text-align:center;"><strong>PCRDP / CNIC / Registration Date</strong></th>
                           <th style= "text-align:center;"><strong>Date Of Birth </strong></th>
                           <th style= "text-align:center;"><strong>Qualification</strong></th>
                           <th style= "text-align:center;"><strong>Medical</strong></th>
                           <th style= "text-align:center;"><strong>Permanent Address</strong></th>
                           <th style= "text-align:center;"><strong>Present Address</strong></th>
                           <th style= "text-align:center;"><strong>District / DAB</strong></th>
                            <th style="text-align:center;"><strong>Required Information</strong></th>
                        </tr>
                        <?php $i=1; ?>
                        @foreach ($data as $key => $dat)
                         <tr>
                           <td>{{ $i }}</td>
                           <td style = "text-align:center;">{{$dat->fa}} {{$dat->la}}</td>
                           <td style = "text-align:center;">{{$dat->father_spouse_name}}</td>
                           <td style = "text-align:center;">{{$dat->maritalstatus}} / {{$dat->gen}}</td>
                           <td style = "text-align:center;">
                            <b>PCRDP:</b> <br>
                            {{$dat->regnum}} <br>
                            <b>CNIC:</b> <br>
                            {{$dat->cnic}} <br>
                            <b>Reg. No.</b> <br>
                            {{$dat->reg}} 
                            </td>
                           <td style = "text-align:center;"> {{$dat->birth}}</td>
                           <td style = "text-align:center;"> {{$dat->qualification}}</td>
                           <td style = "text-align:center;">
                            <b>Type: </b> 
                            @foreach ($types as $type)
                                @if($dat->typeofd == $type->id)
                                {{$type->name}}
                                @endif
                            @endforeach
                            <br> 
                            <b>Cause: </b>
                            @foreach ($causes as $cause)
                                @if($dat->causeofd == $cause->id)
                                    {{$cause->name}}
                                @endif
                            @endforeach    
                            <br>
                            <b>Nature: </b>
                            @foreach ($natures as $nature)
                                @if($dat->natureofd == $nature->id)
                                    {{$nature->name}}
                                @endif
                            @endforeach
                             <br>
                            <b>Fit: </b>

                                {{$dat->fittowork}}
                            </td>
                           <td style = "text-align:center;">{{$dat->paddress}}</td>
                           <td style = "text-align:center;">{{$dat->ppaddress}}</td>
                           <td style = "text-align:center;">
                            <b>District:</b> <br>
                            @foreach ($districts as $district)
                                @if($dat->adistrict == $district->id)
                                    {{$district->name}}
                                @endif
                            @endforeach <br>
                            <b>Board:</b> <br>
                            @foreach ($boards as $board)
                                @if($dat->aboard == $board->id)
                                    {{$board->name}}
                                @endif
                            @endforeach
                            </td>
    
                            <form action="/pspa/store" autocomplete="off" class="form" role="form" method="POST">
                                @csrf
                                <input type="hidden" name="pwdpinfo_id" value="{{$dat->pcrdp}}">
                                <input type="hidden" name="organization" value="PSPA">
                            
                           @if ($dat->pwdpinfo_id == $dat->pcrdp)
                           <td>
                            <b>Service: </b>  <br>
                                {{$dat->service}} <br>
                                <b>Issue Date: </b><br>
                                {{$dat->todate}} <br>
                                <b>Valid Date: </b> <br>
                                {{$dat->fromdate}} <br>
                                <button type="submit" class="btn btn-success" readonly>
                                    SUBMITTED
                                </button>
                           </td>
                            @else
                            <td>
                                <b>Service: </b>
                                <select class="form-select" name="service" id="service" required>
                                    <option value="">Select Service</option>
                                    <option value="funds">Funds</option>
                                    <option value="assistivedevices">Assistive devices</option>
                                </select> <br>
                                <b>Issue Date: </b>
                                <input type="date" name="todate"  id="todate" required> <br>
                                <b>Valid Date: </b>
                                <input type="date" name="validdate" id="validdate" required> <br>
                                <button type="submit" class="btn btn-info">
                                    SUBMIT
                                </button> <br>
                               </td>
                                </form>
                            @endif
                           
                         </tr>
                         <?php $i++; ?>
                         @endforeach
                        </table>
    
                    {!! $data->render() !!}
            </div>
        </main>
    </div>
</body>
</html>
@endsection
</x-app-layout>
