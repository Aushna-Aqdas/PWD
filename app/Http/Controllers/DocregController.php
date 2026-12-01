<?php

namespace App\Http\Controllers;

use DB;
use App\Models\Pwdpinfo;
use App\Models\Province;
use App\Models\Bdistrict;
use App\Models\Mboard;
use App\Models\Docprofile;
use App\Models\Adate;
use Illuminate\Http\Request;
use App\Models\Tldata;

use Illuminate\Support\Facades\Auth;

class DocregController extends Controller
{
  function __construct()
  {
    $this->middleware('permission:doctor-profile-list|doctor-profile-create|doctor-profile-edit|doctor-profile-delete', ['only' => ['index', 'store', 'show']]);
    $this->middleware('permission:doctor-profile-create', ['only' => ['create', 'store']]);
    $this->middleware('permission:doctor-profile-edit', ['only' => ['edit', 'update']]);
    $this->middleware('permission:doctor-profile-delete', ['only' => ['destroy']]);
  }
  public function index()
  {
    $provinces  = Province::select('id', 'name')->get();
    $districts  = Bdistrict::select('id', 'name')->get();
    $boards     = Mboard::select('id', 'name')->get();
    $user       = Auth::user()->board;
    $mboard     = DB::select("SELECT name from mboards where id = $user")[0]->name;
    $docprofiles  = Docprofile::where('aboard', $user)->get();
    foreach ($docprofiles as $dat) {
      foreach ($provinces as $b) {
        if ($b->id == $dat->aprovince) {
          $dat->aprovince = $b->name;
        }
      }
    }
    foreach ($docprofiles as $dat) {
      foreach ($districts as $b) {
        if ($b->id == $dat->adistrict) {
          $dat->adistrict = $b->name;
        }
      }
    }
    foreach ($docprofiles as $dat) {
      foreach ($boards as $b) {
        if ($b->id == $dat->aboard) {
          $dat->aboard = $b->name;
        }
      }
    }
    return view('dpregformviews.doctor.docindex', compact('docprofiles'));
  }
  public function createtl(Pwdpinfo $pwdpinfo)
  {
    return view('dpregformviews.doctor.tl', compact('pwdpinfo'));
  }
  public function tlstore(Request $request)
  {
    $id     = Auth::user()->id;
    $board  = Auth::user()->board;
    $data   = $request->validate([
      'tevta' => '',
      'labor' => '',
    ]);
    $user   = Tldata::updateOrCreate(['board_id' => $board], [
      'user_id' => $id,
      'board_id' => $board,
      'tevta' => $request['tevta'],
      'labor' => $request['labor'],
    ]);

    return redirect()->route('MBdashboard');
  }
  public function create(Pwdpinfo $pwdpinfo)
  {
    return view('dpregformviews.doctor.docprofile', compact('pwdpinfo'));
  }
  public function store(Request $request)
  {
    $data = $request->validate([
      'aprovince' => 'required',
      'adistrict' => 'required',
      'aboard'    => 'required',
      'boardnum'  => 'required',
      'docprofiles.*.availabledate' => 'required',
      'requestfor' => 'required',
      'limitap' => 'required',
    ]);
    $user = auth()->user();
    $d = [];
    foreach ($request->availabledate as $key => $value) {

      $d[] = $value;
    }
    $r = json_encode($d);
    $s = implode(",", $d);

    Docprofile::insert([
      'user_id'       => $user->id,
      'aprovince'     => $request['aprovince'],
      'adistrict'     => $request['adistrict'],
      'aboard'        => $request['aboard'],
      'boardnum'      => $request['boardnum'],
      'availabledate' => $s,

    ]);

    Adate::insert([
      'name'        => $s,
      'mboard_id'   => $request['aboard'],
      'requestfor'  => $request['requestfor'],
      'boardnum'    => $request['boardnum'],
      'limitap'     => $request['limitap'],
    ]);
    return redirect()->route('MBdashboard');
  }
  public function show()
  {
    $user         = Auth::user()->id;
    $docprofiles  = Docprofile::where('user_id', $user)->get();
    $provinces    = Province::select('id', 'name')->get();
    $districts    = Bdistrict::select('id', 'name')->get();
    $boards       = Mboard::select('id', 'name')->get();
    return view('dpregformviews.doctor.docshow', compact('docprofiles', 'provinces', 'districts', 'boards'));
  }
  public function edit($id)
  {
    $provinces    = Province::select('id', 'name')->get();
    $districts    = Bdistrict::select('id', 'name')->get();
    $boards       = Mboard::select('id', 'name')->get();
    $docprofiles  = Docprofile::where('id', '=', $id)->get();
    return view('dpregformviews.doctor.editboarddateprofile', compact('docprofiles', 'provinces', 'districts', 'boards'));
  }
  public function update(Request $request, $id)
  {
    $this->validate($request, [
      'docprofiles.*.availabledate' => 'required',
      'limitap' => ''
    ]);
    $d      = [];
    foreach ($request->availabledate as $key => $value) 
    {
      $d[]  = $value;
    }
    $r                    = json_encode($d);
    $s                    = implode(",", $d);
    $user1                = Docprofile::find($id);
    $user                 = Adate::find($id);
    $user1->availabledate = $s;
    $user->name           = $s;
    $user->limitap        = $request['limitap'];
    $user1->save();
    $user->save();
    return redirect()->route('doctor-profile.index')
      ->with('success', ' updated successfully');
  }
}
