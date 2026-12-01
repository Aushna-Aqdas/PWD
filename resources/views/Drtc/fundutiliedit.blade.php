<x-app-layout>

    <x-slot name="header" >

        <h2 class="font-semibold text-xl text-gray-800 leading-tight" style="background-color: #0E3E65">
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
        <title>DPMIS</title>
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
          src="//ajax.googleapis.com/ajax/libs/jquery/2.0.3/jquery.min.js"></script>

           <!-- Google tag (gtag.js) -->
     <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
     <script>
       window.dataLayer = window.dataLayer || [];
       function gtag(){dataLayer.push(arguments);}
       gtag('js', new Date());
       gtag('config', 'G-MEJMNHHFKH');
     </script>
<style>
    label{
        font-weight: bold;
    }
    </style>
    <body>
        @foreach ($data as $data)
            
        {{-- @endforeach --}}
        <div class="container-fluid">
            <div class="row mt-sm-5 d-flex justify-content-center align-items-end" style="">
                <div class="col-sm-9">
                    <div class="card" style="box-shadow:  5px 5px 15px 0px #dad8d8">
                        
                        <div class="card-body">
                            <div class="row d-flex justify-content-center mt-3 mb-5">
                                <h1 class="" style="text-align:center">FUNDS UTILIZATION FORM</h1>
                            </div>
                            <form action="/fundutiliupdate/{{$data->id}}" method="POST">
                                @csrf
                            <div class="row d-flex justify-content-center">
                                <div class="col-md-2">
                                    <label for="" class="ml-3">Total Balance:</label>

                                </div>
                                
                                <div class="col-md-4 mb-5 d-flex">
                                    
                                    <input class="form-control" name="current_balance" type="text" id="tamount" readonly  value="{{$current_balance->currentbalance}}" >
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        
                                            <input type="hidden" name="balance" value="0">
                                        @if($data->id == 1 || $data1 == null  )
                                        <label for="email">Balace since 30-06-2019:</label>
                                        <input type="number" id="balance" value="{{$data->balance}}" name="balance" class="form-control">
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="email">Profits:</label>
                                       <input class="form-control" type="number" value="{{$data->profit}}" id="profit" name="profit">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="email">Date:</label>
                                       <input class="form-control" type="date" value="{{$data->date}}" id="date" name="date">
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3 d-flex justify-content-center">
                                <div class="col-6 ">
                                    <button class="btn btn-lg btn-primary w-100" type="submit">Submit</button>
                                </div>
                            </div>
                        </form>
                            
                         
                        
                        </div>
                    </div>
                </div>
            </div>
            
  </div>

    </body>
    <script>
        $(document).ready(function(){
            var amount = parseInt('<?php echo $data->profit ?>')

            var balance = parseInt('<?php echo $data->balance ?>')
            var tamount = parseInt($('#tamount').val());
            var profit = 0;
            var tbalance = 0;
            var sub = 0;
            var sub1 = 0;
            var sum = 0;
            var sum1 = 0;
            console.log(typeof(tbalance))
            $('#profit').change(function(){
                 profit = parseInt($('#profit').val());
                sub = 0;
                sum = 0;
           
               if(profit > amount){
                   console.log(sum,tamount,amount)
                sum = (profit - amount)
                console.log(sub1,sum1)
                $('#tamount').val(tamount - sub1 + sum1 + sum )
            }
            else if(profit < amount){
                
                console.log(sub1,sum1)
                sub = (amount - profit);
                   $('#tamount').val(tamount - sub1 + sum1 - sub)

               }
            else if(profit == amount){
                $('#tamount').val(tamount - sub1 + sum1)
            }
               
            });
            $('#balance').change(function(){
             tbalance = parseInt($('#balance').val());
                sub1 = 0;
                sum1 = 0;
               if(tbalance > balance){
                  
                sum1 = (tbalance - balance)
                $('#tamount').val(tamount + sum - sub  + sum1)
            }
            
            else if(tbalance < balance){
                sub1 = (balance - tbalance)
                console.log(sub1,tbalance,balance)
                $('#tamount').val(tamount + sum - sub - sub1)
                
            } 
            else if(tbalance == balance)
            $('#tamount').val(tamount + sum - sub )
            });
            
                

        });
    </script>
    @endforeach
@endsection
</x-app-layout>


