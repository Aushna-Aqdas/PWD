<x-app-layout>

    <x-slot name="header">

        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}

        </h2>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class=" overflow-hidden shadow-xl sm:rounded-lg" style="background-color:#00FF7F">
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
                <title>Dashboard</title>
                
                <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" />
                <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
                <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
                 <!-- Google tag (gtag.js) -->
     <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
     <script>
       window.dataLayer = window.dataLayer || [];
       function gtag(){dataLayer.push(arguments);}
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
                            @if (auth()->user()->hasrole('employers'))
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-2"></div>
                                    <div class="col-md-8" style="border-radius:20px; background:#dfe0e0;">
                                        <h3 class="justify-content-center justify-align-center pt-3 font-weight-bold" style="text-align: center;">
                                            Complaint Form</h3>
                                        <form class="" action="/employer/StoreComplaint" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-3 my-3">
                                                    <span class="font-weight-bold">Registration PCRDP No. : </span>
                                                </div>
                                                <div class="col-md-2 my-3">
                                                    <select class="form-control" id="regdt" name="regdt">
                                                        <option value="">Select</option>
                                                        @foreach (App\Models\Regdt::all() as $key => $value)
                                                            <option value="{{ $value->name }}">{{ $value->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-2 my-3">
                                                    <select class="form-control" id="regd" name="regd">
                                                    </select>
                                                </div>
                                                <div class="col-md-2 my-3">
                                                    <select class="form-control" id="regb" name="regb">
                                                    </select>
                                                </div>
                                                <div class="col-md-1 my-3">
                                                    <span class="mt-2">-PB-</span>
                                                </div>
                                                <div class="col-md-2 my-3">
                                                    <input type="text" placeholder="Reg num" class="form-control"
                                                        id="regn" name="regn">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-2 my-3">
                                                    <label for="colFormLabelLg" class="col-form-label font-weight-bold"
                                                        id="textLable">CNIC<span style="color: red;">*</span> :</label>
                                                </div>
                                                <div class="col-md-4 my-3">
                                                    <input type="number" class="form-control" id="colFormLabelLg"
                                                        placeholder="" name="cnic" required>
                                                </div>
                                                <div class="col-md-2 my-3">
                                                    <label for="colFormLabelLg" class="col-form-label font-weight-bold"
                                                        id="textLable">Contact
                                                        Number<span style="color: red;">*</span>:</label>
                                                </div>
                                                <div class="col-md-4 my-3">
                                                    <input type="number" class="form-control" id="colFormLabelLg"
                                                        placeholder="" name="phoneno" >
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-12 my-3">
                                                    <label for="colFormLabelLg" class="col-form-label font-weight-bold"
                                                        id="textLable">Complaint Details (max
                                                        2000 words)<span style="color: red;">*</span> :</label>
                                                </div>
                                                <div class="col-md-12 my-3">
                                                    <textarea class="form-control" id="colFormLabelLg" rows="5" name="complaint_details" maxlength="2000"
                                                        style="padding:5px;" required></textarea>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-12 ">
                                                    <div class="text-center m-5">
                                                        <button type="submit" style="" name="submit"
                                                            class="btn btn-lg btn-primary">SUBMIT</button>
                                                    </div>
                                                </div>
                                            </div>
                                    </div>
                                    </form>
                                </div>
                                <div class="col-md-2"></div>
                            </div>
                            @endauth
                        @endif
                    </div>
                </div>
            </body>
            <div class="box" style="background-color: white">
                <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" />
                <small style="margin-top: 15px"><b>A Project of Government of Punjab</b></small>
                <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" />
            </div>
            </div>
            </body>
                <script>
                    $(document).ready(function() {
                        $('#regdt').on('change', function() {
                            var regdt_id = this.value;
                            $("#regd").html('');
                            $.ajax({
                                url: "{{ url('Regd-b') }}",
                                type: "POST",
                                data: {
                                    regdt_id: regdt_id,
                                    _token: '{{ csrf_token() }}'
                                },
                                dataType: 'json',
                                success: function(result) {
                                    console.log('ajax', result);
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
                                url: "{{ url('Regb') }}",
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
            </html>

        @endsection
</x-app-layout>
