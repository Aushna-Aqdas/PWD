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

      {{-- <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="https://unpkg.com/tailwindcss@1.9.6/dist/tailwind.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    </head>


      <div class="container"style="">

      <div class="bg-white m-3 p-3" style="">&nbsp;


      <div class="row">
<div class="col-2"></div>
          <div class="col" >


          <a href="{{ route('pwdboard') }}" ><img src="{!! asset('icondashboard/rform.png') !!}" alt="unnamed" class="img" style="width:45%"></a>
          <h5 style="">Registration Form</h5>

</div>
<div class="col-2"></div>
<div class="col" >
  <label> DD </label>
<a href="{{ route('appointment') }}" ><img src="{!! asset('icondashboard/pwddetail.png') !!}" alt="checklist" class="img" style="width:45%"></a>
<h5 style="">&nbsp; &nbsp; PWD'S Details</h5>


</div>

</div>


<div class="row">
<div class="col-2"></div>
<div class="col" >


<a href="{{ route('appointment') }}"><img src="{!! asset('icondashboard/appointment.png') !!}" alt="registered" class="doc" style="width:42%"></a>
<h5 style="">Appointment Form</h5>

</div>
<div class="col-2"></div>
          <div class="col" >


          <a href="{{ route('appointmentdetail') }}"> <img src="{!! asset('icondashboard/appointmentdetail.png') !!}" alt="rejected" class="img" style="width:42%;"></a>
          <h5 style="">Appointment Detail</h5>

</div>




</div>





      </div>
    </div>
  </div>
</div>
</div> --}}

  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Deputy Director</title>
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
  <div class="container mt-4" >
