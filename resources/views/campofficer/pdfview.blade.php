<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Punjab Dhee Rani - Applicant Detail</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; margin: 20px; }
        h2 { text-align: center; margin-bottom: 20px; }
        h5 { background: #4c0604; color: #fff; padding: 6px; margin-top: 15px; }
        .section { border: 1px solid #444; padding: 10px; margin-bottom: 15px; }
        .row { display: flex; margin-bottom: 6px; }
        .col-label { width: 30%; font-weight: bold; }
        .col-value { width: 70%; }
        img { max-width: 250px; margin-top: 5px; border: 1px solid #666; }
        .center { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #444; padding: 6px; text-align: left; }
    </style>
</head>
<body>

    @foreach ($pwd as $d)
        <h2>{{ $d->bride_name ?? 'Applicant' }}</h2>

        {{-- Bride Information --}}
        <div class="section">
            <h5>Bride Information</h5>
            <div class="row"><div class="col-label">Full Name:</div><div class="col-value">{{ $d->bride_name ?? 'N/A' }}</div></div>
            <div class="row"><div class="col-label">CNIC:</div><div class="col-value">{{ $d->bride_cnic ?? 'N/A' }}</div></div>
            <div class="row"><div class="col-label">Date of Birth:</div><div class="col-value">{{ $d->bridedob ?? 'N/A' }}</div></div>
            <div class="row"><div class="col-label">Age:</div><div class="col-value">{{ $d->bage ?? 'N/A' }}</div></div>
            <div class="row"><div class="col-label">Qualification:</div><div class="col-value">{{ $d->bqualification ?? 'N/A' }}</div></div>
            <div class="row"><div class="col-label">Applicant Type:</div><div class="col-value">{{ $d->selectone ?? 'N/A' }}</div></div>
            <div class="row"><div class="col-label">Place of Birth:</div><div class="col-value">{{ $d->place ?? 'N/A' }}</div></div>
            <div class="row"><div class="col-label">Nationality:</div><div class="col-value">{{ $d->nationality ?? 'N/A' }}</div></div>
            <div class="row"><div class="col-label">Religion:</div><div class="col-value">{{ $d->religion ?? 'N/A' }}</div></div>
        </div>

        {{-- Bride Parents --}}
        <div class="section">
            <h5>Bride Parents Information</h5>
            @if($d->guardian_type == 'Father')
                <div class="row"><div class="col-label">Father Name:</div><div class="col-value">{{ $d->bride_father_name ?? 'N/A' }}</div></div>
                <div class="row"><div class="col-label">Father CNIC:</div><div class="col-value">{{ $d->bride_father_cnic ?? 'N/A' }}</div></div>
            @elseif($d->guardian_type == 'Mother')
                <div class="row"><div class="col-label">Mother Name:</div><div class="col-value">{{ $d->bride_mother_name ?? 'N/A' }}</div></div>
                <div class="row"><div class="col-label">Mother CNIC:</div><div class="col-value">{{ $d->bride_mother_cnic ?? 'N/A' }}</div></div>
            @elseif($d->guardian_type == 'Guardian')
                <div class="row"><div class="col-label">Guardian Name:</div><div class="col-value">{{ $d->bride_guardian_name ?? 'N/A' }}</div></div>
                <div class="row"><div class="col-label">Guardian CNIC:</div><div class="col-value">{{ $d->bride_guardian_cnic ?? 'N/A' }}</div></div>
                <div class="row"><div class="col-label">Guardian Relation:</div><div class="col-value">{{ $d->brelation ?? 'N/A' }}</div></div>
            @endif
            <div class="row"><div class="col-label">Contact No:</div><div class="col-value">{{ $d->bcontact ?? 'N/A' }}</div></div>
            <div class="row"><div class="col-label">Source of Income:</div><div class="col-value">{{ $d->bsource ?? 'N/A' }}</div></div>
            <div class="row"><div class="col-label">Monthly Income:</div><div class="col-value">{{ $d->bincome ?? 'N/A' }}</div></div>
            <div class="row"><div class="col-label">Permanent Address:</div><div class="col-value">{{ $d->bpaddress ?? 'N/A' }}</div></div>
            <div class="row"><div class="col-label">Residential Address:</div><div class="col-value">{{ $d->braddress ?? 'N/A' }}</div></div>
        </div>

        {{-- Groom Information --}}
        <div class="section">
            <h5>Groom Information</h5>
            <div class="row"><div class="col-label">Full Name:</div><div class="col-value">{{ $d->groom_name ?? 'N/A' }}</div></div>
            <div class="row"><div class="col-label">CNIC:</div><div class="col-value">{{ $d->groom_cnic ?? 'N/A' }}</div></div>
            <div class="row"><div class="col-label">Date of Birth:</div><div class="col-value">{{ $d->groomdob ?? 'N/A' }}</div></div>
            <div class="row"><div class="col-label">Age:</div><div class="col-value">{{ $d->gage ?? 'N/A' }}</div></div>
            <div class="row"><div class="col-label">Qualification:</div><div class="col-value">{{ $d->gqualification ?? 'N/A' }}</div></div>
        </div>

        {{-- Groom Parents --}}
        <div class="section">
            <h5>Groom Parents Information</h5>
            @if($d->groom_guardian_type == 'Father')
                <div class="row"><div class="col-label">Father Name:</div><div class="col-value">{{ $d->groom_father_name ?? 'N/A' }}</div></div>
                <div class="row"><div class="col-label">Father CNIC:</div><div class="col-value">{{ $d->groom_father_cnic ?? 'N/A' }}</div></div>
            @elseif($d->groom_guardian_type == 'Mother')
                <div class="row"><div class="col-label">Mother Name:</div><div class="col-value">{{ $d->groom_mother_name ?? 'N/A' }}</div></div>
                <div class="row"><div class="col-label">Mother CNIC:</div><div class="col-value">{{ $d->groom_mother_cnic ?? 'N/A' }}</div></div>
            @elseif($d->groom_guardian_type == 'Guardian')
                <div class="row"><div class="col-label">Guardian Name:</div><div class="col-value">{{ $d->groom_guardian_name ?? 'N/A' }}</div></div>
                <div class="row"><div class="col-label">Guardian CNIC:</div><div class="col-value">{{ $d->groom_guardian_cnic ?? 'N/A' }}</div></div>
                <div class="row"><div class="col-label">Guardian Relation:</div><div class="col-value">{{ $d->grelation ?? 'N/A' }}</div></div>
            @endif
            <div class="row"><div class="col-label">Contact No:</div><div class="col-value">{{ $d->gcontact ?? 'N/A' }}</div></div>
            <div class="row"><div class="col-label">Source of Income:</div><div class="col-value">{{ $d->gsource ?? 'N/A' }}</div></div>
            <div class="row"><div class="col-label">Monthly Income:</div><div class="col-value">{{ $d->gincome ?? 'N/A' }}</div></div>
            <div class="row"><div class="col-label">Permanent Address:</div><div class="col-value">{{ $d->gpaddress ?? 'N/A' }}</div></div>
            <div class="row"><div class="col-label">Residential Address:</div><div class="col-value">{{ $d->graddress ?? 'N/A' }}</div></div>
        </div>

        {{-- Attachments --}}
        <div class="section">
            <h5>Attachments</h5>
            <table>
                <tbody>
                    <tr><td>Bride Profile</td><td>@if($d->bride_profile_base64)<img src="{{ $d->bride_profile_base64 }}">@else N/A @endif</td></tr>
                    <tr><td>Bride CNIC</td><td>@if($d->bridecnic_base64)<img src="{{ $d->bridecnic_base64 }}">@else N/A @endif</td></tr>
                    <tr><td>Bride CNIC Back</td><td>@if($d->bridecnicback_base64)<img src="{{ $d->bridecnicback_base64 }}">@else N/A @endif</td></tr>
                    <tr><td>Groom Profile</td><td>@if($d->groom_profile_base64)<img src="{{ $d->groom_profile_base64 }}">@else N/A @endif</td></tr>
                    <tr><td>Groom CNIC</td><td>@if($d->groomcnic_base64)<img src="{{ $d->groomcnic_base64 }}">@else N/A @endif</td></tr>
                    <tr><td>Groom CNIC Back</td><td>@if($d->groomcnicback_base64)<img src="{{ $d->groomcnicback_base64 }}">@else N/A @endif</td></tr>
                      @if($d->guardian_type == 'Father')) <tr><td>Bride Father CNIC </td><td><img src="{{ $d->bridefathercnic_base64 }}"></td></tr> 
                 <tr><td>Bride Father CNIC Back</td><td><img src="{{ $d->bridefathercnicback_base64 }}"></td></tr> @endif
                  @if($d->guardian_type == 'Mother')) <tr><td>Bride Mother CNIC </td><td><img src="{{ $d->bridemothercnic_base64 }}"></td></tr> 
                 <tr><td>Bride Mother CNIC Back</td><td><img src="{{ $d->bridemothercnicback_base64 }}"></td></tr> @endif
                  @if($d->guardian_type == 'Guardian')) <tr><td>Bride Guardian CNIC </td><td><img src="{{ $d->brideguardiancnic_base64 }}"></td></tr> 
                 <tr><td>Bride Guardian CNIC Back</td><td><img src="{{ $d->brideguardiancnicback_base64 }}"></td></tr> @endif
                  @if($d->groom_guardian_type == 'Father')) <tr><td>Groom Father CNIC </td><td><img src="{{ $d->groomfathercnic_base64 }}"></td></tr> 
                 <tr><td>Groom Father CNIC Back</td><td><img src="{{ $d->groomfathercnicback_base64 }}"></td></tr> @endif
                    @if($d->groom_guardian_type == 'Mother')) <tr><td>Groom Mother CNIC </td><td><img src="{{ $d->groommothercnic_base64 }}"></td></tr> 
                 <tr><td>Groom Mother CNIC Back</td><td><img src="{{ $d->groommothercnicback_base64 }}"></td></tr> @endif
                  @if($d->groom_guardian_type == 'Guardian')) <tr><td>Groom Guardian CNIC </td><td><img src="{{ $d->groomguardiancnic_base64 }}"></td></tr> 
                 <tr><td>Groom Guardian CNIC Back</td><td><img src="{{ $d->groomguardiancnicback_base64 }}"></td></tr> @endif
                    @if($d->disable) <tr><td>Disability Certificate</td><td><img src="{{ $d->disable_base64 }}"></td></tr> @endif
                </tbody>
            </table>
        </div>
    @endforeach

</body>
</html>
