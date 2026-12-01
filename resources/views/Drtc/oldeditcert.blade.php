<!DOCTYPE html>
<html lang="en">

<head>


  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://use.fontawesome.com/releases/v5.15.1/js/all.js" crossorigin="anonymous"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="\https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>
  <!-- webcame link -->
  <link href="https://code.jquery.com/ui/1.9.2/themes/smoothness/jquery-ui.css" rel="stylesheet" />
  <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script> -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" />


  <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script> -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" />
  <link rel="stylesheet" href="{{asset('css/Bootstrap1.css')}}">
  <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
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

  {{-- form validation --}}
  <style>
    label {
      display: block;
      margin: 1px;
      padding: 1px;
    }

    .field {
      margin: 1px;
      padding: 1px;
    }

    input:focus:required:invalid {
      background-color: pink;
      color: white;
    }

    input:required:valid {
      background-color: white;
      color: black;
    }

    /* input:invalid {
  background-color: #ffdddd;
} */
    select:invalid {
      background-color: #ffdddd;
    }

    /* form:invalid {
  border: 5px solid #ffdddd;
} */

    /* input:valid {
  background-color:  white;
} */
    select:valid {
      background-color: white;
    }

    /* form:valid {
  border: 5px solid #ddffdd;
} */

    input:required {
      border-color: #800000;
      border-width: 1px;
    }

    input:required:invalid {
      border-color: #c00000;
    }
  </style>
  <style>
  {{-- Code for asterisk --}}
  <style>
    .required:after {
      content: " *";
      color: red;
    }

      {
        {
        -- for ading education table --
      }
    }

      {
        {
        -- form validation --
      }
    }


    < !-- Main Style Css --><title>Certificate</title>.form-check-inline .form-check-input {
      position: absolute;
      margin-top: .5rem;
      margin-right: 2.0rem;
      margin-left: -2rem;
    }

    #regForm {
      background-color: #5b3388;
      color: #fff;
      margin: 10px auto;
      font-size: 15px;
      font-family: Raleway;
      padding: 15px;
      width: 95%;
      height: 10%;
      min-width: 300px;
      border: 3px solid #5ca58f !important;
    }

    .container {
      border-radius: 5px;
      padding: 50px 20px;
      margin: 30px auto;
      width: 40%;
      border: 2px solid #bbb;
      text-align: center;
    }

    input {
      padding: 5px;
      background-color: #eeeeee;
    }

    h2 {
      text-align: center;
      margin-top: 100px;
      font-weight: 600;
    }
  </style>
</head>

