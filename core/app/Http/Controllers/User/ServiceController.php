<?php

namespace App\Http\Controllers\User;

use App\HostingModule\HostingManager;
use App\Http\Controllers\Controller;
use App\Models\Hosting;
use App\Models\CancelRequest;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ServiceController extends Controller{
    
    public function list(){
        $page_title = 'Service List';
        $services = Hosting::whereBelongsTo(auth()->user())->searchable(['domain'])->orderBy('id', 'DESC')->with('product.serviceCategory')->paginate(getPaginate());

        view()->share(compact('page_title'));
        return Inertia::render('user/service/list', compact('page_title', 'services'));
    }


    public function details($id){

        $page_title = 'Service Details';
        $service = Hosting::whereBelongsTo(auth()->user())->with('hostingConfigs.select', 'hostingConfigs.option', 'product.getConfigs.group.options')->findOrFail($id);

        $server = @$service->server;
        $server_group = @$server->group;
        
        $execute = HostingManager::init($server_group)->accountSummary($service);
        $account_summary = @$execute['processed_data'];
        $cancel_requests = CancelRequest::type();

        $product = $service->product;
        $status = $service->status;  
        $disk_usage = @$account_summary['disk_usage_percent'];
        $has_account = @$execute['raw_data'];

        // Get latest overdue invoice for this service
        $invoice_overdue = $service->invoices()->where('status', 2)->where('due_date', '<', now())->orderBy('due_date', 'DESC')->first();
        
        //dd($invoice_overdue);
        $csrf_token = csrf_token();

        return Inertia::render('user/service/details', compact(
            'page_title',  'service',  'account_summary',
            'server', 'server_group', 'status', 'disk_usage', 'has_account', 'cancel_requests',
            'product', 'invoice_overdue', 'csrf_token'
        ));
    }

    public function cancelRequest(Request $request){

        $request->validate([ 
            'id' => 'required|integer',
            'reason' => 'required',
            'cancellation_type' => 'required|in:'.CancelRequest::type(true),
        ]);

        $service = Hosting::whereBelongsTo(auth()->user())->whereDoesntHave('cancelRequest')->findOrFail($request->id);

        $cancelRequest = new CancelRequest();
        $cancelRequest->user_id = auth()->user()->id;
        $cancelRequest->hosting_id = $service->id;
        $cancelRequest->reason = $request->reason;
        $cancelRequest->type = $request->cancellation_type; 
        /**
        * For knowing about the type 
        * @see \App\Models\CancelRequest go to type method 
        */
        $cancelRequest->save();

        $notify[] = ['success', 'Your cancellation request submitted successfully'];
        return back()->withNotify($notify);
    }

}
