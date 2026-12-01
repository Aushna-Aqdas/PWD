<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-center text-[#2a498a] tracking-tight">
            Add Categories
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

            html, body {
                height: 100%;
                margin: 0;
                font-family: 'Inter', sans-serif;
                background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
                line-height: 1.5;
            }

            .page-wrapper {
                display: flex;
                flex-direction: column;
                min-height: 100vh;
            }

            .container {
                max-width: 48rem;
                margin: auto;
                flex: 1 0 auto;
                padding-bottom: 1rem;
            }

            .glass-card {
                background: rgba(255, 255, 255, 0.9);
                backdrop-filter: blur(12px);
                border-radius: 0.75rem;
                border: 1px solid rgba(255, 255, 255, 0.3);
                box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
                transition: transform 0.2s ease, box-shadow 0.2s ease;
            }

            .glass-card:hover {
                transform: translateY(-1px);
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
            }

            .fade-in {
                opacity: 0;
                transform: translateY(8px);
                animation: fadeIn 0.3s ease-out forwards;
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

            input {
                transition: border-color 0.2s ease, box-shadow 0.2s ease;
            }

            input:focus {
                border-color: var(--primary);
                box-shadow: 0 0 0 2px rgba(42, 73, 138, 0.2);
                outline: none;
            }

            .list-group-item {
                transition: background-color 0.2s ease;
            }

            .list-group-item:hover {
                background-color: #f9fafb;
            }

            .error-border {
                border-color: #ef4444 !important;
            }

            .toggle-icon {
                transition: transform 0.3s ease;
            }

            .toggle-icon.open {
                transform: rotate(180deg);
            }

            footer {
                flex-shrink: 0;
                width: 100%;
                background: rgba(255, 255, 255, 0.9);
                border-top: 1px solid rgba(0, 0, 0, 0.1);
            }
        </style>

        <div class="page-wrapper">
            <div class="container space-y-6">
                <h1 class="text-3xl font-bold text-center text-[var(--primary)] tracking-tight mt-4 mb-2">
                    Accessibility and Mobility Monitoring
                </h1>

                {{-- Alerts --}}
                @if (session('success'))
                    <div class="fade-in p-3 bg-green-50 text-green-900 rounded-lg flex justify-between items-center shadow-sm">
                        <span class="text-xs font-medium">{{ session('success') }}</span>
                        <button onclick="this.parentElement.remove()"
                            class="text-lg font-semibold text-green-900 hover:text-green-700">&times;</button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="fade-in p-3 bg-red-50 text-red-900 rounded-lg flex justify-between items-center shadow-sm">
                        <span class="text-xs font-medium">{{ session('error') }}</span>
                        <button onclick="this.parentElement.remove()"
                            class="text-lg font-semibold text-red-900 hover:text-red-700">&times;</button>
                    </div>
                @endif

                {{-- Add New Category --}}
                <div class="glass-card fade-in">
                    <div class="bg-[var(--primary)] text-white px-4 py-2 rounded-t-lg font-semibold text-base">Add New
                        Category</div>
                    <div class="p-4">
                        <form action="{{ route('director.categories.store') }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label for="category" class="block mb-1 text-xs font-medium text-gray-700">Category
                                    Name</label>
                                <input type="text" name="category" id="category"
                                    class="w-full border-gray-200 rounded-lg p-2 bg-white focus:ring-[var(--primary)] focus:border-[var(--primary)] text-sm"
                                    placeholder="Enter category name" pattern="[A-Za-z\s]+"
                                    title="Only alphabetic characters and spaces are allowed" required>
                                <p id="category-error" class="text-red-500 text-xs mt-1 hidden">Only alphabetic characters
                                    and spaces are allowed.</p>
                            </div>
            {{-- DYNAMIC TIER DROPDOWN --}}
            <div class="mb-4">
                <label for="tier" class="block mb-1 text-xs font-medium text-gray-700">Select Tier</label>
                <select name="tier" id="tier" 
                    class="w-full border-gray-200 rounded-lg p-2 bg-white focus:ring-[var(--primary)] focus:border-[var(--primary)] text-sm" 
                    required>
                    <option value="">Select Tier</option>
                    @foreach($tiers as $tier)
                        <option value="{{ $tier->tier_code }}">
                            {{ $tier->tier_name }}
                            ({{ $tier->is_mandatory ? 'Mandatory' : 'Optional' }})
                        </option>
                    @endforeach
                </select>
                <p class="text-gray-400 text-xs mt-1">
                    Tier 1 &amp; 2 are mandatory for certificate. Tier 3 &amp; 4 are optional.
                </p>
            </div>
                            <button type="submit"
                                class="btn bg-[var(--primary)] hover:bg-[var(--primary-dark)] text-white px-4 py-2 rounded-lg font-semibold text-sm shadow w-full">Save
                                Category</button>
                        </form>
                    </div>
                </div>

                {{-- Current Categories --}}
                <div class="glass-card fade-in">
                    <div class="bg-[var(--primary)] text-white px-4 py-2 rounded-t-lg font-semibold text-base flex justify-between items-center cursor-pointer"
                        onclick="toggleCategories()">
                        <span>Current Categories</span>
                        <svg id="toggle-icon" class="w-4 h-4 toggle-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                    <div id="categories-list" class="p-4 hidden">
                        @if (empty($categories))
                            <p class="text-gray-500 text-xs">No categories found in the database.</p>
                        @else
                            <ul class="space-y-1 max-h-48 overflow-y-auto">
                                @foreach ($categories as $category)
                                    <li
                                        class="list-group-item flex justify-between items-center bg-white p-3 rounded-lg shadow-sm border border-gray-100">
                                        <span class="text-xs text-gray-700">{{ $category->name }}
                                            @if($category->tier)
                                            <span class="text-xs text-gray-400 ml-1">({{ $category->tier->tier_name }})</span>
                                             @endif
                                        </span>
                                        <form action="{{ route('director.categories.destroy', $category->id) }}"
                                            method="POST" onsubmit="return confirm('Delete {{ $category->name }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="btn bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg text-xs shadow">Delete</button>
                                        </form>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <footer class="text-center text-gray-500 text-xs py-4">
                <div class="flex justify-center items-center gap-3 flex-wrap">
                    <img src="{!! asset('images/images/PITBLOGO.png') !!}" alt="PITB Logo" class="w-12">
                    <p class="font-medium">A Project of Government of Punjab</p>
                    <img src="{!! asset('images/images/swd.png') !!}" alt="SWD Logo" class="w-14">
                </div>
            </footer>
        </div>

        <script>
            // Restrict category input to alphabetic characters and spaces
            document.getElementById('category').addEventListener('input', function(e) {
                const value = e.target.value;
                const errorElement = document.getElementById('category-error');
                const regex = /^[A-Za-z\s]*$/;

                if (!regex.test(value)) {
                    e.target.classList.add('error-border');
                    errorElement.classList.remove('hidden');
                    e.target.value = value.replace(/[^A-Za-z\s]/g, '');
                } else {
                    e.target.classList.remove('error-border');
                    errorElement.classList.add('hidden');
                }
            });

            // Toggle categories list visibility
            function toggleCategories() {
                const categoriesList = document.getElementById('categories-list');
                const toggleIcon = document.getElementById('toggle-icon');
                categoriesList.classList.toggle('hidden');
                toggleIcon.classList.toggle('open');
            }
        </script>
    @endsection
</x-app-layout>
