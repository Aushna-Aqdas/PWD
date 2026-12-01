<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.0.0/jquery.min.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.0.0/jspdf.umd.min.js"></script>
{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.9/jspdf.plugin.autotable.min.js"></script> --}}
<link type="text/css" href="{{ asset('admin/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
<link type="text/css" href="{{ asset('admin/bootstrap/css/bootstrap-responsive.min.css') }}" rel="stylesheet">
<link type="text/css" href="{{ asset('admin/css/theme.css') }}" rel="stylesheet">
<link type="text/css" href="{{ asset('admin/images/icons/css/font-awesome.css') }}" rel="stylesheet">
<link type="text/css" href="{{ asset('http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600') }}" rel='stylesheet'>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">




{{-- script for sidebar --}}
<script src="../../plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- ChartJS -->
<script src="../../plugins/chart.js/Chart.min.js"></script>
<!-- AdminLTE App -->
<script src="../../dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="../../dist/js/demo.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet" />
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

<style>
    .today {
        margin-top: 1%;
        font-size: 25px;
        font-weight: bold;
    }

    .required:after {
        content: "*";
        color: red;
    }

    .inlinetexts {
        font-size: 20px;
        font-weight: bold;
        margin-left: 20%;
        display: inline-block;
    }

    .container {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .inline-texts {
        font-size: 20px;
        font-weight: bold;
    }

    .inline-texts span {
        margin-right: 20px;
    }

    @media screen and (max-width: 768px) {
        .inline-texts {
            font-size: 16px;
        }

        .bullet {
            font-size: 30px !important;
        }
    }

    .dx-list-item {

        width: auto;
        min-width: 0;
    }

    .modal {
        max-height: 350px;
    }

    .modal a.close-modal {
        top: 10.5px !important;
        right: 10px !important;
    }

    .dropbtn {
        color: black;
        font-size: 20px;
        border: none;
        font-weight: bold;
        padding: 10px;
        border: 2px solid black;
    }

    .dropdown {
        position: relative;
        display: inline-block;
    }

    .dropdown-content {
        display: none;
        position: absolute;
        background-color: #f1f1f1;
        min-width: 160px;
        box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
        z-index: 1;
    }

    .dropdown-content a {
        color: black;
        padding: 12px 16px;
        text-decoration: none;
        display: block;
        font-size: 12px;
    }

    .active {
        display: block !important;
    }

    .custom-button-style {
        background: green;
        font-size: 12px;
        color: white;
        text-align: center;
    }

    .dx-button-has-text .dx-button-content {
        padding: 10px;
    }

    .custom-button-style .dx-icon {
        font-size: 12px;
        color: white;
        text-align: center;
    }

    .custom-button-style:hover {
        background-color: green;
    }

    #download-pdf {
        background-color: #4caf50;
        border-radius: 5px;
        float: right;
        margin-bottom: 5px;
        color: white;
    }

    .display {
        display: none;
    }

    table thead th {
        padding: 5px !important;
    }

    .table td {
        padding: 5px !important;
    }
</style>
<style>
    .signature {
        display: inline-block;
        /* Set display to inline-block */
        font-family: Arial, sans-serif;
        margin-top: 30px !important;
        padding-left: 10px;
        padding-right: 10px;
    }

    .signature p {
        display: inline;
        font-size: 18px;
        margin-bottom: 5px;
        font-weight: bold;
    }

    .signature .line {
        width: 150px;
        border-bottom: 1px solid #000;
        display: inline-block;
        vertical-align: middle;
    }

    #price {
        height: 30px !important;
        width: 120px !important;
    }
</style>
<style>
    .blinking-flag {
        animation: blink 1s step-start 0s infinite;
    }

    @keyframes blink {
        50% {
            opacity: 0;
        }
    }
