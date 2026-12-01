<?php

namespace App\Http\Controllers;

use DB;
use App\Models\Mboard;
use App\Models\Bdistrict;
use Illuminate\Http\Request;

class Recontroller extends Controller
{
  public function __construct()
  {
    $this->middleware('auth');
  }

  public function revendordistrict(Request $request)
  {
    return view('qavendor.revendordistrict');
  }
  public function qavendorprofile(Request $request, $board){
    $nu = NULL;
    if (is_null($request->aboard)) {
      $board = $board;
    } else {
      $board = $request->aboard;
    }
    $pwdpinfos =  DB::table('users')
      ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
      ->leftjoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->leftjoin('qas', 'pwdpinfos.id', '=', 'qas.pwdinfo_id')
      ->leftjoin('vendors', 'pwdpinfos.id', '=', 'vendors.pwdinfo_id')
      ->select('qas.all_doc_s as qad', 'qas.DC as qdc', 'qas.AR as qar', 'qas.Scan as qs', 'qas.Index as qi', 'qas.Pic as qp', 'qas.CNIC_front as qcf', 'qas.CNIC_back as qcb', 'qas.Bform as qbfo', 'qas.Bcertificate as qbcerti', 'vendors.all_doc_s', 'vendors.DC', 'vendors.AR', 'vendors.Scan', 'vendors.Index', 'vendors.Pic', 'vendors.CNIC_front', 'vendors.remarks as rem', 'vendors.CNIC_back', 'vendors.Bform', 'vendors.Bcertificate', 'users.board', 'users.district', 'users.id', 'pwdpinfos.id', 'pwdpinfos.user_id', 'pwdpinfos.regdate', 'pwdpinfos.image', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'pwdpinfos.cnic', 'docforms.pwdpinfos_id', 'docforms.reportfile', 'docforms.reportfile2')
      ->where([
        ['users.board', '=', $board],
        ['pwdpinfos.regdate', '<', '2021-10-01'],
        ['qas.all_doc_s', '=', 'No'],
        ['qas.pendingatdept', '=', 'No'],
        ['vendors.pendingatdept', '!=', 'Yes'],
        ['vendors.remarks', '!=', '1'],
      ])
      ->orwhere([
        ['users.board', '=', $board],
        ['pwdpinfos.regdate', '<', '2021-10-01'],
        ['qas.all_doc_s', '=', 'No'],
        ['qas.pendingatdept', '=', ''],
        ['vendors.pendingatdept', '!=', 'Yes'],
        ['vendors.remarks', '!=', '1'],

      ])
      ->orwhere([
        ['users.board', '=', $board],
        ['pwdpinfos.regdate', '<', '2021-10-01'],
        ['qas.all_doc_s', '=', 'No'],
        ['qas.pendingatdept', NUll],
        ['vendors.pendingatdept', '!=', 'Yes'],
        ['vendors.remarks', '!=', '1'],

      ])
      ->orwhere([
        ['users.board', '=', $board],
        ['pwdpinfos.regdate', '<', '2021-10-01'],
        ['vendors.all_doc_s', '=', 'No'],
        ['vendors.remarks', '=', ''],

      ])
      ->orwhere([
        ['users.board', '=', $board],
        ['pwdpinfos.regdate', '<', '2021-10-01'],
        ['qas.all_doc_s', '=', 'No'],
        ['qas.pendingatdept', NUll],
        ['vendors.pendingatdept', NULL],
        ['vendors.remarks', NULL],

      ])
      ->orwhere([
        ['users.board', '=', $board],
        ['pwdpinfos.regdate', '<', '2021-10-01'],
        ['qas.all_doc_s', '=', 'No'],
        ['qas.pendingatdept', '=', 'No'],
        ['vendors.pendingatdept', '!=', 'Yes'],
        ['vendors.pendingatdept', NULL],
        ['vendors.remarks', NULL],

      ])
      ->orwhere([
        ['users.board', '=', $board],
        ['pwdpinfos.regdate', '<', '2021-10-01'],
        ['qas.all_doc_s', '=', 'No'],
        ['qas.pendingatdept', '=', ''],
        ['vendors.pendingatdept', '!=', 'Yes'],
        ['vendors.pendingatdept', NULL],
        ['vendors.remarks', NULL],
      ])
      ->paginate(10)->appends(request()->query());
    $aboard     = $board;
    $districts  = Bdistrict::select('id', 'name')->get();
    $boards     = Mboard::select('id', 'name')->get();
    return view('qavendor.reqaprofile', compact('pwdpinfos', 'districts', 'boards', 'aboard'));
  }
  public function search(Request $request,  $board){
    if (is_null($request->aboard)) {
      $board = $board;
    } else {
      $board = $request->aboard;
    }
    $search = $request->input('q');
    $pwdpinfos =  DB::table('users')
      ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
      ->leftjoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->leftjoin('qas', 'pwdpinfos.id', '=', 'qas.pwdinfo_id')
      ->leftjoin('vendors', 'pwdpinfos.id', '=', 'vendors.pwdinfo_id')
      ->select('qas.all_doc_s as qad', 'qas.DC as qdc', 'qas.AR as qar', 'qas.Scan as qs', 'qas.Index as qi', 'qas.Pic as qp', 'qas.CNIC_front as qcf', 'qas.CNIC_back as qcb', 'qas.Bform as qbfo', 'qas.Bcertificate as qbcerti', 'vendors.all_doc_s', 'vendors.DC', 'vendors.AR', 'vendors.Scan', 'vendors.Index', 'vendors.Pic', 'vendors.CNIC_front', 'vendors.remarks as rem', 'vendors.CNIC_back', 'vendors.Bform', 'vendors.Bcertificate', 'users.board', 'users.district', 'users.id', 'pwdpinfos.id', 'pwdpinfos.user_id', 'pwdpinfos.regdate', 'pwdpinfos.image', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'pwdpinfos.cnic', 'docforms.pwdpinfos_id', 'docforms.reportfile', 'docforms.reportfile2')
      ->where([
        ['users.board', '=', $board],
        ['pwdpinfos.regdate', '<', '2021-10-01'],
        ['qas.all_doc_s', '=', 'No'],
        ['qas.pendingatdept', '=', 'No'],
        ['vendors.pendingatdept', '!=', 'Yes'],
        ['vendors.remarks', '!=', '1'],
        ['pwdpinfos.cnic', 'LIKE', "%{$search}%"],

      ])
      ->orwhere([
        ['users.board', '=', $board],
        ['pwdpinfos.regdate', '<', '2021-10-01'],
        ['qas.all_doc_s', '=', 'No'],
        ['qas.pendingatdept', '=', ''],
        ['vendors.pendingatdept', '!=', 'Yes'],
        ['vendors.remarks', '!=', '1'],
        ['pwdpinfos.cnic', 'LIKE', "%{$search}%"],
      ])
      ->orwhere([
        ['users.board', '=', $board],
        ['pwdpinfos.regdate', '<', '2021-10-01'],
        ['qas.all_doc_s', '=', 'No'],
        ['qas.pendingatdept', NUll],
        ['vendors.pendingatdept', '!=', 'Yes'],
        ['vendors.remarks', '!=', '1'],
        ['pwdpinfos.cnic', 'LIKE', "%{$search}%"],

      ])
      ->orwhere([
        ['users.board', '=', $board],
        ['pwdpinfos.regdate', '<', '2021-10-01'],
        ['qas.all_doc_s', '=', 'No'],
        ['qas.pendingatdept', NUll],
        ['vendors.pendingatdept', NULL],
        ['vendors.remarks', NULL],
        ['pwdpinfos.cnic', 'LIKE', "%{$search}%"],
      ])
      ->orwhere([
        ['users.board', '=', $board],
        ['pwdpinfos.regdate', '<', '2021-10-01'],
        ['qas.all_doc_s', '=', 'No'],
        ['qas.pendingatdept', '=', 'No'],
        ['vendors.pendingatdept', '!=', 'Yes'],
        ['vendors.pendingatdept', NULL],
        ['vendors.remarks', NULL],
        ['pwdpinfos.cnic', 'LIKE', "%{$search}%"],
      ])
      ->orwhere([
        ['users.board', '=', $board],
        ['pwdpinfos.regdate', '<', '2021-10-01'],
        ['qas.all_doc_s', '=', 'No'],
        ['qas.pendingatdept', '=', ''],
        ['vendors.pendingatdept', '!=', 'Yes'],
        ['vendors.pendingatdept', NULL],
        ['vendors.remarks', NULL],
        ['pwdpinfos.cnic', 'LIKE', "%{$search}%"],

      ])
      
      ->paginate(10)->appends(request()->query());
    $districts  = Bdistrict::select('id', 'name')->get();
    $boards     = Mboard::select('id', 'name')->get();
    $aboard     = $request->aboard;
    return view('qavendor.reqaprofile', compact('pwdpinfos', 'districts', 'boards', 'aboard'))->with('i', 'aboard');
  }
  public function qavendorprofiled(Request $request, $board){
    if (is_null($request->aboard)) {
      $board = $board;
    } else {
      $board = $request->aboard;
    }
    $pwdpinfos =  DB::table('users')
      ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
      ->leftjoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->leftjoin('vendors', 'pwdpinfos.id', '=', 'vendors.pwdinfo_id')
      ->leftjoin('qas', 'pwdpinfos.id', '=', 'qas.pwdinfo_id')
      ->select('qas.all_doc_s as qad', 'qas.DC as qdc', 'qas.AR as qar', 'qas.Scan as qs', 'qas.Index as qi', 'qas.Pic as qp', 'qas.CNIC_front as qcf', 'qas.CNIC_back as qcb', 'qas.Bform as qbfo', 'qas.Bcertificate as qbcerti', 'vendors.all_doc_s', 'vendors.DC', 'vendors.AR', 'vendors.Scan', 'vendors.Index', 'vendors.Pic', 'vendors.remarks as rem', 'vendors.CNIC_front', 'vendors.CNIC_back', 'vendors.Bform', 'vendors.Bcertificate', 'users.board', 'users.district', 'users.id', 'pwdpinfos.id', 'pwdpinfos.user_id', 'pwdpinfos.regdate', 'pwdpinfos.image', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'pwdpinfos.cnic', 'docforms.pwdpinfos_id', 'docforms.reportfile', 'docforms.reportfile2')
      ->where([
        ['users.board', '=', $board],
        ['pwdpinfos.regdate', '<', '2021-10-01'],
        ['qas.all_doc_s', '=', 'No'],
        ['qas.pendingatdept', '=', 'No'],
      ])
      ->orwhere([
        ['users.board', '=', $board],
        ['pwdpinfos.regdate', '<', '2021-10-01'],
        ['qas.all_doc_s', '=', 'No'],
        ['vendors.remarks', '!=', '1'],

      ])

      ->whereNull('vendors.remarks')
      ->paginate(10)->appends(request()->query());

    $aboard = $board;
    $districts = Bdistrict::select('id', 'name')->get();
    $boards = Mboard::select('id', 'name')->get();
    return view('qavendor.reqaprofile', compact('pwdpinfos', 'districts', 'boards', 'aboard'));
  }
}
