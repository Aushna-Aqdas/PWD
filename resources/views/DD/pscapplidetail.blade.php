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
    <title>Deputy Director</title>
     <link rel="stylesheet" href="https://unpkg.com/leaflet@1.8.0/dist/leaflet.css"
   integrity="sha512-hoalWLoI8r4UszCkZ5kL8vayOGVae1oxXe/2A4AO6J9+580uKHDO3JdHb7NzwwzK5xr/Fs0W40kiNHxM9vyTtQ=="
   crossorigin=""/>
    <!-- Make sure you put this AFTER Leaflet's CSS -->
 <script src="https://unpkg.com/leaflet@1.8.0/dist/leaflet.js"
   integrity="sha512-BB3hKbKWOc9Ez/TAwyWxNXeoV9c1v6FIeYiBieIWkpLjauysF18NzgR1MBNBXf8/KABdlkX68nAhlwcDFLGPCQ=="
   crossorigin=""></script>
    <link
      rel="stylesheet"
      href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
      integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T"
      crossorigin="anonymous"
    />
    <script
      src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
      integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
      integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
      integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM"
      crossorigin="anonymous"
    ></script>

     <!-- Google tag (gtag.js) -->
     <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
     <script>
       window.dataLayer = window.dataLayer || [];
       function gtag(){dataLayer.push(arguments);}
       gtag('js', new Date());
       gtag('config', 'G-MEJMNHHFKH');
     </script>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" >

    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.3/css/font-awesome.min.css" rel="stylesheet">

        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap.min.css">


        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>


    <style>
      #map { height:180px;


  /* width:50%; */
  }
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


.cardimages {
                margin-top: 20px;
                height: 80px;
                width: 80px;
            }

            .colstyle {
                text-align: center;
                padding: 10px;
            }

            .card-body label {
                font-weight: bold;
            }

            .card-body .form-control {
                display: inline-block;
                /* width: auto; */
                margin-left: 10px;
                border: none;
                border-bottom: 1px solid black;
                border-radius: 0;
            }

            .card-body .form-control-inline {
                display: inline-block;
                /* width: auto; */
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

            .card-body {
                padding: 0.10rem;
            }

            h5 {
                background-color:#0e3e65;
                color: white;
                padding: 10px;
                width: max-content;
                border-radius: 5px;
            }

    </style>
  </head>
  <body>


  <div class="container mt-4" >
<div class="card mb-4">
    <div class= "card-body">

       <!------------->
            <div class="row">
        <div class="col-lg-12 margin-tb">

            <div class="pull-right">
                <a class="btn btn-primary" href="{{ url()->previous() }}"> Back</a>

            </div>
        </div>
    </div>
      <!------------->
      <form action="/updatecmpddverify/{{$id}}" method="POST" enctype="multipart/form-data">
      @csrf



      @foreach ($accounts as $acc )


    <div class="row">
           <!------------->
                   @foreach ($pwd as $d)
                       <div class="container mt-3 col-md-9">
                           <h2 class="text-center font-bold font-up danger-text">{{$d->bride_name}}</h2>
                           <div>
                               <h5>Bride Information:</h5>
                           </div>
                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Profile Image: </label>
                               </div>
                               <div class="col-md-3">
                                   <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->bride_profile) }}" alt="Image {{ $d->bride_profile }}"
                                       style="max-width:100px;" />
                               </div>

                               <div class="col-md-3">
                                   <label>Full Name:</label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly dtype="text" class="form-control form-control-inline" value="{{ $d->bride_name }}">

                               </div>
                           </div>

                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>CNIC: </label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $acc->cnic }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Date of Birth : </label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $d->bridedob }}">

                               </div>
                           </div>

                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Age: </label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $d->bage }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Qualification : </label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $d->bqualification }}">

                               </div>
                           </div>
                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Orphan/Destitute/Disable: </label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $d->selectone }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Place of Birth : </label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $d->place }}">

                               </div>
                           </div>
                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Nationality: </label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $d->nationality }}">
                               </div>
                           </div>
                           <div>
                               <h5>Bride Parents Information:</h5>
                           </div>

                           @if($d->guardian_type == 'Father')
                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Father Name: </label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $d->bride_father_name }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Father CNIC : </label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $d->bride_father_cnic }}">

                               </div>
                           </div>
                           @endif

                           @if($d->guardian_type == 'Mother')


                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Mother Name : </label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $d->bride_mother_name }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Mother CNIC : </label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $d->bride_mother_cnic }}">

                               </div>
                           </div>
                           @endif

                           @if($d->guardian_type == 'Guardian')

                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Guardian Name : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" readonly
                                       value="{{ $d->bride_guardian_name }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Guardian CNIC : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" readonly
                                       value="{{ $d->bride_guardian_cnic }}">

                               </div>
                           </div>

                           @endif

                           <div class="row card-body">

                            @if($d->guardian_type == 'Guardian')

                               <div class="col-md-3">
                                   <label>Guardian Relation : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" readonly class="form-control form-control-inline" value="{{ $d->brelation }}">
                               </div>
