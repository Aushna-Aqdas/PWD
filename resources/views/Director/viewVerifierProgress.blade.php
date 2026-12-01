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
                        <!DOCTYPE html>
                        <html lang="en">

                        <head>
                            <meta charset="UTF-8">
                            <meta name="viewport" content="width=device-width, initial-scale=1.0">
                            <link type="text/css"
                                href="{{ asset('http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600') }}"
                                rel='stylesheet'>
                            <link rel="stylesheet"
                                href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css"
                                integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh"
                                crossorigin="anonymous">
                            <link rel="stylesheet"
                                href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
                            <link rel="icon" type="image/x-icon" href="/images/BM/64.png" />
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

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
                                table {
                                    border-collapse: collapse;
                                    width: 100%;
                                }

                                th,
                                td {
                                    border: 1px solid black;
                                    padding: 8px;
                                    text-align: left;
                                }

                                th {
                                    background-color: #397a87;
                                    color: white;
                                }

                                .arrow {
                                    font-size: 10px;
                                }

                                #loader {
                                    border: 16px solid #f3f3f3;
                                    border-radius: 50%;
                                    border-top: 16px solid rgb(0, 145, 255);
                                    width: 120px;
                                    height: 120px;
                                    animation: spin 2s linear infinite;
                                    display: none;
                                    margin: auto;
                                }

                                table th {
                                    padding: 8px !important;
                                    font-size: 12px !important;
                                    font-family: 'Roboto', sans-serif !important;
                                }

                                table td {
                                    font-size: 12px !important;
                                    padding: 5px !important;
                                    margin: 0;
                                    font-family: 'Roboto', sans-serif !important;
                                }

                                h2 {
                                    padding: 10px 20px;
                                    border-radius: 5px;
                                    text-align: center;
                                    margin-bottom: 20px;
                                    margin-right: auto;
                                    margin-left: auto;
                                }
                            </style>
                        </head>

                        <body>
                            <div class="container-fluid mt-5">
                                <div class="row mt-2" style="margin-left:5px;display:flex;justify-content:flex-end;">
                                    <h2>Verifier Stats For District: {{ $districtName }}</h2>
                                    {{-- <a href="/director/daywise/himmatcardverificationstats" class="btn btn-succss"
                                        style="float: right; background:#39874e; color: white; border: none; margin-right: 16px;padding:5px;float: right;">
                                        Current Days Stats
                                    </a> --}}
                                    <button id="export-button"
                                        style="float: right; background:#395787; color: white; height:35px; border: none; margin-right: 16px;padding:5px;float: right;">
                                        Export to Excel
                                    </button>

                                    <button id="download-pdf"
                                        style="float: right;background:#395787 !important;color:white;border:none;margin-right:32px !important;padding:5px; height:35px;">Download
                                        PDF</button>
                                </div>

                                <div class="card mt-2" style="margin-bottom:100px;" id="content">
                                    <div style="width:100%;display:flex;flex-direction:row">
                                        <div class="col-md-12" style="margin:0;padding:0;">
                                            <div class="progresstable">
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>Verifier Name</th>
                                                            <th>Board</th>
                                                            <th>Total Assigned Pwds</th>
                                                            <th>Total PWD Verifications</th>
                                                            <th>Verified</th>
                                                            <th>Not Verified</th>
                                                            <th>In Progress</th>
                                                            <th>Not Found</th>
                                                            <th>Died</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($verifierStats as $stat)
                                                            <tr>
                                                                <td>{{ $stat->verifier_name }}</td>
                                                                <td>{{ $stat->board }}</td>
                                                                {{-- <td>123</td> --}}

                                                                <td>{{ $stat->TotalAssignedPwds }}</td>
                                                                <td>{{ $stat->TotalVerifications }}</td>
                                                                <td>{{ $stat->Verified }}</td>
                                                                <td>{{ $stat->NotVerified }}</td>
                                                                <td>{{ $stat->InProgress }}</td>
                                                                <td>{{ $stat->NotFound }}</td>
                                                                <td>{{ $stat->Died }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                                <div id="loader"></div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <script>
                                    document.getElementById('download-pdf').addEventListener('click', () => {
                                        const element = document.getElementById('content');
                                        const options = {
                                            margin: [0.3, 0, 0, 0],
                                            padding: [15, 5, 10, 5],
                                            filename: 'VerifierStats.pdf',
                                            image: {
                                                type: 'jpeg',
                                                quality: 1
                                            },
                                            html2canvas: {
                                                scale: 1.5
                                            },
                                            jsPDF: {
                                                unit: 'in',
                                                format: 'a4',
                                                orientation: 'portrait'
                                            }
                                        };

                                        const tdElements = element.querySelectorAll('td');
                                        const headElements = document.querySelectorAll('.heading');
                                        tdElements.forEach(td => {
                                            td.style.color = 'white';
                                        });

                                        setTimeout(() => {
                                            html2pdf().set(options).from(element).save();

                                            tdElements.forEach(td => {
                                                td.style.color = 'black';
                                            });

                                        }, 1000);

                                    });
                                </script>
                            </div>
                        </body>

                        </html>
                    @endsection
                </div>
            </div>
        </div>
</x-app-layout>
