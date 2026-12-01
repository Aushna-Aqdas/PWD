<html lang="en">

<head>
    <title>Certificate</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="{{ asset('js/jquery.slim.min.js') }}"></script>
    <script src="{{ asset('js/popper.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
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
       @media print {
        @page {
        size: landscape; /* Sets the page orientation to landscape */
        margin: 0; /* Removes default margins */
    }

    body {
        font-size: 12px; /* Adjust font size as needed */
        margin: 0; /* Ensure no extra margins */
        padding: 0;
    }

    .content {
        margin: 0;
        padding: 0;
        width: 100%; /* Ensure content spans the full width */
        line-height: 1.5;
    }

    #buttons {
        display: none;
    }
    .dab {
        margin-left: 75px; /* Adjust margin for print */
        font-size: 14px; /* Adjust font size if needed */
    }
    #certificate p {
        line-height: 1.2; /* Adjust line height for p tags */
    }
}

        @media (min-width:900px) {
            .za {
                margin-left: 80px;
                max-width: 100px;
                margin-top: 10px;
            }

            .dab {
                margin-left: 120px;
            }

        }

        @media (max-width:500px) {}

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        #certificate {
            width: 100%;
            margin: 30px auto;
            padding: 15px;
            background: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        #buttons {
            text-align: center;
            margin: 20px;
        }

        #print-btn {
            background: #007bff;
            color: white;
            padding: 5px 10px;
            margin: 5px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 15px;
        }

        #download-pdf-btn {
            background: #0f8923;
            color: white;
            padding: 5px 10px;
            margin: 5px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 15px;
        }
    </style>

