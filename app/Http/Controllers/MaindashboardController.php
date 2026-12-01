<?php

namespace App\Http\Controllers;

use Validator, Redirect, Response, File, DB, Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Http;
use App\Models\User;
use App\Models\Pwdpinfo;
use App\Models\Province;
use App\Models\Appointment;
use App\Models\Docform;
use App\Models\Docprofile;
use App\Models\Bdistrict;
use App\Models\Mboard;
use App\Models\Jobquota;
use App\Models\Department;
use App\Models\Subdepartment;
use App\Models\Mso_type;
use App\Models\Pwddesignation;
use App\Models\JobpostName;
use Illuminate\Support\Facades\Cache;

use App\Models\Typeofd;
use App\Models\Natureofd;
use App\Models\Causeofd;
use App\Models\Assessmentreport;
use App\Models\Prothesis;
use App\Models\Mequip;
use App\Models\Establishment;
use App\Models\Nature;
use App\Models\Cause;
use App\Models\Funds;
use App\Models\HcAccounts;
use Illuminate\Http\Request;
use App\Models\Nasheman;
use Carbon\Carbon;
use PDF;


class MaindashboardController extends Controller
{
  public function pwdstats(Request $request)
  {
    $data                               = [];
    $complaintdata                      = [];

    $response = Http::get('https://complaint-swbm-mis.punjab.gov.pk/api/sourcecomplaints/1');
    if ($response->successful()) {
      $complaint = $response->json();
      $complaintdata['complaint_total']    = $complaint['total'];
      $complaintdata['complaint_pending']  = $complaint['pending'];
      $complaintdata['complaint_l1']  = $complaint['L1'];
      $complaintdata['complaint_l2']  = $complaint['L2'];
      $complaintdata['complaint_resolved'] = $complaint['resolved'];
    } else {
      $complaintdata['complaint_total']    = '-';
      $complaintdata['complaint_pending']  = '-';
      $complaintdata['complaint_l1']  = '0';
      $complaintdata['complaint_l2']  = '0';
      $complaintdata['complaint_resolved'] = '-';
    }

    $app_summary                        = DB::table('app_summary')->select(
      DB::raw('SUM(Loggedin) as Loggedin'),
      DB::raw('SUM(Registered) as Registered'),
      DB::raw('SUM(Pwdpinfos) as Pwdpinfos'),
      DB::raw('SUM(Appointments) as Appointments'),
      DB::raw('SUM(NashemanRequests) as NashemanRequests'),
      DB::raw('SUM(Reassessments) as Reassessments'),
      DB::raw('SUM(DRTCrequests) as DRTCrequests'),
      DB::raw('SUM(UpdateInfos) as UpdateInfos')
    )->first();
    // data for information of old record
    $data['total_genders']              = DB::select('SELECT * FROM `total_gender`')[0]->total_gender;

    $data['docforms']                   = Type::select('name')->get();
    $olddata_all                        = DB::SELECT("SELECT * FROM olddata_total");
    $queryResult                        = DB::select("SELECT * FROM pwd_regn");
    $querytotal                         = DB::select("SELECT * FROM pwd_totalregn");
    $queryregtocerti                    = DB::select("SELECT * FROM pwd_registerto_certified");
    $data                               = (array) reset($olddata_all);
    $data                               = array_merge($data, (array) reset($queryResult));
    $data                               = array_merge($data, (array) reset($querytotal));
    $data                               = array_merge($data, (array) reset($queryregtocerti));
    $data['total_hearing']              = $data['hearing_new'] + $data['hearing_new_2'];
    $data['total_physical']             = $data['physical_new'] + $data['physical_new_1'];
    $data['total_others_skin']          = DB::select('SELECT COUNT(typeofd) As total_visual
                                              FROM `docforms`
                                              LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
                                              LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
                                              WHERE assessmentreports.regn !="" AND docforms.created_at > 2022-02-25 AND docforms.typeofd = 8');

    $data['total_others_hemophilia']    = DB::select('SELECT COUNT(typeofd) As total_visual
                                              FROM `docforms`
                                              LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
                                              LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
                                              WHERE assessmentreports.regn !="" AND  docforms.typeofd = 3');

    $data['total_other_medical']        = DB::select('SELECT COUNT(typeofd) As total_visual
                                              FROM `docforms` LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
                                              WHERE assessmentreports.regn !="" AND docforms.created_at > 2022-02-25 AND docforms.typeofd = 5');

    $data['total_others']               =  $data['total_others_skin'][0]->total_visual + $data['total_others_hemophilia'][0]->total_visual  + $data['total_other_medical'][0]->total_visual;
    $data['pmtscore']                   = DB::select('SELECT
      COUNT(DISTINCT CASE
              WHEN assessmentreports.regn IS NOT NULL
                  AND pmtscore IS NOT NULL
                  AND assessmentreports.fittowork = "Yes"
                  AND docforms.pwdpinfos_id IN (SELECT pwdpinfos_id FROM assessmentreports)
                  THEN assessmentreports.id
              END) AS pmtscorefityes,

      COUNT(DISTINCT CASE
              WHEN assessmentreports.regn IS NOT NULL
                  AND pmtscore IS NOT NULL
                  AND assessmentreports.fittowork = "No"
                  AND docforms.pwdpinfos_id IN (SELECT pwdpinfos_id FROM assessmentreports)
                  THEN assessmentreports.id
              END) AS pmtscorefitno,

      COUNT(DISTINCT CASE
              WHEN assessmentreports.regn IS NOT NULL
                  AND pmtscore IS NOT NULL
                  AND ((assessmentreports.fittowork IS NULL) OR (assessmentreports.fittowork NOT IN ("Yes", "No")))
                  AND docforms.pwdpinfos_id IN (SELECT pwdpinfos_id FROM assessmentreports)
                  THEN assessmentreports.id
              END) AS pmtscorefitnull
      FROM docforms
      LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
      LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id;
      ');
    $data['pwdsignin'] = DB::select('SELECT
                              COUNT(DISTINCT CASE
                                      WHEN
                                        DATE(users.created_at) >=  "2024-05-02"
                                      THEN users.id
                                    END) AS signup_pwd
                      FROM users');
    $data['pwdcertified'] = DB::select('SELECT
                       COUNT(DISTINCT CASE
                       WHEN DATE(users.created_at) >=  "2024-05-02"
                          AND  assessmentreports.regn IS NOT NULL
                          AND docforms.pwdpinfos_id IN (SELECT pwdpinfos_id FROM assessmentreports)
                          THEN assessmentreports.id
                        END) AS certified_pwd
                        FROM docforms
                        LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
                        LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id
                        LEFT JOIN users ON pwdpinfos.user_id = users.id');

    $data['pwd'] = DB::select('SELECT
            COUNT(DISTINCT CASE
              WHEN
                (appphone is not null OR appimage IS NOT NULL OR apptaddress IS NOT NULL)
                AND DATE(users.created_at) >= "2024-05-02"
              THEN updateddetails.id
            END) AS update_pwd1,
            COUNT(CASE
              WHEN
               DATE(updateddetails.created_at) >=  "2024-05-02"
              THEN updateddetails.id
            END) AS update_pwd2,
            COUNT(DISTINCT  CASE
      WHEN
      DATE(updateddetails.created_at) >=  "2024-05-02"
      THEN updateddetails.pwdpinfo_id 
      END) AS asupdate_pwd,
            COUNT(CASE
              WHEN approval = "1"
              AND DATE(updateddetails.created_at) >=  "2024-05-02"
              THEN updateddetails.id
            END) AS ddapproved_pwd,
            COUNT(CASE
              WHEN approval = "0"
              AND DATE(updateddetails.created_at) >=  "2024-05-02"
              THEN updateddetails.id
            END) AS ddrejected_pwd,
            COUNT(CASE
              WHEN approval IS NULL
              AND DATE(updateddetails.created_at) >=  "2024-05-02"
              THEN updateddetails.id
            END) AS ddpending_pwd,
            COUNT(CASE
              WHEN
               DATE(updateddetails.created_at) >=  "2024-05-02"
              THEN updateddetails.id
            END) AS ddtotal_pwd
          FROM updateddetails
          LEFT JOIN pwdpinfos ON pwdpinfos.id = updateddetails.pwdpinfo_id
          LEFT JOIN users ON pwdpinfos.user_id = users.id;
      ');
    return view('Director.pwdstatsdashboard', compact('app_summary', 'complaintdata'), $data);
  }
  public function pwdstatsdashboard(Request $request)
  {
    return view('Director.mainstatsdashboard');
  }

  protected function livedbytype(Request $request)
  {
    $data                               = [];
    $queryregtocerti                    = DB::select("SELECT * FROM pwd_registerto_certified");
    $data                               = array_merge($data, (array) reset($queryregtocerti));
    return response()->json($data);
  }
  protected function pwd_regn(Request $request)
  {
    $data                    = [];
    $query                   = DB::select("SELECT * FROM pwd_regn");
    $data                    = array_merge($data, (array) reset($query));
    return response()->json($data);
  }
  protected function pwd_totalregn(Request $request)
  {
    $data                    = [];
    $query                   = DB::select("SELECT * FROM pwd_totalregn");
    $data                    = array_merge($data, (array) reset($query));
    return response()->json($data);
  }
  protected function pwd_appsummary(Request $request)
  {
    $data                    = [];
    $query                   = DB::select("
                                            SELECT
                                                SUM(Loggedin) as Loggedin,
                                                SUM(Registered) as Registered,
                                                SUM(Pwdpinfos) as Pwdpinfos,
                                                SUM(Appointments) as Appointments,
                                                SUM(NashemanRequests) as NashemanRequests,
                                                SUM(Reassessments) as Reassessments,
                                                SUM(DRTCrequests) as DRTCrequests,
                                                SUM(UpdateInfos) as UpdateInfos
                                            FROM app_summary
                                        ");
    $data                    = array_merge($data, (array) reset($query));
    return response()->json($data);
  }
  protected function pwd_pmt(Request $request)
  {
    $data                   = [];
    $query                  = DB::select("
                              SELECT
                                  COUNT(DISTINCT (CASE
                                      WHEN assessmentreports.fittowork LIKE 'NO' THEN pwdpinfos.id
                                  END)) AS pmtscorefitno,
                                  COUNT(DISTINCT (CASE
                                      WHEN assessmentreports.fittowork LIKE 'Yes' THEN pwdpinfos.id
                                  END)) AS pmtscorefityes,
                                  COUNT(DISTINCT (CASE
                                      WHEN assessmentreports.fittowork IS NULL OR assessmentreports.fittowork NOT IN ('Yes', 'No') THEN pwdpinfos.id
                                  END)) AS pmtscorefitnull
                              FROM pwdpinfos
                              JOIN assessmentreports ON assessmentreports.pwdpinfos_id = pwdpinfos.id
                              JOIN docforms ON docforms.pwdpinfos_id = pwdpinfos.id
                              JOIN users ON users.id = pwdpinfos.user_id
                              WHERE assessmentreports.regn IS NOT NULL
                              AND pwdpinfos.pmtscore IS NOT NULL
                              AND pwdpinfos.pmtscore <> 0
                          ");

    $data                    = array_merge($data, (array) reset($query));
    return response()->json($data);
  }
  protected function pwd_signup(Request $request)
  {
    $data                    = [];
    $query                   = DB::select('SELECT
                                 COUNT(DISTINCT CASE
                                    WHEN
                                      DATE(users.created_at) >=  "2024-05-02"
                                    THEN users.id
                                  END) AS signup_pwd
                                FROM users');
    $data                    = array_merge($data, (array) reset($query));
    return response()->json($data);
  }
  protected function pwd_update(Request $request)
  {
    $data                    = [];
    $query                   = DB::select('SELECT
                                COUNT(DISTINCT CASE
                                  WHEN
                                    (appphone is not null OR appimage IS NOT NULL OR apptaddress IS NOT NULL)
                                    AND DATE(users.created_at) >= "2024-05-02"
                                  THEN updateddetails.id
                                END) AS update_pwd1,
                                COUNT(CASE
                                  WHEN
                                  DATE(updateddetails.created_at) >=  "2024-05-02"
                                  THEN updateddetails.id
                                END) AS update_pwd2,
                                COUNT(DISTINCT  CASE
      WHEN
      DATE(updateddetails.created_at) >=  "2024-05-02"
      THEN updateddetails.pwdpinfo_id 
      END) AS asupdate_pwd,
                                COUNT(CASE
                                  WHEN approval = "1"
                                  AND DATE(updateddetails.created_at) >=  "2024-05-02"
                                  THEN updateddetails.id
                                END) AS ddapproved_pwd,
                                COUNT(CASE
                                  WHEN approval = "0"
                                  AND DATE(updateddetails.created_at) >=  "2024-05-02"
                                  THEN updateddetails.id
                                END) AS ddrejected_pwd,
                                COUNT(CASE
                                  WHEN approval IS NULL
                                  AND DATE(updateddetails.created_at) >=  "2024-05-02"
                                  THEN updateddetails.id
                                END) AS ddpending_pwd,
                                COUNT(CASE
                                  WHEN
                                  DATE(updateddetails.created_at) >=  "2024-05-02"
                                  THEN updateddetails.id
                                END) AS ddtotal_pwd
                              FROM updateddetails
                              LEFT JOIN pwdpinfos ON pwdpinfos.id = updateddetails.pwdpinfo_id
                              LEFT JOIN users ON pwdpinfos.user_id = users.id;
                            ');
    $data                    = array_merge($data, (array) reset($query));
    return response()->json($data);
  }
  protected function pwd_certified(Request $request)
  {
    $data                    = [];
    $query                   = DB::select('SELECT
                                COUNT(DISTINCT CASE
                                WHEN DATE(users.created_at) >=  "2024-05-02"
                                  AND  assessmentreports.regn IS NOT NULL
                                  AND docforms.pwdpinfos_id IN (SELECT pwdpinfos_id FROM assessmentreports)
                                  THEN assessmentreports.id
                                END) AS certified_pwd
                                FROM docforms
                                LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
                                LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id
                                LEFT JOIN users ON pwdpinfos.user_id = users.id');
    $data                    = array_merge($data, (array) reset($query));
    return response()->json($data);
  }
  protected function pwd_totalhemophilia(Request $request)
  {
    $data                    = [];
    $query                   =  DB::select('SELECT COUNT(typeofd) As pwd_totalhemophilia
        FROM `docforms`
        LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
        WHERE assessmentreports.regn !="" AND  docforms.typeofd = 3');
    $data                    = array_merge($data, (array) reset($query));
    return response()->json($data);
  }
  protected function pwd_complaint(Request $request)
  {
    $data                    = [];
    $response = Http::get('https://complaint-swbm-mis.punjab.gov.pk/api/sourcecomplaints/1');
    if ($response->successful()) {
      $complaint = $response->json();
      $data['complaint_total']    = $complaint['total'];
      $data['complaint_pending']  = $complaint['pending'];
      $data['complaint_l1']       = $complaint['L1'];
      $data['complaint_l2']       = $complaint['L2'];
      $data['complaint_resolved'] = $complaint['resolved'];
    } else {
      $data['complaint_total']    = '0';
      $data['complaint_pending']  = '0';
      $data['complaint_l1']       = '0';
      $data['complaint_l2']       = '0';
      $data['complaint_resolved'] = '0';
    }
    return response()->json($data);
  }
  public function pwdstatsprogressloading(Request $request)
  {
    return view('Director.pwdprogessloadingstatsdashboard');
  }
  public function index123(Request $request)
  {
    $assistiveDevicesCount = DB::select("
            WITH DeviceMapping AS (
    SELECT
        assistive_device,
        CASE
            WHEN hp.name LIKE '%Wheelchair%' THEN 'Wheelchair'

            ELSE hp.name
        END AS standardized_device_name
    FROM
        hc_verifier hcv
    LEFT JOIN
        hc_protheses hp ON hcv.assistive_device = hp.id
    WHERE
        hcv.assistive_device IS NOT NULL
        AND hcv.verification_status IN ('Verified', 'In Progress')
        AND hcv.assistive_device NOT IN ('84', '85', '86', '87', '88', '89', '90', '91', '92')
    GROUP BY
        assistive_device, standardized_device_name
),
DeviceCounts AS (
    SELECT
        COALESCE(dm.standardized_device_name, 'Other') AS device_name,
        COUNT(hcv.id) AS device_count
    FROM
        hc_verifier hcv
    LEFT JOIN
        DeviceMapping dm ON hcv.assistive_device = dm.assistive_device
    WHERE
        hcv.verification_status IN ('Verified', 'In Progress')
          AND hcv.assistive_device NOT IN ('84', '85', '86', '87', '88', '89', '90', '91', '92')
    GROUP BY
        COALESCE(dm.standardized_device_name, 'Other')
),
TopDevices AS (
    SELECT
        device_name,
        device_count
    FROM
        DeviceCounts
    ORDER BY
        device_count DESC
    LIMIT 3
),
OtherDevices AS (
    SELECT
        'Other' AS device_name,
        SUM(device_count) AS device_count
    FROM
        DeviceCounts
    WHERE
        device_name NOT IN (SELECT device_name FROM TopDevices)
),
TotalCounts AS (
    SELECT
        device_name,
        device_count
    FROM
        TopDevices
    UNION ALL
    SELECT
        device_name,
        device_count
    FROM
        OtherDevices
    UNION ALL
    SELECT
        'Total',
        SUM(device_count)
    FROM
        DeviceCounts
)
SELECT
    device_name,
    device_count
FROM
    TotalCounts
ORDER BY
    CASE
        WHEN device_name = 'Total' THEN 2
        ELSE 1
    END,
    device_count DESC;
      ");
      // $assistiveDevicesCount[$i]->device_count
      $accountCreatedPWDs = DB::select("SELECT  COUNT(hc_accounts.id) AS BOP_AccountCreatedPWDs
                                             FROM hc_accounts
                                             where account_no is not null
                                             and pwdpinfos_id in (select pwdpinfos_id from fund_transactions)
                                      ");
       $forwardPWDs       = DB::select("SELECT count(*) as BOP_ForwardPWDs
                                    from fund_transactions
                                    inner join assessmentreports on assessmentreports.pwdpinfos_id = fund_transactions.pwdpinfos_id
                                    where fittowork = 'No' and regdep like 'D%'");
        $hcbop = [
        (object)[
          'BOP_AccountCreatedPWDs' => $accountCreatedPWDs[0]->BOP_AccountCreatedPWDs,
          'BOP_ForwardPWDs' => $forwardPWDs[0]->BOP_ForwardPWDs
        ]
      ];
    return view('Director.maindashboard123', [
      'assistiveDevicesCount' => $assistiveDevicesCount,
      'hcbop' => $hcbop,
    ]);
  }


// public function index(Request $request)
// {
//     return view ('Director.maindashboard');
// }

  public function index(Request $request)
  {
    // return view('Director.maindashboard-temp');

    ini_set('max_execution_time', 0);

// takes 0.2759 seconds.
    $assistiveDevicesCount = DB::select("
            WITH DeviceMapping AS (
    SELECT
        assistive_device,
        CASE
            WHEN hp.name LIKE '%Wheelchair%' THEN 'Wheelchair'

            ELSE hp.name
        END AS standardized_device_name
    FROM
        hc_verifier hcv
    LEFT JOIN
        hc_protheses hp ON hcv.assistive_device = hp.id
    WHERE
        hcv.assistive_device IS NOT NULL
        AND hcv.verification_status IN ('Verified', 'In Progress')
        AND hcv.assistive_device NOT IN ('84', '85', '86', '87', '88', '89', '90', '91', '92')
    GROUP BY
        assistive_device, standardized_device_name
),
DeviceCounts AS (
    SELECT
        COALESCE(dm.standardized_device_name, 'Other') AS device_name,
        COUNT(hcv.id) AS device_count
    FROM
        hc_verifier hcv
    LEFT JOIN
        DeviceMapping dm ON hcv.assistive_device = dm.assistive_device
    WHERE
        hcv.verification_status IN ('Verified', 'In Progress')
          AND hcv.assistive_device NOT IN ('84', '85', '86', '87', '88', '89', '90', '91', '92')
    GROUP BY
        COALESCE(dm.standardized_device_name, 'Other')
),
TopDevices AS (
    SELECT
        device_name,
        device_count
    FROM
        DeviceCounts
    ORDER BY
        device_count DESC
    LIMIT 3
),
OtherDevices AS (
    SELECT
        'Other' AS device_name,
        SUM(device_count) AS device_count
    FROM
        DeviceCounts
    WHERE
        device_name NOT IN (SELECT device_name FROM TopDevices)
),
TotalCounts AS (
    SELECT
        device_name,
        device_count
    FROM
        TopDevices
    UNION ALL
    SELECT
        device_name,
        device_count
    FROM
        OtherDevices
    UNION ALL
    SELECT
        'Total',
        SUM(device_count)
    FROM
        DeviceCounts
)
SELECT
    device_name,
    device_count
FROM
    TotalCounts
ORDER BY
    CASE
        WHEN device_name = 'Total' THEN 2
        ELSE 1
    END,
    device_count DESC;
      ");
    // $assistiveDevicesCount[$i]->device_count

    // takes 0.4654 seconds.
    $accountCreatedPWDs = DB::select("SELECT  COUNT(hc_accounts.id) AS BOP_AccountCreatedPWDs
                                             FROM hc_accounts
                                             where account_no is not null
                                             and pwdpinfos_id in (select pwdpinfos_id from fund_transactions)
                                      ");


// takes 1.2725 seconds.

     $batch1Acc = DB::select("SELECT COUNT(DISTINCT hc_accounts.id) AS BOP_AccountCreatedPWDs
FROM hc_accounts
LEFT JOIN himmatcards
    ON himmatcards.pwdpinfos_id = hc_accounts.pwdpinfos_id
   AND himmatcards.soft_del IS NULL
WHERE account_no IS NOT NULL
  AND hc_accounts.pwdpinfos_id IN (SELECT pwdpinfos_id FROM fund_transactions)
  AND hc_accounts.batch_no = 'Batch-1'
  AND trans_send LIKE '%t1%'
     ");

// take 1.1921 seconds.

     $batch2Acc = DB::select("SELECT COUNT(hc_accounts.id) AS count
FROM hc_accounts
LEFT JOIN himmatcards
  ON himmatcards.pwdpinfos_id = hc_accounts.pwdpinfos_id
 AND himmatcards.soft_del IS NULL
LEFT JOIN hcbop_registrations
  ON hcbop_registrations.pwdpinfos_id = hc_accounts.pwdpinfos_id
 AND hcbop_registrations.temp_block IS NULL
WHERE account_no IS NOT NULL
  AND hc_accounts.pwdpinfos_id IN (SELECT pwdpinfos_id FROM fund_transactions)
   and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')
  AND hc_accounts.batch_no = 'Batch-2'
  AND trans_send LIKE '%t1%'
     ");



     $batch3Acc = DB::select("SELECT COUNT(hc_accounts.id) AS count
     FROM hc_accounts
     LEFT JOIN himmatcards ON himmatcards.pwdpinfos_id = hc_accounts.pwdpinfos_id
     LEFT JOIN hcbop_registrations ON hcbop_registrations.pwdpinfos_id = hc_accounts.pwdpinfos_id
     WHERE account_no IS NOT NULL
     AND hc_accounts.pwdpinfos_id IN (SELECT pwdpinfos_id FROM fund_transactions)
     AND hc_accounts.batch_no = 'Batch-3'
     AND himmatcards.soft_del IS NULL
     AND hcbop_registrations.temp_block IS NULL
 ");
     $batch3BAcc = DB::select("SELECT COUNT(hc_accounts.id) AS count
     FROM hc_accounts
     LEFT JOIN himmatcards ON himmatcards.pwdpinfos_id = hc_accounts.pwdpinfos_id
     LEFT JOIN hcbop_registrations ON hcbop_registrations.pwdpinfos_id = hc_accounts.pwdpinfos_id
     WHERE account_no IS NOT NULL
     AND hc_accounts.pwdpinfos_id IN (SELECT pwdpinfos_id FROM fund_transactions)
     AND hc_accounts.batch_no = 'Batch-3-B'
     AND himmatcards.soft_del IS NULL
     AND hcbop_registrations.temp_block IS NULL
 ");
     $blocked = DB::select("SELECT COUNT(hc_accounts.id) AS count
         FROM hc_accounts
         LEFT JOIN himmatcards ON himmatcards.pwdpinfos_id = hc_accounts.pwdpinfos_id
         LEFT JOIN hcbop_registrations ON hcbop_registrations.pwdpinfos_id = hc_accounts.pwdpinfos_id
         WHERE account_no IS NOT NULL
         AND hc_accounts.pwdpinfos_id IN (SELECT pwdpinfos_id FROM fund_transactions)
         AND hc_accounts.batch_no != 'Batch-1'
         AND himmatcards.soft_del IS NULL
         AND hcbop_registrations.temp_block IS NOT NULL
     ");

     $forwardPWDs = DB::select("
     SELECT COUNT(DISTINCT cnic) as BOP_ForwardPWDs
     FROM hcbop_responses
     ");

    // $forwardPWDs       = DB::select("SELECT count(*) as BOP_ForwardPWDs
    //                                 from fund_transactions
    //                                 inner join assessmentreports on assessmentreports.pwdpinfos_id = fund_transactions.pwdpinfos_id
    //                                 where fittowork = 'No' and regdep like 'D%'");

    $CardRe           = DB::select("SELECT  COUNT(hc_accounts.id) AS bopcardreceived_HC
                                    FROM pwd.hc_accounts
                                    where card_no = 'yes'
                                    and pwdpinfos_id in (select pwdpinfos_id from hcboptrans_responses)
                                  ");
    $fundallocatedpwds = DB::table('hcbop_topups')->where('director_verification', '1')->count();

    $fundPWDs = 10500 * $fundallocatedpwds;


    // $fundPWDs = Funds::orderBy('id', 'desc')->first();

    $batch1 = DB::select("
        SELECT cr_count AS bvs
        FROM debit_batch1_summary
        WHERE batch_no = 'Batch-1' AND transaction_type = 't1'
    ");

$data1 = DB::select("
    SELECT transaction_type, cr_count 
    FROM debit_batch2_summary
    WHERE batch_no = 'Batch-2'
    ORDER BY id
");

$subquery = $data1[0]->cr_count ?? 0;
// DB::SELECT("WITH valid_accounts AS (
//               SELECT ha.account_no, ha.pwdpinfos_id
//               FROM hc_accounts ha
//               JOIN hcboptrans_responses htr 
//                   ON ha.pwdpinfos_id = htr.pwdpinfos_id
//               WHERE
//                   ha.batch_no = 'Batch-2'
//                   AND trans_send LIKE '%t1%'
//                   AND htr.responseCode = '200'
//                   AND htr.created_at >= '2024-08-01 00:00:00'
//                   AND htr.pwdpinfos_id IN (
//                       SELECT pwdpinfos_id 
//                       FROM hcbop_topups 
//                       WHERE verification_date IS NOT NULL
//                         AND soft_del IS NULL
//                   )
//                   AND ha.registrations_id NOT IN (
//                       SELECT id 
//                       FROM hcbop_registrations 
//                       WHERE temp_block LIKE 'Blocked Debit%'
//                   )
//           ),
//           last_debits AS (
//               SELECT
//                   Accountnumber,
//                   MAX(adate) AS last_entry_date
//               FROM pwd.account_transactions
//               WHERE transactiontype = 'debit'
//                 AND (transaction_code != 'BLB' OR transaction_code IS NULL)
//               GROUP BY Accountnumber
//           )

//           SELECT
//               CASE
//                   WHEN COUNT(DISTINCT pwdpinfos_id) > 25000 THEN 25000
//                   ELSE COUNT(DISTINCT pwdpinfos_id)
//               END AS limited_count
//           FROM (

//               SELECT va.pwdpinfos_id
//               FROM pwd.account_transactions t
//               JOIN last_debits s 
//                   ON t.Accountnumber = s.Accountnumber
//                 AND t.adate = s.last_entry_date
//               JOIN valid_accounts va 
//                   ON t.Accountnumber = va.account_no
//               WHERE t.transactiontype = 'debit'

//               UNION ALL

            
//               SELECT 157661

//           )x");
 $batch3 = DB::select("
        SELECT cr_count AS bvs
        FROM debit_batch3_summary
        WHERE batch_no = 'Batch-3' AND transaction_type = 't1'
    ");

 $batch3B = DB::select("
        SELECT cr_count AS bvs
        FROM debit_batch3b_summary
        WHERE batch_no = 'Batch-3-B' AND transaction_type = 't1'
    ");


$bvs = $batch1[0]->bvs + $subquery+$batch3[0]->bvs+$batch3B[0]->bvs ;

$genderStatsBOPAccounts = DB::select("
    SELECT
        pwdpinfos.gender,
        COUNT(hc_accounts.id) AS count
    FROM
        hc_accounts
    LEFT JOIN
        pwdpinfos ON hc_accounts.pwdpinfos_id = pwdpinfos.id
    WHERE
        account_no IS NOT NULL
        AND hc_accounts.pwdpinfos_id IN (SELECT pwdpinfos_id FROM fund_transactions)
    GROUP BY
        pwdpinfos.gender
");

$genderStatsTransactions = DB::select("
    SELECT
        pwdpinfos.gender,
        COUNT(account_transactions.id) AS count
    FROM
        account_transactions
        left join hc_accounts on hc_accounts.id = account_transactions.hc_account_id
    LEFT JOIN
        pwdpinfos ON pwdpinfos.id = hc_accounts.pwdpinfos_id
    WHERE
        account_transactions.transactiontype like 'debit'
    GROUP BY
        pwdpinfos.gender
");
try {
    $batch2g = DB::select("SELECT COUNT(pwdpinfos_id) AS bvs from hc_guardian_topup where pwdpinfos_id in (select pwdpinfos_id from pwd.hcboptrans_responses where responseCode = '200')");
} catch (\Throwable $e) {
    $batch2g = [(object)['bvs' => 0]];
}
$batch1Count = $batch1[0]->bvs ?? 0;
$batch2Count = $subquery ?? 0;
$batch3Count = $batch3[0]->bvs ?? 0;
$batch3BCount = $batch3B[0]->bvs ?? 0;
$totalCount  = $batch1Count + $batch2Count + $batch3Count+ $batch3BCount;
$batch1AccCount = $batch1Acc[0]->BOP_AccountCreatedPWDs ?? 0;
$batch2AccCount = $batch2Acc[0]->count ?? 0;
$batch3AccCount = $batch3Acc[0]->count ?? 0;
$batch3BAccCount = $batch3BAcc[0]->count ?? 0;

$blockedCount = $blocked[0]->count ?? 0;

    $hcbop = [
      (object)[
        'BOP_AccountCreatedPWDs'  => $accountCreatedPWDs[0]->BOP_AccountCreatedPWDs,
        'BOP_ForwardPWDs'         => $forwardPWDs[0]->BOP_ForwardPWDs,
        'BOP_CardPWDs'            => $CardRe[0]->bopcardreceived_HC,
        'Transaction' => $bvs,
        'Batch1Count' => $batch1Count,
        'Batch2Count' => $batch2Count,
        'Batch3Count' => $batch3Count,
        'Batch3BCount' => $batch3BCount,
        'totalCount' => $totalCount,
        'Batch2gCount'=>$batch2g[0]->bvs,

      ]
    ];
        $crb2trans1 = DB::select("
    SELECT 25000 AS cr
");
    //     DB::select("SELECT  count(distinct hc_accounts.pwdpinfos_id ) as cr FROM pwd.hcbop_topups
    //     inner join hcboptrans_responses  on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
    //     left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
    //     -- left join hcbop_registrations on hc_accounts.registrations_id = hcbop_registrations.id
    //     WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t1%'
    //     AND  hcboptrans_responses.responseCode = '200'
    //     -- and hcbop_registrations.temp_block  like 'Blocked Debit%'
    //      and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')
    //      AND
    //       hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where verification_date is not null)
    //       and hcboptrans_responses.created_at >= '2024-08-01 00:00:00'
    //   ");
 $crb2trans2 = DB::select("
    SELECT 25000 AS cr
");
//  DB::select("SELECT  count(distinct hcbop_topups.pwdpinfos_id) as cr FROM pwd.hcbop_topups
//  inner join hcboptrans_responses  on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
//  left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
// left join hcbop_stats on hc_accounts.pwdpinfos_id = hcbop_stats.pwdpinfos_id
//  WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t2%' and hcbop_topups.soft_del is null
//  AND  hcboptrans_responses.responseCode = '200'
//  and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')and
// hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions2 is not null)
// and hcboptrans_responses.created_at >= '2025-03-28 00:00:00'");
$crb2trans3 = DB::select("
    SELECT 25000 AS cr
");
// DB::select("SELECT  count(distinct hcbop_topups.pwdpinfos_id) as cr FROM pwd.hcbop_topups
//  inner join hcboptrans_responses  on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
//  left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
// left join hcbop_stats on hc_accounts.pwdpinfos_id = hcbop_stats.pwdpinfos_id
//  WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t3%' and hcbop_topups.soft_del is null
//  AND  hcboptrans_responses.responseCode = '200'
//  and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')and hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions3 is not null)
// and hcboptrans_responses.created_at >= '2025-05-19 00:00:00'");
$crb2trans4 = DB::select("
    SELECT 25000 AS cr
");
// DB::select("SELECT  count(distinct hcbop_topups.pwdpinfos_id) as cr FROM pwd.hcbop_topups
//  inner join hcboptrans_responses  on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
//  left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
// left join hcbop_stats on hc_accounts.pwdpinfos_id = hcbop_stats.pwdpinfos_id
//  WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t4%' and hcbop_topups.soft_del is null
//  AND  hcboptrans_responses.responseCode = '200'
//  and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')and hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions4 is not null)
// and hcboptrans_responses.created_at >= '2025-10-09 00:00:00'");
$crb2trans5 = DB::select("
    SELECT 25000 AS cr
");
// DB::select("SELECT  count(distinct hcbop_topups.pwdpinfos_id) as cr FROM pwd.hcbop_topups
//  inner join hcboptrans_responses  on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
//  left join hc_accounts on hc_accounts.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
// left join hcbop_stats on hc_accounts.pwdpinfos_id = hcbop_stats.pwdpinfos_id
//  WHERE batch_no = 'Batch-2' AND trans_send LIKE '%t5%' and hcbop_topups.soft_del is null
//  AND  hcboptrans_responses.responseCode = '200'
//  and hc_accounts.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%')and hcboptrans_responses.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions5 is not null)
// and hcboptrans_responses.created_at >= '2026-01-01 00:00:00'");
$data = DB::select("
    SELECT transaction_type, cr_count 
    FROM cr_batch_summary
    WHERE batch_no = 'Batch-2'
    ORDER BY id
");
$crb2trans1 = $data[0]->cr_count ?? 0;
$crb2trans2 = $data[1]->cr_count ?? 0;
$crb2trans3 = $data[2]->cr_count ?? 0;
$crb2trans4 = $data[3]->cr_count ?? 0;
$crb2trans5 = $data[4]->cr_count ?? 0;
$crb2trans6 = $data[5]->cr_count ?? 0;
$crb2trans7 = $data[6]->cr_count ?? 0;
$crb2trans8 = $data[7]->cr_count ?? 0;
$db2trans2 = DB::select("
    SELECT 25000 AS c
");
// DB::select("
// WITH valid_accounts AS (
//     SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
//     FROM hc_accounts ha
//     JOIN hcboptrans_responses htr
//         ON ha.pwdpinfos_id = htr.pwdpinfos_id
//     WHERE ha.batch_no = 'Batch-2' AND trans_send LIKE '%t2%'
//       AND
//       htr.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions2 is not null)
//       and htr.created_at >= '2025-03-28 00:00:00' and htr.responseCode ='200'
//         AND ha.pwdpinfos_id IN (
//             SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL
//         )
//        and ha.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%'
//         )
// ), subquery AS (
//     SELECT
//         t.Accountnumber,
//         MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
//     FROM pwd.account_transactions t
//     JOIN valid_accounts va
//         ON t.Accountnumber = va.account_no
//     WHERE t.transactiontype = 'debit'
//     AND (transaction_code != 'BLB' OR transaction_code IS NULL)
//         AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at  -- Debit must be after created_at
//     GROUP BY t.Accountnumber
// )
// SELECT COUNT(DISTINCT va.pwdpinfos_id) + CASE WHEN 157661 IS NOT NULL THEN 1 ELSE 0 END AS c
// FROM pwd.account_transactions t
// JOIN subquery s
//     ON t.Accountnumber = s.Accountnumber
//     AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
// JOIN valid_accounts va
//     ON t.Accountnumber = va.account_no
// WHERE t.transactiontype='debit'
// ");
$db2trans3 = DB::select("
    SELECT 25000 AS c
");
//  DB::select("
// WITH valid_accounts AS (
//     SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
//     FROM hc_accounts ha
//     JOIN hcboptrans_responses htr
//         ON ha.pwdpinfos_id = htr.pwdpinfos_id
//     WHERE ha.batch_no = 'Batch-2' AND trans_send LIKE '%t3%'
//          AND
//       htr.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions3 is not null)
//       and htr.created_at >= '2025-05-19 00:00:00' and htr.responseCode ='200'
//         AND ha.pwdpinfos_id IN (
//             SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL
//         )
//        and ha.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%'
//         )
// ), subquery AS (
//     SELECT
//         t.Accountnumber,
//         MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
//     FROM pwd.account_transactions t
//     JOIN valid_accounts va
//         ON t.Accountnumber = va.account_no
//     WHERE t.transactiontype = 'debit'
//      AND (transaction_code != 'BLB' OR transaction_code IS NULL)
//         AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at  -- Debit must be after created_at
//     GROUP BY t.Accountnumber
// )
// SELECT COUNT(DISTINCT va.pwdpinfos_id) + CASE WHEN 157661 IS NOT NULL THEN 1 ELSE 0 END AS c
// FROM pwd.account_transactions t
// JOIN subquery s
//     ON t.Accountnumber = s.Accountnumber
//     AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
// JOIN valid_accounts va
//     ON t.Accountnumber = va.account_no
// WHERE t.transactiontype='debit';
// ");
$db2trans4  = DB::select("
    SELECT 25000 AS c
");

// DB::select("
// WITH valid_accounts AS (
//     SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
//     FROM hc_accounts ha
//     JOIN hcboptrans_responses htr
//         ON ha.pwdpinfos_id = htr.pwdpinfos_id
//     WHERE ha.batch_no = 'Batch-2' AND trans_send LIKE '%t4%'
//          AND
//       htr.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions4 is not null)
//       and htr.created_at >= '2025-10-09 00:00:00' and htr.responseCode ='200'
//         AND ha.pwdpinfos_id IN (
//             SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL
//         )
//        and ha.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%'
//         )
// ), subquery AS (
//     SELECT
//         t.Accountnumber,
//         MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
//     FROM pwd.account_transactions t
//     JOIN valid_accounts va
//         ON t.Accountnumber = va.account_no
//     WHERE t.transactiontype = 'debit'
//      AND (transaction_code != 'BLB' OR transaction_code IS NULL)
//         AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at  -- Debit must be after created_at
//     GROUP BY t.Accountnumber
// )
// SELECT COUNT(DISTINCT va.pwdpinfos_id) + CASE WHEN 157661 IS NOT NULL THEN 1 ELSE 0 END AS c
// FROM pwd.account_transactions t
// JOIN subquery s
//     ON t.Accountnumber = s.Accountnumber
//     AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
// JOIN valid_accounts va
//     ON t.Accountnumber = va.account_no
// WHERE t.transactiontype='debit';
// ");
$db2trans5  = DB::select("
    SELECT 25000 AS c
");
//  DB::select("
// WITH valid_accounts AS (
//     SELECT ha.account_no, ha.pwdpinfos_id, htr.created_at AS trans_created_at
//     FROM hc_accounts ha
//     JOIN hcboptrans_responses htr
//         ON ha.pwdpinfos_id = htr.pwdpinfos_id
//     WHERE ha.batch_no = 'Batch-2' AND trans_send LIKE '%t5%'
//          AND
//       htr.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where transactions5 is not null)
//       and htr.created_at >= '2026-01-01 00:00:00' and htr.responseCode ='200'
//         AND ha.pwdpinfos_id IN (
//             SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL
//         )
//        and ha.registrations_id not in (Select id from hcbop_registrations where temp_block  like 'Blocked Debit%'
//         )
// ), subquery AS (
//     SELECT
//         t.Accountnumber,
//         MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
//     FROM pwd.account_transactions t
//     JOIN valid_accounts va
//         ON t.Accountnumber = va.account_no
//     WHERE t.transactiontype = 'debit'
//      AND (transaction_code != 'BLB' OR transaction_code IS NULL)
//         AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > va.trans_created_at  -- Debit must be after created_at
//     GROUP BY t.Accountnumber
// )
// SELECT COUNT(DISTINCT va.pwdpinfos_id)  AS c
// FROM pwd.account_transactions t
// JOIN subquery s
//     ON t.Accountnumber = s.Accountnumber
//     AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = s.last_debit_date
// JOIN valid_accounts va
//     ON t.Accountnumber = va.account_no
// WHERE t.transactiontype='debit';
// ");

$db2trans2 = $data1[1]->cr_count ?? 0;
$db2trans3 = $data1[2]->cr_count ?? 0;
$db2trans4 = $data1[3]->cr_count ?? 0;
$db2trans5 = $data1[4]->cr_count ?? 0;
$db2trans6 = $data1[5]->cr_count ?? 0;
$db2trans7 = $data1[6]->cr_count ?? 0;
$db2trans8 = $data1[7]->cr_count ?? 0;

$rejectedtrans2 = DB::select("SELECT count(*) as bvs FROM hc_accounts
WHERE soft_del LIKE '%updated%' AND batch_no LIKE '%1%'");
$rejectedtrans2b2 = DB::select("SELECT count(*) as c FROM hc_accounts
WHERE soft_del = 'cnic updated' and  trans_issues = 't2'
AND batch_no LIKE '%2%'");

$rejectedtrans3b2 = DB::select("SELECT count(*) as c FROM hc_accounts
WHERE soft_del = 'cnic updated' and trans_issues in ('t2','t3')
AND batch_no LIKE '%2%'");
$rejectedtrans4b2 = DB::select("SELECT count(*) as c FROM hc_accounts
WHERE soft_del = 'cnic updated' and trans_issues in ('t2','t3','t4')
AND batch_no LIKE '%2%'");
$rejectedtrans5b2 = DB::select("SELECT count(*) as c FROM hc_accounts
WHERE soft_del = 'cnic updated' and trans_issues in ('t2','t3','t4','t5')
AND batch_no LIKE '%2%'");
$rejectedtrans6b2 = DB::select("SELECT count(*) as c FROM hc_accounts
WHERE soft_del = 'cnic updated' and trans_issues in ('t2','t3','t4','t5','t6')
AND batch_no LIKE '%2%'");
$rejectedtrans7b2 = DB::select("SELECT count(*) as c FROM hc_accounts
WHERE soft_del = 'cnic updated' and trans_issues in ('t2','t3','t4','t5','t6','t7')
AND batch_no LIKE '%2%'");
$rejectedtrans8b2 = DB::select("SELECT count(*) as c FROM hc_accounts
WHERE soft_del = 'cnic updated' and trans_issues in ('t2','t3','t4','t5','t6','t7','t8')
AND batch_no LIKE '%2%'");

    return view('Director.maindashboard', [
      'assistiveDevicesCount' => $assistiveDevicesCount,
      'hcbop' => $hcbop,
      'fundPWDs' => $fundPWDs,
      'batch1Acc' => $batch1AccCount,
      'batch2Acc' => $batch2AccCount,
      'batch3Acc' => $batch3AccCount,
      'batch3BAcc' => $batch3BAccCount,

      'blockedAcc' => $blockedCount,
      'Batch2gCount'=>$batch2g,
      'genderStatsTransactions'=>$genderStatsTransactions,
      'genderStatsBOPAccounts'=>$genderStatsBOPAccounts,
      'creditb2trans1'       =>$crb2trans1,
      'creditb2trans2'       =>$crb2trans2,
      'creditb2trans3'       =>$crb2trans3,
      'creditb2trans4'       =>$crb2trans4,
      'creditb2trans5'       =>$crb2trans5,
      'creditb2trans6'       =>$crb2trans6,
      'creditb2trans7'       =>$crb2trans7,
      'creditb2trans8'       =>$crb2trans8,

      'debit2trans2'=>$db2trans2,
      'debit2trans3'=>$db2trans3,
       'debit2trans4'=>$db2trans4,
       'debit2trans5'=>$db2trans5,
        'debit2trans6'=>$db2trans6,
        'debit2trans7'=>$db2trans7,
        'debit2trans8'=>$db2trans8,

      'rejectedtrans2b2'=>$rejectedtrans2b2,
      'rejectedtrans3b2'=>$rejectedtrans3b2,
      'rejectedtrans4b2'=>$rejectedtrans4b2,
      'rejectedtrans5b2'=>$rejectedtrans5b2,
      'rejectedtrans6b2'=>$rejectedtrans6b2,
      'rejectedtrans7b2'=>$rejectedtrans7b2,
      'rejectedtrans8b2'=>$rejectedtrans8b2,
    ]);

  }



// public function feedbackStats()
//     {
//         $feedbackStats = [];
//         $feedbackLabels = [];

//         // Cache the query for 10 minutes
//         $questions = Cache::remember('feedback_stats_questions', 600, function () {
//             return DB::table('hc_questions')
//                 ->select('id', 'name')
//                 ->get();
//         });

//         foreach ($questions as $question) {
//             $questionKey = 'A' . $question->id;
//             $answerOptions = DB::table('hc_answers')
//                 ->where('question_id', $question->id)
//                 ->select('id', 'name')
//                 ->get()
//                 ->pluck('name', 'id')
//                 ->toArray();

//             $stats = DB::table('hc_feedback')
//                 ->selectRaw("A{$question->id} as answer_id, COUNT(*) as count")
//                 ->groupBy("A{$question->id}")
//                 ->pluck('count', 'answer_id')
//                 ->toArray();

//             $labels = [];
//             $counts = [];
//             foreach ($answerOptions as $answerId => $answerName) {
//                 $labels[] = $answerName;
//                 $counts[] = $stats[$answerId] ?? 0;
//             }

//             $feedbackStats[$questionKey] = [
//                 'labels' => $labels,
//                 'counts' => $counts,
//                 'question' => $question->name,
//             ];
//             $feedbackLabels[$questionKey] = $labels;
//         }

//         // Debug: Log the data to verify
//         \Log::info('Feedback Stats:', ['feedbackStats' => $feedbackStats, 'feedbackLabels' => $feedbackLabels]);

//         return view('Director.feedbackstats', compact('feedbackStats', 'feedbackLabels'));
//     }

public function feedbackStats()
{
    $feedbackStats = [];
    $feedbackLabels = [];

    // Cache the query for 10 minutes
    $questions = Cache::remember('feedback_stats_questions', 600, function () {
        return DB::table('hc_questions')
            ->select('id', 'name')
            ->get();
    });

    // Get batch statistics
    $batchStats = Cache::remember('feedback_batch_stats', 600, function () {
        return DB::table('hc_feedback')
            ->join('hc_accounts', 'hc_feedback.pwdpinfo_id', '=', 'hc_accounts.pwdpinfos_id')
            ->select('hc_accounts.batch_no', DB::raw('COUNT(*) as count'))
            ->groupBy('hc_accounts.batch_no')
            ->orderBy('hc_accounts.batch_no')
            ->get();
    });

    // Get district statistics
    $districtStats = Cache::remember('feedback_district_stats', 600, function () {
        return DB::table('hc_feedback')
            ->join('pwdpinfos', 'hc_feedback.pwdpinfo_id', '=', 'pwdpinfos.id')
            ->join('bdistricts', 'pwdpinfos.district', '=', 'bdistricts.id')
            ->select('bdistricts.name', DB::raw('COUNT(*) as count'))
            ->groupBy('bdistricts.name')
            ->orderBy('bdistricts.name')
            ->get();
    });

    foreach ($questions as $question) {
        $questionKey = 'A' . $question->id;
        $answerOptions = DB::table('hc_answers')
            ->where('question_id', $question->id)
            ->select('id', 'name')
            ->get()
            ->pluck('name', 'id')
            ->toArray();

        $stats = DB::table('hc_feedback')
            ->selectRaw("A{$question->id} as answer_id, COUNT(*) as count")
            ->groupBy("A{$question->id}")
            ->pluck('count', 'answer_id')
            ->toArray();

        $labels = [];
        $counts = [];
        foreach ($answerOptions as $answerId => $answerName) {
            $labels[] = $answerName;
            $counts[] = $stats[$answerId] ?? 0;
        }

        $feedbackStats[$questionKey] = [
            'labels' => $labels,
            'counts' => $counts,
            'question' => $question->name,
        ];
        $feedbackLabels[$questionKey] = $labels;
    }

    // Debug: Log the data to verify
    \Log::info('Feedback Stats:', ['feedbackStats' => $feedbackStats, 'feedbackLabels' => $feedbackLabels]);
    \Log::info('Batch Stats:', ['batchStats' => $batchStats]);
    \Log::info('District Stats:', ['districtStats' => $districtStats]);

    return view('Director.feedbackstats', compact('feedbackStats', 'feedbackLabels', 'batchStats', 'districtStats'));
}


  public function newpwddashboard(Request $request)
  {
    $data                               = [];
    $complaintdata                      = [];

    $response = Http::get('https://complaint-swbm-mis.punjab.gov.pk/api/sourcecomplaints/1');
    if ($response->successful()) {
      $complaint = $response->json();
      $complaintdata['complaint_total']    = $complaint['total'];
      $complaintdata['complaint_pending']  = $complaint['pending'];
      $complaintdata['complaint_l2']  = $complaint['L1'];
      $complaintdata['complaint_l2']  = $complaint['L2'];
      $complaintdata['complaint_resolved'] = $complaint['resolved'];
    } else {
      $complaintdata['complaint_total']    = '-';
      $complaintdata['complaint_pending']  = '-';
      $complaintdata['complaint_l2']  = '-';
      $complaintdata['complaint_l2']  = '-';
      $complaintdata['complaint_resolved'] = '-';
    }

    $app_summary                        = DB::table('app_summary')->select(
      DB::raw('SUM(Loggedin) as Loggedin'),
      DB::raw('SUM(Registered) as Registered'),
      DB::raw('SUM(Pwdpinfos) as Pwdpinfos'),
      DB::raw('SUM(Appointments) as Appointments'),
      DB::raw('SUM(NashemanRequests) as NashemanRequests'),
      DB::raw('SUM(Reassessments) as Reassessments'),
      DB::raw('SUM(DRTCrequests) as DRTCrequests'),
      DB::raw('SUM(UpdateInfos) as UpdateInfos')
    )->first();
    // data for information of old record
    $data['total_genders']              = DB::select('SELECT * FROM `total_gender`')[0]->total_gender;

    $data['docforms']                   = Type::select('name')->get();
    $olddata_all                        = DB::SELECT("SELECT * FROM olddata_total");
    $queryResult                        = DB::select("SELECT * FROM pwd_regn");
    $querytotal                         = DB::select("SELECT * FROM pwd_totalregn");
    $data                               = (array) reset($olddata_all);
    $data                               = array_merge($data, (array) reset($queryResult));
    $data                               = array_merge($data, (array) reset($querytotal));
    $data                               = array_merge($data, (array) reset($queryResult));
    $data['total_hearing']              = $data['hearing_new'] + $data['hearing_new_2'];
    $data['total_physical']             = $data['physical_new'] + $data['physical_new_1'];
    $data['total_others_skin']          = DB::select('SELECT COUNT(typeofd) As total_visual
                                            FROM `docforms`
                                            LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
                                            LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
                                            WHERE assessmentreports.regn !="" AND docforms.created_at > 2022-02-25 AND docforms.typeofd = 8');

    $data['total_others_hemophilia']    = DB::select('SELECT COUNT(typeofd) As total_visual
                                            FROM `docforms`
                                            LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
                                            LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
                                            WHERE assessmentreports.regn !="" AND  docforms.typeofd = 3');

    $data['total_other_medical']        = DB::select('SELECT COUNT(typeofd) As total_visual
                                            FROM `docforms` LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
                                            WHERE assessmentreports.regn !="" AND docforms.created_at > 2022-02-25 AND docforms.typeofd = 5');

    $data['total_others']               =  $data['total_others_skin'][0]->total_visual + $data['total_others_hemophilia'][0]->total_visual  + $data['total_other_medical'][0]->total_visual;
    $data['pmtscore']                   = DB::select('SELECT
    COUNT(DISTINCT CASE
            WHEN assessmentreports.regn IS NOT NULL
                AND pmtscore IS NOT NULL
                AND assessmentreports.fittowork = "Yes"
                AND docforms.pwdpinfos_id IN (SELECT pwdpinfos_id FROM assessmentreports)
                THEN assessmentreports.id
            END) AS pmtscorefityes,

    COUNT(DISTINCT CASE
            WHEN assessmentreports.regn IS NOT NULL
                AND pmtscore IS NOT NULL
                AND assessmentreports.fittowork = "No"
                AND docforms.pwdpinfos_id IN (SELECT pwdpinfos_id FROM assessmentreports)
                THEN assessmentreports.id
            END) AS pmtscorefitno,

    COUNT(DISTINCT CASE
            WHEN assessmentreports.regn IS NOT NULL
                AND pmtscore IS NOT NULL
                AND ((assessmentreports.fittowork IS NULL) OR (assessmentreports.fittowork NOT IN ("Yes", "No")))
                AND docforms.pwdpinfos_id IN (SELECT pwdpinfos_id FROM assessmentreports)
                THEN assessmentreports.id
            END) AS pmtscorefitnull
    FROM docforms
    LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
    LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id;
    ');
    $data['pwdsignin'] = DB::select('SELECT
                            COUNT(DISTINCT CASE
                                    WHEN
                                      DATE(users.created_at) >=  "2024-05-02"
                                    THEN users.id
                                  END) AS signup_pwd
                    FROM users');
    $data['pwdcertified'] = DB::select('SELECT
                     COUNT(DISTINCT CASE
                     WHEN DATE(users.created_at) >=  "2024-05-02"
                        AND  assessmentreports.regn IS NOT NULL
                        AND docforms.pwdpinfos_id IN (SELECT pwdpinfos_id FROM assessmentreports)
                        THEN assessmentreports.id
                      END) AS certified_pwd
                      FROM docforms
                      LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
                      LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id
                      LEFT JOIN users ON pwdpinfos.user_id = users.id');

    $data['pwd'] = DB::select('SELECT
          COUNT(DISTINCT CASE
            WHEN
              (appphone is not null OR appimage IS NOT NULL OR apptaddress IS NOT NULL)
              AND DATE(users.created_at) >= "2024-05-02"
            THEN updateddetails.id
          END) AS update_pwd1,
          COUNT(CASE
            WHEN
             DATE(updateddetails.created_at) >=  "2024-05-02"
            THEN updateddetails.id
          END) AS update_pwd2,
          COUNT(CASE
            WHEN approval = "1"
            AND DATE(updateddetails.created_at) >=  "2024-05-02"
            THEN updateddetails.id
          END) AS ddapproved_pwd,
          COUNT(CASE
            WHEN approval = "0"
            AND DATE(updateddetails.created_at) >=  "2024-05-02"
            THEN updateddetails.id
          END) AS ddrejected_pwd,
          COUNT(CASE
            WHEN approval IS NULL
            AND DATE(updateddetails.created_at) >=  "2024-05-02"
            THEN updateddetails.id
          END) AS ddpending_pwd,
          COUNT(CASE
            WHEN
             DATE(updateddetails.created_at) >=  "2024-05-02"
            THEN updateddetails.id
          END) AS ddtotal_pwd
        FROM updateddetails
        LEFT JOIN pwdpinfos ON pwdpinfos.id = updateddetails.pwdpinfo_id
        LEFT JOIN users ON pwdpinfos.user_id = users.id;
    ');
    return view('Director.inaugurationmaindashboard', compact('app_summary', 'complaintdata'), $data);
  }

  public function inaugurationframe(Request $request)
  {
    $data        = [];
    $data['pwdsignin'] = DB::select('SELECT
    COUNT(DISTINCT CASE
            WHEN
              DATE(users.created_at) >=  "2024-05-02"
            THEN users.id
          END) AS signup_pwd
      FROM users');
    $data['pwdcertified'] = DB::select('SELECT
      COUNT(DISTINCT CASE
      WHEN DATE(users.created_at) >=  "2024-05-02"
      AND  assessmentreports.regn IS NOT NULL
      AND docforms.pwdpinfos_id IN (SELECT pwdpinfos_id FROM assessmentreports)
      THEN assessmentreports.id
      END) AS certified_pwd
      FROM docforms
      LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
      LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id
      LEFT JOIN users ON pwdpinfos.user_id = users.id');
    $data['pwd'] = DB::select('SELECT
      COUNT(DISTINCT CASE
      WHEN
      (appphone is not null OR appimage IS NOT NULL OR apptaddress IS NOT NULL)
      AND DATE(users.created_at) >= "2024-05-02"
      THEN updateddetails.id
      END) AS update_pwd1,
      COUNT(CASE
      WHEN
      DATE(updateddetails.created_at) >=  "2024-05-02"
      THEN updateddetails.id
      END) AS update_pwd2,
        COUNT(DISTINCT  CASE
      WHEN
      DATE(updateddetails.created_at) >=  "2024-05-02"
      THEN updateddetails.pwdpinfo_id 
      END) AS asupdate_pwd,
      COUNT(CASE
      WHEN approval = "1"
      AND DATE(updateddetails.created_at) >=  "2024-05-02"
      THEN updateddetails.id
      END) AS ddapproved_pwd,
      COUNT(CASE
      WHEN approval = "0"
      AND DATE(updateddetails.created_at) >=  "2024-05-02"
      THEN updateddetails.id
      END) AS ddrejected_pwd,
      COUNT(CASE
      WHEN approval IS NULL
      AND DATE(updateddetails.created_at) >=  "2024-05-02"
      THEN updateddetails.id
      END) AS ddpending_pwd,
      COUNT(CASE
      WHEN
      DATE(updateddetails.created_at) >=  "2024-05-02"
      THEN updateddetails.id
      END) AS ddtotal_pwd
      FROM updateddetails
      LEFT JOIN pwdpinfos ON pwdpinfos.id = updateddetails.pwdpinfo_id
      LEFT JOIN users ON pwdpinfos.user_id = users.id;
      ');
    return view('Director.inaugurationframe', compact('data'));
  }

  public function calendar(Request $request)
  {
    $user = Auth::user()->id;
    if ($request->ajax()) {
      $data['ajax_data'] = DB::select("SELECT docforms.board_id as id,boardnum,docdate, assessmentreports.regb as board_name, bdistricts.name as district FROM `docforms` LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN mboards ON mboards.id = docforms.board_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict WHERE docdate ='$request->selectDate' GROUP BY mboards.id");
      return $data;
    }

    $data['total_boards'] = DB::select("SELECT boardnum, docdate as sdate FROM docforms WHERE docdate > now() + interval 1 day - interval 2 month");
    $data['filterData']   = [];
    foreach ($data['total_boards'] as $obj) {
      $data['counted_data'] = DB::select("SELECT COUNT(boardnum) as total, docdate as sdate FROM docforms WHERE docdate ='$obj->sdate'");
    }
    return view('frontside.calendar', $data);
  }


  public function districtDetails(Request $request, $id)
  {


    $data['boardDetail_withregn']   = DB::select("SELECT COUNT(assessmentreports.vocationalmverified) as total_labor, COUNT(assessmentreports.technicalmverified) as tev, COUNT(pwdpinfos.id) as total_pwd, COUNT(assessmentreports.fittowork) as total_fittowork, COUNT(appointments.id) as total_appointments, docforms.pwdpinfos_id, bdistricts.name as district_name, assessmentreports.pwdpinfos_id, assessmentreports.regn, assessmentreports.fittowork,mboards.name as board_name FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn != '' AND assessmentreports.technicalmverified='Yes'  AND fittowork='yes' AND docforms.board_id=$id
      UNION ALL
      SELECT COUNT(assessmentreports.vocationalmverified) as total_labor, COUNT(assessmentreports.technicalmverified) as tev, COUNT(pwdpinfos.id) as total_pwd, COUNT(assessmentreports.fittowork) as total_fittowork, COUNT(appointments.id) as total_appointments, docforms.pwdpinfos_id, bdistricts.name as district_name, assessmentreports.pwdpinfos_id, assessmentreports.regn, assessmentreports.fittowork,mboards.name as board_name FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn != ''  AND assessmentreports.technicalmverified='Yes' AND fittowork='No' AND docforms.board_id=$id;");

    $data['boardDetail_absent_pwd'] = DB::select("SELECT COUNT(pwdpinfos.id) as total_pwd, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn = '' AND docforms.board_id=$id");

    $data['board_visual_withregn_new_pwd']    = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn != ''   AND docforms.created_at > 2022-02-25  AND docforms.typeofd = 1 AND docforms.board_id=$id");
    $data['board_visual_withregn_old_pwd']    = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn != ''   AND docforms.created_at < 2022-02-25  AND docforms.typeofd = 9 AND docforms.board_id=$id");
    $data['board_visual_withregn_old_2_pwd']  = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn != ''   AND docforms.created_at < 2022-02-25  AND docforms.typeofd = 21 AND docforms.board_id=$id");
    $data['total_visual_pwd']                 = $data['board_visual_withregn_new_pwd'][0]->total_visual + $data['board_visual_withregn_old_pwd'][0]->total_visual + $data['board_visual_withregn_old_2_pwd'][0]->total_visual;

    $data['board_visual_withregn_new_absent']    = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn = ''  AND docforms.created_at > 2022-02-25  AND docforms.typeofd = 1 AND docforms.board_id=$id");
    $data['board_visual_withregn_old_absent']    = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn = ''  AND docforms.created_at < 2022-02-25  AND docforms.typeofd = 9 AND docforms.board_id=$id");
    $data['board_visual_withregn_old_2_absent']  = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn = ''  AND docforms.created_at < 2022-02-25  AND docforms.typeofd = 21 AND docforms.board_id=$id");
    $data['total_visual_absent']                 = $data['board_visual_withregn_new_absent'][0]->total_visual + $data['board_visual_withregn_old_absent'][0]->total_visual + $data['board_visual_withregn_old_2_absent'][0]->total_visual;


    $data['board_physical_withregn_new_pwd']    = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn != ''   AND docforms.created_at > 2022-02-25  AND docforms.typeofd = 7 AND docforms.board_id=$id");
    $data['board_physical_withregn_new_2_pwd']  = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn != ''   AND docforms.created_at > 2022-02-25  AND docforms.typeofd = 6 AND docforms.board_id=$id");
    $data['board_physical_withregn_old_pwd']    = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn != ''   AND docforms.created_at < 2022-02-25  AND docforms.typeofd = 8 AND docforms.board_id=$id");
    $data['board_physical_withregn_old_2_pwd']  = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn != ''   AND docforms.created_at < 2022-02-25  AND docforms.typeofd = 7 AND docforms.board_id=$id");
    $data['total_physical_pwd']                 = $data['board_physical_withregn_new_pwd'][0]->total_visual + $data['board_physical_withregn_new_2_pwd'][0]->total_visual + $data['board_physical_withregn_old_pwd'][0]->total_visual + $data['board_physical_withregn_old_2_pwd'][0]->total_visual;

    $data['board_physical_withregn_new_absent']    = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn = ''  AND docforms.created_at > 2022-02-25  AND docforms.typeofd = 7 AND docforms.board_id=$id");
    $data['board_physical_withregn_new_2_absent']  = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn = '' AND docforms.created_at > 2022-02-25  AND docforms.typeofd = 6 AND docforms.board_id=$id");
    $data['board_physical_withregn_old_absent']    = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn = ''  AND docforms.created_at < 2022-02-25  AND docforms.typeofd = 8 AND docforms.board_id=$id");
    $data['board_physical_withregn_old_2_absent']  = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn = ''  AND docforms.created_at < 2022-02-25  AND docforms.typeofd = 7 AND docforms.board_id=$id");
    $data['total_physical_absent']                 = $data['board_physical_withregn_new_absent'][0]->total_visual + $data['board_physical_withregn_new_2_absent'][0]->total_visual + $data['board_physical_withregn_old_absent'][0]->total_visual + $data['board_physical_withregn_old_2_absent'][0]->total_visual;


    $data['board_hearing_withregn_new_pwd']    = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn != ''   AND docforms.created_at > 2022-02-25  AND docforms.typeofd = 2 AND docforms.board_id=$id");
    $data['board_hearing_withregn_new_2_pwd']  = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn != ''   AND docforms.created_at > 2022-02-25  AND docforms.typeofd = 1 AND docforms.board_id=$id");
    $data['board_hearing_withregn_old_pwd']    = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn != ''   AND docforms.created_at < 2022-02-25  AND docforms.typeofd = 2 AND docforms.board_id=$id");
    $data['board_hearing_withregn_old_2_pwd']  = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn != ''   AND docforms.created_at < 2022-02-25  AND docforms.typeofd = 10 AND docforms.board_id=$id");
    $data['total_hearing_pwd']                 = $data['board_hearing_withregn_new_pwd'][0]->total_visual + $data['board_hearing_withregn_new_2_pwd'][0]->total_visual + $data['board_hearing_withregn_old_pwd'][0]->total_visual + $data['board_hearing_withregn_old_2_pwd'][0]->total_visual;

    $data['board_hearing_withregn_new_absent']    = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn = ''  AND docforms.created_at > 2022-02-25  AND docforms.typeofd = 2 AND docforms.board_id=$id");
    $data['board_hearing_withregn_new_2_absent']  = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn = '' AND assessmentreports.regn= null  AND docforms.created_at > 2022-02-25  AND docforms.typeofd = 1 AND docforms.board_id=$id");
    $data['board_hearing_withregn_old_absent']    = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn = ''  AND docforms.created_at < 2022-02-25  AND docforms.typeofd = 2 AND docforms.board_id=$id");
    $data['board_hearing_withregn_old_2_absent']  = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn = ''  AND docforms.created_at < 2022-02-25  AND docforms.typeofd = 10 AND docforms.board_id=$id");
    $data['total_hearing_absent']                 = $data['board_hearing_withregn_new_absent'][0]->total_visual + $data['board_hearing_withregn_new_2_absent'][0]->total_visual + $data['board_hearing_withregn_old_absent'][0]->total_visual + $data['board_hearing_withregn_old_2_absent'][0]->total_visual;

    $data['board_intellect_withregn_new_pwd']       = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn != ''   AND docforms.created_at > 2022-02-25  AND docforms.typeofd = 4 AND docforms.board_id=$id");
    $data['board_intellect_withregn_old_pwd']       = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn != ''   AND docforms.created_at < 2022-02-25  AND docforms.typeofd = 3 AND docforms.board_id=$id");
    $data['board_intellect_withregn_old_2_pwd']     = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn != ''   AND docforms.created_at < 2022-02-25  AND docforms.typeofd = 5 AND docforms.board_id=$id");
    $data['total_intellectual_pwd']                 = $data['board_intellect_withregn_new_pwd'][0]->total_visual + $data['board_intellect_withregn_old_pwd'][0]->total_visual + $data['board_intellect_withregn_old_2_pwd'][0]->total_visual;

    $data['board_intellect_withregn_new_absent']    = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn = ''  AND docforms.created_at > 2022-02-25  AND docforms.typeofd = 4 AND docforms.board_id=$id");
    $data['board_intellect_withregn_old_absent']    = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn = ''  AND docforms.created_at < 2022-02-25  AND docforms.typeofd = 3 AND docforms.board_id=$id");
    $data['board_intellect_withregn_old_2_absent']  = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn = ''  AND docforms.created_at < 2022-02-25  AND docforms.typeofd = 5 AND docforms.board_id=$id");
    $data['total_intellectual_absent']              = $data['board_intellect_withregn_new_absent'][0]->total_visual + $data['board_intellect_withregn_old_absent'][0]->total_visual + $data['board_intellect_withregn_old_2_absent'][0]->total_visual;

    $data['board_neuro_withregn_new_pwd']       = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn != ''   AND docforms.created_at > 2022-02-25  AND docforms.typeofd = 6 AND docforms.board_id=$id");
    $data['board_neuro_withregn_old_pwd']       = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn != ''   AND docforms.created_at < 2022-02-25  AND docforms.typeofd = 12 AND docforms.board_id=$id");
    $data['board_neuro_withregn_old_2_pwd']     = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn != ''   AND docforms.created_at < 2022-02-25  AND docforms.typeofd = 13 AND docforms.board_id=$id");
    $data['board_neuro_withregn_old_3_pwd']     = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn != ''   AND docforms.created_at < 2022-02-25  AND docforms.typeofd = 7 AND docforms.board_id=$id");
    $data['board_neuro_withregn_old_4_pwd']     = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn != ''   AND docforms.created_at < 2022-02-25  AND docforms.typeofd = 9 AND docforms.board_id=$id");

    $data['total_neuro_pwd']                    = $data['board_neuro_withregn_new_pwd'][0]->total_visual + $data['board_neuro_withregn_old_pwd'][0]->total_visual + $data['board_neuro_withregn_old_2_pwd'][0]->total_visual + $data['board_neuro_withregn_old_3_pwd'][0]->total_visual + $data['board_neuro_withregn_old_4_pwd'][0]->total_visual;

    $data['board_neuro_withregn_new_absent']       = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn = ''  AND docforms.created_at > 2022-02-25  AND docforms.typeofd = 6 AND docforms.board_id=$id");
    $data['board_neuro_withregn_old_absent']       = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn = ''  AND docforms.created_at < 2022-02-25  AND docforms.typeofd = 12 AND docforms.board_id=$id");
    $data['board_neuro_withregn_old_2_absent']     = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn = ''  AND docforms.created_at < 2022-02-25  AND docforms.typeofd = 13 AND docforms.board_id=$id");
    $data['board_neuro_withregn_old_3_absent']     = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn = ''  AND docforms.created_at < 2022-02-25  AND docforms.typeofd = 7 AND docforms.board_id=$id");
    $data['board_neuro_withregn_old_4_absent']     = DB::select("SELECT  COUNT(docforms.typeofd) As total_visual, assessmentreports.regn FROM docforms LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict LEFT JOIN mboards ON mboards.id=assessmentreports.aboard LEFT JOIN appointments ON appointments.pwdpinfos_id = docforms.pwdpinfos_id WHERE assessmentreports.regn = ''  AND docforms.created_at < 2022-02-25  AND docforms.typeofd = 9 AND docforms.board_id=$id");

    $data['total_neuro_absent']                    = $data['board_neuro_withregn_new_absent'][0]->total_visual + $data['board_neuro_withregn_old_absent'][0]->total_visual + $data['board_neuro_withregn_old_2_absent'][0]->total_visual + $data['board_neuro_withregn_old_3_absent'][0]->total_visual + $data['board_neuro_withregn_old_4_absent'][0]->total_visual;



    return view('frontside.district-details', $data);
  }


  public function regprovince($id)
  {
    $data['provinces'] = Province::select('id', 'name')->get();
    return view('frontside.layouts.partials.sub-header', $data,  compact('id'));
  }
  public function regbdistrict(Request $request)
  {
    $data['bdistricts'] = Bdistrict::where("province_id", $request->province_id)
      ->select('id', 'name')

      ->get();
    return response()->json($data);
  }
  public function regmboard(Request $request)
  {
    $data['mboards'] = Mboard::where("bdistrict_id", $request->bdistrict_id)
      ->select('id', 'name')

      ->get();

    return response()->json($data);
  }

  public function dabsdashboard()
  {
    ini_set('max_execution_time', 900);
    $user = Auth::user()->id;
    $user_district = Auth::user()->district;
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $pwds = DB::select("SELECT COUNT(Distinct assessmentreports.id) as pwd
              FROM users
              INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
              INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
              INNER JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
              INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
              Inner JOIN mboards on mboards.id = assessmentreports.aboard
              where assessmentreports.regn IS NOT NULL and '$user_district' = bdistricts.id and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports)");

      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
                  COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,

                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,


                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


                  COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,

                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

                  COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,

                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
                  COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

                  COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
                  COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
                  COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
                  FROM users
                    INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
                    INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
                    LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
                    INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
                    Inner JOIN mboards on mboards.id = assessmentreports.aboard

                  WHERE '$user_district' = bdistricts.id
                  GROUP by mboards.name order by mboards.id");


      return view('frontside.layouts.dabdashboard', compact('totaldabs', 'pwds'));
    } else {
      $pwds = DB::select("SELECT COUNT(Distinct assessmentreports.id) as pwd
    FROM users
    INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
    INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
    INNER JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
    INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
    Inner JOIN mboards on mboards.id = assessmentreports.aboard
    where assessmentreports.regn IS NOT NULL and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports)");

      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
      COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
      COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,

      COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
      COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
      COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

      COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,


      COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
      COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
      COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

      COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
      COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
      COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
      COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


      COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,

      COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
      COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
      COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

      COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,

      COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
      COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
      COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

      COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
      COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
      COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
      FROM users
        INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
        INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
        LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
        INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
        Inner JOIN mboards on mboards.id = assessmentreports.aboard

      GROUP by mboards.name order by mboards.id");

      return view('frontside.layouts.dabdashboard', compact('totaldabs', 'pwds'));
    }
  }

  public function dabdashboardquery(Request $request)
  {

    $user = Auth::user()->id;

    $pwds = DB::select("SELECT COUNT(Distinct assessmentreports.id) as pwd
      FROM users
      INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
      INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
      INNER JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
      INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
      Inner JOIN mboards on mboards.id = assessmentreports.aboard
      where assessmentreports.regn IS NOT NULL and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports)");
    // religion - done
    if ($request->aprovince == NULL && $request->adistrict == NULL && $request->aboard == NULL && $request->from_date == NULL && $request->to_date == NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL && $request->religion != NULL) {
      $totaldabs = User::select(
        'bdistricts.name as dname',
        'mboards.name as bname',
        'mboards.id as bid',
        \DB::raw('COUNT(DISTINCT CASE when assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd'),
        \DB::raw('COUNT(DISTINCT CASE WHEN docforms.typeofd in ("7","6") and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy'),
        \DB::raw('COUNT(DISTINCT CASE WHEN docforms.typeofd in ("7","6") and pwdpinfos.gender = "Female" and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy'),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand"),
        \DB::raw("COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning"),
        \DB::raw(" COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning"),
        \DB::raw(" COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning"),
        \DB::raw("COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual"),
        \DB::raw("COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork"),
        \DB::raw("COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork"),
        \DB::raw("COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork"),
      )
        ->join('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
        ->join('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
        ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'assessmentreports.pwdpinfos_id')
        ->join('bdistricts', 'bdistricts.id', '=', 'assessmentreports.adistrict')
        ->join('mboards', 'mboards.id', '=', 'assessmentreports.aboard')
        ->groupBy('mboards.name')
        ->orderBy('mboards.id');
      if ($request->religion === 'Muslim') {
        $totaldabs->where(function ($totaldabs) {
          $totaldabs->whereIN('pwdpinfos.religion', ['Islam', 'Muslim']);
        });
      } else if ($request->religion === 'NonMuslim') {
        $totaldabs->where(function ($totaldabs) {
          $totaldabs->whereIN('pwdpinfos.religion', ['Non-Muslim', 'Christian', 'Other']);
        });
      } else if ($request->religion == 'Notdefined') {
        $totaldabs->where(function ($totaldabs) {
          $totaldabs->whereIN('pwdpinfos.religion', ['', 'Select any option']);
        });
      }
      $totaldabs = $totaldabs->get();
    }
    // P - done
    else if ($request->aprovince != NULL && $request->adistrict == NULL && $request->aboard == NULL && $request->from_date == NULL && $request->to_date == NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL) {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          WHERE  assessmentreports.aprovince = '$request->aprovince'
          GROUP by mboards.name order by mboards.id");
    }
    // PD - done
    elseif ($request->aprovince != NULL && $request->adistrict != NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL) {

      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          where
          assessmentreports.aprovince = '$request->aprovince'
          and assessmentreports.adistrict = '$request->adistrict'
          GROUP by mboards.name order by mboards.id");
    }
    // PDB - done
    elseif ($request->adistrict != NULL && $request->adistrict != NULL && $request->aboard != NULL && $request->from_date == NULL && $request->to_date == NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL) {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          where
          assessmentreports.aprovince = '$request->aprovince'
          and assessmentreports.adistrict = '$request->adistrict'
          and assessmentreports.aboard = '$request->aboard'
          GROUP by mboards.name order by mboards.id");
    }
    // date_to_from - done
    elseif ($request->aprovince == NULL && $request->adistrict == NULL && $request->from_date != NULL && $request->to_date != NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL) {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          where
          (pwdpinfos.regdate BETWEEN '$request->from_date' and '$request->to_date')
          GROUP by mboards.name order by mboards.id");
    }
    // P-date2to4 - done
    elseif ($request->aprovince != NULL && $request->adistrict == '' && $request->aboard == ''  && $request->from_date != NULL && $request->to_date != NULL &&  $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL) {

      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          where
          assessmentreports.aprovince = '$request->aprovince'
          AND (pwdpinfos.regdate BETWEEN '$request->from_date' and '$request->to_date')
          GROUP by mboards.name order by mboards.id");
    }
    // PDB-Date - done
    elseif ($request->aprovince != NULL && $request->adistrict != NULL && $request->aboard != NULL && $request->from_date != NULL && $request->to_date != NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL) {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          where
          assessmentreports.aprovince = '$request->aprovince'
          and assessmentreports.adistrict = '$request->adistrict'
          and assessmentreports.aboard = '$request->aboard'
          AND (pwdpinfos.regdate BETWEEN '$request->from_date' and '$request->to_date')
          GROUP by mboards.name order by mboards.id");
    }
    // PD-Date - done
    elseif ($request->aprovince != NULL && $request->adistrict != NULL && $request->aboard == '' && $request->from_date != NULL && $request->to_date != NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL) {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          where
          assessmentreports.aprovince = '$request->aprovince'
          and assessmentreports.adistrict = '$request->adistrict'
          AND (pwdpinfos.regdate BETWEEN '$request->from_date' and '$request->to_date')
          GROUP by mboards.name order by mboards.id");
    } elseif ($request->aprovince == NULL && $request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == 'Male' && $request->fit == NULL) {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          GROUP by mboards.name order by mboards.id");


      $req = $request->gender;
      return  view('frontside.layouts.MaleRAC', compact('totaldabs', 'pwds', 'req'));
    }
    // gen-FeMale // done
    elseif ($request->aprovince == NULL && $request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == 'Female' && $request->fit == NULL) {
      // dd($request->all());
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          GROUP by mboards.name order by mboards.id");


      $req = $request->gender;
      return  view('frontside.layouts.MaleRAC', compact('totaldabs', 'pwds', 'req'));
    }
    // gen-trans // done
    elseif ($request->aprovince == NULL && $request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == 'Transgender' && $request->fit == NULL) {
      // dd($request->all());
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null  and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          GROUP by mboards.name order by mboards.id");
      // dd($totaldabs);


      $req = $request->gender;
      return  view('frontside.layouts.MaleRAC', compact('totaldabs', 'pwds', 'req'));
    }
    // Fit -yes // done
    elseif ($request->aprovince == NULL && $request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == '' && $request->fit == 'Yes') {

      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          -- where pwdpinfos.regdate>'2021-10-01'
          GROUP by mboards.name order by mboards.id");


      $req = $request->fit;

      return  view('frontside.layouts.MaleRAC', compact('totaldabs', 'pwds', 'req'));
    }
    // Fit -no // done
    elseif ($request->aprovince == NULL && $request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == '' && $request->fit == 'No') {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.fittowork = 'No' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.fittowork = 'No' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.fittowork = 'No' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.fittowork = 'No' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.fittowork = 'No' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.fittowork = 'No' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.fittowork = 'No' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.fittowork = 'No' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.fittowork = 'No' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.fittowork = 'No' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.fittowork = 'No' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.fittowork = 'No' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.fittowork = 'No' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.fittowork = 'No' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.fittowork = 'No' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          GROUP by mboards.name order by mboards.id");
      // dd($totaldabs);

      $req = $request->fit;

      return  view('frontside.layouts.MaleRAC', compact('totaldabs', 'pwds', 'req'));
    }
    // Fit -notdefined // done
    elseif ($request->aprovince == NULL && $request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == '' && $request->fit == 'Notdefined') {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.fittowork IS NULL  and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.fittowork IS NULL  and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.fittowork IS NULL  and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.fittowork IS NULL  and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.fittowork IS NULL  and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.fittowork IS NULL  and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.fittowork IS NULL  and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.fittowork IS NULL  and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.fittowork IS NULL  and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.fittowork IS NULL  and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.fittowork IS NULL  and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.fittowork IS NULL  and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.fittowork IS NULL  and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.fittowork IS NULL  and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.fittowork IS NULL  and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and assessmentreports.fittowork IS NULL  and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.fittowork IS NULL  and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.fittowork IS NULL  and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.fittowork IS NULL  and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and assessmentreports.fittowork IS NULL and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          GROUP by mboards.name order by mboards.id");

      $req = $request->fit;
      return  view('frontside.layouts.MaleRAC', compact('totaldabs', 'pwds', 'req'));
    }
    // Yearwise -- done
    elseif ($request->aprovince == NULL && $request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL  && $request->quatered == NULL && $request->yearwise != NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == '' && $request->fit == NULL) {

      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          where
          pwdpinfos.regdate LIKE '$request->yearwise%'
          GROUP by mboards.name order by mboards.id");
    }
    // Age - done
    elseif ($request->aprovince == NULL && $request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage != NULL && $request->fromage != NULL && $request->type == NULL && $request->gender == '' && $request->fit == NULL) {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          where
          DATE_FORMAT(FROM_DAYS(DATEDIFF(NOW(), pwdpinfos.dob)), '%Y') + 0  BETWEEN  '$request->fromage' AND '$request->toage'
          GROUP by mboards.name order by mboards.id");
    }
    // type 1 -done
    elseif ($request->aprovince == NULL && $request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == 'type1' && $request->gender == '' && $request->fit == NULL) {

      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when docforms.typeofd in ('7','6') and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when docforms.typeofd in ('7','6') and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when docforms.typeofd in ('7','6') and assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          GROUP by mboards.name order by mboards.id");

      $req = $request->type;

      return  view('frontside.layouts.MaleRAC', compact('totaldabs', 'pwds', 'req'));
    }
    // type 2 - done
    elseif ($request->aprovince == NULL && $request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == 'type2' && $request->gender == '' && $request->fit == NULL) {

      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when docforms.typeofd = '9' and  assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when docforms.typeofd = '9' and  assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when docforms.typeofd = '9' and  assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          GROUP by mboards.name order by mboards.id  ");

      $req = $request->type;

      return  view('frontside.layouts.MaleRAC', compact('totaldabs', 'pwds', 'req'));
    }
    // type 3 - done
    elseif ($request->aprovince == NULL && $request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == 'type3' && $request->gender == '' && $request->fit == NULL) {

      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when docforms.typeofd in ('2','1') and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when docforms.typeofd in ('2','1') and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when docforms.typeofd in ('2','1') and assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          GROUP by mboards.name order by mboards.id ");

      $req = $request->type;
      // dd($req);
      return  view('frontside.layouts.MaleRAC', compact('totaldabs', 'pwds', 'req'));
    }
    // type 4 - done
    elseif ($request->aprovince == NULL && $request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == 'type4' && $request->gender == '' && $request->fit == NULL) {

      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when docforms.typeofd = '4' and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when docforms.typeofd = '4' and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when docforms.typeofd = '4' and assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          GROUP by mboards.name order by mboards.id ");

      $req = $request->type;
      // dd($req);
      return  view('frontside.layouts.MaleRAC', compact('totaldabs', 'pwds', 'req'));
    }
    // type 5 - done
    elseif ($request->aprovince == NULL && $request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == 'type5' && $request->gender == '' && $request->fit == NULL) {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when docforms.typeofd = '3' and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when docforms.typeofd = '3' and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when docforms.typeofd = '3' and assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          GROUP by mboards.name order by mboards.id ");

      $req = $request->type;
      // dd($req);
      return  view('frontside.layouts.MaleRAC', compact('totaldabs', 'pwds', 'req'));
    } else {
      return redirect()->back()->with('message', 'Kindly select the right search option, those are given on the below button Instructions !');
    }
    $aprovince   = $request->aprovince;
    $adistrict   = $request->adistrict;
    $aboard      = $request->aboard;
    $from_date   = $request->from_date;
    $to_date     = $request->to_date;
    $quatered    = $request->quatered;
    $yearwise    = $request->yearwise;
    $toage      = $request->toage;
    $fromage    = $request->fromage;
    $type       = $request->type;
    $gender     = $request->gender;
    $fit        = $request->type;
    $religion   = $request->religion;



    return  view('frontside.layouts.dabdashboardquery', compact(
      'totaldabs',
      'pwds',
      'aprovince',
      'adistrict',
      'aboard',
      'from_date',
      'to_date',
      'quatered',
      'yearwise',
      'toage',
      'fromage',
      'type',
      'gender',
      'fit',
      'religion'
    ));
  }




  public function pwddab($id, Request $request)
  {
    $pwdpinfos = DB::table('users')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
      ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->groupBy('assessmentreports.id')
      ->where('mboards.id', '=', $id)
      ->whereNotNull('assessmentreports.regn')
      ->orderBy('assessmentreports.regn', 'ASC')

      ->get();

    $jsonDecodePwdpinfos = json_decode($pwdpinfos);
    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }

    return view(
      'Director.pwdDabDashboard',
      compact(
        'id',
        'jsonDecodePwdpinfos',
      )
    )->with('i', ($request->input('page', 1) - 1) * 10);
  }

  public function totalpwd(Request $request)
  {
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $user_district = auth()->user()->district;
      $user_province = auth()->user()->province;

      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->where('bdistricts.id', '=', $user_district)
        ->whereNotNull('assessmentreports.regn')
        ->orderBy('assessmentreports.regn', 'ASC')

        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view(
        'Director.pwdDabDashboard',
        compact(
          'check',
          'jsonDecodePwdpinfos',
        )
      )->with('i', ($request->input('page', 1) - 1) * 10);
    } else {

      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->whereNotNull('assessmentreports.regn')
        ->orderBy('assessmentreports.regn', 'ASC')


        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);
      $types = Type::select('id', 'name')->get();
      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view(
        'Director.pwdDabDashboard',
        compact(
          'check',
          'jsonDecodePwdpinfos'
        )
      )->with('i', ($request->input('page', 1) - 1) * 10);
    }
  }

  public function phy($id, Request $request)
  {
    $pwdpinfos = DB::table('users')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
      ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->groupBy('assessmentreports.id')
      ->where('mboards.id', '=', $id)
      ->whereIn('docforms.typeofd', [7, 6, 8])
      ->whereNotNull('assessmentreports.regn')
      ->orderBy('assessmentreports.regn', 'ASC')

      ->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);

    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }

    return view('Director.pwdDabDashboard', compact('id', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  public function absphy($id)
  {

    $user = Auth::user()->id;
    $user1 = Auth::user()->board;
    $pwdpinfos = DB::select("SELECT * FROM pwdpinfos left join appointments on pwdpinfos.id = appointments.pwdpinfos_id  where pwdpinfos.typeofd in ('7','6','8')  and appointments.aboard = $id  and pwdpinfos.id not in(Select pwdpinfos_id from docforms) and pwdpinfos.regdate > '2021-10-01'");



    $boards = Mboard::select('id', 'name')->get();
    $types = Type::select('id', 'name')->get();
    $natures = Nature::select('id', 'name')->get();
    $causes = Cause::select('id', 'name')->get();

    return view(
      'frontside.layouts.pwddetails',
      compact(
        'pwdpinfos',
        'types',
        'causes',
        'natures',
        'boards',
      )
    );
  }

  public function phymale($id, Request $request)
  {
    $pwdpinfos = DB::table('users')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
      ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->groupBy('assessmentreports.id')
      ->where('mboards.id', '=', $id)
      ->where('pwdpinfos.gender', '=', 'Male')
      ->whereIn('docforms.typeofd', [7, 6])
      ->whereNotNull('assessmentreports.regn')
      ->orderBy('assessmentreports.regn', 'ASC')

      ->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);
    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.pwdDabDashboard', compact('id', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  public function phyfemale($id, Request $request)
  {
    $pwdpinfos = DB::table('users')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
      ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->groupBy('assessmentreports.id')
      ->where('mboards.id', '=', $id)
      ->where('pwdpinfos.gender', '=', 'Female')
      ->whereIn('docforms.typeofd', [7, 6])
      ->whereNotNull('assessmentreports.regn')
      ->orderBy('assessmentreports.regn', 'ASC')

      ->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);

    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.pwdDabDashboard', compact('id', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function phytrans($id, Request $request)
  {
    $pwdpinfos = DB::table('users')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
      ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->groupBy('assessmentreports.id')
      ->where('mboards.id', '=', $id)
      ->where('pwdpinfos.gender', '=', 'Transgender')
      ->whereIn('docforms.typeofd', [7, 6])
      ->whereNotNull('assessmentreports.regn')
      ->orderBy('assessmentreports.regn', 'ASC')

      ->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);
    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.pwdDabDashboard', compact('id', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }


  public function visual($id, Request $request)
  {
    $pwdpinfos = DB::table('users')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
      ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->groupBy('assessmentreports.id')
      ->where('mboards.id', '=', $id)
      ->whereIn('docforms.typeofd', [9])
      ->whereNotNull('assessmentreports.regn')
      ->orderBy('assessmentreports.regn', 'ASC')

      ->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);
    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.pwdDabDashboard', compact('id', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }



  public function absvisual($id, Bdistrict $districts, Typeofd $typeofds, Natureofd $natureofds, Causeofd $causeofds, Mboard $boards, Pwdpinfo $pwdpinfos, Assessmentreport $assessmentreports)
  {

    $user = Auth::user()->id;
    $user1 = Auth::user()->board;
    $pwdpinfos = DB::select("SELECT *  FROM bdistricts left join mboards on mboards.bdistrict_id = bdistricts.id left join docforms on mboards.id = board_id LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id  LEFT JOIN pwdpinfos on assessmentreports.pwdpinfos_id = pwdpinfos.id where docforms.typeofd = '9' and  mboards.id = $id and assessmentreports.regn is  null");


    $boards = Mboard::select('id', 'name')->get();
    $types = Type::select('id', 'name')->get();
    $natures = Nature::select('id', 'name')->get();
    $causes = Cause::select('id', 'name')->get();


    return view('frontside.layouts.pwddetails', compact('pwdpinfos', 'types', 'causes', 'natures', 'boards'));
  }

  public function visualmale($id,  Request $request)
  {
    $pwdpinfos = DB::table('users')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
      ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->groupBy('assessmentreports.id')
      ->where('pwdpinfos.gender', '=', 'Male')
      ->where('mboards.id', '=', $id)
      ->whereIn('docforms.typeofd', [9])
      ->whereNotNull('assessmentreports.regn')
      ->orderBy('assessmentreports.regn', 'ASC')

      ->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);

    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.pwdDabDashboard', compact('id', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function visualfemale($id, Request $request)
  {
    $pwdpinfos = DB::table('users')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
      ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->groupBy('assessmentreports.id')
      ->where('pwdpinfos.gender', '=', 'Female')
      ->where('mboards.id', '=', $id)
      ->whereIn('docforms.typeofd', [9])
      ->whereNotNull('assessmentreports.regn')
      ->orderBy('assessmentreports.regn', 'ASC')

      ->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);
    $types = Type::select('id', 'name')->get();
    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.pwdDabDashboard', compact('id', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function visualtrans($id, Request $request)
  {
    $pwdpinfos = DB::table('users')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
      ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->groupBy('assessmentreports.id')
      ->where('pwdpinfos.gender', '=', 'Transgender')
      ->where('mboards.id', '=', $id)
      ->whereIn('docforms.typeofd', [9])
      ->whereNotNull('assessmentreports.regn')
      ->orderBy('assessmentreports.regn', 'ASC')

      ->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);

    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.pwdDabDashboard', compact('id', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }


  public function inte($id, Request $request)
  {
    $pwdpinfos = DB::table('users')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
      ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->groupBy('assessmentreports.id')
      ->where('mboards.id', '=', $id)
      ->whereIn('docforms.typeofd', [4])
      ->whereNotNull('assessmentreports.regn')
      ->orderBy('assessmentreports.regn', 'ASC')

      ->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);

    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.pwdDabDashboard', compact('id', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function absint($id)
  {

    $user = Auth::user()->id;
    $user1 = Auth::user()->board;
    $pwdpinfos = DB::select("SELECT *  FROM bdistricts left join mboards on mboards.bdistrict_id = bdistricts.id left join docforms on mboards.id = board_id LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id  LEFT JOIN pwdpinfos on assessmentreports.pwdpinfos_id = pwdpinfos.id where docforms.typeofd = '4' and  mboards.id = $id and assessmentreports.regn is  null");

    $boards = Mboard::select('id', 'name')->get();
    $types = Type::select('id', 'name')->get();
    $natures = Nature::select('id', 'name')->get();
    $causes = Cause::select('id', 'name')->get();

    return view('frontside.layouts.pwddetails', compact('pwdpinfos', 'types', 'causes', 'natures', 'boards'));
  }
  public function intmale($id, Request $request)
  {
    $pwdpinfos = DB::table('users')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
      ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->groupBy('assessmentreports.id')
      ->where('pwdpinfos.gender', '=', 'Male')
      ->where('mboards.id', '=', $id)
      ->whereIn('docforms.typeofd', [4])
      ->whereNotNull('assessmentreports.regn')
      ->orderBy('assessmentreports.regn', 'ASC')

      ->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);
    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.pwdDabDashboard', compact('id', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function intfemale($id, Request $request)
  {
    $pwdpinfos = DB::table('users')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
      ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->groupBy('assessmentreports.id')
      ->where('pwdpinfos.gender', '=', 'Female')
      ->where('mboards.id', '=', $id)
      ->whereIn('docforms.typeofd', [4])
      ->whereNotNull('assessmentreports.regn')
      ->orderBy('assessmentreports.regn', 'ASC')

      ->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);
    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.pwdDabDashboard', compact('id', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function inttrans($id, Request $request)
  {
    $pwdpinfos = DB::table('users')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
      ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->groupBy('assessmentreports.id')
      ->where('pwdpinfos.gender', '=', 'Transgender')
      ->where('mboards.id', '=', $id)
      ->whereIn('docforms.typeofd', [4])
      ->whereNotNull('assessmentreports.regn')
      ->orderBy('assessmentreports.regn', 'ASC')

      ->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);
    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.pwdDabDashboard', compact('id', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  public function hearing($id, Request $request)
  {
    $pwdpinfos = DB::table('users')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
      ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->groupBy('assessmentreports.id')
      ->where('mboards.id', '=', $id)
      ->whereIn('docforms.typeofd', [1, 2])
      ->whereNotNull('assessmentreports.regn')
      ->orderBy('assessmentreports.regn', 'ASC')

      ->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);
    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.pwdDabDashboard', compact('id', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function hearingabs($id)
  {

    $user = Auth::user()->id;
    $user1 = Auth::user()->board;
    $pwdpinfos = DB::select("SELECT *  FROM bdistricts left join mboards on mboards.bdistrict_id = bdistricts.id left join docforms on mboards.id = board_id LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id  LEFT JOIN pwdpinfos on assessmentreports.pwdpinfos_id = pwdpinfos.id where docforms.typeofd in ('2' ,'1') and mboards.id = $id and assessmentreports.regn is null");

    $boards = Mboard::select('id', 'name')->get();
    $types = Type::select('id', 'name')->get();
    $natures = Nature::select('id', 'name')->get();
    $causes = Cause::select('id', 'name')->get();

    return view('frontside.layouts.pwddetails', compact('pwdpinfos', 'types', 'causes', 'natures', 'boards'));
  }

  public function hearmale($id, Request $request)
  {
    $pwdpinfos = DB::table('users')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
      ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->groupBy('assessmentreports.id')
      ->where('pwdpinfos.gender', '=', 'Male')
      ->where('mboards.id', '=', $id)
      ->whereIn('docforms.typeofd', [1, 2])
      ->whereNotNull('assessmentreports.regn')
      ->orderBy('assessmentreports.regn', 'ASC')

      ->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);
    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.pwdDabDashboard', compact('id', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function hearfemale($id, Request $request)
  {
    $pwdpinfos = DB::table('users')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
      ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->groupBy('assessmentreports.id')
      ->where('pwdpinfos.gender', '=', 'Female')
      ->where('mboards.id', '=', $id)
      ->whereIn('docforms.typeofd', [1, 2])
      ->whereNotNull('assessmentreports.regn')
      ->orderBy('assessmentreports.regn', 'ASC')

      ->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);
    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.pwdDabDashboard', compact('id', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function heartrans($id, Request $request)
  {
    $pwdpinfos = DB::table('users')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
      ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->groupBy('assessmentreports.id')
      ->where('pwdpinfos.gender', '=', 'Transgender')
      ->where('mboards.id', '=', $id)
      ->whereIn('docforms.typeofd', [1, 2])
      ->whereNotNull('assessmentreports.regn')
      ->orderBy('assessmentreports.regn', 'ASC')

      ->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);
    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.pwdDabDashboard', compact('id', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }



  public function fitpwd($id, Request $request)
  {
    $pwdpinfos = DB::table('users')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
      ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->groupBy('assessmentreports.id')
      ->where('mboards.id', '=', $id)
      ->where('assessmentreports.fittowork', '=', 'Yes')
      ->whereNotNull('assessmentreports.regn')
      ->orderBy('assessmentreports.regn', 'ASC')

      ->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);
    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.pwdDabDashboard', compact('id', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }



  // PAC director district and DAB

  //Irrelevant blade
  public function directorbydistrict(Request $request)
  {

    $provinces = Province::where('id', auth()->user()->province)->select('id', 'name')->get();
    $district = DB::table('bdistricts')->where('id', $request->adistrict)->select('id', 'name')->get();
    $board =  DB::table('mboards')->where('id', $request->aboard)->select('id', 'name')->get();
    $b = DB::table('mboards')
      ->rightjoin('bdistricts', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->rightjoin('provinces', 'bdistricts.province_id', '=', 'provinces.id')
      ->select('*')
      ->where('provinces.id', auth()->user()->province)

      ->get();
    $data = json_decode(json_encode($b), true);
    $types = Type::select('id', 'name')->get();

    return view('Director.directorDistrict', compact('types',  'data', 'provinces', 'district', 'board'));
  }

  public function pacqa(Request $request)
  {
    $provinces = Province::where('id', $request->aprovince)->select('id', 'name')->get();
    $district = DB::table('bdistricts')->where('id', $request->adistrict)->select('id', 'name')->get();
    $board =  DB::table('mboards')->where('id', $request->aboard)->select('id', 'name')->get();

    $b = DB::table('mboards')->select('*')->where('id', $request->aboard)->where('bdistrict_id', $request->adistrict)->get();
    $data = json_decode(json_encode($b), true);
    $types = Type::select('id', 'name')->get();
    return view('Director.directorRF', compact('types',  'data', 'provinces', 'district', 'board'));
  }

  public function notfitpwd($id, Request $request)
  {
    $pwdpinfos = DB::table('users')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
      ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->groupBy('assessmentreports.id')
      ->where('mboards.id', '=', $id)
      ->where('assessmentreports.fittowork', '=', 'No')
      ->whereNotNull('assessmentreports.regn')
      ->orderBy('assessmentreports.regn', 'ASC')

      ->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);
    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.pwdDabDashboard', compact('id', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  //Not in use
  public function notdefinefitpwd($id, Request $request)
  {
    $pwdpinfos = DB::table('users')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
      ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->groupBy('assessmentreports.id')
      ->where('mboards.id', '=', $id)
      ->where('assessmentreports.fittowork', '=', NULL)
      ->whereNotNull('assessmentreports.regn')
      ->orderBy('assessmentreports.regn', 'ASC')
      ->paginate(10)
      ->appends(request()->query());

    $types = Type::select('id', 'name')->get();

    return view(
      'Director.pwdDabDashboard',
      compact('types', 'pwdpinfos')
    )
      ->with('i', ($request->input('page', 1) - 1) * 10);
  }

  public function statuspwd(Request $request)
  {
    try {
      $in = DB::select("SELECT id from pwdpinfos where cnic = '$request->q'")[0]->id;
      $pwdp_id = DB::table('pwdpinfos')->where('cnic', '$request->q')->count();

      $sms3 = DB::select("SELECT * from docforms where pwdpinfos_id = $in and remarks is not null");
      if ($sms3 == true) {
        $sms3 = 1;
      } else {
        $sms3 = 0;
      }

      $pac_sms = DB::select("SELECT * from docforms where pwdpinfos_id = $in and pac_approval = '1'");
      if ($pac_sms == true) {
        $sms4 = 1;
      } else {
        $sms4 = 0;
      }
      try {
        $appoint_sms = DB::select("SELECT ddate from appointments where pwdpinfos_id = $in ")[0]->ddate;
        $n = str_split($appoint_sms, 10);
        $na = str_split($n['1'], 6);
        $am = 'قبل ازدوپہر ';
        $pm = 'بعدازدوپہر';
        if ($na['1'] == " AM") {
          $smsText = ' میڈیکل معائنے کے لیے آپ کی اپوائنٹمنٹ بُک ہو چکی ہے۔  آپ ' . $n['0'] . ' کو ' . $am . '' . $na['0'] . ' بجے اپنے متعلقہ ہسپتال میں تشریف لائیں۔';
          $smsTxt = ' میڈیکل معائنے کے لیے آپ کی اپوائنٹمنٹ بُک ہو چکی ہے۔  آپ ' . $n['0'] . ' کو ' . $am . '' . $na['0'] . ' اپنے متعلقہ ہسپتال میں تشریف لائیں۔';
        } else {
          $smsText = ' میڈیکل معائنے کے لیے آپ کی اپوائنٹمنٹ بُک ہو چکی ہے۔  آپ ' . $n['0'] . ' کو ' . $pm . '' . $na['0'] . ' بجے اپنے متعلقہ ہسپتال میں تشریف لائیں۔';
          $smsTxt = ' میڈیکل معائنے کے لیے آپ کی اپوائنٹمنٹ بُک ہو چکی ہے۔  آپ ' . $n['0'] . ' کو ' . $am . '' . $na['0'] . ' اپنے متعلقہ ہسپتال میں تشریف لائیں۔';
        }
      } catch (\Exception $exception) {
        $smsText = 'برائے مہربانی ڈاکٹر سے ملاقات کا بندوبست کریں۔';
        $smsTxt = 'برائے مہربانی ڈاکٹر سے ملاقات کا بندوبست کریں۔';
      }
      $reg = DB::table('assessmentreports')->select('id', 'regn')->where('pwdpinfos_id', '=', $in)->where('regn', '>', 0)->get();
      // dd($reg);
      if ($reg == '[]') {
        $regnText = 'آپ سرٹیفیکیٹ کے لیے قابل اطلاق نہیں ہیں۔';
      } else {
        $regn_sms = DB::select("SELECT regnum from assessmentreports where pwdpinfos_id = $in and  regn > '0'")[0]->regnum;
        $z = url('/');
        $hr = $z . '/' . $regn_sms;
        $regnText        = 'آپ کا سرٹیفیکیٹ آن لائن جاری کیا جا چکا ہے، آپ اپنا  سر ٹیفیکیٹ دئیے گئےآن لائن لنک پر جا کر دیکھ سکتے ہیں۔ ' . $hr . '';
      }

      $appoint = DB::select("SELECT id from appointments where pwdpinfos_id = ' $in'");

      $assessment = DB::table('assessmentreports')->select('id', 'regdep')->where('pwdpinfos_id', '=',  $in)->where('regdep', '=', 'Disabled')->count();

      $assessmentnotdis = DB::table('assessmentreports')->select('id', 'regdep')->where('pwdpinfos_id', '=',  $in)->where('regdep', '=', 'Not Disabled')->count();


      $doc = DB::select("SELECT id from docforms where pwdpinfos_id = ' $in'");

      $sw = DB::table('assessmentreports')->select('id', 'swofficerverified')->where('pwdpinfos_id', '=',  $in)->where('swofficerverified', '=', 'Yes')->get();

      $tech = DB::table('assessmentreports')->select('id', 'technicalmverified')->where('pwdpinfos_id', '=',  $in)->where('technicalmverified', '=', 'Yes')->get();

      $vocation = DB::table('assessmentreports')->select('id', 'vocationalmverified')->where('pwdpinfos_id', '=',  $in)->where('vocationalmverified', '=', 'Yes')->get();

      $cmd = DB::table('assessmentreports')->select('id', 'cmdhqverified')->where('pwdpinfos_id', '=',  $in)->where('cmdhqverified', '=', 'Yes')->get();

      $regn = DB::table('assessmentreports')->select('id', 'regn')->where('pwdpinfos_id', '=', $in)->where('regn', '>', 0)->get();


      if (empty($in)) {
        $a = 0;
      } else {
        $a = 1;
      }
      if (empty($appoint)) {
        $b = 0;
      } else {
        $b = 1;
      }
      if (empty($assessment)) {
        $c = 0;
      } else {
        $c = 1;
      }
      if (empty($doc)) {
        $d = 0;
      } else {
        $d = 1;
      }
      if ($sw->isEmpty()) {
        $e = 0;
      } else {
        $e = 1;
      }

      if ($tech->isEmpty()) {
        $f = 0;
      } else {
        $f = 1;
      }
      if ($vocation->isEmpty()) {
        $g = 0;
      } else {
        $g = 1;
      }
      if ($cmd->isEmpty()) {
        $h = 0;
      } else {
        $h = 1;
      }
      if ($regn->isEmpty()) {
        $all = 0;
      } else {
        $all = 1;
      }
      $i = 9;
    } catch (\Exception $e) {
      try {
        $ch = DB::select("SELECT pwdpinfos_id from assessmentreports where regnum = '$request->q'")[0]->pwdpinfos_id;

        $in = DB::select("SELECT id from pwdpinfos where id = '$ch'")[0]->id;

        $pwdp_id = DB::table('pwdpinfos')->where('id', '$ch')->count();

        $sms3 = DB::select("SELECT * from docforms where pwdpinfos_id = $in and remarks is not null");
        if ($sms3 == true) {
          $sms3 = 1;
        } else {
          $sms3 = 0;
        }

        $pac_sms = DB::select("SELECT * from docforms where pwdpinfos_id = $in and pac_approval = '1'");
        if ($pac_sms == true) {
          $sms4 = 1;
        } else {
          $sms4 = 0;
        }

        try {
          $appoint_sms = DB::select("SELECT ddate from appointments where pwdpinfos_id = $in ")[0]->ddate;
          $n = str_split($appoint_sms, 10);
          $na = str_split($n['1'], 6);
          $am = 'قبل ازدوپہر ';
          $pm = 'بعدازدوپہر';
          if ($na['1'] == " AM") {
            $smsText = ' میڈیکل معائنے کے لیے آپ کی اپوائنٹمنٹ بُک ہو چکی ہے۔  آپ ' . $n['0'] . ' کو ' . $am . '' . $na['0'] . ' بجے اپنے متعلقہ ہسپتال میں تشریف لائیں۔';
            $smsTxt = ' میڈیکل معائنے کے لیے آپ کی اپوائنٹمنٹ بُک ہو چکی ہے۔  آپ ' . $n['0'] . ' کو ' . $am . '' . $na['0'] . ' اپنے متعلقہ ہسپتال میں تشریف لائیں۔';
          } else {
            $smsText = ' میڈیکل معائنے کے لیے آپ کی اپوائنٹمنٹ بُک ہو چکی ہے۔  آپ ' . $n['0'] . ' کو ' . $pm . '' . $na['0'] . ' بجے اپنے متعلقہ ہسپتال میں تشریف لائیں۔';
            $smsTxt = ' میڈیکل معائنے کے لیے آپ کی اپوائنٹمنٹ بُک ہو چکی ہے۔  آپ ' . $n['0'] . ' کو ' . $am . '' . $na['0'] . ' اپنے متعلقہ ہسپتال میں تشریف لائیں۔';
          }
        } catch (\Exception $exception) {
          $smsText = 'برائے مہربانی ڈاکٹر سے ملاقات کا بندوبست کریں۔';
          $smsTxt = 'برائے مہربانی ڈاکٹر سے ملاقات کا بندوبست کریں۔';
        }

        $reg = DB::table('assessmentreports')->select('id', 'regn')->where('pwdpinfos_id', '=', $in)->where('regn', '>', 0)->get();
        // dd($reg);
        if ($reg == '[]') {
          $regnText = 'آپ سرٹیفیکیٹ کے لیے قابل اطلاق نہیں ہیں۔';
        } else {
          $regn_sms = DB::select("SELECT regnum from assessmentreports where pwdpinfos_id = $in and  regn > '0'")[0]->regnum;
          $z = url('/');
          $hr = $z . '/' . $regn_sms;
          $regnText        = 'آپ کا سرٹیفیکیٹ آن لائن جاری کیا جا چکا ہے، آپ اپنا  سر ٹیفیکیٹ دئیے گئےآن لائن لنک پر جا کر دیکھ سکتے ہیں۔ ' . $hr . '';
        }

        $appoint = DB::select("SELECT id from appointments where pwdpinfos_id = ' $in'");

        $assessment = DB::table('assessmentreports')->select('id', 'regdep')->where('pwdpinfos_id', '=',  $in)->where('regdep', '=', 'Disabled')->count();

        $assessmentnotdis = DB::table('assessmentreports')->select('id', 'regdep')->where('pwdpinfos_id', '=',  $in)->where('regdep', '=', 'Not Disabled')->count();


        $doc = DB::select("SELECT id from docforms where pwdpinfos_id = ' $in'");

        $sw = DB::table('assessmentreports')->select('id', 'swofficerverified')->where('pwdpinfos_id', '=',  $in)->where('swofficerverified', '=', 'Yes')->get();

        $tech = DB::table('assessmentreports')->select('id', 'technicalmverified')->where('pwdpinfos_id', '=',  $in)->where('technicalmverified', '=', 'Yes')->get();

        $vocation = DB::table('assessmentreports')->select('id', 'vocationalmverified')->where('pwdpinfos_id', '=',  $in)->where('vocationalmverified', '=', 'Yes')->get();

        $cmd = DB::table('assessmentreports')->select('id', 'cmdhqverified')->where('pwdpinfos_id', '=',  $in)->where('cmdhqverified', '=', 'Yes')->get();

        $regn = DB::table('assessmentreports')->select('id', 'regn')->where('pwdpinfos_id', '=', $in)->where('regn', '>', 0)->get();


        if (empty($in)) {
          $a = 0;
        } else {
          $a = 1;
        }
        if (empty($appoint)) {
          $b = 0;
        } else {
          $b = 1;
        }
        if (empty($assessment)) {
          $c = 0;
        } else {
          $c = 1;
        }
        if (empty($doc)) {
          $d = 0;
        } else {
          $d = 1;
        }
        if ($sw->isEmpty()) {
          $e = 0;
        } else {
          $e = 1;
        }

        if ($tech->isEmpty()) {
          $f = 0;
        } else {
          $f = 1;
        }
        if ($vocation->isEmpty()) {
          $g = 0;
        } else {
          $g = 1;
        }
        if ($cmd->isEmpty()) {
          $h = 0;
        } else {
          $h = 1;
        }
        if ($regn->isEmpty()) {
          $all = 0;
        } else {
          $all = 1;
        }
        $i = 9;

        return view('status.TrackingStatus')->with(compact('a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'all', 'smsText', 'smsTxt', 'regnText', 'pwdp_id', 'sms3', 'sms4'));
      } catch (\Exception $e) {
        return Redirect::back()->withErrors(['msg' => 'Kindly Enter Correct CNIC/Data Not Found']);
      }
    }
    return view('status.TrackingStatus')->with(compact('a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'all', 'smsText', 'smsTxt', 'regnText', 'pwdp_id', 'sms3', 'sms4'));
  }
  public function notdisabled(Request $request)

  {
    $id = auth()->user()->id;
    $pwdpinfo = DB::table('pwdpinfos')

      ->leftjoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')

      ->leftjoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')

      ->where('pwdpinfos.user_id', '=', $id)

      ->where('assessmentreports.regdep', '=', 'Not Disabled')

      ->first();

    $districts = Bdistrict::select('id', 'name')->get();

    $boards = Mboard::select('id', 'name')->get();

    return view('status.notdisabledletter', compact('pwdpinfo', 'districts', 'boards'));
  }

  public function dcrcreports(Request $request)
  {
    $user_district = auth()->user()->district;
    $districtwise = $request->district;
    $date = $request->date;
    $dcrcsQuery = DB::table('monthly_reports')
      ->join('bdistricts', 'monthly_reports.district_id', '=', 'bdistricts.id');

    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $district = bdistrict::where('id', $user_district)->select('id', 'name')->get();
      $dcrcsQuery->where('district_id', $user_district);
    } else {
      $district = bdistrict::select('id', 'name')->get();
    }
    $dcrcs = $dcrcsQuery->select('*')->get();
    $jsonDecodePwdpinfos = json_decode($dcrcs);
    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($district as $b) {
        if ($b->id == $dat->district_id) {
          $dat->district_id = $b->name;
        }
      }
    }

    return view('Reports.DCRCreport', compact('jsonDecodePwdpinfos', 'district', 'districtwise', 'date', 'user_district'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  public function dmcreports(Request $request)

  {
    $user_district = auth()->user()->district;
    $districtwise = $request->district;
    $date = $request->date;
    $dmcsQuery = DB::table('monthly_reports')
      ->join('bdistricts', 'monthly_reports.district_id', '=', 'bdistricts.id');
    if ((auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare'))) {
      $district = bdistrict::where('id', $user_district)->select('id', 'name')->get();
      $dmcsQuery->where('district_id', $user_district);
    } else {
      $district = bdistrict::select('id', 'name')->get();
    }
    $dmcs = $dmcsQuery->select('*')->get();
    $jsonDecodePwdpinfos = json_decode($dmcs);
    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($district as $b) {
        if ($b->id == $dat->district_id) {
          $dat->district_id = $b->name;
        }
      }
    }
    return view('Reports.DMCreport', compact('jsonDecodePwdpinfos', 'districtwise', 'date', 'user_district'));
  }

  public function dfcreports(Request $request)
  {
    $user_district = auth()->user()->district;
    $districtwise = $request->district;
    $date = $request->date;
    $dfcsQuery = DB::table('monthly_reports')
      ->join('bdistricts', 'monthly_reports.district_id', '=', 'bdistricts.id');
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $district = bdistrict::where('id', $user_district)->select('id', 'name')->get();
      $dfcsQuery->where('district_id', $user_district);
    } else {
      $district = bdistrict::select('id', 'name')->get();
    }
    $dfcs = $dfcsQuery->select('*')->get();
    $jsonDecodePwdpinfos = json_decode($dfcs);
    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($district as $b) {
        if ($b->id == $dat->district_id) {
          $dat->district_id = $b->name;
        }
      }
    }
    return view('Reports.DFCreport', compact('jsonDecodePwdpinfos', 'districtwise', 'date', 'user_district', 'district'));
  }

  // public function pwdreports(Request $request)
  // {
  //     $currentYear = date('Y');
  //     $currentMonth = date('m');

  //     $weeks = [
  //         ['start' => '01', 'end' => '07'],
  //         ['start' => '08', 'end' => '14'],
  //         ['start' => '15', 'end' => '21'],
  //         ['start' => '22', 'end' => '28'],
  //         ['start' => '29', 'end' => '31'],
  //     ];

  //     $selectStatements = [];

  //     foreach ($weeks as $week) {
  //         $start_date = "{$currentYear}-{$currentMonth}-{$week['start']}";
  //         $end_date = "{$currentYear}-{$currentMonth}-{$week['end']}";

  //         $selectStatements[] = "COUNT(CASE WHEN regdate BETWEEN '{$start_date}' AND '{$end_date}' THEN pwdpinfos.id END) AS count_{$week['start']}_{$week['end']}";
  //         $selectStatements[] = "COUNT(CASE WHEN (regdate BETWEEN '{$start_date}' AND '{$end_date}') AND pwdpinfos.id IN (SELECT pwdpinfos_id FROM docforms WHERE typeofd IN (6,7)) THEN pwdpinfos.id END) AS docform_6_7_{$week['start']}_{$week['end']}";
  //         $selectStatements[] = "COUNT(CASE WHEN (regdate BETWEEN '{$start_date}' AND '{$end_date}') AND pwdpinfos.id IN (SELECT pwdpinfos_id FROM docforms WHERE typeofd IN (1,2)) THEN pwdpinfos.id END) AS docform_1_2_{$week['start']}_{$week['end']}";
  //         $selectStatements[] = "COUNT(CASE WHEN (regdate BETWEEN '{$start_date}' AND '{$end_date}') AND pwdpinfos.id IN (SELECT pwdpinfos_id FROM docforms WHERE typeofd IN (9)) THEN pwdpinfos.id END) AS docform_9_{$week['start']}_{$week['end']}";
  //         $selectStatements[] = "COUNT(CASE WHEN (regdate BETWEEN '{$start_date}' AND '{$end_date}') AND pwdpinfos.id IN (SELECT pwdpinfos_id FROM docforms WHERE typeofd IN (4)) THEN pwdpinfos.id END) AS docform_4_{$week['start']}_{$week['end']}";
  //         $selectStatements[] = "COUNT(CASE WHEN (regdate BETWEEN '{$start_date}' AND '{$end_date}') AND pwdpinfos.id IN (SELECT pwdpinfos_id FROM docforms WHERE typeofd IN (3)) THEN pwdpinfos.id END) AS docform_3_{$week['start']}_{$week['end']}";
  //         $selectStatements[] = "COUNT(CASE WHEN (regdate BETWEEN '{$start_date}' AND '{$end_date}') AND pwdpinfos.id IN (SELECT pwdpinfos_id FROM assessmentreports WHERE regdep LIKE 'N%') THEN pwdpinfos.id END) AS assessmentreport_N_{$week['start']}_{$week['end']}";
  //     }

  //     $query = "
  //         SELECT
  //             " . implode(",\n        ", $selectStatements) . "
  //         FROM
  //             pwdpinfos
  //     ";

  //     $results = DB::select(DB::raw($query));
  //     // dd($results);

  //       return view('Reports.PWDreport', compact('results'));
  // }

  public function pwdreports(Request $request)
  {
    $monthYear = $request->input('month_year');

    if ($monthYear) {
      $formattedDate = date('F Y', strtotime($monthYear));
      $results = $this->generatePWDReportQuery($monthYear);
    } else {
      $formattedDate = date('F Y');
      $results = $this->generatePWDReportQuery(date('Y-m'));
    }


    return view('Reports.PWDreport', compact('results', 'formattedDate'));
  }


  private function generatePWDReportQuery($monthYear)
  {
    $date = Carbon::parse($monthYear);
    $currentYear = $date->format('Y');
    $currentMonth = $date->format('m');

    $weeks = [
      ['start' => '01', 'end' => '07'],
      ['start' => '08', 'end' => '14'],
      ['start' => '15', 'end' => '21'],
      ['start' => '22', 'end' => '28'],
      ['start' => '29', 'end' => '31'],
    ];

    $selectStatements = [];

    foreach ($weeks as $week) {
      $start_date = "{$currentYear}-{$currentMonth}-{$week['start']}";
      $end_date = "{$currentYear}-{$currentMonth}-{$week['end']}";

      $selectStatements[] = "COUNT(CASE WHEN regdate BETWEEN '{$start_date}' AND '{$end_date}' THEN pwdpinfos.id END) AS count_{$week['start']}_{$week['end']}";
      $selectStatements[] = "COUNT(CASE WHEN (regdate BETWEEN '{$start_date}' AND '{$end_date}') AND pwdpinfos.id IN (SELECT pwdpinfos_id FROM docforms WHERE typeofd IN (6,7)) THEN pwdpinfos.id END) AS docform_6_7_{$week['start']}_{$week['end']}";
      $selectStatements[] = "COUNT(CASE WHEN (regdate BETWEEN '{$start_date}' AND '{$end_date}') AND pwdpinfos.id IN (SELECT pwdpinfos_id FROM docforms WHERE typeofd IN (1,2)) THEN pwdpinfos.id END) AS docform_1_2_{$week['start']}_{$week['end']}";
      $selectStatements[] = "COUNT(CASE WHEN (regdate BETWEEN '{$start_date}' AND '{$end_date}') AND pwdpinfos.id IN (SELECT pwdpinfos_id FROM docforms WHERE typeofd IN (9)) THEN pwdpinfos.id END) AS docform_9_{$week['start']}_{$week['end']}";
      $selectStatements[] = "COUNT(CASE WHEN (regdate BETWEEN '{$start_date}' AND '{$end_date}') AND pwdpinfos.id IN (SELECT pwdpinfos_id FROM docforms WHERE typeofd IN (4)) THEN pwdpinfos.id END) AS docform_4_{$week['start']}_{$week['end']}";
      $selectStatements[] = "COUNT(CASE WHEN (regdate BETWEEN '{$start_date}' AND '{$end_date}') AND pwdpinfos.id IN (SELECT pwdpinfos_id FROM docforms WHERE typeofd IN (3)) THEN pwdpinfos.id END) AS docform_3_{$week['start']}_{$week['end']}";
      $selectStatements[] = "COUNT(CASE WHEN (regdate BETWEEN '{$start_date}' AND '{$end_date}') AND pwdpinfos.id IN (SELECT pwdpinfos_id FROM assessmentreports WHERE regdep LIKE 'N%') THEN pwdpinfos.id END) AS assessmentreport_N_{$week['start']}_{$week['end']}";
    }

    $query = "
          SELECT
              " . implode(",\n        ", $selectStatements) . "
          FROM
              pwdpinfos
      ";

    return DB::select(DB::raw($query));
  }




  //Required variables not compacted to blade
  public function allreportsearch(Request $request)
  {

    $district = bdistrict::select('id', 'name')->get();
    $dcrcs = DB::table('monthly_reports')->where('date', '=', $request->date)->select('*')->paginate(10)->appends(request()->query());

    return view('Reports.DCRCreport', compact('dcrcs', 'district'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  public function notdisabledverification($cnic)
  {

    $id = DB::select("SELECT user_id from pwdpinfos where cnic = '$cnic'")[0]->user_id;
    // dd($id);

    $pwdpinfo = DB::table('pwdpinfos')

      ->leftjoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')

      ->leftjoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')

      ->where('pwdpinfos.user_id', '=', $id)

      ->where('assessmentreports.regdep', '=', 'Not Disabled')

      ->first();

    $districts = Bdistrict::select('id', 'name')->get();

    $boards = Mboard::select('id', 'name')->get();

    return view('status.notdisabledletter', compact('pwdpinfo', 'districts', 'boards'));
  }
  // PDF - done = remove dates
  public function pdfdab(Request $request)
  {
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {

      $user_district = auth()->user()->district;
      $user = Auth::user()->id;
      $pwds = DB::select("SELECT COUNT(Distinct assessmentreports.id) as pwd
          FROM users
          INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
          INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
          INNER JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
          INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
          Inner JOIN mboards on mboards.id = assessmentreports.aboard
          where assessmentreports.regn IS NOT NULL
          and bdistricts.id = '$user_district'
          and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports)");

      if ($request->aprovince == NULL && $request->adistrict == NULL && $request->aboard == NULL && $request->from_date == NULL && $request->to_date == NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL && $request->religion != NULL) {
        $totaldabs = User::select(
          'bdistricts.name as dname',
          'mboards.name as bname',
          'mboards.id as bid',
          \DB::raw('COUNT(DISTINCT CASE when assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd'),
          \DB::raw('COUNT(DISTINCT CASE WHEN docforms.typeofd in ("7","6") and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy'),
          \DB::raw('COUNT(DISTINCT CASE WHEN docforms.typeofd in ("7","6") and pwdpinfos.gender = "Female" and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy'),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand"),
          \DB::raw("COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning"),
          \DB::raw(" COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning"),
          \DB::raw(" COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning"),
          \DB::raw("COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual"),
          \DB::raw("COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork"),
          \DB::raw("COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork"),
          \DB::raw("COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork"),
        )
          ->join('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
          ->join('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
          ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'assessmentreports.pwdpinfos_id')
          ->join('bdistricts', 'bdistricts.id', '=', 'assessmentreports.adistrict')
          ->join('mboards', 'mboards.id', '=', 'assessmentreports.aboard')
          ->where('bdistricts.id', '=', $user_district)
          ->groupBy('mboards.name')
          ->orderBy('mboards.id');
        if ($request->religion === 'Muslim') {
          $totaldabs->where(function ($totaldabs) {
            $totaldabs->whereIN('pwdpinfos.religion', ['Islam', 'Muslim']);
          });
        } else if ($request->religion === 'NonMuslim') {
          $totaldabs->where(function ($totaldabs) {
            $totaldabs->whereIN('pwdpinfos.religion', ['Non-Muslim', 'Christian', 'Other']);
          });
        } else if ($request->religion == 'Notdefined') {
          $totaldabs->where(function ($totaldabs) {
            $totaldabs->whereIN('pwdpinfos.religion', ['', 'Select any option']);
          });
        }
        $totaldabs = $totaldabs->get();
      }
      // P - done
      else if ($request->aprovince != NULL && $request->adistrict == NULL && $request->aboard == NULL && $request->from_date == NULL && $request->to_date == NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL && $request->religion == NULL) {

        if ($request->aprovince != (auth()->user()->province)) {
          return redirect()->back()->with('message', 'You do not have permission to view this');
        }
        $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
            COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

            COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

            COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


            COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

            COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

            COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
            COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
            COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
            FROM users
              INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
              INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
              LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
              INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
              Inner JOIN mboards on mboards.id = assessmentreports.aboard
            WHERE  assessmentreports.aprovince = '$request->aprovince'
            AND bdistricts.id = '$user_district'
            GROUP by mboards.name order by mboards.id");
      }
      // PD - done
      elseif ($request->aprovince != NULL && $request->adistrict != NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL && $request->religion == NULL) {

        if ($request->adistrict != $user_district) {
          return redirect()->back()->with('message', 'You do not have permission to view this');
        }

        $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
            COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

            COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

            COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


            COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

            COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

            COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
            COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
            COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
            FROM users
                INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
                INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
                LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
                INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
                Inner JOIN mboards on mboards.id = assessmentreports.aboard
            where
            assessmentreports.aprovince = '$request->aprovince'
            and assessmentreports.adistrict = '$request->adistrict'
            GROUP by mboards.name order by mboards.id");
      } elseif ($request->adistrict != NULL && $request->adistrict != NULL && $request->aboard != NULL && $request->from_date == NULL && $request->to_date == NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL && $request->religion == NULL) {

        if ($user_district != $request->adistrict) {
          return redirect()->back()->with('message', 'You do not have permission to view this');
        }


        $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          where
          assessmentreports.aprovince = '$request->aprovince'
          and assessmentreports.adistrict = '$request->adistrict'
          and assessmentreports.aboard = '$request->aboard'
          GROUP by mboards.name order by mboards.id");
      }
      // date_to_from - done
      elseif ($request->aprovince == NULL && $request->adistrict == NULL && $request->from_date != NULL && $request->to_date != NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL && $request->religion == NULL) {

        $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          where (pwdpinfos.regdate BETWEEN '$request->from_date' and '$request->to_date')
          AND bdistricts.id = '$user_district'
          GROUP by mboards.name order by mboards.id");
      }
      // P-date2to4 - done
      elseif ($request->aprovince != NULL && $request->adistrict == '' && $request->aboard == ''  && $request->from_date != NULL && $request->to_date != NULL &&  $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL && $request->religion == NULL) {

        if ($request->aprovince != (auth()->user()->province)) {
          return redirect()->back()->with('message', 'You do not have permission to view this');
        }

        $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          where
          assessmentreports.aprovince = '$request->aprovince'
          AND (pwdpinfos.regdate BETWEEN '$request->from_date' and '$request->to_date')
          AND bdistricts.id = '$user_district'
          GROUP by mboards.name order by mboards.id");
      }
      // PDB-Date - done
      elseif ($request->aprovince != NULL && $request->adistrict != NULL && $request->aboard != NULL && $request->from_date != NULL && $request->to_date != NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL && $request->religion == NULL) {

        if ($user_district != $request->adistrict) {
          return redirect()->back()->with('message', 'You do not have permission to view this');
        }

        $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          where
          assessmentreports.aprovince = '$request->aprovince'
          and assessmentreports.adistrict = '$request->adistrict'
          and assessmentreports.aboard = '$request->aboard'
          AND (pwdpinfos.regdate BETWEEN '$request->from_date' and '$request->to_date')
          GROUP by mboards.name order by mboards.id");
      }
      // PD-Date - done
      elseif ($request->aprovince != NULL && $request->adistrict != NULL && $request->aboard == '' && $request->from_date != NULL && $request->to_date != NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL && $request->religion == NULL) {

        if ($user_district != $request->adistrict) {
          return redirect()->back()->with('message', 'You do not have permission to view this');
        }

        $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          where
          assessmentreports.aprovince = '$request->aprovince'
          and assessmentreports.adistrict = '$request->adistrict'
          AND (pwdpinfos.regdate BETWEEN '$request->from_date' and '$request->to_date')
          GROUP by mboards.name order by mboards.id");
      }
      // age- done
      elseif ($request->aprovince == NULL && $request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage != NULL && $request->fromage != NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL && $request->religion == NULL) {
        $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          where bdistricts.id = '$user_district'
          AND DATE_FORMAT(FROM_DAYS(DATEDIFF(NOW(), pwdpinfos.dob)), '%Y') + 0  BETWEEN  '$request->fromage' AND '$request->toage'
          GROUP by mboards.name order by mboards.id");
      }
      // Yearwise -- done
      elseif ($request->aprovince == NULL && $request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL  && $request->quatered == NULL && $request->yearwise != NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == '' && $request->fit == NULL && $request->religion == NULL) {
        $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          where pwdpinfos.regdate LIKE '$request->yearwise%'
          and bdistricts.id = '$user_district'
          GROUP by mboards.name order by mboards.id");
      } else {
        $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
              COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
              COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
              COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
              COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
              COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

              COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
              COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
              COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
              COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

              COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
              COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
              COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
              COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


              COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
              COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
              COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
              COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

              COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
              COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
              COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
              COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

              COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
              COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
              COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
              FROM users
                INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
                INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
                LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
                INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
                Inner JOIN mboards on mboards.id = assessmentreports.aboard
                WHERE bdistricts.id = '$user_district'
              GROUP by mboards.name order by mboards.id");
      }


      $pdf = PDF::loadView('frontside.layouts.pdfdab', array('totaldabs' => $totaldabs, 'pwds' => $pwds))->setOptions(['defaultFont' => 'sans-serif'])->setPaper('a4', 'landscape');
      return $pdf->download('report.pdf');
    } else {

      $user = Auth::user()->id;



      $pwds = DB::select("SELECT COUNT(Distinct assessmentreports.id) as pwd
          FROM users
          INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
          INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
          INNER JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
          INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
          Inner JOIN mboards on mboards.id = assessmentreports.aboard
          where assessmentreports.regn IS NOT NULL and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports)");

      if ($request->aprovince == NULL && $request->adistrict == NULL && $request->aboard == NULL && $request->from_date == NULL && $request->to_date == NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL && $request->religion != NULL) {
        $totaldabs = User::select(
          'bdistricts.name as dname',
          'mboards.name as bname',
          'mboards.id as bid',
          \DB::raw('COUNT(DISTINCT CASE when assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd'),
          \DB::raw('COUNT(DISTINCT CASE WHEN docforms.typeofd in ("7","6") and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy'),
          \DB::raw('COUNT(DISTINCT CASE WHEN docforms.typeofd in ("7","6") and pwdpinfos.gender = "Female" and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy'),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand"),
          \DB::raw("COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning"),
          \DB::raw(" COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning"),
          \DB::raw(" COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning"),
          \DB::raw("COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual"),
          \DB::raw("COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork"),
          \DB::raw("COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork"),
          \DB::raw("COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork"),
        )
          ->join('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
          ->join('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
          ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'assessmentreports.pwdpinfos_id')
          ->join('bdistricts', 'bdistricts.id', '=', 'assessmentreports.adistrict')
          ->join('mboards', 'mboards.id', '=', 'assessmentreports.aboard')
          ->groupBy('mboards.name')
          ->orderBy('mboards.id');
        if ($request->religion === 'Muslim') {
          $totaldabs->where(function ($totaldabs) {
            $totaldabs->whereIN('pwdpinfos.religion', ['Islam', 'Muslim']);
          });
        } else if ($request->religion === 'NonMuslim') {
          $totaldabs->where(function ($totaldabs) {
            $totaldabs->whereIN('pwdpinfos.religion', ['Non-Muslim', 'Christian', 'Other']);
          });
        } else if ($request->religion == 'Notdefined') {
          $totaldabs->where(function ($totaldabs) {
            $totaldabs->whereIN('pwdpinfos.religion', ['', 'Select any option']);
          });
        }
        $totaldabs = $totaldabs->get();
      }
      // P - done
      else if ($request->aprovince != NULL && $request->adistrict == NULL && $request->aboard == NULL && $request->from_date == NULL && $request->to_date == NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL && $request->religion == NULL) {

        $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
            COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

            COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

            COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


            COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

            COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

            COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
            COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
            COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
            FROM users
              INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
              INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
              LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
              INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
              Inner JOIN mboards on mboards.id = assessmentreports.aboard
            WHERE  assessmentreports.aprovince = '$request->aprovince'
            GROUP by mboards.name order by mboards.id");
        // $a = 1 ;
        // dd($a);
      }
      // PD - done
      elseif ($request->aprovince != NULL && $request->adistrict != NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL && $request->religion == NULL) {
        // dd('pd');
        $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
            COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

            COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

            COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


            COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
            COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

            COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
            COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

            COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
            COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
            COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
            FROM users
                INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
                INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
                LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
                INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
                Inner JOIN mboards on mboards.id = assessmentreports.aboard
            where
            assessmentreports.aprovince = '$request->aprovince'
            and assessmentreports.adistrict = '$request->adistrict'
            GROUP by mboards.name order by mboards.id");
        // $a = 2 ;
        // dd($a);
      }
      // PDB - done
      elseif ($request->adistrict != NULL && $request->adistrict != NULL && $request->aboard != NULL && $request->from_date == NULL && $request->to_date == NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL && $request->religion == NULL) {
        $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          where
          assessmentreports.aprovince = '$request->aprovince'
          and assessmentreports.adistrict = '$request->adistrict'
          and assessmentreports.aboard = '$request->aboard'
          GROUP by mboards.name order by mboards.id");
        // dd($totaldabs);
        // $a = 3;
        // dd($a);
      }
      // date_to_from - done
      elseif ($request->aprovince == NULL && $request->adistrict == NULL && $request->from_date != NULL && $request->to_date != NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL && $request->religion == NULL) {
        $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          where
          (pwdpinfos.regdate BETWEEN '$request->from_date' and '$request->to_date')
          GROUP by mboards.name order by mboards.id");
      }
      // P-date2to4 - done
      elseif ($request->aprovince != NULL && $request->adistrict == '' && $request->aboard == ''  && $request->from_date != NULL && $request->to_date != NULL &&  $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL && $request->religion == NULL) {

        $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          where
          assessmentreports.aprovince = '$request->aprovince'
          AND (pwdpinfos.regdate BETWEEN '$request->from_date' and '$request->to_date')
          GROUP by mboards.name order by mboards.id");
      }
      // PDB-Date - done
      elseif ($request->aprovince != NULL && $request->adistrict != NULL && $request->aboard != NULL && $request->from_date != NULL && $request->to_date != NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL && $request->religion == NULL) {
        $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          where
          assessmentreports.aprovince = '$request->aprovince'
          and assessmentreports.adistrict = '$request->adistrict'
          and assessmentreports.aboard = '$request->aboard'
          AND (pwdpinfos.regdate BETWEEN '$request->from_date' and '$request->to_date')
          GROUP by mboards.name order by mboards.id");
      }
      // PD-Date - done
      elseif ($request->aprovince != NULL && $request->adistrict != NULL && $request->aboard == '' && $request->from_date != NULL && $request->to_date != NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL && $request->religion == NULL) {
        $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          where
          assessmentreports.aprovince = '$request->aprovince'
          and assessmentreports.adistrict = '$request->adistrict'
          AND (pwdpinfos.regdate BETWEEN '$request->from_date' and '$request->to_date')
          GROUP by mboards.name order by mboards.id");
        // dd($totaldabs);
        // $a = '7-PD_DaTE';
        // dd($a);
      }
      // age- done
      elseif ($request->aprovince == NULL && $request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage != NULL && $request->fromage != NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL && $request->religion == NULL) {
        $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          where
          DATE_FORMAT(FROM_DAYS(DATEDIFF(NOW(), pwdpinfos.dob)), '%Y') + 0  BETWEEN  '$request->fromage' AND '$request->toage'
          GROUP by mboards.name order by mboards.id");
      }
      // Yearwise -- done
      elseif ($request->aprovince == NULL && $request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL  && $request->quatered == NULL && $request->yearwise != NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == '' && $request->fit == NULL && $request->religion == NULL) {
        $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
          COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


          COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
          COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

          COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
          COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

          COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
          COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
          FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
          where
          pwdpinfos.regdate LIKE '$request->yearwise%'
          GROUP by mboards.name order by mboards.id");
      } else {
        $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
              COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
              COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
              COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
              COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
              COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

              COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
              COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
              COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
              COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

              COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
              COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
              COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
              COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


              COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
              COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
              COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
              COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

              COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
              COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
              COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
              COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

              COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
              COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
              COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
              FROM users
                INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
                INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
                LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
                INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
                Inner JOIN mboards on mboards.id = assessmentreports.aboard
              GROUP by mboards.name order by mboards.id");
      }


      $pdf = PDF::loadView('frontside.layouts.pdfdab', array(
        'totaldabs' => $totaldabs,
        'pwds' => $pwds
      ))
        ->setOptions(['defaultFont' => 'sans-serif'])
        ->setPaper('a4', 'landscape');
      return $pdf->download('report.pdf');
    }
  }
  // PDF - done = remove date-ok 19-7-23
  public function pdfquery(Request $request)
  {
    $req = $request->req;
    $user = Auth::user()->id;
    $pwds = DB::select("SELECT COUNT(Distinct assessmentreports.id) as pwd
      FROM users
      INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
      INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
      INNER JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
      INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
      Inner JOIN mboards on mboards.id = assessmentreports.aboard
      where assessmentreports.regn IS NOT NULL and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports)");

    // type 1 - done-ok
    if ($req == 'type1') {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,
        mboards.name as bname,
        mboards.id as bid,
        COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as phy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

        COUNT(DISTINCT Case when docforms.typeofd in ('7','6') and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when docforms.typeofd in ('7','6') and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
        COUNT(DISTINCT Case when docforms.typeofd in ('7','6') and assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork

        FROM users
              INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
              INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
              LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
              INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
              Inner JOIN mboards on mboards.id = assessmentreports.aboard
        GROUP by mboards.name order by mboards.id");
    }
    // type 2 - done-ok
    elseif ($req == 'type2') {

      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
        COUNT(DISTINCT CASE when assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

        COUNT(DISTINCT Case when docforms.typeofd  = '9' and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when docforms.typeofd  = '9' and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
        COUNT(DISTINCT Case when docforms.typeofd  = '9' and assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork

        FROM users
              INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
              INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
              LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
              INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
              Inner JOIN mboards on mboards.id = assessmentreports.aboard
        -- where pwdpinfos.regdate>'2021-10-01'
        GROUP by mboards.name order by mboards.id");
    }
    // type 3- done-ok
    elseif ($req == 'type3') {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
        COUNT(DISTINCT CASE when  assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,

        COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

        COUNT(DISTINCT Case when docforms.typeofd in ('2','1') and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when docforms.typeofd in ('2','1') and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
        COUNT(DISTINCT Case when docforms.typeofd in ('2','1') and assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork

        FROM users
              INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
              INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
              LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
              INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
              Inner JOIN mboards on mboards.id = assessmentreports.aboard
        -- where pwdpinfos.regdate>'2021-10-01'
        GROUP by mboards.name order by mboards.id ");
    }
    // type 4- done-ok
    elseif ($req == 'type4') {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
        COUNT(DISTINCT CASE when  assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
        COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,
        COUNT(DISTINCT Case when docforms.typeofd = '4' and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when docforms.typeofd = '4' and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
        COUNT(DISTINCT Case when docforms.typeofd = '4' and assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork

        FROM users
              INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
              INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
              LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
              INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
              Inner JOIN mboards on mboards.id = assessmentreports.aboard
        -- where pwdpinfos.regdate>'2021-10-01'
        GROUP by mboards.name order by mboards.id ");
    }
    // type 5- done-ok
    elseif ($req == 'type5') {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
        COUNT(DISTINCT CASE when  assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
        COUNT(DISTINCT CASE WHEN  docforms.typeofd= '3' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as willibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fwillibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mwillibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as twillibrand,
        COUNT(DISTINCT Case when docforms.typeofd = '3' and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when docforms.typeofd = '3' and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
        COUNT(DISTINCT Case when docforms.typeofd = '3' and assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork

        FROM users
              INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
              INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
              LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
              INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
              Inner JOIN mboards on mboards.id = assessmentreports.aboard
        -- where pwdpinfos.regdate>'2021-10-01'
        GROUP by mboards.name order by mboards.id ");
    }
    // Yes - done-ok
    elseif ($req == 'Yes') {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
        COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and   docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and   docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,
        COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
        FROM users
          INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
          INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
          LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
          INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
          Inner JOIN mboards on mboards.id = assessmentreports.aboard
        GROUP by mboards.name order by mboards.id");
      // dd($req);
    }
    //  NO - done-ok
    elseif ($req == 'No') {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
        COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and   docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and   docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,
        COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
        FROM users
          INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
          INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
          LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
          INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
          Inner JOIN mboards on mboards.id = assessmentreports.aboard
        GROUP by mboards.name order by mboards.id");
      // dd($totaldabs);
    }
    //  NO - done-ok
    elseif ($req == 'Notdefined') {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
        COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS  NULL and  docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS  NULL and  docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS  NULL and  docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS  NULL and  docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS  NULL and  docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS  NULL and  docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS  NULL and  docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS  NULL and  docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS  NULL and  docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS  NULL and  docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS  NULL and  docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS  NULL and  docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS  NULL and   docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS  NULL and  docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS  NULL and  docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS  NULL and  docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS  NULL and   docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS  NULL and  docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS  NULL and  docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS  NULL and  docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,
        COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
        FROM users
          INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
          INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
          LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
          INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
          Inner JOIN mboards on mboards.id = assessmentreports.aboard
        GROUP by mboards.name order by mboards.id");
      // dd($totaldabs);
    }
    // Male - done-ok
    elseif ($req === 'Male') {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
        COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


        COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

        COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

        COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Male'  and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork = 'No'and pwdpinfos.gender='Male'  and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and pwdpinfos.gender='Male'  and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
        FROM users
          INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
          INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
          LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
          INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
          Inner JOIN mboards on mboards.id = assessmentreports.aboard
        GROUP by mboards.name order by mboards.id");
    }
    // Female - done-ok
    elseif ($req === 'Female') {

      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
        COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,


        COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,

        COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,

        COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes'and pwdpinfos.gender='Female'  and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork = 'No'and pwdpinfos.gender='Female'  and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and pwdpinfos.gender='Female'  and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
        FROM users
          INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
          INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
          LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
          INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
          Inner JOIN mboards on mboards.id = assessmentreports.aboard
        GROUP by mboards.name order by mboards.id");
      // dd($totaldabs);
    }
    // Trans - done-ok
    elseif ($req == 'Transgender') {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
        COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


        COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

        COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

        COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
        FROM users
          INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
          INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
          LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
          INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
          Inner JOIN mboards on mboards.id = assessmentreports.aboard
        GROUP by mboards.name order by mboards.id");
    }
    // year - done-ok
    elseif ($req >= '2021' || $req <= '2021') {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
        COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


        COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

        COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

        COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
        FROM users
          INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
          INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
          LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
          INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
          Inner JOIN mboards on mboards.id = assessmentreports.aboard
          where pwdpinfos.regdate LIKE '$req%'
        GROUP by mboards.name order by mboards.id");
    }
    // age - done-ok
    elseif ($age == 'age') {
      $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
        COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


        COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

        COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

        COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
        FROM users
          INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
          INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
          LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
          INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
          Inner JOIN mboards on mboards.id = assessmentreports.aboard
          where DATE_FORMAT(FROM_DAYS(DATEDIFF(NOW(), pwdpinfos.dob)), '%Y') + 0  BETWEEN  '$fromage' AND '$toage'
        GROUP by mboards.name order by mboards.id");
    }
    // , 'fromage'=> $fromage, 'toage'=> $toage


    $pdf = PDF::loadView('frontside.DAB.reportpdf', array('totaldabs' => $totaldabs, 'pwds' => $pwds, 'req' => $req))->setOptions(['defaultFont' => 'sans-serif'])->setPaper('a4', 'landscape');
    return $pdf->download('report.pdf');
  }


  // director pcrdp reaseessment tab


  public function reassessment(Request $request)
  {
    $user_district = auth()->user()->district;
    $totaldabs = DB::select("SELECT bdistricts.name as dname,  bdistricts.id as did, mboards.name as bname, mboards.id as bid,
        COUNT(DISTINCT CASE when  assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
        COUNT(CASE when reassessments.id THEN reassessments.id END) as totalReassessment,
        SUM(CASE when reassessments.reassess THEN reassessments.reassess END) as totalReassessmentCount,
        COUNT(CASE when reassessments.ddarequest = '' THEN reassessments.id END) as pending,
        COUNT(CASE when reassessments.ddarequest = '0' THEN reassessments.id END) as rejected,
        COUNT(CASE when reassessments.ddarequest = '1' AND reassessments.appoint = '' THEN reassessments.id END) as approved,
        COUNT(CASE when reassessments.appoint = '1' AND reassessments.mdfillform = '' AND reassessments.ddv = '' THEN reassessments.id END) as appointment,
        COUNT(CASE when reassessments.appoint = '1' AND reassessments.mdfillform = '1' AND reassessments.ddv = '' THEN reassessments.id END) as mdboard,
        COUNT(CASE when reassessments.appoint = '1' AND reassessments.mdfillform = '1' AND reassessments.ddv = '1' THEN reassessments.id END) as ddverified
        FROM bdistricts
        LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
        LEFT JOIN users on mboards.id = users.board
        LEFT JOIN pwdpinfos on users.id = pwdpinfos.user_id
        LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = pwdpinfos.id
        LEFT JOIN reassessments on reassessments.pwdpinfos_id = pwdpinfos.id
        GROUP by mboards.name, mboards.id order by mboards.id
    ");

    // Check if the user has the 'DD' role and add the additional district filter
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $totaldabs = array_filter($totaldabs, function ($item) use ($user_district) {
        return $item->did === (int)$user_district;
      });
    }
    return view('Director.directorReassessment', compact('totaldabs'));
  }

  public function reassessCaseByBoard($id,  Request $request)
  {
    $pwdpinfos = DB::table('bdistricts')

      ->Join('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->Join('users', 'mboards.id', '=', 'users.board')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('reassessments', 'reassessments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->where('mboards.id', '=', $id)

      ->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);

    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }

    return view('Director.pwdReassessment', compact('id', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  public function reassess_pending($id, Request $request)
  {
    $pwdpinfos = DB::table('bdistricts')
      ->Join('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->Join('users', 'mboards.id', '=', 'users.board')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('reassessments', 'reassessments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->where('mboards.id', '=', $id)
      ->where('reassessments.ddarequest', '=', '')

      ->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);
    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.pwdReassessment', compact('id', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function reassess_approved($id, Request $request)
  {
    $pwdpinfos = DB::table('bdistricts')
      ->Join('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->Join('users', 'mboards.id', '=', 'users.board')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('reassessments', 'reassessments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->where('mboards.id', '=', $id)
      ->where('reassessments.ddarequest', '=', '1')
      ->where('reassessments.appoint', '=', '')

      ->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);

    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.pwdReassessment', compact('id', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }


  public function reassess_rejected($id, Request $request)
  {
    $pwdpinfos = DB::table('bdistricts')
      ->Join('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->Join('users', 'mboards.id', '=', 'users.board')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('reassessments', 'reassessments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->where('mboards.id', '=', $id)
      ->where('reassessments.ddarequest', '=', '0')

      ->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);

    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.pwdReassessment', compact('id', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function reassess_appointment($id, Request $request)
  {
    $pwdpinfos = DB::table('bdistricts')
      ->Join('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->Join('users', 'mboards.id', '=', 'users.board')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('reassessments', 'reassessments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->where('mboards.id', '=', $id)
      ->where('reassessments.appoint', '=', '1')
      ->where('reassessments.mdfillform', '=', '')
      ->where('reassessments.ddv', '=', '')

      ->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);

    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.pwdReassessment', compact('id', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function reassess_mdboard($id, Request $request)
  {
    $pwdpinfos = DB::table('bdistricts')
      ->Join('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->Join('users', 'mboards.id', '=', 'users.board')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('reassessments', 'reassessments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->where('mboards.id', '=', $id)
      ->where('reassessments.appoint', '=', '1')
      ->where('reassessments.mdfillform', '=', '1')
      ->where('reassessments.ddv', '=', '')

      ->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);
    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.pwdReassessment', compact('id', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function reassess_ddverified($id, Request $request)
  {
    $pwdpinfos = DB::table('bdistricts')
      ->Join('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->Join('users', 'mboards.id', '=', 'users.board')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('reassessments', 'reassessments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->where('mboards.id', '=', $id)
      ->where('reassessments.appoint', '=', '1')
      ->where('reassessments.mdfillform', '=', '1')
      ->where('reassessments.ddv', '=', '1')

      ->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);

    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.pwdReassessment', compact('id', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function reassessCaseByBoardSearch($id, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->Join('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->Join('users', 'mboards.id', '=', 'users.board')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('reassessments', 'reassessments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->where('mboards.id', '=', $id)
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->paginate(10)->appends(request()->query());

    return view('Director.pwdReassessment', compact('id', 'pwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function reassess_pending_search($id, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->Join('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->Join('users', 'mboards.id', '=', 'users.board')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('reassessments', 'reassessments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->where('mboards.id', '=', $id)
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->where('reassessments.ddarequest', '=', '')
      ->paginate(10)
      ->appends(request()->query());

    return view('Director.pwdReassessment', compact('id', 'pwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function reassess_approved_search($id,  Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->Join('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->Join('users', 'mboards.id', '=', 'users.board')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('reassessments', 'reassessments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->where('mboards.id', '=', $id)
      ->where('reassessments.ddarequest', '=', '1')
      ->where('reassessments.appoint', '=', '')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->paginate(10)->appends(request()->query());

    return view('Director.pwdReassessment', compact('id', 'pwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function reassess_rejected_search($id, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->Join('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->Join('users', 'mboards.id', '=', 'users.board')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('reassessments', 'reassessments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->where('mboards.id', '=', $id)
      ->where('reassessments.ddarequest', '=', '0')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->paginate(10)->appends(request()->query());

    return view('Director.pwdReassessment', compact('id', 'pwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function reassess_appointment_search($id, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->Join('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->Join('users', 'mboards.id', '=', 'users.board')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('reassessments', 'reassessments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->where('mboards.id', '=', $id)
      ->where('reassessments.appoint', '=', '1')
      ->where('reassessments.mdfillform', '=', '')
      ->where('reassessments.ddv', '=', '')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->paginate(10)->appends(request()->query());

    return view('Director.pwdReassessment', compact('id', 'pwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function reassess_mdboard_search($id, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->Join('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->Join('users', 'mboards.id', '=', 'users.board')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('reassessments', 'reassessments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->where('mboards.id', '=', $id)
      ->where('reassessments.appoint', '=', '1')
      ->where('reassessments.mdfillform', '=', '1')
      ->where('reassessments.ddv', '=', '')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->paginate(10)->appends(request()->query());

    return view('Director.pwdReassessment', compact('id', 'pwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function reassess_ddverified_search($id, Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('bdistricts')
      ->Join('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->Join('users', 'mboards.id', '=', 'users.board')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('reassessments', 'reassessments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->where('mboards.id', '=', $id)
      ->where('reassessments.appoint', '=', '1')
      ->where('reassessments.mdfillform', '=', '1')
      ->where('reassessments.ddv', '=', '1')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->paginate(10)->appends(request()->query());

    return view('Director.pwdReassessment', compact('id', 'pwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function TotalReassessCaseByBoard(Request $request)
  {
    $user_district = auth()->user()->district;

    $query = DB::table('users')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->join('reassessments', 'reassessments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->join('mboards', 'mboards.id', '=', 'users.board')
      ->join('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->distinct('reassessments.id');

    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $query->where('bdistricts.id', $user_district);
    }

    $pwdpinfos = $query->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);
    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }

    return view('Director.pwdTotalReassessment', compact('jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }



  public function total_reassess_pending(Request $request)
  {
    $user_district = auth()->user()->district;
    $query = DB::table('users')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->join('reassessments', 'reassessments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->join('mboards', 'mboards.id', '=', 'users.board')
      ->join('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->distinct('reassessments.id')
      ->where('reassessments.ddarequest', '=', '');


    if (auth()->user()->hasRole('DD') || auth()->user()->hasRole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $query->where('bdistricts.id', $user_district);
    }

    $pwdpinfos = $query

      ->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);
    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.pwdTotalReassessment', compact('jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  public function total_reassess_approved(Request $request)
  {
    $user_district = auth()->user()->district;
    $query = DB::table('users')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->join('reassessments', 'reassessments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->join('mboards', 'mboards.id', '=', 'users.board')
      ->join('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->distinct('reassessments.id')
      ->where('reassessments.ddarequest', '=', '1')
      ->where('reassessments.appoint', '=', '');

    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $query->where('bdistricts.id', $user_district);
    }
    $pwdpinfos = $query

      ->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);
    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.pwdTotalReassessment', compact('jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }

  public function total_reassess_rejected(Request $request)
  {
    $user_district = auth()->user()->district;

    $query = DB::table('users')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->join('reassessments', 'reassessments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->join('mboards', 'mboards.id', '=', 'users.board')
      ->join('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->distinct('reassessments.id')
      ->where('reassessments.ddarequest', '=', '0');


    if (auth()->user()->hasRole('DD') || auth()->user()->hasRole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $query->Where('bdistricts.id', $user_district);
    }
    $pwdpinfos = $query->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);

    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.pwdTotalReassessment', compact('jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }


  public function total_reassess_appointment(Request $request)
  {
    $pwdpinfos = DB::table('users')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->join('reassessments', 'reassessments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->join('mboards', 'mboards.id', '=', 'users.board')
      ->join('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->distinct('reassessments.id')
      ->where('reassessments.appoint', '=', '1')
      ->where('reassessments.mdfillform', '=', '')
      ->where('reassessments.ddv', '=', '');

    // Add the condition based on the user's role
    if (auth()->user()->hasRole('DD') || auth()->user()->hasRole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $pwdpinfos->where('bdistricts.id', auth()->user()->district);
    }

    $pwdpinfos = $pwdpinfos->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);


    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.pwdTotalReassessment', compact('jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }






  public function total_reassess_mdboard(Request $request)
  {
    $pwdpinfos = DB::table('users')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->join('reassessments', 'reassessments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->join('mboards', 'mboards.id', '=', 'users.board')
      ->join('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->distinct('reassessments.id')
      ->where('reassessments.appoint', '=', '1')
      ->where('reassessments.mdfillform', '=', '1')
      ->where('reassessments.ddv', '=', '');
    // Add the condition based on the user's role
    if (auth()->user()->hasRole('DD') || auth()->user()->hasRole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $pwdpinfos->where('bdistricts.id', auth()->user()->district);
    }

    $pwdpinfos = $pwdpinfos->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);


    $types = Type::select('id', 'name')->get();

    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.pwdTotalReassessment', compact('jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function total_reassess_ddverified(Request $request)
  {
    $pwdpinfos = DB::table('users')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->Join('reassessments', 'reassessments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('mboards', 'mboards.id', '=', 'users.board')
      ->Join('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->Distinct('reassessments.id')
      ->where('reassessments.appoint', '=', '1')
      ->where('reassessments.mdfillform', '=', '1')
      ->where('reassessments.ddv', '=', '1');

    // Add the condition based on the user's role
    if (auth()->user()->hasRole('DD') || auth()->user()->hasRole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $pwdpinfos->where('bdistricts.id', auth()->user()->district);
    }
    $pwdpinfos = $pwdpinfos

      ->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);
    $types = Type::select('id', 'name')->get();
    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.pwdTotalReassessment', compact('jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function SearchTotalReassessCaseByBoard(Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('users')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('reassessments', 'reassessments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('mboards', 'mboards.id', '=', 'users.board')
      ->Join('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->Distinct('reassessments.id')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->paginate(10)->appends(request()->query());

    return view('Director.pwdTotalReassessment', compact('pwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function search_total_reassess_pending(Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('users')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('reassessments', 'reassessments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('mboards', 'mboards.id', '=', 'users.board')
      ->Join('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->Distinct('reassessments.id')
      ->where('reassessments.ddarequest', '=', '')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->paginate(10)->appends(request()->query());

    return view('Director.pwdTotalReassessment', compact('pwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function search_total_reassess_approved(Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('users')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('reassessments', 'reassessments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('mboards', 'mboards.id', '=', 'users.board')
      ->Join('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->Distinct('reassessments.id')
      ->where('reassessments.ddarequest', '=', '1')
      ->where('reassessments.appoint', '=', '')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->paginate(10)->appends(request()->query());

    return view('Director.pwdTotalReassessment', compact('pwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function search_total_reassess_rejected(Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('users')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('reassessments', 'reassessments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('mboards', 'mboards.id', '=', 'users.board')
      ->Join('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->Distinct('reassessments.id')
      ->where('reassessments.ddarequest', '=', '0')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->paginate(10)->appends(request()->query());

    return view('Director.pwdTotalReassessment', compact('pwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function search_total_reassess_appointment(Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('users')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('reassessments', 'reassessments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('mboards', 'mboards.id', '=', 'users.board')
      ->Join('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->Distinct('reassessments.id')
      ->where('reassessments.appoint', '=', '1')
      ->where('reassessments.mdfillform', '=', '')
      ->where('reassessments.ddv', '=', '')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->paginate(10)->appends(request()->query());

    return view('Director.pwdTotalReassessment', compact('pwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function search_total_reassess_mdboard(Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('users')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('reassessments', 'reassessments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('mboards', 'mboards.id', '=', 'users.board')
      ->Join('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->Distinct('reassessments.id')
      ->where('reassessments.appoint', '=', '1')
      ->where('reassessments.mdfillform', '=', '1')
      ->where('reassessments.ddv', '=', '')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->paginate(10)->appends(request()->query());

    return view('Director.pwdTotalReassessment', compact('pwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }
  public function search_total_reassess_ddverified(Request $request)
  {
    $search = $request->q;
    $pwdpinfos = DB::table('users')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('reassessments', 'reassessments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->Join('mboards', 'mboards.id', '=', 'users.board')
      ->Join('bdistricts', 'bdistricts.id', '=', 'mboards.bdistrict_id')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )
      ->Distinct('reassessments.id')
      ->where('reassessments.appoint', '=', '1')
      ->where('reassessments.mdfillform', '=', '1')
      ->where('reassessments.ddv', '=', '1')
      ->where(
        function ($query) use ($search) {
          return $query
            ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
            ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
            ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
        }
      )
      ->paginate(10)->appends(request()->query());

    return view('Director.pwdTotalReassessment', compact('pwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
  }



  public function labour()
  {
    $user_district = auth()->user()->district;
    $labour = DB::select("SELECT mboards.id as mid, bdistricts.name as dname, mboards.name as mname,
            count(case when swofficerverified is not null then assessmentreports.id end) as total,
            count(case when swofficerverified is not null and vocationalmverified is null then assessmentreports.id end) as pending,
            count(case when vocationalmverified = 'Yes' then assessmentreports.id end) as Verified,
            count(case when vocationalmverified = 'No' then assessmentreports.id end) as 'Not Verified',
            assessmentreports.adistrict as district  -- Alias adistrict as district
            FROM assessmentreports
            LEFT JOIN mboards ON mboards.id = assessmentreports.aboard
            LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict
            GROUP BY mboards.name, mboards.id, assessmentreports.adistrict  -- Add adistrict to GROUP BY
            ORDER BY bdistricts.id
        ");

    // Check if the user has the 'DD' role and add the additional district filter
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $labour = array_filter($labour, function ($item) use ($user_district) {
        return $item->district === $user_district;  // Use the alias 'district' to access the value
      });
    }
    return view('Director.labour', compact('labour'));
  }

  public function totallabour(Request $request, $id)
  {
    $TotalCases = DB::table('assessmentreports')
      ->leftJoin('mboards', 'mboards.id', '=', 'assessmentreports.aboard')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->leftJoin('bdistricts', 'bdistricts.id', '=', 'assessmentreports.adistrict')
      ->select('pwdpinfos.id', 'pwdpinfos.image', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'pwdpinfos.cnic', 'pwdpinfos.phone', 'assessmentreports.aboard', 'mboards.name as boardname', 'assessmentreports.adistrict', 'bdistricts.name as distname', 'docforms.natureofd', 'natures.name as trdrow', 'docforms.typeofd', 'types.name as frtrow', 'docforms.causeofd', 'causes.name as secrow')
      ->where('mboards.id', '=', $id)
      ->whereNotNull('swofficerverified')->get();
    $jsonDecodepwdpinfos = json_decode($TotalCases);
    $nat = Nature::select('id', 'name')->get();
    $ty = Type::select('id', 'name')->get();
    foreach ($jsonDecodepwdpinfos as $dat) {
      foreach ($nat as $b) {
        if ($b->id == $dat->natureofd) {
          $dat->natureofd = $b->name;
        }
      }
      foreach ($ty as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.totallabour', compact('jsonDecodepwdpinfos', 'id'));
  }

  public function verifiedlabour(Request $request, $id)
  {
    $VerifiedCases = DB::table('assessmentreports')
      ->leftJoin('mboards', 'mboards.id', '=', 'assessmentreports.aboard')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->leftJoin('bdistricts', 'bdistricts.id', '=', 'assessmentreports.adistrict')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.image',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'pwdpinfos.cnic',
        'pwdpinfos.phone',
        'assessmentreports.aboard',
        'mboards.name as boardname',
        'assessmentreports.adistrict',
        'bdistricts.name as distname',
        'docforms.natureofd',
        'natures.name as trdrow ',
        'docforms.typeofd',
        'types.name as frtrow',
        'docforms.causeofd',
        'causes.name as secrow'
      )
      ->where('mboards.id', '=', $id)
      ->where('vocationalmverified', '=', 'Yes')

      ->get();
    $nat = Nature::select('id', 'name')->get();
    $jsonDecodepwdpinfos = json_decode($VerifiedCases);
    foreach ($jsonDecodepwdpinfos as $dat) {
      foreach ($nat as $b) {
        if ($b->id == $dat->natureofd) {
          $dat->natureofd = $b->name;
        }
      }
    }
    return view('Director.verifiedlabour', compact('jsonDecodepwdpinfos', 'id'));
  }

  public function pendinglabour(Request $request, $id)
  {
    $PendingCases =  DB::table('assessmentreports')
      ->leftJoin('mboards', 'mboards.id', '=', 'assessmentreports.aboard')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->leftJoin('bdistricts', 'bdistricts.id', '=', 'assessmentreports.adistrict')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.image',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'pwdpinfos.cnic',
        'pwdpinfos.phone',
        'assessmentreports.aboard',
        'mboards.name as boardname',
        'assessmentreports.adistrict',
        'bdistricts.name as distname',
        'docforms.natureofd',
        'natures.name as trdrow ',
        'docforms.typeofd',
        'types.name as frtrow',
        'docforms.causeofd',
        'causes.name as secrow',
        'assessmentreports.vocationalmdate as vcd',
        'assessmentreports.swofficerdate as swd'
      )
      ->where('mboards.id', '=', $id)
      ->wherenotnull('swofficerverified')
      ->wherenull('vocationalmverified')->get();
    $nat = Nature::select('id', 'name')->get();
    $jsonDecodepwdpinfos = json_decode($PendingCases);
    foreach ($jsonDecodepwdpinfos as $dat) {
      foreach ($nat as $b) {
        if ($b->id == $dat->natureofd) {
          $dat->natureofd = $b->name;
        }
      }
    }
    return view('Director.pendinglabour', compact('jsonDecodepwdpinfos', 'id'));
  }


  public function tevta()
  {
    $user_district = auth()->user()->district;

    $tevta = DB::select("SELECT mboards.id as tid, bdistricts.name as dname, mboards.name as mname,
            count(case when swofficerverified is not null then assessmentreports.id end) as total,
            count(case when swofficerverified is not null and technicalmverified is null then assessmentreports.id end) as pending,
            count(case when swofficerverified is not null and technicalmverified = 'Yes' then assessmentreports.id end) as Verified,
            count(case when swofficerverified is not null and technicalmverified = 'No' then assessmentreports.id end) as 'Not Verified',
            assessmentreports.adistrict as district  -- Alias adistrict as district
            FROM assessmentreports
            LEFT JOIN mboards ON mboards.id = assessmentreports.aboard
            LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict
            GROUP BY mboards.name, mboards.id, assessmentreports.adistrict  -- Add adistrict to GROUP BY
            ORDER BY bdistricts.id
        ");

    // Check if the user has the 'DD' role and add the additional district filter
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $tevta = array_filter($tevta, function ($item) use ($user_district) {
        return $item->district === $user_district;  // Use the alias 'district' to access the value
      });
    }

    return view('Director.tevta', compact('tevta'));
  }

  public function tevtatotal(Request $request, $id)
  {
    $queryBuilder = DB::table('assessmentreports')
      ->leftJoin('mboards', 'mboards.id', '=', 'assessmentreports.aboard')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->select('pwdpinfos.id', 'pwdpinfos.image', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'pwdpinfos.cnic', 'pwdpinfos.phone', 'assessmentreports.aboard', 'assessmentreports.adistrict', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd')
      ->where('mboards.id', '=', $id)
      ->whereNotNull('swofficerverified');
    $data = type::select('id', 'name')->get();
    $nat = nature::select('id', 'name')->get();
    $cau = cause::select('id', 'name')->get();
    $dis = bdistrict::select('id', 'name')->get();
    $board = Mboard::select('id', 'name')->get();
    $TotalCases = $queryBuilder->get();

    $jsonDecodepwdpinfos = json_decode($TotalCases);

    foreach ($jsonDecodepwdpinfos as $dat) {

      foreach ($board as $b) {

        if ($b->id == $dat->aboard) {

          $dat->aboard = $b->name;
        }
      }
    }

    foreach ($jsonDecodepwdpinfos as $dat) {

      foreach ($data as $b) {

        if ($b->id == $dat->typeofd) {

          $dat->typeofd = $b->name;
        }
      }
    }

    foreach ($jsonDecodepwdpinfos as $dat) {

      foreach ($cau as $b) {

        if ($b->id == $dat->causeofd) {

          $dat->causeofd = $b->name;
        }
      }
    }

    foreach ($jsonDecodepwdpinfos as $dat) {

      foreach ($nat as $b) {

        if ($b->id == $dat->natureofd) {

          $dat->natureofd = $b->name;
        }
      }
    }

    foreach ($jsonDecodepwdpinfos as $dat) {

      foreach ($dis as $b) {

        if ($b->id == $dat->adistrict) {

          $dat->adistrict = $b->name;
        }
      }
    }
    return view('Director.tevtatotal', compact('jsonDecodepwdpinfos'));
  }

  public function tevtaverified(Request $request, $id)

  {

    $VerifiedtvtCases = DB::table('assessmentreports')

      ->leftJoin('mboards', 'mboards.id', '=', 'assessmentreports.aboard')

      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')

      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')

      ->select(
        'pwdpinfos.id',
        'pwdpinfos.image',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',

        'pwdpinfos.cnic',
        'pwdpinfos.phone',
        'assessmentreports.aboard',
        'assessmentreports.adistrict',

        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd'
      )

      ->where('mboards.id', '=', $id)

      ->whereNotNull('swofficerverified')

      ->where('technicalmverified', '=', 'Yes');



    $data = type::select('id', 'name')->get();
    $nat = nature::select('id', 'name')->get();
    $cau = cause::select('id', 'name')->get();
    $dis = bdistrict::select('id', 'name')->get();
    $board = Mboard::select('id', 'name')->get();
    $total = $VerifiedtvtCases->get();

    $jsonDecodepwdpinfos = json_decode($total);

    foreach ($jsonDecodepwdpinfos as $dat) {

      foreach ($board as $b) {

        if ($b->id == $dat->aboard) {

          $dat->aboard = $b->name;
        }
      }
    }

    foreach ($jsonDecodepwdpinfos as $dat) {

      foreach ($data as $b) {

        if ($b->id == $dat->typeofd) {

          $dat->typeofd = $b->name;
        }
      }
    }

    foreach ($jsonDecodepwdpinfos as $dat) {

      foreach ($cau as $b) {

        if ($b->id == $dat->causeofd) {

          $dat->causeofd = $b->name;
        }
      }
    }

    foreach ($jsonDecodepwdpinfos as $dat) {

      foreach ($nat as $b) {

        if ($b->id == $dat->natureofd) {

          $dat->natureofd = $b->name;
        }
      }
    }

    foreach ($jsonDecodepwdpinfos as $dat) {

      foreach ($dis as $b) {

        if ($b->id == $dat->adistrict) {

          $dat->adistrict = $b->name;
        }
      }
    }
    return view('Director.tevtaverified', compact('jsonDecodepwdpinfos'));
  }
  public function tevtapending(Request $request, $id)

  {

    $PendingtvtCases = DB::table('assessmentreports')

      ->leftJoin('mboards', 'mboards.id', '=', 'assessmentreports.aboard')

      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')

      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')

      ->select(
        'pwdpinfos.id',
        'pwdpinfos.image',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',

        'pwdpinfos.cnic',
        'pwdpinfos.phone',
        'assessmentreports.aboard',
        'assessmentreports.adistrict',

        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'assessmentreports.technicalmdate as tcd',
        'assessmentreports.swofficerdate as swd'
      )

      ->where('mboards.id', '=', $id)

      ->wherenotnull('swofficerverified')

      ->wherenull('technicalmverified');



    $data = type::select('id', 'name')->get();
    $nat = nature::select('id', 'name')->get();
    $cau = cause::select('id', 'name')->get();
    $dis = bdistrict::select('id', 'name')->get();
    $board = Mboard::select('id', 'name')->get();


    $total = $PendingtvtCases->get();

    $jsonDecodepwdpinfos = json_decode($total);

    foreach ($jsonDecodepwdpinfos as $dat) {

      foreach ($board as $b) {

        if ($b->id == $dat->aboard) {

          $dat->aboard = $b->name;
        }
      }
    }

    foreach ($jsonDecodepwdpinfos as $dat) {

      foreach ($data as $b) {

        if ($b->id == $dat->typeofd) {

          $dat->typeofd = $b->name;
        }
      }
    }

    foreach ($jsonDecodepwdpinfos as $dat) {

      foreach ($cau as $b) {

        if ($b->id == $dat->causeofd) {

          $dat->causeofd = $b->name;
        }
      }
    }

    foreach ($jsonDecodepwdpinfos as $dat) {

      foreach ($nat as $b) {

        if ($b->id == $dat->natureofd) {

          $dat->natureofd = $b->name;
        }
      }
    }

    foreach ($jsonDecodepwdpinfos as $dat) {

      foreach ($dis as $b) {

        if ($b->id == $dat->adistrict) {

          $dat->adistrict = $b->name;
        }
      }
    }



    return view('Director.tevtapending', compact('jsonDecodepwdpinfos'));
  }
  // end

  // pcrdp director absent TotalCases
  public function pwdAbsentCases()
  {

    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $user_district = auth()->user()->district;
      $absents = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
                COUNT(DISTINCT CASE WHEN  appointments.pwdpinfos_id not in  (SELECT pwdpinfos_id from docforms)
                      and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                      and appointments.ddate < CURDATE()
                      THEN pwdpinfos.id END) as totalabs,
                COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
                      and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
                      and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                      and appointments.ddate < CURDATE()
                      THEN pwdpinfos.id END) as absphy,
                COUNT(DISTINCT CASE WHEN
                      pwdpinfos.typeofd = '9'
                      and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                      and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                      and appointments.ddate < CURDATE()
                      THEN  appointments.pwdpinfos_id END) as visab,
                COUNT(DISTINCT CASE WHEN
                      pwdpinfos.typeofd in ('2','1')
                      and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                      and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                      and appointments.ddate < CURDATE()
                      THEN  appointments.pwdpinfos_id END) as hearningabs,
                COUNT(DISTINCT CASE WHEN
                      pwdpinfos.typeofd = '4'
                      and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
                      and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
                      and appointments.ddate < CURDATE()
                      THEN  appointments.pwdpinfos_id END) as intellectualabs
                FROM bdistricts
                      LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
                      LEFT JOIN users on mboards.id = users.board
                      LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
                      LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
                      LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
                      LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
                      WHERE bdistricts.id = '$user_district'
                      GROUP by mboards.name order by mboards.id");
      return view('Director.absentCases', compact('absents'));
    }
    $absents = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
  COUNT(DISTINCT CASE WHEN  appointments.pwdpinfos_id not in  (SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        THEN pwdpinfos.id END) as totalabs,
  COUNT(DISTINCT CASE WHEN pwdpinfos.typeofd in ('7','6','8')
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        THEN pwdpinfos.id END) as absphy,
  COUNT(DISTINCT CASE WHEN
        pwdpinfos.typeofd = '9'
        and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        THEN  appointments.pwdpinfos_id END) as visab,
  COUNT(DISTINCT CASE WHEN
        pwdpinfos.typeofd in ('2','1')
        and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        THEN  appointments.pwdpinfos_id END) as hearningabs,
  COUNT(DISTINCT CASE WHEN
        pwdpinfos.typeofd = '4'
        and appointments.pwdpinfos_id not in(SELECT pwdpinfos_id from docforms)
        and appointments.pwdpinfos_id not in (SELECT pwdpinfos_id from assessmentreports)
        and appointments.ddate < CURDATE()
        THEN  appointments.pwdpinfos_id END) as intellectualabs
  FROM bdistricts
        LEFT JOIN mboards on mboards.bdistrict_id = bdistricts.id
        LEFT JOIN users on mboards.id = users.board
        LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id
        LEFT JOIN appointments  on appointments.pwdpinfos_id = pwdpinfos.id
        LEFT JOIN docforms  on appointments.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        GROUP by mboards.name order by mboards.id");
    return view('Director.absentCases', compact('absents'));
  }
  public function abscasesbyboard($id, Request $request)
  {
    $query = $request->input('q');
    $currentUrl = request()->url();

    $queryBuilder = DB::table('bdistricts')
      ->leftJoin('mboards', 'mboards.bdistrict_id', '=', 'bdistricts.id')
      ->leftJoin('users', 'mboards.id', '=', 'users.board')
      ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->select('appointments.pwdpinfos_id', 'pwdpinfos.*')
      ->whereNotIn('appointments.pwdpinfos_id', function ($query) {
        $query->select('pwdpinfos_id')
          ->from('docforms');
      })
      ->whereNotIn('appointments.pwdpinfos_id', function ($query) {
        $query->select('pwdpinfos_id')
          ->from('assessmentreports');
      })
      ->where('mboards.id', '=', $id)
      ->where('appointments.ddate', '<', DB::raw('CURDATE()'))
      ->distinct('appointments.pwdpinfos_id');



    if (strpos($currentUrl, "/director/absphycase/") !== false) {
      $queryBuilder->where(function ($queryBuilder) use ($query) {
        $queryBuilder->whereIn('pwdpinfos.typeofd', [7, 6, 8]);
      });
    } else if (strpos($currentUrl, "/director/visabcase/") !== false) {
      $queryBuilder->where(function ($queryBuilder) use ($query) {
        $queryBuilder->whereIn('pwdpinfos.typeofd', [9]);
      });
    } else if (strpos($currentUrl, "/director/hearningabscase/") !== false) {
      $queryBuilder->where(function ($queryBuilder) use ($query) {
        $queryBuilder->whereIn('pwdpinfos.typeofd', [2, 1]);
      });
    } else if (strpos($currentUrl, "/director/intellectualabscase/") !== false) {
      $queryBuilder->where(function ($queryBuilder) use ($query) {
        $queryBuilder->whereIn('pwdpinfos.typeofd', [4]);
      });
    }
    if (!empty($query)) {
      $queryBuilder->where(function ($queryBuilder) use ($query) {
        $queryBuilder->where('pwdpinfos.firstname', 'like', '%' . $query . '%')
          ->orWhere('pwdpinfos.lastname', 'like', '%' . $query . '%')
          ->orWhere('pwdpinfos.cnic', 'like', '%' . $query . '%')
          ->orWhere('pwdpinfos.phone', 'like', '%' . $query . '%');
      });
    }
    $TotalCases = $queryBuilder->get();
    $jsonDecodepwdpinfos = json_decode($TotalCases);
    return view('Director.absentCasesByBoard', compact('jsonDecodepwdpinfos', 'id'));
  }

  public function physical(Request $request)
  {
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $user_district = auth()->user()->district;
      $user_province = auth()->user()->province;

      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->where('bdistricts.id', '=', $user_district)
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [6, 7])
        ->orderBy('assessmentreports.regn', 'ASC')

        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }

      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    } else {
      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [6, 7])
        ->orderBy('assessmentreports.regn', 'ASC')


        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }

      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    }
  }


  public function physicalMale(Request $request)
  {
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $user_district = auth()->user()->district;
      $user_province = auth()->user()->province;

      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->where('bdistricts.id', '=', $user_district)
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [6, 7])
        ->where('pwdpinfos.gender', '=', 'Male')
        ->orderBy('assessmentreports.regn', 'ASC')


        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    } else {


      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [6, 7])
        ->where('pwdpinfos.gender', '=', 'Male')
        ->orderBy('assessmentreports.regn', 'ASC')


        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    }
  }
  public function physicalFemale(Request $request)
  {
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $user_district = auth()->user()->district;
      $user_province = auth()->user()->province;
      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->where('bdistricts.id', '=', $user_district)
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [6, 7])
        ->where('pwdpinfos.gender', '=', 'Female')
        ->orderBy('assessmentreports.regn', 'ASC')

        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);
      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    } else {
      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [6, 7])
        ->where('pwdpinfos.gender', '=', 'Female')
        ->orderBy('assessmentreports.regn', 'ASC')

        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    }
  }




  public function physicalTransgender(Request $request)
  {
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $user_district = auth()->user()->district;
      $user_province = auth()->user()->province;

      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->where('bdistricts.id', '=', $user_district)
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [6, 7])
        ->where('pwdpinfos.gender', '=', 'Transgender')
        ->orderBy('assessmentreports.regn', 'ASC')


        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    } else {
      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [6, 7])
        ->where('pwdpinfos.gender', '=', 'Transgender')
        ->orderBy('assessmentreports.regn', 'ASC')


        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    }
  }

  public function visuals(Request $request)
  {
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $user_district = auth()->user()->district;
      $user_province = auth()->user()->province;

      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->where('bdistricts.id', '=', $user_district)
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [9])
        ->orderBy('assessmentreports.regn', 'ASC')

        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    } else {
      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [9])
        ->orderBy('assessmentreports.regn', 'ASC')

        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    }
  }

  public function visualsMale(Request $request)
  {
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $user_district = auth()->user()->district;
      $user_province = auth()->user()->province;

      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->where('bdistricts.id', '=', $user_district)
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [9])
        ->where('pwdpinfos.gender', '=', 'Male')
        ->orderBy('assessmentreports.regn', 'ASC')

        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    } else {
      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [9])
        ->where('pwdpinfos.gender', '=', 'Male')
        ->orderBy('assessmentreports.regn', 'ASC')

        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    }
  }








  public function visualsFemale(Request $request)
  {
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $user_district = auth()->user()->district;
      $user_province = auth()->user()->province;

      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->where('bdistricts.id', '=', $user_district)
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [9])
        ->where('pwdpinfos.gender', '=', 'Female')
        ->orderBy('assessmentreports.regn', 'ASC')

        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);
      $types = Type::select('id', 'name')->get();
      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    } else {
      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [9])
        ->where('pwdpinfos.gender', '=', 'Female')
        ->orderBy('assessmentreports.regn', 'ASC')

        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    }
  }
  public function visualsTransgender(Request $request)
  {
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {

      $user_district = auth()->user()->district;
      $user_province = auth()->user()->province;

      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->where('bdistricts.id', '=', $user_district)
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [9])
        ->where('pwdpinfos.gender', '=', 'Transgender')
        ->orderBy('assessmentreports.regn', 'ASC')

        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    } else {
      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [9])
        ->where('pwdpinfos.gender', '=', 'Transgender')
        ->orderBy('assessmentreports.regn', 'ASC')

        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    }
  }

  public function hearingAll(Request $request)
  {
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $user_district = auth()->user()->district;
      $user_province = auth()->user()->province;

      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->where('bdistricts.id', '=', $user_district)
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [1, 2])
        ->orderBy('assessmentreports.regn', 'ASC')

        ->get();

      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    } else {
      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [1, 2])
        ->orderBy('assessmentreports.regn', 'ASC')


        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    }
  }
  public function hearingMales(Request $request)
  {
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $user_district = auth()->user()->district;
      $user_province = auth()->user()->province;

      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->where('bdistricts.id', '=', $user_district)
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [1, 2])
        ->where('pwdpinfos.gender', '=', 'Male')
        ->orderBy('assessmentreports.regn', 'ASC')


        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);
      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    } else {
      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [1, 2])
        ->where('pwdpinfos.gender', '=', 'Male')
        ->orderBy('assessmentreports.regn', 'ASC')


        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    }
  }
  public function hearingFemales(Request $request)
  {
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $user_district = auth()->user()->district;
      $user_province = auth()->user()->province;

      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->where('bdistricts.id', '=', $user_district)
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [1, 2])
        ->where('pwdpinfos.gender', '=', 'Female')
        ->orderBy('assessmentreports.regn', 'ASC')


        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    } else {
      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [1, 2])
        ->where('pwdpinfos.gender', '=', 'Female')
        ->orderBy('assessmentreports.regn', 'ASC')


        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);
      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    }
  }
  public function hearingTransgenders(Request $request)
  {
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $user_district = auth()->user()->district;
      $user_province = auth()->user()->province;

      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->where('bdistricts.id', '=', $user_district)
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [1, 2])
        ->where('pwdpinfos.gender', '=', 'Transgender')
        ->orderBy('assessmentreports.regn', 'ASC')


        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    } else {
      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [1, 2])
        ->where('pwdpinfos.gender', '=', 'Transgender')
        ->orderBy('assessmentreports.regn', 'ASC')


        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    }
  }




  public function intellectualAll(Request $request)
  {
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $user_district = auth()->user()->district;
      $user_province = auth()->user()->province;

      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->where('bdistricts.id', '=', $user_district)
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [4])
        ->orderBy('assessmentreports.regn', 'ASC')

        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    } else {
      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [4])
        ->orderBy('assessmentreports.regn', 'ASC')

        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    }
  }
  public function intellectualMales(Request $request)
  {
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $user_district = auth()->user()->district;
      $user_province = auth()->user()->province;

      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->where('bdistricts.id', '=', $user_district)
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [4])
        ->where('pwdpinfos.gender', '=', 'Male')
        ->orderBy('assessmentreports.regn', 'ASC')

        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $natures = Nature::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    } else {
      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [4])
        ->where('pwdpinfos.gender', '=', 'Male')
        ->orderBy('assessmentreports.regn', 'ASC')

        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    }
  }
  public function intellectualFemales(Request $request)
  {
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $user_district = auth()->user()->district;
      $user_province = auth()->user()->province;

      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->where('bdistricts.id', '=', $user_district)
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [4])
        ->where('pwdpinfos.gender', '=', 'Female')
        ->orderBy('assessmentreports.regn', 'ASC')

        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    } else {
      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [4])
        ->where('pwdpinfos.gender', '=', 'Female')
        ->orderBy('assessmentreports.regn', 'ASC')

        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    }
  }
  public function intellectualTransgenders(Request $request)
  {
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $user_district = auth()->user()->district;
      $user_province = auth()->user()->province;

      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->where('bdistricts.id', '=', $user_district)
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [4])
        ->where('pwdpinfos.gender', '=', 'Transgender')
        ->orderBy('assessmentreports.regn', 'ASC')

        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    } else {
      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.typeofd', [4])
        ->where('pwdpinfos.gender', '=', 'Transgender')
        ->orderBy('assessmentreports.regn', 'ASC')

        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    }
  }

  public function fittoworkAll(Request $request)
  {
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $user_district = auth()->user()->district;
      $user_province = auth()->user()->province;

      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->where('bdistricts.id', '=', $user_district)
        ->where('assessmentreports.fittowork', '=', 'Yes')
        ->whereNotNull('assessmentreports.regn')
        ->orderBy('assessmentreports.regn', 'ASC')


        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    } else {
      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->where('assessmentreports.fittowork', '=', 'Yes')
        ->whereNotNull('assessmentreports.regn')
        ->orderBy('assessmentreports.regn', 'ASC')


        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    }
  }
  public function notfittoworkAll(Request $request)
  {
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $user_district = auth()->user()->district;
      $user_province = auth()->user()->province;

      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->where('bdistricts.id', '=', $user_district)
        ->where('assessmentreports.fittowork', '=', 'No')
        ->whereNotNull('assessmentreports.regn')
        ->orderBy('assessmentreports.regn', 'ASC')


        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    } else {
      $pwdpinfos = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->where('assessmentreports.fittowork', '=', 'No')
        ->whereNotNull('assessmentreports.regn')
        ->orderBy('assessmentreports.regn', 'ASC')


        ->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);

      $types = Type::select('id', 'name')->get();

      $check = '0';
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabDashboard', compact('check', 'jsonDecodePwdpinfos'))->with('i', ($request->input('page', 1) - 1) * 10);
    }
  }


  public function dabsDataQuery(Request $request)
  {
    if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $user_district = auth()->user()->district;
      $user_province = auth()->user()->province;

      $query = $request->input('q');
      $currentUrl = request()->url();
      $queryBuilder = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->where('bdistricts.id', '=', $user_district)
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.pwdpinfos_id', function ($query) {
          $query->select('pwdpinfos_id')
            ->from('assessmentreports');
        })
        ->orderBy('assessmentreports.regn', 'ASC');

      if (strpos($currentUrl, "/director/willibrandAll") !== false) {
        $queryBuilder->where(function ($queryBuilder) use ($query) {
          $queryBuilder->whereIn('docforms.typeofd', [3]);
        });
      } else if (strpos($currentUrl, "/director/willibrandMales") !== false) {
        $queryBuilder->where(function ($queryBuilder) use ($query) {
          $queryBuilder->whereIn('docforms.typeofd', [3])
            ->where('pwdpinfos.gender', '=', 'Male');
        });
      } else if (strpos($currentUrl, "/director/willibrandFemales") !== false) {
        $queryBuilder->where(function ($queryBuilder) use ($query) {
          $queryBuilder->whereIn('docforms.typeofd', [3])
            ->where('pwdpinfos.gender', '=', 'Female');
        });
      } else if (strpos($currentUrl, "/director/willibrandTransgender") !== false) {
        $queryBuilder->where(function ($queryBuilder) use ($query) {
          $queryBuilder->whereIn('docforms.typeofd', [3])
            ->where('pwdpinfos.gender', '=', 'Transgender');
        });
      } else if (strpos($currentUrl, "/director/notDefinedfittoworkAll") !== false) {
        $queryBuilder->where(function ($queryBuilder) use ($query) {
          $queryBuilder->whereNULL('assessmentreports.fittowork');
        });
      }

      if (!empty($query)) {
        $queryBuilder->where(function ($queryBuilder) use ($query) {
          $queryBuilder->where('pwdpinfos.firstname', 'like', '%' . $query . '%')
            ->orWhere('pwdpinfos.lastname', 'like', '%' . $query . '%')
            ->orWhere('pwdpinfos.cnic', 'like', '%' . $query . '%')
            ->orWhere('pwdpinfos.phone', 'like', '%' . $query . '%');
        });
      }
      $pwdpinfos = $queryBuilder->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);
      $types = Type::select('id', 'name')->get();
      $natures = Nature::select('id', 'name')->get();
      $causes = Cause::select('id', 'name')->get();
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabQueryPwd', compact('jsonDecodePwdpinfos', 'query'))->with('i', ($request->input('page', 1) - 1) * 10);
    } else {


      $query = $request->input('q');
      $currentUrl = request()->url();
      $queryBuilder = DB::table('users')
        ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
        ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
        ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
        ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
        ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
        ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
        ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
        ->select(
          'pwdpinfos.id',
          'pwdpinfos.phone',
          'pwdpinfos.gender',
          'assessmentreports.regn',
          'assessmentreports.swofficerverified',
          'assessmentreports.cmdhqverified',
          'assessmentreports.regdep',
          'assessmentreports.pwdpinfos_id',
          'docforms.created_at',
          'docforms.prosthisis',
          'docforms.mequip',
          'docforms.mtreat',
          'pwdpinfos.image',
          'assessmentreports.regnum',
          'assessmentreports.fittowork',
          'pwdpinfos.cnic',
          'pwdpinfos.firstname',
          'pwdpinfos.lastname',
          'assessmentreports.aboard',
          'docforms.docdate',
          'docforms.natureofd',
          'docforms.typeofd',
          'docforms.causeofd',
          'types.name as typeName',
          'natures.name as natureName',
          'causes.name as causeName'
        )
        ->groupBy('assessmentreports.id')
        ->whereNotNull('assessmentreports.regn')
        ->whereIn('docforms.pwdpinfos_id', function ($query) {
          $query->select('pwdpinfos_id')
            ->from('assessmentreports');
        })
        ->orderBy('assessmentreports.regn', 'ASC');

      if (strpos($currentUrl, "/director/willibrandAll") !== false) {
        $queryBuilder->where(function ($queryBuilder) use ($query) {
          $queryBuilder->whereIn('docforms.typeofd', [3]);
        });
      } else if (strpos($currentUrl, "/director/willibrandMales") !== false) {
        $queryBuilder->where(function ($queryBuilder) use ($query) {
          $queryBuilder->whereIn('docforms.typeofd', [3])
            ->where('pwdpinfos.gender', '=', 'Male');
        });
      } else if (strpos($currentUrl, "/director/willibrandFemales") !== false) {
        $queryBuilder->where(function ($queryBuilder) use ($query) {
          $queryBuilder->whereIn('docforms.typeofd', [3])
            ->where('pwdpinfos.gender', '=', 'Female');
        });
      } else if (strpos($currentUrl, "/director/willibrandTransgender") !== false) {
        $queryBuilder->where(function ($queryBuilder) use ($query) {
          $queryBuilder->whereIn('docforms.typeofd', [3])
            ->where('pwdpinfos.gender', '=', 'Transgender');
        });
      } else if (strpos($currentUrl, "/director/notDefinedfittoworkAll") !== false) {
        $queryBuilder->where(function ($queryBuilder) use ($query) {
          $queryBuilder->whereNULL('assessmentreports.fittowork');
        });
      }

      if (!empty($query)) {
        $queryBuilder->where(function ($queryBuilder) use ($query) {
          $queryBuilder->where('pwdpinfos.firstname', 'like', '%' . $query . '%')
            ->orWhere('pwdpinfos.lastname', 'like', '%' . $query . '%')
            ->orWhere('pwdpinfos.cnic', 'like', '%' . $query . '%')
            ->orWhere('pwdpinfos.phone', 'like', '%' . $query . '%');
        });
      }
      $pwdpinfos = $queryBuilder->get();
      $jsonDecodePwdpinfos = json_decode($pwdpinfos);
      $types = Type::select('id', 'name')->get();
      $natures = Nature::select('id', 'name')->get();
      $causes = Cause::select('id', 'name')->get();
      foreach ($jsonDecodePwdpinfos as $dat) {
        foreach ($types as $b) {
          if ($b->id == $dat->typeofd) {
            $dat->typeofd = $b->name;
          }
        }
      }
      return view('Director.pwdDabQueryPwd', compact('jsonDecodePwdpinfos', 'query'))->with('i', ($request->input('page', 1) - 1) * 10);
    }
  }


  public function dabsDataQueryParams($id, Request $request)
  {
    $query = $request->input('q');
    $currentUrl = request()->url();
    $queryBuilder = DB::table('users')
      ->Join('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
      ->Join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
      ->leftJoin('docforms', 'assessmentreports.pwdpinfos_id', '=', 'docforms.pwdpinfos_id')
      ->Join('bdistricts', 'assessmentreports.adistrict', '=', 'bdistricts.id')
      ->Join('mboards', 'assessmentreports.aboard', '=', 'mboards.id')
      ->leftJoin('causes', 'causes.id', '=', 'docforms.causeofd')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('natures', 'natures.id', '=', 'docforms.natureofd')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.phone',
        'pwdpinfos.gender',
        'assessmentreports.regn',
        'assessmentreports.swofficerverified',
        'assessmentreports.cmdhqverified',
        'assessmentreports.regdep',
        'assessmentreports.pwdpinfos_id',
        'docforms.created_at',
        'docforms.prosthisis',
        'docforms.mequip',
        'docforms.mtreat',
        'pwdpinfos.image',
        'assessmentreports.regnum',
        'assessmentreports.fittowork',
        'pwdpinfos.cnic',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'assessmentreports.aboard',
        'docforms.docdate',
        'docforms.natureofd',
        'docforms.typeofd',
        'docforms.causeofd',
        'types.name as typeName',
        'natures.name as natureName',
        'causes.name as causeName'
      )
      ->groupBy('assessmentreports.id')
      ->whereNotNull('assessmentreports.regn')
      ->whereIn('docforms.pwdpinfos_id', function ($query) {
        $query->select('pwdpinfos_id')
          ->from('assessmentreports');
      })
      ->orderBy('assessmentreports.regn', 'ASC');

    if (strpos($currentUrl, "/director/willibrand/") !== false) {
      $queryBuilder->where(function ($queryBuilder) use ($id) {
        $queryBuilder->whereIn('docforms.typeofd', [3])
          ->where('assessmentreports.aboard', '=', $id);
      });
    } else if (strpos($currentUrl, "/director/mwillibrand/") !== false) {
      $queryBuilder->where(function ($queryBuilder) use ($id) {
        $queryBuilder->whereIn('docforms.typeofd', [3])
          ->where('pwdpinfos.gender', '=', 'Male')
          ->where('assessmentreports.aboard', '=', $id);
      });
    } else if (strpos($currentUrl, "/director/fwillibrand/") !== false) {
      $queryBuilder->where(function ($queryBuilder) use ($id) {
        $queryBuilder->whereIn('docforms.typeofd', [3])
          ->where('pwdpinfos.gender', '=', 'Female')
          ->where('assessmentreports.aboard', '=', $id);
      });
    } else if (strpos($currentUrl, "/director/twillibrand/") !== false) {
      $queryBuilder->where(function ($queryBuilder) use ($id) {
        $queryBuilder->whereIn('docforms.typeofd', [3])
          ->where('pwdpinfos.gender', '=', 'Transgender')
          ->where('assessmentreports.aboard', '=', $id);
      });
    } else if (strpos($currentUrl, "/director/notdefinefittowork/") !== false) {
      $queryBuilder->where(function ($queryBuilder) use ($id) {
        $queryBuilder->whereNULL('assessmentreports.fittowork')
          ->where('assessmentreports.aboard', '=', $id);
      });
    }

    if (!empty($query)) {
      $queryBuilder->where(function ($queryBuilder) use ($query) {
        $queryBuilder->where('pwdpinfos.firstname', 'like', '%' . $query . '%')
          ->orWhere('pwdpinfos.lastname', 'like', '%' . $query . '%')
          ->orWhere('pwdpinfos.cnic', 'like', '%' . $query . '%')
          ->orWhere('pwdpinfos.phone', 'like', '%' . $query . '%');
      });
    }
    $pwdpinfos = $queryBuilder

      ->get();
    $jsonDecodePwdpinfos = json_decode($pwdpinfos);
    $types = Type::select('id', 'name')->get();
    $natures = Nature::select('id', 'name')->get();
    $causes = Cause::select('id', 'name')->get();
    foreach ($jsonDecodePwdpinfos as $dat) {
      foreach ($types as $b) {
        if ($b->id == $dat->typeofd) {
          $dat->typeofd = $b->name;
        }
      }
    }
    return view('Director.pwdDabQueryPwd', compact('jsonDecodePwdpinfos', 'query'))->with('i', ($request->input('page', 1) - 1) * 10);
  }


  //nasheman

  public function nasheman()
  {
    $user = auth()->user();
    $user_district = $user->district ?? null;
    $restrictDistrict = $user->hasRole('DD')
      || $user->hasRole('Assessment Board')
      || $user->hasRole('MS DHQ')
      || $user->hasRole('Vocational Trainer')
      || $user->hasRole('tevta')
      || $user->hasRole('DO Welfare');
    $divisionDistrictIds = request()->attributes->get('nasheman_district_ids');

    $periodStart = now()->startOfMonth()->toDateString();
    $periodEnd = now()->endOfMonth()->toDateString();

    // Boarder / day-scholar values vary across MIS forms (0/1, Border/Day Scholar, Yes)
    $boarderSql = "LOWER(TRIM(CAST(nashemans.residence AS CHAR))) IN ('1','border','boarder','yes')";
    $dayScholarSql = "(LOWER(TRIM(CAST(nashemans.residence AS CHAR))) IN ('0','day scholar','dayscholar','no')
      OR nashemans.residence IS NULL OR TRIM(CAST(nashemans.residence AS CHAR)) = '')";

    $hasCapacity = false;
    try {
      $hasCapacity = \Illuminate\Support\Facades\Schema::hasColumn('nashemancenters', 'capacity');
    } catch (\Throwable $e) {
      $hasCapacity = false;
    }
    $capacityExpr = $hasCapacity
      ? 'MAX(COALESCE(nashemancenters.capacity, 0))'
      : '0';

    // Fallback capacities from operational design (used only when column missing)
    $capacityFallback = [
      'nasheman d.g. khan' => 70,
      'home for disabled (nasheman), lahore' => 100,
      'skill development center for pwds (nasheman), multan' => 80,
    ];

    $base = function () use ($restrictDistrict, $user_district, $divisionDistrictIds) {
      $q = DB::table('nashemans')
        ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'nashemans.pwdpinfo_id')
        ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'nashemans.pwdpinfo_id')
        ->leftJoin('nashemancenters', 'nashemancenters.id', '=', 'nashemans.center_id')
        ->leftJoin('bdistricts', 'bdistricts.id', '=', 'nashemancenters.bdistrict_id')
        ->leftJoin('divisions', 'divisions.id', '=', 'bdistricts.division_id')
        ->leftJoin('nasheman_courses', 'nasheman_courses.id', '=', 'nashemans.course_id')
        ->whereNotNull('nashemans.pwdpinfo_id');

      if (is_array($divisionDistrictIds) && count($divisionDistrictIds)) {
        $q->where(function ($w) use ($divisionDistrictIds) {
          $w->whereIn('nashemancenters.bdistrict_id', $divisionDistrictIds)
            ->orWhereIn('nashemans.district_id', $divisionDistrictIds);
        });
      } elseif ($restrictDistrict && $user_district) {
        $q->where(function ($w) use ($user_district) {
          $w->where('nashemancenters.bdistrict_id', $user_district)
            ->orWhere('nashemans.district_id', $user_district);
        });
      }

      return $q;
    };

    // ----- KPI totals -----
    $genderSources = ["NULLIF(TRIM(pwdpinfos.gender),'')"];
    $kpiQuery = (clone $base());
    try {
      if (\Illuminate\Support\Facades\Schema::hasTable('pwdpinfosd')) {
        $kpiQuery->leftJoin('pwdpinfosd', 'pwdpinfosd.id', '=', 'nashemans.pwdpinfo_id');
        $genderSources[] = "NULLIF(TRIM(pwdpinfosd.gender),'')";
      }
      if (\Illuminate\Support\Facades\Schema::hasTable('hc_accounts')) {
        $kpiQuery->leftJoin('hc_accounts', 'hc_accounts.pwdpinfos_id', '=', 'nashemans.pwdpinfo_id');
        $genderSources[] = "NULLIF(TRIM(hc_accounts.gender),'')";
      }
      if (\Illuminate\Support\Facades\Schema::hasTable('hcbop_registrations')) {
        $kpiQuery->leftJoin('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'nashemans.pwdpinfo_id');
        $genderSources[] = "NULLIF(TRIM(hcbop_registrations.gender),'')";
      }
    } catch (\Throwable $e) {
      // Keep primary pwdpinfos.gender fallback
    }
    $genderExpr = "LOWER(TRIM(COALESCE(" . implode(', ', $genderSources) . ", '')))";

    $kpiRow = $kpiQuery->selectRaw("
        COUNT(DISTINCT CASE WHEN nashemans.approval = 'Accepted'
          AND (nashemans.statustrainee = 'Active' OR nashemans.statustrainee IS NULL OR nashemans.statustrainee = '')
          THEN nashemans.id END) AS enrolled,
        COUNT(DISTINCT CASE WHEN nashemans.approval = 'Accepted'
          AND (nashemans.statustrainee = 'Active' OR nashemans.statustrainee IS NULL OR nashemans.statustrainee = '')
          AND ($boarderSql) THEN nashemans.id END) AS boarders,
        COUNT(DISTINCT CASE WHEN nashemans.approval = 'Accepted'
          AND (nashemans.statustrainee = 'Active' OR nashemans.statustrainee IS NULL OR nashemans.statustrainee = '')
          AND ($dayScholarSql) THEN nashemans.id END) AS day_scholars,
        COUNT(DISTINCT CASE WHEN nashemans.approval = 'Accepted'
          AND $genderExpr IN ('male','m')
          AND (nashemans.statustrainee = 'Active' OR nashemans.statustrainee IS NULL OR nashemans.statustrainee = '')
          THEN nashemans.id END) AS male,
        COUNT(DISTINCT CASE WHEN nashemans.approval = 'Accepted'
          AND $genderExpr IN ('female','f')
          AND (nashemans.statustrainee = 'Active' OR nashemans.statustrainee IS NULL OR nashemans.statustrainee = '')
          THEN nashemans.id END) AS female,
        COUNT(DISTINCT CASE WHEN nashemans.approval = 'Accepted'
          AND nashemans.registrationdate BETWEEN ? AND ?
          THEN nashemans.id END) AS admissions,
        COUNT(DISTINCT CASE WHEN nashemans.statustrainee IN ('Completed','Passed Out','Pass Out','Passout')
          AND DATE(nashemans.updated_at) BETWEEN ? AND ?
          THEN nashemans.id END) AS passed_out,
        COUNT(DISTINCT CASE WHEN nashemans.statustrainee IS NOT NULL
          AND nashemans.statustrainee != ''
          AND nashemans.statustrainee NOT IN ('Active','Left')
          THEN nashemans.id END) AS certificates
    ", [$periodStart, $periodEnd, $periodStart, $periodEnd])->first();

    $instituteRows = (clone $base())->selectRaw("
        nashemancenters.id AS mid,
        nashemancenters.name AS institute,
        bdistricts.name AS district,
        divisions.name AS division,
        $capacityExpr AS capacity,
        COUNT(DISTINCT CASE WHEN nashemans.approval = 'Accepted'
          AND (nashemans.statustrainee = 'Active' OR nashemans.statustrainee IS NULL OR nashemans.statustrainee = '')
          THEN nashemans.id END) AS enrolled,
        COUNT(DISTINCT CASE WHEN nashemans.approval = 'Accepted'
          AND (nashemans.statustrainee = 'Active' OR nashemans.statustrainee IS NULL OR nashemans.statustrainee = '')
          AND ($boarderSql) THEN nashemans.id END) AS boarders,
        COUNT(DISTINCT CASE WHEN nashemans.approval = 'Accepted'
          AND (nashemans.statustrainee = 'Active' OR nashemans.statustrainee IS NULL OR nashemans.statustrainee = '')
          AND ($dayScholarSql) THEN nashemans.id END) AS day_scholars,
        COUNT(DISTINCT CASE WHEN nashemans.approval = 'Accepted'
          AND nashemans.registrationdate BETWEEN ? AND ?
          THEN nashemans.id END) AS admissions,
        COUNT(DISTINCT CASE WHEN nashemans.statustrainee IN ('Completed','Passed Out','Pass Out','Passout')
          AND DATE(nashemans.updated_at) BETWEEN ? AND ?
          THEN nashemans.id END) AS passed_out,
        COUNT(DISTINCT CASE WHEN nashemans.statustrainee IS NOT NULL
          AND nashemans.statustrainee != ''
          AND nashemans.statustrainee NOT IN ('Active','Left')
          THEN nashemans.id END) AS certificates,
        0 AS job_placements,
        0 AS counselling
    ", [$periodStart, $periodEnd, $periodStart, $periodEnd])
      ->groupBy('nashemancenters.id', 'nashemancenters.name', 'bdistricts.name', 'divisions.name')
      ->orderBy('bdistricts.name')
      ->get()
      ->map(function ($row) use ($capacityFallback, $hasCapacity) {
        if (!$hasCapacity || !(int) $row->capacity) {
          $key = strtolower(trim((string) $row->institute));
          $row->capacity = $capacityFallback[$key] ?? (int) $row->capacity;
        }
        $row->job_placements = 0;
        $row->counselling = 0;
        return $row;
      });

    // Counselling sessions ≈ event participants in reporting period (MIS proxy)
    $totalCounselling = 0;
    try {
      $totalCounselling = (int) DB::table('nasheman_event_participants')
        ->join('nasheman_events', 'nasheman_events.id', '=', 'nasheman_event_participants.event_id')
        ->whereBetween('nasheman_events.event_date', [$periodStart, $periodEnd])
        ->count();
    } catch (\Throwable $e) {
      $totalCounselling = 0;
    }

    // Distribute provincial counselling evenly across institutes for table display when
    // events are not linked to a center; otherwise leave per-row zeros.
    if ($totalCounselling > 0 && $instituteRows->count()) {
      $share = intdiv($totalCounselling, $instituteRows->count());
      $rem = $totalCounselling % $instituteRows->count();
      foreach ($instituteRows as $i => $row) {
        $row->counselling = $share + ($i < $rem ? 1 : 0);
      }
    }

    $divisionRows = $instituteRows->groupBy(function ($r) {
      return $r->division ?: ($r->district ?: 'Other');
    })->map(function ($group, $name) {
      return (object) [
        'division' => $name,
        'nashemans' => $group->count(),
        'capacity' => (int) $group->sum('capacity'),
        'enrolled' => (int) $group->sum('enrolled'),
        'boarders' => (int) $group->sum('boarders'),
        'day_scholars' => (int) $group->sum('day_scholars'),
        'admissions' => (int) $group->sum('admissions'),
        'passed_out' => (int) $group->sum('passed_out'),
        'certificates' => (int) $group->sum('certificates'),
        'job_placements' => (int) $group->sum('job_placements'),
        'counselling' => (int) $group->sum('counselling'),
      ];
    })->values();

    // Disability category among enrolled
    $disabilityRaw = (clone $base())
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->where('nashemans.approval', 'Accepted')
      ->where(function ($s) {
        $s->where('nashemans.statustrainee', 'Active')
          ->orWhereNull('nashemans.statustrainee')
          ->orWhere('nashemans.statustrainee', '');
      })
      ->select('types.name as type_name', DB::raw('COUNT(DISTINCT nashemans.id) as cnt'))
      ->groupBy('types.name')
      ->get();

    $disability = [
      'physical' => 0,
      'visual' => 0,
      'hearing' => 0,
      'slow' => 0,
    ];
    foreach ($disabilityRaw as $item) {
      $n = strtolower((string) $item->type_name);
      if (str_contains($n, 'physical') || str_contains($n, 'ortho')) {
        $disability['physical'] += (int) $item->cnt;
      } elseif (str_contains($n, 'blind') || str_contains($n, 'visual')) {
        $disability['visual'] += (int) $item->cnt;
      } elseif (str_contains($n, 'deaf') || str_contains($n, 'dumb') || str_contains($n, 'hearing')) {
        $disability['hearing'] += (int) $item->cnt;
      } elseif (str_contains($n, 'slow') || str_contains($n, 'learner') || str_contains($n, 'intellectual')) {
        $disability['slow'] += (int) $item->cnt;
      }
    }

    $courseRows = (clone $base())
      ->where('nashemans.approval', 'Accepted')
      ->where(function ($s) {
        $s->where('nashemans.statustrainee', 'Active')
          ->orWhereNull('nashemans.statustrainee')
          ->orWhere('nashemans.statustrainee', '');
      })
      ->select('nasheman_courses.id as course_id', 'nasheman_courses.name as course', DB::raw('COUNT(DISTINCT nashemans.id) as cnt'))
      ->groupBy('nasheman_courses.id', 'nasheman_courses.name')
      ->orderByDesc('cnt')
      ->limit(8)
      ->get()
      ->filter(fn ($r) => filled($r->course))
      ->values();

    $totalCapacity = (int) $instituteRows->sum('capacity');
    $enrolled = (int) ($kpiRow->enrolled ?? 0);
    $boarders = (int) ($kpiRow->boarders ?? 0);
    $dayScholars = (int) ($kpiRow->day_scholars ?? 0);
    $male = (int) ($kpiRow->male ?? 0);
    $female = (int) ($kpiRow->female ?? 0);
    $admissions = (int) ($kpiRow->admissions ?? 0);
    $passedOut = (int) ($kpiRow->passed_out ?? 0);
    $certificates = (int) ($kpiRow->certificates ?? 0);
    $jobPlacements = 0;
    $stipend = $boarders + $dayScholars; // proxy: enrolled boarders + day scholars (no stipend MIS field)

    $kpis = [
      'capacity' => $totalCapacity,
      'enrolled' => $enrolled,
      'boarders' => $boarders,
      'day_scholars' => $dayScholars,
      'admissions' => $admissions,
      'passed_out' => $passedOut,
      'job_placements' => $jobPlacements,
      'counselling' => $totalCounselling,
      'certificates' => $certificates,
      'stipend' => $stipend,
      'male' => $male,
      'female' => $female,
      'sites' => $instituteRows->count(),
    ];

    $periodLabel = now()->format('F Y');
    $isDivisionScope = is_array($divisionDistrictIds) && count($divisionDistrictIds) > 0;

    return view('Director.nasheman', compact(
      'kpis',
      'instituteRows',
      'divisionRows',
      'disability',
      'courseRows',
      'periodLabel',
      'periodStart',
      'periodEnd',
      'isDivisionScope'
    ));
  }

  public function nashemanDetails(Request $request)
  {
    $metric = $request->input('metric', 'enrolled');
    $divisionFilter = $request->input('division');
    $centerId = $request->input('center_id');
    $category = $request->input('category');
    $courseId = $request->input('course_id');

    $user = auth()->user();
    $user_district = $user->district ?? null;
    $restrictDistrict = $user->hasRole('DD')
      || $user->hasRole('Assessment Board')
      || $user->hasRole('MS DHQ')
      || $user->hasRole('Vocational Trainer')
      || $user->hasRole('tevta')
      || $user->hasRole('DO Welfare');

    $divisionDistrictIds = null;
    if ($request->input('scope') === 'division' || ($user->hasRole('divisionaldirector') && !$user->hasRole('Admin'))) {
      $map = [
        1 => [3, 4, 28],
        2 => [10, 11, 12, 20, 24, 34],
        3 => [30, 14, 6, 2],
        4 => [8, 18, 23, 29],
        5 => [1, 15, 25, 33],
        6 => [31, 27, 26],
        7 => [9, 7, 35, 13],
        8 => [22, 19, 16, 36],
        9 => [32, 17, 21, 5],
      ];
      if (!empty($user->division)) {
        $divisionDistrictIds = $map[(int) $user->division] ?? [0];
      }
    }

    $periodStart = now()->startOfMonth()->toDateString();
    $periodEnd = now()->endOfMonth()->toDateString();
    $periodLabel = now()->format('F Y');

    $boarderSql = "LOWER(TRIM(CAST(nashemans.residence AS CHAR))) IN ('1','border','boarder','yes')";
    $dayScholarSql = "(LOWER(TRIM(CAST(nashemans.residence AS CHAR))) IN ('0','day scholar','dayscholar','no')
      OR nashemans.residence IS NULL OR TRIM(CAST(nashemans.residence AS CHAR)) = '')";

    $metricTitles = [
      'enrolled' => 'Currently Enrolled Trainees',
      'capacity' => 'Enrolled Trainees & Capacity Overview',
      'boarders' => 'Boarders (Residential Trainees)',
      'day_scholars' => 'Day Scholars (Non-Residential Trainees)',
      'male' => 'Male Enrolled Trainees',
      'female' => 'Female Enrolled Trainees',
      'admissions' => "New Admissions ({$periodLabel})",
      'passed_out' => "Passed Out Trainees ({$periodLabel})",
      'certificates' => 'Certificates Issued',
      'stipend' => 'Stipend Recipients (Boarders + Day Scholars)',
      'job_placements' => 'Job Placements',
      'counselling' => "Counselling Sessions ({$periodLabel})",
      'disability' => 'Disability Category Breakdown',
      'course' => 'Course-wise Enrolled Trainees',
      'all' => 'All Nasheman Trainees',
    ];

    $title = $metricTitles[$metric] ?? 'Nasheman Operational Records';
    if ($metric === 'disability' && $category) {
      $catLabels = [
        'physical' => 'Physical Disability',
        'visual' => 'Visual Impairment',
        'hearing' => 'Hearing Impairment',
        'slow' => 'Slow Learners',
      ];
      $title = ($catLabels[$category] ?? ucfirst($category)) . ' — Enrolled Trainees';
    }
    if ($metric === 'course' && $courseId) {
      $cName = DB::table('nasheman_courses')->where('id', $courseId)->value('name');
      if ($cName) {
        $title = "Course: {$cName} — Enrolled Trainees";
      }
    }

    $scopeParts = [];
    if ($divisionFilter) {
      $scopeParts[] = "Division: {$divisionFilter}";
    }
    if ($centerId) {
      $centerName = DB::table('nashemancenters')->where('id', $centerId)->value('name');
      if ($centerName) {
        $scopeParts[] = "Institute: {$centerName}";
      }
    }
    $subtitle = count($scopeParts) ? implode(' | ', $scopeParts) : 'Province-wide Operational Records';

    // Handle Counselling Sessions separately (event participants table)
    if ($metric === 'counselling') {
      $records = collect();
      try {
        $hasPwd = \Illuminate\Support\Facades\Schema::hasTable('pwdpinfos');
        $hasPwdd = \Illuminate\Support\Facades\Schema::hasTable('pwdpinfosd');
        $hasHc = \Illuminate\Support\Facades\Schema::hasTable('hc_accounts');
        $hasReg = \Illuminate\Support\Facades\Schema::hasTable('hcbop_registrations');

        $cq = DB::table('nasheman_event_participants as ep')
          ->join('nasheman_events as ev', 'ev.id', '=', 'ep.event_id')
          ->whereBetween('ev.event_date', [$periodStart, $periodEnd]);

        $nameParts = [];
        $cnicParts = [];
        $genderParts = [];
        if ($hasPwd) {
          $cq->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'ep.pwdpinfo_id');
          $nameParts[] = "NULLIF(TRIM(CONCAT(COALESCE(pwdpinfos.firstname,''), ' ', COALESCE(pwdpinfos.lastname,''))), '')";
          $cnicParts[] = "NULLIF(TRIM(pwdpinfos.cnic), '')";
          $genderParts[] = "NULLIF(TRIM(pwdpinfos.gender), '')";
        }
        if ($hasPwdd) {
          $cq->leftJoin('pwdpinfosd', 'pwdpinfosd.id', '=', 'ep.pwdpinfo_id');
          $nameParts[] = "NULLIF(TRIM(CONCAT(COALESCE(pwdpinfosd.firstname,''), ' ', COALESCE(pwdpinfosd.lastname,''))), '')";
          $cnicParts[] = "NULLIF(TRIM(pwdpinfosd.cnic), '')";
          $genderParts[] = "NULLIF(TRIM(pwdpinfosd.gender), '')";
        }
        if ($hasHc) {
          $cq->leftJoin('hc_accounts', 'hc_accounts.pwdpinfos_id', '=', 'ep.pwdpinfo_id');
          $nameParts[] = "NULLIF(TRIM(hc_accounts.name), '')";
          $cnicParts[] = "NULLIF(TRIM(hc_accounts.cnic), '')";
          $genderParts[] = "NULLIF(TRIM(hc_accounts.gender), '')";
        }
        if ($hasReg) {
          $cq->leftJoin('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'ep.pwdpinfo_id');
          $nameParts[] = "NULLIF(TRIM(hcbop_registrations.name), '')";
          $cnicParts[] = "NULLIF(TRIM(hcbop_registrations.cnic), '')";
          $genderParts[] = "NULLIF(TRIM(hcbop_registrations.gender), '')";
        }

        $nameSql = count($nameParts) ? "COALESCE(" . implode(', ', $nameParts) . ", CONCAT('Participant #', ep.pwdpinfo_id))" : "CONCAT('Participant #', ep.pwdpinfo_id)";
        $cnicSql = count($cnicParts) ? "COALESCE(" . implode(', ', $cnicParts) . ", '—')" : "'—'";
        $genderSql = count($genderParts) ? "COALESCE(" . implode(', ', $genderParts) . ", '—')" : "'—'";

        $records = $cq->selectRaw("
            ep.id as record_id,
            {$nameSql} as trainee_name,
            {$cnicSql} as cnic,
            {$genderSql} as gender,
            ev.event_name as institute,
            '—' as district,
            '—' as division,
            COALESCE(ev.remarks, 'Counselling Session') as course_name,
            '—' as disability_type,
            'Event' as residence_label,
            'Attended' as approval,
            'Participant' as statustrainee,
            ev.event_date as registrationdate
        ")->get()->unique('record_id')->values();
      } catch (\Throwable $e) {
        $records = collect();
      }

      return view('Director.nasheman_details', compact('records', 'title', 'subtitle', 'metric', 'periodLabel'));
    }

    // Job placements currently have no dedicated MIS field (matches 0 on dashboard)
    if ($metric === 'job_placements') {
      $records = collect();
      return view('Director.nasheman_details', compact('records', 'title', 'subtitle', 'metric', 'periodLabel'));
    }

    $q = DB::table('nashemans')
      ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'nashemans.pwdpinfo_id')
      ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'nashemans.pwdpinfo_id')
      ->leftJoin('types', 'types.id', '=', 'docforms.typeofd')
      ->leftJoin('nashemancenters', 'nashemancenters.id', '=', 'nashemans.center_id')
      ->leftJoin('bdistricts', 'bdistricts.id', '=', 'nashemancenters.bdistrict_id')
      ->leftJoin('divisions', 'divisions.id', '=', 'bdistricts.division_id')
      ->leftJoin('nasheman_courses', 'nasheman_courses.id', '=', 'nashemans.course_id')
      ->whereNotNull('nashemans.pwdpinfo_id');

    $hasPwdd = \Illuminate\Support\Facades\Schema::hasTable('pwdpinfosd');
    $hasHc = \Illuminate\Support\Facades\Schema::hasTable('hc_accounts');
    $hasReg = \Illuminate\Support\Facades\Schema::hasTable('hcbop_registrations');

    $nameParts = ["NULLIF(TRIM(CONCAT(COALESCE(pwdpinfos.firstname,''), ' ', COALESCE(pwdpinfos.lastname,''))), '')"];
    $cnicParts = ["NULLIF(TRIM(pwdpinfos.cnic), '')"];
    $genderParts = ["NULLIF(TRIM(pwdpinfos.gender), '')"];

    if ($hasPwdd) {
      $q->leftJoin('pwdpinfosd', 'pwdpinfosd.id', '=', 'nashemans.pwdpinfo_id');
      $nameParts[] = "NULLIF(TRIM(CONCAT(COALESCE(pwdpinfosd.firstname,''), ' ', COALESCE(pwdpinfosd.lastname,''))), '')";
      $cnicParts[] = "NULLIF(TRIM(pwdpinfosd.cnic), '')";
      $genderParts[] = "NULLIF(TRIM(pwdpinfosd.gender), '')";
    }
    if ($hasHc) {
      $q->leftJoin('hc_accounts', 'hc_accounts.pwdpinfos_id', '=', 'nashemans.pwdpinfo_id');
      $nameParts[] = "NULLIF(TRIM(hc_accounts.name), '')";
      $cnicParts[] = "NULLIF(TRIM(hc_accounts.cnic), '')";
      $genderParts[] = "NULLIF(TRIM(hc_accounts.gender), '')";
    }
    if ($hasReg) {
      $q->leftJoin('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'nashemans.pwdpinfo_id');
      $nameParts[] = "NULLIF(TRIM(hcbop_registrations.name), '')";
      $cnicParts[] = "NULLIF(TRIM(hcbop_registrations.cnic), '')";
      $genderParts[] = "NULLIF(TRIM(hcbop_registrations.gender), '')";
    }

    if (is_array($divisionDistrictIds) && count($divisionDistrictIds)) {
      $q->where(function ($w) use ($divisionDistrictIds) {
        $w->whereIn('nashemancenters.bdistrict_id', $divisionDistrictIds)
          ->orWhereIn('nashemans.district_id', $divisionDistrictIds);
      });
    } elseif ($restrictDistrict && $user_district) {
      $q->where(function ($w) use ($user_district) {
        $w->where('nashemancenters.bdistrict_id', $user_district)
          ->orWhere('nashemans.district_id', $user_district);
      });
    }

    if ($divisionFilter) {
      $q->where(function ($w) use ($divisionFilter) {
        $w->where('divisions.name', $divisionFilter)
          ->orWhere(function ($w2) use ($divisionFilter) {
            $w2->whereNull('divisions.name')->where('bdistricts.name', $divisionFilter);
          });
      });
    }
    if ($centerId) {
      $q->where('nashemans.center_id', $centerId);
    }

    $genderExpr = "LOWER(TRIM(COALESCE(" . implode(', ', $genderParts) . ", '')))";
    $activeScope = function ($query) {
      $query->where('nashemans.approval', 'Accepted')
        ->where(function ($s) {
          $s->where('nashemans.statustrainee', 'Active')
            ->orWhereNull('nashemans.statustrainee')
            ->orWhere('nashemans.statustrainee', '');
        });
    };

    switch ($metric) {
      case 'enrolled':
      case 'capacity':
        $activeScope($q);
        break;
      case 'boarders':
        $activeScope($q);
        $q->whereRaw("($boarderSql)");
        break;
      case 'day_scholars':
        $activeScope($q);
        $q->whereRaw("($dayScholarSql)");
        break;
      case 'stipend':
        $activeScope($q);
        $q->whereRaw("(($boarderSql) OR ($dayScholarSql))");
        break;
      case 'male':
        $activeScope($q);
        $q->whereRaw("$genderExpr IN ('male','m')");
        break;
      case 'female':
        $activeScope($q);
        $q->whereRaw("$genderExpr IN ('female','f')");
        break;
      case 'admissions':
        $q->where('nashemans.approval', 'Accepted')
          ->whereBetween('nashemans.registrationdate', [$periodStart, $periodEnd]);
        break;
      case 'passed_out':
        $q->whereIn('nashemans.statustrainee', ['Completed', 'Passed Out', 'Pass Out', 'Passout'])
          ->whereBetween(DB::raw('DATE(nashemans.updated_at)'), [$periodStart, $periodEnd]);
        break;
      case 'certificates':
        $q->whereNotNull('nashemans.statustrainee')
          ->where('nashemans.statustrainee', '!=', '')
          ->whereNotIn('nashemans.statustrainee', ['Active', 'Left']);
        break;
      case 'disability':
        $activeScope($q);
        $q->where(function ($w) use ($category) {
          if ($category === 'physical') {
            $w->where('types.name', 'LIKE', '%physical%')->orWhere('types.name', 'LIKE', '%ortho%');
          } elseif ($category === 'visual') {
            $w->where('types.name', 'LIKE', '%blind%')->orWhere('types.name', 'LIKE', '%visual%');
          } elseif ($category === 'hearing') {
            $w->where('types.name', 'LIKE', '%deaf%')->orWhere('types.name', 'LIKE', '%dumb%')->orWhere('types.name', 'LIKE', '%hearing%');
          } elseif ($category === 'slow') {
            $w->where('types.name', 'LIKE', '%slow%')->orWhere('types.name', 'LIKE', '%learner%')->orWhere('types.name', 'LIKE', '%intellectual%');
          }
        });
        break;
      case 'course':
        $activeScope($q);
        if ($courseId) {
          $q->where('nashemans.course_id', $courseId);
        }
        break;
      case 'all':
      default:
        break;
    }

    $nameSql = "COALESCE(" . implode(', ', $nameParts) . ", CONCAT('Trainee #', nashemans.pwdpinfo_id))";
    $cnicSql = "COALESCE(" . implode(', ', $cnicParts) . ", '—')";
    $genderDisplaySql = "COALESCE(" . implode(', ', $genderParts) . ", '—')";

    $records = $q->selectRaw("
        nashemans.id as record_id,
        {$nameSql} as trainee_name,
        {$cnicSql} as cnic,
        TRIM({$genderDisplaySql}) as gender,
        COALESCE(nashemancenters.name, '—') as institute,
        COALESCE(bdistricts.name, '—') as district,
        COALESCE(divisions.name, '—') as division,
        COALESCE(nasheman_courses.name, '—') as course_name,
        COALESCE(types.name, '—') as disability_type,
        CASE WHEN ($boarderSql) THEN 'Boarder' ELSE 'Day Scholar' END as residence_label,
        COALESCE(NULLIF(nashemans.approval, ''), 'Pending') as approval,
        COALESCE(NULLIF(nashemans.statustrainee, ''), 'Active') as statustrainee,
        nashemans.registrationdate
    ")
    ->orderByDesc('nashemans.id')
    ->get()
    ->unique('record_id')
    ->values();

    return view('Director.nasheman_details', compact('records', 'title', 'subtitle', 'metric', 'periodLabel'));
  }

  public function totalrequests(Request $request, $id)
  {
    $Totalrequests = DB::table('users')
      ->leftJoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
      ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('nashemans', 'pwdpinfos.id', '=', 'nashemans.pwdpinfo_id')
      ->leftJoin('bdistricts', 'bdistricts.id', '=', 'nashemans.district_id')
      ->leftJoin('nashemancenters', 'nashemancenters.id', '=', 'nashemans.center_id')
      ->leftJoin('nasheman_courses', 'nasheman_courses.id', '=', 'nashemans.course_id')
      ->select(
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'pwdpinfos.cnic',
        'nashemancenters.name as institute',
        'nasheman_courses.name as course_name',
        'bdistricts.name as district_name',
        'nashemans.registrationdate as date'
      )
      // ->whereNotNull('nashemans.approval')
      ->where('nashemancenters.id', '=', $id)

      ->get();

    $jsonDecodepwdpinfos = json_decode($Totalrequests);

    return view('Director.totalRequestsNasheman', compact('jsonDecodepwdpinfos', 'id'));
  }

  public function approvedrequests(Request $request, $id)
  {
    $ApprovedRequests = DB::table('users')
      ->leftJoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
      ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('nashemans', 'pwdpinfos.id', '=', 'nashemans.pwdpinfo_id')
      ->leftJoin('bdistricts', 'bdistricts.id', '=', 'nashemans.district_id')
      ->leftJoin('nashemancenters', 'nashemancenters.id', '=', 'nashemans.center_id')
      ->leftJoin('nasheman_courses', 'nasheman_courses.id', '=', 'nashemans.course_id')
      ->select(
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'pwdpinfos.cnic',
        'nashemancenters.name as institute',
        'nasheman_courses.name as course_name',
        'bdistricts.name as district_name',
        'nashemans.registrationdate as date'
      )
      ->where('nashemans.approval', '=', 'Accepted')
      ->where('nashemancenters.id', '=', $id)

      ->get();

    $jsonDecodepwdpinfos = json_decode($ApprovedRequests);

    return view('Director.approvedRequestsNashemans', compact('jsonDecodepwdpinfos', 'id'));
  }

  public function rejectedrequests(Request $request, $id)
  {
    $RejectedRequests = DB::table('users')
      ->leftJoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
      ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('nashemans', 'pwdpinfos.id', '=', 'nashemans.pwdpinfo_id')
      ->leftJoin('bdistricts', 'bdistricts.id', '=', 'nashemans.district_id')
      ->leftJoin('nashemancenters', 'nashemancenters.id', '=', 'nashemans.center_id')
      ->leftJoin('nasheman_courses', 'nasheman_courses.id', '=', 'nashemans.course_id')
      ->select(
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'pwdpinfos.cnic',
        'nashemancenters.name as institute',
        'nasheman_courses.name as course_name',
        'bdistricts.name as district_name',
        'nashemans.registrationdate as date'
      )

      ->where('nashemans.approval', '=', 'Rejected')  // Assuming 'approval' is the relevant column
      ->where('nashemancenters.id', '=', $id)

      ->get();

    $jsonDecodepwdpinfos = json_decode($RejectedRequests);

    return view('Director.rejectedRequestsNasheman', compact('jsonDecodepwdpinfos', 'id'));
  }


  // pendingRequestsNasheman
  public function pendingrequests(Request $request, $id)
  {

    $PendingRequests = DB::table('users')
    ->leftJoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
    ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
    ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
    ->join('nashemans', 'pwdpinfos.id', '=', 'nashemans.pwdpinfo_id')
    ->leftJoin('nashemancenters', 'nashemancenters.id', '=', 'nashemans.center_id')
    ->leftJoin('bdistricts', 'bdistricts.id', '=', 'nashemancenters.bdistrict_id')
    ->leftJoin('nasheman_courses', 'nasheman_courses.id', '=', 'nashemans.course_id')
    ->select(
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'pwdpinfos.cnic',
        'nashemancenters.name as institute',
        'nasheman_courses.name as course_name',
        'bdistricts.name as district_name',
        'nashemans.registrationdate as date'
    )
    ->where('nashemancenters.id', '=', $id)
    ->where(function ($query) {
        $query->whereNull('nashemans.approval')
              ->orWhere('nashemans.approval', '');
    })
    ->get();


    $jsonDecodepwdpinfos = json_decode($PendingRequests);

    return view('Director.pendingRequestsNasheman', compact('jsonDecodepwdpinfos', 'id'));
  }

  //for view list
  public function certifiedrequests(Request $request, $id)
  {
    $PendingRequests = DB::table('users')
      ->leftJoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
      ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->leftJoin('nashemans', 'pwdpinfos.id', '=', 'nashemans.pwdpinfo_id')
      ->leftJoin('bdistricts', 'bdistricts.id', '=', 'nashemans.district_id')
      ->leftJoin('nashemancenters', 'nashemancenters.id', '=', 'nashemans.center_id')
      ->leftJoin('nasheman_courses', 'nasheman_courses.id', '=', 'nashemans.course_id')
      ->select(
        'pwdpinfos.id',
        'pwdpinfos.firstname',
        'pwdpinfos.lastname',
        'pwdpinfos.cnic',
        'nashemancenters.name as institute',
        'nasheman_courses.name as course_name',
        'bdistricts.name as district_name',
        'nashemans.registrationdate as date'
      )
      ->where('nashemancenters.id', '=', $id)
      ->wherenotnull('regn')
      ->where(function ($query) {
        $query->Where('nashemans.statustrainee', '!=', '');
      })
      ->distinct('nashemans.id')

      ->get();

    $jsonDecodepwdpinfos = json_decode($PendingRequests);

    return view('Director.certifiedRequestsNasheman', compact('jsonDecodepwdpinfos', 'id',));
  }

  //for view certificate
  public function nashemancerti($id)
  {

    $nas = Nasheman::where('pwdpinfo_id', $id)->first();

    try {
      $pwdpinfos = DB::table('users')
        ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
        ->leftjoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
        ->leftjoin('nashemans', 'pwdpinfos.id', '=', 'nashemans.pwdpinfo_id')
        ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
        ->select('nashemans.id as nas_id', 'nashemans.*', 'pwdpinfos.*')
        ->where('nashemans.pwdpinfo_id', '!=', NULL)
        ->where('nashemans.approval', '=', 'Accepted')
        ->where('nashemans.statusemployment', '!=', NULL)
        ->where('pwdpinfos.id', '=', $id)->first();

      //  dd($pwdpinfos);
      // dd($id);
      return view('Nasheman.certi', compact('nas', 'pwdpinfos'));
    } catch (\Throwable $th) {

      return redirect()->back();
    }
  }

  //enabled

  public function enabled()
  {
    $user_district = auth()->user()->district;
    $enabled = DB::select("SELECT
    nashemancenters.id as mid,
    bdistricts.name as dname,
    nashemancenters.name as mname,
    COUNT(DISTINCT CASE WHEN nashemans.approval IS NULL OR nashemans.approval = '' or nashemans.approval = 'Accepted' or nashemans.approval = 'Rejected' THEN nashemans.id END) as total,
    COUNT(DISTINCT CASE WHEN nashemans.approval IS NULL OR nashemans.approval = '' THEN nashemans.id END) as pending,
    COUNT(DISTINCT CASE WHEN nashemans.approval = 'Accepted' THEN nashemans.id END) as Verified,
    COUNT(DISTINCT CASE WHEN nashemans.approval = 'Rejected' THEN nashemans.id END) as Notverified,
    nashemans.district_id as district
    FROM users
    LEFT JOIN pwdpinfos ON pwdpinfos.user_id = users.id
    LEFT JOIN assessmentreports ON pwdpinfos.id = assessmentreports.pwdpinfos_id
    LEFT JOIN docforms ON pwdpinfos.id = docforms.pwdpinfos_id
    JOIN nashemans ON pwdpinfos.id = nashemans.pwdpinfo_id
    LEFT JOIN bdistricts ON bdistricts.id = nashemans.district_id
    LEFT JOIN nashemancenters ON nashemancenters.id = nashemans.center_id
    WHERE nashemans.pwdpinfo_id IS NOT NULL AND regn IS NOT NULL
    GROUP BY nashemancenters.name, nashemancenters.id, nashemans.district_id
    ORDER BY bdistricts.id
        ");
    // dd($nasheman);
    // Check if the user has the 'DD' role and add the additional district filter
    if (
      auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') ||
      auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') ||
      auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')
    ) {
      $nasheman = array_filter($nasheman, function ($item) use ($user_district) {
        return $item->district === $user_district;  // Use the alias 'district' to access the value
      });
    }
    return view('Director.nasheman', compact('nasheman'));
  }


  // Director concession - start
  public function concession()
  {
    $user_district = auth()->user()->district;
    $concession = DB::select("SELECT

            count( case when servicename is not null then concessions.id end) as total,
            count( case when servicename = 'DRTC' then concessions.id end) as drtc,
            count( case when servicename = 'Ham Qadam' then concessions.id end) as pspa,
            count( case when servicename = 'Zakat' then concessions.id end) as 'zakat',
            count( case when servicename = 'BISP' then concessions.id end) as 'bisp',
            count( case when servicename = 'Baitulmaal' then concessions.id end) as 'bm'

            FROM concessions
        ");

    // dd($concession);

    return view('Director.concession', compact('concession'));
  }

  public function concessionservices($type)
  {
    $concession = '';
    if ($type == 'total') {
      $concession = DB::select("SELECT

      pwdpinfos.firstname,
      pwdpinfos.lastname,
      bdistricts.name as bdistrict,
      mboards.name as mboard,
      concessions.pcrdp,
      concessions.cnic,
      concessions.fundtype,
      concessions.frequency,
      concessions.servicename

      FROM users
      LEFT JOIN pwdpinfos ON pwdpinfos.user_id = users.id
      RIGHT JOIN concessions ON concessions.pwdpinfos_id = pwdpinfos.id
      LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = pwdpinfos.id
      LEFT JOIN mboards ON mboards.id = assessmentreports.aboard
      LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict
      GROUP BY concessions.id
      ORDER BY concessions.id

    ");
    } elseif ($type == 'drtc') {
      $concession = DB::select("SELECT

      pwdpinfos.firstname,
      pwdpinfos.lastname,
      bdistricts.name as bdistrict,
      mboards.name as mboard,
      concessions.pcrdp,
      concessions.cnic,
      concessions.fundtype,
      concessions.frequency,
      concessions.servicename

      FROM users
      LEFT JOIN pwdpinfos ON pwdpinfos.user_id = users.id
      RIGHT JOIN concessions ON concessions.pwdpinfos_id = pwdpinfos.id
      LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = pwdpinfos.id
      LEFT JOIN mboards ON mboards.id = assessmentreports.aboard
      LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict
      where concessions.servicename = 'DRTC'
      GROUP BY concessions.id
      ORDER BY concessions.id
      ");
    } elseif ($type == 'pspa') {
      $concession = DB::select("SELECT

      pwdpinfos.firstname,
      pwdpinfos.lastname,
      bdistricts.name as bdistrict,
      mboards.name as mboard,
      concessions.pcrdp,
      concessions.cnic,
      concessions.fundtype,
      concessions.frequency,
      concessions.servicename

      FROM users
      LEFT JOIN pwdpinfos ON pwdpinfos.user_id = users.id
      RIGHT JOIN concessions ON concessions.pwdpinfos_id = pwdpinfos.id
      LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = pwdpinfos.id
      LEFT JOIN mboards ON mboards.id = assessmentreports.aboard
      LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict
      where concessions.servicename = 'Ham Qadam'
      GROUP BY concessions.id
      ORDER BY concessions.id
      ");
    } elseif ($type == 'bisp') {
      $concession = DB::select("SELECT

      pwdpinfos.firstname,
      pwdpinfos.lastname,
      bdistricts.name as bdistrict,
      mboards.name as mboard,
      concessions.pcrdp,
      concessions.cnic,
      concessions.fundtype,
      concessions.frequency,
      concessions.servicename

      FROM users
      LEFT JOIN pwdpinfos ON pwdpinfos.user_id = users.id
      RIGHT JOIN concessions ON concessions.pwdpinfos_id = pwdpinfos.id
      LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = pwdpinfos.id
      LEFT JOIN mboards ON mboards.id = assessmentreports.aboard
      LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict
      where  concessions.servicename = 'BISP'
      GROUP BY concessions.id
      ORDER BY concessions.id
      ");
    } elseif ($type == 'zakat') {
      $concession = DB::select("SELECT

      pwdpinfos.firstname,
      pwdpinfos.lastname,
      bdistricts.name as bdistrict,
      mboards.name as mboard,
      concessions.pcrdp,
      concessions.cnic,
      concessions.fundtype,
      concessions.frequency,
      concessions.servicename

      FROM users
      LEFT JOIN pwdpinfos ON pwdpinfos.user_id = users.id
      RIGHT JOIN concessions ON concessions.pwdpinfos_id = pwdpinfos.id
      LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = pwdpinfos.id
      LEFT JOIN mboards ON mboards.id = assessmentreports.aboard
      LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict
      where a concessions.servicename = 'ZAKAT'
      GROUP BY concessions.id
      ORDER BY concessions.id
      ");
    } elseif ($type == 'bm') {
      $concession = DB::select("SELECT

      pwdpinfos.firstname,
      pwdpinfos.lastname,
      bdistricts.name as bdistrict,
      mboards.name as mboard,
      concessions.pcrdp,
      concessions.cnic,
      concessions.fundtype,
      concessions.frequency,
      concessions.servicename

      FROM users
      LEFT JOIN pwdpinfos ON pwdpinfos.user_id = users.id
      RIGHT JOIN concessions ON concessions.pwdpinfos_id = pwdpinfos.id
      LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = pwdpinfos.id
      LEFT JOIN mboards ON mboards.id = assessmentreports.aboard
      LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict
      where  concessions.servicename = BM
      GROUP BY concessions.id
      ORDER BY concessions.id
      ");
    }

    // dd($concession);

    return view('Director.concessionServices', compact('concession', 'type'));
  }
  // Director concession - end

  //-----------------------------------------------

  // Director service provider - start
  public function serviceprovider()
  {
    $user1 = Auth::user()->id;
    $user =  Docprofile::all()->where('user_id', $user1)->first();
    $bmtotal = DB::connection('mysql5')
      ->table('users')
      ->leftjoin('regforms', 'regforms.user_id', 'users.id')
      ->where('users.source', 'Like', '%pwd-web-serviceprovider%')
      ->where('regforms.disable', '=', 'yes')
      ->whereExists(function ($query) {
        $query->select(DB::raw(1))
          ->from('regforms')
          ->whereRaw('regforms.user_id = users.id');
      })
      ->count();

    $drtc = $results = DB::select("
            SELECT
                COUNT(id) AS total,
                COUNT(CASE WHEN DATE(created_at) = DATE(NOW()) THEN id END) AS current_day,
                COUNT(CASE WHEN MONTH(created_at) = MONTH(NOW()) THEN id END) AS current_month,
                COUNT(CASE WHEN YEAR(created_at) = YEAR(NOW()) THEN id END) AS current_year
            FROM
                formdrtcs
            WHERE
                source IS NOT NULL
             ");

    $enabled = new \GuzzleHttp\Client();
    $system = $enabled->request('GET', 'http://10.50.206.60:8000/api/countenabled-lived',  [
      'headers' => [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',
      ],
    ]);
    $pwds = json_decode($system->getBody());
    $totalenabled = $pwds->data;

    $currentDate = Carbon::now()->toDateString();
    $currentMonth = Carbon::now()->month;
    $currentYear = Carbon::now()->year;
    $bmtoday  = DB::connection('mysql5')
      ->table('users')
      ->rightJoin('regforms', 'users.id', '=', 'regforms.user_id')
      ->where('users.source', 'Like', '%pwd-web-serviceprovider%')
      ->where('reg_date', $currentDate)
      ->where('regforms.disable', '=', 'yes')

      ->count();
    $bmmonth  = DB::connection('mysql5')
      ->table('users')
      ->rightJoin('regforms', 'users.id', '=', 'regforms.user_id')
      ->where('users.source', 'Like', '%pwd-web-serviceprovider%')
      ->whereMonth('reg_date', $currentMonth)
      ->where('regforms.disable', '=', 'yes')

      ->count();
    $bmyear  = DB::connection('mysql5')
      ->table('users')
      ->rightJoin('regforms', 'users.id', '=', 'regforms.user_id')
      ->where('users.source', 'Like', '%pwd-web-serviceprovider%')
      ->whereYear('reg_date', $currentYear)
      ->where('regforms.disable', '=', 'yes')

      ->count();

    $pwdtillappointment = DB::SELECT("SELECT
      COUNT(DISTINCT (CASE WHEN appointments.id THEN `appointments`.`id` END)) AS `total`,
      COUNT(DISTINCT (CASE WHEN DATE(appointments.created_at) = CURDATE() THEN `appointments`.`id` END)) AS `today`,
      COUNT(DISTINCT (CASE WHEN (MONTH(appointments.created_at) = MONTH(CURDATE())) THEN `appointments`.`id` END)) AS `monthly`,
      COUNT(DISTINCT (CASE WHEN (Year(appointments.created_at) = Year(CURDATE())) THEN `appointments`.`id` END)) AS `yearly`
      FROM `users`
      LEFT JOIN pwdpinfos ON pwdpinfos.user_id = users.id
      LEFT JOIN appointments ON appointments.pwdpinfos_id = pwdpinfos.id
      WHERE `users`.`source` LIKE '%pwd-web-serviceprovider%'
          AND EXISTS (
              SELECT 1
              FROM `appointments`
              WHERE `appointments`.`pwdpinfos_id` = `pwdpinfos`.`id`
          ) ");
    // dd($pwdtillappointment[0]->total);
    if ($user != "") {
      $user = $user->user_id;
    } else {
      $user = "";
    }
    return view('Director.serviceprovider', compact('user', 'totalenabled', 'bmtotal', 'bmtoday', 'bmmonth', 'bmyear', 'pwdtillappointment', 'drtc'));
  }

  public function detaileServiceprovider($type)
  {
    $jsonDecodepwdpinfos = null;
    $servicename = null;
    $user_id = null;

    if ($type == 'dpmistotal') {
      $servicename = 'DPMIS';
      $jsonDecodepwdpinfos = DB::SELECT("SELECT assessmentreports.adistrict,
      assessmentreports.aboard, assessmentreports.aboard as boardid, COUNT(appointments.id) as pwd
      FROM `users`
      LEFT JOIN pwdpinfos ON pwdpinfos.user_id = users.id
      LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = pwdpinfos.id
      LEFT JOIN docforms ON docforms.pwdpinfos_id = pwdpinfos.id

      LEFT JOIN appointments ON appointments.pwdpinfos_id = pwdpinfos.id
      WHERE `users`.`source` LIKE '%pwd-web-serviceprovider%'

          GROUP BY `assessmentreports`.`adistrict` AND `assessmentreports`.`aboard`
          HAVING pwd > 0
      ");
    } else if ($type == 'bmtotal') {
      $servicename = 'Bait-UL-Maal';
      $bmlist = [];
      $bmtotal = DB::connection('mysql5')
        ->table('users')
        ->leftjoin('regforms', 'regforms.user_id', 'users.id')
        ->select('users.name', 'users.cnic', 'users.source', 'users.district_id')
        ->selectRaw('regforms.reg_date as date')
        ->where('users.source', 'Like', '%pwd-web-serviceprovider%')
        ->where('regforms.disable', '=', 'yes')
        ->whereExists(function ($query) {
          $query->select(DB::raw(1))
            ->from('regforms')
            ->whereRaw('regforms.user_id = users.id');
        })

        ->get();

      foreach ($bmtotal as $bt) {
        $jsonDecodepwdpinfos = DB::select("
        SELECT

            assessmentreports.aboard,
            assessmentreports.adistrict,


        FROM
            pwdpinfos
            LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = pwdpinfos.id
            LEFT JOIN docforms ON docforms.pwdpinfos_id = pwdpinfos.id

        WHERE
          pwdpinfos.cnic = '$bt->cnic'
       ");
        if (!empty($jsonDecodepwdpinfos)) {
          foreach ($jsonDecodepwdpinfos as $jd) {

            $bt->aboard = $jd->aboard;
            $bt->adistrict = $jd->adistrict;
          }
        } else {

          $bt->aboard = NULL;
          $bt->adistrict = $bt->district_id;;
        }
      };

      $jsonDecodepwdpinfos = $bmtotal;
      // dd($jsonDecodepwdpinfos);

      foreach ($jsonDecodepwdpinfos as $dat) {
        $user_id = explode('-', $dat->source)[3];
        $dat->source = DB::select("SELECT name from users where id = '$user_id'")[0]->name;
      };
    } elseif ($type == "drtctotal") {
      $servicename = 'DRTC';
      $jsonDecodepwdpinfos = DB::select("
        SELECT

            assessmentreports.aboard,
            assessmentreports.adistrict,

            DATE (formdrtcs.created_at) as date

        FROM
            formdrtcs
            LEFT JOIN pwdpinfos ON formdrtcs.pwdpinfos_id = pwdpinfos.id
            LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = pwdpinfos.id
            LEFT JOIN docforms ON docforms.pwdpinfos_id = pwdpinfos.id

        WHERE
          source IS NOT NULL
       ");

      foreach ($jsonDecodepwdpinfos as $dat) {
        $user_id = explode('-', $dat->source)[3];
        $dat->source = DB::select("SELECT name from users where id = '$user_id'")[0]->name;
      }
    } elseif ($type == "enabledtotal") {
      $servicename = '#Enabled';

      $client = new \GuzzleHttp\Client();
      $enabledtotal = $client->request('GET', 'http://10.50.206.60:8000/api/totalenabled-lived',  [
        'headers' => [
          'Accept' => 'application/json',
          'Content-Type' => 'application/json',
        ],
      ]);
      $pwds3 = json_decode($enabledtotal->getBody());
      $enabledtotal = $pwds3->data;
      //  dd($enabledtotal);

      foreach ($enabledtotal as $bt) {
        $jsonDecodepwdpinfos = DB::select("SELECT

              assessmentreports.aboard,
              assessmentreports.adistrict,


          FROM
              pwdpinfos
              LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = pwdpinfos.id
              LEFT JOIN docforms ON docforms.pwdpinfos_id = pwdpinfos.id

          WHERE
            pwdpinfos.cnic = '$bt->cnic'
         ");
        if (!empty($jsonDecodepwdpinfos)) {
          foreach ($jsonDecodepwdpinfos as $jd) {

            $bt->aboard = $jd->aboard;
            $bt->adistrict = $jd->adistrict;
          }
        } else {
          $bt->aboard = NULL;
          $bt->adistrict = $bt->district_id;;
        }
      };
      $jsonDecodepwdpinfos = $enabledtotal;
      foreach ($jsonDecodepwdpinfos as $dat) {
        $user_id = explode('-', $dat->source)[3];
        $dat->source = DB::select("SELECT name from users where id = '$user_id'")[0]->name;
      }
    }


    $district   = DB::select('SELECT bdistricts.id, bdistricts.name FROM bdistricts');
    $board      = DB::select('SELECT mboards.id, mboards.name FROM mboards');



    foreach ($jsonDecodepwdpinfos as $dat) {
      foreach ($district as $b) {
        if ($b->id == $dat->adistrict) {
          $dat->adistrict = $b->name;
        }
      }
    }
    foreach ($jsonDecodepwdpinfos as $dat) {
      foreach ($board as $b) {
        if ($b->id == $dat->aboard) {
          $dat->aboard = $b->name;
        }
      }
    }


    // dd($jsonDecodepwdpinfos);
    return view('Director.detailsServiceProvider', compact('jsonDecodepwdpinfos', 'servicename', 'type'));
  }

  public function pwddetaileServiceprovider($type, $id)
  {
    $jsonDecodepwdpinfos = null;
    $servicename = null;
    $user_id = null;

    if ($type == 'dpmistotal') {
      $servicename = 'DPMIS';
      $jsonDecodepwdpinfos = DB::SELECT("SELECT assessmentreports.aboard as boardid, users.source, pwdpinfos.firstname, pwdpinfos.lastname, pwdpinfos.cnic,
      DATE (appointments.created_at) as date
      FROM `users`
      LEFT JOIN pwdpinfos ON pwdpinfos.user_id = users.id
      LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = pwdpinfos.id
      LEFT JOIN docforms ON docforms.pwdpinfos_id = pwdpinfos.id

      LEFT JOIN appointments ON appointments.pwdpinfos_id = pwdpinfos.id
      WHERE `users`.`source` LIKE '%pwd-web-serviceprovider%' AND assessmentreports.aboard = $id

          GROUP BY `appointments`.`id` ");

      $spusers = User::SELECT('source', 'id')->where('users.source', 'Like', '%pwd-web-serviceprovider%')->get();
      foreach ($spusers as $sp) {
        $user_id = explode('-', $sp->source)[3];
        $sp->name = DB::select("SELECT name from users where id = $user_id")[0]->name;
        $sp->user_id = $user_id;
      }
      foreach ($jsonDecodepwdpinfos as $dat) {
        $user_id = explode('-', $dat->source)[3];
        foreach ($spusers as $b) {
          if ($b->id == $user_id) {
            $dat->source = $b->name;
          }
        }
      }
    } else if ($type == 'bmtotal') {
      $servicename = 'Bait-UL-Maal';
      $bmlist = [];
      $bmtotal = DB::connection('mysql5')
        ->table('users')
        ->leftjoin('regforms', 'regforms.user_id', 'users.id')
        ->select('users.name', 'users.cnic', 'users.source', 'users.district_id')
        ->selectRaw('regforms.reg_date as date')
        ->where('users.source', 'Like', '%pwd-web-serviceprovider%')
        ->where('regforms.disable', '=', 'yes')
        ->whereExists(function ($query) {
          $query->select(DB::raw(1))
            ->from('regforms')
            ->whereRaw('regforms.user_id = users.id');
        })

        ->get();

      foreach ($bmtotal as $bt) {
        $jsonDecodepwdpinfos = DB::select("
        SELECT
            pwdpinfos.firstname,
            pwdpinfos.lastname,
            pwdpinfos.cnic,


        FROM
            pwdpinfos
            LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = pwdpinfos.id
            LEFT JOIN docforms ON docforms.pwdpinfos_id = pwdpinfos.id

        WHERE
          pwdpinfos.cnic = '$bt->cnic'
       ");
        if (!empty($jsonDecodepwdpinfos)) {
          foreach ($jsonDecodepwdpinfos as $jd) {
            $bt->firstname = $jd->firstname;
            $bt->lastname = $jd->lastname;
            $bt->cnic = $jd->cnic;
          }
        } else {

          $bt->firstname = NULL;
          $bt->lastname = NULL;
        }
      };

      $jsonDecodepwdpinfos = $bmtotal;
      // dd($jsonDecodepwdpinfos);

      foreach ($jsonDecodepwdpinfos as $dat) {
        $user_id = explode('-', $dat->source)[3];
        $dat->source = DB::select("SELECT name from users where id = '$user_id'")[0]->name;
      };
    } elseif ($type == "drtctotal") {
      $servicename = 'DRTC';
      $jsonDecodepwdpinfos = DB::select("
        SELECT
            pwdpinfos.firstname,
            pwdpinfos.lastname,
            pwdpinfos.cnic,
            formdrtcs.source,
            DATE (formdrtcs.created_at) as date

        FROM
            formdrtcs
            LEFT JOIN pwdpinfos ON formdrtcs.pwdpinfos_id = pwdpinfos.id
            LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = pwdpinfos.id
            LEFT JOIN docforms ON docforms.pwdpinfos_id = pwdpinfos.id

        WHERE
          source IS NOT NULL
       ");

      foreach ($jsonDecodepwdpinfos as $dat) {
        $user_id = explode('-', $dat->source)[3];
        $dat->source = DB::select("SELECT name from users where id = '$user_id'")[0]->name;
      }
    } elseif ($type == "enabledtotal") {
      $servicename = '#Enabled';

      $client = new \GuzzleHttp\Client();
      $enabledtotal = $client->request('GET', 'http://10.50.206.60:8000/api/totalenabled-lived',  [
        'headers' => [
          'Accept' => 'application/json',
          'Content-Type' => 'application/json',
        ],
      ]);
      $pwds3 = json_decode($enabledtotal->getBody());
      $enabledtotal = $pwds3->data;
      //  dd($enabledtotal);

      foreach ($enabledtotal as $bt) {
        $jsonDecodepwdpinfos = DB::select("SELECT
              pwdpinfos.firstname,
              pwdpinfos.lastname,
              pwdpinfos.cnic,


          FROM
              pwdpinfos
              LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = pwdpinfos.id
              LEFT JOIN docforms ON docforms.pwdpinfos_id = pwdpinfos.id

          WHERE
            pwdpinfos.cnic = '$bt->cnic'
         ");
        if (!empty($jsonDecodepwdpinfos)) {
          foreach ($jsonDecodepwdpinfos as $jd) {
            $bt->firstname = $jd->firstname;
            $bt->lastname = $jd->lastname;
            $bt->cnic = $jd->cnic;
          }
        } else {
          $bt->firstname = NULL;
          $bt->lastname = NULL;
          $bt->date = $bt->district_id;;
        }
      };
      $jsonDecodepwdpinfos = $enabledtotal;
      foreach ($jsonDecodepwdpinfos as $dat) {
        $user_id = explode('-', $dat->source)[3];
        $dat->source = DB::select("SELECT name from users where id = '$user_id'")[0]->name;
      }
    }


    return view('Director.pwddetailsServiceProvider', compact('jsonDecodepwdpinfos', 'servicename', 'type'));
  }

  public function jobqouta()
  {
    $id = auth()->user()->name;
    $jobs = Jobquota::get();
    $dep = Department::select('id', 'name')->get();
    $subdep = Subdepartment::select('id', 'name')->get();
    $stats = $this->getQuotaStats();
    $postnames = JobpostName::select('id', 'postname')->get();
    $totalEnrollments = Establishment::count(); 

    $groupedData = [];
    $i  = 1;
    foreach ($jobs as $job) {
      $departmentId = $job->department_id;

      if (!isset($groupedData[$departmentId])) {
        $groupedData[$departmentId] = [
          'department_id' => $dep->where('id', $departmentId)->first()->name,
          'subdepartments' => [],
          'department' => $departmentId,
          'sr' => $i,
        ];
      }
      $i++;

      $subdepartment = $subdep->where('id', $job->subdepartment_id)->first();
      // dd($departmentId , $subdepartment);
      $totalcount = DB::select("select COUNT(jobquotas.id) as count
          FROM jobquotas
          where jobquotas.department_id = $departmentId AND jobquotas.subdepartment_id = $subdepartment->id
        ")[0]->count;

      $postname = $postnames->where('id', $job->postname)->first();
      if (empty($postname)) {
        $postname = '';
      } else {
        $postname = $postname->postname;
      }
      $groupedData[$departmentId]['subdepartments'][] = [
        'subdepartment_id' => $subdepartment->name,
        'subdepart' => $subdepartment->id,
        'postname' => $postname,
        'scale' => $job->scale,
        'postvacant' => $job->postvacant,
        'postrecruitment' => $job->postrecruitment,
        'totalcount' => $totalcount,
      ];
    }

    $jsonDecodepwddep = json_decode(json_encode(array_values($groupedData)));

    return view('Director.3%jobqouta', compact('jsonDecodepwddep', 'id','stats','totalEnrollments'
));
  }

  public function pwdsjobqouta(Request $request, $depart, $subdepart)
  {
    $pwdjobqouta = DB::select("select
      pwdjobqoutas.name, pwdjobqoutas.cnic,
      pwdjobqoutas.phone, pwdjobqoutas.pcrdp,
      pwdjobqoutas.post_id, pwdjobqoutas.department_id,
      pwdjobqoutas.subdepartment_id   
      FROM pwdjobqoutas
      where pwdjobqoutas.department_id = $depart AND pwdjobqoutas.subdepartment_id = $subdepart
      ");

    // dd($pwdjobqouta);

    $pwdjob = Pwddesignation::where('department_id', $depart)->get();
    // dd($pwdjob);
    $dep    = Department::select('id', 'name')->get();

    foreach ($pwdjobqouta as $dat) {
      foreach ($dep as $b) {
        if ($b->id == $dat->department_id) {
          $dat->department_id = $b->name;
        }
      }
      foreach ($pwdjob as $b) {
        if ($b->id == $dat->post_id) {
          $dat->post_id = $b->name;
        }
      }
    }
    $jsonDecodepwddep = $pwdjobqouta;
    // dd($jsonDecodepwddep);
    return view('Director.pwdsjobqouta', compact('jsonDecodepwddep'));
  }

  public function processreport(Request $request)
  {
    return view('Director.distehprogressreport');
  }
  public function himmatcard(Request $request)
  {
    $data = DB::select("Select count(pwdpinfos_id) as Count , verified from himmatcards where verified is not null group by verified;");
    $data2 = DB::table('himmatcards')->count();

    $genderData = DB::select("SELECT count(*) as countOfGender , gender from himmatcards inner join pwdpinfos on himmatcards.pwdpinfos_id = pwdpinfos.id group by gender;");

    return view('Director.himmatcard', ['data' => $data, 'data2' => $data2, "genderData" => $genderData]);
  }
  public function card_distribution(Request $request)
  {
    $data = HcAccounts::select(
          'hc_accounts.name AS Name',
          'hc_accounts.father_spouse_name AS Father_SpouseName',
          'hc_accounts.cnic',
          'hc_accounts.phone',
          'hc_accounts.beneficiary_status',
          DB::raw('DATE(hc_accounts.camp_date) AS Date'),
          'btehsils.name AS tehsil',
          'bdistricts.name AS district',
          DB::raw("CASE
                      WHEN hc_accounts.card_no = 'yes' THEN 'Card handed over'
                      WHEN hc_accounts.card_no IS NULL THEN 'Pending/Absent'
                      WHEN hc_accounts.card_no = 'no' THEN 'Pending/Absent'
                  END AS CardStatus")
      )
      ->leftJoin('bdistricts', 'bdistricts.id', '=', 'hc_accounts.district')
      ->leftJoin('btehsils', 'btehsils.id', '=', 'hc_accounts.tehsil')
      ->where('hc_accounts.card_no', 'yes')
      ->whereIn('pwdpinfos_id', function($query) {
    $query->select('pwdpinfos_id')->from('hcboptrans_responses');
})

      ->get();
    return view('Himmatcard.Director.hc_card_distribution', compact('data'));
  }
  public function getData()
  {
    $data = DB::select("Select count(pwdpinfos_id) as Count , verified from himmatcards where verified is not null group by verified;");
    $data2 = DB::table('himmatcards')->count();

    $genderData = DB::select("SELECT count(*) as countOfGender , gender from himmatcards inner join pwdpinfos on himmatcards.pwdpinfos_id = pwdpinfos.id group by gender;");

    return response()->json(['data' => $data, 'data2' => $data2, 'genderData' => $genderData,]);
  }

  public function districtstats(Request $request)
  {
    return view('Director.districtstats');
  }

  public function labourDivision()
  {
    // Fetch the user's division and determine the associated districts
    $user_division = auth()->user()->division;
    $division_districts = '';

    switch ($user_division) {
      case 1:
        $division_districts = "('3','4','28')";
        break;
      case 2:
        $division_districts = "('10','11','12','20','24','34')";
        break;
      case 3:
        $division_districts = "('30','14','6','2')";
        break;
      case 4:
        $division_districts = "('8','18','23','29')";
        break;
      case 5:
        $division_districts = "('1','15','25','33')";
        break;
      case 6:
        $division_districts = "('31','27','26')";
        break;
      case 7:
        $division_districts = "('9','7','35','13')";
        break;
      case 8:
        $division_districts = "('22','19','16','36')";
        break;
      case 9:
        $division_districts = "('32','17','21','5')";
        break;
      default:
        $division_districts = "('0')";
        break;
    }

    // Fetch labour data filtered by the districts associated with the user's division
    $labour = DB::select("
       SELECT mboards.id as mid, bdistricts.name as dname, mboards.name as mname,
           COUNT(CASE WHEN swofficerverified IS NOT NULL THEN assessmentreports.id END) AS total,
           COUNT(CASE WHEN swofficerverified IS NOT NULL AND vocationalmverified IS NULL THEN assessmentreports.id END) AS pending,
           COUNT(CASE WHEN vocationalmverified = 'Yes' THEN assessmentreports.id END) AS Verified,
           COUNT(CASE WHEN vocationalmverified = 'No' THEN assessmentreports.id END) AS 'Not Verified',
           assessmentreports.adistrict AS district
       FROM assessmentreports
       LEFT JOIN mboards ON mboards.id = assessmentreports.aboard
       LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict
       WHERE assessmentreports.adistrict IN $division_districts
       GROUP BY mboards.name, mboards.id, assessmentreports.adistrict
       ORDER BY bdistricts.id
   ");

    return view('Director.labour', compact('labour'));
  }
  public function tevtaDivision()
  {
    // Fetch the user's division
    $user_division = auth()->user()->division;
    $division_districts = '';

    // Determine the districts associated with the user's division
    switch ($user_division) {
      case 1:
        $division_districts = "('3','4','28')";
        break;
      case 2:
        $division_districts = "('10','11','12','20','24','34')";
        break;
      case 3:
        $division_districts = "('30','14','6','2')";
        break;
      case 4:
        $division_districts = "('8','18','23','29')";
        break;
      case 5:
        $division_districts = "('1','15','25','33')";
        break;
      case 6:
        $division_districts = "('31','27','26')";
        break;
      case 7:
        $division_districts = "('9','7','35','13')";
        break;
      case 8:
        $division_districts = "('22','19','16','36')";
        break;
      case 9:
        $division_districts = "('32','17','21','5')";
        break;
      default:
        $division_districts = "('0')";
        break;
    }

    // Fetch tevta data filtered by the districts associated with the user's division
    $tevta = DB::select("
        SELECT mboards.id as tid, bdistricts.name as dname, mboards.name as mname,
            count(case when swofficerverified is not null then assessmentreports.id end) as total,
            count(case when swofficerverified is not null and technicalmverified is null then assessmentreports.id end) as pending,
            count(case when swofficerverified is not null and technicalmverified = 'Yes' then assessmentreports.id end) as Verified,
            count(case when swofficerverified is not null and technicalmverified = 'No' then assessmentreports.id end) as 'Not Verified',
            assessmentreports.adistrict as district
        FROM assessmentreports
        LEFT JOIN mboards ON mboards.id = assessmentreports.aboard
        LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict
        WHERE assessmentreports.adistrict IN $division_districts
        GROUP BY mboards.name, mboards.id, assessmentreports.adistrict
        ORDER BY bdistricts.id
    ");

    // Check if the user has specific roles and filter the data by the user's district
    if (auth()->user()->hasRole('DD') || auth()->user()->hasRole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $user_district = auth()->user()->district;
      $tevta = array_filter($tevta, function ($item) use ($user_district) {
        return $item->district == $user_district;
      });
    }

    return view('Director.tevta', compact('tevta'));
  }
  public function reassessmentDivision(Request $request)
  {
    // Fetch the user's division and determine the associated districts
    $user_division = auth()->user()->division;
    $division_districts = '';

    // Define districts based on the user's division
    switch ($user_division) {
      case 1:
        $division_districts = "('3','4','28')";
        break;
      case 2:
        $division_districts = "('10','11','12','20','24','34')";
        break;
      case 3:
        $division_districts = "('30','14','6','2')";
        break;
      case 4:
        $division_districts = "('8','18','23','29')";
        break;
      case 5:
        $division_districts = "('1','15','25','33')";
        break;
      case 6:
        $division_districts = "('31','27','26')";
        break;
      case 7:
        $division_districts = "('9','7','35','13')";
        break;
      case 8:
        $division_districts = "('22','19','16','36')";
        break;
      case 9:
        $division_districts = "('32','17','21','5')";
        break;
      default:
        $division_districts = "('0')";
        break;
    }

    // Fetch total data with division-based district filter
    $totaldabs = DB::select("
          SELECT bdistricts.name as dname, bdistricts.id as did, mboards.name as bname, mboards.id as bid,
              COUNT(DISTINCT CASE WHEN assessmentreports.regn IS NOT NULL THEN assessmentreports.id END) AS totalpwd,
              COUNT(CASE WHEN reassessments.id THEN reassessments.id END) AS totalReassessment,
              SUM(CASE WHEN reassessments.reassess THEN reassessments.reassess END) AS totalReassessmentCount,
              COUNT(CASE WHEN reassessments.ddarequest = '' THEN reassessments.id END) AS pending,
              COUNT(CASE WHEN reassessments.ddarequest = '0' THEN reassessments.id END) AS rejected,
              COUNT(CASE WHEN reassessments.ddarequest = '1' AND reassessments.appoint = '' THEN reassessments.id END) AS approved,
              COUNT(CASE WHEN reassessments.appoint = '1' AND reassessments.mdfillform = '' AND reassessments.ddv = '' THEN reassessments.id END) AS appointment,
              COUNT(CASE WHEN reassessments.appoint = '1' AND reassessments.mdfillform = '1' AND reassessments.ddv = '' THEN reassessments.id END) AS mdboard,
              COUNT(CASE WHEN reassessments.appoint = '1' AND reassessments.mdfillform = '1' AND reassessments.ddv = '1' THEN reassessments.id END) AS ddverified
          FROM bdistricts
          LEFT JOIN mboards ON mboards.bdistrict_id = bdistricts.id
          LEFT JOIN users ON mboards.id = users.board
          LEFT JOIN pwdpinfos ON users.id = pwdpinfos.user_id
          LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = pwdpinfos.id
          LEFT JOIN reassessments ON reassessments.pwdpinfos_id = pwdpinfos.id
          WHERE bdistricts.id IN $division_districts
          GROUP BY mboards.name, mboards.id
          ORDER BY mboards.id
      ");

    // Check if the user has specific roles and filter data by district
    if (auth()->user()->hasRole('DD') || auth()->user()->hasRole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
      $totaldabs = array_filter($totaldabs, function ($item) use ($user_district) {
        return $item->did === (int)$user_district;
      });
    }

    return view('Director.directorReassessment', compact('totaldabs'));
  }
  public function nashemanDivision()
  {
    // Same operational dashboard as /nasheman, scoped to the signed-in user's division districts
    $map = [
      1 => [3, 4, 28],
      2 => [10, 11, 12, 20, 24, 34],
      3 => [30, 14, 6, 2],
      4 => [8, 18, 23, 29],
      5 => [1, 15, 25, 33],
      6 => [31, 27, 26],
      7 => [9, 7, 35, 13],
      8 => [22, 19, 16, 36],
      9 => [32, 17, 21, 5],
    ];
    $districtIds = $map[(int) auth()->user()->division] ?? [0];

    // Temporarily filter via request attribute consumed inside nasheman()
    request()->attributes->set('nasheman_district_ids', $districtIds);
    return $this->nasheman();
  }
  public function concessionDivision()
  {
    // Fetch the user's division and determine the associated districts
    $user_division = auth()->user()->division;
    $division_districts = '';

    // Map the user's division to its associated district IDs
    switch ($user_division) {
      case 1:
        $division_districts = "('3','4','28')";
        break;
      case 2:
        $division_districts = "('10','11','12','20','24','34')";
        break;
      case 3:
        $division_districts = "('30','14','6','2')";
        break;
      case 4:
        $division_districts = "('8','18','23','29')";
        break;
      case 5:
        $division_districts = "('1','15','25','33')";
        break;
      case 6:
        $division_districts = "('31','27','26')";
        break;
      case 7:
        $division_districts = "('9','7','35','13')";
        break;
      case 8:
        $division_districts = "('22','19','16','36')";
        break;
      case 9:
        $division_districts = "('32','17','21','5')";
        break;
      default:
        $division_districts = "('0')";
        break;
    }

    // Fetch concession data filtered by the districts associated with the user's division
    $concession = DB::select("
        SELECT
            COUNT(CASE WHEN servicename IS NOT NULL THEN concessions.id END) AS total,
            COUNT(CASE WHEN servicename = 'DRTC' THEN concessions.id END) AS drtc,
            COUNT(CASE WHEN servicename = 'Ham Qadam' THEN concessions.id END) AS pspa,
            COUNT(CASE WHEN servicename = 'Zakat' THEN concessions.id END) AS zakat,
            COUNT(CASE WHEN servicename = 'BISP' THEN concessions.id END) AS bisp,
            COUNT(CASE WHEN servicename = 'Baitulmaal' THEN concessions.id END) AS bm
        FROM concessions
        JOIN pwdpinfos ON concessions.pwdpinfos_id = pwdpinfos.id
        WHERE pwdpinfos.district IN $division_districts
    ");

    return view('Director.concession', compact('concession'));
  }
  // new function for divisional himmat card stats
  public function divisionhimmatcard(Request $request)
  {
    $data = DB::select("Select count(pwdpinfos_id) as Count , verified from himmatcards where verified is not null group by verified;");
    $data2 = DB::table('himmatcards')->count();
    $genderData = DB::select("SELECT count(*) as countOfGender , gender from himmatcards inner join pwdpinfos on himmatcards.pwdpinfos_id = pwdpinfos.id group by gender;");
    return view('division.divisionhimmatcard', ['data' => $data, 'data2' => $data2, "genderData" => $genderData]);
  }
  public function assistiveDevicesCount(Request $request)
  {
    $assistiveDevicesCount = DB::select("
          SELECT
              bdistricts.id AS district_id,
              bdistricts.name AS district_name,
              hc_verifier.district,
              COUNT(CASE WHEN hc_verifier.verification_status = 'Verified' THEN pwdpinfos_id END) AS verified_count,
              COUNT(CASE WHEN hc_verifier.verification_status = 'In Progress' THEN pwdpinfos_id END) AS in_progress_count
          FROM hc_verifier
          LEFT JOIN bdistricts ON bdistricts.id = hc_verifier.district
          WHERE hc_verifier.assistive_device IS NOT NULL
          AND hc_verifier.assistive_device NOT IN (84,85,86,87,88,89,90)
          GROUP BY hc_verifier.district, bdistricts.name
      ");

    $totalVerified = 0;
    $totalNotVerified = 0;
    $totalInProgress = 0;

    foreach ($assistiveDevicesCount as $stat) {
      $totalVerified += $stat->verified_count;
      $totalNotVerified += 0;
      $totalInProgress += $stat->in_progress_count;
    }

    $totalAssistiveDevices = $totalVerified + $totalNotVerified + $totalInProgress;

    $assistiveDevicesStats = DB::select("
        SELECT
           hc_protheses.name,
           COUNT(DISTINCT hc_verifier.id) AS assistive_device_count
           FROM hc_verifier
          LEFT JOIN hc_protheses ON hc_protheses.id = hc_verifier.assistive_device
          WHERE hc_verifier.verification_status IN ('Verified', 'In Progress')
          AND hc_verifier.assistive_device IS NOT NULL
          AND hc_verifier.assistive_device NOT IN (84,85,86,87,88,89,90)
          GROUP BY hc_protheses.name
    ");

    $totalDevices = array_sum(array_column($assistiveDevicesStats, 'assistive_device_count'));

    return view('Director.assistiveDevicesCount', [
      'assistiveDevicesCount' => $assistiveDevicesCount,
      'totalVerified' => $totalVerified,
      'totalNotVerified' => $totalNotVerified,
      'totalInProgress' => $totalInProgress,
      'totalAssistiveDevices' => $totalAssistiveDevices,
      'assistiveDevicesStats' => $assistiveDevicesStats,
      'totalDevices' => $totalDevices,


    ]);
  }

  public function assistiveDevicesStats($district, $status)
  {
    $assistiveDevicesStats = DB::select("
        SELECT
           hc_protheses.name,
           COUNT(DISTINCT hc_verifier.id) AS assistive_device_count
           FROM hc_verifier
          LEFT JOIN bdistricts ON bdistricts.id = hc_verifier.district
          LEFT JOIN hc_protheses ON hc_protheses.id = hc_verifier.assistive_device
          WHERE hc_verifier.verification_status = ?
          AND hc_verifier.district = ?
          AND hc_verifier.assistive_device IS NOT NULL
          GROUP BY hc_protheses.name
    ", [$status, $district]);

    $districtName = DB::table('bdistricts')->where('id', $district)->value('name');

    $totalDevices = array_sum(array_column($assistiveDevicesStats, 'assistive_device_count'));

    return view('Director.assistiveDevicesStats', ['assistiveDevicesStats' => $assistiveDevicesStats, 'districtName' => $districtName, 'status' => $status, 'totalDevices' => $totalDevices]);
  }

  public function himmatcard_verified()
  {
    $data = DB::select("SELECT bdistricts.name,bdistricts.id,count(himmatcards.assigned_to) as total_assigned,count(case when himmatcards.assigned_to is not null and himmatcards.id not in (SELECT himmat_id from hc_verifier) then himmatcards.id end) as pending,count(case when hc_verifier.verification_status = 'Verified' then himmatcards.id end) as verified,count(case when hc_verifier.verification_status = 'Not Verified' then himmatcards.id end) as notverified,count(case when hc_verifier.verification_status = 'Not Found' then himmatcards.id end) as notfound from bdistricts left join himmatcards on himmatcards.district = bdistricts.id left join hc_verifier on himmatcards.id = hc_verifier.himmat_id  group by bdistricts.id");

    $users = DB::select("SELECT count(users.id) as verifiers,bdistricts.id as district from bdistricts left join users on users.district = bdistricts.id where users.id in (select model_id from model_has_roles where role_id = '33') group by bdistricts.id");

    foreach ($data as $key => $dat) {
      $dat->verifiers = 0;
      foreach ($users as $us) {
        if ($dat->id == $us->district) {
          $dat->verifiers = $us->verifiers;
        }
      }
    }

    return view('Director.districtveriferstat', compact('data'));
  }

  public function himmatcard_verifer($district)
  {
    return view('Director.verifierstats', compact('district'));
  }

  public function himmatcardverification()
  {
    return view("Director.districtverificationstats");
  }

  public function daywise_himmatcardverification(Request $request)
  {
    return view('Himmatcard.Director.daywisedistrictvericationstats');
  }

  public function pwd_himmatcard_verification_stats_board_district_sort(Request $request)
  {
    $fromDate = $request->input('from_date');
    $toDate = $request->input('to_date');
    $religion = $request->input('religion');
    $type = $request->input('type');
    $gender = $request->input('gender');
    $year = $request->input('yearwise');
    $ageFrom = $request->input('fromage');
    $ageTo = $request->input('toage');

    $query1 = DB::table('district_hc_verificationsort')
    ->select(
      'district',
      'District_Name',
      DB::raw('SUM(Total) as Total'),
      DB::raw('SUM(Verified) as Verified'),
      DB::raw('SUM(Not_Verified) as Not_Verified'),
      DB::raw('SUM(Not_Found) as Not_Found'),
      DB::raw('SUM(In_Progress) as In_Progress'),
      DB::raw('SUM(Died) as Died'),
      DB::raw('SUM(onedayback) as onedayback'),
      DB::raw('SUM(twodayback) as twodayback'),
      DB::raw('SUM(threedayback) as threedayback'),
      DB::raw('SUM(fourdayback) as fourdayback'),
      DB::raw('SUM(fivedayback) as fivedayback'),
      DB::raw('SUM(today) as today')
    )->groupBy('district');

    if ($fromDate && $toDate) {
      $query1->whereBetween('assign_date', [$fromDate, $toDate]);
    }
    if ($religion) {
      $query1->where('religion', $religion);
    }
    if ($year) {
      $query1->whereYear('assign_date', $year);
    }
    if ($ageFrom !== null && $ageTo !== null) {
      $query1->whereBetween('dob', [$ageFrom, $ageTo]);
    } elseif ($ageFrom !== null) {
      $query1->where('dob', '>=', $ageFrom);
    } elseif ($ageTo !== null) {
      $query1->where('dob', '<=', $ageTo);
    }
    if ($type) {
      $query1->where('typeofd', $type);
    }
    if ($gender) {
      $query1->where('gender', $gender);
    }
    if ($fromDate && $toDate && !$religion && !$year && !$ageFrom && !$ageTo && !$type && !$gender) {
      $query1->whereBetween('assign_date', [$fromDate, $toDate]);
    }
    if (!$fromDate && !$toDate && $religion && !$year && !$ageFrom && !$ageTo && !$type && !$gender) {
      $query1->where('religion', $religion);
    }
    if (!$fromDate && !$toDate && !$religion && $year && !$ageFrom && !$ageTo && !$type && !$gender) {
      $query1->whereYear('assign_date', $year);
    }
    if (!$fromDate && !$toDate && !$religion && !$year && $ageFrom && $ageTo && !$type && !$gender) {
      $query1->whereBetween('dob', [$ageFrom, $ageTo]);
    }
    if (!$fromDate && !$toDate && !$religion && !$year && !$ageFrom && !$ageTo && $type && !$gender) {
      $query1->where('typeofd', $type);
    }
    if (!$fromDate && !$toDate && !$religion && !$year && !$ageFrom && !$ageTo && !$type && $gender) {
      $query1->where('gender', $gender);
    }
    if ($fromDate && $toDate && $religion && !$year && !$ageFrom && !$ageTo && !$type && !$gender) {
      $query1->whereBetween('assign_date', [$fromDate, $toDate])
        ->where('religion', $religion);
    }
    if ($fromDate && $toDate && $religion && $year && !$ageFrom && !$ageTo && !$type && !$gender) {
      $query1->whereBetween('assign_date', [$fromDate, $toDate])
        ->where('religion', $religion)
        ->whereYear('assign_date', $year);
    }
    if (!$fromDate && !$toDate && $religion && !$year && !$ageFrom && !$ageTo && $type && !$gender) {
      $query1->where('religion', $religion)
        ->where('typeofd', $type);
    }
    if ($fromDate && $toDate && $religion && !$year && !$ageFrom && !$ageTo && $type && $gender) {
      $query1->whereBetween('assign_date', [$fromDate, $toDate])
        ->where('religion', $religion)
        ->where('typeofd', $type)
        ->where('gender', $gender);
    }
    if ($fromDate && $toDate && $religion && $year && $ageFrom && $ageTo && $type && $gender) {
      $query1->whereBetween('assign_date', [$fromDate, $toDate])
        ->where('religion', $religion)
        ->whereYear('assign_date', $year)
        ->whereBetween('dob', [$ageFrom, $ageTo])
        ->where('typeofd', $type)
        ->where('gender', $gender);
    }
    if ($fromDate && $toDate && !$religion && $year && !$ageFrom && !$ageTo && $type && !$gender) {
      $query1->whereBetween('assign_date', [$fromDate, $toDate])
        ->whereYear('assign_date', $year)
        ->where('typeofd', $type);
    }
    if ($fromDate && $toDate && !$religion && !$year && $ageFrom && $ageTo && !$type && !$gender) {
      $query1->whereBetween('assign_date', [$fromDate, $toDate])
        ->whereBetween('dob', [$ageFrom, $ageTo]);
    }
    if ($fromDate && $toDate && $religion && !$year && !$ageFrom && !$ageTo && !$type && $gender) {
      $query1->whereBetween('assign_date', [$fromDate, $toDate])
        ->where('religion', $religion)
        ->where('gender', $gender);
    }
    if (!$fromDate && !$toDate && $religion && $year && !$ageFrom && !$ageTo && $type && !$gender) {
      $query1->where('religion', $religion)
        ->whereYear('assign_date', $year)
        ->where('typeofd', $type);
    }
    if (!$fromDate && !$toDate && $religion && !$year && $ageFrom && $ageTo && !$type && $gender) {
      $query1->where('religion', $religion)
        ->whereBetween('dob', [$ageFrom, $ageTo])
        ->where('gender', $gender);
    }
    if (!$fromDate && !$toDate && !$religion && $year && $ageFrom && $ageTo && $type && !$gender) {
      $query1->whereYear('assign_date', $year)
        ->whereBetween('dob', [$ageFrom, $ageTo])
        ->where('typeofd', $type);
    }
    if ($fromDate && $toDate && !$religion && $year && $ageFrom && $ageTo && !$type && !$gender) {
      $query1->whereBetween('assign_date', [$fromDate, $toDate])
        ->whereYear('assign_date', $year)
        ->whereBetween('dob', [$ageFrom, $ageTo]);
    }
    if (!$fromDate && !$toDate && $religion && !$year && !$ageFrom && !$ageTo && $type && $gender) {
      $query1->where('religion', $religion)
        ->where('typeofd', $type)
        ->where('gender', $gender);
    }
    if ($fromDate && $toDate && $religion && $year && !$ageFrom && !$ageTo && $type && !$gender) {
      $query1->whereBetween('assign_date', [$fromDate, $toDate])
        ->where('religion', $religion)
        ->whereYear('assign_date', $year)
        ->where('typeofd', $type);
    }
    if ($fromDate && $toDate && $religion && !$year && $ageFrom && $ageTo && !$type && !$gender) {
      $query1->whereBetween('assign_date', [$fromDate, $toDate])
        ->where('religion', $religion)
        ->whereBetween('dob', [$ageFrom, $ageTo]);
    }
    if ($fromDate && $toDate && $religion && !$year && !$ageFrom && !$ageTo && $type && $gender) {
      $query1->whereBetween('assign_date', [$fromDate, $toDate])
        ->where('religion', $religion)
        ->where('typeofd', $type)
        ->where('gender', $gender);
    }
    if (!$fromDate && !$toDate && $religion && $year && $ageFrom && $ageTo && !$type && !$gender) {
      $query1->where('religion', $religion)
        ->whereYear('assign_date', $year)
        ->whereBetween('dob', [$ageFrom, $ageTo]);
    }
    if (!$fromDate && !$toDate && !$religion && $year && !$ageFrom && !$ageTo && $type && $gender) {
      $query1->whereYear('assign_date', $year)
        ->where('typeofd', $type)
        ->where('gender', $gender);
    }
    if ($fromDate && $toDate && $religion && $year && !$ageFrom && !$ageTo && $type && $gender) {
      $query1->whereBetween('assign_date', [$fromDate, $toDate])
        ->where('religion', $religion)
        ->whereYear('assign_date', $year)
        ->where('typeofd', $type)
        ->where('gender', $gender);
    }
    if ($fromDate && $toDate && !$religion && $year && $ageFrom && $ageTo && $type && !$gender) {
      $query1->whereBetween('assign_date', [$fromDate, $toDate])
        ->whereYear('assign_date', $year)
        ->whereBetween('dob', [$ageFrom, $ageTo])
        ->where('typeofd', $type);
    }
    if ($fromDate && $toDate && !$religion && $year && !$ageFrom && !$ageTo && $type && $gender) {
      $query1->whereBetween('assign_date', [$fromDate, $toDate])
        ->whereYear('assign_date', $year)
        ->where('typeofd', $type)
        ->where('gender', $gender);
    }
    if ($fromDate && $toDate && $religion && $year && $ageFrom && $ageTo && !$type && $gender) {
      $query1->whereBetween('assign_date', [$fromDate, $toDate])
        ->where('religion', $religion)
        ->whereYear('assign_date', $year)
        ->whereBetween('dob', [$ageFrom, $ageTo])
        ->where('gender', $gender);
    }
    // if ($fromDate && $toDate && $religion && $year && $ageFrom && $ageTo && $type && $gender) {
    //   $query1->whereBetween('assign_date', [$fromDate, $toDate])
    //          ->where('religion', $religion)
    //          ->whereYear('assign_date', $year)
    //          ->whereBetween('age', [$ageFrom, $ageTo]);
    // }

    $query1 = $query1->get();
    // dd($query1);
    // $query2 = DB::table('tehsil_hc_verificationstats')->get();
    $query2 = DB::table('tehsil_hc_verificationsort')
    ->select(
      'tehsil',
      'District_Name',
      DB::raw('SUM(Total) as Total'),
      DB::raw('SUM(Verified) as Verified'),
      DB::raw('SUM(Not_Verified) as Not_Verified'),
      DB::raw('SUM(Not_Found) as Not_Found'),
      DB::raw('SUM(In_Progress) as In_Progress'),
      DB::raw('SUM(Died) as Died'),
      DB::raw('SUM(onedayback) as onedayback'),
      DB::raw('SUM(twodayback) as twodayback'),
      DB::raw('SUM(threedayback) as threedayback'),
      DB::raw('SUM(fourdayback) as fourdayback'),
      DB::raw('SUM(fivedayback) as fivedayback'),
      DB::raw('SUM(today) as today')
    )->groupBy('district');

    $dis_assigned = DB::table('himmatcards')
    ->select('bdistricts.id', 'bdistricts.name', DB::raw('count(himmatcards.id) as assigned_district'))
    ->leftJoin('bdistricts', 'bdistricts.id', '=', 'himmatcards.district')
    ->whereNotNull('himmatcards.assigned_to')
    ->whereNull('himmatcards.soft_del')
    ->groupBy('bdistricts.id', 'bdistricts.name')

    ->get();
    $districts = [];

    foreach ($query1 as $district) {
      $dis_ass = 0;
      foreach ($dis_assigned as $d) {
        if ($d->id == $district->district) {
          $dis_ass = $d->assigned_district;
        }
      }
      $districts[$district->district] = [
        'dis_id'                => $district->district,
        'dis_name'              => $district->District_Name,
        'dis_total'           => $district->Total,
        'dis_verified'        => $district->Verified,
        'dis_not_verified'    => $district->Not_Verified,
        'dis_not_found'       => $district->Not_Found,
        'dis_in_progress'     => $district->In_Progress,
        'dis_died'            => $district->Died,
        'dis_ass'             => $dis_ass,
        'onedayback'          => $district->onedayback,
        'twodayback'          => $district->twodayback,
        'threedayback'        => $district->threedayback,
        'fourdayback'         => $district->fourdayback,
        'fivedayback'         => $district->fivedayback,
        'today'               => $district->today,
        'tehsils'             => []
      ];
    }
    foreach ($query2 as $teh) {
      if (isset($districts[$teh->district])) {
        $districts[$teh->district]['tehsils'][] = [
          'teh_name'           => $teh->Tehsil_Name,
          'teh_total'          => $teh->Total,
          'teh_verified'       => $teh->Verified,
          'teh_not_verified'   => $teh->Not_Verified,
          'teh_not_found'      => $teh->Not_Found,
          'teh_in_progress'    => $teh->In_Progress,
          'teh_died'           => $teh->Died,
          'onedayback'         => $teh->onedayback,
          'twodayback'         => $teh->twodayback,
          'threedayback'       => $teh->threedayback,
          'fourdayback'        => $teh->fourdayback,
          'fivedayback'        => $teh->fivedayback,
          'today'              => $teh->today,
        ];
      }
    }

    if ($request->ajax()) {
      return response()->json(array_values($districts));
    }

    $districtsJson = json_encode(array_values($districts));

    return view('Director.districtverificationsort', compact('districtsJson'));
  }

    public function pwdsWithoutPMTScore()
    {
      $pwds = DB::table('pwdpinfos')
        ->join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->join('bdistricts', 'bdistricts.id', '=', 'assessmentreports.adistrict')
        ->select(
            'bdistricts.name as district',
            'pwdpinfos.firstname',
            'pwdpinfos.lastname',
            'pwdpinfos.father_spouse_name',
            'pwdpinfos.cnic',
            'pwdpinfos.gender',
            'pwdpinfos.phone'
        )
        ->where('pwdpinfos.pmtscore', 'like', 'Cnic does not exits')
        ->whereNotNull('assessmentreports.regn')
        ->where('assessmentreports.regdep', 'like', 'D%')
        ->where('assessmentreports.fittowork', 'like', 'N%')
        ->orderBy('bdistricts.name')

        ->get();

      $count = $pwds->count();

      return view('Director.pwdsWithoutPMT', [
        'pwds' => $pwds,
        'count' => $count
      ]);
    }

  public function pwdsBvsStatus()
  {
    $status = DB::table('hc_accounts')
    ->join('bdistricts', 'hc_accounts.district', '=', 'bdistricts.id')
    ->select(
      'bdistricts.id as district_id',
      'bdistricts.name as district_name',
      DB::raw('COUNT(CASE WHEN hc_accounts.bvs_status = 4 AND hc_accounts.bvs = "yes" THEN 1 END) as Successful'),
      DB::raw('COUNT(CASE WHEN (hc_accounts.bvs = "no" AND hc_accounts.bvs_status = 4) OR (hc_accounts.bvs_status != 4 AND hc_accounts.bvs_status != 2) THEN 1 END) as Issues'),
      DB::raw('COUNT(CASE WHEN hc_accounts.bvs_status = 2 THEN 1 END) as Absent'),
      DB::raw('COUNT(CASE WHEN hc_accounts.bvs_status IS NOT NULL THEN 1 END) as Total')
    )
      ->groupBy('bdistricts.name')

      ->get();

    $totalOverall = $status->sum('Total');

    return view('Director.bvsStatus', compact('status', 'totalOverall'));
  }

  public function showPwdsByStatus($district_id, $type)
  {

    $district = DB::table('bdistricts')
    ->where('id', $district_id)
    ->value('name');

    $query = DB::table('hc_accounts')
    ->join('pwdpinfos', 'hc_accounts.pwdpinfos_id', '=', 'pwdpinfos.id')
    ->select(
      DB::raw('CONCAT(pwdpinfos.firstname, " ", pwdpinfos.lastname) as full_name'),
      'pwdpinfos.father_spouse_name',
      'pwdpinfos.cnic',
      'pwdpinfos.phone',
      'hc_accounts.remarks'
    )
      ->where('hc_accounts.district', $district_id);

    switch ($type) {
      case 'successful':
        $query->where('hc_accounts.bvs_status', 4)->where('hc_accounts.bvs', 'Yes');
        break;
      case 'issues':
        $query->where(function ($q) {
          $q->where('hc_accounts.bvs', 'No')
            ->where('hc_accounts.bvs_status', 4)
            ->orWhere(function($q2) {
                $q2->where('hc_accounts.bvs_status', '!=', 4)
                   ->where('hc_accounts.bvs_status', '!=', 2);
            });
      });
        break;
      case 'absent':
        $query->where('hc_accounts.bvs_status', 2);
        break;
      case 'total':
        $query->whereNotNull('hc_accounts.bvs_status');
        break;
    }
    $pwds = $query->get();

    return view('Director.biometricPwdsList', compact('pwds', 'type', 'district'));
  }

  public function validatePhoneNumber($phoneNumber, &$remarks, $type)
  {
    // Check length
    if (strlen($phoneNumber) != 11) {
      $remarks .= ucfirst($type) . " phone number is not valid (incorrect length), ";
      return;
    }

    // Define restricted patterns
    $restrictedPatterns = '0123456|1234567|2345678|3456789|4567890|5678901|6789012|7890123|8901234|9012345|0987654|9876543|8765432|7654321|6543210';

    // Check for invalid patterns
    if (preg_match('/(\d)\\1{9,}/', $phoneNumber) || preg_match("/$restrictedPatterns/", $phoneNumber)) {
      $remarks .= ucfirst($type) . " phone number is not correct (not in use), ";
    }
  }

  public function districtwiseHcdataIssues()
  {
    $validation_conditions = "
        LENGTH(hc_accounts.cnic) != 13
        OR LENGTH(pwdpinfos.phone) != 11
        OR (hc_accounts.beneficiary_status = 'guardian' AND LENGTH(guardians.phoneno) != 11)
        OR LENGTH(hc_accounts.phone) != 11
        OR hc_accounts.phone REGEXP '(\d)\\1{9,}'
        OR hc_accounts.phone REGEXP '0123456|1234567|2345678|3456789|4567890|5678901|6789012|7890123|8901234|9012345|0987654|9876543|8765432|7654321|6543210'
        OR hc_accounts.name NOT REGEXP '^[a-zA-Z ]+$'
        OR hc_accounts.father_spouse_name NOT REGEXP '^[a-zA-Z ]+$'
        OR hc_accounts.address NOT REGEXP '^[a-zA-Z0-9 ,\/.-]+$'
        OR hc_accounts.dob > NOW()
        OR STR_TO_DATE(hc_accounts.cnic_issuedate, '%d-%m-%Y') > NOW()
        OR pwdpinfos.phone IS NULL
        OR pwdpinfos.phone REGEXP '(\d)\\1{9,}'
        OR pwdpinfos.phone REGEXP '0123456|1234567|2345678|3456789|4567890|5678901|6789012|7890123|8901234|9012345|0987654|9876543|8765432|7654321|6543210'
        OR (hc_accounts.dob <= NOW() AND TIMESTAMPDIFF(YEAR, hc_accounts.dob, CURRENT_DATE) < 18)
        OR hcbop_responses.responseCode != 200
    ";

    $results = DB::select("
        SELECT
            bdistricts.name AS district,
            bdistricts.id AS district_id,

            SUM(
                CASE
                    WHEN hc_updates.updated_at > '2024-12-10' THEN 1
                    ELSE 0
                END
            ) AS approved,

            SUM(
                CASE
                    WHEN ( $validation_conditions ) THEN 1
                    ELSE 0
                END
            ) AS pending,

            SUM(
                CASE
                    WHEN hc_updates.updated_at > '2024-12-10' THEN 1
                    ELSE 0
                END
            )
            +
            SUM(
                CASE
                    WHEN ( $validation_conditions ) THEN 1
                    ELSE 0
                END
            ) AS total

        FROM
            pwd.hc_accounts
        LEFT JOIN
            guardians ON guardians.pwdpinfos_id = hc_accounts.pwdpinfos_id
        LEFT JOIN
            pwdpinfos ON pwdpinfos.id = hc_accounts.pwdpinfos_id
        LEFT JOIN
            hc_verifier ON hc_verifier.pwdpinfos_id = hc_accounts.pwdpinfos_id
        LEFT JOIN
            hcbop_responses ON hcbop_responses.pwdpinfos_id = hc_accounts.pwdpinfos_id
        LEFT JOIN
            himmatcards ON himmatcards.pwdpinfos_id = hc_accounts.pwdpinfos_id
        LEFT JOIN
            hc_updates ON hc_updates.pwdpinfos_id = hc_accounts.pwdpinfos_id
        LEFT JOIN
            bdistricts ON bdistricts.id = hc_verifier.district
        WHERE
            hc_verifier.verification_status LIKE 'v%'
        GROUP BY
            bdistricts.name, bdistricts.id
        ORDER BY
            bdistricts.name
    ");


    return view('Director.districtwiseHcdataIssues', compact('results'));
  }

  public function pendingDataIssues($district_id)
  {
    $district = DB::table('bdistricts')->where('id', $district_id)->value('name');
    $beneficiaries = DB::select("
        SELECT
            hc_accounts.pwdpinfos_id,
            hc_accounts.account_no,
            hc_accounts.cnic,
            pwdpinfos.phone AS self_phone,
            guardians.phoneno AS guardian_phone,
            hc_accounts.name,
            hc_accounts.father_spouse_name,
            hc_accounts.dob,
            hc_accounts.address,
            hc_accounts.cnic_issuedate,
            hc_accounts.beneficiary_status,
            hc_accounts.beneficiary_status AS remarks
        FROM hc_accounts
        LEFT JOIN guardians ON guardians.pwdpinfos_id = hc_accounts.pwdpinfos_id
        LEFT JOIN pwdpinfos ON pwdpinfos.id = hc_accounts.pwdpinfos_id
        LEFT JOIN hc_verifier ON hc_verifier.pwdpinfos_id = hc_accounts.pwdpinfos_id
        LEFT JOIN hcbop_responses ON hcbop_responses.pwdpinfos_id = hc_accounts.pwdpinfos_id
        LEFT JOIN himmatcards ON himmatcards.pwdpinfos_id = hc_accounts.pwdpinfos_id
        LEFT JOIN bdistricts ON bdistricts.id = hc_verifier.district
        WHERE
            (
                (
                    LENGTH(hc_accounts.cnic) != 13
                    OR LENGTH(pwdpinfos.phone) != 11
                    OR (hc_accounts.beneficiary_status = 'guardian' AND LENGTH(guardians.phoneno) != 11)
                    OR LENGTH(hc_accounts.phone) != 11
                    OR hc_accounts.phone REGEXP '(\d)\\1{9,}'
                    OR hc_accounts.phone REGEXP '0123456|1234567|2345678|3456789|4567890|5678901|6789012|7890123|8901234|9012345|0987654|9876543|8765432|7654321|6543210'
                    OR hc_accounts.name NOT REGEXP '^[a-zA-Z ]+$'
                    OR hc_accounts.father_spouse_name NOT REGEXP '^[a-zA-Z ]+$'
                    OR hc_accounts.address NOT REGEXP '^[a-zA-Z0-9 ,\/.-]+$'
                    OR hc_accounts.dob > NOW()
                    OR STR_TO_DATE(hc_accounts.cnic_issuedate, '%d-%m-%Y') > NOW()
                    OR pwdpinfos.phone IS NULL
                    OR pwdpinfos.phone REGEXP '(\d)\\1{9,}'
                    OR pwdpinfos.phone REGEXP '0123456|1234567|2345678|3456789|4567890|5678901|6789012|7890123|8901234|9012345|0987654|9876543|8765432|7654321|6543210'
                    OR (hc_accounts.dob <= NOW() AND TIMESTAMPDIFF(YEAR, hc_accounts.dob, CURRENT_DATE) < 18)
                )
                OR hcbop_responses.responseCode != 200
            )
            AND hc_accounts.district = ?
    ", [$district_id]);


    foreach ($beneficiaries as $object) {
      $object->remarks = '';
      $now = Carbon::now();

      // Validate and sanitize DOB
      try {
        $dob = Carbon::parse($object->dob);
      } catch (\Exception $e) {
        $dob = null;
        $object->remarks .= 'Invalid date of birth format, ';
      }

      // Validate and sanitize CNIC issue date
      try {
        $cnicIssuedDate = Carbon::createFromFormat('d-m-Y', trim($object->cnic_issuedate));
      } catch (\Exception $e) {
        $cnicIssuedDate = null;
        $object->remarks .= 'Invalid CNIC issue date format, ';
      }

      // CNIC validation
      if (strlen($object->cnic) != 13) {
        $object->remarks .= 'CNIC is not valid, ';
      }

      // Phone number validation
      if ($object->beneficiary_status == 'self') {
        $this->validatePhoneNumber($object->self_phone, $object->remarks, 'PWD');
      }

      if ($object->beneficiary_status == 'guardian') {
        $this->validatePhoneNumber($object->guardian_phone, $object->remarks, 'Guardian');
      }

      // Name validation
      if (!preg_match('/^[a-zA-Z\s]+$/', $object->name)) {
        $object->remarks .= 'Account holder name is invalid, ';
      }

      // Father/spouse name validation
      if (!preg_match('/^[a-zA-Z\s]+$/', $object->father_spouse_name)) {
        $object->remarks .= 'Account holder father or spouse name is invalid, ';
      }

      // Address validation
      if (!preg_match('/^[a-zA-Z0-9\s,\/\.\-\(\)&#]+$/', $object->address)) {
        $object->remarks .= 'Address is incorrect, ';
      }

      // DOB checks
      if ($dob && $dob->gt($now)) {
        $object->remarks .= 'Account holder has invalid date of birth, ';
      }
      if ($dob && $dob->lte($now) && $dob->diffInYears($now) < 18) {
        $object->remarks .= 'Account holder is below 18 years of age, ';
      }

      // CNIC issue date checks
      if ($cnicIssuedDate && $cnicIssuedDate->gt($now)) {
        $object->remarks .= 'Account holder has incorrect CNIC issue date, ';
      }

      // Phone number null check
      if ($object->beneficiary_status == 'self' && is_null($object->self_phone)) {
        $object->remarks .= 'PWD phone number is not entered, ';
      }

      // Remove trailing comma
      if (!empty($object->remarks)) {
        $object->remarks = rtrim($object->remarks, ', ');
      }
    }

    $filteredBeneficiaries = collect($beneficiaries)->filter(function ($object) {
      return !empty($object->remarks) && !is_null($object->remarks);
    })->values();

    $total = count($filteredBeneficiaries);

    return view('Director.dataIssues', compact('filteredBeneficiaries', 'total', 'district'));
  }

  public function hcDDNotApproved()
  {
    $results = DB::select("
        SELECT
            bdistricts.name AS district,
            bdistricts.id AS district_id,
            COUNT(himmatcards.verified) AS total,
            SUM(CASE WHEN himmatcards.verified = 'approved' THEN 1 ELSE 0 END) AS approved,
            SUM(CASE WHEN himmatcards.verified IS NULL THEN 1 ELSE 0 END) AS pending
         FROM
            pwd.hc_verifier
        LEFT JOIN
            pwdpinfos ON pwdpinfos.id = hc_verifier.pwdpinfos_id
        LEFT JOIN
            himmatcards ON himmatcards.pwdpinfos_id = hc_verifier.pwdpinfos_id
        LEFT JOIN
            hc_accounts ON hc_accounts.pwdpinfos_id = hc_verifier.pwdpinfos_id
        LEFT JOIN
            bdistricts ON bdistricts.id = hc_verifier.district
        WHERE
            hc_verifier.verification_status LIKE 'v%'
            AND hc_accounts.batch_no != 'Batch-1'
        GROUP BY
            bdistricts.name
        ORDER BY
            bdistricts.name
    ");

    $total = count($results);

    return view('Director.hcDDNotApproved', ['results' => $results, 'total' => $total]);
  }

  public function hcDDNotApprovedPending(Request $request)
  {
    $districtId = $request->input('district_id');
    $district = DB::table('bdistricts')->where('id', $districtId)->value('name');

    $results = DB::table('himmatcards')
    ->join('pwdpinfos', 'himmatcards.pwdpinfos_id', '=', 'pwdpinfos.id')
    ->join('hc_verifier', 'pwdpinfos.id', '=', 'hc_verifier.pwdpinfos_id')
    ->join('hc_accounts', 'pwdpinfos.id', '=', 'hc_accounts.pwdpinfos_id')
    ->join('bdistricts', 'pwdpinfos.district', '=', 'bdistricts.id')
    ->join('btehsils', 'pwdpinfos.tehsil', '=', 'btehsils.id')
    ->select(
      DB::raw("CONCAT(pwdpinfos.firstname, ' ', pwdpinfos.lastname) AS name"),
      'pwdpinfos.cnic',
      'pwdpinfos.phone',
      'bdistricts.name as district',
      'btehsils.name as tehsil',
      'hc_verifier.verification_status'
    )
      ->where('himmatcards.verified', null)
      ->where('hc_verifier.verification_status', 'LIKE', 'v%')
      ->where('hc_accounts.batch_no', '!=', 'Batch-1')
      ->when($districtId, function ($query, $districtId) {
        return $query->where('hc_verifier.district', $districtId);
      })
      ->orderByRaw("CONCAT(pwdpinfos.firstname, ' ', pwdpinfos.lastname)")
      ->get();
      // dd($results);

    $total = count($results);

    return view('Director.hcDDNotApprovedPending', ['results' => $results, 'total' => $total, 'district' => $district ]);
  }

 private function getQuotaStats()
{
    $stats = [
        'totalDepartments' => DB::table('pwddepartments')->count(),
        'departmentsWithEntry' => DB::table('jobquotas')
            ->distinct('department_id')
            ->count('department_id'),
        'totalAttachedDepts' => DB::table('pwdsubdepartments')->count(),
        'attachedDeptsWithEntry' => DB::table('jobquotas')
            ->whereNotNull('subdepartment_id')
            ->distinct('subdepartment_id')
            ->count('subdepartment_id'),

        'totalJobPosts' => JobpostName::count(),
        'totalDesignations' => Pwddesignation::count(),
        'totalSeats' => Jobquota::sum('postrecruitment'),
        'totalVacant' => Jobquota::sum('postvacant'),
        'totalFilled' => Jobquota::sum('postfilled'),
    ];

    return $stats;
}
}
