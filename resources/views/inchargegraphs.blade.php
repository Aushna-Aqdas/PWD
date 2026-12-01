





 <x-app-layout>

   <x-slot name="header">

       <h2 class="font-semibold text-xl text-gray-800 leading-tight">
           {{ __('Dashboard') }}

       </h2> 

    <div class="py-12">
       <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
           <div class=" overflow-hidden shadow-xl sm:rounded-lg" style="background-color:#00FF7F">
               <x-jet-welcome />

           </div>

       </div>
   </div>


@section('style')
<style>
   @media only screen and (max-width : 1024px){
      .top{

         margin-top:20% !important;
      }
      .margin-left{
         margin-left:0% !important
      }
      .px-4{
         
         padding-right: 0!important;
         
      }
      .grid {
         display: grid !important;
         grid-template-columns: 1fr 1fr  !important;
         grid-auto-rows: minmax(50px, auto);
         /*  margin-left:15px !important; */ /* grid-gap: 10px; */
         align-items:center;
      }

      
   }
   .col-md-3{
      padding-left: 0px !important;
   }
   .margin-left{
      margin-left:10%;
   }
   .margin-left-bottom{
      margin-left:18.8%;
   }
   .top{
      margin-top:2%;
   }

   .circle{
      width:100%;
      height:200px;
      border-radius:50%;
      background: blue;
   }
  #container{
     width:100%;
     height:50%;
   }
   .card-img-top {
      width: 100%;
      height: 15vw;
      object-fit: cover;
   }
   .card-body{
      background:#e00e0e;
   }
   .custom-card{
      
      width:100%;
      height:40%;
      border-radius: 10%;
      background-color:#e00e0e;
      
   }
   .rounded{
      border-radius: 1.25rem!important;
   }
   .px-4 {
      padding-right: 5.5rem!important;
   }
   .grid {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr 1fr 1fr;
      grid-auto-rows: minmax(100px, auto);
      grid-gap: 10px;
   }
   .w-75{
      width:90% !important;
   }
   .card-image-top{
      display:flex;
      justify-content:center;
   }
   .fontsize{
      font-size:12px !important;
   }
   #logo{
      display:none !important;
   }
   .margin-left-badge{
      margin-left: 2.5rem!important;
   }
   </style>
@endsection
@section('content')
<head>
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
</head>
<style>
   .card{
      box-shadow: 5px 5px 19px #cccccc ;
   }
</style>
<body>
   
   <div class="container" id="container">
      {{-- <div class="card margin-left rounded-0 top" style="width:100% !important">
      <div class="card-body" style="" >
         
         <div class="row no-gutters mx-0">
         <div class="col-6" style="" id="container3">
            
         </div>
            <div class="col-6" id="container1" >
               <h1>some thing that works better is not what you see </h1>
               
            </div>
            <div class="col-md-6 col-sm-12 col-lg-6" id="container2">
               
            </div>
            <div class="col-md-16 col-sm-12 col-lg-6" id="container4">
               
            </div>
            
         </div>
      </div>
   </div> --}}
   <div class="row " >
      <div class="col">
         <div class="card my-5">
            <div class="card-body">
               <div id="container3">
                  
               </div>
            </div>
         </div>
      </div>
      
   </div>
   <div class="row mb-5">
      <div class="col-md-6" >
         <div class="card ">
            <div class="card-body">

               <div id="container1">
                  
               </div>
            </div>
         </div>
      </div>
      <div class="col-md-6" >
         <div class="card">
            <div class="card-body">

               <div id="container2">
                  
               </div>
            </div>
         </div>
      </div>
   </div>
  
</div>

</body>



<script src="{{asset('assets/Highcharts/code/highcharts.js')}}"></script>
<script src="{{asset('assets/Highcharts/code/modules/export-data.js')}}"></script>
<script src="{{asset('assets/Highcharts/code/highcharts-more.js')}}"></script>
<script src="{{asset('assets/Highcharts/code/modules/exporting.js')}}"></script>
<script src="{{asset('assets/Highcharts/code/modules/accessibility.js')}}"></script>
  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-MEJMNHHFKH');
  </script>

<script type="text/javascript">
 var userData = <?php echo json_encode($userData)?>;
   var amount = <?php echo json_encode($amount)?>;
