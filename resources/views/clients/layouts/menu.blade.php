<div id="menu" class="col-md-12">
            <div class="container">
                <div class="d-flex">
                    <div class="col-md-10">
                        <a href="{{ url('/') }}" class="menu-item">
                            <div class="b-left"></div>
                            Home
                        </a>
                        @if (isset($menu) && count($menu) > 0)
                        @foreach ($menu as $value)
                        <div class="dropdown">
                            <a href="{{ url('/category/' . $value->id) }}" class="dropdown-toggle menu-item" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="b-left"></div>
                                {{ $value-> name }}
                            </a>
                        </div>
                        @endforeach
                        @endif
                        <a href="contact.html" class="menu-item">
                            <div class="b-left"></div>
                            Contact Us
                        </a>
                    </div>
                    <div class="col-md-2">
                        <a href="{{ url('/carts') }}" id="cart">
                            <i class="fa-solid fa-cart-shopping"></i>
                            <span id="cart-item-quantity">{{ @$product_in_cart }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>