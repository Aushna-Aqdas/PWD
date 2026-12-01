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

                                {{-- datatable --}}
                                
                                <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
                                <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
                                <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
                                <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

                                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
                                <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap4.min.css">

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

                                <a href="/pacsolcs" class="btn btn-success">Back</a>
                                <div class="card mb-4">

                                    <div class="card-body">

                                        <!-- Grid row -->

                                        <div class="row">

                                            <!-- Grid column -->

                                            <div class="col-md-12">

                                                <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">PAC Causes Checked
                                                    Reports</h1>

                                            </div>
                                            <div class="col-md-12">
                                                <div class="row">
                                                    <div class="col-md-3"></div>
                                                    <div class="col-md-6 justify-content-center">
                                                        {{-- <h5 for="" class="text-bold">Sort Patient Disability by Type:</h5> --}}
                                                        @php
                                                            $idsort = 1;
                                                        @endphp
                                                        <form action="/sortforcause" method="get">
                                                            @csrf
                                                            <select class="" id="sort_by_d" name="typesort"  style="border: 1px solid black; padding: 4px;">
                                                                <option value="" selected disabled>Select Disability</option>
                                                                @foreach (App\Models\Type::all() as $key => $value)
                                                                    <option name="" value="{{ $value->id }}">{{ $value->name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                            <button class="btn btn-success" type="submit" >Search</button>
                                                        </form>
                                                    <div class="col-md-3"></div>
                                                </div>
                                            </div>
                                            <!-- Grid column -->

                                        </div>

                                        <!-- Grid row -->

                                        <table id="med" class="table table-striped table-bordered" style="width:100%">
                                            <thead>

                                                <tr>

                                                    <th><strong>#</strong></th>

                                                    <th><strong>PWD's Name</strong></th>

                                                    <th><strong>PWD's CNIC</strong></th>

                                                    <th><strong>PAC Doctor Name</strong></th>

                                                    <th><strong>PMDC NO.</strong></th>

                                                    <th><strong>Doctor Remarks</strong></th>

                                                    <th><strong>Approval</strong></th>

                                                    <th><strong>Action</strong></th>

                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    @forelse($docforms as $docform)
                                                        @if ($docform->typeofd == $sort) 
                                                        @if ($docform->pmdc != 'Not Fill')
                                                            <th>{{ $i }}</th>
                                                            <td>{{ $docform->firstname }} {{ $docform->lastname }}</td>
                                                            <td>{{ $docform->cnic }}</td>
                                                            <td>{{ $docform->docfname }} {{ $docform->doclname }}</td>
                                                            <td>{{ $docform->pmdc }}</td>
                                                            <td>
                                                                @foreach ($types  as $type)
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
                                                                    <span class="text-success">{{$docform->pacremarks}}</span>
                                                                        
                                                            </td>
                                                            <td>
                                                                <style>
                                                                    .pac_app{
                                                                        background-color: none;
                                                                        width: 20px;
                                                                        height: 20px;
                                                                        border: 2px solid black;
                                                                        border-radius: 100%;
                                                                    }
                                                                    .pac_danger{
                                                                        background-color: green;
                                                                        width: 20px;
                                                                        height: 20px;
                                                                        border: 2px solid black;
                                                                        border-radius: 100%;
                                                                    }
                                                                </style>
                                                                <?php if($docform->pac_approval == '1'){ ?>
                                                                    <a href="{{url('/pac_approval_update', $docform->id)}}">
                                                                      <div class="pac_danger"></div>  
                                                                    </a>
                                                                      <h6 class="text-success">Approved</h6>
                                                                <?php }else{ ?>
                                                                    <a href="{{url('/pac_approval_update', $docform->id)}}">
                                                                        <div class="pac_app"></div>  
                                                                    </a>
                                                                        <h6 class="text-danger">Not Approved</h6>
                                                                <?php } ?>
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
                                                                    <?php if($docform->pac_approval == '1'){ ?>
                                                                    @can('assessmentreport-create')
                                                                        <a
                                                                            href="{{ route('assessmentreport.create', $docform->pwdpinfos_id) }}">

                                                                            <button class="button"
                                                                                style="background-color:#008CBA; border-radius: 10px">Complete Medical Report</button></a>
                                                                    @endcan
                                                                    <?php }else{ ?>
                                                                        <h5>Referral case is resend to PAC committee</h5>
                                                                    <?php } ?>
                                                                    <!--     @can('medicalreport-delete')
                                                                        {!! Form::open([
                                                                            'method' => 'Delete',
                                                                            'route' => ['medicalreport.destroy', $docform->id],
                                                                            'style' => 'display:inline',
                                                                        ]) !!}
                                                                                    {!! Form::submit('Delete', ['class' => 'btn btn-danger button', 'style' => 'border-radius: 10px']) !!}
                                                                                    {!! Form::close() !!}
                                                                    @endcan -->
                                                                </div>

                                                            </td>
                                                            <?php $i++; ?>
                                                        @endif
                                                        @endif
                                                </tr>
                                                @empty
                                                    <li>No data found</li>
                                                    
                                                @endforelse
                                            </tbody>

                                        </table>
                                    </div>

                                </div>

                                </p>
                                &nbsp;
                            </div>
                            
                            <script>
                                $(document).ready(function () {
                                    $('#med').DataTable();
                                });
                            </script>
                            {{-- data table --}}
                            <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
                            <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
                            <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>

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
