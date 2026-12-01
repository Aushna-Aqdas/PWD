<html>

<body>

    <head>
        <title>DPMIS</title>
        {{-- Code for asterisk --}}
        <style>
            .required:after {
                content: " *";
                color: red;
            }
        </style>
        {{-- end --}}


        <meta charset="utf-8">
        <meta name="csrf-token" content="content">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">


        {{-- dependent dropdown --}}
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <link href="https://netdna.bootstrapcdn.com/bootstrap/2.3.2/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/css/datepicker.min.css"
            rel="stylesheet">


        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
        <script src="https://netdna.bootstrapcdn.com/bootstrap/2.3.2/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/js/bootstrap-datepicker.min.js"></script>

    </head>
    <nav aria-label="breadcrumb" class="main-breadcrumb">
        <ol class="breadcrumb">

        </ol>
    </nav>

    <body>
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header"style="background-color:#2d3748;">
                            <h2 class="text-success text-light">Please Select Province, Division, District, DAB/TAB</h2>
                        </div>
                        <div class="card-body">
                            <form class="form-register" id="form-register" action="/division/qa" method="get"
                                enctype="multipart/form-data">
                                @csrf

                                <div class="form-group">
                                    <div class="form-group">
                                        <label for="aprovince" class="required">Select Province</label>
                                        <select class="form-control" id="aprovince" name="aprovince">
                                            <option value="">Select Province</option>
                                            @foreach (App\Models\Province::all() as $key => $value)
                                                @if ($value->id == '1')
                                                    <option value="{{ $value->id }}">{{ $value->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="adivision" class="required">Select Division:</label>
                                        <select class="form-control" id="adivision" name="adivision">
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="adistrict" class="required">Select District:</label>
                                        <select class="form-control" id="adistrict" name="adistrict">
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="aboard" class="required">Select Medical Board:</label>
                                        <select class="form-control" id="aboard" name="aboard">
                                        </select>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-dark">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>

        {{-- script for province --}}
        <script>
            $(document).ready(function() {
                $('#aprovince').on('change', function() {
                    var province_id = this.value;
                    $("#adivision").html('');
                    $.ajax({
                        url: "{{ url('get-division-by-auth') }}",
                        type: "POST",
                        data: {
                            province_id: province_id,
                            _token: '{{ csrf_token() }}'
                        },
                        dataType: 'json',
                        success: function(result) {
                            $('#adivision').html('<option value="">Select Division</option>');
                            $.each(result.bdivisions, function(key, value) {
                                $("#adivision").append('<option value="' + value.id + '">' +
                                    value.name + '</option>');
                            });
                        }
                    });
                });
                $('#adivision').on('change', function() {
                    var division_id = this.value;
                    $("#adistrict").html('');
                    $.ajax({
                        url: "{{ url('get-districts-by-division') }}",
                        type: "POST",
                        data: {
                            division_id: division_id,
                            _token: '{{ csrf_token() }}'
                        },
                        dataType: 'json',
                        success: function(result) {
                            $('#adistrict').html('<option value="">Select District</option>');
                            $.each(result.bdistricts, function(key, value) {
                                $("#adistrict").append('<option value="' + value.id + '">' +
                                    value.name + '</option>');
                            });
                        }
                    });
                });
                $('#adistrict').on('change', function() {
                    var bdistrict_id = this.value;
                    $("#aboard").html('');
                    $.ajax({
                        url: "{{ url('get-board-by-bdistrict') }}",
                        type: "POST",
                        data: {
                            bdistrict_id: bdistrict_id,
                            _token: '{{ csrf_token() }}'
                        },
                        dataType: 'json',
                        success: function(result) {
                            $('#aboard').html('<option value="">Select Medical Board</option>');
                            $.each(result.mboards, function(key, value) {
                                $("#aboard").append('<option value="' + value.id + '">' +
                                    value.name + '</option>');
                            });
                        }
                    });
                });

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
    </body>

</html>
