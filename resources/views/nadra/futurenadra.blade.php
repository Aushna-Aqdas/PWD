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
                    <div class="col-md-12">
                        <h2 class="pt-2 pb-3 text-center font-bold font-up danger-text">LIST OF PWD's DATA : <b>{{$count}}</b>
                        </h2>
                    </div>
                </div>
                <table class="table table-bordered bg-light">
                    <tr>
                        <th style="text-align:center;"><strong>Sr#</strong></th>
                        <th style="text-align:center;"><strong>Date</strong></th>
                        <th style="text-align:center;"><strong>CNIC</strong></th>
                        <th style="text-align:center;"><strong>First Name</strong></th>
                        <th style="text-align:center;"><strong> Last Name</strong></th>
                        <th style="text-align:center;"><strong>Date Of Birth </strong></th>
                        <th style="text-align:center;"><strong>Gender</strong></th>
                        <th style="text-align:center;"><strong>PCRDP No.</strong></th>
                        <th style="text-align:center;"><strong>New CNIC by Nadra</strong></th>
                        <th style="text-align:center;"><strong>Action</strong></th>
                    </tr>
                    <?php
                        $a = 0;
                        $i = 0;
                    ?>
                    @foreach ($data as $dat)
                                <tr>
                                    <td style="text-align:center;">{{ ++$i }}.</td>
                                    <td style="text-align:center;"> {{ $date }}</td>
                                    <td style="text-align:center;">{{ $dat->cnic }}</td>
                                    <td style="text-align:center;">{{ $dat->fa }}</td>
                                    <td style="text-align:center;"> {{ $dat->la }}</td>
                                    <td style="text-align:center;"> {{ $dat->birth }}</td>
                                    <td style="text-align:center;"> {{ $dat->gen }}</td>
                                      @if($dat->pcrdp != 'PCRDP///-PB-')
                                    <td style="text-align:center;">{{ $dat->pcrdp }} </td>
                                    @elseif(!is_null($dat->pcrdpno))
                                    <td style="text-align:center;">{{ $dat->pcrdpno }} </td>
                                    @else
                                    <td style="text-align:center;">{{ $dat->pcrdp }} </td>
                                    @endif

                                    <td style="text-align:center;"> <input type="number" style=" border:1px solid black;" id="new_cnic" name="new_cnic"></td>
                                    <td style="text-align:center;"><input type="submit" class="btn btn-success" value="Submit"></td>
                                </tr>
                    @endforeach
                </table>
                
                {{ $data->appends(request()->query())->links() }}
            </div>
        </main>
</body>
</html>
