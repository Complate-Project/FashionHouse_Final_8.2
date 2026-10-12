<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="{{asset('')}}Master/css/bootstrap.min.css">
    <style type="text/css">
        @media print {
            @page {
                size: auto;
            }
        }
    </style>
    
</head>
<body onload="window.print();window.history.back()">
    <div style="text-align:center;">
        @foreach ($company as $data)
        <h2>{{ $data->business_name }}</h2>
        <h6>Mobile No. : {{ Auth::user()->mobile }}</h6>
        <h6>{{ $data->address }}, {{ $data->area }}</h6>
        @endforeach
        <h4><u>Profit & Loss Report</u></h4>
        From : {{ $fromdate }} &nbsp;-&nbsp; To : {{ $todate }}
    </div>
    <br>
    <table class="table table-bordered">
        <thead>
            <th>SL.</th>
            <th>Particulars</th>
            <th colspan="2"></th>
            <th class="text-right">Balance (Tk.)</th>
        </thead>
        <tbody>
            <?php $i = 1;?>
            <tr>
                <td>{{ $i++ }}.</td>
                <td>Total Sales</td>
                <td></td>
                <td class="text-right">{{ $tSl }}</td>
                <td></td>
            </tr>
            <tr>
                <td>{{ $i++ }}.</td>
                <td>Sale Cancel</td>
                <td></td>
                <td class="text-right">{{ $tSc }}</td>
                <td></td>
            </tr>
            <tr>
                <td>{{ $i++ }}.</td>
                <td>Net Sales</td>
                <td></td>
                <td></td>
                <td class="text-right">{{ $nS = $tSl - $tSc }}</td>
            </tr>
            <tr>
                <td>{{ $i++ }}.</td>
                <td>Total Purchase</td>
                <td class="text-right">{{ $tPur }}</td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>{{ $i++ }}.</td>
                <td>Purchase Cancel</td>
                <td class="text-right">{{ $tPc }}</td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>{{ $i++ }}.</td>
                <td>Net Purchase</td>
                <td></td>
                <td></td>
                <td class="text-right">{{ $nP = $tPur - $tPc }}</td>
            </tr>
            <tr>
                <td>{{ $i++ }}.</td>
                <td>Current Stock</td>
                <td>
                    <?php $tCost = 0 ; ?>
                    @foreach ($stocks as $data)
                    <?php $cost = $data->quantity * $data->cost ; ?>
                    <?php $tCost += $cost ; ?>
                    @endforeach
                </td>
                <td style="text-align: right">{{ $tCost }}</td>
                <td></td>
            </tr>
            <tr>
                <td>{{ $i++ }}.</td>
                <td>Gross Profit</td>
                <td></td>
                <td></td>
                <td class="text-right">{{ $gPft }}</td>
            </tr>
            <tr>
                <td>{{ $i++ }}.</td>
                <td>Total Expense</td>
                <td class="text-right">{{ $tExp }}</td>
                <td></td>
                <td></td>
            </tr>
            {{--  <tr>
                <td>{{ $i++ }}.</td>
                <td>Total Discount</td>
                <td class="text-right">{{ $tDis }}</td>
                <td></td>
                <td></td>
            </tr>  --}}
            <tr>
                <td>{{ $i++ }}.</td>
                <td>Profit & Loss</td>
                <td></td>
                <td></td>
                <td class="text-right">{{ $pLos }}</td>
            </tr>
        </tbody>
    </table>
    <br><br>
    <div class="container">
        <div style="float:right; border-top:1px dashed black;">
            Authorized Sign
        </div>
    </div>
    <div class="navbar-fixed-bottom">
        <div style="float:left;">
                Printed By : {{ config('app.name') }}
        </div>
        <div style="float:right;">
            <?php echo "Date & Time : " . date("D, d M Y h:i:s a"); ?>
        </div>
    </div>
</body>
</html>