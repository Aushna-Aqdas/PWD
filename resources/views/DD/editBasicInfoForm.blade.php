@extends('frontside.layouts.app')

@section('content')


<!-- submit <button> css -->
<style>
    .button {
        background-color: #4CAF50;
        /* Green */
        border: none;
        color: white;
        padding: 8px 16px;
        text-align: center;
        text-decoration: none;
        display: inline-block;
        font-size: 14px;
        margin: 3px 1px;
        transition-duration: 0.4s;
        cursor: pointer;
    }

    .button1 {
        background-color: white;
        color: black;
        border: 2px solid #4CAF50;
        border-radius: 8px;
    }

    .button1:hover {
        background-color: #383a4f;
        color: white;
        border-radius: 8px;
    }

    .updatebtn {
        color: black;
        background-color: white;
        margin-bottom: 10px;
    }
</style>

<head>
    <meta charset="utf-8">
    <title>Registration Form</title>
    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <!-- Font-->
    <link rel="stylesheet" type="text/css" href="/css/nunito-font.css">
    <link rel="stylesheet" type="text/css" href="/fonts/material-design-iconic-font/css/material-design-iconic-font.min.css">
    <!-- Main Style Css -->
    <link rel="stylesheet" href="/css/style.css" />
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

<body>
    <div class="container">
        <div class="card mt-4 ml-4" style="background-color: #3f6dad">

            @if ($otpcheck == 0)
            <form class="form-register " id="form-register" action="/basicInformationChanges/{{ $pwdpinfo->id }}" method="post" enctype="multipart/form-data">
                @method ('post')
                <input type="hidden" name="id" value="{{ $pwdpinfo->id }}" />
                @csrf
                <div style="padding:5%;" id="form-totl">

                    <!-- SECTION 1 -->
                    <h2 class="mb-5" style="display:flex;justify-content:center;background:#fefefe;padding:10px;border-radius:5px;">
                        <span class="">Basic Information </span>
                    </h2>
                    <section>

                        {{-- Personal information --}}



                        <div class="inner">


                            <div class="form-row">

                                <div class="form-holder">
                                    <label>Choose Profile Image </label>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-holder">
                                    <input style="color: white;" type="file" name="image" id="image" class="form-control" accept=".png,.jpg,.jpeg" onchange="previewFile(this) ; validateFile(event)" />
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-holder">
                                    <img id="previewImg" alt="profile image" src="{{ asset('/uploads/profileimg/' . $pwdpinfo->image) }}" style="max-width: 130px; margin-top: 20px;" />
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-holder form-holder-2">
                                    <label for="paddress">Present Address:</label>
                                    <input type="text" placeholder="house no, street, city" class="form-control" id="paddress" name="ppaddress" autocomplete="off" value="{{ old('ppaddress') ?? $pwdpinfo->ppaddress }}">
                                    <span><i class="zmdi zmdi-pin"></i></span>
                                </div>
                            </div>



                            <div class="form-row">
                                <div class="form-holder form-holder-3">
                                    <label for="phone">Phone Number:</label>
                                    <input type="text" placeholder="+92xxxxxxxxxx" class="form-control" id="phone" name="phone" autocomplete="off" value="{{ old('phone') ?? $pwdpinfo->phone }}">
                                </div>

                            </div>
                    </section>



                    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha256-4+XzXVhsDmqanXGHaHvgh1gMQKX40OUvDEBTu8JcmNs=" crossorigin="anonymous"></script>
                    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.6.0/dist/umd/popper.min.js" integrity="sha384-KsvD1yqQ1/1+IA7gi3P0tyJcT3vR+NdBTt13hSJ2lnve8agRGXTTyNaBYmCR/Nwi" crossorigin="anonymous">
                    </script>
                    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.min.js" integrity="sha384-nsg8ua9HAw1y0W1btsyWgBklPnCUAFLuTMS2G72MMONqmOymq585AcH49TLBQObG" crossorigin="anonymous">
                    </script>
                    <script>
                        function validateFile(event) {

                            const fileInputImage = document.getElementById('image');
                            const file = fileInputImage.files[0];
                            if (file) {
                                const fileType = file.type;
                                const validTypes = ['image/png', 'image/jpeg', 'image/jpg'];
                                if (!validTypes.includes(fileType)) {
                                    alert('Invalid file type. Only JPEG, JPG, and PNG are allowed.');
                                    event.preventDefault();
                                    fileInputImage.value = '';
                                    return false;
                                }
                            }

                            return true;
                        }

                        function previewFile(input) {
                            var file = $("input[type=file]").get(0).files[0];
                            if (file) {
                                var render = new FileReader();
                                render.onload = function() {
                                    $('#previewImg').attr("src", render.result);
                                }
                                render.readAsDataURL(file);
                            }
                        }
                    </script>

                </div>




                <button type="submit" style="border-radius: 10px; font-weight:800; font-size:18px" class="updatebtn btn btn-primary vertical-center mx-auto">Update</button>

        </div>
        </form>
        @elseif ($otpcheck == 1)
        <form class="form-register " id="form-register" action="/updateOTPverify/{{ $pwdpinfo->id }}" method="post" enctype="multipart/form-data">
            @method ('post')
            <input type="hidden" name="id" value="{{ $pwdpinfo->id }}" />
            @csrf
            <div style="padding:5%;" id="form-totl">
                <!-- SECTION 1 -->
                <h2 class="mb-5" style="display:flex;justify-content:center;background:#fff;padding:10px;border-radius:5px;">
                    <span class="">OTP Verification</span>
                </h2>
                <section>
                    <div class="row">
                        <div class="form-row">
                            <div class="form-holder">
                                <label>Enter Your 5 Digit OTP That is send to Your Updated Number
                                    03**********</label>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="phone" value="{{ $phone }}">
                    <input style="color: black;" type="text" maxlength="5" name="otp" id="otp" class="form-control" placeholder="Enter Your 5 digit OTP Here" />

                </section>
            </div>
            <button type="submit" style="border-radius: 10px;" class="updatebtn btn btn-primary vertical-center mx-auto">Confirm OTP</button>
    </div>
    </form>
    @endif
    </div>

    </div>




    </div>
    {{-- </form> --}}

    </div>

    </div>

    </div>

    <script src="/js/jquery-3.3.1.min.js"></script>
    <script src="/js/jquery.steps.js"></script>
    <script src="/js/main.js"></script>
</body>

</html>
<script>
    function loadPreview(input, id) {
        id = id || '#preview_img';
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function(e) {
                $(id)
                    .attr('src', e.target.result)
                    .width(200)
                    .height(150);
            };

            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

@csrf

@endsection
@section('script')
<script type="text/javascript" src="https://code.jquery.com/jquery-1.8.2.js"></script>
@endsection