@endif

                               <div class="col-md-3">
                                   <label>Contact No : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="number" readonly class="form-control form-control-inline" value="{{ $acc->phoneno }}">

                               </div>
                           </div>
                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Source of Income : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" readonly class="form-control form-control-inline" value="{{ $d->bsource }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Monthly Income : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" readonly class="form-control form-control-inline" value="{{ $d->bincome }}">

                               </div>
                           </div>
                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Permanent Address : </label>
                               </div>
                               <div class="col-md-9">
                                   <input type="text" readonly class="form-control form-control-inline" value="{{ $d->bpaddress }}">
                               </div>
                            </div>

                            <div class="row card-body">

                               <div class="col-md-3">
                                   <label>Residential Address : </label>
                               </div>
                               <div class="col-md-9">
                                   <input type="text" readonly class="form-control form-control-inline" value="{{ $acc->address }}">

                               </div>
                           </div>
                           <h5>Groom Information : </h5>

                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Profile Image : </label>
                               </div>
                               <div class="col-md-3">
                                   <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->groom_profile) }}" alt="Image {{ $d->groom_profile }}"
                                       style="max-width:100px;" />
                               </div>

                               <div class="col-md-3">
                                   <label>Full Name : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" readonly class="form-control form-control-inline" value="{{ $d->groom_name }}">
                               </div>
                           </div>
                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>CNIC : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" readonly class="form-control form-control-inline" value="{{ $d->groom_cnic }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Date of Birth : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" readonly class="form-control form-control-inline" value="{{ $d->groomdob }}">
                               </div>
                           </div>
                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Age : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" readonly class="form-control form-control-inline" value="{{ $d->gage }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Qualification : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" readonly class="form-control form-control-inline" value="{{ $d->gqualification }}">
                               </div>
                           </div>
                           <h5>Groom Parents Information : </h5>

                           @if($d->groom_guardian_type == 'Father')


                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Father Name : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" readonly
                                       value="{{ $d->groom_father_name }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Father CNIC : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" readonly
                                       value="{{ $d->groom_father_cnic }}">
                               </div>
                           </div>
                           @endif

                           @if($d->groom_guardian_type == 'Mother')

                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Mother Name : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" readonly
                                       value="{{ $d->groom_mother_name }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Mother CNIC : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" readonly
                                       value="{{ $d->groom_mother_cnic }}">
                               </div>
                           </div>
                           @endif

                           @if($d->groom_guardian_type == 'Guardian')

                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Guardian Name : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" readonly
                                       value="{{ $d->groom_guardian_name }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Guardian CNIC : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" readonly
                                       value="{{ $d->groom_guardian_cnic }}">
                               </div>
                           </div>
@endif



                           <div class="row card-body">

                            @if($d->groom_guardian_type == 'Guardian')

                               <div class="col-md-3">
                                   <label>Guardian Relation : </label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $d->grelation }}">
                               </div>

                               @endif

                               <div class="col-md-3">
                                   <label>Contact No : </label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $d->gcontact }}">
                               </div>
                           </div>
                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Source of Income : </label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $d->gsource }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Monthly Income : </label>
                               </div>
                               <div class="col-md-3">
                                   <input  readonly type="text" class="form-control form-control-inline" value="{{ $d->gincome }}">
                               </div>
                           </div>
                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Permanent Address : </label>
                               </div>
                               <div class="col-md-9">
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $d->gpaddress }}">
                               </div>
                            </div>

                            <div class="row card-body">

                               <div class="col-md-3">
                                   <label>Residential Address : </label>
                               </div>
                               <div class="col-md-9">
                                   <input readonly type="text" class="form-control form-control-inline" value="{{ $d->graddress }}">
                               </div>
                           </div>

                           <h5>Attachments : </h5>
                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Bride CNIC : </label>
                               </div>
                               <div class="col-md-3">
                                   <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->bridecnic) }}" alt="Image {{ $d->bridecnic }}"
                                       style="max-width:100px;" />
                               </div>


                               <div class="col-md-3">
                                   <label>Bride CNIC Back: </label>
                               </div>
                               <div class="col-md-3">
                                   <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->bridecnicback) }}" alt="Image {{ $d->bridecnicback }}"
                                       style="max-width:100px;" />
                               </div>

                           </div>

                           @if($d->guardian_type == 'Father')

                           <div class="row card-body">
                            <div class="col-md-3">
                                <label>Bride Father CNIC : </label>
                            </div>
                            <div class="col-md-3">
                                <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->bridefathercnic) }}" alt="Image {{ $d->bridefathercnic }}"
                                    style="max-width:100px;" />
                            </div>


                            <div class="col-md-3">
                                <label>Bride Father's CNIC Back : </label>
                            </div>
                            <div class="col-md-3">
                                <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->bridefathercnicback) }}" alt="Image {{ $d->bridefathercnicback }}"
                                    style="max-width:100px;" />
                            </div>

                        </div>
                        @endif

                        @if($d->guardian_type == 'Mother')

                        <div class="row card-body">
                            <div class="col-md-3">
                                <label>Bride Mother CNIC : </label>
                            </div>
                            <div class="col-md-3">
                                <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->bridemothercnic) }}" alt="Image {{ $d->bridemothercnic }}"
                                    style="max-width:100px;" />
                            </div>


                            <div class="col-md-3">
                                <label>Bride Mother's CNIC Back : </label>
                            </div>
                            <div class="col-md-3">
                                <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->bridemothercnicback) }}" alt="Image {{ $d->bridemothercnicback }}"
                                    style="max-width:100px;" />
                            </div>

                        </div>
