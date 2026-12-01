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
                        <div class="">
                            <header style="background-color:#2d3748;;  padding : 5px;">
                                <nav aria-label="breadcrumb" class="main-breadcrumb">
                                </nav>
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
                            </head>
                            </header>

                            <div class="container mt-4">

                                <div class="card mb-4">

                                    <div class="card-body">

                                        <!-- Grid row -->

                                        <div class="row">
                                            <!-- Grid column -->

                                            <div class="col-md-12">

                                                <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">Update HC
                                                    Account Info <br> For BOP</h1>

                                            </div>
                                            @if ($message = Session::get('success'))
                                                <div class="alert alert-success">
                                                    <p>{{ $message }}</p>
                                                </div>
                                            @endif
                                            <!-- Grid column -->
                                            <div class="container mt-5">
                                                <div class="card">
                                                    <div class="card-header">
                                                        PWD Information
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <!-- Name -->
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label class="font-weight-bold">Name</label>
                                                                    <p class="form-control-plaintext">{{ $user->firstname }} {{ $user->lastname }}</p>
                                                                </div>
                                                            </div>
                                                            <!-- CNIC -->
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label class="font-weight-bold">CNIC</label>
                                                                    <p class="form-control-plaintext">{{ $user->cnic }}</p>
                                                                </div>
                                                            </div>
                                            
                                                            <!-- Phone -->
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label class="font-weight-bold">Phone</label>
                                                                    <p class="form-control-plaintext">{{ $user->phone }}</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                            
                                                        <div class="row">
                                                            <!-- Date of Birth -->
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label class="font-weight-bold">Date of Birth</label>
                                                                    <p class="form-control-plaintext">{{ $user->dob }}</p>
                                                                </div>
                                                            </div>
                                            
                                                            <!-- Father or Husband's Name -->
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label class="font-weight-bold">Father or Husband's Name</label>
                                                                    <p class="form-control-plaintext">{{ $user->father_spouse_name }}</p>
                                                                </div>
                                                            </div>
                                            
                                                            <!-- Address -->
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label class="font-weight-bold">Current Address</label>
                                                                    <p class="form-control-plaintext">{{ $user->paddress }}</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                            
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="container mt-5">
                                                <div class="card">
                                                    <div class="card-header">
                                                        UPDATE ACCOUNT CREATION INFORMATION
                                                    </div>
                                                    <div class="card-body">
                                                        <form action="/submit-form" method="POST">
                                                            <!-- CSRF Token (Laravel) -->
                                                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                            
                                                            <!-- Row 1: CNIC, Phone, Name -->
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label class="font-weight-bold" for="cnic">CNIC</label>
                                                                        <input type="number" class="form-control" id="cnic" name="cnic" placeholder="Enter CNIC" value="{{ $hcbop_registrations->cnic }}" maxlength="13" required>
                                                                    </div>
                                                                </div>
                                            
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label class="font-weight-bold" for="phone">Phone</label>
                                                                        <input type="text" class="form-control" id="phone" name="phone" placeholder="Enter Phone" value="{{ $hcbop_registrations->phone }}"  required>
                                                                    </div>
                                                                </div>
                                            
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label class="font-weight-bold" for="name">Name</label>
                                                                        <input type="text" class="form-control" id="name" name="name" placeholder="Enter Name" value="{{ $hcbop_registrations->name }}"  required>
                                                                    </div>
                                                                </div>
                                                            </div>
                                            
                                                            <!-- Row 2: DOB, Father/Husband Name, Nationality -->
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label class="font-weight-bold" for="dob">Date of Birth</label>
                                                                        <input type="date" class="form-control" id="dob" name="dob" placeholder="Enter Date of Birth" value="{{ $hcbop_registrations->bop }}"  required>
                                                                    </div>
                                                                </div>
                                            
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label class="font-weight-bold" for="fatherorhusband_name">Father or Husband's Name</label>
                                                                        <input type="text" class="form-control" id="fatherorhusband_name" name="fatherorhusband_name" placeholder="Enter Father or Husband's Name" value="{{ $hcbop_registrations->fatherorhusband_name }}"  required>
                                                                    </div>
                                                                </div>
                                            
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label class="font-weight-bold" for="nationality">Nationality</label>
                                                                        <input type="text" class="form-control" id="nationality" name="nationality" placeholder="Enter Nationality" value="{{ $hcbop_registrations->nationality }}" readonly required>
                                                                    </div>
                                                                </div>
                                                            </div>
                                            
                                                            <!-- Row 3: Place of Birth, Address, Province -->
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label class="font-weight-bold" for="placeofbirth">Place of Birth</label>
                                                                        <input type="text" class="form-control" id="placeofbirth" name="placeofbirth" placeholder="Enter Place of Birth" value="{{ $hcbop_registrations->placeofbirth }}"  required>
                                                                    </div>
                                                                </div>
                                            
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label class="font-weight-bold" for="address">Address</label>
                                                                        <input type="text" class="form-control" id="address" name="address" placeholder="Enter Address" value="{{ $hcbop_registrations->address }}"  required>
                                                                    </div>
                                                                </div>
                                            
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label class="font-weight-bold" for="province">Province</label>
                                                                        <input type="text" class="form-control" id="province" name="province" placeholder="Enter Province" required>
                                                                    </div>
                                                                </div>
                                                            </div>
                                            
                                                            <!-- Row 4: District, Tehsil -->
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label class="font-weight-bold" for="district">District</label>
                                                                        <input type="text" class="form-control" id="district" name="district" placeholder="Enter District" required>
                                                                    </div>
                                                                </div>
                                            
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label class="font-weight-bold" for="tehsil">Tehsil</label>
                                                                        <input type="text" class="form-control" id="tehsil" name="tehsil" placeholder="Enter Tehsil" required>
                                                                    </div>
                                                                </div>
                                                            </div>
                                            
                                                            <!-- Submit Button -->
                                                            <button type="submit" class="btn btn-primary">Submit</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                                                      
                                        </div>

                                        <!-- Grid row -->

                                    </div>
                                </div>
                                &nbsp;
                            </div>
                        @endsection
                    </div>
                </div>
            </div>

</x-app-layout>
