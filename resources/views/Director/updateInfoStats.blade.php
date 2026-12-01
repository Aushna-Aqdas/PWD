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

                        <!-- registration <button> css -->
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

                                            <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">Update Information PWD`s Cases</h1>

                                        </div>

                                        <!-- Grid column -->

                                    </div>

                                    <!-- Grid row -->
                                     <div class="dx-viewport demo-container ">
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
                            <script>
                                const dataGrid = $('#gridContainer').dxDataGrid({
                                    dataSource: @json($tevta),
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

                                    columns: [
                                        {
                                            caption: 'Sr. No.',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                minWidth: 60,
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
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
                                                caption: 'District Name',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true,
                                                dataType: 'string',
                                                minWidth: 200,
                                                dataField: 'dname',
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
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
                                                },
                                                calculateCellValue: function(data) {
                                                    return data.dname;
                                                }
                                            },
                                        {
                                            caption: 'Board Name',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true, wordWrapEnabled: true,
                                                minWidth: 200,
                                                calculateCellValue: function(data) {
                                                    return  data.mname;
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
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
                                                caption: 'Image',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true,
                                                wordWrapEnabled: true,
                                                minWidth: 150,
                                                calculateCellValue: function(data) {
                                                    return  data.image+data.image2;
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofield/image/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                            }
                                        },
                                        {
                                                caption: 'Contact No.',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true,
                                                wordWrapEnabled: true,
                                                minWidth: 150,
                                                calculateCellValue: function(data) {
                                                    return  data.phone+data.phone2;
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofield/phone/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                            }
                                        },
                                        {
                                                caption: 'Temp. Address',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true,
                                                wordWrapEnabled: true,
                                                minWidth: 150,
                                                calculateCellValue: function(data) {
                                                    return  data.ppaddress+data.ppaddress2;
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofield/ppaddress/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                            }
                                        },  

                                        {
                                                caption: 'First Name',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true,
                                                wordWrapEnabled: true,
                                                minWidth: 150,
                                                calculateCellValue: function(data) {
                                                    return  data.firstname;
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofield/firstname/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                            }
                                        },
                                        {
                                            caption: 'Last Name',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true, wordWrapEnabled: true,
                                                minWidth: 150,
                                                calculateCellValue: function(data) {
                                                    return  data.lastname;
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofield/lastname/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                            }
                                        },
                                        {
                                                caption: 'Relationship',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true, wordWrapEnabled: true,
                                                minWidth: 150,
                                                calculateCellValue: function(data) {
                                                    return  data.relationship;
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofield/relationship/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                }
                                            },
                                            {
                                                caption: 'Spouse/Father Name',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true, wordWrapEnabled: true,
                                                minWidth: 150,
                                                calculateCellValue: function(data) {
                                                    return  data.father_spouse_name;
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofield/father_spouse_name/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                }
                                            },
                                            {
                                                caption: 'Gender',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true, wordWrapEnabled: true,
                                                minWidth: 150,
                                                calculateCellValue: function(data) {
                                                    return  data.gender;
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofield/gender/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                }
                                            },
                                            {
                                                caption: 'CNIC',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true, wordWrapEnabled: true,
                                                minWidth: 150,
                                                calculateCellValue: function(data) {
                                                    return  data.cnic;
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofield/cnic/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                }
                                            },
                                            {
                                                caption: 'Age Group',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true, wordWrapEnabled: true,
                                                minWidth: 150,
                                                calculateCellValue: function(data) {
                                                    return  data.agegroup;
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofield/agegroup/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                }
                                            },
                                            {
                                                caption: 'Date Of Birth',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true, wordWrapEnabled: true,
                                                minWidth: 150,
                                                calculateCellValue: function(data) {
                                                    return  data.dob;
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofield/dob/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                }
                                            },
                                            {
                                                caption: 'Permanent Address',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true, wordWrapEnabled: true,
                                                minWidth: 150,
                                                calculateCellValue: function(data) {
                                                    return  data.paddress;
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofield/paddress/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                }
                                            },
                                            {
                                                caption: 'Marital Status',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true, wordWrapEnabled: true,
                                                minWidth: 150,
                                                calculateCellValue: function(data) {
                                                    return  data.maritalstatus;
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofield/maritalstatus/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                }
                                            },
                                            {
                                                caption: 'No. of Dependent family',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true, wordWrapEnabled: true,
                                                minWidth: 150,
                                                calculateCellValue: function(data) {
                                                    return  data.depfamily;
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofield/depfamily/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                }
                                            },
                                            {
                                                caption: 'Religion',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true, wordWrapEnabled: true,
                                                minWidth: 150,
                                                calculateCellValue: function(data) {
                                                    return  data.religion;
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofield/religion/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                }
                                            },
                                            {
                                                caption: 'Nationality',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true, wordWrapEnabled: true,
                                                minWidth: 150,
                                                calculateCellValue: function(data) {
                                                    return  data.nationality;
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofield/nationality/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                }
                                            },
                                            {
                                                caption: 'Registration Date',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true, wordWrapEnabled: true,
                                                minWidth: 150,
                                                calculateCellValue: function(data) {
                                                    return  data.regdate;
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofield/regdate/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                }
                                            },
                                            {
                                                caption: 'Latest Qualification',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true, wordWrapEnabled: true,
                                                minWidth: 150,
                                                calculateCellValue: function(data) {
                                                    return  data.qualification;
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofield/qualification/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                }
                                            },
                                            {
                                                caption: 'Latest Qualification',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true, wordWrapEnabled: true,
                                                minWidth: 150,
                                                calculateCellValue: function(data) {
                                                    return  data.qualification;
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofield/qualification/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                }
                                            },
                                            {
                                                caption: 'Education Institute',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true, wordWrapEnabled: true,
                                                minWidth: 150,
                                                calculateCellValue: function(data) {
                                                    return  data.uniname;
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofield/uniname/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                }
                                            },
                                            {
                                                caption: 'Degree Name',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true, wordWrapEnabled: true,
                                                minWidth: 150,
                                                calculateCellValue: function(data) {
                                                    return  data.degreename;
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofield/degreename/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                }
                                            },
                                            {
                                                caption: 'Major Subject',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true, wordWrapEnabled: true,
                                                minWidth: 150,
                                                calculateCellValue: function(data) {
                                                    return  data.majorsub;
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofield/majorsub/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                }
                                            },
                                            {
                                                caption: 'Grade ',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true, wordWrapEnabled: true,
                                                minWidth: 150,
                                                calculateCellValue: function(data) {
                                                    return  data.grade;
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofield/grade/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                }
                                            },
                                            {
                                                caption: 'Passing Year',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true, wordWrapEnabled: true,
                                                minWidth: 150,
                                                calculateCellValue: function(data) {
                                                    return  data.passingyear;
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofield/passingyear/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                }
                                            },

                                            {
                                                caption: 'Company Name',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true, wordWrapEnabled: true,
                                                minWidth: 150,
                                                calculateCellValue: function(data) {
                                                    return  data.companyname;
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofield/companyname/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                }
                                            },
                                            {
                                                caption: 'Designation',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true, wordWrapEnabled: true,
                                                minWidth: 150,
                                                calculateCellValue: function(data) {
                                                    return  data.designation;
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofield/designation/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                }
                                            },
                                            {
                                                caption: 'Job Type',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true, wordWrapEnabled: true,
                                                minWidth: 150,
                                                calculateCellValue: function(data) {
                                                    return  data.jobtype;
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofield/jobtype/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                }
                                            },
                                            {
                                                caption: 'Data From',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true, wordWrapEnabled: true,
                                                minWidth: 150,
                                                calculateCellValue: function(data) {
                                                    return  data.datefrom;
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofield/datefrom/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                }
                                            },
                                            {
                                                caption: 'Date To',
                                                alignment: 'center',
                                                cssClass: 'bullet',
                                                allowFiltering: true, wordWrapEnabled: true,
                                                minWidth: 150,
                                                calculateCellValue: function(data) {
                                                    return  data.dateto;
                                                },
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/updateinfofield/dateto/' + options.data.tid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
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
                            </script>
                            <?php $i++; ?>
                                </div>
                            </div>

                            </p>

                            <script>
                                $(document).ready(function() {
                                    $('#myTable').dataTable();
                                });
                            </script>
                            <script type="text/javascript" src="jquery.dataTables.js"></script>
                            <script type="text/javascript" src="dataTables.filter.html.js"></script>
                        </div>


                    @endsection
                </div>

            </div>
        </div>




</x-app-layout>
