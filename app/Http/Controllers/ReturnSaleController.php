<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Admin\Collection;
use App\Admin\Product;
use App\Admin\Sale;
use App\Admin\SaleItem;
use App\Admin\ReturnSale;
use App\Admin\SaleReturnItems;
use Illuminate\Support\Facades\DB;
use App\Admin\Customer;
use App\Admin\Delivery;
use App\Admin\Shop;
use Illuminate\Support\Facades\Auth;
use App\Admin\Stock;
use App\Admin\BatchStock;
use DateTime;

class ReturnSaleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('inactiveShop');
    }
    
    public function return_index(Request $request)
    {

     
        $date = new DateTime("now");
        if ($last = ReturnSale::all()->last()){  
            $sl = $last->id; 
            $saleInvoice = $last->sale_no;
        } else { 
            $sl = 0;
            $saleInvoice = 0;
        }
      
        $si = '';
        

    //  $s = $sl + 1 ; 
    
        $s = $sl  ;

        $data = Auth::user()->id . $date->format('Y') . $s ;
        $tata = $si . $data;

        $saleNo = ''. Auth::user()->id . $date->format('Y') . $sl ;

       

        $delivery = Delivery::orderBy('id', 'DESC')
                ->where('shop', Auth::user()->id)
                ->where('status', 1)
                ->get();
        $customers = Customer::orderBy('id', 'DESC')
                ->where('shop', Auth::user()->id)
                ->where('status', 1)
                ->get();
        // $product = Stock::orderBy('name', 'ASC')
        //         ->orderBy('batch_no','DESC')
        //         // ->where('shop', Auth::user()->id)
        //         ->where('quantity', '!=', 0)
        //         ->get();
       $product = SaleItem::orderBy('name', 'ASC')
                ->orderBy('batch_no','DESC')
                // ->where('shop', Auth::user()->id)
                ->where('qty', '!=', 0)
                ->get();
                // $productitem = SaleReturnItems::orderBy('name', 'ASC')
                
                // ->orderBy('batch_no','DESC')
                // // ->where('shop', Auth::user()->id)
                // // ->where('quantity', '!=', 0)
                // ->distinct()
                // ->get();

        return view('Admin.Sale.return_sale', compact('delivery','customers','sl','product','saleNo','saleInvoice','tata'));
    }

    public function details(Request $request)
    {
        $data = Customer::where('id', $request->id)->pluck('name');
        return response()->json($data);
    }

    public function add_item(Request $request)
    {
        $products = SaleItem::find($request->id);
        if (!$products) {
            return response()->json(['error' => 'Product Not Found'], 404);
        }
    //return response()->json($products);
        \Cart::add(array(
            'id'       => $products->id, 
            'name'     => $products->name,
            'price'    => $products->price,
           
            'quantity' => 1,
            //'isReturn' => '1',

            'attributes' => array(
                'batch_no'     => $products->batch_no,
                'expiry_date'  => $products->expiry_date,
                'code'         => $products->code,
                'unit'         => $products->unit,
                'tCost'         => $products->tCost
              )
        ));
        $msg = "Product Added to Cart Successfully ....";
        $request->session()->flash('status', $msg);
    }

    public function add_batch(Request $request)
    {
        if ($item = \Cart::get($request->id)) {
            $attributes = $item->attributes->toArray();
            $attributes['batch_no'] = $request->batch_no;
            \Cart::update($request->id, array('attributes' => $attributes));
        }
        $msg = "Batch Updated Successfully ....";
        $request->session()->flash('status', $msg);
    }

    public function add_qty(Request $request)
    {
        \Cart::update($request->id, array(
            // 'quantity' => $request->qty
            'quantity' => array(
                'relative' => false,
                'value' => $request->qty
            ),
        ));
        $msg = "Quantity Updated Successfully ....";
        $request->session()->flash('status', $msg);
    }
    public function add_price(Request $request)
    {
        \Cart::update($request->id, array(
            'price' => $request->price,

        ));
        $msg = "Price Updated Successfully ....";
        $request->session()->flash('message', $msg);
    }

    public function remove(Request $request)
    {
        \Cart::remove($request->id);
        return redirect()->back()->with('warning','Product Removed from Cart...');
    }

    public function clean()
    {
        \Cart::clear();
        return redirect()->back()->with('danger','All Products Cleared from Cart ...');
    }

    public function item_save(Request $request)
    {
        $request->validate([
            'sale_no' => 'required',
            'date'    => 'required',
        ]);

        $data               = new ReturnSale();
        $data->sale_no      = $request->sale_no;
        $data->customer     = $request->customer;
        $data->delivery     = $request->delivery;
        $data->date         = $request->date;
        $data->totalQty     = $request->totalQty;
        $data->subTotal     = $request->subTotal;
        $data->discount     = $request->discount;
        $data->d_type       = $request->d_type;
        $data->dCharge      = $request->dCharge;
        $data->payable      = $request->payable;
        $data->totalCost    = $request->totalCost; 
        $data->paid         = $request->paid;
        $data->return       = $request->return;
        $data->due          = $request->due;
        $data->p_type       = $request->p_type;
        $data->shop         = Auth::user()->id;
        $data->user         = Auth::user()->id;
        $data->save();

         $saleNo = $data->sale_no;

        foreach (\Cart::getContent() as $item) {
            $mdata = array(
                'name'         => $item->name,
                'batch_no'     => $item->attributes->batch_no,
                'expiry_date'  => $item->attributes->expiry_date,
                'code'         => $item->attributes->code,
                'sale_no'      => $request->sale_no,
                'date'         => $request->date,
                'qty'          => $item->quantity,
                // 'cost'         => $item->attributes->tCost,
                'price'        => $item->price,                
                'tCost'        => $item->quantity * $item->attributes->tCost,
                'total'        => $item->getPriceSum(),
                // 'totalCost'    => $item->getCostSum(),
                'shop'         => Auth::user()->id,
                'user'         => Auth::user()->id,
            );
            $insert = DB::table('sale_return_items')->insert($mdata);
            $update = DB::table('stocks')
                    ->where('code', $item->attributes->code)
                    ->where('batch_no', $item->attributes->batch_no)
                    ->increment('quantity', $item->quantity);
            $updateBatch = DB::table('batch_stocks')
                    ->where('code', $item->attributes->code)
                    ->where('batch_no', $item->attributes->batch_no)
                    ->increment('quantity', $item->quantity);
        }
        \Cart::clear();

        if($request->due != '0')
        {
            $data           = new Collection();
            $data->date     = $request->date;
            $data->customer = $request->customer;
            $data->delivery = $request->delivery;
            $data->invoice  = $request->sale_no;
            $data->paid     = $request->paid;
            $data->due      = $request->due;
            $data->amount   = '0';
            $data->shop     = Auth::user()->id;
            $data->user     = Auth::user()->id;
            $data->save();
        }
        
        $msg = 'Products Return Successful !!';
        $request->session()->flash('message', $msg);
        
        $company = Shop::where('user_id', Auth::user()->id)->get();
        $data = ReturnSale::where('sale_no', $request->sale_no)
                    ->join('users','sale_returns.shop','users.id')
                    ->join('customers','sale_returns.customer','customers.id')
                    ->select('sale_returns.*','customers.name as custom','customers.mobile as mobil')
                    ->get();
        $details = SaleReturnItems::where('sale_no', $saleNo)->get();
        return redirect()->back();
        // return redirect(route('sale.report.saleInvoice')); 
        // return view('Admin.Report.Sale.saleinvoicePrint', compact('data','details'));
        // return redirect('sale-report/invoice');
       
    }
}
