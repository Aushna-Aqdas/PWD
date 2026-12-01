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
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('css/Bootstrap1.css')}}">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
     <!-- Google tag (gtag.js) -->
     <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
     <script>
       window.dataLayer = window.dataLayer || [];
       function gtag(){dataLayer.push(arguments);}
       gtag('js', new Date());
       gtag('config', 'G-MEJMNHHFKH');
     </script>
    
    <style>
        .switch {
  position: relative;
  display: inline-block;
  width: 60px;
  height: 28px;
}

/* Hide default HTML checkbox */
.switch input {
  opacity: 0;
  width: 0;
  height: 0;
}

/* The slider */
.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  -webkit-transition: .4s;
  transition: .4s;
}

.slider:before {
  position: absolute;
  content: "";
  height: 20px;
  width: 22px;
  left: 4px;
  bottom: 4px;
  background-color: white;
  -webkit-transition: .4s;
  transition: .4s;
}

input:checked + .slider {
  background-color: #2196F3;
}

input:focus + .slider {
  box-shadow: 0 0 1px #2196F3;
}

input:checked + .slider:before {
  -webkit-transform: translateX(26px);
  -ms-transform: translateX(26px);
  transform: translateX(26px);
}

/* Rounded sliders */
.slider.round {
  border-radius: 34px;
}

.slider.round:before {
  border-radius: 50%;
}
.allow{
    margin-top:10px;    
}
.button{
    margin-top:10px;
    margin-left:15px;
}
.div{
    margin-top:10px;
    margin-left:10px;
}
    </style>
</head>
<body>
<tr>
    <!-- Tehsil -->

    <div class="row form-row">
               <div class="col-sm-12 col-md-2">

      <label><U><B>View By Tehsil </B></U>
      @error('dfile')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
    </div>
    <form action="{{ route('filter') }}" method="GET" >

    <div class="col">
      <select  name="tehsil_id" id="tehsil_id" oninput="this.className = ''" type="text" class="form-control  @error('age_group') is-invalid @enderror" placeholder="Select Tehsil"value="{{ old('tehsil_id') }}"  autocomplete="tehsil" autofocus>
      <option value="0">Select Tehsil Name</option>
                                          @foreach ($tehsils as $tehsils)
                                          @if(auth()->user()->district == $tehsils->district_id)
                                          <option  value="{{ $tehsils->id }}">
                                           {{ $tehsils['tname'] }}

                                          @endif
                                          @endforeach

                                        </select>
      @error('faname')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror

    </div>
    <div class="col">
    <input  type="submit" class="btn btn-danger "placeholder="Filter" value="Filter">
	    		</form>

            </div>
    <div class="allow">
        <label for=""><B>Allow Applicants to Apply</B></label>
    </div>
    <div class="button">
        <label class="switch">
            <input type="checkbox" {{$status == 'Enable' ? 'checked' : ''}} onclick="change(this)" value="{{$status}}" id="switch">
            <span class="slider round"></span>
          </label>
    </div>
    <div class="div">
        @if($status == 'Disable')
        <label for="" id="label" style="color:red"><B><U>{{$status}}</U></B></label>
        @else
        <label for="" id="label" style="color:green"><B><U>{{$status}}</U></B></label>
        @endif
    </div>
    </div>

</tr>
<?php

$i = 1;

?>

<div style="background-color:#0E3E65" class="container mt-4">









<div class="card mb-4">

   <div class="card-body">

       <!-- Grid row -->

       <div class="row">

           <!-- Grid column -->

           <div class="col-md-12">

               <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">Application Received For DRTC Fund </h1>

           </div>

           <!-- Grid column -->

       </div>

       <!-- Grid row -->


       <div  class="table-responsive">
       <table class="table table-responsive table-bordered red-border text-center">

           <thead>

               <tr>

                   <th  style="color:white;background-color:#0E3E65;"><strong>#</strong></th>

                   <th  style="color:white;background-color:#0E3E65;"><strong>Name</strong></th>

                   <th  style="color:white;background-color:#0E3E65;"><strong>Father/Spouse Name</strong></th>

                   <th  style="color:white;background-color:#0E3E65;"><strong>PCRDP#</strong></th>
                   <th  style="color:white;background-color:#0E3E65;"><strong>Fit-To-Work(Yes/No)</strong></th>
                   <th  style="display:none;color:white;background-color:#0E3E65;"><strong>Tehsil Name</strong></th>
               <th  style="color:white;background-color:#0E3E65;"><strong>Action</strong></th>
               <th  style="color:white;background-color:#0E3E65;"><strong>Select SWO Name</strong></th>
               </tr>

           </thead>





<tbody>



@forelse($pwdpinfos as $pwdpinfo)
<tr>



       <th >{{$i}}</th>

       <td>{{$pwdpinfo->firstname}} {{$pwdpinfo->lastname}}</a></td>

       <td>{{$pwdpinfo->father_spouse_name}}</a></td>

       <td>{{$pwdpinfo->regnum}}</a></td>

       <td>{{$pwdpinfo->fittowork}}</a></td>





       <td>

       <a href="/Drtc.applicant/{{$pwdpinfo->pwdpinfos_id}}">

<button class="button" style="background-color:#6cc3d5;width:100%;" ><B>View_Details</B></button></a>
<!-- <a href="/Applicationdrtc/{{$pwdpinfo->id}}/edit" ><button class="button" style="background-color:#dd451b;width:40%;" ><B>Edit</B></button></a> -->
</td>
<td>

<form action="/Drtc.ddswo/{{$pwdpinfo->id}}"method="post">
      @method('patch')
        @csrf
                                    <select  id = "myListf" name="swonamev" onchange = ""
                                           aria-describedby="" required>
                                          <option disabled selected value>Select Swo Name</option>
                                        @foreach($users as $user)
                                          @if(  $user->district==$pwdpinfo->district)
                                          <option  value="{{ $user->name }}">
                                            {{ $user->name }}


                                          @endif

										  @endforeach

                                        </select>
                                        <button type="submitt"  class="btn btn-success">Forward</button>

        </form>
</td>
       <div>
       <?php $i++; ?>

   </tr>

   @empty



<li>No data found</li>

@endforelse

                       </tbody>



                   </table>
                   </div>
                   <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-ajaxy/1.6.1/scripts/jquery.ajaxy.min.js" integrity="sha512-bztGAvCE/3+a1Oh0gUro7BHukf6v7zpzrAb3ReWAVrt+bVNNphcl2tDTKCBr5zk7iEDmQ2Bv401fX3jeVXGIcA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
                   <script>
                    var label = document.getElementById('label');
                    var status = '';
                    function change(that){
                        console.log(that.value);
                        if(that.value == 'Enable'){
                            that.value = 'Disable';
                            status = 'Disable';
                            label.innerHTML = '<B><U>Disable</U></B>'
                            label.style.color = 'red';
                        }
                        else if (that.value == 'Disable'){
                            that.value = 'Enable';
                            status = 'Enable';
                            label.innerHTML = '<B><U>Enable</U></B>'
                            label.style.color = 'green';
                        }
                        
                        
                       
                            $.ajax({
                url: "{{ url('status-save') }}",
                type: "post",
                data: {
                    status: status,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(result) {
                
                }
            });

                       
                        
                    }
                   </script>
                   @endsection
</x-app-layout>