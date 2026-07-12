<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use App\Traits\GlobalStatus;

class Product extends Model 
{
    use HasFactory, GlobalStatus;
    protected $appends = ['service_category_name', 'server_groups', 'show_domain_register', 'show_status', 'show_payment_type'];
 
    public function configures() {
        return $this->belongsToMany(ProductConfiguration::class, 'product_configurations', 'product_id', 'configurable_group_id');
    } 
  
    public function getConfigs() {   
        return $this->hasMany(ProductConfiguration::class);
    } 
    
 
    public function price() {
        return $this->hasOne(Pricing::class);
    }

    public function serverGroup() {
        return $this->belongsTo(ServerGroup::class, 'server_group_id'); 
    }

    public function serviceCategory() { 
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    protected function serviceCategoryName(): Attribute
    {
        return new Attribute(
            get: fn() => $this->serviceCategory?->name ?? '—'
        );
    }

    public function getServerGroupsAttribute()
    {
        // Return serialized structure for Inertia
        if (!$this->serverGroup) return null;

        return [
            'id' => $this->serverGroup->id,
            'name' => $this->serverGroup->name,
            'get_type' => $this->serverGroup->get_type, // optional, from ServerGroup accessor
            'servers' => $this->serverGroup->servers->map(fn($server) => [
                'id' => $server->id,
                'hostname' => $server->hostname,
                'name' => $server->name,
            ]),
        ];
    }
    
    public function scopeActive($query){
        return $query->where('status', 1);
    }

    public function getItemAttribute(){
        return productType()[$this->product_type];
    }

    public function showPaymentType(): Attribute{
    
        return new Attribute(
            get: function(){
           
                $class = "inline-flex items-center px-1.5 py-0 rounded text-xs font-medium border";
                $text = '';
                
                if ($this->payment_type == 1){
                    $class .= 'border-green-300 bg-green-200 text-green-400';
                    $text = trans('One Time');
                }
                elseif($this->payment_type == 2){ 
                    $class .= 'border-yellow-300 bg-yellow-200 text-yellow-400';
                    $text = trans('Recurring');
                }
                
                return "<span class='$class'>" . trans($text) . "</span>";
            }
        );
    }

    public function showStock(): Attribute{
    
        return new Attribute(
            get: function(){
           
                $class = "badge badge-";          

                if($this->stock_control == 1){
                    return $this->stock_quantity;
                }
             
                $class .= 'warning';
                $text = trans('Disable');
                
                return "<span class='$class'>" . trans($text) . "</span>";
            }
        );
    }

    public function showDomainRegister(): Attribute{
    
        return new Attribute(
            get: function(){
           
                $class = "inline-flex items-center px-1.5 py-0 rounded text-xs font-medium border";
                
                if ($this->domain_register == 1){
                    $class .= 'border-green-300 bg-green-200 text-green-400';
                    $text = trans('Enabled');
                }
                else{ 
                    $class .= 'border-red-300 bg-red-200 text-red-400';
                    $text = trans('Disabled');
                }
                
                return "<span class='$class'>" . trans($text) . "</span>";
            }
        );
    }

    public function showStatus(): Attribute{
    
        return new Attribute(
            get: function(){
           
                $class = "inline-flex items-center px-1.5 py-0 rounded text-xs font-medium border";

                if ($this->status == 1){
                    $class .= 'border-green-300 bg-green-200 text-green-400';
                    $text = trans('Enabled');
                }
                else{
                    $class .= 'border-red-300 bg-red-200 text-red-400';
                    $text = trans('Disabled');
                }
                
                return "<span class='$class'>" . trans($text) . "</span>";
            }
        );
    }

    public function process(){
        
        $result = 'manual';

        if($this->server_group_id && $this->module_option == 1){
            $result = 'automation';
        }
        elseif($this->server_group_id && $this->module_option == 2){
            $result = 'semi_automation';
        }
        elseif($this->server_group_id && $this->module_option == 3){
            $result = 'manual';
        }

        return $result;
    }


}
