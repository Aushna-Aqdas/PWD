@extends('frontside.layouts.app')
@section('style')
    <style>
    </style>
@endsection
@section('content')
    <div class="container">
        <div class="" style="margin-left:17%;">
            {{-- Create BM user --}}

            <head>
                <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>

                {{-- /Table --}}

                <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.0.0/jspdf.umd.min.js"></script>
                <link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
                <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet" />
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
                                    #Enabled User List
                                </h1>

                            </div>

                            <!-- Grid column -->
                            @if(session('success'))
                                <div class="alert alert-warning">
                                    {{ session('success') }}
                                    <a href="http://dpmis.punjab.gov.pk/OpenComplaint">=> Complaint</a>
                                </div>
                            @endif
                        </div>

                        <!-- Grid row -->
                        <div class="dx-viewport demo-container ">
                            <a href="#" data-toggle="modal" data-target="#myModal" class="btn btn-success"
                                style="margin-left: auto; color:whitesmoke;">Create #Enabled User</a>
                            <div class="table-responsive mx-auto" id="gridContainer">
                            </div>
                        </div>
                        <div class="modal" id="myModal">
                            <div class="modal-dialog">
                                <div class="modal-content" style="padding:3px; width:550px;">
                                    <div class="modalheader">
                                <div class="row" style = "padding:7px;margin-left:0px;">
                                        <h4 class="modal-title" style="">{{ __('Do you have Disability Certificate?') }}</h4>
                                        <div class="topright" style=" position: absolute; top: 8px; right: 16px; font-size: 18px;">
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            </div>
                                        </div>
                                        <form method="get" action="{{ route('pcrdp.check') }}" style="padding:4px;">

                            @csrf

                            <div class="row" style = "padding:3px;margin-left:0px;">
                                <div id = "reg" name = "reg" class="col-12" style="padding-left:0px;">
                                    <h5>{{ __('Enter User PCRDP Number:') }}</h5>
                                </div>
                            </div>

                            <div class="row" style="padding:3px; margin-left:0px;margin-right:0px;">
                                <p style="padding:0px;margin-right:1%;margin-top:1%;" id = "regnum"
                                    name = "regnum">
                                    PCRDP</p>


                                <div class="col-2" style="padding:4px;">
                                    <select class="form-control" id="regdt" name="regdt"
                                        style="padding:0px;">
                                        <option value="">Select</option>
                                        @foreach (App\Models\Regdt::all() as $key => $value)
                                            <option value="{{ $value->name }}">{{ $value->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-2" style="padding:4px;">
                                    <select class="form-control" id="regd" name="regd"
                                        style="padding:0px;">
                                    </select>
                                </div>
                                <div class="col-2" style="padding:4px;">
                                    <select class="form-control" id="regb" name="regb"
                                        style="padding:0px;">
                                    </select>
                                </div>

                                <p style="margin-top:1%;margin-left:1%; margin-right:0px;" id = "pb"
                                    name = "pb">-PB-</p>
                                <div class="col-3" style="padding:4px;">
                                    <input type="text" placeholder="Type Registration Number" class="form-control"
                                        id="regn" name="regn" style="">
                                </div>
                            </div>

                            <input type="hidden" name="roles" value="user">


                            <div class="row" style="margin-left:0px;padding:7px;">
                                <button id="submit" name="submit" type="submit" class="btn"
                                    style="margin-left:0px; border-radius:0px; align:center; color:white; background:#574cd2;">
                                    {{ __('Submit') }}
                                </button>


                            </div>
                            </div>

                        </form>
                            </div>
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
                        dataField: 'name',
                        caption: 'Name',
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
                        dataField: 'mention',
                        caption: 'PCRDP No#',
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
                        caption: 'Actions',
                        alignment: 'center',
                        cssClass: 'bullet',
                        cellTemplate: function(container, options) {
                            var isServiceProvider =
                                {{ auth()->user()->hasRole('serviceprovider') ? 'true' : 'false' }};
                            var regButton = $('<a style="text:white;" class="btn btn-sm btn-warning">')
                                .text('Registration Form')
                                .attr('href', '/serviceprovider/enabledrequestcreate/' + options.data.id);
                            if (isServiceProvider) {
                                container.append(regButton);
                            } else {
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
    
<script>
    $(document).ready(function() {
    $('#regdt').on('change', function() {
    var regdt_id = this.value;
    console.log(regdt_id )
    $("#regd").html('');
    $.ajax({
    url:"{{url('Regd-b')}}",
    type: "POST",
    data: {
      regdt_id: regdt_id,
    _token: '{{csrf_token()}}'
    },
    dataType : 'json',
    success: function(result){
    $('#regd').html('<option value="">Select District</option>');
    $.each(result.regds,function(key,value){
    $("#regd").append('<option value="'+value.name+'">'+value.name+'</option>');
    });
    $('#regb').html('<option value="">Select District First</option>');
    }
    });
    });
    $('#regd').on('change', function() {
    var regd_id = this.value;
    console.log(regd_id)
    $("#regb").html('');
    $.ajax({
    url:"{{url('Regb')}}",
    type: "POST",
    data: {
    regd_id: regd_id,
    _token: '{{csrf_token()}}'
    },
    dataType : 'json',
    success: function(result){
    $('#regb').html('<option value="">Select Medical Board</option>');
    $.each(result.regbs,function(key,value){
    $("#regb").append('<option value="'+value.name+'">'+value.name+'</option>');
    });
    }
    });
    });
    });
    </script>
@endsection