</style>
<?php
$i = 1;
?>
<div class="container-fluid" id="content">
    <div class="row" style="margin:0;padding:0;">
        <div class="col-md-12" style="margin-top:20px;">

            <div class="card" style="margin-bottom:100px;">

                <div class="card-header text-center">
                    <div class="row">
                        <div class="col-md-1">
                            <a href="/ddbmdashboard" style="color:white;"><button class="btn btn-success ml-3" id="back">Back</button></a>

                        </div>
                        <div class="col-md-1"></div>
                        <div class="col-md-8">
                            <h1 class="card-title" style="font-weight: bold;text-align:center;font-size:25px;color:#588739;">
                                <u>COMMITTEE SELECTION APPLICATIONS</u>

                            </h1>
                        </div>
                        <div class="col-md-2"></div>
                    </div>

                </div>
                <!-- /.card-header -->
                <div class="row mt-3">
                    <div class="col-md-3"></div>
                    <div class="col-md-4">

                        <button class="btn btn-success" id="download-pdf" style="margin-right: 40px !important">Print Button</button>

                    </div>
                    <div class="col-md-5"></div>
                </div>
                <form method="POST" action="/savemeeting" id="form" enctype="multipart/form-data">
                    @csrf
                    <div class="row p-3">
                        <div class="col-md-4">
                            <div class="form-group">
                                <div class="form-group">
                                    <strong><label for="dairyno" class="required">Diary Number</label></strong>
                                    <input type="text" class="form-control" id="dairyno" name="dairyno">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <div class="form-group">
                                    <strong><label for="meeting_date" class="required">Meeting Date</label></strong>
                                    <input type="date" class="form-control" id="meeting_date" name="meeting_date">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <div class="form-group">
                                    <strong><label for="cmeetingdetail">Any Meeting Remarks</label></strong>
                                    <input type="text" class="form-control" id="cmeetingdetail" name="cmeetingdetail" placeholder="">

                                </div>
                            </div>
                        </div>


                    </div>
                    <input type="hidden" name="ids[]" id="ids">
                    <input type="hidden" name="amount[]" id="amount">
                    <input type="hidden" name="verify[]" id="verify">
                    <div class="row pl-3 pr-3">
                        <div class="col-md-4">
                            <label for="meeting" id="meetingattach" class="required"> <b>Attach Minutes of Meeting</b><span style="color:red;">(Maximum file size: 2MB)</span></label>
                        </div>
                        <div class="col-md-6">
                            <input type="file" id="meeting_minutes" name="meeting_minutes" accept=".png,.jpg,.jpeg,.pdf" onchange="validateFile(event, 'meeting_minutes')">
                        </div>
                    </div>
                    {{-- <div class="row pl-3 pr-3 pt-3"> --}}
                    {{-- <div class="col-md-6">
                            <div class="form-group">
                                <div class="form-group">
                                    <strong><label for="cmeetingdetail">Any Meeting Remarks</label></strong>
                                    <input type="text" class="form-control" id="cmeetingdetail" name="cmeetingdetail"
                                        placeholder="">

                                </div>
                            </div>
                        </div> --}}
                    {{-- </div> --}}
                    {{-- Funds --}}
                    @foreach($funds as $edu)
                    <div class="row">
                        <div class="col-md-6">
                            <strong><label class="pl-3 pr-3" id="allocated"><u>Balance Available:</u></label></strong>
                        </div>
                        <div class="col-md-6">
                            <strong><label class="pr-3" id="balance"><u>Balance After Committee Recomendation:</u></label></strong>
                        </div>

                    </div>

                    <div class="row pl-3 pr-3" id="educationallo">
                        <div class="col-md-6" style="background:#fcdb79;padding:10px;">
                            <div class="row">
                                <div class="col">
                                    <div class="form-group" style="display: block;">
                                        <div class="form-group">
                                            <strong><label for="cmeetingdetail">Education</label></strong>
                                            
                                            <input type="text" readonly id="" name="" placeholder="" class="form-control " value="{{number_format($edu->mineducation)}}">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col">
                                    <div class="form-group" style="display: block;">
                                        <div class="form-group">
                                            <strong><label for="cmeetingdetail">Disable/Needy</label></strong>
                                        
                                            <input type="text" readonly id="" name="" placeholder="" class="form-control " value="{{number_format($edu->minoutrightpwd)}}">
                                            
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group" style="display: block;">
                                        <div class="form-group">
                                            <strong><label for="cmeetingdetail">Marriage</label></strong>
                                            
                                            <input type="text" readonly id="" name="" placeholder="" class="form-control " value="{{number_format($edu->minmarriage)}}">
                                            
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group" style="display: block;">
                                        <div class="form-group">
                                            <strong><label for="cmeetingdetail">Medical</label></strong>
                                            <input type="text" readonly id="" name="" placeholder="" class="form-control " value="{{number_format($edu->minmedical)}}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6" style="background:#ae6ab3;padding:10px;">
                            <div class="row">
                                <div class="col">
                                    <div class="form-group" style="display: block;">
                                        <div class="form-group">
                                            <strong><label for="cmeetingdetail">Education</label></strong>
                                            @if(empty($edu->committeeeducation))
                                            <input type="number" readonly id="alloeducation" name="mineducation" placeholder="" class="form-control " value="{{$edu->mineducation}}" style="padding:0;">
                                            @else
                                            <input type="number" readonly id="alloeducation" name="mineducation" placeholder="" class="form-control " value="{{$edu->committeeeducation}}" style="padding:0;">
                                            @endif
                                            
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col">
                                    <div class="form-group" style="display: block;">
                                        <div class="form-group">
                                            <strong><label for="cmeetingdetail">Disable/Needy</label></strong>
                                            @if(empty($edu->committeeoutrightpwd))
                                            <input type="number" readonly id="allodisable" name="minoutrightpwd" placeholder="" class="form-control " value="{{$edu->minoutrightpwd}}">
                                            @else
                                            <input type="number" readonly id="allodisable" name="minoutrightpwd" placeholder="" class="form-control " value="{{$edu->committeeoutrightpwd}}">
                                            @endif
                                            
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group" style="display: block;">
                                        <div class="form-group">
                                            <strong><label for="cmeetingdetail">Marriage</label></strong>
                                            {{-- <input type="number" readonly  id="" name="" placeholder="" class="form-control "> --}}
                                            @if(empty($edu->committeemarriage))
                                            <input type="number" readonly id="allomarriage" name="minmarriage" placeholder="" class="form-control " value="{{$edu->minmarriage}}" style="padding:0;">
                                            @else
                                            <input type="number" readonly id="allomarriage" name="minmarriage" placeholder="" class="form-control " value="{{$edu->committeemarriage}}" style="padding:0;">

                                            @endif
                                            
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group" style="display: block;">
                                        <div class="form-group">
                                            <strong><label for="cmeetingdetail">Medical</label></strong>
                                            {{-- <input type="number" readonly  id="" name="medical[]" placeholder="" class="form-control "> --}}
                                            @if(empty($edu->committeemedical))
                                            <input type="number" readonly id="allomedical" name="minmedical" placeholder="" class="form-control " value="{{$edu->minmedical}}">
                                            @else
                                            <input type="number" readonly id="allomedical" name="minmedical" placeholder="" class="form-control " value="{{$edu->committeemedical}}">

                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    {{-- fund end --}}
                    <table class="table text-center " id="table">
                        <thead class="bg-success text-white">
                            <tr>
                                <th width="10">#</th>
                                <th scope="col">NAME</th>
                                <th scope="col">CNIC</th>
                                <th scope="col">CATEGORY</th>
                                <th scope="col">APPLICATION DATE</th>
                                <th scope="col">PMT Score</th>
                                <th scope="col">COMMITTEE APPROVAL</th>
                                <th scope="col">AMOUNT</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ddentries as $regform)
                            <tr>
                                <th>{{$i}}</th>
                                <td>{{$regform->applicantname}}</td>
                                <td style="background-color: {{ $regform->comacceptDecision == 'yes' ? 'red' : 'transparent' }};">
                                    <a href="{{ route('dddetail', ['id' => $regform->id]) }}">
                                        {{ $regform->cnic }}
                                    </a>
                                    @if ($regform->priority == 1)
                                        <i class="fas fa-flag blinking-flag" style="margin-left: 10px; color: red;"></i>
                                    @endif
                                </td>
                                
                                
                                <td><?php
                                    $cat = DB::connection('mysql5')->select("SELECT cname from category_id where id = '$regform->category'");
                                    if (!empty($cat)) {
                                        echo $cat[0]->cname;
                                    }
                                    ?></td>
                                <td>{{$regform->reg_date}}</td>
                                <td>{{$regform->pmtcode}}</td>
                                <td>
                                    <select name="comverify[{{$regform->id}}]" id="status" class="status" style="padding:5px;border-radius:5px;">
                                        <option value="">Action</option>
                                        <option value="Yes">Accept</option>
                                        <option value="No">Reject</option>
                                        <option value="Pending">Pending</option>
                                        <!--   <option value="Admin">Admin committee</option> -->
                                    </select>
                                </td>


                                <td style="width:120px;"><input type="hidden" name="id[]" value={{$regform->id}} class="id">

                                    <input onchange="amountChanged(this.value, {{$regform->category}},{{$regform->cnic}})" type="number" id="price" name="amount[{{$regform->id}}]" placeholder="" class="form-control amountInput other-input" disabled>
                                </td>

                                <?php $i++; ?>

                            </tr>
                            <tr>
                                @endforeach
                        </tbody>
                    </table>
                    <div style="padding: 10px;">
                        Total Amount: <span id="totalAmount" name="totalamount">0.00</span>
                        <input type="hidden" id="totalAmountInput" name="totalamount">
                    </div>

                    <input type="hidden" name="verified" id="verified">
                </form>
                <div class="row mx-auto mt-2">
                    <input type="submit" class="btn btn-primary" style=" margin-bottom:20px;" id="submit">
                </div>
                <div class="row">

                    <div class="col-md-12" style="display: flex;justify-content:space-between;">
                        <div class="signature">
                            <p>Chairman Baitulmaal Committee:</p>
                            <div class="line"></div>
                        </div>
                        <div class="signature">
                            <p>Secratory Baitulmaal Committee:</p>
                            <div class="line"></div>
                        </div>
                    </div>


                </div>
                <br>
                <br>

                <table id="myTable" class="table table-bordered red-border text-center" style="border-color: black;">

                    <thead>

                        <tr style="background-color:#4caf50;color:white;">
                            <th colspan="3">Following members attended the meeting</th>
                        </tr>
                        <tr style="background-color:#4caf50;color:white;">

                            <th style="text-align:center;width:50px;"><strong>Sr.No</strong></th>
                            <th><strong style="margin-top:0%">Member Name</strong></th>
                            <th><strong style="margin-top:0%">Member Signature</strong></th>
                        </tr>

                        <tr>
                            <td style="text-align: left;">1</td>
                            <td></td>
                            <td></td>
                        </tr>

                        <tr>
                            <td style="text-align: left;">2</td>
                            <td></td>
                            <td></td>
                        </tr>

                        <tr>
                            <td style="text-align: left;">3</td>
                            <td></td>
                            <td></td>
                        </tr>

                        <tr>
                            <td style="text-align: left;">4</td>
                            <td></td>
                            <td></td>
                        </tr>

                        <tr>
                            <td style="text-align: left;">5</td>
                            <td></td>
                            <td></td>
                        </tr>

                        <tr>
                            <td style="text-align: left;">6</td>
                            <td></td>
                            <td></td>
                        </tr>

                        <tr>
                            <td style="text-align: left;">7</td>
                            <td></td>
                            <td></td>
                        </tr>

                        <tr>
                            <td style="text-align: left;">8</td>
                            <td></td>
                            <td></td>
                        </tr>

                        <tr>
                            <td style="text-align: left;">9</td>
                            <td></td>
                            <td></td>
                        </tr>

                        <tr>
                            <td style="text-align: left;">10</td>
                            <td></td>
                            <td></td>
                        </tr>


                    </thead>

                    <tbody>

            </div>

            </tbody>
            </table>




            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>


