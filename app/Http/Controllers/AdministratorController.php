<?php

namespace App\Http\Controllers;

use App\Models\Bdistrict;
use App\Models\Mboard;
use App\Models\Pwdpinfo;
use App\Models\Assessmentreport;
use App\Models\Type;
use DB;

use Illuminate\Http\Request;

class AdministratorController extends Controller
{
       public function ministerdashboard()
       {
              return view('Minister.ministerdashboard');
       }
       
       public function index1(Request $request)
       {
              $data                               = [];

              // APP Users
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

              return view('Director.maindashboard1', compact('app_summary'), $data);
       }

       public function mchdashboard()
       {
              $data = [];
              $data['orphansm']  =  DB::connection('mysql2')->select('SELECT Count(DISTINCT orphans.d_admission) as totalm FROM orphans WHERE orphans.Gender="male"');
              $data['orphansf'] = DB::connection('mysql2')->select('SELECT Count(DISTINCT orphans.d_admission) as totalf  FROM orphans WHERE orphans.Gender="female"');
              $data['female'] = DB::connection('mysql2')->select('SELECT Count( orphans.Gender) as totalf FROM orphans
               WHERE Gender= "Female"');
              $data['male']   = DB::connection('mysql2')->select('SELECT Count( orphans.Gender) as totalm FROM orphans
               WHERE Gender= "Male"');
              $data['parentless']   = DB::connection('mysql2')->select('SELECT Count( orphans.adm_reason) as parentless FROM orphans
               WHERE adm_reason= "Parentless"');
              $data['Orphan']   = DB::connection('mysql2')->select('SELECT Count( orphans.adm_reason) as Orphan FROM orphans
               WHERE adm_reason= "Orphan"');
              $data['broken']   = DB::connection('mysql2')->select('SELECT Count( orphans.adm_reason) as broken FROM orphans
               WHERE adm_reason= "Children_from_Brokenfamily"');
              $data['Poor']   = DB::connection('mysql2')->select('SELECT Count( orphans.adm_reason) as Poor FROM orphans
               WHERE adm_reason= "Poor"');
              $data['Primary_Level']   = DB::connection('mysql2')->select('SELECT Count( orphans.education) as Primary_Level FROM orphans
               WHERE education= "Primary_Level"');
              $data['Secondary_Level']   = DB::connection('mysql2')->select('SELECT Count( orphans.education) as Secondary_Level FROM orphans
                WHERE education= "Secondary_Level"');
              $data['Higher_Secondary_Level']   = DB::connection('mysql2')->select('SELECT Count( orphans.education) as Higher_Secondary_Level FROM orphans
                   WHERE education= "Higher_Secondary_Level"');
              $data['Intermediate']   = DB::connection('mysql2')->select('SELECT Count( orphans.education) as IntermediateL FROM orphans
                    WHERE education= "Intermediate"');
              $data['provinces']  = DB::connection('mysql2')->select('SELECT qprovinces.id as ID, qprovinces.name as districtsname, qprovinces.Gender as Model_Children_Home, Count(Distinct orphans.bnumber) as Resident, count(DISTINCT case when visitors.meetingdate = CURRENT_DATE then visitors.id end) as visi , count(DISTINCT case when Month(visitors.meetingdate) = Month(Now()) and year(visitors.meetingdate) = year(Now()) then visitors.id end)as visia
            FROM orphans Right JOIN qprovinces ON qprovinces.d_admission = orphans.d_admission And qprovinces.Gender= orphans.Gender AND orphans.bnumber Not IN(SELECT orphan_bnumber FROM discharges)
            Left JOin visitors on visitors.orphan_bnumber = orphans.bnumber
            Group By qprovinces.id ORDER By qprovinces.id');
              return view('Minister.mchdashboard', $data);
       }

       public function aafiatdashboard()
       {
              $ohadmissions = DB::connection('mysql9')->table('ohadmissions')->get();
              $districts = DB::connection('mysql9')->table('districts')->get();
              $registered = DB::connection('mysql9')->select("SELECT 
              count(id) as reg from ohadmissions 
              where id not in (SELECT ohadmissions_id FROM discharges)");
              $discharged = DB::connection('mysql9')->select("SELECT 
              count(id) as dis from discharges ");
              $medical = DB::connection('mysql9')->select("SELECT 
              count(id) as med from medicals 
              where id not in (SELECT ohadmissions_id FROM discharges)");
              $gender = DB::connection('mysql9')->select("SELECT 
              count(case when gender = 'female' then gender end) as F, 
              Count( case when gender = 'Male' then gender end) as M FROM  ohadmissions 
              where id not in (SELECT ohadmissions_id FROM discharges)
              ");
              $income = DB::connection('mysql9')->select("SELECT 
              count(case when pension = 'Yes' then pension end) as PY, 
              Count( case when pension = 'No' then pension end) as PN FROM  ohadmissions 
              where id not in (SELECT ohadmissions_id FROM discharges)
              ");
              $districts = DB::connection('mysql9')->select("SELECT districts.admitted as districtsname,
              Count(ohadmissions.name) as Resident

              FROM districts LEFT JOIN ohadmissions  ON districts.admitted = ohadmissions.district
              GROUP BY districts.admitted ORDER By districts.admitted ");

              return view('Minister.aafiatdashboard', compact('gender', 'income', 'registered', 'discharged', 'medical', 'districts'));
       }

       public function wccdashboard()
       {
              $data['districts'] = DB::connection('mysql8')->select("SELECT districts.admitted as districtsname,Count(distinct admissions.name) as Resident FROM districts LEFT JOIN admissions
              ON districts.admitted = admissions.admitted and admissions.id NOt IN (SELECT admissions_id FROM discharges) 
              GROUP BY districts.admitted ORDER By districts.admitted");

              $data['reasons'] = DB::connection('mysql8')->select(" SELECT
              COUNT(CASE WHEN reason LIKE '%Self Reffered%' THEN id end) as self,
              COUNT(CASE WHEN reason LIKE '%Seek shelter or protection%' THEN id end) as shelter,
              COUNT(CASE WHEN reason LIKE '%Seperation or Divorce%' THEN id end) as seperation,
              COUNT(CASE WHEN reason LIKE '%Due to some legal Issue%' THEN id end) as legal,
              COUNT(CASE WHEN reason LIKE '%Escape from force marriage%' THEN id end) as escape,
              COUNT(CASE WHEN reason LIKE '%Lack of social and familial support%' THEN id end) as lack,
              COUNT(CASE WHEN reason LIKE '%Philanthropist/Advisory committee%' THEN id end) as committee,
              COUNT(CASE WHEN reason LIKE '%Criminal case%' THEN id end) as criminal,
              COUNT(CASE WHEN reason LIKE '%Other%' THEN id end) as other
              FROM admissions");

              $data['age'] = DB::connection('mysql8')->select(" SELECT COUNT(CASE WHEN agegroup = 'less than 15' THEN id end) as lessfifteen,
              COUNT(CASE WHEN agegroup = '15-18 years' THEN id end) as abovefifteen,
              COUNT(CASE WHEN agegroup = '19-25 years' THEN id end) as aboveeighteen,
              COUNT(CASE WHEN agegroup = '26-40 years' THEN id end) as abovetwentyfive,
              COUNT(CASE WHEN agegroup = '40 years and above' THEN id end) as aboveforty
              FROM details ");

              return view('Minister.wccdashboard', $data);
       }

       public function sanatzardashboard()
       {

              $sana = DB::select('SELECT CURRENT_DATE AS cd');
              foreach ($sana as $value) {
                     $s = $value->cd;
              }
              $data = [];

              $data['divisions'] = DB::connection('mysql6')->table('divisions')->get();
              $data['districts'] = DB::connection('mysql6')->table('districts')->get();
              $sana = DB::select('SELECT CURRENT_DATE AS cd');
              foreach ($sana as $value) {
                     $s = $value->cd;
              }
              $data['sanatzar'] = DB::connection('mysql6')->select("SELECT institutes.id as instid, institutes.division_id as idiv,institutes.district_id as idist, institutes.district_id as instdisid,institutes.iname, Count(Distinct case when sanatzars.rcourse is not null and sanatzars.id Not IN(SELECT sanatzar_id FROM discharges)then sanatzars.id end) as Resident, count(DISTINCT case when sanatzars.created_at  LIKE  '$s%' then sanatzars.id end) as visi , count(DISTINCT case when Month(sanatzars.created_at) = Month(Now()) and year(sanatzars.created_at) = year(Now()) then sanatzars.id end)as visia,sanatzars.division_id
              FROM sanatzars
              right JOIN institutes on institutes.id = sanatzars.institute_id
              Group By institutes.id");
              $data['Single']   = DB::connection('mysql6')->select('SELECT Count( sanatzars.mstatus) as Single FROM sanatzars
              WHERE mstatus= "Single"');
              $data['Widow']   = DB::connection('mysql6')->select('SELECT Count( sanatzars.mstatus) as Widow FROM sanatzars
              WHERE mstatus= "Widow"');
              $data['Married']   = DB::connection('mysql6')->select('SELECT Count( sanatzars.mstatus) as Married FROM sanatzars
              WHERE mstatus= "Married"');
              $data['Separated']   = DB::connection('mysql6')->select('SELECT Count( sanatzars.mstatus) as Separated FROM sanatzars
              WHERE mstatus= "Separated"');
              $data['Divorced']   = DB::connection('mysql6')->select('SELECT Count( sanatzars.mstatus) as Divorced FROM sanatzars
              WHERE mstatus= "Divorced"');
              $data['Yes']   = DB::connection('mysql6')->select('SELECT Count( sanatzars.phone) as Yes FROM sanatzars
              WHERE phone= "Yes"');
              $data['No']   = DB::connection('mysql6')->select('SELECT Count( sanatzars.phone) as Nos FROM sanatzars
              WHERE phone= "No"');
              $data['rpurpose'] = DB::connection('mysql6')->select("SELECT
                       COUNT(CASE WHEN rpurpose LIKE '%Self-Grooming%' THEN id end) as Self,
                       COUNT(CASE WHEN rpurpose LIKE '%Want_to_do_business%' THEN id end) as business,
                       COUNT(CASE WHEN rpurpose LIKE '%To_support_family%' THEN id end) as support
                       FROM sanatzars");

              return view('Minister.sanatzardashboard', $data);
       }

       public function duadashboard()
       {

              $data['districts'] = DB::connection('mysql3')->select("SELECT districts.admitted as districtsname,Count(distinct admissions.name) as Resident FROM districts LEFT JOIN admissions
              ON districts.admitted = admissions.admitted and admissions.id NOt IN (SELECT admissions_id FROM discharges) 
              GROUP BY districts.admitted ORDER By districts.admitted");

              $data['reasons'] = DB::connection('mysql3')->select(" SELECT
              COUNT(CASE WHEN reason LIKE '%Self Reffered%' THEN id end) as self,
              COUNT(CASE WHEN reason LIKE '%Seek shelter or protection%' THEN id end) as shelter,
              COUNT(CASE WHEN reason LIKE '%Seperation or Divorce%' THEN id end) as seperation,
              COUNT(CASE WHEN reason LIKE '%Due to some legal Issue%' THEN id end) as legal,
              COUNT(CASE WHEN reason LIKE '%Escape from force marriage%' THEN id end) as escape,
              COUNT(CASE WHEN reason LIKE '%Lack of social and familial support%' THEN id end) as lack,
              COUNT(CASE WHEN reason LIKE '%Philanthropist/Advisory committee%' THEN id end) as committee,
              COUNT(CASE WHEN reason LIKE '%Criminal case%' THEN id end) as criminal,
              COUNT(CASE WHEN reason LIKE '%Other%' THEN id end) as other
              FROM admissions");

              $data['age'] = DB::connection('mysql3')->select(" SELECT COUNT(CASE WHEN agegroup = 'less than 15' THEN id end) as lessfifteen,
              COUNT(CASE WHEN agegroup = '15-18 years' THEN id end) as abovefifteen,
              COUNT(CASE WHEN agegroup = '19-25 years' THEN id end) as aboveeighteen,
              COUNT(CASE WHEN agegroup = '26-40 years' THEN id end) as abovetwentyfive,
              COUNT(CASE WHEN agegroup = '40 years and above' THEN id end) as aboveforty
              FROM details ");

              return view('Minister.duadashboard', $data);
       }

       public function nashemandashboard()
       {
              $user_district = auth()->user()->district;
              $nasheman = DB::select("SELECT
              nashemancenters.id as mid,
              bdistricts.name as dname,
              nashemancenters.name as mname,
              COUNT(DISTINCT CASE WHEN nashemans.approval IS NULL OR nashemans.approval = '' or nashemans.approval = 'Accepted' or nashemans.approval = 'Rejected' THEN nashemans.id END) as total,
              COUNT(DISTINCT CASE WHEN nashemans.approval IS NULL OR nashemans.approval = '' THEN nashemans.id END) as pending,
              COUNT(DISTINCT CASE WHEN nashemans.approval = 'Accepted' AND (nashemans.statustrainee IS NULL OR nashemans.statustrainee = '') THEN nashemans.id END) as Verified,
              COUNT(DISTINCT CASE WHEN nashemans.approval = 'Rejected' THEN nashemans.id END) as Notverified,
              COUNT(DISTINCT CASE WHEN nashemans.statustrainee != '' THEN nashemans.id END) as certified,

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

              if (
                     auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') ||
                     auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') ||
                     auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')
              ) {
                     $nasheman = array_filter($nasheman, function ($item) use ($user_district) {
                            return $item->district === $user_district;  // Use the alias 'district' to access the value
                     });
              }
              return view('Minister.nashemandashboard', compact('nasheman'));
       }

       public function drtcdashboard()
       {
              $year = now()->format('Y');
              $provinces = DB::select("SELECT formdrtcs.*,bdistricts.id as ID from formdrtcs 
              left join bdistricts on bdistricts.id = formdrtcs.district 
              where formdrtcs.status1 = 'Recommended' ");
              $dist = DB::select("SELECT * from bdistricts");
              $userData = DB::select("SELECT formdrtcs.district,(
              case when docforms.typeofd in ('6') then formdrtcs.remarkd end) as sphyn,(
              case when docforms.typeofd in ('1','2') then formdrtcs.remarkd end) as shear,(
              case when docforms.typeofd in ('3','4') then formdrtcs.remarkd end) as sintl,(
              case when docforms.typeofd in ('7') then formdrtcs.remarkd end) as sphyd,(
              case when docforms.typeofd in ('9') then formdrtcs.remarkd end) as svis from formdrtcs 
              left join docforms on docforms.pwdpinfos_id = formdrtcs.pwdpinfos_id where formdrtcs.status1 = 'Recommended'");

              return view('Minister.drtcdashboard', ['qprovinces' => $provinces, 'userData' => $userData, 'dist' => $dist, 'year' => $year]);
       }
    public function bmdashboard()
    {
        $adminSubmitted = DB::connection('mysql5')->select("SELECT COUNT(*) AS admin_submitted
        FROM regforms
        WHERE dgoffice = 'yes' AND under = 1
        ");
        $funduutilization = DB::connection('mysql5')->select("SELECT FORMAT(SUM(amount), 0) AS funduutilization
        FROM regforms
        WHERE YEAR(meeting_date) BETWEEN 2023 AND 2024
        AND checkcopy IS NOT NULL
        ");
        $totalfundutilization = DB::connection('mysql5')->select("SELECT FORMAT(SUM(amount), 0) AS totalfundutilization
        FROM regforms
        WHERE YEAR(meeting_date) BETWEEN 2023 AND 2024
        AND under IS NULL");
        
               $rejectedCounts = DB::connection('mysql5')->table('users')
        ->select(
            DB::raw('SUM(CASE WHEN regforms.ddverify = "NO" THEN 1 ELSE 0 END) AS total_ddrejected'),
            DB::raw('SUM(CASE WHEN regforms.deoverify = "NO" THEN 1 ELSE 0 END) AS total_deorejected'),
            DB::raw('SUM(CASE WHEN regforms.comverify = "NO" THEN 1 ELSE 0 END) AS total_comrejected')
        )
        ->leftJoin('regforms', 'users.id', '=', 'regforms.user_id')
        ->leftJoin('districts', 'regforms.district', '=', 'districts.id')
        ->leftJoin('tehsils', 'regforms.tehsil', '=', 'tehsils.id')
        ->where('users.role', 'user')
        ->whereExists(function ($query) {
            $query->select('user_id')
                  ->from('regforms')
                  ->whereColumn('users.id', 'regforms.user_id')
                  ->whereBetween(DB::raw('YEAR(regforms.reg_date)'), [2023, 2024]);
        })
        ->first();
        $verified = DB::connection('mysql5')->SELECT("SELECT FORMAT(COUNT(*), 0) AS verify_users FROM users 
            JOIN regforms ON regforms.user_id = users.id  
            WHERE deoverify = 'YES'  
            AND users.role = 'user'
            AND EXISTS (
                SELECT user_id
                FROM regforms
                WHERE users.id = regforms.user_id
            ) AND YEAR(reg_date) IN (2023, 2024)");

            $ddrej = DB::connection('mysql5')->SELECT("SELECT FORMAT(COUNT(*), 0) AS rej_users FROM users 
            JOIN regforms ON regforms.user_id = users.id  
            WHERE ddverify = 'NO'  
            AND users.role = 'user'
            AND EXISTS (
                SELECT user_id
                FROM regforms
                WHERE users.id = regforms.user_id
            ) AND YEAR(reg_date) IN (2023, 2024)");

            // ok- Tile Count 3
            $comverify = DB::connection('mysql5')->SELECT("SELECT FORMAT(COUNT(*), 0) As verify_users FROM users 
            JOIN regforms ON regforms.user_id = users.id  
            WHERE comverify = 'Yes' AND amount is not null
            AND users.role = 'user'
            AND EXISTS (
                SELECT user_id
                FROM regforms
                WHERE users.id = regforms.user_id
            ) AND  YEAR(meeting_date) IN (2023, 2024)");
                    
            $comrej = DB::connection('mysql5')->select("SELECT FORMAT(COUNT(*), 0) AS rej_users
                FROM users 
                JOIN regforms ON regforms.user_id = users.id  
                WHERE comverify = 'no'
                AND users.role = 'user'
                AND EXISTS (
                    SELECT user_id
                    FROM regforms
                    WHERE users.id = regforms.user_id
                ) AND YEAR(reg_date) IN (2023, 2024)
            ");
            
            // ok- progress point 6
            $checkcopy = DB::connection('mysql5')->SELECT("SELECT FORMAT(COUNT(*), 0) As verify_users FROM users 
            JOIN regforms ON regforms.user_id = users.id  
            WHERE checkcopy IS NOT NULL 
            AND users.role = 'user'
            AND EXISTS (
                SELECT user_id
                FROM regforms
                WHERE users.id = regforms.user_id
            ) AND  YEAR(reg_date) IN (2023, 2024)");
            // ok- Barchart Data
            $barsub = DB::connection('mysql5')->select("SELECT districts.id AS district_id, FORMAT(COUNT(*), 0) as total_submitted_forms
            FROM users
            JOIN regforms ON regforms.user_id = users.id
            JOIN districts ON districts.id = regforms.district
            WHERE
                users.role = 'user'
                AND EXISTS (SELECT user_id FROM regforms WHERE users.id = regforms.user_id)
                AND YEAR(reg_date) BETWEEN 2023 AND 2024
            GROUP BY districts.id
            ORDER BY district_id ASC;
            
            ");
           // dd($barsub);
            $barpaid = DB::connection('mysql5')->select("SELECT district, checkcopy, FORMAT(COUNT(*), 0) as paid FROM users 
            JOIN regforms ON regforms.user_id = users.id where   users.role = 'user'
            AND EXISTS (
                SELECT user_id
                FROM regforms
                WHERE users.id = regforms.user_id
            ) AND  checkcopy IS NOT NULL 
            AND  YEAR(reg_date) BETWEEN 2023 AND 2024 
            GROUP BY district, checkcopy;");
            

            $barver = DB::connection('mysql5')->select( "SELECT district, districts.dname ,
                  COUNT(CASE when  users.role = 'user'  AND EXISTS (
                        SELECT user_id
                        FROM regforms
                        WHERE users.id = regforms.user_id
                    ) 
                    AND deoverify = 'YES' THEN regforms.id END) as verified,

                   COUNT(CASE when  users.role = 'user'  AND EXISTS (
                     SELECT user_id
                     FROM regforms
                     WHERE users.id = regforms.user_id
                    ) THEN regforms.id END) as total_submitted_forms,
                    
                   COUNT(CASE when  users.role = 'user'  AND EXISTS (
                     SELECT user_id
                     FROM regforms
                     WHERE users.id = regforms.user_id
                    ) AND checkcopy IS NOT NULL  THEN regforms.id END)  as paid
                
                  FROM users 
                  LEFT JOIN regforms ON regforms.user_id = users.id 
                  LEFT JOIN districts ON districts.id = regforms.district
                  WHERE YEAR(reg_date) BETWEEN 2023 AND 2024 GROUP BY district,  districts.dname ");
            // dd($barver);
            $showdistrict = DB::connection('mysql5')->SELECT("SELECT dname FROM districts WHERE dname IS NOT NULL AND dname != '';");
            $dist = DB::connection('mysql5')->select("SELECT dname FROM districts WHERE dname IS NOT NULL AND dname != ''");
            //dd($dist);

            //piechart
            $categories         = DB::connection('mysql5')->select('SELECT cname FROM category_id WHERE id IN (1, 2, 3, 4) ORDER BY id DESC');
            $categoryData = DB::connection('mysql5')->select("SELECT regforms.category, COUNT(regforms.id) as category_count 
            FROM users 
            JOIN regforms ON regforms.user_id = users.id 
            WHERE regforms.category IN (1, 2, 3, 4)
            AND YEAR(reg_date) BETWEEN 2023 AND 2024
                AND users.role = 'user'
                AND EXISTS (
                    SELECT user_id
                    FROM regforms
                    WHERE users.id = regforms.user_id
                )
            GROUP BY category order by  regforms.category desc");
    
            $categoryNames      = array_map(function ($category) {
                return $category->cname;
            }, $categories);
            $categoryCountsData = [];
            foreach ($categoryData as $data) {
                $categoryCountsData[] = $data->category_count;
            }            $hideCard = false;
            
            $data = [];
           $totalapplication = DB::connection('mysql5')->table('users')->leftJoin('regforms', 'users.id', '=', 'regforms.user_id')
           ->where('users.role', 'user')
           ->whereBetween('regforms.reg_date', [2023, 2024])
           ->whereExists(function ($query) {
               $query->select('user_id')
                   ->from('regforms')
                   ->whereColumn('users.id', 'regforms.user_id');
           })
           ->count();
            $totalapplicationFormatted = number_format($totalapplication);
            $cmVerifyData = DB::connection('mysql5')->select("SELECT districts.dname AS district_name, COUNT(regforms.id) AS cm_verify_count 
            FROM users
            LEFT JOIN regforms ON users.id = regforms.user_id
            LEFT JOIN districts ON districts.id = regforms.district
            WHERE users.role = 'user' AND regforms.reg_date BETWEEN 2023 AND 2024
            AND regforms.ddverify = 'yes' AND assign_to IS NOT NULL
                AND EXISTS (
                SELECT user_id
                FROM regforms
                WHERE users.id = regforms.user_id
              )
              GROUP BY districts.dname HAVING cm_verify_count > 0 ORDER BY cm_verify_count desc;");
                   //Progress-point-1
            $districtApplications = DB::connection('mysql5')->select("SELECT districts.dname AS district_name, COUNT(regforms.id) AS total_applications 
            FROM users
            LEFT JOIN regforms ON users.id = regforms.user_id
            LEFT JOIN districts ON districts.id = regforms.district
            WHERE users.role = 'user'  AND regforms.reg_date BETWEEN 2023 AND 2024
              AND EXISTS (
                SELECT user_id
                FROM regforms
                WHERE users.id = regforms.user_id
              )
            GROUP BY districts.dname
            HAVING total_applications > 0
            ORDER BY total_applications DESC;");
                   //Progress-point-2
            $ddVerifyData = DB::connection('mysql5')->select("SELECT d.dname  AS district_name, COUNT(*) AS verify_users  
            FROM regforms r 
            LEFT JOIN districts d ON r.district = d.id 
            WHERE r.assign_to IS NOT NULL AND YEAR(reg_date) IN (2023, 2024)
              AND r.ddverify = 'YES' 
              AND EXISTS (
                SELECT 1
                FROM users u
                WHERE u.id = r.user_id
                AND u.role = 'user'
              )
            GROUP BY r.district, d.dname 
            HAVING verify_users > 0 
            ORDER BY verify_users DESC, dname DESC;
            ");
                //dd($ddVerifyData);
                 //Progress-point-3
            $deoverifyData = DB::connection('mysql5')->select("SELECT districts.dname AS district_name, COUNT(regforms.id) AS verify_users
            FROM users 
            LEFT JOIN regforms ON regforms.user_id = users.id
            LEFT JOIN districts ON districts.id = regforms.district
            WHERE users.role = 'user' 
            AND regforms.deoverify = 'Yes' 
            AND EXISTS (
                            SELECT user_id
                            FROM regforms
                            WHERE users.id = regforms.user_id
                        ) 
            AND YEAR(regforms.reg_date) IN (2023, 2024)
            GROUP BY districts.dname ORDER BY districts.dname;");
         //dd($deoverifyData);
                 //Progress-point-4
            $comverifyData = DB::connection('mysql5')->select("SELECT districts.dname AS district_name, FORMAT(COUNT(*), 0) AS verify_users FROM users JOIN regforms ON regforms.user_id = users.id 
            LEFT JOIN districts ON districts.id = regforms.district WHERE comverify = 'Yes' AND amount IS NOT NULL AND users.role = 'user'  AND YEAR(reg_date) IN (2023, 2024)
            AND EXISTS (SELECT user_id FROM regforms WHERE users.id = regforms.user_id)
             GROUP BY districts.dname ORDER BY COUNT(*) DESC;");
    
                   //Progress-point-6
            $payconData = DB::connection('mysql5')->select("SELECT districts.dname AS district_name, FORMAT(COUNT(*), 0) AS verify_users
            FROM users
            JOIN regforms ON regforms.user_id = users.id
            LEFT JOIN districts ON districts.id = regforms.district
            WHERE checkcopy IS NOT NULL AND users.role = 'user' AND YEAR(reg_date) IN (2023, 2024)
              AND EXISTS (SELECT user_id FROM regforms WHERE users.id = regforms.user_id)
            GROUP BY districts.dname
            ORDER BY COUNT(*) DESC;");
                $data['totalapplicationassigned'] = DB::connection('mysql5')->table('users')->leftJoin('regforms', 'users.id', '=', 'regforms.user_id')
                ->where('users.role', 'user')
                ->where('ddverify', 'yes')
                ->whereNotNUll('assign_to')
                ->whereBetween('regforms.reg_date', [2023, 2024])
                ->whereExists(function ($query) {
                    $query->select('user_id')
                        ->from('regforms')
                        ->whereColumn('users.id', 'regforms.user_id');
                })
                ->count();
                $data['Chairman']       = DB::connection('mysql5')->table('users')->where('role', 'Chairman')->count();
                $data['web_Chairman']   = DB::connection('mysql5')->table('users')->where('loggedinform', '=', null)->where('role', 'Chairman')->whereYear('updated_at', '>=', 2023)
                ->whereYear('updated_at', '<=', 2024)->count();
                $data['app_Chairman']   = DB::connection('mysql5')->table('users')->where('loggedinform', '!=', null)->where('role', 'Chairman')->whereYear('lastloginat', '>=', 2023)
                ->whereYear('lastloginat', '<=', 2024)->count();
                $data['member']         = DB::connection('mysql5')->table('users')->where('role', 'member')->count();
                $data['web_member']     = DB::connection('mysql5')->table('users')->where('loggedinform', '=', null)->where('role', 'member')->whereYear('updated_at', '>=', 2023)
                ->whereYear('updated_at', '<=', 2024)->count();
                $data['app_member']     = DB::connection('mysql5')->table('users')->where('loggedinform', '!=', null)->where('role', 'member')->whereYear('lastloginat', '>=', 2023)
                ->whereYear('lastloginat', '<=', 2024)->count();
                
                
                $data['totalapplicationassigned'] = DB::connection('mysql5')->table('users')->leftJoin('regforms', 'users.id', '=', 'regforms.user_id')
                ->where('users.role', 'user')
                ->where('ddverify', 'yes')
                ->whereNotNUll('assign_to')
                ->whereBetween('regforms.reg_date', [2023, 2024])
                ->whereExists(function ($query) {
                    $query->select('user_id')
                        ->from('regforms')
                        ->whereColumn('users.id', 'regforms.user_id');
                })
                ->count();
                $data['bmweb']              = DB::connection('mysql5')->table('users')->Join('regforms', 'users.id', '=', 'regforms.user_id')
                ->where('users.role', 'user')
                ->where(function ($query) {
                    $query->where('regforms.appdata', 0)
                        ->orWhereNull('regforms.appdata');
                })
                ->whereBetween('regforms.reg_date', [2023, 2024])
                ->whereExists(function ($query) {
                    $query->select('user_id')
                        ->from('regforms')
                        ->whereColumn('users.id', 'regforms.user_id');
                })
                ->count();
                $data['bmapp']              = DB::connection('mysql5')->table('users')->Join('regforms', 'users.id', '=', 'regforms.user_id')
                ->where('users.role', 'user')
                ->where('regforms.appdata', 1)
                ->whereBetween('regforms.reg_date', [2023, 2024])
                ->whereExists(function ($query) {
                    $query->select('user_id')
                        ->from('regforms')
                        ->whereColumn('users.id', 'regforms.user_id');
                })
                ->count();

                $data['eKhidmat']           = DB::connection('mysql5')->table('users')->Join('regforms', 'users.id', '=', 'regforms.user_id')
                ->where('users.role', 'user')
                ->where('regforms.appdata', 2)
                ->whereBetween('regforms.reg_date', [2023, 2024])
                ->whereExists(function ($query) {
                    $query->select('user_id')
                        ->from('regforms')
                        ->whereColumn('users.id', 'regforms.user_id');
                })
                ->count();

                $data['serviceprovider']    = DB::connection('mysql5')->table('users')->Join('regforms', 'users.id', '=', 'regforms.user_id')
                ->where('users.role', 'user')
                ->where('regforms.appdata', 3)
                ->whereBetween('regforms.reg_date', [2023, 2024])
                ->whereExists(function ($query) {
                    $query->select('user_id')
                        ->from('regforms')
                        ->whereColumn('users.id', 'regforms.user_id');
                })
                ->count();
                                            return view('Minister.bmdashboard', [
                                                'data' => $data,
                                                'sel' => '23-24',
                                                'showdistrict' => $showdistrict,
                                                'totalapplication' => $totalapplication,
                                                'verified' => $verified,
                                                'checkcopy' => $checkcopy,
                                                'comverify' => $comverify,
                                                'barsub' => $barsub,
                                                'barpaid' => $barpaid,
                                                'barver' => $barver,
                                                'hideCard' => $hideCard,
                                                'categoryNames' => $categoryNames,
                                                'categoryCountsData' => $categoryCountsData,
                                                'cmVerifyData' => $cmVerifyData,
                                                'deoverifyData' => $deoverifyData,
                                                'comverifyData' => $comverifyData,
                                                'payconData' => $payconData,
                                                'districtApplications' => $districtApplications,
                                                'ddVerifyData' => $ddVerifyData,
                                                'ddrej'=> $ddrej,
                                                'comrej' => $comrej,
                                                'rejectedCounts' => $rejectedCounts,
                                                'totalfundutilization'=> $totalfundutilization,
                                                'adminSubmitted'=> $adminSubmitted,
                                                'totalapplicationFormatted'=> $totalapplicationFormatted,
                                                'funduutilization'=> $funduutilization,
                                            ]);
                                 
    }
}
