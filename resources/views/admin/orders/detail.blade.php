@extends('admin.master')

@section('content')
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-4">
                <table class="table table-hover table-bordered">
                    <tbody>
                        <tr>
                            <td>#</td>
                            <td>1</td>
                        </tr>
                        <tr>
                            <td>Customer name</td>
                            <td>{{ $order->customer_name }}</td>
                        </tr>
                        <tr>
                            <td>Address</td>
                            <td>{{ $order->address }}</td>
                        </tr>
                        <tr>
                            <td>Total price($):</td>
                            <td>{{ $order->total_price }}</td>
                        </tr>
                        <tr>
                            <td>Status</td>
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
                        </tr>
                        <tr>
                            <td>Shipping price</td>
                            <td>{{ $order->shipping_price }}</td>
                        </tr>
                        <tr>
                            <td>Order time</td>
                            <td>{{ $order->created_at }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="col-md-8">
                <table class="table table-hover table-bordered">
                    <thead>
                        <th>
                            <td>Product Name</td>
                            <td>Product Image</td>
                            <td>Ratting</td>
                            <td>Comment</td>
                            <td>Quantity</td>
                            <td>Customer name</td>
                            <td>Action</td>
                        </th>
                    </thead>
                    <tbody>
                        @if($orderDetails != null && count ($orderDetails) > 0)
                        @foreach ($orderDetails as $orderDetail)
                        <tr>
                            <td>{{ $orderDetail->id }}</td>
                            <td> {{ $orderDetail->product_name }}</td>
                            <td><img src="{{ public_path('product_images/' . $orderDetail->product_image ) }}" alt=""></td>
                            <td>{{ $orderDetail->ratting }}</td>
                            <td>{{ $orderDetail->comment }}</td>
                            <td>{{ $orderDetail->qty }}</td>
                            <td>{{ $order->customer_name }}</td>
                            <td>
                                <a class="btn btn-primary" href="{{ url('/admin/product/edit/' . $orderDetail->product_id) }}">Detail</a>
                            </td>
                        </tr>
                        @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection