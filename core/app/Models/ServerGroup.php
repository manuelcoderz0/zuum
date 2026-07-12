<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use App\Traits\GlobalStatus;

class ServerGroup extends Model{
    
    use HasFactory, GlobalStatus;

    protected $appends = ['get_type', 'show_status'];


    public function servers(){
        return $this->hasMany(Server::class, 'server_group_id');
    }

    public function scopeActive($query){ 
        return $query->where('status', 1);
    }

    public function getType(): Attribute{
    
        return new Attribute(
            get: function(){
                
                $type = '';

                if ($this->type == 1){
                    $type = 'Cpanel';
                }
                elseif ($this->type == 2){
                    $type = 'Directadmin';
                }
                elseif ($this->type == 3){
                    $type = 'Plesk';
                }
                
                return $type;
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

}
