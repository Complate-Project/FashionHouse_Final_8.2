@extends('Master.main')
@section('title')
    Sale
@endsection
@section('content')
    <div class="data-table-area mg-tb-15">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="sparkline13-list">
                        <div class="sparkline13-hd">
                            <div class="main-sparkline13-hd">
                                <h1 class="col-lg-4" style="padding:0px;">
                                    Product Sale &nbsp;
                                    <?php
                                    $s = $sl + 1;
                                    $p = date('Y') . $s;
                                    $bata = Auth::user()->id . $p;
                                    ?>
                                    {{--  <small> ( Invoice No. : <span style="color: blue;">INV{{ $bata }} </span>)</small>  --}}
                                    <!--<small> ( Invoice No. : <span style="color: blue;">{{ $tata }} </span>)</small>-->
                                </h1>
                                @can('admin')
                                    {{-- <button type="button" class="btn btn-primary col-lg-1." data-toggle="modal"
                                        data-target="#PrimaryModalalert">Add Customer
                                    </button> --}}
                                @endcan
                                <div class="col-lg-4">
                                    @if (session('message'))
                                        <div class="text-center alert alert-dismissible alert-success"
                                            style="padding-top: 0px; padding-bottom: 0px;
                                        margin-top: 0px; margin-bottom: 0px;">
                                            <button type="button" class="close" data-dismiss="alert"
                                                aria-label="Close"><span aria-hidden="true">&times;</span>
                                            </button>
                                            <strong>{{ session('message') }}</strong>
                                        </div>
                                    @elseif(session('status'))
                                        <div class="text-center alert alert-dismissible alert-info"
                                            style="padding-top: 0px; padding-bottom: 0px; 
                                        margin-top: 0px; margin-bottom: 0px;">
                                            <button type="button" class="close" data-dismiss="alert"
                                                aria-label="Close"><span aria-hidden="true">&times;</span>
                                            </button>
                                            <strong>{{ session('status') }}</strong>
                                        </div>
                                    @elseif(session('warning'))
                                        <div class="text-center alert alert-dismissible alert-warning"
                                            style="padding-top: 0px; padding-bottom: 0px; 
                                        margin-top: 0px; margin-bottom: 0px;">
                                            <button type="button" class="close" data-dismiss="alert"
                                                aria-label="Close"><span aria-hidden="true">&times;</span>
                                            </button>
                                            <strong>{{ session('warning') }}</strong>
                                        </div>
                                    @elseif(session('danger'))
                                        <div class="text-center alert alert-dismissible alert-danger"
                                            style="padding-top: 0px; padding-bottom: 0px; 
                                        margin-top: 0px; margin-bottom: 0px;">
                                            <button type="button" class="close" data-dismiss="alert"
                                                aria-label="Close"><span aria-hidden="true">&times;</span>
                                            </button>
                                            <strong>{{ session('danger') }}</strong>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-lg-2." style="float:right;">
                                    <label style="font-size: 21px;">Bill (Tk) : </label>
                                    <input type="text" class="bill" value="" readonly
                                        style="font-size: 25px; color: red; font-weight: bold; 
                                    width: 100px; border: hidden;" />
                                </div>
                            </div>
                        </div>
                        <div class="clearfix">

                        </div>
                        <hr>
                        <div id="PrimaryModalalert" class="modal modal-adminpro-general default-popup-PrimaryModal fade"
                            role="dialog">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('customer.store') }}" method="POST">
                                        @csrf
                                        <div class="modal-close-area modal-close-df">
                                            <a class="close" data-dismiss="modal" href="#">
                                                <i class="fa fa-close"></i></a>
                                        </div>
                                        <div class="modal-header header-color-modal bg-color-1">
                                            <h4 class="modal-title">Add Customer Info</h4>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group-inner">
                                                <div class="row">
                                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                                        <label class="login2 pull-right pull-right-pro">
                                                            Name <span class="table-project-n">*</span>
                                                        </label>
                                                    </div>
                                                    <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
                                                        <input type="text" name="name" class="form-control"
                                                            required />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group-inner">
                                                <div class="row">
                                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                                        <label class="login2 pull-right pull-right-pro">
                                                            Mobile <span class="table-project-n"></span>
                                                        </label>
                                                    </div>
                                                    <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
                                                        <input type="text" name="mobile" class="form-control" />
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group-inner">
                                                <div class="row">
                                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                                        <label class="login2 pull-right pull-right-pro">
                                                            Address <span class="table-project-n"></span>
                                                        </label>
                                                    </div>
                                                    <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
                                                        <textarea type="text" name="address" class="form-control"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group-inner">
                                                <div class="row">
                                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                                        <label class="login2 pull-right pull-right-pro">
                                                            Balance <span class="table-project-n"></span>
                                                        </label>
                                                    </div>
                                                    <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
                                                        <input type="number" name="balance" class="form-control" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-warning btn-sm"
                                                type="button"data-dismiss="modal">Close</button>
                                            <button class="btn btn-danger btn-sm" type="reset">Clear</button>
                                            <button class="btn btn-success btn-sm" type="submit">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            {{-- <div class="col-lg-8">
                                <input name="name" id="name" class="form-control search"
                                    placeholder="searching..." autocomplete="off" autofocus />
                                <div id="demo"></div>
                            </div> --}}

                            <div class="col-lg-2">

                            </div>
                            {{-- <div class="col-lg-2." style="float:right;">
                                <label style="font-size: 18px;">Bill (Tk) : </label>
                                <input type="text" class="bill" value="" readonly
                                    style="font-size: 18px; color: red; font-weight: bold; 
                                width: 100px; border: hidden; padding-bottom:10px; " />
                            </div> --}}

                        </div>

                        <div class="row">
                            <form action="{{ route('NewSale.submit') }}" method="POST">
                                @csrf
                                <div class="col-lg-2">
                                    <label>Customer :</label>
                                    {{-- <input type="hidden" name="customer" value="0"> --}}
                                    <input type="hidden" name="sale_no" class="form-control"
                                        value="INV{{ $saleNo }}" />
                                    <input type="text" name="customer" class="form-control"
                                        autocomplete="off" value="" />
                                    {{-- <select class="selectpicker form-control SUP customer" name="customer"
                                        data-live-search="true" data-style="btn- primary" required>
                                        <option value="0">Cash</option>
                                        @foreach ($customers as $customer)
                                            <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                        @endforeach
                                    </select> --}}
                                </div>
                                <div class="col-lg-2">
                                    <label>Mobile No. :</label>
                                    <input type="text" name="phone" class="form-control" />
                                </div>
                                <div class="col-lg-2">
                                    <label>Address :</label>
                                    <input type="text" name="address" class="form-control" />

                                </div>

                                <div class="col-lg-2">
                                    <div class="form-group">
                                        <label>Date :</label>
                                        <input class="form-control date" type="date" name="date"
                                            value="<?php echo date('Y-m-d'); ?>">
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <div class="form-group">
                                        <label>Sales Man : </label>
                                        <select class="form-control delivery" name="delivery" required>
                                            {{-- <option>Select Delivery Company</option> --}}
                                            @foreach ($delivery as $delivery)
                                                <option value="{{ $delivery->id }}">{{ $delivery->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>


                                <div class="col-lg-2">
                                    <div class="form-group">
                                        <label>Payment Type : </label>
                                        <select class="form-control p_type" name="p_type">
                                            <option value="Cash">Cash</option>
                                            <option value="Bkash">Bkash</option>
                                            <option value="Nagad">Nagad</option>
                                            <option value="Rocket">Rocket</option>
                                            <option value="DBBL">DBBL</option>
                                            <option value="City">City Card</option>
                                            <option value="Card">Others Card</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-8" style="overflow: scroll; min-height: 320px;">

                                    <input name="name" id="test" class="form-control search"
                                        placeholder="searching..." autocomplete="off" autofocus />

                                    <table class="table table-bordered tbl order-list">
                                        <thead>
                                            <tr>
                                                {{-- <th style="text-align: center;">SL.</th> --}}
                                                <th style="text-align: center; width: 100px;">Name</th>
                                                <th style="text-align: center; width: 100px;">Code</th>
                                                {{-- <th style="text-align: center; width: 100px">Expiry</th> --}}
                                                <th style="text-align: center; width: 100px;">cost</th>
                                                <th style="text-align: center; width: 100px;">Quantity</th>
                                                <th style="text-align: center; width: 100px;">Price</th>
                                                <th style="text-align: center; width: 100px;">Total</th>
                                                <!-- <th style="text-align: center; width: 100px">Total Cost</th> -->
                                                <th style="text-align: center; width: 100px;">Action</th>
                                            </tr>

                                        </thead>
                                        <tbody>
                                            <?php $i = 1;
                                            $totalCost = 0;
                                            $totalCost2 = 0;
                                            $totalQty = 0;
                                            ?>
                                            @if (session('key'))
                                                {{-- {{ Session::get('key') }} --}}

                                                @foreach (Session::get('key') as $item => $details)
                                                    <tr style="text-align: center;">
                                                        {{-- <td>{{ $item + 1 }}</td> --}}
                                                        <td>{{ $details['name'] }}</td>
                                                        <td>{{ $details['code'] }}</td>
                                                        <td>{{ $cost = $details['cost'] }}</td>
                                                        <td>
                                                            <input class="iTEmQty text-center form-control" type="number"
                                                                title="{{ $item }}"
                                                                value="{{ $qty = $details['quantity'] }}" min="1">
                                                        </td>
                                                        <td><input class="text-center form-control" id="iTEmprice"
                                                                type="number" title="{{ $item }}"
                                                                value="{{ $details['price'] }}"></td>

                                                        <td>{{ $total = $details['quantity'] * $details['price'] }}</td>
                                                        {{-- <td> <input type="text" style="text-align:center;" readonly
                                                                value="{{ $total = $details['quantity'] * $details['price'] }}"
                                                                name="total" class="col-lg-6 totalQty form-control">
                                                        </td> --}}
                                                        <?php
                                                        $totalCost += $total;
                                                        $totalCost2 += $cost;
                                                        $totalQty += $qty;
                                                        ?>
                                                        <td>

                                                            <a type="button"
                                                                class="btn btn-danger btn-sm remove-from-cart"
                                                                data-id="{{ $item }}"><i
                                                                    class="fa fa-trash-o"></i></a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @endif

                                        </tbody>
                                    </table>
                                </div>




                                <div class="col-lg-4">
                                    <div class="row">
                                        <div class="col-lg-6 text-right">
                                            <label>Total Quantity : &nbsp;</label>
                                        </div>
                                        <div class="col-lg-6 text-right">

                                            <input type="text" style="text-align:center;" readonly
                                                value="{{ $totalQty }}" name="totalQty"
                                                class="col-lg-6 totalQty form-control">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6 text-right">
                                            <label>Sub Total : &nbsp;</label>
                                        </div>
                                        <div class="col-lg-6 text-right">
                                            <input type="text" style="text-align:center;" value="{{ $totalCost }}"
                                                readonly class="subTotal SubTotal form-control" name="subTotal">
                                            <input type="hidden" style="text-align:center;" value="{{ $totalCost2 }}"
                                                readonly class="totalCost SubTotal form-control" name="totalCost">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-6 text-right">
                                            <label>Discount : &nbsp;</label>
                                        </div>
                                        <div class="col-lg-4 text-right" style="padding-right:0px;">
                                            <input type="text" style="text-align:center;" value="0"
                                                class="disc form-control discount" name="discount">
                                        </div>
                                        <div class="col-lg-2" style="padding-left:0px;">
                                            <select class="form-control discType d_type" name="d_type"
                                                style="padding:0px;">
                                                <option id="p" value="%">%</option>
                                                <option id="t" value="TK">TK</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6 text-right">
                                            <label>Delivery Charge : &nbsp;</label>
                                        </div>
                                        <div class="col-lg-6 text-right">
                                            <input type="text" style="text-align:center;" name="dCharge"
                                                class="form-control dCharge" value="0">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6 text-right">
                                            <label>Total Payable : &nbsp;</label>
                                        </div>
                                        <div class="col-lg-6 text-right">
                                            <input type="text" style="text-align:center;" name="payable"
                                                class="payable form-control totalamount" readonly>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6 text-right">
                                            <label>Paid Amount : &nbsp;</label>
                                        </div>
                                        <div class="col-lg-6 text-right">
                                            <input type="text" style="text-align:center;" name="paid"
                                                class="paid form-control pAmount" required>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6 text-right">
                                            <label>Return Amount : &nbsp;</label>
                                        </div>
                                        <div class="col-lg-6 text-right">
                                            <input type="text" style="text-align:center;" name="return"
                                                class="return form-control ramount" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-6 text-right">
                                            <label>Due Amount : &nbsp;</label>
                                        </div>
                                        <div class="col-lg-6 text-right">
                                            <input type="text" style="text-align:center;" name="due"
                                                class="due form-control damount" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <button type="submit" class="col-lg-12 btn btn-success">
                                            Confirm
                                        </button>
                                        <a class="col-lg-6 btn btn-warning btn-sm"
                                            onclick="return confirm('Are you sure You want to clear this Cart ??');"
                                            href="{{ route('NewSale.clean') }}" type="GET">Clear
                                        </a>

                                        <a href="{{ route('sale.report.saleInvoice', ['id' => $saleInvoice]) }}"
                                            target="_blank" class="col-lg-6 btn btn-primary btn-sm" type="GET">
                                            <i class="fa fa-print"></i> Print
                                        </a>

                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#SaleConfirm').on('submit', function(e) {
                e.preventDefault();
                $.ajax({
                    type: "POST",
                    url: '',
                    data: {
                        '_token': $('input[name=_token]').val(),
                        'sale_no': $(".sale_no").val(),
                        'delivery': $(".delivery").val(),
                        'customer': $(".customer").val(),
                        'date': $(".date").val(),
                        'totalQty': $(".totalQty").val(),
                        'subTotal': $(".subTotal").val(),
                        'discount': $(".discount").val(),
                        'd_type': $(".d_type").val(),
                        'dCharge': $(".dCharge").val(),
                        'payable': $(".payable").val(),
                        'paid': $(".paid").val(),
                        'return': $(".return").val(),
                        'due': $(".due").val(),
                        'p_type': $(".p_type").val(),
                    },
                    success: function() {
                        location.reload();
                    },
                    error: function(error) {
                        console.log(error);
                        alert('Data Not Saved');
                    }
                });
            });
        });
        $(".SUP").change(function() {
            var id = $(this).val();
            $.ajax({
                url: '{{ route('customer.details') }}',
                type: 'get',
                data: {
                    id: id
                },
                success: function(data) {
                    $('.mobile').val(data);
                }
            });
        });
    </script>
    <script>
        // $('#iTEmprice').change(function() {

        //     var price = $(this).val();
        //     console.log(price);
        //     var id = $(this).attr('title');
        //     $.ajax({
        //         type: 'POST',
        //         url: '{{ route('NewSale.price') }}',
        //         data: {
        //             "_token": "{{ csrf_token() }}",
        //             'id': id,
        //             'price': price,
        //         },
        //         success: function(data) {
        //             //  location.reload();
        //         }
        //     });
        // });

        $('.iTEmCoDe').change(function() {
            var id = $(this).val();
            //alert(id);
            $.ajax({
                type: 'POST',
                url: '{{ route('NewSale.item') }}',
                data: {
                    "_token": "{{ csrf_token() }}",
                    'id': id
                },
                success: function(data) {
                    console.log(data);
                    location.reload();
                }
            });
        });

        $('.iTEmQty').on('keyup change', function() {

            var qty = $(this).val();
            //console.log(qty);
            var id = $(this).attr('title');

            $.ajax({
                type: 'POST',
                url: '{{ route('NewSale.qty') }}',
                data: {
                    "_token": "{{ csrf_token() }}",
                    'id': id,
                    'qty': qty,
                },
                success: function(data) {

                    setTimeout(function() {
                        window.location.reload();
                    }, 1000);

                }
            });
        });

        $('#iTEmprice').on('keyup change', function() {

            var price = $(this).val();
            var id = $(this).attr('title');

            $.ajax({
                type: 'POST',
                url: '{{ route('NewSale.price') }}',
                data: {
                    "_token": "{{ csrf_token() }}",
                    'id': id,
                    'price': price,
                },
                success: function(data) {
                    setTimeout(function() {
                        window.location.reload();
                    }, 1000);
                }
            });
        });

        $('.iTEmBatch').on('keyup', function() {
            var batch_no = $(this).val();
            var id = $(this).attr('title');
            $.ajax({
                type: 'POST',
                url: '{{ route('NewSale.batch') }}',
                data: {
                    "_token": "{{ csrf_token() }}",
                    'id': id,
                    'batch_no': batch_no,
                },
                success: function(data) {
                    location.reload();
                }
            });
        });

        $(document).ready(function() {
            $('.clean').on('click', function() {
                $.ajax({
                    url: '{{ route('NewSale.clean') }}',
                    type: 'GET',
                    data: {},
                    success: function(response) {
                        console.log(response);
                        $('input').val('');
                        $('.tbl tbody').val('');
                        location.reload();
                    }
                });
            });
        });
    </script>
    <script>
        function doStuff() {
            var d = $('.disc').val();
            var s = $('.SubTotal').val();
            var dc = $('.dCharge').val();
            if ($(".discType").children(":selected").attr("id") == 't') {
                var totalP = s - d;
            } else {
                var totald = (s * d) / 100;
                var totalP = s - totald;
            }
            var totalA = +totalP + +dc;
            $(".totalamount").val(Math.round(totalA));
            $('.bill').val(Math.round(totalA));
        }
        $(".dCharge").on('keyup', doStuff);
        $(".disc").on('keyup', doStuff);
        $(".discType").on('change', doStuff);
        $('.SubTotal').on('keyup', doStuff());
        $('.dCharge').on('keyup', doStuff());

        function doIt() {
            var ro = 0;
            var pa = $('.pAmount').val();
            var tp = $('.totalamount').val();
            var cal = (pa - tp);
            if (cal > 0) {
                $('.damount').val(Math.round(ro));
                $('.ramount').val(Math.round(cal));
            } else {
                var bal = (tp - pa);
                $('.ramount').val(Math.round(ro));
                $('.damount').val(Math.round(bal));
            }
        }
        $(".pAmount").on('keyup', doIt);
        $(".totalamount").on('change', doIt);
        $(".disc").on('keyup', doIt);
        $(".discType").on('change', doIt);
        $('.SubTotal').on('keyup', doIt);
        $('.dCharge').on('keyup', doIt);
    </script>

    <script type="text/javascript">
        $(function() {


            $(document).ready(function() {
                $('.search').on('keyup', function() {

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    var query = $(this).val();

                    $.ajax({
                        url: '{{ route('NewSale.search') }}',
                        type: 'POST',
                        data: {
                            'name': query
                        },
                        success: function(data) {
                            console.log(data);
                            $('.order-list').html(data);
                            // $('.order-list').html(data);

                            $("#list > li.list-group-item").click(function() {
                                let name = $(this).text();

                                $('#test').val(name);
                                $('.order-list').html("");
                                $('#test').focus();
                                 test();



                            });



                        }
                    })


                });






            });
        });
    </script>
    {{-- <script type="text/javascript">
        $('#name').change(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var name = $('#name').val();
            //alert(name);
            console.log(name);
            $.ajax({
                type: "POST",
                url: "{{ route('NewSale.data') }}",
                data: {
                    name: name,
                },
                success: function(response) {
                    console.log(response);
                    // $('#name').val('');
                    location.reload();
                    // var medicine = $(".medicine").html('');
                },
                error: function(response) {}
            });
        });
    </script> --}}
    <script type="text/javascript">
        $('#test').keydown(function(e) {
            // e.preventDefault();
            if (e.keyCode == 13) {
                e.preventDefault();
                // alert('you pressed enter ^_^');
                test();
            }
        })
    </script>
    <script type="text/javascript">
        function test() {
            var name = $('#test').val();
            // var name = $('#name').val();

            $.ajax({
                type: "POST",
                url: "{{ route('NewSale.data') }}",
                data: {
                    name: name,
                },
                success: function(response) {
                    console.log(response);
                    // $('#name').val('');
                    location.reload();
                    // var medicine = $(".medicine").html('');
                },
                error: function(response) {}
            });

        }
    </script>

    <script type="text/javascript">
        $(".remove-from-cart").click(function() {
            // e.preventDefault();
            var ele = $(this);
            if (confirm("Are you sure")) {
                $.ajax({
                    url: '{{ url('/NewSale/remove-form-cart') }}',
                    method: "DELETE",
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: ele.attr("data-id")
                    },
                    success: function(response) {
                        console.log(response);
                        window.location.reload();
                    }
                });
            }
        });
    </script>
@endsection
