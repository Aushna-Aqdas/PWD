<?php

namespace App\Http\Controllers;

use App\Models\Applicants;
use App\Models\ADVerify;
use App\Models\Role;
use App\Models\roles;
use App\Models\User;
use App\Models\Device;
use App\Models\Province;
use App\Models\Division;
use App\Models\District;
use App\Models\GuardianInfo;
use App\Models\Tehsil;
use App\Models\Uniname;
use App\Models\degreename;
use App\Models\ParentDevice;
use App\Models\devices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;


class UserFormController extends Controller
{


    public function disable(Request $request)
    {
        $data = $request->all();

        // Define API URL and headers
        $url = 'https://dpmis.punjab.gov.pk/api/wccm/verification';
        $headers = [
            'secret' => 'pwdreg',
        ];

        $formData = [];

        // Prepare form data based on input
        if (!empty($data['cnic'])) {
            $formData = [
                'cnic' => $data['cnic']
            ];
        } else if (!empty($data['crms'])) {
            $formData = [
                'crms' => $data['crms']
            ];
        } else if (!empty($data['regdt'])) {
            $formData = [
                'regdt' => $data['regdt'],
                'regd' => $data['regd'],
                'regb' => $data['regb'],
                'regn' => $data['regn']
            ];
        }

        // Make API request
        $response = Http::withHeaders($headers)
            ->withoutVerifying()
            ->timeout(60)
            ->post($url, $formData);

        // Check if response was successful
        if ($response->successful()) {
            $result = $response->json();
            $pwdpinfos = $result['pwdpinfos'] ?? [];

            // If no data found in the API response
            if (empty($pwdpinfos)) {
                return redirect()->back()->with('error', 'You are not in the system.');
            }
            $uninames = DB::table('uninames')->get();
            $degreenames = DB::table('degreenames')->get();
            $parent_devices = DB::table('parent_devices')->get();
            $check_applicant_cnic = DB::table('applicants')
                ->where('cnic', $data['cnic'] ?? null)
                ->count();

            $check_applicant_crms = DB::table('applicants')
                ->where('cnic', $data['crms'] ?? null)
                ->count();

            $check_applicant_pcrdp_no = DB::table('applicants')
                ->where('pcrdp_no', $pwdpinfos[0]['regnum'] ?? null)
                ->count();

            // Check conditions separately
            if ($check_applicant_cnic > 0) {
                return redirect()->back()->with('error', 'You are already registered in the system with this CNIC. Please login to your account.');
            } elseif ($check_applicant_crms > 0) {
                return redirect()->back()->with('error', 'You are already registered in the system with this CRMS. Please login to your account.');
            } elseif ($check_applicant_pcrdp_no > 0) {
                return redirect()->back()->with('error', 'You are already registered in the system with this PCRDP number. Please login to your account.');
            }

            $applicant = Applicants::find(1);
            $guardian = GuardianInfo::where('applicant_id', $applicant->id)->first();

            return view('Applicants.disable', [ // Update with your actual view path
                'pwdpinfos' => $pwdpinfos,
                'nonRegPwdTypeOfd' => $request->input('typeofd'),
                'nonRegPwdCauseOfd' => $request->input('causeofd'),
                'nonRegPwdNatureOfd' => $request->input('natureofd'),
                'uninames' => $uninames,
                'degreenames' => $degreenames,
                'parent_devices' => $parent_devices,
                'guardian' => $guardian,
            ]);
        } else {
            // If the API call fails, handle error
            return redirect()->back()->with('error', 'You are not registered as Disabled at DPMIS (Disabled Persons Management Information System).');
        }
    }




