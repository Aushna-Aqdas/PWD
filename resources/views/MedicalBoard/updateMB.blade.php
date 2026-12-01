
{{-- <x-app-layout>
    <x-slot name="header">
</x-app-layout> --}}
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

</head>
<body>
    <a href="/abdashboard" class="btn btn-success ml-5 mt-3" align="left">BACK</a>
        <main class="py-4">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 margin-tb">
                        <div class="pull-left">
                            <h2>PWD's Update Medical Reports</h2>
                        </div>
                    </div>
                </div>
                @if ($message = Session::get('success'))
                    <div class="alert alert-success">
                        <p>{{ $message }}</p>
                    </div>
                @endif
                <div class="row">
                    <div class="col-lg-12">
                        <div class="row">
                            <div class="col-lg-6">
                                <form action="/sortlistMBbyboard" method="post">
                                    @csrf
                                    <select class="col-xs-12 col-sm-12 col-md-12 form-control" id="board" name="board" onchange='this.form.submit()' required>
                                        <option  class="col-xs-12 col-sm-12 col-md-12" value="">Select Board</option>
                                            @foreach (App\Models\Mboard::all() as $key => $value)
                                                @if ($value->bdistrict_id == auth()->user()->district)
                                                    <option  class="col-xs-12 col-sm-12 col-md-12" value="{{ $value->id }}">
                                                        {{ $value->name }}
                                                    </option>
                                                @endif
                                            @endforeach
                                    </select>
                                </form>
                            </div>
                            <div class="col-lg-6">
                                <form action="/sortMBbycnic" method="get" role="search" class="mb-4" style="padding: 0%; margin:0%;">
                                    {{ csrf_field() }}
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="q" placeholder="Search User By CNIC...!"> <span
                                            class="input-group-btn">
                                            <button type="submit" class="btn btn-default">
                                                <span class="glyphicon glyphicon-search"></span>
                                            </button>
                                        </span>
                                    </div>
                                    <input type="hidden" name="board" value="{{$board}}">
                                    <input type="hidden" name="district" value="{{$userDistrict}}">
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="row">
                        <table class="table table-bordered">
                            <tr>
                                <th>No</th>
                                <th>Image</th>
                                <th>First Name</th>
                                <th>Last Name</th>
                                <th>CNIC</th>
                                <th>Type of Disability</th>
                                <th>Cause of Disability</th>
                                <th>Nature of Disability</th>
                                <th>Fit to Work</th>
                                <th>Board</th>
                                <th>Action</th>
                            </tr>
                            
                            @foreach ($data as $key => $user)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            <td>
                                                {{ $user->image }}
                                            </td>
                                            <td>{{ $user->firstname }}</td>
                                            <td>{{ $user->lastname }}</td>
                                            <td>{{$user->cnic}}</td>
                                            <td>
                                                @foreach (App\Models\Type::all() as $key => $value)
                                                    @if ($value->id == $user->ty)
                                                    {{ $value->name }}
                                                    @endif
                                                @endforeach
                                            </td>
                                            <td>
                                                @foreach (App\Models\Cause::all() as $key => $value)
                                                    @if ($value->id == $user->cd)
                                                    {{ $value->name }}
                                                    @endif
                                                @endforeach
                                            </td>
                                            <td>
                                                @foreach (App\Models\Nature::all() as $key => $value)
                                                    @if ($value->id == $user->nd)
                                                    {{ $value->name }}
                                                    @endif
                                                @endforeach
                                            </td>
                                            <td>
                                                {{$user->fit}}
                                            </td>
                                            <td>
                                                @foreach (App\Models\Mboard::all() as $key => $value)
                                                    @if ($value->id == $user->aboard)
                                                    {{ $value->name }}
                                                    @endif
                                                @endforeach
                                            </td>
                                            
                                            <td>
                                                <a href="/updatembstatus/{{$user->pwdp_id}}">
                                                    <button class="button btn m-1" style="background-color:#008CBA; color:white" >Edit</button>
                                                </a>
                                            </td>
                                        </tr>
                            @endforeach
                        </table>
                        {!! $data->render() !!}

                    </div>
                </div>
            </div>
        </main>
</body>
</html>
