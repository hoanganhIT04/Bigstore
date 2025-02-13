<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
    public function __construct() 
    {
        $menu = Category::select('id', 'name')
        ->orderBy('sort', 'ASC')->get();
        // Share data to all view
        view()->share('menu', $menu);
        $productinCarts = Cart::where('user_id', Auth::id())->get();
        $productTotal = 0;
        if (count($productinCarts) > 0) {
            foreach ($productinCarts as $product) {
                $productTotal += $product->qty;
            }
        }
        view()->share('product_in_cart', $productTotal);
    }
    public function index (Request $request) 
    {   
        // Relationship trong Laravel
        $categories = Category::with(['products'=> function ($productQuery) {
            $productQuery->orderBy('created_at', 'DESC');
        }])->get();
        $discounts = Product::with('images')
            ->orderBy('discount', 'DESC')
            ->take(8)->get();
        return view('clients.index', compact('categories', 'discounts'));
    }

    /**
     * Controller method show all product in a category
     *
     * @param \Illuminate\Http\Request $request
     * @return View|\Illuminate\Contracts\Views\Factory
     * 
     */
    public function category(Request $request, $id)
    {
        $param = $request->all();
        $category = Category::find($id);
        if (!$category) {
            return  redirect('/');
        }
        $countItem = 12;
        if (isset($param['count-item'])) {
            $countItem = $param['count-item'];
        }
        $products = Product::with('images')->where('category_id', $category->id)
            ->orderBy('id', 'DESC')->take($countItem)
            ->get();
        return view('clients.category', compact('products', 'category', 'countItem'));
    }

    /**
     * Controller function search products
     * 
     * @param \Illuminate\Http\Request $request
     * @return View|\Illuminate\Contracts\Views\Factory
     */
    public function search(Request $request)
    {
        $param = $request->all();
        $products = Product::with('images')
            ->where('name', 'like', '%' . $param['key-search'] . '%')
            ->orderBy('id', 'DESC')
            ->get();
        return view('clients.search', compact('products'));
    }

    /**
     * Controller funcion detail a product
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $id of product
     * $return View|\Illuminate\Contracts\Views\Factory|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function detail(Request $request, $id) 
    {
        $product = Product::with(['images' => function($imageQuery) {
            return $imageQuery->orderBy('sort', 'ASC');
        }])->find($id);
        if (!$product) {
            return redirect('/');
        }
        $specialOffers = Product::with(['images' => function ($imageQuery) {
            return $imageQuery->orderBy('sort', 'ASC');
        }])->where('id', '<>', $product->id)->orderBy('discount', 'DESC')->take(8)->get();
        return view('clients.product', compact('product', 'specialOffers'));
    }

    /**
     * Controller function save a product to cart
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $id of product
     * @return View|\Illuminate\Contracts\Views\Factory|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function cartStore(Request $request, $id)
    {
        $userId = Auth::user()->id;
        $checkCart = Cart::where('user_id', $userId)->where('product_id', $id)->get();
        if (count($checkCart) > 0) {
            // Product has exit's in cart and update quantity
            $update = Cart::where('user_id', $userId)->where('product_id', $id)->first();
            $oldQty = $update->qty;
            $update->qty = $oldQty + 1;
            $update->update();
        } else {
            $cartStore = new Cart();
            $cartStore->product_id = $id;
            $cartStore->user_id = $userId;
            $cartStore->qty = 1;
            $cartStore->save();
        } 
        return redirect('/carts');
    }

    /**
     * Controller function minus quantity item in cart
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $id of cart
     * @return View|\Illuminate\Contracts\Views\Factory|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function cartMinus(Request $request, $id) 
    {
        
        $cart = Cart::find($id);
        if (!$cart) {
            return redirect()->back();
        }
        $oldQty = $cart->qty;
        if ($oldQty == 1) {
            Cart::where('id', $id)->delete();
            return redirect()->back();
        }
        $cart->qty = $oldQty - 1;
        $cart->update();
        return redirect('/carts');
    }

    /**
     * Controller function plus quantity item in cart
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $id of cart
     * @return View|\Illuminate\Contracts\Views\Factory|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function cartPlus(Request $request, $id)
    {
        $cart = Cart::find($id);
        if (!$cart) {
            return redirect()->back();
        }
        $oldQty = $cart->qty;
        $cart->qty = $oldQty + 1;
        $cart->update();
        return redirect('/carts');
    }

    /**
     * Controller remove product in cart
     * 
     * @param \Illuminate\Http\Request $request
     * @param mixed $id
     * @return View|\Illuminate\Contracts\Views\Factory|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function cartRemove(Request $request, $id)
    {
        $cart = Cart::find($id);
        $cart->delete();
        return redirect('/carts');
    }

    /**
     * Controller list product in cart
     * 
     * @param \Illuminate\Http\Request $request
     * @param mixed $id
     * @return View|\Illuminate\Contracts\Views\Factory|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function cartList()
    {
        $userId = Auth::user()->id;
        // Get data in cart and return view
        $cart = Cart::join('products', 'carts.product_id', 'products.id')
            ->select(
                'carts.id', 'products.id as product_id', 'products.name',
                'products.price', 'products.discount', 'products.info',
                'carts.qty', 'carts.user_id',
            )->where('user_id', $userId)
            ->get();
            $images = ProductImage::select('product_id', 'image')->get();
            foreach ($cart as $item) {
                foreach ($images as $image) {
                    if ($item->product_id == $image->product_id) {
                        $item->image = $image->image;
                    }
                }
            }
        return view('clients.carts', compact('cart'));
    }

    public function checkout (Request $request) 
    {
        $param = $request->all();
        $products = Cart::join('products', 'carts.product_id', 'products.id')
        ->select( 
            'products.id as product_id', 'products.name as product_name',
            'products.price', 'products.discount',
            'carts.user_id', 'carts.qty', 'carts.id as cart_id'
        )->whereIn('carts.id', $param['_cart_id'])->get();
        $totalFinalPrice = 0;
        $txtCartIds = [];
        if (count($products) > 0) {
            foreach ($products as $product) {
                $finalPrice = 0;
                $finalPrice = ($product->price - $product->discount) * $product->qty;
                $product->final_price = $finalPrice;
                $totalFinalPrice += $finalPrice;
                array_push($txtCartIds, $product->cart_id);
            }
        }
        $txtCartIds = implode(",", $txtCartIds);
        return view('clients.checkout', compact('products', 'totalFinalPrice', 'txtCartIds'));
    }

    public function purchaseSuccess(Request $request)
    {
        $param = $request->all();
        $cartIds = explode(',',$param['cart_id']);
        // Insert to database
        $insert = new Order();
        $insert->user_id = Auth::user()->id;
        $insert->phone = Auth::user()->phone;
        $insert->address = Auth::user()->address;
        $insert->total_price = $param['total_final_price'];
        $insert->status = 2;
        $insert->shipping_price = 0;
        $insert->save();
        // Delete cart table
        Cart::whereIn('id', $cartIds)->delete();
        return true;
    }
}
