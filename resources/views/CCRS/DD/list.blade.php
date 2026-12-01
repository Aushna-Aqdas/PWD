<x-app-layout>

    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <script src="https://cdn.tailwindcss.com"></script>
        <title>Child Worker List</title>

        <style>
            table tr:hover {
                background-color: #f0fdf4;
            }

            .custom-scrollbar::-webkit-scrollbar {
                width: 6px;
            }

            .custom-scrollbar::-webkit-scrollbar-track {
                background: transparent;
            }

            .custom-scrollbar::-webkit-scrollbar-thumb {
                background: #e2e8f0;
                border-radius: 10px;
            }

            .custom-scrollbar::-webkit-scrollbar-thumb:hover {
                background: #cbd5e1;
            }
        </style>
        <style>
            @keyframes fadeIn {
                from {
                    opacity: 0;
                    transform: scale(0.95);
                }

                to {
                    opacity: 1;
                    transform: scale(1);
                }
            }

            .animate-fadeIn {
                animation: fadeIn 0.3s ease;
            }
        </style>
    </head>

    <body class="bg-gradient-to-br from-emerald-50 to-green-50 min-h-screen p-6">

        <div class="max-w-7xl mx-auto">

            <!-- Compact Header -->
            <div
                class="bg-white rounded-3xl shadow-sm border border-gray-100 px-8 py-4 mb-6 flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <div
                        class="w-9 h-9 bg-emerald-600 text-white rounded-2xl flex items-center justify-center font-bold text-2xl">
                        🛡️</div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">Child Worker List</h2>
                        <p class="text-sm text-gray-500">CCRS</p>
                    </div>
                </div>
                <div class="bg-emerald-100 text-emerald-700 px-5 py-2 rounded-2xl text-sm font-semibold">
                    Total: {{ count($workers ?? []) }}
                </div>
            </div>

            <!-- Single Main Container -->
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">

                <!-- Messages -->
                @if (session('success'))
                    <div
                        class="mx-6 mt-6 bg-emerald-100 border border-emerald-300 text-emerald-700 px-5 py-3 rounded-2xl flex items-center gap-3">
                        ✅ {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div
                        class="mx-6 mt-6 bg-red-100 border border-red-300 text-red-700 px-5 py-3 rounded-2xl flex items-center gap-3">
                        ❌ {{ session('error') }}
                    </div>
                @endif

                <!-- Table -->
                <div class="p-6 overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-emerald-50 border-b-2 border-emerald-200">
                                <th class="p-4 text-left font-semibold text-emerald-800">NAME</th>
                                <th class="p-4 text-left font-semibold text-emerald-800">B-FORM/CNIC NO.</th>
                                <th class="p-4 text-left font-semibold text-emerald-800">AGE</th>
                                <th class="p-4 text-left font-semibold text-emerald-800">GENDER</th>
                                <th class="p-4 text-left font-semibold text-emerald-800">DISTRICT</th>
                                <th class="p-4 text-center font-semibold text-emerald-800">FIELD ASSIGNMENT</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($workers as $worker)
                                <tr class="hover:bg-emerald-50/70 transition-colors">

                                    <!-- CLICKABLE NAME -->
                                    <td class="p-4 font-medium text-emerald-700 cursor-pointer hover:underline"
                                        onclick='openProfileModal(@json($worker))'>
                                        {{ $worker['name'] }}
                                    </td>

                                    <td class="p-4">{{ $worker['cnic'] }}</td>
                                    <td class="p-4 text-gray-600">{{ $worker['age'] }}</td>
                                    <td class="p-4 text-gray-600">{{ $worker['gender'] }}</td>
                                    <td class="p-4 text-gray-600">{{ $worker['district'] }}</td>

                                    <!-- FIELD ASSIGNMENT -->
                                    <td class="p-4">
                                        <div class="flex gap-2 justify-center">
                                            <form action="{{ route('workers.approve', $worker['id']) }}" method="POST">
                                                @csrf
                                                <button
                                                    class="px-5 py-2.5 bg-green-600 hover:bg-green-700 text-white text-xs font-semibold rounded-2xl transition-all flex items-center gap-1.5">
                                                    ✅ <span>Receive & Forward</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="profileModal"
            class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">

            <div
                class="bg-white w-full max-w-5xl rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh] relative">

                <!-- Header -->
                <div
                    class="px-5 py-3 border-b border-gray-100 flex justify-between items-center bg-white sticky top-0 z-30">
                    <h2 class="text-2xl font-bold text-[#1e3a8a]">Child/Worker Profile</h2>
                </div>

                <!-- Body -->
                <div class="p-4 overflow-y-auto">

                    <!-- Personal Info -->
                    <div class="mb-5">
                        <h3 class="text-xl font-semibold text-blue-700 mb-4 border-l-4 border-blue-600 pl-3">
                            Personal Information
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">

                            <p><strong>Name:</strong> <span id="m_name"></span></p>
                            <p><strong>Age:</strong> <span id="m_age"></span></p>
                            <p><strong>Gender:</strong> <span id="m_gender"></span></p>
                            <p><strong>Has CNIC:</strong> <span id="m_has_cnic"></span></p>
                            <p><strong>Schooling:</strong> <span id="m_schooling"></span></p>
                            <p><strong>CNIC/B-Form:</strong> <span id="m_cnic"></span></p>
                            <p><strong>Mobile:</strong> <span id="m_mobile"></span></p>

                        </div>
                    </div>

                    <!-- Work Info -->
                    <div class="mb-5">
                        <h3 class="text-xl font-semibold text-blue-700 mb-4 border-l-4 border-blue-600 pl-3">
                            Work Information
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">

                            <p><strong>Nature of Work:</strong> <span id="m_work"></span></p>
                            <p><strong>Working Hours:</strong> <span id="m_hours"></span></p>
                            <p><strong>Total Hours:</strong> <span id="m_total_hours"></span></p>
                            <p><strong>Statement:</strong> <span id="m_statement"></span></p>

                        </div>
                    </div>

                </div>

                <!-- Footer -->
                <div class="p-4 border-t flex justify-end">
                    <button onclick="closeModal()"
                        class="px-6 py-2 bg-gray-200 rounded-xl hover:bg-gray-300 font-semibold">
                        Close
                    </button>
                </div>

            </div>
        </div>

        <script>
            function openProfileModal(worker) {

                document.getElementById('m_name').innerText = worker.name ?? '-';
                document.getElementById('m_age').innerText = worker.age ?? '-';
                document.getElementById('m_gender').innerText = worker.gender ?? '-';
                document.getElementById('m_has_cnic').innerText = worker.has_cnic ?? '-';
                document.getElementById('m_schooling').innerText = worker.schooling ?? '-';
                document.getElementById('m_cnic').innerText = worker.cnic ?? '-';
                document.getElementById('m_mobile').innerText = worker.mobile ?? '-';

                document.getElementById('m_work').innerText = worker.work ?? '-';
                document.getElementById('m_hours').innerText = worker.hours ?? '-';
                document.getElementById('m_total_hours').innerText = worker.total_hours ?? '-';
                document.getElementById('m_statement').innerText = worker.statement ?? '-';

                document.getElementById('profileModal').classList.remove('hidden');
            }

            function closeModal() {
                document.getElementById('profileModal').classList.add('hidden');
            }
        </script>


    </body>
</x-app-layout>
