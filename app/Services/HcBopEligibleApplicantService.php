<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class HcBopEligibleApplicantService
{
    public function getEligibleApplicants()
    {
        $applicants = DB::table('pwdpinfos')
            ->leftJoin(
                'assessmentreports',
                'assessmentreports.pwdpinfos_id',
                '=',
                'pwdpinfos.id'
            )
            ->leftJoin(
                'mboards',
                'mboards.id',
                '=',
                'assessmentreports.aboard'
            )
            ->leftJoin(
    'bdistricts',
    'bdistricts.id',
    '=',
    'pwdpinfos.district'
)
            ->select(
                'pwdpinfos.id as pwdpinfos_id',
                'pwdpinfos.firstname',
                'pwdpinfos.lastname',
                'pwdpinfos.father_spouse_name',
                'pwdpinfos.cnic',
                'pwdpinfos.phone',
               'bdistricts.name as district',
                'mboards.name as board',
                'pwdpinfos.pmtscore',
                'assessmentreports.fittowork'
            )
            ->where('assessmentreports.fittowork', 'no')
            ->whereNotNull('regn')
            ->where('regdep', 'like', 'd%')
            ->where('pwdpinfos.pmtscore', '<=', 45)
            ->where('pwdpinfos.pmtscore', 'not like', 'cnic%')

            ->whereNotIn(
                'pwdpinfos.id',
                DB::table('himmatcards')
                    ->select('pwdpinfos_id')
            )

            ->whereIn(
                'pwdpinfos.cnic',
                DB::table('pwdconcessioncnic')
                    ->select('cnic')
                    ->where('zakat', '2')
                    ->where('pespa', '2')
                    ->where('bisp', '1')
                    ->where('job', '1')
            )

            ->whereNotIn(
                'pwdpinfos.cnic',
                DB::table('pwdconcessions')
                    ->select('cnic')
                    ->whereIn('servicename', [
                        'Ham Qadam',
                        'Zakat',
                        'Job',
                        'kafalat programe'
                    ])
            )
            ->orderBy('pwdpinfos.id', 'asc')
            ->get();

        return $applicants;
    }
}