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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">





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
      $array[$a]['fathername'] = $data->fathername;
    $array[$a]['cnic'] = $data->cnic;
    $array[$a]['category'] = $data->category;
      $array[$a]['contact'] = $data->contact;
      $array[$a]['priority'] = $data->priority;
      $array[$a]['deoacceptDecision'] = $data->deoacceptDecision;

  
  $original_date = $data->reg_date;
    $timestamp = strtotime($original_date);
    $array[$a]['application'] = date("d-m-Y", $timestamp);
    foreach ($memberNames as $member) {
        if ($data->assign_to == $member->id) {
            $array[$a]['assign_to'] = $member->name;
            break;
        }
    }
    $array[$a]['pmtcode'] = $data->pmtcode;
    $a++;
    $b++;
}

?>

@if ($message = Session::get('error'))
  <div class="alert alert-danger alert-block">
      <button type="button" class="close" data-dismiss="alert">×</button>
      <strong>{{ $message }}</strong>
  </div>
@endif

<div class="container-fluid ">
    <div class="row" style="margin:0;padding:0;">
        <div class="col-md-12" style="margin-top:0;">
            {{-- <a href="/status" class="btn btn-success mb-2">Back</a> --}}
            <div class="card" style="margin-bottom:100px;">
                <div class="card-header text-center">
                    <h1 class="card-title" style="font-weight: bold;text-align:center;font-size:25px;color:#588739;">
                        <u> VERIFIED APPLICATIONS</u>
                    </h1>




                </div>
                <!-- /.card-header -->
               
                <form method="get" id="form">

                </form>
                <form method="get" id="farwardprint">

                </form>
              
                <div class="dx-viewport demo-container" style="overflow-x:auto">

                    <div class="table-responsive p-4" id="gridContainer">

                    </div>
                </div>


                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
        <div class="modal" id="objectionDialog" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body card">
                 

  <form action="" method="get" id='submit'>
@csrf


                   
                        <div class="form-row">
                     
                            <div class="col-sm-12">
                                <label><b>Select Member</b></label>
                                <select class="form-control" name="assign_to" id="assign_to">
                                    <option value="" selected>Select Member</option>
                                    @foreach($memberNames as $member)
                                        <option value="{{ $member->id }}">
                                            {{ $member->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                        </div>
                    <div class="row mt-4">
                        <div class="col-md-4"></div>
                        <div class="col-md-4">
                            <button type="" id="button" name="submit"
                                class="btn btn-primary">Update</button>
                        </div>
                        <div class="col-md-4"></div>
                    </div>
                </form>
                </div>
            </div>
        </div>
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
                        dataField: 'fathername',
                        caption: 'Father/Husband Name',
                        dataType: 'string',
                        alignment: 'center',
                        allowGrouping: false,
                        cssClass: 'bullet',
                        width: 200,
                        cellTemplate: function(container, options) {
                            $('<div>')
                                .text(options.value)
                                .css({
                                    whiteSpace: 'normal',
                                    overflow: 'visible',
                                    textOverflow: 'unset',
                              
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
    width: 200,
    cellTemplate: function(container, options) {
        // Check if deoacceptDecision is 'yes' and set the background color
        var backgroundColor = options.data.deoacceptDecision === 'yes' ? 'red' : '';

        // Create a container for the CNIC link and flag
        var rowContainer = $('<div>')
            .css({
                display: 'flex',
                alignItems: 'center', // Center items vertically
                justifyContent: 'center', // Center items horizontally
                backgroundColor: backgroundColor, // Apply background color if needed
            });

        // Create the CNIC link
        var link = $('<a>')
            .attr('href', '/dddetail/' + options.data.id)
            .text(options.value)
            .css({
                whiteSpace: 'normal',
                overflow: 'visible',
                textOverflow: 'unset',
                color: 'blue',
                marginRight: '10px' // Add space between the link and the flag
            })
            .appendTo(rowContainer);

        // Add a blinking flag if priority is 1
        if (options.data.priority == 1) {
            $('<div>')
                .addClass('blinking-flag') // Apply blinking class
                .html('<i class="fas fa-flag"></i>') // Use Font Awesome for the flag icon
                .appendTo(rowContainer);
        }

        // Append the row container to the main container
        rowContainer.appendTo(container);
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
                    dataField: 'contact',
                    caption: 'Cell No.',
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
                    dataField: 'pmtcode',
                    caption: 'PMT Score',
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
                    dataField: 'assign_to',
                    caption: 'Assigned Member',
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
                    dataField: '',
                    caption: 'Action',
                    cssClass: 'bullet',
                    alignment: 'center',
                    type: "buttons",
                    cellTemplate: function(container, options) {
                       
                        var select = $("<select>")
                            .addClass("bullet")
                            .attr("required", "required")
                            .css("border-style", "none")
                            .appendTo(container);
                        $("<option>")
                            .val("")
                            .text("Action")
                            .appendTo(select);
                            $("<option>")
                            .val("Update Member")
                            .text("Update Member")
                            .appendTo(select);

                        $("<option>")
                            .val("View & Print")
                            .text("View & Print")

                            .appendTo(select);

                            $("<option>")
                            .val("Upload")
                            .text("Upload")

                            .appendTo(select);

                            select.on('change',function(e){
                                if(e.target.value == 'Update Member'){
                                    $('#objectionDialog').modal('show');
                            $('#submit').attr('action','/updatemember/'+options.data.id);
                      }          
                      if(e.target.value == 'View & Print'){
                        $('#farwardprint').attr('action','/deoverify/'+options.data.id);
                        $('#farwardprint').submit();
                      }
                      if(e.target.value == 'Upload'){
                        $('#form').attr('action','/uploadforms/'+options.data.id);
                        $('#form').submit();
                      }
                      });

                    }


                },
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
                            onContentReady: function(e) {
                    // Apply the background color when the button is rendered
                    $(e.element).find('.dx-button').css({
                        'background-color': 'green',
                        'color': 'white', // Optional: Set text color
                        'border': 'none'  // Optional: Remove border
                    });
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
<style>
    /* CSS for the blinking effect */
    
    .blinking-flag {
        animation: blink-animation 1s infinite alternate;
        font-weight: bold;
        color: red;
    }
    

    /* Blinking animation keyframes */
    @keyframes blink-animation {
        0% { opacity: 1; }
        50% { opacity: 0; }
        100% { opacity: 1; }
    }

    /* Styling for CNIC flag */
    .cnic-flag {
        display: inline-block;
        background-color: yellow;
        padding: 5px;
        margin-left: 10px;
        border-radius: 5px;
    }

    /* Optional: General styling for the grid columns */
    .dx-datagrid-headers .bullet {
        background-color: #F0F8FF;
    }
    
    /* Style for the checkbox column */
    .dx-datagrid-content .dx-checkbox {
        display: inline-block;
    }
    
    /* Style for the header text and cell */
    .dx-datagrid-cell {
        padding: 10px;
    }

    .dx-button.custom-button-style {
        font-weight: bold;
        background-color: #f0f8ff;
        border: 1px solid #b0c4de;
    }
</style>

 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>
