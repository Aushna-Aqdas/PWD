@extends('frontside.layouts.app')
@section('content')
    <head>
        <link rel="stylesheet" href="{{asset('css/adminlte.min.css')}} ">
    </head>
    <style>
        .content-wrapper{
            margin-left:0px !important;
        }
       .title h3{
            font-size:1.6vw !important;
            font-weight:bold;
            padding:10px;
        }
        .inner h3{
            font-size:1.5rem !important;

        }
        .inner p{
            font-size:1.1rem !important;
        }
        h4{
            font-size:1.2vw !important;
        }
        .tabs1{
            border:1px 1px 0px 0px solid grey;
            box-shadow: 0px 3px 3px rgb(209, 209, 209);
            font-weight: 500;
            letter-spacing: 3px;
        }
        .container {
        margin: 0 auto; /* Center the container horizontally */
        background-color: #fff; /* White background */
        padding: 20px; /* Add some padding */
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Add a box shadow */
        text-align: center; /* Center align text */
        }

        .container h3 {
            margin-bottom: 10px; 
            font-weight: 800;/* Add some space between heading and paragraph */
        }   

        .container p {
            margin-bottom: 0; /* Remove default bottom margin of paragraph */
        }


    </style>
<div class="content-wrapper">
    <div class="container mt-4">
        <h3>Aafiat Dashboard</h3>
        <p>(OLD AGE HOME/(AAFIAT))</p>
     </div>
    <!-- Main content -->
    <section class="content">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row" >
                    <div class="col title" style="display:flex;justify-content:center;">
                        <!-- <h3> Statistical Information of Registered Data Entries</h3> -->
                    </div>
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <div class="row mb-1">
            <div class="col-md-3 ml-md-5 " >
                <form action="/search-property" method="post">
                    @csrf
                </form>
            </div>

        </div>
        <div class="row px-4 py-1">
          <div class="col-lg-4 col-6">
            <!-- small card -->
            <div class="small-box bg-info">
              <div class="inner">
                <h3>Total Registered</h3>
                <p>Registered:{{$registered[0]->reg}}</p>

              </div>
              <div class="icon">
                {{-- <i class="fas fa-shopping-cart"></i> --}}
              </div>

            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-4 col-6">
            <!-- small card -->
            <div class="small-box bg-success">
              <div class="inner">
                <h3 >Total Discharged</h3>

                <p>Discharged:{{$discharged[0]->dis}}</p>
              </div>
              <div class="icon">
                {{-- <i class="ion ion-stats-bars"></i> --}}
              </div>

            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-4 col-6">
            <!-- small card -->
            <div class="small-box bg-warning">
              <div class="inner">
                <h3 >Medical Done</h3>

                <p>Medical Treatment Done:{{$medical[0]->med}}</p>
              </div>
              <div class="icon">
              </div>
            </div>
          </div>
        </div>
       
        <div class="row" id="entry">
            <div class="col-lg-6">
                <div class="card card-info ">
                    <div class="card-header">
                        <h3 class="card-title">Current Residents (Income Status)</h3>

                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                            <button type="button" class="btn btn-tool" data-card-widget="remove">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <canvas id="barChart"
                            style="min-height: 400px; height: 300px; max-height: 400px; max-width: 100%;"></canvas>
                    </div>

                </div>
            </div>
            <div class="col-lg-6">
                <div class="card card-success ">
                    <div class="card-header">
                        <h3 class="card-title">Current Residents (Gender Wise)</h3>

                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                            <button type="button" class="btn btn-tool" data-card-widget="remove">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div style="display:flex;justify-content:center">

                            <canvas id="area"
                            style="min-height: 400px; height: 300px; max-height: 400px; max-width: 100%;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row  mt-3 mx-0" id="entry" >
            <div class="col-lg-12 " >
                <div class="card card-info " style="" id="center">
                    <div class="card-header ">
                        <h3 class="card-title" id="title-graph">Residents : Total Capacity And Residents </h3>

                        <h3 class="card-title ml-5" id="title-graph">Total No of Residents: <span id="total"></span></h3>

                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                            <button type="button" class="btn btn-tool" data-card-widget="remove">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <canvas id="bar"
                            style=" max-height: 500px; max-width: 100%;pointer-events:none;"></canvas>
                    </div>
                </div>
            </div>
            </div>

          
                        <div class="card-body">
                            <canvas id="bar2"
                                style=" max-height: 500px; max-width: 100%;pointer-events:none;"></canvas>
                        </div>
                    </div>
                </div>
                </div>


        </section>
 </div>
 <!-- /.container-fluid -->
{{-- </div> --}}
<!-- /.content -->
<!-- AdminLTE for demo purposes -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.3/Chart.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@0.7.0"></script>
 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>


