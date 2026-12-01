<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\ProtectionStatistic;
use App\Models\ProtectionVictim;
use App\Models\ProtectionSom;
use App\Models\ReferralVictim;
use App\Models\ProvidedService;
use App\Models\LaborVictim;
use App\Models\ProvinceVictim;
use App\Models\Awareness;
use Maatwebsite\Excel\Facades\Excel;  // <--- This is the correct import
use App\Exports\TipQuarterlyReportExport;  // Your export class
use Illuminate\Support\Facades\Auth;
use \PDF;

class TipReportController extends Controller
{

public function showReport(Request $request)
    {
        // 1. Get Logged-in User's District
        $user = Auth::user();
        if (!$user) {
            return redirect('login');
        }
        $userDistrict = $user->district; // jese "Lahore"

        // 2. Get the Main Report ID (Filtered by District)
        $statsId = $request->get('stats_id');
        $mainRecord = null;

        $query = ProtectionStatistic::where('admitted', $userDistrict);

        if ($statsId) {
            $mainRecord = $query->find($statsId);
        } else {
            $mainRecord = $query->latest()->first();
        }

        // 3. Fetch All Related Data
        // Agar record nahi mila ($mainRecord null hai), to $actualStatsId bhi null hoga
        $actualStatsId = $mainRecord->id ?? null;

        $victimData   = ProtectionVictim::where('protection_statistics_id', $actualStatsId)->firstOrNew();
        $referralData = ReferralVictim::where('protection_statistics_id', $actualStatsId)->firstOrNew();
        $serviceData  = ProvidedService::where('protection_statistics_id', $actualStatsId)->firstOrNew();
        $laborData    = LaborVictim::where('protection_statistics_id', $actualStatsId)->firstOrNew();
        $somData      = ProtectionSom::where('protection_statistics_id', $actualStatsId)->firstOrNew();
       

        // 4. Prepare Header Info (Null-safe)
        $province = $mainRecord->admitted ?? $userDistrict ?? 'N/A';
        $year     = $mainRecord->year ?? date('Y');
        $quarter  = $mainRecord->month ?? 'N/A';

        // 5. Build Arrays for Blade File

        // TABLE 2a.(2) -> $categories
        $categories = [
            'Men' => [
                'sex_tip'     => $victimData->men_sex_tip ?? 0,
                'labour_tip'  => $victimData->men_labor_tip ?? 0,
                'unspecified' => $victimData->men_unspecified_tip ?? 0,
                'total'       => ($victimData->men_sex_tip ?? 0) + ($victimData->men_labor_tip ?? 0) + ($victimData->men_unspecified_tip ?? 0),
            ],
            'Women' => [
                'sex_tip'     => $victimData->women_sex_tip ?? 0,
                'labour_tip'  => $victimData->women_labor_tip ?? 0,
                'unspecified' => $victimData->women_unspecified_tip ?? 0,
                'total'       => ($victimData->women_sex_tip ?? 0) + ($victimData->women_labor_tip ?? 0) + ($victimData->women_unspecified_tip ?? 0),
            ],
            'Boys (under 18)' => [
                'sex_tip'     => $victimData->boys_sex_tip ?? 0,
                'labour_tip'  => $victimData->boys_labor_tip ?? 0,
                'unspecified' => $victimData->boys_unspecified_tip ?? 0,
                'total'       => ($victimData->boys_sex_tip ?? 0) + ($victimData->boys_labor_tip ?? 0) + ($victimData->boys_unspecified_tip ?? 0),
            ],
            'Girls (under 18)' => [
                'sex_tip'     => $victimData->girls_sex_tip ?? 0,
                'labour_tip'  => $victimData->girls_labor_tip ?? 0,
                'unspecified' => $victimData->girls_unspecified_tip ?? 0,
                'total'       => ($victimData->girls_sex_tip ?? 0) + ($victimData->girls_labor_tip ?? 0) + ($victimData->girls_unspecified_tip ?? 0),
            ],
            'LGBTQ1+ persons' => [
                'sex_tip'     => $victimData->lgbtq_sex_tip ?? 0,
                'labour_tip'  => $victimData->lgbtq_labor_tip ?? 0,
                'unspecified' => $victimData->lgbtq_unspecified_tip ?? 0,
                'total'       => ($victimData->lgbtq_sex_tip ?? 0) + ($victimData->lgbtq_labor_tip ?? 0) + ($victimData->lgbtq_unspecified_tip ?? 0),
            ],
            'Foreign nationals (if available, from what countries?)' => [
                'sex_tip'     => $victimData->foreign_sex_tip ?? 0,
                'labour_tip'  => $victimData->foreign_labor_tip ?? 0,
                'unspecified' => $victimData->foreign_unspecified_tip ?? 0,
                'total'       => ($victimData->foreign_sex_tip ?? 0) + ($victimData->foreign_labor_tip ?? 0) + ($victimData->foreign_unspecified_tip ?? 0),
            ],
            'Host country nationals (in country)' => [
                'sex_tip'     => $victimData->host_sex_tip ?? 0,
                'labour_tip'  => $victimData->host_labor_tip ?? 0,
                'unspecified' => $victimData->host_unspecified_tip ?? 0,
                'total'       => ($victimData->host_sex_tip ?? 0) + ($victimData->host_labor_tip ?? 0) + ($victimData->host_unspecified_tip ?? 0),
            ],
        ];
            //  dd($categories);
        // TABLE 2b.(3) -> $categories5
        $categories5 = [
            'Overall Total' => [
                'sex_tip'     => $referralData->total_sex_tip_referred ?? 0,
                'labour_tip'  => $referralData->total_labor_tip_referred ?? 0,
                'unspecified' => $referralData->total_unspecified_tip_referred ?? 0,
                'total'       => ($referralData->total_sex_tip_referred ?? 0) + ($referralData->total_labor_tip_referred ?? 0) + ($referralData->total_unspecified_tip_referred ?? 0),
            ],
            'Men' => [
                'sex_tip'     => $referralData->men_sex_tip_referred ?? 0,
                'labour_tip'  => $referralData->men_labor_tip_referred ?? 0,
                'unspecified' => $referralData->men_unspecified_tip_referred ?? 0,
                'total'       => ($referralData->men_sex_tip_referred ?? 0) + ($referralData->men_labor_tip_referred ?? 0) + ($referralData->men_unspecified_tip_referred ?? 0),
            ],
            'Women' => [
                'sex_tip'     => $referralData->women_sex_tip_referred ?? 0,
                'labour_tip'  => $referralData->women_labor_tip_referred ?? 0,
                'unspecified' => $referralData->women_unspecified_tip_referred ?? 0,
                'total'       => ($referralData->women_sex_tip_referred ?? 0) + ($referralData->women_labor_tip_referred ?? 0) + ($referralData->women_unspecified_tip_referred ?? 0),
            ],
            'Boys (under 18)' => [
                'sex_tip'     => $referralData->boys_sex_tip_referred ?? 0,
                'labour_tip'  => $referralData->boys_labor_tip_referred ?? 0,
                'unspecified' => $referralData->boys_unspecified_tip_referred ?? 0,
                'total'       => ($referralData->boys_sex_tip_referred ?? 0) + ($referralData->boys_labor_tip_referred ?? 0) + ($referralData->boys_unspecified_tip_referred ?? 0),
            ],
            'Girls (under 18)' => [
                'sex_tip'     => $referralData->girls_sex_tip_referred ?? 0,
                'labour_tip'  => $referralData->girls_labor_tip_referred ?? 0,
                'unspecified' => $referralData->girls_unspecified_tip_referred ?? 0,
                'total'       => ($referralData->girls_sex_tip_referred ?? 0) + ($referralData->girls_labor_tip_referred ?? 0) + ($referralData->girls_unspecified_tip_referred ?? 0),
            ],
            'LGBTQ1+ persons' => [
                'sex_tip'     => $referralData->lgbtqi_sex_tip_referred ?? 0,
                'labour_tip'  => $referralData->lgbtqi_labor_tip_referred ?? 0,
                'unspecified' => $referralData->lgbtqi_unspecified_tip_referred ?? 0,
                'total'       => ($referralData->lgbtqi_sex_tip_referred ?? 0) + ($referralData->lgbtqi_labor_tip_referred ?? 0) + ($referralData->lgbtqi_unspecified_tip_referred ?? 0),
            ],
            'Foreign nationals' => [
                'sex_tip'     => $referralData->foreign_sex_tip_referred ?? 0,
                'labour_tip'  => $referralData->foreign_labor_tip_referred ?? 0,
                'unspecified' => $referralData->foreign_unspecified_tip_referred ?? 0,
                'total'       => ($referralData->foreign_sex_tip_referred ?? 0) + ($referralData->foreign_labor_tip_referred ?? 0) + ($referralData->foreign_unspecified_tip_referred ?? 0),
            ],
            'Host country nationals (in country)' => [
                'sex_tip'     => $referralData->host_sex_tip_referred ?? 0,
                'labour_tip'  => $referralData->host_labor_tip_referred ?? 0,
                'unspecified' => $referralData->host_unspecified_tip_referred ?? 0,
                'total'       => ($referralData->host_sex_tip_referred ?? 0) + ($referralData->host_labor_tip_referred ?? 0) + ($referralData->host_unspecified_tip_referred ?? 0),
            ],
            'Host country nationals (abroad, e.g., by consular services)' => [
                'sex_tip' => 0, 'labour_tip' => 0, 'unspecified' => 0, 'total' => 0
            ],
        ];

        // TABLE 2.c (1) -> $categories7
        $categories7 = [
            'Overall Total' => [
                'sex_tip'     => $serviceData->total_sex_tip ?? 0,
                'labour_tip'  => $serviceData->total_labor_tip ?? 0,
                'unspecified' => $serviceData->total_unspecified_tip ?? 0,
                'total'       => ($serviceData->total_sex_tip ?? 0) + ($serviceData->total_labor_tip ?? 0) + ($serviceData->total_unspecified_tip ?? 0),
            ],
             'Men' => [
                'sex_tip'     => $serviceData->men_sex_tip ?? 0,
                'labour_tip'  => $serviceData->men_labor_tip ?? 0,
                'unspecified' => $serviceData->men_unspecified_tip ?? 0,
                'total'       => ($serviceData->men_sex_tip ?? 0) + ($serviceData->men_labor_tip ?? 0) + ($serviceData->men_unspecified_tip ?? 0),
            ],
            'Women' => [
                'sex_tip'     => $serviceData->women_sex_tip ?? 0,
                'labour_tip'  => $serviceData->women_labor_tip ?? 0,
                'unspecified' => $serviceData->women_unspecified_tip ?? 0,
                'total'       => ($serviceData->women_sex_tip ?? 0) + ($serviceData->women_labor_tip ?? 0) + ($serviceData->women_unspecified_tip ?? 0),
            ],
            'Boys (under 18)' => [
                'sex_tip'     => $serviceData->boys_sex_tip ?? 0,
                'labour_tip'  => $serviceData->boys_labor_tip ?? 0,
                'unspecified' => $serviceData->boys_unspecified_tip ?? 0,
                'total'       => ($serviceData->boys_sex_tip ?? 0) + ($serviceData->boys_labor_tip ?? 0) + ($serviceData->boys_unspecified_tip ?? 0),
            ],
            'Girls (under 18)' => [
                'sex_tip'     => $serviceData->girls_sex_tip ?? 0,
                'labour_tip'  => $serviceData->girls_labor_tip ?? 0,
                'unspecified' => $serviceData->girls_unspecified_tip ?? 0,
                'total'       => ($serviceData->girls_sex_tip ?? 0) + ($serviceData->girls_labor_tip ?? 0) + ($serviceData->girls_unspecified_tip ?? 0),
            ],
            'LGBTQ1+ persons' => [
                'sex_tip'     => $serviceData->lgbtq_sex_tip ?? 0,
                'labour_tip'  => $serviceData->lgbtq_labor_tip ?? 0,
                'unspecified' => $serviceData->lgbtq_unspecified_tip ?? 0,
                'total'       => ($serviceData->lgbtq_sex_tip ?? 0) + ($serviceData->lgbtq_labor_tip ?? 0) + ($serviceData->lgbtq_unspecified_tip ?? 0),
            ],
            'Foreign nationals (if available, from what countries?)' => [
                'sex_tip'     => $serviceData->foreign_sex_tip ?? 0,
                'labour_tip'  => $serviceData->foreign_labor_tip ?? 0,
                'unspecified' => $serviceData->foreign_unspecified_tip ?? 0,
                'total'       => ($serviceData->foreign_sex_tip ?? 0) + ($serviceData->foreign_labor_tip ?? 0) + ($serviceData->foreign_unspecified_tip ?? 0),
            ],
            'Host country nationals (in country)' => [
                'sex_tip'     => $serviceData->host_sex_tip ?? 0,
                'labour_tip'  => $serviceData->host_labor_tip ?? 0,
                'unspecified' => $serviceData->host_unspecified_tip ?? 0,
                'total'       => ($serviceData->host_sex_tip ?? 0) + ($serviceData->host_labor_tip ?? 0) + ($serviceData->host_unspecified_tip ?? 0),
            ],
            'Host country nationals (abroad, e.g., by consular services; if available, in what countries?)' => [
                'sex_tip' => 0, 'labour_tip' => 0, 'unspecified' => 0, 'total' => 0
            ],
        ];

        // TABLE 2.c (5) Sex -> $categories11
        $categories11 = [
            'Overall Total' => [
                'accommodation' => $serviceData->total_sex_tip_accommodation ?? 0,
                'psychological_aid' => $serviceData->total_sex_tip_psychological ?? 0,
                'legal_aid' => $serviceData->total_sex_tip_legal ?? 0,
                'medical' => $serviceData->total_sex_tip_medical ?? 0,
                'financial' => $serviceData->total_sex_tip_financial ?? 0,
                'education' => $serviceData->total_sex_tip_educational ?? 0,
                'transportation' => $serviceData->total_sex_tip_transportation ?? 0,
                'any_other' => $serviceData->total_sex_tip_other ?? 0,
                'total' => ($serviceData->total_sex_tip_accommodation ?? 0) + ($serviceData->total_sex_tip_psychological ?? 0) + ($serviceData->total_sex_tip_legal ?? 0) + ($serviceData->total_sex_tip_medical ?? 0) + ($serviceData->total_sex_tip_financial ?? 0) + ($serviceData->total_sex_tip_educational ?? 0) + ($serviceData->total_sex_tip_transportation ?? 0) + ($serviceData->total_sex_tip_other ?? 0),
            ],
            'Men' => [
                'accommodation' => $serviceData->men_sex_tip_accommodation ?? 0,
                'psychological_aid' => $serviceData->men_sex_tip_psychological ?? 0,
                'legal_aid' => $serviceData->men_sex_tip_legal ?? 0,
                'medical' => $serviceData->men_sex_tip_medical ?? 0,
                'financial' => $serviceData->men_sex_tip_financial ?? 0,
                'education' => $serviceData->men_sex_tip_educational ?? 0,
                'transportation' => $serviceData->men_sex_tip_transportation ?? 0,
                'any_other' => $serviceData->men_sex_tip_other ?? 0,
                'total' => ($serviceData->men_sex_tip_accommodation ?? 0) + ($serviceData->men_sex_tip_psychological ?? 0) + ($serviceData->men_sex_tip_legal ?? 0) + ($serviceData->men_sex_tip_medical ?? 0) + ($serviceData->men_sex_tip_financial ?? 0) + ($serviceData->men_sex_tip_educational ?? 0) + ($serviceData->men_sex_tip_transportation ?? 0) + ($serviceData->men_sex_tip_other ?? 0),
            ],
            'Women' => [
                'accommodation' => $serviceData->women_sex_tip_accommodation ?? 0,
                'psychological_aid' => $serviceData->women_sex_tip_psychological ?? 0,
                'legal_aid' => $serviceData->women_sex_tip_legal ?? 0,
                'medical' => $serviceData->women_sex_tip_medical ?? 0,
                'financial' => $serviceData->women_sex_tip_financial ?? 0,
                'education' => $serviceData->women_sex_tip_educational ?? 0,
                'transportation' => $serviceData->women_sex_tip_transportation ?? 0,
                'any_other' => $serviceData->women_sex_tip_other ?? 0,
                'total' => ($serviceData->women_sex_tip_accommodation ?? 0) + ($serviceData->women_sex_tip_psychological ?? 0) + ($serviceData->women_sex_tip_legal ?? 0) + ($serviceData->women_sex_tip_medical ?? 0) + ($serviceData->women_sex_tip_financial ?? 0) + ($serviceData->women_sex_tip_educational ?? 0) + ($serviceData->women_sex_tip_transportation ?? 0) + ($serviceData->women_sex_tip_other ?? 0),
            ],
            'Boys (under 18)' => [
                'accommodation' => $serviceData->boys_sex_tip_accommodation ?? 0,
                'psychological_aid' => $serviceData->boys_sex_tip_psychological ?? 0,
                'legal_aid' => $serviceData->boys_sex_tip_legal ?? 0,
                'medical' => $serviceData->boys_sex_tip_medical ?? 0,
                'financial' => $serviceData->boys_sex_tip_financial ?? 0,
                'education' => $serviceData->boys_sex_tip_educational ?? 0,
                'transportation' => $serviceData->boys_sex_tip_transportation ?? 0,
                'any_other' => $serviceData->boys_sex_tip_other ?? 0,
                'total' => ($serviceData->boys_sex_tip_accommodation ?? 0) + ($serviceData->boys_sex_tip_psychological ?? 0) + ($serviceData->boys_sex_tip_legal ?? 0) + ($serviceData->boys_sex_tip_medical ?? 0) + ($serviceData->boys_sex_tip_financial ?? 0) + ($serviceData->boys_sex_tip_educational ?? 0) + ($serviceData->boys_sex_tip_transportation ?? 0) + ($serviceData->boys_sex_tip_other ?? 0),
            ],
            'Girls (under 18)' => [
                'accommodation' => $serviceData->girls_sex_tip_accommodation ?? 0,
                'psychological_aid' => $serviceData->girls_sex_tip_psychological ?? 0,
                'legal_aid' => $serviceData->girls_sex_tip_legal ?? 0,
                'medical' => $serviceData->girls_sex_tip_medical ?? 0,
                'financial' => $serviceData->girls_sex_tip_financial ?? 0,
                'education' => $serviceData->girls_sex_tip_educational ?? 0,
                'transportation' => $serviceData->girls_sex_tip_transportation ?? 0,
                'any_other' => $serviceData->girls_sex_tip_other ?? 0,
                'total' => ($serviceData->girls_sex_tip_accommodation ?? 0) + ($serviceData->girls_sex_tip_psychological ?? 0) + ($serviceData->girls_sex_tip_legal ?? 0) + ($serviceData->girls_sex_tip_medical ?? 0) + ($serviceData->girls_sex_tip_financial ?? 0) + ($serviceData->girls_sex_tip_educational ?? 0) + ($serviceData->girls_sex_tip_transportation ?? 0) + ($serviceData->girls_sex_tip_other ?? 0),
            ],
            'LGBTQ1+ persons' => [
                'accommodation' => $serviceData->lgbtqi_sex_tip_accommodation ?? 0,
                'psychological_aid' => $serviceData->lgbtqi_sex_tip_psychological ?? 0,
                'legal_aid' => $serviceData->lgbtqi_sex_tip_legal ?? 0,
                'medical' => $serviceData->lgbtqi_sex_tip_medical ?? 0,
                'financial' => $serviceData->lgbtqi_sex_tip_financial ?? 0,
                'education' => $serviceData->lgbtqi_sex_tip_educational ?? 0,
                'transportation' => $serviceData->lgbtqi_sex_tip_transportation ?? 0,
                'any_other' => $serviceData->lgbtqi_sex_tip_other ?? 0,
                'total' => ($serviceData->lgbtqi_sex_tip_accommodation ?? 0) + ($serviceData->lgbtqi_sex_tip_psychological ?? 0) + ($serviceData->lgbtqi_sex_tip_legal ?? 0) + ($serviceData->lgbtqi_sex_tip_medical ?? 0) + ($serviceData->lgbtqi_sex_tip_financial ?? 0) + ($serviceData->lgbtqi_sex_tip_educational ?? 0) + ($serviceData->lgbtqi_sex_tip_transportation ?? 0) + ($serviceData->lgbtqi_sex_tip_other ?? 0),
            ],
            'Foreign nationals' => [
                'accommodation' => $serviceData->foreign_sex_tip_accommodation ?? 0,
                'psychological_aid' => $serviceData->foreign_sex_tip_psychological ?? 0,
                'legal_aid' => $serviceData->foreign_sex_tip_legal ?? 0,
                'medical' => $serviceData->foreign_sex_tip_medical ?? 0,
                'financial' => $serviceData->foreign_sex_tip_financial ?? 0,
                'education' => $serviceData->foreign_sex_tip_educational ?? 0,
                'transportation' => $serviceData->foreign_sex_tip_transportation ?? 0,
                'any_other' => $serviceData->foreign_sex_tip_other ?? 0,
                'total' => ($serviceData->foreign_sex_tip_accommodation ?? 0) + ($serviceData->foreign_sex_tip_psychological ?? 0) + ($serviceData->foreign_sex_tip_legal ?? 0) + ($serviceData->foreign_sex_tip_medical ?? 0) + ($serviceData->foreign_sex_tip_financial ?? 0) + ($serviceData->foreign_sex_tip_educational ?? 0) + ($serviceData->foreign_sex_tip_transportation ?? 0) + ($serviceData->foreign_sex_tip_other ?? 0),
            ],
            'Host country nationals (in country)' => [
                'accommodation' => $serviceData->host_sex_tip_accommodation ?? 0,
                'psychological_aid' => $serviceData->host_sex_tip_psychological ?? 0,
                'legal_aid' => $serviceData->host_sex_tip_legal ?? 0,
                'medical' => $serviceData->host_sex_tip_medical ?? 0,
                'financial' => $serviceData->host_sex_tip_financial ?? 0,
                'education' => $serviceData->host_sex_tip_educational ?? 0,
                'transportation' => $serviceData->host_sex_tip_transportation ?? 0,
                'any_other' => $serviceData->host_sex_tip_other ?? 0,
                'total' => ($serviceData->host_sex_tip_accommodation ?? 0) + ($serviceData->host_sex_tip_psychological ?? 0) + ($serviceData->host_sex_tip_legal ?? 0) + ($serviceData->host_sex_tip_medical ?? 0) + ($serviceData->host_sex_tip_financial ?? 0) + ($serviceData->host_sex_tip_educational ?? 0) + ($serviceData->host_sex_tip_transportation ?? 0) + ($serviceData->host_sex_tip_other ?? 0),
            ],
            'Host country nationals (abroad, e.g., by consular services)' => [
                'accommodation' => 0, 'psychological_aid' => 0, 'legal_aid' => 0, 'medical' => 0, 'financial' => 0, 'education' => 0, 'transportation' => 0, 'any_other' => 0, 'total' => 0
            ],
        ];

        // TABLE 2.c (5) Labour -> $categories12
        $categories12 = [
            'Overall Total' => [
                'accommodation' => $laborData->labor_total_accommodation ?? 0,
                'psychological_aid' => $laborData->labor_total_psychological ?? 0,
                'legal_aid' => $laborData->labor_total_legal ?? 0,
                'medical' => $laborData->labor_total_medical ?? 0,
                'financial' => $laborData->labor_total_financial ?? 0,
                'education' => $laborData->labor_total_educational ?? 0,
                'transportation' => $laborData->labor_total_transportation ?? 0,
                'any_other' => $laborData->labor_total_other ?? 0,
                'total' => ($laborData->labor_total_accommodation ?? 0) + ($laborData->labor_total_psychological ?? 0) + ($laborData->labor_total_legal ?? 0) + ($laborData->labor_total_medical ?? 0) + ($laborData->labor_total_financial ?? 0) + ($laborData->labor_total_educational ?? 0) + ($laborData->labor_total_transportation ?? 0) + ($laborData->labor_total_other ?? 0),
            ],
            'Men' => [
                'accommodation' => $laborData->labor_men_accommodation ?? 0,
                'psychological_aid' => $laborData->labor_men_psychological ?? 0,
                'legal_aid' => $laborData->labor_men_legal ?? 0,
                'medical' => $laborData->labor_men_medical ?? 0,
                'financial' => $laborData->labor_men_financial ?? 0,
                'education' => $laborData->labor_men_educational ?? 0,
                'transportation' => $laborData->labor_men_transportation ?? 0,
                'any_other' => $laborData->labor_men_other ?? 0,
                'total' => ($laborData->labor_men_accommodation ?? 0) + ($laborData->labor_men_psychological ?? 0) + ($laborData->labor_men_legal ?? 0) + ($laborData->labor_men_medical ?? 0) + ($laborData->labor_men_financial ?? 0) + ($laborData->labor_men_educational ?? 0) + ($laborData->labor_men_transportation ?? 0) + ($laborData->labor_men_other ?? 0),
            ],
            'Women' => [
                'accommodation' => $laborData->labor_women_accommodation ?? 0,
                'psychological_aid' => $laborData->labor_women_psychological ?? 0,
                'legal_aid' => $laborData->labor_women_legal ?? 0,
                'medical' => $laborData->labor_women_medical ?? 0,
                'financial' => $laborData->labor_women_financial ?? 0,
                'education' => $laborData->labor_women_educational ?? 0,
                'transportation' => $laborData->labor_women_transportation ?? 0,
                'any_other' => $laborData->labor_women_other ?? 0,
                'total' => ($laborData->labor_women_accommodation ?? 0) + ($laborData->labor_women_psychological ?? 0) + ($laborData->labor_women_legal ?? 0) + ($laborData->labor_women_medical ?? 0) + ($laborData->labor_women_financial ?? 0) + ($laborData->labor_women_educational ?? 0) + ($laborData->labor_women_transportation ?? 0) + ($laborData->labor_women_other ?? 0),
            ],
            'Boys (under 18)' => [
                'accommodation' => $laborData->labor_boys_accommodation ?? 0,
                'psychological_aid' => $laborData->labor_boys_psychological ?? 0,
                'legal_aid' => $laborData->labor_boys_legal ?? 0,
                'medical' => $laborData->labor_boys_medical ?? 0,
                'financial' => $laborData->labor_boys_financial ?? 0,
                'education' => $laborData->labor_boys_educational ?? 0,
                'transportation' => $laborData->labor_boys_transportation ?? 0,
                'any_other' => $laborData->labor_boys_other ?? 0,
                'total' => ($laborData->labor_boys_accommodation ?? 0) + ($laborData->labor_boys_psychological ?? 0) + ($laborData->labor_boys_legal ?? 0) + ($laborData->labor_boys_medical ?? 0) + ($laborData->labor_boys_financial ?? 0) + ($laborData->labor_boys_educational ?? 0) + ($laborData->labor_boys_transportation ?? 0) + ($laborData->labor_boys_other ?? 0),
            ],
            'Girls (under 18)' => [
                'accommodation' => $laborData->labor_girls_accommodation ?? 0,
                'psychological_aid' => $laborData->labor_girls_psychological ?? 0,
                'legal_aid' => $laborData->labor_girls_legal ?? 0,
                'medical' => $laborData->labor_girls_medical ?? 0,
                'financial' => $laborData->labor_girls_financial ?? 0,
                'education' => $laborData->labor_girls_educational ?? 0,
                'transportation' => $laborData->labor_girls_transportation ?? 0,
                'any_other' => $laborData->labor_girls_other ?? 0,
                'total' => ($laborData->labor_girls_accommodation ?? 0) + ($laborData->labor_girls_psychological ?? 0) + ($laborData->labor_girls_legal ?? 0) + ($laborData->labor_girls_medical ?? 0) + ($laborData->labor_girls_financial ?? 0) + ($laborData->labor_girls_educational ?? 0) + ($laborData->labor_girls_transportation ?? 0) + ($laborData->labor_girls_other ?? 0),
            ],
            'LGBTQ1+ persons' => [
                'accommodation' => $laborData->labor_lgbtqi_accommodation ?? 0,
                'psychological_aid' => $laborData->labor_lgbtqi_psychological ?? 0,
                'legal_aid' => $laborData->labor_lgbtqi_legal ?? 0,
                'medical' => $laborData->labor_lgbtqi_medical ?? 0,
                'financial' => $laborData->labor_lgbtqi_financial ?? 0,
                'education' => $laborData->labor_lgbtqi_educational ?? 0,
                'transportation' => $laborData->labor_lgbtqi_transportation ?? 0,
                'any_other' => $laborData->labor_lgbtqi_other ?? 0,
                'total' => ($laborData->labor_lgbtqi_accommodation ?? 0) + ($laborData->labor_lgbtqi_psychological ?? 0) + ($laborData->labor_lgbtqi_legal ?? 0) + ($laborData->labor_lgbtqi_medical ?? 0) + ($laborData->labor_lgbtqi_financial ?? 0) + ($laborData->labor_lgbtqi_educational ?? 0) + ($laborData->labor_lgbtqi_transportation ?? 0) + ($laborData->labor_lgbtqi_other ?? 0),
            ],
            'Foreign nationals' => [
                'accommodation' => $laborData->labor_foreign_accommodation ?? 0,
                'psychological_aid' => $laborData->labor_foreign_psychological ?? 0,
                'legal_aid' => $laborData->labor_foreign_legal ?? 0,
                'medical' => $laborData->labor_foreign_medical ?? 0,
                'financial' => $laborData->labor_foreign_financial ?? 0,
                'education' => $laborData->labor_foreign_educational ?? 0,
                'transportation' => $laborData->labor_foreign_transportation ?? 0,
                'any_other' => $laborData->labor_foreign_other ?? 0,
                'total' => ($laborData->labor_foreign_accommodation ?? 0) + ($laborData->labor_foreign_psychological ?? 0) + ($laborData->labor_foreign_legal ?? 0) + ($laborData->labor_foreign_medical ?? 0) + ($laborData->labor_foreign_financial ?? 0) + ($laborData->labor_foreign_educational ?? 0) + ($laborData->labor_foreign_transportation ?? 0) + ($laborData->labor_foreign_other ?? 0),
            ],
            'Host country nationals (in country)' => [
                'accommodation' => $laborData->labor_host_accommodation ?? 0,
                'psychological_aid' => $laborData->labor_host_psychological ?? 0,
                'legal_aid' => $laborData->labor_host_legal ?? 0,
                'medical' => $laborData->labor_host_medical ?? 0,
                'financial' => $laborData->labor_host_financial ?? 0,
                'education' => $laborData->labor_host_educational ?? 0,
                'transportation' => $laborData->labor_host_transportation ?? 0,
                'any_other' => $laborData->labor_host_other ?? 0,
                'total' => ($laborData->labor_host_accommodation ?? 0) + ($laborData->labor_host_psychological ?? 0) + ($laborData->labor_host_legal ?? 0) + ($laborData->labor_host_medical ?? 0) + ($laborData->labor_host_financial ?? 0) + ($laborData->labor_host_educational ?? 0) + ($laborData->labor_host_transportation ?? 0) + ($laborData->labor_host_other ?? 0),
            ],
            'Host country nationals (abroad, e.g., by consular services)' => [
                'accommodation' => 0, 'psychological_aid' => 0, 'legal_aid' => 0, 'medical' => 0, 'financial' => 0, 'education' => 0, 'transportation' => 0, 'any_other' => 0, 'total' => 0
            ],
        ];

        // TABLE 2d.(1) -> $categories13
        $categories13 = [
            'Overall Total' => [
                'sex_tip'     => $mainRecord->total_sex_tip_protected ?? 0,
                'labour_tip'  => $mainRecord->total_labor_tip_protected ?? 0,
                'unspecified' => $mainRecord->total_unspecified_tip_protected ?? 0,
                'total'       => ($mainRecord->total_sex_tip_protected ?? 0) + ($mainRecord->total_labor_tip_protected ?? 0) + ($mainRecord->total_unspecified_tip_protected ?? 0),
            ],
            'Men' => [
                'sex_tip'     => $mainRecord->men_sex_tip_protected ?? 0,
                'labour_tip'  => $mainRecord->men_labor_tip_protected ?? 0,
                'unspecified' => $mainRecord->men_unspecified_tip_protected ?? 0,
                'total'       => ($mainRecord->men_sex_tip_protected ?? 0) + ($mainRecord->men_labor_tip_protected ?? 0) + ($mainRecord->men_unspecified_tip_protected ?? 0),
            ],
            'Women' => [
                'sex_tip'     => $mainRecord->women_sex_tip_protected ?? 0,
                'labour_tip'  => $mainRecord->women_labor_tip_protected ?? 0,
                'unspecified' => $mainRecord->women_unspecified_tip_protected ?? 0,
                'total'       => ($mainRecord->women_sex_tip_protected ?? 0) + ($mainRecord->women_labor_tip_protected ?? 0) + ($mainRecord->women_unspecified_tip_protected ?? 0),
            ],
            'Boys (under 18)' => [
                'sex_tip'     => $mainRecord->boys_sex_tip_protected ?? 0,
                'labour_tip'  => $mainRecord->boys_labor_tip_protected ?? 0,
                'unspecified' => $mainRecord->boys_unspecified_tip_protected ?? 0,
                'total'       => ($mainRecord->boys_sex_tip_protected ?? 0) + ($mainRecord->boys_labor_tip_protected ?? 0) + ($mainRecord->boys_unspecified_tip_protected ?? 0),
            ],
            'Girls (under 18)' => [
                'sex_tip'     => $mainRecord->girls_sex_tip_protected ?? 0,
                'labour_tip'  => $mainRecord->girls_labor_tip_protected ?? 0,
                'unspecified' => $mainRecord->girls_unspecified_tip_protected ?? 0,
                'total'       => ($mainRecord->girls_sex_tip_protected ?? 0) + ($mainRecord->girls_labor_tip_protected ?? 0) + ($mainRecord->girls_unspecified_tip_protected ?? 0),
            ],
            'LGBTQ1+ persons' => [
                'sex_tip'     => $mainRecord->lgbtqi_sex_tip_protected ?? 0,
                'labour_tip'  => $mainRecord->lgbtqi_labor_tip_protected ?? 0,
                'unspecified' => $mainRecord->lgbtqi_unspecified_tip_protected ?? 0,
                'total'       => ($mainRecord->lgbtqi_sex_tip_protected ?? 0) + ($mainRecord->lgbtqi_labor_tip_protected ?? 0) + ($mainRecord->lgbtqi_unspecified_tip_protected ?? 0),
            ],
            'Foreign nationals (if available, from what countries?)' => [
                'sex_tip'     => $mainRecord->foreign_sex_tip_protected ?? 0,
                'labour_tip'  => $mainRecord->foreign_labor_tip_protected ?? 0,
                'unspecified' => $mainRecord->foreign_unspecified_tip_protected ?? 0,
                'total'       => ($mainRecord->foreign_sex_tip_protected ?? 0) + ($mainRecord->foreign_labor_tip_protected ?? 0) + ($mainRecord->foreign_unspecified_tip_protected ?? 0),
            ],
            'Host country nationals (in country)' => [
                'sex_tip'     => $mainRecord->host_sex_tip_protected ?? 0,
                'labour_tip'  => $mainRecord->host_labor_tip_protected ?? 0,
                'unspecified' => $mainRecord->host_unspecified_tip_protected ?? 0,
                'total'       => ($mainRecord->host_sex_tip_protected ?? 0) + ($mainRecord->host_labor_tip_protected ?? 0) + ($mainRecord->host_unspecified_tip_protected ?? 0),
            ],
            'Host country nationals (abroad, e.g., by consular services; if available, in what countries?)' => [
                'sex_tip' => 0, 'labour_tip' => 0, 'unspecified' => 0, 'total' => 0
            ],
        ];

        // TABLE 2d.(2) -> $categories14
        $categories14 = [
            'Overall Total' => [
                'sex_tip'     => $somData->total_sex_som_protected ?? 0,
                'labour_tip'  => $somData->total_labor_som_protected ?? 0,
                'unspecified' => $somData->total_unspecified_som_protected ?? 0,
                'total'       => ($somData->total_sex_som_protected ?? 0) + ($somData->total_labor_som_protected ?? 0) + ($somData->total_unspecified_som_protected ?? 0),
            ],
            'Men' => [
                'sex_tip'     => $somData->men_sex_som_protected ?? 0,
                'labour_tip'  => $somData->men_labor_som_protected ?? 0,
                'unspecified' => $somData->men_unspecified_som_protected ?? 0,
                'total'       => ($somData->men_sex_som_protected ?? 0) + ($somData->men_labor_som_protected ?? 0) + ($somData->men_unspecified_som_protected ?? 0),
            ],
            'Women' => [
                'sex_tip'     => $somData->women_sex_som_protected ?? 0,
                'labour_tip'  => $somData->women_labor_som_protected ?? 0,
                'unspecified' => $somData->women_unspecified_som_protected ?? 0,
                'total'       => ($somData->women_sex_som_protected ?? 0) + ($somData->women_labor_som_protected ?? 0) + ($somData->women_unspecified_som_protected ?? 0),
            ],
            'Boys (under 18)' => [
                'sex_tip'     => $somData->boys_sex_som_protected ?? 0,
                'labour_tip'  => $somData->boys_labor_som_protected ?? 0,
                'unspecified' => $somData->boys_unspecified_som_protected ?? 0,
                'total'       => ($somData->boys_sex_som_protected ?? 0) + ($somData->boys_labor_som_protected ?? 0) + ($somData->boys_unspecified_som_protected ?? 0),
            ],
            'Girls (under 18)' => [
                'sex_tip'     => $somData->girls_sex_som_protected ?? 0,
                'labour_tip'  => $somData->girls_labor_tip_protected ?? 0,
                'unspecified' => $somData->girls_unspecified_som_protected ?? 0,
                'total'       => ($somData->girls_sex_som_protected ?? 0) + ($somData->girls_labor_tip_protected ?? 0) + ($somData->girls_unspecified_som_protected ?? 0),
            ],
            'LGBTQ1+ persons' => [
                'sex_tip'     => $somData->lgbtqi_sex_som_protected ?? 0,
                'labour_tip'  => $somData->lgbtqi_labor_tip_protected ?? 0,
                'unspecified' => $somData->lgbtqi_unspecified_tip_protected ?? 0,
                'total'       => ($somData->lgbtqi_sex_som_protected ?? 0) + ($somData->lgbtqi_labor_tip_protected ?? 0) + ($somData->lgbtqi_unspecified_tip_protected ?? 0),
            ],
            'Foreign nationals (if available, from what countries?)' => [
                'sex_tip'     => $somData->foreign_sex_som_protected ?? 0,
                'labour_tip'  => $somData->foreign_labor_som_protected ?? 0,
                'unspecified' => $somData->foreign_unspecified_som_protected ?? 0,
                'total'       => ($somData->foreign_sex_som_protected ?? 0) + ($somData->foreign_labor_tip ?? 0) + ($somData->foreign_unspecified_som_protected ?? 0),
            ],
            'Host country nationals (in country)' => [
                'sex_tip'     => $somData->host_sex_som_protected ?? 0,
                'labour_tip'  => $somData->host_labor_som_protected ?? 0,
                'unspecified' => $somData->host_unspecified_som_protected ?? 0,
                'total'       => ($somData->host_sex_som_protected ?? 0) + ($somData->host_labor_som_protected ?? 0) + ($somData->host_unspecified_som_protected ?? 0),
            ],
            'Host country nationals (abroad, e.g., by consular services; if available, in what countries?)' => [
                'sex_tip' => 0, 'labour_tip' => 0, 'unspecified' => 0, 'total' => 0
            ],
        ];

        // TABLE 4(a) -> $categories15
        $categories15 = [
            [
                'province' => $province,
                'facility_name' => 'Social Service Facility', // Yeh field 'store' method mein nahi hai
                'helpline_number' => 'Not Provided', // Yeh field 'store' method mein nahi hai
                'male' => $provinceData->male_accommodation_capacity ?? 0,
                'female' => $provinceData->female_accommodation_capacity ?? 0,
                'boys_under_18' => $provinceData->boys_accommodation_capacity ?? 0,
                'girls_under_18' => $provinceData->girls_accommodation_capacity ?? 0,
                'lgbtq' => $provinceData->lgbtq_accommodation_capacity ?? 0,
                'accommodation' => !empty($provinceData->female_accommodation_provided) ? 'Yes' : 'No',
                'psychological_aid' => !empty($provinceData->female_psychological_provided) ? 'Yes' : 'No',
                'legal_aid' => !empty($provinceData->female_legal_aid_provided) ? 'Yes' : 'No',
                'medical' => !empty($provinceData->female_medical_aid_provided) ? 'Yes' : 'No',
                'financial' => !empty($provinceData->female_financial_aid_provided) ? 'Yes' : 'No',
                'educational' => !empty($provinceData->female_educational_aid_provided) ? 'Yes' : 'No',
                'transportation' => !empty($provinceData->female_transportation_aid_provided) ? 'Yes' : 'No',
            ],
        ];

        // TABLE 4(b) -> $categories16
        $categories16 = [
            [
                'province' => $province,
                'facility_name' => 'So', // Yeh field 'store' method mein nahi hai
                'male' => 0, // Required 'capacity' ke fields 'store' method mein nahi hain
                'female' => 0,
                'boys_under_18' => 0,
                'girls_under_18' => 0,
                'lgbtq' => 0,
                'accommodation' => !empty($provinceData->female_accommodation_required) ? 'Yes' : 'No',
                'psychological_aid' => !empty($provinceData->female_psychological_required) ? 'Yes' : 'No',
                'legal_aid' => !empty($provinceData->female_legal_required) ? 'Yes' : 'No',
                'medical' => !empty($provinceData->female_medical_required) ? 'Yes' : 'No',
                'financial' => !empty($provinceData->female_financial_required) ? 'Yes' : 'No',
                'educational' => !empty($provinceData->female_educational_required) ? 'Yes' : 'No',
                'transportation' => !empty($provinceData->female_transport_required) ? 'Yes' : 'No',
                'any_other' => !empty($provinceData->female_other_required) ? 'Yes' : 'No',
            ],
        ];

        // TABLE 7(b) -> $categories_pamphlets
        $categories_pamphlets = [
            [
                'province' => $province,
                'urdu' => $awarenessData->urdu_pamphlets ?? 0,
                'english' => $awarenessData->english_pamphlets ?? 0,
                'sindhi' => 0, // 'store' method mein nahi hai
                'balochi' => 0, // 'store' method mein nahi hai
            ],
        ];

        // 7a 7c 7d
        // === GET AWARENESS DATA USING user_id (most common case) ===
$awareness = \App\Models\Awareness::where('user_id', Auth::id())->first();

if (!$awareness) {
    // Fallback: if no record, create empty object so ?? works below
    $awareness = new \stdClass();
}

// 7a. Awareness Sessions
$awarenessSessions = [];
if (($awareness->sessions ?? 0) > 0) {
    $awarenessSessions[] = [
        'province'     => $province,
        'district'     => $userDistrict,
        'mode'         => 'Physical',                    // you can add a column later if needed
        'sessions'     => $awareness->sessions ?? 0,
        'participants' => $awareness->participants ?? 0,
        'topics'       => $awareness->topics_covered ?? '-',
    ];
}

// 7c. Electronic Outreach
$electronicData = [];
if (($awareness->outreach_activities ?? 0) > 0) {
    $electronicData[] = [
        'mode'       => $awareness->outreach_other ?? 'Other',
        'activities' => $awareness->outreach_activities ?? 0,
        'topics'     => $awareness->outreach_topics ?? '-',
    ];
}

// 7d. Training
$trainingData = [];

if (($awareness->trainings ?? 0) > 0) {
    $trainingData[] = [
        'department'           => 'Social Welfare Department',
        'number_of_trainings'  => (int) ($awareness->trainings ?? 0),
        'subject'              => $awareness->training_subject ?? '-',
        'own_officers'         => (int) ($awareness->internal_officers_trained ?? 0),
        'other_officers'       => (int) ($awareness->external_officers_trained ?? 0),
        'own_funds'            => (int) ($awareness->government_funds ?? 0),
        'sponsors'             => $awareness->sponsors ?? '-',
        'external_funds'       => ($awareness->ngo_funds ?? 'No') === 'Yes' ? 1 : 0, // ✅ numeric
    ];
}


// } end for these 7a 

        // Gair-zaroori (Extra) Tables jo Blade file mein mojood hain
        $categories3 = [];
        $categories4 = [];
        $categories6 = [];
        $categories8 = [];
        $categories9 = [];
        $categories10 = [];
        $categories_helpline = [];
        $categories_coordination = [];
        $categories_functioning = [];

        // 6. Return view
        return view('tip-form.tip-quarterly-report', compact(
            'province',
            'year',
            'quarter',
            'actualStatsId',
            'awarenessSessions',
            'electronicData',
             'trainingData',

            // Zaroori sections (aap ki image wale)
            'categories',
            'categories5',
            'categories7',
            'categories11',
            'categories12',
            'categories13',
            'categories14',
            'categories15',
            'categories16',
            'categories_pamphlets',

            // Gair-zaroori sections (taake Blade error na de)
            'categories3',
            'categories4',
            'categories6',
            'categories8',
            'categories9',
            'categories10',
            'categories_helpline',
            'categories_coordination',
            'categories_functioning'
        ));
    }

