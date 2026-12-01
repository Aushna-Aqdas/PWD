@extends('frontside.layouts.app')
 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>
@section('content')



<div class="container"style="padding:5px; margin-top:10px; border:1px; margin-left: 170px;">

    <div class="text-center" style="width:65%; font-weight:50px; padding:2px; margin-left:23%; margin-right:0%; float:center; color:black;">
    <h2>Report of Bait-Ul-Maal Committee</h2>
                  </div>

      <div class="col-md-8" style=" margin-left: 250px;">
          <div class="box box-info">
              <div class="box-body table-responsive" style=" margin-top:1%; margin-bottom:1%;">
                  <table id="example1" class="table table-bordered table-hover table-striped">
                  <thead>
                          <tr style="background-color: #0e3e66; color:white;">
                              <th width="10">Sr#</th>
                              <th>Name Of Heads</th>
                              <th>Balance</th>
                          </tr>
					</thead>
                      <tbody>

                          <tr  style="background-color:white;">

                              <td>1</th>
                              <td>NGOs</td>
                              <td>{{number_format($ngo)}}</td>

                            </tr>

                            <tr style="background-color:white;">
                                <td>2</th>

                                <td>Outright Grant</td>
                              <td>{{number_format($outrightgrant)}}</td>
                            </tr>

                            <tr style="background-color:white;">
                                <td>3</th>

                                <td>Outright Grant For Transgender</td>
                              <td>{{number_format($transgender)}}</td>
                            </tr>


                            <tr style="background-color:white;">
                                <td>4</th>

                                <td>Educational Stipend</td>
                              <td>{{number_format($education)}}</td>
                            </tr>

                            <tr style="background-color:white;">
                                <td>5</th>

                                <td>Marriage Grant</td>
                              <td>{{number_format($marriage)}}</td>
                            </tr>

                            <tr style="background-color:white;">
                                <td>6</th>

                                <td>Medical Grant</td>
                              <td>{{number_format($medical)}}</td>
                            </tr>

                            <tr style="background-color:white;">
                                <td>7</th>

                                <td>Admin Expenses</td>
                              <td>{{number_format($adminexpenses)}}</td>
                            </tr>

                            <tr style="background-color:white;">
                                <td>8</th>

                                <td>Recovery Of Loan</td>
                              <td>{{number_format($recoveryloan)}}</td>
                            </tr>

                            <tr style="background-color:white;">
                                <td>9</th>

                                <td>Bank Profit/Donation</td>
                              <td>{{number_format($bankdonation)}}</td>
                            </tr>

                            <tr style="background-color:white;">
                                <td>10</th>

                                <td>Rozgar Programme</td>
                              <td>{{number_format($rozgar)}}</td>
                            </tr>


<tr style="background-color: #0e3e66; color:white;">
    <th width="10"></th>
    <th>Grand Total:</th>
    <th>{{number_format($grandsum)}}</th>
</tr>



                      </tbody>
                  </table>
              </div>
          </div>
      </div>
  </div>

@endsection
