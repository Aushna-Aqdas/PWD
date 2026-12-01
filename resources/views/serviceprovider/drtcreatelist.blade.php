@extends('frontside.layouts.app')
@section('style')
    <style>
    </style>
@endsection
@section('content')
    
    <div class="container">
        <div class="" style="margin-left:17%;">
            {{-- CreatePWD user --}}
            <head>
                <link rel='stylesheet'
                    href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>

                {{-- /Table --}}

                <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.0.0/jspdf.umd.min.js"></script>
                <link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
                <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css"
                    rel="stylesheet"/>
                      <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>
            </head>

            
            <!-- <button> registration css -->
            </header>



            <div class="mt-4">


                <div class="card">

                    <div class="card-body">

                        <!-- Grid row -->

                        <div class="row">

                            <!-- Grid column -->

                            <div class="col-md-12">

                                <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">
                                    DRTC PWD`s User
                                </h1>

                            </div>

                            <!-- Grid column -->

                        </div>

                        <!-- Grid row -->
                        <div class="dx-viewport demo-container ">
                            @if ($message = Session::get('message'))
                            <div class="alert alert-warning alert-block">
                                <button type="button" class="close" data-dismiss="alert">×</button>
                                    <strong>{{ $message }}</strong>
                            </div>
                            @endif
                            <?php
              $id = auth()->user()->district;
                $stat = App\Models\Bdistrict::where('id',$id)->get();
                // $st = $stat[0]->name;
                $status = App\Models\Status::where('District',$stat[0]->name)->get('status');
                
                ?>
                @foreach ($status as $st)
                            @if($st->status == "Disable" )
                            <p class="text-danger" style="margin-left:0 !important;padding-left:0 !important;font-size:bold !important;;">NOTICE :  You Cannot Apply For DRTC Service As The Funds Are Not Availaible.</p>                                
                            @else
                            <a href="/serviceprovider/createdrtcrequest"  class="btn btn-success" style="margin-left: auto; color:whitesmoke;">Create DRTC Request</a>
                            @endif
                @endforeach
                            {{-- <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal" style="margin-left: auto; color:whitesmoke;">
                                Create DRTC Request
                            </button>
                            <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                  <div class="modal-content">
                                    <div class="modal-header">
                                      <h5 class="modal-title" id="exampleModalLabel">Check </h5>
                                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                      </button>
                                    </div>
                                    <div class="modal-body">
                                        <form class="form-register" id="form-register" action="/DrtcServices"
                                                method="post" enctype="multipart/form-data">
                                                @csrf
                                                <div class="form-group">

                                                    <input type="hidden" placeholder="Type Registration Number"
                                                        value="PCRDP" class="form-control" id="regnum"
                                                        name="regnum">
                                                    <div class="row">


                                                        <p>Registration</p> &nbsp;


                                                        <p>PCRDP</p>

                                                        <div class="col-2">
                                                            <select class="form-control" id="regdt" name="regdt"
                                                                required>
                                                                <option value="">Select</option>
                                                                @foreach (App\Models\Regdt::all() as $key => $value)
                                                                    <option value="{{ $value->name }}">
                                                                        {{ $value->name }}</option>
                                                                @endforeach
                                                            </select>
                                                            @error('regdt')
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                            @enderror
                                                        </div>

                                                        <div class="col-2">

                                                            <select class="form-control" id="regd" name="regd">
                                                            </select>
                                                            @error('regd')
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                            @enderror
                                                        </div>
                                                        <div class="col-2">
                                                            <select class="form-control" id="regb" name="regb">
                                                            </select>
                                                        </div>
                                                        <p>-PB-</p>
                                                        <div class="col-2"> <input type="text" placeholder="Reg num"
                                                                class="form-control" id="regn" name="regn">
                                                        </div>
                                                    </div>
                                                    <small id="regnum" class="form-text text-muted">Please Enter Your
                                                        Registration Number for Verification.</small>
                                                </div>
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                      </form>
                                    </div>
                                    <!-- You can add additional footer buttons or information here -->
                                  </div>
                                </div>
                              </div> --}}
                            <div class="table-responsive mx-auto" id="gridContainer">
                            </div>
                        </div>
                    </div>

                </div>
                </p>
                &nbsp;
            </div>
            <script src="https://code.jquery.com/qunit/qunit-2.16.0.js"></script>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"
                integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>
            <style>
                .bullet {
                    background-color: #cfdaf5;
                }

                .profileImage {
                    max-width: 70px;
                    height: auto;
                    display: block;
                    margin-left: auto;
                    margin-right: auto;
                }
            </style>
            <script>
                const dataGrid = $('#gridContainer').dxDataGrid({
                    dataSource: @json($registerserviceprovider),
                    paging: {
                        pageSize: 10,
                    },
                    pager: {
                        showPageSizeSelector: true,
                        allowedPageSizes: [10, 25, 50, 100],
                    },
                    remoteOperations: false,
                    searchPanel: {
                        visible: true,
                        highlightCaseSensitive: true,
                    },
                    groupPanel: {
                        visible: false
                    },
                    grouping: {
                        autoExpandAll: false,
                    },
                    allowColumnReordering: true,
                    rowAlternationEnabled: true,
                    showBorders: true,

                    columns: [{
                            caption: '#',
                            alignment: 'center',
                            cssClass: 'bullet',
                            width:70,
                            cellTemplate: function(container, options) {
                                var pageIndex = dataGrid.pageIndex();
                                var pageSize = dataGrid.pageSize();
                                var rowIndex = (pageIndex * pageSize) + options.rowIndex + 1;
                                $('<div>')
                                    .text(rowIndex)
                                    .appendTo(container);
                            }
                        },
                        {
                            dataField: '',
                            caption: 'Name',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            
                            cellTemplate: function(container, options) {
                                $('<div>')
                                    .text(options.data.firstname + ' ' + options.data.lastname)
                                    .css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    })
                                    .appendTo(container);
                            }
                        },
                        {
                            dataField: 'cnic',
                            caption: 'CNIC',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            
                            cellTemplate: function(container, options) {
                                $('<div>')
                                    .text(options.value)
                                    .css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    })
                                    .appendTo(container);
                            }
                        },
                        {
                            dataField: 'phoneno',
                            caption:    'Phone #',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            
                            cellTemplate: function(container, options) {
                                $('<div>')
                                    .text(options.value)
                                    .css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    })
                                    .appendTo(container);
                            }
                        },
                        {
                            dataField: 'province',
                            caption: 'Province',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            
                            cellTemplate: function(container, options) {
                                $('<div>')
                                    .text(options.value)
                                    .css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    })
                                    .appendTo(container);
                            }
                        },
                        {
                            dataField: 'division',
                            caption: 'Division',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            
                            cellTemplate: function(container, options) {
                                $('<div>')
                                    .text(options.value)
                                    .css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    })
                                    .appendTo(container);
                            }
                        },
                        {
                            dataField: 'district',
                            caption: 'District',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            
                            cellTemplate: function(container, options) {
                                $('<div>')
                                    .text(options.value)
                                    .css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    })
                                    .appendTo(container);
                            }
                        },  
                        {
                            dataField: 'board',
                            caption: 'Board',
                            dataType: 'string',
                            alignment: 'center',
                            allowGrouping: false,
                            cssClass: 'bullet',
                            
                            cellTemplate: function(container, options) {
                                $('<div>')
                                    .text(options.value)
                                    .css({
                                        whiteSpace: 'normal',
                                        overflow: 'visible',
                                        textOverflow: 'unset'
                                    })
                                    .appendTo(container);
                            }
                        },
                        {
                            caption: 'Actions',
                            alignment: 'center',
                            cssClass: 'bullet',
                            cellTemplate: function(container, options) {
                                    var isServiceProvider = {{ auth()->user()->hasRole('serviceprovider')? 'true': 'false' }};
                                    var regButton = $('<a style="text:white;" class="btn btn-sm btn-warning">')
                                    .text('View Details')
                                    .attr('href', '/Drtc.final/'+options.data.pwdpinfos_id);
                                    if(isServiceProvider){
                                        container.append(regButton);
                                    }
                                    else{
                                        container.text('');
                                    }
                            }
                        },
                    ],

                    headerFilter: {
                        visible: true,
                        allowSearch: true,
                        showRelevantValues: true,
                    },
                    onContentReady: function(e) {
                        $(e.element).find('.dx-datagrid-headers .bullet').css('background-color', '#F0F8FF');
                    },
                    export: {
                        enabled: false
                    },
                }).dxDataGrid('instance');
            </script>
        </div>
    </div>
@endsection
@section('script')
<script type="text/javascript" src="https://code.jquery.com/jquery-1.8.2.js"></script>
@endsection
