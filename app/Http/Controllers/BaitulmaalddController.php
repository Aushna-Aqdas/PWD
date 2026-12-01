<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Tehsil;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Validator, Redirect, Response, File;
use Illuminate\Http\Request;
use App\Models\Regform;
use App\Models\Disableform;
use App\Models\Educationform;
use App\Models\Marriageform;
use App\Models\Medicalform;
use GuzzleHttp\Client;
use App\Models\Fundreappropriation;
use Illuminate\Support\Facades\Http;
use App\Models\Funddistrict;
use Auth;


class BaitulmaalddController extends Controller
{
    public function showall(Request $request)
    {
        $category =  DB::connection('mysql5')->table('category_id')->get();
        $regform = DB::connection('mysql5')->select("SELECT *
                        from regforms
                        where category='$request->category'
                        and ddverify IS null");
        foreach ($regform as $data) {
            foreach ($category as $b) {
                if ($data->category == $b->id) {
                    $data->category = $b->name;
                }
            }
        }
        return view('Baitulmaaldd.showallregforms', compact('regform', 'category'));
    }

    public function ddview(Request $request)
    {
         if (!Auth::check()) {
        return redirect('/login');
    }
        $user       = Auth::user()->district;
        $tuser      = Auth::user()->tehsil;
        $dduserid   = Auth::user()->id;
        $tehsils    =  DB::connection('mysql5')->select("SELECT  tehsil
                        from assignddtotehsils where pwduser_id = $dduserid");
        if (empty($tehsils)) {
    return redirect()->back()->with('error', 'Kindly contact admin for access.');
}
        $t          = $tehsils[0]->tehsil;
        $assigntehsils =  DB::connection('mysql5')->select("SELECT  assigntehsils from assigntehsils where tehsils = $t");
        if (empty($assigntehsils)) {
    return redirect()->back()->with('error', 'Kindly contact admin for access.');
}
        $a          = $assigntehsils[0]->assigntehsils;
        $regformcount = DB::connection('mysql5')
            ->table('regforms')
            ->whereNull('ddverify')
            ->Where(function ($query) {
                $query->whereNull('dgoffice')
                    ->orWhere('dgverify', 'Yes');
            })
            ->whereRaw("tehsil IN $a")
            ->whereNull('archiveapplications')
            ->where('reg_date', '>=', '2023-01-01')
            ->count();
        $count      = DB::connection('mysql5')
            ->select("SELECT COUNT(*) as count FROM regforms
                            WHERE ddverify = 'Yes'
                            AND (dgoffice IS NULL OR dgverify = 'Yes')
                            AND assign_to IS NOT NULL
                            AND scancopy IS NULL
                            AND tehsil in $a
                            AND archiveapplications IS NULL
                            AND reg_date >= '2023-01-01'")[0]->count;
        $ddentries      = DB::connection('mysql5')
            ->select("SELECT * FROM regforms
                            WHERE print = 'Yes'
                            AND dgoffice IS NULL
                            AND scancopy IS NOT NULL
                            AND deoverify = 'Yes'
                            AND (comverify IS NULL OR comverify = 'Pending')
                            AND tehsil IN $a
                            AND archiveapplications IS NULL
                            AND (forwardoptions = 'DistrictCommittee' OR forwardoptions IS NULL)
                            AND reg_date >= '2023-01-01'");
        $countddcomittee = count($ddentries);
        $countpayment   = DB::connection('mysql5')
            ->select("SELECT COUNT(*) as count FROM regforms
                            WHERE comverify = 'Yes'
                            AND dgoffice IS NULL
                            AND tehsil in $a
                            AND archiveapplications IS NULL
                            AND (forwardoptions = 'DistrictCommittee' OR forwardoptions IS NULL)
                            AND reg_date >= '2023-01-01'
                            AND checkcopy IS NULL");
        $countResult        = $countpayment[0]->count;

        $countcheckcopy     = DB::connection('mysql5')
            ->select("SELECT COUNT(*) as count FROM regforms
                                    WHERE comverify = 'Yes'
                                    AND dgoffice IS NULL
                                    AND tehsil in $a
                                    AND archiveapplications IS NULL
                                    AND (forwardoptions = 'DistrictCommittee' OR forwardoptions IS NULL)
                                    AND reg_date >= '2023-01-01'
                                    AND checkcopy IS NOT NULL");
        $countcheck = $countcheckcopy[0]->count;

        $ddrejected     = DB::connection('mysql5')
            ->table('regforms')
            ->where('ddverify', '=', 'No')
            ->whereRaw("tehsil IN $a")
            ->whereNull('archiveapplications')
            ->where('reg_date', '>=', '2023-01-01')
            ->count();

        $deorejected = DB::connection('mysql5')
            ->table('regforms')
            ->where('deoverify', '=', 'No')
            ->whereRaw("tehsil IN $a")
            ->whereNull('archiveapplications')
            ->where('reg_date', '>=', '2023-01-01')
            ->count();

        $comrejected = DB::connection('mysql5')
            ->table('regforms')
            ->where('comverify', '=', 'No')
            ->whereRaw("tehsil IN $a")
            ->whereNull('archiveapplications')
            ->where('reg_date', '>=', '2023-01-01')
            ->count();
        return view('Baitulmaaldd.dddashboard', compact('regformcount', 'count', 'countddcomittee', 'countResult', 'ddrejected', 'deorejected', 'comrejected', 'countcheck'));
    }
    public function mkbview(Request $request)
    {
        $user       = Auth::user()->district;
        $tuser      = Auth::user()->tehsil;
        $dduserid   = Auth::user()->id;
        $tehsils    =  DB::connection('mysql5')->select("SELECT  tehsil
                        from assignddtotehsils where pwduser_id = $dduserid");
        $t          = $tehsils[0]->tehsil;
        $assigntehsils =  DB::connection('mysql5')->select("SELECT  assigntehsils from assigntehsils where tehsils = $t");
        $a          = $assigntehsils[0]->assigntehsils;
        


    $regformcount = DB::connection('mysql5')
    ->table('adwc_applications')
    ->leftJoin('regforms', 'adwc_applications.id', '=', 'regforms.adwc_applications_id')
    ->where('adwc_applications.response', 'application submitted successfully')
     ->whereRaw("adwc_applications.tehsil IN $a")
     ->whereNull('ddverify')
    ->count();


    $ddverifycount = DB::connection('mysql5')
    ->table('adwc_applications')
    ->leftJoin('regforms', 'adwc_applications.id', '=', 'regforms.adwc_applications_id')
    ->where('adwc_applications.response', 'application submitted successfully')
     ->whereRaw("adwc_applications.tehsil IN $a")
     ->where('regforms.ddverify','Yes')
     ->whereNotNull('regforms.assign_to')
    ->count();

    $ddrejected = DB::connection('mysql5')
    ->table('adwc_applications')
    ->leftJoin('regforms', 'adwc_applications.id', '=', 'regforms.adwc_applications_id')
    ->where('adwc_applications.response', 'application submitted successfully')
     ->whereRaw("adwc_applications.tehsil IN $a")
     ->where('regforms.ddverify','No')
     ->whereNotNull('regforms.assign_to')
    ->count();
        $count      = DB::connection('mysql5')
            ->select("SELECT COUNT(*) as count FROM regforms
                            WHERE ddverify = 'Yes'
                            AND (dgoffice IS NULL OR dgverify = 'Yes')
                            AND assign_to IS NOT NULL
                            AND scancopy IS NULL
                            AND tehsil in $a
                            AND archiveapplications IS NULL
                            AND reg_date >= '2023-01-01'")[0]->count;
        $ddentries      = DB::connection('mysql5')
            ->select("SELECT * FROM regforms
                            WHERE print = 'Yes'
                            AND dgoffice IS NULL
                            AND scancopy IS NOT NULL
                            AND deoverify = 'Yes'
                            AND (comverify IS NULL OR comverify = 'Pending')
                            AND tehsil IN $a
                            AND archiveapplications IS NULL
                            AND (forwardoptions = 'DistrictCommittee' OR forwardoptions IS NULL)
                            AND reg_date >= '2023-01-01'");
        $countddcomittee = count($ddentries);
        $countpayment   = DB::connection('mysql5')
            ->select("SELECT COUNT(*) as count FROM regforms
                            WHERE comverify = 'Yes'
                            AND dgoffice IS NULL
                            AND tehsil in $a
                            AND archiveapplications IS NULL
                            AND (forwardoptions = 'DistrictCommittee' OR forwardoptions IS NULL)
                            AND reg_date >= '2023-01-01'
                            AND checkcopy IS NULL");
        $countResult        = $countpayment[0]->count;

        $countcheckcopy     = DB::connection('mysql5')
            ->select("SELECT COUNT(*) as count FROM regforms
                                    WHERE comverify = 'Yes'
                                    AND dgoffice IS NULL
                                    AND tehsil in $a
                                    AND archiveapplications IS NULL
                                    AND (forwardoptions = 'DistrictCommittee' OR forwardoptions IS NULL)
                                    AND reg_date >= '2023-01-01'
                                    AND checkcopy IS NOT NULL");
        $countcheck = $countcheckcopy[0]->count;

        $deorejected = DB::connection('mysql5')
            ->table('regforms')
            ->where('deoverify', '=', 'No')
            ->whereRaw("tehsil IN $a")
            ->whereNull('archiveapplications')
            ->where('reg_date', '>=', '2023-01-01')
            ->count();

        $comrejected = DB::connection('mysql5')
            ->table('regforms')
            ->where('comverify', '=', 'No')
            ->whereRaw("tehsil IN $a")
            ->whereNull('archiveapplications')
            ->where('reg_date', '>=', '2023-01-01')
            ->count();
        return view('mkb.mkbdashboard', compact('regformcount','ddverifycount','count', 'countddcomittee', 'countResult', 'ddrejected', 'deorejected', 'comrejected', 'countcheck'));
    }
    public function ddshow(Request $request)
    {

        $user           = Auth::user()->district;
        $tuser          = Auth::user()->tehsil;
        $dduserid       = Auth::user()->id;
        $tehsils        =  DB::connection('mysql5')->select("SELECT  tehsil from assignddtotehsils where pwduser_id = $dduserid");
        $t              = $tehsils[0]->tehsil;
        $assigntehsils  =  DB::connection('mysql5')->select("SELECT  assigntehsils from assigntehsils where tehsils = $t");
        $a              = $assigntehsils[0]->assigntehsils;
        $ddentries      = DB::connection('mysql5')->select("SELECT * from regforms where category='$request->category' and ddverify IS null and (dgoffice IS NULL OR dgverify = 'Yes') and tehsil in $a and archiveapplications is null and reg_date >= '2023-01-01'");
        $category       =  DB::connection('mysql5')->select("SELECT * from category_id");
        $matchtesil     =  DB::connection('mysql5')->select("SELECT * from tehsils");
        $matchdistrict     =  DB::connection('mysql5')->select("SELECT * from districts");
        // $memberNames    = User::on('mysql5')
        //     ->whereHas('roles', function ($query) {
        //         $query->where('name', 'member');
        //     })
        //     ->whereRaw("tehsil_id IN $a")
        //     ->select('id', 'name')
        //     ->get();

       $memberNames = collect([
        (object) [
            'id' => Auth::user()->id,
            'name' => 'Deputy director/Secretary'
        ]
    ]);
        foreach ($ddentries as $data) {
            foreach ($category as $b) {
                if ($data->category == $b->id) {
                    $data->category = $b->cname;
                }
            }
        }
        foreach ($ddentries as $data) {
            foreach ($matchtesil as $b) {
                if ($data->tehsil == $b->id) {
                    $data->tehsil = $b->tname;
                }
            }
        }
        return view('Baitulmaaldd.ddentries', compact('ddentries', 'memberNames','matchtesil','matchdistrict'));
    }
    public function mkbshow(Request $request)
    {
        $user           = Auth::user()->district;
        $tuser          = Auth::user()->tehsil;
        $dduserid       = Auth::user()->id;
        $tehsils        =  DB::connection('mysql5')->select("SELECT  tehsil from assignddtotehsils where pwduser_id = $dduserid");
        $t              = $tehsils[0]->tehsil;
        $assigntehsils  =  DB::connection('mysql5')->select("SELECT  assigntehsils from assigntehsils where tehsils = $t");
        $a              = $assigntehsils[0]->assigntehsils;
$ddentries = DB::connection('mysql5')->select("
    SELECT 
        adwc_applications.*,
        regforms.assign_to as reg_assign_to,
        regforms.id as regform_id,
        regforms.ddverify as mkbddverify,  -- comma added and table name fixed
        regforms.created_at as reg_created_at
    FROM adwc_applications
    LEFT JOIN regforms 
        ON adwc_applications.id = regforms.adwc_applications_id
    WHERE adwc_applications.response = 'application submitted successfully'
    AND adwc_applications.tehsil IN $a
    AND regforms.ddverify IS NULL  -- check the actual column
");


        $matchtesil     =  DB::connection('mysql5')->select("SELECT * from tehsils");
        $matchdistrict     =  DB::connection('mysql5')->select("SELECT * from districts");
        $memberNames    = User::on('mysql5')
            ->whereHas('roles', function ($query) {
                $query->where('name', 'member');
            })
            ->whereRaw("tehsil_id IN $a")
            ->select('id', 'name')
            ->get();
        

    //    $memberNames = collect([
    //     (object) [
    //         'id' => Auth::user()->id,
    //         'name' => 'Deputy director/Secretary'
    //     ]
    // ]);
        
        foreach ($ddentries as $data) {
            foreach ($matchtesil as $b) {
                if ($data->tehsil == $b->id) {
                    $data->tehsil = $b->tname;
                }
            }
        }
        return view('mkb.mkbentries', compact('ddentries', 'memberNames','matchtesil','matchdistrict'));
    }
public function bmcomplaint(Request $request)
{

    $dduserid   = Auth::user()->id;
    $tehsils    =  DB::connection('mysql5')->select("SELECT  tehsil
                    from assignddtotehsils where pwduser_id = $dduserid");
    $t          = $tehsils[0]->tehsil;
    $assigntehsils =  DB::connection('mysql5')->select("SELECT  assigntehsils from assigntehsils where tehsils = $t");
    $a          = $assigntehsils[0]->assigntehsils;




    $district=Auth::user()->district;
    $districts  =  DB::connection('mysql5')->select("SELECT * from districts");
    $districtName = null;
 foreach ($districts as $dist) {
    if ($dist->id == $district) {
        $districtName = $dist->dname;
        break;
    }
}


    $client = new \GuzzleHttp\Client();
    $url = 'https://complaint-swbm-mis.punjab.gov.pk/api/withdrawcomplaintsdistrictwise/'.$district;

    try {
        $trackResponse = $client->request('GET', $url, [
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ],
        ]);

        // Check if $trackResponse is valid
        if ($trackResponse && $trackResponse->getStatusCode() === 200) {
            $trackData = json_decode($trackResponse->getBody());

            // $complains = [];
            // foreach($trackData as $dat){
            //     $dat = DB::connection('mysql5')->select("SELECT regforms.id, regforms.ddverify, regforms.reg_date,
            //         FROM regforms
            //         WHERE regforms.cnic = $cnic
            //     ");
            // }
            // dd($trackData);
            // Check if complaints exist
            if (isset($trackData->complaints_districtwise->$districtName) && count($trackData->complaints_districtwise->$districtName) > 0) {

                foreach ($trackData->complaints_districtwise->$districtName as $complaint) {
                    $cnic = $complaint->cnic;
                    $authTehsilId = auth()->user()->tehsil_id;
                    $data = DB::connection('mysql5')->select("SELECT id, ddverify,reg_date
                    FROM regforms
                    WHERE cnic = '$cnic'
                ");

                     if (!empty($data)) {
                        $regform = $data[0];
                    } else {

                        $regform = null;
                    }
                }

            } else {

                $regform = null;

            }
        } else {
            // Handle case where the response code is not 200
            $trackData = null; // or any default value as needed
        }
    } catch (RequestException $e) {
        // Handle Guzzle HTTP request exceptions
        $trackData = null; // or handle the error accordingly
    }

$data = is_string($trackData) ? json_decode($trackData, true) : (array) $trackData;
$complaints = $data['complaints_districtwise'];
if($complaints != []){
    $complaints = $complaints->$districtName;
}


foreach ($complaints as &$complaint) {
    $cnic = $complaint->cnic ?? null;

    if ($cnic) {
        $userDetails = DB::connection('mysql5')->select("SELECT cnic, id AS users_id, tehsil_id
        FROM users
        WHERE cnic = $cnic
        AND tehsil_id IN $a
    ");



        if ($userDetails) {
            $firstUserDetail = (array)$userDetails[0];
            $complaint->users_id = $firstUserDetail['users_id'];
            $complaint->tehsil_id = $firstUserDetail['tehsil_id'];
        }else{
            return back()->with('seconderror', 'Data not found for some complaints');
        }

    }
}
// dd($trackData);

    return view('Baitulmaaldd.bmcomplaint', compact('trackData', 'regform','districtName'));
}
public function monthlyreport(){
    $user       = Auth::user()->district;
    $tuser      = Auth::user()->tehsil;
    $dduserid   = Auth::user()->id;
    $tehsils    = DB::connection('mysql5')->select("SELECT  tehsil from assignddtotehsils where pwduser_id = $dduserid");
    $t = $tehsils[0]->tehsil;


    $regform = DB::connection('mysql5')
    ->table('funds')
    ->where('tehsil', '=', $t)
    ->leftJoin('funddistricts', 'funddistricts.id', '=', 'funds.district')
    ->leftJoin('committees', 'funddistrict_id', '=', 'funddistricts.id')
    ->select(
        'funds.mintransgender', 'funds.minngo', 'funds.minoutrightpwd',
        'funds.mineducation', 'funds.minmarriage', 'funds.minmedical',
        'funds.minadminexpenses', 'funds.minrecoveryloan',
        'funds.minbankdonation', 'funds.minrozgar',
        'funds.transgender', 'funds.ngo', 'funds.sumgrantpwd',
        'funds.education', 'funds.marriage', 'funds.medical',
        'funds.adminexpenses', 'funds.recoveryloan',
        'funds.bankdonation', 'funds.rozgar',
        'funds.tfund',
        'committees.meeting_date',
        DB::raw('MIN(meeting_minutes) as meeting_minutes') // Use MIN to show one meeting_minutes
    )
    ->groupBy('committees.meeting_date')
    ->get();

//     $totalSum = 0;

// foreach ($regform as $data) {
//     $totalSum += $data->minrozgar + $data->minngo + $data->minoutrightpwd +
//                  $data->mintransgender + $data->mineducation + $data->minmarriage +
//                  $data->minmedical + $data->minadminexpenses +
//                  $data->minrecoveryloan + $data->minbankdonation;
// }






    return view('Baitulmaaldd.monthlyreport',compact('regform'));
}


    public function destroyregform(Request $request)
    {
        $data = $this->validate($request, [
            'delete_remarks' => '',
            'confirm' =>'',
            'id' =>'',
            'resolved_complaint_type' =>'',
            // 'user_id'=>auth::user()->id,
        ]);
       $ids=DB::connection('mysql5')->select("SELECT id,ddverify,reg_date from regforms where cnic=$request->cnic");
       $id=$ids[0]->id;
       $ddverify = $ids[0]->ddverify;
       $reg_date = $ids[0]->reg_date;

        $regform = DB::connection('mysql5')->select("UPDATE regforms SET delete_remarks = '$request->delete_remarks' where id=$id");
        // Find the entry in the regform table using the 'mysql5' connection
        if($request->confirm =='yes'){
        $entry = DB::connection('mysql5')->table('regforms')->find($id);

        if ($entry) {
            // Insert the entry into the regformsdelete table before deleting it from regform
            DB::connection('mysql5')->table('regformsdelete')->insert([
                'user_id' => $entry->user_id,
                'district' => $entry->district,
                'tehsil' => $entry->tehsil,
                'image' => $entry->image,
                'category' => $entry->category,
                'disable' => $entry->disable,
                'pcrdp' => $entry->pcrdp,
                'applicantname' => $entry->applicantname,
                'fathername' => $entry->fathername,
                'cnic' => $entry->cnic,
                'contact' => $entry->contact,
                'dob' => $entry->dob,
                'agegroup' => $entry->agegroup,
                'gender' => $entry->gender,
                'address' => $entry->address,
                'paddress' => $entry->paddress,
                'yourincome' => $entry->yourincome,
                'parentincome' => $entry->parentincome,
                'affidavite' => $entry->affidavite,
                'otherservice' => $entry->otherservice,
                'delete_remarks' => $entry->delete_remarks,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // For each related table, fetch the entry, insert into the corresponding delete table, and then delete from the original table

            // Handle disableform
            $disableEntry = DB::connection('mysql5')->table('disableforms')->where('regform_id', $id)->first();
            if ($disableEntry) {
                DB::connection('mysql5')->table('disableformdelete')->insert([
                    'regform_id' => $disableEntry->regform_id,
                    'residence' =>$disableEntry->residence,
                    'houserent' => $disableEntry->houserent,
                    'skill' => $disableEntry->skill,
                    'expensedetail' =>$disableEntry->expensedetail,
                    'need' => $disableEntry->need,
                    'purpose' => $disableEntry->purpose,
                    'property' => $disableEntry->property,
                    'deathcerti' => $disableEntry->deathcerti,
                    'disablecerti' => $disableEntry->disablecerti,
                    'cnicfront' => $disableEntry->cnicfront,
                    'backcnic' => $disableEntry->backcnic,
                    'needymedicalreport' => $disableEntry->needymedicalreport,
                    'source' => $disableEntry->source,
                    'appdata' => $disableEntry->appdata,
                    'created_at' => now(),
                    'updated_at' => now()
                ]); // Convert object to array for insertion
                DB::connection('mysql5')->table('disableforms')->where('regform_id', $id)->delete();
            }

            // Handle marriageform
            $marriageEntry = DB::connection('mysql5')->table('marriageforms')->where('regform_id', $id)->first();
            if ($marriageEntry) {
                DB::connection('mysql5')->table('marriageformdelete')->insert([
                    'regform_id' => $marriageEntry->regform_id,
                    'sourceofincome' =>$marriageEntry->sourceofincome,
                    'fgcnicnumber' => $marriageEntry->fgcnicnumber,
                    'bridename' => $marriageEntry->bridename,
                    'bridecnic' =>$marriageEntry->bridecnic,
                    'brideage' => $marriageEntry->brideage,
                    'groomname' => $marriageEntry->groomname,
                    'groomfathername' => $marriageEntry->groomfathername,
                    'groomcnic' =>$marriageEntry->groomcnic,
                    'groomaddress' => $marriageEntry->groomaddress,
                    'income' =>$marriageEntry->income,
                    'married' => $marriageEntry->married,
                    'margdate' => $marriageEntry->margdate,
                    'adate' => $marriageEntry->adate,
                    'regname' => $marriageEntry->regname,
                    'regaddress' => $marriageEntry->regaddress,
                    'nikahnama' => $marriageEntry->nikahnama,
                    'groomcnicfront' => $marriageEntry->groomcnicfront,
                    'groomcnicback' => $marriageEntry->groomcnicback,
                    'bridecnicfront' => $marriageEntry->bridecnicfront,
                    'bridecnicback' => $marriageEntry->bridecnicback,
                    'source' => $marriageEntry->source,
                    'appdata' => $marriageEntry->appdata,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                DB::connection('mysql5')->table('marriageforms')->where('regform_id', $id)->delete();
            }

            // Handle medicalform
            $medicalEntry = DB::connection('mysql5')->table('medicalforms')->where('regform_id', $id)->first();
            if ($medicalEntry) {
                DB::connection('mysql5')->table('medicalformdelete')->insert([
                    'regform_id' => $medicalEntry->regform_id,
                    'residence' =>$medicalEntry->residence,
                    'houserent' => $medicalEntry->houserent,
                    'disease' => $medicalEntry->disease,
                    'expensedetail' =>$medicalEntry->expensedetail,
                    'treatmentfrom' => $medicalEntry->treatmentfrom,
                    'treatmentexpense' => $medicalEntry->treatmentexpense,
                    'name' => $medicalEntry->name,
                    'fname' =>$medicalEntry->fname,
                    'cnic' => $medicalEntry->cnic,
                    'medicalreport' =>$medicalEntry->medicalreport,
                    'address' => $medicalEntry->address,
                    'paddress' => $medicalEntry->paddress,
                    'relation' => $medicalEntry->relation,
                    'fcnic' => $medicalEntry->fcnic,
                    'fcnicback' => $medicalEntry->fcnicback,
                    'source' => $medicalEntry->source,
                    'appdata' => $medicalEntry->appdata,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                DB::connection('mysql5')->table('medicalforms')->where('regform_id', $id)->delete();
            }

            // Handle educationform
            $educationEntry = DB::connection('mysql5')->table('educationforms')->where('regform_id', $id)->first();
            if ($educationEntry) {
                DB::connection('mysql5')->table('educationformdelete')->insert([
                    'regform_id' => $educationEntry->regform_id,
                    'studentname' =>$educationEntry->studentname,
                    'studentcnic' => $educationEntry->studentcnic,
                    'relation' => $educationEntry->relation,
                    'rollnumber' =>$educationEntry->rollnumber,
                    'schoolname' => $educationEntry->schoolname,
                    'grade' => $educationEntry->grade,
                    'tmarks' => $educationEntry->tmarks,
                    'obmarks' => $educationEntry->obmarks,
                    'fcnic' => $educationEntry->fcnic,
                    'fcnicback' => $educationEntry->fcnicback,
                    'scnic' => $educationEntry->scnic,
                    'scnicback' => $educationEntry->scnicback,
                    'slip' => $educationEntry->slip,
                    'deathcerti' => $educationEntry->deathcerti,
                    'disablecerti' => $educationEntry->disablecerti,
                    'admcerti' => $educationEntry->admcerti,
                    'resultcard' => $educationEntry->resultcard,
                    'scholcerti' => $educationEntry->scholcerti,
                    'hostelcerti' => $educationEntry->hostelcerti,
                    'nohostelcerti' => $educationEntry->nohostelcerti,
                    'source' => $educationEntry->source,
                    'appdata' => $educationEntry->appdata,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                DB::connection('mysql5')->table('educationforms')->where('regform_id', $id)->delete();
            }

            // Delete the entry from the regform table
            DB::connection('mysql5')->table('regforms')->where('id', $id)->delete();
            $resolved_userid = auth()->user()->id;
            $complainData = [
                'complaint_id' => $request->id,
                'current_status' => 'resolved',
                'remarks' => $request->delete_remarks,
                'resolution_type' => '1',
                'resolved_id' => $resolved_userid,
            ];
            $response = Http::post('https://complaint-swbm-mis.punjab.gov.pk/api/withdraw-resolvedstatus', $complainData);

            return redirect()->back()->with('success', 'Entry and related data deleted successfully.');
        }else{
            return redirect()->back()->with('error', 'Entry not found.');
        }
    }
    $resolved_userid = auth()->user()->id;
    $complainData = [
        'complaint_id' => $request->id,
        'current_status' => 'resolved',
        'remarks' => $request->delete_remarks,
        'resolution_type' => '1',
        'resolved_id' => $resolved_userid,
    ];
    $response = Http::post('https://complaint-swbm-mis.punjab.gov.pk/api/withdraw-resolvedstatus', $complainData);

    return redirect()->back();

    }



    public function ddverifyshow(Request $request)
    {
        $user           = Auth::user()->district;
        $tuser          = Auth::user()->tehsil;
        $dduserid       = Auth::user()->id;
        $tehsils        =  DB::connection('mysql5')->select("SELECT  tehsil from assignddtotehsils where pwduser_id = $dduserid");
        $t              = $tehsils[0]->tehsil;
        $assigntehsils  =  DB::connection('mysql5')->select("SELECT  assigntehsils from assigntehsils where tehsils = $t");
        $a = $assigntehsils[0]->assigntehsils;

        $ddentries = DB::connection('mysql5')
            ->select("SELECT * FROM regforms
                        WHERE ddverify = 'Yes'
                        AND assign_to IS NOT NULL
                        AND (dgoffice IS NULL OR dgverify = 'Yes')
                        AND scancopy IS NULL
                        AND tehsil in $a
                        AND archiveapplications IS NULL
                        AND reg_date >= '2023-01-01'");

        $category   =  DB::connection('mysql5')->select("SELECT * from category_id");
        $matchtesil =  DB::connection('mysql5')->select("SELECT * from tehsils");
        $memberNames = collect([
        (object) [
            'id' => Auth::user()->id,
            'name' => 'Deputy director/Secretary'
        ]
    ]);

        foreach ($ddentries as $data) {
            foreach ($category as $b) {
                if ($data->category == $b->id) {
                    $data->category = $b->cname;
                }
            }
        }
        foreach ($ddentries as $data) {
            foreach ($matchtesil as $b) {
                if ($data->tehsil == $b->id) {
                    $data->tehsil = $b->tname;
                }
            }
        }
        return view('Baitulmaaldd.ddverifyentries', compact('ddentries', 'memberNames'));
    }

     public function ddverifyshowmkb(Request $request)
    {
        $user           = Auth::user()->district;
        $tuser          = Auth::user()->tehsil;
        $dduserid       = Auth::user()->id;
        $tehsils        =  DB::connection('mysql5')->select("SELECT  tehsil from assignddtotehsils where pwduser_id = $dduserid");
        $t              = $tehsils[0]->tehsil;
        $assigntehsils  =  DB::connection('mysql5')->select("SELECT  assigntehsils from assigntehsils where tehsils = $t");
        $a = $assigntehsils[0]->assigntehsils;

        


$ddentries = DB::connection('mysql5')
    ->select("
        SELECT adwc_applications.*, regforms.*
        FROM adwc_applications
        LEFT JOIN regforms 
            ON adwc_applications.id = regforms.adwc_applications_id
        WHERE regforms.ddverify = 'Yes'
            AND adwc_applications.response = 'application submitted successfully'
            AND regforms.assign_to IS NOT NULL
            AND regforms.tehsil IN $a
    ");



        $category   =  DB::connection('mysql5')->select("SELECT * from category_id");
        $matchtesil =  DB::connection('mysql5')->select("SELECT * from tehsils");
   $memberNames    = User::on('mysql5')
            ->whereHas('roles', function ($query) {
                $query->where('name', 'member');
            })
            ->whereRaw("tehsil_id IN $a")
            ->select('id', 'name')
            ->get();

        foreach ($ddentries as $data) {
            foreach ($category as $b) {
                if ($data->category == $b->id) {
                    $data->category = $b->cname;
                }
            }
        }
        foreach ($ddentries as $data) {
            foreach ($matchtesil as $b) {
                if ($data->tehsil == $b->id) {
                    $data->tehsil = $b->tname;
                }
            }
        }
        return view('mkb.ddverifyentriesmkb', compact('ddentries', 'memberNames'));
    }
    public function ddrejectshow(Request $request)
    {

        $user       = Auth::user()->district;
        $tuser      = Auth::user()->tehsil;
        $dduserid   = Auth::user()->id;
        $tehsils    = DB::connection('mysql5')->select("SELECT  tehsil from assignddtotehsils where pwduser_id = $dduserid");
        $t          = $tehsils[0]->tehsil;
        $assigntehsils =  DB::connection('mysql5')->select("SELECT  assigntehsils from assigntehsils where tehsils = $t");
        $a          = $assigntehsils[0]->assigntehsils;

        $ddentries = DB::connection('mysql5')
            ->select("SELECT * FROM regforms
                      WHERE ddverify = 'No'
                      AND tehsil in $a
                      AND archiveapplications IS NULL
                      AND reg_date >= '2023-01-01'");


        $category =  DB::connection('mysql5')->select("SELECT * from category_id");
        $memberNames = User::on('mysql5')
            ->whereHas('roles', function ($query) {
                $query->where('name', 'member');
            })
            ->pluck('name');

        $tehsilEntries = DB::connection('mysql5')
            ->table('tehsils')
            ->get();

        foreach ($ddentries as $data) {
            foreach ($tehsilEntries as $b) {
                if ($data->tehsil == $b->id) {
                    $data->tehsil = $b->tname;
                }
            }
        }

        foreach ($ddentries as $data) {
            foreach ($category as $b) {
                if ($data->category == $b->id) {
                    $data->category = $b->cname;
                }
            }
        }
        return view('Baitulmaaldd.ddrejectentries', compact('ddentries', 'memberNames'));
    }
    public function ddrejectshowmkb(Request $request)
    {

        $user       = Auth::user()->district;
        $tuser      = Auth::user()->tehsil;
        $dduserid   = Auth::user()->id;
        $tehsils    = DB::connection('mysql5')->select("SELECT  tehsil from assignddtotehsils where pwduser_id = $dduserid");
        $t          = $tehsils[0]->tehsil;
        $assigntehsils =  DB::connection('mysql5')->select("SELECT  assigntehsils from assigntehsils where tehsils = $t");
        $a          = $assigntehsils[0]->assigntehsils;

        $ddentries = DB::connection('mysql5')
->select("SELECT adwc_applications.*, regforms.*
        FROM adwc_applications
        LEFT JOIN regforms 
            ON adwc_applications.id = regforms.adwc_applications_id
        WHERE regforms.ddverify = 'No'
        AND adwc_applications.response = 'application submitted successfully'
        AND regforms.assign_to IS NOT NULL
        AND regforms.tehsil IN $a
    ");


        $category =  DB::connection('mysql5')->select("SELECT * from category_id");
        $memberNames = User::on('mysql5')
            ->whereHas('roles', function ($query) {
                $query->where('name', 'member');
            })
            ->pluck('name');

        $tehsilEntries = DB::connection('mysql5')
            ->table('tehsils')
            ->get();

        foreach ($ddentries as $data) {
            foreach ($tehsilEntries as $b) {
                if ($data->tehsil == $b->id) {
                    $data->tehsil = $b->tname;
                }
            }
        }

        foreach ($ddentries as $data) {
            foreach ($category as $b) {
                if ($data->category == $b->id) {
                    $data->category = $b->cname;
                }
            }
        }
        return view('mkb.ddrejectentriesmkb', compact('ddentries', 'memberNames'));
    }
    public function deorejectshow(Request $request)
    {
        $user       = Auth::user()->district;
        $tuser      = Auth::user()->tehsil;
        $dduserid   = Auth::user()->id;
        $tehsils    =  DB::connection('mysql5')->select("SELECT  tehsil from assignddtotehsils where pwduser_id = $dduserid");
        $t = $tehsils[0]->tehsil;
        $assigntehsils =  DB::connection('mysql5')->select("SELECT  assigntehsils from assigntehsils where tehsils = $t");
        $a = $assigntehsils[0]->assigntehsils;
        $ddentries = DB::connection('mysql5')
            ->select("SELECT * FROM regforms
                      WHERE deoverify = 'No'
                      AND tehsil in $a
                      AND archiveapplications IS NULL
                      AND reg_date >= '2023-01-01'");

        $category =  DB::connection('mysql5')->select("SELECT * from category_id");
        $memberNames = User::on('mysql5')
            ->whereHas('roles', function ($query) {
                $query->where('name', 'member');
            })
            ->pluck('name');

        $tehsilEntries = DB::connection('mysql5')
            ->table('tehsils')
            ->get();

        foreach ($ddentries as $data) {
            foreach ($tehsilEntries as $b) {
                if ($data->tehsil == $b->id) {
                    $data->tehsil = $b->tname;
                }
            }
        }

        foreach ($ddentries as $data) {
            foreach ($category as $b) {
                if ($data->category == $b->id) {
                    $data->category = $b->cname;
                }
            }
        }
        return view('Baitulmaaldd.deorejectentries', compact('ddentries', 'memberNames'));
    }
    public function comrejectshow(Request $request)
    {
        $user               = Auth::user()->district;
        $tuser              = Auth::user()->tehsil;
        $dduserid           = Auth::user()->id;
        $tehsils            = DB::connection('mysql5')->select("SELECT  tehsil from assignddtotehsils where pwduser_id = $dduserid");
        $t = $tehsils[0]->tehsil;
        $assigntehsils =  DB::connection('mysql5')->select("SELECT  assigntehsils from assigntehsils where tehsils = $t");
        $a = $assigntehsils[0]->assigntehsils;

        $ddentries = DB::connection('mysql5')
            ->select("SELECT * FROM regforms
                      WHERE comverify = 'No'
                      AND tehsil in $a
                      AND archiveapplications IS NULL
                      AND reg_date >= '2023-01-01'");

        $category =  DB::connection('mysql5')->select("SELECT * from category_id");
        $memberNames = User::on('mysql5')
            ->whereHas('roles', function ($query) {
                $query->where('name', 'member');
            })
            ->pluck('name');

        $tehsilEntries = DB::connection('mysql5')
            ->table('tehsils')
            ->get();

        foreach ($ddentries as $data) {
            foreach ($tehsilEntries as $b) {
                if ($data->tehsil == $b->id) {
                    $data->tehsil = $b->tname;
                }
            }
        }

        foreach ($ddentries as $data) {
            foreach ($category as $b) {
                if ($data->category == $b->id) {
                    $data->category = $b->cname;
                }
            }
        }
        return view('Baitulmaaldd.comrejectentries', compact('ddentries', 'memberNames'));
    }



public function ddcomitteshow(Request $request)
    {


        $user       = Auth::user()->district;
        $tuser      = Auth::user()->tehsil;
        $dduserid   = Auth::user()->id;
        $tehsils    = DB::connection('mysql5')->select("SELECT  tehsil from assignddtotehsils where pwduser_id = $dduserid");
        $t = $tehsils[0]->tehsil;
        $assigntehsils =  DB::connection('mysql5')->select("SELECT  assigntehsils from assigntehsils where tehsils = $t");
        $a = $assigntehsils[0]->assigntehsils;
        $fundid =DB::connection('mysql5')->select("SELECT  id from funddistricts where tehsil = $t");
        $fid = $fundid[0]->id;
        $reappropriation =  DB::connection('mysql5')->select("SELECT * from fundreappropriations where funddistrict_id = $fid");

        if(!empty($reappropriation) && $reappropriation[0]->ameenapprovel == null){

            $status = 'ضلعی بیت المال کمیٹی کا اجلاس نہیں ہو سکتا۔ کیونکہ دوبارہ مختص فنڈ کے لیے درخواست منظور نہیں ہوئی ہے۔';

            $funds = DB::connection('mysql5')
            ->table('funds')
            ->where('tehsil', '=', $t)
            ->leftJoin('funddistricts', 'funddistricts.id', '=', 'funds.district')
            ->select(
                'funds.mineducation',
                'funds.minoutrightpwd',
                'funds.minmarriage',
                'funds.minmedical',
                'funds.mintransgender',
                'funds.committeeeducation',
                'funds.committeeoutrightpwd',
                'funds.committeemarriage',
                'funds.committeemedical'
            )
            ->get();

            $ddentries = DB::connection('mysql5')
            ->select("SELECT * FROM regforms
                        WHERE print = 'Yes'
                        AND scancopy IS NOT NULL
                        AND (comverify IS NULL OR comverify = 'Pending')
                        AND deoverify = 'Yes'
                        AND tehsil in $a
                        AND archiveapplications IS NULL
                        AND (forwardoptions = 'DistrictCommittee' OR forwardoptions IS NULL)
                        AND reg_date >= '2023-01-01'");

        $category =  DB::connection('mysql5')->select("SELECT * from category_id");
        return view('Baitulmaaldd.ddcomitteshows', compact('ddentries','funds', 'category'))->with('status', $status);
        }
        else{

        $funds = DB::connection('mysql5')
    ->table('funds')
    ->where('tehsil', '=', $t)
    ->leftJoin('funddistricts', 'funddistricts.id', '=', 'funds.district')
    ->select(
        'funds.mineducation',
        'funds.minoutrightpwd',
        'funds.minmarriage',
        'funds.minmedical',
        'funds.mintransgender',
        'funds.committeeeducation',
        'funds.committeeoutrightpwd',
        'funds.committeemarriage',
        'funds.committeemedical'
    )
    ->get();

            $ddentries = DB::connection('mysql5')
            ->select("SELECT * FROM regforms
                        WHERE print = 'Yes'
                        AND scancopy IS NOT NULL
                        AND dgoffice IS NULL
                        AND (comverify IS NULL OR comverify = 'Pending')
                        AND deoverify = 'Yes'
                        AND tehsil in $a
                        AND archiveapplications IS NULL
                        AND (forwardoptions = 'DistrictCommittee' OR forwardoptions IS NULL)
                        AND reg_date >= '2023-01-01'");



        $category =  DB::connection('mysql5')->select("SELECT * from category_id");

        return view('Baitulmaaldd.ddcomitteshow', compact('ddentries','funds', 'category'));
        }
    }

    // public function ddcomitteshow(Request $request)
    // {
    //     $user       = Auth::user()->district;
    //     $tuser      = Auth::user()->tehsil;
    //     $dduserid   = Auth::user()->id;
    //     $tehsils    = DB::connection('mysql5')->select("SELECT  tehsil from assignddtotehsils where pwduser_id = $dduserid");
    //     $t = $tehsils[0]->tehsil;
    //     $assigntehsils =  DB::connection('mysql5')->select("SELECT  assigntehsils from assigntehsils where tehsils = $t");
    //     $a = $assigntehsils[0]->assigntehsils;

    //     $ddentries = DB::connection('mysql5')
    //         ->select("SELECT * FROM regforms
    //                     WHERE print = 'Yes'
    //                     AND scancopy IS NOT NULL
    //                     AND dgoffice IS NULL
    //                     AND (comverify IS NULL OR comverify = 'Pending')
    //                     AND deoverify = 'Yes'
    //                     AND tehsil in $a
    //                     AND reg_date >= '2023-01-01'");

    //     $fundeducation = DB::connection('mysql5')
    //         ->table('funds')
    //         ->where('tehsil', '=', $t)
    //         ->leftJoin('funddistricts', 'funddistricts.id', '=', 'funds.district')
    //         ->pluck('mineducation');

    //     $funddisable = DB::connection('mysql5')
    //         ->table('funds')
    //         ->where('tehsil', '=', $t)
    //         ->leftJoin('funddistricts', 'funddistricts.id', '=', 'funds.district')
    //         ->pluck('minoutrightpwd');

    //     $fundmarriage = DB::connection('mysql5')
    //         ->table('funds')
    //         ->where('tehsil', '=', $t)
    //         ->leftJoin('funddistricts', 'funddistricts.id', '=', 'funds.district')
    //         ->pluck('minmarriage');

    //     $fundmedical = DB::connection('mysql5')
    //         ->table('funds')
    //         ->where('tehsil', '=', $t)
    //         ->leftJoin('funddistricts', 'funddistricts.id', '=', 'funds.district')
    //         ->pluck('minmedical');
    //         $fundtransgender = DB::connection('mysql5')
    //         ->table('funds')
    //         ->where('tehsil', '=', $t)
    //         ->leftJoin('funddistricts', 'funddistricts.id', '=', 'funds.district')
    //         ->pluck('mintransgender');



    //     $category =  DB::connection('mysql5')->select("SELECT * from category_id");

    //     return view('Baitulmaaldd.ddcomitteshow', compact('ddentries', 'fundeducation','fundtransgender', 'funddisable', 'fundmarriage', 'fundmedical', 'category'));
    // }
    public function ddpayment(Request $request)
    {
        $user       = Auth::user()->district;
        $tuser      = Auth::user()->tehsil;
        $dduserid   = Auth::user()->id;
        $tehsils    = DB::connection('mysql5')->select("SELECT  tehsil from assignddtotehsils where pwduser_id = $dduserid");
        $t = $tehsils[0]->tehsil;
        $assigntehsils = DB::connection('mysql5')->select("SELECT  assigntehsils from assigntehsils where tehsils = $t");
        $a = $assigntehsils[0]->assigntehsils;
        $ddentries = DB::connection('mysql5')
            ->select("SELECT * FROM regforms
                      WHERE comverify = 'Yes'
                      AND tehsil in $a
                      AND dgoffice IS NULL
                      AND archiveapplications IS NULL
                      AND (forwardoptions = 'DistrictCommittee' OR forwardoptions IS NULL)
                      AND reg_date >= '2023-01-01'
                      AND checkcopy IS NULL");

        $category   =  DB::connection('mysql5')->select("SELECT * from category_id");
        $dddistrict =  DB::connection('mysql5')->select("SELECT * from districts");

        foreach ($ddentries as $data) {
            foreach ($category as $b) {
                if ($data->category == $b->id) {
                    $data->category = $b->cname;
                }
            }
        }
        foreach ($ddentries as $data) {
            foreach ($dddistrict as $b) {
                if ($data->district == $b->id) {
                    $data->district = $b->dname;
                }
            }
        }

        return view('Baitulmaaldd.ddpaymentshow', compact('ddentries'));
    }
    public function cancellchecque(Request $request, $id)
    {

        $user       = Auth::user()->district;
        $tuser      = Auth::user()->tehsil;
        $dduserid   = Auth::user()->id;
        $tehsils    = DB::connection('mysql5')->select("SELECT  tehsil from assignddtotehsils where pwduser_id = $dduserid");
        $t = $tehsils[0]->tehsil;

        $cancellchecque = DB::connection('mysql5')
            ->table('regforms')
            ->select('amount', 'category', 'district')
            ->where('id', $id)
            ->first();


        // Check if record exists
        if (!$cancellchecque) {
            return redirect()->back()->with('error', 'Record not found.');
        }

        DB::connection('mysql5')
            ->table('regforms')
            ->where('id', $id)
            ->update([
                'amount' => null,
                'comverify' => null,
                'meeting_date' => null,
            ]);
            if ($cancellchecque->category == '4') {
                DB::connection('mysql5')
                    ->table('funds')
                    ->where('tehsil', '=', $t)
                    ->join('funddistricts', 'funddistricts.id', '=', 'funds.district')
                    ->increment('minoutrightpwd', $cancellchecque->amount);
            } elseif ($cancellchecque->category == '1') {
                DB::connection('mysql5')
                    ->table('funds')
                    ->where('tehsil', '=', $t)
                    ->join('funddistricts', 'funddistricts.id', '=', 'funds.district')
                    ->increment('mineducation', $cancellchecque->amount);
            } elseif ($cancellchecque->category == '2') {
                DB::connection('mysql5')
                    ->table('funds')
                    ->where('tehsil', '=', $t)
                    ->join('funddistricts', 'funddistricts.id', '=', 'funds.district')
                    ->increment('minmarriage', $cancellchecque->amount);
            } elseif ($cancellchecque->category == '3') {
                DB::connection('mysql5')
                    ->table('funds')
                    ->where('tehsil', '=', $t)
                    ->join('funddistricts', 'funddistricts.id', '=', 'funds.district')
                    ->increment('minmedical', $cancellchecque->amount);
            } elseif ($cancellchecque->category == '8') {
                DB::connection('mysql5')
                    ->table('funds')
                    ->where('tehsil', '=', $t)
                    ->join('funddistricts', 'funddistricts.id', '=', 'funds.district')
                    ->increment('mintransgender', $cancellchecque->amount);
            } else {

                return redirect()->back()->with('bug', 'Invalid category. Unable to update funds.');
            }


        return redirect()->back()->with('success', 'Cheque cancelled and funds updated successfully.');
    }

    public function checkcopy(Request $request)
    {
        $user       = Auth::user()->district;
        $tuser      = Auth::user()->tehsil;
        $dduserid   = Auth::user()->id;
        $tehsils    =  DB::connection('mysql5')->select("SELECT  tehsil from assignddtotehsils where pwduser_id = $dduserid");
        $t = $tehsils[0]->tehsil;
        $assigntehsils =  DB::connection('mysql5')->select("SELECT  assigntehsils from assigntehsils where tehsils = $t");
        $a = $assigntehsils[0]->assigntehsils;

        $ddentries = DB::connection('mysql5')
            ->select("SELECT * FROM regforms
                      WHERE comverify = 'Yes'
                      AND tehsil in $a
                      AND dgoffice IS NULL
                      AND archiveapplications IS NULL
                      AND (forwardoptions = 'DistrictCommittee' OR forwardoptions IS NULL)
                      AND reg_date >= '2023-01-01'
                      AND checkcopy IS NOT NULL");

        $category =  DB::connection('mysql5')->select("SELECT * from category_id");
        foreach ($ddentries as $data) {
            foreach ($category as $b) {
                if ($data->category == $b->id) {
                    $data->category = $b->cname;
                }
            }
        }

        return view('Baitulmaaldd.checkcopyshow', compact('ddentries'));
    }
    public function ddverify(Regform $regform, $id)
    {
        $district   = DB::connection('mysql5')->table('districts')->get();
        $tehsil     = DB::connection('mysql5')->table('tehsils')->get();

        $assign = DB::connection('mysql5')->table('regforms')->where('id', $id)->select('assign_to')->get();
        if ($assign[0]->assign_to == null) {
            return redirect()->route('ddshow')->with('error', 'First Assign the Member');
        } else {
            $relative       =  DB::connection('mysql5')->select("SELECT * from relatives where $id = regform_id");
            $category       = DB::connection('mysql5')->select("SELECT * from category_id");
            $regform        = DB::connection('mysql5')->select("SELECT * from regforms  where id = $id");
            $disable        = DB::connection('mysql5')->select("SELECT * from disableforms where regform_id = $id");
            $medical        =  DB::connection('mysql5')->select("SELECT * from medicalforms where regform_id = $id");
            $marriage       = DB::connection('mysql5')->select("SELECT * from marriageforms where regform_id = $id");
            $education      =  DB::connection('mysql5')->select("SELECT * from educationforms where regform_id = $id");

            foreach ($regform as $data) {
                foreach ($tehsil as $b) {
                    if ($data->tehsil == $b->id) {
                        $data->tehsil = $b->tname;
                    }
                }
            }
            foreach ($regform as $data) {
                foreach ($district as $b) {
                    if ($data->district == $b->id) {
                        $data->district = $b->dname;
                    }
                }
            }
            return  view('Baitulmaaldd.ddverify', compact('regform', 'category', 'relative', 'disable', 'medical', 'marriage', 'education'));
        }
    }
    public function ddverifymkb(Regform $regform, $id)
    {
        $district   = DB::connection('mysql5')->table('districts')->get();
        $tehsil     = DB::connection('mysql5')->table('tehsils')->get();

        $assign = DB::connection('mysql5')->table('regforms')->where('id', $id)->select('assign_to')->get();
        if ($assign[0]->assign_to == null) {
            return redirect()->route('ddshow')->with('error', 'First Assign the Member');
        } else {
            $relative       =  DB::connection('mysql5')->select("SELECT * from relatives where $id = regform_id");
            $category       = DB::connection('mysql5')->select("SELECT * from category_id");
            $regform        = DB::connection('mysql5')->select("SELECT * from regforms  where id = $id");
            $disable        = DB::connection('mysql5')->select("SELECT * from disableforms where regform_id = $id");
            $medical        =  DB::connection('mysql5')->select("SELECT * from medicalforms where regform_id = $id");
            $marriage       = DB::connection('mysql5')->select("SELECT * from marriageforms where regform_id = $id");
            $education      =  DB::connection('mysql5')->select("SELECT * from educationforms where regform_id = $id");

            foreach ($regform as $data) {
                foreach ($tehsil as $b) {
                    if ($data->tehsil == $b->id) {
                        $data->tehsil = $b->tname;
                    }
                }
            }
            foreach ($regform as $data) {
                foreach ($district as $b) {
                    if ($data->district == $b->id) {
                        $data->district = $b->dname;
                    }
                }
            }
            return  view('mkb.ddverifymkb', compact('regform', 'category', 'relative', 'disable', 'medical', 'marriage', 'education'));
        }
    }
    public function saveddverify(Request $request, $id)
    {
        $data = $this->validate($request, [
            'ddverify' => '',
            'ddremarks' => '',
            'ddforwarddate' =>'',
        ]);

        $data       = $request->all();
        $regform    = DB::connection('mysql5')->select("SELECT * from regforms  where id = $id");
        $regform    = DB::connection('mysql5')->select("UPDATE regforms SET ddverify = '$request->ddverify',
        ddremarks   = '$request->ddremarks',ddforwarddate ='$request->ddforwarddate' where id=$id");
         return redirect()->back();
        // return redirect()->route('ddshow');
    }
    public function afterdeoverify(Request $request)
    {
        $regform = DB::connection('mysql5')->select("SELECT * from regforms  where id = $id");
        $category =  DB::connection('mysql5')->select("SELECT * from category_id");

        foreach ($regform as $data) {
            foreach ($category as $b) {
                if ($data->category == $b->id) {
                    $data->category = $b->cname;
                }
            }
        }

        return view('verification.afterdeoverify', compact('regform', 'category'));
    }
    public function deoshowall(Request $request)
    {
        $regform    = DB::connection('mysql5')->select("SELECT *
                        from regforms where ddverify = 'Yes' and print IS NULL");
        $category =  DB::connection('mysql5')->select("SELECT * from category_id");
        foreach ($regform as $data) {
            foreach ($category as $b) {
                if ($data->category == $b->id) {
                    $data->category = $b->cname;
                }
            }
        }

        return view('Baitulmaaldd.deoshowall', compact('regform', 'category'));
    }
    public function deoverify(Regform $regform, $id)
    {
        $district   = DB::connection('mysql5')->table('districts')->get();
        $tehsil     = DB::connection('mysql5')->table('tehsils')->get();
        $relative   = DB::connection('mysql5')->select("SELECT * from relatives where $id = regform_id");
        $category   = DB::connection('mysql5')->select("SELECT * from category_id");
        $regform    = DB::connection('mysql5')->select("SELECT * from regforms  where id = $id");
        $disable    = DB::connection('mysql5')->select("SELECT * from disableforms where regform_id = $id");
        $medical    =  DB::connection('mysql5')->select("SELECT * from medicalforms where regform_id = $id");
        $marriage   = DB::connection('mysql5')->select("SELECT * from marriageforms where regform_id = $id");
        $education  =  DB::connection('mysql5')->select("SELECT * from educationforms where regform_id = $id");

        foreach ($regform as $data) {
            foreach ($tehsil as $b) {
                if ($data->tehsil == $b->id) {
                    $data->tehsil = $b->tname;
                }
            }
        }
        foreach ($regform as $data) {
            foreach ($district as $b) {
                if ($data->district == $b->id) {
                    $data->district = $b->dname;
                }
            }
        }
        return  view('Baitulmaaldd.deoverify', compact('regform', 'category', 'relative', 'disable', 'medical', 'marriage', 'education'));
    }
    public function dddetail(Regform $regform, $id)
    {
        $relative   =  DB::connection('mysql5')->select("SELECT * from relatives where $id = regform_id");
        $category = DB::connection('mysql5')->select("SELECT * from category_id");
        $regform    = DB::connection('mysql5')->select("SELECT * from regforms  where id = $id");
        $disable    = DB::connection('mysql5')->select("SELECT * from disableforms where regform_id = $id");
        $medical    =  DB::connection('mysql5')->select("SELECT * from medicalforms where regform_id = $id");
        $marriage   = DB::connection('mysql5')->select("SELECT * from marriageforms where regform_id = $id");
        $education  =  DB::connection('mysql5')->select("SELECT * from educationforms where regform_id = $id");
        return  view('Baitulmaaldd.dddetail', compact('regform', 'category', 'relative', 'disable', 'medical', 'marriage', 'education'));
    }
    public function printedforms(Request $request)
    {
        $regform    = DB::connection('mysql5')->select("SELECT * from regforms where ddverify = 'Yes'and print = 'Yes' and deoverify is Null");
        $category =  DB::connection('mysql5')->select("SELECT * from category_id");
        foreach ($regform as $data) {
            foreach ($category as $b) {
                if ($data->category == $b->id) {
                    $data->category = $b->cname;
                }
            }
        }
        return view('Baitulmaaldd.printedforms', compact('regform', 'category'));
    }

    public function uploadforms(Regform $regform, $id)
    {
        $printData  = DB::connection('mysql5')->table('regforms')->select('print')->where('id', $id)->get();
        if ($printData[0]->print == null) {
            return redirect()->route('ddverifyshow')->with('error', 'Please First Print the Application.');
        } else {
            $regform = DB::connection('mysql5')->select("SELECT * from regforms  where id = $id");
            return  view('Baitulmaaldd.scancopy', compact('regform'));
        }
    }
    public function saveuploadforms(Request $request, $id)
    {
        $data = $this->validate($request, [
            'deoverify' => '',
            'deoremarks' => '',
            'amount' => '',
            'meeting_date' => '',
            'scancopy' => '',
        ]);
        $data       = $request->all();
        $regform    = DB::connection('mysql5')->select("SELECT * from regforms  where id = $id");
        $regform    = DB::connection('mysql5')->select("UPDATE regforms SET
        deoverify   = '$request->deoverify',
        deoremarks  = '$request->deoremarks',
        amount      = '$request->amount',
        meeting_date = '$request->meeting_date',
        scancopy = '$request->scancopy'
         where id=$id");

        return redirect()->route('printedforms');
    }
    public function saveuploadformsdd(Request $request, $id)
    {
        $data   = $this->validate($request, [
            'scancopy'          => 'max:2048',
            'deoverify'         => '',
            'deoremarks'        => '',
            'deoforwarddate'    => '',
            'forwardoptions'    => '',
        ]);
        if (request()->scancopy != '') {
            $data['scancopy'] = $request['scancopy'];
            if (request()->hasFile('scancopy')) {
                $fileName = time() . request()->file('scancopy')->getClientOriginalName();
                $fileName = uniqid('scancopy_') . '.pdf';
                $data['scancopy'] = $fileName;
                request()->file('scancopy')->move(public_path('/uploads/members/'), $fileName);
            }
        }

        $data       = $request->all();
        $regform    = DB::connection('mysql5')->select("SELECT * from regforms  where id = $id");
        $updated    = DB::connection('mysql5')->table('regforms')
            ->where('id', $id)
            ->update([
                'scancopy' => $fileName,
                'deoverify' => $request->deoverify,
                'deoremarks' => $request->deoremarks,
                'deoforwarddate'=>$request->deoforwarddate,
                'forwardoptions'=>$request->forwardoptions,
            ]);
        return redirect()->route('ddverifyshow');
    }
    public function updatemember(Request $request, $id)
    {
        $data = $this->validate($request, [
            'assign_to' => '',
        ]);
        $data = $request->all();
        $regform = DB::connection('mysql5')->select("UPDATE regforms SET assign_to = '$request->assign_to' where id=$id");

        return redirect()->route('ddverifyshow');
    }

    public function savetransfer(Request $request, $id)
    {

        $data = $this->validate($request, [
            'district' => '',
            'tehsil' =>'',
            'transfer_remarks' =>'',
        ]);
        $userresult=DB::connection('mysql5')->select("SELECT user_id from regforms where id=$id");
        $userid=$userresult[0]->user_id;
        $data = $request->all();
        $regform = DB::connection('mysql5')->select("UPDATE regforms SET district = '$request->district',tehsil ='$request->tehsil',transfer_remarks='$request->transfer_remarks' where id=$id");
        $usertable = DB::connection('mysql5')->select("UPDATE users SET district_id = '$request->district',tehsil_id ='$request->tehsil' where id=$userid");


        return redirect()->route('ddshow');
    }
    public function savedeletion(Request $request, $id)
    {
        // Validate request
        $data = $this->validate($request, [
            'confirm_delete' => '',
            'delete_remarks' => '', // Make sure the field names match the database column
        ]);
        $regform = DB::connection('mysql5')->select("UPDATE regforms SET confirm_delete = '$request->confirm_delete', delete_remarks = '$request->delete_remarks' where id=$id");
        return redirect()->route('ddshow');
    }

    public function saverejected(Request $request, $id)
    {
        $data = $this->validate($request, [
            'acceptDecision' => '',
        ]);
        if($request->acceptDecision =='yes'){
            $regform = DB::connection('mysql5')->select("UPDATE regforms SET acceptDecision = '$request->acceptDecision',ddverify=Null,assign_to=Null where id=$id");
        }else{

        }

        return redirect()->route('ddrejectshow');
    }
    public function savedeorejected(Request $request, $id)
    {
        $data = $this->validate($request, [
            'deoacceptDecision' => '',
        ]);
        if($request->deoacceptDecision =='yes'){
            $regform = DB::connection('mysql5')->select("UPDATE regforms SET deoacceptDecision = '$request->deoacceptDecision',deoverify=Null,scancopy=Null,print=Null,deoremarks=Null where id=$id");
        }else{

        }

        return redirect()->route('deorejectshow');
    }
    public function savecomrejected(Request $request, $id)
    {
        $data = $this->validate($request, [
            'comacceptDecision' => '',
        ]);
        if($request->comacceptDecision =='yes'){
            $regform = DB::connection('mysql5')->select("UPDATE regforms SET comacceptDecision = '$request->comacceptDecision',comverify=Null where id=$id");
        }else{

        }

        return redirect()->route('comrejectshow');
    }

    public function deoreject(Request $request)
    {

        $regform    = DB::connection('mysql5')
            ->select("SELECT * from regforms where deoverify = 'No'");
        $category   =  DB::connection('mysql5')->select("SELECT * from category_id");

        foreach ($regform as $data) {
            foreach ($category as $b) {
                if ($data->category == $b->id) {
                    $data->category = $b->cname;
                }
            }
        }


        return view('Baitulmaaldd.deorejected', compact('regform', 'category'));
    }

    public function deoaccept(Request $request)
    {

        $regform = DB::connection('mysql5')->select("SELECT * from regforms where deoverify = 'Yes'");
        $category =  DB::connection('mysql5')->select("SELECT * from category_id");

        foreach ($regform as $data) {
            foreach ($category as $b) {
                if ($data->category == $b->id) {
                    $data->category = $b->cname;
                }
            }
        }
        return view('Baitulmaaldd.deoaccepted', compact('regform', 'category'));
    }


    public function savedeoverify(Request $request, $id)
    {
        $data = $this->validate($request, [

            'print' => '',

        ]);
        $data = $request->all();
        $regform = DB::connection('mysql5')->select("SELECT * from regforms  where id = $id");
        $regform = DB::connection('mysql5')->select("UPDATE regforms SET print = '$request->print' where id=$id");
        return redirect()->route('showform');
    }
    public function savedeoddverify(Request $request, $id)
    {
        $regform    = DB::connection('mysql5')->select("UPDATE regforms SET print = '$request->print' where id=$id");
        return redirect()->route('ddverifyshow');
    }
    public function addmeeting(Request $request)
    {
        $regform    = DB::connection('mysql5')->select("SELECT * from regforms");
        $category   = DB::connection('mysql5')->select("SELECT * from category_id");
        $mm         = DB::connection('mysql5')->select("SELECT * from meetings");
        return view('Baitulmaaldd.indexmeeting', compact('regform', 'mm', 'category'));
    }


    public function cmeeting(Request $request)
    {
        $regform = DB::connection('mysql5')->select("SELECT * from regforms where ddverify = 'Yes'");
        $category =  DB::connection('mysql5')->select("SELECT * from category_id");
        foreach ($regform as $data) {
            foreach ($category as $b) {
                if ($data->category == $b->id) {
                    $data->category = $b->cname;
                }
            }
        }
        return view('Baitulmaaldd.meeting', compact('regform'));
    }

    public function showmeeting(Request $request, $id)
    {
        $regform = DB::connection('mysql5')->select("SELECT * from regforms");
        $category =  DB::connection('mysql5')->select("SELECT * from category_id");
        $mm = DB::connection('mysql5')->select("SELECT * from meetings where id = $id");
        return view('Baitulmaaldd.showmeeting', compact('regform', 'mm', 'category'));
    }


    public function uploadmeeting(Request $request, $id)
    {
        $id         = $id;
        $regform    = DB::connection('mysql5')->select("SELECT * from regforms");
        $category   =  DB::connection('mysql5')->select("SELECT * from category_id");
        $mm         = DB::connection('mysql5')->select("SELECT * from meetings");
        return view('Baitulmaaldd.uploadmeeting', compact('regform', 'mm', 'category', 'id'));
    }
    public function saveuploadmeeting(Request $request, $id)
    {

        $mdata = $this->validate($request, [
            'cmeetingupload' => 'required',
        ]);

        if (request()->has('cmeetingupload')) {
            $fileName = $request->cmeetingdate . '_cmeetingupload' . '.pdf';
            $mdata['cmeetingupload'] = $fileName;
            request()->file('cmeetingupload')->move(public_path('/uploads/meetings'), $fileName);
        }
        $meetingform    = DB::connection('mysql5')->select("UPDATE      meetings SET cmeetingupload = '$request->cmeetingupload' where id=$id");

        $id         = $meetingform[0]->id;
        $category   = DB::connection('mysql5')->select("SELECT * from category_id");
        $mm         = DB::connection('mysql5')->select("SELECT * from meetings");
        return redirect()->route('addmeeting', compact('mm', 'category', 'id'));
    }
    public function savemember(Request $request, $id, $member)
    {
        $data       = $this->validate($request, [
            'assign_to' => '',
        ]);

        $assign_to  = $member;
        $regform    = DB::connection('mysql5')->select("UPDATE regforms SET assign_to = '$assign_to' where id=$id");
         return redirect()->back();
        // return redirect()->route('ddshow');
    }
public function savemembermkb(Request $request, $id, $member)
{
    try {

        DB::connection('mysql5')->beginTransaction();

        // Check if member exists
        $memberExists = DB::connection('mysql5')
            ->table('users')
            ->where('id', $member)
            ->exists();

        if (!$memberExists) {
            return back()->with('error', 'Member not found!');
        }

        // Check if application exists
        $application = DB::connection('mysql5')
            ->table('adwc_applications')
            ->where('id', $id)
            ->first();

        if (!$application) {
            return back()->with('error', 'Application not found!');
        }

        // ✅ Update assign_to with MEMBER ID
        DB::connection('mysql5')
            ->table('adwc_applications')
            ->where('id', $id)
            ->update([
                'assign_to' => $member, // storing ID now
                'updated_at' => now()
            ]);

        // Check if regform already exists
        $exists = DB::connection('mysql5')
            ->table('regforms')
            ->where('adwc_applications_id', $id)
            ->exists();

        if (!$exists) {

            DB::connection('mysql5')
                ->table('regforms')
                ->insert([
                    'assign_to' => $member, // storing ID
                    'district' => $application->district ?? null,
                    'tehsil' => $application->tehsil ?? null,
                    'applicantname' => $application->applicant_name ?? $application->name ?? null,
                    'adwc_applications_id' => $id,
                    'cnic' => $application->cnic ?? null,
                    'contact' => $application->contact_no ?? $application->phone ?? $application->mobile ?? null,
                    'gender' => $application->gender ?? null,
                    'address' => $application->address ?? null,
                    'category'=> $application->category ?? null,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
        }

        DB::connection('mysql5')->commit();

        return back()->with('success', 'Member assigned successfully!');

    } catch (\Exception $e) {

        DB::connection('mysql5')->rollBack();
        \Log::error('Assign Error: ' . $e->getMessage());

        return back()->with('error', 'Something went wrong!');
    }
}


   public function savemeeting(Request $request)
    {
        $tehsil          =   Auth::user()->id;
        $tehsils         =  DB::connection('mysql5')->select("SELECT  tehsil from assignddtotehsils where pwduser_id = $tehsil");
        $t = $tehsils[0]->tehsil;
        $assigntehsils   =  DB::connection('mysql5')->select("SELECT  assigntehsils from assigntehsils where tehsils = $t");
        $a = $assigntehsils[0]->assigntehsils;
        $funddistrict    = DB::connection('mysql5')->select("SELECT id FROM funddistricts WHERE tehsil =$t");
        $meetingdata    = $this->validate($request, [
            'dairyno' => 'required',
            'meeting_date' => '',
            'meeting_minutes' => '',
            'cmeetingdetail' => '',
            'minoutrightpwd' => '',
            'mineducation' => '',
            'minmedical' => '',
            'minmarriage' => '',
            'comverify' => '',
            'totalamount' => '',
        ]);
        $totalAmount    = $request->input('totalamount', 0.00);
        $funddistrictId = $funddistrict[0]->id;
        if (request()->meeting_minutes != '') {
            $meetingdata['meeting_minutes'] = $request['meeting_minutes'];
            if (request()->hasFile('meeting_minutes')) {
                $fileName = time() . request()->file('meeting_minutes')->getClientOriginalName();
                $meetingdata['meeting_minutes'] = $fileName;
                request()->file('meeting_minutes')->move(public_path('/uploads/meetings/'), $fileName);
            }
        }
        $veri       = [];
        $verified   = json_decode($request->verified);
        foreach ($verified as $very) {
            $array = (array)($very);
            if (empty($array)) {
            } else {
                array_push($veri, $very);
            }
        }

        foreach ($veri as $ver) {
            $id     = $ver->id;
            $amount = isset($request['amount'][$id]) ? $request['amount'][$id] : null;
            $comverify = isset($request['comverify'][$id]) ? $request['comverify'][$id] : null;
            $data   = DB::connection('mysql5')
                ->table('regforms')
                ->where('id', $id)
                ->update([
                    'dairyno' => $meetingdata['dairyno'],
                    'meeting_date' => $meetingdata['meeting_date'],
                    'meeting_minutes' => $meetingdata['meeting_minutes'],
                    'cmeetingdetail' => $meetingdata['cmeetingdetail'],
                    'amount' => $amount,
                    'comverify' => $comverify,
                ]);

            $data = DB::connection('mysql5')
                ->table('committees')
                ->insert([
                    'totalamount' => $totalAmount,
                    'meeting_date' => $meetingdata['meeting_date'],
                    'funddistrict_id' => $funddistrictId,
                    'dairyno' => $meetingdata['dairyno'],
                    'meeting_minutes' => $meetingdata['meeting_minutes'],
                ]);

            $data = DB::connection('mysql5')
                ->table('funds')
                ->where('tehsil', '=', $t)
                ->leftJoin('funddistricts', 'funddistricts.id', '=', 'funds.district')
                ->update([
                    'committeeeducation' => $meetingdata['mineducation'],
                    'committeemedical' => $meetingdata['minmedical'],
                    'committeeoutrightpwd' => $meetingdata['minoutrightpwd'],
                    'committeemarriage' => $meetingdata['minmarriage'],
                ]);
        }

        return redirect()->route('ddcomitteshow');
    }
    // not in use
    public function meetingprint(Request $request)
    {
        $user = Auth::user()->id;
        $users = DB::connection('mysql5')->select("SELECT * from users");
        $mm = DB::connection('mysql5')->select("SELECT * from meetings");
        return view('Baitulmaaldd.meetingshow', compact('mm', 'user'));
    }

    public function applicantinformation($id)
    {
        $relative   =  DB::connection('mysql5')->select("SELECT * from relatives where $id = regform_id");
        $category   = DB::connection('mysql5')->select("SELECT * from category_id");
        $regform    = DB::connection('mysql5')->select("SELECT * from regforms  where id = $id");
        $disable    = DB::connection('mysql5')->select("SELECT * from disableforms where regform_id = $id");
        $medical    = DB::connection('mysql5')->select("SELECT * from medicalforms where regform_id = $id");
        $marriage   = DB::connection('mysql5')->select("SELECT * from marriageforms where regform_id = $id");
        $education  = DB::connection('mysql5')->select("SELECT * from educationforms where regform_id = $id");

        $matchtesil     =  DB::connection('mysql5')->select("SELECT * from tehsils");
        $matchdistrict     =  DB::connection('mysql5')->select("SELECT * from districts");

        foreach ($regform as $data) {
            foreach ($matchtesil as $b) {
                if ($data->tehsil == $b->id) {
                    $data->tehsil = $b->tname;
                }
            }
        }
        foreach ($regform as $data) {
            foreach ($matchdistrict as $b) {
                if ($data->district == $b->id) {
                    $data->district = $b->dname;
                }
            }
        }
        return  view('Baitulmaaldd.applicantinformation', compact('regform', 'category', 'relative', 'disable', 'medical', 'marriage', 'education'));
    }



    //DD FUND RE-APPROPRIATION

   public function fundreappropriation ()
    {
        $user           = Auth::user()->district;
        $tuser          = Auth::user()->tehsil;
        $dduserid       = Auth::user()->id;
        $tehsils        =  DB::connection('mysql5')->select("SELECT  tehsil from assignddtotehsils where pwduser_id = $dduserid");
        $t              = $tehsils[0]->tehsil;
        $fundid =DB::connection('mysql5')->select("SELECT  id from funddistricts where tehsil = $t");
        $fid = $fundid[0]->id;
        $regform= DB::connection('mysql5')->table('fundreappropriations')
        ->where('funddistrict_id', $fid)
        ->get();
        $matchdis=Funddistrict::on('mysql5')->get();
        foreach($regform as $data){
            foreach($matchdis as $b){
                if($data->funddistrict_id==$b->id){
                    $data->funddistrict_id=$b->dname;
                }
            }
         }
            return  view('Baitulmaaldd.fundshow',compact('regform'));
    }

    public function fundstore(Request $request, $id)
    {
        $data = $this->validate($request, [
            'ddapprovel' => '',
            'fundddremarks' => '',

        ]);

        $data       = $request->all();
        $regform    = DB::connection('mysql5')->select("SELECT * from fundreappropriations  where id = $id");
        $regform    = DB::connection('mysql5')->select("UPDATE fundreappropriations SET ddapprovel = '$request->ddapprovel',fundddremarks ='$request->fundddremarks' where id=$id");

        return redirect()->route('fundreappropriation');
    }
    // FUND REAPPROPRIATION END

    public function Edit($id)
    {
        $date   = DB::connection('mysql5')->select("Select meeting_date from regforms where id = $id")[0]->meeting_date;
        $district   = District::on('mysql5')->get();
        $tehsil     = Tehsil::on('mysql5')->get();
        $relative   =  DB::connection('mysql5')->select("SELECT * from relatives where $id = regform_id");
        $category   =  DB::connection('mysql5')->select("SELECT * from category_id");
        $regform    = DB::connection('mysql5')->table('regforms')->where('id', $id)->get();
        $disable    = Disableform::on('mysql5')->where('regform_id', $id)->get();
        $medical    = Medicalform::on('mysql5')->where('regform_id', $id)->get();
        $marriage   = Marriageform::on('mysql5')->where('regform_id', $id)->get();
        $education  = Educationform::on('mysql5')->where('regform_id', $id)->get();
        return view('Baitulmaaldd.regformcreate', compact('district', 'tehsil', 'relative', 'category', 'regform', 'disable', 'medical', 'marriage', 'education', 'id'));
    }

    public function regformupdatecopy(Request $request, $id)
    {
        $district   = District::on('mysql5')->get();
        $tehsil     = Tehsil::on('mysql5')->get();
        if ($request->cat == 2) {
            $data1 = $request->validate([
                'gender' => 'required|string|in:Female',
            ]);
        }
        if ($request->disable == 'Yes') {
            $validatorp = Validator::make($request->all(), [

                'regdt' => 'required',

                'regd' => 'required',

                'regb' => 'required',

                'regn' => 'required',

            ])->stopOnFirstFailure(true);
            $pn =   'PCRDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];
            $data = DB::select("SELECT pwdpinfos_id from assessmentreports where regnum = '$pn'");
            // if (empty($data)) {

            //     return redirect()->route('tracking')->with('message', 'You are not a verified disabled. Please visit https://dpmis.punjab.gov.pk for a disability certificate. If you have a disability certificate and your record is not found in the system, visit the above link and register your complaint there');
            // }
        }
        $data = $request->validate([
            'district' => '',
            'tehsil' => '',
            'user_id' => '',
            'image' => '',
            'category' => '',
            'disable' =>  '',
            'pcrdp' =>  '',
            'applicantname' => '',
            'fathername' => '',
            'cnic' => '',
            'contact' => '',
            'dob' => '',
            'agegroup' => '',
            'gender' => 'required',
            'address' => '',
            'paddress' => '',
            'yourincome' => '',
            'parentincome' => '',
            'affidavite' => '',
            'service' => '',
            'otherservice' => '',
            'reg_date' => '',
            'tehsil_sr' => '',
            'pmtcode' => '',
            'dgoffice' => '',
            'under' => '',
        ]);

        $biodata            = DB::connection('mysql5')->select("SELECT * from regforms  where id = $id");
        $firstresul = $biodata[0];
        $data['reg_date']   = date('Y-m-d');
        $data['category']   = $request->cat;
        $data['applicantname'] = $firstresul->applicantname;
        $data['cnic'] = $firstresul->cnic;
        $data['meeting_date']   = null;

        $base64 = [];






             if ($request->file('image') && $request->image != null) {
                    $fileName               = time() . request()->file('image')->getClientOriginalName();
                    $data['image']       = $fileName;
                    $image                  = $request->file('image');
                    $base64image            = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
                    $base64['image']        = $fileName;
                    $base64['base64image']  = $base64image;
                }

        $d = $firstresul->district;
        $t = $firstresul->tehsil;
        $dn = DB::connection('mysql5')->select("SELECT dname  from districts where id = '$d' ")[0]->dname;
        $tn = DB::connection('mysql5')->select("SELECT tname  from tehsils where id = '$t' ")[0]->tname;

        if ($d == '1' && ($t == '5' || $t == '1')) {
            try {
                $regn = DB::connection('mysql5')->select("SELECT tehsil_sr as regn from regforms where district = '$d' and (tehsil = '1' or tehsil = '5' )  order by id desc limit 1")[0]->regn;
                $ex = explode("-", $regn);
                $reg = $ex[1] + 1;
            } catch (\Exception $ex) {
                $reg = '1';
            }
            $data['tehsil_sr'] = $dn . '/' . $tn . '-' . $reg;
        } elseif ($d == '1' && ($t == '4' || $t == '156')) {
            try {
                $regn = DB::connection('mysql5')->select("SELECT tehsil_sr as regn from regforms where district = '$d' and (tehsil = '156' or tehsil = '4' ) order by id desc limit 1")[0]->regn;

                $ex = explode("-", $regn);
                $reg = $ex[1] + 1;
            } catch (\Exception $ex) {
                $reg = '1';
            }
            $data['tehsil_sr'] = $dn . '/' . $tn . '-' . $reg;
        } elseif ($d == '1') {
            try {
                $regn = DB::connection('mysql5')->select("SELECT tehsil_sr as regn from regforms where district = '$d' and tehsil = '$t'  order by id desc limit 1")[0]->regn;
                $ex = explode("-", $regn);
                $reg = $ex[1] + 1;
            } catch (\Exception $ex) {
                $reg = '1';
            }
            $data['tehsil_sr'] = $dn . '/' . $tn . '-' . $reg;
        } else {
            try {
                $regn = DB::connection('mysql5')->select("SELECT tehsil_sr as regn from regforms where district = '$d'  order by id desc limit 1")[0]->regn;
                $ex = explode("-", $regn);
                $reg = $ex[1] + 1;
            } catch (\Exception $ex) {
                $reg = '1';
            }
            $data['tehsil_sr'] = $dn . '/' . $tn . '-' . $reg;
        }
        if ($data['disable'] == 'Yes') {
            $data['pcrdp'] = 'PRCDP' . '/' . $request['regdt'] . '/' . $request['regd'] . '/' . $request['regb'] . '-PB-' . $request['regn'];
        } else {
            $data['pcrdp'] = 'NO';
        }
        $data['pmtcode'] = null;
        // $client = new Client();

        // $response = $client->request('POST', 'http://58.65.177.220:5117/api/Users/authenticate?username=punjab&password=punjab@12345', [
        //     'headers' => [

        //         'Accept' => 'application/json',

        //         'Content-Type' => 'application/json',

        //     ],

        // ]);



        // $da = json_decode($response->getBody(), true);

        // $autho = $da['token'];

        // $client1 = new Client();



        // $url = 'http://58.65.177.220:5117/api/Dashboard/GetDynamicSurveyPMTScore?CNIC=' . $request->cnic;

        // $headers = [

        //     'Authorization' => 'Bearer ' . $autho,

        //     'Content-Type' => 'application/json',

        // ];
        // $response1 = $client1->post($url, [

        //     'headers' => $headers,

        // ]);

        // $pmt = json_decode($response1->getBody(), true);



        // $pmtcode = $pmt['pmT_SCALED'];

        // $data['pmtcode'] = $pmtcode;
        unset($data['user_id']);
        $regform = DB::connection('mysql5')
            ->table('regforms')
            ->where('id', $id)
            ->update($data);

            $response = Http::post('https://bm.punjab.gov.pk/api/bmregfromstorepwd', $base64);

        $regid = $id;
        $name = $data['applicantname'];

        $datanum = Auth::user()->contact;
        $securityKey    = config('services.messagepitb.securityKey');
        $dataNumber     = $datanum;

        $smsText = 'آپ کی درخواست کامیابی کے ساتھ جمع کر دی گئی ہے۔ تصدیق اور منظوری کے بعد آپ کو مطلع کیا جائے گا';
        $model  = array(
            'phone_no'   => $dataNumber,
            'sms_text'   => $smsText,
            'sec_key'    => $securityKey,
            'sms_language'   => 'urdu'
        );
        $post_string    = http_build_query($model);

        $url = config('services.messagepitb.url');

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Length: ' . strlen($post_string)));

        $curl_response = curl_exec($ch);
        $gr = $curl_response;
        $res_txt = json_decode($gr);

        $data1 = request()->validate([
            'relatives.*.rname' => '',
            'relatives.*.id' => '',
            'relatives.*.rrelation' => '',
            'relatives.*.rage' => '',
            'relatives.*.roccupation' => '',
            'relatives.*.reducation' => '',
            'relatives.*.rincome' => '',
        ]);

        if (count($request->rname) > 0) {
            foreach ($request->rname as $relatives => $v) {
                $data1 = array(
                    'regform_id' => $id,
                    'rname' => $request->rname[$relatives],
                    'rrelation' => $request->rrelation[$relatives],
                    'rage' => $request->rage[$relatives],
                    'roccupation' => $request->roccupation[$relatives],
                    'reducation' => $request->reducation[$relatives],
                    'rincome' => $request->rincome[$relatives],
                    'source' => 'bm-web',
                    'appdata' => '0',
                );

                $d = array();
                array_push($d, $data1);
                $relative = DB::connection('mysql5')->table('relatives')->updateOrInsert(
                    ['id' => $request->id[$relatives]],
                    [
                        'regform_id' => $id,
                        'rname' => $request->rname[$relatives],
                        'rrelation' => $request->rrelation[$relatives],
                        'rage' => $request->rage[$relatives],
                        'roccupation' => $request->roccupation[$relatives],
                        'reducation' => $request->reducation[$relatives],
                        'rincome' => $request->rincome[$relatives],
                        'source' => 'bm-web',
                        'appdata' => '0',
                    ]
                );
            }
        }
        if ($request->cat == '1') { {
                $dataedu = $request->validate([

                    'regform_id' => '',
                    'studentname' => '',
                    'studentcnic' => '',
                    'relation' => '',
                    'schoolname' => '',
                    'rollnumber' => '',
                    'grade' => '',
                    'tmarks' => '',
                    'obmarks' => '',
                    'fcnic' => '',
                    'scnic' => '',
                    'fcnicback' => '',
                    'scnicback' => '',
                    'slip' => '',
                    'deathcerti' => '',
                    'disablecerti' => '',
                    'admcerti' => '',
                    'resultcard' => '',
                    'scholcerti' => '',
                    'hostelcerti' => '',
                    'nohostelcerti' => '',

                ]);



                $dataedu['regform_id'] = $id;
                $dataedu['fcnic']     = $request['fcnic'];
                if ($request->file('fcnic')) {
                    $fileName               = time() . request()->file('fcnic')->getClientOriginalName();
                    $dataedu['fcnic']       = $fileName;
                    $fcnic                  = $request->file('fcnic');
                    $base64fcnic            = 'data:image/png;base64,' . base64_encode(file_get_contents($fcnic));
                    $base64['fcnic']        = $fileName;
                    $base64['base64fcnic']  = $base64fcnic;
                }
                $dataedu['fcnicback'] = $request['fcnicback'];
                if ($request->file('fcnicback')) {
                    $fileName               = time() . request()->file('fcnicback')->getClientOriginalName();
                    $dataedu['fcnicback'] = $fileName;
                    $fcnicback = $request->file('fcnicback');
                    $base64fcnicback = 'data:image/png;base64,' . base64_encode(file_get_contents($fcnicback));
                    $base64['fcnicback'] = $fileName;
                    $base64['base64fcnicback'] = $base64fcnicback;
                }
                $dataedu['scnic'] = $request['scnic'];
                if ($request->file('scnic')) {
                    $fileName               = time() . request()->file('scnic')->getClientOriginalName();
                    $dataedu['scnic'] = $fileName;
                    $scnic = $request->file('scnic');
                    $base64scnic = 'data:image/png;base64,' . base64_encode(file_get_contents($scnic));
                    $base64['scnic'] = $fileName;
                    $base64['base64scnic'] = $base64scnic;
                }
                $dataedu['scnicback'] = $request['scnicback'];
                if ($request->file('scnicback')) {
                    $fileName               = time() . request()->file('scnicback')->getClientOriginalName();

                    $dataedu['scnicback'] = $fileName;
                    $scnicback = $request->file('scnicback');
                    $base64scnicback = 'data:image/png;base64,' . base64_encode(file_get_contents($scnicback));
                    $base64['scnicback'] = $fileName;
                    $base64['base64scnicback'] = $base64scnicback;
                }
                $dataedu['slip'] = $request['slip'];
                if ($request->file('slip')) {
                    $fileName               = time() . request()->file('slip')->getClientOriginalName();

                    $dataedu['slip'] = $fileName;
                    $slip = $request->file('slip');
                    $base64slip = 'data:image/png;base64,' . base64_encode(file_get_contents($slip));
                    $base64['slip'] = $fileName;
                    $base64['base64slip'] = $base64slip;
                }
                $dataedu['deathcerti'] = $request['deathcerti'];
                if ($request->file('deathcerti')) {
                    $fileName               = time() . request()->file('deathcerti')->getClientOriginalName();
                    $dataedu['deathcerti'] = $fileName;
                    $deathcerti = $request->file('deathcerti');
                    $base64deathcerti = 'data:image/png;base64,' . base64_encode(file_get_contents($deathcerti));
                    $base64['deathcerti'] = $fileName;
                    $base64['base64deathcerti'] = $base64deathcerti;
                }
                $dataedu['disablecerti'] = $request['disablecerti'];
                if ($request->file('disablecerti')) {
                    $fileName               = time() . request()->file('disablecerti')->getClientOriginalName();
                    $dataedu['disablecerti'] = $fileName;
                    $disablecerti = $request->file('disablecerti');
                    $base64disablecerti = 'data:image/png;base64,' . base64_encode(file_get_contents($disablecerti));
                    $base64['disablecerti'] = $fileName;
                    $base64['base64disablecerti'] = $base64disablecerti;
                }
                $dataedu['admcerti'] = $request['admcerti'];
                if ($request->file('admcerti')) {
                    $fileName               = time() . request()->file('admcerti')->getClientOriginalName();
                    $dataedu['admcerti'] = $fileName;
                    $admcerti = $request->file('admcerti');
                    $base64admcerti = 'data:image/png;base64,' . base64_encode(file_get_contents($admcerti));
                    $base64['admcerti'] = $fileName;
                    $base64['base64admcerti'] = $base64admcerti;
                }
                $dataedu['resultcard'] = $request['resultcard'];
                if ($request->file('resultcard')) {
                    $fileName               = time() . request()->file('resultcard')->getClientOriginalName();
                    $dataedu['resultcard'] = $fileName;
                    $resultcard = $request->file('resultcard');
                    $base64resultcard = 'data:image/png;base64,' . base64_encode(file_get_contents($resultcard));
                    $base64['resultcard'] = $fileName;
                    $base64['base64resultcard'] = $base64resultcard;
                }
                $dataedu['scholcerti'] = $request['scholcerti'];
                if ($request->file('scholcerti')) {
                    $fileName               = time() . request()->file('scholcerti')->getClientOriginalName();
                    $dataedu['scholcerti'] = $fileName;
                    $scholcerti = $request->file('scholcerti');
                    $base64scholcerti = 'data:image/png;base64,' . base64_encode(file_get_contents($scholcerti));
                    $base64['scholcerti'] = $fileName;
                    $base64['base64scholcerti'] = $base64scholcerti;
                }
                $dataedu['hostelcerti'] = $request['hostelcerti'];
                if ($request->file('hostelcerti')) {
                    $fileName               = time() . request()->file('hostelcerti')->getClientOriginalName();
                    $dataedu['hostelcerti'] = $fileName;
                    $hostelcerti = $request->file('hostelcerti');
                    $base64hostelcerti = 'data:image/png;base64,' . base64_encode(file_get_contents($hostelcerti));
                    $base64['hostelcerti'] = $fileName;
                    $base64['base64hostelcerti'] = $base64hostelcerti;
                }
                $dataedu['nohostelcerti'] = $request['nohostelcerti'];
                if ($request->file('nohostelcerti')) {
                    $fileName               = time() . request()->file('nohostelcerti')->getClientOriginalName();
                    $dataedu['nohostelcerti'] = $fileName;
                    $nohostelcerti = $request->file('nohostelcerti');
                    $base64nohostelcerti = 'data:image/png;base64,' . base64_encode(file_get_contents($nohostelcerti));
                    $base64['nohostelcerti'] = $fileName;
                    $base64['base64nohostelcerti'] = $base64nohostelcerti;
                }
                $educationform = DB::connection('mysql5')->table('educationforms')->updateOrinsert(
                    ['regform_id' => $id],
                    [
                        'regform_id' => $dataedu['regform_id'],
                        'studentname' => $dataedu['studentname'],
                        'studentcnic' => $dataedu['studentcnic'],
                        'relation' => $dataedu['relation'],
                        'schoolname' => $dataedu['schoolname'],
                        'rollnumber' => $dataedu['rollnumber'],
                        'grade' => $dataedu['grade'],
                        'tmarks' => $dataedu['tmarks'],
                        'obmarks' => $dataedu['obmarks'],
                        'fcnic' => $dataedu['fcnic'],
                        'scnic' => $dataedu['scnic'],
                        'fcnicback' => $dataedu['fcnicback'],
                        'scnicback' => $dataedu['scnicback'],
                        'slip' => $dataedu['slip'],
                        'deathcerti' => $dataedu['deathcerti'],
                        'disablecerti' => $dataedu['disablecerti'],
                        'admcerti' => $dataedu['admcerti'],
                        'resultcard' => $dataedu['resultcard'],
                        'scholcerti' => $dataedu['scholcerti'],
                        'hostelcerti' => $dataedu['hostelcerti'],
                        'nohostelcerti' => $dataedu['nohostelcerti'],
                    ]
                );
                $del1 =  DB::connection('mysql5')->table('marriageforms')->where('regform_id', $id)->delete();
                $del1 =  DB::connection('mysql5')->table('medicalforms')->where('regform_id', $id)->delete();
                $del1 =  DB::connection('mysql5')->table('disableforms')->where('regform_id', $id)->delete();
                $category =  DB::connection('mysql5')->select("SELECT * from category_id");
                $regform =  DB::connection('mysql5')->select("SELECT * from regforms where id = $id");
                $response = Http::post('https://bm.punjab.gov.pk/api/bmregfromstorepwd', $base64);
                return redirect()->route('ddshow');
            }
        } elseif ($request->cat == '2') { {
                $datamarg = $request->validate([

                    'regform_id' => '',
                    'sourceofincome' => '',
                    'bridename' => '',
                    'bridecnic' => '',
                    'brideage' => '',
                    'groomname' => '',
                    'groomfathername' => '',
                    'groomcnic' => '',
                    'groomaddress' => '',
                    'income' => '',
                    'married' => '',
                    'margdate' => '',
                    'adate' => 'nullable|min:6|max:255|date|after_or_equal:today - 90 days|before_or_equal:today',
                    'regname' => '',
                    'regaddress' => '',
                    'nikahnama' => '',
                    'groomcnicfront' => '',
                    'groomcnicback' => '',
                    'bridecnicfront' => '',
                    'bridecnicback' => '',
                    'pmtcode' => '',

                ]);

                if ($request->nikahnama == null) {
                    $datamarg['nikahnama'] = null;
                }

                $datamarg['regform_id'] = $id;
                if (request()->nikahnama != '') {
                    $data['nikahnama'] = $request['nikahnama'];
                    if ($request->file('nikahnama')) {
                        $fileName               = time() . request()->file('nikahnama')->getClientOriginalName();
                        $datamarg['nikahnama'] = $fileName;
                        $nikahnama = $request->file('nikahnama');
                        $base64nikahnama = 'data:image/png;base64,' . base64_encode(file_get_contents($nikahnama));
                        $base64['nikahnama'] = $fileName;
                        $base64['base64nikahnama'] = $base64nikahnama;
                    }
                }

                $datamarg['groomcnicfront'] = $request['groomcnicfront'];

                if ($request->file('groomcnicfront')) {
                    $fileName               = time() . request()->file('groomcnicfront')->getClientOriginalName();
                    $datamarg['groomcnicfront'] = $fileName;
                    $groomcnicfront = $request->file('groomcnicfront');
                    $base64groomcnicfront = 'data:image/png;base64,' . base64_encode(file_get_contents($groomcnicfront));
                    $base64['groomcnicfront'] = $fileName;
                    $base64['base64groomcnicfront'] = $base64groomcnicfront;
                }

                $datamarg['groomcnicback'] = $request['groomcnicback'];

                if ($request->file('groomcnicback')) {
                    $fileName               = time() . request()->file('groomcnicback')->getClientOriginalName();
                    $datamarg['groomcnicback'] = $fileName;
                    $groomcnicback = $request->file('groomcnicback');
                    $base64groomcnicback = 'data:image/png;base64,' . base64_encode(file_get_contents($groomcnicback));
                    $base64['groomcnicback'] = $fileName;
                    $base64['base64groomcnicback'] = $base64groomcnicback;
                }

                $datamarg['bridecnicfront'] = $request['bridecnicfront'];

                if ($request->file('bridecnicfront')) {
                    $fileName               = time() . request()->file('bridecnicfront')->getClientOriginalName();
                    $datamarg['bridecnicfront'] = $fileName;
                    $bridecnicfront = $request->file('bridecnicfront');
                    $base64bridecnicfront = 'data:image/png;base64,' . base64_encode(file_get_contents($bridecnicfront));
                    $base64['bridecnicfront'] = $fileName;
                    $base64['base64bridecnicfront'] = $base64bridecnicfront;
                }

                $datamarg['bridecnicback'] = $request['bridecnicback'];
                if ($request->file('bridecnicback')) {
                    $fileName               = time() . request()->file('bridecnicback')->getClientOriginalName();
                    $datamarg['bridecnicback'] = $fileName;
                    $bridecnicback = $request->file('bridecnicback');
                    $base64bridecnicback = 'data:image/png;base64,' . base64_encode(file_get_contents($bridecnicback));
                    $base64['bridecnicback'] = $fileName;
                    $base64['base64bridecnicback'] = $base64bridecnicback;
                }

                $marriageform = DB::connection('mysql5')->table('marriageforms')->updateOrInsert(
                    ['regform_id' => $id],
                    [
                        'regform_id' => $datamarg['regform_id'],
                        'sourceofincome' => $datamarg['sourceofincome'],
                        'bridename' => $datamarg['bridename'],
                        'bridecnic' => $datamarg['bridecnic'],
                        'brideage' => $datamarg['brideage'],
                        'groomname' => $datamarg['groomname'],
                        'groomfathername' => $datamarg['groomfathername'],
                        'groomcnic' => $datamarg['groomcnic'],
                        'groomaddress' => $datamarg['groomaddress'],
                        'income' => $datamarg['income'],
                        'married' => $datamarg['married'],
                        'margdate' => $datamarg['margdate'],
                        'adate' => $datamarg['adate'],
                        'regname' => $datamarg['regname'],
                        'regaddress' => $datamarg['regaddress'],
                        'nikahnama' => $datamarg['nikahnama'],
                        'groomcnicfront' => $datamarg['groomcnicfront'],
                        'groomcnicback' => $datamarg['groomcnicback'],
                        'bridecnicfront' => $datamarg['bridecnicfront'],
                        'bridecnicback' => $datamarg['bridecnicback'],
                    ]
                );


                $del1 = DB::connection('mysql5')->table('medicalforms')->where('regform_id', $id)->delete();
                $del1 = DB::connection('mysql5')->table('educationforms')->where('regform_id', $id)->delete();
                $del1 = DB::connection('mysql5')->table('disableforms')->where('regform_id', $id)->delete();
                $category =  DB::connection('mysql5')->select("SELECT * from category_id");
                $regform =  DB::connection('mysql5')->select("SELECT * from regforms where id = $id");
                $response = Http::post('https://bm.punjab.gov.pk/api/bmregfromstorepwd', $base64);
                return redirect()->route('ddshow');
            }
        } elseif ($request->cat == '3') {

            $datamed = $request->validate([

                'regform_id' => '',
                'residence' => '',
                'houserent' => '',
                'disease' => '',
                'expensedetail' => '',
                'treatmentfrom' => '',
                'treatmentexpense' => '',
                'name' => '',
                'cnic' => '',
                'fname' => '',
                'address' => '',
                'paddress' => '',
                'relation' => '',
                'fcnic' => '',
                'fcnicback' => '',
                 'medicalreport' => '',

            ]);


            $datamed['regform_id'] = $id;
            $datamed['fcnic'] = $request['fcnic'];
            if ($request->file('fcnic')) {
                $fileName               = time() . request()->file('fcnic')->getClientOriginalName();
                $datamed['fcnic'] = $fileName;
                $bridecnicback = $request->file('fcnic');
                $base64fcnic = 'data:image/png;base64,' . base64_encode(file_get_contents($bridecnicback));
                $base64['fcnic'] = $fileName;
                $base64['base64fcnic'] = $base64fcnic;
            }

            $datamed['fcnicback'] = $request['fcnicback'];
            if ($request->file('fcnicback')) {
                $fileName               = time() . request()->file('fcnicback')->getClientOriginalName();
                $datamed['fcnicback'] = $fileName;
                $fcnicback = $request->file('fcnicback');
                $base64fcnicback = 'data:image/png;base64,' . base64_encode(file_get_contents($fcnicback));
                $base64['fcnicback'] = $fileName;
                $base64['base64fcnic'] = $base64fcnicback;
            }


            $datamed['medicalreport'] = $request['medicalreport'];

            if ($request->file('medicalreport')) {
                $fileName = time() . request()->file('medicalreport')->getClientOriginalName();
                $datamed['medicalreport'] = $fileName;
                $medicalreport = $request->file('medicalreport');
                $base64medicalreport = 'data:image/png;base64,' . base64_encode(file_get_contents($medicalreport)); // Assign value here
                $base64['medicalreport'] = $fileName;
                $base64['base64medicalreport'] = $base64medicalreport; // Use the variable here
            }

            $medicalform = DB::connection('mysql5')->table('medicalforms')->updateOrInsert(
                ['regform_id' => $id],
                [
                    'regform_id' => $datamed['regform_id'],
                    'residence' => $datamed['residence'],
                    'houserent' => $datamed['houserent'],
                    'disease' => $datamed['disease'],
                    'expensedetail' => $datamed['expensedetail'],
                    'treatmentfrom' => $datamed['treatmentfrom'],
                    'treatmentexpense' => $datamed['treatmentexpense'],
                    'name' => $datamed['name'],
                    'cnic' => $datamed['cnic'],
                    'fname' => $datamed['fname'],
                    'address' => $datamed['address'],
                    'paddress' => $datamed['paddress'],
                    'relation' => $datamed['relation'],
                    'fcnic' => $datamed['fcnic'],
                    'fcnicback' => $datamed['fcnicback'],
                    'medicalreport' => $datamed['medicalreport'],

                ]
            );
            $del1 = DB::connection('mysql5')->table('marriageforms')->where('regform_id', $id)->delete();
            $del1 = DB::connection('mysql5')->table('educationforms')->where('regform_id', $id)->delete();
            $del1 = DB::connection('mysql5')->table('disableforms')->where('regform_id', $id)->delete();
            $category =  DB::connection('mysql5')->select("SELECT * from category_id");
            $regform =  DB::connection('mysql5')->select("SELECT * from regforms where id = $id");
            $response = Http::post('https://bm.punjab.gov.pk/api/bmregfromstorepwd', $base64);
            return redirect()->route('ddshow');
        } elseif ($request->cat == '4'|| $request->cat == '8') {
            $datadis = $request->validate([
                'regform_id' => '',
                'residence' => '',
                'houserent1' => '',
                'skill' => '',
                'expensedetail' => '',
                'need' => '',
                'purpose' => '',
                'property' => '',
                'deathcerti' => '',
                'disablecerti' => '',
                'cnicfront' => '',
                'backcnic' => '',
                'needymedicalreport' => '',

            ]);

            $datadis['regform_id'] = $id;
            $datadis['deathcerti'] = $request['deathcerti'];
            if ($request->file('deathcerti')) {
                $fileName               = time() . request()->file('deathcerti')->getClientOriginalName();
                $datadis['deathcerti']  = $fileName;
                $deathcerti = $request->file('deathcerti');
                $base64deathcerti = 'data:image/png;base64,' . base64_encode(file_get_contents($deathcerti));
                $base64['deathcerti'] = $fileName;
                $base64['base64deathcerti'] = $base64deathcerti;
            }
            $datadis['disablecerti'] = $request['disablecerti'];
            if ($request->file('disablecerti')) {
                $fileName               = time() . request()->file('disablecerti')->getClientOriginalName();
                $datadis['disablecerti'] = $fileName;
                $disablecerti = $request->file('disablecerti');
                $base64disablecerti = 'data:image/png;base64,' . base64_encode(file_get_contents($disablecerti));
                $base64['disablecerti'] = $fileName;
                $base64['base64disablecerti'] = $base64disablecerti;
            }

            $datadis['cnicfront'] = $request['cnicfront'];
            if ($request->file('cnicfront')) {
                $fileName               = time() . request()->file('cnicfront')->getClientOriginalName();
                $datadis['cnicfront'] = $fileName;
                $cnicfront = $request->file('cnicfront');
                $base64cnicfront = 'data:image/png;base64,' . base64_encode(file_get_contents($cnicfront));
                $base64['cnicfront'] = $fileName;
                $base64['base64cnicfront'] = $base64cnicfront;
            }

            $datadis['backcnic'] = $request['backcnic'];
            if ($request->file('backcnic')) {
                $fileName               = time() . request()->file('backcnic')->getClientOriginalName();
                $datadis['backcnic'] = $fileName;
                $backcnic = $request->file('backcnic');
                $base64backcnic = 'data:image/png;base64,' . base64_encode(file_get_contents($backcnic));
                $base64['backcnic'] = $fileName;
                $base64['base64backcnic'] = $base64backcnic;
            }

            $datadis['needymedicalreport'] = $request['needymedicalreport'];
            if ($request->file('needymedicalreport')) {
                $fileName = time() . request()->file('needymedicalreport')->getClientOriginalName();
                $datadis['needymedicalreport'] = $fileName;
                $needymedicalreport = $request->file('needymedicalreport');
                $base64needymedicalreport = 'data:image/png;base64,' . base64_encode(file_get_contents($needymedicalreport));
                $base64['needymedicalreport'] = $fileName;
                $base64['base64needymedicalreport'] = $base64needymedicalreport;
            }



            $houserent = isset($datadis['houserent1']) ? $datadis['houserent1'] : null;

            $disableform = DB::connection('mysql5')->table('disableforms')->updateOrInsert(
                ['regform_id' => $id],
                [
                    'regform_id' => $datadis['regform_id'],
                    'residence' => $datadis['residence'],
                    'houserent' => $houserent,
                    'skill' => $datadis['skill'],
                    'expensedetail' => $datadis['expensedetail'],
                    'need' => $datadis['need'],
                    'purpose' => $datadis['purpose'],
                    'property' => $datadis['property'],
                    'deathcerti' => $datadis['deathcerti'],
                    'disablecerti' => $datadis['disablecerti'],
                    'cnicfront' => $datadis['cnicfront'],
                    'backcnic' => $datadis['backcnic'],
                    'needymedicalreport' => $datadis['needymedicalreport'],

                ]
            );
            $del1 = DB::connection('mysql5')->table('marriageforms')->where('regform_id', $id)->delete();
            $del1 = DB::connection('mysql5')->table('educationforms')->where('regform_id', $id)->delete();
            $del1 = DB::connection('mysql5')->table('medicalforms')->where('regform_id', $id)->delete();;
            $category =  DB::connection('mysql5')->select("SELECT * from category_id");
            $regform =  DB::connection('mysql5')->select("SELECT * from regforms where id = $id");
            $response = Http::post('https://bm.punjab.gov.pk/api/bmregfromstorepwd', $base64);
            return redirect()->route('ddshow');
        }
    }
public function acfundshowdetail (Request $request,$id)
    {
        $user           = Auth::user()->district;
        $tuser          = Auth::user()->tehsil;
        $dduserid       = Auth::user()->id;
        $tehsils        =  DB::connection('mysql5')->select("SELECT  tehsil from assignddtotehsils where pwduser_id = $dduserid");
        $t              = $tehsils[0]->tehsil;
        $fundid =DB::connection('mysql5')->select("SELECT  id from funddistricts where tehsil = $t");
        $fid = $fundid[0]->id;


        $refund = DB::connection('mysql5')->table('fundreappropriations')
        ->where('funddistrict_id', $fid)
        ->where('id', $id)
        ->get();

        $fund = DB::connection('mysql5')->select("SELECT * FROM funds WHERE district = ?", [$fid]);
        $temp = DB::connection('mysql5')->select("SELECT * FROM temporaryfundreappropriations where fundreappropriations_id = $id");



            return  view('Baitulmaaldd.acfundviewdetail',compact('refund','fund','temp'));


    }

    // user tracking by cnic
    public function trackingstatus(Request $request)
{
ini_set('memory_limit', '2048M');

    $user = $request->input('cnic');

    $users = User::on('mysql5')->get();
    $regform = Regform::on('mysql5')->where('cnic', $user)->get();

    if ($regform->isEmpty()) {
        $trackinginfo ='No Record Found';
        return redirect()->back()->with('trackinginfo',$trackinginfo);
    }

$id = $request->input('cnic');
$matchedRecordId = null;

foreach ($regform as $record) {
    if ($record->user_id == $id) {
        $matchedRecordId = $record->id;
        break;
    }
}







$ind = DB::connection('mysql5')->select("SELECT id from regforms where cnic = '$id'");
if($ind != []){
$in = $ind[0]->id;
}else {
$in = '0';

}

$gotodd = DB::connection('mysql5')->select("SELECT id from regforms where ddverify ='yes' and id = $in");

$gotodeo = DB::connection('mysql5')->select("SELECT id from regforms where deoverify ='yes' and id = $in");

$gotoswd = DB::connection('mysql5')->select("SELECT id from regforms where amount ='yes' and id = $in");

$amount = DB::connection('mysql5')->table('regforms')->where('id', $in)->whereNotNull('amount')->count();
// dd($amount);





if (empty($in) ){

    $a = 0;

}

else {

    $a = 1;

}

if (empty($gotodd )){

    $b = 0;

}

else {

    $b = 1;

}

if (empty($gotodeo )){

    $c = 0;

}

else {

    $c = 1;

}

if (empty($amount)){

    $d = 0;

}

else {

    $d = 1;

}


if (empty($amount)){

    $e = 0;

}

else {

    $e = 1;

}

return view('Baitulmaaldd.trackinguser',compact( 'a','b','c','d','e','regform','users','in','gotodd','amount','gotodeo','matchedRecordId'));

}


public function ublpaymentshow(Request $request,$id){
        $regform =  DB::connection('mysql5')->select ("SELECT * from regforms where id = $id");
        return view('Baitulmaaldd.ublpaymentshow',compact('regform'));

    }


}
