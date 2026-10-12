<?php

namespace App\Http\Controllers;

use App\Admin\Shop;
use Illuminate\Http\Request;
use App\Admin\Stock;
use App\Admin\BatchStock;
use Illuminate\Support\Facades\Auth;
use App\Imports\StockImport;
use Maatwebsite\Excel\Facades\Excel;
use DB;

class StockController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('inactiveShop');
    }

    public function index()
    {
        $data = Stock::orderBy('stocks.id', 'DESC')
            // ->where('stocks.shop', Auth::user()->id)
            ->where('stocks.quantity', '>', 0)
            ->leftJoin('products', 'stocks.code', 'products.barcode')
            ->leftJoin('categories', 'products.category', 'categories.id')
            ->select('stocks.*', 'categories.name as cat_name', 'products.generic_name as generic_name')
            ->get();

        $Qty   = $data->sum('quantity');
        $Cost  = $data->sum('cost');
        $Price = $data->sum('price');
        // dd($Price);
        return view('Admin.Stock.stock', compact('data', 'Qty', 'Cost', 'Price'));
    }


    public function stockedit(Request $request)
    {

        $product = Stock::where('id', $request->id)->first();
        if (!$product) {
            return redirect()->back()->with('danger', 'Stock record not found');
        }
        return view('Admin.Stock.stock-edit', compact('product'));
    }

    public function editable()
    {
        $data = Stock::orderBy('stocks.id', 'DESC')
            // ->where('stocks.shop', Auth::user()->id)
            ->where('stocks.quantity', '!=', 0)
            ->leftJoin('products', 'stocks.code', 'products.barcode')
            ->leftJoin('categories', 'products.category', 'categories.id')
            ->select('stocks.*', 'categories.name as cat_name', 'products.generic_name as generic_name')
            ->get();

        $Qty   = $data->sum('quantity');
        $Cost  = $data->sum('cost');
        $Price = $data->sum('price');
        // dd($Price);
        return view('Admin.Stock.stock_update', compact('data', 'Qty', 'Cost', 'Price'));
    }




    public function minimum()
    {
        $data = Stock::orderBy('stocks.id', 'DESC')
            // ->where('stocks.shop', Auth::user()->id)
            ->whereColumn('stocks.quantity', '<=', 'stocks.minimum')
            ->leftJoin('products', 'stocks.code', 'products.barcode')
            ->leftJoin('categories', 'products.category', 'categories.id')
            ->select('stocks.*', 'categories.name as cat_name')
            ->get();
        $Qty = $data->sum('quantity');
        $Cost = $data->sum('cost');
        $Price = $data->sum('price');
        return view('Admin.Stock.minimum', compact('data', 'Qty', 'Cost', 'Price'));
    }

    public function minimum_print()
    {
        $company = Shop::where('user_id', Auth::user()->id)->get();
        $data = Stock::orderBy('stocks.id', 'DESC')
            // ->where('stocks.shop', Auth::user()->id)
            ->whereColumn('stocks.quantity', '<=', 'stocks.minimum')
            ->leftJoin('products', 'stocks.code', 'products.barcode')
            ->leftJoin('categories', 'products.category', 'categories.id')
            ->select('stocks.*', 'categories.name as cat_name')
            ->get();
        $Qty = $data->sum('quantity');
        $Cost = $data->sum('cost');
        $Price = $data->sum('price');
        return view('Admin.Stock.minimum_print', compact('company', 'data', 'Qty', 'Cost', 'Price'));
    }

    public function batch_wise()
    {
        $datas = DB::table('batch_stocks')
            ->orderBy('id', 'DESC')
            ->where('quantity', '>', 0)
            // ->leftJoin('purchase_items','batch_stocks.code','purchase_items.code')                   
            // ->select('batch_stocks.*','purchase_items.supplier')
            // ->where('shop', Auth::user()->id)
            // ->paginate(10);
            ->get();
        // dd($datas);
        $Qty = $datas->sum('quantity');
        $Cost = $datas->sum('cost');
        $Price = $datas->sum('price');
        return view('Admin.Stock.batch_wise', compact('datas', 'Qty', 'Cost', 'Price'));
    }

    public function expiry()
    {


        $expired = date('Y-m-d', strtotime('+ 120 days'));

        $bdata = DB::table('batch_stocks')
            ->orderBy('id', 'DESC')
            // ->where('shop', Auth::user()->id)
            ->where('expiry_date', '<=', $expired)
            ->get();

        return view('Admin.Stock.expiry', compact('bdata'));
    }

    public function expiry_print()
    {
        $company = Shop::where('user_id', Auth::user()->id)->get();
        $expired = date('Y-m-d', strtotime('+ 90 days'));
        $bdata   = DB::table('batch_stocks')
            ->orderBy('id', 'DESC')
            // ->where('shop', Auth::user()->id)
            ->where('expiry_date', '<=', $expired)
            ->get();
        return view('Admin.Stock.expiry_print', compact('bdata', 'company'));
    }

    public function expired()
    {
        $today = date('Y-m-d');
        $data = DB::table('batch_stocks')
            ->orderBy('id', 'DESC')
            // ->where('shop', Auth::user()->id)
            ->where('expiry_date', '<', $today)
            ->get();
        $Qty = $data->sum('quantity');
        $Cost = $data->sum('cost');
        $Price = $data->sum('price');
        return view('Admin.Stock.expired', compact('data', 'Qty', 'Cost', 'Price'));
    }
    public function expired_print()
    {
        $company = Shop::where('user_id', Auth::user()->id)->get();
        $today = date('Y-m-d');
        $data = DB::table('batch_stocks')
            ->orderBy('id', 'DESC')
            // ->where('shop', Auth::user()->id)
            ->where('expiry_date', '<', $today)
            ->get();
        $Qty = $data->sum('quantity');
        $Cost = $data->sum('cost');
        $Price = $data->sum('price');
        return view('Admin.Stock.expired_print', compact('data', 'Qty', 'Cost', 'Price', 'company'));
    }

    public function importView()
    {
        return view('Admin.Stock.importView');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file',
        ]);
        $file  = $request->file('file');
        Excel::import(new StockImport, $file);
        return redirect(route('stock.index'))->with('success', 'Data Imported Successfully');
    }

    public function searchBox(Request $request)
    {

        $datas = DB::table('batch_stocks')
            ->orderBy('id', 'DESC')
            ->where('quantity', '>', 0)
            ->where('name', 'LIKE', '%' . $request->name . "%")
            // ->where('shop', Auth::user()->id)
            ->paginate(10);
        $Qty = $datas->sum('quantity');
        $Cost = $datas->sum('cost');
        $Price = $datas->sum('price');
        return view('Admin.Stock.searchBox', compact('datas', 'Qty', 'Cost', 'Price'));
    }



    public function searchBoxAdjustment(Request $request)
    {

        $datas = DB::table('batch_stocks')
            ->orderBy('id', 'DESC')
            ->where('quantity', '>', 0)
            ->where('name', 'LIKE', '%' . $request->name . "%")
            // ->where('shop', Auth::user()->id)
            ->paginate(10);
        $Qty = $datas->sum('quantity');
        $Cost = $datas->sum('cost');
        $Price = $datas->sum('price');
        return view('Admin.Stock.searchBoxAdjustment', compact('datas', 'Qty', 'Cost', 'Price'));
    }


    public function batch_wise_adjustment()
    {
        $datas = DB::table('batch_stocks')
            ->orderBy('id', 'DESC')
            ->where('quantity', '>', 0)
            // ->where('shop', Auth::user()->id)
            // ->paginate(10);
            ->get();
        $Qty = $datas->sum('quantity');
        $Cost = $datas->sum('cost');
        $Price = $datas->sum('price');
        return view('Admin.Stock.batch_wise_adjustment', compact('datas', 'Qty', 'Cost', 'Price'));
    }

    public function edit(Request $request)
    {
        // dd(0);
        $stock = DB::table('batch_stocks')->where('id', $request->id)->first();
        if (!$stock) {
            return redirect()->back()->with('danger', 'Batch stock not found');
        }
        return view('Admin.Stock.edit', compact('stock'));
    }

    public function update(Request $request)
    {
        BatchStock::where('id', $request->id)
            ->update([

                'batch_no'    => $request->batch_no,
                'price'    => $request->price,
                'cost'  => $request->cost,
                'expiry_date' => $request->expiry_date,
                'quantity' => $request->quantity,
            ]);
        return redirect(route('stock.batch.wise.adjustment'))->with('message', 'Updated Successfully');
    }
}