@endif

@if($d->guardian_type == 'Guardian')

<div class="row card-body">
    <div class="col-md-3">
        <label>Bride Guardian CNIC : </label>
    </div>
    <div class="col-md-3">
        <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->brideguardiancnic) }}" alt="Image {{ $d->brideguardiancnic }}"
            style="max-width:100px;" />
    </div>


    <div class="col-md-3">
        <label>Bride Guardian CNIC Back : </label>
    </div>
    <div class="col-md-3">
        <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->brideguardiancnicback) }}" alt="Image {{ $d->brideguardiancnicback }}"
            style="max-width:100px;" />
    </div>

</div>
@endif


                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Groom CNIC : </label>
                               </div>
                               <div class="col-md-3">
                                   <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->groomcnic) }}" alt="Image {{ $d->groomcnic }}"
                                       style="max-width:100px;" />
                               </div>

                               <div class="col-md-3">
                                   <label>Groom CNIC Back : </label>
                               </div>
                               <div class="col-md-3">
                                   <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->groomcnicback) }}" alt="Image {{ $d->groomcnicback }}"
                                       style="max-width:100px;" />
                               </div>
                           </div>

                           @if($d->groom_guardian_type == 'Father')

                           <div class="row card-body">
                            <div class="col-md-3">
                                <label>Groom Father CNIC : </label>
                            </div>
                            <div class="col-md-3">
                                <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->groomfathercnic) }}" alt="Image {{ $d->groomfathercnic }}"
                                    style="max-width:100px;" />
                            </div>


                            <div class="col-md-3">
                                <label>Groom Father's CNIC Back : </label>
                            </div>
                            <div class="col-md-3">
                                <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->groomfathercnicback) }}" alt="Image {{ $d->groomfathercnicback }}"
                                    style="max-width:100px;" />
                            </div>

                        </div>
                        @endif

                        @if($d->groom_guardian_type == 'Mother')

                        <div class="row card-body">
                            <div class="col-md-3">
                                <label>Groom Mother CNIC : </label>
                            </div>
                            <div class="col-md-3">
                                <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->groommothercnic) }}" alt="Image {{ $d->groommothercnic }}"
                                    style="max-width:100px;" />
                            </div>


                            <div class="col-md-3">
                                <label>Groom Mother's CNIC Back : </label>
                            </div>
                            <div class="col-md-3">
                                <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->groommothercnicback) }}" alt="Image {{ $d->groommothercnicback }}"
                                    style="max-width:100px;" />
                            </div>

                        </div>
@endif

@if($d->groom_guardian_type == 'Guardian')

<div class="row card-body">
    <div class="col-md-3">
        <label>Groom Guardian CNIC : </label>
    </div>
    <div class="col-md-3">
        <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->groomguardiancnic) }}" alt="Image {{ $d->groomguardiancnic }}"
            style="max-width:100px;" />
    </div>


    <div class="col-md-3">
        <label>Groom Guardian CNIC Back : </label>
    </div>
    <div class="col-md-3">
        <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->groomguardiancnicback) }}" alt="Image {{ $d->groomguardiancnicback }}"
            style="max-width:100px;" />
    </div>

</div>
@endif


