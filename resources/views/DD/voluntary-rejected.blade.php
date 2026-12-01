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
                    <h4 class="mb-0" style="color:#fff !important;">Rejected Voluntary Cases</h4>
                    <small style="color:rgba(255,255,255,0.85);">Cases returned to manager with remarks</small>
                </div>
                <div style="width:80px;"></div>
            </div>
        </div>
        <div class="card-body p-3 bg-white">
            <div id="dataGridContainer" style="width:100%;"></div>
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
        noDataText: 'No rejected cases found.',
        columns: [
            { caption:'#', alignment:'center', width:45,
              cellTemplate: function(c,o){ $('<div>').text((dataGrid.pageIndex()*dataGrid.pageSize())+o.rowIndex+1).appendTo(c); }
            },
            { dataField:'full_name',     caption:'Full Name',       alignment:'center', width:150 },
            { dataField:'captured_at',   caption:'Captured At',     alignment:'center', width:130, dataType:'datetime' },
            { dataField:'dd_decided_at', caption:'Rejected On',     alignment:'center', width:130, dataType:'datetime' },
            { dataField:'dd_remarks',    caption:'Rejection Reason', alignment:'center', width:220,
              cellTemplate: function(c,o){ $('<div>').text(o.value||'—').css({whiteSpace:'normal',lineHeight:'1.4',fontSize:'0.82rem'}).appendTo(c); }
            },
            { dataField:'visit_number',  caption:'First/Repeat',   alignment:'center', width:110,
              cellTemplate: function(c,o){
                  const val=(o.value&&o.value>1)?'Repeat':'First-time';
                  const bg=(o.value&&o.value>1)?'#fee2e2':'#dbeafe';
                  const clr=(o.value&&o.value>1)?'#b91c1c':'#1e40af';
                  $('<span>').text(val).css({background:bg,color:clr,padding:'3px 8px',borderRadius:'20px',fontSize:'0.72rem',fontWeight:'600'}).appendTo(c);
              }
            },
        ],
        onContentReady: function(e){
            $(e.element).find('.dx-datagrid-headers .dx-header-row').css({background:'linear-gradient(135deg,#0e3e66,#1a5a96)',color:'white'});
            $(e.element).find('.dx-row-alt').css('background-color','#f0f4f8');
        }
    }).dxDataGrid('instance');
});
</script>
@endsection
