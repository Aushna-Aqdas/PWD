@extends('frontside.layouts.app')

<link rel="stylesheet" type="text/css"
    href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.css">
<link rel="stylesheet" type="text/css"
    href="https://cdnjs.cloudflare.com/ajax/libs/bootswatch/3.3.7/paper/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/js/bootstrap.min.js">
</script>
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
@section('style')
    <style>
        body {
            padding: 15px;
        }

        .table-hideable td,
        .table-hideable th {
            width: auto;
            transition: width .5s, margin .5s;
        }

        .btn-condensed.btn-condensed {
            padding: 0 5px;
            box-shadow: none;
        }

        /* use class to have a little animation */
        .hide-col {
            width: 0px !important;
            height: 0px !important;
            display: block !important;
            overflow: hidden !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
        }

        .sidbarContainer {

            /* height: 160% !important; */
            position: absolute !important;
            top: 0px;
        }

        @media only screen and (max-width : 700px) {
            .sidbarContainer {
                /* height:0% !important; */
                position: relative !important;
                top: 0%;
            }

            #logo {
                display: none !important;
            }

            .right-float {
                float: right !important;
            }

            .top {

                margin-top: 20% !important;
            }

            .margin-left {
                margin-left: 0% !important
            }

            .px-4 {

                padding-right: 0 !important;

            }

            .grid {
                display: grid !important;
                grid-template-columns: 1fr 1fr !important;
                grid-auto-rows: minmax(50px, auto);
                /*  margin-left:15px !important; */
                /* grid-gap: 10px; */
                align-items: center;
            }


        }

        .col-md-3 {
            padding-left: 0px !important;
        }

        /* .margin-left{
          margin-left:17.8%;
       } */
        .margin-left-bottom {
            margin-left: 18.8%;
        }

        .top {
            margin-top: 2%;
        }

        .circle {
            width: 100%;
            height: 200px;
            border-radius: 50%;
            background: blue;
        }

        #container {
            width: 400%;
            height: 50%;
        }

        .card-img-top {
            width: 200%;
            height: 15vw;
            object-fit: cover;
        }

        .custom-card {

            width: 200%;
            height: 40%;
            border-radius: 05%;
            background-color: #fff;
        }

        .rounded {
            border-radius: 1.25rem !important;
        }

        .px-4 {
            padding-right: 5.5rem !important;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr 1fr;
            grid-auto-rows: minmax(100px, auto);
            grid-gap: 10px;
        }

        .w-75 {
            width: 90% !important;
        }

        .card-image-top {
            display: flex;
            justify-content: center;
        }

        .fontsize {
            font-size: 12px !important;
        }

        #sub_header {
            display: none;
        }

        #calendar {
            width: 100% !important;
            height: 70% !important;
        }

        .fc-view {
            height: 400px;
            overflow-x: auto;
        }

        .fc-view-container {
            height: 400px;
            overflow-x: auto;
        }

        .fc-left h2 {
            color: #0e3e66 !important;
        }

        .btn {
            width: 100% !important;
            font-size: 18px;
            background-color: white;


            color: #0e3e66;
            border-radius: 0%;
        }

        .btn:hover {
            background-color: #0e3e66;
            outline-color: white;
            color: white;
        }

        .fc-row .fc-week .fc-widget-content {
            height: 20px !important;
        }

        .color {
            background-color: #b4583b;
            color: white;
        }

        .subcol {
            background-color: #2a377b;
            color: white;
        }

        #header {
            display: none;
        }

        #sidebar {
            display: none;
        }

        .table-wrapper-2 {
            display: block;
            max-height: 600px;
            overflow-y: auto;
            overflow-x: auto;
            -ms-overflow-style: -ms-autohiding-scrollbar;
            width: 100%;
        }
    </style>