@if ($d->disable != null)

                           <div class="row card-body">

                               <div class="col-md-3">
                                   <label>Disability Certificate : </label>
                               </div>
                               <div class="col-md-3">
                                       <span>
                                           <img src="{{ asset('https://cmp.punjab.gov.pk/pics/' . $d->disable) }}" alt="Image {{ $d->disable }}"
                                               style="max-width:100px;" />
                                       </span>
                               </div>
                           </div>

                           @endif



                        </div>



                           {{-- verification Data --}}

                           @foreach ($tvc as $tv )


                           <div class="container mt-3 col-md-9">
                            <h2 class="text-center font-bold font-up danger-text">Tehsil Verification Data</h2>
                            <div>
                                <h5>Bride Information:</h5>
                            </div>
                            <div class="row card-body">
                                <div class="col-md-3">
                                    <label>Bride Age: </label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly dtype="text" class="form-control form-control-inline" value="{{ $tv->religion }}">
                                </div>

                                <div class="col-md-3">
                                    <label>Religion:</label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly dtype="text" class="form-control form-control-inline" value="{{ $tv->religion }}">

                                </div>
                            </div>

                            <div class="row card-body">
                                <div class="col-md-3">
                                    <label>Phone Number: </label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly type="text" class="form-control form-control-inline" value="{{ $tv->phonenumber }}">
                                </div>

                                <div class="col-md-3">
                                    <label>Address : </label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly type="text" class="form-control form-control-inline" value="{{ $tv->address }}">

                                </div>
                            </div>

                            <div class="row card-body">
                                <div class="col-md-3">
                                    <label>Engaged: </label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly type="text" class="form-control form-control-inline" value="{{ $tv->engaged }}">
                                </div>

                                <div class="col-md-3">
                                    <label>Nikkah : </label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly type="text" class="form-control form-control-inline" value="{{ $tv->nikkah }}">

                                </div>
                            </div>

                            <div>
                                <h5>Bride Attachments:</h5>
                            </div>
                            <div class="row card-body">
                                <div class="col-md-3">
                                    <label>Bride Profile Image: </label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly type="text" class="form-control form-control-inline" value="{{ $tv->bride_profile }}">
                                </div>
                            </div>
                            <div class="row card-body">

                                <div class="col-md-3">
                                    <label>Bride CNIC : </label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly type="text" class="form-control form-control-inline" value="{{ $tv->bridecnic }}">

                                </div>

                                <div class="col-md-3">
                                    <label>Bride CNIC Back : </label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly type="text" class="form-control form-control-inline" value="{{ $tv->bridecnicback }}">
                                </div>
                            </div>

                            @if($d->guardian_type == 'Father')

                            <div class="row card-body">

                                <div class="col-md-3">
                                    <label>Father CNIC Front: </label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly type="text" class="form-control form-control-inline" value="{{ $tv->bridemothercnic }}">

                                </div>

                                <div class="col-md-3">
                                    <label>Father CNIC Back: </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control form-control-inline" readonly
                                        value="{{ $tv->bridemothercnicback}}">
                                </div>
                            </div>

                            @endif


                            @if($d->guardian_type == 'Mother')


                            <div class="row card-body">

                                <div class="col-md-3">
                                    <label>Mother CNIC Front: </label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly type="text" class="form-control form-control-inline" value="{{ $tv->bridemothercnic }}">

                                </div>

                                <div class="col-md-3">
                                    <label>Mother CNIC Back: </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control form-control-inline" readonly
                                        value="{{ $tv->bridemothercnicback}}">
                                </div>
                            </div>

                            @endif

                            @if($d->guardian_type == 'Guardian')

                            <div class="row card-body">

                                <div class="col-md-3">
                                    <label>Guardian CNIC Front: </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control form-control-inline" readonly
                                        value="{{ $tv->brideguardiancnic }}">

                                </div>

                                <div class="col-md-3">
                                    <label>Guardian CNIC Back: </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" readonly class="form-control form-control-inline" value="{{ $tv->brideguardiancnicback }}">
                                </div>

                            </div>
                            @endif

                            <h5>Groom Attachments : </h5>

                            <div class="row card-body">
                                <div class="col-md-3">
                                    <label>Groom Profile Image : </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" readonly class="form-control form-control-inline" value="{{ $tv->groom_profile }}">
                                </div>
                            </div>

                            <div class="row card-body">

                                <div class="col-md-3">
                                    <label>Groom CNIC : </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" readonly class="form-control form-control-inline" value="{{ $tv->groomcnic }}">
                                </div>

                                <div class="col-md-3">
                                    <label>Groom CNIC Back : </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" readonly class="form-control form-control-inline" value="{{ $tv->groomcnicback }}">
                                </div>
                            </div>

                            @if($d->groom_guardian_type == 'Father')

                            <div class="row card-body">

                                <div class="col-md-3">
                                    <label>Groom Father CNIC : </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" readonly class="form-control form-control-inline" value="{{ $tv->groomfathercnic }}">
                                </div>

                                <div class="col-md-3">
                                    <label>Groom Father CNIC Back: </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" readonly class="form-control form-control-inline" value="{{ $tv->groomfathercnicback }}">
                                </div>
                            </div>
                            @endif

                            @if($d->groom_guardian_type == 'Mother')

                            <div class="row card-body">

                                <div class="col-md-3">
                                    <label>Groom Mother CNIC : </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" readonly class="form-control form-control-inline" value="{{ $tv->groommothercnic }}">
                                </div>

                                <div class="col-md-3">
                                    <label>Groom Mother CNIC Back: </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" readonly class="form-control form-control-inline" value="{{ $tv->groommothercnicback }}">
                                </div>
                            </div>
                            @endif

                            @if($d->groom_guardian_type == 'Guardian')

                            <div class="row card-body">

                                <div class="col-md-3">
                                    <label>Groom Guardian CNIC : </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" readonly class="form-control form-control-inline" value="{{ $tv->groomguardiancnic }}">
                                </div>

                                <div class="col-md-3">
                                    <label>Groom Guardian CNIC Back: </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" readonly class="form-control form-control-inline" value="{{ $tv->groomguardiancnicback }}">
                                </div>


                            </div>
                            @endif

                            <h5>House Information : </h5>

                            <div class="row card-body">
                                <div class="col-md-3">
                                    <label>Applicant House : </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control form-control-inline" readonly
                                        value="{{ $tv->applicanthouse }}">
                                </div>

                                <div class="col-md-3">
                                    <label>House Unit : </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control form-control-inline" readonly
                                        value="{{ $tv->house_unit }}">
                                </div>
                            </div>
                            <div class="row card-body">
                                <div class="col-md-3">
                                    <label>House Structure : </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control form-control-inline" readonly
                                        value="{{ $tv->house_structure }}">
                                </div>

                                <div class="col-md-3">
                                    <label>House Rooms : </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control form-control-inline" readonly
                                        value="{{ $tv->house_rooms }}">
                                </div>
                            </div>
                            <div class="row card-body">
                                <div class="col-md-3">
                                    <label>Vehicle : </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control form-control-inline" readonly
                                        value="{{ $tv->vehicle }}">
                                </div>

                            </div>

                            <div class="row card-body">
                                <div class="col-md-3">
                                    <label>Comments : </label>
                                </div>
                                <div class="col-md-9">
                                    <input type="text" class="form-control form-control-inline" readonly
                                        value="{{ $tv->comments }}">
                                </div>
                            </div>

                        </div>

                        @endforeach


                        <div class="container mt-3 col-md-9">
                            <h1 class="text-center font-bold font-up danger-text"><u>Account Data </u></h1>
                            <div>
                                <h5>Account Information:</h5>
                            </div>

                            <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Name: </label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly dtype="text" class="form-control form-control-inline" value="{{ $acc->name }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Date of Birth:</label>
                               </div>
                               <div class="col-md-3">
                                   <input readonly dtype="text" class="form-control form-control-inline" value="{{ $acc->dob }}">

                               </div>
                           </div>

                            <div class="row card-body">
                                <div class="col-md-3">
                                    <label>CNIC: </label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly dtype="text" class="form-control form-control-inline" value="{{ $acc->cnic }}">
                                </div>

                                <div class="col-md-3">
                                    <label>Phone Number:</label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly dtype="text" class="form-control form-control-inline" value="{{ $acc->phoneno }}">

                                </div>
                            </div>

                            <div class="row card-body">
                                <div class="col-md-3">
                                    <label>Mother Maiden Name: </label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly type="text" class="form-control form-control-inline" value="{{ $acc->mother_middle_name }}">
                                </div>

                                <div class="col-md-3">
                                    <label>CNIC Issue Date : </label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly type="text" class="form-control form-control-inline" value="{{ $acc->cnic_issue_date }}">

                                </div>
                            </div>

                            <div class="row card-body">
                                <div class="col-md-3">
                                    <label>CNIC Expiry: </label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly type="text" class="form-control form-control-inline" value="{{ $acc->cnicexpiry }}">
                                </div>

                                <div class="col-md-3">
                                    <label>Father/Husband Name : </label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly type="text" class="form-control form-control-inline" value="{{ $acc->fatherorhusband_name }}">

                                </div>
                            </div>


                            <div class="row card-body">
                                <div class="col-md-3">
                                    <label>Nationality: </label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly type="text" class="form-control form-control-inline" value="{{ $acc->nationality }}">
                                </div>

                                <div class="col-md-3">
                                    <label>Place of Birth : </label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly type="text" class="form-control form-control-inline" value="{{ $acc->placeofbirth }}">

                                </div>
                            </div>
                            <div class="row card-body">
                                <div class="col-md-3">
                                    <label>Address : </label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly type="text" class="form-control form-control-inline" value="{{ $acc->address }}">
                                </div>

                                <div class="col-md-3">
                                    <label>Province: </label>
                                </div>
                                <div class="col-md-3">
                                    <input readonly type="text" class="form-control form-control-inline" value="{{'Punjab'}}">

                                </div>
                            </div>
                            <div class="row card-body">
                                <div class="col-md-3">
                                    <label>Tehsil: </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control form-control-inline" readonly
                                        value="{{ $acc->teh_name}}">
                                </div>

                                <div class="col-md-3">
                                    <label>District: </label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" readonly class="form-control form-control-inline" value="{{ $acc->dname }}">
                                </div>

                            </div>


       @endforeach
                           </div>


                    @foreach ($tvc_committees as $committee)