Highcharts.chart('container3', {
  chart: {
    type: 'column'
  },
  title: {
    text: 'Total Number Of PWDs Provided DRTC Services',
    align: 'center'
  },
  xAxis: {
    categories: ['Physical Impaired', 'Hearing Impaired', 'Visual Impaired', 'Intelectual Disorder', 'Physical Impaired(Neuromuscular Disorder)'],
    crosshair: true,
    accessibility: {
      description: 'Countries'
    }
  },
  yAxis: {
    min: 0,
    title: {
      text: 'Total No of PWDs'
    }
  },
  tooltip: {
    valueSuffix: ''
  },
  plotOptions: {
    column: {
      pointPadding: 0.3,
      borderWidth: 0,
      shadow:true
    }
  },
  series: [
    {
      name: 'No of PWDs Provided DRTC Services',
      data: [userData[0].phyd,userData[0].hear,userData[0].vis,userData[0].intl,userData[0].phyn]
    },
  ]
});
  


// Create the chart
Highcharts.chart('container2', {
   colors: ['#525298','pink'],
    chart: {

        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: 'Allocation Of Funds  According To Type Of Diablilities'
    },
    tooltip: {
        pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
    },
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    plotOptions: {
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '<b>{point.name}</b>: {point.percentage:.1f} %'
            }
        }
    },
    series: [{
        name: 'Total Amount',
        colorByPoint: true,
        data: [
      
        {
            name:'Physical Impaired',
            y:userData[0].sphyd,
            sliced:true,
            selected:true,
            dataLabels:{
               format: '<b>{point.name}</b>: {point.percentage:.1f}  %',
               enabled: true,
               distance:2
            },
        },
        {
            name:'Physical Imapired (Neurological Disorder)',
            y:userData[0].sphyn,
            sliced:true,
            selected:true,
            dataLabels:{
               format: '<b>{point.name}</b>: {point.percentage:.1f}  %',
               enabled: true,
               distance:2
            },
        },
        {
            name:'Visual Impaired',
            y:userData[0].svis,
            sliced:true,
            selected:true,
            dataLabels:{
               format: '<b>{point.name}</b>: {point.percentage:.1f}  %',
               enabled: true,
               distance:2
            },
        },{
            name:'Intleectual Imapired ',
            y:userData[0].sintl,
            sliced:true,
            selected:true,
            dataLabels:{
               format: '<b>{point.name}</b>: {point.percentage:.1f}  %',
               enabled: true,
               distance:2
            },
        },{
            name:'Hearing Imapired',
            y:userData[0].shear,
            sliced:true,
            selected:true,
            dataLabels:{
               format: '<b>{point.name}</b>: {point.percentage:.1f}  %',
               enabled: true,
               distance:2
            },
        },        
      ]
      }]
});

Highcharts.chart('container1', {
   colors: ['#525298','pink'],
    chart: {

        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: 'Allocation Of Funds'
    },
    tooltip: {
        pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
    },
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    plotOptions: {
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '<b>{point.name}</b>: {point.percentage:.1f} %'
            }
        }
    },
    series: [{
        name: 'Total Amount',
        colorByPoint: true,
        data: [
      
        {
            name:'Financial Assistance',
            y:amount[0].famount,
            sliced:true,
            selected:true,
            dataLabels:{
               format: '<b>{point.name}</b>: {point.percentage:.1f}  %',
               enabled: true,
               distance:2
            },
        },
        {
            name:'Device Assistance',
            y:amount[0].damount,
            sliced:true,
            selected:true,
            dataLabels:{
               format: '<b>{point.name}</b>: {point.percentage:.1f} amount[0].damount %',
               enabled: true,
               distance:2
            },
        },
        
      ]
      }]
});
   // Highcharts.chart('container', {
   //     title: {
   //         text: 'New User Growth, 2020'
   //     },
   //     subtitle: {
   //         text: 'Source: positronx.io'
   //     },
   //     xAxis: {
   //         categories: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September',
   //             'October', 'November', 'December'
   //         ]
   //     },
   //     yAxis: {
   //         title: {
   //             text: 'Number of New Users'
   //         }
   //     },
   //     legend: {
   //         layout: 'vertical',
   //         align: 'right',
   //         verticalAlign: 'middle'
   //     },
   //     plotOptions: {
   //         series: {
   //             allowPointSelect: true
   //         }
   //     },
   //     series: [{
   //         name: 'New Users',
   //         data: user,
   //     }],
   //     responsive: {
   //         rules: [{
   //             condition: {
   //                 maxWidth: 500
   //             },
   //             chartOptions: {
   //                 legend: {
   //                     layout: 'horizontal',
   //                     align: 'center',
   //                     verticalAlign: 'bottom'
   //                 }
   //             }
   //         }]
   //     }
   // });
</script>



<script src=" https://blacklabel.github.io/grouped_categories/grouped-categories.js"></script>
@endsection
</x-app-layout>