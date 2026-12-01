<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.slim.min.js"></script>
  <script src="{{asset('js/popper.min.js')}}"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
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
<body>
    <h1 class="navbar">OTP of PWD's App User</h1>
    <section class="content">
        <div class="container">
        </div>
        <div class="container-fluid">
            <div class="row">

                <div class="col-md-12">


                    <div class="row mt-2">
                        <div class="col-12">
                            <div class="card">
                                <!-- <div class="card-header">
                                    <h3 class="card-title" style="font-weight: bold">Total Count:
                                       </h3>

                                </div> -->
                                <!-- /.card-header -->
                                <div class="dx-viewport demo-container">

                                    <div class="table-responsive p-0" id="otpContainer">

                                    </div>
                                </div>


                                <!-- /.card-body -->
                            </div>
                            <!-- /.card -->
                        </div>
                    </div>
                </div>
                <!-- /.card-body -->
            </div>
        </div>
     </div><!-- /.container-fluid -->
    </section>
</body>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"
    integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
    window.jsPDF = window.jspdf.jsPDF;
    $(() => {
        $('#otpContainer').dxDataGrid({
            dataSource: @json($arrayOtp),
            paging: {
                pageSize: 20,
            },
            pager: {
                showPageSizeSelector: true,
                allowedPageSizes: [30, 50, 100],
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
            // selection: {
            //     mode: 'multiple',
            // },
            export: {
                enabled: true,
                formats: ['pdf', 'xlsx'],
                // allowExportSelectedData: true,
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
                            saveAs(new Blob([buffer], { type: 'application/octet-stream' }), 'ActiveMembers.xlsx');
                        });
                    });
                } else if (e.format === 'pdf') {
                    const doc = new jsPDF();
                    DevExpress.pdfExporter.exportDataGrid({
                        jsPDFDocument: doc,
                        component: e.component,
                        
                    }).then(() => {
                        doc.save('Otp-List.pdf');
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
                        width: 240
                    },
                    {
                        dataField: 'phoneno',
                        caption: 'Phone',
                        alignment: 'center',
                        cssClass: 'bullet',
                        width: 240
    
                    },
                    {
                        dataField: 'cnic',
                        caption: 'Cnic No',
                        dataType: 'string',
                        alignment: 'center',
                        allowGrouping: false,
                        cssClass: 'bullet',
                        width: 240
                    },
                    {
                        dataField: 'otp',
                        caption: 'Otp',
                        dataType: 'string',
                        alignment: 'center',
                        allowGrouping: false,
                        cssClass: 'bullet',
                        width: 240
                    },
    
                    {
                        dataField: 'otpVerified',
                        caption: 'Verified',
                        alignment: 'center',
                        dataType: 'string',
                        cssClass: 'bullet',
                        cellTemplate: function (container, options) {
                            if (options.data.otpVerified===null) {
                                $('<a>')
                                    .text('Not Verified')
                                    .appendTo(container);
                            }else if(options.data.otpVerified===1){
                                $('<a>')
                                    .text('')
                                    .appendTo(container);
                            }else{
                                $('<a>')
                                    .text('')
                                    .appendTo(container);
                            }
                        },
                        width: 140
                    },
                    
                ],
              
            
                headerFilter: {
                visible: true,
                allowSearch: true,
                showRelevantValues: true,
            },
        
            onContentReady: function (e) {
                $(e.element).find('.dx-datagrid-headers .bullet').css('background-color', '#F0F8FF');
            }
        });
    });
</script>
</html>
