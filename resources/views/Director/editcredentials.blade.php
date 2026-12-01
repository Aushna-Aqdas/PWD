<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User Credentials</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
    <!-- DevExtreme CSS -->
    <link rel="stylesheet" href="https://cdn3.devexpress.com/jslib/23.1.3/css/dx.light.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 30px 20px;
        }

        .container-custom {
            margin: 0 auto;
            width: 100%;
            max-width: 1400px;
        }

        .header {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #3d6ab8 100%);
            color: white;
            padding: 32px 40px;
            border-radius: 16px;
            margin-bottom: 30px;
            box-shadow: 0 8px 24px rgba(30, 60, 114, 0.25);
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            transform: translate(30%, -30%);
        }

        .header-content {
            position: relative;
            z-index: 1;
        }

        .header h1 {
            font-size: 28px;
            font-weight: 600;
            margin: 0 0 8px 0;
            letter-spacing: -0.5px;
        }

        .header-subtitle {
            font-size: 14px;
            opacity: 0.9;
            margin: 0;
        }

        .user-count-badge {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 12px 24px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 16px;
            font-weight: 500;
        }

        .user-count-badge i {
            font-size: 20px;
        }

        .filters-section {
            background: white;
            padding: 24px 28px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            margin-bottom: 24px;
        }

        .filter-row {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: flex-end;
        }

        .filter-group {
            flex: 1;
            min-width: 200px;
        }

        .filter-group label {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
            font-size: 14px;
            display: block;
        }

        .filter-select {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s ease;
            background-color: white;
        }

        .filter-select:focus {
            border-color: #3d6ab8;
            box-shadow: 0 0 0 4px rgba(61, 106, 184, 0.1);
            outline: none;
        }

        .filter-actions {
            display: flex;
            gap: 10px;
        }

        .btn-filter {
            background: linear-gradient(135deg, #3d6ab8 0%, #2a5298 100%);
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            color: white;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 6px rgba(61, 106, 184, 0.3);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-filter:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(61, 106, 184, 0.4);
        }

        .btn-reset {
            background: #6c757d;
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            color: white;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s ease;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-reset:hover {
            background: #5a6268;
            transform: translateY(-2px);
            color: white;
        }

        .search-section {
            background: white;
            padding: 20px 28px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            margin-bottom: 24px;
        }

        .search-input-wrapper {
            position: relative;
            max-width: 500px;
        }

        .search-input-wrapper i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            font-size: 16px;
        }

        .search-input-wrapper input {
            padding: 14px 18px 14px 48px;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s ease;
            width: 100%;
        }

        .search-input-wrapper input:focus {
            border-color: #3d6ab8;
            box-shadow: 0 0 0 4px rgba(61, 106, 184, 0.1);
            outline: none;
        }

        #dataGridContainer {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            padding: 24px;
            overflow-x: auto;
            min-height: 400px;
        }

        .dx-datagrid {
            border-radius: 8px;
            overflow: visible;
            min-width: 100%;
        }

        .dx-datagrid-content {
            overflow: visible !important;
        }

        .dx-datagrid-headers {
            background: #f8f9fa;
            font-weight: 600;
            color: #2c3e50;
        }

        .dx-datagrid-rowsview .dx-row {
            border-bottom: 1px solid #f1f3f5;
        }

        .dx-datagrid-rowsview .dx-row:hover {
            background-color: #f8f9fa;
        }

        .badge {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0.3px;
            margin: 2px;
            display: inline-block;
        }

        .btn-edit {
            background: linear-gradient(135deg, #3d6ab8 0%, #2a5298 100%);
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            font-size: 13px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 6px rgba(61, 106, 184, 0.3);
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-edit:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(61, 106, 184, 0.4);
            color: white;
        }

        .pagination-section {
            background: white;
            padding: 20px 28px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            margin-top: 24px;
        }

        .pagination-info {
            color: #6c757d;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .pagination {
            gap: 6px;
        }

        .page-item .page-link {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 8px 14px;
            color: #495057;
            font-weight: 500;
            transition: all 0.3s ease;
            margin: 0 2px;
            text-decoration: none;
        }

        .page-item .page-link:hover {
            background: #f8f9fa;
            border-color: #3d6ab8;
            color: #3d6ab8;
        }

        .page-item.active .page-link {
            background: linear-gradient(135deg, #3d6ab8 0%, #2a5298 100%);
            border-color: #3d6ab8;
            box-shadow: 0 2px 8px rgba(61, 106, 184, 0.3);
        }

        .page-item.disabled .page-link {
            background: #f8f9fa;
            border-color: #e9ecef;
            opacity: 0.6;
        }

        .role-container {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }

        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            display: none;
        }

        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #3d6ab8;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @media (max-width: 768px) {
            body {
                padding: 15px 10px;
            }

            .header {
                padding: 24px 20px;
            }

            .header h1 {
                font-size: 22px;
            }

            .filters-section,
            .search-section {
                padding: 20px;
            }

            #dataGridContainer {
                padding: 16px;
            }

            .pagination-section {
                padding: 16px 20px;
            }

            .filter-row {
                flex-direction: column;
            }

            .filter-group {
                min-width: 100%;
            }

            .filter-actions {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>

<body>
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner"></div>
    </div>

    <div class="container-custom">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <div class="row align-items-center">
                    <div class="col-lg-8 mb-3 mb-lg-0">
                        <h1>
                            <i class="fas fa-user-edit me-2"></i>User Credentials Management
                        </h1>
                        <p class="header-subtitle">Manage and edit user information and roles</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <div class="user-count-badge">
                            <i class="fas fa-users"></i>
                            <span>{{ $data->total() }} Total Users</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters Section -->
        <form method="GET" action="{{ route('Director.editcredentials') }}" id="filterForm">
            <div class="filters-section">
                <div class="filter-row">
                    <div class="filter-group">
                        <label for="district">
                            <i class="fas fa-city"></i> Filter by District
                        </label>
                        <select name="district" id="district" class="filter-select" onchange="loadBoardsByDistrict(this.value)">
                            <option value="">All Districts</option>
                            @foreach($districts as $id => $name)
                                <option value="{{ $id }}" {{ request('district') == $id ? 'selected' : '' }}>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="board">
                            <i class="fas fa-school"></i> Filter by Board
                        </label>
                        <select name="board" id="board" class="filter-select">
                            <option value="">All Boards</option>
                            @foreach($boards as $id => $name)
                                <option value="{{ $id }}" {{ request('board') == $id ? 'selected' : '' }}>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="btn-filter">
                            <i class="fas fa-filter"></i> Apply Filters
                        </button>
                        <a href="{{ route('Director.editcredentials') }}" class="btn-reset">
                            <i class="fas fa-undo"></i> Reset
                        </a>
                    </div>
                </div>
            </div>
        </form>

        <!-- Search Section -->
        <div class="search-section">
            <div class="row align-items-center">
                <div class="col-12">
                    <div class="search-input-wrapper">
                        <i class="fas fa-search"></i>
                        <input type="text" id="globalSearch" class="form-control"
                            placeholder="Search by name, email, phone, or CNIC...">
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Grid Container -->
        <div id="dataGridContainer"></div>

        <!-- Pagination Section -->
        <div class="pagination-section">
            <div class="row align-items-center">
                <div class="col-md-6 mb-3 mb-md-0">
                    <div class="pagination-info">
                        <i class="fas fa-info-circle"></i>
                        <span>Showing {{ $data->firstItem() }} to {{ $data->lastItem() }} of {{ $data->total() }}
                            entries</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <nav class="float-md-end">
                        <ul class="pagination pagination-sm mb-0">
                            @if ($data->onFirstPage())
                                <li class="page-item disabled">
                                    <span class="page-link"><i class="fas fa-chevron-left"></i></span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $data->previousPageUrl() }}"><i
                                            class="fas fa-chevron-left"></i></a>
                                </li>
                            @endif

                            @php
                                $current = $data->currentPage();
                                $last = $data->lastPage();
                                $start = max($current - 2, 1);
                                $end = min($current + 2, $last);
                            @endphp

                            @if ($start > 1)
                                <li class="page-item"><a class="page-link" href="{{ $data->url(1) }}">1</a></li>
                                @if ($start > 2)
                                    <li class="page-item disabled"><span class="page-link">...</span></li>
                                @endif
                            @endif

                            @for ($page = $start; $page <= $end; $page++)
                                @if ($page == $current)
                                    <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                                @else
                                    <li class="page-item"><a class="page-link"
                                            href="{{ $data->url($page) }}">{{ $page }}</a></li>
                                @endif
                            @endfor

                            @if ($end < $last)
                                @if ($end < $last - 1)
                                    <li class="page-item disabled"><span class="page-link">...</span></li>
                                @endif
                                <li class="page-item"><a class="page-link"
                                        href="{{ $data->url($last) }}">{{ $last }}</a></li>
                            @endif

                            @if ($data->hasMorePages())
                                <li class="page-item">
                                    <a class="page-link" href="{{ $data->nextPageUrl() }}"><i
                                            class="fas fa-chevron-right"></i></a>
                                </li>
                            @else
                                <li class="page-item disabled">
                                    <span class="page-link"><i class="fas fa-chevron-right"></i></span>
                                </li>
                                
                            @endif
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn3.devexpress.com/jslib/23.1.3/js/dx.all.js"></script>

    <script>
        $(document).ready(function() {
            // Prepare data for DevExtreme DataGrid
            const usersData = @json($data->items());

            // Initialize DevExtreme DataGrid
            const dataGrid = $('#dataGridContainer').dxDataGrid({
                dataSource: usersData,
                keyExpr: 'id',
                showBorders: true,
                rowAlternationEnabled: true,
                allowColumnReordering: true,
                allowColumnResizing: true,
                columnAutoWidth: false,
                width: '100%',
                scrolling: {
                    mode: 'standard',
                    showScrollbar: 'always',
                    useNative: true
                },
                searchPanel: {
                    visible: true,
                    placeholder: 'Search...'
                },
                headerFilter: {
                    visible: true
                },
                filterRow: {
                    visible: true
                },
                columns: [
                    {
                        caption: '#',
                        width: 60,
                        fixed: true,
                        fixedPosition: 'left',
                        cellTemplate: function(container, options) {
                            const pageNumber = {{ $data->currentPage() }};
                            const perPage = {{ $data->perPage() }};
                            const rowNumber = (pageNumber - 1) * perPage + options.rowIndex + 1;
                            $('<div>')
                                .text(rowNumber)
                                .css({
                                    textAlign: 'center',
                                    fontWeight: '600',
                                    color: '#6c757d'
                                })
                                .appendTo(container);
                        }
                    },
                    {
                        caption: 'Name',
                        dataField: 'name',
                        width: 200,
                        minWidth: 150
                    },
                    {
                        caption: 'Email',
                        dataField: 'email',
                        width: 250,
                        minWidth: 200
                    },
                    {
                        caption: 'Phone',
                        dataField: 'phoneno',
                        width: 150,
                        minWidth: 120
                    },
                    {
                        caption: 'CNIC',
                        dataField: 'cnic',
                        width: 160,
                        minWidth: 140
                    },

                    {
                        caption: 'Roles',
                        width: 150,
                        minWidth: 180,
                        cellTemplate: function(container, options) {
                            const roleNames = options.data.role_names;
                            if (roleNames) {
                                const roleContainer = $('<div>').addClass('role-container');
                                const rolesArray = roleNames.split(', ');

                                rolesArray.forEach(roleName => {
                                    $('<span>')
                                        .addClass('badge')
                                        .css({
                                            backgroundColor: getRoleColor(roleName),
                                            color: 'white'
                                        })
                                        .text(roleName)
                                        .appendTo(roleContainer);
                                });

                                container.append(roleContainer);
                            } else {
                                $('<span>')
                                    .addClass('badge')
                                    .css({
                                        backgroundColor: '#6c757d',
                                        color: 'white'
                                    })
                                    .text('No Role')
                                    .appendTo(container);
                            }
                        }
                    },
                    {
                        caption: 'Action',
                        width: 120,
                        minWidth: 100,
                        fixed: true,
                        fixedPosition: 'right',
                        cellTemplate: function(container, options) {
                            $('<a>')
                                .addClass('btn-edit')
                                .attr('href', '/Director/edit-user-credentials/' + options.data.id)
                                .html('<i class="fas fa-edit me-1"></i> Edit')
                                .appendTo(container);
                        }
                    }
                ]
            }).dxDataGrid('instance');

            // Helper function to assign colors to roles
            function getRoleColor(roleName) {
                const colorMap = {
                    'Admin': '#dc3545',
                    'Super Admin': '#dc3545',
                    'User': '#28a745',
                    'Editor': '#17a2b8',
                    'Viewer': '#6c757d',
                    'Manager': '#ffc107',
                    'Director': '#007bff',
                    'Staff': '#20c997'
                };

                return colorMap[roleName] || '#6c757d';
            }

            // Global search
            $('#globalSearch').on('keyup', function() {
                dataGrid.searchByText(this.value);
            });

            // Function to load boards based on selected district
            window.loadBoardsByDistrict = function(districtId) {
                const boardSelect = $('#board');

                if (!districtId) {
                    boardSelect.html('<option value="">All Boards</option>');
                    @foreach($boards as $id => $name)
                        boardSelect.append('<option value="{{ $id }}">{{ $name }}</option>');
                    @endforeach
                    return;
                }

                // Show loading
                boardSelect.html('<option value="">Loading boards...</option>');

                // AJAX call to get boards for selected district
                $.ajax({
                    url: '{{ route("Director.getBoardsByDistrict") }}',
                    type: 'GET',
                    data: {
                        district_id: districtId
                    },
                    success: function(response) {
                        if (response.boards && Object.keys(response.boards).length > 0) {
                            let options = '<option value="">All Boards</option>';
                            $.each(response.boards, function(id, name) {
                                options += `<option value="${id}">${name}</option>`;
                            });
                            boardSelect.html(options);
                        } else {
                            boardSelect.html('<option value="">No boards found for this district</option>');
                        }
                    },
                    error: function() {
                        boardSelect.html('<option value="">Error loading boards</option>');
                    }
                });
            };

            // Show loading on form submit
            $('#filterForm').on('submit', function() {
                $('#loadingOverlay').fadeIn();
            });

            // Hide loading when page loads
            $('#loadingOverlay').fadeOut();

            // Initialize boards if district is selected on page load
            @if(request('district'))
                setTimeout(function() {
                    loadBoardsByDistrict({{ request('district') }});
                }, 500);
            @endif
        });
    </script>
</body>
</html>
