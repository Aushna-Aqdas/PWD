
    <style>
        body {
            overflow-x: hidden;
        }
.col input{
        width: 90%;
        text-align: center;
    }
        
    </style>

    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
         <!-- Google tag (gtag.js) -->
         <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
         <script>
           window.dataLayer = window.dataLayer || [];
           function gtag(){dataLayer.push(arguments);}
           gtag('js', new Date());
           gtag('config', 'G-MEJMNHHFKH');
         </script>
        <title>Bait-ul-Maal</title>
    </head>


    <body>


        <div class="container" style="">
            <div class="row justify-content-center" Style="">
                <div class="col-md-10">
                    <div class="card" style="margin-bottom:100px;">
                        <div class="card-header"
                            style="text-align:center;  background-color:#588739; color:white;font-size:200%;"
                            padding="">Fund Re-appropriation</div>

                        <div class="card-body">
                            <div class="row" style="background: #588739;">
                                <div class="col-md-1"></div>
                                <div class="col-md-5">
                                    <h3 style="">Current Financial Position</h3>
                                </div>
                                <div class="col-md-1"></div>
                                <div class="col-md-5">
                                    <h3>Proposed by DBMC</h3>
                                </div>
                               
                            </div>
                            @foreach($refund as $data)
                            <form method="POST" action="{{ route('store.fundappropriation', ['id' => $data->id]) }}" enctype="multipart/form-data">
                                @csrf

                                   <div class="row mt-2">
                                    <div class="col">
                                        <label for="bm" style="font-weight: bold;">Transgender Grant:</label>
                                    </div>
                                     <div class="col">
                                        @foreach($fund as $value)
                                        <input type="text" min="0" placeholder="" name="fundtransgender" id="fundtransgenderAmount" inputmode="numeric" oninput="this.value = 
                                        !!this.value && Math.abs(this.value) >= 0 ? Math.abs(this.value) : null" style="padding:5px;" value="{{ $value->mintransgender }}">
                                        @endforeach
                                      
                                    </div>
                                    <div class="col">
                                       
                                        <input type="text" min="0" placeholder="" name="remainingtransgender" id="transgenderAmount" inputmode="numeric" oninput="this.value = 
                                        !!this.value && Math.abs(this.value) >= 0 ? Math.abs(this.value) : null" style="padding:5px;" value="{{ $data->remainingtransgender}}" readonly>
                                      
                                    </div>
                                    <div class="col-md-3">
                                        @php
                                            $combinedValues = '';
                                        @endphp
                                        @foreach($temp as $t)
                                            @if($t->tocategory == 'inputtransgenderamount')
                                                @php
                                                    $combinedValues .= $t->fromselectcategory . ',' . $t->amount . ' ';
                                                @endphp
                                            @endif
                                        @endforeach
                                        <p>{{ trim($combinedValues) }}</p>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <select class="form-control" name="transgendercategory" id="transgendercategory" onchange="updateCategory('ngo')" disabled>
                                                    <option value="" style="text-align: left;">Select Category</option>
                                                    <option value="education" {{ $data->transgendercategory == 'education' ? 'selected' : '' }}>Education</option>
                                                    <option value="marriage" {{ $data->transgendercategory == 'marriage' ? 'selected' : '' }}>Marriage Grant</option>
                                                    <option value="medical" {{ $data->transgendercategory == 'medical' ? 'selected' : '' }}>Medical</option>
                                                    <option value="outright" {{ $data->transgendercategory == 'outright' ? 'selected' : '' }}>Disable/Needy</option>
                                                    <option value="ngo" {{ $data->transgendercategory == 'ngo' ? 'selected' : '' }}>Ngo</option>
                                                    <option value="admin" {{ $data->transgendercategory == 'admin' ? 'selected' : '' }}>Admin</option>
                                                    <option value="recovery" {{ $data->transgendercategory == 'recovery' ? 'selected' : '' }}>Recovery Loan</option>
                                                    <option value="bank" {{ $data->transgendercategory == 'bank' ? 'selected' : '' }}>Bank Donation</option>
                                                    <option value="rozgar" {{ $data->transgendercategory == 'rozgar' ? 'selected' : '' }}>Rozgar Programme</option>
                                                
                                            </select>
                                        </div>
                                    </div>
                                </div>


                               
                                <div class="row mt-2">
                                    <div class="col">
                                        <label for="bm" style="font-weight: bold;">NGO:</label>
                                    </div>
                                    <div class="col">
                                        @foreach($fund as $value)
                                        <input type="text" min="0" placeholder="" name="fundngo" id="fundngoAmount" inputmode="numeric" oninput="this.value = 
                                        !!this.value && Math.abs(this.value) >= 0 ? Math.abs(this.value) : null" style="padding:5px;" value="{{ $value->minngo }}">
                                        @endforeach
                                      
                                    </div>
                                    <div class="col">
                                       
                                        <input type="text" min="0" placeholder="" name="remainingngo" id="ngoAmount" inputmode="numeric" oninput="this.value = 
                                        !!this.value && Math.abs(this.value) >= 0 ? Math.abs(this.value) : null" style="padding:5px;" value="{{ $data->remainingngo }}" readonly>
                                      
                                    </div>
                                    <div class="col-md-3">
                                        @php
                                            $combinedValues = '';
                                        @endphp
                                        @foreach($temp as $t)
                                            @if($t->tocategory == 'inputngoamount')
                                                @php
                                                    $combinedValues .= $t->fromselectcategory . ',' . $t->amount . ' ';
                                                @endphp
                                            @endif
                                        @endforeach
                                        <p>{{ trim($combinedValues) }}</p>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <select class="form-control" name="ngocategory" id="ngocategory" onchange="updateCategory('ngo')" disabled>
                                                    <option value="" style="text-align: left;">Select Category</option>
                                                    <option value="education" {{ $data->ngocategory == 'education' ? 'selected' : '' }}>Education</option>
                                                    <option value="marriage" {{ $data->ngocategory == 'marriage' ? 'selected' : '' }}>Marriage Grant</option>
                                                    <option value="medical" {{ $data->ngocategory == 'medical' ? 'selected' : '' }}>Medical</option>
                                                    <option value="outright" {{ $data->ngocategory == 'outright' ? 'selected' : '' }}>Disable/Needy</option>
                                                    <option value="ngo" {{ $data->ngocategory == 'ngo' ? 'selected' : '' }}>Ngo</option>
                                                    <option value="admin" {{ $data->ngocategory == 'admin' ? 'selected' : '' }}>Admin</option>
                                                    <option value="recovery" {{ $data->ngocategory == 'recovery' ? 'selected' : '' }}>Recovery Loan</option>
                                                    <option value="bank" {{ $data->ngocategory == 'bank' ? 'selected' : '' }}>Bank Donation</option>
                                                    <option value="rozgar" {{ $data->ngocategory == 'rozgar' ? 'selected' : '' }}>Rozgar Programme</option>
                                                    <option value="transgender" {{ $data->ngocategory == 'transgender' ? 'selected' : '' }}>Transgender grant</option>


                                                
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col">
                                        <label for="bm" style="font-weight: bold;">Outrightpwd/grant:</label>
                                    </div>
                                    <div class="col">
                                        @foreach($fund as $value)
                                        <input type="text" min="0" placeholder="" name="fundoutright" id="fundoutrightAmount" inputmode="numeric" oninput="this.value = 
                                        !!this.value && Math.abs(this.value) >= 0 ? Math.abs(this.value) : null" style="padding:5px;" value="{{ $value->minoutrightpwd }}">
                                        @endforeach
                                      
                                    </div>
                                    <div class="col">
                                        <input type="text" min="0" placeholder="" name="remainingoutrightgrant" id="outrightAmount" inputmode="numeric" oninput="this.value = 
                                        !!this.value && Math.abs(this.value) >= 0 ? Math.abs(this.value) : null" style="padding:5px;" value="{{$data->remainingoutrightgrant}}" readonly>
                                    </div>
                                    <div class="col-md-3">
                                        @php
                                            $combinedValues = '';
                                        @endphp
                                        @foreach($temp as $t)
                                            @if($t->tocategory == 'inputoutrightamount')
                                                @php
                                                    $combinedValues .= $t->fromselectcategory . ',' . $t->amount . ' ';
                                                @endphp
                                            @endif
                                        @endforeach
                                        <p>{{ trim($combinedValues) }}</p>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <select class="form-control" name="outrightcategory" id="outrightcategory" onchange="updateCategory('outright')" disabled>
                                                <option value="" style="text-align: left;">Select Category</option>
                                                <option value="education" {{ $data->outrightcategory == 'education' ? 'selected' : '' }}>Education</option>
                                                <option value="marriage" {{ $data->outrightcategory == 'marriage' ? 'selected' : '' }}>Marriage Grant</option>
                                                <option value="medical" {{ $data->outrightcategory == 'medical' ? 'selected' : '' }}>Medical</option>
                                                <option value="outright" {{ $data->outrightcategory == 'outright' ? 'selected' : '' }}>Disable/Needy</option>
                                                <option value="ngo" {{ $data->outrightcategory == 'ngo' ? 'selected' : '' }}>Ngo</option>
                                                <option value="admin" {{ $data->outrightcategory == 'admin' ? 'selected' : '' }}>Admin</option>
                                                <option value="recovery" {{ $data->outrightcategory == 'recovery' ? 'selected' : '' }}>Recovery Loan</option>
                                                <option value="bank" {{ $data->outrightcategory == 'bank' ? 'selected' : '' }}>Bank Donation</option>
                                                <option value="rozgar" {{ $data->outrightcategory == 'rozgar' ? 'selected' : '' }}>Rozgar Programme</option>
                                                <option value="transgender" {{ $data->outrightcategory == 'transgender' ? 'selected' : '' }}>Transgender grant</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col">
                                        <label for="bm" style="font-weight: bold;">Education:</label>
                                    </div>
                                    <div class="col">
                                        @foreach($fund as $value)
                                        <input type="text" min="0" placeholder="" name="fundeducation" id="fundeducationAmount" inputmode="numeric" oninput="this.value = 
                                        !!this.value && Math.abs(this.value) >= 0 ? Math.abs(this.value) : null" style="padding:5px;" value="{{ $value->mineducation }}">
                                        @endforeach
                                      
                                    </div>
                                    <div class="col">
                                        <input type="text" min="0" placeholder="" name="remainingeducation" id="educationAmount" inputmode="numeric" oninput="this.value = 
                                        !!this.value && Math.abs(this.value) >= 0 ? Math.abs(this.value) : null" style="padding:5px;" value="{{$data->remainingeducation}}" readonly>
                                    </div>
                                    <div class="col-md-3">
                                        @php
                                            $combinedValues = '';
                                        @endphp
                                        @foreach($temp as $t)
                                            @if($t->tocategory == 'inputeducationamount')
                                                @php
                                                    $combinedValues .= $t->fromselectcategory . ',' . $t->amount . ' ';
                                                @endphp
                                            @endif
                                        @endforeach
                                        <p>{{ trim($combinedValues) }}</p>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <select class="form-control" name="educationcategory" id="educationcategory" onchange="updateCategory('education')" disabled>
                                                <option value="" style="text-align: left;">Select Category</option>
                                                    <option value="education" {{ $data->educationcategory == 'education' ? 'selected' : '' }}>Education</option>
                                                    <option value="marriage" {{ $data->educationcategory == 'marriage' ? 'selected' : '' }}>Marriage Grant</option>
                                                    <option value="medical" {{ $data->educationcategory == 'medical' ? 'selected' : '' }}>Medical</option>
                                                    <option value="outright" {{ $data->educationcategory == 'outright' ? 'selected' : '' }}>Disable/Needy</option>
                                                    <option value="ngo" {{ $data->educationcategory == 'ngo' ? 'selected' : '' }}>Ngo</option>
                                                    <option value="admin" {{ $data->educationcategory == 'admin' ? 'selected' : '' }}>Admin</option>
                                                    <option value="recovery" {{ $data->educationcategory == 'recovery' ? 'selected' : '' }}>Recovery Loan</option>
                                                    <option value="bank" {{ $data->educationcategory == 'bank' ? 'selected' : '' }}>Bank Donation</option>
                                                    <option value="rozgar" {{ $data->educationcategory == 'rozgar' ? 'selected' : '' }}>Rozgar Programme</option>
                                                    <option value="transgender" {{ $data->educationcategory == 'transgender' ? 'selected' : '' }}>Transgender grant</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col">
                                        <label for="bm" style="font-weight: bold;">Marriage:</label>
                                    </div>
                                    <div class="col">
                                        @foreach($fund as $value)
                                        <input type="text" min="0" placeholder="" name="fundmarriage" id="fundmarriageAmount" inputmode="numeric" oninput="this.value = 
                                        !!this.value && Math.abs(this.value) >= 0 ? Math.abs(this.value) : null" style="padding:5px;" value="{{ $value->minmarriage }}">
                                        @endforeach
                                      
                                    </div>
                                    <div class="col">
                                        <input type="text" min="0" placeholder="" name="remainingmarriage" id="marriageAmount" inputmode="numeric" oninput="this.value = 
                                        !!this.value && Math.abs(this.value) >= 0 ? Math.abs(this.value) : null" style="padding:5px;" value="{{$data->remainingmarriage}}" readonly>
                                    </div>
                                    <div class="col-md-3">
                                        @php
                                            $combinedValues = '';
                                        @endphp
                                        @foreach($temp as $t)
                                            @if($t->tocategory == 'inputmarriageamount')
                                                @php
                                                    $combinedValues .= $t->fromselectcategory . ',' . $t->amount . ' ';
                                                @endphp
                                            @endif
                                        @endforeach
                                        <p>{{ trim($combinedValues) }}</p>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <select class="form-control" name="marriagecategory" id="marriagecategory" onchange="updateCategory('marriage')" disabled>
                                                <option value="" style="text-align: left;">Select Category</option>
                                                <option value="education" {{ $data->marriagecategory == 'education' ? 'selected' : '' }}>Education</option>
                                                <option value="marriage" {{ $data->marriagecategory == 'marriage' ? 'selected' : '' }}>Marriage Grant</option>
                                                <option value="medical" {{ $data->marriagecategory == 'medical' ? 'selected' : '' }}>Medical</option>
                                                <option value="outright" {{ $data->marriagecategory == 'outright' ? 'selected' : '' }}>Disable/Needy</option>
                                                <option value="ngo" {{ $data->marriagecategory == 'ngo' ? 'selected' : '' }}>Ngo</option>
                                                <option value="admin" {{ $data->marriagecategory == 'admin' ? 'selected' : '' }}>Admin</option>
                                                <option value="recovery" {{ $data->marriagecategory == 'recovery' ? 'selected' : '' }}>Recovery Loan</option>
                                                <option value="bank" {{ $data->marriagecategory == 'bank' ? 'selected' : '' }}>Bank Donation</option>
                                                <option value="rozgar" {{ $data->marriagecategory == 'rozgar' ? 'selected' : '' }}>Rozgar Programme</option>
                                                <option value="transgender" {{ $data->marriagecategory == 'transgender' ? 'selected' : '' }}>Transgender grant</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col">
                                        <label for="bm" style="font-weight: bold;">Medical:</label>
                                    </div>
                                    <div class="col">
                                        @foreach($fund as $value)
                                        <input type="text" min="0" placeholder="" name="fundmedical" id="fundmedicalAmount" inputmode="numeric" oninput="this.value = 
                                        !!this.value && Math.abs(this.value) >= 0 ? Math.abs(this.value) : null" style="padding:5px;" value="{{ $value->minmedical }}">
                                        @endforeach
                                      
                                    </div>
                                    <div class="col">
                                        <input type="text" min="0" placeholder="" name="remainingmedical" id="medicalAmount" inputmode="numeric" oninput="this.value = 
                                        !!this.value && Math.abs(this.value) >= 0 ? Math.abs(this.value) : null" style="padding:5px;" value="{{$data->remainingmedical}}" readonly>
                                    </div>
                                    <div class="col-md-3">
                                        @php
                                            $combinedValues = '';
                                        @endphp
                                        @foreach($temp as $t)
                                            @if($t->tocategory == 'inputmedicalamount')
                                                @php
                                                    $combinedValues .= $t->fromselectcategory . ',' . $t->amount . ' ';
                                                @endphp
                                            @endif
                                        @endforeach
                                        <p>{{ trim($combinedValues) }}</p>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <select class="form-control" name="medicalcategory" id="medicalcategory" onchange="updateCategory('medical')" disabled>
                                                <option value="" style="text-align: left;">Select Category</option>
                                                    <option value="education" {{ $data->medicalcategory == 'education' ? 'selected' : '' }}>Education</option>
                                                    <option value="marriage" {{ $data->medicalcategory == 'marriage' ? 'selected' : '' }}>Marriage Grant</option>
                                                    <option value="medical" {{ $data->medicalcategory == 'medical' ? 'selected' : '' }}>Medical</option>
                                                    <option value="outright" {{ $data->medicalcategory == 'outright' ? 'selected' : '' }}>Disable/Needy</option>
                                                    <option value="ngo" {{ $data->medicalcategory == 'ngo' ? 'selected' : '' }}>Ngo</option>
                                                    <option value="admin" {{ $data->medicalcategory == 'admin' ? 'selected' : '' }}>Admin</option>
                                                    <option value="recovery" {{ $data->medicalcategory == 'recovery' ? 'selected' : '' }}>Recovery Loan</option>
                                                    <option value="bank" {{ $data->medicalcategory == 'bank' ? 'selected' : '' }}>Bank Donation</option>
                                                    <option value="rozgar" {{ $data->medicalcategory == 'rozgar' ? 'selected' : '' }}>Rozgar Programme</option>]
                                                    <option value="transgender" {{ $data->medicalcategory == 'transgender' ? 'selected' : '' }}>Transgender grant</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col">
                                        <label for="bm" style="font-weight: bold;">Admin:</label>
                                    </div>
                                    <div class="col">
                                        @foreach($fund as $value)
                                        <input type="text" min="0" placeholder="" name="fundadmin" id="fundadminAmount" inputmode="numeric" oninput="this.value = 
                                        !!this.value && Math.abs(this.value) >= 0 ? Math.abs(this.value) : null" style="padding:5px;" value="{{ $value->minadminexpenses }}">
                                        @endforeach
                                      
                                    </div>
                                    <div class="col">
                                        <input type="text" min="0" placeholder="" name="remainingadminexpenses" id="adminAmount" inputmode="numeric" oninput="this.value = 
                                        !!this.value && Math.abs(this.value) >= 0 ? Math.abs(this.value) : null" style="padding:5px;" value="{{$data->remainingadminexpenses}}" readonly>
                                    </div>
                                    <div class="col-md-3">
                                        @php
                                            $combinedValues = '';
                                        @endphp
                                        @foreach($temp as $t)
                                            @if($t->tocategory == 'inputadminamount')
                                                @php
                                                    $combinedValues .= $t->fromselectcategory . ',' . $t->amount . ' ';
                                                @endphp
                                            @endif
                                        @endforeach
                                        <p>{{ trim($combinedValues) }}</p>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <select class="form-control" name="admincategory" id="admincategory" onchange="updateCategory('admin')" disabled>
                                                <option value="" style="text-align: left;">Select Category</option>
                                                    <option value="education" {{ $data->admincategory == 'education' ? 'selected' : '' }}>Education</option>
                                                    <option value="marriage" {{ $data->admincategory == 'marriage' ? 'selected' : '' }}>Marriage Grant</option>
                                                    <option value="medical" {{ $data->admincategory == 'medical' ? 'selected' : '' }}>Medical</option>
                                                    <option value="outright" {{ $data->admincategory == 'outright' ? 'selected' : '' }}>Disable/Needy</option>
                                                    <option value="ngo" {{ $data->admincategory == 'ngo' ? 'selected' : '' }}>Ngo</option>
                                                    <option value="admin" {{ $data->admincategory == 'admin' ? 'selected' : '' }}>Admin</option>
                                                    <option value="recovery" {{ $data->admincategory == 'recovery' ? 'selected' : '' }}>Recovery Loan</option>
                                                    <option value="bank" {{ $data->admincategory == 'bank' ? 'selected' : '' }}>Bank Donation</option>
                                                    <option value="rozgar" {{ $data->admincategory == 'rozgar' ? 'selected' : '' }}>Rozgar Programme</option>
                                                    <option value="transgender" {{ $data->admincategory == 'transgender' ? 'selected' : '' }}>Transgender grant</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col">
                                        <label for="bm" style="font-weight: bold;">Recovery Loan:</label>
                                    </div>
                                    <div class="col">
                                        @foreach($fund as $value)
                                        <input type="text" min="0" placeholder="" name="fundrecoveryloan" id="fundrecoveryloanAmount" inputmode="numeric" oninput="this.value = 
                                        !!this.value && Math.abs(this.value) >= 0 ? Math.abs(this.value) : null" style="padding:5px;" value="{{ $value->minrecoveryloan }}">
                                        @endforeach
                                      
                                    </div>
                                    <div class="col">
                                        <input type="text" min="0" placeholder="" name="remainingrecoveryloan" id="recoveryAmount" inputmode="numeric" oninput="this.value = 
                                        !!this.value && Math.abs(this.value) >= 0 ? Math.abs(this.value) : null" style="padding:5px;" value="{{$data->remainingrecoveryloan}}" readonly>
                                    </div>
                                    <div class="col-md-3">
                                        @php
                                            $combinedValues = '';
                                        @endphp
                                        @foreach($temp as $t)
                                            @if($t->tocategory == 'inputrecoveryamount')
                                                @php
                                                    $combinedValues .= $t->fromselectcategory . ',' . $t->amount . ' ';
                                                @endphp
                                            @endif
                                        @endforeach
                                        <p>{{ trim($combinedValues) }}</p>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <select class="form-control" name="recoverycategory" id="recoverycategory" onchange="updateCategory('recovery')" disabled>
                                                <option value="" style="text-align: left;">Select Category</option>
                                                <option value="education" {{ $data->recoverycategory == 'education' ? 'selected' : '' }}>Education</option>
                                                <option value="marriage" {{ $data->recoverycategory == 'marriage' ? 'selected' : '' }}>Marriage Grant</option>
                                                <option value="medical" {{ $data->recoverycategory == 'medical' ? 'selected' : '' }}>Medical</option>
                                                <option value="outright" {{ $data->recoverycategory == 'outright' ? 'selected' : '' }}>Disable/Needy</option>
                                                <option value="ngo" {{ $data->recoverycategory == 'ngo' ? 'selected' : '' }}>Ngo</option>
                                                <option value="admin" {{ $data->recoverycategory == 'admin' ? 'selected' : '' }}>Admin</option>
                                                <option value="recovery" {{ $data->recoverycategory == 'recovery' ? 'selected' : '' }}>Recovery Loan</option>
                                                <option value="bank" {{ $data->recoverycategory == 'bank' ? 'selected' : '' }}>Bank Donation</option>
                                                <option value="rozgar" {{ $data->recoverycategory == 'rozgar' ? 'selected' : '' }}>Rozgar Programme</option>
                                                <option value="transgender" {{ $data->recoverycategory == 'transgender' ? 'selected' : '' }}>Transgender grant</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col">
                                        <label for="bm" style="font-weight: bold;">Bank Donation:</label>
                                    </div>
                                    <div class="col">
                                        @foreach($fund as $value)
                                        <input type="text" min="0" placeholder="" name="fundbank" id="fundbankAmount" inputmode="numeric" oninput="this.value = 
                                        !!this.value && Math.abs(this.value) >= 0 ? Math.abs(this.value) : null" style="padding:5px;" value="{{ $value->minbankdonation }}">
                                        @endforeach
                                      
                                    </div>
                                    <div class="col">
                                        <input type="text" min="0" placeholder="" name="remainingbankdonation" id="bankAmount" inputmode="numeric" oninput="this.value = 
                                        !!this.value && Math.abs(this.value) >= 0 ? Math.abs(this.value) : null" style="padding:5px;" value="{{$data->remainingbankdonation}}" readonly>
                                    </div>
                                    <div class="col-md-3">
                                        @php
                                            $combinedValues = '';
                                        @endphp
                                        @foreach($temp as $t)
                                            @if($t->tocategory == 'inputbankamount')
                                                @php
                                                    $combinedValues .= $t->fromselectcategory . ',' . $t->amount . ' ';
                                                @endphp
                                            @endif
                                        @endforeach
                                        <p>{{ trim($combinedValues) }}</p>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <select class="form-control" name="bankcategory" id="bankcategory" onchange="updateCategory('bank')" disabled>
                                                <option value="" style="text-align: left;">Select Category</option>
                                                <option value="education" {{ $data->bankcategory == 'education' ? 'selected' : '' }}>Education</option>
                                                <option value="marriage" {{ $data->bankcategory == 'marriage' ? 'selected' : '' }}>Marriage Grant</option>
                                                <option value="medical" {{ $data->bankcategory == 'medical' ? 'selected' : '' }}>Medical</option>
                                                <option value="outright" {{ $data->bankcategory == 'outright' ? 'selected' : '' }}>Disable/Needy</option>
                                                <option value="ngo" {{ $data->bankcategory == 'ngo' ? 'selected' : '' }}>Ngo</option>
                                                <option value="admin" {{ $data->bankcategory == 'admin' ? 'selected' : '' }}>Admin</option>
                                                <option value="recovery" {{ $data->bankcategory == 'recovery' ? 'selected' : '' }}>Recovery Loan</option>
                                                <option value="bank" {{ $data->bankcategory == 'bank' ? 'selected' : '' }}>Bank Donation</option>
                                                <option value="rozgar" {{ $data->bankcategory == 'rozgar' ? 'selected' : '' }}>Rozgar Programme</option>
                                                <option value="transgender" {{ $data->bankcategory == 'transgender' ? 'selected' : '' }}>Transgender grant</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col">
                                        <label for="bm" style="font-weight: bold;">Rozgar programme:</label>
                                    </div>
                                    <div class="col">
                                        @foreach($fund as $value)
                                        <input type="text" min="0" placeholder="" name="fundrozgar" id="fundrozgarAmount" inputmode="numeric" oninput="this.value = 
                                        !!this.value && Math.abs(this.value) >= 0 ? Math.abs(this.value) : null" style="padding:5px;" value="{{ $value->minrozgar }}">
                                        @endforeach
                                      
                                    </div>
                                    <div class="col">
                                        <input type="text" min="0" placeholder="" name="remainingrozgar" id="rozgarAmount" inputmode="numeric" oninput="this.value = 
                                        !!this.value && Math.abs(this.value) >= 0 ? Math.abs(this.value) : null" style="padding:5px;" value="{{$data->remainingrozgar}}" readonly>
                                    </div>
                                    <div class="col-md-3">
                                        @php
                                            $combinedValues = '';
                                        @endphp
                                        @foreach($temp as $t)
                                            @if($t->tocategory == 'inputrozgaramount')
                                                @php
                                                    $combinedValues .= $t->fromselectcategory . ',' . $t->amount . ' ';
                                                @endphp
                                            @endif
                                        @endforeach
                                        <p>{{ trim($combinedValues) }}</p>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <select class="form-control" name="rozgarcategory" id="rozgarcategory" onchange="updateCategory('rozgar')" disabled>
                                                <option value="" style="text-align: left;">Select Category</option>
                                                <option value="education" {{ $data->rozgarcategory == 'education' ? 'selected' : '' }}>Education</option>
                                                <option value="marriage" {{ $data->rozgarcategory == 'marriage' ? 'selected' : '' }}>Marriage Grant</option>
                                                <option value="medical" {{ $data->rozgarcategory == 'medical' ? 'selected' : '' }}>Medical</option>
                                                <option value="outright" {{ $data->rozgarcategory == 'outright' ? 'selected' : '' }}>Disable/Needy</option>
                                                <option value="ngo" {{ $data->rozgarcategory == 'ngo' ? 'selected' : '' }}>Ngo</option>
                                                <option value="admin" {{ $data->rozgarcategory == 'admin' ? 'selected' : '' }}>Admin</option>
                                                <option value="recovery" {{ $data->rozgarcategory == 'recovery' ? 'selected' : '' }}>Recovery Loan</option>
                                                <option value="bank" {{ $data->rozgarcategory == 'bank' ? 'selected' : '' }}>Bank Donation</option>
                                                <option value="rozgar" {{ $data->rozgarcategory == 'rozgar' ? 'selected' : '' }}>Rozgar Programme</option>
                                                <option value="transgender" {{ $data->rozgarcategory == 'transgender' ? 'selected' : '' }}>Transgender grant</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                        <div class="form-group">
                                        <div id="checkbox" required>
                                              <label class = "" for="ddverify"><b>Approved and Forward</b></label>
                                              <div class="form-check form-check-inline" style="margin-left:30px; line-height: 0.5;"> 
                                              <input onclick="onlyOne(this);"  onchange="yesnoCheck(this);" class="form-check-input" name="ddapprovel" type="checkbox" id="ddapprovel" value="Yes" style="margin-top:-0.25rem">
                                              <label class="form-check-label" style="padding-left:0.25rem" for="ddverify">{{ __('Yes') }} </label>
                                              </div>
                                              <div class="form-check form-check-inline" style="margin-left:30px; line-height: 0.5;"> 
                                              <input  onclick="onlyOne(this);"  onchange="yesnoCheck(this);" class="form-check-input" name="ddapprovel" type="checkbox" id="ddapprovel" value="No" style="margin-top:-0.25rem">
                                              <label class="form-check-label" style="padding-left:0.25rem" for="ddverify">{{ __('No') }}</label>
                                             </div>
                                        </div>
                                        </div>
                                        </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                            <div class="form-group">
                                                      <strong><label class = "required" for="fundremarks" id="fundremarks" name="remarks" style="display:none">Remarks</label></strong>
                                                      <input type="text" class="form-control" id="fundddremarks" name="fundddremarks" style="display:none" placeholder="Please enter your remarks">
                                                    </div>
                                                  </div>
                                            </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-5"></div>
                                    <div class="col-md-2">
                                       <button type="submit" id="submit" class="btn" style="text-align: center;color:white;font-size:100%;background:#588739;" >
                                           Submit
                                       </button>
                                    </div>
                                    <div class="col-md-5"></div>
                                   </div>
                                   <script>
                                    function onlyOne(checkbox) {
                                      var checkboxes = document.getElementsByName('ddapprovel')
                                      checkboxes.forEach((item) => {
                                          if (item !== checkbox) item.checked = false
                                      })
                                    }
                                    
                                    function yesnoCheck(that) {
                                    
                                    if (that.value == "No") {
                                    
                                      document.getElementById("fundremarks").style.display = "inline-block";
                                      document.getElementById("fundddremarks").style.display = "inline-block";
                                    
                                    } else {
                                    
                                      document.getElementById("fundremarks").style.display = "none";
                                      document.getElementById("fundddremarks").style.display = "none";
                                    }
                                    
                                    }
                                
                                    </script>
                                
                              

                            </form>
                            @endforeach

                        </div>

                    </div>

                </div>
            </div>
        </div>
        



    </body>













