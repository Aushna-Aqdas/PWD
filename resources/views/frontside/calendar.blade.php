@extends('frontside.layouts.app')
<link href='https://fullcalendar.io/releases/fullcalendar/3.9.0/fullcalendar.min.css' rel='stylesheet' />
<link href='https://fullcalendar.io/releases/fullcalendar/3.9.0/fullcalendar.print.min.css' rel='stylesheet' media='print' />
 
@section('style')
<style>

    .sidbarContainer{
        
        /* height: 160% !important; */
        position:absolute !important;
        top:0px;
    }
   @media only screen and (max-width : 700px){
    .sidbarContainer{
        /* height:0% !important; */
        position:relative !important;
        top:0%;
    }
    #logo{
      display:none !important;
   }
    .right-float{
        float:right !important;
    }
      .top{

         margin-top:20% !important;
      }
      .margin-left{
         margin-left:0% !important
      }
      .px-4{

         padding-right: 0!important;

      }
      
      .grid {
         display: grid !important;
         grid-template-columns: 1fr 1fr  !important;
         grid-auto-rows: minmax(50px, auto);
        /*  margin-left:15px !important; */ /* grid-gap: 10px; */
         align-items:center;
      }


   }
   .col-md-3{
      padding-left: 0px !important;
   }
   .margin-left{
      margin-left:17.8%;
   }
   .margin-left-1{
      margin-left:17.4%;
   }
   .margin-left-bottom{
      margin-left:18.8%;
   }
   .top{
      margin-top:2%;
   }

   .circle{
      width:100%;
      height:200px;
      border-radius:50%;
      background: blue;
   }
  #container{
     width:100%;
     height:50%;
   }
   .card-img-top {
      width: 100%;
      height: 15vw;
      object-fit: cover;
   }
   .custom-card{
      
      width:70%;
      height:40%;
      border-radius: 10%;
      background-color:#fff;
   }
   .rounded{
      border-radius: 1.25rem!important;
   }
   .px-4 {
    padding-right: 5.5rem!important;
   }
   .grid {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr 1fr 1fr;
      grid-auto-rows: minmax(100px, auto);
      grid-gap: 10px;
   }
   .w-75{
      width:90% !important;
   }
   .card-image-top{
      display:flex;
      justify-content:center;
   }
   .fontsize{
      font-size:12px !important;
   }
   #sub_header{
       display:none;
   }
   #calendar{
       width:100% !important;
       height:70% !important;
   }

   .fc-view{
       height:400px;
       overflow-x:auto;
   }
   .fc-view-container{
       height:400px;
       overflow-x:auto;
   }
   .fc-left h2{
       color:#0e3e66 !important;
   }
   .btn {
      width: 100%!important;
      font-size: 18px;
      background-color: white;
      outline-color: white;
      color: #0e3e66;
      border-radius:0%;
   }
   .btn:hover{
      background-color: #0e3e66;
      outline-color: white;
      color: white;
   }
   .fc-row .fc-week .fc-widget-content{
      height:20px !important;
   }

   span.fc-title {
      color: white !important;
   }
   .fc-more{
      display:none !important;
   }
</style>

@endsection
@section('content')
<div class="container">
   <div class="card margin-left rounded-0 top">
        <div class="card-body">
            <div id="calendar">
            </div>
        </div>
   </div>
   <!-- <div class="d-flex justify-content-center margin-left mt-5">
      <div class="col-md-4">
         <a href="" class="btn">
            District
         </a>
      </div>
      <div class="col-md-4">
         <a href="" class="btn">
            Board Day
         </a>
      </div>
  
   </div> -->
   
      <div class="row margin-left-1 mt-3">
         <div class="col-md-12">
            <div class="card overflow-auto d-none" style="height:200px;">
               <div class="card-body">
               <div class="table-responsive overflow-auto" style="height:150px;">
                     <table class="table table-bordered">
                        <thead>
                           <tr>
                              <th>District</th>
                              <th>DAB</th>
                              <th scope="col">Board Name</th>
                              <th scope="col">Board Date</th>
                           </tr>
                        </thead>
                        <tbody  id="board"></tbody>
                     </table>   
               </div>
            </div>
         </div>   
      </div>


   </div>
   @endsection
   @section('script')

   <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
   <script src='https://fullcalendar.io/releases/fullcalendar/3.9.0/lib/moment.min.js'></script>
   <script src='https://fullcalendar.io/releases/fullcalendar/3.9.0/lib/jquery.min.js'></script>
   <script src='https://fullcalendar.io/releases/fullcalendar/3.9.0/fullcalendar.min.js'></script>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-MEJMNHHFKH');
    </script>


   <script>
      

   // var events= $total_boards ?? '';
   var calendar = $('#calendar').fullCalendar({
         editable: true,
            events: [
               @foreach($total_boards as $obj)
               
                  <?php 
                     $counted_data=  \DB::select("SELECT COUNT(DISTINCT(board_id)) as total, docdate as sdate FROM docforms WHERE docdate ='$obj->sdate' group by sdate")
                  ?>
               @foreach($counted_data as $data)
                  {"title": "{{$data->total}}B", "start":"{{$data->sdate}}", "end":"{{$data->sdate}}" ,"display": "background"},
               @endforeach
               @endforeach
               ], 
         displayEventTime: true,
         editable: true,
         dayMaxEventRows: 1,
         
        eventLimit: 2,
        initialView: 'dayGridMonth',
        eventRender: function (event, element, view) {
            if (event.allDay === 'true') {
               event.allDay = true;
            } else {
               event.allDay = false;
            }
        },
        selectable: true,
        selectHelper: true,
        eventColor: '#0e3e66',
        textColor:'#0e3e66',
      // events: events,
      select: function (date, end, allDay) {
         var selectDate = date.format();
            
         $.ajax({
               url: "{{ route('director.board.calendar') }}",
               data: {
                  selectDate:selectDate,
                  type: 'add',
                  _token: '{{csrf_token()}}'
               },
               type: 'post',
               success: function (data) {
                  console.log(data);
                  calendar.fullCalendar('renderEvent', {
                  
                     start: data.selected_date,
                     boards:data.total_boards,
                  
                  }, true);
                  // calendar.fullCalendar('unselect');
               }
         });
      },
      eventClick: function(calEvent, jsEvent, view) {
        
         var selectDate = calEvent.start.format()
         alert(selectDate)
         $.ajax({
               url: "{{ route('director.board.calendar') }}",
               data: {
                  selectDate:selectDate,
                  type: 'add',
                  _token: '{{csrf_token()}}'
               },
               type: 'post',
               success: function (data) {

                  console.log(data.ajax_data)
                  var html = '';

                  $.each(data.ajax_data, function(i, file) {

                     let url = "{{route('district.board.details',('id'))}}";
                     url = url.replace('id',file.id)
                     // <div class="col-md-12"><div class="row"><div class="col-md-4"></div><div class="col-md-4"></div></div></div>
                     html += '<tr><td><a href="'+url+'">'+file.district+'</a></td><td>'+ file.board_name +'</td><td>'+ file.boardnum +'</td><td>'+ file.docdate +'</td></tr>';
                     // html += '<div class="col-md-12" style="">' + file.boardnum + '</h1></div>';
                  });

                  $('.card').removeClass('d-none');
                  $('#board').empty().append(html);
               }
         });

      }
     
    });
 

</script>
@endsection