    public function editApplication(Request $request)
    {
        $userId = auth()->id();

        if (!$userId) {
            return redirect()->route('login')->with('error', 'You need to be logged in to edit your application.');
        }

        $applicantData = Applicants::where('user_id', $userId)->firstOrFail();

        $types = DB::connection('mysql2')->table('types')->get();
        $causes = DB::connection('mysql2')->table('causes')->get();
        $nature = DB::connection('mysql2')->table('natures')->get();

        $provinces = Province::all();
        $divisions = Division::all();
        $districts = District::all();
        $tehsils = Tehsil::all();
        $uninames = Uniname::all();
        $degreenames = degreename::all();
        $parent_devices = ParentDevice::all();
        $deviceTypes = Device::all();
        $mobilityOptions = [
            ['id' => 'Requires full-time assistance (e.g., wheelchair user)', 'name' => 'Requires full-time assistance (e.g., wheelchair user)'],
            ['id' => 'Partial assistance', 'name' => 'Partial assistance'],
            ['id' => 'No mobility issues', 'name' => 'No mobility issues']
        ];


        return view('Applicants.edit_application', compact(
            'applicantData',
            'types',
            'causes',
            'nature',
            'provinces',
            'divisions',
            'districts',
            'tehsils',
            'uninames',
            'degreenames',
            'parent_devices',
            'deviceTypes',
            'mobilityOptions'
        ));
    }


    // Update the application details
    public function updateApplication(Request $request)
    {
        $userId = auth()->id(); // Get the authenticated user's ID
        $applicantData = Applicants::where('user_id', $userId)->first();

        if (!$applicantData) {
            return redirect()->route('Applicants.edit_application')->with('error', 'No application found for your account.');
        }

        // Validate and update the data
        $request->validate([
            'name' => 'required|string|max:255',
            'father_spouse_name' => 'nullable|string|max:255',
            'gender' => 'nullable|string|max:255',
            'cnic' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|string|email|max:255',
        ]);

        // Update the applicant's data
        $applicantData->update($request->all());

        return redirect()->route('application.edit')->with('success', 'Application updated successfully!');
    }




