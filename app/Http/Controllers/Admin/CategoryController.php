<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class CategoryController extends Controller
{
    /**
     * Controller function index
     * 
     * Render view index category
     * @return mixed
     */
    public function index(Request $request) 
    {
        $categories = Category::all();
        return view("admin.category.index", compact("categories"));
    }

    /**
     * Controller function render view add new category
     * 
     * @return mixed
     */
    public function add(Request $request)
    {
        return view("admin.category.add");
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            "name"=>"min:3|max:255",
        ]);
        $param = $request->all();
        $category = new Category();
        $category->name = $param["name"];
        $category->save();
        return redirect('/admin/categories')->with("success", "Create new category success :)");
    }

    /**
     * Controller function render view edit a category
     * 
     * @param int id of category
     * @return mixed
     */
    public function edit(Request $request, $id)
    {
        $category = Category::find($id);
        if (is_null($category)) {
            return redirect("/admin/categories")->with("errors", "Cannot find  category");
        };
        $products = Product::select(
                'id', 'name', 'info'
            )->where('category_id', $category->id)
            ->orderBy('id', 'desc')
            ->paginate(config('const.paginate')); // moi 1 trang chi lay 10 ban ghi ra thoi
        return view("admin.category.edit", compact("category", "products"));
    }

    /**
     * Controller function update a category
     * 
     * @param string name of category
     * @param int sort of category
     * @param string description of category
     * @return mixed
     */
    public function update(Request $request, $id)
    {
        $param = $request->all();
        $category =Category::find($id);
        $category->name = $param["name"];
        $category->sort = $param["sort"];
        $category->description = $param["description"];
        $category->update();
        return redirect('/admin/categories/edit/' . $id)->with('success', 'Update success :)');
    }

    /**
     * Controller function destroy a category
     * 
     * Check product of category
     * @param int $id had id of category
     * @return mixed
     */
    public function destroy(Request $request, $id)
    {
        // Check products
        $products = Product::select('id')->where('category_id', $id)->get();
        if (count($products) > 0) {
            return redirect('/admin/categories')->with('errors', 'Cannot delete the category :(');
        }
        // Destroy the record
        Category::destroy($id);
        return redirect('/admin/categories')->with('success','Delete category success :)');
    }
}
;