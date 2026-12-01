<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Sanatzar(DIH)</title>

    <!-- Fonts -->
    {{-- <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet"> --}}
    {{-- <link rel="stylesheet" href="css\Bootstrap1.css"> --}}

    {{-- <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css"
        integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous"> --}}
        <style>
            body{
                font-size: 11px;
            }
            table{
                width:300px;
                border-collapse:collapse;
                border-color:black !important;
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
</head>


<body class="anitialised">
    
        <?php
        $i = 0;
        $a = 1;
        ?>
       <div class="table-responsive ml-5" style="position:sticky;" style="margin-left:-50px; padding:30px;">
        <table id="tblStocks" class="table" style="background-color:#ffffff;">
            <thead id="header">



                <tr class="  ">
                    <th colspan="3"
                        style="width:40px;height: 5px;  background-color:white;color:black;text-align:center"
                        scope=""></th>
                    <th colspan="6"
                        style="width:40px;height: 5px;  background-color:white;color:black;text-align:center"
                        scope="">CENTRE WORK (out of PLA)</th>
                    <th colspan="3"
                        style="width:40px;height: 5px;  background-color:white;color:black;text-align:center"
                        scope="">ORDER WORK</th>
                    <th colspan="1"
                        style="width:40px;height: 5px;  background-color:white;color:black;text-align:center"
                        scope="">TRAINING</th>
                    <th colspan="5"
                        style="width:40px;height: 5px;  background-color:white;color:black;text-align:center"
                        scope=""></th>

                </tr>
                <tr class="table-primary  sticky-top">

                    <th rowspan="2"class="text-left"style="text-align:left;color:black;background-color:white;width:5px;"
                        scope="">Divisions</th>
                    <th rowspan="2"class="text-left"style="text-align:left;color:black;background-color:white;width:5px"
                        scope="">Name of Districts</th>
                        <th rowspan="2"class="text-left"style="text-align:left;color:black;background-color:white;width:5px"
                        scope="">Institute</th>
                    <th rowspan="2"class="text-left"style="text-align:left;color:black;background-color:white;width:5px"
                        scope="">No of women registered in the year</th>

                    <th rowspan="2"class="text-left"style="color:black;background-color:white;width:5px"
                        scope="">No of women engaged in center work</th>
                    <th rowspan="2"class="text-left"style="color:black;background-color:white;width:10px"
                        scope="">Amount paid as wages <br>Rs</th>
                    <th rowspan="2"class="text-left"style="color:black;background-color:white;width:10px"
                        scope="">Value of finished goods products <br>Rs</th>
                    <th rowspan="2"class="text-left"style="color:black;background-color:white;width:10px"
                        scope="">Sale <br>Rs</th>
                    <th rowspan="2"class="text-left"style="color:black;background-color:white;width:10px"
                        scope="">Income earned / deposit in PLA <br>Rs</th>
                    <th rowspan="2"class="text-left"style="color:black;background-color:white;width:10px"
                        scope="">Value of finished goods in balance <br>Rs</th>


                    <!-- <th  rowspan="2"class="text-left"style="color:black;background-color:white;width:5px"  scope="">Daily Registrations</th> -->


                </tr>
                <tr class="table-primary sticky-top">
                    <th style="width:10px;height: 5px;  background-color:white;color:black;text-align:left"
                        scope="">No of Women provide order work</th>
                    <th style="width:10px;height: 5px;  background-color:white;color:black;text-align:left"
                        scope="">Amount paid as wages<br>Rs</th>
                    <th style="width:10px;height: 5px;  background-color:white;color:black;text-align:left"
                        scope="">Income earned / deposit in PLA <br>Rs</th>
                    <th style="width:10px;height: 5px;  background-color:white;color:black;text-align:left"
                        scope="">No of women trained</th>
                    <th style="width:10px;height: 5px;  background-color:white;color:black;text-align:left"
                        scope="">Balance of PLA <br>Rs</th>

                    <th style="width:40px;height: 5px;  background-color:white;color:black;text-align:left"
                        scope="">Balance of Addvisory comm. <br>Rs</th>
                    <th style="width:20px;height: 5px;  background-color:white;color:black;text-align:left"
                        scope="">Amount utilized out of advisory comm A/C give detail</th>
                    <th style="width:20px;height: 5px;  background-color:white;color:black;text-align:left"
                        scope="">Value of dumped items<br>If any</th>
                {{-- </tr> --}}
                {{-- <tr class="table-primary sticky-top"> --}}
                    <th style="width:10px;height: 5px;  background-color:white;color:black;text-align:left"
                        scope="">No of Women provide order work</th>
                    <th style="width:10px;height: 5px;  background-color:white;color:black;text-align:left"
                        scope="">Amount paid as wages<br>Rs</th>
                    <th style="width:10px;height: 5px;  background-color:white;color:black;text-align:left"
                        scope="">Income earned / deposit in PLA <br>Rs</th>
                    <th style="width:10px;height: 5px;  background-color:white;color:black;text-align:left"
                        scope="">No of women trained</th>
                    <th style="width:10px;height: 5px;  background-color:white;color:black;text-align:left"
                        scope="">Balance of PLA <br>Rs</th>

                    <th style="width:40px;height: 5px;  background-color:white;color:black;text-align:left"
                        scope="">Balance of Addvisory comm. <br>Rs</th>
                    <th style="width:20px;height: 5px;  background-color:white;color:black;text-align:left"
                        scope="">Amount utilized out of advisory comm A/C give detail</th>
                    <th style="width:20px;height: 5px;  background-color:white;color:black;text-align:left"
                        scope="">Value of dumped items<br>If any</th>
                </tr>
            </thead>
            <tbody style="color:black;">
               
                
                @for($i = 10; $i>0 ; $i--)
                            <tr>



                            <td style="border:0.5px solid black"> Rahim yar khan </td>
                                <td style="border:0.5px solid black">Rahim Yar Khan</td>
                                <td style="border:0.5px solid black">12000</td>
                                
                                
                                
                                <td style="border:0.5px solid black">12000 </td>
                               
                                <td style="border:0.5px solid black">12000</td>
                                <td style="border:0.5px solid black">12000</td>
                                <td style="border:0.5px solid black">12000</td>

                                <td style="border:0.5px solid black"> 12000</td>
                                <td style="border:0.5px solid black">12000</td>
                                <td style="border:0.5px solid black">12000</td>
                                <td style="border:0.5px solid black">12000</td>
                                <td style="border:0.5px solid black"> 12000</td>
                                <td style="border:0.5px solid black">12000 </td>

                               
                                <td style="border:0.5px solid black">12000</td>

                                <td style="border:0.5px solid black">12000</td>
                                
                                <td style="border:0.5px solid black">12000</td>
                                <td style="border:0.5px solid black">12000</td>
                                <td style="border:0.5px solid black">12000</td>
                                <td style="border:0.5px solid black">12000</td>
                                <td style="border:0.5px solid black">12000</td>
                                <td style="border:0.5px solid black"> 12000</td>
                                <td style="border:0.5px solid black">12000</td>
                                <td style="border:0.5px solid black">12000</td>
                                <td style="border:0.5px solid black">12000</td>
                                <td style="border:0.5px solid black">12000</td>
                                <td style="border:0.5px solid black">12000</td>
                              
                                
                       


                    </tr>
                  @endfor
            </tbody>
        </table>
    </div>





</body>