    public function create(Request $request)
    {

        // Validate and create user data
        $userTableData = $request->validate([
            'name'      => 'required|string',
            'cnic'      => 'required|string',
            'email'     => 'required|string',
            'phone'     => 'required|string',
            'dob'       => 'required|string',
            'province'  => 'required|string',
            'division'  => 'required|string',
            'district'  => 'required|string',
            'tehsil'    => 'required|string',
            'password'  => 'required|string',
        ]);

        $cnicExistsInUsers  = User::where('cnic', $userTableData['cnic'])->exists();
        $emailExistsInUsers = User::where('email', $userTableData['email'])->exists();
        if ($cnicExistsInUsers || $emailExistsInUsers) {

            $emailExistsInApplicants = Applicants::where('email', $userTableData['email'])->exists();
            if ($emailExistsInApplicants) {

                return redirect('/')->with('success', 'You are already registered and your applications is submitted already. Kindly Login to see your application status !');
            } else {

                $user =  User::where('cnic', $userTableData['cnic'])->first();

                $datafiles = $request->validate([


                ]);
                // dd($request->all());
                $datafiles['user_id'] = $user->id;
                $datafiles['appdata'] = '0';

                if ($request->hasFile('applicant_pic')) {
                    $fileName = rand(1, 10) . time() . '_' . $request->file('applicant_pic')->getClientOriginalName();
                    $datafiles['applicant_pic'] = $fileName;
                    $request->file('applicant_pic')->move(public_path('/upload/applicants/profileimg'), $fileName);
                }
                if ($request->hasFile('experienceLetter')) {
                    $fileName = rand(1, 10) . time() . '_' . $request->file('experienceLetter')->getClientOriginalName();
                    $datafiles['experienceLetter'] = $fileName;
                    $request->file('experienceLetter')->move(public_path('/upload/applicants/experiencedocs'), $fileName);
                }
                if ($request->hasFile('attestedAttachment')) {
                    $fileName = rand(1, 10) . time() . '_' . $request->file('attestedAttachment')->getClientOriginalName();
                    $datafiles['attestedAttachment'] = $fileName;
                    $request->file('attestedAttachment')->move(public_path('/upload/applicants/educationdocs'), $fileName);
                }
                Applicants::updateOrCreate(
                    [
                        'cnic' => $datafiles['cnic'],
                        'phone' => $datafiles['phone']
                    ],
                    $datafiles
                );

                return redirect('/')->with('success', 'Applicant information saved successfully.');
            }
        } else {
            $userTableData['password'] = bcrypt($userTableData['password']);


            $role = roles::where('name', 'User')->first();
            if ($role) {
                $userTableData['role'] = $role->id;
                $userTableData['appdata'] = '0';
                $user = User::create($userTableData);
                $user =  User::where('cnic', $userTableData['cnic'])->first();
            } else {
                throw new \Exception("Role 'User' not found.");
            }
            // Validate applicant data
            $datafiles = $request->validate([
                'name'                      => 'nullable|string',
                'father_spouse_name'        => 'nullable|string',
                'gender'                    => 'nullable|string',
                'cnic'                      => 'required|string',
                'phone'                     => 'nullable|string',
                'email'                     => 'required|email|unique:applicants',
                'dob'                       => 'nullable|string',
                'province'                  => 'nullable|string',
                'division'                  => 'nullable|string',
                'district'                  => 'nullable|string',
                'tehsil'                    => 'nullable|string',
                'residential_address'       => 'nullable|string',
                'permanent_address'         => 'nullable|string',
                'pcrdp_no'                  => 'nullable|string|nullable',
                'typeofd'                   => 'nullable|string',
                'causeofd'                  => 'nullable|string',
                'natureofd'                 => 'nullable|string',
                'mobility'                  => 'nullable|string',
                'parent_device'             => 'nullable|string',
                'device'                    => 'nullable|string',
                'occupationStatus'          => 'nullable|string',
                'firmName'                  => 'nullable|string|max:255',
                'jobDesignation'            => 'nullable|string|max:255',
                'uniName'                   => 'nullable|string|max:255',
                'degreeName'                => 'nullable|string|max:255',
                'Address'                   => 'nullable|string',
                'delivery'                  => 'nullable|string',
                'weight'                    => 'nullable|string',
                'height'                    => 'nullable|string',
                'OTP'                       => 'nullable|string',
                'applicant_pic'             => 'nullable|file|mimes:pdf,jpg,jpeg,png',
                'experienceLetter'          => 'nullable|file|mimes:pdf,jpg,jpeg,png',
                'attestedAttachment'        => 'nullable|file|mimes:pdf,jpg,jpeg,png',
                'cnicfront'                 => 'nullable|file|mimes:pdf,jpg,jpeg,png',
                'cnicback'                  => 'nullable|file|mimes:pdf,jpg,jpeg,png',
                'bform'                     => 'nullable|file|mimes:pdf,jpg,jpeg,png',

            ]);
            $datafiles['user_id'] = $user->id;
            $datafiles['appdata'] = '0';

            if ($request->hasFile('applicant_pic')) {
                $fileName = rand(1, 10) . '_' . $request->cnic  . '_' . $request->file('applicant_pic')->getClientOriginalName();
                $datafiles['applicant_pic'] = $fileName;
                $request->file('applicant_pic')->move(public_path('/upload/applicants/profileimg'), $fileName);
            }
            if ($request->hasFile('experienceLetter')) {
                $fileName = rand(1, 10) . '_' . $request->cnic  . '_' . $request->file('experienceLetter')->getClientOriginalName();
                $datafiles['experienceLetter'] = $fileName;
                $request->file('experienceLetter')->move(public_path('/upload/applicants/experiencedocs'), $fileName);
            }
            if ($request->hasFile('attestedAttachment')) {
                $fileName = rand(1, 10) . '_' . $request->cnic . '_' . $request->file('attestedAttachment')->getClientOriginalName();
                $datafiles['attestedAttachment'] = $fileName;
                $request->file('attestedAttachment')->move(public_path('/upload/applicants/educationdocs'), $fileName);
            }
            if ($request->hasFile('cnicfront')) {
                $fileName = rand(1, 10) . '_' . $request->cnic  . '_' . $request->file('cnicfront')->getClientOriginalName();
                $datafiles['cnicfront'] = $fileName;
                $request->file('cnicfront')->move(public_path('/upload/applicants/cnicfront'), $fileName);
            }
            if ($request->hasFile('cnicback')) {
                $fileName = rand(1, 10) . '_' . $request->cnic . '_' . $request->file('cnicback')->getClientOriginalName();
                $datafiles['cnicback'] = $fileName;
                $request->file('cnicback')->move(public_path('/upload/applicants/cnicback'), $fileName);
            }
            if ($request->hasFile('bform')) {
                $fileName = rand(1, 10) . '_' . $request->cnic . '_' . $request->file('bform')->getClientOriginalName();
                $datafiles['bform'] = $fileName;
                $request->file('bform')->move(public_path('/upload/applicants/bform'), $fileName);
            }

            $applicant = Applicants::updateOrCreate(
                ['cnic' => $datafiles['cnic'], 'phone' => $datafiles['phone']],
                $datafiles
            );

            // Validate guardian data
            $guardianData = $request->validate([
                'guardian_name'          => 'required|string',
                'guardian_relationship'  => 'required|string',
                'guardian_phone'         => 'required|string',
                'guardian_cnic'          => 'required|string',
                'guardian_email'         => 'nullable|email',
            ]);

            $guardianData['applicant_id'] = $applicant->id;
            GuardianInfo::create([
                'applicant_id' => $applicant->id,
                'name' =>   $guardianData['guardian_name'],
                'email' =>    $guardianData['guardian_email'],
                'cnic' =>    $guardianData['guardian_cnic'],
                'phone' =>    $guardianData['guardian_phone'],
                'relationship' =>    $guardianData['guardian_relationship'],
            ]);
            return redirect('/')->with('success', 'Applicant and Guardian information saved successfully.');
        }
    }


