<!DOCTYPE html>
<html lang="en">
<head>
    <style type="text/css">
        .text {
            text-align: center;
            font-family: monospace;
        }

        .left-align {
            float: left;
        }

        .tbl {
            padding-right: 10px;
            width: 10px;
            float: left;
            text-align: right;
            font-family: monospace;
        }

        .tbl1 {
            padding-left: 10px;
            padding-right: 10px;
            width: 100px;
            float: left;
            text-align: left;
            font-family: monospace;
        }

        .tbl2 {
            width: 100px;
            float: left;
            text-align: center;
            font-family: monospace;
        }

        .tbl3 {
            width: 60px;
            float: left;
            text-align: center;
            font-family: monospace;
        }

        @media print {
            @page {
                size: auto;
            }
        }
    </style>
</head>

<body onload="window.print();window.history.back()" style="width: 350px; min-height: 350px;">
        @foreach ($company as $com)
      <div class="text" style="width:400px; text-align:center;font-weight:bold;">
                <img src="..\public\FrontEnd\images\logo.jpg" alt="" srcset="" style="width:80%; height:20%;">
         {{--    <b style="font-size:23px;">{{ $com->business_name }}</b> --}}
            <br><br>{{ $com->address }} {{--, {{ $com->area }}--}}
            <br> {{ Auth::user()->mobile }}
        </div>
        @endforeach
        @foreach($data as $data)
        <div class="text" style="width:400px; border-top: 1px solid;">
            <div class="center-align">
                    Invoice: <b>{{ $data->sale_no }}</b>
                    <br>
                    Date: {{ $data->created_at }}
                    <br>
                 {{--    Sold By: {{ $data->user }} --}}
                       Sold By: {{ $data->user }}
                    <br>
               {{--    Payment Mathod: {{ $data->p_type}} --}}
            </div>
        </div>
        <div class="text" style="width:400px; border-top: 1px solid; height:20px; ">
            <div style="center-align">
                    Name: 
                    @if($data->customer_name == null)
                        Cash
                    @else
                        {{ $data->customer_name }} 
                    @endif
                    <br> Mobile: {{ $data->phone }} 
                     Address: {{ $data->address }}
                      
            </div>
        </div>
        <br>
        <div class="text" style="width:400px; border-top: 1px solid;">
            <div class="tbl">SL.</div>
            <div class="tbl1">Description</div>
            <div class="tbl3">Qty.</div>
            <div class="tbl2">Price</div>
            <div class="tbl2">Total</div>
            <br>
            <?php $i = 1; ?>
            @foreach($details as $item)
                <div class="tbl">{{ $i++ }}.</div>
                <div class="tbl1" style="font-size: 18px;">
                    {{-- {{ $item->name }} --}}
                {{-- <!--     ({{$item->code}}) --> --}}
                {{ Str::limit($item->name, 7) }} <br>
                </div>
                <div class="tbl3"style="font-size: 18px;">{{ $item->qty }}</div>
                <div class="tbl2"style="font-size: 18px;">{{ $item->price }}</div>
                <div class="tbl2"style="font-size: 18px;">{{ $total =  $item->qty * $item->price }}</div>
                <br><br>
                
            @endforeach
             <div class="text" style="width:400px; border-top: 1px solid;">
            <div class="text" style="font-size: 18px;" "border-top: 1px solid;">
                <div>
                    <div class="text" style="float: right;">Total Quantity
                        : {{ $data->totalQty  }}</div>
                    <br>
                    <div class="text" style="float: right;">Total
                        : {{ $data->subTotal  }} Tk</div>
                    <br>
                    <div class="text" style="float: right;">Discount 
                        : {{ $data->discount }} {{ $data->d_type }} </div>
                    <br>
                      {{--  <div class="text" style="float: right;">Delivery Charge
                        : {{ $data->dCharge  }} Tk</div> 
                     <br> --}}
                    <div class="text" style="float: right;">Sub Total : {{ $data->payable  }} Tk</div>
                    <br>
                    <div class="text" style="float: right;">Paid Amount
                        : {{ $data->paid  }} Tk</div>
                    <br>
                    <div class="text" style="float: right;">Return Amount
                        : {{ $data->return  }} Tk</div>
                    <br>
                     <div class="text" style="float: right;">Due Amount
                        : {{ $data->due  }} Tk</div> 
                    <br>
                </div>
                <div class="col-md-12">
                    <h4 style="text-align: center;">Develop By Dokan Pos</h4>
                </div>
            </div>
        </div>
        @break
        @endforeach
</body>
</html>