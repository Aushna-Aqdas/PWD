<style>

.print-button {
            text-align: center;
            display: inline-block;
            cursor: pointer;
            color: white;
            text-decoration: none;
            font-size: 16px;
            border-radius: 3px;
            transition: .3s;
        }

        @media print {
            #print-button {
                display: none !important;
            }

            #breadcrumb {
                display: none !important;
            }

            #cms {
                margin-left: 100px;
            }

            #gridContainer {
                margin-left: -100px !important;
                padding: 0px !important;

            }

            #sign {
                margin-left: 700px !important;
            }

        }
</style>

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
    <!-- <a href="javascript:;" class="block p-4 text-center bg-gray-900">
        <i class="fas fa-power-off text-red-500"></i>
      </a>
    </div>
    <div class="flex-1 h-full min-h-screen">
      <div class="bg-white p-3 py-2" >
      <div class="col-12  pt-3 pb-3 text-center"></div> </div> -->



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

            .print-button {
        text-align: center;
        border-radius:10px;
        display: inline-block;
        cursor: pointer;
        /* margin-top: 1em; */
        /* padding: .3em 0.5em; */
        color: white;
        text-decoration: none;
        font-size: 25px;
        border-radius: 3px;
        transition: .3s;
    }

    @media print {
        #print-button {
            display: none !important;
        }

        #breadcrumb{
            display: none !important;
        }
        #cms{
            margin-left:100px;
        }
        #container{
            padding:0px !important;

        }
        #sign{
            margin-left:700px !important;
        }

    }


    </style>
  </head>
  <body>

    
        @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

  <div class="container mt-4" id="container">
<div class="card mb-4">
    <div class= "card-body">

        {{-- <div class="row">

            <div class="col-md-12">
                <h2 class="pt-3 pb-4 text-center font-bold font-up danger-text">Applicant Information</h2>
            </div>
        </div> --}}
       <!------------->
            <div class="row">
        <div class="col-lg-12 margin-tb">

            <div class="print-button text-center" id="print-button">
                <button id="btn" style="background-color: #2598ef; padding:10px;">
                <span style="color:white;" class="print-button_content  js__action--print">
                                Download PDF
                </span>
            </button>
            </div>



            <div class="pull-right" id="backbtn">
                <a class="btn btn-primary" href="{{ url()->previous() }}">Back</a>

            </div>
        </div>
    </div>
      <!------------->
    @foreach ($pwd as $d)

    <form action="{{ route('cmp.updateshiftdistrict', $d->uid) }}" method="post">
    	@csrf
    <div class="row">
           <!------------->
                 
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
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->bride_name }}">

                               </div>
                           </div>

                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>CNIC: </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->bride_cnic }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Date of Birth : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->bridedob }}">

                               </div>
                           </div>

                            <div class="row card-body">
                               <div class="col-md-3">
                                   <label>District: </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->district }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Tehsil : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->tehsil }}">

                               </div>
                           </div>


                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Age: </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->bage }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Qualification : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->bqualification }}">

                               </div>
                           </div>
                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Orphan/Destitute/Disable: </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->selectone }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Place of Birth : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->place }}">

                               </div>
                           </div>
                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Nationality: </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->nationality }}">
                               </div>
                           </div>
                           <div>
                               <h5>Bride Parents Information:</h5>
                           </div>

                           @if ($d->guardian_type == 'Father')

                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Father Name: </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->bride_father_name }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Father CNIC : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->bride_father_cnic }}">

                               </div>
                           </div>
                           @endif

                           @if ($d->guardian_type == 'Mother')

                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Mother Name : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->bride_mother_name }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Mother CNIC : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->bride_mother_cnic }}">

                               </div>
                           </div>
                           @endif

                           @if ($d->guardian_type == 'Guardian')

                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Guardian Name : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline"
                                       value="{{ $d->bride_guardian_name }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Guardian CNIC : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline"
                                       value="{{ $d->bride_guardian_cnic }}">

                               </div>
                           </div>

                           @endif
                           <div class="row card-body">

                            @if ($d->guardian_type == 'Guardian')

                               <div class="col-md-3">
                                   <label>Guardian Relation : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->brelation }}">
                               </div>
                               @endif

                               <div class="col-md-3">
                                   <label>Contact No : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->bcontact }}">

                               </div>
                           </div>
                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Source of Income : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->bsource }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Monthly Income : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->bincome }}">

                               </div>
                           </div>
                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Permanent Address : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->gpaddress }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Residential Address : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->graddress }}">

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
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->groom_name }}">
                               </div>
                           </div>
                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>CNIC : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->groom_cnic }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Date of Birth : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->groomdob }}">
                               </div>
                           </div>
                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Age : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->gage }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Qualification : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->gqualification }}">
                               </div>
                           </div>
                           <h5>Groom Parents Information : </h5>

                           @if ($d->groom_guardian_type == 'Father')


                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Father Name : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline"
                                       value="{{ $d->groom_father_name }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Father CNIC : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline"
                                       value="{{ $d->groom_father_cnic }}">
                               </div>
                           </div>
                           @endif

                           @if ($d->groom_guardian_type == 'Mother')

                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Mother Name : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline"
                                       value="{{ $d->groom_mother_name }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Mother CNIC : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline"
                                       value="{{ $d->groom_mother_cnic }}">
                               </div>
                           </div>
                           @endif

                           @if ($d->groom_guardian_type == 'Guardian')

                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Guardian Name : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline"
                                       value="{{ $d->groom_guardian_name }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Guardian CNIC : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline"
                                       value="{{ $d->groom_guardian_cnic }}">
                               </div>
                           </div>
                           @endif

                           <div class="row card-body">
                            @if ($d->groom_guardian_type == 'Guardian')

                               <div class="col-md-3">
                                   <label>Guardian Relation : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->grelation }}">
                               </div>
                               @endif

                               <div class="col-md-3">
                                   <label>Contact No : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->gcontact }}">
                               </div>
                           </div>
                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Source of Income : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->gsource }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Monthly Income : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->gincome }}">
                               </div>
                           </div>
                           <div class="row card-body">
                               <div class="col-md-3">
                                   <label>Permanent Address : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->gpaddress }}">
                               </div>

                               <div class="col-md-3">
                                   <label>Residential Address : </label>
                               </div>
                               <div class="col-md-3">
                                   <input type="text" class="form-control form-control-inline" value="{{ $d->graddress }}">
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

                  <h5> Shift District : </h5>

        <div class="row card-body">
        <div class="col-md-3">
        <label>Select District : </label>
        </div>
        <div class="col-md-3">
        <select class="form-control" id="district" name="district" required>
                    <option value="">Select District</option>
                    @foreach ($district as $dist)
                        <option value="{{ $dist->id }}">
                            {{ $dist->name }}
                        </option>
                    @endforeach
                </select>
        </div>


        <div class="col-md-3">
        <label>Select Tehsil : </label>
        </div>
        <div class="col-md-3">
        <select class="form-control" id="tehsil" name="tehsil" required>

                </select>
        </div>

        </div>

          
