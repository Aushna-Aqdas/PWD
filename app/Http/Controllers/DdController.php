<?php

namespace App\Http\Controllers;

use App\Models\Dd;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Bdistrict;
use App\Models\Mboard;
use App\Models\User;
use App\Models\Typeofd;
use App\Models\Natureofd;
use App\Models\Causeofd;
use App\Models\Nature;
use App\Models\Pwdpinfo;
use App\Models\Assessmentreport;
use App\Models\Appointment;
use App\Models\Type;
use App\Models\Cause;
use App\Models\Pwd;
use App\Models\Docform;
use App\Models\DDupdatefield;
use Illuminate\Support\Facades\DB;
use App\Services\BispPmtService;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataType;


class DdController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:dds-list|dds-create|dds-edit|dds-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:dds-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:dds-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:dds-delete', ['only' => ['destroy']]);
    }

    public function idlepwdlist(Request $request)
    {
        $user_district      = auth()->user()->district;
        $user_id            = auth()->user()->id;
        $overall = Bdistrict::select('bdistricts.name as District')
            ->leftJoin('users', 'users.district', '=', 'bdistricts.id')
            ->leftJoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
            ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
            ->where('bdistricts.id', $user_district)
            ->groupBy('bdistricts.name')
            ->selectRaw("
          COUNT(CASE
              WHEN users.softdel IS NOT NULL
              THEN users.id
          END) AS softdel,
          COUNT(CASE
              WHEN appointments.source LIKE CONCAT('%', 'reappoint', '%') AND users.softdel IS NULL
              THEN appointments.id
          END) AS reappoint,
          COUNT(CASE
              WHEN appointments.pwdpinfos_id NOT IN (SELECT pwdpinfos_id FROM assessmentreports)
                  AND appointments.ddate < NOW() AND users.softdel IS NULL
              THEN pwdpinfos.id
          END) AS expire_appointment,
          COUNT(CASE
              WHEN pwdpinfos.id NOT IN (SELECT pwdpinfos_id FROM appointments)
                  AND pwdpinfos.id NOT IN (SELECT pwdpinfos_id FROM docforms)
                  AND pwdpinfos.id NOT IN (SELECT pwdpinfos_id FROM assessmentreports)
                  AND pwdpinfos.created_at < DATE_SUB(CURDATE(), INTERVAL 3 MONTH)
                  AND users.softdel IS NULL
              THEN pwdpinfos.id
          END) AS appointment_not_schedule
      ")
            ->get();


        $registerserviceprovider = Bdistrict::select('bdistricts.name as District')
            ->leftJoin('users', 'users.district', '=', 'bdistricts.id')
            ->leftJoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
            ->leftJoin('appointments', 'appointments.pwdpinfos_id', '=', 'pwdpinfos.id')
            ->where('bdistricts.id', $user_district)
            ->whereNull('users.softdel')
            ->groupBy('bdistricts.name')
            ->selectRaw("
          COUNT(CASE
              WHEN appointments.pwdpinfos_id NOT IN (SELECT pwdpinfos_id FROM assessmentreports)
                  AND appointments.ddate < NOW()
              THEN pwdpinfos.id
          END) AS expire_appointment,
          COUNT(CASE
              WHEN pwdpinfos.id NOT IN (SELECT pwdpinfos_id FROM appointments)
                  AND pwdpinfos.id NOT IN (SELECT pwdpinfos_id FROM docforms)
                  AND pwdpinfos.id NOT IN (SELECT pwdpinfos_id FROM assessmentreports)
                  AND pwdpinfos.created_at < DATE_SUB(CURDATE(), INTERVAL 3 MONTH)
              THEN pwdpinfos.id
          END) AS appointment_not_schedule
      ")
            ->get();

        return view('DD.pwdidlecount', compact('overall', 'registerserviceprovider', 'user_district'));
    }

    public function daily_stats(Request $request)
    {
        if (auth()->user()->hasRole('Directorpcrdp')) {
            $appdata = DB::SELECT("SELECT * FROM app_summary");
            $labels = array_column($appdata, 'CombinedDates');
            $data = array_column($appdata, 'Loggedin');
            return view('DD.daily_stats', compact('appdata', 'labels', 'data'));
        } else {
            return redirect()->back();
        }
    }

    public function revert_back_to_mso(Request $request, $id)
    {
        $assessmentreport                       = Assessmentreport::where('pwdpinfos_id', $id)->firstorfail();
        $assessmentreport->swofficerverified    = 'backToMSO';
        $assessmentreport->backtomsoremarks     = $request->backtomsoremarks;
        $assessmentreport->update();
        return redirect('assessmentreport/ddstatindex')
            ->with('status', 'File is reverted back to MSO...!');
    }
    public function file_forward_to_dd(Request $request, $id)
    {
        $assessmentreport                       = Assessmentreport::where('pwdpinfos_id', $id)->firstorfail();
        $assessmentreport->swofficerverified    = 'Yes';
        $assessmentreport->update();
        return redirect('assessmentreport/backToMSO')
            ->with('status', 'File is Forwarded back to DD...!');
    }

    public function financialinput(Request $request)
    {
        $user = Auth::user()->district;

        $districtName = DB::connection('mysql5')->table('funddistricts')->select('dname', 'id')->get();


        return  view('DD.financialinput', compact('districtName'));
    }

    public function financialview(Request $request)
    {

        $ngo = DB::connection('mysql5')->table('funds')->sum('ngo');
        $outrightgrant = DB::connection('mysql5')->table('funds')->sum('minoutrightpwd');
        $education = DB::connection('mysql5')->table('funds')->sum('mineducation');
        $marriage = DB::connection('mysql5')->table('funds')->sum('minmarriage');
        $medical = DB::connection('mysql5')->table('funds')->sum('minmedical');
        $adminexpenses = DB::connection('mysql5')->table('funds')->sum('adminexpenses');
        $recoveryloan = DB::connection('mysql5')->table('funds')->sum('recoveryloan');
        $bankdonation = DB::connection('mysql5')->table('funds')->sum('bankdonation');
        $rozgar = DB::connection('mysql5')->table('funds')->sum('rozgar');
        $transgender = DB::connection('mysql5')->table('funds')->sum('transgender');


        $grandsum = $ngo + $outrightgrant + $education + $marriage + $medical + $adminexpenses + $recoveryloan + $bankdonation + $rozgar + $transgender;

        return view('DD.financialview', compact('ngo', 'outrightgrant', 'education', 'marriage', 'medical', 'adminexpenses', 'recoveryloan', 'bankdonation', 'rozgar', 'transgender', 'grandsum'));
    }

    public function recoveryupdate(Request $request)
    {

        $data = $request->validate([

            'id' => '',
            'district' => '',
            'year' => '',
            'month' => '',
            'recoveryloan' => 'nullable|numeric',
            'bankdonation' => 'nullable|numeric',
            'bankstatement' => '',
            'profitledger' => '',
            'monthlyexpense' => '',
            'adminexpenses' => '',
        ]);

        if (request()->bankstatement != '') {
            if ($request->hasFile('bankstatement')) {
                // dd('this is me');
                $fileName = $request->district . time() . rand(10, 100) . '_bankstatement' . '.pdf';
                $data['bankstatement'] = $fileName;
                $request->file('bankstatement')->move(public_path('/uploads/bankstatement/'), $fileName);
            }
        }

        if (request()->profitledger != '') {
            if ($request->hasFile('profitledger')) {
                $fileName = $request->district . time() . rand(10, 100) . '_profitledger' . '.pdf';
                $data['profitledger'] = $fileName;
                $request->file('profitledger')->move(public_path('/uploads/bankprofitledger/'), $fileName);
            }
        }

        if (request()->monthlyexpense != '') {
            if ($request->hasFile('monthlyexpense')) {
                $fileName = $request->district . time() . rand(10, 100) . '_monthlyexpense' . '.pdf';
                $data['monthlyexpense'] = $fileName;
                $request->file('monthlyexpense')->move(public_path('/uploads/monthlyexpenses/'), $fileName);
            }
        }


        $data2 = $request->validate([

            'minrecoveryloan' => '',
            'minbankdonation' => '',
        ]);


        $id = $request->district;
        $year = $request->year;

        $fetch  = DB::connection('mysql5')->table('newfunds')->select('recoveryloan', 'bankdonation')->where('district', $id)->where('year', $year)->first();
        $fund = DB::connection('mysql5')
        ->table('funds')
        ->select(['minrecoveryloan', 'minbankdonation','minadminexpenses']) // Use an array for clarity
        ->where('district', $id)
        ->first();

        DB::connection('mysql5')->table('expensesrecords')->insert([
            'district' => $id,
            'recoveryamount' => $request->recoveryloan,
            'bankdonationamount' => $request->bankdonation,
            'adminexpensesamount' => $request->adminexpenses,
            'minrecoveryloan'=>$fund->minrecoveryloan,
            'minbankdonation'=>$fund->minbankdonation,
            'minadminexpenses'=>$fund->minadminexpenses,
            'year'=>$request->year,
            'month'=>$request->month,
            'created_at' => now(), // Add the current timestamp for created_at
            'updated_at' => now(),
        ]);

            $rl = $request->recoveryloan + $fund->minrecoveryloan;

            $bd = $request->bankdonation + $fund->minbankdonation;
            $ad=$fund->minadminexpenses - $request->adminexpenses;

            $payment = DB::connection('mysql5')->table('funds')
                ->updateOrInsert(
                    ['district' => $id],
                    [
                        'minrecoveryloan' => $rl,
                        'minbankdonation' => $bd,
                        'minadminexpenses' => $ad,
                        'prebaladminexpenses'=>$fund->minadminexpenses,
                        'prebalbankdonation'=>$fund->minbankdonation,
                        'prebalrecoveryloan'=>$fund->minrecoveryloan,
                    ]
                );


        DB::connection('mysql5')->table('newfunds')->Insert($data);


        return redirect()->route('financialview');
    }


    public function index()
    {

        $user = Auth::user()->district;

        $pwd = DB::select("Select * from pwds where district= $user and status is null");


        return view('dds.index', compact('pwd', 'user'));
    }

    //blade not found
    public function index1($id)
    {

        $pwd = Pwd::all()->where('id', $id);
        return view('dds.detail', compact('pwd'));
    }


    public function ddoldexcel()
    {
        set_time_limit(600);
        $user = Auth::user()->district;

        try {
            $pwd =  DB::table('pwdpinfos')
                ->leftjoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
                ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
                ->leftjoin('users', 'pwdpinfos.user_id', '=', 'users.id')
                ->where('users.district', '=', $user)
                ->where('pwdpinfos.regdate', '<', '2021-10-01')
                ->get();
        } catch (\Exception $e) {
            dd($e->getMessage());
        }

        $boards = Mboard::select('id', 'name')->get();
        $types = Type::select('id', 'name')->get();
        $natures = Nature::select('id', 'name')->get();
        $causes = Cause::select('id', 'name')->get();



        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'CNIC Number');
        $sheet->setCellValue('B1', 'Name');
        $sheet->setCellValue('C1', 'Board Name');
        $sheet->setCellValue('D1', 'PCRDP Number');
        $sheet->setCellValue('E1', 'Type of Disability');
        $sheet->setCellValue('F1', 'Cause of Disability');
        $sheet->setCellValue('G1', 'Nature of Disability');

        $row_no = 2;

        foreach ($pwd as $pwdpinfo) {
            $sheet->setCellValueExplicit('A' . $row_no, $pwdpinfo->cnic, DataType::TYPE_STRING);
            $sheet->setCellValue('B' . $row_no, $pwdpinfo->firstname . ' ' . $pwdpinfo->lastname);
            foreach ($boards as $board) {
                if ($pwdpinfo->board == $board->id)
                    $sheet->setCellValue('C' . $row_no, $board->name);
            }
            $sheet->setCellValue('D' . $row_no, $pwdpinfo->regnum);
            foreach ($types as $type) {
                if ($pwdpinfo->typeofd == $type->id)
                    $sheet->setCellValue('E' . $row_no, $type->name);
            }
            foreach ($causes as $cause) {
                if ($pwdpinfo->causeofd == $cause->id)
                    $sheet->setCellValue('F' . $row_no, $cause->name);
            }
            foreach ($natures as $nature) {
                if ($pwdpinfo->natureofd == $nature->id)
                    $sheet->setCellValue('G' . $row_no, $nature->name);
            }
            $row_no++;
        }

        $fileName = "report.xlsx";
        $writer = new Xlsx($spreadsheet);
        $writer->save("export/" . $fileName);
        header("Content-Type: application/vnd.ms-excel");
        return redirect(url('/') . "/export/" . $fileName);
    }
    public function ddoldlexcel()
    {
        set_time_limit(600);
        $user = Auth::user()->district;

        try {
            $pwd = $pwdpinfos =  DB::table('pwdpinfos')
                ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
                ->leftjoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
                ->where('assessmentreports.adistrict', '=', $user)
                ->where('pwdpinfos.regdate', '<', '2021-10-01')
                ->wherenotNull('assessmentreports.regn')
                ->get();
        } catch (\Exception $e) {
            dd($e->getMessage());
        }

        $boards = Mboard::select('id', 'name')->get();
        $types = Type::select('id', 'name')->get();
        $natures = Nature::select('id', 'name')->get();
        $causes = Cause::select('id', 'name')->get();


        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'Registration Number');
        $sheet->setCellValue('B1', 'Fit To Work');
        $sheet->setCellValue('C1', 'CNIC Number');
        $sheet->setCellValue('D1', 'Name');
        $sheet->setCellValue('E1', 'Board Name');
        $sheet->setCellValue('F1', 'Status');
        $sheet->setCellValue('G1', 'Type of Disability');
        $sheet->setCellValue('H1', 'Cause of Disability');
        $sheet->setCellValue('I1', 'Nature of Disability');

        $row_no = 2;

        foreach ($pwd as $pwdpinfo) {

            $sheet->setCellValue('A' . $row_no, $pwdpinfo->regnum);
            $sheet->setCellValue('B' . $row_no, $pwdpinfo->fittowork);
            $sheet->setCellValueExplicit('C' . $row_no, $pwdpinfo->cnic, DataType::TYPE_STRING);
            $sheet->setCellValue('D' . $row_no, $pwdpinfo->firstname . ' ' . $pwdpinfo->lastname);

            foreach ($boards as $board) {
                if ($pwdpinfo->aboard == $board->id)
                    $sheet->setCellValue('E' . $row_no, $board->name);
            }
            $sheet->setCellValue('F' . $row_no, $pwdpinfo->regdep);
            foreach ($types as $type) {
                if ($pwdpinfo->typeofd == $type->id)
                    $sheet->setCellValue('G' . $row_no, $type->name);
            }
            foreach ($causes as $cause) {
                if ($pwdpinfo->causeofd == $cause->id)
                    $sheet->setCellValue('H' . $row_no, $cause->name);
            }
            foreach ($natures as $nature) {
                if ($pwdpinfo->natureofd == $nature->id)
                    $sheet->setCellValue('I' . $row_no, $nature->name);
            }
            $row_no++;
        }

        $fileName = "report.xlsx";
        $writer = new Xlsx($spreadsheet);
        $writer->save("export/" . $fileName);
        header("Content-Type: application/vnd.ms-excel");
        return redirect(url('/') . "/export/" . $fileName);
    }



    public function index2()
    {
        $user = Auth::user()->district;

        $pwd = DB::select("Select * from pwds where district= $user and status='verified'");
        return view('dds.verified', compact('pwd'));
    }
    public function index3()
    {
        $user = Auth::user()->district;

        $pwd = DB::select("Select * from pwds where district= $user and status='rejected'");

        return view('dds.rejected', compact('pwd'));
    }
    //blade not found
    public function index4($id)
    {

        $pwd = Pwd::all()->where('id', $id);
        return view('dds.verifydetail', compact('pwd'));
    }
    public function index5($id)
    {

        $pwd = Pwd::all()->where('id', $id);
        return view('dds.rejecteddetail', compact('pwd'));
    }


    public function ddoldl(Request $request)
    {
        $user = Auth::user()->district;
        $pwd = $pwdpinfos =  DB::table('pwdpinfos')

            ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftjoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')



            ->where('assessmentreports.adistrict', '=', $user)

            ->where('pwdpinfos.regdate', '<', '2021-10-01')

            ->wherenotNull('assessmentreports.regn')



            ->paginate(10)->appends(request()->query());

        $boards = Mboard::select('id', 'name')->get();
        $types = Type::select('id', 'name')->get();
        $natures = Nature::select('id', 'name')->get();
        $causes = Cause::select('id', 'name')->get();


        return view('DD.boardreportindex', compact('user', 'pwd',  'boards', 'types', 'natures', 'causes'))->with('i', ($request->input('page', 1) - 1) * 10);
    }
    public function sddoldl(Request $request)
    {
        //
        $user = Auth::user()->district;
        $search = $request->input('q');
        $pwd = $pwdpinfos =  DB::table('pwdpinfos')

            ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftjoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')



            ->where('assessmentreports.adistrict', '=', $user)

            ->where('pwdpinfos.regdate', '<', '2021-10-01')

            ->wherenotNull('assessmentreports.regn')

            ->where(
                function ($query) use ($search) {
                    return $query
                        ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
                        ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
                        ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
                        ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
                }
            )

            ->paginate(10)->appends(request()->query());

        $boards = Mboard::select('id', 'name')->get();

        $types = Type::select('id', 'name')->get();
        $natures = Nature::select('id', 'name')->get();
        $causes = Cause::select('id', 'name')->get();



        return view('DD.boardreportindex', compact('user', 'pwd', 'boards', 'types', 'natures', 'causes'))->with('i', ($request->input('page', 1) - 1) * 10);
    }
    public function bddoldl(Request $request)
    {
        //
        $user = Auth::user()->district;
        $b = $request->b;
        $pwd = $pwdpinfos =  DB::table('pwdpinfos')

            ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftjoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')



            ->where('assessmentreports.aboard', '=', $b)

            ->where('pwdpinfos.regdate', '<', '2021-10-01')

            ->wherenotNull('assessmentreports.regn')



            ->paginate(10)->appends(request()->query());
        $boards = Mboard::select('id', 'name')->get();

        $types = Type::select('id', 'name')->get();
        $natures = Nature::select('id', 'name')->get();
        $causes = Cause::select('id', 'name')->get();



        return view('DD.boardreportindex', compact('user', 'pwd', 'boards', 'types', 'natures', 'causes'))->with('i', ($request->input('page', 1) - 1) * 10);
    }
    public function ddold(Request $request)
    {
        //
        $user = Auth::user()->district;
        $pwd =  DB::table('pwdpinfos')


            ->leftjoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftjoin('users', 'pwdpinfos.user_id', '=', 'users.id')
            ->where('users.district', '=', $user)



            ->where('pwdpinfos.regdate', '<', '2021-10-01')





            ->paginate(10)->appends(request()->query());

        $boards = Mboard::select('id', 'name')->get();

        $types = Type::select('id', 'name')->get();
        $natures = Nature::select('id', 'name')->get();
        $causes = Cause::select('id', 'name')->get();



        return view('DD.boardreportindexo', compact('user', 'pwd', 'boards', 'types', 'natures', 'causes'))->with('i', ($request->input('page', 1) - 1) * 10);
    }
    public function sddold(Request $request)
    {
        //
        $user = Auth::user()->district;
        $search = $request->input('q');
        $pwd = DB::table('pwdpinfos')

            ->leftjoin('users', 'pwdpinfos.user_id', '=', 'users.id')
            ->leftjoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')


            ->where('users.district', '=', $user)

            ->where('pwdpinfos.regdate', '<', '2021-10-01')



            ->where(
                function ($query) use ($search) {
                    return $query
                        ->where('pwdpinfos.firstname', 'LIKE', "%{$search}%")
                        ->orwhere('pwdpinfos.cnic', 'LIKE', "%{$search}%")
                        ->orwhere('assessmentreports.regnum', 'LIKE', "%{$search}%")
                        ->orwhere('pwdpinfos.lastname', 'LIKE', "%{$search}%");
                }
            )

            ->paginate(10)->appends(request()->query());
        $boards = Mboard::select('id', 'name')->get();

        $types = Type::select('id', 'name')->get();
        $natures = Nature::select('id', 'name')->get();
        $causes = Cause::select('id', 'name')->get();



        return view('DD.boardreportindexo', compact('user', 'pwd', 'boards', 'types', 'natures', 'causes'))->with('i', ($request->input('page', 1) - 1) * 10);
    }
    public function bddold(Request $request)
    {
        //
        $user = Auth::user()->district;
        $b = $request->b;
        $pwd = DB::table('pwdpinfos')

            ->leftjoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
            ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftjoin('users', 'pwdpinfos.user_id', '=', 'users.id')


            ->where('users.board', '=', $b)

            ->where('pwdpinfos.regdate', '<', '2021-10-01')





            ->paginate(10)->appends(request()->query());
        $boards = Mboard::select('id', 'name')->get();

        $types = Type::select('id', 'name')->get();
        $natures = Nature::select('id', 'name')->get();
        $causes = Cause::select('id', 'name')->get();



        return view('DD.boardreportindexo', compact('user', 'pwd', 'boards', 'types', 'natures', 'causes'))->with('i', ($request->input('page', 1) - 1) * 10);
    }


    public function showpending()
    {
        //
        $district = Auth::user()->district;
        dd($district);
        $pwdpinfos =  DB::table('users')

            ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')

            ->leftjoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')

            ->leftjoin('vendors', 'pwdpinfos.id', '=', 'vendors.pwdinfo_id')

            ->leftjoin('qas', 'pwdpinfos.id', '=', 'qas.pwdinfo_id')

            ->select('qas.all_doc_s as qad', 'qas.DC as qdc', 'qas.AR as qar', 'qas.Scan as qs', 'qas.Index as qi', 'qas.Pic as qp', 'qas.CNIC_front as qcf', 'qas.CNIC_back as qcb', 'qas.Bform as qbfo', 'qas.Bcertificate as qbcerti', 'vendors.all_doc_s', 'vendors.DC', 'vendors.AR', 'vendors.Scan', 'vendors.Index', 'vendors.Pic', 'vendors.remarks as re', 'vendors.CNIC_front', 'vendors.CNIC_back', 'vendors.Bform', 'vendors.Bcertificate', 'users.board', 'users.district', 'users.id', 'pwdpinfos.id', 'pwdpinfos.user_id', 'pwdpinfos.regdate', 'pwdpinfos.image', 'pwdpinfos.firstname', 'pwdpinfos.lastname', 'pwdpinfos.cnic', 'docforms.pwdpinfos_id', 'docforms.reportfile', 'docforms.reportfile2')


            ->where([
                ['users.district', '=', $district],
                ['pwdpinfos.regdate', '<', '2021-10-01'],

                ['qas.pendingatdept', '=', 'Yes'],




            ])
            ->orwhere([
                ['users.district', '=', $district],
                ['pwdpinfos.regdate', '<', '2021-10-01'],
                ['vendors.pendingatdept', '=', 'Yes'],

            ])
            ->paginate(10)->appends(request()->query());
    }


    // ==========================================
    // DD DASHBOARD 1 - STATS COMMENTED OUT
    // ==========================================
    public function dddashboard1(Request $request, Bdistrict $districts, Mboard $boards, Pwdpinfo $pwdpinfo, Assessmentreport $assessmentreports)
    {
        $user_district = auth()->user()->district;

        // -- Stats queries commented out for local working only --
        /*
        $RegisteredApp = DB::table('users')->where('appdata', '1')->where('district', $user_district)->count();
        $pwdpinfosApp = DB::table('pwdpinfos')->where('appdata', '1')->where('district', $user_district)->count();
        $appointmentsApp = DB::table('appointments')->where('appdata', '1')->where('adistrict', $user_district)->count();
        $reassessmentsApp = DB::table('reassessments')->where('appdata', '1')->count();
        $updateInfoApp = DB::table('updateddetails')->where('appdata', '1')->count();
        $formdrtcsApp = DB::table('formdrtcs')->where('appdata', '1')->where('district', $user_district)->count();
        $nashemansApp = DB::table('nashemans')->where('appdata', '1')->where('district_id', $user_district)->count();
        // data for information of old record
        $old1        = DB::select("SELECT COUNT( DISTINCT certificate_no) as olddata FROM olddatas where '$user_district' = district");
        $old2        = DB::select("SELECT COUNT( DISTINCT certificate_no) as oldstdata FROM oldestdatas where '$user_district' = district");
        $old3        = DB::select("SELECT COUNT( DISTINCT pwdpinfos_id) as oldstdata FROM docforms WHERE reportfile2 is not null");
        $finalold    = ($old1[0]->olddata) + ($old2[0]->oldstdata) + ($old3[0]->oldstdata);
        $qa          = DB::select("SELECT COUNT( DISTINCT pwdinfo_id) as qa FROM qas left join users on users.id = qas.user_id where $user_district = users.district");
        $qas         = $qa[0]->qa;
        $oldvendordata = DB::select("select count(pwdpinfos.id) as t from pwdpinfos
                                    left join users on users.id = pwdpinfos.user_id
                                    inner join mboards on mboards.id = users.board
                                    where pwdpinfos.regdate < '2021-10-01'
                                    and $user_district = users.district")[0]->t;
        $data          = [];
        $queryResult   =   DB::select("SELECT
                        count(DISTINCT( case when assessmentreports.regn IS NOT NULL and
                        docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as total_pwd_users,
                        count(DISTINCT( case when assessmentreports.fittowork= 'Yes' and assessmentreports.regn is not null
                        and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as total_yes,
                        count(DISTINCT( case when assessmentreports.fittowork= 'No' and assessmentreports.regn is not null
                        and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as total_no,
                        count(DISTINCT( case when assessmentreports.fittowork IS NULL and assessmentreports.regn is not null
                        and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as total_null,
                        count(DISTINCT( case when assessmentreports.regn is not null and pwdpinfos.gender = 'Male'
                        and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as total_male,
                        count(DISTINCT( case when assessmentreports.regn is not null and pwdpinfos.gender = 'Female'
                        and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as total_female,
                        count(DISTINCT( case when assessmentreports.regn is not null and pwdpinfos.gender = 'transgender'
                        and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as total_transgender,
                        count(DISTINCT( case when assessmentreports.regn is not null  AND docforms.typeofd = 9
                        and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as total_visual_impaired,
                        count(DISTINCT( case when assessmentreports.regn is not null  AND docforms.typeofd = 1
                        and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as hearing_new,
                        count(DISTINCT( case when assessmentreports.regn is not null  AND docforms.typeofd = 2
                        and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as hearing_new_2,

                        count(DISTINCT( case when assessmentreports.regn is not null AND docforms.typeofd = 6
                        and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as physical_new,
                        count(DISTINCT( case when assessmentreports.regn is not null AND docforms.typeofd = 7
                        and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as physical_new_1,
                        count(DISTINCT( case when assessmentreports.regn is not null AND docforms.typeofd = 8
                        and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as physical_new_2,

                        count(DISTINCT( case when assessmentreports.regn is not null AND docforms.typeofd = 4
                        and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as total_intellectual,
                        count(DISTINCT( case when assessmentreports.regn is not null AND docforms.typeofd = 3
                        and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as total_hemophilia,
                        count(DISTINCT( case when assessmentreports.regn is not null AND docforms.typeofd not in (1,2,3,4,6,7,9)
                        and docforms.pwdpinfos_id in (select pwdpinfos_id from assessmentreports) then assessmentreports.pwdpinfos_id end))  as total_types_other,

                        count(DISTINCT( case when assessmentreports.regn IS NOT NULL  AND pwdpinfos.regdate <= '2021-10-01' then assessmentreports.pwdpinfos_id end))  as oldfile,
                        count(DISTINCT( case when assessmentreports.regn is not null and pwdpinfos.regdate > '2021-10-01' then assessmentreports.pwdpinfos_id end))  as certinew
                        FROM users
                        INNER JOIN pwdpinfos on pwdpinfos.user_id = users.id
                        INNER JOIN assessmentreports on pwdpinfos.id = assessmentreports.pwdpinfos_id
                        INNER JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
                        INNER JOIN bdistricts on bdistricts.id = assessmentreports.adistrict
                        Inner JOIN mboards on mboards.id = assessmentreports.aboard
                        WHERE '$user_district' = bdistricts.id");
        $data = (array) reset($queryResult);
        $gender                       = DB::select('SELECT * FROM `total_gender`');
        $male_female                  = DB::select('SELECT total_gender FROM `total_male_female`');
        $data['total_genders']        = $gender[0]->total_gender;
        $data['docforms'] = Type::select('name')->get();
        $data['total_hearing']        = $data['hearing_new'] + $data['hearing_new_2'];
        $data['total_physical']       = $data['physical_new'] + $data['physical_new_1'];
        $queryResult1   =   DB::select("SELECT
        count(case when assessmentreports.regn is not null AND docforms.created_at > 2022-02-25  AND docforms.typeofd = 6 then typeofd end)  as neurological_new,
        count(case when assessmentreports.regn is not null AND docforms.created_at > 2022-02-25  AND docforms.typeofd = 12 then typeofd end)  as neurological_old,
        count(case when assessmentreports.regn is not null AND docforms.created_at > 2022-02-25  AND docforms.typeofd = 13 then typeofd end)  as neurological_old_1,
        count(case when assessmentreports.regn is not null AND docforms.created_at > 2022-02-25  AND docforms.typeofd = 7 then typeofd end)  as neurological_old_2,
        count(case when assessmentreports.regn is not null AND docforms.created_at > 2022-02-25  AND docforms.typeofd = 9 then typeofd end)  as neurological_old_3
        FROM `docforms`
        LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
        WHERE '$user_district' = assessmentreports.adistrict");
        $dataneurological = (array) reset($queryResult1);
        $data['total_neurological']   = $dataneurological['neurological_new'] +  $dataneurological['neurological_old'] +  $dataneurological['neurological_old_1'] +  $dataneurological['neurological_old_2'] +  $dataneurological['neurological_old_3'];
        $data['total_others_skin']          = DB::select('SELECT COUNT(typeofd) As total_visual
        FROM `docforms`
        LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
        WHERE ' . $user_district . ' = assessmentreports.adistrict AND assessmentreports.regn !="" AND docforms.created_at > 2022-02-25 AND docforms.typeofd = 8');
        $data['total_others_hemophilia']    = DB::select('SELECT COUNT(typeofd) As total_visual
        FROM `docforms`
        LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
        LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
        WHERE ' . $user_district . ' = assessmentreports.adistrict and assessmentreports.regn !="" AND  docforms.typeofd = 3');
        $data['total_other_medical']        = DB::select('SELECT COUNT(typeofd) As total_visual
        FROM `docforms` LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id LEFT JOIN typeofds ON typeofds.id = docforms.typeofd
        WHERE ' . $user_district . ' = assessmentreports.adistrict and assessmentreports.regn !="" AND docforms.created_at > 2022-02-25 AND docforms.typeofd = 5');
        $data['total_others'] =  $data['total_others_skin'][0]->total_visual + $data['total_others_hemophilia'][0]->total_visual  + $data['total_other_medical'][0]->total_visual;
        */

        // Placeholder empty values so view doesn't break
        $RegisteredApp = 0;
        $pwdpinfosApp = 0;
        $appointmentsApp = 0;
        $reassessmentsApp = 0;
        $updateInfoApp = 0;
        $formdrtcsApp = 0;
        $nashemansApp = 0;
        $finalold = 0;
        $qas = 0;
        $oldvendordata = 0;
        $data = [];

        return view('DD.dddashboard1', compact('finalold', 'qas', 'oldvendordata', 'RegisteredApp', 'pwdpinfosApp', 'appointmentsApp', 'reassessmentsApp', 'updateInfoApp', 'formdrtcsApp', 'nashemansApp'), $data);
    }

    // ==========================================
    // DD INDEX 1 - STATS COMMENTED OUT
    // ==========================================
    public function ddindex1()
    {
        ini_set('max_execution_time', 1000);
        $user_district = auth()->user()->district;
        $data = [];

        // -- Stats queries commented out for local working only --
        /*
        $data['pwdsignin'] = DB::select("SELECT
        COUNT(DISTINCT CASE
                WHEN
                  DATE(users.created_at) >=  '2024-05-02'
                THEN users.id
              END) AS signup_pwd
            FROM users
            WHERE users.district = $user_district");
        $data['pwdcertified'] = DB::select("SELECT
            COUNT(DISTINCT CASE
            WHEN DATE(users.created_at) >=  '2024-05-02'
                AND  assessmentreports.regn IS NOT NULL
                AND docforms.pwdpinfos_id IN (SELECT pwdpinfos_id FROM assessmentreports)
                THEN assessmentreports.id
            END) AS certified_pwd
            FROM docforms
            LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
            LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id
            LEFT JOIN users ON pwdpinfos.user_id = users.id
            WHERE users.district = $user_district
            ");

        $data['pwd'] = DB::select("SELECT
                COUNT(DISTINCT CASE
                WHEN
                (appphone is not null OR appimage IS NOT NULL OR apptaddress IS NOT NULL)
                AND DATE(users.created_at) >= '2024-05-02'
                THEN updateddetails.id
                END) AS update_pwd1,
                COUNT(CASE
                WHEN
                DATE(updateddetails.created_at) >=  '2024-05-02'
                THEN updateddetails.id
                END) AS update_pwd2,
                COUNT(CASE
                WHEN approval = '1'
                AND DATE(updateddetails.created_at) >=  '2024-05-02'
                THEN updateddetails.id
                END) AS ddapproved_pwd,
                COUNT(CASE
                WHEN approval = '0'
                AND DATE(updateddetails.created_at) >=  '2024-05-02'
                THEN updateddetails.id
                END) AS ddrejected_pwd,
                COUNT(CASE
                WHEN approval IS NULL
                AND DATE(updateddetails.created_at) >=  '2024-05-02'
                THEN updateddetails.id
                END) AS ddpending_pwd,
                COUNT(CASE
                WHEN
                DATE(updateddetails.created_at) >=  '2024-05-02'
                THEN updateddetails.id
                END) AS ddtotal_pwd
                FROM updateddetails
                LEFT JOIN pwdpinfos ON pwdpinfos.id = updateddetails.pwdpinfo_id
                LEFT JOIN users ON pwdpinfos.user_id = users.id
                WHERE users.district = $user_district;
                ");
        */

        $data['pwdsignin']    = [(object)['signup_pwd' => 0]];
        $data['pwdcertified'] = [(object)['certified_pwd' => 0]];
        $data['pwd']          = [(object)['update_pwd1' => 0, 'update_pwd2' => 0, 'ddapproved_pwd' => 0, 'ddrejected_pwd' => 0, 'ddpending_pwd' => 0, 'ddtotal_pwd' => 0]];

        return view('DD.dddashboard', $data);
    }

    // ==========================================
    // DD INDEX 2 - STATS COMMENTED OUT
    // ==========================================
    public function ddindex2()
    {
        $user_district = auth()->user()->district;
        $data = [];

        // -- Stats queries commented out for local working only --
        /*
        $data['pwdsignin'] = DB::select("SELECT
        COUNT(DISTINCT CASE
                WHEN
                  DATE(users.created_at) >=  '2024-05-02'
                THEN users.id
              END) AS signup_pwd
            FROM users
            WHERE users.district = $user_district");
        $data['pwdcertified'] = DB::select("SELECT
            COUNT(DISTINCT CASE
            WHEN DATE(users.created_at) >=  '2024-05-02'
                AND  assessmentreports.regn IS NOT NULL
                AND docforms.pwdpinfos_id IN (SELECT pwdpinfos_id FROM assessmentreports)
                THEN assessmentreports.id
            END) AS certified_pwd
            FROM docforms
            LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = docforms.pwdpinfos_id
            LEFT JOIN pwdpinfos ON pwdpinfos.id = docforms.pwdpinfos_id
            LEFT JOIN users ON pwdpinfos.user_id = users.id
            WHERE users.district = $user_district
            ");

        $data['pwd'] = DB::select("SELECT
                COUNT(DISTINCT CASE
                WHEN
                (appphone is not null OR appimage IS NOT NULL OR apptaddress IS NOT NULL)
                AND DATE(users.created_at) >= '2024-05-02'
                THEN updateddetails.id
                END) AS update_pwd1,
                COUNT(CASE
                WHEN
                DATE(updateddetails.created_at) >=  '2024-05-02'
                THEN updateddetails.id
                END) AS update_pwd2,
                COUNT(CASE
                WHEN approval = '1'
                AND DATE(updateddetails.created_at) >=  '2024-05-02'
                THEN updateddetails.id
                END) AS ddapproved_pwd,
                COUNT(CASE
                WHEN approval = '0'
                AND DATE(updateddetails.created_at) >=  '2024-05-02'
                THEN updateddetails.id
                END) AS ddrejected_pwd,
                COUNT(CASE
                WHEN approval IS NULL
                AND DATE(updateddetails.created_at) >=  '2024-05-02'
                THEN updateddetails.id
                END) AS ddpending_pwd,
                COUNT(CASE
                WHEN
                DATE(updateddetails.created_at) >=  '2024-05-02'
                THEN updateddetails.id
                END) AS ddtotal_pwd
                FROM updateddetails
                LEFT JOIN pwdpinfos ON pwdpinfos.id = updateddetails.pwdpinfo_id
                LEFT JOIN users ON pwdpinfos.user_id = users.id
                WHERE users.district = $user_district;
                ");
        */

        return view('DD.dddashboard2', $data);
    }

    public function update(Request $request, $id)
    {
        //
        $input = request()->validate([
            'user_id' => '',
            'd_id' => '',
            'fullname' => '',
            'fname' => '',
            'email' => '',
            'contact' => '',
            'raddress' => '',
            'paddress' => '',
            'postalcode' => '',
            'district' => '',
            'cnic' => '',
            'dtype' => '',
            'havenum' => '',
            'mention' => '',
            'product' => '',
            'status' => '',
            'comments' => '',


        ]);


        $pwd = Pwd::find($id);
        $pwd->update($input);
        return view('dddashboard');
    }


    public function AppPwds(Request $request)
    {
        $query = $request->input('q');
        $user_district = auth()->user()->district;
        if (!empty($query)) {

            $appdata = DB::select("SELECT
            `bdistricts`.`name` AS `dname`,
            `mboards`.`name` AS `bname`,
            `mboards`.`id` AS `bid`,
            `bdistricts`.`id` AS `did`,
            COUNT(DISTINCT (CASE
                    WHEN
                        ((`users`.`loggedinfrom` = 1)
                            OR (`users`.`appdata` >= '1')
                            OR (`pwdpinfos`.`appdata` >= '1')
                            OR (`appointments`.`appdata` >= '1')
                            OR (`updateddetails`.`appdata` >= '1')
                            OR (`reassessments`.`appdata` >= '1')
                            OR (`formdrtcs`.`appdata` >= '1')
                            OR (`nashemans`.`appdata` >= '1'))
                        AND ((`users`.`lastlogin_at` LIKE '$query%')
                            OR (`users`.`created_at` LIKE '$query%')
                            OR (`pwdpinfos`.`created_at` LIKE '$query%')
                            OR (`appointments`.`created_at` LIKE '$query%')
                            OR (`updateddetails`.`created_at` LIKE '$query%')
                            OR (`reassessments`.`created_at` LIKE '$query%')
                            OR (`formdrtcs`.`created_at` LIKE '$query%')
                            OR (`nashemans`.`created_at` LIKE '$query%')
                            )
                    THEN
                        `users`.`id`
                END)) AS `Loggedin`,
            COUNT(DISTINCT (CASE
                    WHEN (`users`.`appdata` >= '1')  AND (`users`.`created_at` LIKE '$query%') THEN `users`.`id`
                END)) AS `Registered`,
            COUNT(DISTINCT (CASE
                    WHEN (`pwdpinfos`.`appdata` >= '1') AND (`pwdpinfos`.`created_at` LIKE '$query%') THEN `pwdpinfos`.`id`
                END)) AS `Pwdpinfos`,
            COUNT(DISTINCT (CASE
                    WHEN (`appointments`.`appdata` >= '1') AND (`appointments`.`created_at` LIKE '$query%') THEN `appointments`.`id`
                END)) AS `Appointments`,
            COUNT(DISTINCT (CASE
                    WHEN (`updateddetails`.`appdata` >= '1') AND (`updateddetails`.`created_at` LIKE '$query%') THEN `updateddetails`.`id`
                END)) AS `UpdateInfos`,
            COUNT(DISTINCT (CASE
                    WHEN (`reassessments`.`appdata` >= '1') AND  (`reassessments`.`created_at` LIKE '$query%') THEN `reassessments`.`id`
                END)) AS `Reassessments`,
            COUNT(DISTINCT (CASE
                    WHEN (`formdrtcs`.`appdata` >= '1') AND (`formdrtcs`.`created_at` LIKE '$query%') THEN `formdrtcs`.`id`
                END)) AS `DRTCrequests`,
            COUNT(DISTINCT (CASE
                    WHEN (`nashemans`.`appdata` >= '1') AND (`nashemans`.`created_at` LIKE '$query%') THEN `nashemans`.`id`
                END)) AS `NashemanRequests`
        FROM
            ((((((((`bdistricts`
            LEFT JOIN `mboards` ON ((`mboards`.`bdistrict_id` = `bdistricts`.`id`)))
            LEFT JOIN `users` ON ((`mboards`.`id` = `users`.`board`)))
            LEFT JOIN `pwdpinfos` ON ((`users`.`id` = `pwdpinfos`.`user_id`)))
            LEFT JOIN `appointments` ON ((`appointments`.`pwdpinfos_id` = `pwdpinfos`.`id`)))
            LEFT JOIN `reassessments` ON ((`reassessments`.`pwdpinfos_id` = `pwdpinfos`.`id`)))
            LEFT JOIN `updateddetails` ON ((`updateddetails`.`pwdpinfo_id` = `pwdpinfos`.`id`)))
            LEFT JOIN `formdrtcs` ON ((`formdrtcs`.`pwdpinfos_id` = `pwdpinfos`.`id`)))
            LEFT JOIN `nashemans` ON ((`nashemans`.`pwdpinfo_id` = `pwdpinfos`.`id`)))
        where `mboards`.`id` IS NOT NULL
        GROUP BY `bdistricts`.`name` , `mboards`.`name` , `mboards`.`id` , `bdistricts`.`id`
        ORDER BY `mboards`.`id`");
        } else {
            if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
                $appdata = DB::SELECT("select * from pwd_app where did = $user_district and bid IS NOT NULL");
            } else if (auth()->user()->hasRole('Directorpcrdp')) {
                $appdata = DB::SELECT("select * from pwd_app where bid IS NOT NULL");
            }
        }
        return view('Director.appData', compact('appdata'));
    }

    public function Appusers(Request $request)
    {
        if (auth()->user()->hasRole('Directorpcrdp')) {
            $appdata = DB::SELECT("SELECT * FROM app_summary");
            // dd($appdata);
            $labels = array_column($appdata, 'CombinedDates');
            $data = array_column($appdata, 'Loggedin');
            return view('Director.Appusers', compact('appdata', 'labels', 'data'));
        } else {
            return redirect()->back();
        }
    }

    public function showPWDsWithRespectToPMT(Request $request, $id, $slider)
    {

        if (!auth()->user()->hasRole('Directorpcrdp')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        if ($id === 'yes') {
            $id = 'Yes';
            $PWDCount = DB::table('assessmentreports')
                ->where('pmtscore', $slider)
                ->when($id, function ($query, $id) {
                    return $query->where('fittowork', '=', $id);
                })
                ->count();
            return response()->json(['PWDCount' => $PWDCount], 200);
        } elseif ($id === 'no') {
            $id = 'No';
            $PWDCount = DB::table('assessmentreports')
                ->where('pmtscore', $slider)
                ->when($id, function ($query, $id) {
                    return $query->where('fittowork', '=', $id);
                })
                ->count();
            return response()->json(['PWDCount' => $PWDCount], 200);
        } elseif ($id === 'notdefined') {
            $id = null;

            $PWDCount = DB::table('assessmentreports')
                ->where('pmtscore', $slider)
                ->whereNull('fittowork')
                ->count();
            return response()->json(['PWDCount' => $PWDCount], 200);
        } else {
            $PWDCount = DB::table('assessmentreports')
                ->where('pmtscore', $slider)
                ->count();

            return response()->json(['PWDCount' => $PWDCount], 200);
        }
    }

    public function pmtScoreFitstats(Request $request, $id)
    {
        if (auth()->user()->hasRole('Directorpcrdp')) {
            if ($id == 'yes') {
                $appdata  = DB::SELECT("SELECT *
                FROM pmt_totalfittoworks
                WHERE fittowork = 'Yes' ;
                ");


                $appdata0 = DB::SELECT("SELECT PMTScoreValue AS Dates, PMTScoreTotal AS total_pwds FROM pmt_fittoworks where fittowork = 'Yes' ");
                $pmtappdata    = DB::SELECT("SELECT
                `assessmentreports`.`adate` AS `CombinedDates`,
                    COUNT(DISTINCT CASE WHEN `pwdpinfos`.`pmtscore` IS NOT NULL
                    AND  `pwdpinfos`.`pmtscore`!= 'Cnic does not exits' THEN pwdpinfos.id END) AS `pmt_pwd`,
                    COUNT(DISTINCT CASE WHEN `pwdpinfos`.`pmtscore` IS NULL
                    OR  `pwdpinfos`.`pmtscore`= 'Cnic does not exits' THEN pwdpinfos.id END) AS `nopmt_pwd`
                                FROM
                                    `assessmentreports`
                                JOIN
                                    `pwdpinfos` ON `pwdpinfos`.`id` = `assessmentreports`.`pwdpinfos_id`
                                WHERE
                                fittowork = 'Yes'
                                AND
                                    `assessmentreports`.`regn` IS NOT NULL
                                    AND `assessmentreports`.`adate` <= NOW()
                                GROUP BY
                                    `assessmentreports`.`adate`
                                ORDER BY
                                    `assessmentreports`.`adate` DESC;
                    ");
            } else if ($id == 'no') {
                $appdata  = DB::SELECT("SELECT *
                FROM pmt_totalfittoworks   where fittowork = 'No' ");

                $appdata0 = DB::SELECT("SELECT PMTScoreValue AS Dates, PMTScoreTotal AS total_pwds FROM pmt_fittoworks  where fittowork = 'No'");
                $pmtappdata    = DB::SELECT("SELECT
                `assessmentreports`.`adate` AS `CombinedDates`,
                    COUNT(DISTINCT CASE WHEN `pwdpinfos`.`pmtscore` IS NOT NULL
                    AND  `pwdpinfos`.`pmtscore`!= 'Cnic does not exits' THEN pwdpinfos.id END) AS `pmt_pwd`,
                    COUNT(DISTINCT CASE WHEN `pwdpinfos`.`pmtscore` IS NULL
                    OR  `pwdpinfos`.`pmtscore`= 'Cnic does not exits' THEN pwdpinfos.id END) AS `nopmt_pwd`
                                FROM
                                    `assessmentreports`
                                JOIN
                                    `pwdpinfos` ON `pwdpinfos`.`id` = `assessmentreports`.`pwdpinfos_id`
                                WHERE
                                fittowork = 'No' AND
                                    `assessmentreports`.`regn` IS NOT NULL
                                    AND `assessmentreports`.`adate` <= NOW()
                                GROUP BY
                                    `assessmentreports`.`adate`
                                ORDER BY
                                    `assessmentreports`.`adate` DESC;
                    ");
            } else if ($id == 'notdefined') {
                $appdata  = DB::SELECT("SELECT *
                FROM pmt_totalfittoworks  where `fittowork` IS NULL OR `fittowork` NOT IN ('Yes' , 'No') ");


                $appdata0 = DB::SELECT("SELECT PMTScoreValue AS Dates, PMTScoreTotal AS total_pwds FROM pmt_fittoworks where `fittowork` IS NULL OR `fittowork` NOT IN ('Yes' , 'No')");
                $pmtappdata    = DB::SELECT("SELECT
                `assessmentreports`.`adate` AS `CombinedDates`,
                    COUNT(DISTINCT CASE WHEN `pwdpinfos`.`pmtscore` IS NOT NULL
                    AND  `pwdpinfos`.`pmtscore`!= 'Cnic does not exits' THEN pwdpinfos.id END) AS `pmt_pwd`,
                    COUNT(DISTINCT CASE WHEN `pwdpinfos`.`pmtscore` IS NULL
                    OR  `pwdpinfos`.`pmtscore`= 'Cnic does not exits' THEN pwdpinfos.id END) AS `nopmt_pwd`
                                FROM
                                    `assessmentreports`
                                JOIN
                                    `pwdpinfos` ON `pwdpinfos`.`id` = `assessmentreports`.`pwdpinfos_id`
                                WHERE
                                   (`fittowork` IS NULL OR `fittowork` NOT IN ('Yes' , 'No'))
                                    AND `assessmentreports`.`regn` IS NOT NULL
                                    AND `assessmentreports`.`adate` <= NOW()
                                GROUP BY
                                    `assessmentreports`.`adate`
                                ORDER BY
                                    `assessmentreports`.`adate` DESC;
                    ");
            } else if ($id == 'total') {
                $appdata  = DB::SELECT("SELECT *
                FROM pmt_totalfittoworks ");

                $appdata0 = DB::SELECT("SELECT PMTScoreValue AS Dates, PMTScoreTotal AS total_pwds FROM pmt_fittoworks");
                $pmtappdata    = DB::SELECT("SELECT
                `assessmentreports`.`adate` AS `CombinedDates`,
                    COUNT(DISTINCT CASE WHEN `pwdpinfos`.`pmtscore` IS NOT NULL
                    AND  `pwdpinfos`.`pmtscore`!= 'Cnic does not exits' THEN pwdpinfos.id END) AS `pmt_pwd`,
                    COUNT(DISTINCT CASE WHEN `pwdpinfos`.`pmtscore` IS NULL
                    OR  `pwdpinfos`.`pmtscore`= 'Cnic does not exits' THEN pwdpinfos.id END) AS `nopmt_pwd`
                                FROM
                                    `assessmentreports`
                                JOIN
                                    `pwdpinfos` ON `pwdpinfos`.`id` = `assessmentreports`.`pwdpinfos_id`
                                WHERE
                                    `assessmentreports`.`regn` IS NOT NULL
                                    AND `assessmentreports`.`adate` <= NOW()
                                GROUP BY
                                    `assessmentreports`.`adate`
                                ORDER BY
                                    `assessmentreports`.`adate` DESC;
                    ");
            }



            $resultArray = [
                'PMTScore' => [
                    $appdata[0]->PMTScoreLessThan0,
                    $appdata[0]->PMTScore0,
                    $appdata[0]->PMTScore1to10,
                    $appdata[0]->PMTScore10to20,
                    $appdata[0]->PMTScore20to30,
                    $appdata[0]->PMTScore30to40,
                    $appdata[0]->PMTScore40to50,
                    $appdata[0]->PMTScore50to60,
                    $appdata[0]->PMTScore70to80,
                    $appdata[0]->PMTScore80to90,
                    $appdata[0]->PMTScore90to100,
                    $appdata[0]->PMTScoreGreaterThan100
                ], 'PMTScorelabel' => [
                    '> 0',
                    '0',
                    '1 - 10',
                    '10 - 20',
                    '20 - 30',
                    '30 - 40',
                    '40 - 50',
                    '50 - 60',
                    '70 - 80',
                    '80 - 90',
                    '90 - 100',
                    '100 <'
                ]
            ];
            $labels = $resultArray['PMTScorelabel'];
            $data = $resultArray['PMTScore'];
            $pmtlabels     = array_column($pmtappdata, 'CombinedDates');
            $pmtdata       = array_column($pmtappdata, 'pmt_pwd');
            $pmtdata       = array_column($pmtappdata, 'nopmt_pwd');
            return view('Director.pmtScoreFitStats', compact('id', 'appdata', 'appdata0', 'labels', 'data', 'pmtappdata', 'pmtlabels', 'pmtdata'));
        } else {
            return redirect()->back();
        }
    }
    public function fitpmtscore(Request $request)
    {
        if (auth()->user()->hasRole('Directorpcrdp')) {
            $pmt = DB::Select("SELECT
                        COUNT(CASE WHEN (pwdpinfos.pmtscore NOT LIKE '%cnic%' AND pwdpinfos.pmtscore IS NOT NULL) AND fittowork LIKE 'Y%' THEN assessmentreports.pwdpinfos_id END) AS 'withPMTYFTW',
                        COUNT(CASE WHEN (pwdpinfos.pmtscore LIKE '%cnic%' OR pwdpinfos.pmtscore IS NULL) AND fittowork LIKE 'Y%' THEN assessmentreports.pwdpinfos_id END) AS 'withoutPMTYFTW',
                        COUNT(CASE WHEN (pwdpinfos.pmtscore NOT LIKE '%cnic%' AND pwdpinfos.pmtscore IS NOT NULL) AND fittowork LIKE 'N%' THEN assessmentreports.pwdpinfos_id END) AS 'withPMTNFTW',
                        COUNT(CASE WHEN (pwdpinfos.pmtscore LIKE '%cnic%' OR pwdpinfos.pmtscore IS NULL) AND fittowork LIKE 'N%' THEN assessmentreports.pwdpinfos_id END) AS 'withoutPMTNFTW'
                    FROM assessmentreports
                    INNER JOIN pwdpinfos ON pwdpinfos.id = assessmentreports.pwdpinfos_id
                    WHERE adate > '2024-06-24';
                    ");
            $pmthold = DB::Select("select
  COUNT(DISTINCT (CASE
                WHEN (pwdpinfos.pmtscore < 0.00) THEN pwdpinfos.id
            END)) AS negative_scores,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 0)
                        AND (pwdpinfos.pmtscore <= 26.99)
                        AND (NOT ((pwdpinfos.pmtscore LIKE '%cnic%'))))
                THEN
                    pwdpinfos.id
            END)) AS score_between_0_and_26_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 27)
                        AND (pwdpinfos.pmtscore <= 32.99))
                THEN
                    pwdpinfos.id
            END)) AS score_between_27_and_32_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 33)
                        AND (pwdpinfos.pmtscore <= 37.99))
                THEN
                    pwdpinfos.id
            END)) AS score_between_33_and_37_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 38)
                        AND (pwdpinfos.pmtscore <= 44.99))
                THEN
                    pwdpinfos.id
            END)) AS score_between_38_and_44_99,
        COUNT(DISTINCT (CASE
                WHEN (pwdpinfos.pmtscore > 44.99) THEN pwdpinfos.id
            END)) AS score_greater_than_44_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore < 0.00)
                        OR ((pwdpinfos.pmtscore >= 0)
                        AND (pwdpinfos.pmtscore <= 26.99)
                        AND (NOT ((pwdpinfos.pmtscore LIKE '%cnic%'))))
                        OR ((pwdpinfos.pmtscore >= 27)
                        AND (pwdpinfos.pmtscore <= 32.99))
                        OR ((pwdpinfos.pmtscore >= 33)
                        AND (pwdpinfos.pmtscore <= 37.99)))
                THEN
                    pwdpinfos.id
            END)) AS score_less_than_37_99,
        COUNT(DISTINCT (CASE
                WHEN (pwdpinfos.pmtscore LIKE 'Cnic does not exits') THEN pwdpinfos.id
            END)) AS cnic_does_not_exist,
 COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore < 0.00)
                        AND (assessmentreports.fittowork LIKE 'NO')
                        )
                THEN
                   pwdpinfos.id
            END)) AS notfit_negative_scores,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 0)
                        AND (pwdpinfos.pmtscore <= 26.99)
                        AND (NOT ((pwdpinfos.pmtscore LIKE '%cnic%')))
                        AND (assessmentreports.fittowork LIKE 'NO')
                        )
                THEN
                   pwdpinfos.id
            END)) AS notfit_score_between_0_and_26_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 27)
                        AND (pwdpinfos.pmtscore <= 32.99)
                        AND (assessmentreports.fittowork LIKE 'NO')
                        )
                THEN
                   pwdpinfos.id
            END)) AS notfit_score_between_27_and_32_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 33)
                        AND (pwdpinfos.pmtscore <= 37.99)
                        AND (assessmentreports.fittowork LIKE 'NO')
                        )
                THEN
                   pwdpinfos.id
            END)) AS notfit_score_between_33_and_37_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 38)
                        AND (pwdpinfos.pmtscore <= 44.99)
                        AND (assessmentreports.fittowork LIKE 'NO')
                        )
                THEN
                   pwdpinfos.id
            END)) AS notfit_score_between_38_and_44_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore > 44.99)
                        AND (assessmentreports.fittowork LIKE 'NO')
                        )
                THEN
                   pwdpinfos.id
            END)) AS notfit_score_greater_than_44_99,
        COUNT(DISTINCT (CASE
                WHEN
                    (((pwdpinfos.pmtscore < 0.00)
                        OR ((pwdpinfos.pmtscore >= 0)
                        AND (pwdpinfos.pmtscore <= 26.99)
                        AND (NOT ((pwdpinfos.pmtscore LIKE '%cnic%'))))
                        OR ((pwdpinfos.pmtscore >= 27)
                        AND (pwdpinfos.pmtscore <= 32.99))
                        OR ((pwdpinfos.pmtscore >= 33)
                        AND (pwdpinfos.pmtscore <= 37.99)))
                        AND (assessmentreports.fittowork LIKE 'NO')
                        )
                THEN
                   pwdpinfos.id
            END)) AS notfit_score_less_than_37_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore LIKE 'Cnic does not exits')
                        AND (assessmentreports.fittowork LIKE 'NO')
                        )
                THEN
                   pwdpinfos.id
            END)) AS notfit_cnic_does_not_exist,
            COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore < 0.00)
                        AND (assessmentreports.fittowork LIKE 'Yes')
                        )
                THEN
                   pwdpinfos.id
            END)) AS yestfit_negative_scores,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 0)
                        AND (pwdpinfos.pmtscore <= 26.99)
                        AND (NOT ((pwdpinfos.pmtscore LIKE '%cnic%')))
                        AND (assessmentreports.fittowork LIKE 'Yes')
                        )
                THEN
                   pwdpinfos.id
            END)) AS yestfit_score_between_0_and_26_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 27)
                        AND (pwdpinfos.pmtscore <= 32.99)
                        AND (assessmentreports.fittowork LIKE 'Yes')
                        )
                THEN
                   pwdpinfos.id
            END)) AS yestfit_score_between_27_and_32_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 33)
                        AND (pwdpinfos.pmtscore <= 37.99)
                        AND (assessmentreports.fittowork LIKE 'Yes')
                        )
                THEN
                   pwdpinfos.id
            END)) AS yestfit_score_between_33_and_37_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 38)
                        AND (pwdpinfos.pmtscore <= 44.99)
                        AND (assessmentreports.fittowork LIKE 'Yes')
                        )
                THEN
                   pwdpinfos.id
            END)) AS yestfit_score_between_38_and_44_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore > 44.99)
                        AND (assessmentreports.fittowork LIKE 'Yes')
                        )
                THEN
                   pwdpinfos.id
            END)) AS yestfit_score_greater_than_44_99,
        COUNT(DISTINCT (CASE
                WHEN
                    (((pwdpinfos.pmtscore < 0.00)
                        OR ((pwdpinfos.pmtscore >= 0)
                        AND (pwdpinfos.pmtscore <= 26.99)
                        AND (NOT ((pwdpinfos.pmtscore LIKE '%cnic%'))))
                        OR ((pwdpinfos.pmtscore >= 27)
                        AND (pwdpinfos.pmtscore <= 32.99))
                        OR ((pwdpinfos.pmtscore >= 33)
                        AND (pwdpinfos.pmtscore <= 37.99)))
                        AND (assessmentreports.fittowork LIKE 'Yes')
                        )
                THEN
                   pwdpinfos.id
            END)) AS yestfit_score_less_than_37_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore LIKE 'Cnic does not exits')
                        AND (assessmentreports.fittowork LIKE 'Yes')
                        )
                THEN
                   pwdpinfos.id
            END)) AS yestfit_cnic_does_not_exist,
            COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore < 0.00)
                        AND (assessmentreports.fittowork is NULL)
                        )
                THEN
                   pwdpinfos.id
            END)) AS notdefine_fit_negative_scores,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 0)
                        AND (pwdpinfos.pmtscore <= 26.99)
                        AND (NOT ((pwdpinfos.pmtscore LIKE '%cnic%')))
                        AND (assessmentreports.fittowork is NULL)
                        )
                THEN
                   pwdpinfos.id
            END)) AS notdefine_fit_score_between_0_and_26_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 27)
                        AND (pwdpinfos.pmtscore <= 32.99)
                        AND (assessmentreports.fittowork is NULL)
                        )
                THEN
                   pwdpinfos.id
            END)) AS notdefine_fit_score_between_27_and_32_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 33)
                        AND (pwdpinfos.pmtscore <= 37.99)
                        AND (assessmentreports.fittowork is NULL)
                        )
                THEN
                   pwdpinfos.id
            END)) AS notdefine_fit_score_between_33_and_37_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore >= 38)
                        AND (pwdpinfos.pmtscore <= 44.99)
                        AND (assessmentreports.fittowork is NULL)
                        )
                THEN
                   pwdpinfos.id
            END)) AS notdefine_fit_score_between_38_and_44_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore > 44.99)
                        AND (assessmentreports.fittowork is NULL)
                        )
                THEN
                   pwdpinfos.id
            END)) AS notdefine_fit_score_greater_than_44_99,
        COUNT(DISTINCT (CASE
                WHEN
                    (((pwdpinfos.pmtscore < 0.00)
                        OR ((pwdpinfos.pmtscore >= 0)
                        AND (pwdpinfos.pmtscore <= 26.99)
                        AND (NOT ((pwdpinfos.pmtscore LIKE '%cnic%'))))
                        OR ((pwdpinfos.pmtscore >= 27)
                        AND (pwdpinfos.pmtscore <= 32.99))
                        OR ((pwdpinfos.pmtscore >= 33)
                        AND (pwdpinfos.pmtscore <= 37.99)))
                        AND (assessmentreports.fittowork is NULL)
                        )
                THEN
                   pwdpinfos.id
            END)) AS notdefine_fit_score_less_than_37_99,
        COUNT(DISTINCT (CASE
                WHEN
                    ((pwdpinfos.pmtscore LIKE 'Cnic does not exits')
                        AND (assessmentreports.fittowork is NULL)
                        )
                THEN
                   pwdpinfos.id
            END)) AS notdefine_fit_cnic_does_not_exist



             FROM
      pwdpinfos
        JOIN assessmentreports ON assessmentreports.pwdpinfos_id = pwdpinfos.id
        JOIN docforms ON docforms.pwdpinfos_id = pwdpinfos.id
        JOIN users ON users.id = pwdpinfos.user_id

        WHERE
        assessmentreports.regn IS NOT NULL
            AND (pwdpinfos.pmtscore IS NOT NULL)
            AND (pwdpinfos.pmtscore<>'0')
                ");
            return view('Director.fitpmtscore', compact('pmt', 'pmthold'));
        } else {
            return redirect()->back();
        }
    }

    public function totalCertifiedPwds(Request $request)
    {
        if (auth()->user()->hasRole('Directorpcrdp')) {

            $appdata  = DB::SELECT("SELECT district_id, district_name , total_pwds FROM certi_pwds");

            $labels   = array_column($appdata, 'district_name');
            $label_id = array_column($appdata, 'district_id');
            $data     = array_column($appdata, 'total_pwds');
            return view('Director.certifiedPwds', compact('appdata', 'labels', 'data', 'label_id'));
        } else {
            return redirect()->back();
        }
    }

    public function totalCertifiedPwdsDetail(Request $request, $id)
    {
        if (auth()->user()->hasRole('Directorpcrdp')) {
            $appdata  = DB::SELECT("SELECT * FROM datewise_certificatepwds where district_id = $id");
            $appdata0 = DB::SELECT("SELECT CombinedDates AS Dates, total AS total_pwds FROM datewise_certificatepwds where district_id = $id limit 50");
            $labels   = array_column($appdata0, 'Dates');
            $data     = array_column($appdata0, 'total_pwds');
            $dname    = array_column($appdata, 'district_name');

            return view('Director.certifiedPwdsDetail', compact('id', 'appdata', 'appdata0', 'labels', 'data', 'dname'));
        } else {
            return redirect()->back();
        }
    }

    public function typeCertifiedPwds(Request $request, $id)
    {
        if (auth()->user()->hasRole('Directorpcrdp')) {
            if ($id == 9) {
                $appdata  = DB::SELECT("SELECT  district_name,district_id , visual_impaired as total_pwds FROM certi_pwds ");
            } elseif ($id == 12) {
                $appdata  = DB::SELECT("SELECT  district_name,district_id , hearing_impaired as total_pwds FROM certi_pwds");
            } elseif ($id == 67) {
                $appdata  = DB::SELECT("SELECT  district_name,district_id , physically_impaired as total_pwds FROM certi_pwds");
            } elseif ($id == 4) {
                $appdata  = DB::SELECT("SELECT  district_name,district_id , intellectual_impaired as total_pwds FROM certi_pwds");
            } elseif ($id == 3) {
                $appdata  = DB::SELECT("SELECT  district_name,district_id , others_hemophilia as total_pwds FROM certi_pwds");
            } elseif ($id == 1234679) {
                $appdata  = DB::SELECT("SELECT  district_name,district_id , other_types as total_pwds FROM certi_pwds");
            }

            $labels   = array_column($appdata, 'district_name');
            $data     = array_column($appdata, 'total_pwds');
            return view('Director.typecertifiedPwds', compact('id', 'appdata', 'labels', 'data'));
        } else {
            return redirect()->back();
        }
    }

    public function typeCertifiedPwdsDetail(Request $request, $id, $type)
    {
        if (auth()->user()->hasRole('Directorpcrdp')) {

            if ($type == 9) {
                $appdata  = DB::SELECT("SELECT CombinedDates AS Dates,district_id, visual_impaired AS total_pwds FROM datewise_certificatepwds where district_id = $id");
                $appdata0 = DB::SELECT("SELECT CombinedDates AS Dates, visual_impaired AS total_pwds FROM datewise_certificatepwds JOIN assessmentreports ON assessmentreports.adate = datewise_certificatepwds.CombinedDates where district_id = ? AND assessmentreports.adate > '2000-01-01'", [$id]);
            } elseif ($type == 12) {
                $appdata  = DB::SELECT("SELECT CombinedDates AS Dates, hearing_impaired AS total_pwds FROM datewise_certificatepwds where district_id = $id");
                $appdata0 = DB::SELECT("SELECT CombinedDates AS Dates, hearing_impaired AS total_pwds FROM datewise_certificatepwds JOIN assessmentreports ON assessmentreports.adate = datewise_certificatepwds.CombinedDates where district_id = ? AND assessmentreports.adate > '2000-01-01'", [$id]);
            } elseif ($type == 67) {
                $appdata  = DB::SELECT("SELECT CombinedDates AS Dates, physically_impaired AS total_pwds FROM datewise_certificatepwds where district_id = $id");
                $appdata0 = DB::SELECT("SELECT CombinedDates AS Dates, physically_impaired AS total_pwds FROM datewise_certificatepwds JOIN assessmentreports ON assessmentreports.adate = datewise_certificatepwds.CombinedDates where district_id = ? AND assessmentreports.adate > '2000-01-01'", [$id]);
            } elseif ($type == 4) {
                $appdata  = DB::SELECT("SELECT CombinedDates AS Dates, intellectual_impaired AS total_pwds FROM datewise_certificatepwds where district_id = $id");
                $appdata0 = DB::SELECT("SELECT CombinedDates AS Dates, intellectual_impaired AS total_pwds FROM datewise_certificatepwds JOIN assessmentreports ON assessmentreports.adate = datewise_certificatepwds.CombinedDates where district_id = ? AND assessmentreports.adate > '2000-01-01'", [$id]);
            } elseif ($type == 3) {
                $appdata  = DB::SELECT("SELECT CombinedDates AS Dates, others_hemophilia AS total_pwds FROM datewise_certificatepwds where district_id = $id");
                $appdata0 = DB::SELECT("SELECT CombinedDates AS Dates, others_hemophilia AS total_pwds FROM datewise_certificatepwds JOIN assessmentreports ON assessmentreports.adate = datewise_certificatepwds.CombinedDates where district_id = ? AND assessmentreports.adate > '2000-01-01'", [$id]);
            } elseif ($type == 1234679) {
                $appdata  = DB::SELECT("SELECT CombinedDates AS Dates, other_types AS total_pwds FROM datewise_certificatepwds where district_id = $id");
                $appdata0 = DB::SELECT("SELECT CombinedDates AS Dates, other_types AS total_pwds FROM datewise_certificatepwds where JOIN assessmentreports ON assessmentreports.adate = datewise_certificatepwds.CombinedDates district_id = ? AND assessmentreports.adate > '2000-01-01'", [$id]);
            }

            $labels   = array_column($appdata0, 'Dates');
            $data     = array_column($appdata0, 'total_pwds');
            $dname    = array_column($appdata, 'district_name');

            return view('Director.typecertifiedPwdsDetail', compact('id', 'appdata', 'appdata0', 'labels', 'data', 'dname', 'type'));
        } else {
            return redirect()->back();
        }
    }

    public function Appuserstest(Request $request)
    {
        if (auth()->user()->hasRole('Directorpcrdp')) {
            $appdata = DB::SELECT("SELECT * FROM app_summary");
            $labels = array_column($appdata, 'CombinedDates');
            $data = array_column($appdata, 'Loggedin');
            return view('Director.Appuserstest', compact('appdata', 'labels', 'data'));
        } else {
            return redirect()->back();
        }
    }
    public function Appuserstats(Request $request, $num, $id)
    {
        if (auth()->user()->hasRole('Directorpcrdp')) {
            $appdata = DB::SELECT("SELECT * FROM app_summary where CombinedDates = '$id'");
            return view('Director.AppPwdstats', compact('appdata', 'num', 'id'));
        } else {
            return redirect()->back();
        }
    }
    public function AppPwdstats(Request $request)
    {
        if (auth()->user()->hasRole('Directorpcrdp')) {
            $appdata = DB::SELECT("SELECT * FROM app_summary");
            return view('Director.AppPwdstats', compact('appdata'));
        } else {
            return redirect()->back();
        }
    }
    public function appdatapwdstats(Request $request, $id, $name)
    {
        $districts = Bdistrict::select('id', 'name')->get();
        $boards = Mboard::select('id', 'name')->get();
        if ($id == 'Registered') {
            $pwdpinfos = DB::table('users')
                ->select('users.id as user_id', '*')
                ->where('appdata', '>=', '1')
                ->where('users.created_at', 'like', $name . '%')
                ->orderBy('users.created_at', 'desc')->get();
        } else if ($id == 'Loggedin') {
            $pwdpinfos = DB::table('users')
                ->select('users.id as user_id', 'users.*')
                ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
                ->leftjoin('appointments', 'pwdpinfos.id', '=', 'appointments.pwdpinfos_id')
                ->leftjoin('updateddetails', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
                ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
                ->leftjoin('reassessments', 'pwdpinfos.id', '=', 'reassessments.pwdpinfos_id')
                ->leftjoin('formdrtcs', 'pwdpinfos.id', '=', 'formdrtcs.pwdpinfos_id')
                ->leftjoin('nashemans', 'pwdpinfos.id', '=', 'nashemans.pwdpinfo_id')
                ->where(function ($query) {
                    $query->Where('users.loggedinfrom', 1);
                })
                ->where('users.lastlogin_at', 'like', $name . '%')
                ->distinct('users.id')
                ->orderBy('users.lastlogin_at', 'desc')->get();
            // dd($pwdpinfos);
        } else if ($id == 'Pwdpinfos') {
            $pwdpinfos = DB::table('users')
                ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
                ->select('users.id as user_id', '*', 'pwdpinfos.cnic')
                ->where('pwdpinfos.appdata', '>=', '1')
                ->where('pwdpinfos.created_at', 'like', $name . '%')
                ->orderBy('pwdpinfos.created_at', 'desc')->get();
        } else if ($id == 'Appointments') {
            $pwdpinfos = DB::table('users')
                ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
                ->leftjoin('appointments', 'pwdpinfos.id', '=', 'appointments.pwdpinfos_id')
                ->select('users.id as user_id', 'firstname', 'lastname', 'gender', 'pwdpinfos.cnic', 'pwdpinfos.dob', 'appointments.aboard as aboard', 'appointments.adistrict as adistrict', 'pwdpinfos.id', 'users.board', 'users.district', 'appointments.created_at')
                ->where('appointments.appdata', '>=', '1')
                ->where('appointments.created_at', 'like', $name . '%')
                ->orderBy('appointments.created_at', 'desc')->get();
            // dd($pwdpinfos);
        } else if ($id == 'UpdateInfos') {
            $pwdpinfos = DB::table('users')
                ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
                ->leftjoin('updateddetails', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
                ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
                ->select('users.id as user_id', 'firstname', 'lastname', 'gender', 'pwdpinfos.cnic', 'pwdpinfos.dob', 'assessmentreports.aboard as aboard', 'assessmentreports.adistrict as adistrict', 'pwdpinfos.id', 'users.board', 'users.district', 'updateddetails.created_at')
                ->where('updateddetails.appdata', '>=', '1')
                ->where('updateddetails.created_at', 'like', $name . '%')
                ->orderBy('updateddetails.created_at', 'desc')->get();
        } else if ($id == 'Reassessments') {
            $pwdpinfos = DB::table('users')
                ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
                ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
                ->leftjoin('reassessments', 'pwdpinfos.id', '=', 'reassessments.pwdpinfos_id')
                ->select('users.id as user_id', 'firstname', 'lastname', 'gender', 'pwdpinfos.cnic', 'pwdpinfos.dob', 'assessmentreports.aboard as aboard', 'assessmentreports.adistrict as adistrict', 'pwdpinfos.id', 'users.board', 'users.district', 'reassessments.created_at')
                ->where('reassessments.appdata', '>=', '1')
                ->where('reassessments.created_at', 'like', $name . '%')
                ->orderBy('reassessments.created_at', 'desc')->get();
        } else if ($id == 'DRTCrequests') {
            $pwdpinfos = DB::table('users')
                ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
                ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
                ->leftjoin('formdrtcs', 'pwdpinfos.id', '=', 'formdrtcs.pwdpinfos_id')
                ->select('users.id as user_id', 'firstname', 'lastname', 'gender', 'pwdpinfos.cnic', 'pwdpinfos.dob', 'assessmentreports.aboard as aboard', 'assessmentreports.adistrict as adistrict', 'pwdpinfos.id', 'users.board', 'users.district', 'formdrtcs.created_at')
                ->where('formdrtcs.appdata', '>=', '1')
                ->where('formdrtcs.created_at', 'like', $name . '%')
                ->orderBy('formdrtcs.created_at', 'desc')->get();
        } else if ($id == 'NashemanRequests') {
            $pwdpinfos = DB::table('users')
                ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
                ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
                ->leftjoin('nashemans', 'pwdpinfos.id', '=', 'nashemans.pwdpinfo_id')
                ->select('firstname', 'lastname', 'gender', 'users.id as user_id', 'pwdpinfos.cnic', 'pwdpinfos.dob', 'assessmentreports.aboard as aboard', 'assessmentreports.adistrict as adistrict', 'pwdpinfos.id', 'users.board', 'users.district', 'nashemans.created_at')
                ->where('nashemans.appdata', '>=', '1')
                ->where('nashemans.created_at', 'like', $name . '%')
                ->orderBy('nashemans.created_at', 'desc')->get();
        }
        if ($id == 'Registered' || $id ==  'Pwdpinfos' || $id == 'Loggedin') {

            foreach ($pwdpinfos as $data) {
                foreach ($boards as $b) {
                    if ($b->id == $data->board) {
                        $data->board = $b->name;
                    }
                }
                foreach ($districts as $b) {
                    if ($b->id == $data->district) {
                        $data->district = $b->name;
                    }
                }
            }
        } else if ($id == 'Appointments' ||  $id ==  'NashemanRequests' ||  $id ==   'DRTCrequests' ||  $id ==   'Reassessments' ||  $id ==   'Updateinfos') {
            foreach ($pwdpinfos as $data) {
                foreach ($boards as $b) {
                    if ($b->id == $data->aboard) {
                        $data->aboard = $b->name;
                    }
                }
                foreach ($districts as $b) {
                    if ($b->id == $data->adistrict) {
                        $data->adistrict = $b->name;
                    }
                }
            }
        }
        $jsonDecodepwdpinfos = json_decode($pwdpinfos);
        // dd($jsonDecodepwdpinfos);
        return view('Director.appdatastats', compact('jsonDecodepwdpinfos', 'id', 'name'));
    }
    public function appdatapwd(Request $request, $id, $name)
    {
        $districts = Bdistrict::select('id', 'name')->get();
        $boards = Mboard::select('id', 'name')->get();
        if ($id == 'Registered') {
            $pwdpinfos = DB::table('users')
                ->select('*')
                ->where('appdata', '>=', '1')
                ->where('board', '=', $name)
                ->orderBy('users.created_at', 'desc')->get();
        } else if ($id == 'Loggedin') {
            $pwdpinfos = DB::table('users')
                ->select('users.*')
                ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
                ->leftjoin('appointments', 'pwdpinfos.id', '=', 'appointments.pwdpinfos_id')
                ->leftjoin('updateddetails', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
                ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
                ->leftjoin('reassessments', 'pwdpinfos.id', '=', 'reassessments.pwdpinfos_id')
                ->leftjoin('formdrtcs', 'pwdpinfos.id', '=', 'formdrtcs.pwdpinfos_id')
                ->leftjoin('nashemans', 'pwdpinfos.id', '=', 'nashemans.pwdpinfo_id')
                ->where(function ($query) {
                    $query->Where('users.loggedinfrom', 1)
                        ->orWhere('users.appdata', '>=', '1')
                        ->orWhere('pwdpinfos.appdata', '>=', '1')
                        ->orWhere('appointments.appdata', '>=', '1')
                        ->orWhere('updateddetails.appdata', '>=', '1')
                        ->orWhere('reassessments.appdata', '>=', '1')
                        ->orWhere('formdrtcs.appdata', '>=', '1')
                        ->orWhere('nashemans.appdata', '>=', '1');
                })
                ->where('users.board', $name)
                ->distinct('users.id')
                ->orderBy('users.created_at', 'desc')->get();
        } else if ($id == 'Pwdpinfos') {
            $pwdpinfos = DB::table('users')
                ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
                ->select('*', 'pwdpinfos.cnic')
                ->where('pwdpinfos.appdata', '>=', '1')
                ->where('users.board', '=', $name)
                ->orderBy('pwdpinfos.created_at', 'desc')->get();
        } else if ($id == 'Appointments') {
            $pwdpinfos = DB::table('users')
                ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
                ->leftjoin('appointments', 'pwdpinfos.id', '=', 'appointments.pwdpinfos_id')
                ->select('firstname', 'lastname', 'gender', 'pwdpinfos.cnic', 'pwdpinfos.dob', 'appointments.aboard as aboard', 'appointments.adistrict as adistrict', 'pwdpinfos.id', 'users.board', 'users.district', 'appointments.created_at')
                ->where('appointments.appdata', '>=', '1')
                ->where('appointments.aboard', '=', $name)
                ->orderBy('appointments.created_at', 'desc')->get();
            // dd($pwdpinfos);
        } else if ($id == 'UpdateInfos') {
            $pwdpinfos = DB::table('users')
                ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
                ->leftjoin('updateddetails', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
                ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
                ->select('firstname', 'lastname', 'gender', 'pwdpinfos.cnic', 'pwdpinfos.dob', 'assessmentreports.aboard as aboard', 'assessmentreports.adistrict as adistrict', 'pwdpinfos.id', 'users.board', 'users.district', 'updateddetails.created_at')
                ->where('updateddetails.appdata', '>=', '1')
                ->where('assessmentreports.aboard', '=', $name)
                ->orderBy('updateddetails.created_at', 'desc')->get();
        } else if ($id == 'Reassessments') {
            $pwdpinfos = DB::table('users')
                ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
                ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
                ->leftjoin('reassessments', 'pwdpinfos.id', '=', 'reassessments.pwdpinfos_id')
                ->select('firstname', 'lastname', 'gender', 'pwdpinfos.cnic', 'pwdpinfos.dob', 'assessmentreports.aboard as aboard', 'assessmentreports.adistrict as adistrict', 'pwdpinfos.id', 'users.board', 'users.district', 'reassessments.created_at')
                ->where('reassessments.appdata', '>=', '1')
                ->where('assessmentreports.aboard', '=', $name)
                ->orderBy('reassessments.created_at', 'desc')->get();
        } else if ($id == 'DRTCrequests') {
            $pwdpinfos = DB::table('users')
                ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
                ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
                ->leftjoin('formdrtcs', 'pwdpinfos.id', '=', 'formdrtcs.pwdpinfos_id')
                ->select('firstname', 'lastname', 'gender', 'pwdpinfos.cnic', 'pwdpinfos.dob', 'assessmentreports.aboard as aboard', 'assessmentreports.adistrict as adistrict', 'pwdpinfos.id', 'users.board', 'users.district', 'formdrtcs.created_at')
                ->where('formdrtcs.appdata', '>=', '1')
                ->where('assessmentreports.aboard', '=', $name)
                ->orderBy('formdrtcs.created_at', 'desc')->get();
        } else if ($id == 'NashemanRequests') {
            $pwdpinfos = DB::table('users')
                ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
                ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
                ->leftjoin('nashemans', 'pwdpinfos.id', '=', 'nashemans.pwdpinfo_id')
                ->select('firstname', 'lastname', 'gender', 'pwdpinfos.cnic', 'pwdpinfos.dob', 'assessmentreports.aboard as aboard', 'assessmentreports.adistrict as adistrict', 'pwdpinfos.id', 'users.board', 'users.district', 'nashemans.created_at')
                ->where('nashemans.appdata', '>=', '1')
                ->where('assessmentreports.aboard', '=', $name)
                ->orderBy('nashemans.created_at', 'desc')->get();
        }
        if ($id == 'Registered' || $id ==  'Pwdpinfos' || $id == 'Loggedin') {

            foreach ($pwdpinfos as $data) {
                foreach ($boards as $b) {
                    if ($b->id == $data->board) {
                        $data->board = $b->name;
                    }
                }
                foreach ($districts as $b) {
                    if ($b->id == $data->district) {
                        $data->district = $b->name;
                    }
                }
            }
        } else if ($id == 'Appointments' ||  $id ==  'NashemanRequests' ||  $id ==   'DRTCrequests' ||  $id ==   'Reassessments' ||  $id ==   'Updateinfos') {
            foreach ($pwdpinfos as $data) {
                foreach ($boards as $b) {
                    if ($b->id == $data->aboard) {
                        $data->aboard = $b->name;
                    }
                }
                foreach ($districts as $b) {
                    if ($b->id == $data->adistrict) {
                        $data->adistrict = $b->name;
                    }
                }
            }
        }
        $jsonDecodepwdpinfos = json_decode($pwdpinfos);

        return view('Director.appData', compact('jsonDecodepwdpinfos', 'id'));
    }

    public function updateinfostats()
    {
        $user_district = auth()->user()->district;

        $tevta = DB::select("SELECT mboards.id as tid, bdistricts.name as dname, mboards.name as mname,
            count(case when (updateddetails.field_name = 'image') then updateddetails.id end) as image,
            COUNT(DISTINCT CASE WHEN users.appimage IS NOT NULL THEN users.id END) AS image2,
            count(case when (updateddetails.field_name = 'phone' ) then updateddetails.id end) as phone,
            COUNT(DISTINCT CASE WHEN users.appphone IS NOT NULL THEN users.id END) AS phone2,
            count(case when (updateddetails.field_name = 'ppaddress') then updateddetails.id end) as ppaddress,
            count(DISTINCT case when (users.apptaddress IS NOT NULL) then users.id end) as ppaddress2,

            count(case when updateddetails.field_name = 'firstname' then updateddetails.id end) as firstname,
            count(case when updateddetails.field_name = 'lastname' then updateddetails.id end) as lastname,
            count(case when updateddetails.field_name = 'relationship' then updateddetails.id end) as relationship,
            count(case when updateddetails.field_name = 'father_spouse_name' then updateddetails.id end) as father_spouse_name,
            count(case when updateddetails.field_name = 'gender' then updateddetails.id end) as gender,
            count(case when updateddetails.field_name = 'cnic' then updateddetails.id end) as cnic,
            count(case when updateddetails.field_name = 'dob' then updateddetails.id end) as dob,
            count(case when updateddetails.field_name = 'paddress' then updateddetails.id end) as paddress,
            count(case when updateddetails.field_name = 'agegroup' then updateddetails.id end) as agegroup,
            count(case when updateddetails.field_name = 'maritalstatus' then updateddetails.id end) as maritalstatus,
            count(case when updateddetails.field_name = 'depfamily' then updateddetails.id end) as depfamily,
            count(case when updateddetails.field_name = 'religion' then updateddetails.id end) as religion,
            count(case when updateddetails.field_name = 'nationality' then updateddetails.id end) as nationality,
            count(case when updateddetails.field_name = 'regdate' then updateddetails.id end) as regdate,
            -- education
            count(case when updateddetails.field_name = 'qualification' then updateddetails.id end) as qualification,
            count(case when updateddetails.field_name = 'uniname' then updateddetails.id end) as uniname,
            count(case when updateddetails.field_name = 'degreename' then updateddetails.id end) as degreename,
            count(case when updateddetails.field_name = 'majorsub' then updateddetails.id end) as majorsub,
            count(case when updateddetails.field_name = 'grade' then updateddetails.id end) as grade,
            count(case when updateddetails.field_name = 'passingyear' then updateddetails.id end) as passingyear,
            -- experience
            count(case when updateddetails.field_name = 'companyname' then updateddetails.id end) as companyname,
            count(case when updateddetails.field_name = 'designation' then updateddetails.id end) as designation,
            count(case when updateddetails.field_name = 'jobtype' then updateddetails.id end) as jobtype,
            count(case when updateddetails.field_name = 'datefrom' then updateddetails.id end) as datefrom,
            count(case when updateddetails.field_name = 'dateto' then updateddetails.id end) as dateto,
            assessmentreports.adistrict as district  -- Alias adistrict as district
            FROM `users`
            LEFT JOIN pwdpinfos on pwdpinfos.user_id = users.id
            LEFT JOIN updateddetails on updateddetails.pwdpinfo_id = pwdpinfos.id
            LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = updateddetails.pwdpinfo_id
            LEFT JOIN mboards ON mboards.id = assessmentreports.aboard
            LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict
            where updateddetails.pwdpinfo_id  in (SELECT pwdpinfos_id from assessmentreports)
            GROUP BY mboards.name, mboards.id, assessmentreports.adistrict  -- Add adistrict to GROUP BY
            ORDER BY bdistricts.id
        ");

        if (auth()->user()->hasRole('DD') || auth()->user()->hasrole('Assessment Board') || auth()->user()->hasRole('MS DHQ') || auth()->user()->hasRole('Vocational Trainer') || auth()->user()->hasRole('tevta') || auth()->user()->hasRole('DO Welfare')) {
            $tevta = array_filter($tevta, function ($item) use ($user_district) {
                return $item->district === $user_district;  // Use the alias 'district' to access the value
            });
        }

        return view('Director.updateInfoStats', compact('tevta'));
    }

    public function updateinfofield(Request $request,  $name, $id)
    {
        $update = DB::SELECT("SELECT mboards.id as tid, bdistricts.name as dname, mboards.name as mname,
        COUNT(DISTINCT CASE WHEN users.appphone IS NOT NULL THEN users.id END) AS totalphone,
        COUNT(DISTINCT CASE WHEN users.appphone = '1' THEN users.id END) AS appphone,
        COUNT(DISTINCT CASE WHEN users.appphone = '0' THEN users.id END) AS webphone,
        COUNT(DISTINCT CASE WHEN users.appimage  THEN users.id END) AS totalimage,
        COUNT(DISTINCT CASE WHEN users.appimage = '1' THEN users.id END) AS appimage,
        COUNT(DISTINCT CASE WHEN users.appimage = '0' THEN users.id END) AS webimage,
        COUNT(DISTINCT CASE WHEN users.apptaddress IS NOT NULL THEN users.id END) AS totalppaddress,
        COUNT(DISTINCT CASE WHEN users.apptaddress = '1' THEN users.id END) AS appppaddress,
        COUNT(DISTINCT CASE WHEN users.apptaddress = '0'  THEN users.id END) AS webppaddress,

        count(case when updateddetails.field_name = '$name' then updateddetails.id end) as total,
        count(case when updateddetails.field_name = '$name' and (updateddetails.appdata IS NULL OR updateddetails.appdata = '') then updateddetails.id end) as webtotal,
        count(case when updateddetails.field_name = '$name' and (updateddetails.appdata = '1') then updateddetails.id end) as apptotal,

        count(case when updateddetails.field_name = '$name' and updateddetails.approval = '1' then updateddetails.id end) as approved,
        count(case when updateddetails.field_name = '$name' and updateddetails.approval = '1' and (updateddetails.appdata IS NULL OR updateddetails.appdata = '') then updateddetails.id end) as webapproved,
        count(case when updateddetails.field_name = '$name' and updateddetails.approval = '1' and (updateddetails.appdata = '1') then updateddetails.id end) as appapproved,

        count(case when updateddetails.field_name = '$name' and updateddetails.approval = '0' then updateddetails.id end) as rejected,
        count(case when updateddetails.field_name = '$name' and updateddetails.approval = '0'  and (updateddetails.appdata IS NULL OR updateddetails.appdata = '')  then updateddetails.id end) as webrejected,
        count(case when updateddetails.field_name = '$name' and updateddetails.approval = '0' and (updateddetails.appdata = '1') then updateddetails.id end) as apprejected,

        count(case when updateddetails.field_name = '$name' and (updateddetails.approval = '' or updateddetails.approval IS NULL) then updateddetails.id end) as pending,
        count(case when updateddetails.field_name = '$name' and (updateddetails.approval = '' or updateddetails.approval IS NULL) and (updateddetails.appdata IS NULL OR updateddetails.appdata = '') then updateddetails.id end) as webpending,
        count(case when updateddetails.field_name = '$name' and (updateddetails.approval = '' or updateddetails.approval IS NULL) and (updateddetails.appdata = '1') then updateddetails.id end) as apppending,
        assessmentreports.adistrict as district
        FROM `users`
            LEFT JOIN pwdpinfos on pwdpinfos.user_id = users.id
            LEFT JOIN updateddetails on updateddetails.pwdpinfo_id = pwdpinfos.id
            LEFT JOIN assessmentreports on assessmentreports.pwdpinfos_id = updateddetails.pwdpinfo_id
            LEFT JOIN mboards ON mboards.id = assessmentreports.aboard
            LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict
        where updateddetails.pwdpinfo_id  in (SELECT pwdpinfos_id from assessmentreports)
        and assessmentreports.aboard = $id
        GROUP BY mboards.name, mboards.id, assessmentreports.adistrict
        ORDER BY bdistricts.id");
        return view('Director.updateInfoField', compact('update', 'name'));
    }

    public function updateinfofieldpwd(Request $request, $type, $name, $id)
    {
        // dd($type, $name, $id);
        $queryBuilder = DB::table('users')
            ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
            ->leftJoin('pwdpedus', 'pwdpinfos.id', '=', 'pwdpedus.pwdpinfos_id')
            ->leftJoin('pwdpjobs', 'pwdpinfos.id', '=', 'pwdpjobs.pwdpinfos_id')
            ->leftJoin('pwdpjob2s', 'pwdpinfos.id', '=', 'pwdpjob2s.pwdpinfos_id')
            ->leftJoin('pwdpfiles', 'pwdpinfos.id', '=', 'pwdpfiles.pwdpinfos_id')
            ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftJoin('updateddetails', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
            ->leftJoin('mboards', 'mboards.id', '=', 'assessmentreports.aboard')
            ->where('mboards.id', '=', $id)
            ->where('updateddetails.field_name', '=', $type);
        // DD Check condition
        // total
        if ($name == 'total') {
            $queryBuilder =  $queryBuilder;
        } else if ($name == 'webtotal') {
            $queryBuilder =  $queryBuilder->where(function ($query) {
                $query->whereNull('updateddetails.appdata')
                    ->orWhere('updateddetails.appdata', '=', '');
            });
        } else if ($name == 'apptotal') {
            $queryBuilder =  $queryBuilder->where('updateddetails.appdata', '=', '1');
        }
        // approved case
        else if ($name == 'approved') {
            $queryBuilder =  $queryBuilder->where('updateddetails.approval', '=', '1');
        } else if ($name == 'webapproved') {
            $queryBuilder =  $queryBuilder->where('updateddetails.approval', '=', '1')->where(function ($query) {
                $query->whereNull('updateddetails.appdata')
                    ->orWhere('updateddetails.appdata', '=', '');
            });
        } else if ($name == 'appapproved') {
            $queryBuilder =  $queryBuilder->where('updateddetails.approval', '=', '1')->where('updateddetails.appdata', '=', '1');
        }

        // rejected case
        else if ($name == 'rejected') {
            $queryBuilder =  $queryBuilder->where('updateddetails.approval', '=', '0');
        } else if ($name == 'webrejected') {
            $queryBuilder =  $queryBuilder->where('updateddetails.approval', '=', '0')->where(function ($query) {
                $query->whereNull('updateddetails.appdata')
                    ->orWhere('updateddetails.appdata', '=', '');
            });
        } else if ($name == 'apprejected') {
            $queryBuilder =  $queryBuilder->where('updateddetails.approval', '=', '0')->where('updateddetails.appdata', '=', '1');
        }
        // pending case
        else if ($name == 'pending') {
            $queryBuilder =  $queryBuilder->where('updateddetails.approval', '=', '');
        } else if ($name == 'webpending') {
            $queryBuilder =  $queryBuilder->where('updateddetails.approval', '=', '')->where(function ($query) {
                $query->whereNull('updateddetails.appdata')
                    ->orWhere('updateddetails.appdata', '=', '');
            });
        } else if ($name == 'apppending') {
            $queryBuilder =  $queryBuilder->where('updateddetails.approval', '=', '')->where('updateddetails.appdata', '=', '1');
        }
        // field base condition
        if ($type == 'firstname' || $type == 'lastname' || $type == 'relationship' || $type == 'father_spouse_name' || $type == 'gender' || $type == 'cnic' || $type == 'agegroup' || $type == 'dob' || $type == 'paddress' || $type == 'maritalstatus' || $type == 'depfamily' || $type == 'religion' || $type == 'nationality' || $type == 'regdate') {
            $TotalCases = $queryBuilder->select('pwdpinfos.id', 'pwdpinfos.image', 'pwdpinfos.' . $type . ' as field_oldvalue', 'pwdpinfos.cnic', 'assessmentreports.aboard', 'assessmentreports.adistrict', 'updateddetails.field_name', 'updateddetails.field_newvalue');
        }
        if ($type == 'image') {
            $TotalCases = $queryBuilder->select('pwdpinfos.id', 'pwdpinfos.image as image', 'pwdpinfos.' . $type . ' as field_oldvalue', 'pwdpinfos.cnic', 'assessmentreports.aboard', 'assessmentreports.adistrict', 'updateddetails.field_name', 'updateddetails.field_newvalue');
        }

        $TotalCases = $queryBuilder->get();
        if ($type == 'image' || $type == 'phone' || $type == 'ppaddress') {
            $queryBuilderPIA = DB::table('users')
                ->leftJoin('pwdpinfos', 'users.id', '=', 'pwdpinfos.user_id')
                ->leftJoin('pwdpedus', 'pwdpinfos.id', '=', 'pwdpedus.pwdpinfos_id')
                ->leftJoin('pwdpjobs', 'pwdpinfos.id', '=', 'pwdpjobs.pwdpinfos_id')
                ->leftJoin('pwdpjob2s', 'pwdpinfos.id', '=', 'pwdpjob2s.pwdpinfos_id')
                ->leftJoin('pwdpfiles', 'pwdpinfos.id', '=', 'pwdpfiles.pwdpinfos_id')
                ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
                ->leftJoin('mboards', 'mboards.id', '=', 'assessmentreports.aboard')
                ->where('assessmentreports.aboard', '=', $id);

            if ($type == 'image') {
                $queryBuilderPIA =  $queryBuilderPIA->whereNOTNULL('users.appimage')->select('pwdpinfos.id', 'pwdpinfos.image', 'pwdpinfos.' . $type . ' as field_oldvalue', 'pwdpinfos.cnic', 'assessmentreports.aboard', 'assessmentreports.adistrict', 'users.appimage as field_name', 'users.appimage as field_newvalue')->get();
            } else if ($type == 'phone') {
                $queryBuilderPIA =  $queryBuilderPIA->whereNOTNULL('users.appphone')->select('pwdpinfos.id', 'pwdpinfos.image', 'pwdpinfos.' . $type . ' as field_oldvalue', 'pwdpinfos.cnic', 'assessmentreports.aboard', 'assessmentreports.adistrict', 'users.appphone as field_name', 'users.appphone as field_newvalue')->get();
            } else if ($type == 'ppaddress') {
                $queryBuilderPIA =  $queryBuilderPIA->whereNOTNULL('users.apptaddress')->select('pwdpinfos.id', 'pwdpinfos.image', 'pwdpinfos.' . $type . ' as field_oldvalue', 'pwdpinfos.cnic', 'assessmentreports.aboard', 'assessmentreports.adistrict', 'users.apptaddress as field_name', 'users.apptaddress as field_newvalue')->get();
            }

            $mergedTotalCasesResults = $TotalCases->concat($queryBuilderPIA);
            $jsonDecodepwdpinfos = json_decode($mergedTotalCasesResults);
        } else {
            $jsonDecodepwdpinfos = json_decode($TotalCases);
        }

        $dis = bdistrict::select('id', 'name')->get();
        $board = Mboard::select('id', 'name')->get();

        foreach ($jsonDecodepwdpinfos as $dat) {

            foreach ($board as $b) {

                if ($b->id == $dat->aboard) {

                    $dat->aboard = $b->name;
                }
            }
        }

        foreach ($jsonDecodepwdpinfos as $dat) {

            foreach ($dis as $b) {

                if ($b->id == $dat->adistrict) {

                    $dat->adistrict = $b->name;
                }
            }
        }
        // dd($TotalCases);
        return view('Director.updateInfoFieldPwd', compact('jsonDecodepwdpinfos'));
    }
    public function getappuseractivity(Request $request)
    {
        $user_id = $request->user_id;
        $name = $request->date;

        $RegisteredApp = User::where('id', $user_id)->where('appdata', '>=', '1')->where('users.created_at', 'like', $name . '%')->count();
        $user = User::where('id', $user_id)->where('appdata', '>=', '1')->count();

        $loggedin = $pwdpinfos = DB::table('users')
            ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
            ->leftjoin('appointments', 'pwdpinfos.id', '=', 'appointments.pwdpinfos_id')
            ->leftjoin('updateddetails', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
            ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftjoin('reassessments', 'pwdpinfos.id', '=', 'reassessments.pwdpinfos_id')
            ->leftjoin('formdrtcs', 'pwdpinfos.id', '=', 'formdrtcs.pwdpinfos_id')
            ->leftjoin('nashemans', 'pwdpinfos.id', '=', 'nashemans.pwdpinfo_id')
            ->where(function ($query) {
                $query->Where('users.loggedinfrom', 1);
            })
            ->where('users.id', $user_id)
            ->where('users.lastlogin_at', 'like', $name . '%')->distinct('users.id')->count();

        $pwdpinfos = DB::table('users')
            ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
            ->where('users.id', $user_id)
            ->where('pwdpinfos.appdata', '>=', '1')
            ->where('pwdpinfos.created_at', 'like', $name . '%')->count();
        $appointment = DB::table('users')
            ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
            ->leftjoin('appointments', 'pwdpinfos.id', '=', 'appointments.pwdpinfos_id')
            ->where('users.id', $user_id)
            ->where('appointments.appdata', '>=', '1')
            ->where('appointments.created_at', 'like', $name . '%')->count();
        $updateInfo = DB::table('users')
            ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
            ->leftjoin('updateddetails', 'pwdpinfos.id', '=', 'updateddetails.pwdpinfo_id')
            ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->where('updateddetails.appdata', '>=', '1')
            ->where('updateddetails.created_at', 'like', $name . '%')
            ->where('users.id', $user_id)->count();
        $reassessmentsApp = DB::table('users')
            ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
            ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftjoin('reassessments', 'pwdpinfos.id', '=', 'reassessments.pwdpinfos_id')
            ->where('reassessments.appdata', '>=', '1')
            ->where('reassessments.created_at', 'like', $name . '%')
            ->where('users.id', $user_id)->count();
        $drtc = DB::table('users')
            ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
            ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftjoin('formdrtcs', 'pwdpinfos.id', '=', 'formdrtcs.pwdpinfos_id')
            ->where('formdrtcs.appdata', '>=', '1')
            ->where('formdrtcs.created_at', 'like', $name . '%')
            ->where('users.id', $user_id)->count();
        $nasheman = DB::table('users')
            ->leftjoin('pwdpinfos', 'pwdpinfos.user_id', '=', 'users.id')
            ->leftjoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftjoin('nashemans', 'pwdpinfos.id', '=', 'nashemans.pwdpinfo_id')
            ->where('nashemans.appdata', '>=', '1')
            ->where('nashemans.created_at', 'like', $name . '%')
            ->where('users.id', $user_id)->count();

        if ($loggedin == 0) {
            $signin = NULL;
        } else {
            $signin = "SIGNIN ";
        }
        if ($RegisteredApp == 0) {
            $signup = NULL;
        } else {
            $signup = "| SIGNUP";
        }
        if ($pwdpinfos == 0) {
            $pwdinfosapp = NULL;
        } else {
            $pwdinfosapp = "| Registration ";
        }
        if ($appointment == 0) {
            $appointmentpwd = NULL;
        } else {
            $appointmentpwd = "| Appointment ";
        }
        if ($updateInfo == 0) {
            $updateInfopwd = NULL;
        } else {
            $updateInfopwd = "| Update Information ";
        }
        if ($reassessmentsApp == 0) {
            $reassessmentsApppwd = NULL;
        } else {
            $reassessmentsApppwd = "| Reassessment Request ";
        }
        if ($drtc == 0) {
            $drtcpwd = NULL;
        } else {
            $drtcpwd = "| DRTC Request ";
        }
        if ($nasheman == 0) {
            $nashemanpwd = NULL;
        } else {
            $nashemanpwd = "| Reassessment Request ";
        }
        $numericString = "$signin $signup $pwdinfosapp $appointmentpwd $updateInfopwd $reassessmentsApppwd $drtcpwd $nashemanpwd";

        $data['user'] = $numericString;
        return response()->json($data);
    }

    public function editBasicInfo(Pwdpinfo $pwdpinfos, Request $request)
    {
        $user1 = Auth::user()->district;
        $pwdpinfos = DB::select("SELECT id, image, firstname, lastname, cnic, ppaddress, phone
        FROM pwdpinfos WHERE district = $user1
        ");
        // dd($pwdpinfos);

        return view('DD.editBasicInfoPwds', compact('pwdpinfos'));
    }

    public function seditBasicInfo(Request $request)
    {
        $user1 = Auth::user()->district;
        // $search = $request->input('q');

        $pwdpinfos = DB::select("SELECT id, image, firstname, lastname, cnic
        FROM pwdpinfos WHERE district = $user1
        ");
        // dd($pwdpinfos);

        return view('DD.pwdReportIndex', compact('pwdpinfos'));
    }

    // Missing Fields Filled By DD
    public function missingdata(Request $request)
    {
        $user = Auth::user()->id;
        $user_district = Auth::user()->district;
        $boardIds = Mboard::where('bdistrict_id', $user_district)->pluck('id')->toArray();
        if (!empty($boardIds)) {
            $boardIds = implode(',', $boardIds);
        }
        if (auth()->user()->hasRole('DD')) {

            $regbcheck = DB::select("SELECT
                SUM(CASE WHEN assessmentreports.regb != 'THQ' THEN 1 ELSE 0 END) as totaldab,
                SUM(CASE WHEN assessmentreports.regb = 'THQ' THEN 1 ELSE 0 END) as totaltab
                FROM assessmentreports
                WHERE assessmentreports.regn IS NOT NULL");
            // dd($regbcheck);

            $totaldabs = DB::select("SELECT bdistricts.name as dname,mboards.name as bname ,mboards.id as bid,
            COUNT(DISTINCT
            CASE when assessmentreports.regn is null
            AND pwdpinfos.regdate < '2021-10-01'
            THEN pwdpinfos.id END) as priority1,

            COUNT(DISTINCT CASE when  assessmentreports.regn is not null
            and (pwdpinfos.firstname = '' or pwdpinfos.firstname is null
                OR pwdpinfos.cnic = '' OR pwdpinfos.cnic is null
                OR pwdpinfos.qualification = '' OR pwdpinfos.qualification is null
                OR pwdpinfos.phone = '' OR pwdpinfos.phone is null
                OR assessmentreports.fittowork = '' OR assessmentreports.fittowork is null
                OR docforms.natureofd = '' OR docforms.natureofd is null
                OR docforms.typeofd = '' OR docforms.typeofd is null
                OR docforms.causeofd = '' OR docforms.causeofd is null
            )

            and pwdpinfos.id in (select pwdpinfos_id from docforms)
            THEN docforms.id END) as priority2

            FROM users
                LEFT   JOIN pwdpinfos on pwdpinfos.user_id = users.id
                LEFT   JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
                LEFT   JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
                LEFT   JOIN bdistricts on bdistricts.id = users.district
                LEFT   JOIN mboards on mboards.id = users.board
            WHERE '$user_district' = bdistricts.id AND users.board in ($boardIds)
            GROUP by mboards.name order by mboards.id");
            return view('DD.missingField', compact('totaldabs', 'regbcheck'));
        } else {
            return redirect()->back();
        }
    }

    public function missingPriorityOneData(Request $request, $id)
    {
        $user = Auth::user()->id;
        $user_district = Auth::user()->district;
        $board = $id;
        if (auth()->user()->hasRole('DD')) {
            $totaldabs = DB::select("SELECT bdistricts.name as dname, mboards.name as bname ,mboards.id as bid, pwdpinfos.id as pwdpinfos_id, pwdpinfos.firstname as pwdpinfos_firstname, pwdpinfos.lastname as pwdpinfos_lastname, pwdpinfos.cnic as pwdpinfos_cnic, assessmentreports.regnum as pwdpinfos_pcrdp, pwdpinfos.cnic as pwdpinfos_cnic,  pwdpinfos.dob as pwdpinfos_dob, pwdpinfos.qualification as pwdpinfos_qualification, pwdpinfos.phone as pwdpinfos_phone,
                assessmentreports.regn as assessmentreports_regn, assessmentreports.fittowork as assessmentreports_fittowork,
                docforms.natureofd as docforms_natureofd, docforms.typeofd as docforms_typeofd, docforms.causeofd as docforms_causeofd
                FROM users
                    LEFT   JOIN pwdpinfos on pwdpinfos.user_id = users.id
                    LEFT   JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
                    LEFT   JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
                    LEFT   JOIN bdistricts on bdistricts.id = users.district
                    LEFT   JOIN mboards on mboards.id = users.board
                WHERE '$user_district' = bdistricts.id AND users.board = $board
                AND assessmentreports.regn is null
                AND pwdpinfos.regdate < '2021-10-01'
            ");
            foreach ($totaldabs as &$record) {
                $record = json_decode(json_encode($record), true);
                $missingFields = [];
                $fieldsToCheck = [
                    'pwdpinfos_firstname', 'pwdpinfos_lastname', 'pwdpinfos_cnic',
                    'pwdpinfos_dob', 'pwdpinfos_qualification', 'pwdpinfos_phone',
                    'assessmentreports_fittowork', 'assessmentreports_regn',
                    'docforms_natureofd', 'docforms_typeofd', 'docforms_causeofd',
                ];
                foreach ($fieldsToCheck as $field) {
                    if (empty($record[$field]) || is_null($record[$field])) {
                        $missingFields[] = $field;
                    }
                }
                $record['missing_fields'] = $missingFields;
            }
            return view('DD.missingPriorityOne', compact('totaldabs', 'board'));
        } else {
            return redirect()->back();
        }
    }
    public function updateAllMissingFields(Request $request, $id, $board)
    {

        $user = Auth::user()->id;
        $user_district = Auth::user()->district;
        if (auth()->user()->hasRole('DD')) {
            $pwdpinfo = Pwdpinfo::where('id', $id)->first();
            $assessmentreport = Assessmentreport::where('pwdpinfos_id', $id)->first();
            $docform = Docform::where('pwdpinfos_id', $id)->first();
            $results = Pwdpinfo::leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
                ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
                ->select('pwdpinfos.id', 'pwdpinfos.firstname', 'pwdpinfos.cnic as cnic', 'pwdpinfos.qualification', 'pwdpinfos.phone', 'assessmentreports.regn', 'assessmentreports.fittowork', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd')
                ->where('pwdpinfos.id', $id)->first();
            $pwdpinfos = $pwdpinfo;
            $assessmentReports = $results;
            // dd($assessmentReports);
            $docforms = $results;
            // dd($pwdpinfos);
            return view('DD.updateAllMissingData', compact('pwdpinfos', 'pwdpinfo', 'assessmentreport', 'assessmentReports', 'docform', 'docforms', 'id', 'board'));
        } else {
            return redirect()->back();
        }
    }
    public function saveAllMissingData(Request $request, $id)
    {
        $pcrdpno            = 'PCRDP/' . $request->regdt . '/' . $request->regd . '/' . $request->regb . '-PB-' . $request->regn;
        $pwdpinfos          = Pwdpinfo::where('id', $id)->first();
        $users              = User::where('id', $pwdpinfos->user_id)->first();
        $assessmentreports  = Assessmentreport::where('pwdpinfos_id', $id)->first();
        $docforms           = Docform::where('pwdpinfos_id', $id)->first();
        $dd_id              = auth()->user()->id;
        $pwdpinfos_id       = $request->id;
        $ddcheckreq         = DDupdatefield::where('pwdpinfos_id', $pwdpinfos_id)->count();
        if ($ddcheckreq == 0) {
            $ddupdatefield      = new DDupdatefield();
        } else {
            $ddcheckreq         = DDupdatefield::where('pwdpinfos_id', $pwdpinfos_id)->first();
            $ddupdatefield      = DDupdatefield::find($ddcheckreq->id);
        }
        $ddupdatefield->pwdpinfos_id = $pwdpinfos_id;
        $ddupdatefield->dd_id = $dd_id;
        $ddupdatefield->pwdp_firstname = $pwdpinfos->firstname;
        if ($request->firstname == true) {
            $pwdpinfos->update([
                'firstname' => $request->get('firstname'),
            ]);
        }
        $ddupdatefield->pwdp_cnic = $pwdpinfos->cnic;
        if ($request->cnic == true) {
            $users->update([
                'cnic' => $request->get('cnic'),
            ]);
            $pwdpinfos->update([
                'cnic' => $request->get('cnic'),
            ]);
            app(BispPmtService::class)->refreshPwdpinfoPmtScore($pwdpinfos, (string) $request->get('cnic'));
        }
        $ddupdatefield->pwdp_qualification = $pwdpinfos->qualification;
        if ($request->qualification == true) {
            $pwdpinfos->update([
                'qualification' => $request->get('qualification'),
            ]);
        }
        $ddupdatefield->pwdp_phone = $pwdpinfos->phone;
        if ($request->phone == true) {
            $users->update([
                'phoneno' => $request->get('phone'),
            ]);
            $pwdpinfos->update([
                'phone' => $request->get('phone'),
            ]);
        }
        $ddupdatefield->ass_regnum = $pcrdpno;
        if ($pcrdpno == true) {
            $assessmentreports->update([
                'regnum' => $pcrdpno,
                'regb' => $request->regb,
                'regn' => $request->regn,
            ]);
        }
        $ddupdatefield->ass_fittowork = $assessmentreports->fittowork;
        if ($request->fittowork == true) {
            $assessmentreports->update([
                'fittowork' => $request->get('fittowork'),
            ]);
        }
        $ddupdatefield->ass_regnum = $assessmentreports->regnum;
        if ($request->regnum == true) {
            $assessmentreports->update([
                'regnum' => $request->get('regnum'),
            ]);
        }
        $ddupdatefield->doc_reportfile2 = $docforms->reportfile2;
        if ($request->hasFile('reportfile2')) {
            $file = $request->file('reportfile2');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $fileName);
            $docforms->update(['reportfile2' => $fileName]);
        }
        $ddupdatefield->doc_typeofd = $docforms->typeofd;
        if ($request->typeofd == true) {
            $docforms->update([
                'typeofd' => $request->get('typeofd'),
            ]);
        }
        $ddupdatefield->doc_causeofd = $docforms->causeofd;
        if ($request->causeofd == true) {
            $docforms->update([
                'causeofd' => $request->get('causeofd'),
            ]);
        }
        $ddupdatefield->doc_natureofd = $docforms->natureofd;
        if ($request->natureofd == true) {
            $docforms->update([
                'natureofd' => $request->get('natureofd'),
            ]);
        }
        $ddupdatefield->save();
        $board = $request->board;
        return redirect()->route('dd.missingPriorityOne', ['id' => $board]);
    }
    public function missingPriorityTwoData(Request $request, $id)
    {
        $user = Auth::user()->id;
        $user_district = Auth::user()->district;
        $board = $id;
        if (auth()->user()->hasRole('DD')) {
            $totaldabs = DB::select("SELECT bdistricts.name as dname, mboards.name as bname ,mboards.id as bid, pwdpinfos.id as pwdpinfos_id, pwdpinfos.firstname as pwdpinfos_firstname, pwdpinfos.lastname as pwdpinfos_lastname, pwdpinfos.cnic as pwdpinfos_cnic, assessmentreports.regnum as pwdpinfos_pcrdp, pwdpinfos.cnic as pwdpinfos_cnic,  pwdpinfos.dob as pwdpinfos_dob, pwdpinfos.qualification as pwdpinfos_qualification, pwdpinfos.phone as pwdpinfos_phone,
                assessmentreports.regn as assessmentreports_regn, assessmentreports.fittowork as assessmentreports_fittowork,
                docforms.natureofd as docforms_natureofd, docforms.typeofd as docforms_typeofd, docforms.causeofd as docforms_causeofd
                FROM users
                    LEFT   JOIN pwdpinfos on pwdpinfos.user_id = users.id
                    LEFT   JOIN assessmentreports on pwdpinfos.id =  assessmentreports.pwdpinfos_id
                    LEFT   JOIN docforms on docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
                    LEFT   JOIN bdistricts on bdistricts.id = users.district
                    LEFT   JOIN mboards on mboards.id = users.board
                WHERE '$user_district' = bdistricts.id AND users.board = $board
                AND assessmentreports.regn is not null
                and (pwdpinfos.firstname = '' or pwdpinfos.firstname is null
                OR pwdpinfos.cnic = '' OR pwdpinfos.cnic is null
                OR pwdpinfos.qualification = '' OR pwdpinfos.qualification is null
                OR pwdpinfos.phone = '' OR pwdpinfos.phone is null
                OR assessmentreports.fittowork = '' OR assessmentreports.fittowork is null
                OR docforms.natureofd = '' OR docforms.natureofd is null
                OR docforms.typeofd = '' OR docforms.typeofd is null
                OR docforms.causeofd = '' OR docforms.causeofd is null
                )
                and pwdpinfos.id in (select pwdpinfos_id from docforms)
            ");
            foreach ($totaldabs as &$record) {
                $record = json_decode(json_encode($record), true);
                $missingFields = [];
                $fieldsToCheck = [
                    'pwdpinfos_firstname', 'pwdpinfos_lastname', 'pwdpinfos_cnic',
                    'pwdpinfos_dob', 'pwdpinfos_qualification', 'pwdpinfos_phone',
                    'assessmentreports_fittowork', 'assessmentreports_regn',
                    'docforms_natureofd', 'docforms_typeofd', 'docforms_causeofd',
                ];
                foreach ($fieldsToCheck as $field) {
                    if (empty($record[$field]) || is_null($record[$field])) {
                        $missingFields[] = $field;
                    }
                }
                $record['missing_fields'] = $missingFields;
            }
            return view('DD.missingPriorityTwo', compact('totaldabs', 'board'));
        } else {
            return redirect()->back();
        }
    }
    public function updateAllMissingFieldsTwo(Request $request, $id, $board)
    {

        $user = Auth::user()->id;
        $user_district = Auth::user()->district;
        if (auth()->user()->hasRole('DD')) {
            $pwdpinfo = Pwdpinfo::where('id', $id)->first();
            $assessmentreport = Assessmentreport::where('pwdpinfos_id', $id)->first();
            $docform = Docform::where('pwdpinfos_id', $id)->first();
            $results = Pwdpinfo::leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
                ->leftJoin('docforms', 'pwdpinfos.id', '=', 'docforms.pwdpinfos_id')
                ->select('pwdpinfos.id', 'pwdpinfos.firstname', 'pwdpinfos.cnic as cnic', 'pwdpinfos.qualification', 'pwdpinfos.phone', 'assessmentreports.regn', 'assessmentreports.fittowork', 'docforms.natureofd', 'docforms.typeofd', 'docforms.causeofd')
                ->where('pwdpinfos.id', $id)->first();
            $pwdpinfos = $pwdpinfo;
            $assessmentReports = $results;
            // dd($assessmentReports);
            $docforms = $results;
            // dd($pwdpinfos);
            return view('DD.updateAllMissingDataTwo', compact('pwdpinfos', 'pwdpinfo', 'assessmentreport', 'assessmentReports', 'docform', 'docforms', 'id', 'board'));
        } else {
            return redirect()->back();
        }
    }
    public function saveAllMissingDataTwo(Request $request, $id)
    {
        $pwdpinfos          = Pwdpinfo::where('id', $id)->first();
        $users              = User::where('id', $pwdpinfos->user_id)->first();
        $assessmentreports  = Assessmentreport::where('pwdpinfos_id', $id)->first();
        $docforms           = Docform::where('pwdpinfos_id', $id)->first();
        $dd_id              = auth()->user()->id;
        $pwdpinfos_id       = $request->id;
        $ddcheckreq         = DDupdatefield::where('pwdpinfos_id', $pwdpinfos_id)->count();
        if ($ddcheckreq == 0) {
            $ddupdatefield      = new DDupdatefield();
        } else {
            $ddcheckreq         = DDupdatefield::where('pwdpinfos_id', $pwdpinfos_id)->first();
            $ddupdatefield      = DDupdatefield::find($ddcheckreq->id);
        }
        $ddupdatefield->pwdpinfos_id = $pwdpinfos_id;
        $ddupdatefield->dd_id = $dd_id;
        $ddupdatefield->pwdp_firstname = $pwdpinfos->firstname;
        if ($request->firstname == true) {
            $pwdpinfos->update([
                'firstname' => $request->get('firstname'),
            ]);
        }
        $ddupdatefield->pwdp_cnic = $pwdpinfos->cnic;
        if ($request->cnic == true) {
            $users->update([
                'cnic' => $request->get('cnic'),
            ]);
            $pwdpinfos->update([
                'cnic' => $request->get('cnic'),
            ]);
            app(BispPmtService::class)->refreshPwdpinfoPmtScore($pwdpinfos, (string) $request->get('cnic'));
        }
        $ddupdatefield->pwdp_qualification = $pwdpinfos->qualification;
        if ($request->qualification == true) {
            $pwdpinfos->update([
                'qualification' => $request->get('qualification'),
            ]);
        }
        $ddupdatefield->pwdp_phone = $pwdpinfos->phone;
        if ($request->phone == true) {
            $users->update([
                'phoneno' => $request->get('phone'),
            ]);
            $pwdpinfos->update([
                'phone' => $request->get('phone'),
            ]);
        }
        $ddupdatefield->ass_fittowork = $assessmentreports->fittowork;
        if ($request->fittowork == true) {
            $assessmentreports->update([
                'fittowork' => $request->get('fittowork'),
            ]);
        }
        $ddupdatefield->ass_regnum = $assessmentreports->regnum;
        $ddupdatefield->doc_reportfile2 = $docforms->reportfile2;
        if ($request->hasFile('reportfile2')) {
            $file = $request->file('reportfile2');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $fileName);
            $docforms->update(['reportfile2' => $fileName]);
        }
        $ddupdatefield->doc_typeofd = $docforms->typeofd;
        if ($request->typeofd == true) {
            $docforms->update([
                'typeofd' => $request->get('typeofd'),
            ]);
        }
        $ddupdatefield->doc_causeofd = $docforms->causeofd;
        if ($request->causeofd == true) {
            $docforms->update([
                'causeofd' => $request->get('causeofd'),
            ]);
        }
        $ddupdatefield->doc_natureofd = $docforms->natureofd;
        if ($request->natureofd == true) {
            $docforms->update([
                'natureofd' => $request->get('natureofd'),
            ]);
        }
        $ddupdatefield->save();
        $board = $request->board;
        return redirect()->route('dd.missingPriorityTwo', ['id' => $board]);
    }
    public function showUpdatedData(Request $request, $offset)
    {
        if (auth()->user()->hasRole('Directorpcrdp')) {
            $showInfo = DB::select("SELECT
                        pwdpinfos.firstname,
                        pwdpinfos.lastname,
                        pwdpinfos.cnic,
                        pwdpinfos.relationship,
                        pwdpinfos.father_spouse_name,
                        pwdpinfos.phone,
                        pwdpinfos.paddress,
                        pwdpinfos.ppaddress,
                        pwdpinfos.gender,
                        pwdpinfos.religion,
                        pwdpinfos.agegroup,
                        docforms.typeofd,
                        assessmentreports.fittowork,
                        assessmentreports.regnum,
                        assessmentreports.pmtscore,
                        assessmentreports.adistrict,
                        assessmentreports.adate
                        FROM pwdpinfos
                        LEFT JOIN (
                            SELECT regnum, fittowork, pmtscore, pwdpinfos_id, adistrict, adate
                            FROM assessmentreports
                            WHERE regnum IS NOT NULL
                            AND pmtscore IS NOT NULL
                            AND fittowork IS NOT NULL

                        ) AS assessmentreports ON pwdpinfos.id = assessmentreports.pwdpinfos_id
                        LEFT JOIN docforms ON pwdpinfos.id = docforms.pwdpinfos_id
                        WHERE pwdpinfos.phone REGEXP '^[[:alnum:]]{10,11}$'
                        AND pwdpinfos.gender IN ('Male', 'Female', 'Transgender')
                        AND pwdpinfos.religion IN ('Muslim', 'Christian', 'Non-Muslim')
                        AND pwdpinfos.phone NOT LIKE '030000%'
                        AND pwdpinfos.phone NOT LIKE '0300123%'
                        AND pwdpinfos.phone NOT LIKE '3000000%'
                        AND pwdpinfos.phone NOT LIKE '0312345%'
                        AND pwdpinfos.phone NOT LIKE '0311111%'
                        AND pwdpinfos.phone NOT LIKE '111111111%'
                        AND pwdpinfos.phone NOT LIKE '%2222'
                        AND pwdpinfos.phone NOT LIKE '%3333'
                        AND pwdpinfos.phone NOT LIKE '%4444'
                        AND pwdpinfos.phone NOT LIKE '%5555'
                        AND pwdpinfos.phone NOT LIKE '%6666'
                        AND pwdpinfos.phone NOT LIKE '%7777'
                        AND pwdpinfos.phone NOT LIKE '%8888'
                        AND pwdpinfos.phone NOT LIKE '%9999'
                        AND pwdpinfos.phone NOT LIKE '%0000'
                        AND pwdpinfos.relationship IN ('Father_Name', 'Spouse_Name')
                        AND assessmentreports.regnum NOT LIKE 'THQ'
                        AND NOT EXISTS (
                            SELECT 1
                            FROM assessmentreports ar2
                            WHERE ar2.regnum = assessmentreports.regnum
                            AND ar2.pwdpinfos_id != assessmentreports.pwdpinfos_id
                        )
                        LIMIT 10 OFFSET $offset
                        ;");
            $district = DB::select('SELECT bdistricts.id, bdistricts.name FROM bdistricts');
            $typeofd  = DB::select('SELECT types.id, types.name FROM types');

            foreach ($showInfo as $info) {
                foreach ($district as $dis) {
                    if ($info->adistrict == $dis->id) {
                        $info->adistrict = $dis->name;
                    }
                }
            }
            foreach ($showInfo as $info) {
                foreach ($typeofd as $type) {
                    if ($info->typeofd == $type->id) {
                        $info->typeofd = $type->name;
                    }
                }
                foreach ($showInfo as $info) {
                    if ($info->fittowork == null) {
                        $info->fittowork = 'Not Defined';
                    }
                    if ($info->lastname == null) {
                        $info->lastname = '';
                    }
                }
            }
            if ($request->ajax()) {

                return response()->json(['showInfo' => $showInfo], 200);
            } else {

                return view('Director.UpdatedPWD', compact('showInfo'));
            }
        }
    }

    public function pwdsWithoutPMTScore()
    {
        $user_district = auth()->user()->district;

        $pwds = DB::table('pwdpinfos')
        ->join('assessmentreports', 'assessmentreports.pwdpinfos_id', '=', 'pwdpinfos.id')
        ->join('bdistricts', 'bdistricts.id', '=', 'assessmentreports.adistrict')
        ->select(
            'pwdpinfos.firstname',
            'pwdpinfos.lastname',
            'pwdpinfos.father_spouse_name',
            'pwdpinfos.cnic',
            'pwdpinfos.gender',
            'pwdpinfos.phone',
            'bdistricts.name as district'
            )
            ->where('adistrict', $user_district)
            ->where('pwdpinfos.pmtscore', 'like', 'Cnic does not exits')
            ->whereNotNull('assessmentreports.regn')
            ->where('assessmentreports.regdep', 'like', 'D%')
            ->where('assessmentreports.fittowork', 'like', 'N%')
            ->orderBy('bdistricts.name')
            ->get();

        $count = $pwds->count();

        return view('DD.pwdsWithoutPMT', [
            'pwds' => $pwds,
            'count' => $count
        ]);
    }

    public function verifiedPwds()
    {
        $user_district = auth()->user()->district;

        $verifiedPwds = DB::table('pwdpinfos')
            ->leftJoin('himmatcards', 'pwdpinfos.id', '=', 'himmatcards.pwdpinfos_id')
            ->leftJoin('fund_transactions', 'pwdpinfos.id', '=', 'fund_transactions.pwdpinfos_id')
            ->leftJoin('hc_accounts', 'pwdpinfos.id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftJoin('hcbop_topups', 'pwdpinfos.id', '=', 'hcbop_topups.pwdpinfos_id')
            ->leftJoin('hcbop_registrations', 'pwdpinfos.id', '=', 'hcbop_registrations.pwdpinfos_id')
            ->leftJoin('assessmentreports', 'pwdpinfos.id', '=', 'assessmentreports.pwdpinfos_id')
            ->leftJoin('hcbop_stats', 'pwdpinfos.id', '=', 'hcbop_stats.pwdpinfos_id')

            ->select(
                DB::raw('CONCAT(pwdpinfos.firstname, " ", pwdpinfos.lastname) as name'),
                'pwdpinfos.father_spouse_name',
                'pwdpinfos.cnic',
                'pwdpinfos.phone',
                DB::raw('CASE WHEN himmatcards.verified = "approved" THEN "Yes" ELSE "No"  END as DD_approved'),
                DB::raw('CASE WHEN fund_transactions.pwdpinfos_id IS NOT NULL THEN "Yes" ELSE "No" END as Irfan_approved'),
                DB::raw('CASE WHEN hc_accounts.account_no IS NOT NULL THEN "Yes" ELSE "No" END as account_create'),
                DB::raw('CASE WHEN hcbop_registrations.block_bop IS NOT NULL THEN "Yes" ELSE "No" END as block_bop'),
                DB::raw('CASE WHEN hcbop_topups.director_verification = 1 AND hcbop_stats.topup = 1 AND hcbop_topups.soft_del IS NULL THEN "Yes" ELSE "No" END as topup_forward'),
                DB::raw('CASE WHEN hc_accounts.bvs = "Yes" THEN "Yes" ELSE "No" END as BVS')
            )
            ->where('pwdpinfos.district', $user_district)
            ->where('assessmentreports.regdep', 'like', 'D%')
            ->where('assessmentreports.fittowork', 'No')
            ->where('pwdpinfos.pmtscore', '<=', 45)
            ->whereNull('hcbop_registrations.soft_del')
            ->get();

        $totalVerified = $verifiedPwds->count();

        return view('DD.verifiedpwds', compact('verifiedPwds', 'totalVerified'));
    }

    
}