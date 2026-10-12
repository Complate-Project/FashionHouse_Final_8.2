<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

    function shopId()
    {
       


        if (Auth::user()->role == 'Manager' || Auth::user()->role == 'SalesMan') {
            $shop_user = DB::table('shop_employees')
                            ->where('employee_id', Auth::user()->id)
                            ->first();
            if ($shop_user !=null || $shop_user !="") {
                return $shop_user->shop_id;
            }
            return "";
        }
        // elseif (Auth::user()->role == 'Admin') {
        //     return Auth::user()->id;
        // }
        return Auth::user()->id;
    }