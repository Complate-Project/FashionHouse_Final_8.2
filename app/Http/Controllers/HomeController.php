<?php

namespace App\Http\Controllers;

use App\Admin\Collection;
use App\Admin\Expense;
use App\Admin\Payment;
use App\Admin\Purchase;
use App\Admin\Sale;
use App\Admin\ReturnSale;
use App\Admin\SaleItem;
use App\Admin\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use App\Admin\SaleCancel;
use App\Admin\Stock;
use App\CollectionAmount;
use App\PaymentAmount;
use DateTime;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('inactiveShop');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */

    public function index()
    {
        $today = date('Y-m-d');

        $purchase = Purchase::where('purchases.date',  $today)
            ->where('purchases.shop', Auth::user()->id)
            ->leftJoin('purchase_cancels', 'purchases.purchase_no', 'purchase_cancels.purchase_no')
            ->select('purchases.*')
            ->where('purchase_cancels.purchase_no', null)
            ->get();

        $todayPurchase = $purchase->sum('payable');


        $todaypy = PaymentAmount::where('date', $today)
            //->where('shop', Auth::user()->id)
            ->get();
        $paymentToday = $todaypy->sum('amount');

        $purchase = Purchase::where('date', $today)
            //->where('shop', Auth::user()->id)
            ->get();
        $paidpurchase = $purchase->sum('paid');
        $purchasepaid  = $paymentToday + $paidpurchase;


        // $sale = Sale::where('date', $today)
        //         ->where('shop', Auth::user()->shop)
        //         ->get();
        // $tSal = $sale->sum('payable');

        // $cost = SaleItem::where('sale_items.date', $today)
        //         ->where('sale_items.shop', Auth::user()->shop)
        //         ->where('stocks.shop', Auth::user()->shop)
        //         ->join('stocks','sale_items.code','stocks.code')
        //         ->select('sale_items.qty','stocks.cost')
        //         ->get();

        // $purqty = SaleItem::where('date', $today)
        //         ->where('sale_items.shop', Auth::user()->shop)
        //         ->join('stocks','sale_items.code','stocks.code')
        //         ->select('sale_items.qty')
        //         ->get();
        // $tCos = $purcost->first('cost');
        // $tQty = $purqty->first('qty');
        // $tPur = $tCos * $tQty;

        /* if ($cost != null) {
			foreach ($cost as $cos) {
				$tCost = $cos->cost * $cos->qty;
			}
			$tP = $tCost++;
		} else {
			$tP = 0;
		} */

        /* foreach ($cost as $cos) 
        {
            $tCost = $cos->cost * $cos->qty;
        }
        $tP = $tCost++; */
        // $tP = 0;

        /* if ($tP != null) {
			$gross = $tSal - $tP;
		} else {
			$gross = 0;
        } */

        //       $sales = DB::table('sales')
        //                   ->where('date', $today)
        //                   ->where('shop', Auth::user()->id)
        //                   ->get();

        //       $cancel = DB::table('sale_cancels')
        //               ->where('s_date', $today)
        //               ->where('shop', Auth::user()->id)
        //               ->get();

        //       $subTotal = $cancel->sum('subTotal'); 
        //       $discount  = $sales->sum('discount');            
        //       $tPur = $sales->sum('totalCost');
        //       $payable = $sales->sum('payable');
        //       $tSal    =  $payable - $subTotal;
        // $gross  = $tSal - $tPur;

        $collection = Collection::where('date', $today)
            ->where('shop', Auth::user()->id)
            ->get();
        $tCol = $collection->sum('amount');

        $payment = Payment::where('date', $today)
            ->where('shop', Auth::user()->id)
            ->get();
        $tPay = $payment->sum('amount');

        $expense = Expense::where('date', $today)
            ->where('shop', Auth::user()->id)
            ->get();
        $tExp = $expense->sum('amount');

        $start = new Carbon('first day of this month');
        $end = new Carbon('last day of this month');
        // $start = new Carbon('first day of this month');
        // $start->startOfMonth();
        // $end = new Carbon('last day of this month');
        // $end->endOfMonth();
        $tMsr = DB::table('users')
            ->where('role', '=', 'Admin')
            ->whereBetween('created_at', [$start, $end])
            ->count();

        $tRs = DB::table('users')->where('role', '=', 'Admin')->count();

        $tAs = DB::table('users')
            ->where('role', '=', 'Admin')
            ->where('status', '=', 'Active')
            ->count();

        $tIs = DB::table('users')
            ->where('role', '=', 'Admin')
            ->where('status', '=', 'Inactive')
            ->count();

        $tDps = DB::table('users')
            ->where('role', '=', 'Admin')
            ->where('package', '=', 'Free Demo Package')
            ->where('shop_payments.status', '=', 1)
            ->join('shop_payments', 'users.id', 'shop_payments.shop')
            ->select('shop_payments.package', 'shop_payments.status', 'users.role')
            ->count();

        $Rtrs = DB::table('users')
            ->where('role', 'Admin')
            ->where('shops.reference_no', Auth::user()->mobile)
            ->join('shops', 'users.id', 'shops.user_id')
            ->select('shops.reference_no', 'users.role', 'users.status')
            ->count();

        $Rtas = DB::table('users')
            ->where('role', 'Admin')
            ->where('status', 'Active')
            ->where('shops.reference_no', Auth::user()->mobile)
            ->join('shops', 'users.id', 'shops.user_id')
            ->select('shops.reference_no', 'users.role', 'users.status')
            ->count();

        $Rtis = DB::table('users')
            ->where('role', 'Admin')
            ->where('status', 'Inactive')
            ->where('shops.reference_no', Auth::user()->mobile)
            ->join('shops', 'users.id', 'shops.user_id')
            ->select('shops.reference_no', 'users.role', 'users.status')
            ->count();

        $new = DB::table('users')
            ->where('role', '=', 'Admin')
            ->where('shop_payments.status', '=', 1)
            ->where('shops.reference_no', Auth::user()->mobile)
            ->join('shops', 'users.id', 'shops.user_id')
            ->join('shop_payments', 'users.id', 'shop_payments.shop')
            ->select('shop_payments.status', 'shops.reference_no', 'users.role')
            ->get();
        $Rtp = $new->sum('price') * 10 / 100;
        // dd($today);
        $data = Sale::orderBy('sales.id', 'DESC')
            ->where('sales.date',  $today)
            ->where('sales.shop', Auth::user()->id)
            ->leftJoin('customers', 'sales.customer', 'customers.id')
            ->leftJoin('sale_cancels', 'sales.sale_no', 'sale_cancels.sale_no')
            ->select('sales.*', 'customers.name as custom')
            ->where('sale_cancels.sale_no', null)
            ->get();

        $subTotal = $data->sum('subTotal');
        $discount  = $data->sum('discount');
        $totalCost = $data->sum('totalCost');
        $payable = $data->sum('payable');
        $dCharge = $data->sum('dCharge');
        $tSal    =  $payable;

        $return    = $data->sum('payable') - $data->sum('paid');
        $gross   = $payable - ($dCharge + $totalCost);


        $sales = DB::table('sale_items')
            ->where('date',  $today)
            ->where('shop', Auth::user()->id)
            ->get();
        $tP = $sales->sum('tCost');
        $tS = $sales->sum('total');
        $gP = $tS - $tP;

        // return $gP;



        $Qty   = $data->sum('totalQty');
        // $paid = $data->$tSal - $data->$tcash;
        $Total = $data->sum('payable');

        $data1 = ReturnSale::orderBy('sale_returns.id', 'DESC')
            ->where('sale_returns.date',  $today)
            ->where('sale_returns.shop', Auth::user()->id)
            ->leftJoin('customers', 'sale_returns.customer', 'customers.id')
            ->leftJoin('sale_cancels', 'sale_returns.sale_no', 'sale_cancels.sale_no')
            ->select('sale_returns.*', 'customers.name as custom')
            ->where('sale_cancels.sale_no', null)
            ->get();

        //             $treturn = DB::table("sale_returns")->where('sale_returns.date',  $today)->sum('payable');
        // $totalreturn = $treturn - $tcash;

        $treturn = $data1->sum('payable');
        // $totalreturn = $tcash - $treturn;
        $all = $treturn + $purchasepaid + $tExp;
        $tcash   = $data->sum('paid') - $all;

        $saleReturn = ReturnSale::where('date', $today)
            // ->where('shop', Auth::user()->id)
            ->get();
        $saleReturnpaid = $saleReturn->sum('paid');


        $discounts =  Sale::orderBy('sales.id', 'DESC')
            ->where('sales.date',  $today)
            // ->where('sales.shop', Auth::user()->id)
            ->get();

        // return $current_stock;
        // $current_stock = Stock::where('quantity','>', 0)->get();

        $current_stock = Stock::orderBy('stocks.id', 'DESC')
            // ->where('stocks.shop', Auth::user()->id)
            ->where('stocks.quantity', '>', 0)
            ->leftJoin('products', 'stocks.code', 'products.barcode')
            ->leftJoin('categories', 'products.category', 'categories.id')
            ->select('stocks.*', 'categories.name as cat_name', 'products.generic_name as generic_name')
            ->get();

         $today_collection =  CollectionAmount::orderBy('collection_amounts.id', 'DESC')
            ->where('collection_amounts.date',  $today)
            // ->where('sales.shop', Auth::user()->id)
            ->get();
          $t_collection = $today_collection->sum('amount');  

            //return $today_collection;


        //return $current_stock;

        // return $current_stock;








        // return $saleReturnpaid;

        // if(($tcash<0)){
        //     $tcash = 0;

        // }
        // else{
        // $tcash   = $data->sum('paid') - $treturn;
        // }

        return view('Admin.Home.dashboard', compact('data1','t_collection','current_stock', 'purchasepaid', 'discounts', 'saleReturnpaid', 'tSal', 'treturn', 'gP', 'tcash', 'tPay', 'return', 'tCol', 'tPay', 'tExp', 'gross', 'tMsr', 'tRs', 'tAs', 'tIs', 'tDps', 'Rtrs', 'Rtas', 'Rtis', 'Rtp', 'discount', 'todayPurchase', 'data', 'Qty', 'Total'));
        //  return view('Admin.Home.dashboard');
    }


    public function profile()
    {
        if (Gate::allows('superAdmin')) {
            return view('Admin.Profile.superAdmin');
        }
        if (Gate::allows('admin')) {
            $shop = Shop::where('user_id', Auth::user()->id)->get();
            $districts = DB::table('districts')->orderBy('id', 'asc')->get();
            return view('Admin.Profile.admin', compact('shop', 'districts'));
        } elseif (Gate::allows('manager')) {
            return view('Admin.Profile.employee');
        } elseif (Gate::allows('salesMan')) {
            return view('Admin.Profile.employee');
        }
    }

    public function update(Request $request)
    {
        if ($request->name) {
            User::find(Auth::user()->id)
                ->update(['name' => $request->name]);
        }
        if ($request->business_name) {
            Shop::where('user_id', Auth::user()->id)
                ->update(['business_name' => $request->business_name]);
        }
        if ($request->b_type) {
            Shop::where('user_id', Auth::user()->id)
                ->update(['business_type' => $request->b_type]);
        }
        if ($request->area) {
            Shop::where('user_id', Auth::user()->id)
                ->update(['area' => $request->area]);
        }
        if ($request->address) {
            Shop::where('user_id', Auth::user()->id)
                ->update(['address' => $request->address]);
        }
        // $data = User::find(Auth::user()->id);
        // $data->name = $request->name;
        // $data->business_name = $request->business_name;
        // $data->area = $request->area;
        // $data->b_type = $request->b_type;
        // $data->save();    
        return redirect()->back()->with('status', 'Profile Updated Successfully!!');
    }
    public function epdate(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        $data = User::find(Auth::user()->id);
        $data->name = $request->name;
        $data->save();
        return redirect()->back()->with('status', 'Profile Updated Successfully!!');
    }
}
