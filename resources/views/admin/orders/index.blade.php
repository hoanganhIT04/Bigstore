@extends('admin.master')

@section('content')

    <div class="content-wrapper">
        <div class="col-md-12">
            <div class="col-md-12">
                <h1>Orders</h1>
                @include('admin.layouts.errors')
                <form action="{{ url('/admin/orders') }}" method="get">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <div class="col-md-3">
                        <input type="text" class="form-control" name="customer_name" @if(isset($param['customer_name'])) value="{{ $param['customer_name'] }}" @endif placeholder="Customer name">
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-control" id="status">
                            <option @if(isset($param['status']) && $param['status'] == 0) selected @endif value="0">Ordered</option>
                            <option @if(isset($param['status']) && $param['status'] == 1) selected @endif value="1">Delivery</option>
                            <option @if(isset($param['status']) && $param['status'] == 2) selected @endif value="2">Done</option>
                            <option @if(isset($param['status']) && $param['status'] == 3) selected @endif value="3">Reject</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary">Search</button>
                        <a href="{{ url('/admin/orders/export') }}" class="btn btn-primary">Export</a>
                    </div>
                </form>
                <br>
                <form action="{{ url('/admin/orders/import') }}" method="POST" enctype="multipart/form-data" id="form_choose_file">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <input type="file" accept=".xlsx" name="order_file" id="choose_file">
                    <input type="submit" value="Import" class="btn btn-primary">
                </form>
            </div>
            <table class="table table-bordered table-hover">
                <thead>
                    <th>
                        <td>Customer name</td>
                        <td>Address</td>
                        <td>Total price</td>
                        <td>Status</td>
                        <td>Action</td>
                    </th>
                </thead>
                <tbody>
                    @if(count($orders) > 0) 
                    @foreach ($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->name }}</td>
                        <td>{{ $order->address }}</td>
                        <td>{{ $order->total_price }}</td>
                        <td>
                            @if ($order->status == 0)
                                Ordered
                            @elseif ($order->status == 1)
                                Delevery
                            @elseif ($order->status == 2)
                                Done
                            @else
                                Reject
                            @endif
                        </td>
                        <td>
                            <a href="{{ url('/admin/orders/detail/' . $order->id) }}" class="btn btn-primary">
                                Detail
                            </a>
                        </td>
                    </tr>
                    @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('custom-js')
<script>
    
</script>
@endsection