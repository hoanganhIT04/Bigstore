@extends('clients.master')
@section('content')
    <!-- Begin banner -->
    @include('clients.layouts.banner')
    <!-- End banner -->
    <!-- Begin Carts -->
    <div id="cart-section" class="col-md-12">
        <h1 class="text-center"><strong>Carts</strong></h1>
        <div class="icon-diamon">
            <img src="images/icon-diamon1.png" alt="">
        </div>
        <div id="cart-list" class="col-md-12">
            <div class="container">
                <div class="row">
                    <table class="table table-hover table-bordered">
                        <thead>
                            <th>
                                <td>Products</td>
                                <td>Price</td>
                                <td>Quantity</td>
                                <td>Purchase</td>
                            </th>
                        </thead>
                        <tbody>
                            <form action="{{ url('/checkout') }}" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            @if (count($cart) > 0)
                                @foreach ($cart as $item)
                                <tr>
                                    <td class="text-center">
                                        <input type="checkbox" name="_cart_id[]" value="{{ $item->id }}">
                                    </td>
                                    <td class="d-flex">
                                        <img width="150px" src="{{ asset('product_images/' . $item->image) }}" class="product-in-cart" alt="" title="{{ $item->info }}">
                                        <a href="{{ url('/product/' . $item->product_id) }}" class="cart-item-name text-warning">
                                            {{ $item->info }}
                                        </a>
                                    </td>
                                    <td>
                                        <p class="cart-item-price">{{$item->price - $item->discount }}</p>
                                    </td>
                                    <td>
                                        <p class="btn cart-icon-item">
                                            <a href="{{ url('/carts/minus/' . $item->id) }}"><i class="fa fa-minus"></i></a>
                                        </p>
                                        <button class="cart-item-qty">{{ $item->qty }}</button>
                                        <p class="btn cart-icon-item">
                                            <a href="{{ url('/carts/plus/' . $item->id) }}"><i class="fa fa-plus"></i></a>
                                        </p>
                                    </td>
                                    <td>
                                        <a href="{{ url('carts/remove/' . $item->id) }}" class="btn btn-warning">Remove</a>
                                    </td>
                                </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
                <button class="btn btn-success f-right">Purchase</button>
                </form>
            </div>
        </div>
    </div>
    <!-- End Carts -->
    <!-- End products -->
@endsection