    public function exportExcel(Request $request)
    {
        // 1. Get Logged-in User's District
        $user = Auth::user();
        if (!$user) {
            return redirect('login');
        }
        $userDistrict = $user->district; // jese "Lahore"

        // 2. Get the Main Report ID (Filtered by District)
        $statsId = $request->get('stats_id');
        $mainRecord = null;

        $query = ProtectionStatistic::where('admitted', $userDistrict);

        if ($statsId) {
            $mainRecord = $query->find($statsId);
        } else {
            $mainRecord = $query->latest()->first();
        }

        // 3. Fetch All Related Data
        // Agar record nahi mila ($mainRecord null hai), to $actualStatsId bhi null hoga
        $actualStatsId = $mainRecord->id ?? null;

        $victimData   = ProtectionVictim::where('protection_statistics_id', $actualStatsId)->firstOrNew();
        $referralData = ReferralVictim::where('protection_statistics_id', $actualStatsId)->firstOrNew();
        $serviceData  = ProvidedService::where('protection_statistics_id', $actualStatsId)->firstOrNew();
        $laborData    = LaborVictim::where('protection_statistics_id', $actualStatsId)->firstOrNew();
        $somData      = ProtectionSom::where('protection_statistics_id', $actualStatsId)->firstOrNew();
       

        // 4. Prepare Header Info (Null-safe)
        $province = $mainRecord->admitted ?? $userDistrict ?? 'N/A';
        $year     = $mainRecord->year ?? date('Y');
        $quarter  = $mainRecord->month ?? 'N/A';

        // 5. Build Arrays for Blade File

        // TABLE 2a.(2) -> $categories
        $categories = [
            'Men' => [
                'sex_tip'     => $victimData->men_sex_tip ?? 0,
                'labour_tip'  => $victimData->men_labor_tip ?? 0,
                'unspecified' => $victimData->men_unspecified_tip ?? 0,
                'total'       => ($victimData->men_sex_tip ?? 0) + ($victimData->men_labor_tip ?? 0) + ($victimData->men_unspecified_tip ?? 0),
            ],
            'Women' => [
                'sex_tip'     => $victimData->women_sex_tip ?? 0,
                'labour_tip'  => $victimData->women_labor_tip ?? 0,
                'unspecified' => $victimData->women_unspecified_tip ?? 0,
                'total'       => ($victimData->women_sex_tip ?? 0) + ($victimData->women_labor_tip ?? 0) + ($victimData->women_unspecified_tip ?? 0),
            ],
            'Boys (under 18)' => [
                'sex_tip'     => $victimData->boys_sex_tip ?? 0,
                'labour_tip'  => $victimData->boys_labor_tip ?? 0,
                'unspecified' => $victimData->boys_unspecified_tip ?? 0,
                'total'       => ($victimData->boys_sex_tip ?? 0) + ($victimData->boys_labor_tip ?? 0) + ($victimData->boys_unspecified_tip ?? 0),
            ],
            'Girls (under 18)' => [
                'sex_tip'     => $victimData->girls_sex_tip ?? 0,
                'labour_tip'  => $victimData->girls_labor_tip ?? 0,
                'unspecified' => $victimData->girls_unspecified_tip ?? 0,
                'total'       => ($victimData->girls_sex_tip ?? 0) + ($victimData->girls_labor_tip ?? 0) + ($victimData->girls_unspecified_tip ?? 0),
            ],
            'LGBTQ1+ persons' => [
                'sex_tip'     => $victimData->lgbtq_sex_tip ?? 0,
                'labour_tip'  => $victimData->lgbtq_labor_tip ?? 0,
                'unspecified' => $victimData->lgbtq_unspecified_tip ?? 0,
                'total'       => ($victimData->lgbtq_sex_tip ?? 0) + ($victimData->lgbtq_labor_tip ?? 0) + ($victimData->lgbtq_unspecified_tip ?? 0),
            ],
            'Foreign nationals (if available, from what countries?)' => [
                'sex_tip'     => $victimData->foreign_sex_tip ?? 0,
                'labour_tip'  => $victimData->foreign_labor_tip ?? 0,
                'unspecified' => $victimData->foreign_unspecified_tip ?? 0,
                'total'       => ($victimData->foreign_sex_tip ?? 0) + ($victimData->foreign_labor_tip ?? 0) + ($victimData->foreign_unspecified_tip ?? 0),
            ],
            'Host country nationals (in country)' => [
                'sex_tip'     => $victimData->host_sex_tip ?? 0,
                'labour_tip'  => $victimData->host_labor_tip ?? 0,
                'unspecified' => $victimData->host_unspecified_tip ?? 0,
                'total'       => ($victimData->host_sex_tip ?? 0) + ($victimData->host_labor_tip ?? 0) + ($victimData->host_unspecified_tip ?? 0),
            ],
        ];
            //  dd($categories);
        // TABLE 2b.(3) -> $categories5
        $categories5 = [
            'Overall Total' => [
                'sex_tip'     => $referralData->total_sex_tip_referred ?? 0,
                'labour_tip'  => $referralData->total_labor_tip_referred ?? 0,
                'unspecified' => $referralData->total_unspecified_tip_referred ?? 0,
                'total'       => ($referralData->total_sex_tip_referred ?? 0) + ($referralData->total_labor_tip_referred ?? 0) + ($referralData->total_unspecified_tip_referred ?? 0),
            ],
            'Men' => [
                'sex_tip'     => $referralData->men_sex_tip_referred ?? 0,
                'labour_tip'  => $referralData->men_labor_tip_referred ?? 0,
                'unspecified' => $referralData->men_unspecified_tip_referred ?? 0,
                'total'       => ($referralData->men_sex_tip_referred ?? 0) + ($referralData->men_labor_tip_referred ?? 0) + ($referralData->men_unspecified_tip_referred ?? 0),
            ],
            'Women' => [
                'sex_tip'     => $referralData->women_sex_tip_referred ?? 0,
                'labour_tip'  => $referralData->women_labor_tip_referred ?? 0,
                'unspecified' => $referralData->women_unspecified_tip_referred ?? 0,
                'total'       => ($referralData->women_sex_tip_referred ?? 0) + ($referralData->women_labor_tip_referred ?? 0) + ($referralData->women_unspecified_tip_referred ?? 0),
            ],
            'Boys (under 18)' => [
                'sex_tip'     => $referralData->boys_sex_tip_referred ?? 0,
                'labour_tip'  => $referralData->boys_labor_tip_referred ?? 0,
                'unspecified' => $referralData->boys_unspecified_tip_referred ?? 0,
                'total'       => ($referralData->boys_sex_tip_referred ?? 0) + ($referralData->boys_labor_tip_referred ?? 0) + ($referralData->boys_unspecified_tip_referred ?? 0),
            ],
            'Girls (under 18)' => [
                'sex_tip'     => $referralData->girls_sex_tip_referred ?? 0,
                'labour_tip'  => $referralData->girls_labor_tip_referred ?? 0,
                'unspecified' => $referralData->girls_unspecified_tip_referred ?? 0,
                'total'       => ($referralData->girls_sex_tip_referred ?? 0) + ($referralData->girls_labor_tip_referred ?? 0) + ($referralData->girls_unspecified_tip_referred ?? 0),
            ],
            'LGBTQ1+ persons' => [
                'sex_tip'     => $referralData->lgbtqi_sex_tip_referred ?? 0,
                'labour_tip'  => $referralData->lgbtqi_labor_tip_referred ?? 0,
                'unspecified' => $referralData->lgbtqi_unspecified_tip_referred ?? 0,
                'total'       => ($referralData->lgbtqi_sex_tip_referred ?? 0) + ($referralData->lgbtqi_labor_tip_referred ?? 0) + ($referralData->lgbtqi_unspecified_tip_referred ?? 0),
            ],
            'Foreign nationals' => [
                'sex_tip'     => $referralData->foreign_sex_tip_referred ?? 0,
                'labour_tip'  => $referralData->foreign_labor_tip_referred ?? 0,
                'unspecified' => $referralData->foreign_unspecified_tip_referred ?? 0,
                'total'       => ($referralData->foreign_sex_tip_referred ?? 0) + ($referralData->foreign_labor_tip_referred ?? 0) + ($referralData->foreign_unspecified_tip_referred ?? 0),
            ],
            'Host country nationals (in country)' => [
                'sex_tip'     => $referralData->host_sex_tip_referred ?? 0,
                'labour_tip'  => $referralData->host_labor_tip_referred ?? 0,
                'unspecified' => $referralData->host_unspecified_tip_referred ?? 0,
                'total'       => ($referralData->host_sex_tip_referred ?? 0) + ($referralData->host_labor_tip_referred ?? 0) + ($referralData->host_unspecified_tip_referred ?? 0),
            ],
            'Host country nationals (abroad, e.g., by consular services)' => [
                'sex_tip' => 0, 'labour_tip' => 0, 'unspecified' => 0, 'total' => 0
            ],
        ];

        // TABLE 2.c (1) -> $categories7
        $categories7 = [
            'Overall Total' => [
                'sex_tip'     => $serviceData->total_sex_tip ?? 0,
                'labour_tip'  => $serviceData->total_labor_tip ?? 0,
                'unspecified' => $serviceData->total_unspecified_tip ?? 0,
                'total'       => ($serviceData->total_sex_tip ?? 0) + ($serviceData->total_labor_tip ?? 0) + ($serviceData->total_unspecified_tip ?? 0),
            ],
             'Men' => [
                'sex_tip'     => $serviceData->men_sex_tip ?? 0,
                'labour_tip'  => $serviceData->men_labor_tip ?? 0,
                'unspecified' => $serviceData->men_unspecified_tip ?? 0,
                'total'       => ($serviceData->men_sex_tip ?? 0) + ($serviceData->men_labor_tip ?? 0) + ($serviceData->men_unspecified_tip ?? 0),
            ],
            'Women' => [
                'sex_tip'     => $serviceData->women_sex_tip ?? 0,
                'labour_tip'  => $serviceData->women_labor_tip ?? 0,
                'unspecified' => $serviceData->women_unspecified_tip ?? 0,
                'total'       => ($serviceData->women_sex_tip ?? 0) + ($serviceData->women_labor_tip ?? 0) + ($serviceData->women_unspecified_tip ?? 0),
            ],
            'Boys (under 18)' => [
                'sex_tip'     => $serviceData->boys_sex_tip ?? 0,
                'labour_tip'  => $serviceData->boys_labor_tip ?? 0,
                'unspecified' => $serviceData->boys_unspecified_tip ?? 0,
                'total'       => ($serviceData->boys_sex_tip ?? 0) + ($serviceData->boys_labor_tip ?? 0) + ($serviceData->boys_unspecified_tip ?? 0),
            ],
            'Girls (under 18)' => [
                'sex_tip'     => $serviceData->girls_sex_tip ?? 0,
                'labour_tip'  => $serviceData->girls_labor_tip ?? 0,
                'unspecified' => $serviceData->girls_unspecified_tip ?? 0,
                'total'       => ($serviceData->girls_sex_tip ?? 0) + ($serviceData->girls_labor_tip ?? 0) + ($serviceData->girls_unspecified_tip ?? 0),
            ],
            'LGBTQ1+ persons' => [
                'sex_tip'     => $serviceData->lgbtq_sex_tip ?? 0,
                'labour_tip'  => $serviceData->lgbtq_labor_tip ?? 0,
                'unspecified' => $serviceData->lgbtq_unspecified_tip ?? 0,
                'total'       => ($serviceData->lgbtq_sex_tip ?? 0) + ($serviceData->lgbtq_labor_tip ?? 0) + ($serviceData->lgbtq_unspecified_tip ?? 0),
            ],
            'Foreign nationals (if available, from what countries?)' => [
                'sex_tip'     => $serviceData->foreign_sex_tip ?? 0,
                'labour_tip'  => $serviceData->foreign_labor_tip ?? 0,
                'unspecified' => $serviceData->foreign_unspecified_tip ?? 0,
                'total'       => ($serviceData->foreign_sex_tip ?? 0) + ($serviceData->foreign_labor_tip ?? 0) + ($serviceData->foreign_unspecified_tip ?? 0),
            ],
            'Host country nationals (in country)' => [
                'sex_tip'     => $serviceData->host_sex_tip ?? 0,
                'labour_tip'  => $serviceData->host_labor_tip ?? 0,
                'unspecified' => $serviceData->host_unspecified_tip ?? 0,
                'total'       => ($serviceData->host_sex_tip ?? 0) + ($serviceData->host_labor_tip ?? 0) + ($serviceData->host_unspecified_tip ?? 0),
            ],
            'Host country nationals (abroad, e.g., by consular services; if available, in what countries?)' => [
                'sex_tip' => 0, 'labour_tip' => 0, 'unspecified' => 0, 'total' => 0
            ],
        ];

        // TABLE 2.c (5) Sex -> $categories11
        $categories11 = [
            'Overall Total' => [
                'accommodation' => $serviceData->total_sex_tip_accommodation ?? 0,
                'psychological_aid' => $serviceData->total_sex_tip_psychological ?? 0,
                'legal_aid' => $serviceData->total_sex_tip_legal ?? 0,
                'medical' => $serviceData->total_sex_tip_medical ?? 0,
                'financial' => $serviceData->total_sex_tip_financial ?? 0,
                'education' => $serviceData->total_sex_tip_educational ?? 0,
                'transportation' => $serviceData->total_sex_tip_transportation ?? 0,
                'any_other' => $serviceData->total_sex_tip_other ?? 0,
                'total' => ($serviceData->total_sex_tip_accommodation ?? 0) + ($serviceData->total_sex_tip_psychological ?? 0) + ($serviceData->total_sex_tip_legal ?? 0) + ($serviceData->total_sex_tip_medical ?? 0) + ($serviceData->total_sex_tip_financial ?? 0) + ($serviceData->total_sex_tip_educational ?? 0) + ($serviceData->total_sex_tip_transportation ?? 0) + ($serviceData->total_sex_tip_other ?? 0),
            ],
            'Men' => [
                'accommodation' => $serviceData->men_sex_tip_accommodation ?? 0,
                'psychological_aid' => $serviceData->men_sex_tip_psychological ?? 0,
                'legal_aid' => $serviceData->men_sex_tip_legal ?? 0,
                'medical' => $serviceData->men_sex_tip_medical ?? 0,
                'financial' => $serviceData->men_sex_tip_financial ?? 0,
                'education' => $serviceData->men_sex_tip_educational ?? 0,
                'transportation' => $serviceData->men_sex_tip_transportation ?? 0,
                'any_other' => $serviceData->men_sex_tip_other ?? 0,
                'total' => ($serviceData->men_sex_tip_accommodation ?? 0) + ($serviceData->men_sex_tip_psychological ?? 0) + ($serviceData->men_sex_tip_legal ?? 0) + ($serviceData->men_sex_tip_medical ?? 0) + ($serviceData->men_sex_tip_financial ?? 0) + ($serviceData->men_sex_tip_educational ?? 0) + ($serviceData->men_sex_tip_transportation ?? 0) + ($serviceData->men_sex_tip_other ?? 0),
            ],
            'Women' => [
                'accommodation' => $serviceData->women_sex_tip_accommodation ?? 0,
                'psychological_aid' => $serviceData->women_sex_tip_psychological ?? 0,
                'legal_aid' => $serviceData->women_sex_tip_legal ?? 0,
                'medical' => $serviceData->women_sex_tip_medical ?? 0,
                'financial' => $serviceData->women_sex_tip_financial ?? 0,
                'education' => $serviceData->women_sex_tip_educational ?? 0,
                'transportation' => $serviceData->women_sex_tip_transportation ?? 0,
                'any_other' => $serviceData->women_sex_tip_other ?? 0,
                'total' => ($serviceData->women_sex_tip_accommodation ?? 0) + ($serviceData->women_sex_tip_psychological ?? 0) + ($serviceData->women_sex_tip_legal ?? 0) + ($serviceData->women_sex_tip_medical ?? 0) + ($serviceData->women_sex_tip_financial ?? 0) + ($serviceData->women_sex_tip_educational ?? 0) + ($serviceData->women_sex_tip_transportation ?? 0) + ($serviceData->women_sex_tip_other ?? 0),
            ],
            'Boys (under 18)' => [
                'accommodation' => $serviceData->boys_sex_tip_accommodation ?? 0,
                'psychological_aid' => $serviceData->boys_sex_tip_psychological ?? 0,
                'legal_aid' => $serviceData->boys_sex_tip_legal ?? 0,
                'medical' => $serviceData->boys_sex_tip_medical ?? 0,
                'financial' => $serviceData->boys_sex_tip_financial ?? 0,
                'education' => $serviceData->boys_sex_tip_educational ?? 0,
                'transportation' => $serviceData->boys_sex_tip_transportation ?? 0,
                'any_other' => $serviceData->boys_sex_tip_other ?? 0,
                'total' => ($serviceData->boys_sex_tip_accommodation ?? 0) + ($serviceData->boys_sex_tip_psychological ?? 0) + ($serviceData->boys_sex_tip_legal ?? 0) + ($serviceData->boys_sex_tip_medical ?? 0) + ($serviceData->boys_sex_tip_financial ?? 0) + ($serviceData->boys_sex_tip_educational ?? 0) + ($serviceData->boys_sex_tip_transportation ?? 0) + ($serviceData->boys_sex_tip_other ?? 0),
            ],
            'Girls (under 18)' => [
                'accommodation' => $serviceData->girls_sex_tip_accommodation ?? 0,
                'psychological_aid' => $serviceData->girls_sex_tip_psychological ?? 0,
                'legal_aid' => $serviceData->girls_sex_tip_legal ?? 0,
                'medical' => $serviceData->girls_sex_tip_medical ?? 0,
                'financial' => $serviceData->girls_sex_tip_financial ?? 0,
                'education' => $serviceData->girls_sex_tip_educational ?? 0,
                'transportation' => $serviceData->girls_sex_tip_transportation ?? 0,
                'any_other' => $serviceData->girls_sex_tip_other ?? 0,
                'total' => ($serviceData->girls_sex_tip_accommodation ?? 0) + ($serviceData->girls_sex_tip_psychological ?? 0) + ($serviceData->girls_sex_tip_legal ?? 0) + ($serviceData->girls_sex_tip_medical ?? 0) + ($serviceData->girls_sex_tip_financial ?? 0) + ($serviceData->girls_sex_tip_educational ?? 0) + ($serviceData->girls_sex_tip_transportation ?? 0) + ($serviceData->girls_sex_tip_other ?? 0),
            ],
            'LGBTQ1+ persons' => [
                'accommodation' => $serviceData->lgbtqi_sex_tip_accommodation ?? 0,
                'psychological_aid' => $serviceData->lgbtqi_sex_tip_psychological ?? 0,
                'legal_aid' => $serviceData->lgbtqi_sex_tip_legal ?? 0,
                'medical' => $serviceData->lgbtqi_sex_tip_medical ?? 0,
                'financial' => $serviceData->lgbtqi_sex_tip_financial ?? 0,
                'education' => $serviceData->lgbtqi_sex_tip_educational ?? 0,
                'transportation' => $serviceData->lgbtqi_sex_tip_transportation ?? 0,
                'any_other' => $serviceData->lgbtqi_sex_tip_other ?? 0,
                'total' => ($serviceData->lgbtqi_sex_tip_accommodation ?? 0) + ($serviceData->lgbtqi_sex_tip_psychological ?? 0) + ($serviceData->lgbtqi_sex_tip_legal ?? 0) + ($serviceData->lgbtqi_sex_tip_medical ?? 0) + ($serviceData->lgbtqi_sex_tip_financial ?? 0) + ($serviceData->lgbtqi_sex_tip_educational ?? 0) + ($serviceData->lgbtqi_sex_tip_transportation ?? 0) + ($serviceData->lgbtqi_sex_tip_other ?? 0),
            ],
            'Foreign nationals' => [
                'accommodation' => $serviceData->foreign_sex_tip_accommodation ?? 0,
                'psychological_aid' => $serviceData->foreign_sex_tip_psychological ?? 0,
                'legal_aid' => $serviceData->foreign_sex_tip_legal ?? 0,
                'medical' => $serviceData->foreign_sex_tip_medical ?? 0,
                'financial' => $serviceData->foreign_sex_tip_financial ?? 0,
                'education' => $serviceData->foreign_sex_tip_educational ?? 0,
                'transportation' => $serviceData->foreign_sex_tip_transportation ?? 0,
                'any_other' => $serviceData->foreign_sex_tip_other ?? 0,
                'total' => ($serviceData->foreign_sex_tip_accommodation ?? 0) + ($serviceData->foreign_sex_tip_psychological ?? 0) + ($serviceData->foreign_sex_tip_legal ?? 0) + ($serviceData->foreign_sex_tip_medical ?? 0) + ($serviceData->foreign_sex_tip_financial ?? 0) + ($serviceData->foreign_sex_tip_educational ?? 0) + ($serviceData->foreign_sex_tip_transportation ?? 0) + ($serviceData->foreign_sex_tip_other ?? 0),
            ],
            'Host country nationals (in country)' => [
                'accommodation' => $serviceData->host_sex_tip_accommodation ?? 0,
                'psychological_aid' => $serviceData->host_sex_tip_psychological ?? 0,
                'legal_aid' => $serviceData->host_sex_tip_legal ?? 0,
                'medical' => $serviceData->host_sex_tip_medical ?? 0,
                'financial' => $serviceData->host_sex_tip_financial ?? 0,
                'education' => $serviceData->host_sex_tip_educational ?? 0,
                'transportation' => $serviceData->host_sex_tip_transportation ?? 0,
                'any_other' => $serviceData->host_sex_tip_other ?? 0,
                'total' => ($serviceData->host_sex_tip_accommodation ?? 0) + ($serviceData->host_sex_tip_psychological ?? 0) + ($serviceData->host_sex_tip_legal ?? 0) + ($serviceData->host_sex_tip_medical ?? 0) + ($serviceData->host_sex_tip_financial ?? 0) + ($serviceData->host_sex_tip_educational ?? 0) + ($serviceData->host_sex_tip_transportation ?? 0) + ($serviceData->host_sex_tip_other ?? 0),
            ],
            'Host country nationals (abroad, e.g., by consular services)' => [
                'accommodation' => 0, 'psychological_aid' => 0, 'legal_aid' => 0, 'medical' => 0, 'financial' => 0, 'education' => 0, 'transportation' => 0, 'any_other' => 0, 'total' => 0
            ],
        ];

        // TABLE 2.c (5) Labour -> $categories12
        $categories12 = [
            'Overall Total' => [
                'accommodation' => $laborData->labor_total_accommodation ?? 0,
                'psychological_aid' => $laborData->labor_total_psychological ?? 0,
                'legal_aid' => $laborData->labor_total_legal ?? 0,
                'medical' => $laborData->labor_total_medical ?? 0,
                'financial' => $laborData->labor_total_financial ?? 0,
                'education' => $laborData->labor_total_educational ?? 0,
                'transportation' => $laborData->labor_total_transportation ?? 0,
                'any_other' => $laborData->labor_total_other ?? 0,
                'total' => ($laborData->labor_total_accommodation ?? 0) + ($laborData->labor_total_psychological ?? 0) + ($laborData->labor_total_legal ?? 0) + ($laborData->labor_total_medical ?? 0) + ($laborData->labor_total_financial ?? 0) + ($laborData->labor_total_educational ?? 0) + ($laborData->labor_total_transportation ?? 0) + ($laborData->labor_total_other ?? 0),
            ],
            'Men' => [
                'accommodation' => $laborData->labor_men_accommodation ?? 0,
                'psychological_aid' => $laborData->labor_men_psychological ?? 0,
                'legal_aid' => $laborData->labor_men_legal ?? 0,
                'medical' => $laborData->labor_men_medical ?? 0,
                'financial' => $laborData->labor_men_financial ?? 0,
                'education' => $laborData->labor_men_educational ?? 0,
                'transportation' => $laborData->labor_men_transportation ?? 0,
                'any_other' => $laborData->labor_men_other ?? 0,
                'total' => ($laborData->labor_men_accommodation ?? 0) + ($laborData->labor_men_psychological ?? 0) + ($laborData->labor_men_legal ?? 0) + ($laborData->labor_men_medical ?? 0) + ($laborData->labor_men_financial ?? 0) + ($laborData->labor_men_educational ?? 0) + ($laborData->labor_men_transportation ?? 0) + ($laborData->labor_men_other ?? 0),
            ],
            'Women' => [
                'accommodation' => $laborData->labor_women_accommodation ?? 0,
                'psychological_aid' => $laborData->labor_women_psychological ?? 0,
                'legal_aid' => $laborData->labor_women_legal ?? 0,
                'medical' => $laborData->labor_women_medical ?? 0,
                'financial' => $laborData->labor_women_financial ?? 0,
                'education' => $laborData->labor_women_educational ?? 0,
                'transportation' => $laborData->labor_women_transportation ?? 0,
                'any_other' => $laborData->labor_women_other ?? 0,
                'total' => ($laborData->labor_women_accommodation ?? 0) + ($laborData->labor_women_psychological ?? 0) + ($laborData->labor_women_legal ?? 0) + ($laborData->labor_women_medical ?? 0) + ($laborData->labor_women_financial ?? 0) + ($laborData->labor_women_educational ?? 0) + ($laborData->labor_women_transportation ?? 0) + ($laborData->labor_women_other ?? 0),
            ],
            'Boys (under 18)' => [
                'accommodation' => $laborData->labor_boys_accommodation ?? 0,
                'psychological_aid' => $laborData->labor_boys_psychological ?? 0,
                'legal_aid' => $laborData->labor_boys_legal ?? 0,
                'medical' => $laborData->labor_boys_medical ?? 0,
                'financial' => $laborData->labor_boys_financial ?? 0,
                'education' => $laborData->labor_boys_educational ?? 0,
                'transportation' => $laborData->labor_boys_transportation ?? 0,
                'any_other' => $laborData->labor_boys_other ?? 0,
                'total' => ($laborData->labor_boys_accommodation ?? 0) + ($laborData->labor_boys_psychological ?? 0) + ($laborData->labor_boys_legal ?? 0) + ($laborData->labor_boys_medical ?? 0) + ($laborData->labor_boys_financial ?? 0) + ($laborData->labor_boys_educational ?? 0) + ($laborData->labor_boys_transportation ?? 0) + ($laborData->labor_boys_other ?? 0),
            ],
            'Girls (under 18)' => [
                'accommodation' => $laborData->labor_girls_accommodation ?? 0,
                'psychological_aid' => $laborData->labor_girls_psychological ?? 0,
                'legal_aid' => $laborData->labor_girls_legal ?? 0,
                'medical' => $laborData->labor_girls_medical ?? 0,
                'financial' => $laborData->labor_girls_financial ?? 0,
                'education' => $laborData->labor_girls_educational ?? 0,
                'transportation' => $laborData->labor_girls_transportation ?? 0,
                'any_other' => $laborData->labor_girls_other ?? 0,
                'total' => ($laborData->labor_girls_accommodation ?? 0) + ($laborData->labor_girls_psychological ?? 0) + ($laborData->labor_girls_legal ?? 0) + ($laborData->labor_girls_medical ?? 0) + ($laborData->labor_girls_financial ?? 0) + ($laborData->labor_girls_educational ?? 0) + ($laborData->labor_girls_transportation ?? 0) + ($laborData->labor_girls_other ?? 0),
            ],
            'LGBTQ1+ persons' => [
                'accommodation' => $laborData->labor_lgbtqi_accommodation ?? 0,
                'psychological_aid' => $laborData->labor_lgbtqi_psychological ?? 0,
                'legal_aid' => $laborData->labor_lgbtqi_legal ?? 0,
                'medical' => $laborData->labor_lgbtqi_medical ?? 0,
                'financial' => $laborData->labor_lgbtqi_financial ?? 0,
                'education' => $laborData->labor_lgbtqi_educational ?? 0,
                'transportation' => $laborData->labor_lgbtqi_transportation ?? 0,
                'any_other' => $laborData->labor_lgbtqi_other ?? 0,
                'total' => ($laborData->labor_lgbtqi_accommodation ?? 0) + ($laborData->labor_lgbtqi_psychological ?? 0) + ($laborData->labor_lgbtqi_legal ?? 0) + ($laborData->labor_lgbtqi_medical ?? 0) + ($laborData->labor_lgbtqi_financial ?? 0) + ($laborData->labor_lgbtqi_educational ?? 0) + ($laborData->labor_lgbtqi_transportation ?? 0) + ($laborData->labor_lgbtqi_other ?? 0),
            ],
            'Foreign nationals' => [
                'accommodation' => $laborData->labor_foreign_accommodation ?? 0,
                'psychological_aid' => $laborData->labor_foreign_psychological ?? 0,
                'legal_aid' => $laborData->labor_foreign_legal ?? 0,
                'medical' => $laborData->labor_foreign_medical ?? 0,
                'financial' => $laborData->labor_foreign_financial ?? 0,
                'education' => $laborData->labor_foreign_educational ?? 0,
                'transportation' => $laborData->labor_foreign_transportation ?? 0,
                'any_other' => $laborData->labor_foreign_other ?? 0,
                'total' => ($laborData->labor_foreign_accommodation ?? 0) + ($laborData->labor_foreign_psychological ?? 0) + ($laborData->labor_foreign_legal ?? 0) + ($laborData->labor_foreign_medical ?? 0) + ($laborData->labor_foreign_financial ?? 0) + ($laborData->labor_foreign_educational ?? 0) + ($laborData->labor_foreign_transportation ?? 0) + ($laborData->labor_foreign_other ?? 0),
            ],
            'Host country nationals (in country)' => [
                'accommodation' => $laborData->labor_host_accommodation ?? 0,
                'psychological_aid' => $laborData->labor_host_psychological ?? 0,
                'legal_aid' => $laborData->labor_host_legal ?? 0,
                'medical' => $laborData->labor_host_medical ?? 0,
                'financial' => $laborData->labor_host_financial ?? 0,
                'education' => $laborData->labor_host_educational ?? 0,
                'transportation' => $laborData->labor_host_transportation ?? 0,
                'any_other' => $laborData->labor_host_other ?? 0,
                'total' => ($laborData->labor_host_accommodation ?? 0) + ($laborData->labor_host_psychological ?? 0) + ($laborData->labor_host_legal ?? 0) + ($laborData->labor_host_medical ?? 0) + ($laborData->labor_host_financial ?? 0) + ($laborData->labor_host_educational ?? 0) + ($laborData->labor_host_transportation ?? 0) + ($laborData->labor_host_other ?? 0),
            ],
            'Host country nationals (abroad, e.g., by consular services)' => [
                'accommodation' => 0, 'psychological_aid' => 0, 'legal_aid' => 0, 'medical' => 0, 'financial' => 0, 'education' => 0, 'transportation' => 0, 'any_other' => 0, 'total' => 0
            ],
        ];

        // TABLE 2d.(1) -> $categories13
        $categories13 = [
            'Overall Total' => [
                'sex_tip'     => $mainRecord->total_sex_tip_protected ?? 0,
                'labour_tip'  => $mainRecord->total_labor_tip_protected ?? 0,
                'unspecified' => $mainRecord->total_unspecified_tip_protected ?? 0,
                'total'       => ($mainRecord->total_sex_tip_protected ?? 0) + ($mainRecord->total_labor_tip_protected ?? 0) + ($mainRecord->total_unspecified_tip_protected ?? 0),
            ],
            'Men' => [
                'sex_tip'     => $mainRecord->men_sex_tip_protected ?? 0,
                'labour_tip'  => $mainRecord->men_labor_tip_protected ?? 0,
                'unspecified' => $mainRecord->men_unspecified_tip_protected ?? 0,
                'total'       => ($mainRecord->men_sex_tip_protected ?? 0) + ($mainRecord->men_labor_tip_protected ?? 0) + ($mainRecord->men_unspecified_tip_protected ?? 0),
            ],
            'Women' => [
                'sex_tip'     => $mainRecord->women_sex_tip_protected ?? 0,
                'labour_tip'  => $mainRecord->women_labor_tip_protected ?? 0,
                'unspecified' => $mainRecord->women_unspecified_tip_protected ?? 0,
                'total'       => ($mainRecord->women_sex_tip_protected ?? 0) + ($mainRecord->women_labor_tip_protected ?? 0) + ($mainRecord->women_unspecified_tip_protected ?? 0),
            ],
            'Boys (under 18)' => [
                'sex_tip'     => $mainRecord->boys_sex_tip_protected ?? 0,
                'labour_tip'  => $mainRecord->boys_labor_tip_protected ?? 0,
                'unspecified' => $mainRecord->boys_unspecified_tip_protected ?? 0,
                'total'       => ($mainRecord->boys_sex_tip_protected ?? 0) + ($mainRecord->boys_labor_tip_protected ?? 0) + ($mainRecord->boys_unspecified_tip_protected ?? 0),
            ],
            'Girls (under 18)' => [
                'sex_tip'     => $mainRecord->girls_sex_tip_protected ?? 0,
                'labour_tip'  => $mainRecord->girls_labor_tip_protected ?? 0,
                'unspecified' => $mainRecord->girls_unspecified_tip_protected ?? 0,
                'total'       => ($mainRecord->girls_sex_tip_protected ?? 0) + ($mainRecord->girls_labor_tip_protected ?? 0) + ($mainRecord->girls_unspecified_tip_protected ?? 0),
            ],
            'LGBTQ1+ persons' => [
                'sex_tip'     => $mainRecord->lgbtqi_sex_tip_protected ?? 0,
                'labour_tip'  => $mainRecord->lgbtqi_labor_tip_protected ?? 0,
                'unspecified' => $mainRecord->lgbtqi_unspecified_tip_protected ?? 0,
                'total'       => ($mainRecord->lgbtqi_sex_tip_protected ?? 0) + ($mainRecord->lgbtqi_labor_tip_protected ?? 0) + ($mainRecord->lgbtqi_unspecified_tip_protected ?? 0),
            ],
            'Foreign nationals (if available, from what countries?)' => [
                'sex_tip'     => $mainRecord->foreign_sex_tip_protected ?? 0,
                'labour_tip'  => $mainRecord->foreign_labor_tip_protected ?? 0,
                'unspecified' => $mainRecord->foreign_unspecified_tip_protected ?? 0,
                'total'       => ($mainRecord->foreign_sex_tip_protected ?? 0) + ($mainRecord->foreign_labor_tip_protected ?? 0) + ($mainRecord->foreign_unspecified_tip_protected ?? 0),
            ],
            'Host country nationals (in country)' => [
                'sex_tip'     => $mainRecord->host_sex_tip_protected ?? 0,
                'labour_tip'  => $mainRecord->host_labor_tip_protected ?? 0,
                'unspecified' => $mainRecord->host_unspecified_tip_protected ?? 0,
                'total'       => ($mainRecord->host_sex_tip_protected ?? 0) + ($mainRecord->host_labor_tip_protected ?? 0) + ($mainRecord->host_unspecified_tip_protected ?? 0),
            ],
            'Host country nationals (abroad, e.g., by consular services; if available, in what countries?)' => [
                'sex_tip' => 0, 'labour_tip' => 0, 'unspecified' => 0, 'total' => 0
            ],
        ];

        // TABLE 2d.(2) -> $categories14
        $categories14 = [
            'Overall Total' => [
                'sex_tip'     => $somData->total_sex_som_protected ?? 0,
                'labour_tip'  => $somData->total_labor_som_protected ?? 0,
                'unspecified' => $somData->total_unspecified_som_protected ?? 0,
                'total'       => ($somData->total_sex_som_protected ?? 0) + ($somData->total_labor_som_protected ?? 0) + ($somData->total_unspecified_som_protected ?? 0),
            ],
            'Men' => [
                'sex_tip'     => $somData->men_sex_som_protected ?? 0,
                'labour_tip'  => $somData->men_labor_som_protected ?? 0,
                'unspecified' => $somData->men_unspecified_som_protected ?? 0,
                'total'       => ($somData->men_sex_som_protected ?? 0) + ($somData->men_labor_som_protected ?? 0) + ($somData->men_unspecified_som_protected ?? 0),
            ],
            'Women' => [
                'sex_tip'     => $somData->women_sex_som_protected ?? 0,
                'labour_tip'  => $somData->women_labor_som_protected ?? 0,
                'unspecified' => $somData->women_unspecified_som_protected ?? 0,
                'total'       => ($somData->women_sex_som_protected ?? 0) + ($somData->women_labor_som_protected ?? 0) + ($somData->women_unspecified_som_protected ?? 0),
            ],
            'Boys (under 18)' => [
                'sex_tip'     => $somData->boys_sex_som_protected ?? 0,
                'labour_tip'  => $somData->boys_labor_som_protected ?? 0,
                'unspecified' => $somData->boys_unspecified_som_protected ?? 0,
                'total'       => ($somData->boys_sex_som_protected ?? 0) + ($somData->boys_labor_som_protected ?? 0) + ($somData->boys_unspecified_som_protected ?? 0),
            ],
            'Girls (under 18)' => [
                'sex_tip'     => $somData->girls_sex_som_protected ?? 0,
                'labour_tip'  => $somData->girls_labor_tip_protected ?? 0,
                'unspecified' => $somData->girls_unspecified_som_protected ?? 0,
                'total'       => ($somData->girls_sex_som_protected ?? 0) + ($somData->girls_labor_tip_protected ?? 0) + ($somData->girls_unspecified_som_protected ?? 0),
            ],
            'LGBTQ1+ persons' => [
                'sex_tip'     => $somData->lgbtqi_sex_som_protected ?? 0,
                'labour_tip'  => $somData->lgbtqi_labor_tip_protected ?? 0,
                'unspecified' => $somData->lgbtqi_unspecified_tip_protected ?? 0,
                'total'       => ($somData->lgbtqi_sex_som_protected ?? 0) + ($somData->lgbtqi_labor_tip_protected ?? 0) + ($somData->lgbtqi_unspecified_tip_protected ?? 0),
            ],
            'Foreign nationals (if available, from what countries?)' => [
                'sex_tip'     => $somData->foreign_sex_som_protected ?? 0,
                'labour_tip'  => $somData->foreign_labor_som_protected ?? 0,
                'unspecified' => $somData->foreign_unspecified_som_protected ?? 0,
                'total'       => ($somData->foreign_sex_som_protected ?? 0) + ($somData->foreign_labor_tip ?? 0) + ($somData->foreign_unspecified_som_protected ?? 0),
            ],
            'Host country nationals (in country)' => [
                'sex_tip'     => $somData->host_sex_som_protected ?? 0,
                'labour_tip'  => $somData->host_labor_som_protected ?? 0,
                'unspecified' => $somData->host_unspecified_som_protected ?? 0,
                'total'       => ($somData->host_sex_som_protected ?? 0) + ($somData->host_labor_som_protected ?? 0) + ($somData->host_unspecified_som_protected ?? 0),
            ],
            'Host country nationals (abroad, e.g., by consular services; if available, in what countries?)' => [
                'sex_tip' => 0, 'labour_tip' => 0, 'unspecified' => 0, 'total' => 0
            ],
        ];

        // TABLE 4(a) -> $categories15
        $categories15 = [
            [
                'province' => $province,
                'facility_name' => 'Social Service Facility', // Yeh field 'store' method mein nahi hai
                'helpline_number' => 'Not Provided', // Yeh field 'store' method mein nahi hai
                'male' => $provinceData->male_accommodation_capacity ?? 0,
                'female' => $provinceData->female_accommodation_capacity ?? 0,
                'boys_under_18' => $provinceData->boys_accommodation_capacity ?? 0,
                'girls_under_18' => $provinceData->girls_accommodation_capacity ?? 0,
                'lgbtq' => $provinceData->lgbtq_accommodation_capacity ?? 0,
                'accommodation' => !empty($provinceData->female_accommodation_provided) ? 'Yes' : 'No',
                'psychological_aid' => !empty($provinceData->female_psychological_provided) ? 'Yes' : 'No',
                'legal_aid' => !empty($provinceData->female_legal_aid_provided) ? 'Yes' : 'No',
                'medical' => !empty($provinceData->female_medical_aid_provided) ? 'Yes' : 'No',
                'financial' => !empty($provinceData->female_financial_aid_provided) ? 'Yes' : 'No',
                'educational' => !empty($provinceData->female_educational_aid_provided) ? 'Yes' : 'No',
                'transportation' => !empty($provinceData->female_transportation_aid_provided) ? 'Yes' : 'No',
            ],
        ];

        // TABLE 4(b) -> $categories16
        $categories16 = [
            [
                'province' => $province,
                'facility_name' => 'So', // Yeh field 'store' method mein nahi hai
                'male' => 0, // Required 'capacity' ke fields 'store' method mein nahi hain
                'female' => 0,
                'boys_under_18' => 0,
                'girls_under_18' => 0,
                'lgbtq' => 0,
                'accommodation' => !empty($provinceData->female_accommodation_required) ? 'Yes' : 'No',
                'psychological_aid' => !empty($provinceData->female_psychological_required) ? 'Yes' : 'No',
                'legal_aid' => !empty($provinceData->female_legal_required) ? 'Yes' : 'No',
                'medical' => !empty($provinceData->female_medical_required) ? 'Yes' : 'No',
                'financial' => !empty($provinceData->female_financial_required) ? 'Yes' : 'No',
                'educational' => !empty($provinceData->female_educational_required) ? 'Yes' : 'No',
                'transportation' => !empty($provinceData->female_transport_required) ? 'Yes' : 'No',
                'any_other' => !empty($provinceData->female_other_required) ? 'Yes' : 'No',
            ],
        ];

        // TABLE 7(b) -> $categories_pamphlets
        $categories_pamphlets = [
            [
                'province' => $province,
                'urdu' => $awarenessData->urdu_pamphlets ?? 0,
                'english' => $awarenessData->english_pamphlets ?? 0,
                'sindhi' => 0, // 'store' method mein nahi hai
                'balochi' => 0, // 'store' method mein nahi hai
            ],
        ];

        // 7a 7c 7d
        // === GET AWARENESS DATA USING user_id (most common case) ===
$awareness = \App\Models\Awareness::where('user_id', Auth::id())->first();

if (!$awareness) {
    // Fallback: if no record, create empty object so ?? works below
    $awareness = new \stdClass();
}

// 7a. Awareness Sessions
$awarenessSessions = [];
if (($awareness->sessions ?? 0) > 0) {
    $awarenessSessions[] = [
        'province'     => $province,
        'district'     => $userDistrict,
        'mode'         => 'Physical',                    // you can add a column later if needed
        'sessions'     => $awareness->sessions ?? 0,
        'participants' => $awareness->participants ?? 0,
        'topics'       => $awareness->topics_covered ?? '-',
    ];
}

// 7c. Electronic Outreach
$electronicData = [];
if (($awareness->outreach_activities ?? 0) > 0) {
    $electronicData[] = [
        'mode'       => $awareness->outreach_other ?? 'Other',
        'activities' => $awareness->outreach_activities ?? 0,
        'topics'     => $awareness->outreach_topics ?? '-',
    ];
}

// 7d. Training
$trainingData = [];

if (($awareness->trainings ?? 0) > 0) {
    $trainingData[] = [
        'department'           => 'Social Welfare Department',
        'number_of_trainings'  => (int) ($awareness->trainings ?? 0),
        'subject'              => $awareness->training_subject ?? '-',
        'own_officers'         => (int) ($awareness->internal_officers_trained ?? 0),
        'other_officers'       => (int) ($awareness->external_officers_trained ?? 0),
        'own_funds'            => (int) ($awareness->government_funds ?? 0),
        'sponsors'             => $awareness->sponsors ?? '-',
        'external_funds'       => ($awareness->ngo_funds ?? 'No') === 'Yes' ? 1 : 0, // ✅ numeric
    ];
}


// } end for these 7a 

        // Gair-zaroori (Extra) Tables jo Blade file mein mojood hain
        $categories3 = [];
        $categories4 = [];
        $categories6 = [];
        $categories8 = [];
        $categories9 = [];
        $categories10 = [];
        $categories_helpline = [];
        $categories_coordination = [];
        $categories_functioning = [];


                        // Prepare data for export
        $exportData = compact(
            'province', 'year', 'quarter', 'actualStatsId',
            'categories', 'categories5', 'categories7', 'categories11', 'categories12',
            'categories13', 'categories14', 'categories15', 'categories16', 'categories_pamphlets',
            'awarenessSessions', 'electronicData', 'trainingData',
            'categories3', 'categories4', 'categories6', 'categories8', 'categories9', 'categories10',
            'categories_helpline', 'categories_coordination', 'categories_functioning'
        );

        // === CRITICAL FIX: Use sanitized province name ===
        $safeProvince = preg_replace('/[\/\\\\:*?"<>|]/', '_', $province);
        $filename = 'TIP_Quarterly_Report_' . $safeProvince . '_' . $year . '_Q' . $quarter . '.xlsx';

        // Use $filename here — NOT $province!
        return Excel::download(new TipQuarterlyReportExport($exportData), $filename);
    }

