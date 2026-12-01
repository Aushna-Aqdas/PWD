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

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>


  <style>

            .table td,
.table th {
    vertical-align: middle;
}

.btn-warning {
    white-space: nowrap;
}

@media (max-width: 768px) {

    .card-body {
        padding: 10px;
    }

    h2 {
        font-size: 20px !important;
    }

    .btn {
        font-size: 12px;
        padding: 5px 8px;
    }

    .table {
        font-size: 12px;
    }
}

@media (max-width: 576px) {

    h2 {
        font-size: 18px !important;
    }

    .table {
        font-size: 11px;
    }

    .btn {
        font-size: 11px;
        padding: 4px 6px;
    }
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
.grey-background {
  background-color: grey;
}
  </style>
</head>
<body>

<?php
$i = 1;
?>



<div class="container-fluid">
<div class="card mb-4">
  <div class="card-body">
      <!-- Grid row -->
      <div class="row">

        @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
          <!-- Grid column -->
          <div  class="col-md-12">
              <h2 class="pt-3 pb-4 text-center font-bold font-up danger-text">Registered Applicants</h2>
          </div>
          <!-- Grid column -->
      </div>
      <!-- Grid row -->
         <!------------->

       <!------------->
                <div class="table-responsive">

      <table  id="applicantTable" class="table table-bordered red-border text-center">
          <thead>
              <tr style="background-color:#6286C2;color:white;">
                  <th>#</th>
                  <th>Full Name</th>
                  <th>CNIC</th>
                  <th>Age</th>
                  <th>District</th>
                  <th>Tehsil</th>
                  <th>Address</th>
                  <th>Applicant Type</th>
                  <th style="width:120px;">Reg. Date</th>
                  <th>Assign Task To</th>
                  <th>Action</th>

              </tr>
          </thead>


<tbody>


  @forelse($pwd as $dds)

             {{-- @if($dds->pwds_swoname == null) --}}
<tr class="{{ $dds->attachment_status == '1' ? 'grey-background' : '' }}">
      <td>{{$i}}</td>

      <td>
        @if($dds->uid)
            <a href="/cmpapplidetail/{{$dds->uid}}">
                {{$dds->bride_name}}
            </a>
        @else
        {{$dds->bride_name}}
        @endif
    </td>

      <td>{{$dds->bride_cnic}}</td>
      <td>{{$dds->bage}}</td>

<td>
      {{$dds->dname}}

  </td>

<td>
{{$dds->tehsil}}
</td>


                  <td>{{$dds->braddress}}</td>

<td>
                   {{$dds->selectone}} </td>

                   <td>
                    {{ \Carbon\Carbon::parse($dds->created_at)->format('Y-m-d') }}
                </td>

      <td>

       <form action="{{ url('/updatemkbdata') }}" method="POST">
        @csrf
              <input type="hidden" name="id" value="{{$dds->mid}}" >

              <input type="hidden" name="name" value="{{$dds->bride_name}}" >
            <input type="hidden" name="cnic" value="{{$dds->bride_cnic}}" >
            <input type="hidden" name="phone" value="{{$dds->phone}}" >
            <input type="hidden" name="gender" value="{{$dds->gender}}" >
            <input type="hidden" name="email" value="{{$dds->email}}" >

              <input type="hidden" id="age" name="age" value="{{$dds->bage}}" >
              <input type="hidden" id="district" name="district" value="{{$dds->did}}" >
              <input type="hidden" id="tehsil" name="tehsil" value="{{$dds->tehsil_id}}" >
            <input type="hidden" id="address" name="address" value="{{$dds->braddress}}" >
              <input type="hidden" id="selectone" name="selectone" value="{{$dds->selectone}}" >
                <input type="hidden" id="dob" name="dob" value="{{$dds->dob}}" >

          <select id="swoid" name="swoid" >
              <option value="">SWD Officer</option>
              @foreach ($swds as $swd)

              <option  id="swoid" name="swoid"  value="{{$swd->id}}">{{$swd->name}}</option>

               @endforeach
              </select>
            </td>



      <td>

                       @if(isset($dds->swoid) == null)
      <input class="button" type="submit" style="background-color:goldenrod;border-radius:10px; padding: 3px;color:white">

      @else

      <input class="btn btn-primary" type="submit" value="Re-Assign" style="border-radius:10px; padding: 3px;color:white">

@endif


  </td>


</form>

<?php $i++; ?>

          </div>
      </td>

  </tr>



  @empty

<li>No data found</li>
@endforelse

                      </tbody>

                  </table>
                </div>

              </div>
          </div>


</p>

<script>
$(document).ready(function () {

    $('#applicantTable').DataTable({

        pageLength: 10,


        lengthMenu: [
            [10, 25, 50, 100],
            [10, 25, 50, 100]
        ],

        searching: true,

        ordering: true,

        paging: true,

        info: true,

        responsive: true,

        language: {
            search: "Search Applicant:",
            zeroRecords: "No matching record found",
            info: "Showing _START_ to _END_ of _TOTAL_ records",
            infoEmpty: "No records available",
            paginate: {
                first: "First",
                last: "Last",
                next: "Next",
                previous: "Previous"
            }
        }
    });

});
</script>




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


@endsection
</x-app-layout>
