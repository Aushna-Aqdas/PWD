@extends('frontside.layouts.app')
@section('style')
    <style>
    </style>
@endsection
@section('content')
    {{-- Header --}}
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.3.1/css/all.min.css" rel="stylesheet">
    {{-- End Header --}}

    {{-- Style --}}
    <style>
        h2,
        h5,
        .h2,
        .h5 {
            font-family: inherit;
            font-weight: 600;
            line-height: 1.5;
            margin-bottom: .5rem;
            color: #32325d;
        }

        h5,
        .h5 {
            font-size: .8125rem;
        }

        @media (min-width: 992px) {

            .col-lg-6 {
                max-width: 50%;
                flex: 0 0 50%;
            }
        }

        @media (min-width: 1200px) {

            .col-xl-6 {
                max-width: 25%;
                flex: 0 0 25%;
            }

            .col-xl-6 {
                max-width: 50%;
                flex: 0 0 50%;
            }
        }


        .bg-danger {
            background-color: #f5365c !important;
        }



        @media (min-width: 1200px) {

            .justify-content-xl-between {
                justify-content: space-between !important;
            }
        }


        .pt-5 {
            padding-top: 3rem !important;
        }

        .pb-8 {
            padding-bottom: 8rem !important;
        }

        @media (min-width: 768px) {

            .pt-md-8 {
                padding-top: 8rem !important;
            }
        }

        @media (min-width: 1200px) {

            .mb-xl-0 {
                margin-bottom: 0 !important;
            }
        }




        .font-weight-bold {
            font-weight: 600 !important;
        }


        a.text-success:hover,
        a.text-success:focus {
            color: #24a46d !important;
        }

        .text-warning {
            color: #fb6340 !important;
        }

        a.text-warning:hover,
        a.text-warning:focus {
            color: #fa3a0e !important;
        }

        .text-danger {
            color: #f5365c !important;
        }

        a.text-danger:hover,
        a.text-danger:focus {
            color: #ec0c38 !important;
        }

        .text-white {
            color: #fff !important;
        }

        a.text-white:hover,
        a.text-white:focus {
            color: #e6e6e6 !important;
        }

        .text-muted {
            color: #8898aa !important;
        }

        @media print {

            *,
            *::before,
            *::after {
                box-shadow: none !important;
                text-shadow: none !important;
            }

            a:not(.btn) {
                text-decoration: underline;
            }

            p,
            h2 {
                orphans: 3;
                widows: 3;
            }

            h2 {
                page-break-after: avoid;
            }

            @ page {
                size: a3;
            }

            body {
                min-width: 992px !important;
            }
        }

        figcaption,
        main {
            display: block;
        }

        main {
            overflow: hidden;
        }

        .bg-yellow {
            background-color: #ffd600 !important;
        }






        .icon {
            width: 5rem;
            height: 5rem;
        }

        .icon i {
            font-size: 3.25rem;
        }

        .icon-shape {
            display: inline-flex;
            padding: 12px;
            text-align: center;
            border-radius: 50%;
            align-items: center;
            justify-content: center;
        }
    </style>
    {{-- End Style --}}
    <div class="container">
        <div class="" style="margin-left:17%;">
            {{-- <img class="card-image-top" width="100%" height="auto;" src="{{asset('frontside/app_advertisement.jpg')}}" alt=""> --}}
            <div class="container mt-5" style="background-color: rgb(46, 207, 219); border: 2px solid black; ">
                <h2 class="mt-5 text-center">BAIT-UL-MAAL COMPLAIN</h2>
                <h3 class="my-5 text-center">Register Complaint</h3>
        
                <div class="row">
                    
                        <div class="col">
                            @if(Session::has('success'))
                            <p class="alert {{ Session::get('alert-class', 'alert-info') }}">{{ Session::get('success') }}</p>
                            @endif
                        </div>
                    
                    <div class="col-md-12 ">
                        <form class="form-horizontal style-form" action="/serviceprovider/bm-store-complain" method="post" enctype="multipart/form-data"
                            onSubmit="return valid();">
                            @csrf
        
                            
                                <div class="form-row">
                                    <div class="col-md-2">
                                        <label class="form-check-label my-2" for="autoSizingCheck2" style="font-weight: bolder;"> Full Name </label>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" class="form-control my-2" placeholder="Enter Full Name"
                                            value="" name="name">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-check-label my-2" for="autoSizingCheck2" style="font-weight: bolder;"> Cnic </label>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" class="form-control my-2" placeholder="Enter CNIC" value=""
                                             name="cnic">
                                    </div>
                                </div>
        
                                <div class="form-row">
                                    <div class="col-md-2">
                                        <label class="form-check-label my-2" for="autoSizingCheck2" style="font-weight: bolder;"> District </label>
                                    </div>
                                    <div class="col-md-4">
                                        
                                        <select class="custom-select my-2" name="district" required>
                                            <option selected>Select District</option>
                                            @foreach ($district as $item)
                                                <option value="{{ $item->id }}">{{ $item->dname }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-check-label my-2" for="autoSizingCheck2" style="font-weight: bolder;"> Contact Number </label>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" class="form-control my-2" placeholder="Enter Contact Number"  value="" name="phoneno">
                                    </div>
                                </div>
                                <?php
                                $date = date('Y-m-d');
                                ?>
                                <input type="hidden" name="reg_date" value="{{$date}}">
                                <div class="form-row">
                                    <div class="col-md-2">
                                        <label class="form-check-label my-2" for="autoSizingCheck2" style="font-weight: bolder;"> Complaint Type </label>
                                    </div>
                                    <div class="col-md-4">
                                        <select class="custom-select my-2" name="complaint_type" required>
                                            <option selected>Select One Option</option>
                                            <option value="Complaint"> Complaint</option>
                                            <option value="General Query">General Query</option>
                                            <option value="Advice / Suggestion">Advice / Suggestion</option>
                                        </select>
                                    </div>
        
                                    <div class="col-md-2">
                                        <label class="form-check-label my-2" for="autoSizingCheck2" style="font-weight: bolder;"> Category </label>
                                    </div>
                                    <div class="col-md-4">
                                        <select class="custom-select my-2" id="category" name="category" required>
                                            <option selected>Select Category</option>
                                        </select>
                                    </div>
                                </div>
                                <input type="hidden" name="system" value="2">
                                <input type="hidden" name="source" value="7">
                                <div class="form-row">
                                    
                                </div>
        
                                <div class="form-row">
                                    <div class="col-md-2">
                                        <label class="form-check-label my-2" for="autoSizingCheck2" style="font-weight: bolder;"> Sub Category </label>
                                    </div>
                                    <div class="col-md-4">
                                        <select class="custom-select my-2" id="board" name="subcategory" required>
                                            <option selected>Select SubCategory</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-check-label my-2" for="autoSizingCheck2" style="font-weight: bolder;"> Complaint Details </label>
                                    </div>
                                    <div class="col-md-4">
                                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="2" name="complaint_details" required></textarea>
                                    </div>
                                </div>
                            <div class="form-row mt-3">
                                <div class="col-md-2 text-center">
                                    @include('serviceprovider.audio')
                                </div>
                                <div class="col-md-4 text-center" style="margin-top:10px;">
                                    @include('serviceprovider.cam')
                                </div>
                                <div class="col-md-2 text-center" style="margin-top:10px;">
                                    @include('serviceprovider.uploadfile')
                                </div>
                                <div class="col-md-2 text-center" style="margin-top:10px;">
                                    @include('serviceprovider.video')
                                </div>
                            </div>
                            <div class="form-group">
                                    <button type="submit" name="login_form_submit" class="btn btn-success"
                                        style="background-color: #238141; color:#fff; margin-left: auto; margin-right: auto;">
                                        Submit
                                    </button>
                            </div>
        
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
    </div>
@endsection
@section('script')
    <script type="text/javascript" src="https://code.jquery.com/jquery-1.8.2.js"></script>
    <script>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

<script>
    $(document).ready(function() {
        
            var system_id = 7;
           
            $("#category").html('');
            $.ajax({
                url: "https://complaint-swbm-mis.punjab.gov.pk/api/bmcategory",
                type: "GET",
                data: {
                    system_id: system_id,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(result) {
                    console.log(result.category);
                    $('#category').html('<option value="">Select Category</option>');
                    $.each(result.category, function(key, value) {
                        $("#category").append('<option value="' + value.id + '">' +
                            value.name + '</option>');
                    });
                }
            });
        });

        $('#category').on('change', function() {
            var category_id = this.value;
            console.log(category_id);
            // console.log('Bilal');
            $("#board").html('');
            $.ajax({
                url: "https://complaint-swbm-mis.punjab.gov.pk/api/bmsubcategory",
                type: "GET",
                data: {
                    category_id: category_id,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(result) {
                    console.log(result.subcategory);
                    $('#board').html('<option value="">Select Sub Category</option>');
                    $.each(result.subcategory, function(key, value) {
                        $("#board").append('<option value="' + value.id + '">' +
                            value.name + '</option>');
                    });
                }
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