</head>
@forelse($pwdpinfos as $pwdpinfo)
    <div id="buttons">
        <button id="print-btn">Print</button>
        <button id="download-pdf-btn">Download PDF</button>
    </div>
    <script>
        // Attach print functionality to the button
        document.getElementById('print-btn').addEventListener('click', function() {
            window.print();
        });
    </script>
    <script>
        // Print Functionality
        document.getElementById('print-btn').addEventListener('click', function() {
            window.print();
        });

        // Download PDF Functionality
        document.getElementById('download-pdf-btn').addEventListener('click', async function() {
            // Load jsPDF
            const {
                jsPDF
            } = window.jspdf;
            const pdf = new jsPDF('p', 'mm', 'a4');

            // Convert body content to canvas
            const content = document.body;
            const canvas = await html2canvas(content, {
                scale: 2
            }); // Higher scale for better resolution
            const imgData = canvas.toDataURL('image/png');

            // Add image to PDF
            const pdfWidth = pdf.internal.pageSize.getWidth();
            const pdfHeight = (canvas.height * pdfWidth) / canvas.width;
            pdf.addImage(imgData, 'PNG', 0, 0, pdfWidth, pdfHeight);

            // Download the PDF
            pdf.save('certificate.pdf');
        });
    </script>

    <body id="certificate" >
        <div class="container-fluid" style="border: 1px solid black;">
            <div class="row">
                <div class="col-md-1">
                    <img src="{{ asset('images/swd.png') }}" alt="SWD Image " style="max-width:100px;" />
                </div>
                <div class="col-sm-9" style=" margin-top:20px; text-align:center; margin-left:10px;"><b>GOVERNMENT OF
                        THE PUNJAB <br>
                        <div style="line-height:1em;">SOCIAL WELFARE AND BAIT-UL-MAAL DEPARTMENT <br>
                            (PROVINCIAL COUNCIL FOR THE REHABILITATION OF DISABLE PERSONS)
                    </b></div>
            </div>

            <div class="col-sm-1">
                <img class="za" src="{{ asset('images/gov.png') }}" alt="GOP Image "
                    style="max-width:100px;  margin-top:10px;" />
            </div>
        </div>
        <?php
        $za = $pwdpinfo->regnum;
        $z = url('/');
        $hr = $z . '/' . $za;
        $qrCnic = $z . '/' . 'certificateresult/' . $pwdpinfo->cnic;
        ?>
        <div class=row>
            <div class="col-sm-1">
                {{-- {!! QrCode::size(100)->generate("$hr") !!} --}}
                {!! QrCode::size(100)->generate("$qrCnic") !!}
            </div>
            <div class="col-sm-9" style="text-align:center; line-height:1.5em;">
                <h1 style="font-size:50px;"><u>DISABILITY CERTIFICATE</u></h1><br>
                <p style="font-size:25px; "> Assessment Board for the Persons with Disabilities <br>
                    District @foreach ($districts as $district)
                        @if ($pwdpinfo->adistrict == $district->id)
                            {{ $district->name }}
                        @endif
                    @endforeach

                    @if ($pwdpinfo->regb == 'THQ')
                        Tehsil @forelse ($boards as $board)
                            @if ($pwdpinfo->aboard == $board->id)
                                {{ $board->calling_name }}
                            @endif
                        @empty

                            <li>No data found</li>
                        @endforelse
                    @else
                    @endif
                </p>
            </div>
            <div class=" col-sm-1">

                <img class="za" src="{{ asset('/uploads/profileimg/' . $pwdpinfo->image) }}"
                    alt="Image {{ $pwdpinfo->image }}" style="max-width:100px; margin-top:10px;" />
            </div>
        </div>
        <div class="row">
            <div class="col-sm-3"></div>
            <div class="col-sm-4"></div>
            <div class="col-sm-5" style="text-align: left; line-height:1em;  margin-bottom:20px;"><b>
                    <div class="dab">Reg No. : {{ $pwdpinfo->regnum }}<br>
                        @if ($date != '')
                            Date: {{ $date ?? '' }}<br>

                            Re-Assessment Date : {{ $adate }}
                        @else
                            Date: {{ $adate ?? '' }}<br>
                        @endif
                </b>
            </div>
        </div>

        </div>
        <div class="content" style="line-height: 2">
            <div class="row">
                <div class="col-sm-3">
                    <b> 1-Name:</b>
                </div>
                <div class="col-sm-2" style="padding: 0px !important">
                    <div class="line" style="border-bottom: 1px solid black; padding-left: 15px;"> {{ $pwdpinfo->firstname }}
                        {{ $pwdpinfo->lastname }}
                    </div>
                </div>
                <div class="col-sm-3">
                    {{-- <b> 2-{{$pwdpinfo->relationship}}:</b> --}}
                    <b> 2-Father's/ Spouse's Name:</b>
                </div>
                <div class="col-sm-3" style="border-bottom: 1px solid black ;"> {{ $pwdpinfo->father_spouse_name }}
                </div>
            </div>

            <div class="row">
                <div class="col-sm-3">
                    <b> 3-Marital Status:</b>
                </div>
                <div class="col-sm-2" style="border-bottom: 1px solid black;">{{ $pwdpinfo->maritalstatus }}
                </div>
                <div class="col-sm-3" style="line-height: 1">
                    <b> 4-NIC/CNIC/B-Form/<br>
                        NICOP NO:</b>
                </div>
                <?php
                $cnic = $pwdpinfo->cnic;
                $countcrms = DB::table('users')
                    ->where(function ($query) {
                        $query->whereNotNull('users.crms')->whereNull('users.cnic');
                    })
                    ->where('users.crms', '=', $cnic)
                    ->count();
                $checkcrms = DB::select('SELECT COUNT(*) as count FROM users WHERE crms = ?', [$cnic]);
                $count = $checkcrms[0]->count;
                $checkcrms = DB::select("SELECT COUNT(*) FROM users where crms = '$pwdpinfo->cnic'");
                // awaited
                ?>
                @if ($countcrms == 1)
                    <div class="col-sm-3" style="border-bottom: 1px solid black; margin-right:10px"> CNIC IS AWAITED
                    </div>
                @else
                    @if (ctype_alpha(substr($cnic, 0, 1)))
                        {{-- The first character of $cnic is alphabetic --}}
                        <div class="col-sm-3" style="border-bottom: 1px solid black; margin-right:10px"> CNIC IS AWAITED
                        </div>
                    @else
                        {{-- The first character of $cnic is not alphabetic --}}
                        @if ($count == 0 || $count == 1)
                            @if ($pwdpinfo->cnic == '' || $pwdpinfo->cnic == null)
                                <div class="col-sm-3" style="border-bottom: 1px solid black; margin-right:10px"> CNIC IS
                                    AWAITED
                                </div>
                            @else
                                <div class="col-sm-3" style="border-bottom: 1px solid black; margin-right:10px">
                                    {{ $pwdpinfo->cnic }}
                                </div>
                            @endif
                        @else
                            <div class="col-sm-3" style="border-bottom: 1px solid black; margin-right:10px"> CNIC IS
                                AWAITED
                            </div>
                        @endif
                    @endif
                @endif

            </div>
            {{-- to covert date --}}
            <div class="row">
                <div class="col-sm-3">
                    <b>5-Date of Birth:</b>
                </div>
                <div class="col-sm-2" style="border-bottom: 1px solid black;">

                    <?php

                    // Creating timestamp from given date
                    $timestamp = strtotime($pwdpinfo->dob);

                    // Creating new date format from that timestamp
                    $new_date = date('d-m-Y', $timestamp);
                    echo $new_date; // Outputs: 31-03-2019
                    ?></div>
                @foreach ($types as $type)
                    @if ($pwdpinfo->typeofd == $type->id)
                        <div class="col-sm-3">
                            <b> 6-Type of Disability:</b>
                        </div>
                        <div class="col-sm-3" style="border-bottom: 1px solid black;">
                            {{ $type->name }}
                    @endif
                @endforeach
            </div>
        </div>

        <div class="row">
            <div class="col-sm-3">
                <b>7-Qualification:</b>
            </div>
            <div class="col-sm-2" style="border-bottom: 1px solid black;">{{ $pwdpinfo->qualification }}
            </div>
            <div class="col-sm-3">
                @foreach ($natures as $nature)
                    @if ($pwdpinfo->natureofd == $nature->id)
                        <b> 8-Nature of Disability:</b>
            </div>
            <div class="col-sm-3" style="border-bottom: 1px solid black;">

                {{ $nature->name }}
