<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LabourController extends Controller
{
    public function labour(Request $request, $district){
        
        $labour = DB::select("SELECT mboards.id as mid, bdistricts.name as dname, mboards.name as mname,
                count(case when swofficerverified is not null then assessmentreports.id end) as total,
                count(case when swofficerverified is not null and vocationalmverified is null then assessmentreports.id end) as pending,
                count(case when vocationalmverified = 'Yes' then assessmentreports.id end) as Verified,
                count(case when vocationalmverified = 'No' then assessmentreports.id end) as 'Not Verified',
                assessmentreports.adistrict as district  
                FROM assessmentreports
                LEFT JOIN mboards ON mboards.id = assessmentreports.aboard
                LEFT JOIN bdistricts ON bdistricts.id = assessmentreports.adistrict
                GROUP BY mboards.name, mboards.id, assessmentreports.adistrict  
                ORDER BY bdistricts.id
            ");
       $flatData = array_values($labour);
        $filtered = array_filter($flatData, function ($item) use ($district) {
            return $item->district == $district;  
        });

        return response()->json([
            'labour' => array_values($filtered),  
            'status' => true
        ], 200);
    }
}