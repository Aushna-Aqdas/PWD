<x-app-layout>
    <x-slot name="header">

        <h2 class="font-semibold text-xl text-gray-800 leading-tight" style="background-color: #0E3E65">
            {{ __('Dashboard') }}

        </h2>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class=" overflow-hidden shadow-xl sm:rounded-lg" style="background-color:#00FF7F">
                    <x-jet-welcome />

                </div>

            </div>
        </div>
        @section('content')
        
    {{-- <div class="container-fluid d-flex justify-center" > --}}
        

            <head>
                
                <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
                {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script> --}}
                {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script> --}}
                {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script> --}}
                {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.0.0/jspdf.umd.min.js"></script> --}}
                <link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
                <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet" />
        <style>
        
        .dx-datagrid .dx-toolbar .dx-datagrid-search-panel {
    background-color: rgba(0, 0, 0, 0) !important; /* Make the search panel transparent */
    /* border: none !important; Remove any borders */
}
/* .dx-datagrid .dx-gridbase-container .dx-datagrid-borders{
    background-color:rgba(0, 0, 0, 0) !important;
} */
.dx-datagrid {
    background-color: rgba(0, 0, 0, 0) !important;
}
/* Target the DataGrid header row containing the search panel */
.dx-datagrid-headers .dx-datagrid-filter-row {
    background-color: rgba(0, 0, 0, 0) !important; /* Make the header row transparent */
    /* border: none !impotant; Remove any borders */
}

/* Ensure the search input itself is transparent */
.dx-datagrid-search-panel input {
    background-color: rgba(0, 0, 0, 0) !important; /* Make the search input background transparent */
    /* border: none !important; Remove any borders */
    color: inherit; /* Ensure the text color is inherited */
}

/* Optional: Targeting the visibility change handler if necessary */
.dx-widget .dx-visibility-change-handler {
    background-color: rgba(0, 0, 0, 0) !important; /* Make any visibility change handlers transparent */
}

#h1{
    font-size: 25px; font-weight:bold; text-align:left;
}
#grid{
    margin-top:-30px;
}
@media screen and (max-width: 1240px) {
    #grid{
        margin-top: 0px;
    }
    #form{
        position: absolute;
        top:65px;

    }
    
}

