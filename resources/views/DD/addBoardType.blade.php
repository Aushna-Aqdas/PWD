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
    <link
      rel="stylesheet"
      href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
    />
    <script
      src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
    ></script>
    <script
      src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
    ></script>
    <script
      src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
    ></script>
    {{-- dropdown --}}
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">
    <script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>
    {{-- dataTable --}}
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.js"></script>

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
    <div class="container-fluid">
        <div class="row d-flex justify-content-center" style="background-color: #6286c2">
                <div>
                    <form method="post" action="{{url('/BoardTypeSave')}}"  enctype="multipart/form-data" class="p-4 m-4" style="background-color: white; border-radius: 10px; display: inline-block;">
                        @csrf
                        <h1 class="text-center">ADD BOARD TYPES</h1>
                        <input type="hidden" id="user_id" name="user_id" value="{{ $user_id }}">
                        <input type="hidden" id="province_id" name="province_id" value="{{ $province_id }}">
                        <input type="hidden" id="district_id" name="district_id" value="{{ $district_id }}">
                            <div class="form-group">
                                <label for="mboards">DAB/TAB</label>
                                <div >
                                    <select class="form-control p-0"  id="board_tab"
                                        name="board_tab" style="height: 30px;">
                                        @foreach ($mboards as $mboard)
                                            <option value="{{ $mboard->id }}">
                                                {{ $mboard->name }}</option>
                                        @endforeach
                                    </select>
                                <div></div>
                            </div>
                        </div>
                        <div class="form-group">
                                    <label for="typeofd">Type of Disability</label>
                                    <select id="choices-multiple-remove-button" name="typeofd[]" class="form-control" placeholder="Select Type of Disability" multiple required>
                                        @foreach ($types as $type)
                                            <option value="{{$type->id}}">{{$type->name}}</option>
                                        @endforeach
                                    </select> 
                            <script>
                                $(document).ready(function(){
                                    var multipleCancelButton = new Choices('#choices-multiple-remove-button', {
                                    removeItemButton: true,
                                    maxItemCount:-1,
                                    searchResultLimit:-1,
                                    renderChoiceLimit:-1
                                    }); 
                                });
                            </script>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                    </div>
                </div>
                
                <div style="background-color: #6286c2">
                    <div class=" bg-light p-2">
                        <h2 class="text-center p-4">
                            Board with Selected Types
                        </h2>
                        <table id="table_id" class="table table-striped">
                            <thead class="thead-dark">
                                <tr>
                                    <th>TAB/DAB</th>
                                    <th>Type</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($boardtypes as $btype)
                                <tr>
                                    <td>
                                        {{$btype->name}}
                                        
                                    </td>
                                    <td>
                                        {{-- {{($btype->typeofd)}} --}}
                                        <?php 
                                            $ii = json_decode($btype->typeofd)[0];
                                            $array = implode(",",$ii);
                                            $delimiter = ',';
                                            $words = explode($delimiter, $array);
                                            
                                        ?>
                                        
                                        @foreach ($words as $word)
                                          @foreach ($types as $ty)
                                            @if ($ty->id == $word)
                                            {{$ty->name}}
                                              <br>
                                            @endif
                                          @endforeach
                                        @endforeach
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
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
    $(document).ready( function () {
        $('#table_id').DataTable();
    } );

    $(document).ready(() => {
      $(document.body).on("click", ".card[data-clickable=true]", (e) => {
        var href = $(e.currentTarget).data("href");
        window.location = href;
      });
    });
  </script>


@endsection
</x-app-layout>


