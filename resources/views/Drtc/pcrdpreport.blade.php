<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css\Bootstrap1.css">

     <!-- Google tag (gtag.js) -->
     <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
     <script>
       window.dataLayer = window.dataLayer || [];
       function gtag(){dataLayer.push(arguments);}
       gtag('js', new Date());
       gtag('config', 'G-MEJMNHHFKH');
     </script>

    <title>Document</title>
    <style>
table, th, td {
  border: 1px solid black;
  border-collapse: collapse;
}
table tbody tr {
    border: 2px solid rgb(86, 155, 211);
}
table tbody tr td {
    border: 2px solid rgb(86, 155, 211);
}
#dataGrid {
    height: 700px;
}
.cls{
    color:blue;
    
    /* transform:rotate(90deg); */
}
.dx-datagrid-headers {
    background-color: #008E9B !important;
    color:white !important;
    text-align:center !important;
}
</style>
</head>
<body>
<?php

$i = 1;

?>

<div style="background-color:#0E3E65" class=" mt-4">









<div class="card mb-4">

   <div  class="card-body">

       <!-- Grid row -->

       <div class="row">

           <!-- Grid column -->

           <div class="col-md-12">

               <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">CATEGORY OF UTILIZATION OF DPR FUNDS THROUGH DRTCS IN <U><B>{{$year}}</B></U></h1>

           </div>

           <!-- Grid column -->

       </div>
       <form action="\drtcreportfilter" method="post">
        @csrf
       <div class="row">
        <div class="col-3">
            <label for="">Starting Date</label>
            <input type="date" name="sdate" value="{{$a}}">
        </div>
        
        <div class="col-3">
<label for="">Ending Date</label>
            <input type="date" name="edate" value="{{$b}}">
        </div>
        <div class="col-3">
            <label for="">Division</label>
            <select name="div" id="div">
                <option value=""  selected>Select Division</option>
                @foreach ($divds as $div)
                    
                <option {{$div->id == $c ? 'selected' : ''}} value="{{$div->id}}">{{$div->name}}</option>
                @endforeach
        </select>
        </div>
        <div class="col-3">
            <label for="">District</label>
            <select name="dis" id="dis">
                <option value=""  selected>Select District</option>
                @foreach ($district as $dis)
                    <option {{$dis->id == $d ? 'selected' : ''}} value="{{$dis->id}}">{{$dis->name}}</option>
                @endforeach
            </select>
        </div>
       </div>
<div class="row p-3 " style="display: flex;flex-direction:row !important">
    <button type = 'submit' class="btn btn-primary w-25">Search</button>
</form>
      
    
</div>

<div>
    <label for="" style="display: block;"><B><U>Current Contribution Balance </U></B></label>
    <label for="" style="color:white;background-color:#0E3E65;width:100%;">{{$total}} Rs</label>

