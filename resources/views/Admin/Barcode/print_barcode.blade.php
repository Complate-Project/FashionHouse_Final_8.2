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
        @foreach ($secondaryCartItems as $barcode)
            @for ($i = 0; $i < $barcode->quantity; $i++)
                {{-- <div class="col-3"
                    style="text-align: center; font-size: 13px; font-family: monospace; 
                padding-top: 30px; padding-bottom: 0px; padding-left: 10px; padding-right: 10px; 
                height: 140px; border: 1px solid lightgrey;">

                  
                    {!! DNS1D::getBarcodeHTML($barcode->attributes->code, 'C128') !!}
   
                    <div
                        style="width:200%; padding-top: 0px; padding-bottom: 0px; padding-left: 100px; padding-right: 10px;">
                        {!! DNS1D::getBarcodeHTML($barcode->attributes->code, 'C128') !!}
                    </div>
                    {{ $barcode->attributes->code }}-{{ Str::limit($barcode->name, 15, '') }}<br>
                    <!-- {!! Str::limit($barcode->name, 15, ' ...') !!}  -->
                    <b>
                        <h3>Price:{{ $barcode->price }}</h3><br>
                    </b>
                </div> --}}
                <div class="col-3"
                    style="text-align: center; font-size: 13px; font-family: monospace; 
            padding-top: 20px; padding-bottom: 20px; padding-left: 20px; padding-right: 20px; 
            height: 133.5px; border: 1px solid lightgrey;">
                    <b>{{ $business_name }}</b>
                    <div
                        style="width:200%; padding-top: 0px; padding-bottom: 0px; padding-left: 40px; padding-right: 30px;">
                        {!! DNS1D::getBarcodeHTML($barcode['attributes']['code'], 'C128') !!}
                    </div>
                    {{-- {{ $barcode->attributes->code }} - --}}
                    <b>{{ $barcode['name'] }}</b> <br>
                    Price : <b>{{ $barcode['price'] }}</b> Tk.
                </div>
            @endfor
        @endforeach
    </div>
</body>

</html>
