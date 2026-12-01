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
            <meta charset="UTF-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Document</title>
            <link rel="stylesheet" href="{{asset('css/Bootstrap1.css')}}">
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

        <body>
            <?php

            $i = 1;

            ?>

            <div style="background-color:#0E3E65" class="container mt-4">









                <div class="card mb-4">

                    <div class="card-body">

                        <!-- Grid row -->

                        <div class="row">

                            <!-- Grid column -->

                            <div class="col-md-12">

                                <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">Applications Accepted By DD DRTC </h1>

                            </div>

                            <!-- Grid column -->

                        </div>

                        <!-- Grid row -->


                        <div class="table-responsive">
                            <table class="table table-responsive table-bordered red-border text-center">

                                <thead>

                                    <tr>

                                        <th style="color:white;background-color:#0E3E65;">#</th>

                                        <th style="color:white;background-color:#0E3E65;">Name</th>

                                        <th style="color:white;background-color:#0E3E65;">Father/Spouse Name</th>

                                        <th style="color:white;background-color:#0E3E65;">PCRDP#</th>
                                        <th style="color:white;background-color:#0E3E65;">Fit-To-Work(Yes/No)</th>
                                        <th style="color:white;background-color:#0E3E65;">Status By SWO</th>
                                        <th style="color:white;background-color:#0E3E65;">Status By DD DRTC</th>

                                        <th style="color:white;background-color:#0E3E65;">Attached Scan Copy of Cheque</th>
                                        <th style="color:white;background-color:#0E3E65;"></th>
                                    </tr>

                                </thead>





                                <tbody>



                                    @forelse($pwdpinfos as $pwdpinfo)
                                    @if(auth()->user()->district == $pwdpinfo->district)
                                    <tr>



                                        <th>{{$i}}</th>

                                        <td>{{$pwdpinfo->firstname}} {{$pwdpinfo->lastname}}</a></td>

                                        <td>{{$pwdpinfo->father_spouse_name}}</a></td>

                                        <td>{{$pwdpinfo->regnum}}</a></td>

                                        <td>{{$pwdpinfo->fittowork}}</a></td>
                                        <td>{{$pwdpinfo->status}}</a></td>
                                        <td>{{$pwdpinfo->status1}}</a> <a href="/Drtc.final/{{$pwdpinfo->pwdpinfos_id}}">
                                                <button class="button" style="border:0px;width:30%;"><B><i class="fas fa-info-circle"></i></B></button></a>
                                        </td>
                                        <form action="/DrtcAccepted/{{$pwdpinfo->id}}" method="post" enctype="multipart/form-data">
                                            @method('patch')
                                            @csrf

                                            <td>
                                                <input type="hidden" name="phone" id="phone" class="form-control" value="{{$pwdpinfo->phone}}">

                                                <input type="file" id="chk_{{ $loop->index }}" name="chk" value="{{ old('chk') }}" accept=".png,.jpg,.jpeg,.pdf" onchange="validateFile(event, 'chk_{{ $loop->index }}')" />


                                            </td>
                                            <td>
                                                <button type="submitt" style="width:100%;" class="btn btn-success"><i class="fas fa-check-circle"></i></button>


                                            </td>
                                        </form>
                                        <div>
                                            <?php $i++; ?>

                                    </tr>


                                    @endif
                                    @empty



                                    <li>No data found</li>

                                    @endforelse

                                </tbody>



                            </table>
                        </div>

                        <script>
                            function validateFile(event, fileId) {
                                const fileInputMedicalReport = document.getElementById(fileId);
                                const MedicalReportfile = fileInputMedicalReport.files[0];
                                

                                if (MedicalReportfile) {
                                    const fileType = MedicalReportfile.type;
                                    const validTypes = ['image/png', 'image/jpeg', 'image/jpg' , 'application/pdf'];
                                    if (!validTypes.includes(fileType)) {
                                        alert('Invalid file type. Only PDF, JPEG, JPG, and PNG are allowed.');
                                        event.preventDefault();
                                        fileInputMedicalReport.value = '';
                                        return false;
                                    }
                                }

                                return true;
                            }
                        </script>
        </body>
        @endsection


</x-app-layout>