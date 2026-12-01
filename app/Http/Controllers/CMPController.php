<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Services\MkbMarriageGrantStatusService;
use DB;
use Carbon\Carbon;


class CMPController extends Controller
{


     public function regtehsils(Request $request)
{
    $tehsils = DB::connection('mysql10')
        ->table('tehsils')
        ->where('district_id', $request->district_id)
        ->select('id', 'tehsil_name')
        ->get();

    return response()->json([
        'tehsils' => $tehsils
    ]);
}

 public function updateshiftdistrict(Request $request, $id)
    {
$data = request()->validate([
    'district' => 'nullable|string',
    'tehsil'   => 'nullable|string',
]);


// Users table update/insert
$info = DB::connection('mysql10')->table('users')->updateOrInsert(
    ['id' => $id],
    $data
);

// Bride infos table update/insert
$info2 = DB::connection('mysql10')->table('brideinfos')->updateOrInsert(
    ['user_id' => $id],
    [
        'swoid' => null,
        'assigndate' => null

    ]
);

        return redirect()->back()->with('success', 'Updated successfully!');

    }

    public function cmpdash()
    {

        $district = Auth::user()->district;
           $year = request('year'); // e.g. "2024-2025"

if ($year == '2024-2025') {
    $q = '<';
} elseif ($year == '2025-2026') {
    $q = '>';
} else {
    $q = '>'; // default operator (optional)
}

$pwd = DB::connection('mysql10')
    ->table('brideinfos')
    ->select('brideinfos.*', 'users.id as uid', 'districts.name as dname', 'tehsils.tehsil_name as tehsil')
    ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
    ->leftJoin('districts', 'districts.id', '=', 'users.district')
    ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
    ->where('users.district', $district)
    ->whereNotNull('brideinfos.confirmation')
    ->where('brideinfos.updated_at', $q, '2025-07-18 00:00:00')
    ->orderBy('brideinfos.created_at', 'DESC')
    ->get();

        $pwd = DB::connection('mysql10')
            ->table('brideinfos')
            ->select('brideinfos.*', 'users.id as uid', 'districts.name as dname', 'tehsils.tehsil_name as tehsil')
            ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
            ->leftJoin('districts', 'districts.id', '=', 'users.district')
            ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
            ->where('users.district', $district)
            ->whereNotNull('brideinfos.confirmation')
            ->where('brideinfos.updated_at', $q, '2025-07-18 00:00:00')
            ->orderby('brideinfos.created_at', 'DESC')
            ->get();

     $userId = $pwd->pluck('uid');


        $applicount = $pwd->count(); // Laravel Collection count method

        $assigncount = $pwd->filter(function ($item) {
            return is_null($item->swoid);
        })->count();


        $tvccount = DB::connection('mysql10')
        ->table('tvcrejections')
        ->whereIn('tvcrejections.user_id', $userId)
        ->where('tvcrejections.rejected', 'Verified')
        ->where('tvcrejections.created_at', $q, '2025-07-18 00:00:00')
        ->count();


    $notinterested = DB::connection('mysql10')
    ->table('tvcrejections')
    ->whereIn('tvcrejections.user_id', $userId)
    ->where('tvcrejections.rejected', 'Rejected because not interested')
    ->where('tvcrejections.created_at', $q, '2025-07-18 00:00:00')
    ->count();

    $nikkah = DB::connection('mysql10')
    ->table('tvcrejections')
    ->whereIn('tvcrejections.user_id', $userId)
    ->where('tvcrejections.rejected', 'Rejected because already nikkah')
    ->where('tvcrejections.created_at', $q, '2025-07-18 00:00:00')
    ->count();

    $noteligible = DB::connection('mysql10')
    ->table('tvcrejections')
    ->whereIn('tvcrejections.user_id', $userId)
    ->where('tvcrejections.rejected', 'Rejected because not eligible')
    ->where('tvcrejections.created_at', $q, '2025-07-18 00:00:00')
    ->count();

    $selectedcount = DB::connection('mysql10')
    ->table('tvc_committees')
    ->whereIn('tvc_committees.user_id', $userId)
    ->where('concern', 'Verified')
    ->where('tvc_committees.created_at', $q, '2025-07-18 00:00:00')
    ->count();


      return view('DD.cmp', compact('pwd', 'applicount','assigncount','tvccount','notinterested','nikkah','noteligible','selectedcount'));
    }

     public function mkbcmpdash()
    {
        $district = Auth::user()->district;

      $mkbApplicationExists = function ($query) use ($district) {
        $query->selectRaw('1')
          ->from('mkb_applications')
          ->whereColumn('mkb_applications.user_id', 'related.user_id')
          ->where('mkb_applications.district_id', $district)
          ->where('mkb_applications.source', 'MKB');
      };

      $applicount = DB::connection('mysql10')
        ->table('mkb_applications')
        ->where('district_id', $district)
        ->count();

      $assigncount = DB::connection('mysql10')
        ->table('brideinfos as related')
        ->whereNotNull('related.swoid')
        ->where('related.source', 'MKB')
        ->whereExists($mkbApplicationExists)
        ->count();

      $tvccount = DB::connection('mysql10')
        ->table('tvcrejections as related')
        ->where('related.rejected', 'Verified')
        ->whereExists($mkbApplicationExists)
        ->count();

      $notinterested = DB::connection('mysql10')
        ->table('tvcrejections as related')
        ->where('related.rejected', 'Rejected because not interested')
        ->whereExists($mkbApplicationExists)
        ->count();

      $nikkah = DB::connection('mysql10')
        ->table('tvcrejections as related')
        ->where('related.rejected', 'Rejected because already nikkah')
        ->whereExists($mkbApplicationExists)
        ->count();

      $noteligible = DB::connection('mysql10')
        ->table('tvcrejections as related')
        ->where('related.rejected', 'Rejected because not eligible')
        ->whereExists($mkbApplicationExists)
        ->count();

      $selectedcount = DB::connection('mysql10')
        ->table('tvc_committees as related')
        ->where('related.concern', 'Verified')
        ->whereExists($mkbApplicationExists)
        ->count();

      return view('DD.mkbcmp', compact(
        'applicount',
        'assigncount',
        'tvccount',
        'notinterested',
        'nikkah',
        'noteligible',
        'selectedcount'
      ));
    }



    public function cmpreassigntask()
    {
      //pwddata from district

      $district = Auth::user()->district;
      $year = request('year');

      $query = DB::connection('mysql10')
      ->table('brideinfos')
      ->select(
          'brideinfos.*',
          'users.id as uid',
          'districts.name as dname',
          'tehsils.tehsil_name as tehsil',
          'brideparents.braddress',
          DB::raw("(case when brideinfos.user_id not in (select user_id from attachments) then '1' end) as attachment_status")
      )
      ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
      ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
      ->leftJoin('districts', 'districts.id', '=', 'users.district')
      ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
      ->where('users.district', $district)
    ->where('brideinfos.source', '!=', 'MKB')

      ->whereNotNull('brideinfos.confirmation')
      ->whereNull('brideinfos.ddverify')
      ->whereNotNull('brideinfos.swoid');

      if (in_array($year, ['2024-25', '2024-2025'])) {
          $query->where('brideinfos.created_at', '<', '2025-07-18 00:00:00');
      } elseif (in_array($year, ['2025-26', '2025-2026'])) {
          $query->where('brideinfos.created_at', '>', '2025-07-18 00:00:00')
                ->where('brideinfos.created_at', '<=', '2026-02-16 00:00:00');
      } elseif (in_array($year, ['2026-27', '2026-2027'])) {
          $query->where('brideinfos.created_at', '>', '2026-02-16 00:00:00');
      }

      $pwd = $query->orderby('brideinfos.created_at', 'DESC')->get();

      if ($pwd == 'nodata') {
        $ch = '1';
      } else {
        $ch = '0';
      }


      $swds = DB::table('users')
      ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
      ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
      ->where('roles.name', 'campofficer')
      ->where('users.district', auth()->user()->district)
      ->select('users.*')
      ->get();


      return view('DD.cmpassigntask', compact('pwd', 'swds'));
    }

        public function mkbcmpreassigntask()
    {
      //pwddata from district

      $district = Auth::user()->district;

      $pwd = DB::connection('mysql10')
      ->table('brideinfos')
      ->select(
          'brideinfos.*',
          'users.id as uid',
          'districts.name as dname',
          'tehsils.tehsil_name as tehsil',
          'mkb_applications.address as braddress',
          DB::raw("(case when brideinfos.user_id not in (select user_id from attachments) then '1' end) as attachment_status")
      )
      ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
      ->leftJoin('mkb_applications', 'mkb_applications.user_id', '=', 'brideinfos.user_id')
      ->leftJoin('districts', 'districts.id', '=', 'users.district')
      ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
      ->where('users.district', $district)
      ->whereNull('brideinfos.ddverify')
      ->whereNotNull('brideinfos.swoid')
      ->where('brideinfos.source', 'MKB')
      ->orderby('brideinfos.created_at', 'DESC')
      ->get();

      if ($pwd == 'nodata') {
        $ch = '1';
      } else {
        $ch = '0';
      }


      $swds = DB::table('users')
      ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
      ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
      ->where('roles.name', 'campofficer')
      ->where('users.district', auth()->user()->district)
      ->select('users.*')
      ->get();


      return view('DD.cmpassigntask', compact('pwd', 'swds'));
    }



