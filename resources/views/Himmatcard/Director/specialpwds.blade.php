@extends('frontside.layouts.app')
@section('style')
    <style>
    </style>
@endsection
@section('content')
    
    <div class="container">
        <div class="" style="margin-left:17%;">
            {{-- CreatePWD user --}}
            <head>
                <link rel='stylesheet'
                    href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>

                {{-- /Table --}}
                      <!-- Google tag (gtag.js) -->
                    <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
                    <script>
                    window.dataLayer = window.dataLayer || [];
                    function gtag(){dataLayer.push(arguments);}
                    gtag('js', new Date());
                    gtag('config', 'G-MEJMNHHFKH');
                    </script>
            </head>

            
            <!-- <button> registration css -->
            </header>



            <div class="mt-4">


                <div class="card" style="width: 650px;">

                    <div class="card-body">
                        @auth
                            @if (auth()->user()->hasRole('Directorpcrdp'))
                            <div class="row">

                                <!-- Grid column -->
    
                                <div class="col-md-12">
    
                                    <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">
                                      PWD`s Special List For Himmat Card (MPA`s Data)
                                    </h1>
    
                                </div>
                                
                                <!-- Grid column -->
    
                            </div>
                            <div class="row">
                                <table class="table table primary" >
                                    <thead>
                                      <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Title</th>
                                        <th scope="col">Total</th>
                                      </tr>
                                    </thead>
                                    <tbody>
                                      <tr>
                                        <th scope="row">1</th>
                                        <td>Total Special PWD`s</td>
                                        <td>
                                          (<a href="/director/himmatcard/specialpwdsorts/total">
                                          {{ $special[0]->total_sp_pwds }}
                                          </a> )
                                        </td>
                                      </tr>
                                      <tr>
                                        <th scope="row">2</th>
                                        <td>PWD`s in system</td>
                                        <td>
                                          (<a href="/director/himmatcard/specialpwdsorts/insystem">
                                          {{  $special[0]->registered_sp_pwds }}</a> / {{ $special[0]->total_sp_pwds }})
                                        </td>
                                      </tr>
                                      <tr>
                                        <th scope="row">3</th>
                                        <td> PWD`s not in system</td>
                                        <td>
                                          (<a href="/director/himmatcard/specialpwdsorts/notinsystem">
                                          {{  $special[0]->notregistered_sp_pwds }}</a> /  {{ $special[0]->total_sp_pwds }})
                                        </td>
                                      </tr>
                                      <tr>
                                        <th scope="row">4</th>
                                        <td>Certified PWD`s </td>
                                        <td>
                                          (<a href="/director/himmatcard/specialpwdsorts/certified">
                                          {{  $special[0]->certified_sp_pwds }}</a> /  {{  $special[0]->registered_sp_pwds }})
                                        </td>
                                      </tr>
                                      <tr>
                                        <td colspan="3" class="text-center font-weight-bold">
                                            Breakup of PWD's in System ({{ $special[0]->registered_sp_pwds }})
                                        </td>
                                    </tr>
                                      <tr>
                                        <th scope="row">5</th>
                                        <td>Total PWD`s in HimmatCard</td>
                                        <td>
                                          (<a href="/director/himmatcard/specialpwdsorts/enrolled">
                                          {{  $special[0]->himmat_sp_pwds }}</a> / {{ $special[0]->registered_sp_pwds }})</td>
                                      </tr>
                                      <tr>
                                        <th scope="row">6</th>
                                        <td>Total Himmat Card Success</td>
                                        <td>
                                          (<a href="/director/himmatcard/specialpwdsorts/success">
                                          {{  $special[0]->himmat_done_pwds }}</a> /   {{  $special[0]->himmat_sp_pwds }})</td>
                                      </tr>
                                      <tr>
                                        <th scope="row">7</th>
                                        <td>Eligible for HimmatCard (Not Assigned)</td>
                                        <td>
                                          (<a href="/director/himmatcard/specialpwdsorts/notassigned">
                                          {{  $special[0]->himmat_notass_pwds }}</a> / {{ $special[0]->registered_sp_pwds }})</td>
                                      </tr>
                                      <tr>
                                        <td colspan="3" class="text-center font-weight-bold">
                                            Not Eligible PWD's in System    ({{ $special[0]->registered_sp_pwds -  $special[0]->himmat_sp_pwds}})
                                        </td>
                                      </tr>
                                      <tr>
                                        <th scope="row">8</th>
                                        <td>PWD`s Enrolled in Other Programs</td>
                                        <td>
                                          (<a href="/director/himmatcard/specialpwdsorts/inotherconcessions">
                                          {{  $special[0]->himmat_incon_pwds }}</a> / {{ $special[0]->registered_sp_pwds -  $special[0]->himmat_sp_pwds}})</td>
                                      </tr>
                                      <tr>
                                        <th scope="row">9</th>
                                        <td>Total PWD`s PMTSCORE is greater than 45</td>
                                        <td>
                                          (<a href="/director/himmatcard/specialpwdsorts/pmtgreater">
                                          {{  $special[0]->himmat_pmt45_pwds }}</a> / {{ $special[0]->registered_sp_pwds -  $special[0]->himmat_sp_pwds}})</td>
                                      </tr>
                                      <tr>
                                        <th scope="row">10</th>
                                        <td>Total PWD`s don't have PMTSCORE</td>
                                        <td>
                                          (<a href="/director/himmatcard/specialpwdsorts/nopmt">
                                          {{  $special[0]->himmat_pmtnot_pwds }}</a> / {{ $special[0]->registered_sp_pwds -  $special[0]->himmat_sp_pwds}})</td>
                                      </tr>
                                      <tr>
                                        <th scope="row">11</th>
                                        <td>Total PWD`s are Fit to Work (YES)</td>
                                        <td>
                                          (<a href="/director/himmatcard/specialpwdsorts/fityes">
                                          {{  $special[0]->fityes_pwds }}</a> / {{ $special[0]->registered_sp_pwds -  $special[0]->himmat_sp_pwds}})</td>
                                      </tr>
                                    </tbody>
                                  </table>
                            </div>
                            @else
                            <div class="col-md-12">
    
                                <h1 class="pt-3 pb-4 text-center font-bold font-up danger-text">
                                    YOU HAVE NO RIGHTS TO VIEW THIS PAGE 
                                </h1>
                            </div>
                            @endif
                        @endauth
                        <!-- Grid row -->
                    </div>

                </div>
                </p>
                &nbsp;
            </div>
        </div>
    </div>
@endsection
@section('script')
<script type="text/javascript" src="https://code.jquery.com/jquery-1.8.2.js"></script>
@endsection
