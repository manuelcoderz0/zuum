<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Gateway\PaymentController;
use App\Models\Deposit;
use App\Models\Gateway;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DepositController extends Controller {
    public function pending($userId = null) {
        $page_title = 'Pending Payments';
        $deposits  = $this->depositData('pending', userId: $userId);
        return Inertia::render('admin/deposit/log', [
            'title'    => $page_title,
            'deposits' => $deposits
        ]);
    }

    public function approved($userId = null) {
        $page_title = 'Approved Payments';
        $deposits  = $this->depositData('approved', userId: $userId);
        return Inertia::render('admin/deposit/log', [
            'title'    => $page_title,
            'deposits' => $deposits
        ]);
    }

    public function successful($userId = null) {
        $page_title = 'Successful Payments';
        $deposits  = $this->depositData('successful', userId: $userId);
        return Inertia::render('admin/deposit/log', [
            'title'    => $page_title,
            'deposits' => $deposits
        ]);
    }

    public function rejected($userId = null) {
        $page_title = 'Rejected Payments';
        $deposits  = $this->depositData('rejected', userId: $userId);
        return Inertia::render('admin/deposit/log', [
            'title'    => $page_title,
            'deposits' => $deposits
        ]);
    }

    public function initiated($userId = null) {
        $page_title = 'Initiated Payments';
        $deposits  = $this->depositData('initiated', userId: $userId);
        return Inertia::render('admin/deposit/log', [
            'title'    => $page_title,
            'deposits' => $deposits
        ]);
    }

    public function deposit($userId = null) {
        $page_title   = 'Payments History';
        $depositData = $this->depositData($scope = null, $summary = true, userId: $userId);
        $deposits    = $depositData['data'];
        $summary     = $depositData['summary'];
        $successful  = $summary['successful'];
        $pending     = $summary['pending'];
        $rejected    = $summary['rejected'];
        $initiated   = $summary['initiated'];
        return Inertia::render('admin/deposit/log', [
            'title'      => $page_title,
            'deposits'   => $deposits,
            'successful' => $successful,
            'pending'    => $pending,
            'rejected'   => $rejected,
            'initiated'  => $initiated
        ]);
    }

    protected function depositData($scope = null, $summary = false, $userId = null) {
        if ($scope) {
            $deposits = Deposit::$scope()->with(['user', 'gateway']);
        } else {
            $deposits = Deposit::with(['user', 'gateway']);
        }

        if ($userId) {
            $deposits = $deposits->where('user_id', $userId);
        }

        $deposits = $deposits->searchable(['trx', 'user:username'])->dateFilter();

        $request = request();

        if ($request->method) {
            if ($request->method != Status::GOOGLE_PAY) {
                $method   = Gateway::where('alias', $request->method)->firstOrFail();
                $deposits = $deposits->where('method_code', $method->code);
            } else {
                $deposits = $deposits->where('method_code', Status::GOOGLE_PAY);
            }
        }

        if (!$summary) {
            return $deposits->orderBy('id', 'desc')->paginate(getPaginate());
        } else {
            $successful = clone $deposits;
            $pending    = clone $deposits;
            $rejected   = clone $deposits;
            $initiated  = clone $deposits;

            $successfulSummary = $successful->where('status', Status::PAYMENT_SUCCESS)->sum('amount');
            $pendingSummary    = $pending->where('status', Status::PAYMENT_PENDING)->sum('amount');
            $rejectedSummary   = $rejected->where('status', Status::PAYMENT_REJECT)->sum('amount');
            $initiatedSummary  = $initiated->where('status', Status::PAYMENT_INITIATE)->sum('amount');

            return [
                'data'    => $deposits->orderBy('id', 'desc')->paginate(getPaginate()),
                'summary' => [
                    'successful' => $successfulSummary,
                    'pending'    => $pendingSummary,
                    'rejected'   => $rejectedSummary,
                    'initiated'  => $initiatedSummary,
                ],
            ];
        }
    }

    public function details($id) {
        $deposit   = Deposit::where('id', $id)->with(['user', 'gateway'])->firstOrFail();
        $page_title = $deposit->user->username . ' requested ' . showAmount($deposit->amount);
        $details   = ($deposit->detail != null) ? json_encode($deposit->detail) : null;
        
        return Inertia::render('admin/deposit/detail', [
            'title'    => $page_title,
            'deposit'  => $deposit,
            'details'  => $details,
        ]);
    }

    public function approve($id) {
        $deposit = Deposit::where('id', $id)->where('status', Status::PAYMENT_PENDING)->firstOrFail();

        PaymentController::userDataUpdate($deposit, true);

        $notify[] = ['success', 'Payment request approved successfully'];

        return to_route('admin.deposit.pending')->withNotify($notify);
    }

    public function reject(Request $request) {
        $request->validate([
            'id'      => 'required|integer',
            'message' => 'required|string|max:255',
        ]);
        $deposit = Deposit::with('subscription')->where('id', $request->id)->where('status', Status::PAYMENT_PENDING)->firstOrFail();

        $deposit->admin_feedback = $request->message;
        $deposit->status         = Status::PAYMENT_REJECT;
        $deposit->save();

        $subscription         = $deposit->subscription;
        $subscription->status = Status::PAYMENT_REJECT;
        $subscription->save();

        notify($deposit->user, 'DEPOSIT_REJECT', [
            'method_name'       => $deposit->methodName(),
            'method_currency'   => $deposit->method_currency,
            'method_amount'     => showAmount($deposit->final_amount, currencyFormat: false),
            'amount'            => showAmount($deposit->amount, currencyFormat: false),
            'charge'            => showAmount($deposit->charge, currencyFormat: false),
            'rate'              => showAmount($deposit->rate, currencyFormat: false),
            'trx'               => $deposit->trx,
            'rejection_message' => $request->message,
        ]);

        $notify[] = ['success', 'Payment request rejected successfully'];
        return to_route('admin.deposit.pending')->withNotify($notify);

    }
}
