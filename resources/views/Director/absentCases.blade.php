<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{asset('css/Bootstrap.min.css')}}">
    <title>Absent Cases</title>
</head>

<body>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                Punjab
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                Absent PWD's Cases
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
                <th class="tb">District</th>
                <th class="tb">Board Name</th>
                <th class="tb">Total Cases</th>
                <th class="tb">Physical Impaired Cases</th>
                <th class="tb">Visual Impaired Cases</th>
                <th class="tb">Hearing Impaired Cases</th>
                <th class="tb">Intellectual Impaired Cases</th>
            </tr>
            @foreach($absents as $abs)
            @if ($abs->totalabs == 0)
            @else
            <tr>
                <td class="tb">{{$abs->dname}}</td>
                <td class="tb">{{$abs->bname}}</td>
                <td class="tb">
                    <a href="/director/abstotal/{{$abs->bid}}">{{$abs->totalabs}}</a>
                </td>
                <td class="tb">
                    <a href="/director/absphycase/{{$abs->bid}}">{{$abs->absphy}}</a>
                </td>
                <td class="tb">
                    <a href="/director/visabcase/{{$abs->bid}}">{{$abs->visab}}</a>
                </td>
                <td class="tb">
                    <a href="/director/hearningabscase/{{$abs->bid}}">{{$abs->hearningabs}}</a>
                </td>
                <td class="tb">
                    <a href="/director/intellectualabscase/{{$abs->bid}}">{{$abs->intellectualabs}}</a>
                </td>
            </tr>
            @endif
            @endforeach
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
