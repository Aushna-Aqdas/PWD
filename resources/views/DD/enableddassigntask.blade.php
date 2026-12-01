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

  <?php
 $i = 1;
?>


<div class="container-fluid">
<div class="card mb-4">
    <div class="card-body">
        <!-- Grid row -->
        <div class="row">
            <!-- Grid column -->
            <div  class="col-md-12">
                <h2 class="pt-3 pb-4 text-center font-bold font-up danger-text">Registered Applicants</h2>
            </div>
            <!-- Grid column -->
        </div>
        <!-- Grid row -->
           <!------------->

         <!------------->
        <table class="table table-bordered red-border text-center">
            <thead>
                <tr style="background-color:#6286C2;color:white;">
                    <th>#</th>
                    <th>Full Name</th>
                    <th>CNIC</th>
                    <th>PCRDP</th>
                    <th>District</th>
                    <th>Tehsil</th>
                    <th>Address</th>
                    <th>Product</th>
                    <th>Assign Task To</th>
                    <th>Action</th>

                </tr>
            </thead>


<tbody>


    @forelse($pwd as $dds)

           <form action="/enableupdateswoname/{{$dds->pid}}" method="post">
               @csrf

               @if($dds->pwds_swoname == null)
<tr>
        <th>{{$i}}</th>

        <td>{{$dds->fullname}}</td>

        <td>{{$dds->cnic}}</td>
        <td>{{$dds->mention}}</td>

<td>
        @foreach ($districts as $key => $value)
        @if($dds->district == $value->id)
        {{$value->dis_name}}
        @endif
       @endforeach

     </td>

<td>
       @foreach ($tehsil as $key => $value)
                     @if($dds->tehsil == $value->id)
                     {{$value->tehsil_name}}
                     @endif
                    @endforeach
                  </td>


                    <td>{{$dds->raddress}}</td>

<td>
 @foreach ($product as $key => $value)
                     @if($dds->product == $value->id)
                     {{$value->name}}
                     @endif
                    @endforeach
                  </td>

        <div>
        <td>


            <select id="swoname" name="swoname" >
                <option value="">SWD Officer</option>
                @foreach ($swds as $swd)

                <option  id="swoname" name="swoname"  value="{{$swd['name']}}">{{ $swd['name']}}</option>
                 @endforeach
                </select>


        <td>
        <input class="button" type="submit" style="background-color:goldenrod;border-radius:10px; padding: 3px;color:white">
    </td>

{{-- <a href="">
<button class="button" style="background-color:goldenrod;border-radius:10px; padding: 3px;color:white" >Assign Task To</button></a> --}}
 <?php $i++; ?>
@endif
</form>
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


</p>
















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
