<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\Registered;

class AuthController extends Controller
{
    /**
     * Controller function render login view
     * 
     * @param none
     * @return view
     */
    //
    public function login() 
    {
        return view('auth.login');
    }

    public function doLogin(Request $request) 
    {
        $param = $request->all();
        $checkLogin = Auth::attempt([
            'email'=> $param['email'], 
            'password' => $param['password'] 
        ]);
        if ($checkLogin) {
            if (Auth::user()->status == 0) {
                Auth::logout();
                return redirect('/login');
            }
            // Check role for admin
            $role = Auth::user()->role;
            if ($role == 1) {
                // role = 1 is admin
                return redirect('/admin/dashboard');
            }
            // role = 2 is customers
            return redirect('/');
        } else {
            return redirect('/login');
        }
    }
    public function register ()
    {
        return view('auth.register');
    }

    public function postRegister(Request $request)
    {
        $param = $request->all();
        if ($param['password'] != $param['re_password']) {
            return redirect('/register');
        }
        // Check email already exit's
        $checkEmail = User::where('email', $param['email'])->get();
        if (count($checkEmail) > 0) {
            return redirect('/register');
        }
        // Save to database
        $user = new User();
        $user->email = $param['email'];
        $user->name = $param['username'];
        $user->password = Hash::make($param['password']);
        $user->role = 0;
        $user->status = 0;
        $user->avatar = null;
        $user->phone = "";
        $user->address = null;
        try {
            // Save data
            $user->save();
            $param['hash_id'] = md5($user->id);
            //Send email to user
            Mail::to($param['email'])->send(new Registered($param));
        } catch (\Exception $exception) {
            dd($exception);
        }
        //Redirect to login page
        return redirect('/login');
    }

    /**
     * Auth controller method check hash id and update status for user
     * @param request
     * @return string $md5
     */
    public function authProcess(Request $request, $md5)
    {
        // Check md5 and hash id
        $users = User::select('id', 'status')->get();
        foreach ($users as $user) {
            $hashId = md5($user->id);
            if ($md5 == $hashId) {
                // Update status for user
                $user = User::find($user->id);
                $user->status = 1;
                $user->update();
                break;
            } 
        }
        return redirect('/login');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('login');
    }
}
