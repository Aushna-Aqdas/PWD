<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Http;
use App\Models\Bdistrict;
use App\Models\Pwdpinfo;
use App\Models\User;
use Carbon\Carbon;

class FocalPersonController extends Controller
{
    protected function sendFailedLoginResponse(Request $request)
    {
        throw ValidationException::withMessages([
            $this->username() => [trans('auth.failed')],
        ])->redirect()->back();
    }

    public function index(Request $request)
    {
        return view('AssessmentB.ABdashboard');
    }

    public function get_cms_subcategory_by_category(Request $request)
    {
        $client = new \GuzzleHttp\Client();
        $category_id = $request->category_id;
        $subcat = $client->request('GET', 'https://complaint-swbm-mis.punjab.gov.pk/api/subcategoryByCat/' . $category_id, [
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ],
        ]);
        $pwds2 = json_decode($subcat->getBody());
        $data['subcategory'] = $pwds2->subcategory;
        return response()->json($data);
    }

    public function complaint()
    {
        $client = new \GuzzleHttp\Client();
        $cat = $client->request('GET', 'https://complaint-swbm-mis.punjab.gov.pk/api/category',  [
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ],
        ]);
        $pwds = json_decode($cat->getBody());
        $category = $pwds->category;
        $subcat = $client->request('GET', 'https://complaint-swbm-mis.punjab.gov.pk/api/subcategory',  [
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ],
        ]);
        $pwds2 = json_decode($subcat->getBody());
        $subcategory = $pwds2->subcategory;
        $districts = Bdistrict::select('id', 'name')->get();
        return view('complain.complaint', compact('category', 'subcategory', 'districts'));
    }

    public function complaintStatus($userId)
    {
        $cnic = User::where('id', $userId)->pluck('cnic')->first();
        $crms = User::where('id', $userId)->pluck('crms')->first();
        if (($crms == null && $cnic != null) || ($crms != null && $cnic != null)) {
            $cnic = $cnic;
        } else if ($crms != null && $cnic = null) {
            $cnic = $crms;
        }

        $complaintDetailsResponse = Http::get("https://complaint-swbm-mis.punjab.gov.pk/api/pwdcomplaintdetails/{$cnic}");
        $complaintDetails = $complaintDetailsResponse->json();

        $totalCountResponse = Http::get("https://complaint-swbm-mis.punjab.gov.pk/api/pwdtotaltComplaint/{$cnic}");
        $totalCount = $totalCountResponse->json();
        $totalCount = $totalCount[0]['totalcomplaints'] ?? 0;
        $pendingCount = 0;
        $resolvedCount = 0;

        if (is_array($complaintDetails)) {
            $statusCounts = array_count_values(array_map(function ($detail) {
                return $detail['status'] === 'resolved' ? 'resolved' : 'pending';
            }, $complaintDetails));

            $pendingCount = $statusCounts['pending'] ?? 0;
            $resolvedCount = $statusCounts['resolved'] ?? 0;
        } else {
            $complaintDetails = [];
        }

        return view('complain.complaintStatus', compact('complaintDetails', 'totalCount', 'pendingCount', 'resolvedCount', 'cnic'));
    }

    public function complaintStore(Request $request)
    {
        // dd($request);
        $validatedData = $request->validate([
            'category' => 'required',
            'subcategory' => 'required',
            'districts' => 'required',
            'cnic' => 'required',
            'phoneno' => 'required',
            'complaint_details' => 'required',
            'complaint_audio' => '',
            'complain_pic' => '',
            'complaint_video' => '',
        ]);
        $date                         = Carbon::now()->format('Y-m-d');
        if ($request->file('complaint_video')) {
            $file = $request->file('complaint_video');
            $base64Data = base64_encode(File::get($file));
        } else {
            $base64Data = null;
        }

        $dataForAPI = [
            'user_id' => auth()->user()->id,
            'category' => $validatedData['category'],
            'subcategory' => $validatedData['subcategory'],
            'districts' => $validatedData['districts'],
            'cnic' => $validatedData['cnic'],
            'phoneno' => $validatedData['phoneno'],
            'complaint_details' => $validatedData['complaint_details'],
            'complaint_audio' => $validatedData['complaint_audio'],
            'complaint_pic' => $validatedData['complain_pic'],
            'complaint_video' => $base64Data,
            'complaint_type' => 'Complaint',
            'noc' => null,
            'system' => null,
            'req_date' => $date,
            'status' => null,
            'source' => '1',
        ];
        // dd($dataForAPI);
        $response = Http::post('https://complaint-swbm-mis.punjab.gov.pk/api/webcomplains', $dataForAPI);
        if ($response->successful()) {
            $response = $response->body();
            if (auth()->user()->hasrole('FocalPerson')) {
                return redirect('/focalperson/dashboard');
            } elseif (auth()->user()->hasrole('user')) {
                if ($request->url() == "https://dpmis.punjab.gov.pk/appointment/create") {
                    return redirect('/appointment/create')->with('status', 'Your complaint is forwarded successfully...!');
                } else {
                    return redirect('/dashboard');
                }
            }
        } else {
            return back()->with('error', 'API request failed');
        }
    }


    public function publicComplaint()
    {
        $client = new \GuzzleHttp\Client();
        $cat = $client->request('GET', 'https://complaint-swbm-mis.punjab.gov.pk/api/category', [
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ],
        ]);
        $pwds = json_decode($cat->getBody());
        $category = $pwds->category;
        $subcat = $client->request('GET', 'https://complaint-swbm-mis.punjab.gov.pk/api/subcategory', [
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ],
        ]);
        $pwds2 = json_decode($subcat->getBody());
        $subcategory = $pwds2->subcategory;
        $districts = Bdistrict::select('id', 'name')->get();
        return view('complain.component.publicComplaint', compact('category', 'subcategory', 'districts'));
    }

    public function publicComplaintStore(Request $request)
    {
        $validatedData = $request->validate([
            'category' => 'required',
            'subcategory' => 'required',
            'districts' => 'required',
            'cnic' => 'required',
            'phoneno' => 'required',
            'complaint_details' => 'required',
            'complaint_audio' => '',
            'complain_pic' => '',
            'complaint_video' => '',
        ]);

        $date = Carbon::now()->format('Y-m-d');
        if ($request->file('complaint_video')) {
            $file = $request->file('complaint_video');
            $base64Data = base64_encode(File::get($file));
        } else {
            $base64Data = null;
        }

        $dataForAPI = [
            'category' => $validatedData['category'],
            'subcategory' => $validatedData['subcategory'],
            'districts' => $validatedData['districts'],
            'cnic' => $validatedData['cnic'],
            'phoneno' => $validatedData['phoneno'],
            'complaint_details' => $validatedData['complaint_details'],
            'complaint_audio' => $validatedData['complaint_audio'],
            'complaint_pic' => $validatedData['complain_pic'],
            'complaint_video' => $base64Data,
            'complaint_type' => 'Complaint',
            'noc' => null,
            'system' => null,
            'req_date' => $date,
            'status' => null,
            'source' => '1',
        ];

        $response = Http::post('https://complaint-swbm-mis.punjab.gov.pk/api/webcomplains', $dataForAPI);
        if ($response->successful()) {
return redirect('/himmatcard-verification')->with('status', 'Your complaint has been submitted successfully!');
        } else {
            return back()->with('error', 'API request failed');
        }
    }

}
