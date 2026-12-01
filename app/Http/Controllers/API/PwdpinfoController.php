<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\Pwdpinfo;
use App\Models\User;
use App\Models\Docform;
use App\Models\Pwdpfile;
use App\Models\Pwdpjob;
use App\Models\Pwdpjob2;
use App\Models\Pwdpedu;
use App\Models\Updateddetail;
use App\Models\Assessmentreport;
use App\Models\HcAccounts;
use App\Services\BispPmtService;

class PwdpinfoController extends Controller
{
    public function approved(Request $request, $district)
    {
        $id = $district;
        $pwdpinfos = DB::select("SELECT pwdpinfos.firstname, pwdpinfos.lastname, pwdpinfos.cnic, pwdpinfos.phone, updateddetails.pwdpinfo_id
        FROM updateddetails
        left join pwdpinfos on pwdpinfos.id = updateddetails.pwdpinfo_id
        left join users on pwdpinfos.user_id = users.id
        where  approval is not null and users.district = '$id'
        group by updateddetails.pwdpinfo_id ");

        return response()->json(
        [   'pwdpinfos' => $pwdpinfos,
            'status' => '200'
        ], 200);
    }
    public function changingRequests($district)
    {
        $di = $district;
        $pwdpinfos = DB::select("SELECT * FROM updateddetails left join pwdpinfos on pwdpinfos.id = updateddetails.pwdpinfo_id left join users on pwdpinfos.user_id = users.id where  updateddetails.approval is null and users.district = $di group by updateddetails.pwdpinfo_id ");

        return response()->json(
            [   'pwdpinfos' => $pwdpinfos,
                'status' => '200'
            ], 200);
    }
    public function changing($id)
    {
        $pwdpinfos = DB::select("SELECT *,updateddetails.id
        from updateddetails left join pwdpinfos on pwdpinfos.id = updateddetails.pwdpinfo_id left join pwdpedus on pwdpedus.pwdpinfos_id = updateddetails.pwdpinfo_id left join pwdpfiles on pwdpfiles.pwdpinfos_id = updateddetails.pwdpinfo_id  left join pwdpjob2s on pwdpjob2s.pwdpinfos_id = updateddetails.pwdpinfo_id  left join pwdpjobs on pwdpjobs.pwdpinfos_id = updateddetails.pwdpinfo_id left join users on users.id = pwdpinfos.user_id      
        left join assessmentreports on assessmentreports.pwdpinfos_id =  pwdpinfos.id
        left join docforms on docforms.pwdpinfos_id = pwdpinfos.id
        where pwdpinfo_id = '$id'");

        return response()->json(
            [   'pwdpinfos' => $pwdpinfos,
                'status' => '200'
            ], 200);
    }
    public function changings(Request $request, $id, $role)
    {
        if ($role == 'Directorpcrdp') {
            $pwdpinfos = DB::table('updateddetails')
                ->leftJoin('pwdpinfos', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
                ->leftJoin('pwdpedus', 'pwdpedus.pwdpinfos_id', '=', 'updateddetails.pwdpinfo_id')
                ->leftJoin('pwdpfiles', 'pwdpfiles.pwdpinfos_id', '=', 'updateddetails.pwdpinfo_id')
                ->leftJoin('pwdpjob2s', 'pwdpjob2s.pwdpinfos_id', '=', 'updateddetails.pwdpinfo_id')
                ->leftJoin('pwdpjobs', 'pwdpjobs.pwdpinfos_id', '=', 'updateddetails.pwdpinfo_id')
                ->leftJoin('users', 'users.id', '=', 'pwdpinfos.user_id')
                ->select('*', 'updateddetails.id')
                ->where('updateddetails.pwdpinfo_id', '=', $id)
                ->paginate(10)->appends(request()->query());

            return response()->json(
                [   'pwdpinfos' => $pwdpinfos,
                    'status' => '200'
                ], 200);
        } else {
            $pwdpinfos = DB::select("SELECT *,updateddetails.id
                from updateddetails left join pwdpinfos on pwdpinfos.id = updateddetails.pwdpinfo_id
                left join pwdpedus on pwdpedus.pwdpinfos_id = updateddetails.pwdpinfo_id
                left join pwdpfiles on pwdpfiles.pwdpinfos_id = updateddetails.pwdpinfo_id
                left join pwdpjob2s on pwdpjob2s.pwdpinfos_id = updateddetails.pwdpinfo_id
                left join pwdpjobs on pwdpjobs.pwdpinfos_id = updateddetails.pwdpinfo_id
                left join assessmentreports on assessmentreports.pwdpinfos_id = updateddetails.pwdpinfo_id
                left join docforms on docforms.pwdpinfos_id = updateddetails.pwdpinfo_id
                left join users on users.id = pwdpinfos.user_id
                where pwdpinfo_id = '$id' and updateddetails.approval is null");

            return response()->json(
                [   'pwdpinfos' => $pwdpinfos,
                    'status' => '200'
                ], 200);
        }
    }
    public function approval($id, $flag, Request $request)
    {
        
        $id = (int) $id;
        $pwdpinfos = DB::select("SELECT updateddetails.*, pwdpinfos.*, users.cnic as ucnic 
                                FROM updateddetails 
                                LEFT JOIN pwdpinfos ON updateddetails.pwdpinfo_id = pwdpinfos.id 
                                LEFT JOIN users ON users.id = pwdpinfos.user_id 
                                WHERE updateddetails.id = ?", [$id]);

        if (!empty($pwdpinfos)) {
            $pwdpinfos = $pwdpinfos[0];
            if ($flag == 1) {
                $crms = DB::getSchemaBuilder()->getColumnListing('users');
                $columns =  DB::getSchemaBuilder()->getColumnListing('pwdpinfos');
                $columnss =  DB::getSchemaBuilder()->getColumnListing('pwdpedus');
                $colum =  DB::getSchemaBuilder()->getColumnListing('pwdpfiles');
                $colu =  DB::getSchemaBuilder()->getColumnListing('pwdpjobs');
                $col =  DB::getSchemaBuilder()->getColumnListing('pwdpjob2s');
                $Accounts = DB::select("SELECT * FROM hc_accounts WHERE pwdpinfos_id = ?", [$pwdpinfos->pwdpinfo_id]);
                $countReg = DB::table('hcbop_registrations')
                            ->where('pwdpinfos_id', $pwdpinfos->pwdpinfo_id)
                            ->count();
                $shouldRefreshPmt = false;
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
    
                elseif ($pwdpinfos->edu_attach != null) {
    
                    File::copy(public_path('uploads/temporary/' . $pwdpinfos->edu_attach), public_path('uploadfiles/education/' . $pwdpinfos->edu_attach));
    
                    Pwdpfile::updateOrCreate(
                        ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                        [
                            "degreefile" => $pwdpinfos->edu_attach,
                        ]
                    );
                } elseif ($pwdpinfos->exp_attach != null) {
    
                    File::copy(public_path('uploads/temporary/' . $pwdpinfos->exp_attach), public_path('uploadfiles/experience/' . $pwdpinfos->exp_attach));
    
                    Pwdpfile::updateOrCreate(
                        ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                        [
                            "expfile" => $pwdpinfos->exp_attach,
                        ]
                    );
                }
    
                if ($pwdpinfos->field_name == 'causeofd') {
                    $sat = Docform::updateOrCreate(['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id], [
                        'causeofd' => $pwdpinfos->field_newvalue,
                    ]);
                }
    
                if ($pwdpinfos->field_name == 'typeofd') {
                    $sat = Docform::updateOrCreate(['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id], [
                        'typeofd' => $pwdpinfos->field_newvalue,
                    ]);
                }
    
                if ($pwdpinfos->field_name == 'natureofd') {
                    $sat = Docform::updateOrCreate(['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id], [
                        'natureofd' => $pwdpinfos->field_newvalue,
                    ]);
                }
    
                if ($pwdpinfos->field_name == 'regnum') {
                    $data = explode('-', $pwdpinfos->field_newvalue);
                    $dat = explode('/', $data[0]);
                    $sat = Assessmentreport::updateOrCreate(['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id], [
                        'regnum' => $pwdpinfos->field_newvalue,
                        'regn' => $data[2],
                        'regb' => $dat[3],
                    ]);
                }
    
                if ($pwdpinfos->field_name == 'fittowork') {
                    $sat = Assessmentreport::updateOrCreate(['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id], [
                        'fittowork' => $pwdpinfos->field_newvalue,
                    ]);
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
                                return response()->json(['error' => 'The CNIC Field can`t be Null.'], 400);
                              
                            } else {
                                $exists = DB::select("SELECT count(id) as count from users where cnic  = '$pwdpinfos->field_newvalue'")[0]->count;
    
                                if ($exists > 0) {
                                    
                                    return response()->json(['error' => 'This CNIC Is Already Registered In DPMIS.'], 409);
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
                    if (count($Accounts) === 1 && $Accounts[0]->beneficiary_status === 'self') {
                        if($Accounts[0]->bvs_status != '4'){
                            HcAccounts::updateOrCreate(
                                ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                                [
                                    'cnic' => $pwdpinfos->ucnic,
                                ]
                            );
                        }
                        
                    } 
                } else if ($pwdpinfos->crms != null && $pwdpinfos->ucnic == null) {
                    $d = Pwdpinfo::updateOrCreate(['id' => $pwdpinfos->pwdpinfo_id], [
                        'cnic' => $pwdpinfos->crms,
                    ]);
                    $shouldRefreshPmt = true;
                }
    
                foreach ($columns as $column) {
                    if ($column == $pwdpinfos->field_name) {
                        if ($column == 'image') {
                            File::copy(public_path('uploads/temporary/' . $pwdpinfos->field_newvalue), public_path('uploads/profileimg/' . $pwdpinfos->field_newvalue));
                        }
                        Pwdpinfo::updateOrCreate(
                            ['id' => $pwdpinfos->pwdpinfo_id],
                            [
                                $column => $pwdpinfos->field_newvalue,
                            ]
                        );
                        if($column == 'cnic'){
                            $shouldRefreshPmt = true;
                           
                            if (count($Accounts) === 1 && $Accounts[0]->beneficiary_status === 'self') {
                                if($Accounts[0]->bvs_status != '4'){
                                    HcAccounts::updateOrCreate(
                                        ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                                        [
                                            $column => $pwdpinfos->field_newvalue,
                                        ]
                                    );
                                }
                                
                            } 
                        }
                        if ($column == 'relationship'){
                            if (count($Accounts) === 1 && $Accounts[0]->beneficiary_status === 'self') {
                                if($Accounts[0]->bvs_status != '4'){
                                    HcAccounts::updateOrCreate(
                                        ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                                        [
                                            $column => $pwdpinfos->field_newvalue,
                                        ]
                                    );
                                }
                               
                            } 
                        }
                        if($column == 'father_spouse_name'){
                           
                            if (count($Accounts) === 1 && $Accounts[0]->beneficiary_status === 'self') {
                                if($Accounts[0]->bvs_status != '4'){
                                    HcAccounts::updateOrCreate(
                                        ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                                        [
                                            $column => $pwdpinfos->field_newvalue,
                                        ]
                                    );
                                }
                                
                            } 
                        }
                        if($column == 'paddress'){
                           
                            if (count($Accounts) === 1 && $Accounts[0]->beneficiary_status === 'self') {
                                if($Accounts[0]->bvs_status != '4'){
                                    HcAccounts::updateOrCreate(
                                        ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                                        [
                                            'address' => $pwdpinfos->field_newvalue,
                                        ]
                                    );
                                }
                                
                            } 
                        }
                        if($column == 'gender'){
                           
                            if (count($Accounts) === 1 && $Accounts[0]->beneficiary_status === 'self') {
                                if($Accounts[0]->bvs_status != '4'){
                                    HcAccounts::updateOrCreate(
                                        ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                                        [
                                            $column => $pwdpinfos->field_newvalue,
                                        ]
                                    );
                                }
                                
                            } 
                        }
                        if($column == 'dob'){
                           
                            if (count($Accounts) === 1 && $Accounts[0]->beneficiary_status === 'self') {
                                if($Accounts[0]->bvs_status != '4'){
                                    HcAccounts::updateOrCreate(
                                        ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                                        [
                                            $column => $pwdpinfos->field_newvalue,
                                        ]
                                    );
                                }
                                
                            } 
                        }
                        if ($column == 'firstname'){
                           
                            if (count($Accounts) === 1 && $Accounts[0]->beneficiary_status === 'self') {
                                if($Accounts[0]->bvs_status != '4'){
                                    $nameParts = explode(' ', $Accounts[0]->name);
                                    $lastNameHCAccounts = array_pop($nameParts);
                                    $firstNameHCAccounts = implode(' ', $nameParts);
                                    $firstNameHCAccounts = $pwdpinfos->field_newvalue;
                                    $updatedName = trim($firstNameHCAccounts . ' ' . $lastNameHCAccounts);
                                    HcAccounts::updateOrCreate(
                                        ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                                        [
                                            'name' => $updatedName,
                                        ]
                                    );
                                }
                               
                            } 
                        }
                        if($column == 'lastname'){
                            if (count($Accounts) === 1 && $Accounts[0]->beneficiary_status === 'self') {
                                if($Accounts[0]->bvs_status != '4'){
                                    $nameParts = explode(' ', $Accounts[0]->name);
                                    $lastNameHCAccounts = array_pop($nameParts);
                                    $firstNameHCAccounts = implode(' ', $nameParts);
                                    $lastNameHCAccounts = $pwdpinfos->field_newvalue;
                                    $updatedName = trim($firstNameHCAccounts . ' ' . $lastNameHCAccounts);
                                    HcAccounts::updateOrCreate(
                                        ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                                        [
                                            'name' => $updatedName,
                                        ]
                                    );
                                }
                               
                            }
                           
                        }
                       
                    }
                }
    
                foreach ($colu as $column) {
                    if ($column == $pwdpinfos->field_name) {
                        Pwdpjob::updateOrCreate(
                            ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                            [
                                $column => $pwdpinfos->field_newvalue,
                            ]
                        );
                    }
                }
    
                foreach ($columnss as $column) {
                    if ($column == $pwdpinfos->field_name) {
                        Pwdpedu::updateOrCreate(
                            ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                            [
                                $column => $pwdpinfos->field_newvalue,
                            ]
                        );
                    }
                }
    
                foreach ($col as $column) {
                    if ($column == $pwdpinfos->field_name) {
                        Pwdpjob2::updateOrCreate(
                            ['pwdpinfos_id' => $pwdpinfos->pwdpinfo_id],
                            [
                                $column => $pwdpinfos->field_newvalue,
                            ]
                        );
                    }
                }
    
                Updateddetail::updateOrCreate(
                    ['id'  => $id],
                    [
                        'approval' => '1'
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
        } else {
            return response()->json(
                ['success' => 'No Data Found Against PWD...!',  'status' => '200'],
                200);
        }

       

        
        return response()->json(
            ['success' => 'Action Successful...!',  'status' => '200'],
            200);
    }

    public function updatedInfoPwd(Request $request, $district, $role)
    {
        $user_district = $district;
        if ($role == 'DD' || $role == 'Assessment Board' || $role == 'MS DHQ' || $role == 'Vocational Trainer' || $role == 'tevta' || $role == 'DO Welfare') {
            $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
            COUNT(CASE when  assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
            COUNT(CASE when updateddetails.id THEN updateddetails.id END) as totalUpdatePwd,
            COUNT(CASE when updateddetails.approval IS NULL THEN updateddetails.id END) as pending,
            COUNT(CASE when updateddetails.approval = '1' THEN updateddetails.id END) as approved,
            COUNT(CASE when updateddetails.approval = '0' THEN updateddetails.id END) as rejected
            FROM `updateddetails`
            LEFT JOIN pwdpinfos on pwdpinfos.id = updateddetails.pwdpinfo_id
            LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = pwdpinfos.id
            LEFT JOIN docforms on docforms.pwdpinfos_id = pwdpinfos.id
            LEFT JOIN users on users.id = pwdpinfos.user_id
            left JOIN mboards on mboards.id = users.board
            left JOIN bdistricts on bdistricts.id = mboards.bdistrict_id
            where bdistricts.id = '$user_district'
            GROUP by mboards.name, mboards.id, bdistricts.name
            order by mboards.id ");
        } else {
            $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
            COUNT(CASE when  assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
            COUNT(CASE when updateddetails.id THEN updateddetails.id END) as totalUpdatePwd,
            COUNT(CASE when updateddetails.approval IS NULL THEN updateddetails.id END) as pending,
            COUNT(CASE when updateddetails.approval = '1' THEN updateddetails.id END) as approved,
            COUNT(CASE when updateddetails.approval = '0' THEN updateddetails.id END) as rejected
            FROM `updateddetails`
            LEFT JOIN pwdpinfos on pwdpinfos.id = updateddetails.pwdpinfo_id
            LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = pwdpinfos.id
            LEFT JOIN docforms on docforms.pwdpinfos_id = pwdpinfos.id
            LEFT JOIN users on users.id = pwdpinfos.user_id
            left JOIN mboards on mboards.id = users.board
            left JOIN bdistricts on bdistricts.id = mboards.bdistrict_id
            GROUP by mboards.name, mboards.id, bdistricts.name
            order by mboards.id
            ");
        }
        return response()->json(
            ['totaldabs' => $totaldabs,  'status' => '200'],
            200);
    }
    
}