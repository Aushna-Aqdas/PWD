<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pwdpinfo;
use App\Models\Nasheman;
use App\Models\Type;
use App\Models\Bdistrict;
use App\Models\Nashemancenter;
use App\Models\NashemanCourse;
use App\Models\Degreename;
use App\Models\User;
use App\Models\NashemanEvent;
use DB;
use PDF;

class NashemanController extends Controller
{
    public function create(Request $request)
    {
        $user = auth()->user()->id;

        $pwdpinfos = Pwdpinfo::select('pwdpinfos.*', 'pwdpinfos.maritalstatus', 'docforms.typeofd')
            ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->where('assessmentreports.fittowork', '=', 'yes')
            ->where('user_id', '=', $user)->first();

        $residence = DB::table('pwdpinfos')
            ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->where('assessmentreports.fittowork', '=', 'yes')
            ->where('pwdpinfos.gender', '=', 'male')
            ->where('pwdpinfos.user_id', '=', $user)
            ->where('pwdpinfos.district', '!=', '1')
            ->count();

        return view('Nasheman.create', compact('pwdpinfos', 'residence'));
    }
    public function store(Request $request)
    {
        $ce = $request->get('center');
        $district = DB::select("SELECT bdistrict_id from nashemancenters where id = '$ce'  ")[0]->bdistrict_id;


        $request->validate([
            'pcrdp' => 'required',
            'adistrict' => '',
            'center' => 'required',
            'qualification' => 'required',
            'courses' => 'required',
            'duration' => 'required',
            'registrationdate' => 'required',
            'residence  ' => '',
        ]);
        $nasheman = new Nasheman([
            'pwdpinfo_id' => $request->get('pcrdp'),
            'district_id' => $district,
            'center_id' => $request->get('center'),
            'qualification_id' => $request->get('qualification'),
            'course_id' => $request->get('courses'),
            'duration' => $request->get('duration'),
            'registrationdate' => $request->get('registrationdate'),
            'residence' => $request->get('residence'),
        ]);
        $nasheman->save();
        return redirect('/nasheman/list')->with('success', 'Nasheman form data submitted.');
    }
    public function list(Request $request)
{
    // Check login
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    // Get logged-in user id
    $user = auth()->user()->id;

    // Get PWD info
    $pwdpinfo = Pwdpinfo::where('user_id', $user)->first();

    if (!$pwdpinfo) {
        return back()->with('error', 'No PWD info found.');
    }

    // Get Nasheman data
    $nashemans = Nasheman::where('pwdpinfo_id', $pwdpinfo->id)->get();

    return view("Nasheman.list", compact('nashemans'));
}
    // public function list(Request $request)
    // {
    //      if (!auth()->check()) {
    //     return redirect()->route('login');
    // }

    // $pwdpinfo = Pwdpinfo::where('user_id', auth()->id())->first();

    // if (!$pwdpinfo) {
    //     return back()->with('error', 'No PWD info found.');
    // }

    // $nashemans = Nasheman::where('pwdpinfo_id', $pwdpinfo->id)->get();
    //     $user = auth()->user()->id;
    //     $pwdpinfos = Pwdpinfo::where('user_id', '=', $user)->select('id')->first();
    //     $nashemans = Nasheman::where('pwdpinfo_id', '=', $pwdpinfos->id)->get();

    //     return view("Nasheman.list", compact('nashemans'));
    // }
    public function edit($id, Request $request)
    {
        $user = auth()->user()->id;

        $residence = DB::table('pwdpinfos')
            ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->where('assessmentreports.fittowork', '=', 'yes')
            ->where('pwdpinfos.gender', '=', 'male')
            ->where('pwdpinfos.user_id', '=', $user)
            ->where('pwdpinfos.district', '!=', '1')
            ->count();

        $pwdpinfos = Pwdpinfo::select('pwdpinfos.*', 'pwdpinfos.maritalstatus', 'docforms.typeofd')
            ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->where('assessmentreports.fittowork', '=', 'yes')
            ->where('user_id', '=', $user)->first();

        $nashemans = Nasheman::where('id', $id)->first();

        return  view('Nasheman.edit', compact('nashemans', 'pwdpinfos', 'residence', 'id'));
    }
    public function update(Request $request, $id)
    {
        $nasheman = Nasheman::find($id);
        $nasheman->update([
            'pwdpinfo_id' => $request->get('pcrdp'),
            'district_id' => $request->get('adistrict'),
            'center_id' => $request->get('center'),
            'qualification_id' => $request->get('qualification'),
            'course_id' => $request->get('courses'),
            'duration' => $request->get('duration'),
            'residence' => $request->get('residence'),
        ]);
        return redirect('/nasheman/list');
    }
    public function getbdistrictcenter(Request $request)
    {
        $data['centers'] = Nashemancenter::where("bdistrict_id", $request->bdistrict_id)->get(["name", "id"]);
        return response()->json($data);
    }

    // =========== S_Naseham ===========
    public function snashemancreate(Request $request, $id)
    {
        $na = DB::table('nashemans')->where('id', '=', $id)->first();
        $pwd = DB::table('pwdpinfos')->where('id', '=', $na->pwdpinfo_id)->first();
        $courseduration = DB::table('nashemancoursedurations')->where('id', $na->duration)->first();
        $course = DB::table('nasheman_courses')->where('id', $na->course_id)->first();

        $pwdpinfos = Pwdpinfo::select('pwdpinfos.*', 'pwdpinfos.maritalstatus', 'docforms.typeofd', 'nashemans.registrationdate')
            ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->leftjoin('nashemans', 'pwdpinfos.id', '=', 'nashemans.pwdpinfo_id')
            ->where('user_id', '=', $pwd->user_id)->first();
        // dd($pwdpinfos);
        return view('Nasheman.SNASHEMANcourseform', compact('pwdpinfos', 'id', 'courseduration', 'course'));
    }

