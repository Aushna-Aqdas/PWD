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
        <div class="container-fluid">
            <div class="row mt-sm-5 d-flex justify-content-center align-items-end" style="">
                <div class="col-sm-9">
                    <div class="card" style="box-shadow:  5px 5px 15px 0px #dad8d8">
                        
                        <div class="card-body">
                            <div class="row d-flex justify-content-center mt-3 mb-5">
                                <h1 class="" style="text-align:center">FUNDS ALLOCATION FORM</h1>
                            </div>
                            {{-- <div class="row d-flex justify-content-center">
                                <div class="col-md-2">
                                    <label for="" class="ml-3">Total Balance:</label>

                                </div>
                                <div class="col-md-4 mb-5 d-flex">
                                     <input class="form-control" type="text" name="remaining_fund" id="tamount" readonly value="1000000" > 
                                </div>
                            </div> --}}
                                    @foreach ($utili as $utili)
                                    <form action="/fundupdate/{{$utili->id}}" method="POST" id="form">
                                        @csrf
                            <input type="hidden" name="fund" value="{{$utili->amount}}">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="email">Divisions:</label>
                                        <select name="Division" id="Division" class="form-control">
                                            <option value="" disabled selected>Select Division</option>
                                            <?php 
                                            
                                            $div = App\Models\BDivision::all();
                                            
                                            ?>
                                        
                                        @foreach ($div as $divi )
                                        <option {{$utili->Division == $divi->id ? 'selected' : ''}} value="{{$divi->id}}" >{{$divi->name}}</option>
                                        @endforeach
                                    </select>  
                                </div>
                            </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="email">Districts:</label>
                                        <select name="District" id="District" class="form-control">
                                            <option  value="" >Select District</option>
                                            
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="email">Allocate Amount:</label>
                                        <input type="number" class="form-control" value="{{$utili->amount}}" id="amount" placeholder="Enter Amount" name="amount">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="email">Date:</label>
                                        <input type="date" class="form-control" value="{{$utili->date}}" id="date" placeholder="Enter Amount" name="date">
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3 d-flex justify-content-center">
                                <div class="col-6 ">
                                    <button class="btn btn-lg btn-primary w-100" id="submit">Submit</button>
                                </div>
                            </div>
                        </form>
                       
                            
                        
                         
                        
                        </div>
                    </div>
                </div>
            </div>
            
  </div>

    </body>
    {{-- <script>

        var amount = document.getElementById('amount');
        var tamount = document.getElementById('tamount');
        var prevamount = tamount.value;
        var btn = document.getElementById('submit');
        
        var some = '<?php echo $utili->amount  ?>'
        
        btn.addEventListener("click",(e)=>{
            var amount = document.getElementById('amount');
        var tamount = document.getElementById('tamount');
        if(Number(tamount.value) < Number(amount.value)){
            alert("Allocation amount is exceeding. Please Enter Amount Less Than Total Balance");
        }else{
            document.getElementById('form').submit();
        }
        
        });
        amount.addEventListener("change",(e)=>{
            number = Number(some);
           console.log(number,amount.value);
            if(Number(number) > Number(amount.value)){
                
                

                tamount.value = Number(prevamount) + (number - Number(amount.value));
            }
                
            
            if(Number(number) < Number(amount.value)){
                if(Number(amount.value) > Number(tamount.value) ){
                console.log(amount.value,tamount.value);
            }else{  
                
                tamount.value = (Number(prevamount) + number) - Number(amount.value);
            }

        }
        if(Number(number) == Number(amount.value)){
            tamount.value = prevamount;
        }

        });
    </script> --}}
     <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script>
        $(document).ready(function(){
            var array = $('#Division').val();
         $('#Division').change(function(e){
             array = $('#Division').val();
                
             
            $.ajax({
                        url: "{{url('submitdata')}}",
                        type: "POST",
                        data: {
                            date:array,
                            _token: '{{csrf_token()}}'
                        },
                        dataType: 'json',
                        success: function (result) {
                            console.log(result);
                            $('#District').html('<option value="">Select Related District</option>');
                            $.each(result.state,function (key, value) {
                                $("#District").append('<option value = "'+ value.id + '">'+ value.name + '</option>');
                            });
                            
                        }
                    });
                });

                
                var some  = '<?php echo $utili->District  ?>'
              
             
             $.ajax({
                         url: "{{url('submitdata')}}",
                         type: "POST",
                         data: {
                             date:array,
                             _token: '{{csrf_token()}}'
                         },
                         dataType: 'json',
                         success: function (result) {
                             console.log(result);
                             $('#District').html('<option value="">Select Related District</option>');
                             $.each(result.state,function (key, value) {
                               
                                 $("#District").append('<option '+( value.id == some ? 'selected' : '') + ' value = "'+ value.id + '">'+ value.name + '</option>');
                             });
                             
                         }
                     });     
        });
        </script>
    
    @endforeach
@endsection
</x-app-layout>


