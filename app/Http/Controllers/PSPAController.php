<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\PSPA;
use App\Models\Cause;
use App\Models\Nature;
use App\Models\Type;
use App\Models\Bdistrict;
use App\Models\Mboard;
use DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;


class PSPAController extends Controller
{
    public function dashboard()
    {
        return view('PSPA.PSPAdashboard');
    }
    public function list()
    {
        $types=Type::select('id', 'name')->get();
        $natures=Nature::select('id', 'name')->get();
        $causes=Cause::select('id', 'name')->get();
        $districts= Bdistrict::select('id', 'name')->get();
        $boards= Mboard::select('id', 'name')->get();

        $data = DB::table('users')
                 ->leftjoin('pwdpinfos','pwdpinfos.user_id', '=', 'users.id')
                 ->leftjoin('docforms','pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
                 ->leftjoin('pspas','pwdpinfos.id', '=', 'pspas.pwdpinfo_id')
                 ->leftjoin('assessmentreports','pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
                 ->select('pwdpinfos.id', 'pwdpinfos.dob as birth', 'pwdpinfos.firstname as fa', 'pwdpinfos.cnic as cnic', 'pwdpinfos.gender as gen', 'pwdpinfos.lastname as la','pwdpinfos.id as pcrdp','pwdpinfos.regdate as reg','docforms.*', 'pspas.*' , 'pwdpinfos.*', 'assessmentreports.*')
                 ->where('pwdpinfos.regdate', '>=', date('2022-04-01'))
                 ->where('assessmentreports.regn', '!=', NULL)
                 ->paginate(10)->appends(request()->query());
        
        return  view('PSPA.PSPAlist', compact('data', 'types', 'natures', 'causes', 'districts', 'boards'));
    }
    public function search(Request $request)
    {
        $types=Type::select('id', 'name')->get();
        $natures=Nature::select('id', 'name')->get();
        $causes=Cause::select('id', 'name')->get();
        $districts= Bdistrict::select('id', 'name')->get();
        $boards= Mboard::select('id', 'name')->get();
      $search = $request->input('q');
      $data = DB::table('users')
      ->leftjoin('pwdpinfos','pwdpinfos.user_id', '=', 'users.id')
      ->leftjoin('docforms','pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
      ->leftjoin('pspas','pwdpinfos.id', '=', 'pspas.pwdpinfo_id')
      ->leftjoin('assessmentreports','pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
      ->select('pwdpinfos.id', 'pwdpinfos.dob as birth', 'pwdpinfos.firstname as fa', 'pwdpinfos.cnic as cnic', 'pwdpinfos.gender as gen', 'pwdpinfos.lastname as la','pwdpinfos.id as pcrdp','pwdpinfos.regdate as reg','docforms.*', 'pspas.*' , 'pwdpinfos.*', 'assessmentreports.*')
      ->where('pwdpinfos.regdate', '>', date('2022-04-01'))
      ->where('assessmentreports.regn', '!=', NULL)
      ->Where('pwdpinfos.cnic',  'LIKE', "%{$search}%")
      ->orWhere('pwdpinfos.firstname',  'LIKE', "%{$search}%")
      ->orWhere('pwdpinfos.lastname',  'LIKE', "%{$search}%")
      ->paginate(10)->appends(request()->query());
        return  view('PSPA.PSPAlist', compact('data','types', 'natures', 'causes', 'districts', 'boards'))->with('i');
    }

    public function store(Request $request){
        
        $request->validate([
            'pwdpinfo_id' => 'required',
            'organization' => 'required',
            'service' => 'required',
            'todate' => 'required',
            'validdate' => 'required',
        ]);
        $pspa = new PSPA([
            'pwdpinfo_id' => $request->get('pwdpinfo_id'),
            'organization' => $request->get('organization'),
            'service' => $request->get('service'),
            'todate'=> $request->get('todate'),
            'fromdate'=> $request->get('validdate'),
        ]);
        $pspa->save();
        return redirect()->back()->with('success', 'PSPA allocate device or Fund to patient successfully'); 
    }

    public function excel() {
        $pspas = DB::select("SELECT pwdpinfos.id, pwdpinfos.dob as birth, pwdpinfos.firstname as fa, pwdpinfos.cnic as cnic, pwdpinfos.gender as gen, pwdpinfos.lastname as la,pwdpinfos.id as pcrdp,pwdpinfos.regdate as reg, pspas.*, docforms.* , pwdpinfos.*, assessmentreports.*, types.name as ty, causes.name as ca, natures.name as na, prothesiss.name as pro, mequipments.name as me, mtreatments.name as mt , 
        bdistricts.name as dist, mboards.name as brd
        FROM users 
        LEFT JOIN pwdpinfos on users.id= pwdpinfos.user_id 
        LEFT JOIN docforms  on pwdpinfos.id = docforms.pwdpinfos_id 
        LEFT JOIN assessmentreports  on pwdpinfos.id = assessmentreports.pwdpinfos_id 
        LEFT JOIN pspas on pwdpinfos.id = pspas.pwdpinfo_id    
        LEFT JOIN types on types.id = docforms.typeofd
        LEFT JOIN causes on causes.id = docforms.causeofd
        LEFT JOIN natures on natures.id = docforms.natureofd
        LEFT JOIN prothesiss on prothesiss.id = docforms.prosthisis
        LEFT JOIN mequipments on mequipments.id = docforms.mequip
        LEFT JOIN mtreatments on mtreatments.id = docforms.mtreat
        LEFT JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
        LEFT JOIN mboards on mboards.id = assessmentreports.aboard
        where pwdpinfos.regdate >= date('2022-04-01')
        AND assessmentreports.regn IS NOT NULL
        ");
        // dd($pspas);
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'First Name');
        $sheet->setCellValue('B1', 'Last Name');
        $sheet->setCellValue('C1', 'Father Name');
        $sheet->setCellValue('D1', 'Martial Status');
        $sheet->setCellValue('E1', 'Gender');
        $sheet->setCellValue('F1', 'PCRDP');
        $sheet->setCellValue('G1', 'CNIC');
        $sheet->setCellValue('H1', 'Register Date');
        $sheet->setCellValue('I1', 'Date of Birth');
        $sheet->setCellValue('J1', 'Qualification');
        $sheet->setCellValue('K1', 'Type of Disability');
        $sheet->setCellValue('L1', 'Cause of Disability');
        $sheet->setCellValue('M1', 'Nature of Disablity');
        $sheet->setCellValue('N1', 'Fit to Work');
        $sheet->setCellValue('O1', 'Job');
        $sheet->setCellValue('P1', 'Training');
        $sheet->setCellValue('Q1', 'Prosthesis');
        $sheet->setCellValue('R1', 'Protective Equipment');
        $sheet->setCellValue('S1', 'Medical Treatment');
        $sheet->setCellValue('T1', 'Permanent Address');
        $sheet->setCellValue('U1', 'Present Address');
        $sheet->setCellValue('V1', 'District');
        $sheet->setCellValue('W1', 'Board');
        $sheet->setCellValue('X1', 'Service');
        $sheet->setCellValue('Y1', 'Issue Date');
        $sheet->setCellValue('Z1', 'Valid Date');
        $rows = 2;
        foreach($pspas as $pspa){
            $sheet->setCellValue('A'. $rows, $pspa->fa);
            $sheet->setCellValue('B'. $rows, $pspa->la);
            $sheet->setCellValue('C'. $rows, $pspa->father_spouse_name);
            $sheet->setCellValue('D'. $rows, $pspa->maritalstatus);
            $sheet->setCellValue('E'. $rows, $pspa->gen);
            $sheet->setCellValue('F'. $rows, $pspa->regnum);
            $sheet->setCellValue('G'. $rows, $pspa->cnic);
            $sheet->setCellValue('H'. $rows, $pspa->reg);
            $sheet->setCellValue('I'. $rows, $pspa->birth);
            $sheet->setCellValue('J'. $rows, $pspa->qualification);
            $sheet->setCellValue('K'. $rows, $pspa->ty);
            $sheet->setCellValue('L'. $rows, $pspa->ca);
            $sheet->setCellValue('M'. $rows, $pspa->na);
            $sheet->setCellValue('N'. $rows, $pspa->fittowork);
            $sheet->setCellValue('O'. $rows, $pspa->fitjob);
            $sheet->setCellValue('P'. $rows, $pspa->dtraining);
            $sheet->setCellValue('Q'. $rows, $pspa->pro);
            $sheet->setCellValue('R'. $rows, $pspa->me);
            $sheet->setCellValue('S'. $rows, $pspa->mt);
            $sheet->setCellValue('T'. $rows, $pspa->paddress);
            $sheet->setCellValue('U'. $rows, $pspa->ppaddress);
            $sheet->setCellValue('V'. $rows, $pspa->dist);
            $sheet->setCellValue('W'. $rows, $pspa->brd);
            $sheet->setCellValue('X'. $rows, $pspa->service);
            $sheet->setCellValue('Y'. $rows, $pspa->todate);
            $sheet->setCellValue('Z'. $rows, $pspa->fromdate);
        $rows++;
        }
        $fileName = "report.xlsx";
        $writer = new Xlsx($spreadsheet);
        $writer->save("export/".$fileName);
        header("Content-Type: application/vnd.ms-excel");
        return redirect(url('/')."/export/".$fileName);
    }
    // end  excel
}
