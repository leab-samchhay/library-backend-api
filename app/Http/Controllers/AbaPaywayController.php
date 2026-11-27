<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AbaPaywayController extends Controller
{
    public function createQrPayment(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'fine_id' => 'nullable|integer',
        ]);

        $merchantId = config('services.aba.merchant_id', 'ec438902');
        $apiKey = config('services.aba.api_key', 'fake_api_key_for_testing');
        $mode = config('services.aba.mode', 'sandbox');

        $reqTime = now()->format('YmdHis');
        $tranId = 'TXN-'.time();
        $amount = number_format((float) $request->amount, 2, '.', '');

        $strToHash = $reqTime.$merchantId.$tranId.$amount;
        $hash = base64_encode(hash_hmac('sha512', $strToHash, $apiKey, true));

        $khqrString = sprintf(
            '00020101021229300016abaa.kh.payment0106%s52045999530384054%02d%s5802KH5911BBU LIBRARY6010SIEM REAP62180114%s6304ABCD',
            $merchantId,
            strlen($amount),
            $amount,
            $tranId
        );

        return response()->json([
            'status' => 'success',
            'data' => [
                'merchant_id' => $merchantId,
                'merchant_name' => 'BUILD BRIGHT UNIVERSITY LIBRARY',
                'tran_id' => $tranId,
                'req_time' => $reqTime,
                'amount' => $amount,
                'currency' => 'USD',
                'hash' => $hash,
                'qr_string' => $khqrString,
                'mode' => $mode,
            ],
            'message' => 'ABA KHQR generated successfully',
        ]);
    }

    public function checkTransaction(Request $request)
    {
        $request->validate([
            'tran_id' => 'required|string',
        ]);

        $tranId = $request->tran_id;

        Log::info('Fake ABA PayWay check-transaction called', [
            'tran_id' => $tranId,
        ]);

        return response()->json([
            'status' => 0,
            'message' => 'Transaction completed successfully (Test / Sandbox Mode)',
            'data' => [
                'tran_id' => $tranId,
                'payment_status' => 'PAID',
                'payment_method' => 'ABA KHQR',
            ],
        ]);
    }
}
