<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NotificationLog;
use App\Models\Transaction;
use App\Models\UserLogin;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ReportController extends Controller
{
    public function transaction(Request $request, $userId = null)
    {
        $page_title = 'Transaction Logs';

        $remarks = Transaction::distinct('remark')->orderBy('remark')->get('remark');

        $transactions = Transaction::searchable(['trx','user:username'])->filter(['trx_type','remark'])->dateFilter()->orderBy('id','desc')->with('user');
        if ($userId) {
            $transactions = $transactions->where('user_id', $userId);
        }
        $transactions = $transactions->paginate(getPaginate());

        return Inertia::render('admin/reports/transactions', [
            'title'        => $page_title,
            'transactions' => $transactions,
            'remarks'      => $remarks
        ]);
    }

    public function loginHistory(Request $request)
    {
        $page_title = 'User Login History';
        $loginLogs = UserLogin::orderBy('id','desc')->searchable(['user:username'])->dateFilter()->with('user')->paginate(getPaginate());
        return Inertia::render('admin/reports/logins', [
            'title'   => $page_title,
            'logs'    => $loginLogs,
        ]);
    }

    public function loginIpHistory($ip)
    {
        $page_title = 'Login by - ' . $ip;
        $loginLogs = UserLogin::where('user_ip',$ip)->orderBy('id','desc')->with('user')->paginate(getPaginate());
        return Inertia::render('admin/reports/logins', [
            'title'   => $page_title,
            'logs'    => $loginLogs,
            'ip'      => $ip
        ]);
    }

    public function notificationHistory(Request $request){
        $page_title = 'Notification History';
        $logs = NotificationLog::orderBy('id','desc')->searchable(['user:username'])->dateFilter()->with('user')->paginate(getPaginate());

        return Inertia::render('admin/reports/notification_history', compact('page_title', 'logs')); 
    }

    public function emailDetails($id){
        $page_title = 'Email Details';
        $email = NotificationLog::findOrFail($id);
        return Inertia::render('admin/reports/email_details', [
            'title'   => $page_title,
            'email'   => $email,
        ]);
    }
}
