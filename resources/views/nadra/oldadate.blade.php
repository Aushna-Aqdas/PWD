<x-app-layout>
    <x-slot name="header">
</x-app-layout>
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
        <main class="py-4">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 margin-tb">
                        <div class="pull-left">
                            <h2>List of OLD PWD's of DAB According ADate</h2>
                        </div>
                    </div>
                </div>
                <table class="table table-bordered">
                    <tr>
                        <th>Sr #</th>
                        <th>DAB</th>
                        <th>Appointment Date</th>
                        <th>No. of PWD's</th>
                    </tr>
                    <?php
                        $a = 0;
                    ?>
                    
                    @foreach ($data as $key => $user)
                    <tr>
                        <td>{{ ++$i }}</td>
                                    <td>
                                        @foreach (App\Models\Mboard::all() as $key => $value)
                                            @if ($value->id == $board)
                                            {{ $value->name }}
                                            @endif
                                        @endforeach
                                    </td>
                                    <td>
                                        {{$user->adate}}
                                    </td>
                                    <td>
                                        <?php
                                        $d = date('Y-m-d',strtotime('18 years ago'));
                                            $date = DB::Table('assessmentreports')->
                                                leftJoin('pwdpinfos', function($join) {
                                                    $join->on('pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id');
                                                })
                                                ->leftJoin('appointments', function($join) {
                                                    $join->on('pwdpinfos.id', '=', 'appointments.pwdpinfos_id');
                                                })
                                                ->select('ddate')
                                                ->where('appointments.aboard', $board)
                                                ->where('ddate', $user->adate)
                                                ->where('pwdpinfos.dob','<=',$d)
                                                ->whereNotIn('appointments.pwdpinfos_id', function($query)
                                                    {
                                                        $query->select('pwdpinfos_id')
                                                                ->from('nadradatas');
                                                    })
                                                ->count();
                                        ?>
                                        <form action="/nadra/adatedata" method="get">
                                            @csrf
                                            <input type="hidden" name="board" value="{{$board}}">
                                            <input type="hidden" name="adate" value="{{$user->adate}}">
                                            <input type="submit" class="btn btn-secondary" style="width:100px; cursor: pointer; color:white;" value="{{$date}}">
                                        </form>
                                    </td>
                                </tr>
                    @endforeach
                </table>
                {{-- {!! $data->render() !!} --}}
                {{ $data->appends(request()->query())->links() }}
            </div>
        </main>
</body>
</html>