   public function overalltip(Request $request)
{
    // 1. Authentication check only (no district used for filtering)
    $user = Auth::user();
    if (!$user) {
        return redirect('login');
    }

    // 2. Get Main Report ID - NO district restriction
    $statsId = $request->get('stats_id');
    $query = ProtectionStatistic::query(); // All records, all districts

    if ($statsId) {
        $mainRecord = $query->find($statsId);
    } else {
        $mainRecord = $query->latest()->first(); // Latest national report
    }

    // Fallback if no record exists
    $actualStatsId = $mainRecord?->id;

    // 3. Fetch Related Data (based on selected report)
    $victimData   = ProtectionVictim::where('protection_statistics_id', $actualStatsId)->firstOrNew();
    $referralData = ReferralVictim::where('protection_statistics_id', $actualStatsId)->firstOrNew();
    $serviceData  = ProvidedService::where('protection_statistics_id', $actualStatsId)->firstOrNew();
    $laborData    = LaborVictim::where('protection_statistics_id', $actualStatsId)->firstOrNew();
    $somData      = ProtectionSom::where('protection_statistics_id', $actualStatsId)->firstOrNew();

    // 4. Header Info - National Level
    $province = $mainRecord?->admitted ?? 'Pakistan (National)';
    $year     = $mainRecord?->year ?? date('Y');
    $quarter  = $mainRecord?->month ?? 'N/A';

    // ==================== TABLE 2a.(2) Victims Identified ====================
    $categories = [
        'Men' => [
            'sex_tip'     => $victimData->men_sex_tip ?? 0,
            'labour_tip'  => $victimData->men_labor_tip ?? 0,
            'unspecified' => $victimData->men_unspecified_tip ?? 0,
            'total'       => ($victimData->men_sex_tip ?? 0) + ($victimData->men_labor_tip ?? 0) + ($victimData->men_unspecified_tip ?? 0),
        ],
        'Women' => [
            'sex_tip'     => $victimData->women_sex_tip ?? 0,
            'labour_tip'  => $victimData->women_labor_tip ?? 0,
            'unspecified' => $victimData->women_unspecified_tip ?? 0,
            'total'       => ($victimData->women_sex_tip ?? 0) + ($victimData->women_labor_tip ?? 0) + ($victimData->women_unspecified_tip ?? 0),
        ],
        'Boys (under 18)' => [
            'sex_tip'     => $victimData->boys_sex_tip ?? 0,
            'labour_tip'  => $victimData->boys_labor_tip ?? 0,
            'unspecified' => $victimData->boys_unspecified_tip ?? 0,
            'total'       => ($victimData->boys_sex_tip ?? 0) + ($victimData->boys_labor_tip ?? 0) + ($victimData->boys_unspecified_tip ?? 0),
        ],
        'Girls (under 18)' => [
            'sex_tip'     => $victimData->girls_sex_tip ?? 0,
            'labour_tip'  => $victimData->girls_labor_tip ?? 0,
            'unspecified' => $victimData->girls_unspecified_tip ?? 0,
            'total'       => ($victimData->girls_sex_tip ?? 0) + ($victimData->girls_labor_tip ?? 0) + ($victimData->girls_unspecified_tip ?? 0),
        ],
        'LGBTQ1+ persons' => [
            'sex_tip'     => $victimData->lgbtq_sex_tip ?? 0,
            'labour_tip'  => $victimData->lgbtq_labor_tip ?? 0,
            'unspecified' => $victimData->lgbtq_unspecified_tip ?? 0,
            'total'       => ($victimData->lgbtq_sex_tip ?? 0) + ($victimData->lgbtq_labor_tip ?? 0) + ($victimData->lgbtq_unspecified_tip ?? 0),
        ],
        'Foreign nationals (if available, from what countries?)' => [
            'sex_tip'     => $victimData->foreign_sex_tip ?? 0,
            'labour_tip'  => $victimData->foreign_labor_tip ?? 0,
            'unspecified' => $victimData->foreign_unspecified_tip ?? 0,
            'total'       => ($victimData->foreign_sex_tip ?? 0) + ($victimData->foreign_labor_tip ?? 0) + ($victimData->foreign_unspecified_tip ?? 0),
        ],
        'Host country nationals (in country)' => [
            'sex_tip'     => $victimData->host_sex_tip ?? 0,
            'labour_tip'  => $victimData->host_labor_tip ?? 0,
            'unspecified' => $victimData->host_unspecified_tip ?? 0,
            'total'       => ($victimData->host_sex_tip ?? 0) + ($victimData->host_labor_tip ?? 0) + ($victimData->host_unspecified_tip ?? 0),
        ],
    ];

    // ==================== TABLE 2b.(3) Referred Victims ====================
    $categories5 = [
        'Overall Total' => [
            'sex_tip'     => $referralData->total_sex_tip_referred ?? 0,
            'labour_tip'  => $referralData->total_labor_tip_referred ?? 0,
            'unspecified' => $referralData->total_unspecified_tip_referred ?? 0,
            'total'       => ($referralData->total_sex_tip_referred ?? 0) + ($referralData->total_labor_tip_referred ?? 0) + ($referralData->total_unspecified_tip_referred ?? 0),
        ],
        'Men' => [
            'sex_tip'     => $referralData->men_sex_tip_referred ?? 0,
            'labour_tip'  => $referralData->men_labor_tip_referred ?? 0,
            'unspecified' => $referralData->men_unspecified_tip_referred ?? 0,
            'total'       => ($referralData->men_sex_tip_referred ?? 0) + ($referralData->men_labor_tip_referred ?? 0) + ($referralData->men_unspecified_tip_referred ?? 0),
        ],
        'Women' => [
            'sex_tip'     => $referralData->women_sex_tip_referred ?? 0,
            'labour_tip'  => $referralData->women_labor_tip_referred ?? 0,
            'unspecified' => $referralData->women_unspecified_tip_referred ?? 0,
            'total'       => ($referralData->women_sex_tip_referred ?? 0) + ($referralData->women_labor_tip_referred ?? 0) + ($referralData->women_unspecified_tip_referred ?? 0),
        ],
        'Boys (under 18)' => [
            'sex_tip'     => $referralData->boys_sex_tip_referred ?? 0,
            'labour_tip'  => $referralData->boys_labor_tip_referred ?? 0,
            'unspecified' => $referralData->boys_unspecified_tip_referred ?? 0,
            'total'       => ($referralData->boys_sex_tip_referred ?? 0) + ($referralData->boys_labor_tip_referred ?? 0) + ($referralData->boys_unspecified_tip_referred ?? 0),
        ],
        'Girls (under 18)' => [
            'sex_tip'     => $referralData->girls_sex_tip_referred ?? 0,
            'labour_tip'  => $referralData->girls_labor_tip_referred ?? 0,
            'unspecified' => $referralData->girls_unspecified_tip_referred ?? 0,
            'total'       => ($referralData->girls_sex_tip_referred ?? 0) + ($referralData->girls_labor_tip_referred ?? 0) + ($referralData->girls_unspecified_tip_referred ?? 0),
        ],
        'LGBTQ1+ persons' => [
            'sex_tip'     => $referralData->lgbtqi_sex_tip_referred ?? 0,
            'labour_tip'  => $referralData->lgbtqi_labor_tip_referred ?? 0,
            'unspecified' => $referralData->lgbtqi_unspecified_tip_referred ?? 0,
            'total'       => ($referralData->lgbtqi_sex_tip_referred ?? 0) + ($referralData->lgbtqi_labor_tip_referred ?? 0) + ($referralData->lgbtqi_unspecified_tip_referred ?? 0),
        ],
        'Foreign nationals' => [
            'sex_tip'     => $referralData->foreign_sex_tip_referred ?? 0,
            'labour_tip'  => $referralData->foreign_labor_tip_referred ?? 0,
            'unspecified' => $referralData->foreign_unspecified_tip_referred ?? 0,
            'total'       => ($referralData->foreign_sex_tip_referred ?? 0) + ($referralData->foreign_labor_tip_referred ?? 0) + ($referralData->foreign_unspecified_tip_referred ?? 0),
        ],
        'Host country nationals (in country)' => [
            'sex_tip'     => $referralData->host_sex_tip_referred ?? 0,
            'labour_tip'  => $referralData->host_labor_tip_referred ?? 0,
            'unspecified' => $referralData->host_unspecified_tip_referred ?? 0,
            'total'       => ($referralData->host_sex_tip_referred ?? 0) + ($referralData->host_labor_tip_referred ?? 0) + ($referralData->host_unspecified_tip_referred ?? 0),
        ],
        'Host country nationals (abroad, e.g., by consular services)' => [
            'sex_tip' => 0, 'labour_tip' => 0, 'unspecified' => 0, 'total' => 0
        ],
    ];

    // ==================== TABLE 2c.(1) Services Provided (Summary) ====================
    $categories7 = [
        'Overall Total' => [
            'sex_tip'     => $serviceData->total_sex_tip ?? 0,
            'labour_tip'  => $serviceData->total_labor_tip ?? 0,
            'unspecified' => $serviceData->total_unspecified_tip ?? 0,
            'total'       => ($serviceData->total_sex_tip ?? 0) + ($serviceData->total_labor_tip ?? 0) + ($serviceData->total_unspecified_tip ?? 0),
        ],
        'Men' => [
            'sex_tip'     => $serviceData->men_sex_tip ?? 0,
            'labour_tip'  => $serviceData->men_labor_tip ?? 0,
            'unspecified' => $serviceData->men_unspecified_tip ?? 0,
            'total'       => ($serviceData->men_sex_tip ?? 0) + ($serviceData->men_labor_tip ?? 0) + ($serviceData->men_unspecified_tip ?? 0),
        ],
        'Women' => [
            'sex_tip'     => $serviceData->women_sex_tip ?? 0,
            'labour_tip'  => $serviceData->women_labor_tip ?? 0,
            'unspecified' => $serviceData->women_unspecified_tip ?? 0,
            'total'       => ($serviceData->women_sex_tip ?? 0) + ($serviceData->women_labor_tip ?? 0) + ($serviceData->women_unspecified_tip ?? 0),
        ],
        'Boys (under 18)' => [
            'sex_tip'     => $serviceData->boys_sex_tip ?? 0,
            'labour_tip'  => $serviceData->boys_labor_tip ?? 0,
            'unspecified' => $serviceData->boys_unspecified_tip ?? 0,
            'total'       => ($serviceData->boys_sex_tip ?? 0) + ($serviceData->boys_labor_tip ?? 0) + ($serviceData->boys_unspecified_tip ?? 0),
        ],
        'Girls (under 18)' => [
            'sex_tip'     => $serviceData->girls_sex_tip ?? 0,
            'labour_tip'  => $serviceData->girls_labor_tip ?? 0,
            'unspecified' => $serviceData->girls_unspecified_tip ?? 0,
            'total'       => ($serviceData->girls_sex_tip ?? 0) + ($serviceData->girls_labor_tip ?? 0) + ($serviceData->girls_unspecified_tip ?? 0),
        ],
        'LGBTQ1+ persons' => [
            'sex_tip'     => $serviceData->lgbtq_sex_tip ?? 0,
            'labour_tip'  => $serviceData->lgbtq_labor_tip ?? 0,
            'unspecified' => $serviceData->lgbtq_unspecified_tip ?? 0,
            'total'       => ($serviceData->lgbtq_sex_tip ?? 0) + ($serviceData->lgbtq_labor_tip ?? 0) + ($serviceData->lgbtq_unspecified_tip ?? 0),
        ],
        'Foreign nationals (if available, from what countries?)' => [
            'sex_tip'     => $serviceData->foreign_sex_tip ?? 0,
            'labour_tip'  => $serviceData->foreign_labor_tip ?? 0,
            'unspecified' => $serviceData->foreign_unspecified_tip ?? 0,
            'total'       => ($serviceData->foreign_sex_tip ?? 0) + ($serviceData->foreign_labor_tip ?? 0) + ($serviceData->foreign_unspecified_tip ?? 0),
        ],
        'Host country nationals (in country)' => [
            'sex_tip'     => $serviceData->host_sex_tip ?? 0,
            'labour_tip'  => $serviceData->host_labor_tip ?? 0,
            'unspecified' => $serviceData->host_unspecified_tip ?? 0,
            'total'       => ($serviceData->host_sex_tip ?? 0) + ($serviceData->host_labor_tip ?? 0) + ($serviceData->host_unspecified_tip ?? 0),
        ],
        'Host country nationals (abroad, e.g., by consular services; if available, in what countries?)' => [
            'sex_tip' => 0, 'labour_tip' => 0, 'unspecified' => 0, 'total' => 0
        ],
    ];

    // ==================== TABLE 2c.(5) Sex Trafficking - Services Detail ====================
    $categories11 = [
        'Overall Total' => [
            'accommodation'     => $serviceData->total_sex_tip_accommodation ?? 0,
            'psychological_aid' => $serviceData->total_sex_tip_psychological ?? 0,
            'legal_aid'         => $serviceData->total_sex_tip_legal ?? 0,
            'medical'           => $serviceData->total_sex_tip_medical ?? 0,
            'financial'         => $serviceData->total_sex_tip_financial ?? 0,
            'education'         => $serviceData->total_sex_tip_educational ?? 0,
            'transportation'    => $serviceData->total_sex_tip_transportation ?? 0,
            'any_other'         => $serviceData->total_sex_tip_other ?? 0,
            'total'             => ($serviceData->total_sex_tip_accommodation ?? 0) + ($serviceData->total_sex_tip_psychological ?? 0) + ($serviceData->total_sex_tip_legal ?? 0) + ($serviceData->total_sex_tip_medical ?? 0) + ($serviceData->total_sex_tip_financial ?? 0) + ($serviceData->total_sex_tip_educational ?? 0) + ($serviceData->total_sex_tip_transportation ?? 0) + ($serviceData->total_sex_tip_other ?? 0),
        ],
        'Men' => [
            'accommodation'     => $serviceData->men_sex_tip_accommodation ?? 0,
            'psychological_aid' => $serviceData->men_sex_tip_psychological ?? 0,
            'legal_aid'         => $serviceData->men_sex_tip_legal ?? 0,
            'medical'           => $serviceData->men_sex_tip_medical ?? 0,
            'financial'         => $serviceData->men_sex_tip_financial ?? 0,
            'education'         => $serviceData->men_sex_tip_educational ?? 0,
            'transportation'    => $serviceData->men_sex_tip_transportation ?? 0,
            'any_other'         => $serviceData->men_sex_tip_other ?? 0,
            'total'             => ($serviceData->men_sex_tip_accommodation ?? 0) + ($serviceData->men_sex_tip_psychological ?? 0) + ($serviceData->men_sex_tip_legal ?? 0) + ($serviceData->men_sex_tip_medical ?? 0) + ($serviceData->men_sex_tip_financial ?? 0) + ($serviceData->men_sex_tip_educational ?? 0) + ($serviceData->men_sex_tip_transportation ?? 0) + ($serviceData->men_sex_tip_other ?? 0),
        ],
        'Women' => [
            'accommodation'     => $serviceData->women_sex_tip_accommodation ?? 0,
            'psychological_aid' => $serviceData->women_sex_tip_psychological ?? 0,
            'legal_aid'         => $serviceData->women_sex_tip_legal ?? 0,
            'medical'           => $serviceData->women_sex_tip_medical ?? 0,
            'financial'         => $serviceData->women_sex_tip_financial ?? 0,
            'education'         => $serviceData->women_sex_tip_educational ?? 0,
            'transportation'    => $serviceData->women_sex_tip_transportation ?? 0,
            'any_other'         => $serviceData->women_sex_tip_other ?? 0,
            'total'             => ($serviceData->women_sex_tip_accommodation ?? 0) + ($serviceData->women_sex_tip_psychological ?? 0) + ($serviceData->women_sex_tip_legal ?? 0) + ($serviceData->women_sex_tip_medical ?? 0) + ($serviceData->women_sex_tip_financial ?? 0) + ($serviceData->women_sex_tip_educational ?? 0) + ($serviceData->women_sex_tip_transportation ?? 0) + ($serviceData->women_sex_tip_other ?? 0),
        ],
        'Boys (under 18)' => [
            'accommodation'     => $serviceData->boys_sex_tip_accommodation ?? 0,
            'psychological_aid' => $serviceData->boys_sex_tip_psychological ?? 0,
            'legal_aid'         => $serviceData->boys_sex_tip_legal ?? 0,
            'medical'           => $serviceData->boys_sex_tip_medical ?? 0,
            'financial'         => $serviceData->boys_sex_tip_financial ?? 0,
            'education'         => $serviceData->boys_sex_tip_educational ?? 0,
            'transportation'    => $serviceData->boys_sex_tip_transportation ?? 0,
            'any_other'         => $serviceData->boys_sex_tip_other ?? 0,
            'total'             => ($serviceData->boys_sex_tip_accommodation ?? 0) + ($serviceData->boys_sex_tip_psychological ?? 0) + ($serviceData->boys_sex_tip_legal ?? 0) + ($serviceData->boys_sex_tip_medical ?? 0) + ($serviceData->boys_sex_tip_financial ?? 0) + ($serviceData->boys_sex_tip_educational ?? 0) + ($serviceData->boys_sex_tip_transportation ?? 0) + ($serviceData->boys_sex_tip_other ?? 0),
        ],
        'Girls (under 18)' => [
            'accommodation'     => $serviceData->girls_sex_tip_accommodation ?? 0,
            'psychological_aid' => $serviceData->girls_sex_tip_psychological ?? 0,
            'legal_aid'         => $serviceData->girls_sex_tip_legal ?? 0,
            'medical'           => $serviceData->girls_sex_tip_medical ?? 0,
            'financial'         => $serviceData->girls_sex_tip_financial ?? 0,
            'education'         => $serviceData->girls_sex_tip_educational ?? 0,
            'transportation'    => $serviceData->girls_sex_tip_transportation ?? 0,
            'any_other'         => $serviceData->girls_sex_tip_other ?? 0,
            'total'             => ($serviceData->girls_sex_tip_accommodation ?? 0) + ($serviceData->girls_sex_tip_psychological ?? 0) + ($serviceData->girls_sex_tip_legal ?? 0) + ($serviceData->girls_sex_tip_medical ?? 0) + ($serviceData->girls_sex_tip_financial ?? 0) + ($serviceData->girls_sex_tip_educational ?? 0) + ($serviceData->girls_sex_tip_transportation ?? 0) + ($serviceData->girls_sex_tip_other ?? 0),
        ],
        'LGBTQ1+ persons' => [
            'accommodation'     => $serviceData->lgbtqi_sex_tip_accommodation ?? 0,
            'psychological_aid' => $serviceData->lgbtqi_sex_tip_psychological ?? 0,
            'legal_aid'         => $serviceData->lgbtqi_sex_tip_legal ?? 0,
            'medical'           => $serviceData->lgbtqi_sex_tip_medical ?? 0,
            'financial'         => $serviceData->lgbtqi_sex_tip_financial ?? 0,
            'education'         => $serviceData->lgbtqi_sex_tip_educational ?? 0,
            'transportation'    => $serviceData->lgbtqi_sex_tip_transportation ?? 0,
            'any_other'         => $serviceData->lgbtqi_sex_tip_other ?? 0,
            'total'             => ($serviceData->lgbtqi_sex_tip_accommodation ?? 0) + ($serviceData->lgbtqi_sex_tip_psychological ?? 0) + ($serviceData->lgbtqi_sex_tip_legal ?? 0) + ($serviceData->lgbtqi_sex_tip_medical ?? 0) + ($serviceData->lgbtqi_sex_tip_financial ?? 0) + ($serviceData->lgbtqi_sex_tip_educational ?? 0) + ($serviceData->lgbtqi_sex_tip_transportation ?? 0) + ($serviceData->lgbtqi_sex_tip_other ?? 0),
        ],
        'Foreign nationals' => [
            'accommodation'     => $serviceData->foreign_sex_tip_accommodation ?? 0,
            'psychological_aid' => $serviceData->foreign_sex_tip_psychological ?? 0,
            'legal_aid'         => $serviceData->foreign_sex_tip_legal ?? 0,
            'medical'           => $serviceData->foreign_sex_tip_medical ?? 0,
            'financial'         => $serviceData->foreign_sex_tip_financial ?? 0,
            'education'         => $serviceData->foreign_sex_tip_educational ?? 0,
            'transportation'    => $serviceData->foreign_sex_tip_transportation ?? 0,
            'any_other'         => $serviceData->foreign_sex_tip_other ?? 0,
            'total'             => ($serviceData->foreign_sex_tip_accommodation ?? 0) + ($serviceData->foreign_sex_tip_psychological ?? 0) + ($serviceData->foreign_sex_tip_legal ?? 0) + ($serviceData->foreign_sex_tip_medical ?? 0) + ($serviceData->foreign_sex_tip_financial ?? 0) + ($serviceData->foreign_sex_tip_educational ?? 0) + ($serviceData->foreign_sex_tip_transportation ?? 0) + ($serviceData->foreign_sex_tip_other ?? 0),
        ],
        'Host country nationals (in country)' => [
            'accommodation'     => $serviceData->host_sex_tip_accommodation ?? 0,
            'psychological_aid' => $serviceData->host_sex_tip_psychological ?? 0,
            'legal_aid'         => $serviceData->host_sex_tip_legal ?? 0,
            'medical'           => $serviceData->host_sex_tip_medical ?? 0,
            'financial'         => $serviceData->host_sex_tip_financial ?? 0,
            'education'         => $serviceData->host_sex_tip_educational ?? 0,
            'transportation'    => $serviceData->host_sex_tip_transportation ?? 0,
            'any_other'         => $serviceData->host_sex_tip_other ?? 0,
            'total'             => ($serviceData->host_sex_tip_accommodation ?? 0) + ($serviceData->host_sex_tip_psychological ?? 0) + ($serviceData->host_sex_tip_legal ?? 0) + ($serviceData->host_sex_tip_medical ?? 0) + ($serviceData->host_sex_tip_financial ?? 0) + ($serviceData->host_sex_tip_educational ?? 0) + ($serviceData->host_sex_tip_transportation ?? 0) + ($serviceData->host_sex_tip_other ?? 0),
        ],
        'Host country nationals (abroad, e.g., by consular services)' => [
            'accommodation' => 0, 'psychological_aid' => 0, 'legal_aid' => 0, 'medical' => 0,
            'financial' => 0, 'education' => 0, 'transportation' => 0, 'any_other' => 0, 'total' => 0
        ],
    ];

    // ==================== TABLE 2c.(5) Labour Trafficking - Services Detail ====================
    $categories12 = [
        'Overall Total' => [
            'accommodation'     => $laborData->labor_total_accommodation ?? 0,
            'psychological_aid' => $laborData->labor_total_psychological ?? 0,
            'legal_aid'         => $laborData->labor_total_legal ?? 0,
            'medical'           => $laborData->labor_total_medical ?? 0,
            'financial'         => $laborData->labor_total_financial ?? 0,
            'education'         => $laborData->labor_total_educational ?? 0,
            'transportation'    => $laborData->labor_total_transportation ?? 0,
            'any_other'         => $laborData->labor_total_other ?? 0,
            'total'             => ($laborData->labor_total_accommodation ?? 0) + ($laborData->labor_total_psychological ?? 0) + ($laborData->labor_total_legal ?? 0) + ($laborData->labor_total_medical ?? 0) + ($laborData->labor_total_financial ?? 0) + ($laborData->labor_total_educational ?? 0) + ($laborData->labor_total_transportation ?? 0) + ($laborData->labor_total_other ?? 0),
        ],
        'Men' => [
            'accommodation'     => $laborData->labor_men_accommodation ?? 0,
            'psychological_aid' => $laborData->labor_men_psychological ?? 0,
            'legal_aid'         => $laborData->labor_men_legal ?? 0,
            'medical'           => $laborData->labor_men_medical ?? 0,
            'financial'         => $laborData->labor_men_financial ?? 0,
            'education'         => $laborData->labor_men_educational ?? 0,
            'transportation'    => $laborData->labor_men_transportation ?? 0,
            'any_other'         => $laborData->labor_men_other ?? 0,
            'total'             => ($laborData->labor_men_accommodation ?? 0) + ($laborData->labor_men_psychological ?? 0) + ($laborData->labor_men_legal ?? 0) + ($laborData->labor_men_medical ?? 0) + ($laborData->labor_men_financial ?? 0) + ($laborData->labor_men_educational ?? 0) + ($laborData->labor_men_transportation ?? 0) + ($laborData->labor_men_other ?? 0),
        ],
        'Women' => [
            'accommodation'     => $laborData->labor_women_accommodation ?? 0,
            'psychological_aid' => $laborData->labor_women_psychological ?? 0,
            'legal_aid'         => $laborData->labor_women_legal ?? 0,
            'medical'           => $laborData->labor_women_medical ?? 0,
            'financial'         => $laborData->labor_women_financial ?? 0,
            'education'         => $laborData->labor_women_educational ?? 0,
            'transportation'    => $laborData->labor_women_transportation ?? 0,
            'any_other'         => $laborData->labor_women_other ?? 0,
            'total'             => ($laborData->labor_women_accommodation ?? 0) + ($laborData->labor_women_psychological ?? 0) + ($laborData->labor_women_legal ?? 0) + ($laborData->labor_women_medical ?? 0) + ($laborData->labor_women_financial ?? 0) + ($laborData->labor_women_educational ?? 0) + ($laborData->labor_women_transportation ?? 0) + ($laborData->labor_women_other ?? 0),
        ],
        'Boys (under 18)' => [
            'accommodation'     => $laborData->labor_boys_accommodation ?? 0,
            'psychological_aid' => $laborData->labor_boys_psychological ?? 0,
            'legal_aid'         => $laborData->labor_boys_legal ?? 0,
            'medical'           => $laborData->labor_boys_medical ?? 0,
            'financial'         => $laborData->labor_boys_financial ?? 0,
            'education'         => $laborData->labor_boys_educational ?? 0,
            'transportation'    => $laborData->labor_boys_transportation ?? 0,
            'any_other'         => $laborData->labor_boys_other ?? 0,
            'total'             => ($laborData->labor_boys_accommodation ?? 0) + ($laborData->labor_boys_psychological ?? 0) + ($laborData->labor_boys_legal ?? 0) + ($laborData->labor_boys_medical ?? 0) + ($laborData->labor_boys_financial ?? 0) + ($laborData->labor_boys_educational ?? 0) + ($laborData->labor_boys_transportation ?? 0) + ($laborData->labor_boys_other ?? 0),
        ],
        'Girls (under 18)' => [
            'accommodation'     => $laborData->labor_girls_accommodation ?? 0,
            'psychological_aid' => $laborData->labor_girls_psychological ?? 0,
            'legal_aid'         => $laborData->labor_girls_legal ?? 0,
            'medical'           => $laborData->labor_girls_medical ?? 0,
            'financial'         => $laborData->labor_girls_financial ?? 0,
            'education'         => $laborData->labor_girls_educational ?? 0,
            'transportation'    => $laborData->labor_girls_transportation ?? 0,
            'any_other'         => $laborData->labor_girls_other ?? 0,
            'total'             => ($laborData->labor_girls_accommodation ?? 0) + ($laborData->labor_girls_psychological ?? 0) + ($laborData->labor_girls_legal ?? 0) + ($laborData->labor_girls_medical ?? 0) + ($laborData->labor_girls_financial ?? 0) + ($laborData->labor_girls_educational ?? 0) + ($laborData->labor_girls_transportation ?? 0) + ($laborData->labor_girls_other ?? 0),
        ],
        'LGBTQ1+ persons' => [
            'accommodation'     => $laborData->labor_lgbtqi_accommodation ?? 0,
            'psychological_aid' => $laborData->labor_lgbtqi_psychological ?? 0,
            'legal_aid'         => $laborData->labor_lgbtqi_legal ?? 0,
            'medical'           => $laborData->labor_lgbtqi_medical ?? 0,
            'financial'         => $laborData->labor_lgbtqi_financial ?? 0,
            'education'         => $laborData->labor_lgbtqi_educational ?? 0,
            'transportation'    => $laborData->labor_lgbtqi_transportation ?? 0,
            'any_other'         => $laborData->labor_lgbtqi_other ?? 0,
            'total'             => ($laborData->labor_lgbtqi_accommodation ?? 0) + ($laborData->labor_lgbtqi_psychological ?? 0) + ($laborData->labor_lgbtqi_legal ?? 0) + ($laborData->labor_lgbtqi_medical ?? 0) + ($laborData->labor_lgbtqi_financial ?? 0) + ($laborData->labor_lgbtqi_educational ?? 0) + ($laborData->labor_lgbtqi_transportation ?? 0) + ($laborData->labor_lgbtqi_other ?? 0),
        ],
        'Foreign nationals' => [
            'accommodation'     => $laborData->labor_foreign_accommodation ?? 0,
            'psychological_aid' => $laborData->labor_foreign_psychological ?? 0,
            'legal_aid'         => $laborData->labor_foreign_legal ?? 0,
            'medical'           => $laborData->labor_foreign_medical ?? 0,
            'financial'         => $laborData->labor_foreign_financial ?? 0,
            'education'         => $laborData->labor_foreign_educational ?? 0,
            'transportation'    => $laborData->labor_foreign_transportation ?? 0,
            'any_other'         => $laborData->labor_foreign_other ?? 0,
            'total'             => ($laborData->labor_foreign_accommodation ?? 0) + ($laborData->labor_foreign_psychological ?? 0) + ($laborData->labor_foreign_legal ?? 0) + ($laborData->labor_foreign_medical ?? 0) + ($laborData->labor_foreign_financial ?? 0) + ($laborData->labor_foreign_educational ?? 0) + ($laborData->labor_foreign_transportation ?? 0) + ($laborData->labor_foreign_other ?? 0),
        ],
        'Host country nationals (in country)' => [
            'accommodation'     => $laborData->labor_host_accommodation ?? 0,
            'psychological_aid' => $laborData->labor_host_psychological ?? 0,
            'legal_aid'         => $laborData->labor_host_legal ?? 0,
            'medical'           => $laborData->labor_host_medical ?? 0,
            'financial'         => $laborData->labor_host_financial ?? 0,
            'education'         => $laborData->labor_host_educational ?? 0,
            'transportation'    => $laborData->labor_host_transportation ?? 0,
            'any_other'         => $laborData->labor_host_other ?? 0,
            'total'             => ($laborData->labor_host_accommodation ?? 0) + ($laborData->labor_host_psychological ?? 0) + ($laborData->labor_host_legal ?? 0) + ($laborData->labor_host_medical ?? 0) + ($laborData->labor_host_financial ?? 0) + ($laborData->labor_host_educational ?? 0) + ($laborData->labor_host_transportation ?? 0) + ($laborData->labor_host_other ?? 0),
        ],
        'Host country nationals (abroad, e.g., by consular services)' => [
            'accommodation' => 0, 'psychological_aid' => 0, 'legal_aid' => 0, 'medical' => 0,
            'financial' => 0, 'education' => 0, 'transportation' => 0, 'any_other' => 0, 'total' => 0
        ],
    ];

    // ==================== TABLE 2d.(1) Protected in Shelters ====================
    $categories13 = [
        'Overall Total' => [
            'sex_tip'     => $mainRecord->total_sex_tip_protected ?? 0,
            'labour_tip'  => $mainRecord->total_labor_tip_protected ?? 0,
            'unspecified' => $mainRecord->total_unspecified_tip_protected ?? 0,
            'total'       => ($mainRecord->total_sex_tip_protected ?? 0) + ($mainRecord->total_labor_tip_protected ?? 0) + ($mainRecord->total_unspecified_tip_protected ?? 0),
        ],
        'Men' => [
            'sex_tip'     => $mainRecord->men_sex_tip_protected ?? 0,
            'labour_tip'  => $mainRecord->men_labor_tip_protected ?? 0,
            'unspecified' => $mainRecord->men_unspecified_tip_protected ?? 0,
            'total'       => ($mainRecord->men_sex_tip_protected ?? 0) + ($mainRecord->men_labor_tip_protected ?? 0) + ($mainRecord->men_unspecified_tip_protected ?? 0),
        ],
        'Women' => [
            'sex_tip'     => $mainRecord->women_sex_tip_protected ?? 0,
            'labour_tip'  => $mainRecord->women_labor_tip_protected ?? 0,
            'unspecified' => $mainRecord->women_unspecified_tip_protected ?? 0,
            'total'       => ($mainRecord->women_sex_tip_protected ?? 0) + ($mainRecord->women_labor_tip_protected ?? 0) + ($mainRecord->women_unspecified_tip_protected ?? 0),
        ],
        'Boys (under 18)' => [
            'sex_tip'     => $mainRecord->boys_sex_tip_protected ?? 0,
            'labour_tip'  => $mainRecord->boys_labor_tip_protected ?? 0,
            'unspecified' => $mainRecord->boys_unspecified_tip_protected ?? 0,
            'total'       => ($mainRecord->boys_sex_tip_protected ?? 0) + ($mainRecord->boys_labor_tip_protected ?? 0) + ($mainRecord->boys_unspecified_tip_protected ?? 0),
        ],
        'Girls (under 18)' => [
            'sex_tip'     => $mainRecord->girls_sex_tip_protected ?? 0,
            'labour_tip'  => $mainRecord->girls_labor_tip_protected ?? 0,
            'unspecified' => $mainRecord->girls_unspecified_tip_protected ?? 0,
            'total'       => ($mainRecord->girls_sex_tip_protected ?? 0) + ($mainRecord->girls_labor_tip_protected ?? 0) + ($mainRecord->girls_unspecified_tip_protected ?? 0),
        ],
        'LGBTQ1+ persons' => [
            'sex_tip'     => $mainRecord->lgbtqi_sex_tip_protected ?? 0,
            'labour_tip'  => $mainRecord->lgbtqi_labor_tip_protected ?? 0,
            'unspecified' => $mainRecord->lgbtqi_unspecified_tip_protected ?? 0,
            'total'       => ($mainRecord->lgbtqi_sex_tip_protected ?? 0) + ($mainRecord->lgbtqi_labor_tip_protected ?? 0) + ($mainRecord->lgbtqi_unspecified_tip_protected ?? 0),
        ],
        'Foreign nationals (if available, from what countries?)' => [
            'sex_tip'     => $mainRecord->foreign_sex_tip_protected ?? 0,
            'labour_tip'  => $mainRecord->foreign_labor_tip_protected ?? 0,
            'unspecified' => $mainRecord->foreign_unspecified_tip_protected ?? 0,
            'total'       => ($mainRecord->foreign_sex_tip_protected ?? 0) + ($mainRecord->foreign_labor_tip_protected ?? 0) + ($mainRecord->foreign_unspecified_tip_protected ?? 0),
        ],
        'Host country nationals (in country)' => [
            'sex_tip'     => $mainRecord->host_sex_tip_protected ?? 0,
            'labour_tip'  => $mainRecord->host_labor_tip_protected ?? 0,
            'unspecified' => $mainRecord->host_unspecified_tip_protected ?? 0,
            'total'       => ($mainRecord->host_sex_tip_protected ?? 0) + ($mainRecord->host_labor_tip_protected ?? 0) + ($mainRecord->host_unspecified_tip_protected ?? 0),
        ],
        'Host country nationals (abroad, e.g., by consular services; if available, in what countries?)' => [
            'sex_tip' => 0, 'labour_tip' => 0, 'unspecified' => 0, 'total' => 0
        ],
    ];

    // ==================== TABLE 2d.(2) SOM Protected ====================
    $categories14 = [
        'Overall Total' => [
            'sex_tip'     => $somData->total_sex_som_protected ?? 0,
            'labour_tip'  => $somData->total_labor_som_protected ?? 0,
            'unspecified' => $somData->total_unspecified_som_protected ?? 0,
            'total'       => ($somData->total_sex_som_protected ?? 0) + ($somData->total_labor_som_protected ?? 0) + ($somData->total_unspecified_som_protected ?? 0),
        ],
        'Men' => [
            'sex_tip'     => $somData->men_sex_som_protected ?? 0,
            'labour_tip'  => $somData->men_labor_som_protected ?? 0,
            'unspecified' => $somData->men_unspecified_som_protected ?? 0,
            'total'       => ($somData->men_sex_som_protected ?? 0) + ($somData->men_labor_som_protected ?? 0) + ($somData->men_unspecified_som_protected ?? 0),
        ],
        'Women' => [
            'sex_tip'     => $somData->women_sex_som_protected ?? 0,
            'labour_tip'  => $somData->women_labor_som_protected ?? 0,
            'unspecified' => $somData->women_unspecified_som_protected ?? 0,
            'total'       => ($somData->women_sex_som_protected ?? 0) + ($somData->women_labor_som_protected ?? 0) + ($somData->women_unspecified_som_protected ?? 0),
        ],
        'Boys (under 18)' => [
            'sex_tip'     => $somData->boys_sex_som_protected ?? 0,
            'labour_tip'  => $somData->boys_labor_som_protected ?? 0,
            'unspecified' => $somData->boys_unspecified_som_protected ?? 0,
            'total'       => ($somData->boys_sex_som_protected ?? 0) + ($somData->boys_labor_som_protected ?? 0) + ($somData->boys_unspecified_som_protected ?? 0),
        ],
        'Girls (under 18)' => [
            'sex_tip'     => $somData->girls_sex_som_protected ?? 0,
            'labour_tip'  => $somData->girls_labor_som_protected ?? 0,
            'unspecified' => $somData->girls_unspecified_som_protected ?? 0,
            'total'       => ($somData->girls_sex_som_protected ?? 0) + ($somData->girls_labor_som_protected ?? 0) + ($somData->girls_unspecified_som_protected ?? 0),
        ],
        'LGBTQ1+ persons' => [
            'sex_tip'     => $somData->lgbtqi_sex_som_protected ?? 0,
            'labour_tip'  => $somData->lgbtqi_labor_som_protected ?? 0,
            'unspecified' => $somData->lgbtqi_unspecified_som_protected ?? 0,
            'total'       => ($somData->lgbtqi_sex_som_protected ?? 0) + ($somData->lgbtqi_labor_som_protected ?? 0) + ($somData->lgbtqi_unspecified_som_protected ?? 0),
        ],
        'Foreign nationals (if available, from what countries?)' => [
            'sex_tip'     => $somData->foreign_sex_som_protected ?? 0,
            'labour_tip'  => $somData->foreign_labor_som_protected ?? 0,
            'unspecified' => $somData->foreign_unspecified_som_protected ?? 0,
            'total'       => ($somData->foreign_sex_som_protected ?? 0) + ($somData->foreign_labor_som_protected ?? 0) + ($somData->foreign_unspecified_som_protected ?? 0),
        ],
        'Host country nationals (in country)' => [
            'sex_tip'     => $somData->host_sex_som_protected ?? 0,
            'labour_tip'  => $somData->host_labor_som_protected ?? 0,
            'unspecified' => $somData->host_unspecified_som_protected ?? 0,
            'total'       => ($somData->host_sex_som_protected ?? 0) + ($somData->host_labor_som_protected ?? 0) + ($somData->host_unspecified_som_protected ?? 0),
        ],
        'Host country nationals (abroad, e.g., by consular services; if available, in what countries?)' => [
            'sex_tip' => 0, 'labour_tip' => 0, 'unspecified' => 0, 'total' => 0
        ],
    ];

    // ==================== Placeholder / Empty Tables (to prevent Blade errors) ====================
    $categories3 = $categories4 = $categories6 = $categories8 = $categories9 = $categories10 = [];
    $categories_helpline = $categories_coordination = $categories_functioning = [];
    $categories15 = $categories16 = $categories_pamphlets = [];

    // ==================== Awareness Data (7a, 7c, 7d) ====================
    $awareness = \App\Models\Awareness::where('user_id', Auth::id())->first();
    if (!$awareness) {
        $awareness = new \stdClass();
    }

    $awarenessSessions = [];
    if (($awareness->sessions ?? 0) > 0) {
        $awarenessSessions[] = [
            'province'    => $province,
            'district'    => 'National',
            'mode'        => 'Physical',
            'sessions'    => $awareness->sessions ?? 0,
            'participants'=> $awareness->participants ?? 0,
            'topics'      => $awareness->topics_covered ?? '-',
        ];
    }

    $electronicData = [];
    if (($awareness->outreach_activities ?? 0) > 0) {
        $electronicData[] = [
            'mode'       => $awareness->outreach_other ?? 'Other',
            'activities' => $awareness->outreach_activities ?? 0,
            'topics'     => $awareness->outreach_topics ?? '-',
        ];
    }

    $trainingData = [];
    if (($awareness->trainings ?? 0) > 0) {
        $trainingData[] = [
            'department'         => 'Social Welfare Department',
            'number_of_trainings'=> (int)($awareness->trainings ?? 0),
            'subject'            => $awareness->training_subject ?? '-',
            'own_officers'       => (int)($awareness->internal_officers_trained ?? 0),
            'other_officers'     => (int)($awareness->external_officers_trained ?? 0),
            'own_funds'          => (int)($awareness->government_funds ?? 0),
            'sponsors'           => $awareness->sponsors ?? '-',
            'external_funds'     => ($awareness->ngo_funds ?? 'No') === 'Yes' ? 1 : 0,
        ];
    }

    // ==================== Return View ====================
    return view('tip-form.overalltip', compact(
        'province', 'year', 'quarter', 'actualStatsId',
        'awarenessSessions', 'electronicData', 'trainingData',
        'categories', 'categories5', 'categories7', 'categories11', 'categories12',
        'categories13', 'categories14', 'categories15', 'categories16', 'categories_pamphlets',
        'categories3', 'categories4', 'categories6', 'categories8', 'categories9',
        'categories10', 'categories_helpline', 'categories_coordination', 'categories_functioning'
    ));
}
 /**
 * Handles the form submission with date filters and returns the filtered report view.
 * This is designed to replace the need for an AJAX/JSON response by forcing a full page reload.
 *
 * @param Request $request
 * @return View
 */
public function filterReport(Request $request)
{
    // 1. Retrieve the dates from the GET request parameters
    $startDate = $request->input('to');
    $endDate = $request->input('from');

    // --- Report Metadata (will update based on filter) ---
    $province = 'Cagayan';
    $year = 2024;
    $quarter = '(Default Report)';

    // --- Data Placeholder (Simulating Database Aggregation) ---
    $categories = []; // Initialize empty array

    if ($startDate && $endDate) {
        // ***************************************************************
        // * REAL APPLICATION LOGIC: Database Query using $startDate & $endDate *
        // ***************************************************************

        // Example logic if querying a table named 'tip_data':
        /*
        $raw_data = DB::table('tip_data')
            ->whereBetween('reported_date', [$startDate, $endDate])
            ->get();

        // Then, aggregate $raw_data into the required $categories structure.

        // Since we cannot connect to a database, we use placeholders:
        */

        // --- SIMULATED FILTERING (Placeholder Data) ---
        // This array represents the structure and data derived from the DB query.
        $simulated_filtered_data = [
            'Overall Total' => ['sex_tip' => 15, 'labour_tip' => 8, 'unspecified' => 4, 'total' => 27],
            'Men' => ['sex_tip' => 5, 'labour_tip' => 3, 'unspecified' => 1, 'total' => 9],
            'Women' => ['sex_tip' => 10, 'labour_tip' => 5, 'unspecified' => 3, 'total' => 18],
            'Boys (under 18)' => ['sex_tip' => 0, 'labour_tip' => 0, 'unspecified' => 0, 'total' => 0],
            'Girls (under 18)' => ['sex_tip' => 0, 'labour_tip' => 0, 'unspecified' => 0, 'total' => 0],
            'LGBTQ1+ persons' => ['sex_tip' => 0, 'labour_tip' => 0, 'unspecified' => 0, 'total' => 0],
            'Foreign nationals (if available, from what countries?)' => ['sex_tip' => 0, 'labour_tip' => 0, 'unspecified' => 0, 'total' => 0],
            'Host country nationals (in country)' => ['sex_tip' => 15, 'labour_tip' => 8, 'unspecified' => 4, 'total' => 27],
            'Host country nationals (abroad, e.g., by consular services)' => ['sex_tip' => 0, 'labour_tip' => 0, 'unspecified' => 0, 'total' => 0],
        ];

        $categories = $simulated_filtered_data;
        $quarter = "({$startDate} to {$endDate}) - Filtered";

    } else {
        // Fallback: If dates are somehow missing, return empty data to prevent errors
        $categories = [
            'Overall Total' => ['sex_tip' => 0, 'labour_tip' => 0, 'unspecified' => 0, 'total' => 0],
            // Add other categories with 0 values to maintain view structure
        ];
        $quarter = '(No Dates Provided)';
    }

    // 2. Return the Blade View with the filtered/simulated data
    return view('tip-form.tip-quarterly-report', compact('province', 'year', 'quarter', 'categories'));
}













public function showAggregateReport(Request $request)
    {
        // 1. Get Logged-in User's District
        $user = Auth::user();
        if (!$user) {
            return redirect('login');
        }
        $userDistrict = $user->district; // jese "Lahore"

        // 2. Get Dates from Request
        $startDate = $request->input('to');
        $endDate = $request->input('from');

        // --- NAYA LOGIC SHURU ---

        // 3. Get All Main Report IDs in the date range
        // !! ZAROORI NOT: Apne 'ProtectionStatistic' model mein 'report_date'
        //    column ka naam durust karein (jis column mein date store hoti hai, jese 'created_at' ya 'report_date')
        $mainRecordsQuery = ProtectionStatistic::where('admitted', $userDistrict);

        if ($startDate && $endDate) {
            // Tareekh ke hisab se filter karein
            // 'report_date' ko apne asal date column ke naam se tabdeel karein
            $mainRecordsQuery->whereBetween('report_date', [$startDate, $endDate]);
        } else {
            // Agar dates nahi hain, to sirf sab se latest report dikhayein
            $mainRecordsQuery->latest()->limit(1);
        }

        $mainRecords = $mainRecordsQuery->get();

        // Agar koi record nahi mila to IDs ki array khali hogi
        $statsIds = $mainRecords->pluck('id');

        // 4. Tamam Related Data ko JAMA (SUM) karein

        // ProtectionVictim -> $victimData (for $categories)
        // Hum tamam columns ko ek hi query mein SUM kar rahe hain
        $victimData = ProtectionVictim::whereIn('protection_statistics_id', $statsIds)
            ->selectRaw('SUM(men_sex_tip) as men_sex_tip, SUM(men_labor_tip) as men_labor_tip, SUM(men_unspecified_tip) as men_unspecified_tip')
            ->selectRaw('SUM(women_sex_tip) as women_sex_tip, SUM(women_labor_tip) as women_labor_tip, SUM(women_unspecified_tip) as women_unspecified_tip')
            ->selectRaw('SUM(boys_sex_tip) as boys_sex_tip, SUM(boys_labor_tip) as boys_labor_tip, SUM(boys_unspecified_tip) as boys_unspecified_tip')
            ->selectRaw('SUM(girls_sex_tip) as girls_sex_tip, SUM(girls_labor_tip) as girls_labor_tip, SUM(girls_unspecified_tip) as girls_unspecified_tip')
            ->selectRaw('SUM(lgbtq_sex_tip) as lgbtq_sex_tip, SUM(lgbtq_labor_tip) as lgbtq_labor_tip, SUM(lgbtq_unspecified_tip) as lgbtq_unspecified_tip')
            ->selectRaw('SUM(foreign_sex_tip) as foreign_sex_tip, SUM(foreign_labor_tip) as foreign_labor_tip, SUM(foreign_unspecified_tip) as foreign_unspecified_tip')
            ->selectRaw('SUM(host_sex_tip) as host_sex_tip, SUM(host_labor_tip) as host_labor_tip, SUM(host_unspecified_tip) as host_unspecified_tip')
            ->first() ?? new ProtectionVictim(); // Agar null aye to khali model istemal karein

        // ReferralVictim -> $referralData (for $categories5)
        $referralData = ReferralVictim::whereIn('protection_statistics_id', $statsIds)
            ->selectRaw('SUM(total_sex_tip_referred) as total_sex_tip_referred, SUM(total_labor_tip_referred) as total_labor_tip_referred, SUM(total_unspecified_tip_referred) as total_unspecified_tip_referred')
            ->selectRaw('SUM(men_sex_tip_referred) as men_sex_tip_referred, SUM(men_labor_tip_referred) as men_labor_tip_referred, SUM(men_unspecified_tip_referred) as men_unspecified_tip_referred')
            ->selectRaw('SUM(women_sex_tip_referred) as women_sex_tip_referred, SUM(women_labor_tip_referred) as women_labor_tip_referred, SUM(women_unspecified_tip_referred) as women_unspecified_tip_referred')
            ->selectRaw('SUM(boys_sex_tip_referred) as boys_sex_tip_referred, SUM(boys_labor_tip_referred) as boys_labor_tip_referred, SUM(boys_unspecified_tip_referred) as boys_unspecified_tip_referred')
            ->selectRaw('SUM(girls_sex_tip_referred) as girls_sex_tip_referred, SUM(girls_labor_tip_referred) as girls_labor_tip_referred, SUM(girls_unspecified_tip_referred) as girls_unspecified_tip_referred')
            ->selectRaw('SUM(lgbtqi_sex_tip_referred) as lgbtqi_sex_tip_referred, SUM(lgbtqi_labor_tip_referred) as lgbtqi_labor_tip_referred, SUM(lgbtqi_unspecified_tip_referred) as lgbtqi_unspecified_tip_referred')
            ->selectRaw('SUM(foreign_sex_tip_referred) as foreign_sex_tip_referred, SUM(foreign_labor_tip_referred) as foreign_labor_tip_referred, SUM(foreign_unspecified_tip_referred) as foreign_unspecified_tip_referred')
            ->selectRaw('SUM(host_sex_tip_referred) as host_sex_tip_referred, SUM(host_labor_tip_referred) as host_labor_tip_referred, SUM(host_unspecified_tip_referred) as host_unspecified_tip_referred')
            ->first() ?? new ReferralVictim();

        // ProvidedService -> $serviceData (for $categories7, $categories11)
        $serviceData = ProvidedService::whereIn('protection_statistics_id', $statsIds)
    ->selectRaw('
        SUM(total_sex_tip_accommodation) AS total_sex_tip_accommodation,
        SUM(total_sex_tip_psychological) AS total_sex_tip_psychological,
        SUM(total_sex_tip_legal) AS total_sex_tip_legal,
        SUM(total_sex_tip_medical) AS total_sex_tip_medical,
        SUM(total_sex_tip_financial) AS total_sex_tip_financial,
        SUM(total_sex_tip_educational) AS total_sex_tip_educational,
        SUM(total_sex_tip_transportation) AS total_sex_tip_transportation,
        SUM(total_sex_tip_other) AS total_sex_tip_other,

        SUM(men_sex_tip_accommodation) AS men_sex_tip_accommodation,
        SUM(men_sex_tip_psychological) AS men_sex_tip_psychological,
        SUM(men_sex_tip_legal) AS men_sex_tip_legal,
        SUM(men_sex_tip_medical) AS men_sex_tip_medical,
        SUM(men_sex_tip_financial) AS men_sex_tip_financial,
        SUM(men_sex_tip_educational) AS men_sex_tip_educational,
        SUM(men_sex_tip_transportation) AS men_sex_tip_transportation,
        SUM(men_sex_tip_other) AS men_sex_tip_other,

        SUM(women_sex_tip_accommodation) AS women_sex_tip_accommodation,
        SUM(women_sex_tip_psychological) AS women_sex_tip_psychological,
        SUM(women_sex_tip_legal) AS women_sex_tip_legal,
        SUM(women_sex_tip_medical) AS women_sex_tip_medical,
        SUM(women_sex_tip_financial) AS women_sex_tip_financial,
        SUM(women_sex_tip_educational) AS women_sex_tip_educational,
        SUM(women_sex_tip_transportation) AS women_sex_tip_transportation,
        SUM(women_sex_tip_other) AS women_sex_tip_other,

        SUM(boys_sex_tip_accommodation) AS boys_sex_tip_accommodation,
        SUM(boys_sex_tip_psychological) AS boys_sex_tip_psychological,
        SUM(boys_sex_tip_legal) AS boys_sex_tip_legal,
        SUM(boys_sex_tip_medical) AS boys_sex_tip_medical,
        SUM(boys_sex_tip_financial) AS boys_sex_tip_financial,
        SUM(boys_sex_tip_educational) AS boys_sex_tip_educational,
        SUM(boys_sex_tip_transportation) AS boys_sex_tip_transportation,
        SUM(boys_sex_tip_other) AS boys_sex_tip_other,

        SUM(girls_sex_tip_accommodation) AS girls_sex_tip_accommodation,
        SUM(girls_sex_tip_psychological) AS girls_sex_tip_psychological,
        SUM(girls_sex_tip_legal) AS girls_sex_tip_legal,
        SUM(girls_sex_tip_medical) AS girls_sex_tip_medical,
        SUM(girls_sex_tip_financial) AS girls_sex_tip_financial,
        SUM(girls_sex_tip_educational) AS girls_sex_tip_educational,
        SUM(girls_sex_tip_transportation) AS girls_sex_tip_transportation,
        SUM(girls_sex_tip_other) AS girls_sex_tip_other,

        SUM(lgbtqi_sex_tip_accommodation) AS lgbtqi_sex_tip_accommodation,
        SUM(lgbtqi_sex_tip_psychological) AS lgbtqi_sex_tip_psychological,
        SUM(lgbtqi_sex_tip_legal) AS lgbtqi_sex_tip_legal,
        SUM(lgbtqi_sex_tip_medical) AS lgbtqi_sex_tip_medical,
        SUM(lgbtqi_sex_tip_financial) AS lgbtqi_sex_tip_financial,
        SUM(lgbtqi_sex_tip_educational) AS lgbtqi_sex_tip_educational,
        SUM(lgbtqi_sex_tip_transportation) AS lgbtqi_sex_tip_transportation,
        SUM(lgbtqi_sex_tip_other) AS lgbtqi_sex_tip_other,

        SUM(foreign_sex_tip_accommodation) AS foreign_sex_tip_accommodation,
        SUM(foreign_sex_tip_psychological) AS foreign_sex_tip_psychological,
        SUM(foreign_sex_tip_legal) AS foreign_sex_tip_legal,
        SUM(foreign_sex_tip_medical) AS foreign_sex_tip_medical,
        SUM(foreign_sex_tip_financial) AS foreign_sex_tip_financial,
        SUM(foreign_sex_tip_educational) AS foreign_sex_tip_educational,
        SUM(foreign_sex_tip_transportation) AS foreign_sex_tip_transportation,
        SUM(foreign_sex_tip_other) AS foreign_sex_tip_other,

        SUM(host_sex_tip_accommodation) AS host_sex_tip_accommodation,
        SUM(host_sex_tip_psychological) AS host_sex_tip_psychological,
        SUM(host_sex_tip_legal) AS host_sex_tip_legal,
        SUM(host_sex_tip_medical) AS host_sex_tip_medical,
        SUM(host_sex_tip_financial) AS host_sex_tip_financial,
        SUM(host_sex_tip_educational) AS host_sex_tip_educational,
        SUM(host_sex_tip_transportation) AS host_sex_tip_transportation,
        SUM(host_sex_tip_other) AS host_sex_tip_other
    ')
    ->first();


        // LaborVictim -> $laborData (for $categories12)
        $laborData = LaborVictim::whereIn('protection_statistics_id', $statsIds)
            ->selectRaw('SUM(labor_total_accommodation) as labor_total_accommodation, SUM(labor_total_psychological) as labor_total_psychological, SUM(labor_total_legal) as labor_total_legal, SUM(labor_total_medical) as labor_total_medical, SUM(labor_total_financial) as labor_total_financial, SUM(labor_total_educational) as labor_total_educational, SUM(labor_total_transportation) as labor_total_transportation, SUM(labor_total_other) as labor_total_other')
            ->selectRaw('SUM(labor_men_accommodation) as labor_men_accommodation, SUM(labor_men_psychological) as labor_men_psychological, SUM(labor_men_legal) as labor_men_legal, SUM(labor_men_medical) as labor_men_medical, SUM(labor_men_financial) as labor_men_financial, SUM(labor_men_educational) as labor_men_educational, SUM(labor_men_transportation) as labor_men_transportation, SUM(labor_men_other) as labor_men_other')
            ->selectRaw('SUM(labor_women_accommodation) as labor_women_accommodation, SUM(labor_women_psychological) as labor_women_psychological, SUM(labor_women_legal) as labor_women_legal, SUM(labor_women_medical) as labor_women_medical, SUM(labor_women_financial) as labor_women_financial, SUM(labor_women_educational) as labor_women_educational, SUM(labor_women_transportation) as labor_women_transportation, SUM(labor_women_other) as labor_women_other')
            ->selectRaw('SUM(labor_boys_accommodation) as labor_boys_accommodation, SUM(labor_boys_psychological) as labor_boys_psychological, SUM(labor_boys_legal) as labor_boys_legal, SUM(labor_boys_medical) as labor_boys_medical, SUM(labor_boys_financial) as labor_boys_financial, SUM(labor_boys_educational) as labor_boys_educational, SUM(labor_boys_transportation) as labor_boys_transportation, SUM(labor_boys_other) as labor_boys_other')
            ->selectRaw('SUM(labor_girls_accommodation) as labor_girls_accommodation, SUM(labor_girls_psychological) as labor_girls_psychological, SUM(labor_girls_legal) as labor_girls_legal, SUM(labor_girls_medical) as labor_girls_medical, SUM(labor_girls_financial) as labor_girls_financial, SUM(labor_girls_educational) as labor_girls_educational, SUM(labor_girls_transportation) as labor_girls_transportation, SUM(labor_girls_other) as labor_girls_other')
            ->selectRaw('SUM(labor_lgbtqi_accommodation) as labor_lgbtqi_accommodation, SUM(labor_lgbtqi_psychological) as labor_lgbtqi_psychological, SUM(labor_lgbtqi_legal) as labor_lgbtqi_legal, SUM(labor_lgbtqi_medical) as labor_lgbtqi_medical, SUM(labor_lgbtqi_financial) as labor_lgbtqi_financial, SUM(labor_lgbtqi_educational) as labor_lgbtqi_educational, SUM(labor_lgbtqi_transportation) as labor_lgbtqi_transportation, SUM(labor_lgbtqi_other) as labor_lgbtqi_other')
            ->selectRaw('SUM(labor_foreign_accommodation) as labor_foreign_accommodation, SUM(labor_foreign_psychological) as labor_foreign_psychological, SUM(labor_foreign_legal) as labor_foreign_legal, SUM(labor_foreign_medical) as labor_foreign_medical, SUM(labor_foreign_financial) as labor_foreign_financial, SUM(labor_foreign_educational) as labor_foreign_educational, SUM(labor_foreign_transportation) as labor_foreign_transportation, SUM(labor_foreign_other) as labor_foreign_other')
            ->selectRaw('SUM(labor_host_accommodation) as labor_host_accommodation, SUM(labor_host_psychological) as labor_host_psychological, SUM(labor_host_legal) as labor_host_legal, SUM(labor_host_medical) as labor_host_medical, SUM(labor_host_financial) as labor_host_financial, SUM(labor_host_educational) as labor_host_educational, SUM(labor_host_transportation) as labor_host_transportation, SUM(labor_host_other) as labor_host_other')
            ->first() ?? new LaborVictim();

        // ProtectionSom -> $somData (for $categories14)
   // ProtectionSom -> $somData (for $categories14)
$somData = ProtectionSom::whereIn('protection_statistics_id', $statsIds)
    ->selectRaw('SUM(total_sex_som_protected) as total_sex_som_protected, SUM(total_labor_som_protected) as total_labor_som_protected, SUM(total_unspecified_som_protected) as total_unspecified_som_protected')
    ->selectRaw('SUM(men_sex_som_protected) as men_sex_som_protected, SUM(men_labor_som_protected) as men_labor_som_protected, SUM(men_unspecified_som_protected) as men_unspecified_som_protected')
    ->selectRaw('SUM(women_sex_som_protected) as women_sex_som_protected, SUM(women_labor_som_protected) as women_labor_som_protected, SUM(women_unspecified_som_protected) as women_unspecified_som_protected')
    ->selectRaw('SUM(boys_sex_som_protected) as boys_sex_som_protected, SUM(boys_labor_som_protected) as boys_labor_som_protected, SUM(boys_unspecified_som_protected) as boys_unspecified_som_protected')

    // YEH LINE AB SAHI HAI:
    ->selectRaw('SUM(girls_sex_som_protected) as girls_sex_som_protected, SUM(girls_labor_som_protected) as girls_labor_som_protected, SUM(girls_unspecified_som_protected) as girls_unspecified_som_protected')

    ->selectRaw('SUM(lgbtqi_sex_som_protected) as lgbtqi_sex_som_protected, SUM(lgbtqi_labor_som_protected) as lgbtqi_labor_som_protected, SUM(lgbtqi_unspecified_som_protected) as lgbtqi_unspecified_som_protected')
    ->selectRaw('SUM(foreign_sex_som_protected) as foreign_sex_som_protected, SUM(foreign_labor_som_protected) as foreign_labor_som_protected, SUM(foreign_unspecified_som_protected) as foreign_unspecified_som_protected')
    ->selectRaw('SUM(host_sex_som_protected) as host_sex_som_protected, SUM(host_labor_som_protected) as host_labor_som_protected, SUM(host_unspecified_som_protected) as host_unspecified_som_protected')
    ->first() ?? new ProtectionSom();

        // ProvinceVictim -> $provinceData (for $categories15, $categories16)
        // Facility data ko SUM nahi karna. Hum range mein se sab se latest facility info dikhayeinge.
        $provinceData = ProvinceVictim::whereIn('protection_statistics_id', $statsIds)
                            ->latest() // 'created_at' ya 'updated_at' ke hisab se
                            ->firstOrNew(); // Agar null aye to khali object

        // Awareness -> $awarenessData (for $categories_pamphlets)
        $awarenessData = Awareness::whereIn('protection_statistics_id', $statsIds)
            ->selectRaw('SUM(urdu_pamphlets) as urdu_pamphlets, SUM(english_pamphlets) as english_pamphlets')
            ->first() ?? new Awareness();

        // ProtectionStatistic (Main Table) -> $mainRecord (for $categories13)
        // Iska data $mainRecords (collection) se SUM karna hoga
      $mainRecord = new \stdClass();// Khali object
        $mainRecord->total_sex_tip_protected = $mainRecords->sum('total_sex_tip_protected');
        $mainRecord->total_labor_tip_protected = $mainRecords->sum('total_labor_tip_protected');
        $mainRecord->total_unspecified_tip_protected = $mainRecords->sum('total_unspecified_tip_protected');
        $mainRecord->men_sex_tip_protected = $mainRecords->sum('men_sex_tip_protected');
        $mainRecord->men_labor_tip_protected = $mainRecords->sum('men_labor_tip_protected');
        $mainRecord->men_unspecified_tip_protected = $mainRecords->sum('men_unspecified_tip_protected');
        $mainRecord->women_sex_tip_protected = $mainRecords->sum('women_sex_tip_protected');
        $mainRecord->women_labor_tip_protected = $mainRecords->sum('women_labor_tip_protected');
        $mainRecord->women_unspecified_tip_protected = $mainRecords->sum('women_unspecified_tip_protected');
        $mainRecord->boys_sex_tip_protected = $mainRecords->sum('boys_sex_tip_protected');
        $mainRecord->boys_labor_tip_protected = $mainRecords->sum('boys_labor_tip_protected');
        $mainRecord->boys_unspecified_tip_protected = $mainRecords->sum('boys_unspecified_tip_protected');
        $mainRecord->girls_sex_tip_protected = $mainRecords->sum('girls_sex_tip_protected');
        $mainRecord->girls_labor_tip_protected = $mainRecords->sum('girls_labor_tip_protected');
        $mainRecord->girls_unspecified_tip_protected = $mainRecords->sum('girls_unspecified_tip_protected');
        $mainRecord->lgbtqi_sex_tip_protected = $mainRecords->sum('lgbtqi_sex_tip_protected');
        $mainRecord->lgbtqi_labor_tip_protected = $mainRecords->sum('lgbtqi_labor_tip_protected');
        $mainRecord->lgbtqi_unspecified_tip_protected = $mainRecords->sum('lgbtqi_unspecified_tip_protected');
        $mainRecord->foreign_sex_tip_protected = $mainRecords->sum('foreign_sex_tip_protected');
        $mainRecord->foreign_labor_tip_protected = $mainRecords->sum('foreign_labor_tip_protected');
        $mainRecord->foreign_unspecified_tip_protected = $mainRecords->sum('foreign_unspecified_tip_protected');
        $mainRecord->host_sex_tip_protected = $mainRecords->sum('host_sex_tip_protected');
        $mainRecord->host_labor_tip_protected = $mainRecords->sum('host_labor_tip_protected');
        $mainRecord->host_unspecified_tip_protected = $mainRecords->sum('host_unspecified_tip_protected');


        // --- NAYA LOGIC KHATAM ---

        // 5. Prepare Header Info
        // Header ko date range ke hisab se set karein
        $province = $userDistrict ?? 'N/A';
        $year = ($startDate && $endDate) ? ($startDate . ' to ' . $endDate) : date('Y');
        $quarter = ($startDate && $endDate) ? 'Date Range Report' : 'Latest Report';


        // 6. Build Arrays for Blade File
        // Yeh logic bilkul aapke purane function jesa hai.
        // Yeh ab $victimData, $referralData etc. ki SUMMED values istemal karega.

        // TABLE 2a.(2) -> $categories
        $categories = [
            'Men' => [
                'sex_tip'     => $victimData->men_sex_tip ?? 0,
                'labour_tip'  => $victimData->men_labor_tip ?? 0,
                'unspecified' => $victimData->men_unspecified_tip ?? 0,
                'total'       => ($victimData->men_sex_tip ?? 0) + ($victimData->men_labor_tip ?? 0) + ($victimData->men_unspecified_tip ?? 0),
            ],
            'Women' => [
                'sex_tip'     => $victimData->women_sex_tip ?? 0,
                'labour_tip'  => $victimData->women_labor_tip ?? 0,
                'unspecified' => $victimData->women_unspecified_tip ?? 0,
                'total'       => ($victimData->women_sex_tip ?? 0) + ($victimData->women_labor_tip ?? 0) + ($victimData->women_unspecified_tip ?? 0),
            ],
            'Boys (under 18)' => [
                'sex_tip'     => $victimData->boys_sex_tip ?? 0,
                'labour_tip'  => $victimData->boys_labor_tip ?? 0,
                'unspecified' => $victimData->boys_unspecified_tip ?? 0,
                'total'       => ($victimData->boys_sex_tip ?? 0) + ($victimData->boys_labor_tip ?? 0) + ($victimData->boys_unspecified_tip ?? 0),
            ],
            'Girls (under 18)' => [
                'sex_tip'     => $victimData->girls_sex_tip ?? 0,
                'labour_tip'  => $victimData->girls_labor_tip ?? 0,
                'unspecified' => $victimData->girls_unspecified_tip ?? 0,
                'total'       => ($victimData->girls_sex_tip ?? 0) + ($victimData->girls_labor_tip ?? 0) + ($victimData->girls_unspecified_tip ?? 0),
            ],
            'LGBTQ1+ persons' => [
                'sex_tip'     => $victimData->lgbtq_sex_tip ?? 0,
                'labour_tip'  => $victimData->lgbtq_labor_tip ?? 0,
                'unspecified' => $victimData->lgbtq_unspecified_tip ?? 0,
                'total'       => ($victimData->lgbtq_sex_tip ?? 0) + ($victimData->lgbtq_labor_tip ?? 0) + ($victimData->lgbtq_unspecified_tip ?? 0),
            ],
            'Foreign nationals (if available, from what countries?)' => [
                'sex_tip'     => $victimData->foreign_sex_tip ?? 0,
                'labour_tip'  => $victimData->foreign_labor_tip ?? 0,
                'unspecified' => $victimData->foreign_unspecified_tip ?? 0,
                'total'       => ($victimData->foreign_sex_tip ?? 0) + ($victimData->foreign_labor_tip ?? 0) + ($victimData->foreign_unspecified_tip ?? 0),
            ],
            'Host country nationals (in country)' => [
                'sex_tip'     => $victimData->host_sex_tip ?? 0,
                'labour_tip'  => $victimData->host_labor_tip ?? 0,
                'unspecified' => $victimData->host_unspecified_tip ?? 0,
                'total'       => ($victimData->host_sex_tip ?? 0) + ($victimData->host_labor_tip ?? 0) + ($victimData->host_unspecified_tip ?? 0),
            ],
        ];
        // dd($categories);
        // TABLE 2b.(3) -> $categories5
        $categories5 = [
            'Overall Total' => [
                'sex_tip'     => $referralData->total_sex_tip_referred ?? 0,
                'labour_tip'  => $referralData->total_labor_tip_referred ?? 0,
                'unspecified' => $referralData->total_unspecified_tip_referred ?? 0,
                'total'       => ($referralData->total_sex_tip_referred ?? 0) + ($referralData->total_labor_tip_referred ?? 0) + ($referralData->total_unspecified_tip_referred ?? 0),
            ],
            'Men' => [
                'sex_tip'     => $referralData->men_sex_tip_referred ?? 0,
                'labour_tip'  => $referralData->men_labor_tip_referred ?? 0,
                'unspecified' => $referralData->men_unspecified_tip_referred ?? 0,
                'total'       => ($referralData->men_sex_tip_referred ?? 0) + ($referralData->men_labor_tip_referred ?? 0) + ($referralData->men_unspecified_tip_referred ?? 0),
            ],
            'Women' => [
                'sex_tip'     => $referralData->women_sex_tip_referred ?? 0,
                'labour_tip'  => $referralData->women_labor_tip_referred ?? 0,
                'unspecified' => $referralData->women_unspecified_tip_referred ?? 0,
                'total'       => ($referralData->women_sex_tip_referred ?? 0) + ($referralData->women_labor_tip_referred ?? 0) + ($referralData->women_unspecified_tip_referred ?? 0),
            ],
            'Boys (under 18)' => [
                'sex_tip'     => $referralData->boys_sex_tip_referred ?? 0,
                'labour_tip'  => $referralData->boys_labor_tip_referred ?? 0,
                'unspecified' => $referralData->boys_unspecified_tip_referred ?? 0,
                'total'       => ($referralData->boys_sex_tip_referred ?? 0) + ($referralData->boys_labor_tip_referred ?? 0) + ($referralData->boys_unspecified_tip_referred ?? 0),
            ],
            'Girls (under 18)' => [
                'sex_tip'     => $referralData->girls_sex_tip_referred ?? 0,
                'labour_tip'  => $referralData->girls_labor_tip_referred ?? 0,
                'unspecified' => $referralData->girls_unspecified_tip_referred ?? 0,
                'total'       => ($referralData->girls_sex_tip_referred ?? 0) + ($referralData->girls_labor_tip_referred ?? 0) + ($referralData->girls_unspecified_tip_referred ?? 0),
            ],
            'LGBTQ1+ persons' => [
                'sex_tip'     => $referralData->lgbtqi_sex_tip_referred ?? 0,
                'labour_tip'  => $referralData->lgbtqi_labor_tip_referred ?? 0,
                'unspecified' => $referralData->lgbtqi_unspecified_tip_referred ?? 0,
                'total'       => ($referralData->lgbtqi_sex_tip_referred ?? 0) + ($referralData->lgbtqi_labor_tip_referred ?? 0) + ($referralData->lgbtqi_unspecified_tip_referred ?? 0),
            ],
            'Foreign nationals' => [
                'sex_tip'     => $referralData->foreign_sex_tip_referred ?? 0,
                'labour_tip'  => $referralData->foreign_labor_tip_referred ?? 0,
                'unspecified' => $referralData->foreign_unspecified_tip_referred ?? 0,
                'total'       => ($referralData->foreign_sex_tip_referred ?? 0) + ($referralData->foreign_labor_tip_referred ?? 0) + ($referralData->foreign_unspecified_tip_referred ?? 0),
            ],
            'Host country nationals (in country)' => [
                'sex_tip'     => $referralData->host_sex_tip_referred ?? 0,
                'labour_tip'  => $referralData->host_labor_tip_referred ?? 0,
                'unspecified' => $referralData->host_unspecified_tip_referred ?? 0,
                'total'       => ($referralData->host_sex_tip_referred ?? 0) + ($referralData->host_labor_tip_referred ?? 0) + ($referralData->host_unspecified_tip_referred ?? 0),
            ],
            'Host country nationals (abroad, e.g., by consular services)' => [
                'sex_tip' => 0, 'labour_tip' => 0, 'unspecified' => 0, 'total' => 0
            ],
        ];

        // TABLE 2.c (1) -> $categories7
        $categories7 = [
            'Overall Total' => [
                'sex_tip'     => $serviceData->total_sex_tip ?? 0,
                'labour_tip'  => $serviceData->total_labor_tip ?? 0,
                'unspecified' => $serviceData->total_unspecified_tip ?? 0,
                'total'       => ($serviceData->total_sex_tip ?? 0) + ($serviceData->total_labor_tip ?? 0) + ($serviceData->total_unspecified_tip ?? 0),
            ],
             'Men' => [
                'sex_tip'     => $serviceData->men_sex_tip ?? 0,
                'labour_tip'  => $serviceData->men_labor_tip ?? 0,
                'unspecified' => $serviceData->men_unspecified_tip ?? 0,
                'total'       => ($serviceData->men_sex_tip ?? 0) + ($serviceData->men_labor_tip ?? 0) + ($serviceData->men_unspecified_tip ?? 0),
            ],
            'Women' => [
                'sex_tip'     => $serviceData->women_sex_tip ?? 0,
                'labour_tip'  => $serviceData->women_labor_tip ?? 0,
                'unspecified' => $serviceData->women_unspecified_tip ?? 0,
                'total'       => ($serviceData->women_sex_tip ?? 0) + ($serviceData->women_labor_tip ?? 0) + ($serviceData->women_unspecified_tip ?? 0),
            ],
            'Boys (under 18)' => [
                'sex_tip'     => $serviceData->boys_sex_tip ?? 0,
                'labour_tip'  => $serviceData->boys_labor_tip ?? 0,
                'unspecified' => $serviceData->boys_unspecified_tip ?? 0,
                'total'       => ($serviceData->boys_sex_tip ?? 0) + ($serviceData->boys_labor_tip ?? 0) + ($serviceData->boys_unspecified_tip ?? 0),
            ],
            'Girls (under 18)' => [
                'sex_tip'     => $serviceData->girls_sex_tip ?? 0,
                'labour_tip'  => $serviceData->girls_labor_tip ?? 0,
                'unspecified' => $serviceData->girls_unspecified_tip ?? 0,
                'total'       => ($serviceData->girls_sex_tip ?? 0) + ($serviceData->girls_labor_tip ?? 0) + ($serviceData->girls_unspecified_tip ?? 0),
            ],
            'LGBTQ1+ persons' => [
                'sex_tip'     => $serviceData->lgbtq_sex_tip ?? 0,
                'labour_tip'  => $serviceData->lgbtq_labor_tip ?? 0,
                'unspecified' => $serviceData->lgbtq_unspecified_tip ?? 0,
                'total'       => ($serviceData->lgbtq_sex_tip ?? 0) + ($serviceData->lgbtq_labor_tip ?? 0) + ($serviceData->lgbtq_unspecified_tip ?? 0),
            ],
            'Foreign nationals (if available, from what countries?)' => [
                'sex_tip'     => $serviceData->foreign_sex_tip ?? 0,
                'labour_tip'  => $serviceData->foreign_labor_tip ?? 0,
                'unspecified' => $serviceData->foreign_unspecified_tip ?? 0,
                'total'       => ($serviceData->foreign_sex_tip ?? 0) + ($serviceData->foreign_labor_tip ?? 0) + ($serviceData->foreign_unspecified_tip ?? 0),
            ],
            'Host country nationals (in country)' => [
                'sex_tip'     => $serviceData->host_sex_tip ?? 0,
                'labour_tip'  => $serviceData->host_labor_tip ?? 0,
                'unspecified' => $serviceData->host_unspecified_tip ?? 0,
                'total'       => ($serviceData->host_sex_tip ?? 0) + ($serviceData->host_labor_tip ?? 0) + ($serviceData->host_unspecified_tip ?? 0),
            ],
            'Host country nationals (abroad, e.g., by consular services; if available, in what countries?)' => [
                'sex_tip' => 0, 'labour_tip' => 0, 'unspecified' => 0, 'total' => 0
            ],
        ];

        // TABLE 2.c (5) Sex -> $categories11
        $categories11 = [
            'Overall Total' => [
                'accommodation' => $serviceData->total_sex_tip_accommodation ?? 0,
                'psychological_aid' => $serviceData->total_sex_tip_psychological ?? 0,
                'legal_aid' => $serviceData->total_sex_tip_legal ?? 0,
                'medical' => $serviceData->total_sex_tip_medical ?? 0,
                'financial' => $serviceData->total_sex_tip_financial ?? 0,
                'education' => $serviceData->total_sex_tip_educational ?? 0,
                'transportation' => $serviceData->total_sex_tip_transportation ?? 0,
                'any_other' => $serviceData->total_sex_tip_other ?? 0,
                'total' => ($serviceData->total_sex_tip_accommodation ?? 0) + ($serviceData->total_sex_tip_psychological ?? 0) + ($serviceData->total_sex_tip_legal ?? 0) + ($serviceData->total_sex_tip_medical ?? 0) + ($serviceData->total_sex_tip_financial ?? 0) + ($serviceData->total_sex_tip_educational ?? 0) + ($serviceData->total_sex_tip_transportation ?? 0) + ($serviceData->total_sex_tip_other ?? 0),
            ],
            'Men' => [
                'accommodation' => $serviceData->men_sex_tip_accommodation ?? 0,
                'psychological_aid' => $serviceData->men_sex_tip_psychological ?? 0,
                'legal_aid' => $serviceData->men_sex_tip_legal ?? 0,
                'medical' => $serviceData->men_sex_tip_medical ?? 0,
                'financial' => $serviceData->men_sex_tip_financial ?? 0,
                'education' => $serviceData->men_sex_tip_educational ?? 0,
                'transportation' => $serviceData->men_sex_tip_transportation ?? 0,
                'any_other' => $serviceData->men_sex_tip_other ?? 0,
                'total' => ($serviceData->men_sex_tip_accommodation ?? 0) + ($serviceData->men_sex_tip_psychological ?? 0) + ($serviceData->men_sex_tip_legal ?? 0) + ($serviceData->men_sex_tip_medical ?? 0) + ($serviceData->men_sex_tip_financial ?? 0) + ($serviceData->men_sex_tip_educational ?? 0) + ($serviceData->men_sex_tip_transportation ?? 0) + ($serviceData->men_sex_tip_other ?? 0),
            ],
            'Women' => [
                'accommodation' => $serviceData->women_sex_tip_accommodation ?? 0,
                'psychological_aid' => $serviceData->women_sex_tip_psychological ?? 0,
                'legal_aid' => $serviceData->women_sex_tip_legal ?? 0,
                'medical' => $serviceData->women_sex_tip_medical ?? 0,
                'financial' => $serviceData->women_sex_tip_financial ?? 0,
                'education' => $serviceData->women_sex_tip_educational ?? 0,
                'transportation' => $serviceData->women_sex_tip_transportation ?? 0,
                'any_other' => $serviceData->women_sex_tip_other ?? 0,
                'total' => ($serviceData->women_sex_tip_accommodation ?? 0) + ($serviceData->women_sex_tip_psychological ?? 0) + ($serviceData->women_sex_tip_legal ?? 0) + ($serviceData->women_sex_tip_medical ?? 0) + ($serviceData->women_sex_tip_financial ?? 0) + ($serviceData->women_sex_tip_educational ?? 0) + ($serviceData->women_sex_tip_transportation ?? 0) + ($serviceData->women_sex_tip_other ?? 0),
            ],
            'Boys (under 18)' => [
                'accommodation' => $serviceData->boys_sex_tip_accommodation ?? 0,
                'psychological_aid' => $serviceData->boys_sex_tip_psychological ?? 0,
                'legal_aid' => $serviceData->boys_sex_tip_legal ?? 0,
                'medical' => $serviceData->boys_sex_tip_medical ?? 0,
                'financial' => $serviceData->boys_sex_tip_financial ?? 0,
                'education' => $serviceData->boys_sex_tip_educational ?? 0,
                'transportation' => $serviceData->boys_sex_tip_transportation ?? 0,
                'any_other' => $serviceData->boys_sex_tip_other ?? 0,
                'total' => ($serviceData->boys_sex_tip_accommodation ?? 0) + ($serviceData->boys_sex_tip_psychological ?? 0) + ($serviceData->boys_sex_tip_legal ?? 0) + ($serviceData->boys_sex_tip_medical ?? 0) + ($serviceData->boys_sex_tip_financial ?? 0) + ($serviceData->boys_sex_tip_educational ?? 0) + ($serviceData->boys_sex_tip_transportation ?? 0) + ($serviceData->boys_sex_tip_other ?? 0),
            ],
            'Girls (under 18)' => [
                'accommodation' => $serviceData->girls_sex_tip_accommodation ?? 0,
                'psychological_aid' => $serviceData->girls_sex_tip_psychological ?? 0,
                'legal_aid' => $serviceData->girls_sex_tip_legal ?? 0,
                'medical' => $serviceData->girls_sex_tip_medical ?? 0,
                'financial' => $serviceData->girls_sex_tip_financial ?? 0,
                'education' => $serviceData->girls_sex_tip_educational ?? 0,
                'transportation' => $serviceData->girls_sex_tip_transportation ?? 0,
                'any_other' => $serviceData->girls_sex_tip_other ?? 0,
                'total' => ($serviceData->girls_sex_tip_accommodation ?? 0) + ($serviceData->girls_sex_tip_psychological ?? 0) + ($serviceData->girls_sex_tip_legal ?? 0) + ($serviceData->girls_sex_tip_medical ?? 0) + ($serviceData->girls_sex_tip_financial ?? 0) + ($serviceData->girls_sex_tip_educational ?? 0) + ($serviceData->girls_sex_tip_transportation ?? 0) + ($serviceData->girls_sex_tip_other ?? 0),
            ],
            'LGBTQ1+ persons' => [
                'accommodation' => $serviceData->lgbtqi_sex_tip_accommodation ?? 0,
                'psychological_aid' => $serviceData->lgbtqi_sex_tip_psychological ?? 0,
                'legal_aid' => $serviceData->lgbtqi_sex_tip_legal ?? 0,
                'medical' => $serviceData->lgbtqi_sex_tip_medical ?? 0,
                'financial' => $serviceData->lgbtqi_sex_tip_financial ?? 0,
                'education' => $serviceData->lgbtqi_sex_tip_educational ?? 0,
                'transportation' => $serviceData->lgbtqi_sex_tip_transportation ?? 0,
                'any_other' => $serviceData->lgbtqi_sex_tip_other ?? 0,
                'total' => ($serviceData->lgbtqi_sex_tip_accommodation ?? 0) + ($serviceData->lgbtqi_sex_tip_psychological ?? 0) + ($serviceData->lgbtqi_sex_tip_legal ?? 0) + ($serviceData->lgbtqi_sex_tip_medical ?? 0) + ($serviceData->lgbtqi_sex_tip_financial ?? 0) + ($serviceData->lgbtqi_sex_tip_educational ?? 0) + ($serviceData->lgbtqi_sex_tip_transportation ?? 0) + ($serviceData->lgbtqi_sex_tip_other ?? 0),
            ],
            'Foreign nationals' => [
                'accommodation' => $serviceData->foreign_sex_tip_accommodation ?? 0,
                'psychological_aid' => $serviceData->foreign_sex_tip_psychological ?? 0,
                'legal_aid' => $serviceData->foreign_sex_tip_legal ?? 0,
                'medical' => $serviceData->foreign_sex_tip_medical ?? 0,
                'financial' => $serviceData->foreign_sex_tip_financial ?? 0,
                'education' => $serviceData->foreign_sex_tip_educational ?? 0,
                'transportation' => $serviceData->foreign_sex_tip_transportation ?? 0,
                'any_other' => $serviceData->foreign_sex_tip_other ?? 0,
                'total' => ($serviceData->foreign_sex_tip_accommodation ?? 0) + ($serviceData->foreign_sex_tip_psychological ?? 0) + ($serviceData->foreign_sex_tip_legal ?? 0) + ($serviceData->foreign_sex_tip_medical ?? 0) + ($serviceData->foreign_sex_tip_financial ?? 0) + ($serviceData->foreign_sex_tip_educational ?? 0) + ($serviceData->foreign_sex_tip_transportation ?? 0) + ($serviceData->foreign_sex_tip_other ?? 0),
            ],
            'Host country nationals (in country)' => [
                'accommodation' => $serviceData->host_sex_tip_accommodation ?? 0,
                'psychological_aid' => $serviceData->host_sex_tip_psychological ?? 0,
                'legal_aid' => $serviceData->host_sex_tip_legal ?? 0,
                'medical' => $serviceData->host_sex_tip_medical ?? 0,
                'financial' => $serviceData->host_sex_tip_financial ?? 0,
                'education' => $serviceData->host_sex_tip_educational ?? 0,
                'transportation' => $serviceData->host_sex_tip_transportation ?? 0,
                'any_other' => $serviceData->host_sex_tip_other ?? 0,
                'total' => ($serviceData->host_sex_tip_accommodation ?? 0) + ($serviceData->host_sex_tip_psychological ?? 0) + ($serviceData->host_sex_tip_legal ?? 0) + ($serviceData->host_sex_tip_medical ?? 0) + ($serviceData->host_sex_tip_financial ?? 0) + ($serviceData->host_sex_tip_educational ?? 0) + ($serviceData->host_sex_tip_transportation ?? 0) + ($serviceData->host_sex_tip_other ?? 0),
            ],
            'Host country nationals (abroad, e.g., by consular services)' => [
                'accommodation' => 0, 'psychological_aid' => 0, 'legal_aid' => 0, 'medical' => 0, 'financial' => 0, 'education' => 0, 'transportation' => 0, 'any_other' => 0, 'total' => 0
            ],
        ];

        // TABLE 2.c (5) Labour -> $categories12
        $categories12 = [
            'Overall Total' => [
                'accommodation' => $laborData->labor_total_accommodation ?? 0,
                'psychological_aid' => $laborData->labor_total_psychological ?? 0,
                'legal_aid' => $laborData->labor_total_legal ?? 0,
                'medical' => $laborData->labor_total_medical ?? 0,
                'financial' => $laborData->labor_total_financial ?? 0,
                'education' => $laborData->labor_total_educational ?? 0,
                'transportation' => $laborData->labor_total_transportation ?? 0,
                'any_other' => $laborData->labor_total_other ?? 0,
                'total' => ($laborData->labor_total_accommodation ?? 0) + ($laborData->labor_total_psychological ?? 0) + ($laborData->labor_total_legal ?? 0) + ($laborData->labor_total_medical ?? 0) + ($laborData->labor_total_financial ?? 0) + ($laborData->labor_total_educational ?? 0) + ($laborData->labor_total_transportation ?? 0) + ($laborData->labor_total_other ?? 0),
            ],
            'Men' => [
                'accommodation' => $laborData->labor_men_accommodation ?? 0,
                'psychological_aid' => $laborData->labor_men_psychological ?? 0,
                'legal_aid' => $laborData->labor_men_legal ?? 0,
                'medical' => $laborData->labor_men_medical ?? 0,
                'financial' => $laborData->labor_men_financial ?? 0,
                'education' => $laborData->labor_men_educational ?? 0,
                'transportation' => $laborData->labor_men_transportation ?? 0,
                'any_other' => $laborData->labor_men_other ?? 0,
                'total' => ($laborData->labor_men_accommodation ?? 0) + ($laborData->labor_men_psychological ?? 0) + ($laborData->labor_men_legal ?? 0) + ($laborData->labor_men_medical ?? 0) + ($laborData->labor_men_financial ?? 0) + ($laborData->labor_men_educational ?? 0) + ($laborData->labor_men_transportation ?? 0) + ($laborData->labor_men_other ?? 0),
            ],
            'Women' => [
                'accommodation' => $laborData->labor_women_accommodation ?? 0,
                'psychological_aid' => $laborData->labor_women_psychological ?? 0,
                'legal_aid' => $laborData->labor_women_legal ?? 0,
                'medical' => $laborData->labor_women_medical ?? 0,
                'financial' => $laborData->labor_women_financial ?? 0,
                'education' => $laborData->labor_women_educational ?? 0,
                'transportation' => $laborData->labor_women_transportation ?? 0,
                'any_other' => $laborData->labor_women_other ?? 0,
                'total' => ($laborData->labor_women_accommodation ?? 0) + ($laborData->labor_women_psychological ?? 0) + ($laborData->labor_women_legal ?? 0) + ($laborData->labor_women_medical ?? 0) + ($laborData->labor_women_financial ?? 0) + ($laborData->labor_women_educational ?? 0) + ($laborData->labor_women_transportation ?? 0) + ($laborData->labor_women_other ?? 0),
            ],
            'Boys (under 18)' => [
                'accommodation' => $laborData->labor_boys_accommodation ?? 0,
                'psychological_aid' => $laborData->labor_boys_psychological ?? 0,
                'legal_aid' => $laborData->labor_boys_legal ?? 0,
                'medical' => $laborData->labor_boys_medical ?? 0,
                'financial' => $laborData->labor_boys_financial ?? 0,
                'education' => $laborData->labor_boys_educational ?? 0,
                'transportation' => $laborData->labor_boys_transportation ?? 0,
                'any_other' => $laborData->labor_boys_other ?? 0,
                'total' => ($laborData->labor_boys_accommodation ?? 0) + ($laborData->labor_boys_psychological ?? 0) + ($laborData->labor_boys_legal ?? 0) + ($laborData->labor_boys_medical ?? 0) + ($laborData->labor_boys_financial ?? 0) + ($laborData->labor_boys_educational ?? 0) + ($laborData->labor_boys_transportation ?? 0) + ($laborData->labor_boys_other ?? 0),
            ],
            'Girls (under 18)' => [
                'accommodation' => $laborData->labor_girls_accommodation ?? 0,
                'psychological_aid' => $laborData->labor_girls_psychological ?? 0,
                'legal_aid' => $laborData->labor_girls_legal ?? 0,
                'medical' => $laborData->labor_girls_medical ?? 0,
                'financial' => $laborData->labor_girls_financial ?? 0,
                'education' => $laborData->labor_girls_educational ?? 0,
                'transportation' => $laborData->labor_girls_transportation ?? 0,
                'any_other' => $laborData->labor_girls_other ?? 0,
                'total' => ($laborData->labor_girls_accommodation ?? 0) + ($laborData->labor_girls_psychological ?? 0) + ($laborData->labor_girls_legal ?? 0) + ($laborData->labor_girls_medical ?? 0) + ($laborData->labor_girls_financial ?? 0) + ($laborData->labor_girls_educational ?? 0) + ($laborData->labor_girls_transportation ?? 0) + ($laborData->labor_girls_other ?? 0),
            ],
            'LGBTQ1+ persons' => [
                'accommodation' => $laborData->labor_lgbtqi_accommodation ?? 0,
                'psychological_aid' => $laborData->labor_lgbtqi_psychological ?? 0,
                'legal_aid' => $laborData->labor_lgbtqi_legal ?? 0,
                'medical' => $laborData->labor_lgbtqi_medical ?? 0,
                'financial' => $laborData->labor_lgbtqi_financial ?? 0,
                'education' => $laborData->labor_lgbtqi_educational ?? 0,
                'transportation' => $laborData->labor_lgbtqi_transportation ?? 0,
                'any_other' => $laborData->labor_lgbtqi_other ?? 0,
                'total' => ($laborData->labor_lgbtqi_accommodation ?? 0) + ($laborData->labor_lgbtqi_psychological ?? 0) + ($laborData->labor_lgbtqi_legal ?? 0) + ($laborData->labor_lgbtqi_medical ?? 0) + ($laborData->labor_lgbtqi_financial ?? 0) + ($laborData->labor_lgbtqi_educational ?? 0) + ($laborData->labor_lgbtqi_transportation ?? 0) + ($laborData->labor_lgbtqi_other ?? 0),
            ],
            'Foreign nationals' => [
                'accommodation' => $laborData->labor_foreign_accommodation ?? 0,
                'psychological_aid' => $laborData->labor_foreign_psychological ?? 0,
                'legal_aid' => $laborData->labor_foreign_legal ?? 0,
                'medical' => $laborData->labor_foreign_medical ?? 0,
                'financial' => $laborData->labor_foreign_financial ?? 0,
                'education' => $laborData->labor_foreign_educational ?? 0,
                'transportation' => $laborData->labor_foreign_transportation ?? 0,
                'any_other' => $laborData->labor_foreign_other ?? 0,
                'total' => ($laborData->labor_foreign_accommodation ?? 0) + ($laborData->labor_foreign_psychological ?? 0) + ($laborData->labor_foreign_legal ?? 0) + ($laborData->labor_foreign_medical ?? 0) + ($laborData->labor_foreign_financial ?? 0) + ($laborData->labor_foreign_educational ?? 0) + ($laborData->labor_foreign_transportation ?? 0) + ($laborData->labor_foreign_other ?? 0),
            ],
            'Host country nationals (in country)' => [
                'accommodation' => $laborData->labor_host_accommodation ?? 0,
                'psychological_aid' => $laborData->labor_host_psychological ?? 0,
                'legal_aid' => $laborData->labor_host_legal ?? 0,
                'medical' => $laborData->labor_host_medical ?? 0,
                'financial' => $laborData->labor_host_financial ?? 0,
                'education' => $laborData->labor_host_educational ?? 0,
                'transportation' => $laborData->labor_host_transportation ?? 0,
                'any_other' => $laborData->labor_host_other ?? 0,
                'total' => ($laborData->labor_host_accommodation ?? 0) + ($laborData->labor_host_psychological ?? 0) + ($laborData->labor_host_legal ?? 0) + ($laborData->labor_host_medical ?? 0) + ($laborData->labor_host_financial ?? 0) + ($laborData->labor_host_educational ?? 0) + ($laborData->labor_host_transportation ?? 0) + ($laborData->labor_host_other ?? 0),
            ],
            'Host country nationals (abroad, e.g., by consular services)' => [
                'accommodation' => 0, 'psychological_aid' => 0, 'legal_aid' => 0, 'medical' => 0, 'financial' => 0, 'education' => 0, 'transportation' => 0, 'any_other' => 0, 'total' => 0
            ],
        ];

        // TABLE 2d.(1) -> $categories13
        // Yeh ab $mainRecord (jo ab summed object hai) se values lega
        $categories13 = [
            'Overall Total' => [
                'sex_tip'     => $mainRecord->total_sex_tip_protected ?? 0,
                'labour_tip'  => $mainRecord->total_labor_tip_protected ?? 0,
                'unspecified' => $mainRecord->total_unspecified_tip_protected ?? 0,
                'total'       => ($mainRecord->total_sex_tip_protected ?? 0) + ($mainRecord->total_labor_tip_protected ?? 0) + ($mainRecord->total_unspecified_tip_protected ?? 0),
            ],
            'Men' => [
                'sex_tip'     => $mainRecord->men_sex_tip_protected ?? 0,
                'labour_tip'  => $mainRecord->men_labor_tip_protected ?? 0,
                'unspecified' => $mainRecord->men_unspecified_tip_protected ?? 0,
                'total'       => ($mainRecord->men_sex_tip_protected ?? 0) + ($mainRecord->men_labor_tip_protected ?? 0) + ($mainRecord->men_unspecified_tip_protected ?? 0),
            ],
            'Women' => [
                'sex_tip'     => $mainRecord->women_sex_tip_protected ?? 0,
                'labour_tip'  => $mainRecord->women_labor_tip_protected ?? 0,
                'unspecified' => $mainRecord->women_unspecified_tip_protected ?? 0,
                'total'       => ($mainRecord->women_sex_tip_protected ?? 0) + ($mainRecord->women_labor_tip_protected ?? 0) + ($mainRecord->women_unspecified_tip_protected ?? 0),
            ],
            'Boys (under 18)' => [
                'sex_tip'     => $mainRecord->boys_sex_tip_protected ?? 0,
                'labour_tip'  => $mainRecord->boys_labor_tip_protected ?? 0,
                'unspecified' => $mainRecord->boys_unspecified_tip_protected ?? 0,
                'total'       => ($mainRecord->boys_sex_tip_protected ?? 0) + ($mainRecord->boys_labor_tip_protected ?? 0) + ($mainRecord->boys_unspecified_tip_protected ?? 0),
            ],
            'Girls (under 18)' => [
                'sex_tip'     => $mainRecord->girls_sex_tip_protected ?? 0,
                'labour_tip'  => $mainRecord->girls_labor_tip_protected ?? 0,
                'unspecified' => $mainRecord->girls_unspecified_tip_protected ?? 0,
                'total'       => ($mainRecord->girls_sex_tip_protected ?? 0) + ($mainRecord->girls_labor_tip_protected ?? 0) + ($mainRecord->girls_unspecified_tip_protected ?? 0),
            ],
            'LGBTQ1+ persons' => [
                'sex_tip'     => $mainRecord->lgbtqi_sex_tip_protected ?? 0,
                'labour_tip'  => $mainRecord->lgbtqi_labor_tip_protected ?? 0,
                'unspecified' => $mainRecord->lgbtqi_unspecified_tip_protected ?? 0,
                'total'       => ($mainRecord->lgbtqi_sex_tip_protected ?? 0) + ($mainRecord->lgbtqi_labor_tip_protected ?? 0) + ($mainRecord->lgbtqi_unspecified_tip_protected ?? 0),
            ],
            'Foreign nationals (if available, from what countries?)' => [
                'sex_tip'     => $mainRecord->foreign_sex_tip_protected ?? 0,
                'labour_tip'  => $mainRecord->foreign_labor_tip_protected ?? 0,
                'unspecified' => $mainRecord->foreign_unspecified_tip_protected ?? 0,
                'total'       => ($mainRecord->foreign_sex_tip_protected ?? 0) + ($mainRecord->foreign_labor_tip_protected ?? 0) + ($mainRecord->foreign_unspecified_tip_protected ?? 0),
            ],
            'Host country nationals (in country)' => [
                'sex_tip'     => $mainRecord->host_sex_tip_protected ?? 0,
                'labour_tip'  => $mainRecord->host_labor_tip_protected ?? 0,
                'unspecified' => $mainRecord->host_unspecified_tip_protected ?? 0,
                'total'       => ($mainRecord->host_sex_tip_protected ?? 0) + ($mainRecord->host_labor_tip_protected ?? 0) + ($mainRecord->host_unspecified_tip_protected ?? 0),
            ],
            'Host country nationals (abroad, e.g., by consular services; if available, in what countries?)' => [
                'sex_tip' => 0, 'labour_tip' => 0, 'unspecified' => 0, 'total' => 0
            ],
        ];

        // TABLE 2d.(2) -> $categories14
        $categories14 = [
            'Overall Total' => [
                'sex_tip'     => $somData->total_sex_som_protected ?? 0,
                'labour_tip'  => $somData->total_labor_som_protected ?? 0,
                'unspecified' => $somData->total_unspecified_som_protected ?? 0,
                'total'       => ($somData->total_sex_som_protected ?? 0) + ($somData->total_labor_som_protected ?? 0) + ($somData->total_unspecified_som_protected ?? 0),
            ],
            'Men' => [
                'sex_tip'     => $somData->men_sex_som_protected ?? 0,
                'labour_tip'  => $somData->men_labor_som_protected ?? 0,
                'unspecified' => $somData->men_unspecified_som_protected ?? 0,
                'total'       => ($somData->men_sex_som_protected ?? 0) + ($somData->men_labor_som_protected ?? 0) + ($somData->men_unspecified_som_protected ?? 0),
            ],
            'Women' => [
                'sex_tip'     => $somData->women_sex_som_protected ?? 0,
                'labour_tip'  => $somData->women_labor_som_protected ?? 0,
                'unspecified' => $somData->women_unspecified_som_protected ?? 0,
                'total'       => ($somData->women_sex_som_protected ?? 0) + ($somData->women_labor_som_protected ?? 0) + ($somData->women_unspecified_som_protected ?? 0),
            ],
            'Boys (under 18)' => [
                'sex_tip'     => $somData->boys_sex_som_protected ?? 0,
                'labour_tip'  => $somData->boys_labor_som_protected ?? 0,
                'unspecified' => $somData->boys_unspecified_som_protected ?? 0,
                'total'       => ($somData->boys_sex_som_protected ?? 0) + ($somData->boys_labor_som_protected ?? 0) + ($somData->boys_unspecified_som_protected ?? 0),
            ],
            'Girls (under 18)' => [
                'sex_tip'     => $somData->girls_sex_som_protected ?? 0,
                'labour_tip'  => $somData->girls_labor_tip_protected ?? 0,
                'unspecified' => $somData->girls_unspecified_som_protected ?? 0,
                'total'       => ($somData->girls_sex_som_protected ?? 0) + ($somData->girls_labor_tip_protected ?? 0) + ($somData->girls_unspecified_som_protected ?? 0),
            ],
            'LGBTQ1+ persons' => [
                'sex_tip'     => $somData->lgbtqi_sex_som_protected ?? 0,
                'labour_tip'  => $somData->lgbtqi_labor_som_protected ?? 0,
                'unspecified' => $somData->lgbtqi_unspecified_som_protected ?? 0,
                'total'       => ($somData->lgbtqi_sex_som_protected ?? 0) + ($somData->lgbtqi_labor_som_protected ?? 0) + ($somData->lgbtqi_unspecified_som_protected ?? 0),
            ],
            'Foreign nationals (if available, from what countries?)' => [
                'sex_tip'     => $somData->foreign_sex_som_protected ?? 0,
                'labour_tip'  => $somData->foreign_labor_som_protected ?? 0,
                'unspecified' => $somData->foreign_unspecified_som_protected ?? 0,
                'total'       => ($somData->foreign_sex_som_protected ?? 0) + ($somData->foreign_labor_tip_protected ?? 0) + ($somData->foreign_unspecified_som_protected ?? 0),
            ],
            'Host country nationals (in country)' => [
                'sex_tip'     => $somData->host_sex_som_protected ?? 0,
                'labour_tip'  => $somData->host_labor_som_protected ?? 0,
                'unspecified' => $somData->host_unspecified_som_protected ?? 0,
                'total'       => ($somData->host_sex_som_protected ?? 0) + ($somData->host_labor_som_protected ?? 0) + ($somData->host_unspecified_som_protected ?? 0),
            ],
            'Host country nationals (abroad, e.g., by consular services; if available, in what countries?)' => [
                'sex_tip' => 0, 'labour_tip' => 0, 'unspecified' => 0, 'total' => 0
            ],
        ];

        // TABLE 4(a) -> $categories15
        $categories15 = [
            [
                'province' => $province,
                'facility_name' => 'Social Service Facility', // Yeh field 'store' method mein nahi hai
                'helpline_number' => 'Not Provided', // Yeh field 'store' method mein nahi hai
                'male' => $provinceData->male_accommodation_capacity ?? 0,
                'female' => $provinceData->female_accommodation_capacity ?? 0,
                'boys_under_18' => $provinceData->boys_accommodation_capacity ?? 0,
                'girls_under_18' => $provinceData->girls_accommodation_capacity ?? 0,
                'lgbtq' => $provinceData->lgbtq_accommodation_capacity ?? 0,
                'accommodation' => !empty($provinceData->female_accommodation_provided) ? 'Yes' : 'No',
                'psychological_aid' => !empty($provinceData->female_psychological_provided) ? 'Yes' : 'No',
                'legal_aid' => !empty($provinceData->female_legal_aid_provided) ? 'Yes' : 'No',
                'medical' => !empty($provinceData->female_medical_aid_provided) ? 'Yes' : 'No',
                'financial' => !empty($provinceData->female_financial_aid_provided) ? 'Yes' : 'No',
                'educational' => !empty($provinceData->female_educational_aid_provided) ? 'Yes' : 'No',
                'transportation' => !empty($provinceData->female_transportation_aid_provided) ? 'Yes' : 'No',
            ],
        ];

        // TABLE 4(b) -> $categories16
        $categories16 = [
            [
                'province' => $province,
                'facility_name' => 'So', // Yeh field 'store' method mein nahi hai
                'male' => 0, // Required 'capacity' ke fields 'store' method mein nahi hain
                'female' => 0,
                'boys_under_18' => 0,
                'girls_under_18' => 0,
                'lgbtq' => 0,
                'accommodation' => !empty($provinceData->female_accommodation_required) ? 'Yes' : 'No',
                'psychological_aid' => !empty($provinceData->female_psychological_required) ? 'Yes' : 'No',
                'legal_aid' => !empty($provinceData->female_legal_required) ? 'Yes' : 'No',
                'medical' => !empty($provinceData->female_medical_required) ? 'Yes' : 'No',
                'financial' => !empty($provinceData->female_financial_required) ? 'Yes' : 'No',
                'educational' => !empty($provinceData->female_educational_required) ? 'Yes' : 'No',
                'transportation' => !empty($provinceData->female_transport_required) ? 'Yes' : 'No',
                'any_other' => !empty($provinceData->female_other_required) ? 'Yes' : 'No',
            ],
        ];

        // TABLE 7(b) -> $categories_pamphlets
        $categories_pamphlets = [
            [
                'province' => $province,
                'urdu' => $awarenessData->urdu_pamphlets ?? 0,
                'english' => $awarenessData->english_pamphlets ?? 0,
                'sindhi' => 0, // 'store' method mein nahi hai
                'balochi' => 0, // 'store' method mein nahi hai
            ],
        ];

        // Gair-zaroori (Extra) Tables jo Blade file mein mojood hain
        $categories3 = [];
        $categories4 = [];
        $categories6 = [];
        $categories8 = [];
        $categories9 = [];
        $categories10 = [];
        $categories_helpline = [];
        $categories_coordination = [];
        $categories_functioning = [];
        $actualStatsId = null; // Date range report ka koi ek 'stats_id' nahi hota

        // 7. Return view
        return view('tip-form.tip-quarterly-report', compact(
            'province',
            'year',
            'quarter',
            'actualStatsId',

            // Zaroori sections (aap ki image wale)
            'categories',
            'categories5',
            'categories7',
            'categories11',
            'categories12',
            'categories13',
            'categories14',
            'categories15',
            'categories16',
            'categories_pamphlets',

            // Gair-zaroori sections (taake Blade error na de)
            'categories3',
            'categories4',
            'categories6',
            'categories8',
            'categories9',
            'categories10',
            'categories_helpline',
            'categories_coordination',
            'categories_functioning'
        ));
    }

    public function districtTip(Request $request)
{
   $tipForms = DB::table('official_complicities')
    ->leftJoin(
        'province_victims',
        'official_complicities.id',
        '=',
        'province_victims.official_complicity_id'
    )
    ->leftJoin(
        'awareness',
        'official_complicities.id',
        '=',
        'awareness.official_complicity_id'
    )
    ->select(
        'official_complicities.*',
        'province_victims.*',
        'awareness.*'
    )
    ->orderBy('official_complicities.id', 'desc')
    ->paginate(10);

    return view('tip-form.district_tip', compact('tipForms'));
}
    public function showoverallAggregateReport(Request $request)
{
    // 1. Authentication check only (no district filtering)
    $user = Auth::user();
    if (!$user) {
        return redirect('login');
    }

    // 2. Get Dates from Request
    $startDate = $request->input('to');    // Adjust if your form uses different names
    $endDate   = $request->input('from');

    // 3. Get All Main Report IDs in the date range - NATIONAL (ALL DISTRICTS)
    $mainRecordsQuery = ProtectionStatistic::query();

    if ($startDate && $endDate) {
        // Change 'created_at' to your actual date column if different (e.g., report_date)
        $mainRecordsQuery->whereBetween('created_at', [$startDate, $endDate]);
    } else {
        // Fallback: latest single record
        $mainRecordsQuery->latest()->limit(1);
    }

    $mainRecords = $mainRecordsQuery->get();
    $statsIds = $mainRecords->pluck('id')->toArray();

    // 4. Aggregate Data (SUM) across all selected records

    // ProtectionVictim
    $victimData = ProtectionVictim::whereIn('protection_statistics_id', $statsIds)
        ->selectRaw('
            SUM(men_sex_tip) as men_sex_tip,
            SUM(men_labor_tip) as men_labor_tip,
            SUM(men_unspecified_tip) as men_unspecified_tip,
            SUM(women_sex_tip) as women_sex_tip,
            SUM(women_labor_tip) as women_labor_tip,
            SUM(women_unspecified_tip) as women_unspecified_tip,
            SUM(boys_sex_tip) as boys_sex_tip,
            SUM(boys_labor_tip) as boys_labor_tip,
            SUM(boys_unspecified_tip) as boys_unspecified_tip,
            SUM(girls_sex_tip) as girls_sex_tip,
            SUM(girls_labor_tip) as girls_labor_tip,
            SUM(girls_unspecified_tip) as girls_unspecified_tip,
            SUM(lgbtq_sex_tip) as lgbtq_sex_tip,
            SUM(lgbtq_labor_tip) as lgbtq_labor_tip,
            SUM(lgbtq_unspecified_tip) as lgbtq_unspecified_tip,
            SUM(foreign_sex_tip) as foreign_sex_tip,
            SUM(foreign_labor_tip) as foreign_labor_tip,
            SUM(foreign_unspecified_tip) as foreign_unspecified_tip,
            SUM(host_sex_tip) as host_sex_tip,
            SUM(host_labor_tip) as host_labor_tip,
            SUM(host_unspecified_tip) as host_unspecified_tip
        ')
        ->first() ?? new ProtectionVictim();

    // ReferralVictim
    $referralData = ReferralVictim::whereIn('protection_statistics_id', $statsIds)
        ->selectRaw('
            SUM(total_sex_tip_referred) as total_sex_tip_referred,
            SUM(total_labor_tip_referred) as total_labor_tip_referred,
            SUM(total_unspecified_tip_referred) as total_unspecified_tip_referred,
            SUM(men_sex_tip_referred) as men_sex_tip_referred,
            SUM(men_labor_tip_referred) as men_labor_tip_referred,
            SUM(men_unspecified_tip_referred) as men_unspecified_tip_referred,
            SUM(women_sex_tip_referred) as women_sex_tip_referred,
            SUM(women_labor_tip_referred) as women_labor_tip_referred,
            SUM(women_unspecified_tip_referred) as women_unspecified_tip_referred,
            SUM(boys_sex_tip_referred) as boys_sex_tip_referred,
            SUM(boys_labor_tip_referred) as boys_labor_tip_referred,
            SUM(boys_unspecified_tip_referred) as boys_unspecified_tip_referred,
            SUM(girls_sex_tip_referred) as girls_sex_tip_referred,
            SUM(girls_labor_tip_referred) as girls_labor_tip_referred,
            SUM(girls_unspecified_tip_referred) as girls_unspecified_tip_referred,
            SUM(lgbtqi_sex_tip_referred) as lgbtqi_sex_tip_referred,
            SUM(lgbtqi_labor_tip_referred) as lgbtqi_labor_tip_referred,
            SUM(lgbtqi_unspecified_tip_referred) as lgbtqi_unspecified_tip_referred,
            SUM(foreign_sex_tip_referred) as foreign_sex_tip_referred,
            SUM(foreign_labor_tip_referred) as foreign_labor_tip_referred,
            SUM(foreign_unspecified_tip_referred) as foreign_unspecified_tip_referred,
            SUM(host_sex_tip_referred) as host_sex_tip_referred,
            SUM(host_labor_tip_referred) as host_labor_tip_referred,
            SUM(host_unspecified_tip_referred) as host_unspecified_tip_referred
        ')
        ->first() ?? new ReferralVictim();

    // ProvidedService (Sex TIP services + summary for categories7)
    $serviceData = ProvidedService::whereIn('protection_statistics_id', $statsIds)
        ->selectRaw("
            SUM(total_sex_tip) AS total_sex_tip,
            SUM(total_labor_tip) AS total_labor_tip,
            SUM(total_unspecified_tip) AS total_unspecified_tip,
            SUM(men_sex_tip) AS men_sex_tip,
            SUM(men_labor_tip) AS men_labor_tip,
            SUM(men_unspecified_tip) AS men_unspecified_tip,
            SUM(women_sex_tip) AS women_sex_tip,
            SUM(women_labor_tip) AS women_labor_tip,
            SUM(women_unspecified_tip) AS women_unspecified_tip,
            SUM(boys_sex_tip) AS boys_sex_tip,
            SUM(boys_labor_tip) AS boys_labor_tip,
            SUM(boys_unspecified_tip) AS boys_unspecified_tip,
            SUM(girls_sex_tip) AS girls_sex_tip,
            SUM(girls_labor_tip) AS girls_labor_tip,
            SUM(girls_unspecified_tip) AS girls_unspecified_tip,
            SUM(lgbtq_sex_tip) AS lgbtq_sex_tip,
            SUM(lgbtq_labor_tip) AS lgbtq_labor_tip,
            SUM(lgbtq_unspecified_tip) AS lgbtq_unspecified_tip,
            SUM(foreign_sex_tip) AS foreign_sex_tip,
            SUM(foreign_labor_tip) AS foreign_labor_tip,
            SUM(foreign_unspecified_tip) AS foreign_unspecified_tip,
            SUM(host_sex_tip) AS host_sex_tip,
            SUM(host_labor_tip) AS host_labor_tip,
            SUM(host_unspecified_tip) AS host_unspecified_tip,

            SUM(total_sex_tip_accommodation) AS total_sex_tip_accommodation,
            SUM(total_sex_tip_psychological) AS total_sex_tip_psychological,
            SUM(total_sex_tip_legal) AS total_sex_tip_legal,
            SUM(total_sex_tip_medical) AS total_sex_tip_medical,
            SUM(total_sex_tip_financial) AS total_sex_tip_financial,
            SUM(total_sex_tip_educational) AS total_sex_tip_educational,
            SUM(total_sex_tip_transportation) AS total_sex_tip_transportation,
            SUM(total_sex_tip_other) AS total_sex_tip_other,
            SUM(men_sex_tip_accommodation) AS men_sex_tip_accommodation,
            SUM(men_sex_tip_psychological) AS men_sex_tip_psychological,
            SUM(men_sex_tip_legal) AS men_sex_tip_legal,
            SUM(men_sex_tip_medical) AS men_sex_tip_medical,
            SUM(men_sex_tip_financial) AS men_sex_tip_financial,
            SUM(men_sex_tip_educational) AS men_sex_tip_educational,
            SUM(men_sex_tip_transportation) AS men_sex_tip_transportation,
            SUM(men_sex_tip_other) AS men_sex_tip_other,
            SUM(women_sex_tip_accommodation) AS women_sex_tip_accommodation,
            SUM(women_sex_tip_psychological) AS women_sex_tip_psychological,
            SUM(women_sex_tip_legal) AS women_sex_tip_legal,
            SUM(women_sex_tip_medical) AS women_sex_tip_medical,
            SUM(women_sex_tip_financial) AS women_sex_tip_financial,
            SUM(women_sex_tip_educational) AS women_sex_tip_educational,
            SUM(women_sex_tip_transportation) AS women_sex_tip_transportation,
            SUM(women_sex_tip_other) AS women_sex_tip_other,
            SUM(boys_sex_tip_accommodation) AS boys_sex_tip_accommodation,
            SUM(boys_sex_tip_psychological) AS boys_sex_tip_psychological,
            SUM(boys_sex_tip_legal) AS boys_sex_tip_legal,
            SUM(boys_sex_tip_medical) AS boys_sex_tip_medical,
            SUM(boys_sex_tip_financial) AS boys_sex_tip_financial,
            SUM(boys_sex_tip_educational) AS boys_sex_tip_educational,
            SUM(boys_sex_tip_transportation) AS boys_sex_tip_transportation,
            SUM(boys_sex_tip_other) AS boys_sex_tip_other,
            SUM(girls_sex_tip_accommodation) AS girls_sex_tip_accommodation,
            SUM(girls_sex_tip_psychological) AS girls_sex_tip_psychological,
            SUM(girls_sex_tip_legal) AS girls_sex_tip_legal,
            SUM(girls_sex_tip_medical) AS girls_sex_tip_medical,
            SUM(girls_sex_tip_financial) AS girls_sex_tip_financial,
            SUM(girls_sex_tip_educational) AS girls_sex_tip_educational,
            SUM(girls_sex_tip_transportation) AS girls_sex_tip_transportation,
            SUM(girls_sex_tip_other) AS girls_sex_tip_other,
            SUM(lgbtqi_sex_tip_accommodation) AS lgbtqi_sex_tip_accommodation,
            SUM(lgbtqi_sex_tip_psychological) AS lgbtqi_sex_tip_psychological,
            SUM(lgbtqi_sex_tip_legal) AS lgbtqi_sex_tip_legal,
            SUM(lgbtqi_sex_tip_medical) AS lgbtqi_sex_tip_medical,
            SUM(lgbtqi_sex_tip_financial) AS lgbtqi_sex_tip_financial,
            SUM(lgbtqi_sex_tip_educational) AS lgbtqi_sex_tip_educational,
            SUM(lgbtqi_sex_tip_transportation) AS lgbtqi_sex_tip_transportation,
            SUM(lgbtqi_sex_tip_other) AS lgbtqi_sex_tip_other,
            SUM(foreign_sex_tip_accommodation) AS foreign_sex_tip_accommodation,
            SUM(foreign_sex_tip_psychological) AS foreign_sex_tip_psychological,
            SUM(foreign_sex_tip_legal) AS foreign_sex_tip_legal,
            SUM(foreign_sex_tip_medical) AS foreign_sex_tip_medical,
            SUM(foreign_sex_tip_financial) AS foreign_sex_tip_financial,
            SUM(foreign_sex_tip_educational) AS foreign_sex_tip_educational,
            SUM(foreign_sex_tip_transportation) AS foreign_sex_tip_transportation,
            SUM(foreign_sex_tip_other) AS foreign_sex_tip_other,
            SUM(host_sex_tip_accommodation) AS host_sex_tip_accommodation,
            SUM(host_sex_tip_psychological) AS host_sex_tip_psychological,
            SUM(host_sex_tip_legal) AS host_sex_tip_legal,
            SUM(host_sex_tip_medical) AS host_sex_tip_medical,
            SUM(host_sex_tip_financial) AS host_sex_tip_financial,
            SUM(host_sex_tip_educational) AS host_sex_tip_educational,
            SUM(host_sex_tip_transportation) AS host_sex_tip_transportation,
            SUM(host_sex_tip_other) AS host_sex_tip_other
        ")
        ->first() ?? new \stdClass();

    // LaborVictim
    $laborData = LaborVictim::whereIn('protection_statistics_id', $statsIds)
        ->selectRaw('
            SUM(labor_total_accommodation) as labor_total_accommodation,
            SUM(labor_total_psychological) as labor_total_psychological,
            SUM(labor_total_legal) as labor_total_legal,
            SUM(labor_total_medical) as labor_total_medical,
            SUM(labor_total_financial) as labor_total_financial,
            SUM(labor_total_educational) as labor_total_educational,
            SUM(labor_total_transportation) as labor_total_transportation,
            SUM(labor_total_other) as labor_total_other,
            SUM(labor_men_accommodation) as labor_men_accommodation,
            SUM(labor_men_psychological) as labor_men_psychological,
            SUM(labor_men_legal) as labor_men_legal,
            SUM(labor_men_medical) as labor_men_medical,
            SUM(labor_men_financial) as labor_men_financial,
            SUM(labor_men_educational) as labor_men_educational,
            SUM(labor_men_transportation) as labor_men_transportation,
            SUM(labor_men_other) as labor_men_other,
            SUM(labor_women_accommodation) as labor_women_accommodation,
            SUM(labor_women_psychological) as labor_women_psychological,
            SUM(labor_women_legal) as labor_women_legal,
            SUM(labor_women_medical) as labor_women_medical,
            SUM(labor_women_financial) as labor_women_financial,
            SUM(labor_women_educational) as labor_women_educational,
            SUM(labor_women_transportation) as labor_women_transportation,
            SUM(labor_women_other) as labor_women_other,
            SUM(labor_boys_accommodation) as labor_boys_accommodation,
            SUM(labor_boys_psychological) as labor_boys_psychological,
            SUM(labor_boys_legal) as labor_boys_legal,
            SUM(labor_boys_medical) as labor_boys_medical,
            SUM(labor_boys_financial) as labor_boys_financial,
            SUM(labor_boys_educational) as labor_boys_educational,
            SUM(labor_boys_transportation) as labor_boys_transportation,
            SUM(labor_boys_other) as labor_boys_other,
            SUM(labor_girls_accommodation) as labor_girls_accommodation,
            SUM(labor_girls_psychological) as labor_girls_psychological,
            SUM(labor_girls_legal) as labor_girls_legal,
            SUM(labor_girls_medical) as labor_girls_medical,
            SUM(labor_girls_financial) as labor_girls_financial,
            SUM(labor_girls_educational) as labor_girls_educational,
            SUM(labor_girls_transportation) as labor_girls_transportation,
            SUM(labor_girls_other) as labor_girls_other,
            SUM(labor_lgbtqi_accommodation) as labor_lgbtqi_accommodation,
            SUM(labor_lgbtqi_psychological) as labor_lgbtqi_psychological,
            SUM(labor_lgbtqi_legal) as labor_lgbtqi_legal,
            SUM(labor_lgbtqi_medical) as labor_lgbtqi_medical,
            SUM(labor_lgbtqi_financial) as labor_lgbtqi_financial,
            SUM(labor_lgbtqi_educational) as labor_lgbtqi_educational,
            SUM(labor_lgbtqi_transportation) as labor_lgbtqi_transportation,
            SUM(labor_lgbtqi_other) as labor_lgbtqi_other,
            SUM(labor_foreign_accommodation) as labor_foreign_accommodation,
            SUM(labor_foreign_psychological) as labor_foreign_psychological,
            SUM(labor_foreign_legal) as labor_foreign_legal,
            SUM(labor_foreign_medical) as labor_foreign_medical,
            SUM(labor_foreign_financial) as labor_foreign_financial,
            SUM(labor_foreign_educational) as labor_foreign_educational,
            SUM(labor_foreign_transportation) as labor_foreign_transportation,
            SUM(labor_foreign_other) as labor_foreign_other,
            SUM(labor_host_accommodation) as labor_host_accommodation,
            SUM(labor_host_psychological) as labor_host_psychological,
            SUM(labor_host_legal) as labor_host_legal,
            SUM(labor_host_medical) as labor_host_medical,
            SUM(labor_host_financial) as labor_host_financial,
            SUM(labor_host_educational) as labor_host_educational,
            SUM(labor_host_transportation) as labor_host_transportation,
            SUM(labor_host_other) as labor_host_other
        ')
        ->first() ?? new LaborVictim();

    // ProtectionSom
    $somData = ProtectionSom::whereIn('protection_statistics_id', $statsIds)
        ->selectRaw('
            SUM(total_sex_som_protected) as total_sex_som_protected,
            SUM(total_labor_som_protected) as total_labor_som_protected,
            SUM(total_unspecified_som_protected) as total_unspecified_som_protected,
            SUM(men_sex_som_protected) as men_sex_som_protected,
            SUM(men_labor_som_protected) as men_labor_som_protected,
            SUM(men_unspecified_som_protected) as men_unspecified_som_protected,
            SUM(women_sex_som_protected) as women_sex_som_protected,
            SUM(women_labor_som_protected) as women_labor_som_protected,
            SUM(women_unspecified_som_protected) as women_unspecified_som_protected,
            SUM(boys_sex_som_protected) as boys_sex_som_protected,
            SUM(boys_labor_som_protected) as boys_labor_som_protected,
            SUM(boys_unspecified_som_protected) as boys_unspecified_som_protected,
            SUM(girls_sex_som_protected) as girls_sex_som_protected,
            SUM(girls_labor_som_protected) as girls_labor_som_protected,
            SUM(girls_unspecified_som_protected) as girls_unspecified_som_protected,
            SUM(lgbtqi_sex_som_protected) as lgbtqi_sex_som_protected,
            SUM(lgbtqi_labor_som_protected) as lgbtqi_labor_som_protected,
            SUM(lgbtqi_unspecified_som_protected) as lgbtqi_unspecified_som_protected,
            SUM(foreign_sex_som_protected) as foreign_sex_som_protected,
            SUM(foreign_labor_som_protected) as foreign_labor_som_protected,
            SUM(foreign_unspecified_som_protected) as foreign_unspecified_som_protected,
            SUM(host_sex_som_protected) as host_sex_som_protected,
            SUM(host_labor_som_protected) as host_labor_som_protected,
            SUM(host_unspecified_som_protected) as host_unspecified_som_protected
        ')
        ->first() ?? new ProtectionSom();

    // Main table sums for categories13
    $mainRecord = new \stdClass();
    $mainRecord->total_sex_tip_protected = $mainRecords->sum('total_sex_tip_protected');
    $mainRecord->total_labor_tip_protected = $mainRecords->sum('total_labor_tip_protected');
    $mainRecord->total_unspecified_tip_protected = $mainRecords->sum('total_unspecified_tip_protected');
    $mainRecord->men_sex_tip_protected = $mainRecords->sum('men_sex_tip_protected');
    $mainRecord->men_labor_tip_protected = $mainRecords->sum('men_labor_tip_protected');
    $mainRecord->men_unspecified_tip_protected = $mainRecords->sum('men_unspecified_tip_protected');
    $mainRecord->women_sex_tip_protected = $mainRecords->sum('women_sex_tip_protected');
    $mainRecord->women_labor_tip_protected = $mainRecords->sum('women_labor_tip_protected');
    $mainRecord->women_unspecified_tip_protected = $mainRecords->sum('women_unspecified_tip_protected');
    $mainRecord->boys_sex_tip_protected = $mainRecords->sum('boys_sex_tip_protected');
    $mainRecord->boys_labor_tip_protected = $mainRecords->sum('boys_labor_tip_protected');
    $mainRecord->boys_unspecified_tip_protected = $mainRecords->sum('boys_unspecified_tip_protected');
    $mainRecord->girls_sex_tip_protected = $mainRecords->sum('girls_sex_tip_protected');
    $mainRecord->girls_labor_tip_protected = $mainRecords->sum('girls_labor_tip_protected');
    $mainRecord->girls_unspecified_tip_protected = $mainRecords->sum('girls_unspecified_tip_protected');
    $mainRecord->lgbtqi_sex_tip_protected = $mainRecords->sum('lgbtqi_sex_tip_protected');
    $mainRecord->lgbtqi_labor_tip_protected = $mainRecords->sum('lgbtqi_labor_tip_protected');
    $mainRecord->lgbtqi_unspecified_tip_protected = $mainRecords->sum('lgbtqi_unspecified_tip_protected');
    $mainRecord->foreign_sex_tip_protected = $mainRecords->sum('foreign_sex_tip_protected');
    $mainRecord->foreign_labor_tip_protected = $mainRecords->sum('foreign_labor_tip_protected');
    $mainRecord->foreign_unspecified_tip_protected = $mainRecords->sum('foreign_unspecified_tip_protected');
    $mainRecord->host_sex_tip_protected = $mainRecords->sum('host_sex_tip_protected');
    $mainRecord->host_labor_tip_protected = $mainRecords->sum('host_labor_tip_protected');
    $mainRecord->host_unspecified_tip_protected = $mainRecords->sum('host_unspecified_tip_protected');

    // Latest facility & awareness data (not summed)
    $provinceData = ProvinceVictim::whereIn('protection_statistics_id', $statsIds)->latest()->firstOrNew();
    $awarenessData = Awareness::whereIn('protection_statistics_id', $statsIds)
        ->selectRaw('SUM(urdu_pamphlets) as urdu_pamphlets, SUM(english_pamphlets) as english_pamphlets')
        ->first() ?? new \stdClass();

    // Header
    $province = 'Pakistan (National)';
    $year     = ($startDate && $endDate) ? "$startDate to $endDate" : date('Y');
    $quarter  = ($startDate && $endDate) ? 'Aggregate Report' : 'Latest Report';

    // ==================== ALL CATEGORIES (FULLY WRITTEN) ====================

    // TABLE 2a.(2) -> $categories
    $categories = [
        'Men' => [
            'sex_tip'     => $victimData->men_sex_tip ?? 0,
            'labour_tip'  => $victimData->men_labor_tip ?? 0,
            'unspecified' => $victimData->men_unspecified_tip ?? 0,
            'total'       => ($victimData->men_sex_tip ?? 0) + ($victimData->men_labor_tip ?? 0) + ($victimData->men_unspecified_tip ?? 0),
        ],
        'Women' => [
            'sex_tip'     => $victimData->women_sex_tip ?? 0,
            'labour_tip'  => $victimData->women_labor_tip ?? 0,
            'unspecified' => $victimData->women_unspecified_tip ?? 0,
            'total'       => ($victimData->women_sex_tip ?? 0) + ($victimData->women_labor_tip ?? 0) + ($victimData->women_unspecified_tip ?? 0),
        ],
        'Boys (under 18)' => [
            'sex_tip'     => $victimData->boys_sex_tip ?? 0,
            'labour_tip'  => $victimData->boys_labor_tip ?? 0,
            'unspecified' => $victimData->boys_unspecified_tip ?? 0,
            'total'       => ($victimData->boys_sex_tip ?? 0) + ($victimData->boys_labor_tip ?? 0) + ($victimData->boys_unspecified_tip ?? 0),
        ],
        'Girls (under 18)' => [
            'sex_tip'     => $victimData->girls_sex_tip ?? 0,
            'labour_tip'  => $victimData->girls_labor_tip ?? 0,
            'unspecified' => $victimData->girls_unspecified_tip ?? 0,
            'total'       => ($victimData->girls_sex_tip ?? 0) + ($victimData->girls_labor_tip ?? 0) + ($victimData->girls_unspecified_tip ?? 0),
        ],
        'LGBTQ1+ persons' => [
            'sex_tip'     => $victimData->lgbtq_sex_tip ?? 0,
            'labour_tip'  => $victimData->lgbtq_labor_tip ?? 0,
            'unspecified' => $victimData->lgbtq_unspecified_tip ?? 0,
            'total'       => ($victimData->lgbtq_sex_tip ?? 0) + ($victimData->lgbtq_labor_tip ?? 0) + ($victimData->lgbtq_unspecified_tip ?? 0),
        ],
        'Foreign nationals (if available, from what countries?)' => [
            'sex_tip'     => $victimData->foreign_sex_tip ?? 0,
            'labour_tip'  => $victimData->foreign_labor_tip ?? 0,
            'unspecified' => $victimData->foreign_unspecified_tip ?? 0,
            'total'       => ($victimData->foreign_sex_tip ?? 0) + ($victimData->foreign_labor_tip ?? 0) + ($victimData->foreign_unspecified_tip ?? 0),
        ],
        'Host country nationals (in country)' => [
            'sex_tip'     => $victimData->host_sex_tip ?? 0,
            'labour_tip'  => $victimData->host_labor_tip ?? 0,
            'unspecified' => $victimData->host_unspecified_tip ?? 0,
            'total'       => ($victimData->host_sex_tip ?? 0) + ($victimData->host_labor_tip ?? 0) + ($victimData->host_unspecified_tip ?? 0),
        ],
    ];

    // TABLE 2b.(3) -> $categories5
    $categories5 = [
        'Overall Total' => [
            'sex_tip'     => $referralData->total_sex_tip_referred ?? 0,
            'labour_tip'  => $referralData->total_labor_tip_referred ?? 0,
            'unspecified' => $referralData->total_unspecified_tip_referred ?? 0,
            'total'       => ($referralData->total_sex_tip_referred ?? 0) + ($referralData->total_labor_tip_referred ?? 0) + ($referralData->total_unspecified_tip_referred ?? 0),
        ],
        'Men' => [
            'sex_tip'     => $referralData->men_sex_tip_referred ?? 0,
            'labour_tip'  => $referralData->men_labor_tip_referred ?? 0,
            'unspecified' => $referralData->men_unspecified_tip_referred ?? 0,
            'total'       => ($referralData->men_sex_tip_referred ?? 0) + ($referralData->men_labor_tip_referred ?? 0) + ($referralData->men_unspecified_tip_referred ?? 0),
        ],
        'Women' => [
            'sex_tip'     => $referralData->women_sex_tip_referred ?? 0,
            'labour_tip'  => $referralData->women_labor_tip_referred ?? 0,
            'unspecified' => $referralData->women_unspecified_tip_referred ?? 0,
            'total'       => ($referralData->women_sex_tip_referred ?? 0) + ($referralData->women_labor_tip_referred ?? 0) + ($referralData->women_unspecified_tip_referred ?? 0),
        ],
        'Boys (under 18)' => [
            'sex_tip'     => $referralData->boys_sex_tip_referred ?? 0,
            'labour_tip'  => $referralData->boys_labor_tip_referred ?? 0,
            'unspecified' => $referralData->boys_unspecified_tip_referred ?? 0,
            'total'       => ($referralData->boys_sex_tip_referred ?? 0) + ($referralData->boys_labor_tip_referred ?? 0) + ($referralData->boys_unspecified_tip_referred ?? 0),
        ],
        'Girls (under 18)' => [
            'sex_tip'     => $referralData->girls_sex_tip_referred ?? 0,
            'labour_tip'  => $referralData->girls_labor_tip_referred ?? 0,
            'unspecified' => $referralData->girls_unspecified_tip_referred ?? 0,
            'total'       => ($referralData->girls_sex_tip_referred ?? 0) + ($referralData->girls_labor_tip_referred ?? 0) + ($referralData->girls_unspecified_tip_referred ?? 0),
        ],
        'LGBTQ1+ persons' => [
            'sex_tip'     => $referralData->lgbtqi_sex_tip_referred ?? 0,
            'labour_tip'  => $referralData->lgbtqi_labor_tip_referred ?? 0,
            'unspecified' => $referralData->lgbtqi_unspecified_tip_referred ?? 0,
            'total'       => ($referralData->lgbtqi_sex_tip_referred ?? 0) + ($referralData->lgbtqi_labor_tip_referred ?? 0) + ($referralData->lgbtqi_unspecified_tip_referred ?? 0),
        ],
        'Foreign nationals' => [
            'sex_tip'     => $referralData->foreign_sex_tip_referred ?? 0,
            'labour_tip'  => $referralData->foreign_labor_tip_referred ?? 0,
            'unspecified' => $referralData->foreign_unspecified_tip_referred ?? 0,
            'total'       => ($referralData->foreign_sex_tip_referred ?? 0) + ($referralData->foreign_labor_tip_referred ?? 0) + ($referralData->foreign_unspecified_tip_referred ?? 0),
        ],
        'Host country nationals (in country)' => [
            'sex_tip'     => $referralData->host_sex_tip_referred ?? 0,
            'labour_tip'  => $referralData->host_labor_tip_referred ?? 0,
            'unspecified' => $referralData->host_unspecified_tip_referred ?? 0,
            'total'       => ($referralData->host_sex_tip_referred ?? 0) + ($referralData->host_labor_tip_referred ?? 0) + ($referralData->host_unspecified_tip_referred ?? 0),
        ],
        'Host country nationals (abroad, e.g., by consular services)' => [
            'sex_tip' => 0, 'labour_tip' => 0, 'unspecified' => 0, 'total' => 0
        ],
    ];

    // TABLE 2c.(1) -> $categories7
    $categories7 = [
        'Overall Total' => [
            'sex_tip'     => $serviceData->total_sex_tip ?? 0,
            'labour_tip'  => $serviceData->total_labor_tip ?? 0,
            'unspecified' => $serviceData->total_unspecified_tip ?? 0,
            'total'       => ($serviceData->total_sex_tip ?? 0) + ($serviceData->total_labor_tip ?? 0) + ($serviceData->total_unspecified_tip ?? 0),
        ],
        'Men' => [
            'sex_tip'     => $serviceData->men_sex_tip ?? 0,
            'labour_tip'  => $serviceData->men_labor_tip ?? 0,
            'unspecified' => $serviceData->men_unspecified_tip ?? 0,
            'total'       => ($serviceData->men_sex_tip ?? 0) + ($serviceData->men_labor_tip ?? 0) + ($serviceData->men_unspecified_tip ?? 0),
        ],
        'Women' => [
            'sex_tip'     => $serviceData->women_sex_tip ?? 0,
            'labour_tip'  => $serviceData->women_labor_tip ?? 0,
            'unspecified' => $serviceData->women_unspecified_tip ?? 0,
            'total'       => ($serviceData->women_sex_tip ?? 0) + ($serviceData->women_labor_tip ?? 0) + ($serviceData->women_unspecified_tip ?? 0),
        ],
        'Boys (under 18)' => [
            'sex_tip'     => $serviceData->boys_sex_tip ?? 0,
            'labour_tip'  => $serviceData->boys_labor_tip ?? 0,
            'unspecified' => $serviceData->boys_unspecified_tip ?? 0,
            'total'       => ($serviceData->boys_sex_tip ?? 0) + ($serviceData->boys_labor_tip ?? 0) + ($serviceData->boys_unspecified_tip ?? 0),
        ],
        'Girls (under 18)' => [
            'sex_tip'     => $serviceData->girls_sex_tip ?? 0,
            'labour_tip'  => $serviceData->girls_labor_tip ?? 0,
            'unspecified' => $serviceData->girls_unspecified_tip ?? 0,
            'total'       => ($serviceData->girls_sex_tip ?? 0) + ($serviceData->girls_labor_tip ?? 0) + ($serviceData->girls_unspecified_tip ?? 0),
        ],
        'LGBTQ1+ persons' => [
            'sex_tip'     => $serviceData->lgbtq_sex_tip ?? 0,
            'labour_tip'  => $serviceData->lgbtq_labor_tip ?? 0,
            'unspecified' => $serviceData->lgbtq_unspecified_tip ?? 0,
            'total'       => ($serviceData->lgbtq_sex_tip ?? 0) + ($serviceData->lgbtq_labor_tip ?? 0) + ($serviceData->lgbtq_unspecified_tip ?? 0),
        ],
        'Foreign nationals (if available, from what countries?)' => [
            'sex_tip'     => $serviceData->foreign_sex_tip ?? 0,
            'labour_tip'  => $serviceData->foreign_labor_tip ?? 0,
            'unspecified' => $serviceData->foreign_unspecified_tip ?? 0,
            'total'       => ($serviceData->foreign_sex_tip ?? 0) + ($serviceData->foreign_labor_tip ?? 0) + ($serviceData->foreign_unspecified_tip ?? 0),
        ],
        'Host country nationals (in country)' => [
            'sex_tip'     => $serviceData->host_sex_tip ?? 0,
            'labour_tip'  => $serviceData->host_labor_tip ?? 0,
            'unspecified' => $serviceData->host_unspecified_tip ?? 0,
            'total'       => ($serviceData->host_sex_tip ?? 0) + ($serviceData->host_labor_tip ?? 0) + ($serviceData->host_unspecified_tip ?? 0),
        ],
        'Host country nationals (abroad, e.g., by consular services; if available, in what countries?)' => [
            'sex_tip' => 0, 'labour_tip' => 0, 'unspecified' => 0, 'total' => 0
        ],
    ];

    // TABLE 2c.(5) Sex -> $categories11
    $categories11 = [
        'Overall Total' => [
            'accommodation'     => $serviceData->total_sex_tip_accommodation ?? 0,
            'psychological_aid' => $serviceData->total_sex_tip_psychological ?? 0,
            'legal_aid'         => $serviceData->total_sex_tip_legal ?? 0,
            'medical'           => $serviceData->total_sex_tip_medical ?? 0,
            'financial'         => $serviceData->total_sex_tip_financial ?? 0,
            'education'         => $serviceData->total_sex_tip_educational ?? 0,
            'transportation'    => $serviceData->total_sex_tip_transportation ?? 0,
            'any_other'         => $serviceData->total_sex_tip_other ?? 0,
            'total'             => ($serviceData->total_sex_tip_accommodation ?? 0) + ($serviceData->total_sex_tip_psychological ?? 0) + ($serviceData->total_sex_tip_legal ?? 0) + ($serviceData->total_sex_tip_medical ?? 0) + ($serviceData->total_sex_tip_financial ?? 0) + ($serviceData->total_sex_tip_educational ?? 0) + ($serviceData->total_sex_tip_transportation ?? 0) + ($serviceData->total_sex_tip_other ?? 0),
        ],
        'Men' => [
            'accommodation'     => $serviceData->men_sex_tip_accommodation ?? 0,
            'psychological_aid' => $serviceData->men_sex_tip_psychological ?? 0,
            'legal_aid'         => $serviceData->men_sex_tip_legal ?? 0,
            'medical'           => $serviceData->men_sex_tip_medical ?? 0,
            'financial'         => $serviceData->men_sex_tip_financial ?? 0,
            'education'         => $serviceData->men_sex_tip_educational ?? 0,
            'transportation'    => $serviceData->men_sex_tip_transportation ?? 0,
            'any_other'         => $serviceData->men_sex_tip_other ?? 0,
            'total'             => ($serviceData->men_sex_tip_accommodation ?? 0) + ($serviceData->men_sex_tip_psychological ?? 0) + ($serviceData->men_sex_tip_legal ?? 0) + ($serviceData->men_sex_tip_medical ?? 0) + ($serviceData->men_sex_tip_financial ?? 0) + ($serviceData->men_sex_tip_educational ?? 0) + ($serviceData->men_sex_tip_transportation ?? 0) + ($serviceData->men_sex_tip_other ?? 0),
        ],
        'Women' => [
            'accommodation'     => $serviceData->women_sex_tip_accommodation ?? 0,
            'psychological_aid' => $serviceData->women_sex_tip_psychological ?? 0,
            'legal_aid'         => $serviceData->women_sex_tip_legal ?? 0,
            'medical'           => $serviceData->women_sex_tip_medical ?? 0,
            'financial'         => $serviceData->women_sex_tip_financial ?? 0,
            'education'         => $serviceData->women_sex_tip_educational ?? 0,
            'transportation'    => $serviceData->women_sex_tip_transportation ?? 0,
            'any_other'         => $serviceData->women_sex_tip_other ?? 0,
            'total'             => ($serviceData->women_sex_tip_accommodation ?? 0) + ($serviceData->women_sex_tip_psychological ?? 0) + ($serviceData->women_sex_tip_legal ?? 0) + ($serviceData->women_sex_tip_medical ?? 0) + ($serviceData->women_sex_tip_financial ?? 0) + ($serviceData->women_sex_tip_educational ?? 0) + ($serviceData->women_sex_tip_transportation ?? 0) + ($serviceData->women_sex_tip_other ?? 0),
        ],
        'Boys (under 18)' => [
            'accommodation'     => $serviceData->boys_sex_tip_accommodation ?? 0,
            'psychological_aid' => $serviceData->boys_sex_tip_psychological ?? 0,
            'legal_aid'         => $serviceData->boys_sex_tip_legal ?? 0,
            'medical'           => $serviceData->boys_sex_tip_medical ?? 0,
            'financial'         => $serviceData->boys_sex_tip_financial ?? 0,
            'education'         => $serviceData->boys_sex_tip_educational ?? 0,
            'transportation'    => $serviceData->boys_sex_tip_transportation ?? 0,
            'any_other'         => $serviceData->boys_sex_tip_other ?? 0,
            'total'             => ($serviceData->boys_sex_tip_accommodation ?? 0) + ($serviceData->boys_sex_tip_psychological ?? 0) + ($serviceData->boys_sex_tip_legal ?? 0) + ($serviceData->boys_sex_tip_medical ?? 0) + ($serviceData->boys_sex_tip_financial ?? 0) + ($serviceData->boys_sex_tip_educational ?? 0) + ($serviceData->boys_sex_tip_transportation ?? 0) + ($serviceData->boys_sex_tip_other ?? 0),
        ],
        'Girls (under 18)' => [
            'accommodation'     => $serviceData->girls_sex_tip_accommodation ?? 0,
            'psychological_aid' => $serviceData->girls_sex_tip_psychological ?? 0,
            'legal_aid'         => $serviceData->girls_sex_tip_legal ?? 0,
            'medical'           => $serviceData->girls_sex_tip_medical ?? 0,
            'financial'         => $serviceData->girls_sex_tip_financial ?? 0,
            'education'         => $serviceData->girls_sex_tip_educational ?? 0,
            'transportation'    => $serviceData->girls_sex_tip_transportation ?? 0,
            'any_other'         => $serviceData->girls_sex_tip_other ?? 0,
            'total'             => ($serviceData->girls_sex_tip_accommodation ?? 0) + ($serviceData->girls_sex_tip_psychological ?? 0) + ($serviceData->girls_sex_tip_legal ?? 0) + ($serviceData->girls_sex_tip_medical ?? 0) + ($serviceData->girls_sex_tip_financial ?? 0) + ($serviceData->girls_sex_tip_educational ?? 0) + ($serviceData->girls_sex_tip_transportation ?? 0) + ($serviceData->girls_sex_tip_other ?? 0),
        ],
        'LGBTQ1+ persons' => [
            'accommodation'     => $serviceData->lgbtqi_sex_tip_accommodation ?? 0,
            'psychological_aid' => $serviceData->lgbtqi_sex_tip_psychological ?? 0,
            'legal_aid'         => $serviceData->lgbtqi_sex_tip_legal ?? 0,
            'medical'           => $serviceData->lgbtqi_sex_tip_medical ?? 0,
            'financial'         => $serviceData->lgbtqi_sex_tip_financial ?? 0,
            'education'         => $serviceData->lgbtqi_sex_tip_educational ?? 0,
            'transportation'    => $serviceData->lgbtqi_sex_tip_transportation ?? 0,
            'any_other'         => $serviceData->lgbtqi_sex_tip_other ?? 0,
            'total'             => ($serviceData->lgbtqi_sex_tip_accommodation ?? 0) + ($serviceData->lgbtqi_sex_tip_psychological ?? 0) + ($serviceData->lgbtqi_sex_tip_legal ?? 0) + ($serviceData->lgbtqi_sex_tip_medical ?? 0) + ($serviceData->lgbtqi_sex_tip_financial ?? 0) + ($serviceData->lgbtqi_sex_tip_educational ?? 0) + ($serviceData->lgbtqi_sex_tip_transportation ?? 0) + ($serviceData->lgbtqi_sex_tip_other ?? 0),
        ],
        'Foreign nationals' => [
            'accommodation'     => $serviceData->foreign_sex_tip_accommodation ?? 0,
            'psychological_aid' => $serviceData->foreign_sex_tip_psychological ?? 0,
            'legal_aid'         => $serviceData->foreign_sex_tip_legal ?? 0,
            'medical'           => $serviceData->foreign_sex_tip_medical ?? 0,
            'financial'         => $serviceData->foreign_sex_tip_financial ?? 0,
            'education'         => $serviceData->foreign_sex_tip_educational ?? 0,
            'transportation'    => $serviceData->foreign_sex_tip_transportation ?? 0,
            'any_other'         => $serviceData->foreign_sex_tip_other ?? 0,
            'total'             => ($serviceData->foreign_sex_tip_accommodation ?? 0) + ($serviceData->foreign_sex_tip_psychological ?? 0) + ($serviceData->foreign_sex_tip_legal ?? 0) + ($serviceData->foreign_sex_tip_medical ?? 0) + ($serviceData->foreign_sex_tip_financial ?? 0) + ($serviceData->foreign_sex_tip_educational ?? 0) + ($serviceData->foreign_sex_tip_transportation ?? 0) + ($serviceData->foreign_sex_tip_other ?? 0),
        ],
        'Host country nationals (in country)' => [
            'accommodation'     => $serviceData->host_sex_tip_accommodation ?? 0,
            'psychological_aid' => $serviceData->host_sex_tip_psychological ?? 0,
            'legal_aid'         => $serviceData->host_sex_tip_legal ?? 0,
            'medical'           => $serviceData->host_sex_tip_medical ?? 0,
            'financial'         => $serviceData->host_sex_tip_financial ?? 0,
            'education'         => $serviceData->host_sex_tip_educational ?? 0,
            'transportation'    => $serviceData->host_sex_tip_transportation ?? 0,
            'any_other'         => $serviceData->host_sex_tip_other ?? 0,
            'total'             => ($serviceData->host_sex_tip_accommodation ?? 0) + ($serviceData->host_sex_tip_psychological ?? 0) + ($serviceData->host_sex_tip_legal ?? 0) + ($serviceData->host_sex_tip_medical ?? 0) + ($serviceData->host_sex_tip_financial ?? 0) + ($serviceData->host_sex_tip_educational ?? 0) + ($serviceData->host_sex_tip_transportation ?? 0) + ($serviceData->host_sex_tip_other ?? 0),
        ],
        'Host country nationals (abroad, e.g., by consular services)' => [
            'accommodation' => 0, 'psychological_aid' => 0, 'legal_aid' => 0, 'medical' => 0, 'financial' => 0, 'education' => 0, 'transportation' => 0, 'any_other' => 0, 'total' => 0
        ],
    ];

    // TABLE 2c.(5) Labour -> $categories12
    $categories12 = [
        'Overall Total' => [
            'accommodation'     => $laborData->labor_total_accommodation ?? 0,
            'psychological_aid' => $laborData->labor_total_psychological ?? 0,
            'legal_aid'         => $laborData->labor_total_legal ?? 0,
            'medical'           => $laborData->labor_total_medical ?? 0,
            'financial'         => $laborData->labor_total_financial ?? 0,
            'education'         => $laborData->labor_total_educational ?? 0,
            'transportation'    => $laborData->labor_total_transportation ?? 0,
            'any_other'         => $laborData->labor_total_other ?? 0,
            'total'             => ($laborData->labor_total_accommodation ?? 0) + ($laborData->labor_total_psychological ?? 0) + ($laborData->labor_total_legal ?? 0) + ($laborData->labor_total_medical ?? 0) + ($laborData->labor_total_financial ?? 0) + ($laborData->labor_total_educational ?? 0) + ($laborData->labor_total_transportation ?? 0) + ($laborData->labor_total_other ?? 0),
        ],
        'Men' => [
            'accommodation'     => $laborData->labor_men_accommodation ?? 0,
            'psychological_aid' => $laborData->labor_men_psychological ?? 0,
            'legal_aid'         => $laborData->labor_men_legal ?? 0,
            'medical'           => $laborData->labor_men_medical ?? 0,
            'financial'         => $laborData->labor_men_financial ?? 0,
            'education'         => $laborData->labor_men_educational ?? 0,
            'transportation'    => $laborData->labor_men_transportation ?? 0,
            'any_other'         => $laborData->labor_men_other ?? 0,
            'total'             => ($laborData->labor_men_accommodation ?? 0) + ($laborData->labor_men_psychological ?? 0) + ($laborData->labor_men_legal ?? 0) + ($laborData->labor_men_medical ?? 0) + ($laborData->labor_men_financial ?? 0) + ($laborData->labor_men_educational ?? 0) + ($laborData->labor_men_transportation ?? 0) + ($laborData->labor_men_other ?? 0),
        ],
        'Women' => [
            'accommodation'     => $laborData->labor_women_accommodation ?? 0,
            'psychological_aid' => $laborData->labor_women_psychological ?? 0,
            'legal_aid'         => $laborData->labor_women_legal ?? 0,
            'medical'           => $laborData->labor_women_medical ?? 0,
            'financial'         => $laborData->labor_women_financial ?? 0,
            'education'         => $laborData->labor_women_educational ?? 0,
            'transportation'    => $laborData->labor_women_transportation ?? 0,
            'any_other'         => $laborData->labor_women_other ?? 0,
            'total'             => ($laborData->labor_women_accommodation ?? 0) + ($laborData->labor_women_psychological ?? 0) + ($laborData->labor_women_legal ?? 0) + ($laborData->labor_women_medical ?? 0) + ($laborData->labor_women_financial ?? 0) + ($laborData->labor_women_educational ?? 0) + ($laborData->labor_women_transportation ?? 0) + ($laborData->labor_women_other ?? 0),
        ],
        'Boys (under 18)' => [
            'accommodation'     => $laborData->labor_boys_accommodation ?? 0,
            'psychological_aid' => $laborData->labor_boys_psychological ?? 0,
            'legal_aid'         => $laborData->labor_boys_legal ?? 0,
            'medical'           => $laborData->labor_boys_medical ?? 0,
            'financial'         => $laborData->labor_boys_financial ?? 0,
            'education'         => $laborData->labor_boys_educational ?? 0,
            'transportation'    => $laborData->labor_boys_transportation ?? 0,
            'any_other'         => $laborData->labor_boys_other ?? 0,
            'total'             => ($laborData->labor_boys_accommodation ?? 0) + ($laborData->labor_boys_psychological ?? 0) + ($laborData->labor_boys_legal ?? 0) + ($laborData->labor_boys_medical ?? 0) + ($laborData->labor_boys_financial ?? 0) + ($laborData->labor_boys_educational ?? 0) + ($laborData->labor_boys_transportation ?? 0) + ($laborData->labor_boys_other ?? 0),
        ],
        'Girls (under 18)' => [
            'accommodation'     => $laborData->labor_girls_accommodation ?? 0,
            'psychological_aid' => $laborData->labor_girls_psychological ?? 0,
            'legal_aid'         => $laborData->labor_girls_legal ?? 0,
            'medical'           => $laborData->labor_girls_medical ?? 0,
            'financial'         => $laborData->labor_girls_financial ?? 0,
            'education'         => $laborData->labor_girls_educational ?? 0,
            'transportation'    => $laborData->labor_girls_transportation ?? 0,
            'any_other'         => $laborData->labor_girls_other ?? 0,
            'total'             => ($laborData->labor_girls_accommodation ?? 0) + ($laborData->labor_girls_psychological ?? 0) + ($laborData->labor_girls_legal ?? 0) + ($laborData->labor_girls_medical ?? 0) + ($laborData->labor_girls_financial ?? 0) + ($laborData->labor_girls_educational ?? 0) + ($laborData->labor_girls_transportation ?? 0) + ($laborData->labor_girls_other ?? 0),
        ],
        'LGBTQ1+ persons' => [
            'accommodation'     => $laborData->labor_lgbtqi_accommodation ?? 0,
            'psychological_aid' => $laborData->labor_lgbtqi_psychological ?? 0,
            'legal_aid'         => $laborData->labor_lgbtqi_legal ?? 0,
            'medical'           => $laborData->labor_lgbtqi_medical ?? 0,
            'financial'         => $laborData->labor_lgbtqi_financial ?? 0,
            'education'         => $laborData->labor_lgbtqi_educational ?? 0,
            'transportation'    => $laborData->labor_lgbtqi_transportation ?? 0,
            'any_other'         => $laborData->labor_lgbtqi_other ?? 0,
            'total'             => ($laborData->labor_lgbtqi_accommodation ?? 0) + ($laborData->labor_lgbtqi_psychological ?? 0) + ($laborData->labor_lgbtqi_legal ?? 0) + ($laborData->labor_lgbtqi_medical ?? 0) + ($laborData->labor_lgbtqi_financial ?? 0) + ($laborData->labor_lgbtqi_educational ?? 0) + ($laborData->labor_lgbtqi_transportation ?? 0) + ($laborData->labor_lgbtqi_other ?? 0),
        ],
        'Foreign nationals' => [
            'accommodation'     => $laborData->labor_foreign_accommodation ?? 0,
            'psychological_aid' => $laborData->labor_foreign_psychological ?? 0,
            'legal_aid'         => $laborData->labor_foreign_legal ?? 0,
            'medical'           => $laborData->labor_foreign_medical ?? 0,
            'financial'         => $laborData->labor_foreign_financial ?? 0,
            'education'         => $laborData->labor_foreign_educational ?? 0,
            'transportation'    => $laborData->labor_foreign_transportation ?? 0,
            'any_other'         => $laborData->labor_foreign_other ?? 0,
            'total'             => ($laborData->labor_foreign_accommodation ?? 0) + ($laborData->labor_foreign_psychological ?? 0) + ($laborData->labor_foreign_legal ?? 0) + ($laborData->labor_foreign_medical ?? 0) + ($laborData->labor_foreign_financial ?? 0) + ($laborData->labor_foreign_educational ?? 0) + ($laborData->labor_foreign_transportation ?? 0) + ($laborData->labor_foreign_other ?? 0),
        ],
        'Host country nationals (in country)' => [
            'accommodation'     => $laborData->labor_host_accommodation ?? 0,
            'psychological_aid' => $laborData->labor_host_psychological ?? 0,
            'legal_aid'         => $laborData->labor_host_legal ?? 0,
            'medical'           => $laborData->labor_host_medical ?? 0,
            'financial'         => $laborData->labor_host_financial ?? 0,
            'education'         => $laborData->labor_host_educational ?? 0,
            'transportation'    => $laborData->labor_host_transportation ?? 0,
            'any_other'         => $laborData->labor_host_other ?? 0,
            'total'             => ($laborData->labor_host_accommodation ?? 0) + ($laborData->labor_host_psychological ?? 0) + ($laborData->labor_host_legal ?? 0) + ($laborData->labor_host_medical ?? 0) + ($laborData->labor_host_financial ?? 0) + ($laborData->labor_host_educational ?? 0) + ($laborData->labor_host_transportation ?? 0) + ($laborData->labor_host_other ?? 0),
        ],
        'Host country nationals (abroad, e.g., by consular services)' => [
            'accommodation' => 0, 'psychological_aid' => 0, 'legal_aid' => 0, 'medical' => 0, 'financial' => 0, 'education' => 0, 'transportation' => 0, 'any_other' => 0, 'total' => 0
        ],
    ];

    // TABLE 2d.(1) -> $categories13
    $categories13 = [
        'Overall Total' => [
            'sex_tip'     => $mainRecord->total_sex_tip_protected ?? 0,
            'labour_tip'  => $mainRecord->total_labor_tip_protected ?? 0,
            'unspecified' => $mainRecord->total_unspecified_tip_protected ?? 0,
            'total'       => ($mainRecord->total_sex_tip_protected ?? 0) + ($mainRecord->total_labor_tip_protected ?? 0) + ($mainRecord->total_unspecified_tip_protected ?? 0),
        ],
        'Men' => [
            'sex_tip'     => $mainRecord->men_sex_tip_protected ?? 0,
            'labour_tip'  => $mainRecord->men_labor_tip_protected ?? 0,
            'unspecified' => $mainRecord->men_unspecified_tip_protected ?? 0,
            'total'       => ($mainRecord->men_sex_tip_protected ?? 0) + ($mainRecord->men_labor_tip_protected ?? 0) + ($mainRecord->men_unspecified_tip_protected ?? 0),
        ],
        'Women' => [
            'sex_tip'     => $mainRecord->women_sex_tip_protected ?? 0,
            'labour_tip'  => $mainRecord->women_labor_tip_protected ?? 0,
            'unspecified' => $mainRecord->women_unspecified_tip_protected ?? 0,
            'total'       => ($mainRecord->women_sex_tip_protected ?? 0) + ($mainRecord->women_labor_tip_protected ?? 0) + ($mainRecord->women_unspecified_tip_protected ?? 0),
        ],
        'Boys (under 18)' => [
            'sex_tip'     => $mainRecord->boys_sex_tip_protected ?? 0,
            'labour_tip'  => $mainRecord->boys_labor_tip_protected ?? 0,
            'unspecified' => $mainRecord->boys_unspecified_tip_protected ?? 0,
            'total'       => ($mainRecord->boys_sex_tip_protected ?? 0) + ($mainRecord->boys_labor_tip_protected ?? 0) + ($mainRecord->boys_unspecified_tip_protected ?? 0),
        ],
        'Girls (under 18)' => [
            'sex_tip'     => $mainRecord->girls_sex_tip_protected ?? 0,
            'labour_tip'  => $mainRecord->girls_labor_tip_protected ?? 0,
            'unspecified' => $mainRecord->girls_unspecified_tip_protected ?? 0,
            'total'       => ($mainRecord->girls_sex_tip_protected ?? 0) + ($mainRecord->girls_labor_tip_protected ?? 0) + ($mainRecord->girls_unspecified_tip_protected ?? 0),
        ],
        'LGBTQ1+ persons' => [
            'sex_tip'     => $mainRecord->lgbtqi_sex_tip_protected ?? 0,
            'labour_tip'  => $mainRecord->lgbtqi_labor_tip_protected ?? 0,
            'unspecified' => $mainRecord->lgbtqi_unspecified_tip_protected ?? 0,
            'total'       => ($mainRecord->lgbtqi_sex_tip_protected ?? 0) + ($mainRecord->lgbtqi_labor_tip_protected ?? 0) + ($mainRecord->lgbtqi_unspecified_tip_protected ?? 0),
        ],
        'Foreign nationals (if available, from what countries?)' => [
            'sex_tip'     => $mainRecord->foreign_sex_tip_protected ?? 0,
            'labour_tip'  => $mainRecord->foreign_labor_tip_protected ?? 0,
            'unspecified' => $mainRecord->foreign_unspecified_tip_protected ?? 0,
            'total'       => ($mainRecord->foreign_sex_tip_protected ?? 0) + ($mainRecord->foreign_labor_tip_protected ?? 0) + ($mainRecord->foreign_unspecified_tip_protected ?? 0),
        ],
        'Host country nationals (in country)' => [
            'sex_tip'     => $mainRecord->host_sex_tip_protected ?? 0,
            'labour_tip'  => $mainRecord->host_labor_tip_protected ?? 0,
            'unspecified' => $mainRecord->host_unspecified_tip_protected ?? 0,
            'total'       => ($mainRecord->host_sex_tip_protected ?? 0) + ($mainRecord->host_labor_tip_protected ?? 0) + ($mainRecord->host_unspecified_tip_protected ?? 0),
        ],
        'Host country nationals (abroad, e.g., by consular services; if available, in what countries?)' => [
            'sex_tip' => 0, 'labour_tip' => 0, 'unspecified' => 0, 'total' => 0
        ],
    ];

    // TABLE 2d.(2) -> $categories14
    $categories14 = [
        'Overall Total' => [
            'sex_tip'     => $somData->total_sex_som_protected ?? 0,
            'labour_tip'  => $somData->total_labor_som_protected ?? 0,
            'unspecified' => $somData->total_unspecified_som_protected ?? 0,
            'total'       => ($somData->total_sex_som_protected ?? 0) + ($somData->total_labor_som_protected ?? 0) + ($somData->total_unspecified_som_protected ?? 0),
        ],
        'Men' => [
            'sex_tip'     => $somData->men_sex_som_protected ?? 0,
            'labour_tip'  => $somData->men_labor_som_protected ?? 0,
            'unspecified' => $somData->men_unspecified_som_protected ?? 0,
            'total'       => ($somData->men_sex_som_protected ?? 0) + ($somData->men_labor_som_protected ?? 0) + ($somData->men_unspecified_som_protected ?? 0),
        ],
        'Women' => [
            'sex_tip'     => $somData->women_sex_som_protected ?? 0,
            'labour_tip'  => $somData->women_labor_som_protected ?? 0,
            'unspecified' => $somData->women_unspecified_som_protected ?? 0,
            'total'       => ($somData->women_sex_som_protected ?? 0) + ($somData->women_labor_som_protected ?? 0) + ($somData->women_unspecified_som_protected ?? 0),
        ],
        'Boys (under 18)' => [
            'sex_tip'     => $somData->boys_sex_som_protected ?? 0,
            'labour_tip'  => $somData->boys_labor_som_protected ?? 0,
            'unspecified' => $somData->boys_unspecified_som_protected ?? 0,
            'total'       => ($somData->boys_sex_som_protected ?? 0) + ($somData->boys_labor_som_protected ?? 0) + ($somData->boys_unspecified_som_protected ?? 0),
        ],
        'Girls (under 18)' => [
            'sex_tip'     => $somData->girls_sex_som_protected ?? 0,
            'labour_tip'  => $somData->girls_labor_som_protected ?? 0,
            'unspecified' => $somData->girls_unspecified_som_protected ?? 0,
            'total'       => ($somData->girls_sex_som_protected ?? 0) + ($somData->girls_labor_som_protected ?? 0) + ($somData->girls_unspecified_som_protected ?? 0),
        ],
        'LGBTQ1+ persons' => [
            'sex_tip'     => $somData->lgbtqi_sex_som_protected ?? 0,
            'labour_tip'  => $somData->lgbtqi_labor_som_protected ?? 0,
            'unspecified' => $somData->lgbtqi_unspecified_som_protected ?? 0,
            'total'       => ($somData->lgbtqi_sex_som_protected ?? 0) + ($somData->lgbtqi_labor_som_protected ?? 0) + ($somData->lgbtqi_unspecified_som_protected ?? 0),
        ],
        'Foreign nationals (if available, from what countries?)' => [
            'sex_tip'     => $somData->foreign_sex_som_protected ?? 0,
            'labour_tip'  => $somData->foreign_labor_som_protected ?? 0,
            'unspecified' => $somData->foreign_unspecified_som_protected ?? 0,
            'total'       => ($somData->foreign_sex_som_protected ?? 0) + ($somData->foreign_labor_som_protected ?? 0) + ($somData->foreign_unspecified_som_protected ?? 0),
        ],
        'Host country nationals (in country)' => [
            'sex_tip'     => $somData->host_sex_som_protected ?? 0,
            'labour_tip'  => $somData->host_labor_som_protected ?? 0,
            'unspecified' => $somData->host_unspecified_som_protected ?? 0,
            'total'       => ($somData->host_sex_som_protected ?? 0) + ($somData->host_labor_som_protected ?? 0) + ($somData->host_unspecified_som_protected ?? 0),
        ],
        'Host country nationals (abroad, e.g., by consular services; if available, in what countries?)' => [
            'sex_tip' => 0, 'labour_tip' => 0, 'unspecified' => 0, 'total' => 0
        ],
    ];

    // Placeholder tables
    $categories15 = $categories16 = $categories_pamphlets = [];
    $categories3 = $categories4 = $categories6 = $categories8 = $categories9 = $categories10 = [];
    $categories_helpline = $categories_coordination = $categories_functioning = [];
    $actualStatsId = null;

    // Awareness Sessions, Electronic, Training (optional - you can add if needed)
    $awarenessSessions = $electronicData = $trainingData = [];

    // Return View
    return view('tip-form.overalltip', compact(
        'province', 'year', 'quarter', 'actualStatsId',
        'awarenessSessions', 'electronicData', 'trainingData',
        'categories', 'categories5', 'categories7', 'categories11', 'categories12',
        'categories13', 'categories14', 'categories15', 'categories16', 'categories_pamphlets',
        'categories3', 'categories4', 'categories6', 'categories8', 'categories9', 'categories10',
        'categories_helpline', 'categories_coordination', 'categories_functioning'
    ));
}
}
