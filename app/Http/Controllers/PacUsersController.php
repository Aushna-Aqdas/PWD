<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Districtofd;
use Spatie\Permission\Models\Role;
use DB;
use Hash;
use Illuminate\Support\Arr;

class PacUsersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $data = User::role('PAC')->orderBy('id','DESC')->paginate(5);
        return view('dpregformviews.pac.paclist',compact('data'))
            ->with('i', ($request->input('page', 1) - 1) * 5);
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $roles = Role::pluck('name','name')->all();
        return view('dpregformviews.pac.createpac',compact('roles'));
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = User::find($id);
        $roles = Role::pluck('name','name')->all();
        $userRole = $user->roles->pluck('name','name')->all();
        return view('dpregformviews.pac.editpac',compact('user','roles','userRole'));
    }

    
    public function pactype(Request $request, $id){
        $user = User::find($id);
        $types = DB::table('types')->get();
        return view('dpregformviews.pac.pactype', compact('id','types', 'user'));
      }

      public function store_pactype(Request $request)
      {  
        $ty =  array($request->typeofd);
        $types = json_encode($ty); 
          DB::insert('insert into pacs ( user_id,name,pmdc,typeofd) values (?, ?,?,?)', [$request->user_id,$request->name,$request->pmdc,$types]);
          return redirect('/pacusers');
      }

    //   public function store_pactype(Request $request)
    //   {  
    //       DB::insert('insert into pacs ( user_id,name,pmdc,typeofd) values (?, ?,?,?)', [$request->user_id,$request->name,$request->pmdc,$request->typeofd]);
    //       return redirect('/pacusers');
    //   }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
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
        $user->update($input);
        DB::table('model_has_roles')->where('model_id',$id)->delete();
    
        $user->assignRole($request->input('roles'));
    
        return redirect()->route('pacusers.index')
                        ->with('success','PAC user updated successfully');
    }

}
