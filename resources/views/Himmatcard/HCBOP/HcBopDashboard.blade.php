@extends('frontside.layouts.app')
@section('style')
<style>
    
    @media only screen and (max-width : 700px) {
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

            align-items: center;
        }
    }

    .col-md-3 {
        padding-left: 0px !important;
    }

    .margin-left {
        margin-left: 17.8%;
    }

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
        width: 100%;
        height: 50%;
    }

    .card-img-top {
        width: 100%;
        height: 15vw;
        object-fit: cover;
    }

    .custom-card {

        width: 70%;
        height: 40%;
        border-radius: 10%;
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

    #logo {
        display: none !important;
    }

    .margin-left-badge {
        margin-left: 3.5rem !important;

    }


    .intellect .tooltiptext {
        visibility: hidden;
        width: 180px;
        background-color: black;
        color: #fff;
        text-align: center;
        border-radius: 6px;
        padding: 5px 0;

        /* Position the tooltip */
        position: absolute;
        z-index: 1;
    }

    .intellect:hover .tooltiptext {
        visibility: visible;
    }

    #Pieusers {
        width: 100%;
        height: 50%;
    }

    .info-box {
        height: 120px
    }

    .info-box-text {
        font: 12px;
        margin-bottom: 0;
        /* Remove space between lines */
    }

    .info-box {
        box-shadow: 0 0 1px rgba(0, 0, 0, 0.125), 0 1px 3px rgba(0, 0, 0, 0.2);
        border-radius: 0.25rem;
        background-color: #fff;
        display: -ms-flexbox;
        display: flex;
        margin-bottom: 1rem;
        min-height: 80px;
        padding: .5rem;
        position: relative;
        width: 100%;
    }

    .info-box .progress {
        background-color: rgba(0, 0, 0, 0.125);
        height: 2px;
        margin: 5px 0;
    }

    .info-box .progress .progress-bar {
        background-color: #fff;
    }

    .info-box .info-box-icon {
        border-radius: 0.25rem;
        -ms-flex-align: center;
        align-items: center;
        display: -ms-flexbox;
        display: flex;
        font-size: 1.875rem;
        -ms-flex-pack: center;
        justify-content: center;
        text-align: center;
        width: 70px;
    }

    .info-box .info-box-icon>img {
        max-width: 100%;
    }

    .info-box .info-box-content {
        display: -ms-flexbox;
        display: flex;
        -ms-flex-direction: column;
        flex-direction: column;
        -ms-flex-pack: center;
        justify-content: center;
        line-height: 1.8;
        -ms-flex: 1;
        flex: 1;
        padding: 0 10px;
        overflow: hidden;
    }

    .info-box .info-box-number {
        display: block;
        margin-top: .25rem;
        font-weight: 400;
    }

    .info-box .progress-description,
    .info-box .info-box-text {
        display: block;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .info-box .info-box .bg-primary,
    .info-box .info-box .bg-gradient-primary {
        color: #fff;
    }

    .info-box .info-box .bg-primary .progress-bar,
    .info-box .info-box .bg-gradient-primary .progress-bar {
        background-color: #fff;
    }

    .info-box .info-box .bg-secondary,
    .info-box .info-box .bg-gradient-secondary {
        color: #fff;
    }

    .info-box .info-box .bg-secondary .progress-bar,
    .info-box .info-box .bg-gradient-secondary .progress-bar {
        background-color: #fff;
    }

    .info-box .info-box .bg-success,
    .info-box .info-box .bg-gradient-success {
        color: #fff;
    }

    .info-box .info-box .bg-success .progress-bar,
    .info-box .info-box .bg-gradient-success .progress-bar {
        background-color: #fff;
    }

    .info-box .info-box .bg-info,
    .info-box .info-box .bg-gradient-info {
        color: #fff;
    }

    .info-box .info-box .bg-info .progress-bar,
    .info-box .info-box .bg-gradient-info .progress-bar {
        background-color: #fff;
    }

    .info-box .info-box .bg-warning,
    .info-box .info-box .bg-gradient-warning {
        color: #1f2d3d;
    }

    .info-box .info-box .bg-warning .progress-bar,
    .info-box .info-box .bg-gradient-warning .progress-bar {
        background-color: #1f2d3d;
    }

    .info-box .info-box .bg-danger,
    .info-box .info-box .bg-gradient-danger {
        color: #fff;
    }

    .info-box .info-box .bg-danger .progress-bar,
    .info-box .info-box .bg-gradient-danger .progress-bar {
        background-color: #fff;
    }

    .info-box .info-box .bg-light,
    .info-box .info-box .bg-gradient-light {
        color: #1f2d3d;
    }

    .info-box .info-box .bg-light .progress-bar,
    .info-box .info-box .bg-gradient-light .progress-bar {
        background-color: #1f2d3d;
    }

    .info-box .info-box .bg-dark,
    .info-box .info-box .bg-gradient-dark {
        color: #fff;
    }

    .info-box .info-box .bg-dark .progress-bar,
    .info-box .info-box .bg-gradient-dark .progress-bar {
        background-color: #fff;
    }

    .info-box .info-box-more {
        display: block;
    }

    .info-box .progress-description {
        margin: 0;
    }
</style>
<style>
    .processing {
        display: none;
        margin-left: 10px;
    }

    .processing.active {
        display: inline-block;
    }

    .loader {
        border: 4px solid #f3f3f3;
        border-radius: 50%;
        border-top: 4px solid #3498db;
        width: 14px;
        height: 14px;
        animation: spin 1s linear infinite;
        display: inline-block;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    #bopStatMainLoader,
    #bopStatLineChartLoader,
    #bopStatBatchLoader,
    #loaderhc10 {
        border: 16px solid #f3f3f3;
        border-radius: 50%;
        border-top: 16px solid rgb(0, 145, 255);
        width: 120px;
        height: 120px;
        animation: spin 2s linear infinite;
        display: none;
        margin: auto;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    @media (min-width: 1024px) and (max-width: 1440px) {
        .container {
            margin-left: 177px;
        }

        #driveframehc {
            margin-right: 0px !important;
        }

        #hcBopStatsMain {
            margin-right: 0px !important;
        }

        #hcBopStatsMain3,
        #hcBopStatsMain2 {
            margin-right: 0px !important;
        }


    }

    @media (min-width: 768px) and (max-width: 1024px) {
        .container {
            margin-left: 132px;
        }

        #driveframehc {
            margin-right: 0px !important;
        }

        #hcBopStatsMain {
            margin-right: 0px !important;
        }

        #hcBopStatsMain3,
        #hcBopStatsMain2 {
            margin-right: 0px !important;
        }
    }


    @media (min-width: 656px) and (max-width: 768px) {
        .container {
            margin-left: 100px;
        }

        #driveframehc {
            margin-right: 0px !important;
        }

        #hcBopStatsMain {
            margin-right: 0px !important;
        }

        #hcBopStatsMain3,
        #hcBopStatsMain2 {
            margin-right: 0px !important;
        }
    }
    
    @media (max-width: 695px) {
        .container {
            margin-left: 0;

        }

        #driveframehc {
            margin-right: 0px !important;
        }

        #hcBopStatsMain {
            margin-right: 0px !important;
        }

        #hcBopStatsMain3,
        #hcBopStatsMain2 {
            margin-right: 0px !important;
        }
    }