@endif
@endforeach
</div>
</div>

<div class="row">
    <div class="col-sm-3">
        @foreach ($causes as $cause)
            @if ($pwdpinfo->causeofd == $cause->id)
                <b>9-Cause of Disability:</b>
    </div>
    <div class="col-sm-3" style="border-bottom: 1px solid black;">

        {{ $cause->name }}
        @endif
        @endforeach
    </div>
</div>
<div class="row">
    <div class="col-sm-3">
        <b>10-Permanent Address:</b>
    </div>
    <div class="col-sm-5" style="border-bottom: 1px solid black;"> {{ $pwdpinfo->paddress }}
    </div>
</div>
<div class="row">
    <div class="col-sm-3">
        <b>11-Present Address:</b>
    </div>
    <div class="col-sm-5" style="border-bottom: 1px solid black;">{{ $pwdpinfo->ppaddress }}
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <b>12-Recommendation of the Board:</b>
    </div>

    <div class="col-md-4"><b>(I)-Fit To Work :</b>&nbsp&nbsp{{ $pwdpinfo->fittowork }}</div>
</div>
<div class="row">
    <div class="col-md-4">
        <b>13-If Fit to Work: Specify; </b><br>
        <div style="line-height: 1.2em;"> <b> (I) Job:</b>&nbsp&nbsp {{ $pwdpinfo->fitjob }}<br>
            @if (is_numeric($pwdpinfo->dtraining))
                @foreach (App\Models\Tevta_training::all() as $key => $value)
                    @if ($value->ID == $pwdpinfo->dtraining)
                        <b> (II) Training:</b>&nbsp&nbsp {{ $value->Name }}
                    @endif
                @endforeach
            @else
                <b> (II) Training:</b>&nbsp&nbsp {{ $pwdpinfo->dtraining }}
            @endif



            <br>
        </div>
    </div>

    <div class="col-md-4">
        <b> 14-Other Recommendations: </b><br>

        <div style="line-height: 1.2em;"> <b>(I) Prosthesis:</b>&nbsp&nbsp @foreach ($prosthesiss as $prosthesis)
                @if ($pwdpinfo->prosthisis == $prosthesis->id)
                    {{ $prosthesis->name }}
                @endif
            @endforeach
            <br>
            <b>(II) Protective Equipment:</b>&nbsp&nbsp @foreach ($mequips as $mequip)
                @if ($pwdpinfo->mequip == $mequip->id)
                    {{ $mequip->name }}
                @endif
            @endforeach
            <br>
            <b> (III) Medical Treatment: </b>&nbsp&nbsp {{ $pwdpinfo->mtreat }}<br> </p>
        </div>
    </div>
</div>
<div class="row">

    <div class="col-md-2"
        style="border: 1px dotted rgba(0, 0, 0, .5); border-style: dotted;margin-left:10px; margin-bottom:5px; ">
    </div>
    <div class="col-md-7"></div>
    <div class="col-md-2"
        style="border-style: dotted; border: 1px dotted rgba(0, 0, 0, .5);  text-align:right; margin-bottom:5px">
    </div>
</div>

<div class="row" style="line-height: 1em">
    <div class="col-sm-9">
        <b> Deputy Director Social Welfare/<br>
            Secretary Disability Assessment Board<br>
            District (@foreach ($districts as $district)
                @if ($pwdpinfo->adistrict == $district->id)
                    {{ $district->name }}
                @endif
            @endforeach)<br>
    </div>



    <div class="col-sm-3"> Medical Superintendent(@forelse ($boards as $board)
            @if ($pwdpinfo->aboard == $board->id)
                <td>{{ $board->name }}</td>
            @endif
        @empty

            <li>No data found</li>
        @endforelse)/<br>
        Chairman Disability Assessment Board <br>
        District (@foreach ($districts as $district)
            @if ($pwdpinfo->adistrict == $district->id)
                {{ $district->name }}
            @endif
        @endforeach)</b><br></div>

</div>
<div style="text-align:center; font-size:12px;">
    </p>This Certificate has been Generated by MIS, therefore no signature is required & this certificate can be
    verified at (dpmis.punjab.gov.pk)</p>
</div>

</body>



@empty
<p>No users</p>
@endforelse

</html>
