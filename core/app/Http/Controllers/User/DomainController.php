<?php

namespace App\Http\Controllers\User;

use App\Domain\Register;
use App\Http\Controllers\Controller;
use App\Models\Domain;
use App\Models\DomainSetup;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DomainController extends Controller{
    
    public function list(){
        $page_title = 'Domain List';
        $domains = Domain::searchable(['domain'])->whereBelongsTo(auth()->user())->orderBy('id', 'DESC')->paginate(getPaginate());
        
        view()->share(compact('page_title'));
        return Inertia::render('user/domain/list', compact('page_title', 'domains'));
    }

    public function details($id){
        $domain = Domain::whereBelongsTo(auth()->user())->findOrFail($id);
        $page_title = 'Domain Details';

        // Get latest overdue invoice for this service
        $invoice_overdue = $domain->invoices()->where('status', 2)->where('due_date', '<', now())->orderBy('due_date', 'DESC')->first();
        $register = $domain->register;

        $renew_pricing = DomainSetup::active()->where('extension', '.'.explode('.', @$domain->domain)[1])->with('pricing')->first()->pricing->renewPrice() ?? [];
        
        view()->share(compact('page_title'));
        return Inertia::render('user/domain/details', compact('page_title', 'domain', 'invoice_overdue', 'register', 'renew_pricing'));
    }

    public function nameServerUpdate(Request $request){

        $request->validate([
            'domain_id'=>'required|integer',
            'ns1'=>'required',
            'ns2'=>'required'
        ]);

        $domain = Domain::whereBelongsTo(auth()->user())->findOrFail($request->domain_id);
    
        if(!@$domain->register->alias){
            $notify[] = ['error', 'Sorry, Something went wrong'];
            return back()->withNotify($notify);
        }

        $register = new Register($domain->register->alias); //The Register is a class
        $register->domain = $domain;
        $register->request = $request;
        $register->command = 'changeNameservers';
        $execute = $register->run();
     
        if(!$execute['success']){
            $notify[] = ['error', $execute['message']];
            return back()->withNotify($notify);
        }
     
        $notify[] = ['success', 'Changed nameservers successfully'];
        return back()->withNotify($notify);
    }

    public function getcode(Request $request){
        
        $request->validate([
            'domain_id'=>'required|integer',
        ]);

        $domain = Domain::whereBelongsTo(auth()->user())->findOrFail($request->domain_id);
    
        if(!@$domain->register->alias){
            $notify[] = ['error', 'Sorry, Something went wrong'];
            return back()->withNotify($notify);
        }

        $register = new Register($domain->register->alias); //The Register is a class
        $register->domain = $domain;
        $register->request = $request;
        $register->command = 'authCode';
        $execute = $register->run();
     
        if(!$execute['success']){
            $notify[] = ['error', $execute['message']];
            return back()->withNotify($notify);
        }
     
        $notify[] = ['success', 'Authcode retrieved successfully'];
        return back()->withNotify($notify);
    }

    public function registrar_lock(Request $request){
        //dd($request->all());
        $request->validate([
            'domain_id'=>'required|integer'
        ]);

        $domain = Domain::whereBelongsTo(auth()->user())->findOrFail($request->domain_id);
    
        if(!@$domain->register->alias){
            $notify[] = ['error', 'Sorry, Something went wrong'];
            return back()->withNotify($notify);
        }

        $register = new Register($domain->register->alias); //The Register is a class
        $register->domain = $domain;
        $register->request = $request;
        $register->command = 'registrarLock';
        $execute = $register->run();
     
        if(!$execute['success']){
            $notify[] = ['error', $execute['message']];
            return back()->withNotify($notify);
        }
     
        $notify[] = ['success', 'Domain lock status updated successfully'];
        return back()->withNotify($notify);
    }

    public function contact($id){
        
        $domain = Domain::whereBelongsTo(auth()->user())->findOrFail($id);
        $page_title = 'Contact Information';

        if(!$domain->register){
            $notify[] = ['error', 'Sorry, There is no domain register'];
            return redirect()->route('user.domain.details', $domain->id)->withNotify($notify);
        }

        $register = new Register($domain->register->alias); //The Register is a class
        $register->domain = $domain;
        $register->command = 'getContact';
        $execute = $register->run();

        if(!$execute['success']){
            $notify[] = ['error', $execute['message']];
            return back()->withNotify($notify);
        }

        $contact_info = $execute['response'];
        $countries = json_decode(file_get_contents(resource_path('views/partials/country.json')));

        return Inertia::render('user/domain/contact/'.$domain->register->alias, compact('page_title', 'domain', 'countries', 'contact_info'));
    }

    public function contactUpdate(Request $request){

        $domain = Domain::whereBelongsTo(auth()->user())->findOrFail($request->domain_id); 

        if(!$domain->register){
            $notify[] = ['error', 'Sorry, There is no domain register'];
            return redirect()->route('user.domain.details', $domain->id)->withNotify($notify);
        }

        $register = new Register($domain->register->alias); //The Register is a class
        $register->domain = $domain;
        $register->request = $request;
        $register->command = 'setContact';
        $execute = $register->run();

        if(!$execute['success']){
            $notify[] = ['error', $execute['message']];
            return back()->withNotify($notify);
        }
     
        $notify[] = ['success', 'The changes to the domain were saved successfully'];
        return back()->withNotify($notify);
    }

}