    public function snashemanstore(Request $request, $id)
    {
        $request->validate([
            'pcrdp' => 'required',
            'statustrainee' => 'required',
            'nameemployer' => 'required',

            'placecontact' => 'required',
            'district' => 'required',
            'regional' => 'required',
        ]);
        $na = Nasheman::find($id);
        // dd($na);
        $na->statustrainee = $request->statustrainee;
        $na->nameemployer = $request->nameemployer;

        $na->placecontact = $request->placecontact;
        $na->district_id = $request->district;
        $na->regional = $request->regional;
        $na->update();
        return redirect('/SNASHEMANlistapproved')->with('success', 'SNasheman form data submitted.');
    }
    // dashboard
    public function dashboard()
    {
        return view('Nasheman.SNASHEMANdashboard');
    }
    // end Dashboard
    // List accept/reject

    public function SNASHEMANlist()
    {
        $types = Type::select('id', 'name')->get();
        $districts = Bdistrict::select('id', 'name')->get();
        $centers = Nashemancenter::select('id', 'name')->get();
        $courses = NashemanCourse::select('id', 'name')->get();
        $degrees = Degreename::select('id', 'name')->get();

        $courseDurations = DB::table("nashemancoursedurations")->select('id', 'name')->get();
        $data = DB::table('users')
            ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
            ->leftjoin('nashemans', 'pwdpinfos.id', '=', 'nashemans.pwdpinfo_id')
            ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftjoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->select('nashemans.id as nashemans_id', 'nashemans.*', 'pwdpinfos.*', 'docforms.typeofd')
            ->where('nashemans.district_id', '=', auth()->user()->district)
            ->Where(function ($query) {
                $query->where('nashemans.approval', '!=', 'Accepted')
                    ->where('nashemans.approval', '!=', 'Rejected');
            })
            ->get();

        foreach ($data as $dat) {
            foreach ($types as $b) {
                if ($b->id == $dat->typeofd) {
                    $dat->typeofd = $b->name;
                }
            }
        }
        foreach ($data as $dat) {
            foreach ($districts as $b) {
                if ($b->id == $dat->district_id) {
                    $dat->district_id = $b->name;
                }
            }
        }
        foreach ($data as $dat) {
            foreach ($centers as $b) {
                if ($b->id == $dat->center_id) {
                    $dat->center_id = $b->name;
                }
            }
        }
        foreach ($data as $dat) {
            foreach ($courses as $b) {
                if ($b->id == $dat->course_id) {
                    $dat->course_id = $b->name;
                }
            }
        }
        foreach ($data as $dat) {
            foreach ($degrees as $b) {
                if ($b->id == $dat->qualification_id) {
                    $dat->qualification_id = $b->name;
                }
            }
        }
        foreach ($data as $dat) {
            foreach ($courseDurations as $b) {
                if ($b->id == $dat->duration) {
                    $dat->duration = $b->name;
                }
            }
        }
        foreach ($data as $dat) {
            foreach ($districts as $b) {
                if ($b->id == $dat->district) {
                    $dat->district = $b->name;
                }
            }
        }
        return  view('Nasheman.SNASHEMANlist', compact('data'));
    }

    public function check($id, Request $request)
    {
        $nasheman = Nasheman::find($id);
        $nasheman->approval = $request->approval;
        $nasheman->update();
        return redirect()->back();
    }
    public function SNASHEMANlistapproved()
    {
        $types = Type::select('id', 'name')->get();
        $districts = Bdistrict::select('id', 'name')->get();
        $centers = Nashemancenter::select('id', 'name')->get();
        $courses = NashemanCourse::select('id', 'name')->get();
        $degrees = Degreename::select('id', 'name')->get();

        $courseDurations = DB::table("nashemancoursedurations")->select('id', 'name')->get();
        $data = DB::table('users')
            ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
            ->leftjoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->leftjoin('nashemans', 'pwdpinfos.id', '=', 'nashemans.pwdpinfo_id')
            ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->select('nashemans.id as nashemans_id', 'nashemans.*', 'pwdpinfos.*', 'docforms.typeofd', 'pwdpinfos.user_id as user_id')
            ->where('nashemans.district_id', '=', auth()->user()->district)
            ->where('nashemans.pwdpinfo_id', '!=', NULL)
            ->where('nashemans.statustrainee', '=', '')
            ->where('nashemans.approval', '=', 'Accepted')

            ->get();
        foreach ($data as $dat) {
            foreach ($types as $b) {
                if ($b->id == $dat->typeofd) {
                    $dat->typeofd = $b->name;
                }
            }
        }
        foreach ($data as $dat) {
            foreach ($districts as $b) {
                if ($b->id == $dat->district_id) {
                    $dat->district_id = $b->name;
                }
            }
        }
        foreach ($data as $dat) {
            foreach ($centers as $b) {
                if ($b->id == $dat->center_id) {
                    $dat->center_id = $b->name;
                }
            }
        }
        foreach ($data as $dat) {
            foreach ($courses as $b) {
                if ($b->id == $dat->course_id) {
                    $dat->course_id = $b->name;
                }
            }
        }
        foreach ($data as $dat) {
            foreach ($degrees as $b) {
                if ($b->id == $dat->qualification_id) {
                    $dat->qualification_id = $b->name;
                }
            }
        }
        foreach ($data as $dat) {
            foreach ($courseDurations as $b) {
                if ($b->id == $dat->duration) {
                    $dat->duration = $b->name;
                }
            }
        }
        foreach ($data as $dat) {
            foreach ($districts as $b) {
                if ($b->id == $dat->district) {
                    $dat->district = $b->name;
                }
            }
        }
        $na = DB::select("select * from nashemans WHERE statustrainee = ''");
        return  view('Nasheman.SNASHEMANlistapproval', compact('data'));
    }
public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required'
    ]);

    $trainee = Nasheman::findOrFail($id);
    $trainee->statustrainee = $request->status;
    $trainee->save();

    return response()->json(['success' => true]);
}

