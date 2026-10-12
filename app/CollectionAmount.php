<?php

namespace App;

use App\Admin\Customer;
use Illuminate\Database\Eloquent\Model;

class CollectionAmount extends Model
{

    protected $guarded = ['id'];

    public function customer()
    {
        return $this->BelongsTo(Customer::class, 'customer_id');
    }
}
