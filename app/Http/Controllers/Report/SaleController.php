<?php

namespace App\Http\Controllers\Report;

use App\Admin\Delivery;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Admin\Sale;
use App\Admin\SaleItem;
use App\Admin\ReturnSale;
use App\Admin\SaleReturnItems;
use App\Admin\SaleCancel;
use App\Admin\Shop;
use App\User;
use Illuminate\Support\Facades\DB;
use DateTime;

class SaleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('inactiveShop');
    }
    
    public function datewise(Request $request)
    {
        $d = new DateTime("now");
        $today = $d->format('Y-m-d');

        $fromdate = $request->fromdate;
        if ($request->todate){  
            $todate = $request->todate; 
        } else { 
            $todate = $today; 
        }
        $data = Sale::orderBy('sales.id', 'DESC')
                    ->whereBetween('sales.date', [$fromdate, $todate])
                    // ->where('sales.shop', Auth::user()->id)
                    ->leftJoin('customers','sales.customer','customers.id')
                    ->leftJoin('sale_cancels','sales.sale_no','sale_cancels.sale_no')
                    ->select('sales.*','customers.name as custom')
                    ->where('sale_cancels.sale_no', null)
                    ->get();

                
         // return $data;          
        $Qty = $data->sum('totalQty');
        $Total = $data->sum('payable');
        $SubTotal = $data->sum('subTotal');
        return view('Admin.Report.Sale.datewise', 
                compact('data','fromdate','todate','Qty','Total','SubTotal'));
    }
    public function print_datewise(Request $request)
    {
        $company = Shop::where('user_id', Auth::user()->id)->get();
        $fromdate = $request->fromdate;
        $todate = $request->todate; 
        $data = Sale::orderBy('sales.id', 'DESC')
                    ->whereBetween('sales.date', [$fromdate, $todate])
                    // ->where('sales.shop', Auth::user()->id)
                    ->leftJoin('customers','sales.customer','customers.id')
                    ->select('sales.*','customers.name as custom')
                    ->get();
        $Qty = $data->sum('totalQty');
        $Total = $data->sum('payable');
        return view('Admin.Report.Sale.print_datewise', 
                compact('data','fromdate','todate','Qty','Total','company'));
    }


   public function topwise(Request $request)
    {
        $d = new DateTime("now");
        $today = $d->format('Y-m-d');

        $fromdate = $request->fromdate;
        if ($request->todate){  
            $todate = $request->todate; 
        } else { 
            $todate = $today; 
        }

        $data = SaleItem::orderBy('qty', 'DESC')
                ->whereBetween('date', [$fromdate, $todate])
                ->where('shop', Auth::user()->id)
                ->groupBy('code')
                ->select(DB::raw('SUM(qty) AS qty,code'))   
                ->take(10)
                ->get();
   
        return view('Admin.Report.Sale.topwise', 
                compact('data','fromdate','todate'));
    }
    public function details(Request $request)
    {
        $company    = Shop::where('user_id', Auth::user()->id)->get();
        $data       = Sale::where('sale_no', $request->id)
                            ->join('users','sales.shop','users.id')
                            ->leftJoin('customers','sales.customer','customers.id')
                            ->select('sales.*','customers.name','customers.mobile','customers.address')
                            ->get();
        $details    = SaleItem::where('sale_no', $request->id)->get();
        return view('Admin.Report.Sale.invoice_details', compact('company','data','details'));
    }
   
    public function chalan(Request $request)
    {
        $company    = Shop::where('user_id', Auth::user()->id)->get();
        $data       = Sale::where('sale_no', $request->id)
                            ->join('users','sales.shop','users.id')
                            ->leftJoin('customers','sales.customer','customers.id')
                            ->select('sales.*','customers.name','customers.mobile','customers.address')
                            ->get();
        $details    = SaleItem::where('sale_no', $request->id)->get();
        return view('Admin.Report.Sale.chalan', compact('company','data','details'));
    }

    public function groupby_date(Request $request)
    {
        $data = Sale::orderBy('date', 'DESC')
            // ->where('shop', Auth::user()->id)
            ->select('date')
            ->groupBy('date')
            ->get();
        $Qty = $data->sum('totalQty');
        $Total = $data->sum('payable');
        return view('Admin.Report.Sale.groupby_date', compact('data','Qty','Total'));
    }
    public function groupby_details(Request $request)
    {
        $data = Sale::where('sales.date', $request->id)
                // ->where('sales.shop', Auth::user()->id)
                ->leftJoin('customers','sales.customer','customers.id')
                ->leftJoin('sale_cancels','sales.sale_no','sale_cancels.sale_no')
                ->select('sales.*','customers.name as custom')
                ->where('sale_cancels.sale_no', null)                
                ->get();

        $Date = $data->min('date');
        $Qty = $data->sum('totalQty');
        $Total = $data->sum('payable');
        return view('Admin.Report.Sale.details_groupby_date', compact('data','Qty','Total','Date'));
    }
    public function groupby_print(Request $request)
    {
        $company = Shop::where('user_id', Auth::user()->id)->get();
        $data = Sale::where('sales.date', $request->id)
                // ->where('sales.shop', Auth::user()->id)
                ->leftJoin('customers','sales.customer','customers.id')
                ->select('sales.*','customers.name as custom')
                ->get();
        $Qty = $data->sum('totalQty');
        $Total = $data->sum('payable');
        return view('Admin.Report.Sale.print_groupby_date', compact('data','Qty','Total','company'));
    }
