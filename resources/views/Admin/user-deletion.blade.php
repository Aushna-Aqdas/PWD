<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        </h2>
    </x-slot>

    @section('content')

        <meta charset="UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous"/>
        <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4sF0xIM+B07jRM" crossorigin="anonymous"></script>
        <style>
            .page-wrapper { max-width: 960px; margin: 30px auto; padding: 0 15px; }
            #tabSearchBox::placeholder { color: rgba(255,255,255,0.55); }
            .ops-header {
                background: linear-gradient(135deg, #1a3a5c, #2563a8);
                color: white;
                border-radius: 12px 12px 0 0;
                padding: 18px 24px 0 24px;
            }
            .ops-header h4 { margin: 0 0 14px 0; font-family: 'Segoe UI'; font-weight: 700; font-size: 18px; }
            .ops-header .nav-tabs { border-bottom: none; flex-wrap: nowrap; overflow-x: auto; }
            .ops-header .nav-tabs .nav-link {
                color: rgba(255,255,255,0.7);
                border: none;
                border-radius: 8px 8px 0 0;
                padding: 7px 14px;
                font-family: 'Segoe UI';
                font-size: 12px;
                font-weight: 600;
                background: rgba(0,0,0,0.2);
                margin-right: 3px;
                white-space: nowrap;
            }
            .ops-header .nav-tabs .nav-link:hover  { color: white; background: rgba(0,0,0,0.35); }
            .ops-header .nav-tabs .nav-link.active  { background: white; font-weight: 700; }
            .ops-header .nav-tabs .nav-link.del-tab.active { color: #c0392b; }
            .ops-header .nav-tabs .nav-link.upd-tab.active { color: #1a3a5c; }
            .ops-header .nav-tabs .nav-link.ins-tab.active { color: #155724; }

            .ops-body {
                background: white;
                border-radius: 0 0 12px 12px;
                box-shadow: 0 4px 20px rgba(0,0,0,0.1);
                padding: 26px;
            }
            .warn-red    { background: #fff3cd; border-left: 5px solid #dc3545; border-radius: 6px; padding: 11px 15px; margin-bottom: 20px; font-size: 13px; color: #721c24; }
            .warn-blue   { background: #e8f0fe; border-left: 5px solid #2563a8; border-radius: 6px; padding: 11px 15px; margin-bottom: 20px; font-size: 13px; color: #1a3a5c; }
            .warn-green  { background: #d4edda; border-left: 5px solid #28a745; border-radius: 6px; padding: 11px 15px; margin-bottom: 20px; font-size: 13px; color: #155724; }
            .mono-textarea { font-family: 'Courier New', monospace; font-size: 13px; border: 2px solid #dee2e6; border-radius: 8px; resize: vertical; }
            .mono-textarea:focus { border-color: #2563a8; box-shadow: 0 0 0 3px rgba(37,99,168,0.12); outline: none; }
            .mono-input { font-family: 'Courier New', monospace; font-size: 13px; border: 2px solid #dee2e6; border-radius: 8px; }
            .mono-input:focus { border-color: #2563a8; box-shadow: 0 0 0 3px rgba(37,99,168,0.12); outline: none; }
            .section-label { font-size: 12px; font-weight: 700; color: #495057; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 7px; }
            .cnic-badge { display: inline-block; background: #343a40; color: #f8f9fa; font-family: 'Courier New', monospace; font-size: 11px; padding: 3px 9px; border-radius: 4px; margin: 2px; }
            .sql-box { background: #1e1e1e; color: #dcdcdc; font-family: 'Courier New', monospace; font-size: 11px; border-radius: 8px; padding: 14px; max-height: 180px; overflow-y: auto; white-space: pre-wrap; word-break: break-all; line-height: 1.6; }
            .preview-section { display: none; margin-top: 16px; }
            .result-alert { border-radius: 8px; padding: 13px 16px; font-size: 13px; margin-top: 14px; display: none; }
            .result-success { background: #d4edda; border-left: 5px solid #28a745; color: #155724; }
            .result-danger  { background: #f8d7da; border-left: 5px solid #dc3545; color: #721c24; }
            hr.div { border: none; border-top: 1px solid #e9ecef; margin: 18px 0; }
            .count-pill { display: inline-block; background: #6c757d; color: white; border-radius: 20px; font-size: 11px; padding: 2px 9px; font-weight: 700; vertical-align: middle; }
        </style>

    <div class="container-fluid">
    <div class="page-wrapper">

        <div class="ops-header">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:14px;">
                <h4 style="margin:0;">⚙️ Admin Operations — Restricted Access</h4>
                <div style="position:relative;">
                    <span style="position:absolute; left:12px; top:50%; transform:translateY(-50%); font-size:13px; opacity:0.7;">🔍</span>
                    <input type="text" id="tabSearchBox"
                        placeholder="Search tabs..."
                        oninput="filterTabs(this.value)"
                        style="
                            width: 220px;
                            padding: 7px 14px 7px 34px;
                            border-radius: 20px;
                            border: 1.5px solid rgba(255,255,255,0.3);
                            background: rgba(255,255,255,0.12);
                            color: white;
                            font-size: 12px;
                            font-family: 'Segoe UI';
                            outline: none;
                            transition: all 0.2s;
                        "
                        onfocus="this.style.background='rgba(255,255,255,0.22)'; this.style.borderColor='rgba(255,255,255,0.6)'; this.style.width='280px';"
                        onblur="this.style.background='rgba(255,255,255,0.12)'; this.style.borderColor='rgba(255,255,255,0.3)'; this.style.width='220px';"
                    />
                </div>
            </div>
            <ul class="nav nav-tabs" id="opsTabs" role="tablist">
                <li class="nav-item"><a class="nav-link del-tab active" data-toggle="tab" href="#tab1"  role="tab">🗑️ Delete Users</a></li>
                <li class="nav-item"><a class="nav-link del-tab"        data-toggle="tab" href="#tab2"  role="tab">🗑️ hcboptrans</a></li>
                <li class="nav-item"><a class="nav-link del-tab"        data-toggle="tab" href="#tab3"  role="tab">🗑️ hcbopinquiry</a></li>
                <li class="nav-item"><a class="nav-link del-tab"        data-toggle="tab" href="#tab10" role="tab">🗑️ hcbop_responses</a></li>
                <li class="nav-item"><a class="nav-link del-tab"        data-toggle="tab" href="#tab18" role="tab">🗑️ hcbop_registrations</a></li>
                <li class="nav-item"><a class="nav-link del-tab"        data-toggle="tab" href="#tab21" role="tab">🗑️ himmatcards</a></li>
                <li class="nav-item"><a class="nav-link del-tab"        data-toggle="tab" href="#tab22" role="tab">🗑️ hc_verifier</a></li>
                <li class="nav-item"><a class="nav-link del-tab"        data-toggle="tab" href="#tab23" role="tab">🗑️ guardians</a></li>
                <li class="nav-item"><a class="nav-link del-tab"        data-toggle="tab" href="#tab24" role="tab">🗑️ hc_accounts</a></li>
                <li class="nav-item"><a class="nav-link del-tab"        data-toggle="tab" href="#tab27" role="tab">🗑️ sp_olddata</a></li>
                <li class="nav-item"><a class="nav-link upd-tab"        data-toggle="tab" href="#tab4"  role="tab">✏️ hcbop_topups</a></li>
                <li class="nav-item"><a class="nav-link upd-tab"        data-toggle="tab" href="#tab5"  role="tab">✏️ fund_transactions</a></li>
                <li class="nav-item"><a class="nav-link upd-tab"        data-toggle="tab" href="#tab6"  role="tab">✏️ hcbop_stats</a></li>
                <li class="nav-item"><a class="nav-link upd-tab"        data-toggle="tab" href="#tab7"  role="tab">✏️ hcbop_registrations</a></li>
                <li class="nav-item"><a class="nav-link upd-tab"        data-toggle="tab" href="#tab14" role="tab">✏️ hc_accounts</a></li>
                <li class="nav-item"><a class="nav-link upd-tab"        data-toggle="tab" href="#tab15" role="tab">✏️ hc_verifier</a></li>
                <li class="nav-item"><a class="nav-link upd-tab"        data-toggle="tab" href="#tab19" role="tab">✏️ hcbop_responses </a></li>
                <li class="nav-item"><a class="nav-link upd-tab"        data-toggle="tab" href="#tab17" role="tab">✏️ hcbop_registrations</a></li>
                <li class="nav-item"><a class="nav-link upd-tab"        data-toggle="tab" href="#tab26" role="tab">✏️ assessmentreports</a></li>
                <li class="nav-item"><a class="nav-link upd-tab"        data-toggle="tab" href="#tab28" role="tab">✏️ himmatcards</a></li>
                <li class="nav-item"><a class="nav-link upd-tab"        data-toggle="tab" href="#tab29" role="tab">✏️ hcboptrans_resp</a></li>
                <li class="nav-item"><a class="nav-link upd-tab"        data-toggle="tab" href="#tab32" role="tab">✏️ pwdpinfos</a></li>
                <li class="nav-item"><a class="nav-link upd-tab"        data-toggle="tab" href="#tab33" role="tab">✏️ assessmentreports+</a></li>
                <li class="nav-item"><a class="nav-link upd-tab"        data-toggle="tab" href="#tab34" role="tab">✏️ docforms</a></li>
                <li class="nav-item"><a class="nav-link upd-tab"        data-toggle="tab" href="#tab35" role="tab">✏️ appointments</a></li>
                <li class="nav-item"><a class="nav-link upd-tab"        data-toggle="tab" href="#tab36" role="tab">✏️ users</a></li>
                <li class="nav-item"><a class="nav-link upd-tab"        data-toggle="tab" href="#tab41" role="tab">✏️ pwdconcessioncnic</a></li>
                <li class="nav-item"><a class="nav-link upd-tab"        data-toggle="tab" href="#tab43" role="tab">✏️ hcbopinquiry_resp</a></li>
                <li class="nav-item"><a class="nav-link upd-tab"        data-toggle="tab" href="#tab45" role="tab">✏️ pcrdpnos</a></li>
                <li class="nav-item"><a class="nav-link ins-tab"        data-toggle="tab" href="#tab40" role="tab">➕ pwdconcessioncnic</a></li>
                <li class="nav-item"><a class="nav-link ins-tab"        data-toggle="tab" href="#tab42" role="tab">➕ pwdconcessions</a></li>
                <li class="nav-item"><a class="nav-link ins-tab"        data-toggle="tab" href="#tab30" role="tab">➕ hcboptrans_resp</a></li>
                <li class="nav-item"><a class="nav-link ins-tab"        data-toggle="tab" href="#tab31" role="tab">➕ hcbopinquiry_resp</a></li>
                <li class="nav-item"><a class="nav-link ins-tab"        data-toggle="tab" href="#tab8"  role="tab">➕ hc_accounts</a></li>
                <li class="nav-item"><a class="nav-link ins-tab"        data-toggle="tab" href="#tab9"  role="tab">➕ hcbop_regist</a></li>
                <li class="nav-item"><a class="nav-link ins-tab"        data-toggle="tab" href="#tab11" role="tab">➕ himmatcards</a></li>
                <li class="nav-item"><a class="nav-link ins-tab"        data-toggle="tab" href="#tab12" role="tab">➕ hc_verifier</a></li>
                <li class="nav-item"><a class="nav-link ins-tab"        data-toggle="tab" href="#tab13" role="tab">➕ guardians</a></li>
                <li class="nav-item"><a class="nav-link ins-tab"        data-toggle="tab" href="#tab20" role="tab">➕ hcbop_tempblock</a></li>
                <li class="nav-item"><a class="nav-link ins-tab"        data-toggle="tab" href="#tab25" role="tab">➕ hcbop_topups</a></li>
                <li class="nav-item"><a class="nav-link ins-tab"        data-toggle="tab" href="#tab37" role="tab">➕ hcbop_stats</a></li>
                <li class="nav-item"><a class="nav-link ins-tab"        data-toggle="tab" href="#tab38" role="tab">➕ hc_guardian_topup</a></li>
                <li class="nav-item"><a class="nav-link ins-tab"        data-toggle="tab" href="#tab39" role="tab">➕ hcbop_reg_old</a></li>
                <li class="nav-item"><a class="nav-link ins-tab"        data-toggle="tab" href="#tab44" role="tab">➕ himmatcards (from assess.)</a></li>
                <li class="nav-item"><a class="nav-link ins-tab"        data-toggle="tab" href="#tab46" role="tab">➕ fund_transactions</a></li>
                <li class="nav-item"><a class="nav-link ins-tab"        data-toggle="tab" href="#tab47" role="tab">➕ docprofiles</a></li>
                <li class="nav-item"><a class="nav-link ins-tab"        data-toggle="tab" href="#tab48" role="tab">➕ regds</a></li>
                <li class="nav-item"><a class="nav-link ins-tab"        data-toggle="tab" href="#tab49" role="tab">➕ regbs</a></li>
                
            </ul>
        </div>

        <div class="ops-body">
        <div class="tab-content" id="opsTabsContent">


            {{-- TAB 1 — DELETE Users --}}
            <div class="tab-pane fade show active" id="tab1" role="tabpanel">
                <div class="warn-red">⚠️ <strong>DELETE:</strong> Users matching CNIC or CRMS.</div>
                
                {{-- Filters --}}
                <div class="form-group">
                <label class="section-label">Optional Filters</label>
                <div class="d-flex align-items-center flex-wrap mt-1" style="gap:16px;">
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" id="filter1_regn" checked>
                        <label class="form-check-label" for="filter1_regn">Filter <code>regn IS NULL</code></label>
                    </div>
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" id="filter1_regnum" checked>
                        <label class="form-check-label" for="filter1_regnum">Filter <code>regnum IS NULL</code></label>
                    </div>
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" id="filter1_role" checked>
                        <label class="form-check-label" for="filter1_role">Filter <code>roles.id = 15</code></label>
                    </div>
                </div>
            </div>

                <div class="form-group">
                    <label class="section-label">CNIC / CRMS Numbers</label>
                    <small class="text-muted d-block mb-1">separated each number with a comma or on a new line</small>
                    <textarea id="input1" class="form-control mono-textarea" rows="5" placeholder="3310034019357&#10;3310278693626&#10;..."></textarea>
                </div>
                <div class="preview-section" id="preview1">
                    <hr class="div"/>
                    <div class="section-label">Parsed <span class="count-pill" id="count1">0</span></div>
                    <div id="badges1" style="margin-bottom:12px;"></div>
                    <div class="section-label">SQL Preview</div>
                    <div class="sql-box" id="sql1"></div>
                </div>
                <div class="result-alert result-success" id="res1s"></div>
                <div class="result-alert result-danger"  id="res1e"></div>
                <hr class="div"/>
                <div class="d-flex justify-content-between">
                    <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                    <div style="display:flex;gap:8px;">
                        <button class="btn btn-dark btn-sm" onclick="doPreview(1)">👁 Preview</button>
                        <button class="btn btn-danger btn-sm" id="execBtn1" style="display:none;" onclick="doDelete(1,'{{ route('admin.delete-users.execute') }}')">🗑️ Execute Delete</button>
                    </div>
                </div>
            </div>


            {{-- TAB 2 — DELETE hcboptrans_responses --}}
        <div class="tab-pane fade" id="tab2" role="tabpanel">
            <div class="warn-red">⚠️ <strong>DELETE:</strong> <code>hcboptrans_responses</code> — filters select karo.</div>
            
            {{-- Filters --}}
            <div class="form-group">
                <label class="section-label">Filters</label>
                <div class="d-flex align-items-center flex-wrap mt-1" style="gap:16px;">
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" id="responseCodeFilter2" checked onchange="refreshPreview2()">
                        <label class="form-check-label" for="responseCodeFilter2">Filter by <code>responseCode != 200</code></label>
                    </div>
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" id="intFlagFilter2" onchange="refreshPreview2()">
                        <label class="form-check-label" for="intFlagFilter2">Filter by <code>int_flag IS NOT NULL</code></label>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="section-label">pwdpinfos_id Numbers</label>
                <small class="text-muted d-block mb-1">Separated each number with a comma or on a new line</small>
                <textarea id="input2" class="form-control mono-textarea" rows="5" placeholder="100043&#10;101546&#10;..."></textarea>
            </div>
            <div class="preview-section" id="preview2">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count2">0</span></div>
                <div id="badges2" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql2"></div>
            </div>
            <div class="result-alert result-success" id="res2s"></div>
            <div class="result-alert result-danger"  id="res2e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreview2()">👁 Preview</button>
                    <button class="btn btn-danger btn-sm" id="execBtn2" style="display:none;" onclick="doDelete2('{{ route('admin.delete-users.hcboptrans') }}')">🗑️ Execute Delete</button>
                </div>
            </div>
        </div>


            {{-- TAB 3 — DELETE hcbopinquiry_responses --}}
            <div class="tab-pane fade" id="tab3" role="tabpanel">
                <div class="warn-red">⚠️ <strong>DELETE:</strong> <code>hcbopinquiry_responses</code> and <code>pwdpinfos_id</code> latest record delete .</div>
                <div class="form-group">
                    <label class="section-label">pwdpinfos_id Numbers</label>
                    <small class="text-muted d-block mb-1">Separate each number with a comma or on a new line</small>
                    <textarea id="input3" class="form-control mono-textarea" rows="5" placeholder="100043&#10;101546&#10;..."></textarea>
                </div>
                <div class="preview-section" id="preview3">
                    <hr class="div"/>
                    <div class="section-label">Parsed <span class="count-pill" id="count3">0</span></div>
                    <div id="badges3" style="margin-bottom:12px;"></div>
                    <div class="section-label">SQL Preview</div>
                    <div class="sql-box" id="sql3"></div>
                </div>
                <div class="result-alert result-success" id="res3s"></div>
                <div class="result-alert result-danger"  id="res3e"></div>
                <hr class="div"/>
                <div class="d-flex justify-content-between">
                    <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                    <div style="display:flex;gap:8px;">
                        <button class="btn btn-dark btn-sm" onclick="doPreview(3)">👁 Preview</button>
                        <button class="btn btn-danger btn-sm" id="execBtn3" style="display:none;" onclick="doDelete(3,'{{ route('admin.delete-users.hcbopinquiry') }}')">🗑️ Execute Delete</button>
                    </div>
                </div>
            </div>


           {{-- TAB 10 — DELETE hcbop_responses --}}
           <div class="tab-pane fade" id="tab10" role="tabpanel">
                <div class="warn-red">⚠️ <strong>DELETE:</strong> <code>hcbop_responses</code> on <code>responseCode != 200</code> records.</div>

                {{-- Optional Filters --}}
                <div class="form-group">
                    <label class="section-label">Optional Filters</label>
                    <div class="d-flex align-items-center flex-wrap mt-1" style="gap:16px;">
                        <div class="d-flex align-items-center" style="gap:8px;">
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" id="sedToggle10" onchange="toggleSed10()">
                                <label class="form-check-label" for="sedToggle10">Filter by <code>sed</code></label>
                            </div>
                            <input type="number" id="sedVal10" class="form-control form-control-sm mono-input"
                                style="width:75px; display:none;" value="2" min="0"
                                oninput="refreshPreview10()">
                        </div>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="accountFilter10" onchange="refreshPreview10()">
                            <label class="form-check-label" for="accountFilter10">Filter by <code>account_no IS NOT NULL</code></label>
                        </div>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="noAccountFilter10" onchange="refreshPreview10()">
                            <label class="form-check-label" for="noAccountFilter10">Filter by <code>account_no IS NULL</code></label>
                        </div>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="msgFilter10" onchange="refreshPreview10()">
                            {{-- ✅ label update --}}
                            <label class="form-check-label" for="msgFilter10">
                                Filter by <code>responseMessage</code> errors
                                <small class="text-muted">(pwdpinfos_id is optional)</small>
                            </label>
                        </div>
                    </div>
                </div>

                {{-- pwdpinfos_id textarea --}}
                <div class="form-group">
                    {{-- ✅ label mein optional note --}}
                    <label class="section-label">
                        pwdpinfos_id Numbers
                        <small class="text-muted text-lowercase font-weight-normal">
                            (optional — sirf responseMessage filter alone on ho to)
                        </small>
                    </label>
                    <small class="text-muted d-block mb-1">Separate each number with a comma or on a new line</small>
                    <textarea id="input10" class="form-control mono-textarea" rows="5" placeholder="100043&#10;101546&#10;..."></textarea>
                </div>

                <div class="preview-section" id="preview10">
                    <hr class="div"/>
                    <div class="section-label">Parsed <span class="count-pill" id="count10">0</span></div>
                    <div id="badges10" style="margin-bottom:12px;"></div>
                    <div class="section-label">SQL Preview</div>
                    <div class="sql-box" id="sql10"></div>
                </div>
                <div class="result-alert result-success" id="res10s"></div>
                <div class="result-alert result-danger"  id="res10e"></div>
                <hr class="div"/>
                <div class="d-flex justify-content-between">
                    <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                    <div style="display:flex;gap:8px;">
                        {{-- ✅ doPreview(10) → doPreview10() --}}
                        <button class="btn btn-dark btn-sm" onclick="doPreview10()">👁 Preview</button>
                        <button class="btn btn-danger btn-sm" id="execBtn10" style="display:none;"
                            onclick="doDelete10('{{ route('admin.delete-users.hcbop-responses') }}')">🗑️ Execute Delete</button>
                    </div>
                </div>
            </div>
            {{-- TAB 18 — DELETE hcbop_registrations --}}
            <div class="tab-pane fade" id="tab18" role="tabpanel">
                <div class="warn-red">⚠️ <strong>DELETE:</strong> <code>hcbop_registrations</code> — optional filters: <code>sed</code>, <code>account_no IS NOT NULL</code>, <code>responseCode != 200</code>.</div>

                {{-- Optional Filters --}}
                <div class="form-group">
                    <label class="section-label">Optional Filters</label>
                    <div class="d-flex align-items-center flex-wrap mt-1" style="gap:16px;">
                        <div class="d-flex align-items-center" style="gap:8px;">
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" id="sedToggle18" onchange="toggleSed18()">
                                <label class="form-check-label" for="sedToggle18">Filter by <code>sed</code></label>
                            </div>
                            <input type="number" id="sedVal18" class="form-control form-control-sm mono-input"
                                style="width:75px; display:none;" value="2" min="0"
                                oninput="refreshPreview18()">
                        </div>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="accountFilter18" onchange="refreshPreview18()">
                            <label class="form-check-label" for="accountFilter18">Filter by <code>account_no IS NOT NULL</code></label>
                        </div>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="responseCodeFilter18" onchange="refreshPreview18()">
                            <label class="form-check-label" for="responseCodeFilter18">Filter by <code>responseCode != 200</code></label>
                        </div>
                    </div>
                </div>

                {{-- pwdpinfos_id textarea --}}
                <div class="form-group">
                    <label class="section-label">pwdpinfos_id Numbers</label>
                    <small class="text-muted d-block mb-1">Separate each number with a comma or on a new line</small>
                    <textarea id="input18" class="form-control mono-textarea" rows="5" placeholder="100043&#10;101546&#10;..."></textarea>
                </div>

                <div class="preview-section" id="preview18">
                    <hr class="div"/>
                    <div class="section-label">Parsed <span class="count-pill" id="count18">0</span></div>
                    <div id="badges18" style="margin-bottom:12px;"></div>
                    <div class="section-label">SQL Preview</div>
                    <div class="sql-box" id="sql18"></div>
                </div>
                <div class="result-alert result-success" id="res18s"></div>
                <div class="result-alert result-danger"  id="res18e"></div>
                <hr class="div"/>
                <div class="d-flex justify-content-between">
                    <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                    <div style="display:flex;gap:8px;">
                        <button class="btn btn-dark btn-sm" onclick="doPreview18()">👁 Preview</button>
                        <button class="btn btn-danger btn-sm" id="execBtn18" style="display:none;" onclick="doDelete18('{{ route('admin.delete-users.hcbop-registrations') }}')">🗑️ Execute Delete</button>
                    </div>
                </div>
            </div>

           {{-- TAB 4 — UPDATE hcbop_topups CASE WHEN --}}
            <div class="tab-pane fade" id="tab4" role="tabpanel">
                <div class="warn-blue">✏️ <strong>UPDATE hcbop_topups:</strong> Column select karo — CASE WHEN per-row style update.</div>

                <div class="form-group">
                    <label class="section-label">Column For Update</label>
                    <select id="val4col" class="form-control mono-input">
                        <option value="pwdpinfos_id">pwdpinfos_id</option>
                        <option value="registrations_id">registrations_id</option>
                        <option value="soft_del">soft_del</option>
                        <option value="director_verification">director_verification</option>
                        <option value="verification_date">verification_date</option>
                        <option value="transactions2">transactions2</option>
                        <option value="transactions3">transactions3</option>
                        <option value="transactions4">transactions4</option>
                        <option value="transactions5">transactions5</option>
                        <option value="transactions6">transactions6</option>
                        <option value="transactions7" >transactions7</option>
                        <option value="transactions8" selected>transactions8</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="section-label">pwdpinfos_id — Values</label>
                    <small class="text-muted d-block mb-1">
                        Each row: <code>pwdpinfos_id | value</code><br>
                        Example: <code>311666 | 19052</code>
                    </small>
                    <textarea id="input4" class="form-control mono-textarea" rows="8"
                        placeholder="311666 | 19052&#10;312000 | 20100&#10;..."></textarea>
                </div>

                <div class="preview-section" id="preview4">
                    <hr class="div"/>
                    <div class="section-label">Parsed <span class="count-pill" id="count4">0</span> rows</div>
                    <div id="badges4" style="margin-bottom:12px;"></div>
                    <div class="section-label">SQL Preview</div>
                    <div class="sql-box" id="sql4"></div>
                </div>
                <div class="result-alert result-success" id="res4s"></div>
                <div class="result-alert result-danger"  id="res4e"></div>
                <hr class="div"/>
                <div class="d-flex justify-content-between">
                    <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                    <div style="display:flex;gap:8px;">
                        <button class="btn btn-dark btn-sm" onclick="doPreviewUpdate4()">👁 Preview</button>
                        <button class="btn btn-primary btn-sm" id="execBtn4" style="display:none;"
                            onclick="doUpdate4('{{ route('admin.update.topups') }}')">✏️ Execute Update</button>
                    </div>
                </div>
            </div>

            {{-- TAB 5 — UPDATE fund_transactions --}}
            <div class="tab-pane fade" id="tab5" role="tabpanel">
                <div class="warn-blue">✏️ <strong>UPDATE fund_transactions:</strong> <code>transaction_no</code> field update.</div>
                <div class="form-group">
                    <label class="section-label">transaction_no Value</label>
                    <input type="text" id="val5" class="form-control mono-input" placeholder="e.g. 3"/>
                </div>
                <div class="form-group">
                    <label class="section-label">pwdpinfos_id Numbers</label>
                    <small class="text-muted d-block mb-1">Separate each number with a comma or on a new line</small>
                    <textarea id="input5" class="form-control mono-textarea" rows="5" placeholder="112967&#10;113045&#10;..."></textarea>
                </div>
                <div class="preview-section" id="preview5">
                    <hr class="div"/>
                    <div class="section-label">Parsed <span class="count-pill" id="count5">0</span></div>
                    <div id="badges5" style="margin-bottom:12px;"></div>
                    <div class="section-label">SQL Preview</div>
                    <div class="sql-box" id="sql5"></div>
                </div>
                <div class="result-alert result-success" id="res5s"></div>
                <div class="result-alert result-danger"  id="res5e"></div>
                <hr class="div"/>
                <div class="d-flex justify-content-between">
                    <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                    <div style="display:flex;gap:8px;">
                        <button class="btn btn-dark btn-sm" onclick="doPreviewUpdate(5)">👁 Preview</button>
                        <button class="btn btn-primary btn-sm" id="execBtn5" style="display:none;" onclick="doUpdate(5,'{{ route('admin.update.fund-transactions') }}')">✏️ Execute Update</button>
                    </div>
                </div>
            </div>


            {{-- TAB 6 — UPDATE hcbop_stats --}}
            <div class="tab-pane fade" id="tab6" role="tabpanel">
                <div class="warn-blue">✏️ <strong>UPDATE hcbop_stats:</strong> Columns select karo — CASE WHEN style. <code>null</code> supported.</div>

                <div class="form-group">
                    <label class="section-label">Columns For Update <small class="text-muted text-lowercase font-weight-normal">(Choose Multiple)</small></label>
                    <select id="val6cols" class="form-control mono-input" multiple size="4" style="height:auto;">
                        <option value="pwdpinfos_id"         >pwdpinfos_id</option>
                        <option value="cnic"         >cnic</option>
                        <option value="inquiry"      selected>inquiry</option>
                        <option value="registration" >registration</option>
                        <option value="topup"        selected>topup</option>
                    </select>
                    <small class="text-muted">Ctrl + Click for multiple columns</small>
                </div>

                <div class="form-group">
                    <label class="section-label">pwdpinfos_id — Values</label>
                    <small class="text-muted d-block mb-1">
                        Each row: <code>pwdpinfos_id | col1_value | col2_value ...</code> — same order as selected columns.<br>
                        Use <code>null</code> (case-insensitive) to set a field to NULL.<br>
                        Example (inquiry + topup): <code>111458 | null | null</code>
                    </small>
                    <textarea id="input6" class="form-control mono-textarea" rows="8"
                        placeholder="111458 | null | null&#10;112967 | 2 | 3&#10;..."></textarea>
                </div>

                <div class="preview-section" id="preview6">
                    <hr class="div"/>
                    <div class="section-label">Parsed <span class="count-pill" id="count6">0</span> rows</div>
                    <div id="badges6" style="margin-bottom:12px;"></div>
                    <div class="section-label">SQL Preview</div>
                    <div class="sql-box" id="sql6"></div>
                </div>
                <div class="result-alert result-success" id="res6s"></div>
                <div class="result-alert result-danger"  id="res6e"></div>
                <hr class="div"/>
                <div class="d-flex justify-content-between">
                    <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                    <div style="display:flex;gap:8px;">
                        <button class="btn btn-dark btn-sm" onclick="doPreviewUpdate6()">👁 Preview</button>
                        <button class="btn btn-primary btn-sm" id="execBtn6" style="display:none;"
                            onclick="doUpdate6('{{ route('admin.update.hcbop-stats') }}')">✏️ Execute Update</button>
                    </div>
                </div>
            </div>


            {{-- TAB 7 — UPDATE hcbop_registrations --}}
            <div class="tab-pane fade" id="tab7" role="tabpanel">
                <div class="warn-blue">✏️ <strong>UPDATE hcbop_registrations:</strong> JOIN <code>hc_accounts</code> on <code>pwdpinfos_id</code> — sync pwdpinfos_id, cnic, phone, name, dob, fatherorhusband_name, cnicissue_date, gender.</div>
                <div class="form-group">
                    <label class="section-label">pwdpinfos_id Numbers</label>
                    <small class="text-muted d-block mb-1">Separate each number with a comma or on a new line</small>
                    <textarea id="input7" class="form-control mono-textarea" rows="5" placeholder="48210&#10;421934&#10;..."></textarea>
                </div>
                <div class="preview-section" id="preview7">
                    <hr class="div"/>
                    <div class="section-label">Parsed <span class="count-pill" id="count7">0</span></div>
                    <div id="badges7" style="margin-bottom:12px;"></div>
                    <div class="section-label">SQL Preview</div>
                    <div class="sql-box" id="sql7"></div>
                </div>
                <div class="result-alert result-success" id="res7s"></div>
                <div class="result-alert result-danger"  id="res7e"></div>
                <hr class="div"/>
                <div class="d-flex justify-content-between">
                    <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                    <div style="display:flex;gap:8px;">
                        <button class="btn btn-dark btn-sm" onclick="doPreviewUpdate(7)">👁 Preview</button>
                        <button class="btn btn-primary btn-sm" id="execBtn7" style="display:none;" onclick="doUpdate(7,'{{ route('admin.update.hcbop-registrations') }}')">✏️ Execute Update</button>
                    </div>
                </div>
            </div>


            {{-- TAB 8 — INSERT hc_accounts --}}
            <div class="tab-pane fade" id="tab8" role="tabpanel">
                <div class="warn-green">➕ <strong>INSERT hc_accounts:</strong> Paste raw SQL VALUES rows below. Each row: <code>('pwdpinfos_id','name','relationship','father_spouse_name','gender','cnic','dob','district','tehsil','address','cnic_issuedate','batch_no','beneficiary_status','phone','created_at','updated_at')</code></div>
                <div class="form-group">
                    <label class="section-label">SQL VALUES — Paste rows here</label>
                    <small class="text-muted d-block mb-1">Paste the full INSERT VALUES block (comma-separated rows). Each row must have exactly 16 fields in the correct column order.</small>
                    <textarea id="input8raw" class="form-control mono-textarea" rows="10" placeholder="('288504','Ghulam Hussain Zia','Father','Allah Yar','Male','3330222533985','01-06-1977','9','90','Street no 3...','23-11-2018','Batch-SED','guardian','03007645720','2026-05-14 00:00:00','2026-05-14 00:00:00'),&#10;('313164','Syed Muhammad Irfan shah','Father','Muhammad Tufail shah','Male','3310590051911','01-01-1987','9','90','Jilani pura...','27-04-2021','Batch-SED','guardian','03496074458','2026-05-14 00:00:00','2026-05-14 00:00:00')"></textarea>
                </div>
                <div class="preview-section" id="preview8">
                    <hr class="div"/>
                    <div class="section-label">Parsed <span class="count-pill" id="count8">0</span> rows</div>
                    <div id="badges8" style="margin-bottom:12px;"></div>
                    <div class="section-label">SQL Preview</div>
                    <div class="sql-box" id="sql8"></div>
                </div>
                <div class="result-alert result-success" id="res8s"></div>
                <div class="result-alert result-danger"  id="res8e"></div>
                <hr class="div"/>
                <div class="d-flex justify-content-between">
                    <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                    <div style="display:flex;gap:8px;">
                        <button class="btn btn-dark btn-sm" onclick="doPreviewInsert()">👁 Preview</button>
                        <button class="btn btn-success btn-sm" id="execBtn8" style="display:none;" onclick="doInsert('{{ route('admin.insert.hc-accounts') }}')">➕ Execute Insert</button>
                    </div>
                </div>
            </div>


            {{-- TAB 9 — INSERT hcbop_registrations FROM hc_accounts --}}
            <div class="tab-pane fade" id="tab9" role="tabpanel">
                <div class="warn-green">➕ <strong>INSERT hcbop_registrations:</strong> Insert records from <code>hc_accounts</code> JOIN <code>bdistricts</code>, <code>btehsils</code>, <code>himmatcards</code> for given <code>pwdpinfos_id</code>.</div>
                <div class="form-group">
                    <label class="section-label">pwdpinfos_id Numbers</label>
                    <small class="text-muted d-block mb-1">Separate each number with a comma or on a new line</small>
                    <textarea id="input9" class="form-control mono-textarea" rows="5" placeholder="288504&#10;313164&#10;..."></textarea>
                </div>
                <div class="preview-section" id="preview9">
                    <hr class="div"/>
                    <div class="section-label">Parsed <span class="count-pill" id="count9">0</span></div>
                    <div id="badges9" style="margin-bottom:12px;"></div>
                    <div class="section-label">SQL Preview</div>
                    <div class="sql-box" id="sql9"></div>
                </div>
                <div class="result-alert result-success" id="res9s"></div>
                <div class="result-alert result-danger"  id="res9e"></div>
                <hr class="div"/>
                <div class="d-flex justify-content-between">
                    <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                    <div style="display:flex;gap:8px;">
                        <button class="btn btn-dark btn-sm" onclick="doPreview9()">👁 Preview</button>
                        <button class="btn btn-success btn-sm" id="execBtn9" style="display:none;" onclick="doInsert9('{{ route('admin.insert.hcbop-registrations') }}')">➕ Execute Insert</button>
                    </div>
                </div>
            </div>
            {{-- TAB 13 — INSERT guardians FROM hc_accounts --}}
        <div class="tab-pane fade" id="tab13" role="tabpanel">
            <div class="warn-green">➕ <strong>INSERT guardians:</strong> Insert records from <code>hc_accounts</code> for given <code>pwdpinfos_id</code>. Splits name into firstname/lastname automatically.</div>
            <div class="form-group">
                <label class="section-label">pwdpinfos_id Numbers</label>
                <small class="text-muted d-block mb-1">Separate each number with a comma or on a new line</small>
                <textarea id="input13" class="form-control mono-textarea" rows="5" placeholder="288504&#10;313164&#10;..."></textarea>
            </div>
            <div class="preview-section" id="preview13">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count13">0</span></div>
                <div id="badges13" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql13"></div>
            </div>
            <div class="result-alert result-success" id="res13s"></div>
            <div class="result-alert result-danger"  id="res13e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreview13()">👁 Preview</button>
                    <button class="btn btn-success btn-sm" id="execBtn13" style="display:none;" onclick="doInsert13('{{ route('admin.insert.guardians') }}')">➕ Execute Insert</button>
                </div>
            </div>
        </div>


            {{-- TAB 11 — INSERT himmatcards --}}
            <div class="tab-pane fade" id="tab11" role="tabpanel">
                <div class="warn-green">➕ <strong>INSERT himmatcards:</strong> Paste raw SQL VALUES rows below. Each row: <code>('pwdpinfos_id','district','tehsil','board','fittowork','pmt_score','sed','school','assigned_to','assign_date','batch_no','verified','verified_date','created_at','updated_at','emis_code')</code></div>
                <div class="form-group">
                    <label class="section-label">SQL VALUES — Paste rows here</label>
                    <small class="text-muted d-block mb-1">Paste the full INSERT VALUES block. Each row must have exactly 16 fields in the correct column order.</small>
                    <textarea id="input11raw" class="form-control mono-textarea" rows="10" placeholder="('288504','9','90','Board1','Yes','25.5','SED1','SPED-001','UserA','2026-01-01','Batch-SED','1','2026-01-05','2026-05-14 00:00:00','2026-05-14 00:00:00','EMIS001'),&#10;..."></textarea>
                </div>
                <div class="preview-section" id="preview11">
                    <hr class="div"/>
                    <div class="section-label">Parsed <span class="count-pill" id="count11">0</span> rows</div>
                    <div id="badges11" style="margin-bottom:12px;"></div>
                    <div class="section-label">SQL Preview</div>
                    <div class="sql-box" id="sql11"></div>
                </div>
                <div class="result-alert result-success" id="res11s"></div>
                <div class="result-alert result-danger"  id="res11e"></div>
                <hr class="div"/>
                <div class="d-flex justify-content-between">
                    <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                    <div style="display:flex;gap:8px;">
                        <button class="btn btn-dark btn-sm" onclick="doPreviewInsert11()">👁 Preview</button>
                        <button class="btn btn-success btn-sm" id="execBtn11" style="display:none;" onclick="doInsert11('{{ route('admin.insert.himmatcards') }}')">➕ Execute Insert</button>
                    </div>
                </div>
            </div>


            {{-- TAB 12 — INSERT hc_verifier --}}
            <div class="tab-pane fade" id="tab12" role="tabpanel">
                <div class="warn-green">➕ <strong>INSERT hc_verifier:</strong> Paste raw SQL VALUES rows below. Each row: <code>('verifier_id','pwdpinfos_id','himmat_id','district','tehsil','board','picture','verification_status','verified_date','status_remarks','employment_status','designation','govt_employe','longitude','latitude','beneficiary_info','cnic_issuedate','assistive_device','duplicate_value','created_at','updated_at')</code></div>
                <div class="form-group">
                    <label class="section-label">SQL VALUES — Paste rows here</label>
                    <small class="text-muted d-block mb-1">Each row must have exactly 21 fields in the correct column order.</small>
                    <textarea id="input12raw" class="form-control mono-textarea" rows="10" placeholder="('1','288504','55','9','90','Board1','pic.jpg','verified','2026-01-05','OK','employed','Teacher','1','74.12','31.55','info...','23-11-2018','device','0','2026-05-14 00:00:00','2026-05-14 00:00:00'),&#10;..."></textarea>
                </div>
                <div class="preview-section" id="preview12">
                    <hr class="div"/>
                    <div class="section-label">Parsed <span class="count-pill" id="count12">0</span> rows</div>
                    <div id="badges12" style="margin-bottom:12px;"></div>
                    <div class="section-label">SQL Preview</div>
                    <div class="sql-box" id="sql12"></div>
                </div>
                <div class="result-alert result-success" id="res12s"></div>
                <div class="result-alert result-danger"  id="res12e"></div>
                <hr class="div"/>
                <div class="d-flex justify-content-between">
                    <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                    <div style="display:flex;gap:8px;">
                        <button class="btn btn-dark btn-sm" onclick="doPreviewInsert12()">👁 Preview</button>
                        <button class="btn btn-success btn-sm" id="execBtn12" style="display:none;" onclick="doInsert12('{{ route('admin.insert.hc-verifier') }}')">➕ Execute Insert</button>
                    </div>
                </div>
            </div>


            {{-- TAB 14 — UPDATE hc_accounts CASE WHEN --}}
            <div class="tab-pane fade" id="tab14" role="tabpanel">
                <div class="warn-blue">✏️ <strong>UPDATE hc_accounts:</strong> Multiple columns — CASE WHEN style. pwdpinfos_id <em>ya</em> CNIC mode choose karo.</div>

                {{-- Column selector --}}
                <div class="form-group">
                    <label class="section-label">Columns For Update <small class="text-muted text-lowercase font-weight-normal">(Choose Multiple)</small></label>
                    <select id="val14cols" class="form-control mono-input" multiple size="10" style="height:auto;">
                    <option value="pwdpinfos_id">pwdpinfos_id</option>
                    <option value="registrations_id">registrations_id</option>
                    <option value="name">name</option>
                    <option value="relationship">relationship</option>
                    <option value="father_spouse_name">father_spouse_name</option>
                    <option value="gender">gender</option>
                    <option value="cnic">cnic</option>
                    <option value="dob">dob</option>
                    <option value="district">district</option>
                    <option value="tehsil">tehsil</option>
                    <option value="address">address</option>
                    <option value="cnic_issuedate">cnic_issuedate</option>
                    <option value="directorverification">directorverification</option>
                    <option value="segment_id">segment_id</option>
                    <option value="segment_name">segment_name</option>
                    <option value="batch_no" selected>batch_no</option>
                    <option value="beneficiary_status">beneficiary_status</option>
                    <option value="account_no">account_no</option>
                    <option value="account_status">account_status</option>
                    <option value="cardstatus">cardstatus</option>
                    <option value="adate">adate</option>
                    <option value="retrieval_ref_no">retrieval_ref_no</option>
                    <option value="phone">phone</option>
                    <option value="data_ex_check">data_ex_check</option>
                    <option value="apicheck">apicheck</option>
                    <option value="soft_del">soft_del</option>
                    <option value="trans_issues">trans_issues</option>
                    <option value="trans_send">trans_send</option>
                    <option value="guardian_update">guardian_update</option>
                    <option value="created_at">created_at</option>
                    <option value="updated_at">updated_at</option>
                    <option value="card_no">card_no</option>
                    <option value="bvs">bvs</option>
                    <option value="remarks">remarks</option>
                    <option value="bvs_status">bvs_status</option>
                    <option value="updated_bvs_status">updated_bvs_status</option>
                    <option value="int_flag">int_flag</option>
                    <option value="campofficer_id">campofficer_id</option>
                    <option value="camp_date">camp_date</option>
                    <option value="camp_photo">camp_photo</option>
                    <option value="cash_from">cash_from</option>
                    <option value="updated_by">updated_by</option>
                    <option value="pending_acc">pending_acc</option>
                    <option value="is_invalid">is_invalid</option>
                </select>
                <small class="text-muted">Ctrl + Click for multiple columns</small>
                </div>

                {{-- Mode Toggle --}}
                <div class="form-group">
                    <label class="section-label">Input Mode</label>
                    <div class="d-flex align-items-center flex-wrap mt-1" style="gap:20px;">
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="cnicFilter14" onchange="toggleCnic14()">
                            <label class="form-check-label" for="cnicFilter14">
                                <strong>CNIC Mode</strong> <small class="text-muted">(CASE WHEN cnic = ...)</small>
                            </label>
                        </div>
                    </div>
                </div>

                {{-- Optional Filters --}}
                <div class="form-group">
                    <label class="section-label">Optional WHERE Filters</label>
                    <div class="d-flex align-items-center flex-wrap mt-1" style="gap:16px;">
                        {{-- SED filter --}}
                        <div class="d-flex align-items-center" style="gap:8px;">
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" id="sedToggle14" onchange="toggleSed14()">
                                <label class="form-check-label" for="sedToggle14">Filter by <code>sed</code></label>
                            </div>
                            <input type="number" id="sedVal14" class="form-control form-control-sm mono-input"
                                style="width:75px; display:none;" value="2" min="0"
                                oninput="refreshSql14()">
                        </div>
                        {{-- account_no IS NULL --}}
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="nullAccountFilter14" onchange="refreshSql14()">
                            <label class="form-check-label" for="nullAccountFilter14">Filter by <code>account_no IS NULL</code></label>
                        </div>
                    </div>
                </div>

                {{-- BLOCK A: pwdpinfos_id mode (default) --}}
                <div id="pwdpBlock14">
                    <div class="form-group">
                        <label class="section-label">pwdpinfos_id — Values</label>
                        <small class="text-muted d-block mb-1">
                            Each row: <code>pwdpinfos_id | col1_value | col2_value ...</code> — same order as selected columns.<br>
                            Example (batch_no selected): <code>279972 | Batch-8</code>
                        </small>
                        <textarea id="input14" class="form-control mono-textarea" rows="8"
                            placeholder="279972 | Batch-8&#10;105639 | Batch-8&#10;112345 | Batch-9&#10;..."></textarea>
                    </div>
                </div>

                {{-- BLOCK B: CNIC mode (hidden by default) --}}
                <div id="cnicValBlock14" style="display:none;">
                    <div class="form-group">
                        <label class="section-label">CNIC — Values</label>
                        <small class="text-muted d-block mb-1">
                            Each row: <code>cnic | col1_value | col2_value ...</code> — same order as selected columns.<br>
                            Example (batch_no selected): <code>1350114414245 | Batch-SED</code><br>
                            Example (batch_no + soft_del): <code>1350114414245 | Batch-SED | 0</code>
                        </small>
                        <textarea id="cnicValInput14" class="form-control mono-textarea" rows="8"
                            placeholder="1350114414245 | Batch-SED&#10;3310034019357 | Batch-8&#10;3520298354763 | Batch-9&#10;..."
                            oninput="refreshSql14()"></textarea>
                    </div>
                </div>

                <div class="preview-section" id="preview14">
                    <hr class="div"/>
                    <div class="section-label">Parsed <span class="count-pill" id="count14">0</span> rows</div>
                    <div id="badges14" style="margin-bottom:12px;"></div>
                    <div class="section-label">SQL Preview</div>
                    <div class="sql-box" id="sql14"></div>
                </div>
                <div class="result-alert result-success" id="res14s"></div>
                <div class="result-alert result-danger"  id="res14e"></div>
                <hr class="div"/>
                <div class="d-flex justify-content-between">
                    <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                    <div style="display:flex;gap:8px;">
                        <button class="btn btn-dark btn-sm" onclick="doPreviewUpdate14()">👁 Preview</button>
                        <button class="btn btn-primary btn-sm" id="execBtn14" style="display:none;"
                            onclick="doUpdate14('{{ route('admin.update.hc-accounts') }}')">✏️ Execute Update</button>
                    </div>
                </div>
            </div>

        {{-- TAB 15 — UPDATE hc_verifier CASE WHEN (multi-column) --}}
        <div class="tab-pane fade" id="tab15" role="tabpanel">
            <div class="warn-blue">✏️ <strong>UPDATE hc_verifier:</strong> Column select karo — CASE WHEN style. <code>null</code> supported.</div>

            <div class="form-group">
                <label class="section-label">Columns For Update <small class="text-muted text-lowercase font-weight-normal">(Choose Multiple)</small></label>
                <select id="val15cols" class="form-control mono-input" multiple size="10" style="height:auto;">
                    <option value="pwdpinfos_id">pwdpinfos_id</option>
                    <option value="verifier_id">verifier_id</option>
                    <option value="himmat_id">himmat_id</option>
                    <option value="district">district</option>
                    <option value="tehsil">tehsil</option>
                    <option value="board">board</option>
                    <option value="picture">picture</option>
                    <option value="verification_status" selected>verification_status</option>
                    <option value="verified_date">verified_date</option>
                    <option value="status_remarks">status_remarks</option>
                    <option value="employment_status">employment_status</option>
                    <option value="designation">designation</option>
                    <option value="govt_employe">govt_employe</option>
                    <option value="longitude">longitude</option>
                    <option value="latitude">latitude</option>
                    <option value="beneficiary_info">beneficiary_info</option>
                    <option value="cnic_issuedate">cnic_issuedate</option>
                    <option value="assistive_device">assistive_device</option>
                    <option value="duplicate_value">duplicate_value</option>
                </select>
                <small class="text-muted">Ctrl + Click for multiple columns</small>
            </div>

            <div class="form-group">
                <label class="section-label">pwdpinfos_id — Values</label>
                <small class="text-muted d-block mb-1">
                    Each row: <code>pwdpinfos_id | col1_value | col2_value ...</code> — same order as selected columns.<br>
                    Use <code>null</code> (case-insensitive) to set a field to NULL.<br>
                    Example (verification_status selected): <code>196768 | Not in my school</code>
                </small>
                <textarea id="input15" class="form-control mono-textarea" rows="8"
                    placeholder="196768 | Not in my school&#10;200000 | verified&#10;..."></textarea>
            </div>

            <div class="preview-section" id="preview15">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count15">0</span> rows</div>
                <div id="badges15" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql15"></div>
            </div>
            <div class="result-alert result-success" id="res15s"></div>
            <div class="result-alert result-danger"  id="res15e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreviewUpdate15()">👁 Preview</button>
                    <button class="btn btn-primary btn-sm" id="execBtn15" style="display:none;"
                        onclick="doUpdate15('{{ route('admin.update.hc-verifier') }}')">✏️ Execute Update</button>
                </div>
            </div>
        </div>


        {{-- TAB 16 — UPDATE hcbop_responses CASE WHEN --}}
        {{-- TAB 19 — UPDATE hcbop_responses CASE WHEN multi-column (user-selected) --}}
        <div class="tab-pane fade" id="tab19" role="tabpanel">
            <div class="warn-blue">✏️ <strong>UPDATE hcbop_responses:</strong> Apni marzi ke columns select karo — CASE WHEN style update.</div>

            <div class="form-group">
                <label class="section-label">Columns For Update <small class="text-muted text-lowercase font-weight-normal">(Choose Multiple)</small></label>
                <select id="val19cols" class="form-control mono-input" multiple size="7" style="height:auto;">
                    <option value="pwdpinfos_id">pwdpinfos_id</option>
                    <option value="responseCode">responseCode</option>
                    <option value="responseMessage">responseMessage</option>
                    <option value="retrieval_Reference_Number">retrieval_Reference_Number</option>
                    <option value="created_at">created_at</option>
                    <option value="updated_at">updated_at</option>
                </select>
                <small class="text-muted">Ctrl + Click for multiple columns</small>
            </div>

            <div class="form-group">
                <label class="section-label">pwdpinfos_id — Values</label>
                <small class="text-muted d-block mb-1">
                    Each row: <code>pwdpinfos_id | col1_value | col2_value ...</code> — same order as selected columns.<br>
                    Example (responseMessage + retrieval_Reference_Number + responseCode selected):<br>
                    <code>514783 | Record Successfully Saved... | SWHC5795451597 | 200</code>
                </small>
                <textarea id="input19" class="form-control mono-textarea" rows="10"
                    placeholder="514783 | Record Successfully Saved and Authorized, Customer Account Number is 908... | SWHC5795451597 | 200&#10;599425 | Record Successfully Saved... | SWHC4889035286 | 200&#10;..."></textarea>
            </div>

            <div class="preview-section" id="preview19">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count19">0</span> rows</div>
                <div id="badges19" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql19"></div>
            </div>
            <div class="result-alert result-success" id="res19s"></div>
            <div class="result-alert result-danger"  id="res19e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreviewUpdate19()">👁 Preview</button>
                    <button class="btn btn-primary btn-sm" id="execBtn19" style="display:none;"
                        onclick="doUpdate19('{{ route('admin.update.hcbop-responses-multi') }}')">✏️ Execute Update</button>
                </div>
            </div>
        </div>

        {{-- TAB 17 — UPDATE hcbop_registrations CASE WHEN --}}
        <div class="tab-pane fade" id="tab17" role="tabpanel">
            <div class="warn-blue">✏️ <strong>UPDATE hcbop_registrations:</strong> Column select karo, CASE WHEN style update.</div>
            <div class="form-group">
                <label class="section-label">Column For Update</label>
                <select id="val17col" class="form-control mono-input">
                    <option value="pwdpinfos_id">pwdpinfos_id</option>
                    <option value="cnic">cnic</option>
                    <option value="phone">phone</option>
                    <option value="name">name</option>
                    <option value="dob">dob</option>
                    <option value="fatherorhusband_name">fatherorhusband_name</option>
                    <option value="cnicissue_date">cnicissue_date</option>
                    <option value="gender">gender</option>
                    <option value="placeofbirth">placeofbirth</option>
                    <option value="address">address</option>
                    <option value="district">district</option>
                    <option value="tehsil">tehsil</option>
                    <option value="eligible_date">eligible_date</option>
                    <option value="soft_del">soft_del</option>
                    <option value="softdel_reason">softdel_reason</option>
                    <option value="block_bop">block_bop</option>
                    <option value="block_reason">block_reason</option>
                    <option value="update_bop">update_bop</option>
                    <option value="special_hc">special_hc</option>
                    <option value="temp_block">temp_block</option>
                    <option value="block_unblock">block_unblock</option>
                </select>
            </div>
            <div class="form-group">
                <label class="section-label">pwdpinfos_id — Values</label>
                <small class="text-muted d-block mb-1">
                    Har row: <code>pwdpinfos_id | value</code><br>
                    Example: <code>279972 | verified</code>
                </small>
                <textarea id="input17" class="form-control mono-textarea" rows="8" placeholder="279972 | value1&#10;105639 | value2&#10;..."></textarea>
            </div>
            <div class="preview-section" id="preview17">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count17">0</span> rows</div>
                <div id="badges17" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql17"></div>
            </div>
            <div class="result-alert result-success" id="res17s"></div>
            <div class="result-alert result-danger"  id="res17e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreviewUpdate17()">👁 Preview</button>
                    <button class="btn btn-primary btn-sm" id="execBtn17" style="display:none;" onclick="doUpdate17('{{ route('admin.update.hcbop-registrations-case') }}')">✏️ Execute Update</button>
                </div>
            </div>
        </div>
        {{-- TAB 20 — INSERT hcbop_tempblock --}}
        <div class="tab-pane fade" id="tab20" role="tabpanel">
            <div class="warn-green">➕ <strong>INSERT hcbop_tempblock:</strong> Enter <code>pwdpinfos_id | account_no</code> pairs — one per line.</div>
            <div class="form-group">
                <label class="section-label">pwdpinfos_id — account_no pairs</label>
                <small class="text-muted d-block mb-1">
                    Each row: <code>pwdpinfos_id | account_no</code><br>
                    Example: <code>240088 | 9080881497900019</code>
                </small>
                <textarea id="input20" class="form-control mono-textarea" rows="8"
                    placeholder="240088 | 9080881497900019&#10;324067 | 9080389053500016&#10;386547 | 9080389052300011&#10;..."></textarea>
            </div>
            <div class="preview-section" id="preview20">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count20">0</span> rows</div>
                <div id="badges20" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql20"></div>
            </div>
            <div class="result-alert result-success" id="res20s"></div>
            <div class="result-alert result-danger"  id="res20e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreviewInsert20()">👁 Preview</button>
                    <button class="btn btn-success btn-sm" id="execBtn20" style="display:none;"
                        onclick="doInsert20('{{ route('admin.insert.hcbop-tempblock') }}')">➕ Execute Insert</button>
                </div>
            </div>
        </div>
                {{-- TAB 21 — DELETE himmatcards --}}
        <div class="tab-pane fade" id="tab21" role="tabpanel">
            <div class="warn-red">⚠️ <strong>DELETE:</strong> <code>himmatcards</code> by <code>pwdpinfos_id</code>.</div>
            <div class="form-group">
                <label class="section-label">pwdpinfos_id Numbers</label>
                <small class="text-muted d-block mb-1">Separate each number with a comma or on a new line</small>
                <textarea id="input21" class="form-control mono-textarea" rows="5" placeholder="63136&#10;100043&#10;..."></textarea>
            </div>
            <div class="preview-section" id="preview21">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count21">0</span></div>
                <div id="badges21" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql21"></div>
            </div>
            <div class="result-alert result-success" id="res21s"></div>
            <div class="result-alert result-danger"  id="res21e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreviewSimpleDel(21,'himmatcards')">👁 Preview</button>
                    <button class="btn btn-danger btn-sm" id="execBtn21" style="display:none;"
                        onclick="doSimpleDel(21,'{{ route('admin.delete-users.himmatcards') }}')">🗑️ Execute Delete</button>
                </div>
            </div>
        </div>

        {{-- TAB 22 — DELETE hc_verifier --}}
        <div class="tab-pane fade" id="tab22" role="tabpanel">
            <div class="warn-red">⚠️ <strong>DELETE:</strong> <code>hc_verifier</code> by <code>pwdpinfos_id</code>.</div>
            <div class="form-group">
                <label class="section-label">pwdpinfos_id Numbers</label>
                <small class="text-muted d-block mb-1">Separate each number with a comma or on a new line</small>
                <textarea id="input22" class="form-control mono-textarea" rows="5" placeholder="63136&#10;100043&#10;..."></textarea>
            </div>
            <div class="preview-section" id="preview22">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count22">0</span></div>
                <div id="badges22" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql22"></div>
            </div>
            <div class="result-alert result-success" id="res22s"></div>
            <div class="result-alert result-danger"  id="res22e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreviewSimpleDel(22,'hc_verifier')">👁 Preview</button>
                    <button class="btn btn-danger btn-sm" id="execBtn22" style="display:none;"
                        onclick="doSimpleDel(22,'{{ route('admin.delete-users.hc-verifier') }}')">🗑️ Execute Delete</button>
                </div>
            </div>
        </div>

        {{-- TAB 23 — DELETE guardians --}}
        <div class="tab-pane fade" id="tab23" role="tabpanel">
            <div class="warn-red">⚠️ <strong>DELETE:</strong> <code>guardians</code> by <code>pwdpinfos_id</code>.</div>
            <div class="form-group">
                <label class="section-label">pwdpinfos_id Numbers</label>
                <small class="text-muted d-block mb-1">Separate each number with a comma or on a new line</small>
                <textarea id="input23" class="form-control mono-textarea" rows="5" placeholder="63136&#10;100043&#10;..."></textarea>
            </div>
            <div class="preview-section" id="preview23">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count23">0</span></div>
                <div id="badges23" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql23"></div>
            </div>
            <div class="result-alert result-success" id="res23s"></div>
            <div class="result-alert result-danger"  id="res23e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreviewSimpleDel(23,'guardians')">👁 Preview</button>
                    <button class="btn btn-danger btn-sm" id="execBtn23" style="display:none;"
                        onclick="doSimpleDel(23,'{{ route('admin.delete-users.guardians') }}')">🗑️ Execute Delete</button>
                </div>
            </div>
        </div>

        {{-- TAB 24 — DELETE hc_accounts --}}
        <div class="tab-pane fade" id="tab24" role="tabpanel">
            <div class="warn-red">⚠️ <strong>DELETE:</strong> <code>hc_accounts</code> by <code>pwdpinfos_id</code>.</div>
            <div class="form-group">
                <label class="section-label">pwdpinfos_id Numbers</label>
                <small class="text-muted d-block mb-1">Separate each number with a comma or on a new line</small>
                <textarea id="input24" class="form-control mono-textarea" rows="5" placeholder="63136&#10;100043&#10;..."></textarea>
            </div>
            <div class="preview-section" id="preview24">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count24">0</span></div>
                <div id="badges24" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql24"></div>
            </div>
            <div class="result-alert result-success" id="res24s"></div>
            <div class="result-alert result-danger"  id="res24e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreviewSimpleDel(24,'hc_accounts')">👁 Preview</button>
                    <button class="btn btn-danger btn-sm" id="execBtn24" style="display:none;"
                        onclick="doSimpleDel(24,'{{ route('admin.delete-users.hc-accounts') }}')">🗑️ Execute Delete</button>
                </div>
            </div>
        </div>

        {{-- TAB 25 — INSERT hcbop_topups --}}
        <div class="tab-pane fade" id="tab25" role="tabpanel">
            <div class="warn-green">➕ <strong>INSERT hcbop_topups:</strong> Enter <code>pwdpinfos_id | registrations_id | director_verification | verification_date</code> — one per line.</div>
            <div class="form-group">
                <label class="section-label">Rows</label>
                <small class="text-muted d-block mb-1">
                    Each row: <code>pwdpinfos_id | registrations_id | director_verification | verification_date</code><br>
                    Example: <code>3048 | 121529 | 1 | 2026-06-01</code>
                </small>
                <textarea id="input25" class="form-control mono-textarea" rows="8"
                    placeholder="3048 | 121529 | 1 | 2026-06-01&#10;5012 | 130042 | 1 | 2026-06-01&#10;..."></textarea>
            </div>
            <div class="preview-section" id="preview25">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count25">0</span> rows</div>
                <div id="badges25" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql25"></div>
            </div>
            <div class="result-alert result-success" id="res25s"></div>
            <div class="result-alert result-danger"  id="res25e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreviewInsert25()">👁 Preview</button>
                    <button class="btn btn-success btn-sm" id="execBtn25" style="display:none;"
                        onclick="doInsert25('{{ route('admin.insert.hcbop-topups') }}')">➕ Execute Insert</button>
                </div>
            </div>
        </div>
        {{-- TAB 26 — UPDATE assessmentreports CASE WHEN --}}
        <div class="tab-pane fade" id="tab26" role="tabpanel">
            <div class="warn-blue">✏️ <strong>UPDATE assessmentreports:</strong> Select columns — CASE WHEN style. Supports <code>null</code> values.</div>

            <div class="form-group">
                <label class="section-label">Columns For Update <small class="text-muted text-lowercase font-weight-normal">(Choose Multiple)</small></label>
                <select id="val26cols" class="form-control mono-input" multiple size="6" style="height:auto;">
                    <option value="pwdpinfos_id">pwdpinfos_id</option>
                    <option value="swofficer"         selected>swofficer</option>
                    <option value="swofficerverified" selected>swofficerverified</option>
                    <option value="reasonswofficer"   selected>reasonswofficer</option>
                    <option value="swofficerdate"     selected>swofficerdate</option>
                </select>
                <small class="text-muted">Ctrl + Click for multiple columns</small>
            </div>

            <div class="form-group">
                <label class="section-label">pwdpinfos_id — Values</label>
                <small class="text-muted d-block mb-1">
                    Each row: <code>pwdpinfos_id | col1_value | col2_value ...</code> — same order as selected columns.<br>
                    Use <code>null</code> (case-insensitive) to set a field to NULL.<br>
                    Example (all 4 sw columns selected): <code>718923 | null | null | null | null</code>
                </small>
                <textarea id="input26" class="form-control mono-textarea" rows="8"
                    placeholder="718923 | null | null | null | null&#10;719000 | 5 | 1 | reason text | 2026-06-01&#10;..."></textarea>
            </div>

            <div class="preview-section" id="preview26">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count26">0</span> rows</div>
                <div id="badges26" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql26"></div>
            </div>
            <div class="result-alert result-success" id="res26s"></div>
            <div class="result-alert result-danger"  id="res26e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreviewUpdate26()">👁 Preview</button>
                    <button class="btn btn-primary btn-sm" id="execBtn26" style="display:none;"
                        onclick="doUpdate26('{{ route('admin.update.assessmentreports') }}')">✏️ Execute Update</button>
                </div>
            </div>
        </div>

        {{-- TAB 27 — DELETE sp_olddata by CNIC or CRMS --}}
        <div class="tab-pane fade" id="tab27" role="tabpanel">
            <div class="warn-red">⚠️ <strong>DELETE:</strong> <code>sp_olddata</code> — matches on <code>cnic OR crms</code>.</div>
            <div class="form-group">
                <label class="section-label">CNIC / CRMS Numbers</label>
                <small class="text-muted d-block mb-1">Separate each number with a comma or on a new line</small>
                <textarea id="input27" class="form-control mono-textarea" rows="5"
                    placeholder="3460358594666&#10;3330404497326&#10;..."></textarea>
            </div>
            <div class="preview-section" id="preview27">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count27">0</span></div>
                <div id="badges27" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql27"></div>
            </div>
            <div class="result-alert result-success" id="res27s"></div>
            <div class="result-alert result-danger"  id="res27e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreview27()">👁 Preview</button>
                    <button class="btn btn-danger btn-sm" id="execBtn27" style="display:none;"
                        onclick="doDelete27('{{ route('admin.delete-users.sp-olddata') }}')">🗑️ Execute Delete</button>
                </div>
            </div>
        </div>
        {{-- TAB 28 — UPDATE himmatcards CASE WHEN --}}
        <div class="tab-pane fade" id="tab28" role="tabpanel">
            <div class="warn-blue">✏️ <strong>UPDATE himmatcards:</strong> Select columns — CASE WHEN style. <code>null</code> supported.</div>

            <div class="form-group">
                <label class="section-label">Columns For Update <small class="text-muted text-lowercase font-weight-normal">(Choose Multiple)</small></label>
                <select id="val28cols" class="form-control mono-input" multiple size="10" style="height:auto;">
                    <option value="pwdpinfos_id">pwdpinfos_id</option>
                    <option value="district">district</option>
                    <option value="tehsil">tehsil</option>
                    <option value="board">board</option>
                    <option value="fittowork">fittowork</option>
                    <option value="pmt_score">pmt_score</option>
                    <option value="sed">sed</option>
                    <option value="school">school</option>
                    <option value="special_case">special_case</option>
                    <option value="assigned_to">assigned_to</option>
                    <option value="assign_date">assign_date</option>
                    <option value="batch_no">batch_no</option>
                    <option value="verified">verified</option>
                    <option value="verified_date">verified_date</option>
                    <option value="soft_del">soft_del</option>
                    <option value="soft_del_reason">soft_del_reason</option>
                    <option value="migfrom_district">migfrom_district</option>
                    <option value="migrated_date">migrated_date</option>
                    <option value="emis_code" selected>emis_code</option>
                </select>
                <small class="text-muted">Ctrl + Click for multiple columns</small>
            </div>

            <div class="form-group">
                <label class="section-label">pwdpinfos_id — Values</label>
                <small class="text-muted d-block mb-1">
                    Each row: <code>pwdpinfos_id | col1_value | col2_value ...</code> — same order as selected columns.<br>
                    Use <code>null</code> (case-insensitive) to set a field to NULL.<br>
                    Example (emis_code selected): <code>196768 | 9010105</code>
                </small>
                <textarea id="input28" class="form-control mono-textarea" rows="8"
                    placeholder="196768 | 9010105&#10;200000 | null&#10;..."></textarea>
            </div>

            <div class="preview-section" id="preview28">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count28">0</span> rows</div>
                <div id="badges28" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql28"></div>
            </div>
            <div class="result-alert result-success" id="res28s"></div>
            <div class="result-alert result-danger"  id="res28e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreviewUpdate28()">👁 Preview</button>
                    <button class="btn btn-primary btn-sm" id="execBtn28" style="display:none;"
                        onclick="doUpdate28('{{ route('admin.update.himmatcards') }}')">✏️ Execute Update</button>
                </div>
            </div>
        </div>
        {{-- TAB 29 — UPDATE hcboptrans_responses CASE WHEN --}}
        <div class="tab-pane fade" id="tab29" role="tabpanel">
            <div class="warn-blue">✏️ <strong>UPDATE hcboptrans_responses:</strong> Select columns — CASE WHEN style. <code>null</code> supported.</div>

            {{-- Key Mode --}}
            <div class="form-group">
                <label class="section-label">Key Mode</label>
                <div class="d-flex align-items-center flex-wrap mt-1" style="gap:20px;">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="keyMode29" id="km29_pwdp" value="pwdpinfos_id" checked onchange="onKeyMode29Change()">
                        <label class="form-check-label" for="km29_pwdp"><code>pwdpinfos_id</code></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="keyMode29" id="km29_id" value="id" onchange="onKeyMode29Change()">
                        <label class="form-check-label" for="km29_id"><code>id</code> (primary key)</label>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="section-label">Columns For Update <small class="text-muted text-lowercase font-weight-normal">(Choose Multiple)</small></label>
                <select id="val29cols" class="form-control mono-input" multiple size="4" style="height:auto;">
                    <option value="pwdpinfos_id"               selected>pwdpinfos_id</option>
                    <option value="responseCode"               selected>responseCode</option>
                    <option value="responseMessage"            selected>responseMessage</option>
                    <option value="retrieval_Reference_Number" selected>retrieval_Reference_Number</option>
                </select>
                <small class="text-muted">Ctrl + Click for multiple columns</small>
            </div>

            <div class="form-group">
                <label class="section-label" id="label29Key">pwdpinfos_id — Values</label>
                <small class="text-muted d-block mb-1" id="hint29Key">
                    Each row: <code>pwdpinfos_id | col1_value | col2_value ...</code> — same order as selected columns.<br>
                    Example (all 3 selected): <code>105553 | 200 | GW-SAV-03-Transaction completed Succesfully | SWHC8729994061731959</code>
                </small>
                <textarea id="input29" class="form-control mono-textarea" rows="8"
                    placeholder="105553 | 200 | GW-SAV-03-Transaction completed Succesfully | SWHC8729994061731959&#10;..."></textarea>
            </div>

            <div class="preview-section" id="preview29">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count29">0</span> rows</div>
                <div id="badges29" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql29"></div>
            </div>
            <div class="result-alert result-success" id="res29s"></div>
            <div class="result-alert result-danger"  id="res29e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreviewUpdate29()">👁 Preview</button>
                    <button class="btn btn-primary btn-sm" id="execBtn29" style="display:none;"
                        onclick="doUpdate29('{{ route('admin.update.hcboptrans-responses') }}')">✏️ Execute Update</button>
                </div>
            </div>
        </div>
                {{-- TAB 30 — INSERT hcboptrans_responses --}}
        <div class="tab-pane fade" id="tab30" role="tabpanel">
            <div class="warn-green">➕ <strong>INSERT hcboptrans_responses:</strong> Paste raw SQL VALUES rows below. Each row: <code>('pwdpinfos_id','cnic','responseCode','responseMessage','retrieval_Reference_Number','created_at','updated_at')</code></div>
            <div class="form-group">
                <label class="section-label">SQL VALUES — Paste rows here</label>
                <small class="text-muted d-block mb-1">Each row must have exactly 7 fields in the correct column order.</small>
                <textarea id="input30raw" class="form-control mono-textarea" rows="10"
                    placeholder="('293545','3520245955133','200','GW-SAV-03-Transaction completed','SWHC123456','2024-09-27 14:28:09','2024-09-27 14:28:09'),&#10;..."></textarea>
            </div>
            <div class="preview-section" id="preview30">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count30">0</span> rows</div>
                <div id="badges30" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql30"></div>
            </div>
            <div class="result-alert result-success" id="res30s"></div>
            <div class="result-alert result-danger"  id="res30e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreviewInsert30()">👁 Preview</button>
                    <button class="btn btn-success btn-sm" id="execBtn30" style="display:none;"
                        onclick="doInsert30('{{ route('admin.insert.hcboptrans-responses') }}')">➕ Execute Insert</button>
                </div>
            </div>
        </div>

        {{-- TAB 31 — INSERT hcbopinquiry_responses --}}
        <div class="tab-pane fade" id="tab31" role="tabpanel">
            <div class="warn-green">➕ <strong>INSERT hcbopinquiry_responses:</strong> Paste raw SQL VALUES rows below. Each row: <code>('pwdpinfos_id','cnic','account_no','responseCode','responseMessage','retrieval_Reference_Number','created_at','updated_at')</code></div>
            <div class="form-group">
                <label class="section-label">SQL VALUES — Paste rows here</label>
                <small class="text-muted d-block mb-1">Each row must have exactly 8 fields in the correct column order.</small>
                <textarea id="input31raw" class="form-control mono-textarea" rows="10"
                    placeholder="('293545','3520245955133','9080389116600016','200','User data found','SWHC8729994061731959','2024-09-27 14:28:09','2024-09-27 14:28:09'),&#10;..."></textarea>
            </div>
            <div class="preview-section" id="preview31">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count31">0</span> rows</div>
                <div id="badges31" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql31"></div>
            </div>
            <div class="result-alert result-success" id="res31s"></div>
            <div class="result-alert result-danger"  id="res31e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreviewInsert31()">👁 Preview</button>
                    <button class="btn btn-success btn-sm" id="execBtn31" style="display:none;"
                        onclick="doInsert31('{{ route('admin.insert.hcbopinquiry-responses') }}')">➕ Execute Insert</button>
                </div>
            </div>
        </div>
        {{-- TAB 32 — UPDATE pwdpinfos (CNIC key) --}}
       {{-- TAB 32 — UPDATE pwdpinfos (CNIC / id / user_id key) --}}
        <div class="tab-pane fade" id="tab32" role="tabpanel">
            <div class="warn-blue">✏️ <strong>UPDATE pwdpinfos:</strong> Key mode choose karo (<code>cnic</code> / <code>id</code> / <code>user_id</code>) — CASE WHEN style. <code>null</code> supported.</div>

            {{-- Key Mode Selector --}}
            <div class="form-group">
                <label class="section-label">Key Mode</label>
                <div class="d-flex align-items-center flex-wrap mt-1" style="gap:20px;">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="keyMode32" id="km32_cnic" value="cnic" checked onchange="onKeyMode32Change()">
                        <label class="form-check-label" for="km32_cnic"><code>cnic</code></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="keyMode32" id="km32_id" value="id" onchange="onKeyMode32Change()">
                        <label class="form-check-label" for="km32_id"><code>pwdpinfos.id</code></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="keyMode32" id="km32_user_id" value="user_id" onchange="onKeyMode32Change()">
                        <label class="form-check-label" for="km32_user_id"><code>user_id</code></label>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="section-label">Columns For Update <small class="text-muted text-lowercase font-weight-normal">(Choose Multiple)</small></label>
                <select id="val32cols" class="form-control mono-input" multiple size="8" style="height:auto;">
                    <option value="user_id">user_id</option>
                    <option value="firstname" selected>firstname</option>
                    <option value="lastname">lastname</option>
                    <option value="relationship">relationship</option>
                    <option value="father_spouse_name">father_spouse_name</option>
                    <option value="gender">gender</option>
                    <option value="cnic">cnic</option>
                    <option value="cnicIssuanceDate">cnicIssuanceDate</option>
                    <option value="agegroup">agegroup</option>
                    <option value="dob">dob</option>
                    <option value="qualification">qualification</option>
                    <option value="maritalstatus">maritalstatus</option>
                    <option value="depfamily">depfamily</option>
                    <option value="religion">religion</option>
                    <option value="typeofd">typeofd</option>
                    <option value="causeofd">causeofd</option>
                    <option value="causeofdreason">causeofdreason</option>
                    <option value="paddress">paddress</option>
                    <option value="ppaddress">ppaddress</option>
                    <option value="nationality">nationality</option>
                    <option value="province">province</option>
                    <option value="district">district</option>
                    <option value="tehsil">tehsil</option>
                    <option value="phone">phone</option>
                    <option value="regdate">regdate</option>
                    <option value="vehicle">vehicle</option>
                    <option value="vehicle_id">vehicle_id</option>
                    <option value="vehicledocstatus">vehicledocstatus</option>
                    <option value="disabilitycnic">disabilitycnic</option>
                    <option value="aboutcnic">aboutcnic</option>
                    <option value="appdata">appdata</option>
                    <option value="source">source</option>
                    <option value="pmtscore">pmtscore</option>
                    <option value="pmtcheck">pmtcheck</option>
                </select>
                <small class="text-muted">Ctrl + Click for multiple columns</small>
            </div>

            <div class="form-group">
                <label class="section-label" id="label32Key">CNIC — Values</label>
                <small class="text-muted d-block mb-1" id="hint32Key">
                    Each row: <code>cnic | col1_value | col2_value ...</code> — same order as selected columns.<br>
                    Use <code>null</code> (case-insensitive) to set NULL.<br>
                    Example (firstname selected): <code>3740517893211 | Essa</code>
                </small>
                <textarea id="input32" class="form-control mono-textarea" rows="8"
                    placeholder="3740517893211 | Essa&#10;3310034019357 | Ahmad&#10;..."></textarea>
            </div>

            <div class="preview-section" id="preview32">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count32">0</span> rows</div>
                <div id="badges32" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql32"></div>
            </div>
            <div class="result-alert result-success" id="res32s"></div>
            <div class="result-alert result-danger"  id="res32e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreviewUpdate32()">👁 Preview</button>
                    <button class="btn btn-primary btn-sm" id="execBtn32" style="display:none;"
                        onclick="doUpdate32('{{ route('admin.update.pwdpinfos') }}')">✏️ Execute Update</button>
                </div>
            </div>
        </div>
        
        {{-- TAB 33 — UPDATE assessmentreports FULL columns --}}
        <div class="tab-pane fade" id="tab33" role="tabpanel">
            <div class="warn-blue">✏️ <strong>UPDATE assessmentreports (full):</strong> All columns available — pwdpinfos_id key, CASE WHEN style. <code>null</code> supported.</div>
            <div class="form-group">
                <label class="section-label">Columns For Update <small class="text-muted text-lowercase font-weight-normal">(Choose Multiple)</small></label>
                <select id="val33cols" class="form-control mono-input" multiple size="10" style="height:auto;">
                    <option value="pwdpinfos_id"              >pwdpinfos_id</option>
                    <option value="aprovince">aprovince</option>
                    <option value="adistrict">adistrict</option>
                    <option value="aboard">aboard</option>
                    <option value="adate" selected>adate</option>
                    <option value="expdate">expdate</option>
                    <option value="regnum">regnum</option>
                    <option value="regb">regb</option>
                    <option value="regn">regn</option>
                    <option value="regdep">regdep</option>
                    <option value="regdepremarks">regdepremarks</option>
                    <option value="fittowork">fittowork</option>
                    <option value="fitjob">fitjob</option>
                    <option value="prosthesis">prosthesis</option>
                    <option value="dtraining">dtraining</option>
                    <option value="equipment">equipment</option>
                    <option value="mtreatment">mtreatment</option>
                    <option value="cmdhq">cmdhq</option>
                    <option value="cmdhqverified">cmdhqverified</option>
                    <option value="reasoncmdhq">reasoncmdhq</option>
                    <option value="cmdhqdate">cmdhqdate</option>
                    <option value="vocationalm">vocationalm</option>
                    <option value="vocationalmverified">vocationalmverified</option>
                    <option value="reasonvocationalm">reasonvocationalm</option>
                    <option value="vocationalmdate">vocationalmdate</option>
                    <option value="technicalm">technicalm</option>
                    <option value="technicalmverified">technicalmverified</option>
                    <option value="reasontechnicalm">reasontechnicalm</option>
                    <option value="technicalmdate">technicalmdate</option>
                    <option value="swofficer">swofficer</option>
                    <option value="swofficerverified">swofficerverified</option>
                    <option value="reasonswofficer">reasonswofficer</option>
                    <option value="swofficerdate">swofficerdate</option>
                    <option value="pmtscore">pmtscore</option>
                    <option value="appdata">appdata</option>
                    <option value="updatestatus">updatestatus</option>
                    <option value="backtomsoremarks">backtomsoremarks</option>
                    <option value="created_at">created_at</option>
                    <option value="updated_at">updated_at</option>
                    <option value="pcrdp_flag">pcrdp_flag</option>
                </select>
                <small class="text-muted">Ctrl + Click for multiple columns</small>
            </div>
            <div class="form-group">
                <label class="section-label">pwdpinfos_id — Values</label>
                <small class="text-muted d-block mb-1">
                    Each row: <code>pwdpinfos_id | col1_value | col2_value ...</code> — same order as selected columns.<br>
                    Use <code>null</code> to set NULL. Example (adate selected): <code>154978 | 2021-02-28</code>
                </small>
                <textarea id="input33" class="form-control mono-textarea" rows="8"
                    placeholder="154978 | 2021-02-28&#10;155000 | 2021-03-01&#10;..."></textarea>
            </div>
            <div class="preview-section" id="preview33">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count33">0</span> rows</div>
                <div id="badges33" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql33"></div>
            </div>
            <div class="result-alert result-success" id="res33s"></div>
            <div class="result-alert result-danger"  id="res33e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreviewUpdate33()">👁 Preview</button>
                    <button class="btn btn-primary btn-sm" id="execBtn33" style="display:none;"
                        onclick="doUpdate33('{{ route('admin.update.assessmentreports-full') }}')">✏️ Execute Update</button>
                </div>
            </div>
        </div>
        
        {{-- TAB 34 — UPDATE docforms --}}
        <div class="tab-pane fade" id="tab34" role="tabpanel">
            <div class="warn-blue">✏️ <strong>UPDATE docforms:</strong> pwdpinfos_id key — CASE WHEN style. <code>null</code> supported.</div>
            <div class="form-group">
                <label class="section-label">Columns For Update <small class="text-muted text-lowercase font-weight-normal">(Choose Multiple)</small></label>
                <select id="val34cols" class="form-control mono-input" multiple size="8" style="height:auto;">
                    <option value="pwdpinfos_id"              >pwdpinfos_id</option>
                    <option value="docprofile_id">docprofile_id</option>
                    <option value="boardnum">boardnum</option>
                    <option value="board_id" selected>board_id</option>
                    <option value="pac_id">pac_id</option>
                    <option value="boarddate">boarddate</option>
                    <option value="docfname">docfname</option>
                    <option value="doclname">doclname</option>
                    <option value="edit_vendordn">edit_vendordn</option>
                    <option value="pmdc">pmdc</option>
                    <option value="docdate">docdate</option>
                    <option value="natureofd">natureofd</option>
                    <option value="typeofd">typeofd</option>
                    <option value="causeofd">causeofd</option>
                    <option value="causeofdreason">causeofdreason</option>
                    <option value="pactyperemarks">pactyperemarks</option>
                    <option value="suggestcause">suggestcause</option>
                    <option value="remarks">remarks</option>
                    <option value="pacremarks">pacremarks</option>
                    <option value="pac_approval">pac_approval</option>
                    <option value="attachment">attachment</option>
                    <option value="prosthisis">prosthisis</option>
                    <option value="mequip">mequip</option>
                    <option value="mtreat">mtreat</option>
                    <option value="nsreason">nsreason</option>
                    <option value="reportimage">reportimage</option>
                    <option value="reportfile">reportfile</option>
                    <option value="reportfile2">reportfile2</option>
                    <option value="appdata">appdata</option>
                    <option value="created_at">created_at</option>
                    <option value="updated_at">updated_at</option>
                </select>
                <small class="text-muted">Ctrl + Click for multiple columns</small>
            </div>
            <div class="form-group">
                <label class="section-label">pwdpinfos_id — Values</label>
                <small class="text-muted d-block mb-1">
                    Each row: <code>pwdpinfos_id | col1_value | col2_value ...</code> — same order as selected columns.<br>
                    Use <code>null</code> to set NULL. Example (board_id selected): <code>154978 | 75</code>
                </small>
                <textarea id="input34" class="form-control mono-textarea" rows="8"
                    placeholder="154978 | 75&#10;155000 | 68&#10;..."></textarea>
            </div>
            <div class="preview-section" id="preview34">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count34">0</span> rows</div>
                <div id="badges34" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql34"></div>
            </div>
            <div class="result-alert result-success" id="res34s"></div>
            <div class="result-alert result-danger"  id="res34e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreviewUpdate34()">👁 Preview</button>
                    <button class="btn btn-primary btn-sm" id="execBtn34" style="display:none;"
                        onclick="doUpdate34('{{ route('admin.update.docforms') }}')">✏️ Execute Update</button>
                </div>
            </div>
        </div>
        
        {{-- TAB 35 — UPDATE appointments --}}
        <div class="tab-pane fade" id="tab35" role="tabpanel">
            <div class="warn-blue">✏️ <strong>UPDATE appointments:</strong> pwdpinfos_id key — CASE WHEN style. <code>null</code> supported.</div>
            <div class="form-group">
                <label class="section-label">Columns For Update <small class="text-muted text-lowercase font-weight-normal">(Choose Multiple)</small></label>
                <select id="val35cols" class="form-control mono-input" multiple size="6" style="height:auto;">
                    <option value="pwdpinfos_id">pwdpinfos_id</option>
                    <option value="aprovince">aprovince</option>
                    <option value="adistrict">adistrict</option>
                    <option value="aboard" selected>aboard</option>
                    <option value="adate">adate</option>
                    <option value="ddate">ddate</option>
                    <option value="appdata">appdata</option>
                    <option value="source">source</option>
                    <option value="created_at">created_at</option>
                    <option value="updated_at">updated_at</option>
                </select>
                <small class="text-muted">Ctrl + Click for multiple columns</small>
            </div>
            <div class="form-group">
                <label class="section-label">pwdpinfos_id — Values</label>
                <small class="text-muted d-block mb-1">
                    Each row: <code>pwdpinfos_id | col1_value | col2_value ...</code> — same order as selected columns.<br>
                    Use <code>null</code> to set NULL. Example (aboard selected): <code>154978 | 75</code>
                </small>
                <textarea id="input35" class="form-control mono-textarea" rows="8"
                    placeholder="154978 | 75&#10;155000 | 68&#10;..."></textarea>
            </div>
            <div class="preview-section" id="preview35">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count35">0</span> rows</div>
                <div id="badges35" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql35"></div>
            </div>
            <div class="result-alert result-success" id="res35s"></div>
            <div class="result-alert result-danger"  id="res35e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreviewUpdate35()">👁 Preview</button>
                    <button class="btn btn-primary btn-sm" id="execBtn35" style="display:none;"
                        onclick="doUpdate35('{{ route('admin.update.appointments') }}')">✏️ Execute Update</button>
                </div>
            </div>
        </div>
        
       {{-- TAB 36 — UPDATE users (cnic / crms / id key) --}}
        <div class="tab-pane fade" id="tab36" role="tabpanel">
            <div class="warn-blue">✏️ <strong>UPDATE users:</strong> Key mode choose karo (<code>cnic</code> / <code>crms</code> / <code>id</code>) — CASE WHEN style. <code>null</code> supported.</div>

            {{-- Key Mode Selector --}}
            <div class="form-group">
                <label class="section-label">Key Mode</label>
                <div class="d-flex align-items-center flex-wrap mt-1" style="gap:20px;">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="keyMode36" id="km36_cnic" value="cnic" checked onchange="onKeyMode36Change()">
                        <label class="form-check-label" for="km36_cnic"><code>cnic</code></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="keyMode36" id="km36_crms" value="crms" onchange="onKeyMode36Change()">
                        <label class="form-check-label" for="km36_crms"><code>crms</code></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="keyMode36" id="km36_id" value="id" onchange="onKeyMode36Change()">
                        <label class="form-check-label" for="km36_id"><code>users.id</code></label>
                    </div>
                </div>
            </div>

            {{-- Column Selector --}}
            <div class="form-group">
                <label class="section-label">Columns For Update <small class="text-muted text-lowercase font-weight-normal">(Choose Multiple)</small></label>
                <select id="val36cols" class="form-control mono-input" multiple size="8" style="height:auto;">
                    <option value="pwdpinfos_id">pwdpinfos_id</option>
                    <option value="name">name</option>
                    <option value="role">role</option>
                    <option value="cnic">cnic</option>
                    <option value="crms">crms</option>
                    <option value="province">province</option>
                    <option value="division">division</option>
                    <option value="district">district</option>
                    <option value="tehsil">tehsil</option>
                    <option value="multitehsil">multitehsil</option>
                    <option value="board">board</option>
                    <option value="email">email</option>
                    <option value="phoneno" selected>phoneno</option>
                    <option value="email_verified_at">email_verified_at</option>
                    <option value="password">password</option>
                    <option value="appdata">appdata</option>
                    <option value="loggedin">loggedin</option>
                    <option value="loggedinfrom">loggedinfrom</option>
                    <option value="lastlogin_at">lastlogin_at</option>
                    <option value="apppassword">apppassword</option>
                    <option value="appphone">appphone</option>
                    <option value="appimage">appimage</option>
                    <option value="apptaddress">apptaddress</option>
                    <option value="source">source</option>
                    <option value="otp">otp</option>
                    <option value="otpVerified">otpVerified</option>
                    <option value="softdel">softdel</option>
                    <option value="created_at">created_at</option>
                    <option value="updated_at">updated_at</option>
                </select>
                <small class="text-muted">Ctrl + Click for multiple columns</small>
            </div>

            {{-- Dynamic label/hint/textarea --}}
            <div class="form-group">
                <label class="section-label" id="label36Key">CNIC — Values</label>
                <small class="text-muted d-block mb-1" id="hint36Key">
                    Each row: <code>cnic | col1_value ...</code> — same order as selected columns.<br>
                    Use <code>null</code> to set NULL. Example (phoneno): <code>B341200153067 | 03214983207</code>
                </small>
                <textarea id="input36" class="form-control mono-textarea" rows="8"
                    placeholder="B341200153067 | 03214983207&#10;3310034019357 | 03001234567&#10;..."></textarea>
            </div>

            <div class="preview-section" id="preview36">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count36">0</span> rows</div>
                <div id="badges36" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql36"></div>
            </div>
            <div class="result-alert result-success" id="res36s"></div>
            <div class="result-alert result-danger"  id="res36e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreviewUpdate36()">👁 Preview</button>
                    <button class="btn btn-primary btn-sm" id="execBtn36" style="display:none;"
                        onclick="doUpdate36('{{ route('admin.update.users') }}')">✏️ Execute Update</button>
                </div>
            </div>
        </div>
                {{-- TAB 37 — INSERT hcbop_stats --}}
        <div class="tab-pane fade" id="tab37" role="tabpanel">
            <div class="warn-green">➕ <strong>INSERT hcbop_stats:</strong> Enter <code>pwdpinfos_id | cnic | registration | created_at | updated_at</code> — one per line.</div>
            <div class="form-group">
                <label class="section-label">Rows</label>
                <small class="text-muted d-block mb-1">
                    Each row: <code>pwdpinfos_id | cnic | registration | created_at | updated_at</code><br>
                    Example: <code>648850 | 3530322245347 | 1 | 2026-03-25 05:49:01 | 2026-03-25 05:49:01</code>
                </small>
                <textarea id="input37" class="form-control mono-textarea" rows="8"
                    placeholder="648850 | 3530322245347 | 1 | 2026-03-25 05:49:01 | 2026-03-25 05:49:01&#10;..."></textarea>
            </div>
            <div class="preview-section" id="preview37">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count37">0</span> rows</div>
                <div id="badges37" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql37"></div>
            </div>
            <div class="result-alert result-success" id="res37s"></div>
            <div class="result-alert result-danger"  id="res37e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreviewInsert37()">👁 Preview</button>
                    <button class="btn btn-success btn-sm" id="execBtn37" style="display:none;"
                        onclick="doInsert37('{{ route('admin.insert.hcbop-stats') }}')">➕ Execute Insert</button>
                </div>
            </div>
        </div>

        {{-- TAB 38 — INSERT hc_guardian_topup --}}
        <div class="tab-pane fade" id="tab38" role="tabpanel">
            <div class="warn-green">➕ <strong>INSERT hc_guardian_topup:</strong> Enter <code>pwdpinfos_id | reg_id | cnic | account_no</code> — one per line.</div>
            <div class="form-group">
                <label class="section-label">Rows</label>
                <small class="text-muted d-block mb-1">
                    Each row: <code>pwdpinfos_id | reg_id | cnic | account_no</code><br>
                    Example: <code>541027 | 190988 | 3530191129359 | 9081403439500018</code>
                </small>
                <textarea id="input38" class="form-control mono-textarea" rows="8"
                    placeholder="541027 | 190988 | 3530191129359 | 9081403439500018&#10;..."></textarea>
            </div>
            <div class="preview-section" id="preview38">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count38">0</span> rows</div>
                <div id="badges38" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql38"></div>
            </div>
            <div class="result-alert result-success" id="res38s"></div>
            <div class="result-alert result-danger"  id="res38e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreviewInsert38()">👁 Preview</button>
                    <button class="btn btn-success btn-sm" id="execBtn38" style="display:none;"
                        onclick="doInsert38('{{ route('admin.insert.hc-guardian-topup') }}')">➕ Execute Insert</button>
                </div>
            </div>
        </div>

        {{-- TAB 39 — INSERT hcbop_registrations_old --}}
        <div class="tab-pane fade" id="tab39" role="tabpanel">
            <div class="warn-green">➕ <strong>INSERT hcbop_registrations_old:</strong> SELECT from <code>hcbop_registrations</code> JOIN <code>hc_accounts</code> for given <code>pwdpinfos_id</code>.</div>
            <div class="form-group">
                <label class="section-label">pwdpinfos_id Numbers</label>
                <small class="text-muted d-block mb-1">Separate each number with a comma or on a new line</small>
                <textarea id="input39" class="form-control mono-textarea" rows="5" placeholder="288504&#10;313164&#10;..."></textarea>
            </div>
            <div class="preview-section" id="preview39">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count39">0</span></div>
                <div id="badges39" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql39"></div>
            </div>
            <div class="result-alert result-success" id="res39s"></div>
            <div class="result-alert result-danger"  id="res39e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreview39()">👁 Preview</button>
                    <button class="btn btn-success btn-sm" id="execBtn39" style="display:none;"
                        onclick="doInsert39('{{ route('admin.insert.hcbop-registrations-old') }}')">➕ Execute Insert</button>
                </div>
            </div>
        </div>
      {{-- TAB 40 — INSERT pwdconcessioncnic --}}
        <div class="tab-pane fade" id="tab40" role="tabpanel">
            <div class="warn-green">➕ <strong>INSERT pwdconcessioncnic:</strong> Insert CNIC-only records into <code>pwdconcessioncnic</code>.</div>
            <div class="form-group">
                <label class="section-label">CNIC Numbers</label>
                <small class="text-muted d-block mb-1">Separate each number with a comma or on a new line</small>
                <textarea id="input40" class="form-control mono-textarea" rows="5" placeholder="3520116731090&#10;3310034019357&#10;..."></textarea>
            </div>
            <div class="preview-section" id="preview40">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count40">0</span></div>
                <div id="badges40" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql40"></div>
            </div>
            <div class="result-alert result-success" id="res40s"></div>
            <div class="result-alert result-danger"  id="res40e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreview40()">👁 Preview</button>
                    <button class="btn btn-success btn-sm" id="execBtn40" style="display:none;"
                        onclick="doInsert40('{{ route('admin.insert.pwdconcessioncnic') }}')">➕ Execute Insert</button>
                </div>
            </div>
        </div>

        {{-- TAB 41 — UPDATE pwdconcessioncnic CASE WHEN (CNIC key, multi-column) --}}
        <div class="tab-pane fade" id="tab41" role="tabpanel">
            <div class="warn-blue">✏️ <strong>UPDATE pwdconcessioncnic:</strong> Select columns — CASE WHEN style, keyed by <code>cnic</code>. <code>null</code> supported.</div>

            <div class="form-group">
                <label class="section-label">Columns For Update <small class="text-muted text-lowercase font-weight-normal">(Choose Multiple)</small></label>
                <select id="val41cols" class="form-control mono-input" multiple size="9" style="height:auto;">
                    <option value="id">id</option>
                    <option value="cnic">cnic</option>
                    <option value="zakat">zakat</option>
                    <option value="bm">bm</option>
                    <option value="drtc">drtc</option>
                    <option value="pespa">pespa</option>
                    <option value="bisp" selected>bisp</option>
                    <option value="job">job</option>
                    <option value="created_at">created_at</option>
                    <option value="updated_at">updated_at</option>
                </select>
                <small class="text-muted">Ctrl + Click for multiple columns</small>
            </div>

            <div class="form-group">
                <label class="section-label">CNIC — Values</label>
                <small class="text-muted d-block mb-1">
                    Each row: <code>cnic | col1_value | col2_value ...</code> — same order as selected columns.<br>
                    Use <code>null</code> (case-insensitive) to set a field to NULL.<br>
                    Example (bisp selected): <code>3520116731090 | 1</code>
                </small>
                <textarea id="input41" class="form-control mono-textarea" rows="8"
                    placeholder="3520116731090 | 1&#10;3310034019357 | 0&#10;..."></textarea>
            </div>

            <div class="preview-section" id="preview41">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count41">0</span> rows</div>
                <div id="badges41" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql41"></div>
            </div>
            <div class="result-alert result-success" id="res41s"></div>
            <div class="result-alert result-danger"  id="res41e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreviewUpdate41()">👁 Preview</button>
                    <button class="btn btn-primary btn-sm" id="execBtn41" style="display:none;"
                        onclick="doUpdate41('{{ route('admin.update.pwdconcessioncnic') }}')">✏️ Execute Update</button>
                </div>
            </div>
        </div>

        {{-- TAB 42 — INSERT pwdconcessions --}}
        <div class="tab-pane fade" id="tab42" role="tabpanel">
            <div class="warn-green">➕ <strong>INSERT pwdconcessions:</strong> Paste raw SQL VALUES rows below. Each row: <code>('pwdpinfos_id','pcrdp','cnic','servicename','status','fundtype','fund','applied_date','validtill_date','frequency','adistrict','aboard')</code></div>
            <div class="form-group">
                <label class="section-label">SQL VALUES — Paste rows here</label>
                <small class="text-muted d-block mb-1">Each row must have exactly 12 fields in the correct column order.</small>
                <textarea id="input42raw" class="form-control mono-textarea" rows="10"
                    placeholder="('692503','PCRDP/DAB/KHB/DHQ-PB-1228-2010','3820112610877','Ham Qadam','Active','Cash','2000','44631','Till Program Closure','Till Program Closure','17','110'),&#10;..."></textarea>
            </div>
            <div class="preview-section" id="preview42">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count42">0</span> rows</div>
                <div id="badges42" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql42"></div>
            </div>
            <div class="result-alert result-success" id="res42s"></div>
            <div class="result-alert result-danger"  id="res42e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreviewInsert42()">👁 Preview</button>
                    <button class="btn btn-success btn-sm" id="execBtn42" style="display:none;"
                        onclick="doInsert42('{{ route('admin.insert.pwdconcessions') }}')">➕ Execute Insert</button>
                </div>
            </div>
        </div>
        {{-- TAB 43 — UPDATE hcbopinquiry_responses CASE WHEN --}}
        <div class="tab-pane fade" id="tab43" role="tabpanel">
            <div class="warn-blue">✏️ <strong>UPDATE hcbopinquiry_responses:</strong> Select columns — CASE WHEN style. <code>null</code> supported.</div>

            <div class="form-group">
                <label class="section-label">Columns For Update <small class="text-muted text-lowercase font-weight-normal">(Choose Multiple)</small></label>
                <select id="val43cols" class="form-control mono-input" multiple size="7" style="height:auto;">
                    <option value="pwdpinfos_id" >pwdpinfos_id</option>
                    <option value="cnic">cnic</option>
                    <option value="account_no">account_no</option>
                    <option value="responseCode">responseCode</option>
                    <option value="responseMessage" selected>responseMessage</option>
                    <option value="retrieval_Reference_Number">retrieval_Reference_Number</option>
                    <option value="created_at">created_at</option>
                    <option value="updated_at">updated_at</option>
                </select>
                <small class="text-muted">Ctrl + Click for multiple columns</small>
            </div>

            <div class="form-group">
                <label class="section-label">pwdpinfos_id — Values</label>
                <small class="text-muted d-block mb-1">
                    Each row: <code>pwdpinfos_id | col1_value | col2_value ...</code> — same order as selected columns.<br>
                    Use <code>null</code> (case-insensitive) to set a field to NULL.<br>
                    Example (responseMessage selected): <code>514783 | Record Successfully Saved...</code>
                </small>
                <textarea id="input43" class="form-control mono-textarea" rows="8"
                    placeholder="514783 | Record Successfully Saved... | SWHC123 | 200&#10;..."></textarea>
            </div>

            <div class="preview-section" id="preview43">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count43">0</span> rows</div>
                <div id="badges43" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql43"></div>
            </div>
            <div class="result-alert result-success" id="res43s"></div>
            <div class="result-alert result-danger"  id="res43e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreviewUpdate43()">👁 Preview</button>
                    <button class="btn btn-primary btn-sm" id="execBtn43" style="display:none;"
                        onclick="doUpdate43('{{ route('admin.update.hcbopinquiry-responses') }}')">✏️ Execute Update</button>
                </div>
            </div>
        </div>
        {{-- TAB 44 — INSERT himmatcards FROM assessmentreports JOIN pwdpinfos --}}
        <div class="tab-pane fade" id="tab44" role="tabpanel">
            <div class="warn-green">➕ <strong>INSERT himmatcards:</strong> from <code>assessmentreports</code> JOIN <code>pwdpinfos</code> (district, board, fittowork, pmt_score) for given <code>pwdpinfos_id</code>.</div>
            <div class="form-group">
                <label class="section-label">pwdpinfos_id Numbers</label>
                <small class="text-muted d-block mb-1">Separate each number with a comma or on a new line</small>
                <textarea id="input44" class="form-control mono-textarea" rows="5" placeholder="1111&#10;1112&#10;..."></textarea>
            </div>
            <div class="preview-section" id="preview44">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count44">0</span></div>
                <div id="badges44" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql44"></div>
            </div>
            <div class="result-alert result-success" id="res44s"></div>
            <div class="result-alert result-danger"  id="res44e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreview44()">👁 Preview</button>
                    <button class="btn btn-success btn-sm" id="execBtn44" style="display:none;"
                        onclick="doInsert44('{{ route('admin.insert.himmatcards-from-assessment') }}')">➕ Execute Insert</button>
                </div>
            </div>
        </div>
        {{-- TAB 45 — UPDATE pcrdpnos CASE WHEN --}}
        <div class="tab-pane fade" id="tab45" role="tabpanel">
            <div class="warn-blue">✏️ <strong>UPDATE pcrdpnos:</strong> Select columns — CASE WHEN style, keyed by <code>pwdpinfos_id</code>. <code>null</code> supported.</div>

            <div class="form-group">
                <label class="section-label">Columns For Update <small class="text-muted text-lowercase font-weight-normal">(Choose Multiple)</small></label>
                <select id="val45cols" class="form-control mono-input" multiple size="8" style="height:auto;">
                    <option value="pwdpinfos_id">pwdpinfos_id</option>
                    <option value="pcrdpno" selected>pcrdpno</option>
                    <option value="dabtab">dabtab</option>
                    <option value="distteh">distteh</option>
                    <option value="board">board</option>
                    <option value="regn" selected>regn</option>
                    <option value="created_at">created_at</option>
                    <option value="updated_at">updated_at</option>
                    <option value="board_id">board_id</option>
                </select>
                <small class="text-muted">Ctrl + Click for multiple columns</small>
            </div>

            <div class="form-group">
                <label class="section-label">pwdpinfos_id — Values</label>
                <small class="text-muted d-block mb-1">
                    Each row: <code>pwdpinfos_id | col1_value | col2_value ...</code> — same order as selected columns.<br>
                    Use <code>null</code> (case-insensitive) to set a field to NULL.<br>
                    Example (pcrdpno + regn selected): <code>710857 | PCRDP/DAB/GRW/DHQ-PB-009769 | 009769</code>
                </small>
                <textarea id="input45" class="form-control mono-textarea" rows="8"
                    placeholder="710857 | PCRDP/DAB/GRW/DHQ-PB-009769 | 009769&#10;744111 | PCRDP/DAB/GRW/DHQ-PB-009770 | 009770&#10;..."></textarea>
            </div>

            <div class="preview-section" id="preview45">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count45">0</span> rows</div>
                <div id="badges45" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql45"></div>
            </div>
            <div class="result-alert result-success" id="res45s"></div>
            <div class="result-alert result-danger"  id="res45e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreviewUpdate45()">👁 Preview</button>
                    <button class="btn btn-primary btn-sm" id="execBtn45" style="display:none;"
                        onclick="doUpdate45('{{ route('admin.update.pcrdpnos') }}')">✏️ Execute Update</button>
                </div>
            </div>
        </div>
        {{-- TAB 46 — INSERT fund_transactions --}}
        <div class="tab-pane fade" id="tab46" role="tabpanel">
            <div class="warn-green">➕ <strong>INSERT fund_transactions:</strong> Enter <code>pwdpinfos_id | hc_acc_id | transfer_amount | transaction_no | adate | created_at | updated_at</code> — one per line.</div>
            <div class="form-group">
                <label class="section-label">Rows</label>
                <small class="text-muted d-block mb-1">
                    Each row: <code>pwdpinfos_id | hc_acc_id | transfer_amount | transaction_no | adate | created_at | updated_at</code><br>
                    Example: <code>241910 | 8257 | 10500 | 1 | 2025-01-03 | 2025-01-03 11:07:09 | 2025-01-03 11:07:09</code>
                </small>
                <textarea id="input46" class="form-control mono-textarea" rows="8"
                    placeholder="241910 | 8257 | 10500 | 1 | 2025-01-03 | 2025-01-03 11:07:09 | 2025-01-03 11:07:09&#10;..."></textarea>
            </div>
            <div class="preview-section" id="preview46">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count46">0</span> rows</div>
                <div id="badges46" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql46"></div>
            </div>
            <div class="result-alert result-success" id="res46s"></div>
            <div class="result-alert result-danger"  id="res46e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreviewInsert46()">👁 Preview</button>
                    <button class="btn btn-success btn-sm" id="execBtn46" style="display:none;"
                        onclick="doInsert46('{{ route('admin.insert.fund-transactions') }}')">➕ Execute Insert</button>
                </div>
            </div>
        </div>
        {{-- TAB 47 — INSERT docprofiles --}}
        <div class="tab-pane fade" id="tab47" role="tabpanel">
            <div class="warn-green">➕ <strong>INSERT docprofiles:</strong> Enter <code>user_id | aprovince | adistrict | aboard | boardnum | availabledate</code> — one per line.</div>
            <div class="form-group">
                <label class="section-label">Rows</label>
                <small class="text-muted d-block mb-1">
                    Each row: <code>user_id | aprovince | adistrict | aboard | boardnum | availabledate</code><br>
                    Example: <code>10200 | 1 | 3 | 133 | Board 1 | 2026-07-23 13:00:00</code>
                </small>
                <textarea id="input47" class="form-control mono-textarea" rows="8"
                    placeholder="10200 | 1 | 3 | 133 | Board 1 | 2026-07-23 13:00:00&#10;..."></textarea>
            </div>
            <div class="preview-section" id="preview47">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count47">0</span> rows</div>
                <div id="badges47" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql47"></div>
            </div>
            <div class="result-alert result-success" id="res47s"></div>
            <div class="result-alert result-danger"  id="res47e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreviewInsert47()">👁 Preview</button>
                    <button class="btn btn-success btn-sm" id="execBtn47" style="display:none;"
                        onclick="doInsert47('{{ route('admin.insert.docprofiles') }}')">➕ Execute Insert</button>
                </div>
            </div>
        </div>

        {{-- TAB 48 — INSERT regds --}}
        <div class="tab-pane fade" id="tab48" role="tabpanel">
            <div class="warn-green">➕ <strong>INSERT regds:</strong> Enter <code>id | name | regdt_id</code> — one per line.</div>
            <div class="form-group">
                <label class="section-label">Rows</label>
                <small class="text-muted d-block mb-1">
                    Each row: <code>id | name | regdt_id</code><br>
                    Example: <code>170 | BWN/FTS | TAB</code>
                </small>
                <textarea id="input48" class="form-control mono-textarea" rows="8"
                    placeholder="170 | BWN/FTS | TAB&#10;..."></textarea>
            </div>
            <div class="preview-section" id="preview48">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count48">0</span> rows</div>
                <div id="badges48" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql48"></div>
            </div>
            <div class="result-alert result-success" id="res48s"></div>
            <div class="result-alert result-danger"  id="res48e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreviewInsert48()">👁 Preview</button>
                    <button class="btn btn-success btn-sm" id="execBtn48" style="display:none;"
                        onclick="doInsert48('{{ route('admin.insert.regds') }}')">➕ Execute Insert</button>
                </div>
            </div>
        </div>

        {{-- TAB 49 — INSERT regbs --}}
        <div class="tab-pane fade" id="tab49" role="tabpanel">
            <div class="warn-green">➕ <strong>INSERT regbs:</strong> Enter <code>id | name | regd_id</code> — one per line.</div>
            <div class="form-group">
                <label class="section-label">Rows</label>
                <small class="text-muted d-block mb-1">
                    Each row: <code>id | name | regd_id</code><br>
                    Example: <code>144 | THQ | BWN/FTS</code>
                </small>
                <textarea id="input49" class="form-control mono-textarea" rows="8"
                    placeholder="144 | THQ | BWN/FTS&#10;..."></textarea>
            </div>
            <div class="preview-section" id="preview49">
                <hr class="div"/>
                <div class="section-label">Parsed <span class="count-pill" id="count49">0</span> rows</div>
                <div id="badges49" style="margin-bottom:12px;"></div>
                <div class="section-label">SQL Preview</div>
                <div class="sql-box" id="sql49"></div>
            </div>
            <div class="result-alert result-success" id="res49s"></div>
            <div class="result-alert result-danger"  id="res49e"></div>
            <hr class="div"/>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Dashboard</a>
                <div style="display:flex;gap:8px;">
                    <button class="btn btn-dark btn-sm" onclick="doPreviewInsert49()">👁 Preview</button>
                    <button class="btn btn-success btn-sm" id="execBtn49" style="display:none;"
                        onclick="doInsert49('{{ route('admin.insert.regbs') }}')">➕ Execute Insert</button>
                </div>
            </div>
        </div>
    </div>
    </div>

    <script>
        var CSRF = '{{ csrf_token() }}';

        function parseNums(id) {
            return [...new Set(
                document.getElementById('input' + id).value
                    .split(/[\n,]+/).map(s => s.trim()).filter(s => s.length > 0)
            )];
        }

        function buildDelSQL(tabId, nums) {
            var inList = nums.map(n => "'" + n + "'").join(', ');
           if (tabId === 1) {
    var regnOn   = document.getElementById('filter1_regn').checked;
    var regnumOn = document.getElementById('filter1_regnum').checked;
    var roleOn   = document.getElementById('filter1_role').checked;

    var conditions = [];
    if (regnOn)   conditions.push('regn IS NULL');
    if (regnumOn) conditions.push('regnum IS NULL');
    if (roleOn)   conditions.push('roles.id = 15');
    conditions.push('(users.cnic IN (' + inList + ') OR users.crms IN (' + inList + '))');

    var joins = `LEFT JOIN pwdpinfos ON pwdpinfos.user_id = users.id
LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = pwdpinfos.id
LEFT JOIN model_has_roles ON model_has_roles.model_id = users.id
LEFT JOIN roles ON roles.id = model_has_roles.role_id`;

    return `DELETE users FROM users\n${joins}\nWHERE ${conditions.join('\n  AND ')};`;}
            if (tabId === 2)  return buildDelSQL2(nums);
            if (tabId === 3)  return "DELETE h1 FROM hcbopinquiry_responses h1\nJOIN (\n  SELECT id FROM (\n    SELECT id, pwdpinfos_id,\n    ROW_NUMBER() OVER (PARTITION BY pwdpinfos_id ORDER BY created_at DESC) AS rn\n    FROM hcbopinquiry_responses\n  ) x WHERE x.rn = 1\n) d ON h1.id = d.id\n  AND pwdpinfos_id IN (" + inList + ");";
            if (tabId === 10) return buildDelSQL10(nums);
        }

        function buildUpdSQL(tabId, nums) {
            var inList = nums.map(n => "'" + n + "'").join(', ');
            if (tabId === 5) {
                var v = document.getElementById('val5').value.trim() || '?';
                return "UPDATE fund_transactions\nSET transaction_no = '" + escHtml(v) + "'\nWHERE pwdpinfos_id IN (" + inList + ");";
            }
            if (tabId === 7) {
                return "UPDATE hcbop_registrations r\nJOIN hc_accounts a ON r.pwdpinfos_id = a.pwdpinfos_id\nSET\n    r.cnic                 = a.cnic,\n    r.phone                = a.phone,\n    r.name                 = a.name,\n    r.dob                  = a.dob,\n    r.fatherorhusband_name = a.father_spouse_name,\n    r.cnicissue_date       = a.cnic_issuedate,\n    r.gender = CASE\n        WHEN a.gender = 'male'   THEN 'M'\n        WHEN a.gender = 'female' THEN 'F'\n        ELSE a.gender\n    END\nWHERE r.pwdpinfos_id IN (" + inList + ");";
            }
        }
        /* ── TAB 2 ── */
        function buildDelSQL2(nums) {
            var inList      = nums.map(n => "'" + escHtml(n) + "'").join(', ');
            var respOn      = document.getElementById('responseCodeFilter2').checked;
            var intFlagOn   = document.getElementById('intFlagFilter2').checked;

            var conditions = [];
            if (respOn)    conditions.push("responseCode != 200");
            if (intFlagOn) conditions.push("int_flag IS NOT NULL");

            var whereClause = conditions.length
                ? "(" + conditions.join("\n    OR ") + ")\nAND hcboptrans_responses.pwdpinfos_id IN (" + inList + ")"
                : "hcboptrans_responses.pwdpinfos_id IN (" + inList + ")";

            return "DELETE hcboptrans_responses\nFROM hcboptrans_responses\nLEFT JOIN hc_accounts ON hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id\nWHERE " + whereClause + ";";
        }

        function refreshPreview2() {
            var nums = parseNums(2);
            if (nums.length > 0)
                document.getElementById('sql2').textContent = buildDelSQL2(nums);
        }

        function doPreview2() {
            var nums = parseNums(2);
            if (!nums.length) { alert('First enter pwdpinfos_id numbers.'); return; }
            var respOn    = document.getElementById('responseCodeFilter2').checked;
            var intFlagOn = document.getElementById('intFlagFilter2').checked;
            if (!respOn && !intFlagOn) { alert('Select at least one filter.'); return; }

            document.getElementById('count2').textContent      = nums.length;
            document.getElementById('badges2').innerHTML       = nums.map(n => '<span class="cnic-badge">' + escHtml(n) + '</span>').join('');
            document.getElementById('sql2').textContent        = buildDelSQL2(nums);
            document.getElementById('preview2').style.display  = 'block';
            document.getElementById('execBtn2').style.display  = 'inline-block';
            hideRes(2);
        }

        function doDelete2(url) {
            var nums      = parseNums(2);
            var respOn    = document.getElementById('responseCodeFilter2').checked;
            var intFlagOn = document.getElementById('intFlagFilter2').checked;
            if (!nums.length) { alert('Preview first.'); return; }
            if (!respOn && !intFlagOn) { alert('Select at least one filter.'); return; }
            if (!confirm('SURE? ' + nums.length + ' records delete honge permanently!')) return;
            var body = {
                _token          : CSRF,
                numbers         : nums,
                response_filter : respOn    ? 1 : 0,
                intflag_filter  : intFlagOn ? 1 : 0
            };
            runAjax(2, url, body, 'deleted');
        }
        /* ── end TAB 2 ── */
        /* ── TAB 4 — UPDATE hcbop_topups CASE WHEN ── */
        function parseRows4() {
            return document.getElementById('input4').value
                .split(/\n/).map(s => s.trim()).filter(s => s.length > 0)
                .map(function(line){ return line.split('|').map(s => s.trim()); });
        }

        function buildUpdSQL4(col, rows) {
            if (!rows.length) return '';
            var inList = rows.map(r => "'" + escHtml(r[0]) + "'").join(', ');
            var cases  = rows.map(r =>
                "    WHEN pwdpinfos_id = '" + escHtml(r[0]) + "' THEN '" + escHtml(r[1] || '') + "'"
            ).join('\n');
            return "UPDATE hcbop_topups\nSET `" + col + "` = CASE\n" + cases +
                "\n  ELSE `" + col + "` END\nWHERE pwdpinfos_id IN (" + inList + ");";
        }

        function doPreviewUpdate4() {
            var col  = document.getElementById('val4col').value;
            var rows = parseRows4();
            if (!rows.length) { alert('First enter pwdpinfos_id | value rows.'); return; }
            var bad  = rows.filter(function(r){ return r.length < 2; });
            if (bad.length) { alert('Each row must have: pwdpinfos_id | value'); return; }
            document.getElementById('count4').textContent      = rows.length;
            document.getElementById('badges4').innerHTML       = rows.map(r =>
                '<span class="cnic-badge">' + escHtml(r[0]) + '</span>'
            ).join('');
            document.getElementById('sql4').textContent        = buildUpdSQL4(col, rows);
            document.getElementById('preview4').style.display  = 'block';
            document.getElementById('execBtn4').style.display  = 'inline-block';
            hideRes(4);
        }

        function doUpdate4(url) {
            var col  = document.getElementById('val4col').value;
            var rows = parseRows4();
            if (!rows.length) { alert('Preview first.'); return; }
            if (!confirm('SURE? ' + rows.length + ' record(s) hcbop_topups `' + col + '` UPDATE!')) return;
            var payload = {
                _token : CSRF,
                column : col,
                rows   : rows.map(function(r){ return { _key: r[0], value: r[1] || null }; }) // ← _key
            };
            runAjax(4, url, payload, 'updated');
        }
        /* ── end TAB 4 ── */
        /* ── TAB 6 — UPDATE hcbop_stats CASE WHEN multi-column ── */
        function getSelectedCols6() {
            return Array.from(document.getElementById('val6cols').selectedOptions)
                        .map(function(o){ return o.value; });
        }

        function parseRows6() {
            return document.getElementById('input6').value
                .split(/\n/).map(s => s.trim()).filter(s => s.length > 0)
                .map(function(line){ return line.split('|').map(s => s.trim()); });
        }

        function buildUpdSQL6(cols, rows) {
            if (!cols.length || !rows.length) return '';
            var inList = rows.map(r => "'" + escHtml(r[0]) + "'").join(', ');

            var setClauses = cols.map(function(col, ci) {
                var cases = rows.map(function(r){
                    var raw      = r[ci + 1] !== undefined ? r[ci + 1] : '';
                    var rendered = (raw.toLowerCase() === 'null') ? 'NULL' : ("'" + escHtml(raw) + "'");
                    return "    WHEN pwdpinfos_id = '" + escHtml(r[0]) + "' THEN " + rendered;
                }).join('\n');
                return '`' + col + '` = CASE\n' + cases + '\n  ELSE `' + col + '` END';
            }).join(',\n  ');

            return "UPDATE hcbop_stats\nSET\n  " + setClauses +
                "\nWHERE pwdpinfos_id IN (" + inList + ");";
        }

        function doPreviewUpdate6() {
            var cols = getSelectedCols6();
            if (!cols.length) { alert('Select at least one column.'); return; }
            var rows = parseRows6();
            if (!rows.length) { alert('First enter data.'); return; }
            var bad = rows.filter(function(r){ return r.length < cols.length + 1; });
            if (bad.length) {
                alert('Some rows are missing values.\nExpected: pwdpinfos_id + ' + cols.length + ' value(s).\nProblem rows:\n' + bad.map(r => r[0] || '?').join(', '));
                return;
            }
            document.getElementById('count6').textContent      = rows.length;
            document.getElementById('badges6').innerHTML       = rows.map(r =>
                '<span class="cnic-badge">' + escHtml(r[0]) + '</span>'
            ).join('');
            document.getElementById('sql6').textContent        = buildUpdSQL6(cols, rows);
            document.getElementById('preview6').style.display  = 'block';
            document.getElementById('execBtn6').style.display  = 'inline-block';
            hideRes(6);
        }

       function doUpdate6(url) {
            var cols = getSelectedCols6();
            var rows = parseRows6();
            if (!cols.length || !rows.length) { alert('Preview first.'); return; }
            if (!confirm('SURE? ' + rows.length + ' record(s) hcbop_stats UPDATE (' + cols.length + ' column(s))!')) return;
            var payload = {
                _token  : CSRF,
                columns : cols,
                rows    : rows.map(function(r){
                    var obj = { _key: r[0] };  // ← _key as separate field
                    cols.forEach(function(col, i){
                        var raw = r[i + 1] !== undefined ? r[i + 1] : null;
                        obj[col] = (raw !== null && raw.toLowerCase() === 'null') ? null : raw;
                    });
                    return obj;
                })
            };
            runAjax(6, url, payload, 'updated');
        }
        /* ── end TAB 6 ── */
        /* ── TAB 8 helpers ── */
        var parsedRows8 = [];

        function parseInsertRows(raw) {
            var rows = [];
            var re = /\(([^)]+)\)/g, m;
            while ((m = re.exec(raw)) !== null) {
                var fields = m[1].split(/,(?=(?:[^']*'[^']*')*[^']*$)/)
                    .map(function(f){ return f.trim().replace(/^'|'$/g, ''); });
                rows.push(fields);
            }
            return rows;
        }

        var COLS8 = ['pwdpinfos_id','name','relationship','father_spouse_name','gender','cnic','dob','district','tehsil','address','cnic_issuedate','batch_no','beneficiary_status','phone','created_at','updated_at'];

        function buildInsSQL(rows) {
            if (!rows.length) return '';
            var vals = rows.map(function(r){
                return "(" + r.map(function(f){ return "'" + escHtml(f) + "'"; }).join(', ') + ")";
            }).join(',\n');
            return "INSERT INTO hc_accounts\n  (" + COLS8.join(', ') + ")\nVALUES\n" + vals + ";";
        }

        function doPreviewInsert() {
            var raw = document.getElementById('input8raw').value.trim();
            if (!raw) { alert('Please paste VALUES rows first.'); return; }
            parsedRows8 = parseInsertRows(raw).filter(function(r){ return r.length === 16; });
            if (!parsedRows8.length) { alert('No valid rows found. Each row must be wrapped in () with exactly 16 comma-separated fields.'); return; }
            document.getElementById('count8').textContent = parsedRows8.length;
            document.getElementById('badges8').innerHTML = parsedRows8.map(function(r){
                return '<span class="cnic-badge">' + escHtml(r[0]) + '</span>';
            }).join('');
            document.getElementById('sql8').textContent = buildInsSQL(parsedRows8);
            document.getElementById('preview8').style.display = 'block';
            document.getElementById('execBtn8').style.display  = 'inline-block';
            hideRes(8);
        }

        function doInsert(url) {
            if (!parsedRows8.length) { alert('Preview first.'); return; }
            if (!confirm('SURE? Insert ' + parsedRows8.length + ' row(s) into hc_accounts permanently!')) return;
            var rows = parsedRows8.map(function(r){
                var obj = {};
                COLS8.forEach(function(col, i){ obj[col] = r[i]; });
                return obj;
            });
            runAjax(8, url, { _token: CSRF, rows: rows }, 'inserted');
        }
        /* ── end TAB 8 helpers ── */

        /* ── TAB 9 helpers ── */
       function buildInsSQL9(nums) {
        var inList = nums.map(n => "'" + escHtml(n) + "'").join(', ');
        return "INSERT INTO hcbop_registrations\n" +
            "  (pwdpinfos_id, cnic, phone, name, dob, fatherorhusband_name, cnicissue_date, gender,\n" +
            "   nationality, placeofbirth, address, province, district, tehsil, eligible_date)\n" +
            "SELECT a.pwdpinfos_id, a.cnic, a.phone, a.name, a.dob, a.father_spouse_name, a.cnic_issuedate,\n" +
            "  CASE WHEN LOWER(a.gender) = 'male' THEN 'M' WHEN LOWER(a.gender) = 'female' THEN 'F' ELSE NULL END,\n" +
            "  'PK', bdistricts.name,\n" +
            "  CASE WHEN hc.school_name NOT LIKE 'SPED-%' THEN CONCAT('SPED-', hc.school_name) ELSE hc.school_name END,\n" +
            "  'Punjab', bdistricts.name,\n" +
            "  CASE WHEN btehsils.name = '18Hazari' THEN 'Athara Hazari' ELSE btehsils.name END,\n" +
            "  CURDATE()\n" +
            "FROM hc_accounts a\n" +
            "LEFT JOIN bdistricts ON bdistricts.id = a.district\n" +
            "LEFT JOIN btehsils ON btehsils.id = a.tehsil\n" +
            "LEFT JOIN himmatcards ac ON ac.pwdpinfos_id = a.pwdpinfos_id\n" +
            "LEFT JOIN schools hc ON hc.emis_code = ac.emis_code\n" +
            "WHERE a.pwdpinfos_id IN (" + inList + ");";
        }

        function doPreview9() {
            var nums = parseNums(9);
            if (nums.length === 0) { alert('First enter pwdpinfos_id numbers.'); return; }
            document.getElementById('count9').textContent = nums.length;
            document.getElementById('badges9').innerHTML  = nums.map(n => '<span class="cnic-badge">' + escHtml(n) + '</span>').join('');
            document.getElementById('sql9').textContent   = buildInsSQL9(nums);
            document.getElementById('preview9').style.display = 'block';
            document.getElementById('execBtn9').style.display  = 'inline-block';
            hideRes(9);
        }

        function doInsert9(url) {
            var nums = parseNums(9);
            if (!nums.length) { alert('Preview first.'); return; }
            if (!confirm('SURE? Insert ' + nums.length + ' record(s) into hcbop_registrations permanently!')) return;
            runAjax(9, url, { _token: CSRF, numbers: nums }, 'inserted');
        }
        /* ── end TAB 9 helpers ── */
            /* ── TAB 10 helpers ── */
        function toggleSed10() {
            document.getElementById('sedVal10').style.display =
                document.getElementById('sedToggle10').checked ? 'inline-block' : 'none';
            refreshPreview10();
        }

        function buildDelSQL10(nums) {
            var sedOn   = document.getElementById('sedToggle10').checked;
            var sedVal  = document.getElementById('sedVal10').value || '2';
            var accOn   = document.getElementById('accountFilter10').checked;
            var noAccOn = document.getElementById('noAccountFilter10').checked;
            var msgOn   = document.getElementById('msgFilter10').checked;

            var conditions = [];

            if (sedOn)
                conditions.push("pwdpinfos_id IN (SELECT pwdpinfos_id FROM himmatcards WHERE sed = " + sedVal + ")");
            if (accOn)
                conditions.push("pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE account_no IS NOT NULL)");
            if (noAccOn)
                conditions.push("pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE account_no IS NULL)");
            if (msgOn)
                conditions.push("responseMessage IN (\n" +
                    "      'Account can not be opened at this time. Please retry.',\n" +
                    "      'General Processing Error',\n" +
                    "      'transaction id already exist',\n" +
                    "      'Verification Service is down',\n" +
                    "      'Service down. Please try again later!',\n" +
                    "      'ing=%UTF-8%?><S:Envelope xmlns:S=\"http://schemas.xmlsoap.org/soap/envelope/\"><S:Header><work:WorkContext xmlns:work=\"http://oracle.com/weblogic/soap/workarea/\">rO0ABXejABJ3ZWJsb2dpYy5hcHAuR1dFSkIAAADWAAAAI3dlYmxvZ2ljLndvcmthcmVhLlN0cmluZ1dvcmtDb250ZXh0AAg',\n" +
                    "      'verification limit for current citizen number has been exhausted',\n" +
                    "      'NO ACCOUNT FOUND'\n" +
                    "  )");

            if (nums.length > 0)
                conditions.push("pwdpinfos_id IN (" + nums.map(n => "'" + escHtml(n) + "'").join(', ') + ")");

            conditions.push("responseCode != 200");

            return "DELETE FROM hcbop_responses\nWHERE\n  " + conditions.join("\n  AND ") + ";";
        }

        function refreshPreview10() {
            var nums  = parseNums(10);
            var msgOn = document.getElementById('msgFilter10').checked;
            if (nums.length > 0 || msgOn)
                document.getElementById('sql10').textContent = buildDelSQL10(nums);
        }

        function doPreview10() {
            var nums    = parseNums(10);
            var msgOn   = document.getElementById('msgFilter10').checked;
            var sedOn   = document.getElementById('sedToggle10').checked;
            var accOn   = document.getElementById('accountFilter10').checked;
            var noAcc   = document.getElementById('noAccountFilter10').checked;
            var sedVal  = document.getElementById('sedVal10').value || '2';

            // ✅ KEY RULE:
            // msgFilter ON  → pwdpinfos optional (sed saath ho ya na ho)
            // msgFilter OFF → pwdpinfos required hamesha
            if (!msgOn && nums.length === 0) {
                alert('pwdpinfos_id required hai — sirf "responseMessage filter" on hone par optional hota hai.');
                return;
            }

            // kuch to hona chahiye
            if (!msgOn && !sedOn && !accOn && !noAcc && nums.length === 0) {
                alert('Koi filter select karo ya pwdpinfos_id enter karo.');
                return;
            }

            // count + badges
            var countLabel = nums.length > 0
                ? nums.length
                : 'all matching msgs' + (sedOn ? ' — sed=' + sedVal : '');

            var badgesHtml = nums.length > 0
                ? nums.map(n => '<span class="cnic-badge">' + escHtml(n) + '</span>').join('')
                : '<span class="cnic-badge" style="background:#c0392b;">⚠️ No pwdpinfos_id — all matching responseMessage records' +
                (sedOn ? ' where sed=' + sedVal : '') + '</span>';

            document.getElementById('count10').textContent      = countLabel;
            document.getElementById('badges10').innerHTML       = badgesHtml;
            document.getElementById('sql10').textContent        = buildDelSQL10(nums);
            document.getElementById('preview10').style.display  = 'block';
            document.getElementById('execBtn10').style.display  = 'inline-block';
            hideRes(10);
        }

        function doDelete10(url) {
            var nums    = parseNums(10);
            var msgOn   = document.getElementById('msgFilter10').checked;
            var sedOn   = document.getElementById('sedToggle10').checked;
            var accOn   = document.getElementById('accountFilter10').checked;
            var noAccOn = document.getElementById('noAccountFilter10').checked;
            var sedVal  = document.getElementById('sedVal10').value || '2';

            // ✅ msgFilter OFF → pwdpinfos required
           if (!msgOn && nums.length === 0) {
                alert('pwdpinfos_id required hai — sirf "responseMessage filter" on hone par optional hota hai.');
                return;
            }

            var warningMsg = (nums.length === 0 && msgOn)
                ? 'SURE? Koi pwdpinfos_id nahi — SAARE matching responseMessage records delete honge' +
                (sedOn ? ' (sed=' + sedVal + ')' : '') + '!'
                : 'SURE? ' + nums.length + ' pwdpinfos ke records delete honge!';

            if (!confirm(warningMsg)) return;

            var body = { _token: CSRF, numbers: nums };
            if (sedOn)           body.sed               = parseInt(sedVal) || 2;
            if (accOn)           body.account_filter    = 1;
            if (noAccOn)         body.no_account_filter = 1;
            if (msgOn)           body.msg_filter        = 1;

            runAjax(10, url, body, 'deleted');
        }
        /* ── end TAB 10 helpers ── */
       

        /* ── TAB 11 — INSERT himmatcards ── */
        var parsedRows11 = [];
        var COLS11 = ['pwdpinfos_id','district','tehsil','board','fittowork','pmt_score','sed','school','assigned_to','assign_date','batch_no','verified','verified_date','created_at','updated_at','emis_code'];

        function buildInsSQL11(rows) {
            if (!rows.length) return '';
            var vals = rows.map(function(r){
                return "(" + r.map(function(f){ return "'" + escHtml(f) + "'"; }).join(', ') + ")";
            }).join(',\n');
            return "INSERT INTO himmatcards\n  (" + COLS11.join(', ') + ")\nVALUES\n" + vals + ";";
        }

        function doPreviewInsert11() {
            var raw = document.getElementById('input11raw').value.trim();
            if (!raw) { alert('Please paste VALUES rows first.'); return; }
            parsedRows11 = parseInsertRows(raw).filter(function(r){ return r.length === 16; });
            if (!parsedRows11.length) { alert('No valid rows found. Each row must have exactly 16 fields.'); return; }
            document.getElementById('count11').textContent = parsedRows11.length;
            document.getElementById('badges11').innerHTML = parsedRows11.map(function(r){
                return '<span class="cnic-badge">' + escHtml(r[0]) + '</span>';
            }).join('');
            document.getElementById('sql11').textContent = buildInsSQL11(parsedRows11);
            document.getElementById('preview11').style.display = 'block';
            document.getElementById('execBtn11').style.display  = 'inline-block';
            hideRes(11);
        }

        function doInsert11(url) {
            if (!parsedRows11.length) { alert('Preview first.'); return; }
            if (!confirm('SURE? Insert ' + parsedRows11.length + ' row(s) into himmatcards permanently!')) return;
            var rows = parsedRows11.map(function(r){
                var obj = {};
                COLS11.forEach(function(col, i){ obj[col] = r[i]; });
                return obj;
            });
            runAjax(11, url, { _token: CSRF, rows: rows }, 'inserted');
        }
        /* ── end TAB 11 helpers ── */

        /* ── TAB 12 — INSERT hc_verifier ── */
        var parsedRows12 = [];
        var COLS12 = ['verifier_id','pwdpinfos_id','himmat_id','district','tehsil','board','picture','verification_status','verified_date','status_remarks','employment_status','designation','govt_employe','longitude','latitude','beneficiary_info','cnic_issuedate','assistive_device','duplicate_value','created_at','updated_at'];

        function buildInsSQL12(rows) {
            if (!rows.length) return '';
            var vals = rows.map(function(r){
                return "(" + r.map(function(f){ return "'" + escHtml(f) + "'"; }).join(', ') + ")";
            }).join(',\n');
            return "INSERT INTO hc_verifier\n  (" + COLS12.join(', ') + ")\nVALUES\n" + vals + ";";
        }

        function doPreviewInsert12() {
            var raw = document.getElementById('input12raw').value.trim();
            if (!raw) { alert('Please paste VALUES rows first.'); return; }
            parsedRows12 = parseInsertRows(raw).filter(function(r){ return r.length === 21; });
            if (!parsedRows12.length) { alert('No valid rows found. Each row must have exactly 21 fields.'); return; }
            document.getElementById('count12').textContent = parsedRows12.length;
            document.getElementById('badges12').innerHTML = parsedRows12.map(function(r){
                return '<span class="cnic-badge">' + escHtml(r[1]) + '</span>';
            }).join('');
            document.getElementById('sql12').textContent = buildInsSQL12(parsedRows12);
            document.getElementById('preview12').style.display = 'block';
            document.getElementById('execBtn12').style.display  = 'inline-block';
            hideRes(12);
        }

        function doInsert12(url) {
            if (!parsedRows12.length) { alert('Preview first.'); return; }
            if (!confirm('SURE? Insert ' + parsedRows12.length + ' row(s) into hc_verifier permanently!')) return;
            var rows = parsedRows12.map(function(r){
                var obj = {};
                COLS12.forEach(function(col, i){ obj[col] = r[i]; });
                return obj;
            });
            runAjax(12, url, { _token: CSRF, rows: rows }, 'inserted');
        }
        /* ── end TAB 12 helpers ── */

        /* ── TAB 13 — INSERT guardians FROM hc_accounts ── */
        function buildInsSQL13(nums) {
            var inList = nums.map(n => "'" + escHtml(n) + "'").join(', ');
            return "INSERT INTO guardians\n" +
                "  (pwdpinfos_id, cnic, firstname, lastname, gender, phoneno, relation,\n" +
                "   cnic_issuedate, father_spouse_name, dob, district, tehsil, address, created_at, updated_at)\n" +
                "SELECT\n" +
                "  ha.pwdpinfos_id, ha.cnic,\n" +
                "  SUBSTRING_INDEX(ha.name, ' ', 1) AS firstname,\n" +
                "  CASE WHEN ha.name LIKE '% %'\n" +
                "    THEN TRIM(SUBSTRING(ha.name, LENGTH(SUBSTRING_INDEX(ha.name, ' ', 1)) + 1))\n" +
                "    ELSE '' END AS lastname,\n" +
                "  ha.gender, ha.phone, ha.relationship,\n" +
                "  ha.cnic_issuedate, ha.father_spouse_name, ha.dob,\n" +
                "  ha.district, ha.tehsil, ha.address,\n" +
                "  ha.created_at, ha.updated_at\n" +
                "FROM hc_accounts ha\n" +
                "WHERE ha.pwdpinfos_id IN (" + inList + ");";
        }

        function doPreview13() {
            var nums = parseNums(13);
            if (nums.length === 0) { alert('First enter pwdpinfos_id numbers.'); return; }
            document.getElementById('count13').textContent = nums.length;
            document.getElementById('badges13').innerHTML  = nums.map(n => '<span class="cnic-badge">' + escHtml(n) + '</span>').join('');
            document.getElementById('sql13').textContent   = buildInsSQL13(nums);
            document.getElementById('preview13').style.display = 'block';
            document.getElementById('execBtn13').style.display  = 'inline-block';
            hideRes(13);
        }

        function doInsert13(url) {
            var nums = parseNums(13);
            if (!nums.length) { alert('Preview first.'); return; }
            if (!confirm('SURE? Insert ' + nums.length + ' record(s) into guardians permanently!')) return;
            runAjax(13, url, { _token: CSRF, numbers: nums }, 'inserted');
        }
        /* ── end TAB 13 helpers ── */
        /* ── TAB 14 — UPDATE hc_accounts CASE WHEN (pwdpinfos_id OR cnic mode) ── */
        function getSelectedCols14() {
            return Array.from(document.getElementById('val14cols').selectedOptions)
                        .map(function(o){ return o.value; });
        }

        function toggleSed14() {
            document.getElementById('sedVal14').style.display =
                document.getElementById('sedToggle14').checked ? 'inline-block' : 'none';
            refreshSql14();
        }

        function toggleCnic14() {
            var on = document.getElementById('cnicFilter14').checked;
            document.getElementById('pwdpBlock14').style.display    = on ? 'none'  : 'block';
            document.getElementById('cnicValBlock14').style.display = on ? 'block' : 'none';
            // Reset preview when mode switches
            document.getElementById('preview14').style.display  = 'none';
            document.getElementById('execBtn14').style.display  = 'none';
            hideRes(14);
        }

        /* Called on filter toggle change — silently refreshes SQL if preview already open */
        function refreshSql14() {
            if (document.getElementById('preview14').style.display === 'block') {
                var cols = getSelectedCols14();
                if (cols.length) {
                    var sql = buildUpdSQL14(cols);
                    if (sql) document.getElementById('sql14').textContent = sql;
                }
            }
        }

        /* Parse cnic | val1 | val2 rows */
        function parseCnicRows14() {
            return document.getElementById('cnicValInput14').value
                .split(/\n/).map(s => s.trim()).filter(s => s.length > 0)
                .map(function(line){ return line.split('|').map(s => s.trim()); });
        }

        /* Parse pwdpinfos_id | val1 | val2 rows */
        function parseRows14() {
            return document.getElementById('input14').value
                .split(/\n/).map(s => s.trim()).filter(s => s.length > 0)
                .map(function(line){ return line.split('|').map(s => s.trim()); });
        }

        function buildUpdSQL14(cols) {
            var cnicOn  = document.getElementById('cnicFilter14').checked;
            var sedOn   = document.getElementById('sedToggle14').checked;
            var nullAcc = document.getElementById('nullAccountFilter14').checked;
            var sedVal  = document.getElementById('sedVal14').value || '2';

            var rows    = cnicOn ? parseCnicRows14() : parseRows14();
            var keyCol  = cnicOn ? 'cnic' : 'pwdpinfos_id';

            if (!rows.length) return '';

            var inList = rows.map(r => "'" + escHtml(r[0]) + "'").join(', ');

            /* SET CASE WHEN */
            var setClauses = cols.map(function(col, ci) {
                var cases = rows.map(function(r){
                    var val = r[ci + 1] !== undefined ? escHtml(r[ci + 1]) : '';
                    return "    WHEN `" + keyCol + "` = '" + escHtml(r[0]) + "' THEN '" + val + "'";
                }).join('\n');
                return '`' + col + '` = CASE\n' + cases + '\n  ELSE `' + col + '` END';
            }).join(',\n  ');

            /* WHERE */
            var whereParts = [];
            if (sedOn)
                whereParts.push("pwdpinfos_id IN (SELECT pwdpinfos_id FROM himmatcards WHERE sed = " + sedVal + ")");
            if (nullAcc)
                whereParts.push("account_no IS NULL");
            whereParts.push("`" + keyCol + "` IN (" + inList + ")");

            return "UPDATE hc_accounts\nSET\n  " + setClauses +
                "\nWHERE\n  " + whereParts.join("\n  AND ") + ";";
        }
        function doPreviewUpdate14() {
            var cols   = getSelectedCols14();
            var cnicOn = document.getElementById('cnicFilter14').checked;

            if (!cols.length) { alert('Select at least one column.'); return; }

            var rows = cnicOn ? parseCnicRows14() : parseRows14();
            var mode = cnicOn ? 'cnic' : 'pwdpinfos_id';

            if (!rows.length) {
                alert(cnicOn ? 'Empty CNIC rows.' : 'First enter pwdpinfos_id.');
                return;
            }

            var bad = rows.filter(function(r){ return r.length < cols.length + 1; });
            if (bad.length) {
                alert('Some rows have missing values.\nExpected: ' + mode + ' + ' + cols.length + ' value(s).\nProblem rows:\n' + bad.map(r => r[0] || '?').join(', '));
                return;
            }

            var sql = buildUpdSQL14(cols);
            if (!sql) { alert('Not enough data to build SQL.'); return; }

            document.getElementById('count14').textContent = rows.length + ' rows (' + mode + ' mode)';
            document.getElementById('badges14').innerHTML  = rows.map(r =>
                '<span class="cnic-badge">' + escHtml(r[0]) + '</span>'
            ).join('');
            document.getElementById('sql14').textContent       = sql;
            document.getElementById('preview14').style.display = 'block';
            document.getElementById('execBtn14').style.display  = 'inline-block';
            hideRes(14);
        }

        function doUpdate14(url) {
            var cols   = getSelectedCols14();
            var cnicOn = document.getElementById('cnicFilter14').checked;

            if (!cols.length) { alert('First preview.'); return; }

            var rows = cnicOn ? parseCnicRows14() : parseRows14();
            if (!rows.length) { alert('First preview.'); return; }

            var mode = cnicOn ? 'CNIC' : 'pwdpinfos_id';
            if (!confirm('SURE? ' + rows.length + ' record(s) hc_accounts UPDATE (' + mode + ' mode, ' + cols.length + ' col(s))!')) return;

            var sedOn   = document.getElementById('sedToggle14').checked;
            var nullAcc = document.getElementById('nullAccountFilter14').checked;

            var payload  = {
                _token   : CSRF,
                columns  : cols,
                cnic_mode: cnicOn ? 1 : 0,
                rows     : rows.map(function(r){
                    var obj = { _key: r[0] };          // ← reserved key, never collides with a column name
                    cols.forEach(function(col, i){
                        obj[col] = r[i + 1] !== undefined ? r[i + 1] : null;
                    });
                    return obj;
                })
            };

            if (sedOn)   payload.sed          = parseInt(document.getElementById('sedVal14').value) || 2;
            if (nullAcc) payload.null_account = 1;

            runAjax(14, url, payload, 'updated');
        }
        /* ── end TAB 14 ── */
            /* ── end TAB 14 ── */
            /* ── TAB 15 — UPDATE hc_verifier verification_status ── */
        function getSelectedCols15() {
            return Array.from(document.getElementById('val15cols').selectedOptions)
                        .map(function(o){ return o.value; });
        }
        function parseRows15() {
            return document.getElementById('input15').value
                .split(/\n/).map(s => s.trim()).filter(s => s.length > 0)
                .map(function(line){ return line.split('|').map(s => s.trim()); });
        }
        function buildUpdSQL15(cols, rows) {
            if (!cols.length || !rows.length) return '';
            var inList = rows.map(r => "'" + escHtml(r[0]) + "'").join(', ');
            var setClauses = cols.map(function(col, ci) {
                var cases = rows.map(function(r){
                    var raw      = r[ci + 1] !== undefined ? r[ci + 1] : '';
                    var rendered = (raw.toLowerCase() === 'null') ? 'NULL' : ("'" + escHtml(raw) + "'");
                    return "    WHEN pwdpinfos_id = '" + escHtml(r[0]) + "' THEN " + rendered;
                }).join('\n');
                return '`' + col + '` = CASE\n' + cases + '\n  ELSE `' + col + '` END';
            }).join(',\n  ');
            return "UPDATE hc_verifier\nSET\n  " + setClauses +
                "\nWHERE pwdpinfos_id IN (" + inList + ");";
        }
        function doPreviewUpdate15() {
            var cols = getSelectedCols15();
            if (!cols.length) { alert('Select at least one column.'); return; }
            var rows = parseRows15();
            if (!rows.length) { alert('First enter data.'); return; }
            var bad = rows.filter(function(r){ return r.length < cols.length + 1; });
            if (bad.length) {
                alert('Some rows are missing values.\nExpected: pwdpinfos_id + ' + cols.length + ' value(s).\nProblem rows:\n' + bad.map(r => r[0] || '?').join(', '));
                return;
            }
            document.getElementById('count15').textContent      = rows.length;
            document.getElementById('badges15').innerHTML       = rows.map(r =>
                '<span class="cnic-badge">' + escHtml(r[0]) + '</span>').join('');
            document.getElementById('sql15').textContent        = buildUpdSQL15(cols, rows);
            document.getElementById('preview15').style.display  = 'block';
            document.getElementById('execBtn15').style.display  = 'inline-block';
            hideRes(15);
        }
        function doUpdate15(url) {
            var cols = getSelectedCols15();
            var rows = parseRows15();
            if (!cols.length || !rows.length) { alert('Preview first.'); return; }
            if (!confirm('SURE? ' + rows.length + ' record(s) hc_verifier UPDATE (' + cols.length + ' column(s))!')) return;
            var payload = {
                _token  : CSRF,
                columns : cols,
                rows    : rows.map(function(r){
                     var obj = { _key: r[0] }; 
                    cols.forEach(function(col, i){
                        var raw = r[i + 1] !== undefined ? r[i + 1] : null;
                        obj[col] = (raw !== null && raw.toLowerCase() === 'null') ? null : raw;
                    });
                    return obj;
                })
            };
            runAjax(15, url, payload, 'updated');
        }
        /* ── end TAB 15 ── */

/* ── TAB 16 — UPDATE hcbop_responses processed ── */
function getSelectedCols19() {
    var sel = document.getElementById('val19cols');
    return Array.from(sel.selectedOptions).map(function(o){ return o.value; });
}

function parseRows19() {
    return document.getElementById('input19').value
        .split(/\n/).map(s => s.trim()).filter(s => s.length > 0)
        .map(function(line){ return line.split('|').map(s => s.trim()); });
}

function buildUpdSQL19(cols, rows) {
    if (!cols.length || !rows.length) return '';
    var inList = rows.map(r => "'" + escHtml(r[0]) + "'").join(', ');

    var setClauses = cols.map(function(col, ci) {
        var cases = rows.map(function(r){
            var val = r[ci + 1] !== undefined ? escHtml(r[ci + 1]) : '';
            return "    WHEN pwdpinfos_id = '" + escHtml(r[0]) + "' THEN '" + val + "'";
        }).join('\n');
        return '`' + col + '` = CASE\n' + cases + '\n  ELSE `' + col + '` END';
    }).join(',\n  ');

    return "UPDATE hcbop_responses\nSET\n  " + setClauses +
           "\nWHERE pwdpinfos_id IN (" + inList + ");";
}

function doPreviewUpdate19() {
    var cols = getSelectedCols19();
    if (!cols.length) { alert('Select at least one column.'); return; }
    var rows = parseRows19();
    if (!rows.length) { alert('First enter data.'); return; }
    var bad = rows.filter(function(r){ return r.length < cols.length + 1; });
    if (bad.length) {
        alert('Some rows are missing values.\nExpected: pwdpinfos_id + ' + cols.length + ' value(s) per row.\nProblem rows:\n' + bad.map(r => r[0] || '?').join(', '));
        return;
    }
    document.getElementById('count19').textContent = rows.length;
    document.getElementById('badges19').innerHTML  = rows.map(r =>
        '<span class="cnic-badge">' + escHtml(r[0]) + '</span>'
    ).join('');
    document.getElementById('sql19').textContent   = buildUpdSQL19(cols, rows);
    document.getElementById('preview19').style.display = 'block';
    document.getElementById('execBtn19').style.display  = 'inline-block';
    hideRes(19);
}

function doUpdate19(url) {
    var cols = getSelectedCols19();
    var rows = parseRows19();
    if (!cols.length || !rows.length) { alert('First preview.'); return; }
    if (!confirm('SURE? ' + rows.length + ' record(s) hcbop_responses UPDATE (' + cols.length + ' column(s))!')) return;
    var payload = {
        _token  : CSRF,
        columns : cols,
        rows    : rows.map(function(r){
            var obj = { pwdpinfos_id: r[0] };
            cols.forEach(function(col, i){
                obj[col] = r[i + 1] !== undefined ? r[i + 1] : null;
            });
            return obj;
        })
    };
    runAjax(19, url, payload, 'updated');
}
/* ── end TAB 16 ── */

/* ── TAB 17 — UPDATE hcbop_registrations CASE WHEN ── */
function parseRows17() {
    return document.getElementById('input17').value
        .split(/\n/).map(s => s.trim()).filter(s => s.length > 0)
        .map(function(line){ return line.split('|').map(s => s.trim()); });
}
function buildUpdSQL17(col, rows) {
    if (!rows.length) return '';
    var inList = rows.map(r => "'" + escHtml(r[0]) + "'").join(', ');
    var cases  = rows.map(r => "    WHEN pwdpinfos_id = '" + escHtml(r[0]) + "' THEN '" + escHtml(r[1] || '') + "'").join('\n');
    return "UPDATE hcbop_registrations\nSET `" + col + "` = CASE\n" + cases + "\n  ELSE `" + col + "` END\nWHERE pwdpinfos_id IN (" + inList + ");";
}
function doPreviewUpdate17() {
    var col  = document.getElementById('val17col').value;
    var rows = parseRows17();
    if (!rows.length) { alert('First enter data.'); return; }
    var bad = rows.filter(function(r){ return r.length < 2; });
    if (bad.length) { alert('Each row must have: pwdpinfos_id | value'); return; }
    document.getElementById('count17').textContent = rows.length;
    document.getElementById('badges17').innerHTML  = rows.map(r => '<span class="cnic-badge">' + escHtml(r[0]) + '</span>').join('');
    document.getElementById('sql17').textContent   = buildUpdSQL17(col, rows);
    document.getElementById('preview17').style.display = 'block';
    document.getElementById('execBtn17').style.display  = 'inline-block';
    hideRes(17);
}
function doUpdate17(url) {
    var col  = document.getElementById('val17col').value;
    var rows = parseRows17();
    if (!rows.length) { alert('Preview first.'); return; }
    if (!confirm('SURE? ' + rows.length + ' record(s) hcbop_registrations `' + col + '` UPDATE!')) return;
    var payload = {
        _token : CSRF,
        column : col,
        rows   : rows.map(function(r){ return { _key: r[0], value: r[1] || null }; }) // ← _key
    };
    runAjax(17, url, payload, 'updated');
}
/* ── end TAB 17 ── */
/* ── TAB 18 — DELETE hcbop_registrations ── */
function toggleSed18() {
    document.getElementById('sedVal18').style.display =
        document.getElementById('sedToggle18').checked ? 'inline-block' : 'none';
    refreshPreview18();
}

function buildDelSQL18(nums) {
    var inList       = nums.map(n => "'" + escHtml(n) + "'").join(', ');
    var sedOn        = document.getElementById('sedToggle18').checked;
    var sedVal       = document.getElementById('sedVal18').value || '2';
    var accOn        = document.getElementById('accountFilter18').checked;
    var respOn       = document.getElementById('responseCodeFilter18').checked;

    var conditions = [];
    if (sedOn)  conditions.push("  pwdpinfos_id IN (SELECT pwdpinfos_id FROM himmatcards WHERE sed = " + sedVal + ")");
    if (accOn)  conditions.push("  pwdpinfos_id IN (SELECT pwdpinfos_id FROM hc_accounts WHERE account_no IS NOT NULL)");
    if (respOn) conditions.push("  pwdpinfos_id IN (SELECT pwdpinfos_id FROM hcbop_responses WHERE responseCode != 200)");
    conditions.push("  pwdpinfos_id IN (" + inList + ")");

    return "DELETE FROM hcbop_registrations\nWHERE\n" + conditions.join("\n  AND ") + ";";
}

function refreshPreview18() {
    var nums = parseNums(18);
    if (nums.length > 0)
        document.getElementById('sql18').textContent = buildDelSQL18(nums);
}

function doPreview18() {
    var nums = parseNums(18);
    if (nums.length === 0) { alert('First enter pwdpinfos_id numbers.'); return; }
    document.getElementById('count18').textContent  = nums.length;
    document.getElementById('badges18').innerHTML   = nums.map(n => '<span class="cnic-badge">' + escHtml(n) + '</span>').join('');
    document.getElementById('sql18').textContent    = buildDelSQL18(nums);
    document.getElementById('preview18').style.display = 'block';
    document.getElementById('execBtn18').style.display  = 'inline-block';
    hideRes(18);
}

function doDelete18(url) {
    var nums    = parseNums(18);
    var sedOn   = document.getElementById('sedToggle18').checked;
    var accOn   = document.getElementById('accountFilter18').checked;
    var respOn  = document.getElementById('responseCodeFilter18').checked;
    if (!confirm('SURE? ' + nums.length + ' records DELETE from hcbop_registrations permanently!')) return;
    var body = { _token: CSRF, numbers: nums };
    if (sedOn)  body.sed             = parseInt(document.getElementById('sedVal18').value) || 2;
    if (accOn)  body.account_filter  = 1;
    if (respOn) body.response_filter = 1;
    runAjax(18, url, body, 'deleted');
}
/* ── end TAB 18 ── */
        /* ── TAB 20 — INSERT hcbop_tempblock ── */
        function parseRows20() {
            return document.getElementById('input20').value
                .split(/\n/).map(s => s.trim()).filter(s => s.length > 0)
                .map(function(line){ return line.split('|').map(s => s.trim()); });
        }

        function buildInsSQL20(rows) {
            if (!rows.length) return '';
            var vals = rows.map(function(r){
                return "('" + escHtml(r[0]) + "', '" + escHtml(r[1] || '') + "')";
            }).join(',\n');
            return "INSERT INTO `hcbop_tempblock`\n  (`pwdpinfos_id`, `account_no`)\nVALUES\n" + vals + ";";
        }

        function doPreviewInsert20() {
            var rows = parseRows20();
            if (!rows.length) { alert('First enter pwdpinfos_id | account_no pairs.'); return; }
            var bad = rows.filter(function(r){ return r.length < 2 || !r[1]; });
            if (bad.length) {
                alert('Some rows are missing account_no.\nProblem rows:\n' + bad.map(r => r[0] || '?').join(', '));
                return;
            }
            document.getElementById('count20').textContent = rows.length;
            document.getElementById('badges20').innerHTML  = rows.map(r =>
                '<span class="cnic-badge">' + escHtml(r[0]) + '</span>'
            ).join('');
            document.getElementById('sql20').textContent       = buildInsSQL20(rows);
            document.getElementById('preview20').style.display = 'block';
            document.getElementById('execBtn20').style.display  = 'inline-block';
            hideRes(20);
        }

        function doInsert20(url) {
            var rows = parseRows20();
            if (!rows.length) { alert('Preview first.'); return; }
            if (!confirm('SURE? Insert ' + rows.length + ' record(s) into hcbop_tempblock permanently!')) return;
            var payload = {
                _token: CSRF,
                rows: rows.map(function(r){
                    return { pwdpinfos_id: r[0], account_no: r[1] || null };
                })
            };
            runAjax(20, url, payload, 'inserted');
        }
        /* ── end TAB 20 ── */
        /* ── Simple DELETE helpers (tabs 21-24) ── */
        function doPreviewSimpleDel(tabId, tableName) {
            var nums = parseNums(tabId);
            if (nums.length === 0) { alert('First enter pwdpinfos_id numbers.'); return; }
            var inList = nums.map(n => "'" + escHtml(n) + "'").join(', ');
            document.getElementById('count'   + tabId).textContent = nums.length;
            document.getElementById('badges'  + tabId).innerHTML   = nums.map(n => '<span class="cnic-badge">' + escHtml(n) + '</span>').join('');
            document.getElementById('sql'     + tabId).textContent = 'DELETE FROM ' + tableName + '\nWHERE pwdpinfos_id IN (' + inList + ');';
            document.getElementById('preview' + tabId).style.display = 'block';
            document.getElementById('execBtn' + tabId).style.display  = 'inline-block';
            hideRes(tabId);
        }

        function doSimpleDel(tabId, url) {
            var nums = parseNums(tabId);
            if (!nums.length) { alert('Preview first.'); return; }
            if (!confirm('SURE? Delete ' + nums.length + ' record(s) permanently!')) return;
            runAjax(tabId, url, { _token: CSRF, numbers: nums }, 'deleted');
        }

        /* ── TAB 25 — INSERT hcbop_topups ── */
        function parseRows25() {
            return document.getElementById('input25').value
                .split(/\n/).map(s => s.trim()).filter(s => s.length > 0)
                .map(function(line){ return line.split('|').map(s => s.trim()); });
        }

        function buildInsSQL25(rows) {
            if (!rows.length) return '';
            var vals = rows.map(function(r){
                return "('" + escHtml(r[0]) + "', '" + escHtml(r[1]||'') + "', '" + escHtml(r[2]||'') + "', '" + escHtml(r[3]||'') + "')";
            }).join(',\n');
            return "INSERT INTO `hcbop_topups`\n  (`pwdpinfos_id`, `registrations_id`, `director_verification`, `verification_date`)\nVALUES\n" + vals + ";";
        }

        function doPreviewInsert25() {
            var rows = parseRows25();
            if (!rows.length) { alert('First enter rows.'); return; }
            var bad = rows.filter(function(r){ return r.length < 4; });
            if (bad.length) {
                alert('Some rows are missing fields.\nExpected: pwdpinfos_id | registrations_id | director_verification | verification_date\nProblem rows:\n' + bad.map(r => r[0] || '?').join(', '));
                return;
            }
            document.getElementById('count25').textContent = rows.length;
            document.getElementById('badges25').innerHTML  = rows.map(r =>
                '<span class="cnic-badge">' + escHtml(r[0]) + '</span>'
            ).join('');
            document.getElementById('sql25').textContent       = buildInsSQL25(rows);
            document.getElementById('preview25').style.display = 'block';
            document.getElementById('execBtn25').style.display  = 'inline-block';
            hideRes(25);
        }

        function doInsert25(url) {
            var rows = parseRows25();
            if (!rows.length) { alert('Preview first.'); return; }
            if (!confirm('SURE? Insert ' + rows.length + ' record(s) into hcbop_topups permanently!')) return;
            var payload = {
                _token: CSRF,
                rows: rows.map(function(r){
                    return {
                        pwdpinfos_id:         r[0],
                        registrations_id:     r[1] || null,
                        director_verification: r[2] || null,
                        verification_date:    r[3] || null
                    };
                })
            };
            runAjax(25, url, payload, 'inserted');
        }
        /* ── end TAB 25 ── */
        /* ── TAB 26 — UPDATE assessmentreports CASE WHEN ── */
        function getSelectedCols26() {
            return Array.from(document.getElementById('val26cols').selectedOptions)
                        .map(function(o){ return o.value; });
        }

        function parseRows26() {
            return document.getElementById('input26').value
                .split(/\n/).map(s => s.trim()).filter(s => s.length > 0)
                .map(function(line){ return line.split('|').map(s => s.trim()); });
        }

        function buildUpdSQL26(cols, rows) {
            if (!cols.length || !rows.length) return '';
            var inList = rows.map(r => "'" + escHtml(r[0]) + "'").join(', ');

            var setClauses = cols.map(function(col, ci) {
                var cases = rows.map(function(r){
                    var raw = r[ci + 1] !== undefined ? r[ci + 1] : '';
                    var rendered = (raw.toLowerCase() === 'null') ? 'NULL' : ("'" + escHtml(raw) + "'");
                    return "    WHEN pwdpinfos_id = '" + escHtml(r[0]) + "' THEN " + rendered;
                }).join('\n');
                return '`' + col + '` = CASE\n' + cases + '\n  ELSE `' + col + '` END';
            }).join(',\n  ');

            return "UPDATE assessmentreports\nSET\n  " + setClauses +
                "\nWHERE pwdpinfos_id IN (" + inList + ");";
        }

        function doPreviewUpdate26() {
            var cols = getSelectedCols26();
            if (!cols.length) { alert('Select at least one column.'); return; }
            var rows = parseRows26();
            if (!rows.length) { alert('First enter data.'); return; }
            var bad = rows.filter(function(r){ return r.length < cols.length + 1; });
            if (bad.length) {
                alert('Some rows are missing values.\nExpected: pwdpinfos_id + ' + cols.length + ' value(s) per row.\nProblem rows:\n' + bad.map(r => r[0] || '?').join(', '));
                return;
            }
            document.getElementById('count26').textContent = rows.length;
            document.getElementById('badges26').innerHTML  = rows.map(r =>
                '<span class="cnic-badge">' + escHtml(r[0]) + '</span>'
            ).join('');
            document.getElementById('sql26').textContent       = buildUpdSQL26(cols, rows);
            document.getElementById('preview26').style.display = 'block';
            document.getElementById('execBtn26').style.display  = 'inline-block';
            hideRes(26);
        }

        function doUpdate26(url) {
            var cols = getSelectedCols26();
            var rows = parseRows26();
            if (!cols.length || !rows.length) { alert('First preview.'); return; }
            if (!confirm('SURE? ' + rows.length + ' record(s) assessmentreports UPDATE (' + cols.length + ' column(s))!')) return;
            var payload = {
                _token  : CSRF,
                columns : cols,
                rows    : rows.map(function(r){
                    var obj = { _key: r[0] };  // ← _key
                    cols.forEach(function(col, i){
                        var raw = r[i + 1] !== undefined ? r[i + 1] : null;
                        obj[col] = (raw !== null && raw.toLowerCase() === 'null') ? null : raw;
                    });
                    return obj;
                })
            };
            runAjax(26, url, payload, 'updated');
        }
        /* ── end TAB 26 ── */

        /* ── TAB 27 — DELETE sp_olddata by cnic OR crms ── */
        function doPreview27() {
            var nums = parseNums(27);
            if (nums.length === 0) { alert('First enter CNIC / CRMS numbers.'); return; }
            var inList = nums.map(n => "'" + escHtml(n) + "'").join(', ');
            document.getElementById('count27').textContent = nums.length;
            document.getElementById('badges27').innerHTML  = nums.map(n =>
                '<span class="cnic-badge">' + escHtml(n) + '</span>'
            ).join('');
            document.getElementById('sql27').textContent =
                "DELETE FROM sp_olddata\nWHERE cnic IN (" + inList + ")\n   OR crms IN (" + inList + ");";
            document.getElementById('preview27').style.display = 'block';
            document.getElementById('execBtn27').style.display  = 'inline-block';
            hideRes(27);
        }

        function doDelete27(url) {
            var nums = parseNums(27);
            if (!nums.length) { alert('Preview first.'); return; }
            if (!confirm('SURE? Delete ' + nums.length + ' matching record(s) from sp_olddata permanently!')) return;
            runAjax(27, url, { _token: CSRF, numbers: nums }, 'deleted');
        }
        /* ── end TAB 27 ── */
        /* ── TAB 28 — UPDATE himmatcards CASE WHEN ── */
        function getSelectedCols28() {
            return Array.from(document.getElementById('val28cols').selectedOptions)
                        .map(function(o){ return o.value; });
        }
        function parseRows28() {
            return document.getElementById('input28').value
                .split(/\n/).map(s => s.trim()).filter(s => s.length > 0)
                .map(function(line){ return line.split('|').map(s => s.trim()); });
        }
        function buildUpdSQL28(cols, rows) {
            if (!cols.length || !rows.length) return '';
            var inList = rows.map(r => "'" + escHtml(r[0]) + "'").join(', ');
            var setClauses = cols.map(function(col, ci) {
                var cases = rows.map(function(r){
                    var raw      = r[ci + 1] !== undefined ? r[ci + 1] : '';
                    var rendered = (raw.toLowerCase() === 'null') ? 'NULL' : ("'" + escHtml(raw) + "'");
                    return "    WHEN pwdpinfos_id = '" + escHtml(r[0]) + "' THEN " + rendered;
                }).join('\n');
                return '`' + col + '` = CASE\n' + cases + '\n  ELSE `' + col + '` END';
            }).join(',\n  ');
            return "UPDATE himmatcards\nSET\n  " + setClauses +
                "\nWHERE pwdpinfos_id IN (" + inList + ");";
        }
        function doPreviewUpdate28() {
            var cols = getSelectedCols28();
            if (!cols.length) { alert('Select at least one column.'); return; }
            var rows = parseRows28();
            if (!rows.length) { alert('First enter data.'); return; }
            var bad = rows.filter(function(r){ return r.length < cols.length + 1; });
            if (bad.length) {
                alert('Some rows are missing values.\nExpected: pwdpinfos_id + ' + cols.length + ' value(s).\nProblem rows:\n' + bad.map(r => r[0] || '?').join(', '));
                return;
            }
            document.getElementById('count28').textContent      = rows.length;
            document.getElementById('badges28').innerHTML       = rows.map(r =>
                '<span class="cnic-badge">' + escHtml(r[0]) + '</span>').join('');
            document.getElementById('sql28').textContent        = buildUpdSQL28(cols, rows);
            document.getElementById('preview28').style.display  = 'block';
            document.getElementById('execBtn28').style.display  = 'inline-block';
            hideRes(28);
        }
        function doUpdate28(url) {
            var cols = getSelectedCols28();
            var rows = parseRows28();
            if (!cols.length || !rows.length) { alert('Preview first.'); return; }
            if (!confirm('SURE? ' + rows.length + ' record(s) himmatcards UPDATE (' + cols.length + ' column(s))!')) return;
            var payload = {
                _token  : CSRF,
                columns : cols,
                rows    : rows.map(function(r){
                    var obj = { _key: r[0] };  // ← _key
                    cols.forEach(function(col, i){
                        var raw = r[i + 1] !== undefined ? r[i + 1] : null;
                        obj[col] = (raw !== null && raw.toLowerCase() === 'null') ? null : raw;
                    });
                    return obj;
                })
            };
            runAjax(28, url, payload, 'updated');
        }
        /* ── end TAB 28 ── */
       /* ── TAB 29 — UPDATE hcboptrans_responses CASE WHEN ── */
        function getKeyMode29() {
            var checked = document.querySelector('input[name="keyMode29"]:checked');
            return checked ? checked.value : 'pwdpinfos_id';
        }

        function onKeyMode29Change() {
            var mode  = getKeyMode29();
            var label = document.getElementById('label29Key');
            var hint  = document.getElementById('hint29Key');
            var ta    = document.getElementById('input29');

            if (mode === 'id') {
                label.textContent = 'id — Values';
                hint.innerHTML    = 'Each row: <code>id | col1_value | col2_value ...</code> — same order as selected columns.<br>'
                                + 'Example (all 3 selected): <code>8821 | 200 | GW-SAV-03-Transaction completed Succesfully | SWHC8729994061731959</code>';
                ta.placeholder    = '8821 | 200 | GW-SAV-03-Transaction completed Succesfully | SWHC8729994061731959\n...';
            } else {
                label.textContent = 'pwdpinfos_id — Values';
                hint.innerHTML    = 'Each row: <code>pwdpinfos_id | col1_value | col2_value ...</code> — same order as selected columns.<br>'
                                + 'Example (all 3 selected): <code>105553 | 200 | GW-SAV-03-Transaction completed Succesfully | SWHC8729994061731959</code>';
                ta.placeholder    = '105553 | 200 | GW-SAV-03-Transaction completed Succesfully | SWHC8729994061731959\n...';
            }

            document.getElementById('preview29').style.display = 'none';
            document.getElementById('execBtn29').style.display = 'none';
            hideRes(29);
        }

        function getSelectedCols29() {
            return Array.from(document.getElementById('val29cols').selectedOptions)
                        .map(function(o){ return o.value; });
        }
        function parseRows29() {
            return document.getElementById('input29').value
                .split(/\n/).map(s => s.trim()).filter(s => s.length > 0)
                .map(function(line){ return line.split('|').map(s => s.trim()); });
        }
        function buildUpdSQL29(cols, rows) {
            if (!cols.length || !rows.length) return '';
            var keyField = getKeyMode29();
            var inList   = rows.map(r => "'" + escHtml(r[0]) + "'").join(', ');
            var setClauses = cols.map(function(col, ci) {
                var cases = rows.map(function(r){
                    var raw      = r[ci + 1] !== undefined ? r[ci + 1] : '';
                    var rendered = (raw.toLowerCase() === 'null') ? 'NULL' : ("'" + escHtml(raw) + "'");
                    return "    WHEN `" + keyField + "` = '" + escHtml(r[0]) + "' THEN " + rendered;
                }).join('\n');
                return '`' + col + '` = CASE\n' + cases + '\n  ELSE `' + col + '` END';
            }).join(',\n  ');
            return "UPDATE hcboptrans_responses\nSET\n  " + setClauses +
                "\nWHERE `" + keyField + "` IN (" + inList + ");";
        }
        function doPreviewUpdate29() {
            var cols = getSelectedCols29();
            if (!cols.length) { alert('Select at least one column.'); return; }
            var rows = parseRows29();
            if (!rows.length) { alert('First enter data.'); return; }
            var bad = rows.filter(function(r){ return r.length < cols.length + 1; });
            if (bad.length) {
                alert('Some rows are missing values.\nExpected: ' + getKeyMode29() + ' + ' + cols.length + ' value(s).\nProblem rows:\n' + bad.map(r => r[0] || '?').join(', '));
                return;
            }
            var mode = getKeyMode29();
            document.getElementById('count29').textContent      = rows.length + ' rows (' + mode + ' mode)';
            document.getElementById('badges29').innerHTML       = rows.map(r =>
                '<span class="cnic-badge">' + escHtml(r[0]) + '</span>').join('');
            document.getElementById('sql29').textContent        = buildUpdSQL29(cols, rows);
            document.getElementById('preview29').style.display  = 'block';
            document.getElementById('execBtn29').style.display  = 'inline-block';
            hideRes(29);
        }
        function doUpdate29(url) {
            var cols = getSelectedCols29();
            var rows = parseRows29();
            var mode = getKeyMode29();
            if (!cols.length || !rows.length) { alert('Preview first.'); return; }
            if (!confirm('SURE? ' + rows.length + ' record(s) hcboptrans_responses UPDATE (' + mode + ' mode, ' + cols.length + ' column(s))!')) return;
            var keyField = mode;
            var payload = {
                _token   : CSRF,
                key_mode : mode,
                columns  : cols,
                rows     : rows.map(function(r){
                    var obj = {};
                    obj[keyField] = r[0];
                    cols.forEach(function(col, i){
                        var raw = r[i + 1] !== undefined ? r[i + 1] : null;
                        obj[col] = (raw !== null && raw.toLowerCase() === 'null') ? null : raw;
                    });
                    return obj;
                })
            };
            runAjax(29, url, payload, 'updated');
        }
        /* ── end TAB 29 ── */

        /* ── TAB 30 — INSERT hcboptrans_responses ── */
        var parsedRows30 = [];
        var COLS30 = ['pwdpinfos_id','cnic','responseCode','responseMessage','retrieval_Reference_Number','created_at','updated_at'];

        function buildInsSQL30(rows) {
            if (!rows.length) return '';
            var vals = rows.map(function(r){
                return "(" + r.map(function(f){ return "'" + escHtml(f) + "'"; }).join(', ') + ")";
            }).join(',\n');
            return "INSERT INTO hcboptrans_responses\n  (" + COLS30.join(', ') + ")\nVALUES\n" + vals + ";";
        }
        function doPreviewInsert30() {
            var raw = document.getElementById('input30raw').value.trim();
            if (!raw) { alert('Please paste VALUES rows first.'); return; }
            parsedRows30 = parseInsertRows(raw).filter(function(r){ return r.length === 7; });
            if (!parsedRows30.length) { alert('No valid rows found. Each row must be wrapped in () with exactly 7 comma-separated fields.'); return; }
            document.getElementById('count30').textContent = parsedRows30.length;
            document.getElementById('badges30').innerHTML  = parsedRows30.map(function(r){
                return '<span class="cnic-badge">' + escHtml(r[0]) + '</span>';
            }).join('');
            document.getElementById('sql30').textContent       = buildInsSQL30(parsedRows30);
            document.getElementById('preview30').style.display = 'block';
            document.getElementById('execBtn30').style.display  = 'inline-block';
            hideRes(30);
        }
        function doInsert30(url) {
            if (!parsedRows30.length) { alert('Preview first.'); return; }
            if (!confirm('SURE? Insert ' + parsedRows30.length + ' row(s) into hcboptrans_responses permanently!')) return;
            var rows = parsedRows30.map(function(r){
                var obj = {};
                COLS30.forEach(function(col, i){ obj[col] = r[i]; });
                return obj;
            });
            runAjax(30, url, { _token: CSRF, rows: rows }, 'inserted');
        }
        /* ── end TAB 30 ── */

        /* ── TAB 31 — INSERT hcbopinquiry_responses ── */
        var parsedRows31 = [];
        var COLS31 = ['pwdpinfos_id','cnic','account_no','responseCode','responseMessage','retrieval_Reference_Number','created_at','updated_at'];

        function buildInsSQL31(rows) {
            if (!rows.length) return '';
            var vals = rows.map(function(r){
                return "(" + r.map(function(f){ return "'" + escHtml(f) + "'"; }).join(', ') + ")";
            }).join(',\n');
            return "INSERT INTO hcbopinquiry_responses\n  (" + COLS31.join(', ') + ")\nVALUES\n" + vals + ";";
        }
        function doPreviewInsert31() {
            var raw = document.getElementById('input31raw').value.trim();
            if (!raw) { alert('Please paste VALUES rows first.'); return; }
            parsedRows31 = parseInsertRows(raw).filter(function(r){ return r.length === 8; });
            if (!parsedRows31.length) { alert('No valid rows found. Each row must be wrapped in () with exactly 8 comma-separated fields.'); return; }
            document.getElementById('count31').textContent = parsedRows31.length;
            document.getElementById('badges31').innerHTML  = parsedRows31.map(function(r){
                return '<span class="cnic-badge">' + escHtml(r[0]) + '</span>';
            }).join('');
            document.getElementById('sql31').textContent       = buildInsSQL31(parsedRows31);
            document.getElementById('preview31').style.display = 'block';
            document.getElementById('execBtn31').style.display  = 'inline-block';
            hideRes(31);
        }
        function doInsert31(url) {
            if (!parsedRows31.length) { alert('Preview first.'); return; }
            if (!confirm('SURE? Insert ' + parsedRows31.length + ' row(s) into hcbopinquiry_responses permanently!')) return;
            var rows = parsedRows31.map(function(r){
                var obj = {};
                COLS31.forEach(function(col, i){ obj[col] = r[i]; });
                return obj;
            });
            runAjax(31, url, { _token: CSRF, rows: rows }, 'inserted');
        }
        /* ── end TAB 31 ── */
        /* ── Shared helpers for tabs 32-36 ── */
        function _getSelectedCols(tabId) {
            return Array.from(document.getElementById('val' + tabId + 'cols').selectedOptions)
                        .map(function(o){ return o.value; });
        }
        function _parseKeyRows(tabId) {
            return document.getElementById('input' + tabId).value
                .split(/\n/).map(s => s.trim()).filter(s => s.length > 0)
                .map(function(line){ return line.split('|').map(s => s.trim()); });
        }
        
        /* Build SQL for CNIC-keyed tables (pwdpinfos tab32, users tab36) */
        function _buildCnicCaseSql(table, cols, rows) {
            var inList = rows.map(r => "'" + escHtml(r[0]) + "'").join(', ');
            var setClauses = cols.map(function(col, ci) {
                var cases = rows.map(function(r){
                    var raw = r[ci + 1] !== undefined ? r[ci + 1] : '';
                    var rendered = (raw.toLowerCase() === 'null') ? 'NULL' : ("'" + escHtml(raw) + "'");
                    return "    WHEN cnic = '" + escHtml(r[0]) + "' THEN " + rendered;
                }).join('\n');
                return '`' + col + '` = CASE\n' + cases + '\n  ELSE `' + col + '` END';
            }).join(',\n  ');
            return "UPDATE " + table + "\nSET\n  " + setClauses + "\nWHERE cnic IN (" + inList + ");";
        }
        
        /* Build SQL for pwdpinfos_id-keyed tables (assessmentreports tab33, docforms tab34, appointments tab35) */
        function _buildPwdpCaseSql(table, cols, rows) {
            var inList = rows.map(r => "'" + escHtml(r[0]) + "'").join(', ');
            var setClauses = cols.map(function(col, ci) {
                var cases = rows.map(function(r){
                    var raw = r[ci + 1] !== undefined ? r[ci + 1] : '';
                    var rendered = (raw.toLowerCase() === 'null') ? 'NULL' : ("'" + escHtml(raw) + "'");
                    return "    WHEN pwdpinfos_id = '" + escHtml(r[0]) + "' THEN " + rendered;
                }).join('\n');
                return '`' + col + '` = CASE\n' + cases + '\n  ELSE `' + col + '` END';
            }).join(',\n  ');
            return "UPDATE " + table + "\nSET\n  " + setClauses + "\nWHERE pwdpinfos_id IN (" + inList + ");";
        }
        
        /* Generic preview renderer used by all 5 new tabs */
        function _doPreviewGeneric(tabId, sqlBuilder) {
            var cols = _getSelectedCols(tabId);
            if (!cols.length) { alert('Select at least one column.'); return; }
            var rows = _parseKeyRows(tabId);
            if (!rows.length) { alert('First enter data.'); return; }
            var bad = rows.filter(function(r){ return r.length < cols.length + 1; });
            if (bad.length) {
                alert('Some rows are missing values.\nExpected: key + ' + cols.length + ' value(s).\nProblem rows:\n' + bad.map(r => r[0] || '?').join(', '));
                return;
            }
            document.getElementById('count'  + tabId).textContent    = rows.length;
            document.getElementById('badges' + tabId).innerHTML      = rows.map(r =>
                '<span class="cnic-badge">' + escHtml(r[0]) + '</span>').join('');
            document.getElementById('sql'    + tabId).textContent    = sqlBuilder(cols, rows);
            document.getElementById('preview'+ tabId).style.display  = 'block';
            document.getElementById('execBtn'+ tabId).style.display  = 'inline-block';
            hideRes(tabId);
        }
        
        /* Generic AJAX executor used by all 5 new tabs */
        function _doUpdateGeneric(tabId, url, keyField, tableName) {
            var cols = _getSelectedCols(tabId);
            var rows = _parseKeyRows(tabId);
            if (!cols.length || !rows.length) { alert('First preview.'); return; }
            if (!confirm('SURE? ' + rows.length + ' record(s) ' + tableName + ' UPDATE (' + cols.length + ' column(s))!')) return;
            var payload = {
                _token  : CSRF,
                columns : cols,
                rows    : rows.map(function(r){
                    var obj = {};
                    obj[keyField] = r[0];
                    cols.forEach(function(col, i){
                        var raw = r[i + 1] !== undefined ? r[i + 1] : null;
                        obj[col] = (raw !== null && raw.toLowerCase() === 'null') ? null : raw;
                    });
                    return obj;
                })
            };
            runAjax(tabId, url, payload, 'updated');
        }
        
        /* ── TAB 32 — UPDATE pwdpinfos (CNIC key) ── */
        /* ── TAB 32 — UPDATE pwdpinfos (cnic / id / user_id key) ── */
        function getKeyMode32() {
            var checked = document.querySelector('input[name="keyMode32"]:checked');
            return checked ? checked.value : 'cnic';
        }

        function onKeyMode32Change() {
            var mode  = getKeyMode32();
            var label = document.getElementById('label32Key');
            var hint  = document.getElementById('hint32Key');
            var ta    = document.getElementById('input32');

            var meta = {
                cnic    : { label: 'CNIC — Values',         ph: '3740517893211 | Essa\n3310034019357 | Ahmad\n...', hint: 'Each row: <code>cnic | col1_value ...</code> — same order as selected columns.<br>Use <code>null</code> to set NULL. Example (firstname): <code>3740517893211 | Essa</code>' },
                id      : { label: 'pwdpinfos.id — Values', ph: '154978 | Essa\n155000 | Ahmad\n...',               hint: 'Each row: <code>id | col1_value ...</code> — same order as selected columns.<br>Use <code>null</code> to set NULL. Example (firstname): <code>154978 | Essa</code>' },
                user_id : { label: 'user_id — Values',      ph: '8821 | Essa\n9042 | Ahmad\n...',                   hint: 'Each row: <code>user_id | col1_value ...</code> — same order as selected columns.<br>Use <code>null</code> to set NULL. Example (firstname): <code>8821 | Essa</code>' },
            };

            label.textContent = meta[mode].label;
            hint.innerHTML    = meta[mode].hint;
            ta.placeholder    = meta[mode].ph;

            document.getElementById('preview32').style.display = 'none';
            document.getElementById('execBtn32').style.display = 'none';
            hideRes(32);
        }

        function buildUpdSQL32(cols, rows) {
            var mode   = getKeyMode32();
            var keyCol = mode; // 'cnic' | 'id' | 'user_id'
            var inList = rows.map(r => "'" + escHtml(r[0]) + "'").join(', ');

            var setClauses = cols.map(function(col, ci) {
                var cases = rows.map(function(r){
                    var raw      = r[ci + 1] !== undefined ? r[ci + 1] : '';
                    var rendered = (raw.toLowerCase() === 'null') ? 'NULL' : ("'" + escHtml(raw) + "'");
                    return "    WHEN `" + keyCol + "` = '" + escHtml(r[0]) + "' THEN " + rendered;
                }).join('\n');
                return '`' + col + '` = CASE\n' + cases + '\n  ELSE `' + col + '` END';
            }).join(',\n  ');

            return "UPDATE pwdpinfos\nSET\n  " + setClauses +
                "\nWHERE `" + keyCol + "` IN (" + inList + ");";
        }

        function doPreviewUpdate32() {
            var cols = _getSelectedCols(32);
            if (!cols.length) { alert('Select at least one column.'); return; }
            var rows = _parseKeyRows(32);
            if (!rows.length) { alert('First enter data.'); return; }
            var bad = rows.filter(function(r){ return r.length < cols.length + 1; });
            if (bad.length) {
                alert('Some rows are missing values.\nExpected: key + ' + cols.length + ' value(s).\nProblem rows:\n' + bad.map(r => r[0] || '?').join(', '));
                return;
            }
            var mode = getKeyMode32();
            document.getElementById('count32').textContent     = rows.length + ' rows (' + mode + ' mode)';
            document.getElementById('badges32').innerHTML      = rows.map(r => '<span class="cnic-badge">' + escHtml(r[0]) + '</span>').join('');
            document.getElementById('sql32').textContent       = buildUpdSQL32(cols, rows);
            document.getElementById('preview32').style.display = 'block';
            document.getElementById('execBtn32').style.display  = 'inline-block';
            hideRes(32);
        }

        function doUpdate32(url) {
            var cols = _getSelectedCols(32);
            var rows = _parseKeyRows(32);
            var mode = getKeyMode32();
            if (!cols.length || !rows.length) { alert('First preview.'); return; }
            if (!confirm('SURE? ' + rows.length + ' record(s) pwdpinfos UPDATE (' + mode + ' mode, ' + cols.length + ' col(s))!')) return;
            var payload = {
                _token   : CSRF,
                key_mode : mode,
                columns  : cols,
                rows     : rows.map(function(r){
                    var obj = { key: r[0] };
                    cols.forEach(function(col, i){
                        var raw = r[i + 1] !== undefined ? r[i + 1] : null;
                        obj[col] = (raw !== null && raw.toLowerCase() === 'null') ? null : raw;
                    });
                    return obj;
                })
            };
            runAjax(32, url, payload, 'updated');
        }
        /* ── end TAB 32 ── */
        
        /* ── TAB 33 — UPDATE assessmentreports full (pwdpinfos_id key) ── */
        function doPreviewUpdate33() {
            _doPreviewGeneric(33, function(c, r){ return _buildPwdpCaseSql('assessmentreports', c, r); });
        }
        function doUpdate33(url) { _doUpdateGeneric(33, url, 'pwdpinfos_id', 'assessmentreports'); }
        
        /* ── TAB 34 — UPDATE docforms (pwdpinfos_id key) ── */
        function doPreviewUpdate34() {
            _doPreviewGeneric(34, function(c, r){ return _buildPwdpCaseSql('docforms', c, r); });
        }
        function doUpdate34(url) { _doUpdateGeneric(34, url, 'pwdpinfos_id', 'docforms'); }
        
        /* ── TAB 35 — UPDATE appointments (pwdpinfos_id key) ── */
        function doPreviewUpdate35() {
            _doPreviewGeneric(35, function(c, r){ return _buildPwdpCaseSql('appointments', c, r); });
        }
        function doUpdate35(url) { _doUpdateGeneric(35, url, 'pwdpinfos_id', 'appointments'); }
        
        /* ── TAB 36 — UPDATE users (CNIC key) ── */
        /* ── TAB 36 — UPDATE users (cnic / crms / id key) ── */
        function getKeyMode36() {
            var checked = document.querySelector('input[name="keyMode36"]:checked');
            return checked ? checked.value : 'cnic';
        }

        function onKeyMode36Change() {
            var mode  = getKeyMode36();
            var label = document.getElementById('label36Key');
            var hint  = document.getElementById('hint36Key');
            var ta    = document.getElementById('input36');

            var meta = {
                cnic : { label: 'CNIC — Values',  ph: 'B341200153067 | 03214983207\n3310034019357 | 03001234567\n...', hint: 'Each row: <code>cnic | col1_value ...</code> — same order as selected columns.<br>Use <code>null</code> to set NULL. Example (phoneno): <code>3310034019357 | 03001234567</code>' },
                crms : { label: 'CRMS — Values',  ph: 'ABC12345 | 03214983207\nXYZ99999 | 03001234567\n...',           hint: 'Each row: <code>crms | col1_value ...</code> — same order as selected columns.<br>Use <code>null</code> to set NULL. Example (phoneno): <code>ABC12345 | 03214983207</code>' },
                id   : { label: 'users.id — Values', ph: '1001 | 03214983207\n1002 | 03001234567\n...',                hint: 'Each row: <code>users.id | col1_value ...</code> — same order as selected columns.<br>Use <code>null</code> to set NULL. Example (phoneno): <code>1001 | 03214983207</code>' },
            };

            label.textContent = meta[mode].label;
            hint.innerHTML    = meta[mode].hint;
            ta.placeholder    = meta[mode].ph;

            document.getElementById('preview36').style.display = 'none';
            document.getElementById('execBtn36').style.display = 'none';
            hideRes(36);
        }

        function buildUpdSQL36(cols, rows) {
            var mode   = getKeyMode36();
            var keyCol = mode; // 'cnic' | 'crms' | 'id'
            var inList = rows.map(r => "'" + escHtml(r[0]) + "'").join(', ');

            var setClauses = cols.map(function(col, ci) {
                var cases = rows.map(function(r){
                    var raw      = r[ci + 1] !== undefined ? r[ci + 1] : '';
                    var rendered = (raw.toLowerCase() === 'null') ? 'NULL' : ("'" + escHtml(raw) + "'");
                    return "    WHEN `" + keyCol + "` = '" + escHtml(r[0]) + "' THEN " + rendered;
                }).join('\n');
                return '`' + col + '` = CASE\n' + cases + '\n  ELSE `' + col + '` END';
            }).join(',\n  ');

            return "UPDATE users\nSET\n  " + setClauses +
                "\nWHERE `" + keyCol + "` IN (" + inList + ");";
        }

        function doPreviewUpdate36() {
            var cols = _getSelectedCols(36);
            if (!cols.length) { alert('Select at least one column.'); return; }
            var rows = _parseKeyRows(36);
            if (!rows.length) { alert('First enter data.'); return; }
            var bad = rows.filter(function(r){ return r.length < cols.length + 1; });
            if (bad.length) {
                alert('Some rows are missing values.\nExpected: key + ' + cols.length + ' value(s).\nProblem rows:\n' + bad.map(r => r[0] || '?').join(', '));
                return;
            }
            var mode = getKeyMode36();
            document.getElementById('count36').textContent     = rows.length + ' rows (' + mode + ' mode)';
            document.getElementById('badges36').innerHTML      = rows.map(r => '<span class="cnic-badge">' + escHtml(r[0]) + '</span>').join('');
            document.getElementById('sql36').textContent       = buildUpdSQL36(cols, rows);
            document.getElementById('preview36').style.display = 'block';
            document.getElementById('execBtn36').style.display  = 'inline-block';
            hideRes(36);
        }

        function doUpdate36(url) {
            var cols = _getSelectedCols(36);
            var rows = _parseKeyRows(36);
            var mode = getKeyMode36();
            if (!cols.length || !rows.length) { alert('First preview.'); return; }
            if (!confirm('SURE? ' + rows.length + ' record(s) users UPDATE (' + mode + ' mode, ' + cols.length + ' col(s))!')) return;
            var payload = {
                _token   : CSRF,
                key_mode : mode,
                columns  : cols,
                rows     : rows.map(function(r){
                    var obj = { key: r[0] };
                    cols.forEach(function(col, i){
                        var raw = r[i + 1] !== undefined ? r[i + 1] : null;
                        obj[col] = (raw !== null && raw.toLowerCase() === 'null') ? null : raw;
                    });
                    return obj;
                })
            };
            runAjax(36, url, payload, 'updated');
        }
        /* ── end TAB 36 ── */
        /* ── TAB 37 — INSERT hcbop_stats ── */
        function parseRows37() {
            return document.getElementById('input37').value
                .split(/\n/).map(s => s.trim()).filter(s => s.length > 0)
                .map(function(line){ return line.split('|').map(s => s.trim()); });
        }
        function buildInsSQL37(rows) {
            if (!rows.length) return '';
            var vals = rows.map(function(r){
                return "('" + escHtml(r[0]) + "', '" + escHtml(r[1]||'') + "', '" + escHtml(r[2]||'') + "', '" + escHtml(r[3]||'') + "', '" + escHtml(r[4]||'') + "')";
            }).join(',\n');
            return "INSERT INTO hcbop_stats\n  (pwdpinfos_id, cnic, registration, created_at, updated_at)\nVALUES\n" + vals + ";";
        }
        function doPreviewInsert37() {
            var rows = parseRows37();
            if (!rows.length) { alert('First enter rows.'); return; }
            var bad = rows.filter(function(r){ return r.length < 5; });
            if (bad.length) {
                alert('Some rows are missing fields.\nExpected: pwdpinfos_id | cnic | registration | created_at | updated_at\nProblem rows:\n' + bad.map(r => r[0] || '?').join(', '));
                return;
            }
            document.getElementById('count37').textContent = rows.length;
            document.getElementById('badges37').innerHTML  = rows.map(r => '<span class="cnic-badge">' + escHtml(r[0]) + '</span>').join('');
            document.getElementById('sql37').textContent       = buildInsSQL37(rows);
            document.getElementById('preview37').style.display = 'block';
            document.getElementById('execBtn37').style.display  = 'inline-block';
            hideRes(37);
        }
        function doInsert37(url) {
            var rows = parseRows37();
            if (!rows.length) { alert('Preview first.'); return; }
            if (!confirm('SURE? Insert ' + rows.length + ' record(s) into hcbop_stats permanently!')) return;
            var payload = {
                _token: CSRF,  
                rows: rows.map(function(r){
                    return {
                        pwdpinfos_id : r[0],
                        cnic         : r[1] || null,
                        registration : r[2] || null,
                        created_at   : r[3] || null,
                        updated_at   : r[4] || null,
                    };
                })
            };
            runAjax(37, url, payload, 'inserted');
        }
        /* ── end TAB 37 ── */

        /* ── TAB 38 — INSERT hc_guardian_topup ── */
        function parseRows38() {
            return document.getElementById('input38').value
                .split(/\n/).map(s => s.trim()).filter(s => s.length > 0)
                .map(function(line){ return line.split('|').map(s => s.trim()); });
        }
        function buildInsSQL38(rows) {
            if (!rows.length) return '';
            var vals = rows.map(function(r){
                return "('" + escHtml(r[0]) + "', '" + escHtml(r[1]||'') + "', '" + escHtml(r[2]||'') + "', '" + escHtml(r[3]||'') + "')";
            }).join(',\n');
            return "INSERT INTO hc_guardian_topup\n  (pwdpinfos_id, reg_id, cnic, account_no)\nVALUES\n" + vals + ";";
        }
        function doPreviewInsert38() {
            var rows = parseRows38();
            if (!rows.length) { alert('First enter rows.'); return; }
            var bad = rows.filter(function(r){ return r.length < 4; });
            if (bad.length) {
                alert('Some rows are missing fields.\nExpected: pwdpinfos_id | reg_id | cnic | account_no\nProblem rows:\n' + bad.map(r => r[0] || '?').join(', '));
                return;
            }
            document.getElementById('count38').textContent = rows.length;
            document.getElementById('badges38').innerHTML  = rows.map(r => '<span class="cnic-badge">' + escHtml(r[0]) + '</span>').join('');
            document.getElementById('sql38').textContent       = buildInsSQL38(rows);
            document.getElementById('preview38').style.display = 'block';
            document.getElementById('execBtn38').style.display  = 'inline-block';
            hideRes(38);
        }
        function doInsert38(url) {
            var rows = parseRows38();
            if (!rows.length) { alert('Preview first.'); return; }
            if (!confirm('SURE? Insert ' + rows.length + ' record(s) into hc_guardian_topup permanently!')) return;
            var payload = {
                _token: CSRF,  
                rows: rows.map(function(r){
                    return {
                        pwdpinfos_id : r[0],
                        reg_id       : r[1] || null,
                        cnic         : r[2] || null,
                        account_no   : r[3] || null,
                    };
                })
            };
            runAjax(38, url, payload, 'inserted');
        }
        /* ── end TAB 38 ── */

        /* ── TAB 39 — INSERT hcbop_registrations_old ── */
        function buildInsSQL39(nums) {
            var inList = nums.map(n => "'" + escHtml(n) + "'").join(', ');
            return "INSERT INTO hcbop_registrations_old\n" +
                "  (registration_id, pwdpinfos_id, account_no, cnic, phone, name, dob,\n" +
                "   fatherorhusband_name, nationality, placeofbirth, address, province,\n" +
                "   district, tehsil, soft_del, softdel_reason, block_bop, block_reason,\n" +
                "   temp_block, block_unblock, created_at, updated_at)\n" +
                "SELECT\n" +
                "  a.id, a.pwdpinfos_id, hc.account_no, a.cnic, a.phone, a.name, a.dob,\n" +
                "  a.fatherorhusband_name, a.nationality, a.placeofbirth, a.address,\n" +
                "  a.province, a.district, a.tehsil, a.soft_del, a.softdel_reason,\n" +
                "  a.block_bop, a.block_reason, a.temp_block, a.block_unblock,\n" +
                "  CURDATE(), CURDATE()\n" +
                "FROM hcbop_registrations a\n" +
                "LEFT JOIN hc_accounts hc ON hc.pwdpinfos_id = a.pwdpinfos_id\n" +
                "WHERE a.pwdpinfos_id IN (" + inList + ");";
        }
        function doPreview39() {
            var nums = parseNums(39);
            if (nums.length === 0) { alert('First enter pwdpinfos_id numbers.'); return; }
            document.getElementById('count39').textContent = nums.length;
            document.getElementById('badges39').innerHTML  = nums.map(n => '<span class="cnic-badge">' + escHtml(n) + '</span>').join('');
            document.getElementById('sql39').textContent   = buildInsSQL39(nums);
            document.getElementById('preview39').style.display = 'block';
            document.getElementById('execBtn39').style.display  = 'inline-block';
            hideRes(39);
        }
        function doInsert39(url) {
            var nums = parseNums(39);
            if (!nums.length) { alert('Preview first.'); return; }
            if (!confirm('SURE? Insert ' + nums.length + ' record(s) into hcbop_registrations_old permanently!')) return;
            runAjax(39, url, {_token: CSRF, numbers: nums }, 'inserted');
        }
        /* ── end TAB 39 ── */
      /* ── TAB 40 — INSERT pwdconcessioncnic ── */
        function buildInsSQL40(nums) {
            if (!nums.length) return '';
            var vals = nums.map(function(n){ return "('" + escHtml(n) + "')"; }).join(',\n');
            return "INSERT INTO pwdconcessioncnic\n  (cnic)\nVALUES\n" + vals + ";";
        }

        function doPreview40() {
            var nums = parseNums(40);
            if (nums.length === 0) { alert('First enter CNIC numbers.'); return; }
            document.getElementById('count40').textContent = nums.length;
            document.getElementById('badges40').innerHTML  = nums.map(n => '<span class="cnic-badge">' + escHtml(n) + '</span>').join('');
            document.getElementById('sql40').textContent       = buildInsSQL40(nums);
            document.getElementById('preview40').style.display = 'block';
            document.getElementById('execBtn40').style.display  = 'inline-block';
            hideRes(40);
        }

        function doInsert40(url) {
            var nums = parseNums(40);
            if (!nums.length) { alert('Preview first.'); return; }
            if (!confirm('SURE? Insert ' + nums.length + ' record(s) into pwdconcessioncnic permanently!')) return;
            runAjax(40, url, { _token: CSRF, numbers: nums }, 'inserted');
        }
        /* ── end TAB 40 ── */

        /* ── TAB 41 — UPDATE pwdconcessioncnic (cnic key, multi-column) ── */
        function getSelectedCols41() {
            return Array.from(document.getElementById('val41cols').selectedOptions)
                        .map(function(o){ return o.value; });
        }

        function parseRows41() {
            return document.getElementById('input41').value
                .split(/\n/).map(s => s.trim()).filter(s => s.length > 0)
                .map(function(line){ return line.split('|').map(s => s.trim()); });
        }

        function buildUpdSQL41(cols, rows) {
            if (!cols.length || !rows.length) return '';
            var inList = rows.map(r => "'" + escHtml(r[0]) + "'").join(', ');

            var setClauses = cols.map(function(col, ci) {
                var cases = rows.map(function(r){
                    var raw      = r[ci + 1] !== undefined ? r[ci + 1] : '';
                    var rendered = (raw.toLowerCase() === 'null') ? 'NULL' : ("'" + escHtml(raw) + "'");
                    return "    WHEN cnic = '" + escHtml(r[0]) + "' THEN " + rendered;
                }).join('\n');
                return '`' + col + '` = CASE\n' + cases + '\n  ELSE `' + col + '` END';
            }).join(',\n  ');

            return "UPDATE pwdconcessioncnic\nSET\n  " + setClauses +
                "\nWHERE cnic IN (" + inList + ");";
        }

        function doPreviewUpdate41() {
            var cols = getSelectedCols41();
            if (!cols.length) { alert('Select at least one column.'); return; }
            var rows = parseRows41();
            if (!rows.length) { alert('First enter data.'); return; }
            var bad = rows.filter(function(r){ return r.length < cols.length + 1; });
            if (bad.length) {
                alert('Some rows are missing values.\nExpected: cnic + ' + cols.length + ' value(s).\nProblem rows:\n' + bad.map(r => r[0] || '?').join(', '));
                return;
            }
            document.getElementById('count41').textContent      = rows.length;
            document.getElementById('badges41').innerHTML       = rows.map(r =>
                '<span class="cnic-badge">' + escHtml(r[0]) + '</span>').join('');
            document.getElementById('sql41').textContent        = buildUpdSQL41(cols, rows);
            document.getElementById('preview41').style.display  = 'block';
            document.getElementById('execBtn41').style.display  = 'inline-block';
            hideRes(41);
        }

        function doUpdate41(url) {
            var cols = getSelectedCols41();
            var rows = parseRows41();
            if (!cols.length || !rows.length) { alert('Preview first.'); return; }
            if (!confirm('SURE? ' + rows.length + ' record(s) pwdconcessioncnic UPDATE (' + cols.length + ' column(s))!')) return;
            var payload = {
                _token  : CSRF,
                columns : cols,
                rows    : rows.map(function(r){
                    var obj = { cnic: r[0] };
                    cols.forEach(function(col, i){
                        var raw = r[i + 1] !== undefined ? r[i + 1] : null;
                        obj[col] = (raw !== null && raw.toLowerCase() === 'null') ? null : raw;
                    });
                    return obj;
                })
            };
            runAjax(41, url, payload, 'updated');
        }
        /* ── end TAB 41 ── */

        /* ── TAB 42 — INSERT pwdconcessions ── */
        var parsedRows42 = [];
        var COLS42 = ['pwdpinfos_id', 'pcrdp', 'cnic', 'servicename', 'status', 'fundtype',
                    'fund', 'applied_date', 'validtill_date', 'frequency', 'adistrict', 'aboard'];

        function buildInsSQL42(rows) {
            if (!rows.length) return '';
            var vals = rows.map(function(r){
                return "(" + r.map(function(f){ return "'" + escHtml(f) + "'"; }).join(', ') + ")";
            }).join(',\n');
            return "INSERT INTO pwdconcessions\n  (" + COLS42.join(', ') + ")\nVALUES\n" + vals + ";";
        }

        function doPreviewInsert42() {
            var raw = document.getElementById('input42raw').value.trim();
            if (!raw) { alert('Please paste VALUES rows first.'); return; }
            parsedRows42 = parseInsertRows(raw).filter(function(r){ return r.length === 12; });
            if (!parsedRows42.length) { alert('No valid rows found. Each row must be wrapped in () with exactly 12 comma-separated fields.'); return; }
            document.getElementById('count42').textContent = parsedRows42.length;
            document.getElementById('badges42').innerHTML  = parsedRows42.map(function(r){
                return '<span class="cnic-badge">' + escHtml(r[0]) + '</span>';
            }).join('');
            document.getElementById('sql42').textContent       = buildInsSQL42(parsedRows42);
            document.getElementById('preview42').style.display = 'block';
            document.getElementById('execBtn42').style.display  = 'inline-block';
            hideRes(42);
        }

        function doInsert42(url) {
            if (!parsedRows42.length) { alert('Preview first.'); return; }
            if (!confirm('SURE? Insert ' + parsedRows42.length + ' row(s) into pwdconcessions permanently!')) return;
            var rows = parsedRows42.map(function(r){
                var obj = {};
                COLS42.forEach(function(col, i){ obj[col] = r[i] || null; });
                return obj;
            });
            runAjax(42, url, { _token: CSRF, rows: rows }, 'inserted');
        }
        /* ── end TAB 42 ── */
        /* ── end TAB 42 ── */
        /* ── TAB 43 — UPDATE hcbopinquiry_responses CASE WHEN ── */
        function getSelectedCols43() {
            return Array.from(document.getElementById('val43cols').selectedOptions)
                        .map(function(o){ return o.value; });
        }
        function parseRows43() {
            return document.getElementById('input43').value
                .split(/\n/).map(s => s.trim()).filter(s => s.length > 0)
                .map(function(line){ return line.split('|').map(s => s.trim()); });
        }
        function buildUpdSQL43(cols, rows) {
            if (!cols.length || !rows.length) return '';
            var inList = rows.map(r => "'" + escHtml(r[0]) + "'").join(', ');
            var setClauses = cols.map(function(col, ci) {
                var cases = rows.map(function(r){
                    var raw      = r[ci + 1] !== undefined ? r[ci + 1] : '';
                    var rendered = (raw.toLowerCase() === 'null') ? 'NULL' : ("'" + escHtml(raw) + "'");
                    return "    WHEN `pwdpinfos_id` = '" + escHtml(r[0]) + "' THEN " + rendered;
                }).join('\n');
                return '`' + col + '` = CASE\n' + cases + '\n  ELSE `' + col + '` END';
            }).join(',\n  ');
            return "UPDATE hcbopinquiry_responses\nSET\n  " + setClauses +
                "\nWHERE `pwdpinfos_id` IN (" + inList + ");";
        }
        function doPreviewUpdate43() {
            var cols = getSelectedCols43();
            if (!cols.length) { alert('Select at least one column.'); return; }
            var rows = parseRows43();
            if (!rows.length) { alert('First enter data.'); return; }
            var bad = rows.filter(function(r){ return r.length < cols.length + 1; });
            if (bad.length) {
                alert('Some rows are missing values.\nExpected: pwdpinfos_id + ' + cols.length + ' value(s).\nProblem rows:\n' + bad.map(r => r[0] || '?').join(', '));
                return;
            }
            document.getElementById('count43').textContent      = rows.length;
            document.getElementById('badges43').innerHTML       = rows.map(r =>
                '<span class="cnic-badge">' + escHtml(r[0]) + '</span>').join('');
            document.getElementById('sql43').textContent        = buildUpdSQL43(cols, rows);
            document.getElementById('preview43').style.display  = 'block';
            document.getElementById('execBtn43').style.display  = 'inline-block';
            hideRes(43);
        }
        function doUpdate43(url) {
            var cols = getSelectedCols43();
            var rows = parseRows43();
            if (!cols.length || !rows.length) { alert('Preview first.'); return; }
            if (!confirm('SURE? ' + rows.length + ' record(s) hcbopinquiry_responses UPDATE (' + cols.length + ' column(s))!')) return;
            var payload = {
                _token  : CSRF,
                columns : cols,
                rows    : rows.map(function(r){
                    var obj = { pwdpinfos_id: r[0] };
                    cols.forEach(function(col, i){
                        var raw = r[i + 1] !== undefined ? r[i + 1] : null;
                        obj[col] = (raw !== null && raw.toLowerCase() === 'null') ? null : raw;
                    });
                    return obj;
                })
            };
            runAjax(43, url, payload, 'updated');
        }
        /* ── end TAB 43 ── */
        /* ── TAB 44 — INSERT himmatcards FROM assessmentreports JOIN pwdpinfos ── */
        function buildInsSQL44(nums) {
            var inList = nums.map(n => "'" + escHtml(n) + "'").join(', ');
            return "INSERT INTO himmatcards\n" +
                "  (pwdpinfos_id, district, board, fittowork, pmt_score, created_at, updated_at)\n" +
                "SELECT\n" +
                "  a.pwdpinfos_id, a.adistrict, a.aboard, a.fittowork, p.pmtscore, NOW(), NOW()\n" +
                "FROM assessmentreports a\n" +
                "LEFT JOIN pwdpinfos p ON p.id = a.pwdpinfos_id\n" +
                "WHERE a.pwdpinfos_id IN (" + inList + ");";
        }

        function doPreview44() {
            var nums = parseNums(44);
            if (nums.length === 0) { alert('First enter pwdpinfos_id numbers.'); return; }
            document.getElementById('count44').textContent = nums.length;
            document.getElementById('badges44').innerHTML   = nums.map(n => '<span class="cnic-badge">' + escHtml(n) + '</span>').join('');
            document.getElementById('sql44').textContent    = buildInsSQL44(nums);
            document.getElementById('preview44').style.display = 'block';
            document.getElementById('execBtn44').style.display  = 'inline-block';
            hideRes(44);
        }

        function doInsert44(url) {
            var nums = parseNums(44);
            if (!nums.length) { alert('Preview first.'); return; }
            if (!confirm('SURE? Insert ' + nums.length + ' record(s) into himmatcards permanently!')) return;
            runAjax(44, url, { _token: CSRF, numbers: nums }, 'inserted');
        }
        /* ── end TAB 44 ── */
        /* ── TAB 45 — UPDATE pcrdpnos CASE WHEN ── */
        function getSelectedCols45() {
            return Array.from(document.getElementById('val45cols').selectedOptions)
                        .map(function(o){ return o.value; });
        }
        function parseRows45() {
            return document.getElementById('input45').value
                .split(/\n/).map(s => s.trim()).filter(s => s.length > 0)
                .map(function(line){ return line.split('|').map(s => s.trim()); });
        }
        function buildUpdSQL45(cols, rows) {
            if (!cols.length || !rows.length) return '';
            var inList = rows.map(r => "'" + escHtml(r[0]) + "'").join(', ');
            var setClauses = cols.map(function(col, ci) {
                var cases = rows.map(function(r){
                    var raw      = r[ci + 1] !== undefined ? r[ci + 1] : '';
                    var rendered = (raw.toLowerCase() === 'null') ? 'NULL' : ("'" + escHtml(raw) + "'");
                    return "    WHEN pwdpinfos_id = '" + escHtml(r[0]) + "' THEN " + rendered;
                }).join('\n');
                return '`' + col + '` = CASE\n' + cases + '\n  ELSE `' + col + '` END';
            }).join(',\n  ');
            return "UPDATE pcrdpnos\nSET\n  " + setClauses +
                "\nWHERE pwdpinfos_id IN (" + inList + ");";
        }
        function doPreviewUpdate45() {
            var cols = getSelectedCols45();
            if (!cols.length) { alert('Select at least one column.'); return; }
            var rows = parseRows45();
            if (!rows.length) { alert('First enter data.'); return; }
            var bad = rows.filter(function(r){ return r.length < cols.length + 1; });
            if (bad.length) {
                alert('Some rows are missing values.\nExpected: pwdpinfos_id + ' + cols.length + ' value(s).\nProblem rows:\n' + bad.map(r => r[0] || '?').join(', '));
                return;
            }
            document.getElementById('count45').textContent      = rows.length;
            document.getElementById('badges45').innerHTML       = rows.map(r =>
                '<span class="cnic-badge">' + escHtml(r[0]) + '</span>').join('');
            document.getElementById('sql45').textContent         = buildUpdSQL45(cols, rows);
            document.getElementById('preview45').style.display   = 'block';
            document.getElementById('execBtn45').style.display   = 'inline-block';
            hideRes(45);
        }
        function doUpdate45(url) {
            var cols = getSelectedCols45();
            var rows = parseRows45();
            if (!cols.length || !rows.length) { alert('Preview first.'); return; }
            if (!confirm('SURE? ' + rows.length + ' record(s) pcrdpnos UPDATE (' + cols.length + ' column(s))!')) return;
            var payload = {
                _token  : CSRF,
                columns : cols,
                rows    : rows.map(function(r){
                    var obj = { _key: r[0] };
                    cols.forEach(function(col, i){
                        var raw = r[i + 1] !== undefined ? r[i + 1] : null;
                        obj[col] = (raw !== null && raw.toLowerCase() === 'null') ? null : raw;
                    });
                    return obj;
                })
            };
            runAjax(45, url, payload, 'updated');
        }
        /* ── end TAB 45 ── */
        /* ── TAB 46 — INSERT fund_transactions ── */
        function parseRows46() {
            return document.getElementById('input46').value
                .split(/\n/).map(s => s.trim()).filter(s => s.length > 0)
                .map(function(line){ return line.split('|').map(s => s.trim()); });
        }

        function buildInsSQL46(rows) {
            if (!rows.length) return '';
            var vals = rows.map(function(r){
                return "('" + escHtml(r[0]) + "', '" + escHtml(r[1]||'') + "', '" + escHtml(r[2]||'') +
                    "', '" + escHtml(r[3]||'') + "', '" + escHtml(r[4]||'') + "', '" + escHtml(r[5]||'') +
                    "', '" + escHtml(r[6]||'') + "')";
            }).join(',\n');
            return "INSERT INTO fund_transactions\n  (pwdpinfos_id, hc_acc_id, transfer_amount, transaction_no, adate, created_at, updated_at)\nVALUES\n" + vals + ";";
        }

        function doPreviewInsert46() {
            var rows = parseRows46();
            if (!rows.length) { alert('First enter rows.'); return; }
            var bad = rows.filter(function(r){ return r.length < 7; });
            if (bad.length) {
                alert('Some rows are missing fields.\nExpected: pwdpinfos_id | hc_acc_id | transfer_amount | transaction_no | adate | created_at | updated_at\nProblem rows:\n' + bad.map(r => r[0] || '?').join(', '));
                return;
            }
            document.getElementById('count46').textContent = rows.length;
            document.getElementById('badges46').innerHTML  = rows.map(r => '<span class="cnic-badge">' + escHtml(r[0]) + '</span>').join('');
            document.getElementById('sql46').textContent       = buildInsSQL46(rows);
            document.getElementById('preview46').style.display = 'block';
            document.getElementById('execBtn46').style.display  = 'inline-block';
            hideRes(46);
        }

        function doInsert46(url) {
            var rows = parseRows46();
            if (!rows.length) { alert('Preview first.'); return; }
            if (!confirm('SURE? Insert ' + rows.length + ' record(s) into fund_transactions permanently!')) return;
            var payload = {
                _token: CSRF,
                rows: rows.map(function(r){
                    return {
                        pwdpinfos_id    : r[0],
                        hc_acc_id       : r[1] || null,
                        transfer_amount : r[2] || null,
                        transaction_no  : r[3] || null,
                        adate           : r[4] || null,
                        created_at      : r[5] || null,
                        updated_at      : r[6] || null,
                    };
                })
            };
            runAjax(46, url, payload, 'inserted');
        }
        /* ── end TAB 46 ── */
        /* ── TAB 47 — INSERT docprofiles ── */
        function parseRows47() {
            return document.getElementById('input47').value
                .split(/\n/).map(s => s.trim()).filter(s => s.length > 0)
                .map(function(line){ return line.split('|').map(s => s.trim()); });
        }
        function buildInsSQL47(rows) {
            if (!rows.length) return '';
            var vals = rows.map(function(r){
                return "('" + escHtml(r[0]) + "', '" + escHtml(r[1]||'') + "', '" + escHtml(r[2]||'') +
                    "', '" + escHtml(r[3]||'') + "', '" + escHtml(r[4]||'') + "', '" + escHtml(r[5]||'') + "')";
            }).join(',\n');
            return "INSERT INTO docprofiles\n  (user_id, aprovince, adistrict, aboard, boardnum, availabledate)\nVALUES\n" + vals + ";";
        }
        function doPreviewInsert47() {
            var rows = parseRows47();
            if (!rows.length) { alert('First enter rows.'); return; }
            var bad = rows.filter(function(r){ return r.length < 4; });
            if (bad.length) {
                alert('Some rows are missing required fields.\nExpected: user_id | aprovince | adistrict | aboard | boardnum | availabledate\nProblem rows:\n' + bad.map(r => r[0] || '?').join(', '));
                return;
            }
            document.getElementById('count47').textContent = rows.length;
            document.getElementById('badges47').innerHTML  = rows.map(r => '<span class="cnic-badge">' + escHtml(r[0]) + '</span>').join('');
            document.getElementById('sql47').textContent       = buildInsSQL47(rows);
            document.getElementById('preview47').style.display = 'block';
            document.getElementById('execBtn47').style.display  = 'inline-block';
            hideRes(47);
        }
        function doInsert47(url) {
            var rows = parseRows47();
            if (!rows.length) { alert('Preview first.'); return; }
            if (!confirm('SURE? Insert ' + rows.length + ' record(s) into docprofiles permanently!')) return;
            var payload = {
                _token: CSRF,
                rows: rows.map(function(r){
                    return {
                        user_id       : r[0],
                        aprovince     : r[1] || null,
                        adistrict     : r[2] || null,
                        aboard        : r[3] || null,
                        boardnum      : r[4] || null,
                        availabledate : r[5] || null,
                    };
                })
            };
            runAjax(47, url, payload, 'inserted');
        }
        /* ── end TAB 47 ── */

        /* ── TAB 48 — INSERT regds ── */
        function parseRows48() {
            return document.getElementById('input48').value
                .split(/\n/).map(s => s.trim()).filter(s => s.length > 0)
                .map(function(line){ return line.split('|').map(s => s.trim()); });
        }
        function buildInsSQL48(rows) {
            if (!rows.length) return '';
            var vals = rows.map(function(r){
                return "('" + escHtml(r[0]) + "', '" + escHtml(r[1]||'') + "', '" + escHtml(r[2]||'') + "')";
            }).join(',\n');
            return "INSERT INTO regds\n  (id, name, regdt_id)\nVALUES\n" + vals + ";";
        }
        function doPreviewInsert48() {
            var rows = parseRows48();
            if (!rows.length) { alert('First enter rows.'); return; }
            var bad = rows.filter(function(r){ return r.length < 3; });
            if (bad.length) {
                alert('Some rows are missing fields.\nExpected: id | name | regdt_id\nProblem rows:\n' + bad.map(r => r[0] || '?').join(', '));
                return;
            }
            document.getElementById('count48').textContent = rows.length;
            document.getElementById('badges48').innerHTML  = rows.map(r => '<span class="cnic-badge">' + escHtml(r[0]) + '</span>').join('');
            document.getElementById('sql48').textContent       = buildInsSQL48(rows);
            document.getElementById('preview48').style.display = 'block';
            document.getElementById('execBtn48').style.display  = 'inline-block';
            hideRes(48);
        }
        function doInsert48(url) {
            var rows = parseRows48();
            if (!rows.length) { alert('Preview first.'); return; }
            if (!confirm('SURE? Insert ' + rows.length + ' record(s) into regds permanently!')) return;
            var payload = {
                _token: CSRF,
                rows: rows.map(function(r){
                    return { id: r[0], name: r[1] || null, regdt_id: r[2] || null };
                })
            };
            runAjax(48, url, payload, 'inserted');
        }
        /* ── end TAB 48 ── */

        /* ── TAB 49 — INSERT regbs ── */
        function parseRows49() {
            return document.getElementById('input49').value
                .split(/\n/).map(s => s.trim()).filter(s => s.length > 0)
                .map(function(line){ return line.split('|').map(s => s.trim()); });
        }
        function buildInsSQL49(rows) {
            if (!rows.length) return '';
            var vals = rows.map(function(r){
                return "('" + escHtml(r[0]) + "', '" + escHtml(r[1]||'') + "', '" + escHtml(r[2]||'') + "')";
            }).join(',\n');
            return "INSERT INTO regbs\n  (id, name, regd_id)\nVALUES\n" + vals + ";";
        }
        function doPreviewInsert49() {
            var rows = parseRows49();
            if (!rows.length) { alert('First enter rows.'); return; }
            var bad = rows.filter(function(r){ return r.length < 3; });
            if (bad.length) {
                alert('Some rows are missing fields.\nExpected: id | name | regd_id\nProblem rows:\n' + bad.map(r => r[0] || '?').join(', '));
                return;
            }
            document.getElementById('count49').textContent = rows.length;
            document.getElementById('badges49').innerHTML  = rows.map(r => '<span class="cnic-badge">' + escHtml(r[0]) + '</span>').join('');
            document.getElementById('sql49').textContent       = buildInsSQL49(rows);
            document.getElementById('preview49').style.display = 'block';
            document.getElementById('execBtn49').style.display  = 'inline-block';
            hideRes(49);
        }
        function doInsert49(url) {
            var rows = parseRows49();
            if (!rows.length) { alert('Preview first.'); return; }
            if (!confirm('SURE? Insert ' + rows.length + ' record(s) into regbs permanently!')) return;
            var payload = {
                _token: CSRF,
                rows: rows.map(function(r){
                    return { id: r[0], name: r[1] || null, regd_id: r[2] || null };
                })
            };
            runAjax(49, url, payload, 'inserted');
        }
        /* ── end TAB 49 ── */
        function filterTabs(query) {
            var q = query.trim().toLowerCase();
            var tabs = document.querySelectorAll('.nav-tabs .nav-link');
            var firstVisible = null;

            tabs.forEach(function(tab) {
                var label = tab.textContent.trim().toLowerCase();
                var li    = tab.parentElement; // <li>

                if (!q || label.includes(q)) {
                    li.style.display = '';
                    if (!firstVisible) firstVisible = tab;
                } else {
                    li.style.display = 'none';
                }
            });

            // Auto-activate first visible tab when filtering
            if (firstVisible && q) {
                firstVisible.click();
            }
        }
        function doPreview(tabId) {
            var nums = parseNums(tabId);
            if (nums.length === 0) { alert('First enter numbers.'); return; }
            document.getElementById('count'  + tabId).textContent = nums.length;
            document.getElementById('badges' + tabId).innerHTML   = nums.map(n => '<span class="cnic-badge">' + escHtml(n) + '</span>').join('');
            document.getElementById('sql'    + tabId).textContent = buildDelSQL(tabId, nums);
            document.getElementById('preview'+ tabId).style.display = 'block';
            document.getElementById('execBtn'+ tabId).style.display = 'inline-block';
            hideRes(tabId);
        }

        function doPreviewUpdate(tabId) {
            var nums = parseNums(tabId);
            if (nums.length === 0) { alert('First Enter pwdpinfos_id.'); return; }
            if (tabId === 5 && !document.getElementById('val5').value.trim())  { alert('Enter transaction_no value.'); return; }
            document.getElementById('count'  + tabId).textContent = nums.length;
            document.getElementById('badges' + tabId).innerHTML   = nums.map(n => '<span class="cnic-badge">' + escHtml(n) + '</span>').join('');
            document.getElementById('sql'    + tabId).textContent = buildUpdSQL(tabId, nums);
            document.getElementById('preview'+ tabId).style.display = 'block';
            document.getElementById('execBtn'+ tabId).style.display = 'inline-block';
            hideRes(tabId);
        }

       function doDelete(tabId, url) {
            var nums = parseNums(tabId);
            if (!confirm('SURE ? ' + nums.length + ' records Delete permanently !')) return;
            var data = { _token: CSRF, numbers: nums };
            if (tabId === 1) {
                data.filter_regn   = document.getElementById('filter1_regn').checked   ? 1 : 0;
                data.filter_regnum = document.getElementById('filter1_regnum').checked  ? 1 : 0;
                data.filter_role   = document.getElementById('filter1_role').checked    ? 1 : 0;
            }
            runAjax(tabId, url, data, 'deleted');
        }

        function doUpdate(tabId, url) {
            var nums = parseNums(tabId);
            var data = { _token: CSRF, numbers: nums };
            if (tabId === 5) { data.transaction_no = document.getElementById('val5').value.trim(); }
            if (!confirm('SURE ? ' + nums.length + ' record(s) UPDATE .')) return;
            runAjax(tabId, url, data, 'updated');
        }

        /* ═══════════════════════════════════════════════════════════════════
   BULK MODE ENGINE  — drop-in replacement for runAjax
   Supports: numbers[], rows[], raw INSERT rows (parsedRowsN vars)
   ═══════════════════════════════════════════════════════════════════ */

var BULK_STATE = {
    active   : false,   // bulk mode on/off
    batchSize: 5000,     // current chunk size
    paused   : false,
    cancelled: false,
    running  : false,
};

/* ── Toolbar HTML (injected once) ── */
function initBulkToolbar() {
    if (document.getElementById('bulkToolbar')) return;
    var html = `
    <div id="bulkToolbar" style="
        position: fixed; bottom: 24px; right: 24px; z-index: 9999;
        background: #1a3a5c; border-radius: 14px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.35);
        padding: 14px 18px; min-width: 280px;
        font-family: 'Segoe UI', sans-serif; font-size: 13px; color: white;
        transition: all 0.25s;
    ">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:10px;">
            <span style="font-weight:700; font-size:14px; letter-spacing:0.3px;">⚡ Bulk Mode</span>
            <label style="display:flex; align-items:center; gap:7px; cursor:pointer; margin:0;">
                <span style="font-size:11px; opacity:0.75;">OFF</span>
                <div class="bulk-toggle-wrap" onclick="toggleBulkMode()">
                    <div id="bulkToggleKnob"></div>
                </div>
                <span style="font-size:11px; opacity:0.75;">ON</span>
            </label>
        </div>
        <div id="bulkControls" style="display:none;">
            <div style="display:flex; align-items:center; gap:8px; margin-bottom:10px;">
                <span style="opacity:0.8; white-space:nowrap;">Batch size:</span>
                <select id="bulkBatchSize" onchange="BULK_STATE.batchSize=parseInt(this.value)"
                    style="flex:1; padding:4px 8px; border-radius:6px; border:none; background:rgba(255,255,255,0.15); color:white; font-size:12px;">
                    <option value="100">100</option>
                    <option value="200">200</option>
                    <option value="500" selected>500</option>
                    <option value="1000">1000</option>
                    <option value="2000">2000</option>
                    <option value="5000">5000</option>
                </select>
                <label style="display:flex; align-items:center; gap:5px; cursor:pointer; white-space:nowrap; margin:0;">
                    <input type="checkbox" id="bulkStopOnError" style="margin:0;"/>
                    <span style="font-size:11px; opacity:0.8;">Stop on error</span>
                </label>
            </div>
            <div id="bulkProgressWrap" style="display:none;">
                <div style="display:flex; justify-content:space-between; margin-bottom:4px;">
                    <span id="bulkProgressLabel" style="font-size:11px; opacity:0.85;">Ready</span>
                    <span id="bulkProgressPct"   style="font-size:11px; font-weight:700;">0%</span>
                </div>
                <div style="background:rgba(255,255,255,0.2); border-radius:6px; height:8px; overflow:hidden; margin-bottom:8px;">
                    <div id="bulkProgressBar" style="height:100%; width:0%; background:linear-gradient(90deg,#28a745,#20c997); border-radius:6px; transition:width 0.3s;"></div>
                </div>
                <div style="display:flex; gap:6px; margin-bottom:8px;">
                    <button id="bulkPauseBtn"  onclick="bulkPause()"  class="bulk-ctrl-btn" style="background:#f39c12;">⏸ Pause</button>
                    <button id="bulkResumeBtn" onclick="bulkResume()" class="bulk-ctrl-btn" style="background:#27ae60; display:none;">▶ Resume</button>
                    <button id="bulkCancelBtn" onclick="bulkCancel()" class="bulk-ctrl-btn" style="background:#c0392b;">✕ Cancel</button>
                </div>
                <div id="bulkLog" style="
                    background:rgba(0,0,0,0.35); border-radius:6px; padding:8px;
                    max-height:120px; overflow-y:auto; font-family:'Courier New',monospace;
                    font-size:10px; line-height:1.6; color:#dcdcdc;
                "></div>
            </div>
            <div id="bulkSummary" style="display:none; margin-top:8px; padding:8px; background:rgba(255,255,255,0.1); border-radius:6px; font-size:11px;"></div>
        </div>
    </div>
    <style>
        .bulk-toggle-wrap {
            width:40px; height:20px; background:rgba(255,255,255,0.25);
            border-radius:10px; position:relative; cursor:pointer; transition:background 0.25s;
        }
        .bulk-toggle-wrap.on { background:#28a745; }
        #bulkToggleKnob {
            position:absolute; top:2px; left:2px; width:16px; height:16px;
            background:white; border-radius:50%; transition:left 0.25s;
        }
        .bulk-toggle-wrap.on #bulkToggleKnob { left:22px; }
        .bulk-ctrl-btn {
            flex:1; padding:4px 0; border:none; border-radius:6px;
            color:white; font-size:11px; font-weight:700; cursor:pointer;
        }
        .bulk-ctrl-btn:hover { opacity:0.85; }
        #bulkLog::-webkit-scrollbar { width:4px; }
        #bulkLog::-webkit-scrollbar-thumb { background:rgba(255,255,255,0.3); border-radius:2px; }
    </style>`;
    document.body.insertAdjacentHTML('beforeend', html);
}

function toggleBulkMode() {
    if (BULK_STATE.running) { alert('Bulk operation running — cancel first.'); return; }
    BULK_STATE.active = !BULK_STATE.active;
    var wrap = document.querySelector('.bulk-toggle-wrap');
    if (wrap) wrap.classList.toggle('on', BULK_STATE.active);
    document.getElementById('bulkControls').style.display = BULK_STATE.active ? 'block' : 'none';
    document.getElementById('bulkProgressWrap').style.display = 'none';
    document.getElementById('bulkSummary').style.display = 'none';
}

function bulkPause()  { BULK_STATE.paused = true;  document.getElementById('bulkPauseBtn').style.display='none';  document.getElementById('bulkResumeBtn').style.display='inline-block'; bulkLog('⏸ Paused — click Resume to continue.'); }
function bulkResume() { BULK_STATE.paused = false; document.getElementById('bulkPauseBtn').style.display='inline-block'; document.getElementById('bulkResumeBtn').style.display='none'; }
function bulkCancel() { BULK_STATE.cancelled = true; BULK_STATE.paused = false; bulkLog('✕ Cancel requested...'); }

function bulkLog(msg) {
    var el = document.getElementById('bulkLog');
    if (!el) return;
    var line = document.createElement('div');
    line.textContent = '[' + new Date().toLocaleTimeString() + '] ' + msg;
    el.appendChild(line);
    el.scrollTop = el.scrollHeight;
}

function bulkSetProgress(done, total, affected) {
    var pct = total > 0 ? Math.round(done / total * 100) : 0;
    document.getElementById('bulkProgressBar').style.width  = pct + '%';
    document.getElementById('bulkProgressPct').textContent  = pct + '%';
    document.getElementById('bulkProgressLabel').textContent =
        'Processed: ' + done + ' / ' + total + ' — Affected: ' + affected;
}

/* ── Core: chunk an array ── */
function chunkArray(arr, size) {
    var chunks = [];
    for (var i = 0; i < arr.length; i += size) chunks.push(arr.slice(i, i + size));
    return chunks;
}

/* ── Main bulk runner ──
   payload builder: function(chunk) → plain object to POST
   countKey: 'deleted' | 'updated' | 'inserted'
   total: total item count (for progress bar)
   onComplete(tabId, totalAffected) callback
*/
function runBulkAjax(tabId, url, payloadBuilder, chunks, countKey, onComplete) {
    BULK_STATE.running   = true;
    BULK_STATE.paused    = false;
    BULK_STATE.cancelled = false;

    var btn    = document.getElementById('execBtn' + tabId);
    var origHtml = btn ? btn.innerHTML : '';
    if (btn) { btn.disabled = true; btn.innerHTML = '⚡ Running bulk...'; }

    var total    = chunks.reduce(function(s, c) { return s + c.length; }, 0);
    var done     = 0;
    var affected = 0;
    var errors   = 0;
    var batchNum = 0;

    document.getElementById('bulkProgressWrap').style.display = 'block';
    document.getElementById('bulkSummary').style.display = 'none';
    document.getElementById('bulkLog').innerHTML = '';
    document.getElementById('bulkPauseBtn').style.display  = 'inline-block';
    document.getElementById('bulkResumeBtn').style.display = 'none';
    bulkSetProgress(0, total, 0);
    bulkLog('▶ Starting: ' + chunks.length + ' batches × up to ' + chunks[0].length + ' items each (' + total + ' total)');

    function processNext(idx) {
        if (idx >= chunks.length) {
            finish();
            return;
        }
        if (BULK_STATE.cancelled) {
            bulkLog('✕ Cancelled after batch ' + idx + '/' + chunks.length);
            finish();
            return;
        }
        if (BULK_STATE.paused) {
            setTimeout(function() { processNext(idx); }, 300);
            return;
        }

        var chunk   = chunks[idx];
        var payload = payloadBuilder(chunk);
        payload._token = CSRF;
        batchNum++;

        $.ajax({
            url        : url,
            method     : 'POST',
            timeout    : 120000,
            contentType: 'application/json',
            headers    : { 'X-CSRF-TOKEN': CSRF },
            data       : JSON.stringify(payload),
            success: function(res) {
                var cnt    = res[countKey] ?? 0;
                done      += chunk.length;
                affected  += cnt;
                bulkSetProgress(done, total, affected);
                bulkLog('✔ Batch ' + batchNum + '/' + chunks.length + ' — items: ' + chunk.length + ' — affected: ' + cnt);
                setTimeout(function() { processNext(idx + 1); }, 150);
            },
            error: function(xhr) {
                errors++;
                var msg = xhr.responseJSON ? (xhr.responseJSON.message || 'Server error') : 'Timeout / server error';
                bulkLog('✘ Batch ' + batchNum + '/' + chunks.length + ' FAILED: ' + msg);
                done += chunk.length;
                bulkSetProgress(done, total, affected);
                if (document.getElementById('bulkStopOnError').checked) {
                    bulkLog('⛔ Stop-on-error enabled — halting.');
                    finish();
                    return;
                }
                setTimeout(function() { processNext(idx + 1); }, 150);
            }
        });
    }

    function finish() {
        BULK_STATE.running = false;
        if (btn) { btn.disabled = false; btn.innerHTML = origHtml; }
        document.getElementById('bulkPauseBtn').style.display  = 'none';
        document.getElementById('bulkResumeBtn').style.display = 'none';

        var summary = document.getElementById('bulkSummary');
        var icon    = errors === 0 ? '✅' : (errors < chunks.length ? '⚠️' : '❌');
        summary.innerHTML =
            icon + ' <strong>Done.</strong> ' +
            'Total affected: <strong>' + affected + '</strong> | ' +
            'Batches: ' + chunks.length + ' | ' +
            'Errors: <span style="color:' + (errors ? '#ff6b6b' : '#69db7c') + '">' + errors + '</span>';
        summary.style.display = 'block';

        if (onComplete) onComplete(tabId, affected);

        showRes(tabId, errors === 0,
            icon + ' Bulk complete — ' + affected + ' row(s) affected across ' + chunks.length + ' batch(es). Errors: ' + errors
        );
    }

    processNext(0);
}

/* ═══════════════════════════════════════════════════════════════════
   ENHANCED runAjax — auto-routes to bulk if BULK_STATE.active
   Drop-in replacement for the original runAjax()
   ═══════════════════════════════════════════════════════════════════ */
function runAjax(tabId, url, data, countKey) {
    if (!BULK_STATE.active) {
        runAjaxSingle(tabId, url, data, countKey);
        return;
    }

    hideRes(tabId);
    var batchSize = BULK_STATE.batchSize;

    var sourceArray = null;
    var arrayKey    = null;

    if (Array.isArray(data.numbers) && data.numbers.length > 0) {
        sourceArray = data.numbers;
        arrayKey    = 'numbers';
    } else if (Array.isArray(data.rows) && data.rows.length > 0) {
        sourceArray = data.rows;
        arrayKey    = 'rows';
    } else {
        runAjaxSingle(tabId, url, data, countKey);
        return;
    }

    /* Skip confirm if already chunking needed */
    var chunks = chunkArray(sourceArray, batchSize);

    if (chunks.length === 1) {
        /* Only one chunk — no need for bulk */
        runAjaxSingle(tabId, url, data, countKey);
        return;
    }

    if (!confirm('Bulk mode: ' + sourceArray.length + ' items in ' + chunks.length + ' batches of ' + batchSize + '. Continue?')) return;

    var staticData = {};
    Object.keys(data).forEach(function(k) {
        if (k !== arrayKey) staticData[k] = data[k];
    });

    runBulkAjax(tabId, url,
        function(chunk) {
            var p = Object.assign({}, staticData);
            p[arrayKey] = chunk;
            return p;
        },
        chunks, countKey, null
    );
}

/* ── Internal single-shot (used as fallback) ── */
function runAjaxSingle(tabId, url, data, countKey) {
    var btn  = document.getElementById('execBtn' + tabId);
    var orig = btn ? btn.innerHTML : '';
    if (btn) { btn.disabled = true; btn.innerHTML = '⏳ Processing...'; }
    $.ajax({
        url        : url,
        method     : 'POST',
        timeout    : 120000,
        contentType: 'application/json',
        headers    : { 'X-CSRF-TOKEN': CSRF },  
        data       : JSON.stringify(data),
        success: function(res) {
            showRes(tabId, true, '✔ Success! Rows affected: <strong>' + (res[countKey] ?? '0') + '</strong>. ' + (res.message || ''));
            if (btn) { btn.disabled = false; btn.innerHTML = orig; }
        },
        error: function(xhr) {
            var msg = xhr.responseJSON ? (xhr.responseJSON.message || 'Server error.') : 'Timeout / server error.';
            showRes(tabId, false, '✘ Error: ' + msg);
            if (btn) { btn.disabled = false; btn.innerHTML = orig; }
        }
    });
}

/* Init on DOM ready */
document.addEventListener('DOMContentLoaded', function () {
    /* ── Bulk toolbar ── */
    initBulkToolbar();

    /* ── Tab switching ── */
    var tabs  = document.querySelectorAll('.nav-tabs .nav-link');
    var panes = document.querySelectorAll('.tab-pane');
    tabs.forEach(function (tab) {
        tab.addEventListener('click', function (event) {
            event.preventDefault();
            var target = this.getAttribute('href');
            if (!target) return;
            var pane = document.querySelector(target);
            if (!pane) return;
            tabs.forEach(function (link) { link.classList.remove('active'); });
            panes.forEach(function (content) { content.classList.remove('show', 'active'); });
            this.classList.add('active');
            pane.classList.add('show', 'active');
        });
    });
});
        function showRes(t, ok, html) {
            var s = document.getElementById('res'+t+'s'), e = document.getElementById('res'+t+'e');
            if (ok) { s.innerHTML=html; s.style.display='block'; e.style.display='none'; }
            else    { e.innerHTML=html; e.style.display='block'; s.style.display='none'; }
        }
        function hideRes(t) {
            document.getElementById('res'+t+'s').style.display='none';
            document.getElementById('res'+t+'e').style.display='none';
        }
        function escHtml(s) { return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }
    </script>

    @endsection

</x-app-layout>