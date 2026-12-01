<x-app-layout>
    <x-slot name="header">
        <meta name="csrf-token" content="{{ csrf_token() }}">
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
                                <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
                                <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
                                <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
                                <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.0.0/jspdf.umd.min.js"></script>
                                <link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
                                <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css"
                                    rel="stylesheet" />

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
                                    .body{
                                        position: relative;
                                    }
                                    .loader {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.8); /* Semi-transparent background */
            display: none; 
            justify-content: center;
            align-items: center;
            z-index: 9999; /* Ensure loader is on top */
        }
        /* Loader styles */
        .spinner {
            position: absolute;
            top:50%;
            left:50%;
            transform: translate(-50%,-50%);
            width: 50px;
            height: 50px;
            border: 5px solid #3498db; /* Border color */
            border-top: 5px solid transparent; /* Top border transparent */
            border-radius: 50%;
            animation: spin 0.8s linear infinite; /* Spin animation */
        }
        /* Spin animation */
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
                                </style>
                            </head>

                            </header>

                            <div class="container-fluid mt-4">
                                <div class="card mb-4">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <h1 class="pt-3 text-center font-bold font-up danger-text">
                                                   TOP-UP FOR PWDs 
                                                </h1>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col pt-4 pl-4">
                                                <p><strong>Note:</strong> If you press 'Yes' for this person, they will be allocated funds, and if you press 'No', it will be rejected on your end.</p>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-2 pt-4 pl-4">
                                                <button class="form-control bg-primary text-light" id="submit">Submit</button>
                                            </div>
                                        </div>
                                        <div class="loader" id="loader">
                                            <div class="spinner"></div>
                                        </div>                                       
                                        <div class="dx-viewport demo-container"
                                            style="display: flex; justify-content: center; align-items: center;margin-top:-35px;">
                                            <div class="table-responsive p-0 m-4" id="gridContainer">
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                </p>
                                &nbsp;
                            </div>

                            <div class="modal fade" id="myModal" tabindex="-1" role="dialog"
                                aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="myModalLabel"><strong>Top-up Verification</strong></h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <form id="detailsForm">
                                                <input type="hidden" id="pwdpinfos_id" name="pwdpinfos_id">
                                                <p><strong>Note:</strong> If you press 'Yes' for this person, they will be allocated funds, and if you press 'No', it will be rejected on your end.</p>
                                                <div class="form-group">
                                                    
                                                    <label for="director_verification"><strong>Director verification</strong></label>
                                                    <div>
                                                        <label><input type="radio" name="director_verification" value="yes"> Yes
                                                        </label>
                                                        <label><input type="radio" name="director_verification" value="no"> No
                                                        </label>
                                                    </div>
                                                </div>
                                                
                                                <button type="submit" class="btn btn-primary">Submit</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <script src="https://code.jquery.com/qunit/qunit-2.16.0.js"></script>
                            <script src="https://code.jquery.com/jquery-3.6.0.min.js"
                                integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>
                            <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

                            <script>
                                window.onresize = function() {
                                    window.location.reload()
                                }
                            </script>
                            <style>
                                .bullet {
                                    background-color: #cfdaf5;
                                }
                            </style>
                            <script>
                                let users = {};
                                console.log(@json($hc_accounts));
                                const dataGrid = $('#gridContainer').dxDataGrid({
                                    dataSource: @json($hc_accounts),
                                    
                                    paging: {
                                        pageSize: 10,
                                    },
                                    pager: {
                                        showPageSizeSelector: true,
                                        allowedPageSizes: [10, 25, 50, 100],
                                    },
                                    remoteOperations: false,
                                    searchPanel: {
                                        visible: true,
                                        highlightCaseSensitive: true,
                                    },
                                    groupPanel: {
                                        visible: false
                                    },
                                    grouping: {
                                        autoExpandAll: false,
                                    },
                                    allowColumnReordering: true,
                                    rowAlternationEnabled: true,
                                    showBorders: true,

                                    columns: [{
                                            caption: 'Sr. No.',
                                            alignment: 'center',
                                            cssClass: 'bullet',
                                            width: 60,
                                            cellTemplate: function(container, options) {
                                                var pageIndex = dataGrid.pageIndex();
                                                var pageSize = dataGrid.pageSize();
                                                var rowIndex = (pageIndex * pageSize) + options.rowIndex + 1;
                                                $('<div>')
                                                    .text(rowIndex)
                                                    .appendTo(container);
                                            }
                                        },
                                        {
                                            alignment: 'center',
                                            caption: 'Name',
                                            // width: 110,
                                            calculateCellValue: function(data) {

                                                return data.name;
                                            },
                                            cssClass: 'bullet',
                                            cellTemplate: function(container, options) {
                                                $('<div>')
                                                    .text(options.value)
                                                    .css({
                                                        whiteSpace: 'normal',
                                                        overflow: 'visible',
                                                        textOverflow: 'unset'
                                                    })
                                                    .appendTo(container);
                                            }
                                        },
                                        {
                                            caption: 'Father Spouse Name',
                                            alignment: 'center',
                                            cssClass: 'bullet',
                                            // width: 80,
                                            calculateCellValue: function(data) {
                                                return data.father_spouse_name;
                                            },
                                            cellTemplate: function(container, options) {
                                                $('<div>')
                                                    .text(options.value)
                                                    .css({
                                                        whiteSpace: 'normal',
                                                        overflow: 'visible',
                                                        textOverflow: 'unset'
                                                    })
                                                    .appendTo(container);
                                            }
                                        },
                                        {
                                            dataField: 'cnic',
                                            caption: 'CNIC',
                                            dataType: 'string',
                                            alignment: 'center',
                                            allowGrouping: false,
                                            cssClass: 'bullet',
                                            // width: 112,
                                            cellTemplate: function(container, options) {
                                                $('<div>')
                                                    .text(options.value)
                                                    .css({
                                                        whiteSpace: 'normal',
                                                        overflow: 'visible',
                                                        textOverflow: 'unset'
                                                    })
                                                    .appendTo(container);
                                            }
                                        },
                                        {
                                            dataField: 'account_no',
                                            caption: 'Account No',
                                            dataType: 'string',
                                            alignment: 'center',
                                            allowGrouping: false,
                                            cssClass: 'bullet',
                                            // width: 112,
                                            cellTemplate: function(container, options) {
                                                $('<div>')
                                                    .text(options.value)
                                                    .css({
                                                        whiteSpace: 'normal',
                                                        overflow: 'visible',
                                                        textOverflow: 'unset'
                                                    })
                                                    .appendTo(container);
                                            }
                                        },
                                        {
                                            dataField: 'district',
                                            caption: 'District',
                                            dataType: 'string',
                                            alignment: 'center',
                                            allowGrouping: false,
                                            cssClass: 'bullet',
                                            // width: 112,
                                            cellTemplate: function(container, options) {
                                                $('<div>')
                                                    .text(options.value)
                                                    .css({
                                                        whiteSpace: 'normal',
                                                        overflow: 'visible',
                                                        textOverflow: 'unset'
                                                    })
                                                    .appendTo(container);
                                            }
                                        },
                                        {
                                            caption: 'Actions',
                                            alignment: 'center',
                                            cssClass: 'bullet',
                                            headerCellTemplate: function(headerContainer) {
                                                // Create 'Select All' checkbox
                                                const selectAllCheckbox = $('<input type="checkbox" class="select-all-checkbox">');
                                                const label = $('<label class="form-check-label ml-2">').text('Select All');

                                                // Append checkbox and label to header
                                                headerContainer.append(selectAllCheckbox).append(label);

                                                // Handle the select all checkbox logic
                                                selectAllCheckbox.on('change', function() {
                                                    const isChecked = this.checked;
                                                    const dataSource = @json($hc_accounts); // Getting all items in the data grid
                                                    
                                                    // Iterate over each item in the data source
                                                    dataSource.forEach(item => {
                                                        // Push the pwdpinfos_id to users array with value 'Yes'
                                                        if (isChecked) {
                                                            users[item.pwdpinfos_id] = 'Yes'; // Store state as 'Yes'
                                                        } else {
                                                            delete users[item.pwdpinfos_id]; // Remove from users if unchecked
                                                        }
                                                    });
                                                    console.log(Object.keys(users).length,'users');
                                                   
                                                    console.log(dataSource,'datasource');
                                                    
            
                                                        $('.yes_checkbox').prop('checked', isChecked).trigger('change');

                                                });
                                            },
                                            cellTemplate: function(container, options) {
                                                // var addDetailsButton = $('<button class="btn btn-sm btn-primary">')
                                                //     .text('Add Details')
                                                //     .on('click', function() {
                                                //         // alert(JSON.stringify(options.data, null, 2));
                                                //         openModal(options.data.account_no, options.data.name, options.data
                                                //             .pwdpinfos_id);
                                                //     });
                                                // container.append(addDetailsButton);
                                                var yesCheckbox = $('<input type="checkbox" class="form-check-input yes_checkbox" name="yesNoOption">')
                                                    .val('Yes');

                                                // Create 'No' checkbox
                                                var noCheckbox = $('<input type="checkbox" class="form-check-input" name="yesNoOption">')
                                                    .val('No');

                                                // Add labels for the checkboxes
                                                var yesLabel = $('<label class="form-check-label mr-5">').text('Yes');
                                                var noLabel = $('<label class="form-check-label">').text('No');
                                                
                                                    if (users[options.data.pwdpinfos_id] === 'Yes') {
                                                        yesCheckbox.prop('checked', true);
                                                    } else if (users[options.data.pwdpinfos_id] === 'No') {
                                                        noCheckbox.prop('checked', true);
                                                    }
                                                // Function to ensure only one checkbox is checked
                                                yesCheckbox.on('change', function() {
                                                    if (this.checked) {
                                                        users[options.data.pwdpinfos_id] = 'Yes';
                                                        noCheckbox.prop('checked', false);
                                                        console.log(users);
                                                    }
                                                    else{
                                                        delete users[options.data.pwdpinfos_id];

                                                        console.log(users);

                                                    }
                                                });

                                                noCheckbox.on('change', function() {
                                                    if (this.checked) {
                                                        users[options.data.pwdpinfos_id] = 'No';
                                                        yesCheckbox.prop('checked', false);
                                                        console.log(users);
                                                    }
                                                    else{
                                                        delete users[options.data.pwdpinfos_id];
                                                    }
                                                });

                                                // Append the checkboxes and labels to the container
                                                container.append(yesCheckbox).append(yesLabel);
                                                container.append(noCheckbox).append(noLabel);
                                        },
                                    },
                                    ],
                                    headerFilter: {
                                        visible: true,
                                        allowSearch: true,
                                        showRelevantValues: true,
                                    },
                                    onContentReady: function(e) {
                                        $(e.element).find('.dx-datagrid-headers .bullet').css('background-color', '#F0F8FF');
                                    },
                                    export: {
                                        enabled: true
                                    },
                                }).dxDataGrid('instance');
                            </script>
                            <script>
                                function openModal(account_no, user_name, pwdpinfosId) {
                                    $('#userName').text(user_name);
                                    $('#pwdpinfos_id').val(pwdpinfosId); 
                                    // alert(JSON.stringify(pwdpinfosId, null, 2));
                                    $('#myModal').modal('show'); 
                                    
                                }
                            
                                $(document).ready(function() {
                                    var csrfToken = $('meta[name="csrf-token"]').attr('content');
                            
                                    $('#submit').on('click', function(event) {
                                        event.preventDefault(); 
                                        // $('#loader').fadeIn();
                                        
                                        // Show loader
                                        $('#loader').fadeIn();
                                       
                                        if (Object.keys(users).length === 0) {
                                            alert('Please select a PWD');
                                            $('#loader').fadeOut(); // Hide the loader if no user is selected
                                            return; // Exit the function early
                                        }

                                        // Prepare form data
                                        const formData = {
                                            pwdpinfos_id: JSON.stringify(users), // Use JSON.stringify() with uppercase 'JSON'
                                            _token: csrfToken // Ensure csrfToken is defined in your scope
                                        };
                                        
                            
                            
                                        $.ajax({
                                            url: '/director/dashboard/hc_accounts/save-account-details',
                                            type: 'POST',
                                            data: formData,
                                            success: function(response) {
                                                
                                                // $('#loader').fadeOut(); 
                                               
                            
                                                const accountNoToRemove = response.account_no;
                                                const dataGrid = $('#gridContainer').dxDataGrid('instance');
                            
                                                const updatedData = dataGrid.option('dataSource').filter(item => item
                                                    .account_no !== accountNoToRemove);
                                                dataGrid.option('dataSource',
                                                updatedData); 
                                                location.reload(); 
                                            },
                                            error: function(xhr, status, error) {
                                                $('#loader').fadeOut(); 
                                                console.error(error);
                                                alert('Error: ' + xhr.responseText);
                                            }
                                        });
                                    });
                                });
                            </script>
                            
                        @endsection
                    </div>
                </div>
            </div>
</x-app-layout>
