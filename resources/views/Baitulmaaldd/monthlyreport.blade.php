<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Table</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
</head>
<style>
    .table th{
        text-align: center;
        font-size: 12px;
    }
    .table td{
        font-size: 12px;
        text-align: center;
    }
    
</style>
<body>
    <div class="container-fluid mt-4">
        <button class="btn btn-success" id="download-pdf" style="margin-right: 40px !important;float: right;">Export pdf</button>

        <h4 style="text-align: center; text-decoration: underline;">
            PROGRESS REPORT OF DISTRICT BAIT-UL-MAAL, COMMITTEE FOR THE MONTH OF DEC 2023 to SEP 2024
        </h4>
        <table id="content" class="table table-bordered table-striped" style="margin-top:20px;">
            @foreach($regform as $data)
            <thead>
                <tr>
                    <th rowspan="3">Sr#</th>
                    <th rowspan="3">Name of Head</th>
                    <th colspan="6">Income Side</th>
                    <th colspan="7" style="">Expenditure</th>
                </tr>
                <tr>
                    <th rowspan="2">Available</th>
                    <th>Balance</th>
                    <th rowspan="2">Committee Date</th>
                    <th rowspan="2">Committee Minutes</th>
                    <th rowspan="2">Total Amount</th>
                    <th rowspan="2">Disbursement up to last month since july,2024</th>
                    <th rowspan="2">Disbursement during the month</th>
                    <th rowspan="2">Total Disbursement</th>
                    <th rowspan="2">No of beneficiary since july,2024</th>
                    <th rowspan="2">No of beneficiaries during the month</th>
                    <th rowspan="2">Total beneficiaries</th>
                    <th rowspan="2">Balance</th>
                </tr>
               
            </thead>
            <tbody>
                       <tr>
                        <td>1</td>
                        <td>NGO GRANT</td>
                        <td>{{ $data->ngo }}</td>
                        <td>{{ $data->minngo }}</td>
                        <td>{{ \Carbon\Carbon::parse($data->meeting_date)->format('d-m-Y') }}</td>
                        <td></td>
                        <td></td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>    
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Financial Assistant to Needy People</td>
                        <td>{{ $data->sumgrantpwd }}</td>
                        <td>{{ $data->minoutrightpwd }}</td>
                        <td>{{ \Carbon\Carbon::parse($data->meeting_date)->format('d-m-Y') }}</td>
                        <td><a href="{{ asset('/uploads/meetings/' . $data->meeting_minutes) }}" target="_blank">{{ $data->meeting_minutes }}</a></td>
                        <td></td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>    
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Outright Grant</td>
                        <td>0</td>
                        <td>0</td>
                       
                        <td>{{ \Carbon\Carbon::parse($data->meeting_date)->format('d-m-Y') }}</td>
                        <td><a href="{{ asset('/uploads/meetings/' . $data->meeting_minutes) }}" target="_blank">{{ $data->meeting_minutes }}</a></td>
                        <td></td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>    
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>Outright Grant for Transgender</td>
                        <td>{{ $data->transgender }}</td>
                        <td>{{ $data->mintransgender }}</td>
                       
                        <td>{{ \Carbon\Carbon::parse($data->meeting_date)->format('d-m-Y') }}</td>
                        <td><a href="{{ asset('/uploads/meetings/' . $data->meeting_minutes) }}" target="_blank">{{ $data->meeting_minutes }}</a></td>
                        <td></td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>    
                    </tr>
                    <tr>
                        <td>5</td>
                        <td>Education Stipend</td>
                        <td>{{ $data->education }}</td>
                        <td>{{ $data->mineducation }}</td>
                      
                        <td>{{ \Carbon\Carbon::parse($data->meeting_date)->format('d-m-Y') }}</td>
                        <td><a href="{{ asset('/uploads/meetings/' . $data->meeting_minutes) }}" target="_blank">{{ $data->meeting_minutes }}</a></td>
                        <td></td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>    
                    </tr>
                    <tr>
                        <td>6</td>
                        <td>Marriage Grant</td>
                        <td>{{ $data->marriage }}</td>
                        <td>{{ $data->minmarriage }}</td>
                       
                        <td>{{ \Carbon\Carbon::parse($data->meeting_date)->format('d-m-Y') }}</td>
                        <td><a href="{{ asset('/uploads/meetings/' . $data->meeting_minutes) }}" target="_blank">{{ $data->meeting_minutes }}</a></td>
                        <td></td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>    
                    </tr>
                    <tr>
                        <td>7</td>
                        <td>Medical Treatment</td>
                        <td>{{ $data->medical }}</td>
                        <td>{{ $data->minmedical }}</td>
                        
                        <td>{{ \Carbon\Carbon::parse($data->meeting_date)->format('d-m-Y') }}</td>
                        <td><a href="{{ asset('/uploads/meetings/' . $data->meeting_minutes) }}" target="_blank">{{ $data->meeting_minutes }}</a></td>
                        <td></td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>    
                    </tr>
                    <tr>
                        <td>8</td>
                        <td>Rozgar Progrmme</td>
                        <td>{{ $data->rozgar }}</td>
                        <td>{{ $data->minrozgar }}</td>
                       
                        <td>{{ \Carbon\Carbon::parse($data->meeting_date)->format('d-m-Y') }}</td>
                        <td></td>
                        <td></td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>    
                    </tr>
                    <tr>
                        <td>9</td>
                        <td>Admin Expenses</td>
                        <td>{{ $data->adminexpenses }}</td>
                        <td>{{ $data->minadminexpenses }}</td>
                        <td>{{ $data->meeting_date }}</td>
                        <td></td>
                        <td></td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>    
                    </tr>
                    <tr>
                        <td>10</td>
                        <td>Recovery of Loan</td>
                        <td>{{ $data->recoveryloan }}</td>
                        <td>{{ $data->minrecoveryloan }}</td>
                        <td>{{ \Carbon\Carbon::parse($data->meeting_date)->format('d-m-Y') }}</td>
                        <td></td>
                        <td></td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>    
                    </tr>
                    <tr>
                        <td>11</td>
                        <td>Bank Profit/Donation</td>
                        <td>{{ $data->bankdonation }}</td>
                        <td>{{ $data->minbankdonation }}</td>
                        <td>{{ \Carbon\Carbon::parse($data->meeting_date)->format('d-m-Y') }}</td>
                        <td></td>
                        <td></td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>    
                    </tr>
                 

                    <tr>
                 <th colspan="2">Total</th>
                <th>{{ $data->tfund }}</th>
                <th>{{ $data->minrozgar + $data->minngo + $data->minoutrightpwd +
                    $data->mintransgender + $data->mineducation + $data->minmarriage +
                    $data->minmedical + $data->minadminexpenses + $data->minrecoveryloan +
                    $data->minbankdonation }}</th>
                <th>0</th>
                <th>0</th>
                <th>0</th>
                <th>0</th>
                <th>0</th>
                <th>0</th>
                <th>0</th>
                <th>0</th>
                <th>0</th>
                <th>0</th>
              
                    </tr>
                    @endforeach
            </tbody>
        </table>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.js"></script>

    <script>
        document.getElementById('download-pdf').addEventListener('click', () => {
            const element = document.getElementById('content');
    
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
               
    
    
    
            }, 1000);
    
        });
    </script>
</body>
</html>