</style>
@endsection

@section('content')

<body>
    @include('frontside.layouts.partials.hcBopSidebar')
    <div class="container">
        <div>
            <div id="loaderhc10"></div>
            <div class="card rounded-0 top mt-5" id="driveframehc"
                style="margin-right:-150px; border:1px solid black; box-shadow: 0px 0px 8px 0px rgba(0, 0, 0, 0.5); border-radius:10px; background: #ffffff9f; display:none;">
                <div class="card-body" style="padding: 2.5rem;">
                    <div class="row no-gutters mx-0">
                        <div class="col-md-2 col-lg-2 col-sm-2">
                        </div>
                        <div class="col-md-7 col-lg-7 col-sm-7">
                            <div class="">
                                <div class="card"
                                    style="border: 2px solid black; background-color: #f0f0f0; padding: 20px; border-radius: 10px;  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);">
                                    <h4 class="text-center"
                                        style="color: #333; font-family: Arial, sans-serif; text-transform: uppercase;">
                                        <b> Himmat Card Data Finalization from Field </b>
                                    </h4>
                                </div>

                                <h5 class="text-center mt-5 mb-5 text-uppercase" id="drivebox1totalhc"
                                    style="display: none;">
                                    Total <b>Short-listed</b> PWD`s
                                    <br>
                                    (<a style="#" id="drivebox1valuetotalhc">
                                    </a>)
                                </h5>
                            </div>
                        </div>
                        <div class="col-md-1 col-sm-1 col-lg-1"></div>
                        <div class="col-md-12 col-lg-2 col-sm-12 mt-4 ml-lg-0 ml-xl-0 ml-md-2 ml-sm-2 ml-xs-2">
                            <a href="/director/himmatcardverificationstats"
                                class="btn btn-primary">DAB/TAB Stats</a>
                        </div>
                        <div class="col-md-12 col-sm-12 col-lg-6 col-xl-3 p-2">

                            <div class="" id="sloaderhc"></div>
                            <div class="info-box" id="drivebox1hc" style="display: none;">
                                <span class="info-box-icon bg-success"><i class="fas fa-user"
                                        style="color: white;"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text"><strong>Total Assigned <br> PWD`s</strong></span>
                                    <div style="font-size: 16px; margin-top: -5px; font-weight:400;">
                                        <a style="#" id="drivebox1valuehc">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 col-sm-12 col-lg-6 col-xl-3 p-2">
                            <div class="" id="sloader1hc"></div>
                            <div class="info-box" id="drivebox2hc" style="display: none;">
                                <span class="info-box-icon bg-warning"><i class="fas fa-edit"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text"><strong>Total Verification <br>
                                            Done</strong></span>
                                    <div style="font-size: 16px; margin-top: -5px;  font-weight:400">
                                        <a style=" font-weight:400;" id="drivebox1value2hc">

                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 col-sm-12 col-lg-6 col-xl-3 p-2">
                            <div class="info-box" id="drivebox3hc" style="position:relative;display: none;">
                                <span class="info-box-icon bg-primary"><i class="fas fa-solid fa-square-check"
                                        style="color: white;"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">
                                        <strong>
                                            Verification Stats
                                        </strong>
                                    </span>
                                    <div style="font-size: 16px; margin-top: -5px;">
                                        <div class="row ml-1">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                                V :
                                                <a style="font-weight:400" id="ddtotal_pwdhc">
                                                </a>
                                            </div>
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                                N.V :
                                                <a style=" font-weight:400" id="ddapproved_pwdhc">
                                                </a>
                                            </div>
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                                I.P :
                                                <a style=" font-weight:400" id="ddrejected_pwdhc">
                                                </a>
                                            </div>
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                                N.F :
                                                <a style=" font-weight:400" id="ddpending_pwdhc">
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div style="">
                                <span style="font-size:13px;  font-weight:400">V:Verified, N.V:Not Verified, <br>
                                    I.P:In Progress, N.F:Not Found</span>
                            </div>
                        </div>
                        <div class="col-md-12 col-sm-12 col-lg-6 col-xl-3 p-2">

                            <div class="info-box" id="drivebox4hc" style="position:relative;display: none;">
                                <span class="info-box-icon bg-danger"><i class="fas fa-solid fa-certificate"
                                        style="color: white;"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text"><strong>Dead PWD`s<strong></span>
                                    <div style="font-size: 16px; margin-top: -5px;">
                                        <a style="font-weight:400" id="drivebox1value4hc">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div>

            <div class="card rounded-0 top mt-5" id="hcBopStatsMain" style="margin-right:-150px; border:1px solid black; box-shadow: 0px 0px 8px 0px rgba(0, 0, 0, 0.5); border-radius:10px; background: #ffffff9f;display:none">
                <div id="bopStatMainLoader"></div>
                <div class="card-body" id="pieBody" style="padding: 2.5rem;display:none">

                    <div class="row no-gutters mx-0" id="pieRow">
                        <div class="col-md-2 col-lg-2 col-sm-2">
                        </div>
                        <div class="col-md-7 col-lg-7 col-sm-7">
                            <div class="">
                                <div class="card" style="border: 2px solid black; background-color: #f0f0f0; padding: 20px; border-radius: 10px; 
                                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);">
                                    <h4 class="text-center" style="color: #333; font-family: Arial, sans-serif; text-transform: uppercase;">
                                        <b> Himmat Card BOP Stats </b>
                                    </h4>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-12 mt-4">
                            <h5 id="heading" style="text-align:left">PWD`s Account Status</h5>
                            <div>
                                <canvas id="PieChart1"></canvas>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12 mt-4"">
                            <h5 id=" heading" style="text-align:left">PWD`s Card Status</h5>
                            <div>
                                <canvas id="PieChart2"></canvas>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>


        <!--Bar Chart -->

        <div style="text-decoration: none; color:black">

            <div class="card rounded-0 top mt-5" id="hcBopStatsMain2" style="margin-right:-150px; border:1px solid black; box-shadow: 0px 0px 8px 0px rgba(0, 0, 0, 0.5); border-radius:10px; background: #ffffff9f;display:none">
                <div id="bopStatLineChartLoader"></div>
                <div class="card-body" id="chartBody" style="padding: 2.5rem;display:none">

                    <div class="row no-gutters mx-0" id="chartRow">
                        <div class="col-md-2 col-lg-2 col-sm-2">
                        </div>
                        <div class="col-md-7 col-lg-7 col-sm-7">
                            <div class="">
                                <div class="card" style="border: 2px solid black; background-color: #f0f0f0; padding: 20px; border-radius: 10px; 
                                        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);">

                                    <h4 class="text-center" style="color: #333; font-family: Arial, sans-serif; text-transform: uppercase;">
                                        <b> Himmat Card BOP Stats District Wise</b>
                                    </h4>


                                </div>
                            </div>
                        </div>
                        <div class="col-md-1 col-sm-1 col-lg-1"></div>


                        <div class="col-md-12 col-lg-2 col-sm-12 mt-4 ml-lg-0 ml-xl-0 ml-md-2 ml-sm-2 ml-xs-2">
                            <a href="/districtWiseAccountStats" target="_blank" class="btn btn-primary">Complete Stats</a>
                        </div>

                        <div class="col-md-12 col-lg-5 col-sm-12 mt-4">
                            <h5 class="text-center mb-2">Districts by Active accounts</h5>
                            <div>
                                <canvas id="barChart"></canvas>
                            </div>
                        </div>

                        <div class="col-md-1 mt-4"></div>

                        <div class="col-md-12 col-lg-5 col-sm-12 mt-4">

                            <h5 class="text-center mb-2">Districts by Card Generation</h5>

                            <div>
                                <canvas id="barChartCard"></canvas>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>


        <div style="text-decoration: none; color:black">

            <div class="card rounded-0 top mt-5" id="hcBopStatsMain3" style="margin-right:-150px; border:1px solid black; box-shadow: 0px 0px 8px 0px rgba(0, 0, 0, 0.5); border-radius:10px; background: #ffffff9f;display:none">
                <div id="bopStatBatchLoader"></div>
                <div class="card-body" id="BatchBody" style="padding: 2.5rem;display:none">

                    <div class="row no-gutters mx-0" id="chartRow">
                        <div class="col-md-2 col-lg-2 col-sm-2">
                        </div>
                        <div class="col-md-8 col-lg-8 col-sm-8">
                            <div class="">
                                <div class="card" style="border: 2px solid black; background-color: #f0f0f0; padding: 20px; border-radius: 10px; 
                                        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);">

                                    <h4 class="text-center" style="color: #333; font-family: Arial, sans-serif; text-transform: uppercase;">
                                        <b> Himmat Card BOP Batch Stats</b>
                                    </h4>


                                </div>
                            </div>
                            <div class="col-md-2 col-lg-2 col-sm-2"></div>
                        </div>


                        <div class="col-md-2"></div>
                        <div class="col-md-2"></div>


                        <div class="col-md-8 col-lg-8 col-sm-8 mt-4">
                            <h5 class="text-center mb-2">Batch Fund Distribution Statistics for PWDs.</h5>
                            <div>
                                <canvas id="batchChart"></canvas>
                            </div>
                        </div>


                        <div class="col-md-2"></div>



                    </div>
                </div>
            </div>
        </div>


    </div>

