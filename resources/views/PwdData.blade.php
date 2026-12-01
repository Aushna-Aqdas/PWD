<!DOCTYPE html>
<html lang="en">

<head>
    <title>PWD Information</title>
    <style>
        body {
            border: 1px solid #6286c2;
            border-radius: 10px;
        }

        .info-container {
            margin-bottom: 20px;
            padding: 20px;
        }

        hr {
            border: 1px solid #6286c2;

        }

        .info-header {
            background-color: #6286c2;
            color: #fff;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
            margin-top: 0px;
        }

        .info-content {
            margin-top: 10px;
        }

        .info-row {
            display: table;
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .info-col {
            display: table-cell;
            width: 50%;
            padding: 5px;
            vertical-align: top;
        }

        .info-text {
            font-size: 14px;
            color: #333;
        }

        .page-break {
            page-break-before: always;
        }

        img {
            height: 150px;
            width: 150px;
            border-radius: 5px;
        }

        .images-wrapper {
            text-align: center;
            /* Centers the elements inside */
        }

        .image-container {
            display: inline-block;
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
            vertical-align: top;
            /* Aligns the elements at the top */
            margin: 10px;
            /* Adds spacing between elements */
            width: 200px;
            /* Adjust width as necessary */
        }

        .image-container img {
            max-width: 100%;
            height: auto;
        }

        .pdf-container {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 15px;
            color: black;
            text-decoration: none;
            border-radius: 5px;
        }

        .pdf-container a:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body>
    @php
    $baseUrl = 'https://dpmis.punjab.gov.pk/';
    @endphp
    @if(count($data) > 0)
    @foreach($data as $item)
    <div class="info-container">
        <h4 class="info-header">PWD Information</h4>

        <div class="info-content">
            <div class="">
                <img src="{{ $item->base64Image }}" alt="Profile Image">

            </div>
            <div class="info-row">
                <div class="info-col">
                    <p class="info-text"><strong>Name:</strong> {{ $item->firstname }} {{ $item->lastname ?? '' }}</p>
                </div>
                <div class="info-col">
                    <p class="info-text"><strong>Relationship:</strong> {{ $item->relationship ?? '' }}</p>
                </div>
            </div>
            <div class="info-row">
                <div class="info-col">
                    <p class="info-text"><strong>Father/Spouse Name:</strong> {{ $item->father_spouse_name ?? '' }}</p>
                </div>
                <div class="info-col">
                    <p class="info-text"><strong>Gender:</strong> {{ $item->gender ?? '' }}</p>
                </div>
            </div>
            <div class="info-row">
                <div class="info-col">
                    <p class="info-text"><strong>Phone:</strong> {{ $item->phone ?? '' }}</p>
                </div>
                <div class="info-col">
                    <p class="info-text"><strong>Reg Date:</strong> {{ $item->regdate ?? '' }}</p>
                </div>
            </div>
            <div class="info-row">
                <div class="info-col">
                    <p class="info-text"><strong>CNIC:</strong> {{ $item->cnic ?? '' }}</p>
                </div>
                <div class="info-col">
                    <p class="info-text"><strong>About CNIC:</strong> {{ $item->aboutcnic ?? '' }}</p>
                </div>
            </div>
            <div class="info-row">
                <div class="info-col">
                    <p class="info-text"><strong>PMT Score:</strong> {{ $item->pmtscore ?? '' }}</p>
                </div>

                <div class="info-col">
                    <p class="info-text"><strong>Disability CNIC:</strong> {{ $item->disabilitycnic ?? '' }}</p>
                </div>
            </div>

            <div class="info-row">
                <div class="info-col">
                    <p class="info-text"><strong>DOB: </strong> {{ $item->dob ?? ''}}</p>
                </div>
                <div class="info-col">
                    <p class="info-text"><strong>Age/AgeGroup: </strong> {{ ($item->age ?? '') . ' / ' . ($item->agegroup ?? '') }}</p>
                </div>

            </div>

            <div class="info-row">
                <div class="info-col">
                    <p class="info-text"><strong>Email:</strong> {{ $item->email ?? '' }}</p>
                </div>

                <div class="info-col">
                    <p class="info-text"><strong>Qualification:</strong> {{ $item->qualification ?? '' }}</p>
                </div>
            </div>
            <div class="info-row">
                <div class="info-col">
                    <p class="info-text"><strong>Marital Status:</strong> {{ $item->maritalstatus ?? '' }}</p>
                </div>
                <div class="info-col">
                    <p class="info-text"><strong>No of Dependents:</strong> {{ $item->depfamily ?? '' }}</p>
                </div>
            </div>
            <div class="info-row">
                <div class="info-col">
                    <p class="info-text"><strong>Religion:</strong> {{ $item->religion ?? '' }}</p>
                </div>
                <div class="info-col">
                    <p class="info-text"><strong>Type of Disability:</strong> {{ $item->typeofd ?? '' }}</p>
                </div>
            </div>
            <div class="info-row">
                <div class="info-col">
                    <p class="info-text"><strong>Cause of Disability:</strong> {{ $item->causeofd ?? '' }}</p>
                </div>
                <div class="info-col">
                    <p class="info-text"><strong>Cause of Disability Reason:</strong> {{ $item->causeofdreason ?? '' }}</p>
                </div>
            </div>
            <div class="info-row">
                <div class="info-col">
                    <p class="info-text"><strong>Present Address:</strong> {{ $item->ppaddress ?? '' }}</p>
                </div>
                <div class="info-col">
                    <p class="info-text"><strong>Permanat Address:</strong> {{ $item->paddress ?? '' }}</p>
                </div>
            </div>
            <div class="info-row">
                <div class="info-col">
                    <p class="info-text"><strong>Nationality:</strong> {{ $item->nationality ?? '' }}</p>
                </div>
                <div class="info-col">
                    <p class="info-text"><strong>Province:</strong> {{ $item->province ?? '' }}</p>
                </div>

            </div>
            <div class="info-row">
                <div class="info-col">
                    <p class="info-text"><strong>Division:</strong> {{ $item->division ?? '' }}</p>
                </div>
                <div class="info-col">
                    <p class="info-text"><strong>District:</strong> {{ $item->district ?? '' }}</p>
                </div>

            </div>
            <div class="info-row">
                <div class="info-col">
                    <p class="info-text"><strong>Tehsil:</strong> {{ $item->tehsil ?? '' }}</p>
                </div>

                <div class="info-col">
                    <p class="info-text"><strong>Vehicle:</strong> {{ $item->vehicle ?? '' }}</p>
                </div>
            </div>
            <div class="info-row">
                <div class="info-col">
                    <p class="info-text"><strong>Vehicle Type:</strong> {{ $item->name ?? '' }}</p>
                </div>
                <div class="info-col">
                    <p class="info-text"><strong>Source:</strong> {{ $item->source ?? '' }}</p>
                </div>
            </div>
        </div>
    </div>
    @endforeach
    @else
    <div class="info-container">
        <h4 class="info-header">PWD Information</h4>
        <p class="info-text" style="text-align: center;">No data available.</p>
    </div>
    @endif

    <div class="page-break"></div>

    @if(count($eduData) > 0)
    <div class="info-container">
        <h4 class="info-header">PWD Educational Information</h4>
        @foreach($eduData as $item)
        <div class="info-content">
            <div class="info-row">
                <div class="info-col">
                    <p class="info-text"><strong>Degree Name:</strong> {{ $item->degreename ?? '' }}</p>
                </div>
                <div class="info-col">
                    <p class="info-text"><strong>Institution:</strong> {{ $item->name ?? '' }}</p>
                </div>
            </div>
            <div class="info-row">
                <div class="info-col">
                    <p class="info-text"><strong>Major Sub:</strong> {{ $item->majorsub ?? '' }}</p>
                </div>
                <div class="info-col">
                    <p class="info-text"><strong>Grade:</strong> {{ $item->grade ?? '' }}</p>
                </div>
            </div>
            <div class="info-row">
                <div class="info-col">
                    <p class="info-text"><strong>Passing Year:</strong> {{ $item->passingyear ?? '' }}</p>
                </div>
            </div>
            @if(count($eduData) > 1)
            <hr>
            @endif
        </div>
        @endforeach
    </div>
    @else
    <div class="info-container">
        <h4 class="info-header">PWD Educational Information</h4>
        <p class="info-text" style="text-align: center;">No data available.</p>
    </div>
    @endif


    <div class="page-break"></div>

    @if(count($jobs) > 0 || count($jobDetails) > 0)
    <div class="info-container">
        @if(count($jobs) > 0)
        <h4 class="info-header">PWD Experience Information</h4>
        @foreach($jobs as $item)
        <div class="info-content">
            <div class="info-row">
                <div class="info-col">
                    <p class="info-text"><strong>Company Name:</strong> {{ $item->companyname ?? '' }}</p>
                </div>

                <div class="info-col">
                    <p class="info-text"><strong>Designation:</strong> {{ $item->designation ?? '' }}</p>
                </div>
            </div>
            <div class="info-row">
                <div class="info-col">
                    <p class="info-text"><strong>Job Type:</strong> {{ $item->jobtype ?? '' }}</p>
                </div>
                <div class="info-col">
                    <p class="info-text"><strong>Start Date:</strong> {{ $item->jobfrom ?? '' }}</p>
                </div>
            </div>
            <div class="info-row">
                <div class="info-col">
                    <p class="info-text"><strong>End Date:</strong> {{ $item->jobto ?? '' }}</p>
                </div>
            </div>
            @if(count($jobs) > 1)
            <hr>
            @endif
        </div>
        @endforeach
        @else
        <h4 class="info-header">PWD Experience Information</h4>
        <p class="info-text" style="text-align: center;">No data available.</p>
        @endif
    </div>

    <div class="info-container">
        @if(count($jobDetails) > 0)
        <h4 class="info-header">PWD Overall Experience</h4>
        @foreach($jobDetails as $item)
        <div class="info-content">
            <div class="info-row">
                <div class="info-col">
                    <p class="info-text"><strong>Experience:</strong> {{ $item->experience ?? '' }}</p>
                </div>
                <div class="info-col">
                    <p class="info-text"><strong>Achievements:</strong> {{ $item->achivements ?? '' }}</p>
                </div>
            </div>
        </div>
        <div class="info-content">
            <div class="info-row">
                <div class="info-col">
                    <p class="info-text"><strong>Suitable Job:</strong> {{ $item->suitablejob ?? '' }}</p>
                </div>
            </div>
        </div>
        @endforeach
        @else
        <h4 class="info-header">PWD Overall Experience</h4>
        <p class="info-text" style="text-align: center;">No data available.</p>
        @endif
    </div>
    @else
    <div class="info-container">
        <h4 class="info-header">PWD Experience Information</h4>
        <p class="info-text" style="text-align: center;">No data available.</p>
    </div>
    @endif



    <div class="page-break"></div>


    @if(count($appointment) > 0)
    <div class="info-container">
        <h4 class="info-header">PWD Appointment Information</h4>
        @foreach($appointment as $item)
        <div class="info-content">
            <div class="info-row">
                <div class="info-col">
                    <p class="info-text"><strong>Province:</strong> {{ $item->province ?? '' }}</p>
                </div>
                <div class="info-col">
                    <p class="info-text"><strong>District:</strong> {{ $item->district ?? '' }}</p>
                </div>
            </div>
            <div class="info-row">
                <div class="info-col">
                    <p class="info-text"><strong>Medical Board:</strong> {{ $item->name ?? '' }}</p>
                </div>
                <div class="info-col">
                    <p class="info-text"><strong>Appointment Date:</strong> {{ $item->ddate ?? '' }}</p>
                </div>
            </div>

            @if(count($appointment) > 1)
            <hr>
            @endif
        </div>
        @endforeach
    </div>
    @else
    <div class="info-container">
        <h4 class="info-header">PWD Appointment Information</h4>
        <p class="info-text" style="text-align: center;">No data available.</p>
    </div>
    @endif

    <div class="page-break"></div>

    @if(count($files) > 0)
    @foreach($files as $item)
    <div class="info-container">
        <h4 class="info-header">PWD Documents</h4>
        <div class="images-wrapper">
            <div class="image-container">
                @if($item->imagecnicf)
                <p>CNIC Front</p>
                @if($item->imagecnicfType == 'image')
                <img src="{{ $item->imagecnicf }}" alt="Cnic Front Image">
                <br>
                <br>

                <a href="{{$item->imagecnicfLink}}" target="_blank">View CNIC Front</a>
                @elseif($item->imagecnicfType == 'pdf')
                <div class="pdf-container">
                    <a href="{{asset($item->imagecnicfLink) }}">View CNIC Front</a>
                </div>
                @endif
                @else
                <p>CNIC Front Not Available</p>
                @endif
            </div>
            <div class="image-container">
                @if($item->imagecnicb)
                <p>CNIC Back</p>
                @if($item->imagecnicbType == 'image')
                <img src="{{ $item->imagecnicb }}" alt="Cnic Back Image">
                <br>
                <br>
                <a href="{{$item->imagecnicbLink}}" target="_blank">View CNIC Back</a>
                @elseif($item->imagecnicbType == 'pdf')
                <div class="pdf-container">
                    <a href="{{ $item->imagecnicbLink }}">View CNIC Back</a>
                </div>
                @endif
                @else
                <p>CNIC Back Not Available</p>
                @endif
            </div>
            <div class="image-container">
                @if($item->degreefile)
                <p>Degree File</p>
                @if($item->degreefileType == 'image')
                <img src="{{ $item->degreefile }}" alt="Degree Image">
                <br>
                <br>

                <a href="{{$item->degreefileLink}}" target="_blank">View Degree File</a>
                @elseif($item->degreefileType == 'pdf')
                <div class="pdf-container">

                    <a href="{{ $item->degreefileLink }}">View Degree PDF</a>
                </div>
                @endif
                @else
                <p>Degree File Not Available</p>
                @endif
            </div>
            <div class="image-container">
                @if($item->expfile)
                <p>Experience File</p>
                @if($item->expfileType == 'image')
                <img src="{{ $item->expfile }}" alt="Experience Image">
                <br>
                <br>

                <a href="{{$item->expfileLink}}" target="_blank">View Experience File</a>
                @elseif($item->expfileType == 'pdf')
                <div class="pdf-container">
                    <a href="{{$item->expfileLink }}">View Experience PDF</a>
                </div>
                @endif
                @else
                <p>Experience File Not Available</p>
                @endif
            </div>
            <div class="image-container">
                @if($item->certifile)
                <p>Certifile File</p>
                @if($item->certifileType == 'image')
                <img src="{{ $item->certifile }}" alt="Certifile Image">
                <br>
                <br>

                <a href="{{$item->certifileLink}}" target="_blank">View Certifile File</a>
                @elseif($item->certifileType == 'pdf')
                <div class="pdf-container">
                    <a href="{{ $item->certifileLink }}">View Certifile PDF</a>
                </div>
                @endif
                @else
                <p>Certifile File Not Available</p>
                @endif
            </div>

            @foreach($data as $item)
            <div class="image-container">
                @if($item->vehicledocstatus)
                <p>Vehicle Document Status File</p>
                @if($item->vehicledocstatusType == 'image')
                <img src="{{ $item->vehicledocstatus }}" alt="Vehicle Document Status Image">
                <br>
                <br>
                <a href="{{ $item->vehicledocstatusLink }}" target="_blank">View Vehicle Document</a>
                @elseif($item->vehicledocstatusType == 'pdf')
                <div class="pdf-container">
                    <a href="{{ $item->vehicledocstatusLink }}">View Vehicle Document Status PDF</a>
                </div>
                @endif
                @else
                <p>Vehicle Document Status File Not Available</p>
                @endif
            </div>
            @endforeach

        </div>
    </div>
    @endforeach
    @else
    <div class="info-container">
        <h4 class="info-header">No Document available</h4>
        <p class="info-text" style="text-align: center;">No data available.</p>
    </div>
    @endif
</body>

</html>