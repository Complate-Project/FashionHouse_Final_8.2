<?php

namespace App\Http\Controllers;

use App\Admin\Collection;
use App\Admin\Customer;
use App\Admin\Sale;
use App\Admin\SaleCancel;
use App\CollectionAmount;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NewCollectionController extends Controller
{
    public function index(Request $request){

       
        $today = date('Y-m-d');
        $customer = Collection::orderBy('collections.id', 'DESC')
            // ->where('collections.shop', Auth::user()->id)
            ->join('customers', 'collections.customer', 'customers.id')
            ->select('customers.id', 'customers.name')
            ->get();
        // $custome = Customer::where('status', 1)
        //     // ->where('shop', Auth::user()->id)
        //     ->get();
        // // ->where('shop', Auth::user()->id)
        // // ->get();
        $custome = Sale::select('customer')->where('customer','!=', NULL)->distinct()->get();

        // return $custome;


        $collections = CollectionAmount::with('customer')->latest('id')->get();

       //return $collections;

        $data = Collection::orderBy('collections.id', 'DESC')
            // ->where('collections.shop', Auth::user()->id)
            ->where('collections.due', '!=', '0')
            ->leftJoin('customers', 'collections.customer', 'customers.id')
            ->leftJoin('deliveries', 'collections.delivery', 'deliveries.id')
            ->leftJoin('sale_cancels', 'collections.invoice', 'sale_cancels.sale_no')
            ->select('collections.*', 'customers.name as custo', 'deliveries.name as deliver')
            ->where('sale_cancels.sale_no', null)
            ->get();

           //return $data; 

        $collection_id = Collection::latest()->value('id');

        //return $collection_id;

        return view('Admin.NewCollection.Collection',compact('today','customer','custome','collections','data','collection_id'));
    }


    public function customer_find(Request $request)
    {
        $data = Collection::where('customer', $request->id)->first();
        return response()->json($data);
    }


    public function customer_payable_paid_data(Request $request)
    {
      
        $total_payable = Sale::where('customer', $request->id)->sum('payable');   
        $total_paid = Sale::where('customer', $request->id)->sum('paid');      
        $sale_cancel = SaleCancel::where('customer', $request->id)->sum('subTotal');      

               
        $total_amount = DB::table('collection_amounts')->where('customer_id',$request->id )  
        ->sum('amount');

        $data = $total_payable - ($total_paid+$total_amount+$sale_cancel);  

        return response()->json($data);

    }

    public function customer_invoice($id)
    {
        $data = Sale::where('sales.customer', $id)
            ->where('sales.due', '!=', '0')
            ->where('collections.invoice', null)
            ->leftJoin('collections', 'sales.sale_no', 'collections.invoice')
            ->select('sales.sale_no')
            ->pluck('sale_no');
        return response()->json($data);
    }

    public function customer_due(Request $request)
    {
        $data = Sale::where('sale_no', $request->id)->get();
        return response()->json($data);
    }

    public function store(Request $request)
    {
        // return "sdhfjlksdbhfskdbf";
        // return $request;


        $payment = CollectionAmount::create([
            "date" => $request->date,
            "collection_no" => $request->collection_no,
            "customer_id" => $request->customer_id,
            "previous_due" => $request->previous_due,
            "invoice_no" => $request->collection_no,
            "reference_no" => $request->reference_no,
            "remarks" => $request->remarks,
            "collection_type" => $request->collection_type,
            "amount" => $request->amount,
            "user" => Auth::user()->id,
            "shop" => Auth::user()->id
        ]);

        $data           = new Collection();
        $data->date     = $request->date;
        $data->customer = $request->customer_id;
        $data->delivery = $request->delivery;
        $data->invoice  = $request->collection_no;
        $data->paid     = $request->paid + $request->amount;
        $data->due      = $request->due;
        $data->amount   = $request->amount;
        $data->details  = $request->details;
        $data->shop     = Auth::user()->id;
        $data->user     = Auth::user()->id;
        $data->save();
        return redirect()->back()->with('success', 'Collection Added Successfully');
    }


}
