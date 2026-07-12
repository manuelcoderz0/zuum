<?php

namespace App\Http\Controllers\Gateway\Monnify;

use App\Constants\Status;
use App\Models\Deposit;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Gateway\PaymentController;
use Illuminate\Http\Request;

class ProcessController extends Controller
{
    /*
     * Monnify Gateway
     */

    public static function process($deposit)
    {
        $monnifyAcc = json_decode($deposit->gatewayCurrency()->gateway_parameter);
        
        $send['api_key'] = $monnifyAcc->api_key;
        $send['contract_code'] = $monnifyAcc->contract_code;
        $send['amount'] = round($deposit->final_amount,2);
        $send['currency'] = $deposit->method_currency;
        $send['customer_name'] = auth()->user()->fullname;
        $send['customer_email'] = auth()->user()->email;
        $send['customer_phone'] = auth()->user()->mobileNumber;
        $send['ref'] = $deposit->trx;
        $send['description'] = "Pay to ZuumHost";
        
        
        $alias = $deposit->gateway->alias;
        $send['view'] = 'user/payment/'.$alias;
        return json_encode($send);
        
    }




    public function ipn(Request $request)
    {
        $request->validate([
            'reference' => 'required',
            'trxref' => 'required',
        ]);

        $deposit = Deposit::where('trx', $request->reference)->orderBy('id', 'DESC')->first();
        
        if (!$deposit) {
            $notify[] = ['error', 'Transaction not found'];
            return redirect()->route('user.deposit.history')->withNotify($notify);
        }
        
        $track = $request->trxref;

        $monnifyAcc = json_decode($deposit->gatewayCurrency()->gateway_parameter);

        $query = array(
            "secretKey" =>  $monnifyAcc->secret_key,
            "trx" => $track
        );

        $dataString = json_encode($query);

        $apiKey = $monnifyAcc->api_key;
        $secretKey = $monnifyAcc->secret_key;
        $url = "https://api.monnify.com/api/v1/merchant/transactions/query?paymentReference={$track}";
        $headers = [
            "Authorization: Basic " . base64_encode($apiKey . ':' . $secretKey)
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        curl_close($ch);

        $response = json_decode($response);

        if ($response && $response->requestSuccessful && $response->responseMessage == "success") {
            $responseBody = $response->responseBody;
            
            if ($responseBody->paymentStatus == "PAID" && 
                $responseBody->amountPaid == round($deposit->final_amount, 2) && 
                $responseBody->currencyCode == $deposit->method_currency && 
                $deposit->status == Status::PAYMENT_INITIATE) {
                
                PaymentController::userDataUpdate($deposit);
                $notify[] = ['success', 'Payment captured successfully'];
                return redirect($deposit->success_url)->withNotify($notify);
            } else {
                $notify[] = ['error', 'Payment verification failed. Invalid amount or currency.'];
                return redirect($deposit->failed_url)->withNotify($notify);
            }
        } else {
            $notify[] = ['error', 'Payment verification failed. Unable to verify transaction.'];
            return redirect($deposit->failed_url)->withNotify($notify);
        }


    }
}
