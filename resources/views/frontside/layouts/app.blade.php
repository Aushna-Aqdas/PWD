<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="author" content="">
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <title>Social Welfare Department</title>
    <link rel="shortcut icon" href="{{ asset('images/Logo png-01.png')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"> --}}
    <link rel="stylesheet" href="{{asset('css/Bootstrap.min.css')}}">
    <style>
        .bg-red, .bg-yellow, .bg-aqua, .bg-blue, .bg-light-blue, .bg-green, .bg-navy, .bg-teal, .bg-olive, .bg-lime, .bg-orange, .bg-fuchsia, .bg-purple, .bg-maroon, .bg-black, .bg-red-active, .bg-yellow-active, .bg-aqua-active, .bg-blue-active, .bg-light-blue-active, .bg-green-active, .bg-navy-active, .bg-teal-active, .bg-olive-active, .bg-lime-active, .bg-orange-active, .bg-fuchsia-active, .bg-purple-active, .bg-maroon-active, .bg-black-active, .callout.callout-danger, .callout.callout-warning, .callout.callout-info, .callout.callout-success, .alert-success, .alert-danger, .alert-error, .alert-warning, .alert-info, .label-danger, .label-info, .label-warning, .label-primary, .label-success, .modal-primary .modal-body, .modal-primary .modal-header, .modal-primary .modal-footer, .modal-warning .modal-body, .modal-warning .modal-header, .modal-warning .modal-footer, .modal-info .modal-body, .modal-info .modal-header, .modal-info .modal-footer, .modal-success .modal-body, .modal-success .modal-header, .modal-success .modal-footer, .modal-danger .modal-body, .modal-danger .modal-header, .modal-danger .modal-footer {
            color: #fff !important
        }

        .bg-gray {
            color: #000;
            background-color: #d2d6de !important
        }
        .bg-gray-light {
            background-color: #f7f7f7
        }
        .bg-black {
            background-color: #111 !important
        }
        .bg-red, .callout.callout-danger, .alert-danger, .alert-error, .label-danger, .modal-danger .modal-body {
            background-color: #dd4b39 !important
        }
        .bg-yellow, .callout.callout-warning, .alert-warning, .label-warning, .modal-warning .modal-body {
            background-color: #f39c12 !important
        }
        .bg-aqua, .callout.callout-info, .alert-info, .label-info, .modal-info .modal-body {
            background-color: #00c0ef !important
        }
        .bg-blue {
            background-color: #0073b7 !important
        }
        .bg-light-blue, .label-primary, .modal-primary .modal-body {
            background-color: #3c8dbc !important
        }
        .bg-green, .callout.callout-success, .alert-success, .label-success, .modal-success .modal-body {
            background-color: #009a71 !important
        }
        .bg-navy {
            background-color: #001f3f !important
        }
        .bg-teal {
            background-color: #39cccc !important
        }
        .bg-olive {
            background-color: #3d9970 !important
        }
        .bg-lime {
            background-color: #01ff70 !important
        }
        .bg-orange {
            background-color: #ff851b !important
        }
        .bg-fuchsia {
            background-color: #f012be !important
        }
        .bg-purple {
            background-color: #605ca8 !important
        }
        .bg-maroon {
            background-color: #d81b60 !important
        }
        .bg-gray-active {
            color: #000;
            background-color: #b5bbc8 !important
        }
        .bg-black-active {
            background-color: #000 !important
        }
        .bg-red-active, .modal-danger .modal-header, .modal-danger .modal-footer {
            background-color: #d33724 !important
        }
        .bg-yellow-active, .modal-warning .modal-header, .modal-warning .modal-footer {
            background-color: #db8b0b !important
        }
        .bg-aqua-active, .modal-info .modal-header, .modal-info .modal-footer {
            background-color: #00a7d0 !important
        }
        .bg-blue-active {
            background-color: #005384 !important
        }
        .bg-light-blue-active, .modal-primary .modal-header, .modal-primary .modal-footer {
            background-color: #357ca5 !important
        }
        .bg-green-active, .modal-success .modal-header, .modal-success .modal-footer {
            background-color: #009A71 !important
        }
        .bg-navy-active {
            background-color: #001a35 !important
        }
        .bg-teal-active {
            background-color: #30bbbb !important
        }
        .bg-olive-active {
            background-color: #368763 !important
        }
        .bg-lime-active {
            background-color: #00e765 !important
        }
        .bg-orange-active {
            background-color: #ff7701 !important
        }
        .bg-fuchsia-active {
            background-color: #db0ead !important
        }
        .bg-purple-active {
            background-color: #555299 !important
        }
        .bg-maroon-active {
            background-color: #ca195a !important
        }
        .login-box-body, .register-box-body {
            background: #efe;
            padding: 20px;
            border-top: 0;
            color: #666;
        }
        .login-logo, .register-logo {
            font-size: 35px;
            text-align: center;
            margin-bottom: 25px;
            font-weight: 300;
        }
        .login-box-msg, .register-box-msg {
            margin: 0;
            text-align: center;
            padding: 0 20px 20px 20px;
        }
        .pagination>li>a, .pagination>li>span {
            color: #009a71;
        }
        .pagination>.active>a, .pagination>.active>a:focus, .pagination>.active>a:hover, .pagination>.active>span, .pagination>.active>span:focus, .pagination>.active>span:hover{
            background-color: #009a71;
            border-color: #009a71;

        }
        .copy-right {
                padding: 0px;
        }
        .copy-right .col-md-6.text-left {
                margin-top: 10px;
        }
        .copyright{
            background: #fff;
            padding: 12px 15px 12px 15px;
            margin-top: 80px;
        }
        .copyright p{
            font-size: 14px;
            color: #000;
            margin: 0;
            font-weight: 400;
        }
        .footer .right-img{
            position: absolute;
            right: 0;
            bottom: 0;
        }
        .footer-logo-text{
            font-size: 14px;
            color: #fff;
            margin: 0;
            font-weight: 400;
        }
        @media(max-width:991px){
            .footer .right-img {
                background: #fff;
                text-align: center;
                position: relative;
            }
            .footer .right-img a{
                display: inline-block;
                position: absolute;
                right: 0;
                top: 0;
            }
            .copyright p{
                text-align: center;
            }
        }
        @media (max-width: 480px){
        .copyright {
                padding: 12px 0px 5px 0px;
            }
            .copyright p {
                font-size: 12px;
                text-align: center;
            }
        }
        .footer-heading {
            color: #009a71;
            text-align: left;
            text-transform: important;
        }
        .footer-ul {
            list-style: none;
            text-align: left;
            padding: 0px;
        }
        .footer-ul li {
            padding: 4px 0px;
            font-size: 16px;
        }
    </style>
    @yield('style')