@endsection
@section('content')
    <div class="container">

        <div class="card margin-left rounded-0 top">

            <div class="card-header d-flex justify-content-center text-white" style="background-color:#832f2c;">
                <h4> Disability Assessment Board(DAB) Report After Completion </h4>
            </div>
            <h3 class="text-danger">
                @if(session()->has('message'))
                    <div class="alert alert-danger">
                        {{ session()->get('message') }}
                    </div>
                @endif
            </h3>
            <div class="card-header" style="background-color:#eac193;">

            </div>
            <div class="card-header">
                <form action="/dabdashboardquery" method="get">
                    @csrf
               <div class="col-12">
                  <div class="row">
                        <div class="col-4">
                            <div class="form-group">
                                <h2 for="aprovince" class="required">Province</h2>
                                <select class="form-control" id="aprovince" name="aprovince" style="padding: 0%; margin:2px;">
                                <option value="">Select Province</option>
                                @foreach (App\Models\Province::all() as $key => $value)
                                @if ($value->id == 1)
                                <option value="{{ $value->id }}">{{ $value->name }}</option>
                                @endif
                                @endforeach
                                </select>
                            </div>
                        </div>
                         <div class="col-4">
                            <div class="col-3"></div>
                            <div class="form-group">
                                <h2 for="adistrict" class="required">Select District</h2>
                                <select class="form-control" id="adistrict" name="adistrict" style="padding: 0%; margin:2px;">
                                </select>
                            </div>
                            <div class="col-3"></div>
                         </div>
                         <div class="col-4">
                            <div class="col-3"></div>
                            <div class="form-group">
                                <h2 for="aboard" class="required">Select DAB/TAB </h2>
                                <select class="form-control p-0" id="aboard" name="aboard" style="padding: 0%; margin:2px;">
                                </select>
                            </div>
                            <div class="col-3"></div>
                         </div>
               </div>
               <div class="col-md-12">
                    <div class="row">
                        <div class="col-3">
                            <h2 for="">From: <input type="date" name="from_date" id="from_date" class="form-control"></h2>
                         </div>
                         <div class="col-3">
                            <h2 for="">To:<input type="date" name="to_date" id="to_date" class="form-control"></h2>
                         </div>
                         <div class="col-3">
                            <h2>
                                Religion:
                                <select class="form-control" id="religion" name="religion" style="padding: 0%; margin:2px;">
                                    <option  selected value="">Select Religion</option>
                                    <option  value="Muslim">Muslim</option>
                                    <option value="NonMuslim">Non-Muslim</option>
                                    <option  value="Notdefined">Not Defined</option>
                                </select>
                            </h2>
                         </div>
                         <div class="col-3">
                            <h2> Year Wise:
                                <input type="number" placeholder="YYYY" min="2021" max="2200" name="yearwise" class="form-control">
                            </h2>
                         </div>
                         <div class="col-6">
                            <h2> Age:</h2>
                            <div class="row">
                                <div class="col-6">
                                    <h6> From:
                                        <input type="number" placeholder="From Age" min="0" max="100" name="fromage" class="form-control">
                                    </h6>
                                </div>
                                <div class="col-6">
                                    <h6> To:
                                        <input type="number" placeholder="To Age" min="0" max="100" name="toage" class="form-control">
                                    </h6>
                                </div>
                            </div>
                         </div>
                         <div class="col-2">
                            <h2>Type:
                                <select class="form-control" id="type" name="type" style="padding: 0%; margin:2px;">
                                    <option value="">Select Type</option>
                                    <option value="type1">Physical Impaired</option>
                                    <option value="type2">Visual Impaired</option>
                                    <option value="type3">Hearing Impaired</option>
                                    <option value="type4">Intellectual Impaired</option>
                                    <option value="type5">Non-Willebrand</option>
                                </select>
                            </h2>
                         </div>
                         <div class="col-2">
                            <h2>Gender:
                                <select class="form-control" id="gender" name="gender" style="padding: 0%; margin:2px;">
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Transgender">Transgender</option>
                                </select>
                            </h2>
                         </div>
                         <div class="col-2">
                            <h2>Fit To Work:
                                <select class="form-control" id="fit" name="fit" style="padding: 0%; margin:2px;">
                                    <option value="">Select Fitness</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                    <option value="Notdefined">Not Define</option>
                                </select>
                            </h2>
                         </div>
                         <div class="col-3"><!-- Button trigger modal -->
                            <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#exampleModalLong">
                              Instructions
                            </button>

                            <!-- Modal -->
                            <div class="modal fade" id="exampleModalLong" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
                              <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLongTitle">Search Instructions</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <div class="modal-body">
                                    <h4>Search your data with given query insert</h4>
                                    <ol>
                                        <li><h6>Select Province</h6></li>
                                        <li><h6>Select Province / District</h6></li>
                                        <li><h6>Select Province / District / Board</h6></li>
                                        <li><h6>Select Province / Date from / Date to</h6></li>
                                        <li><h6>Select Province / District / Date from / Date to</h6></li>
                                        <li><h6>Select Province / District / Board / Date from / Date to</h6></li>
                                        <li><h6>Select Date from / Date to</h6></li>
                                        <li><h6>Select Gender Just</h6></li>
                                        <li><h6>Select Fitness Just</h6></li>
                                        <li><h6>Select Yearwise Just</h6></li>
                                        <li><h6>Select Age To/From Just</h6></li>
                                        <li><h6>Select Types</h6></li>
                                        <li><h6>Select Religion</h6></li>
                                    </ol>
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                  </div>
                                </div>
                              </div>
                            </div></div>
                         <div class="col-3">
                             <button type="submit" class="btn btn-success">Submit</button>
                         </div>
                        </form>
                        <div class="col-2">
                            <a href="/director/pdfdab" class="btn btn-primary form-control">PDF FILE</a>
                         </div>
                         <div class="col-2">
                            <a href="/exportexcel/xlsx" class="btn btn-success"> Excel.xlsx</a>
                         </div>
                         <div class="col-2">
                            <a href="/exportexcel/xls" class="btn btn-primary">Excel.xls</a>
                         </div>

                      </div>
                    </div>

               </div>

                <div class="row">
                    <div class="col-md-20">
                        @foreach ($pwds as $pwd)
                        <b>
                            <h1>Total PWDs:
                                <a href="/director/totalpwd">

                                {{ $pwd->pwd }}</a>
                            </h1>
                        </b>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="container mt-4">