// Request $request
   public function saleInvoice(Request $request)
    {      
     

         $company = Shop::where('user_id', Auth::user()->id)->get();
       
       // return $company;

        // dd($company);
        $data = Sale::where('sale_no', $request->id)
                    ->join('users','sales.shop','users.id')
                    ->leftJoin('customers','sales.customer','customers.id')
                    ->select('sales.*','customers.name as custom','customers.mobile as mobil')
                    ->get();
          // dd($data);
          //return $data;          
        $details = SaleItem::where('sale_no', $request->id)->get();
        //return $details;
        return view('Admin.Report.Sale.saleinvoicePrint', compact('company','data','details'));
    }

    
    public function delivery(Request $request)
    {
        $d = new DateTime("now");
        $today = $d->format('Y-m-d');
        $fromdate = $request->fromdate;
        if ($request->todate){  
            $todate = $request->todate; 
        } else { 
            $todate = $today; 
        }
        $deliver = $request->deliver;
        $today = date('Y-m-d');
        $delivery = Delivery::orderBy('id', 'DESC')
                        // ->where('shop', Auth::user()->id)
                        ->get();
        $data = Sale::orderBy('sales.id', 'DESC')
                    ->whereBetween('sales.date', [$fromdate, $todate])
                    // ->where('sales.shop', Auth::user()->id)
                    ->where('sales.delivery', $deliver)
                    ->leftJoin('customers','sales.customer','customers.id')
                    ->leftJoin('deliveries','sales.delivery','deliveries.id')
                    ->select('sales.*','customers.name as custom','deliveries.name as delivery')
                    ->get();
        $Qty = $data->sum('totalQty');
        $Total = $data->sum('payable');
        $Paid = $data->sum('paid');
        $Due = $data->sum('due');
        return view('Admin.Report.Sale.delivery_system_wise', 
            compact('data','fromdate','todate','Qty','Total','delivery','deliver','Paid','Due','today'));
    }
    public function sale_no(Request $request)
    {
        $data = Sale::where('sale_no', $request->id)
                    ->join('customers','sales.customer','customers.id')
                    ->select('sales.*','customers.name as custom')
                    ->get();
        return response()->json($data);
    }
    public function print_delivery(Request $request)
    {
        $company = Shop::where('user_id', Auth::user()->id)->get();
        $deliver = $request->deliver;
        $fromdate = $request->fromdate;
        $todate = $request->todate; 
        $delivery = Delivery::orderBy('id', 'DESC')
                        ->where('shop', Auth::user()->id)
                        ->get();
        $data = Sale::orderBy('sales.id', 'DESC')
                    ->whereBetween('sales.date', [$fromdate, $todate])
                    // ->where('sales.shop', Auth::user()->id)
                    ->where('sales.delivery', $deliver)
                    ->leftJoin('customers','sales.customer','customers.id')
                    ->leftJoin('deliveries','sales.delivery','deliveries.id')
                    ->select('sales.*','customers.name as custom','deliveries.name as delivery')
                    ->get();
        $Qty = $data->sum('totalQty');
        $Total = $data->sum('payable');
        $Paid = $data->sum('paid');
        $Due = $data->sum('due');
        return view('Admin.Report.Sale.print_delivery_system_wise', 
            compact('data','fromdate','todate','Qty','Total','delivery','deliver','company','Paid','Due'));
    }



    public function payment_type(Request $request){
        
        $d = new DateTime("now");
        $today = $d->format('Y-m-d');

        $fromdate = $request->fromdate;
        if ($request->todate){  
            $todate = $request->todate; 
        } else { 
            $todate = $today; 
        }

        $data = Sale::orderBy('sales.id', 'DESC')
                    ->whereBetween('sales.date', [$fromdate, $todate])
                    ->where('sales.p_type', $request->p_type)
                    // ->where('sales.shop', Auth::user()->id)
                    ->leftJoin('customers','sales.customer','customers.id')
                    ->select('sales.*','customers.name as custom')
                    ->get();
        $Qty = $data->sum('totalQty');
        $Total = $data->sum('payable');
        return view('Admin.Report.Sale.payment_type', 
                compact('data','fromdate','todate','Qty','Total'));


        // $data = Order::where('orders.shop', shopId())
        //         ->where('orders.user', Auth::user()->id)
        //         ->where('orders.table_id',$request->table_id)
        //         ->where('orders.status', 3)
        //         ->whereBetween('orders.date', [$fromdate, $todate])
        //         ->orderBy('id', 'desc')                      
        //         ->get();
        // $qty = $data->sum('qty'); 

        // return view('Admin.Report.Sale.payment_type', 
        //     compact('data'));


    }

    public function sale_return(Request $request)
    {
        
        $d = new DateTime("now");
        $today = $d->format('Y-m-d');
      
        $fromdate = $request->fromdate;
        
        if ($request->todate){  
            $todate = $request->todate; 
        } else { 
            $todate = $today; 
        }
       
        //dd($fromdate,$todate);

        $data = ReturnSale::orderBy('sale_returns.id', 'DESC')
                    ->whereBetween('sale_returns.date', [$fromdate, $todate])
                    // ->where('sales.shop', Auth::user()->id)
                    ->leftJoin('customers','sale_returns.customer','customers.id')
                    ->leftJoin('sale_cancels','sale_returns.sale_no','sale_cancels.sale_no')
                    ->select('sale_returns.*','customers.name as custom')
                    ->where('sale_cancels.sale_no', null)
                    ->get();
                    
        $Qty = $data->sum('totalQty');
        $Total = $data->sum('payable');
        return view('Admin.Report.Sale.Sale_return', compact('data','fromdate','todate','Qty','Total'));
    }
    public function print_sale_return(Request $request)
    {
        $company = Shop::where('user_id', Auth::user()->id)->get();
        $fromdate = $request->fromdate;
        $todate = $request->todate; 
        $data = ReturnSale::orderBy('sale_returns.id', 'DESC')
                    ->whereBetween('sale_returns.date', [$fromdate, $todate])
                    // ->where('sales.shop', Auth::user()->id)
                    ->leftJoin('customers','sale_returns.customer','customers.id')
                    ->select('sale_returns.*','customers.name as custom')
                    ->get();
        $Qty = $data->sum('totalQty');
        $Total = $data->sum('payable');
        return view('Admin.Report.Sale.Sale_return', 
                compact('data','fromdate','todate','Qty','Total','company'));
    }
    public function sale_return_details(Request $request)
    {
        $company    = Shop::where('user_id', Auth::user()->id)->get();
        $data       = ReturnSale::where('sale_no', $request->id)
                            ->join('users','sale_returns.shop','users.id')
                            ->leftJoin('customers','sale_returns.customer','customers.id')
                            ->select('sale_returns.*','customers.name','customers.mobile','customers.address')
                            ->get();
        $details    = SaleReturnItems::where('sale_no', $request->id)->get();
        return view('Admin.Report.Sale.return_invoice_details', compact('company','data','details'));
    }

}
