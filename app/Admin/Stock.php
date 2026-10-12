<?php

namespace App\Admin;

use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    protected $table = 'stocks';


    protected $fillable = ['name' ,'code' , 'batch_no', 'minimum', 'quantity', 'unit', 'cost', 'price', 'category_id', 'generic_name', 'strength', 'manufacturer_id', 'rack', 'shop', 'user' ];
}