</div>

            <?php 
            $arr = [];  
            $json = [];
            $some = 0;
            $a = 0;
          
            if(!empty($remaining)){
             
    $some =  json_decode($remaining,true);
    
  
    } 
            ?>        
               
            @foreach($division as $div)
            <?php 
        
            $hean1 = 0;
            $heaf1 = 0;
            $heaa1 = 0;
            $intn1 = 0;
            $intf1 = 0;
            $inta1 = 0;
            $phy1n1 = 0;
            $phy1f1 = 0;
            $phy1a1 = 0;
            $phyn1= 0;
            $phyf1 = 0;
            $phya1 = 0;
            $visn1 = 0;
            $visf1 = 0;
            $visa1 = 0;
            $fund1 = 0;
            $profit1 = 0;
            $balance1 = 0;
            $sum11 = 0;
                $sum21 = 0;
                $sum31 = 0;
            ?>   
                @foreach ($district as $dis)

                <?php 
                
                $hean = 0;
                $heaf = 0;
                $heaa = 0;
                $intn = 0;
                $intf = 0;
                $inta = 0;
                $phy1n = 0;
                $phy1f = 0;
                $phy1a = 0;
                $phyn = 0;
                $phyf = 0;
                $phya = 0;
                $visn = 0;
                $visf = 0;
                $visa = 0;
                $fund = 0;
                $profit = 0;
                $balance = 0;
                $sum1 = 0;
                $sum2 = 0;
                $sum3 = 0;
                ?>   
                    @if($div->id ==  $dis->division_id)
                    <?php
                    if(!empty($physicald)){
                        foreach ($physicald as $key => $value) {
                            if($value->district == $dis->id){

                                $phyn++;
                                if($value->aid == 'Financial'){
                                    $phyf = $phyf + $value->remarkd;
                                }
                                
                                if($value->aid == 'Assistive'){
                                    $phya = $phya + $value->remarkd;
                                }
                                
                            }
                        }}
                        if(!empty($physicaln)){
                        foreach ($physicaln as $key => $value) {
                            if($value->district == $dis->id){

                                $phy1n++;
                                if($value->aid == 'Financial'){
                                    $phy1f = $phy1f + $value->remarkd;
                                }
                                
                                if($value->aid == 'Assistive'){
                                    $phy1a = $phy1a + $value->remarkd;
                                }
                                
                            }
                        }}
                        if(!empty($visual)){
                        foreach ($visual as $key => $value) {
                            if($value->district == $dis->id){

                                $visn++;
                                if($value->aid == 'Financial'){
                                    $visf = $visf + $value->remarkd;
                                }
                                
                                if($value->aid == 'Assistive'){
                                    $visa = $visa + $value->remarkd;
                                }
                                
                            }
                        }}
                        if(!empty($intlectual)){
                        foreach ($intlectual as $key => $value) {
                            if($value->district == $dis->id){

                                $intn++;
                                if($value->aid == 'Financial'){
                                    $intf = $intf + $value->remarkd;
                                    
                                }
                                
                                if($value->aid == 'Assistive'){
                                    $inta = $inta + $value->remarkd;
                                }
                                
                            }
                        }}
                        if(!empty($hearing)){
                        foreach ($hearing as $key => $value) {
                            if($value->district == $dis->id){

                                $hean++;
                                if($value->aid == 'Financial'){
                                    $heaf = $heaf + $value->remarkd;
                                }
                                
                                if($value->aid == 'Assistive'){
                                    $heaa = $heaa + $value->remarkd;
                                }
                                
                            }
                        }}
                        if(!empty($funds)){
                        foreach ($funds as $key => $value) {
                            if($value->District == $dis->id){

                                $fund = $fund + $value->amount;
                                
                                
                            }
                        }
                    }
                        if(!empty($profitt)){
                    
                            foreach ($profitt as $key => $value) {

                                if($value->district == $dis->id){
                                    
                                    $profit = $profit + $value->profit;
                                    
                                    
                                }
                            }
                        }
                        if (!empty($balancee)) {
                            
                        foreach ($balancee as $value) {
                        if ($value->district == $dis->id) {
                            $balance += $value->balance + ($some != 0 ? $some[$dis->id] : 0);
                        }
                        else{
                        $balance += $some[$dis->id] ?? 0;
                        }
                        }
                        } else {
                            
                            if (isset($some[$dis->id])) {
                               
                             
                              $balance += $some[$dis->id] ?? 0;
                                }
}
                        // if(!empty($balancee)){
                            
                        //     foreach ($balancee as $key => $value) {
  
                        //     if($value->district == $dis->id){
                        //     if($some != 0){
                        //     if($a == 0){

                        //         $balance = $balance + $value->balance + $some[$dis->id];
                        //         $a++;
                        //     }else{
                        //     $balance = $balance + $value->balance;
                        //     }

                        //         }else{
                        //         $balance = $balance + $value->balance;

                        //         }
                        //     }
                        // }}else{
                        //     $balance = $balance + $some[$dis->id]
                        // }







                      
                        $fund1 = $fund1 + $fund;
                        $phyn1 = $phyn1 + $phyn;
                        $phyf1 = $phyf1 + $phyf;
                        $phya1 = $phya1 + $phya;
                        $phy1n1 = $phy1n1 + $phy1n;
                        $phy1f1 = $phy1f1 + $phy1f;
                        $phy1a1 = $phy1a1 + $phy1a;
                        $heaf1 = $heaf1 + $heaf;
                        $hean1 = $hean1 + $hean;
                        $heaa1 = $heaa1 + $heaa;
                        $visf1 = $visf1 + $visf;
                        $visa1 = $visa1 + $visa;
                        $visn1 =  $visn1 + $visn;
                        $intn1 = $intn1 + $intn;
                        $intf1 = $intf1 + $intf;
                        $inta1 = $inta1 + $inta;
                        $sum1 = $intn + $phyn + $phy1n + $visn + $hean;
                        $sum2 = $intf + $phyf + $phy1f + $visf + $heaf;
                        $sum3 = $inta + $phya + $phy1a + $visa + $heaa;
                        $sum11 = $intn1 + $phyn1 + $phy1n1 + $visn1 + $hean1;
                        $sum21 = $intf1 + $phyf1 + $phy1f1 + $visf1 + $heaf1;
                        $sum31 = $inta1 + $phya1 + $phy1a1 + $visa1 + $heaa1;
                        $balance1 = $balance1 + $balance;
                        $profit1 = $profit1 + $profit;

                        
                $obj = [];
                $obj["Division"] = $div->name;
                $obj["District"] = $dis->name;
                $obj["Funds till from 30-06-2019"] = $balance;
                $obj["Funds Allocaed by pcrdp"] = $fund;
                $obj["Total Banks Profit"] = $profit;
                $obj["Total Funds"] = $balance + $fund + $profit;
                $obj["Total PWD,"] = $phyn;
                $obj["Financial Assistance,"] = $phyf;
                $obj["Device Assistance,"] = $phya;
                $obj["Total ,PWD"] = $phy1n;
                $obj["Financial ,Assistance"] = $phy1f;
                $obj["Device ,Assistance"] = $phy1a;
                $obj["Total, PWD"] = $hean;
                $obj["Financial, Assistance"] = $heaf;
                $obj["Device, Assistance"] = $heaa;
                $obj[",Total PWD"] = $intn;
                $obj[",Financial Assistance"] = $intf;
                $obj[",Device Assistance"] = $inta;
                $obj["Totall PWD"] = $visn;
                $obj["Financial Assistancee"] = $visf;
                $obj["Devicee Assistance"] = $visa;
                $obj["Total PWDs"] = $sum1;
                $obj["Total Financial Assisstance"] = $sum2;
                $obj["Total Device Assisstance"] = $sum3;
                $obj["Fund Utilized"] = $sum2 + $sum3;
                $obj["Remaining"] = ($fund + $balance + $profit) - ($sum2 + $sum3);;

                array_push($json,$obj);
                    
                        ?>
                   

                <?php
                $arr[$dis->id] = ($fund + $balance + $profit) - ($sum2 + $sum3);
               
                ?>
                @endif
           
           
                @endforeach
                <?php
                
                $obj = [];
                $obj["Division"] = $div->name;
                $obj["District"] = 'Total';
                $obj["Funds till from 30-06-2019"] = $balance1;
                $obj["Funds Allocaed by pcrdp"] = $fund1;
                $obj["Total Banks Profit"] = $profit1;
                $obj["Total Funds"] = $balance1 + $fund1+ $profit1;
                $obj["Total PWD,"] = $phyn1;
                $obj["Financial Assistance,"] = $phyf1;
                $obj["Device Assistance,"] = $phya1;
                $obj["Total ,PWD"] = $phy1n1;
                $obj["Financial ,Assistance"] = $phy1f1;
                $obj["Device ,Assistance"] = $phy1a1;
                $obj["Total, PWD"] = $hean1;
                $obj["Financial, Assistance"] = $heaf1;
                $obj["Device, Assistance"] = $heaa1;
                $obj[",Total PWD"] = $intn1;
                $obj[",Financial Assistance"] = $intf1;
                $obj[",Device Assistance"] = $inta1;
                $obj["Totall PWD"] = $visn1;
                $obj["Financial Assistancee"] = $visf1;
                $obj["Devicee Assistance"] = $visa1;
                $obj["Total PWDs"] = $sum11;
                $obj["Total Financial Assisstance"] = $sum21;
                $obj["Total Device Assisstance"] = $sum31;
                $obj["Fund Utilized"] = $sum21 + $sum31;
                $obj["Remaining"] = ($fund1 + $balance1 + $profit1) - ($sum21 + $sum31);;
               

                array_push($json,$obj);
                ?>
               
            @endforeach
        
    {{-- </tbody> --}}

    <div id="dataGrid"></div>

                   {{-- </table> --}}
                   
                

                   <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></>
                   <script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
 
        <link rel="stylesheet" href="https://cdn3.devexpress.com/jslib/23.1.3/css/dx.light.css">
        {{-- <link rel="stylesheet" href="index.css"> --}}
 
        <script type="text/javascript" src="https://cdn3.devexpress.com/jslib/23.1.3/js/dx.all.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.0.1/exceljs.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
        
        <script>

            window.jsPDF = window.jspdf.jsPDF;
            var dat = '<?php echo json_encode($json) ?>';
            var data =  JSON.parse(dat);
            console.log(data);
            $(function() {
    $("#dataGrid").dxDataGrid({
        dataSource: data,
        paging: {
      pageSize: 26,
    },
        // keyExpr: "EmployeeID",
        
        columns: [{
        dataField: "Division", // provides actual values
        width:100,
        cssClass: "bullet",
        fixed: true,
            fixedPosition: "left",
            sortOrder: "asc",
           
        }, {
            dataField: "District",
            // headerCellTemplate: $('<i style="color: black;">Testing check</i>') ,
            // caption:'Test',
            width:130,
            height:130,
            cssClass: "bullet",
            fixed: true,
            fixedPosition: "left",
           
            
        }, {
            dataField: "Funds till from 30-06-2019", 
            cssClass: "bullet",
        
        },
         {
            dataField: "Funds Allocaed by pcrdp",
            cssClass: "bullet",
        },
        
        {
            dataField: "Total Banks Profit",
            cssClass: "bullet",
        },
        
        {
            dataField: "Total Funds",
            cssClass: "bullet",
        },
        
        {
            caption: 'Physical Impaired',
            alignment:'center',
            cssClass: "bullet",
            columns: ['Total PWD,','Financial Assistance,','Device Assistance,'],
        //     columns:[{
        //         caption: "Total PWD"
        //         dataField: 'Total PWDP',
        //     },
        //     {
        //         caption: "Financial Assistance"
        //         dataField: 'Financial AssistanceP',
        //     },
        //     {
        //         caption: "Device Assistance"
        //         dataField: 'Device AssistanceP',
        // }],
        
            
        },
        {
            caption: 'Physical Impaired (Neuromusculer Disorder)',
            alignment:'center',
            cssClass: "bullet",
            columns: ['Total ,PWD','Financial ,Assistance','Device ,Assistance'],
        },
        {
            caption: 'Hearing Impaired',
            alignment:'center',
            cssClass: "bullet",
            columns: ['Total, PWD','Financial, Assistance','Device, Assistance'],
        },
        {
            caption: 'Intlectual Ipmaired',
            alignment:'center',
            cssClass: "bullet",
            columns: [',Total PWD',',Financial Assistance',',Device Assistance'],
        },
        {
            caption: 'Visual Impaired',
            alignment:'center',
            cssClass: "bullet",
            columns: ['Totall PWD','Financial Assistancee','Devicee Assistance'],
        },
        {
            dataField: "Total PWDs",
            cssClass: "bullet",
        },
        {
            dataField: "Total Financial Assisstance",
            cssClass: "bullet",
        },
        {
            dataField: "Total Device Assisstance",
            cssClass: "bullet",
        },
        {
            dataField: "Fund Utilized",
            cssClass: "bullet",
        },
        {
            dataField: "Remaining",
            cssClass: "bullet",
        }],
        
        onRowPrepared: function(e) {
            if (e.rowType === "data") {
                if (e.data.District == 'Total') {
            
                    e.rowElement.css({"color":"white", "background-color":"grey"});
                    
                    e.rowElement.addClass("my-class");
                    // To override alternation color
                    e.rowElement.removeClass("dx-row-alt");
                }
            }
            if (e.rowType === 'data') { 
                
                
               
                    
            }
        },
        onCellPrepared: function(e){
            if(e.rowType == 'data'){
                if (e.data.District == 'Total') {
                    
                if(e.column.dataField === 'Total'){
                    
                    e.cellElement.css({"background-color":"red"});
                }
                }
                
                    
            
        }},
        onContentReady: function (e) {
                $(e.element).find('.dx-datagrid-headers .bullet').css('background-color', '#008E9B');
            },
        // rowAlternationEnabled: true,
        allowColumnReordering: true,
        allowColumnResizing: true,
        columnAutoWidth: true,  
        width: "100%" ,
        export: {
            enabled: true,
            formats: ['xlsx', 'pdf']
        },
        onExporting(e) {
            if (e.format === 'xlsx') {
                const workbook = new ExcelJS.Workbook(); 
                const worksheet = workbook.addWorksheet("Main sheet"); 
                DevExpress.excelExporter.exportDataGrid({ 
                    worksheet: worksheet, 
                    component: e.component,
                }).then(function() {
                    workbook.xlsx.writeBuffer().then(function(buffer) { 
                        saveAs(new Blob([buffer], { type: "application/octet-stream" }), "DataGrid.xlsx"); 
                    }); 
                }); 
            } 
            else if (e.format === 'pdf') {
                
                const doc = new jsPDF('l','pt','a4',{
                    compress:true,
                });
                DevExpress.pdfExporter.exportDataGrid({
                    margin:{ top: 20, right: 15, bottom: 20, left: 15 },
                    padding:{top:20, right:20, bottom:20, left:20},
                    jsPDFDocument: doc,
                    component: e.component,
                columnWidths: [35, 40,35,35,30,30,20,,,20,,,20,,,20,,,20,,,20,30,35,30,35],
                
                customizeCell({ gridCell, pdfCell }){
                    if (gridCell.rowType === 'data' && gridCell.data.District === 'Total') {
                        pdfCell.backgroundColor = '#D3D3D3';
           
          } 
        
            if(gridCell.rowType === 'header') {
                
                        pdfCell.font = { size:20, style: 'bold', name: 'Arial',color:'red' };
                    }
                 
                pdfCell.font.size = '6';
                pdfCell.font.style = 'italic';
                pdfCell.padding = { top: 5, right: .5, bottom: 5, left: .5 };

                // console.log(doc);
             

                pdfCell.wordWrapEnabled = true;
                },
                customDrawCell(options) {
          const { gridCell, pdfCell } = options;	

        //   console.log(options);
        },}).then(() => {
                    doc.save('DataGrid.pdf');
                });
            }
        }
    }).dxDataGrid("instance");;
    });

        </script>
                   

<script>
    $(document).ready(function(){
        console.log($('#div').val());
     $('#div').change(function(e){
        console.log($('#div').val());
            var array = $('#div').val();
        $.ajax({
                    url: "{{url('submitdata')}}",
                    type: "POST",
                    data: {
                        date:array,
                        _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                    success: function (result) {
                        console.log(result);
                        $('#dis').html('<option value="">Select Related District</option>');
                        $.each(result.state,function (key, value) {
                            $("#dis").append('<option value = "'+ value.id + '">'+ value.name + '</option>');
                        });
                        
                    }
                });
            })
    });
    </script>

    
</body>
</html>