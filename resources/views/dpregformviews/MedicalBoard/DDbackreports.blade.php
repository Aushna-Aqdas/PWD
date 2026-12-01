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

                             <!-- Google tag (gtag.js) -->
                             <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
                             <script>
                               window.dataLayer = window.dataLayer || [];
                               function gtag(){dataLayer.push(arguments);}
                               gtag('js', new Date());
                               gtag('config', 'G-MEJMNHHFKH');
                             </script>

                            <head>

                                <link rel='stylesheet'
                                    href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>

                                <link rel='stylesheet'
                                    href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>

                                <link rel='stylesheet'
                                    href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'>
                                <link rel="stylesheet" href="/css/style1.css">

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

                                                <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">DD Back Assessment
                                                    Reports by Board</h1>

                                            </div>

                                            <!-- Grid column -->

                                        </div>

                                        <!-- Grid row -->

                                        <div class="row">
                                            <div class="col-md-3"></div>
                                            @auth
                                                @if (auth()->user()->hasrole('Assessment Board'))
                                                    <div class="col-md-6 m-3">
                                                        <form action="/assessmentreport/armsoindex" method="get" role="search">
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
                                        @if(session('status'))
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="alert alert-block" style="background:#1b540096;">
                                                        <button type="button" class="close" data-dismiss="alert"></button>
                                                        <strong>{{ session('status') }}</strong>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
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
                                                    <th><strong>DD Remarks</strong></th>
                                                    <th><strong>Action</strong></th>
                                                </tr>
                                            </thead>
                                            <tbody>



                                                @forelse($pwdpinfos as $pwdpinfo)
                                                    @auth
                                                       @if((auth()->user()->hasrole('Assessment Board') || auth()->user()->hasrole('DD') || auth()->user()->hasrole('thqswo')) && ($pwdpinfo->swofficerverified == 'backToMSO'))
                                                            <tr>
                                                                <th>{{ $i }}</th>
                                                                <td><img src="{{ asset('/uploads/profileimg/' . $pwdpinfo->image) }}"
                                                                        alt="Image {{ $pwdpinfo->image }}"
                                                                        style="max-width:100px;" />
                                                                </td>
                                                                <td>{{ $pwdpinfo->regnum }}</td>
                                                                <td>{{ $pwdpinfo->fittowork }}</a></td>
                                                                <td>{{ $pwdpinfo->cnic }}</a></td>

                                                                <td>{{ $pwdpinfo->firstname }} {{ $pwdpinfo->lastname }}</td>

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
                                                                    {{ $pwdpinfo->backtomsoremarks }}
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
                                                                            @if(auth()->user()->hasrole('DD') || auth()->user()->hasrole('thqswo'))
                                                                                <a href="{{ route('thqassessmentreport.editverifythq', $pwdpinfo->id) }}">
                                                                                    <button class="button" style="background-color:#008CBA; border-radius: 10px">Verify Assessment Report</button>
                                                                                </a>
                                                                            @elseif(auth()->user()->hasrole('Assessment Board'))
                                                                                @can('verifyassessment-edit')
                                                                                    <button type="button" class="button" style="background-color:#008CBA; border-radius: 10px" data-toggle="modal" data-target="#backToMSOModal">Forward to DD</button>
                                                                                    <div class="modal fade" id="backToMSOModal" tabindex="-1" role="dialog" aria-labelledby="backToMSOModalLabel" aria-hidden="true">
                                                                                        <div class="modal-dialog" role="document">
                                                                                          <div class="modal-content">
                                                                                            <div class="modal-header">
                                                                                              <h5 class="modal-title" id="backToMSOModalLabel">File forward to DD</h5>
                                                                                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                <span aria-hidden="true">&times;</span>
                                                                                              </button>
                                                                                            </div>
                                                                                            <div class="modal-body">
                                                                                                <form action="/mso/file_forward_to_dd/{{$pwdpinfo->id}}" method="post">
                                                                                                @csrf
                                                                                                <h2>Are you sure to forward this assessment report to DD?</h2>
                                                                                              </div>
                                                                                              <div class="modal-footer">
                                                                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                                                <button type="submit" class="btn btn-primary">Submit</button>
                                                                                              </div>
                                                                                            </form>
                                                                                          </div>
                                                                                        </div>
                                                                                      </div>
                                                                                @endcan
                                                                            @endif
                                                                        @else
                                                                            @can('certificate-list')
                                                                                <a
                                                                                    href= "{{ route('certificate.show', $pwdpinfo->id) }}">

                                                                                    <button class="button"
                                                                                        style="background-color:#008CBA; border-radius: 10px">Generate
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
                                                                        <a
                                                                                href="{{ route('user-registration.edit',$pwdpinfo->id)}}">
                                                                                <button class="button"
                                                                                    style="background-color:#008CBA; border-radius: 10px">View
                                                                                    & Update Profile</button></a>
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
                                &nbsp;
                            </div>
                        @endsection
                    </div>

                </div>
            </div>




</x-app-layout>