@endforeach

         </div>
            </div>


  </div>

                <div class="text-right" style="padding:20px;">
                    <button type="submit" class="btn btn-success px-4">
                           SUBMIT
                    </button>
                </div>
     </form>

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
    $('.js__action--print').click(function() {


        document.querySelectorAll('#none').forEach(elem =>{
            elem.classList.add('d')

        })
        document.getElementById('container').classList.remove('container')
        document.getElementById('container').classList.add('m')
        document.getElementById('container').style.display = 'block';
        document.getElementById('backbtn').style.display = 'none';


    setTimeout(() => {

        var css = '@page { size: landscape; }',
    head = document.head || document.getElementsByTagName('head')[0],
    style = document.createElement('style');

style.type = 'text/css';
style.media = 'print';

if (style.styleSheet){
  style.styleSheet.cssText = css;
} else {
  style.appendChild(document.createTextNode(css));
}

head.appendChild(style);
        window.print();
        document.querySelectorAll('#none').forEach(elem =>{
            elem.classList.remove('d')

        });
        document.getElementById('container').classList.add('container')
        document.getElementById('container').classList.remove('container-fluid')
        document.getElementById('container').classList.remove('m')
        document.getElementById('container').style.display = 'block';
        document.getElementById('backbtn').style.display = 'none';


    }, 3000);


    });
</script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>


<script>
$(document).ready(function () {

    // When district changes → load tehsils
    $('#district').on('change', function () {
        var district_id = $(this).val();

        if (district_id === "") {
            $('#tehsil').html('<option value="">Select Tehsil</option>');
            return;
        }

        $.ajax({
            url: "{{ url('get-bdivisions-by-tehsil') }}",
            type: "POST",
            data: {
                district_id: district_id,
                _token: '{{ csrf_token() }}'
            },
            dataType: 'json',
            success: function (result) {
                console.log("Tehsils Loaded:", result.tehsils);
                $('#tehsil').html('<option value="">Select Tehsil</option>');

                $.each(result.tehsils, function (key, value) {
                    $('#tehsil').append(
                        '<option value="' + value.id + '">' + value.tehsil_name + '</option>'
                    );
                });
            },
            error: function (xhr, status, error) {
                console.error("Error fetching tehsils:", error);
            }
        });
    });

});
</script>


@endsection
</x-app-layout>
