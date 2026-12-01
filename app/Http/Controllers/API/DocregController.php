<?php
namespace App\Http\Controllers\API;
use Validator,Redirect,Response,File,DB;
use App\Models\Pwdpinfo;
use App\Models\Province;
use App\Models\Appointment;
use App\Models\Docform;
use App\Http\Controllers\Controller;
use App\Models\Bdistrict;
use App\Models\Mboard;
use App\Models\Docprofile;

use App\Models\Adate;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Tldata;

use Illuminate\Support\Facades\Auth;

class DocregController extends Controller{
  
    public function show(Docprofile $docprofiles, Province $provinces, Bdistrict $districts, Mboard $boards, $uid){
        $docprofiles =Docprofile::all()->where('user_id',$uid);
        $provinces= Province::all();
        $districts= Bdistrict::all();
        $boards= Mboard::all();
           return response() -> json([
                'success' => 'Doctor-profile',
                'docprofiles' => $docprofiles,
                'districts' => $districts,
                'provinces' => $provinces,
                'boards' => $boards,
                'status' => 200,
            ], 200);
    }
    public function index($bid){              
        $provinces= Province::select('id','name')->get();
        $districts= Bdistrict::select('id','name')->get();
        $boards= Mboard::select('id','name')->get();
        $mboard = DB::select("SELECT name from mboards where id = $bid")[0]->name;
        $docprofiles= Docprofile::where('aboard',$bid)->get();
        foreach($docprofiles as $dat){
          foreach($provinces as $b){
            if($b->id==$dat->aprovince){
              $dat->aprovince=$b->name;
            }
          }
        }
        foreach($docprofiles as $dat){
          foreach($districts as $b){
            if($b->id==$dat->adistrict){
              $dat->adistrict=$b->name;
            }
          }
        }
        foreach($docprofiles as $dat){
          foreach($boards as $b){
            if($b->id==$dat->aboard){
              $dat->aboard=$b->name;
            }
          }
        }
        return response() -> json([
            'success' => 'Doctor-profile',
            'docprofiles' => $docprofiles,
            'status' => 200,
        ], 200);
    }

    public function update(Request $request, $id){
      $this->validate($request,[
        'docprofiles.*.availabledate' => '',
        'limitap'=>''
      ]);
      $date = [];
      $availableDateArray = json_decode($request->availabledate, true);
      foreach ($availableDateArray as $item) {
        $date[] = $item['date'];
    }

    
      $s = implode(",", $date);
      
     
      $user1 = Docprofile::find($id); 
      $user = Adate::find($id);
      $user1->availabledate = $s;
      $user->name = $s;
      $user->limitap = $request['limitap'];
      $user1->save();
      $user->save();

      
      return response() -> json([
        'success' => 'Doctor-profile..',
        'docprofiles' => $request->all(),
        'status' => 200,
      ], 200);

    }
    
    public function searchProfile($bid, $key){              
      $provinces= Province::select('id','name')->get();
      $districts= Bdistrict::select('id','name')->get();
      $boards= Mboard::select('id','name')->get();
  
      $docprofiles = Docprofile::leftJoin('mboards', 'docprofiles.aboard', '=', 'mboards.id')
        ->leftJoin('bdistricts', 'docprofiles.adistrict', '=', 'bdistricts.id')
        ->leftJoin('provinces', 'docprofiles.aprovince', '=', 'provinces.id')
        ->where('docprofiles.aboard', $bid)
        ->where(function ($query) use ($key) {
            $key = strtolower($key);
            $query->whereRaw('LOWER(mboards.name) LIKE ?', ['%' . $key . '%'])
                ->orWhereRaw('LOWER(bdistricts.name) LIKE ?', ['%' . $key . '%'])
                ->orWhereRaw('LOWER(provinces.name) LIKE ?', ['%' . $key . '%'])
                ->orWhereRaw('LOWER(docprofiles.boardnum) LIKE ?', ['%' . $key . '%']);
        })
        ->get(['docprofiles.*', 'mboards.name as board_name', 'bdistricts.name as district_name', 'provinces.name as province_name']);


      foreach($docprofiles as $dat){
        foreach($provinces as $b){
          if($b->id==$dat->aprovince){
            $dat->aprovince=$b->name;
          }
        }
      }
      foreach($docprofiles as $dat){
        foreach($districts as $b){
          if($b->id==$dat->adistrict){
            $dat->adistrict=$b->name;
          }
        }
      }
      foreach($docprofiles as $dat){
        foreach($boards as $b){
          if($b->id==$dat->aboard){
            $dat->aboard=$b->name;
          }
        }
      }
    
      return response() -> json([
          'success' => 'Search Results Doctor-profile',
          'docprofiles' => $docprofiles,
          'status' => 200,
      ], 200);
    }
  }
?>