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
                    @foreach ($docprofiles as $docprofile)
                  <form class="form-register" id="form-register" action="{{ route('doctor-profile.update',$docprofile->id)}}" method="post" enctype="multipart/form-data">
                  @csrf
                  @method ('patch')
                  <div class="panel panel-primary mx-auto" style="width: 1000px; margin-top: 50px;">
                      <div class="panel-heading">
                          <h3 class="panel-title" style="text-align: center;">Medical Board Registration Form</h3>
                      </div>
                      
                       <input type="hidden" name="user_id"  value="{{$docprofile->user_id}}"> 
                  
                                  <input type="hidden"  name="requestfor" value="certificate">
                  <div class="col-md-8">
                    <div class="form-group">

  <b><label for="aprovince" >Medical Board Province:</label></b>&nbsp&nbsp
            
            @foreach ($provinces as $province)
      @if($docprofile->aprovince == $province->id)
      <u>{{$province->name}}</u>
       @endif
       @endforeach
            </div>
            <div class="form-group">
            <b><label for="adistrict" >Medical Board District:</label></b>&nbsp&nbsp
            @foreach ($districts as $district)
      @if($docprofile->adistrict == $district->id)
      <u>{{$district->name}}</u>
       @endif
       @endforeach
            </div>
            <div class="form-group">
            <b><label for="aboard" >Medical Board:</label></b>&nbsp&nbsp
            @foreach ($boards as $board)
      @if($docprofile->aboard == $board->id)
   <u>{{$board->name}}</u>
       @endif
       @endforeach
       
            </div>
           <div class="panel-body">
              
            <b><label for="limitap" >Add PWDs Limit(Number) For Coming Board:</label></b>&nbsp&nbsp
                       <input type="Number" required style="width: 50%" placeholder="Enter Limit in Numbers" class="form-control" id="limitap"  name="limitap" >
                          </div>
                  </div>
                 
                  
                      <div class="panel-body">
                      <div class="col-md-8">
                          <?php 
                          // $c=substr_count($docprofile->availabledate, ",");
                          
                          // $ad = $docprofile['availabledate'];
                         
                          // $arr =explode(",",$docprofile->availabledate);
                          // foreach ($arr as $k=>$v){
                            // etc.
                          ?>
                    
                        <div class="form-group">
                          <input type="text" class="form-control datetimepicker"  placeholder="Pick the date"  name="availabledate[]" value="{{$docprofile->availabledate}}">
                        </div>
                     <?php 
                    //  }
                      // echo ($explode);
                       ?>
                        </div>
                      @endforeach
                      <div class="col-md-4">
                        <button class="btn btn-primary add_field_button"><i class="fa fa-plus"></i> Add More</button>
                      </div>
                      <div class="input_fields_wrap">
                        <!-- Dynamic Fields go here -->
                      </div>
                    </div>
                    <p align="center"> <button type="submit"   class="btn btn-primary button button1" style="color: white;" >Submit Form</button>
                                      </p>
                  </div>
                  
                  </form>
                 
                  <script>
                  //Dynamic Datepicker Fields
                  $('body').on('focus',".datetimepicker", function(){
                      $(this).datetimepicker(
                        {
                          format:'YYYY-MM-DD HH:mm A',
                        }
                      );
                  });
                  
                  $(document).ready(function() {
                      var max_fields      = 15; //maximum input boxes allowed
                      var wrapper         = $(".input_fields_wrap"); //Fields wrapper
                      var add_button      = $(".add_field_button"); //Add button ID
                      
                      var x = 1; //initlal text box count
                      $(add_button).click(function(e){ //on add input button click
                          e.preventDefault();
                          if(x < max_fields){ //max input box allowed
                              x++; //text box increment
                              $(wrapper).append('<div class="input-line-control removeMe"><div class="col-md-8"><div class="form-group"><input type="text" name="availabledate[]" class="form-control datetimepicker" placeholder="Pick the date"></div></div><div class="col-md-4"><button class="btn btn-danger remove-date"><i class="fa fa-remove"></i>Remove</button></div></div>'); //add input box
                          }
                      });
                      
                      $(wrapper).on("click",".remove-date", function(e){ //user click on remove text
                          e.preventDefault(); $(this).closest('div.removeMe').remove(); x--;
                      })
                  });
                  
                  </script>
                  
                  
                  </body>
                  </html>
            @endsection
                        </div>
                      
                    </div>
                </div>
                
            
            
            
            </x-app-layout>
            
  
  @csrf
  
  