<div class="card mb-4">
    <div class= "card-body">

        <div class="row">

            <div class="col-md-12">
                <h2 class="pt-3 pb-4 text-center font-bold font-up danger-text">Applicant Information</h2>
            </div>
        </div>



            </div>

            <div class="row">
        <div class="col-lg-12 margin-tb">

            <div class="pull-right">
                <a class="btn btn-primary" href="/inverify"> Back</a>
            </div>
        </div>
    </div>
    <form action="" method="get">
    	@csrf
         @method('PUT')
    <!-- <div class="row"> -->
           <!------------->
        <table class="table table-bordered red-border text-center">
                <thead>
                    @foreach ($pw as $pwds)
                <input type="hidden" name="user_id" id="user_id" value="{{$pwds->user_id}}" >
                <input type="hidden" name="d_id" id="d_id" value="{{$pwds->d_id}}" >

                </tr>

                <tr style="background-color:#6286C2">
                     <th style="text-align:left;color:white;">Applicant Information</th>
                     <th style="text-align:left;color:white;">Details</th>
                </tr>
                @if(!empty($pwdpinfo))
                         <tr>
                              <th style="text-align: left;">Profile Image</th>
                              <td><img src="/uploads/profileimg/{{$pwds->image}}" alt="Image {{$pwds->image}}" style="max-width:100px;" /></td>
                              <!-- <th style="text-align: left;">{{$pwds->image}}</th> -->
                         </tr>

                         @else
                         <tr>
                              <th style="text-align: left;">Profile Image</th>
                              <!-- <a id="image" alt="" href="{{asset('uploads/profileimage/'.$pwds->image)}}" target="_blank" rel="noopener noreferrer">{{$pwds->image}}</a>  -->
                              <td><img src="/uploads/profileimg/{{$pwds->image}}"  alt="Image {{$pwds->image}}" style="max-width:100px;" /></td>
                              <!-- <th style="text-align: left;">{{$pwds->image}}</th> -->
                         </tr>


                         @endif


                <tr>
                     <th style="text-align: left;">Registration Number</th>
                     <th style="text-align: left;">{{$pwds->mention}}</th>
                </tr>

                <tr>
                     <th style="text-align: left;">Full Name</th>
                     <th style="text-align: left;">{{$pwds->fullname}}</th>
                </tr>
                <tr>
                     <th style="text-align: left;">Date of Birth</th>
                     <th style="text-align: left;">{{$pwds->dob}}</th>
                </tr>
                <tr>
               <th style="text-align: left;">Age</th>
               <th style="text-align: left;" id="result" ></th>
                </tr>
                <tr>
                     <th style="text-align: left;">Gender</th>
                     <th style="text-align: left;">{{$pwds->gender}}</th>
                </tr>
                <tr>
                     <th style="text-align: left;">Father Name</th>
                     <th style="text-align: left;">{{$pwds->fname}}</th>
                </tr>
                <tr>
                     <th style="text-align: left;">Email</th>
                     <th style="text-align: left;">{{$pwds->email}}</th>
                </tr>
                <tr>
                     <th style="text-align: left;">Contact Number</th>
                     <th style="text-align: left;">{{$pwds->contact}}</th>
                </tr>
                <tr>
                     <th style="text-align: left;">Residential Address</th>
                     <th style="text-align: left;">{{$pwds->raddress}}</th>
                </tr>
                <tr>
                     <th style="text-align: left;">Permanent Address</th>
                     <th style="text-align: left;">{{$pwds->paddress}}</th>
                </tr>

                <tr>
                     <th style="text-align: left;">Postal Code</th>
                     <th style="text-align: left;">{{$pwds->postalcode}}</th>
                </tr>
                <tr>
                     <th style="text-align: left;">District</th>
                     @foreach (App\Models\Bdistrict::all() as $key => $value)
                     @if($pwds->district == $value->id)
                     <th style="text-align: left;">{{$value->name}}</th>
                     @endif
                    @endforeach
                </tr>
                <tr>
                     <th style="text-align: left;">CNIC/B-Form</th>
                     <th style="text-align: left;">{{$pwds->cnic}}</th>
                </tr>
                <tr>
                     <th style="text-align: left;">Disability Type</th>
                     <th style="text-align: left;">{{$pwds->dtype}}</th>
                </tr>
                <!-- <tr>
                     <th style="text-align: left;">Product</th>
                     @foreach ($product as $key => $value)
                     @if($pwds->product == $value->id)
                     <th style="text-align: left;">{{$value->name}}</th>
                     @endif
                    @endforeach
                </tr> -->


                <tr>
                     <th style="text-align: left;">Any additional Information</th>
                     <th style="text-align: left;">{{$pwds->addition}}</th>
                </tr>
                <tr>
                     <th style="text-align: left;">If Yes, Product Comments</th>
                     <th style="text-align: left;">{{$pwds->productcomments}}</th>
                </tr>
                <tr>
                     <th style="text-align: left;">Applicant Occupation</th>
                     <th style="text-align: left;">{{$pwds->occupation}}</th>
                </tr>
                <tr>
                     <th style="text-align: left;">Family Monthly Income</th>
                     <th style="text-align: left;">{{$pwds->income}}</th>
                </tr>

                    <!-----------------------swo questions--------------------------->

           <tr style="background-color:#6286C2">
                     <th style="text-align:left;color:white;">Check Points of SWO</th>
                     <th style="text-align:left;color:white;">Details</th>
                </tr>
           <tr>

            @foreach ($swd as $swddata)


                     <th style="text-align: left;">a. Is he/she is a Persons with Disability?</th>
                     <th style="text-align: left;">{{$swddata->a}}</th>

                </tr>
                <tr>
                     <th style="text-align: left;">b. Is the Address verified through location?</th>
                     <th style="text-align: left;">{{$swddata->b}}</th>
                </tr>
                <tr>
                     <th style="text-align: left;">c. Does the type of disability mentioned in the application match with disability on ground?</th>
                     <th style="text-align: left;">{{$swddata->c}}</th>

                </tr>
                <tr>
                     <th style="text-align: left;">d. Is the need of Assistive Device given in the appication form is verified? </th>
                     <th style="text-align: left;">{{$swddata->d}}</th>
                </tr>
                <tr>
                     <th style="text-align: left;">e. Is the Disability Registration No./PCRDP No. given in the application is verified?</th>
                     <th style="text-align: left;">{{$swddata->e}}</th>
                </tr>

                <tr>
                     <th style="text-align: left;">SW Officer Name</th>
                     <th style="text-align: left;">{{$swddata->swoname}}</th>

                </tr>
                <tr>
                   <th style="text-align: left;">SWO Remarks</th>
                  <th style="text-align: left;">{{$swddata->swocomments}}</th>
                  </tr>

                  @endforeach
            <!-------------------------------------------------->
                <tr style="background-color:#6286C2">
                     <th style="text-align:left;color:white;">DD Remarks after Verification:</th>
                     <th style="text-align:left;color:white;"></th>
                </tr>
                <tr  style="background-color:#c5f0ee">
                {{-- <input type="hidden" name="status" id="status" value="{{$swd->ddverify}}" > --}}
                     <th style="text-align: left;">Applicant Status</th>
                     <th style="text-align: left;">{{$pwds->ddverify}}</th>
                </tr>
                <tr  style="background-color:#c5f0ee">
                {{-- <input type="hidden" name="product" id="comments" value="{{$swd->comments}}" > --}}
                     <th style="text-align: left;"> DD Comments</th>
                     <th style="text-align: left;">{{$pwds->comments}}</th>
                </tr>
           </thead>

           @endforeach
            <!-------------------------------------------------->

  </table>


</form>
  </div>
         </div>
            </div>
            </div>
            <div class="box" style="background-color: white">
        <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" />
        <small style="margin-top: 15px"><b>A Project of Government of Punjab</b></small>
        <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" />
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

         var pw = <?php print_r(json_encode($pw)) ?>;

         $.each(pw, function(index, value) {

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

         </script>

@endsection


</x-app-layout>
