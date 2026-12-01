@extends('frontside.layouts.app')
@section('content')

    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Dhee Rani</title>
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
            integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous" />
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

            function gtag() {
                dataLayer.push(arguments);
            }
            gtag('js', new Date());
            gtag('config', 'G-MEJMNHHFKH');
        </script>

        <style>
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
                background-color: #4c0604;
                color: white;
                padding: 10px;
                width: max-content;
                border-radius: 5px;
            }
        </style>


    </head>

    <body>


        @foreach ($detail as $d)
            <div class="container mt-3 col-md-9" style="margin-left:20%">
                <h2 class="text-center font-bold font-up danger-text">{{$d->bride_name}}</h2>
                <div>
                    <h5>Bride Information:</h5>
                </div>
                <div class="row card-body">
                    <div class="col-md-3">
                        <label>Profile Image: </label>
                    </div>
                    <div class="col-md-3">
                        <img src="{{ asset('https://cmp.punjab.gov.pk/public/pics/' . $d->bride_profile) }}" alt="Image {{ $d->bride_profile }}"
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

                    <div class="col-md-3">
                        <label>Religion: </label>
                    </div>
                    <div class="col-md-3">
                        <input type="text" class="form-control form-control-inline" value="{{ $d->religion }}">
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
                        <img src="{{ asset('https://cmp.punjab.gov.pk/public/pics/' . $d->groom_profile) }}" alt="Image {{ $d->groom_profile }}"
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


                <h5>Remarks after Verification by DD : </h5>
                <div>
                    <h4>Applicant Status : </h4>
                    @if($d->ddverify == NULL)

                    <input readonly type="text" class="form-control form-control-inline" name="ddverify" id="ddverify" value="NULL" >


                    @else

                    <input readonly type="text" name="ddverify" class="form-control form-control-inline" id="ddverify" value="{{$d->ddverify}}" >
                    @endif
                </div>
                <div>
                    <h4>DD Comments : </h4>

                    @if($d->ddremarks == NULL)

                    <input readonly type="text" class="form-control form-control-inline" name="ddremarks" id="ddremarks" value="NULL" >


                    @else

                    <input readonly type="text" name="ddremarks" class="form-control form-control-inline" id="ddremarks" value="{{$d->ddremarks}}" >
                    @endif
                </div>
        @endforeach

        </div>
    </body>
@endsection
