@extends('Master.main')
@section('title')
    Purchase
@endsection
@section('content')
    <style type="text/css">
        .select2-container .select2-selection--single {
            box-sizing: border-box;
            cursor: pointer;
            display: block;
            height: 28px;
            user-select: none;
            -webkit-user-select: none;
        }
    </style>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.10.0/css/bootstrap-select.min.css"
        rel="stylesheet" />
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" rel="stylesheet" />

    <div class="data-table-area mg-tb-15">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="sparkline13-list">
                        <form id="PurchaseConfirm" action="{{ route('purchase.submit') }}" method="Post"> @csrf
                            <div class="sparkline13-hd">
                                <div class="main-sparkline13-hd">
                                    <h1 class="col-lg-5" style="padding:0px;">
                                        Purchase &nbsp;
                                        <?php
                                        
                                        ?>
                                    </h1>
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

                                </div>
                            </div>
                            <div class="clearfix"></div>



                            <hr>


                            <div class="row">
                                <div class="col-lg-4 form-inline form-group text-right">
                                    <label>Purchase No :</label>
                                    <input type="text" class="totalQty form-control" name="purchase_no"
                                        value="{{ $purchase_no }}" style="text-align:center;" readonly>
                                </div>
                                <div class="col-lg-4 form-inline form-group text-right">
                                    <label>Date :</label>
                                    <input type="date" class="subTotal SubTotal form-control" value="{{ date('Y-m-d') }}"
                                        name="date" style="text-align:center;">
                                </div>
                                <div class="col-lg-4 form-inline form-group text-right">
                                    <label>Previous due :</label>
                                    <input type="text" name="due" class="payable form-control totalamount fclear"
                                        style="text-align:center;" autocomplete="off">
                                </div>

                                <div class="col-lg-4 form-inline form-group text-right" style="">
                                    <label style="padding-left:25.5px;">Supplier Name :</label>
                                    <select class="selUser SUP supplier" search="true" id="supplier" name="supplier"
                                        style="padding: 6px 3px; width: 202px;" required>
                                        <option style="padding-right:30px;" value="">Select Supplier</option>
                                        @foreach ($suppliers as $value)
                                            <option value="{{ $value->name }}">
                                                {{ $value->name }}
                                            </option>
                                        @endforeach

                                    </select>

                                </div>
                                <div class="col-lg-4 form-inline form-group text-right">
                                    <label>Mobile No:</label>
                                    <input type="text" name="mobile" class="disc form-control discount" min="0"
                                        style="text-align:center;" autocomplete="off" readonly>

                                </div>
                                <div class="col-lg-4 form-inline form-group text-right">
                                    <label>Address :</label>
                                    <input type="text" name="address" class="paid form-control pAmount" min="0"
                                        style="text-align:center;" autocomplete="off" readonly>
                                </div>

                            </div>
                            <hr>

                            <div class="row">



                                <div class="col-lg-4 form-inline form-group text-right">
                                    <label>Group :</label>
                                    <input type="text" name="group" class="desclass form-control fclear rfclear"
                                        style="text-align:center;" autocomplete="off">

                                </div>
                                <div class="col-lg-4 form-inline form-group text-right">
                                    <label>Brand :</label>
                                    <input type="text" id="salesprice" class="desclass form-control fclear rfclear"
                                        name="brand" value="" style="text-align:center;" autocomplete="off">
                                </div>


                                <div class="col-lg-4 form-inline form-group text-right">
                                    <label>Category :</label>
                                    <input id="category" type="text" name="category"
                                        class="desclass form-control damount fclear rfclear" style="text-align:center;"
                                        autocomplete="off">

                                </div>
                                <div class="col-lg-4 form-inline form-group text-right">
                                    <label>Description :</label>
                                    <input id="description" type="text" name="description"
                                        class="due form-control damount fclear rfclear" style="text-align:center;"
                                        autocomplete="off">

                                </div>

                                {{--  <div  class="col-lg-4 form-inline form-group text-right">
                                <label style="padding-left:64px;" >Unit Type :</label>
                                <select style="width:198px;" class="form-control p_type fclearsel" name="p_type">
                                    <option value="Cash" selected>PCs</option>
                                  
                                </select>
                                
                            </div> --}}


                                <div class="col-lg-4 form-inline form-group text-right">
                                    <label style="">Bar code :</label>
                                    <input type="text" name="barcode" value="" class="due form-control damount"
                                        style="text-align:center;">
                                </div>



                                <div class="col-lg-4 form-inline form-group text-right">
                                    <label>Quantity :</label>
                                    <input type="number" id="quantity" class="totalQty form-control fclear rfclear"
                                        name="qty" value="" style="text-align:center;" autocomplete="off">
                                </div>
                                <div class="col-lg-4 form-inline form-group text-right">
                                    <label>Cost :</label>
                                    <input type="number" id="cost" class="totalQty form-control fclear rfclear"
                                        name="cost" value="" style="text-align:center;" autocomplete="off">
                                </div>
                                <div class="col-lg-4 form-inline form-group text-right">
                                    <label>Cost Code :</label>
                                    <input type="text" class="totalQty form-control fclear rfclear" name="costcode"
                                        value="" style="text-align:center;" autocomplete="off">
                                </div>

                                <div class="col-lg-4 form-inline form-group text-right">
                                    <label>Sales Price :</label>
                                    <input type="number" id="salesprice" class="totalQty form-control fclear rfclear"
                                        name="salesprice" value="" style="text-align:center;" autocomplete="off">
                                </div>





                                <div class="col-lg-12">
                                    <div class="form-group">

                                        <input style="margin-left:400px;" type="button"
                                            class="btn btn-primary text-center" id="addrow" value="Add New" />
                                        <input style="margin-left:10px;" type="button"
                                            class="btn btn-default text-center" id="freset" value="clear" />

                                    </div>
                                </div>



                            </div>
                            <div class="row">



                                <div class="col-lg-12 form-group" style="overflow: scroll; height: 320px;">
                                    <table id="purchasetbl" class="table table-bordered tbl order-list">
                                        <thead>
                                            <tr>
                                                <th style="text-align: center; ">Serial</th>
                                                <th style="text-align: center;">Cost Code</th>
                                                <th style="text-align: center; width: 300px;">Description</th>
                                                <th style="text-align: center;">Qty</th>
                                                <th style="text-align: center;">Cost</th>
                                                <th style="text-align: center;">Total Cost</th>
                                                <th style="text-align: center;">Bar Code</th>
                                                <th style="text-align: center;">Sales Price</th>
                                                <th style="text-align: center;">Action</th>


                                            </tr>
                                        </thead>
                                        <tbody style="text-align: center;"lass="tbody">



                                        </tbody>
                                    </table>

                                </div>



                                <div class="col-lg-4 form-inline form-group text-right">
                                    <label>Total Qty :</label>
                                    <input type="text" class="totalQty form-control" name="totalQty" readonly
                                        value="" style="text-align:center;">
                                </div>
                                <div class="col-lg-4 form-inline form-group text-right">
                                    <label>Sub Total :</label>
                                    <input type="text" class="subTotal SubTotal form-control" readonly value=""
                                        name="subTotal" style="text-align:center;">
                                </div>
                                <div class="col-lg-4 form-inline form-group text-right">
                                    <label>Discount :</label>
                                    <input type="number" name="discount" class="disc form-control discount"
                                        min="0" style="text-align:center;">
                                    <select class="form-control discType d_type discount" name="d_type">
                                        <option id="p" value="%">%</option>
                                        <option id="t" value="TK">TK</option>
                                    </select>
                                </div>
                                <div class="col-lg-4 form-inline form-group text-right">
                                    <label>Payable :</label>
                                    <input type="text" name="payable" class="payable form-control totalamount"
                                        style="text-align:center;" readonly>
                                </div>
                                <div class="col-lg-4 form-inline form-group text-right">
                                    <label>Paid :</label>
                                    <input type="number" name="paid" class="paid form-control pAmount"
                                        min="0" style="text-align:center;">
                                </div>
                                <div class="col-lg-4 form-inline form-group text-right">
                                    <label>Due :</label>
                                    <input type="text" name="due" class="due form-control damount"
                                        style="text-align:center;" readonly>
                                </div>
                                <div class="col-lg-4 form-inline form-group text-right">
                                    <label>Return :</label>
                                    <input type="text" name="return" class="return form-control ramount"
                                        style="text-align:center;" readonly>
                                </div>
                                <div class="col-lg-4 form-inline form-group text-right">
                                    <label>Payment By :</label>
                                    <select class="form-control p_type" name="p_type">
                                        <option value="Cash">Cash</option>
                                        <option value="Bkash">Bkash</option>
                                        <option value="Rocket">Rocket</option>
                                        <option value="Card">Card</option>
                                    </select>
                                </div>
                                <div class="col-lg-4 form-inline form-group text-center">
                                    <a href="{{ route('purchase.clean') }}" type="GET"
                                        onclick="return confirm('Are you sure You want to clear this Cart ??');"
                                        class="btn btn-warning btn-lg" style="width: 100px">Clear
                                    </a>
                                    <button type="submit" id="datasubmit" class="btn btn-success btn-lg"
                                        style="width: 140px">
                                        Confirm
                                    </button>
                                    <a href="{{ route('barcode.latest') }}" type="GET"
                                        class="btn btn-success btn-lg" style="width: 140px"> Bracode Print
                                    </a>

                                </div>
                                {{-- <div class="col-lg-4 d-flex justify-content-around align-items-center">
                                    <a href="{{ route('purchase.clean') }}" onclick="return confirm('Are you sure You want to clear this Cart ??');"
                                       class="btn btn-warning btn-lg">Clear</a>
                                    <button type="submit" class="btn btn-success btn-lg">Confirm</button>
                                    <button type="submit" class="btn btn-success btn-lg">Confirm</button>
                                </div>
                                 --}}


                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />

    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>

    <script type="text/javascript">
        $(document).ready(function() {
            // Initialize select2
            $(".selUser").select2();
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {

            var ts = new Date().getTime();
            a = 8;
            b = (Math.random()) * (10 ** a);
            otp = Math.floor(b);

            $('input[name="barcode"]').val(otp);




            $(".desclass").change(function() {

                var data = $("input[name=group]").val();
                var data2 = $("input[name=brand]").val();

                var data3 = $("input[name=category]").val();


                $('input[name="description"]').val(data + ' ' + data2 + ' ' + data3);



            });




            $("#freset").click(function() {

                $(".fclear").val('');


                $(".fclearsel2").val('Cash').trigger('change');

            });


            $("#MyTable").on("click", "#DeleteButton", function() {
                $(this).closest("tr").remove();
            });


            $('.supplier').change(function() {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                var supplier = $('#supplier').val();




                $.ajax({
                    type: "GET",
                    url: "{{ route('purchase.supplierinfo') }}",
                    data: {
                        supplier: supplier,
                    },
                    success: function(response) {


                        $('input[name="mobile"]').val(response.data.mobile);
                        $('input[name="address"]').val(response.data.address);


                    },
                    error: function(response) {}
                });
            });










            $("#datasubmit").click(function() {



                var supplier = $('select[name="supplier"]').val();

                if (supplier != '') {

                    $("#purchasetbl").find("tbody tr").each(function() {

                        $("<input />").attr("type", "hidden")
                            .attr("name", "mcostcode[]")
                            .attr("value", $(this).find("td:eq(1)").text())
                            .appendTo("#PurchaseConfirm");

                        $("<input />").attr("type", "hidden")
                            .attr("name", "mdescription[]")
                            .attr("value", $(this).find("td:eq(2)").text())
                            .appendTo("#PurchaseConfirm");


                        $("<input />").attr("type", "hidden")
                            .attr("name", "mqty[]")
                            .attr("value", $(this).find("td:eq(3)").text())
                            .appendTo("#PurchaseConfirm");

                        $("<input />").attr("type", "hidden")
                            .attr("name", "mcost[]")
                            .attr("value", $(this).find("td:eq(4)").text())
                            .appendTo("#PurchaseConfirm");
                        $("<input />").attr("type", "hidden")
                            .attr("name", "mtotalcost[]")
                            .attr("value", $(this).find("td:eq(5)").text())
                            .appendTo("#PurchaseConfirm");

                        $("<input />").attr("type", "hidden")
                            .attr("name", "mbarcode[]")
                            .attr("value", $(this).find("td:eq(6)").text())
                            .appendTo("#PurchaseConfirm");
                        $("<input />").attr("type", "hidden")
                            .attr("name", "msalesprice[]")
                            .attr("value", $(this).find("td:eq(7)").text())
                            .appendTo("#PurchaseConfirm");




                    });

                }



            });





            $("#addrow").click(function() {


                var sl = $('#purchasetbl tr').length;


                var description = $("input[name=description]").val();


                var qty = $("input[name=qty]").val();


                var cost = $("input[name=cost]").val();


                var costcode = $("input[name=costcode]").val();


                var salesprice = $("input[name=salesprice]").val();

                var barcode = $("input[name=barcode]").val();

                console.log(barcode);



                var totalcost = qty * cost;


                if (description != '' && qty != '' && cost != '' && salesprice != '')

                {
                    $('#purchasetbl').append('<tr><td class="serial">' + sl + '</td><td>' + costcode +
                        '</td><td>' + description + '</td><td>' + qty + '</td><td>' + cost +
                        '</td><td>' + totalcost + '</td><td>' + barcode + '</td><td>' + salesprice +
                        '</td> <td><a class="btn btn-danger btn-xs ibtnDel"> <i class="fa fa-remove"></i></a></td></tr>'
                    );


                    var ts = new Date().getTime();
                    a = 8;
                    b = (Math.random()) * (10 ** a);
                    otp = Math.floor(b);
                    $('input[name="barcode"]').val(otp);

                    var subtotal = $("input[name=subTotal]").val();


                    if (subtotal == '') {

                        subtotal = 0;

                    }



                    subtotal = parseFloat(subtotal) + parseFloat(totalcost);

                    $('input[name="subTotal"]').val(subtotal);




                    var totalQty = $('input[name="totalQty"]').val();

                    if (qty == '') {

                        qty = 0;

                    }

                    if (totalQty == '') {

                        totalQty = 0;

                    }


                    totalQty = parseFloat(qty) + parseFloat(totalQty);

                    $('input[name="totalQty"]').val(totalQty);

                    $('input[name="payable"]').val(subtotal);



                    $("<input />").attr("type", "hidden")
                        .attr("name", "mgroup[]")
                        .attr("value", $("input[name=group]").val())
                        .appendTo("#PurchaseConfirm");




                    $("<input />").attr("type", "hidden")
                        .attr("name", "mbrand[]")
                        .attr("value", $("input[name=brand]").val())
                        .appendTo("#PurchaseConfirm");




                    $("<input />").attr("type", "hidden")
                        .attr("name", "mcategory[]")
                        .attr("value", $("input[name=category]").val())
                        .appendTo("#PurchaseConfirm");


                    $("<input />").attr("type", "hidden")
                        .attr("name", "mcostcode[]")
                        .attr("value", $("input[name=costcode]").val())
                        .appendTo("#PurchaseConfirm");



                    $(".rfclear").val('');
                    $(".fclearsel").val('Cash').trigger('change');




                } else {

                    alert('Please fill up all necessary field!');

                }



            });






            $("#purchasetbl").on("click", ".ibtnDel", function() {


                if (confirm("Are you sure to delete this?") == true) {

                    var qty = $(this).closest("tr").find("td:eq(2)").text();

                    qty = parseFloat(qty);

                    var cost = $(this).closest("tr").find("td:eq(3)").text();

                    cost = parseFloat(cost);

                    var tc = qty * cost;

                    var subtotal = $("input[name=subTotal]").val();

                    var totalQty = $("input[name=totalQty]").val();

                    subtotal = subtotal - tc;

                    totalQty = totalQty - qty;


                    $('input[name="totalQty"]').val(totalQty);


                    $('input[name="subTotal"]').val(subtotal);

                    $('input[name="payable"]').val(subtotal);



                    $(this).closest("tr").remove();


                    $('.serial').each(function(idx, elem) {
                        $(elem).text(idx + 1);



                    });



                } else {



                }


            });




            $(".discount").on('input', function() {


                var subtotal = $("input[name=subTotal]").val();

                var dv = $("input[name=discount]").val();

                var type = $('select[name="d_type"]').val();



                if (type == '%') {

                    payable = subtotal - (subtotal * (dv / 100));


                }


                if (type == 'TK') {


                    payable = subtotal - dv;


                }

                if (payable > 0) {

                    $('input[name="payable"]').val(payable);

                }

                if (payable == 0) {

                    $('input[name="payable"]').val(0);

                }

                if (payable < 0) {

                    $('input[name="payable"]').val(0);

                }


                var payable = $("input[name=payable]").val();


                var paid = $("input[name=paid]").val();

                var mdata = payable - paid;


                if ((mdata) > 0) {


                    mdata = Math.abs(mdata);

                    $('input[name="due"]').val(mdata);
                    $('input[name="return"]').val(0);

                }

                if ((mdata) < 0) {

                    mdata = Math.abs(mdata);

                    $('input[name="due"]').val(0);
                    $('input[name="return"]').val(mdata);

                }

                if ((mdata) == 0) {

                    mdata = Math.abs(mdata);

                    $('input[name="due"]').val(0);
                    $('input[name="return"]').val(0);

                }



            });


            $(".paid").on('input', function() {


                var payable = $("input[name=payable]").val();


                var paid = $("input[name=paid]").val();

                var mdata = payable - paid;


                if ((mdata) > 0) {


                    mdata = Math.abs(mdata);

                    $('input[name="due"]').val(mdata);
                    $('input[name="return"]').val(0);

                }

                if ((mdata) < 0) {

                    mdata = Math.abs(mdata);

                    $('input[name="due"]').val(0);
                    $('input[name="return"]').val(mdata);

                }

                if ((mdata) == 0) {

                    mdata = Math.abs(mdata);

                    $('input[name="due"]').val(0);
                    $('input[name="return"]').val(0);

                }






            });



            $('#manufacturer').change(function() {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                var manufacturer = $('#manufacturer').val();
                $.ajax({
                    type: "POST",
                    url: "{{ route('purchase.getMedicine') }}",
                    data: {
                        manufacturer: manufacturer,
                    },
                    success: function(response) {
                        // var medicine = $(".medicine").html('');
                        var counter = 0;
                        $("#addrow").on("click", function() {
                            counter++;
                            var newRow = $("<tr id='medicine_row_" + counter +
                                "' data-id='" + counter + "'>");
                            newRow.append(response.medicines_html);
                            $("table.order-list").append(newRow);
                        });
                    },
                    error: function(response) {}
                });
            });
        });
    </script>
@endsection
