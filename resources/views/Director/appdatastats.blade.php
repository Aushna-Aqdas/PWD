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

                                                <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">
                                                    Detail View of PWD`s APP Users at
                                                    @if ($id == 'Loggedin')
                                                        SIGNIN
                                                    @elseif($id == 'Registered')
                                                        SIGNUP
                                                    @elseif($id == 'Pwdpinfos')
                                                        Registeration
                                                    @elseif($id == 'Appointments')
                                                        Appointment
                                                    @elseif($id == 'NashemanRequests')
                                                        Nasheman
                                                    @elseif($id == 'DRTCrequests')
                                                        DRTC
                                                    @elseif($id == 'Reassessments')
                                                        Reassessment
                                                    @elseif($id == 'Reassessments')
                                                        Update Information
                                                    @endif
                                                    Stage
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

                                .profileImage {
                                    max-width: 70px;
                                    height: auto;
                                    display: block;
                                    margin-left: auto;
                                    margin-right: auto;
                                }
                            </style>
                            <script>
                                var apprequest = @json($id);
                                var appdate = @json($name);
                                const dataGrid = $('#gridContainer').dxDataGrid({
                                    dataSource: @json($jsonDecodepwdpinfos),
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
                                            caption: 'Sr. No.',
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
                                        }, {
                                            allowFiltering: true,
                                            alignment: 'center',
                                            caption: 'Name',
                                            calculateCellValue: function(data) {

                                                if (apprequest == 'Registered' || apprequest == 'Loggedin') {
                                                    return data.name;
                                                } else if (apprequest == 'Pwdpinfos ' || 'UpdateInfos' || 'Reassessments' ||
                                                    'DRTCrequests' || 'NashemanRequests' || 'Appointments') {
                                                    if (data.lastname == null) {
                                                        data.lastname = '';
                                                    }
                                                    return data.firstname + ' ' + data.lastname;
                                                }
                                            },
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
                                        }, {
                                            dataField: 'gender',
                                            caption: 'Gender',
                                            dataType: 'string',
                                            alignment: 'center',
                                            allowGrouping: false,
                                            cssClass: 'bullet',
                                            visible: apprequest !== 'Registered' && apprequest !== 'Loggedin',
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
                                        }, {
                                            dataField: 'cnic',
                                            caption: 'CNIC',
                                            dataType: 'string',
                                            alignment: 'center',
                                            allowGrouping: false,
                                            cssClass: 'bullet',
                                            visible: apprequest == 'Registered',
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
                                        }, {
                                            dataField: 'cnic',
                                            caption: 'CNIC',
                                            dataType: 'string',
                                            alignment: 'center',
                                            allowGrouping: false,
                                            cssClass: 'bullet',
                                            visible: apprequest != 'Registered',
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
                                        }
                                        // , {
                                        //     dataField: 'email'
                                        //     , caption: 'Email'
                                        //     , alignment: 'center'
                                        //     , cssClass: 'bullet'
                                        //     , visible: apprequest == 'Registered' || apprequest == 'Loggedin'
                                        //     , calculateCellValue: function(data) {
                                        //         return data.email;
                                        //     }
                                        //     , cellTemplate: function(container, options) {
                                        //         $('<div>')
                                        //             .text(options.value)
                                        //             .css({
                                        //                 whiteSpace: 'normal'
                                        //                 , overflow: 'visible'
                                        //                 , textOverflow: 'unset'
                                        //             })
                                        //             .appendTo(container);
                                        //     }
                                        // }

                                        ,
                                        {
                                            dataField: 'lastlogin_at',
                                            caption: 'Sign In (APP)',
                                            alignment: 'center',
                                            cssClass: 'bullet'
                                                // , visible: apprequest == 'Registered'
                                                ,
                                            calculateCellValue: function(data) {
                                                if (data.lastlogin_at == null) {
                                                    return data.lastlogin_at;
                                                } else {
                                                    return data.lastlogin_at.substring(0, 10);
                                                }
                                            },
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
                                        }, {
                                            dataField: 'dob',
                                            caption: 'Date of Birth',
                                            alignment: 'center',
                                            cssClass: 'bullet',
                                            visible: apprequest != 'Registered' && apprequest != 'Loggedin',
                                            calculateCellValue: function(data) {
                                                return data.dob;
                                            },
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
                                            caption: 'Board Name',
                                            alignment: 'center',
                                            cssClass: 'bullet',
                                            allowFiltering: true,
                                            visible: apprequest == 'Registered' || apprequest == 'Pwdpinfos' || apprequest ==
                                                'Loggedin',
                                            calculateCellValue: function(data) {
                                                return data.board;
                                            },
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
                                            caption: 'Board Name',
                                            alignment: 'center',
                                            cssClass: 'bullet',
                                            allowFiltering: true,
                                            visible: apprequest == 'Updateinfos' || apprequest == 'Reassessments' || apprequest ==
                                                'DRTCrequests' || apprequest == 'NashemanRequests' || apprequest == 'Appointments',
                                            calculateCellValue: function(data) {
                                                return data.aboard;
                                            },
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
                                        }
                                        // , {
                                        //         caption: 'District Name'
                                        //         , alignment: 'center'
                                        //         , cssClass: 'bullet'
                                        //         , allowFiltering: true
                                        //         , visible: apprequest == 'Registered' || apprequest == 'Pwdpinfos' || apprequest == 'Loggedin' 
                                        //         , calculateCellValue: function(data) {
                                        //             return data.district;
                                        //         }
                                        //         , cellTemplate: function(container, options) {
                                        //             $('<div>')
                                        //                 .text(options.value)
                                        //                 .css({
                                        //                     whiteSpace: 'normal'
                                        //                     , overflow: 'visible'
                                        //                     , textOverflow: 'unset'
                                        //                 })
                                        //                 .appendTo(container);
                                        //         }
                                        //     }
                                        //     , {
                                        //         caption: 'District Name'
                                        //         , alignment: 'center'
                                        //         , cssClass: 'bullet'
                                        //         , allowFiltering: true
                                        //         , visible: apprequest == 'Updateinfos' || apprequest == 'Reassessments' || apprequest == 'DRTCrequests' || apprequest == 'NashemanRequests' || apprequest == 'Appointments'
                                        //         , calculateCellValue: function(data) {
                                        //             return data.adistrict;
                                        //         }
                                        //         , cellTemplate: function(container, options) {
                                        //             $('<div>')
                                        //                 .text(options.value)
                                        //                 .css({
                                        //                     whiteSpace: 'normal'
                                        //                     , overflow: 'visible'
                                        //                     , textOverflow: 'unset'
                                        //                 })
                                        //                 .appendTo(container);
                                        //         }
                                        //     }
                                        ,
                                        {
                                            dataField: 'created_at',
                                            caption: function(data) {
                                                if (apprequest == 'Loggedin') {
                                                    return "Registration in system (Date)";
                                                } else if (apprequest == 'Registered') {
                                                    return "SIGN UP Date";
                                                } else if (apprequest == 'Pwdpinfos') {
                                                    return "Registration Date";
                                                } else if (apprequest == 'Appointments') {
                                                    return "Appointment Date";
                                                } else if (apprequest == 'UpdateInfos') {
                                                    return "Update Infos Date";
                                                } else if (apprequest == 'Reassessments') {
                                                    return "Reassessments Date";
                                                } else if (apprequest == 'DRTCrequests') {
                                                    return "DRTC Request Date";
                                                } else if (apprequest == 'NashemanRequests') {
                                                    return "Nasheman Request Date";
                                                }
                                            },
                                            alignment: 'center',
                                            cssClass: 'bullet'
                                                // , visible: apprequest == 'Registered'
                                                ,
                                            calculateCellValue: function(data) {
                                                return data.created_at.substring(0, 10);
                                            },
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
                                        }, {
                                            caption: 'Activity',
                                            alignment: 'center',
                                            cssClass: 'bullet',
                                            cellTemplate: function(container, options) {
                                                var id = options.data.user_id;

                                                var div = $('<div>')
                                                            .css({
                                                                whiteSpace: 'normal',
                                                                overflow: 'visible',
                                                                textOverflow: 'unset'
                                                            })
                                                            .appendTo(container);
                                                            $.ajax({
                                                                    url: "{{ url('get-activity-by-appuser') }}",
                                                                    type: "POST",
                                                                    data: {
                                                                        user_id: id,
                                                                        date: appdate,
                                                                        _token: '{{ csrf_token() }}'
                                                                    },
                                                                    dataType: 'json',
                                                                    success: function(result) {
                                                                        console.log('result id: ', result.user);
                                                                        div.text(result.user);
                                                                    },
                                                                    error: function(error) {
                                                                        console.error("AJAX request error:", error);
                                                                    }
                                                                });
                                            }
                                        }, {
                                            caption: 'Actions',
                                            alignment: 'center',
                                            cssClass: 'bullet',
                                            visible: apprequest !== 'Registered' && apprequest !== 'Loggedin',
                                            cellTemplate: function(container, options) {
                                                if (apprequest == 'Pwdpinfos') {
                                                    $('<a style="" class="btn btn-sm btn-primary">')
                                                        .text('View Details')
                                                        .attr('href', '/user-registration/' + options.data.id)
                                                        .appendTo(container);
                                                    $('<br>').appendTo(container);
                                                } else if (apprequest == 'Updateinfos' || apprequest == 'Reassessments' ||
                                                    apprequest == 'DRTCrequests' || apprequest == 'NashemanRequests' ||
                                                    apprequest == 'Appointments') {
                                                    $('<a style="" class="btn btn-sm btn-success">')
                                                        .text('View Details')
                                                        .attr('href', '/user-registration/' + options.data.id)
                                                        .appendTo(container);
                                                    $('<br>').appendTo(container);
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

                                }).dxDataGrid('instance');

                                function fetchDataById(id) 
                                {
                                    var user_id = id;
                                        $.ajax({
                                            url: "{{ url('get-activity-by-appuser') }}",
                                            type: "POST",
                                            data: {
                                                user_id: user_id,
                                                _token: '{{ csrf_token() }}'
                                            },
                                            dataType: 'json',
                                            success: function(result) {
                                                console.log('result id: ',result.user);
                                            },
                                            error: function(error) {
                                                console.error("AJAX request error:", error);
                                            }
                                        });
                                }
                            </script>
                            <script>
                                $(document).ready(function() {
                                        var user_id = this.value;
                                        console.log(user_id);
                                        $.ajax({
                                            url: "{{ url('get-activity-by-appuser') }}",
                                            type: "POST",
                                            data: {
                                                user_id: user_id,
                                                _token: '{{ csrf_token() }}'
                                            },
                                            dataType: 'json',
                                            success: function(result) {
                                                console.log(result);
                                                // $('#SubAdminDep').html(
                                                //     '<option value="">Select Sub Administrative Departments</option>'
                                                // );

                                                // $.each(result.subcategory, function(key, value) {
                                                //     $("#SubAdminDep").append('<option selected value="' + value
                                                //         .id + '">' +
                                                //         value.name + '</option>');

                                                // });
                                            }
                                    });
                                });
                            </script>
                        @endsection
                    </div>

                </div>
            </div>
</x-app-layout>