<body>

  @forelse($pwdpinfos as $pwdpinfo)

  <h2 style="text-align:center;" class="section-title"><U>DRTC(District rehabilitation & Training Committee)</U></h2>


  <!-- @if($pwdpinfo->fittowork =='No')
    <div  class="services-box">
      <span class="icon">
        <!-- <i style="color: #000;"class="fas fa-solid fa-wheelchair fa-lg"></i>
      </span>
      <a style="color: #000;" href="{{ route('drtc.certificate') }}"> <h3 class="services-title">Apply For(Assistive Devices/Financial Assistance)</h3></a>
    </div>

    <!-- <div class="services-box">
      <span class="icon">
        <i style="color: #000;" class="fas fa-solid fa-wheelchair fa-lg"></i>
      </span>
      <h3 class="services-title">Assistive Devices</h3>
    </div>
    @else
    <div class="services-box">
      <span class="icon">
        <i style="color: #000;" class="fas fa-solid fa-chalkboard "></i>
      </span>
      <h3 class="services-title">Application Form<br>Disable Persons Training</h3>
    </div>
    @endif

    <!-- <div class="services-box">
      <span class="icon">
        <i class="fas fa-server"></i>
      </span>
      <h3 class="services-title">hosting</h3>
    </div>

    <div class="services-box">
      <span class="icon">
        <i class="fab fa-searchengin"></i>
      </span>
      <h3 class="services-title">SEO optimization</h3>
    </div>

    <div class="services-box">
      <span class="icon">
        <i class="fas fa-mobile-alt"></i>
      </span>
      <h3 class="services-title">responsive design</h3>
    </div>

  </div> -->





  <div class="border-pattern">
    <div class="content">

      <div class="inner-content">


        {{-- <div class="img">
            <img  src="{{asset('/uploads/'.$pwdpinfo->image)}}" alt="Image {{$pwdpinfo->image}}" style="max-width:100px;" />

      </div> --}}


      <table class="table ">
        <thead>
          <tr>

            <td colspan=""><img src="{{asset('/uploads/profileimg/'.$pwdpinfo->image)}}" alt="Image {{$pwdpinfo->image}}" style="max-width:100px;" /></td>


            <td style="padding-left:100px; text-align:center;" colspan=""><b>GOVERNMENT OF THE PUNJAB</b> <br>
              <b>SOCIAL WELFARE, AND BAIT-UL-MAAL DEPARTMENT </b><br>
              <b>(PROVINCIAL COUNCIL FOR THE REHABILITATION OF DISABLE PERSONS)</b>
            </td>

            <td colspan="" style="text-align: right;"><b>Reg. No. PCRDP:</b>&nbsp&nbsp{{$pwdpinfo->regnum}}<br>
              <b> Dated: </b>&nbsp&nbsp{{$pwdpinfo->adate}}
            </td>
          </tr>
          <tr>

          </tr>
        </thead>
        <tbody>

          <tr>
            <td></td>
            <!-- <th><b><u>DISABILITY CERTIFICATE</u></b><br>
                        Assessment Board For The Disabled Persons District @foreach ($districts as $district)
                        @if($pwdpinfo->adistrict == $district->id){{$district->name}}
                         @endif
                         @endforeach
                      </th> -->
            <td></td>
          </tr>
        </tbody>
      </table>
      <div class="wizard-v5-content">

        <div class="wizard-form">
          @if ($message = Session::get('success'))
          <div class="alert alert-success alert-block">
            <button type="button" class="close" data-dismiss="alert">×</button>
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
          @foreach($pwdpinfos as $formdrtc)
          <form id="regForm" method="POST" action="/DrtcServicesold/{{$formdrtc->fid}}" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div>
              <h3 style="text-align:center;" for=""><span class="badge badge-dark"><span style="color:red"></span>Application Form</span></h3>

              <!-- file -->



              <br>
              <h6 style="text-align:left;color:#fff;" for=""><span><span style="color:red"></span><U><B>Basic Information</B></U></span></h6>
              <div style="border: 1px solid black;margin-left:10px;margin-right:10px;color:#000;background-color:cadetblue">
                <div class="form-row">
                  <div class="col">
                    <label><B>Name</B></label>
                    <input disabled type="text" class="form-control" value="{{$pwdpinfo->firstname}}{{$pwdpinfo->lastname}}">
                  </div>
                  <div class="col">
                    <label><B>{{$pwdpinfo->relationship}}</B></label>
                    <input disabled type="text" class="form-control" value="{{$pwdpinfo->father_spouse_name}}">
                  </div>
                  <div class="col">
                    <label><B>Marital Status</B></label>
                    <input disabled type="text" class="form-control" value="{{$pwdpinfo->maritalstatus}}">
                  </div>
                  <div class="col">
                    <label><B>NIC/CNIC/NICOP NO</B></label>
                    <input disabled type="text" class="form-control" value="{{$pwdpinfo->cnic}}">
                  </div>
                  <div class="col">
                    <label><B>Date of Birth</B></label>
                    <input disabled type="text" class="form-control" value="{{$pwdpinfo->dob}}">
                  </div>
                  <div class="col">
                    <label><B>Cause of Disability</B></label>
                    @foreach ($causes as $cause)
                    @if($pwdpinfo->docform_causeofd == $cause->id )
                    <input disabled type="text" class="form-control" value="{{$cause->name}}">
                    @endif
                    @endforeach
                  </div>
                </div>

                <div class="form-row">



                  <div class="col">
                    <label><B>Type of Disability</B></label>
                    @foreach ($types as $types)
                    @if($pwdpinfo->docform_typeofd == $types->id )
                    <input disabled type="text" class="form-control" value="{{$types->name}}">
                    <input type="hidden" name="name" id="name" class="form-control" value="{{$types->name}}">
                    @endif
                    @endforeach
                  </div>
                  <div class="col">
                    <label><B>Qualification</B></label>
                    <input disabled type="text" class="form-control" value="{{$pwdpinfo->qualification}}">

                  </div>
                  <div class="col">
                    <label><B>Nature of Disability</B></label>
                    @foreach ($natures as $nature)
                    @if($pwdpinfo->docform_natureofd == $nature->id )
                    <input disabled type="text" class="form-control" value="{{$nature->name}}">

                    @endif
                    @endforeach
                  </div>
                  <div class="col">
                    <label><B>Permanent Address</B></label>
                    <input disabled type="text" class="form-control" value="{{$pwdpinfo->paddress}}">
                  </div>

                  <div class="col">
                    <label><B>Present Address</B></label>
                    <input disabled type="text" class="form-control" value="{{$pwdpinfo->ppaddress}}">

                  </div>
                  <div class="col-3">
                    <label><B>Finding of Board (Fit to Work)</B></label>
                    <input disabled type="text" class="form-control" value="{{$pwdpinfo->fittowork}}">

                  </div>
                </div>
                <div class="form-row">
                  <div class="col">
                    <label><B>if Fit<br> Specify Job:</B></label>
                    <input disabled type="text" class="form-control" value="{{$pwdpinfo->fitjob}}">

                  </div>
                  <div class="col">
                    <label><B>Prosthesis <br>(If any Required):</B></label>
                    <input disabled type="text" class="form-control" value="{{$pwdpinfo->prosthesis}}">

                  </div>
                  <div class="col">
                    <label><B>Training (If Any Required), Nature and Duration:</B></label>
                    <input disabled type="text" class="form-control" value="{{$pwdpinfo->dtraining}}">

                  </div>
                  <div class="col">
                    <label><B>Protective Equipment (If Any) Recommended :</B></label>
                    <input disabled type="text" class="form-control" value="{{$pwdpinfo->equipment}}">

                  </div>
                  <div class="col">
                    <label><B>Medical Treatment (If Any) Recommended:</B></label>
                    <input disabled type="text" class="form-control" value="{{$pwdpinfo->mtreatment}}">
                    <input type="hidden" name="district" class="form-control" value="{{$pwdpinfo->district}}">
                  </div>

                </div>

              </div>
              <div class="row form-row">
                <div class="col-sm-12 col-md-1">


                  <h4 style="text-align:left;" for=""><span class="badge badge-dark"><span style="color:red">*</span>Requested For</span></h4>

                </div>
                <div class="meetingdatetext col-sm-12 col-md-6">



                  <div class="form-check form-check-inline">

                    <input type="hidden" name="aid" value="{{$formdrtc->aid}}">
                    <input {{$formdrtc->aid == 'Assistive' ? 'checked' : ''}} class="form-check-input" onchange="" name="aid" type="radio" id="aid" value="Assistive" autocomplete="Assistive">
                    <label class="form-check-label" for="Assistive">{{ __('Assistive_Device') }}</label>
                  </div>


                  <div class="form-check form-check-inline">
                    <input {{$formdrtc->aid == 'Financial' ? 'checked' : ''}} class="form-check-input" onchange="" name="aid" type="radio" id="aid" value="Financial" autocomplete="Financial">
                    <label class="form-check-label" for="Financial">{{ __('Financial_Assistance') }}</label>

                  </div>
                  @error('aid')
                  <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                  </span>
                  @enderror
                </div>
              </div>
              <h6 style="text-align:left;color:#fff;" for=""><span><span style="color:red"></span><U><B>Monthly Income(Information)</B></U></span></h6>
              <div style="border: 1px solid black;margin-left:10px;margin-right:10px;">
                <!-- Tehsil -->
                <div class=" form-row">
                  <div class="col-3">

                    <label><U><B>Select Tehsil Name</B></U>
                      @error('dfile')
                      <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                      </span>
                      @enderror
                  </div>
                  <div class="col-5">
                    <select name="tehsil_id" id="tehsil_id" oninput="this.className = ''" type="text" class="dropdown  @error('age_group') is-invalid @enderror" placeholder="Select Tehsil" value="{{ old('tehsil') }}" autocomplete="tehsil" autofocus>
                      <option value="0">Select Tehsil Name</option>
                      @foreach ($tehsils as $tehsils)
                      @if($pwdpinfo->district == $tehsils->district_id)
                      <option {{$formdrtc->tehsil_id == $tehsils->id ? 'selected' : ''}} value="{{ $tehsils->id }}">
                        {{ $tehsils->tname }}

                        @endif
                        @endforeach

                    </select>
                    @error('faname')
                    <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                  </div>
                  <div class="col-4">


                  </div>
                </div>
                <!-- Monthly income -->
                <div class="row form-row">
                  <div class="col-sm-12 col-md-2">

                    <label><U><B>Monthly Income(If Earns In Rs.):</B></U>
                      @error('dfile')
                      <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                      </span>
                      @enderror
                  </div>
                  <div class="meetingdatetext col-sm-12 col-md-2">
                    <input name="dincome" id="dincome" value="{{$formdrtc->dincome}}" oninput="this.className = ''" type="integer" class="form-control  @error('age_group') is-invalid @enderror" placeholder="Monthly Income(if Any)" value="{{ old('dincome') }}" autocomplete="dincome" autofocus>
                    @error('faname')
                    <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                  </div>
                  <input type="hidden" placeholder="" value="{{$pwdpinfo->pwdpinfos_id}}" class="form-control" id="pwdpinfos_id" name="pwdpinfos_id">

                  <!-- Residence -->
                  <div class="col-sm-12 col-md-1">
                    <label><U><B>Residence:</B></U>

                  </div>
                  <div class="meetingdatetext col-sm-12 col-md-6">



                    <div class="form-check form-check-inline">

                      <input type="hidden" name="residence" value="{{$formdrtc->residence}}">
                      <input {{$formdrtc->residence == 'Personal' ? 'checked' : ''}} class="form-check-input" name="residence" type="radio" id="residence" value="Personal" autocomplete="Personal" autofocus>
                      <label class="form-check-label" for="Personal">{{ __('Personal') }}</label>
                    </div>


                    <div class="form-check form-check-inline">
                      <input {{$formdrtc->residence == 'Rented' ? 'checked' : ''}} class="form-check-input" name="residence" type="radio" id="residence" value="Rented" autocomplete="Rented" autofocus>
                      <label class="form-check-label" for="Rented">{{ __('Rented') }}</label>

                    </div>
                    @error('aid')
                    <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                  </div>
                </div>
                <!-- Application Date -->
                <div class="row form-row">
                  <!-- <p>The selected date is as follows: <input type="text" class="disableFuturedate"></p> -->
                  <div class="col-sm-12 col-md-2">

                    <label><U><B>Application Date:</B></U>
                      @error('dfile')
                      <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                      </span>
                      @enderror
                  </div>

                  <div class="meetingdatetext col-sm-12 col-md-2">
                    <input name="appdate" value="{{$formdrtc->appdate}}" class="disableFuturedate" id="appdate" oninput="this.className = ''" type="text" class="form-control  @error('age_group') is-invalid @enderror" placeholder="Application Date" value="{{ old('appdate') }}" autocomplete="appdate" autofocus>
                    @error('faname')
                    <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                  </div>
                  <div class="col-sm-12 col-md-2">

                    <label><U><B>Meeting Date:</B></U>
                      @error('dfile')
                      <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                      </span>
                      @enderror
                  </div>

                  <div class="meetingdatetext col-sm-12 col-md-2">
                    <input name="md" value="{{$formdrtc->md}}" type="date" id="md" oninput="this.className = ''" type="text" class="form-control  @error('md') is-invalid @enderror" placeholder="Meeting Date" autocomplete="md" autofocus>
                    @error('md')
                    <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                  </div>
                </div>
                <!-- Family Details -->
                <!-- <h6 style="text-align:center;color:#fff;"for=""><span><span style="color:red"></span><U><B>Family Detail</B></U></span></h6>

                                              <div class="col-md-15" style="margin-left: 15px">
                                               <div class="table-responsive">
                                                 <table id="test-table" class="table table-condensed">
                                                   <thead>
                                                     <tr>
                                                    <th style="color:#fff;">Name</th><th style="color:#fff;">Age</th><th style="color:#fff;">Disable/Not Disable</th><th style="color:#fff;">Monthly Income(If Earns)</th><th style="color:#fff;">Relationship_with_Applicant</th>
                                                     </tr>
                                                   </thead>
                                                   <tbody id="test-body">
                                                     <tr id="row0">
                                                       <td>
                                                         <input name='name1[]'id='name1[]' value='' type='text' class='form-control' />
                                                       </td>
                                                       <td>
                                                         <input name='age1[]' id='age1[]' value='' type='number'min="0"max="70" class='form-control input-md' />
                                                       </td>
                                                       <td>
                                                         <input name='disable1[]' id='disable1[]' value='' type='text' class='form-control input-md' />
                                                       </td>
                                                       <td>
                                                         <input name='monthly1[]' id='monthly1[]' value='' type='integer' class='form-control input-md' />
                                                       </td>
                                                       <td>
                                                         <input name='relation1[]' id='relation1[]' value='' type='text' class='form-control input-md' />
                                                       </td>


                                                       <td>
                                                         <input style="color:#fff;"class='delete-row btn btn-primary' type='button' value='Delete' />
                                                       </td>
                                                     </tr>
                                                   </tbody>
                                                 </table>
                                                 <input style="color:#fff;"id='add-row' class='btn btn-primary' type='button' value='Add More Siblings' />
                                               </div>
                                             </div>
                                             </div> -->


                <h6 style="text-align:left;color:#fff;" for=""><span><span style="color:red"></span><U><B>SWO Information(Information)</B></U></span></h6>
                <!-- <div style="border: 1px solid black;margin-left:10px;margin-right:10px;">
                                <div class="row form-row">
               <div class="col-sm-12 col-md-3">
               <h4 style="text-align:left;"for=""><span class="badge badge-dark"><span style="color:red">*</span>Account No:</span></h4>
      @error('dfile')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
    </div>
    <div class="meetingdatetext col-sm-12 col-md-3">
      <input name="accountn" id="accountn" oninput="this.className = ''" type="text" class="form-control  @error('age_group') is-invalid @enderror" placeholder="Account No"value="{{ old('accountn') }}"  autocomplete="accountn" autofocus>
      @error('accountn')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
    </div>

                        @if($pwdpinfo->docform_typeofd == "4"  )
    <div  class="col-sm-12 col-md-3">
               <h4 style="text-align:left;"for=""><span class="badge badge-dark"><span style="color:red">*</span>Account Holder Name:</span></h4>
      @error('dfile')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
    </div>
    <div class="meetingdatetext col-sm-12 col-md-3">
      <input name="accounthn" id="accounthn" oninput="this.className = ''" type="text" class="form-control  @error('age_group') is-invalid @enderror" placeholder="Account Holder Name"value="{{ old('accounthn') }}"  autocomplete="accountn" autofocus>
      @error('accountn')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
    </div>
    </div>

                                <div class="row form-row">
               <div class="col-sm-12 col-md-5">
               <h4 style="text-align:left;"for=""><span class="badge badge-dark"><span style="color:red">*</span>Relationship With Account Holder:</span></h4>
      @error('dfile')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
    </div>
    <div class="meetingdatetext col-sm-12 col-md-3">
    <select   class="dropdown"  id="accountr" name="accountr"   value=""autocomplete="accountr" >
    <option class="dropdown-item" value="NULL">Select relationship</option>
    <option class="dropdown-item" value="Self">Self</option>
                             <option class="dropdown-item" value="Mother">Mother</option>
                             <option class="dropdown-item" value="Father">Father</option>
                             <option class="dropdown-item" value="Brother ">Brother</option>
                             <option class="dropdown-item" value="Sister">Sister</option>
                             <option class="dropdown-item" value="Son ">Son</option>
                             <option class="dropdown-item" value="Daughter">Daughter</option>
                             <option class="dropdown-item" value="Husband">Husband</option>
                             <option class="dropdown-item" value="Wife">Wife</option>
                             <option class="dropdown-item" value="Grandparents">Grandparents</option>
                             </select>
    </div>
    </div>

    @endif

                                </div> -->
                <!-- Preference Details -->
                <div class="row form-row">
                  <div class="col">
                    <strong> <label class="required" for="status">Select single option(Verification By SWO)</label></strong>
                  </div>
                  <div class="col">
                    <div class="radio">
                      <input type="hidden" name="status" value="{{$formdrtc->status}}">
                      <label>
                        <input type="radio" {{$formdrtc->status == 'verified' ? 'checked' : ''}} name="status" id="status" placeholder="Verified" value="verified" checked>Verified
                      </label>

                      <label>
                        <input type="radio" {{$formdrtc->status == 'rejected' ? 'checked' : ''}} name="status" id="status" value="rejected" checked>Rejected
                      </label>
                    </div>
                  </div>
                  <div class="col">
                    <input name="swoname" value="{{$formdrtc->swoname}}" id="swoname" oninput="this.className = ''" type="text" class="form-control  @error('age_group') is-invalid @enderror" placeholder="Name Of SWO" value="{{ old('swo') }}" autocomplete="remarks" autofocus>
                    @error('faname')
                    <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                  </div>
                </div>
                <div class="row form-row">
                  <div class="col">
                    <label><U><B>Suggested Amount(Rs.) And Verification Status By Committee </B></U>

                  </div>
                  <div class="col">

                    <input type="number" name="remarkd" id="remarkd" value="{{$formdrtc->remarkd}}" placeholder="Enter Amount" required>








                    @error('aid')
                    <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                  </div>
                  <div class="col">
                    <input type="hidden" name="mindate" value="{{Carbon\Carbon::now()->format('Y-m-d')}}" />
                    <select id="myListf" name="status1" onchange="" aria-describedby="" required>
                      <option disabled selected value>Verification Status</option>

                      <option {{$formdrtc->status1 == 'Recommended' ? 'selected' : ''}} value="Recommended">
                        Recommended </option>
                      <option {{$formdrtc->status1 == 'Rejected' ? 'selected' : ''}} value="Rejected ">
                        Rejected </option>



                    </select>
                  </div>
                </div>

                <!-- <h6 style="text-align:center;color:#fff;"for=""><span><span style="color:red"></span><U><B>Note:</B>Preference will be given to those applicant who are not geting any Other facility from government:</U></span></h6> -->

                <!-- Residence -->

                <input type="hidden" name="swofile" value="{{$formdrtc->swofile}}">
                <input type="hidden" name="min" value="{{$formdrtc->min}}">
                <input type="hidden" name="chk" value="{{$formdrtc->chk}}">
                <input type="hidden" name="swofile1" value="{{$formdrtc->swofile}}">
                <input type="hidden" name="min1" value="{{$formdrtc->min}}">
                <input type="hidden" name="chk1" value="{{$formdrtc->chk}}">
                <div class="form-row">
                  <div class="col">
                    <label> Attach SWO verification Report</label>
                  </div>
                  <div class="col">
                    <input type="file" name="swofile" id="swofile" class="image" accept=".png,.jpg,.jpeg,.pdf" onchange="validateFile(event, 'swofile')">
                  </div>
                  <div class="col">
                    <label> Attach minutes of meeting</label>
                  </div>
                  <div class="col">
                    <input type="file" name="min" id="min" accept=".png,.jpg,.jpeg,.pdf" onchange="validateFile(event, 'min')" />
                  </div>
                </div>
                <div class="form-row">
                  <div class="col">
                    <label> Attach ScanCopy Of Cheque</label>
                  </div>
                  <div class="col">
                    <input type="file" id="chk" name="chk" class="image" accept=".png,.jpg,.jpeg,.pdf" onchange="validateFile(event, 'chk')">
                  </div>
                  <div class="col">

                  </div>
                  <div class="col">

                  </div>
                </div>
                <div class="form-row">
                  <div class="col">
                    <a href="{{asset('/uploadfiles/Assistive/'.$formdrtc->swofile)}}">View SWO Verificatio Report</a>
                  </div>
                  <div class="col">
                    <a href="{{asset('/uploadfiles/minutes/'.$formdrtc->min)}}">View minutes of meeting </a>

                  </div>
                  <div class="col">
                    <a href="{{asset('/uploadfiles/minutes/'.$formdrtc->chk)}}">View ScanCopy of Check
                    </a>

                  </div>
                </div>
                <!-- <div id="ifYes3" style="display: none;border: 1px solid black;margin-left:10px;margin-right:10px;">
 <div class="form-row">
