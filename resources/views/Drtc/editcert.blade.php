<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://use.fontawesome.com/releases/v5.15.1/js/all.js" crossorigin="anonymous"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <!-- Main Style Css -->
  <link rel="stylesheet" href="{{asset('css/Bootstrap1.css')}}">
  <title>Certificate</title>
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
  <h2 style="text-align:center;" class="section-title"><U>DRTC(District rehabilitation & Training Committee)</U></h2>

  @forelse($pwdpinfos as $pwdpinfo)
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
            @empty
            <p>No users</p>
            @endforelse
            @foreach($assessmentreports as $assessmentreports)
            <td colspan="" style="text-align: right;"><b>Reg. No. PCRDP:</b>&nbsp&nbsp{{$assessmentreports->regnum}}<br>
              <b> Dated: </b>&nbsp&nbsp{{$assessmentreports->adate}}
              @endforeach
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
      @foreach($formdrtcs as $formdrtcs)
      <form id="" method="POST" action="/DrtcServices/{{$formdrtcs->id}}" enctype="multipart/form-data">
        @method('Patch')
        @csrf

        <h3 style="text-align:center;" for=""><span class="badge badge-dark"><span style="color:red"></span>Application Form</span></h3>

        <div class="row form-row">
          <div class="col-sm-12 col-md-1">
            <h4 style="text-align:left;" for=""><span class="badge badge-dark"><span style="color:red">*</span>Requested For</span></h4>

          </div>
          <div class="meetingdatetext col-sm-12 col-md-6">



            <div class="form-check form-check-inline">


              <input class="form-check-input" onchange="yesnoCheck5(this);" name="aid" type="radio" id="aid" value="Assistive" {{ $formdrtcs->aid == 'Assistive' ? 'checked' : '' }} autocomplete="Assistive">
              <label class="form-check-label" for="Assistive">{{ __('Assistive_Device') }}</label>
            </div>


            <div class="form-check form-check-inline">
              <input class="form-check-input" onchange="yesnoCheck5(this);" name="aid" type="radio" id="aid" value="Financial" {{$formdrtcs->aid == 'Financial' ? 'checked' : '' }} autocomplete="Financial">
              <label class="form-check-label" for="Financial">{{ __('Financial_Assistance') }}</label>

            </div>
            @error('aid')
            <span class="invalid-feedback" role="alert">
              <strong>{{ $message }}</strong>
            </span>
            @enderror
          </div>
        </div>
        <div id="ifYes2" style="display: ;border: 1px solid black;margin-left:10px;margin-right:10px;">
          <div class="row form-row">
            <div class="col-sm-12 col-md-2">
              <input name="dname" id="dname" oninput="this.className = ''" type="text" class="form-control  @error('age_group') is-invalid @enderror" placeholder="Device_Name" value="{{$formdrtcs->dname }}" autocomplete="dname" autofocus>
              @error('faname')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
              @enderror
            </div>
            <!-- file -->

            <div class="meetingdatetext col-sm-12 col-md-2">
              <a alt="" href="{{asset('/uploadfiles/Assistive'.$formdrtcs->dfile)}}" target="_blank" rel="noopener noreferrer">{{$formdrtcs->dfile}}</a>
              <input name="dfile" id="dfile" oninput="this.className = ''" type="file" class="form-control  @error('age_group') is-invalid @enderror" placeholder="Father_CNIC(without dashes)" value="{{ old('dfile') }}" autocomplete="dfile" autofocus accept=".png,.jpg,.jpeg,.pdf" onchange="validateFile(event, 'dfile')">
              @error('dfile')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
              @enderror
            </div>
            <div class="meetingdatetext col-sm-12 col-md-7">
              <label><U><B>(In case of Assistive device Attach Assessment by specialist of respective disability if needed)</B></U>
                @error('dfile')
                <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>
          </div>
        </div>

        <!-- <br>

              <h6 style="text-align:left;color:#000;"for=""><span><span style="color:red"></span><U><B>Basic Information</B></U></span></h6>
                <div style="border: 1px solid black;margin-left:10px;margin-right:10px;">
                    <div class="form-row">
                <div class="col">
                  <label ><B>Name</B></label>
                  <input disabled type="text" class="form-control" value="{{$pwdpinfo->firstname}}{{$pwdpinfo->lastname}}">
                </div>
                <div class="col">
                  <label ><B>{{$pwdpinfo->relationship}}</B></label>
                  <input disabled type="text" class="form-control" value="{{$pwdpinfo->father_spouse_name}}">
                </div>
                <div class="col">
                  <label ><B>Marital Status</B></label>
                  <input disabled type="text" class="form-control" value="{{$pwdpinfo->maritalstatus}}">
                </div>
                <div class="col">
                  <label ><B>NIC/CNIC/NICOP NO</B></label>
                  <input disabled type="text" class="form-control" value="{{$pwdpinfo->cnic}}">
                </div>
                <div class="col">
                  <label ><B>Date of Birth</B></label>
                  <input disabled type="text" class="form-control" value="{{$pwdpinfo->dob}}">
                </div>
                <div class="col">
                  <label ><B>Cause of Disability</B></label>
                  @foreach ($causeofds as $causeofd)
                        @if($pwdpinfo->causeofd == $causeofd->id  )
                  <input disabled type="text" class="form-control" value="{{$causeofd->name}}">
                  @endif
                         @endforeach
                </div>
                </div>

                <div class="form-row">


                @foreach ($typeofds as $typeofd)
                        @if($pwdpinfo->typeofd == $typeofd->id  )
                <div class="col">
                  <label ><B>Type of Disability</B></label>
                  <input disabled type="text" class="form-control" value="{{$typeofd->name}}">
                  @endif
                         @endforeach
                </div>
                <div class="col">
                  <label ><B>Qualification</B></label>
                  <input disabled type="text" class="form-control" value="{{$pwdpinfo->qualification}}">

                </div>
                <div class="col">
                  <label ><B>Nature of Disability</B></label>
                  @foreach ($natureofds as $natureofd)
                        @if($pwdpinfo->natureofd == $natureofd->id  )
                  <input disabled type="text" class="form-control" value="{{$natureofd->name}}">
                  @endif
                         @endforeach
                </div>
                <div class="col">
                 <label ><B>Permanent Address</B></label>
                 <input disabled type="text" class="form-control" value="{{$pwdpinfo->paddress}}">
               </div>

               <div class="col">
                 <label ><B>Present Address</B></label>
                 <input disabled type="text" class="form-control" value="{{$pwdpinfo->paddress}}">

               </div>
               <div class="col-3">
                 <label ><B>Finding of Board (Fit to Work)</B></label>
                 <input disabled type="text" class="form-control" value="{{$pwdpinfo->fittowork}}">

               </div>
                </div>
                <div class="form-row">
                <div class="col">
                 <label ><B>if Fit<br> Specify Job:</B></label>
                 <input disabled type="text" class="form-control" value="{{$pwdpinfo->fitjob}}">

               </div>
               <div class="col">
                 <label ><B>Prosthesis <br>(If any Required):</B></label>
                 <input disabled type="text" class="form-control" value="{{$pwdpinfo->prosthesis}}">

               </div>
               <div class="col">
                 <label ><B>Training (If Any Required), Nature and Duration:</B></label>
                 <input disabled type="text" class="form-control" value="{{$pwdpinfo->dtraining}}">

               </div>
               <div class="col">
                 <label ><B>Protective Equipment (If Any) Recommended Avoid Hazard):</B></label>
                 <input disabled type="text" class="form-control" value="{{$pwdpinfo->equipment}}">

               </div>
               <div class="col">
                 <label ><B>Medical Treatment (If Any) Recommended:</B></label>
                 <input disabled type="text" class="form-control" value="{{$pwdpinfo->mtreatment}}">

               </div>

               </div>  -->
    </div>
    <h6 style="text-align:left;color:#000;" for=""><span><span style="color:red"></span><U><B>Monthly Income(Information)</B></U></span></h6>
    <div style="border: 1px solid black;margin-left:10px;margin-right:10px;">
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
          <input name="dincome" id="dincome" oninput="this.className = ''" type="integer" class="form-control  @error('age_group') is-invalid @enderror" placeholder="Monthly Income(if Any)" value="{{$formdrtcs->dincome}}" autocomplete="dincome" autofocus>
          @error('faname')
          <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
          </span>
          @enderror
        </div>
        <input type="hidden" placeholder="" value="{{$formdrtcs->pwdpinfos_id}}" class="form-control" id="pwdpinfos_id" name="pwdpinfos_id">
        <!-- Residence -->
        <div class="col-sm-12 col-md-1">
          <label><U><B>Residence:</B></U>

        </div>
        <div class="meetingdatetext col-sm-12 col-md-6">



          <div class="form-check form-check-inline">


            <input class="form-check-input" name="residence" type="radio" id="residence" value="Personal" {{ $formdrtcs->residence == 'Personal' ? 'checked' : '' }} autocomplete="Personal" autofocus>
            <label class="form-check-label" for="Personal">{{ __('Personal') }}</label>
          </div>


          <div class="form-check form-check-inline">
            <input class="form-check-input" name="residence" type="radio" id="residence" value="Rented" {{ $formdrtcs->residence == 'Rented' ? 'checked' : '' }} autocomplete="Rented" autofocus>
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
        <div class="col-sm-12 col-md-2">

          <label><U><B>Application Date:</B></U>
            @error('dfile')
            <span class="invalid-feedback" role="alert">
              <strong>{{ $message }}</strong>
            </span>
            @enderror
        </div>
        <div class="meetingdatetext col-sm-12 col-md-2">
          <input name="appdate" id="appdate" oninput="this.className = ''" type="date" class="form-control  @error('age_group') is-invalid @enderror" placeholder="Application Date" value="{{$formdrtcs->appdate}}" autocomplete="appdate" autofocus>
          @error('faname')
          <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
          </span>
          @enderror
        </div>
      </div>
      <!-- Account Information -->
      <h6 style="text-align:left;color:#fff;" for=""><span><span style="color:red"></span><U><B>Account Holder(Information)</B></U></span></h6>
      <div style="border: 1px solid black;margin-left:10px;margin-right:10px;">
        <div class="row form-row">
          <div class="col-sm-12 col-md-3">
            <h4 style="text-align:left;" for=""><span class="badge badge-dark"><span style="color:red">*</span>Account No:</span></h4>
            @error('dfile')
            <span class="invalid-feedback" role="alert">
              <strong>{{ $message }}</strong>
            </span>
            @enderror
          </div>
          <div class="meetingdatetext col-sm-12 col-md-3">
            <input name="accountn" id="accountn" oninput="this.className = ''" type="text" class="form-control  @error('age_group') is-invalid @enderror" placeholder="Account No" value="{{$formdrtcs->accountn}}" autocomplete="accountn" autofocus>
            @error('accountn')
            <span class="invalid-feedback" role="alert">
              <strong>{{ $message }}</strong>
            </span>
            @enderror
          </div>


          <div class="col-sm-12 col-md-3">
            <h4 style="text-align:left;" for=""><span class="badge badge-dark"><span style="color:red">*</span>Account Holder Name:</span></h4>
            @error('dfile')
            <span class="invalid-feedback" role="alert">
              <strong>{{ $message }}</strong>
            </span>
            @enderror
          </div>
          <div class="meetingdatetext col-sm-12 col-md-3">
            <input name="accounthn" id="accounthn" oninput="this.className = ''" type="text" class="form-control  @error('age_group') is-invalid @enderror" placeholder="Account Holder Name" value="{{$formdrtcs->accounthn}}" autocomplete="accountn" autofocus>
            @error('accountn')
            <span class="invalid-feedback" role="alert">
              <strong>{{ $message }}</strong>
            </span>
            @enderror
          </div>
        </div>

        <div class="row form-row">
          <div class="col-sm-12 col-md-5">
            <h4 style="text-align:left;" for=""><span class="badge badge-dark"><span style="color:red">*</span>Relationship With Account Holder:</span></h4>
            @error('dfile')
            <span class="invalid-feedback" role="alert">
              <strong>{{ $message }}</strong>
            </span>
            @enderror
          </div>
          <div class="meetingdatetext col-sm-12 col-md-3">
            <select class="dropdown" id="accountr" name="accountr" value="{{$formdrtcs->accountr}}" autocomplete="accountr">
              <option class="dropdown-item" value="NULL">Select relationship</option>
              <option class="dropdown-item" value="Self">Self</option>
              <option class="dropdown-item" value="Mother" {{($formdrtcs->accountr === 'Mother') ? 'Selected' : ''}}>Mother</option>
              <option class="dropdown-item" value="Father" {{($formdrtcs->accountr === 'Father') ? 'Selected' : ''}}>Father</option>
              <option class="dropdown-item" value="Brother " {{($formdrtcs->accountr === 'Brother') ? 'Selected' : ''}}>Brother</option>
              <option class="dropdown-item" value="Sister" {{($formdrtcs->accountr === 'Sister') ? 'Selected' : ''}}>Sister</option>
              <option class="dropdown-item" value="Son " {{($formdrtcs->accountr === 'Son') ? 'Selected' : ''}}>Son</option>
              <option class="dropdown-item" value="Daughter" {{($formdrtcs->accountr === 'Daughter') ? 'Selected' : ''}}>Daughter</option>
              <option class="dropdown-item" value="Husband" {{($formdrtcs->accountr === 'Husband') ? 'Selected' : ''}}>Husband</option>
              <option class="dropdown-item" value="Wife" {{($formdrtcs->accountr === 'Wife') ? 'Selected' : ''}}>Wife</option>
              <option class="dropdown-item" value="Grandparents" {{($formdrtcs->accountr === 'Grandparents') ? 'Selected' : ''}}>Grandparents</option>
            </select>
          </div>
        </div>



      </div>
      <!-- Preference Details -->

      <h6 style="text-align:center;color:#fff;" for=""><span><span style="color:red"></span><U><B>Note:</B>Preference will be given to those applicant who are not geting any Other facility from government:</U></span></h6>

      <!-- Residence -->
      <div class="form-row">
        <div class="col-sm-12 col-md-4">
          <label><U><B>Avail Any Government Service?</B></U>

        </div>
        <div class="meetingdatetext col-sm-12 col-md-6">



          <div class="form-check form-check-inline">


            <input class="form-check-input" onchange="yesnoCheck6(this);" name="gcp" type="radio" id="gcp" value="Yes" {{ $formdrtcs->gcp == 'Yes' ? 'checked' : '' }}autocomplete="Personal" autofocus>
            <label class="form-check-label" for="Yes">{{ __('Yes') }}</label>
          </div>


          <div class="form-check form-check-inline">
            <input class="form-check-input" onchange="yesnoCheck6(this);" name="gcp" type="radio" id="gcp" value="No" {{ $formdrtcs->gcp == 'No' ? 'checked' : '' }} autocomplete="Rented" autofocus>
            <label class="form-check-label" for="No">{{ __('No') }}</label>

          </div>
          @error('aid')
          <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
          </span>
          @enderror
        </div>
      </div>
      <div id="ifYes3" style="display:;border: 1px solid black;margin-left:10px;margin-right:10px;">
        <div class="form-row">
          <div class="col-4">
            <h4 style="text-align:left;" for=""><span class="badge badge-dark"><span style="color:red">*</span>Government Services :</span></h4>

          </div>
          <div class="col-4">


            <select oninput="this.className = ''" class="selectpicker" multiple data-live-search="true" id="gc" name="gc[]" value="" autocomplete="gc[]" autofocus>

              <option class="dropdown-item" value="Health_Card" {{ (str_contains($formdrtcs['gc'], 'Health_Card')) ? 'selected' : '' }}>Health Card</option>
              <option class="dropdown-item" value="Khidmat_Card" {{ (str_contains($formdrtcs['gc'], 'Khidmat_Card')) ? 'selected' : '' }}>Khidmat Card</option>
              <option class="dropdown-item" value="Government_Job " {{ (str_contains($formdrtcs['gc'], 'Government_Job')) ? 'selected' : '' }}>Government Job </option>
              <option class="dropdown-item" value="Ihsas_Program " {{ (str_contains($formdrtcs['gc'], 'Ihsas_Program')) ? 'selected' : '' }}>Ihsas Program</option>
              <option class="dropdown-item" value="BISP " {{ (str_contains($formdrtcs['gc'], 'BISP')) ? 'selected' : '' }}>BISP</option>
              <option class="dropdown-item" value="Bait-ul-Maal" {{ (str_contains($formdrtcs['gc'], 'Bait-ul-Maal')) ? 'selected' : '' }}>Bait-ul-Maal</option>
            </select>
          </div>
        </div>
      </div>

      <div class="row form-row">
        <div class="col-sm-12 col-md-5">
          <label><U><B>(In case of Not Availing Any Service Please Attach Affidavit)</B></U>
            @error('dfile')
            <span class="invalid-feedback" role="alert">
              <strong>{{ $message }}</strong>
            </span>
            @enderror
        </div>
        <div class="meetingdatetext col-sm-12 col-md-5">
          <a alt="" href="{{asset('/uploadfiles/Assistive'.$formdrtcs->afile)}}" target="_blank" rel="noopener noreferrer">{{$formdrtcs->afile}}</a>
          <input name="afile" id="afile" oninput="this.className = ''" type="file" class="form-control  @error('age_group') is-invalid @enderror" placeholder="Father_CNIC(without dashes)" value="{{ old('afile') }}" autocomplete="afile" autofocus accept=".png,.jpg,.jpeg,.pdf" onchange="validateFile(event, 'afile')">
          @error('dfile')
          <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
          </span>
          @enderror
        </div>
      </div>
      @endforeach
      <div style="overflow:auto;">
        <!-- Family Details -->
        <h6 style="text-align:center;color:#000;" for=""><span><span style="color:red"></span><U><B>Family Detail</B></U></span></h6>
        @foreach($drtcfamilies as $drtcfamilies)
        @if($formdrtcs->id ==$drtcfamilies->formdrtc_id)
        <div class="col-md-15" style="margin-left: 15px">
          <div class="table-responsive">
            <table id="test-table" class="table table-condensed">
              <thead>
                <tr>
                  <th style="color:#000;">Name</th>
                  <th style="color:#000;">Age</th>
                  <th style="color:#000;">Disable/Not Disable</th>
                  <th style="color:#000;">Monthly Income(If Earns)</th>
                  <th style="color:#000;">Relationship_with_Applicant</th>
                </tr>
              </thead>
              <input type="hidden" name='main_id[]' value="{{$drtcfamilies->id}}">
              <tbody id="test-body">
                <tr id="row0">
                  <td>
                    <input name='name1[]' id='name1[]' value="{{$drtcfamilies->name1}}" type='text' class='form-control' />
                  </td>
                  <td>
                    <input name='age1[]' id='age1[]' value="{{$drtcfamilies->age1}}" type='number' min="0" max="70" class='form-control input-md' />
                  </td>
                  <td>
                    <input name='disable1[]' id='disable1[]' value="{{$drtcfamilies->disable1}}" type='text' class='form-control input-md' />
                  </td>
                  <td>
                    <input name='monthly1[]' id='monthly1[]' value="{{$drtcfamilies->monthly1}}" type='integer' class='form-control input-md' />
                  </td>
                  <td>
                    <input name='relation1[]' id='relation1[]' value="{{$drtcfamilies->relation1}}" type='text' class='form-control input-md' />
                  </td>


                  <td>
                    <input style="color:#000;" class='delete-row btn btn-primary' type='button' value='Delete' />
                  </td>
                </tr>
              </tbody>
            </table>
            <input style="color:#000;" id='add-row' class='btn btn-primary' type='button' value='Add More Siblings' />
          </div>
        </div>
      </div>
      @endif
      @endforeach
      <div style="float:center;background-color:#000;">

        <button style="background-color:#000;color:#fff;" type="button button-large" id="submitt">Update</button>
      </div>
      </form>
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

</body>

</html>