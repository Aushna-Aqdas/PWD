<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <x-jet-welcome />

                @section('content')
                    <header style="background-color:#2d3748; padding: 5px;">
                        <!-- Registration CSS -->
                    </header>

                    <div class="bg-white m-3 p-3" style="min-height: calc(100vh - 75px);">
                        <head>
                            <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>
                            <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>
                            <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'>
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.0.0/jspdf.umd.min.js"></script>
                            <link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
                            <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet" />
                        </head>

                        <style>
                            .dxcaption {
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
                            .profileImage {
                                max-width: 70px;
                                height: auto;
                                display: block;
                                margin-left: auto;
                                margin-right: auto;
                            }
                        </style>

                        <div class="container-fluid mt-4">
                            <div class="card mb-4">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">
                                                Information of Appointment
                                            </h1>
                                        </div>
                                    </div>

                                    <div class="dx-viewport demo-container">
                                        <div class="table-responsive p-0 m-4" id="gridContainer"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- External JS and grid initialization scripts -->
                            <script src="https://code.jquery.com/qunit/qunit-2.16.0.js"></script>
                            <script src="https://code.jquery.com/jquery-3.6.0.min.js"
                                    integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>
                            <div id="user-role" data-role="{{ json_encode($role) }}"></div>
                            <script>
                                var role = JSON.parse(document.getElementById('user-role').dataset.role);
                                console.log('User Role:', role); // Debugging line
                            </script>
                          <script>
    const dataGrid = $('#gridContainer').dxDataGrid({
        dataSource: @json($appointments),
        paging: { pageSize: 10 },
        pager: {
            showPageSizeSelector: true,
            allowedPageSizes: [10, 25, 50, 100],
        },
        remoteOperations: false,
        searchPanel: { visible: true, highlightCaseSensitive: true },
        groupPanel: { visible: false },
        grouping: { autoExpandAll: false },
        allowColumnReordering: true,
        rowAlternationEnabled: true,
        showBorders: true,

        columns: [
            {
                caption: 'Sr. No.',
                alignment: 'center',
                cssClass: 'bullet',
                width: 60,
                cellTemplate: function(container, options) {
                    var pageIndex = dataGrid.pageIndex();
                    var pageSize = dataGrid.pageSize();
                    var rowIndex = (pageIndex * pageSize) + options.rowIndex + 1;
                    $('<div>').text(rowIndex).appendTo(container);
                }
            },
            {
                allowFiltering: false,
                dataField: 'image',
                caption: 'Picture',
                cssClass: 'bullet',
                alignment: 'center',
                width: 130,
                cellTemplate: function(container, options) {
                    $('<img>')
                        .attr('src', '{{ asset('uploads/profileimg/') }}/' + options.value)
                        .addClass('profileImage')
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
                        .css({ whiteSpace: 'normal', overflow: 'visible', textOverflow: 'unset' })
                        .appendTo(container);
                }
            },
            {
                allowFiltering: true,
                alignment: 'center',
                caption: 'Full Name',
                calculateCellValue: function(data) {
                    return data.firstname + ' ' + (data.lastname || '');
                },
                cssClass: 'bullet',
                cellTemplate: function(container, options) {
                    $('<div>')
                        .text(options.value)
                        .css({ whiteSpace: 'normal', overflow: 'visible', textOverflow: 'unset' })
                        .appendTo(container);
                }
            },
            //     {
            //     allowFiltering: true,
            //     alignment: 'center',
            //     caption: 'source',
            //     calculateCellValue: function(data) {
            //         return data.pwdpinfos_source;
            //     },
            //     cssClass: 'bullet',
            //     cellTemplate: function(container, options) {
            //         $('<div>')
            //             .text(options.value)
            //             .css({ whiteSpace: 'normal', overflow: 'visible', textOverflow: 'unset' })
            //             .appendTo(container);
            //     }
            // },
            {
                dataField: 'typeofd',
                caption: 'Appointment For',
                alignment: 'center',
                cssClass: 'bullet',
                allowFiltering: true,
                cellTemplate: function(container, options) {
                    $('<div>')
                        .css({ whiteSpace: 'normal', overflow: 'visible', textOverflow: 'unset' })
                        .text(options.data.typeofd)
                        .appendTo(container);
                }
            },
            {
                dataField: 'aboard',
                caption: 'Board Name',
                alignment: 'center',
                cssClass: 'bullet',
                calculateCellValue: function(data) {
                    return data.aboard;
                },
                cellTemplate: function(container, options) {
                    $('<div>')
                        .text(options.value)
                        .css({ whiteSpace: 'normal', overflow: 'visible', textOverflow: 'unset' })
                        .appendTo(container);
                }
            },
            {
                dataField: 'ddate',
                caption: 'Appointment Date',
                alignment: 'center',
                cssClass: 'bullet',
                allowFiltering: true,
                calculateCellValue: function(data) {
                    return data.ddate;
                },
                cellTemplate: function(container, options) {
                    $('<div>').text(options.value).css({
                        whiteSpace: 'normal', overflow: 'visible', textOverflow: 'unset'
                    }).appendTo(container);
                }
            },
            {
                caption: 'Actions',
                alignment: 'center',
                cssClass: 'bullet',
                cellTemplate: function(container, options) {
                    if (role == 'vendor') {
                        $('<a class="btn btn-sm btn-primary">')
                            .text('View Details')
                            .attr('href', '/user-registration/' + options.data.pwdpinfos_id)
                            .appendTo(container);
                        $('<br>').appendTo(container);
                        $('<a class="btn btn-sm btn-primary">')
                            .text('Old Record Medical Report/Certificate')
                            .attr('href', '/medicalreport/oldcreate/' + options.data.id)
                            .appendTo(container);
                        $('<br>').appendTo(container);
                    } else if (role == 'Assessment Board') {
                        $('<a class="btn btn-sm btn-success">')
                            .text('View Details')
                            .attr('href', '/user-registration/' + options.data.id)
                            .appendTo(container);
                        $('<br>').appendTo(container);
                        $('<a class="btn btn-sm btn-primary">')
                            .text('View Appointment details')
                            .attr('href', '/appointment/' + options.data.id)
                            .appendTo(container);
                        $('<br>').appendTo(container);
                    } else {
                        $('<a class="btn btn-sm btn-primary">')
                            .text('View Appointment details')
                            .attr('href', '/appointment/' + options.data.id)
                            .appendTo(container);
                        $('<br>').appendTo(container);
                        $('<a class="btn btn-sm btn-primary">')
                            .text('Edit')
                            .attr('href', '/appointment/' + options.data.appointment_id + '/editverify')
                            .appendTo(container);
                        $('<br>').appendTo(container);
                        $('<a class="btn btn-sm btn-primary">')
                            .text('Medical Report')
                            .attr('href', '/medicalreport/create/' + options.data.id)
                            .appendTo(container);
                    }
                }
            }
        ],

      headerFilter: {
    visible: true,
    allowSearch: true,
    showRelevantValues: true,
},
onRowPrepared: function(e) {
    // Check if the row is a data row
    if (e.rowType === 'data') {
       
        // Safely check if pwdpinfos_source exists and if it's 'Dastak'
        if (e.data.pwdpinfos_source && e.data.pwdpinfos_source === 'Dastak') {
             console.log('Row Data:', e.data); // Log the row data for debugging

            // Apply light green for 'Dastak' sourced rows
   $(e.rowElement).css('color', 'red');
        } else {
            // Optionally handle other cases
            // Apply another color or no color for rows not matching 'Dastak'
            e.rowElement[0].style.backgroundColor = ''; // Leave default
        }
    }
}

    }).dxDataGrid('instance');
</script>

                        </div>
                    </div>
                @endsection
            </div>
        </div>
    </div>
</x-app-layout>
