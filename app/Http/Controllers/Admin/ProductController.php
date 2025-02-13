<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductIncome;
use App\Models\ProductImage;
use Carbon\Carbon;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $category = Category::all();
        return view("admin.product.create", compact("category"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'info' => 'max:255', 
        ]);
        $param = $request->All();
        $product = new Product();
        $product->name = $param["name"];
        $product->description = $param["description"];
        $product->info = $param["info"];
        $product->sort = $param["sort"];
        $product->category_id = $param["category"];
        $product->qty = $param["qty"];
        $product->price = $param["price"];
        $product->discount = $param["discount"];
        $product->special_offer = $param["special_offer"];
        $product->save();
        return redirect('admin/categories/edit/' . $param['category'])
            ->with("success", "Create product success");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     * 
     * @param int id of product
     * @return mixed
     */
    public function edit(string $id)
    {
        $product = Product::find($id);
        $category = Category::all();
        $socialLink = null;
        if (!is_null($product->social_link)) {
            $socialLink = json_decode($product->social_link, true);
        }
        $images = ProductImage::select(
            'id', 'image'
        )->where('product_id', $product->id)
        ->orderBy('id', 'ASC')
        ->get();
        return view("admin.product.edit", compact(
            "product", "category", "socialLink", "images"
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $this->validate($request, [
            'info' => 'max:255', 
        ]);
        $param = $request->All();
        $product = Product::find($id);
        $product->name = $param["name"];
        $product->description = $param["description"];
        $product->info = $param["info"];
        $product->sort = $param["sort"];
        $product->category_id = $param["category"];
        $product->qty = $param["qty"];
        $product->price = $param["price"];
        $product->discount = $param["discount"];
        $product->special_offer = $param["special_offer"];
        //merge social link to array
        $socialLink = [
            "facebook"=> $param['facebook'],
            'x'=> $param['x'],
            'google_plus' => $param['google_plus'],
            'linkin'=> $param['linkin']
        ];
        // Encode JSON
        $socialLinkEnCode = json_encode($socialLink);
        // Save social link to DB
        $product->social_link = $socialLinkEnCode;
        $product->update();
        return redirect('admin/product/edit/' . $id)
            ->with("success", "Update product successfully :)");
    }
    public function income(Request $request, $id)
    {
        $param = $request->all();
        $income = new ProductIncome();
        $income->product_id = $id;
        $income->date = $param['date'];
        $income->qty = $param['qty'];
        $income->cost = $param['cost'];
        $income->percent = $param['per'];
        $income->save();
        return redirect('admin/product/edit/' . $id)
            ->with("success", "Add product income succesfully :)");
    }

    /**
     * Controller method add an image
     * 
     * @param int id of product
     * @return mixed
     */
    public function addImage(Request $request, $id)
    {
        $product = Product::find($id);
        // Check file and accept
        $file = $request->file('image');
        // Generate file name and extension
        $fileName = md5(Carbon::now()) . '.' . $file->getClientOriginalExtension();
        // Save image to path
        $file->move(public_path('product_images/'), $fileName);
        // Save image to database
        $productImage = new ProductImage();
        $productImage->product_id = $product->id;
        $productImage->image = $fileName;
        $productImage->sort = $product->id;
        $productImage->save();
        return redirect('admin/product/edit/' . $id);
    }

    /**
     * COntroller method remove an image
     * 
     * @param int id of image
     * @return mixed
     */
    public function removeImage(Request $request, $id) 
    {
        $image = ProductImage::find($id);
        unlink(public_path('product_images/' . $image->image));
        $productId = $image->product_id;
        $image->delete();
        return redirect('/admin/product/edit/' . $productId);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