<div class="container mt-3 col-md-9">

    <h2 class="text-center font-bold font-up danger-text">Tehsil Verification Committee</h2>
    <div>
     <h5>1. Assistant Commissioner :</h5>
 </div>

 <div class="row card-body">
    <div class="col-md-3">
        <label> Attendent:</label>
    </div>
    <div class="col-md-3">
        <input readonly dtype="text" class="form-control form-control-inline" value="{{ $committee->member1 }}">
    </div>

    <div class="col-md-3">
        <label>Name:</label>
    </div>
    <div class="col-md-3">
        <input readonly dtype="text" class="form-control form-control-inline" value="{{ $committee->name1 }}">

    </div>
</div>

 <div class="row card-body">
     <div class="col-md-3">
         <label>CNIC: </label>
     </div>
     <div class="col-md-3">
         <input readonly dtype="text" class="form-control form-control-inline" value="{{ $committee->cnic1 }}">
     </div>

     <div class="col-md-3">
         <label>Phone Number:</label>
     </div>
     <div class="col-md-3">
         <input readonly dtype="text" class="form-control form-control-inline" value="{{ $committee->contact1 }}">

     </div>
 </div>

 <div class="row card-body">
     <div class="col-md-3">
         <label>AC Verify: </label>
     </div>
     <div class="col-md-3">
         <input readonly type="text" class="form-control form-control-inline" value="{{ $committee->ac_verify }}">
     </div>
    </div>

    <div class="row card-body">

     <div class="col-md-3">
         <label>AC Feedback : </label>
     </div>
     <div class="col-md-9">
         <textarea readonly type="text" class="form-control form-control-inline"> {{ $committee->ac_feedback }}</textarea>

     </div>
 </div>

 <div>
    <h5>2. Assistant Director (Local Government):</h5>
