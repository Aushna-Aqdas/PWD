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
        <h4>Sanatzar Dashboard</h4>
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

<script>
   Highcharts.chart('container3', {
      colors: ['#525298'],
 
        chart: {
  type: 'column',
 
},
title: {
        text: 'Current Registration in Courses'
    },
xAxis: {
  categories: [
     "Bahawalpur" , "Bahawalnagar","Rahim Yar Khan","Dera Ghazi Khan","Layyah","Muzaffargarh","Muzaffargarh-QB","Rajanpur-MS","Rajanpur","Faisalabad", "Faisalabad-QB", "Chiniot","Toba Tek Singh","Jhang","Gujranwala", "Gujrat", "Hafizabad","Mandi Bahauddin","Narowal","Sialkot","Lahore", "Lahore-QB", "Kasur","Nankana Sahib","Sheikhupura-MS","Sheikhupura","Multan", "Lodhran", "Khanewal","Vehari","Rawalpindi-SM", "Rawalpindi", "Jhelum","Chakwal","Attock","Sahiwal", "Pakpattan", "Okara","Sargodha", "Sargodha-MS", "Khushab","Mianwali","Bhakkar"
  
]
},

yAxis: [{
        min: 0,
        title: {
            text: 'Current Registration'
           
        }
    },
   ],
   
series: [{
  
   name:'Current Registrations',
   colorByPoint: true,
  data: [{{$sanatzar[0]->Resident}}, {{$sanatzar[1]->Resident}},{{$sanatzar[2]->Resident}},{{$sanatzar[3]->Resident}},{{$sanatzar[4]->Resident}}, {{$sanatzar[5]->Resident}}, {{$sanatzar[6]->Resident}}, {{$sanatzar[7]->Resident}}, {{$sanatzar[8]->Resident}}, {{$sanatzar[9]->Resident}}, {{$sanatzar[10]->Resident}}, {{$sanatzar[11]->Resident}}, {{$sanatzar[12]->Resident}}, {{$sanatzar[13]->Resident}}, {{$sanatzar[14]->Resident}}, {{$sanatzar[15]->Resident}}, {{$sanatzar[16]->Resident}}, {{$sanatzar[17]->Resident}}, {{$sanatzar[18]->Resident}}, {{$sanatzar[19]->Resident}}, {{$sanatzar[20]->Resident}}
  , {{$sanatzar[21]->Resident}} , {{$sanatzar[22]->Resident}}, {{$sanatzar[23]->Resident}}, {{$sanatzar[24]->Resident}}, {{$sanatzar[25]->Resident}}, {{$sanatzar[26]->Resident}}, {{$sanatzar[27]->Resident}}, {{$sanatzar[28]->Resident}}, {{$sanatzar[29]->Resident}}, {{$sanatzar[30]->Resident}},
  {{$sanatzar[31]->Resident}} , {{$sanatzar[32]->Resident}} ,{{$sanatzar[33]->Resident}} ,{{$sanatzar[34]->Resident}} ,{{$sanatzar[35]->Resident}} ,{{$sanatzar[36]->Resident}} ,{{$sanatzar[37]->Resident}} ,{{$sanatzar[38]->Resident}} ,{{$sanatzar[39]->Resident}} ,{{$sanatzar[40]->Resident}} ,{{$sanatzar[41]->Resident}} ,{{$sanatzar[42]->Resident}}]
}
],

});
Highcharts.chart('container', {
    chart: {
    
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: 'Marital Status'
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
        name: 'Marital Status',
        colorByPoint: true,
        data: [
         {
            name: 'Widow',
            y:{{$Widow[0]->Widow}},
            sliced: true,
            selected: true,
            dataLabels:{
               // format: '<b>{point.name}</b>: {point.percentage:.1f} %',
               enabled: true,
               // distance:-10
            },
         }, 
         {
            name: 'Married',
            y:{{$Married[0]->Married}},
           
          
            sliced: true,
            color:'#c46e56',
            selected: true,
            dataLabels:{
               // format: '<b>{point.name}</b>: {point.percentage:.1f} %',
               enabled: true,
               distance:5
            },
         }, 
         {
            name: 'Separated',
            y:{{$Separated[0]->Separated}},
            sliced: true,
            color:'#5ca58f',
            selected: true,
            dataLabels:{
               // format: '<b>{point.name}</b>: {point.percentage:.1f} %',
               enabled: true,
               distance:10
            },
         }, 
        
         {
            name: 'Single',
            y:{{$Single[0]->Single}},
          
            sliced: true,
            selected: true,
            dataLabels:{
               // format: '<b>{point.name}</b>: {point.percentage:.1f} %',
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
        text: 'Smart Phone Availability'
    },
    tooltip: {
      //   pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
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
        name: 'Smart Phone Availability',
        colorByPoint: true,
        data: [
         {
            name: 'Yes',
            y:{{$Yes[0]->Yes}},
            sliced: true,
            selected: true,
            dataLabels:{
               // format: '<b>{point.name}</b>: {point.percentage:.1f} %',
               enabled: true,
               distance:10
            },
         }, 
        {
            name:'No',
            y:{{$No[0]->Nos}},
            sliced:true,
            selected:true,
            dataLabels:{
               // format: '<b>{point.name}</b>: {point.percentage:.1f} %',
               enabled: true,
               distance:10
            },
        },
        
      ]
      }]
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
        text: 'Purpose of Registration'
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
        name: 'Purpose Of Registration in Couses',
        data: [
            ['Self-Grooming',{{$rpurpose[0]->Self}}],
            ['Want_to_do_business',{{$rpurpose[0]->business}}],
            ['To_support_family',{{$rpurpose[0]->support}}]
       
           
        ]
    }]
});
</script>

<script src=" https://blacklabel.github.io/grouped_categories/grouped-categories.js"></script>
@endsection
 {{-- </x-app-layout>  --}}