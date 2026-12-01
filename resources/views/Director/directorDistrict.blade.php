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
                                 <!-- Google tag (gtag.js) -->
     <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
     <script>
       window.dataLayer = window.dataLayer || [];
       function gtag(){dataLayer.push(arguments);}
       gtag('js', new Date());
       gtag('config', 'G-MEJMNHHFKH');
     </script>
                                <link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
                                <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css"
                                    rel="stylesheet" />

                                    <title>Refferal Cases</title>
                            </head>
                            @if(auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare'))
                <?php
                    $user_district = auth()->user()->district;
                    $user_district_name = DB::select('Select name from bdistricts where id = '.$user_district.'');
                    $user_district_name = $user_district_name[0]->name;


                ?>
                {{$user_district_name}}
            @else
                <!-- @foreach ($provinces as $p)
                  {{$p->name}}
                @endforeach -->
            @endif
<?php
$array = [];
?>
                        <!-- registration <button> css -->
                        <style>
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

                        $a = 0;
                        ?>


                    @for ($b = 1; $b < $types->count() + 1; $b++)


<?php
                        if (auth()->user()->hasRole('DD') || auth()->user()->hasRole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare'))
                        {
                            $user_district = auth()->user()->district;

                            $referralcase = DB::table('docforms')
                            ->join('assessmentreports', 'docforms.pwdpinfos_id', '=', 'assessmentreports.pwdpinfos_id')
                            ->where('assessmentreports.adistrict', '=', $user_district)
                            ->where('typeofd', $types[$a]->id)
                            ->whereNotNull('remarks')
                            ->count();

                            $referralcausecase = DB::table('docforms')
                            ->join('assessmentreports', 'docforms.pwdpinfos_id', '=', 'assessmentreports.pwdpinfos_id')
                            ->where('assessmentreports.adistrict', '=', $user_district)
                            ->where('typeofd', $types[$a]->id)
                            ->whereNotNull('remarks')
                            ->count();
                        }
                        else{

                            $referralcase = DB::table('docforms')
                            ->where('typeofd', $types[$a]->id)
                            ->wherenotnull('remarks')
                            ->count();
                            $referralcausecase = DB::table('docforms')
                            ->where('typeofd', $types[$a]->id)
                            ->wherenotnull('suggestcause')
                            ->count();
                        }

                        $paccount = DB::table('pacs')->select('name')

                        ->where('typeofd', 'like', '%'.$types[$a]->id.'%')

                        ->count();

                        $pacs = DB::table('pacs')->select('name')

                        ->where('typeofd', 'like', '%'.$types[$a]->id.'%')

                        ->get();
                        $pacs = DB::table('pacs')
                        ->select('name')
                        ->where('typeofd', 'like', '%' . $types[$a]->id . '%')
                        ->get();

                    // $pac = '';
                    // $pacCount = count($pacs);

                    // foreach ($pacs as $key => $pacName) {
                    //     $pac .= $pacName->name;
                    //     // Add a newline character if it's not the last PAC name
                    //     if ($key < $pacCount - 1) {

                    //         $pac .= '\r\n';
                    //     }
                    // }

                    // Replace <br> with \n
                    // $pac = str_replace('<br>', "\n", $pac);



                        $pac = '';
                        for ($i=0; $i< $paccount; $i++){

                         $pac = $pac.$pacs[$i]->name ;

                        if ($paccount > 1){

                            $pac .= "  " ;
                        }


                    }

                    // $pac = nl2br($pac);

                    $json = json_decode($pacs,true);


                        ?>
                         <?php
                        if (auth()->user()->hasRole('DD') || auth()->user()->hasRole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare'))
                        {
                            $user_district = auth()->user()->district;
                            $resolvedrf = DB::table('docforms')
                            ->join('assessmentreports', 'docforms.pwdpinfos_id', '=', 'assessmentreports.pwdpinfos_id')
                            ->where('assessmentreports.adistrict', '=', $user_district)
                            ->where('typeofd', $types[$a]->id)
                            ->whereNotNull('pac_id')
                            ->whereNotNull('remarks')
                            ->count();
                            $resolvedrfcause = DB::table('docforms')
                            ->join('assessmentreports', 'docforms.pwdpinfos_id', '=', 'assessmentreports.pwdpinfos_id')
                            ->where('assessmentreports.adistrict', '=', $user_district)
                            ->where('typeofd', $types[$a]->id)
                            ->whereNotNull('pac_id')
                            ->wherenotnull('suggestcause')
                            ->count();
                        }
                        else{
                            $resolvedrf = DB::table('docforms')
                            ->where('typeofd', $types[$a]->id)
                            ->whereNotNull('pac_id')
                            ->whereNotNull('remarks')
                            ->count();
                            $resolvedrfcause = DB::table('docforms')
                            ->where('typeofd', $types[$a]->id)
                            ->whereNotNull('pac_id')
                            ->whereNotNull('suggestcause')
                            ->count();
                        }
                    ?>
  <?php
                        if (auth()->user()->hasRole('DD') || auth()->user()->hasRole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare'))
                            {
                                $pendingrf = DB::table('docforms')
                                ->join('assessmentreports', 'docforms.pwdpinfos_id', '=', 'assessmentreports.pwdpinfos_id')
                                ->where('assessmentreports.adistrict', '=', $user_district)
                                ->where('typeofd', $types[$a]->id)
                                ->whereNull('pac_id')
                                ->whereNotNull('remarks')
                                ->count();
                                $pendingrfcause = DB::table('docforms')
                                ->join('assessmentreports', 'docforms.pwdpinfos_id', '=', 'assessmentreports.pwdpinfos_id')
                                ->where('assessmentreports.adistrict', '=', $user_district)
                                ->where('typeofd', $types[$a]->id)
                                ->whereNull('pac_id')
                                ->whereNotNull('suggestcause')
                                ->count();
                            }
                            else{
                                $pendingrf = DB::table('docforms')
                                ->where('typeofd', $types[$a]->id)
                                ->whereNull('pac_id')
                                ->whereNotNull('remarks')
                                ->count();
                                $pendingrfcause = DB::table('docforms')
                                ->where('typeofd', $types[$a]->id)
                                ->whereNull('pac_id')
                                ->whereNotNull('suggestcause')
                                ->count();
                            }

                            $array[$a]['id'] = $types[$a]->id;
                            $array[$a]['name'] = $types[$a]->name ;
                            // $array[$a]['referralcase'] = $pacs[0]->name;
                           $array[$a]['pacsname']=$pac;
                            $array[$a]['referralcase'] = $referralcase;
                            $array[$a]['referralcausecase'] = $referralcausecase;
                            $array[$a]['resolvedrf'] = $resolvedrf;
                            $array[$a]['resolvedrfcause'] = $resolvedrfcause;
                            $array[$a]['pendingrf'] = $pendingrf;
                            $array[$a]['pendingrfcause'] = $pendingrfcause;

                            $a++;
                    ?>

@endfor


                        <div class="container mt-4">


                            <div class="card mb-4">

                                <div class="card-body">

                                    <!-- Grid row -->

                                    <div class="row">

                                        <!-- Grid column -->

                                        <div class="col-md-12">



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

                                var array = @json($array);
                                console.log(array);
                                const dataGrid = $('#gridContainer').dxDataGrid({
                                    dataSource: @json($array),
                                    paging: {
                                        pageSize: 10,
                                    },
                                    pager: {
                                        showPageSizeSelector: true,
                                        allowedPageSizes: [10, 25, 50, 100],
                                    },
                                    remoteOperations: false,
                                    searchPanel: {
                                        visible: false,
                                        highlightCaseSensitive: false,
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
                                            dataField: 'name',
                                            caption: 'Disabilty type',
                                            dataType: 'string',
                                            alignment: 'center',
                                            allowFiltering: true,

                                            allowGrouping: false,
                                            cssClass: 'bullet',
                                            headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                            // width: 212,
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
                                            // dataField: 'id',
                                            caption: 'PAC Doctors',
                                            dataField: 'pacsname',
                                            dataType: 'string',
                                            alignment: 'center',
                                            allowGrouping: false,
                                            allowFiltering: true,
                                            cssClass: 'bullet',
                                            headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                            // width: 212,
                                            cellTemplate: function(container, options) {
    var pacsname = options.data.pacsname; // Assuming pacsname contains the names

    // Split the names by space and join them with line breaks
    var namesWithLineBreaks = pacsname.split(' ').join('<br>');

    $('<div>')
        .html(namesWithLineBreaks) // Use .html() to interpret the <br> as an HTML line break
        .css({
            whiteSpace: 'normal',
            overflow: 'visible',
            textOverflow: 'unset'
        })
        .appendTo(container);
}

                                            // cellTemplate: function(container, options) {
                                            //     if ($paccount > 1){}
                                            //     // console.log(options.value.indexOf('\n'));
                                            //     $('<div>')
                                            //         .text(options.value)
                                            //         .css({
                                            //             whiteSpace: 'normal',
                                            //             overflow: 'visible',
                                            //             textOverflow: 'unset'
                                            //         })
                                            //         .appendTo(container);

                                            //         // $('<br>').appendTo(container);
                                            // }
                                        },


                                        {
                                            // dataField: 'cnic',
                                            caption: 'Total Referral Case',
                                            columns:[{
                                                allowFiltering: false,

                                                caption:'Referral Full Case',
                                                dataField:'referralcase',
                                                cssClass:'bullet',
                                                alignment: 'center',
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },

                                                cellTemplate: function(container, options) {
                                                    // console.log(options,options.data);
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/refcase/' + options.data.id)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },


                                            },{
                                                caption:'Referral Cause Case'
                                                ,dataField:'referralcausecase',
                                                alignment: 'center',
                                                cssClass:'bullet',
                                                allowFiltering: false,

                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },

                                                cellTemplate: function(container, options) {
                                                    // console.log(options,options.data);
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/refcausecase/' + options.data.id)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },


                                            }],
                                            alignment: 'center',
                                            allowGrouping: false,
                                            colspan:2,
                                            cssClass: 'bullet',
                                            headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                            // width: 212,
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
                                            // dataField: 'cnic',
                                            caption: 'Total Resolved Case',
                                            columns:[{
                                                caption:'resolved Full Case',
                                                alignment: 'center',
                                                dataField:'resolvedrf',
                                                allowFiltering: false,

                                                cssClass:'bullet',
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    // console.log(options,options.data);
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/resolvedcase/' + options.data.id)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },

                                            },{
                                                caption:'resolved Cause Case',
                                                alignment: 'center',
                                                dataField:'resolvedrfcause',
                                                allowFiltering: false,

                                                cssClass:'bullet',
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },

                                                cellTemplate: function(container, options) {
                                                    // console.log(options,options.data);
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/resolvedcausecase/' + options.data.id)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },


                                            }],

                                            alignment: 'center',
                                            allowGrouping: false,
                                            cssClass: 'bullet',
                                            // width: 212,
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
                                            // dataField: 'phone',
                                            caption: 'Total Pending Case',
                                            columns:[{caption:'Pending Full Case',
                                                alignment: 'center',
                                                dataField:'pendingrf',
                                                allowFiltering: false,

                                                cssClass:'bullet',
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    // console.log(options,options.data);
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/pendcase/' + options.data.id)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },



                                            },{caption:'Pending Cause Case',
                                                alignment: 'center',
                                                dataField:'pendingrfcause',
                                                allowFiltering: false,

                                                cssClass:'bullet',
                                                headerCellTemplate: function(header, info) {
                                                    $('<div>')
                                                        .text(info.column.caption)
                                                        .css({
                                                            fontWeight: 'bold'
                                                        })
                                                        .appendTo(header);
                                                },
                                                cellTemplate: function(container, options) {
                                                    // console.log(options,options.data);
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/pendcausecase/' + options.data.id)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },


                                            }],
                                            alignment: 'center',
                                            allowGrouping: false,
                                            cssClass: 'bullet',
                                            // width: 212,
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



                                        // {
                                        //     caption: 'Actions',
                                        //     alignment: 'center',
                                        //     cssClass: 'bullet',
                                        //     width:212,
                                        //     cellTemplate: function(container, options) {
                                        //         $('<a style="" class="btn btn-sm btn-primary">')
                                        //         .text('View Assessment Report')
                                        //             .attr('href', '/assessmentreport/' + options.data.id)
                                        //             .appendTo(container);
                                        //         $('<br>').appendTo(container);
                                        //     }
                                        // },
                                    ],
                                    headerFilter: {
                                        visible: true,
                                        allowSearch: true,
                                        showRelevantValues: true,
                                    },
                                    onContentReady: function(e) {
                                        $(e.element).find('.dx-datagrid-headers .bullet').css('background-color', '#F0F8FF');
                                    },
                                    // export: {
                                    //     enabled: true
                                    // },

                                }).dxDataGrid('instance');
                            </script>







                                                    <?php $a++; ?>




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
