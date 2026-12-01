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

            <head>
                <meta charset="UTF-8" />
                <meta http-equiv="X-UA-Compatible" content="IE=edge" />
                <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" />
                <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
                <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
                {{-- dropdown --}}
                <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
                <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
                <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">
                <script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>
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
                </style>
            </head>

            <body>
                <div class="container-fluid">
                    <div class="row d-flex justify-content-center" style="background-color: #6286c2">
                        <div>
                            <form method="post" action="{{ url('store_center_serviceprovider') }}" class="p-4 m-4"
                                style="background-color: white; border-radius: 10px; display: inline-block;">
                                @csrf
                                <input type="hidden" id="user_id" name="user_id" value="{{ $id }}">
                                <h1 class="text-center">Service Provider Center</h1>
                                <div class="form-group">
                                    <label for="name">Name </label>
                                    <input type="text" value="{{ $user->name }}" class="form-control" id="name"
                                        name="name" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="">District</label>
                                    <select name="district" class="form-control"
                                        placeholder="Select District of Provider" required>
                                        <option selected disabled>Select District of Provider</option>
                                        @foreach ($districts as $district)
                                            <option value="{{ $district->id }}">{{ $district->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                  <label for="">Department</label>
                                  <select id="department" name="department" class="form-control"
                                      placeholder="Select Department of Provider" required>
                                      <option selected disabled>Select Department of Provider</option>
                                      @foreach ($departments as $department)
                                          <option value="{{ $department->id }}">{{ $department->name }}</option>
                                      @endforeach
                                  </select>
                              </div>
                              <div class="form-group">
                                <label for="">Center</label>
                                <select id="center" name="center" class="form-control"
                                    placeholder="Select Center of Provider" required>
                                    <option selected disabled>Select Center of Provider</option>
                                    @foreach ($centers as $center)
                                        <option value="{{ $center->id }}">{{ $center->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>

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
                    
$('#department').on('change', function() {

    var department_id = this.value;

    $("#center").html('');

    $.ajax({

        url: "{{ url('get-serprocenters-by-serprodepartment') }}",

        type: "POST",

        data: {

            department_id: department_id,

            _token: '{{ csrf_token() }}'

        },

        dataType: 'json',

        success: function(result) {

            $('#division').html('<option value="">Select Center of Provider</option>');

            $.each(result.centers, function(key, value) {

                $("#center").append('<option value="' + value.id + '">' +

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
        @endsection

</x-app-layout>
