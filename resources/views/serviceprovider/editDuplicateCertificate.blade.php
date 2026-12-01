@extends('frontside.layouts.app')
@section('content')
    <div class="container">
        <div class="" style="margin-left:17%;">

            <head>
                <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-polyfill/7.4.0/polyfill.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.1.1/exceljs.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.2/FileSaver.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.0.0/jspdf.umd.min.js"></script>
                <link rel="stylesheet" href="https://code.jquery.com/qunit/qunit-2.16.0.css" />
                <link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet" />
                <!-- Google tag (gtag.js) -->
                <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
                <script src="https://code.jquery.com/qunit/qunit-2.16.0.js"></script>
                <script src="https://code.jquery.com/jquery-3.6.0.min.js"
                    integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/js/dx.all.js"></script>
                <script>
                    window.dataLayer = window.dataLayer || [];

                    function gtag() {
                        dataLayer.push(arguments);
                    }
                    gtag('js', new Date());
                    gtag('config', 'G-MEJMNHHFKH');
                </script>
            </head>

            <div class="mt-4">
                <div class="card">
                    <div class="card-body">
                        <div class="col">
                            <div class="col-md-12">
                                <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">
                                    Edit Duplicate PCRDP for {{ $certificate->firstname }}
                                    {{ $certificate->lastname }}
                                </h1>
                            </div>


                        </div>
                        <div class="container" style="margin-left: 5px;">
                            @if ($certificate->reportfile2)
                                <a href="https://dpmis.punjab.gov.pk/verificationc/certificate/{{ $certificate->reportfile2 }}"
                                    target="_blank" class="btn btn-success" style="height: 40px;">
                                    View Certificate
                                </a>
                            @elseif($certificate->oldcertiimg)
                                <img src="{{ asset('olddata/' . $certificate->oldcertiimg) }}" alt="Certificate Image"
                                    style="max-width: 100%; height: auto;">
                            @elseif($certificate->attachment_dc)
                                <img src="{{ asset('uploads/oldcertificateimg/' . $certificate->attachment_dc) }}"
                                    alt="Certificate Image" style="max-width: 100%; height: auto;">
                            @elseif($certificate->thqimg)
                                <img src="{{ asset('thqdata/' . $certificate->thqimg) }}"
                                    alt="Certificate Image" style="max-width: 100%; height: auto;">
                            @elseif($certificate->oldestimg)
                                <a href="{{ asset('olddata2008/' . $certificate->oldestimg) }}"
                                    target="_blank" class="btn btn-success "style="height: 40px;">
                                    View Certificate
                                </a>
                            @else
                                <p style="color: grey">No certificate image available.</p>
                            @endif
                        </div>



                        <form method="POST" action="{{ route('certificate.update1', $certificate->id) }}"
                            style="margin:20px;">
                            @csrf
                            @method('PUT')

                            @if (session('error'))
                                <div class="alert alert-danger">
                                    {{ session('error') }}
                                </div>
                            @endif

                            <!-- Old PCRDP Field -->
                            <div class="form-group mt-4" style="width: 270px;">
                                <label for="oldPcrdpNum">Old PCRDP</label>
                                <input type="text" id="oldPcrdpNum" class="form-control"
                                    value="{{ $certificate->regnum }}" readonly>
                            </div>

                            <!-- New PCRDP Fields -->
                            <div class="form-group mt-4">
                                <label for="newPcrdp" class="d-block">New PCRDP</label>
                                <div class="row align-items-center">
                                    <!-- Dropdowns -->
                                    <div class="col-md-3">
                                        <select required class="form-control" id="regdt" name="regdt">
                                            <option value="{{ $regdt }}" selected>{{ $regdt }}</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <select required class="form-control" id="regd" name="regd">
                                            <option value="{{ $regd }}" selected>{{ $regd }}</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <select required class="form-control" id="regb" name="regb">
                                            <option value="{{ $regb }}" selected>{{ $regb }}</option>
                                        </select>
                                    </div>

                                    <!-- Static Text -->
                                    <div class="row-md-1 text-center">
                                        <p class="mb-0">-PB-</p>
                                    </div>

                                    <!-- Reg Number Input (Editable) -->
                                    <div class="col-md-2">
                                        <input required type="text" placeholder="Enter Reg No."
                                            value="{{ $regn }}" class="form-control" id="regn" name="regn"
                                            pattern="^\d{1,5}(-\d{0,4})?$"
                                            title="Enter a valid registration number (e.g., 12345 or 111-11)">
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="form-group mt-4">
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
            </p>
            &nbsp;
        </div>
    </div>
    </div>
