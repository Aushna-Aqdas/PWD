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
<link rel="icon" type="image/x-icon" href="/images/BM/64.png" />
<script src= 
"https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"> 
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
    body {
        margin: 0;
        padding: 0;
        font-family: 'Nunito', sans-serif;
        background-image: url("images/design/abc1.png");
        background-repeat: no-repeat;
        background-position: center;
        background-size: cover;
        overflow-x: hidden;

    }
.container-fluid *{
  background: transparent !important;
}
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
    .bullet{
      background:#F0F8FF !important;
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
        background: green !important;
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

    .card,
    .card-header,
    .demo-container,
    .dx-toolbar,
    .dx-toolbar-items-container,
    .dx-datagrid-header-panel,
    .dx-datagrid {
        background: transparent !important;
    }

    .dx-datagrid .dx-row-alt>td {
        background: none;
    }
    .dx-command-expand{
      background:transparent;
    }
    td {
        color:black;
        font-size:11px !important;
    }
    .dx-datagrid-action{
      background: #F0F8FF !important;
    }
   .dx-header-row{
    background: #F0F8FF !important;
   }

    .dx-header-row .dx-header-filter-indicator.dx-text-content-alignment-left.dx-text-content-alignment-right,
    .dx-header-row .dx-sort-indicator.dx-text-content-alignment-left.dx-text-content-alignment-right {
        max-width: calc(100% - 34px);
        color: black;
    }
    .dx-popup-content{
      background:white !important;
    }
    .dx-popup-bottom{
      background:white !important;
    }
    .firstd{
      text-align: left !important;
    }
    #toggleRejected {
        background-color:#588739 !important;
        color: white;
        border: none;
        width: auto; 
    }
    table th {
        padding: 8px !important;
        font-size: 12px !important;
        font-family: 'Roboto', sans-serif !important;
    }
    table td {
        padding: 5px !important; 
        margin: 0;
        font-size:12px !important;
        font-family: 'Roboto', sans-serif !important;
    }
    .tehsil-width-16 {
    width: 100px !important;
}

    
</style>


<div class="container-fluid " style="background:transparent;color:white;" id="content">
    <div class="row" style="margin:0;padding:0;">
        <div class="col-md-12" style="margin:0;padding:0;">
            <a href="https://dpmis.punjab.gov.pk/" style="color:black;font-size:20px;">&#8592; Back
            </a>  
            <h1 id="heading" style="color:black;font-size:20px;">Service Provider Old Record Report</h1>

                        <div class="card" style="margin-bottom:100px;">
                <!-- /.card-header -->
                <div style="display:flex;flex-direction:row">
                <div class="col-md-12" style="margin:0;padding:0;">
                <table class="table table-bordered text-center " id="table" style="width: 100%;">
                    <thead class="text-white" style="background-color:#588739 !important; position: sticky; top: 0; z-index: 1;">
                        <tr>
                            <th width="10" colspan="3" rowspan="2" style="text-align: left;">DISTRICT</th>
                            <th scope="col" rowspan="2">BOARD</th> 
                            <th scope="col" rowspan="2">TOTAL SP OLD DATA</th>
                            <th scope="col" rowspan="2">PENDING OLD DATA</th>
                            <th scope="col" rowspan="2">RESOLVED OLD DATA</th>
                            <th scope="col" rowspan="2">INPROCESS OLD DATA</th>
                           
                        </tr>
                    </thead>
                    
                  <tbody>
                      @foreach($query as $data)
                      <tr class="expandable-row" >
                          <td class="toggle firstd" style="cursor: pointer;" colspan="3">{{$data->district}}<span class="arrow" id="arrow" style="margin-left:5px;font-size:10px;">▶</span></td>
                          <td>{{$data->board}}</td>
                          <td>{{$data->total_sp_olddata}}</td>
                          <td>{{$data->pending_sp_olddata}}</td>
                          <td>{{$data->lived_sp_olddata}}</td>
                          <td>{{$data->inprocess_sp_olddata}}</td> 
                      </tr>
            
{{-- <tr class="expanded-info" style="">
    <td colspan="13">
                            <table style="width:100%;" id="expandtable">
                                <tbody>     
                                    <tr>
                                        <td id="tehsil" width="13.5%" style="text-align: right;"></td>
                                        <td id="fund" width="12.7%" style="text-align: center;"></td>
                                        <td id="total" width="10.8%" style="text-align: center;"></td>
                                        <td id="assign" width="9.9%" style="text-align: center;"></td>
                                        <td  id="recomend" width="9%" style="text-align: center;"></td>
                                        <td id="payment" width="14.1%" style="text-align: center;"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr> --}}
                      @endforeach
 

                  </tbody>
              </table>
                </div>
            


                <!-- /.card-body -->
             {{-- </div> --}}
            </div>
           
            <!-- /.card -->
        </div>


    </div>


</div>
<script type="text/javascript" src="js/bootstrap.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.css" />

<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script> -->
<script src="https://cdn3.devexpress.com/jslib/23.1.3/js/dx.all.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.0.272/jspdf.debug.js"></script>

<script>
    $(document).ready(function() {
        $('.toggle').each(function() {
            var $this = $(this);
            var $expandedRow = $this.closest('tr').next('.expanded-info');
            if ($expandedRow.is(':visible')) {
                $this.find('.arrow').text('▼');
            }
        });
    
        $('.toggle').click(function() {
            
            var $this = $(this);
            var $arrow = $this.find('.arrow');
            $arrow.text(function(_, text) {
                return text === '▶' ? '▼' : '▶';
            });
            $this.closest('tr').next('.expanded-info').toggle();
        });
    });
    </script>





<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.0/xlsx.full.min.js"></script>  -->
<!-- <script src="path/to/xlsx.min.js"></script> -->