public function updateResidence(Request $request, $id)
{
    $trainee = Nasheman::find($id);
    if(!$trainee){
        return response()->json(['error'=>'Not found'], 404);
    }

    $trainee->residence = $request->residence;
    $trainee->save();

    return response()->json(['success'=>true]);
}


public function approved()
{
    $types = Type::select('id', 'name')->get();
        $districts = Bdistrict::select('id', 'name')->get();
        $centers = Nashemancenter::select('id', 'name')->get();
        $courses = NashemanCourse::select('id', 'name')->get();
        $degrees = Degreename::select('id', 'name')->get();

        $courseDurations = DB::table("nashemancoursedurations")->select('id', 'name')->get();
        $data = DB::table('users')
            ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
            ->leftjoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->leftjoin('nashemans', 'pwdpinfos.id', '=', 'nashemans.pwdpinfo_id')
            ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->select('nashemans.id as nashemans_id', 'nashemans.*', 'pwdpinfos.*', 'docforms.typeofd', 'pwdpinfos.user_id as user_id')
            ->where('nashemans.district_id', '=', auth()->user()->district)
            ->where('nashemans.pwdpinfo_id', '!=', NULL)
            ->where('nashemans.statustrainee', '=', 'Active')
            ->where('nashemans.approval', '=', 'Accepted')

            ->get();
        foreach ($data as $dat) {
            foreach ($types as $b) {
                if ($b->id == $dat->typeofd) {
                    $dat->typeofd = $b->name;
                }
            }
        }
        foreach ($data as $dat) {
            foreach ($districts as $b) {
                if ($b->id == $dat->district_id) {
                    $dat->district_id = $b->name;
                }
            }
        }
        foreach ($data as $dat) {
            foreach ($centers as $b) {
                if ($b->id == $dat->center_id) {
                    $dat->center_id = $b->name;
                }
            }
        }
        foreach ($data as $dat) {
            foreach ($courses as $b) {
                if ($b->id == $dat->course_id) {
                    $dat->course_id = $b->name;
                }
            }
        }
        foreach ($data as $dat) {
            foreach ($degrees as $b) {
                if ($b->id == $dat->qualification_id) {
                    $dat->qualification_id = $b->name;
                }
            }
        }
        foreach ($data as $dat) {
            foreach ($courseDurations as $b) {
                if ($b->id == $dat->duration) {
                    $dat->duration = $b->name;
                }
            }
        }
        foreach ($data as $dat) {
            foreach ($districts as $b) {
                if ($b->id == $dat->district) {
                    $dat->district = $b->name;
                }
            }
        }
        $na = DB::select("select * from nashemans WHERE statustrainee = 'Active'");


    return view('Nasheman.approvedcourse', compact('data'));
}




    public function SNASHEMANcertified()
    {
        $types = Type::select('id', 'name')->get();
        $districts = Bdistrict::select('id', 'name')->get();
        $centers = Nashemancenter::select('id', 'name')->get();
        $courses = NashemanCourse::select('id', 'name')->get();
        $degrees = Degreename::select('id', 'name')->get();


        $courseDurations = DB::table("nashemancoursedurations")->select('id', 'name')->get();
        $data = DB::table('users')
            ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
            ->leftjoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->leftjoin('nashemans', 'pwdpinfos.id', '=', 'nashemans.pwdpinfo_id')
            ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->select('nashemans.id as nashemans_id', 'nashemans.*', 'pwdpinfos.*', 'docforms.typeofd', 'pwdpinfos.user_id as user_id')
            ->where('nashemans.district_id', '=', auth()->user()->district)
            ->where('nashemans.pwdpinfo_id', '!=', NULL)
            ->where('nashemans.statustrainee', '!=', '')
            ->where('nashemans.approval', '=', 'Accepted')
            ->get();
        foreach ($data as $dat) {
            foreach ($types as $b) {
                if ($b->id == $dat->typeofd) {
                    $dat->typeofd = $b->name;
                }
            }
        }
        foreach ($data as $dat) {
            foreach ($districts as $b) {
                if ($b->id == $dat->district_id) {
                    $dat->district_id = $b->name;
                }
            }
        }
        foreach ($data as $dat) {
            foreach ($centers as $b) {
                if ($b->id == $dat->center_id) {
                    $dat->center_id = $b->name;
                }
            }
        }
        foreach ($data as $dat) {
            foreach ($courses as $b) {
                if ($b->id == $dat->course_id) {
                    $dat->course_id = $b->name;
                }
            }
        }
        foreach ($data as $dat) {
            foreach ($degrees as $b) {
                if ($b->id == $dat->qualification_id) {
                    $dat->qualification_id = $b->name;
                }
            }
        }
        foreach ($data as $dat) {
            foreach ($courseDurations as $b) {
                if ($b->id == $dat->duration) {
                    $dat->duration = $b->name;
                }
            }
        }
        foreach ($data as $dat) {
            foreach ($districts as $b) {
                if ($b->id == $dat->district) {
                    $dat->district = $b->name;
                }
            }
        }


        $na = DB::select("select * from nashemans WHERE statustrainee = ''");
        return  view('Nasheman.SNASHEMANcertified', compact('data'));
    }

    public function search(Request $request)
    {
        $search = $request->input('q');


        $data = DB::table('users')
            ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
            ->leftjoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->leftjoin('nashemans', 'pwdpinfos.id', '=', 'nashemans.pwdpinfo_id')
            ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->select('nashemans.id as nashemans_id', 'nashemans.*', 'pwdpinfos.*', 'docforms.typeofd')
            ->where('nashemans.district_id', '=', auth()->user()->district)
            ->where('nashemans.pwdpinfo_id', '!=', NULL)
            ->where('nashemans.approval', '!=', 'Accepted')
            ->Where('pwdpinfos.cnic',  'LIKE', "%{$search}%")
            ->paginate(10)->appends(request()->query());

        return  view('Nasheman.SNASHEMANlist', compact('data'))->with('i');
    }

    public function certi(Request $request)
    {
        $user = auth()->user()->id;
        $pwd = Pwdpinfo::where('user_id', $user)->first();
        $nas = Nasheman::where('pwdpinfo_id', $pwd->id)->first();
        try {
            $pwdpinfos = DB::table('users')
                ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
                ->leftjoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
                ->leftjoin('nashemans', 'pwdpinfos.id', '=', 'nashemans.pwdpinfo_id')
                ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
                ->select('nashemans.id as nas_id', 'nashemans.*', 'pwdpinfos.*')
                ->where('nashemans.pwdpinfo_id', '!=', NULL)
                ->where('nashemans.approval', '=', 'Accepted')
                ->where('nashemans.statusemployment', '!=', NULL)
                ->where('pwdpinfos.id', '=', $nas->pwdpinfo_id)->first();

            return view('Nasheman.certi', compact('pwdpinfos'));
        } catch (\Throwable $th) {

            return redirect()->back();
        }
    }
    public function certificate(Request $request, $id)
    {
        $nas = Nasheman::where('id', $id)->first();
        $pwdpinfos = DB::table('users')
            ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
            ->leftjoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->leftjoin('nashemans', 'pwdpinfos.id', '=', 'nashemans.pwdpinfo_id')
            ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->where('nashemans.pwdpinfo_id', '!=', NULL)
            ->where('nashemans.approval', '=', 'Accepted')
            ->where('nashemans.statusemployment', '!=', NULL)
            ->where('pwdpinfos.id', '=', $nas->pwdpinfo_id)->first();
        return view('Nasheman.certificate', compact('pwdpinfos'));
    }

    public function tracking()
    {
        $id = auth()->user()->id;
        $pwdpinfos_id = DB::table('pwdpinfos')->where('user_id', '=', $id)->select('id')->get();
        $registered = DB::table('nashemans')->where('pwdpinfo_id', '=', $pwdpinfos_id[0]->id)->count();
        $accepted = DB::table('nashemans')->where('pwdpinfo_id', '=', $pwdpinfos_id[0]->id)
            ->where('approval', '=', 'Accepted')->count();
        $rejected = DB::table('nashemans')->where('pwdpinfo_id', '=', $pwdpinfos_id[0]->id)
            ->where('approval', '=', 'Rejected')->count();

        $certified = DB::table('nashemans')->where('pwdpinfo_id', '=', $pwdpinfos_id[0]->id)
            ->where('statustrainee', '!=', '')->count();
        return view('Nasheman.nashemantracking', compact('registered', 'accepted', 'rejected', 'certified'));
    }

    public function getcoursebycenter(Request $request)

    {

        if ($request->qua == '32' || $request->qua == '35') {

            $data['courses'] = DB::table('nasheman_courses')->where("center_id", $request->center_id)->where("id", "!=", "6")
                ->where("id", "!=", "15")->where("id", "!=", "17")->get(["name", "id"]);
        } else {

            $data['courses'] = DB::table('nasheman_courses')->where("center_id", $request->center_id)->get(["name", "id"]);
        }
        return response()->json($data);
    }
   public function eventsForm()
{
        $beneficiaries = DB::table('nashemans')
    ->join('pwdpinfos','pwdpinfos.id','=','nashemans.pwdpinfo_id')
    ->select('pwdpinfos.id','pwdpinfos.firstname','pwdpinfos.lastname','pwdpinfos.cnic')
    ->where('nashemans.statustrainee','Active')
    ->get();


    return view('Nasheman.events', compact('beneficiaries'));
}