</body>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#loaderhc10').show();
        $.ajax({
            url: 'https://dpmis.punjab.gov.pk/api/pwd_hc',
            method: 'GET',
            success: function(response) {
                var total_eligible = response.total_eligible;
                var total_assigned = response.total_assigned;
                var Total = response.Total;
                var Verified = response.Verified;
                var Not_Verified = response.Not_Verified;
                var Not_Found = response.Not_Found;
                var In_Progress = response.In_Progress;
                var Died = response.Died;
                // Update the content
                $('#drivebox1valuetotalhc').text(new Intl.NumberFormat().format(total_eligible));
                $('#drivebox1valuehc').text(new Intl.NumberFormat().format(total_assigned));
                $('#drivebox1value2hc').text(new Intl.NumberFormat().format(Total));
                $('#ddtotal_pwdhc').text(new Intl.NumberFormat().format(Verified));
                $('#ddapproved_pwdhc').text(new Intl.NumberFormat().format(Not_Verified));
                $('#ddrejected_pwdhc').text(new Intl.NumberFormat().format(Not_Found));
                $('#ddpending_pwdhc').text(new Intl.NumberFormat().format(In_Progress));
                $('#drivebox1value4hc').text(new Intl.NumberFormat().format(Died));
                $('#loaderhc10').hide();
                $('#sloaderhc').hide();
                $('#sloader1hc').show();
                $('#driveframehc').show();
                $('#drivebox1totalhc').show();
                $('#drivebox1hc').show();
                $('#drivebox2hc').show();
                $('#drivebox3hc').show();
                $('#drivebox4hc').show();
                $('#piecards').show();





            },
            error: function(error) {
                $('#sloaderhc').hide();
                alert('Failed to fetch HC data');
            }
        });
    });
