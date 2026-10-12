@extends('Master.main')
@section('title')
Batch Wise Stock
@endsection
@section('content')
<div class="data-table-area mg-tb-15">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="sparkline13-list">
                    <div class="sparkline13-hd">
                        <div class="main-sparkline13-hd" style="text-align: left;">
                            <!-- <div style="float:right;">
                                *<small class="bkorng">Quantity Less Than Minimum Stock</small> 
                            </div> -->
                            <h4>Update Batch Wise Stock Adjustment</h4> <br><br>                    

                            <form action="{{ route('stock.update') }}" method="POST">
                                @csrf
                            
                               
                                <div>
                                    <div class="form-group-inner">
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <label >
                                                    Code <span class="table-project-n">*</span>
                                                </label>
                                            </div>
                                            <div class="col-lg-7">
                                                <input type="text" name="code" class="form-control" value="{{$stock->code}}" readonly />
                                                <input type="hidden" name="id" class="form-control" value="{{$stock->id}}"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group-inner">
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <label>
                                                    Product <span class="table-project-n"></span>
                                                </label>
                                            </div>
                                            <div class="col-lg-7">
                                                <input type="text" name="name" class="form-control" value="{{$stock->name}}"  readonly/>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group-inner">
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <label>
                                                    Batch No<span class="table-project-n"></span>
                                                </label>
                                            </div>
                                            <div class="col-lg-7">
                                                <input type="text" name="batch_no" class="form-control" value="{{$stock->batch_no}}" /> 
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group-inner">
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <label>
                                                    Expiry Date<span class="table-project-n"></span>
                                                </label>
                                            </div>
                                            <div class="col-lg-7">
                                                <input type="date" name="expiry_date" class="form-control" value="{{$stock->expiry_date}}" /> 
                                            </div>
                                        </div>
                                    </div>
                                   
                                    <div class="form-group-inner">
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <label>
                                                    Stock Quantity<span class="table-project-n"></span>
                                                </label>
                                            </div>
                                            <div class="col-lg-7">
                                            <input type="text" name="quantity" class="form-control" value="{{$stock->quantity}}" required/>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group-inner">
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <label>
                                                    Cost Price<span class="table-project-n"></span>
                                                </label>
                                            </div>
                                            <div class="col-lg-7">
                                                <input type="text" name="cost" class="form-control" value="{{$stock->cost}}" required/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group-inner">
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <label>
                                                    Sale Price<span class="table-project-n"></span>
                                                </label>
                                            </div>
                                            <div class="col-lg-7">
                                                <input type="text" name="price" class="form-control" value="{{$stock->price}}" required/>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="form-group-inner">
                                   <div class="row">
                                     <div class="col-lg-3"></div>      
                                     <div class="col-lg-7">  
                                        <button class="btn btn-danger btn-sm" type="reset" style="margin-left: 470px;">Clear</button>
                                        <button class="btn btn-success btn-sm" type="submit">Submit</button>
                                    </div>
                                  </div>
                            </div>
                            </form>

                           </div>
                       </div>
		            </div>
		            </div>
		        </div>
		    </div>
		</div>                    
                     

  @endsection                  