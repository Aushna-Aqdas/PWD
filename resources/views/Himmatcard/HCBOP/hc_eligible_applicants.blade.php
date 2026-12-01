<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>HC Eligible Applicants</title>

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <script>

        tailwind.config = {

            theme: {

                extend: {

                    colors: {

                        hcbop: '#0e3e66',

                        'hcbop-dark': '#092f4f'

                    }

                }

            }

        }

    </script>

</head>



<body class="min-h-screen bg-gray-100 text-gray-800">


<!-- ========================================================= -->
<!-- MAIN PAGE -->
<!-- ========================================================= -->

<div class="w-full p-4 sm:p-5 lg:p-6">


    <!-- ===================================================== -->
    <!-- HEADER -->
    <!-- ===================================================== -->

    <div class="mb-5 rounded-lg bg-hcbop px-5 py-5 shadow-md sm:px-6">

        <div class="flex items-center gap-3">

            <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-white/10">

                <i class="fas fa-users text-xl text-white"></i>

            </div>

            <div>

                <h1 class="text-xl font-semibold text-white sm:text-2xl">

                    HC Eligible Applicants

                </h1>

                <p class="mt-1 text-xs text-blue-100 sm:text-sm">

                    Himmat Card eligible applicants management and tracking

                </p>

            </div>

        </div>

    </div>



    <!-- ===================================================== -->
    <!-- ALL ELIGIBLE APPLICANTS TILE -->
    <!-- ===================================================== -->

    <div class="mb-6">

        <div
            class="group relative overflow-hidden rounded-xl border border-gray-200
                   bg-white shadow-sm transition-all duration-300
                   hover:-translate-y-1 hover:shadow-lg">

            <!-- Top blue line -->

            <div class="h-1 bg-[#0e3e66]"></div>


            <div class="flex items-center justify-between p-6">


                <!-- LEFT -->

                <div>

                    <h2 class="text-xl font-semibold text-[#0e3e66]">

                        All Eligible Applicants

                    </h2>

                    <p class="mt-1 text-sm text-gray-500">

                        Total applicants eligible for Himmat Card

                    </p>

                </div>


                <!-- NUMBER -->

                <div class="text-right">

                    <div
                        id="totalEligible"
                        class="text-4xl font-bold text-[#0e3e66]">

                        {{$applicants->count()}}

                    </div>

                    <div class="mt-1 text-xs font-medium text-gray-400">

                        Eligible Applicants

                    </div>

                </div>

            </div>

        </div>

    </div>



    <!-- ===================================================== -->
    <!-- MAIN CONTENT -->
    <!-- ===================================================== -->

    <div class="rounded-lg border border-gray-200 bg-white shadow-sm">


        <!-- SECTION HEADER -->

        <div class="border-b border-gray-200 px-5 py-4">

            <div class="flex items-center gap-2">

                <div
                    class="flex h-8 w-8 items-center justify-center rounded-md bg-blue-50">

                    <i class="fas fa-list text-sm text-hcbop"></i>

                </div>

                <h2 class="text-lg font-semibold text-hcbop">

                    Eligible Applicants

                </h2>

            </div>

        </div>



      <!-- ================================================= -->
<!-- FILTERS -->
<!-- ================================================= -->

<div class="px-5 py-5">

    <div class="grid grid-cols-1 gap-3 lg:grid-cols-12">


        <!-- SELECT ALL -->

        <div class="flex items-end lg:col-span-2">

            <label class="flex h-10 items-center gap-2 text-sm font-medium text-gray-700">

                <input
    type="checkbox"
    id="selectAll"
    onchange="openAllApplicantsModal(this)"
    class="h-4 w-4 rounded border-gray-300">

                <span>Select All</span>

            </label>

        </div>


        <!-- SEARCH -->

        <div class="lg:col-span-6 lg:ml-auto">

            <label
                for="searchApplicant"
                class="mb-1.5 block text-xs font-medium text-gray-600">

                Search Applicant

            </label>


            <div class="relative">

                <div
                    class="pointer-events-none absolute inset-y-0 left-0
                           flex items-center pl-3">

                    <i class="fas fa-search text-sm text-gray-400"></i>

                </div>


                <input
                    type="text"
                    id="searchApplicant"
                    placeholder="CNIC / Name / Phone No."
                    class="h-10 w-[350px] rounded-md border border-gray-300
                           bg-white pl-9 pr-3 text-sm text-gray-700
                           outline-none transition
                           focus:border-hcbop
                           focus:ring-2 focus:ring-blue-100">

            </div>

        </div>


        <!-- SEARCH BUTTON -->

        <div class="flex items-end lg:col-span-2">

            <button
                type="button"
                onclick="searchApplicants()"
                class="h-10 w-full rounded-md bg-hcbop
                       px-5 text-sm font-medium text-white
                       shadow-sm transition
                       hover:bg-hcbop-dark
                       focus:outline-none
                       focus:ring-2 focus:ring-blue-200">

                <i class="fas fa-search mr-2"></i>

                Search

            </button>

        </div>
   <!-- CREATE & SUBMIT BUTTON -->
<div class="flex items-end lg:col-span-2">
    <button
        type="button"
        onclick="SubmitApplicants()"
        class="h-10 w-full rounded-md bg-green-600 px-5 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:bg-green-700 hover:shadow-md active:scale-[0.98]">

        <i class="fas fa-paper-plane mr-2"></i>
         Submit

    </button>
</div>


    </div>

</div>



        <!-- ================================================= -->
        <!-- MAIN TABLE -->
        <!-- ================================================= -->

        <div class="px-5 pb-5">

            <div class="overflow-hidden rounded-lg border border-gray-200">

                <div class="w-full overflow-hidden rounded-lg border border-gray-200">

    <table class="w-full table-fixed text-xs">

     <thead id="tableHead">
    <tr class="bg-hcbop text-white">

        <!-- CHECK BOX -->
        <th class="w-[7%] px-1 py-2 text-center text-xs font-semibold">
            CHECK-<br>BOX
        </th>

        <th class="w-14 px-2 py-2 text-left text-xs font-semibold">
    ID
