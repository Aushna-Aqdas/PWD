@extends('frontside.layouts.app')
@section('style')
<style>
   @media only screen and (max-width : 700px){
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
      
      width:70%;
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
</style>
@endsection
@section('content')
<div class="container">
   <div class="card margin-left rounded-0 top">
      <div class="card-body">
         <div class="row no-gutters mx-0">
            <div class="col-md-4 col-sm-12 col-lg-4" id="container">
               
            </div>
            <div class="col-md-4 col-sm-12 col-lg-4" id="container2">
               
            </div>
            <div class="col-md-4 col-sm-12 col-lg-4" id="container3">
               
            </div>
         </div>
      </div>
   </div>
   <div class="grid margin-left mt-5">
     
      <div class="grid-item padding-0 px-0">
         <div class="card rounded h-75 w-75 m-0 p-0">
            <div class="d-flex justify-content-center mt-2">
               <img class="card-image-top" width="40%" src="{{asset('frontside/dist/img/visualization.png')}}" alt="">
            </div>  
            <p class="card-title d-flex justify-content-center mt-3 fontsize">Eye</p>
            <div class="card-body">
            </div>
         </div>
      </div>
      <div class="grid-item m-0 padding-0 px-0">
         <div class="card rounded h-75 w-75 m-0 p-0">
            <div class="d-flex justify-content-center mt-2">
               <img class="card-image-top" width="40%" src="{{asset('frontside/dist/img/hearing-aid.png')}}" alt="">
            </div>  
            <p class="card-title d-flex justify-content-center mt-3 fontsize">Hearing</p>
            <div class="card-body">
            </div>
         </div>
      </div>
      <div class="grid-item">
         <div class="card rounded h-75 w-75 m-0 p-0">
            <div class="d-flex justify-content-center mt-2">
               <img class="card-image-top" width="40%" src="{{asset('frontside/dist/img/physical-therapy.png')}}" alt="">
            </div>  
            <p class="card-title d-flex justify-content-center mt-3 fontsize">Physical</p>
            <div class="card-body">
            </div>
         </div>
      </div>
      <div class="grid-item">
         <div class="card rounded h-75 w-75 m-0 p-0">
            <div class="d-flex justify-content-center mt-2">
               <img class="card-image-top" width="40%" src="{{asset('frontside/dist/img/neuron.png')}}" alt="">
            </div>  
            <p class="card-title d-flex justify-content-center mt-3 fontsize">Neurological</p>
            <div class="card-body">
            </div>
         </div>
      </div>
      <div class="grid-item">
         <div class="card rounded h-75 w-75 m-0 p-0">
            <div class="d-flex justify-content-center mt-2">
               <img class="card-image-top" width="40%" src="{{asset('frontside/dist/img/idea.png')}}" alt="">
            </div>  
            <p class="card-title d-flex justify-content-center mt-3 fontsize">Intellectual</p>
            <div class="card-body">
            </div>
         </div>
      </div>
      
   </div>
</div>
@endsection
@section('script')
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/highcharts-more.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>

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
   colors: ['#FFD700','#27bfca'],
   chart: {
      type: 'column',
      inverted: true,
      polar: true
   },
   credits: {
         enabled: false
      },
      title: {
         text: 'PWD',
         //  verticalAlign: 'middle'
      },
    /*   title: {
      text: 'PWD',
      verticalAlign: 'middle'
   },
   subtitle: {
      text: '1000',
      verticalAlign: 'middle',
      y: 35
   }, */
      navigation: {
         buttonOptions: {
               enabled: false
         }
      },
   pane: {
      size: '80%',
      innerSize: '80%',
      endAngle: 360
   },
   xAxis: {
      tickInterval: 1,
      labels: {
         align: 'right',
         useHTML: false,
         allowOverlap: false,
         step: 1,
         enabled:false
      
      },
      lineWidth: 0,
      gridLineWidth:0,
      categories: [
      ]
   },
   yAxis: {
      crosshair: {
         enabled: true,
         // color: '#333'
      },
      lineWidth: 0,
      tickInterval: 100,
      reversedStacks: false,
      endOnTick: true,
      showLastLabel: true
   },
      plotOptions: {
         column: {
            stacking: 'normal',
            borderWidth: 0,
            pointPadding: 0,
            groupPadding: 0.01
         }
      },
   series: [{
      name: 'Disabled',
      data: [22]
   }, {
      name: 'No Disbaled',
      data: [132]
   },]
});
Highcharts.chart('container2', {
  colors: ['#FFD700','#27bfca'],
  chart: {
    type: 'column',
    inverted: true,
    polar: true
  },
  credits: {
      enabled: false
   },
   title: {
    text: 'Fit to Work',
   //  verticalAlign: 'middle'
  },
  /* subtitle: {
    text: '1000',
    verticalAlign: 'middle',
    y: 35
  }, */
   navigation: {
        buttonOptions: {
            enabled: false
        }
    },
  pane: {
    size: '80%',
    innerSize: '80%',
    endAngle: 360
  },
  xAxis: {
    tickInterval: 1,
    labels: {
      align: 'right',
      useHTML: false,
      allowOverlap: false,
      step: 1,
      enabled:false
    
    },
    lineWidth: 0,
    gridLineWidth:0,
    categories: [
    ]
  },
  yAxis: {
    crosshair: {
      enabled: true,
      // color: '#333'
    },
    lineWidth: 0,
    tickInterval: 100,
    reversedStacks: false,
    endOnTick: true,
    showLastLabel: true
  },
  plotOptions: {
    column: {
      stacking: 'normal',
      borderWidth: 0,
      pointPadding: 0,
      groupPadding: 0.01
    }
  },
  series: [{
    name: 'Yes',
    data: [22]
  }, {
    name: 'No',
    data: [132]
  },]
});
Highcharts.chart('container3', {
  colors: ['#27bfca','pink'],
  chart: {
    type: 'column',
    inverted: true,
    polar: true
  },
  credits: {
      enabled: false
   },
   title: {
         text: 'Males and Females',
         //  verticalAlign: 'middle'
      },
   /* title: {
    text: 'Gender',
    verticalAlign: 'middle'
  },
  subtitle: {
    text: '1000',
    verticalAlign: 'middle',
    y: 35
  }, */
   navigation: {
        buttonOptions: {
            enabled: false
        }
    },
  pane: {
    size: '80%',
    innerSize: '80%',
    endAngle: 360
  },
  xAxis: {
    tickInterval: 1,
    labels: {
      align: 'right',
      useHTML: false,
      allowOverlap: false,
      step: 1,
      enabled:false
    
    },
    lineWidth: 0,
    gridLineWidth:0,
    categories: [
    ]
  },
  yAxis: {
    crosshair: {
      enabled: true,
      // color: '#333'
    },
    lineWidth: 0,
    tickInterval: 100,
    reversedStacks: false,
    endOnTick: true,
    showLastLabel: true
  },
  plotOptions: {
    column: {
      stacking: 'normal',
      borderWidth: 0,
      pointPadding: 0,
      groupPadding: 0.01
    }
  },
  series: [{
    name: 'Males',
    data: [22]
  }, {
    name: 'Females',
    data: [132]
  },]
});
</script>
@endsection