public function storeEvent(Request $request)
{
    $request->validate([
        'event_name' => 'required',
        'event_date' => 'required|date',
        'remarks' => 'nullable',
        'participants' => 'array'
    ]);

    $event = DB::table('nasheman_events')->insertGetId([
        'event_name' => $request->event_name,
        'event_date' => $request->event_date,
        'remarks' => $request->remarks,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    if($request->participants){
        foreach($request->participants as $pid){
            DB::table('nasheman_event_participants')->insert([
                'event_id' => $event,
                'pwdpinfo_id' => $pid
            ]);
        }
    }

    return redirect()->back()->with('success','Event Added Successfully');
}

public function eventsList(Request $request)
{
    $query = DB::table('nasheman_events');

    if($request->has('date') && $request->date){
        $query->whereDate('event_date', $request->date);
    }

    $events = $query->get();
    $participants = [];

    foreach($events as $event){
        $pList = DB::table('nasheman_event_participants')
            ->join('pwdpinfos','pwdpinfos.id','=','nasheman_event_participants.pwdpinfo_id')
            ->where('event_id', $event->id)
            ->select('pwdpinfos.id','pwdpinfos.firstname','pwdpinfos.lastname','pwdpinfos.cnic')
            ->get();

        foreach($pList as $p){
            $key = $p->id;
            if(!isset($participants[$key])){
                $participants[$key] = [
                    'id' => $p->id,
                    'name' => $p->firstname.' '.$p->lastname,
                    'cnic' => $p->cnic,
                    'events' => []
                ];
            }
            $participants[$key]['events'][] = $event->event_name.' ('.$event->event_date.')';
        }
    }

    return response()->json(array_values($participants));
}



public function eventParticipants($id)
{
    $data = DB::table('nasheman_event_participants')
        ->join('pwdpinfos','pwdpinfos.id','=','nasheman_event_participants.pwdpinfo_id')
        ->where('event_id',$id)
        ->select('pwdpinfos.firstname','pwdpinfos.lastname','pwdpinfos.cnic')
        ->get();

    return response()->json($data);
}


public function monthlyReport(Request $request)
{
    $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
    $endDate = $request->input('end_date', now()->endOfMonth()->format('Y-m-d'));
    
    $previousMonthStart = date('Y-m-01', strtotime($startDate . ' -1 month'));
    $previousMonthEnd = date('Y-m-t', strtotime($startDate . ' -1 month'));
    $user = auth()->user();
    $districtName = DB::table('bdistricts')
        ->where('id', $user->district)
        ->value('name');
    $types = Type::select('id', 'name')->get();
    $districts = Bdistrict::select('id', 'name')->get();
    $residentialCarriedOver = DB::table('nashemans')
        ->join('pwdpinfos', 'nashemans.pwdpinfo_id', '=', 'pwdpinfos.id')
        ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
        ->where('nashemans.district_id', auth()->user()->district)
        ->where('nashemans.approval', 'Accepted')
        ->where('nashemans.residence', 1)
        ->where('nashemans.registrationdate', '<', $startDate)
        ->whereDate('nashemans.created_at', '<=', $previousMonthEnd)
        ->select('docforms.typeofd', DB::raw('COUNT(*) as count'))
        ->groupBy('docforms.typeofd')
        ->get();
    $residentialAdmitted = DB::table('nashemans')
        ->join('pwdpinfos', 'nashemans.pwdpinfo_id', '=', 'pwdpinfos.id')
        ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
        ->where('nashemans.district_id', auth()->user()->district)
        ->where('nashemans.approval', 'Accepted')
        ->where('nashemans.residence', 1)
        ->whereBetween('nashemans.registrationdate', [$startDate, $endDate])
        ->select('docforms.typeofd', DB::raw('COUNT(*) as count'))
        ->groupBy('docforms.typeofd')
        ->get();
    $residentialDischarged = DB::table('nashemans')
        ->join('pwdpinfos', 'nashemans.pwdpinfo_id', '=', 'pwdpinfos.id')
        ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
        ->where('nashemans.district_id', auth()->user()->district)
        ->where('nashemans.residence', 1)
        ->where('nashemans.statustrainee', 'Completed')
        ->whereBetween('nashemans.updated_at', [$startDate, $endDate])
        ->select('docforms.typeofd', DB::raw('COUNT(*) as count'))
        ->groupBy('docforms.typeofd')
        ->get();
    $residentialLeft = DB::table('nashemans')
        ->join('pwdpinfos', 'nashemans.pwdpinfo_id', '=', 'pwdpinfos.id')
        ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
        ->where('nashemans.district_id', auth()->user()->district)
        ->where('nashemans.residence', 1)
        ->where('nashemans.statustrainee', 'Left')
        ->whereBetween('nashemans.updated_at', [$startDate, $endDate])
        ->select('docforms.typeofd', DB::raw('COUNT(*) as count'))
        ->groupBy('docforms.typeofd')
        ->get();
    $residentialPresent = DB::table('nashemans')
        ->join('pwdpinfos', 'nashemans.pwdpinfo_id', '=', 'pwdpinfos.id')
        ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
        ->where('nashemans.district_id', auth()->user()->district)
        ->where('nashemans.approval', 'Accepted')
        ->where('nashemans.residence', 1)
        ->where('nashemans.statustrainee', 'Active')
        ->whereDate('nashemans.registrationdate', '<=', $endDate)
        ->select('docforms.typeofd', DB::raw('COUNT(*) as count'))
        ->groupBy('docforms.typeofd')
        ->get();
    $dayScholarCarriedOver = DB::table('nashemans')
        ->join('pwdpinfos', 'nashemans.pwdpinfo_id', '=', 'pwdpinfos.id')
        ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
        ->where('nashemans.district_id', auth()->user()->district)
        ->where('nashemans.approval', 'Accepted')
        ->where('nashemans.residence', 0)
        ->where('nashemans.registrationdate', '<', $startDate)
        ->whereDate('nashemans.created_at', '<=', $previousMonthEnd)
        ->select('docforms.typeofd', DB::raw('COUNT(*) as count'))
        ->groupBy('docforms.typeofd')
        ->get();
    $dayScholarAdmitted = DB::table('nashemans')
        ->join('pwdpinfos', 'nashemans.pwdpinfo_id', '=', 'pwdpinfos.id')
        ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
        ->where('nashemans.district_id', auth()->user()->district)
        ->where('nashemans.approval', 'Accepted')
        ->where('nashemans.residence', 0)
        ->whereBetween('nashemans.registrationdate', [$startDate, $endDate])
        ->select('docforms.typeofd', DB::raw('COUNT(*) as count'))
        ->groupBy('docforms.typeofd')
        ->get();
    $dayScholarDischarged = DB::table('nashemans')
        ->join('pwdpinfos', 'nashemans.pwdpinfo_id', '=', 'pwdpinfos.id')
        ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
        ->where('nashemans.district_id', auth()->user()->district)
        ->where('nashemans.residence', 0)
        ->where('nashemans.statustrainee', 'Completed')
        ->whereBetween('nashemans.updated_at', [$startDate, $endDate])
        ->select('docforms.typeofd', DB::raw('COUNT(*) as count'))
        ->groupBy('docforms.typeofd')
        ->get();
    $dayScholarLeft = DB::table('nashemans')
        ->join('pwdpinfos', 'nashemans.pwdpinfo_id', '=', 'pwdpinfos.id')
        ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
        ->where('nashemans.district_id', auth()->user()->district)
        ->where('nashemans.residence', 0)
        ->where('nashemans.statustrainee', 'Left')
        ->whereBetween('nashemans.updated_at', [$startDate, $endDate])
        ->select('docforms.typeofd', DB::raw('COUNT(*) as count'))
        ->groupBy('docforms.typeofd')
        ->get();

    $dayScholarPresent = DB::table('nashemans')
        ->join('pwdpinfos', 'nashemans.pwdpinfo_id', '=', 'pwdpinfos.id')
        ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
        ->where('nashemans.district_id', auth()->user()->district)
        ->where('nashemans.approval', 'Accepted')
        ->where('nashemans.residence', 0)
        ->where('nashemans.statustrainee', 'Active')
        ->whereDate('nashemans.registrationdate', '<=', $endDate)
        ->select('docforms.typeofd', DB::raw('COUNT(*) as count'))
        ->groupBy('docforms.typeofd')
        ->get();
    
    $courses = NashemanCourse::select('id', 'name')->get();
    
    $servicesByTrade = DB::table('nashemans')
        ->join('pwdpinfos', 'nashemans.pwdpinfo_id', '=', 'pwdpinfos.id')
        ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
        ->where('nashemans.district_id', auth()->user()->district)
        ->where('nashemans.approval', 'Accepted')
        ->where('nashemans.statustrainee', 'Active')
        ->whereDate('nashemans.registrationdate', '<=', $endDate)
        ->select('nashemans.course_id', 'docforms.typeofd', DB::raw('COUNT(*) as count'))
        ->groupBy('nashemans.course_id', 'docforms.typeofd')
        ->get();
    
    $events = DB::table('nasheman_events')
        ->whereBetween('event_date', [$startDate, $endDate])
        ->get();

    $eventsData = [];
    foreach ($events as $event) {
        $participantCount = DB::table('nasheman_event_participants')
            ->where('event_id', $event->id)
            ->count();
        
        $eventsData[] = [
            'name' => $event->event_name,
            'date' => $event->event_date,
            'participants' => $participantCount
        ];
    }
    $organizeByType = function($data, $types) {
        $organized = [
            'physically_disabled' => 0,
            'slow_learner' => 0,
            'deaf' => 0,
            'blind' => 0,
            'total' => 0
        ];

        foreach ($data as $item) {
            $typeName = '';
            foreach ($types as $type) {
                if ($type->id == $item->typeofd) {
                    $typeName = strtolower($type->name);
                    break;
                }
            }
            if (str_contains($typeName, 'physical')) {
                $organized['physically_disabled'] += $item->count;
            } elseif (str_contains($typeName, 'slow') || str_contains($typeName, 'learner')) {
                $organized['slow_learner'] += $item->count;
            } elseif (str_contains($typeName, 'deaf') || str_contains($typeName, 'dumb')) {
                $organized['deaf'] += $item->count;
            } elseif (str_contains($typeName, 'blind')) {
                $organized['blind'] += $item->count;
            }
            
            $organized['total'] += $item->count;
        }

        return $organized;
    };
    $reportData = [
        'start_date' => $startDate,
        'end_date' => $endDate,
        'month_name' => date('F Y', strtotime($startDate)),
        'user' => $user,
        'district_name' => $districtName,
        
        'residential' => [
            'carried_over' => $organizeByType($residentialCarriedOver, $types),
            'admitted' => $organizeByType($residentialAdmitted, $types),
            'discharged' => $organizeByType($residentialDischarged, $types),
            'left' => $organizeByType($residentialLeft, $types),
            'present' => $organizeByType($residentialPresent, $types),
        ],
        
        'day_scholar' => [
            'carried_over' => $organizeByType($dayScholarCarriedOver, $types),
            'admitted' => $organizeByType($dayScholarAdmitted, $types),
            'discharged' => $organizeByType($dayScholarDischarged, $types),
            'left' => $organizeByType($dayScholarLeft, $types),
            'present' => $organizeByType($dayScholarPresent, $types),
        ],
        
        'services' => $servicesByTrade,
        'courses' => $courses,
        'types' => $types,
        'events' => $eventsData,
    ];

    return view('Nasheman.monthly_report', compact('reportData'));
}

public function generateReportPDF(Request $request)
{
    $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
    $endDate = $request->input('end_date', now()->endOfMonth()->format('Y-m-d'));
    
    $previousMonthStart = date('Y-m-01', strtotime($startDate . ' -1 month'));
    $previousMonthEnd = date('Y-m-t', strtotime($startDate . ' -1 month'));

    $user = auth()->user();
 
    $districtName = DB::table('bdistricts')
        ->where('id', $user->district)
        ->value('name');
    $types = Type::select('id', 'name')->get();
    $districts = Bdistrict::select('id', 'name')->get();
    $residentialCarriedOver = DB::table('nashemans')
        ->join('pwdpinfos', 'nashemans.pwdpinfo_id', '=', 'pwdpinfos.id')
        ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
        ->where('nashemans.district_id', auth()->user()->district)
        ->where('nashemans.approval', 'Accepted')
        ->where('nashemans.residence', 1)
        ->where('nashemans.registrationdate', '<', $startDate)
        ->whereDate('nashemans.created_at', '<=', $previousMonthEnd)
        ->select('docforms.typeofd', DB::raw('COUNT(*) as count'))
        ->groupBy('docforms.typeofd')
        ->get();
    $residentialAdmitted = DB::table('nashemans')
        ->join('pwdpinfos', 'nashemans.pwdpinfo_id', '=', 'pwdpinfos.id')
        ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
        ->where('nashemans.district_id', auth()->user()->district)
        ->where('nashemans.approval', 'Accepted')
        ->where('nashemans.residence', 1)
        ->whereBetween('nashemans.registrationdate', [$startDate, $endDate])
        ->select('docforms.typeofd', DB::raw('COUNT(*) as count'))
        ->groupBy('docforms.typeofd')
        ->get();
    $residentialDischarged = DB::table('nashemans')
        ->join('pwdpinfos', 'nashemans.pwdpinfo_id', '=', 'pwdpinfos.id')
        ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
        ->where('nashemans.district_id', auth()->user()->district)
        ->where('nashemans.residence', 1)
        ->where('nashemans.statustrainee', 'Completed')
        ->whereBetween('nashemans.updated_at', [$startDate, $endDate])
        ->select('docforms.typeofd', DB::raw('COUNT(*) as count'))
        ->groupBy('docforms.typeofd')
        ->get();
    $residentialLeft = DB::table('nashemans')
        ->join('pwdpinfos', 'nashemans.pwdpinfo_id', '=', 'pwdpinfos.id')
        ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
        ->where('nashemans.district_id', auth()->user()->district)
        ->where('nashemans.residence', 1)
        ->where('nashemans.statustrainee', 'Left')
        ->whereBetween('nashemans.updated_at', [$startDate, $endDate])
        ->select('docforms.typeofd', DB::raw('COUNT(*) as count'))
        ->groupBy('docforms.typeofd')
        ->get();
    $residentialPresent = DB::table('nashemans')
        ->join('pwdpinfos', 'nashemans.pwdpinfo_id', '=', 'pwdpinfos.id')
        ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
        ->where('nashemans.district_id', auth()->user()->district)
        ->where('nashemans.approval', 'Accepted')
        ->where('nashemans.residence', 1)
        ->where('nashemans.statustrainee', 'Active')
        ->whereDate('nashemans.registrationdate', '<=', $endDate)
        ->select('docforms.typeofd', DB::raw('COUNT(*) as count'))
        ->groupBy('docforms.typeofd')
        ->get();
    $dayScholarCarriedOver = DB::table('nashemans')
        ->join('pwdpinfos', 'nashemans.pwdpinfo_id', '=', 'pwdpinfos.id')
        ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
        ->where('nashemans.district_id', auth()->user()->district)
        ->where('nashemans.approval', 'Accepted')
        ->where('nashemans.residence', 0)
        ->where('nashemans.registrationdate', '<', $startDate)
        ->whereDate('nashemans.created_at', '<=', $previousMonthEnd)
        ->select('docforms.typeofd', DB::raw('COUNT(*) as count'))
        ->groupBy('docforms.typeofd')
        ->get();
    $dayScholarAdmitted = DB::table('nashemans')
        ->join('pwdpinfos', 'nashemans.pwdpinfo_id', '=', 'pwdpinfos.id')
        ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
        ->where('nashemans.district_id', auth()->user()->district)
        ->where('nashemans.approval', 'Accepted')
        ->where('nashemans.residence', 0)
        ->whereBetween('nashemans.registrationdate', [$startDate, $endDate])
        ->select('docforms.typeofd', DB::raw('COUNT(*) as count'))
        ->groupBy('docforms.typeofd')
        ->get();
    $dayScholarDischarged = DB::table('nashemans')
        ->join('pwdpinfos', 'nashemans.pwdpinfo_id', '=', 'pwdpinfos.id')
        ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
        ->where('nashemans.district_id', auth()->user()->district)
        ->where('nashemans.residence', 0)
        ->where('nashemans.statustrainee', 'Completed')
        ->whereBetween('nashemans.updated_at', [$startDate, $endDate])
        ->select('docforms.typeofd', DB::raw('COUNT(*) as count'))
        ->groupBy('docforms.typeofd')
        ->get();
    $dayScholarLeft = DB::table('nashemans')
        ->join('pwdpinfos', 'nashemans.pwdpinfo_id', '=', 'pwdpinfos.id')
        ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
        ->where('nashemans.district_id', auth()->user()->district)
        ->where('nashemans.residence', 0)
        ->where('nashemans.statustrainee', 'Left')
        ->whereBetween('nashemans.updated_at', [$startDate, $endDate])
        ->select('docforms.typeofd', DB::raw('COUNT(*) as count'))
        ->groupBy('docforms.typeofd')
        ->get();
    $dayScholarPresent = DB::table('nashemans')
        ->join('pwdpinfos', 'nashemans.pwdpinfo_id', '=', 'pwdpinfos.id')
        ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
        ->where('nashemans.district_id', auth()->user()->district)
        ->where('nashemans.approval', 'Accepted')
        ->where('nashemans.residence', 0)
        ->where('nashemans.statustrainee', 'Active')
        ->whereDate('nashemans.registrationdate', '<=', $endDate)
        ->select('docforms.typeofd', DB::raw('COUNT(*) as count'))
        ->groupBy('docforms.typeofd')
        ->get();
    
    $courses = NashemanCourse::select('id', 'name')->get();
    
    $servicesByTrade = DB::table('nashemans')
        ->join('pwdpinfos', 'nashemans.pwdpinfo_id', '=', 'pwdpinfos.id')
        ->join('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
        ->where('nashemans.district_id', auth()->user()->district)
        ->where('nashemans.approval', 'Accepted')
        ->where('nashemans.statustrainee', 'Active')
        ->whereDate('nashemans.registrationdate', '<=', $endDate)
        ->select('nashemans.course_id', 'docforms.typeofd', DB::raw('COUNT(*) as count'))
        ->groupBy('nashemans.course_id', 'docforms.typeofd')
        ->get();
    
    $events = DB::table('nasheman_events')
        ->whereBetween('event_date', [$startDate, $endDate])
        ->get();

    $eventsData = [];
    foreach ($events as $event) {
        $participantCount = DB::table('nasheman_event_participants')
            ->where('event_id', $event->id)
            ->count();
        
        $eventsData[] = [
            'name' => $event->event_name,
            'date' => $event->event_date,
            'participants' => $participantCount
        ];
    }
    $organizeByType = function($data, $types) {
        $organized = [
            'physically_disabled' => 0,
            'slow_learner' => 0,
            'deaf' => 0,
            'blind' => 0,
            'total' => 0
        ];

        foreach ($data as $item) {
            $typeName = '';
            foreach ($types as $type) {
                if ($type->id == $item->typeofd) {
                    $typeName = strtolower($type->name);
                    break;
                }
            }
            if (str_contains($typeName, 'physical')) {
                $organized['physically_disabled'] += $item->count;
            } elseif (str_contains($typeName, 'slow') || str_contains($typeName, 'learner')) {
                $organized['slow_learner'] += $item->count;
            } elseif (str_contains($typeName, 'deaf') || str_contains($typeName, 'dumb')) {
                $organized['deaf'] += $item->count;
            } elseif (str_contains($typeName, 'blind')) {
                $organized['blind'] += $item->count;
            }
            
            $organized['total'] += $item->count;
        }

        return $organized;
    };

    // Organize all data
    $reportData = [
        'start_date' => $startDate,
        'end_date' => $endDate,
        'month_name' => date('F Y', strtotime($startDate)),
        
        // User and Institution Details
        'user' => $user,
        'district_name' => $districtName,
        
        'residential' => [
            'carried_over' => $organizeByType($residentialCarriedOver, $types),
            'admitted' => $organizeByType($residentialAdmitted, $types),
            'discharged' => $organizeByType($residentialDischarged, $types),
            'left' => $organizeByType($residentialLeft, $types),
            'present' => $organizeByType($residentialPresent, $types),
        ],
        
        'day_scholar' => [
            'carried_over' => $organizeByType($dayScholarCarriedOver, $types),
            'admitted' => $organizeByType($dayScholarAdmitted, $types),
            'discharged' => $organizeByType($dayScholarDischarged, $types),
            'left' => $organizeByType($dayScholarLeft, $types),
            'present' => $organizeByType($dayScholarPresent, $types),
        ],
        
        'services' => $servicesByTrade,
        'courses' => $courses,
        'types' => $types,
        'events' => $eventsData,
    ];
    $pdf = \PDF::loadView('Nasheman.monthly_report_pdf', compact('reportData'));
    $pdf->setPaper('A4', 'portrait');
    $filename = 'Monthly_Report_' . date('M_Y', strtotime($startDate)) . '.pdf';
    
    return $pdf->download($filename);
}
public function SDCdashboard()
{
    $user = auth()->user();

    $data = DB::select("
    SELECT 
        d.name AS district,
        n.name AS nasheman_center,

        -- Current Residents (overall)
        SUM(CASE 
            WHEN CURDATE() < DATE_ADD(na.registrationdate, 
                INTERVAL CAST(SUBSTRING_INDEX(nc.name, ' ', 1) AS UNSIGNED) MONTH)
            THEN 1 ELSE 0 
        END) AS current_residents,

        -- Current Residents by gender
        SUM(CASE 
            WHEN CURDATE() < DATE_ADD(na.registrationdate, 
                INTERVAL CAST(SUBSTRING_INDEX(nc.name, ' ', 1) AS UNSIGNED) MONTH)
                 AND p.gender = 'Female'
            THEN 1 ELSE 0 
        END) AS current_residents_female,

        SUM(CASE 
            WHEN CURDATE() < DATE_ADD(na.registrationdate, 
                INTERVAL CAST(SUBSTRING_INDEX(nc.name, ' ', 1) AS UNSIGNED) MONTH)
                 AND p.gender = 'Male'
            THEN 1 ELSE 0 
        END) AS current_residents_male,

        -- Last admission date
        MAX(DATE(na.registrationdate)) AS last_admission_date,

        -- Current Month Admissions (overall)
        SUM(CASE 
            WHEN MONTH(na.registrationdate) = MONTH(CURDATE()) 
                 AND YEAR(na.registrationdate) = YEAR(CURDATE())
            THEN 1 ELSE 0 
        END) AS current_month_admissions,

        -- Current Month Admissions by gender
        SUM(CASE 
            WHEN MONTH(na.registrationdate) = MONTH(CURDATE()) 
                 AND YEAR(na.registrationdate) = YEAR(CURDATE())
                 AND p.gender = 'Female'
            THEN 1 ELSE 0 
        END) AS current_month_admissions_female,

        SUM(CASE 
            WHEN MONTH(na.registrationdate) = MONTH(CURDATE()) 
                 AND YEAR(na.registrationdate) = YEAR(CURDATE())
                 AND p.gender = 'Male'
            THEN 1 ELSE 0 
        END) AS current_month_admissions_male,

        -- Last Month Admissions (overall)
        SUM(CASE 
            WHEN na.registrationdate >= LAST_DAY(CURDATE() - INTERVAL 2 MONTH) + INTERVAL 1 DAY
                 AND na.registrationdate <= LAST_DAY(CURDATE() - INTERVAL 1 MONTH)
            THEN 1 ELSE 0 
        END) AS last_month_admissions,

        -- Last Month Admissions by gender
        SUM(CASE 
            WHEN na.registrationdate >= LAST_DAY(CURDATE() - INTERVAL 2 MONTH) + INTERVAL 1 DAY
                 AND na.registrationdate <= LAST_DAY(CURDATE() - INTERVAL 1 MONTH)
                 AND p.gender = 'Female'
            THEN 1 ELSE 0 
        END) AS last_month_admissions_female,

        SUM(CASE 
            WHEN na.registrationdate >= LAST_DAY(CURDATE() - INTERVAL 2 MONTH) + INTERVAL 1 DAY
                 AND na.registrationdate <= LAST_DAY(CURDATE() - INTERVAL 1 MONTH)
                 AND p.gender = 'Male'
            THEN 1 ELSE 0 
        END) AS last_month_admissions_male,

        -- Gender totals
        SUM(CASE WHEN p.gender = 'Male'   THEN 1 ELSE 0 END) AS male_total,
        SUM(CASE WHEN p.gender = 'Female' THEN 1 ELSE 0 END) AS female_total

    FROM nashemancenters n 
    LEFT JOIN bdistricts d ON d.id = n.bdistrict_id
    LEFT JOIN nashemans na ON na.center_id = n.id
    LEFT JOIN nasheman_courses nc ON nc.id = na.course_id 
    LEFT JOIN pwdpinfos p ON p.id = na.pwdpinfo_id

    WHERE d.id = ?

    GROUP BY d.name, n.name
    ORDER BY d.name, n.name
", [$user->district]);

$totalGirls = collect($data)->sum('female_total');
$totalBoys  = collect($data)->sum('male_total');

    return view('Nasheman.SDCdashboard', compact('data','totalGirls','totalBoys'));
}
}
