@extends('Master.main')
@section('title')
    Dashboard
@endsection
@section('content')
    <div class="product-sales-area mg-tb-15">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
                    <div class="product-sales-chart">
                        <div class="portlet-title">
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <div class="caption pro-sl-hd">
                                        <span class="caption-subject text-uppercase"><b>Product Sales</b></span>
                                    </div>
                                </div>
                                <!--  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                                                                                                        <div class="actions graph-rp">
                                                                                                                                            <div class="btn-group" data-toggle="buttons">
                                                                                                                                                <label class="btn btn-grey active">
                                                                                                                                                    <input type="radio" name="options" class="toggle" id="option1" checked="">Today</label>
                                                                                                                                                <label class="btn btn-grey">
                                                                                                                                                    <input type="radio" name="options" class="toggle" id="option2">Week</label>
                                                                                                                                            </div>
                                                                                                                                        </div>
                                                                                                                                    </div> -->
                            </div>
                        </div>
                        <div>

                            <table id="table" data-toggle="table" data-pagination="true" data-search="true"
                                data-show-columns="true" data-show-pagination-switch="true" data-show-refresh="true"
                                data-key-events="true" data-show-toggle="true" data-resizable="true" data-cookie="true"
                                data-cookie-id-table="saveId" data-show-export="true" data-click-to-select="true"
                                data-toolbar="#toolbar">
                                <thead>
                                    <tr>
                                        <th data-field="state" data-checkbox="true"></th>
                                        <th data-field="sl" style="text-align: center;">SL</th>
                                        <th data-field="date" data-editable="false">Date</th>
                                        <th data-field="sale_no" data-editable="false" style="text-align: center;">Sale No.
                                        </th>
                                        <th data-field="supplier" data-editable="false" style="text-align: center;">Customer
                                        </th>
                                        <th data-field="totalQty" data-editable="false" style="text-align: center;">Quantity
                                        </th>
                                        <th data-field="subTotal" data-editable="false" style="text-align: center;">Total
                                        </th>
                                        {{-- <th data-field="payable" data-editable="false" style="text-align: center;">Payable</th> --}}

                                    </tr>
                                </thead>
                                {{-- <tbody>
                                    <td>hi</td>
                                </tbody> --}}
                                <tbody>
                                    <?php $i = 1; ?>
                                    @foreach ($data as $data)
                                        <tr>
                                            <td></td>
                                            <td>{{ $i++ }}</td>
                                            <td>{{ $data->date }}</td>
                                            <td>{{ $data->sale_no }}</td>
                                            <td>
                                                @if ($data->custom == null)
                                                    Cash
                                                @else
                                                    {{ $data->custom }}
                                                @endif
                                            </td>

                                            <td style="text-align: right;">{{ $data->totalQty }}</td>
                                            <td style="text-align: right;">{{ $data->payable }}</td>
                                            {{-- <td style="text-align: right;">12</td> --}}



                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="5" style="text-align:right;">Total : &nbsp;</td>
                                        <td>&nbsp; {{ $Qty }}</td>
                                        <td>&nbsp; {{ $Total }}</td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>



                        </div>

                    </div>

                    {{--  <div class="row" style="margin-top: 17px;">
                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                            <div class="white-box analytics-info-cs mg-b-10">
                                <h3 class="box-title" style="font-size:15px;">Today Collection</h3>
                                <ul class="list-inline" style="font-size:20px;">
                                    <li class="">

                                        <span class="counter text-primary" style="font-weight:bold;">
                                            {{ $salepaid }}
                                        </span>
                                    </li>
                                </ul>
                            </div>
                        </div> --}}

                    <div class="row" style="margin-top: 17px;">
                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                            <div class="white-box analytics-info-cs mg-b-10">
                                <h3 class="box-title" style="font-size:15px;"> Today Expense</h3>
                                <ul class="list-inline" style="font-size:20px;">
                                    <li class="">

                                        <span class="counter text-primary" style="font-weight:bold;">
                                            {{ $tExp }}
                                        </span>
                                    </li>
                                </ul>
                            </div>
                        </div>


                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                            <div class="white-box analytics-info-cs mg-b-10">
                                <h3 class="box-title" style="font-size:15px;">Today Payment</h3>
                                <ul class="list-inline" style="font-size:20px;">
                                    <li class="">
                                        <span class="counter text-success" style="font-weight:bold;">
                                            {{ $purchasepaid }}
                                        </span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                            <div class="white-box analytics-info-cs mg-b-10">
                                <h3 class="box-title" style="font-size:15px;">Today Sales Return</h3>
                                <ul class="list-inline" style="font-size:20px;">
                                    <li class="">
                                        <span class="counter text-info" style="font-weight:bold;">
                                            {{ $saleReturnpaid }}
                                        </span>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        @if (Auth::user()->role == 'Admin')
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <div class="white-box analytics-info-cs mg-b-10">
                                    <h3 class="box-title" style="font-size:15px;">Today Gross Profit</h3>
                                    <ul class="list-inline" style="font-size:20px;">
                                        <li class="">
                                            <span class="counter text-info" style="font-weight:bold;">
                                                {{ $gP }}
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        @endif


                    </div>

                    @can('superAdmin')
                        <div class="row" style="margin-top: 17px;">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="white-box analytics-info-cs mg-b-10">
                                    <h3 class="box-title" style="font-size:15px;">Monthly Shop Registration</h3>
                                    <ul class="list-inline" style="font-size:20px;">
                                        <li class="">
                                            <span class="counter text-primary" style="font-weight:bold;">0</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="white-box analytics-info-cs mg-b-10">
                                    <h3 class="box-title" style="font-size:15px;">Total Registrated Shop</h3>
                                    <ul class="list-inline" style="font-size:20px;">
                                        <li class="">
                                            <span class="counter text-info" style="font-weight:bold;">0</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="white-box analytics-info-cs mg-b-10">
                                    <h3 class="box-title" style="font-size:15px;">Total Active Shop</h3>
                                    <ul class="list-inline" style="font-size:20px;">
                                        <li class="">
                                            <span class="counter text-success" style="font-weight:bold;">0</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endcan
                </div>

                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                    @can('admin')
                        <div class="white-box analytics-info-cs mg-b-10 res-mg-t-30">
                            <h5 class="box-title">Today Purchase</h5>
                            <ul class="list-inline" style="font-size:20px;">
                                <li class="">Tk.
                                    <span class="counter text-success" style="font-weight:bold;">{{ $todayPurchase }}</span>
                                </li>
                            </ul>
                        </div>


                        <div class="white-box analytics-info-cs mg-b-10">
                            <h5 class="box-title">Today Sales</h5>
                            <ul class="list-inline" style="font-size:20px;">
                                <li class="">Tk.
                                    <span class="counter text-info" style="font-weight:bold;">{{ $tSal }}</span>
                                </li>
                            </ul>
                        </div>
                        <div class="white-box analytics-info-cs mg-b-10 res-mg-t-30">
                            <h5 class="box-title">Current Stock</h5>
                            <ul class="list-inline" style="font-size:20px;">
                                {{-- <li class="">Tk.
                                    <span class="counter text-success" style="font-weight:bold;"></span>
                                </li> --}}
                                <li class="">
                                    <?php
                                    
                                    $net_total_price = 0;
                                    ?>
                                    @foreach ($current_stock as $stock)
                                        <span class="counter text-info"
                                            style="display:none">{{ $totalcost = $stock->cost * $stock->quantity }}</span>
                                        <?php $net_total_price += $totalcost; ?>
                                    @endforeach

                                    <span>TK. {{ $net_total_price }} </span>

                                </li>
                            </ul>
                        </div>
                        <div class="white-box analytics-info-cs mg-b-10">

                            <h5 class="box-title">Today Discount</h5>
                            <ul class="list-inline" style="font-size:20px;">
                                <li class="">
                                    <?php
                                    $total_discount = 0;
                                    $total_discount_per = 0;
                                    ?>
                                    @foreach ($discounts as $item)
                                        {{-- <span class="counter text-info" style="font-weight:bold;">{{ $item->paid }}</span> --}}
                                        @if ($item->d_type == 'TK')
                                            <span class="counter text-info"
                                                style="display:none">{{ $total_discount_tk = $item->discount }}</span>
                                            <?php $total_discount += $total_discount_tk; ?>
                                        @endif

                                        @if ($item->d_type == '%')
                                            @php
                                                $discount = ($item->subTotal * $item->discount) / 100;
                                                $total_discount_per += round($discount);
                                            @endphp
                                        @endif
                                    @endforeach
                                    {{-- <span>TK. {{  $total_discount }}</span> --}}
                                    <span>TK. {{ $total_discount_per + $total_discount }}</span>
                                </li>


                            </ul>

                        </div>

                        {{-- <div class="white-box analytics-info-cs mg-b-10">

                            <h5 class="box-title">Today Discount </h5>
                            <ul class="list-inline" style="font-size:20px;">
                                <li class="">Tk.
                                    @foreach ($data as $item)
                                        <span class="counter text-info"
                                            style="font-weight:bold;">ll</span>
                                    @endforeach
                                </li>




                            </ul>

                        </div> --}}



                        {{-- <div class="white-box analytics-info-cs mg-b-10">

                            <h5 class="box-title">Today Discount</h5>
                            <ul class="list-inline" style="font-size:20px;">

                            </ul>

                        </div> --}}


                        <div class="white-box analytics-info-cs">
                            <h5 class="box-title">Today Cash</h5>
                            <ul class="list-inline" style="font-size:20px;">
                                <li class="">Tk.
                                    <span class="counter text-danger" style="font-weight:bold;">
                                        {{ $tcash + $t_collection }}
                                    </span>

                                    {{-- <span class="counter text-danger" style="font-weight:bold;"> {{ $cash }}</span> --}}
                                </li>
                            </ul>
                        </div>
                        <!-- <div class="white-box analytics-info-cs">
                                                                                                                                                                                                                                    <h5 class="box-title">Gross Profit</h5>
                                                                                                                                                                                                                                    <ul class="list-inline" style="font-size:20px;">
                                                                                                                                                                                                                                        <li class="">Tk.
                                                                                                                                                                                                                                            <span class="counter text-danger" style="font-weight:bold;">{{ $gross }}</span>
                                                                                                                                                                                                                                        </li>
                                                                                                                                                                                                                                    </ul>
                                                                                                                                                                                                                                </div> -->
                    @endcan
                    @can('manager')
                        <div class="white-box analytics-info-cs mg-b-10 res-mg-t-30">
                            <h5 class="box-title">Today Purchase</h5>
                            <ul class="list-inline" style="font-size:20px;">
                                <li class="">Tk.
                                    <span class="counter text-success" style="font-weight:bold;">{{ $todayPurchase }}</span>
                                </li>
                            </ul>
                        </div>
                        <div class="white-box analytics-info-cs mg-b-10">
                            <h5 class="box-title">Today Sales</h5>
                            <ul class="list-inline" style="font-size:20px;">
                                <li class="">Tk.
                                    <span class="counter text-info" style="font-weight:bold;">{{ $tSal }}</span>
                                </li>
                            </ul>
                        </div>


                        <div class="white-box analytics-info-cs mg-b-10">
                            <h5 class="box-title">Today Expense</h5>
                            <ul class="list-inline" style="font-size:20px;">
                                <li class="">Tk.
                                    <span class="counter text-warning" style="font-weight:bold;">{{ $tExp }}</span>
                                </li>
                            </ul>
                        </div>
                    @endcan

                    @can('salesMan')
                        <div class="white-box analytics-info-cs mg-b-10 res-mg-t-30">
                            <h5 class="box-title">Today Purchase</h5>
                            <ul class="list-inline" style="font-size:20px;">
                                <li class="">Tk.
                                    <span class="counter text-success" style="font-weight:bold;">{{ $tPur ?? '' }}</span>
                                </li>
                            </ul>
                        </div>
                        <div class="white-box analytics-info-cs mg-b-10">
                            <h5 class="box-title">Today Sales</h5>
                            <ul class="list-inline" style="font-size:20px;">
                                <li class="">Tk.
                                    <span class="counter text-info" style="font-weight:bold;">{{ $tSal }}</span>
                                </li>
                            </ul>
                        </div>


                        <div class="white-box analytics-info-cs mg-b-10">
                            <h5 class="box-title">Today Expense</h5>
                            <ul class="list-inline" style="font-size:20px;">
                                <li class="">Tk.
                                    <span class="counter text-warning" style="font-weight:bold;">{{ $tExp }}</span>
                                </li>
                            </ul>
                        </div>
                    @endcan
                    @can('superAdmin')
                        <div class="white-box analytics-info-cs mg-b-10">
                            <h3 class="box-title" style="font-size:15px;">Monthly Shop Registration</h3>
                            <ul class="list-inline" style="font-size:20px;">
                                <li class="">
                                    <span class="counter text-primary" style="font-weight:bold;">{{ $tMsr }}</span>
                                </li>
                            </ul>
                        </div>
                        <div class="white-box analytics-info-cs mg-b-10">
                            <h3 class="box-title" style="font-size:15px;">Total Registrated Shop</h3>
                            <ul class="list-inline" style="font-size:20px;">
                                <li class="">
                                    <span class="counter text-info" style="font-weight:bold;">{{ $tRs }}</span>
                                </li>
                            </ul>
                        </div>
                        <div class="white-box analytics-info-cs mg-b-10">
                            <h3 class="box-title" style="font-size:15px;">Total Active Shop</h3>
                            <ul class="list-inline" style="font-size:20px;">
                                <li class="">
                                    <span class="counter text-success" style="font-weight:bold;">{{ $tAs }}</span>
                                </li>
                            </ul>
                        </div>
                        <div class="white-box analytics-info-cs mg-b-10">
                            <h3 class="box-title" style="font-size:15px;">Total Inactive Shop</h3>
                            <ul class="list-inline" style="font-size:20px;">
                                <li class="">
                                    <span class="counter text-danger" style="font-weight:bold;">{{ $tIs }}</span>
                                </li>
                            </ul>
                        </div>
                        <div class="white-box analytics-info-cs">
                            <h3 class="box-title" style="font-size:15px;">Total Demo Package Shop</h3>
                            <ul class="list-inline" style="font-size:20px;">
                                <li class="">
                                    <span class="counter text-warning" style="font-weight:bold;">{{ $tDps }}</span>
                                </li>
                            </ul>
                        </div>
                    @endcan
                    @can('reference')
                        <div class="white-box analytics-info-cs mg-b-10 res-mg-t-30">
                            <h3 class="box-title">Total Registrated Shop</h3>
                            <ul class="list-inline" style="font-size:20px;">
                                <li class="">
                                    <span class="counter text-success" style="font-weight:bold;">{{ $Rtrs }}</span>
                                </li>
                            </ul>
                        </div>
                        <div class="white-box analytics-info-cs mg-b-10">
                            <h3 class="box-title">Total Active Shop</h3>
                            <ul class="list-inline" style="font-size:20px;">
                                <li class="">
                                    <span class="counter text-info" style="font-weight:bold;">{{ $Rtas }}</span>
                                </li>
                            </ul>
                        </div>
                        <div class="white-box analytics-info-cs mg-b-10">
                            <h3 class="box-title">Total Inactive Shop</h3>
                            <ul class="list-inline" style="font-size:20px;">
                                <li class="">
                                    <span class="counter text-warning" style="font-weight:bold;">{{ $Rtis }}</span>
                                </li>
                            </ul>
                        </div>
                        <div class="white-box analytics-info-cs">
                            <h3 class="box-title">Total Payment</h3>
                            <ul class="list-inline" style="font-size:20px;">
                                <li class="">Tk.
                                    <span class="counter text-danger" style="font-weight:bold;">{{ $Rtp }}</span>
                                </li>
                            </ul>
                        </div>
                    @endcan
                </div>
            </div>
        </div>
    </div>

    {{-- <div class="calender-area mg-tb-15">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="calender-inner">
                    <div id='calendar'></div>
                </div>
            </div>
        </div>
    </div>
</div> --}}
@endsection
