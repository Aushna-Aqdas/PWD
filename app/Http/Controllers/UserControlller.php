<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Districtofd;
use App\Models\Bdistrict;
use App\Models\Mboard;
use App\Models\School;
use App\Models\EditUserRequest;
use Spatie\Permission\Models\Role;
use DB;
use Hash;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use Illuminate\Support\Arr;

class UserControlller extends Controller
{


// edit rights in crpd dashboard
public function editCredentials(Request $request)
    {
        ini_set('max_execution_time', 300);
        ini_set('memory_limit', '256M');

        // Get filter parameters from request
        $districtId = $request->input('district');
        $boardId = $request->input('board');

        // Main optimized query based on your SQL
        $query = DB::table('model_has_roles')
            ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
            ->join('users', 'users.id', '=', 'model_has_roles.model_id')
            ->leftJoin('bdistricts', 'bdistricts.id', '=', 'users.district')
            ->leftJoin('mboards', 'mboards.id', '=', 'users.board')
            ->leftJoin('btehsils', 'btehsils.id', '=', 'users.tehsil')
            ->where('model_has_roles.model_type', 'App\Models\User')
            ->whereNotIn('roles.id', [1, 2, 15, 35])
            ->select([
                'users.id',
                'users.name',
                'users.email',
                'users.phoneno',
                'users.cnic',
                'users.district',
                'users.board',
                'users.tehsil',
                'bdistricts.name as district_name',
                'mboards.name as board_name',
                'btehsils.name as tehsil_name',
                DB::raw('GROUP_CONCAT(roles.name SEPARATOR ", ") as role_names'),
                DB::raw('GROUP_CONCAT(roles.id SEPARATOR ", ") as role_ids')
            ])
            ->groupBy('users.id');

        // Apply filters if provided
        if ($districtId) {
            $query->where('users.district', $districtId);
        }

        if ($boardId) {
            $query->where('users.board', $boardId);
        }

        // Order by user ID descending
        $query->orderBy('users.id', 'DESC');

        // Paginate results
        $data = $query->paginate(15)->appends($request->except('page'));

        // Get distinct districts and boards for filter dropdowns
        $districts = DB::table('bdistricts')
            ->orderBy('name', 'asc')
            ->pluck('name', 'id')
            ->all();

        // Load boards based on current district filter or all boards
        $boards = [];
        if ($districtId) {
            $boards = DB::table('mboards')
                ->where('bdistrict_id', $districtId)
                ->orderBy('name', 'asc')
                ->pluck('name', 'id')
                ->all();
        } else {
            $boards = DB::table('mboards')
                ->orderBy('name', 'asc')
                ->pluck('name', 'id')
                ->all();
        }

        return view('Director.editcredentials', compact('data', 'districts', 'boards'))
            ->with('i', ($request->input('page', 1) - 1) * 15);
    }

  public function getBoardsByDistrict(Request $request)
    {
        $districtId = $request->get('district_id');
        
        // Debug logging
        \Log::info('AJAX Request received for boards', [
            'district_id' => $districtId,
            'all_params' => $request->all(),
            'ip' => $request->ip()
        ]);

        if (!$districtId) {
            \Log::warning('No district ID provided in AJAX request');
            return response()->json([
                'success' => false,
                'message' => 'District ID is required',
                'boards' => []
            ]);
        }

        try {
            $boards = DB::table('mboards')
                       ->where('bdistrict_id', $districtId)
                       ->orderBy('name', 'asc')
                       ->pluck('name', 'id')
                       ->all();
            
            \Log::info('Boards fetched successfully', [
                'district_id' => $districtId,
                'count' => count($boards),
                'boards' => $boards
            ]);

            return response()->json([
                'success' => true,
                'boards' => $boards
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error fetching boards: ' . $e->getMessage(), [
                'district_id' => $districtId,
                'error' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error fetching boards: ' . $e->getMessage(),
                'boards' => []
            ]);
        }
    }

    public function editUserCredentials($id)
    {
        
        $user = User::find($id);

        if (!$user) {
            abort(404, 'User not found');
        }

        // Get all roles (for dropdown) - NO RESTRICTIONS
        $roles = Role::whereNotIn('id', [1, 2, 15, 35])
                     ->pluck('name', 'name')
                     ->all();

        // Get user's current roles
        $userRole = DB::table('model_has_roles')
                     ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                     ->where('model_id', $id)
                     ->pluck('roles.name')
                     ->all();

        // Get all districts for dropdown
        $districts = DB::table('bdistricts')
                      ->orderBy('name', 'asc')
                      ->pluck('name', 'id')
                      ->all();

        // Get user's current district name
        $currentDistrictName = '';
        if ($user->district) {
            $district = DB::table('bdistricts')->where('id', $user->district)->first();
            $currentDistrictName = $district ? $district->name : '';
        }

        // Get boards for the user's current district
        $boards = [];
        if ($user->district) {
            $boards = DB::table('mboards')
                       ->where('bdistrict_id', $user->district)
                       ->orderBy('name', 'asc')
                       ->pluck('name', 'id')
                       ->all();
        }

        // Get user's current board name
        $currentBoardName = '';
        if ($user->board) {
            $board = DB::table('mboards')->where('id', $user->board)->first();
            $currentBoardName = $board ? $board->name : '';
        }

        return view('Director.editusercredentials', compact(
            'user',
            'roles',
            'userRole',
            'districts',
            'boards',
            'currentDistrictName',
            'currentBoardName'
        ));
    }

    public function updateUserCredentials(Request $request, $id)
{
    $user = User::findOrFail($id);

    $request->validate([
        'name'      => 'required|string|max:255',
        'cnic'      => 'required|string|max:20',
        'phoneno'   => 'nullable|string|max:20',
        'email'     => 'required|email|unique:users,email,' . $id,
        'district'  => 'nullable|exists:bdistricts,id',
        'board'     => 'nullable|exists:mboards,id',
        'password'  => 'nullable|same:confirm-password|min:8',
        'roles'     => 'required|array|min:1',
        'roles.*'   => 'exists:roles,name',
    ]);

    $roleNames = is_array($request->roles) ? implode(', ', $request->roles) : '';
    $roleIds   = Role::whereIn('name', $request->roles ?? [])->pluck('id')->implode(',');

    EditUserRequest::create([
        'user_id'     => $user->id,
        'name'        => $request->name,
        'email'       => $request->email,
        'phoneno'     => $request->phoneno,
        'cnic'        => $request->cnic,
        'password'    => $request->filled('password') ? Hash::make($request->password) : null,
        'district_id' => $request->district,
        'board_id'    => $request->board,
        'tehsil_id'   => $user->tehsil_id,
        'role_ids'    => $roleIds,
        'role_names'  => $roleNames,
        'approval'    => 0, // pending
    ]);

    return redirect()
        ->route('Director.editcredentials')
        ->with('success', 'Edit request submitted successfully. It will be reviewed soon.');
}



public function getAllSchools()
{
    return DB::table('schools')->get();
}



    
    public function index(Request $request)
    {
        $data = User::orderBy('id','DESC')->paginate(5);
        return view('users.index',compact('data'))
            ->with('i', ($request->input('page', 1) - 1) * 5);
    }
    public function serviceprovider_search(Request $request)
    {
        $search = $request->input('q');
        $perPage = 10; // Define the number of results per page

        $data = User::role('serviceprovider')
            ->where(function($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%")
                      ->orWhere('cnic', 'LIKE', "%{$search}%");
            })
            ->paginate($perPage);

        return view('serviceprovider.serviceprovideruser', compact('data'))
               ->with('i', (request()->input('page', 1) - 1) * $perPage);
    }

    public function search(Request $request)
    {
        $search = $request->input('q');
        $data   = User::query()
            ->where('name', 'LIKE', "%{$search}%")
            ->orWhere('email', 'LIKE', "%{$search}%")
            ->orWhere('cnic', 'LIKE', "%{$search}%")
            ->get();
        return view('users.search', compact('data'))->with('i');
    }
    public function msosearch(Request $request)
    {

        $search = $request->input('q');

            $data = User::query()
                ->where('board', auth()->user()->board)
                ->whereHas('roles', function ($query) {
                    $query->where('name', 'user');
                })
                ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
                ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
                ->select('users.*', 'assessmentreports.regnum', 'users.cnic', 'users.crms')
                ->where(function ($query) use ($search) {
                    $query->where('name', 'LIKE', "%{$search}%")
                          ->orWhere('users.email', 'LIKE', "%{$search}%")
                          ->orWhere('users.cnic', 'LIKE', "%{$search}%")
                          ->orWhere('users.crms', 'LIKE', "%{$search}%")
                          ->orWhere('assessmentreports.regnum', 'LIKE', "%{$search}%");
                })
                ->orderBy('id', 'DESC')
                ->paginate(5);

        return view('users.msosearch', compact('data'))->with('i');
    }
    public function isMaryamUser(): bool
    {
        if (!auth()->check()) {
            return false;
        }
        $u = auth()->user();
        return $u->email === 'maryam@pwd.local' 
            || $u->email === 'admin@pwd.local' 
            || stripos($u->email, 'maryam') !== false 
            || stripos($u->name, 'maryam') !== false;
    }

