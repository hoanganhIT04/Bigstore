<?php

namespace App\Http\Controllers\Admin;

use App\Exports\OrderExport;
use App\Imports\OrderImport;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\ProductImage;   
use Maatwebsite\Excel\Facades\Excel;

/** 
 * Controller function list all orders
 * 
 * @param string customer name
 * @param int status
 * @return mixed
 */
class OrderController extends Controller
{
    public function index(Request $request)
    {
        $param = $request->all();
        $orders = Order::join('users', 'orders.user_id', 'users.id')
        ->select(
            'orders.id', 'users.name', 'orders.address','orders.total_price', 
            'orders.status'
        )->where(function ($query) use($param) {
            if (isset($param['customer_name'])) {
                $query = $query->where('users.name', 'like', '%'.$param['customer_name'].'%');
            }
            if (isset($param['status'])) {
                $query = $query->where('orders.status', $param['status']);
            }
            return $query;
        })->orderBy('orders.id', 'DESC')
        ->get();
        return view ('admin.orders.index', compact("orders", "param"));
    }   

    /**
     * Controller function detail a detail
     * 
     * @param int id of order
     * @return mixed
     */
    public function detail(Request $request, $id)
    {
        $order = Order::select(
                'orders.id', 'orders.user_id', 'orders.phone', 'orders.address',
                'orders.total_price', 'orders.status', 'orders.shipping_price',
                'orders.created_at',
                'users.name as customer_name'
            )->join('users', 'orders.user_id', 'users.id'
            )->where('orders.id', $id
            )->first();
        $orderDetails = null;
        if ($order) {
            $orderDetails = Order::join(
                'order_details', 'orders.id', 'order_details.order_id'
            )->join('carts', 'order_details.cart_id', 'carts.id'
            )->join('products', 'carts.product_id', 'products.id'
            )->where('orders.id', $order->id
            )->select(
                'order_details.id', 'products.name as product_name', 
                'order_details.ratting',
                'order_details.comment', 'carts.qty', 'products.id as product_id',
            )->orderBy('order_details.id', 'DESC'
            )->get();
            $orderImages = ProductImage::whereIn(
                'product_id', $orderDetails->pluck('product_id')->toArray()
            )->select('id', 'image', 'product_id')->get();
            if (count($orderImages) > 0 && count($orderDetails) > 0) {
                foreach ($orderImages as $orderImage) {
                    foreach ($orderDetails as $orderDetail) {
                        if ($orderImage->product_id == $orderDetail->product_id) {
                            $orderDetail->product_image = $orderImage->image;
                        }
                    }
                } 
            }
        }
        return view('admin.orders.detail', compact("order", "orderDetails"));
    }

    public function export() 
    {
        $orders = Order::join('users', 'orders.user_id', 'users.id')
            ->select(
                'orders.id', 'users.name as customer_name',
                'orders.address','orders.total_price', 
                'orders.status as stt'
            )->orderBy('orders.id', 'DESC'
            )->get()->map(function ($data) {
                // Xu ly cac phan tu trong mang du lieu nhan duoc va tra ve mang du lieu moi
                $data ->status = config('const.order_status')[$data->stt];
                return $data;
            });
        // Co the su dung file .csv
        return Excel::download(new OrderExport($orders), "order.xlsx");
    }

    public function import(Request $request)
    {
        $param = $request->all();
        if ($request->has('order_file')) {
            $file = $request->file('order_file');
            $ext = $file->getClientOriginalExtension();
            if ($ext !== 'xlsx' && $ext !== 'csv') {
                return redirect('/admin/orders')->withErrors("File error");
            }
            if ($file->getSize() >= 2048000) {
                return redirect('/admin/orders')->withErrors("File error");
            }
            $path = public_path('orders/');
            $file->move($path, $file->getClientOriginalName());
            $orders = Excel::toArray(new OrderImport, $path . $file->getClientOriginalName());
            $listOrderInDB = Order::select('id')->pluck('id')->toArray();
            for ($i = 1; $i < count($orders[0]); $i++) {
                // Check file none record
                if (count($orders[0]) <= 0) {
                    return redirect('/admin/orders')->withErrors("Cannot find record in file!");
                }
                // Check null of id
                if (is_null($orders[0][$i][0])) {
                    return redirect('/admin/orders')->withErrors("ID is not null!");
                }
                // Duplicate id
                for ($j = $i + 1; $j < count($orders[0]); $j++) {
                    if ($orders[0][$i][0] == $orders[0][$j][0]) {
                        return redirect('/admin/orders')->withErrors("ID is Duplicate!");
                    }
                }
                // Unavaliable id
                $checkAvaliable = 0;
                for ($k = 0; $k < count($listOrderInDB); $k++) {
                    if ($orders[0][$i][0] == $listOrderInDB[$k]) {
                        $checkAvaliable++;
                    }
                }
                if ($checkAvaliable == 0) {
                    return redirect('/admin/orders')->withErrors("ID is unavaliable!");
                }
                // Check status is null
                if (is_null($orders[0][$i][4])) {
                    return redirect('/admin/orders')->withErrors("Status is null!");
                }
                // Check status error
                if (!in_array($orders[0][$i][4], config('const.order_status'))) {
                    return redirect('/admin/orders')->withErrors("Status errors!");
                }
            }
            /**
             * File excel pass data
             * Import to DB
             */
            for ($i = 1; $i < count($orders[0]); $i++) {
                $order = Order::where('id', $orders[0][$i][0])->first();
                $order->status = config('const.convert_order_status')[$orders[0][$i][4]];
                $order->update();
            }
        }
        return redirect('/admin/orders');
    }
}
