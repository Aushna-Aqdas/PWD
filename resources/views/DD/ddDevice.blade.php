<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Device Record</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        punjab: {
                            primary: '#0E3E65',
                            secondary: '#1E5A8A',
                            dark: '#0A2947',
                            light: '#E8F1F8',
                            accent: '#2A7ABF'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e8eef3 100%);
            min-height: 100vh;
        }

        .govt-header {
            background: linear-gradient(135deg, #0E3E65 0%, #0A2947 100%);
            position: relative;
            overflow: hidden;
        }

        .govt-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: rgba(42, 122, 191, 0.1);
            border-radius: 50%;
        }

        .govt-header::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -5%;
            width: 400px;
            height: 400px;
            background: rgba(42, 122, 191, 0.08);
            border-radius: 50%;
        }

        .card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(14, 62, 101, 0.1);
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .stat-card {
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, rgba(14, 62, 101, 0.05) 0%, transparent 100%);
            border-radius: 0 16px 0 100%;
        }

        .device-icon {
            width: 52px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .table-row {
            transition: all 0.2s ease;
        }

        .table-row:hover {
            background: linear-gradient(90deg, rgba(14, 62, 101, 0.03) 0%, rgba(14, 62, 101, 0.01) 100%);
        }

        input[type="number"] {
            transition: all 0.2s ease;
            font-weight: 500;
        }

        input[type="number"]:focus {
            outline: none;
            border-color: #0E3E65;
            box-shadow: 0 0 0 3px rgba(14, 62, 101, 0.1);
            transform: scale(1.05);
        }

        .btn-primary {
            background: linear-gradient(135deg, #0E3E65 0%, #0A2947 100%);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-primary:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(14, 62, 101, 0.3);
        }

        .btn-reset {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            color: white;
        }

        .btn-reset::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-reset:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-reset:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(220, 38, 38, 0.3);
        }

        .badge {
            padding: 6px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.875rem;
        }

        .emblem {
            width: 60px;
            height: 60px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .divider {
            height: 2px;
            background: linear-gradient(90deg, transparent 0%, #2A7ABF 50%, transparent 100%);
            margin: 2rem 0;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeInUp {
            animation: fadeInUp 0.6s ease-out;
        }

        .readonly-input {
            background-color: #f9fafb;
            border-color: #d1d5db;
            color: #6b7280;
            cursor: not-allowed;
        }

        .readonly-input:hover {
            transform: none;
            box-shadow: none;
        }
    </style>
</head>
<body>
    <!-- Pass district name to JavaScript -->
    <script>
        window.districtName = "{{ $district_name ?? 'Unknown District' }}";
    </script>

    <!-- Government Header -->
    <div class="govt-header text-white py-8 mb-8 relative z-10">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="emblem">
                        <i class="fas fa-landmark text-2xl text-punjab-primary"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold tracking-tight">DD Dashboard</h1>
                        <p class="text-blue-200 text-sm font-medium mt-1">Device Record - {{ $district_name ?? 'Unknown District' }}</p>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-3">
                    <div class="text-right">
                        <p class="text-xs text-punjab-light opacity-80">Last Updated</p>
                        <p class="text-sm font-semibold" id="header-time">Just now</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 pb-12">
        <!-- Page Title Section -->
        <div class="mb-8 animate-fadeInUp">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Device Inventory Dashboard</h2>
                    <p class="text-gray-600">Monitor and manage digital device allocation across {{ $district_name ?? 'Unknown District' }}</p>
                    <p class="text-sm text-gray-500 mt-1">
                        <i class="fas fa-info-circle text-punjab-primary mr-1"></i>
                        Distributed counts are auto-calculated from completed assessments
                    </p>
                </div>
                <button id="export-report" class="btn-primary text-white font-semibold py-3 px-6 rounded-xl flex items-center mt-4 md:mt-0 relative z-10">
                    <i class="fas fa-file-export mr-2"></i>
                    <span>Export Report</span>
                </button>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Total Devices Card -->
            <div class="card stat-card p-6 animate-fadeInUp" style="animation-delay: 0.1s">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-gray-500 text-sm font-medium uppercase tracking-wide">Total Inventory</p>
                        <h3 class="text-4xl font-bold text-punjab-primary mt-2" id="grand-total-card">0</h3>
                        <p class="text-xs text-gray-400 mt-2">All devices tracked</p>
                    </div>
                    <div class="device-icon bg-gradient-to-br from-punjab-primary to-punjab-dark text-white">
                        <i class="fas fa-boxes text-xl"></i>
                    </div>
                </div>
                <div class="flex items-center text-xs text-green-600 font-medium">
                    <i class="fas fa-check-circle mr-1"></i>
                    <span>System Active</span>
                </div>
            </div>

            <!-- Devices Given Card -->
            <div class="card stat-card p-6 animate-fadeInUp" style="animation-delay: 0.2s">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-gray-500 text-sm font-medium uppercase tracking-wide">Distributed</p>
                        <h3 class="text-4xl font-bold text-green-600 mt-2" id="total-given-card">0</h3>
                        <p class="text-xs text-gray-400 mt-2">Completed assessments</p>
                    </div>
                    <div class="device-icon bg-gradient-to-br from-green-500 to-green-600 text-white">
                        <i class="fas fa-user-check text-xl"></i>
                    </div>
                </div>
                <div class="flex items-center text-xs text-green-600 font-medium">
                    <i class="fas fa-database mr-1"></i>
                    <span>Auto-calculated</span>
                </div>
            </div>

            <!-- Devices Pending Card -->
            <div class="card stat-card p-6 animate-fadeInUp" style="animation-delay: 0.3s">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-gray-500 text-sm font-medium uppercase tracking-wide">Pending</p>
                        <h3 class="text-4xl font-bold text-amber-600 mt-2" id="total-pending-card">0</h3>
                        <p class="text-xs text-gray-400 mt-2">Available for allocation</p>
                    </div>
                    <div class="device-icon bg-gradient-to-br from-amber-500 to-amber-600 text-white">
                        <i class="fas fa-warehouse text-xl"></i>
                    </div>
                </div>
                <div class="flex items-center text-xs text-amber-600 font-medium">
                    <i class="fas fa-edit mr-1"></i>
                    <span>Manually managed</span>
                </div>
            </div>
        </div>

        <!-- Main Inventory Table -->
        <div class="card overflow-hidden animate-fadeInUp" style="animation-delay: 0.4s">
            <!-- Table Header -->
            <div class="bg-gradient-to-r from-punjab-primary to-punjab-dark text-white p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-bold mb-1">Device Type Management</h3>
                        <p class="text-punjab-light text-sm opacity-90">
                            Distributed counts are auto-calculated. Update pending counts only.
                        </p>
                    </div>
                    <div class="hidden md:block">
                        <i class="fas fa-laptop-code text-4xl opacity-20"></i>
                    </div>
                </div>
            </div>

            <!-- Table Content -->
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-50 border-b-2 border-punjab-primary/10">
                        <tr>
                            <th class="py-4 px-6 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                <i class="fas fa-tag mr-2 text-punjab-primary"></i>Device Category
                            </th>
                            <th class="py-4 px-6 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">
                                <i class="fas fa-check-circle mr-2 text-green-600"></i>Distributed
                                <br><span class="text-xs font-normal text-gray-500">(Auto-calculated)</span>
                            </th>
                            <th class="py-4 px-6 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">
                                <i class="fas fa-hourglass-half mr-2 text-amber-600"></i>Pending
                                <br><span class="text-xs font-normal text-gray-500">(Editable)</span>
                            </th>
                            <th class="py-4 px-6 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">
                                <i class="fas fa-calculator mr-2 text-punjab-primary"></i>Total Count
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($devices as $device)
                            <tr class="table-row">
                                <td class="py-5 px-6">
                                    <div class="flex items-center">
                                        <div class="device-icon bg-gradient-to-br from-punjab-light to-white text-punjab-primary border border-punjab-primary/20 mr-4">
                                            <i class="fas {{ str_contains(strtolower($device->device_name), 'wheel') || str_contains(strtolower($device->device_name), 'chair') ? 'fa-wheelchair' : (str_contains(strtolower($device->device_name), 'hearing') || str_contains(strtolower($device->device_name), 'aid') ? 'fa-assistive-listening-systems' : (str_contains(strtolower($device->device_name), 'prosthetic') ? 'fa-hand-holding-medical' : 'fa-hospital')) }} text-xl"></i>
                                        </div>
                                        <div>
                                            <span class="font-semibold text-gray-800 text-base">{{ $device->device_name }}</span>
                                            <p class="text-xs text-gray-500 mt-0.5">ID: {{ $device->id }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-5 px-6 text-center">
                                    <input type="number"
                                           class="w-24 border-2 border-gray-200 rounded-lg p-2.5 text-center given-count readonly-input"
                                           data-device-id="{{ $device->id }}"
                                           data-original-given="{{ $device->given }}"
                                           value="{{ $device->given }}"
                                           min="0"
                                           readonly
                                           title="Distributed count is auto-calculated from completed assessments">
                                </td>
                                <td class="py-5 px-6 text-center">
                                    <input type="number"
                                           class="w-24 border-2 border-gray-200 rounded-lg p-2.5 text-center pending-count focus:border-punjab-primary"
                                           data-device-id="{{ $device->id }}"
                                           data-original-pending="{{ $device->pending }}"
                                           value="{{ $device->pending }}"
                                           min="0"
                                           title="Enter the number of devices available for allocation">
                                </td>
                                <td class="py-5 px-6 text-center">
                                    <span class="badge bg-punjab-light text-punjab-dark total-count" data-device-id="{{ $device->id }}">
                                        {{ $device->given + $device->pending }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-12 px-6 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="fas fa-inbox text-5xl text-gray-300 mb-4"></i>
                                        <p class="text-gray-500 font-medium">No devices registered in the system</p>
                                        <p class="text-gray-400 text-sm mt-1">Add devices to start tracking inventory</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                        <!-- Grand Total Row -->
                        <tr class="bg-gradient-to-r from-gray-50 to-white font-bold border-t-2 border-punjab-primary/20">
                            <td class="py-5 px-6 text-gray-800 text-base">
                                <i class="fas fa-equals mr-2 text-punjab-primary"></i>Grand Total
                            </td>
                            <td class="py-5 px-6 text-center text-green-700 text-lg" id="total-given">0</td>
                            <td class="py-5 px-6 text-center text-amber-700 text-lg" id="total-pending">0</td>
                            <td class="py-5 px-6 text-center text-punjab-primary text-lg" id="grand-total">0</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Table Footer -->
            <div class="bg-gray-50 px-6 py-5 border-t border-gray-200">
                <div class="flex flex-col md:flex-row justify-between items-center space-y-3 md:space-y-0">
                    <div class="flex items-center space-x-2 text-sm text-gray-600">
                        <i class="fas fa-info-circle text-punjab-primary"></i>
                        <span>Last synchronized: <span id="last-updated" class="font-semibold text-gray-800">Just now</span></span>
                    </div>
                    <div class="flex space-x-4">
                        <button id="reset-changes" class="btn-reset font-semibold py-3 px-8 rounded-xl flex items-center relative z-10">
                            <i class="fas fa-undo mr-2"></i>
                            <span>Reset Changes</span>
                        </button>
                        <button id="save-changes" class="btn-primary text-white font-semibold py-3 px-8 rounded-xl flex items-center relative z-10">
                            <i class="fas fa-save mr-2"></i>
                            <span>Save All Changes</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            updateGrandTotals();

            // Only listen for input on pending counts (given counts are read-only)
            document.addEventListener('input', function(e) {
                if (e.target.classList.contains('pending-count')) {
                    const deviceId = e.target.getAttribute('data-device-id');
                    updateDeviceTotal(deviceId);
                    updateGrandTotals();
                    updateLastUpdated();
                }
            });

            document.getElementById('save-changes').addEventListener('click', saveChanges);
            document.getElementById('reset-changes').addEventListener('click', resetChanges);
            document.getElementById('export-report').addEventListener('click', exportReport);

            function updateDeviceTotal(deviceId) {
                const givenInput = document.querySelector(`.given-count[data-device-id="${deviceId}"]`);
                const pendingInput = document.querySelector(`.pending-count[data-device-id="${deviceId}"]`);
                const totalCell = document.querySelector(`.total-count[data-device-id="${deviceId}"]`);

                const given = parseInt(givenInput.value) || 0;
                const pending = parseInt(pendingInput.value) || 0;
                totalCell.textContent = given + pending;
            }

            function updateGrandTotals() {
                const givenCounts = document.querySelectorAll('.given-count');
                const pendingCounts = document.querySelectorAll('.pending-count');
                let totalGiven = 0, totalPending = 0;

                givenCounts.forEach(input => totalGiven += parseInt(input.value) || 0);
                pendingCounts.forEach(input => totalPending += parseInt(input.value) || 0);

                document.getElementById('total-given').textContent = totalGiven;
                document.getElementById('total-pending').textContent = totalPending;
                document.getElementById('grand-total').textContent = totalGiven + totalPending;

                document.getElementById('grand-total-card').textContent = totalGiven + totalPending;
                document.getElementById('total-given-card').textContent = totalGiven;
                document.getElementById('total-pending-card').textContent = totalPending;
            }

            function updateLastUpdated() {
                const now = new Date();
                const timeString = now.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                const dateString = now.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
                document.getElementById('last-updated').textContent = `${dateString} at ${timeString}`;
                document.getElementById('header-time').textContent = timeString;
            }

            function resetChanges() {
                // Only reset pending counts (given counts are read-only)
                document.querySelectorAll('.pending-count').forEach(input => {
                    input.value = input.getAttribute('data-original-pending');
                });

                document.querySelectorAll('.table-row').forEach(row => {
                    const deviceId = row.querySelector('.pending-count')?.getAttribute('data-device-id');
                    if (deviceId) {
                        updateDeviceTotal(deviceId);
                    }
                });

                updateGrandTotals();
                updateLastUpdated();

                // Show success message
                showNotification('Changes reset to original values.', 'success');
            }

            function saveChanges() {
                const counts = [];
                document.querySelectorAll('.table-row').forEach(row => {
                    const deviceId = row.querySelector('.pending-count')?.getAttribute('data-device-id');
                    if (deviceId) {
                        const given = parseInt(row.querySelector('.given-count').value) || 0;
                        const pending = parseInt(row.querySelector('.pending-count').value) || 0;
                        counts.push({
                            device_id: parseInt(deviceId),
                            given: given,
                            pending: pending
                        });
                    }
                });

                if (counts.length === 0) {
                    showNotification('No devices to save.', 'error');
                    return;
                }

                console.log('Sending counts:', counts);

                fetch('{{ route('ddDevice.save') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ counts })
                })
                .then(response => {
                    console.log('Response status:', response.status);
                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Response data:', data);
                    if (data.message) {
                        // Update original values after successful save
                        document.querySelectorAll('.pending-count').forEach(input => {
                            input.setAttribute('data-original-pending', input.value);
                        });
                        showNotification('✓ Device counts saved successfully!', 'success');
                        updateLastUpdated();
                    } else {
                        showNotification('Error: ' + (data.details || data.error), 'error');
                    }
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    showNotification('Failed to save counts: ' + error.message, 'error');
                });
            }

            function exportReport() {
                const rows = [];
                // Add district and timestamp information
                rows.push(['District', window.districtName]);
                rows.push(['Report Generated', new Date().toLocaleString('en-US', { month: 'short', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit' })]);
                rows.push(['Note', 'Distributed counts are auto-calculated from completed assessments']);
                rows.push([]); // Empty row for separation

                // Header
                rows.push(['Device Category', 'Distributed (Auto)', 'Pending (Manual)', 'Total Count']);

                // Data rows
                document.querySelectorAll('.table-row').forEach(row => {
                    const category = row.querySelector('span.font-semibold').textContent.trim();
                    const given = row.querySelector('.given-count').value;
                    const pending = row.querySelector('.pending-count').value;
                    const total = row.querySelector('.total-count').textContent;
                    rows.push([category, given, pending, total]);
                });

                // Grand total
                const grandTotalRow = [
                    'Grand Total',
                    document.getElementById('total-given').textContent,
                    document.getElementById('total-pending').textContent,
                    document.getElementById('grand-total').textContent
                ];
                rows.push(grandTotalRow);

                // Generate CSV with proper escaping for commas and quotes
                const escapeCsv = (value) => {
                    if (typeof value === 'string' && (value.includes(',') || value.includes('"') || value.includes('\n'))) {
                        return `"${value.replace(/"/g, '""')}"`;
                    }
                    return value;
                };

                let csvContent = "data:text/csv;charset=utf-8,"
                    + rows.map(row => row.map(escapeCsv).join(",")).join("\n");

                const encodedUri = encodeURI(csvContent);
                const link = document.createElement("a");
                link.setAttribute("href", encodedUri);
                link.setAttribute("download", `device_inventory_report_${window.districtName.replace(/\s+/g, '_')}_${new Date().toISOString().split('T')[0]}.csv`);
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);

                showNotification('Report exported successfully!', 'success');
            }

            function showNotification(message, type = 'info') {
                // Remove existing notification
                const existingNotification = document.querySelector('.custom-notification');
                if (existingNotification) {
                    existingNotification.remove();
                }

                const notification = document.createElement('div');
                notification.className = `custom-notification fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg border-l-4 ${
                    type === 'success' ? 'bg-green-50 border-green-500 text-green-700' :
                    type === 'error' ? 'bg-red-50 border-red-500 text-red-700' :
                    'bg-blue-50 border-blue-500 text-blue-700'
                }`;

                notification.innerHTML = `
                    <div class="flex items-center">
                        <i class="fas ${
                            type === 'success' ? 'fa-check-circle' :
                            type === 'error' ? 'fa-exclamation-circle' :
                            'fa-info-circle'
                        } mr-2"></i>
                        <span>${message}</span>
                    </div>
                `;

                document.body.appendChild(notification);

                // Auto remove after 5 seconds
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.remove();
                    }
                }, 5000);
            }

            // Initialize time on load
            updateLastUpdated();
        });
    </script>
</body>
</html>
