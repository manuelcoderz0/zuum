<?php

namespace App\Models;

use App\Constants\Status;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Deposit extends Model
{

    protected $casts = [
        'detail' => 'object'
    ];

    protected $hidden = ['detail'];

    protected $appends = ['status_badge'];

    public function invoice(){
        return $this->belongsTo(Invoice::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function gateway()
    {
        return $this->belongsTo(Gateway::class, 'method_code', 'code');
    }

    public function methodName(){
        if ($this->method_code < 5000) {
            $methodName = @$this->gatewayCurrency()->name;
        }else{
            $methodName = 'Google Pay';
        }
        return $methodName;
    }

    public function statusBadge(): Attribute
    {
        return new Attribute(function(){
            $html = '';
            if($this->status == Status::PAYMENT_PENDING){
                $html = '
                    <span class="inline-flex items-center px-1.5 py-0 rounded text-xs font-medium border border-yellow-300 bg-yellow-200 text-yellow-400">
                        <span class="w-2 h-2 mr-1 bg-yellow-400 rounded-full"></span>
                        '.trans('Pending').'
                    </span>
                ';
            }
            elseif($this->status == Status::PAYMENT_SUCCESS && $this->method_code >= 1000 && $this->method_code <= 5000){
                $html = '
                    <span>
                        <span class="inline-flex items-center px-1.5 py-0 rounded text-xs font-medium border border-green-300 bg-green-200 text-green-400">
                            <span class="w-2 h-2 mr-1 bg-green-400 rounded-full"></span>
                            '.trans('Approved').'
                        </span>
                        <br>'.diffForHumans($this->updated_at).'
                    </span>
                ';
            }
            elseif($this->status == Status::PAYMENT_SUCCESS && ($this->method_code < 1000 || $this->method_code >= 5000)){
                $html = '
                    <span class="inline-flex items-center px-1.5 py-0 rounded text-xs font-medium border border-green-300 bg-green-200 text-green-400">
                        <span class="w-2 h-2 mr-1 bg-green-400 rounded-full"></span>
                        '.trans('Succeed').'
                    </span>
                ';
            }
            elseif($this->status == Status::PAYMENT_REJECT){
                $html = '
                    <span>
                        <span class="inline-flex items-center px-1.5 py-0 rounded text-xs font-medium border border-red-300 bg-red-200 text-red-400">
                            <span class="w-2 h-2 mr-1 bg-red-400 rounded-full"></span>
                            '.trans('Rejected').'
                        </span>
                        <br>'.diffForHumans($this->updated_at).'
                    </span>
                ';
            }else{
                $html = '
                    <span class="inline-flex items-center px-1.5 py-0 rounded text-xs font-medium border border-gray-300 bg-gray-200 text-gray-400">
                        <span class="w-2 h-2 mr-1 bg-gray-400 rounded-full"></span>
                        '.trans('Initiated').'
                    </span>
                ';
            }
            return $html;
        });
    }

    // scope
    public function gatewayCurrency()
    {
        return GatewayCurrency::where('method_code', $this->method_code)->where('currency', $this->method_currency)->first();
    }

    public function baseCurrency()
    {
        return @$this->gateway->crypto == Status::ENABLE ? 'USD' : $this->method_currency;
    }

    public function scopePending($query)
    {
        return $query->where('method_code','>=',1000)->where('status', Status::PAYMENT_PENDING);
    }

    public function scopeRejected($query)
    {
        return $query->where('method_code','>=',1000)->where('status', Status::PAYMENT_REJECT);
    }

    public function scopeApproved($query)
    {
        return $query->where('method_code','>=',1000)->where('method_code','<',5000)->where('status', Status::PAYMENT_SUCCESS);
    }

    public function scopeSuccessful($query)
    {
        return $query->where('status', Status::PAYMENT_SUCCESS);
    }

    public function scopeInitiated($query)
    {
        return $query->where('status', Status::PAYMENT_INITIATE);
    }
}