</head>
<body style="background-color:#8da7fe" class="mb-4">

    <!-- Header Section -->
        <!-- Header Section -->
       
       @php
    $selectedRole = Session::get('selected_role');
    $referer = request()->header('referer'); // Get the referer header
    $allowedIframeDomain = 'swbm-mis.punjab.gov.pk'; // Allowed iframe domain
@endphp

@if(!$referer || !str_contains($referer, $allowedIframeDomain))  
 @include('frontside.layouts.partials.header')
        @include('frontside.layouts.partials.sub-header')
    {{-- Show sidebar only if the request is NOT from iframe --}}
    @if($selectedRole)
        {{-- Session-based role handling --}}
        @if($selectedRole == 'DD')
            @include('frontside.layouts.partials.ddsidebar')
        @elseif(in_array($selectedRole, ['Assessment Board', 'tevta', 'MS DHQ', 'DO Welfare', 'Vocational Trainer']))
            @include('frontside.layouts.partials.absidebar')
        @elseif($selectedRole == 'Directorpcrdp')
            @include('frontside.layouts.partials.sidebar')
        @elseif($selectedRole == 'FocalPerson')
            @include('frontside.layouts.partials.focalPersonSidebar')
        @elseif($selectedRole == 'employers')
            @include('frontside.layouts.partials.employerSidebar')
        @elseif($selectedRole == 'Medical Board')
            @include('frontside.layouts.partials.mbsidebar')
        @elseif($selectedRole == 'thqswo')
            @if(!Request::is('verifier/dashboard'))
                @include('frontside.layouts.partials.thqsidebar')
            @endif
        @elseif($selectedRole == 'serviceprovider')
            @include('frontside.layouts.partials.serviceproviderSidebar')
        @elseif($selectedRole == 'BISP')
            @include('frontside.layouts.partials.bispSidebar')
        @elseif($selectedRole == 'divisionaldirector')
            @include('division.sidebar')
        @elseif($selectedRole == 'campofficer')
            @include('campofficer.sidebar')
        @endif
    @else
        {{-- Fallback to role checking logic if no session role --}}
        @if(auth()->user()->hasrole('DD'))
            @include('frontside.layouts.partials.ddsidebar')
        @elseif(auth()->user()->hasRole('Assessment Board') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('DO Welfare') || auth()->user()->hasRole('Vocational Trainer'))
            @include('frontside.layouts.partials.absidebar')
        @elseif(auth()->user()->hasRole('Directorpcrdp'))
            @include('frontside.layouts.partials.sidebar')
        @elseif(auth()->user()->hasRole('FocalPerson'))
            @include('frontside.layouts.partials.focalPersonSidebar')
        @elseif(auth()->user()->hasRole('employers'))
            @include('frontside.layouts.partials.employerSidebar')
        @elseif(auth()->user()->hasRole('JobQuotaAdmin'))
            @include('frontside.layouts.partials.QoutaAdminSidebar')
        @elseif(auth()->user()->hasRole('Medical Board'))
            @include('frontside.layouts.partials.mbsidebar')
        @elseif(auth()->user()->hasRole('thqswo'))
            @if(!Request::is('verifier/dashboard'))
                @include('frontside.layouts.partials.thqsidebar')
            @endif
        @elseif(auth()->user()->hasRole('serviceprovider'))
            @include('frontside.layouts.partials.serviceproviderSidebar')
        @elseif(auth()->user()->hasRole('BISP'))
            @include('frontside.layouts.partials.bispSidebar')
        @elseif(auth()->user()->hasRole('divisionaldirector'))
            @include('division.sidebar')
        @elseif(auth()->user()->hasRole('campofficer'))
            @include('campofficer.sidebar')
        @endif
    @endif
