<nav class="navbar" style="background-color: #0e3e65;">
<span style="color: white; font-size: 3vw; text-align: center;margin-left: 15%;"
class="navbar-brand h4 mx-auto text-center">Social Welfare & Bait-ul-Maal (SW&BM) Dashboard
</span>
</nav>
<div class="count">
TOTAL previous 7 day Visitor COUNT: {{$weeklyVisitorsCount}}
</div>
<div class="count">
TOTAL Visitor COUNT: {{$visitorsCount}}
</div>
<style>
    .count {
        margin-top: 5px;
  background-color: #a6cee0; /* Replace with desired color */
  padding: 20px;
  border-radius: 5px;
  width: 15%;
  height: 25px;
}


</style>  
<section class="content">
    <div class="container-fluid ">
        <div class="row11">
            <div class="row ">
                <div class="col-md-6">
                    

                </div>
                <div class="col-md-6">

                    <!-- BAR CHART -->
                    <div class="card border" style="max-width:50%;margin-top:5%">
                        <h3 class="card-title"
                            style="text-align: center;font-weight: bold;font-size:20px;margin-top:5%">Weekly Visiors Data</h3>
                        <div class="card-body">
                            <div class="chart">
                                <canvas id="barchart"
                                    style="min-height: 200px; height: 200px; max-height: 200px; max-width: 100%;"></canvas>
                            </div>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->

                    <!-- BAR CHART -->
                    <div class="card border" style="max-width:50%;margin-top:5%">
                        <h3 class="card-title"
                            style="text-align: center;font-weight: bold;font-size:20px;margin-top:5%">Hourly Visitors Data</h3>
                        <div class="card-body">
                            <div class="chart">
                                <canvas id="feebarchart"
                                    style="min-height: 200px; height: 200px; max-height: 200px; max-width: 100%;"></canvas>
                            </div>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->

                </div>
                <!-- /.col (RIGHT) -->
            </div>
        </div>
        <div class="card border" style="max-width:50%;margin-top:5%">

                        <h3 class="card-title"

                            style="text-align: center;font-weight: bold;font-size:20px;margin-top:5%">Monthly Visitors Data</h3>

                        <div class="card-body">

                            <div class="chart">

                                <canvas id="chart"

                                    style="min-height: 200px; height: 200px; max-height: 200px; max-width: 100%;"></canvas>

                            </div>

                        </div>

                        <!-- /.card-body -->

                    </div>
                    <div class="col-md-6">

<!-- BAR CHART -->

<!-- /.card -->

<!-- BAR CHART -->
<div class="card border" style="max-width:50%;margin-top:5%">
    <h3 class="card-title"
        style="text-align: center;font-weight: bold;font-size:20px;margin-top:5%">city Visitors Data</h3>
    <div class="card-body">
        <div class="chart">
            <canvas id="citybarchart"
                style="min-height: 200px; height: 200px; max-height: 200px; max-width: 100%;"></canvas>
        </div>
    </div>
    <!-- /.card-body -->
</div>
<!-- /.card -->

 <!-- BAR CHART -->
 <div class="card border" style="max-width:50%;margin-top:5%">
                        <h3 class="card-title"
                            style="text-align: center;font-weight: bold;font-size:20px;margin-top:5%">Monthly City Visitors Data</h3>
                        <div class="card-body">
                            <div class="chart">
                                <canvas id="monthlycitybarchart"
                                    style="min-height: 200px; height: 200px; max-height: 200px; max-width: 100%;"></canvas>
                            </div>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->

</div>
<!-- /.col (RIGHT) -->
</div>
</div>

        <!-- /.row -->
    </div><!-- /.container-fluid -->
</section>

<footer class="demo-footer">
    <div class="row" style="background-color: white">
            <div class="col-sm-0 col-md-4" style="text-align: center"></div>
            <div class="col-sm-12 col-md-4" style="text-align: center">
              <img style="width: 40px" src="images/PITBLOGO.png" />
              <small><b>A project of Government of the Punjab</b></small>
              <img style="width: 50px" src="images/swd.png" />
            </div>
            <div class="col-sm-0 col-md-4" style="text-align: center"></div>
          </div>
        
          <div class="row" style="text-align: center;background-color: white">
            <div class="col-sm-0 col-md-4" style="text-align: center"></div>
            <div class="col-sm-12 col-md-4" style="text-align: center">
            <a href="/privacy_policy">Privacy Policy</a></div>
          </div>
        </div>
    </footer>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-labels@1.1.0/dist/chartjs-plugin-labels.min.js"></script>




