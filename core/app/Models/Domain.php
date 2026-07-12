<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Domain extends Model
{
    use HasFactory; 

    protected $casts = ['next_invoice_date'=>'date', 'expiry_date'=>'date', 'next_due_date'=>'date', 'reg_date'=>'date', 'last_cron'=>'datetime']; 

    protected $appends = ['show_status', 'register_id'];

    public function scopeActive($query){
        return $query->where('status', 1);
    }

    public function details(){
        return $this->hasOne(InvoiceItem::class);
    }

    public function deposit(){ 
        return $this->belongsTo(Deposit::class, 'deposit_id');
    }

    public function hosting(){ 
        return $this->belongsTo(Hosting::class, 'hosting_id');
    }

    public function invoices(){
        return $this->hasMany(Invoice::class, 'domain_id');
    }

    public function user(){ 
        return $this->belongsTo(User::class, 'user_id');
    }

    public function register(){ 
        return $this->belongsTo(DomainRegister::class, 'domain_register_id');
    }

    public function showStatus(): Attribute{
    
        return new Attribute(
            get: function(){
           
                $class = "inline-flex items-center px-1.5 py-0 rounded text-xs font-medium border";
                $text = 'N/A'; 
        
                if ($this->status == 1){
                    $class .= 'border-green-300 bg-green-200 text-green-400';
                    $text = Self::status()[1];
                }
                elseif ($this->status == 2){
                    $class .= 'border-yellow-300 bg-yellow-200 text-yellow-400';
                    $text = Self::status()[2];
                }
                elseif ($this->status == 3){
                    $class .= 'border-indigo-300 bg-indigo-200 text-indigo-400';
                    $text = Self::status()[3];
                }
                elseif ($this->status == 4){
                    $class .= 'border-red-300 bg-red-200 text-red-400';
                    $text = Self::status()[4];
                }
                elseif ($this->status == 5){
                    $class .= 'border-gray-300 bg-gray-200 text-gray-400';
                    $text = Self::status()[5];
                }
                
                return "<span class='$class'>" . trans($text) . "</span>";
            }
        );
    }

    public function getRegisterIdAttribute(){
    
        return $this->domain_register_id;
    }


    public static function status($implode = false){ 

        $status = [
            1=> trans('Active'),
            2=> trans('Pending'), 
            3=> trans('Progress'),
            4=> trans('Expired'), 
            5=> trans('Cancelled'),
        ];

        if($implode){
            return implode(',', array_keys($status));
        }

        return $status;
    }

}



 