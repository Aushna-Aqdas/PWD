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
        @section('content')

        <head>
            <meta charset="UTF-8" />
            <meta http-equiv="X-UA-Compatible" content="IE=edge" />
            <meta name="viewport" content="width=device-width, initial-scale=1.0" />
            <title>Deputy Director</title>


            <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

            <link href="https://netdna.bootstrapcdn.com/bootstrap/2.3.2/css/bootstrap.min.css" rel="">
            <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/css/datepicker.min.css" rel="stylesheet">


            <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
            <script src="https://netdna.bootstrapcdn.com/bootstrap/2.3.2/js/bootstrap.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/js/bootstrap-datepicker.min.js"></script>

            <!-- Google tag (gtag.js) -->
            <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
            <script>
                window.dataLayer = window.dataLayer || [];

                function gtag() {
                    dataLayer.push(arguments);
                }
                gtag('js', new Date());
                gtag('config', 'G-MEJMNHHFKH');
            </script>
        </head>
        <style>
            .footerlogo {
                text-align: center;
                height: 30px;
                width: 30px;
                margin: 20px;
            }


            .box {
                direction: rtl;
                display: flex;
                justify-content: center;
            }

            @media screen and (max-width: 2000px) {

                .contain {
                    width: 1000px;
                    margin-left: 60px;

                }
            }

            @media screen and (max-width: 500px) {

                .contain {
                    width: 400px;
                    margin-left: 0px;

                }

            }
        </style>

        <body>

            <div class="wizard">

                <div class="wizard-form">

                    <div class="alert alert-success alert-block" style="">
                        <button type="button" class="close" data-dismiss="alert"></button>

                    </div>

                    <div class="container">
                        <div class="" style="">
                            <div class="contain" style="margin-top:30px; margin-bottom:50px;">
                                <div class="card">
                                    <div class="card-header " style="background-color:#2d3748; text-align:center; ">
                                        <h2 class="text-success text-light">MONTHLY REPORT</h2>
                                    </div>


                                    <div class="card-body">

                                        <form class="form-register" id="form-register" action="/mformsave" {{-- method="get" enctype="multipart/form-data" --}} enctype="multipart/form-data" method="post">
                                            @csrf
                                            <div class="form-group">

                                                <div class="row">
                                                    <div class="col-md-6">
                                                        @foreach ($district_name as $district)
                                                        <b> District: </b>

                                                        {{ $district->na }}<br>
                                                        @endforeach

                                                        {{-- <label for="dab"><b> Select DAB/TAB:</b></label> --}}
                                                        {{-- <select name="dab" id="dab" style = "border: 1px solid black">
                                                              @foreach ($dab as $tab)
                                                                <option value="{{$tab->id}}"> {{$tab->name}}</option>

                                                        @endforeach
                                                        </select> --}}

                                                        <?php $null = null; ?>
                                                        <input type="hidden" name="dab" id="dab" value="{{ $dab }}" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <b> Select Month & Year:</b>
                                                        <input type="text" name="date" id="date" style="border:1px solid black" required>
                                                    </div>
                                                </div>

                                                <h4><b> District Complaints And Readressal Committes (DCRCs): </b></h4>
                                                <div class="row">
                                                    <div class="col-md-10">
                                                        <b>1. </b>Total No. of Complaints Filed to DCRC
                                                    </div>
                                                    <div class="col-md-1">

                                                        <input type="number" id="Complaints_Filed" name="Complaints_Filed" style="width:99px; border:1px solid black;" required>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-10"><b>2.</b> No. of Complaints Received </div>
                                                    <div class="col-md-1"><input type="number" id="Complaints_Received" name="Complaints_Received" style="width:99px; border:1px solid black;" required>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-10"><b>3.</b> Pending Complaints </div>
                                                    <div class="col-md-1"><input type="number" id="Pending_Complaints" name="Pending_Complaints" style="width:99px; border:1px solid black;" required>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-10"><b>4.</b> Complaints Referred to PCRDP</div>
                                                    <div class="col-md-1"><input type="number" id=" Referred_PCRDP " name="Referred_PCRDP" style="width:99px; border:1px solid black;" required>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-10"><b>5.</b> File Attachment (MOM) <span style="font-size:10px">(Attachemnt format png, jpeg, jpg)</span></div>

                                                    <div class="col-md-1">
                                                        <input type="file" id="momfile" name="momfile" placeholder="File" accept=".png,.jpeg,.jpg,.pdf" onchange="validateFile(event , 'momfile')" style="width:99px; border:1px solid black;" required>
                                                    </div>
                                                </div>

                                                <h4><b> District Monitoring Committes (DMCs): </b></h4>
                                                <div class="row">
                                                    <div class="col-md-10">
                                                        <b>1.</b> No. of Private Establishment Visited
                                                    </div>
                                                    <div class="col-md-1"><input type="number" id=" Establishment_Visited" name="Establishment_Visited" style="width:99px; border:1px solid black;" required></div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-10"><b>2.</b> No. of PWDs Guided & Facilitated
                                                        for applying job in Private Establishment</div>
                                                    <div class="col-md-1"><input type="number" id="Applying_Job_Private" name="Applying_Job_Private" style="width:99px; border:1px solid black;" required>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-10"><b>3.</b> No. of PWDs who were placed in
                                                        Private Establishments </div>
                                                    <div class="col-md-1"><input type="number" id="Placed_Private" name="Placed_Private" style="width:99px; border:1px solid black;" required>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-10"><b>4.</b> Database of PWDs employed in
                                                        Private Sector maintained (Yes/No)</div>
                                                    <div class="col-md-1">
                                                        <select id="Employed_Sector" name="Employed_Sector" style="width:99px; border:1px solid black;" required>
                                                            <option value=""></option>
                                                            <option value="Yes">Yes</option>
                                                            <option value="No">No</option>
                                                        </select>
                                                        {{-- <input type="text" id="Employed_Sector "
                                                                name="Employed_Sector"
                                                                style="width:99px; border:1px solid black;" /> --}}
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-10"><b>5.</b> No. of meetings held with Chamber
                                                        of Commerce & Industries</div>
                                                    <div class="col-md-1"><input type="number" id="Meetings" name="Meetings" style="width:99px; border:1px solid black;" required>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-10"><b>6. </b>Total Funds Collected / Deposited
                                                    </div>
                                                    <div class="col-md-1"><input type="number" id="Funds" name="Funds" style="width:99px; border:1px solid black;" required>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-10"><b>7. </b>How many Disability Certificate of
                                                        PWDs employed in Private Establishment verified?</div>
                                                    <div class="col-md-1"><input type="number" id="Disability_Certificate" name="Disability_Certificate" style="width:99px; border:1px solid black;" required>
                                                    </div>
                                                </div>


                                                <h4><b> District Facilitaion Cells (DFC): </b></h4>
                                                <div class="row">
                                                    <div class="col-md-10">
                                                        <b>1. </b>District Facilitation Cells established (Yes/No)
                                                    </div>
                                                    <div class="col-md-1">
                                                        <select id="DFC" name="DFC" style="width:99px; border:2px solid black;" required>
                                                            <option value=""></option>
                                                            <option value="Yes">Yes</option>
                                                            <option value="No">No</option>
                                                        </select>
                                                        {{-- <input type="text" id="DFC"
                                                                name="DFC"
                                                                style="width:99px; border:1px solid black;" /> --}}
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-10"><b>2.</b> Number of PWDs guided and
                                                        facilitated for applying job in public and private sector</div>
                                                    <div class="col-md-1"><input type="number" id="Applying_Job" name="Applying_Job" style="width:99px; border:1px solid black;" required>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-10"><b>3.</b> Number of PWDs who were given
                                                        information of available vacancies/job advertisements against 3%
                                                        quota</div>
                                                    <div class="col-md-1"><input type="number" id="Vacancies " name="Vacancies" style="width:99px; border:1px solid black;" required>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-10"><b>4.</b> Number of PWDs who were provided
                                                        regular employment in the district</div>
                                                    <div class="col-md-1"><input type="number" id="Regular_Employment" name="Regular_Employment" style="width:99px; border:1px solid black;" required>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-10"><b>5.</b> Number of private establishment
                                                        visited in coordination with DMCs</div>
                                                    <div class="col-md-1"><input type="number" id="Visited_DMC" name="Visited_DMC" style="width:99px; border:1px solid black;" required>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-10"><b>6.</b> Number of PWDs placed for job in
                                                        private establishment</div>
                                                    <div class="col-md-1"><input type="number" id="Placed_job" name="Placed_job" style="width:99px; border:1px solid black;" required>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-10"><b>7.</b> Database of PWDs employed in
                                                        public or private sector maintained (Yes/No)</div>
                                                    <div class="col-md-1">
                                                        <select id="Database" name="Database" style="width:99px; border:1px solid black;" required>
                                                            <option value=""></option>
                                                            <option value="Yes">Yes</option>
                                                            <option value="No">No</option>
                                                        </select>
                                                        {{-- <input type="text" id="Database"
                                                                name="Database"
                                                                style="width:99px; border:1px solid black;" /> --}}
                                                    </div>
                                                </div>
                                                <input type="submit" class="btn btn-secondary" value="Submit" style="margin-left:44%; text-align:center; padding:5px; margin-top:20px;">
                                            </div>
                                    </div>
                                </div>
                                </form>
                            </div>

                            <script>
                                function validateFile(event, fileId) {
                                    const fileInput = document.getElementById(fileId);
                                    const file = fileInput.files[0];


                                    if (file) {
                                        const fileType = file.type;
                                        const validTypes = ['image/png', 'image/jpeg', 'image/jpg' , 'application/pdf'];
                                        if (!validTypes.includes(fileType)) {
                                            alert('Invalid file type. Only PDF , JPEG, JPG, and PNG are allowed.');
                                            event.preventDefault();
                                            fileInput.value = '';
                                            return false;
                                        }
                                    }

                                    return true;
                                }
                            </script>

                            <script type="text/javascript">
                                $(document).ready(function() {
                                    $('#example').dataTable({
                                        "columnDefs": [{
                                            type: "phoneNumber",
                                            targets: 0
                                        }]
                                    });
                                });

                                $("#date").datepicker({
                                    format: "mm-yyyy",
                                    startView: "months",
                                    minViewMode: "months"
                                });
                            </script>

                            <div class="box col-sm-12 pb-0px margin-bottom:0px" style="">
                                <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" />
                                <small style="margin-top: 15px"><b>A Project of Government of Punjab</b></small>
                                <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" />
                            </div>

                        </div>
        </body>
        <script>
            $(document).ready(() => {
                $(document.body).on("click", ".card[data-clickable=true]", (e) => {
                    var href = $(e.currentTarget).data("href");
                    window.location = href;
                });
            });
        </script>
        <script>
            $(document).ready(() => {
                $(document.body).on("click", ".card[data-clickable=true]", (e) => {
                    var href = $(e.currentTarget).data("href");
                    window.location = href;
                });
            });
        </script>

        <script>
            $(document).ready(() => {
                $(document.body).on("click", ".card[data-clickable=true]", (e) => {
                    var href = $(e.currentTarget).data("href");
                    window.location = href;
                });
            });
            jQuery(document).ready(function(e) {
                function t(t) {
                    e(t).bind("click", function(t) {
                        t.preventDefault();
                        e(this).parent().fadeOut()
                    })
                }
                e(".dropdown-toggle").click(function() {
                    var t = e(this).parents(".button-dropdown").children(".dropdown-menu").is(":hidden");
                    e(".button-dropdown .dropdown-menu").hide();
                    e(".button-dropdown .dropdown-toggle").removeClass("active");
                    if (t) {
                        e(this).parents(".button-dropdown").children(".dropdown-menu").toggle().parents(
                            ".button-dropdown").children(".dropdown-toggle").addClass("active")
                    }
                });
                e(document).bind("click", function(t) {
                    var n = e(t.target);
                    if (!n.parents().hasClass("button-dropdown")) e(".button-dropdown .dropdown-menu").hide();
                });
                e(document).bind("click", function(t) {
                    var n = e(t.target);
                    if (!n.parents().hasClass("button-dropdown")) e(".button-dropdown .dropdown-toggle")
                        .removeClass("active");
                })
            });
        </script>
        @endsection
</x-app-layout>