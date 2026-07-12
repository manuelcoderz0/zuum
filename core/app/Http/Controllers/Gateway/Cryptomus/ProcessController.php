<?php

namespace App\Http\Controllers\Gateway\Cryptomus;

use App\Constants\Status;
use App\Models\Deposit;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Gateway\PaymentController;
use Illuminate\Http\Request;

class ProcessController extends Controller
{
    public static function process($deposit)
    {
        $merchantId = "07ff888f-adaf-4cde-8eeb-18ccc89f3f65";
        $apiKey = "CcxzCCqln7riA2SI5Y9A6r48Shn12Pwl0I11HdzyiOPVStfQ8al0onGUCDICozU1yZ78PE7FDGzlZtWqf7be5NkSIHT9rAtFAwtswpPAgoTnq745WQnkyBbmT6JlpBW7";
        
        $data = [
            'amount' => (string)$deposit->final_amount,
            'currency' => $deposit->method_currency,
            'order_id' => $deposit->trx,
            'url_return' => route('user.deposit.index'),
            'url_success' => route('user.deposit.history'),
            'url_callback' => route('ipn.Cryptomus'),
            'is_payment_multiple' => true,
            'lifetime' => 7200,
            'subtract' => 0,
        ];
        
        $url = 'https://api.cryptomus.com/v1/payment';
        $body = json_encode($data, JSON_UNESCAPED_UNICODE);
        
        $sign = md5(base64_encode($body) . $apiKey);
        
        $headers = [
            'Accept: application/json',
            'Content-Type: application/json;charset=UTF-8',
            'Content-Length: ' . strlen($body),
            'merchant: ' . $merchantId,
            'sign: ' . $sign
        ];
        
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_POST => 1,
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_RETURNTRANSFER => 1,
        ]);
        
        $result = curl_exec($ch);
        //$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($result === false) {
            $send['error'] = true;
            $send['message'] = 'Failed to connect to payment gateway.';
            $send['view'] = '';
            return json_encode($send);
        }
        
        $response = json_decode($result, true);
        
        if ($response && isset($response['state']) && $response['state'] == 0 && isset($response['result']['url'])) {
            // Use redirect view component to handle external redirect properly
            // Cryptomus will send webhook to url_callback (ipn.Cryptomus) when payment is completed
            $send['redirect_url'] = $response['result']['url'];
            $send['view'] = 'user/payment/redirect';
        } else {
            $send['error'] = true;
            $errorMessage = isset($response['message']) ? $response['message'] : 'Some problem occurred with Cryptomus API.';
            $send['message'] = $errorMessage;
            $send['view'] = '';
        }
        
        return json_encode($send);
    }

    public function ipn(Request $request)
    {
        $apiKey = "CcxzCCqln7riA2SI5Y9A6r48Shn12Pwl0I11HdzyiOPVStfQ8al0onGUCDICozU1yZ78PE7FDGzlZtWqf7be5NkSIHT9rAtFAwtswpPAgoTnq745WQnkyBbmT6JlpBW7";
        
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);
        
        if (!$data || !isset($data['sign']) || !isset($data['order_id'])) {
            http_response_code(400);
            die('Invalid webhook data');
        }

        $deposit = Deposit::where('trx', $data['order_id'])
                         ->where('status', Status::PAYMENT_INITIATE)
                         ->first();
        
        $sign = $data['sign'] ?? '';
        unset($data['sign']);
        
        if ($sign !== md5(base64_encode(json_encode($data, JSON_UNESCAPED_UNICODE)) . $apiKey)) {
            http_response_code(403);
            die('Hash Verification Failure');
        }
        
        $success = !empty($data['is_final']) && 
                   ($data['status'] === 'paid' || 
                    $data['status'] === 'paid_over' || 
                    $data['status'] === 'wrong_amount');
        
        if (!$success) {
            $notify[] = ['error', 'Payment not confirmed'];
            return redirect($deposit->success_url)->withNotify($notify);
        } 
        
        if (!$deposit) {
            //http_response_code(404);
            $notify[] = ['error', 'Deposit not found'];
            return redirect($deposit->success_url)->withNotify($notify);
        }
        
        $paymentAmount = $data['amount'];
        
        if ($data['status'] === 'paid_over' && isset($data['payment_amount'])) {
            $paymentAmount = $data['payment_amount'];
            
            if ($paymentAmount < $data['amount']) {
                $paymentAmount = $data['amount'];
            }
        }
        
        if ($paymentAmount != $deposit->amount) {
            $deposit->amount = $paymentAmount;
            $deposit->save();
        }
        
        PaymentController::userDataUpdate($deposit);
        
    }
}
