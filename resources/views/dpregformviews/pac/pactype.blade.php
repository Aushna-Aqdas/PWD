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
                    <form method="post" action="{{url('store_pactype')}}" class="p-4 m-4" style="background-color: white; border-radius: 10px; display: inline-block;">
                        @csrf
                        <input type="hidden" id="user_id" name="user_id" value="{{$id}}">
                        <h1 class="text-center">PAC Form</h1>
                        <div class="form-group">
                        <label for="name">Name </label>
                        <input type="text" value="{{$user->name}}" class="form-control" id="name" name="name" readonly>
                        </div>
                        <div class="form-group">
                            <label for="pmdc">PMDC</label>
                            <input type="text" class="form-control" id="pmdc" name="pmdc" required>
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

   <!-- Google tag (gtag.js) -->
   <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
   <script>
     window.dataLayer = window.dataLayer || [];
     function gtag(){dataLayer.push(arguments);}
     gtag('js', new Date());
     gtag('config', 'G-MEJMNHHFKH');
   </script>


@endsection
</x-app-layout>