<script>
    // Data for the bar chart
    var dis =@json($districts);
    // console.log(cat);
    var barData = {
        labels: ["Faisalabad", "Lahore","Multan","Narowal","Rawalpindi","Sahiwal","TobaTekSingh"],

        datasets: [
            {
                label               : 'capacity',

          backgroundColor     : 'blue',
          min:0,
                     data: [
                     50,50,50,50,50,50,50],
                     stack: 'Stack 0',


            },
            {
                label               : 'Number of Residents',
          backgroundColor     : 'skyblue',
          min:0,
                     data: [
                     dis[0].Resident,dis[1].Resident,dis[2].Resident,dis[3].Resident,dis[4].Resident,dis[5].Resident,dis[6].Resident],
                     stack: 'Stack 0',
                     pointPadding: 0.3,

            },
        ],
    };

    var barOptions = {

    scales: {
      yAxes: [{
        ticks : {
          minRotation :0,
          grouping: true,
            shadow: false,
            borderWidth: 0,
        },
      }],
      xAxes: [{
        ticks : {
          minRotation :90,
        },
      }],
    },
    plugins: {
                datalabels: {
                    display: true,
                    anchor: 'end',

                    align: 'top',
                    color: 'black',
                    font: {
                        weight: 'bold',
                        size: 10,
                        color: '#000',
                    },
                    formatter: function(value, context) {
                        return value <= 0  ? '' : value;
                    }
                }
            },
  }

    // Create the bar chart
    var barCtx = document.getElementById("").getContext("2d");
    var myBarChart = new Chart(barCtx, {
        type: "bar",
        data: barData,
        options: barOptions,
    });
</script>
<script>
    var dis =@json($districts);
    var data = {
  labels: ["Faisalabad", "Lahore","Multan","Narowal","Rawalpindi","Sahiwal","TobaTekSingh"],
  datasets: [{
    label: "Capacity",
    backgroundColor: 'rgba(255, 99, 132, 0.2)',
    borderWidth: 1,
    data:  [
                     50,50,50,50,50,50,50],
    xAxisID: "bar-x-axis2",
    //stack: 'stack 0'
    hoverOffset: 7,
  },
  {
    label: "Current Residents",
    backgroundColor: 'green',
    borderWidth: 1,
    data:  [
                     dis[0].Resident,dis[1].Resident,dis[2].Resident,dis[3].Resident,dis[4].Resident,dis[5].Resident,dis[6].Resident],
    xAxisID: "bar-x-axis1",
    //stack: 'stack 0'
    hoverOffset: 7,
  },

 ]
};

var options = {
  scales: {
    xAxes: [{
      stacked: true,
      id: "bar-x-axis1",
      barThickness: 30,
      type: 'category',
      categoryPercentage: 0.8,
      barPercentage: 0.9,
      gridLines: {
        offsetGridLines: true
      },
      offset: true
    }, {
      display: false,
      stacked: true,
      id: "bar-x-axis2",
      barThickness: 70,
      // these are needed because the bar controller defaults set only the first x axis properties
      type: 'category',
      categoryPercentage: 0.8,
      barPercentage: 0.9,
      gridLines: {
        offsetGridLines: true
      },
      offset: true
    }],
    yAxes: [
      {
      stacked: false,
      ticks: {
        beginAtZero: true
      },
    }]

  }
};

var ctx = document.getElementById("bar").getContext("2d");
var myBarChart = new Chart(ctx, {
  type: 'bar',
  data: data,
  options: options,
  responsive: false,
});
</script>
  <script>
var pen =@json($income);

