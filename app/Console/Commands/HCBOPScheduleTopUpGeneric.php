<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use GuzzleHttp\Client;
use App\Models\HcAccounts;
use App\Models\HcbopinquiryResponses;
use App\Models\HcbopStats;
use App\Models\HcboptransResponses;
use App\Models\Hctopup;
use App\Services\HcbopTopUpControl;

/**
 * Generic schedule top-up for transaction N (S9, S10, …).
 * Usage: php artisan hcbop:schedule-topup 9 --date=... --batch=... --column=transactions9 --controlled
 * Dashboard maps 9–12 here so new Txn ke liye alag command file ki zaroorat nahi.
 */
class HCBOPScheduleTopUpGeneric extends Command
{
    use UsesHcbopTopUpControl;

    protected $signature = 'hcbop:schedule-topup
        {transaction : Transaction number (9-12)}
        {--date=}
        {--batch=}
        {--column=}
        {--controlled}';

    protected $description = 'Generic HCBOP schedule top-up by transaction number (S9+)';

    public function handle()
    {
        $transactionNo = (int) $this->argument('transaction');
        if ($transactionNo < 1 || $transactionNo > 12) {
            $this->error('transaction must be between 1 and 12.');
            return Command::FAILURE;
        }

        $map = HcbopTopUpControl::commandMap();
        $defaultColumn = $map[$transactionNo]['column'] ?? ('transactions' . $transactionNo);

        $filters = $this->resolveTopUpFilters($transactionNo, now()->toDateString(), 'Batch-1', $defaultColumn);
        if ($filters === null) {
            return Command::SUCCESS;
        }

        $dateFilter = self::escapeSqlLiteral($filters['date']);
        $batchFilter = self::escapeSqlLiteral($filters['batch']);
        $dateColumn = $filters['date_column'];
        $controlled = $filters['controlled'];
        $priorTopups = max(0, $transactionNo - 1);

        $sql = $this->buildScheduleTopUpCandidateSql($transactionNo, $dateColumn, $dateFilter, $batchFilter);

        $rows = DB::select($this->applyControlledPage($sql, $controlled));
        $this->logControlledBatchCount($controlled, count($rows));

        $access_token = \App\Services\HcbopBopApiClient::getToken();

        foreach ($rows as $pwdpinfos) {
            if ($this->shouldStopControlledTopUp($controlled)) {
                break;
            }
            $this->tickControlledProgress($controlled);

            $access_token = \App\Services\HcbopBopApiClient::getToken();
            $date = Carbon::now()->format('d/m/Y');
            $dateTime = Carbon::now()->format('YmdHis');

            while (true) {
                $stanInquiry = rand(100000, 999999);
                if (!Hctopup::where('inquiry_stan', $stanInquiry)->exists()) {
                    Hctopup::create([
                        'pwdpinfos_id' => $pwdpinfos->pwdpinfos_id,
                        'cnic' => $pwdpinfos->cnic,
                        'phone' => $pwdpinfos->phone,
                        'inquiry_stan' => $stanInquiry,
                    ]);
                    break;
                }
            }

            do {
                $in_retrieval_ref_no = 'SWHC' . rand(1000000000, 9999999999);
            } while (Hctopup::where('inquiry_retrieval_Reference_Number', $in_retrieval_ref_no)->exists());

            $bodyInQuiry = [
                'Channel' => 'BLB',
                'RequestDate' => $date,
                'Stan' => $stanInquiry,
                'Prefix' => '0214',
                'Product' => 'SWHC',
                'URLType' => 'REGISTRATION_INQUIRY',
                'RequestParams' => [
                    ['Key' => 'Mobile Number', 'Value' => $pwdpinfos->phone, 'MappingName' => 'Mobile Number'],
                    ['Key' => 'CNIC', 'Value' => $pwdpinfos->cnic, 'MappingName' => 'CNIC'],
                    ['Key' => 'Date Time', 'Value' => $dateTime, 'MappingName' => 'Date Time'],
                    ['Key' => 'Retrieval Reference Number', 'Value' => $in_retrieval_ref_no, 'MappingName' => ' Retrieval Reference Number '],
                    ['Key' => 'Transaction Type', 'Value' => 'RWCR', 'MappingName' => ' Transaction Type '],
                    ['Key' => 'IsOriginalCnicSeen', 'Value' => 'True', 'MappingName' => ' IsOriginalCnicSeen '],
                    ['Key' => 'Segment ID', 'Value' => 'SWHC', 'MappingName' => 'Segment ID'],
                ],
            ];

            $responseBodyInquiry = \App\Services\HcbopBopApiClient::inquiry($bodyInQuiry, (string) $pwdpinfos->account_no);
            echo 'Inquiry Check, ' . $pwdpinfos->pwdpinfos_id . "\n";

            $responseCode = $responseBodyInquiry['responseCode'] ?? null;
            $responseMessage = $responseBodyInquiry['responseMessage'] ?? '';
            $retrieval_Reference_Number = $responseBodyInquiry['retrieval_Reference_Number'] ?? '';
            $InQuiryAccount = $responseBodyInquiry['data']['account'] ?? null;

            // Inquiry response always saved; stats.inquiry always increments (200 or error)
            $in_resp = new HcbopinquiryResponses();
            $in_resp->pwdpinfos_id = $pwdpinfos->pwdpinfos_id;
            $in_resp->cnic = $pwdpinfos->cnic;
            $in_resp->responseCode = $responseCode;
            $in_resp->responseMessage = $responseMessage;
            $in_resp->retrieval_Reference_Number = $retrieval_Reference_Number;
            $in_resp->account_no = $InQuiryAccount;
            $in_resp->save();

            HcbopStats::updateOrCreate(
                ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                ['cnic' => $pwdpinfos->cnic]
            )->increment('inquiry', 1);

            if ($responseCode == '200') {
                HcAccounts::updateOrCreate(
                    ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                    ['apicheck' => (string) $transactionNo]
                );

                $HcBopStats = HcbopStats::where('pwdpinfos_id', $pwdpinfos->pwdpinfos_id)->first();
                if ($pwdpinfos->transaction_no == ($HcBopStats->topup ?? null)) {
                    // already topped up to this level
                } elseif (($responseBodyInquiry['data']['account'] ?? null) == $pwdpinfos->account_no) {
                    while (true) {
                        $stan = rand(1000000000000000, 9999999999999999);
                        if (!Hctopup::where('topup_stan', $stan)->exists()) {
                            Hctopup::create([
                                'pwdpinfos_id' => $pwdpinfos->pwdpinfos_id,
                                'cnic' => $pwdpinfos->cnic,
                                'phone' => $pwdpinfos->phone,
                                'topup_stan' => $stan,
                            ]);
                            break;
                        }
                    }

                    $pwdId = (int) $pwdpinfos->pwdpinfos_id;
                    if ($this->countValidSuccessfulTopups($pwdId) == $priorTopups) {
                        $bodyTopup = [
                            'Channel' => 'BLB',
                            'RequestDate' => $date,
                            'Stan' => $stan,
                            'Prefix' => '0214',
                            'Product' => 'SWHC',
                            'URLType' => 'TopUp',
                            'RequestParams' => [
                                ['Key' => 'Mobile Number', 'Value' => $pwdpinfos->phone, 'MappingName' => 'Mobile Number'],
                                ['Key' => 'CNIC', 'Value' => $pwdpinfos->cnic, 'MappingName' => 'CNIC'],
                                ['Key' => 'Date Time', 'Value' => $dateTime, 'MappingName' => 'Date Time'],
                                ['Key' => 'Segment ID', 'Value' => 'SWHC', 'MappingName' => 'Segment ID'],
                                ['Key' => 'AccountNo', 'Value' => $pwdpinfos->account_no, 'MappingName' => 'AccountNo'],
                                ['Key' => 'Amount', 'Value' => $pwdpinfos->transfer_amount, 'MappingName' => 'Amount'],
                            ],
                        ];

                        $topUpResult = \App\Services\HcbopBopApiClient::topUp($bodyTopup);
                        $TopUpResponse = $topUpResult['body'];
                        echo "<br>";
                        echo 'Topup Response, ' . ($TopUpResponse->responseMessage ?? '') . "\n";

                        $trans_resp = new HcboptransResponses();
                        $trans_resp->pwdpinfos_id = $pwdpinfos->pwdpinfos_id;
                        $trans_resp->cnic = $pwdpinfos->cnic;
                        $trans_resp->responseCode = $TopUpResponse->responseCode ?? null;
                        $trans_resp->responseMessage = $TopUpResponse->responseMessage ?? '';
                        $trans_resp->retrieval_Reference_Number = $TopUpResponse->retrieval_Reference_Number ?? '';
                        $trans_resp->save();

                        if (($TopUpResponse->responseCode ?? null) == '200') {
                            HcbopStats::updateOrCreate(
                                ['pwdpinfos_id' => $pwdpinfos->pwdpinfos_id],
                                ['cnic' => $pwdpinfos->cnic]
                            )->increment('topup', 1);
                        }
                    }
                }
            } else {
                echo 'no data';
            }

            echo 'done1';
        }

        echo 'done2';

        return Command::SUCCESS;
    }
}
