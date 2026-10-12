<?php

namespace App\Admin;

use Illuminate\Database\Eloquent\Model;

class ReturnSale extends Model
{
    protected $table = 'sale_returns';


    public function delivery_info()
    {
        return $this->belongsTo('App\Admin\Delivery', 'delivery', 'id');
    }
}
