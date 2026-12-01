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

                            <head>
                                <link rel='stylesheet'
                                    href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>

                                <link rel='stylesheet'
                                    href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>

                                <link rel='stylesheet'
                                    href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'>
                                <link rel="stylesheet" href="/css/style1.css">
                                

                                {{-- /Table --}}

                                <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
                                <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
                                
                                <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
                                <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.0.0/jspdf.umd.min.js"></script>
                                <link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
                                <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css"
                                    rel="stylesheet" />
                                      <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>
                                   


                            </head>
                            

                            <style>
                                .dxcaption{
                                    font-weight: 900;
                                }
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
                            <style>
    /* ... other styles ... */
    
    .popup-link {
        color: blue;
        text-decoration: underline;
        cursor: pointer;
    }

    .popup-image {
        max-width: 100%;
        max-height: 300px;
    }
    
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.8);
        padding-top: 100px;
    }
    
    .modal-content {
        margin: auto;
        display: block;
        width: 80%;
        max-width: 1200px;
        opacity: 1 !important;
    }

    /* ... other modal styles ... */
</style>

                            <!-- <button> registration css -->
                            </header>



                            <div class="container-fluid mt-4">


                                <div class="card mb-4">

                                    <div class="card-body">

                                        <!-- Grid row -->

                                        <div class="row">

                                            <!-- Grid column -->

                                            <div class="col-md-12">
                                                <h1 class="p-4 text-center font-bold font-up danger-text">
                                                    @if(auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare'))
                                                    <?php
                                                        $district_id = auth()->user()->district;
                                                        $dname = DB::select('select name from bdistricts where id = '.$district_id);
                                                        $dname = isset($dname[0]->name) ? $dname[0]->name : null;
                                                    ?>
                                                    {{strtoupper($dname)}} CONSOLIDATED PROGRESS REPORT OF DCRC FOR THE MONTH OF
                                                @else
                                                    DISTRICT WISE CONSOLIDATED PROGRESS REPORT OF DCRC FOR THE MONTH OF
                                                @endif
                                                <span>
                                                    <form action="/dcrc_monthlyreport/exportexcel" method="get"
                                                    style="position:absolute; top:98px; left:310px;">
                                                    @csrf
                                                    <input type="hidden" name="date" value="{{ $date }}" />
                                                    <input type="hidden" name="district" value="{{ $districtwise }}" />
                                                    <button type="submit" class="btn btn-success">
                                                        Print
                                                    </button>
                                                </form>
                                            </span>
                                             </h1>
                                            </div>

                                            <!-- Grid column -->
                                           
                                        </div>

                                        <!-- Grid row -->
                                        <div class="dx-viewport demo-container">
                                            <div class="table-responsive p-0 m-4" id="gridContainer">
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

                            <script>
                                window.onresize = function() {
                                    window.location.reload()
                                }
                            </script>
                            <style>
                                .bullet {
                                    background-color: #cfdaf5;
                                }
                                .profileImage{
                                    max-width: 70px;
                                    height: auto;
                                    display: block;
                                    margin-left: auto;
                                    margin-right: auto;
                                }
                            </style>
                            <style>
    
    .modal-close {
        position: absolute;
        top: 15px;
        right: 35px;
        color: #f1f1f1;
        font-size: 50px; 
        font-weight: bold;
        transition: 0.3s;
    }
</style>

                            <script>
                                window.jsPDF = window.jspdf.jsPDF;

                                const dataGrid = $('#gridContainer').dxDataGrid({
                                    dataSource: @json($jsonDecodePwdpinfos),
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
                                        // dataSource: <?php echo json_encode($district); ?>,
                                        // searchExpr: ['id', 'name'],
                                        // value: '',
                                        
                                        // onCustomizeText: function(e) {
                                        //     return e.value.name;
                                        // }
                                        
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
                                    summary: {
            totalItems: [
                {
                    column: 'date',
                    summaryType: 'count',
                    customizeText: function(data) {
                        return 'Total Count';
                    },
                },
                {
                    column: 'Complaints_Filed',
                    summaryType: 'sum',
                },
                {
                    column: 'Complaints_Received',
                    summaryType: 'sum',
                },
                {
                    column: 'Pending_Complaints',
                    summaryType: 'sum',
                },
                {
                    column: 'Referred_PCRDP',
                    summaryType: 'sum',
                },
            ],
        },

                                    columns: [
                                        {
                                            caption: '#',
                                            alignment: 'center',
                                            cssClass: 'bullet',
                                            width: 60,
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
                                            dataField: 'date',
                                            caption: 'Month of report',
                                            alignment: 'center',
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
                                            dataField: 'district_id',
                                            caption: 'district',
                                            alignment: 'center',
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
                                            dataField: 'Complaints_Filed',
                                            caption: 'no.of Complaints Filed to DCRC',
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
                                            dataField: 'Complaints_Received',
                                            caption: 'No.of complaints recieved',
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
                                            dataField: 'Pending_Complaints',
                                            caption: 'pending complaints',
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
                                            dataField: 'Referred_PCRDP',
                                            caption: 'complaints referred to PCRDP',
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
    dataField: 'momfile',
    caption: 'Attach report',
    cssClass: 'bullet',
    alignment: 'center',
  
    cellTemplate: function(container, options) {
        var popupId = 'popup-' + options.rowIndex;

        // Create a clickable element for the popup
        $('<a>')
            .attr('href', 'javascript:void(0);')
            .text('View Report')
            .addClass('popup-link')
            .appendTo(container)
            .on('click', function() {
                $('#' + popupId).css('display', 'block');
            });

        // Hidden modal or popup content
        var modal = $('<div>')
            .attr('id', popupId)
            .addClass('modal')
            .css('display', 'none')
            .appendTo(container);

        // Modal content: Image and close button
        var modalContent = $('<div>')
            .addClass('modal-content')
            .appendTo(modal);

        // Add the report image to the modal content
        $('<img>')
            .attr('src', 'images/monthlyreports/' + options.value)
            .appendTo(modalContent);

        // Add close button to the modal content
        $('<span>')
            .attr('id', 'modal-close')
            .addClass('modal-close')
            .html('&times;')
            .appendTo(modalContent)
            .on('click', function() {
                $('#' + popupId).css('display', 'none');
            });
    }
}



                                    ],
                                    headerFilter: {
                                        visible: true,
                                        allowSearch: true,
                                        showRelevantValues: true,
                                    },
                                    onContentReady: function(e) {
                                        $(e.element).find('.dx-datagrid-headers .bullet').css('background-color', '#F0F8FF');
                                    },
                                    // export: {
                                    //     enabled: true
                                        
                                       
                                    // } ,

                           
                                    
                                    
                                }).dxDataGrid('instance');
                            </script>
                        @endsection
                    </div>

                </div>
            </div>
</x-app-layout>
