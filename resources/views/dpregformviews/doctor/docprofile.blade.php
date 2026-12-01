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
                <form class="form-register" id="form-register" action="{{ route('doctor-profile.store')}}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="panel panel-primary mx-auto" style="width: 1000px; margin-top: 50px;">
                    <div class="panel-heading">
                        <h3 class="panel-title" style="text-align: center;">Medical Board Registration Form</h3>
                    </div>
                    {{-- <input type="hidden" name="pwdpinfos_id" value="{{$pwdpinfo->id}}"> --}}
                
                   
                                <input type="hidden"  name="pwdpinfos_id" value="{{$pwdpinfo->id}}">
                                {{-- <input type="hidden"  name="docprofile_id" value="{{$docprofiles->id}}"> --}}
                                <input type="hidden"  name="requestfor" value="certificate">
                <div class="col-md-8">
                  <div class="form-group" style="margin-top: 10px;">
                <label for="aprovince" class="required">Province</label>
                <select style="width: 50%" class="form-control" id="aprovince" name="aprovince">
                <option value="">Select Province</option>
                @foreach (App\Models\Province::all() as $key => $value)
                @if ($value->id == 1)
                <option value="{{ $value->id }}">{{ $value->name }}</option>
                @endif
                @endforeach
                </select>
                </div>
                </div>
                <div class="col-md-8">
                      <div class="form-group">
                <label for="adistrict" class="required">Select District</label>
                <select style="width: 50%" class="form-control" id="adistrict" name="adistrict">
                </select>
                </div>
                </div>
                <div class="col-md-8">
                      <div class="form-group">
                <label for="aboard" class="required">Select Medical Board </label>
                <select  style="width: 50%"class="form-control" id="aboard" name="aboard">
                </select>
                </div>
                </div>
                <div class="col-md-8">
                      <div class="form-group">
               <label for="limitap" class="required"> Add PWDs Limit(Number) For coming Board:</label>
                <input type="text"  required placeholder="Enter Limit in Numbers" style="width: 50%"class="form-control" id="limitap" name="limitap">
                
                </div>
                </div>
                <div class="panel-body">
                    <div class="col-md-8">
                      <div class="form-group">
                        <select style="width: 50%" class="form-control" id="boardnum" name="boardnum">
                <option value="">Select board num</option>
                 <option value="Board 0">Board 0</option>
                <option value="Board 1">Board 1</option>
                <option value="Board 2">Board 2</option>
                <option value="Board 3">Board 3</option>
                <option value="Board 4">Board 4</option>
                                  
                </select>
                      </div>
                    </div>
                    <div class="panel-body">
                    <div class="col-md-8">
                      <div class="form-group">
                        <input type="text" class="form-control datetimepicker"  placeholder="Pick the date"  name="availabledate[]">
                      </div>
                    </div>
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
                              $(document).ready(function() {
                              $('#aprovince').on('change', function() {
                              var province_id = this.value;
                              $("#adistrict").html('');
                              $.ajax({
                              url:"{{url('get-bdistricts-by-province')}}",
                              type: "POST",
                              data: {
                              province_id: province_id,
                              _token: '{{csrf_token()}}'
                              },
                              dataType : 'json',
                              success: function(result){
                              $('#adistrict').html('<option value="">Select District</option>');
                              $.each(result.bdistricts,function(key,value){
                              $("#adistrict").append('<option value="'+value.id+'">'+value.name+'</option>');
                              });
                              $('#aboard').html('<option value="">Select District First</option>');
                              }
                              });
                              });
                              $('#adistrict').on('change', function() {
                              var bdistrict_id = this.value;
                              $("#aboard").html('');
                              $.ajax({
                              url:"{{url('get-mboards-by-bdistrict')}}",
                              type: "POST",
                              data: {
                              bdistrict_id: bdistrict_id,
                              _token: '{{csrf_token()}}'
                              },
                              dataType : 'json',
                              success: function(result){
                              $('#aboard').html('<option value="">Select Medical Board</option>');
                              $.each(result.mboards,function(key,value){
                              $("#aboard").append('<option value="'+value.id+'">'+value.name+'</option>');
                              });
                              }
                              });
                              });
                              });
                              </script>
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

