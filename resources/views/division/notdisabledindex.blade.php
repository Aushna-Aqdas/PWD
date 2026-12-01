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

                            {{-- Links for pagination --}}
                            <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap.min.css"
                                rel="stylesheet">
                            <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>
                            <link rel="stylesheet" href="https://cdn.datatables.net/1.10.2/css/jquery.dataTables.min.css">
                            <script type="text/javascript" src="https://cdn.datatables.net/1.10.2/js/jquery.dataTables.min.js"></script>
                            <script type="text/javascript" src="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>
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

                                                <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">Assessment
                                                    Reports by Board</h1>

                                            </div>

                                            <!-- Grid column -->

                                        </div>

                                        <!-- Grid row -->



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




                                                    <!--<th>If Married:type of current Marriage</th>--->



                                                    <!--<th>Source of referal into Darulaman</th>--->

                                                    <!--<th>N.o of children accompaning at the time of Admission</th>--->



                                                    <!--<th>Type of Abuse</th>--->

                                                    <th><strong>Action</strong></th>

                                                </tr>

                                            </thead>





                                            <tbody>



                                                @forelse($pwdpinfos as $pwdpinfo)
                                                    @auth
                                                    @if (auth()->user()->hasrole('divisionaldirector'))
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
                                                                            href="{{ route('certificate.show', $pwdpinfo->id) }}">

                                                                            <button class="button"
                                                                                style="background-color:#008CBA; border-radius: 10px">Generate
                                                                                Certificate</button></a>
                                                                    @endcan
                                                                @endif
                                                                @can('assessmentreport-edit')
                                                                    <a
                                                                        href="{{ route('assessmentreport.edit', $pwdpinfo->id) }}"><button
                                                                            class="button"
                                                                            style="background-color:#008CBA; border-radius: 10px">Edit</button></a>
                                                                @endcan


                                                            </div>

                                                        </td>

                                                        <?php $i++; ?>

                                                        </tr>
                                                        @elseif (auth()->user()->hasrole('Directorpcrdp') && $pwdpinfo->regn != '')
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
                                                                                    href="{{ route('certificate.show', $pwdpinfo->id) }}">

                                                                                    <button class="button"
                                                                                        style="background-color:#008CBA; border-radius: 10px">Generate
                                                                                        Certificate</button></a>
                                                                            @endcan
                                                                        @endif
                                                                        @can('assessmentreport-edit')
                                                                            <a
                                                                                href="{{ route('assessmentreport.edit', $pwdpinfo->id) }}"><button
                                                                                    class="button"
                                                                                    style="background-color:#008CBA; border-radius: 10px">Edit</button></a>
                                                                        @endcan


                                                                    </div>

                                                                </td>

                                                                <?php $i++; ?>

                                                            </tr>
                                                        @elseif(auth()->user()->hasrole('Assessment Board') && is_null($pwdpinfo->swofficerverified))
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
                                                                        @can('user-registration-list')
                                                                            <a
                                                                                href="{{ route('user-registration.show', $pwdpinfo->id) }}">
                                                                                <button class="button"
                                                                                    style="background-color:#008CBA; border-radius: 10px">View
                                                                                    Details</button></a>
                                                                        @endcan
                                                                        {{-- @can('assessmentreport-list')
<a href="{{ route('assessmentreport.show',$pwdpinfo->id)}}">

<button class="button" style="background-color:#008CBA; border-radius: 10px" >View Assessment Report</button></a>
@endcan


@if (is_null($pwdpinfo->regn))
@can('verifyassessment-edit')
<a href="{{ route('assessmentreport.editverify',$pwdpinfo->id)}}">

    <button class="button" style="background-color:#008CBA; border-radius: 10px" >Verify Assessment Report</button></a>
    @endcan

@else
@can('certificate-list')
<a href= "{{ route('certificate.show',$pwdpinfo->id)}}">

<button class="button" style="background-color:#008CBA; border-radius: 10px" >Generate Certificate</button></a>
@endcan
@endif
@can('assessmentreport-edit')

<a href="{{ route('assessmentreport.edit',$pwdpinfo->id)}}"><button class="button" style="background-color:#008CBA; border-radius: 10px">Edit</button></a>

@endcan    --}}
                                                                        {{-- delete function comment  --}}
                                                                        {{-- @can('assessmentreport-delete')  
            {!! Form::open(['method' => 'DELETE','route' => ['assessmentreport.destroy', $pwdpinfo->id],'style'=>'display:inline']) !!}
            {!! Form::submit('Delete', ['class' => 'btn btn-danger button', 'style' => 'border-radius: 10px']) !!}
            {!! Form::close() !!}
        
            @endcan    --}}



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
                                                                                    href="{{ route('certificate.show', $pwdpinfo->id) }}">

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
                                                                $pwdpinfo->regnum == 'PRCDP///-PB-')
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


                                                                        @can('assessmentreport-edit')
                                                                            <a
                                                                                href="{{ route('assessmentreport.edit', $pwdpinfo->id) }}"><button
                                                                                    class="button"
                                                                                    style="background-color:#008CBA; border-radius: 10px">Edit</button></a>
                                                                        @endcan
                                                                        {{-- delete function comment    --}}
                                                                        {{-- @can('assessmentreport-delete')  
            {!! Form::open(['method' => 'DELETE','route' => ['assessmentreport.destroy', $pwdpinfo->id],'style'=>'display:inline']) !!}
            {!! Form::submit('Delete', ['class' => 'btn btn-danger button', 'style' => 'border-radius: 10px']) !!}
            {!! Form::close() !!}
        
            @endcan   
         --}}


                                                                    </div>

                                                                </td>

                                                                <?php $i++; ?>

                                                            </tr>
                                                        @elseif(auth()->user()->hasrole('Vocational Trainer') &&
                                                                is_null($pwdpinfo->vocationalmverified) &&
                                                                $pwdpinfo->swofficerverified == 'Yes' &&
                                                                $pwdpinfo->regnum == 'PRCDP///-PB-')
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


                                                                        @can('assessmentreport-edit')
                                                                            <a
                                                                                href="{{ route('assessmentreport.edit', $pwdpinfo->id) }}"><button
                                                                                    class="button"
                                                                                    style="background-color:#008CBA; border-radius: 10px">Edit</button></a>
                                                                        @endcan
                                                                        {{-- delete function comment  --}}
                                                                        {{-- @can('assessmentreport-delete')  
                {!! Form::open(['method' => 'DELETE','route' => ['assessmentreport.destroy', $pwdpinfo->id],'style'=>'display:inline']) !!}
                {!! Form::submit('Delete', ['class' => 'btn btn-danger button', 'style' => 'border-radius: 10px']) !!}
                {!! Form::close() !!}
            
                @endcan    --}}



                                                                    </div>

                                                                </td>

                                                                <?php $i++; ?>

                                                            </tr>
                                                        @elseif(auth()->user()->hasrole('MS DHQ') &&
                                                                is_null($pwdpinfo->cmdhqverified) &&
                                                                $pwdpinfo->swofficerverified == 'Yes')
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
                                                                                    href="{{ route('certificate.show', $pwdpinfo->id) }}">

                                                                                    <button class="button"
                                                                                        style="background-color:#008CBA; border-radius: 10px">Generate
                                                                                        Certificate</button></a>
                                                                            @endcan
                                                                        @endif
                                                                        @can('assessmentreport-edit')
                                                                            <a
                                                                                href="{{ route('assessmentreport.edit', $pwdpinfo->id) }}"><button
                                                                                    class="button"
                                                                                    style="background-color:#008CBA; border-radius: 10px">Edit</button></a>
                                                                        @endcan
                                                                        {{-- delete function comment  --}}
                                                                        {{-- @can('assessmentreport-delete')  
                {!! Form::open(['method' => 'DELETE','route' => ['assessmentreport.destroy', $pwdpinfo->id],'style'=>'display:inline']) !!}
                {!! Form::submit('Delete', ['class' => 'btn btn-danger button', 'style' => 'border-radius: 10px']) !!}
                {!! Form::close() !!}
            
                @endcan    --}}

                                                                    </div>

                                                                </td>

                                                                <?php $i++; ?>

                                                            </tr>
                                                        @elseif(auth()->user()->hasrole('DD') &&
                                                                $pwdpinfo->swofficerverified == 'Yes' &&
                                                                $pwdpinfo->cmdhqverified == 'Yes')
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
                                                                                    href="{{ route('certificate.show', $pwdpinfo->id) }}">

                                                                                    <button class="button"
                                                                                        style="background-color:#008CBA; border-radius: 10px">Issue
                                                                                        Certificate</button></a>
                                                                            @endcan
                                                                        @endif
                                                                        @can('assessmentreport-edit')
                                                                            <a
                                                                                href="{{ route('assessmentreport.edit', $pwdpinfo->id) }}"><button
                                                                                    class="button"
                                                                                    style="background-color:#008CBA; border-radius: 10px">Edit</button></a>
                                                                        @endcan
                                                                        {{-- delete function comment --}}
                                                                        {{-- @can('assessmentreport-delete')  
                    {!! Form::open(['method' => 'DELETE','route' => ['assessmentreport.destroy', $pwdpinfo->id],'style'=>'display:inline']) !!}
                    {!! Form::submit('Delete', ['class' => 'btn btn-danger button', 'style' => 'border-radius: 10px']) !!}
                    {!! Form::close() !!}
                
                    @endcan    --}}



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



                                    </div>

                                </div>





                                </p>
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

                                &nbsp;
                            </div>

                            {{-- script for pagination --}}
                            <script>
                                $(document).ready(function() {
                                    $('#myTable').dataTable();
                                });
                            </script>
                            {{-- End script for pagination --}}
                        @endsection
                    </div>

                </div>
            </div>




</x-app-layout>