    public function cmpassigntask()
    {
      //pwddata from district

      $district = Auth::user()->district;
      $year = request('year');

      $query = DB::connection('mysql10')
      ->table('brideinfos')
      ->select(
          'brideinfos.*',
          'users.id as uid',
          'districts.name as dname',
          'tehsils.tehsil_name as tehsil',
          'brideparents.braddress',
          DB::raw("(case when brideinfos.user_id not in (select user_id from attachments) then '1' end) as attachment_status")
      )
      ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
      ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
      ->leftJoin('districts', 'districts.id', '=', 'users.district')
      ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
      ->where('users.district', $district)
      ->whereNotNull('brideinfos.confirmation')
     ->where('brideinfos.source', '!=', 'MKB')
      ->whereNull('brideinfos.swoid');

      if (in_array($year, ['2024-25', '2024-2025'])) {
          $query->where('brideinfos.created_at', '<', '2025-07-18 00:00:00');
      } elseif (in_array($year, ['2025-26', '2025-2026'])) {
          $query->where('brideinfos.created_at', '>', '2025-07-18 00:00:00')
                ->where('brideinfos.created_at', '<=', '2026-02-16 00:00:00');
      } elseif (in_array($year, ['2026-27', '2026-2027'])) {
          $query->where('brideinfos.created_at', '>', '2026-02-16 00:00:00');
      }

      $pwd = $query->orderby('brideinfos.created_at', 'DESC')->get();

      if ($pwd == 'nodata') {
        $ch = '1';
      } else {
        $ch = '0';
      }


      $swds = DB::table('users')
      ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
      ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
      ->where('roles.name', 'campofficer')
      ->where('users.district', auth()->user()->district)
      ->select('users.*')
      ->get();


      return view('DD.cmpassigntask', compact('pwd', 'swds'));
    }

     public function mkbcmpassigntask()
    {
      //pwddata from district

      $district = Auth::user()->district;

      $pwd = DB::connection('mysql10')
      ->table('mkb_applications')
      ->select(
          'mkb_applications.name as bride_name',
            'mkb_applications.cnic as bride_cnic',
          'mkb_applications.user_id as uid',
        'mkb_applications.district_id as did',
        'mkb_applications.tehsil_id as tehsil_id',
        'mkb_applications.date_of_birth as dob',
        'mkb_applications.phone',
        'mkb_applications.gender',
        'mkb_applications.email',
          'mkb_applications.user_id as uid',
          'mkb_applications.id as mid',
          'brideinfos.swoid',

        DB::raw('TIMESTAMPDIFF(YEAR, mkb_applications.date_of_birth, CURDATE()) as bage'),
          'districts.name as dname',
          'tehsils.tehsil_name as tehsil',
          'mkb_applications.address as braddress',
          'mkb_applications.sub_category as selectone',
          'mkb_applications.created_at',
          DB::raw("(case when mkb_applications.user_id not in (select user_id from attachments) then '1' end) as attachment_status")
      )
      ->leftJoin('brideinfos', 'brideinfos.user_id', '=', 'mkb_applications.user_id')
      ->leftJoin('districts', 'districts.id', '=', 'mkb_applications.district_id')
      ->leftJoin('tehsils', 'tehsils.id', '=', 'mkb_applications.tehsil_id')
      ->where('mkb_applications.district_id', $district)
      ->whereNull('brideinfos.swoid')
      ->orderby('mkb_applications.created_at', 'DESC')
      ->get();

    //   dd($pwd);

      if ($pwd == 'nodata') {
        $ch = '1';
      } else {
        $ch = '0';
      }

      $swds = DB::table('users')
      ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
      ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
      ->where('roles.name', 'campofficer')
      ->where('users.district', auth()->user()->district)
      ->select('users.*')
      ->get();


      return view('DD.mkbcmpassigntask', compact('pwd', 'swds'));
    }

    public function cmpupdateswoname(Request $request, $id)
    {
      $date = Carbon::now()->format('Y-m-d');

      $data =  request()->validate([

        'id' => '',
        'swoid' => '',
        'assigndate' => '',

      ]);

      $data['assigndate'] = $date;

      $info = DB::connection('mysql10')->table('brideinfos')->updateOrInsert(
        ['user_id' => $id],
        $data
    );

      // Runtime CRM push (statusCode 6 Assigned / 7 Not Assigned) — not via cron
      try {
          app(MkbMarriageGrantStatusService::class)->syncByUserId($id, true);
      } catch (\Throwable $e) {
          Log::error('MarriageGrantStatus runtime sync failed after SWO assign store', [
              'user_id' => $id,
              'swoid' => $data['swoid'] ?? null,
              'error' => $e->getMessage(),
          ]);
      }

        return redirect()->back()->with('success', 'Updated successfully!');

}