</th>

        <!-- NAME -->
        <th class="w-[12%] px-1 py-2 text-left text-xs font-semibold">
            NAME
        </th>

        <!-- FATHER NAME -->
        <th class="w-[14%] px-1 py-2 text-left text-xs font-semibold">
            FATHER NAME
        </th>

        <!-- CNIC -->
        <th class="w-[13%] px-1 py-2 text-left text-xs font-semibold">
            CNIC
        </th>

        <!-- PHONE -->
        <th class="w-[12%] px-1 py-2 text-left text-xs font-semibold">
            PHONE NO.
        </th>

<!-- DISTRICT FILTER -->
<th class="w-[10%] px-1 py-2 text-center">
    <div class="relative"
      onmouseleave="closeDistrictDropdown()">

        <button
            type="button"
            onclick="toggleDistrictDropdown()"
            class="flex w-full items-center justify-between rounded-md bg-hcbop px-2 py-1.5 text-xs font-medium text-white cursor-pointer">

            <span id="districtFilterText">
                DISTRICT
            </span>

            <i class="fas fa-chevron-down text-[10px]"></i>
        </button>

        <div
            id="districtDropdown"
            class="absolute left-0 top-full z-50 mt-1 hidden w-48 rounded-md border border-gray-200 bg-white p-2 text-left shadow-lg">

            <div class="max-h-60 overflow-y-auto">

                @foreach($applicants->pluck('district')->filter()->unique()->sort() as $district)

                    <label
                        class="flex cursor-pointer items-center gap-2 rounded px-2 py-1.5 text-xs text-gray-700 hover:bg-blue-50">

                        <input
                            type="checkbox"
                            class="district-checkbox h-3.5 w-3.5"
                            value="{{ $district }}"
                            onchange="applyDistrictFilter()">

                        <span>{{ $district }}</span>

                    </label>

                @endforeach

            </div>

        </div>

    </div>
</th>

     <!-- BOARD FILTER -->
<th class="w-[10%] px-1 py-2 text-center">
    <div
    class="relative"
    onmouseleave="closeBoardDropdown()">

        <button
            type="button"
            onclick="toggleBoardDropdown()"
            class="flex w-full items-center justify-between rounded-md bg-hcbop px-2 py-1.5 text-xs font-medium text-white cursor-pointer">

            <span id="boardFilterText">
                BOARD
            </span>

            <i class="fas fa-chevron-down text-[10px]"></i>
        </button>

        <div
            id="boardDropdown"
            class="absolute left-0 top-full z-50 mt-1 hidden w-48 rounded-md border border-gray-200 bg-white p-2 text-left shadow-lg">

            <div class="max-h-60 overflow-y-auto">

                @foreach($applicants->pluck('board')->filter()->unique()->sort() as $board)

                    <label
                        class="flex cursor-pointer items-center gap-2 rounded px-2 py-1.5 text-xs text-gray-700 hover:bg-blue-50">

                        <input
                            type="checkbox"
                            class="board-checkbox h-3.5 w-3.5"
                            value="{{ $board }}"
                            onchange="applyBoardFilter()">

                        <span>{{ $board }}</span>

                    </label>

                @endforeach

            </div>

        </div>

    </div>
</th>
      <!-- PMT SCORE FILTER -->
<th class="w-[9%] px-1 py-2 text-center">
    <div
    class="relative"
    onmouseleave="closePmtDropdown()">

        <button
            type="button"
            onclick="togglePmtDropdown()"
            class="flex w-full items-center justify-between rounded-md bg-hcbop px-2 py-1.5 text-xs font-medium text-white cursor-pointer">

            <span id="pmtFilterText">
                PMT SCORE
            </span>

            <i class="fas fa-chevron-down text-[10px]"></i>
        </button>

        <div
            id="pmtDropdown"
            class="absolute left-0 top-full z-50 mt-1 hidden w-40 rounded-md border border-gray-200 bg-white p-2 text-left shadow-lg">

            <div class="space-y-1">

                <label class="flex cursor-pointer items-center gap-2 rounded px-2 py-1.5 text-xs text-gray-700 hover:bg-blue-50">
                    <input
                        type="checkbox"
                        class="pmt-checkbox h-3.5 w-3.5"
                        value="0-20"
                        onchange="applyPmtFilter()">
                    <span>0 - 20</span>
                </label>

                <label class="flex cursor-pointer items-center gap-2 rounded px-2 py-1.5 text-xs text-gray-700 hover:bg-blue-50">
                    <input
                        type="checkbox"
                        class="pmt-checkbox h-3.5 w-3.5"
                        value="21-30"
                        onchange="applyPmtFilter()">
                    <span>21 - 30</span>
                </label>

                <label class="flex cursor-pointer items-center gap-2 rounded px-2 py-1.5 text-xs text-gray-700 hover:bg-blue-50">
                    <input
                        type="checkbox"
                        class="pmt-checkbox h-3.5 w-3.5"
                        value="31-40"
                        onchange="applyPmtFilter()">
                    <span>31 - 40</span>
                </label>

                <label class="flex cursor-pointer items-center gap-2 rounded px-2 py-1.5 text-xs text-gray-700 hover:bg-blue-50">
                    <input
                        type="checkbox"
                        class="pmt-checkbox h-3.5 w-3.5"
                        value="41-45"
                        onchange="applyPmtFilter()">
                    <span>41 - 45</span>
                </label>

            </div>

        </div>

    </div>
