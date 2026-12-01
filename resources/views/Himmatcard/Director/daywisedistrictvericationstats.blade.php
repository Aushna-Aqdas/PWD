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
                            {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script> --}}
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>

                            <!-- Google tag (gtag.js) -->
                            <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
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
                                    width: 70%;
                                    font-family: 'Roboto', sans-serif !important;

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
                                    font-size: 12px !important;
                                }

                                table td {
                                    font-size: 12px !important;
                                    margin: 0;
                                }

                                #content {
                                    display: flex;
                                    justify-content: center;
                                    align-items: center;
                                }

                                .progresstable {
                                    width: 100%;
                                    display: flex;
                                    justify-content: center;
                                    align-items: center;
                                }

                                .table {
                                    width: 80%;
                                    margin: auto;
                                }
                            </style>
                            <style>
                                #pagination-controls {
                                    text-align: center;
                                    margin-top: 20px;
                                }

                                .pagination-btn {
                                    background-color: #075ab3;
                                    color: white;
                                    border: none;
                                    padding: 10px 20px;
                                    font-size: 16px;
                                    font-weight: bold;
                                    border-radius: 5px;
                                    cursor: pointer;
                                    margin: 0 10px;
                                    transition: background-color 0.3s ease;
                                }

                                .pagination-btn:hover {
                                    background-color: #2b69ab;
                                    /* Darker Blue on hover */
                                }

                                .pagination-btn:disabled {
                                    background-color: #6c757d;
                                    cursor: not-allowed;
                                }

                                .pagination-btn::before,
                                .pagination-btn::after {
                                    font-weight: 900;
                                }

                                #prev-btn::before {
                                    content: "\f104";
                                    margin-right: 8px;
                                }

                                #next-btn::after {
                                    content: "\f105";
                                    margin-left: 8px;
                                }

                                /* Style for the expandable rows and arrows */
                                .expandable-row {
                                    cursor: pointer;
                                    background-color: #f9f9f9;
                                    /* Light background for the expandable rows */
                                    transition: background-color 0.3s ease;
                                }

                                .expandable-row:hover {
                                    background-color: #eaeaea;
                                    /* Highlight on hover */
                                }

                                .arrow {
                                    font-size: 1.2em;
                                    /* Size of the arrow */
                                    margin-left: 10px;
                                    transition: transform 0.3s ease;
                                    /* Smooth transition for arrow rotation */
                                }

                                /* Rotate arrow when expanded */
                                .arrow.down {
                                    transform: rotate(90deg);
                                }
                            </style>
                        </head>

                        <body>
                            <div class="container-fluid">
                                <h2 style="text-align: center; margin-top: 2%; color: #333; font-weight: bold;">
                                    Himmat Card Verification Daywise Stats
                                </h2>

                                <div class="row mt-2"
                                    style="display: flex; justify-content: space-between; align-items: center; margin-left: 5px; margin-right: 5px;">
                                    <div></div>
                                </div>

                                <div class="card mt-2" style="margin-bottom:100px;">
                                    <div class="date-filter"
                                        style="display: flex; justify-content: center; align-items: center; gap: 15px; margin: 25px; text-align: center; padding: 20px; background-color: #f5f5f5; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                                        <label for="start-date"
                                            style="font-weight: bold; font-size: 16px; color: #333;">Start
                                            Date:</label>
                                        <input type="date" id="start-date" min="2024-06-22"
                                            style="padding: 10px; border-radius: 8px; border: 2px solid #ccc; outline: none; font-size: 14px; min-width: 150px;">

                                        <label for="end-date" style="font-weight: bold; font-size: 16px; color: #333;">End
                                            Date:</label>
                                        <input type="date" id="end-date" min="2024-06-22"
                                            style="padding: 10px; border-radius: 8px; border: 2px solid #ccc; outline: none; font-size: 14px; min-width: 150px;">

                                        <button id="filter-button" type="button"
                                            style="padding: 10px 15px; background-color: rgb(112, 112, 242); color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 14px; transition: background-color 0.3s ease;">
                                            Set Date
                                        </button>
                                        <div style="display: flex; gap: 16px; margin-left:auto">
                                            <button id="export-button"
                                                style="background: rgb(4, 149, 4); color: white; border: none; padding: 8px 16px; font-size: 14px; border-radius: 6px; cursor: pointer; transition: background-color 0.3s ease;">
                                                Export Excel
                                            </button>

                                            <button id="download-pdf"
                                                style="background: rgb(14, 136, 95); color: white; border: none; padding: 8px 16px; font-size: 14px; border-radius: 6px; cursor: pointer; transition: background-color 0.3s ease;">
                                                Download PDF
                                            </button>
                                        </div>
                                    </div>

                                    <div style="display: flex; justify-content: center; align-items: center;"
                                        id="content">
                                        <div class="col-md-12" style="margin: 0; padding: 0;">
                                            <div class="progresstable"
                                                style="display: flex; justify-content: center; align-items: center;">
                                                <table class="table table-bordered text-center" id="table"
                                                    style="width: 100%;">
                                                    <thead class="text-white"
                                                        style="background-color: #395787 !important; position: sticky; top: 0; z-index: 1;">
                                                        <tr>
                                                            <th colspan="3" rowspan="2" style="text-align: center;">
                                                                District / Tehsil</th>
                                                            <th colspan="6" rowspan="1" style="text-align: center;">
                                                                Dates</th>
                                                            <th colspan="2" rowspan="2" style="text-align: center;">
                                                                Total Verified</th>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="1" rowspan="1" style="text-align: center;">
                                                                {{ now()->subDay(5)->format('d-F') }}</th>
                                                            <th colspan="1" rowspan="1" style="text-align: center;">
                                                                {{ now()->subDay(4)->format('d-F') }}</th>
                                                            <th colspan="1" rowspan="1" style="text-align: center;">
                                                                {{ now()->subDay(3)->format('d-F') }}</th>
                                                            <th colspan="1" rowspan="1" style="text-align: center;">
                                                                {{ now()->subDay(2)->format('d-F') }}</th>
                                                            <th colspan="1" rowspan="1" style="text-align: center;">
                                                                {{ now()->subDay(1)->format('d-F') }}</th>
                                                            <th colspan="1" rowspan="1" style="text-align: center;">
                                                                {{ now()->format('d-F') }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="table-body">
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="filtered-data" style="display: none;">
                                        <div style="display: flex; justify-content: center; align-items: center;">
                                            <div class="col-md-12" style="margin: 0; padding: 0;">
                                                <div class="progresstable"
                                                    style="display: flex; justify-content: center; align-items: center;">
                                                    <table class="table table-bordered text-center" id="filtered-table"
                                                        style="width: 100%;">
                                                        <thead class="text-white"
                                                            style="background-color: #395787 !important; position: sticky; top: 0; z-index: 1;"
                                                            id="table-header">
                                                        </thead>
                                                        <tbody id="filtered-table-body">
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="loader" style="margin-top:10px;"></div>

                                    <div id="pagination-controls" style="margin-bottom: 10px">
                                        <button class="pagination-btn" id="prev-btn">&laquo; Previous</button>
                                        <button class="pagination-btn" id="next-btn">Next &raquo;</button>
                                    </div>
                                </div>

                                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

                                <script>
                                    document.addEventListener("DOMContentLoaded", function() {
                                        const filterButton = document.getElementById('filter-button');
                                        const exportButton = document.getElementById('export-button');
                                        const downloadPDFButton = document.getElementById('download-pdf');
                                        let data = [];
                                        let currentPage = 1;
                                        const itemsPerPage = 6;
                                        let startDate = '';
                                        let endDate = '';

                                        function calculateDaysDiff(startDate, endDate) {
                                            const start = new Date(startDate);
                                            const end = new Date(endDate);
                                            return Math.ceil((end - start) / (1000 * 60 * 60 * 24)) + 1;
                                        }

                                        function displayPage(data, page, startDate, endDate) {
                                            $('#filtered-table-body').html('');
                                            $('#pagination-controls').html('');

                                            const totalDays = calculateDaysDiff(startDate, endDate);
                                            const startIndex = (page - 1) * itemsPerPage;
                                            const endIndex = Math.min(startIndex + itemsPerPage, totalDays);

                                            let tableBodyContent = '';
                                            let tableHeader = '';
                                            let tehsilSet = new Set();

                                            tableHeader +=
                                                "<tr id='table-header'><th rowspan='2' style='text-align: center;'>District/Tehsil</th>";

                                            for (let i = startIndex; i < endIndex; i++) {
                                                let dateName = new Date(startDate);
                                                dateName.setDate(dateName.getDate() + i);
                                                tableHeader +=
                                                    `<th colspan='1' style='text-align: center;'>${dateName.toLocaleDateString('en-US', { day: '2-digit', month: 'long' })}</th>`;
                                            }
                                            tableHeader += "<th rowspan='2' style='text-align: center;'>Total Verified</th></tr>";

                                            data.forEach((district, index) => {
                                                let totalDistrict = 0;
                                                let tehsilRows = '';
                                                tableBodyContent += `<tr class="expandable-row" data-district-id="${index}">`;
                                                tableBodyContent +=
                                                    `<td class="toggle" style="cursor: pointer;" colspan="1">${district.district}<span class="arrow">▶</span></td>`;

                                                for (let i = startIndex; i < endIndex; i++) {
                                                    let dateName = new Date(startDate);
                                                    dateName.setDate(dateName.getDate() + i);
                                                    let dateKey = dateName.toISOString().split('T')[0];
                                                    let count = district[dateKey]?.dis_total || 0;
                                                    tableBodyContent += `<td style="text-align: center;">${count}</td>`;
                                                }
                                                Object.keys(district).forEach(key => {
                                                    if (key !== 'district') {
                                                        totalDistrict += district[key].dis_total
                                                    }
                                                });

                                                tableBodyContent += `<td style="text-align: center;">${totalDistrict}</td></tr>`;

                                                Object.keys(district).forEach(dateKey => {
                                                    if (dateKey !== 'district') {
                                                        let tehsils = district[dateKey]?.tehsils || {};
                                                        Object.keys(tehsils).forEach(tehsilName => {
                                                            if (!tehsilSet.has(tehsilName)) {
                                                                tehsilSet.add(tehsilName);
                                                                let tehsil = tehsils[tehsilName];
                                                                let totalTehsil = 0;

                                                                tehsilRows +=
                                                                    `<tr class="tehsil-row tehsil-row-${index}" style="display: none;">`;

                                                                tehsilRows +=
                                                                    `<td style="padding-left: 20px;">${tehsilName}</td>`;

                                                                for (let i = startIndex; i < endIndex; i++) {
                                                                    let dateName = new Date(startDate);
                                                                    dateName.setDate(dateName.getDate() + i);
                                                                    let dateKey = dateName.toISOString().split('T')[0];
                                                                    let count = district[dateKey]?.tehsils[tehsilName]
                                                                        ?.teh_total || 0;
                                                                    totalTehsil += count;
                                                                    tehsilRows +=
                                                                        `<td style="text-align: center;">${count}</td>`;
                                                                }
                                                                tehsilRows +=
                                                                    `<td style="text-align: center;">${totalTehsil}</td></tr>`;
                                                            }
                                                        });
                                                    }
                                                });
                                                tableBodyContent += tehsilRows;
                                            });

                                            $('#table-header').html(tableHeader);
                                            $('#filtered-table-body').html(tableBodyContent);

                                            $('.expandable-row').on('click', function() {
                                                var districtId = $(this).data('district-id');
                                                var tehsilRows = $(`.tehsil-row-${districtId}`);
                                                tehsilRows.toggle();

                                                var arrow = $(this).find('.arrow');
                                                arrow.text(arrow.text() == "▶" ? "▼" : "▶");
                                            });

                                            $('#pagination-controls').html(`
                                                <button class="pagination-btn" id="prev-btn" ${page === 1 ? 'disabled' : ''}>&laquo; Previous</button>
                                                <button class="pagination-btn" id="next-btn" ${endIndex >= totalDays ? 'disabled' : ''}>Next &raquo;</button>
                                            `);

                                            $('#prev-btn').on('click', function() {
                                                if (page > 1) {
                                                    currentPage--;
                                                    displayPage(data, currentPage, startDate, endDate);
                                                }
                                            });

                                            $('#next-btn').on('click', function() {
                                                if (endIndex < totalDays) {
                                                    currentPage++;
                                                    displayPage(data, currentPage, startDate, endDate);
                                                }
                                            });
                                        }

                                        function exportToExcel() {
                                            const ws = XLSX.utils.table_to_sheet(document.getElementById('filtered-table'));
                                            const wb = XLSX.utils.book_new();
                                            XLSX.utils.book_append_sheet(wb, ws, 'Sheet1');
                                            XLSX.writeFile(wb, `Data_${startDate}_to_${endDate}.xlsx`);
                                        }

                                        function downloadPDF() {
                                            const {
                                                jsPDF
                                            } = window.jspdf;
                                            const doc = new jsPDF();

                                            doc.text('Report', 10, 10);

                                            // Get the headers for the current page
                                            let headers = [];
                                            $('#table-header th').each(function() {
                                                headers.push($(this).text());
                                            });

                                            // Get the rows for the current page
                                            let rows = [];
                                            $('#filtered-table-body tr').each(function() {
                                                let row = [];
                                                $(this).find('td').each(function() {
                                                    row.push($(this).text());
                                                });
                                                if (row.length > 0) {
                                                    rows.push(row);
                                                }
                                            });

                                            // Use jsPDF AutoTable to create the table with the current page's data
                                            doc.autoTable({
                                                head: [headers],
                                                body: rows,
                                                theme: 'grid',
                                                styles: {
                                                    fontSize: 10,
                                                    cellPadding: 3
                                                }
                                            });

                                            // Save the PDF with the date range in the filename
                                            doc.save(`Data_${startDate}_to_${endDate}_Page_${currentPage}.pdf`);
                                        }


                                        exportButton.addEventListener('click', exportToExcel);
                                        downloadPDFButton.addEventListener('click', downloadPDF);

                                        filterButton.addEventListener('click', function() {
                                            startDate = document.getElementById('start-date').value;
                                            endDate = document.getElementById('end-date').value;

                                            if (!startDate || !endDate) {
                                                alert('Please select both start and end dates.');
                                                return;
                                            }

                                            document.getElementById('content').style.display = 'none';
                                            document.getElementById('filtered-data').style.display = 'block';

                                            $('#loader').show();

                                            $.ajax({
                                                url: `https://dpmis.punjab.gov.pk/api/pwd_himmatcard_verification_stats_board_district_date?start_date=${startDate}&end_date=${endDate}`,
                                                method: 'GET',
                                                success: function(response) {
                                                    $('#loader').hide();
                                                    data = response.districts;
                                                    currentPage = 1;
                                                    displayPage(data, currentPage, startDate, endDate);
                                                },
                                                error: function(error) {
                                                    $('#loader').hide();
                                                    alert('Failed to fetch data');
                                                }
                                            });
                                        });
                                    });
                                </script>

                                <script>
                                    document.addEventListener("DOMContentLoaded", function() {
                                        $(document).ready(function() {
                                            $('#loader').show();
                                            $.ajax({
                                                url: 'https://dpmis.punjab.gov.pk/api/pwd_himmatcard_verification_stats_board_district',
                                                method: 'GET',
                                                success: function(response) {

                                                    $('#loader').hide();
                                                    var tableBody = '';
                                                    response.forEach(function(district) {
                                                        tableBody +=
                                                            '<tr class="expandable-row" data-district-id="' +
                                                            district.dis_id + '">';
                                                        tableBody +=
                                                            '<td class="toggle firstd" style="cursor: pointer;" colspan="3">' +
                                                            district.dis_name + '<span class="arrow">▶</span></td>';
                                                        tableBody +=
                                                            '<td colspan="1" style="text-align: center;">' +
                                                            district.fivedayback + '</td>';
                                                        tableBody +=
                                                            '<td colspan="1" style="text-align: center;">' +
                                                            district.fourdayback + '</td>';
                                                        tableBody +=
                                                            '<td colspan="1" style="text-align: center;">' +
                                                            district.threedayback + '</td>';
                                                        tableBody +=
                                                            '<td colspan="1" style="text-align: center;">' +
                                                            district.twodayback + '</td>';
                                                        tableBody +=
                                                            '<td colspan="1" style="text-align: center;">' +
                                                            district.onedayback + '</td>';
                                                        tableBody +=
                                                            '<td colspan="1" style="text-align: center;">' +
                                                            district.today + '</td>';
                                                        tableBody +=
                                                            '<td colspan="1" style="text-align: center;">' +
                                                            district.dis_total + '</td>';

                                                        tableBody += '</tr>';

                                                        district.tehsils.forEach(function(board) {
                                                            tableBody +=
                                                                '<tr class="expanded-info mboard-row-' +
                                                                district.dis_id +
                                                                '" style="display: none; background:#dddddd;">';
                                                            tableBody += '<td colspan="3">' + board
                                                                .teh_name + '</td>';
                                                            tableBody +=
                                                                '<td colspan="1" style="text-align: center;">' +
                                                                board.fivedayback + '</td>';
                                                            tableBody +=
                                                                '<td colspan="1" style="text-align: center;">' +
                                                                board.fourdayback + '</td>';
                                                            tableBody +=
                                                                '<td colspan="1" style="text-align: center;">' +
                                                                board.threedayback + '</td>';
                                                            tableBody +=
                                                                '<td colspan="1" style="text-align: center;">' +
                                                                board.twodayback + '</td>';
                                                            tableBody +=
                                                                '<td colspan="1" style="text-align: center;">' +
                                                                board.onedayback + '</td>';
                                                            tableBody +=
                                                                '<td colspan="1" style="text-align: center;">' +
                                                                board.today + '</td>';
                                                            tableBody +=
                                                                '<td colspan="1" style="text-align: center;">' +
                                                                board.teh_total + '</td>';
                                                            tableBody += '</tr>';
                                                        });
                                                    });

                                                    $('#table-body').html(tableBody);
                                                    let expandableRowClicked = false;
                                                    $('.expandable-row').on('click', function() {
                                                        expandableRowClicked = true;
                                                        var districtId = $(this).data('district-id');
                                                        var mboardRows = $('.mboard-row-' + districtId);
                                                        mboardRows.toggle();

                                                        var arrow = $(this).find('.arrow');
                                                        arrow.text(arrow.text() == "▶" ? "▼" : "▶");
                                                    });
                                                    document.getElementById('export-button').addEventListener('click',
                                                        () => {
                                                            const table = document.querySelector('#content table');
                                                            const expandableRows = document.querySelectorAll(
                                                                ".expanded-info");
                                                            const storedRows = [];

                                                            expandableRows.forEach(row => {
                                                                if (!expandableRowClicked) {
                                                                    storedRows.push(row);
                                                                    row.parentNode.removeChild(row);
                                                                } else {
                                                                    row.style.display = '';
                                                                }
                                                            });


                                                            const worksheet = XLSX.utils.table_to_sheet(table);

                                                            // Create a new workbook
                                                            const workbook = XLSX.utils.book_new();
                                                            XLSX.utils.book_append_sheet(workbook, worksheet, 'Sheet1');

                                                            // Save the workbook as an Excel file
                                                            XLSX.writeFile(workbook, 'current_page_content.xlsx');
                                                            expandableRows.forEach(row => {
                                                                row.style.display = 'none';
                                                            });
                                                            setTimeout(() => {
                                                                storedRows.forEach(row => {
                                                                    const parentRow = document
                                                                        .querySelector(
                                                                            `.expandable-row[data-district-id="${row.className.match(/mboard-row-(\d+)/)[1]}"]`
                                                                        );
                                                                    parentRow.insertAdjacentElement(
                                                                        'afterend', row);
                                                                });
                                                            }, 1000);

                                                        });
                                                },
                                                error: function(error) {
                                                    $('#loader').hide();
                                                    alert('Failed to fetch data');
                                                }
                                            });
                                        });
                                    });
                                </script>

                                <script>
                                    document.getElementById('download-pdf').addEventListener('click', () => {
                                        const element = document.getElementById('content');
                                        const options = {
                                            margin: [0.3, 0, 0, 0], // top, left, bottom, right (5px top margin)
                                            padding: [15, 5, 10, 5], // top, left, bottom, right (5px top margin)
                                            filename: 'GFG.pdf',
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

                                            // Reset text color to default (optional)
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
