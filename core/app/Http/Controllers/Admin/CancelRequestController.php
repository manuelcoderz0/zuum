<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CancelRequest;
use Carbon\Carbon;
use Inertia\Inertia;

class CancelRequestController extends Controller{

    protected function with($with = []){
        $array = ['service.user', 'service.product.serviceCategory'];
        return array_merge($array, $with);
    }

    public function allRequests(Request $request){
        $page_title = 'All Cancellation Requests';
        $cancel_requests = $this->data();
        return Inertia::render('admin/cancel_request/all', [
            'title'    => $page_title,
            'cancel_requests'  => $cancel_requests,
        ]);
    }

    public function pending(){
        $page_title = 'Pending Cancellation Requests';
        $cancel_requests = $this->data('pending');
        return Inertia::render('admin/cancel_request/all', [
            'title'    => $page_title,
            'cancel_requests'  => $cancel_requests,
        ]);
    }

    public function completed(){
        $page_title = 'Completed Cancellation Requests';
        $cancel_requests = $this->data('completed');
        return Inertia::render('admin/cancel_request/all', [
            'title'    => $page_title,
            'cancel_requests'  => $cancel_requests,
        ]);
    }

    public function cancel(Request $request){

        $request->validate([
            'id'=>'required'
        ]);

        $findCancelRequest = CancelRequest::pending()->findOrFail($request->id);
        $findCancelRequest->status = 1; //Completed
        /**
        * For knowing about the status 
        * @see \App\Models\CancelRequest go to status method 
        */
        $findCancelRequest->save();

        $service = $findCancelRequest->service;
        $service->status = 5; //Cancelled 
        /**
        * For knowing about the status 
        * @see \App\Models\Hosting go to status method 
        */
        $service->save();
   
        $notify[] = ['success', 'Mark as cancellation successfully'];
        return back()->withNotify($notify);
    }

    public function delete(Request $request){

        $request->validate([
            'id'=>'required'
        ]);

        CancelRequest::findOrFail($request->id)->delete();
   
        $notify[] = ['success', 'Deleted cancellation request successfully'];
        return back()->withNotify($notify);
    }

    protected function data($scope = null){

        if($scope){
            $invoices = CancelRequest::$scope()->with($this->with());
        }else{
            $invoices = CancelRequest::with($this->with());
        }

        $invoices = $invoices->searchable(['user:username'])->dateFilter()->orderBy('id','desc')->paginate(getPaginate());
        return $invoices;
    }
 
}
