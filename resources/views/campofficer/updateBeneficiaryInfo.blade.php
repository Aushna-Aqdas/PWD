<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>


    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden shadow-xl sm:rounded-lg" style="background-color:#00FF7F">
                <x-jet-welcome />
            </div>
        </div>
    </div>

    @section('content')
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8" />
            <meta http-equiv="X-UA-Compatible" content="IE=edge" />
            <meta name="viewport" content="width=device-width, initial-scale=1.0" />
            <meta http-equiv="Content-Security-Policy" content="media-src 'self';" />
            <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
                integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T"
                crossorigin="anonymous" />
            <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
                integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo"
                crossorigin="anonymous"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
                integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1"
                crossorigin="anonymous"></script>
            <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
                integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM"
                crossorigin="anonymous"></script>
            <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
            <script src="https://code.jquery.com/qunit/qunit-2.16.0.js"></script>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"
                integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4="
                crossorigin="anonymous"></script>
            <script>
                window.dataLayer = window.dataLayer || [];
                function gtag() {
                    dataLayer.push(arguments);
                }
                gtag('js', new Date());
                gtag('config', 'G-MEJMNHHFKH');
            </script>
            <style>
                .card {
                    margin-top: 20px;
                    margin-bottom: 20px;
                    border-radius: 10px;
                    box-shadow: 3px 3px 6px;
                }
                .cardimages {
                    margin-top: 20px;
                    height: 80px;
                    width: 80px;
                }
                .colstyle {
                    text-align: center;
                    padding: 10px;
                }
                .footerlogo {
                    text-align: center;
                    height: 30px;
                    width: 30px;
                    margin: 20px;
                }
                .vl {
                    border-left: 4px solid white;
                    height: 50px;
                    position: absolute;
                    left: 50%;
                    top: 20px;
                }
                .card[data-clickable="true"] {
                    cursor: pointer;
                }
                @media (max-width: 576px) {
                    .card {
                        width: 195px;
                        font-size: 14px;
                    }
                    .var {
                        font-size: 13px;
                    }
                }
                .box {
                    direction: rtl;
                    display: flex;
                    justify-content: center;
                }
                .nav {
                    margin-top: -20px;
                    display: block;
                    text-align: center;
                    font-family: 'Segoe UI';
                }
                .nav li {
                    display: inline-block;
                    list-style: none;
                }
                .nav .button-dropdown {
                    position: relative;
                }
                .nav li a {
                    display: block;
                    color: #333;
                    background-color: #fff;
                    padding: 10px 20px;
                    text-decoration: none;
                }
                .nav li a span {
                    display: inline-block;
                    margin-left: 5px;
                    font-size: 10px;
                    color: #999;
                }
                .nav li .dropdown-menu {
                    display: none;
                    position: absolute;
                    left: 0;
                    padding: 0;
                    margin: 0;
                    text-align: left;
                }
                .nav li .dropdown-menu.active {
                    display: block;
                }
                .nav li .dropdown-menu a {
                    width: 200px;
                }
            </style>
        </head>
        <body>
            <div class="container-fluid">
                <div class="row webcontainer" style="background-color: #6286c2; padding-top:80px; padding-bottom:80px">
                    @auth
                        @if (auth()->user()->hasrole(['campofficer']))
                            <div class="col-md-12">
                                @if ($message = Session::get('success'))
                                    <div class="alert alert-success alert-block">
                                        <button type="button" class="close" data-dismiss="alert">×</button>
                                        <strong>{{ $message }}</strong>
                                    </div>
                                @endif
                                @if ($message = Session::get('error'))
                                    <div class="alert alert-success alert-block" style="display:block; color:black;">
                                        <button type="button" class="close" data-dismiss="alert">×</button>
                                        <strong>{{ $message }}</strong>
                                    </div>
                                @endif

                                <div class="row">
                                    <div class="col-md-2"></div>
                                    <div class="col-md-8" style="border-radius:20px; background:#dfe0e0;">
                                        <h3 class="justify-content-center justify-align-center pt-3 font-weight-bold"
                                            style="text-align: center;">
                                            Update Beneficiary Info for {{ $beneficiaryInfo->firstname }} {{ $beneficiaryInfo->lastname }}
                                        </h3>
                                        <br>

                                        @if ($beneficiaryStatus == 'guardian')
                                            <form class=""
                                                  action="{{ route('campofficer.saveBeneficiaryInfo') }}{{ request()->query('source') ? '?source=' . request()->query('source') : '' }}"
                                                  method="POST" enctype="multipart/form-data">
                                                @csrf
                                                <input type="hidden" name="pwdpinfos_id" value="{{ $pwdpinfos_id }}">
                                                <input type="hidden" name="beneficiary_status" value="{{ $beneficiaryStatus }}">

                                                <div class="row">
                                                    <div class="col-md-6 my-3">
                                                        <div class="form-group">
                                                            <label for="fname">First Name</label>
                                                            <input type="text" name="fname" id="fname" class="form-control"
                                                                value="{{ $beneficiaryInfo->firstname ?? '' }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 my-3">
                                                        <div class="form-group">
                                                            <label for="lname">Last Name</label>
                                                            <input type="text" name="lname" id="lname" class="form-control"
                                                                value="{{ $beneficiaryInfo->lastname ?? '' }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 my-3">
                                                        <div class="form-group">
                                                            <label for="fsname">Father/Spouse Name</label>
                                                            <input type="text" name="fsname" id="fsname" class="form-control"
                                                                value="{{ $beneficiaryInfo->father_spouse_name ?? '' }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 my-3">
                                                        <div class="form-group">
                                                            <label for="address">Address</label>
                                                            <input type="text" name="address" id="address" class="form-control"
                                                                value="{{ $beneficiaryInfo->address ?? '' }}">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-4 my-3">
                                                        <div class="form-group">
                                                            <label for="cnic">CNIC</label>
                                                            <input type="text" name="cnic" id="cnic" class="form-control"
                                                                value="{{ $beneficiaryInfo->cnic ?? '' }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 my-3">
                                                        <div class="form-group">
                                                            <label for="phone">Phone</label>
                                                            <input type="text" name="phone" id="phone" class="form-control"
                                                                value="{{ $beneficiaryInfo->phoneno ?? '' }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 my-3">
                                                        <div class="form-group">
                                                            <label for="idate">Issued Date</label>
                                                            <input type="date" name="idate" id="idate" class="form-control"
                                                                value="{{ $beneficiaryInfo->cnic_issuedate ?? '' }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 my-3">
                                                        <div class="form-group">
                                                            <label for="dob">Date of Birth</label>
                                                            <input type="date" name="dob" id="dob" class="form-control"
                                                                value="{{ $beneficiaryInfo->dob ?? '' }}" required>
                                                        </div>
                                                    </div>

                                                    @php
                                                        $districts = DB::table('bdistricts')->get();
                                                    @endphp

                                                    <div class="col-md-4 my-3">
                                                        <div class="form-group">
                                                            <label for="district">Select District:</label>
                                                            <select class="form-control" id="district" name="district" required>
                                                                <option value="">Select District</option>
                                                                @foreach ($districts as $district)
                                                                    <option value="{{ $district->id }}">{{ $district->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 my-3">
                                                        <div class="form-group">
                                                            <label for="tehsil">Select Tehsil:</label>
                                                            <select class="form-control" id="tehsil" name="tehsil" required>
                                                                <option value="">Select Tehsil</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-6 my-3">
                                                        <div class="form-group">
                                                            <label for="relationship">Relationship</label>
                                                            <select name="relationship" id="relationship" class="form-control">
                                                                <option value="">Select Relationship</option>
                                                                <option value="Father"
                                                                    {{ isset($beneficiaryInfo->relation) && $beneficiaryInfo->relation == 'Father' ? 'selected' : '' }}>
                                                                    Father</option>
                                                                <option value="Mother"
                                                                    {{ isset($beneficiaryInfo->relation) && $beneficiaryInfo->relation == 'Mother' ? 'selected' : '' }}>
                                                                    Mother</option>
                                                                <option value="Son"
                                                                    {{ isset($beneficiaryInfo->relation) && $beneficiaryInfo->relation == 'Son' ? 'selected' : '' }}>
                                                                    Son</option>
                                                                <option value="Daughter"
                                                                    {{ isset($beneficiaryInfo->relation) && $beneficiaryInfo->relation == 'Daughter' ? 'selected' : '' }}>
                                                                    Daughter</option>
                                                                <option value="Husband"
                                                                    {{ isset($beneficiaryInfo->relation) && $beneficiaryInfo->relation == 'Husband' ? 'selected' : '' }}>
                                                                    Husband</option>
                                                                <option value="Wife"
                                                                    {{ isset($beneficiaryInfo->relation) && $beneficiaryInfo->relation == 'Wife' ? 'selected' : '' }}>
                                                                    Wife</option>
                                                                <option value="Close Relative"
                                                                    {{ isset($beneficiaryInfo->relation) && $beneficiaryInfo->relation == 'Close Relative' ? 'selected' : '' }}>
                                                                    Close Relative</option>
                                                                <option value="Guardian"
                                                                    {{ isset($beneficiaryInfo->relation) && $beneficiaryInfo->relation == 'Guardian' ? 'selected' : '' }}>
                                                                    Guardian</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 my-3">
                                                        <div class="form-group">
                                                            <label for="gender">Gender</label>
                                                            <select name="gender" id="gender" class="form-control">
                                                                <option value="">Select Gender</option>
                                                                <option value="Male"
                                                                    {{ isset($beneficiaryInfo->gender) && $beneficiaryInfo->gender == 'Male' ? 'selected' : '' }}>
                                                                    Male</option>
                                                                <option value="Female"
                                                                    {{ isset($beneficiaryInfo->gender) && $beneficiaryInfo->gender == 'Female' ? 'selected' : '' }}>
                                                                    Female</option>
                                                                <option value="Transgender"
                                                                    {{ isset($beneficiaryInfo->gender) && $beneficiaryInfo->gender == 'Transgender' ? 'selected' : '' }}>
                                                                    Transgender</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="text-center m-5">
                                                            <button type="submit" class="btn btn-lg btn-primary">SUBMIT</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        @elseif($beneficiaryStatus == 'self')
                                            <form class=""
                                                  action="{{ route('campofficer.saveBeneficiaryInfoSelf') }}{{ request()->query('source') ? '?source=' . request()->query('source') : '' }}"
                                                  method="POST" enctype="multipart/form-data">
                                                @csrf
                                                <input type="hidden" name="pwdpinfos_id" value="{{ $pwdpinfos_id }}">
                                                <input type="hidden" name="beneficiary_status" value="{{ $beneficiaryStatus }}">

                                                <div class="row">
                                                    <div class="col-md-6 my-3">
                                                        <div class="form-group">
                                                            <label for="cnic">CNIC</label>
                                                            <input type="text" name="cnic" id="cnic" class="form-control"
                                                                value="{{ $beneficiaryInfo->cnic ?? '' }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 my-3">
                                                        <div class="form-group">
                                                            <label for="idate">Issued Date</label>
                                                            <input type="date" name="idate" id="idate" class="form-control"
                                                                value="{{ $beneficiaryInfo->cnic_issuedate ?? '' }}" required>
                                                        </div>
                                                    </div>
                                                    @php
                                                        $districts = DB::table('bdistricts')->get();
                                                    @endphp
                                                    <div class="col-md-6 my-3">
                                                        <div class="form-group">
                                                            <label for="district">Select District:</label>
                                                            <select class="form-control" id="district" name="district" required>
                                                                <option value="">Select District</option>
                                                                @foreach ($districts as $district)
                                                                    <option value="{{ $district->id }}">{{ $district->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 my-3">
                                                        <div class="form-group">
                                                            <label for="tehsil">Select Tehsil:</label>
                                                            <select class="form-control" id="tehsil" name="tehsil" required>
                                                                <option value="">Select Tehsil</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="text-center m-5">
                                                            <button type="submit" class="btn btn-lg btn-primary">SUBMIT</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        @endif
                                    </div>
                                    <div class="col-md-2"></div>
                                </div>
                            </div>
                        @endif
                    @endauth
                </div>
            </div>
            <div class="box" style="background-color: white">
                <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" />
                <small style="margin-top: 15px"><b>A Project of Government of Punjab</b></small>
                <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" />
            </div>
        </body>
        <script>
            $(document).ready(function() {
                $('#district').on('change', function() {
                    var districtId = $(this).val();
                    if (districtId) {
                        $.ajax({
                            url: "{{ url('/get-btehsils-by-bdistrict') }}",
                            type: "POST",
                            data: {
                                bdistrict_id: districtId,
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(data) {
                                $('#tehsil').empty();
                                $('#tehsil').append('<option value="">Select Tehsil</option>');
                                $.each(data.mboards, function(key, value) {
                                    $('#tehsil').append('<option value="' + value.id + '">' + value.name + '</option>');
                                });
                            }
                        });
                    } else {
                        $('#tehsil').empty();
                        $('#tehsil').append('<option value="">Select Tehsil</option>');
                    }
                });
            });
        </script>
        </html>
    @endsection
</x-app-layout>
