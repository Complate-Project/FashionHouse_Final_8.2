<?php

namespace App\Http\Controllers;

use App\Admin\Payment;
use App\Admin\Purchase;
use App\Admin\Shop;
use App\Admin\Supplier;
use App\Http\Controllers\Controller;
use App\PaymentAmount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use DateTime;

class NewPaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('inactiveShop');
        // $this->middleware('can:admin');
    }

    public function index(Request $request){
          // return "xcmbhvdfjkgbdfjk 111";
          $today = date('Y-m-d');
          // $supplier = Payment::where('payments.shop', Auth::user()->id)
          //         ->join('suppliers','payments.supplier','suppliers.id')
          //         ->select('suppliers.id','suppliers.name')
          //         ->get();
          $supplier = Payment::join('suppliers', 'payments.supplier', 'suppliers.id')
              ->select('suppliers.id', 'suppliers.name')
              ->get();
          $suppliers = Supplier::where('status', 1)
              // ->where('shop', Auth::user()->id)
              ->get();
  
          $payments = PaymentAmount::latest('id')->get();

          //return $payments;
  
          $data = Payment::orderBy('payments.id', 'DESC')
              // ->where('payments.shop', Auth::user()->id)
              ->where('payments.due', '!=', '0')
              ->leftJoin('suppliers', 'payments.supplier', 'suppliers.id')
              ->leftJoin('purchase_cancels', 'payments.purchase_no', 'purchase_cancels.purchase_no')
              ->select('payments.*', 'suppliers.name as supplie')
              ->where('purchase_cancels.purchase_no', null)
              ->get();
  
  
      $payment_id = Payment::latest()->value('id');


      return view('Admin.NewPayment.Payment',compact('today','supplier','suppliers','payments','data','payment_id'));
    }


    

  
    
    public function supplier_payable_paid_data(Request $request)
    {
        $total_payable = Purchase::where('supplier', $request->name)->sum('payable');  
        $total_paid = Purchase::where('supplier', $request->name)->sum('paid');       
        $supplier_id = Supplier::where('name', $request->name)->value('id');        
        $total_amount = DB::table('payment_amounts')->where('supplier_id',$supplier_id )  
        ->sum('amount');
        $data = $total_payable - ($total_paid+$total_amount);  
        return response()->json($data);
    }


    public function store(Request $request)
    {
        // return $request;

        $payment = PaymentAmount::create([
            "date" => $request->date,
            "payment_no" => $request->payment_no,
            "supplier_id" => $request->supplier_id,
            "previous_due" => $request->previous_due,
            "invoice_no" => $request->invoice_no,
            "reference_no" => $request->reference_no,
            "remarks" => $request->remarks,
            "payment_type" => $request->payment_type,
            "amount" => $request->amount,
            "user" => Auth::user()->id,
            "shop" => Auth::user()->id
        ]);

        $supplier_name= Supplier::where('id', $request->supplier_id )->value('name');

         $data = new Payment();
         $data->date = $request->date;
         $data->supplier = $supplier_name;
         $data->purchase_no = $request->payment_no;
         $data->paid = $request->paid;
         $data->due = $request->due;
         $data->amount = $request->amount;
         $data->details = $request->details;
         $data->shop = Auth::user()->id;
         $data->user = Auth::user()->id;
         $data->save();
        return redirect()->back()->with('success', 'Payment Added Successfully');
    }

    public function edit(Request $request)
    {
        $data = Payment::where('id', $request->id)->get();
        return response()->json($data);
    }

    public function update(Request $request)
    {
        $request->validate([
            'id'     => 'required',
            'amount' => 'required|numeric',
        ]);

        $payment = Payment::find($request->id);
        if (!$payment) {
            return redirect()->back()->with('danger', 'Payment not found');
        }

        $paid = ($request->paid ?? $payment->paid) + $request->amount;
        $due  = ($request->due ?? $payment->due) - $request->amount;

        $payment->update([
            'date'      => $request->date ?: $payment->date,
            'paid'      => $paid,
            'due'       => $due,
            'amount'    => $request->amount,
            'details'   => $request->details ?: $payment->details,
        ]);

        DB::table('today_payment')->insert([
            'date'    => date('Y-m-d'),
            'invoice' => $request->invoice ?: $payment->purchase_no,
            'paid'    => $request->amount,
            'shop'    => Auth::user()->id,
            'user'    => Auth::user()->id,
        ]);

        return redirect()->back()->with('message', 'Payment Updated Successfully');
    }

    public function destroy(Request $request)
    {
        $data = Payment::find($request->id);
        if ($data) {
            $data->delete();
        }
        return redirect()->back()->with('danger', 'Payment Deleted Successfully');
    }

    public function datewise_report(Request $request)
    {
        $request->session()->flush();
        $supli = Supplier::where('shop', Auth::user()->id)->get();
        $d = new DateTime("now");
        $today = $d->format('Y-m-d');
        $fromdate = $request->fromdate;
        if ($request->supplier) {
            $supplier = $request->supplier;
        } else {
            $supplier = 'All';
        }
        if ($request->todate) {
            $todate = $request->todate;
        } else {
            $todate = $today;
        }
        if ($supplier == 'All') {
            $payment = Payment::orderBy('payments.id', 'DESC')
                // ->where('payments.shop', Auth::user()->id)
                ->whereBetween('payments.date', [$fromdate, $todate])
                ->leftJoin('suppliers', 'payments.supplier', 'suppliers.id')
                ->select('payments.*', 'suppliers.name as suppli')
                ->get();
            Session::put('supli', $supplier);
            Session::put('supplier', $supplier);
        } elseif ($supplier == 'Cash') {
            $payment = Payment::orderBy('payments.id', 'DESC')
                ->where('payments.shop', Auth::user()->id)
                ->where('payments.supplier', $supplier)
                ->whereBetween('payments.date', [$fromdate, $todate])
                ->leftJoin('suppliers', 'payments.supplier', 'suppliers.id')
                ->select('payments.*', 'suppliers.name as suppli')
                ->get();
            Session::put('supli', $supplier);
            Session::put('supplier', $supplier);
        } else {
            $payment = Payment::orderBy('payments.id', 'DESC')
                ->where('payments.supplier', $supplier)
                ->where('payments.shop', Auth::user()->id)
                ->whereBetween('payments.date', [$fromdate, $todate])
                ->leftJoin('suppliers', 'payments.supplier', 'suppliers.id')
                ->select('payments.*', 'suppliers.name as suppli')
                ->get();
            $sup = Supplier::where('id', $supplier)->first();
            Session::put('supplier', $sup->name);
            Session::put('supli', $supplier);
        }
        $Paid   = $payment->sum('paid');
        $Due    = $payment->sum('due');
        $Amou   = $payment->sum('amount');

        Session::put('fromdate', $fromdate);
        Session::put('todate', $todate);
        return view(
            'Admin.Payment.datewise_report',
            compact('supli', 'payment', 'fromdate', 'todate', 'supplier', 'Paid', 'Due', 'Amou')
        );
    }

    public function datewise_print(Request $request)
    {
        $company = Shop::where('user_id', Auth::user()->id)->get();
        $supli      = Session::get('supli');
        $supplier   = Session::get('supplier');
        $fromdate   = Session::get('fromdate');
        $todate     = Session::get('todate');
        if ($supli == 'All') {
            $payment = Payment::orderBy('payments.id', 'DESC')
                ->where('payments.shop', Auth::user()->id)
                ->whereBetween('payments.date', [$fromdate, $todate])
                ->leftJoin('suppliers', 'payments.supplier', 'suppliers.id')
                ->select('payments.*', 'suppliers.name as suppli')
                ->get();
        } else {
            $payment = Payment::orderBy('payments.id', 'DESC')
                ->where('payments.supplier', $supli)
                ->where('payments.shop', Auth::user()->id)
                ->whereBetween('payments.date', [$fromdate, $todate])
                ->leftJoin('suppliers', 'payments.supplier', 'suppliers.id')
                ->select('payments.*', 'suppliers.name as suppli')
                ->get();
        }
        $Paid   = $payment->sum('paid');
        $Due    = $payment->sum('due');
        $Amou   = $payment->sum('amount');
        return view(
            'Admin.Payment.datewise_print',
            compact('company', 'supli', 'payment', 'fromdate', 'todate', 'supplier', 'Paid', 'Due', 'Amou')
        );
    }
}
