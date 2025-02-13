<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Product;
use App\Models\Category;

class DemoController extends Controller
{
    /**
     * Public controller function return view
     */
    public function index() 
    {
        $users = User::orderBy('id', 'DESC')->paginate(15);
        $user = User::first();
        $find = User::find(1);
        return view('index', compact('user', 'users'));
    }

    /**
     * Demo auth function
     * 
     * @param $request default request from clients
     * @return null|fatal
     */
    public function demoAuth(Request $request) 
    {
        dd("Hello World");
    }

    /**
     * Controller function update data of users
     * 
     * @param username, password, email, id
     * @return redirect page
     */
    public function update(Request $request, $id)
    {
        $param = $request->all();
        $validationData = $request->validate([
            'username' => 'required|min:3|',
            'password' => 'required|min:3',
            'email' => 'required|unique:users,id, ' .$id
        ], [
            'username.required' => 'Bat buoc phai nhap username',
            'username.min' => 'Username toi thieu la 3 ky tu',
            'password.required' => 'Bat buoc phai nhap password',
            'password.min' => 'Password toi thieu la 3 ky tu',
            'email.required' => 'Bat buoc phai nhap email',
            'email.unique' => 'Email nay da ton tai'
        ]);
        $user = User::find($id);
        try {
            if ($user) {
                // Query builders se dich thang ra ma SQL va thuc thi
                DB::table('users')->where('id', $id)->update([
                    'name' => $param['username'],
                    'password' => Hash::make($param['password']),
                    'email' => $param['email']
                ]);
                return redirect('/index');
            } else {
                return redirect('/index')->with('errors', 'Khong tim thay tai khoan!');
            }
        } catch (\Exception $e) {
            Log::error($e);
        }
    }

    public function queryBuilder(Request $request)
    {
        // lay danh sach danh muc san pham 
        $categories = DB::table('categories')->get();
        // Hien thi ra danh sach cac san pham va category tuong ung
        // Tao 1 bo loc tim kiem voi tieu tri: 
        // Ma san pham, ten, so luong, ten danh muc
        // Tao 2 nut la ASC, DESC se sap xep theo id
        $param = $request->all();
        $sort = isset($param['sort']) ? $param['sort'] : 'ASC';
        $products = DB::table('products')->join(
            'categories', 'products.category_id', 'categories.id'
        )->select(
            'products.id','products.name', 'products.qty', 'products.sort', 'products.description',
            'categories.name as category_name'
        )->where(function ($query) use ($param) {
            if (isset($param['id'])) {
                $query->where('products.id', $param['id']);
            }
            if (isset($param['name'])) {
                $query->where('products.name', 'LIKE', '%' . $param['name']);
            }
            if (isset($param['qty'])) {
                $query->where('products.qty', $param['qty']);
            }
            if (isset($param['category_name'])) {
                $categoryId = DB::table('categories')->where(
                    'name', $param['category_name'] 
                )->select('id')->pluck('id')->toArray();
                $query->whereIn('categories.id', $categoryId);// Convert to array
            }
            return $query;
        })->orderBy('products.id', $sort)->get();
        // Thong ke so luong san pham theo danh muc
        $statistic = DB::table('products')->join(
            'categories', 'products.category_id', 'categories.id'
        )->select(
            'categories.id', 'categories.name', 'products.qty'
        )->groupBy(
            'categories.id', 'products.qty'
        )->get();

        /**
         * Eloquent
        */
        $eloquentUser = User::select('id', 'email', 'name')
            ->where('email', 'admin@gmail.com')->get();
        $eloquentProducts = Product::join(
            'categories', 'categories.id', 'products.category_id'
        )->select(
            'products.id','products.name','products.qty','products.sort',
            'categories.id as category_id',
            'categories.name as category_name'
        )->where('products.qty', '>', 0)->get();
        
        $firstProduct = Product::with('category')->first();
        $relationCategory = Category::with('products')->get();
        $showProductAndImage = Category::with([
            'products', 'products.images'
        ])->whereHas('products', function ($query) {
            $query->where('qty', '>', 0);
        })->whereHas('products.images', function ($query) {
            $query->where('image', '<>', null);
        })->get();
        return view('query_builder', compact(
            'categories', 'products','eloquentProducts',
            'firstProduct', 'relationCategory'
        ));
    }

    public function updateCategory(Request $request, $id)
    {
        try {
            DB::table('categories')->where('id', $id)->update([
                'name' => $request->name,
                'sort' => $request->sort,
                'description' => $request->description
            ]);
            return redirect('/query-builder');
            //return redirect()->back();
        } catch (\Exception $e) {
            dd($e);
        }
    }

    public function deleteCategory(Request $request, $id)
    {
        try {
            DB::table('categories')->where('id', $id)->delete();
            return redirect()->back();
        } catch (\Exception $e) {
            dd($e);
        }
    }

    public function uploadFile(Request $request)
    {
        $param = $request->all();
        $file = $request->file('file');
        if ($file->extension() != 'png' && $file->extension() != 'jpeg' && $file->extension() != 'jpg') {
            dd("file error");
        }
        $path = public_path('images/');
        $file->move($path, $file->getClientOriginalName());
        return redirect()->back();
    }
}