<script>
    var ctx = document.getElementById('barchart').getContext('2d');
    var barchart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
            datasets: [{
                label: 'Visitors Data',
                data: [{{$AnalyticsByDays["Monday"]["user"]}},{{$AnalyticsByDays["Tuesday"]["user"]}},{{$AnalyticsByDays["Wednesday"]["user"]}},{{$AnalyticsByDays["Thursday"]["user"]}},{{$AnalyticsByDays["Friday"]["user"]}},{{$AnalyticsByDays["Saturday"]["user"]}},{{$AnalyticsByDays["Sunday"]["user"]}}],
                backgroundColor: '#62a9c9 ',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
            }]
        },
        options: {
            maintainAspectRatio: false,
            responsive: true,
            legend: {
                display: false,
            },
            title: {
                display: true,
                text: 'New Membership Renewals by Month'
            },
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true
                    }
                }]
            }
        }
    });
</script>

{{-- for membership fee collection --}}
<script>
    var ctx = document.getElementById('feebarchart').getContext('2d');
    var feebarchart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['0','1','2','3','4','5','6','7','8','9','10','11','12','13','14','15','16','17','18','19'
                ,'20', '21','22','23'],
            datasets: [{
                label: 'Visitors Data',
                data: [{{$analyticsData1['0']['visitors']}},{{$analyticsData1['1']['visitors']}},{{$analyticsData1['2']['visitors']}},
                {{$analyticsData1['3']['visitors']}},{{$analyticsData1['4']['visitors']}},{{$analyticsData1['5']['visitors']}},
                {{$analyticsData1['6']['visitors']}},{{$analyticsData1['7']['visitors']}},{{$analyticsData1['8']['visitors']}},
                {{$analyticsData1['9']['visitors']}},{{$analyticsData1['10']['visitors']}},{{$analyticsData1['11']['visitors']}},
                {{$analyticsData1['12']['visitors']}},{{$analyticsData1['13']['visitors']}},{{$analyticsData1['14']['visitors']}},
                {{$analyticsData1['15']['visitors']}},{{$analyticsData1['16']['visitors']}},{{$analyticsData1['17']['visitors']}},
                {{$analyticsData1['18']['visitors']}},{{$analyticsData1['19']['visitors']}},{{$analyticsData1['20']['visitors']}},
                {{$analyticsData1['21']['visitors']}},{{$analyticsData1['22']['visitors']}},{{$analyticsData1['23']['visitors']}}],
                backgroundColor: '#62a9c9',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
            }]
        },
        options: {
            maintainAspectRatio: false,
            responsive: true,
            legend: {
                display: false,
            },
            title: {
                display: true,
                text: 'New Membership Renewals by Month'
            },
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true
                    }
                }]
            }
        }
    });
</script>
<script>

    var ctx = document.getElementById('chart').getContext('2d');

    var chart = new Chart(ctx, {

        type: 'bar',

        data: {

            labels: ['January','Feburary','March','April','May','June','July','August','September','October','November','December'],

            datasets: [{

                label: 'Visitors Data',

                data: [{{ $monthlyVisitors['01'] }},{{ $monthlyVisitors['02'] }},{{ $monthlyVisitors['03'] }},{{ $monthlyVisitors['04'] }},{{ $monthlyVisitors['05'] }},{{ $monthlyVisitors['06'] }},{{ $monthlyVisitors['07'] }},{{ $monthlyVisitors['08'] }},{{ $monthlyVisitors['09'] }},{{ $monthlyVisitors['10'] }},{{ $monthlyVisitors['11'] }},{{ $monthlyVisitors['12'] }}],

                backgroundColor: '#62a9c9',

                borderColor: 'rgba(75, 192, 192, 1)',

                borderWidth: 1

            }]

        },

        options: {

            maintainAspectRatio: false,

            responsive: true,

            legend: {

                display: false,

            },

            title: {

                display: true,

                text: 'New Membership Renewals by Month'

            },

            scales: {

                yAxes: [{

                    ticks: {

                        beginAtZero: true

                    }

                }]

            }

        }

    });

</script>

