<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Applicant Details
        </h2>


        @section('content')

            <head>
                <meta charset="UTF-8" />
                <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                <title>Applicant Details</title>
                <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
                    integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T"
                    crossorigin="anonymous" />
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
                    integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ=="
                    crossorigin="anonymous" referrerpolicy="no-referrer" />
                <script src="https://code.jquery.com/jquery-3.6.0.min.js"
                    integrity="sha256-/xUj+2kD0g5f5f5f5f5f5f5f5f5f5f5f5f5f5f5f5f5f5f5f5f5f"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
                    integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous">
                </script>
                <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
                    integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous">
                </script>
            </head>

            <body>
                <div class="container mt-5 mb-5">
                    <div class="row justify-content-center">
                        <div class="col-md-12">
                            <div class="text-center mb-4">
                                <h1 class="assessment-title"  style=" color: #34495e;">
                                    <i class="fas fa-user-check mr-2" ></i> Applicant Details
                                </h1>
                                <p class="text-muted" >Review or edit the applicant's personal and device information below
                                </p>
                            </div>

                            @if (session('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    {{ session('error') }}
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @endif

                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @endif

                            <div class="text-right mb-3">
                                <button class="btn btn-back" onclick="toggleEditForm()"><i class="fas fa-edit mr-2"></i>
                                    Edit Applicant</button>
                                <a href="{{ route('uptDetails') }}" class="btn btn-back"><i
                                        class="fas fa-arrow-left mr-2"></i> Back to Applicants List</a>
                            </div>

                            <!-- Display Mode -->
                            <div id="display-mode">
                                <div class="card shadow-sm border-0">
                                    <div class="card-header bg-teal">
                                        <h5 class="mb-0" style=" color: white;"><i class="fas fa-info-circle mr-2"></i> Applicant
                                            Details</h5>
                                    </div>
                                    <div class="card-body p-4">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <table class="table table-bordered custom-table">
                                                    <tbody>
                                                        <tr>
                                                            <th><i class="fas fa-user mr-2"></i> Name</th>
                                                            <td>{{ $applicant->name ?? 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th><i class="fas fa-id-card mr-2"></i> CNIC</th>
                                                            <td>{{ $applicant->cnic ?? 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th><i class="fas fa-user mr-2"></i> Father Name</th>
                                                            <td>{{ $applicant->father_name ?? 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th><i class="fas fa-phone mr-2"></i> Phone</th>
                                                            <td>{{ $applicant->phone ?? 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th><i class="fas fa-envelope mr-2"></i> Email</th>
                                                            <td>{{ $applicant->email ?? 'N/A' }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="col-md-6">
                                                <table class="table table-bordered custom-table">
                                                    <tbody>
                                                        <tr>
                                                            <th><i class="fas fa-map-marker-alt mr-2"></i> Address</th>
                                                            <td>{{ $applicant->address ?? 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th><i class="fas fa-map-marked-alt mr-2"></i> District</th>
                                                            <td>{{ $applicant->district ?? 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th><i class="fas fa-map-marked-alt mr-2"></i> Tehsil</th>
                                                            <td>{{ $applicant->tehsil ?? 'N/A' }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="row mt-4">
                                            <div class="col-md-12">
                                                <table class="table table-bordered custom-table">
                                                    <tbody>
                                                        <tr>
                                                            <th><i class="fas fa-wheelchair mr-2"></i> Device</th>
                                                            <td>{{ $applicant->device_name ?? 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th><i class="fas fa-sitemap mr-2"></i> Parent Device</th>
                                                            <td>{{ $applicant->parent_device_name ?? 'N/A' }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Edit Mode -->
                            <div id="edit-mode" style="display: none;">
                                <div class="card shadow-sm border-0">
                                    <div class="card-header bg-teal">
                                        <h5 class="mb-0 " style=" color: white;"><i class="fas fa-edit mr-2"></i> Edit Applicant Details
                                        </h5>
                                    </div>
                                    <div class="card-body p-4">
                                        <form action="{{ route('applicant.update', $applicant->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <table class="table table-bordered custom-table">
                                                        <tbody>
                                                            <tr>
                                                                <th><i class="fas fa-user mr-2"></i> Name</th>
                                                                <td>
                                                                    <input type="text" name="name"
                                                                        class="form-control"
                                                                        value="{{ old('name', $applicant->name ?? '') }}"
                                                                        required>
                                                                    @error('name')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                    @enderror
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th><i class="fas fa-id-card mr-2"></i> CNIC</th>
                                                                <td>
                                                                    <input type="text" name="cnic"
                                                                        class="form-control"
                                                                        value="{{ old('cnic', $applicant->cnic ?? '') }}"

                                                                        title="CNIC must be in format: 1234512345671">
                                                                    @error('cnic')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                    @enderror
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th><i class="fas fa-user mr-2"></i> Father Name</th>
                                                                <td>
                                                                    <input type="text" name="father_name"
                                                                        class="form-control"
                                                                        value="{{ old('father_name', $applicant->father_name ?? '') }}"
                                                                        required>
                                                                    @error('father_name')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                    @enderror
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th><i class="fas fa-phone mr-2"></i> Phone</th>
                                                                <td>
                                                                    <input type="text" name="phone"
                                                                        class="form-control"
                                                                        value="{{ old('phone', $applicant->phone ?? '') }}"

                                                                        title="Phone number must be lile 03001234567">
                                                                    @error('phone')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                    @enderror
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th><i class="fas fa-envelope mr-2"></i> Email</th>
                                                                <td>
                                                                    <input type="email" name="email"
                                                                        class="form-control"
                                                                        value="{{ old('email', $applicant->email ?? '') }}">
                                                                    @error('email')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                    @enderror
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="col-md-6">
                                                    <table class="table table-bordered custom-table">
                                                        <tbody>
                                                            <tr>
                                                                <th><i class="fas fa-map-marker-alt mr-2"></i> Address</th>
                                                                <td>
                                                                    <textarea name="address" class="form-control">{{ old('address', $applicant->address ?? '') }}</textarea>
                                                                    @error('address')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                    @enderror
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th><i class="fas fa-map-marked-alt mr-2"></i> District
                                                                </th>
                                                                <td>
                                                                    <select name="district" class="form-control" required>
                                                                        <option value="">Select District</option>
                                                                        @foreach ($districts as $district)
                                                                            <option value="{{ $district->id }}"
                                                                                {{ old('district', $applicant->district) == $district->id ? 'selected' : '' }}>
                                                                                {{ $district->name }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                    @error('district')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                    @enderror
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th><i class="fas fa-map-marked-alt mr-2"></i> Tehsil</th>
                                                                <td>
                                                                    <select name="tehsil" class="form-control" required>
                                                                        <option value="">Select Tehsil</option>
                                                                        @foreach ($tehsils as $tehsil)
                                                                            <option value="{{ $tehsil->id }}"
                                                                                {{ old('tehsil', $applicant->tehsil_id) == $tehsil->id ? 'selected' : '' }}>
                                                                                {{ $tehsil->name }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                    @error('tehsil')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                    @enderror
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="row mt-4">
                                                <div class="col-md-12">
                                                    <table class="table table-bordered custom-table">
                                                        <tbody>
                                                            <tr>
                                                                <th><i class="fas fa-wheelchair mr-2"></i> Device</th>
                                                                <td>
                                                                    <select name="device" class="form-control" required>
                                                                        <option value="">Select Device</option>
                                                                        @foreach ($devices as $device)
                                                                            <option value="{{ $device->id }}"
                                                                                {{ old('device', $applicant->device) == $device->id ? 'selected' : '' }}>
                                                                                {{ $device->name }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                    @error('device')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                    @enderror
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th><i class="fas fa-sitemap mr-2"></i> Parent Device</th>
                                                                <td>
                                                                    <select name="parent_device" class="form-control"
                                                                        required>
                                                                        <option value="">Select Parent Device
                                                                        </option>
                                                                        @foreach ($parent_devices as $parent_device)
                                                                            <option value="{{ $parent_device->id }}"
                                                                                {{ old('parent_device', $applicant->parent_device) == $parent_device->id ? 'selected' : '' }}>
                                                                                {{ $parent_device->name }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                    @error('parent_device')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                    @enderror
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="text-right mt-3">
                                                <button type="button" class="btn btn-secondary mr-2"
                                                    onclick="toggleEditForm()">Cancel</button>
                                                <button type="submit" class="btn btn-back">Save Changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="footer box d-flex justify-content-center align-items-center mt-4">
                    <img style="width: 50px;" src="{{ asset('images/images/PITBLOGO.png') }}" alt="PITB Logo" />
                    <small style="margin: 0 15px; display: block;"><b>A Project of Government of Punjab</b></small>
                    <img style="width: 60px;" src="{{ asset('images/images/swd.png') }}" alt="SWD Logo" />
                </div>
            </body>


                <script>
                    function toggleEditForm() {
                        const displayMode = document.getElementById('display-mode');
                        const editMode = document.getElementById('edit-mode');
                        if (displayMode.style.display === 'none') {
                            displayMode.style.display = 'block';
                            editMode.style.display = 'none';
                        } else {
                            displayMode.style.display = 'none';
                            editMode.style.display = 'block';
                        }
                    }
                </script>


                <style>
                    body {
                        background-color: #365CA3;
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                    }

                    .container {
                        max-width: 1200px;
                    }

                    .assessment-title {
                        color: #ffffff;
                        font-weight: 700;
                        font-size: 2.5rem;
                    }

                    .text-muted {
                        /* color: #d1d9e6 !important; */
                     color: #34495e;
                    }

                    .card {
                        border-radius: 10px;
                        background-color: #ffffff;
                        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
                    }

                    .card-header {
                        border-top-left-radius: 10px;
                        border-top-right-radius: 10px;
                        font-weight: 600;
                    }

                    .bg-teal {
                        background-color: #26a69a;
                    }

                    .text-black {
                        color: #000000 !important;
                    }

                    .custom-table th {
                        background-color: #f8f9fa;
                        color: #34495e;
                        font-weight: 600;
                        width: 40%;
                        vertical-align: middle;
                        padding: 12px;
                    }

                    .custom-table td {
                        background-color: #ffffff;
                        color: #2c3e50;
                        vertical-align: middle;
                        padding: 12px;
                    }

                    .custom-table tr:hover {
                        background-color: #f1f5f9;
                    }

                    .btn-back {
                        background-color: #34495e;
                        color: white;
                        border: none;
                        border-radius: 6px;
                        padding: 12px 20px;
                        font-weight: 500;
                        transition: background-color 0.3s ease;
                    }

                    .btn-back:hover {
                        background-color: #2c3e50;
                        color: white !important;
                    }

                    .form-control {
                        border-radius: 6px;
                    }

                    .text-danger {
                        font-size: 0.85rem;
                    }
                </style>
        @endsection
</x-app-layout>