<div class="col-4">
<h4 style="text-align:left;"for=""><span class="badge badge-dark"><span style="color:red">*</span>Government Services :</span></h4>

</div>
<div class="col-4">


                                <div style="overflow:auto;">
    <!-- <div style="float:center;background-color:#000;">

      <button  style="background-color:#000;color:#fff;"type="button button-large" id="submitt" >Submitt</button>
    </div> -->



                {{-- <th colspan="2">
                    Deputy Director Social Welfare<br>
                    Secretary Disability Assessment Board<br>
                    District Lahore.
                  </th>
                  <th colspan="2">
                    Medical Superintendent/Chairman<br>
                    diability Assessment Board<br>
                    District Lahore.
                  </th> --}}
                <td colspan="2">

                </td>
                </tr>



                {{-- <h1>Certificate</h1>
              <h2>of Excellence</h2>
              <h3>This Certificate Is Proudly Presented To</h3>
              <p>Jane Doe</p>
              <h3>Has Completed</h3>
              <p>PrintCSS Basics Course</p>
              <h3>On</h3>
              <p>Feburary 5, 2021</p>
              <div class="badge"> --}}

                {{-- </div> --}}
              </div>
              @endforeach
            </div>
            <script>
              // Add row
              var row = 1;
              $(document).on("click", "#add-row", function() {
                var new_row = '<tr id="row' + row + '"><td><input name="name1[]' + row + '" type="text" class="form-control" /></td><td><input name="age1[]' + row + '" type="Number" class="form-control" /></td><td><input name="disable1[]' + row + '" type="text" class="form-control" /></td><td><input name="monthly1[]' + row + '" type="integer" class="form-control" /></td><td><input name="relation1[]' + row + '" type="text" class="form-control" /></td><td><input class="delete-row btn btn-primary" type="button" value="Delete" /></td></tr>';

                $('#test-body').append(new_row);
                row++;
                return false;
              });

              // Remove criterion
              $(document).on("click", ".delete-row", function() {
                //  alert("deleting row#"+row);
                if (row > 1) {
                  $(this).closest('tr').remove();
                  row--;
                }
                return false;
              });
            </script>
            <script>
              function yesnoCheck5(that) {

                if (that.value == "Assistive") {
                  //alert("check");
                  document.getElementById("ifYes2").style.display = "block";
                } else {
                  document.getElementById("ifYes2").style.display = "none";
                }
              }
            </script>

            <!------------------->






            <button type="submit" style="background-color:royalblue;" class="btn">Submit</button>







            </section>

        </div>
      </div>

      </form>

    </div>
  </div>
  </div>
  </div>
  </div>

  @empty


  @endforelse


  <script>
    function yesnoCheck(that) {
      if (that.value == "Yes") {
        //alert("check");
        document.getElementById("ifYes").style.display = "block";
        document.getElementById("ifNo").style.display = "none";

      } else {

        document.getElementById("ifNo").style.display = "block";
        document.getElementById("ifYes").style.display = "none";

      }



      //alert("check");

    }
  </script>

  <script>
    function validateFile(event, fileId) {
      const fileInput = document.getElementById(fileId);
      const file = fileInput.files[0];


      if (file) {
        const fileType = file.type;
        const validTypes = ['image/png', 'image/jpeg', 'image/jpg', 'application/pdf'];
        if (!validTypes.includes(fileType)) {
          alert('Invalid file type. Only PDF , JPEG, JPG, and PNG are allowed.');
          event.preventDefault();
          fileInput.value = '';
          return false;
        }
      }

      return true;
    }
  </script>

  <script>
    function yesnoCheck6(that) {
      if (that.value == "Yes") {
        //alert("check");
        document.getElementById("ifYes3").style.display = "block";

        document.getElementById("ifYes4").style.display = "none";
      } else {


        document.getElementById("ifYes3").style.display = "none";
        document.getElementById("ifYes4").style.display = "block";
      }

      if (that.value == "No") {
        //alert("check");
        document.getElementById("ifYes3").style.display = "none";
        document.getElementById("ifYes4").style.display = "block";

      } else {


        document.getElementById("ifYes3").style.display = "block";
        document.getElementById("ifYes4").style.display = "none";
      }

      //alert("check");

    }
  </script>
  <script>
    $(document).ready(function() {
      $("#listProducts").change(function() {
        var url = $(this).children(":selected").text(); //get the selected option value
        switch (url) {

          case "No":
            $("#findProducts").attr('action', "{!! route('visession') !!}");
            //changing action attribute of form to product.php
            break;
          case "Yes":
            $("#findProducts").attr('action', "{!! route('visession1') !!}");
            break;

          default:
            $("#findProducts").attr('action', "{!! route('visession') !!}");
        }
      });
    });
  </script>

  @csrf
  <script>
    $('select').selectpicker();
  </script>
  <script>
    $(document).ready(function() {
      var currentDate = new Date("December 31, 2022 01:15:00");
      console.log(currentDate);
      $('.disableFuturedate').datepicker({
        format: 'dd/mm/yyyy',
        autoclose: true,
        endDate: "currentDate",
        maxDate: currentDate
      }).on('changeDate', function(ev) {
        $(this).datepicker('hide');
      });
      $('.disableFuturedate').keyup(function() {
        if (this.value.match(/[^0-9]/g)) {
          this.value = this.value.replace(/[^0-9^-]/g, '');
        }
      });

      $('.disableFuturedate1').datepicker({
        format: 'dd/mm/yyyy',
        autoclose: true,
        endDate: "currentDate",
        maxDate: currentDate
      }).on('changeDate', function(ev) {
        $(this).datepicker('hide');
      });
      $('.disableFuturedate1').keyup(function() {
        if (this.value.match(/[^0-9]/g)) {
          this.value = this.value.replace(/[^0-9^-]/g, '');
        }
      });
    });
  </script>
  <!------ close------>
</body>

</html>