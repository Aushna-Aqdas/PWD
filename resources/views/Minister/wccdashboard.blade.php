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
   .margin-left-badge{
      margin-left: 2.5rem!important;
   }
   .container {
    margin: 0 auto; 
    background-color: #fff;
    padding: 20px; 
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Add a box shadow */
    text-align: center; 
   }

   h4 {
      margin-bottom: 10px; 
      font-weight: 800;
   }

   p {
      margin-bottom: 0;
   }
</style>
@endsection
@section('content')

<div class="container mt-4">
    <div class="container ">
        <h4>WCC Dashboard</h4>
        <p>(Women Crisis Center(WCC))</p>
     </div>
   <div class="card rounded-0 top">
      <div class="card-body">
         <div class="row no-gutters mx-0">
            <div class="col-md-12 col-sm-12 col-lg-12" id="container">
            </div>
            <div class="col-md-12 col-sm-12 col-lg-12" id="container2">
            </div>
            <div class="col-md-12 col-sm-12 col-lg-12" id="container3">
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

   //Bar Grpahs

   Highcharts.chart('container', {
  chart: {
    type: 'column'
  },
  title: {
    text: 'Women Crisis Center Capacity'
  },
  xAxis: {
    categories: [
      'Bahawalpur',
   'D.G.Khan',
   'Faisalabad',
   'Khushab',
   'Lahore',
   'Mianwali',
   'Multan',
   'Muzaffargarh',
   'Rawalpindi',
   'Sahiwal', 
   'Sialkot',
   'Vehari',
    ]
  },
  yAxis: [{
    min: 0,
    max:80,
  tickInterval: 10,
    title: {
      text: 'WCC Capacity'
    }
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
    color: '#00008B',
    data: [20, 20, 50, 20,20, 20 ,50, 50,50,20, 20],
    pointPadding: 0.3,
        pointPlacement: -0.2
  }, {
    name: 'Total Residents',
    color: '#DE3163',
    data: [{{$districts[0]->Resident}},
         {{$districts[1]->Resident}},
         {{$districts[2]->Resident}},
         {{$districts[3]->Resident}},
         {{$districts[4]->Resident}},
         {{$districts[5]->Resident}},
         {{$districts[6]->Resident}},
         {{$districts[7]->Resident}},
         {{$districts[8]->Resident}},
         {{$districts[9]->Resident}},
         {{$districts[10]->Resident}},
         {{$districts[11]->Resident}},
        ],
         pointPadding: 0.4,
        pointPlacement: -0.2
  }]
});

   Highcharts.chart('container2', {
      colors: ['#CD6155','#F05FCF','#2980B9','#16A085','#F4D03F','#566573','#641E16','#DE3163','#6495ED','#FFA07A'],
      chart: {
         type: 'column',
         inverted: true,
         polar: true,
         type: 'pie',
         margin: [0, 0, 0, 0],
         spacingTop: 0,
         spacingBottom: 0,
         spacingLeft: 0,
         spacingRight: 0
      },
      credits: {
            enabled: false
         },
         title: {     
            text:'Reason for Admission at WCC',    
         },
        
         navigation: {
            buttonOptions: {
                  enabled: false
            }
         },
         plotOptions: {
         pie: {
               size:'70%',
               allowPointSelect: true,
               cursor: 'pointer',
               dataLabels: {
                  enabled: true,
                  format: '<b>{point.name}</b>: {point.percentage:.0f} %'
               }
         }
      },
      series: [{
        name: 'Reason',
        colorByPoint: true,
        data: [
         {
             name:'Self Reffered', 
             y:{{$reasons[0]->self}},
             sliced:true,
             selected:true,
         },
         {
             name:'Seek shelter or protection',
             y:{{$reasons[0]->shelter}},
             sliced:true,
             selected:true,
         },
         {
             name:'Seperation or Divorce',
             y:{{$reasons[0]->seperation}},
             sliced:true,
             selected:true,
         },
         {
             name:'Due to some legal Issue',
             y:{{$reasons[0]->legal}},
             sliced:true,
             selected:true,
         },
         {
             name:'Escape from force marriage',
             y:{{$reasons[0]->escape}},
             sliced:true,
             selected:true,
         },
         {
             name:'Lack of social and familial support',
             y:{{$reasons[0]->lack}},
             sliced:true,
             selected:true,
         },
         {
             name:'Philanthropist/Advisory committee',
             y:{{$reasons[0]->committee}},
             sliced:true,
             selected:true,
         },
         {
             name:'Criminal case',
             y:{{$reasons[0]->criminal}},
             sliced:true,
             selected:true,
         },
         {
             name:'Other',
             y:{{$reasons[0]->other}},
             sliced:true,
             selected:true,
         },
       ]
      }]
   });
   
   $(function () {
    var colors = ['blue','green','yellow','orange','red'];
    var names = ['Less than 15', '15-18 yrs','19-25 yrs','26-40 yrs','40 yrs and above'];
 
    $('#container3').highcharts({

        chart: {
            type: 'column',
        },
        legend: {
            enabled: true,
	    	layout: 'vertical',
    		align: 'right',
			verticalAlign: 'middle',


            labelFormatter: function() {
				return this.name + " - <span class='total'>"+this.y+"</span>"
            }
        },
        title: {
            text: 'Distribution of Age Group in All Districts'
        },
        xAxis: {
            categories: ['Less than 15', '15-18 yrs', '19-25 yrs', '26-40 yrs','40 yrs and above'],
            allowDecimals: false
        },
        yAxis: {

         title: {
      text: 'WCC Residents'
      },
            allowDecimals: false
            
        },
       
        legend: {
            labelFormatter: function(){
                return names[this.index-1];
            }
        },
        series: [
            {
                name:'N.o of Residents',
                pointWidth:20,
                color: colors[0],
                showInLegend:false,
                data: [
                    {y:{{$age[0]->lessfifteen}}, name: 'Less than 15', color: colors[0]},
                    {y: {{$age[0]->abovefifteen}}, name: '15-18 yrs', color: colors[1]},
                    {y: {{$age[0]->aboveeighteen}}, name: '19-25 yrs', color: colors[2]},
                    {y: {{$age[0]->abovetwentyfive}}, name: '26-40 yrs', color: colors[3]},
                    {y: {{$age[0]->aboveforty}}, name: '40 yrs and above', color: colors[4]}
                ]
            },
            {color: 'blue'},
            {color: 'green'},
            {color: 'yellow'},
            {color: 'orange'},
            {color: 'red'} 
        ],
    });
});
</script>

@endsection