</div>

<div class="row card-body">
   <div class="col-md-3">
       <label> Attendent:</label>
   </div>
   <div class="col-md-3">
       <input readonly dtype="text" class="form-control form-control-inline" value="{{ $committee->member2 }}">
   </div>

   <div class="col-md-3">
       <label>Name:</label>
   </div>
   <div class="col-md-3">
       <input readonly dtype="text" class="form-control form-control-inline" value="{{ $committee->name2 }}">

   </div>
</div>

<div class="row card-body">
    <div class="col-md-3">
        <label>CNIC: </label>
    </div>
    <div class="col-md-3">
        <input readonly dtype="text" class="form-control form-control-inline" value="{{ $committee->cnic2 }}">
    </div>

    <div class="col-md-3">
        <label>Phone Number:</label>
    </div>
    <div class="col-md-3">
        <input readonly dtype="text" class="form-control form-control-inline" value="{{ $committee->contact2 }}">

    </div>
</div>

<div class="row card-body">
    <div class="col-md-3">
        <label>AD Verify: </label>
    </div>
    <div class="col-md-3">
        <input readonly type="text" class="form-control form-control-inline" value="{{ $committee->ad_verify }}">
    </div>
</div>

<div class="row card-body">

    <div class="col-md-3">
        <label>AD Feedback : </label>
    </div>
    <div class="col-md-9">

        <textarea readonly type="text" class="form-control form-control-inline"> {{ $committee->ad_feedback }}</textarea>

    </div>
</div>


<div>
    <h5>3. Rep of Special Branch:</h5>
</div>

<div class="row card-body">
   <div class="col-md-3">
       <label> Attendent:</label>
   </div>
   <div class="col-md-3">
       <input readonly dtype="text" class="form-control form-control-inline" value="{{ $committee->member3 }}">
   </div>

   <div class="col-md-3">
       <label>Name:</label>
   </div>
   <div class="col-md-3">
       <input readonly dtype="text" class="form-control form-control-inline" value="{{ $committee->name3 }}">

   </div>
</div>

<div class="row card-body">
    <div class="col-md-3">
        <label>CNIC: </label>
    </div>
    <div class="col-md-3">
        <input readonly dtype="text" class="form-control form-control-inline" value="{{ $committee->cnic3 }}">
    </div>

    <div class="col-md-3">
        <label>Phone Number:</label>
    </div>
    <div class="col-md-3">
        <input readonly dtype="text" class="form-control form-control-inline" value="{{ $committee->contact3 }}">

    </div>
</div>

<div class="row card-body">
    <div class="col-md-3">
        <label>Special Branch Verify: </label>
    </div>
    <div class="col-md-3">
        <input readonly type="text" class="form-control form-control-inline" value="{{ $committee->sb_verify }}">
    </div>
</div>

<div class="row card-body">

    <div class="col-md-3">
        <label>Special Branch Feedback : </label>
    </div>
    <div class="col-md-9">
        <textarea readonly type="text" class="form-control form-control-inline"> {{ $committee->sb_feedback }}</textarea>

    </div>
</div>


<div>
    <h5>4. Assistant Director (Social Welfare):</h5>
</div>

<div class="row card-body">
   <div class="col-md-3">
       <label> Attendent:</label>
   </div>
   <div class="col-md-3">
       <input readonly dtype="text" class="form-control form-control-inline" value="{{ $committee->member4 }}">
   </div>

   <div class="col-md-3">
       <label>Name:</label>
   </div>
   <div class="col-md-3">
       <input readonly dtype="text" class="form-control form-control-inline" value="{{ $committee->name4 }}">

   </div>
