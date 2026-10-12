<?php

namespace App\Http\Controllers;

use App\Admin\ReturnPurchase;
use App\Admin\ReturnPurchaseItem;
use App\Admin\Sale;
use App\Admin\Stock;
use App\Admin\Supplier;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session as FacadesSession;
use DateTime;
use Illuminate\Support\Facades\DB;
use Session;

class ReturnPurchaseController extends Controller
{
    // public function index()
    // {

    //     return view('Admin.PurchaseReturn.purchase_return');
    // }

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('inactiveShop');
    }

    public function index(Request $request)
    {


        // $request->session()->flush();
        $date = new DateTime("now");
        if ($last = ReturnPurchase::all()->last()) {
            $sl = $last->id;
            $saleInvoice = $last->sale_no;
        } else {
            $sl = 0;
        }

        $si = '';

        //  $s = $sl + 1 ; 

        $s = $sl;

        $data = Auth::user()->id . $date->format('Y') . $s;
        $tata = $si . $data;

        $saleNo = '' . Auth::user()->id . $date->format('Y') . $sl;


        //return $saleNo;

        $product = Stock::orderBy('name', 'ASC')
            ->where('quantity', '!=', 0)
            ->get();
        $supplier = Supplier::orderBy('name', 'ASC')->get();

        // return $supplier;


        return view('Admin.PurchaseReturn.purchase_return', compact('sl', 'product', 'saleNo', 'supplier', 'saleInvoice', 'tata'));
    }

    // public function details(Request $request)
    // {
    //     $data = Customer::where('id', $request->id)->pluck('mobile');
    //     return response()->json($data);
    // }

    public function add_item(Request $request)
    {
        $products = Stock::find($request->id);
        if (!$products) {
            return response()->json(['error' => 'Product Not Found'], 404);
        }
        //  return response()->json($products);
        \Cart::add(array(
            'id'       => $products->id + 10000,
            'name'     => $products->name,
            'price'    => $products->price,

            'quantity' => 1,


            'attributes' => array(
                'batch_no'     => $products->batch_no,
                'expiry_date'  => $products->expiry_date,
                'code'         => $products->code,
                'unit'         => $products->unit,
                'cost'         => $products->cost
            )
        ));
        $msg = "Product Added to Cart Successfully ....";
        $request->session()->flash('status', $msg);
    }

    public function add_batch(Request $request)
    {
        $cart = FacadesSession::get('key');

        if ($cart && isset($cart[$request->id])) {
            $cart[$request->id]['batch'] = $request->batch_no;
            FacadesSession::put('key', $cart);
        }

        $request->session()->flash('success', 'Batch Updated Successfully ....');
    }

    public function add_qty(Request $request)
    {
        //dd(FacadesSession::get('key'));
        // \Cart::update($request->id, array(
        //     // 'quantity' => $request->qty
        //     'quantity' => array(
        //         'relative' => false,
        //         'value' => $request->qty
        //     ),
        // ));
        // $msg = "Quantity Updated Successfully ....";
        // $request->session()->flash('status', $msg);

        if ($request->id && $request->qty) {
            $cart = FacadesSession::get('key');

            $cart[$request->id]["quantity"] = $request->qty;

            FacadesSession::put('key', $cart);

            FacadesSession::flash('success', 'Cart updated successfully');
        } else if ($request->id == 0 && $request->qty) {

            $cart = FacadesSession::get('key');

            $cart[$request->id]["quantity"] = $request->qty;

            FacadesSession::put('key', $cart);

            FacadesSession::flash('success', 'Cart updated successfully');
        }
    }
    public function add_price(Request $request)
    {
        // \Cart::update($request->id, array(
        //     'price' => $request->price,

        // ));
        // $msg = "Price Updated Successfully ....";
        // $request->session()->flash('message', $msg);

        if ($request->id && $request->cost) {
            $cart = FacadesSession::get('key');

            $cart[$request->id]["cost"] = $request->cost;

            FacadesSession::put('key', $cart);

            FacadesSession::flash('success', 'Cart updated successfully');
        } else if ($request->id == 0 && $request->cost) {

            $cart = FacadesSession::get('key');

            $cart[$request->id]["cost"] = $request->cost;

            FacadesSession::put('key', $cart);

            FacadesSession::flash('success', 'Cart updated successfully');
        }
    }

    public function remove(Request $request)
    {
        \Cart::remove($request->id);
        return redirect()->back()->with('warning', 'Product Removed from Cart...');
    }

    public function clean()
    {
        // \Cart::clear();
        Session()->forget('key');
        return redirect()->back()->with('danger', 'All Products Cleared from Cart ...');
    }

    public function item_save(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'sale_no' => 'required',
            'date'    => 'required',
        ]);

        $data               = new ReturnPurchase();
        $data->purchase_no  = $request->sale_no;
        $data->supplier     = $request->supplier;
        // $data->phone        = $request->phone;
        // $data->address      = $request->address;
        // $data->delivery     = $request->delivery;
        $data->date         = $request->date;
        $data->totalQty     = $request->totalQty;
        $data->subTotal     = $request->subTotal;
        $data->discount     = $request->discount;
        $data->d_type       = $request->d_type;
        $data->dCharge      = $request->dCharge;
        $data->payable      = $request->payable;
        // $data->total        = $request->totalCost;
        $data->paid         = $request->paid;
        $data->return       = $request->return;
        $data->due          = $request->due;
        $data->p_type       = $request->p_type;
        $data->shop         = Auth::user()->id;
        $data->user         = Auth::user()->id;
        $data->save();

        $saleNo = $data->sale_no;

        foreach (FacadesSession::get('key') as $item) {
            $mdata = array(
                'name'         => $item['name'],
                // 'batch_no'     => $item->attributes->batch_no,
                // 'expiry_date'  => $item->attributes->expiry_date,
                'code'         => $item['code'],
                'purchase_no'      => $request->sale_no,
                'date'         => $request->date,
                'qty'          => $item['quantity'],
                'cost'         => $item['cost'],
                'price'        => $item['price'],
                // 'tCost'        => $item->quantity * $item->attributes->cost,
                'total'        =>  $item['quantity'] * $item['cost'],
                // 'totalCost'    => $item->getCostSum(),
                'shop'         => Auth::user()->id,
                'user'         => Auth::user()->id,
            );
            $insert = DB::table('return_purchase_items')->insert($mdata);
            $update = DB::table('stocks')
                ->where('code', $item['code'])
                // ->where('batch_no', $item->attributes->batch_no)
                ->decrement('quantity',  $item['quantity']);
            // $updateBatch = DB::table('batch_stocks')
            //     ->where('code', $item['code'])
            //     // ->where('batch_no', $item->attributes->batch_no)
            //     ->decrement('quantity',  $item['quantity']);
        }
        Session()->forget('key');


        $msg = 'Products Return Successful !!';
        $request->session()->flash('message', $msg);

        return redirect()->back();
    }


    public function AutoSearch(Request $request)
    {

        // $products = Stock::select('name')
        //     ->orderBy('batch_no', 'DESC')
        //     // ->where('shop', Auth::user()->id)
        //     ->where('quantity', '!=', 0)
        //     ->get();



        // $data = [];

        // foreach ($products as $item) {
        //     $data[] = $item['name'];
        // }

        // return $data;
        if ($request->ajax()) {
            $data = Stock::where('quantity', '>', 0)->where('name', 'LIKE', $request->name . '%')->orWhere('code', 'LIKE', $request->name . '%')->where('quantity', '>', 0)->get();
            $output = '';
            if (count($data) > 0) {
                $output = '<ul class="list-group" id="list" style="display: block; position: relative; z-index: 1">';
                foreach ($data as $row) {
                    $output .= '<li class="list-group-item">' . $row->name . '</li>';
                }
                $output .= '</ul>';
            } else {
                $output .= '<li class="list-group-item">' . 'No Data Found' . '</li>';
            }
            return $output;
        }
    }

    public function search_result(Request $request)
    {
        // dd($request->all());
        $product = Stock::where('quantity', '>', 0)->where('name', $request->name)->orWhere('code', $request->name)->where('quantity', '>', 0)->get();

        if ($product->isEmpty()) {
            return response()->json(['error' => 'Product Not Found'], 404);
        }

        // return $product;


        //  Session()->forget('key');

        // dd(FacadesSession::get('key'));

        // $cart = FacadesSession::get('key');

        // if ($cart == null) {
        //     FacadesSession::put('key', $cart);
        // }

        // $cart[] = array(
        //     'id' => $product[0]->id,
        //     'code' => $product[0]->code,
        //     "name" => $product[0]->name,
        //     'quantity' => '1',
        //     'price' => $product[0]->price,




        // );

        // FacadesSession::put('key', $cart);

        $cart = FacadesSession::get('key');

        if (isset($cart[$product[0]->id])) {
            $cart[$product[0]->id]['quantity']++;
        } else {
            // $cart[$students[0]->id]['qty'] = 1;

            $cart[$product[0]->id] = array(
                "id" => $product[0]->id,
                "name" => $product[0]->name,
                "batch" => $product[0]->batch_no,
                "code" => $product[0]->code,
                "cost" => $product[0]->cost,
                'stock' => $product[0]->quantity,
                'quantity' => '1',
                "price" => $product[0]->price

            );
        }
        FacadesSession::put('key', $cart);





        return response()->json([
            'productInfo' => $product
        ]);
    }

    public function remove_item(Request $request)
    {

        //    $item = $request->id;

        //    return $item;

        // if ($request->id) {

        //     $cart = FacadesSession::get('key');

        //     if (isset($cart[$request->id])) {

        //         unset($cart[$request->id]);

        //         FacadesSession::put('key', $cart);
        //     }

        //     Session()->flash('success', 'Product removed successfully');
        // } elseif ($request->id == 0) {
        //     Session()->forget('key');
        // }

        $cart = FacadesSession::get('key');
        unset($cart[$request->id]);
        FacadesSession::put('key', $cart);
        // return redirect()->back();
    }

    public function Get_Customer()
    {
        $data = Sale::select('customer_name', 'phone', 'address')->orderBy('id', 'DESC')
            // ->where('shop', Auth::user()->id)
            ->get();

        //  return $data;

        return view('Admin.Customer.customer', compact('data'));
    }
}
