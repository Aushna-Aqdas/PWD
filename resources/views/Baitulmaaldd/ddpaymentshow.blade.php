<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.0.0/jquery.min.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.0.0/jspdf.umd.min.js"></script>
{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.9/jspdf.plugin.autotable.min.js"></script> --}}
<link type="text/css" href="{{ asset('admin/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
<link type="text/css" href="{{ asset('admin/bootstrap/css/bootstrap-responsive.min.css') }}" rel="stylesheet">
<link type="text/css" href="{{ asset('admin/css/theme.css') }}" rel="stylesheet">
<link type="text/css" href="{{ asset('admin/images/icons/css/font-awesome.css') }}" rel="stylesheet">
<link type="text/css" href="{{ asset('http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600') }}"
    rel='stylesheet'>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css"
    integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>


{{-- script for sidebar --}}
<script src="../../plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- ChartJS -->
<script src="../../plugins/chart.js/Chart.min.js"></script>
<!-- AdminLTE App -->
<script src="../../dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="../../dist/js/demo.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet" />

<style>
    .today {
        margin-top: 1%;
        font-size: 25px;
        font-weight: bold;
    }

    .inlinetexts {
        font-size: 20px;
        font-weight: bold;
        margin-left: 20%;
        display: inline-block;
    }

    .container {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .inline-texts {
        font-size: 20px;
        font-weight: bold;
    }

    .inline-texts span {
        margin-right: 20px;
    }

    @media screen and (max-width: 768px) {
        .inline-texts {
            font-size: 16px;
        }

        .bullet {
            font-size: 30px !important;
        }
    }

    .dx-list-item {

        width: auto;
        min-width: 0;
    }

    .modal {
        max-height: 350px;
    }

    .modal a.close-modal {
        top: 10.5px !important;
        right: 10px !important;
    }

    .dropbtn {
        color: black;
        font-size: 20px;
        border: none;
        font-weight: bold;
        padding: 10px;
        border: 2px solid black;
    }

    .dropdown {
        position: relative;
        display: inline-block;
    }

    .dropdown-content {
        display: none;
        position: absolute;
        background-color: #f1f1f1;
        min-width: 160px;
        box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
        z-index: 1;
    }

    .dropdown-content a {
        color: black;
        padding: 12px 16px;
        text-decoration: none;
        display: block;
        font-size: 12px;
    }

    .active {
        display: block !important;
    }

    .custom-button-style {
        background: green;
        font-size: 12px;
        color: white;
        text-align: center;
    }

    .dx-button-has-text .dx-button-content {
        padding: 10px;
    }

    .custom-button-style .dx-icon {
        font-size: 12px;
        color: white;
        text-align: center;
    }

    .custom-button-style:hover {
        background-color: green;
    }
</style>
<?php
$array = [];
$a = 0;
$b = 1;
foreach ($ddentries as $data) {
    $array[$a]['eid'] = $b;
    $array[$a]['id'] = $data->id;
    $array[$a]['name'] = $data->applicantname;
    $array[$a]['cnic'] = $data->cnic;
    $array[$a]['category'] = $data->category;
    // $array[$a]['application'] = $data->reg_date;
  $original_date = $data->reg_date;
    $timestamp = strtotime($original_date);
    $array[$a]['application'] = date("d-m-Y", $timestamp);
    $array[$a]['fname'] = $data->fathername;
    $array[$a]['contact'] = $data->contact;
    $array[$a]['amount'] = $data->amount;
  $array[$a]['meeting_date'] = date('d-m-y', strtotime($data->meeting_date));
    // $array[$a]['meeting_date'] = $data->meeting_date;
    $array[$a]['district'] = $data->district;

    $a++;
    $b++;
}

?>

<div class="container-fluid ">
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
@if (session('bug'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('bug') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

    <div class="row" style="margin:0;padding:0;">
        <div class="col-md-12" style="margin-top:0;">
            {{-- <a href="/status" class="btn btn-success mb-2">Back</a> --}}
            <div class="card" style="margin-bottom:100px;">
                <div class="card-header text-center">
                    <h1 class="card-title" style="font-weight: bold;text-align:center;font-size:25px;color:#588739;">
                        <u>APPLICATIONS AFTER COMMITTEE VERIFICATION</u>
                    </h1>




                </div>
                <!-- /.card-header -->
               

              
                <div class="dx-viewport demo-container" style="overflow-x:auto">

                    <div class="table-responsive p-4" id="gridContainer">

                    </div>
                </div>
                <form method="get" id="farwardprint">

                </form>

                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>


    </div>


</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"
    integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<script type="text/javascript" src="js/bootstrap.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.css" />

<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script> -->
<script src="https://cdn3.devexpress.com/jslib/23.1.3/js/dx.all.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
    window.jsPDF = window.jspdf.jsPDF;
    $(() => {
        var dataSource = @json($array);
        var totalCount = dataSource.length;
        var dataGrid;
        $('#gridContainer').dxDataGrid({
            dataSource: dataSource,
            paging: {
                pageSize: 10,
            },
            pager: {
                showPageSizeSelector: true,
                allowedPageSizes: [30, 50, 100],
            },
            remoteOperations: false,
            searchPanel: {
                visible: true,
                highlightCaseSensitive: true,
                onValueChanged: function(e) {
                    var totalCount = dataGrid.totalCount();
                    $('.total-count').text('Total Search Count: ' + totalCount);
                }
            },
            groupPanel: {
                visible: false
            },
            grouping: {
                autoExpandAll: false,
            },
            onContentReady: function(e) {
                dataGrid = e.component;
                $('<div>')
                    .addClass('total-count')
                    .text('Total Search Count: ' + totalCount)
                    .prependTo(e.element);

                $(e.element).find('.dx-datagrid-headers .bullet').css('background-color',
                    '#F0F8FF');
            },
            export: {
                enabled: true,
                formats: ['pdf', 'xlsx'],
            },
            onExporting(e) {
                if (e.format === 'xlsx') {
                    const workbook = new ExcelJS.Workbook();
                    const worksheet = workbook.addWorksheet('Members');
                    DevExpress.excelExporter.exportDataGrid({
                        component: e.component,
                        worksheet,
                        autoFilterEnabled: true,
                    }).then(() => {
                        workbook.xlsx.writeBuffer().then((buffer) => {
                            saveAs(new Blob([buffer], {
                                type: 'application/octet-stream'
                            }), 'Members.xlsx');
                        });
                    });
                } else if (e.format === 'pdf') {
                    const doc = new jsPDF();
                    DevExpress.pdfExporter.exportDataGrid({
                        jsPDFDocument: doc,
                        component: e.component,
                    }).then(() => {
                        doc.save('FrontDesk.pdf');
                    });
                }
            },
            allowColumnReordering: true,
            rowAlternationEnabled: true,
            showBorders: true,
            columns: [{
                    dataField: 'eid',
                    caption: 'Sr.',
                    cssClass: 'bullet',
                    alignment: 'center',
                    allowFiltering: false,
                    width: 40,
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
                    dataField: 'name',
                    caption: 'Name',
                    cssClass: 'bullet',
                    alignment: 'center',
                    width: 150,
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
                        width: 130,
                        cellTemplate: function(container, options) {
                            var link = $('<a>')
                                .attr('href', '/dddetail/'+options.data.id)
                                .text(options.value)
                                .css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset',
                                    color: 'blue' 
                                })
                                .appendTo(container);
                        }
                    },
                {
                    dataField: 'category',
                    caption: 'Category',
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
                    dataField: 'application',
                    caption: 'Application Date',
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
                    dataField: 'fname',
                    caption: 'Father Name',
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
                    dataField: 'contact',
                    caption: 'Cell No',
                    dataType: 'string',
                    alignment: 'center',
                    allowGrouping: false,
                    cssClass: 'bullet',
                    width:120,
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
                    width:120,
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
                    dataField: 'meeting_date',
                    caption: 'Meeting Date',
                    dataType: 'string',
                    alignment: 'center',
                    allowGrouping: false,
                    cssClass: 'bullet',
                    width:150,
                    cellTemplate:function(container, options) {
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
                    dataField: 'amount',
                    caption: 'Amount',
                    dataType: 'string',
                    alignment: 'center',
                    allowGrouping: false,
                    cssClass: 'bullet',
                    width:120,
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
                // {
                //     dataField: '',
                //     caption: 'Action',
                //     cssClass: 'bullet',
                //     alignment: 'center',
                //     type: "buttons",
                //     cellTemplate: function(container, options) {
                       
                //         var select = $("<select>")
                //             .addClass("bullet")
                //             .attr("required", "required")
                //             .css("border-style", "none")
                //             .appendTo(container);
                //         $("<option>")
                //             .val("")
                //             .text("Action")
                //             .appendTo(select);
                //             $("<option>")
                //             .val("cancelchecque")
                //             .text("Cancel Cheque")

                //             .appendTo(select);

                //             select.on('change',function(e){
                                
                //       if(e.target.value == 'cancelchecque'){
                //         $('#farwardprint').attr('action','/cancellchecque/'+options.data.id);
                //         $('#farwardprint').submit();
                //       }
                  
                //       });

                //     }


                // },
               
            ],
            headerFilter: {
                visible: true,
                // allowSearch: true,
                showRelevantValues: true,
            },
            onContentReady: function(e) {
                $(e.element).find('.dx-datagrid-headers .bullet').css('background-color',
                    '#F0F8FF');
            },
            toolbar: {
                items: [{
                        location: 'before',
                        widget: 'dxButton',
                        options: {
                            icon: 'back',
                            text: 'Back',
                            onClick: function() {
                                window.location.href = '/ddbmdashboard';
                            },

                            elementAttr: {
                                class: 'custom-button-style'
                            }
                        }
                    },

                    'exportButton',
                    'searchPanel'
                ]
            },

        });
    });
</script>
