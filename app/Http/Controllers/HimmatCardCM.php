<?php

namespace App\Http\Controllers\HC;

use App\Http\Controllers\Controller;
use App\Models\Biometric;
use App\Models\BTehsil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Guardian;
use App\Models\Mso_type;
use App\Models\Causeofd;

use App\Models\Tehsil;
use Illuminate\Support\Facades\Storage;
use App\Models\HimmatVerifications;
use App\Models\Type;
use App\Models\Cause;
use App\Models\HcAccounts;
use App\Models\HcDraftinfos;
use App\Models\HcProthesis;
use App\Models\HimmatVerification;
use App\Models\Prothesis;
use App\Models\Pwdpinfo;
use App\Models\Typeofd;
use Faker\Core\Number;
use Illuminate\Support\Facades\DB;

class HimmatCardCM extends Controller
{
    public function HimmatCardStats(Request $request){
        $shortlistedPWDS    = DB::select("SELECT COUNT(DISTINCT himmatcards.pwdpinfos_id) as shortListedPwds_HC 
                                            from himmatcards 
                                            left join hc_verifier on hc_verifier.pwdpinfos_id = himmatcards.pwdpinfos_id
                                            WHERE himmatcards.soft_del IS NULL");
        $verifiedPWDs       = DB::select("SELECT COUNT(DISTINCT hc_verifier.pwdpinfos_id) AS verifiedPwds_HC 
                                            from himmatcards 
                                            left join hc_verifier on hc_verifier.pwdpinfos_id = himmatcards.pwdpinfos_id
                                            WHERE himmatcards.soft_del IS NULL AND  verification_status = 'Verified'");
        $BOPAccounts        = DB::select("SELECT  COUNT(hc_accounts.id) AS bopAccountsOpening_HC
                                             FROM pwd.hc_accounts 
                                             where account_no is not null 
                                             and pwdpinfos_id in (select pwdpinfos_id from fund_transactions) 
                                            ");
             $CardRe        = DB::select("SELECT  COUNT(hc_accounts.id) AS bopcardreceived_HC
                                             FROM pwd.hc_accounts 
                                             where bvs = 'yes'
                                             and pwdpinfos_id in (select pwdpinfos_id from hcboptrans_responses) 
                                            ");
               $CardRep        = DB::select("SELECT  COUNT(hc_accounts.id) AS bopcardreceived_HC
                                             FROM pwd.hc_accounts 
                                             where cardstatus is null and bvs = 'yes'
                                             and pwdpinfos_id in (select pwdpinfos_id from hcboptrans_responses) 
                                            ");
        $transactions       = DB::select("SELECT COUNT(DISTINCT pwdpinfos_id) AS bopCardDistribution_HC 
                                            FROM hcbop_stats 
                                                where topup = 1");
        $genderCounts = DB::select("SELECT pwdpinfos.gender,COUNT(*) AS gender_count 
                                            from himmatcards 
                                            left join hc_verifier on hc_verifier.pwdpinfos_id = himmatcards.pwdpinfos_id
                                            INNER JOIN pwdpinfos ON hc_verifier.pwdpinfos_id = pwdpinfos.id
                                            WHERE himmatcards.soft_del IS NULL
                                            AND hc_verifier.verification_status = 'Verified'    
                                    GROUP BY pwdpinfos.gender");

        $benefitted         = DB::table('hc_verifier')
                                    ->leftJoin('hcbop_stats', 'hcbop_stats.pwdpinfos_id', '=', 'hc_verifier.pwdpinfos_id')
                                    ->where('hc_verifier.verification_status', 'Verified')
                                    ->where('hcbop_stats.topup', 1)
                                    ->distinct('hc_verifier.pwdpinfos_id')
                                    ->count();

        $notBenefitted      = DB::table('hc_verifier')
                                    ->leftJoin('hcbop_stats', 'hcbop_stats.pwdpinfos_id', '=', 'hc_verifier.pwdpinfos_id')
                                    ->where('hc_verifier.verification_status', 'Verified')
                                    ->where(function($query) {
                                        $query->where('hcbop_stats.topup', 0)
                                            ->orWhereNull('hcbop_stats.topup');
                                    })
                                    ->distinct('hc_verifier.pwdpinfos_id')
                                    ->count();

        $verifiedByDistrict = DB::select("SELECT bdistricts.name as district, COUNT(*) AS verified_count
                                    from himmatcards 
                                    left join hc_verifier on hc_verifier.pwdpinfos_id = himmatcards.pwdpinfos_id
                                    JOIN bdistricts on bdistricts.id = hc_verifier.district
                                     WHERE himmatcards.soft_del IS NULL
                                    AND verification_status = 'Verified'
                                    GROUP BY district
                                    order by bdistricts.name");

            
        $verifiedByDivision = DB::select("SELECT divisions.name as division, COUNT(*) AS verified_count
                                    from himmatcards 
                                    LEFT JOIN hc_verifier on hc_verifier.pwdpinfos_id = himmatcards.pwdpinfos_id
                                    JOIN bdistricts on bdistricts.id = hc_verifier.district
                                    join divisions on bdistricts.division_id =divisions.id
                                     WHERE himmatcards.soft_del IS NULL
                                    AND verification_status = 'Verified'
                                    GROUP BY divisions.name
                                    order by divisions.name");

        $dataShareBOPExcel  = [
            [
                'date' => '06-09-2024',
                'data' => '1424',
            ],
            [
                'date' => '05-09-2024',
                'data' => '1748',
            ],
            [
                'date' => '04-09-2024',
                'data' => '1658',
            ],
            [
                'date' => '03-09-2024',
                'data' => '1704',
            ],
            [
                'date' => '02-09-2024',
                'data' => '1983',
            ],
            [
                'date' => '01-09-2024',
                'data' => '780',
            ],
            [
                'date' => '31-08-2024',
                'data' => '1042',
            ],
            [
                'date' => '30-08-2024',
                'data' => '1191',
            ],
            [
                'date' => '28-08-2024',
                'data' => '28939',
            ],  
        ];
        $dataSharedWithApi_HC = DB::select('SELECT date(created_at) as date, COUNT(DISTINCT pwdpinfos_id) as data FROM hcbop_stats WHERE registration = 1 GROUP BY date(created_at); ');
        
        $DirectorPCRDP = DB::select("SELECT DATE_FORMAT(fund_transactions.adate, '%d-%m-%Y') as date, count(fund_transactions.id) as data
                        from fund_transactions
                        group by fund_transactions.adate
                        ORDER BY adate DESC
                    ");
        $dataArray = json_decode(json_encode($DirectorPCRDP), true);

        $dataSharedByDirectorPCRDP_HC = $dataArray;

        return response()->json([
            'summary'           => [
                'shortlisted' => $shortlistedPWDS[0]->shortListedPwds_HC,
                'verified' => $verifiedPWDs[0]->verifiedPwds_HC,
                'BOPAccounts' => $BOPAccounts[0]->bopAccountsOpening_HC,
                'Cardreceived' =>     $CardRe[0]->bopcardreceived_HC,
                  'Cardpending' =>     $CardRep[0]->bopcardreceived_HC,
                'FundsAllocate' => $transactions[0]->bopCardDistribution_HC,
            ],
            'VerifiedWithRespectToGender' => $genderCounts,
            'benefitPWDs' => [
                // 'benefitted' => $benefitted,
                // 'NotBenefitted' => $notBenefitted
                'benefitted' => $BOPAccounts[0]->bopAccountsOpening_HC,
                'NotBenefitted' => $CardRe[0]->bopcardreceived_HC,
                
            ],
            'verifiedByDistrict' => $verifiedByDistrict,
            'verifiedByDivision' => $verifiedByDivision,
            'dataSharedWithBop_HC' => [
                "dataSharedWithExcel_HC"        => $dataShareBOPExcel,
                "dataSharedWithApi_HC"          => $dataSharedWithApi_HC,
                "dataSharedByDirectorPCRDP_HC"  => $dataSharedByDirectorPCRDP_HC
            ],
            'status' => 200
        ], 200);
        
    }
    
    public function verificationDataByDistrict(Request $request){
        $registrations = DB::table('hcbop_registrations')
                    ->leftJoin('hc_verifier', 'hc_verifier.pwdpinfos_id', '=', 'hcbop_registrations.pwdpinfos_id')
                    ->leftJoin('biometrics', 'biometrics.pwdpinfos_id', '=', 'hcbop_registrations.pwdpinfos_id')
                    ->leftJoin('hc_accounts', 'hc_accounts.pwdpinfos_id', '=', 'hcbop_registrations.pwdpinfos_id')
                    ->when(DB::raw('hc_verifier.beneficiary_info = "guardian"'), function ($query) {
                        $query->leftJoin('guardians', 'guardians.pwdpinfos_id', '=', 'hcbop_registrations.pwdpinfos_id')
                            ->addSelect('guardians.*'); 
                    })
                    ->whereNull('hcbop_registrations.soft_del')
                    ->select('hcbop_registrations.district', 'hc_verifier.*', 'biometrics.*', 'hc_accounts.*')
                    ->groupBy('hcbop_registrations.district')
                    ->get();

        return response() -> json([
            "registrations" => $registrations,
            "status" => 200
        ], 200);
    }
    public function carddetails(Request $request){
        $data = DB::select("SELECT 
    hc_accounts.name AS Name, 
    father_spouse_name AS Father_SpouseName, 
    cnic, 
    phone, 
    beneficiary_status,
    btehsils.name as tehsil,
    bdistricts.name as district,
    DATE(hc_accounts.camp_date) AS Date,
    CASE 
        WHEN card_no = 'yes' THEN 'Card handed over' 
        WHEN card_no IS NULL THEN 'Pending/Absent' 
         WHEN card_no = 'no' THEN 'Pending/Absent' 
    END AS CardStatus
FROM 
    pwd.hc_accounts
    left join bdistricts on bdistricts.id = district
    left join btehsils on btehsils.id = tehsil
WHERE 
    bvs = 'yes'");
         return response() -> json([
            "data" => $data,
            "status" => 200
        ], 200);
}
}
