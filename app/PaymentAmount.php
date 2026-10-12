<?php

namespace App;

use App\Admin\Supplier;
use Illuminate\Database\Eloquent\Model;

class PaymentAmount extends Model
{
    protected $guarded = ['id'];


    public function supplier()
    {
        return $this->BelongsTo(Supplier::class, 'supplier_id');
    }
}
