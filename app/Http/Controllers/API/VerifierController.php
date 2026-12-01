<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Biometric;
use App\Models\BTehsil;
use App\Models\Building;
use App\Models\BuildingApproval;
use App\Models\BuildingApprovalLog;
use App\Models\BuildingCategories;
use App\Models\BuildingFactor;
use App\Models\BuildingSubCategories;
use App\Models\Cause;
use App\Models\Causeofd;
use App\Models\Guardian;
use App\Models\HcAccounts;
use App\Models\HcAnswers;
use App\Models\HcDraftinfos;
use App\Models\HcFeedback;
use App\Models\HcProthesis;
use App\Models\HcQuestions;
use App\Models\HcUpdate;
use App\Models\HimmatVerification;
use App\Models\HimmatVerifications;
use App\Models\Mso_type;
use App\Models\Prothesis;
use App\Models\Pwdpinfo;
use App\Models\Tehsil;
use App\Models\Type;
use App\Models\Typeofd;
use Carbon\Exceptions\InvalidFormatException;
use Carbon\Carbon;
use Faker\Core\Number;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect as LaravelRedirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Exception;

class VerifierController extends Controller
{
    public function fillGuardian(Request $request)
    {
        if ($request->isMethod('post')) {
            $guardianData = $request->input();

            $rules = [
                'firstname' => 'required',
                'lastname' => 'required',
                'cnic' => 'required|digits:13',
                'phoneno' => 'required|digits:11',
                'dob' => 'required',
                'father_spouse_name' => 'required',
                'district' => 'required',
                'tehsil' => 'required',
                'address' => 'required',
                'cnic_issuedate' => 'required'
            ];

            $validator = Validator::make($guardianData, $rules);

            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }
            return response()->json(
                [
                    'success' => 'Kindly Update Your Mobile Application From Google PlayStore...!',
                    'verifier' => $request->all(),
                    'status' => 200
                ],
                200
            );

            $guardian = new Guardian();

            $guardian->pwdpinfos_id = $request->pwd_id;
            $guardian->firstname = $request->firstname;
            $guardian->lastname = $request->lastname;
            $guardian->cnic = $request->cnic;
            $guardian->cnic_issuedate = $request->cnic_issuedateguardian;
            $guardian->relation = $request->relation;
            $guardian->phoneno = $request->phoneno;
            $guardian->dob = $request->dob;
            $guardian->address = $request->address;
            $guardian->district = $request->district;
            $guardian->tehsil = $request->tehsil;
            $guardian->gender = $request->gender;
            $guardian->father_spouse_name = $request->father_spouse_name;
            $currentTimestamp = date('Y-m-d H:i:s');
            $guardian->created_at = $currentTimestamp;
            $guardian->updated_at = $currentTimestamp;
            $guardian->save();

            if ($request['verification_status'] == 'Verified') {
                $HCAccounts = new HcAccounts();
                $HCAccounts->pwdpinfos_id = $request['pwd_id'];
                $HCAccounts->beneficiary_status = 'guardian';
                $HCAccounts->directorverification = '0';
                $HCAccounts->cnic_issuedate = $request->cnic_issuedate;
                $HCAccounts->dob = $request->dob;
                $HCAccounts->name = $request->firstname . ' ' . $request->lastname;
                $HCAccounts->father_spouse_name = $request->father_spouse_name;
                $HCAccounts->relationship = $request->relation;
                $HCAccounts->gender = $request->gender;
                $HCAccounts->cnic = $request->cnic;
                $HCAccounts->address = $request->address;
                $HCAccounts->district = $request->district;
                $HCAccounts->tehsil = $request->tehsil;
                $HCAccounts->cnic_issuedate = $request->cnic_issuedate;
                $HCAccounts->directorverification = '0';
                $currentTimestamp = date('Y-m-d H:i:s');
                $HCAccounts->created_at = $currentTimestamp;
                $HCAccounts->updated_at = $currentTimestamp;
                $HCAccounts->save();
            }

            return response()->json(
                [
                    'success' => 'Guardian Registered Succuessfully...!',
                    'guardian' => $request->all(),
                    'status' => 200
                ],
                200
            );
        }
    }

    public function registerVerifier(Request $request)
    {
        if ($request->isMethod('post')) {
            $verifierData = $request->input();

            $rules = [
                'pwdpinfos_id' => 'required',
                'himmat_id' => 'required',
                'district' => 'required',
                'tehsil' => 'required',
                'board' => 'required',
                'picture' => '',
                'verification_status' => 'required',
                'verified_date' => 'required',
                'status_remarks' => 'required',
                'employment_status' => 'required',
                'designation' => '',
                'govt_employe' => 'required',
                'longitude' => 'required',
                'latitude' => 'required',
                'beneficiary_info' => 'required',
                'cnic_issuedate' => 'required',
                'verifier_id' => 'required'
            ];

            $validator = Validator::make($verifierData, $rules);

            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }
            return response()->json(
                [
                    'success' => 'Kindly Update Your Mobile Application From Google PlayStore...!',
                    'verifier' => $request->all(),
                    'status' => 200
                ],
                200
            );
            $Verifier = new HimmatVerifications();
            $Verifier->pwdpinfos_id = $request['pwdpinfos_id'];
            $Verifier->verifier_id = $request['verifier_id'];
            $Verifier->himmat_id = $request['himmat_id'];
            $Verifier->district = $request['district'];
            $Verifier->tehsil = $request['tehsil'];
            $Verifier->board = $request['board'];
            $fileName = '';
            if ($request->hasFile('picture')) {
                $fileName = time() . '_' . $request->file('picture')->getClientOriginalName();

                $request->file('picture')->storeAs('assets/hc/verifier/pwdimage', $fileName, 'public');

                $Verifier->picture = $fileName;
            } else {
                $image = $request->picture;
                $image = str_replace('data:image/png;base64,', '', $image);
                $image = str_replace(' ', '+', $image);
                $fName = time() . '_' . $request->pwdpinfos_id . '.png';
                $Verifier->picture = $fName;
                file_put_contents(public_path('assets/hc/verifier/pwdimage/' . $fName), base64_decode($image));
            }
            $Verifier->verification_status = $request['verification_status'];
            $Verifier->verified_date = $request['verified_date'];
            $Verifier->status_remarks = $request['status_remarks'];
            $Verifier->employment_status = $request['employment_status'];
            if ($request['employment_status'] == 'NotEmployed') {
                $Verifier->designation = 'NA';
            } else {
                $Verifier->designation = $request['designation'];
            }
            $Verifier->govt_employe = $request['govt_employe'];
            $Verifier->longitude = $request['longitude'];
            $Verifier->latitude = $request['latitude'];
            $Verifier->beneficiary_info = $request['beneficiary_info'];
            $Verifier->cnic_issuedate = $request['cnic_issuedate'];
            $currentTimestamp = date('Y-m-d H:i:s');
            $Verifier->created_at = $currentTimestamp;
            $Verifier->updated_at = $currentTimestamp;
            $Verifier->save();
        }
    }

    private function handleImageUpload(Request $request)
    {
        if ($request->has('image')) {
            $image = $request->image;
            $image = str_replace('data:image/png;base64,', '', $image);
            $image = str_replace(' ', '+', $image);
            $fName = time() . '_' . $request->pwdpinfos_id . '.png';
            file_put_contents(public_path('assets/hc/verifier/biometrics/' . $fName), base64_decode($image));
            return $fName;
        }
        return null;
    }

    private function handleImageUploadDevice(Request $request)
    {
        if ($request->device_image) {
            $image = $request->device_image;
            $image = str_replace('data:image/png;base64,', '', $image);
            $image = str_replace(' ', '+', $image);
            $dName = time() . '_' . $request->pwdpinfos_id . '_device' . '.png';

            file_put_contents(public_path('assets/hc/verifier/biometrics/device/' . $dName), base64_decode($image));
            return $dName;
            // $image      = $request->device_image;  // your base64 encoded
            // $image      = str_replace('data:image/png;base64,', '', $image);
            // $image      = str_replace(' ', '+', $image);
            // $imageName  = time() . '_' . $request->pwdpinfos_id .'_device'. '.png';

            // Storage::disk('public')->put($imageName, base64_decode($image));
            // return $imageName;
        }
        return null;
    }

    private function handleImageEdit(Request $request)
    {
        if ($request->has('image') && $request->status_capturedfingerprint == '1') {
            $image = $request->image;
            $image = str_replace('data:image/png;base64,', '', $image);
            $image = str_replace(' ', '+', $image);
            $fName = time() . '_' . $request->pwdpinfos_id . '.png';
            file_put_contents(public_path('assets/hc/verifier/biometrics/' . $fName), base64_decode($image));
            return $fName;
        } else {
            return $request->image;
        }
    }

    private function handleImageUploadDeviceEdit(Request $request)
    {
        if ($request->device_image && $request->status_devicefingerprint == '1') {
            $image = $request->device_image;
            $image = str_replace('data:image/png;base64,', '', $image);
            $image = str_replace(' ', '+', $image);
            $dName = time() . '_' . $request->pwdpinfos_id . '_device' . '.png';

            file_put_contents(public_path('assets/hc/verifier/biometrics/device/' . $dName), base64_decode($image));
            return $dName;
        } else {
            return $request->device_image;
        }
    }

    public function registerVerifierTest(Request $request)
    {
        if ($request->isMethod('post')) {
            $verifierData = $request->input();
            // hc_verifier rules
            $rules = [
                'pwdpinfos_id' => 'required',
                'himmat_id' => 'required',
                'district' => 'required',
                'tehsil' => 'required',
                'board' => 'required',
                'picture' => '',
                'verification_status' => 'required',
                'verified_date' => 'required',
                'status_remarks' => 'required',
                'employment_status' => 'required',
                'designation' => '',
                'govt_employe' => 'required',
                'longitude' => 'required',
                'latitude' => 'required',
                'beneficiary_info' => 'required',
                'cnic_issuedate' => 'required',
                'verifier_id' => 'required'
            ];

            $validator = Validator::make($verifierData, $rules);
            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }
            return response()->json(
                [
                    'success' => 'Kindly Update Your Mobile Application From Google PlayStore...!',
                    'verifier' => $request->all(),
                    'status' => 200
                ],
                200
            );
            $Verifier = new HimmatVerifications();
            $Verifier->pwdpinfos_id = $request['pwdpinfos_id'];
            $Verifier->verifier_id = $request['verifier_id'];
            $Verifier->himmat_id = $request['himmat_id'];
            $Verifier->district = $request['district'];
            $Verifier->tehsil = $request['tehsil'];
            $Verifier->board = $request['board'];
            $Verifier->assistive_device = $request['assistive_device'];
            $fileName = '';
            if ($request->hasFile('picture')) {
                $fileName = time() . '_' . $request->file('picture')->getClientOriginalName();
                $request->file('picture')->storeAs('assets/hc/verifier/pwdimage', $fileName, 'public');
                $Verifier->picture = $fileName;
            } else {
                $image = $request->picture;
                $image = str_replace('data:image/png;base64,', '', $image);
                $image = str_replace(' ', '+', $image);
                $fName = time() . '_' . $request->pwdpinfos_id . '.png';
                $Verifier->picture = $fName;
                file_put_contents(public_path('assets/hc/verifier/pwdimage/' . $fName), base64_decode($image));
            }
            $Verifier->verification_status = $request['verification_status'];
            $Verifier->verified_date = $request['verified_date'];
            $Verifier->status_remarks = $request['status_remarks'];
            $Verifier->employment_status = $request['employment_status'];
            if ($request['employment_status'] == 'NotEmployed') {
                $Verifier->designation = 'NA';
            } else {
                $Verifier->designation = $request['designation'];
            }
            $Verifier->govt_employe = $request['govt_employe'];
            $Verifier->longitude = $request['longitude'];
            $Verifier->latitude = $request['latitude'];
            $Verifier->beneficiary_info = $request['beneficiary_info'];
            $Verifier->cnic_issuedate = $request['cnic_issuedate'];
            $currentTimestamp = date('Y-m-d H:i:s');
            $Verifier->created_at = $currentTimestamp;
            $Verifier->updated_at = $currentTimestamp;
            $Verifier->save();

            if ($request['beneficiary_info'] == 'self' && $request['verification_status'] == 'Verified') {
                $HCAccounts = new HcAccounts();
                $HCAccounts->pwdpinfos_id = $request['pwdpinfos_id'];
                $basicInfo = DB::select("select * from pwdpinfos where id = '$request->pwdpinfos_id'")[0];

                $HCAccounts->name = $basicInfo->firstname . ' ' . $basicInfo->lastname;
                $HCAccounts->father_spouse_name = $basicInfo->father_spouse_name;
                $HCAccounts->relationship = $basicInfo->relationship;
                $HCAccounts->gender = $basicInfo->gender;
                $HCAccounts->cnic = $basicInfo->cnic;
                $HCAccounts->dob = $basicInfo->dob;
                $HCAccounts->address = $basicInfo->ppaddress;
                $HCAccounts->district = $basicInfo->district;
                $HCAccounts->tehsil = $basicInfo->tehsil;
                $HCAccounts->cnic_issuedate = $request->cnic_issuedate;
                $HCAccounts->beneficiary_status = $request->beneficiary_info;
                $HCAccounts->directorverification = '0';

                $currentTimestamp = date('Y-m-d H:i:s');
                $HCAccounts->created_at = $currentTimestamp;
                $HCAccounts->updated_at = $currentTimestamp;
                $HCAccounts->save();
            } else if ($request['beneficiary_info'] == 'guardian') {
                $guardian = new Guardian();

                $guardian->pwdpinfos_id = $request->pwd_id;
                $guardian->firstname = $request->firstname;
                $guardian->lastname = $request->lastname;
                $guardian->cnic = $request->cnic;
                $guardian->cnic_issuedate = $request->cnic_issuedateguardian;
                $guardian->relation = $request->relation;
                $guardian->phoneno = $request->phoneno;

                $guardian->dob = $request->dob;
                $guardian->address = $request->address;
                $guardian->district = $request->district;
                $guardian->tehsil = $request->tehsil;
                $guardian->gender = $request->gender;
                $guardian->father_spouse_name = $request->father_spouse_name;
                $currentTimestamp = date('Y-m-d H:i:s');
                $guardian->created_at = $currentTimestamp;
                $guardian->updated_at = $currentTimestamp;
                $guardian->save();

                // return response()->json([
                //     'verification status'=>$request->verification_status,
                // ]);
                $HCAccounts = null;
                if ($request->verification_status == 'Verified') {
                    $HCAccounts = new HcAccounts();
                    $HCAccounts->pwdpinfos_id = $request['pwd_id'];
                    $HCAccounts->beneficiary_status = 'guardian';
                    $HCAccounts->directorverification = '0';
                    $HCAccounts->cnic_issuedate = $request->cnic_issuedate;
                    $HCAccounts->dob = $request->dob;
                    $HCAccounts->name = $request->firstname . ' ' . $request->lastname;
                    $HCAccounts->father_spouse_name = $request->father_spouse_name;
                    $HCAccounts->relationship = $request->relation;
                    $HCAccounts->gender = $request->gender;
                    $HCAccounts->cnic = $request->cnic;
                    $HCAccounts->address = $request->address;
                    $HCAccounts->district = $request->district;
                    $HCAccounts->tehsil = $request->tehsil;
                    $HCAccounts->cnic_issuedate = $request->cnic_issuedate;
                    $HCAccounts->directorverification = '0';
                    $currentTimestamp = date('Y-m-d H:i:s');
                    $HCAccounts->created_at = $currentTimestamp;
                    $HCAccounts->updated_at = $currentTimestamp;
                    $HCAccounts->save();
                }
            }

            $biometric = Biometric::updateOrCreate(
                ['pwdpinfos_id' => $request->pwdpinfos_id],
                [
                    'signature' => $request->signature,
                    'publickey' => $request->publickey,
                    'payload' => $request->payload,
                    'biometric_belongs' => $request->biometric_belongs,
                    'remarks' => $request->biometric_belongs == 'guardian' ? $request->remarks : null,
                    'relation' => $request->biometric_belongs == 'guardian' ? $request->relation : null,
                    'image' => $this->handleImageUpload($request),
                    'device_image' => $request->biometric_from == 'device' ? $this->handleImageUploadDevice($request) : null,
                    'biometric_from' => $request->biometric_from
                ]
            );

            return response()->json(
                [
                    'success' => 'Verifier Registered Succuessfully...!',
                    'verifier' => $Verifier,
                    'HC Account' => $HCAccounts,
                    'Biometric' => $biometric,
                    // 'picture' => $fileName,
                    'status' => 200
                ],
                200
            );
            // $rules1 = [
            //     'pwdpinfos_id' => 'required|string',
            //     'signature' => '',
            //     'publickey' => '',
            //     'payload' => '',
            //     'image'=> 'required',
            //     'relation' => '',
            //     'remarks' => '',
            //     'biometric_belongs' => '',
            //     'device_image' => '',
            //     'biometric_from' => ''
            // ];

            // $validator1 = Validator::make($request->all(), $rules1);

            // if ($validator1->fails()) {

            //     return response()->json($validator1->errors(), 422);

            // }

            // $biometric = Biometric::updateOrCreate(
            //     ['pwdpinfos_id' => $request->pwdpinfos_id],
            //     [
            //         'signature' => $request->signature,
            //         'publickey' => $request->publickey,
            //         'payload' => $request->payload,
            //         'biometric_belongs' => $request->biometric_belongs,
            //         'remarks' => $request->biometric_belongs == 'guardian' ? $request->remarks : null,
            //         'relation' => $request->biometric_belongs == 'guardian' ? $request->relation : null,
            //         'image' => $this->handleImageUpload($request),
            //         'device_image' => $request->biometric_from == 'device' ? $this->handleImageUploadDevice($request) : null,
            //         'biometric_from' =>  $request->biometric_from

            //     ]
            // );
        }
    }

    public function registerVerifierFinal(Request $request)
    {
        try {
            // Start the transaction
            DB::beginTransaction();
            if ($request->isMethod('post')) {
                $verifierData = $request->input();
                // hc_verifier rules
                $rules = [
                    'pwdpinfos_id' => 'required',
                    'himmat_id' => 'required',
                    'district' => 'required',
                    'tehsil' => 'required',
                    'board' => 'required',
                    'picture' => '',
                    'verification_status' => 'required',
                    'verified_date' => 'required',
                    'status_remarks' => 'required',
                    'employment_status' => 'required',
                    'designation' => '',
                    'govt_employe' => 'required',
                    'longitude' => 'required',
                    'latitude' => 'required',
                    'beneficiary_info' => 'required',
                    'cnic_issuedate' => 'required',
                    'verifier_id' => 'required'
                ];

                $validator = Validator::make($verifierData, $rules);
                if ($validator->fails()) {
                    return response()->json($validator->errors(), 422);
                }
                $basicInfo = DB::select("select * from pwdpinfos where id = '$request->pwdpinfos_id'")[0];
                $validatorAccounts = Validator::make((array) $basicInfo, [
                    'firstname' => ['required', 'string', 'max:255', 'regex:/^[A-Za-z ]+$/'],
                    'lastname' => ['nullable', 'string', 'max:255', 'regex:/^[A-Za-z ]+$/'],
                    'father_spouse_name' => ['required', 'string', 'max:255', 'regex:/^[A-Za-z ]+$/'],
                    'relationship' => 'required|string|in:Spouse_Name,Father_Name',
                    'gender' => 'required|string|in:Male,Female,Transgender',
                    'cnic' => 'required|string|regex:/^\d{13}$/',
                    'dob' => ['required', 'date', 'before:today', 'regex:/^(19|20)\d{2}-\d{2}-\d{2}$/'],
                    'ppaddress' => ['required', 'string', 'max:500', 'regex:/^[a-zA-Z0-9\/,\-.\s]+$/'],
                    'district' => 'required',
                    'tehsil' => 'required',
                    'phone' => 'required|string|regex:/^\d{11}$/',
                ]);
                if ($validatorAccounts->fails() && $request->verification_status == 'Verified') {
                    return response()->json(
                        [
                            'success' => collect($validatorAccounts->errors()->toArray())
                                ->flatten()
                                ->map(function ($msg) {
                                    $msg = str_replace('The', 'PWD', $msg);
                                    if (strpos($msg, 'ppaddress') !== false) {
                                        $msg = str_replace('ppaddress', 'Address', $msg);
                                    }
                                    if (strpos($msg, 'dob') !== false) {
                                        $msg = str_replace('dob', 'Date of Birth', $msg);
                                    }

                                    return $msg;
                                })
                                ->implode(' ') . ' Please Update PWD Info and select In Progress Verification Status.',
                            'status' => 400
                        ],
                        400
                    );
                }
                if ($request->verification_status != 'Not Found' && $request->verification_status != 'Died') {
                    $biometric = Biometric::where('pwdpinfos_id', $request->pwdpinfos_id)->first();

                    if ($biometric) {
                        $biometric->pwdpinfos_id = $request->pwdpinfos_id;
                        $biometric->signature = $request->signature;
                        $biometric->publickey = $request->publickey;
                        $biometric->payload = $request->payload;
                        $biometric->biometric_belongs = $request->biometric_belongs;
                        if ($request->biometric_belongs == 'guardian') {
                            $biometric->remarks = $request->remarks;
                            $biometric->relation = $request->relation;
                        } else {
                            $biometric->remarks = null;
                            $biometric->relation = null;
                        }
                        $biometric->image = $this->handleImageUpload($request);
                        if ($request->biometric_from == 'device') {
                            $biometric->device_image = $this->handleImageUploadDevice($request);
                        } else {
                            $biometric->device_image = null;
                        }

                        $biometric->biometric_from = $request->biometric_from;
                    } else {
                        $biometric = new Biometric();
                        $biometric->pwdpinfos_id = $request->pwdpinfos_id;
                        $biometric->signature = $request->signature;
                        $biometric->publickey = $request->publickey;
                        $biometric->payload = $request->payload;
                        $biometric->biometric_belongs = $request->biometric_belongs;
                        if ($request->biometric_belongs == 'guardian') {
                            $biometric->remarks = $request->remarks;
                            $biometric->relation = $request->relation;
                        } else {
                            $biometric->remarks = null;
                            $biometric->relation = null;
                        }
                        $biometric->image = $this->handleImageUpload($request);
                        if ($request->biometric_from == 'device') {
                            $biometric->device_image = $this->handleImageUploadDevice($request);
                        } else {
                            $biometric->device_image = null;
                        }

                        $biometric->biometric_from = $request->biometric_from;
                    }
                }

                $VerifierCount = HimmatVerifications::where('pwdpinfos_id', $request['pwdpinfos_id'])->count();
                if ($VerifierCount == 0) {
                    $Verifier = new HimmatVerifications();
                    $Verifier->pwdpinfos_id = $request['pwdpinfos_id'];
                    $Verifier->verifier_id = $request['verifier_id'];
                    $Verifier->himmat_id = $request['himmat_id'];
                    $Verifier->district = $request['district'];
                    $Verifier->tehsil = $request['tehsil'];
                    $Verifier->board = $request['board'];
                    $Verifier->assistive_device = $request['assistive_device'];
                    $fileName = '';
                    if ($request->verification_status != 'Not Found' && $request->verification_status != 'Died') {
                        if ($request->hasFile('picture')) {
                            $fileName = time() . '_' . $request->file('picture')->getClientOriginalName();
                            $request->file('picture')->storeAs('assets/hc/verifier/pwdimage', $fileName, 'public');
                            $Verifier->picture = $fileName;
                        } else {
                            $image = $request->picture;
                            $image = str_replace('data:image/png;base64,', '', $image);
                            $image = str_replace(' ', '+', $image);
                            $fName = time() . '_' . $request->pwdpinfos_id . '.png';
                            $Verifier->picture = $fName;
                            file_put_contents(public_path('assets/hc/verifier/pwdimage/' . $fName), base64_decode($image));
                        }
                    } else {
                        $Verifier->picture = 'notApplicable.png';
                    }

                    $Verifier->verification_status = $request['verification_status'];
                    $Verifier->verified_date = $request['verified_date'];
                    $Verifier->status_remarks = $request['status_remarks'];
                    $Verifier->employment_status = $request['employment_status'];
                    if ($request['employment_status'] == 'NotEmployed') {
                        $Verifier->designation = 'NA';
                    } else {
                        $Verifier->designation = $request['designation'];
                    }
                    $Verifier->govt_employe = $request['govt_employe'];
                    $Verifier->longitude = $request['longitude'];
                    $Verifier->latitude = $request['latitude'];
                    $Verifier->beneficiary_info = $request['beneficiary_info'];
                    $Verifier->cnic_issuedate = $request['cnic_issuedate'];
                    $currentTimestamp = date('Y-m-d H:i:s');
                    $Verifier->created_at = $currentTimestamp;
                    $Verifier->updated_at = $currentTimestamp;
                } else {
                    $Verifier = HimmatVerifications::where('pwdpinfos_id', $request['pwdpinfos_id'])->first();
                    $Verifier->pwdpinfos_id = $request['pwdpinfos_id'];
                    $Verifier->verifier_id = $request['verifier_id'];
                    $Verifier->himmat_id = $request['himmat_id'];
                    $Verifier->district = $request['district'];
                    $Verifier->tehsil = $request['tehsil'];
                    $Verifier->board = $request['board'];
                    $Verifier->assistive_device = $request['assistive_device'];
                    $fileName = '';
                    if ($request->verification_status != 'Not Found' && $request->verification_status != 'Died') {
                        if ($request->hasFile('picture')) {
                            $fileName = time() . '_' . $request->file('picture')->getClientOriginalName();
                            $request->file('picture')->storeAs('assets/hc/verifier/pwdimage', $fileName, 'public');
                            $Verifier->picture = $fileName;
                        } else {
                            $image = $request->picture;
                            $image = str_replace('data:image/png;base64,', '', $image);
                            $image = str_replace(' ', '+', $image);
                            $fName = time() . '_' . $request->pwdpinfos_id . '.png';
                            $Verifier->picture = $fName;
                            file_put_contents(public_path('assets/hc/verifier/pwdimage/' . $fName), base64_decode($image));
                        }
                    } else {
                        $Verifier->picture = 'notApplicable.png';
                    }

                    $Verifier->verification_status = $request['verification_status'];
                    $Verifier->verified_date = $request['verified_date'];
                    $Verifier->status_remarks = $request['status_remarks'];
                    $Verifier->employment_status = $request['employment_status'];
                    if ($request['employment_status'] == 'NotEmployed') {
                        $Verifier->designation = 'NA';
                    } else {
                        $Verifier->designation = $request['designation'];
                    }
                    $Verifier->govt_employe = $request['govt_employe'];
                    $Verifier->longitude = $request['longitude'];
                    $Verifier->latitude = $request['latitude'];
                    $Verifier->beneficiary_info = $request['beneficiary_info'];
                    $Verifier->cnic_issuedate = $request['cnic_issuedate'];
                    $currentTimestamp = date('Y-m-d H:i:s');
                    $Verifier->created_at = $currentTimestamp;
                    $Verifier->updated_at = $currentTimestamp;
                }

                $HCAccounts = null;

                if ($request['beneficiary_info'] == 'self' && ($request['verification_status'] == 'Verified' || $request['verification_status'] == 'In Progress')) {
                    $AccountCount = HcAccounts::where('pwdpinfos_id', $request['pwdpinfos_id'])->count();
                    if ($AccountCount == 0) {
                        $HCAccounts = new HcAccounts();
                        $HCAccounts->pwdpinfos_id = $request['pwdpinfos_id'];
                        $HCAccounts->name = $basicInfo->firstname . ' ' . $basicInfo->lastname;
                        $HCAccounts->father_spouse_name = $basicInfo->father_spouse_name;
                        $HCAccounts->relationship = $basicInfo->relationship;
                        $HCAccounts->gender = $basicInfo->gender;
                        $HCAccounts->cnic = $basicInfo->cnic;
                        $HCAccounts->dob = $basicInfo->dob;
                        $HCAccounts->address = $basicInfo->ppaddress;
                        $HCAccounts->district = $basicInfo->district;
                        $HCAccounts->tehsil = $basicInfo->tehsil;
                        $HCAccounts->phone = $basicInfo->phone;
                        $HCAccounts->cnic_issuedate = $request->cnic_issuedate;
                        $HCAccounts->beneficiary_status = $request->beneficiary_info;
                        $HCAccounts->directorverification = '0';
                        $currentTimestamp = date('Y-m-d H:i:s');
                        $HCAccounts->created_at = $currentTimestamp;
                        $HCAccounts->updated_at = $currentTimestamp;
                        DB::table('pwdpinfos')
                            ->where('id', $request->pwdpinfos_id)
                            ->update(
                                ['cnicIssuanceDate' => $request->cnic_issuedate]
                            );
                    } else {
                        $HCAccounts = HcAccounts::where('pwdpinfos_id', $request['pwdpinfos_id'])->first();;
                        $HCAccounts->pwdpinfos_id = $request['pwdpinfos_id'];

                        $HCAccounts->name = $basicInfo->firstname . ' ' . $basicInfo->lastname;
                        $HCAccounts->father_spouse_name = $basicInfo->father_spouse_name;
                        $HCAccounts->relationship = $basicInfo->relationship;
                        $HCAccounts->gender = $basicInfo->gender;
                        $HCAccounts->cnic = $basicInfo->cnic;
                        $HCAccounts->dob = $basicInfo->dob;
                        $HCAccounts->phone = $basicInfo->phone;
                        $HCAccounts->address = $basicInfo->ppaddress;
                        $HCAccounts->district = $basicInfo->district;
                        $HCAccounts->tehsil = $basicInfo->tehsil;
                        $HCAccounts->cnic_issuedate = $request->cnic_issuedate;
                        $HCAccounts->beneficiary_status = $request->beneficiary_info;
                        $HCAccounts->directorverification = '0';
                        $currentTimestamp = date('Y-m-d H:i:s');
                        $HCAccounts->created_at = $currentTimestamp;
                        $HCAccounts->updated_at = $currentTimestamp;
                        DB::table('pwdpinfos')
                            ->where('id', $request->pwdpinfos_id)
                            ->update(
                                ['cnicIssuanceDate' => $request->cnic_issuedate]
                            );
                    }
                } else if ($request['beneficiary_info'] == 'guardian') {
                    $guardianCount = Guardian::where('pwdpinfos_id', $request['pwdpinfos_id'])->count();
                    if ($guardianCount == 0) {
                        $guardian = new Guardian();
                        $guardian->pwdpinfos_id = $request->pwd_id;
                        $guardian->firstname = $request->firstname;
                        $guardian->lastname = $request->lastname;
                        $guardian->cnic = $request->cnic;
                        $guardian->cnic_issuedate = $request->cnic_issuedateguardian;
                        $guardian->relation = $request->relation;
                        $guardian->phoneno = $request->phoneno;
                        $guardian->dob = $request->dob;
                        $guardian->address = $request->address;
                        $guardian->district = $request->districtg;
                        $guardian->tehsil = $request->tehsilg;
                        $guardian->gender = $request->gender;
                        $guardian->father_spouse_name = $request->father_spouse_name;
                        $currentTimestamp = date('Y-m-d H:i:s');
                        $guardian->created_at = $currentTimestamp;
                        $guardian->updated_at = $currentTimestamp;
                        $guardian->save();
                    } else {
                        $guardian = Guardian::where('pwdpinfos_id', $request['pwdpinfos_id'])->first();
                        $guardian->pwdpinfos_id = $request->pwd_id;
                        $guardian->firstname = $request->firstname;
                        $guardian->lastname = $request->lastname;
                        $guardian->cnic = $request->cnic;
                        $guardian->cnic_issuedate = $request->cnic_issuedateguardian;
                        $guardian->relation = $request->relation;
                        $guardian->phoneno = $request->phoneno;
                        $guardian->dob = $request->dob;
                        $guardian->address = $request->address;
                        $guardian->district = $request->districtg;
                        $guardian->tehsil = $request->tehsilg;
                        $guardian->gender = $request->gender;
                        $guardian->father_spouse_name = $request->father_spouse_name;
                        $currentTimestamp = date('Y-m-d H:i:s');
                        $guardian->created_at = $currentTimestamp;
                        $guardian->updated_at = $currentTimestamp;
                        $guardian->save();
                    }
                    $HCAccounts = null;
                    if ($request->verification_status == 'Verified' || $request['verification_status'] == 'In Progress') {
                        $HcCount = HcAccounts::where('pwdpinfos_id', $request['pwdpinfos_id'])->count();
                        if ($HcCount == 0) {
                            $HCAccounts = new HcAccounts();
                            $HCAccounts->pwdpinfos_id = $request['pwd_id'];
                            $HCAccounts->beneficiary_status = 'guardian';
                            $HCAccounts->directorverification = '0';

                            $HCAccounts->dob = $request->dob;
                            $HCAccounts->name = $request->firstname . ' ' . $request->lastname;
                            $HCAccounts->father_spouse_name = $request->father_spouse_name;
                            $HCAccounts->relationship = $request->relation;
                            $HCAccounts->gender = $request->gender;
                            $HCAccounts->phone = $request->phoneno;
                            $HCAccounts->cnic = $request->cnic;
                            $HCAccounts->address = $request->address;
                            $HCAccounts->district = $request->districtg;
                            $HCAccounts->tehsil = $request->tehsilg;
                            $HCAccounts->cnic_issuedate = $request->cnic_issuedateguardian;
                            $HCAccounts->directorverification = '0';
                            $currentTimestamp = date('Y-m-d H:i:s');
                            $HCAccounts->created_at = $currentTimestamp;
                            $HCAccounts->updated_at = $currentTimestamp;
                        } else {
                            $HCAccounts = HcAccounts::where('pwdpinfos_id', $request['pwdpinfos_id'])->first();
                            $HCAccounts->pwdpinfos_id = $request['pwd_id'];
                            $HCAccounts->beneficiary_status = 'guardian';
                            $HCAccounts->directorverification = '0';

                            $HCAccounts->dob = $request->dob;
                            $HCAccounts->phone = $request->phoneno;
                            $HCAccounts->name = $request->firstname . ' ' . $request->lastname;
                            $HCAccounts->father_spouse_name = $request->father_spouse_name;
                            $HCAccounts->relationship = $request->relation;
                            $HCAccounts->gender = $request->gender;
                            $HCAccounts->cnic = $request->cnic;
                            $HCAccounts->address = $request->address;
                            $HCAccounts->district = $request->districtg;
                            $HCAccounts->tehsil = $request->tehsilg;
                            $HCAccounts->cnic_issuedate = $request->cnic_issuedateguardian;
                            $HCAccounts->directorverification = '0';
                            $currentTimestamp = date('Y-m-d H:i:s');
                            $HCAccounts->created_at = $currentTimestamp;
                            $HCAccounts->updated_at = $currentTimestamp;
                        }
                    }
                }
                $Verifier->save();
                if ($request->verification_status != 'Not Found' && $request->verification_status != 'Died') {
                    $biometric->save();
                }
                if ($request->verification_status == 'Verified' || $request->verification_status == 'In Progress') {
                    $HCAccounts->save();
                }

                DB::commit();
                return response()->json(
                    [
                        'success' => 'Verification Succeed!',
                        'status' => 200
                    ],
                    200
                );
            }
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error inserting data: ' . $e->getMessage());
            return response()->json(
                [
                    'success' => 'There was an error processing your request. Please try again.' . $e->getMessage(),
                    'status' => 402
                ],
                402
            );
        }
    }

    public function editVerifier(Request $request)
    {
        if ($request->isMethod('post')) {
            $verifierData = $request->input();
            // hc_verifier rules
            $rules = [
                'pwdpinfos_id' => 'required',
                'himmat_id' => 'required',
                'district' => 'required',
                'tehsil' => 'required',
                'board' => 'required',
                'picture' => '',
                'verification_status' => 'required',
                'verified_date' => 'required',
                'status_remarks' => 'required',
                'employment_status' => 'required',
                'designation' => '',
                'govt_employe' => 'required',
                'longitude' => 'required',
                'latitude' => 'required',
                'beneficiary_info' => 'required',
                'cnic_issuedate' => 'required',
                'verifier_id' => 'required'
            ];

            $validator = Validator::make($verifierData, $rules);
            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }
            $basicInfo = DB::select("select * from pwdpinfos where id = '$request->pwdpinfos_id'")[0];
            $validatorAccounts = Validator::make((array) $basicInfo, [
                'firstname' => ['required', 'string', 'max:255', 'regex:/^[A-Za-z ]+$/'],
                'lastname' => ['nullable', 'string', 'max:255', 'regex:/^[A-Za-z ]+$/'],
                'father_spouse_name' => ['required', 'string', 'max:255', 'regex:/^[A-Za-z ]+$/'],
                'relationship' => 'required|string|in:Spouse_Name,Father_Name',
                'gender' => 'required|string|in:Male,Female,Transgender',
                'cnic' => 'required|string|regex:/^\d{13}$/',
                'dob' => ['required', 'date', 'before:today', 'regex:/^(19|20)\d{2}-\d{2}-\d{2}$/'],
                'ppaddress' => ['required', 'string', 'max:500', 'regex:/^[a-zA-Z0-9\/,\-.\s]+$/'],
                'district' => 'required',
                'tehsil' => 'required',
                'phone' => 'required|string|regex:/^\d{11}$/',
            ]);
            if ($validatorAccounts->fails() && $request->verification_status == 'Verified') {
                return response()->json(
                    [
                        'success' => collect($validatorAccounts->errors()->toArray())
                            ->flatten()
                            ->map(function ($msg) {
                                $msg = str_replace('The', 'PWD', $msg);
                                if (strpos($msg, 'ppaddress') !== false) {
                                    $msg = str_replace('ppaddress', 'Address', $msg);
                                }
                                if (strpos($msg, 'dob') !== false) {
                                    $msg = str_replace('dob', 'Date of Birth', $msg);
                                }

                                return $msg;
                            })
                            ->implode(' ') . ' Please Update PWD Info and select In Progress Verification Status.',
                        'status' => 200
                    ],
                    200
                );
            }
            $GetApprovalStatus = DB::select('SELECT verified FROM himmatcards WHERE pwdpinfos_id = ?', [$request->pwdpinfos_id]);

            if (!empty($GetApprovalStatus) && $GetApprovalStatus[0]->verified === 'approved') {
                return response()->json([
                    'success' => 'PWD verification application has already been approved by DD, you cannot edit verification form!',
                    'status' => 200
                ], 200);
            } else {
                $bioCount = Biometric::where('pwdpinfos_id', $request['pwdpinfos_id'])->count();
                if ($bioCount == 0) {
                    if ($request->verification_status != 'Not Found' && $request->verification_status != 'Died') {
                        $newBio = new Biometric();
                        $newBio->pwdpinfos_id = $request->pwdpinfos_id;
                        if ($request->biometric_from == 'mobilesensor') {
                            $newBio->signature = $request->signature;
                            $newBio->publickey = $request->publickey;
                            $newBio->payload = $request->payload;
                        } else {
                            $newBio->signature = null;
                            $newBio->publickey = null;
                            $newBio->payload = null;
                        }

                        $newBio->biometric_belongs = $request->biometric_belongs;
                        if ($request->biometric_belongs == 'guardian') {
                            $newBio->remarks = $request->remarks;
                            $newBio->relation = $request->relation;
                        } else {
                            $newBio->remarks = null;
                            $newBio->relation = null;
                        }

                        $newBio->biometric_from = $request->biometric_from;
                        if ($request->biometric_from == 'device') {
                            $newBio->device_image = $this->handleImageUploadDevice($request);
                        } else {
                            $newBio->device_image = null;
                        }
                        $newBio->image = $this->handleImageUpload($request);

                        $newBio->save();
                    }
                } else {
                    $BiometricsData = Biometric::where('pwdpinfos_id', $request['pwdpinfos_id'])->first();
                    $BiometricsData->pwdpinfos_id = $request->pwdpinfos_id;
                    if ($request->biometric_from == 'mobilesensor') {
                        $BiometricsData->signature = $request->signature;
                        $BiometricsData->publickey = $request->publickey;
                        $BiometricsData->payload = $request->payload;
                    } else {
                        $BiometricsData->signature = null;
                        $BiometricsData->publickey = null;
                        $BiometricsData->payload = null;
                    }

                    $BiometricsData->biometric_belongs = $request->biometric_belongs;
                    if ($request->biometric_belongs == 'guardian') {
                        $BiometricsData->remarks = $request->remarks;
                        $BiometricsData->relation = $request->relation;
                    } else {
                        $BiometricsData->remarks = null;
                        $BiometricsData->relation = null;
                    }

                    $BiometricsData->biometric_from = $request->biometric_from;
                    if ($request->biometric_from == 'device') {
                        $BiometricsData->device_image = $this->handleImageUploadDeviceEdit($request);
                    } else {
                        $BiometricsData->device_image = null;
                    }
                    $BiometricsData->image = $this->handleImageEdit($request);
                    $BiometricsData->save();
                }

                $HCAccounts = null;
                $VerifierCount = HimmatVerifications::where('pwdpinfos_id', $request['pwdpinfos_id'])->count();

                if ($VerifierCount == 0) {
                    $Verifier = new HimmatVerifications();
                    $Verifier->pwdpinfos_id = $request['pwdpinfos_id'];
                    $Verifier->verifier_id = $request['verifier_id'];
                    $Verifier->himmat_id = $request['himmat_id'];
                    $Verifier->district = $request['district'];
                    $Verifier->tehsil = $request['tehsil'];
                    $Verifier->board = $request['board'];
                    $Verifier->assistive_device = $request['assistive_device'];
                    $fileName = '';
                    if ($request->verification_status != 'Not Found' && $request->verification_status != 'Died') {
                        if ($request->status_pwdimg == '0') {
                            $Verifier->picture = $request->picture;
                        } else {
                            $image = $request->picture;
                            $image = str_replace('data:image/png;base64,', '', $image);
                            $image = str_replace(' ', '+', $image);
                            $fName = time() . '_' . $request->pwdpinfos_id . '.png';
                            $Verifier->picture = $fName;
                            file_put_contents(public_path('assets/hc/verifier/pwdimage/' . $fName), base64_decode($image));
                        }
                    } else {
                        $Verifier->picture = 'notApplicable.png';
                    }

                    $Verifier->verification_status = $request['verification_status'];
                    $Verifier->verified_date = $request['verified_date'];
                    $Verifier->status_remarks = $request['status_remarks'];
                    $Verifier->employment_status = $request['employment_status'];
                    if ($request['employment_status'] == 'NotEmployed') {
                        $Verifier->designation = 'NA';
                    } else {
                        $Verifier->designation = $request['designation'];
                    }
                    $Verifier->govt_employe = $request['govt_employe'];
                    $Verifier->longitude = $request['longitude'];
                    $Verifier->latitude = $request['latitude'];
                    $Verifier->beneficiary_info = $request['beneficiary_info'];
                    $Verifier->cnic_issuedate = $request['cnic_issuedate'];
                    $currentTimestamp = date('Y-m-d H:i:s');
                    $Verifier->created_at = $currentTimestamp;
                    $Verifier->updated_at = $currentTimestamp;
                    $Verifier->save();
                    // code...
                } else {
                    $Verifier = HimmatVerifications::where('pwdpinfos_id', $request['pwdpinfos_id'])->first();

                    $Verifier->pwdpinfos_id = $request['pwdpinfos_id'];
                    $Verifier->verifier_id = $request['verifier_id'];
                    $Verifier->himmat_id = $request['himmat_id'];
                    $Verifier->district = $request['district'];
                    $Verifier->tehsil = $request['tehsil'];
                    $Verifier->board = $request['board'];
                    $Verifier->assistive_device = $request['assistive_device'];
                    $fileName = '';
                    if ($request->verification_status != 'Not Found' && $request->verification_status != 'Died') {
                        if ($request->status_pwdimg == '0') {
                            $Verifier->picture = $request->picture;
                        } else {
                            $image = $request->picture;
                            $image = str_replace('data:image/png;base64,', '', $image);
                            $image = str_replace(' ', '+', $image);
                            $fName = time() . '_' . $request->pwdpinfos_id . '.png';
                            $Verifier->picture = $fName;
                            file_put_contents(public_path('assets/hc/verifier/pwdimage/' . $fName), base64_decode($image));
                        }
                    } else {
                        $Verifier->picture = 'notApplicable.png';
                    }

                    $Verifier->verification_status = $request['verification_status'];
                    $Verifier->verified_date = $request['verified_date'];
                    $Verifier->status_remarks = $request['status_remarks'];
                    $Verifier->employment_status = $request['employment_status'];
                    if ($request['employment_status'] == 'NotEmployed') {
                        $Verifier->designation = 'NA';
                    } else {
                        $Verifier->designation = $request['designation'];
                    }
                    $Verifier->govt_employe = $request['govt_employe'];
                    $Verifier->longitude = $request['longitude'];
                    $Verifier->latitude = $request['latitude'];
                    $Verifier->beneficiary_info = $request['beneficiary_info'];
                    $Verifier->cnic_issuedate = $request['cnic_issuedate'];
                    $currentTimestamp = date('Y-m-d H:i:s');
                    $Verifier->created_at = $currentTimestamp;
                    $Verifier->updated_at = $currentTimestamp;
                    $Verifier->save();
                }

                if ($request['beneficiary_info'] == 'self' && ($request['verification_status'] == 'Verified' || $request['verification_status'] == 'In Progress')) {
                    $AccountCount = HcAccounts::where('pwdpinfos_id', $request['pwdpinfos_id'])->count();
                    if ($AccountCount == 0) {
                        $HCAccounts = new HcAccounts();
                        $HCAccounts->pwdpinfos_id = $request['pwdpinfos_id'];
                        $HCAccounts->name = $basicInfo->firstname . ' ' . $basicInfo->lastname;
                        $HCAccounts->father_spouse_name = $basicInfo->father_spouse_name;
                        $HCAccounts->relationship = $basicInfo->relationship;
                        $HCAccounts->gender = $basicInfo->gender;
                        $HCAccounts->cnic = $basicInfo->cnic;
                        $HCAccounts->dob = $basicInfo->dob;
                        $HCAccounts->phone = $basicInfo->phone;
                        $HCAccounts->address = $basicInfo->ppaddress;
                        $HCAccounts->district = $basicInfo->district;
                        $HCAccounts->tehsil = $basicInfo->tehsil;
                        $HCAccounts->cnic_issuedate = $request->cnic_issuedate;
                        $HCAccounts->beneficiary_status = $request->beneficiary_info;
                        $HCAccounts->directorverification = '0';
                        $currentTimestamp = date('Y-m-d H:i:s');
                        $HCAccounts->created_at = $currentTimestamp;
                        $HCAccounts->updated_at = $currentTimestamp;
                        $HCAccounts->save();
                        DB::table('pwdpinfos')
                            ->where('id', $request->pwdpinfos_id)
                            ->update(
                                ['cnicIssuanceDate' => $request->cnic_issuedate]
                            );
                    } else {
                        $HCAccounts = HcAccounts::where('pwdpinfos_id', $request['pwdpinfos_id'])->first();;
                        $HCAccounts->pwdpinfos_id = $request['pwdpinfos_id'];
                        $HCAccounts->name = $basicInfo->firstname . ' ' . $basicInfo->lastname;
                        $HCAccounts->father_spouse_name = $basicInfo->father_spouse_name;
                        $HCAccounts->relationship = $basicInfo->relationship;
                        $HCAccounts->gender = $basicInfo->gender;
                        $HCAccounts->cnic = $basicInfo->cnic;
                        $HCAccounts->phone = $basicInfo->phone;
                        $HCAccounts->dob = $basicInfo->dob;
                        $HCAccounts->address = $basicInfo->ppaddress;
                        $HCAccounts->district = $basicInfo->district;
                        $HCAccounts->tehsil = $basicInfo->tehsil;
                        $HCAccounts->cnic_issuedate = $request->cnic_issuedate;
                        $HCAccounts->beneficiary_status = $request->beneficiary_info;
                        $HCAccounts->directorverification = '0';
                        $currentTimestamp = date('Y-m-d H:i:s');
                        $HCAccounts->created_at = $currentTimestamp;
                        $HCAccounts->updated_at = $currentTimestamp;
                        $HCAccounts->save();
                        DB::table('pwdpinfos')
                            ->where('id', $request->pwdpinfos_id)
                            ->update(
                                ['cnicIssuanceDate' => $request->cnic_issuedate]
                            );
                    }
                } else if ($request['beneficiary_info'] == 'guardian') {
                    $guardianCount = Guardian::where('pwdpinfos_id', $request['pwdpinfos_id'])->count();

                    if ($guardianCount == 0) {
                        $guardian = new Guardian();
                        $guardian->pwdpinfos_id = $request->pwd_id;
                        $guardian->firstname = $request->firstname;
                        $guardian->lastname = $request->lastname;
                        $guardian->cnic = $request->cnic;
                        $guardian->cnic_issuedate = $request->cnic_issuedateguardian;
                        $guardian->relation = $request->relation;
                        $guardian->phoneno = $request->phoneno;
                        $guardian->dob = $request->dob;
                        $guardian->address = $request->address;
                        $guardian->district = $request->districtg;
                        $guardian->tehsil = $request->tehsilg;
                        $guardian->gender = $request->gender;
                        $guardian->father_spouse_name = $request->father_spouse_name;
                        $currentTimestamp = date('Y-m-d H:i:s');
                        $guardian->created_at = $currentTimestamp;
                        $guardian->updated_at = $currentTimestamp;
                        $guardian->save();
                    } else {
                        $guardian = Guardian::where('pwdpinfos_id', $request['pwdpinfos_id'])->first();
                        $guardian->pwdpinfos_id = $request->pwd_id;
                        $guardian->firstname = $request->firstname;
                        $guardian->lastname = $request->lastname;
                        $guardian->cnic = $request->cnic;
                        $guardian->cnic_issuedate = $request->cnic_issuedateguardian;
                        $guardian->relation = $request->relation;
                        $guardian->phoneno = $request->phoneno;
                        $guardian->dob = $request->dob;
                        $guardian->address = $request->address;
                        $guardian->district = $request->districtg;
                        $guardian->tehsil = $request->tehsilg;
                        $guardian->gender = $request->gender;
                        $guardian->father_spouse_name = $request->father_spouse_name;
                        $currentTimestamp = date('Y-m-d H:i:s');
                        $guardian->created_at = $currentTimestamp;
                        $guardian->updated_at = $currentTimestamp;
                        $guardian->save();
                    }

                    $HCAccounts = null;
                    if ($request->verification_status == 'Verified' || $request['verification_status'] == 'In Progress') {
                        $HcCount = HcAccounts::where('pwdpinfos_id', $request['pwdpinfos_id'])->count();
                        if ($HcCount == 0) {
                            $HCAccounts = new HcAccounts();
                            $HCAccounts->pwdpinfos_id = $request['pwd_id'];
                            $HCAccounts->beneficiary_status = 'guardian';
                            $HCAccounts->directorverification = '0';
                            $HCAccounts->cnic_issuedate = $request->cnic_issuedateguardian;
                            $HCAccounts->dob = $request->dob;
                            $HCAccounts->name = $request->firstname . ' ' . $request->lastname;
                            $HCAccounts->father_spouse_name = $request->father_spouse_name;
                            $HCAccounts->relationship = $request->relation;
                            $HCAccounts->gender = $request->gender;
                            $HCAccounts->phone = $request->phoneno;
                            $HCAccounts->cnic = $request->cnic;
                            $HCAccounts->address = $request->address;
                            $HCAccounts->district = $request->districtg;
                            $HCAccounts->tehsil = $request->tehsilg;

                            $HCAccounts->directorverification = '0';
                            $currentTimestamp = date('Y-m-d H:i:s');
                            $HCAccounts->created_at = $currentTimestamp;
                            $HCAccounts->updated_at = $currentTimestamp;
                            $HCAccounts->save();
                        } else {
                            $HCAccounts = HcAccounts::where('pwdpinfos_id', $request['pwdpinfos_id'])->first();
                            $HCAccounts->pwdpinfos_id = $request['pwd_id'];
                            $HCAccounts->beneficiary_status = 'guardian';
                            $HCAccounts->phone = $request->phoneno;
                            $HCAccounts->directorverification = '0';
                            $HCAccounts->cnic_issuedate = $request->cnic_issuedateguardian;
                            $HCAccounts->dob = $request->dob;
                            $HCAccounts->name = $request->firstname . ' ' . $request->lastname;
                            $HCAccounts->father_spouse_name = $request->father_spouse_name;
                            $HCAccounts->relationship = $request->relation;
                            $HCAccounts->gender = $request->gender;
                            $HCAccounts->cnic = $request->cnic;
                            $HCAccounts->address = $request->address;
                            $HCAccounts->district = $request->districtg;
                            $HCAccounts->tehsil = $request->tehsilg;

                            $HCAccounts->directorverification = '0';
                            $currentTimestamp = date('Y-m-d H:i:s');
                            $HCAccounts->created_at = $currentTimestamp;
                            $HCAccounts->updated_at = $currentTimestamp;
                            $HCAccounts->save();
                        }
                    }
                }

                $pwdpinfos_id = $request['pwdpinfos_id'];
                $verification_status = $request['verification_status'];
                $beneficiary_info = $request['beneficiary_info'];
                $deleteConditions = in_array($verification_status, ['Not Found', 'Died']);

                if (!in_array($verification_status, ['In Progress', 'Verified']) || $deleteConditions) {
                    $HCEntry = HcAccounts::where('pwdpinfos_id', $pwdpinfos_id)->first();
                    if ($HCEntry) {
                        $HCEntry->delete();
                    }
                }

                if ($beneficiary_info == 'self' || $deleteConditions) {
                    $guardianEntry = Guardian::where('pwdpinfos_id', $pwdpinfos_id)->first();
                    if ($guardianEntry) {
                        $guardianEntry->delete();
                    }
                }

                if ($deleteConditions) {
                    $BioEntry = Biometric::where('pwdpinfos_id', $pwdpinfos_id)->first();
                    if ($BioEntry) {
                        $BioEntry->delete();
                    }
                }

                return response()->json(
                    [
                        'success' => 'Verification Form Successfully Updated...!',
                        'status' => 200
                    ],
                    200
                );
            }
        }
    }

    public function assignedApplicants(Request $request, $district = 1, $uid)
    {
        $assigned = DB::select("
        SELECT pwdpinfos.id as pwdpinfos_id,
        pwdpinfos.user_id as user_id,
        pwdpinfos.image,
        pwdpinfos.firstname,
        pwdpinfos.lastname,
        pwdpinfos.regdate,
        pwdpinfos.relationship,
        pwdpinfos.father_spouse_name,
        pwdpinfos.gender,
        pwdpinfos.agegroup,
        pwdpinfos.dob,
        docforms.causeofd,
        pwdpinfos.ppaddress,
        pwdpinfos.paddress,
        pwdpinfos.district as district_id,
        pwdpinfos.district as district_name,
        pwdpinfos.tehsil as tehsil_id,
        pwdpinfos.tehsil as tehsil_name,
        pwdpinfos.phone, pwdpinfos.cnic,
        himmatcards.board as aboard_id,
        himmatcards.board as aboard_name,
        assessmentreports.fittowork,
        docforms.typeofd as type_id,
        docforms.typeofd,
        himmatcards.id as himmat_id,
        pwdpfiles.imagecnicf,
        pwdpfiles.imagecnicb,
        pwdpfiles.certifile
        FROM `pwdpinfos`
        left join assessmentreports on assessmentreports.pwdpinfos_id = pwdpinfos.id
        left join pwdpfiles on pwdpfiles.pwdpinfos_id = pwdpinfos.id
        left join docforms on docforms.pwdpinfos_id = pwdpinfos.id
        inner join himmatcards ON himmatcards.pwdpinfos_id = pwdpinfos.id
        where himmatcards.assigned_to = '$uid'
        and himmatcards.verified is null
        and himmatcards.soft_del is null
        and (himmatcards.sed is null OR himmatcards.sed = '1')
        and (himmatcards.pwdpinfos_id not in (select hc_verifier.pwdpinfos_id from hc_verifier
        ))
       ;");

        $district = DB::select('SELECT bdistricts.id, bdistricts.name FROM bdistricts');
        $board = DB::select('SELECT mboards.id, mboards.name FROM mboards');

        $tehsils = BTehsil::select('id', 'name')->get();
        $typeofd = Type::select('id', 'name')->get();
        $causeofd = Cause::select('id', 'name')->get();

        foreach ($assigned as $info) {
            foreach ($typeofd as $type) {
                if ($info->typeofd == $type->id) {
                    $info->typeofd = $type->name;
                }
            }
            foreach ($causeofd as $cause) {
                if ($info->causeofd == $cause->id) {
                    $info->causeofd = $cause->name;
                }
            }
            foreach ($district as $dis) {
                if ($info->district_id == $dis->id) {
                    $info->district_name = $dis->name;
                }
            }

            foreach ($tehsils as $teh) {
                if ($info->tehsil_id == $teh->id) {
                    $info->tehsil_name = $teh->name;
                }
            }

            foreach ($board as $b) {
                if ($info->aboard_id == $b->id) {
                    $info->aboard_name = $b->name;
                }
            }

            foreach ($assigned as $info) {
                if ($info->fittowork == null) {
                    $info->fittowork = 'Not Defined';
                }
                if ($info->lastname == null) {
                    $info->lastname = '';
                }
            }
        }

        return response()->json(
            [
                'success' => 'Assigned Applicants',
                'assigned' => $assigned,
                'status' => 200
            ],
            200
        );
    }

    public function saveHCDraft(Request $request)
    {
        $attr = ['pwdpinfos_id', $request->pwdpinfos_id];
        $data = $request->all();
        HcDraftinfos::updateOrCreate($attr, $data);
    }

    public function verifiedApplicantsByDD(Request $request, $uid)
    {
        $verified = DB::select("SELECT
                            pwdpinfos.cnic,
                            pwdpinfos.id,
                            pwdpinfos.image,
                            pwdpinfos.firstname,
                            pwdpinfos.lastname,
                            pwdpinfos.user_id,
                            pwdpinfos.relationship,
                            pwdpinfos.father_spouse_name,
                            pwdpinfos.agegroup,
                            pwdpinfos.phone,
                            pwdpinfos.ppaddress,
                            pwdpinfos.paddress,
                            pwdpinfos.dob,
                            docforms.typeofd,
                            docforms.typeofd as type_id,
                            docforms.causeofd,
                            pwdpinfos.gender,
                            pwdpinfos.regdate,
                            pwdpinfos.district as district_id,
                            pwdpinfos.district as district_name,
                            pwdpinfos.tehsil as tehsil_id,
                            pwdpinfos.tehsil as tehsil_name,
                            hc_verifier.verification_status,
                            himmatcards.board as aboard_id,
                            himmatcards.board as aboard_name,
                            himmatcards.id as himmat_id,
                            assessmentreports.fittowork,
                            pwdpfiles.imagecnicf,
                            pwdpfiles.imagecnicb,
                            pwdpfiles.certifile,
                            hc_verifier.verified_date AS hc_verifier_created_at
                        FROM (
                            SELECT
                                cnic,
                                MAX(hc_verifier.created_at) AS latest_created_at
                            FROM pwdpinfos
                            INNER JOIN himmatcards ON pwdpinfos.id = himmatcards.pwdpinfos_id
                            LEFT JOIN hc_verifier ON pwdpinfos.id = hc_verifier.pwdpinfos_id
                            WHERE himmatcards.assigned_to = '$uid'
                            GROUP BY cnic
                        ) AS latest_verification
                        INNER JOIN pwdpinfos ON latest_verification.cnic = pwdpinfos.cnic
                        INNER JOIN himmatcards ON pwdpinfos.id = himmatcards.pwdpinfos_id
                        LEFT JOIN hc_verifier ON pwdpinfos.id = hc_verifier.pwdpinfos_id AND latest_verification.latest_created_at = hc_verifier.created_at
                        LEFT JOIN assessmentreports ON pwdpinfos.id = assessmentreports.pwdpinfos_id
                        LEFT JOIN docforms ON pwdpinfos.id = docforms.pwdpinfos_id
                        LEFT JOIN pwdpfiles ON pwdpinfos.id = pwdpfiles.pwdpinfos_id
                        WHERE himmatcards.assigned_to = '$uid'
                        AND hc_verifier.verification_status IS NOT NULL
                        AND himmatcards.verified IS NULL
                        AND (himmatcards.sed is null OR himmatcards.sed = '1')
                        ORDER BY STR_TO_DATE(hc_verifier_created_at, '%Y-%m-%d %H:%i:%s') DESC;
                            ");
        if (count($verified) == 0) {
            return response()->json(['verified' => [], 'status' => 200], 200);
        }
        $district = DB::select('SELECT bdistricts.id, bdistricts.name FROM bdistricts');
        $board = DB::select('SELECT mboards.id, mboards.name FROM mboards');

        $tehsils = BTehsil::select('id', 'name')->get();
        $typeofd = Type::select('id', 'name')->get();
        $causeofd = Cause::select('id', 'name')->get();

        foreach ($verified as $info) {
            foreach ($typeofd as $type) {
                if ($info->typeofd == $type->id) {
                    $info->typeofd = $type->name;
                }
            }
            foreach ($causeofd as $cause) {
                if ($info->causeofd == $cause->id) {
                    $info->causeofd = $cause->name;
                }
            }
            foreach ($district as $dis) {
                if ($info->district_id == $dis->id) {
                    $info->district_name = $dis->name;
                }
            }

            foreach ($tehsils as $teh) {
                if ($info->tehsil_id == $teh->id) {
                    $info->tehsil_name = $teh->name;
                }
            }

            foreach ($board as $b) {
                if ($info->aboard_id == $b->id) {
                    $info->aboard_name = $b->name;
                }
            }

            foreach ($verified as $info) {
                if ($info->fittowork == null) {
                    $info->fittowork = 'Not Defined';
                }
                if ($info->lastname == null) {
                    $info->lastname = '';
                }
            }
        }
        return response()->json(
            [
                'verified' => $verified,
                'status' => 200
            ],
            200
        );
    }

    public function approvedApplicantsByDD(Request $request, $uid)
    {
        $approved = DB::select("SELECT
                            pwdpinfos.cnic,
                            pwdpinfos.id,
                            pwdpinfos.image,
                            pwdpinfos.firstname,
                            pwdpinfos.lastname,
                            pwdpinfos.user_id,
                            pwdpinfos.relationship,
                            pwdpinfos.father_spouse_name,
                            pwdpinfos.agegroup,
                            pwdpinfos.phone,
                            pwdpinfos.ppaddress,
                            pwdpinfos.paddress,
                            pwdpinfos.dob,
                            docforms.typeofd,
                            docforms.typeofd as type_id,
                            docforms.causeofd,
                            pwdpinfos.gender,
                            pwdpinfos.regdate,
                            pwdpinfos.district as district_id,
                            pwdpinfos.district as district_name,
                            pwdpinfos.tehsil as tehsil_id,
                            pwdpinfos.tehsil as tehsil_name,
                            hc_verifier.verification_status,
                            himmatcards.board as aboard_id,
                            himmatcards.board as aboard_name,
                            himmatcards.id as himmat_id,
                            himmatcards.verified as verified,
                            himmatcards.verified_date as verified_date,
                            assessmentreports.fittowork,
                            pwdpfiles.imagecnicf,
                            pwdpfiles.imagecnicb,
                            pwdpfiles.certifile,
                            himmatcards.updated_at AS hc_verifier_created_at
                        FROM (
                            SELECT
                                cnic,
                                MAX(hc_verifier.created_at) AS latest_created_at
                            FROM pwdpinfos
                            INNER JOIN himmatcards ON pwdpinfos.id = himmatcards.pwdpinfos_id
                            LEFT JOIN hc_verifier ON pwdpinfos.id = hc_verifier.pwdpinfos_id
                            WHERE himmatcards.assigned_to = '$uid'
                            GROUP BY cnic
                        ) AS latest_verification
                        INNER JOIN pwdpinfos ON latest_verification.cnic = pwdpinfos.cnic
                        INNER JOIN himmatcards ON pwdpinfos.id = himmatcards.pwdpinfos_id
                        LEFT JOIN hc_verifier ON pwdpinfos.id = hc_verifier.pwdpinfos_id AND latest_verification.latest_created_at = hc_verifier.created_at
                        LEFT JOIN assessmentreports ON pwdpinfos.id = assessmentreports.pwdpinfos_id
                        LEFT JOIN docforms ON pwdpinfos.id = docforms.pwdpinfos_id
                        LEFT JOIN pwdpfiles ON pwdpinfos.id = pwdpfiles.pwdpinfos_id
                        WHERE himmatcards.assigned_to = '$uid'
                        AND hc_verifier.verification_status IS NOT NULL
                        AND himmatcards.verified IS NOT NULL
                        ORDER BY STR_TO_DATE(hc_verifier_created_at, '%Y-%m-%d %H:%i:%s') DESC;

                            ");
        if (count($approved) == 0) {
            return response()->json(['approved' => [], 'status' => 200], 200);
        }
        $district = DB::select('SELECT bdistricts.id, bdistricts.name FROM bdistricts');
        $board = DB::select('SELECT mboards.id, mboards.name FROM mboards');

        $tehsils = BTehsil::select('id', 'name')->get();
        $typeofd = Type::select('id', 'name')->get();
        $causeofd = Cause::select('id', 'name')->get();

        foreach ($approved as $info) {
            foreach ($typeofd as $type) {
                if ($info->typeofd == $type->id) {
                    $info->typeofd = $type->name;
                }
            }
            foreach ($causeofd as $cause) {
                if ($info->causeofd == $cause->id) {
                    $info->causeofd = $cause->name;
                }
            }
            foreach ($district as $dis) {
                if ($info->district_id == $dis->id) {
                    $info->district_name = $dis->name;
                }
            }

            foreach ($tehsils as $teh) {
                if ($info->tehsil_id == $teh->id) {
                    $info->tehsil_name = $teh->name;
                }
            }

            foreach ($board as $b) {
                if ($info->aboard_id == $b->id) {
                    $info->aboard_name = $b->name;
                }
            }

            foreach ($approved as $info) {
                if ($info->fittowork == null) {
                    $info->fittowork = 'Not Defined';
                }
                if ($info->lastname == null) {
                    $info->lastname = '';
                }
            }
        }
        return response()->json(
            [
                'approved' => $approved,
                'status' => 200
            ],
            200
        );
    }

    public function updateTehsil(Request $request)
    {
        $update = DB::update('UPDATE pwdpinfos SET tehsil = ? WHERE id = ?', [$request->tid, $request->pwdpinfosid]);
    }

    public function updateDistrict(Request $request)
    {
        $update = DB::update('UPDATE pwdpinfos SET district = ? WHERE id = ?', [$request->district_id, $request->pwdpinfosid]);
    }

    public function verificationInfo(Request $request, $id)
    {
        $hc_verifier = NULL;
        $hc_accounts = NULL;
        $guardians = NULL;
        $updatedGuardians = NULL;
        $biometrics = NULL;
        $hc_verficationCount = DB::table('hc_verifier')->where('pwdpinfos_id', $id)->count();
        if ($hc_verficationCount == 1) {
            $hc_verifier = DB::table('hc_verifier')->where('pwdpinfos_id', $id)->get();
            $hc_accounts = DB::table('hc_accounts')->where('pwdpinfos_id', $id)->get();
            $guardians = DB::table('guardians')->where('pwdpinfos_id', $id)->get();
            $updatedGuardians = DB::table('hc_guardian_updates')->where('pwdpinfos_id', $id)->get();
            $biometrics = DB::table('biometrics')->where('pwdpinfos_id', $id)->get();
            return response()->json(
                [
                    'Message' => 'Data fetch against your pwdpinfos_id',
                    'hc_verifier' => $hc_verifier,
                    'hc_accounts' => $hc_accounts,
                    'guardians' => $guardians,
                    'biometrics' => $biometrics,
                    'updatedGuardians' => $updatedGuardians,
                    'status' => 200
                ],
                200
            );
        } else {
            return response()->json(
                [
                    'Message' => 'No data exist against your pwdpinfos_id',
                    'hc_verifier' => $hc_verifier,
                    'hc_accounts' => $hc_accounts,
                    'guardians' => $guardians,
                    'biometrics' => $biometrics,
                    'status' => 404
                ],
                200
            );
        }
    }

    public function prothesisbytypeofd(Request $request, $id)
    {
        $prothesisByType = HcProthesis::where('type_id', $id)->get();
        return response()->json(
            [
                'assistivedevices' => $prothesisByType,
                'status' => 200
            ],
            200
        );
    }

    public function beneficiariesMissingData(Request $request, $id)
    {
        $beneficiaries = DB::select("SELECT
                        DISTINCT hc.pwdpinfos_id,
                        p.cnic,
                        p.firstname,
                        p.lastname,
                        p.phone,
                        p.image,

                        p.relationship,
                        p.father_spouse_name,
                        p.agegroup,
                        p.phone,
                        p.ppaddress,
                        p.paddress,
                        p.dob,
                        p.gender,
                        p.regdate,
                        p.district as district_id,
                        p.district as district_name,
                        p.tehsil as tehsil_id,
                        p.tehsil as tehsil_name,
                        hv.verification_status,
                        hv.verified_date,
                        hc.board as aboard_id,
                        hc.board as aboard_name,
                        df.typeofd,
                        df.typeofd as type_id,
                        df.causeofd,
                        ar.fittowork
                    FROM
                        himmatcards hc
                    INNER JOIN
                        pwdpinfos p ON p.id = hc.pwdpinfos_id
                    LEFT JOIN
                        hc_verifier hv ON hv.pwdpinfos_id = hc.pwdpinfos_id
                    LEFT JOIN
                        hc_accounts ha ON ha.pwdpinfos_id = hc.pwdpinfos_id
                    LEFT JOIN
                        guardians g ON g.pwdpinfos_id = hc.pwdpinfos_id
                    LEFT JOIN
                        biometrics b ON b.pwdpinfos_id = hc.pwdpinfos_id
                    LEFT JOIN
                        docforms df ON p.id = df.pwdpinfos_id
                    LEFT JOIN
                        assessmentreports ar ON p.id = ar.pwdpinfos_id
                  WHERE
                    (hv.verification_status LIKE 'V%' OR hv.verification_status LIKE 'I%')
                    AND (
                        ha.pwdpinfos_id IS NULL
                        OR b.pwdpinfos_id IS NULL
                        OR (
                            hv.beneficiary_info = 'guardian'
                            AND g.pwdpinfos_id IS NULL
                        )
                    )
                    AND hv.verifier_id = '$id'
                ORDER BY
                    hv.created_at DESC;



        ");
        $district = DB::select('SELECT bdistricts.id, bdistricts.name FROM bdistricts');
        $board = DB::select('SELECT mboards.id, mboards.name FROM mboards');
        $tehsils = BTehsil::select('id', 'name')->get();
        $typeofd = Type::select('id', 'name')->get();
        $causeofd = Cause::select('id', 'name')->get();

        foreach ($beneficiaries as $info) {
            foreach ($typeofd as $type) {
                if ($info->typeofd == $type->id) {
                    $info->typeofd = $type->name;
                }
            }
            foreach ($causeofd as $cause) {
                if ($info->causeofd == $cause->id) {
                    $info->causeofd = $cause->name;
                }
            }
            foreach ($district as $dis) {
                if ($info->district_id == $dis->id) {
                    $info->district_name = $dis->name;
                }
            }

            foreach ($tehsils as $teh) {
                if ($info->tehsil_id == $teh->id) {
                    $info->tehsil_name = $teh->name;
                }
            }

            foreach ($board as $b) {
                if ($info->aboard_id == $b->id) {
                    $info->aboard_name = $b->name;
                }
            }

            foreach ($beneficiaries as $info) {
                if ($info->fittowork == null) {
                    $info->fittowork = 'Not Defined';
                }
                if ($info->lastname == null) {
                    $info->lastname = '';
                }
            }
        }
        return response()->json(
            [
                'beneficiaries' => $beneficiaries,
                'status' => 200
            ], 200
        );
    }

    public function guardiansMissingData(Request $request, $id)
    {
        $guardians = DB::select("SELECT
                        DISTINCT hc.pwdpinfos_id,
                        p.cnic,
                        p.firstname,
                        p.lastname,
                        p.phone,
                        p.image,
                        p.relationship,
                        p.father_spouse_name,
                        p.agegroup,
                        p.phone,
                        p.ppaddress,
                        p.paddress,
                        p.dob,
                        p.gender,
                        p.regdate,
                        p.district as district_id,
                        p.district as district_name,
                        p.tehsil as tehsil_id,
                        p.tehsil as tehsil_name,
                        hv.verification_status,
                        hv.verified_date,
                        hc.board as aboard_id,
                        hc.board as aboard_name,
                        df.typeofd,
                        df.typeofd as type_id,
                        df.causeofd,
                        ar.fittowork
                    FROM
                        himmatcards hc
                    INNER JOIN
                        pwdpinfos p ON p.id = hc.pwdpinfos_id
                    LEFT JOIN
                        hc_verifier hv ON hv.pwdpinfos_id = hc.pwdpinfos_id
                    LEFT JOIN
                        hc_accounts ha ON ha.pwdpinfos_id = hc.pwdpinfos_id
                    LEFT JOIN
                        guardians g ON g.pwdpinfos_id = hc.pwdpinfos_id
                    LEFT JOIN
                        biometrics b ON b.pwdpinfos_id = hc.pwdpinfos_id
                    LEFT JOIN
                        docforms df ON p.id = df.pwdpinfos_id
                    LEFT JOIN
                        assessmentreports ar ON p.id = ar.pwdpinfos_id
                    WHERE
                        (hv.verification_status LIKE 'V%' OR hv.verification_status LIKE 'I%')
                        AND hv.beneficiary_info LIKE 'g%' AND (g.pwdpinfos_id IS NULL OR ha.pwdpinfos_id  IS NULL)
                        AND hv.verifier_id = '$id'

                    ORDER BY hv.created_at DESC;


        ");
        $district = DB::select('SELECT bdistricts.id, bdistricts.name FROM bdistricts');
        $board = DB::select('SELECT mboards.id, mboards.name FROM mboards');
        $tehsils = BTehsil::select('id', 'name')->get();
        $typeofd = Type::select('id', 'name')->get();
        $causeofd = Cause::select('id', 'name')->get();

        foreach ($guardians as $info) {
            foreach ($typeofd as $type) {
                if ($info->typeofd == $type->id) {
                    $info->typeofd = $type->name;
                }
            }
            foreach ($causeofd as $cause) {
                if ($info->causeofd == $cause->id) {
                    $info->causeofd = $cause->name;
                }
            }
            foreach ($district as $dis) {
                if ($info->district_id == $dis->id) {
                    $info->district_name = $dis->name;
                }
            }

            foreach ($tehsils as $teh) {
                if ($info->tehsil_id == $teh->id) {
                    $info->tehsil_name = $teh->name;
                }
            }

            foreach ($board as $b) {
                if ($info->aboard_id == $b->id) {
                    $info->aboard_name = $b->name;
                }
            }

            foreach ($guardians as $info) {
                if ($info->fittowork == null) {
                    $info->fittowork = 'Not Defined';
                }
                if ($info->lastname == null) {
                    $info->lastname = '';
                }
            }
        }
        return response()->json(
            [
                'guardians' => $guardians,
                'status' => 200
            ], 200
        );
    }

    public function storeGuardian(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'pwd_id' => 'required',
            'firstname' => 'required',
            'lastname' => 'required',
            'cnic' => 'required',
            'cnic_issuedateguardian' => 'required',
            'relation' => 'required',
            'phoneno' => 'required',
            'dob' => 'required',
            'address' => 'required',
            'district' => 'required',
            'tehsil' => 'required',
            'gender' => 'required',
            'father_spouse_name' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $guardianCount = Guardian::where('pwdpinfos_id', $request['pwd_id'])->count();
        if ($guardianCount == 0) {
            $guardian = new Guardian();
            $guardian->pwdpinfos_id = $request->pwd_id;
            $guardian->firstname = $request->firstname;
            $guardian->lastname = $request->lastname;
            $guardian->cnic = $request->cnic;
            $guardian->cnic_issuedate = $request->cnic_issuedateguardian;
            $guardian->relation = $request->relation;
            $guardian->phoneno = $request->phoneno;
            $guardian->dob = $request->dob;
            $guardian->address = $request->address;
            $guardian->district = $request->district;
            $guardian->tehsil = $request->tehsil;
            $guardian->gender = $request->gender;
            $guardian->father_spouse_name = $request->father_spouse_name;
            $currentTimestamp = date('Y-m-d H:i:s');
            $guardian->created_at = $currentTimestamp;
            $guardian->updated_at = $currentTimestamp;
            $guardian->updated_by = $id;
            $guardian->save();
        } else {
            $guardian = Guardian::where('pwdpinfos_id', $request['pwd_id'])->first();
            $guardian->pwdpinfos_id = $request->pwd_id;
            $guardian->firstname = $request->firstname;
            $guardian->lastname = $request->lastname;
            $guardian->cnic = $request->cnic;
            $guardian->cnic_issuedate = $request->cnic_issuedateguardian;
            $guardian->relation = $request->relation;
            $guardian->phoneno = $request->phoneno;
            $guardian->dob = $request->dob;
            $guardian->address = $request->address;
            $guardian->district = $request->district;
            $guardian->tehsil = $request->tehsil;
            $guardian->gender = $request->gender;
            $guardian->father_spouse_name = $request->father_spouse_name;
            $currentTimestamp = date('Y-m-d H:i:s');
            $guardian->created_at = $currentTimestamp;
            $guardian->updated_at = $currentTimestamp;
            $guardian->updated_by = $id;
            $guardian->save();
        }

        $AccountCount = HcAccounts::where('pwdpinfos_id', $request['pwd_id'])->count();
        if ($AccountCount == 0) {
            $HCAccounts = new HcAccounts();
            $HCAccounts->pwdpinfos_id = $request['pwd_id'];
            $HCAccounts->beneficiary_status = 'guardian';
            $HCAccounts->directorverification = '0';
            $HCAccounts->cnic_issuedate = $request->cnic_issuedateguardian;
            $HCAccounts->dob = $request->dob;
            $HCAccounts->name = $request->firstname . ' ' . $request->lastname;
            $HCAccounts->father_spouse_name = $request->father_spouse_name;
            $HCAccounts->relationship = $request->relation;
            $HCAccounts->gender = $request->gender;
            $HCAccounts->cnic = $request->cnic;
            $HCAccounts->phone = $request->phoneno;
            $HCAccounts->address = $request->address;
            $HCAccounts->district = $request->district;
            $HCAccounts->tehsil = $request->tehsil;
            $HCAccounts->cnic_issuedate = $request->cnic_issuedateguardian;

            $HCAccounts->directorverification = '0';
            $currentTimestamp = date('Y-m-d H:i:s');
            $HCAccounts->created_at = $currentTimestamp;
            $HCAccounts->updated_at = $currentTimestamp;
            $HCAccounts->updated_by = $id;
            $HCAccounts->save();
        } else {
            $HCAccounts = HcAccounts::where('pwdpinfos_id', $request['pwd_id'])->first();
            $HCAccounts->pwdpinfos_id = $request['pwd_id'];
            $HCAccounts->beneficiary_status = 'guardian';
            $HCAccounts->directorverification = '0';
            $HCAccounts->phone = $request->phoneno;
            $HCAccounts->cnic_issuedate = $request->cnic_issuedateguardian;
            $HCAccounts->dob = $request->dob;
            $HCAccounts->name = $request->firstname . ' ' . $request->lastname;
            $HCAccounts->father_spouse_name = $request->father_spouse_name;
            $HCAccounts->relationship = $request->relation;
            $HCAccounts->gender = $request->gender;
            $HCAccounts->cnic = $request->cnic;
            $HCAccounts->address = $request->address;
            $HCAccounts->district = $request->district;
            $HCAccounts->tehsil = $request->tehsil;
            $HCAccounts->cnic_issuedate = $request->cnic_issuedateguardian;
            $HCAccounts->directorverification = '0';
            $currentTimestamp = date('Y-m-d H:i:s');
            $HCAccounts->created_at = $currentTimestamp;
            $HCAccounts->updated_at = $currentTimestamp;
            $HCAccounts->updated_by = $id;
            $HCAccounts->save();
        }
        $roles = $request->input('role');

        if (!is_array($roles)) {
            $roles = [$roles];
        }

        if (in_array('campofficer', $roles) && !$request->has('update_source')) {
            $campofficer_id = $request->camp_id;
            $user_tehsil = $request->tehsil_co;

            $camp_center = DB::table('hcbop_branches')
                ->where('tehsil', $user_tehsil)
                ->value('Office_Address');

            $oldguadians = DB::table('guardians')
                ->where('pwdpinfos_id', $request->pwd_id)
                ->first();

            DB::table('hc_updates')
                ->insert([
                    'pwdpinfos_id' => $request->pwd_id,
                    'beneficiary_status' => 'guardian',
                    'old_firstname' => $oldguadians->firstname ?? null,
                    'new_firstname' => $request->firstname,
                    'old_lastname' => $oldguadians->lastname ?? null,
                    'new_lastname' => $request->lastname,
                    'old_father_spouse_name' => $oldguadians->father_spouse_name ?? null,
                    'new_father_spouse_name' => $request->father_spouse_name,
                    'old_cnic' => $oldguadians->cnic ?? null,
                    'new_cnic' => $request->cnic,
                    'old_gender' => $oldguadians->gender ?? null,
                    'new_gender' => $request->gender,
                    'old_phone' => $oldguadians->phoneno ?? null,
                    'new_phone' => $request->phoneno,
                    'old_relationship' => $oldguadians->relation ?? null,
                    'new_relationship' => $request->relation,
                    'old_cnic_issuedate' => $oldguadians->cnic_issuedate ?? null,
                    'new_cnic_issuedate' => $request->cnic_issuedateguardian,
                    'old_dob' => $oldguadians->dob ?? null,
                    'new_dob' => $request->dob,
                    'old_address' => $oldguadians->address ?? null,
                    'new_address' => $request->address,
                    'district' => $request->district,
                    'tehsil' => $request->tehsil,
                    'campofficer_id' => $campofficer_id,
                    'camp_center' => $camp_center,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            DB::table('hcbop_registrations')
                ->where('pwdpinfos_id', $request->pwd_id)
                ->update(
                    ['update_bop' => 1]
                );
        } else {
            $oldguadians = DB::table('guardians')
                ->where('pwdpinfos_id', $request->pwd_id)
                ->first();

            DB::table('hc_updates')
                ->insert([
                    'pwdpinfos_id' => $request->pwd_id,
                    'beneficiary_status' => 'guardian',
                    'old_firstname' => $oldguadians->firstname ?? null,
                    'new_firstname' => $request->firstname,
                    'old_lastname' => $oldguadians->lastname ?? null,
                    'new_lastname' => $request->lastname,
                    'old_father_spouse_name' => $oldguadians->father_spouse_name ?? null,
                    'new_father_spouse_name' => $request->father_spouse_name,
                    'old_cnic' => $oldguadians->cnic ?? null,
                    'new_cnic' => $request->cnic,
                    'old_gender' => $oldguadians->gender ?? null,
                    'new_gender' => $request->gender,
                    'old_phone' => $oldguadians->phoneno ?? null,
                    'new_phone' => $request->phoneno,
                    'old_relationship' => $oldguadians->relation ?? null,
                    'new_relationship' => $request->relation,
                    'old_cnic_issuedate' => $oldguadians && $oldguadians->cnic_issuedate
                        ? Carbon::createFromFormat('d-m-Y', $oldguadians->cnic_issuedate)->format('Y-m-d')
                        : null,
                    'new_cnic_issuedate' => Carbon::createFromFormat('d-m-Y', $request->cnic_issuedateguardian)->format('Y-m-d'),
                    'old_dob' => $oldguadians->dob ?? null,
                    'new_dob' => $request->dob,
                    'old_address' => $oldguadians->address ?? null,
                    'new_address' => $request->address,
                    'district' => $request->district,
                    'tehsil' => $request->tehsil,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            DB::table('guardians')
                ->where('pwdpinfos_id', $request->pwd_id)
                ->update([
                    'beneficiary_update' => '1',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            DB::table('guardians')
                ->where('pwdpinfos_id', $request->pwd_id)
                ->update([
                    'updated_by' => $id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
        }

        return response()->json([
            'success' => 'Guardian Successfully Registered...!',
            'status' => 200
        ], 200);
    }

    public function storeFingerprint(Request $request)
    {
        $bioCount = Biometric::where('pwdpinfos_id', $request['pwdpinfos_id'])->count();

        if ($bioCount == 0) {
            $newBio = new Biometric();
            $newBio->pwdpinfos_id = $request->pwdpinfos_id;
            if ($request->biometric_from == 'mobilesensor') {
                $newBio->signature = $request->signature;
                $newBio->publickey = $request->publickey;
                $newBio->payload = $request->payload;
            } else {
                $newBio->signature = null;
                $newBio->publickey = null;
                $newBio->payload = null;
            }

            $newBio->biometric_belongs = $request->biometric_belongs;
            if ($request->biometric_belongs == 'guardian') {
                $newBio->remarks = $request->remarks;
                $newBio->relation = $request->relation;
            } else {
                $newBio->remarks = null;
                $newBio->relation = null;
            }

            $newBio->biometric_from = $request->biometric_from;
            if ($request->biometric_from == 'device') {
                $newBio->device_image = $this->handleImageUploadDevice($request);
            } else {
                $newBio->device_image = null;
            }
            $newBio->image = $this->handleImageUpload($request);

            $newBio->save();
        } else {
            $BiometricsData = Biometric::where('pwdpinfos_id', $request['pwdpinfos_id'])->first();
            $BiometricsData->pwdpinfos_id = $request->pwdpinfos_id;
            if ($request->biometric_from == 'mobilesensor') {
                $BiometricsData->signature = $request->signature;
                $BiometricsData->publickey = $request->publickey;
                $BiometricsData->payload = $request->payload;
            } else {
                $BiometricsData->signature = null;
                $BiometricsData->publickey = null;
                $BiometricsData->payload = null;
            }

            $BiometricsData->biometric_belongs = $request->biometric_belongs;
            if ($request->biometric_belongs == 'guardian') {
                $BiometricsData->remarks = $request->remarks;
                $BiometricsData->relation = $request->relation;
            } else {
                $BiometricsData->remarks = null;
                $BiometricsData->relation = null;
            }

            $BiometricsData->biometric_from = $request->biometric_from;
            if ($request->biometric_from == 'device') {
                $BiometricsData->device_image = $this->handleImageUploadDeviceEdit($request);
            } else {
                $BiometricsData->device_image = null;
            }
            $BiometricsData->image = $this->handleImageEdit($request);
            $BiometricsData->save();
        }
        $signal = 0;
        $VerifierCount = HimmatVerifications::where('pwdpinfos_id', $request['pwdpinfos_id'])->count();
        if ($VerifierCount != 0) {
            $HCVerification = HimmatVerifications::where('pwdpinfos_id', $request['pwdpinfos_id'])->first();
            $GuardPWD = Guardian::where('pwdpinfos_id', $request['pwdpinfos_id'])->first();
            $HCAccount = HcAccounts::where('pwdpinfos_id', $request['pwdpinfos_id'])->first();
            if ($HCVerification->beneficiary_info == 'self') {
                $AccountCount = HcAccounts::where('pwdpinfos_id', $request['pwdpinfos_id'])->count();
                if ($AccountCount == 0) {
                    $HCAccounts = new HcAccounts();
                    $HCAccounts->pwdpinfos_id = $request['pwdpinfos_id'];
                    $basicInfo = DB::select("select * from pwdpinfos where id = '$request->pwdpinfos_id'")[0];
                    $HCAccounts->name = $basicInfo->firstname . ' ' . $basicInfo->lastname;
                    $HCAccounts->father_spouse_name = $basicInfo->father_spouse_name;
                    $HCAccounts->relationship = $basicInfo->relationship;
                    $HCAccounts->gender = $basicInfo->gender;
                    $HCAccounts->cnic = $basicInfo->cnic;
                    $HCAccounts->dob = $basicInfo->dob;
                    $HCAccounts->address = $basicInfo->ppaddress;
                    $HCAccounts->district = $basicInfo->district;
                    $HCAccounts->phone = $basicInfo->phone;
                    $HCAccounts->tehsil = $basicInfo->tehsil;
                    $HCAccounts->cnic_issuedate = $request->cnic_issuedate;
                    $HCAccounts->beneficiary_status = $request->beneficiary_info;
                    $HCAccounts->directorverification = '0';
                    $currentTimestamp = date('Y-m-d H:i:s');
                    $HCAccounts->created_at = $currentTimestamp;
                    $HCAccounts->updated_at = $currentTimestamp;
                    $HCAccounts->save();
                    DB::table('pwdpinfos')
                        ->where('id', $request->pwdpinfos_id)
                        ->update(
                            ['cnicIssuanceDate' => $request->cnic_issuedate]
                        );
                } else {
                    $HCAccounts = HcAccounts::where('pwdpinfos_id', $request['pwdpinfos_id'])->first();;
                    $HCAccounts->pwdpinfos_id = $request['pwdpinfos_id'];
                    $basicInfo = DB::select("select * from pwdpinfos where id = '$request->pwdpinfos_id'")[0];
                    $HCAccounts->name = $basicInfo->firstname . ' ' . $basicInfo->lastname;
                    $HCAccounts->father_spouse_name = $basicInfo->father_spouse_name;
                    $HCAccounts->relationship = $basicInfo->relationship;
                    $HCAccounts->gender = $basicInfo->gender;
                    $HCAccounts->cnic = $basicInfo->cnic;
                    $HCAccounts->dob = $basicInfo->dob;
                    $HCAccounts->phone = $basicInfo->phone;
                    $HCAccounts->address = $basicInfo->ppaddress;
                    $HCAccounts->district = $basicInfo->district;
                    $HCAccounts->tehsil = $basicInfo->tehsil;
                    $HCAccounts->cnic_issuedate = $request->cnic_issuedate;
                    $HCAccounts->beneficiary_status = $request->beneficiary_info;
                    $HCAccounts->directorverification = '0';
                    $currentTimestamp = date('Y-m-d H:i:s');
                    $HCAccounts->created_at = $currentTimestamp;
                    $HCAccounts->updated_at = $currentTimestamp;
                    $HCAccounts->save();
                    DB::table('pwdpinfos')
                        ->where('id', $request->pwdpinfos_id)
                        ->update(
                            ['cnicIssuanceDate' => $request->cnic_issuedate]
                        );
                }
            } else {
                if (!$GuardPWD || !$HCAccount) {
                    $signal = 1;
                }
            }
        }
        return response()->json([
            'success' => 'Fingerprint Successfully Registered...!',
            'signal' => $signal,
            'status' => 200
        ], 200);
    }

    public function getDuplicatePhoneNumbers(Request $request, $id)
    {
        $numbers = DB::select("WITH PhoneStatus AS (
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
                ),
                SpecificVerifierDuplicates AS (
                    SELECT p.phone
                    FROM hc_verifier hv
                    INNER JOIN pwdpinfos p ON hv.pwdpinfos_id = p.id
                    WHERE hv.verifier_id = '$id'
                    AND p.phone IN (SELECT phone FROM FilteredPhones)
                    GROUP BY p.phone
                    HAVING COUNT(DISTINCT hv.verifier_id) > 1
                )
                SELECT DISTINCT p.id,
                    p.cnic,
                    p.image,
                    p.firstname,
                    p.lastname,
                    p.user_id,
                    p.relationship,
                    p.father_spouse_name,
                    p.agegroup,
                    p.phone,
                    p.ppaddress,
                    p.paddress,
                    p.dob,
                    df.typeofd,
                    df.typeofd as type_id,
                    df.causeofd,
                    p.gender,
                    p.regdate,
                    p.district as district_id,
                    p.district as district_name,
                    p.tehsil as tehsil_id,
                    p.tehsil as tehsil_name,
                    hv.district,
                    hv.verification_status,
                    hv.verified_date,
                    hv.beneficiary_info,
                    u.name AS verifier_name,
                    u.phoneno AS verifier_phone,
                    u.id as verifier_id,
                    u.district as verifier_district,
                    u.tehsil as verifier_tehsil,
                    mb.name AS aboard_name,
                    hv.created_at
                FROM hc_verifier hv
                INNER JOIN pwdpinfos p ON hv.pwdpinfos_id = p.id
                LEFT JOIN users u ON u.id = hv.verifier_id
                LEFT JOIN mboards mb ON mb.id = hv.board
                LEFT JOIN docforms df ON df.pwdpinfos_id = hv.pwdpinfos_id

                WHERE hv.verification_status IN ('Verified', 'In Progress')
                AND p.phone IN (
                        SELECT phone
                        FROM SpecificVerifierDuplicates
                    )

                ORDER BY p.phone, hv.created_at DESC;");

        $district = DB::select('SELECT bdistricts.id, bdistricts.name FROM bdistricts');
        $board = DB::select('SELECT mboards.id, mboards.name FROM mboards');
        $tehsils = BTehsil::select('id', 'name')->get();
        $typeofd = Type::select('id', 'name')->get();
        $causeofd = Cause::select('id', 'name')->get();
        foreach ($numbers as $info) {
            foreach ($typeofd as $type) {
                if ($info->typeofd == $type->id) {
                    $info->typeofd = $type->name;
                }
            }
            foreach ($causeofd as $cause) {
                if ($info->causeofd == $cause->id) {
                    $info->causeofd = $cause->name;
                }
            }
            foreach ($district as $dis) {
                if ($info->district_id == $dis->id) {
                    $info->district_name = $dis->name;
                }
            }

            foreach ($tehsils as $teh) {
                if ($info->tehsil_id == $teh->id) {
                    $info->tehsil_name = $teh->name;
                }
            }
            foreach ($district as $dis) {
                if ($info->verifier_district == $dis->id) {
                    $info->verifier_district = $dis->name;
                }
            }

            foreach ($tehsils as $teh) {
                if ($info->verifier_tehsil == $teh->id) {
                    $info->verifier_tehsil = $teh->name;
                }
            }
        }
        return response()->json([
            'duplications' => $numbers,
            'status' => '200'
        ], 200);
    }

    public function VerifierStats(Request $request, $vid, $start = 1, $end = 1)
    {
        $pending = DB::select('
                    SELECT count(DISTINCT himmatcards.pwdpinfos_id) as pending
                    FROM `himmatcards`
                    where himmatcards.assigned_to = ?
                    and (himmatcards.pwdpinfos_id not in
                    (select hc_verifier.pwdpinfos_id from hc_verifier
                    ))
                    ;', [$vid])[0]->pending;

        if ($start != 1 && $end != 1) {
            $total = DB::select('
                    SELECT count(DISTINCT hc_verifier.pwdpinfos_id) as total
                    FROM `hc_verifier`
                    WHERE hc_verifier.verifier_id = ?
                    AND (DATE(hc_verifier.verified_date) >= DATE(?)
                    AND DATE(hc_verifier.verified_date) <= DATE(?))
                    ;', [$vid, $start, $end])[0]->total;

            $resolved = DB::select('
            SELECT hc_verifier.verification_status, count(DISTINCT hc_verifier.pwdpinfos_id) as totalCases
            FROM `hc_verifier`
            WHERE hc_verifier.verifier_id = ?
            AND (DATE(hc_verifier.verified_date) >= DATE(?)
            AND DATE(hc_verifier.verified_date) <= DATE(?))
            GROUP BY hc_verifier.verification_status
            ;', [$vid, $start, $end]);
        } else {
            $currentDate = date('Y-m-d');

            $total = DB::select('
                SELECT count(DISTINCT hc_verifier.pwdpinfos_id) as total
                FROM `hc_verifier`
                WHERE hc_verifier.verifier_id = ?
                AND DATE(hc_verifier.verified_date) = DATE(?)
                ;', [$vid, $currentDate])[0]->total;

            $resolved = DB::select('
                SELECT hc_verifier.verification_status, COUNT(DISTINCT hc_verifier.pwdpinfos_id) AS totalCases
                FROM `hc_verifier`
                WHERE hc_verifier.verifier_id = ?
                AND DATE(hc_verifier.verified_date) = DATE(?)
                GROUP BY hc_verifier.verification_status
                ;', [$vid, $currentDate]);
        }

        return response()->json([
            'pending' => $pending,
            'submitted' => $total,
            'resolved' => $resolved,
            'status' => 200
        ], 200);
    }

    public function getAccountIssuePWDs(Request $request, $vid)
    {
        $issues = DB::select("SELECT hcbop_responses.responseMessage, hcbop_registrations.*, pwdpinfos.user_id as user_id, pwdpinfos.regdate, hc_verifier.beneficiary_info, hc_verifier.cnic_issuedate
        FROM hcbop_responses
        LEFT JOIN hc_verifier ON hc_verifier.pwdpinfos_id = hcbop_responses.pwdpinfos_id
        LEFT JOIN pwdpinfos ON hc_verifier.pwdpinfos_id = pwdpinfos.id
        LEFT JOIN  hcbop_registrations ON hcbop_registrations.pwdpinfos_id = hcbop_responses.pwdpinfos_id
        where responseCode not like 200
        and hc_verifier.verifier_id = '$vid'
        and (hcbop_registrations.update_bop is NULL OR hcbop_registrations.update_bop NOT LIKE 3)
       ;");

        return response()->json([
            'issues' => $issues,
            'status' => 200
        ], 200);
    }

    public function switchBeneficiary(Request $request)
    {
        $pwdId = $request->pwd_id;
        $newBeneficiaryStatus = $request->new_ben;
        $verifierData = DB::table('hc_verifier')->where('pwdpinfos_id', $pwdId)->first();
        if (!$verifierData) {
            return response()->json(['error' => 'Verifier data not found.', 'status' => 404], 404);
        }
        $beneficiaryInfo = $verifierData->beneficiary_info;

        if ($newBeneficiaryStatus != $beneficiaryInfo) {
            DB::table('hc_verifier')
                ->where('pwdpinfos_id', $pwdId)
                ->update(
                    ['beneficiary_info' => $newBeneficiaryStatus]
                );
        }

        return response()->json(
            ['success' => 'Data Update Succeeded!',
                'status' => 200], 200
        );

        return response()->json(['success' => 'Data Update Failed!', 'status' => 402], 402);
    }

    function validatePhoneNumber($phoneNumber, &$remarks, $type)
    {
        // Check length
        if (strlen($phoneNumber) != 11) {
            $remarks .= ucfirst($type) . ' phone number is not valid (incorrect length), ';
            return;
        }

        // Define restricted patterns
        $restrictedPatterns = '0123456|1234567|2345678|3456789|4567890|5678901|6789012|7890123|8901234|9012345|0987654|9876543|8765432|7654321|6543210'
            . '|03001234567|03012345678|03000000000|03004500551|92000000000|0000000000';

        // Check for invalid patterns
        if (preg_match('/(\d)\1{9,}/', $phoneNumber) || preg_match("/$restrictedPatterns/", $phoneNumber)) {
            $remarks .= ucfirst($type) . ' phone number is not correct (not in use), ';
        }
    }

    function validatePhoneNumberResolved($phoneNumber, &$remarks, $type)
    {
        // Check length
        if (strlen($phoneNumber) == 11) {
            $remarks .= ucfirst($type) . ' phone number is valid, ';
            return;
        }

        // Define restricted patterns
        $restrictedPatterns = '0123456|1234567|2345678|3456789|4567890|5678901|6789012|7890123|8901234|9012345|0987654|9876543|8765432|7654321|6543210'
            . '|03001234567|03012345678|03000000000|03004500551|92000000000|0000000000';

        // Check for invalid patterns
        if (!preg_match('/(\d)\1{9,}/', $phoneNumber) && !preg_match("/$restrictedPatterns/", $phoneNumber)) {
            $remarks .= ucfirst($type) . ' phone number is correct, ';
        }
    }

    public function dataFormatIssuesTotal(Request $request, $vid)
    {
        $now = Carbon::now();
        $beneficiaries = DB::select("
        SELECT
            hc_accounts.pwdpinfos_id,
            hc_accounts.account_no,
            hc_accounts.cnic,
            pwdpinfos.phone as self_phone,
            guardians.phoneno as guardian_phone,
            hc_accounts.phone as contact,
            hc_accounts.name,
            hc_accounts.father_spouse_name,
            hc_accounts.dob,
            hc_accounts.address,
            hc_accounts.cnic_issuedate,
            hc_accounts.beneficiary_status,
            hc_accounts.beneficiary_status as remarks,
            hcbop_responses.created_at,
            hcbop_responses.responseMessage

            FROM hc_accounts

            LEFT JOIN guardians ON guardians.pwdpinfos_id = hc_accounts.pwdpinfos_id
            LEFT JOIN pwdpinfos ON pwdpinfos.id = hc_accounts.pwdpinfos_id
            LEFT JOIN hc_verifier ON hc_verifier.pwdpinfos_id = hc_accounts.pwdpinfos_id
            LEFT JOIN (
                SELECT r.*
                FROM hcbop_responses r
                WHERE r.created_at = (
                    SELECT MAX(r2.created_at)
                    FROM hcbop_responses r2
                    WHERE r2.pwdpinfos_id = r.pwdpinfos_id
                )
            ) AS hcbop_responses
                ON hcbop_responses.pwdpinfos_id = hc_accounts.pwdpinfos_id


            LEFT JOIN (
                SELECT u.*
                FROM hc_updates u
                WHERE u.created_at = (
                    SELECT MAX(u2.created_at)
                    FROM hc_updates u2
                    WHERE u2.pwdpinfos_id = u.pwdpinfos_id
                )
            ) AS hc_updates
                ON hc_updates.pwdpinfos_id = hc_accounts.pwdpinfos_id
                LEFT JOIN hcbop_registrations ON hcbop_registrations.pwdpinfos_id = hc_accounts.pwdpinfos_id
                WHERE
                    (
                        (
                    LENGTH(hc_accounts.cnic) != 13
                    OR LENGTH(pwdpinfos.phone) != 11
                    OR (hc_accounts.beneficiary_status = 'guardian' AND LENGTH(guardians.phoneno) != 11)
                    OR LENGTH(hc_accounts.phone) != 11
                    OR hc_accounts.phone REGEXP '(\d)\\1{9,}'
                    OR hc_accounts.phone REGEXP '0123456|1234567|2345678|3456789|4567890|5678901|6789012|7890123|8901234|9012345|0987654|9876543|8765432|7654321|6543210'
                    OR hc_accounts.name NOT REGEXP '^[a-zA-Z ]+\$'
                    OR hc_accounts.father_spouse_name NOT REGEXP '^[a-zA-Z ]+\$'
                    OR hc_accounts.address NOT REGEXP '^[a-zA-Z0-9 ,\/.-]+\$'
                    OR hc_accounts.dob > NOW()
                    OR STR_TO_DATE(hc_accounts.cnic_issuedate, '%d-%m-%Y') > NOW()
                    OR pwdpinfos.phone IS NULL
                    OR pwdpinfos.phone REGEXP '(\d)\\1{9,}'
                    OR pwdpinfos.phone REGEXP '0123456|1234567|2345678|3456789|4567890|5678901|6789012|7890123|8901234|9012345|0987654|9876543|8765432|7654321|6543210'
                    OR (hc_accounts.dob <= NOW() AND TIMESTAMPDIFF(YEAR, hc_accounts.dob, CURRENT_DATE) < 18)
                )
                OR hcbop_responses.responseCode != 200
            )
            AND hc_verifier.verifier_id = :vid
            AND (
                hcbop_responses.created_at IS NOT NULL
                AND hc_updates.created_at IS NOT NULL
                AND hcbop_responses.created_at >= hc_updates.created_at
            )
            AND hcbop_registrations.temp_block IS NULL
            AND hcbop_registrations.block_bop IS NULL;
            ", ['vid' => $vid]);

        foreach ($beneficiaries as $object) {
            $object->remarks = '';

            try {
                if ($object->dob == '0000-00-00') {
                    $dob = $now;
                } else {
                    $dob = Carbon::parse($object->dob);
                }
            } catch (InvalidFormatException $e) {
                $dob = null;
            }

            try {
                $cnicIssuedDate = Carbon::parse($object->cnic_issuedate);
            } catch (InvalidFormatException $e) {
                $cnicIssuedDate = null;
            }

            $this->validatePhoneNumber(
                $object->beneficiary_status == 'self' ? $object->self_phone : $object->guardian_phone,
                $object->remarks,
                $object->beneficiary_status
            );
            if (strlen($object->cnic) != 13) {
                $object->remarks .= 'CNIC is not valid, ';
            }

            if (!preg_match('/^[a-zA-Z\s]+$/', $object->name)) {
                $object->remarks .= 'Account holder name is invalid, ';
            }
            if (!preg_match('/^[a-zA-Z\s]+$/', $object->father_spouse_name)) {
                $object->remarks .= 'Account holder father or spouse name is invalid, ';
            }
            if (!preg_match('/^[a-zA-Z0-9\s,\/\.\-\(\)&#]+$/', $object->address)) {
                $object->remarks .= 'Address is incorrect, ';
            }
            if ($dob && $dob->gt($now)) {
                $object->remarks .= 'Account holder has invalid date of birth, ';
            }

            if ($dob == '0000-00-00' || $dob == null) {
                $object->remarks .= 'Account holder has invalid date of birth, ';
            }
            if ($cnicIssuedDate && $cnicIssuedDate->gt($now)) {
                $object->remarks .= 'Account holder has incorrect CNIC issue date, ';
            }
            if ($cnicIssuedDate == null) {
                $object->remarks .= 'Account holder has incorrect CNIC issue date, ';
            }

            if ($object->beneficiary_status == 'self' && is_null($object->self_phone)) {
                $object->remarks .= 'PWD phone number is not entered, ';
            }
            if ($dob->lte($now) && $dob->diffInYears($now) < 18) {
                $object->remarks .= 'Account holder is below 18 years of age, ';
            }
            if (!empty($object->remarks)) {
                $object->remarks = rtrim($object->remarks, ', ');
            }

            $searchPattern = '/incorrect issue date/i';
            $replacement = 'Account holder has incorrect CNIC issue date';
            $object->responseMessage = preg_replace($searchPattern, $replacement, $object->responseMessage);
        }

        $uniqueBeneficiaries = collect($beneficiaries)->unique('pwdpinfos_id')->values();

        return response()->json([
            'beneficiaries' => $uniqueBeneficiaries,
            'count' => count($uniqueBeneficiaries),
            'status' => 200
        ], 200);
    }

    public function dataFormatIssuesResolved(Request $request, $vid)
    {
        $now = Carbon::now();
        $beneficiaries = DB::select(
            "
        SELECT
            hc_accounts.pwdpinfos_id,
            hc_accounts.account_no,
            hc_accounts.cnic,
            pwdpinfos.phone as self_phone,
            guardians.phoneno as guardian_phone,
            hc_accounts.phone as contact,
            hc_accounts.name,
            hc_accounts.father_spouse_name,
            hc_accounts.dob,
            hc_accounts.address,
            hc_accounts.cnic_issuedate,
            hc_accounts.beneficiary_status,
            hc_accounts.beneficiary_status as remarks,
            hcbop_responses.created_at,
            hc_accounts.updated_at

        FROM hc_accounts
        LEFT JOIN guardians ON guardians.pwdpinfos_id = hc_accounts.pwdpinfos_id
        LEFT JOIN pwdpinfos ON pwdpinfos.id = hc_accounts.pwdpinfos_id
        LEFT JOIN hc_verifier ON hc_verifier.pwdpinfos_id = hc_accounts.pwdpinfos_id
        LEFT JOIN hcbop_responses ON hcbop_responses.pwdpinfos_id = hc_accounts.pwdpinfos_id
        INNER JOIN hc_updates ON hc_updates.pwdpinfos_id = hc_accounts.pwdpinfos_id
        WHERE DATE(hc_updates.updated_at) > '2024-12-10'
        AND (
            hc_updates.campofficer_id = '$vid' OR
            (hc_updates.campofficer_id IS NULL AND hc_verifier.verifier_id = '$vid')
            )
        AND (
            hc_accounts.soft_del IS NULL OR
            LOWER(TRIM(hc_accounts.soft_del)) NOT LIKE '%deceased%'
        )
        AND hcbop_responses.created_at < hc_accounts.updated_at
        ORDER BY hc_accounts.updated_at DESC
        ;",
        );

        foreach ($beneficiaries as $object) {
            $object->remarks = '';
            try {
                if ($object->dob == '0000-00-00') {
                    $dob = $now;
                } else {
                    $dob = Carbon::parse($object->dob);
                }
            } catch (InvalidFormatException $e) {
                $dob = null;
            }

            try {
                $cnicIssuedDate = Carbon::parse($object->cnic_issuedate);
            } catch (InvalidFormatException $e) {
                $cnicIssuedDate = null;
            }

            $this->validatePhoneNumberResolved(
                $object->beneficiary_status == 'self' ? $object->self_phone : $object->guardian_phone,
                $object->remarks,
                $object->beneficiary_status
            );
            if (strlen($object->cnic) == 13) {
                $object->remarks .= 'CNIC is valid, ';
            }

            if (preg_match('/^[a-zA-Z\s]+$/', $object->name)) {
                $object->remarks .= 'Account holder name is valid, ';
            }
            if (preg_match('/^[a-zA-Z\s]+$/', $object->father_spouse_name)) {
                $object->remarks .= 'Account holder father or spouse name is valid, ';
            }
            if (preg_match('/^[a-zA-Z0-9\s,\/\.\-\(\)&#]+$/', $object->address)) {
                $object->remarks .= 'Address is correct, ';
            }
            if (($dob && $dob->lt($now)) || ($dob != '0000-00-00' && $dob != null)) {
                $object->remarks .= 'Account holder has valid date of birth, ';
            }

            if (($cnicIssuedDate && $cnicIssuedDate->lt($now)) || $cnicIssuedDate != null) {
                $object->remarks .= 'Account holder has correct CNIC issue date, ';
            }

            if ($object->beneficiary_status == 'self' && !is_null($object->self_phone)) {
                $object->remarks .= 'PWD phone number is correct, ';
            }
            if ($dob->lte($now) && $dob->diffInYears($now) > 18) {
                $object->remarks .= 'Account holder is above 18 years of age, ';
            }
            if (!empty($object->remarks)) {
                $object->remarks = rtrim($object->remarks, ', ');
            }
        }
        $uniqueBeneficiaries = collect($beneficiaries)->unique('pwdpinfos_id')->values();
        return response()->json([
            'beneficiaries' => $uniqueBeneficiaries,
            'count' => count($uniqueBeneficiaries),
            'status' => 200
        ], 200);
    }

    public function dataFormatIssues(Request $request, $vid, $tid = null)
    {
        $now = Carbon::now();
        $beneficiaries = DB::select("
        SELECT
            hc_accounts.pwdpinfos_id,
            hc_accounts.account_no,
            hc_accounts.cnic,
            pwdpinfos.phone as self_phone,
            guardians.phoneno as guardian_phone,
            hc_accounts.phone as contact,
            hc_accounts.name,
            hc_accounts.soft_del,
            hc_accounts.father_spouse_name,
            hc_accounts.dob,
            hc_accounts.address,
            hc_accounts.cnic_issuedate,
            hc_accounts.beneficiary_status,
            hc_accounts.beneficiary_status as remarks,
            hcbop_responses.responseMessage,
            hcbop_responses.created_at,
            hc_verifier.tehsil

            FROM hc_accounts

            LEFT JOIN guardians ON guardians.pwdpinfos_id = hc_accounts.pwdpinfos_id
            LEFT JOIN pwdpinfos ON pwdpinfos.id = hc_accounts.pwdpinfos_id
            LEFT JOIN hc_verifier ON hc_verifier.pwdpinfos_id = hc_accounts.pwdpinfos_id
            LEFT JOIN hcbop_responses ON hcbop_responses.pwdpinfos_id = hc_accounts.pwdpinfos_id
            LEFT JOIN hc_updates ON hc_updates.pwdpinfos_id = hc_accounts.pwdpinfos_id
            LEFT JOIN hcbop_registrations ON hcbop_registrations.pwdpinfos_id = hc_accounts.pwdpinfos_id
                WHERE
                    (
                        (
                    LENGTH(hc_accounts.cnic) != 13
                    OR LENGTH(pwdpinfos.phone) != 11
                    OR (hc_accounts.beneficiary_status = 'guardian' AND LENGTH(guardians.phoneno) != 11)
                    OR LENGTH(hc_accounts.phone) != 11
                    OR hc_accounts.phone REGEXP '(\d)\\1{9,}'
                    OR hc_accounts.phone REGEXP '0123456|1234567|2345678|3456789|4567890|5678901|6789012|7890123|8901234|9012345|0987654|9876543|8765432|7654321|6543210'
                    OR hc_accounts.name NOT REGEXP '^[a-zA-Z ]+\$'
                    OR hc_accounts.father_spouse_name NOT REGEXP '^[a-zA-Z ]+\$'
                    OR hc_accounts.address NOT REGEXP '^[a-zA-Z0-9 ,\/.-]+\$'
                    OR hc_accounts.address is null
                    OR hc_accounts.address  like '%- %do% -%' 
                    OR hc_accounts.address  like '-do-'
                    OR hc_accounts.address  like 'AS ABOVE'
                    OR hc_accounts.dob > NOW()
                    OR hc_accounts.dob like '0000%'
                    OR STR_TO_DATE(hc_accounts.cnic_issuedate, '%d-%m-%Y') > NOW()
                    OR hc_accounts.cnic_issuedate like '00-00%'
                    OR pwdpinfos.phone IS NULL
                    OR hc_accounts.phone IS NULL
                    OR pwdpinfos.phone REGEXP '(\d)\\1{9,}'
                    OR pwdpinfos.phone REGEXP '0123456|1234567|2345678|3456789|4567890|5678901|6789012|7890123|8901234|9012345|0987654|9876543|8765432|7654321|6543210
                                                |03001234567|03012345678|03000000000|03004500551|92000000000|0000000000'
                    OR (hc_accounts.dob <= NOW() AND TIMESTAMPDIFF(YEAR, hc_accounts.dob, CURRENT_DATE) < 18)
                )
                OR (hcbop_responses.responseCode != 200 AND hcbop_responses.responseMessage NOT IN  ('transaction id already exist',
                    'BLB account already exist with same A/C class.',
                    'Account can not be opened at this time. Please retry.',
                    'General Processing Error' , 'Verification Service is down', 'Service down. Please try again later!', 'Invalid Tehsil','User data already exist.', 'Agent data not found.')
                    )
            )
            AND hc_verifier.district = :tid
            AND (
                hc_updates.pwdpinfos_id IS NULL
                OR (
                    hc_updates.pwdpinfos_id IS NOT NULL
                    AND hcbop_responses.created_at >= hc_accounts.updated_at
                )
            )
            AND (
                hc_accounts.soft_del IS NULL OR
                LOWER(TRIM(hc_accounts.soft_del)) NOT LIKE '%deceased%'
            )
            AND hcbop_registrations.block_bop IS NULL
            AND hc_accounts.account_no IS NULL;
            ", ['tid' => $tid]);

        foreach ($beneficiaries as $object) {
            $object->remarks = '';

            try {
                if ($object->dob == '0000-00-00') {
                    $dob = $now;
                } else {
                    $dob = Carbon::parse($object->dob);
                }
            } catch (InvalidFormatException $e) {
                $dob = null;
            }

            try {
                $cnicIssuedDate = Carbon::parse($object->cnic_issuedate);
            } catch (InvalidFormatException $e) {
                $cnicIssuedDate = null;
            }

            $this->validatePhoneNumber(
                $object->beneficiary_status == 'self' ? $object->self_phone : $object->guardian_phone,
                $object->remarks,
                $object->beneficiary_status
            );
            if (strlen($object->cnic) != 13) {
                $object->remarks .= 'CNIC is not valid, ';
            }

            if (!preg_match('/^[a-zA-Z\s]+$/', $object->name)) {
                $object->remarks .= 'Account holder name is invalid, ';
            }
            if (!preg_match('/^[a-zA-Z\s]+$/', $object->father_spouse_name)) {
                $object->remarks .= 'Account holder father or spouse name is invalid, ';
            }
            if (!preg_match('/^[a-zA-Z0-9\s,\/\.\-\(\)&#]+$/', $object->address)) {
                $object->remarks .= 'Address is incorrect, ';
            }
            if ($dob && $dob->gt($now)) {
                $object->remarks .= 'Account holder has invalid date of birth, ';
            }

            if ($dob == '0000-00-00' || $dob == null) {
                $object->remarks .= 'Account holder has invalid date of birth, ';
            }
            if ($cnicIssuedDate && $cnicIssuedDate->gt($now)) {
                $object->remarks .= 'Account holder has incorrect CNIC issue date, ';
            }
            if ($cnicIssuedDate == null) {
                $object->remarks .= 'Account holder has incorrect CNIC issue date, ';
            }

            if ($object->beneficiary_status == 'self' && is_null($object->self_phone)) {
                $object->remarks .= 'PWD phone number is not entered, ';
            }
            if ($dob->lte($now) && $dob->diffInYears($now) < 18) {
                $object->remarks .= 'Account holder is below 18 years of age, ';
            }
            if (!empty($object->remarks)) {
                $object->remarks = rtrim($object->remarks, ', ');
            }

            $searchPattern = '/incorrect issue date/i';
            $replacement = 'Account holder has incorrect CNIC issue date';
            $object->responseMessage = preg_replace($searchPattern, $replacement, $object->responseMessage);
        }

        $uniqueBeneficiaries = collect($beneficiaries)
            ->filter(function ($item) use ($tid) {
                $notAuthorized = !Str::contains($item->responseMessage, 'Record Successfully Saved and Authorized');

                return $notAuthorized;
            })
            ->unique('pwdpinfos_id')
            ->values();
        return response()->json([
            'beneficiaries' => $uniqueBeneficiaries,
            'count' => count($uniqueBeneficiaries),
            'total' => count($beneficiaries),
            'status' => 200
        ], 200);
    }

    public function issuesAfterAccountOpening(Request $request, $vid, $tid = null)
    {
        $beneficiaries = DB::select("
        SELECT
        hc_accounts.pwdpinfos_id,
        hc_accounts.account_no,
        hc_accounts.cnic,
        pwdpinfos.phone AS self_phone,
        guardians.phoneno AS guardian_phone,
        hc_accounts.phone AS contact,
        hc_accounts.name,
        hc_accounts.soft_del,
        hc_accounts.father_spouse_name,
        hc_accounts.dob,
        hc_accounts.address,
        hc_accounts.cnic_issuedate,
        hc_accounts.beneficiary_status,
        hc_accounts.beneficiary_status AS remarks,
        hcbop_responses.responseMessage,
        hcbop_responses.created_at,
        hc_verifier.tehsil
    FROM hc_accounts
    LEFT JOIN guardians 
        ON guardians.pwdpinfos_id = hc_accounts.pwdpinfos_id
    LEFT JOIN pwdpinfos 
        ON pwdpinfos.id = hc_accounts.pwdpinfos_id
    LEFT JOIN hc_verifier 
        ON hc_verifier.pwdpinfos_id = hc_accounts.pwdpinfos_id
    LEFT JOIN hcbop_responses 
        ON hcbop_responses.pwdpinfos_id = hc_accounts.pwdpinfos_id
    LEFT JOIN hc_updates 
        ON hc_updates.pwdpinfos_id = hc_accounts.pwdpinfos_id
    LEFT JOIN hcbop_registrations 
        ON hcbop_registrations.pwdpinfos_id = hc_accounts.pwdpinfos_id
    WHERE
        hcbop_responses.responseMessage NOT IN (
                        'Account can not be opened at this time. Please retry.',
                        'General Processing Error' , 'Verification Service is down', 'Service down. Please try again later!', 'Invalid Tehsil','Agent data not found.')
    AND hc_verifier.district = :tid
    AND hcbop_responses.responseCode != 200
        AND (
            hc_updates.pwdpinfos_id IS NULL
            OR (
                hc_updates.pwdpinfos_id IS NOT NULL
                AND hcbop_responses.created_at >= hc_accounts.updated_at
            )
        )
        AND (
            hc_accounts.soft_del IS NULL
            OR LOWER(TRIM(hc_accounts.soft_del)) NOT LIKE '%deceased%'
        )
        AND hcbop_registrations.temp_block IS NULL
        AND hc_accounts.account_no IS NOT NULL;


            ", ['tid' => $tid]);

        $uniqueBeneficiaries = collect($beneficiaries)
            ->filter(function ($item) use ($tid) {
                $notAuthorized = !Str::contains($item->responseMessage, 'Record Successfully Saved and Authorized');
                return $notAuthorized;
            })
            ->unique('pwdpinfos_id')
            ->values();
        return response()->json([
            'beneficiaries' => $uniqueBeneficiaries,
            'count' => count($uniqueBeneficiaries),
            'total' => count($beneficiaries),
            'status' => 200
        ], 200);
    }

    public function updateBeneficiaryInfo(Request $request, $vid)
    {
        $AccountCount = HcAccounts::where('pwdpinfos_id', $request['pwdpinfos_id'])->count();
        $currentTimestamp = date('Y-m-d H:i:s');
        if ($AccountCount == 0) {
            $HCAccounts = new HcAccounts();
            $HCAccounts->pwdpinfos_id = $request['pwdpinfos_id'];
            $HCAccounts->beneficiary_status = $request['beneficiary_status'];
            $HCAccounts->directorverification = '0';
            $HCAccounts->cnic_issuedate = $request->cnic_issuedate;
            $HCAccounts->cnic = $request->cnic;
            $HCAccounts->dob = $request->dob;
            $HCAccounts->name = $request->name;
            $HCAccounts->phone = $request->self_phone;
            $HCAccounts->address = $request->address;
            $HCAccounts->father_spouse_name = $request->father_spouse_name;
            $HCAccounts->updated_at = $currentTimestamp;
            $HCAccounts->updated_by = $vid;
            $HCAccounts->save();
        } else {
            $HCAccounts = HcAccounts::where('pwdpinfos_id', $request['pwdpinfos_id'])->first();
            $HCAccounts->pwdpinfos_id = $request['pwdpinfos_id'];
            $HCAccounts->beneficiary_status = $request['beneficiary_status'];
            $HCAccounts->directorverification = '0';
            $HCAccounts->cnic_issuedate = $request->cnic_issuedate;
            $HCAccounts->cnic = $request->cnic;
            $HCAccounts->dob = $request->dob;
            $HCAccounts->name = $request->name;
            $HCAccounts->phone = $request->self_phone;
            $HCAccounts->address = $request->address;
            $HCAccounts->father_spouse_name = $request->father_spouse_name;
            $HCAccounts->updated_at = $currentTimestamp;
            $HCAccounts->updated_by = $vid;
            $HCAccounts->save();
        }
        if ($request['beneficiary_status'] == 'self') {
            DB::table('pwdpinfos')
                ->where('id', $request->pwdpinfos_id)
                ->update(
                    ['cnicIssuanceDate' => $request->cnic_issuedate]
                );
            $oldData = DB::table('pwdpinfos')
                ->where('id', $request->pwdpinfos_id)
                ->first();
            $old_cnicissue = DB::table('hc_verifier')
                ->where('pwdpinfos_id', $request->pwdpinfos_id)
                ->value('cnic_issuedate');
            $oldDOB = Carbon::createFromFormat('Y-m-d', $oldData->dob);
            $currentDOB = Carbon::createFromFormat('Y-m-d', $request->dob);
            $nameParts = explode(' ', $request->name);
            $firstName = $nameParts[0];
            $lastName = count($nameParts) > 1 ? implode(' ', array_slice($nameParts, 1)) : '';

            if ($oldData) {
                $updates = [];

                if ($oldData->phone !== $request['self_phone']) {
                    $updates['phone'] = $request['self_phone'];
                }

                if ($oldData->cnic !== $request['cnic']) {
                    $updates['cnic'] = $request['cnic'];
                    $accountNo = DB::table('hc_accounts')
                        ->where('pwdpinfos_id', $request->pwdpinfos_id)
                        ->value('account_no');

                    if (!is_null($accountNo)) {
                        $latestTransactionType = DB::table('account_transactions')
                            ->where('Accountnumber', $accountNo)
                            ->orderByRaw("STR_TO_DATE(adate, '%m/%d/%Y %h:%i:%s %p') DESC")
                            ->value('transactiontype');

                        if ($latestTransactionType !== null && $latestTransactionType != 'debit') {
                            DB::table('hcbop_registrations')
                                ->where('pwdpinfos_id', $request->pwdpinfos_id)
                                ->update(['block_bop' => 1]);
                        }
                    }
                }
                if ($request->has('block_reason')) {
                    // if($request -> block_reason == '4'){
                    //     DB::table('hc_verifier')
                    //     ->where('pwdpinfos_id', $request->pwdpinfos_id)
                    //     ->update([
                    //         'verification_status' => 'Died',
                    //     ]);
                    // }
                    $accountNo = DB::table('hc_accounts')
                        ->where('pwdpinfos_id', $request->pwdpinfos_id)
                        ->value('account_no');

                    if (!is_null($accountNo)) {
                        $latestTransactionType = DB::table('account_transactions')
                            ->where('Accountnumber', $accountNo)
                            ->orderByRaw("STR_TO_DATE(adate, '%m/%d/%Y %h:%i:%s %p') DESC")
                            ->value('transactiontype');

                        if (!is_null($latestTransactionType) && $latestTransactionType != 'debit') {
                            DB::table('hcbop_registrations')
                                ->where('pwdpinfos_id', $request->pwdpinfos_id)
                                ->update([
                                    'block_bop' => 1,
                                    'block_reason' => $request->block_reason
                                ]);
                        }
                    }
                }
                if (!$oldDOB->equalTo($currentDOB)) {
                    $updates['dob'] = $request->dob;
                }
                $updates['firstname'] = $firstName;
                $updates['lastname'] = $lastName;
                $updates['ppaddress'] = $request->address;
                $updates['father_spouse_name'] = $request->father_spouse_name;
                if (!empty($updates)) {
                    DB::table('pwdpinfos')
                        ->where('id', $request->pwdpinfos_id)
                        ->update($updates);
                }
                DB::table('hc_verifier')
                    ->where('pwdpinfos_id', $request->pwdpinfos_id)
                    ->update(
                        [
                            'cnic_issuedate' => $request->cnic_issuedate
                        ]
                    );

                $updateCount = HcUpdate::where('pwdpinfos_id', $request['pwdpinfos_id'])->count();
                if ($updateCount == 0) {
                    HcUpdate::updateOrCreate(
                        [
                            'pwdpinfos_id' => $request->pwdpinfos_id,
                        ],
                        [
                            'beneficiary_status' => $request['beneficiary_status'],
                            'old_firstname' => $oldData->firstname,
                            'new_firstname' => $firstName,
                            'old_lastname' => $oldData->lastname,
                            'new_lastname' => $lastName,
                            'old_father_spouse_name' => $oldData->father_spouse_name,
                            'new_father_spouse_name' => $request->father_spouse_name,
                            'old_cnic' => $oldData->cnic,
                            'new_cnic' => $request->cnic,
                            'old_phone' => $oldData->phone,
                            'new_phone' => $request->self_phone,
                            'old_cnic_issuedate' => Carbon::createFromFormat('d-m-Y', $old_cnicissue)->format('Y-m-d'),
                            'new_cnic_issuedate' => Carbon::createFromFormat('d-m-Y', $request->cnic_issuedate)->format('Y-m-d'),
                            'old_dob' => $oldData->dob,
                            'new_dob' => $request->dob,
                            'old_gender' => $oldData->gender,
                            'new_gender' => $oldData->gender,
                            'district' => $oldData->district,
                            'tehsil' => $oldData->tehsil,
                            'old_relationship' => $oldData->relationship,
                            'new_relationship' => $oldData->relationship,
                            'old_address' => $oldData->ppaddress,
                            'new_address' => $oldData->ppaddress,
                            'campofficer_id' => $vid,
                            'created_at' => now(),
                            'updated_at' => now(),
                            'updated_by' => $vid,
                        ]
                    );
                } else {
                    $updateData = [];

                    if (($oldData->firstname) !== $request->firstname) {
                        $updateData['old_firstname'] = $oldData->firstname;
                        $updateData['new_firstname'] = $request->firstname;
                    }

                    if (($oldData->lastname) !== $request->lastname) {
                        $updateData['old_lastname'] = $oldData->lastname;
                        $updateData['new_lastname'] = $request->lastname;
                    }

                    if (($oldData->father_spouse_name) !== $request->father_spouse_name) {
                        $updateData['old_father_spouse_name'] = $oldData->father_spouse_name;
                        $updateData['new_father_spouse_name'] = $request->father_spouse_name;
                    }

                    if (($oldData->cnic) !== $request->cnic) {
                        $updateData['old_cnic'] = $oldData->cnic;
                        $updateData['new_cnic'] = $request->cnic;
                    }

                    if (($oldData->phone) !== $request->self_phone) {
                        $updateData['old_phone'] = $oldData->phone;
                        $updateData['new_phone'] = $request->self_phone;
                    }

                    if (($old_cnicissue) !== $request->cnic_issuedate) {
                        $updateData['old_cnic_issuedate'] = Carbon::createFromFormat('d-m-Y', $old_cnicissue)->format('Y-m-d');
                        $updateData['new_cnic_issuedate'] = Carbon::createFromFormat('d-m-Y', $request->cnic_issuedate)->format('Y-m-d');
                    }

                    if (($oldData->dob) !== $request->dob) {
                        $updateData['old_dob'] = $oldData->dob;
                        $updateData['new_dob'] = $request->dob;
                    }

                    $updateData['beneficiary_status'] = $request['beneficiary_status'];
                    $updateData['campofficer_id'] = $vid;
                    $updateData['old_address'] = $request->address;
                    $updateData['new_address'] = $request->address;
                    $updateData['updated_at'] = now();

                    HcUpdate::updateOrCreate(
                        [
                            'pwdpinfos_id' => $request->pwdpinfos_id,
                        ],
                        array_merge($updateData, [
                            'created_at' => now(),
                            'updated_at' => now(),
                            'updated_by' => $vid,
                        ])
                    );
                }
            }
        } else {
            $oldData = DB::table('guardians')
                ->where('pwdpinfos_id', $request->pwdpinfos_id)
                ->first();
            $oldDOB = Carbon::createFromFormat('Y-m-d', $oldData->dob);
            $currentDOB = Carbon::createFromFormat('Y-m-d', $request->dob);

            $nameParts = explode(' ', $request->name);
            $firstName = $nameParts[0];
            $lastName = count($nameParts) > 1 ? implode(' ', array_slice($nameParts, 1)) : '';

            if ($oldData) {
                $updates = [];

                if ($oldData->phoneno !== $request['guardian_phone']) {
                    $updates['phoneno'] = $request['guardian_phone'];
                }

                if ($oldData->cnic !== $request['cnic']) {
                    $updates['cnic'] = $request['cnic'];
                    $accountNo = DB::table('hc_accounts')
                        ->where('pwdpinfos_id', $request->pwdpinfos_id)
                        ->value('account_no');

                    if (!is_null($accountNo)) {
                        $latestTransactionType = DB::table('account_transactions')
                            ->where('Accountnumber', $accountNo)
                            ->orderByRaw("STR_TO_DATE(adate, '%m/%d/%Y %h:%i:%s %p') DESC")
                            ->value('transactiontype');

                        if ($latestTransactionType !== null && $latestTransactionType != 'debit') {
                            DB::table('hcbop_registrations')
                                ->where('pwdpinfos_id', $request->pwdpinfos_id)
                                ->update(['block_bop' => 1]);
                        }
                    }
                }
                if ($request->has('block_reason')) {
                    $accountNo = DB::table('hc_accounts')
                        ->where('pwdpinfos_id', $request->pwdpinfos_id)
                        ->value('account_no');

                    if (!is_null($accountNo)) {
                        $latestTransactionType = DB::table('account_transactions')
                            ->where('Accountnumber', $accountNo)
                            ->orderByRaw("STR_TO_DATE(adate, '%m/%d/%Y %h:%i:%s %p') DESC")
                            ->value('transactiontype');

                        if (!is_null($latestTransactionType) && $latestTransactionType != 'debit') {
                            DB::table('hcbop_registrations')
                                ->where('pwdpinfos_id', $request->pwdpinfos_id)
                                ->update([
                                    'block_bop' => 1,
                                    'block_reason' => $request->block_reason
                                ]);
                        }
                    }
                }
                if (!$oldDOB->equalTo($currentDOB)) {
                    $updates['dob'] = $request->dob;
                }
                $updates['firstname'] = $firstName;
                $updates['lastname'] = $lastName;
                $updates['father_spouse_name'] = $request->father_spouse_name;
                $updates['cnic_issuedate'] = $request->cnic_issuedate;
                $updates['address'] = $request->address;
                if (!empty($updates)) {
                    DB::table('guardians')
                        ->where('pwdpinfos_id', $request->pwdpinfos_id)
                        ->update($updates);
                    DB::table('guardians')
                        ->where('pwdpinfos_id', $request->pwdpinfos_id)
                        ->update([
                            'beneficiary_update' => '1',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    DB::table('guardians')
                        ->where('pwdpinfos_id', $request->pwdpinfos_id)
                        ->update([
                            'updated_by' => $vid,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                }
                $updateCount = HcUpdate::where('pwdpinfos_id', $request['pwdpinfos_id'])->count();
                if ($updateCount == 0) {
                    HcUpdate::updateOrCreate(
                        [
                            'pwdpinfos_id' => $request->pwdpinfos_id,
                        ],
                        [
                            'beneficiary_status' => $request['beneficiary_status'],
                            'old_firstname' => $oldData->firstname,
                            'new_firstname' => $firstName,
                            'old_lastname' => $oldData->lastname,
                            'new_lastname' => $lastName,
                            'old_father_spouse_name' => $oldData->father_spouse_name,
                            'new_father_spouse_name' => $request->father_spouse_name,
                            'old_cnic' => $oldData->cnic,
                            'new_cnic' => $request->cnic,
                            'old_phone' => $oldData->phoneno,
                            'new_phone' => $request->guardian_phone,
                            'old_cnic_issuedate' => Carbon::createFromFormat('d-m-Y', $oldData->cnic_issuedate)->format('Y-m-d'),
                            'new_cnic_issuedate' => Carbon::createFromFormat('d-m-Y', $request->cnic_issuedate)->format('Y-m-d'),
                            'old_dob' => $oldData->dob,
                            'new_dob' => $request->dob,
                            'old_gender' => $oldData->gender,
                            'new_gender' => $oldData->gender,
                            'district' => $oldData->district,
                            'tehsil' => $oldData->tehsil,
                            'old_relationship' => $oldData->relation,
                            'new_relationship' => $oldData->relation,
                            'old_address' => $oldData->address,
                            'new_address' => $oldData->address,
                            'campofficer_id' => $vid,
                            'created_at' => now(),
                            'updated_at' => now(),
                            'updated_by' => $vid
                        ]
                    );
                } else {
                    $updateData = [];

                    if (($oldData->firstname) !== $request->firstname) {
                        $updateData['old_firstname'] = $oldData->firstname;
                        $updateData['new_firstname'] = $request->firstname;
                    }

                    if (($oldData->lastname) !== $request->lastname) {
                        $updateData['old_lastname'] = $oldData->lastname;
                        $updateData['new_lastname'] = $request->lastname;
                    }

                    if (($oldData->father_spouse_name) !== $request->father_spouse_name) {
                        $updateData['old_father_spouse_name'] = $oldData->father_spouse_name;
                        $updateData['new_father_spouse_name'] = $request->father_spouse_name;
                    }

                    if (($oldData->cnic) !== $request->cnic) {
                        $updateData['old_cnic'] = $oldData->cnic;
                        $updateData['new_cnic'] = $request->cnic;
                    }

                    if (($oldData->phoneno) !== $request->guardian_phone) {
                        $updateData['old_phone'] = $oldData->phoneno;
                        $updateData['new_phone'] = $request->guardian_phone;
                    }

                    if (($oldData->cnic_issuedate) !== $request->cnic_issuedate) {
                        $updateData['old_cnic_issuedate'] = Carbon::createFromFormat('d-m-Y', $oldData->cnic_issuedate)->format('Y-m-d');
                        $updateData['new_cnic_issuedate'] = Carbon::createFromFormat('d-m-Y', $request->cnic_issuedate)->format('Y-m-d');
                    }

                    if (($oldData->dob) !== $request->dob) {
                        $updateData['old_dob'] = $oldData->dob;
                        $updateData['new_dob'] = $request->dob;
                    }

                    $updateData['beneficiary_status'] = $request['beneficiary_status'];
                    $updateData['campofficer_id'] = $vid;
                    $updateData['updated_at'] = now();

                    $updates['old_address'] = $request->address;
                    $updates['new_address'] = $request->address;
                    HcUpdate::updateOrCreate(
                        [
                            'pwdpinfos_id' => $request->pwdpinfos_id,
                        ],
                        array_merge($updateData,
                            ['created_at' => now(),
                                'updated_at' => now(),
                                'updated_by' => $vid])
                    );
                }
            }
        }

        return response()->json([
            'message' => 'Data Updation Successful',
            'vid' => $vid,
            'status' => 200
        ], 200);
    }

    public function getBlockReasons()
    {
        $reasons = [
            ['name' => 'Wrong CNIC', 'id' => '1'],
            ['name' => 'Unsuccessful Biometric', 'id' => '2'],
            ['name' => 'Guardian Died', 'id' => '3'],
            ['name' => 'PWD Died', 'id' => '4'],
        ];
        return response()->json([
            'reasons' => $reasons,
            'status' => 200
        ], 200);
    }

    public function handleDeceasedCase(Request $request)
    {
        $hcAccounts = DB::select("select name,trans_send from hc_accounts where pwdpinfos_id = '$request->id'")[0];
        $transSend = $hcAccounts->trans_send;
        $trans_array = explode(',', $transSend);
        $digit = (int) preg_replace('/\D/', '', end($trans_array));
        $result = $digit += 1;
        $transIssue = 't' . $result;

        DB::table('hc_accounts')
            ->where('pwdpinfos_id', $request->id)
            ->update(
                [
                    'soft_del' => 'customer is deceased'
                ]
            );
        return response()->json([
            'success' => 'Successfully updated the deceased status for' . ' ' . $hcAccounts->name,
            'status' => true
        ], 200);
    }

    public function getQuestions()
    {
        $questions = HcQuestions::get();
        $answers = HcAnswers::get();

        return response()->json([
            'questions' => $questions,
            'answers' => $answers,
            'status' => true
        ], 200);
    }

    public function getFeedbackPWD(Request $request, $id)
    {
        $hc_account = DB::table('hc_accounts')
            ->leftJoin('hc_verifier', 'hc_verifier.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->where('hc_accounts.bvs_status', '4')
            ->where('hc_verifier.verifier_id', $id)
            ->whereNotNull('hc_accounts.trans_send')
            ->whereNotIn('hc_accounts.pwdpinfos_id', function ($query) {
                $query->select('pwdpinfo_id')->from('hc_feedback');
            })
            ->select('hc_accounts.*')
            ->orderBy('hc_accounts.created_at', 'desc')
            ->get();
        return response()->json([
            'data' => $hc_account,
            'status' => true
        ], 200);
    }

    public function checkFeedbackEligibility(Request $request, $id)
    {
        $hc_account = DB::table('hc_accounts')
            ->leftJoin('hc_verifier', 'hc_verifier.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->where('hc_accounts.bvs_status', '4')
            ->where('hc_accounts.pwdpinfos_id', $id)
            ->whereNotNull('hc_accounts.trans_send')
            ->whereNotIn('hc_accounts.pwdpinfos_id', function ($query) {
                $query->select('pwdpinfo_id')->from('hc_feedback');
            })
            ->select('hc_accounts.*')
            ->get();

        return response()->json([
            'data' => $hc_account,
            'status' => !$hc_account->isEmpty()
        ], 200);
    }

    public function storeSurvey(Request $request)
    {
        $feedback = HcFeedback::create([
            'pwdpinfo_id' => $request->pwdpinfo_id,
            'A1' => $request->input('1') ?: 0,
            'A2' => $request->input('2') ?: 0,
            'A3' => $request->input('3') ?: 0,
            'A4' => $request->input('4') ?: 0,
            'A5' => $request->input('5') ?: 0,
            'remarks' => $request->remarks ?? 'Not Applicable',
            'dead' => $request->dead === 'Deceased'
                ? '1'
                : ($request->dead === 'Alive' ? '0' : null),
            'source' => 'app',
            'created_at' => now(),
        ]);

        return response()->json([
            'message' => 'Feedback saved successfully!',
            'data' => $feedback,
            'status' => true
        ], 201);
    }

    public function feedbackResults(Request $request)
    {
        $results = HcFeedback::all();
        return response()->json([
            'results' => $results,
            'status' => !$results->isEmpty()
        ], 200);
    }

    public function categoriesForAccessibility(Request $request)
    {
        $categories = BuildingCategories::whereNull('deleted_at')->get();
        $subcategories = BuildingSubCategories::whereNull('deleted_at')->get();

        return response()->json([
            'categories' => $categories,
            'subcategories' => $subcategories,
            'status' => true
        ], 200);
    }

    public function storeBuildingAssessment(Request $request)
    {
        if ($request->has('building_id')) {
            // Second time (or subsequent) POST → update
            $building = Building::updateOrCreate(
                ['id' => $request->building_id],
                $request->only([
                    'buildingname', 'buildingaddress', 'longitude', 'latitude',
                    'buildingtype', 'buildingcity', 'buildingownership', 'submitted_by',
                    'payableamount', 'remarks', 'focalperson', 'phoneno', 'cnicno'
                ])
            );
        } else {
            // First time POST → create new with payableamount = 0
            $building = Building::create(array_merge(
                $request->only([
                    'buildingname', 'buildingaddress', 'longitude', 'latitude',
                    'buildingtype', 'buildingcity', 'buildingownership', 'submitted_by',
                    'remarks', 'focalperson', 'phoneno', 'cnicno'
                ]),
                ['payableamount' => 0]
            ));
        }

        if ($request->has('factors')) {
            foreach ($request->factors as $index => $factor) {
                $imagePath = null;
                if ($request->hasFile("factors.$index.image")) {
                    $file = $request->file("factors.$index.image");
                    $fileName = uniqid($request->submitted_by . '_factor_' . $index . '_') . '.' . $file->getClientOriginalExtension();
                    $imagePath = $file->storeAs(
                        'assets/buildingassessment/pictures',
                        $fileName,
                        'public'
                    );
                }

                $building->factors()->create([
                    'factor' => $factor['factor'] ?? null,
                    'assessment' => $factor['assessment'] ?? null,
                    'fine' => $factor['fine'] ?? 0,
                    'picture' => $fileName,
                    'address' => $factor['address'] ?? null,
                    'datetime' => $factor['datetime'] ?? null,
                    'base64' => $factor['base64'] ?? null,
                ]);
            }
        }

        $buildingId = $request->building_id;

        $previousApproval = BuildingApproval::where('building_id', $buildingId)
            ->orderByDesc('approval_round')
            ->orderByDesc('id')
            ->first();

        $approvalRound = $previousApproval
            ? $previousApproval->approval_round + 1
            : 1;

        $tier1Compliant = $request->boolean('tier1_compliant');
        $tier2Compliant = $request->boolean('tier2_compliant');

        $previousRejectionReason =
            ($previousApproval &&
                    $previousApproval->status === 'rejected_re_inspection')
                ? $previousApproval->rejection_reason
                : null;

        // Round 1 generates a report; Round 2 onwards goes to the Director.
        $status = $approvalRound == 1
            ? 'report_generated'
            : 'pending';

        // Determine the approval type from compliance.
        $approvalType = ($tier1Compliant && $tier2Compliant)
            ? 'certificate'
            : 'challan';

        $approvals = BuildingApproval::create([
            'building_id' => $buildingId,
            'approval_type' => $approvalType,
            'status' => $status,
            'tier1_compliant' => $tier1Compliant,
            'tier2_compliant' => $tier2Compliant,
            'approval_round' => $approvalRound,
            'previous_rejection_reason' => $previousRejectionReason,
            // Director has not approved this submission yet.
            'approved_by' => null,
            'approved_at' => null,
            'director_remarks' => null,
            're_inspection_requested_at' => null,
        ]);

        // Map the approval status to a valid log action.
        $action = match ($status) {
            'report_generated' => 'report_generated',
            'pending' => 'submitted',
        };

        $approvalLog = BuildingApprovalLog::create([
            'building_id' => $buildingId,
            'approval_id' => $approvals->id,
            'action' => $action,
            'performed_by' => $request->submitted_by,
            'remarks' => $request->remarks,
            'previous_status' => $previousApproval
                ? $previousApproval->status
                : null,
            'new_status' => $status,
        ]);

        return response()->json([
            'status' => $building && $building->factors->isNotEmpty(),
            'message' => 'Building assessment saved successfully!',
            'data' => $building->load('factors'),
        ]);
    }

    public function getBuildingAssessmentReports(Request $request, $id)
    {
        $buildings = Building::where('submitted_by', $id)->get();
        $buildingIds = $buildings->pluck('id');
        $reports = BuildingFactor::whereIn('building_id', $buildingIds)->get();

        return response()->json([
            'buildings' => $buildings,
            'reports' => $reports,
            'status' => !$buildings->isEmpty(),
        ], 200);
    }

    public function guardianDeceasedCases(Request $request, $id = null)
    {
        $query = DB::table('hc_accounts')
            ->leftJoin('account_transactions', 'account_transactions.Accountnumber', '=', 'hc_accounts.account_no')
            ->join('hc_verifier', 'hc_verifier.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('hcboptrans_responses', 'hcboptrans_responses.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->whereNotNull('hc_accounts.account_no')
            ->whereNull('account_transactions.Accountnumber')
            ->where('hcboptrans_responses.responseCode', '!=', '200')
            ->where('hcboptrans_responses.responseMessage', 'like', '%customer is deceased%')
            ->whereIn('hc_accounts.cnic', function ($query) {
                $query
                    ->select('cnic')
                    ->from('hcbop_responses')
                    ->where('responseCode', '200');
            });
        if ($id !== null) {
            $query->where('hc_verifier.verifier_id', $id);
        }
        $accounts = $query
            ->select('hc_accounts.*')
            ->distinct()
            ->get();
        return response()->json([
            'accounts' => $accounts,
            'status' => !$accounts->isEmpty(),
        ], 200);
    }
}