</div>



</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<script type="text/javascript" src="js/bootstrap.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.css" />

<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script> -->
<script src="https://cdn3.devexpress.com/jslib/23.1.3/js/dx.all.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js">
</script>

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


<script>
    $('#submit').on('click', function(e) {

        e.preventDefault();
        var fileInput = document.getElementById('meeting_minutes');
        var fileSize = fileInput.files[0] ? fileInput.files[0].size : 0;


        if (fileSize > 2 * 1024 * 1024) {
            alert('File size must be 2MB or less. Please choose a smaller file.');
        } else {
            // Retrieve the values from the input fields
            var dairyno = $('#dairyno').val().trim();
            var meetingDate = $('#meeting_date').val().trim();
            var meetingminutes = $('#meeting_minutes').val().trim();

            // Check if any field is empty
            if (dairyno === '') {
                alert('Please fill diary no required field.');
            } else if (meetingDate === '') {
                alert('Please fill meeting date required field.');
            } else if (meetingminutes === '') {
                alert('Please upload minutes of meeting required field.');

            } else {
                // All fields are filled, proceed with form submission
                console.log('All fields are filled. Submitting form...');
                var dataToStore = [];

                $('#table tr').each(function() {
                    var rowId = $(this).find('.id').val();
                    var amount = $(this).find('.amountInput').val();
                    var isChecked = $(this).find('.checkInput').prop('checked');
                    var rowData = {
                        id: rowId,
                        amount: amount,
                        isChecked: isChecked
                    };
                    dataToStore.push(rowData);
                });

                let data = JSON.stringify(dataToStore);
                document.getElementById('verified').value = data;
                $('#form').submit();
            }
        }
    });
