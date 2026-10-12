@extends('Master.main')
@section('title')
    Current Stock
@endsection
@section('content')
    <style type="text/css">
        .orng {
            color: orange;
        }

        .bkorng {
            background-color: orange;
        }
    </style>

    <div class="data-table-area mg-tb-15">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="sparkline13-list">
                        <div class="sparkline13-hd">
                            <div class="main-sparkline13-hd">
                                <div style="float:right;">
                                    {{--  *<small class="bkorng">Quantity Less Than Minimum Stock</small> --}}
                                    <a class="btn btn-primary col-lg-12 Primary" style="float:right; margin-right: 15px;"
                                        href="" role="button">Stock </a>
                                </div>
                                <h1>Editable Stock</h1>

                            </div>
                        </div>
                        <div class="clearfix"></div>

                        <div class="sparkline13-graph">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-3"></div>
                                    <div class="col-md-6">
                                        <form action="{{ route('expense.type.update.stock', ['id' => $product->id]) }}"
                                            method="POST">
                                            @csrf
                                            <div class="form-group">
                                                <label for="name">Product Name</label>
                                                <input type="text" class="form-control" value="{{ $product->name }}"
                                                    id="name" name="name" aria-describedby="nameHelp"
                                                    placeholder="Enter Product Name">
                                            </div>
                                            <div class="form-group">
                                                <label for="name">Stock Quantity</label>
                                                <input type="text" class="form-control" value="{{ $product->quantity }}"
                                                    id="quantity" name="quantity" aria-describedby="quantityHelp"
                                                    placeholder="Enter Stock Quantity">
                                            </div>
                                            <div class="form-group">
                                                <label for="cost">Purchage Price</label>
                                                <input type="text" class="form-control" value="{{ $product->cost }}"
                                                    id="cost" name="cost" aria-describedby="costHelp"
                                                    placeholder="Purchage Price">
                                            </div>
                                            <div class="form-group">
                                                <label for="price">Sale Price</label>
                                                <input type="text" class="form-control" value="{{ $product->price }}"
                                                    id="price" name="price" aria-describedby="priceHelp"
                                                    placeholder="Sale Price">
                                            </div>
                                            <button type="submit" class="btn btn-primary">Update</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