</script>

<script>
    $(document).ready(function() {

        $('#hcBopStatsMain').css('display', 'block');
        $('#bopStatMainLoader').show();
        $('#bopStatLineChartLoader').show();

        //$('#loaderhc10').show();
        $.ajax({
            url: '/accountStats',
            method: 'GET',
            success: function(response) {
                $('#bopStatMainLoader').hide();
                $('#pieBody').css('display', 'block');

                var accountStatus = response.accountStatus;
                var accountStatusLabels = accountStatus.map(item => {
                    var label = item.account_status;
                    var formattedLabel = label.charAt(0).toUpperCase() + label.slice(1).toLowerCase();
                    return formattedLabel;
                });

                var accountStatusCount = accountStatus.map(item => item.AccountStatus);

                var data = {
                    labels: accountStatusLabels,
                    datasets: [{
                        data: accountStatusCount,
                        backgroundColor: [
                            '#00BFB2',
                            '#FFC857',
                        ],
                        borderWidth: 1
                    }]
                };


                var pieCtx = document.getElementById("PieChart1").getContext("2d");


                var myPieChart = new Chart(pieCtx, {
                    type: "pie",
                    data: data,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        tooltips: {
                            bodyFontSize: 14,
                            callbacks: {
                                label: function(tooltipItem, data) {
                                    var dataset = data.datasets[tooltipItem.datasetIndex];
                                    var currentValue = dataset.data[tooltipItem.index];
                                    var label = data.labels[tooltipItem.index];
                                    return label + ': ' + currentValue.toLocaleString('en-US');

                                }
                            }
                        },
                        plugins: {
                            legend: {
                                position: 'left',
                                align: 'middle',
                                labels: {
                                    font: {
                                        size: 12
                                    },
                                    filter: function(legendItem, data) {
                                        var label = data.labels[legendItem.index];
                                        var count = data.datasets[0].data[legendItem.index];
                                        legendItem.text = label + ' (' + count.toLocaleString('en-US') + ')';
                                        return true;
                                    }
                                }
                            }
                        }
                    }
                });


                var card = response.cardStatus;
                var cardStatusLabels = card.map(item => {
                    var label = item.cardstatus;
                    var formattedLabel = label.charAt(0).toUpperCase() + label.slice(1).toLowerCase();
                    return formattedLabel;
                });

                var cardStatusCount = card.map(item => item.CardStatus);

                var data = {
                    labels: cardStatusLabels,
                    datasets: [{
                        data: cardStatusCount,
                        backgroundColor: [
                            '#52D1DC',
                            '#EF709D'
                        ],
                        borderWidth: 1
                    }]
                };


                var pieCtx = document.getElementById("PieChart2").getContext("2d");


                var myPieChart = new Chart(pieCtx, {
                    type: "pie",
                    data: data,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        tooltips: {
                            bodyFontSize: 14,
                            callbacks: {
                                label: function(tooltipItem, data) {
                                    var dataset = data.datasets[tooltipItem.datasetIndex];
                                    var currentValue = dataset.data[tooltipItem.index];
                                    var label = data.labels[tooltipItem.index];
                                    return label + ': ' + currentValue.toLocaleString('en-US');

                                }
                            }
                        },
                        plugins: {
                            legend: {
                                position: 'left',
                                align: 'middle',
                                labels: {
                                    font: {
                                        size: 12
                                    },
                                    filter: function(legendItem, data) {
                                        var label = data.labels[legendItem.index];
                                        var count = data.datasets[0].data[legendItem.index];
                                        legendItem.text = label + ' (' + count.toLocaleString('en-US') + ')';
                                        return true;
                                    }
                                }
                            }
                        }
                    }
                });

                $('#hcBopStatsMain2').css('display', 'block');
                $('#chartBody').css('display', 'block');
                showLineChart(response.accountStatusDistrictWise, response.cardStatusDistrictWise);
            }


        })
    })


    function showLineChart(districtWiseActive, districWiseGenerated) {

        const labels = districtWiseActive.map(d => d.name);
        const data = districtWiseActive.map(d => d.count);

        $('#bopStatLineChartLoader').hide();

        const ctx = document.getElementById('barChart').getContext('2d');
        const barChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Active Accounts',
                    data: data,
                    backgroundColor: [
                        'rgba(255, 99, 132 , 0.7)',
                        'rgba(255, 159, 64 , 0.7)',
                        'rgba(255, 205, 86 , 0.7)',
                        'rgba(75, 192, 192 , 0.7)',
                        'rgba(54, 162, 235,0.7)',
                        'rgba(153, 102, 255,0.7)',
                        'rgba(201, 203, 207,0.7)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132)',
                        'rgba(255, 159, 64)',
                        'rgba(255, 205, 86)',
                        'rgba(75, 192, 192)',
                        'rgba(54, 162, 235)',
                        'rgba(153, 102, 255)',
                        'rgba(201, 203, 207)'
                    ],


                    borderWidth: 1
                }]
            },
            options: {
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    label += context.parsed.y.toLocaleString();
                                }
                                return label;
                            }
                        }
                    }
                }
            }
        });


        const labels2 = districWiseGenerated.map(d => d.name);
        const data2 = districWiseGenerated.map(d => d.count);


        const ctx2 = document.getElementById('barChartCard').getContext('2d');
        const barChart2 = new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Cards Generated',
                    data: data,
                    backgroundColor: [
                        'rgba(255, 87, 34, 0.7)',
                        'rgba(63, 81, 181, 0.7)',
                        'rgba(0, 188, 212, 0.7)',
                        'rgba(139, 195, 74, 0.7)',
                        'rgba(233, 30, 99, 0.7)'
                    ],

                    borderColor: [
                        'rgb(255, 87, 34)',
                        'rgb(63, 81, 181)',
                        'rgb(0, 188, 212)',
                        'rgb(139, 195, 74)',
                        'rgb(233, 30, 99)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    label += context.parsed.y.toLocaleString();
                                }
                                return label;
                            }
                        }
                    }
                }
            }
        });


    }
</script>


<script>
    $('document').ready(function() {


        $('#hcBopStatsMain3').css('display', 'block');
        $('#bopStatBatchLoader').show();


        $.ajax({
            url: '/accountStats',
            method: 'GET',
            success: function(response) {
                $('#bopStatBatchLoader').hide();
                $('#BatchBody').css('display', 'block');

                const batch = response.batch;

                const labels = batch.map(d => d.batch_no);
                const data = batch.map(d => d.BatchCount);

                const ctx = document.getElementById('batchChart').getContext('2d');
                const lineChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Number of PWD`s',
                            data: data,
                            borderColor: 'rgb(75, 192, 192)',
                            fill: false,
                            tension: 0.1
                        }]
                    },
                });
            }
        })
    })
</script>
@endsection