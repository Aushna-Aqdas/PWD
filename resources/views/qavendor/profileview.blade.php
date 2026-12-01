<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('') }}
        </h2>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-12 lg:px-8">
                <div class="bg-white shadow-xl sm:rounded-lg">
                    <x-jet-welcome />
                    @section('content')
                        <div class="">
                            <header style="background-color:#2d3748;;  padding : 5px;">
                                <nav aria-label="breadcrumb" class="main-breadcrumb">

                                    <!-- <img src="{{ asset('/images/logo.jpg') }}" style="width:45px;height:45px;"> -->

                                    {{-- <a href="{{ route('dashboard') }}"><button class="btn btn-outline-primary">Home</button></a> --}}
                                    {{-- <a href="/index/createregform"><button class="btn btn-outline-primary">Add New Registration Form</button></a> --}}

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
                                {{-- Links for pagination --}}
                                <link
                                    rel="stylesheet"
                                    href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

                                    <script
                                    src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

                                    <script
                                    src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>

                                    <script
                                    src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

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

                            <!-- registration <button> css -->
                            <style>
                                .button {
                                    background-color: #4CAF50;
                                    /* Green */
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

                                        <!-- Grid row -->

                                        <div class="row">

                                            <!-- Grid column -->

                                            <div class="col-md-12">

                                                <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">Old Files
                                                    Record Of Disables</h1>

                                            </div>

                                            <!-- Grid column -->

                                        </div>

                                        <!-- Grid row -->
                                        <form action="/qasearch" method="get" role="search">
                                            {{ csrf_field() }}
                                            <input type="hidden" name="aboard" value="{{$aboard}}">
                                            <div class="input-group pb-3">
                                                <input type="text" class="form-control" name="q"
                                                    placeholder="Search users">
                                                <span class="input-group-btn">
                                                    <button type="submit" class="btn btn-primary text-dark">
                                                        <span>SEARCH</span>
                                                    </button>
                                                </span>
                                            </div>
                                        </form>

                                        <table class="table table-bordered red-border text-center">

                                            <thead>

                                                <tr>
                                                    <th><strong>#</strong></th>
                                                    <th><strong>Picture</strong></th>
                                                    <th><strong>Full Name</strong></th>
                                                    <th><strong>CNIC Number</strong></th>
                                                    <th><strong>District(Board)</strong></th>
                                                    <th><strong>Medical Report</strong></th>
                                                    <th><strong>Certificate</strong></th>
                                                    <th><strong>Uploaded Files by Vendor</strong></th>
                                                    <th style=""><strong>QA Submission</strong></th>
                                                    <th><strong>Action</strong></th>
                                                </tr>

                                            </thead>

                                            <tbody>

                                                @forelse($pwdpinfos as $pwdpinfo)
                                                    <tr>
                                                        <th>{{ $i }}</th>
                                                        <td><img src="{{ asset('/uploads/profileimg/' . $pwdpinfo->image) }}"
                                                                alt="Image {{ $pwdpinfo->image }}"
                                                                style="max-width:100px;" />
                                                        </td>
                                                        <td>{{ $pwdpinfo->firstname }} &nbsp&nbsp {{ $pwdpinfo->lastname }}
                                                        </td>
                                                        <td>{{ $pwdpinfo->cnic }}</a></td>
                                                        <td>
                                                            @foreach ($districts as $district)
                                                                @if ($pwdpinfo->district == $district->id)
                                                                    {{ $district->name }}
                                                                @endif
                                                            @endforeach &nbsp&nbsp
                                                            @foreach ($boards as $board)
                                                                @if ($pwdpinfo->board == $board->id)
                                                                    {{ $board->name }}
                                                                @endif
                                                            @endforeach
                                                        </td>
                                                        <td><a style=" text-decoration: underline; text-decoration-color:cornflowerblue"
                                                                href="{{ asset('/uploadreports/' . $pwdpinfo->reportfile) }}"
                                                                target="blank"
                                                                alt="{{ $pwdpinfo->reportfile }}"style="max-width:100px;">
                                                                Open Medical Report/Assessment Report</a></td>
                                                        <td><a style=" text-decoration: underline; text-decoration-color:cornflowerblue"
                                                                href="{{ asset('/verificationc/certificate/' . $pwdpinfo->reportfile2) }}"
                                                                target="blank"
                                                                alt="{{ $pwdpinfo->reportfile2 }}"style="max-width:100px;">Open
                                                                Certificate</a></td>
                                                        <td>

                                                            @if ($pwdpinfo->all_doc_s == 'YES')
                                                                All Documents Submitted
                                                            @elseif($pwdpinfo->all_doc_s == 'NO')
                                                                <div id="vendor" name="vendor">
                                                                    DC : {{ $pwdpinfo->DC }}<br>
                                                                    AR : {{ $pwdpinfo->AR }}<br>
                                                                    Scanning: {{ $pwdpinfo->Scan }}<br>
                                                                    Indexing: {{ $pwdpinfo->Index }}<br>
                                                                    Profile Picture: {{ $pwdpinfo->Pic }}<br>
                                                                    CNIC Front: {{ $pwdpinfo->CNIC_front }}<br>
                                                                    CNIC Back: {{ $pwdpinfo->CNIC_back }}<br>
                                                                    B-Form: {{ $pwdpinfo->Bform }}<br>
                                                                    Birth Certificate: {{ $pwdpinfo->Bcertificate }}
                                                                </div>
                                                            @else
                                                                previous record not found
                                                            @endif
                                                        </td>

                                                        <div>
                                                            <td>

                                                                @if ($pwdpinfo->qad == 'YES')
                                                                    All Documents Submitted
                                                                    @if($pwdpinfo->re == '1')
                                                                     <a
                                                                        href="/reqa/{{ $pwdpinfo->id }}/{{ $pwdpinfo->board }}">
                                                                        <button class="button"
                                                                            style="background-color:#008CBA; border-radius: 10px">Re QA</button></a>
                                                                            @endif
                                                                @elseif($pwdpinfo->qad == 'NO')
                                                                    <div id="vendor" name="vendor">
                                                                        DC: {{ $pwdpinfo->qdc }}<br>
                                                                        AR: {{ $pwdpinfo->qar }}<br>
                                                                        Scanning: {{ $pwdpinfo->qs }}<br>
                                                                        Indexing: {{ $pwdpinfo->qi }}<br>
                                                                        Profile Picture: {{ $pwdpinfo->qp }}<br>
                                                                        CNIC Front: {{ $pwdpinfo->qcf }}<br>
                                                                        CNIC Back: {{ $pwdpinfo->qcb }}<br>
                                                                        B-Form: {{ $pwdpinfo->qbfo }}<br>
                                                                        Birth Certificate: {{ $pwdpinfo->qbcerti }}
                                                                                @if($pwdpinfo->re == '1')
                                                                     <a
                                                                        href="/reqa/{{ $pwdpinfo->id }}/{{ $pwdpinfo->board }}">
                                                                        <button class="button"
                                                                            style="background-color:#008CBA; border-radius: 10px">Re QA</button></a>
                                                                            @endif
                                                                    </div>
                                                                @else
                                                                    <a
                                                                        href="/qa/{{ $pwdpinfo->id }}/{{ $pwdpinfo->board }}">
                                                                        <button class="button"
                                                                            style="background-color:#008CBA; border-radius: 10px">Form</button></a>
                                                                @endif

                                                            <td>

                                                                <div>

                                                                    @can('user-registration-list')
                                                                        <a
                                                                            href="{{ route('user-registration.show', $pwdpinfo->id) }}">
                                                                            <button class="button"
                                                                                style="background-color:#008CBA; border-radius: 10px">View
                                                                                Details</button></a>
                                                                        <a
                                                                            href="{{ route('vendordashboard.profileedit', $pwdpinfo->id) }}">
                                                                            <button class="button"
                                                                                style="background-color:#008CBA; border-radius: 10px">Edit</button></a>
                                                                    @endcan



                                                                </div>

                                                            </td>

                                                            <?php $i++; ?>

                                                    </tr>



                                                @empty



                                                    <li>No data found</li>
                                                @endforelse

                                            </tbody>
                                        </table>
                                        {{ $pwdpinfos->appends(request()->query())->links() }}
                                    </div>
                                </div>
                                </p>
                            </div>
                        @endsection
                    </div>

                </div>
            </div>




</x-app-layout>