@endsection
@section('script')
    <script type="text/javascript" src="https://code.jquery.com/jquery-1.8.2.js"></script>
    <script>
        $(document).ready(function() {
            $('#regdt').on('change', function() {
                var regdt_id = this.value;
                $("#regd").html('');
                $.ajax({
                    url: "{{ url('REGD-B') }}",
                    type: "POST",
                    data: {
                        regdt_id: regdt_id,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(result) {
                        $('#regd').html('<option value="">Select District</option>');
                        $.each(result.regds, function(key, value) {
                            $("#regd").append('<option value="' + value.name + '">' +
                                value.name + '</option>');
                        });
                        $('#regb').html('<option value="">Select District First</option>');
                    }
                });
            });
            $('#regd').on('change', function() {
                var regd_id = this.value;
                $("#regb").html('');
                $.ajax({
                    url: "{{ url('REGB') }}",
                    type: "POST",
                    data: {
                        regd_id: regd_id,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(result) {
                        $('#regb').html('<option value="">Select Medical Board</option>');
                        $.each(result.regbs, function(key, value) {
                            $("#regb").append('<option value="' + value.name + '">' +
                                value.name + '</option>');
                        });
                    }
                });
            });
        });
    </script>
    <script>
        document.getElementById('regn').addEventListener('input', function(e) {
            let value = e.target.value;
            value = value.replace(/[^0-9-]/g, '');
            if (value.startsWith('-')) {
                value = value.slice(1);
            }
            let parts = value.split('-');
            if (parts.length > 2) {
                value = parts[0] + '-' + parts[1];
            }
            if (parts[0].length > 5) {
                value = parts[0].slice(0, 5) + (parts[1] ? '-' + parts[1] : '');
            }
            if (parts[1] && parts[1].length > 4) {
                value = parts[0] + '-' + parts[1].slice(0, 4);
            }
            e.target.value = value;
        });

        function disableFormInputs() {
            var inputs = document.querySelectorAll('form input');
            inputs.forEach(function(input) {
                input.disabled = true;
            });

            var selects = document.querySelectorAll('form select');
            selects.forEach(function(select) {
                select.disabled = true;
            });
        }

        function checkPCRDP() {
            var regdt = document.getElementById('regdt').value;
            var regd = document.getElementById('regd').value;
            var regb = document.getElementById('regb').value;
            var regn = document.getElementById('regn').value;
            var pcrdp = 'PCRDP/' + regdt + '/' + regd + '/' + regb + '-PB-' + regn;
            // alert(pcrdp);

            $.ajax({
                url: "{{ route('check-Duplicate-pcrdp') }}",
                type: "POST",
                data: {
                    regdt: regdt,
                    regd: regd,
                    regb: regb,
                    regn: regn,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    console.log(response);
                    if (response.existsPCRDP) {
                        alert("This PCRDP No Is already Exists. Try Another PCRDP NO")
                        disableFormInputs();
                    }
                    if (response.existsSp) {
                        alert("This PCRDP No Is already Exists in Service Provider. Try Another PCRDP NO")
                        disableFormInputs();
                    }
                }
            });
        }

        function disableFormInputs() {
            var inputs = document.querySelectorAll('form input');
            inputs.forEach(function(input) {
                input.disabled = true;
            });

            var selects = document.querySelectorAll('form select');
            selects.forEach(function(select) {
                select.disabled = true;
            });
        }

        document.getElementById('regn').addEventListener('change', checkPCRDP);
    </script>
@endsection
