<!DOCTYPE html>
<html lang="en">
    <link rel="stylesheet" href="{{ asset('') }}FrontEnd/css/bootstrap.min.css">
    <head>
        <style type="text/css">
            @media print {
                @page {
                    size: auto;
                }
            }
        </style>
    </head>
<body onload="window.print();window.history.back()">
    <div class="row">
        @foreach(Cart::getContent() as $barcode)
        @for($i = 0; $i<$barcode->quantity; $i++)
            <div class="col-3" style="text-align: center; font-size: 13px; font-family: monospace; 
                padding-top: 20px; padding-bottom: 20px; padding-left: 20px; padding-right: 20px; 
                height: 133.5px; border: 1px solid lightgrey;">
                <h5>{{ $business_name }}</h5>
                <div style="padding-top: 5px; padding-bottom: 5px;">
                    {!! DNS1D::getBarcodeHTML($barcode->attributes->code, 'C128') !!}
					 					     </div>
                {{ $barcode->attributes->code }} -
                <b>{{ $barcode->name }}</b> <br>
                <h6>Price : {{ $barcode->price }} Tk.</h6>
            </div>
        @endfor
        @endforeach
    </div>
</body>
</html>
