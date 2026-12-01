<x-app-layout >
    
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('') }}
        </h2>

        <div class="py-12" >
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <x-jet-welcome />
                    
                    
                    @section('content')
                        <div >
                            {{-- onload="myFunction()" --}}
                            {{-- <style>
                                #loading{
                                    position: fixed;
                                    width: 100%;
                                    height: 100vh;
                                    background: #fff
                                    url('http://garudapr.in/wp-content/uploads/2017/12/loader.gif')
                                    no-repeat center center;	
                                    z-index: 99999;
                                }
                            </style>
                            <div id="loading">
                            </div> --}}
                            <div class="">
                                <header style="background-color:#2d3748;;  padding : 5px;">
                                    <nav aria-label="breadcrumb" class="main-breadcrumb">
    
                                        <!-- <img src="{{ asset('/images/logo.jpg') }}" style="width:45px;height:45px;"> -->
    
                                        {{-- <a href="{{ route('dashboard') }}"><button class="btn btn-outline-primary">Home</button></a> --}}
                                        <!-- <a href="{{ route('docp') }}"><button class="btn btn-outline-primary">Add Form</button></a> -->
    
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
    
                                                    <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">Medical
                                                        Reports</h1>
    
                                                </div>
    
                                                <!-- Grid column -->
    
                                            </div>
    
                                            <!-- Grid row -->
    
    
    
                                            <table class="table table-bordered red-border text-center">
    
                                                <thead>
    
                                                    <tr>
    
                                                        <th><strong>#</strong></th>
    
                                                        <th><strong>PWD's Name</strong></th>
    
                                                        <th><strong>PWD's CNIC</strong></th>
    
                                                        <th><strong>Doctor Name</strong></th>
    
                                                        <th><strong>PMDC NO.</strong></th>
    
                                                        <th><strong>Doctor Remarks</strong></th>
    
                                                        <th><strong>Action</strong></th>
    
                                                    </tr>
    
                                                </thead>
    
    
    
    
                                                
                                                <tbody>
                                                    <tr>
    
                                                        @forelse($doc as $docform)
                                                            {{-- @if ($docform->pmdc != 'Not Fill') --}}
                                                                <th>{{ $i }}</th>
    
                                                                <td>{{ $docform->firstname }} {{ $docform->lastname }}</td>
                                                                <td>{{ $docform->cnic }}</td>
                                                                <td>{{ $docform->docfname }} {{ $docform->doclname }}</td>
                                                                <td>{{ $docform->pmdc }}</td>
                                                                <td>
                                                                    @foreach ($types as $type)
                                                                        @if ($docform->typeofd == $type->id)
                                                                            <br><strong>Type of Disability:</strong>
                                                                            {{ $type->name }}
                                                                        @endif
                                                                    @endforeach
                                                                    @foreach ($causes as $cause)
                                                                        @if ($docform->causeofd == $cause->id)
                                                                            <br><strong>Cause of Disability:</strong>
                                                                            {{ $cause->name }}
                                                                        @endif
                                                                    @endforeach
                                                                    @foreach ($natures as $nature)
                                                                        @if ($docform->natureofd == $nature->id)
                                                                            <br><strong>Nature of Disability:</strong>
                                                                            {{ $nature->name }}
                                                                        @endif
                                                                    @endforeach
                                                                    <br>
                                                                    <strong >Remarks:</strong>
                                                                        <span class="text-success">{{$docform->remarks}}</span>
                                                                            
                                                                </td>
                                                                <td>
                                                                    <div>
                                                                        @can('medicalreport-show')
                                                                            <a
                                                                                href="{{ route('medicalreport.show', $docform->id) }}">
    
                                                                                <button class="button"
                                                                                    style="background-color:#008CBA; border-radius: 10px">view
                                                                                    Medical Report</button></a>
                                                                        @endcan
    
                                                                        @can('assessmentreport-create')
                                                                            <a
                                                                                href="{{ route('assessmentreport.create', $docform->pwdpinfos_id) }}">
    
                                                                                <button class="button"
                                                                                    style="background-color:#008CBA; border-radius: 10px">Board
                                                                                    Assessment Report</button></a>
                                                                        @endcan
                                                                      <!--   @can('medicalreport-edit')
                                                                            {{-- <a href="/index/{{$docprofile->id}}/edit"></a> --}}
                                                                            <button class="button"
                                                                                style="background-color:#008CBA; border-radius: 10px">Edit</button>
                                                                        @endcan -->
                                                                        <!--     @can('medicalreport-delete')
                                                                                {!! Form::open([
                                                                                    'method' => 'Delete',
                                                                                    'route' => ['medicalreport.destroy', $docform->id],
                                                                                    'style' => 'display:inline',
                                                                                ]) !!}
                                                                                            {!! Form::submit('Delete', ['class' => 'btn btn-danger button', 'style' => 'border-radius: 10px']) !!}
                                                                                            {!! Form::close() !!}
                                                                            @endcan -->
    
                                                                        {{-- Refferal Case  --}}
                                                                        <a href="/appointment/checkreferralcase/{{$docform->pwdpinfos_id}}"><button
                                                                            class="button"
                                                                            style="background-color:#008CBA; border-radius: 10px">Referral
                                                                            Case</button></a>
                                                                        {{--  --}}
                                                                    </div>
    
                                                                </td>
    
                                                                <?php $i++; ?>
                                                            {{-- @endif --}}
                                                    </tr>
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
    
    
                        
                        </div>
                     @endsection
                    </div>

                </div>
            </div>



            <script>
                // $(document).ready(function(){
                    // 	$('div#loading').removeAttr('id');
                // });
                var preloader = document.getElementById("loading");
                // window.addEventListener('load', function(){
                // 	preloader.style.display = 'none';
                // 	})
        
                function myFunction(){
                    preloader.style.display = 'none';
                };
            </script>

             <!-- Google tag (gtag.js) -->
             <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
             <script>
               window.dataLayer = window.dataLayer || [];
               function gtag(){dataLayer.push(arguments);}
               gtag('js', new Date());
               gtag('config', 'G-MEJMNHHFKH');
             </script>
</x-app-layout>