var chart = document.getElementById("barChart");
var chrt = chart.getContext("2d");
var chartId = new Chart(chrt, {
   type: 'doughnut',
   data: {
      labels: ["Pensioner", "Non-Pensioner"],
      datasets: [{

         data: [pen[0].PY,pen[0].PN,],
         backgroundColor: ['#D1495B', '#4cb88d'],
         hoverOffset: 2,
         color:'white',
      }],

   },
   options: {
    plugins:{
        datalabels: {
                display: true,
                color: 'white',
                font: {
                    weight: 'bold',
                    size: 10,
                    color: '#000',
                },
                formatter: function(value, context) {
                    return value;
                   // Display data label with the default format
                }
            }
    },
      responsive: false,
   },
});

 </script>
 <script>


var gen =@json($gender);

    var chart = document.getElementById("area");
    var chrt = chart.getContext("2d");
    var chartId = new Chart(chrt, {
       type: 'pie',
       data: {
          labels: ["Male", "Female"],
          datasets: [{

             data: [gen[0].M,gen[0].F,],
             backgroundColor: ['#E57B3D', '#68b3c8'],
             hoverOffset: 2,
             color:'white',
          }],

       },
       options: {
        plugins:{
            datalabels: {
                    display: true,
                    color: 'white',
                    font: {
                        weight: 'bold',
                        size: 10,
                        color: '#000',
                    },
                    formatter: function(value, context) {
                        return value;
                       // Display data label with the default format
                    }
                }
        },
          responsive: false,
       },
    });

 </script>
 

</script> 
 <script>
      var barCtx = document.getElementById("bar").getContext("2d");
