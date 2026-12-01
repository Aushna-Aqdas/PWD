@extends('design_dd.master')

@section('content')

<style>
    .print-button {
  text-align: center;
  
  display: inline-block;
    cursor: pointer;
    margin-top: 1em;
    padding: .5em 1em;
    color: white;
    text-decoration: none;
    font-size: 25px;
    border-radius: 3px;
    transition: .3s;
    background: #0080ff;
    margin-left:40%;
    }

</style>

<form method="post" action="/addmeeting" enctype="multipart/form-data">
 @csrf     

<!-- <div class="container" style="background-color:#c5f0ee; width:1200px; height:500px;"> -->
<div class="container" style="background-color:whitesmoke; width:1200px;">

    <h2 style="color:#588739; text-align:center; padding:20px;"><u>MINUTES OF THE MEETING OF THE ADMINISTRATIVE COMMITEE OF THE PUNJAB BAIT-UL-MAAL COUNCIL</u></h2>
    @foreach($mm as $mms)  
    <div class="row">
      
         <div class="col-md-4">
        <div class="form-group">
        <div class="form-group">
        <strong><label for="cmeetingdate">Committee Meeting Date</label></strong>
    <input type="date" class="form-control" id="cmeetingdate" name="cmeetingdate"  value="{{$mms->cmeetingdate}}">
  </div>
</div>
</div>


<div class="col-md-4">
  <div class="form-group">
  <div class="form-group">
    <strong><label for="">Meeting Time</label></strong>
    <input type="time" class="form-control" id="cmeetingtime" name="cmeetingtime"  value="{{$mms->cmeetingtime}}">
  </div>
</div>
</div>


    <div class="col-md-4">
  <div class="form-group">
  <div class="form-group">
    <strong><label for="cmeetingname">Committee Name</label></strong>
    <input type="text" class="form-control" id="cmeetingname" name="cmeetingname"  value="{{$mms->cmeetingname}}">
  </div>
</div>
</div>
</div>

<div class="row">
<div class="col-md-6">
  <div class="form-group">
  <div class="form-group">
    <strong><label for="totalverified">Total Approved Cases</label></strong>
    <input type="text" class="form-control" id="totalverified" name="totalverified"  value="{{$mms->totalverified}}">
  </div>
</div>
</div>
</div>
<div class="row">
 <div class="col-md-12">
  <div class="form-group">
  <div class="form-group" >
    <strong><label for="cmeetingdetail">Any Meeting Remarks</label></strong>
    <input type="text" class="form-control" id="cmeetingdetail" name="cmeetingdetail"  value="{{$mms->cmeetingdetail}}"> 
    <!-- The expenditure of all above financial application will be met out 
    of profit A/C No.PLS- 6510003272100026, Bank of Punjab, Main Branch, 7 Egerton Road, Lahore-->
  </div> 
</div>
</div>
</div>

@endforeach
<table id="myTable" class="table table-bordered red-border text-center">

<thead>

<?php

 $i = 1;

?> 
    <tr  style="background-color:#6286C2;color:white;">

        <th><strong>#</strong></th>

        <th><strong style="margin-top:0%">Name</strong></th>

        <th><strong>CNIC</strong></th>
        <th><strong>Category</strong></th>
        <th><strong>Amount</strong></th>
        <th><strong>Decesion</strong></th>
        <!-- <th><strong>Reason</strong></th> -->

         <!-- <th><strong>Action</strong></th> -->

    </tr>

</thead>

<tbody>
@foreach($regform as $reg)

<tr>
        @if($reg->ddverify == 'Yes')

    <td> {{$i}}</td>
    <td> {{$reg->applicantname}} </td>
    <td> {{$reg->cnic}} </td>
    
    @foreach($category as $categ)
    @if($reg->category == $categ->id)
    <td> {{$categ->name}} </td>
    @endif
   
    @endforeach
    <td> {{$reg->amount}} </td>
    <td> {{$reg->deoverified}} </td>

   <!-- <td> <a href="/ddverify/{{$reg->id}}"> <button type="submit" style="background-color:royalblue"  class="btn" >View Detail</button></a>
</td> -->
</tr>
</div>
<?php $i++; ?>

@endif 

@endforeach
                        </tbody>
 </table>
 <br>


