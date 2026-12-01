<?php

namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;

use Auth;

use Illuminate\Support\Facades\Validator;

use Illuminate\Support\Facades\DB;

use App\Models\Pwdpinfo;
use App\Models\Biometric;

use Illuminate\Http\Request;

use Storage;

class BiometricController extends Controller

{
    private function handleImageUpload(Request $request)
    {
        if ($request -> has('image')) {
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
            
        
            $image                 = $request->device_image;
            $image                 = str_replace('data:image/png;base64,', '', $image);
            $image                 = str_replace(' ', '+', $image);
            $dName                 = time() . '_' . $request->pwdpinfos_id .'_device'. '.png';

            file_put_contents(public_path('assets/hc/verifier/biometrics/device/'.$dName), base64_decode($image));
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


     public function store(Request $request)
    {
        $rules = [
            'pwdpinfos_id' => 'required|string',
            'signature' => '',
            'publickey' => '',
            'payload' => '',
            'image'=> 'required',
            'relation' => '',
            'remarks' => '',
            'biometric_belongs' => '',
            'device_image' => '',
            'biometric_from' => ''
        ];
    
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {

            return response()->json($validator->errors(), 422);

        }
        return response()->json(
            [
                'success' => 'Kindly Update Your Mobile Application From Google PlayStore...!',
                'message' => 'Kindly Update Your Mobile Application From Google PlayStore...!',
                'verifier' => $request->all(),
                'status' => 200
            ],
            200
        );
        try {

            $biometric = Biometric::updateOrCreate(
                ['pwdpinfos_id' => $request->pwdpinfos_id],
                [
                    'signature' => $request->signature,
                    'publickey' => $request->publickey,
                    'payload' => $request->payload,
                    'biometric_belongs' => $request->biometric_belongs,
                    'remarks' => $request->biometric_belongs === 'guardian' ? $request->remarks : null,
                    'relation' => $request->biometric_belongs === 'guardian' ? $request->relation : null,
                    'image' => $this->handleImageUpload($request),
                    'device_image' => $request->biometric_from === 'device' ? $this->handleImageUploadDevice($request) : null,
                    'biometric_from' =>  $request->biometric_from
                   
                ]
            );
 
         

            return response()->json(['message' => 'Biometric data created successfully', 'data' => $biometric, 'status' => '200'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to create biometric data', 'details' => $e->getMessage(), 'status' => '500'], 500);
        }
    }
    
   

}