<div class="card mb-4">

    <div class="card-body">

        <!-- Grid row -->

        <div class="row">
        

            <!-- Grid column -->
<!--  -->
            <div class="col-md-12">

                

            </div>

            <!-- Grid column -->

        </div>

        <!-- Grid row -->
        <div class="dx-viewport demo-container ">
                <div class="" id="gridContainer">
                </div>
            </div>
        </div>
</div>
</p>
&nbsp;
     </div>
<!-- <script src="https://code.jquery.com/qunit/qunit-2.16.0.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"
    integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script> --> 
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
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
                   <script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
 
        <link rel="stylesheet" href="https://cdn3.devexpress.com/jslib/23.1.3/css/dx.light.css">
        {{-- <link rel="stylesheet" href="index.css"> --}}
 
        <script type="text/javascript" src="https://cdn3.devexpress.com/jslib/23.1.3/js/dx.all.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.0.1/exceljs.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <script>
      
        var i = 0;
      $("#gridContainer").dxDataGrid({
        dataSource: @json($totaldabs),
        paging: {
            pageSize: 10,
        },
        pager: {
            showPageSizeSelector: true,
            allowedPageSizes: [10, 25, 50, 100],
        },
        remoteOperations: false,
      
        groupPanel: {
            visible: false
        },
        grouping: {
            autoExpandAll: false,
        },
        summary: {
            totalItems: [
                {
                    column: 'dname',
                    summaryType: 'count',
                    customizeText: function(data) {
                        return 'Total Count';
                    },
                },
                {
                    column: 'totalpwd',
                    summaryType: 'sum',
                },
                {
                    column: 'phy',
                    summaryType: 'sum',
                },
                {
                    column: 'mphy',
                    summaryType: 'sum',
                },
                {
                    column: 'fphy',
                    summaryType: 'sum',
                },
                {
                    column: 'tphy',
                    summaryType: 'sum',
                },
                {
                    column: 'vis',
                    summaryType: 'sum',
                },
                {
                    column: 'mvis',
                    summaryType: 'sum',
                },
                {
                    column: 'fvis',
                    summaryType: 'sum',
                },
                {
                    column: 'tvis',
                    summaryType: 'sum',
                },
                
                {
                    column: 'hearning',
                    summaryType: 'sum',
                },
                {
                    column: 'mhearning',
                    summaryType: 'sum',
                },
                {
                    column: 'fhearning',
                    summaryType: 'sum',
                },
                {
                    column: 'thearning',
                    summaryType: 'sum',
                },
                {
                    column: 'intellectual',
                    summaryType: 'sum',
                },
                {
                    column: 'mintellectual',
                    summaryType: 'sum',
                },
                {
                    column: 'fintellectual',
                    summaryType: 'sum',
                },
                {
                    column: 'tintellectual',
                    summaryType: 'sum',
                },
                {
                    column: 'willibrand',
                    summaryType: 'sum',
                },
                {
                    column: 'mwillibrand',
                    summaryType: 'sum',
                },
                {
                    column: 'fwillibrand',
                    summaryType: 'sum',
                },
                {
                    column: 'twillibrand',
                    summaryType: 'sum',
                },
                {
                    column: 'fittowork',
                    summaryType: 'sum',
                },
                {
                    column: 'notfittowork',
                    summaryType: 'sum',
                },
                {
                    column: 'notdefine',
                    summaryType: 'sum',
                },
                {
                    column: 'notdefinefittowork',
                    summaryType: 'sum',
                },
            ],
        },
   
        // searchPanel: { visible: true },
          columns:[
            // console.log(options.data);
    
          {
          dataField: 'dname',
          caption: "District", // provides actual values
          cssClass: "bullet",
          disableColumnReorder: true,
          alignment:'center',
        //   allowFiltering:true,
          width:161,

          },
          {
          dataField: 'bname',
          caption: "DAB", // provides actual values
          cssClass: "bullet",
          width:161,
          disableColumnReorder: true,
          alignment:'center',
       
          },
          {
          dataField: 'totalpwd',
          caption: "  Total PWDs", // provides actual values
          cssClass: "bullet",
          width:160,
          allowFiltering:false,
          alignment:'center',
          cellTemplate: function(container, options) {
                                                    // console.log(options,options.data);
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/pwddab/' + options.data.bid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },
 
          },
          
          
          
          
          
          
          
        
          {
        //   dataField: "",
          caption: "Physical Impaired", // provides actual values
          columns:[{
            dataField:'phy',
            caption:'Total',
            width:160,
            allowFiltering:false,
            cssClass:'bullet',
            alignment:'center',
            cellTemplate: function(container, options) {
                                                     console.log(options,options.data);
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/phy/' + options.data.bid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },
          },{caption:'Male',
            dataField:'mphy',
            width:160,
            allowFiltering:false,
           
            cssClass:'bullet',
            alignment:'center',
            cellTemplate: function(container, options) {
                                                    // console.log(options,options.data);
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/phymale/' + options.data.bid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },

          },{caption:'Female',
            dataField:'fphy',
            width:160,
            allowFiltering:false,
            cssClass:'bullet',
            alignment:'center',
            cellTemplate: function(container, options) {
                                                    // console.log(options,options.data);
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/phyfemale/' + options.data.bid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },

          },{caption:'Transgender',
            dataField:'tphy',
            width:160,
            allowFiltering:false,
            cssClass:'bullet',
            alignment:'center',
            cellTemplate: function(container, options) {
                                                    // console.log(options,options.data);
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/phytrans/' + options.data.bid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },

          }
        
        
        
        
        ],
          cssClass: "bullet",
          alignment:'center',
        //   allowFiltering: true,
        
    }, {
          dataField: "",
          caption: "Visual Impaired", // provides actual values
          columns:[{
            dataField:'vis',
            caption:'Total',
           
            width:160,
            allowFiltering:false,
            cssClass:'bullet',
            alignment:'center',
            cellTemplate: function(container, options) {
                                                    // console.log(options,options.data);
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/visual/' + options.data.bid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },
          },{caption:'Male',
            dataField:'mvis',
            width:160,
            allowFiltering:false,
            cssClass:'bullet',
            alignment:'center',
            cellTemplate: function(container, options) {
                                                    // console.log(options,options.data);
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/visualmale/' + options.data.bid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },

          },{caption:'Female',
            dataField:'fvis',
            width:160,
            allowFiltering:false,
            cssClass:'bullet',
            alignment:'center',
            cellTemplate: function(container, options) {
                                                    // console.log(options,options.data);
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/visualfemale/' + options.data.bid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },

          },{caption:'Transgender',
            dataField:'tvis',
            width:160,
            allowFiltering:false,
            cssClass:'bullet',
            alignment:'center',
            cellTemplate: function(container, options) {
                                                    // console.log(options,options.data);
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/visualtrans/' + options.data.bid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },

          }
        
        
        
        
        ],
          cssClass: "bullet",
          alignment:'center',
        //   allowFiltering: true,
        
    },{
          dataField: "",
          caption: "Hearing Impaired", // provides actual values
          columns:[{
            dataField:'hearning',
            caption:'Total',
       
            width:160,
            allowFiltering:false,
            cssClass:'bullet',
            alignment:'center',
            cellTemplate: function(container, options) {
                                                    // console.log(options,options.data);
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/hearing/' + options.data.bid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },
          },{caption:'Male',
            dataField:'mhearning',
            width:160,
            allowFiltering:false,
            cssClass:'bullet',
            alignment:'center',
            cellTemplate: function(container, options) {
                                                    // console.log(options,options.data);
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/hearmale/' + options.data.bid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },

          },{caption:'Female',
            dataField:'fhearning',
            width:160,
            allowFiltering:false,
            cssClass:'bullet',
            alignment:'center',
            cellTemplate: function(container, options) {
                                                    // console.log(options,options.data);
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/hearfemale/' + options.data.bid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },

          },{caption:'Transgender',
            dataField:'thearning',
            width:160,
            allowFiltering:false,
            cssClass:'bullet',
            alignment:'center',
            cellTemplate: function(container, options) {
                                                    // console.log(options,options.data);
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/heartrans/' + options.data.bid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },

          }
        
        
        
        
        ],
          cssClass: "bullet",
          alignment:'center',
        //   allowFiltering: true,
        
    },
    {
          dataField: "",
          caption: "Intellectual Impaired", // provides actual values
          columns:[{
            dataField:'intellectual',
            caption:'Total',
            width:160,
            allowFiltering:false,
            cssClass:'bullet',
            alignment:'center',
            cellTemplate: function(container, options) {
                                                    // console.log(options,options.data);
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/inte/' + options.data.bid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },
          },{caption:'Male',
            dataField:'mintellectual',
            width:160,
            allowFiltering:false,
            cssClass:'bullet',
            alignment:'center',
            cellTemplate: function(container, options) {
                                                    // console.log(options,options.data);
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/intmale/' + options.data.bid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },

          },{caption:'Female',
            dataField:'fintellectual',
            width:160,
            allowFiltering:false,
            cssClass:'bullet',
            alignment:'center',
            cellTemplate: function(container, options) {
                                                    // console.log(options,options.data);
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/intfemale/' + options.data.bid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },

          },{caption:'Transgender',
            dataField:'tintellectual',
            width:160,
            allowFiltering:false,
            cssClass:'bullet',
            alignment:'center',
            cellTemplate: function(container, options) {
                                                    // console.log(options,options.data);
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/inttrans/' + options.data.bid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },

          }
        
        
        
        
        ],
          cssClass: "bullet",
          alignment:'center',
        //   allowFiltering: true,
        
    },
    {
          dataField: "",
          caption: "Von-Willebrand", // provides actual values
          columns:[{
            dataField:'willibrand',
            caption:'Total',
            width:160,
            allowFiltering:false,
            cssClass:'bullet',
            alignment:'center',
            cellTemplate: function(container, options) {
                                                    // console.log(options,options.data);
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/willibrand/' + options.data.bid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },
          },{caption:'Male',
            dataField:'mwillibrand',
            width:160,
            allowFiltering:false,
            cssClass:'bullet',
            alignment:'center',
            cellTemplate: function(container, options) {
                                                    // console.log(options,options.data);
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/mwillibrand/' + options.data.bid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },

          },{caption:'Female',
            dataField:'fwillibrand',
            width:160,
            allowFiltering:false,
            cssClass:'bullet',
            alignment:'center',
            cellTemplate: function(container, options) {
                                                    // console.log(options,options.data);
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/fwillibrand/' + options.data.bid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },

          },{caption:'Transgender',
            dataField:'twillibrand',
            width:160,
            allowFiltering:false,
            cssClass:'bullet',
            alignment:'center',
            cellTemplate: function(container, options) {
                                                    // console.log(options,options.data);
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/twillibrand/' + options.data.bid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },

          }
        
        
        
        
        ],
          cssClass: "bullet",
          alignment:'center',
        //   allowFiltering: true,
      
        
    },{
          dataField: "",
          caption: "Fit to Work", // provides actual values
          columns:[{
            caption:'Yes',
            dataField:'fittowork',
            width:160,
            allowFiltering:false,
            cssClass:'bullet',
            alignment:'center',
            cellTemplate: function(container, options) {
                                                    // console.log(options,options.data);
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/fitpwd/' + options.data.bid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },
          },{caption:'No',
            width:160,
            allowFiltering:false,
            dataField:'notfittowork',
            cssClass:'bullet',
            alignment:'center',
            cellTemplate: function(container, options) {
                                                    // console.log(options,options.data);
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/notfitpwd/' + options.data.bid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },

          },{caption:'Not Define',
            width:160,
            allowFiltering:false,
            dataField:'notdefinefittowork',
            cssClass:'bullet',
            alignment:'center',
            cellTemplate: function(container, options) {
                                                    // console.log(options,options.data);
                                                    $('<a style="" class="">')
                                                        .text(options.value)
                                                        .attr('href', '/director/notdefinefittopwd/' + options.data.bid)
                                                        .css({
                                                            whiteSpace: 'normal',
                                                            overflow: 'visible',
                                                            textOverflow: 'unset'
                                                        })
                                                        .appendTo(container);
                                                },

          }
        
        
        
        
        ],
          cssClass: "bullet",
          alignment:'center',
        //   allowFiltering: true,
        
    },
    
    
    
    
  ],
          onContentReady: function (e) {
                          $(e.element).find('.dx-datagrid-headers .bullet').css('background-color', 'lightblue').css('color','white').css('font-weight','bold').css('font','28px').css('text-align','center').css('word-wrap','break-word');
          
                          $(e.element).find('.dx-datagrid-content').css('text-align','center');
                      },
          
          allowColumnReordering: true,
          allowColumnResizing: false,
          rowAlternationEnabled:true,
          columnAutoWidth: true, 
          showBorders:true,  
          width: "100%" ,
          
          }).dxDataGrid("instance");;
/////////////////////////////
    </script>