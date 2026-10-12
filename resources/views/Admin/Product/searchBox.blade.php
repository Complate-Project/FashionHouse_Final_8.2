@extends('Master.main')
@section('title')
    Product
@endsection
@section('content')
<?php
  use App\Admin\Supplier;
?>
<div class="data-table-area mg-tb-15">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="sparkline13-list">
                    <div class="sparkline13-hd">
                        <div class="main-sparkline13-hd">
                            <h1 class="col-lg-4 p-0"  style="padding:0px;">
                                Medicine<span class="table-project-n"></span> List
                            </h1>
                            <div class="container col-lg-3">
                                @if(session('success'))
                                <div class="alert alert-dismissible alert-success">
                                    <button type="button" class="close" data-dismiss="alert">×</button>
                                    <strong>{{ session('success') }}</strong>
                                </div>      
                                @elseif(session('message'))
                                <div class="alert alert-dismissible alert-info">
                                    <button type="button" class="close" data-dismiss="alert">×</button>
                                    <strong>{{ session('message') }}</strong>
                                </div>  
                                @elseif(session('danger'))
                                <div class="alert alert-dismissible alert-danger">
                                    <button type="button" class="close" data-dismiss="alert">×</button>
                                    <strong>{{ session('danger') }}</strong>
                                </div>      
                                @endif
                            </div>
                            <a class="btn btn-info col-lg-2 Primary" style="float:right;" href="{{ route('product.create') }}" role="button">Add Medicine</a>
                            <a class="btn btn-primary col-lg-2 Primary" style="float:right; margin-left: 5px;" href="{{ route('product.importView') }}" role="button">Medicine Import</a>
                        </div><br><br><br>
                    </div>
                    <div class="clearfix"></div>
                    <!-- <nav class="navbar navbar-light bg-light"> -->
                      <form class="form-inline" action="{{ route('product.searchBox') }}" method="post">
                        @csrf
                        <input class="form-control mr-sm-2" type="search" placeholder="Search" aria-label="Search" name="name" style="margin-left: 720px; width: 200px;height: 20px;"><!-- margin-left: 720px; width: 200px; -->         
                        <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
                      </form><br>
                    <!-- </nav> -->
                    <div class="sparkline13-graph">
                        <div class="datatable-dashv1-list custom-datatable-overright">
                 
                               <table class="table table-striped">
                                <thead>
                                    <tr>                               
                                        <th>SL</th>
                                        <th>Name</th>
                                        <th>Manufacturer</th>
                                        <th>Gen. Name</th>
                                        <th>Barcode</th>
                                        <th>Category</th>
                                        <th>Unit</th>
                                        <th>Min. Stock</th>
                                        <th>Price</th>                                       
                                        <th>Manuf. Price</th>
                                        <!-- <th>status</th> -->
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($datas as $key=>$data)
                                    <tr>
                                        <td>{{ $key+1 }}</td>
                                        <td>{{ $data->name }}</td>
                                        <td>
                                          <?php $manufacturer = Supplier::where('id',$data->manufacturer_id)->select('name')->first();  ;?>
                                            {{ $manufacturer->name }}
                                        </td>
                                        <td>{{ $data->generic_name }}</td>
                                        <td>{{ $data->barcode }}</td>
                                        <td>{{ $data->category }}</td>
                                        <td>{{ $data->medicine_unit }}</td>
                                        <td>{{ $data->min_stock }}</td>
                                        <td>{{ $data->seller_price }}</td>
                                        
                                        <td>{{ $data->manufacturer_price }}</td>
                                        <!-- <td>@if($data->status == 1)
                                                Active
                                            @else
                                                Inactive
                                            @endif
                                        </td> -->
                                        <td class="datatable-ct w-25">
                                            <a href="{{route('product.edit',$data->id)}}"class="btn btn-primary ediT btn-xs"><i class="fa fa-edit"></i></a>
                                        @if($data->status == "1")
                                                <a href="{{route('product.status',['id'=>$data->id])}}" 
                                                    class="btn btn-warning btn-xs"
                                                    onclick="return confirm('Are You Sure You Want To Change Product Status ??')">
                                                    <i class="fa fa-arrow-down" 
                                                    title="Change Product Status to Inactive ??"></i>
                                                </a>
                                            @elseif($data->status == "0")
                                                <a href="{{route('product.status',['id'=>$data->id])}}" 
                                                    class="btn btn-success btn-xs"
                                                    onclick="return confirm('Are You Sure You Want To Change Product Status ??')">
                                                    <i class="fa fa-arrow-up" 
                                                    title="Change Product Status to Active ??"></i>
                                                </a>
                                            @endif
                                            @can('admin')
                                            <button class="btn btn-danger deletE btn-xs"
                                                data-id="{{ $data->id }}">
                                                <i class="fa fa-trash-o"></i>
                                            </button>
                                            @endcan
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table><br></br>
                         
                           {{ $datas->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<script>
    $(document).ready(function () {
        $('.deletE').on('click', function () {
        var id = $(this).data("id");
        $.ajax(
            {
                url: "{{ route('product.destroy') }}",
                type: 'GET',
                data: {
                    "id": id,
                },
                success: function (){
                    console.log("Data Deleted Successfully");
                    location.reload();
                }
            });


        });  
 }); 

</script>
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
           
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
            
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>
@endsection