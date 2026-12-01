<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
  <meta name="description" content="Collective Marriage Program">
  <meta name="keywords" content="CM, Chief Minister, Punjab, Maryam Nawaz Sharif, Collective Marriages, Mass Wedding, Dhee Rani, Wedding Gift, Program, Social Sector, Help of deserving people, Government Initiative">
  <meta name="author" content="PITB">
  <meta name="robots" content="index, follow">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Punjab Dhee Rani</title>

  <link rel="icon" href="{{ asset('img/resize-01.png') }}" type="image/png"/>


  <link rel='stylesheet' href='https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css'>
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.0.3/css/font-awesome.css'>

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<link rel="stylesheet" href="/stepwise/style.css">


<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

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
h1 {
    background-color: #4c0604;
    color: white;
    padding: 10px;
    width: max-content;
    border-radius: 5px;
}

</style>

</head>

@extends('serviceprovider.dheerani_design.master')
@section('content')

                            <div class="container-fluid mt-4">
                                <div class="card mb-4">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="d-flex justify-content-center">
                                                <h1 class="pt-3 text-center font-bold font-up danger-text">
                                                    Applicants List
                                                </h1>
                                            </div>
                                            </div>
                                        </div>
                                        <div class="dx-viewport demo-container"
                                            style="display: flex; justify-content: center; align-items: center;">
                                            <div class="table-responsive p-0 m-4" id="gridContainer">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                </p>
                                &nbsp;
                            </div>


                            <script src="https://code.jquery.com/qunit/qunit-2.16.0.js"></script>
                            <script src="https://code.jquery.com/jquery-3.6.0.min.js"
                                integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>
                            <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
                            <style>
                                .bullet {
                                    background-color: #cfdaf5;
                                }
                            </style>
                            <script>
                                const dataGrid = $('#gridContainer').dxDataGrid({
                                    dataSource: @json($data),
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

                                                return data.bride_name;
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
                                            dataField: 'bride_cnic',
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
                                            dataField: 'bcontact',
                                            caption: 'Contact #',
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
                                            dataField: 'bage',
                                            caption: 'Age',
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
                                            dataField: 'religion',
                                            caption: 'Religion',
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
                                            dataField: 'selectone',
                                            caption: 'Applicant Type',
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
                                            dataField: 'braddress',
                                            caption: 'Residential Address',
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
                                            dataField: 'date',
                                            caption: 'Reg. Date',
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
                    caption: "Action",
                    cssClass: 'bullet',
                    alignment: 'center',
                    width: 150,
                    cellTemplate: function(container, options) {
                        $('<a style="color:white;" class="btn btn-sm btn-primary">')
                            .text('View Details')
                            .attr('href', '/tvcapplipdf/'+ options.data.uid)
                            .appendTo(container);

                                         }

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
                                        enabled: false
                                    },
                                }).dxDataGrid('instance');
                            </script>


                            <script>
                                function openModal(account_no, user_name, pwdpinfosId) {
                                    $('#accountNo').val(account_no);
                                    $('#userName').text(user_name);
                                    $('#pwdpinfos_id').val(pwdpinfosId);
                                    $('#myModal').modal('show');
                                }

                                $(document).ready(function() {
                                    var csrfToken = $('meta[name="csrf-token"]').attr('content');

                                    $('#detailsForm').on('submit', function(event) {
                                        event.preventDefault();

                                        var formData = new FormData(); // Use FormData for file uploads
                                        formData.append('card_no', $('input[name="card_no"]:checked').val());
                                        formData.append('bvs', $('input[name="bvs"]:checked').val());
                                        formData.append('cash_from', $('input[name="cash_from"]:checked').val());
                                        formData.append('bvs_status', $('#bvs_status').val());
                                        formData.append('remarks', $('#remarks').val());
                                        formData.append('account_no', $('#accountNo').val());
                                        formData.append('pwdpinfos_id', $('#pwdpinfos_id').val());
                                        formData.append('_token', csrfToken);

                                        // if ($('#selfie')[0].files.length > 0) {
                                        //     formData.append('selfie', $('#selfie')[0].files[0]);
                                        // }

                                        if (!formData.get('bvs') || !formData.get('account_no') || !formData.get('card_no') ||
                                            !formData.get('pwdpinfos_id') || !formData.get('bvs_status') || !formData.get('remarks') || !formData.get('cash_from')
                                        ) {
                                            alert('Please fill all required fields');
                                            return;
                                        }

                                        $.ajax({
                                            url: '/campofficer/himmatcard/withoutcamp/save-account-details',
                                            type: 'POST',
                                            data: formData,
                                            contentType: false, // Prevent jQuery from processing the data
                                            processData: false, // Prevent jQuery from converting it into a query string
                                            success: function(response) {
                                                $('#myModal').modal('hide');

                                                const accountNoToRemove = response.account_no;
                                                const dataGrid = $('#gridContainer').dxDataGrid('instance');

                                                const updatedData = dataGrid.option('dataSource').filter(item => item
                                                    .account_no !== accountNoToRemove);
                                                dataGrid.option('dataSource', updatedData);
                                            },
                                            error: function(xhr, status, error) {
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
