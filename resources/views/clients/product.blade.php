@extends('clients.master')
@section('content')
    <!-- Begin banner -->
    @include('clients.layouts.banner')
    <!-- End banner -->
        <!-- Begin products -->
        <div id="products" class="col-md-12">
            <!-- Product detail -->
            <div id="product-detail" class="col-md-12">
                <div class="container">
                    <div class="row">
                        <div class="col-md-5" id="product-detail-image">
                            <img src="{{ asset('product_images/' . @$product->images->first()->image) }}" alt="">
                        </div>
                        <div class="col-md-7">
                            <h1>{{ $product->name }}</h1>
                            <p class="line-height-50"><span class="text-success"><strike>{{ $product->price }}</strike></span> &nbsp; <span class="text-danger">{{ $product->discount }}</span></p>
                            <div class="rattings">
                                <i class="fa fa-star bg-star"></i>
                                <i class="fa fa-star bg-star"></i>
                                <i class="fa fa-star bg-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                            </div>
                            <br>
                            <p>{{ $product->description }}</p>
                            <i class="fa-brands fa-facebook margin-right-15"></i>
                            <i class="fa-brands fa-twitter margin-right-15"></i>
                            <i class="fa-brands fa-google-plus margin-right-15"></i>
                            <i class="fa-brands fa-linkedin-in margin-right-15"></i>
                            <br><br>
                            <a style="text-decoration: none;" href="{{ url('/carts/store/' . $product->id) }}" class="add-to-cart text-center f-left">Add to Cart</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end product detail -->
            <!-- Begin products -->
            <div id="special-offer-bottom" class="col-md-12">
                <h1 class="text-center"> <strong> Special Offers</strong></h1>
                <div class="icon-diamon">
                    <img src="images/icon-diamon1.png" alt="">
                </div>
                <div class="container">
                    <div class="row">
                        @if (count($specialOffers) > 0)
                            @foreach ($specialOffers as $product)
                            <div class="col-md-3 product-item">
                                <div class="pro-item-content">
                                    <span class="offer">Offer</span>
                                    <div class="item-img text-center">
                                        <img src="{{ asset('product_images/' . @$product->images->first()->image) }}" alt="" title="{{ $product->info }}">
                                    </div>
                                    <div class="container">
                                        <h5 class="product-name"><a style="text-decoration: none;" href="{{ url('/product/' . $product->id) }}">{{ $product->name }}</a></h5>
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
                                                <a style="text-decoration: none;" href="{{ url('/carts/store/' . $product->id) }}" class="add-to-cart text-center">Add to Cart</a>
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
            <!-- End products -->
        </div>
    <!-- End products -->
@endsection