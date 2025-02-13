@extends('clients.master')
@section('content')
    <!-- Begin login -->
    <div id="login" class="col-md-12">
            <div class="container">
                <div class="row">
                    <div class="col-md-4"></div>
                    <div class="col-md-4" id="login-section">
                        
                        <h1 class="text-success text-center">Login</h1>
                        <form action="{{ url('/login') }}" method="post" id="form-login">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <div class="form-group">
                                <i class="fa fa-envelope form-icon" id="icon-email"></i>
                                <input type="text" name="email" id="txt-login-email" class="form-control padding-left-30" placeholder="Email">
                            </div>
                            <br>
                            <div class="form-group">
                                <i class="fa fa-lock form-icon" id="icon-password"></i>
                                <input type="password" name="password" id="txt-login-password" class="form-control padding-left-30" placeholder="Password">
                            </div>
                            <br>
                            <button class="btn btn-warning">Login</button>
                            <br><br>
                            <a href="#" class="txt-forgot-password text-success">Forgot password</a>
                            <a href="{{ url('/register') }}" class="f-right txt-register text-success">Register</a>
                        </form> 
                    </div>
                </div>
            </div>  
        </div>
        <!-- End login -->
@endsection