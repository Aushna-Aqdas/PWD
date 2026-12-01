<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use App\Models\Bdistrict;
use App\Models\Guardian;
use Carbon\Carbon;
use DB;
use Auth;

use Illuminate\Http\Request;

class ADWCController extends Controller
{
    public function adwcdashboard()
    {
        return view('campofficer.adwcdashboard');
    }

    public function adwcddapplications(Request $request)
{
    $authUser = auth()->user()->id;

    $data = DB::connection('mysql11')->table('applicants')
        ->join('users', 'users.id', '=', 'applicants.user_id')
        ->join('districts', 'users.district', '=', 'districts.id')
        ->join('tehsils', 'users.tehsil', '=', 'tehsils.id')
        ->select(
            'applicants.name',
            'applicants.cnic',
            'applicants.phone',
            'districts.name as district_name',
            'tehsils.name as tehsil_name',
            'applicants.id as applicant_id'
        )
        ->where('applicants.swoid', '=', $authUser)
        ->get();

    return view('campofficer.adwcddapplications', compact('data'));
}





    public function AssessmentForm(Request $request, $id)
    {
        $user = DB::connection('mysql11')->table('users')
            ->leftJoin('applicants', 'users.id', '=', 'applicants.user_id')
            ->where('applicants.id', $id)
            ->select(
                'users.id',
                'users.cnic',
                'users.name',
                'users.phone',
                'applicants.applicant_pic',
                'applicants.residential_address',
                'applicants.permanent_address',
                'applicants.height',
                'applicants.weight',
                'applicants.pcrdp_no'
            )
            ->first();

        return view('campofficer.adwcassessmentform', compact('user', 'id'));
    }

    public function assessmentstore(Request $request, $id)
    {
        $cnic = $request->cnic;
        $request->validate([
            'applicant_pic' => 'required|image|mimes:jpg,jpeg,png|mimetypes:image/jpeg,image/png|max:2048',
            'name' => 'required|string|max:255',
            'cnic' => [
                'required',
                function ($attribute, $value, $fail) use ($cnic) {
                    // Specify the custom database connection for the query
                    $exists = DB::connection('mysql11')
                        ->table('ad_verifies')
                        ->where('cnic', $cnic) // Exclude the current record
                        ->exists();

                    if ($exists) {
                        $fail('The :attribute has already been taken.');
                    }
                },
            ],
            'cnic_issue_date' => 'required|date',
            'phone' => 'required',
            'permanent_address' => 'required|string',
            'residential_address' => 'required|string',
            'weight' => 'required|numeric',
            'height' => 'required|numeric',
            'eligibility' => 'required',
        ]);

        if ($request->eligibilty == 'eligible') {
            $request->validate([
                'guardian_name' => 'required|string|max:255',
                'guardian_cnic' => 'required|string|unique',
                'guardian_cnic_issue_date' => 'required|date',
                'guazrdian_phone' => 'required',
                'guardian_district' => 'required',
                'guardian_tehsil' => 'required|string',
            ]);
        }


        if ($request->file('applicant_pic')) {
            $fileName = time() . '_' . $request->cnic . '.' . $request->file('applicant_pic')->getClientOriginalExtension();
            $applicantPic = $request->file('applicant_pic');

            $base64ApplicantPic = 'data:image/png;base64,' . base64_encode(file_get_contents($applicantPic));
            $base64['applicant_pic'] = $fileName;
            $base64['base64applicant_pic'] = $base64ApplicantPic;

            $response = Http::post('https://adwc.punjab.gov.pk/api/adwc-verification-image', $base64);
        }




        $adVerify = DB::connection('mysql11')->table('ad_verifies')
            ->insert([
                'applicant_id' => $id,
                'applicant_pic' => $fileName ?? null,

                'name' => $request->name,
                'cnic' => $request->cnic,
                'cnic_issue_date' => $request->cnic_issue_date,
                'phone_no' => $request->phone,
                'permanent_address' => $request->permanent_address,
                'postal_address' => $request->residential_address,
                'weight' => $request->weight,
                'height' => $request->height,
                'guardian_name' => $request->guardian_name,
                'guardian_cnic' => $request->guardian_cnic,
                'guardian_cnic_issue_date' => $request->guardian_cnic_issue_date,
                'guardian_phone_no' => $request->guardian_phone_no,
                'guardian_district' => $request->guardian_district,
                'guardian_tehsil' => $request->guardian_tehsil,
                'verified_by_AD' => $request->status
            ]);

        DB::connection('mysql11')->table('users')
            ->where('id', $request->user_id)
            ->update([
                'name' => $request->name,
                'cnic' => $request->cnic,
                'phone' => $request->phone,
            ]);

        DB::connection('mysql11')->table('applicants')
            ->where('id', $id)
            ->update([
                'name' => $request->name,
                'cnic' => $request->cnic,
                'phone' => $request->phone,
                'applicant_pic' => $request->applicant_pic,
                'residential_address' => $request->residential_address,
                'permanent_address' => $request->permanent_address,
                'height' => $request->height,
                'weight' => $request->weight,
            ]);


        return redirect()->route('campofficer.adwcddapplications')->with('success', 'Record successfully saved.');
    }
    public function acceptedApplications()
    {
        $authUser = auth()->user()->id;
        $applications = DB::connection('mysql11')
            ->table('ad_verifies')
            ->join('applicants', 'ad_verifies.applicant_id', '=', 'applicants.id')
            ->join('tehsils', 'applicants.tehsil', '=', 'tehsils.id')
            ->join('districts', 'applicants.district', '=', 'districts.id')
            ->where('ad_verifies.verified_by_AD', 'Yes')
            ->where('applicants.swoid', '=', $authUser)
            ->select('applicants.name', 'applicants.cnic', 'applicants.phone', 'tehsils.name as tehsil_name', 'districts.name as district_name')
            ->paginate(10);

        return view('campofficer.adwcAcceptedApplications', compact('applications'));
    }


    public function rejectedApplications()
    {
        $authUser = auth()->user()->id;
        $applications = DB::connection('mysql11')
            ->table('ad_verifies')
            ->join('applicants', 'ad_verifies.applicant_id', '=', 'applicants.id')
            ->join('tehsils', 'applicants.tehsil', '=', 'tehsils.id')
            ->join('districts', 'applicants.district', '=', 'districts.id')
            ->where('ad_verifies.verified_by_AD', 'No')
            ->where('applicants.swoid', '=', $authUser)
            ->select('applicants.name', 'applicants.cnic', 'applicants.phone', 'tehsils.name as tehsil_name', 'districts.name as district_name')
            ->paginate(10);

        return view('campofficer.adwcRejectedApplications', compact('applications'));
    }
}
