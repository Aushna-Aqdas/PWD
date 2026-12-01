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

                        <head>

                            <link rel='stylesheet'
                                href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>

                            <link rel='stylesheet'
                                href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>

                            <link rel='stylesheet'
                                href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'>
                            <link rel="stylesheet" href="/css/style1.css">
                            {{-- Links for pagination --}}
                            <link rel="stylesheet"
                                href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
                            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
                            <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
                            {{-- End Links for pagination --}}
                             <!-- Google tag (gtag.js) -->
                             <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
                             <script>
                               window.dataLayer = window.dataLayer || [];
                               function gtag(){dataLayer.push(arguments);}
                               gtag('js', new Date());
                               gtag('config', 'G-MEJMNHHFKH');
                             </script>
                        </head>

                        </head>

                        <header style="background-color:#2d3748;;  padding : 5px;">
                            <nav aria-label="breadcrumb" class="main-breadcrumb">

                                <!-- <img src="{{ asset('/images/logo.jpg') }}" style="width:45px;height:45px;"> -->

                                {{-- <a href="{{ route('dashboard') }}"><button class="btn btn-outline-primary">Home</button></a> --}}


                            </nav>
                            <!-- registration <button> css -->
                            <style>
                                .button {
                                    border: none;
                                    color: white;
                                    padding: 5px 10px;
                                    text-align: center;
                                    text-decoration: none;
                                    display: inline-block;
                                    font-size: 14px;
                                    margin: 2px 1.5px;
                                    transition-duration: 0.4s;
                                    cursor: pointer;
                                }

                                .button1 {
                                    background-color: white;
                                    color: black;
                                    border: 2px solid #4CAF50;
                                    border-radius: 6px;
                                }

                                .button1:hover {
                                    background-color: #4CAF50;
                                    color: white;
                                    border-radius: 6px;
                                }
                            </style>
                            <!-- <button> registration css -->
                        </header>
                        <?php
                        
                        $i = 1;
                        
                        ?>

                        <div class="container mt-4">
                            <div class="card mb-4">
                                <div class="card-body">
                                    <div class="row">
                                        {{-- <div class="col-md-12">
                                            <a style="align-center"
                                                href="{{ route('consultantdoc.consultantassessmentindex', $aboard) }}"><button
                                                    class="button" style="background-color:#008CBA; border-radius: 10px">Add
                                                    Assessment Report</button></a>
                                        </div> --}}
                                        <div class="col-md-12">
                                            <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">PWDs Vendors
                                                Data for Medical Report</h1>
                                        </div>
                                    </div>

                                    <form action="/searchconsul" method="get" role="search">
                                        {{ csrf_field() }}
                                        <input type="hidden" name="aboard" value="{{ $aboard }}">
                                        <div class="input-group pb-3">
                                            <input type="text" class="form-control" name="q"
                                                placeholder="Search users"> <span class="input-group-btn">
                                                <button type="submit" class="btn btn-primary text-dark">
                                                    <!-- <span class="glyphicon glyphicon-search"></span> -->
                                                    <span>SEARCH</span>
                                                </button>
                                            </span>
                                        </div>
                                    </form>

                                    <table id="myTable" class="table table-bordered red-border text-center">
                                        <thead>
                                            <tr>
                                                <th><strong>#</strong></th>
                                                <th><strong>Picture</strong></th>
                                                <th><strong>CNIC Number</strong></th>
                                                <th><strong>Full Name</strong></th>
                                                <th><strong>Medical Board</strong></th>
                                                <th><strong>Files</strong></th>
                                                <th><strong>Action</strong></th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @forelse ($appointments as $appointment)
                                                <tr>
                                                    <td>{{ $i }}</td>
                                                    <td><img src="{{ asset('/uploads/profileimg/' . $appointment->profilepic) }}"
                                                            alt="Image {{ $appointment->profilepic }}"
                                                            style="max-width:100px;" /></td>
                                                    <td>{{ $appointment->cnic }}</a></td>
                                                    <td>{{ $appointment->name }}</td>

                                                    @forelse ($boards as $board)
                                                        @if ($appointment->mboard_id == $board->id)
                                                            <td>{{ $board->name }}</td>
                                                        @endif
                                                    @empty
                                                        <li>No data found</li>
                                                    @endforelse

                                                    <td>
                                                        <a href="{{ asset('/uploads/oldcertificateimg/' . $appointment->attachment_dc) }}"
                                                            target="blank"alt="{{ $appointment->attachment_dc }}"
                                                            style="max-width:100px;">Click here to view DC</a>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <button>
                                                                <a href="{{ route('spconsultantmrar', $appointment->id) }}"><button
                                                                        class="button"
                                                                        style="background-color:#008CBA; border-radius: 10px">Add
                                                                        Medical Report and Assessment report</button>
                                                                </a>
                                                        </div>
                                                    </td>
                                                    <?php $i++; ?>
                                                </tr>
                                            @empty
                                                <li>No data found</li>
                                            @endforelse
                                            </tbody>
                                    </table>
                                    {{ $appointments->appends(request()->query())->links() }}
                                </div>

                            </div>
                            </p>
                            {{-- script for pagination --}}
                            <script>
                                $(document).ready(function() {
                                    $('#myTable').dataTable();
                                });
                            </script>
                            {{-- End script for pagination --}}
                            <script type="text/javascript" src="jquery.dataTables.js"></script>
                            <script type="text/javascript" src="dataTables.filter.html.js"></script>
                            <script type="text/javascript">
                                $(document).ready(function() {
                                    $('#example').dataTable({
                                        "columnDefs": [{
                                            type: "phoneNumber",
                                            targets: 0
                                        }]
                                    });
                                });
                            </script>
                        @endsection
                    </div>
                </div>
            </div>
</x-app-layout>