<br>
<br>
<br>
<br>
 <div class="row">
 <div class="col-md-6">
 <hr style="padding: 1px;" size="8" width="65%" color="blue">  
 <strong><label> Signature: Chairman Baitulmaal Committee</label></strong>

 </div>
 <div class="col-md-6">
 <hr style="padding: 1px;" size= "8" width="65%" color="blue" >
 <strong><label> Signature: Secratory Baitulmaal Committee</label></strong>

 </div>
 </div>
 <br>
 <br>

 <table id="myTable" class="table table-bordered red-border text-center" style="border-color: black;">

<thead>

<tr style="background-color:#6286C2;color:white;">
<th colspan="3">Following members attended the meeting</th>
</tr>
    <tr style="background-color:#6286C2;color:white;">

        <th style="text-align: left;"><strong>Sr.No</strong></th>
        <th><strong style="margin-top:0%">Member Name</strong></th> 
        <th><strong style="margin-top:0%">Member Signature</strong></th>   
    </tr>

    <tr>
    <td style="text-align: left;">1</td>
    <td></td>
    <td></td>
   </tr>

   <tr>
    <td style="text-align: left;">2</td>
    <td></td>
    <td></td>
   </tr>

   <tr>
    <td style="text-align: left;">3</td>
    <td></td>
    <td></td>
   </tr>

   <tr>
    <td style="text-align: left;">4</td>
    <td></td>
    <td></td>
   </tr>

   <tr>
    <td style="text-align: left;">5</td>
    <td></td>
    <td></td>
   </tr>

   <tr>
    <td style="text-align: left;">6</td>
    <td></td>
    <td></td>
   </tr>

   <tr>
    <td style="text-align: left;">7</td>
    <td></td>
    <td></td>
   </tr>

   <tr>
    <td style="text-align: left;">8</td>
    <td></td>
    <td></td>
   </tr>

   <tr>
    <td style="text-align: left;">9</td>
    <td></td>
    <td></td>
   </tr>

   <tr>
    <td style="text-align: left;">10</td>
    <td></td>
    <td></td>
   </tr>
   

</thead>

<tbody>

</div>

 </tbody>
 </table>

<br>
<br>
<br>
<!-- <div class="row">
        
        <div class="col-md-6">
        <div class="form-group">
        <div class="form-group">
            <strong><label for="amount">Amount</label></strong>
            <input type="number" class="form-control" id="amount" name="amount">
          </div>
        </div>
        </div>
        </div>

        <div class ="row"> 
     <div class = "col-md-4">   
    <label for="scancopy"> <b>*Upload Scan Copy	</b></label> </div>   
    <div class = "col-md-2">
    <input type="file" id="scancopy" name="scancopy"></div>
</div>

        <div class="row" style = "margin-top:20px;">
<div class="col-md-6">
<div class="form-group">
<div class="form-group">
<div id="checkbox">
	  <label class = "" for="deoverify"><b>Field Enqiury Done:</b></label>
      <div class="form-check form-check-inline" style="margin-left:30px; line-height: 0.5;"> 
      <input onclick="onlyOne(this);"  onchange="yesnoCheck(this);" class="form-check-input" name="deoverify" type="checkbox" id="deoverify" value="Yes">
      <label class="form-check-label" for="deoverify">{{ __('Yes') }}</label>
     </div>
     <div class="form-check form-check-inline" style="margin-left:30px; line-height: 0.5;"> 
      <input  onclick="onlyOne(this);"  onchange="yesnoCheck(this);" class="form-check-input" name="deoverify" type="checkbox" id="deoverify" value="No">
      <label class="form-check-label" for="deoverify">{{ __('No') }}</label>
     </div>
</div>
</div>
</div>
</div>
</div>

<div class="col-md-6">
<div class="form-group">
<div class="form-group">
          <strong><label class = "" for="deoremarks" id="remarks" name="remarks" style="display:none">Remarks</label></strong>
          <input type="text" class="form-control" id="deoremarks" name="deoremarks" style="display:none" placeholder="">
        </div>
      </div>
</div> -->
<!-- 
<input type="submit" class="btn btn-primary" style ="margin-left:400px; margin-bottom:20px;"> -->

<div class="print-button">
<a href="/meeting"> <button"><span style="background-color:#0080ff;" class="print-button__content  js__action--print" title="Print this page">
    Print Button</input>
</button></span>
</div>

        
</div>
</form>
<script>
$('.js__action--print').click(function() {
    window.print();
    return false;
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