@endif

    
   
    <!-- Content Area -->
    <div class="d-flex" id="main-content-wrapper-div">
        @yield('content')
    </div>
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    {{-- <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script> --}}
    <script src="{{asset('js/jquery.slim.min.js')}}"></script>
    <script
  src="https://code.jquery.com/jquery-3.4.1.min.js"
  integrity="sha256-CSXorXvZcTkaix6Yvo6HppcZGetbYMGWSFlBw8HfCJo="
  crossorigin="anonymous"></script>
    {{-- <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script> --}}
    {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script> --}}
    <script src="{{asset('js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('js/popper.min.js')}}"></script>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/css/datepicker.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/js/bootstrap-datepicker.min.js"></script>

    
    @yield('script')
    
        <script>
            $(document).ready(function() {
            $('#aprovince').on('change', function() {
            var province_id = this.value;
            $("#adistrict").html('');
            $.ajax({
            url:"{{url('get-bdistricts-by-province')}}",
            type: "POST",
            data: {
            province_id: province_id,
            _token: '{{csrf_token()}}'
            },
            dataType : 'json',
            success: function(result){
            $('#adistrict').html('<option value="">Select District</option>');
            $.each(result.bdistricts,function(key,value){
            $("#adistrict").append('<option value="'+value.id+'">'+value.name+'</option>');
            });
            $('#aboard').html('<option value="">Select District First</option>');
            $('#adate').html('<option value="">Select board First</option>');
            }
            });
            });
            $('#adistrict').on('change', function() {
            var bdistrict_id = this.value;
            $("#aboard").html('');
            $.ajax({
            url:"{{url('get-mboards-by-bdistrict')}}",
            type: "POST",
            data: {
            bdistrict_id: bdistrict_id,
            _token: '{{csrf_token()}}'
            },
            dataType : 'json',
            success: function(result){
            $('#aboard').html('<option value="">Select Medical Board</option>');
            $.each(result.mboards,function(key,value){
            $("#aboard").append('<option value="'+value.id+'">'+value.name+'</option>');
            });
            }
            });
            });
            
            
            $('#aboard').on('change', function() {
            var mboard_id = this.value;
            $("#adate").html('');
            $.ajax({
            url:"{{url('get-adates-by-aboard')}}",
            type: "POST",
            data: {
            mboard_id: mboard_id,
            _token: '{{csrf_token()}}'
            },
            dataType : 'json',
            success: function(result){
             $('#adate').html('<option value="">Select date</option>');
            $.each(result.adates,function(key,value){
            $("#adate").append('<option value="'+value.name+'">'+value.requestfor+'</option>');
            });
            }
            });
            });
            $('#datepicker').on('change', function() {
            
            var date = $(this).val();
            console.log(document.getElementById('aboard').value);
            var mboard_id = document.getElementById('aboard').value;
            $("#boarddate").html('');
            $.ajax({
            url:"{{url('get-boarddate-by-date')}}",
            type: "POST",
            data: {
            date: date,
            mboard_id:mboard_id,
            _token: '{{csrf_token()}}'
            },
            dataType : 'json',
            success: function(result){
             $('#boarddate').html('<option value="">Select date</option>');
             let x = 1;
          
            $.each(result,function(key,value){
              
          
          $("#boarddate").append('<option value="'+value.boarddate+'">'+value.name+ "-" +value.year+  "-Board-"  +x+ '</option>');
             
           x++;
            });
            }
            });
            });
            });
            </script>
      <script>
        $("#datepicker").datepicker( {
          format: "yyyy-mm",
          startView: "months", 
          minViewMode: "months"
        });
        </script>

         <!-- Google tag (gtag.js) -->
     {{-- <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
     <script>
       window.dataLayer = window.dataLayer || [];
       function gtag(){dataLayer.push(arguments);}
       gtag('js', new Date());
       gtag('config', 'G-MEJMNHHFKH');
     </script> --}}
</body>
</html>

