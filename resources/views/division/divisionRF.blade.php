<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{asset('css/Bootstrap.min.css')}}">
    <title>Refferal Cases</title>
</head>

<body>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            @foreach ($provinces as $p)
              {{$p->name}}
            @endforeach
          </li>
          <li class="breadcrumb-item">
            @foreach ($division as $p)
            {{$p->name}}
            @endforeach
          </li>
          <li class="breadcrumb-item">
            @foreach ($district as $p)
            {{$p->name}}
            @endforeach
          </li>
          <li class="breadcrumb-item active" aria-current="page">
            @foreach ($board as $p)
            {{$p->name}}
            @endforeach
         </li>
        </ol>
      </nav>
    <div class="container">
        <style>
            .tb {
                border: 1px solid black;
            }
        </style>
        <table class="table table-striped table-light table-hover mt-5">

            <tr>
                <th class="tb">Disability Type</th>
                <th class="tb">Referral Case</th>
                <th class="tb">Resolved Cased</th>
                <th class="tb">Pending Case</th>
            </tr>

            {{-- kjsvkjlj --}}
            <?php $a = 0; ?>
            @for ($b = 1; $b < $types->count() + 1; $b++)
                <tr>
                    <th class="tb"> {{$types[$a]->id}}: {{ $types[$a]->name }}</th>

                    {{-- 2nd col --}}
                    <?php
                    try {
                        $referralcase = DB::table('docforms')
                            ->where('board_id', $data)
                            ->where('typeofd', $types[$a]->id)
                            // ->wherenull('pacremarks')
                            ->wherenotnull('remarks')
                            ->get();
                        $da1 = $referralcase->count();
                    } catch (\Exception $e) {
                        $da1 = '0';
                    }
                    ?>
                    <td class="tb">{{ $da1 }}</td>

                    {{-- 3rd col --}}
                    <?php
                    try {
                        $resolvedrf = DB::table('docforms')
                            ->where('board_id', $data)
                            ->where('typeofd', $types[$a]->id)
                            ->where('pac_approval', '1')
                            ->wherenotnull('pacremarks')
                            ->get();
                        $da2 = $resolvedrf->count();
                        // $data = $d->count();
                    } catch (\Exception $e) {
                        $da2 = '0';
                    }
                    ?>
                    <td class="tb">{{ $da2 }}</td>
                    {{-- 4th col --}}
                    <?php
                    try {
                        $pendingrf = DB::table('docforms')
                            ->where('board_id', $data)
                            ->where('typeofd', $types[$a]->id)
                            ->wherenotnull('remarks')
                            ->wherenull('pacremarks')
                            ->get();
                        $da3 = $pendingrf->count();
                        // $data = $d->count();
                    } catch (\Exception $e) {
                        $da3 = '0';
                    }
                    ?>
                    <td class="tb">{{ $da3 }}</td>
                    <?php
                    $a++;
                    ?>
                </tr>
            @endfor
        </table>
    </div>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
        integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"
        integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
        integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous">
    </script>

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
