<?php

namespace App\Http\Controllers;

use App\Admin\Shop;
use App\User;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;


class BarcodeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('inactiveShop');
    }

    public function index(Request $request)
    {



        $d = new DateTime("now");
        $today = $d->format('Y-m-d');
        $fromdate = $request->fromdate;
        if ($request->todate) {
            $todate = $request->todate;
        } else {
            $todate = $today;
        }
        $barcode = DB::table('purchase_items')
            ->where('purchase_items.shop', Auth::user()->id)
            ->orderBy('purchase_items.id', 'DESC')
            ->whereBetween('purchase_items.date', [$fromdate, $todate])
            ->select('purchase_items.*')
            ->get();

        $primaryCartItems = \Cart::session('primary_cart')->getContent();

        // return $barcode;            
        return view('Admin.Barcode.generate_barcode', compact('fromdate', 'primaryCartItems', 'todate', 'barcode'));
    }

    public function latest(Request $request)
    {
        $todate = (new DateTime("now"))->format('Y-m-d');

        $barcode = DB::table('purchase_items')
            ->where('purchase_items.shop', Auth::user()->id)
            ->whereDate('purchase_items.date', $todate)
            ->orderBy('purchase_items.id', 'DESC')
            ->select('purchase_items.*')
            ->get();
        $secondaryCartItems = \Cart::session('secondary_cart')->getContent();
        return view('Admin.Barcode.Latest_generate_barcode', compact('barcode','secondaryCartItems'));
    }

    public function edit(Request $request)
    {
        $data = DB::table('purchase_items')
            ->where('purchase_items.id', $request->id)
            ->select('purchase_items.*')
            ->get();


        return response()->json($data);
    }

    public function update(Request $request)
    {
        $request->validate([
            'id'    => 'required',
            'name'  => 'required',
            'price' => 'required|numeric',
            'qty'   => 'required|numeric',
        ]);
        // \Cart::add(array(
        //     'id'         => $request->id,
        //     'name'       => $request->name,
        //     'price'      => $request->price,
        //     'quantity'   => $request->qty,
        //     'attributes' => array(
        //         'costcode'   => $request->costcode,
        //         'code'   => $request->code,
        //     )
        // ));
        \Cart::session('primary_cart')->add([
            'id'         => $request->id,
            'name'       => $request->name,
            'price'      => $request->price,
            'quantity'   => $request->qty,
            'attributes' => [
                'costcode' => $request->costcode,
                'code'     => $request->code,
            ]
        ]);



        $msg = "Barcode Added to Cart Successfully ....";
        $request->session()->flash('status', $msg);
    }
    public function update_again(Request $request)
    {
        $request->validate([
            'id'    => 'required',
            'name'  => 'required',
            'price' => 'required|numeric',
            'qty'   => 'required|numeric',
        ]);
        \Cart::session('secondary_cart')->add([
            'id'         => $request->id,
            'name'       => $request->name,
            'price'      => $request->price,
            'quantity'   => $request->qty,
            'attributes' => [
                'costcode' => $request->costcode,
                'code'     => $request->code,
            ]
        ]);



        $msg = "Barcode Added to Cart Successfully ....";
        $request->session()->flash('status', $msg);
    }

    public function remove_again(Request $request)
    {
        \Cart::session('secondary_cart')->remove($request->id);
        return redirect()->back()->with('warning', 'Barcode Removed from Cart...');
    }
    public function remove(Request $request)
    {
        //\Cart::remove($request->id);
        \Cart::session('primary_cart')->remove($request->id);
        return redirect()->back()->with('warning', 'Barcode Removed from Cart...');
    }

    public function clean()
    {
        Session::flush();
        return redirect()->back()->with('danger', 'All Barcodes Cleared from Cart...');
    }

    public function generate(Request $request)
    {


        $company = Shop::where('user_id', Auth::user()->id)->first();
        $business_name = $company ? $company->business_name : '';
        $secondaryCartItems = \Cart::session('secondary_cart')->getContent();
        return view('Admin.Barcode.print_barcode', compact('business_name','secondaryCartItems'));
    }

    public function generate_two(Request $request){
        $company = Shop::where('user_id', Auth::user()->id)->first();
        $business_name = $company ? $company->business_name : '';
        $primaryCartItems = \Cart::session('primary_cart')->getContent();
        return view('Admin.Barcode.print_barcode_two', compact('business_name','primaryCartItems'));
    }
}
