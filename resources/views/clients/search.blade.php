@extends('clients.master')
@section('content')
        <!-- Begin banner -->
        @include('clients.layouts.banner')
        <!-- End banner -->
        <!-- Begin products -->
        <div id="products" class="col-md-12">
            <h1 class="text-center">Products</h1>
            <div id="list-product" class="col-md-12">
                <div class="container">
                    <div class="row" id="_products">
                    @if (count ($products) > 0)
                        @foreach ($products as $product)
                        <div class="col-md-3 product-item">
                            <div class="pro-item-content">
                                <span class="offer">Offer</span>
                                <div class="item-img text-center">
                                    <img src="{{ asset('/clients/product_image/' . @$product->images->first()->image) }}" alt="">
                                </div>
                                <div class="container">
                                    <h5 class="product-name">
                                        <a class="decoration-none" href="{{ url('/product/' . $product->id) }}">{{ $product->name }}</a>
                                    </h5>
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p> <span class="price"><strike>{{ $product->price }}</strike></span> <span class="sales">{{ $product->discount }}</span></p>
                                            </div>
                                            <div class="col-md-6 rattings">
                                                <i class="fa fa-star bg-star"></i>
                                                <i class="fa fa-star bg-star"></i>
                                                <i class="fa fa-star bg-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                            </div>
                                            <a style="text-decoration: none;" href="{{ url('/carts/store/' . $product->id) }}" class="add-to-cart text-center">Add to card</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @endif
                    </div>
                </div>
            </div>
        </div>
        <!-- End products -->
@endsection