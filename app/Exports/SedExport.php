<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SedExport implements FromQuery, WithHeadings
{
    protected $search;

    public function __construct($search = null)
    {
        $this->search = $search;
    }

    public function query()
    {
        $query = DB::table('himmatcards as hc')
            ->leftJoin('pwdpinfos as p', 'p.id', '=', 'hc.pwdpinfos_id')
            ->leftJoin('schools as s', 's.emis_code', '=', 'hc.emis_code')
            ->leftJoin('bdistricts as d', 'd.id', '=', 'p.district')
            ->leftJoin('btehsils as t', 't.id', '=', 'p.tehsil')
            ->where('hc.sed', '2')
            ->select([
                'p.firstname',
                'p.lastname',
                'p.cnic',
                'p.father_spouse_name',
                'p.phone as phone_no',
                's.school_name',
                'd.name as district',
                't.name as tehsil',
            ])
            ->orderBy('s.school_name')
            ->orderBy('hc.id');

        if ($this->search !== null && $this->search !== '') {
            $term = $this->search;
            $query->where(function ($q) use ($term) {
                $q->where('p.cnic', 'like', "%{$term}%")
                    ->orWhere('p.firstname', 'like', "%{$term}%")
                    ->orWhere('p.lastname', 'like', "%{$term}%")
                    ->orWhere('p.phone', 'like', "%{$term}%")
                    ->orWhere('s.school_name', 'like', "%{$term}%");
            });
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'First Name',
            'Last Name',
            'CNIC',
            'Father/Spouse',
            'Phone',
            'School',
            'District',
            'Tehsil',
        ];
    }
}