</script>
<script>
    document.getElementById('download-pdf').addEventListener('click', () => {
        const element = document.getElementById('content');
        document.getElementById('download-pdf').style.display = 'none';
        document.getElementById('submit').style.display = 'none';
        document.getElementById('meetingattach').style.display = 'none';
        document.getElementById('meeting_minutes').style.display = 'none';
        document.getElementById('back').style.display = 'none';
        document.getElementById('allocated').style.display = 'none';
        document.getElementById('educationallo').classList.add('display');
        document.getElementById('balance').style.display = 'none';

        const options = {
            margin: 0,
            filename: 'GFG.pdf',
            image: {
                type: 'jpeg',
                quality: 0.98
            },
            html2canvas: {
                scale: 1
            },
            jsPDF: {
                unit: 'in',
                format: 'a4',
                orientation: 'landscape'
            }
        };
        html2pdf().set(options).from(element).save();
        setTimeout(() => {
            document.getElementById('download-pdf').style.display = 'block';
            document.getElementById('submit').style.display = 'block';
            document.getElementById('meetingattach').style.display = 'block';
            document.getElementById('meeting_minutes').style.display = 'block';
            document.getElementById('back').style.display = 'inline-block';
            document.getElementById('allocated').style.display = 'block';
            document.getElementById('balance').style.display = 'block';
            document.getElementById('educationallo').classList.remove('display');



        }, 1000);

    });
