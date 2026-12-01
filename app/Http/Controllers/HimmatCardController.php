<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HimmatCard;
use App\Models\HimmatVerifications;
use App\Models\Pwdpinfo;
use App\Models\Pwdpfile;
use App\Models\Updateddetail;
use App\Models\User;
use App\Exports\IssuesPwdExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Cache;

use DB, Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use App\Services\BispPmtService;

class HimmatCardController extends Controller
{

    public function assignverifier()
    {
        $district = auth()->user()->district;
        // dd($district);
        $data = DB::select("SELECT pwdpinfos.ppaddress,pwdpinfos.id,pwdpinfos.phone,himmatcards.id as hid,pwdpinfos.gender,paddress,aboard,adistrict,firstname,lastname,cnic,mboards.name,regnum,btehsils.name as tname,himmatcards.pmt_score as pmtscore,
        (CASE
        WHEN himmatcards.error_check = '0Update' THEN 1
        WHEN himmatcards.error_check = '1DCNIC' THEN 2
        WHEN himmatcards.error_check = '2DP' THEN 3
        WHEN himmatcards.error_check = '3DPhone' THEN 4
        ELSE 5
    END) as priority  from himmatcards left join pwdpinfos on himmatcards.pwdpinfos_id = pwdpinfos.id left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id left join mboards on mboards.id = assessmentreports.aboard left join btehsils on btehsils.id = pwdpinfos.tehsil
    where himmatcards.assigned_to is  null
    and soft_del IS NULL
    and himmatcards.district = '$district'
    ORDER BY priority ASC,phone DESC, pwdpinfos.pmtscore ASC");

        // dd($data);
        $verifiers = DB::table('users')
            ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
            ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
            ->where('roles.name', 'verifier')
            ->where('users.district', auth()->user()->district)
            ->select('users.*')
            ->get();
        // dd($verifiers);
        return view('Himmatcard.DD.assignverifiers', compact('data', 'verifiers'));
    }
    public function reassignverifier()
    {
        $district = auth()->user()->district;
        $data = DB::select("SELECT pwdpinfos.id,himmatcards.id as hid,pwdpinfos.phone,paddress,pwdpinfos.gender,aboard,adistrict,firstname,lastname,pwdpinfos.cnic,mboards.name,regnum,users.name as verifier,assign_date from himmatcards left join pwdpinfos on himmatcards.pwdpinfos_id = pwdpinfos.id  left join assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id left join mboards on mboards.id = assessmentreports.aboard left join users on users.id = himmatcards.assigned_to left join hc_verifier on hc_verifier.himmat_id = himmatcards.id   where himmatcards.assigned_to is not null and hc_verifier.verification_status is null   and himmatcards.district = '$district'  ");

        // dd($data);
        $verifiers = DB::table('users')
            ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
            ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
            ->where('roles.name', 'verifier')
            ->where('users.district', auth()->user()->district)
            ->select('users.*')
            ->get();
        return view('Himmatcard.DD.reassignverifiers', compact('data', 'verifiers'));
    }
    public function verifier_assigned(Request $req)
    {
        $req->validate([
            'selectVerifier' => 'required',
            'selectedUsers' => 'required',
        ]);
        // dd($req->all());

        $applicants = json_decode($req->selectedUsers);
        $currentDate = Carbon::now();
        $date =  $currentDate->toDateString();
        foreach ($applicants as $user) {
            DB::table('himmatcards')
                ->where('id', $user)
                ->update([
                    'assigned_to' => $req->selectVerifier,
                    'assign_date' => $date,
                    'updated_at' => Carbon::now(), // Sets updated_at to the current timestamp
                ]);
            // HimmatCard::where('id', $user)->update([
            //     'assigned_to' => $req->selectVerifier,
            //     'assign_date' => $date,
            // ]);
        }
        return redirect()->back()->with("message", "Applications Assigned Successfuly");
    }

    public function verifier_reassigned(Request $req)
    {
        $req->validate([
            'selectVerifier' => 'required',
            'selectedUsers' => 'required',
        ]);
        // dd($req->all());
        $applicants = json_decode($req->selectedUsers);
        $currentDate = Carbon::now();
        $date =  $currentDate->toDateString();
        foreach ($applicants as $user) {

            HimmatCard::where('id', $user)->update([
                'assigned_to' => $req->selectVerifier,
                'assign_date' => $date,
            ]);
        }
        return redirect()->back()->with("message", "Applications Re-Assigned Successfuly");
    }
    public function himmatcardstats()
    {

        return view("Himmatcard.DD.himmatcardstats");
    }
    public function verifier_stats($district, $board = 0)
    {

        if ($board == 0) {
            $data = DB::Select("SELECT count(Distinct case when verification_status = 'Verified' then hc_verifier.id end) as verified,count(Distinct case when verification_status = 'Not Verified' then hc_verifier.id end) as notverified,count(Distinct case when verification_status = 'Not Found' then hc_verifier.id end) as notfound,count(Distinct case when verification_status = 'In Progress' then hc_verifier.id end) as inprogress,count(Distinct case when verification_status = 'Died' then hc_verifier.id end) as died,hc_verifier.verified_date as date from hc_verifier  left join himmatcards on himmatcards.id = hc_verifier.himmat_id  where hc_verifier.district = '$district' group by date order by date desc");

            $count = DB::Select("SELECT count(Distinct case when verification_status = 'Verified' then hc_verifier.id end) as verified,count(Distinct case when verification_status = 'Not Verified' then hc_verifier.id end) as notverified,count(Distinct case when verification_status = 'Not Found' then hc_verifier.id end) as notfound,count(Distinct case when verification_status = 'In Progress' then hc_verifier.id end) as inprogress,count(Distinct case when verification_status = 'Died' then hc_verifier.id end) as died from hc_verifier  left join himmatcards on himmatcards.id = hc_verifier.himmat_id  where hc_verifier.district = '$district' ");
        } else {
            $boards = DB::table('mboards')->where('name', $board)->first();
            $data = DB::Select("SELECT count(Distinct case when verification_status = 'Verified' then hc_verifier.id end) as verified,count(Distinct case when verification_status = 'Not Verified' then hc_verifier.id end) as notverified,count(Distinct case when verification_status = 'Not Found' then hc_verifier.id end) as notfound,count(Distinct case when verification_status = 'In Progress' then hc_verifier.id end) as inprogress,count(Distinct case when verification_status = 'Died' then hc_verifier.id end) as died,hc_verifier.verified_date as date from hc_verifier  left join himmatcards on himmatcards.id = hc_verifier.himmat_id where hc_verifier.district = '$district' and hc_verifier.board = '$boards->id'  group by date order by date desc");

            $count = DB::Select("SELECT count(Distinct case when verification_status = 'Verified' then hc_verifier.id end) as verified,count(Distinct case when verification_status = 'Not Verified' then hc_verifier.id end) as notverified,count(Distinct case when verification_status = 'Not Found' then hc_verifier.id end) as notfound,count(Distinct case when verification_status = 'In Progress' then hc_verifier.id end) as inprogress,count(Distinct case when verification_status = 'Died' then hc_verifier.id end) as died from hc_verifier  left join himmatcards on himmatcards.id = hc_verifier.himmat_id where hc_verifier.district = '$district' and hc_verifier.board = '$boards->id'");
            // dd($data);
            $board = $boards->id;
        }

        return view("Himmatcard.DD.veriferstats", compact('data', 'district', 'board', 'count'));
    }

    public function himmatcard_verified($district, $type, $board = 0)
    {
        $status = [
            1 => 'Verified',
            2 => 'Not Verified',
            3 => 'Not Found',
            4 => 'In Progress',
            5 => 'Died',
        ];
        if ($board == 0) {
            $data = DB::Select("SELECT
                        pwdpinfos.id,
                        himmatcards.id AS hid,
                        pwdpinfos.firstname,
                        hc_verifier.verified_date,
                        pwdpinfos.lastname,
                        mboards.name,
                        users.name AS uname,
                        hc_verifier.verification_status,
                        status_remarks,
                        himmat_id,
                        pwdpinfos.cnic,
                        hc_protheses.name AS assistive_device
                    FROM
                        hc_verifier
                    LEFT JOIN
                        pwdpinfos ON pwdpinfos.id = hc_verifier.pwdpinfos_id
                    LEFT JOIN
                        himmatcards ON himmatcards.id = hc_verifier.himmat_id
                    LEFT JOIN
                        users ON users.id = himmatcards.assigned_to
                    LEFT JOIN
                        hc_protheses ON hc_protheses.id = hc_verifier.assistive_device
                    LEFT JOIN
                        mboards ON mboards.id = hc_verifier.board
                    -- Check existence in biometric and accounts
                     JOIN
                        biometrics ON biometrics.pwdpinfos_id = pwdpinfos.id
                     JOIN
                        hc_accounts ON hc_accounts.pwdpinfos_id = pwdpinfos.id
                    -- Conditional check for guardian or self
                    LEFT JOIN
                        guardians ON guardians.pwdpinfos_id = pwdpinfos.id
                    WHERE
                        hc_verifier.district = '$district'
                        AND verification_status = '$status[$type]'
                        AND himmatcards.verified IS NULL

                    ORDER BY
                        STR_TO_DATE(hc_verifier.verified_date, '%Y-%c-%e') DESC;");

            $query = "SELECT
                        pwdpinfos.id,
                        himmatcards.id AS hid,
                        pwdpinfos.firstname,
                        hc_verifier.verified_date,
                        pwdpinfos.lastname,
                        mboards.name,
                        users.name AS uname,
                        hc_verifier.verification_status,
                        status_remarks,
                        himmat_id,
                        pwdpinfos.cnic,
                        hc_protheses.name AS assistive_device
                        FROM
                        hc_verifier
                        LEFT JOIN
                        pwdpinfos ON pwdpinfos.id = hc_verifier.pwdpinfos_id
                        LEFT JOIN
                        himmatcards ON himmatcards.id = hc_verifier.himmat_id
                        LEFT JOIN
                        users ON users.id = himmatcards.assigned_to
                        LEFT JOIN
                        hc_protheses ON hc_protheses.id = hc_verifier.assistive_device
                        LEFT JOIN
                        mboards ON mboards.id = hc_verifier.board
                        LEFT JOIN
                        biometrics ON biometrics.pwdpinfos_id = pwdpinfos.id
                        LEFT JOIN
                        hc_accounts ON hc_accounts.pwdpinfos_id = pwdpinfos.id
                        LEFT JOIN
                        guardians ON guardians.pwdpinfos_id = pwdpinfos.id
                        WHERE
                        hc_verifier.district = :district
                        AND verification_status = :status
                        AND himmatcards.verified IS NULL";

            if ($type != '3' && $type != '5') {

                $query .= " AND (
                                        (hc_verifier.beneficiary_info = 'guardian' AND guardians.id IS NOT NULL)
                                        OR (hc_verifier.beneficiary_info = 'self' AND guardians.id IS NULL)
                                    )
                                    AND (biometrics.id IS NULL OR hc_accounts.id IS NULL)";
            }

            $query .= " ORDER BY
                                    STR_TO_DATE(hc_verifier.verified_date, '%Y-%c-%e') DESC";
            $data1 = DB::select($query, [
                'district' => $district,
                'status' => $status[$type],
            ]);
        } else {

            $data = DB::Select("SELECT
                        pwdpinfos.id,
                        himmatcards.id AS hid,
                        pwdpinfos.firstname,
                        hc_verifier.verified_date,
                        pwdpinfos.lastname,
                        mboards.name,
                        users.name AS uname,
                        hc_verifier.verification_status,
                        status_remarks,
                        himmat_id,
                        pwdpinfos.cnic,
                        hc_protheses.name AS assistive_device
                    FROM
                        hc_verifier
                    LEFT JOIN
                        pwdpinfos ON pwdpinfos.id = hc_verifier.pwdpinfos_id
                    LEFT JOIN
                        himmatcards ON himmatcards.id = hc_verifier.himmat_id
                    LEFT JOIN
                        users ON users.id = himmatcards.assigned_to
                    LEFT JOIN
                        hc_protheses ON hc_protheses.id = hc_verifier.assistive_device
                    LEFT JOIN
                        mboards ON mboards.id = hc_verifier.board
                    -- Check existence in biometric and accounts
                     JOIN
                        biometrics ON biometrics.pwdpinfos_id = pwdpinfos.id
                     JOIN
                        hc_accounts ON hc_accounts.pwdpinfos_id = pwdpinfos.id
                    -- Conditional check for guardian or self
                    LEFT JOIN
                        guardians ON guardians.pwdpinfos_id = pwdpinfos.id
                    WHERE
                        hc_verifier.district = '$district'
                        AND verification_status = '$status[$type]'
                        AND hc_verifier.board = '$board'
                        AND himmatcards.verified IS NULL
                        -- Condition for guardian or self
                        AND (
                            (hc_verifier.beneficiary_info = 'guardian' AND guardians.id IS NOT NULL)
                            OR (hc_verifier.beneficiary_info = 'self' AND guardians.id IS NULL)
                        )
                    ORDER BY
                        STR_TO_DATE(hc_verifier.verified_date, '%Y-%c-%e') DESC;') desc ");
        }
        // dd($data);

        if ($type == 4) {

            return view("Himmatcard.DD.himmatcardinprogress", compact('data', 'type', 'status', 'data1'));
        }
        return view("Himmatcard.DD.himmatcardverified", compact('data', 'type', 'status', 'data1'));
    }
    public function himmatcard_verified_datewise($district, $type, $date, $board = 0)
    {
        $status = [
            1 => 'Verified',
            2 => 'Not Verified',
            3 => 'Not Found',
            4 => 'In Progress',
            5 => 'Died',
        ];
        if ($board == 0) {
            $data = DB::Select("SELECT
                        pwdpinfos.id,
                        himmatcards.id AS hid,
                        pwdpinfos.firstname,
                        hc_verifier.verified_date,
                        pwdpinfos.lastname,
                        mboards.name,
                        users.name AS uname,
                        hc_verifier.verification_status,
                        status_remarks,
                        himmat_id,
                        pwdpinfos.cnic,
                        hc_protheses.name AS assistive_device
                    FROM
                        hc_verifier
                    LEFT JOIN
                        pwdpinfos ON pwdpinfos.id = hc_verifier.pwdpinfos_id
                    LEFT JOIN
                        himmatcards ON himmatcards.id = hc_verifier.himmat_id
                    LEFT JOIN
                        users ON users.id = himmatcards.assigned_to
                    LEFT JOIN
                        hc_protheses ON hc_protheses.id = hc_verifier.assistive_device
                    LEFT JOIN
                        mboards ON mboards.id = hc_verifier.board
                    -- Check existence in biometric and accounts
                     JOIN
                        biometrics ON biometrics.pwdpinfos_id = pwdpinfos.id
                     JOIN
                        hc_accounts ON hc_accounts.pwdpinfos_id = pwdpinfos.id
                    -- Conditional check for guardian or self
                    LEFT JOIN
                        guardians ON guardians.pwdpinfos_id = pwdpinfos.id
                    WHERE
                        hc_verifier.district = '$district'
                        AND verification_status = '$status[$type]'
                        AND hc_verifier.verified_date = '$date'
                        AND himmatcards.verified IS NULL
                        -- Condition for guardian or self
                        AND (
                            (hc_verifier.beneficiary_info = 'guardian' AND guardians.id IS NOT NULL)
                            OR (hc_verifier.beneficiary_info = 'self' AND guardians.id IS NULL)
                        )
                    ORDER BY
                        STR_TO_DATE(hc_verifier.verified_date, '%Y-%c-%e') DESC;");


            $query = "SELECT
                        pwdpinfos.id,
                        himmatcards.id AS hid,
                        pwdpinfos.firstname,
                        hc_verifier.verified_date,
                        pwdpinfos.lastname,
                        mboards.name,
                        users.name AS uname,
                        hc_verifier.verification_status,
                        status_remarks,
                        himmat_id,
                        pwdpinfos.cnic,
                        hc_protheses.name AS assistive_device
                        FROM
                        hc_verifier
                        LEFT JOIN
                        pwdpinfos ON pwdpinfos.id = hc_verifier.pwdpinfos_id
                        LEFT JOIN
                        himmatcards ON himmatcards.id = hc_verifier.himmat_id
                        LEFT JOIN
                        users ON users.id = himmatcards.assigned_to
                        LEFT JOIN
                        hc_protheses ON hc_protheses.id = hc_verifier.assistive_device
                        LEFT JOIN
                        mboards ON mboards.id = hc_verifier.board
                        LEFT JOIN
                        biometrics ON biometrics.pwdpinfos_id = pwdpinfos.id
                        LEFT JOIN
                        hc_accounts ON hc_accounts.pwdpinfos_id = pwdpinfos.id
                        LEFT JOIN
                        guardians ON guardians.pwdpinfos_id = pwdpinfos.id
                        WHERE
                        hc_verifier.district = :district
                        AND verification_status = :status
                        AND hc_verifier.verified_date = :date
                        AND himmatcards.verified IS NULL";

            if ($type != '3' && $type != '5') {

                $query .= " AND (
                                        (hc_verifier.beneficiary_info = 'guardian' AND guardians.id IS NOT NULL)
                                        OR (hc_verifier.beneficiary_info = 'self' AND guardians.id IS NULL)
                                    )
                                    AND (biometrics.id IS NULL OR hc_accounts.id IS NULL)";
            }


            $query .= " ORDER BY
                                    STR_TO_DATE(hc_verifier.verified_date, '%Y-%c-%e') DESC";
            $data1 = DB::select($query, [
                'district' => $district,
                'status' => $status[$type],
                'date' => $date,
            ]);
        } else {

            $data = DB::Select("SELECT
                        pwdpinfos.id,
                        himmatcards.id AS hid,
                        pwdpinfos.firstname,
                        hc_verifier.verified_date,
                        pwdpinfos.lastname,
                        mboards.name,
                        users.name AS uname,
                        hc_verifier.verification_status,
                        status_remarks,
                        himmat_id,
                        pwdpinfos.cnic,
                        hc_protheses.name AS assistive_device
                    FROM
                        hc_verifier
                    LEFT JOIN
                        pwdpinfos ON pwdpinfos.id = hc_verifier.pwdpinfos_id
                    LEFT JOIN
                        himmatcards ON himmatcards.id = hc_verifier.himmat_id
                    LEFT JOIN
                        users ON users.id = himmatcards.assigned_to
                    LEFT JOIN
                        hc_protheses ON hc_protheses.id = hc_verifier.assistive_device
                    LEFT JOIN
                        mboards ON mboards.id = hc_verifier.board
                    -- Check existence in biometric and accounts
                     JOIN
                        biometrics ON biometrics.pwdpinfos_id = pwdpinfos.id
                     JOIN
                        hc_accounts ON hc_accounts.pwdpinfos_id = pwdpinfos.id
                    -- Conditional check for guardian or self
                    LEFT JOIN
                        guardians ON guardians.pwdpinfos_id = pwdpinfos.id
                    WHERE
                        hc_verifier.district = '$district'
                        AND verification_status = '$status[$type]'
                        AND hc_verifier.verified_date = '$date'
                        AND hc_verifier.board = '$board'
                        AND himmatcards.verified IS NULL
                        -- Condition for guardian or self
                        AND (
                            (hc_verifier.beneficiary_info = 'guardian' AND guardians.id IS NOT NULL)
                            OR (hc_verifier.beneficiary_info = 'self' AND guardians.id IS NULL)
                        )
                    ORDER BY
                        STR_TO_DATE(hc_verifier.verified_date, '%Y-%c-%e') DESC;");
        }
        // dd($data);

        if ($type == 4) {

            return view("Himmatcard.DD.himmatcardinprogress", compact('data', 'type', 'status', 'data1'));
        }
        return view("Himmatcard.DD.himmatcardverified", compact('data', 'type', 'status', 'data1'));
    }
    public function verified_detail($id)
    {
        $data = DB::select("SELECT pwdpinfos.firstname as pfname,pwdpinfos.lastname as plname,guardians.*,himmatcards.district,himmatcards.assigned_to,himmatcards.board,hc_verifier.* from hc_verifier left join himmatcards on hc_verifier.himmat_id = himmatcards.id left join pwdpinfos on pwdpinfos.id = himmatcards.pwdpinfos_id left join guardians on guardians.pwdpinfos_id = pwdpinfos.id where himmatcards.id = $id ");
        // dd($data);
        return view('Himmatcard.DD.verifieddetails', compact('data', 'id'));
    }
    public function ddapprove(Request $req, $id)
    {
        $req->validate([
            'approvalStatus' => 'required',
        ]);
        $currentDate = Carbon::now();
        $date =  $currentDate->toDateString();
        $data = HimmatCard::where('id', $id)->first();
        $data->verified = $req->approvalStatus;
        $data->verified_date = $date;
        $data->update();

        return redirect('/DD/verified-applications/' . $req->district . '/1');
    }

    /**
     * Map hcboptrans_responses error / message to simple meaning and recommended solution
     * Note: Emojis/signs (like checkmark, cross, warning) are excluded per user specification.
     */
    /**
     * Map hcbop_responses error / response message to user-friendly remark
     */
    public static function getHcbopAccountOpeningRemark($message, $format = 'all')
    {
        return \App\Models\HcbopResponse::getUserFriendlyRemark($message, $format);
    }

    /**
     * Map hc_verifier verification_status to user-friendly remark
     */
    public static function getHcVerifierRemark($status, $format = 'all')
    {
        return \App\Models\HcVerifier::getUserFriendlyRemark($status, $format);
    }

    public static function getHcbopTransMeaningAndSolution($message)
    {
        $msg = trim((string)$message);
        $msgLower = strtolower($msg);

        $makeResult = function($enM, $urM, $enS, $urS) {
            return [
                'meaning'     => $enM . ' / ' . $urM,
                'meaning_en'  => $enM,
                'meaning_ur'  => $urM,
                'solution'    => $enS . ' / ' . $urS,
                'solution_en' => $enS,
                'solution_ur' => $urS
            ];
        };

        // 1. GW-SAV-03-Transaction completed Successfully
        if (stripos($msgLower, 'gw-sav-03') !== false || stripos($msgLower, 'transaction completed success') !== false) {
            return $makeResult(
                'Transaction was completed successfully.',
                'ٹرانزیکشن کامیابی کے ساتھ مکمل ہو چکی ہے۔',
                'Funds have been successfully credited to your account.',
                'رقم آپ کے بینک اکاؤنٹ میں کامیابی کے ساتھ منتقل کر دی گئی ہے۔'
            );
        }

        // 2. ST-CIF163-Status of the customer is deceased
        if (stripos($msgLower, 'st-cif163') !== false || stripos($msgLower, 'deceased') !== false) {
            return $makeResult(
                'Bank records show that the customer is marked as deceased.',
                'بینک ریکارڈ کے مطابق صارف کا اسٹیٹس متوفی (وفات پا چکے) درج ہے۔',
                'Please visit your nearest Bank of Punjab branch or District Social Welfare Office with your original valid CNIC and NADRA verification documents to rectify customer status.',
                'طریقہ کار: بینک یا سوشل ویلفیئر ریکارڈ میں سائل کو وفات شدہ درج کیا گیا ہے۔ اس غلطی کی درستی کے لیے اصل شناختی کارڈ اور نادرا دستاویزات کے ہمراہ قریبی بینک آف پنجاب برانچ یا سوشل ویلفیئر دفتر سے رجوع کریں۔'
            );
        }

        // 3. Invalid Customer Data
        if (stripos($msgLower, 'invalid customer data') !== false || stripos($msgLower, 'customer data') !== false) {
            return $makeResult(
                'Your CNIC is expired in the NADRA record/POL is required in BOP record',
                'نادرا ریکارڈ میں آپ کا شناختی کارڈ ایکسپائر ہے / بینک ریکارڈ میں ثبوتِ حیات (POL) درکار ہے۔',
                'Please renew your CNIC from NADRA and visit your nearest Bank of Punjab branch or agent to complete biometric verification / Proof of Life (POL).',
                'طریقہ کار: نادرا سے فوری شناختی کارڈ کی تجدید کروائیں اور قریبی بینک آف پنجاب برانچ یا ایجنٹ سے بائیومیٹرک تصدیق (ثبوتِ حیات / POL) مکمل کروائیں تاکہ ادائیگیاں بحال ہو سکیں۔'
            );
        }

        // 4. ST-OTHR-001-Unhandled Exception
        if (stripos($msgLower, 'st-othr-001') !== false || stripos($msgLower, 'unhandled exception') !== false) {
            return $makeResult(
                'A system/unexpected error occurred while processing the request. Please wait for the next top-up for new transaction.',
                'درخواست پر کارروائی کے دوران سسٹم یا غیر متوقع تکنیکی خرابی پیش آئی ہے۔ برائے مہربانی نئی ٹرانزیکشن کے لیے اگلے ٹاپ اپ کا انتظار کریں۔',
                'A temporary technical system error occurred at the bank server. The transaction will be re-processed in the upcoming disbursement cycle.',
                'طریقہ کار: بینک کے سرور پر عارضی تکنیکی خرابی پیش آئی ہے۔ یہ ٹرانزیکشن آئندہ ادائیگی کے شیڈول میں دوبارہ بھیجی جائے گی۔'
            );
        }

        // 5. The provided CNIC is in negative list
        if (stripos($msgLower, 'negative list') !== false) {
            return $makeResult(
                "The CNIC is on the bank/system's negative/restricted list, so the transaction cannot proceed.",
                'شناختی کارڈ بینک یا سسٹم کی پابندی والی (منفی) فہرست میں شامل ہے، لہٰذا ٹرانزیکشن عمل میں نہیں آ سکی۔',
                'The CNIC has been flagged in the bank negative list. Please visit Bank of Punjab branch or District Social Welfare Office with your original CNIC to verify and clear the restricted list status.',
                'طریقہ کار: شناختی کارڈ پر بینک کی جانب سے پابندی ہے۔ اپنے اصل شناختی کارڈ کے ساتھ بینک آف پنجاب برانچ یا ضلعی دفتر سوشل ویلفیئر سے رجوع کریں تاکہ تصدیق کے بعد پابندی ہٹائی جا سکے۔'
            );
        }

        // 6. DIGI-001-Account Balance Limit Exceed
        if (stripos($msgLower, 'digi-001') !== false || stripos($msgLower, 'limit exceed') !== false) {
            return $makeResult(
                'The transaction would exceed the allowed account balance/transaction limit. Please debit/withdraw the previous tranche currently in your account first.',
                'رقم کی منتقلی سے اکاؤنٹ بیلنس یا ٹرانزیکشن کی مقررہ حد سے تجاوز ہو رہا ہے۔ آپ پہلے جو اکاؤنٹ میں قسط (Tranche) پڑی ہے وہ ڈیبٹ کروائیں (نکلوائیں)۔',
                'Account balance or transaction limit reached. Please visit Bank of Punjab ATM/agent or branch to debit/withdraw the previous tranche lying in your account, or enhance account limit through biometric verification.',
                'طریقہ کار: اکاؤنٹ میں رقم رکھنے یا ٹرانزیکشن کی حد پوری ہو چکی ہے۔ آپ پہلے جو اکاؤنٹ میں قسط پڑی ہے وہ قریبی بینک آف پنجاب اے ٹی ایم یا برانچ جا کر ڈیبٹ کروائیں (نکلوائیں) یا بائیومیٹرک تصدیق سے اکاؤنٹ کی حد میں اضافہ کروائیں۔'
            );
        }

        // 7. DIGI-008-Account is marked as hold
        if (stripos($msgLower, 'digi-008') !== false || stripos($msgLower, 'marked as hold') !== false || (stripos($msgLower, 'account') !== false && stripos($msgLower, 'hold') !== false)) {
            return $makeResult(
                'The bank account is currently on hold, so transactions are restricted.',
                'بینک اکاؤنٹ فی الوقت ہولڈ پر ہے، اس لیے ادائیگیوں پر عارضی پابندی ہے۔',
                'Bank account is currently on hold. Please visit your nearest Bank of Punjab branch with your original CNIC to unhold/reactivate your account through biometric verification (BVS).',
                'طریقہ کار: بینک اکاؤنٹ عارضی طور پر ہولڈ پر ہے۔ اصل شناختی کارڈ کے ہمراہ قریبی بینک آف پنجاب برانچ جا کر بائیومیٹرک تصدیق (BVS) کے ذریعے اکاؤنٹ بحال کروائیں۔'
            );
        }

        // 8. Agent data not found
        if (stripos($msgLower, 'agent data') !== false) {
            return $makeResult(
                'The system could not find the required agent information/record associated with the request. Please wait for the next top-up for new transaction.',
                'سسٹم کو درخواست سے متعلق مطلوبہ ایجنٹ کا ریکارڈ یا معلومات نہیں مل سکیں۔ برائے مہربانی نئی ٹرانزیکشن کے لیے اگلے ٹاپ اپ کا انتظار کریں۔',
                'Agent information was not found during transaction routing. Please contact your District Social Welfare Office with your CNIC for record verification.',
                'طریقہ کار: بینک روٹنگ میں ایجنٹ کا ڈیٹا نہیں ملا۔ اس تکنیکی مسئلے کے حل کے لیے اپنے اصل شناختی کارڈ کے ساتھ ضلعی سوشل ویلفیئر دفتر سے رابطہ کریں۔'
            );
        }

        // AC-VAC05 Dormant account
        if (stripos($msgLower, 'dormant') !== false || stripos($msgLower, 'ac-vac05') !== false) {
            return $makeResult(
                'Your bank account is dormant / inactive due to prolonged inactivity. Please visit the nearest branch of BOP.',
                'طویل عرصے تک استعمال نہ ہونے کی وجہ سے آپ کا بینک اکاؤنٹ ڈورمنٹ (غیر فعال) ہو چکا ہے۔ برائے مہربانی قریبی بینک آف پنجاب برانچ سے رجوع کریں۔',
                'Please visit your nearest Bank of Punjab branch with your original CNIC to unblock/reactivate your account through biometric verification (BVS).',
                'طریقہ کار: اصل شناختی کارڈ کے ہمراہ قریبی بینک آف پنجاب برانچ جا کر بائیومیٹرک تصدیق (BVS) کے ذریعے اکاؤنٹ فعال کروائیں۔'
            );
        }

        $defaultMsg = !empty($msg) ? $msg : 'A transaction processing issue occurred.';
        $defaultUr = !empty($msg) ? ('بینک اعتراض: ' . $msg) : 'رقم کی منتقلی کے دوران تکنیکی رکاوٹ پیش آئی ہے۔';
        return $makeResult(
            $defaultMsg,
            $defaultUr,
            'Please visit your District Social Welfare Office or Bank of Punjab branch with your original CNIC for assistance.',
            'طریقہ کار: رہنمائی اور مسئلہ حل کروانے کے لیے اصل شناختی کارڈ کے ہمراہ ضلعی سوشل ویلفیئر دفتر یا بینک آف پنجاب برانچ سے رجوع کریں۔'
        );
    }

    public function himmatcardverification(Request $request)
    {
        if ($request->cnic != null) {
            $cnic = preg_replace('/[^0-9]/', '', (string)$request->cnic);
            if (empty($cnic)) {
                return redirect()->back()->with('error', 'Please enter a valid CNIC number. / براہ کرم درست شناختی کارڈ نمبر درج کریں۔');
            }

            // ============================================================
            // STEP 1: PWD Demographics, Assessment & PMT Score Check
            // ============================================================
            $applicant = DB::table('pwdpinfos')
                ->leftJoin('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
                ->select(
                    'pwdpinfos.id',
                    'pwdpinfos.cnic',
                    'pwdpinfos.pmtscore',
                    'pwdpinfos.pmtcheck',
                    'pwdpinfos.firstname',
                    'pwdpinfos.lastname',
                    'pwdpinfos.phone',
                    'pwdpinfos.district',
                    'pwdpinfos.tehsil',
                    'assessmentreports.id as assessment_id',
                    'assessmentreports.regn',
                    'assessmentreports.regnum',
                    'assessmentreports.regdep',
                    'assessmentreports.fittowork',
                    'assessmentreports.pmtscore as assessment_pmtscore'
                )
                ->where('pwdpinfos.cnic', $cnic)
                ->first();

            // 1.1 Check if registered as PWD
            if ($applicant == null) {
                return redirect()->back()->with([
                    'error' => 'You are not registered as PWD.',
                    'desc'  => 'آپ محکمہ سوشل ویلفیئر میں بطور معذور فرد (PWD) رجسٹرڈ نہیں ہیں۔'
                ]);
            }

            $pwdid = $applicant->id;

            // Check if applicant already exists in himmatcards
            $himmatcard = DB::table('himmatcards')
                ->where('pwdpinfos_id', $pwdid)
                ->first();

            $hcAccount = DB::table('hc_accounts')->where('pwdpinfos_id', $pwdid)->first();

            // Resolve PMT score from pwdpinfos, assessmentreports, or himmatcards
            $rawPmt = null;
            if (!empty($applicant->pmtscore) && trim((string)$applicant->pmtscore) !== '') {
                $rawPmt = trim((string)$applicant->pmtscore);
            } elseif (!empty($applicant->assessment_pmtscore) && trim((string)$applicant->assessment_pmtscore) !== '') {
                $rawPmt = trim((string)$applicant->assessment_pmtscore);
            } elseif ($himmatcard && !empty($himmatcard->pmt_score) && trim((string)$himmatcard->pmt_score) !== '') {
                $rawPmt = trim((string)$himmatcard->pmt_score);
            }

            // 1.2 Check PMT Score: If PMT > 45, applicant is definitively not eligible for Himmat Card
            if (!($himmatcard && ($himmatcard->special_case == '1' || (string)$himmatcard->special_case === '1'))) {
                if ($rawPmt !== null && is_numeric($rawPmt) && (float)$rawPmt > 45) {
                    return redirect()->back()->with([
                        'error' => 'You are not eligible for Himmat Card. Your PMT score is greater than 45.',
                        'desc'  => 'پی ایم ٹی سکور 45 سے زیادہ ہونے کی وجہ سے آپ ہمت کارڈ کے اہل نہیں ہیں۔'
                    ]);
                }
            }

            // 1.3 Check Assessment / Certificate in progress
            $hasReg = (!empty($applicant->regn) && trim($applicant->regn) !== '') || (!empty($applicant->regnum) && trim($applicant->regnum) !== '');
            if ($applicant->assessment_id == null || !$hasReg) {
                return redirect()->back()->with([
                    'error' => 'You are not eligible. Your certificate is in progress. Please visit your District Social Welfare Office to get your certificate activated.',
                    'desc'  => 'آپ اہل نہیں ہیں۔ آپ کا معذوری سرٹیفکیٹ ابھی تیاری کے مراحل میں ہے۔ اپنے معذوری سرٹیفکیٹ کو لائیو / فعال کروانے کے لیے ضلعی دفتر سوشل ویلفیئر سے رجوع کریں۔'
                ]);
            }

            if (!empty($applicant->regdep) && stripos(trim((string)$applicant->regdep), 'd') !== 0) {
                return redirect()->back()->with([
                    'error' => 'You are not eligible. In your assessment, your disability status is not certified as Disabled.',
                    'desc'  => 'آپ اہل نہیں ہیں۔ آپ کے اسیسمنٹ ریکارڈ کے مطابق معذوری کی تصدیق نہیں ہوئی ہے۔'
                ]);
            }

            // 1.4 Check Fit to Work (Only 'No' is eligible for Himmat Card)
            $fitToWork = trim((string)($applicant->fittowork ?? ''));
            if ($applicant->fittowork === null || $fitToWork === '' || strcasecmp($fitToWork, 'null') === 0) {
                return redirect()->back()->with([
                    'error' => 'Your Fit to Work is not defined. Please visit your District Social Welfare Office.',
                    'desc'  => 'آپ کے معذوری سرٹیفکیٹ میں کام کرنے کی اہلیت (Fit to Work) کا اندراج نہیں ہے۔ برائے مہربانی اپنے ضلعی دفتر سوشل ویلفیئر سے رجوع کریں۔'
                ]);
            }

            if (strcasecmp($fitToWork, 'Yes') === 0) {
                return redirect()->back()->with([
                    'error' => 'Himmat Card is only for people who are Not Fit to Work.',
                    'desc'  => 'ہمت کارڈ صرف ان معذور افراد کے لیے ہے جو کام کرنے کے اہل نہیں (Not Fit to Work) ہیں۔'
                ]);
            }

            // 1.5 Check PMT Registered Status
            $pmtNotRegistered = empty($rawPmt) ||
                stripos($rawPmt, 'exits') !== false ||
                stripos($rawPmt, 'exist') !== false ||
                stripos($rawPmt, 'not') !== false;

            if ($pmtNotRegistered) {
                return redirect()->back()->with([
                    'error' => 'You are not eligible. Your PMT score is not registered. Please visit the Benazir Income Support Program (BISP) office to register your PMT score.',
                    'desc'  => 'آپ اہل نہیں ہیں۔ آپ کا پی ایم ٹی سکور رجسٹرڈ نہیں ہے۔ برائے مہربانی پی ایم ٹی سکور کے اندراج کے لیے بے نظیر انکم سپورٹ پروگرام (BISP) کے دفتر سے رجوع کریں۔'
                ]);
            }

            // ============================================================
            // STEP 2: Himmat Card Enrollment Check & Concessions Check
            // Check if applicant already exists in himmatcards table (already screened and passed concessions)
            // If NOT already enrolled in himmatcards, perform Concessions & Other Departments Check
            if (!$himmatcard) {
                $concessionCnic = DB::table('pwdconcessioncnic')
                    ->where('CNIC', $cnic)
                    ->first();

                // If departments checks are not mentioned / pending
                if ($concessionCnic == null || (
                    $concessionCnic->zakat === null &&
                    $concessionCnic->bisp === null &&
                    $concessionCnic->pespa === null &&
                    $concessionCnic->job === null
                )) {
                    return redirect()->back()->with([
                        'error' => 'Your verification is pending from other departments. Please wait.',
                        'desc'  => 'دیگر محکموں سے آپ کی تصدیق کا عمل ابھی زیرِ التواء ہے۔ برائے مہربانی انتظار فرمائیں۔'
                    ]);
                }

                $departmentBenefits = [];
                $concessionReason = null;

                if ($concessionCnic) {
                    if ($concessionCnic->bisp == 2) {
                        $departmentBenefits[] = [
                            'servicename' => 'BISP Kafaalat (بے نظیر کفالت)',
                            'department'  => 'Benazir Income Support Programme',
                            'fund'        => 'Quarterly Cash Grant',
                            'applied_date'=> '-'
                        ];
                        $concessionReason = 'You are already taking fund from Benazir Income Support Programme (BISP). Under government policy, you cannot avail facility of Himmat Card. / آپ بے نظیر انکم سپورٹ پروگرام سے پہلے سے فنڈ لے رہے ہیں اس لیے ہمت کارڈ کے اہل نہیں ہیں۔';
                    }
                    if ($concessionCnic->zakat == 1) {
                        $departmentBenefits[] = [
                            'servicename' => 'Guzara Allowance (گزارہ الاؤنس)',
                            'department'  => 'Zakat & Ushr Department',
                            'fund'        => 'Zakat Fund',
                            'applied_date'=> '-'
                        ];
                        if (empty($concessionReason)) {
                            $concessionReason = 'You are already taking fund from Zakat & Ushr Department. Under government policy, you cannot avail facility of Himmat Card. / آپ محکمہ زکوٰۃ سے پہلے سے فنڈ لے رہے ہیں اس لیے ہمت کارڈ کے اہل نہیں ہیں۔';
                        }
                    }
                    if ($concessionCnic->pespa == 1) {
                        $departmentBenefits[] = [
                            'servicename' => 'Humqadam Program (ہم قدم پروگرام)',
                            'department'  => 'Punjab Social Protection Authority (PSPA)',
                            'fund'        => 'Monthly Stipend',
                            'applied_date'=> '-'
                        ];
                        if (empty($concessionReason)) {
                            $concessionReason = 'You are already taking stipend from Punjab Social Protection Authority (PSPA / Humqadam). Under government policy, you cannot avail facility of Himmat Card. / آپ پی ایس پی اے ہم قدم سے پہلے سے وظیفہ لے رہے ہیں اس لیے ہمت کارڈ کے اہل نہیں ہیں۔';
                        }
                    }
                    if ($concessionCnic->job == 2) {
                        $departmentBenefits[] = [
                            'servicename' => 'Employment / Job (ملازمت)',
                            'department'  => 'Public / Private Sector',
                            'fund'        => 'Monthly Salary',
                            'applied_date'=> '-'
                        ];
                        if (empty($concessionReason)) {
                            $concessionReason = 'You are employed. Under government policy, you cannot avail the facility of Himmat Card. / آپ ملازمت کر رہے ہیں اس لیے حکومتی پالیسی کے مطابق آپ ہمت کارڈ کے اہل نہیں ہیں۔';
                        }
                    }
                }

                $concession = DB::table("pwdconcessions")
                    ->where(function ($q) use ($pwdid, $cnic) {
                        $q->where('pwdpinfos_id', $pwdid)
                          ->orWhere('cnic', $cnic);
                    })
                    ->whereNotIn('servicename', ['DRTC', 'Bait-ul-Maal'])
                    ->get();

                if ($concession->isNotEmpty() && empty($concessionReason)) {
                    $concessionReason = 'You are already taking fund from one of these departments. Unfortunately, you cannot avail facility of Himmat Card. / آپ پہلے سے کسی سرکاری محکمے سے فنڈ لے رہے ہیں اس لیے ہمت کارڈ کے اہل نہیں ہیں۔';
                }

                if ($concession->isNotEmpty() || !empty($departmentBenefits)) {
                    $pwdname = (object)[
                        'firstname' => $applicant->firstname,
                        'lastname'  => $applicant->lastname
                    ];
                    return view('Himmatcard.concessions', compact('pwdname', 'concession', 'departmentBenefits', 'concessionReason'));
                }

                // Check if all department checks in pwdconcessioncnic are cleared:
                // zakat = 2 (no zakat), pespa = 2 (no pespa), job = 1 (no govt quota job), bisp = 1 (no bisp)
                // and applicant meets all criteria: pmtscore < 45, fittowork = 'no', regdep like 'd%', regn is not null
                $isAllChecksClean = $concessionCnic &&
                    (int)$concessionCnic->zakat === 2 &&
                    (int)$concessionCnic->pespa === 2 &&
                    (int)$concessionCnic->job === 1 &&
                    (int)$concessionCnic->bisp === 1;

                $pmtScoreVal = is_numeric($rawPmt) ? (float)$rawPmt : (is_numeric($applicant->pmtscore) ? (float)$applicant->pmtscore : null);
                $isPmtEligible = ($pmtScoreVal !== null && $pmtScoreVal < 45);
                $isFitToWorkNo = strcasecmp(trim((string)($applicant->fittowork ?? '')), 'no') === 0;
                $hasRegValid = (!empty($applicant->regn) && trim((string)$applicant->regn) !== '') || (!empty($applicant->regnum) && trim((string)$applicant->regnum) !== '');
                $isRegdepDisabled = !empty($applicant->regdep) && stripos(trim((string)$applicant->regdep), 'd') === 0;

                if ($isAllChecksClean && $isPmtEligible && $isFitToWorkNo && $hasRegValid && $isRegdepDisabled && $concession->isEmpty()) {
                    return redirect()->back()->with([
                        'status'  => 'Eligible for the Himmat Card; however, the applicant cannot be included in the current phase as the allocated quota for previous phases has been completed, as per departmental instructions. The case will be considered for inclusion once further instructions are received from the department.',
                        'success' => 'Eligible for the Himmat Card; however, the applicant cannot be included in the current phase as the allocated quota for previous phases has been completed, as per departmental instructions. The case will be considered for inclusion once further instructions are received from the department.',
                        'desc'    => 'آپ ہمت کارڈ کے لیے اہل ہیں؛ تاہم محکمانہ ہدایات کے مطابق سابقہ مراحل کا مختص کوٹہ مکمل ہونے کی وجہ سے سائل کو موجودہ مرحلے میں شامل نہیں کیا جا سکتا۔ محکمہ کی جانب سے مزید ہدایات موصول ہونے پر اس کیس پر غور کیا جائے گا۔'
                    ]);
                }

                // If not in concessions and also not in himmatcards table, but checks are still incomplete
                $pendingListEn = [];
                $pendingListUr = [];
                if ($concessionCnic) {
                    if ((int)$concessionCnic->zakat !== 2) { $pendingListEn[] = 'Zakat'; $pendingListUr[] = 'زکوٰۃ'; }
                    if ((int)$concessionCnic->job !== 1) { $pendingListEn[] = 'Job'; $pendingListUr[] = 'ملازمت'; }
                    if ((int)$concessionCnic->pespa !== 2) { $pendingListEn[] = 'PSPA'; $pendingListUr[] = 'پی ایس پی اے'; }
                    if ((int)$concessionCnic->bisp !== 1) { $pendingListEn[] = 'BISP'; $pendingListUr[] = 'بی آئی ایس پی'; }
                }

                $deptStringEn = !empty($pendingListEn) ? implode(', ', $pendingListEn) : 'Zakat, Job, PSPA, BISP';
                $deptStringUr = !empty($pendingListUr) ? implode('، ', $pendingListUr) : 'زکوٰۃ، ملازمت، پی ایس پی اے، بی آئی ایس پی';

                return redirect()->back()->with([
                    'error' => "Your data is pending for verification from other departments like {$deptStringEn}. Please wait.",
                    'desc'  => "دیگر محکموں (جیسے {$deptStringUr}) سے آپ کا ڈیٹا تصدیق کے لیے زیرِ التواء ہے۔ برائے مہربانی انتظار فرمائیں۔"
                ]);
            }

            // ============================================================
            // STEP 3: Himmat Card Lifecycle & Tracking
            // ============================================================

            // Check if account is permanently blocked in hcbop_registrations according to:
            // SELECT * FROM hc_accounts WHERE registrations_id IN (SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit-Permanent%')
            $hcAccount = DB::table('hc_accounts')->where('pwdpinfos_id', $pwdid)->first();
            $isPermanentBlocked = DB::table('hc_accounts')
                ->where(function ($q) use ($pwdid, $cnic) {
                    if ($pwdid) {
                        $q->where('pwdpinfos_id', $pwdid);
                    }
                    if ($cnic) {
                        $q->orWhere('cnic', $cnic);
                    }
                })
                ->whereIn('registrations_id', function ($query) {
                    $query->select('id')
                        ->from('hcbop_registrations')
                        ->where('temp_block', 'like', 'Blocked Debit-Permanent%');
                })
                ->exists();

            // If permanently blocked, do not redirect back; proceed to tracking page so transaction history is visible.

            // 1. Check if application has been assigned to verifier
            $hasAssignedTo = (!empty($himmatcard->assigned_to) && $himmatcard->assigned_to != '0' && strcasecmp(trim((string)$himmatcard->assigned_to), 'null') !== 0);
            $dd = $hasAssignedTo;

            // 2. Assigned to is not null -> Check Field Verification Status from hc_verifier
            $verifier = DB::table('hc_verifier')
                ->where('pwdpinfos_id', $pwdid)
                ->orderBy('id', 'desc')
                ->select('verification_status', 'status_remarks', 'verified_date')
                ->first();

            $vStatusRaw = $verifier ? trim((string)$verifier->verification_status) : '';
            $vStatusLower = strtolower($vStatusRaw);
            $statusRemarks = ($verifier && !empty($verifier->status_remarks)) ? (' (' . trim($verifier->status_remarks) . ')') : '';

            // 3. DD Verification Approval in himmatcards table
            $ddverify = (object)['verified' => $himmatcard->verified];
            $ddVerifiedRaw = trim((string)($himmatcard->verified ?? ''));
            $ddVerifiedLower = strtolower($ddVerifiedRaw);

            $ddVerificationRemarkEn = null;
            $ddVerificationRemarkUr = null;
            $ddVerificationMessage = null;

            if ($ddVerifiedLower === 'approved' || $ddVerifiedLower === '1') {
                $ddVerificationRemarkEn = 'Your application has been approved by the Deputy Director.';
                $ddVerificationRemarkUr = 'ڈپٹی ڈائریکٹر کی جانب سے آپ کی درخواست منظور کر لی گئی ہے۔';
                $ddVerificationMessage = 'Your application has been approved by the Deputy Director. / ڈپٹی ڈائریکٹر کی جانب سے آپ کی درخواست منظور کر لی گئی ہے۔';
            } elseif ($ddVerifiedLower === 'rejected') {
                $ddVerificationRemarkEn = 'Your application has been rejected by the Deputy Director.';
                $ddVerificationRemarkUr = 'آپ کی درخواست ڈپٹی ڈائریکٹر کی جانب سے مسترد کر دی گئی ہے۔';
                $ddVerificationMessage = 'Your application has been rejected by the Deputy Director. / آپ کی درخواست ڈپٹی ڈائریکٹر کی جانب سے مسترد کر دی گئی ہے۔';
            } else {
                $ddVerificationRemarkEn = 'Approval pending from the Deputy Director.';
                $ddVerificationRemarkUr = 'ڈپٹی ڈائریکٹر کی جانب سے منظوری زیرِ التواء ہے۔';
                $ddVerificationMessage = 'Approval pending from the Deputy Director. / ڈپٹی ڈائریکٹر کی جانب سے منظوری زیرِ التواء ہے۔';
            }

            // Accounts & Director Verification
            if (!$hcAccount) {
                $hcAccount = DB::table('hc_accounts')->where('pwdpinfos_id', $pwdid)->first();
            }
            if ($hcAccount && !$isPermanentBlocked) {
                $isPermanentBlocked = DB::table('hc_accounts')
                    ->where(function ($q) use ($pwdid, $cnic) {
                        if ($pwdid) {
                            $q->where('pwdpinfos_id', $pwdid);
                        }
                        if ($cnic) {
                            $q->orWhere('cnic', $cnic);
                        }
                    })
                    ->whereIn('registrations_id', function ($query) {
                        $query->select('id')
                            ->from('hcbop_registrations')
                            ->where('temp_block', 'like', 'Blocked Debit-Permanent%');
                    })
                    ->exists();
            }
            $hcbopReg = DB::table('hcbop_registrations')
                ->where(function ($q) use ($pwdid, $cnic) {
                    if ($pwdid) {
                        $q->where('pwdpinfos_id', $pwdid);
                    }
                    $q->orWhere('cnic', $cnic);
                })
                ->orderBy('id', 'desc')
                ->first();

            // Check old registrations table (hcbop_registrations_old) for previous blocked account
            $hcbopOld = DB::table('hcbop_registrations_old')
                ->where(function ($q) use ($pwdid, $cnic) {
                    if ($pwdid) {
                        $q->where('pwdpinfos_id', $pwdid);
                    }
                    $q->orWhere('cnic', $cnic);
                })
                ->orderBy('id', 'desc')
                ->first();

            $isOldAccountBlocked = false;
            $isPushedForNewAccount = false;

            if ($hcbopOld) {
                $buOld = !empty($hcbopOld->block_unblock) ? trim((string)$hcbopOld->block_unblock) : null;
                $hasOldBlockFlag = (!empty($hcbopOld->block_bop) && $hcbopOld->block_bop != '0')
                    || !empty($hcbopOld->temp_block)
                    || (!empty($hcbopOld->block_reason) && $hcbopOld->block_reason != '4')
                    || !empty($hcbopOld->soft_del)
                    || ($buOld && stripos($buOld, 'unblock') === false && stripos($buOld, 'reopen') === false && $buOld !== '1');

                if ($hasOldBlockFlag || !empty($hcbopOld->account_no) || $hcbopOld !== null) {
                    $isOldAccountBlocked = true;
                }

                if ($hcbopReg) {
                    $isRegActive = empty($hcbopReg->soft_del);
                    $hasUpdateBop = !empty($hcbopReg->update_bop) && $hcbopReg->update_bop == '1';
                    $hasOldIdRef = !empty($hcbopReg->hcbop_registrations_oldid);
                    $isDifferentRegId = (!empty($hcbopOld->registration_id) && $hcbopReg->id != $hcbopOld->registration_id);

                    if ($isRegActive || $hasUpdateBop || $hasOldIdRef || $isDifferentRegId) {
                        $isPushedForNewAccount = true;
                    }
                }
            }

            $pcrdpverify = DB::table('hc_accounts')
                ->leftJoin('pwd.hcbop_topups', function ($join) {
                    $join->on('hc_accounts.pwdpinfos_id', '=', 'pwd.hcbop_topups.pwdpinfos_id')
                         ->where('pwd.hcbop_topups.director_verification', '=', '1');
                })
                ->select(
                    'pwd.hcbop_topups.director_verification as directorverification',
                    'hc_accounts.id',
                    'hc_accounts.cardstatus',
                    'hc_accounts.batch_no',
                    'hc_accounts.trans_issues',
                    'hc_accounts.soft_del'
                )
                ->where('hc_accounts.pwdpinfos_id', $pwdid)
                ->first();

            // Transaction Status from hcboptrans_responses (responseCode == 200 => Successful)
            $successTransCount = DB::table('hcboptrans_responses')
                ->where('pwdpinfos_id', $pwdid)
                ->where('responseCode', '200')
                ->count();

            $cardIssued = DB::table('hcboptrans_responses')
                ->where('pwdpinfos_id', $pwdid)
                ->where('responseCode', '200')
                ->first();

            // BOP Account Opening Status & Solution from hcbop_responses
            $bop_responses = DB::table('hcbop_responses')->where('pwdpinfos_id', $pwdid)->orderBy('id', 'desc')->first();
            $accountOpeningMessage = null;
            $accountOpeningSolution = null;
            $accountOpeningStatus = null; // 'success', 'failed', 'pending'

            $isAccountOpen = ($bop_responses && ($bop_responses->responseCode == '200' || stripos(strtolower($bop_responses->responseMessage ?? ''), 'successfully') !== false));
            $isAccountActive = (!empty($hcAccount->account_no) && empty($hcAccount->soft_del) && ($successTransCount > 0 || $cardIssued != null));
            $isAccountOpenAndActive = ($isAccountOpen || $isAccountActive);



            // Batch-4 check: Hide record from user on verification link until transactions/funds are credited to account
            $accountBatch = $hcAccount->batch_no ?? ($pcrdpverify->batch_no ?? null);
            $batchNormalized = strtolower(str_replace([' ', '-'], '', $accountBatch ?? ($pcrdpverify->batch_no ?? '')));
            $isBatch4 = ($batchNormalized === 'batch4');
            $hasBatch4AccountOpen = (!empty($hcAccount->account_no) || ($bop_responses && $bop_responses->responseCode == '200'));
            $isBatch6 = ($batchNormalized === 'batch6' || stripos($batchNormalized, 'batch6') !== false);

            if ($isAccountOpenAndActive) {
                $accountOpeningStatus = 'success';
                $accountOpeningMessage = 'Bank of Punjab account has been opened successfully. / بینک آف پنجاب میں آپ کا اکاؤنٹ کامیابی سے کھل چکا ہے۔';
                // Show "wait for card delivery and disbursement" ONLY if not even a single transaction has been credited yet
                if ($successTransCount == 0 && empty($cardIssued)) {
                    $accountOpeningSolution = 'Your account is active. Please wait for card delivery and fund disbursement. / آپ کا اکاؤنٹ فعال ہے۔ کارڈ کے اجرا اور رقم کی منتقلی کا انتظار فرمائیں۔';
                } else {
                    $accountOpeningSolution = null;
                }
            } elseif ($isOldAccountBlocked && $isPushedForNewAccount) {
                if ($bop_responses && $bop_responses->responseCode != '200') {
                    $rawMsg = trim($bop_responses->responseMessage ?? '');
                    $rawMsgLower = strtolower($rawMsg);
                    $accountOpeningStatus = 'failed';
                    $userFriendlyBop = self::getHcbopAccountOpeningRemark($rawMsg, 'all');
                    $accountOpeningMessage = 'Your previous account was blocked and pushed for new account opening. ' . $userFriendlyBop['en'] . ' / آپ کا اکاؤنٹ پہلے بلاک تھا اور نیا اکاؤنٹ کھولنے کے لیے ڈیٹا بینک کو ارسال کیا گیا تھا۔ ' . $userFriendlyBop['ur'];

                    if (stripos($rawMsgLower, 'mobile number already used') !== false || stripos($rawMsgLower, 'invalid mobile') !== false) {
                        $accountOpeningSolution = 'Solution: The mobile number provided is already linked to another CNIC or is invalid. Please visit your District Social Welfare Office to update an active mobile number registered in your own name. / طریقہ کار: فراہم کردہ موبائل نمبر کسی دوسرے شناختی کارڈ پر استعمال شدہ ہے یا درست نہیں ہے۔ برائے مہربانی اپنے نام پر رجسٹرڈ فعال سم کا نمبر ضلعی دفتر سوشل ویلفیئر میں اپ ڈیٹ کروائیں۔';
                    } elseif (stripos($rawMsgLower, 'issue date') !== false || stripos($rawMsgLower, 'new identity card') !== false) {
                        $accountOpeningSolution = 'Solution: CNIC issue date is incorrect or NADRA has issued a new CNIC. Please bring your original valid CNIC to the District Social Welfare Office to update the issue date. / طریقہ کار: شناختی کارڈ کے اجراء کی تاریخ درست نہیں ہے یا نادرا نے نیا کارڈ جاری کیا ہے۔ برائے مہربانی اصل شناختی کارڈ کے ہمراہ ضلعی دفتر سوشل ویلفیئر سے رجوع کریں۔';
                    } elseif (stripos($rawMsgLower, 'not verified') !== false || stripos($rawMsgLower, 'does not exists in nadra') !== false || stripos($rawMsgLower, 'invalid cnic') !== false) {
                        $accountOpeningSolution = 'Solution: CNIC could not be verified by NADRA. Please verify and renew your CNIC from NADRA and inform the District Social Welfare Office. / طریقہ کار: شناختی کارڈ کی نادرا سے تصدیق نہیں ہو سکی۔ برائے مہربانی نادرا دفتر سے بائیومیٹرک توثیق کروائیں اور سوشل ویلفیئر دفتر کو مطلع کریں۔';
                    } elseif (stripos($rawMsgLower, 'minor') !== false) {
                        $accountOpeningSolution = 'Solution: Account cannot be opened because applicant is under 18 (minor). A guardian must be registered. Please visit District Social Welfare Office to add guardian details. / طریقہ کار: سائل کی عمر 18 سال سے کم ہونے کی وجہ سے سرپرست (Guardian) کا اکاؤنٹ ضروری ہے۔ برائے مہربانی ضلعی دفتر میں سرپرست کا اندراج کروائیں۔';
                    } elseif (stripos($rawMsgLower, 'already exist') !== false || stripos($rawMsgLower, 'user data already') !== false) {
                        $accountOpeningSolution = 'Solution: Customer record already exists in Bank of Punjab. Please visit the nearest Bank of Punjab branch or District Social Welfare Office for account linking. / طریقہ کار: آپ کا ریکارڈ بینک آف پنجاب میں پہلے سے موجود ہے۔ برائے مہربانی قریبی بینک آف پنجاب برانچ یا سوشل ویلفیئر دفتر سے رابطہ کریں۔';
                    } elseif (stripos($rawMsgLower, 'negative list') !== false) {
                        $accountOpeningSolution = 'Solution: CNIC flagged by bank security. Please visit Bank of Punjab main branch or District Social Welfare Office with proof of identity. / طریقہ کار: شناختی کارڈ پر بینک سیکیورٹی کی جانب سے اعتراض ہے۔ تصدیق کے لیے اصل دستاویزات کے ہمراہ بینک برانچ یا ضلعی دفتر سے رابطہ کریں۔';
                    } else {
                        $accountOpeningSolution = 'Solution: Please visit your District Social Welfare Office or the nearest Bank of Punjab branch with your original CNIC to resolve this issue. / طریقہ کار: اس مسئلے کے فوری حل کے لیے اپنے اصل شناختی کارڈ کے ساتھ ضلعی دفتر سوشل ویلفیئر یا قریبی بینک آف پنجاب برانچ سے رابطہ کریں۔';
                    }
                } else {
                    $accountOpeningStatus = 'pending';
                    $accountOpeningMessage = 'Your previous account was blocked. Request has been pushed for new account opening. / آپ کا اکاؤنٹ پہلے بلاک تھا، نیا اکاؤنٹ کھولنے کے لیے ڈیٹا بینک کو ارسال کر دیا گیا ہے۔';
                    $accountOpeningSolution = 'New account opening request has been sent to the bank. Please wait for the new account to be opened. / نیا اکاؤنٹ کھولنے کی درخواست بینک کو ارسال کر دی گئی ہے، برائے مہربانی نیا اکاؤنٹ کھلنے کا انتظار فرمائیں۔';
                }
            } elseif ($bop_responses) {
                $rawMsg = trim($bop_responses->responseMessage ?? '');
                $rawMsgLower = strtolower($rawMsg);

                if ($bop_responses->responseCode == '200' || stripos($rawMsgLower, 'successfully') !== false) {
                    $accountOpeningStatus = 'success';
                    $accountOpeningMessage = 'Bank of Punjab account has been opened successfully. / بینک آف پنجاب میں آپ کا اکاؤنٹ کامیابی سے کھل چکا ہے۔';
                    // Show "wait for card delivery and disbursement" ONLY if not even a single transaction has been credited yet
                    if ($successTransCount == 0 && empty($cardIssued)) {
                        $accountOpeningSolution = 'Your account is active. Please wait for card delivery and fund disbursement. / آپ کا اکاؤنٹ فعال ہے۔ کارڈ کے اجرا اور رقم کی منتقلی کا انتظار فرمائیں۔';
                    } else {
                        $accountOpeningSolution = null;
                    }
                } else {
                    $accountOpeningStatus = 'failed';
                    $userFriendlyBop = self::getHcbopAccountOpeningRemark($rawMsg, 'all');
                    $accountOpeningMessage = $userFriendlyBop['bilingual'];

                    if (stripos($rawMsgLower, 'mobile number already used') !== false || stripos($rawMsgLower, 'invalid mobile') !== false) {
                        $accountOpeningSolution = 'Solution: The mobile number provided is already linked to another CNIC or is invalid. Please visit your District Social Welfare Office to update an active mobile number registered in your own name. / طریقہ کار: فراہم کردہ موبائل نمبر کسی دوسرے شناختی کارڈ پر استعمال شدہ ہے یا درست نہیں ہے۔ برائے مہربانی اپنے نام پر رجسٹرڈ فعال سم کا نمبر ضلعی دفتر سوشل ویلفیئر میں اپ ڈیٹ کروائیں۔';
                    } elseif (stripos($rawMsgLower, 'issue date') !== false || stripos($rawMsgLower, 'new identity card') !== false) {
                        $accountOpeningSolution = 'Solution: CNIC issue date is incorrect or NADRA has issued a new CNIC. Please bring your original valid CNIC to the District Social Welfare Office to update the issue date. / طریقہ کار: شناختی کارڈ کے اجراء کی تاریخ درست نہیں ہے یا نادرا نے نیا کارڈ جاری کیا ہے۔ برائے مہربانی اصل شناختی کارڈ کے ہمراہ ضلعی دفتر سوشل ویلفیئر سے رجوع کریں۔';
                    } elseif (stripos($rawMsgLower, 'not verified') !== false || stripos($rawMsgLower, 'does not exists in nadra') !== false || stripos($rawMsgLower, 'invalid cnic') !== false) {
                        $accountOpeningSolution = 'Solution: CNIC could not be verified by NADRA. Please verify and renew your CNIC from NADRA and inform the District Social Welfare Office. / طریقہ کار: شناختی کارڈ کی نادرا سے تصدیق نہیں ہو سکی۔ برائے مہربانی نادرا دفتر سے بائیومیٹرک توثیق کروائیں اور سوشل ویلفیئر دفتر کو مطلع کریں۔';
                    } elseif (stripos($rawMsgLower, 'minor') !== false) {
                        $accountOpeningSolution = 'Solution: Account cannot be opened because applicant is under 18 (minor). A guardian must be registered. Please visit District Social Welfare Office to add guardian details. / طریقہ کار: سائل کی عمر 18 سال سے کم ہونے کی وجہ سے سرپرست (Guardian) کا اکاؤنٹ ضروری ہے۔ برائے مہربانی ضلعی دفتر میں سرپرست کا اندراج کروائیں۔';
                    } elseif (stripos($rawMsgLower, 'already exist') !== false || stripos($rawMsgLower, 'user data already') !== false) {
                        $accountOpeningSolution = 'Solution: Customer record already exists in Bank of Punjab. Please visit the nearest Bank of Punjab branch or District Social Welfare Office for account linking. / طریقہ کار: آپ کا ریکارڈ بینک آف پنجاب میں پہلے سے موجود ہے۔ برائے مہربانی قریبی بینک آف پنجاب برانچ یا سوشل ویلفیئر دفتر سے رابطہ کریں۔';
                    } elseif (stripos($rawMsgLower, 'negative list') !== false) {
                        $accountOpeningSolution = 'Solution: CNIC flagged by bank security. Please visit Bank of Punjab main branch or District Social Welfare Office with proof of identity. / طریقہ کار: شناختی کارڈ پر بینک سیکیورٹی کی جانب سے اعتراض ہے۔ تصدیق کے لیے اصل دستاویزات کے ہمراہ بینک برانچ یا ضلعی دفتر سے رابطہ کریں۔';
                    } else {
                        $accountOpeningSolution = 'Solution: Please visit your District Social Welfare Office or the nearest Bank of Punjab branch with your original CNIC to resolve this issue. / طریقہ کار: اس مسئلے کے فوری حل کے لیے اپنے اصل شناختی کارڈ کے ساتھ ضلعی دفتر سوشل ویلفیئر یا قریبی بینک آف پنجاب برانچ سے رابطہ کریں۔';
                    }
                }
            }

            // BOP Account Opening Error & Remarks
            $bopRemarks = null;
            $bopHasError = false;
            $validAccountRemarks = (!empty($hcAccount->remarks) && stripos($hcAccount->remarks, 'RECEIVED') === false) ? $hcAccount->remarks : null;

            // Generate remarks from hcbop_registrations according to block_bop, block_reason, temp_block, block_unblock
            $hcbopRegRemarks = [];
            $blockReasonName = null;
            $blockReasonUrdu = null;
            $isBopBlocked = false;
            $hcbopHasError = false;

            if ($hcbopReg) {
                // Check if account has been unblocked / reopened
                $buRaw = !empty($hcbopReg->block_unblock) ? trim((string)$hcbopReg->block_unblock) : null;
                $isReopened = ($buRaw === '1' || ($buRaw !== null && (stripos($buRaw, 'unblock') !== false || stripos($buRaw, 'reopen') !== false)));

                // 1. Resolve block_reason name from hcbop_bvsissues
                if (!empty($hcbopReg->block_reason) && $hcbopReg->block_reason != '4') {
                    $bvsIssue = DB::table('hcbop_bvsissues')->where('id', $hcbopReg->block_reason)->first();
                    $blockReasonName = $bvsIssue ? $bvsIssue->name : "Reason Code #{$hcbopReg->block_reason}";

                    // Urdu mapping for well-known reasons
                    $bvsUrduMap = [
                        '1'  => 'بائیومیٹرک / فنگر پرنٹ کا مسئلہ (Finger Print Issue)',
                        '2'  => 'غیر حاضر (Absent)',
                        '4'  => 'کامیابی سے تصدیق ہو گئی (Successfully Recorded)',
                        '5'  => 'غلط شناختی کارڈ کا اندراج (Wrong CNIC)',
                        '6'  => 'غلط یا غیر فعال موبائل نمبر (Incorrect Phone)',
                        '8'  => 'بینک میں اکاؤنٹ نہیں ملا (Account Not Found)',
                        '9'  => 'معذور فرد کا انتقال (Died PWD)',
                        '10' => 'سرپرست کا انتقال (Died Guardian)',
                        '11' => 'بینک او ٹی پی کا مسئلہ (BOP OTP Issue)',
                        '12' => 'شناختی کارڈ کی میعاد ختم (CNIC Expired)',
                        '13' => 'ناکافی بیلنس (Insufficient Balance)',
                    ];
                    $blockReasonUrdu = $bvsUrduMap[(string)$hcbopReg->block_reason] ?? null;
                }

                // If NOT reopened/unblocked, check for active blocks/errors:
                if (!$isReopened) {
                    if ($isOldAccountBlocked && $isPushedForNewAccount && (empty($hcbopReg->block_bop) || $hcbopReg->block_bop == '0') && empty($hcbopReg->temp_block)) {
                        $isBopBlocked = false;
                        $hcbopHasError = false;
                    } else {
                        // 2. Remarks according to block_bop and block_reason
                        if (!empty($hcbopReg->block_bop) && $hcbopReg->block_bop != '0') {
                            $isBopBlocked = true;
                            $hcbopHasError = true;
                            $bopBlockText = 'Account Blocked by BOP / بینک کی جانب سے اکاؤنٹ بلاک ہے';
                            if ($blockReasonName) {
                                $bopBlockText .= " [Reason: {$blockReasonName}" . ($blockReasonUrdu ? " - {$blockReasonUrdu}" : "") . "]";
                            }
                            $hcbopRegRemarks[] = $bopBlockText;
                        } elseif (!empty($blockReasonName)) {
                            $isBopBlocked = true;
                            $hcbopHasError = true;
                            $hcbopRegRemarks[] = "Block Reason: {$blockReasonName}" . ($blockReasonUrdu ? " / وجہ: {$blockReasonUrdu}" : "");
                        }

                        // 3. Remarks according to temp_block
                        if (!empty($hcbopReg->temp_block)) {
                            $tb = trim($hcbopReg->temp_block);
                            $isBopBlocked = true;
                            $hcbopHasError = true;
                            if (stripos($tb, 'Permanent') !== false) {
                                $hcbopRegRemarks[] = "Permanent Debit Block ({$tb}) / اکاؤنٹ مستقل طور پر ڈیبٹ بلاک ہے";
                            } elseif (stripos($tb, 'negative list') !== false) {
                                $hcbopRegRemarks[] = "Negative List ({$tb}) / شناختی کارڈ بینک کی منفی لسٹ میں ہے";
                            } else {
                                $hcbopRegRemarks[] = "Temporary Block: {$tb} / بینک کی جانب سے عارضی بلاک: {$tb}";
                            }
                        }

                        // 4. Remarks according to block_unblock (if it indicates block / screening)
                        if ($buRaw) {
                            if (stripos($buRaw, 'screening') !== false) {
                                $isBopBlocked = true;
                                $hcbopHasError = true;
                                $hcbopRegRemarks[] = "Pending Screening ({$buRaw}) / اکاؤنٹ اسکریننگ کے عمل میں ہے";
                            } elseif (stripos($buRaw, 'Permanent') !== false) {
                                $isBopBlocked = true;
                                $hcbopHasError = true;
                                $hcbopRegRemarks[] = "Permanent Block ({$buRaw}) / اکاؤنٹ مستقل طور پر بلاک ہے";
                            } elseif (stripos($buRaw, 'NADRA') !== false) {
                                $isBopBlocked = true;
                                $hcbopHasError = true;
                                $hcbopRegRemarks[] = "Temporary Blocked NADRA ({$buRaw}) / نادرا تصدیق کی وجہ سے عارضی بلاک";
                            } elseif (stripos($buRaw, 'Blocked') !== false) {
                                $isBopBlocked = true;
                                $hcbopHasError = true;
                                $hcbopRegRemarks[] = "Block Status: {$buRaw}";
                            }
                        }
                    }
                } else {
                    // Account is unblocked / reopened -> Active!
                    $isBopBlocked = false;
                    $hcbopHasError = false;
                }
            }

            $hcbopRegRemarksStr = ($hcbopHasError && !empty($hcbopRegRemarks)) ? implode(' | ', $hcbopRegRemarks) : null;

            if ($bop_responses && $bop_responses->responseCode != '200') {
                $bopHasError = true;
                $rawBopMsg = trim($bop_responses->responseMessage ?? $bop_responses->responsemessage ?? '');
                $userFriendlyBop = self::getHcbopAccountOpeningRemark($rawBopMsg, 'all');
                $bopRemarks = 'Bank Remark: ' . $userFriendlyBop['en'];
                if ($validAccountRemarks) {
                    $bopRemarks .= ' | Remarks: ' . $validAccountRemarks;
                }
                if (!empty($hcAccount->trans_issues)) {
                    $bopRemarks .= ' | Issue: ' . $hcAccount->trans_issues;
                }
                if ($hcbopRegRemarksStr) {
                    $bopRemarks .= ' | ' . $hcbopRegRemarksStr;
                }
            } elseif ($hcbopRegRemarksStr) {
                $bopRemarks = $hcbopRegRemarksStr;
                if ($validAccountRemarks) {
                    $bopRemarks .= ' | Remarks: ' . $validAccountRemarks;
                }
                if (!empty($hcAccount->trans_issues)) {
                    $bopRemarks .= ' | Issue: ' . $hcAccount->trans_issues;
                }
            } elseif ($validAccountRemarks) {
                $bopRemarks = 'Remarks: ' . $validAccountRemarks;
                if (!empty($hcAccount->trans_issues)) {
                    $bopRemarks .= ' | Issue: ' . $hcAccount->trans_issues;
                }
            }

            // Retrieve all transaction responses from hcboptrans_responses ordered chronologically by real timestamp
            $allTransResponses = DB::table('hcboptrans_responses')
                ->where('pwdpinfos_id', $pwdid)
                ->get()
                ->sortBy(function ($item) {
                    $d = $item->created_at ?: $item->updated_at;
                    return $d ? Carbon::parse($d)->timestamp : (int)$item->id;
                })
                ->values();

            // Find latest successful transaction (responseCode == 200)
            $latestSuccessTrans = $allTransResponses->where('responseCode', '200')->last();
            $latestSuccessDate = null;
            $latestSuccessTimestamp = 0;
            if ($latestSuccessTrans) {
                $rawSuccessDate = $latestSuccessTrans->created_at ?: $latestSuccessTrans->updated_at;
                $latestSuccessDate = $rawSuccessDate ? Carbon::parse($rawSuccessDate)->format('Y-m-d') : null;
                $latestSuccessTimestamp = $rawSuccessDate ? Carbon::parse($rawSuccessDate)->timestamp : (int)$latestSuccessTrans->id;
            }

            // Find latest error transaction (responseCode != 200)
            $latestErrorTrans = $allTransResponses->where('responseCode', '!=', '200')->last();
            $latestErrorDate = null;
            $latestErrorTimestamp = 0;
            if ($latestErrorTrans) {
                $rawErrDate = $latestErrorTrans->created_at ?: $latestErrorTrans->updated_at;
                $latestErrorDate = $rawErrDate ? Carbon::parse($rawErrDate)->format('Y-m-d') : null;
                $latestErrorTimestamp = $rawErrDate ? Carbon::parse($rawErrDate)->timestamp : (int)$latestErrorTrans->id;
            }

            // An error is ONLY active if an error exists AND no subsequent successful transaction has occurred after that error date.
            // If after that error date, a new transaction succeeded (responseCode == 200), the error tile is HIDDEN and the current successful record is shown.
            $hasActiveErrorAfterSuccess = ($latestErrorTrans && ($latestErrorTimestamp > $latestSuccessTimestamp));

            $latestTransResponse = $allTransResponses->last();
            $latestTransIsSuccess = ($latestTransResponse && (string)$latestTransResponse->responseCode === '200');
            $latestTransIsError = ($hasActiveErrorAfterSuccess);

            $activeTransError = null;
            $transError = null;
            $transErrorNumber = null;
            $transErrorDate = null;
            $transErrorMessage = null;
            $transErrorMeaning = null;
            $transErrorSolution = null;
            $transErrors = [];

            if ($hasActiveErrorAfterSuccess) {
                $rawErrMsg = trim($latestErrorTrans->responseMessage ?? ('Error Code ' . $latestErrorTrans->responseCode));
                $mapping = self::getHcbopTransMeaningAndSolution($rawErrMsg);

                $activeTransError = (object)[
                    'response'    => $latestErrorTrans,
                    'code'        => $latestErrorTrans->responseCode,
                    'message'     => $rawErrMsg,
                    'date'        => $latestErrorDate,
                    'meaning_en'  => $mapping['meaning_en'] ?? $rawErrMsg,
                    'meaning_ur'  => $mapping['meaning_ur'] ?? null,
                    'meaning'     => $mapping['meaning'] ?? $rawErrMsg,
                    'solution'    => $mapping['solution'] ?? null,
                ];

                $transError = $latestErrorTrans;
                $transErrorDate = $latestErrorDate;
                $transErrorMessage = $rawErrMsg;
                $transErrorMeaning = $mapping['meaning'];
                $transErrorSolution = $mapping['solution'];
                $transErrors = [$activeTransError];
            }

            $transactionRemarks = null;
            if ($activeTransError) {
                $transactionRemarks = "BOP Transaction Response: {$activeTransError->message}" . ($activeTransError->date ? " (Date: {$activeTransError->date})" : "");
            } elseif (!empty($hcAccount->trans_issues) && stripos($hcAccount->trans_issues, 't') === false) {
                $transactionRemarks = 'Transaction Issue: ' . $hcAccount->trans_issues;
            }

            // If any error occurred in hcbop_responses, show it with remarks during transaction share
            if ($bopHasError) {
                if (empty($transactionRemarks)) {
                    $transactionRemarks = $bopRemarks;
                } elseif (stripos($transactionRemarks, (string)$bopRemarks) === false) {
                    $transactionRemarks = $bopRemarks . ' | ' . $transactionRemarks;
                }
            }

            // Include hcbop_registrations block remarks in transactionRemarks
            if ($hcbopRegRemarksStr) {
                if (empty($transactionRemarks)) {
                    $transactionRemarks = $hcbopRegRemarksStr;
                } elseif (stripos($transactionRemarks, $hcbopRegRemarksStr) === false) {
                    $transactionRemarks = $hcbopRegRemarksStr . ' | ' . $transactionRemarks;
                }
            }

            // Batch Number from hc_accounts (Batch-1 to Batch-3-B, Batch-4)
            $accountBatch = $hcAccount->batch_no ?? ($pcrdpverify->batch_no ?? null);
            $batchNormalized = strtolower(str_replace([' ', '-'], '', $accountBatch ?? ($pcrdpverify->batch_no ?? '')));
            $isBatch4 = ($batchNormalized === 'batch4');
            $isEligibleBatch = in_array($accountBatch, ['Batch-1', 'Batch-2', 'Batch-3', 'Batch-3-B', 'Batch-4']);
            $batch4AccountOpen = $isBatch4 && (!empty($hcAccount->account_no) || ($bop_responses && $bop_responses->responseCode == '200'));

            // Early Rejection Detection for Precedence
            $ddVerifiedStr = strtolower(trim($ddverify->verified ?? ($himmatcard->verified ?? '')));
            $vStatusStr = strtolower(trim($verifier->verification_status ?? ''));
            $isDdRejected = ($ddVerifiedStr === 'rejected');
            $isFieldRejected = ($verifier != null && !empty($vStatusStr) && !in_array($vStatusStr, ['verified', 'in progress']));
            $isRejected = ($isDdRejected || $isFieldRejected);

            $transactionStatusMessage = null;
            if ($isPermanentBlocked || ($isRejected && ($successTransCount == 0))) {
                $transactionStatusMessage = null;
            } elseif ($activeTransError) {
                if ($successTransCount > 0) {
                    $transWordEn = ($successTransCount > 1) ? 'Transactions' : 'Transaction';
                    $transUrWord = ($successTransCount == 1) ? '1 ٹرانزیکشن کامیابی سے کریڈٹ ہو چکی ہے' : "{$successTransCount} ٹرانزیکشنز کامیابی سے کریڈٹ ہو چکی ہیں";
                    $transactionStatusMessage = "{$successTransCount} {$transWordEn} completed successfully. Please wait for the next top-up for new transaction. / آپ کے اکاؤنٹ میں {$transUrWord}۔ نئی ٹرانزیکشن کے لیے اگلے ٹاپ اپ کا انتظار کریں۔";
                } else {
                    $transactionStatusMessage = "Transaction could not be processed due to a bank issue. / بینک اعتراض کی وجہ سے ٹرانزیکشن پروسیس نہیں ہو سکی۔";
                }
            } elseif ($isOldAccountBlocked && $isPushedForNewAccount && !$isAccountOpenAndActive) {
                $transactionStatusMessage = 'Your previous account was blocked. Request has been pushed for new account opening. Transactions will resume once the new account is active. / آپ کا اکاؤنٹ پہلے بلاک تھا۔ نیا اکاؤنٹ کھولنے کے لیے ڈیٹا بینک کو ارسال کر دیا گیا ہے۔ نیا اکاؤنٹ فعال ہوتے ہی ادائیگیاں بحال ہو جائیں گی۔';
            } elseif ($isBopBlocked || $isPermanentBlocked) {
                $blockDesc = $blockReasonName ? " ({$blockReasonName})" : "";
                $blockDescUr = $blockReasonUrdu ? " (وجہ: {$blockReasonUrdu})" : "";
                if ($isPermanentBlocked && empty($blockReasonName)) {
                    $blockDesc = " (Permanent Block / مستقل بلاک)";
                    $blockDescUr = " (مستقل بلاک)";
                }
                if ($successTransCount > 0) {
                    $transactionStatusMessage = "Account is currently blocked by the Bank{$blockDesc}. {$successTransCount} Transaction" . ($successTransCount > 1 ? 's were' : ' was') . " completed previously. Further transactions are paused until unblocked. / بینک کی جانب سے اکاؤنٹ بلاک ہونے کی وجہ سے مزید ادائیگیاں معطل ہیں۔ برائے مہربانی اکاؤنٹ کی بحالی کے لیے ضلعی سوشل ویلفیئر دفتر یا بینک آف پنجاب سے رابطہ کریں۔{$blockDescUr}";
                } else {
                    $transactionStatusMessage = "Account is currently blocked by the Bank{$blockDesc}. Transactions cannot be processed until unblocked. / بینک کی جانب سے اکاؤنٹ بلاک ہے{$blockDescUr}، جس کی وجہ سے ٹرانزیکشن معطل ہے۔ اکاؤنٹ کی بحالی کے لیے سوشل ویلفیئر دفتر یا قریبی بینک آف پنجاب برانچ سے رابطہ کریں۔";
                }
            } elseif ($successTransCount > 0) {
                $transWordEn = ($successTransCount > 1) ? 'Transactions' : 'Transaction';
                $transUrWord = ($successTransCount == 1) ? '1 ٹرانزیکشن کامیابی سے کریڈٹ ہو چکی ہے' : "{$successTransCount} ٹرانزیکشنز کامیابی سے کریڈٹ ہو چکی ہیں";
                $transactionStatusMessage = "{$successTransCount} {$transWordEn} completed successfully. Please wait for the next top-up for new transaction. / آپ کے اکاؤنٹ میں {$transUrWord}۔ نئی ٹرانزیکشن کے لیے اگلے ٹاپ اپ کا انتظار کریں۔";
            } elseif ($latestTransIsError) {
                $transactionStatusMessage = "Transaction could not be processed due to a bank issue. / بینک اعتراض کی وجہ سے ٹرانزیکشن پروسیس نہیں ہو سکی۔";
            } elseif ($batch4AccountOpen) {
                $transactionStatusMessage = 'Eligible for the Himmat Card; however, the applicant cannot be included in the current phase as the allocated quota for previous phases has been completed, as per departmental instructions. The case will be considered for inclusion once further instructions are received from the department. / آپ ہمت کارڈ کے لیے اہل ہیں؛ تاہم محکمانہ ہدایات کے مطابق سابقہ مراحل کا مختص کوٹہ مکمل ہونے کی وجہ سے سائل کو موجودہ مرحلے میں شامل نہیں کیا جا سکتا۔ محکمہ کی جانب سے مزید ہدایات موصول ہونے پر اس کیس پر غور کیا جائے گا۔';
            } elseif ($isBatch4) {
                $transactionStatusMessage = 'You are not in the current phase. Please wait for the next phase. / آپ موجودہ مرحلے میں شامل نہیں ہیں، برائے مہربانی اگلے مرحلے کا انتظار کریں۔';
            } else {
                if (!empty($transactionRemarks)) {
                    $transactionStatusMessage = "{$transactionRemarks} / ٹرانزیکشن کا عمل زیرِ غور ہے۔";
                } elseif ($isEligibleBatch) {
                    $transactionStatusMessage = "Transaction in progress. Please wait for further updates. / ٹرانزیکشن کا عمل جاری ہے۔ برائے مہربانی مزید معلومات تک انتظار فرمائیں۔";
                }
            }

            // Field Verification Message based on hc_verifier.verification_status
            $fieldVerificationMessage = null;
            $fieldVerificationRemarkEn = null;
            $fieldVerificationRemarkUr = null;
            if ($verifier && !empty($verifier->verification_status)) {
                $vRemarkAll = self::getHcVerifierRemark($verifier->verification_status, 'all');
                $fieldVerificationMessage = $vRemarkAll['bilingual'];
                $fieldVerificationRemarkEn = $vRemarkAll['en'];
                $fieldVerificationRemarkUr = $vRemarkAll['ur'];
            }

            // Tracking Status Message based on the 6 steps
            $currentTrackingStage = 'dd_pending';
            $trackingStatusMessage = 'Your verification is pending due to your application not assigned to verifier. / آپ کی تصدیق کا عمل زیرِ التواء ہے کیونکہ آپ کی درخواست ابھی تک ویریفائر کو تفویض نہیں کی گئی ہے۔';

            if ($isPermanentBlocked) {
                $currentTrackingStage = 'permanent_blocked';
                $trackingStatusMessage = 'Your account is permanently blocked. / بینک آف پنجاب کے ریکارڈ کے مطابق آپ کا اکاؤنٹ مستقل طور پر بلاک ہے۔';
            } elseif ($hcAccount && ($hcAccount->updated_bvs_status == 9 || (string)$hcAccount->updated_bvs_status === '9' || $hcAccount->bvs_status == 9 || (string)$hcAccount->bvs_status === '9')) {
                $currentTrackingStage = 'pwd_died';
                $trackingStatusMessage = 'Status submitted by the Camp Officer: The PWD died, now your Himmat Card payment is stopped. / کیمپ آفیسر کی جانب سے جمع کروایا گیا اسٹیٹس: معذور فرد کے انتقال کی وجہ سے ہمت کارڈ کی ادائیگی روک دی گئی ہے۔';
            } elseif ($hcAccount && ($hcAccount->updated_bvs_status == 10 || (string)$hcAccount->updated_bvs_status === '10' || $hcAccount->bvs_status == 10 || (string)$hcAccount->bvs_status === '10')) {
                $currentTrackingStage = 'guardian_died';
                $trackingStatusMessage = 'Status submitted by the Camp Officer: Your guardian is died, update the new guardian information from camp office or social welfare office. / کیمپ آفیسر کی جانب سے جمع کروایا گیا اسٹیٹس: سرپرست کے انتقال کی وجہ سے، برائے مہربانی کیمپ آفس یا ضلعی دفتر سوشل ویلفیئر سے نئے سرپرست کے کوائف اپ ڈیٹ کروائیں۔';
            } elseif ($hcAccount && ($hcAccount->updated_bvs_status == 12 || (string)$hcAccount->updated_bvs_status === '12' || $hcAccount->bvs_status == 12 || (string)$hcAccount->bvs_status === '12')) {
                $currentTrackingStage = 'cnic_expired';
                $trackingStatusMessage = 'Status submitted by the Camp Officer: Your CNIC is expired in NADRA records. Please renew your CNIC immediately. / کیمپ آفیسر کی جانب سے جمع کروایا گیا اسٹیٹس: نادرا ریکارڈ میں آپ کا شناختی کارڈ ایکسپائر ہو چکا ہے۔ برائے مہربانی فوری شناختی کارڈ کی تجدید کروائیں۔';
            } elseif ($isDdRejected) {
                $currentTrackingStage = 'dd_rejected';
                $trackingStatusMessage = 'Your application has been rejected by the Deputy Director. / آپ کی درخواست ڈپٹی ڈائریکٹر کی جانب سے مسترد کر دی گئی ہے۔';
            } elseif ($isFieldRejected) {
                $currentTrackingStage = 'field_issue';
                $trackingStatusMessage = $fieldVerificationMessage;
            } elseif ($isOldAccountBlocked && $isPushedForNewAccount && !$isAccountOpenAndActive) {
                $currentTrackingStage = 'bop_in_progress';
                $trackingStatusMessage = 'Your previous account was blocked. Request has been pushed for new account opening. / آپ کا اکاؤنٹ پہلے بلاک تھا۔ نیا اکاؤنٹ کھولنے کی درخواست بینک کو ارسال کر دی گئی ہے۔';
            } elseif ($cardIssued != null || $successTransCount > 0) {
                $currentTrackingStage = 'card_issued';
                $trackingStatusMessage = 'Himmat Card has been issued and activated. / ہمت کارڈ جاری اور فعال ہو چکا ہے۔';
            } elseif ($batch4AccountOpen) {
                $currentTrackingStage = 'batch4_account_open';
                $trackingStatusMessage = 'Eligible for the Himmat Card; however, the applicant cannot be included in the current phase as the allocated quota for previous phases has been completed, as per departmental instructions. The case will be considered for inclusion once further instructions are received from the department. / آپ ہمت کارڈ کے لیے اہل ہیں؛ تاہم محکمانہ ہدایات کے مطابق سابقہ مراحل کا مختص کوٹہ مکمل ہونے کی وجہ سے سائل کو موجودہ مرحلے میں شامل نہیں کیا جا سکتا۔ محکمہ کی جانب سے مزید ہدایات موصول ہونے پر اس کیس پر غور کیا جائے گا۔';
            } elseif ($bop_responses != null && $bop_responses->responseCode != '200') {
                $currentTrackingStage = 'bop_issue';
                $rawBopMsg = trim($bop_responses->responseMessage ?? $bop_responses->responsemessage ?? '');
                $userFriendlyBop = self::getHcbopAccountOpeningRemark($rawBopMsg, 'all');
                $trackingStatusMessage = $userFriendlyBop['bilingual'];
            } elseif ($isBatch4) {
                $currentTrackingStage = 'batch4_pending';
                $trackingStatusMessage = 'You are in an upcoming phase. Account processing is in progress. / آپ اگلے مرحلے میں ہیں اور اکاؤنٹ پر کارروائی جاری ہے۔';
            } elseif ($pcrdpverify != null && $pcrdpverify->directorverification == 1) {
                $currentTrackingStage = 'director_verified';
                $trackingStatusMessage = 'Director CRDP verification completed. Card issuance is in progress. / ڈائریکٹر پی سی آر ڈی پی سے تصدیق مکمل ہو چکی ہے۔ کارڈ کے اجرا کا عمل جاری ہے۔';
            } elseif (($pcrdpverify != null && empty($pcrdpverify->directorverification)) || ($bop_responses != null && $bop_responses->responseCode == '200') || !empty($hcAccount->account_no)) {
                $currentTrackingStage = 'bop_completed';
                $trackingStatusMessage = 'BOP account verification completed. Pending Director CRDP verification. / بینک آف پنجاب سے اکاؤنٹ کی تصدیق مکمل ہو چکی ہے۔ ڈائریکٹر پی سی آر ڈی پی کی توثیق کا انتظار ہے۔';
            } elseif ($ddverify != null && in_array(strtolower($ddverify->verified ?? ''), ['approved', 'approve', '1'])) {
                $currentTrackingStage = 'dd_verified';
                $trackingStatusMessage = 'Your application has been approved by the Deputy Director. / ڈپٹی ڈائریکٹر کی جانب سے آپ کی درخواست منظور کر لی گئی ہے۔';
            } elseif ($verifier != null && strtolower($verifier->verification_status ?? '') == 'verified') {
                $currentTrackingStage = 'field_verified';
                $trackingStatusMessage = 'Approval pending from the Deputy Director. / ڈپٹی ڈائریکٹر کی جانب سے منظوری زیرِ التواء ہے۔';
            } elseif ($verifier != null && strtolower($verifier->verification_status) == 'in progress') {
                $currentTrackingStage = 'field_in_progress';
                $trackingStatusMessage = $fieldVerificationMessage;
            } elseif ($dd) {
                // DD has assigned the application to verifier
                $currentTrackingStage = 'dd_assigned';
                $trackingStatusMessage = 'Your application has been assigned to a verifier for verification. The verification process will be completed as soon as possible. / آپ کی درخواست تصدیق کے لیے ویریفائر کو تفویض کر دی گئی ہے۔ تصدیق کا عمل جلد از جلد مکمل کر لیا جائے گا۔';
            } else {
                $currentTrackingStage = 'dd_pending';
                $trackingStatusMessage = 'Your verification is pending due to your application not assigned to verifier. / آپ کی تصدیق کا عمل زیرِ التواء ہے کیونکہ آپ کی درخواست ابھی تک ویریفائر کو تفویض نہیں کی گئی ہے۔';
            }

            // CNIC Expiry Check
            $cnicInfo = DB::table('hc_accounts')
                ->select('cnic_issuedate', 'bvs_status')
                ->where('pwdpinfos_id', $pwdid)
                ->first();

            $cnicExpiryAlert = false;
            $cnicIssueDate = null;
            $cnicExpiryDate = null;
            $daysToExpiry = null;
            if ($cnicInfo && $cnicInfo->cnic_issuedate) {
                try {
                    $cnicIssueDate = Carbon::parse($cnicInfo->cnic_issuedate);
                    $cnicExpiryDate = $cnicIssueDate->copy()->addYears(10);
                    $daysToExpiry = Carbon::now()->diffInDays($cnicExpiryDate, false);
                    if ($daysToExpiry > 0 && $daysToExpiry <= 90) {
                        $cnicExpiryAlert = true;
                    }
                } catch (\Exception $e) {}
            }

            $bvsStatus = $cnicInfo ? $cnicInfo->bvs_status : null;
            $hasActiveInvalidCustomer = ($activeTransError && stripos($activeTransError->message ?? '', 'Invalid Customer Data') !== false);
            $cnicExpired = ($bvsStatus === '12') || $hasActiveInvalidCustomer;

            $notinbatch = ($isBatch4 && $successTransCount == 0);
            $isRejected = ($isDdRejected || $isFieldRejected);
            $rejectionReason = ($pcrdpverify && !empty($pcrdpverify->soft_del) && $pcrdpverify->soft_del != '1') ? $pcrdpverify->soft_del : null;

            // 5 Top Tiles Data:
            $pwdFullName = trim($applicant->firstname . ' ' . ($applicant->lastname ?? ''));
            $isGuardian = ($hcAccount && $hcAccount->beneficiary_status == 'guardian' && !empty($hcAccount->name));
            $guardianName = $isGuardian ? $hcAccount->name : $pwdFullName;
            $guardianCnic = ($isGuardian && !empty($hcAccount->cnic)) ? $hcAccount->cnic : $applicant->cnic;
            $displayPhone = ($hcAccount && !empty($hcAccount->phone)) ? $hcAccount->phone : ($applicant->phone ?? '-');

            $topTiles = [
                'pwd_name'      => $pwdFullName,
                'pwd_cnic'      => $applicant->cnic,
                'guardian_name' => $guardianName,
                'guardian_cnic' => $guardianCnic,
                'phone'         => $displayPhone,
                'is_guardian'   => $isGuardian
            ];

            // Quarterly Payments (credited)
            $quarterlyPayments = collect();
            if (!$notinbatch && ($cardIssued != null || $successTransCount > 0)) {
                $quarterlyPayments = DB::table('hcboptrans_responses')
                    ->join('fund_transactions', 'hcboptrans_responses.pwdpinfos_id', '=', 'fund_transactions.pwdpinfos_id')
                    ->join('hc_accounts', 'hcboptrans_responses.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
                    ->where('hcboptrans_responses.pwdpinfos_id', $pwdid)
                    ->where('hcboptrans_responses.responseCode', 200)
                    ->select(
                        'fund_transactions.transfer_amount as amount',
                        DB::raw('DATE(hcboptrans_responses.created_at) as transaction_date'),
                        'hc_accounts.batch_no as batch_no'
                    )
                    ->where(function ($q) {
                        $q->whereIn('hc_accounts.batch_no', ['Batch-1', 'Batch-2', 'Batch-3', 'Batch-3-B', 'Batch-3-Blocked', 'Batch-3-B-blocked', 'Batch-4', 'Batch-5', 'Batch-6', 'Batch-8'])
                          ->orWhere('hc_accounts.batch_no', 'like', '%Blocked%')
                          ->orWhere('hc_accounts.batch_no', 'like', 'Batch-%');
                    })
                    ->orderBy('hcboptrans_responses.created_at', 'asc')
                    ->get()
                    ->map(function ($payment, $index) {
                        $payment->quarter_no = $index + 1;
                        return $payment;
                    });
            }

            // Quarterly Debits
            $quarterlyDebits = collect();
            if (!$notinbatch && $hcAccount && !empty($hcAccount->account_no)) {
                try {
                    $debitRows = DB::select("
                        SELECT 
                            transferamount AS amount,
                            DATE(created_at) AS transaction_date
                        FROM account_transactions
                        WHERE Accountnumber COLLATE utf8mb4_unicode_ci = :account_no
                          AND Accountnumber COLLATE utf8mb4_unicode_ci NOT IN (
                              SELECT account_no COLLATE utf8mb4_unicode_ci
                              FROM decredits_by_BLB
                              WHERE account_no IS NOT NULL
                          )
                          AND (
                              transactiontype = 'debit'
                              OR transaction_code IN ('ACW', 'CHW')
                          )
                          AND (
                              transaction_code != 'BLB'
                              OR transaction_code IS NULL
                          )
                        ORDER BY created_at ASC
                    ", ['account_no' => $hcAccount->account_no]);

                    $quarterlyDebits = collect($debitRows)->map(function ($debit, $index) use ($accountBatch) {
                        $debit->quarter_no = $index + 1;
                        $debit->batch_no = $accountBatch ?? '-';
                        return $debit;
                    });
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning('Quarterly debits fetch issue: ' . $e->getMessage());
                    try {
                        $debitRows = DB::select("
                            SELECT 
                                transferamount AS amount,
                                DATE(created_at) AS transaction_date
                            FROM account_transactions
                            WHERE Accountnumber COLLATE utf8mb4_unicode_ci = :account_no
                              AND (
                                  transactiontype = 'debit'
                                  OR transaction_code IN ('ACW', 'CHW')
                              )
                              AND (
                                  transaction_code != 'BLB'
                                  OR transaction_code IS NULL
                              )
                            ORDER BY created_at ASC
                        ", ['account_no' => $hcAccount->account_no]);

                        $quarterlyDebits = collect($debitRows)->map(function ($debit, $index) use ($accountBatch) {
                            $debit->quarter_no = $index + 1;
                            $debit->batch_no = $accountBatch ?? '-';
                            return $debit;
                        });
                    } catch (\Throwable $fallbackErr) {
                        $quarterlyDebits = collect();
                    }
                }
            }

            // Complaints
            try {
                $response = Http::withoutVerifying()->timeout(2)->get('https://complaint-swbm-mis.punjab.gov.pk/api/complaintdetails/' . $request->cnic);
                $complains = $response->successful() ? $response->json() : [];
            } catch (\Throwable $e) {
                $complains = [];
            }

            return view('Himmatcard.himmatcardtracking', compact(
                'dd',
                'verifier',
                'ddverify',
                'pcrdpverify',
                'hcAccount',
                'bop_responses',
                'cardIssued',
                'complains',
                'cnic',
                'pwdid',
                'quarterlyPayments',
                'quarterlyDebits',
                'notinbatch',
                'isRejected',
                'cnicExpired',
                'rejectionReason',
                'cnicExpiryAlert',
                'cnicIssueDate',
                'cnicExpiryDate',
                'daysToExpiry',
                'topTiles',
                'latestSuccessDate',
                'activeTransError',
                'latestTransIsSuccess',
                'latestTransIsError',
                'accountOpeningMessage',
                'transactionStatusMessage',
                'successTransCount',
                'trackingStatusMessage',
                'currentTrackingStage',
                'fieldVerificationMessage',
                'fieldVerificationRemarkEn',
                'fieldVerificationRemarkUr',
                'ddVerificationRemarkEn',
                'ddVerificationRemarkUr',
                'ddVerificationMessage',
                'accountBatch',
                'batch4AccountOpen',
                'accountOpeningSolution',
                'accountOpeningStatus',
                'bopRemarks',
                'transactionRemarks',
                'transError',
                'transErrors',
                'transErrorNumber',
                'transErrorDate',
                'transErrorMessage',
                'transErrorMeaning',
                'transErrorSolution',
                'hcbopReg',
                'hcbopRegRemarks',
                'hcbopRegRemarksStr',
                'blockReasonName',
                'blockReasonUrdu',
                'isBopBlocked',
                'hcbopHasError',
                'isOldAccountBlocked',
                'isPushedForNewAccount',
                'isAccountOpenAndActive',
                'isPermanentBlocked',
                'hcbopOld'
            ));
        }

        return redirect()->back()->with('error', 'Please enter a CNIC number.');
    }



    // public function himmatcardverification(Request $request)
    // {
    //     if ($request->cnic != null) {
    //         $pwdid = DB::table('pwdpinfos')->select('id')->where('cnic', $request->cnic)->first();
    //         if ($pwdid == null) {
    //             return redirect()->back()->with('error', 'You are not registered as PWD.');
    //         }

    //         $pwdid = $pwdid->id;

    //         $himmatid = DB::table("assessmentreports")->select('id', 'adate', 'fittowork')->where('pwdpinfos_id', $pwdid)->first();
    //         $pmtscore = DB::table("pwdpinfos")->where('id', $pwdid)->value('pmtscore');
    //         $himmatcard = DB::table('himmatcards')->where('pwdpinfos_id', $pwdid)->exists();

    //         if ($himmatid == null) {
    //             return redirect()->back()->with('error', 'You are not eligible. Your certificate is in progress.');
    //         } elseif ($himmatid->fittowork != 'No') {
    //             return redirect()->back()->with('error', 'Himmat Card is only for people who are Not Fit to Work.');
    //         } elseif ($himmatcard == false) {
    //             return redirect()->back()->with([
    //                 'error' => 'You are not eligible for current batch.',
    //                 'desc' => 'We are issuing Himmat Cards to those registered before 2024-08-14. Those registered after this date are not eligible currently. We will issue cards to those registered after this date as well, and work on this is in progress.'
    //             ]);
    //         }

    //         $concession = DB::table("pwdconcessions")
    //             ->where('pwdpinfos_id', $pwdid)
    //             ->whereNotIn('servicename', ['DRTC', 'Bait-ul-Maal'])
    //             ->get();

    //         if ($concession->isNotEmpty()) {
    //             $pwdname = DB::table('pwdpinfos')->select('firstname', 'lastname')->where('id', $concession[0]->pwdpinfos_id)->first();
    //             return view('Himmatcard.concessions', compact('pwdname', 'concession'));
    //         }

    //         if ($himmatcard) {
    //             $dd = DB::table('himmatcards')->where('pwdpinfos_id', $pwdid)->where('assigned_to', '!=', null)->exists();
    //             $verifier = DB::table('hc_verifier')->where('pwdpinfos_id', $pwdid)->select('verification_status')->first();
    //             $ddverify = DB::table('himmatcards')->select('verified')->where('pwdpinfos_id', $pwdid)->first();
    //             $pcrdpverify = DB::table('hc_accounts')->select('directorverification', 'id', 'cardstatus', 'batch_no', 'trans_issues', 'soft_del')->where('pwdpinfos_id', $pwdid)->first();
    //             $bop_responses = DB::table('hcbop_responses')->where('hcbop_responses.responseCode', 200)->where('pwdpinfos_id', $pwdid)->first();
    //             $cardIssued = DB::table('hcboptrans_responses')->where('hcboptrans_responses.responseCode', 200)->where('pwdpinfos_id', $pwdid)->first();

    //             $isBatch3 = ($pcrdpverify && $pcrdpverify->batch_no == 'Batch-4');

    //             // Define the transaction issues that indicate rejection
    //             $rejectedTransIssues = ['t1', 't2', 't3', 't4']; // Add more transaction issues if needed

    //             // Check if the application is rejected based on trans_issues or PMT score
    //             $isRejected = ($pcrdpverify && in_array($pcrdpverify->trans_issues, $rejectedTransIssues)) ||
    //                           ($pmtscore == 'Cnic does not exits' && $himmatcard && $pcrdpverify && in_array($pcrdpverify->trans_issues, $rejectedTransIssues));

    //             // Determine the rejection reason
    //             $rejectionReason = null;
    //             if ($pcrdpverify && in_array($pcrdpverify->trans_issues, $rejectedTransIssues)) {
    //                 $rejectionReason = $pcrdpverify->soft_del ?? 'No reason provided.';
    //             } elseif ($pmtscore == 'Cnic does not exits') {
    //                 $rejectionReason = 'CNIC not found in PMT score database.';
    //             }

    //             // Fetch quarterly payments for all cases except Batch-3
    //             $quarterlyPayments = collect();
    //             if (!$isBatch3) {
    //                 $quarterlyPayments = DB::table('hcboptrans_responses')
    //                     ->join('fund_transactions', 'hcboptrans_responses.pwdpinfos_id', '=', 'fund_transactions.pwdpinfos_id')
    //                     ->join('hc_accounts', 'hcboptrans_responses.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
    //                     ->where('hcboptrans_responses.pwdpinfos_id', $pwdid)
    //                     ->where('hcboptrans_responses.responseCode', 200)
    //                     ->whereNotIn('hc_accounts.batch_no', ['Batch-4'])
    //                     ->select(
    //                         'fund_transactions.transfer_amount as amount',
    //                         DB::raw('DATE(hcboptrans_responses.created_at) as transaction_date'),
    //                         'hc_accounts.batch_no as batch_no'
    //                     )
    //                     ->whereIn('hc_accounts.batch_no', ['Batch-1', 'Batch-2', 'Batch-3'])
    //                     ->orderBy('hcboptrans_responses.created_at', 'asc')
    //                     ->get();

    //                 $quarterlyPayments = $quarterlyPayments->map(function ($payment, $index) {
    //                     $payment->quarter_no = $index + 1;
    //                     return $payment;
    //                 });
    //             }

    //             $response = Http::get('https://complaint-swbm-mis.punjab.gov.pk/api/complaintdetails/' . $request->cnic);
    //             $complains = $response->successful() ? $response->json() : [];

    //             $cnic = $request->cnic;

    //             return view('Himmatcard.himmatcardtracking', compact(
    //                 'dd',
    //                 'verifier',
    //                 'ddverify',
    //                 'pcrdpverify',
    //                 'bop_responses',
    //                 'cardIssued',
    //                 'complains',
    //                 'cnic',
    //                 'pwdid',
    //                 'quarterlyPayments',
    //                 'isBatch3',
    //                 'isRejected',
    //                 'rejectionReason'
    //             ));
    //         }

    //         return redirect()->back()->with('error', 'You are not eligible for current batch.');
    //     }
    // }



public function showStatus(Request $request, $cnic)
{
    $request->merge(['cnic' => preg_replace('/\D/', '', $cnic)]);
    return $this->himmatcardverification($request);
}

public function showConcessionDetails(Request $request, $cnic)
{
    $rawCnic = trim((string)$cnic);
    $cleanCnic = preg_replace('/[^0-9]/', '', $rawCnic);
    $dashedCnic = '';
    if (strlen($cleanCnic) === 13) {
        $dashedCnic = substr($cleanCnic, 0, 5) . '-' . substr($cleanCnic, 5, 7) . '-' . substr($cleanCnic, 12, 1);
    }

    $applicant = DB::table('pwdpinfos')
        ->where(function ($q) use ($rawCnic, $cleanCnic, $dashedCnic) {
            $q->where('cnic', $rawCnic);
            if (!empty($cleanCnic)) {
                $q->orWhere('cnic', $cleanCnic);
            }
            if (!empty($dashedCnic)) {
                $q->orWhere('cnic', $dashedCnic);
            }
        })
        ->first();

    $pwdid = $applicant ? $applicant->id : 0;
    $pwdname = $applicant ? ($applicant->firstname . ' ' . $applicant->lastname) : 'PWD Applicant';

    $concession = DB::table("pwdconcessions")
        ->where('pwdpinfos_id', $pwdid)
        ->whereNotIn('servicename', ['DRTC', 'Bait-ul-Maal'])
        ->get();

    $concessionCnic = DB::table('pwdconcessioncnic')
        ->where(function ($q) use ($rawCnic, $cleanCnic, $dashedCnic) {
            $q->where('CNIC', $rawCnic);
            if (!empty($cleanCnic)) {
                $q->orWhere('CNIC', $cleanCnic);
            }
            if (!empty($dashedCnic)) {
                $q->orWhere('CNIC', $dashedCnic);
            }
        })
        ->first();

    $departmentBenefits = [];
    if ($concessionCnic != null) {
        if (isset($concessionCnic->bisp) && $concessionCnic->bisp == 2) {
            $departmentBenefits[] = [
                'department' => 'Benazir Income Support Programme (BISP)',
                'servicename' => 'Benazir Kafalat Programme',
                'detail' => 'Active Beneficiary of BISP / Benazir Kafalat Financial Assistance',
                'fund' => '10500',
                'applied_date' => null,
                'status' => 'Active Aid'
            ];
        }
        if (isset($concessionCnic->zakat) && $concessionCnic->zakat == 1) {
            $departmentBenefits[] = [
                'department' => 'Zakat & Ushr Department Punjab',
                'servicename' => 'Guzara Allowance / Zakat Fund',
                'detail' => 'Regular Financial Assistance from Provincial Zakat Fund',
                'fund' => null,
                'applied_date' => null,
                'status' => 'Active Aid'
            ];
        }
        if (isset($concessionCnic->pespa) && $concessionCnic->pespa == 1) {
            $departmentBenefits[] = [
                'department' => 'Punjab Social Protection Authority (PSPA / PESPA)',
                'servicename' => 'Social Protection / Humqadam / Khidmat Card',
                'detail' => 'Financial Stipend from Punjab Social Protection Authority',
                'fund' => null,
                'applied_date' => null,
                'status' => 'Active Aid'
            ];
        }
        if (isset($concessionCnic->bm) && $concessionCnic->bm == 1) {
            $departmentBenefits[] = [
                'department' => 'Pakistan Bait-ul-Maal (PBM)',
                'servicename' => 'Special Financial Assistance / Wheelchair & Stipend',
                'detail' => 'Financial Aid / Rehabilitation Benefit from Bait-ul-Maal',
                'fund' => null,
                'applied_date' => null,
                'status' => 'Active Aid'
            ];
        }
        if (isset($concessionCnic->drtc) && $concessionCnic->drtc == 1) {
            $departmentBenefits[] = [
                'department' => 'Disabled Persons Rehabilitation Centre (DRTC)',
                'servicename' => 'Vocational Training Stipend & Rehabilitation',
                'detail' => 'Monthly / Quarterly Training Allowance from DRTC',
                'fund' => null,
                'applied_date' => null,
                'status' => 'Active Aid'
            ];
        }
        if (isset($concessionCnic->job) && $concessionCnic->job == 2) {
            $departmentBenefits[] = [
                'department' => 'Public / Private Sector',
                'servicename' => 'Employment / Job (ملازمت)',
                'detail' => 'Employed (Salary / Income)',
                'fund' => null,
                'applied_date' => null,
                'status' => 'Active Employment'
            ];
        }
    }

    try {
        $compResponse = Http::timeout(5)->get('https://complaint-swbm-mis.punjab.gov.pk/api/complaintdetails/' . $cleanCnic);
        $complains = $compResponse->successful() ? $compResponse->json() : [];
    } catch (\Exception $e) {
        $complains = [];
    }

    $concessionReason = 'You are already taking fund from one of these departments. Unfortunately, you cannot avail facility of Himmat Card. / آپ پہلے سے ان میں سے کسی ایک محکمے سے مالی امداد حاصل کر رہے ہیں، اس لیے ہمت کارڈ کی سہولت میسر نہیں ہے۔';

    return view('Himmatcard.concessions', compact('concession', 'pwdname', 'departmentBenefits', 'rawCnic', 'cleanCnic', 'dashedCnic', 'complains', 'concessionReason'));
}

    public function ddverify(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'selectedUsers' => 'required',
        ]);

        $users = json_decode($request->selectedUsers);
        $currentDate = Carbon::now();
        $date =  $currentDate->toDateString();

        foreach ($users as $key => $use) {
            $data = HimmatCard::where('id', $use)->first();
            $data->verified = 'approved';
            $data->verified_date = $date;
            $data->update();
        }
        return redirect()->back()->with('message', "PWDs Verified Successfully.");
    }
    public function assignverifiertest()
    {
        $district = auth()->user()->district;
        $data = DB::select("SELECT
        pwdpinfos.id,
        pwdpinfos.phone,
        pwdpinfos.gender,
        pwdpinfos.paddress,
        pwdpinfos.tehsil,
        btehsils.name as tname,
        assessmentreports.adistrict,
        pwdpinfos.firstname,
        pwdpinfos.lastname,
        pwdpinfos.cnic,
        mboards.name as bname,
        mboards.id as mid,
        assessmentreports.regnum,
        assessmentreports.fittowork,
        pwdpinfos.pmtscore
        CASE
            WHEN pwdpinfos.updated_status = '1' OR users.appphone IS NOT NULL OR users.apptaddress IS NOT NULL OR users.appimage IS NOT NULL
            THEN 1
            When pwdpinfos.phone in (SELECT phone from duplicate_phones)
            THEN 2
            When assessmentreports.regnum in (SELECT regnum from duplicate_pcrdp)
            THEN 3
            When pwdpinfos.cnic in (SELECT cnic from duplicate_cnic)
            THEN 4

            ELSE 5

            END AS priority
        FROM
            pwdpinfos
        LEFT JOIN
            users ON users.id = pwdpinfos.user_id
        LEFT JOIN
            assessmentreports ON pwdpinfos.id = assessmentreports.pwdpinfos_id
        LEFT JOIN
            mboards ON mboards.id = assessmentreports.aboard
        LEFT JOIN
            btehsils  ON btehsils.id = pwdpinfos.tehsil
        WHERE
            assessmentreports.fittowork LIKE 'No'
            AND pwdpinfos.pmtscore < '38'
            AND pwdpinfos.cnic NOT IN (
                SELECT cnic FROM pwdconcessions
                WHERE servicename  IN ('ZAKAT', 'kafalat programe', 'Job', 'Ham Qadam')
            )
            AND pwdpinfos.cnic IN (
                SELECT cnic FROM pwdconcessioncnic
            )
            AND pwdpinfos.id  IN (
                    SELECT pwdpinfos_id FROM himmatcards WHERE assigned_to IS NULL
                )
            AND pwdpinfos.cnic = '$cnic'");

        $verifiers = DB::table('users')
            ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
            ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
            ->where('roles.name', 'verifier')
            ->where('users.district', auth()->user()->district)
            ->select('users.*')
            ->get();
        return view('Himmatcard.DD.assignverifiertest', compact('data', 'verifiers'));
    }
    public function verifierassignedtest(Request $request)
    {

        // dd($request->all());
        $request->validate([
            'selectVerifier' => 'required',
            'selectedUsers' => 'required',
            'board' => 'required',
            'batch' => 'required',
            'fittowork' => 'required',
            'pmtscore' => 'required',
        ]);


        $applicants = json_decode($request->selectedUsers);
        $board = json_decode($request->board);
        $tehsil = json_decode($request->tehsil);
        $fittowork = json_decode($request->fittowork);
        $pmtscore = json_decode($request->pmtscore);
        $currentDate = Carbon::now();
        $date =  $currentDate->toDateString();

        foreach ($applicants as $key => $user) {

            HimmatCard::updateOrCreate(['pwdpinfos_id' => $user], [
                'assigned_to' => $request->selectVerifier,
                'assign_date' => $date,
                'pwdpinfos_id' => $user,
                'district' => auth()->user()->district,
                'board' => $board[$key],
                'batch_no' => 'Batch-' . $request->batch,
                'tehsil' => $tehsil[$key],
                'fittowork' => $fittowork[$key],
                'pmt_score' => $pmtscore[$key],
            ]);
        }
        return redirect()->back()->with("message", "Applications Assigned Successfuly");
    }

    public function migratepwd(Request $request)
    {

        $request->validate([
            'hid' => 'required',
            'migratedistrict' => 'required',
        ]);
        $currentDate = Carbon::now();
        $date =  $currentDate->toDateString();
        $himmat = HimmatCard::find($request->hid);
        $data = HimmatCard::find($request->hid)->update([
            'assigned_to' => null,
            'assign_date' => null,
            'district' => $request->migratedistrict,
            'migfrom_district' => $himmat->district,
            'migrated_date' => $date,
        ]);
        if ($request->has('hc_verifier')) {
            $hcverifer = DB::table('hc_verifier')->where('himmat_id', $request->hid)->first();
            if ($hcverifer) {
                $data = HimmatVerifications::where('himmat_id', $request->hid)->delete();
            }
            return redirect()->back()->with('message', 'Application Migrated Successfully.');
        }



        return redirect('/DD/reassign-verifiers')->with('message', 'Application Migrated Successfully.');
    }

    public function loadupdateinfo($id)
    {
        $pwdpinfos = DB::select("SELECT *,updateddetails.id
                from updateddetails left join pwdpinfos on pwdpinfos.id = updateddetails.pwdpinfo_id
                left join pwdpedus on pwdpedus.pwdpinfos_id = updateddetails.pwdpinfo_id
                left join pwdpfiles on pwdpfiles.pwdpinfos_id = updateddetails.pwdpinfo_id
                where pwdpinfo_id = '$id' and updateddetails.approval is null and updateddetails.appdata = '5'");


        return view('Himmatcard.DD.updateinformation', compact('pwdpinfos', 'id'));
    }

    public function updateverifierstatus(Request $request, $id)
    {
        $request->validate([
            'verifier_status' => 'required',
        ]);

        $data = HimmatVerifications::where('pwdpinfos_id', $id)->update(['verification_status' => $request->verifier_status]);


        return redirect('/DD/verified-applications/1/4/0');
    }

    public function updateinfo($id, $flag)
    {

        $pwdpinfos = DB::select("SELECT *,users.cnic as ucnic from updateddetails left join pwdpinfos on updateddetails.pwdpinfo_id = pwdpinfos.id left join users on users.id =  pwdpinfos.user_id where updateddetails.id = '$id'")[0];

        if ($flag == 1) {
            $crms = DB::getSchemaBuilder()->getColumnListing('users');
            $columns =  DB::getSchemaBuilder()->getColumnListing('pwdpinfos');
            $shouldRefreshPmt = false;
            $colum =  DB::getSchemaBuilder()->getColumnListing('pwdpfiles');


            if ($pwdpinfos->cnicf_attach != null && $pwdpinfos->cnicb_attach != null) {
                File::copy(public_path('uploads/temporary/' . $pwdpinfos->cnicf_attach), public_path('uploadfiles/cnic/' . $pwdpinfos->cnicf_attach));

                File::copy(public_path('uploads/temporary/' . $pwdpinfos->cnicb_attach), public_path('uploadfiles/cnic/' . $pwdpinfos->cnicb_attach));

                Pwdpfile::updateOrCreate(
                    ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                    [
                        "imagecnicf" => $pwdpinfos->cnicf_attach,
                        "imagecnicb" => $pwdpinfos->cnicb_attach,
                    ]
                );
            }

            if ($pwdpinfos->bform_attach) {
                File::copy(public_path('uploads/temporary/' . $pwdpinfos->bform_attach), public_path('uploadfiles/bform/' . $pwdpinfos->bform_attach));


                Pwdpfile::updateOrCreate(
                    ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                    [
                        "certifile" => $pwdpinfos->bform_attach,
                    ]
                );
            }



            foreach ($crms as $column) {
                if ($column == $pwdpinfos->field_name) {
                    if ($column == 'crms') {
                        User::updateOrCreate(['id' => $pwdpinfos->user_id], [
                            $column => $pwdpinfos->field_newvalue,
                        ]);
                    }

                    if ($column == 'cnic') {
                        if ($pwdpinfos->field_newvalue === '' || $pwdpinfos->field_newvalue == NULL) {
                            return redirect()->back()->with('Error', 'The CNIC Field can`t be Null.');
                        } else {
                            $exists = DB::select("SELECT count(id) as count from users where cnic  = '$pwdpinfos->field_newvalue'")[0]->count;

                            if ($exists > 0) {
                                return redirect()->back()->with('Error', 'This CNIC Is Already Registered In DPMIS.');
                            }
                            User::updateOrCreate(['id' => $pwdpinfos->user_id], [
                                $column => $pwdpinfos->field_newvalue,
                                'crms' => null
                            ]);
                        }
                    }
                }
            }

            if ($pwdpinfos->ucnic != null) {
                Pwdpinfo::updateOrCreate(['id' => $pwdpinfos->pwdpinfo_id], [
                    'cnic' => $pwdpinfos->ucnic,

                ]);
                $shouldRefreshPmt = true;
            } else if ($pwdpinfos->crms != null && $pwdpinfos->ucnic == null) {
                $d = Pwdpinfo::updateOrCreate(['id' => $pwdpinfos->pwdpinfo_id], [
                    'cnic' => $pwdpinfos->crms,
                ]);
                $shouldRefreshPmt = true;
            }

            foreach ($columns as $column) {
                if ($column == $pwdpinfos->field_name) {
                    Pwdpinfo::updateOrCreate(
                        ['id' => $pwdpinfos->pwdpinfo_id],
                        [
                            $column => $pwdpinfos->field_newvalue,
                        ]
                    );
                    if ($column == 'cnic') {
                        $shouldRefreshPmt = true;
                    }
                }
            }


            Updateddetail::updateOrCreate(
                ['id'  => $id],
                [
                    'approval' => '1'
                ]
            );
            Pwdpinfo::updateOrCreate(
                ['id' => $pwdpinfos->pwdpinfo_id],
                [
                    'updated_status' => '1'
                ]
            );
            if (!empty($shouldRefreshPmt)) {
                app(BispPmtService::class)->refreshPwdpinfoPmtScore($pwdpinfos->pwdpinfo_id);
            }
        } elseif ($flag == 0) {
            Updateddetail::updateOrCreate(
                ['id' => $id],
                [
                    'approval' => '0'
                ]
            );
        }
        return redirect()->back();
    }
    // public function ddverifiedapplications()
    // {

    //     $district = auth()->user()->district;
    //     $data = DB::Select("SELECT pwdpinfos.id,pwdpinfos.cnic,himmatcards.id as hid,pwdpinfos.firstname,pwdpinfos.lastname,mboards.name,users.name as uname,hc_verifier.verification_status,status_remarks,himmat_id,himmatcards.verified,himmatcards.verified_date from hc_verifier left join pwdpinfos on pwdpinfos.id = hc_verifier.pwdpinfos_id left join himmatcards on himmatcards.id = hc_verifier.himmat_id left join users on users.id = himmatcards.assigned_to left join mboards on mboards.id = hc_verifier.board where himmatcards.district = '$district' and verification_status is not null and himmatcards.verified is not  null");

    //     return view('Himmatcard.DD.ddverified', compact('data'));
    // }

    public function ddverifiedapplications()
    {
        $district = Auth::user()->district;
        $data = DB::select("
            SELECT
                pwdpinfos.id,
                pwdpinfos.cnic,
                himmatcards.id as hid,
                pwdpinfos.firstname,
                pwdpinfos.lastname,
                mboards.name,
                users.name as uname,
                hc_verifier.verification_status,
                hc_verifier.status_remarks,
                hc_verifier.himmat_id,
                himmatcards.verified,
                himmatcards.verified_date,
                bdistricts.name as district_name,
                btehsils.name as tehsil_name
            FROM hc_verifier
            LEFT JOIN pwdpinfos ON pwdpinfos.id = hc_verifier.pwdpinfos_id
            LEFT JOIN himmatcards ON himmatcards.id = hc_verifier.himmat_id
            LEFT JOIN users ON users.id = himmatcards.assigned_to
            LEFT JOIN mboards ON mboards.id = hc_verifier.board
            LEFT JOIN bdistricts ON bdistricts.id = pwdpinfos.district
            LEFT JOIN btehsils ON btehsils.id = pwdpinfos.tehsil
            WHERE himmatcards.district = ?
            AND hc_verifier.verification_status IS NOT NULL
            AND himmatcards.verified IS NOT NULL
        ", [$district]);

        return view('Himmatcard.DD.ddverified', compact('data'));
    }

    public function verifiedByverifier()
    {

        return view('Director.pwdVerifiedbyVerifier');
    }
    public function BopPushedPwds()
    {
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://dpmis.punjab.gov.pk/api/hc/HimmatCardStats',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'secret: HC@$!t&)'
            ),
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        $dataArray = json_decode($response, true);

        $excelData = isset($dataArray['dataSharedWithBop_HC']['dataSharedWithExcel_HC']) ? $dataArray['dataSharedWithBop_HC']['dataSharedWithExcel_HC'] : [];
        $apiData = isset($dataArray['dataSharedWithBop_HC']['dataSharedWithApi_HC']) ? $dataArray['dataSharedWithBop_HC']['dataSharedWithApi_HC'] : [];
        $directorData = isset($dataArray['dataSharedWithBop_HC']['dataSharedByDirectorPCRDP_HC']) ? $dataArray['dataSharedWithBop_HC']['dataSharedByDirectorPCRDP_HC'] : [];

        // Create a map to store data by date
        $dataByDate = [];

        // Helper function to convert dates to the same format
        function convertDate($dateStr)
        {
            return Carbon::createFromFormat('d-m-Y', $dateStr)->format('Y-m-d');
        }

        // Populate the map with Excel data
        foreach ($excelData as $item) {
            $date = convertDate($item['date']);
            $dataByDate[$date]['Excel'] = $item['data'];
        }

        // Populate the map with API data
        foreach ($apiData as $item) {
            $date = $item['date'];
            $dataByDate[$date]['API'] = $item['data'];
        }

        // Populate the map with Director data
        foreach ($directorData as $item) {
            $date = $item['date'];
            $dataByDate[$date]['Director'] = $item['data'];
        }

        // Fill in missing data with zeros
        foreach ($dataByDate as $date => $data) {
            $dataByDate[$date]['Excel'] = $data['Excel'] ?? 0;
            $dataByDate[$date]['API'] = $data['API'] ?? 0;
            $dataByDate[$date]['Director'] = $data['Director'] ?? 0;
        }

        // Convert the map to a sorted array
        krsort($dataByDate);

        // Prepare data for the view
        $dates = array_keys($dataByDate);
        $excelValues = array_column($dataByDate, 'Excel');
        $apiValues = array_column($dataByDate, 'API');
        $directorValues = array_column($dataByDate, 'Director');

        $chartData = [
            'labels' => $dates,
            'datasets' => [
                [
                    'label' => 'Excel',
                    'data' => $excelValues,
                    'backgroundColor' => 'rgba(54, 162, 235, 0.2)',
                    'borderColor' => 'rgba(54, 162, 235, 1)',
                    'borderWidth' => 1
                ],
                [
                    'label' => 'API',
                    'data' => $apiValues,
                    'backgroundColor' => 'rgba(75, 192, 192, 0.2)',
                    'borderColor' => 'rgba(75, 192, 192, 1)',
                    'borderWidth' => 1
                ],
                [
                    'label' => 'Director',
                    'data' => $directorValues,
                    'backgroundColor' => 'rgba(255, 159, 64, 0.2)',
                    'borderColor' => 'rgba(255, 159, 64, 1)',
                    'borderWidth' => 1
                ]
            ]
        ];
        // Prepare data for the view
        $appData = [];
        foreach ($dataByDate as $date => $data) {
            $appData[] = [
                'CombinedDates' => $date,
                'Excel'     => $data['Excel'],
                'API'       => $data['API'],
                'Director'  => $data['Director'],
            ];
        }

        return view('Himmatcard.Director.BopPushedPwds', compact('appData', 'chartData'));
    }
    public function BopTopUpPwds()
    {
        // Execute the SQL query
        $result = DB::select("SELECT DATE(hcboptrans_responses.created_at) as date, COUNT(DISTINCT hcboptrans_responses.pwdpinfos_id) as data
        FROM hcbop_topups
        JOIN hcboptrans_responses on hcboptrans_responses.pwdpinfos_id = hcbop_topups.pwdpinfos_id
        WHERE responseCode = 200
        GROUP BY DATE(hcboptrans_responses.created_at)");

        // Format the result
        $dataShareBOPExcel = [];
        foreach ($result as $row) {
            $date = date('d-m-Y', strtotime($row->date));
            $dataShareBOPExcel[] = [
                'date' => $date,
                'data' => $row->data,
            ];
        }
        $dataSharedWithBop_HC = ["dataSharedWithExcel_HC" => $dataShareBOPExcel];
        // Create a map to store data by date
        $dataByDate = [];

        // Helper function to convert dates to the same format
        function convertDate($dateStr)
        {
            return Carbon::createFromFormat('d-m-Y', $dateStr)->format('Y-m-d');
        }

        // Populate the map with Excel data
        foreach ($dataShareBOPExcel as $item) {
            $date = convertDate($item['date']);
            $dataByDate[$date]['Excel'] = $item['data'];
        }

        // Fill in missing data with zeros
        foreach ($dataByDate as $date => $data) {
            $dataByDate[$date]['Excel'] = $data['Excel'] ?? 0;
        }

        // Convert the map to a sorted array
        krsort($dataByDate);

        // Prepare data for the view
        $appData = [];
        foreach ($dataByDate as $date => $data) {
            $appData[] = [
                'CombinedDates' => $date,
                'Excel' => $data['Excel'],
            ];
        }
        return view('Himmatcard.Director.BopTopupPwds', compact('appData'));
    }
    public function CMDashboard()
    {
        return view('Himmatcard.Director.CMDashboard');
    }
    public function distributedcards(Request $request)
    {
        // Get current date and the start date
        // $currentDate = new \DateTime();
        // $startDate = (clone $currentDate)->modify('-6 days'); // Get 6 days back for a total of 7 days

        // Check if a custom start date is provided via request
        // if ($request->has('start_date')) {
        //     $startDate = new \DateTime($request->input('start_date'));
        // }

        // Create an array of dates from start date to current date
        // $dateRange = [];
        // while ($startDate <= $currentDate) {
        //     $dateRange[] = $startDate->format('Y-m-d');
        //     $startDate->modify('+1 day');
        // }

        // Prepare dynamic SQL parts for each date
        // $dateSqlParts = [];
        // foreach ($dateRange as $date) {
        //     $alias = str_replace('-', '_', $date); // Use the date as a valid SQL alias
        //     $dateSqlParts[] = "
        //         COUNT(CASE
        //             WHEN hcbop_topups.director_verification = '1'
        //                 AND hc_accounts.bvs = 'yes'
        //                 AND hc_accounts.camp_date LIKE '{$date}%'
        //                 AND hcboptrans_responses.responseCode = 200
        //             THEN hcbop_topups.pwdpinfos_id
        //         END) AS total_topup_pushed_{$alias}";
        // }

        // Combine SQL parts into the main query
        // $dynamicSql = implode(",\n", $dateSqlParts);
        $results = DB::select("
           WITH valid_ids AS (
    SELECT DISTINCT pwdpinfos_id
    FROM hcboptrans_responses
),
funded_ids AS (
    SELECT DISTINCT pwdpinfos_id
    FROM fund_transactions
)

SELECT
    bd.name AS district,

    -- Total accounts for both batches
    COUNT(CASE
        WHEN a.card_no = 'yes' AND a.account_no IS NOT NULL AND v.pwdpinfos_id IS NOT NULL
        THEN a.id
    END) AS total_accounts,

    -- Only count account_no if pwdpinfos_id exists in fund_transactions
    COUNT(CASE
        WHEN a.account_no IS NOT NULL AND f.pwdpinfos_id IS NOT NULL
        THEN a.account_no
    END) AS account_numbers,

    -- Daily counts
    COUNT(CASE WHEN a.card_no = 'yes' AND a.account_no IS NOT NULL AND DATE(a.camp_date) = CURDATE() - INTERVAL 6 DAY AND v.pwdpinfos_id IS NOT NULL THEN a.id END) AS day_6,
    DATE_FORMAT(CURDATE() - INTERVAL 6 DAY, '%W') AS day_6_name,

    COUNT(CASE WHEN a.card_no = 'yes' AND a.account_no IS NOT NULL AND DATE(a.camp_date) = CURDATE() - INTERVAL 5 DAY AND v.pwdpinfos_id IS NOT NULL THEN a.id END) AS day_5,
    DATE_FORMAT(CURDATE() - INTERVAL 5 DAY, '%W') AS day_5_name,

    COUNT(CASE WHEN a.card_no = 'yes' AND a.account_no IS NOT NULL AND DATE(a.camp_date) = CURDATE() - INTERVAL 4 DAY AND v.pwdpinfos_id IS NOT NULL THEN a.id END) AS day_4,
    DATE_FORMAT(CURDATE() - INTERVAL 4 DAY, '%W') AS day_4_name,

    COUNT(CASE WHEN a.card_no = 'yes' AND a.account_no IS NOT NULL AND DATE(a.camp_date) = CURDATE() - INTERVAL 3 DAY AND v.pwdpinfos_id IS NOT NULL THEN a.id END) AS day_3,
    DATE_FORMAT(CURDATE() - INTERVAL 3 DAY, '%W') AS day_3_name,

    COUNT(CASE WHEN a.card_no = 'yes' AND a.account_no IS NOT NULL AND DATE(a.camp_date) = CURDATE() - INTERVAL 2 DAY AND v.pwdpinfos_id IS NOT NULL THEN a.id END) AS day_2,
    DATE_FORMAT(CURDATE() - INTERVAL 2 DAY, '%W') AS day_2_name,

    COUNT(CASE WHEN a.card_no = 'yes' AND a.account_no IS NOT NULL AND DATE(a.camp_date) = CURDATE() - INTERVAL 1 DAY AND v.pwdpinfos_id IS NOT NULL THEN a.id END) AS day_1,
    DATE_FORMAT(CURDATE() - INTERVAL 1 DAY, '%W') AS day_1_name,

    COUNT(CASE WHEN a.card_no = 'yes' AND a.account_no IS NOT NULL AND DATE(a.camp_date) = CURDATE() AND v.pwdpinfos_id IS NOT NULL THEN a.id END) AS today,
    DATE_FORMAT(CURDATE(), '%W') AS today_name

FROM
    pwd.hc_accounts a
JOIN
    bdistricts bd ON bd.id = a.district
LEFT JOIN
    valid_ids v ON v.pwdpinfos_id = a.pwdpinfos_id
LEFT JOIN
    funded_ids f ON f.pwdpinfos_id = a.pwdpinfos_id
WHERE
    bd.id NOT IN ('41')
GROUP BY
    bd.name
ORDER BY
    bd.name ASC;


        ");
        // Process and organize the data for the view
        $districtsData = [];
        foreach ($results as $row) {
            $percentage = $row->total_accounts > 0 ? ($row->total_accounts / $row->account_numbers) * 100 : 0;

            $districtData = [
                'district' => $row->district,
                'total_accounts' => $row->total_accounts,
                'account_numbers' => $row->account_numbers,
                'percentage' => $percentage,
                'day_6' => $row->day_6,
                'day_6_name' => $row->day_6_name,
                'day_5' => $row->day_5,
                'day_5_name' => $row->day_5_name,
                'day_4' => $row->day_4,
                'day_4_name' => $row->day_4_name,
                'day_3' => $row->day_3,
                'day_3_name' => $row->day_3_name,
                'day_2' => $row->day_2,
                'day_2_name' => $row->day_2_name,
                'day_1' => $row->day_1,
                'day_1_name' => $row->day_1_name,
                'today' => $row->today,
                'today_name' => $row->today_name,
            ];

            // foreach ($dateRange as $date) {
            //     $alias = str_replace('-', '_', $date);
            //     $districtData["total_topup_pushed_{$alias}"] = $row->{"total_topup_pushed_{$alias}"} ?? 0;
            // }

            $districtsData[] = $districtData;
        }

        // Sort the array by percentage in descending order
        usort($districtsData, function ($a, $b) {
            return $b['percentage'] <=> $a['percentage'];
        });

        return view('Himmatcard.HCBOP.distributedcards', compact('districtsData'));
    }




    public function viewVerifierProgress($id)
    {
        $districtName = \DB::table('bdistricts')->where('id', $id)->value('name');
        $verifierStats = \DB::table('hc_verifier')
            ->join('users', 'users.id', '=', 'hc_verifier.verifier_id')
            ->leftJoin('mboards', 'mboards.id', '=', 'users.board')
            ->leftJoin('himmatcards', 'hc_verifier.himmat_id', '=', 'himmatcards.id')
            ->select(
                'mboards.name as board',
                'users.name as verifier_name',
                \DB::raw("SUM(CASE WHEN hc_verifier.verification_status = 'Died' THEN 1 ELSE 0 END) as Died"),
                \DB::raw("SUM(CASE WHEN hc_verifier.verification_status = 'Verified' THEN 1 ELSE 0 END) as Verified"),
                \DB::raw("SUM(CASE WHEN hc_verifier.verification_status = 'Not Verified' THEN 1 ELSE 0 END) as NotVerified"),
                \DB::raw("SUM(CASE WHEN hc_verifier.verification_status = 'In Progress' THEN 1 ELSE 0 END) as InProgress"),
                \DB::raw("SUM(CASE WHEN hc_verifier.verification_status = 'Not Found' THEN 1 ELSE 0 END) as NotFound"),
                \DB::raw("SUM(CASE WHEN hc_verifier.verification_status IS NOT NULL THEN 1 ELSE 0 END) as TotalVerifications"),
                \DB::raw("SUM(CASE WHEN himmatcards.assigned_to IS NOT NULL THEN 1 ELSE 0 END) as TotalAssignedPwds")
            )
            ->where('hc_verifier.district', $id)
            ->groupBy('users.name', 'users.tehsil')
            ->get();

        return view('Director.viewVerifierProgress', ['verifierStats' => $verifierStats, 'districtName' => $districtName]);
    }

    public function details(Request $request)
    {
        $district = $request->query('district');

        $data = DB::select(
            "
            SELECT
                CONCAT(pwdpinfos.firstname, ' ', IFNULL(pwdpinfos.lastname, '')) AS Pwdname,
                pwdpinfos.cnic,
                assessmentreports.regnum,
                phone,
                users.name,
                bdistricts.name AS district_name,
                hc_verifier.verification_status
            FROM
                pwdpinfos
            JOIN
                himmatcards ON himmatcards.pwdpinfos_id = pwdpinfos.id
            JOIN
                assessmentreports ON assessmentreports.pwdpinfos_id = himmatcards.pwdpinfos_id
            JOIN
                hc_verifier ON hc_verifier.pwdpinfos_id = himmatcards.pwdpinfos_id
            LEFT JOIN
                users ON users.id = hc_verifier.verifier_id
            LEFT JOIN
				bdistricts ON (hc_verifier.district = bdistricts.id)
            WHERE
                hc_verifier.verification_status IS NOT NULL
                AND bdistricts.name = '$district'
               	AND himmatcards.soft_del is NULL
                ORDER BY pwdpinfos.id;"

        );

        return view('Director.pwdVerifiedbyVerifierDetails', ['district' => $district, 'data' => $data]);
    }

    public function devicescount()
    {
        $district = auth()->user()->district;
        $data = DB::select("
        SELECT
            hc_protheses.name,
            hc_protheses.id,
            COUNT(hc_verifier.id) as pwds
        FROM
            hc_protheses
        LEFT JOIN
            hc_verifier
        ON
            hc_verifier.assistive_device = hc_protheses.id
        WHERE
            hc_verifier.assistive_device IS NOT NULL
            AND hc_verifier.district = :district
        GROUP BY
            hc_protheses.name
    ", ['district' => $district]);

        return view('Himmatcard.DD.devicesdetail', compact('data'));
    }

    public function devicesuserlist($id)
    {
        $district = auth()->user()->district;
        $data = DB::select("SELECT pwdpinfos.id,pwdpinfos.cnic,pwdpinfos.phone,pwdpinfos.firstname,hc_verifier.verified_date,pwdpinfos.lastname,bdistricts.name,users.name as uname,hc_verifier.verification_status,hc_protheses.name as assistive_device from hc_verifier left join pwdpinfos on pwdpinfos.id = hc_verifier.pwdpinfos_id left join himmatcards on himmatcards.id = hc_verifier.himmat_id left join users on users.id = himmatcards.assigned_to left join hc_protheses on hc_protheses.id = hc_verifier.assistive_device left join bdistricts on bdistricts.id = hc_verifier.district where hc_verifier.district = '$district' and verification_status = 'Verified'  and assistive_device = $id  order by STR_TO_DATE(hc_verifier.verified_date, '%Y-%c-%e') desc");

        return view('Himmatcard.DD.deviceuserlist', compact('data'));
    }

    public function missing_data()
    {
        $district = auth()->user()->district;
        $data = DB::select("SELECT
            pwdpinfos.id,
            pwdpinfos.firstname,
            pwdpinfos.lastname,
            pwdpinfos.cnic,
            paddress,
            hc_verifier.verification_status,
            users.name AS verifier_name,
            mboards.name AS board,
            CASE
                WHEN hc_accounts.pwdpinfos_id IS NOT NULL THEN 'Yes'
                ELSE 'No'
            END AS account_exists,
            CASE
                WHEN ((hc_verifier.beneficiary_info = 'guardian' AND  guardians.pwdpinfos_id IS NOT NULL)
                OR (hc_verifier.beneficiary_info = 'self' AND guardians.pwdpinfos_id is null)) THEN 'Yes'
                ELSE 'No'
            END AS guardian_exists,
            CASE
                WHEN biometrics.pwdpinfos_id IS NOT NULL THEN 'Yes'
                ELSE 'No'
            END AS biometric_exists
        FROM
            hc_verifier
        LEFT JOIN
            pwdpinfos ON hc_verifier.pwdpinfos_id = pwdpinfos.id
        LEFT JOIN
            users ON users.id = hc_verifier.verifier_id
        LEFT JOIN
            mboards ON mboards.id = hc_verifier.board
        LEFT JOIN
            guardians ON guardians.pwdpinfos_id = pwdpinfos.id
        LEFT JOIN
            hc_accounts ON hc_accounts.pwdpinfos_id = pwdpinfos.id
        LEFT JOIN
            biometrics ON biometrics.pwdpinfos_id = pwdpinfos.id
        LEFT JOIN
            himmatcards ON himmatcards.pwdpinfos_id = pwdpinfos.id
        WHERE
            himmatcards.soft_del IS NULL
            AND hc_verifier.district = ?
            AND verification_status IN ('Verified', 'In Progress')
            AND (

				(hc_verifier.beneficiary_info = 'guardian'
					AND (guardians.id IS  NULL OR biometrics.id IS NULL OR hc_accounts.id IS NULL))

                OR
                ((hc_verifier.beneficiary_info = 'self')
					AND (biometrics.id IS NULL OR hc_accounts.id IS NULL))
            )

    ", [$district]);
        // dd($data);
        return view('Himmatcard.DD.missingdatastats', compact('data'));
    }
    public function duplicate_phone()
    {
        $district = auth()->user()->district;
        $data = DB::select("WITH PhoneStatus AS (
    SELECT phone,
        CASE
            WHEN phone REGEXP '(\d)\\1{4,}' THEN 'Duplicate'
            WHEN phone REGEXP '0123456|1234567|2345678|3456789|4567890|5678901|6789012|7890123|8901234|9012345|0987654|9876543|8765432|7654321|6543210' THEN 'Duplicate'
            WHEN COUNT(DISTINCT father_spouse_name) > 1 AND COUNT(DISTINCT district) > 1 THEN 'Duplicate'
            ELSE 'Not Duplicate'
        END AS status
    FROM pwdpinfos
    GROUP BY phone
),
FilteredPhones AS (
    SELECT phone
    FROM PhoneStatus
    WHERE status = 'Duplicate'
)
SELECT DISTINCT p.id,
    p.cnic,
    p.firstname,
    p.lastname,
    p.phone,
    p.paddress,
    p.phone,
    hv.verification_status,
    u.name AS verifier_name,
    mb.name AS board,
    hv.created_at
FROM hc_verifier hv
INNER JOIN pwdpinfos p ON hv.pwdpinfos_id = p.id
LEFT JOIN users u ON u.id = hv.verifier_id
LEFT JOIN mboards mb ON mb.id = hv.board
WHERE hv.verification_status IN ('Verified', 'In Progress')
AND p.phone IN (SELECT phone FROM FilteredPhones)
ORDER BY hv.created_at DESC;");

        return view('Himmatcard.DD.duplicatephone', compact('data'));
    }

    public function verifier_wise_stats()
    {

        return view('Himmatcard.DD.verifierwisestats');
    }
    public function specialpwds(Request $request)
    {
        $special = DB::SELECT("SELECT COUNT(DISTINCT hc_special_list.id) as total_sp_pwds,
		count(Distinct case when hc_special_list.cnic = pwdpinfos.cnic then hc_special_list.id end) as registered_sp_pwds,
		count(Distinct case when pwdpinfos.cnic IS NULL
				 then hc_special_list.id end) as notregistered_sp_pwds,
		count(Distinct case when hc_special_list.cnic = pwdpinfos.cnic
        and pwdpinfos.id in (select pwdpinfos_id from assessmentreports where regn is not null) then hc_special_list.id end) as certified_sp_pwds,
        		count(Distinct case when hc_special_list.cnic = pwdpinfos.cnic
        and pwdpinfos.id in (SELECT pwdpinfos_id from himmatcards) then hc_special_list.id end) as himmat_sp_pwds,
                		count(Distinct case when hc_special_list.cnic = pwdpinfos.cnic
        and pwdpinfos.id in (SELECT pwdpinfos_id from himmatcards where assigned_to is null) then hc_special_list.id end) as himmat_notass_pwds,
                		count(Distinct case when hc_special_list.cnic = pwdpinfos.cnic
        and pwdpinfos.id in (SELECT pwdpinfos_id from HC_sms) then hc_special_list.id end) as himmat_done_pwds,
         		count(Distinct case when hc_special_list.cnic = pwdpinfos.cnic
        and pwdpinfos.cnic in (SELECT cnic from pwdconcessions) then hc_special_list.id end) as himmat_incon_pwds,
         		count(Distinct case when hc_special_list.cnic = pwdpinfos.cnic
        and pmtscore > 45 then hc_special_list.id end) as himmat_pmt45_pwds,
        	count(Distinct case when hc_special_list.cnic = pwdpinfos.cnic
        and (pwdpinfos.pmtscore is null or pmtscore like '%cnic%') then hc_special_list.id end) as himmat_pmtnot_pwds,
        count(Distinct case when hc_special_list.cnic = pwdpinfos.cnic
        and pwdpinfos.id in (select pwdpinfos_id from assessmentreports where fittowork not like 'no') then hc_special_list.id end) as fityes_pwds
            FROM hc_special_list
            left JOIN pwdpinfos ON hc_special_list.cnic = pwdpinfos.cnic
        ");

        return view('Himmatcard.Director.specialpwds', compact('special'));
    }
    protected function specialpwdsorts(Request $request, $id)
    {
        if (Auth::check() && Auth::user()->hasRole('Directorpcrdp')) {
            $hcfundlist  = DB::table('hc_special_list')
                ->select(
                    'bdistricts.name as district',
                    DB::raw('COUNT(DISTINCT hc_special_list.id) AS total_sp_pwds'),
                    DB::raw('COUNT(DISTINCT CASE WHEN hc_special_list.cnic = pwdpinfos.cnic THEN hc_special_list.id END) AS registered_sp_pwds'),
                    DB::raw('COUNT(DISTINCT CASE WHEN pwdpinfos.cnic IS NULL THEN hc_special_list.id END) AS notregistered_sp_pwds'),
                    DB::raw('COUNT(DISTINCT CASE WHEN hc_special_list.cnic = pwdpinfos.cnic AND pwdpinfos.id IN (SELECT pwdpinfos_id FROM assessmentreports WHERE regn IS NOT NULL) THEN hc_special_list.id END) AS certified_sp_pwds'),
                    DB::raw('COUNT(DISTINCT CASE WHEN hc_special_list.cnic = pwdpinfos.cnic AND pwdpinfos.id IN (SELECT pwdpinfos_id FROM himmatcards) THEN hc_special_list.id END) AS himmat_sp_pwds'),
                    DB::raw('COUNT(DISTINCT CASE WHEN hc_special_list.cnic = pwdpinfos.cnic AND pwdpinfos.id IN (SELECT pwdpinfos_id FROM himmatcards WHERE assigned_to IS NULL) THEN hc_special_list.id END) AS himmat_notass_pwds'),
                    DB::raw('COUNT(DISTINCT CASE WHEN hc_special_list.cnic = pwdpinfos.cnic AND pwdpinfos.id IN (SELECT pwdpinfos_id FROM HC_sms) THEN hc_special_list.id END) AS himmat_done_pwds'),
                    DB::raw('COUNT(DISTINCT CASE WHEN hc_special_list.cnic = pwdpinfos.cnic AND pwdpinfos.cnic IN (SELECT cnic FROM pwdconcessions) THEN hc_special_list.id END) AS himmat_incon_pwds'),
                    DB::raw('COUNT(DISTINCT CASE WHEN hc_special_list.cnic = pwdpinfos.cnic AND pmtscore > 45 THEN hc_special_list.id END) AS himmat_pmt45_pwds'),
                    DB::raw('COUNT(DISTINCT CASE WHEN hc_special_list.cnic = pwdpinfos.cnic AND (pwdpinfos.pmtscore IS NULL OR pmtscore LIKE "%cnic%") THEN hc_special_list.id END) AS himmat_pmtnot_pwds'),
                    DB::raw('COUNT(DISTINCT CASE WHEN hc_special_list.cnic = pwdpinfos.cnic AND pwdpinfos.id IN (SELECT pwdpinfos_id FROM assessmentreports WHERE fittowork NOT LIKE "no") THEN hc_special_list.id END) AS fityes_pwds')
                )
                ->leftJoin('pwdpinfos', 'hc_special_list.cnic', '=', 'pwdpinfos.cnic')
                ->leftJoin('users', 'pwdpinfos.user_id', '=', 'users.id')
                ->leftJoin('bdistricts', 'users.district', '=', 'bdistricts.id')
                ->groupBy('bdistricts.id')
                ->get();
            return view('Himmatcard.Director.districtwisespecialpwds', compact('hcfundlist', 'id'));
        } else {
            abort(403, 'Unauthorized action.');
        }
    }

    protected function issuedpwdstats(Request $request)
    {
        if (Auth::check() && Auth::user()->hasRole('Directorpcrdp')) {
            $hcfundlist  = DB::table('hc_accounts')
                ->leftJoin('hcbop_bvsissues', 'hcbop_bvsissues.id', '=', 'hc_accounts.bvs_status')
                ->leftJoin('hcboptrans_responses', 'hcboptrans_responses.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
                ->leftJoin('account_transactions', 'account_transactions.hc_account_id', '=', 'hc_accounts.id')
                ->join('HC_sms', 'HC_sms.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
                ->select(
                    DB::raw('COUNT(DISTINCT CASE WHEN (account_transactions.transactiontype LIKE "c%" OR account_transactions.transactiontype IS NULL) THEN hc_accounts.pwdpinfos_id END) AS "Not_Resolved_Cases"'),
                    DB::raw(
                        '
                CASE
                    WHEN hcbop_bvsissues.name = "BOP OTP Issue" AND (account_transactions.transactiontype LIKE "c%" OR account_transactions.transactiontype IS NULL) THEN 0
                    WHEN hcbop_bvsissues.name = "Finger Print Issue" AND (account_transactions.transactiontype LIKE "c%" OR account_transactions.transactiontype IS NULL) THEN 0
                    WHEN hcbop_bvsissues.name = "Incorrect Phone No" AND (account_transactions.transactiontype LIKE "c%" OR account_transactions.transactiontype IS NULL) THEN 470
                    ELSE COUNT(DISTINCT hc_accounts.pwdpinfos_id)
                END AS "Resolved_Cases"'
                    ),
                    DB::raw('COUNT(DISTINCT CASE WHEN (account_transactions.transactiontype LIKE "d%") THEN hc_accounts.pwdpinfos_id END) AS
                "CAMPOFFICER_not_updated_But_Resolved"'),
                    'hcbop_bvsissues.name AS Issue'
                )
                ->whereNotIn('hc_accounts.bvs_status', [4, 3])
                ->where('hcboptrans_responses.responseCode', '200')
                ->groupBy('hcbop_bvsissues.name')
                ->get();
            return view('Himmatcard.Director.issuedpwdstats', compact('hcfundlist'));
        } else {
            abort(403, 'Unauthorized action.');
        }
    }

    public function issuesPwdSheet()
    {
        if (auth()->user()->hasRole('Directorpcrdp')) {
            return Excel::download(new IssuesPwdExport, 'issuesPwdSheet.xlsx');
        } else {
            abort(403, 'Unauthorized action.');
        }
    }
    public function dataIssues()
    {
        $header = '';  // Header value define karo
        return view('Himmatcard.data_issues', compact('header'));  // View me pass karo
    }

    public function getDataIssuesChart()
    {
        $chartData = DB::select("
WITH bvs_counts AS (
    SELECT
        bvs.name AS bvs_status_name,
        IFNULL(account_data.account_count, 0) AS account_count
    FROM hcbop_bvsissues bvs
    LEFT JOIN (
        SELECT
            ha.bvs_status,
            COUNT(ha.id) AS account_count
        FROM hc_accounts ha
        WHERE ha.batch_no = 'Batch-3' AND trans_send LIKE '%t1%'
          AND ha.account_no NOT IN (
            SELECT t.Accountnumber
            FROM pwd.account_transactions t
            JOIN (
                SELECT
                    ha.account_no,
                    MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
                FROM pwd.account_transactions t
                JOIN hc_accounts ha ON t.Accountnumber = ha.account_no
                JOIN hcboptrans_responses htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
                WHERE ha.batch_no = 'Batch-3' AND trans_send LIKE '%t1%'
                  AND t.transactiontype = 'debit'
                AND
          htr.pwdpinfos_id in (select pwdpinfos_id from hcbop_topups where verification_date is not null)
          and htr.created_at >= '2024-09-30 00:00:00' and htr.responseCode = '200'
                  AND ha.pwdpinfos_id IN (
                      SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL
                  )
                  AND ha.cnic NOT IN (
                      SELECT cnic FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%'
                  )
                GROUP BY ha.account_no
            ) AS latest_debit
            ON t.Accountnumber = latest_debit.account_no
            WHERE t.transactiontype = 'debit'
                 AND (transaction_code != 'BLB' OR transaction_code IS NULL) AND NOT EXISTS (
    SELECT 1
    FROM decredits_by_BLB d
    WHERE d.Referenceno = t.Referenceno
      AND d.adate = t.adate
)
              AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = latest_debit.last_debit_date
        )
          AND ha.registrations_id NOT IN (
              SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%'
          )
          AND ha.pwdpinfos_id IN (
              SELECT pwdpinfos_id FROM hcboptrans_responses WHERE responseCode = '200'
          )
          AND ha.pwdpinfos_id IN (
              SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL
          )
          AND ha.bvs_status != 4
        GROUP BY ha.bvs_status
    ) AS account_data
      ON bvs.id = account_data.bvs_status
    WHERE bvs.id != 4
)

-- Combine actual data and total
SELECT * FROM bvs_counts

UNION ALL

SELECT 'Total' AS bvs_status_name, SUM(account_count) AS account_count
FROM bvs_counts

ORDER BY
    CASE WHEN bvs_status_name = 'Total' THEN 1 ELSE 0 END,
    bvs_status_name

    ");
        // dd($chartData);
        $chartData = collect($chartData); // Wrap array into a Collection

        $totalCount = $chartData->firstWhere('bvs_status_name', 'Total')->account_count ?? 0;

        return response()->json([
            'chartData' => $chartData,
            'totalCount' => $totalCount
        ]);
        // $totalCount = $chartData->firstWhere('bvs_status_name', 'Total')->account_count ?? 0;
        // dd($totalCount);
        // return response()->json([
        //     'chartData' => $chartData,
        //     'totalCount' => $totalCount
        // ]);




    }


    // public function verifiedVerificationStats()
    // {
    //     $data = [];
    //     $query = DB::select("
    //         SELECT
    //             COUNT(DISTINCT CASE WHEN verification_status = 'Verified' THEN hc_verifier.pwdpinfos_id END) AS Verified
    //         FROM himmatcards
    //         LEFT JOIN hc_verifier ON hc_verifier.pwdpinfos_id = himmatcards.pwdpinfos_id
    //         WHERE himmatcards.soft_del IS NULL
    //     ");

    //     $batch1 = DB::select("
    //     SELECT
    //         COUNT(DISTINCT t.Accountnumber) AS bvs
    //     FROM
    //         pwd.account_transactions t
    //     INNER JOIN (
    //         SELECT
    //             Accountnumber,
    //             MAX(adate) AS last_entry_date
    //         FROM
    //             pwd.account_transactions
    //         WHERE
    //             transactiontype = 'debit'
    //         GROUP BY
    //             Accountnumber
    //     ) subquery
    //     ON
    //         t.Accountnumber = subquery.Accountnumber
    //         AND t.adate = subquery.last_entry_date
    //     WHERE
    //         t.transactiontype = 'debit'
    //         AND t.Accountnumber IN (
    //             SELECT
    //                 account_no
    //             FROM
    //                 hcbopinquiry_responses
    //         )
    //         AND t.hc_account_id IN (
    //             SELECT
    //                 hc_accounts.id
    //             FROM
    //                 hc_accounts
    //             INNER JOIN
    //                 himmatcards
    //             ON
    //                 hc_accounts.pwdpinfos_id = himmatcards.pwdpinfos_id
    //             WHERE
    //                 hc_accounts.batch_no = 'Batch-1'
    //                 AND himmatcards.soft_del IS NULL
    //                 AND hc_accounts.pwdpinfos_id IN (
    //                     SELECT
    //                         pwdpinfos_id
    //                     FROM
    //                         hcbop_registrations
    //                     WHERE
    //                         temp_block IS NULL
    //                 )
    //         )
    //    ");

    //    $batch2 = DB::select("
    //        select count(distinct hc_accounts.pwdpinfos_id) from hc_accounts
    //        left join himmatcards on himmatcards.pwdpinfos_id = hc_accounts.pwdpinfos_id
    //        left join hc_verifier on hc_verifier.pwdpinfos_id = hc_accounts.pwdpinfos_id
    //        where hc_accounts.batch_no = 'batch-2' and hc_verifier.verification_status like 'v%' and himmatcards.soft_del is null
    //    ");
    //    $approved = DB::select("select count(distinct hc_accounts.pwdpinfos_id) from hc_accounts
    //       left join hcbop_registrations on hcbop_registrations.pwdpinfos_id = hc_accounts.pwdpinfos_id
    //       left join himmatcards on himmatcards.pwdpinfos_id = hc_accounts.pwdpinfos_id
    //       left join hc_verifier on hc_verifier.pwdpinfos_id = hc_accounts.pwdpinfos_id
    //       where hc_accounts.batch_no = 'batch-2' and temp_block is null and himmatcards.verified = 'Approved' and hc_verifier.verification_status like 'v%'");

    //    $data = array_merge($data, (array) reset($query));
    //    $data['Batch1'] = reset($batch1)->bvs ?? 0;
    //    $data['Batch2'] = reset($batch2)->bvs ?? 0;
    //    $data['approved'] = reset($approved)->bvs ?? 0;

    //    return view('Himmatcard.Director.verifiedStats', compact('data'));

    // }

    public function verifiedVerificationStats()
    {
        $data = [];

        $data['Verified'] = $this->getVerifiedCount();
        $data['Batch1'] = $this->getBatch01Stats();
        $data['Batch2'] = $this->getBatch02Stats();
        $data['Approved'] = $this->getApprovedCount();
        $data['Block'] = $this->getBlockBopCount();
        $data['TempBlock'] = $this->getTempBlockCount();
        $data['NotApproved'] = $this->getnotApprovedCount();

        return view('Himmatcard.Director.verifiedStats', compact('data'));
    }

    private function getVerifiedCount()
    {
        return Cache::remember('verified_count', now()->addMinutes(10), function () {
            return DB::table('himmatcards')
                ->leftJoin('hc_verifier', 'hc_verifier.pwdpinfos_id', '=', 'himmatcards.pwdpinfos_id')
                ->whereNull('himmatcards.soft_del')
                ->where('hc_verifier.verification_status', 'Verified')
                ->distinct('hc_verifier.pwdpinfos_id')
                ->count();
        });
    }

    private function getBatch01Stats()
    {
        return DB::table('hc_accounts')
            ->join('himmatcards', 'himmatcards.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('hc_verifier', 'hc_verifier.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->where('hc_accounts.batch_no', '=', 'Batch-1')
            ->whereNull('himmatcards.soft_del')
            ->where('hc_verifier.verification_status', 'Verified')
            ->distinct('hc_accounts.pwdpinfos_id')
            ->count();
    }
    private function getBatch02Stats()
    {
        return DB::table('hc_accounts')
            ->join('himmatcards', 'himmatcards.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('hc_verifier', 'hc_verifier.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->where('hc_accounts.batch_no', '!=', 'Batch-1')
            ->whereNull('himmatcards.soft_del')
            ->where('hc_verifier.verification_status', 'Verified')
            ->distinct('hc_accounts.pwdpinfos_id')
            ->count();
    }

    private function getApprovedCount()
    {
        return DB::table('hc_accounts')
            ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('himmatcards', 'himmatcards.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('hc_verifier', 'hc_verifier.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->where('hc_accounts.batch_no', '!=', 'Batch-1')
            ->whereNull('hcbop_registrations.temp_block')
            ->where('himmatcards.verified', 'Approved')
            ->where('hc_verifier.verification_status', 'like', 'v%')
            ->distinct('hc_accounts.pwdpinfos_id')
            ->count();
    }

    private function getBlockBopCount()
    {
        return DB::table('hc_accounts')
            ->leftJoin('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftJoin('himmatcards', 'himmatcards.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftJoin('hc_verifier', 'hc_verifier.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->where('hc_accounts.batch_no', '!=', 'Batch-1')
            ->where('hcbop_registrations.temp_block', 'Permanent Block')
            ->where('himmatcards.verified', 'Approved')
            ->where('hc_verifier.verification_status', 'like', 'v%')
            ->distinct('hc_accounts.pwdpinfos_id')
            ->count();
    }

    private function getTempBlockCount()
    {
        return DB::table('hc_accounts')
            ->leftJoin('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftJoin('himmatcards', 'himmatcards.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftJoin('hc_verifier', 'hc_verifier.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->where('hc_accounts.batch_no', '!=', 'Batch-1')
            ->whereIn('hcbop_registrations.temp_block', [
                'Cradit Block',
                'Debit Blocked / Temporary',
                'Permanent Block',
                'temp block/Cradit Block',
                'Temporary Blocked NADRA'
            ])
            ->where('himmatcards.verified', 'Approved')
            ->where('hc_verifier.verification_status', 'like', 'v%')
            ->distinct('hc_accounts.pwdpinfos_id')
            ->count();
    }

    private function getnotApprovedCount()
    {
        return DB::table('hc_accounts')
            ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('himmatcards', 'himmatcards.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('hc_verifier', 'hc_verifier.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->where('hc_accounts.batch_no', '!=', 'Batch-1')
            ->whereNull('himmatcards.verified')
            ->where('hc_verifier.verification_status', 'like', 'v%')
            ->distinct('hc_accounts.pwdpinfos_id')
            ->count();
    }
    public function exportBVSStatusExcel()
    {
        $userDistrict = Auth::user()->district;

        $data = DB::select("
        SELECT DISTINCT
            ha.pwdpinfos_id,
            ha.name,
            ha.phone,
            ha.cnic,
            bvs.name AS Issues,
            btehsils.name AS Tehsil,
            bdistricts.name AS district
        FROM hc_accounts ha
        JOIN hcbop_bvsissues bvs ON ha.bvs_status = bvs.id
        LEFT JOIN bdistricts ON bdistricts.id = ha.district
        LEFT JOIN btehsils ON btehsils.id = ha.tehsil
        WHERE ha.batch_no = 'Batch-3'
          AND trans_send LIKE '%t1%'
          AND ha.account_no NOT IN (
              SELECT t.Accountnumber
              FROM pwd.account_transactions t
              JOIN (
                  SELECT
                      ha.account_no,
                      MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_debit_date
                  FROM pwd.account_transactions t
                  JOIN hc_accounts ha ON t.Accountnumber = ha.account_no
                  JOIN hcboptrans_responses htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
                  WHERE ha.batch_no = 'Batch-3'
                    AND trans_send LIKE '%t1%'
                    AND t.transactiontype = 'debit'
                    AND htr.pwdpinfos_id IN (
                        SELECT pwdpinfos_id FROM hcbop_topups WHERE verification_date IS NOT NULL
                    )
                    AND htr.created_at >= '2024-09-30 00:00:00'
                    AND htr.responseCode = '200'
                    AND ha.pwdpinfos_id IN (
                        SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL
                    )
                    AND ha.cnic NOT IN (
                        SELECT cnic FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%'
                    )
                  GROUP BY ha.account_no
              ) AS latest_debit
              ON t.Accountnumber = latest_debit.account_no
              WHERE t.transactiontype = 'debit'
              AND (transaction_code != 'BLB' OR transaction_code IS NULL) AND NOT EXISTS (
    SELECT 1
    FROM decredits_by_BLB d
    WHERE d.Referenceno = t.Referenceno
      AND d.adate = t.adate
)
                AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = latest_debit.last_debit_date
          )
          AND ha.registrations_id NOT IN (
              SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%'
          )
          AND ha.pwdpinfos_id IN (
              SELECT pwdpinfos_id FROM hcboptrans_responses WHERE responseCode = '200'
          )
          AND ha.pwdpinfos_id IN (
              SELECT pwdpinfos_id FROM hcbop_topups WHERE soft_del IS NULL
          )
          AND ha.bvs_status != 4
          AND bvs.id != 4
    ");

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=bvs_status_export.csv",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function () use ($data) {
            $file = fopen('php://output', 'w');

            // Header row
            fputcsv($file, [
                '# Sr.No',
                'Pwdpinfos_id',
                'Name',
                'Phone',
                'CNIC',
                'Issue',
                'Tehsil',
                'District'
            ]);

            $i = 1;
            foreach ($data as $row) {
                fputcsv($file, [
                    $i++,
                    $row->pwdpinfos_id,
                    $row->name,
                    '="' . $row->phone . '"',
                    '="' . $row->cnic . '"',
                    $row->Issues,
                    $row->Tehsil ?? 'N/A',
                    $row->district ?? 'N/A'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
