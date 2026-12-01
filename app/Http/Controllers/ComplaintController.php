<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;

class ComplaintController extends Controller
{
    public function OpenComplaint(Request $request)
    {
        return view('complain.opencomplaint');
    }
    public function StoreOpenComplaint(Request $request)
    {
        $date           = Carbon::now()->format('Y-m-d');
        $file           = $request->file('complaint_video');
        $base64Data     = base64_encode(File::get($file));

        $validatedData = $request->validate([
            'cnic' => '',
            'complaint_details' => '',
            'phoneno' => '',
            'complaint_audio' => '',
            'complain_pic' => '',
            'complaint_video' => 'image|mimes:jpeg,jpg,png,gif',
        ]);
        $dataForAPI = [
            'users_id' => '1',
            'category' => '2',
            'subcategory' => '22',
            'complaint_type' => 'Complaint',
            'district' => '',
            'noc' => '',
            'cnic' => $validatedData['cnic'],
            'phoneno' => $validatedData['phoneno'],
            'complaint_details' => $validatedData['complaint_details'],
            'complaint_audio' => $validatedData['complaint_audio'],
            'complaint_pic' => $validatedData['complain_pic'],
            'complaint_video' => $base64Data,
            'complaint_type' => 'Complaint',
            'req_date' => $date,
            'status' => NULL,
            'source' => '1',
            'app_data' => 'pwd-web-LoginIssue',
            'regdt' => $request->regdt,
            'regd' => $request->regd,
            'regb' => $request->regb,
            'regn' => $request->regn,
        ];
        $response = Http::post('https://complaint-swbm-mis.punjab.gov.pk/api/getwebcomplainsloginIssue', $dataForAPI);
        if ($response->successful()) {
                return redirect('/login')->with('success', 'Complaint Submitted Successfully.');
        } else {
            $errorMessage = $response->body();
            return redirect()->back()->with('error', $errorMessage);
        }
    }
}
