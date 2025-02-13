@extends('admin.master')

@section('content')
    <div class="content-wrapper">
        <div class="row">
           <div class="col-md-3">
                <img src="" id="avatar" alt="">
                <h4>Customer Name: <strong>{{ $customer->name }}</strong></h4>
                <br>
                <h4>Email: <strong>{{ $customer->email }}</strong></h4>
                <br>
                <h4>Phone: <strong>{{ $customer->phone }}</strong></h4>
                <br>
                <h4>Adress: <strong>{{ $customer->address }}</strong></h4>
                <br>
                <h4>Status:
                    @if ($customer->status == 0)
                        DeActive
                    @else
                        Active 
                    @endif
                </h4>
                <br>
                <h4>Total amout: <strong>{{ $totalAmount }}</strong></h4>
                <br>
                <h4>Total orders: <strong>{{ count($myOrders) }}</strong></h4>
           </div>
        </div>
    </div>
@endsection