@media screen and (min-width: 998px) and (max-width: 1240px) {
h1 {
    text-align: center !important;
    width: 1000px;
    overflow: hidden;
}
}
@media screen and (max-width: 1000px) {
    #h1{
        font-size: 25px;
        text-align:right;

    }
    #filter{
        position: relative;
    }
}
@media screen and (max-width: 767px) {
    #h1 {
        font-size: 20px !important;
        text-align: center;
        margin-top:-50px;
    }
    #grid{
        margin-top:50px;
    }
    #filter{
        margin-top:40px;
    }
    #submit{
        top:35px;
    }
    *{
        background: #0E3E65 !important;
    }
}    
        </style>
            </head>
        

            <div class="" style="display: flex; justify-content:center !important;">
                <div class="card mt-3" style="width:80%;">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 mb-3" >

                                <h1 class="text-center p-2 text-light" style="background: #37a5ff;" id="h1">HIMMAT CARD VERIFICATION DETAILS</h1>
                                
                            </div>
                        </div>

                        <!-- Grid row -->
                        @foreach($data as $key => $value)
                            
                        <div class="row">
                            
                            <div class="col-md-4 mt-1">
                                <label for="">First Name</label>
                                <input type="text" disabled class="form-control" value="{{$value->pfname}}">
                            </div>
                            <div class="col-md-4 mt-1">
                                <label for="">Last Name</label>
                                <input type="text" disabled class="form-control" value="{{$value->plname}}">
                            </div>
                            <div class="col-md-4 mt-1">
                                <label for="">District</label>
                                @php
                                    $dname = DB::table('bdistricts')->where('id',$value->district)->first();
                                @endphp
                                <input type="text" disabled class="form-control" value="{{$dname->name}}">
                            </div>
                            <div class="col-md-4 mt-1">
                                <label for="">Board</label>
                                @php
                                    $bname = DB::table('mboards')->where('id',$value->board)->first();
                                @endphp
                                <input type="text" disabled class="form-control" value="{{$bname->name}}">
                            </div><div class="col-md-4 mt-1">
                                <label for="">Verifier Name</label>
                                @php
                                    $vname = DB::table('users')->where('id',$value->assigned_to)->first();
                                @endphp
                                <input type="text" disabled class="form-control" value="{{$vname->name}}">
                            </div><div class="col-md-4 mt-1">
                                <label for="">Verified Date</label>
                                <input type="text" disabled class="form-control" value="{{$value->verified_date}}">
                            </div><div class="col-md-4 mt-1">
                                <label for="">Verification Status</label>
                                <input type="text" disabled class="form-control" value="{{$value->verification_status}}">
                            </div><div class="col-md-4 mt-1">
                                <label for="">Verification Remarks</label>
                                <input type="text" disabled class="form-control" value="{{$value->status_remarks}}">
                            </div><div class="col-md-4 mt-1">
                                <label for="">Employment Status</label>
                                <input type="text" disabled class="form-control" value="{{$value->employment_status}}">
                            </div>
                            <div class="col-md-4 mt-1">
                                <label for="">Designation</label>
                                <input type="text" disabled class="form-control" value="{{$value->designation}}">
                            </div>
                            <div class="col-md-4 mt-1">
                                <label for="">Government Employee</label>
                                <input type="text" disabled class="form-control" value="{{$value->govt_employe}}">
                            </div>
                            <div class="col-md-4 mt-1">
                                <label for="">Beneficiary</label>
                                <input type="text" disabled class="form-control" value="{{$value->beneficiary_info}}">
                            </div>
                            <div class="col-md-4 mt-1">
                                <label for="">Assistive Device</label>
                                @php
                                    $vname = DB::table('hc_protheses')->where('id',$value->assistive_device)->first();
                                @endphp
                                @if($vname == null)
                                <input type="text" disabled class="form-control" value="NULL">
                                @else
                                <input type="text" disabled class="form-control" value="{{$vname->name}}">
                                @endif

                            </div>
                            <div class="col-md-12 mt-1">
                                <a href="{{asset('/hc/verifier/pwdimage/'.$value->picture)}}">Click to view attach picture </a>
                            </div>
                            @if($value->beneficiary_info == 'guardian')
                            <div class="col-md-12 mt-4">
                                <label class="badge badge-secondary p-1 text-center" style="font-size:17px;">Guardian Details</label>
                               
                            </div>
                            <div class="col-md-4 mt-1">
                                <label for="">First Name</label>
                                <input type="text"  disabled class="form-control" value="{{$value->firstname}}">
                            </div><div class="col-md-4 mt-1">
                                <label for="">Last Name</label>
                                <input type="text" disabled class="form-control" value="{{$value->lastname}}">
                            </div><div class="col-md-4 mt-1">
                                <label for="">CNIC</label>
                                <input type="text" disabled class="form-control" value="{{$value->cnic}}">
                            </div><div class="col-md-4 mt-1">
                                <label for="">Phone Number</label>
                                <input type="text" disabled class="form-control" value="{{$value->phoneno}}">
                            </div><div class="col-md-4 mt-1">
                                <label for="">Relation</label>
                                <input type="text" disabled class="form-control" value="{{$value->relation}}">
                            </div>
                            @endif

                        </div>
                        <div class="col-md-12 mt-2" id="map" style="height: 400px;"></div>
                        <form action="/DD/ddapprove/{{$id}}" method="POST">
                        @csrf
                        <input type="hidden" name="district" value="{{$value->district}}">
                        <input type="hidden" name="board" value="{{$value->board}}">
                            <div class="col-md-12 mt-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="approvalStatus" id="approved" value="approved">
                                    <label class="form-check-label" for="approved">Approved</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="approvalStatus" id="rejected" value="rejected">
                                    <label class="form-check-label" for="rejected">Rejected</label>
                                </div>
                            </div>
                            <div class="col-md-12 mt-2">
                                <button class="btn btn-primary form-control mt-2">SUBMIT</button>
                            </div>
                        </form>

                        <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
                        <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script>
        // Assuming $value is your PHP variable containing longitude and latitude
        var longitude = {{$value->longitude}};
        var latitude = {{$value->latitude}};
        
        var map = L.map('map').setView([latitude, longitude], 13);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);
        
        var marker = L.marker([latitude, longitude]).addTo(map)
            .bindPopup('Applicant Location')
            .openPopup();
    </script>
                         {{-- <script type="">
                            var map = L.map('map').setView([33.7295, 73.089], 13);
                            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                        }).addTo(map);
                            var marker = L.marker([33.7295, 73.089]).addTo(map).bindPopup("zain")
                            .openPopup();;
                        
                          </script> --}}
                        
                        @endforeach
                        
                    </div>

                </div>
            </div>
        
                
    @endsection
</x-app-layout>