    public function updatemkbdata(Request $request)
    {
        $rand = rand(0, 99999);

        $request->validate([
            'id' => 'required', // mkb_applications id
            'swoid' => 'nullable',
            'name' => '',
            'cnic' => '',
            'phone' => '',
            'gender' => '',
            'dob' => '',
            'age' => '',
            'district' => '',
            'tehsil' => '',
            'email' => '',
            'address' => '',
            'selectone' => '',
        ]);

        // 1. Check if user already exists by CNIC, otherwise create
        $user = DB::connection('mysql10')->table('users')->where('cnic', $request->cnic)->first();

        if ($user) {
            $userId = $user->id;
        } else {
            $userId = DB::connection('mysql10')->table('users')->insertGetId([
                'name' => $request->name,
                'phoneno' => $request->phone,
                'gender' => $request->gender,
                'district' => $request->district,
                'tehsil' => $request->tehsil,
                'email' => $request->email,
                'role' => 'User',
                'cnic' => $request->cnic,
                'source' => 'MKB',
                'otp' => $rand,
                'verify' => 1,
                'password' => Hash::make($request->phone),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 2. Check if brideinfos exists, update if exists, otherwise create
        $existingBride = DB::connection('mysql10')->table('brideinfos')
            ->where('user_id', $userId)
            ->orWhere('bride_cnic', $request->cnic)
            ->first();

        if ($existingBride) {
            DB::connection('mysql10')->table('brideinfos')
                ->where('id', $existingBride->id)
                ->update([
                    'user_id' => $userId,
                    'bride_name' => $request->name,
                    'bride_cnic' => $request->cnic,
                    'bridedob' => $request->dob,
                    'bage' => $request->age,
                    'selectone' => $request->selectone,
                    'source' => 'MKB',
                    'swoid' => $request->swoid,
                    'assigndate' => Carbon::now()->format('Y-m-d'),
                    'updated_at' => now(),
                ]);
        } else {
            DB::connection('mysql10')->table('brideinfos')->insert([
                'user_id' => $userId,
                'bride_name' => $request->name,
                'bride_cnic' => $request->cnic,
                'bridedob' => $request->dob,
                'bage' => $request->age,
                'selectone' => $request->selectone,
                'source' => 'MKB',
                'swoid' => $request->swoid,
                'assigndate' => Carbon::now()->format('Y-m-d'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 3. Update mkb_applications
        DB::connection('mysql10')->table('mkb_applications')
            ->where('id', $request->id)
            ->update([
                'user_id' => $userId,
            ]);

        // Runtime CRM push (statusCode 6 Assigned / 7 Not Assigned) — not via cron
        try {
            app(MkbMarriageGrantStatusService::class)->syncByUserId($userId, true);
        } catch (\Throwable $e) {
            Log::error('MarriageGrantStatus runtime sync failed after MKB SWO assign store', [
                'user_id' => $userId,
                'swoid' => $request->swoid,
                'error' => $e->getMessage(),
            ]);
        }

        return redirect('/mkbcmpassigntask')->with('success', 'Data saved successfully.');
    }



    public function allregcmp()
{
    $year = request('year');
    $district = Auth::user()->district;

    $query = DB::connection('mysql10')
        ->table('brideinfos as bi')
        ->join('users as u', 'u.id', '=', 'bi.user_id')
        ->leftJoin('brideparents as bp', 'bp.user_id', '=', 'u.id')
        ->leftJoin('districts as d', 'd.id', '=', 'u.district')
        ->leftJoin('tehsils as t', 't.id', '=', 'u.tehsil')
        ->where('u.district', $district)
        ->where('bi.source', '!=', 'MKB')
        ->whereNotNull('bi.confirmation');

    if (in_array($year, ['2024-25', '2024-2025'])) {
        $query->where('bi.created_at', '<', '2025-07-18 00:00:00');
    } elseif (in_array($year, ['2025-26', '2025-2026'])) {
        $query->where('bi.created_at', '>', '2025-07-18 00:00:00')
              ->where('bi.created_at', '<=', '2026-02-16 00:00:00');
    } elseif (in_array($year, ['2026-27', '2026-2027'])) {
        $query->where('bi.created_at', '>', '2026-02-16 00:00:00');
    }

    $pwd = $query->select([
            'bi.*',
            'u.id as uid',
            'd.name as dname',
            't.tehsil_name as tehsil',
            'bp.braddress',
        ])
        ->orderByDesc('bi.created_at')
        ->get();

    return view('DD.allcmp', compact('pwd'));
}

 public function mkballregcmp()
{
    $district = Auth::user()->district;

    $pwd = DB::connection('mysql10')
        ->table('mkb_applications as m')
        ->leftJoin('brideinfos as bi', 'bi.user_id', '=', 'm.user_id')
        ->leftJoin('districts as d', 'd.id', '=', 'm.district_id')
        ->leftJoin('tehsils as t', 't.id', '=', 'm.tehsil_id')
        ->where('m.district_id', $district)
        ->select([
            'm.name as bride_name',
            'm.cnic as bride_cnic',
            'd.name as dname',
            't.tehsil_name as tehsil',
            'm.address as braddress',
            'm.created_at',
            'm.user_id as uid',
            DB::raw('TIMESTAMPDIFF(YEAR, m.date_of_birth, CURDATE()) as bage'),
            'bi.ddverify'
        ])
        ->orderByDesc('m.created_at')
        ->get();

    return view('DD.allcmp', compact('pwd'));
}


    public function allcmpdetail($id)
    {

      $pwd = DB::connection('mysql10')
      ->table('brideinfos')
      ->select('*')
      ->leftJoin('groominfos', 'brideinfos.user_id', '=', 'groominfos.user_id')
      ->leftJoin('brideparents', 'brideinfos.user_id', '=', 'brideparents.user_id')
      ->leftJoin('groomparents', 'groomparents.user_id', '=', 'brideinfos.user_id')
      ->leftJoin('attachments', 'attachments.user_id', '=', 'brideinfos.user_id')
      ->where('brideinfos.user_id', $id)
      ->get();


      $accounts = DB::connection('mysql10')
      ->table('accounts')
      ->select('districts.name as dname','tehsils.tehsil_name as teh_name','accounts.*')
      ->leftJoin('districts', 'districts.id', '=', 'accounts.district')
      ->leftJoin('tehsils', 'tehsils.id', '=', 'accounts.tehsil')
      ->where('accounts.user_id', $id)->get();


      $tvc = DB::connection('mysql10')->table('tvcverifications')->where('tvcverifications.user_id', $id)->get();

      $tvc_committees = DB::connection('mysql10')->table('tvc_committees')
      ->leftJoin('tvc_meetings', 'tvc_meetings.meeting_id', '=', 'tvc_committees.meeting_id')
      ->select('*')
      ->where('tvc_committees.user_id', $id)->get();


      return view('DD.allcmpdetail', compact('pwd','tvc','id','tvc_committees','accounts'));
    }

    public function tehsilverifydetail($id)
    {

      $pwd = DB::connection('mysql10')
      ->table('brideinfos')
      ->select('*')
      ->leftJoin('groominfos', 'brideinfos.user_id', '=', 'groominfos.user_id')
      ->leftJoin('brideparents', 'brideinfos.user_id', '=', 'brideparents.user_id')
      ->leftJoin('groomparents', 'groomparents.user_id', '=', 'brideinfos.user_id')
      ->leftJoin('attachments', 'attachments.user_id', '=', 'brideinfos.user_id')
      ->where('brideinfos.user_id', $id)
      ->get();


      $accounts = DB::connection('mysql10')
      ->table('accounts')
      ->select('districts.name as dname','tehsils.tehsil_name as teh_name','accounts.*')
      ->leftJoin('districts', 'districts.id', '=', 'accounts.district')
      ->leftJoin('tehsils', 'tehsils.id', '=', 'accounts.tehsil')
      ->where('accounts.user_id', $id)->get();


      $tvc = DB::connection('mysql10')->table('tvcverifications')->where('tvcverifications.user_id', $id)->get();



      return view('DD.tehsilverifydetail', compact('pwd','tvc','id','accounts'));
    }


     public function shiftdistrict()
    {
            ini_set('max_execution_time', 300);
            set_time_limit(300);

        $district = Auth::user()->district;
        $year = request('year');

        $query = DB::connection('mysql10')
        ->table('brideinfos')
        ->select('brideinfos.*', 'users.id as uid', 'districts.name as dname', 'tehsils.tehsil_name as tehsil','brideparents.braddress', 'brideinfos.created_at as date')
        ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
        ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
        ->leftJoin('districts', 'districts.id', '=', 'users.district')
        ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
        ->where('users.district', $district)
        ->where('brideinfos.source', '!=' , 'MKB');

        if (in_array($year, ['2024-25', '2024-2025'])) {
            $query->where('brideinfos.created_at', '<', '2025-07-18 00:00:00');
        } elseif (in_array($year, ['2025-26', '2025-2026'])) {
            $query->where('brideinfos.created_at', '>', '2025-07-18 00:00:00')
                  ->where('brideinfos.created_at', '<=', '2026-02-16 00:00:00');
        } elseif (in_array($year, ['2026-27', '2026-2027'])) {
            $query->where('brideinfos.created_at', '>', '2026-02-16 00:00:00');
        }

        $pwd = $query->whereNotIn('brideinfos.user_id', function($query) {
            $query->select('user_id')->from('tvcrejections');
        })
        ->orderby('brideinfos.created_at', 'DESC')
        ->get();


      $count = COUNT($pwd);


      if ($pwd == 'nodata') {
        $ch = '1';
      } else {
        $ch = '0';
      }



      return view('DD.shiftdatalist', compact('pwd','ch','count'));
    }

     public function mkbshiftdistrict()
    {
        $district = Auth::user()->district;

        $pwd = DB::connection('mysql10')
        ->table('brideinfos')
        ->select('brideinfos.*', 'users.id as uid', 'districts.name as dname', 'tehsils.tehsil_name as tehsil','mkb_applications.address as braddress', 'brideinfos.created_at as date')
        ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
        ->leftJoin('mkb_applications', 'mkb_applications.user_id', '=', 'brideinfos.user_id')
        ->leftJoin('districts', 'districts.id', '=', 'users.district')
        ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
        ->where('users.district', $district)
        ->where('brideinfos.source','MKB')
        ->whereNotIn('brideinfos.user_id', function($query) {
            $query->select('user_id')->from('tvcrejections');
        })
        ->orderby('brideinfos.created_at', 'DESC')
        ->get();


      $count = COUNT($pwd);


      if ($pwd == 'nodata') {
        $ch = '1';
      } else {
        $ch = '0';
      }



      return view('DD.shiftdatalist', compact('pwd','ch','count'));
    }


    public function shiftapplidetail($id)
    {
        $district = DB::connection('mysql10')
      ->table('districts')
      ->select('*')
        ->get();

      $pwd = DB::connection('mysql10')
      ->table('brideinfos')
      ->select('*', 'brideinfos.user_id as uid', 'districts.name as district', 'tehsils.tehsil_name as tehsil')
    ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
      ->leftJoin('groominfos', 'brideinfos.user_id', '=', 'groominfos.user_id')
      ->leftJoin('brideparents', 'brideinfos.user_id', '=', 'brideparents.user_id')
      ->leftJoin('groomparents', 'groomparents.user_id', '=', 'brideinfos.user_id')
      ->leftJoin('attachments', 'attachments.user_id', '=', 'brideinfos.user_id')
        ->leftJoin('districts', 'districts.id', '=', 'users.district')
        ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')

      ->where('brideinfos.user_id', $id)
      ->get();


      return view('DD.shiftdistrict', compact('pwd', 'district'));
    }


    public function verify()
    {
        $district = Auth::user()->district;
        $year = request('year');

        $query = DB::connection('mysql10')
        ->table('brideinfos')
        ->select('brideinfos.*', 'users.id as uid', 'districts.name as dname', 'tehsils.tehsil_name as tehsil','brideparents.braddress', 'tvcrejections.created_at as date')
        ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
        ->leftJoin('tvcrejections', 'tvcrejections.user_id', '=', 'brideinfos.user_id')
        ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
        ->leftJoin('districts', 'districts.id', '=', 'users.district')
        ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
        ->where('users.district', $district)
        ->where('brideinfos.source', '!=', 'MKB')
        ->where('tvcrejections.rejected','Verified')
        ->whereIn('brideinfos.user_id', function($query) {
            $query->select('user_id')->from('tvcverifications');
        });

        if (in_array($year, ['2024-25', '2024-2025'])) {
            $query->where('tvcrejections.created_at', '<', '2025-07-18 00:00:00');
        } elseif (in_array($year, ['2025-26', '2025-2026'])) {
            $query->where('tvcrejections.created_at', '>', '2025-07-18 00:00:00')
                  ->where('tvcrejections.created_at', '<=', '2026-02-16 00:00:00');
        } elseif (in_array($year, ['2026-27', '2026-2027'])) {
            $query->where('tvcrejections.created_at', '>', '2026-02-16 00:00:00');
        }

        $pwd = $query->orderby('tvcrejections.created_at', 'DESC')->get();


      $count = COUNT($pwd);


      if ($pwd == 'nodata') {
        $ch = '1';
      } else {
        $ch = '0';
      }



      return view('DD.verifycmp', compact('pwd','ch','count'));
    }

     public function mkbverify()
    {
        $district = Auth::user()->district;

        $pwd = DB::connection('mysql10')
        ->table('brideinfos')
        ->select('brideinfos.*', 'users.id as uid', 'districts.name as dname', 'tehsils.tehsil_name as tehsil','brideparents.braddress', 'tvcrejections.created_at as date')
        ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
        ->leftJoin('tvcrejections', 'tvcrejections.user_id', '=', 'brideinfos.user_id')
        ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
        ->leftJoin('districts', 'districts.id', '=', 'users.district')
        ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
        ->where('users.district', $district)
        ->where('tvcrejections.rejected','Verified')
        ->where('brideinfos.source', 'MKB')
        ->whereIn('brideinfos.user_id', function($query) {
            $query->select('user_id')->from('tvcverifications');
        })
        ->orderby('tvcrejections.created_at', 'DESC')
        ->get();


      $count = COUNT($pwd);


      if ($pwd == 'nodata') {
        $ch = '1';
      } else {
        $ch = '0';
      }



      return view('DD.verifycmp', compact('pwd','ch','count'));
    }

        public function reverttvc()
    {
        $district = Auth::user()->district;
        $year = request('year');

        $query = DB::connection('mysql10')
        ->table('brideinfos')
        ->select('brideinfos.*', 'users.id as uid', 'districts.name as dname', 'tehsils.tehsil_name as tehsil','brideparents.braddress', 'tvc_committees.created_at as date', 'tvc_committees.concern')
        ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
        ->leftJoin('tvc_committees', 'tvc_committees.user_id', '=', 'brideinfos.user_id')
        ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
        ->leftJoin('districts', 'districts.id', '=', 'users.district')
        ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
        ->where('users.district', $district)
        ->where('brideinfos.source', '!=', 'MKB')
        ->whereNOTNULL('tvc_committees.concern')
        ->whereIn('brideinfos.user_id', function($query) {
            $query->select('user_id')->from('tvcverifications');
        });

        if (in_array($year, ['2024-25', '2024-2025'])) {
            $query->where('tvc_committees.created_at', '<', '2025-07-18 00:00:00');
        } elseif (in_array($year, ['2025-26', '2025-2026'])) {
            $query->where('tvc_committees.created_at', '>', '2025-07-18 00:00:00')
                  ->where('tvc_committees.created_at', '<=', '2026-02-16 00:00:00');
        } elseif (in_array($year, ['2026-27', '2026-2027'])) {
            $query->where('tvc_committees.created_at', '>', '2026-02-16 00:00:00');
        }

        $pwd = $query->orderby('tvc_committees.created_at', 'DESC')->get();


      $count = COUNT($pwd);


      if ($pwd == 'nodata') {
        $ch = '1';
      } else {
        $ch = '0';
      }



      return view('DD.reverttvc', compact('pwd','ch','count'));
    }

     public function reverttvcdetail($id)
    {

      $pwd = DB::connection('mysql10')
      ->table('brideinfos')
      ->select('*')
      ->leftJoin('groominfos', 'brideinfos.user_id', '=', 'groominfos.user_id')
      ->leftJoin('brideparents', 'brideinfos.user_id', '=', 'brideparents.user_id')
      ->leftJoin('groomparents', 'groomparents.user_id', '=', 'brideinfos.user_id')
      ->leftJoin('attachments', 'attachments.user_id', '=', 'brideinfos.user_id')
      ->where('brideinfos.user_id', $id)
      ->get();


      $accounts = DB::connection('mysql10')
      ->table('accounts')
      ->select('districts.name as dname','tehsils.tehsil_name as teh_name','accounts.*')
      ->leftJoin('districts', 'districts.id', '=', 'accounts.district')
      ->leftJoin('tehsils', 'tehsils.id', '=', 'accounts.tehsil')
      ->where('accounts.user_id', $id)->get();


      $tvc = DB::connection('mysql10')->table('tvcverifications')->where('tvcverifications.user_id', $id)->get();



      return view('DD.reverttvcdetail', compact('pwd','tvc','id','accounts'));
    }

        public function updatereverttvccase(Request $request, $id)
    {

        $check = $request->validate([
            'revert_remarks' => '',
            'appli_id' => '',
            'user_id' => '',


        ]);

        $check['user_id'] = Auth::id();
        $check['appli_id'] = $id;


        $b = DB::connection('mysql10')->table('revert_remarks')->insert($check);
       $c = DB::connection('mysql10')
    ->table('brideinfos')
    ->where('user_id', $id)
    ->update([
        'ddverify' => null,
        'ddremarks' => null
    ]);

        $info = DB::connection('mysql10')->statement("
        DELETE tvc_committees
        FROM tvc_committees
        WHERE tvc_committees.user_id = ?
    ", [$id]);


    return redirect()->back()->with('success', 'Revert TVC Case Successfully!');
}



     public function mkbreverttvc()
    {
        $district = Auth::user()->district;

        $pwd = DB::connection('mysql10')
        ->table('brideinfos')
        ->select('brideinfos.*', 'users.id as uid', 'districts.name as dname', 'tehsils.tehsil_name as tehsil','brideparents.braddress', 'tvc_committees.created_at as date', 'tvc_committees.concern')
        ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
        ->leftJoin('tvc_committees', 'tvc_committees.user_id', '=', 'brideinfos.user_id')
        ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
        ->leftJoin('districts', 'districts.id', '=', 'users.district')
        ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
        ->where('users.district', $district)
        ->whereNOTNULL('tvc_committees.concern')
        ->where('brideinfos.source', 'MKB')
        ->whereIn('brideinfos.user_id', function($query) {
            $query->select('user_id')->from('tvcverifications');
        })
        ->orderby('tvc_committees.created_at', 'DESC')
        ->get();


      $count = COUNT($pwd);


      if ($pwd == 'nodata') {
        $ch = '1';
      } else {
        $ch = '0';
      }



      return view('DD.reverttvc', compact('pwd','ch','count'));
    }

    public function revertverify()
    {
        $district = Auth::user()->district;
        $year = request('year');

        $query = DB::connection('mysql10')
        ->table('brideinfos')
        ->select('brideinfos.*', 'users.id as uid', 'districts.name as dname', 'tehsils.tehsil_name as tehsil','brideparents.braddress', 'tvcrejections.created_at as date', 'tvcrejections.rejected')
        ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
        ->leftJoin('tvcrejections', 'tvcrejections.user_id', '=', 'brideinfos.user_id')
        ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
        ->leftJoin('districts', 'districts.id', '=', 'users.district')
        ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
        ->where('users.district', $district)
            ->where('brideinfos.source', '!=', 'MKB')

         ->whereIn('brideinfos.user_id', function($query) {
            $query->select('user_id')->from('tvcrejections');
        })
        ->whereNotIn('brideinfos.user_id', function($query) {
            $query->select('user_id')->from('tvc_committees');
        });

        if (in_array($year, ['2024-25', '2024-2025'])) {
            $query->where('tvcrejections.created_at', '<', '2025-07-18 00:00:00');
        } elseif (in_array($year, ['2025-26', '2025-2026'])) {
            $query->where('tvcrejections.created_at', '>', '2025-07-18 00:00:00')
                  ->where('tvcrejections.created_at', '<=', '2026-02-16 00:00:00');
        } elseif (in_array($year, ['2026-27', '2026-2027'])) {
            $query->where('tvcrejections.created_at', '>', '2026-02-16 00:00:00');
        }

        $pwd = $query->orderby('tvcrejections.created_at', 'DESC')->get();

        // dd($pwd);


      $count = COUNT($pwd);


      if ($pwd == 'nodata') {
        $ch = '1';
      } else {
        $ch = '0';
      }



      return view('DD.revertverify', compact('pwd','ch','count'));
    }

     public function mkbrevertverify()
    {
        $district = Auth::user()->district;

        $pwd = DB::connection('mysql10')
        ->table('brideinfos')
        ->select('brideinfos.*', 'users.id as uid', 'districts.name as dname', 'tehsils.tehsil_name as tehsil','brideparents.braddress', 'tvcrejections.created_at as date', 'tvcrejections.rejected')
        ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
        ->leftJoin('tvcrejections', 'tvcrejections.user_id', '=', 'brideinfos.user_id')
        ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
        ->leftJoin('districts', 'districts.id', '=', 'users.district')
        ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
        ->where('users.district', $district)
        ->where('brideinfos.source', 'MKB')
         ->whereIn('brideinfos.user_id', function($query) {
            $query->select('user_id')->from('tvcrejections');
        })
        ->whereNotIn('brideinfos.user_id', function($query) {
            $query->select('user_id')->from('tvc_committees');
        })
        ->orderby('tvcrejections.created_at', 'DESC')
        ->get();

        // dd($pwd);


      $count = COUNT($pwd);


      if ($pwd == 'nodata') {
        $ch = '1';
      } else {
        $ch = '0';
      }



      return view('DD.revertverify', compact('pwd','ch','count'));
    }

    public function revertcase($id)
    {

      $pwd = DB::connection('mysql10')
      ->table('brideinfos')
      ->select('*')
      ->leftJoin('groominfos', 'brideinfos.user_id', '=', 'groominfos.user_id')
      ->leftJoin('brideparents', 'brideinfos.user_id', '=', 'brideparents.user_id')
      ->leftJoin('groomparents', 'groomparents.user_id', '=', 'brideinfos.user_id')
      ->leftJoin('attachments', 'attachments.user_id', '=', 'brideinfos.user_id')
      ->where('brideinfos.user_id', $id)
      ->get();


      return view('DD.revertcase', compact('pwd','id'));
    }

    public function updaterevertcase(Request $request, $id)
    {

        $check = $request->validate([
            'revert_remarks' => '',
            'appli_id' => '',
            'user_id' => '',


        ]);

        $check['user_id'] = Auth::id();
        $check['appli_id'] = $id;


        $b = DB::connection('mysql10')->table('revert_remarks')->insert($check);
       $c = DB::connection('mysql10')
    ->table('brideinfos')
    ->where('user_id', $id)
    ->update([
        'assigndate' => null,
        'swoid' => null,
        'ddverify' => null,
        'ddremarks' => null
    ]);

        $info = DB::connection('mysql10')->statement("
        DELETE tvcrejections, tvcverifications, accounts
        FROM tvcrejections
        LEFT JOIN tvcverifications ON tvcrejections.user_id = tvcverifications.user_id
        LEFT JOIN accounts ON tvcrejections.user_id = accounts.user_id
        WHERE tvcrejections.user_id = ?
    ", [$id]);


    return redirect()->back()->with('success', 'Revert Case Successfully!');
}


    public function notinterested()
    {
        $district = Auth::user()->district;
        $year = request('year');

        $query = DB::connection('mysql10')
        ->table('brideinfos')
        ->select('brideinfos.*', 'users.id as uid', 'districts.name as dname', 'tehsils.tehsil_name as tehsil','brideparents.braddress', 'tvcrejections.created_at as date')
        ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
        ->leftJoin('tvcrejections', 'tvcrejections.user_id', '=', 'brideinfos.user_id')
        ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
        ->leftJoin('districts', 'districts.id', '=', 'users.district')
        ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
        ->where('users.district', $district)
        ->where('brideinfos.source', '!=', 'MKB')
        ->where('tvcrejections.rejected','Rejected because not interested');

        if (in_array($year, ['2024-25', '2024-2025'])) {
            $query->where('tvcrejections.created_at', '<', '2025-07-18 00:00:00');
        } elseif (in_array($year, ['2025-26', '2025-2026'])) {
            $query->where('tvcrejections.created_at', '>', '2025-07-18 00:00:00')
                  ->where('tvcrejections.created_at', '<=', '2026-02-16 00:00:00');
        } elseif (in_array($year, ['2026-27', '2026-2027'])) {
            $query->where('tvcrejections.created_at', '>', '2026-02-16 00:00:00');
        }

        $pwd = $query->orderby('tvcrejections.created_at', 'DESC')->get();


      $count = COUNT($pwd);


      if ($pwd == 'nodata') {
        $ch = '1';
      } else {
        $ch = '0';
      }



      return view('DD.rejectedcmp', compact('pwd','ch','count'));
    }

    public function alreadynikkah()
    {
        $district = Auth::user()->district;
        $year = request('year');

        $query = DB::connection('mysql10')
        ->table('brideinfos')
        ->select('brideinfos.*', 'users.id as uid', 'districts.name as dname', 'tehsils.tehsil_name as tehsil','brideparents.braddress', 'tvcrejections.created_at as date')
        ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
        ->leftJoin('tvcrejections', 'tvcrejections.user_id', '=', 'brideinfos.user_id')
        ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
        ->leftJoin('districts', 'districts.id', '=', 'users.district')
        ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
        ->where('users.district', $district)
        ->where('brideinfos.source', '!=' , 'MKB')
        ->where('tvcrejections.rejected','Rejected because already married');

        if (in_array($year, ['2024-25', '2024-2025'])) {
            $query->where('tvcrejections.created_at', '<', '2025-07-18 00:00:00');
        } elseif (in_array($year, ['2025-26', '2025-2026'])) {
            $query->where('tvcrejections.created_at', '>', '2025-07-18 00:00:00')
                  ->where('tvcrejections.created_at', '<=', '2026-02-16 00:00:00');
        } elseif (in_array($year, ['2026-27', '2026-2027'])) {
            $query->where('tvcrejections.created_at', '>', '2026-02-16 00:00:00');
        }

        $pwd = $query->orderby('tvcrejections.created_at', 'DESC')->get();


      $count = COUNT($pwd);


      if ($pwd == 'nodata') {
        $ch = '1';
      } else {
        $ch = '0';
      }



      return view('DD.rejectedcmp', compact('pwd','ch','count'));
    }

    public function noteligible()
    {
        $district = Auth::user()->district;
        $year = request('year');

        $query = DB::connection('mysql10')
        ->table('brideinfos')
        ->select('brideinfos.*', 'users.id as uid', 'districts.name as dname', 'tehsils.tehsil_name as tehsil','brideparents.braddress', 'tvcrejections.created_at as date')
        ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
        ->leftJoin('tvcrejections', 'tvcrejections.user_id', '=', 'brideinfos.user_id')
        ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
        ->leftJoin('districts', 'districts.id', '=', 'users.district')
        ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
        ->where('users.district', $district)
        ->where('brideinfos.source', '!=' , 'MKB')
        ->where('tvcrejections.rejected','Rejected because not eligible');

        if (in_array($year, ['2024-25', '2024-2025'])) {
            $query->where('tvcrejections.created_at', '<', '2025-07-18 00:00:00');
        } elseif (in_array($year, ['2025-26', '2025-2026'])) {
            $query->where('tvcrejections.created_at', '>', '2025-07-18 00:00:00')
                  ->where('tvcrejections.created_at', '<=', '2026-02-16 00:00:00');
        } elseif (in_array($year, ['2026-27', '2026-2027'])) {
            $query->where('tvcrejections.created_at', '>', '2026-02-16 00:00:00');
        }

        $pwd = $query->orderby('tvcrejections.created_at', 'DESC')->get();


      $count = COUNT($pwd);


      if ($pwd == 'nodata') {
        $ch = '1';
      } else {
        $ch = '0';
      }



      return view('DD.rejectedcmp', compact('pwd','ch','count'));
    }

    public function mkbnotinterested()
    {
        $district = Auth::user()->district;

        $pwd = DB::connection('mysql10')
        ->table('brideinfos')
        ->select('brideinfos.*', 'users.id as uid', 'districts.name as dname', 'tehsils.tehsil_name as tehsil','brideparents.braddress', 'tvcrejections.created_at as date')
        ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
        ->leftJoin('tvcrejections', 'tvcrejections.user_id', '=', 'brideinfos.user_id')
        ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
        ->leftJoin('districts', 'districts.id', '=', 'users.district')
        ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
        ->where('users.district', $district)
        ->where('brideinfos.source', 'MKB')
        ->where('tvcrejections.rejected','Rejected because not interested')
        ->orderby('tvcrejections.created_at', 'DESC')
        ->get();


      $count = COUNT($pwd);


      if ($pwd == 'nodata') {
        $ch = '1';
      } else {
        $ch = '0';
      }



      return view('DD.rejectedcmp', compact('pwd','ch','count'));
    }

    public function mkbalreadynikkah()
    {
        $district = Auth::user()->district;
        $pwd = DB::connection('mysql10')
        ->table('brideinfos')
        ->select('brideinfos.*', 'users.id as uid', 'districts.name as dname', 'tehsils.tehsil_name as tehsil','brideparents.braddress', 'tvcrejections.created_at as date')
        ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
        ->leftJoin('tvcrejections', 'tvcrejections.user_id', '=', 'brideinfos.user_id')
        ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
        ->leftJoin('districts', 'districts.id', '=', 'users.district')
        ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
        ->where('users.district', $district)
        ->where('brideinfos.source', 'MKB')
        ->where('tvcrejections.rejected','Rejected because already married')
        ->orderby('tvcrejections.created_at', 'DESC')
        ->get();


      $count = COUNT($pwd);


      if ($pwd == 'nodata') {
        $ch = '1';
      } else {
        $ch = '0';
      }



      return view('DD.rejectedcmp', compact('pwd','ch','count'));
    }

    public function mkbnoteligible()
    {
        $district = Auth::user()->district;

        $pwd = DB::connection('mysql10')
        ->table('brideinfos')
        ->select('brideinfos.*', 'users.id as uid', 'districts.name as dname', 'tehsils.tehsil_name as tehsil','brideparents.braddress', 'tvcrejections.created_at as date')
        ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
        ->leftJoin('tvcrejections', 'tvcrejections.user_id', '=', 'brideinfos.user_id')
        ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
        ->leftJoin('districts', 'districts.id', '=', 'users.district')
        ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
        ->where('users.district', $district)
        ->where('brideinfos.source', 'MKB')
        ->where('tvcrejections.rejected','Rejected because not eligible')
        ->orderby('tvcrejections.created_at', 'DESC')

        ->get();


      $count = COUNT($pwd);


      if ($pwd == 'nodata') {
        $ch = '1';
      } else {
        $ch = '0';
      }



      return view('DD.rejectedcmp', compact('pwd','ch','count'));
    }


    public function cmpapplidetail($id)
    {

      $pwd = DB::connection('mysql10')
      ->table('brideinfos')
      ->select('*')
      ->leftJoin('groominfos', 'brideinfos.user_id', '=', 'groominfos.user_id')
      ->leftJoin('brideparents', 'brideinfos.user_id', '=', 'brideparents.user_id')
      ->leftJoin('groomparents', 'groomparents.user_id', '=', 'brideinfos.user_id')
      ->leftJoin('attachments', 'attachments.user_id', '=', 'brideinfos.user_id')
      ->where('brideinfos.user_id', $id)
      ->get();


      return view('DD.cmpapplidetail', compact('pwd'));
    }

    public function updatecmpddverify(Request $request, $id)
    {

      $data =  request()->validate([

        'ddverify' => '',
        'ddremarks' => '',

      ]);


      $info = DB::connection('mysql10')->table('brideinfos')->updateOrInsert(
        ['user_id' => $id],
        $data
    );

      // Runtime CRM push (statusCode 14 DD Approved / 15 Not Interested) — not via cron
      if (!empty($data['ddverify'])) {
          try {
              app(MkbMarriageGrantStatusService::class)->syncByUserId($id, true);
          } catch (\Throwable $e) {
              Log::error('MarriageGrantStatus runtime sync failed after DD verify store', [
                  'user_id' => $id,
                  'ddverify' => $data['ddverify'] ?? null,
                  'error' => $e->getMessage(),
              ]);
          }
      }

    return redirect()->back()->with('success', 'Updated Successfully!');
}


    public function selectedappli()
    {

      $district = Auth::user()->district;
      $year = request('year');

      $query = DB::connection('mysql10')
      ->table('brideinfos')
      ->select(
          'brideinfos.*',
          'users.id as uid',
          'districts.name as dname',
          'tehsils.tehsil_name as tehsil',
          'brideparents.braddress',
          'tvc_committees.*',
          'tvc_committees.created_at as date'

      )
      ->join('users', 'users.id', '=', 'brideinfos.user_id')
      ->leftJoin('tvc_committees', 'brideinfos.user_id', '=', 'tvc_committees.user_id')
      ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
      ->leftJoin('districts', 'districts.id', '=', 'users.district')
      ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
      ->where('users.district', $district)
      ->where('brideinfos.source', '!=' , 'MKB')
      ->where('tvc_committees.concern', 'Verified')
      ->whereNULL('brideinfos.ddverify');

      if (in_array($year, ['2024-25', '2024-2025'])) {
          $query->where('tvc_committees.created_at', '<', '2025-07-18 00:00:00');
      } elseif (in_array($year, ['2025-26', '2025-2026'])) {
          $query->where('tvc_committees.created_at', '>', '2025-07-18 00:00:00')
                ->where('tvc_committees.created_at', '<=', '2026-02-16 00:00:00');
      } elseif (in_array($year, ['2026-27', '2026-2027'])) {
          $query->where('tvc_committees.created_at', '>', '2026-02-16 00:00:00');
      }

      $pwd = $query->orderby('tvc_committees.created_at', 'DESC')->get();

    //   dd($pwd);

      return view('DD.cmpselectedappli', compact('pwd'));
    }

     public function mkbselectedappli()
    {

      $district = Auth::user()->district;
      $pwd = DB::connection('mysql10')
      ->table('brideinfos')
      ->select(
          'brideinfos.*',
          'users.id as uid',
          'districts.name as dname',
          'tehsils.tehsil_name as tehsil',
          'brideparents.braddress',
          'tvc_committees.*',
          'tvc_committees.created_at as date'

      )
      ->join('users', 'users.id', '=', 'brideinfos.user_id')
      ->leftJoin('tvc_committees', 'brideinfos.user_id', '=', 'tvc_committees.user_id')
      ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
      ->leftJoin('districts', 'districts.id', '=', 'users.district')
      ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
      ->where('users.district', $district)
      ->where('tvc_committees.concern', 'Verified')
      ->whereNULL('brideinfos.ddverify')
      ->where('brideinfos.source', 'MKB')
      ->orderby('tvc_committees.created_at', 'DESC')
      ->get();

    //   dd($pwd);

      return view('DD.cmpselectedappli', compact('pwd'));
    }


    public function rejectedappli()
    {

      $district = Auth::user()->district;
      $year = request('year');

      $query = DB::connection('mysql10')
      ->table('brideinfos')
      ->select(
          'brideinfos.*',
          'users.id as uid',
          'districts.name as dname',
          'tehsils.tehsil_name as tehsil',
          'brideparents.braddress',
          'tvc_committees.*',
          'tvc_committees.created_at as date'

      )
      ->join('users', 'users.id', '=', 'brideinfos.user_id')
      ->leftJoin('tvc_committees', 'brideinfos.user_id', '=', 'tvc_committees.user_id')
      ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
      ->leftJoin('districts', 'districts.id', '=', 'users.district')
      ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
      ->where('users.district', $district)
      ->where('brideinfos.source', '!=' , 'MKB')
      ->where('tvc_committees.concern', 'Rejected')
      ->whereNULL('brideinfos.ddverify');

      if (in_array($year, ['2024-25', '2024-2025'])) {
          $query->where('tvc_committees.created_at', '<', '2025-07-18 00:00:00');
      } elseif (in_array($year, ['2025-26', '2025-2026'])) {
          $query->where('tvc_committees.created_at', '>', '2025-07-18 00:00:00')
                ->where('tvc_committees.created_at', '<=', '2026-02-16 00:00:00');
      } elseif (in_array($year, ['2026-27', '2026-2027'])) {
          $query->where('tvc_committees.created_at', '>', '2026-02-16 00:00:00');
      }

      $pwd = $query->orderby('tvc_committees.created_at', 'DESC')->get();

    //   dd($pwd);

      return view('DD.cmpselectedappli', compact('pwd'));
    }


  public function mkbrejectedappli()
    {

      $district = Auth::user()->district;

      $pwd = DB::connection('mysql10')
      ->table('brideinfos')
      ->select(
          'brideinfos.*',
          'users.id as uid',
          'districts.name as dname',
          'tehsils.tehsil_name as tehsil',
          'brideparents.braddress',
          'tvc_committees.*',
          'tvc_committees.created_at as date'

      )
      ->join('users', 'users.id', '=', 'brideinfos.user_id')
      ->leftJoin('tvc_committees', 'brideinfos.user_id', '=', 'tvc_committees.user_id')
      ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
      ->leftJoin('districts', 'districts.id', '=', 'users.district')
      ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
      ->where('users.district', $district)
      ->where('brideinfos.source', 'MKB')
      ->where('tvc_committees.concern', 'Rejected')
      ->whereNULL('brideinfos.ddverify')
      ->orderby('tvc_committees.created_at', 'DESC')

      ->get();

    //   dd($pwd);

      return view('DD.cmpselectedappli', compact('pwd'));
    }



    public function verifybydd()
    {

      $district = Auth::user()->district;
      $year = request('year');

      $query = DB::connection('mysql10')
      ->table('brideinfos')
      ->select(
          'brideinfos.*',
          'users.id as uid',
          'districts.name as dname',
          'tehsils.tehsil_name as tehsil',
          'brideparents.braddress',
          'tvc_committees.*',
          'tvc_committees.created_at as date'

      )
      ->join('users', 'users.id', '=', 'brideinfos.user_id')
      ->leftJoin('tvc_committees', 'brideinfos.user_id', '=', 'tvc_committees.user_id')
      ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
      ->leftJoin('districts', 'districts.id', '=', 'users.district')
      ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
      ->where('users.district', $district)
      ->where('brideinfos.source', '!=' , 'MKB')
      ->where('tvc_committees.concern', 'Verified')
      ->where('brideinfos.ddverify', 'Verified');

      if (in_array($year, ['2024-25', '2024-2025'])) {
          $query->where('tvc_committees.created_at', '<', '2025-07-18 00:00:00');
      } elseif (in_array($year, ['2025-26', '2025-2026'])) {
          $query->where('tvc_committees.created_at', '>', '2025-07-18 00:00:00')
                ->where('tvc_committees.created_at', '<=', '2026-02-16 00:00:00');
      } elseif (in_array($year, ['2026-27', '2026-2027'])) {
          $query->where('tvc_committees.created_at', '>', '2026-02-16 00:00:00');
      }

      $pwd = $query->orderby('tvc_committees.created_at', 'DESC')->get();

    //   dd($pwd);

      return view('DD.cmpselectedappli', compact('pwd'));
    }

    public function rejectedbydd()
    {

      $district = Auth::user()->district;
      $year = request('year');

      $query = DB::connection('mysql10')
      ->table('brideinfos')
      ->select(
          'brideinfos.*',
          'users.id as uid',
          'districts.name as dname',
          'tehsils.tehsil_name as tehsil',
          'brideparents.braddress',
          'tvc_committees.*',
          'tvc_committees.created_at as date'

      )
      ->join('users', 'users.id', '=', 'brideinfos.user_id')
      ->leftJoin('tvc_committees', 'brideinfos.user_id', '=', 'tvc_committees.user_id')
      ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
      ->leftJoin('districts', 'districts.id', '=', 'users.district')
      ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
      ->where('users.district', $district)
      ->where('brideinfos.source', '!=' , 'MKB')
      ->where('brideinfos.ddverify', 'Not Interested');

      if (in_array($year, ['2024-25', '2024-2025'])) {
          $query->where('tvc_committees.created_at', '<', '2025-07-18 00:00:00');
      } elseif (in_array($year, ['2025-26', '2025-2026'])) {
          $query->where('tvc_committees.created_at', '>', '2025-07-18 00:00:00')
                ->where('tvc_committees.created_at', '<=', '2026-02-16 00:00:00');
      } elseif (in_array($year, ['2026-27', '2026-2027'])) {
          $query->where('tvc_committees.created_at', '>', '2026-02-16 00:00:00');
      }

      $pwd = $query->orderby('tvc_committees.created_at', 'DESC')->get();

    //   dd($pwd);

      return view('DD.cmpselectedappli', compact('pwd'));
    }


    public function pscapproved()
    {

      $district = Auth::user()->district;
      $year = request('year');

      $query = DB::connection('mysql10')
      ->table('brideinfos')
      ->select(
          'brideinfos.*',
          'users.id as uid',
          'districts.name as dname',
          'tehsils.tehsil_name as tehsil',
          'brideparents.braddress',
          'tvc_committees.*',
          'psc_meetings.created_at as date'

      )
      ->join('users', 'users.id', '=', 'brideinfos.user_id')
      ->leftJoin('tvc_committees', 'brideinfos.user_id', '=', 'tvc_committees.user_id')
      ->leftJoin('psc_meetings', 'psc_meetings.user_id', '=', 'brideinfos.user_id')
      ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
      ->leftJoin('districts', 'districts.id', '=', 'users.district')
      ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
      ->where('users.district', $district)
      ->where('brideinfos.source', '!=' , 'MKB')
      ->whereIn('brideinfos.user_id', function($query) {
        $query->select('user_id')->from('psc_meetings');
        })
    ->where('psc_meetings.concern', 'Verified');

      if (in_array($year, ['2024-25', '2024-2025'])) {
          $query->where('psc_meetings.created_at', '<', '2025-07-18 00:00:00');
      } elseif (in_array($year, ['2025-26', '2025-2026'])) {
          $query->where('psc_meetings.created_at', '>', '2025-07-18 00:00:00')
                ->where('psc_meetings.created_at', '<=', '2026-02-16 00:00:00');
      } elseif (in_array($year, ['2026-27', '2026-2027'])) {
          $query->where('psc_meetings.created_at', '>', '2026-02-16 00:00:00');
      }

      $pwd = $query->orderby('psc_meetings.created_at', 'DESC')->get();

    //   dd($pwd);

      return view('DD.pscapproved', compact('pwd'));
    }


    public function pscrejected()
    {

      $district = Auth::user()->district;
      $year = request('year');

      $query = DB::connection('mysql10')
      ->table('brideinfos')
      ->select(
          'brideinfos.*',
          'users.id as uid',
          'districts.name as dname',
          'tehsils.tehsil_name as tehsil',
          'brideparents.braddress',
          'tvc_committees.*',
          'psc_meetings.created_at as date',
          'brideinfos.created_at as reg_date'

      )
      ->join('users', 'users.id', '=', 'brideinfos.user_id')
      ->leftJoin('tvc_committees', 'brideinfos.user_id', '=', 'tvc_committees.user_id')
      ->leftJoin('psc_meetings', 'psc_meetings.user_id', '=', 'brideinfos.user_id')
      ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
      ->leftJoin('districts', 'districts.id', '=', 'users.district')
      ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
      ->where('users.district', $district)
      ->where('brideinfos.source', '!=' , 'MKB')
      ->whereIn('brideinfos.user_id', function($query) {
        $query->select('user_id')->from('psc_meetings');
        })
    ->where('psc_meetings.concern', 'Rejected');

      if (in_array($year, ['2024-25', '2024-2025'])) {
          $query->where('psc_meetings.created_at', '<', '2025-07-18 00:00:00');
      } elseif (in_array($year, ['2025-26', '2025-2026'])) {
          $query->where('psc_meetings.created_at', '>', '2025-07-18 00:00:00')
                ->where('psc_meetings.created_at', '<=', '2026-02-16 00:00:00');
      } elseif (in_array($year, ['2026-27', '2026-2027'])) {
          $query->where('psc_meetings.created_at', '>', '2026-02-16 00:00:00');
      }

      $pwd = $query->orderby('psc_meetings.created_at', 'DESC')->get();

    //   dd($pwd);

      return view('DD.pscrejected', compact('pwd'));
    }

     public function mkbverifybydd()
    {

      $district = Auth::user()->district;

      $pwd = DB::connection('mysql10')
      ->table('brideinfos')
      ->select(
          'brideinfos.*',
          'users.id as uid',
          'districts.name as dname',
          'tehsils.tehsil_name as tehsil',
          'brideparents.braddress',
          'tvc_committees.*',
          'tvc_committees.created_at as date'

      )
      ->join('users', 'users.id', '=', 'brideinfos.user_id')
      ->leftJoin('tvc_committees', 'brideinfos.user_id', '=', 'tvc_committees.user_id')
      ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
      ->leftJoin('districts', 'districts.id', '=', 'users.district')
      ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
      ->where('users.district', $district)
      ->where('tvc_committees.concern', 'Verified')
      ->where('brideinfos.ddverify', 'Verified')
        ->where('brideinfos.source', 'MKB')
      ->orderby('tvc_committees.created_at', 'DESC')
      ->get();

    //   dd($pwd);

      return view('DD.cmpselectedappli', compact('pwd'));
    }

    public function mkbrejectedbydd()
    {

      $district = Auth::user()->district;

      $pwd = DB::connection('mysql10')
      ->table('brideinfos')
      ->select(
          'brideinfos.*',
          'users.id as uid',
          'districts.name as dname',
          'tehsils.tehsil_name as tehsil',
          'brideparents.braddress',
          'tvc_committees.*',
          'tvc_committees.created_at as date'

      )
      ->join('users', 'users.id', '=', 'brideinfos.user_id')
      ->leftJoin('tvc_committees', 'brideinfos.user_id', '=', 'tvc_committees.user_id')
      ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
      ->leftJoin('districts', 'districts.id', '=', 'users.district')
      ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
      ->where('users.district', $district)
      ->where('brideinfos.ddverify', 'Not Interested')
    ->where('brideinfos.source', 'MKB')
      ->orderby('tvc_committees.created_at', 'DESC')
      ->get();

    //   dd($pwd);

      return view('DD.cmpselectedappli', compact('pwd'));
    }


    public function mkbpscapproved()
    {

      $district = Auth::user()->district;

      $pwd = DB::connection('mysql10')
      ->table('brideinfos')
      ->select(
          'brideinfos.*',
          'users.id as uid',
          'districts.name as dname',
          'tehsils.tehsil_name as tehsil',
          'brideparents.braddress',
          'tvc_committees.*',
          'psc_meetings.created_at as date'

      )
      ->join('users', 'users.id', '=', 'brideinfos.user_id')
      ->leftJoin('tvc_committees', 'brideinfos.user_id', '=', 'tvc_committees.user_id')
      ->leftJoin('psc_meetings', 'psc_meetings.user_id', '=', 'brideinfos.user_id')
      ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
      ->leftJoin('districts', 'districts.id', '=', 'users.district')
      ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
      ->where('users.district', $district)
      ->whereIn('brideinfos.user_id', function($query) {
        $query->select('user_id')->from('psc_meetings');
        })
    ->where('psc_meetings.concern', 'Verified')
    ->where('brideinfos.source', 'MKB')
    ->orderby('psc_meetings.created_at', 'DESC')
      ->get();

    //   dd($pwd);

      return view('DD.pscapproved', compact('pwd'));
    }


    public function mkbpscrejected()
    {

      $district = Auth::user()->district;
      $pwd = DB::connection('mysql10')
      ->table('brideinfos')
      ->select(
          'brideinfos.*',
          'users.id as uid',
          'districts.name as dname',
          'tehsils.tehsil_name as tehsil',
          'brideparents.braddress',
          'tvc_committees.*',
          'psc_meetings.created_at as date',
          'brideinfos.created_at as reg_date'

      )
      ->join('users', 'users.id', '=', 'brideinfos.user_id')
      ->leftJoin('tvc_committees', 'brideinfos.user_id', '=', 'tvc_committees.user_id')
      ->leftJoin('psc_meetings', 'psc_meetings.user_id', '=', 'brideinfos.user_id')
      ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
      ->leftJoin('districts', 'districts.id', '=', 'users.district')
      ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
      ->where('users.district', $district)
      ->whereIn('brideinfos.user_id', function($query) {
        $query->select('user_id')->from('psc_meetings');
        })
    ->where('psc_meetings.concern', 'Rejected')
    ->where('brideinfos.source', 'MKB')
    ->orderby('psc_meetings.created_at', 'DESC')
      ->get();

    //   dd($pwd);

      return view('DD.pscrejected', compact('pwd'));
    }


    public function bopresponse()
    {

      $district = Auth::user()->district;
      $year = request('year');

      $query = DB::connection('mysql10')
      ->table('brideinfos')
      ->select(
          'brideinfos.*',
          'users.id as uid',
          'districts.name as dname',
          'tehsils.tehsil_name as tehsil',
          'brideparents.braddress',
          'tvc_committees.*',
          'accounts.responsemessage',
          'brideinfos.created_at as reg_date'
      )
      ->join('users', 'users.id', '=', 'brideinfos.user_id')
      ->leftJoin('tvc_committees', 'brideinfos.user_id', '=', 'tvc_committees.user_id')
      ->leftJoin('accounts', 'accounts.user_id', '=', 'brideinfos.user_id')
      ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
      ->leftJoin('districts', 'districts.id', '=', 'users.district')
      ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
      ->where('users.district', $district)
      ->where('brideinfos.source', '!=', 'MKB')
      ->whereIn('brideinfos.user_id', function($query) {
        $query->select('user_id')->from('accounts');
        })
    ->where('accounts.bopresponse', '0')
    ->whereNull('accounts.data_update');

      if (in_array($year, ['2024-25', '2024-2025'])) {
          $query->where('accounts.created_at', '<', '2025-07-18 00:00:00');
      } elseif (in_array($year, ['2025-26', '2025-2026'])) {
          $query->where('accounts.created_at', '>', '2025-07-18 00:00:00')
                ->where('accounts.created_at', '<=', '2026-02-16 00:00:00');
      } elseif (in_array($year, ['2026-27', '2026-2027'])) {
          $query->where('accounts.created_at', '>', '2026-02-16 00:00:00');
      }

      $pwd = $query->orderby('accounts.created_at', 'DESC')->get();

    //   dd($pwd);

      return view('DD.bopresponse', compact('pwd'));
    }

        public function bopsuccessresponse()
    {

      $district = Auth::user()->district;
      $year = request('year');

      $query = DB::connection('mysql10')
      ->table('brideinfos')
      ->select(
          'brideinfos.*',
          'users.id as uid',
          'districts.name as dname',
          'tehsils.tehsil_name as tehsil',
          'brideparents.braddress',
          'tvc_committees.*',
          'accounts.responsemessage',
          'brideinfos.created_at as reg_date'
      )
      ->join('users', 'users.id', '=', 'brideinfos.user_id')
      ->leftJoin('tvc_committees', 'brideinfos.user_id', '=', 'tvc_committees.user_id')
    ->leftJoin('bopaccounts', 'brideinfos.user_id', '=', 'bopaccounts.user_id')
      ->leftJoin('accounts', 'accounts.user_id', '=', 'brideinfos.user_id')
      ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
      ->leftJoin('districts', 'districts.id', '=', 'users.district')
      ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
      ->where('users.district', $district)
      ->where('brideinfos.source', '!=', 'MKB')
      ->whereIn('brideinfos.user_id', function($query) {
        $query->select('user_id')->from('accounts');
        })
    ->where('accounts.bopresponse', '1')
    ->where('bopaccounts.wedding', NULL)
    ->whereNull('accounts.data_update');

      if (in_array($year, ['2024-25', '2024-2025'])) {
          $query->where('accounts.created_at', '<', '2025-07-18 00:00:00');
      } elseif (in_array($year, ['2025-26', '2025-2026'])) {
          $query->where('accounts.created_at', '>', '2025-07-18 00:00:00')
                ->where('accounts.created_at', '<=', '2026-02-16 00:00:00');
      } elseif (in_array($year, ['2026-27', '2026-2027'])) {
          $query->where('accounts.created_at', '>', '2026-02-16 00:00:00');
      }

      $pwd = $query->orderby('accounts.created_at', 'DESC')->get();

    //   dd($pwd);

      return view('DD.bopsuccessresponse', compact('pwd'));
    }

    public function updatedbopresponse()
    {

      $district = Auth::user()->district;
      $year = request('year');

      $query = DB::connection('mysql10')
      ->table('brideinfos')
      ->select(
          'brideinfos.*',
          'users.id as uid',
          'districts.name as dname',
          'tehsils.tehsil_name as tehsil',
          'brideparents.braddress',
          'tvc_committees.*',
          'accounts.responsemessage',
          'accounts.data_update',
        'brideinfos.created_at as reg_date'

      )
      ->join('users', 'users.id', '=', 'brideinfos.user_id')
      ->leftJoin('tvc_committees', 'brideinfos.user_id', '=', 'tvc_committees.user_id')
      ->leftJoin('accounts', 'accounts.user_id', '=', 'brideinfos.user_id')
      ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
      ->leftJoin('districts', 'districts.id', '=', 'users.district')
      ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
      ->where('users.district', $district)
      ->where('brideinfos.source', '!=', 'MKB')
      ->whereIn('brideinfos.user_id', function($query) {
        $query->select('user_id')->from('accounts');
        })
    ->where('accounts.data_update', '1');

      if (in_array($year, ['2024-25', '2024-2025'])) {
          $query->where('accounts.created_at', '<', '2025-07-18 00:00:00');
      } elseif (in_array($year, ['2025-26', '2025-2026'])) {
          $query->where('accounts.created_at', '>', '2025-07-18 00:00:00')
                ->where('accounts.created_at', '<=', '2026-02-16 00:00:00');
      } elseif (in_array($year, ['2026-27', '2026-2027'])) {
          $query->where('accounts.created_at', '>', '2026-02-16 00:00:00');
      }

      $pwd = $query->orderby('accounts.created_at', 'DESC')->get();

    //   dd($pwd);

      return view('DD.updatedbopresponse', compact('pwd'));
    }

 public function mkbbopresponse()
    {

      $district = Auth::user()->district;

      $pwd = DB::connection('mysql10')
      ->table('brideinfos')
      ->select(
          'brideinfos.*',
          'users.id as uid',
          'districts.name as dname',
          'tehsils.tehsil_name as tehsil',
          'brideparents.braddress',
          'tvc_committees.*',
          'accounts.responsemessage',
          'brideinfos.created_at as reg_date'
      )
      ->join('users', 'users.id', '=', 'brideinfos.user_id')
      ->leftJoin('tvc_committees', 'brideinfos.user_id', '=', 'tvc_committees.user_id')
      ->leftJoin('accounts', 'accounts.user_id', '=', 'brideinfos.user_id')
      ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
      ->leftJoin('districts', 'districts.id', '=', 'users.district')
      ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
      ->where('users.district', $district)
      ->where('brideinfos.source', 'MKB')
      ->whereIn('brideinfos.user_id', function($query) {
        $query->select('user_id')->from('accounts');
        })
    ->where('accounts.bopresponse', '0')
    ->whereNull('accounts.data_update')
    ->orderby('accounts.created_at', 'DESC')


      ->get();

    //   dd($pwd);

      return view('DD.bopresponse', compact('pwd'));
    }

        public function mkbbopsuccessresponse()
    {

      $district = Auth::user()->district;

      $pwd = DB::connection('mysql10')
      ->table('brideinfos')
      ->select(
          'brideinfos.*',
          'users.id as uid',
          'districts.name as dname',
          'tehsils.tehsil_name as tehsil',
          'brideparents.braddress',
          'tvc_committees.*',
          'accounts.responsemessage',
          'brideinfos.created_at as reg_date'
      )
      ->join('users', 'users.id', '=', 'brideinfos.user_id')
      ->leftJoin('tvc_committees', 'brideinfos.user_id', '=', 'tvc_committees.user_id')
    ->leftJoin('bopaccounts', 'brideinfos.user_id', '=', 'bopaccounts.user_id')
      ->leftJoin('accounts', 'accounts.user_id', '=', 'brideinfos.user_id')
      ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
      ->leftJoin('districts', 'districts.id', '=', 'users.district')
      ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
      ->where('users.district', $district)
      ->where('brideinfos.source', 'MKB')
      ->whereIn('brideinfos.user_id', function($query) {
        $query->select('user_id')->from('accounts');
        })
    ->where('accounts.bopresponse', '1')
    ->where('bopaccounts.wedding', NULL)
    ->whereNull('accounts.data_update')
    ->orderby('accounts.created_at', 'DESC')
      ->get();

    //   dd($pwd);

      return view('DD.bopsuccessresponse', compact('pwd'));
    }

    public function mkbupdatedbopresponse()
    {

      $district = Auth::user()->district;

      $pwd = DB::connection('mysql10')
      ->table('brideinfos')
      ->select(
          'brideinfos.*',
          'users.id as uid',
          'districts.name as dname',
          'tehsils.tehsil_name as tehsil',
          'brideparents.braddress',
          'tvc_committees.*',
          'accounts.responsemessage',
          'accounts.data_update',
        'brideinfos.created_at as reg_date'

      )
      ->join('users', 'users.id', '=', 'brideinfos.user_id')
      ->leftJoin('tvc_committees', 'brideinfos.user_id', '=', 'tvc_committees.user_id')
      ->leftJoin('accounts', 'accounts.user_id', '=', 'brideinfos.user_id')
      ->leftJoin('brideparents', 'users.id', '=', 'brideparents.user_id')
      ->leftJoin('districts', 'districts.id', '=', 'users.district')
      ->leftJoin('tehsils', 'tehsils.id', '=', 'users.tehsil')
      ->where('users.district', $district)
      ->where('brideinfos.source', 'MKB')
      ->whereIn('brideinfos.user_id', function($query) {
        $query->select('user_id')->from('accounts');
        })
    ->where('accounts.data_update', '1')
    ->orderby('accounts.created_at', 'DESC')


      ->get();

    //   dd($pwd);

      return view('DD.updatedbopresponse', compact('pwd'));
    }



    public function pscapplidetail($id)
    {

      $pwd = DB::connection('mysql10')
      ->table('brideinfos')
      ->select('*')
      ->leftJoin('groominfos', 'brideinfos.user_id', '=', 'groominfos.user_id')
      ->leftJoin('brideparents', 'brideinfos.user_id', '=', 'brideparents.user_id')
      ->leftJoin('groomparents', 'groomparents.user_id', '=', 'brideinfos.user_id')
      ->leftJoin('attachments', 'attachments.user_id', '=', 'brideinfos.user_id')
      ->where('brideinfos.user_id', $id)
      ->get();


      $accounts = DB::connection('mysql10')
      ->table('accounts')
      ->select('districts.name as dname','tehsils.tehsil_name as teh_name','accounts.*')
      ->leftJoin('districts', 'districts.id', '=', 'accounts.district')
      ->leftJoin('tehsils', 'tehsils.id', '=', 'accounts.tehsil')
      ->where('accounts.user_id', $id)->get();


      $tvc = DB::connection('mysql10')->table('tvcverifications')->where('tvcverifications.user_id', $id)->get();

      $tvc_committees = DB::connection('mysql10')->table('tvc_committees')
      ->leftJoin('tvc_meetings', 'tvc_meetings.meeting_id', '=', 'tvc_committees.meeting_id')
      ->select('*')
      ->where('tvc_committees.user_id', $id)->get();

      $psc_committees = DB::connection('mysql10')->table('pscs')
      ->leftJoin('psc_meetings', 'psc_meetings.meeting_id', '=', 'pscs.meeting_id')
      ->select('*')
      ->where('psc_meetings.user_id', $id)->get();


      return view('DD.pscapplidetail', compact('pwd','tvc','id','tvc_committees','accounts','psc_committees'));
    }



}
