<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Appointment;
use App\Models\Assessmentreport;
use Illuminate\Support\Str;
use Validator;
use App\Models\Pwdpinfo;
use DB;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        
        $userData = $request->input();
        $currentDateTime = date('Y-m-d H:i:s');
        $rules = [
            "cnic" => "required",
        ];
        $validator = Validator::make($userData, $rules);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        if($request -> has('versionCode')){
            if($request -> versionCode != '4.5.3'){
                return response()->json([
                    'message' => 'Your PWD Executive app version is outdated. Please update to access the latest features.',
                    'update_url' => 'https://play.google.com/store/apps/details?id=pk.gov.pitb.execpwd&hl=en',
                    'status' => 426,
                ], 426);                
            }
        }
        $checkCNIC = User::where('cnic', $request->input('cnic'))->orwhere('email', $request->input('cnic'))->orwhere('crms', $request->input('cnic'))->count();
        $checkUser = User::where('cnic', $request->input('cnic'))->orwhere('email', $request->input('cnic'))->orwhere('crms', $request->input('cnic'))->first();

        if ($checkCNIC === 1) {
            // CHECK CNIC
            if (is_numeric($request->input('cnic'))) {
                $fieldType = 'cnic';
                if ((auth()->attempt(['cnic' => $request->input('cnic'), 'password' => $request->input('password')])) == true) {
                    // $user = auth()->user();
                    $user['id'] = auth()->user()->id;
                    $user['name'] = auth()->user()->name;
                    $user = auth()->user();
                    $userRoles = $user->roles->pluck('name')->toArray();
                    $c = count($userRoles);
                    // return response()->json(
                    //     [
                    //         'count' => $c,
                    //         'roles' => $userRoles
                    //     ],
                    //     200
                    // );
                    if (auth()->user()->HasRole('user') == true) {
                        $user['role'] = 'user';
                    } elseif (auth()->user()->HasRole('Admin') == true) {
                        $user['role'] = 'Admin';
                    } elseif (auth()->user()->HasRole('DD') == true) {
                        $user['role'] = 'DD';
                    } elseif (auth()->user()->HasRole('AMIS') == true) {
                        $user['role'] = 'AMIS';
                    } elseif (auth()->user()->HasRole('serviceprovider') == true) {
                        $user['role'] = 'serviceprovider';
                    } elseif (auth()->user()->HasRole('verifier') == true) {
                        $user['role'] = 'verifier';
                    }
                    elseif (auth()->user()->HasRole('vwc') == true) {
                        $user['role'] = 'vwc';
                    }
                    elseif (auth()->user()->HasRole('campofficer') == true) {
                        $user['role'] = 'campofficer';
                    }elseif (auth()->user()->HasRole('tevta') == true) {
                        $user['role'] = 'tevta';
                    } elseif (auth()->user()->HasRole('vendor') == true) {
                        $user['role'] = 'vendor';
                    } elseif (auth()->user()->HasRole('Directorpcrdp') == true) {
                        $user['role'] = 'Directorpcrdp';
                    } elseif (auth()->user()->HasRole('consultantdoc') == true) {
                        $user['role'] = 'consultantdoc';
                    } elseif (auth()->user()->HasRole('PAC') == true) {
                        $user['role'] = 'PAC';
                    } elseif (auth()->user()->HasRole('nadra') == true) {
                        $user['role'] = 'nadra';
                    } elseif (auth()->user()->HasRole('assessmentrechecking') == true) {
                        $user['role'] = 'assessmentrechecking';
                    } elseif (auth()->user()->HasRole('PSPA') == true) {
                        $user['role'] = 'PSPA';
                    } elseif (auth()->user()->HasRole('divisionaldirector') == true) {
                        $user['role'] = 'divisionaldirector';
                    } elseif (auth()->user()->HasRole('NASHEMAN') == true) {
                        $user['role'] = 'NASHEMAN';
                    } elseif (auth()->user()->HasRole('AppTrainer') == true) {
                        $user['role'] = 'AppTrainer';
                    } elseif (auth()->user()->HasRole('Assessment Board') == true) {
                        $user['role'] = 'Assessment Board';
                    } elseif (auth()->user()->HasRole('Vocational Trainer') == true) {
                        $user['role'] = 'Vocational Trainer';
                    } elseif (auth()->user()->HasRole('MS DHQ') == true) {
                        $user['role'] = 'MS DHQ';
                    } elseif (auth()->user()->HasRole('Drtc Swo') == true) {
                        $user['role'] = 'Drtc Swo';
                    } elseif (auth()->user()->HasRole('DO Welfare') == true) {
                        $user['role'] = 'DO Welfare';
                    } elseif (auth()->user()->HasRole('Medical Board') == true) {
                        $user['role'] = 'Medical Board';
                    } elseif (auth()->user()->HasRole('QA role') == true) {
                        $user['role'] = 'QA role';
                    } elseif (auth()->user()->hasRole('FocalPerson')) {
                        $user['role'] = 'FocalPerson';
                    } elseif (auth()->user()->HasRole('thqswo') == true) {
                        $user['role'] = 'thqswo';
                    } elseif (auth()->user()->HasRole('HCBOP') == true) {
                        $user['role'] = 'HCBOP';
                    }
                    
                    $user['cnic'] = auth()->user()->cnic;
                    $user['email'] = auth()->user()->email;
                    $user['password'] = auth()->user()->password;
                    $user['province'] = auth()->user()->province;
                    $user['division'] = auth()->user()->division;
                    $user['district'] = auth()->user()->district;
                    $user['board'] = auth()->user()->board;
                    $user['phoneno'] = auth()->user()->phoneno;
                    $user['profile_photo_path'] = auth()->user()->profile_photo_path;
                    $user['avatar_photo'] = auth()->user()->profile_photo_url;
                    $user['token'] = Str::random(40);
                    if (auth()->user()->HasRole('user') == true) {
                        $checkDabTab = DB::table('thqs')->where('cnic', $checkUser->cnic)->count();
                        if ($checkDabTab == '1') {
                            $DabTab = 'tab';
                        } else {
                            $DabTab = 'dab';
                        }
                        $loggedinpwd = User::find(auth()->user()->id);
                        $loggedin = $loggedinpwd->loggedin;
                        $loggedin++;
                        $loggedinpwd->loggedinfrom = 1;
                        $loggedinpwd->loggedin = $loggedin;
                        $loggedinpwd->lastlogin_at = $currentDateTime;
                        $loggedinpwd->save();
                        $checkPwdInfo = Pwdpinfo::where('user_id', auth()->user()->id)->get();
                        $authPwd = Pwdpinfo::where('user_id', auth()->user()->id)->first();
                        if ($authPwd != '') {
                            $checkAssesment = Assessmentreport::where('pwdpinfos_id', $checkPwdInfo[0]->id)->get();
                        } else {
                            $checkAssesment = null;
                        }
                        if ($authPwd != '') {
                            $checkAppointment = Appointment::where('pwdpinfos_id', $checkPwdInfo[0]->id)->get();
                        } else {
                            $checkAppointment = null;
                        }
                    } else {
                        $checkPwdInfo = null;
                        $checkAssesment = null;
                        $checkAppointment = null;
                        $DabTab = null;
                        $loggedinpwd = null;
                    }
                    return response()->json([
                        'message' => 'Login Successfully!',
                        'status' => 200,
                        'user' => $user,
                        'loggedinpwd' => $loggedinpwd,
                        'pwdinfo' => $checkPwdInfo,
                        'assessment' => $checkAssesment,
                        'appointment' => $checkAppointment,
                        'dabtab' => $DabTab,
                        'userroles' => $userRoles,
                        'count' => $c
                    ], 200);
                }
                // Check password
                else if ((auth()->attempt(['cnic' => $request->input('cnic'), 'password' => $request->input('password')])) == false) {

                    if ($request->input('password') == null) {
                        return response()->json([
                            'message' => 'Your password can`t be null..!',
                            'status' => 401,
                        ], 401);
                    } else {
                        return response()->json([
                            'message' => 'Your entered password is incorrect.',
                            'status' => 401,
                        ], 401);
                    }
                }
            }
            // EMAIL CHECK
            elseif (filter_var($request->input('cnic'), FILTER_VALIDATE_EMAIL)) {
                $fieldType = 'email';
                if ((auth()->attempt(['email' => $request->input('cnic'), 'password' => $request->input('password')])) == true) {
                    // $user = auth()->user();
                    $user['id'] = auth()->user()->id;
                    $user['name'] = auth()->user()->name;
                    $user = auth()->user();
                    $userRoles = $user->roles->pluck('name')->toArray();
                    $c = count($userRoles);
                    if (auth()->user()->HasRole('user') == true) {
                        $user['role'] = 'user';
                    } elseif (auth()->user()->HasRole('Admin') == true) {
                        $user['role'] = 'Admin';
                    } elseif (auth()->user()->HasRole('DD') == true) {
                        $user['role'] = 'DD';
                    } elseif (auth()->user()->HasRole('AMIS') == true) {
                        $user['role'] = 'AMIS';
                    } elseif (auth()->user()->HasRole('tevta') == true) {
                        $user['role'] = 'tevta';
                    } elseif (auth()->user()->HasRole('vendor') == true) {
                        $user['role'] = 'vendor';
                    } elseif (auth()->user()->HasRole('Directorpcrdp') == true) {
                        $user['role'] = 'Directorpcrdp';
                    } elseif (auth()->user()->HasRole('consultantdoc') == true) {
                        $user['role'] = 'consultantdoc';
                    } elseif (auth()->user()->HasRole('PAC') == true) {
                        $user['role'] = 'PAC';
                    } elseif (auth()->user()->HasRole('serviceprovider') == true) {
                        $user['role'] = 'serviceprovider';
                    } elseif (auth()->user()->HasRole('verifier') == true) {
                        $user['role'] = 'verifier';
                    }
                    elseif (auth()->user()->HasRole('campofficer') == true) {
                        $user['role'] = 'campofficer';
                    }
                    elseif (auth()->user()->HasRole('vwc') == true) {
                        $user['role'] = 'vwc';
                    }
                    elseif (auth()->user()->HasRole('nadra') == true) {
                        $user['role'] = 'nadra';
                    } elseif (auth()->user()->HasRole('assessmentrechecking') == true) {
                        $user['role'] = 'assessmentrechecking';
                    } elseif (auth()->user()->HasRole('PSPA') == true) {
                        $user['role'] = 'PSPA';
                    } elseif (auth()->user()->HasRole('divisionaldirector') == true) {
                        $user['role'] = 'divisionaldirector';
                    } elseif (auth()->user()->HasRole('NASHEMAN') == true) {
                        $user['role'] = 'NASHEMAN';
                    } elseif (auth()->user()->HasRole('AppTrainer') == true) {
                        $user['role'] = 'AppTrainer';
                    } elseif (auth()->user()->HasRole('Assessment Board') == true) {
                        $user['role'] = 'Assessment Board';
                    } elseif (auth()->user()->HasRole('Vocational Trainer') == true) {
                        $user['role'] = 'Vocational Trainer';
                    } elseif (auth()->user()->HasRole('MS DHQ') == true) {
                        $user['role'] = 'MS DHQ';
                    } elseif (auth()->user()->HasRole('Drtc Swo') == true) {
                        $user['role'] = 'Drtc Swo';
                    } elseif (auth()->user()->HasRole('DO Welfare') == true) {
                        $user['role'] = 'DO Welfare';
                    } elseif (auth()->user()->HasRole('Medical Board') == true) {
                        $user['role'] = 'Medical Board';
                    } elseif (auth()->user()->HasRole('QA role') == true) {
                        $user['role'] = 'QA role';
                    } elseif (auth()->user()->hasRole('FocalPerson')) {
                        $user['role'] = 'FocalPerson';
                    } elseif (auth()->user()->HasRole('thqswo') == true) {
                        $user['role'] = 'thqswo';
                    } elseif (auth()->user()->HasRole('HCBOP') == true) {
                        $user['role'] = 'HCBOP';
                    }


                    $user['cnic'] = auth()->user()->cnic;
                    $user['email'] = auth()->user()->email;
                    $user['password'] = auth()->user()->password;
                    $user['province'] = auth()->user()->province;
                    $user['division'] = auth()->user()->division;
                    $user['district'] = auth()->user()->district;
                    $user['board'] = auth()->user()->board;
                    $user['phoneno'] = auth()->user()->phoneno;
                    $user['profile_photo_path'] = auth()->user()->profile_photo_path;
                    $user['avatar_photo'] = auth()->user()->profile_photo_url;
                    $user['token'] = Str::random(40);
                    if (auth()->user()->HasRole('user') == true) {
                        $loggedinpwd = User::find(auth()->user()->id);
                        $loggedin = $loggedinpwd->loggedin;
                        $loggedin++;
                        $loggedinpwd->loggedinfrom = 1;
                        $loggedinpwd->loggedin = $loggedin;
                        $loggedinpwd->lastlogin_at = $currentDateTime;
                        $loggedinpwd->save();
                        $checkDabTab = DB::table('thqs')->where('cnic', $checkUser->cnic)->count();
                        if ($checkDabTab == '1') {
                            $DabTab = 'tab';
                        } else {
                            $DabTab = 'dab';
                        }
                        $checkPwdInfo = Pwdpinfo::where('user_id', auth()->user()->id)->get();
                        $authPwd = Pwdpinfo::where('user_id', auth()->user()->id)->first();
                        if ($authPwd != '') {
                            $checkAssesment = Assessmentreport::where('pwdpinfos_id', $checkPwdInfo[0]->id)->get();
                        } else {
                            $checkAssesment = null;
                        }
                        if ($authPwd != '') {
                            $checkAppointment = Appointment::where('pwdpinfos_id', $checkPwdInfo[0]->id)->get();
                        } else {
                            $checkAppointment = null;
                        }
                    } else {
                        $checkPwdInfo = null;
                        $checkAssesment = null;
                        $checkAppointment = null;
                        $DabTab = null;
                        $loggedinpwd = null;
                    }

                    return response()->json([
                        'message' => 'Login Successfully!',
                        'status' => 200,
                        'user' => $user,
                        'pwdinfo' => $checkPwdInfo,
                        'loggedinpwd' => $loggedinpwd,
                        'assessment' => $checkAssesment,
                        'appointment' => $checkAppointment,
                        'dabtab' => $DabTab,
                        'userroles' => $userRoles,
                        'count' => $c
                    ], 200);
                }
                // Check password
                else if ((auth()->attempt(['email' => $request->input('cnic'), 'password' => $request->input('password')])) == false) {
                    if ($request->input('password') == null) {
                        return response()->json([
                            'message' => 'Your password can`t be null..!',
                            'status' => 401,
                        ], 401);
                    } else {
                        return response()->json([
                            'message' => 'Your entered password is incorrect.',
                            'status' => 401,
                        ], 401);
                    }
                }
            }
            // CRMS
            elseif (ctype_alnum($request->input('cnic'))) {
                $fieldType = 'crms';
                if ((auth()->attempt(['crms' => $request->input('cnic'), 'password' => $request->input('password')])) == true) {
                    // $user = auth()->user();
                    $user['id'] = auth()->user()->id;
                    $user['name'] = auth()->user()->name;
                    $user = auth()->user();
                    $userRoles = $user->roles->pluck('name')->toArray();
                    $c = count($userRoles);
                    if (auth()->user()->HasRole('user') == true) {
                        $user['role'] = 'user';
                    } elseif (auth()->user()->HasRole('Admin') == true) {
                        $user['role'] = 'Admin';
                    } elseif (auth()->user()->HasRole('DD') == true) {
                        $user['role'] = 'DD';
                    } elseif (auth()->user()->HasRole('AMIS') == true) {
                        $user['role'] = 'AMIS';
                    } elseif (auth()->user()->HasRole('tevta') == true) {
                        $user['role'] = 'tevta';
                    } elseif (auth()->user()->HasRole('vendor') == true) {
                        $user['role'] = 'vendor';
                    } elseif (auth()->user()->HasRole('Directorpcrdp') == true) {
                        $user['role'] = 'Directorpcrdp';
                    } elseif (auth()->user()->HasRole('consultantdoc') == true) {
                        $user['role'] = 'consultantdoc';
                    } elseif (auth()->user()->HasRole('PAC') == true) {
                        $user['role'] = 'PAC';
                    } elseif (auth()->user()->HasRole('nadra') == true) {
                        $user['role'] = 'nadra';
                    } elseif (auth()->user()->HasRole('assessmentrechecking') == true) {
                        $user['role'] = 'assessmentrechecking';
                    } elseif (auth()->user()->HasRole('serviceprovider') == true) {
                        $user['role'] = 'serviceprovider';
                    } elseif (auth()->user()->HasRole('verifier') == true) {
                        $user['role'] = 'verifier';
                        
                    } 
                    elseif (auth()->user()->HasRole('campofficer') == true) {
                        $user['role'] = 'campofficer';
                    }
                    elseif (auth()->user()->HasRole('vwc') == true) {
                        $user['role'] = 'vwc';
                    }
                    elseif (auth()->user()->HasRole('PSPA') == true) {
                        $user['role'] = 'PSPA';
                    } elseif (auth()->user()->HasRole('divisionaldirector') == true) {
                        $user['role'] = 'divisionaldirector';
                    } elseif (auth()->user()->HasRole('NASHEMAN') == true) {
                        $user['role'] = 'NASHEMAN';
                    } elseif (auth()->user()->HasRole('AppTrainer') == true) {
                        $user['role'] = 'AppTrainer';
                    } elseif (auth()->user()->HasRole('Assessment Board') == true) {
                        $user['role'] = 'Assessment Board';
                    } elseif (auth()->user()->HasRole('Vocational Trainer') == true) {
                        $user['role'] = 'Vocational Trainer';
                    } elseif (auth()->user()->HasRole('MS DHQ') == true) {
                        $user['role'] = 'MS DHQ';
                    } elseif (auth()->user()->HasRole('Drtc Swo') == true) {
                        $user['role'] = 'Drtc Swo';
                    } elseif (auth()->user()->HasRole('DO Welfare') == true) {
                        $user['role'] = 'DO Welfare';
                    } elseif (auth()->user()->HasRole('Medical Board') == true) {
                        $user['role'] = 'Medical Board';
                    } elseif (auth()->user()->HasRole('QA role') == true) {
                        $user['role'] = 'QA role';
                    } elseif (auth()->user()->hasRole('FocalPerson')) {
                        $user['role'] = 'FocalPerson';
                    } elseif (auth()->user()->HasRole('thqswo') == true) {
                        $user['role'] = 'thqswo';
                    } elseif (auth()->user()->HasRole('HCBOP') == true) {
                        $user['role'] = 'HCBOP';
                    }
                    $user['cnic'] = auth()->user()->cnic;
                    $user['email'] = auth()->user()->email;
                    $user['password'] = auth()->user()->password;
                    $user['province'] = auth()->user()->province;
                    $user['division'] = auth()->user()->division;
                    $user['district'] = auth()->user()->district;
                    $user['board'] = auth()->user()->board;
                    $user['phoneno'] = auth()->user()->phoneno;
                    $user['profile_photo_path'] = auth()->user()->profile_photo_path;
                    $user['avatar_photo'] = auth()->user()->profile_photo_url;
                    $user['token'] = Str::random(40);
                    if (auth()->user()->HasRole('user') == true) {
                        $loggedinpwd = User::find(auth()->user()->id);
                        $loggedin = $loggedinpwd->loggedin;
                        $loggedin++;
                        $loggedinpwd->loggedinfrom = 1;
                        $loggedinpwd->loggedin = $loggedin;
                        $loggedinpwd->lastlogin_at = $currentDateTime;
                        $loggedinpwd->save();
                        $checkDabTab = DB::table('thqs')->where('cnic', $checkUser->cnic)->count();
                        if ($checkDabTab == '1') {
                            $DabTab = 'tab';
                        } else {
                            $DabTab = 'dab';
                        }
                        $checkPwdInfo = Pwdpinfo::where('user_id', auth()->user()->id)->get();
                        $authPwd = Pwdpinfo::where('user_id', auth()->user()->id)->first();
                        if ($authPwd != '') {
                            $checkAssesment = Assessmentreport::where('pwdpinfos_id', $checkPwdInfo[0]->id)->get();
                        } else {
                            $checkAssesment = null;
                        }
                        if ($authPwd != '') {
                            $checkAppointment = Appointment::where('pwdpinfos_id', $checkPwdInfo[0]->id)->get();
                        } else {
                            $checkAppointment = null;
                        }
                    } else {
                        $checkPwdInfo = null;
                        $checkAssesment = null;
                        $checkAppointment = null;
                        $DabTab = null;
                        $loggedinpwd = null;
                    }
                    return response()->json([
                        'message' => 'Login Successfully!',
                        'status' => 200,
                        'user' => $user,
                        'pwdinfo' => $checkPwdInfo,
                        'assessment' => $checkAssesment,
                        'loggedinpwd' => $loggedinpwd,
                        'appointment' => $checkAppointment,
                        'dabtab' => $DabTab,
                        'userroles' => $userRoles,
                        'count' => $c
                    ], 200);
                }
                // Check password
                else if ((auth()->attempt(['crms' => $request->input('cnic'), 'password' => $request->input('password')])) == false) {
                    if ($request->input('password') == null) {
                        return response()->json([
                            'message' => 'Your password can`t be null..!',
                            'status' => 401,
                        ], 401);
                    } else {
                        return response()->json([
                            'message' => 'Your entered password is incorrect.',
                            'status' => 401,
                        ], 401);
                    }
                }
            } else {
                return response()->json([
                    'message' => 'The credentials you entered are incorrect.',
                    'status' => 401,
                ], 401);
            }
        } else if ($checkCNIC === 0) {
            return response()->json([
                'message' => 'Your entered credentials are incorrect.',
                'status' => 401,
            ], 401);
        }
        return response()->json([
            'message' => 'The credentials you entered are incorrect.',
            'status' => 401,
        ], 401);
    }
}
