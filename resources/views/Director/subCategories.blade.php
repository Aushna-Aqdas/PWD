<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-center text-[#2a498a] tracking-tight">
            Add Sub-Categories
        </h2>

        @section('content')
        <script src="https://cdn.tailwindcss.com"></script>
        <style>
            :root {
                --primary: #2a498a;
                --primary-light: #f0f4fb;
                --primary-dark: #1e3a8a;
                --accent: #10b981;
                --accent-dark: #059669;
            }

            body {
                font-family: 'Inter', sans-serif;
                background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
                min-height: 100vh;
                line-height: 1.6;
                /* padding: 1.5rem 1rem; */
            }

            .glass-card {
                background: rgba(255, 255, 255, 0.9);
                backdrop-filter: blur(16px);
                border-radius: 1rem;
                border: 1px solid rgba(255, 255, 255, 0.3);
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
                transition: transform 0.2s ease, box-shadow 0.2s ease;
            }

            .glass-card:hover {
                transform: translateY(-2px);
                box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
            }

            .fade-in {
                opacity: 0;
                transform: translateY(12px);
                animation: fadeIn 0.4s ease-out forwards;
            }

            @keyframes fadeIn {
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .btn {
                transition: background-color 0.2s ease, transform 0.2s ease;
            }

            .btn:hover {
                transform: translateY(-1px);
            }

            input,
            select {
                transition: border-color 0.2s ease, box-shadow 0.2s ease;
            }

            input:focus,
            select:focus {
                border-color: var(--primary);
                box-shadow: 0 0 0 3px rgba(42, 73, 138, 0.2);
                outline: none;
            }

            .error-border {
                border-color: #ef4444 !important;
            }
        </style>

        <div class="max-w-6xl mx-auto space-y-10">
            <h1 class="text-4xl font-bold text-center text-[var(--primary)] tracking-tight  mt-4 mb-2">Accessibility and Mobility Monitoring App</h1>

            {{-- Alerts --}}
            @if (session('success'))
            <div class="fade-in p-5 bg-green-50 text-green-900 rounded-xl flex justify-between items-center shadow-md">
                <span class="text-sm font-medium">{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()"
                    class="text-xl font-semibold text-green-900 hover:text-green-700">&times;</button>
            </div>
            @endif
            @if (session('error'))
            <div class="fade-in p-5 bg-red-50 text-red-900 rounded-xl flex justify-between items-center shadow-md">
                <span class="text-sm font-medium">{{ session('error') }}</span>
                <button onclick="this.parentElement.remove()"
                    class="text-xl font-semibold text-red-900 hover:text-red-700">&times;</button>
            </div>
            @endif

            {{-- Add Subcategories --}}
            <div class="glass-card fade-in">
                <div class="bg-[var(--primary)] text-white px-6 py-4 rounded-t-xl font-semibold text-lg">Add Subcategories</div>
                <div class="p-6 space-y-6">
                    <form action="{{ route('director.subcategories.store') }}" method="POST">
                        @csrf
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700">Select Category</label>
                            <select name="category_id" id="category-select" required
                                class="w-full border-gray-200 rounded-xl p-3 bg-white focus:ring-[var(--primary)] focus:border-[var(--primary)]">
                                <option value="">Choose a category</option>
                                @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}
                                    @if($category->tier)
                                    ({{ $category->tier->tier_name }})
                                    @endif
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div id="subcats-container" class="space-y-4 mt-6 hidden">
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-center">
                                <div class="relative">
                                    <input type="text" name="subcategories[0][name]" placeholder="Subcategory Name"
                                        required class="w-full border-gray-200 rounded-xl p-3 bg-white">

                                </div>
                                <input type="text" name="subcategories[0][standard]" placeholder="Standard / Description" class="border-gray-200 rounded-xl p-3 bg-white">
                                <input type="number" name="subcategories[0][initial_fine]" placeholder="Initial Fine (Rs)"
                                    step="0.01" class="border-gray-200 rounded-xl p-3 bg-white">
                                <input type="number" name="subcategories[0][improv_fine]"
                                    placeholder="Improvement Fine (Rs)" step="0.01"
                                    class="border-gray-200 rounded-xl p-3 bg-white">
                                <input type="number" name="subcategories[0][extra_fine]" placeholder="Extra Fine (Rs)"
                                    step="0.01" class="border-gray-200 rounded-xl p-3 bg-white">
                                <input type="number" name="subcategories[0][resolution_time]"
                                    placeholder="Resolution (Days)" required
                                    class="border-gray-200 rounded-xl p-3 bg-white">
                            </div>
                        </div>

                        <div id="subcats-buttons" class="flex flex-col sm:flex-row sm:justify-end gap-4 mt-6 hidden">
                            <button type="button" onclick="addMore()"
                                class="btn bg-[var(--accent)] hover:bg-[var(--accent-dark)] text-white px-5 py-2.5 rounded-xl font-medium shadow">+
                                Add More</button>
                            <button type="submit"
                                class="btn bg-[var(--primary)] hover:bg-[var(--primary-dark)] text-white px-5 py-2.5 rounded-xl font-semibold shadow">Save
                                Subcategories</button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Current Subcategories --}}
            <div class="glass-card fade-in">
                <div class="bg-[var(--primary)] text-white px-6 py-4 rounded-t-xl font-semibold text-lg">Current Subcategories</div>
                <div class="p-6 space-y-6">
                    @if ($categories->isEmpty())
                    <p class="text-gray-500 text-sm">No categories found.</p>
                    @else
                    @foreach ($categories as $category)
                    <div class="space-y-3">
                        <button type="button" onclick="toggleCategory('{{ $category->id }}')"
                            class="w-full flex justify-between items-center bg-gray-50 hover:bg-gray-100 px-5 py-3 rounded-xl font-semibold shadow-sm transition-colors">
                            <span>
                                {{ $category->name }}
                                @if($category->tier)
                                <span class="text-xs font-normal text-gray-500 ml-2">
                                    ({{ $category->tier->tier_name }})
                                </span>
                                @endif
                            </span>
                            <span id="icon-{{ $category->id }}" class="text-lg">+</span>
                        </button>
                        <div id="cat-{{ $category->id }}" class="hidden pl-5">
                            @if (isset($subcategories[$category->name]) && !$subcategories[$category->name]->isEmpty())
                            <ul class="space-y-3">
                                @foreach ($subcategories[$category->name] as $sub)
                                <li
                                    class="flex justify-between items-center bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                                    <span class="text-sm text-gray-700">
                                        {{ $sub->name }}
                                        @if($sub->standard)
                                        <span class="text-xs text-gray-500 block">Standard: {{ $sub->standard }}</span>
                                        @endif
                                        — Initial:
                                        {{ $sub->initial_fine ? 'Rs ' . $sub->initial_fine : 'N/A' }},
                                        Improvement:
                                        {{ $sub->improv_fine ? 'Rs ' . $sub->improv_fine : 'N/A' }},
                                        Extra: {{ $sub->extra_fine ? 'Rs ' . $sub->extra_fine : 'N/A' }},
                                        Time: {{ $sub->resolution_time }} days
                                    </span>
                                    <div class="flex gap-2">
                                        <!-- Edit Button -->
                                        <button type="button"
                                            onclick="openEditModal(
                '{{ route('director.subcategories.update', $sub->id) }}',
                '{{ $sub->name }}',
                '{{ $sub->standard }}',
                '{{ $sub->initial_fine }}',
                '{{ $sub->improv_fine }}',
                '{{ $sub->extra_fine }}',
                '{{ $sub->resolution_time }}'
            )"
                                            class="btn bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-xl text-sm shadow">
                                            Edit
                                        </button>

                                        <!-- Delete Button -->
                                        <button type="button"
                                            onclick="openDeleteModal('{{ route('director.subcategories.destroy', $sub->id) }}', '{{ $sub->name }}')"
                                            class="btn bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl text-sm shadow">Delete</button>
                                </li>
                                @endforeach
                            </ul>
                            @else
                            <p class="text-gray-500 text-sm">No subcategories for this category.</p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                    @endif
                </div>
            </div>

            {{-- Footer --}}
            <footer class="mt-10 text-center text-gray-500 text-sm border-t pt-6">
                <div class="flex justify-center items-center gap-4 flex-wrap">
                    <img src="{!! asset('images/images/PITBLOGO.png') !!}" alt="PITB Logo" class="w-14">
                    <p class="font-medium">A Project of Government of Punjab</p>
                    <img src="{!! asset('images/images/swd.png') !!}" alt="SWD Logo" class="w-16">
                </div>
            </footer>
        </div>

        {{-- Delete Confirmation Modal --}}
        <div id="delete-modal" class="hidden fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50">
            <div class="bg-white rounded-xl shadow-xl p-8 w-full max-w-sm space-y-6">
                <h2 class="text-xl font-semibold text-gray-800">Confirm Delete</h2>
                <p id="delete-text" class="text-sm text-gray-600"></p>
                <div class="flex justify-end gap-4">
                    <button onclick="closeDeleteModal()"
                        class="btn px-5 py-2.5 bg-gray-200 hover:bg-gray-300 rounded-xl font-medium">Cancel</button>
                    <form id="delete-form" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="btn px-5 py-2.5 bg-red-500 hover:bg-red-600 text-white rounded-xl font-medium">Delete</button>
                    </form>
                </div>
            </div>
        </div>
        {{-- Edit Subcategory Modal --}}
        <div id="edit-modal" class="hidden fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50">
            <div class="bg-white rounded-xl shadow-xl p-8 w-full max-w-md space-y-6">
                <h2 class="text-xl font-semibold text-gray-800">Edit Subcategory</h2>

                <form id="edit-form" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Subcategory Name</label>
                            <input type="text" name="name" id="edit-name" class="w-full border-gray-200 rounded-xl p-3 bg-white" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Standard / Description</label>
                            <input type="text" name="standard" id="edit-standard" class="w-full border-gray-200 rounded-xl p-3 bg-white">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Initial Fine (Rs)</label>
                                <input type="number" name="initial_fine" id="edit-initial-fine" step="0.01" class="w-full border-gray-200 rounded-xl p-3 bg-white">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Improvement Fine (Rs)</label>
                                <input type="number" name="improv_fine" id="edit-improv-fine" step="0.01" class="w-full border-gray-200 rounded-xl p-3 bg-white">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Extra Fine (Rs)</label>
                                <input type="number" name="extra_fine" id="edit-extra-fine" step="0.01" class="w-full border-gray-200 rounded-xl p-3 bg-white">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Resolution (Days)</label>
                                <input type="number" name="resolution_time" id="edit-resolution-time" class="w-full border-gray-200 rounded-xl p-3 bg-white" required>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-4 mt-6">
                        <button type="button" onclick="closeEditModal()" class="btn px-5 py-2.5 bg-gray-200 hover:bg-gray-300 rounded-xl font-medium">Cancel</button>
                        <button type="submit" class="btn px-5 py-2.5 bg-[var(--primary)] hover:bg-[var(--primary-dark)] text-white rounded-xl font-medium">Update</button>
                    </div>
                </form>
            </div>
        </div>
        <script>
            let index = 1;

            function addMore() {
                let html = `
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-center fade-in">
                        <div class="relative">
                            <input type="text" name="subcategories[${index}][name]" placeholder="Subcategory Name" required class="w-full border-gray-200 rounded-xl p-3 bg-white">
                        </div>
                        <input type="text" name="subcategories[${index}][standard]" placeholder="Standard / Description" class="border-gray-200 rounded-xl p-3 bg-white">
                        <input type="number" name="subcategories[${index}][initial_fine]" placeholder="Initial Fine (Rs)" step="0.01" class="border-gray-200 rounded-xl p-3 bg-white">
                        <input type="number" name="subcategories[${index}][improv_fine]" placeholder="Improvement Fine (Rs)" step="0.01" class="border-gray-200 rounded-xl p-3 bg-white">
                        <input type="number" name="subcategories[${index}][extra_fine]" placeholder="Extra Fine (Rs)" step="0.01" class="border-gray-200 rounded-xl p-3 bg-white">
                        <input type="number" name="subcategories[${index}][resolution_time]" placeholder="Resolution (Days)" required class="border-gray-200 rounded-xl p-3 bg-white">
                        <button type="button" onclick="this.parentElement.remove()" class="btn bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl text-sm shadow">Remove</button>
                    </div>`;
                document.getElementById('subcats-container').insertAdjacentHTML('beforeend', html);
                index++;
            }

            function toggleCategory(id) {
                const container = document.getElementById(`cat-${id}`);
                const icon = document.getElementById(`icon-${id}`);
                container.classList.toggle('hidden');
                icon.textContent = container.classList.contains('hidden') ? '+' : '−';
            }

            function openDeleteModal(url, name) {
                document.getElementById('delete-form').action = url;
                document.getElementById('delete-text').textContent = `Are you sure you want to delete "${name}"?`;
                document.getElementById('delete-modal').classList.remove('hidden');
            }

            function closeDeleteModal() {
                document.getElementById('delete-modal').classList.add('hidden');
            }

            // Show/hide subcategory fields based on category selection
            document.getElementById('category-select').addEventListener('change', function() {
                const subcatsContainer = document.getElementById('subcats-container');
                const subcatsButtons = document.getElementById('subcats-buttons');
                if (this.value !== '') {
                    subcatsContainer.classList.remove('hidden');
                    subcatsButtons.classList.remove('hidden');
                } else {
                    subcatsContainer.classList.add('hidden');
                    subcatsButtons.classList.add('hidden');
                }
            });

            function openEditModal(url, name, standard, initialFine, improvFine, extraFine, resolutionTime) {
                document.getElementById('edit-form').action = url;
                document.getElementById('edit-name').value = name;
                document.getElementById('edit-standard').value = standard || '';
                document.getElementById('edit-initial-fine').value = initialFine || '';
                document.getElementById('edit-improv-fine').value = improvFine || '';
                document.getElementById('edit-extra-fine').value = extraFine || '';
                document.getElementById('edit-resolution-time').value = resolutionTime || '';
                document.getElementById('edit-modal').classList.remove('hidden');
            }

            function closeEditModal() {
                document.getElementById('edit-modal').classList.add('hidden');
            }
        </script>
        @endsection
</x-app-layout>