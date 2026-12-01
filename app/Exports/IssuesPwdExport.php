<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Support\Facades\DB;

class IssuesPwdExport implements FromView
{
    public function view(): View
    {
        $issuesPwdSheet = DB::table('hc_accounts')
        ->leftJoin('hcbop_bvsissues', 'hcbop_bvsissues.id', '=', 'hc_accounts.bvs_status')
        ->leftJoin('account_transactions', 'account_transactions.hc_account_id', '=', 'hc_accounts.id')
        ->select(
            'hc_accounts.district as district',
            'hc_accounts.tehsil as tehsil',
            'hc_accounts.name as name',
            'hc_accounts.cnic as cnic',
            'hc_accounts.phone as phone',
            'hc_accounts.beneficiary_status as status',
            'hcbop_bvsissues.name as issue'
        )
        ->where('hc_accounts.bvs_status', '!=', '4')
        ->where('hc_accounts.card_no', 'no')
        ->where('hc_accounts.bvs', 'no')
        ->whereNotIn('hc_accounts.id', function($query) {
            $query->select('hc_account_id')
                  ->from('account_transactions')
                  ->where('transactiontype', 'debit');
        })
        ->get();
    

        return view('exports.issuesPwdSheet', ['data' => $issuesPwdSheet]);
    }
}