    public function regForm(Request $request)
    {

        // Fetch necessary data
        $uninames       = DB::table('uninames')->get();
        $degreenames    = DB::table('degreenames')->get();
        $parent_devices = DB::table('parent_devices')->get();

        // Fetch the applicant and guardian details (if needed)
        $applicant = Applicants::find(1);
        $guardian = GuardianInfo::where('applicant_id', $applicant->id)->first(); // Adjust as per your logic

        return view('Applicants/ApplicantRegform', [
            'uninames' => $uninames,
            'degreenames' => $degreenames,
            'parent_devices' => $parent_devices,
            'applicant' => $applicant,
            'guardian' => $guardian,
        ]);
    }


    public function CheckCnic($cnic)
    {

        $cnicData = DB::select('SELECT * FROM applicants WHERE cnic = ?', [$cnic]);
        return response()->json($cnicData);
    }

    public function devices($id)
    {
        $devices = DB::select('Select * from assistivedevices where type_id=?', [$id]);
        return response()->json($devices);
    }


    public function getVerificationView(Request $request)
    {
        $data = $request->all();


        if ($request->input('verification_token') == $request->input('verification') && $request->input('_token')) {
            Session::put('allowed_to_access_verification', true);
        }

        if (!Session::get('allowed_to_access_verification')) {
            return redirect('/')->with('error', 'Complete All the steps to proceed forward');
        }
        Session::forget('allowed_to_access_verification');


        return view('Applicants.VerificationForm', compact('data'));
    }



    //   API  dropdowns
    public function showPage()
    {
        return view('main.welcome');
    }

    public function fetchApiData()
    {
        $response = Http::withHeaders([
            'secret' => 'pwdreg',
        ])->get('https://dpmis.punjab.gov.pk/api/pwdapp/getdocformtypes');

        return $response->json();
    }

