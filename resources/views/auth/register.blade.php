@extends('clients.master')
@section('content')
    <!-- Begin login -->
    <div id="login" class="col-md-12">
        <div class="container">
            <div class="row">
                <div class="col-md-4"></div>
                <div class="col-md-4" id="login-section">
                    <h1 class="text-success text-center">Register</h1>
                    <form action="{{ url('register') }}" method="post" id="form-register" novalidate="novalidate">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <div class="form-group">
                        <i class="fa fa-user form-icon" id="icon-username"></i>
                        <input type="text" name="username" id="txt-register-username" class="form-control padding-left-30" placeholder="Username">
                    </div>
                    <br>
                    <div class="form-group">
                        <i class="fa fa-envelope form-icon" id="icon-email"></i>
                        <input type="text" name="email" id="txt-register-email" class="form-control padding-left-30" placeholder="Email">
                    </div>
                    <br>
                    <div class="form-group">
                        <i class="fa fa-lock form-icon" id="icon-password"></i>
                        <input type="password" name="password" id="txt_register_password" class="form-control padding-left-30" placeholder="Password">
                    </div>
                    <br>
                    <div class="form-group">
                        <i class="fa fa-lock form-icon" id="icon-password"></i>
                        <input type="password" name="re_password" id="txt-register-re-password" class="form-control padding-left-30" placeholder="Re password">
                    </div>
                    <br>
                    <button class="btn btn-warning">Submit</button>
                    </form>
                </div>
            </div>
        </div>  
    </div>
    <!-- End login -->
@endsection