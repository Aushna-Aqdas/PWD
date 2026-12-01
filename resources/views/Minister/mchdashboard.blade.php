@extends('frontside.layouts.app')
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
      margin-left:17.8%;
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
   .custom-card{
      
      width:100%;
      height:40%;
      border-radius: 10%;
      background-color:#fff;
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
   .container {
    margin: 0 auto; /* Center the container horizontally */
    background-color: #fff; /* White background */
    padding: 20px; /* Add some padding */
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Add a box shadow */
    text-align: center; /* Center align text */
   }

   h4 {
      margin-bottom: 10px; 
      font-weight: 800;/* Add some space between heading and paragraph */
   }

   p {
      margin-bottom: 0; /* Remove default bottom margin of paragraph */
   }

</style>
@endsection
@section('content')

<div class="container mt-4">
   <div class="container">
      <h4>MCH Dashboard</h4>
      <p>(Model Children Home)</p>
   </div>
  
   <div class="card rounded-0 top">
      <div class="card-body">
   
         <div class="row no-gutters mx-0">
         <div class="col-md-12 col-sm-12 col-lg-12" id="container3">
               
               </div>
            <div class="col-md-6 col-sm-12 col-lg-6" id="container">
               
            </div>
            <div class="col-md-6 col-sm-12 col-lg-6" id="container2">
               
            </div>
            <div class="col-md-12 col-sm-12 col-lg-12" id="container4">
               
               </div>
           
         </div>
      </div>
   </div>
</div>
@endsection
@section('script')
<script src="{{ asset('assets/Highcharts/code//highcharts.js') }}"></script>
<script src="{{ asset('assets/Highcharts/code/highcharts-more.js') }}"></script>
<script src="{{ asset('assets/Highcharts/code/modules/exporting.js') }}"></script>
<script src="{{ asset('assets/Highcharts/code/modules/exporting-data.js') }}"></script>
<script src="{{ asset('assets/Highcharts/code/modules/accessibility.js') }}"></script>
 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>


<script>
   Highcharts.chart('container', {
    chart: {
    
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: 'Reason For Admission'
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
        name: 'Reason For Admission',
        colorByPoint: true,
        data: [
         {
            name: 'Parentless',
            y:{{$parentless[0]->parentless}},
            sliced: true,
            selected: true,
            dataLabels:{
               format: '<b>{point.name}</b>: {point.percentage:.1f} %',
               enabled: true,
               // distance:-10
            },
         }, 
         {
            name: 'Children_from_Brokenfamily',
            y:{{$provinces[2]->Resident}},
            sliced: true,
            color:'#c46e56',
            selected: true,
            dataLabels:{
               format: '<b>{point.name}</b>: {point.percentage:.1f} %',
               enabled: true,
               distance:5
            },
         }, 
         {
            name: 'Orphan',
            y:{{$Orphan[0]->Orphan}},
            sliced: true,
            color:'#5ca58f',
            selected: true,
            dataLabels:{
               format: '<b>{point.name}</b>: {point.percentage:.1f} %',
               enabled: true,
               distance:10
            },
         }, 
        
         {
            name: 'Poor',
            y:{{$provinces[3]->Resident}},
            sliced: true,
            selected: true,
            dataLabels:{
               format: '<b>{point.name}</b>: {point.percentage:.1f} %',
               enabled: true,
               distance:2
            },
         }, 
        
        
        
        
         
      ]
      }]
});
Highcharts.chart('container2', {
   colors: ['#525298','pink'],
    chart: {
    
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: 'Total Males AND Females'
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
        name: 'Males And Females',
        colorByPoint: true,
        data: [
         {
            name: 'Males',
            y:{{$male[0]->totalm}},
            sliced: true,
            selected: true,
            dataLabels:{
               format: '<b>{point.name}</b>: {point.percentage:.1f} %',
               enabled: true,
               distance:10
            },
         }, 
        {
            name:'Female',
            y:{{$female[0]->totalf}},
            sliced:true,
            selected:true,
            dataLabels:{
               format: '<b>{point.name}</b>: {point.percentage:.1f} %',
               enabled: true,
               distance:10
            },
        },
        
      ]
      }]
});

  
  
   Highcharts.chart('container3', {
    chart: {
        type: 'column'
    },
    title: {
        text: 'MCH Residents Capacity'
    },
    xAxis: {
        categories: [
         'Faisalabad',
            'Sargodha',
            'Rawalpindi',
            'Sialkot',
            'Lahore',
            'Gujranwala',
            'Narowal-Male',
            'D.G.Khan-Male',
            'Bahawalpur-Male',
            'Narowal-Female',
            'D.G.Khan-Female',
            'Bahawalpur-Female'
        ]
    },
    yAxis: [{
        min: 0,
        title: {
            text: 'Resident'
        }
    }, {
        title: {
            text: ''
        },
        opposite: true
    }],
    legend: {
        shadow: false
    },
    tooltip: {
        shared: true
    },
    plotOptions: {
        column: {
            grouping: false,
            shadow: false,
            borderWidth: 0
        }
    },
    series: [{
        name: 'Capacity',
        color: '#525298',
        data: [50,50,50,50,50,50,50,50,50,50,50,50],
        pointPadding: 0.3,
        pointPlacement: -0.2
    }, {
        name: 'Current Residents',
        color: '#eb2280f6',
        data: [{{$provinces[0]->Resident}},{{$provinces[1]->Resident}},{{$provinces[2]->Resident}},{{$provinces[3]->Resident}},{{$provinces[4]->Resident}},{{$provinces[5]->Resident}},{{$provinces[6]->Resident}},{{$provinces[7]->Resident}},{{$provinces[8]->Resident}},{{$provinces[9]->Resident}},{{$provinces[10]->Resident}},{{$provinces[11]->Resident}}],
        pointPadding: 0.4,
        pointPlacement: -0.2
    }, 
   ]
});


Highcharts.chart('container4', {
    chart: {
        type: 'pie',
        options3d: {
            enabled: true,
            alpha: 45
        }
    },
    title: {
        text: 'Educationlal Status Of Residents'
    },
    subtitle: {
        text: ''
    },
    plotOptions: {
        pie: {
            innerSize: 100,
            depth: 45
        }
    },
    series: [{
        name: 'Educational_Level',
        data: [
            ['Primary_Level',{{$Primary_Level[0]->Primary_Level}}],
            ['Secondary_Level',{{$Secondary_Level[0]->Secondary_Level}}],
            ['Higher_Secondary_Level',{{$Higher_Secondary_Level[0]->Higher_Secondary_Level}}],
            ['Intermediate',{{$Intermediate[0]->IntermediateL}}]
           
        ]
    }]
});
</script>
@endsection