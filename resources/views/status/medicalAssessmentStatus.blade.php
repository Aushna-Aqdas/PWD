<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('') }}
        </h2>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <x-jet-welcome />
                    @section('content')
                        <div class="">
                            <header style="background-color:#2d3748;;  padding : 5px;">
                                <nav aria-label="breadcrumb" class="main-breadcrumb">
                                </nav>
                        </div>
                        <div class="bg-white m-3 p-3" style="min-height: calc(100vh - 75px);">

                            <head>

                                <link rel='stylesheet'
                                    href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>

                                <link rel='stylesheet'
                                    href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>

                                <link rel='stylesheet'
                                    href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'>
                                <link rel="stylesheet" href="/css/style1.css">
                                  <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>
                            </head>
                            </header>

                            <div class="container mt-4">

                                <div class="card mb-4">

                                    <div class="card-body">

                                        <!-- Grid row -->

                                        <div class="row">
                                            <a href="{{url('/assessmentreport/stat',auth()->user()->id)}}" class="btn btn-primary" >Return Back</a>
                                            <!-- Grid column -->

                                            <div class="col-md-12">

                                                <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">Medical Assessment</h1>

                                            </div>
                                            @if ($message = Session::get('success'))
                                                <div class="alert alert-success">
                                                    <p>{{ $message }}</p>
                                                </div>
                                            @endif
                                            <!-- Grid column -->
                                            <form action="/searchmedass" method="get" role="search" class="mb-2">
                                                {{ csrf_field() }}
                                                <div class="input-group">
                                                    <input type="text" class="form-control" name="qq"
                                                        placeholder="Search users"> <span class="input-group-btn">
                                                        <button type="submit" class="btn btn-default">
                                                            Search By CNIC or Email
                                                        </button>
                                                    </span>
                                                </div>
                                            </form>

                                            <div class="col-md-12">
                                                <table class="table table-bordered">
                                                    <tr>
                                                        <th>No.</th>
                                                        <th>Image</th>
                                                        <th>Name</th>
                                                        <th>CNIC</th>
                                                        <th>Email</th>
                                                        {{-- <th>Doctor Name</th> --}}
                                                    </tr>
                                                    @foreach ($med as $key => $user)
                                                        <tr>
                                                            <td>{{ ++$i }}</td>
                                                            <td>
                                                                <img src="{{ asset('/uploads/profileimg/' . $user->image) }}"
                                                                alt="Image {{ $user->image }}"
                                                                style="max-width:100px;" />
                                                            </td>
                                                            <td>
                                                                {{$user->firstname}} {{$user->lastname}}
                                                            </td>
                                                            <td>
                                                                {{$user->cnic}}
                                                            </td>
                                                            <td>
                                                                {{$user->email}}
                                                            </td>
                                                            {{-- <td>
                                                                {{$user->docfname}} {{$user->doclname}}
                                                            </td> --}}
                                                        </tr>
                                                    @endforeach
                                                </table>
                                                <div class="d-flex justify-content-center">
                                                    {!! $med->links() !!}
                                                </div>
                                            </div>

                                        </div>

                                        <!-- Grid row -->

                                    </div>
                                </div>
                                &nbsp;
                            </div>
                        @endsection
                    </div>
                </div>
            </div>

</x-app-layout>
