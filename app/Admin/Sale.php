<?php

namespace App\Admin;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $table = 'sales';


    public function delivery_info()
    {
        return $this->belongsTo('App\Admin\Delivery', 'delivery', 'id');
    }



}
