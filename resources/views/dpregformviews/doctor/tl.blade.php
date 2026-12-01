<x-app-layout>
  <x-slot name="header">
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
          {{ __('')}}
      </h2>
      
  <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
          <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
              <x-jet-welcome />
              @section('content')
              <head>
                <meta charset="utf-8">
                
                
                 <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" rel="stylesheet">
                    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.css" integrity="sha256-b5ZKCi55IX+24Jqn638cP/q3Nb2nlx+MH/vMMqrId6k=" crossorigin="anonymous" />
                    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
                    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.26.0/moment.min.js"></script>
                    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js" integrity="sha256-5YmaxAwMjIpMrVlK84Y/+NjCpKnFYa8bWWBbUHSBGfU=" crossorigin="anonymous"></script>
                     <!-- Google tag (gtag.js) -->
                     <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
                     <script>
                       window.dataLayer = window.dataLayer || [];
                       function gtag(){dataLayer.push(arguments);}
                       gtag('js', new Date());
                       gtag('config', 'G-MEJMNHHFKH');
                     </script>
                <style>
                .myDate{
                  margin: 10px 0 10px 0;	
                }
                </style>
                </head>
                <body> 
                <form class="form-register" id="form-register" action="/tldatastore" method="post" enctype="multipart/form-data">
                @csrf
                <div class="panel panel-primary mx-auto" style="width: 1000px; margin-top: 50px;">
                    <div class="panel-heading">
                        <h3 class="panel-title" style="text-align: center;">Tevta and Labour</h3>
                    </div>
                    <div class="panel-body">
                <div class="col-md-8">
                      <div class="form-group">
                <label for="tevta" class="required">TEVTA</label>
                <br>
                <label for="tevta" class="required">Yes</label>
                <input  id="tevta" name="tevta" type="checkbox"  onclick="onlyOne(this)" value="Yes">
                <label for="tevta" class="required">No</label>
<input id="tevta" name="tevta" type="checkbox"  onclick="onlyOne(this)" value="No">

                
                
                </div>
                </div>
                <div class="col-md-8">
                      <div class="form-group">
                      <label for="tevta" class="required">Labor</label>
                <br>
                <label for="labor" class="required">Yes</label>
                <input  id="labor" name="labor" type="checkbox"  onclick="onlyne(this)" value="Yes">
                <label for="labor" class="required">No</label>
<input id="labor" name="labor" type="checkbox"  onclick="onlyne(this)" value="No">
                
                
                </div>
                </div>
                    
                  <p align="center"> <button type="submit"   class="btn btn-primary button button1" style="color: white;" >Submit Form</button>
                                    </p>
                
                                    </div>
                </form>
               <script>
                function onlyOne(checkbox) {
    var checkboxes = document.getElementsByName('tevta')
    checkboxes.forEach((item) => {
        if (item !== checkbox) item.checked = false
    })
}
function onlyne(checkbox) {
    var checkboxes = document.getElementsByName('labor')
    checkboxes.forEach((item) => {
        if (item !== checkbox) item.checked = false
    })
}
                </script>
           
                
                </body>
                </html>
          @endsection
                      </div>
                    
                  </div>
              </div>
              
          
          
          
          </x-app-layout>
          

@csrf

