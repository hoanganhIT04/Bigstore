<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Order;
class CustomerController extends Controller
{
    /**
     * Controller method list all customer
     * 
     * @param string name of customer
     * @param string email of customer
     * @return mixed
     */
    public function index(Request $request)
        {
            // logic di lam du an thuc te
            $param = $request->all();
            $orderBy = "DESC";
            if (isset($param['sort'])) {
                $orderBy = $param['sort'];
            }
            $customers = User::select(
                    'id', 'name', 'email'   
                )->where(function ($query) use ($param) {
                    if (isset($param['name'])) {
                        // binh thuong lenh LIKE chi dat % o dang truoc
                        $query->where('name', 'LIKE', '%' . $param['name'] . '%');
                    } else if (isset($param['email'])) {
                        $query->where('email', 'LIKE', '%' . $param['email'] . '%');
                    }
                    return $query;
                })->where('role', config('const.role_customer'))
                ->orderBy('id', $orderBy)
                ->get();
            return view('admin.customer.index', compact('customers', 'param'));
        }

        public function detail(Request $request, $id)
        {
            $customer = User::where('id', $id)->first();
            $myOrders = Order::where('user_id', $id)->get();
            $totalAmount = 0;
            if (count($myOrders) > 0) {
                foreach ($myOrders as $order) {
                    $totalAmount += $order->total_price;
                }
            }
            return view('admin.customer.detail', compact(
                'customer', 'myOrders', 'totalAmount'
            ));
        }
}