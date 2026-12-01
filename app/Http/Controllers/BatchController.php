<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BatchController extends Controller
{
    /**
     * URL key  =>  DB batch_no, and whether BLB (decredits_by_BLB) filtering applies to debits.
     */
    private const BATCHES = [
        '1'  => ['name' => 'Batch-1',   'blb' => false],
        '2'  => ['name' => 'Batch-2',   'blb' => false],
        '3A' => ['name' => 'Batch-3',   'blb' => true],
        '3B' => ['name' => 'Batch-3-B', 'blb' => true],
    ];

    /* ------------------------------------------------------------------
     |  Batch-1 Tranche-1 (special: purani alag query, created_at < 2025-01-08)
     * ------------------------------------------------------------------ */
    public function paidUsers($id)
    {
        $data = DB::select("
            SELECT hc_accounts.name, hc_accounts.father_spouse_name, hcboptrans_responses.cnic,
                   bdistricts.name AS district, btehsils.name AS tehsil, beneficiary_status,
                   hcbop_registrations.phone, hcboptrans_responses.created_at, hc_accounts.cardstatus
            FROM pwd.hcboptrans_responses
            LEFT JOIN hcbop_registrations ON hcbop_registrations.pwdpinfos_id = hcboptrans_responses.pwdpinfos_id
            LEFT JOIN hc_accounts         ON hc_accounts.pwdpinfos_id         = hcboptrans_responses.pwdpinfos_id
            LEFT JOIN bdistricts          ON bdistricts.id = hc_accounts.district
            LEFT JOIN btehsils            ON btehsils.id   = hc_accounts.tehsil
            WHERE batch_no = 'Batch-1'
              AND trans_send LIKE '%t1%'
              AND hcboptrans_responses.created_at < '2025-01-08 00:00:00'
              AND hcboptrans_responses.responseCode LIKE '200'
        ");

        return view('Director.paidusers', compact('data'));
    }

    /* ------------------------------------------------------------------
     |  UNIFIED TRANCHE REPORT
     |
     |  /director/hc/tranche/{mode}?batch=1|2|3A|3B&t=9&start_date=2026-09-01[&end_date=...]
     |
     |  mode = topup | debit | pending | rejected
     |  t    = tranche ka transaction number (t1, t2, ... t9 ...)
     * ------------------------------------------------------------------ */
    public function trancheReport(Request $request, string $mode)
    {
        abort_unless(in_array($mode, ['topup', 'debit', 'pending', 'rejected'], true), 404);

        $request->validate([
            'batch'      => 'required|in:1,2,3A,3B',
            't'          => 'required|integer|min:1|max:30',
            'start_date' => 'required|date',
            'end_date'   => 'nullable|date',
        ]);

        $cfg   = self::BATCHES[$request->input('batch')];
        $batch = $cfg['name'];
        $t     = (int) $request->input('t');

        // start inclusive, end inclusive (end_date ke poore din tak)
        $start = Carbon::parse($request->input('start_date'))->startOfDay()->toDateTimeString();
        $end   = $request->filled('end_date')
            ? Carbon::parse($request->input('end_date'))->addDay()->startOfDay()->toDateTimeString()
            : null;

        // t1 => verification_date column, baqi => transactionsN column
        $col = $t === 1 ? 'verification_date' : 'transactions' . $t;

        // 't1' ab 't10', 't11' se match nahi hoga
        $tRegexp = 't' . $t . '([^0-9]|$)';

        $endTr = $end ? 'AND htr.created_at < ?' : '';

        /* ---------------- REJECTED ---------------- */
        if ($mode === 'rejected') {
            abort_unless($t >= 2, 404);

            $tokens = [];
            for ($i = 2; $i <= $t; $i++) {
                $tokens[] = 't' . $i;
            }
            $in = implode(',', array_fill(0, count($tokens), '?'));

            $rejected = DB::select("
                SELECT hc_accounts.name, father_spouse_name, hc_accounts.cnic,
                       hcbop_registrations.phone, beneficiary_status, batch_no,
                       bdistricts.name AS district, btehsils.name AS tehsil,
                       hc_accounts.created_at AS date,
                       hc_accounts.soft_del AS rejection_reason
                FROM hc_accounts
                LEFT JOIN hcbop_registrations ON hcbop_registrations.pwdpinfos_id = hc_accounts.pwdpinfos_id
                LEFT JOIN bdistricts ON bdistricts.id = hc_accounts.district
                LEFT JOIN btehsils   ON btehsils.id   = hc_accounts.tehsil
                WHERE hc_accounts.soft_del = 'cnic updated'
                  AND trans_issues IN ($in)
                  AND batch_no = ?
            ", array_merge($tokens, [$batch]));

            $type = 't' . $t;

            // Batch-2 ke liye purana rejected2 view, baqi ke liye rejected
            if ($request->input('batch') === '2') {
                $rejected2 = $rejected;
                return view('Director.rejected2', compact('rejected2', 'type'));
            }
            return view('Director.rejected', compact('rejected', 'type'));
        }

        /* ---------------- PENDING ---------------- */
        if ($mode === 'pending') {
            abort_unless($t >= 2, 404);

            $bindings = [$batch, $tRegexp, $start];
            if ($end) {
                $bindings[] = $end;
            }

            $endJoin = $end ? 'AND htr.created_at < ?' : '';

            $pend2 = DB::select("
                SELECT ha.name, ha.father_spouse_name, ha.phone, ha.cnic,
                    bd.name AS district, bt.name AS tehsil,
                    ha.created_at AS date,
                    'Kindly submit Proof of Life to BOP' AS remarks
                FROM hc_accounts ha
                LEFT JOIN bdistricts bd ON bd.id = ha.district
                LEFT JOIN btehsils   bt ON bt.id = ha.tehsil
                WHERE ha.batch_no = ?
                AND ha.trans_send REGEXP ?
                AND (ha.soft_del IS NULL OR ha.soft_del != 'cnic updated')
                AND NOT EXISTS (
                        SELECT 1 FROM hcboptrans_responses htr
                        WHERE htr.pwdpinfos_id = ha.pwdpinfos_id
                        AND htr.responseCode = '200'
                        AND htr.created_at >= ?
                        $endJoin
                )
            ", $bindings);

            return view('Director.pendingBatch', compact('pend2'));
        }
        /* ---------------- TOPUP / DEBIT ---------------- */
        $blbSql = $cfg['blb']
            ? "AND NOT EXISTS (SELECT 1 FROM decredits_by_BLB d
                               WHERE d.Referenceno = t.Referenceno AND d.adate = t.adate)"
            : '';

        $debitOnly = $mode === 'debit' ? "WHERE x.debit = 'Yes'" : '';

        $hasCol = Schema::hasColumn('hcbop_topups', $col);
        $colCondition = $hasCol ? "AND tp.`{$col}` IS NOT NULL" : "";

        $bindings = [$batch, $tRegexp, $start];
        if ($end) {
            $bindings[] = $end;
        }

        $topups = DB::select("
            SELECT x.* FROM (
                SELECT v.name, v.father_spouse_name, v.phone, v.cnic, v.beneficiary_status,
                       v.district, v.tehsil, v.date, v.pwdpinfos_id,
                       CASE WHEN EXISTS (
                            SELECT 1 FROM pwd.account_transactions t
                            WHERE t.Accountnumber = v.account_no
                              AND t.transactiontype = 'debit'
                              AND (t.transaction_code != 'BLB' OR t.transaction_code IS NULL)
                              $blbSql
                              AND STR_TO_DATE(t.adate, '%m/%d/%Y %l:%i:%s %p') > v.first_date
                       ) THEN 'Yes' ELSE 'No' END AS debit
                FROM (
                    SELECT ha.account_no, ha.pwdpinfos_id, ha.name, ha.father_spouse_name,
                           ha.phone, hs.cnic, ha.beneficiary_status,
                           bd.name AS district, bt.name AS tehsil,
                           htr.created_at AS date,
                           MIN(htr.created_at) OVER (PARTITION BY ha.pwdpinfos_id) AS first_date,
                           ROW_NUMBER() OVER (PARTITION BY ha.pwdpinfos_id
                                              ORDER BY htr.created_at DESC) AS rn
                    FROM hc_accounts ha
                    JOIN hcboptrans_responses htr ON htr.pwdpinfos_id = ha.pwdpinfos_id
                    JOIN hcbop_stats  hs ON hs.pwdpinfos_id = ha.pwdpinfos_id
                    LEFT JOIN hcbop_topups tp ON tp.pwdpinfos_id = ha.pwdpinfos_id
                    LEFT JOIN bdistricts bd ON bd.id = ha.district
                    LEFT JOIN btehsils   bt ON bt.id = ha.tehsil
                    WHERE ha.batch_no = ?
                      AND ha.trans_send REGEXP ?
                      {$colCondition}
                      AND (tp.soft_del IS NULL OR tp.soft_del = '')
                      AND htr.responseCode = '200'
                      AND htr.created_at >= ? $endTr
                      AND ha.registrations_id NOT IN (
                            SELECT id FROM hcbop_registrations WHERE temp_block LIKE 'Blocked Debit%')
                ) v
                WHERE v.rn = 1
            ) x
            $debitOnly
        ", $bindings);

        // Purani Batch-2 debit queries (t1 se t4) mein yeh PWD manually UNION ALL se add hoti thi.
        // t5 aur baad ki tranches / baqi batches mein yeh row nahi thi.
        if ($mode === 'debit' && $request->input('batch') === '2' && $t <= 4) {
            $extraId = 157661;

            if (!collect($topups)->contains('pwdpinfos_id', $extraId)) {
                // Agar DB mein is PWD ki detail mil jaye to wo dikhayen, warna sirf id (purane NULL wale behavior jaisa)
                $extra = DB::selectOne("
                    SELECT ha.name, ha.father_spouse_name, ha.phone, hs.cnic, ha.beneficiary_status,
                           bd.name AS district, bt.name AS tehsil, NULL AS date, ha.pwdpinfos_id
                    FROM hc_accounts ha
                    LEFT JOIN hcbop_stats hs ON hs.pwdpinfos_id = ha.pwdpinfos_id
                    LEFT JOIN bdistricts bd  ON bd.id = ha.district
                    LEFT JOIN btehsils   bt  ON bt.id = ha.tehsil
                    WHERE ha.pwdpinfos_id = ?
                    LIMIT 1
                ", [$extraId]);

                if (!$extra) {
                    $extra = (object) [
                        'name' => null, 'father_spouse_name' => null, 'phone' => null, 'cnic' => null,
                        'beneficiary_status' => null, 'district' => null, 'tehsil' => null,
                        'date' => null, 'pwdpinfos_id' => $extraId,
                    ];
                }
                $extra->debit = 'Yes';
                $topups[] = $extra;
            }
        }

        // $mode view ko bhi pass hota hai (topup / debit), taake view chahe to heading alag dikha sake
        return view('Director.succesfultopup', compact('topups', 'mode'));
    }

    /* ------------------------------------------------------------------
     |  Division wise BOP accounts
     * ------------------------------------------------------------------ */
    public function hcdivisionwise()
    {
        $bopcreate = DB::select("
            SELECT IFNULL(dv.name, 'Total') AS division_name,
                   COUNT(*) AS bop_account
            FROM hc_accounts a
            INNER JOIN hcbop_topups t
                    ON t.pwdpinfos_id = a.pwdpinfos_id
                   AND t.verification_date IS NOT NULL
            LEFT JOIN pwdpinfos p   ON p.id = a.pwdpinfos_id
            LEFT JOIN bdistricts d  ON d.id = p.district
            LEFT JOIN divisions dv  ON dv.id = d.division_id
            WHERE a.batch_no IN ('Batch-1','Batch-2','Batch-3','Batch-3-B')
            GROUP BY dv.name WITH ROLLUP
        ");

        return view('SpecialEducation.bopcreate', compact('bopcreate'));
    }
}