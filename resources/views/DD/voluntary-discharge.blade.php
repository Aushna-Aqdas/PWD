@extends('frontside.layouts.app_no_sidebar')

@section('style')
<link href="https://cdnjs.cloudflare.com/ajax/libs/devextreme/21.1.4/css/dx.light.css" rel="stylesheet">
@endsection

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="container-fluid py-4 px-3">
    <div class="card shadow-sm border-0" style="border-radius:12px; overflow:hidden;">
        <div class="card-header py-3" id="navbar-match-header"
             style="background:linear-gradient(135deg,#6366f1,#4f46e5); color:#fff !important;">
            <div class="d-flex justify-content-between align-items-center">
                <a href="{{ route('dd.antiBeggars.dashboard') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left me-1"></i>Back
                </a>
                <div class="text-center">
                    <h4 class="mb-0" style="color:#fff !important;">Discharge Approval Requests</h4>
                    <small style="color:rgba(255,255,255,0.85);">Pending discharge requests awaiting your decision</small>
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

<div class="modal fade" id="rejectDischargeModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius:12px; overflow:hidden;">
            <div class="modal-header" style="background:linear-gradient(135deg,#ef4444,#dc2626);">
                <h5 class="modal-title text-white fw-bold">Reject Discharge Request</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" id="rejectDischargeId">
                <div class="mb-3">
                    <label class="form-label fw-bold">Reason for Rejection <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="rejectDischargeRemarks" rows="4" placeholder="Enter reason..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" onclick="submitDischargeReject()">Confirm Reject</button>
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
        width: '100%', columnAutoWidth: false,
        scrolling: { mode:'standard', showScrollbar:'always', useNative:true },
        paging: { pageSize:15, enabled:true },
        pager: { visible:true, showPageSizeSelector:true, allowedPageSizes:[15,25,50], showInfo:true, showNavigationButtons:true, displayMode:'full' },
        searchPanel: { visible:true, placeholder:'Search requests...' },
        rowAlternationEnabled: true, showBorders: true,
        noDataText: 'No pending discharge requests found.',
        columns: [
            { caption:'#', alignment:'center', width:50,
              cellTemplate: function(c,o){ $('<div>').text((dataGrid.pageIndex()*dataGrid.pageSize())+o.rowIndex+1).appendTo(c); }
            },
            { dataField:'full_name',      caption:'Full Name',      alignment:'center', width:140 },
            { dataField:'cnic',           caption:'CNIC',           alignment:'center', width:130 },
            { dataField:'rehab_center',   caption:'Rehab Center',   alignment:'center', width:150 },
            { dataField:'admitted_at',    caption:'Admitted On',    alignment:'center', width:130, dataType:'datetime' },
            { dataField:'requested_at',   caption:'Request Date',   alignment:'center', width:130, dataType:'datetime' },
            { dataField:'discharge_type', caption:'Discharge Type', alignment:'center', width:130 },
            { dataField:'is_repeat', caption:'First/Repeat', alignment:'center', width:100,
              cellTemplate: function(c,o){
                  const val=o.value?'Repeat':'First-time';
                  const bg=o.value?'#fee2e2':'#d1fae5';
                  const clr=o.value?'#b91c1c':'#065f46';
                  $('<span>').text(val).css({background:bg,color:clr,padding:'3px 10px',borderRadius:'20px',fontSize:'0.75rem',fontWeight:'600'}).appendTo(c);
              }
            },
            { caption:'Actions', alignment:'center', width:180,
              cellTemplate: function(c,o){
                  const wrap=$('<div>').css({display:'flex',gap:'6px',justifyContent:'center'});
                  $('<button>').text('Approve').css({background:'linear-gradient(135deg,#10b981,#059669)',color:'#fff',border:'none',borderRadius:'6px',padding:'5px 12px',fontSize:'0.75rem',fontWeight:'600',cursor:'pointer'})
                      .on('click',function(){ approveDischarge(o.data.id,this); }).appendTo(wrap);
                  $('<button>').text('Reject').css({background:'linear-gradient(135deg,#ef4444,#dc2626)',color:'#fff',border:'none',borderRadius:'6px',padding:'5px 12px',fontSize:'0.75rem',fontWeight:'600',cursor:'pointer'})
                      .on('click',function(){ openRejectDischargeModal(o.data.id); }).appendTo(wrap);
                  wrap.appendTo(c);
              }
            },
        ],
        onContentReady: function(e){
            $(e.element).find('.dx-datagrid-headers .dx-header-row').css({background:'linear-gradient(135deg,#6366f1,#4f46e5)',color:'white'});
            $(e.element).find('.dx-row-alt').css('background-color','#f5f3ff');
        }
    }).dxDataGrid('instance');
});

function approveDischarge(id, btn) {
    if (!confirm('Are you sure you want to approve this discharge?')) return;
    $(btn).prop('disabled',true).text('Approving...');
    $.ajax({
        url: '/dd/voluntary/' + id + '/approve-discharge',
        type: 'POST',
        data: { _token: $('meta[name="csrf-token"]').attr('content') },
    }).done(function(res){
        if(res.success){ window.location.reload(); }
        else{ alert(res.message||'Failed.'); $(btn).prop('disabled',false).text('Approve'); }
    }).fail(function(){
        alert('Connection error.'); $(btn).prop('disabled',false).text('Approve');
    });
}

function openRejectDischargeModal(id) {
    document.getElementById('rejectDischargeId').value = id;
    document.getElementById('rejectDischargeRemarks').value = '';
    $('#rejectDischargeModal').modal('show');
}

function submitDischargeReject() {
    const id      = document.getElementById('rejectDischargeId').value;
    const remarks = document.getElementById('rejectDischargeRemarks').value.trim();
    if (!remarks) { alert('Please enter a reason for rejection.'); return; }
    $.ajax({
        url: '/dd/voluntary/' + id + '/reject-discharge',
        type: 'POST',
        data: { _token: $('meta[name="csrf-token"]').attr('content'), remarks: remarks },
    }).done(function(res){
        if(res.success){ $('#rejectDischargeModal').modal('hide'); window.location.reload(); }
        else{ alert(res.message||'Failed.'); }
    }).fail(function(){
        alert('Connection error.');
    });
}
</script>
@endsection
