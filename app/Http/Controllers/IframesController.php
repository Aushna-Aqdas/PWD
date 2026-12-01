<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class IframesController extends Controller
{
    public function statsPie()
    {
        /* ---------- 1. Certified vs Non-Certified ---------- */
        $certified = DB::table('assessmentreports')
                       ->whereNotNull('regnum')
                       ->count('pwdpinfos_id');

        $total = DB::table('assessmentreports')->count('pwdpinfos_id');
        $nonCertified = $total - $certified;

        $certifiedData = [
            'labels' => ['Certified', 'Non-Certified'],
            'data'   => [$certified, $nonCertified],
            'colors' => ['#0E3E65', '#FF6384'], // Deep Blue, Red
        ];

        /* ---------- 2. Gender Distribution (Certified + Work-Eligible) ---------- */
        $genderRows = DB::table('assessmentreports AS a')
            ->join('pwdpinfos AS p', 'p.id', '=', 'a.pwdpinfos_id')
            ->whereNotNull('a.regnum')
            ->whereNotNull('a.regn')
            ->where('a.regdep', 'LIKE', 'd%')
            ->selectRaw("
                SUM(CASE WHEN UPPER(p.gender) LIKE 'M%' THEN 1 ELSE 0 END) AS male_count,
                SUM(CASE WHEN UPPER(p.gender) LIKE 'F%' THEN 1 ELSE 0 END) AS female_count,
                SUM(CASE WHEN UPPER(p.gender) LIKE 'TRANS%' THEN 1 ELSE 0 END) AS trans_count,
                COUNT(*) - (
                    SUM(CASE WHEN UPPER(p.gender) LIKE 'M%' THEN 1 ELSE 0 END) +
                    SUM(CASE WHEN UPPER(p.gender) LIKE 'F%' THEN 1 ELSE 0 END) +
                    SUM(CASE WHEN UPPER(p.gender) LIKE 'TRANS%' THEN 1 ELSE 0 END)
                ) AS other_count
            ")
            ->first();

        $genderChart = [
            'labels' => ['Male', 'Female', 'Transgender', 'Others'],
            'data'   => [
                $genderRows->male_count ?? 0,
                $genderRows->female_count ?? 0,
                $genderRows->trans_count ?? 0,
                $genderRows->other_count ?? 0
            ],
            'colors' => ['#4BC0C0', '#FF6384', '#FFCE56', '#9966FF'], // Teal, Pink, Yellow, Purple
        ];

        /* ---------- 3. Work Status (Fit to Work) ---------- */
        $workStatus = DB::table('assessmentreports')
            ->whereNotNull('regnum')
            ->whereNotNull('regn')
            ->where('regdep', 'LIKE', 'd%')
            ->selectRaw("
                COUNT(CASE WHEN UPPER(fittowork) = 'YES' THEN 1 END) AS yes_count,
                COUNT(CASE WHEN UPPER(fittowork) = 'NO' THEN 1 END) AS no_count,
                COUNT(CASE WHEN fittowork IS NULL OR UPPER(fittowork) NOT IN ('YES', 'NO') THEN 1 END) AS not_defined_count
            ")
            ->first();

        $workChart = [
            'labels' => ['Fit to Work', 'Not Fit', 'Not Defined'],
            'data'   => [
                $workStatus->yes_count ?? 0,
                $workStatus->no_count ?? 0,
                $workStatus->not_defined_count ?? 0
            ],
            'colors' => ['#4CAF50', '#F44336', '#9E9E9E'], // Green, Red, Gray
        ];

        return view('iframe.statsandpie', compact('certifiedData', 'genderChart', 'workChart'));
    }
}