    public function fetchCauseOfDisabilityData($typeId)
    {
        try {
            $response = Http::withHeaders([
                'secret' => 'pwdreg',
            ])->get("https://dpmis.punjab.gov.pk/api/pwdapp/getdocformcauses/{$typeId}");

            return response()->json($response->json(), 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getDevicesByParent(Request $request, $id)
    {
        try {
            // Fetch devices by parent device ID
            $devices = Device::where('parent_device', $id)->get();
            return response()->json($devices);
        } catch (\Exception $e) {
            // Log the error and return a response
            \Log::error('Error fetching devices: ' . $e->getMessage());
            return response()->json(['message' => 'Error fetching devices'], 500);
        }
    }



    public function fetchNatureOfDisabilityData($typeId)
    {
        try {
            $response = Http::withHeaders([
                'secret' => 'pwdreg'
            ])->get("https://dpmis.punjab.gov.pk/api/pwdapp/getdocformnatures/{$typeId}");

            return response()->json([
                'success' => 'Getting Docform Natures',
                'status' => 200,
                'natures' => $response->json()['natures'] ?? []
            ])->header('Access-Control-Allow-Origin', '*');
        } catch (\Exception $e) {
            return response()->json([
                'success' => 'Failed to get Docform Natures',
                'status' => 500,
                'error' => $e->getMessage()
            ])->header('Access-Control-Allow-Origin', '*');
        }
    }

    public function fetchDevices(Request $request)
    {
        $parentId = $request->input('id'); // Get parent ID from request
        $devices = Device::where('parent_id', $parentId)->get(); // Adjust according to your DB structure

        return response()->json($devices);
    }




    public function showStats()
    {
        $currentDate = now();

        // Individual counts
        $seniorCitizensCount = Applicants::whereNull('pcrdp_no')
            ->whereRaw("TIMESTAMPDIFF(YEAR, dob, ?) > 60", [$currentDate])
            ->count();

        $pwdsCount = Applicants::whereNotNull('pcrdp_no')->count();
        $generalCount = Applicants::whereNull('pcrdp_no')
            ->whereRaw("TIMESTAMPDIFF(YEAR, dob, ?) < 60", [$currentDate])
            ->count();

        $wheelchairCount = Applicants::where('parent_device', '1')->count();
        $hearingaidCount = Applicants::where('parent_device', '2')->count();
        $prostheticsCount = Applicants::where('parent_device', '4')->count();
        $othersCount = Applicants::where('parent_device', '3')->count();

        // Total counts
        $totalApplicationsCount = $seniorCitizensCount + $pwdsCount + $generalCount;
        $totalDevicesCount = $wheelchairCount + $hearingaidCount + $prostheticsCount + $othersCount;

        // Prepare data for the graph showing all districts and devices
        $districts = District::whereNotIn('name', ['Sindh', 'GB', 'KPK', 'Balochistan', 'AJK','SUKKUR','Islamabad']) // Exclude specific districts
                             ->orderBy('name') // Order districts alphabetically
                             ->get();

        $deviceCounts = [
            'wheelchair' => Applicants::where('parent_device', '1')->count(),
            'hearingaid' => Applicants::where('parent_device', '2')->count(),
            'prosthetics' => Applicants::where('parent_device', '4')->count(),
            'others' => Applicants::where('parent_device', '3')->count()
        ];

        // Prepare the district and device data for the chart
        $districtData = [];
        foreach ($districts as $district) {
            $districtData[] = [
                'district' => $district->name,
                'wheelchair' => Applicants::where('district', $district->id)->where('parent_device', '1')->count(),
                'hearingaid' => Applicants::where('district', $district->id)->where('parent_device', '2')->count(),
                'prosthetics' => Applicants::where('district', $district->id)->where('parent_device', '4')->count(),
                'others' => Applicants::where('district', $district->id)->where('parent_device', '3')->count(),
                'senior_citizens' => Applicants::where('district', $district->id)
                    ->whereNull('pcrdp_no')
                    ->whereRaw("TIMESTAMPDIFF(YEAR, dob, ?) > 60", [$currentDate])
                    ->count(),
                'pwds' => Applicants::where('district', $district->id)
                    ->whereNotNull('pcrdp_no')
                    ->count(),
                'general' => Applicants::where('district', $district->id)
                    ->whereNull('pcrdp_no')
                    ->whereRaw("TIMESTAMPDIFF(YEAR, dob, ?) < 60", [$currentDate])
                    ->count(),
            ];
        }

        return view('Stats.showStats', compact(
            'seniorCitizensCount',
            'pwdsCount',
            'generalCount',
            'wheelchairCount',
            'hearingaidCount',
            'prostheticsCount',
            'othersCount',
            'totalApplicationsCount',
            'totalDevicesCount',
            'districtData', // pass this data for the graph
            'deviceCounts' // pass device counts for graph
        ));
    }





    public function showCategoryStats($category)
    {
        $currentDate = now();
        $districts = District::all();
        $title = '';

        switch ($category) {
            case 'senior_citizens':
                $data = Applicants::whereNull('pcrdp_no')
                    ->whereRaw("TIMESTAMPDIFF(YEAR, dob, ?) > 60", [$currentDate])
                    ->select('district', DB::raw('count(*) as count'))
                    ->groupBy('district')
                    ->get();
                $title = 'Senior Citizens';
                break;

            case 'pwds':
                $data = Applicants::whereNotNull('pcrdp_no')
                    ->select('district', DB::raw('count(*) as count'))
                    ->groupBy('district')
                    ->orderBy('count', 'desc')
                    ->get();
                $title = 'PWDs';
                break;

            case 'general':
                $data = Applicants::whereNull('pcrdp_no')
                    ->whereRaw("TIMESTAMPDIFF(YEAR, dob, ?) < 60", [$currentDate])
                    ->select('district', DB::raw('count(*) as count'))
                    ->groupBy('district')
                    ->orderBy('count', 'desc')
                    ->get();
                $title = 'General';
                break;

            case 'wheelchairs':
                $data = Applicants::where('parent_device', '1')
                    ->select('district', DB::raw('count(*) as count'))
                    ->groupBy('district')
                    ->orderBy('count', 'desc')
                    ->get();
                $title = 'Wheelchairs';
                break;

            case 'hearing_aids':
                $data = Applicants::where('parent_device', '2')
                    ->select('district', DB::raw('count(*) as count'))
                    ->groupBy('district')
                    ->orderBy('count', 'desc')
                    ->get();
                $title = 'Hearing Aids';
                break;

                case 'prosthetics':
                    $data = Applicants::where('parent_device', '4')
                        ->select('district', DB::raw('count(*) as count'))
                        ->groupBy('district')
                        ->orderBy('count', 'desc')
                        ->get();
                    $title = 'Prosthetics';
                    break;

            case 'others':
                $data = Applicants::where('parent_device', '3')
                    ->select('district', DB::raw('count(*) as count'))
                    ->groupBy('district')
                    ->orderBy('count', 'desc')
                    ->get();
                $title = 'Others';
                break;

            default:
                abort(404);
        }

        $districtCounts = $districts->map(function ($district) use ($data) {
            $count = $data->where('district', $district->id)->first();
            return [
                'district' => $district->id,
                'name'     => $district->name,
                'count'    => $count ? $count->count : 0,
            ];
        });

        $districtCountsArray = $districtCounts->toArray();
        $labels = array_column($districtCountsArray, 'name');
        $data   = array_column($districtCountsArray, 'count');
        // dd($labels,$data);

        return view('Stats.categoryStats', compact('districtCounts', 'title', 'labels', 'data'));
    }
}
