<?php

namespace App\Http\Controllers;


use App\Admin\Payment;
use Illuminate\Http\Request;
use App\Admin\Purchase;
use App\Admin\PurchaseItem;
use App\Admin\Supplier;
use App\Admin\Stock;
use Illuminate\Support\Facades\Auth;
use App\Admin\Product;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;




class PurchaseController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('inactiveShop');
    }

    public function index(Request $request)
    {
        if ($last = Purchase::all()->last()) {
            $sl = $last->id;
        } else {
            $sl = 0;
        }

        $s = $sl + 1;
        $p = date('Ymd') . $s;
        $bata = Auth::user()->id . $p;

        $purchase_no = 'PO' . $bata;


        $suppliers = Supplier::orderBy('id', 'DESC')
            // ->where('shop', Auth::user()->id)                
            ->where('status', 1)
            ->get();

        return view('Admin.Purchase.purchase', compact('suppliers', 'purchase_no'));
    }





    public function list(Request $request)
    {
        // $request->session()->flush();
        if ($last = Purchase::all()->last()) {
            $sl = $last->id;
        } else {
            $sl = 0;
        }
        $suppliers = Supplier::orderBy('id', 'DESC')
            // ->where('shop', Auth::user()->id)
            ->where('status', 1)
            ->get();
        $product = Product::orderBy('products.id', 'DESC')
            ->where('products.shop', Auth::user()->id)
            ->where('products.status', 1)
            ->get();
        return view('Admin.Purchase.list', compact('suppliers', 'sl', 'product'));
    }

    // public function subCat(Request $request)
    // {

    //     $manufacturer = $request->manufacturer;

    //     $medicines = Product::where('manufacturer',$manufacturer)
    //                         ->get();
    //     return response()->json([
    //         'subcategories' => $subcategories
    //     ]);
    // }

    public function clientinfo()
    {
        $clientInfo = Supplier::where('status', 1)
            ->where('id', request()->manufacturer)
            // ->where('shop', Auth::user()->id)
            ->first();
        return response()->json([
            'clientInfo' => $clientInfo
        ]);
    }



    public function supplierinfo(Request $request)
    {
        $data = Supplier::where('status', 1)
            ->where('name', $request->supplier)
            // ->where('shop', Auth::user()->id)
            ->first();

        return response()->json([
            'data' => $data
        ]);
    }





    public function getMedicine()
    {
        $medicines = Product::where('status', 1)
            ->where('manufacturer_id', request()->manufacturer)
            // ->where('shop', Auth::user()->id)
            ->orderBy('name', 'ASC')
            ->get();
        $medicines_html = (string)view(
            'Admin.components.medicines_html',
            [
                'medicines' => $medicines,
            ]
        );
        return response()->json([
            'medicines_html' => $medicines_html

        ]);
    }

    public function getPrice()
    {
        $getPrice = Product::where('status', 1)
            ->where('id', request()->medicine_id)
            // ->where('shop', Auth::user()->id)
            ->first();
        return response()->json([
            'getPrice' => $getPrice
        ]);
    }

    public function details(Request $request)
    {
        $data = Supplier::where('id', $request->id)->pluck('mobile');
        return response()->json($data);
    }

    public function clean()
    {
        return redirect()->back();
    }

    public function item_save(Request $request)
    {

        //dd($request->all());
        $request->validate([
            'purchase_no' => 'required',
            'date'        => 'required',
        ]);

        $purchase = new Purchase;

        $purchase->purchase_no = $request->purchase_no;
        $purchase->supplier = $request->supplier;
        $purchase->date = $request->date;
        $purchase->totalQty = $request->totalQty;
        $purchase->subTotal = $request->subTotal;
        $purchase->discount = $request->discount;
        $purchase->d_type = $request->d_type;
        $purchase->payable = $request->payable;
        $purchase->paid = $request->paid;
        $purchase->payable = $request->payable;
        $purchase->due = $request->due;
        $purchase->return = $request->return;
        $purchase->p_type = $request->p_type;
        $purchase->shop = Auth::user()->id;
        $purchase->user = Auth::user()->id;

        $purchase->save();

        if ($request->due != '0') {
            $data               = new Payment();
            $data->date         = $request->date;
            $data->supplier     = $request->supplier;
            $data->purchase_no  = $request->purchase_no;
            $data->paid         = $request->paid;
            $data->due          = $request->due;
            $data->amount       = '0';
            $data->shop         = Auth::user()->id;
            $data->user         = Auth::user()->id;
            $data->save();
        }





        // for ($i = 0; $i < count($request->mqty); $i++) {





        //     PurchaseItem::insert(

        //         [
        //             ['purchase_no' => $request->purchase_no, 'date' => $request->date, 'groupname' => $request->mgroup[$i], 'brand' => $request->mbrand[$i], 'category' => $request->mcategory[$i], 'name' => $request->mdescription[$i], 'supp_id' => $request->supplier, 'qty' => $request->mqty[$i], 'cost' => $request->mcost[$i], 'costcode' => $request->mcostcode[$i], 'total' => ($request->mqty[$i] * $request->mcost[$i]), 'totalsaleprice' => ($request->mqty[$i] * $request->msalesprice[$i]), 'code' => $request->mbarcode[$i], 'price' => $request->msalesprice[$i], 'shop' => Auth::user()->id, 'user' => Auth::user()->id, 'created_at' => Carbon::now()]

        //         ]

        //     );
        // }



        // for ($i = 0; $i < count($request->mqty); $i++) {

        //     Stock::insert(

        //         [
        //             ['groupname' => $request->mgroup[$i], 'brand' => $request->mbrand[$i], 'category_id' => $request->mcategory[$i], 'name' => $request->mdescription[$i], 'supp_id' => $request->supplier, 'quantity' => $request->mqty[$i], 'cost' => $request->mcost[$i], 'code' => $request->mbarcode[$i], 'price' => $request->msalesprice[$i], 'shop' => Auth::user()->id, 'user' => Auth::user()->id, 'created_at' => Carbon::now()]

        //         ]

        //     );
        // }



        // $msg = 'Products Purchased Successfully !!';
        //  $request->session()->flash('message', $msg);
        //  return redirect()->back();

        for ($i = 0; $i < count($request->mqty); $i++) {
            // Insert PurchaseItem records as before
            PurchaseItem::insert([
                [
                    'purchase_no' => $request->purchase_no,
                    'date' => $request->date,
                    'groupname' => $request->mgroup[$i],
                    'brand' => $request->mbrand[$i],
                    'category' => $request->mcategory[$i],
                    'name' => $request->mdescription[$i],
                    'supp_id' => $request->supplier,
                    'qty' => $request->mqty[$i],
                    'cost' => $request->mcost[$i],
                    'costcode' => $request->mcostcode[$i],
                    'total' => ($request->mqty[$i] * $request->mcost[$i]),
                    'totalsaleprice' => ($request->mqty[$i] * $request->msalesprice[$i]),
                    'code' => $request->mbarcode[$i],
                    'price' => $request->msalesprice[$i],
                    'shop' => Auth::user()->id,
                    'user' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                ]
            ]);
        
            // Check if the item already exists in Stock
            $stockItem = Stock::where('code', $request->mbarcode[$i])
                ->where('shop', Auth::user()->id)
                ->first();
        
            if ($stockItem) {
                // If item exists, update the quantity
                $stockItem->quantity += $request->mqty[$i];
                $stockItem->user = Auth::user()->id;
                $stockItem->updated_at = Carbon::now();
                $stockItem->save();
            } else {
                // If item does not exist, insert a new record
                Stock::insert([
                    [
                        'groupname' => $request->mgroup[$i],
                        'brand' => $request->mbrand[$i],
                        'category_id' => $request->mcategory[$i],
                        'name' => $request->mdescription[$i],
                        'supp_id' => $request->supplier,
                        'quantity' => $request->mqty[$i],
                        'cost' => $request->mcost[$i],
                        'code' => $request->mbarcode[$i],
                        'price' => $request->msalesprice[$i],
                        'shop' => Auth::user()->id,
                        'user' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                    ]
                ]);
            }
        }
        
        $msg = 'Products Purchased Successfully !!';
        $request->session()->flash('message', $msg);
        return redirect()->back();
        
   }
}
