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
                        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
                        <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
                        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

                        <!-- jQuery -->
                        <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

                        <!-- DataTables CSS -->
                        <link rel="stylesheet" type="text/css"
                            href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" />

                        <!-- DataTables JS -->
                        <script type="text/javascript" src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

                        <!-- FixedHeader (if used) -->
                        <link rel="stylesheet" type="text/css"
                            href="https://cdn.datatables.net/fixedheader/3.3.2/css/fixedHeader.dataTables.min.css" />
                        <script type="text/javascript" src="https://cdn.datatables.net/fixedheader/3.3.2/js/dataTables.fixedHeader.min.js">
                        </script>

                        <!-- Responsive (if used) -->
                        <link rel="stylesheet" type="text/css"
                            href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.dataTables.min.css" />
                        <script type="text/javascript" src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js">
                        </script>




                        <head>



                            @if (session('error'))
                                <div class="alert alert-danger" role="alert">
                                    {{ session('error') }}
                                </div>
                            @endif
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show auto-dismiss" role="alert">
                                    {{ session('success') }}
                                </div>
                            @endif



                            <div class="container ">
                                <div class="card m-5 p-5">

                                    <div class="row">
                                        <!-- Grid column -->

                                        <div class="col-md-12">

                                            <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">PWD'S For TOPUP</h1>

                                        </div>

                                        <!-- Grid column -->

                                    </div>
                                    <div class="row">
                                        <table id="usersTable" class="display cell-border">
                                            <thead>
                                                <tr>
                                                    <th>SR No</th>
                                                    <th>First Name <i class="fa fa-filter filter-icon" data-column="1"></i>
                                                    </th>
                                                    <th>Last Name <i class="fa fa-filter filter-icon" data-column="2"></i>
                                                    </th>
                                                    <th>CNIC <i class="fa fa-filter filter-icon" data-column="3"></i></th>
                                                    <th>Phone No <i class="fa fa-filter filter-icon" data-column="4"></i>
                                                    </th>
                                                    {{-- <th>Account No <i class="fa fa-filter filter-icon" data-column="5"></i>
                                                    </th> --}}
                                                    <th>View <i class="fa fa-filter filter-icon" data-column="6"></i></th>
                                                </tr>
                                                <!-- Filter Dropdowns -->
                                                <tr>
                                                    <td></td> <!-- Empty cell for SR No column -->
                                                    <td>
                                                        <div class="filter-dropdown" data-column="1">
                                                            <input type="text" class="dt-input"
                                                                placeholder="Search First Name">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="filter-dropdown" data-column="2">
                                                            <input type="text" class="dt-input"
                                                                placeholder="Search Last Name">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="filter-dropdown" data-column="3">
                                                            <input type="text" class="dt-input"
                                                                placeholder="Search CNIC">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="filter-dropdown" data-column="4">
                                                            <input type="text" class="dt-input"
                                                                placeholder="Search Phone">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="filter-dropdown" data-column="5">
                                                            <input type="text" class="dt-input"
                                                                placeholder="Search Account">
                                                        </div>
                                                    </td>
                                                    <td>
                                                    </td>
                                                </tr>
                                            </thead>

                                            <tfoot>
                                                <tr>
                                                    <th>SR No</th>
                                                    <th>First Name</th>
                                                    <th>Last Name</th>
                                                    <th>CNIC</th>
                                                    <th>Phone No</th>
                                                    <th>Account No</th>
                                                    <th>View</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>


                            <script>
                                function handleButtonClick(id) {
                                    alert("Button clicked for ID: " + id);
                                    // Add your custom logic here
                                }

                                //SHOWING ALL USERS
                                $(document).ready(function() {

                                    var table = $('#usersTable').DataTable({
                                        orderCellsTop: true,
                                        fixedHeader: true,
                                        processing: true,
                                        serverSide: true,
                                        ajax: {
                                            "url": "/director/himmatcard/getHcbopRegistrations",
                                            "type": "GET",
                                            "error": function(xhr, error, thrown) {
                                                alert("Error: " + xhr.status + " " + thrown);
                                                console.log(xhr.responseText); // Log the full server response for debugging
                                            }
                                        },
                                        columns: [{
                                                "data": null,
                                                "orderable": false,
                                                "searchable": false,
                                                "render": function(data, type, row, meta) {
                                                    return meta.row + meta.settings._iDisplayStart + 1;

                                                }
                                            },
                                            {
                                                "data": "firstname"
                                            },
                                            {
                                                "data": "lastname"
                                            },
                                            {
                                                "data": "cnic"
                                            },
                                            {
                                                "data": "phone"
                                            },
                                            // {
                                            //     "data": "account_no"
                                            // }
                                            {
                                                "data": null, // This column is used for the button
                                                "orderable": false,
                                                "searchable": false,
                                                "render": function(data, type, row, meta) {
                                                    // Replace the URL or data attributes as needed
                                                    return '<a class="btn btn-primary btn-sm" href="/changing/' + row.id +
                                                        '" >View</a>';
                                                }
                                            }
                                        ],
                                        initComplete: function() {
                                            var api = this.api();

                                            // For each column
                                            api.columns().eq(0).each(function(colIdx) {
                                                var filterDropdown = $('.filter-dropdown[data-column="' + colIdx +
                                                '"]');

                                                // Prevent sorting when filter icon is clicked
                                                $('.filter-icon[data-column="' + colIdx + '"]').on('click', function(
                                                e) {
                                                    e
                                                .stopPropagation(); // Prevent the click event from triggering column sorting

                                                    // Hide all other filter dropdowns
                                                    $('.filter-dropdown').not(filterDropdown).hide();

                                                    // Toggle current filter dropdown
                                                    filterDropdown.toggle();

                                                    // Focus on input if shown
                                                    if (filterDropdown.is(':visible')) {
                                                        filterDropdown.find('input').focus();
                                                    }
                                                });

                                                // On input change
                                                filterDropdown.find('.dt-input').on('keyup change', function() {
                                                    api.column(colIdx).search(this.value).draw();
                                                });

                                                // Hide dropdown on click outside
                                                $(document).on('click', function(e) {
                                                    if (!$(e.target).closest('.filter-dropdown, .filter-icon')
                                                        .length) {
                                                        $('.filter-dropdown').hide();
                                                    }
                                                });
                                            });
                                        }
                                    });

                                    // Prevent sorting when clicking on the filter icon
                                    $('#usersTable thead th').on('click', function(e) {
                                        if ($(e.target).hasClass('filter-icon')) {
                                            e.stopImmediatePropagation();
                                        }
                                    });


                                });
                            </script>
                        @endsection

</x-app-layout>