    public function create()
    {
        $roles = Role::pluck('name','name')->all();
        return view('users.create',compact('roles'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name'      => 'required',
            'cnic'      => 'required',
            'province'  => '',
            'division'  => '',
            'district'  => '',
            'board'     => '',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|same:confirm-password',
            'roles'     => 'required'
        ]);

        $input = $request->all();
        $input['password'] = Hash::make($input['password']);
        if (in_array('SEDverifier', (array)$request->roles)) {
            $input['board'] = $request->school_id; 
        }
        $user = User::create($input);
        try {
            $user->syncRoles((array)$request->input('roles'));
        } catch (\Throwable $e) {
            foreach ((array)$request->input('roles') as $roleName) {
                $role = Role::where('name', $roleName)->first();
                if ($role) {
                    DB::table('model_has_roles')->insert([
                        'role_id' => $role->id,
                        'model_type' => 'App\Models\User',
                        'model_id' => $user->id
                    ]);
                }
            }
        }
        if (function_exists('app') && class_exists(\Spatie\Permission\PermissionRegistrar::class)) {
            app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
        }
        return redirect()->route('users.index')
                        ->with('success','User created successfully');
    }
    public function show($id)
    {
        $user = User::find($id);
        return view('users.show',compact('user'));
    }
    public function edit($id)
    {
        $user     = User::find($id);
        $roles    = Role::pluck('name','name')->all();
        $userRole = $user->roles->pluck('name','name')->all();
        $schools = School::orderBy('school_name','asc')->get();
        return view('users.edit',compact('user','roles','userRole','schools'));
    }
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required',
            'cnic' => 'required',
            'province'=>'',
            'district' => '',
            'board' => '',
            'email' => 'required|email|unique:users,email,'.$id,
            'password' => 'same:confirm-password',
            'roles' => 'required'
        ]);

        $input = $request->all();
        if(!empty($input['password'])){
            $input['password'] = Hash::make($input['password']);
        }else{
            $input = Arr::except($input,array('password'));
        }
        $user = User::find($id);
        if (in_array('SEDverifier', $request->roles ?? [])) {
        $input['board'] = $request->school_id;
        $input['school_id'] = null; 
       } else {
        $input['board'] = $request->board;
        $input['school_id'] = null;
        }
        // $user = User::find($id);
        $user->update($input);

        // Safely sync multiple roles without crashing or cache issues
        try {
            $user->syncRoles((array)$request->input('roles'));
        } catch (\Throwable $e) {
            DB::table('model_has_roles')->where('model_id', $id)->delete();
            foreach ((array)$request->input('roles') as $roleName) {
                $role = Role::where('name', $roleName)->first();
                if ($role) {
                    DB::table('model_has_roles')->insert([
                        'role_id' => $role->id,
                        'model_type' => 'App\Models\User',
                        'model_id' => $id
                    ]);
                }
            }
        }
        if (function_exists('app') && class_exists(\Spatie\Permission\PermissionRegistrar::class)) {
            app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
        }

        return redirect()->route('users.index')
                        ->with('success','User updated successfully');
    }



    public function exportexcel($ext)
    {
      if(auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare'))
      {
        $user_district  = auth()->user()->district;
        $types          = User::select(
        'bdistricts.name as dname',
        'mboards.name as bname',
        'mboards.id as bid',
        \DB::raw('COUNT(DISTINCT CASE when assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd'),
        \DB::raw('COUNT(DISTINCT CASE WHEN docforms.typeofd in ("7","6") and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy'),
        \DB::raw('COUNT(DISTINCT CASE WHEN docforms.typeofd in ("7","6") and pwdpinfos.gender = "Female" and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy'),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand"),
        \DB::raw("COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning"),
        \DB::raw("COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual"),
        \DB::raw("COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork"),
        \DB::raw("COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork"),
        \DB::raw("COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork"),
      )
      ->join('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
      ->join('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'assessmentreports.pwdpinfos_id')
      ->join('bdistricts', 'bdistricts.id', '=', 'assessmentreports.adistrict')
      ->join('mboards', 'mboards.id', '=', 'assessmentreports.aboard')
      ->where('bdistricts.id', '=', $user_district)
      ->groupBy('mboards.name')
      ->orderBy('mboards.id')->get();
      }
      else {

      $types = User::select(
          'bdistricts.name as dname',
          'mboards.name as bname',
          'mboards.id as bid',
          \DB::raw('COUNT(DISTINCT CASE when assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd'),
          \DB::raw('COUNT(DISTINCT CASE WHEN docforms.typeofd in ("7","6") and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy'),
          \DB::raw('COUNT(DISTINCT CASE WHEN docforms.typeofd in ("7","6") and pwdpinfos.gender = "Female" and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy'),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand"),
          \DB::raw("COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning"),
          \DB::raw("COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual"),
          \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual"),
          \DB::raw("COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork"),
          \DB::raw("COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork"),
          \DB::raw("COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork"),
      )
      ->join('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
      ->join('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'assessmentreports.pwdpinfos_id')
      ->join('bdistricts', 'bdistricts.id', '=', 'assessmentreports.adistrict')
      ->join('mboards', 'mboards.id', '=', 'assessmentreports.aboard')
      ->groupBy('mboards.name')
      ->orderBy('mboards.id')->get();
      }

      $spreadsheet = new Spreadsheet();
      $sheet = $spreadsheet->getActiveSheet();
      $sheet->setCellValue('A1', 'District Name');
      $sheet->setCellValue('B1', 'Board Name');
      $sheet->setCellValue('C1', 'Total PWD');
      $sheet->setCellValue('D1', 'Total Physical Impaird');
      $sheet->setCellValue('E1', 'Female Physical Impaird');
      $sheet->setCellValue('F1', 'Male Physical Impaird');
      $sheet->setCellValue('G1', 'Trans* Physical Impaird');
      $sheet->setCellValue('H1', 'Total Visual Impaired');
      $sheet->setCellValue('I1', 'Female Visual Impaired');
      $sheet->setCellValue('J1', 'Male Visual Impaired');
      $sheet->setCellValue('K1', 'Trans* Visual Impaired');
      $sheet->setCellValue('L1', 'Total Hearing Impaired');
      $sheet->setCellValue('M1', 'Female Hearing Impaired');
      $sheet->setCellValue('N1', 'Male Hearing Impaired');
      $sheet->setCellValue('O1', 'Trans* Hearing Impaired');
      $sheet->setCellValue('P1', 'Total Intellectual Impaired');
      $sheet->setCellValue('Q1', 'Female Intellectual Impaired');
      $sheet->setCellValue('R1', 'Male Intellectual Impaired');
      $sheet->setCellValue('S1', 'Trans* Intellectual Impaired');
      $sheet->setCellValue('T1', 'Total Non-Willebrand');
      $sheet->setCellValue('U1', 'Female Non-Willebrand');
      $sheet->setCellValue('V1', 'Male Non-Willebrand');
      $sheet->setCellValue('W1', 'Trans* Non-Willebrand');
      $sheet->setCellValue('X1', 'Fit to work');
      $sheet->setCellValue('Y1', 'Not Fit to work');
      $sheet->setCellValue('Z1', 'Not Define Fit to work');
      //   second Row
      $totalpwd = $phy  = $mphy = $fphy = $tphy = $vis = $visab = $mvis = $fvis = $tvis = $willibrand = $fwillibrand = $mwillibrand = $twillibrand = $intellectual = $intellectualabs = $mintellectual = $fintellectual = $tintellectual = $hearning = $hearningabs = $mhearning = $fhearning = $thearning = $fittowork = $notfittowork = $notdefinefittowork = 0;
      foreach($types as $totaldab)
      {
          $totalpwd +=    $totaldab->totalpwd;
          $phy +=         $totaldab->phy;
          $mphy +=        $totaldab->mphy;
          $fphy +=        $totaldab->fphy;
          $tphy +=        $totaldab->tphy;
          $vis +=         $totaldab->vis;
          $mvis +=        $totaldab->mvis;
          $fvis +=        $totaldab->fvis;
          $tvis +=        $totaldab->tvis;
          $intellectual += $totaldab->intellectual;
          $mintellectual += $totaldab->mintellectual;
          $fintellectual += $totaldab->fintellectual;
          $tintellectual += $totaldab->tintellectual;
          $hearning +=    $totaldab->hearning;
          $mhearning +=    $totaldab->mhearning;
          $fhearning +=    $totaldab->fhearning;
          $thearning +=    $totaldab->thearning;
          $willibrand +=    $totaldab->willibrand;
          $mwillibrand +=    $totaldab->mwillibrand;
          $fwillibrand +=    $totaldab->fwillibrand;
          $twillibrand +=    $totaldab->twillibrand;
          $fittowork +=    $totaldab->fittowork;
          $notfittowork +=    $totaldab->notfittowork;
          $notdefinefittowork +=    $totaldab->notdefinefittowork;
      }
          $sheet->setCellValue('A2', 'Total');
          $sheet->setCellValue('B2', 'Count');
          $sheet->setCellValue('c2', $totalpwd);
          $sheet->setCellValue('D2', $phy);
          $sheet->setCellValue('E2', $mphy);
          $sheet->setCellValue('F2', $fphy);
          $sheet->setCellValue('G2', $tphy);
          $sheet->setCellValue('H2', $vis);
          $sheet->setCellValue('I2', $mvis);
          $sheet->setCellValue('J2', $fvis);
          $sheet->setCellValue('K2', $tvis);
          $sheet->setCellValue('L2', $hearning);
          $sheet->setCellValue('M2', $mhearning);
          $sheet->setCellValue('N2', $fhearning);
          $sheet->setCellValue('O2', $thearning);
          $sheet->setCellValue('P2', $intellectual);
          $sheet->setCellValue('Q2', $mintellectual);
          $sheet->setCellValue('R2', $fintellectual);
          $sheet->setCellValue('S2', $tintellectual);
          $sheet->setCellValue('T2', $willibrand);
          $sheet->setCellValue('U2', $mwillibrand);
          $sheet->setCellValue('V2', $fwillibrand);
          $sheet->setCellValue('W2', $twillibrand);
          $sheet->setCellValue('X2', $fittowork);
          $sheet->setCellValue('Y2', $notfittowork);
          $sheet->setCellValue('Z2', $notdefinefittowork);
      $rows = 3;
      foreach($types as $type){
          $sheet->setCellValue('A'. $rows, $type->dname);
          $sheet->setCellValue('B'. $rows, $type->bname);
          $sheet->setCellValue('c'. $rows, $type->totalpwd);
          $sheet->setCellValue('D'. $rows, $type->phy);
          $sheet->setCellValue('E'. $rows, $type->mphy);
          $sheet->setCellValue('F'. $rows, $type->fphy);
          $sheet->setCellValue('G'. $rows, $type->tphy);
          $sheet->setCellValue('H'. $rows, $type->vis);
          $sheet->setCellValue('I'. $rows, $type->mvis);
          $sheet->setCellValue('J'. $rows, $type->fvis);
          $sheet->setCellValue('K'. $rows, $type->tvis);
          $sheet->setCellValue('L'. $rows, $type->hearning);
          $sheet->setCellValue('M'. $rows, $type->mhearning);
          $sheet->setCellValue('N'. $rows, $type->fhearning);
          $sheet->setCellValue('O'. $rows, $type->thearning);
          $sheet->setCellValue('P'. $rows, $type->intellectual);
          $sheet->setCellValue('Q'. $rows, $type->mintellectual);
          $sheet->setCellValue('R'. $rows, $type->fintellectual);
          $sheet->setCellValue('S'. $rows, $type->tintellectual);
          $sheet->setCellValue('T'. $rows, $type->willibrand);
          $sheet->setCellValue('U'. $rows, $type->mwillibrand);
          $sheet->setCellValue('V'. $rows, $type->fwillibrand);
          $sheet->setCellValue('W'. $rows, $type->twillibrand);
          $sheet->setCellValue('X'. $rows, $type->fittowork);
          $sheet->setCellValue('Y'. $rows, $type->notfittowork);
          $sheet->setCellValue('Z'. $rows, $type->notdefinefittowork);
      $rows++;
      }
      $fileName = "report.".$ext;

      if($ext == 'xlsx') {
      $writer = new Xlsx($spreadsheet);
      } else if($ext == 'xls') {
      $writer = new Xls($spreadsheet);
      }
      $writer->save("export/".$fileName);
      header("Content-Type: application/vnd.ms-excel");
      return redirect(url('/')."/export/".$fileName);
    }
    public function exceldab (Request $request, $ext)
    {
      $types = User::select(
        'bdistricts.name as dname',
        'mboards.name as bname',
        'mboards.id as bid',
        \DB::raw('COUNT(DISTINCT CASE when assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd'),
        \DB::raw('COUNT(DISTINCT CASE WHEN docforms.typeofd in ("7","6") and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy'),
        \DB::raw('COUNT(DISTINCT CASE WHEN docforms.typeofd in ("7","6") and pwdpinfos.gender = "Female" and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy'),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand"),
        \DB::raw("COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning"),
        \DB::raw("COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual"),
        \DB::raw("COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual"),
        \DB::raw("COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork"),
        \DB::raw("COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork"),
        \DB::raw("COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork"),
      )
      ->join('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
      ->join('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->leftJoin('docforms', 'docforms.pwdpinfos_id', '=', 'assessmentreports.pwdpinfos_id')
      ->join('bdistricts', 'bdistricts.id', '=', 'assessmentreports.adistrict')
      ->join('mboards', 'mboards.id', '=', 'assessmentreports.aboard')
      ->groupBy('mboards.name')
      ->orderBy('mboards.id');
      // P - done
      if ($request->aprovince != NULL && $request->adistrict == NULL && $request->aboard == NULL && $request->from_date == NULL && $request->to_date == NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL && $request->religion == NULL) {
        $types->where(function ($types) use ($request) {
          $types->where('assessmentreports.aprovince', $request->aprovince);
        });
      }
      // PD - done
      elseif ($request->aprovince != NULL && $request->adistrict != NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL) {
        $types->where(function ($types) use ($request) {
          $types->where('assessmentreports.aprovince', $request->aprovince)
          ->where('assessmentreports.adistrict', $request->adistrict);
        });
      }
      // PDB - done
      elseif ($request->adistrict != NULL && $request->adistrict != NULL && $request->aboard != NULL && $request->from_date == NULL && $request->to_date == NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL) {
        $types->where(function ($types) use ($request) {
          $types->where('assessmentreports.aprovince', $request->aprovince)
          ->where('assessmentreports.adistrict', $request->adistrict)
          ->where('assessmentreports.aboard', $request->aboard);
        });
      }
      // date_to_from - done
      elseif ($request->aprovince == NULL && $request->adistrict == NULL && $request->from_date != NULL && $request->to_date != NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL) {
        $fromDate = $request->from_date;
        $toDate = $request->to_date;
        $types->where(function ($types) use ($fromDate, $toDate){
          $types->whereBetween('pwdpinfos.regdate', [$fromDate, $toDate]);
        });
      }
      // P-date2to4 - done
      elseif ($request->aprovince != NULL && $request->adistrict == '' && $request->aboard == ''  && $request->from_date != NULL && $request->to_date != NULL &&  $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL) {
        $fromDate = $request->from_date;
        $toDate = $request->to_date;
        $types->where(function ($types) use ($request, $fromDate, $toDate){
          $types->where('assessmentreports.aprovince', $request->aprovince)
          ->whereBetween('pwdpinfos.regdate', [$fromDate, $toDate]);
        });
      }
      // PDB-Date - done
      elseif ($request->aprovince != NULL && $request->adistrict != NULL && $request->aboard != NULL && $request->from_date != NULL && $request->to_date != NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL) {
        $fromDate = $request->from_date;
        $toDate = $request->to_date;
        $types->where(function ($types) use ($request, $fromDate, $toDate) {
          $types->where('assessmentreports.aprovince', $request->aprovince)
          ->where('assessmentreports.adistrict', $request->adistrict)
          ->where('assessmentreports.aboard', $request->aboard)
          ->whereBetween('pwdpinfos.regdate', [$fromDate, $toDate]);
        });
      }
      // PD-Date - done
      elseif ($request->aprovince != NULL && $request->adistrict != NULL && $request->aboard == '' && $request->from_date != NULL && $request->to_date != NULL  && $request->quatered == NULL && $request->yearwise == NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL) {
        $fromDate = $request->from_date;
        $toDate = $request->to_date;
        $types->where(function ($types) use ($request, $fromDate, $toDate) {
          $types->where('assessmentreports.aprovince', $request->aprovince)
          ->where('assessmentreports.adistrict', $request->adistrict)
          ->whereBetween('pwdpinfos.regdate', [$fromDate, $toDate]);
        });
      }
      // Age - done
      elseif ($request->aprovince == NULL && $request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL && $request->quatered == NULL && $request->yearwise == NULL && $request->toage != NULL && $request->fromage != NULL && $request->type == NULL && $request->gender == NULL && $request->fit == NULL) {
        $types->where(function ($types) use ($request) {
          $types->whereRaw("DATE_FORMAT(FROM_DAYS(DATEDIFF(NOW(), pwdpinfos.dob)), '%Y') + 0 BETWEEN ? AND ?", [$request->fromage, $request->toage]);
        });
      }
      // Yearwise -- done
      elseif ($request->aprovince == NULL && $request->adistrict == NULL && $request->aboard == '' && $request->from_date == NULL && $request->to_date == NULL  && $request->quatered == NULL && $request->yearwise != NULL && $request->toage == NULL && $request->fromage == NULL && $request->type == NULL && $request->gender == '' && $request->fit == NULL)
      {
        $types->where(function ($types) use ($request) {
          $types->where('pwdpinfos.regdate', 'LIKE', $request->yearwise . '%');
        });
      }
      $types = $types->get();

      $spreadsheet = new Spreadsheet();
      $sheet = $spreadsheet->getActiveSheet();
      $sheet->setCellValue('A1', 'District Name');
      $sheet->setCellValue('B1', 'Board Name');
      $sheet->setCellValue('C1', 'Total PWD');
      $sheet->setCellValue('D1', 'Total Physical Impaird');
      $sheet->setCellValue('E1', 'Female Physical Impaird');
      $sheet->setCellValue('F1', 'Male Physical Impaird');
      $sheet->setCellValue('G1', 'Trans* Physical Impaird');
      $sheet->setCellValue('H1', 'Total Visual Impaired');
      $sheet->setCellValue('I1', 'Female Visual Impaired');
      $sheet->setCellValue('J1', 'Male Visual Impaired');
      $sheet->setCellValue('K1', 'Trans* Visual Impaired');
      $sheet->setCellValue('L1', 'Total Hearing Impaired');
      $sheet->setCellValue('M1', 'Female Hearing Impaired');
      $sheet->setCellValue('N1', 'Male Hearing Impaired');
      $sheet->setCellValue('O1', 'Trans* Hearing Impaired');
      $sheet->setCellValue('P1', 'Total Intellectual Impaired');
      $sheet->setCellValue('Q1', 'Female Intellectual Impaired');
      $sheet->setCellValue('R1', 'Male Intellectual Impaired');
      $sheet->setCellValue('S1', 'Trans* Intellectual Impaired');
      $sheet->setCellValue('T1', 'Total Non-Willebrand');
      $sheet->setCellValue('U1', 'Female Non-Willebrand');
      $sheet->setCellValue('V1', 'Male Non-Willebrand');
      $sheet->setCellValue('W1', 'Trans* Non-Willebrand');
      $sheet->setCellValue('X1', 'Fit to work');
      $sheet->setCellValue('Y1', 'Not Fit to work');
      $sheet->setCellValue('Z1', 'Not Define Fit to work');
      //   second Row
      $totalpwd = $phy  = $mphy = $fphy = $tphy = $vis = $visab = $mvis = $fvis = $tvis = $willibrand = $fwillibrand = $mwillibrand = $twillibrand = $intellectual = $intellectualabs = $mintellectual = $fintellectual = $tintellectual = $hearning = $hearningabs = $mhearning = $fhearning = $thearning = $fittowork = $notfittowork = $notdefinefittowork = 0;
      foreach($types as $totaldab)
      {
          $totalpwd +=    $totaldab->totalpwd;
          $phy +=         $totaldab->phy;
          $mphy +=        $totaldab->mphy;
          $fphy +=        $totaldab->fphy;
          $tphy +=        $totaldab->tphy;
          $vis +=         $totaldab->vis;
          $mvis +=        $totaldab->mvis;
          $fvis +=        $totaldab->fvis;
          $tvis +=        $totaldab->tvis;
          $intellectual += $totaldab->intellectual;
          $mintellectual += $totaldab->mintellectual;
          $fintellectual += $totaldab->fintellectual;
          $tintellectual += $totaldab->tintellectual;
          $hearning +=    $totaldab->hearning;
          $mhearning +=    $totaldab->mhearning;
          $fhearning +=    $totaldab->fhearning;
          $thearning +=    $totaldab->thearning;
          $willibrand +=    $totaldab->willibrand;
          $mwillibrand +=    $totaldab->mwillibrand;
          $fwillibrand +=    $totaldab->fwillibrand;
          $twillibrand +=    $totaldab->twillibrand;
          $fittowork +=    $totaldab->fittowork;
          $notfittowork +=    $totaldab->notfittowork;
          $notdefinefittowork +=    $totaldab->notdefinefittowork;
      }
          $sheet->setCellValue('A2', 'Total');
          $sheet->setCellValue('B2', 'Count');
          $sheet->setCellValue('c2', $totalpwd);
          $sheet->setCellValue('D2', $phy);
          $sheet->setCellValue('E2', $mphy);
          $sheet->setCellValue('F2', $fphy);
          $sheet->setCellValue('G2', $tphy);
          $sheet->setCellValue('H2', $vis);
          $sheet->setCellValue('I2', $mvis);
          $sheet->setCellValue('J2', $fvis);
          $sheet->setCellValue('K2', $tvis);
          $sheet->setCellValue('L2', $hearning);
          $sheet->setCellValue('M2', $mhearning);
          $sheet->setCellValue('N2', $fhearning);
          $sheet->setCellValue('O2', $thearning);
          $sheet->setCellValue('P2', $intellectual);
          $sheet->setCellValue('Q2', $mintellectual);
          $sheet->setCellValue('R2', $fintellectual);
          $sheet->setCellValue('S2', $tintellectual);
          $sheet->setCellValue('T2', $willibrand);
          $sheet->setCellValue('U2', $mwillibrand);
          $sheet->setCellValue('V2', $fwillibrand);
          $sheet->setCellValue('W2', $twillibrand);
          $sheet->setCellValue('X2', $fittowork);
          $sheet->setCellValue('Y2', $notfittowork);
          $sheet->setCellValue('Z2', $notdefinefittowork);
      $rows = 3;
      foreach($types as $type)
      {
          $sheet->setCellValue('A'. $rows, $type->dname);
          $sheet->setCellValue('B'. $rows, $type->bname);
          $sheet->setCellValue('c'. $rows, $type->totalpwd);
          $sheet->setCellValue('D'. $rows, $type->phy);
          $sheet->setCellValue('E'. $rows, $type->mphy);
          $sheet->setCellValue('F'. $rows, $type->fphy);
          $sheet->setCellValue('G'. $rows, $type->tphy);
          $sheet->setCellValue('H'. $rows, $type->vis);
          $sheet->setCellValue('I'. $rows, $type->mvis);
          $sheet->setCellValue('J'. $rows, $type->fvis);
          $sheet->setCellValue('K'. $rows, $type->tvis);
          $sheet->setCellValue('L'. $rows, $type->hearning);
          $sheet->setCellValue('M'. $rows, $type->mhearning);
          $sheet->setCellValue('N'. $rows, $type->fhearning);
          $sheet->setCellValue('O'. $rows, $type->thearning);
          $sheet->setCellValue('P'. $rows, $type->intellectual);
          $sheet->setCellValue('Q'. $rows, $type->mintellectual);
          $sheet->setCellValue('R'. $rows, $type->fintellectual);
          $sheet->setCellValue('S'. $rows, $type->tintellectual);
          $sheet->setCellValue('T'. $rows, $type->willibrand);
          $sheet->setCellValue('U'. $rows, $type->mwillibrand);
          $sheet->setCellValue('V'. $rows, $type->fwillibrand);
          $sheet->setCellValue('W'. $rows, $type->twillibrand);
          $sheet->setCellValue('X'. $rows, $type->fittowork);
          $sheet->setCellValue('Y'. $rows, $type->notfittowork);
          $sheet->setCellValue('Z'. $rows, $type->notdefinefittowork);
      $rows++;
      }
        $fileName = "report.".$ext;
        $writer = new Xlsx($spreadsheet);
        $writer->save("export/".$fileName);
        header("Content-Type: application/vnd.ms-excel");
        return redirect(url('/')."/export/".$fileName);
  }

    // end
    public function excelquery (Request $request)
  {
    $req = $request->req;
      // type 1 - EXCEL QUERY done
    if ($req == 'type1') {

      $totaldabs =DB::select("SELECT bdistricts.name as dname,
      mboards.name as bname,
      mboards.id as bid,
      COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
      COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as phy,
      COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
      COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
      COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

      COUNT(DISTINCT Case when docforms.typeofd in ('7','6') and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
      COUNT(DISTINCT Case when docforms.typeofd in ('7','6') and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
      COUNT(DISTINCT Case when docforms.typeofd in ('7','6') and assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork

      FROM users
            INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
            INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
            LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
            INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
            Inner JOIN mboards on mboards.id = assessmentreports.aboard
      GROUP by mboards.name order by mboards.id");
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'District Name');
        $sheet->setCellValue('B1', 'Board Name');
        $sheet->setCellValue('C1', 'Total PWD');
        $sheet->setCellValue('D1', 'Total Physical Impaird');
        $sheet->setCellValue('E1', 'Female Physical Impaird');
        $sheet->setCellValue('F1', 'Male Physical Impaird');
        $sheet->setCellValue('G1', 'Trans* Physical Impaird');
        $sheet->setCellValue('H1', 'Fit to work');
        $sheet->setCellValue('I1', 'Not Fit to work');
        $sheet->setCellValue('J1', 'Not Define Fit to work');
        //   second Row
        $totalpwd = $phy  = $mphy = $fphy = $tphy = $vis = $visab = $mvis = $fvis = $tvis = $willibrand = $fwillibrand = $mwillibrand = $twillibrand = $intellectual = $intellectualabs = $mintellectual = $fintellectual = $tintellectual = $hearning = $hearningabs = $mhearning = $fhearning = $thearning = $fittowork = $notfittowork = $notdefinefittowork = 0;
        foreach($totaldabs as $totaldab)
        {
            $totalpwd +=    $totaldab->totalpwd;
            $phy +=         $totaldab->phy;
            $mphy +=        $totaldab->mphy;
            $fphy +=        $totaldab->fphy;
            $tphy +=        $totaldab->tphy;
            $fittowork +=    $totaldab->fittowork;
            $notfittowork +=    $totaldab->notfittowork;
            $notdefinefittowork +=    $totaldab->notdefinefittowork;
        }
            $sheet->setCellValue('A2', 'Total');
            $sheet->setCellValue('B2', 'Count');
            $sheet->setCellValue('c2', $totalpwd);
            $sheet->setCellValue('D2', $phy);
            $sheet->setCellValue('E2', $mphy);
            $sheet->setCellValue('F2', $fphy);
            $sheet->setCellValue('G2', $tphy);
            $sheet->setCellValue('H2', $fittowork);
            $sheet->setCellValue('I2', $notfittowork);
            $sheet->setCellValue('J2', $notdefinefittowork);
        $rows = 3;
        foreach($totaldabs as $type){
            $sheet->setCellValue('A'. $rows, $type->dname);
            $sheet->setCellValue('B'. $rows, $type->bname);
            $sheet->setCellValue('c'. $rows, $type->totalpwd);
            $sheet->setCellValue('D'. $rows, $type->phy);
            $sheet->setCellValue('E'. $rows, $type->mphy);
            $sheet->setCellValue('F'. $rows, $type->fphy);
            $sheet->setCellValue('G'. $rows, $type->tphy);
            $sheet->setCellValue('H'. $rows, $type->fittowork);
            $sheet->setCellValue('I'. $rows, $type->notfittowork);
            $sheet->setCellValue('J'. $rows, $type->notdefinefittowork);
        $rows++;
        }

              $fileName = "report.xlsx";
              $writer = new Xlsx($spreadsheet);
              $writer->save("export/".$fileName);
              header("Content-Type: application/vnd.ms-excel");
              return redirect(url('/')."/export/".$fileName);
    }
    // type 2 -  EXCEL QUERY done
    elseif ($req == 'type2') {
      $totaldabs =DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
        COUNT(DISTINCT CASE when assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as vis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tvis,

        COUNT(DISTINCT Case when docforms.typeofd  = '9' and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when docforms.typeofd  = '9' and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
        COUNT(DISTINCT Case when docforms.typeofd  = '9' and assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork

        FROM users
              INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
              INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
              LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
              INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
              Inner JOIN mboards on mboards.id = assessmentreports.aboard
        -- where pwdpinfos.regdate>'2021-10-01'
        GROUP by mboards.name order by mboards.id");
      $spreadsheet = new Spreadsheet();
      $sheet = $spreadsheet->getActiveSheet();
      $sheet->setCellValue('A1', 'District Name');
      $sheet->setCellValue('B1', 'Board Name');
      $sheet->setCellValue('C1', 'Total Visual Impaired');
      $sheet->setCellValue('D1', 'Absent Visual Impaired');
      $sheet->setCellValue('E1', 'Male Visual Impaired');
      $sheet->setCellValue('F1', 'Female Visual Impaired');
      $sheet->setCellValue('G1', 'Trans* Visual Impaired');
      $sheet->setCellValue('H1', 'Fit');
      $sheet->setCellValue('I1', 'Not Fit');
      $sheet->setCellValue('J1', 'Not Define Fit');
      //   second Row
      $totalpwd = $phy  = $mphy = $fphy = $tphy = $vis = $visab = $mvis = $fvis = $tvis = $willibrand = $fwillibrand = $mwillibrand = $twillibrand = $intellectual = $intellectualabs = $mintellectual = $fintellectual = $tintellectual = $hearning = $hearningabs = $mhearning = $fhearning = $thearning = $fittowork = $notfittowork = $notdefinefittowork = 0;
      foreach($totaldabs as $totaldab)
      {
          $totalpwd +=    $totaldab->totalpwd;
          $vis +=         $totaldab->vis;
          $mvis +=        $totaldab->mvis;
          $fphy +=        $totaldab->fphy;
          $tphy +=        $totaldab->tphy;
          $fittowork +=    $totaldab->fittowork;
          $notfittowork +=    $totaldab->notfittowork;
          $notdefinefittowork +=    $totaldab->notdefinefittowork;
      }
          $sheet->setCellValue('A2'. $rows, 'Total');
          $sheet->setCellValue('B2'. $rows, 'Count');
          $sheet->setCellValue('C2'. $rows, $vis);
          $sheet->setCellValue('D2'. $rows, $visab);
          $sheet->setCellValue('E2'. $rows, $mvis);
          $sheet->setCellValue('F2'. $rows, $fvis);
          $sheet->setCellValue('G2'. $rows, $tvis);
          $sheet->setCellValue('H2'. $rows, $fittowork);
          $sheet->setCellValue('I2'. $rows, $notfittowork);
          $sheet->setCellValue('J2'. $rows, $notdefinefittowork);
      $rows = 3;
      foreach($totaldabs as $type){
          $sheet->setCellValue('A'. $rows, $type->dname);
          $sheet->setCellValue('B'. $rows, $type->bname);
          $sheet->setCellValue('C'. $rows, $type->vis);
          $sheet->setCellValue('D'. $rows, $type->visab);
          $sheet->setCellValue('E'. $rows, $type->mvis);
          $sheet->setCellValue('F'. $rows, $type->fvis);
          $sheet->setCellValue('G'. $rows, $type->tvis);
          $sheet->setCellValue('H'. $rows, $type->fittowork);
          $sheet->setCellValue('I'. $rows, $type->notfittowork);
          $sheet->setCellValue('I'. $rows, $type->notdefinefittowork);
      $rows++;
      }
      $fileName = "report.xlsx";
      $writer = new Xlsx($spreadsheet);
      $writer->save("export/".$fileName);
      header("Content-Type: application/vnd.ms-excel");
      return redirect(url('/')."/export/".$fileName);
    }
    // type 3- EXCEL QUERY done
    elseif ($req == 'type3') {
      $totaldabs =DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
        COUNT(DISTINCT CASE when  assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,

        COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as hearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as thearning,

        COUNT(DISTINCT Case when docforms.typeofd in ('2','1') and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when docforms.typeofd in ('2','1') and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
        COUNT(DISTINCT Case when docforms.typeofd in ('2','1') and assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork

        FROM users
              INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
              INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
              LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
              INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
              Inner JOIN mboards on mboards.id = assessmentreports.aboard
        -- where pwdpinfos.regdate>'2021-10-01'
        GROUP by mboards.name order by mboards.id ");

      $spreadsheet = new Spreadsheet();
      $sheet = $spreadsheet->getActiveSheet();
      $sheet->setCellValue('A1', 'District Name');
      $sheet->setCellValue('B1', 'Board Name');

      $sheet->setCellValue('C1', 'Total Hearing Impaired');
      $sheet->setCellValue('D1', 'Absent Hearing Impaired');
      $sheet->setCellValue('E1', 'Male Hearing Impaired');
      $sheet->setCellValue('F1', 'Female Hearing Impaired');
      $sheet->setCellValue('G1', 'Trans* Hearing Impaired');
      $sheet->setCellValue('H1', 'FIt');
      $sheet->setCellValue('I1', 'Not Fit');
      $sheet->setCellValue('J1', 'Not Define Fit');
      //   second Row
      $totalpwd = $phy  = $mphy = $fphy = $tphy = $vis = $visab = $mvis = $fvis = $tvis = $willibrand = $fwillibrand = $mwillibrand = $twillibrand = $intellectual = $intellectualabs = $mintellectual = $fintellectual = $tintellectual = $hearning = $hearningabs = $mhearning = $fhearning = $thearning = $fittowork = $notfittowork = $notdefinefittowork = 0;
      foreach($totaldabs as $totaldab)
      {
          $totalpwd +=    $totaldab->totalpwd;
          $phy +=         $totaldab->phy;
          $mphy +=        $totaldab->mphy;
          $fphy +=        $totaldab->fphy;
          $tphy +=        $totaldab->tphy;
          $fittowork +=    $totaldab->fittowork;
          $notfittowork +=    $totaldab->notfittowork;
          $notdefinefittowork +=    $totaldab->notdefinefittowork;
      }
          $sheet->setCellValue('A'. $rows, 'Total');
          $sheet->setCellValue('B'. $rows, 'Count');
          $sheet->setCellValue('C'. $rows, $hearning);
          $sheet->setCellValue('D'. $rows, $hearningabs);
          $sheet->setCellValue('E'. $rows, $mhearning);
          $sheet->setCellValue('F'. $rows, $fhearning);
          $sheet->setCellValue('G'. $rows, $thearning);
          $sheet->setCellValue('H'. $rows, $fittowork);
          $sheet->setCellValue('I'. $rows, $notfittowork);
          $sheet->setCellValue('J'. $rows, $notdefinefittowork);
      $rows = 3;
      foreach($totaldabs as $type){
          $sheet->setCellValue('A'. $rows, $type->dname);
          $sheet->setCellValue('B'. $rows, $type->bname);
          $sheet->setCellValue('C'. $rows, $type->hearning);
          $sheet->setCellValue('D'. $rows, $type->hearningabs);
          $sheet->setCellValue('E'. $rows, $type->mhearning);
          $sheet->setCellValue('F'. $rows, $type->fhearning);
          $sheet->setCellValue('G'. $rows, $type->thearning);
          $sheet->setCellValue('H'. $rows, $type->fittowork);
          $sheet->setCellValue('I'. $rows, $type->notfittowork);
          $sheet->setCellValue('J'. $rows, $type->notdefinefittowork);
      $rows++;
      }
      $fileName = "report.xlsx";
      $writer = new Xlsx($spreadsheet);
      $writer->save("export/".$fileName);
      header("Content-Type: application/vnd.ms-excel");
      return redirect(url('/')."/export/".$fileName);
    }
    // type 4- EXCEL QUERY done
    elseif ($req == 'type4') {
      $totaldabs =DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
        COUNT(DISTINCT CASE when  assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
        COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as intellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as tintellectual,
        COUNT(DISTINCT Case when docforms.typeofd = '4' and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when docforms.typeofd = '4' and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
        COUNT(DISTINCT Case when docforms.typeofd = '4' and assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork

        FROM users
              INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
              INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
              LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
              INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
              Inner JOIN mboards on mboards.id = assessmentreports.aboard
        -- where pwdpinfos.regdate>'2021-10-01'
        GROUP by mboards.name order by mboards.id ");
      $spreadsheet = new Spreadsheet();
      $sheet = $spreadsheet->getActiveSheet();
      $sheet->setCellValue('A1', 'District Name');
      $sheet->setCellValue('B1', 'Board Name');

      $sheet->setCellValue('C1', 'Total Intellectual Impaired');
      $sheet->setCellValue('D1', 'Absent Intellectual Impaired');
      $sheet->setCellValue('E1', 'Male Intellectual Impaired');
      $sheet->setCellValue('F1', 'Female Intellectual Impaired');
      $sheet->setCellValue('G1', 'Trans* Intellectual Impaired');
      $sheet->setCellValue('H1', 'FIt');
      $sheet->setCellValue('I1', 'Not Fit');
      //   second Row
      $totalpwd = $phy  = $mphy = $fphy = $tphy = $vis = $visab = $mvis = $fvis = $tvis = $willibrand = $fwillibrand = $mwillibrand = $twillibrand = $intellectual = $intellectualabs = $mintellectual = $fintellectual = $tintellectual = $hearning = $hearningabs = $mhearning = $fhearning = $thearning = $fittowork = $notfittowork = $notdefinefittowork = 0;
      foreach($totaldabs as $totaldab)
      {
          $totalpwd +=    $totaldab->totalpwd;
          $phy +=         $totaldab->phy;
          $mphy +=        $totaldab->mphy;
          $fphy +=        $totaldab->fphy;
          $tphy +=        $totaldab->tphy;
          $fittowork +=    $totaldab->fittowork;
          $notfittowork +=    $totaldab->notfittowork;
          $notdefinefittowork +=    $totaldab->notdefinefittowork;
      }
      $rows = 2;
      foreach($totaldabs as $type){
          $sheet->setCellValue('A'. $rows, $type->dname);
          $sheet->setCellValue('B'. $rows, $type->bname);
          $sheet->setCellValue('C'. $rows, $type->intellectual);
          $sheet->setCellValue('D'. $rows, $type->intellectualabs);
          $sheet->setCellValue('E'. $rows, $type->mintellectual);
          $sheet->setCellValue('F'. $rows, $type->fintellectual);
          $sheet->setCellValue('G'. $rows, $type->tintellectual);
          $sheet->setCellValue('H'. $rows, $type->fittowork);
          $sheet->setCellValue('I'. $rows, $type->notfittowork);
      $rows++;
      }
      $fileName = "report.xlsx";
      $writer = new Xlsx($spreadsheet);
      $writer->save("export/".$fileName);
      header("Content-Type: application/vnd.ms-excel");
      return redirect(url('/')."/export/".$fileName);
    }
    // type 5- EXCEL QUERY done
    elseif ($req == 'type5') {
      $totaldabs =DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
        COUNT(DISTINCT CASE when  assessmentreports.regn is not null THEN assessmentreports.id END) as totalpwd,
        COUNT(DISTINCT CASE WHEN  docforms.typeofd= '3' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as willibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as fwillibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as mwillibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as twillibrand,
        COUNT(DISTINCT Case when docforms.typeofd = '3' and assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when docforms.typeofd = '3' and assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
        COUNT(DISTINCT Case when docforms.typeofd = '3' and assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork

        FROM users
              INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
              INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
              LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
              INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
              Inner JOIN mboards on mboards.id = assessmentreports.aboard
        -- where pwdpinfos.regdate>'2021-10-01'
        GROUP by mboards.name order by mboards.id ");
      $spreadsheet = new Spreadsheet();
      $sheet = $spreadsheet->getActiveSheet();
      $sheet->setCellValue('A1', 'District Name');
      $sheet->setCellValue('B1', 'Board Name');

      $sheet->setCellValue('C1', 'Total Intellectual Impaired');
      $sheet->setCellValue('D1', 'Absent Intellectual Impaired');
      $sheet->setCellValue('E1', 'Male Intellectual Impaired');
      $sheet->setCellValue('F1', 'Female Intellectual Impaired');
      $sheet->setCellValue('G1', 'Trans* Intellectual Impaired');
      $sheet->setCellValue('H1', 'FIt');
      $sheet->setCellValue('I1', 'Not Fit');
      //   second Row
      $totalpwd = $phy  = $mphy = $fphy = $tphy = $vis = $visab = $mvis = $fvis = $tvis = $willibrand = $fwillibrand = $mwillibrand = $twillibrand = $intellectual = $intellectualabs = $mintellectual = $fintellectual = $tintellectual = $hearning = $hearningabs = $mhearning = $fhearning = $thearning = $fittowork = $notfittowork = $notdefinefittowork = 0;
      foreach($totaldabs as $totaldab)
      {
          $totalpwd +=    $totaldab->totalpwd;
          $phy +=         $totaldab->phy;
          $mphy +=        $totaldab->mphy;
          $fphy +=        $totaldab->fphy;
          $tphy +=        $totaldab->tphy;
          $fittowork +=    $totaldab->fittowork;
          $notfittowork +=    $totaldab->notfittowork;
          $notdefinefittowork +=    $totaldab->notdefinefittowork;
      }
      $rows = 2;
      foreach($totaldabs as $type){
          $sheet->setCellValue('A'. $rows, $type->dname);
          $sheet->setCellValue('B'. $rows, $type->bname);
          $sheet->setCellValue('C'. $rows, $type->intellectual);
          $sheet->setCellValue('D'. $rows, $type->intellectualabs);
          $sheet->setCellValue('E'. $rows, $type->mintellectual);
          $sheet->setCellValue('F'. $rows, $type->fintellectual);
          $sheet->setCellValue('G'. $rows, $type->tintellectual);
          $sheet->setCellValue('H'. $rows, $type->fittowork);
          $sheet->setCellValue('I'. $rows, $type->notfittowork);
      $rows++;
      }
      $fileName = "report.xlsx";
      $writer = new Xlsx($spreadsheet);
      $writer->save("export/".$fileName);
      header("Content-Type: application/vnd.ms-excel");
      return redirect(url('/')."/export/".$fileName);
    }
    // Yes - EXCEL QUERY done
    elseif ($req == 'Yes'){
      $totaldabs =DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
        COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and   docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and   docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'Yes' and  docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,
        COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
        FROM users
          INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
          INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
          LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
          INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
          Inner JOIN mboards on mboards.id = assessmentreports.aboard
        GROUP by mboards.name order by mboards.id");
      $spreadsheet = new Spreadsheet();
      $sheet = $spreadsheet->getActiveSheet();
      $sheet->setCellValue('A1', 'District Name');
      $sheet->setCellValue('B1', 'Board Name');
      $sheet->setCellValue('C1', 'Total PWD');

      $sheet->setCellValue('D1', 'Total Physical Impaird');
      $sheet->setCellValue('E1', 'Absent Physical Impaird');
      $sheet->setCellValue('F1', 'Male Physical Impaird');
      $sheet->setCellValue('G1', 'Female Physical Impaird');
      $sheet->setCellValue('H1', 'Trans* Physical Impaird');

      $sheet->setCellValue('I1', 'Total Visual Impaired');
      $sheet->setCellValue('J1', 'Absent Visual Impaired');
      $sheet->setCellValue('K1', 'Male Visual Impaired');
      $sheet->setCellValue('L1', 'Female Visual Impaired');
      $sheet->setCellValue('M1', 'Trans* Visual Impaired');

      $sheet->setCellValue('N1', 'Total Hearing Impaired');
      $sheet->setCellValue('O1', 'Absent Hearing Impaired');
      $sheet->setCellValue('P1', 'Male Hearing Impaired');
      $sheet->setCellValue('Q1', 'Female Hearing Impaired');
      $sheet->setCellValue('R1', 'Trans* Hearing Impaired');

      $sheet->setCellValue('S1', 'Total Intellectual Impaired');
      $sheet->setCellValue('T1', 'Absent Intellectual Impaired');
      $sheet->setCellValue('U1', 'Male Intellectual Impaired');
      $sheet->setCellValue('V1', 'Female Intellectual Impaired');
      $sheet->setCellValue('W1', 'Trans* Intellectual Impaired');

      $sheet->setCellValue('X1', 'Fit');
      $rows = 2;
      foreach($totaldabs as $type){
          $sheet->setCellValue('A'. $rows, $type->dname);
          $sheet->setCellValue('B'. $rows, $type->bname);
          $sheet->setCellValue('c'. $rows, $type->totalpwd);
          $sheet->setCellValue('D'. $rows, $type->phy);
          $sheet->setCellValue('E'. $rows, $type->absphy);
          $sheet->setCellValue('F'. $rows, $type->mphy);
          $sheet->setCellValue('G'. $rows, $type->fphy);
          $sheet->setCellValue('H'. $rows, $type->tphy);
          $sheet->setCellValue('I'. $rows, $type->vis);
          $sheet->setCellValue('J'. $rows, $type->visab);
          $sheet->setCellValue('K'. $rows, $type->mvis);
          $sheet->setCellValue('L'. $rows, $type->fvis);
          $sheet->setCellValue('M'. $rows, $type->tvis);
          $sheet->setCellValue('N'. $rows, $type->hearning);
          $sheet->setCellValue('O'. $rows, $type->hearningabs);
          $sheet->setCellValue('P'. $rows, $type->mhearning);
          $sheet->setCellValue('Q'. $rows, $type->fhearning);
          $sheet->setCellValue('R'. $rows, $type->thearning);
          $sheet->setCellValue('S'. $rows, $type->intellectual);
          $sheet->setCellValue('T'. $rows, $type->intellectualabs);
          $sheet->setCellValue('U'. $rows, $type->mintellectual);
          $sheet->setCellValue('V'. $rows, $type->fintellectual);
          $sheet->setCellValue('W'. $rows, $type->tintellectual);
          $sheet->setCellValue('X'. $rows, $type->fittowork);
      $rows++;
      }
      $fileName = "report.xlsx";
      $writer = new Xlsx($spreadsheet);
      $writer->save("export/".$fileName);
      header("Content-Type: application/vnd.ms-excel");
      return redirect(url('/')."/export/".$fileName);
    }
    //  NO -EXCEL QUERY done
    elseif ($req == 'No'){
      $totaldabs =DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
        COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and   docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and   docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork = 'No' and  docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,
        COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
        FROM users
          INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
          INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
          LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
          INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
          Inner JOIN mboards on mboards.id = assessmentreports.aboard
        GROUP by mboards.name order by mboards.id");
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'District Name');
        $sheet->setCellValue('B1', 'Board Name');
        $sheet->setCellValue('C1', 'Total PWD');

        $sheet->setCellValue('D1', 'Total Physical Impaird');
        $sheet->setCellValue('E1', 'Absent Physical Impaird');
        $sheet->setCellValue('F1', 'Male Physical Impaird');
        $sheet->setCellValue('G1', 'Female Physical Impaird');
        $sheet->setCellValue('H1', 'Trans* Physical Impaird');

        $sheet->setCellValue('I1', 'Total Visual Impaired');
        $sheet->setCellValue('J1', 'Absent Visual Impaired');
        $sheet->setCellValue('K1', 'Male Visual Impaired');
        $sheet->setCellValue('L1', 'Female Visual Impaired');
        $sheet->setCellValue('M1', 'Trans* Visual Impaired');

        $sheet->setCellValue('N1', 'Total Hearing Impaired');
        $sheet->setCellValue('O1', 'Absent Hearing Impaired');
        $sheet->setCellValue('P1', 'Male Hearing Impaired');
        $sheet->setCellValue('Q1', 'Female Hearing Impaired');
        $sheet->setCellValue('R1', 'Trans* Hearing Impaired');

        $sheet->setCellValue('S1', 'Total Intellectual Impaired');
        $sheet->setCellValue('T1', 'Absent Intellectual Impaired');
        $sheet->setCellValue('U1', 'Male Intellectual Impaired');
        $sheet->setCellValue('V1', 'Female Intellectual Impaired');
        $sheet->setCellValue('W1', 'Trans* Intellectual Impaired');

        $sheet->setCellValue('X1', 'Not Fit');
        $rows = 2;
        foreach($totaldabs as $type){
            $sheet->setCellValue('A'. $rows, $type->dname);
            $sheet->setCellValue('B'. $rows, $type->bname);
            $sheet->setCellValue('c'. $rows, $type->totalpwd);

            $sheet->setCellValue('D'. $rows, $type->phy);
            $sheet->setCellValue('E'. $rows, $type->absphy);
            $sheet->setCellValue('F'. $rows, $type->mphy);
            $sheet->setCellValue('G'. $rows, $type->fphy);
            $sheet->setCellValue('H'. $rows, $type->tphy);

            $sheet->setCellValue('I'. $rows, $type->vis);
            $sheet->setCellValue('J'. $rows, $type->visab);
            $sheet->setCellValue('K'. $rows, $type->mvis);
            $sheet->setCellValue('L'. $rows, $type->fvis);
            $sheet->setCellValue('M'. $rows, $type->tvis);

            $sheet->setCellValue('N'. $rows, $type->hearning);
            $sheet->setCellValue('O'. $rows, $type->hearningabs);
            $sheet->setCellValue('P'. $rows, $type->mhearning);
            $sheet->setCellValue('Q'. $rows, $type->fhearning);
            $sheet->setCellValue('R'. $rows, $type->thearning);

            $sheet->setCellValue('S'. $rows, $type->intellectual);
            $sheet->setCellValue('T'. $rows, $type->intellectualabs);
            $sheet->setCellValue('U'. $rows, $type->mintellectual);
            $sheet->setCellValue('V'. $rows, $type->fintellectual);
            $sheet->setCellValue('W'. $rows, $type->tintellectual);

            $sheet->setCellValue('X'. $rows, $type->notfittowork);
        $rows++;
        }
        $fileName = "report.xlsx";
      $writer = new Xlsx($spreadsheet);
      $writer->save("export/".$fileName);
      header("Content-Type: application/vnd.ms-excel");
      return redirect(url('/')."/export/".$fileName);
    }
    //  NO -EXCEL QUERY done
    elseif ($req == 'Notdefined'){
      $totaldabs =DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
        COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS NULL and  docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS NULL and  docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS NULL and  docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS NULL and  docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS NULL and  docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS NULL and  docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS NULL and  docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS NULL and  docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS NULL and  docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS NULL and  docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS NULL and  docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS NULL and  docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS NULL and   docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS NULL and  docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS NULL and  docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS NULL and  docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS NULL and   docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS NULL and  docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS NULL and  docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
        COUNT(DISTINCT CASE WHEN assessmentreports.fittowork IS NULL and  docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,
        COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
        FROM users
          INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
          INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
          LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
          INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
          Inner JOIN mboards on mboards.id = assessmentreports.aboard
        GROUP by mboards.name order by mboards.id");
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'District Name');
        $sheet->setCellValue('B1', 'Board Name');
        $sheet->setCellValue('C1', 'Total PWD');

        $sheet->setCellValue('D1', 'Total Physical Impaird');
        $sheet->setCellValue('E1', 'Absent Physical Impaird');
        $sheet->setCellValue('F1', 'Male Physical Impaird');
        $sheet->setCellValue('G1', 'Female Physical Impaird');
        $sheet->setCellValue('H1', 'Trans* Physical Impaird');

        $sheet->setCellValue('I1', 'Total Visual Impaired');
        $sheet->setCellValue('J1', 'Absent Visual Impaired');
        $sheet->setCellValue('K1', 'Male Visual Impaired');
        $sheet->setCellValue('L1', 'Female Visual Impaired');
        $sheet->setCellValue('M1', 'Trans* Visual Impaired');

        $sheet->setCellValue('N1', 'Total Hearing Impaired');
        $sheet->setCellValue('O1', 'Absent Hearing Impaired');
        $sheet->setCellValue('P1', 'Male Hearing Impaired');
        $sheet->setCellValue('Q1', 'Female Hearing Impaired');
        $sheet->setCellValue('R1', 'Trans* Hearing Impaired');

        $sheet->setCellValue('S1', 'Total Intellectual Impaired');
        $sheet->setCellValue('T1', 'Absent Intellectual Impaired');
        $sheet->setCellValue('U1', 'Male Intellectual Impaired');
        $sheet->setCellValue('V1', 'Female Intellectual Impaired');
        $sheet->setCellValue('W1', 'Trans* Intellectual Impaired');

        $sheet->setCellValue('X1', 'Not Fit');
        $rows = 2;
        foreach($totaldabs as $type){
            $sheet->setCellValue('A'. $rows, $type->dname);
            $sheet->setCellValue('B'. $rows, $type->bname);
            $sheet->setCellValue('c'. $rows, $type->totalpwd);

            $sheet->setCellValue('D'. $rows, $type->phy);
            $sheet->setCellValue('E'. $rows, $type->absphy);
            $sheet->setCellValue('F'. $rows, $type->mphy);
            $sheet->setCellValue('G'. $rows, $type->fphy);
            $sheet->setCellValue('H'. $rows, $type->tphy);

            $sheet->setCellValue('I'. $rows, $type->vis);
            $sheet->setCellValue('J'. $rows, $type->visab);
            $sheet->setCellValue('K'. $rows, $type->mvis);
            $sheet->setCellValue('L'. $rows, $type->fvis);
            $sheet->setCellValue('M'. $rows, $type->tvis);

            $sheet->setCellValue('N'. $rows, $type->hearning);
            $sheet->setCellValue('O'. $rows, $type->hearningabs);
            $sheet->setCellValue('P'. $rows, $type->mhearning);
            $sheet->setCellValue('Q'. $rows, $type->fhearning);
            $sheet->setCellValue('R'. $rows, $type->thearning);

            $sheet->setCellValue('S'. $rows, $type->intellectual);
            $sheet->setCellValue('T'. $rows, $type->intellectualabs);
            $sheet->setCellValue('U'. $rows, $type->mintellectual);
            $sheet->setCellValue('V'. $rows, $type->fintellectual);
            $sheet->setCellValue('W'. $rows, $type->tintellectual);

            $sheet->setCellValue('X'. $rows, $type->notfittowork);
        $rows++;
        }
        $fileName = "report.xlsx";
      $writer = new Xlsx($spreadsheet);
      $writer->save("export/".$fileName);
      header("Content-Type: application/vnd.ms-excel");
      return redirect(url('/')."/export/".$fileName);
    }
    // Male -EXCEL QUERY done
    elseif ($req == 'Male'){
      $totaldabs =DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
        COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


        COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

        COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

        COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Male'  and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork = 'No'and pwdpinfos.gender='Male'  and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and pwdpinfos.gender='Male'  and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
        FROM users
          INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
          INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
          LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
          INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
          Inner JOIN mboards on mboards.id = assessmentreports.aboard
        GROUP by mboards.name order by mboards.id");
      $spreadsheet = new Spreadsheet();
      $sheet = $spreadsheet->getActiveSheet();
      $sheet->setCellValue('A1', 'District Name');
      $sheet->setCellValue('B1', 'Board Name');

      $sheet->setCellValue('C1', 'Total Physical Impaird');
      $sheet->setCellValue('D1', 'Absent Physical Impaird');
      $sheet->setCellValue('E1', 'Male Physical Impaird');
      $sheet->setCellValue('F1', 'Total Visual Impaired');
      $sheet->setCellValue('G1', 'Absent Visual Impaired');
      $sheet->setCellValue('H1', 'Male Visual Impaired');
      $sheet->setCellValue('I1', 'Total Hearing Impaired');
      $sheet->setCellValue('J1', 'Absent Hearing Impaired');
      $sheet->setCellValue('K1', 'Male Hearing Impaired');
      $sheet->setCellValue('L1', 'Total Intellectual Impaired');
      $sheet->setCellValue('M1', 'Absent Intellectual Impaired');
      $sheet->setCellValue('N1', 'Male Intellectual Impaired');
      $sheet->setCellValue('O1', 'FIt');
      $sheet->setCellValue('P1', 'Not Fit');
      $rows = 2;
      foreach($totaldabs as $type){
          $sheet->setCellValue('A'. $rows, $type->dname);
          $sheet->setCellValue('B'. $rows, $type->bname);
          $sheet->setCellValue('C'. $rows, $type->phy);
          $sheet->setCellValue('D'. $rows, $type->absphy);
          $sheet->setCellValue('E'. $rows, $type->mphy);
          $sheet->setCellValue('F'. $rows, $type->vis);
          $sheet->setCellValue('G'. $rows, $type->visab);
          $sheet->setCellValue('H'. $rows, $type->mvis);
          $sheet->setCellValue('I'. $rows, $type->hearning);
          $sheet->setCellValue('J'. $rows, $type->hearningabs);
          $sheet->setCellValue('K'. $rows, $type->mhearning);
          $sheet->setCellValue('L'. $rows, $type->intellectual);
          $sheet->setCellValue('M'. $rows, $type->intellectualabs);
          $sheet->setCellValue('N'. $rows, $type->mintellectual);
          $sheet->setCellValue('O'. $rows, $type->fittowork);
          $sheet->setCellValue('P'. $rows, $type->notfittowork);
      $rows++;
      }
      $fileName = "report.xlsx";
      $writer = new Xlsx($spreadsheet);
      $writer->save("export/".$fileName);
      header("Content-Type: application/vnd.ms-excel");
      return redirect(url('/')."/export/".$fileName);
    }
    // Female - EXCEL QUERY done
    elseif ($req == 'Female'){
      $totaldabs =DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
        COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,


        COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,

        COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,

        COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes'and pwdpinfos.gender='Female'  and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork = 'No'and pwdpinfos.gender='Female'  and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and pwdpinfos.gender='Female'  and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
        FROM users
          INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
          INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
          LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
          INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
          Inner JOIN mboards on mboards.id = assessmentreports.aboard
        GROUP by mboards.name order by mboards.id");
      $spreadsheet = new Spreadsheet();
      $sheet = $spreadsheet->getActiveSheet();
      $sheet->setCellValue('A1', 'District Name');
      $sheet->setCellValue('B1', 'Board Name');

      $sheet->setCellValue('C1', 'Total Physical Impaird');
      $sheet->setCellValue('D1', 'Absent Physical Impaird');
      $sheet->setCellValue('E1', 'Female Physical Impaird');

      $sheet->setCellValue('F1', 'Total Visual Impaired');
      $sheet->setCellValue('G1', 'Absent Visual Impaired');
      $sheet->setCellValue('H1', 'Female Visual Impaired');

      $sheet->setCellValue('I1', 'Total Hearing Impaired');
      $sheet->setCellValue('J1', 'Absent Hearing Impaired');
      $sheet->setCellValue('K1', 'Female Hearing Impaired');

      $sheet->setCellValue('L1', 'Total Intellectual Impaired');
      $sheet->setCellValue('M1', 'Absent Intellectual Impaired');
      $sheet->setCellValue('N1', 'Female Intellectual Impaired');

      $sheet->setCellValue('O1', 'FIt');
      $sheet->setCellValue('P1', 'Not Fit');
      $rows = 2;
      foreach($totaldabs as $type){
          $sheet->setCellValue('A'. $rows, $type->dname);
          $sheet->setCellValue('B'. $rows, $type->bname);

          $sheet->setCellValue('C'. $rows, $type->phy);
          $sheet->setCellValue('D'. $rows, $type->absphy);
          $sheet->setCellValue('E'. $rows, $type->fphy);

          $sheet->setCellValue('F'. $rows, $type->vis);
          $sheet->setCellValue('G'. $rows, $type->visab);
          $sheet->setCellValue('H'. $rows, $type->fvis);

          $sheet->setCellValue('I'. $rows, $type->hearning);
          $sheet->setCellValue('J'. $rows, $type->hearningabs);
          $sheet->setCellValue('K'. $rows, $type->fhearning);

          $sheet->setCellValue('L'. $rows, $type->intellectual);
          $sheet->setCellValue('M'. $rows, $type->intellectualabs);
          $sheet->setCellValue('N'. $rows, $type->fintellectual);

          $sheet->setCellValue('O'. $rows, $type->fittowork);
          $sheet->setCellValue('P'. $rows, $type->notfittowork);
      $rows++;
      }
      $fileName = "report.xlsx";
      $writer = new Xlsx($spreadsheet);
      $writer->save("export/".$fileName);
      header("Content-Type: application/vnd.ms-excel");
      return redirect(url('/')."/export/".$fileName);
    }
    // Trans - EXCEL QUERY done
    elseif ($req == 'Transgender'){
      $totaldabs =DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
        COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


        COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

        COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

        COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
        FROM users
          INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
          INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
          LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
          INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
          Inner JOIN mboards on mboards.id = assessmentreports.aboard
        GROUP by mboards.name order by mboards.id");
      $spreadsheet = new Spreadsheet();
      $sheet = $spreadsheet->getActiveSheet();
      $sheet->setCellValue('A1', 'District Name');
      $sheet->setCellValue('B1', 'Board Name');

      $sheet->setCellValue('C1', 'Total Physical Impaird');
      $sheet->setCellValue('D1', 'Absent Physical Impaird');
      $sheet->setCellValue('E1', 'Trans* Physical Impaird');

      $sheet->setCellValue('F1', 'Total Visual Impaired');
      $sheet->setCellValue('G1', 'Absent Visual Impaired');
      $sheet->setCellValue('H1', 'Trans* Visual Impaired');

      $sheet->setCellValue('I1', 'Total Hearing Impaired');
      $sheet->setCellValue('J1', 'Absent Hearing Impaired');
      $sheet->setCellValue('K1', 'Trans* Hearing Impaired');

      $sheet->setCellValue('L1', 'Total Intellectual Impaired');
      $sheet->setCellValue('M1', 'Absent Intellectual Impaired');
      $sheet->setCellValue('N1', 'Trans* Intellectual Impaired');

      $sheet->setCellValue('O1', 'FIt');
      $sheet->setCellValue('P1', 'Not Fit');
      $rows = 2;
      foreach($totaldabs as $type){
          $sheet->setCellValue('A'. $rows, $type->dname);
          $sheet->setCellValue('B'. $rows, $type->bname);

          $sheet->setCellValue('C'. $rows, $type->phy);
          $sheet->setCellValue('D'. $rows, $type->absphy);
          $sheet->setCellValue('E'. $rows, $type->tphy);

          $sheet->setCellValue('F'. $rows, $type->vis);
          $sheet->setCellValue('G'. $rows, $type->visab);
          $sheet->setCellValue('H'. $rows, $type->tvis);

          $sheet->setCellValue('I'. $rows, $type->hearning);
          $sheet->setCellValue('J'. $rows, $type->hearningabs);
          $sheet->setCellValue('K'. $rows, $type->thearning);

          $sheet->setCellValue('L'. $rows, $type->intellectual);
          $sheet->setCellValue('M'. $rows, $type->intellectualabs);
          $sheet->setCellValue('N'. $rows, $type->tintellectual);

          $sheet->setCellValue('O'. $rows, $type->fittowork);
          $sheet->setCellValue('P'. $rows, $type->notfittowork);
      $rows++;
      }
      $fileName = "report.xlsx";
      $writer = new Xlsx($spreadsheet);
      $writer->save("export/".$fileName);
      header("Content-Type: application/vnd.ms-excel");
      return redirect(url('/')."/export/".$fileName);
    }
    // year - EXCEL QUERY  done
    elseif ($req >= '2021' || $req <= '2021'){
      $totaldabs =DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
        COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


        COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

        COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

        COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
        FROM users
          INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
          INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
          LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
          INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
          Inner JOIN mboards on mboards.id = assessmentreports.aboard
          where pwdpinfos.regdate LIKE '$req%'
        GROUP by mboards.name order by mboards.id");
      $spreadsheet = new Spreadsheet();
      $sheet = $spreadsheet->getActiveSheet();
      $sheet->setCellValue('A1', 'District Name');
      $sheet->setCellValue('B1', 'Board Name');
      $sheet->setCellValue('C1', 'Total PWD');

      $sheet->setCellValue('D1', 'Total Physical Impaird');
      $sheet->setCellValue('E1', 'Absent Physical Impaird');
      $sheet->setCellValue('F1', 'Male Physical Impaird');
      $sheet->setCellValue('G1', 'Female Physical Impaird');
      $sheet->setCellValue('H1', 'Trans* Physical Impaird');

      $sheet->setCellValue('I1', 'Total Visual Impaired');
      $sheet->setCellValue('J1', 'Absent Visual Impaired');
      $sheet->setCellValue('K1', 'Male Visual Impaired');
      $sheet->setCellValue('L1', 'Female Visual Impaired');
      $sheet->setCellValue('M1', 'Trans* Visual Impaired');

      $sheet->setCellValue('N1', 'Total Hearing Impaired');
      $sheet->setCellValue('O1', 'Absent Hearing Impaired');
      $sheet->setCellValue('P1', 'Male Hearing Impaired');
      $sheet->setCellValue('Q1', 'Female Hearing Impaired');
      $sheet->setCellValue('R1', 'Trans* Hearing Impaired');

      $sheet->setCellValue('S1', 'Total Intellectual Impaired');
      $sheet->setCellValue('T1', 'Absent Intellectual Impaired');
      $sheet->setCellValue('U1', 'Male Intellectual Impaired');
      $sheet->setCellValue('V1', 'Female Intellectual Impaired');
      $sheet->setCellValue('W1', 'Trans* Intellectual Impaired');

      $sheet->setCellValue('X1', 'FIt');
      $sheet->setCellValue('Y1', 'Not Fit');
      $rows = 2;
      foreach($totaldabs as $type){
          $sheet->setCellValue('A'. $rows, $type->dname);
          $sheet->setCellValue('B'. $rows, $type->bname);
          $sheet->setCellValue('c'. $rows, $type->totalpwd);
          $sheet->setCellValue('D'. $rows, $type->phy);
          $sheet->setCellValue('E'. $rows, $type->absphy);
          $sheet->setCellValue('F'. $rows, $type->mphy);
          $sheet->setCellValue('G'. $rows, $type->fphy);
          $sheet->setCellValue('H'. $rows, $type->tphy);
          $sheet->setCellValue('I'. $rows, $type->vis);
          $sheet->setCellValue('J'. $rows, $type->visab);
          $sheet->setCellValue('K'. $rows, $type->mvis);
          $sheet->setCellValue('L'. $rows, $type->fvis);
          $sheet->setCellValue('M'. $rows, $type->tvis);
          $sheet->setCellValue('N'. $rows, $type->hearning);
          $sheet->setCellValue('O'. $rows, $type->hearningabs);
          $sheet->setCellValue('P'. $rows, $type->mhearning);
          $sheet->setCellValue('Q'. $rows, $type->fhearning);
          $sheet->setCellValue('R'. $rows, $type->thearning);
          $sheet->setCellValue('S'. $rows, $type->intellectual);
          $sheet->setCellValue('T'. $rows, $type->intellectualabs);
          $sheet->setCellValue('U'. $rows, $type->mintellectual);
          $sheet->setCellValue('V'. $rows, $type->fintellectual);
          $sheet->setCellValue('W'. $rows, $type->tintellectual);
          $sheet->setCellValue('X'. $rows, $type->fittowork);
          $sheet->setCellValue('Y'. $rows, $type->notfittowork);
      $rows++;
      }
      $fileName = "report.xlsx";
      $writer = new Xlsx($spreadsheet);
      $writer->save("export/".$fileName);
      header("Content-Type: application/vnd.ms-excel");
      return redirect(url('/')."/export/".$fileName);
    }
    // age - done
    elseif ($age == 'age'){
      $totaldabs =DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
        COUNT(DISTINCT CASE when  assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN assessmentreports.id END) as totalpwd,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and assessmentreports.regn is not null THEN docforms.pwdpinfos_id END) as phy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mphy,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('7','6') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tphy,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as vis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mvis,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '9' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tvis,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as willibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fwillibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mwillibrand,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '3' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as twillibrand,


        COUNT(DISTINCT CASE WHEN  docforms.typeofd in  ('2','1') and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as hearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mhearning,
        COUNT(DISTINCT CASE WHEN docforms.typeofd in ('2','1') and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as thearning,

        COUNT(DISTINCT CASE WHEN  docforms.typeofd= '4' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as intellectual,

        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Female' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as fintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Male' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as mintellectual,
        COUNT(DISTINCT CASE WHEN docforms.typeofd = '4' and pwdpinfos.gender='Transgender' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) THEN docforms.pwdpinfos_id END) as tintellectual,

        COUNT(DISTINCT Case when assessmentreports.fittowork = 'Yes' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as fittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork = 'No' and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notfittowork,
        COUNT(DISTINCT Case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end) as notdefinefittowork
        FROM users
          INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
          INNER JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
          LEFT JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
          INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
          Inner JOIN mboards on mboards.id = assessmentreports.aboard
          where DATE_FORMAT(FROM_DAYS(DATEDIFF(NOW(), pwdpinfos.dob)), '%Y') + 0  BETWEEN  '$fromage' AND '$toage'
        GROUP by mboards.name order by mboards.id");
    }

  }

  public function monthlyreport_DMC_exportexcel(Request $request) {
    $month_dist = $month_est = $month_app = $month_plc = $month_emp_yes = $month_emp_no = $month_meet = $month_fund = $month_disable =  $month_dis_total = 0;
    if(auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare'))
    {
      $user_district = auth()->user()->district;

      if ($request->date != NULL && $request->district == NULL) {
        $types = DB::select("select * from monthly_reports where date = '$request->date' and district_id = '$user_district'");
        $dmc = DB::select("SELECT * from monthly_reports where date like '$request->date' and district_id = '$user_district'");
        $month_dis_total = DB::select("SELECT count(DISTINCT district_id) as total FROM monthly_reports where monthly_reports.date like '$request->date' and district_id = '$user_district'")[0]->total;
        $month_emp_yes = DB::select("SELECT count(Employed_Sector) as yes FROM `monthly_reports` WHERE Employed_Sector = 'yes' and monthly_reports.date like '$request->date' and district_id = '$user_district'")[0]->yes;
        $month_emp_no = DB::select("SELECT count(Employed_Sector) as no_emp FROM `monthly_reports` WHERE Employed_Sector = 'no'  and monthly_reports.date like '$request->date' and district_id = '$user_district'")[0]->no_emp;
      }
      elseif ($request->date != NULL && $request->district != NULL) {

        if($user_district != $request->district){
          return redirect()->back()->with('message', 'You do not have permission to view this');
        }

        $types = DB::select("select * from monthly_reports where date = '$request->date' AND  district_id = '$request->district'");
        $dmc = DB::select("SELECT * from monthly_reports where monthly_reports.date like '$request->date' and district_id like '$request->district'");
        $month_dis_total = DB::select("SELECT count(DISTINCT district_id) as total FROM monthly_reports where monthly_reports.date like '$request->date' and district_id like '$request->district'")[0]->total;
        $month_emp_yes = DB::select("SELECT count(Employed_Sector) as yes FROM `monthly_reports` WHERE Employed_Sector = 'yes' and monthly_reports.date like '$request->date' and district_id like '$request->district'")[0]->yes;
        $month_emp_no = DB::select("SELECT count(Employed_Sector) as no_emp FROM `monthly_reports` WHERE Employed_Sector = 'no'  and monthly_reports.date like '$request->date' and district_id like '$request->district'")[0]->no_emp;
      }
      elseif ($request->date == NULL && $request->district != NULL) {

          if($user_district != $request->district){
            return redirect()->back()->with('message', 'You do not have permission to view this');
          }

          $types = DB::select("select * from monthly_reports where district_id = '$request->district'");
          $dmc = DB::select("SELECT * from monthly_reports where district_id like '$request->district'");
          $month_dis_total = DB::select("SELECT count(DISTINCT district_id) as total FROM monthly_reports where district_id like '$request->district'")[0]->total;
          $month_emp_yes = DB::select("SELECT count(Employed_Sector) as yes FROM `monthly_reports` WHERE Employed_Sector = 'yes' and district_id like '$request->district'")[0]->yes;
          $month_emp_no = DB::select("SELECT count(Employed_Sector) as no_emp FROM `monthly_reports` WHERE Employed_Sector = 'no'  and district_id like '$request->district'")[0]->no_emp;
      }
      else {
          $types = DB::select('select * from monthly_reports where district_id = '.$user_district.'');
          $dmc = DB::select('select * from monthly_reports where district_id = '.$user_district.'');
          $month_dis_total = DB::select("SELECT count(DISTINCT district_id) as total FROM monthly_reports WHERE district_id = '$user_district'")[0]->total;
          $month_emp_yes = DB::select("SELECT count(Employed_Sector) as yes FROM `monthly_reports` WHERE Employed_Sector = 'yes' and district_id = '$user_district' ")[0]->yes;
          $month_emp_no = DB::select("SELECT count(Employed_Sector) as no_emp FROM `monthly_reports` WHERE Employed_Sector = 'no' and district_id = '$user_district'  ")[0]->no_emp;
      }
      foreach ($dmc as  $monthlyrep) {
        $month_est    += $monthlyrep->Establishment_Visited;
        $month_app    += $monthlyrep->Applying_Job_Private;
        $month_plc    += $monthlyrep->Placed_Private;
        $month_meet    += $monthlyrep->Meetings;
        $month_fund    += $monthlyrep->Funds;
        $month_disable += $monthlyrep->Disability_Certificate;
      }
      $district = Bdistrict::where('id','=',$user_district);
    }
    else {

    if ($request->date != NULL && $request->district == NULL) {
      $types = DB::select("select * from monthly_reports where date = '$request->date'");
      $dmc = DB::select("SELECT * from monthly_reports where date like '$request->date'");
      $month_dis_total = DB::select("SELECT count(DISTINCT district_id) as total FROM monthly_reports where monthly_reports.date like '$request->date'")[0]->total;
      $month_emp_yes = DB::select("SELECT count(Employed_Sector) as yes FROM `monthly_reports` WHERE Employed_Sector = 'yes' and monthly_reports.date like '$request->date'")[0]->yes;
      $month_emp_no = DB::select("SELECT count(Employed_Sector) as no_emp FROM `monthly_reports` WHERE Employed_Sector = 'no'  and monthly_reports.date like '$request->date'")[0]->no_emp;
    }
    elseif ($request->date != NULL && $request->district != NULL) {
      $types = DB::select("select * from monthly_reports where date = '$request->date' AND  district_id = '$request->district'");
      $dmc = DB::select("SELECT * from monthly_reports where monthly_reports.date like '$request->date' and district_id like '$request->district'");
      $month_dis_total = DB::select("SELECT count(DISTINCT district_id) as total FROM monthly_reports where monthly_reports.date like '$request->date' and district_id like '$request->district'")[0]->total;
      $month_emp_yes = DB::select("SELECT count(Employed_Sector) as yes FROM `monthly_reports` WHERE Employed_Sector = 'yes' and monthly_reports.date like '$request->date' and district_id like '$request->district'")[0]->yes;
      $month_emp_no = DB::select("SELECT count(Employed_Sector) as no_emp FROM `monthly_reports` WHERE Employed_Sector = 'no'  and monthly_reports.date like '$request->date' and district_id like '$request->district'")[0]->no_emp;
    }
    elseif ($request->date == NULL && $request->district != NULL) {
        $types = DB::select("select * from monthly_reports where district_id = '$request->district'");
        $dmc = DB::select("SELECT * from monthly_reports where district_id like '$request->district'");
        $month_dis_total = DB::select("SELECT count(DISTINCT district_id) as total FROM monthly_reports where district_id like '$request->district'")[0]->total;
        $month_emp_yes = DB::select("SELECT count(Employed_Sector) as yes FROM `monthly_reports` WHERE Employed_Sector = 'yes' and district_id like '$request->district'")[0]->yes;
        $month_emp_no = DB::select("SELECT count(Employed_Sector) as no_emp FROM `monthly_reports` WHERE Employed_Sector = 'no'  and district_id like '$request->district'")[0]->no_emp;
    }
    else {
        $types = DB::select('select * from monthly_reports');
        $dmc = DB::select('select * from monthly_reports');
        $month_dis_total = DB::select("SELECT count(DISTINCT district_id) as total FROM monthly_reports")[0]->total;
        $month_emp_yes = DB::select("SELECT count(Employed_Sector) as yes FROM `monthly_reports` WHERE Employed_Sector = 'yes' ")[0]->yes;
        $month_emp_no = DB::select("SELECT count(Employed_Sector) as no_emp FROM `monthly_reports` WHERE Employed_Sector = 'no'  ")[0]->no_emp;
    }
    foreach ($dmc as  $monthlyrep) {
      $month_est    += $monthlyrep->Establishment_Visited;
      $month_app    += $monthlyrep->Applying_Job_Private;
      $month_plc    += $monthlyrep->Placed_Private;
      $month_meet    += $monthlyrep->Meetings;
      $month_fund    += $monthlyrep->Funds;
      $month_disable += $monthlyrep->Disability_Certificate;
    }
    $district = Bdistrict::select('id','name')->get();
    }

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setCellValue('A1', 'Month of Report');
    $sheet->setCellValue('B1', 'District Name');
    $sheet->setCellValue('C1', 'No. of Private Establishment Visited');
    $sheet->setCellValue('D1', 'No. of PWDs Guided & Facilitated for applying job in Private Establishments');
    $sheet->setCellValue('E1', 'No. of PWDs who were placed in Private Establishments');
    $sheet->setCellValue('F1', 'Database of PWDs employed in Private Sector maintained (Yes/No)');
    $sheet->setCellValue('G1', 'No. of meetings held with Chamber of Commerce & Industries');
    $sheet->setCellValue('H1', 'Total Funds Collected / Deposited (Please attach detail)');
    $sheet->setCellValue('I1', 'How many Disability Certificate of PWDs employed in Private Establishment verified');


    $sheet->setCellValue('A2', 'Total Count: ');
    $sheet->setCellValue('B2', $month_dis_total);
    $sheet->setCellValue('C2', $month_est);
    $sheet->setCellValue('D2', $month_app);
    $sheet->setCellValue('E2', $month_plc);
    $sheet->setCellValue('F2', 'Yes: '.$month_emp_yes.' No: '.$month_emp_no);
    $sheet->setCellValue('G2', $month_meet);
    $sheet->setCellValue('H2', $month_fund);
    $sheet->setCellValue('I2', $month_disable);

    $rows = 3;
    foreach($types as $type){
        $sheet->setCellValue('A'. $rows, $type->date);
        foreach($district as $dis){
          if ($type->district_id == $dis->id)
            {
              $sheet->setCellValue('B'. $rows, $dis->name);
            }
        }
        $sheet->setCellValue('C'. $rows, $type->Establishment_Visited);
        $sheet->setCellValue('D'. $rows, $type->Applying_Job_Private);
        $sheet->setCellValue('E'. $rows, $type->Placed_Private);
        $sheet->setCellValue('F'. $rows, $type->Employed_Sector);
        $sheet->setCellValue('G'. $rows, $type->Meetings);
        $sheet->setCellValue('H'. $rows, $type->Funds);
        $sheet->setCellValue('I'. $rows, $type->Disability_Certificate);
      $rows++;
    }
    $fileName = "report.xlsx";
    $writer = new Xlsx($spreadsheet);
    $writer->save("export/".$fileName);
    header("Content-Type: application/vnd.ms-excel");
    return redirect(url('/')."/export/".$fileName);
  }

  public function monthlyreport_DFC_exportexcel(Request $request) {
    $month_DFC = $month_Applying_Job = $month_Vacancies = $month_Regular_Employment = $month_Visited_DMC = $month_Placed_job = $month_Database = $month_dis_total = 0;
    if(auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare'))
    {
      $user_district = auth()->user()->district;

      if ($request->date != NULL && $request->district == NULL) {
        $types = DB::select("select * from monthly_reports where date = '$request->date' and district_id = '$user_district'");
        $dmc = DB::select("select * from monthly_reports where date like '$request->date' and district_id = '$user_district'");
        $month_dis_total = DB::select("SELECT count(DISTINCT district_id) as total FROM monthly_reports where monthly_reports.date like '$request->date' and district_id = '$user_district'")[0]->total;
        $month_emp_yes = DB::select("SELECT count(DFC) as yes FROM `monthly_reports` WHERE DFC = 'yes' and monthly_reports.date like '$request->date' and district_id = '$user_district'")[0]->yes;
        $month_emp_no = DB::select("SELECT count(DFC) as no_emp FROM `monthly_reports` WHERE DFC = 'no'  and monthly_reports.date like '$request->date' and district_id = '$user_district'")[0]->no_emp;
        $month_db_yes = DB::select("SELECT count(monthly_reports.Database) as yesDB FROM `monthly_reports` WHERE DFC = 'yes' and monthly_reports.date like '$request->date' and district_id = '$user_district'")[0]->yesDB;
        $month_db_no = DB::select("SELECT count(monthly_reports.Database) as noDB FROM `monthly_reports` WHERE DFC = 'no'  and monthly_reports.date like '$request->date' and district_id = '$user_district'")[0]->noDB;
      }
      elseif ($request->date != NULL && $request->district != NULL) {

        if($user_district != $request_district){
          return redirect()->back()->with('message','You do no have permission to view this');
        }

        $types = DB::select("select * from monthly_reports where date = '$request->date' AND  district_id = '$request->district'");
        $dmc = DB::select("SELECT * from monthly_reports where monthly_reports.date like '$request->date' and district_id like '$request->district'");
        $month_dis_total = DB::select("SELECT count(DISTINCT district_id) as total FROM monthly_reports where monthly_reports.date like '$request->date' and district_id like '$request->district'")[0]->total;
        $month_emp_yes = DB::select("SELECT count(Employed_Sector) as yes FROM `monthly_reports` WHERE Employed_Sector = 'yes' and monthly_reports.date like '$request->date' and district_id like '$request->district'")[0]->yes;
        $month_emp_no = DB::select("SELECT count(Employed_Sector) as no_emp FROM `monthly_reports` WHERE Employed_Sector = 'no'  and monthly_reports.date like '$request->date' and district_id like '$request->district'")[0]->no_emp;
        $month_db_yes = DB::select("SELECT count(monthly_reports.Database) as yesDB FROM `monthly_reports` WHERE DFC = 'yes' and monthly_reports.date like '$request->date' and district_id like '$request->district'")[0]->yesDB;
        $month_db_no = DB::select("SELECT count(monthly_reports.Database) as noDB FROM `monthly_reports` WHERE DFC = 'no'  and monthly_reports.date like '$request->date' and district_id like '$request->district'")[0]->noDB;
      }
      elseif ($request->date == NULL && $request->district != NULL) {

        if($user_district != $request_district){
          return redirect()->back()->with('message','You do no have permission to view this');
        }

          $types = DB::select("select * from monthly_reports where district_id = '$request->district'");
          $dmc = DB::select("SELECT * from monthly_reports where district_id like '$request->district'");
          $month_dis_total = DB::select("SELECT count(DISTINCT district_id) as total FROM monthly_reports where district_id like '$request->district'")[0]->total;
          $month_emp_yes = DB::select("SELECT count(Employed_Sector) as yes FROM `monthly_reports` WHERE Employed_Sector = 'yes' and district_id like '$request->district'")[0]->yes;
          $month_emp_no = DB::select("SELECT count(Employed_Sector) as no_emp FROM `monthly_reports` WHERE Employed_Sector = 'no'  and district_id like '$request->district'")[0]->no_emp;
          $month_db_yes = DB::select("SELECT count(monthly_reports.Database) as yesDB FROM `monthly_reports` WHERE DFC = 'yes'  and district_id like '$request->district'")[0]->yesDB;
          $month_db_no = DB::select("SELECT count(monthly_reports.Database) as noDB FROM `monthly_reports` WHERE DFC = 'no'   and district_id like '$request->district'")[0]->noDB;
      }
      else {
          $types = DB::select('select * from monthly_reports where district_id = '.$user_district.'');
          $dmc = DB::select('select * from monthly_reports where district_id = '.$user_district.'');
          $month_dis_total = DB::select("SELECT count(DISTINCT district_id) as total FROM monthly_reports WHERE district_id = '$user_district'  ")[0]->total;
          $month_emp_yes = DB::select("SELECT count(Employed_Sector) as yes FROM `monthly_reports` WHERE Employed_Sector = 'yes' and district_id = '$user_district' ")[0]->yes;
          $month_emp_no = DB::select("SELECT count(Employed_Sector) as no_emp FROM `monthly_reports` WHERE Employed_Sector = 'no' and district_id = '$user_district'  ")[0]->no_emp;
          $month_db_yes = DB::select("SELECT count(monthly_reports.Database) as yesDB FROM `monthly_reports` WHERE DFC = 'yes' and district_id = '$user_district' ")[0]->yesDB;
          $month_db_no = DB::select("SELECT count(monthly_reports.Database) as noDB FROM `monthly_reports` WHERE DFC = 'no' and district_id = '$user_district' ")[0]->noDB;
      }
      foreach ($dmc as  $monthlyrep) {
        $month_Applying_Job    += $monthlyrep->Applying_Job;
        $month_Vacancies    += $monthlyrep->Vacancies;
        $month_Regular_Employment    += $monthlyrep->Regular_Employment;
        $month_Visited_DMC    += $monthlyrep->Visited_DMC;
        $month_Placed_job    += $monthlyrep->Placed_job;
      }
      $district = Bdistrict::where('id','=',$user_district);
    }
    else {
    if ($request->date != NULL && $request->district == NULL) {
      $types = DB::select("select * from monthly_reports where date = '$request->date'");
      $dmc = DB::select("select * from monthly_reports where date like '$request->date'");
      $month_dis_total = DB::select("SELECT count(DISTINCT district_id) as total FROM monthly_reports where monthly_reports.date like '$request->date'")[0]->total;
      $month_emp_yes = DB::select("SELECT count(DFC) as yes FROM `monthly_reports` WHERE DFC = 'yes' and monthly_reports.date like '$request->date'")[0]->yes;
      $month_emp_no = DB::select("SELECT count(DFC) as no_emp FROM `monthly_reports` WHERE DFC = 'no'  and monthly_reports.date like '$request->date'")[0]->no_emp;
      $month_db_yes = DB::select("SELECT count(monthly_reports.Database) as yesDB FROM `monthly_reports` WHERE DFC = 'yes' and monthly_reports.date like '$request->date'")[0]->yesDB;
      $month_db_no = DB::select("SELECT count(monthly_reports.Database) as noDB FROM `monthly_reports` WHERE DFC = 'no'  and monthly_reports.date like '$request->date'")[0]->noDB;
    }
    elseif ($request->date != NULL && $request->district != NULL) {
      $types = DB::select("select * from monthly_reports where date = '$request->date' AND  district_id = '$request->district'");
      $dmc = DB::select("SELECT * from monthly_reports where monthly_reports.date like '$request->date' and district_id like '$request->district'");
      $month_dis_total = DB::select("SELECT count(DISTINCT district_id) as total FROM monthly_reports where monthly_reports.date like '$request->date' and district_id like '$request->district'")[0]->total;
      $month_emp_yes = DB::select("SELECT count(Employed_Sector) as yes FROM `monthly_reports` WHERE Employed_Sector = 'yes' and monthly_reports.date like '$request->date' and district_id like '$request->district'")[0]->yes;
      $month_emp_no = DB::select("SELECT count(Employed_Sector) as no_emp FROM `monthly_reports` WHERE Employed_Sector = 'no'  and monthly_reports.date like '$request->date' and district_id like '$request->district'")[0]->no_emp;
      $month_db_yes = DB::select("SELECT count(monthly_reports.Database) as yesDB FROM `monthly_reports` WHERE DFC = 'yes' and monthly_reports.date like '$request->date' and district_id like '$request->district'")[0]->yesDB;
      $month_db_no = DB::select("SELECT count(monthly_reports.Database) as noDB FROM `monthly_reports` WHERE DFC = 'no'  and monthly_reports.date like '$request->date' and district_id like '$request->district'")[0]->noDB;
    }
    elseif ($request->date == NULL && $request->district != NULL) {
        $types = DB::select("select * from monthly_reports where district_id = '$request->district'");
        $dmc = DB::select("SELECT * from monthly_reports where district_id like '$request->district'");
        $month_dis_total = DB::select("SELECT count(DISTINCT district_id) as total FROM monthly_reports where district_id like '$request->district'")[0]->total;
        $month_emp_yes = DB::select("SELECT count(Employed_Sector) as yes FROM `monthly_reports` WHERE Employed_Sector = 'yes' and district_id like '$request->district'")[0]->yes;
        $month_emp_no = DB::select("SELECT count(Employed_Sector) as no_emp FROM `monthly_reports` WHERE Employed_Sector = 'no'  and district_id like '$request->district'")[0]->no_emp;
        $month_db_yes = DB::select("SELECT count(monthly_reports.Database) as yesDB FROM `monthly_reports` WHERE DFC = 'yes'  and district_id like '$request->district'")[0]->yesDB;
        $month_db_no = DB::select("SELECT count(monthly_reports.Database) as noDB FROM `monthly_reports` WHERE DFC = 'no'   and district_id like '$request->district'")[0]->noDB;
    }
    else {
        $types = DB::select('select * from monthly_reports');
        $dmc = DB::select('select * from monthly_reports');
        $month_dis_total = DB::select("SELECT count(DISTINCT district_id) as total FROM monthly_reports")[0]->total;
        $month_emp_yes = DB::select("SELECT count(Employed_Sector) as yes FROM `monthly_reports` WHERE Employed_Sector = 'yes' ")[0]->yes;
        $month_emp_no = DB::select("SELECT count(Employed_Sector) as no_emp FROM `monthly_reports` WHERE Employed_Sector = 'no'  ")[0]->no_emp;
        $month_db_yes = DB::select("SELECT count(monthly_reports.Database) as yesDB FROM `monthly_reports` WHERE DFC = 'yes' ")[0]->yesDB;
        $month_db_no = DB::select("SELECT count(monthly_reports.Database) as noDB FROM `monthly_reports` WHERE DFC = 'no' ")[0]->noDB;
    }
    foreach ($dmc as  $monthlyrep) {
      $month_Applying_Job    += $monthlyrep->Applying_Job;
      $month_Vacancies    += $monthlyrep->Vacancies;
      $month_Regular_Employment    += $monthlyrep->Regular_Employment;
      $month_Visited_DMC    += $monthlyrep->Visited_DMC;
      $month_Placed_job    += $monthlyrep->Placed_job;
    }
    $district = Bdistrict::select('id','name')->get();
    }
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setCellValue('A1', 'Month of Report');
    $sheet->setCellValue('B1', 'District Name');
    $sheet->setCellValue('C1', 'District Facilitation Cells established (Yes/No)');
    $sheet->setCellValue('D1', 'Number of PWDs guided and facilitated for applying job in public and private sector');
    $sheet->setCellValue('E1', 'Number of PWDs who were given information of available vacancies / job advertisements against 3% quota');
    $sheet->setCellValue('F1', 'Number of PWDs who were provided regular employment in the district');
    $sheet->setCellValue('G1', 'Number of private establishment visited in coordination with DMCs');
    $sheet->setCellValue('H1', 'Number of PWDs placed for job in private establishment');
    $sheet->setCellValue('I1', 'Data base of PWDs employed in public or private sector maintained (Yes/No)');


    $sheet->setCellValue('A2', 'Total Count: ');
    $sheet->setCellValue('B2', $month_dis_total);
    $sheet->setCellValue('C2','Yes: '.$month_emp_yes.' No: '.$month_emp_no);
    $sheet->setCellValue('D2', $month_Applying_Job);
    $sheet->setCellValue('E2', $month_Vacancies);
    $sheet->setCellValue('F2', $month_Regular_Employment);
    $sheet->setCellValue('G2', $month_Visited_DMC);
    $sheet->setCellValue('H2', $month_Placed_job);
    $sheet->setCellValue('I2', 'Yes: '.$month_db_yes.' No: '.$month_db_no);

    $rows = 3;
    foreach($types as $type){
        $sheet->setCellValue('A'. $rows, $type->date);
        foreach($district as $dis){
          if ($type->district_id == $dis->id)
            {
              $sheet->setCellValue('B'. $rows, $dis->name);
            }
        }
        $sheet->setCellValue('C'. $rows, $type->DFC);
        $sheet->setCellValue('D'. $rows, $type->Applying_Job);
        $sheet->setCellValue('E'. $rows, $type->Vacancies);
        $sheet->setCellValue('F'. $rows, $type->Regular_Employment);
        $sheet->setCellValue('G'. $rows, $type->Visited_DMC);
        $sheet->setCellValue('H'. $rows, $type->Placed_job);
        $sheet->setCellValue('I'. $rows, $type->Database);
      $rows++;
    }
    $fileName = "report.xlsx";
    $writer = new Xlsx($spreadsheet);
    $writer->save("export/".$fileName);
    header("Content-Type: application/vnd.ms-excel");
    return redirect(url('/')."/export/".$fileName);
  }

  public function monthlyreport_DCRC_exportexcel(Request $request) {
    $month_Complaints_Filed = $month_Complaints_Received = $month_Pending_Complaints = $month_Referred_PCRDP = $month_momfile = $month_dis_total = 0;
    if(auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare'))
    {
      $user_district = auth()->user()->district;

      if ($request->date != NULL && $request->district == NULL) {
        $types = DB::select("select * from monthly_reports where date = '$request->date' and district_id = '$user_district'");
        $dmc = DB::select("select * from monthly_reports where date like '$request->date' and district_id = '$user_district'");
        $month_dis_total = DB::select("SELECT count(DISTINCT district_id) as total FROM monthly_reports where monthly_reports.date like '$request->date' and district_id = '$user_district'")[0]->total;
      }
      elseif ($request->date != NULL && $request->district != NULL) {
        if($user_district != $request->district){
          return redirect()->back()->with('message','You do not have permission to view this.');
        }
        $types = DB::select("select * from monthly_reports where date = '$request->date' AND  district_id = '$request->district'");
        $dmc = DB::select("SELECT * from monthly_reports where monthly_reports.date like '$request->date' and district_id like '$request->district'");
        $month_dis_total = DB::select("SELECT count(DISTINCT district_id) as total FROM monthly_reports where monthly_reports.date like '$request->date' and district_id like '$request->district'")[0]->total;
      }
      elseif ($request->date == NULL && $request->district != NULL) {
          if($user_district != $request->district){
            return redirect()->back()->with('message','You do not have permission to view this.');
          }
          $types = DB::select("select * from monthly_reports where district_id = '$request->district'");
          $dmc = DB::select("SELECT * from monthly_reports where district_id like '$request->district'");
          $month_dis_total = DB::select("SELECT count(DISTINCT district_id) as total FROM monthly_reports where district_id like '$request->district'")[0]->total;
      }
      else {
          $types = DB::select('select * from monthly_reports where district_id = '.$user_district.'');
          $dmc = DB::select('select * from monthly_reports where district_id = '.$user_district.'');
          $month_dis_total = DB::select("SELECT count(DISTINCT district_id) as total FROM monthly_reports where district_id = '$user_district'")[0]->total;
      }
      foreach ($dmc as  $monthlyrep) {
        $month_Complaints_Filed       += $monthlyrep->Complaints_Filed;
        $month_Complaints_Received    += $monthlyrep->Complaints_Received;
        $month_Pending_Complaints     += $monthlyrep->Pending_Complaints;
        $month_Referred_PCRDP         += $monthlyrep->Referred_PCRDP;
      }
      $district = Bdistrict::where('id','=',$user_district);
    }
    else {

    if ($request->date != NULL && $request->district == NULL) {
      $types = DB::select("select * from monthly_reports where date = '$request->date'");
      $dmc = DB::select("select * from monthly_reports where date like '$request->date'");
      $month_dis_total = DB::select("SELECT count(DISTINCT district_id) as total FROM monthly_reports where monthly_reports.date like '$request->date'")[0]->total;
    }
    elseif ($request->date != NULL && $request->district != NULL) {
      $types = DB::select("select * from monthly_reports where date = '$request->date' AND  district_id = '$request->district'");
      $dmc = DB::select("SELECT * from monthly_reports where monthly_reports.date like '$request->date' and district_id like '$request->district'");
      $month_dis_total = DB::select("SELECT count(DISTINCT district_id) as total FROM monthly_reports where monthly_reports.date like '$request->date' and district_id like '$request->district'")[0]->total;
    }
    elseif ($request->date == NULL && $request->district != NULL) {
        $types = DB::select("select * from monthly_reports where district_id = '$request->district'");
        $dmc = DB::select("SELECT * from monthly_reports where district_id like '$request->district'");
        $month_dis_total = DB::select("SELECT count(DISTINCT district_id) as total FROM monthly_reports where district_id like '$request->district'")[0]->total;
    }
    else {
        $types = DB::select('select * from monthly_reports');
        $dmc = DB::select('select * from monthly_reports');
        $month_dis_total = DB::select("SELECT count(DISTINCT district_id) as total FROM monthly_reports")[0]->total;
    }
    foreach ($dmc as  $monthlyrep) {
      $month_Complaints_Filed       += $monthlyrep->Complaints_Filed;
      $month_Complaints_Received    += $monthlyrep->Complaints_Received;
      $month_Pending_Complaints     += $monthlyrep->Pending_Complaints;
      $month_Referred_PCRDP         += $monthlyrep->Referred_PCRDP;
    }

      $district = Bdistrict::select('id','name')->get();
    }

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setCellValue('A1', 'Month of Report');
    $sheet->setCellValue('B1', 'District Name');
    $sheet->setCellValue('C1', 'Total No. of Complaints Filed to DCRC');
    $sheet->setCellValue('D1', 'No. of Complaints Received');
    $sheet->setCellValue('E1', 'Pending Complaints');
    $sheet->setCellValue('F1', 'Complaints Referred to PCRDP');
    $sheet->setCellValue('G1', 'Attached Report');


    $sheet->setCellValue('A2', 'Total Count: ');
    $sheet->setCellValue('B2', $month_dis_total);
    $sheet->setCellValue('C2', $month_Complaints_Filed);
    $sheet->setCellValue('D2', $month_Complaints_Received);
    $sheet->setCellValue('E2', $month_Pending_Complaints);
    $sheet->setCellValue('F2', $month_Referred_PCRDP);
    $sheet->setCellValue('G2', '');
    $rows = 3;
    foreach($types as $type){
        $sheet->setCellValue('A'. $rows, $type->date);
        foreach($district as $dis){
          if ($type->district_id == $dis->id)
            {
              $sheet->setCellValue('B'. $rows, $dis->name);
            }
        }
        $sheet->setCellValue('C'. $rows, $type->Complaints_Filed);
        $sheet->setCellValue('D'. $rows, $type->Complaints_Received);
        $sheet->setCellValue('E'. $rows, $type->Pending_Complaints);
        $sheet->setCellValue('F'. $rows, $type->Referred_PCRDP);
        $sheet->setCellValue('G'. $rows, $type->momfile);
      $rows++;
    }
    $fileName = "report.xlsx";
    $writer = new Xlsx($spreadsheet);
    $writer->save("export/".$fileName);
    header("Content-Type: application/vnd.ms-excel");
    return redirect(url('/')."/export/".$fileName);
  }



   public function chalan()
    {
        return view('chalan');
    }
}
