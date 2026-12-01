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
                        </div>
                        <div class="bg-white m-3 p-3" style="min-height: calc(100vh - 75px);">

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


                            <head>

                            </head>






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

                                        <!-- Grid row -->

                                        <div class="row">

                                            <!-- Grid column -->

                                            <div class="col-md-12">

                                                <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">Assessment
                                                    Reports by Board</h1>

                                            </div>
                                            <a href="{{ route('assessment.export') }}">
    <button class="btn btn-success" style="border-radius: 8px; padding: 8px 16px; font-weight: bold;">
        📥 Download Excel
    </button>
</a>

                                            <!-- Grid column -->
                                            @if (isset($status))
                                                <div class="row">
                                                    <div class="col">
                                                        <div class="alert alert-block" style="background:#1b540096;">
                                                            <button type="button" class="close"
                                                                data-dismiss="alert"></button>
                                                            <strong>{{ $status }}</strong>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                            @if (session('status'))
                                                <div class="row">
                                                    <div class="col">
                                                        <div class="alert alert-block" style="background:#1b540096;">
                                                            <button type="button" class="close"
                                                                data-dismiss="alert"></button>
                                                            <strong>{{ session('status') }}</strong>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif

                                        </div>

                                        <!-- Grid row -->

                                        <div class="row">
                                            <div class="col-md-3"></div>
                                            @auth
                                                @if (auth()->user()->hasrole('DD') && $check == '1')
                                                    <div class="col-md-6 m-3">
                                                        <form action="/assessmentreport/sddstatindex" method="get"
                                                            role="search">
                                                            {{ csrf_field() }}

                                                            <div class="input-group">
                                                                <input type="text" class="form-control" name="q"
                                                                    placeholder="Search Here"> <span class="input-group-btn">
                                                                    <button type="submit" class="btn btn-success">
                                                                        SEARCH
                                                                    </button>
                                                                </span>
                                                            </div>
                                                        </form>
                                                    </div>
                                                @elseif(auth()->user()->hasrole('DD') && $check == '0')
                                                    <div class="col-md-6 m-3">
                                                        <form action="/assessmentreport/sddcertiindex" method="get"
                                                            role="search">
                                                            {{ csrf_field() }}

                                                            <div class="input-group">
                                                                <input type="text" class="form-control" name="q"
                                                                    placeholder="Search Here"> <span class="input-group-btn">
                                                                    <button type="submit" class="btn btn-success">
                                                                        SEARCH
                                                                    </button>
                                                                </span>
                                                            </div>
                                                        </form>
                                                    </div>
                                                @elseif(auth()->user()->hasrole('Assessment Board'))
                                                    <div class="col-md-6 m-3">
                                                        <form action="/assessmentreport/sarindex" method="get" role="search">
                                                            {{ csrf_field() }}

                                                            <div class="input-group">
                                                                <input type="text" class="form-control" name="q"
                                                                    placeholder="Search Here"> <span class="input-group-btn">
                                                                    <button type="submit" class="btn btn-success">
                                                                        SEARCH
                                                                    </button>
                                                                </span>
                                                            </div>
                                                        </form>
                                                    </div>
                                                @elseif(auth()->user()->hasrole('MS DHQ'))
                                                    <div class="col-md-6 m-3">
                                                        <form action="/assessmentreport/smsindex" method="get" role="search">
                                                            {{ csrf_field() }}

                                                            <div class="input-group">
                                                                <input type="text" class="form-control" name="q"
                                                                    placeholder="Search Here"> <span class="input-group-btn">
                                                                    <button type="submit" class="btn btn-success">
                                                                        SEARCH
                                                                    </button>
                                                                </span>
                                                            </div>
                                                        </form>
                                                    </div>
                                                @elseif(auth()->user()->hasrole('Vocational Trainer'))
                                                    <div class="col-md-6 m-3">
                                                        <form action="/assessmentreport/slindex" method="get" role="search">
                                                            {{ csrf_field() }}

                                                            <div class="input-group">
                                                                <input type="text" class="form-control" name="q"
                                                                    placeholder="Search Here"> <span class="input-group-btn">
                                                                    <button type="submit" class="btn btn-success">
                                                                        SEARCH
                                                                    </button>
                                                                </span>
                                                            </div>
                                                        </form>
                                                    </div>
                                                @elseif(auth()->user()->hasrole('tevta'))
                                                    <div class="col-md-6 m-3">
                                                        <form action="/assessmentreport/stindex" method="get" role="search">
                                                            {{ csrf_field() }}

                                                            <div class="input-group">
                                                                <input type="text" class="form-control" name="q"
                                                                    placeholder="Search Here"> <span class="input-group-btn">
                                                                    <button type="submit" class="btn btn-success">
                                                                        SEARCH
                                                                    </button>
                                                                </span>
                                                            </div>
                                                        </form>
                                                    </div>
                                                @endif
                                            @endauth
                                            <div class="col-md-3"></div>
                                        </div>

                                        <table id="myTable" class="table table-bordered red-border text-center">

                                            <thead>

                                                <tr>
                                                    <th><strong>#</strong></th>
                                                    <th><strong>Picture</strong></th>
                                                    <th><strong>Registration #</strong></th>
                                                    <th><strong>Fit to Work</strong></th>
                                                    <th><strong>CNIC Number</strong></th>
                                                    <th><strong>Name</strong></th>
                                                    <th><strong>Board Name</strong></th>
                                                    <th><strong>Status</strong></th>
                                                    <th><strong>Type of Disability</strong></th>
                                                    <th><strong>Action</strong></th>
                                                </tr>

                                            </thead>

                                            <tbody>
                                                @forelse($pwdpinfos as $pwdpinfo)
                                                    @auth
                                                        @if (auth()->user()->hasrole('Directorpcrdp') && $pwdpinfo->regn != '')
                                                            <tr>

                                                                <th>{{ $i }}</th>


                                                                <td><img src="{{ asset('/uploads/profileimg/' . $pwdpinfo->image) }}"
                                                                        alt="Image {{ $pwdpinfo->image }}"
                                                                        style="max-width:100px;" /></td>

                                                                <td>{{ $pwdpinfo->regnum }}</td>
                                                                <td>{{ $pwdpinfo->fittowork }}</a></td>
                                                                <td>{{ $pwdpinfo->cnic }}</a></td>

                                                                <td>{{ $pwdpinfo->firstname }} {{ $pwdpinfo->lastname }}</td>

                                                                {{-- <td>{{$pwdpinfo->aboard}}</td> --}}
                                                                @forelse ($boards as $board)
                                                                    @if ($pwdpinfo->aboard == $board->id)
                                                                        <td>{{ $board->name }}</td>
                                                                    @endif
                                                                @empty



                                                                    <li>No data found</li>
                                                                @endforelse
                                                                <td>

                                                                    {{ $pwdpinfo->regdep }}:<br>


                                                                </td>



                                                                {{-- code for multiple selection nature of d --}}


                                                                <td>

                                                                    @foreach ($types as $type)
                                                                        @if ($pwdpinfo->typeofd == $type->id)
                                                                            <br><strong>Type of Disability:</strong>
                                                                            {{ $type->name }}
                                                                        @endif
                                                                    @endforeach
                                                                    @foreach ($causes as $cause)
                                                                        @if ($pwdpinfo->causeofd == $cause->id)
                                                                            <br><strong>Cause of Disability:</strong>
                                                                            {{ $cause->name }}
                                                                        @endif
                                                                    @endforeach
                                                                    @foreach ($natures as $nature)
                                                                        @if ($pwdpinfo->natureofd == $nature->id)
                                                                            <br><strong>Nature of Disability:</strong>
                                                                            {{ $nature->name }}
                                                                        @endif
                                                                    @endforeach


                                                                </td>
                                                                <td>

                                                                    <div>

                                                                        @can('assessmentreport-list')
                                                                            <a
                                                                                href="{{ route('assessmentreport.show', $pwdpinfo->id) }}">

                                                                                <button class="button"
                                                                                    style="background-color:#008CBA; border-radius: 10px">View
                                                                                    Assessment Report</button></a>
                                                                        @endcan


                                                                        @if (is_null($pwdpinfo->regn))
                                                                            @can('verifyassessment-edit')
                                                                                <a
                                                                                    href="{{ route('assessmentreport.editverify', $pwdpinfo->id) }}">

                                                                                    <button class="button"
                                                                                        style="background-color:#008CBA; border-radius: 10px">Verify
                                                                                        Assessment Report</button></a>
                                                                            @endcan
                                                                        @else
                                                                            @can('certificate-list')
                                                                                <a
                                                                                    href= "{{ route('certificate.show', $pwdpinfo->id) }}">

                                                                                    <button class="button"
                                                                                        style="background-color:#008CBA; border-radius: 10px">Generate
                                                                                        Certificate</button></a>
                                                                            @endcan
                                                                        @endif
                                                                        


                                                                    </div>

                                                                </td>

                                                                <?php $i++; ?>

                                                            </tr>
                                                        @elseif(auth()->user()->hasrole('Assessment Board'))
                                                            <tr>

                                                                <th>{{ $i }}</th>


                                                                <td><img src="{{ asset('/uploads/profileimg/' . $pwdpinfo->image) }}"
                                                                        alt="Image {{ $pwdpinfo->image }}"
                                                                        style="max-width:100px;" /></td>

                                                                <td>{{ $pwdpinfo->regnum }}</td>
                                                                <td>{{ $pwdpinfo->fittowork }}</a></td>
                                                                <td>{{ $pwdpinfo->cnic }}</a></td>

                                                                <td>{{ $pwdpinfo->firstname }} {{ $pwdpinfo->lastname }}</td>

                                                                {{-- <td>{{$pwdpinfo->aboard}}</td> --}}
                                                                @forelse ($boards as $board)
                                                                    @if ($pwdpinfo->aboard == $board->id)
                                                                        <td>{{ $board->name }}</td>
                                                                    @endif
                                                                @empty



                                                                    <li>No data found</li>
                                                                @endforelse
                                                                <td>

                                                                    {{ $pwdpinfo->regdep }}:<br>


                                                                </td>

                                                                {{-- code for multiple selection nature of d --}}


                                                                <td>


                                                                    @foreach ($types as $type)
                                                                        @if ($pwdpinfo->typeofd == $type->id)
                                                                            <br><strong>Type of Disability:</strong>
                                                                            {{ $type->name }}
                                                                        @endif
                                                                    @endforeach
                                                                    @foreach ($causes as $cause)
                                                                        @if ($pwdpinfo->causeofd == $cause->id)
                                                                            <br><strong>Cause of Disability:</strong>
                                                                            {{ $cause->name }}
                                                                        @endif
                                                                    @endforeach
                                                                    @foreach ($natures as $nature)
                                                                        @if ($pwdpinfo->natureofd == $nature->id)
                                                                            <br><strong>Nature of Disability:</strong>
                                                                            {{ $nature->name }}
                                                                        @endif
                                                                    @endforeach


                                                                </td>
                                                                <td>

                                                                    <div>

                                                                        @can('assessmentreport-list')
                                                                            <a
                                                                                href="{{ route('assessmentreport.show', $pwdpinfo->id) }}">

                                                                                <button class="button"
                                                                                    style="background-color:#008CBA; border-radius: 10px">View
                                                                                    Assessment Report</button></a>
                                                                        @endcan


                                                                        @if (is_null($pwdpinfo->regn))
                                                                            @can('verifyassessment-edit')
                                                                                <a
                                                                                    href="{{ route('assessmentreport.editverify', $pwdpinfo->id) }}">

                                                                                    <button class="button"
                                                                                        style="background-color:#008CBA; border-radius: 10px">Verify
                                                                                        Assessment Report</button></a>
                                                                            @endcan
                                                                        @else
                                                                            @can('certificate-list')
                                                                                <a
                                                                                    href= "{{ route('certificate.show', $pwdpinfo->id) }}">

                                                                                    <button class="button"
                                                                                        style="background-color:#008CBA; border-radius: 10px">Generate
                                                                                        Certificate</button></a>
                                                                            @endcan
                                                                        @endif
                                                                        <a
                                                                            href="{{ url('/assessmentreport/status', $pwdpinfo->id) }}">
                                                                            <button class="button"
                                                                                style="background-color:#008CBA; border-radius: 10px">Status</button>
                                                                        </a>
                                                                        @can('user-registration-list')
                                                                            <a
                                                                                href="{{ route('user-registration.show', $pwdpinfo->id) }}">
                                                                                <button class="button"
                                                                                    style="background-color:#008CBA; border-radius: 10px">View
                                                                                    Details</button></a>
                                                                        @endcan




                                                                    </div>

                                                                </td>

                                                                <?php $i++; ?>

                                                            </tr>
                                                        @elseif(auth()->user()->hasrole('user') && !empty($pwdpinfo->regn))
                                                            <tr>

                                                                <th>{{ $i }}</th>


                                                                <td><img src="{{ asset('/uploads/profileimg/' . $pwdpinfo->image) }}"
                                                                        alt="Image {{ $pwdpinfo->image }}"
                                                                        style="max-width:100px;" /></td>

                                                                <td>{{ $pwdpinfo->regnum }}</td>
                                                                <td>{{ $pwdpinfo->fittowork }}</a></td>
                                                                <td>{{ $pwdpinfo->cnic }}</a></td>

                                                                <td>{{ $pwdpinfo->firstname }} {{ $pwdpinfo->lastname }}</td>

                                                                {{-- <td>{{$pwdpinfo->aboard}}</td> --}}
                                                                @forelse ($boards as $board)
                                                                    @if ($pwdpinfo->aboard == $board->id)
                                                                        <td>{{ $board->name }}</td>
                                                                    @endif
                                                                @empty



                                                                    <li>No data found</li>
                                                                @endforelse
                                                                <td>{{ $pwdpinfo->regdep }}:<br>
                                                                </td>
                                                                <td>


                                                                    @foreach ($types as $type)
                                                                        @if ($pwdpinfo->typeofd == $type->id)
                                                                            <br><strong>Type of Disability:</strong>
                                                                            {{ $type->name }}
                                                                        @endif
                                                                    @endforeach
                                                                    @foreach ($causes as $cause)
                                                                        @if ($pwdpinfo->causeofd == $cause->id)
                                                                            <br><strong>Cause of Disability:</strong>
                                                                            {{ $cause->name }}
                                                                        @endif
                                                                    @endforeach
                                                                    @foreach ($natures as $nature)
                                                                        @if ($pwdpinfo->natureofd == $nature->id)
                                                                            <br><strong>Nature of Disability:</strong>
                                                                            {{ $nature->name }}
                                                                        @endif
                                                                    @endforeach



                                                                </td>
                                                                <td>

                                                                    <div>

                                                                        @can('assessmentreport-list')
                                                                            <a
                                                                                href="{{ route('assessmentreport.show', $pwdpinfo->id) }}">

                                                                                <button class="button"
                                                                                    style="background-color:#008CBA; border-radius: 10px">View
                                                                                    Assessment Report</button></a>
                                                                        @endcan


                                                                        @if (!empty($pwdpinfo->regn))
                                                                            @can('certificate-list')
                                                                                <a
                                                                                    href= "{{ route('certificate.show', $pwdpinfo->id) }}">

                                                                                    <button class="button"
                                                                                        style="background-color:#008CBA; border-radius: 10px">Generate
                                                                                        Certificate</button></a>
                                                                            @endcan
                                                                        @endif




                                                                    </div>

                                                                </td>

                                                                <?php $i++; ?>

                                                            </tr>
                                                        @elseif(auth()->user()->hasrole('tevta') &&
                                                                is_null($pwdpinfo->technicalmverified) &&
                                                                $pwdpinfo->swofficerverified == 'Yes' &&
                                                                $pwdpinfo->regnum == 'PCRDP///-PB-')
                                                            <tr>

                                                                <th>{{ $i }}</th>


                                                                <td><img src="{{ asset('/uploads/profileimg/' . $pwdpinfo->image) }}"
                                                                        alt="Image {{ $pwdpinfo->image }}"
                                                                        style="max-width:100px;" /></td>

                                                                <td>{{ $pwdpinfo->regnum }}</td>
                                                                <td>{{ $pwdpinfo->fittowork }}</a></td>
                                                                <td>{{ $pwdpinfo->cnic }}</a></td>

                                                                <td>{{ $pwdpinfo->firstname }} {{ $pwdpinfo->lastname }}</td>

                                                                {{-- <td>{{$pwdpinfo->aboard}}</td> --}}
                                                                @forelse ($boards as $board)
                                                                    @if ($pwdpinfo->aboard == $board->id)
                                                                        <td>{{ $board->name }}</td>
                                                                    @endif
                                                                @empty



                                                                    <li>No data found</li>
                                                                @endforelse
                                                                <td>

                                                                    {{ $pwdpinfo->regdep }}:<br></td>
                                                                <td>



                                                                    @foreach ($types as $type)
                                                                        @if ($pwdpinfo->typeofd == $type->id)
                                                                            <br><strong>Type of Disability:</strong>
                                                                            {{ $type->name }}
                                                                        @endif
                                                                    @endforeach
                                                                    @foreach ($causes as $cause)
                                                                        @if ($pwdpinfo->causeofd == $cause->id)
                                                                            <br><strong>Cause of Disability:</strong>
                                                                            {{ $cause->name }}
                                                                        @endif
                                                                    @endforeach
                                                                    @foreach ($natures as $nature)
                                                                        @if ($pwdpinfo->natureofd == $nature->id)
                                                                            <br><strong>Nature of Disability:</strong>
                                                                            {{ $nature->name }}
                                                                        @endif
                                                                    @endforeach

                                                                </td>
                                                                <td>

                                                                    <div>

                                                                        @can('assessmentreport-list')
                                                                            <a
                                                                                href="{{ route('assessmentreport.show', $pwdpinfo->id) }}">

                                                                                <button class="button"
                                                                                    style="background-color:#008CBA; border-radius: 10px">View
                                                                                    Assessment Report</button></a>
                                                                        @endcan



                                                                        @can('verifyassessment-edit')
                                                                            <a
                                                                                href="{{ route('assessmentreport.editverify', $pwdpinfo->id) }}">

                                                                                <button class="button"
                                                                                    style="background-color:#008CBA; border-radius: 10px">Verify
                                                                                    Assessment Report</button></a>
                                                                        @endcan



                                                                    </div>

                                                                </td>

                                                                <?php $i++; ?>

                                                            </tr>
                                                        @elseif(auth()->user()->hasrole('Vocational Trainer') &&
                                                                is_null($pwdpinfo->vocationalmverified) &&
                                                                $pwdpinfo->swofficerverified == 'Yes' &&
                                                                $pwdpinfo->regnum == 'PCRDP///-PB-')
                                                            <tr>

                                                                <th>{{ $i }}</th>


                                                                <td><img src="{{ asset('/uploads/profileimg/' . $pwdpinfo->image) }}"
                                                                        alt="Image {{ $pwdpinfo->image }}"
                                                                        style="max-width:100px;" /></td>

                                                                <td>{{ $pwdpinfo->regnum }}</td>
                                                                <td>{{ $pwdpinfo->fittowork }}</a></td>
                                                                <td>{{ $pwdpinfo->cnic }}</a></td>

                                                                <td>{{ $pwdpinfo->firstname }} {{ $pwdpinfo->lastname }}</td>

                                                                {{-- <td>{{$pwdpinfo->aboard}}</td> --}}
                                                                @forelse ($boards as $board)
                                                                    @if ($pwdpinfo->aboard == $board->id)
                                                                        <td>{{ $board->name }}</td>
                                                                    @endif
                                                                @empty



                                                                    <li>No data found</li>
                                                                @endforelse
                                                                <td>

                                                                    {{ $pwdpinfo->regdep }}:<br> </td>
                                                                <td>



                                                                    @foreach ($types as $type)
                                                                        @if ($pwdpinfo->typeofd == $type->id)
                                                                            <br><strong>Type of Disability:</strong>
                                                                            {{ $type->name }}
                                                                        @endif
                                                                    @endforeach
                                                                    @foreach ($causes as $cause)
                                                                        @if ($pwdpinfo->causeofd == $cause->id)
                                                                            <br><strong>Cause of Disability:</strong>
                                                                            {{ $cause->name }}
                                                                        @endif
                                                                    @endforeach
                                                                    @foreach ($natures as $nature)
                                                                        @if ($pwdpinfo->natureofd == $nature->id)
                                                                            <br><strong>Nature of Disability:</strong>
                                                                            {{ $nature->name }}
                                                                        @endif
                                                                    @endforeach


                                                                </td>
                                                                <td>

                                                                    <div>

                                                                        @can('assessmentreport-list')
                                                                            <a
                                                                                href="{{ route('assessmentreport.show', $pwdpinfo->id) }}">

                                                                                <button class="button"
                                                                                    style="background-color:#008CBA; border-radius: 10px">View
                                                                                    Assessment Report</button></a>
                                                                        @endcan



                                                                        @can('verifyassessment-edit')
                                                                            <a
                                                                                href="{{ route('assessmentreport.editverify', $pwdpinfo->id) }}">

                                                                                <button class="button"
                                                                                    style="background-color:#008CBA; border-radius: 10px">Verify
                                                                                    Assessment Report</button></a>
                                                                        @endcan





                                                                    </div>

                                                                </td>

                                                                <?php $i++; ?>

                                                            </tr>
                                                        @elseif(auth()->user()->hasrole('MS DHQ') &&
                                                                is_null($pwdpinfo->cmdhqverified) &&
                                                                $pwdpinfo->swofficerverified == 'Yes' &&
                                                                $pwdpinfo->vocationalmverified == 'Yes' &&
                                                                $pwdpinfo->technicalmverified == 'Yes')
                                                            <tr>

                                                                <th>{{ $i }}</th>


                                                                <td><img src="{{ asset('/uploads/profileimg/' . $pwdpinfo->image) }}"
                                                                        alt="Image {{ $pwdpinfo->image }}"
                                                                        style="max-width:100px;" /></td>

                                                                <td>{{ $pwdpinfo->regnum }}</td>
                                                                <td>{{ $pwdpinfo->fittowork }}</a></td>
                                                                <td>{{ $pwdpinfo->cnic }}</a></td>

                                                                <td>{{ $pwdpinfo->firstname }} {{ $pwdpinfo->lastname }}</td>

                                                                {{-- <td>{{$pwdpinfo->aboard}}</td> --}}
                                                                @forelse ($boards as $board)
                                                                    @if ($pwdpinfo->aboard == $board->id)
                                                                        <td>{{ $board->name }}</td>
                                                                    @endif
                                                                @empty



                                                                    <li>No data found</li>
                                                                @endforelse
                                                                <td>

                                                                    {{ $pwdpinfo->regdep }}:<br>
                                                                </td>
                                                                <td>




                                                                    @foreach ($types as $type)
                                                                        @if ($pwdpinfo->typeofd == $type->id)
                                                                            <br><strong>Type of Disability:</strong>
                                                                            {{ $type->name }}
                                                                        @endif
                                                                    @endforeach
                                                                    @foreach ($causes as $cause)
                                                                        @if ($pwdpinfo->causeofd == $cause->id)
                                                                            <br><strong>Cause of Disability:</strong>
                                                                            {{ $cause->name }}
                                                                        @endif
                                                                    @endforeach
                                                                    @foreach ($natures as $nature)
                                                                        @if ($pwdpinfo->natureofd == $nature->id)
                                                                            <br><strong>Nature of Disability:</strong>
                                                                            {{ $nature->name }}
                                                                        @endif
                                                                    @endforeach



                                                                </td>
                                                                <td>

                                                                    <div>

                                                                        @can('assessmentreport-list')
                                                                            <a
                                                                                href="{{ route('assessmentreport.show', $pwdpinfo->id) }}">

                                                                                <button class="button"
                                                                                    style="background-color:#008CBA; border-radius: 10px">View
                                                                                    Assessment Report</button></a>
                                                                        @endcan


                                                                        @if (is_null($pwdpinfo->regn))
                                                                            @can('verifyassessment-edit')
                                                                                <a
                                                                                    href="{{ route('assessmentreport.editverify', $pwdpinfo->id) }}">

                                                                                    <button class="button"
                                                                                        style="background-color:#008CBA; border-radius: 10px">Verify
                                                                                        Assessment Report</button></a>
                                                                            @endcan
                                                                        @else
                                                                            @can('certificate-list')
                                                                                <a
                                                                                    href= "{{ route('certificate.show', $pwdpinfo->id) }}">

                                                                                    <button class="button"
                                                                                        style="background-color:#008CBA; border-radius: 10px">Generate
                                                                                        Certificate</button></a>
                                                                            @endcan
                                                                        @endif
                                                                       

                                                                    </div>

                                                                </td>

                                                                <?php $i++; ?>

                                                            </tr>
                                                        @elseif(auth()->user()->hasrole('DD') && $pwdpinfo->swofficerverified == 'Yes' && $pwdpinfo->cmdhqverified == 'Yes')
                                                            <tr>

                                                                <th>{{ $i }}</th>


                                                                <td><img src="{{ asset('/uploads/profileimg/' . $pwdpinfo->image) }}"
                                                                        alt="Image {{ $pwdpinfo->image }}"
                                                                        style="max-width:100px;" /></td>

                                                                <td>{{ $pwdpinfo->regnum }}</td>
                                                                <td>{{ $pwdpinfo->fittowork }}</a></td>
                                                                <td>{{ $pwdpinfo->cnic }}</a></td>

                                                                <td>{{ $pwdpinfo->firstname }} {{ $pwdpinfo->lastname }}
                                                                </td>

                                                                {{-- <td>{{$pwdpinfo->aboard}}</td> --}}
                                                                @forelse ($boards as $board)
                                                                    @if ($pwdpinfo->aboard == $board->id)
                                                                        <td>{{ $board->name }}</td>
                                                                    @endif
                                                                @empty



                                                                    <li>No data found</li>
                                                                @endforelse
                                                                <td> {{ $pwdpinfo->regdep }}:<br></td>
                                                                <td>



                                                                    @foreach ($types as $type)
                                                                        @if ($pwdpinfo->typeofd == $type->id)
                                                                            <br><strong>Type of Disability:</strong>
                                                                            {{ $type->name }}
                                                                        @endif
                                                                    @endforeach
                                                                    @foreach ($causes as $cause)
                                                                        @if ($pwdpinfo->causeofd == $cause->id)
                                                                            <br><strong>Cause of Disability:</strong>
                                                                            {{ $cause->name }}
                                                                        @endif
                                                                    @endforeach
                                                                    @foreach ($natures as $nature)
                                                                        @if ($pwdpinfo->natureofd == $nature->id)
                                                                            <br><strong>Nature of Disability:</strong>
                                                                            {{ $nature->name }}
                                                                        @endif
                                                                    @endforeach



                                                                </td>
                                                                <td>

                                                                    <div>

                                                                        @can('assessmentreport-list')
                                                                            <a
                                                                                href="{{ route('assessmentreport.show', $pwdpinfo->id) }}">

                                                                                <button class="button"
                                                                                    style="background-color:#008CBA; border-radius: 10px">View
                                                                                    Assessment Report</button></a>
                                                                        @endcan


                                                                        @if (is_null($pwdpinfo->regn))
                                                                            @can('verifyassessment-edit')
                                                                                <a
                                                                                    href="{{ route('assessmentreport.editverify', $pwdpinfo->id) }}">

                                                                                    <button class="button"
                                                                                        style="background-color:#008CBA; border-radius: 10px">Verify
                                                                                        Assessment Report</button></a>
                                                                            @endcan
                                                                        @else
                                                                            @can('certificate-list')
                                                                                <a
                                                                                    href= "{{ route('certificate.show', $pwdpinfo->id) }}">

                                                                                    <button class="button"
                                                                                        style="background-color:#008CBA; border-radius: 10px">Issue
                                                                                        Certificate</button></a>
                                                                            @endcan
                                                                        @endif
                                                                        @can('user-registration-list')
                                                                            <a
                                                                                href="{{ route('user-registration.show', $pwdpinfo->id) }}">
                                                                                <button class="button"
                                                                                    style="background-color:#008CBA; border-radius: 10px">View
                                                                                    Details</button></a>
                                                                        @endcan
                                                                        <div class="" style="margin-left: auto;">
                                                                            <button type="button" class="button"
                                                                                style="background-color:#008CBA; border-radius: 10px"
                                                                                data-toggle="modal"
                                                                                data-target="#backToMSOModal">Revert
                                                                                File</button>
                                                                        </div>

                                                                        <div class="modal fade" id="backToMSOModal"
                                                                            tabindex="-1" role="dialog"
                                                                            aria-labelledby="backToMSOModalLabel"
                                                                            aria-hidden="true">
                                                                            <div class="modal-dialog" role="document">
                                                                                <div class="modal-content">
                                                                                    <div class="modal-header">
                                                                                        <h5 class="modal-title"
                                                                                            id="backToMSOModalLabel">File
                                                                                            revert back to MSO</h5>
                                                                                        <button type="button" class="close"
                                                                                            data-dismiss="modal"
                                                                                            aria-label="Close">
                                                                                            <span
                                                                                                aria-hidden="true">&times;</span>
                                                                                        </button>
                                                                                    </div>
                                                                                    <div class="modal-body">
                                                                                        <form
                                                                                            action="/dd/revert_back_to_mso/{{ $pwdpinfo->id }}"
                                                                                            method="post">
                                                                                            @csrf
                                                                                            <div class="form-group">
                                                                                                <label for="message-text"
                                                                                                    class="col-form-label">Write
                                                                                                    remarks about this file to
                                                                                                    revert back:</label>
                                                                                                <textarea class="form-control" id="message-text" name="backtomsoremarks" required></textarea>
                                                                                            </div>
                                                                                    </div>
                                                                                    <div class="modal-footer">
                                                                                        <button type="button"
                                                                                            class="btn btn-secondary"
                                                                                            data-dismiss="modal">Close</button>
                                                                                        <button type="submit"
                                                                                            class="btn btn-primary">Revert file
                                                                                            back</button>
                                                                                    </div>
                                                                                    </form>
                                                                                </div>
                                                                            </div>
                                                                        </div>


                                                                    </div>

                                                                </td>

                                                                <?php $i++; ?>

                                                            </tr>
                                                        @endif
                                                    @endauth
                                                @empty



                                                    <li>No data found</li>
                                                @endforelse

                                            </tbody>



                                        </table>
                                        {{ $pwdpinfos->appends(request()->query())->links() }}


                                    </div>

                                </div>





                                </p>
                        @endsection
                    </div>

                </div>
            </div>




</x-app-layout>
