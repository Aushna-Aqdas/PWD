<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('') }}
        </h2>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <x-jet-welcome />
                    @section('content')
                        <div class="">
                            <header style="background-color:#2d3748;;  padding : 5px;">
                        </div>
                        <div class="bg-white m-3 p-3" style="min-height: calc(100vh - 75px);">

                            <head>

                                <link rel='stylesheet'
                                    href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>

                                <link rel='stylesheet'
                                    href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>

                                <link rel='stylesheet'
                                    href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'>
                                <link rel="stylesheet" href="/css/style1.css">
                                  <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>

                            </head>

                            <style>
                                .button {
                                    border: none;
                                    color: white;
                                    padding: 5px 10px;
                                    text-align: center;
                                    text-decoration: none;
                                    display: inline-block;
                                    font-size: 14px;
                                    margin: 2px 1.5px;
                                    transition-duration: 0.4s;
                                    cursor: pointer;
                                }

                                .button1 {
                                    background-color: white;
                                    color: black;
                                    border: 2px solid #4CAF50;
                                    border-radius: 6px;
                                }

                                .button1:hover {
                                    background-color: #4CAF50;
                                    color: white;
                                    border-radius: 6px;
                                }
                            </style>
                            <!-- <button> registration css -->
                            </header>
                            <?php
                            if ($pwdpinfos->currentPage() == '1') {
                                $i = 1;
                            } else {
                                $i = $pwdpinfos->currentPage() * 10 + 1 - 10;
                            }
                            ?>

                            <div class="container mt-4">
                                <div class="card mb-4">
                                    <div class="card-body">
                                        <!-- Grid row -->
                                        <div class="row">
                                            <!-- Grid column -->
                                            <div class="col-md-12">
                                                <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">
                                                    PWD Update Information All Cases
                                                </h1>
                                            </div>
                                            <!-- Grid column -->
                                        </div>
                                        <!-- Grid row -->


                                        <table id="myTable" class="table table-bordered red-border text-center">

                                            <thead>
                                                <tr>
                                                    <th><strong>#</strong></th>
                                                    <th><strong>Request Name</strong></th>
                                                    <th><strong>Request Field Name</strong></th>
                                                    <th><strong>Previous Value</strong></th>
                                                    <th><strong>New Value</strong></th>
                                                    <th><strong>Attachments</strong></th>
                                                    <th><strong>Action</strong></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($pwdpinfos as $pwdpinfo)
                                                    @auth
                                                        @if (auth()->user()->hasrole('Directorpcrdp'))
                                                            <tr>
                                                                <th>
                                                                    {{ $i }}
                                                                </th>
                                                                <td>
                                                                    <?php $item = $pwdpinfo->field_name; ?>
                                                                    @if ($item == 'uniname' || $item == 'degreename' || $item == 'majorsub' || $item == 'passingyear' || $item == 'grade')
                                                                        Education
                                                                    @elseif ($item == 'companyname' || $item == 'designation' || $item == 'jobtype' || $item == 'jobfrom' || $item == 'jobto')
                                                                        Job Experience
                                                                    @elseif ($item == 'causeofd' || $item == 'typeofd' || $item == 'natureofd' || $item == 'fittowork')
                                                                        Medical
                                                                    @else
                                                                        Personal
                                                                    @endif
                                                                </td>
                                                                <td>{{ $pwdpinfo->field_name }}</td>
                                                                <td>
                                                                    @foreach ($pwdpinfo as $item => $pwd)
                                                                        @if ($item == $pwdpinfo->field_name)
                                                                            @if ($item == 'district')
                                                                                <?php
                                                                                $district = App\Models\Districtofd::where('id', $pwd)->get();
                                                                                echo $district[0]['name'];
                                                                                ?>
                                                                            @elseif ($item == 'tehsil')
                                                                                <?php
                                                                                $tehsil = App\Models\Tehsil::where('id', $pwd)->get();
                                                                                echo $tehsil[0]['name'];
                                                                                ?>
                                                                            @elseif ($item == 'typeofd')
                                                                                <?php
                                                                                $typeofd = App\Models\Typeofd::where('id', $pwd)->get();
                                                                                echo $typeofd[0]['name'];
                                                                                ?>
                                                                            @elseif ($item == 'causeofd')
                                                                                <?php
                                                                                $causeofd = App\Models\Causeofd::where('id', $pwd)->get();
                                                                                echo $causeofd[0]['name'];
                                                                                ?>
                                                                            @elseif ($item == 'province')
                                                                                <?php
                                                                                $province = App\Models\Province::where('id', $pwd)->get();
                                                                                echo $province[0]['name'];
                                                                                ?>
                                                                            @elseif ($item == 'uniname')
                                                                                <?php
                                                                                $uniname = App\Models\Uniname::where('id', $pwd)->get();

                                                                                echo $uniname[0]['name'];

                                                                                ?>
                                                                            @elseif ($item == 'degreename')
                                                                                <?php

                                                                                $degreename = App\Models\Degreename::where('id', $pwd)->get();

                                                                                echo $degreename[0]['name'];

                                                                                ?>
                                                                            @elseif ($item == 'grade')
                                                                                <?php
                                                                                $grade = App\Models\Grade::where('id', $pwd)->get();
                                                                                echo $grade[0]['name'];
                                                                                ?>
                                                                            @elseif ($item == 'majorsub')
                                                                                <?php
                                                                                $grade = App\Models\Majorsub::where('id', $pwd)->get();
                                                                                echo $grade[0]['name'];
                                                                                ?>
                                                                            @elseif($item == 'image')
                                                                                <img src="{{ asset('/uploads/profileimg/' . $pwd) }}"
                                                                                    height="200" width="200"
                                                                                    title="Iframe Example"><br>
                                                                                <a href="{{ asset('/uploads/profleimg/' . $pwd) }}"
                                                                                    target="blank"
                                                                                    style="max-width:100px;  padding-top:5%;">{{ $pwd }}</a>
                                                                            @else
                                                                                {{ $pwd }}
                                                                            @endif
                                                                        @endif
                                                                    @endforeach

                                                                </td>

                                                                <td>
                                                                    @foreach ($pwdpinfo as $item => $pwd)
                                                                        @if ($item == $pwdpinfo->field_name)
                                                                            @if ($item == 'district')
                                                                                <?php
                                                                                $district = App\Models\Districtofd::where('id', $pwdpinfo->field_newvalue)->get();
                                                                                echo $district[0]['name'];
                                                                                ?>
                                                                            @elseif ($item == 'tehsil')
                                                                                <?php
                                                                                $tehsil = App\Models\Tehsil::where('id', $pwdpinfo->field_newvalue)->get();
                                                                                echo $tehsil[0]['name'];
                                                                                ?>
                                                                            @elseif ($item == 'typeofd')
                                                                                <?php
                                                                                $typeofd = App\Models\Typeofd::where('id', $pwdpinfo->field_newvalue)->get();
                                                                                echo $typeofd[0]['name'];
                                                                                ?>
                                                                            @elseif ($item == 'causeofd')
                                                                                <?php
                                                                                $causeofd = App\Models\Causeofd::where('id', $pwdpinfo->field_newvalue)->get();
                                                                                echo $causeofd[0]['name'];
                                                                                ?>
                                                                            @elseif ($item == 'province')
                                                                                <?php
                                                                                $province = App\Models\Province::where('id', $pwdpinfo->field_newvalue)->get();
                                                                                echo $province[0]['name'];
                                                                                ?>
                                                                            @elseif ($item == 'uniname')
                                                                                <?php
                                                                                $uniname = App\Models\Uniname::where('id', $pwdpinfo->field_newvalue)->get();
                                                                                echo $uniname[0]['name'];
                                                                                ?>
                                                                            @elseif ($item == 'degreename')
                                                                                <?php
                                                                                $degreename = App\Models\Degreename::where('id', $pwdpinfo->field_newvalue)->get();
                                                                                echo $degreename[0]['name'];
                                                                                ?>
                                                                            @elseif ($item == 'grade')
                                                                                <?php
                                                                                $grade = App\Models\Grade::where('id', $pwdpinfo->field_newvalue)->get();
                                                                                echo $grade[0]['name'];
                                                                                ?>
                                                                            @elseif ($item == 'majorsub')
                                                                                <?php
                                                                                $grade = App\Models\Majorsub::where('id', $pwdpinfo->field_newvalue)->get();
                                                                                echo $grade[0]['name'];
                                                                                ?>
                                                                            @elseif($item == 'companyname' || $item == 'designation' || $item == 'jobto' || $item == 'jobfrom' || $item == 'jobtype')
                                                                                {{ $pwdpinfo->field_newvalue }}
                                                                            @elseif ($item == 'cnic' || $item == 'dob' || $item == 'ppaddress' || $item == 'lastname' || $item == 'firstname')
                                                                                {{ $pwdpinfo->field_newvalue }}
                                                                            @elseif ($item == 'image')
                                                                                <img src="{{ asset('/uploads/temporary/' . $pwdpinfo->field_newvalue) }}"
                                                                                    height="200" width="200"
                                                                                    title="why it is not working" /><br>
                                                                                <a href="{{ asset('/uploads/temporary/' . $pwdpinfo->field_newvalue) }}"
                                                                                    target="blank"
                                                                                    style="max-width:100px;  padding-top:5%;">{{ $pwdpinfo->field_newvalue }}</a>
                                                                            @elseif($item == 'crms')
                                                                                {{ $pwdpinfo->field_newvalue }}
                                                                            @else
                                                                                {{ $pwdpinfo->field_newvalue }}
                                                                            @endif
                                                                        @endif
                                                                    @endforeach
                                                                </td>
                                                                <td>
                                                                    @foreach ($pwdpinfo as $item => $pwd)
                                                                        @if ($item == $pwdpinfo->field_name)
                                                                            @if ($item == 'uniname' || $item == 'degreename' || $item == 'grade' || $item == 'majorsub' || $item == 'passingyear')
                                                                                <?php
                                                                                $extension = substr($pwdpinfo->edu_attach, strpos($pwdpinfo->edu_attach, '.') + 1);

                                                                                ?>
                                                                                @if ($extension == 'pdf')
                                                                                    <iframe
                                                                                        src="{{ asset('/uploads/temporary/' . $pwdpinfo->edu_attach) }}"
                                                                                        height="200" width="200"
                                                                                        title="Iframe Example"></iframe><br>
                                                                                    <a href="{{ asset('/uploads/temporary/' . $pwdpinfo->edu_attach) }}"
                                                                                        target="blank"
                                                                                        style="max-width:100px;  padding-top:5%;">{{ $pwdpinfo->field_newvalue }}</a>
                                                                                @else
                                                                                    <img src="{{ asset('/uploads/temporary/' . $pwdpinfo->edu_attach) }}"
                                                                                        height="200" width="200"
                                                                                        title="Iframe Example"><br>
                                                                                    <a href="{{ asset('/uploads/temporary/' . $pwdpinfo->edu_attach) }}"
                                                                                        target="blank"
                                                                                        style="max-width:100px;  padding-top:5%;">{{ $pwdpinfo->edu_attach }}</a>
                                                                                @endif
                                                                            @elseif ($item == 'typeofd' || $item == 'causeofd' || $item == 'natureofd')
                                                                                <?php
                                                                                $extension = substr($pwdpinfo->med_attach, strpos($pwdpinfo->med_attach, '.') + 1);

                                                                                ?>
                                                                                @if ($extension == 'pdf')
                                                                                    <iframe
                                                                                        src="{{ asset('/uploads/temporary/' . $pwdpinfo->med_attach) }}"
                                                                                        height="200" width="200"
                                                                                        title="Iframe Example"></iframe><br>
                                                                                    <a href="{{ asset('/uploads/temporary/' . $pwdpinfo->med_attach) }}"
                                                                                        target="blank"
                                                                                        style="max-width:100px;  padding-top:5%;">{{ $pwdpinfo->med_attach }}</a>
                                                                                @else
                                                                                    <img src="{{ asset('/uploads/temporary/' . $pwdpinfo->med_attach) }}"
                                                                                        height="200" width="200"
                                                                                        title="Iframe Example"><br>
                                                                                    <a href="{{ asset('/uploads/temporary/' . $pwdpinfo->med_attach) }}"
                                                                                        target="blank"
                                                                                        style="max-width:100px;  padding-top:5%;">{{ $pwdpinfo->med_attach }}</a>
                                                                                @endif
                                                                            @elseif (
                                                                                $item == 'firstname' ||
                                                                                    $item == 'cnic' ||
                                                                                    $item == 'lastname' ||
                                                                                    $item == 'ppaddress' ||
                                                                                    $item == 'dob' ||
                                                                                    $item == 'image' ||
                                                                                    $item == 'father_spouse_name' ||
                                                                                    $item == 'gender')
                                                                                <?php
                                                                                if ($pwdpinfo->cnicf_attach == null) {
                                                                                    if ($pwdpinfo->bform_attach == null) {
                                                                                        $extension1 = '';
                                                                                        $extension2 = '';
                                                                                        $extension = '';
                                                                                        $extension3 = substr($pwdpinfo->bcertificate, strpos($pwdpinfo->bcertificate, '.') + 1);
                                                                                    } elseif ($pwdpinfo->bcertificate == null) {
                                                                                        $extension = substr($pwdpinfo->bform_attach, strpos($pwdpinfo->bform_attach, '.') + 1);
                                                                                        $extension1 = '';
                                                                                        $extension2 = '';
                                                                                        $extension3 = '';
                                                                                    }
                                                                                } elseif ($pwdpinfo->bform_attach == null) {
                                                                                    if ($pwdpinfo->cnicf_attach == null) {
                                                                                        $extension1 = '';
                                                                                        $extension2 = '';
                                                                                        $extension = '';
                                                                                        $extension3 = substr($pwdpinfo->bcertificate, strpos($pwdpinfo->bcertificate, '.') + 1);
                                                                                    } elseif ($pwdpinfo->bcertificate == null) {
                                                                                        $extension = '';
                                                                                        $extension3 = '';
                                                                                        $extension1 = substr($pwdpinfo->cnicf_attach, strpos($pwdpinfo->cnicf_attach, '.') + 1);

                                                                                        $extension2 = substr($pwdpinfo->cnicb_attach, strpos($pwdpinfo->cnicb_attach, '.') + 1);
                                                                                    }
                                                                                } else {
                                                                                    $extension1 = '';
                                                                                    $extension2 = '';
                                                                                    $extension = '';
                                                                                    $extension3 = substr($pwdpinfo->bcertificate, strpos($pwdpinfo->bcertificate, '.') + 1);
                                                                                }

                                                                                ?>
                                                                                @if ($extension != '')
                                                                                    @if ($extension == 'pdf')
                                                                                        <iframe
                                                                                            src="{{ asset('/uploads/temporary/' . $pwdpinfo->bform_attach) }}"
                                                                                            height="200" width="200"
                                                                                            title="Iframe Example"></iframe><br>
                                                                                        <a href="{{ asset('/uploads/temporary/' . $pwdpinfo->bform_attach) }}"
                                                                                            target="blank"
                                                                                            style="max-width:100px;  padding-top:5%;">{{ $pwdpinfo->field_newvalue }}</a>
                                                                                    @else
                                                                                        <img src="{{ asset('/uploads/temporary/' . $pwdpinfo->bform_attach) }}"
                                                                                            height="200" width="200"
                                                                                            title="Iframe Example"><br>
                                                                                        <a href="{{ asset('/uploads/temporary/' . $pwdpinfo->bform_attach) }}"
                                                                                            target="blank"
                                                                                            style="max-width:100px;  padding-top:5%;">{{ $pwdpinfo->bform_attach }}</a>
                                                                                    @endif
                                                                                @endif
                                                                                @if ($extension3 != '')
                                                                                    @if ($extension3 == 'pdf')
                                                                                        <iframe
                                                                                            src="{{ asset('/uploads/temporary/' . $pwdpinfo->bcertificate) }}"
                                                                                            height="200" width="200"
                                                                                            title="Iframe Example"></iframe><br>
                                                                                        <a href="{{ asset('/uploads/temporary/' . $pwdpinfo->bcertificate) }}"
                                                                                            target="blank"
                                                                                            style="max-width:100px;  padding-top:5%;">{{ $pwdpinfo->field_newvalue }}</a>
                                                                                    @else
                                                                                        <img src="{{ asset('/uploads/temporary/' . $pwdpinfo->bcertificate) }}"
                                                                                            height="200" width="200"
                                                                                            title="Iframe Example"><br>
                                                                                        <a href="{{ asset('/uploads/temporary/' . $pwdpinfo->bcertificate) }}"
                                                                                            target="blank"
                                                                                            style="max-width:100px;  padding-top:5%;">{{ $pwdpinfo->bcertificate }}</a>
                                                                                    @endif
                                                                                @endif
                                                                                @if ($extension1 != '' || $extension2 != '')
                                                                                    @if ($extension1 == 'pdf')
                                                                                        <iframe
                                                                                            src="{{ asset('/uploads/temporary/' . $pwdpinfo->cnicf_attach) }}"
                                                                                            height="200" width="200"
                                                                                            title="Iframe Example"></iframe><br>
                                                                                        <a href="{{ asset('/uploads/temporary/' . $pwdpinfo->cnicf_attach) }}"
                                                                                            target="blank"
                                                                                            style="max-width:100px;  padding-top:5%;">{{ $pwdpinfo->cnicf_attach }}</a>
                                                                                    @else
                                                                                        <img src="{{ asset('/uploads/temporary/' . $pwdpinfo->cnicf_attach) }}"
                                                                                            height="200" width="200"
                                                                                            title="Iframe Example"><br>
                                                                                        <a href="{{ asset('/uploads/temporary/' . $pwdpinfo->cnicf_attach) }}"
                                                                                            target="blank"
                                                                                            style="max-width:100px;  padding-top:5%;">{{ $pwdpinfo->cnicf_attach }}</a>
                                                                                    @endif
                                                                                    @if ($extension2 == 'pdf')
                                                                                        <iframe
                                                                                            src="{{ asset('/uploads/temporary/' . $pwdpinfo->cnicb_attach) }}"
                                                                                            height="200" width="200"
                                                                                            title="Iframe Example"></iframe><br>
                                                                                        <a href="{{ asset('/uploads/temporary/' . $pwdpinfo->cnicb_attach) }}"
                                                                                            target="blank"
                                                                                            style="max-width:100px;  padding-top:5%;">{{ $pwdpinfo->cnicb_attach }}</a>
                                                                                    @else
                                                                                        <img src="{{ asset('/uploads/temporary/' . $pwdpinfo->cnicb_attach) }}"
                                                                                            height="200" width="200"
                                                                                            title="Iframe Example"><br>
                                                                                        <a href="{{ asset('/uploads/temporary/' . $pwdpinfo->cnicb_attach) }}"
                                                                                            target="blank"
                                                                                            style="max-width:100px;  padding-top:5%;">{{ $pwdpinfo->cnicb_attach }}</a>
                                                                                    @endif
                                                                                @endif
                                                                            @elseif ($item == 'companyname' || $item == 'designation' || $item == 'jobto' || $item == 'jobfrom' || $item == 'jobtype')
                                                                                <?php
                                                                                $extension = substr($pwdpinfo->exp_attach, strpos($pwdpinfo->exp_attach, '.') + 1);

                                                                                ?>
                                                                                @if ($extension == 'pdf')
                                                                                    <iframe
                                                                                        src="{{ asset('/uploads/temporary/' . $pwdpinfo->exp_attach) }}"
                                                                                        height="200" width="200"
                                                                                        title="Iframe Example"></iframe><br>
                                                                                    <a href="{{ asset('/uploads/temporary/' . $pwdpinfo->exp_attach) }}"
                                                                                        target="blank"
                                                                                        style="max-width:100px;  padding-top:5%;">{{ $pwdpinfo->exp_attach }}</a>
                                                                                @else
                                                                                    <img src="{{ asset('/uploads/temporary/' . $pwdpinfo->exp_attach) }}"
                                                                                        height="200" width="200"
                                                                                        title="Iframe Example"><br>
                                                                                    <a href="{{ asset('/uploads/temporary/' . $pwdpinfo->exp_attach) }}"
                                                                                        target="blank"
                                                                                        style="max-width:100px;  padding-top:5%;">{{ $pwdpinfo->exp_attach }}</a>
                                                                                @endif
                                                                            @elseif($item == 'crms')
                                                                                <?php
                                                                                $extension = substr($pwdpinfo->bcertificate, strpos($pwdpinfo->bcertificate, '.') + 1);

                                                                                ?>
                                                                                @if ($extension == 'pdf')
                                                                                    <iframe
                                                                                        src="{{ asset('/uploads/temporary/' . $pwdpinfo->bcertificate) }}"
                                                                                        height="200" width="200"
                                                                                        title="Iframe Example"></iframe><br>
                                                                                    <a href="{{ asset('/uploads/temporary/' . $pwdpinfo->bcertificate) }}"
                                                                                        target="blank"
                                                                                        style="max-width:100px;  padding-top:5%;">{{ $pwdpinfo->bcertificate }}</a>
                                                                                @else
                                                                                    <img src="{{ asset('/uploads/temporary/' . $pwdpinfo->bcertificate) }}"
                                                                                        height="200" width="200"
                                                                                        title="Iframe Example"><br>
                                                                                    <a href="{{ asset('/uploads/temporary/' . $pwdpinfo->bcertificate) }}"
                                                                                        target="blank"
                                                                                        style="max-width:100px;  padding-top:5%;">{{ $pwdpinfo->bcertificate }}</a>
                                                                                @endif
                                                                            @endif
                                                                        @endif
                                                                    @endforeach
                                                                </td>
                                                                <td>
                                                                   @auth
                                                                        @if (auth()->user()->hasrole('Directorpcrdp'))
                                                                            @can('user-registration-list')
                                                                                <a
                                                                                    href="{{ route('user-registration.show', $pwdpinfo->pwdpinfo_id) }}">
                                                                                    <button class="button"
                                                                                        style="background-color:#008CBA; border-radius: 10px">View
                                                                                        Details</button></a>
                                                                            @endcan
                                                                            @can('assessmentreport-list')
                                                                                <a href="{{ route('assessmentreport.show', $pwdpinfo->pwdpinfo_id) }}">

                                                                                    <button class="button"
                                                                                        style="background-color:#008CBA; border-radius: 10px">View
                                                                                        Assessment Report</button></a>
                                                                            @endcan
                                                                        @endif
                                                                    @endauth
                                                                </td>
                                                                <?php
                                                                $i++;
                                                                ?>

                                                            </tr>
                                                        @endif
                                                    @endauth
                                                @empty
                                                    <li>No data found</li>
                                                @endforelse
                                            </tbody>
                                        </table>
                                        {{ $pwdpinfos->appends(request()->query())->links() }}
                                    </div>

                                </div>
                                </p>
                                &nbsp;
                            </div>
                        @endsection
                    </div>

                </div>
            </div>
</x-app-layout>
