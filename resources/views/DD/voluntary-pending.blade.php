@extends('frontside.layouts.app_no_sidebar')

@section('style')
<link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet">
@endsection

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="container py-4">
    <div class="card shadow-sm border-0" style="border-radius:12px; overflow:hidden; max-width:1000px; margin:0 auto;">
        <div class="card-header py-3" id="navbar-match-header"
             style="background:linear-gradient(135deg,#0e3e66,#1a5a96); color:#fff !important;">
            <div class="d-flex justify-content-between align-items-center">
                <a href="{{ route('dd.antiBeggars.dashboard') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left me-1"></i>Back
                </a>
                <div class="text-center">
                    <h4 class="mb-0" style="color:#fff !important;">Pending Voluntary Cases</h4>
                    <small style="color:rgba(255,255,255,0.85);">Cases awaiting your approval or rejection</small>
                </div>
                <div style="width:80px;"></div>
            </div>
        </div>
        <div class="card-body p-3 bg-white">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif
            <div id="dataGridContainer" style="width:100%;"></div>
        </div>
    </div>
</div>

{{-- Reject Modal --}}
<div class="modal fade" id="rejectModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius:12px; overflow:hidden;">
            <div class="modal-header" style="background:linear-gradient(135deg,#ef4444,#dc2626);">
                <h5 class="modal-title text-white fw-bold">Reject Case</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" id="rejectCaseId">
                <div class="mb-3">
                    <label class="form-label fw-bold">Reason for Rejection <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="rejectRemarks" rows="4" placeholder="Enter reason for rejection..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmRejectBtn" onclick="submitReject()">Confirm Reject</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
$(document).ready(function () {
    const casesData = @json($cases ?? [], JSON_NUMERIC_CHECK);

    const dataGrid = $('#dataGridContainer').dxDataGrid({
        dataSource: casesData,
        columnAutoWidth: false,
        scrolling: { mode:'standard', showScrollbar:'always', useNative:true },
        paging: { pageSize:15, enabled:true },
        pager: { visible:true, showPageSizeSelector:true, allowedPageSizes:[15,25,50], showInfo:true, showNavigationButtons:true, displayMode:'full' },
        searchPanel: { visible:true, placeholder:'Search cases...' },
        rowAlternationEnabled: true, showBorders: true,
        noDataText: 'No pending voluntary cases found.',
        columns: [
            { caption:'#', alignment:'center', width:45,
              cellTemplate: function(c,o){ $('<div>').text((dataGrid.pageIndex()*dataGrid.pageSize())+o.rowIndex+1).appendTo(c); }
            },
            { dataField:'full_name',   caption:'Full Name',    alignment:'center', width:160 },
            { dataField:'gender',      caption:'Gender',       alignment:'center', width:80  },
            { dataField:'captured_at', caption:'Captured At',  alignment:'center', width:130, dataType:'datetime' },
            { dataField:'visit_number', caption:'First/Repeat', alignment:'center', width:110,
              cellTemplate: function(c,o){
                  const val=(o.value&&o.value>1)?'Repeat':'First-time';
                  const bg=(o.value&&o.value>1)?'#fee2e2':'#dbeafe';
                  const clr=(o.value&&o.value>1)?'#b91c1c':'#1e40af';
                  $('<span>').text(val).css({background:bg,color:clr,padding:'3px 8px',borderRadius:'20px',fontSize:'0.72rem',fontWeight:'600'}).appendTo(c);
              }
            },
            { caption:'Actions', alignment:'center', width:180,
              cellTemplate: function(c,o){
                  const wrap=$('<div>').css({display:'flex',gap:'6px',justifyContent:'center'});
                  $('<button>').text('Approve')
                      .css({background:'linear-gradient(135deg,#0e3e66,#1a5a96)',color:'#fff',border:'none',borderRadius:'6px',padding:'4px 10px',fontSize:'0.72rem',fontWeight:'600',cursor:'pointer'})
                      .on('click',function(){ approveCase(o.data.id,this); }).appendTo(wrap);
                  $('<button>').text('Reject')
                      .css({background:'linear-gradient(135deg,#ef4444,#dc2626)',color:'#fff',border:'none',borderRadius:'6px',padding:'4px 10px',fontSize:'0.72rem',fontWeight:'600',cursor:'pointer'})
                      .on('click',function(){ openRejectModal(o.data.id); }).appendTo(wrap);
                  wrap.appendTo(c);
              }
            },
        ],
        onContentReady: function(e){
            $(e.element).find('.dx-datagrid-headers .dx-header-row').css({background:'linear-gradient(135deg,#0e3e66,#1a5a96)',color:'white'});
            $(e.element).find('.dx-row-alt').css('background-color','#f0f4f8');
        }
    }).dxDataGrid('instance');
});

function approveCase(id, btn) {
    if (!confirm('Are you sure you want to approve this case?')) return;
    $(btn).prop('disabled',true).text('Approving...');
    $.ajax({
        url: '/dd/voluntary/' + id + '/approve',
        type: 'POST',
        data: { _token: $('meta[name="csrf-token"]').attr('content') },
    }).done(function(res){
        if(res.success){ window.location.reload(); }
        else{ alert(res.message||'Failed.'); $(btn).prop('disabled',false).text('Approve'); }
    }).fail(function(){
        alert('Connection error.'); $(btn).prop('disabled',false).text('Approve');
    });
}

function openRejectModal(id) {
    document.getElementById('rejectCaseId').value = id;
    document.getElementById('rejectRemarks').value = '';
    $('#rejectModal').modal('show');
}

function submitReject() {
    const id      = document.getElementById('rejectCaseId').value;
    const remarks = document.getElementById('rejectRemarks').value.trim();
    if (!remarks) { alert('Please enter a reason for rejection.'); return; }
    const btn = document.getElementById('confirmRejectBtn');
    $(btn).prop('disabled',true).text('Rejecting...');
    $.ajax({
        url: '/dd/voluntary/' + id + '/reject',
        type: 'POST',
        data: { _token: $('meta[name="csrf-token"]').attr('content'), remarks: remarks },
    }).done(function(res){
        if(res.success){ $('#rejectModal').modal('hide'); window.location.reload(); }
        else{ alert(res.message||'Failed.'); $(btn).prop('disabled',false).text('Confirm Reject'); }
    }).fail(function(){
        alert('Connection error.'); $(btn).prop('disabled',false).text('Confirm Reject');
    });
}
</script>
@endsection
