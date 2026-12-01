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
                <meta http-equiv="Content-Security-Policy" content="media-src 'self';">
                <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
                    integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T"
                    crossorigin="anonymous" />
                <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
                    integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous">
                </script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
                    integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous">
                </script>
                <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
                    integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous">
                </script>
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
                            @if (auth()->user()->hasrole(['serviceprovider',]))
                            <div class="col-md-12">
                                
                                    @if ($message = Session::get('success'))
                                        <div class="alert alert-success alert-block">
                                            <button type="button" class="close" data-dismiss="alert">×</button>
                                            <strong>{{ $message }}</strong>
                                        </div>
                                    @endif
                                    @if ($message = Session::get('error'))
                                        <div class="alert alert-success alert-block" style= "display:block; color:black;">
                                            <button type="button" class="close" data-dismiss="alert">×</button>
                                            <strong>{{ $message }}</strong>
                                        </div>
                                    @endif
                                
                                <div class="row">
                                    <div class="col-md-2"></div>
                                    <div class="col-md-8" style="border-radius:20px; background:#dfe0e0;">
                                        <h3 class="justify-content-center justify-align-center pt-3 font-weight-bold" style="text-align: center;">
                                           DPMIS Complaint Form</h3>
                                        <form class="" action="/serviceprovider/pwd-store-complain" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-2 my-3">
                                                    <label for="colFormLabelLg" class="col-form-label font-weight-bold"
                                                        id="textLable">Category<span style="color: red;">*</span> :</label>
                                                </div>
                                                <div class="col-md-10 my-3">
                                                    <select class="form-control" id="category" name="category">
                                                        <option value="">Select Category</option>
                                                        @foreach ($category as $value)
                                                            <option value="{{ $value->id }}">{{ $value->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                   

                                                <div class="col-md-2 my-3">
                                                    <label for="colFormLabelLg" class="col-form-label font-weight-bold"
                                                        id="textLable">Sub-Category<span style="color: red;">*</span> :</label>
                                                </div>
                                                <div class="col-md-4 my-3">
                                                    <select class="form-control" id="subcategory" name="subcategory">
                                                    </select>
                                                </div>
                                                <script>
                                                    $(document).ready(function() {
                                                        $('#category').change(function() {
                                                            var selectedCategoryId = $(this).val();
                                                            $("#subcategory").html('');
                                                            $.ajax({
                                                                url: "{{ url('get-cms-subcategory-by-category') }}",
                                                                type: "POST",
                                                                data: {
                                                                    category_id: selectedCategoryId,
                                                                    _token: '{{ csrf_token() }}'
                                                                },
                                                                dataType: 'json',
                                                                success: function(result) {
                                                                    $('#subcategory').html('<option value="">Select Sub-Category</option>');
                                                                    $.each(result.subcategory, function(key, value) {
                                                                        console.log('subcategory', subcategory);
                                                                        $("#subcategory").append('<option value="' + value.id + '">' +

                                                                            value.name + '</option>');

                                                                    });

                                                                }

                                                            });

                                                        });
                                                    });
                                                </script>
                                                <div class="col-md-2 my-3">
                                                    <label for="colFormLabelLg" class="col-form-label font-weight-bold"
                                                        id="textLable">District<span style="color: red;">*</span> :</label>
                                                </div>
                                                <div class="col-md-4 my-3">
                                                    <select class="form-control" id="districts" name="districts">
                                                        <option value="">Select District</option>
                                                        @foreach ($districts as $value)
                                                            <option value="{{ $value->id }}">{{ $value->name }}</option>
                                                        @endforeach
                                                    </select>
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
                                                        placeholder="" name="phoneno" required>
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
                                                <div class="col-md-4">
                                                    @include('complain.component.audio')
                                                </div>
                                                <div class="col-md-4">
                                                    @include('complain.component.camera')
                                                </div>
                                                <div class="col-md-4">
                                                    @include('complain.component.video')
                                                </div>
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
                $(document).ready(() => {
                    $(document.body).on("click", ".card[data-clickable=true]", (e) => {
                        var href = $(e.currentTarget).data("href");
                        window.location = href;
                    });
                });
            </script>
            <script>
                $(document).ready(() => {
                    $(document.body).on("click", ".card[data-clickable=true]", (e) => {
                        var href = $(e.currentTarget).data("href");
                        window.location = href;
                    });
                });
                jQuery(document).ready(function(e) {
                    function t(t) {
                        e(t).bind("click", function(t) {
                            t.preventDefault();
                            e(this).parent().fadeOut()
                        })
                    }
                    e(".dropdown-toggle").click(function() {
                        var t = e(this).parents(".button-dropdown").children(".dropdown-menu").is(":hidden");
                        e(".button-dropdown .dropdown-menu").hide();
                        e(".button-dropdown .dropdown-toggle").removeClass("active");
                        if (t) {
                            e(this).parents(".button-dropdown").children(".dropdown-menu").toggle().parents(
                                ".button-dropdown").children(".dropdown-toggle").addClass("active")
                        }
                    });
                    e(document).bind("click", function(t) {
                        var n = e(t.target);
                        if (!n.parents().hasClass("button-dropdown")) e(".button-dropdown .dropdown-menu").hide();
                    });
                    e(document).bind("click", function(t) {
                        var n = e(t.target);
                        if (!n.parents().hasClass("button-dropdown")) e(".button-dropdown .dropdown-toggle")
                            .removeClass("active");
                    })
                });
            </script>

            </html>

        @endsection
</x-app-layout>