var dis= @json($districts);

    Highcharts.chart( barCtx, {
    chart: {
        type: 'column'
    },
    title: {
        text: 'Aafiat Residents Capacity'
    },
    xAxis: {
        categories: [
         'Faisalabad',
         'Lahore',
         'Multan',
         'Narowal',
         'Rawalpindi',
         'Sahiwal',
         'TobaTekSingh',


        ]
    },
    yAxis: [{
        min: 0,
        title: {
            text: 'Resident'
        }
    }, {
        title: {
            text: 'Capacity'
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
        data: [50,50,50,50,50,50,50,],
        pointPadding: 0.3,
        pointPlacement: -0.2
    }, {
        name: 'Current Residents',
        color: '#eb2280f6',
        data: [dis[0].Resident,dis[1].Resident,dis[2].Resident,dis[3].Resident,dis[4].Resident,dis[5].Resident,dis[6].Resident,],
        pointPadding: 0.4,
        pointPlacement: -0.2
    }],
})
 </script>
<script>
    let tabs = document.querySelectorAll('.tabs');
    console.log('tabs: ', tabs);
    function areaChart(label){
        let data = null;

        console.log('data',data);


        data.forEach(element => {
            if(element.elem == label){
                console.log(element);
                document.getElementById('title-graph').innerText = element.elem + ' : Progress of Digitization';
                document.getElementById('total').innerHTML = "<a href='/center-entries/entry/"+element.elem+"'>"+element.total.toLocaleString('en-US', )+"</a>"
                var barData = {
        labels: element.area,
        datasets: [{
                label: "Number of Properties",
                backgroundColor: '#003D5B',
                data: element.data,
                barThickness: 15,
            },
        ],
    };
    var barOptions = null;
     barOptions = {
        scales: {
            x: {
                beginAtZero: true,
                barPercentage: 0.4
            },
            y: {
                beginAtZero: true,
            },
        },
        plugins: {
            legend: {
                position: 'top',
            },
            title: {
                display: true,
                // text: 'Complaint Status by Service Provider',
            },
            datalabels: {
                    display: true,
                    anchor: 'end',
                    align: 'top',
                    color: 'black',
                    font: {
                        weight: 'bold',
                        size: 10,
                        color: '#000',
                    },
                    formatter: function(value, context) {
                        return value <= 0  ? '' : value;

                       // Display data label with the default format
                    }
                }
        },
    };

    // Create the bar chart
    var barCtx = null;
    barCtx = document.getElementById("bar").getContext("2d");
    let myBarChart = null;
    myBarChart = new Chart(barCtx, {
        type: "bar",
        data: barData,
        options: barOptions,
        // plugins: [ChartDataLabels],
    });
            }
        });
    }





    let areaName;
    tabs.forEach(elem=>{
        elem.addEventListener('click',(e)=>{
            tabs.forEach(elem => {

                // elem.target.classList.('bg-white');
                // e.target.classList.remove('bg-info');
                elem.classList.remove('bg-info');

            });
            e.target.classList.remove('bg-white');
            e.target.classList.add('bg-info');
             areaName = e.target.id.toUpperCase();


                areaChart(areaName);

            tabs.forEach(elem => {
                if(e.target == elem){

                }
                else{

                    elem.classList.add('bg-white');

                }
                // console.log('this is me');
            });


        })
    })

</script>
<script>
   let  tabs2 = document.querySelectorAll('.tabs2');

    function areaChart1(label){



        data2.forEach(element => {

            if(element.elem == label){
                console.log(element,'data2');
                document.getElementById('title-graph1').innerText = element.elem + ' : Progress of Digitization';
                document.getElementById('total1').innerHTML = "<a href='/center-entries/index/"+element.elem+"'>"+element.total.toLocaleString('en-US', )+"</a>"
                ;
                var barData = {
        labels: element.area,
        datasets: [{
                label: "Number of Properties",
                backgroundColor: '#003D5B',
                data: element.data,
                barThickness: 15,
            },
        ],
    };


    var barOptions = null;
     barOptions = {
        scales: {
            x: {
                beginAtZero: true,
                barPercentage: 0.4
            },
            y: {
                beginAtZero: true,
            },
        },
        plugins: {
            legend: {
                position: 'top',
            },
            title: {
                display: true,
                // text: 'Complaint Status by Service Provider',
            },
            datalabels: {
                    display: true,
                    anchor: 'end',
                    align: 'top',
                    color: 'black',
                    font: {
                        weight: 'bold',
                        size: 10,
                        color: '#000',
                    },
                    formatter: function(value, context) {
                        return value <= 0  ? '' : value;

                       // Display data label with the default format
                    }
                }
        },
    };

    // Create the bar chart
    var barCtx = null;
    barCtx = document.getElementById("bar2").getContext("2d");
    let myBarChart = null;
    myBarChart = new Chart(barCtx, {
        type: "bar",
        data: barData,
        options: barOptions,
        // plugins: [ChartDataLabels],
    });
            }
        });
    }





    let areaName1;
    tabs2.forEach(elem=>{
        elem.addEventListener('click',(e)=>{
            tabs2.forEach(elem => {

                // elem.target.classList.('bg-white');
                // e.target.classList.remove('bg-info');
                elem.classList.remove('bg-info');

            });
            e.target.classList.remove('bg-white');
            e.target.classList.add('bg-info');
             areaName1 = e.target.id.toUpperCase();



                areaChart1(areaName1);

            tabs2.forEach(elem => {
                if(e.target == elem){

                }
                else{

                    elem.classList.add('bg-white');

                }
                // console.log('this is me');
            });


        })
    })

</script>
<script>
    document.querySelectorAll('#index').forEach(el =>{
                    el.style.display = 'none';

                })
     let tabs1 = document.querySelectorAll('.tabs1');
    tabs1.forEach(elem=>{
        elem.addEventListener('click',(e)=>{
            if(e.target.innerText == 'INDEXING'){
                document.querySelectorAll('#entry').forEach(el =>{
                    el.style.display = 'none';

                })
                document.querySelectorAll('#index').forEach(el =>{
                    el.style.display = 'block';
                    el.style.display = 'flex';
                })
            }
            else{
                document.querySelectorAll('#index').forEach(el =>{
                    el.style.display = 'none';

                })
                document.querySelectorAll('#entry').forEach(el =>{
                    el.style.display = 'block';
                    el.style.display = 'flex';
                })

            }
            tabs1.forEach(elem => {

             elem.target.classList.('bg-white');
                 e.target.classList.remove('bg-info');
                elem.classList.remove('bg-white');

            });
            e.target.classList.remove('bg-whi');
            e.target.classList.add('bg-white');
             tabs1.forEach(elem => {
                 if(e.target == elem){

                 }
                 else{

                     elem.classList.add('bg-white');

                 }
                  console.log('this is me');
             });

        })
    })

</script>
@endsection