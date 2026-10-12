<?php

namespace App\Imports;

use App\Admin\Stock;
use App\Admin\Supplier;
use App\Admin\Category;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\Auth;

class StockImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {

        $user_id         = Auth::user()->id;
// dd($user_id);
        // $manufacturer = Supplier::where('name',$row['manufacturer_name'])->first();
        // $manufacturer_id = $manufacturer->id;

        // $category = Category::where('name',$row['category'])->first();
        // $category_id = $category->id;


        return new Stock([
            'user'               => $user_id,
            'name'               => $row['name'],
            'code'               => $row['code'],
            'batch_no'           => $row['batch_no'],
            'minimum'            => $row['minimum'],
            'quantity'           => $row['quantity'],
            'unit'               => $row['unit'],
            'cost'               => $row['cost'],
            'price'              => $row['price'],
            'generic_name'       => $row['generic_name'],            
            'strength'           => $row['strength'],
            'manufacturer_id'    => $row['manufacturer_id'],
            'category_id'        => $row['category'],            
            'rack'               => $row['rack'],
            'shop'               => $row['shop'],
        ]);
    }
}