</th>

        <!-- FIT TO WORK FILTER -->
        <th class="w-[10%] px-1 py-2 text-center">
        FIT TO WORK
          
        </th>

    </tr>
</thead>

        <tbody id="applicantTable">

    @forelse($applicants as $index => $applicant)

        <tr class="border-b border-gray-200 hover:bg-blue-50">

            {{-- CHECKBOX --}}
            <td class="px-2 py-2">
               <input 
    type="checkbox" 
    class="applicant-checkbox h-4 w-4 cursor-pointer rounded border-gray-300" 
    value="{{ $applicant->pwdpinfos_id }}" 
    onchange="handleApplicantCheckbox(this)"
            </td>

            {{-- ID --}}
           <td class="px-2 py-2">
    {{ $index + 1 }}
</td>

            {{-- NAME --}}
            <td class="px-2 py-2 text-sm font-medium text-hcbop">
                {{ trim(($applicant->firstname ?? '') . ' ' . ($applicant->lastname ?? '')) }}
            </td>

            {{-- FATHER NAME --}}
            <td class="px-2 py-2 text-sm">
                {{ $applicant->father_spouse_name ?? '-' }}
            </td>

            {{-- CNIC --}}
            <td class="px-2 py-2 text-sm">
                {{ $applicant->cnic ?? '-' }}
            </td>

            {{-- PHONE --}}
            <td class="px-2 py-2 text-sm">
                {{ $applicant->phone ?? '-' }}
            </td>

             {{-- DISTRICT --}}
            <td class="px-2 py-2 text-sm">
                {{ $applicant->district ?? '-' }}
            </td>

            {{-- BOARD --}}
            <td class="px-2 py-2 text-sm">
                {{ $applicant->board ?? '-' }}
            </td>

            {{-- PMT SCORE --}}
            <td class="px-2 py-2 text-sm">
                {{ $applicant->pmtscore ?? '-' }}
            </td>

            {{-- FIT TO WORK --}}
            <td class="px-2 py-2 text-center">
                @if(strtolower($applicant->fittowork ?? '') === 'yes')
                    <span class="inline-flex rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700">
                        Yes
                    </span>
                @else
                    <span class="inline-flex rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700">
                        No
                    </span>
                @endif
            </td>

        </tr>

    @empty

        <tr>
            <td colspan="10" class="px-4 py-8 text-center text-gray-500">
                No eligible applicants found.
            </td>
        </tr>

    @endforelse

</tbody>
    </table>

     <!-- Pagination -->
<div class="flex items-center justify-between border-t border-gray-200 px-2 py-3 mt-2">

    <div class="text-sm text-gray-600">
        Page <span id="currentPage">1</span>
        of <span id="totalPages">1</span>
    </div>

    <div class="flex gap-2">

        <button
            type="button"
            id="prevPage"
            class="rounded-md bg-hcbop px-4 py-2 text-sm font-medium text-white hover:bg-hcbop-dark disabled:cursor-not-allowed disabled:opacity-40">
            Previous
        </button>

        <button
            type="button"
            id="nextPage"
            class="rounded-md bg-hcbop px-4 py-2 text-sm font-medium text-white hover:bg-hcbop-dark disabled:cursor-not-allowed disabled:opacity-40">
            Next
        </button>

    </div>

</div>

</div>

            </div>


            <!-- RECORD INFO -->

            <div
                class="mt-4 flex items-center justify-between
                       border-t border-gray-200 pt-4">

                <span
                    id="recordInfo"
                    class="text-xs text-gray-500">

                    Showing 5 records

                </span>

            </div>

        </div>

    </div>

</div>



<!-- ========================================================= -->
<!-- ALL ELIGIBLE APPLICANTS MODAL -->
<!-- ========================================================= -->