<script>
    var ctx = document.getElementById('citybarchart').getContext('2d');
    var citybarchart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Faisalabad','Gujranwala','Islamabad','Lahore', 'Multan','Rawalpindi', 'Sargodha', 'Sheikhupura','Other Cities'],
            datasets: [{
                label: 'Visitors Data',
                data: [{{$analyticsByCity['7']['1']}},{{$analyticsByCity['9']['1']}},{{$analyticsByCity['13']['1']}},{{$analyticsByCity['18']['1']}},
                {{$analyticsByCity['22']['1']}},{{$analyticsByCity['27']['1']}},{{$analyticsByCity['29']['1']}},{{$analyticsByCity['30']['1']}},
                {{$analyticsByCity['0']['1'] + $analyticsByCity['1']['1'] + $analyticsByCity['2']['1'] + $analyticsByCity['3']['1']+ $analyticsByCity['4']['1'] + 
                $analyticsByCity['5']['1'] + $analyticsByCity['6']['1'] + $analyticsByCity['8']['1'] + $analyticsByCity['10']['1'] + $analyticsByCity['11']['1'] + 
                $analyticsByCity['12']['1'] +  $analyticsByCity['14']['1'] + $analyticsByCity['15']['1'] + $analyticsByCity['16']['1'] +
                $analyticsByCity['17']['1'] + $analyticsByCity['19']['1'] + $analyticsByCity['20']['1'] + $analyticsByCity['21']['1'] + $analyticsByCity['23']['1'] + 
                $analyticsByCity['24']['1'] + $analyticsByCity['25']['1'] + $analyticsByCity['26']['1'] + $analyticsByCity['28']['1'] + $analyticsByCity['31']['1'] + 
                $analyticsByCity['32']['1'] }}],
                backgroundColor: '#62a9c9',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
            }]
        },
        options: {
            maintainAspectRatio: false,
            responsive: true,
            legend: {
                display: false,
            },
            title: {
                display: true,
                text: 'Weekly New Membership Renewals by City'
            },
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true
                    }
                }]
            }
        }
    });
</script>

<script>
    var ctx = document.getElementById('monthlycitybarchart').getContext('2d');
    var monthlycitybarchart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Faisalabad','Gujranwala','Islamabad','Lahore', 'Multan','Rawalpindi', 'Sargodha', 'Sheikhupura','Other Cities'],
            datasets: [{
                label: 'Visitors Data',
                data: [{{$analyticsByCityByMonth['8']['1']}},{{$analyticsByCityByMonth['11']['1']}},{{$analyticsByCityByMonth['16']['1']}},{{$analyticsByCityByMonth['23']['1']}},
                {{$analyticsByCityByMonth['29']['1']}},{{$analyticsByCityByMonth['36']['1']}},{{$analyticsByCityByMonth['39']['1']}},{{$analyticsByCityByMonth['40']['1']}},
                {{$analyticsByCityByMonth['0']['1'] + $analyticsByCityByMonth['1']['1'] + $analyticsByCityByMonth['2']['1'] + $analyticsByCityByMonth['3']['1']+ $analyticsByCityByMonth['4']['1'] + 
                $analyticsByCityByMonth['5']['1'] + $analyticsByCityByMonth['6']['1'] + $analyticsByCityByMonth['7']['1'] + $analyticsByCityByMonth['9']['1'] + $analyticsByCityByMonth['10']['1'] + 
                $analyticsByCityByMonth['12']['1'] + $analyticsByCityByMonth['13']['1'] +  $analyticsByCityByMonth['14']['1'] + $analyticsByCityByMonth['15']['1'] + $analyticsByCityByMonth['17']['1'] +
                $analyticsByCityByMonth['18']['1'] + $analyticsByCityByMonth['19']['1'] + $analyticsByCityByMonth['20']['1'] + $analyticsByCityByMonth['21']['1'] + $analyticsByCityByMonth['22']['1'] + 
                $analyticsByCityByMonth['24']['1'] + $analyticsByCityByMonth['25']['1'] + $analyticsByCityByMonth['26']['1'] + $analyticsByCityByMonth['27']['1'] + $analyticsByCityByMonth['28']['1'] + 
                $analyticsByCityByMonth['30']['1'] + $analyticsByCityByMonth['31']['1'] + $analyticsByCityByMonth['32']['1'] + $analyticsByCityByMonth['33']['1'] + $analyticsByCityByMonth['34']['1'] + 
                $analyticsByCityByMonth['43']['1']}}],
                backgroundColor: '#62a9c9',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
            }]
        },
        options: {
            maintainAspectRatio: false,
            responsive: true,
            legend: {
                display: false,
            },
            title: {
                display: true,
                text: 'Monthly New Membership Renewals by City'
            },
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true
                    }
                }]
            }
        }
    });
</script>

  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-MEJMNHHFKH');
  </script>