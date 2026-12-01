<?php
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
 
class HeatmapController extends Controller
{
    public function index()
    {
        $row = DB::selectOne("
            SELECT COUNT(DISTINCT CASE
                WHEN assessmentreports.fittowork = 'No'
                  AND assessmentreports.regn IS NOT NULL
                  AND assessmentreports.regdep LIKE 'D%'
                  AND docforms.pwdpinfos_id IN (
                      SELECT assessmentreports.pwdpinfos_id FROM assessmentreports
                  )
                THEN assessmentreports.pwdpinfos_id
            END) AS total_no
            FROM assessmentreports
            JOIN docforms ON docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
        ");

        $total_no = $row->total_no ?? 0;

        return view('heatmap', compact('total_no'));
    }
 
    public function getDistrictCounts()
    {
        try {
            $results = DB::select("
          WITH batch1_valid_accounts AS (
                SELECT 
                    accounts.id AS hc_account_id,
                    accounts.pwdpinfos_id,
                    accounts.district,
                    accounts.tehsil,
                    accounts.account_no
                FROM hc_accounts accounts
                JOIN hcbop_registrations hbr 
                    ON accounts.pwdpinfos_id = hbr.pwdpinfos_id
                WHERE accounts.batch_no = 'Batch-1'
                AND (hbr.temp_block IS NULL OR hbr.temp_block <> 'Blocked Debit')
            ),
            batch1_debits AS (
                SELECT 
                    t.Accountnumber,
                    MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_entry_date
                FROM pwd.account_transactions t
                WHERE t.transactiontype = 'debit'
                AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') 
                    BETWEEN '2024-09-01 00:00:00' AND '2025-01-01 00:00:00'
                GROUP BY t.Accountnumber
            ),
            batch2_valid_accounts AS (
                SELECT ha.account_no, ha.pwdpinfos_id, ha.district, ha.tehsil
                FROM hc_accounts ha
                JOIN hcboptrans_responses htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
                WHERE ha.batch_no = 'Batch-2'
                AND htr.created_at >= '2024-08-01 00:00:00'
                AND htr.responseCode = '200'
                AND ha.pwdpinfos_id IN (
                    SELECT pwdpinfos_id FROM hcbop_topups 
                    WHERE verification_date IS NOT NULL AND soft_del IS NULL
                )
                AND ha.registrations_id NOT IN (
                    SELECT id FROM hcbop_registrations 
                    WHERE temp_block LIKE 'Blocked Debit%'
                )
            ),
            batch2_debits AS (
                SELECT
                    t.Accountnumber,
                    MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_entry_date
                FROM pwd.account_transactions t
                WHERE t.transactiontype = 'debit'
                GROUP BY t.Accountnumber
            ),
            batch3_valid_accounts AS (
                SELECT ha.account_no, ha.pwdpinfos_id, ha.district, ha.tehsil
                FROM hc_accounts ha
                JOIN hcboptrans_responses htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
                WHERE ha.batch_no = 'Batch-3'
                AND htr.created_at >= '2024-09-30 00:00:00'
                AND htr.responseCode = '200'
                AND ha.pwdpinfos_id IN (
                    SELECT pwdpinfos_id FROM hcbop_topups 
                    WHERE verification_date IS NOT NULL AND soft_del IS NULL
                )
                AND ha.registrations_id NOT IN (
                    SELECT id FROM hcbop_registrations 
                    WHERE temp_block LIKE 'Blocked Debit%'
                )
            ),
            batch3_debits AS (
                SELECT
                    t.Accountnumber,
                    MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_entry_date
                FROM pwd.account_transactions t
                WHERE t.transactiontype = 'debit'
                AND (transaction_code != 'BLB' OR transaction_code IS NULL) 
                AND NOT EXISTS (
                        SELECT 1 FROM decredits_by_BLB d
                        WHERE d.Referenceno = t.Referenceno
                        AND d.adate = t.adate
                )
                GROUP BY t.Accountnumber
            ),
            -- ===================== BATCH-3-B =====================
            batch3b_valid_accounts AS (
                SELECT ha.account_no, ha.pwdpinfos_id, ha.district, ha.tehsil
                FROM hc_accounts ha
                JOIN hcboptrans_responses htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
                WHERE ha.batch_no = 'Batch-3-B'
                AND htr.created_at >= '2026-01-01 00:00:00'
                AND htr.responseCode = '200'
                AND ha.pwdpinfos_id IN (
                    SELECT pwdpinfos_id FROM hcbop_topups 
                    WHERE verification_date IS NOT NULL AND soft_del IS NULL
                )
                AND ha.registrations_id NOT IN (
                    SELECT id FROM hcbop_registrations 
                    WHERE temp_block LIKE 'Blocked Debit%'
                )
            ),
            batch3b_debits AS (
                SELECT
                    t.Accountnumber,
                    MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_entry_date
                FROM pwd.account_transactions t
                WHERE t.transactiontype = 'debit'
                AND (transaction_code != 'BLB' OR transaction_code IS NULL) 
                AND NOT EXISTS (
                        SELECT 1 FROM decredits_by_BLB d
                        WHERE d.Referenceno = t.Referenceno
                        AND d.adate = t.adate
                )
                GROUP BY t.Accountnumber
            ),
            -- ======================================================
            combined_data AS (
                SELECT b1.district, b1.pwdpinfos_id
                FROM pwd.account_transactions t
                JOIN batch1_debits d1 
                ON t.Accountnumber = d1.Accountnumber 
                AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = d1.last_entry_date
                JOIN batch1_valid_accounts b1 
                ON t.hc_account_id = b1.hc_account_id
                WHERE t.transactiontype = 'debit'

                UNION ALL

                SELECT b2.district, b2.pwdpinfos_id
                FROM pwd.account_transactions t
                JOIN batch2_debits d2 
                ON t.Accountnumber = d2.Accountnumber 
                AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = d2.last_entry_date
                JOIN batch2_valid_accounts b2 
                ON t.Accountnumber = b2.account_no
                WHERE t.transactiontype = 'debit'

                UNION ALL

                SELECT b3.district, b3.pwdpinfos_id
                FROM pwd.account_transactions t
                JOIN batch3_debits d3
                ON t.Accountnumber = d3.Accountnumber 
                AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = d3.last_entry_date
                JOIN batch3_valid_accounts b3 
                ON t.Accountnumber = b3.account_no
                WHERE t.transactiontype = 'debit'
                AND (transaction_code != 'BLB' OR transaction_code IS NULL) 
                AND NOT EXISTS (
                        SELECT 1 FROM decredits_by_BLB d
                        WHERE d.Referenceno = t.Referenceno
                        AND d.adate = t.adate
                )

                UNION ALL

                SELECT b3b.district, b3b.pwdpinfos_id
                FROM pwd.account_transactions t
                JOIN batch3b_debits d3b
                ON t.Accountnumber = d3b.Accountnumber 
                AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = d3b.last_entry_date
                JOIN batch3b_valid_accounts b3b 
                ON t.Accountnumber = b3b.account_no
                WHERE t.transactiontype = 'debit'
                AND (transaction_code != 'BLB' OR transaction_code IS NULL) 
                AND NOT EXISTS (
                        SELECT 1 FROM decredits_by_BLB d
                        WHERE d.Referenceno = t.Referenceno
                        AND d.adate = t.adate
                )
            ),
            distributed_final AS (
                SELECT
                    district,
                    COUNT(DISTINCT pwdpinfos_id) AS distributed_count
                FROM combined_data
                GROUP BY district
            ),
            not_fit_to_work AS (
                SELECT 
                    adistrict AS district_id,
                    COUNT(DISTINCT CASE
                        WHEN ar.fittowork = 'No'
                        AND ar.regn IS NOT NULL
                        AND ar.regdep LIKE 'D%'
                        AND df.pwdpinfos_id IS NOT NULL
                        THEN ar.pwdpinfos_id
                    END) AS total_no
                FROM assessmentreports ar
                JOIN docforms df ON df.pwdpinfos_id = ar.pwdpinfos_id
                LEFT JOIN bdistricts bd ON bd.id = ar.adistrict
                WHERE bd.province_id = 1
                AND bd.name IS NOT NULL
                AND bd.name != ''
                AND bd.id NOT IN (41)
                GROUP BY adistrict
                HAVING COUNT(DISTINCT CASE
                    WHEN ar.fittowork = 'No'
                    AND ar.regn IS NOT NULL
                    AND ar.regdep LIKE 'D%'
                    AND df.pwdpinfos_id IS NOT NULL
                    THEN ar.pwdpinfos_id
                END) > 0
            ),
            district_data AS (
                SELECT
                    bd.name AS district,
                    COUNT(CASE 
                        WHEN hv.verification_status = 'Verified' AND himmatcards.soft_del IS NULL
                        THEN hv.pwdpinfos_id 
                    END) AS verified_count,

                    COUNT(CASE 
                        WHEN a.account_no IS NOT NULL AND f.pwdpinfos_id IS NOT NULL 
                        THEN a.account_no 
                    END) AS Open_account,

                    COALESCE(nftw.total_no, 0) AS not_fit_to_work_count,
                    COALESCE(df.distributed_count, 0) AS distributed_count

                FROM himmatcards
                LEFT JOIN hc_accounts AS a ON himmatcards.pwdpinfos_id = a.pwdpinfos_id
                LEFT JOIN hc_verifier AS hv ON hv.pwdpinfos_id = himmatcards.pwdpinfos_id
                LEFT JOIN bdistricts AS bd ON bd.id = hv.district
                LEFT JOIN (
                    SELECT pwdpinfos_id FROM fund_transactions
                ) AS f ON f.pwdpinfos_id = a.pwdpinfos_id
                LEFT JOIN (
                    SELECT DISTINCT pwdpinfos_id FROM hcboptrans_responses
                ) AS v ON v.pwdpinfos_id = a.pwdpinfos_id
                LEFT JOIN distributed_final AS df ON df.district = bd.id
                LEFT JOIN not_fit_to_work AS nftw ON nftw.district_id = bd.id

                WHERE bd.province_id = 1
                AND bd.name IS NOT NULL
                AND bd.name != ''
                AND bd.id NOT IN (41)
                GROUP BY bd.id, bd.name, nftw.total_no, df.distributed_count
                HAVING COUNT(CASE 
                    WHEN hv.verification_status = 'Verified' 
                    THEN hv.pwdpinfos_id 
                END) > 0
            )
            SELECT * FROM district_data
            ORDER BY district
            ");
                
            $processedData = [];
            $summary = [
                'total_districts' => 0,
                'totalVerified' => 0,
                'totalAccounts' => 0,
                'totalDistributed' => 0,
                'totalPending' => 0,
                'overall_distribution_rate' => 0
            ];

            foreach ($results as $row) {
                $verified = intval($row->verified_count); //yellow
                $distributed = intval($row->distributed_count); // Using cr as distributed (green)
                $pending = $verified - $distributed; 
                $not_fit_to_work_count=intval($row->not_fit_to_work_count);//red
                
                $processedData[] = [
                    'district' => $row->district,
                    'verified_count' => $verified,// yellow circles 
                    'Open_account' => intval($row->Open_account),
                    'cr' => $distributed, // Green circles
                    'pending_count' => $pending, 
                    'distribution_percentage' => $verified > 0 ? round(($distributed / $verified) * 100, 1) : 0,
                    'total_pwds' => intval($row->not_fit_to_work_count) // red circles
                ];

                $summary['totalVerified'] += $verified;
                $summary['totalAccounts'] += intval($row->Open_account);
                $summary['totalDistributed'] += $distributed;
                $summary['totalPending'] += $pending;
            }

            $summary['total_districts'] = count($processedData);
            $summary['overall_distribution_rate'] = $summary['totalVerified'] > 0 
                ? round(($summary['totalDistributed'] / $summary['totalVerified']) * 100, 1) 
                : 0;

            return response()->json([
                'success' => true,
                'data' => $processedData,
                'summary' => $summary
            ]);

        } catch (\Exception $e) {
            \Log::error('Error in getDistrictCounts: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error fetching data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($districtName)
    {
        $district = DB::table('bdistricts')
            ->where('name', $districtName)
            ->where('province_id', 1)
            ->first();

        if (!$district) {
            abort(404, 'District not found');
        }

        $total_no = DB::table('himmatcards')
            ->join('hc_verifier', 'himmatcards.pwdpinfos_id', '=', 'hc_verifier.pwdpinfos_id')
            ->where('hc_verifier.verification_status', 'Verified')
            ->where('hc_verifier.district', $district->id)
            ->whereNull('himmatcards.soft_del')
            ->count();

        return view('district', compact('districtName', 'total_no'));
    }
    
    public function getTehsilData($district)
    {
        $districtName = urldecode($district);
        
        $tehsilData = DB::select("
        WITH batch1_valid_accounts AS (
            SELECT 
                accounts.id AS hc_account_id,
                accounts.pwdpinfos_id,
                accounts.district,
                accounts.tehsil,
                accounts.account_no
            FROM hc_accounts accounts
            JOIN hcbop_registrations hbr 
                ON accounts.pwdpinfos_id = hbr.pwdpinfos_id
            WHERE accounts.batch_no = 'Batch-1'
              AND (hbr.temp_block IS NULL OR hbr.temp_block <> 'Blocked Debit')
        ),
        batch1_debits AS (
            SELECT 
                t.Accountnumber,
                MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_entry_date
            FROM pwd.account_transactions t
            WHERE t.transactiontype = 'debit'
              AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') 
                  BETWEEN '2024-09-01 00:00:00' AND '2025-01-01 00:00:00'
            GROUP BY t.Accountnumber
        ),
        batch2_valid_accounts AS (
            SELECT ha.account_no, ha.pwdpinfos_id, ha.district, ha.tehsil
            FROM hc_accounts ha
            JOIN hcboptrans_responses htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
            WHERE ha.batch_no = 'Batch-2'
              AND htr.created_at >= '2024-08-01 00:00:00'
              AND htr.responseCode = '200'
              AND ha.pwdpinfos_id IN (
                  SELECT pwdpinfos_id FROM hcbop_topups 
                  WHERE verification_date IS NOT NULL AND soft_del IS NULL
              )
              AND ha.registrations_id NOT IN (
                  SELECT id FROM hcbop_registrations 
                  WHERE temp_block LIKE 'Blocked Debit%'
              )
        ),
        batch2_debits AS (
            SELECT
                t.Accountnumber,
                MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_entry_date
            FROM pwd.account_transactions t
            WHERE t.transactiontype = 'debit'
            GROUP BY t.Accountnumber
        ),
        batch3_valid_accounts AS (
            SELECT ha.account_no, ha.pwdpinfos_id, ha.district, ha.tehsil
            FROM hc_accounts ha
            JOIN hcboptrans_responses htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
            WHERE ha.batch_no = 'Batch-3'
              AND htr.created_at >= '2024-09-30 00:00:00'
              AND htr.responseCode = '200'
              AND ha.pwdpinfos_id IN (
                  SELECT pwdpinfos_id FROM hcbop_topups 
                  WHERE verification_date IS NOT NULL AND soft_del IS NULL
              )
              AND ha.registrations_id NOT IN (
                  SELECT id FROM hcbop_registrations 
                  WHERE temp_block LIKE 'Blocked Debit%'
              )
        ),
        batch3_debits AS (
            SELECT
                t.Accountnumber,
                MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_entry_date
            FROM pwd.account_transactions t
            WHERE t.transactiontype = 'debit'
            AND (transaction_code != 'BLB' OR transaction_code IS NULL) 
            AND NOT EXISTS (
                    SELECT 1 FROM decredits_by_BLB d
                    WHERE d.Referenceno = t.Referenceno
                    AND d.adate = t.adate
            )
            GROUP BY t.Accountnumber
        ),
        -- ===================== BATCH-3-B =====================
        batch3b_valid_accounts AS (
            SELECT ha.account_no, ha.pwdpinfos_id, ha.district, ha.tehsil
            FROM hc_accounts ha
            JOIN hcboptrans_responses htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
            WHERE ha.batch_no = 'Batch-3-B'
              AND htr.created_at >= '2026-01-01 00:00:00'
              AND htr.responseCode = '200'
              AND ha.pwdpinfos_id IN (
                  SELECT pwdpinfos_id FROM hcbop_topups 
                  WHERE verification_date IS NOT NULL AND soft_del IS NULL
              )
              AND ha.registrations_id NOT IN (
                  SELECT id FROM hcbop_registrations 
                  WHERE temp_block LIKE 'Blocked Debit%'
              )
        ),
        batch3b_debits AS (
            SELECT
                t.Accountnumber,
                MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_entry_date
            FROM pwd.account_transactions t
            WHERE t.transactiontype = 'debit'
            AND (transaction_code != 'BLB' OR transaction_code IS NULL) 
            AND NOT EXISTS (
                    SELECT 1 FROM decredits_by_BLB d
                    WHERE d.Referenceno = t.Referenceno
                    AND d.adate = t.adate
            )
            GROUP BY t.Accountnumber
        ),
        -- ======================================================
        combined_data AS (
            SELECT 
                b1.district,
                b1.tehsil,
                b1.pwdpinfos_id
            FROM pwd.account_transactions t
            JOIN batch1_debits d1 
                ON t.Accountnumber = d1.Accountnumber 
               AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = d1.last_entry_date
            JOIN batch1_valid_accounts b1 
                ON t.hc_account_id = b1.hc_account_id
            WHERE t.transactiontype = 'debit'

            UNION ALL

            SELECT 
                b2.district,
                b2.tehsil,
                b2.pwdpinfos_id
            FROM pwd.account_transactions t
            JOIN batch2_debits d2 
                ON t.Accountnumber = d2.Accountnumber 
               AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = d2.last_entry_date
            JOIN batch2_valid_accounts b2 
                ON t.Accountnumber = b2.account_no
            WHERE t.transactiontype = 'debit'

            UNION ALL

            SELECT 
                b3.district,
                b3.tehsil,
                b3.pwdpinfos_id
            FROM pwd.account_transactions t
            JOIN batch3_debits d3 
                ON t.Accountnumber = d3.Accountnumber 
               AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = d3.last_entry_date
            JOIN batch3_valid_accounts b3 
                ON t.Accountnumber = b3.account_no
            WHERE t.transactiontype = 'debit'
            AND (transaction_code != 'BLB' OR transaction_code IS NULL) 
            AND NOT EXISTS (
                    SELECT 1 FROM decredits_by_BLB d
                    WHERE d.Referenceno = t.Referenceno
                    AND d.adate = t.adate
            )

            UNION ALL

            SELECT 
                b3b.district,
                b3b.tehsil,
                b3b.pwdpinfos_id
            FROM pwd.account_transactions t
            JOIN batch3b_debits d3b 
                ON t.Accountnumber = d3b.Accountnumber 
               AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = d3b.last_entry_date
            JOIN batch3b_valid_accounts b3b 
                ON t.Accountnumber = b3b.account_no
            WHERE t.transactiontype = 'debit'
            AND (transaction_code != 'BLB' OR transaction_code IS NULL) 
            AND NOT EXISTS (
                    SELECT 1 FROM decredits_by_BLB d
                    WHERE d.Referenceno = t.Referenceno
                    AND d.adate = t.adate
            )
        ),
        distributed_final AS (
            SELECT
                district,
                tehsil,
                COUNT(DISTINCT pwdpinfos_id) AS distributed_count
            FROM combined_data
            GROUP BY district, tehsil
        ),
        total_pwds_by_tehsil AS (
            SELECT 
                hv.district AS district_id,
                hv.tehsil AS tehsil_id,
                COUNT(DISTINCT CASE
                    WHEN ar.fittowork = 'No'
                      AND ar.regn IS NOT NULL
                      AND ar.regdep LIKE 'D%'
                      AND df.pwdpinfos_id IS NOT NULL
                    THEN ar.pwdpinfos_id
                END) AS total_pwds
            FROM assessmentreports ar
            JOIN docforms df ON df.pwdpinfos_id = ar.pwdpinfos_id
            LEFT JOIN pwdpinfos hv ON hv.id = ar.pwdpinfos_id
            LEFT JOIN bdistricts bd ON bd.id = hv.district
            WHERE bd.province_id = 1
              AND bd.name IS NOT NULL
              AND bd.name != ''
              AND bd.id NOT IN (41)
            GROUP BY hv.district, hv.tehsil
            HAVING COUNT(DISTINCT CASE
                WHEN ar.fittowork = 'No'
                  AND ar.regn IS NOT NULL
                  AND ar.regdep LIKE 'D%'
                  AND df.pwdpinfos_id IS NOT NULL
                THEN ar.pwdpinfos_id
            END) > 0
        ),
        district_data AS (
            SELECT
                bd.id AS district_id,
                bt.id AS tehsil_id,
                bd.name AS district,
                bt.name AS tehsil_name,
                COUNT(CASE 
                    WHEN hv.verification_status = 'Verified' 
                         AND himmatcards.soft_del IS NULL
                    THEN hv.pwdpinfos_id 
                END) AS verified_count,
                COALESCE(df.distributed_count, 0) AS distributed_count,
                COUNT(CASE 
                    WHEN a.account_no IS NOT NULL 
                         AND f.pwdpinfos_id IS NOT NULL 
                    THEN a.account_no 
                END) AS Open_account,
                COALESCE(tp.total_pwds, 0) AS total_pwds
            FROM himmatcards
            LEFT JOIN hc_accounts AS a 
                ON himmatcards.pwdpinfos_id = a.pwdpinfos_id
            LEFT JOIN hc_verifier AS hv 
                ON hv.pwdpinfos_id = himmatcards.pwdpinfos_id
            LEFT JOIN bdistricts AS bd 
                ON bd.id = hv.district
            LEFT JOIN btehsils AS bt
                ON bt.bdistricts_id = bd.id AND bt.id = hv.tehsil
            LEFT JOIN (SELECT pwdpinfos_id FROM fund_transactions) AS f 
                ON f.pwdpinfos_id = a.pwdpinfos_id
            LEFT JOIN (SELECT DISTINCT pwdpinfos_id FROM hcboptrans_responses) AS v 
                ON v.pwdpinfos_id = a.pwdpinfos_id
            LEFT JOIN distributed_final AS df 
                ON df.district = bd.id AND df.tehsil = bt.id
            LEFT JOIN total_pwds_by_tehsil AS tp
                ON tp.district_id = bd.id AND tp.tehsil_id = bt.id

            WHERE bd.province_id = 1
              AND bd.name IS NOT NULL
              AND bd.name != ''
              AND bt.name IS NOT NULL
              AND bd.id NOT IN (41)
              AND bd.name = ?
            GROUP BY bd.id, bd.name, bt.id, bt.name, tp.total_pwds, df.distributed_count
            HAVING COUNT(CASE 
                WHEN hv.verification_status = 'Verified' 
                THEN hv.pwdpinfos_id 
            END) > 0
        )
        SELECT 
            district,
            tehsil_name AS tehsil,
            verified_count,
            total_pwds,
            Open_account,
            distributed_count,
            CASE 
                WHEN verified_count > 0 
                THEN ROUND((distributed_count / verified_count) * 100, 1)
                ELSE 0 
            END AS distribution_percentage
        FROM district_data
        ORDER BY tehsil_name
        ", [$districtName]);

        if (empty($tehsilData)) {
            return response()->json([
                'success' => false,
                'message' => 'No data found for this district'
            ]);
        }

        $summary = [
            'total_tehsils' => count($tehsilData),
            'totalVerified' => collect($tehsilData)->sum('verified_count'),
            'totalAccounts' => collect($tehsilData)->sum('Open_account'),
            'totalDistributed' => collect($tehsilData)->sum('distributed_count'),
            'overall_distribution_rate' => count($tehsilData) > 0 
                ? round((collect($tehsilData)->sum('distributed_count') / collect($tehsilData)->sum('verified_count')) * 100, 1)
                : 0
        ];

        return response()->json([
            'success' => true,
            'data' => $tehsilData,
            'summary' => $summary
        ]);
    }

    public function districtView($name)
    {
        $districtName = urldecode($name);

        $tehsilData = DB::select("
        WITH batch1_valid_accounts AS (
            SELECT 
                accounts.id AS hc_account_id,
                accounts.pwdpinfos_id,
                accounts.district,
                accounts.tehsil,
                accounts.account_no
            FROM hc_accounts accounts
            JOIN hcbop_registrations hbr 
                ON accounts.pwdpinfos_id = hbr.pwdpinfos_id
            WHERE accounts.batch_no = 'Batch-1'
              AND (hbr.temp_block IS NULL OR hbr.temp_block <> 'Blocked Debit')
        ),
        batch1_debits AS (
            SELECT 
                t.Accountnumber,
                MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_entry_date
            FROM pwd.account_transactions t
            WHERE t.transactiontype = 'debit'
              AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') 
                  BETWEEN '2024-09-01 00:00:00' AND '2025-01-01 00:00:00'
            GROUP BY t.Accountnumber
        ),
        batch2_valid_accounts AS (
            SELECT ha.account_no, ha.pwdpinfos_id, ha.district, ha.tehsil
            FROM hc_accounts ha
            JOIN hcboptrans_responses htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
            WHERE ha.batch_no = 'Batch-2'
              AND htr.created_at >= '2024-08-01 00:00:00'
              AND htr.responseCode = '200'
              AND ha.pwdpinfos_id IN (
                  SELECT pwdpinfos_id FROM hcbop_topups 
                  WHERE verification_date IS NOT NULL AND soft_del IS NULL
              )
              AND ha.registrations_id NOT IN (
                  SELECT id FROM hcbop_registrations 
                  WHERE temp_block LIKE 'Blocked Debit%'
              )
        ),
        batch2_debits AS (
            SELECT
                t.Accountnumber,
                MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_entry_date
            FROM pwd.account_transactions t
            WHERE t.transactiontype = 'debit'
            GROUP BY t.Accountnumber
        ),
        batch3_valid_accounts AS (
            SELECT ha.account_no, ha.pwdpinfos_id, ha.district, ha.tehsil
            FROM hc_accounts ha
            JOIN hcboptrans_responses htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
            WHERE ha.batch_no = 'Batch-3'
              AND htr.created_at >= '2024-09-30 00:00:00'
              AND htr.responseCode = '200'
              AND ha.pwdpinfos_id IN (
                  SELECT pwdpinfos_id FROM hcbop_topups 
                  WHERE verification_date IS NOT NULL AND soft_del IS NULL
              )
              AND ha.registrations_id NOT IN (
                  SELECT id FROM hcbop_registrations 
                  WHERE temp_block LIKE 'Blocked Debit%'
              )
        ),
        batch3_debits AS (
            SELECT
                t.Accountnumber,
                MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_entry_date
            FROM pwd.account_transactions t
            WHERE t.transactiontype = 'debit'
            AND (transaction_code != 'BLB' OR transaction_code IS NULL) 
            AND NOT EXISTS (
                    SELECT 1 FROM decredits_by_BLB d
                    WHERE d.Referenceno = t.Referenceno
                    AND d.adate = t.adate
            )
            GROUP BY t.Accountnumber
        ),
        -- ===================== BATCH-3-B =====================
        batch3b_valid_accounts AS (
            SELECT ha.account_no, ha.pwdpinfos_id, ha.district, ha.tehsil
            FROM hc_accounts ha
            JOIN hcboptrans_responses htr ON ha.pwdpinfos_id = htr.pwdpinfos_id
            WHERE ha.batch_no = 'Batch-3-B'
              AND htr.created_at >= '2026-01-01 00:00:00'
              AND htr.responseCode = '200'
              AND ha.pwdpinfos_id IN (
                  SELECT pwdpinfos_id FROM hcbop_topups 
                  WHERE verification_date IS NOT NULL AND soft_del IS NULL
              )
              AND ha.registrations_id NOT IN (
                  SELECT id FROM hcbop_registrations 
                  WHERE temp_block LIKE 'Blocked Debit%'
              )
        ),
        batch3b_debits AS (
            SELECT
                t.Accountnumber,
                MAX(STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p')) AS last_entry_date
            FROM pwd.account_transactions t
            WHERE t.transactiontype = 'debit'
            AND (transaction_code != 'BLB' OR transaction_code IS NULL) 
            AND NOT EXISTS (
                    SELECT 1 FROM decredits_by_BLB d
                    WHERE d.Referenceno = t.Referenceno
                    AND d.adate = t.adate
            )
            GROUP BY t.Accountnumber
        ),
        -- ======================================================
        combined_data AS (
            SELECT 
                b1.district,
                b1.tehsil,
                b1.pwdpinfos_id
            FROM pwd.account_transactions t
            JOIN batch1_debits d1 
                ON t.Accountnumber = d1.Accountnumber 
               AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = d1.last_entry_date
            JOIN batch1_valid_accounts b1 
                ON t.hc_account_id = b1.hc_account_id
            WHERE t.transactiontype = 'debit'

            UNION ALL

            SELECT 
                b2.district,
                b2.tehsil,
                b2.pwdpinfos_id
            FROM pwd.account_transactions t
            JOIN batch2_debits d2 
                ON t.Accountnumber = d2.Accountnumber 
               AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = d2.last_entry_date
            JOIN batch2_valid_accounts b2 
                ON t.Accountnumber = b2.account_no
            WHERE t.transactiontype = 'debit'

            UNION ALL

            SELECT 
                b3.district,
                b3.tehsil,
                b3.pwdpinfos_id
            FROM pwd.account_transactions t
            JOIN batch3_debits d3 
                ON t.Accountnumber = d3.Accountnumber 
               AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = d3.last_entry_date
            JOIN batch3_valid_accounts b3 
                ON t.Accountnumber = b3.account_no
            WHERE t.transactiontype = 'debit'
            AND (transaction_code != 'BLB' OR transaction_code IS NULL) 
            AND NOT EXISTS (
                    SELECT 1 FROM decredits_by_BLB d
                    WHERE d.Referenceno = t.Referenceno
                    AND d.adate = t.adate
            )

            UNION ALL

            SELECT 
                b3b.district,
                b3b.tehsil,
                b3b.pwdpinfos_id
            FROM pwd.account_transactions t
            JOIN batch3b_debits d3b 
                ON t.Accountnumber = d3b.Accountnumber 
               AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') = d3b.last_entry_date
            JOIN batch3b_valid_accounts b3b 
                ON t.Accountnumber = b3b.account_no
            WHERE t.transactiontype = 'debit'
            AND (transaction_code != 'BLB' OR transaction_code IS NULL) 
            AND NOT EXISTS (
                    SELECT 1 FROM decredits_by_BLB d
                    WHERE d.Referenceno = t.Referenceno
                    AND d.adate = t.adate
            )
        ),
        distributed_final AS (
            SELECT
                district,
                tehsil,
                COUNT(DISTINCT pwdpinfos_id) AS distributed_count
            FROM combined_data
            GROUP BY district, tehsil
        ),
        total_pwds_by_tehsil AS (
            SELECT 
                hv.district AS district_id,
                hv.tehsil AS tehsil_id,
                COUNT(DISTINCT CASE
                    WHEN ar.fittowork = 'No'
                      AND ar.regn IS NOT NULL
                      AND ar.regdep LIKE 'D%'
                      AND df.pwdpinfos_id IS NOT NULL
                    THEN ar.pwdpinfos_id
                END) AS total_pwds
            FROM assessmentreports ar
            JOIN docforms df ON df.pwdpinfos_id = ar.pwdpinfos_id
            LEFT JOIN pwdpinfos hv ON hv.id = ar.pwdpinfos_id
            LEFT JOIN bdistricts bd ON bd.id = hv.district
            WHERE bd.province_id = 1
              AND bd.name IS NOT NULL
              AND bd.name != ''
              AND bd.id NOT IN (41)
            GROUP BY hv.district, hv.tehsil
            HAVING COUNT(DISTINCT CASE
                WHEN ar.fittowork = 'No'
                  AND ar.regn IS NOT NULL
                  AND ar.regdep LIKE 'D%'
                  AND df.pwdpinfos_id IS NOT NULL
                THEN ar.pwdpinfos_id
            END) > 0
        ),
        district_data AS (
            SELECT
                bd.id AS district_id,
                bt.id AS tehsil_id,
                bd.name AS district,
                bt.name AS tehsil_name,
                COUNT(CASE 
                    WHEN hv.verification_status = 'Verified' 
                         AND himmatcards.soft_del IS NULL
                    THEN hv.pwdpinfos_id 
                END) AS verified_count,
                COALESCE(df.distributed_count, 0) AS distributed_count,
                COUNT(CASE 
                    WHEN a.account_no IS NOT NULL 
                         AND f.pwdpinfos_id IS NOT NULL 
                    THEN a.account_no 
                END) AS Open_account,
                COALESCE(tp.total_pwds, 0) AS total_pwds
            FROM himmatcards
            LEFT JOIN hc_accounts AS a 
                ON himmatcards.pwdpinfos_id = a.pwdpinfos_id
            LEFT JOIN hc_verifier AS hv 
                ON hv.pwdpinfos_id = himmatcards.pwdpinfos_id
            LEFT JOIN bdistricts AS bd 
                ON bd.id = hv.district
            LEFT JOIN btehsils AS bt
                ON bt.bdistricts_id = bd.id AND bt.id = hv.tehsil
            LEFT JOIN (SELECT pwdpinfos_id FROM fund_transactions) AS f 
                ON f.pwdpinfos_id = a.pwdpinfos_id
            LEFT JOIN (SELECT DISTINCT pwdpinfos_id FROM hcboptrans_responses) AS v 
                ON v.pwdpinfos_id = a.pwdpinfos_id
            LEFT JOIN distributed_final AS df 
                ON df.district = bd.id AND df.tehsil = bt.id
            LEFT JOIN total_pwds_by_tehsil AS tp
                ON tp.district_id = bd.id AND tp.tehsil_id = bt.id

            WHERE bd.province_id = 1
              AND bd.name IS NOT NULL
              AND bd.name != ''
              AND bt.name IS NOT NULL
              AND bd.id NOT IN (41)
              AND bd.name = ?
            GROUP BY bd.id, bd.name, bt.id, bt.name, tp.total_pwds, df.distributed_count
            HAVING COUNT(CASE 
                WHEN hv.verification_status = 'Verified' 
                THEN hv.pwdpinfos_id 
            END) > 0
        )
        SELECT 
            district,
            tehsil_name AS tehsil,
            verified_count,
            total_pwds,
            Open_account,
            distributed_count,
            CASE 
                WHEN verified_count > 0 
                THEN ROUND((distributed_count / verified_count) * 100, 1)
                ELSE 0 
            END AS distribution_percentage
        FROM district_data
        ORDER BY tehsil_name
        ", [$districtName]);

        $district_total_pwds = collect($tehsilData)->sum('total_pwds');

        $summary = [
            'total_tehsils' => count($tehsilData),
            'totalVerified' => collect($tehsilData)->sum('verified_count'),
            'totalAccounts' => collect($tehsilData)->sum('Open_account'),
            'totalDistributed' => collect($tehsilData)->sum('distributed_count'),
            'overall_distribution_rate' => count($tehsilData) > 0 
                ? round((collect($tehsilData)->sum('distributed_count') / collect($tehsilData)->sum('verified_count')) * 100, 1)
                : 0
        ];

        return view('district', [
            'district' => $districtName,
            'district_total_pwds' => $district_total_pwds,
            'tehsil_data' => $tehsilData,
            'summary' => $summary
        ]);
    }

    public function getAssessmentData()
    {
        $data = DB::select("
            SELECT COUNT(DISTINCT (CASE
                        WHEN
                            ((assessmentreports.fittowork = 'No')
                                AND (assessmentreports.regn IS NOT NULL)
                                AND (assessmentreports.regdep LIKE 'D%')
                                AND docforms.pwdpinfos_id IN (
                                    SELECT assessmentreports.pwdpinfos_id FROM assessmentreports
                                ))
                        THEN assessmentreports.pwdpinfos_id
                    END)) AS total_no
            FROM assessmentreports
            JOIN docforms ON docforms.pwdpinfos_id = assessmentreports.pwdpinfos_id
        ");

        $total_no = $data[0]->total_no ?? 0;

        return view('heatmap', compact('total_no'));
    }
}