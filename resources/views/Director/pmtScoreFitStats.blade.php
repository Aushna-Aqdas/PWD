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

                        
                             
                             <link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
                             <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css"
                             rel="stylesheet" />
                             <link
                             rel="stylesheet"
                             href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
                             integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T"
                             crossorigin="anonymous"
                             />
                         <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
                         <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
                         <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
                         <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
                         <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.0.0/jspdf.umd.min.js"></script>
                         <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                         <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>
                         <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/chart.js/dist/chart.umd.min.js"></script>
                         <script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns/dist/chartjs-adapter-date-fns.bundle.min.js">
                         </script>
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
                         .slider-container {
                             display: flex;
                             flex-direction: column;
                             align-items: center;
                             margin-bottom: 10px;
                             align-self: center;
                             width: '100%';
                             flex: 1
                             
                         }

                         .slider-container input[type="range"] {
                             width: 80%; 
                             height: 20px; 
                             margin: 0 10px; 
                             -webkit-appearance: none;
                             background-color: #d3d3d3;
                             border-radius: 10px;
                         }

                         .slider-container input[type="range"]:focus {
                             outline: none;
                         }

                         .slider-container input[type="range"]::-webkit-slider-thumb {
                             -webkit-appearance: none;
                             width: 20px; 
                             height: 20px; 
                             background-color: rgb(0, 0, 255);
                             border-radius: 50%;
                             cursor: pointer;
                         }

                         .slider-container input[type="range"]::-moz-range-thumb {
                             width: 20px; 
                             height: 20px; 
                             background-color: rgb(0, 0, 255);
                             border-radius: 50%;
                             cursor: pointer;
                         }
                     </style>

                     <div class="container mt-4">

                         <div class="row">
                             <div class="col-md-12">
                                 <h1 class="pt-3  text-center font-bold font-up danger-text">     
                                     
                                     PMT Score of PWD`s</h1>
                                     <h3 class="pb-4 text-center font-bold font-up danger-text">  
                                         @if ($id == 'yes')
                                             (Fit to Work)
                                         @elseif($id == 'no')
                                             (Not Fit to Work)
                                         @elseif($id == 'notdefined')
                                             (Not Defined Fit to Work)
                                         @elseif($id == 'total')
                                         (Total Score)
                                         @endif  
                                     </h3>
                             </div>
                         </div>

                         <div class="row">
                             {{-- <div class="col-lg-6">
                                 <div style="width: 380px; margin-left:auto; margin-right:auto; border-radius: 20px; padding: 20px; border: solid 3px rgba(54, 162, 235, 1);"
                                     id="gridContainer">
                                 </div>
                             </div> --}}
                             <div class="col-xl-12 col-lg-12">

                                <div id="pmtscore_summary" class="card card-stats m-1" style="height:175px;">
                                    <div class="card-body">
                                        <div class="row mt-2">
                                            <div class="col-auto">
                                                <div class="icon icon-shape bg-primary text-white rounded-circle shadow p-2"
                                                    style="border: 1px solid black; margin-top:-4px;">
                                                    <img src="{{ asset('assets/img/social_care.png') }}" style="height: 35px;"
                                                        alt="">
                                                </div>
                                            </div>
                                            <div class="col">
                                                <h5 class="font-weight-bold card-title text-uppercase mb-0 pt-2"
                                                    style="margin-left:-10px;">BISP PMT Score</h5>
                                            </div>
                                        </div>
                                        <span class="text-success"><i class="fa fa-arrow-right"></i> Total:
                                            <a href="/director/stats/fittowork/pmtscore/total">
                                                <b id="pmtscore_total"></b>
                                            </a>
                                        </span>
                                        <br>
                                        <span class="text-success"><i class="fa fa-arrow-right"></i> Fit To Work:
                                            <a href="/director/stats/fittowork/pmtscore/yes">
                                                <b id="pmtscore_fit_yes"></b>
                                            </a>
                                        </span>
                                        <br>
                                        <span class="text-secondary"><i class="fa fa-arrow-right"></i> Not Fit To Work:
                                            <a href="/director/stats/fittowork/pmtscore/no">
                                                <b id="pmtscore_fit_no"></b>
                                            </a>
                                        </span>
                                        <br>
                                        <span class="text-primary"><i class="fa fa-arrow-right"></i> Not Defined:
                                            <a href="/director/stats/fittowork/pmtscore/notdefined">
                                                <b id="pmtscore_fit_null"></b>
                                            </a>
                                        </span>
                                    </div>
                                </div>

                            </div>
                             <div class="col-lg-12">
                                 <div class="chartCard">
                                     <div class="chartBox">
                                         <canvas id="myChart"></canvas>
                                     </div>
                                 </div>

                                 
                                 


                                 <div id="count-display" style="background-color: #003060; padding: 10px; border-radius: 5px; font-family: Arial, sans-serif; font-size: 16px; color: #333; text-align: center;">
                                     
                                     <text style="color: #fff; font-size: 18;" id='result'> Total PWDs: </text>
                                 </div>

                                 <div class="col-md-12" style="justify-content: center; align-items: center; display: flex; flex-direction: column;">

                                     <text id='msg' style="font-weight: 500; font-size: 18;">Adjust the slider to get number of PWD`s with respect to PMT score between 0 and 100. </text>
 
                                     <div id="activityIndicator" class="spinner-border text-primary" role="status" style="display: none;">
                                         
                                     </div>

                                 </div>

                                 <div style="border-radius: 10px; border: 2px solid #ccc; background-color: #fff; padding: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); margin-bottom: 10px; flex-direction: column;border: solid 3px rgba(54, 162, 235, 1);">
                                 
                                 <div class="slider-container">

                                     <input oninput="makeRequest(this)" type="range" id="pmt" min="0.00" max="100" value="0.00" step="0.01" style="flex: 1;" />
 
                                 </div>
                             <div class="col-md-12">
                                 <div style="display: flex; justify-content: space-between; flex-direction: row; align-items: center; width: 80%; flex:1;margin-left:100px" id='labelcont'></div>
                             </div>
                             
                             
                             
                            </div>
                            <div class="col-md-12">
                               <div style="margin-left:auto; margin-right:auto; border-radius: 20px; padding: 20px; border: solid 3px rgba(54, 162, 235, 1);" id="gridContainer">
                               </div>
                               </div>
                            </div>
                         </div>

                        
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
                                                        .chartCard {
                                                            padding:20px;
                                                        }
                                                        .chartBox {
                                                            padding:20px;
                                                            border-radius: 20px;
                                                            border: solid 3px rgba(54, 162, 235, 1);
                                                            background: white;
                                                        }
                                                    </style>
                                                    {{-- correct --}}
                                                    <script>
                                                        const dataGrid = $('#gridContainer').dxDataGrid({
                                                            dataSource: @json($pmtappdata),
                                                            paging: {
                                                                pageSize: 10,
                                                            },
                                                            pager: {
                                                                showPageSizeSelector: true,
                                                                allowedPageSizes: [25, 50, 100],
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
                                                            filterRow:{
                                                                visible:true,
                                                            },
                                                            columns: [
                                                                {
                                                                        caption: 'Date',
                                                                        alignment: 'center',
                                                                        cssClass: 'bullet',
                                                                        allowFiltering: true,
                                                                        wordWrapEnabled: true,
                                                                        width: 160,
                                                                        calculateCellValue: function(data) {
                                                                            const dateValue = new Date(data.CombinedDates);
                                                                            return dateValue.toLocaleDateString();
                                                                        },
                                                                        headerCellTemplate: function(header, info) {
                                                                            $('<div>')
                                                                                .text(info.column.caption)
                                                                                .css({
                                                                                    fontWeight: 'bold', 
                                                                                    
                                                                                })
                                                                                .appendTo(header);
                                                                        },
                                                                        cellTemplate: function(container, options) {
                                                                            $('<div>')
                                                                                .text(options.value)
                                                                                .css({
                                                                                    whiteSpace: 'normal',
                                                                                    overflow: 'visible',
                                                                                    textOverflow: 'unset',
                                                                                    fontSize: '16px'
                                                                                })
                                                                                .appendTo(container);
                                                                    }
                                                                },
                                                                {       
                                                                        dataField: 'pmt_pwd',
                                                                        caption: 'PMT PWD`s ',
                                                                        alignment: 'center',
                                                                        cssClass: 'bullet',
                                                                        allowFiltering: true,
                                                                        wordWrapEnabled: true,
                                                                        width: 160,
                                                                        calculateCellValue: function(data) {
                                                                            var checkLoggedin = data.pmt_pwd;
                                                                            if (checkLoggedin == null) {
                                                                                return '0';
                                                                            } else {
                                                                                return  data.pmt_pwd;
                                                                            }
                                                                        },
                                                                        headerCellTemplate: function(header, info) {
                                                                            $('<div>')
                                                                                .text(info.column.caption)
                                                                                .css({
                                                                                    fontWeight: 'bold'
                                                                                })
                                                                                .appendTo(header);
                                                                        },
                                                                },
                                                                {       
                                                                        dataField: 'nopmt_pwd',
                                                                        caption: 'NOT PMT PWD`s ',
                                                                        alignment: 'center',
                                                                        cssClass: 'bullet',
                                                                        allowFiltering: true,
                                                                        wordWrapEnabled: true,
                                                                        width: 160,
                                                                        calculateCellValue: function(data) {
                                                                            var checkLoggedin = data.nopmt_pwd;
                                                                            if (checkLoggedin == null) {
                                                                                return '0';
                                                                            } else {
                                                                                return  data.nopmt_pwd;
                                                                            }
                                                                        },
                                                                        headerCellTemplate: function(header, info) {
                                                                            $('<div>')
                                                                                .text(info.column.caption)
                                                                                .css({
                                                                                    fontWeight: 'bold'
                                                                                })
                                                                                .appendTo(header);
                                                                        },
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
                         <script>
                             var labels = @json($labels);
                             var labelsSliced = labels.slice(1, -1);


                             var dataValues = @json($data);
                             const data = {
                                 labels: @json($labels),
                                 datasets: [{
                                     label: 'PMT Score of PWD`s Total',
                                     data: @json($data),
                                     backgroundColor: [
                                         'rgba(54, 162, 235, 0.2)',
                                         'rgba(70, 130, 180, 0.2)',
                                         'rgba(100, 149, 237, 0.2)',
                                         'rgba(135, 206, 250, 0.2)',
                                         'rgba(0, 0, 128, 0.2)',
                                         'rgba(30, 144, 255, 0.2)',
                                         'rgba(25, 25, 112, 0.2)',
                                         'rgba(70, 130, 180, 0.2)',
                                         'rgba(0, 0, 205, 0.2)',
                                         'rgba(0, 0, 139, 0.2)',
                                         'rgba(0, 0, 255, 0.2)',
                                         'rgba(65, 105, 225, 0.2)',
                                         'rgba(0, 0, 128, 0.2)',
                                         'rgba(0, 191, 255, 0.2)',
                                         'rgba(0, 0, 205, 0.2)',
                                         'rgba(70, 130, 180, 0.2)',
                                         'rgba(100, 149, 237, 0.2)',
                                         'rgba(25, 25, 112, 0.2)',
                                         'rgba(0, 0, 128, 0.2)',
                                         'rgba(135, 206, 250, 0.2)',
                                         'rgba(0, 0, 255, 0.2)',
                                         'rgba(65, 105, 225, 0.2)',
                                         'rgba(0, 191, 255, 0.2)',
                                         'rgba(30, 144, 255, 0.2)',
                                         'rgba(0, 0, 139, 0.2)',
                                         'rgba(0, 0, 205, 0.2)',
                                         'rgba(0, 0, 128, 0.2)',
                                         'rgba(100, 149, 237, 0.2)',
                                         'rgba(70, 130, 180, 0.2)',
                                     ],
                                     borderColor: [
                                         'rgba(54, 162, 235, 1)',
                                         'rgba(70, 130, 180, 1)',
                                         'rgba(100, 149, 237, 1)',
                                         'rgba(135, 206, 250, 1)',
                                         'rgba(0, 0, 128, 1)',
                                         'rgba(30, 144, 255, 1)',
                                         'rgba(25, 25, 112, 1)',
                                         'rgba(70, 130, 180, 1)',
                                         'rgba(0, 0, 205, 1)',
                                         'rgba(0, 0, 139, 1)',
                                         'rgba(0, 0, 255, 1)',
                                         'rgba(65, 105, 225, 1)',
                                         'rgba(0, 0, 128, 1)',
                                         'rgba(0, 191, 255, 1)',
                                         'rgba(0, 0, 205, 1)',
                                         'rgba(70, 130, 180, 1)',
                                         'rgba(100, 149, 237, 1)',
                                         'rgba(25, 25, 112, 1)',
                                         'rgba(0, 0, 128, 1)',
                                         'rgba(135, 206, 250, 1)',
                                         'rgba(0, 0, 255, 1)',
                                         'rgba(65, 105, 225, 1)',
                                         'rgba(0, 191, 255, 1)',
                                         'rgba(30, 144, 255, 1)',
                                         'rgba(0, 0, 139, 1)',
                                         'rgba(0, 0, 205, 1)',
                                         'rgba(0, 0, 128, 1)',
                                         'rgba(100, 149, 237, 1)',
                                         'rgba(70, 130, 180, 1)',
                                     ],
                                     borderWidth: 1
                                 }]
                             };
                             const config = {
                                 type: 'bar',
                                 data,
                                 options: {
                                     scales: {
                                         x: {
                                             beginAtZero: true
                                         },
                                         y: {
                                             beginAtZero: true
                                         }
                                     }
                                 }
                             };


                             const myChart = new Chart(
                                
                     document.getElementById('myChart'),
                     config
                 );

                 let pmtScore = document.getElementById('pmt');
                 const textMsg = document.getElementById('msg');
                 let container = document.getElementById('labelcont');
                 let FittoworkId = <?php echo json_encode($id) ?>
                
                 labelsSliced.forEach(label => {
                     
                     let span = document.createElement('span');
                     span.style.fontWeight = 'bold';
                     span.textContent = label;
                     // span.style.marginRight='50px';
                     container.appendChild(span);
                 });
                 const activityIndicator = document.getElementById("activityIndicator");
                 const makeRequest = (range) => {
                     let temp = document.getElementById('pmt').value;
                     pmtScore = range.value;
                     textMsg.innerHTML = `Adjust the slider to get number of PWDs with respect to PMT score: ${range.value}`;
                     let timeoutId;
                     clearTimeout(timeoutId);
                     activityIndicator.style.display = "block";
                     
                     timeoutId = setTimeout(function() {
                         if(temp == document.getElementById('pmt').value){
                             let ftw = FittoworkId;
                             let url = `https://dpmis.punjab.gov.pk/director/stats/fittowork/pwdcount/${ftw}/${range.value}`;
                             // console.log(ftw,url);
                             $.ajax({
                             url: url,
                             method: 'GET',
                             dataType: 'json', 
                             headers: {
                                 'Content-Type': 'application/json'
                             },
                             success: function(response) {
                                 document.getElementById('result').innerHTML = `Total PWDs: ${response.PWDCount}`;
                                 activityIndicator.style.display = "none";
                                 
                             },
                             error: function(xhr, status, error) {
                             
                                 console.error('AJAX request failed:', status, error);
                             }
                             });
                         }
                         else{
                             console.log('Value not persists.');
                         }
                         
                         
                     }, 3000);
                 
                     
                     }
                             
                     </script>
                         
                     </div>
                 </div>
                 </p>
             </div>
         @endsection
     </div>
     </div>
     </div>
</x-app-layout>