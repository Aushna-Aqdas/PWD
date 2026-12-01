<?php

namespace App\Http\Controllers;

use App\Models\HcAccounts;
use App\Models\HcbopStats;
use App\Models\Hctopup;
use App\Services\HcbopBopApiClient;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HcbopTopUpInquiryController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:TopUp']);
    }

    public function index()
    {
        $apiLogDate = request('api_log_date', now()->toDateString());
        $apiLogDates = HcbopBopApiClient::listApiLogDates();
        if (!in_array(now()->toDateString(), $apiLogDates, true)) {
            array_unshift($apiLogDates, now()->toDateString());
        }

        return view('Admin.hcbop_topup_inquiry', [
            'result' => null,
            'apiLog' => HcbopBopApiClient::readApiLog(200, $apiLogDate),
            'apiLogDate' => $apiLogDate,
            'apiLogDates' => $apiLogDates,
        ]);
    }

    public function inquire(Request $request)
    {
        $validated = $request->validate([
            'cnic' => 'required|string|max:20',
        ]);

        $cnic = preg_replace('/\D+/', '', $validated['cnic']);
        if (strlen($cnic) < 13) {
            return back()->withInput()->with('error', 'CNIC 13 digits hona chahiye.');
        }

        // Same base query as hcbopregistrationsinquiry — filter by CNIC
        $rows = DB::select(
            "SELECT hr.*
             FROM hcbop_registrations hr
             LEFT JOIN hcbop_responses hres ON hres.pwdpinfos_id = hr.pwdpinfos_id
             LEFT JOIN hc_accounts ha ON ha.pwdpinfos_id = hr.pwdpinfos_id
             WHERE hr.cnic = ?
               AND hr.temp_block IS NULL
               AND hr.block_unblock IS NULL
               AND (ha.soft_del IS NULL OR ha.pwdpinfos_id IS NULL)
               AND hr.soft_del IS NULL
               AND hr.pwdpinfos_id NOT IN ('235789')
             LIMIT 1",
            [$cnic]
        );

        if (empty($rows)) {
            return back()->withInput()->with(
                'error',
                'Is CNIC pe hcbop_registrations mein valid record nahi mila (soft_del/block filters).'
            );
        }

        $pwdpinfo = $rows[0];
        $existingAccount = HcAccounts::where('pwdpinfos_id', $pwdpinfo->pwdpinfos_id)
            ->whereNull('soft_del')
            ->value('account_no');

        try {
            HcbopBopApiClient::getToken();

            do {
                $retrievalRefNo = 'SWHC' . rand(1000000000, 9999999999);
            } while (Hctopup::where('r_retrieval_Reference_Number', $retrievalRefNo)->exists());

            Hctopup::create([
                'pwdpinfos_id' => $pwdpinfo->pwdpinfos_id,
                'cnic' => $pwdpinfo->cnic,
                'phone' => $pwdpinfo->phone,
                'r_retrieval_Reference_Number' => $retrievalRefNo,
            ]);

            do {
                $stan = rand(100000, 999999);
            } while (Hctopup::where('stan', $stan)->exists());

            $date = Carbon::now()->format('d/m/Y');
            $dateTime = Carbon::now()->format('YmdHis');

            $body = [
                'Channel' => 'BLB',
                'RequestDate' => $date,
                'Stan' => $stan,
                'Prefix' => '0214',
                'Product' => 'SWHC',
                'URLType' => 'REGISTRATION_INQUIRY',
                'RequestParams' => [
                    ['Key' => 'Mobile Number', 'Value' => $pwdpinfo->phone, 'MappingName' => 'Mobile Number'],
                    ['Key' => 'CNIC', 'Value' => $pwdpinfo->cnic, 'MappingName' => 'CNIC'],
                    ['Key' => 'Date Time', 'Value' => $dateTime, 'MappingName' => 'Date Time'],
                    ['Key' => 'Retrieval Reference Number', 'Value' => $retrievalRefNo, 'MappingName' => 'Retrieval Reference Number'],
                    ['Key' => 'Transaction Type', 'Value' => 'RWCR', 'MappingName' => 'Transaction Type'],
                    ['Key' => 'IsOriginalCnicSeen', 'Value' => 'True', 'MappingName' => 'IsOriginalCnicSeen'],
                    ['Key' => 'Segment ID', 'Value' => 'SWHC', 'MappingName' => 'Segment ID'],
                ],
            ];

            $mockAccount = $existingAccount ?: ('0' . substr($cnic, -10));
            $responseBody = HcbopBopApiClient::inquiry($body, $mockAccount);

            $responseCode = $responseBody['responseCode'] ?? null;
            $responseMessage = $responseBody['responseMessage'] ?? '';
            $accountNo = $responseBody['data']['account'] ?? null;

            if ($responseCode == '200' && $accountNo) {
                HcAccounts::updateOrCreate(
                    ['pwdpinfos_id' => $pwdpinfo->pwdpinfos_id],
                    [
                        'retrieval_ref_no' => $retrievalRefNo,
                        'account_no' => $accountNo,
                        'apicheck' => '1',
                    ]
                );

                HcbopStats::updateOrCreate(
                    ['pwdpinfos_id' => $pwdpinfo->pwdpinfos_id],
                    ['cnic' => $pwdpinfo->cnic, 'registration' => 1]
                );
            } elseif ($responseCode == '400' && $responseMessage == 'User data already exist.') {
                HcAccounts::updateOrCreate(
                    ['pwdpinfos_id' => $pwdpinfo->pwdpinfos_id],
                    ['apicheck' => '1']
                );
            } elseif ($responseCode == '400') {
                HcAccounts::updateOrCreate(
                    ['pwdpinfos_id' => $pwdpinfo->pwdpinfos_id],
                    ['apicheck' => '400']
                );
            } elseif ($responseCode == '64') {
                HcAccounts::updateOrCreate(
                    ['pwdpinfos_id' => $pwdpinfo->pwdpinfos_id],
                    ['apicheck' => '64']
                );
            }

            $savedAccount = HcAccounts::where('pwdpinfos_id', $pwdpinfo->pwdpinfos_id)
                ->whereNull('soft_del')
                ->value('account_no');

            $apiLogDates = HcbopBopApiClient::listApiLogDates();
            if (!in_array(now()->toDateString(), $apiLogDates, true)) {
                array_unshift($apiLogDates, now()->toDateString());
            }

            return view('Admin.hcbop_topup_inquiry', [
                'result' => [
                    'cnic' => $pwdpinfo->cnic,
                    'phone' => $pwdpinfo->phone,
                    'pwdpinfos_id' => $pwdpinfo->pwdpinfos_id,
                    'response_code' => $responseCode,
                    'response_message' => $responseMessage,
                    'account_no' => $savedAccount ?: $accountNo,
                    'existing_account_no' => $existingAccount,
                    'retrieval_ref_no' => $retrievalRefNo,
                    'stan' => $stan,
                    'mock' => HcbopBopApiClient::mockEnabled(),
                ],
                'apiLog' => HcbopBopApiClient::readApiLog(200, now()->toDateString()),
                'apiLogDate' => now()->toDateString(),
                'apiLogDates' => $apiLogDates,
            ])->with('success', 'Inquiry complete. Response: ' . ($responseMessage ?: $responseCode));
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Inquiry fail: ' . $e->getMessage());
        }
    }
}