</script>
<script>
    var array = [];
    var data = @json($ddentries);
    data.forEach(elem => {

        array[elem.cnic] = 0;
    })

    document.addEventListener('DOMContentLoaded', function() {
        var amountInputs = document.querySelectorAll('.amountInput');
        var totalAmountElement = document.getElementById('totalAmount');

        function updateTotal() {
            var total = 0;
            amountInputs.forEach(function(input) {
                total += parseFloat(input.value) || 0;
            });
            totalAmountElement.textContent = total;
            document.getElementById('totalAmountInput').value = total; // Update the hidden input field

        }
        amountInputs.forEach(function(input) {
            input.addEventListener('input', updateTotal);
        });
    });



    function amountChanged(amountValue, categoryValue, cnic) {

        if(categoryValue == 2 && amountValue >100000){
            alert("The entered amount cannot exceed 1 Lac for this category.");
            document.querySelector(`[name="amount[${cnic}]"]`).value = array[cnic] || 0;
            return;
        }
        // Your custom logic when the amount changes
        // console.log("Amount changed to:", amountValue);
        // console.log("Category value:", categoryValue);
        // console.log("cnic",cnic);
        console.log(categoryValue);


        if (categoryValue == 1) {
            let balancemedical;
            if (array[cnic] < (+amountValue)) {
                var medical = document.querySelector('#alloeducation').value;
                balancemedical = ((+amountValue) - array[cnic]);
                array[cnic] = (+amountValue);
                console.log(array[cnic], balancemedical, amountValue)
                console.log(+medical - (+balancemedical));
                document.querySelector('#alloeducation').value = +medical - (+balancemedical);
            } else if (array[cnic] > (+amountValue)) {
                var medical = document.querySelector('#alloeducation').value;
                balancemedical = array[cnic] - (+amountValue);
                console.log(balancemedical);
                array[cnic] = (+amountValue);
                console.log(array[cnic], balancemedical, amountValue)
                console.log(+medical + (+balancemedical));
                document.getElementById('alloeducation').value = +medical + (+balancemedical);

            } else {

            }
        }
        if (categoryValue == 2) {
            let balancemedical;
            if (array[cnic] < (+amountValue)) {
                var medical = document.querySelector('#allomarriage').value;
                balancemedical = ((+amountValue) - array[cnic]);
                array[cnic] = (+amountValue);
                console.log(array[cnic], balancemedical, amountValue)
                console.log(+medical - (+balancemedical));
                document.querySelector('#allomarriage').value = +medical - (+balancemedical);
            } else if (array[cnic] > (+amountValue)) {
                var medical = document.querySelector('#allomarriage').value;
                balancemedical = array[cnic] - (+amountValue);
                console.log(balancemedical);
                array[cnic] = (+amountValue);
                console.log(array[cnic], balancemedical, amountValue)
                console.log(+medical + (+balancemedical));
                document.getElementById('allomarriage').value = +medical + (+balancemedical);

            } else {

            }

        }
        if (categoryValue == 3) {

            let balancemedical;
            if (array[cnic] < (+amountValue)) {
                var medical = document.querySelector('#allomedical').value;
                balancemedical = ((+amountValue) - array[cnic]);
                console.log('previous value:', array[cnic], 'subtract value:', balancemedical, 'Entered amount', amountValue, 'remaining amount', medical)
                array[cnic] = (+amountValue);
                console.log(+medical - (+balancemedical));
                document.querySelector('#allomedical').value = +medical - (+balancemedical);
            } else if (array[cnic] > (+amountValue)) {
                var medical = document.querySelector('#allomedical').value;
                balancemedical = array[cnic] - (+amountValue);
                console.log(balancemedical);
                array[cnic] = (+amountValue);
                console.log(array[cnic], balancemedical, amountValue)
                console.log(+medical + (+balancemedical));
                document.getElementById('allomedical').value = +medical + (+balancemedical);

            } else {

            }

            //  balancemedical = +fundmedical - (+amountValue);

        }
        if (categoryValue == 4) {
            let balancemedical;
            if (array[cnic] < (+amountValue)) {
                var medical = document.querySelector('#allodisable').value;
                balancemedical = ((+amountValue) - array[cnic]);
                array[cnic] = (+amountValue);

                document.querySelector('#allodisable').value = +medical - (+balancemedical);
            } else if (array[cnic] > (+amountValue)) {
                var medical = document.querySelector('#allodisable').value;
                balancemedical = array[cnic] - (+amountValue);
                console.log(balancemedical);
                array[cnic] = (+amountValue);
                console.log(array[cnic], balancemedical, amountValue)
                console.log(+medical + (+balancemedical));
                document.getElementById('allodisable').value = +medical + (+balancemedical);

            } else {

            }
        }
        if (categoryValue == 8) {
            let balancemedical;
            if (array[cnic] < (+amountValue)) {
                var medical = document.querySelector('#allotransgender').value;
                balancemedical = ((+amountValue) - array[cnic]);
                array[cnic] = (+amountValue);
                console.log(array[cnic], balancemedical, amountValue)
                console.log(+medical - (+balancemedical));
                document.querySelector('#allotransgender').value = +medical - (+balancemedical);
            } else if (array[cnic] > (+amountValue)) {
                var medical = document.querySelector('#allotransgender').value;
                balancemedical = array[cnic] - (+amountValue);
                console.log(balancemedical);
                array[cnic] = (+amountValue);
                console.log(array[cnic], balancemedical, amountValue)
                console.log(+medical + (+balancemedical));
                document.getElementById('allotransgender').value = +medical + (+balancemedical);

            } else {

            }
        }
    }
</script>
<script>
    const statusSelects = document.querySelectorAll('.status');

    statusSelects.forEach(statusSelect => {
        statusSelect.addEventListener('change', function() {
            const selectedValue = this.value;
            const tableRow = this.closest('tr');
            const inputFields = tableRow.querySelectorAll('.other-input');

            if (selectedValue == 'Yes') {
                inputFields.forEach(inputField => inputField.disabled = false);
                tableRow.querySelector('#price').disabled = false;
            } else {

                inputFields.forEach(inputField => inputField.disabled = true);
                tableRow.querySelector('#price').disabled = true;
            }
        });
    });
</script>