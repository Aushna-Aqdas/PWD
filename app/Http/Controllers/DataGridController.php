<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DataGridController extends Controller
{
    //
    public function ShowDataGrid()
    {
        $data = DB::select('SELECT * FROM bdistricts');
        return view('DataGrid' , ['data' => $data]);
    }
}
