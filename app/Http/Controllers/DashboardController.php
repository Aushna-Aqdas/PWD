<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Auth;

class DashboardController extends Controller
{

    public function tvcrejection(Request $request)

{

    $check = $request->validate([

        'user_id' => '',
        'rejected' => '',

    ]);

    DB::table('tvcrejections')->insert([
        'user_id' => $check['user_id'],
        'rejected' => $check['rejected'],
        'created_at' => now(),
        'updated_at' => now(),
    ]);



    return redirect()->route('showtvcverifydata');


}


    public function dashboard()
    {

        ini_set('max_execution_time', 300); // Set to 300 seconds (5 minutes)

        ini_set('memory_limit', '-1');

        // Count total confirmed applicants
            $beforesub = DB::table('brideinfos')
            ->whereNull('confirmation')
            ->count();
        $totalConfirmed = DB::table('brideinfos')
            ->whereNotNull('confirmation')
            ->count();

            $totalNotInterested = DB::table('tvcrejections')
            ->where('rejected' , '=', 'Rejected because not interested')
            ->count();

            $totalAlreadyMarried = DB::table('tvcrejections')
            ->where('rejected' , '=', 'Rejected because already married')
            ->count();

            $totalnoteligible = DB::table('tvcrejections')
            ->where('rejected' , '=', 'Rejected because not eligible')
            ->count();


        // Count total swoid across all applicants
        $totalWithSwoid = DB::table('brideinfos')
            ->whereNotNull('swoid')
            ->count();

        $totalvisitSwoid = DB::table('tvcrejections')
        ->count();


    $verifiedByTVC = DB::table('tvc_committees')
    ->where('concern' , '=', 'Verified')
    ->count();


    $PSCapproved = DB::table('psc_meetings')
    ->where('concern' , '=', 'Verified')
    ->count();

        // Count source of applicants
        $sourceCounts = DB::table('users')
            ->leftJoin('brideinfos', 'users.id', '=', 'brideinfos.user_id')
            ->whereNotNull('brideinfos.confirmation')
            ->select(
                DB::raw("SUM(CASE WHEN brideinfos.source = 'Web'  THEN 1 ELSE 0 END) as wsource"),
                DB::raw("SUM(CASE WHEN brideinfos.source = 'App' THEN 1 ELSE 0 END) as asource"),
                DB::raw("SUM(CASE WHEN brideinfos.source LIKE 'Helpdesk%' THEN 1 ELSE 0 END) as hsource")
            )
            ->get();

        $labels = ["Web", "App", "Helpdesk"];
        $dataValues = [0, 0, 0];
        foreach ($sourceCounts as $sourceCount) {
            $dataValues[0] = $sourceCount->wsource;
            $dataValues[1] = $sourceCount->asource;
            $dataValues[2] = $sourceCount->hsource;
        }

        // Count applicants by religion
        $religionCounts = DB::table('brideinfos')
            ->select(
                DB::raw("SUM(CASE WHEN religion = 'Muslim' THEN 1 ELSE 0 END) as ireligion"),
                DB::raw("SUM(CASE WHEN religion = 'Hindu' THEN 1 ELSE 0 END) as hreligion"),
                DB::raw("SUM(CASE WHEN religion = 'Christian' THEN 1 ELSE 0 END) as creligion"),
                DB::raw("SUM(CASE WHEN religion = 'Sikh' THEN 1 ELSE 0 END) as sreligion")
            )
            ->whereNotNull('confirmation')
            ->get();

        $rlabels = ["Muslim", "Hindu", "Christian", "Sikh"];
        $rdataValues = [0, 0, 0, 0];
        foreach ($religionCounts as $religionCount) {
            $rdataValues[0] = $religionCount->ireligion;
            $rdataValues[1] = $religionCount->hreligion;
            $rdataValues[2] = $religionCount->creligion;
            $rdataValues[3] = $religionCount->sreligion;
        }

        $qualificationCounts = DB::table('qualifications')
        ->leftJoin('brideinfos', 'brideinfos.bqualification', '=', 'qualifications.id')
        ->select(
            DB::raw("SUM(CASE WHEN qualifications.name = '18 Years edu' THEN 1 ELSE 0 END) as eighteenyears"),
            DB::raw("SUM(CASE WHEN qualifications.name = '16 Years edu' THEN 1 ELSE 0 END) as sixteenyears"),
            DB::raw("SUM(CASE WHEN qualifications.name = '14 Years edu' THEN 1 ELSE 0 END) as fourteenyears"),
            DB::raw("SUM(CASE WHEN qualifications.name = 'F.A/Fsc/Icom/ICS' THEN 1 ELSE 0 END) as Fname"),
            DB::raw("SUM(CASE WHEN qualifications.name = 'Matric' THEN 1 ELSE 0 END) as matricname"),
            DB::raw("SUM(CASE WHEN qualifications.name = 'Middle' THEN 1 ELSE 0 END) as middlename"),
            DB::raw("SUM(CASE WHEN qualifications.name = 'Primary' THEN 1 ELSE 0 END) as primaryname"),
            DB::raw("SUM(CASE WHEN qualifications.name = 'None' THEN 1 ELSE 0 END) as nonename")
        )
        ->whereNotNull('brideinfos.confirmation')
        ->get();// dd($qualificationCounts);
        $qDataValues = [ 0, 0, 0, 0, 0, 0, 0, 0];
        foreach ($qualificationCounts as $qualificationCount) {
            $qDataValues[0] = $qualificationCount->eighteenyears;
            $qDataValues[1] = $qualificationCount->sixteenyears;
            $qDataValues[2] = $qualificationCount->fourteenyears;
            $qDataValues[3] = $qualificationCount->Fname;
            $qDataValues[4] = $qualificationCount->matricname;
            $qDataValues[5] = $qualificationCount->middlename;
            $qDataValues[6] = $qualificationCount->primaryname;
            $qDataValues[7] = $qualificationCount->nonename;
        }   // dd($qDataValues);
        // Age group counts
        $ageGroupCounts = DB::table('brideinfos')
        ->select(
            DB::raw("SUM(CASE WHEN bage BETWEEN 18 AND 25 THEN 1 ELSE 0 END) as age18_25"),
            DB::raw("SUM(CASE WHEN bage BETWEEN 26 AND 30 THEN 1 ELSE 0 END) as age26_30"),
            DB::raw("SUM(CASE WHEN bage BETWEEN 31 AND 35 THEN 1 ELSE 0 END) as age31_35"),
            DB::raw("SUM(CASE WHEN bage BETWEEN 36 AND 40 THEN 1 ELSE 0 END) as age36_40")
        )
        ->whereNotNull('confirmation')
        ->get();

    $ageDataValues = [];
    foreach ($ageGroupCounts as $ageGroupCount) {
        $ageDataValues = [
            $ageGroupCount->age18_25,
            $ageGroupCount->age26_30,
            $ageGroupCount->age31_35,
            $ageGroupCount->age36_40,
            0 // Placeholder for 40+
        ];
    }
        $districtCounts = DB::table('districts')
        ->leftJoin('users', 'users.district', '=', 'districts.id')
        ->leftJoin('brideinfos', function ($join) {
            $join->on('brideinfos.user_id', '=', 'users.id')
                 ->whereNotNull('brideinfos.confirmation');
        })
        ->select('districts.name as district_name', DB::raw('COUNT(brideinfos.id) as total_applicants'))
        ->groupBy('districts.id', 'districts.name')
        ->get();

    // Count "Verified" ddverify applicants by district
    $verifiedCounts = DB::table('districts')
        ->leftJoin('users', 'users.district', '=', 'districts.id')
        ->leftJoin('tvc_committees', 'tvc_committees.user_id', '=', 'users.id')
        ->select('districts.name as district_name',

        DB::raw('SUM(CASE WHEN tvc_committees.concern = "Verified" THEN 1 ELSE 0 END) as total_verified'))
        ->groupBy('districts.id', 'districts.name')
        ->get();

    // Process counts for labels and data values for both datasets
    $districtLabels = $districtCounts->pluck('district_name')->toArray();
    $districtDataValues = $districtCounts->pluck('total_applicants')->toArray();
    $districtVerifiedValues = $verifiedCounts->pluck('total_verified')->toArray();

    // Ensure the district counts reflect total confirmed applicants
    $totalDistrictConfirmed = $districtCounts->sum('total_applicants');


    //religion data


    $religionData = DB::table('districts')
    ->leftJoin('users', 'users.district', '=', 'districts.id')
    ->leftJoin('brideinfos', function ($join) {
        $join->on('brideinfos.user_id', '=', 'users.id')
             ->whereNotNull('brideinfos.confirmation')
             ->where('brideinfos.ddverify', '=','Verified');

    })
    ->select('districts.name as district_name',

        DB::raw("SUM(CASE WHEN brideinfos.religion = 'Muslim' THEN 1 ELSE 0 END) as muslim"),
        DB::raw("SUM(CASE WHEN brideinfos.religion = 'Christian' THEN 1 ELSE 0 END) as christian")
    )
    ->groupBy('districts.id', 'districts.name')
    ->get();


    $districtData = $religionData->pluck('district_name')->toArray();
    $muslim = $religionData->pluck('muslim')->toArray();
    $christian = $religionData->pluck('christian')->toArray();




    $groomAgeGroupCounts = DB::table('groominfos')
    ->Join('brideinfos', function ($join) {
        $join->on('brideinfos.user_id', '=', 'groominfos.user_id')
             ->whereNotNull('brideinfos.confirmation');
    })
    ->select(
        DB::raw("SUM(CASE WHEN gage BETWEEN 18 AND 25 THEN 1 ELSE 0 END) as age18_25"),
        DB::raw("SUM(CASE WHEN gage BETWEEN 26 AND 30 THEN 1 ELSE 0 END) as age26_30"),
        DB::raw("SUM(CASE WHEN gage BETWEEN 31 AND 35 THEN 1 ELSE 0 END) as age31_35"),
        DB::raw("SUM(CASE WHEN gage BETWEEN 36 AND 40 THEN 1 ELSE 0 END) as age36_40"),
        DB::raw("SUM(CASE WHEN gage > 40 THEN 1 ELSE 0 END) as age40_plus")
    )
    ->get();

$gageDataValues = [];
foreach ($groomAgeGroupCounts as $groomAgeGroupCount) {
    $gageDataValues = [
        $groomAgeGroupCount->age18_25,
        $groomAgeGroupCount->age26_30,
        $groomAgeGroupCount->age31_35,
        $groomAgeGroupCount->age36_40,
        $groomAgeGroupCount->age40_plus
    ];
}

    $gqualificationCounts = DB::table('qualifications')
    ->join('groominfos', function ($join) {
        $join->on('groominfos.gqualification', '=', 'qualifications.id');
    })
    ->join('brideinfos', function ($join) {
        $join->on('brideinfos.user_id', '=', 'groominfos.user_id')
            ->whereNotNull('brideinfos.confirmation');
    })
    ->select(
        DB::raw("SUM(CASE WHEN qualifications.name = '18 Years edu' THEN 1 ELSE 0 END) as eighteenyears"),
        DB::raw("SUM(CASE WHEN qualifications.name = '16 Years edu' THEN 1 ELSE 0 END) as sixteenyears"),
        DB::raw("SUM(CASE WHEN qualifications.name = '14 Years edu' THEN 1 ELSE 0 END) as fourteenyears"),
        DB::raw("SUM(CASE WHEN qualifications.name = 'F.A/Fsc/Icom/ICS' THEN 1 ELSE 0 END) as Fname"),
        DB::raw("SUM(CASE WHEN qualifications.name = 'Matric' THEN 1 ELSE 0 END) as matricname"),
        DB::raw("SUM(CASE WHEN qualifications.name = 'Middle' THEN 1 ELSE 0 END) as middlename"),
        DB::raw("SUM(CASE WHEN qualifications.name = 'Primary' THEN 1 ELSE 0 END) as primaryname"),
        DB::raw("SUM(CASE WHEN qualifications.name = 'None' THEN 1 ELSE 0 END) as nonename")
    )
    ->get();



    $divisionData = DB::SELECT("SELECT DISTINCT(division_name) from division_datas");

    $districts = DB::table('division_datas')
    ->leftJoin('districts', 'districts.id', '=', 'division_datas.district')
    ->leftJoin('users', 'users.district', '=', 'districts.id')
    ->leftJoin('brideinfos', 'brideinfos.user_id', '=', 'users.id')
    ->select(
        'division_datas.division_name',
        'districts.name as dis_name',
        'division_datas.proposed_date',
        DB::raw("COUNT(CASE WHEN brideinfos.ddverify = 'Verified' AND brideinfos.confirmation IS NOT NULL THEN 1 END) as tvc_verification")
    )
    ->whereNotNull('division_datas.proposed_date') // Filter irrelevant data early
    ->groupBy('division_datas.division_name', 'districts.name', 'division_datas.proposed_date')
    ->orderBy('division_datas.proposed_date', 'asc')
    ->get()
    ->groupBy('division_name');





    // dd($gqualificationCounts);
    $gqDataValues = [0, 0, 0, 0, 0, 0, 0, 0];
    foreach ($gqualificationCounts as $gqualificationCount) {
        $gqDataValues[0] = $gqualificationCount->eighteenyears;
        $gqDataValues[1] = $gqualificationCount->sixteenyears;
        $gqDataValues[2] = $gqualificationCount->fourteenyears;
        $gqDataValues[3] = $gqualificationCount->Fname;
        $gqDataValues[4] = $gqualificationCount->matricname;
        $gqDataValues[5] = $gqualificationCount->middlename;
        $gqDataValues[6] = $gqualificationCount->primaryname;
        $gqDataValues[7] = $gqualificationCount->nonename;
    }
    $qLabels = ["18 Years Edu", "16 Years Edu", "14 Years Edu", "F.A/Fsc/Icom/ICS", "Matric", "Middle", "Primary", "None"];
    return view('dashboard.dashboard', compact(
        'beforesub',
        'totalConfirmed',
        'totalWithSwoid',
        'totalvisitSwoid',
        'labels',
        'dataValues',
        'rlabels',
        'rdataValues',
        'qLabels',
        'qDataValues',
        'gqDataValues',
        'ageDataValues',
        'gageDataValues',
        'districtLabels',
        'districtDataValues',
        'districtVerifiedValues',
        'totalDistrictConfirmed',
        'totalAlreadyMarried',
        'totalNotInterested',
        'totalnoteligible',
        'verifiedByTVC',
        'muslim',
        'christian',
        'districtData',
        'divisionData',
        'districts',
        'PSCapproved'
    ));
    }


