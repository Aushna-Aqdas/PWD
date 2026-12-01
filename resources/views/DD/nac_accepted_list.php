<x-app-layout>
    <x-slot name="header"></x-slot>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('') }}</h2>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                @section('content')
                    <head>
                        <meta charset="UTF-8" />
                        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
                        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                        <title>Approved Applicants</title>
                        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" />
                        <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet" />
                        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>
                        <link rel="stylesheet" href="/css/style1.css">
                    </head>

                    <body>
                        <div class="app-layout-container d-flex flex-column min-vh-100">
                            <div class="main-content flex-grow-1 d-flex justify-content-center align-items-center">
                                <div class="row custom-row justify-content-center align-items-center" style="width: 100%;">
                                    <div class="col-md-12">
                                        <div class="card" style="margin: 0 15px;">
                                            <div class="card-body" style="padding: 20px;">
                                                <h2 class="card-title mb-4 text-center" style="font-weight: 600;">Approved Applicants</h2>
                                                @if (session('error'))
                                                    <div class="alert alert-danger">{{ session('error') }}</div>
                                                @endif
                                                <div class="dx-viewport demo-container" style="display: flex; justify-content-center; align-items: center;">
                                                    <div class="table-responsive p-0 m-0" id="dataGridContainer" style="width: 100%; max-width: 1200px;"></div>
                                                </div>
                                                <div class="mt-4 text-center">
                                                    <a href="{{ route('nac') }}" class="btn bulk-btn">Back to NAC</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="footer box d-flex justify-content-center align-items-center">
                                <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" />
                                <small style="margin-top: 15px; display: block;"><b>A Project of Government of Punjab</b></small>
                                <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" />
                            </div>
                        </div>

                        <style>
                            .app-layout-container { background: linear-gradient(135deg, #4a7bcb 0%, #2a498a 100%); min-height: 100vh; }
                            .card { background: linear-gradient(145deg, #ffffff, #e6f0fa); border-radius: 15px; box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2); }
                            .card-body { text-align: center; }
                            .footer { background: linear-gradient(to right, #e9ecef, #f8f9fa); padding: 20px; }
                            .dx-datagrid-headers .dx-header-row { background: linear-gradient(to right, #4a7bcb, #2a498a) !important; color: white !important; }
                            .bulk-btn { height: 40px; background: linear-gradient(to right, #007bff, #0056b3); color: white; border: none; border-radius: 5px; }
                            .bulk-btn:hover { background: linear-gradient(to right, #0056b3, #003d82); }
                        </style>

                        <script>
                            $(document).ready(function() {
                                const approvedApplicants = @json($approvedApplicants);

                                $('#dataGridContainer').dxDataGrid({
                                    dataSource: approvedApplicants,
                                    paging: { pageSize: 10 },
                                    pager: { showPageSizeSelector: true, allowedPageSizes: [10, 25, 50] },
                                    searchPanel: { visible: true },
                                    showBorders: true,
                                    columns: [
                                        { dataField: 'name', caption: 'Name', alignment: 'center' },
                                        { dataField: 'cnic', caption: 'CNIC', alignment: 'center' },
                                        { dataField: 'phone', caption: 'Phone', alignment: 'center' },
                                        { dataField: 'district_name', caption: 'District', alignment: 'center' },
                                        { dataField: 'tehsil_name', caption: 'Tehsil', alignment: 'center' },
                                        { caption: 'Action', alignment: 'center', cellTemplate: function(container, options) {
                                            $('<a>').addClass('btn btn-primary btn-sm').text('Assessment').attr('href', '{{ route("nac.assessment", "") }}/' + options.data.applicant_id).appendTo(container);
                                        }}
                                    ]
                                });
                            });
                        </script>
                    </body>
                @endsection
            </div>
        </div>
    </div>
</x-app-layout>
