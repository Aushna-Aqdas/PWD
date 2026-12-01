<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://use.fontawesome.com/releases/v5.15.1/js/all.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#myModal").modal('show');


        });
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
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        body {
            font-family: 'Oswald', sans-serif;
            background-color: #34495e;
        }

        .container {

            width: 80%;
            margin: auto;
            max-width: 796px;
        }


        .section-title {
            color: #fff;
            text-align: center;
            font-size: 3rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 50px 0 0 0;
        }

        .section-title:after {
            content: "";
            display: block;
            height: 2px;
            background-color: #2ecc71;
            margin-bottom: 80px;
        }



        .services-inner {
            display: grid;
            grid-template-rows: 1fr 1fr;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            grid-row-gap: 50px;
            grid-column-gap: 20px;
        }


        .services-box {
            color: #fff;
            text-align: center;
            text-transform: capitalize;
            border: 1px solid #2ecc71;
            padding: 35px;
        }


        .icon {
            display: block;
            background-color: #2ecc71;
            border-radius: 50%;
            width: 70px;
            height: 70px;
            padding: 25px;
            margin: 0 auto 10px auto;
        }


        .icon i {
            color: #333;
            font-size: 1.2rem;

        }


        .services-title {
            font-weight: normal;
            font-size: 1.2rem;
        }

        .modal-body {
            position: relative;
            -ms-flex: 1 1 auto;
            flex: 1 1 auto;
            padding: 1rem;

        }
    </style>
</head>

<body>
    <?php
        $id = auth()->user()->district;
        $stat = App\Models\Bdistrict::where('id', $id)->get();
        $status = App\Models\Status::where('District', $stat[0]->name)->get('status');
    ?>
    <div class="container">
        <div id="myModal" class="modal fade" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Verify Registration/PCRDP Number</h5>
                    </div>
                    <div class="modal-body">
                        @if ($message = Session::get('message'))
                            <div class="alert alert-warning alert-block">
                                <button type="button" class="close" data-dismiss="alert">×</button>
                                <strong>{{ $message }}</strong>
                            </div>
                        @endif
                        @foreach ($status as $st)
                            @if ($st->status == 'Disable')
                                <p class="text-danger"
                                    style="margin-left:0 !important;padding-left:0 !important;font-size:bold !important;;">
                                    NOTICE : You Cannot Apply For DRTC Service As The Funds Are Not Availaible.</p>
                            @else
                                <p>To avail DRTC services you must have registration/PCRDP number.</p>

                                <div class="card-body">
                                    <div class="wizard-v5-content">

                                        <div class="wizard-form">
                                            @if ($message = Session::get('success'))
                                                <div class="alert alert-success alert-block">
                                                    <button type="button" class="close"
                                                        data-dismiss="alert">×</button>
                                                    <strong>{{ $message }}</strong>
                                                </div>
                                            @endif
                                            @if (count($errors) > 0)
                                                <div class="alert alert-danger">
                                                    <strong>Whoops!</strong> There were some problems with your input.
                                                    <ul>
                                                        @foreach ($errors->all() as $error)
                                                            <li>{{ $error }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endif



                                            <form class="form-register" id="form-register" action="/serviceprovider/DrtcServices"
                                                method="post" enctype="multipart/form-data">
                                                @csrf

                                                <div class="form-group">

                                                    <input type="hidden" placeholder="Type Registration Number"
                                                        value="PCRDP" class="form-control" id="regnum"
                                                        name="regnum">
                                                    <div class="row">


                                                        <p>Registration</p> &nbsp;


                                                        <p>PCRDP</p>

                                                        <div class="col-2">
                                                            <select class="form-control" id="regdt" name="regdt"
                                                                required>
                                                                <option value="">Select</option>
                                                                @foreach (App\Models\Regdt::all() as $key => $value)
                                                                    <option value="{{ $value->name }}">
                                                                        {{ $value->name }}</option>
                                                                @endforeach
                                                            </select>
                                                            @error('regdt')
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                            @enderror
                                                        </div>

                                                        <div class="col-2">

                                                            <select class="form-control" id="regd" name="regd">
                                                            </select>
                                                            @error('regd')
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                            @enderror
                                                        </div>
                                                        <div class="col-2">
                                                            <select class="form-control" id="regb" name="regb">
                                                            </select>
                                                        </div>
                                                        <p>-PB-</p>
                                                        <div class="col-2"> <input type="text" placeholder="Reg num"
                                                                class="form-control" id="regn" name="regn">
                                                        </div>
                                                    </div>
                                                    <small  class="form-text text-muted">Please Enter Your
                                                        Registration Number for Verification.</small>


                                                </div>
                                                <button type="submit" class="btn btn-dark">Submit</button>
                                            </form>
                            @endif

                        @endforeach

                    </div>
                </div>
            </div>
        </div>
    </div>


    </div>
    </div>
    </div>
    </div>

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
    <script>
        const form = document.querySelector('#my-form');

        form.addEventListener('submit', evt => {
            evt.preventDefault();

            swal('Are you sure?', {
                buttons: true
            }).then(val => {
                if (val) {
                    form.submit();
                }
            });
        })
    </script>
</body>

</html>
