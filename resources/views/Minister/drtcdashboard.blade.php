<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css\Bootstrap1.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css"
        integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
</head>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>

<!-- Styles -->

<style>
    body {
        font-family: 'Nunito';
    }

    #dataGrid {
        height: 700px;
        weight: 700px;
    }
</style>

</head>
<style>
    img {
        width: 30px;
        height: 30px;
        color: orange;


    }

    .container {
        margin: 0 auto;
        /* Center the container horizontally */
        background-color: #FFFFFF;
        /* White background */
        padding: 20px;
        /* Add some padding */
        box-shadow: 0 4px 6px rgba(0, 0.1, 0, 0.1);
        /* Add a box shadow */
        text-align: center;
        font-weight: bold;
    }
</style>

<body class="anitialised">
    <div class="container">
        <h2 style="font-weight:bold">DRTC Dashboard</h2>
    </div>
    <header>

        <?php
        $i = 1;
        ?>

        <?php
        $array = [];
        $object = [];
        ?>
        @foreach ($dist as $d)
            <?php
            $app = 0;
            $new = 0;
            $old = 0;
            $phyn = 0;
            $vis = 0;
            $hear = 0;
            $phyd = 0;
            $intl = 0;
            ?>

            @foreach ($qprovinces as $province)
                @if ($d->id == $province->ID)
                    <?php
                    $app += 1;
                    if ($province->appdate > '2022-12-31') {
                        $new += 1;
                    }
                    if ($province->appdate < '2022-12-31') {
                        $old += 1;
                    }
                    
                    ?>
                @endif
            @endforeach
            @foreach ($userData as $user)
                <?php
                if ($user->district == $d->id) {
                    $phyd += $user->sphyd;
                    $hear += $user->shear;
                    $vis += $user->svis;
                    $intl += $user->sintl;
                    $phyn += $user->sphyn;
                }
                ?>
            @endforeach

            <?php
            $obj['ID'] = $d->id;
            $obj['District'] = $d->name;
            $obj['Total Applications'] = $app;
            $obj['New Applications'] = $new;
            $obj['Old Applications'] = $old;
            $obj['Physical Impaired'] = $phyd;
            $obj['Visual Impaired'] = $vis;
            $obj['Hearing Impaired'] = $hear;
            $obj['Intelectual Impaired'] = $intl;
            $obj['Pyhsical Impaired (Neuromuscular Disorder)'] = $phyn;
            
            array_push($array, $obj);
            ?>
        @endforeach
        <div class="p-5">

            <div id="dataGrid" class="container"></div>
        </div>

        <link rel="stylesheet" href="https://cdn3.devexpress.com/jslib/23.1.3/css/dx.light.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
        <script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
        <script type="text/javascript" src="https://cdn3.devexpress.com/jslib/23.1.3/js/dx.all.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.0.1/exceljs.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

        <script>
            window.jsPDF = window.jspdf.jsPDF;
            var dat = '<?php echo json_encode($array); ?>';
            console.log(dat);
            var data = JSON.parse(dat);
            console.log(data)

            $(function() {
                $("#dataGrid").dxDataGrid({
                    dataSource: data,
                    paging: {
                        pageSize: 26,
                    },

                    columns: [{
                        dataField: "ID", // provides actual values
                        cssClass: "bullet",
                        alignment: 'center',
                    }, {
                        dataField: "District", // provides actual values
                        cssClass: "bullet",
                        alignment: 'center',
                    }, {
                        dataField: "Total Applications", // provides actual values
                        cssClass: "bullet",
                        alignment: 'center',
                    }, {
                        dataField: "New Applications", // provides actual values
                        cssClass: "bullet",
                        alignment: 'center',
                    }, {
                        dataField: "Old Applications", // provides actual value
                        cssClass: "bullet",
                    }, {
                        caption: "Funds Allocation According to Disability",
                        cssClass: "bullet",
                        columns: [{
                            dataField: 'Physical Impaired',
                            cssClass: "bullet",
                            alignment: 'center',
                        }, {
                            dataField: 'Visual Impaired',
                            cssClass: "bullet",
                            alignment: 'center',
                        }, {
                            dataField: 'Hearing Impaired',
                            cssClass: "bullet",
                            alignment: 'center',
                        }, {
                            dataField: 'Intelectual Impaired',
                            cssClass: "bullet",
                            alignment: 'center',
                        }, {
                            dataField: 'Pyhsical Impaired (Neuromuscular Disorder)',
                            cssClass: "bullet",
                            alignment: 'center',
                        }],
                    }],
                    onContentReady: function(e) {
                        $(e.element).find('.dx-datagrid-headers .bullet').css('background-color', '#ebb434')
                            .css('color', 'white').css('font-weight', 'bold').css('font', '25px').css(
                                'padding', '10px').css('text-align', 'center');

                        $(e.element).find('.dx-datagrid-content').css('padding', '10px').css('text-align',
                            'center');
                    },

                    allowColumnReordering: true,
                    allowColumnResizing: true,
                    rowAlternationEnabled: true,
                    columnAutoWidth: true,
                    width: "100%",
                }).dxDataGrid("instance");;
            });
        </script>
</body>

</html>
