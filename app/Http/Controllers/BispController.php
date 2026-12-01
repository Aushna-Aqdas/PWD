<?php

namespace App\Http\Controllers;
use DB;
use Illuminate\Http\Request;

class BispController extends Controller
{
    public function bispDashboard()
    {
        return view('BISP.bispdashboard');
    }

    public function pwdsWithoutPMT(Request $request)
    {
        ini_set('max_execution_time', 10000);
        $countResult = DB::select("
            SELECT COUNT(pwdpinfos.id) as count
            FROM pwdpinfos
            INNER JOIN assessmentreports ON assessmentreports.pwdpinfos_id = pwdpinfos.id
            INNER JOIN docforms ON docforms.pwdpinfos_id = pwdpinfos.id
            INNER JOIN users ON users.id = pwdpinfos.user_id
            WHERE pwdpinfos.pmtscore LIKE 'Cnic does not exits'
            AND regn IS NOT NULL
            AND pwdpinfos.pmtscore IS NOT NULL
            AND pwdpinfos.pmtscore != '0'
        ");

        $count = $countResult[0]->count;
        $district   = DB::select('SELECT * FROM bdistricts');

        $results = DB::select("
            SELECT pwdpinfos.district as district,
                   users.name as name,
                   pwdpinfos.cnic as cnic,
                   pwdpinfos.phone as phone
            FROM pwdpinfos
            INNER JOIN assessmentreports ON assessmentreports.pwdpinfos_id = pwdpinfos.id
            INNER JOIN docforms ON docforms.pwdpinfos_id = pwdpinfos.id
            INNER JOIN users ON users.id = pwdpinfos.user_id
            WHERE pwdpinfos.pmtscore LIKE 'Cnic does not exits'
            AND regn IS NOT NULL
            AND pwdpinfos.pmtscore IS NOT NULL
            AND pwdpinfos.pmtscore != '0'
        ");

        foreach ($results as $dat) {
            foreach ($district as $b) {
                if ($b->id == $dat->district) {
                    $dat->district = $b->name;
                }
            }
        }

        return view('BISP.pwdsWithoutPMT', compact('results', 'count'));
    }
}
