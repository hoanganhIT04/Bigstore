@extends('clients.master')
@section('content')
        <!-- Begin banner -->
        @include('clients.layouts.banner')
        <!-- End banner -->
        <!-- Special offer top -->
        <div id="special-offer-top" class="col-md-12">
            <h1 class="text-center"> <strong> Special Offers</strong></h1>
            <div class="icon-diamon">
                <img src="/clients/images/icon-diamon1.png" alt="">
            </div>
            <nav>
                <div class="nav nav-tabs special-offer-top-nav-tabs" id="nav-tab" role="tablist">
                    @if (count($categories) > 0)
                    @foreach ($categories as $value)
                    <button class="nav-link" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-{{ $value->id }}" type="button" role="tab" aria-controls="nav-{{ $value->id }}" aria-selected="true">
                        {{ $value->name }}
                    </button>
                    @endforeach
                    @endif
                </div>
            </nav>
            <div class="tab-content" id="nav-tabContent">
                @if (count($categories) > 0)
                    @foreach ($categories as $category)
                        <div class="tab-pane fade show" id="nav-{{ $category->id }}" role="tabpanel" aria-labelledby="nav-home-tab" tabindex="0">
                            <!-- list product -->
                            <div class="container">
                                <div class="row">
                                    @if (count($category->products) > 0)
                                    <?php $i = 0; ?>
                                        @foreach ($category->products as $product)
                                        @if ($i > 3)
                                            @break
                                        @endif
                                        <div class="col-md-3 product-item">
                                            <div class="pro-item-content">
                                                <span class="offer">Offer</span>
                                                <div class="item-img text-center">
                                                    <img src="{{ asset('product_image/' . $product->image) }}" alt="">
                                                </div>
                                                <div class="container">
                                                    <h5 class="product-name">{{ $product->name }}</h5>
                                                    <div class="col-md-12">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <p> <span class="price"><strike>{{ $product->price }}</strike></span> <span class="sales">${{ $product->discount }}</span></p>
                                                            </div>
                                                            <div class="col-md-6 rattings">
                                                                <i class="fa fa-star bg-star"></i>
                                                                <i class="fa fa-star bg-star"></i>
                                                                <i class="fa fa-star bg-star"></i>
                                                                <i class="fa fa-star"></i>
                                                                <i class="fa fa-star"></i>
                                                            </div>
                                                            <a style="text-decoration: none" href="{{ url('/carts/store/' . $product->id) }}" class="add-to-cart text-center">Add to card</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php $i++; ?>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>   
        </div>
        <!-- End special offer top -->
        <!-- Introduce interesting deals-->
        <div id="section-image" class="col-md-12">
            <div class="container">
                <div class="row">
                    <div class="col-md-4 section-image-1">
                        <div class="section-image-1-content">
                            <p>NEW COLLECTIONS</p>
                            <h2>Season<span class="bg-star">ing</span></h2>
                            <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. saepe maxie sunt ra</p>
                        </div>
                    </div>
                    <div class="col-md-4 section-image-2">
                        <div class="section-image-2-content">
                            <h2>Big<span class="bg-star">Sale</span></h2>
                            <p>Lorem ipsum dolunt dolorum facilis quae quis excepturi omnis quas v</p>
                        </div>
                        
                    </div>
                    <div class="col-md-4 section-image-3">
                        <div class="section-image-3-top">
                            <h2>Cooking<span class="bg-star">Oil</span></h2>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elim</p>
                        </div>
                        <div class="section-image-3-bottom">
                            <h2>Vegeta<span class="bg-star">bles</span></h2>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elim</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('clients.layouts.slider')
        <!-- End interesting deals -->
        <!-- Special offer bottom -->
        <div id="special-offer-bottom" class="col-md-12">
            <h1 class="text-center"> <strong> Special Offers</strong></h1>
            <div class="icon-diamon">
                <img src="/clients/images/icon-diamon1.png" alt="">
            </div>
            <div class="container">
                <div class="row">
                    @if (isset($discounts) && count($discounts) > 0)
                        @foreach ($discounts as $discount)
                        <div class="col-md-3 product-item">
                            <div class="pro-item-content">
                                <span class="offer">Offer</span>
                                <div class="item-img text-center">
                                    <img src="{{ asset('images/' . @$discount->images->first()->image) }}" alt="">
                                </div>
                                <div class="container">
                                    <h5 class="product-name">
                                        <a class="decoration-none" href="{{ url('/product/' . $discount->id) }}">{{ $discount->name }}</a>
                                    </h5>
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p> 
                                                    <span class="price"><strike>{{ $discount->price }}</strike></span> 
                                                    <span class="sales">{{ $discount->discount }}</span></p>
                                            </div>
                                            <div class="col-md-6 rattings">
                                                <i class="fa fa-star bg-star"></i>
                                                <i class="fa fa-star bg-star"></i>
                                                <i class="fa fa-star bg-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                            </div>
                                            <a style="text-decoration: none;" href="{{ url('/carts/store/' . $discount->id) }}" class="add-to-cart text-center">Add to card</a>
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
        <!-- End special offer bottom -->
@endsection      