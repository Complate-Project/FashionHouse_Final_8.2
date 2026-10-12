@extends('Master.main')
@section('title')
Batch Wise Stock Adjustment
@endsection
@section('content')

    <!-- <style type="text/css">
        .orng{
            color: orange;
        }
        .bkorng{
            background-color: orange;
        }
    </style> -->

<div class="data-table-area mg-tb-15">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="sparkline13-list">
                    <div class="sparkline13-hd">
                        <div class="main-sparkline13-hd">
                            <div style="float:right;">
                                <!-- *<small class="bkorng">Quantity Less Than Minimum Stock</small>  -->
                            </div>
                            <h1>Batch Wise Stock Adjustment</h1>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                     <form class="form-inline" action="{{ route('stock.searchBoxAdjustment') }}" method="post">
                        @csrf
                        <input class="form-control mr-sm-2" type="search" placeholder="Search" aria-label="Search" name="name" style="margin-left: 810px; width: 200px;height: 20px;">         
                        <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
                      </form><br>
                      
                    <div class="sparkline13-graph">
                        <div class="datatable-dashv1-list custom-datatable-overright">
                            
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th data-field="state" data-checkbox="true"></th>
                                        <th>SL.</th>
                                        <th>Code</th>
                                        <th>Product</th>
                                        <th>Batch No.</th>
                                        <th>Expiry Date</th>
                                        <th>Stock Quantity</th>
                                        <th>Cost Price</th>
                                        <th>Sale Price</th>
                                        <th>Total Cost</th>
                                        <th>Total Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                	@php 
                                        $i = 1; 
                                        $qty = 0; 
                                        $Qty = 0; 
                                        $cost = 0; 
                                        $price = 0; 
                                        $t_Cost = 0;
                                        $t_Price = 0;
                                    @endphp
                                    @foreach ($datas as $data)
                                    <tr>
                                        <td></td>
                                        <td>{{ $i++ }}.</td>
                                        <td>{{ $data->code }}</td>
                                        <td>{{ $data->name }}</td>
                                        <td>{{ $data->batch_no }}</td>
                                        <td>{{ $data->expiry_date }}</td>
                                        <td>{{ $qty = $data->quantity }}</td>
                                        <td>{{ $data->cost }}</td>
                                        <td>{{ $data->price }}</td>
                                        <td>{{ $cost = $data->quantity * $data->cost }}</td>
                                        <td>{{ $price = $data->quantity * $data->price }}</td>
                                    </tr>
                                    @php 
                                    	$t_Cost += $cost; 
                                    	$t_Price += $price; 
                                    	$Qty += $qty; 
                                	@endphp
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td class="text-right" colspan="6">SubTotal : &nbsp;</td>
                                        <td>&nbsp; {{ $Qty }}</td>
                                        <td></td>
                                        <td></td>
                                        <td>&nbsp;&nbsp; {{ $t_Cost }}</td>
                                        <td>&nbsp; {{ $t_Price }}</td>
                                    </tr>
                                </tfoot>
                            </table><br></br>
                         
                           {{ $datas->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection