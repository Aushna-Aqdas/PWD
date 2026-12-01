<x-ccrs-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
    <div x-data="{
        openSection: '{{ session('activeSection') ?? (request()->has('type') ? 'newly_list' : 'null') }}',
        showEditModal: false,
        selectedWorker: null
    }" x-init="@if (session('success')) openSection = '{{ session('activeSection') ?? 'forwarded_list' }}'; @endif">
        <div class="border-b border-slate-200 pt-10 pb-24 px-8 shadow-sm"
            style="background: linear-gradient(135deg, #e8f8f2 0%, #c5ead9 50%, #d4f0e4 100%);">
            <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
                <div>
                    <div class="flex items-center gap-3 mb-2 ">

                        <h1 class="text-2xl font-black text-slate-800 tracking-tight leading-tight">
                            District Management
                        </h1>
                    </div>
                    <p class="text-[13px] font-bold text-slate-500 uppercase tracking-[0.15em]">
                        Monitoring Referral Flow & Officer Efficiency
                    </p>
                </div>

                <div class="flex items-center gap-5">
                    <div class="text-right hidden md:block">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Live Pulse
                        </p>
                        <p class="text-lg font-black text-slate-700">{{ now()->format('l, jS F') }}</p>
                    </div>
                    <div class="bg-white/60 backdrop-blur-md p-2 rounded-2xl border border-white shadow-sm">
                        <div class="px-3 py-1 bg-emerald-500 rounded-xl flex items-center gap-2">
                            <span class="w-1.5 h-1.5 bg-white rounded-full animate-pulse"></span>
                            <span class="text-[10px] font-black text-white uppercase tracking-tighter">Active</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-8 -mt-16">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                @php
                    $stats = [
                        [
                            'label' => 'Total Received',
                            'value' => $dashboardStats['total'],
                            'icon' =>
                                'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
                            'section' => 'total_list',
                            'bg' => 'linear-gradient(135deg, #e8f8f2 0%, #f6fdfb 100%)',
                            'border' => '#3eb485',
                            'text' => '#0f6e56',
                        ],
                        [
                            'label' => 'Newly Received',
                            'value' => $dashboardStats['newly'],
                            'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
                            'section' => 'newly_list',
                            'bg' => 'linear-gradient(135deg, #edf8e8 0%, #f7fdf4 100%)',
                            'border' => '#c0dd97',
                            'text' => '#3b6d11',
                        ],
                        [
                            'label' => 'Forwarded to AD',
                            'value' => $dashboardStats['forwarded'],
                            'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
                            'section' => 'forwarded_list',
                            'bg' => 'linear-gradient(135deg, #fef9ec 0%, #fffef8 100%)',
                            'border' => '#fac775',
                            'text' => '#854f0b',
                        ],
                        [
                            'label' => 'Referred by AD',
                            'value' => $dashboardStats['referred'],
                            'icon' => 'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4',
                            'section' => 'referred_list',
                            'bg' => 'linear-gradient(135deg, #eef6ff 0%, #f7faff 100%)',
                            'border' => '#b5d4f4',
                            'text' => '#185fa5',
                        ],
                    ];
                @endphp

                @foreach ($stats as $stat)
                    <!-- Outer Wrapper with extra transition -->
                    <div class="group transform transition-all duration-500 hover:-translate-y-2">

                        <!-- Main Card -->
                        <div @click="openSection = (openSection === '{{ $stat['section'] }}' ? null : '{{ $stat['section'] }}')"
                            class="p-5 rounded-[2rem] border-2 transition-all duration-300 flex items-center gap-5 cursor-pointer overflow-hidden relative shadow-sm group-hover:shadow-[0_20px_50px_rgba(0,0,0,0.1)]"
                            style="background: {{ $stat['bg'] }}; border-color: {{ $stat['border'] }};">

                            <!-- Icon: Added bounce-like movement on hover -->
                            <div class="flex-shrink-0 w-12 h-12 rounded-2xl flex items-center justify-center transition-all duration-500 ease-out group-hover:rotate-[12deg] group-hover:scale-110 bg-white/80 border shadow-sm"
                                style="border-color: {{ $stat['border'] }}; color: {{ $stat['text'] }};">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="{{ $stat['icon'] }}" />
                                </svg>
                            </div>

                            <!-- Text Content -->
                            <div class="z-10">
                                <p class="text-[10px] font-black uppercase tracking-widest leading-tight transition-all duration-300 group-hover:tracking-[0.15em]"
                                    style="color: {{ $stat['text'] }}; opacity: 0.8;">
                                    {{ $stat['label'] }}
                                </p>
                                <p class="text-2xl font-black leading-none mt-1 transition-all duration-500 group-hover:scale-110 origin-left"
                                    style="color: {{ $stat['text'] }};">
                                    {{ $stat['value'] }}
                                </p>
                            </div>

                            <!-- Background Decorative Shape: Animates on hover -->
                            <div class="absolute -right-6 -bottom-6 w-20 h-20 rounded-full opacity-[0.07] transition-all duration-1000 group-hover:scale-[2.5] group-hover:opacity-[0.12]"
                                style="background-color: {{ $stat['text'] }};">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Slide-down Table Section -->
            <div x-show="openSection === 'newly_list'" x-transition:enter="transition ease-out duration-500"
                x-transition:enter-start="opacity-0 -translate-y-10" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-300"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-10"
                class="max-w-7xl mx-auto px-8 mt-6" x-cloak>
                <div
                    class="bg-white rounded-[2.5rem] border border-slate-200 shadow-2xl overflow-hidden animate-fadeIn">

                    <!-- Header -->
                    <div
                        class="px-8 py-5 border-b border-slate-100 flex justify-between items-center bg-gradient-to-r from-emerald-50 to-white">
                        <div>
                            <h2 class="text-xl font-black text-slate-800 uppercase tracking-tight">Newly Received
                                Workers</h2>
                            <p class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Total Records:
                                {{ count($workers ?? []) }}</p>
                        </div>
                        <div
                            class="flex flex-wrap gap-3 mb-6 p-2 bg-slate-100/50 rounded-2xl border border-slate-200/60">
                            @foreach (['all' => 'All', 'Factory' => 'Factory', 'Shop' => 'Shop', 'brickkiln' => 'Brick Kiln', 'childlabour' => 'Other'] as $key => $label)
                                <a href="{{ url()->current() }}?type={{ $key }}"
                                    class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all duration-300 
                                    {{ request('type', 'all') == $key
                                        ? 'bg-white text-emerald-600 shadow-md ring-1 ring-slate-200 scale-105'
                                        : 'text-slate-500 hover:bg-white/50 hover:text-slate-700' }}">
                                    {{ $label }}
                                </a>
                            @endforeach
                        </div>
                        <button @click="openSection = null"
                            class="p-2 hover:bg-slate-100 rounded-full transition-colors">
                            <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">

                        <!-- Messages Section -->
                        @if (session('success'))
                            <div
                                class="mx-6 mt-4 bg-emerald-100 border border-emerald-300 text-emerald-700 px-5 py-3 rounded-2xl flex items-center gap-3 text-sm font-semibold">
                                ✅ {{ session('success') }}
                            </div>
                        @endif


                        <!-- Table Section -->
                        <div class="p-6 overflow-x-auto overflow-y-visible">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="bg-emerald-50 border-b-2 border-emerald-200">
                                        <th
                                            class="p-4 text-left font-semibold text-emerald-800 uppercase tracking-wider">
                                            Worker Name</th>
                                        <th
                                            class="p-4 text-left font-semibold text-emerald-800 uppercase tracking-wider">
                                            CNIC / B-Form</th>
                                        <th
                                            class="p-4 text-left font-semibold text-emerald-800 uppercase tracking-wider">
                                            Age</th>
                                        <th
                                            class="p-4 text-left font-semibold text-emerald-800 uppercase tracking-wider">
                                            Type</th>
                                        <th
                                            class="p-4 text-left font-semibold text-emerald-800 uppercase tracking-wider">
                                            Address</th>
                                        <th
                                            class="p-4 text-center font-semibold text-emerald-800 uppercase tracking-wider">
                                            Field Assignment</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 bg-white">
                                    @foreach ($workers as $worker)
                                        <tr class="hover:bg-emerald-50/70 transition-colors">

                                            <!-- WORKER NAME -->
                                            <td class="p-4 font-medium text-emerald-700 cursor-pointer hover:underline"
                                                onclick='openProfileModal(@json($worker))'>
                                                <div class="flex items-center gap-3">
                                                    <div
                                                        class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600 font-bold text-xs">
                                                        {{ substr($worker->child_worker_name, 0, 1) }}
                                                    </div>
                                                    {{ $worker->child_worker_name }}
                                                </div>
                                            </td>

                                            <!-- CNIC -->
                                            <td class="p-4 text-gray-600">
                                                {{ $worker->cnic_b_form ?? 'N/A' }}
                                            </td>

                                            <!-- AGE -->
                                            <td class="p-4 text-gray-600">
                                                {{ $worker->child_worker_age }} Years
                                            </td>

                                            <!-- TYPE -->
                                            <td class="p-4">
                                                <span
                                                    class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest
                                                     {{ $worker->type == 'Factory'
                                                            ? 'bg-blue-100 text-blue-600'
                                                            : ($worker->type == 'Shop'
                                                                    ? 'bg-purple-100 text-purple-600'
                                                                    : ($worker->type == 'brickkiln'
                                                                        ? 'bg-orange-100 text-orange-600'
                                                                        : 'bg-amber-100 text-amber-600')) }}">
                                                    {{ $worker->type }}
                                                </span>
                                            </td>

                                            <!-- ADDRESS — Tooltip -->
                                            <td class="p-4 text-gray-600">
                                                <div class="relative group/addr">
                                                    <span
                                                        class="block truncate max-w-[150px] cursor-help text-gray-600">
                                                        {{ $worker->address ?? 'N/A' }}
                                                    </span>
                                                    @if ($worker->address)
                                                        <div
                                                            class="pointer-events-none absolute z-[999] hidden group-hover/addr:block 
                                            bottom-full right-0 mb-2 bg-slate-800 text-white text-xs 
                                            rounded-xl px-4 py-3 shadow-xl leading-6
                                            w-72 break-words whitespace-normal text-left">
                                                            {{ $worker->address }}
                                                            <div
                                                                class="absolute top-full right-4 border-4 border-transparent border-t-slate-800">
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </td>

                                            <!-- FIELD ASSIGNMENT -->
                                            <td class="p-4">
                                                <div x-data="{ selectedAD: '', selectedName: '' }" class="flex items-center justify-center">
                                                    <div
                                                        class="flex items-center shadow-md rounded-2xl overflow-hidden border-2 border-gray-100 focus-within:border-emerald-500 transition-all bg-white">

                                                        <!-- Searchable input (datalist) -->
                                                        <input list="adsw-list" x-model="selectedName"
                                                            @input="selectedAD = $event.target.value"
                                                            placeholder="Type to search ADSW..."
                                                            class="bg-gray-50 text-gray-700 text-sm font-medium px-4 py-3 outline-none border-none h-12 w-64 cursor-pointer focus:bg-white transition-all"
                                                            autocomplete="off">

                                                        <datalist id="adsw-list">
                                                            @forelse ($adswUsers as $adsw)
                                                                <option value="{{ $adsw->name }}"></option>
                                                            @empty
                                                                <option value="">No ADSW found in your district
                                                                </option>
                                                            @endforelse
                                                        </datalist>

                                                        <form
                                                            action="{{ route('ccrs.workers.approve', $worker->id) }}"
                                                            method="POST" @click.stop>
                                                            @csrf
                                                            <input type="hidden" name="ad_id"
                                                                :value="selectedAD">
                                                            <button type="submit" :disabled="!selectedAD"
                                                                :class="selectedAD ?
                                                                    'bg-emerald-600 hover:bg-emerald-700 text-white shadow-lg' :
                                                                    'bg-gray-100 text-gray-400 cursor-not-allowed'"
                                                                class="px-6 py-3 text-xs font-black uppercase tracking-widest transition-all flex items-center gap-2 h-12 border-l-2 border-gray-100">
                                                                <span>Forward</span>
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    :class="selectedAD ? 'translate-x-1 opacity-100' :
                                                                        'opacity-30'"
                                                                    class="h-4 w-4 transform transition-all duration-300"
                                                                    fill="none" viewBox="0 0 24 24"
                                                                    stroke="currentColor">
                                                                    <path stroke-linecap="round"
                                                                        stroke-linejoin="round" stroke-width="2"
                                                                        d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                                                </svg>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>



                </div>
            </div>
            <!-- Slide-down Table for Forwarded to AD -->
            <div x-show="openSection === 'forwarded_list'" x-transition:enter="transition ease-out duration-500"
                x-transition:enter-start="opacity-0 -translate-y-10"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-300"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-10" class="max-w-7xl mx-auto px-8 mt-6" x-cloak>

                <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-2xl overflow-visible   ">
                    <!-- Header -->
                    <div
                        class="px-8 py-5 border-b border-slate-100 flex justify-between items-center bg-gradient-to-r from-blue-50 to-white">
                        <div>
                            <h2 class="text-xl font-black text-slate-800 uppercase tracking-tight">Forwarded to AD</h2>
                            <p class="text-xs font-bold text-blue-600 uppercase tracking-wider">Review Assessment
                                Status</p>
                        </div>
                        <button @click="openSection = null"
                            class="p-2 hover:bg-slate-100 rounded-full transition-colors">
                            <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="p-6 overflow-visible">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-blue-50 border-b-2 border-blue-200">
                                    <th class="p-4 text-left font-semibold text-blue-800 uppercase">Name</th>
                                    <th class="p-4 text-left font-semibold text-blue-800 uppercase">CNIC No.</th>
                                    <th class="p-4 text-left font-semibold text-blue-800 uppercase">Age</th>
                                    <th class="p-4 text-left font-semibold text-blue-800 uppercase">Gender</th>
                                    <th class="p-4 text-left font-semibold text-blue-800 uppercase">Address</th>
                                    <th class="p-4 text-center font-semibold text-blue-800 uppercase">Forwarded Date
                                    </th>
                                    <th class="p-4 text-left font-semibold text-blue-800 uppercase">Forwarded To</th>
                                    <th class="p-4 text-center font-semibold text-blue-800 uppercase">Actions</th>
                                    <th class="p-4 text-center font-semibold text-blue-800 uppercase">Initial
                                        Assessment</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($forwardedWorkers as $worker)
                                    <tr class="hover:bg-blue-50/50 transition-colors">
                                        <td class="p-4 font-medium text-slate-700">{{ $worker->child_worker_name }}
                                        </td>
                                        <td class="p-4 text-slate-600">{{ $worker->cnic_b_form ?? 'N/A' }}</td>
                                        <td class="p-4 text-gray-600">{{ $worker->child_worker_age }} Years</td>
                                        <td class="p-4 text-gray-600">{{ $worker->gender }}</td>
                                        <td class="p-4 text-slate-600">
                                            {{ $worker->address ?? ($worker->district ?? 'N/A') }}</td>
                                        <td class="p-4 text-center text-gray-600">
                                            {{ $worker->updated_at->format('d-m-Y') }}
                                        </td>
                                        <td class="p-4 text-center">
                                            <span class="inline-block font-bold text-blue-700">
                                                {{ $worker->ad->name ?? 'Unknown AD' }}
                                            </span>
                                        </td>
                                        <td class="p-4 text-center relative">
                                            <div x-data="{ openEdit: false }" class="relative inline-block">


                                                <button @click="openEdit = !openEdit"
                                                    class="p-2 rounded-xl bg-blue-100 hover:bg-blue-200 text-blue-700 transition-all duration-300">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                </button>


                                                <div x-show="openEdit" @click.away="openEdit = false" x-cloak
                                                    x-transition:enter="transition ease-out duration-200"
                                                    x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                                                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                                    /* 'bottom-full mb-4' isko button ke upar rakhega. Agar row 1 hai
                                                    toh 'top-full mt-4' use karein */
                                                    class="absolute bottom-full mb-4 right-0 w-72 bg-white rounded-[2rem] shadow-[0_20px_50px_rgba(0,0,0,0.2)] border border-slate-100 p-6 z-[9999] origin-bottom-right">

                                                    <div
                                                        class="absolute -bottom-2 right-6 w-4 h-4 bg-white rotate-45 border-r border-b border-slate-100">
                                                    </div>

                                                    <h3 class="text-sm font-black text-slate-800 mb-1">Update
                                                        Assignment</h3>
                                                    <form
                                                        action="{{ route('ccrs.workers.updateForwardedAD', $worker->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        <select name="ad_id" required
                                                            class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:ring-4 focus:ring-blue-100 focus:border-blue-400 mb-4 transition-all outline-none">
                                                            <option value="">Select AD</option>
                                                            @foreach ($adswUsers as $ad)
                                                                <option value="{{ $ad->id }}"
                                                                    {{ $worker->ad_id == $ad->id ? 'selected' : '' }}>
                                                                    {{ $ad->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>

                                                        <button type="submit"
                                                            class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white py-3.5 rounded-2xl text-sm font-black shadow-lg shadow-blue-200 transition-all active:scale-95">
                                                            Update Now
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="p-4 text-center">
                                            <span
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold uppercase tracking-wider">
                                                <span
                                                    class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                                Forwarded
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="p-8 text-center text-slate-400 font-medium">
                                            No records have been forwarded to AD yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- Slide-down Table for Referred by AD -->
            <div x-show="openSection === 'referred_list'" x-transition:enter="transition ease-out duration-500"
                x-transition:enter-start="opacity-0 -translate-y-10"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-300"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-10" class="max-w-7xl mx-auto px-8 mt-6" x-cloak>

                <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-2xl overflow-hidden">
                    <!-- Header -->
                    <div
                        class="px-8 py-5 border-b border-slate-100 flex justify-between items-center bg-gradient-to-r from-purple-50 to-white">
                        <div>
                            <h2 class="text-xl font-black text-slate-800 uppercase tracking-tight">Referred by AD</h2>
                            <p class="text-xs font-bold text-purple-600 uppercase tracking-wider">Final Department
                                Referrals</p>
                        </div>
                        <button @click="openSection = null"
                            class="p-2 hover:bg-slate-100 rounded-full transition-colors">
                            <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Table -->
                    <div class="p-6 overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-purple-50 border-b-2 border-purple-200">
                                    <th class="p-4 text-left font-semibold text-purple-800">NAME</th>
                                    <th class="p-4 text-left font-semibold text-purple-800">B-FORM/CNIC NO.</th>
                                    <th class="p-4 text-center font-semibold text-purple-800">AGE</th>
                                    <th class="p-4 text-left font-semibold text-purple-800">EDUCATION</th>
                                    <th class="p-4 text-left font-semibold text-purple-800">GENDER</th>
                                    <th class="p-4 text-center font-semibold text-purple-800">REFERRED TO</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @foreach ($workersss as $worker)
                                    <tr class="hover:bg-purple-50/30 transition-colors">
                                        <td class="p-4 font-bold text-gray-700">{{ $worker->child_worker_name }}</td>
                                        <td class="p-4 text-gray-500 font-mono tracking-tight">
                                            {{ $worker->cnic_bform ?? 'N/A' }}
                                        </td>
                                        <td class="p-4 text-center">
                                            <span
                                                class="px-3 py-1 rounded-full font-bold {{ $worker->age < 14 ? 'bg-red-100 text-red-600' : 'bg-blue-100 text-blue-600' }}">
                                                {{ $worker->age }} yrs
                                            </span>
                                        </td>
                                        <td class="p-4 text-gray-600 font-medium">
                                            {{ $worker->education_level ?? 'No Education' }}</td>
                                        <td class="p-4 text-gray-600 font-semibold">{{ ucfirst($worker->gender) }}
                                        </td>

                                        <td class="p-4 text-center">
                                            <div class="flex items-center justify-center">
                                                <span
                                                    class="px-4 py-1.5 bg-purple-100 text-purple-700 border border-purple-200 rounded-2xl text-[10px] font-black uppercase tracking-widest flex items-center gap-2">
                                                    <span
                                                        class="w-1.5 h-1.5 bg-purple-500 rounded-full animate-pulse"></span>
                                                    {{ $worker->formBRecord->referral }}
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- TOTAL RECEIVED SECTION -->
            <div x-show="openSection === 'total_list'" x-transition:enter="transition ease-out duration-500"
                x-transition:enter-start="opacity-0 -translate-y-10"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-300"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-10" class="max-w-7xl mx-auto px-8 mt-6" x-cloak>

                <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
                    <!-- Header -->
                    <div class="bg-emerald-50 px-8 py-5 border-b border-emerald-100 flex justify-between items-center">
                        <div>
                            <h2 class="text-xl font-black text-slate-800 uppercase tracking-tight">Total Received
                                Records</h2>
                            <p class="text-xs font-bold text-blue-600 uppercase tracking-wider">All Registered Workers
                                List</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <span
                                class="bg-emerald-100 text-emerald-700 px-4 py-1.5 rounded-2xl text-xs font-bold border border-emerald-200">
                                Total Count: {{ $totalRecords->total() }}
                            </span>
                            <button @click="openSection = null"
                                class="p-2 hover:bg-emerald-100 rounded-full transition-colors text-emerald-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="p-6 overflow-x-auto scrollbar-hide">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-emerald-50/50 border-b-2 border-emerald-100">
                                    <th class="p-4 text-left font-semibold text-emerald-800">NAME</th>
                                    <th class="p-4 text-left font-semibold text-emerald-800">CNIC NO.</th>
                                    <th class="p-4 text-left font-semibold text-emerald-800">GENDER</th>
                                    <th class="p-4 text-center font-semibold text-emerald-800">AGE</th>
                                    <th class="p-4 text-left font-semibold text-emerald-800">ADDRESS</th>
                                    <th class="p-4 text-center font-semibold text-emerald-800">STATUS</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse ($totalRecords as $worker)
                                    <tr class="hover:bg-emerald-50/30 transition-colors">
                                        <td class="p-4 font-bold text-gray-700 uppercase">
                                            {{ $worker->child_worker_name }}</td>
                                        <td class="p-4 text-gray-500 font-mono">{{ $worker->cnic_b_form ?? 'N/A' }}
                                        </td>
                                        <td class="p-4 text-gray-600 font-semibold uppercase text-xs">
                                            {{ $worker->gender }}</td>
                                        <td class="p-4 text-center">
                                            <span
                                                class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full font-bold text-xs">
                                                {{ $worker->child_worker_age }} Yrs
                                            </span>
                                        </td>
                                        <td class="p-4 text-gray-600 font-semibold uppercase text-xs">
                                            {{ $worker->address ?? ($worker->district ?? 'N/A') }}</td>

                                        <!-- Status Column Logic -->
                                        <td class="p-4 text-center">
                                            @php
                                                $formB = \App\Models\FormBRecord::where(
                                                    'child_labour_id',
                                                    $worker->id,
                                                )->first();
                                            @endphp

                                            @if ($formB)
                                                @if (is_null($formB->referral))
                                                    <span
                                                        class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-green-100 text-green-700 text-[10px] font-black uppercase">
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                        </svg>
                                                        Initial Assessment Done
                                                    </span>
                                                @else
                                                    {{-- CASE 2: Form B hai aur referr null NAI hai --}}
                                                    <span
                                                        class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-purple-100 text-purple-700 text-[10px] font-black uppercase">
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4">
                                                            </path>
                                                        </svg>
                                                        Referred
                                                    </span>
                                                @endif
                                            @elseif (!is_null($worker->forwarded))
                                                {{-- CASE 3: Form B nahi hai, lekin forwarded status 'yes' ya filled hai --}}
                                                <span
                                                    class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-[10px] font-black uppercase">
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                        <path
                                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293l-4 4a1 1 0 01-1.414 0l-2-2a1 1 0 111.414-1.414L9 10.586l3.293-3.293a1 1 0 111.414 1.414z">
                                                        </path>
                                                    </svg>
                                                    Forwarded
                                                </span>
                                            @else
                                                {{-- CASE 4: Kuch bhi nahi hai, yani bilkul naya record hai --}}
                                                <span
                                                    class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-[10px] font-black uppercase">
                                                    <span
                                                        class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                                    New Record
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="p-8 text-center text-gray-400">No records found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="px-8 py-4 bg-gray-50 border-t border-gray-100">
                        {{ $totalRecords->links() }}
                    </div>
                </div>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-8 mt-12">

            <div class="mb-6 flex flex-col md:flex-row md:items-end justify-between gap-2 ml-2">
                <div class="flex items-center gap-3">
                    <div class="w-1.5 h-8 bg-emerald-500 rounded-full shadow-[0_0_10px_rgba(16,185,129,0.3)]"></div>
                    <h2 class="text-xl font-black tracking-tight text-slate-800 uppercase">
                        Officer Performance & Referral Core
                    </h2>
                </div>
            </div>

            <div class="max-w-7xl mx-auto px-8 mt-10 space-y-6">


                @foreach ($adswUsers as $officer)
                    <div
                        class="bg-white rounded-[2.5rem] border border-slate-200 shadow-[0_10px_30px_rgba(0,0,0,0.02)] hover:shadow-[0_20px_50px_rgba(0,0,0,0.06)] transition-all duration-500 overflow-hidden group/main">
                        <div class="flex flex-col lg:flex-row">


                            <div
                                class="lg:w-1/4 p-6 border-b lg:border-b-0 lg:border-r border-slate-100 bg-slate-50/50 flex flex-col justify-center transition-colors duration-300 group-hover/main:bg-white">
                                <div class="flex items-center gap-4 mb-6">
                                    <div
                                        class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-600 flex items-center justify-center text-white shadow-lg shadow-blue-200 group-hover/main:scale-110 transition-transform duration-300">
                                        <span class="text-lg font-bold">{{ substr($officer->name, 0, 1) }}</span>
                                    </div>
                                    <div>

                                        <h4 class="text-md font-black text-slate-800 leading-tight">
                                            {{ $officer->name }}
                                        </h4>

                                        <p class="text-[10px] font-bold text-blue-600 uppercase tracking-wider">
                                            {{ $officer->role }}
                                        </p>
                                    </div>
                                </div>

                                @php
                                    $received = $officer->received_count ?? 0;
                                    $assessed = $officer->assessed_count ?? 0;
                                    $referred = $officer->referred_count ?? 0;
                                    $pending = $officer->pending_count ?? 0;

                                    $completedWork = $assessed + $referred;

                                    $efficiency = $received > 0 ? round(($completedWork / $received) * 100) : 0;

                                    $efficiency = $efficiency > 100 ? 100 : $efficiency;
                                @endphp


                                <div class="space-y-2">
                                    <div class="flex justify-between items-end">
                                        <span
                                            class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Efficiency</span>
                                        <span class="text-xl font-black text-slate-800">{{ $efficiency }}%</span>
                                    </div>
                                    <div class="w-full h-2.5 bg-slate-200 rounded-full overflow-hidden">
                                        <div class="h-full bg-gradient-to-r from-blue-500 to-emerald-400 rounded-full transition-all duration-1000 group-hover/main:shadow-[0_0_8px_rgba(59,130,246,0.5)]"
                                            style="width: {{ $efficiency }}%"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Middle Section: Counter Cards Grid -->
                            <div class="lg:w-1/4 p-6 grid grid-cols-2 gap-3 bg-white">

                                <!-- 1. Received / Assigned -->
                                <div
                                    class="flex flex-col justify-between p-3 rounded-xl bg-blue-50/40 border border-blue-200 hover:bg-blue-100 hover:border-blue-400 hover:-translate-y-0.5 transition-all duration-300 cursor-pointer group">
                                    <div class="flex items-center gap-1.5 mb-1">
                                        <div class="w-1 h-3 bg-blue-500 rounded-full group-hover:h-4 transition-all">
                                        </div>
                                        <span
                                            class="text-[9px] font-bold text-slate-600 uppercase group-hover:text-blue-700 leading-none">Received</span>
                                    </div>
                                    <span class="text-md font-black text-blue-600 self-end">
                                        {{ $received }}
                                    </span>
                                </div>

                                <!-- 2. Assessed -->
                                <div
                                    class="flex flex-col justify-between p-3 rounded-xl bg-purple-50/40 border border-purple-200 hover:bg-purple-100 hover:border-purple-400 hover:-translate-y-0.5 transition-all duration-300 cursor-pointer group">
                                    <div class="flex items-center gap-1.5 mb-1">
                                        <div class="w-1 h-3 bg-purple-500 rounded-full group-hover:h-4 transition-all">
                                        </div>
                                        <span
                                            class="text-[9px] font-bold text-slate-600 uppercase group-hover:text-purple-700 leading-none">Assessed</span>
                                    </div>
                                    <span class="text-md font-black text-purple-600 self-end">
                                        {{ $assessed }}
                                    </span>
                                </div>

                                <!-- 3. Referred -->
                                <div
                                    class="flex flex-col justify-between p-3 rounded-xl bg-emerald-50/40 border border-emerald-200 hover:bg-emerald-100 hover:border-emerald-400 hover:-translate-y-0.5 transition-all duration-300 cursor-pointer group">
                                    <div class="flex items-center gap-1.5 mb-1">
                                        <div
                                            class="w-1 h-3 bg-emerald-500 rounded-full group-hover:h-4 transition-all">
                                        </div>
                                        <span
                                            class="text-[9px] font-bold text-slate-600 uppercase group-hover:text-emerald-700 leading-none">Referred</span>
                                    </div>
                                    <span class="text-md font-black text-emerald-600 self-end">
                                        {{ $referred }}
                                    </span>
                                </div>

                                <!-- 4. Pending -->
                                <div
                                    class="flex flex-col justify-between p-3 rounded-xl bg-orange-50/40 border border-orange-200 hover:bg-orange-100 hover:border-orange-400 hover:-translate-y-0.5 transition-all duration-300 cursor-pointer group">
                                    <div class="flex items-center gap-1.5 mb-1">
                                        <div class="w-1 h-3 bg-orange-500 rounded-full group-hover:h-4 transition-all">
                                        </div>
                                        <span
                                            class="text-[9px] font-bold text-slate-600 uppercase group-hover:text-orange-700 leading-none">Pending</span>
                                    </div>
                                    <span class="text-md font-black text-orange-600 self-end">
                                        {{ $pending }}
                                    </span>
                                </div>

                            </div>

                            <div
                                class="lg:w-1/2 p-6 bg-slate-50/30 flex flex-col justify-center transition-colors duration-300 group-hover/main:bg-slate-50/60">
                                <h5
                                    class="text-[12px] font-black text-slate-500 uppercase tracking-[0.1em] mb-5 border-b border-slate-200 pb-2">
                                    Distribution in Department
                                </h5>

                                <div class="grid grid-cols-2 gap-x-10 gap-y-4">
                                    @php
                                        $getBarPercentage = function ($val) {
                                            if ($val <= 0) {
                                                return 0;
                                            }
                                            if ($val == 1) {
                                                return 25;
                                            }
                                            if ($val == 2) {
                                                return 50;
                                            }
                                            if ($val == 3) {
                                                return 75;
                                            }
                                            return 100;
                                        };

                                        $referrals = [
                                            [
                                                'label' => 'Total Referred',
                                                'val' => $referred,
                                                'bg_class' => 'bg-slate-500',
                                                'pct' => $getBarPercentage($referred),
                                            ],
                                            [
                                                'label' => 'TEVTA',
                                                'val' => $officer->tevta_count ?? 0,
                                                'bg_class' => 'bg-indigo-500',
                                                'pct' => $getBarPercentage($officer->tevta_count ?? 0),
                                            ],
                                            [
                                                'label' => 'Formal Education',
                                                'val' => $officer->formal_count ?? 0,
                                                'bg_class' => 'bg-emerald-500',
                                                'pct' => $getBarPercentage($officer->formal_count ?? 0),
                                            ],
                                            [
                                                'label' => 'Non-Formal Education',
                                                'val' => $officer->non_formal_count ?? 0,
                                                'bg_class' => 'bg-amber-500',
                                                'pct' => $getBarPercentage($officer->non_formal_count ?? 0),
                                            ],
                                        ];
                                    @endphp

                                    @foreach ($referrals as $item)
                                        <div
                                            class="flex items-center justify-between group/item cursor-pointer p-1 rounded-lg hover:bg-white hover:shadow-sm transition-all duration-300">

                                            <span
                                                class="text-[12px] font-bold text-slate-600 group-hover/item:text-slate-900 group-hover/item:translate-x-1 transition-transform">
                                                {{ $item['label'] }}
                                            </span>

                                            <div class="flex items-center gap-3">
                                                <span
                                                    class="text-[13px] font-black text-slate-800 group-hover/item:scale-110 transition-transform">
                                                    {{ $item['val'] }}
                                                </span>

                                                <div
                                                    class="w-14 h-1.5 bg-slate-200 rounded-full relative overflow-hidden flex-shrink-0">
                                                    <div class="h-full {{ $item['bg_class'] }} rounded-full transition-all duration-500 ease-out"
                                                        style="width: {{ $item['pct'] }}%;">
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    @endforeach
                                </div>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>


        </div>
        {{-- MODAL --}}
        <div id="workerModal"
            class="fixed inset-0 z-[1000] hidden items-center justify-center bg-black/50 backdrop-blur-sm">
            <div class="bg-white rounded-2xl w-full max-w-xl mx-4 overflow-hidden shadow-2xl">

                <!-- Header -->
                <div class="px-5 py-4 flex items-center justify-between"
                    style="background: linear-gradient(135deg, #0f172a, #1e3a5f);">
                    <div class="flex items-center gap-3">
                        <div id="modal-avatar"
                            class="w-10 h-10 rounded-full flex items-center justify-center text-base font-bold text-white border-2 border-white/30"
                            style="background:rgba(255,255,255,0.15);">
                        </div>
                        <div>
                            <p id="modal-name" class="text-white font-bold text-sm"></p>
                            <span id="modal-type-badge" class="text-[10px] px-2 py-0.5 rounded-full border"
                                style="background:rgba(16,185,129,0.2); color:#6ee7b7; border-color:rgba(16,185,129,0.3);">
                            </span>
                        </div>
                    </div>
                    <button onclick="closeWorkerModal()"
                        class="w-7 h-7 flex items-center justify-center rounded-full hover:bg-white/20 transition-colors"
                        style="background:rgba(255,255,255,0.1);">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Body -->
                <div class="p-4">

                    <!-- Personal Info -->
                    <div class="mb-3">
                        <p
                            class="text-[10px] font-bold text-emerald-600 uppercase tracking-widest mb-2 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Personal Information
                        </p>
                        <div class="grid grid-cols-3 gap-2">
                            <div class="bg-slate-50 rounded-lg px-3 py-2">
                                <p class="text-[9px] text-slate-400 uppercase tracking-wider mb-0.5">Name</p>
                                <p id="m-child-name" class="text-xs font-semibold text-slate-700"></p>
                            </div>
                            <div class="bg-slate-50 rounded-lg px-3 py-2">
                                <p class="text-[9px] text-slate-400 uppercase tracking-wider mb-0.5">Age</p>
                                <p id="m-age" class="text-xs font-semibold text-slate-700"></p>
                            </div>
                            <div class="bg-slate-50 rounded-lg px-3 py-2">
                                <p class="text-[9px] text-slate-400 uppercase tracking-wider mb-0.5">Gender</p>
                                <p id="m-gender" class="text-xs font-semibold text-slate-700"></p>
                            </div>
                            <div class="bg-slate-50 rounded-lg px-3 py-2">
                                <p class="text-[9px] text-slate-400 uppercase tracking-wider mb-0.5">Mobile</p>
                                <p id="m-mobile" class="text-xs font-semibold text-slate-700"></p>
                            </div>
                            <div class="bg-slate-50 rounded-lg px-3 py-2">
                                <p class="text-[9px] text-slate-400 uppercase tracking-wider mb-0.5">Has CNIC</p>
                                <p id="m-has-cnic" class="text-xs font-semibold text-slate-700"></p>
                            </div>
                            <div class="bg-slate-50 rounded-lg px-3 py-2">
                                <p class="text-[9px] text-slate-400 uppercase tracking-wider mb-0.5">CNIC / B-Form</p>
                                <p id="m-cnic" class="text-xs font-semibold text-slate-700"></p>
                            </div>
                            <div class="bg-slate-50 rounded-lg px-3 py-2">
                                <p class="text-[9px] text-slate-400 uppercase tracking-wider mb-0.5">Schooling</p>
                                <p id="m-schooling" class="text-xs font-semibold text-slate-700"></p>
                            </div>
                            <div class="bg-slate-50 rounded-lg px-3 py-2">
                                <p class="text-[9px] text-slate-400 uppercase tracking-wider mb-0.5">District</p>
                                <p id="m-district" class="text-xs font-semibold text-slate-700"></p>
                            </div>
                            <div class="bg-slate-50 rounded-lg px-3 py-2">
                                <p class="text-[9px] text-slate-400 uppercase tracking-wider mb-0.5">Tehsil</p>
                                <p id="m-tehsil" class="text-xs font-semibold text-slate-700"></p>
                            </div>
                            <div class="bg-slate-50 rounded-lg px-3 py-2 col-span-3">
                                <p class="text-[9px] text-slate-400 uppercase tracking-wider mb-0.5">Address</p>
                                <p id="m-address" class="text-xs font-semibold text-slate-700"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Divider -->
                    <div class="border-t border-slate-100 my-3"></div>

                    <!-- Work Info -->
                    <div>
                        <p
                            class="text-[10px] font-bold text-emerald-600 uppercase tracking-widest mb-2 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            Work Information
                        </p>
                        <div class="grid grid-cols-3 gap-2">
                            <div class="bg-slate-50 rounded-lg px-3 py-2 col-span-2">
                                <p class="text-[9px] text-slate-400 uppercase tracking-wider mb-0.5">Nature of Work</p>
                                <p id="m-nature" class="text-xs font-semibold text-slate-700"></p>
                            </div>
                            <div class="bg-slate-50 rounded-lg px-3 py-2">
                                <p class="text-[9px] text-slate-400 uppercase tracking-wider mb-0.5">Type</p>
                                <p id="m-type" class="text-xs font-semibold text-slate-700"></p>
                            </div>
                            <div class="bg-slate-50 rounded-lg px-3 py-2">
                                <p class="text-[9px] text-slate-400 uppercase tracking-wider mb-0.5">Start Hours</p>
                                <p id="m-start" class="text-xs font-semibold text-slate-700"></p>
                            </div>
                            <div class="bg-slate-50 rounded-lg px-3 py-2">
                                <p class="text-[9px] text-slate-400 uppercase tracking-wider mb-0.5">End Hours</p>
                                <p id="m-end" class="text-xs font-semibold text-slate-700"></p>
                            </div>
                            <div class="bg-slate-50 rounded-lg px-3 py-2">
                                <p class="text-[9px] text-slate-400 uppercase tracking-wider mb-0.5">Total Hours</p>
                                <p id="m-total-hours" class="text-xs font-semibold text-slate-700"></p>
                            </div>
                            <div class="bg-slate-50 rounded-lg px-3 py-2 col-span-3">
                                <p class="text-[9px] text-slate-400 uppercase tracking-wider mb-0.5">Statement /
                                    Summary</p>
                                <p id="m-statement" class="text-xs font-semibold text-slate-700 leading-relaxed"></p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        @if (session('success'))
            <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)"
                class="fixed top-6 right-6 z-50">

                <div class="bg-emerald-500 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-3">

                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>

                    <span class="font-bold">
                        {{ session('success') }}
                    </span>
                </div>
            </div>
        @endif

        {{-- JS --}}
        <script>
            function openProfileModal(worker) {
                const val = (v) => (v ? v : 'N/A');

                document.getElementById('modal-avatar').textContent = worker.child_worker_name ? worker.child_worker_name
                    .charAt(0).toUpperCase() : '?';
                document.getElementById('modal-name').textContent = val(worker.child_worker_name);
                document.getElementById('modal-type-badge').textContent = val(worker.type);
                document.getElementById('m-child-name').textContent = val(worker.child_worker_name);
                document.getElementById('m-age').textContent = worker.child_worker_age ? worker.child_worker_age + ' years' :
                    'N/A';
                document.getElementById('m-gender').textContent = val(worker.gender);
                document.getElementById('m-mobile').textContent = val(worker.mobile);
                document.getElementById('m-has-cnic').textContent = val(worker.has_cnic);
                document.getElementById('m-cnic').textContent = val(worker.cnic_b_form);
                document.getElementById('m-schooling').textContent = val(worker.going_to_school);
                document.getElementById('m-district').textContent = val(worker.district_name);
                document.getElementById('m-tehsil').textContent = val(worker.tehsil);
                document.getElementById('m-address').textContent = val(worker.address);
                document.getElementById('m-type').textContent = val(worker.type);
                document.getElementById('m-nature').textContent = val(worker.nature_of_work);
                document.getElementById('m-start').textContent = val(worker.start_working_hours);
                document.getElementById('m-end').textContent = val(worker.end_working_hours);
                document.getElementById('m-total-hours').textContent = val(worker.total_hours);
                document.getElementById('m-statement').textContent = val(worker.statement_summary);

                const modal = document.getElementById('workerModal');
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            function closeWorkerModal() {
                const modal = document.getElementById('workerModal');
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }

            document.getElementById('workerModal').addEventListener('click', function(e) {
                if (e.target === this) closeWorkerModal();
            });
        </script>
</x-ccrs-app-layout>
