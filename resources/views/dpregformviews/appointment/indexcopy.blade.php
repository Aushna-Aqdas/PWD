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


                        </head>

                        </head>

                        <header style="background-color:#2d3748;;  padding : 5px;">


                            <nav aria-label="breadcrumb" class="main-breadcrumb">


                            </nav>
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

                                            <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">Information Of
                                                Appointments</h1>

                                        </div>

                                        <!-- Grid column -->

                                    </div>

                                    <!-- Grid row -->



                                    <table id="myTable" class="table table-bordered red-border text-center">

                                        <thead>

                                            <tr>

                                                <th><strong>#</strong></th>

                                                <th><strong>Picture</strong></th>

                                                <th><strong>CNIC Number</strong></th>

                                                <th><strong>Full Name</strong></th>

                                                <th><strong>Appointment For</strong></th>
                                                <th><strong>Medical Board</strong></th>
                                                <th><strong>Appointment date</strong></th>
                                                <th><strong>Action</strong></th>

                                            </tr>

                                        </thead>

                                        <tbody>

                                            @forelse ($appointments as $appointment)
                                                <tr>

                                                    <td>{{ $i }}</td>

                                                    <td><img src="{{ asset('/uploads/profileimg/' . $appointment->image) }}"
                                                            alt="Image {{ $appointment->image }}"
                                                            style="max-width:100px;" /></td>
                                                    <td>{{ $appointment->cnic }}</a></td>

                                                    <td>{{ $appointment->firstname }} {{ $appointment->lastname }}</td>

                                                    @forelse (App\Models\Type::all() as $key => $typeofd)
                                                        @if ($appointment->typeofd == $typeofd->id)
                                                            <td>{{ $typeofd->name }}</td>
                                                        @endif

                                                    @empty



                                                        <li>No data found</li>
                                                    @endforelse

                                                    @forelse ($boards as $board)
                                                        @if ($appointment->aboard == $board->id)
                                                            <td>{{ $board->name }}</td>
                                                        @endif
                                                    @empty



                                                        <li>No data found</li>
                                                    @endforelse
                                                    <td>{{ $appointment->ddate }}</td>

                                                    <td>

                                                        <div>

                                                            @if (Route::has('login'))
                                                                @auth
                                                                    @if (auth()->user()->hasrole('vendor'))
                                                                        <a
                                                                            href="{{ route('user-registration.show', $appointment->pwdpinfos_id) }}">
                                                                            <button class="button"
                                                                                style="background-color:#008CBA; border-radius: 10px">View
                                                                                Details</button></a>
                                                                        @can('medicalreport-create')
                                                                            <a
                                                                                href="{{ route('medicalreport.oldfilecreate', $appointment->id) }}"><button
                                                                                    class="button"
                                                                                    style="background-color:#008CBA; border-radius: 10px">Old
                                                                                    Record Medical Report/Certificate</button></a>
                                                                        @endcan
                                                                    @elseif(auth()->user()->hasrole('Assessment Board'))
                                                                        @can('appointment-list')
                                                                            <a
                                                                                href="{{ route('appointment.show', $appointment->pwdpinfos_id) }}">
                                                                                <button class="button"
                                                                                    style="background-color:#008CBA; border-radius: 10px">View
                                                                                    Appointment Details</button></a>
                                                                        @endcan


                                                                        @can('medicalreport-create')
                                                                            <a
                                                                                href="{{ route('medicalreport.createcopy', $appointment->pwdpinfos_id) }}"><button
                                                                                    class="button"
                                                                                    style="background-color:#008CBA; border-radius: 10px"></button></a>
                                                                        @endcan
                                                                    @else
                                                                        @can('appointment-list')
                                                                            <a
                                                                                href="{{ route('appointment.show', $appointment->pwdpinfos_id) }}">
                                                                                <button class="button"
                                                                                    style="background-color:#008CBA; border-radius: 10px">View
                                                                                    Appointment Details</button></a>
                                                                        @endcan

                                                                        @can('medicalreport-create')
                                                                            <a
                                                                                href="{{ route('medicalreport.createcopy', $appointment->pwdpinfos_id) }}"><button
                                                                                    class="button"
                                                                                    style="background-color:#008CBA; border-radius: 10px">Medical
                                                                                    Report</button></a>
                                                                        @endcan
                                                                    @endif

                                                                    </li>
                                                                @else
                                                                    <li class="nav-item mx-0 mx-lg-1"><a
                                                                            class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                                                            href="{{ route('login') }}"
                                                                            class="text-sm text-gray-700 underline">Login</a>
                                                                    </li>

                                                                    @if (Route::has('register'))
                                                                        <li class="nav-item mx-0 mx-lg-1"><a
                                                                                class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                                                                href="{{ route('register') }}"
                                                                                class="ml-4 text-sm text-gray-700 underline">Register</a>
                                                                        </li>
                                                                    @endif
                                                                @endauth
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <?php $i++; ?>
                                                </tr>
                                            @empty
                                                <li>No data found</li>
                                            @endforelse
                                        </tbody>
                                    </table>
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

                            <!-- Google tag (gtag.js) -->
                            <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
                            <script>
                              window.dataLayer = window.dataLayer || [];
                              function gtag(){dataLayer.push(arguments);}
                              gtag('js', new Date());
                              gtag('config', 'G-MEJMNHHFKH');
                            </script>
                            
                        @endsection
                    </div>

                </div>
            </div>
</x-app-layout>
