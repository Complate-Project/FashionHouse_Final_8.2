<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Admin\Conversion;
use Illuminate\Support\Facades\Auth;

class ConversionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('inactiveShop');
        $this->middleware('can:admin');
    }

    public function index()
    {
        $data = Conversion::orderBy('id', 'DESC')
                ->get();
        return view('Admin.Conversion.conversion', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'primary_unit'   => 'required|string|max:255',
            'secondary_unit' => 'required|string|max:255',
        ]);

        $data                 = new Conversion();
        $data->primary_unit   = $request->primary_unit;
        $data->secondary_unit = $request->secondary_unit;
        $data->status         = '1';
        $data->shop           = Auth::user()->id;
        $data->save();
        return redirect()->back()->with('message','Conversion Added Successfully');
    }

    public function edit(Request $request)
    {
        $data = Conversion::where('id', $request->id)->get();
        return response()->json($data);
    }

    public function update(Request $request)
    {
        $request->validate([
            'primary_unit'   => 'required|string|max:255',
            'secondary_unit' => 'required|string|max:255',
        ]);

        Conversion::where('id',$request->id)
                ->update([
                        'primary_unit'   => $request->primary_unit,
                        'secondary_unit' => $request->secondary_unit,
                    ]);
        return redirect()->back()->with('message','Conversion Updated Successfully');
    }

    public function status(Request $request)
    {
        $data = Conversion::find($request->id);
        if ($data->status == '1') {
            $data->status = '0';
        }
        else{
            $data->status = '1';
        }
        $data->save();
        return redirect()->back()->with('status','Conversion Status Changed Successfully');
    }

    public function destroy(Request $request)
    {
        $data = Conversion::find($request->id);
        $data->delete();
        return redirect()->back()->with('danger','Conversion Deleted Successfully');
    }

}