<div
    id="allApplicantsModal"
    class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-sm">

    <!-- Modal Wrapper -->
    <div class="flex min-h-screen items-center justify-center p-4">

        <div
            class="w-full max-w-7xl overflow-hidden rounded-2xl
                   bg-white shadow-2xl">

            <!-- ================================================= -->
            <!-- MODAL BODY -->
            <!-- ================================================= -->

            <div class="p-6">

                <!-- ================================================= -->
                <!-- FILTER ROW -->
                <!-- ================================================= -->

                <div
                    class="mb-6 grid grid-cols-1 gap-4
                           lg:grid-cols-12">

                            <!-- Select All -->

                    <div
                        class="flex items-end lg:col-span-4">

                        <label
                            class="flex h-10 cursor-pointer
                                   items-center gap-2
                                   px-3 text-sm font-semibold
                                   text-[#0e3e66]">

                            <input
                                type="checkbox"
                                id="modalSelectAll"
                                checked
                                onchange="toggleModalCheckboxes(this)"
                                class="h-5 w-5 cursor-pointer">

                            <span>Select All</span>

                        </label>

                    </div>

                    <!-- Search -->
                    <div class="lg:col-span-4 lg:ml-auto">

                        <label
                            class="mb-2 block text-sm font-semibold
                                   text-[#0e3e66]">

                            Search Applicant

                        </label>

                        <div class="relative">

                            <div
                                class="pointer-events-none absolute
                                       inset-y-0 left-0
                                       flex items-center pl-4">

                                <i
                                    class="fas fa-search
                                           text-gray-400">
                                </i>

                            </div>

                            <input
                                type="text"
                                id="modalSearchApplicant"
                                placeholder="CNIC / Name / Phone No."
                                class="h-10 w-[350px] rounded-lg
                                       border border-gray-300
                                       bg-white pl-11 pr-4
                                       text-sm outline-none
                                       transition
                                       focus:border-[#0e3e66]
                                       focus:ring-2
                                       focus:ring-blue-100">

                        </div>

                    </div>


                    <!-- Search Button -->

                    <div class="flex items-end lg:col-span-2">

                        <button
                            type="button"
                            onclick="searchModalApplicants()"
                            class="h-10 w-full rounded-lg
                                   bg-[#0e3e66]
                                   px-5 text-sm font-semibold
                                   text-white shadow-sm
                                   transition hover:bg-[#092f4f]">

                            <i class="fas fa-search mr-2"></i>

                            Search

                        </button>

                    </div>

                    <!-- CREATE & SUBMIT BUTTON -->
<div class="flex items-end lg:col-span-2">
    <button
        type="button"
        onclick="createAndSubmitApplicants()"
        class="h-10 w-full rounded-md bg-green-600 px-5 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:bg-green-700 hover:shadow-md active:scale-[0.98]">

        <i class="fas fa-paper-plane mr-2"></i>
         Submit

    </button>
</div>


                   

                </div>


                <!-- ================================================= -->
                <!-- TABLE -->
                <!-- ================================================= -->

                <div 
    class="rounded-lg border border-blue-100">

                  <div class="w-full max-h-[500px] overflow-y-auto rounded-lg border border-blue-100">

    <table class="w-full table-fixed text-xs">

        <thead class="bg-hcbop text-white">
            <tr>

                
        <!-- CHECK BOX -->
        <th class="w-14 px-2 py-2 text-left">
            CHECK-<br>BOX
        </th>

                <th class="w-14 px-2 py-2 text-left">
                  ID
                </th>

                <th class="w-28 px-2 py-2 text-left">
                    NAME
                </th>

                <th class="w-28 px-2 py-2 text-left">
                    FATHER NAME
                </th>

                <th class="w-28 px-2 py-2 text-left">
                    CNIC
                </th>

                <th class="w-24 px-2 py-2 text-left">
                    PHONE NO.
                </th>

                <th class="w-20 px-2 py-2 text-left">
                    DISTRICT
                </th>

                <th class="w-20 px-2 py-2 text-left">
                    BOARD
                </th>

                <th class="w-20 px-2 py-2 text-left">
                    PMT SCORE
                </th>

                <th class="w-20 px-2 py-2 text-center">
                    FIT TO WORK
                </th>

            </tr>
        </thead>

       <tbody id="modalApplicantTable" class="divide-y divide-blue-100">

    @forelse($applicants as $index => $applicant)

        <tr class="hover:bg-blue-50">

           <th class="w-[5%] px-2 py-2 text-center">
   <input
    type="checkbox"
    class="modal-applicant-checkbox h-4 w-4 cursor-pointer rounded border-gray-300"
    value="{{ $applicant->pwdpinfos_id }}"
    onchange="handleModalApplicantCheckbox(this)">
</th>

            {{-- ID --}}
            <td class="px-2 py-2">
    {{ $index + 1 }}
</td>

            {{-- NAME --}}
            <td class="truncate px-2 py-2 font-medium text-gray-800">
                {{ trim(($applicant->firstname ?? '') . ' ' . ($applicant->lastname ?? '')) }}
            </td>

            {{-- FATHER NAME --}}
            <td class="truncate px-2 py-2 text-gray-600">
                {{ $applicant->father_spouse_name ?? '-' }}
            </td>

            {{-- CNIC --}}
            <td class="truncate px-2 py-2 text-gray-600">
                {{ $applicant->cnic ?? '-' }}
            </td>

            {{-- PHONE --}}
            <td class="truncate px-2 py-2 text-gray-600">
                {{ $applicant->phone ?? '-' }}
            </td>

             {{-- DISTRICT --}}
            <td class="truncate px-2 py-2 text-gray-600">
                {{ $applicant->district ?? '-' }}
            </td>

            {{-- BOARD --}}
            <td class="truncate px-2 py-2 text-gray-600">
                {{ $applicant->board ?? '-' }}
            </td>

            {{-- PMT SCORE --}}
            <td class="px-2 py-2 text-gray-700">
                {{ $applicant->pmtscore ?? '-' }}
            </td>

            {{-- FIT TO WORK --}}
            <td class="px-2 py-2 text-center">
                @if(strtolower($applicant->fittowork ?? '') === 'yes')
                    <span class="rounded bg-green-50 px-2 py-1 text-[10px] font-medium text-green-700">
                        Yes
                    </span>
                @else
                    <span class="rounded bg-red-50 px-2 py-1 text-[10px] font-medium text-red-700">
                        No
                    </span>
                @endif
            </td>

           

        </tr>

    @empty

        <tr>
            <td colspan="10" class="px-4 py-8 text-center text-gray-500">
                No eligible applicants found.
            </td>
        </tr>

    @endforelse

</tbody>

    </table>

    <div
    id="modalPagination"
    class="flex items-center justify-between border-t border-gray-200 px-2 py-3 mt-2">

    <div class="text-sm text-gray-600">
        Page <span id="currentPage">1</span>
        of <span id="totalPages">1</span>
    </div>

    <div class="flex gap-2">

        <button
            type="button"
            id="prevPage"
            class="px-4 py-2 text-sm rounded-md border border-gray-300 bg-white text-gray-700 disabled:opacity-50 disabled:cursor-not-allowed">
            Previous
        </button>

        <button
            type="button"
            id="nextPage"
            class="px-4 py-2 text-sm rounded-md bg-hcbop text-white disabled:opacity-50 disabled:cursor-not-allowed">
            Next
        </button>

    </div>

</div>
   

</div>

                </div>


                <!-- ================================================= -->
                <!-- FOOTER -->
                <!-- ================================================= -->

                <div
                    class="mt-5 flex items-center
                           justify-between border-t
                           border-gray-200 pt-5">

                    <span
                        id="modalRecordInfo"
                        class="text-sm text-[#0e3e66]">

                        Showing 5 records

                    </span>


                 <button 
    type="button" 
    id="modalCloseX" 
    onclick="closeAllApplicantsModal()" 
    class="absolute left-4 top-4 z-50 flex h-10 w-10 items-center justify-center rounded-full 
           border border-gray-300 bg-white text-gray-600 
           transition hover:bg-gray-100 hover:text-red-600" 
    title="Back to Main Table"> 

    <i class="fas fa-times text-lg"></i> 

</button>

                </div>

            </div>

        </div>

    </div>
    

</div>


<!-- ========================================================= -->
<!-- JAVASCRIPT -->
<!-- ========================================================= -->

<script>

document.addEventListener('DOMContentLoaded', function () {

    const tableBody = document.getElementById('applicantTable');

    if (!tableBody) {
        return;
    }

    const rows = Array.from(
        tableBody.querySelectorAll('tr')
    );

    const rowsPerPage = 10;

    let currentPage = 1;

    let filteredRows = [...rows];


    /*
    |--------------------------------------------------------------------------
    | Elements
    |--------------------------------------------------------------------------
    */

    const searchInput =
        document.getElementById('searchApplicant');

    const boardFilter =
        document.getElementById('boardFilter');

    const districtFilter =
    
        document.getElementById('districtFilter');

    const currentPageElement =
        document.getElementById('currentPage');

    const totalPagesElement =
        document.getElementById('totalPages');

    const prevButton =
        document.getElementById('prevPage');

    const nextButton =
        document.getElementById('nextPage');

    const recordInfo =
        document.getElementById('recordInfo');

    const selectAll =
        document.getElementById('selectAll');


    /*
    |--------------------------------------------------------------------------
    | Get Cell Value
    |--------------------------------------------------------------------------
    */

    function getCellValue(row, index)
    {
        const cells = row.querySelectorAll('td');

        if (!cells[index]) {
            return '';
        }

        return cells[index].innerText
            .toLowerCase()
            .trim();
    }


    /*
    |--------------------------------------------------------------------------
    | Apply Search + Filters
    |--------------------------------------------------------------------------
    */

    function applyFilters()
    {
        const search =
            searchInput
                ? searchInput.value.toLowerCase().trim()
                : '';

     const selectedBoards = Array.from(
    document.querySelectorAll('.board-checkbox:checked')
).map(function (checkbox) {
    return checkbox.value.trim().toLowerCase();
});

const selectedDistricts = Array.from(
    document.querySelectorAll('.district-checkbox:checked')
).map(function(checkbox) {
    return checkbox.value.toLowerCase().trim();
});
const selectedPmtRanges = Array.from(
    document.querySelectorAll('.pmt-checkbox:checked')
).map(function (checkbox) {
    return checkbox.value;
});

        filteredRows = rows.filter(function (row)
        {

            const cells = row.querySelectorAll('td');

          /*
 * Table columns:
 *
 * 0 = Checkbox
 * 1 = ID
 * 2 = Name
 * 3 = Father Name
 * 4 = CNIC
 * 5 = Phone
 * 6 = District
 * 7 = Board
 * 8 = PMT Score
 * 9 = Fit To Work
 */

            if (cells.length < 10) {
                return false;
            }


            const id =
                getCellValue(row, 1);

            const name =
                getCellValue(row, 2);

            const fatherName =
                getCellValue(row, 3);

            const cnic =
                getCellValue(row, 4);

            const phone =
                getCellValue(row, 5);

           const district =
    getCellValue(row, 6);

const board =
    getCellValue(row, 7);

    const pmtScore =
    parseFloat(getCellValue(row, 8)) || 0;


            /*
            |--------------------------------------------------------------------------
            | Search
            |--------------------------------------------------------------------------
            */

            const matchesSearch =
                search === '' ||

                id.includes(search) ||

                name.includes(search) ||

                fatherName.includes(search) ||

                cnic.includes(search) ||

                phone.includes(search) ||

                board.includes(search) ||

                district.includes(search);


            /*
            |--------------------------------------------------------------------------
            | Board Filter
            |--------------------------------------------------------------------------
            */

           const matchesBoard =
    selectedBoards.length === 0 ||
    selectedBoards.includes(board);

            /*
            |--------------------------------------------------------------------------
            | District Filter
            |--------------------------------------------------------------------------
            */

           const matchesDistrict =
    selectedDistricts.length === 0 ||
    selectedDistricts.includes(district);

    const matchesPmt =
    selectedPmtRanges.length === 0 ||
    selectedPmtRanges.some(function (range) {

        const parts = range.split('-');

        const min = parseFloat(parts[0]);
        const max = parseFloat(parts[1]);

        return pmtScore >= min && pmtScore <= max;
    });

           return (
    matchesSearch &&
    matchesBoard &&
    matchesDistrict &&
    matchesPmt
);

        });


        /*
        |--------------------------------------------------------------------------
        | Reset To First Page
        |--------------------------------------------------------------------------
        */

        currentPage = 1;


        /*
        |--------------------------------------------------------------------------
        | Reset Select All
        |--------------------------------------------------------------------------
        */

        if (selectAll) {
            selectAll.checked = false;
        }


        document
            .querySelectorAll('.applicant-checkbox')
            .forEach(function (checkbox) {
                checkbox.checked = false;
            });


        /*
        |--------------------------------------------------------------------------
        | Display Current Page
        |--------------------------------------------------------------------------
        */

        renderPage();
    }


    /*
    |--------------------------------------------------------------------------
    | Render Pagination
    |--------------------------------------------------------------------------
    */

    function renderPage()
    {

        const totalRecords =
            filteredRows.length;


        const totalPages =
            Math.max(
                1,
                Math.ceil(
                    totalRecords / rowsPerPage
                )
            );


        /*
        |--------------------------------------------------------------------------
        | Make sure current page is valid
        |--------------------------------------------------------------------------
        */

        if (currentPage > totalPages) {
            currentPage = totalPages;
        }


        const start =
            (currentPage - 1) * rowsPerPage;


        const end =
            start + rowsPerPage;


        /*
        |--------------------------------------------------------------------------
        | Hide All Rows
        |--------------------------------------------------------------------------
        */

        rows.forEach(function (row) {
            row.style.display = 'none';
        });


        /*
        |--------------------------------------------------------------------------
        | Show Only Current Page
        |--------------------------------------------------------------------------
        */

        filteredRows.forEach(function (row, index)
        {

            if (
                index >= start &&
                index < end
            ) {
                row.style.display = '';
            }

        });


        /*
        |--------------------------------------------------------------------------
        | Page Number
        |--------------------------------------------------------------------------
        */

        if (currentPageElement) {

            currentPageElement.innerText =
                currentPage;

        }


        /*
        |--------------------------------------------------------------------------
        | Total Pages
        |--------------------------------------------------------------------------
        */

        if (totalPagesElement) {

            totalPagesElement.innerText =
                totalPages;

        }


        /*
        |--------------------------------------------------------------------------
        | Record Information
        |--------------------------------------------------------------------------
        */

        if (recordInfo) {

            if (totalRecords === 0) {

                recordInfo.innerText =
                    'Showing 0 records';

            } else {

                const showingFrom =
                    start + 1;

                const showingTo =
                    Math.min(
                        end,
                        totalRecords
                    );

                recordInfo.innerText =
                    'Showing ' +
                    showingFrom +
                    ' - ' +
                    showingTo +
                    ' of ' +
                    totalRecords +
                    ' records';
            }

        }


        /*
        |--------------------------------------------------------------------------
        | Previous Button
        |--------------------------------------------------------------------------
        */

        if (prevButton) {

            prevButton.disabled =
                currentPage === 1;

        }


        /*
        |--------------------------------------------------------------------------
        | Next Button
        |--------------------------------------------------------------------------
        */

        if (nextButton) {

            nextButton.disabled =
                currentPage === totalPages ||
                totalRecords === 0;

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Previous Page
    |--------------------------------------------------------------------------
    */

    if (prevButton) {

        prevButton.addEventListener(
            'click',
            function ()
            {

                if (currentPage > 1) {

                    currentPage--;

                    renderPage();

                }

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | Next Page
    |--------------------------------------------------------------------------
    */

    if (nextButton) {

        nextButton.addEventListener(
            'click',
            function ()
            {

                const totalPages =
                    Math.max(
                        1,
                        Math.ceil(
                            filteredRows.length /
                            rowsPerPage
                        )
                    );


                if (
                    currentPage < totalPages
                ) {

                    currentPage++;

                    renderPage();

                }

            }
        );

    }

   /*
|--------------------------------------------------------------------------
| Search Function
|--------------------------------------------------------------------------
*/

window.searchApplicants = function () {

    const searchValue = searchInput
        ? searchInput.value.trim()
        : '';

    // Apply search/filter
    applyFilters();

    // Agar search kiya gaya hai aur result mila hai
    if (searchValue !== '' && filteredRows.length > 0) {

        // Matching applicant(s) automatically select
        filteredRows.forEach(function (row) {

            const checkbox = row.querySelector(
                '.applicant-checkbox'
            );

            if (checkbox) {
                checkbox.checked = true;
            }

        });

        // Select All ko bhi update karein
        if (selectAll) {
            selectAll.checked =
                filteredRows.length === rows.length;
        }
    }

    // Agar data nahi mila
    if (searchValue !== '' && filteredRows.length === 0) {

        alert(
            'Data not found. Please enter a valid CNIC, Name, or Phone No.'
        );

        // Search box clear
        if (searchInput) {
            searchInput.value = '';
        }

        // Saara data dobara show
        applyFilters();
    }
};


/*
|--------------------------------------------------------------------------
| Board + District Filter Function
|--------------------------------------------------------------------------
*/

window.filterApplicants = function () {

    applyFilters();

};

    /*
    |--------------------------------------------------------------------------
    | Search On Enter
    |--------------------------------------------------------------------------
    */

if (searchInput) {

    // Search only when Enter is pressed
    searchInput.addEventListener('keydown', function (event) {

        if (event.key === 'Enter') {
            event.preventDefault();
            applyFilters();
        }

    });

    // When search box becomes completely empty,
    // show all applicants again
    searchInput.addEventListener('input', function () {

        if (this.value.trim() === '') {

            // Clear search
            this.value = '';

            // Show all records
            applyFilters();

        }

    });

}


    /*
    |--------------------------------------------------------------------------
    | Initial Page Load
    |--------------------------------------------------------------------------
    */

    applyFilters();

});



/*
|--------------------------------------------------------------------------
| MAIN SELECT ALL
|--------------------------------------------------------------------------
*/

function toggleMainCheckboxes()
{

    const selectAll =
        document.getElementById('selectAll');

    const checkboxes =
        document.querySelectorAll(
            '#applicantTable .applicant-checkbox'
        );


    checkboxes.forEach(function (checkbox)
    {

        if (
            checkbox.closest('tr').style.display !== 'none'
        ) {

            checkbox.checked =
                selectAll.checked;

        }

    });

}
function handleApplicantCheckbox(checkbox)
{
    // Checkbox select/unselect sirf selection change karega.
    // Table ki rows hide nahi hongi.

    const checkedBoxes = document.querySelectorAll(
        '#applicantTable .applicant-checkbox:checked'
    );

    console.log(
        'Selected Applicants:',
        Array.from(checkedBoxes).map(function(item) {
            return item.value;
        })
    );

    // Select All checkbox ki state update karein
    const allCheckboxes = document.querySelectorAll(
        '#applicantTable .applicant-checkbox'
    );

    const selectAll = document.getElementById('selectAll');

    if (selectAll && allCheckboxes.length > 0)
    {
        selectAll.checked =
            checkedBoxes.length === allCheckboxes.length;
    }
}



/*
|--------------------------------------------------------------------------
| OPEN ALL APPLICANTS MODAL
|--------------------------------------------------------------------------
*/

function openAllApplicantsModal(checkbox)
{
    const modal = document.getElementById('allApplicantsModal');

    if (!modal) return;

    // Sirf jab Main Select All CHECK ho
    if (checkbox && checkbox.checked)
    {
        modal.classList.remove('hidden');

        // =====================================
        // Modal Select All ko initially UNCHECK rakhein
        // =====================================

        const modalSelectAll =
            document.getElementById('modalSelectAll');

        if (modalSelectAll)
        {
            modalSelectAll.checked = false;
        }

        // =====================================
        // Modal ke applicant checkboxes UNCHECK
        // =====================================

        const modalCheckboxes = document.querySelectorAll(
            '#modalApplicantTable .modal-applicant-checkbox'
        );

        modalCheckboxes.forEach(function(item)
        {
            item.checked = false;
        });

        // =====================================
        // Pagination hide
        // =====================================

        const pagination = document.querySelector(
            '#allApplicantsModal #modalPagination'
        );

        if (pagination)
        {
            pagination.style.display = 'none';
        }
    }
}





/*
|--------------------------------------------------------------------------
| CLOSE MODAL
|--------------------------------------------------------------------------
*/

function closeAllApplicantsModal()
{
    const modal = document.getElementById('allApplicantsModal');

    if (modal) {
        modal.classList.add('hidden');
    }

    // Main table par wapas
    const mainSelectAll = document.getElementById('selectAll');

    if (mainSelectAll) {
        mainSelectAll.checked = false;
    }
}



/*
|--------------------------------------------------------------------------
| MODAL SEARCH
|--------------------------------------------------------------------------
*/

function searchModalApplicants()
{
    const input = document.getElementById('modalSearchApplicant');

    if (!input) {
        return;
    }

    const search = input.value.toLowerCase().trim();

    const rows = document.querySelectorAll(
        '#modalApplicantTable tr'
    );

    let visibleRecords = 0;

    rows.forEach(function (row)
    {
        const cells = row.querySelectorAll('td');

        if (cells.length === 0) {
            return;
        }

        const rowText = row.innerText.toLowerCase();

        if (search === '' || rowText.includes(search)) {

            row.style.display = '';
            visibleRecords++;

        } else {

            row.style.display = 'none';

            // Hidden rows ko unselect karein
            const checkbox = row.querySelector(
                '.modal-applicant-checkbox'
            );

            if (checkbox) {
                checkbox.checked = false;
            }
        }
    });

    const recordInfo =
        document.getElementById('modalRecordInfo');

    if (recordInfo) {
        recordInfo.innerText =
            'Showing ' + visibleRecords + ' records';
    }

    // ================================
    // SEARCH RESULT AUTOMATIC SELECT
    // ================================

    if (search !== '' && visibleRecords > 0) {

        const modalCloseX = document.getElementById('modalCloseX');

if (modalCloseX) {
    modalCloseX.style.display = 'none';
}

        rows.forEach(function (row)
        {
            if (row.style.display !== 'none') {

                const checkbox = row.querySelector(
                    '.modal-applicant-checkbox'
                );

                if (checkbox) {
                    checkbox.checked = true;
                }
            }
        });

       
       // Search result ke baad Select All ko unchecked rakhein
const modalSelectAll =
    document.getElementById('modalSelectAll');

if (modalSelectAll) {
    modalSelectAll.checked = false;
}

    // ================================
    // SEARCH CLEAR = SHOW X
    // ================================

    if (search === '') {

        const modalCloseX =
            document.getElementById('modalCloseX');

        if (modalCloseX) {
            modalCloseX.style.display = 'flex';
        }
    }
    }

    // ================================
    // DATA NOT FOUND
    // ================================

    if (search !== '' && visibleRecords === 0) {

        alert(
            'Data not found. Please enter a valid CNIC, Name, or Phone No.'
        );

        // Search box clear
        input.value = '';

        // Saare records show
        rows.forEach(function (row)
        {
            const cells = row.querySelectorAll('td');

            if (cells.length > 0) {
                row.style.display = '';
            }
        });

        if (recordInfo) {
            recordInfo.innerText =
                'Showing ' + rows.length + ' records';
        }

        // Select All reset
        const modalSelectAll =
            document.getElementById('modalSelectAll');

        if (modalSelectAll) {
            modalSelectAll.checked = false;
        }
    }
}



/*
|--------------------------------------------------------------------------
| MODAL SELECT ALL
|--------------------------------------------------------------------------
*/

function toggleModalCheckboxes(checkbox)
{
    const modalCheckboxes = Array.from(
        document.querySelectorAll(
            '#modalApplicantTable .modal-applicant-checkbox'
        )
    );

    // Sirf visible rows ke checkboxes
    const visibleCheckboxes = modalCheckboxes.filter(function(item)
    {
        const row = item.closest('tr');

        return row &&
               row.style.display !== 'none';
    });

    // Agar koi applicant available nahi hai
    if (visibleCheckboxes.length === 0)
    {
        checkbox.checked = false;
        return;
    }

    // Available/visible applicants ko select/unselect karein
    visibleCheckboxes.forEach(function(item)
    {
        item.checked = checkbox.checked;
    });
}




/*
|--------------------------------------------------------------------------
| CLOSE MODAL WHEN CLICKING OUTSIDE
|--------------------------------------------------------------------------
*/

document.addEventListener(
    'click',
    function (event)
    {

        const modal =
            document.getElementById(
                'allApplicantsModal'
            );


        if (!modal) {
            return;
        }


        if (
            event.target === modal
        ) {

            modal.classList.add(
                'hidden'
            );

        }

    }
);



/*
|--------------------------------------------------------------------------
| ESC KEY CLOSE MODAL
|--------------------------------------------------------------------------
*/

document.addEventListener(
    'keydown',
    function (event)
    {

        if (event.key !== 'Escape') {
            return;
        }


        const modal =
            document.getElementById(
                'allApplicantsModal'
            );


        if (modal) {

            modal.classList.add(
                'hidden'
            );

        }

    }
);
function toggleDistrictDropdown()
{
    const dropdown = document.getElementById('districtDropdown');

    if (dropdown) {
        dropdown.classList.toggle('hidden');
    }
}
function toggleBoardDropdown()
{
    const dropdown = document.getElementById('boardDropdown');

    if (dropdown) {
        dropdown.classList.toggle('hidden');
    }
}
function applyBoardFilter()
{
    const selectedBoards = Array.from(
        document.querySelectorAll('.board-checkbox:checked')
    ).map(function (checkbox) {
        return checkbox.value.trim().toLowerCase();
    });

    console.log('Selected Boards:', selectedBoards);

    if (typeof window.filterApplicants === 'function') {
        window.filterApplicants();
    }
}
function togglePmtDropdown()
{
    const dropdown = document.getElementById('pmtDropdown');

    if (dropdown) {
        dropdown.classList.toggle('hidden');
    }
}


function applyPmtFilter()
{
    const selectedPmtRanges = Array.from(
        document.querySelectorAll('.pmt-checkbox:checked')
    ).map(function (checkbox) {
        return checkbox.value;
    });

    console.log('Selected PMT Ranges:', selectedPmtRanges);

    if (typeof window.filterApplicants === 'function') {
        window.filterApplicants();
    }
}
function applyDistrictFilter()
{
    const selectedDistricts = Array.from(
        document.querySelectorAll('.district-checkbox:checked')
    ).map(function (checkbox) {
        return checkbox.value.trim().toLowerCase();
    });

    console.log('Selected Districts:', selectedDistricts);

    if (typeof window.filterApplicants === 'function') {
        window.filterApplicants();
    }
}
function handleModalApplicantCheckbox(checkbox)
{
    const modalSelectAll = document.getElementById('modalSelectAll');

    if (!modalSelectAll) {
        return;
    }

    // Agar koi bhi individual checkbox unchecked hai
    // to Select All automatically unchecked ho jayega
    const allCheckboxes = document.querySelectorAll(
        '#modalApplicantTable .modal-applicant-checkbox'
    );

    const allChecked = Array.from(allCheckboxes).every(function(item)
    {
        return item.checked;
    });

    modalSelectAll.checked = allChecked;
}
function closeDistrictDropdown()
{
    const dropdown = document.getElementById('districtDropdown');

    if (dropdown) {
        dropdown.classList.add('hidden');
    }
}
function closeBoardDropdown()
{
    const dropdown = document.getElementById('boardDropdown');

    if (dropdown) {
        dropdown.classList.add('hidden');
    }
}
function closePmtDropdown()
{
    const dropdown = document.getElementById('pmtDropdown');

    if (dropdown) {
        dropdown.classList.add('hidden');
    }
}

function SubmitApplicants()
{
const confirmed = confirm(
    'Are you sure you want to transfer the selected applicant(s) to the database?'
);

if (!confirmed) {
    return;
}

    const selectedApplicants = Array.from(
        document.querySelectorAll(
            '#applicantTable .applicant-checkbox:checked'
        )
    ).map(function (checkbox) {
        return checkbox.value;
    });

    console.log('Selected Applicants:', selectedApplicants);

    if (selectedApplicants.length === 0) {
        alert('Please select at least one applicant.');
        return;
    }

    fetch("{{ route('hc.eligible.create.submit') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Accept": "application/json"
        },
        body: JSON.stringify({
            applicants: selectedApplicants
        })
    })
    .then(response => response.json())
    .then(data => {
    console.log(data);

    if (data.success) {
        alert(
            data.message +
            '\n\nCreated: ' + data.created +
            '\nVerified in Database: ' + data.verified
        );

        window.location.reload();
    } else {
        alert(data.message);
    }

});
}


function createAndSubmitApplicants()
{
    const confirmed = confirm(
    'Are you sure you want to transfer the selected applicant(s) to the database?'
);

if (!confirmed) {
    return;
}
    const selectedApplicants = Array.from(
        document.querySelectorAll(
            '#modalApplicantTable .modal-applicant-checkbox:checked'
        )
    ).map(function (checkbox) {
        return checkbox.value;
    });

    console.log(
        'Second Table Selected Applicants:',
        selectedApplicants
    );

    if (selectedApplicants.length === 0) {
        alert('Please select at least one applicant.');
        return;
    }

    fetch("{{ route('hc.eligible.create.submit') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Accept": "application/json"
        },
        body: JSON.stringify({
            applicants: selectedApplicants
        })
    })
    .then(response => response.json())
    .then(data => {

        console.log('Second Table Submit Response:', data);

        if (data.success) {

            alert(
                data.message +
                '\n\nCreated: ' + data.created +
                '\nVerified in Database: ' + data.verified
            );

            window.location.reload();

        } else {

            alert(data.message);

        }
    })
    .catch(error => {

        console.error('Submit Error:', error);

        alert('Something went wrong while submitting applicants.');

    });
}
const modalSearchInput =
    document.getElementById('modalSearchApplicant');

if (modalSearchInput) {

    // Enter press = Search
    modalSearchInput.addEventListener('keydown', function (event) {

        if (event.key === 'Enter') {
            event.preventDefault();
            searchModalApplicants();
        }

    });

    // Search box empty = show all records
    modalSearchInput.addEventListener('input', function () {

        if (this.value.trim() === '') {
            searchModalApplicants();
        }

    });

}
</script>


</body>

</html>