<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DpmisheatmapController extends Controller
{
    /** GET /dpmis-heatmap */
    public function index()
    {
        return view('dpmis_heatmap');
    }

    /** GET /dpmis-heatmap/data */
    public function getDistrictCounts()
    {
        try {
            $rows = DB::select("
              SELECT
                    bd.id   AS district_id,
                    bd.name AS district,

                     COUNT(DISTINCT (CASE
                WHEN
                    ((assessmentreports.regn IS NOT NULL)
                        AND (assessmentreports.regdep LIKE 'D%')
                        AND docforms.pwdpinfos_id IN (SELECT 
                            assessmentreports.pwdpinfos_id
                        FROM
                            assessmentreports))
                THEN
                    assessmentreports.pwdpinfos_id
            END)) AS certified,

                COUNT((CASE
                            WHEN
                                (appointments.pwdpinfos_id NOT IN (SELECT 
                                        assessmentreports.pwdpinfos_id
                                    FROM
                                        assessmentreports)
                                    AND (appointments.ddate > NOW())
                                    AND (users.softdel IS NULL))
                            THEN
                                pwdpinfos.id
                        END)) AS future_appointment,
                        COUNT((CASE
                            WHEN
                                ((assessmentreports.regn IS NULL)
                                    AND (users.softdel IS NULL))
                            THEN
                                assessmentreports.pwdpinfos_id
                        END)) AS pending_not_certified,
                        COUNT((CASE
                            WHEN
                                (appointments.pwdpinfos_id NOT IN (SELECT 
                                        assessmentreports.pwdpinfos_id
                                    FROM
                                        assessmentreports)
                                    AND (appointments.ddate < NOW())
                                    AND (users.softdel IS NULL))
                            THEN
                                pwdpinfos.id
                        END)) AS expire_appointment,
                        COUNT((CASE
                            WHEN
                                (pwdpinfos.id NOT IN (SELECT 
                                        appointments.pwdpinfos_id
                                    FROM
                                        appointments)
                                    AND pwdpinfos.id NOT IN (SELECT 
                                        docforms.pwdpinfos_id
                                    FROM
                                        docforms)
                                    AND pwdpinfos.id NOT IN (SELECT 
                                        assessmentreports.pwdpinfos_id
                                    FROM
                                        assessmentreports)
                                    AND (users.softdel IS NULL)
                                    AND (pwdpinfos.created_at < (CURDATE() - INTERVAL 3 MONTH)))
                            THEN
                                pwdpinfos.id
                        END)) AS only_in_infos

                FROM pwdpinfos
                LEFT JOIN appointments      ON appointments.pwdpinfos_id = pwdpinfos.id
                LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = pwdpinfos.id
                LEFT JOIN docforms          ON docforms.pwdpinfos_id = pwdpinfos.id
                JOIN users                  ON users.id = pwdpinfos.user_id
                JOIN bdistricts bd          ON bd.id = pwdpinfos.district
                  AND bd.province_id = 1
                  AND bd.name IS NOT NULL
                  AND bd.name != ''
                GROUP BY bd.id, bd.name
                ORDER BY bd.name
            ");

            [$processedData, $summary] = $this->processRows($rows, 'district');

            return response()->json([
                'success' => true,
                'data'    => $processedData,
                'summary' => $summary,
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in DPMIS getDistrictCounts: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error fetching data: ' . $e->getMessage(),
            ], 500);
        }
    }

    /** GET /dpmis-district/{district} (server-rendered page) */
    public function districtView($name)
    {
        $districtName = urldecode($name);

        $district = DB::table('bdistricts')
            ->where('name', $districtName)
            ->where('province_id', 1)
            ->first();

        if (!$district) {
            abort(404, 'District not found');
        }

        // Quick total for the server-rendered header card
        $totalRow = DB::selectOne("
            SELECT COUNT(DISTINCT pwdpinfos.id) AS total
            FROM pwdpinfos
            JOIN users ON users.id = pwdpinfos.user_id
            WHERE pwdpinfos.district = ?
              AND users.softdel IS NULL
        ", [$district->id]);

        return view('dpmis_district', [
            'district'       => $districtName,
            'district_total' => $totalRow->total ?? 0,
        ]);
    }

    /** GET /dpmis-district/{district}/tehsils */
    public function getTehsilCounts($name)
    {
        $districtName = urldecode($name);

        try {
            $rows = DB::select("
                SELECT
                    bd.id   AS district,
                    bd.name AS district,
                    bt.id   AS tehsil_id,
                    bt.name AS tehsil,

                     COUNT(DISTINCT (CASE
                WHEN
                    ((assessmentreports.regn IS NOT NULL)
                        AND (assessmentreports.regdep LIKE 'D%')
                        AND docforms.pwdpinfos_id IN (SELECT 
                            assessmentreports.pwdpinfos_id
                        FROM
                            assessmentreports))
                THEN
                    assessmentreports.pwdpinfos_id
            END)) AS certified,

                COUNT((CASE
                            WHEN
                                (appointments.pwdpinfos_id NOT IN (SELECT 
                                        assessmentreports.pwdpinfos_id
                                    FROM
                                        assessmentreports)
                                    AND (appointments.ddate > NOW())
                                    AND (users.softdel IS NULL))
                            THEN
                                pwdpinfos.id
                        END)) AS future_appointment,
                        COUNT((CASE
                            WHEN
                                ((assessmentreports.regn IS NULL)
                                    AND (users.softdel IS NULL))
                            THEN
                                assessmentreports.pwdpinfos_id
                        END)) AS pending_not_certified,
                        COUNT((CASE
                            WHEN
                                (appointments.pwdpinfos_id NOT IN (SELECT 
                                        assessmentreports.pwdpinfos_id
                                    FROM
                                        assessmentreports)
                                    AND (appointments.ddate < NOW())
                                    AND (users.softdel IS NULL))
                            THEN
                                pwdpinfos.id
                        END)) AS expire_appointment,
                        COUNT((CASE
                            WHEN
                                (pwdpinfos.id NOT IN (SELECT 
                                        appointments.pwdpinfos_id
                                    FROM
                                        appointments)
                                    AND pwdpinfos.id NOT IN (SELECT 
                                        docforms.pwdpinfos_id
                                    FROM
                                        docforms)
                                    AND pwdpinfos.id NOT IN (SELECT 
                                        assessmentreports.pwdpinfos_id
                                    FROM
                                        assessmentreports)
                                    AND (users.softdel IS NULL)
                                    AND (pwdpinfos.created_at < (CURDATE() - INTERVAL 3 MONTH)))
                            THEN
                                pwdpinfos.id
                        END)) AS only_in_infos

                FROM pwdpinfos
                LEFT JOIN appointments      ON appointments.pwdpinfos_id = pwdpinfos.id
                LEFT JOIN assessmentreports ON assessmentreports.pwdpinfos_id = pwdpinfos.id
                LEFT JOIN docforms          ON docforms.pwdpinfos_id = pwdpinfos.id
                JOIN users                  ON users.id = pwdpinfos.user_id
                JOIN bdistricts bd          ON bd.id = pwdpinfos.district
                JOIN btehsils   bt          ON bt.id = pwdpinfos.tehsil AND bt.bdistricts_id = bd.id
                  AND bd.province_id = 1
                  AND bd.name = ?
                GROUP BY bd.id, bd.name, bt.id, bt.name
                ORDER BY bt.name
            ", [$districtName]);

            if (empty($rows)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No data found for this district',
                ]);
            }

            [$processedData, $summary] = $this->processRows($rows, 'tehsil');
            $summary['total_tehsils'] = count($processedData);

            return response()->json([
                'success' => true,
                'data'    => $processedData,
                'summary' => $summary,
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in DPMIS getTehsilCounts: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error fetching data: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Shared: compute total / in_process / certified / rate from raw rows,
     * plus a summary block, for either district or tehsil level.
     */
    private function processRows(array $rows, string $level): array
    {
        $processedData = [];
        $summary = [
            'totalOverall'  => 0,
            'totalInProcess'=> 0,
            'totalCertified'=> 0,
        ];

        foreach ($rows as $row) {
            $inProcess = $row->future_appointment
                       + $row->pending_not_certified
                       + $row->expire_appointment
                       + $row->only_in_infos;

            $certified = (int) $row->certified;
            $total = $inProcess + $certified;

            $entry = [
                'district'                 => $row->district,
                'total'                    => $total,
                'in_process'               => $inProcess,
                'certified'                => $certified,
                'distribution_percentage'  => $total > 0 ? round(($certified / $total) * 100, 1) : 0,
            ];

            if ($level === 'tehsil') {
                $entry['tehsil'] = $row->tehsil;
            }

            $processedData[] = $entry;

            $summary['totalOverall']   += $total;
            $summary['totalInProcess'] += $inProcess;
            $summary['totalCertified'] += $certified;
        }

        $summary['overall_certification_rate'] = $summary['totalOverall'] > 0
            ? round(($summary['totalCertified'] / $summary['totalOverall']) * 100, 1)
            : 0;

        return [$processedData, $summary];
    }
}