    public function showtvcverifydata()
    {

        $applicants = DB::table('tvcverifications')
        ->select('*')
        ->whereNotIn('user_id', function($query) {
            $query->select('user_id')->from('tvcrejections');
        })
        ->get();


        return view('showtvcverificationsdata',compact('applicants'));
    }

    public function tvcverifydetail($id)
    {

        $tvc = DB::select("SELECT * FROM tvcverifications where id = '$id'");


        return view('tvcverificationdetail',compact('tvc'));
    }

        public function allapplicants()
    {

        $id = Auth::User()->id;

        $applicants = DB::select("SELECT *, districts.name as dname, tehsils.tehsil_name as teh_name, users.id as uid FROM brideinfos
        left join brideparents on brideinfos.user_id = brideparents.user_id
        left join groominfos on groominfos.user_id = brideinfos.user_id
        left join groomparents on groomparents.user_id = brideinfos.user_id
        left join attachments on attachments.user_id = brideinfos.user_id
        left join users on users.id = brideinfos.user_id
        left join tehsils on tehsils.id = users.tehsil
        left join districts on districts.id = users.district
        where brideinfos.confirmation is NOT NULL order by brideinfos.created_at DESC");

        return view('dashboard.allapplicants',compact('applicants'));
    }

    public function viewapplicants($id)
    {


        $data = DB::SELECT("SELECT * from brideinfos
        left join brideparents on brideinfos.user_id = brideparents.user_id
        left join groominfos on brideinfos.user_id = groominfos.user_id
        left join groomparents on brideinfos.user_id = groomparents.user_id
        left join attachments on brideinfos.user_id = attachments.user_id

        where brideinfos.user_id = $id;
        ");


        return view('dashboard.viewapplicants',compact('data'));
    }

    public function distributedcards(Request $request)
    {
        $currentDate = new \DateTime();
        $startDate = (clone $currentDate)->modify('-2 day'); // Start from 2 days ago

        // Check if a custom start date is provided via request
        if ($request->has('start_date')) {
            $startDate = new \DateTime($request->input('start_date'));
            $startDate->modify('-1 day'); // Ensure custom start date is shifted to the previous day
        }

        // Create an array of dates from the start date (2 days ago) to the next 7 days
        $dateRange = [];

        for ($i = 0; $i < 7; $i++) {
            $dateRange[] = $startDate->format('Y-m-d');
            $startDate->modify('+1 day');
        }


// Now $dateRange will have the next 7 days starting from the current date.

        // Prepare dynamic SQL parts for each date
        $dateSqlParts = [];
        foreach ($dateRange as $date) {
            $alias = str_replace('-', '_', $date); // Use the date as a valid SQL alias
            $dateSqlParts[] = "
                COUNT(CASE
                    WHEN brideinfos.confirmation = '1'
                        AND brideinfos.created_at LIKE '{$date}%'
                    THEN brideinfos.user_id
                END) AS total_topup_pushed_{$alias}";
        }
        // Combine SQL parts into the main query
        $dynamicSql = implode(",\n", $dateSqlParts);

        // Query to get data from brideinfos and districts tables
        $results = DB::select("
            SELECT
                districts.name AS district,
                COUNT(DISTINCT CASE
                    WHEN brideinfos.confirmation = '1'
                    THEN brideinfos.user_id
                END) AS total_batch_1,
                COUNT(DISTINCT CASE
                    WHEN brideinfos.confirmation IS NOT NULL
                    THEN brideinfos.user_id
                END) AS total_topup_pushed,
                {$dynamicSql}
            FROM
                districts
            LEFT JOIN users on users.district = districts.id
            LEFT JOIN
                brideinfos ON brideinfos.user_id= users.id
            GROUP BY
                districts.name;
        ");

        // Process and organize the data for the view
        $districtsData = [];
        foreach ($results as $row) {
            $percentage = $row->total_batch_1 > 0 ? ($row->total_topup_pushed / $row->total_batch_1) * 100 : 0;

            $districtData = [
                'district' => $row->district,
                'total_batch_1' => $row->total_batch_1,
                'total_topup_pushed' => $row->total_topup_pushed,
                'percentage' => $percentage,
            ];

            foreach ($dateRange as $date) {
                $alias = str_replace('-', '_', $date);
                $districtData["total_topup_pushed_{$alias}"] = $row->{"total_topup_pushed_{$alias}"} ?? 0;
            }

            $districtsData[] = $districtData;
        }

        // Sort the array by percentage in descending order
        usort($districtsData, function ($a, $b) {
            return $b['percentage'] <=> $a['percentage'];
        });

        return view('dashboard.distributedcards', compact('districtsData', 'dateRange'));
    }
    public function detailapplicants(Request $request)
    {
        // Fetch total applicants count by district, including districts with no applicants
        $districtsCount = DB::table('districts')
            ->leftJoin('users', 'users.district', '=', 'districts.id')
            ->leftJoin('brideinfos', function($join) {
                $join->on('brideinfos.user_id', '=', 'users.id')
                     ->whereNotNull('brideinfos.confirmation'); // Corrected `wherenotNull` to `whereNotNull`
            })
            ->leftJoin('tvc_committees', 'tvc_committees.user_id', '=', 'brideinfos.user_id')
            ->leftJoin('psc_meetings', 'psc_meetings.user_id', '=', 'brideinfos.user_id')

            ->select('districts.name as district_name', DB::raw('COUNT(brideinfos.id) as total_applicants'),
            DB::raw('COUNT(brideinfos.id) as total_forwarded_to_dd'),
            DB::raw('SUM(CASE WHEN brideinfos.swoid IS NOT NULL AND brideinfos.user_id IN (
                SELECT user_id FROM tvcverifications)  AND brideinfos.user_id IN (
                SELECT user_id FROM accounts) THEN 1 ELSE 0 END) as total_verifier_visit'),
            DB::raw('SUM(CASE WHEN brideinfos.swoid IS NOT NULL THEN 1 ELSE 0 END) as total_with_swoid'),
            DB::raw('SUM(CASE WHEN tvc_committees.concern = "Verified" THEN 1 ELSE 0 END) as verification_completed'),
            DB::raw('SUM(CASE WHEN brideinfos.ddverify = "Verified" and tvc_committees.concern = "Verified" THEN 1 ELSE 0 END) as dd_verify'),
            DB::raw('SUM(CASE WHEN psc_meetings.concern = "Verified" THEN 1 ELSE 0 END) as psc_approved'))

            ->groupBy('districts.id', 'districts.name')
            ->get();

        // Prepare the data for the view
        $districtsData = [];
        foreach ($districtsCount as $row) {
            $districtsData[] = [
                'district_name' => $row->district_name,
                'total_applicants' => $row->total_applicants,
                'total_forwarded_to_dd' => $row->total_forwarded_to_dd,
                'total_with_swoid' => $row->total_with_swoid,
                'total_verifier_visit' => $row->total_verifier_visit,
                'verification_completed' => $row->verification_completed,
                'dd_verify' => $row->dd_verify,
                'psc_approved' => $row->psc_approved

            ];
        }

        return view('dashboard.detailapplicants', compact('districtsData'));
    }


    public function verifierlist(Request $request)
    {

        $districtsCount = DB::table('districts')
    ->leftJoin('users', 'users.district', '=', 'districts.id')
    ->leftJoin('brideinfos', function($join) {
        $join->on('brideinfos.user_id', '=', 'users.id')
             ->whereNotNull('brideinfos.confirmation');
    })
    ->select(
        'districts.name as district_name',
        DB::raw('COUNT(brideinfos.id) as total_applicants'),
        DB::raw('COUNT(brideinfos.id) as total_forwarded_to_dd'),
        DB::raw('SUM(CASE WHEN brideinfos.swoid IS NOT NULL AND brideinfos.user_id IN (
                     SELECT user_id FROM tvcverifications
                     UNION ALL
                     SELECT user_id FROM accounts
                 ) THEN 1 ELSE 0 END) as total_verifier_visit'),
        DB::raw('SUM(CASE WHEN brideinfos.swoid IS NOT NULL THEN 1 ELSE 0 END) as total_with_swoid')
    )
    ->groupBy('districts.id', 'districts.name')
    ->get();

        // Fetch total applicants count by district, including districts with no applicants

        // $districtsCount = DB::table('districts')
        //     ->leftJoin('users', 'users.district', '=', 'districts.id')
        //     ->leftJoin('brideinfos', function($join) {
        //         $join->on('brideinfos.user_id', '=', 'users.id')
        //              ->whereNotNull('brideinfos.confirmation'); // Corrected `wherenotNull` to `whereNotNull`
        //     })
        //     ->select('districts.name as district_name', DB::raw('COUNT(brideinfos.id) as total_applicants'),
        //     DB::raw('COUNT(brideinfos.id) as total_forwarded_to_dd'),
        //     DB::raw('SUM(CASE WHEN brideinfos.swoid IS NOT NULL THEN 1 ELSE 0 END) as total_verifier_visit'),
        //     DB::raw('SUM(CASE WHEN brideinfos.swoid IS NOT NULL THEN 1 ELSE 0 END) as total_with_swoid'),
        //     DB::raw('SUM(CASE WHEN brideinfos.swoid IS NOT NULL THEN 1 ELSE 0 END) as total_with_swoid'))
        //     ->groupBy('districts.id', 'districts.name')

        //     ->get();


        // Prepare the data for the view
        $districtsData = [];
        foreach ($districtsCount as $row) {
            $districtsData[] = [
                'district_name' => $row->district_name,
                'total_applicants' => $row->total_applicants,
                'total_forwarded_to_dd' => $row->total_forwarded_to_dd,
                'total_verifier_visit' => $row->total_verifier_visit,
                'total_with_swoid' => $row->total_with_swoid,

            ];
        }

        return view('dashboard.verifierlist', compact('districtsData'));
    }


    public function adminviewapplicants(Request $request)
    {
        // Fetch total applicants count by district with additional conditions
        $districtsCount = DB::table('districts')
        ->select(
            'districts.name as district_name',
            DB::raw('COUNT(brideinfos.user_id) as total_applicants'),
            DB::raw('SUM(CASE WHEN brideinfos.swoid IS NOT NULL THEN 1 ELSE 0 END) as total_with_swoid'),
            DB::raw('SUM(CASE WHEN brideinfos.user_id NOT IN (SELECT user_id FROM cmp.attachments) THEN 1 ELSE 0 END) as incomplete_attachment'),
            DB::raw('SUM(CASE WHEN brideinfos.user_id IN (SELECT user_id FROM cmp.attachments) THEN 1 ELSE 0 END) as complete_attachment')
        )
        ->leftJoin('users', 'users.district', '=', 'districts.id')
        ->leftJoin('brideinfos', function($join) {
            $join->on('brideinfos.user_id', '=', 'users.id')
                 ->whereNotNull('brideinfos.confirmation'); // Corrected `wherenotNull` to `whereNotNull`
        })
        ->groupBy('districts.name')
        ->get();

// dd($districtsCount);
        $districtsData = [];
        foreach ($districtsCount as $row) {
            $districtsData[] = [
                'district_name' => $row->district_name,
                'total_applicants' => $row->total_applicants,
                'total_with_swoid' => $row->total_with_swoid,
                'incomplete_attachment' => $row->incomplete_attachment,
                'complete_attachment' => $row->complete_attachment
            ];
        }

        return view('dashboard.adminviewapplicants', compact('districtsData'));
    }


}