</div>

<div class="row card-body">
    <div class="col-md-3">
        <label>CNIC: </label>
    </div>
    <div class="col-md-3">
        <input readonly dtype="text" class="form-control form-control-inline" value="{{ $committee->cnic4 }}">
    </div>

    <div class="col-md-3">
        <label>Phone Number:</label>
    </div>
    <div class="col-md-3">
        <input readonly dtype="text" class="form-control form-control-inline" value="{{ $committee->contact4 }}">

    </div>
</div>

<div class="row card-body">
    <div class="col-md-3">
        <label>AD Social Welfare Verify: </label>
    </div>
    <div class="col-md-3">
        <input readonly type="text" class="form-control form-control-inline" value="{{ $committee->sw_verify }}">
    </div>
</div>

<div class="row card-body">

    <div class="col-md-3">
        <label>AD Social Welfare Feedback : </label>
    </div>
    <div class="col-md-9">

        <textarea readonly type="text" class="form-control form-control-inline"> {{ $committee->sw_feedback }}</textarea>


    </div>
</div>




@endforeach

                    </div>


                    @foreach ($psc_committees as $psc)


                    <div class="container mt-3 col-md-9">

                        <h2 class="text-center font-bold font-up danger-text">Project Steering Committee</h2>
                        <div>
                         <h5>1. Chairperson :</h5>
                     </div>

                     <div class="row card-body">
                        <div class="col-md-3">
                            <label> Attendent:</label>
                        </div>
                        <div class="col-md-3">
                            <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->member1 }}">
                        </div>

                        <div class="col-md-3">
                            <label>Name:</label>
                        </div>
                        <div class="col-md-3">
                            <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->name1 }}">

                        </div>
                    </div>

                     <div class="row card-body">
                         <div class="col-md-3">
                             <label>CNIC: </label>
                         </div>
                         <div class="col-md-3">
                             <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->cnic1 }}">
                         </div>

                         <div class="col-md-3">
                             <label>Phone Number:</label>
                         </div>
                         <div class="col-md-3">
                             <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->contact1 }}">

                         </div>
                     </div>


                     <div>
                        <h5>2. Mr. Zeeshan Malik, Political Advisor to Chief Minister:</h5>
                    </div>

                    <div class="row card-body">
                       <div class="col-md-3">
                           <label> Attendent:</label>
                       </div>
                       <div class="col-md-3">
                           <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->member2 }}">
                       </div>

                       <div class="col-md-3">
                           <label>Name:</label>
                       </div>
                       <div class="col-md-3">
                           <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->name2 }}">

                       </div>
                    </div>

                    <div class="row card-body">
                        <div class="col-md-3">
                            <label>CNIC: </label>
                        </div>
                        <div class="col-md-3">
                            <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->cnic2 }}">
                        </div>

                        <div class="col-md-3">
                            <label>Phone Number:</label>
                        </div>
                        <div class="col-md-3">
                            <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->contact2 }}">

                        </div>
                    </div>



                    <div>
                        <h5>3. Secretary, Women Development Department:</h5>
                    </div>

                    <div class="row card-body">
                       <div class="col-md-3">
                           <label> Attendent:</label>
                       </div>
                       <div class="col-md-3">
                           <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->member3 }}">
                       </div>

                       <div class="col-md-3">
                           <label>Name:</label>
                       </div>
                       <div class="col-md-3">
                           <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->name3 }}">

                       </div>
                    </div>

                    <div class="row card-body">
                        <div class="col-md-3">
                            <label>CNIC: </label>
                        </div>
                        <div class="col-md-3">
                            <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->cnic3 }}">
                        </div>

                        <div class="col-md-3">
                            <label>Phone Number:</label>
                        </div>
                        <div class="col-md-3">
                            <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->contact3 }}">

                        </div>
                    </div>


                    <div>
                        <h5>4. Secretary, SW&BM Department:</h5>
                    </div>

                    <div class="row card-body">
                       <div class="col-md-3">
                           <label> Attendent:</label>
                       </div>
                       <div class="col-md-3">
                           <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->member4 }}">
                       </div>

                       <div class="col-md-3">
                           <label>Name:</label>
                       </div>
                       <div class="col-md-3">
                           <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->name4 }}">

                       </div>
                    </div>

                    <div class="row card-body">
                        <div class="col-md-3">
                            <label>CNIC: </label>
                        </div>
                        <div class="col-md-3">
                            <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->cnic4 }}">
                        </div>

                        <div class="col-md-3">
                            <label>Phone Number:</label>
                        </div>
                        <div class="col-md-3">
                            <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->contact4 }}">

                        </div>
                    </div>


                    <div>
                        <h5>5. Secretary, Finance Department  :</h5>
                    </div>

                    <div class="row card-body">
                       <div class="col-md-3">
                           <label> Attendent:</label>
                       </div>
                       <div class="col-md-3">
                           <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->member5 }}">
                       </div>

                       <div class="col-md-3">
                           <label>Name:</label>
                       </div>
                       <div class="col-md-3">
                           <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->name5 }}">

                       </div>
                    </div>

                    <div class="row card-body">
                        <div class="col-md-3">
                            <label>CNIC: </label>
                        </div>
                        <div class="col-md-3">
                            <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->cnic5 }}">
                        </div>

                        <div class="col-md-3">
                            <label>Phone Number:</label>
                        </div>
                        <div class="col-md-3">
                            <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->contact5 }}">

                        </div>
                    </div>


                    <div>
                       <h5>6. Chief Executive Officer, PSPA</h5>
                    </div>

                    <div class="row card-body">
                      <div class="col-md-3">
                          <label> Attendent:</label>
                      </div>
                      <div class="col-md-3">
                          <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->member6 }}">
                      </div>

                      <div class="col-md-3">
                          <label>Name:</label>
                      </div>
                      <div class="col-md-3">
                          <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->name6 }}">

                      </div>
                    </div>

                    <div class="row card-body">
                       <div class="col-md-3">
                           <label>CNIC: </label>
                       </div>
                       <div class="col-md-3">
                           <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->cnic6 }}">
                       </div>

                       <div class="col-md-3">
                           <label>Phone Number:</label>
                       </div>
                       <div class="col-md-3">
                           <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->contact6 }}">

                       </div>
                    </div>

                    <div>
                        <h5>7. Respective Divisional Commissioner/ Deputy Commissioner :</h5>
                     </div>

                     <div class="row card-body">
                       <div class="col-md-3">
                           <label> Attendent:</label>
                       </div>
                       <div class="col-md-3">
                           <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->member7 }}">
                       </div>

                       <div class="col-md-3">
                           <label>Name:</label>
                       </div>
                       <div class="col-md-3">
                           <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->name7 }}">

                       </div>
                     </div>

                     <div class="row card-body">
                        <div class="col-md-3">
                            <label>CNIC: </label>
                        </div>
                        <div class="col-md-3">
                            <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->cnic7 }}">
                        </div>

                        <div class="col-md-3">
                            <label>Phone Number:</label>
                        </div>
                        <div class="col-md-3">
                            <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->contact7 }}">

                        </div>
                     </div>



                     <div>
                        <h5>8. Director General, SW&BM:</h5>
                     </div>

                     <div class="row card-body">
                       <div class="col-md-3">
                           <label> Attendent:</label>
                       </div>
                       <div class="col-md-3">
                           <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->member8 }}">
                       </div>

                       <div class="col-md-3">
                           <label>Name:</label>
                       </div>
                       <div class="col-md-3">
                           <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->name8 }}">

                       </div>
                     </div>

                     <div class="row card-body">
                        <div class="col-md-3">
                            <label>CNIC: </label>
                        </div>
                        <div class="col-md-3">
                            <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->cnic8 }}">
                        </div>

                        <div class="col-md-3">
                            <label>Phone Number:</label>
                        </div>
                        <div class="col-md-3">
                            <input readonly dtype="text" class="form-control form-control-inline" value="{{ $psc->contact8 }}">

                        </div>
                     </div>

                     <div>
                        <h5>PSC Remarks:</h5>
                     </div>


                    <div class="row card-body">
                        <div class="col-md-3">
                            <label>All Members Concern: </label>
                        </div>
                        <div class="col-md-3">
                            <input readonly type="text" class="form-control form-control-inline" value="{{ $psc->concern }}">
                        </div>
                       </div>

                       <div class="row card-body">

                        <div class="col-md-3">
                            <label>Feedback : </label>
                        </div>
                        <div class="col-md-9">

                            <textarea readonly type="text" class="form-control form-control-inline"> {{ $psc->feedback }}</textarea>

                        </div>
                    </div>



                    @endforeach

                                        </div>

                </div>


</div>

</div>

</form>


@endforeach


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
    });
  </script>


{{-- <script>


   var swd =<?php print_r(json_encode($swd))  ?>;

  $.each(swd, function( index, value ){
    console.log(value.a);
var map = L.map('map').setView([value.latitude, value.longitude], 13);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
}).addTo(map);

var marker= L.marker([value.latitude, value.longitude]).addTo(map)

    // .bindPopup(value.city)
    .openPopup();


    });
</script>
<script>

         var pw = <?php print_r(json_encode($pw)) ?>;

         $.each(pw, function(index, value) {
                  console.log(value.dob);
              var userinput = value.dob;


                   var dob = new Date(userinput);


                   //calculate month difference from current date in time
                   var month_diff = Date.now() - dob.getTime();

                   //convert the calculated difference in date format
                   var age_dt = new Date(month_diff);

                   //extract year from date
                   var year = age_dt.getUTCFullYear();

                   //now calculate the age of the user
                   var age = Math.abs(year - 1970);
                   console.log(age);
                   //display the calculated age
                   return document.getElementById("result").innerHTML = +age + " years ";
              });

         </script> --}}

@endsection
</x-app-layout>
