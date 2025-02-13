@extends('admin.master')

@section('content')
    <div class="content-wrapper">
        <div class="col-md-12">
            <div class="col-md-12">
                <h1>Customers</h1>
            </div>
            <div class="col-md-12">
                <form action="{{url('/admin/customers/') }}" method="GET">
                    <input type="hidden" name="_token" value="{{csrf_token() }}">
                    <div class="col-md-3">
                        <input type="text" class="form-control" id="username" name="name" @if(isset($param['name'])) value="{{ $param['name'] }}" @endif placeholder="Username">
                    </div>
                    <div class="col-md-3">
                        <input type="email" class="form-control" id="email" name="email" @if(isset($param['email'])) value="{{ $param['email'] }}" @endif placeholder="Example@gmail.com">
                    </div>
                    <div class="col-md-3">
                        <select name="sort" class="form-control" id="">
                            <option value="DESC">DESC</option>
                            <option value="ASC">ASC</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submid" class="btn btn-primary">Search</button>
                    </div>
                </form>
            </div>
            <div class="col-md-12">
                <table class="table table-bordered table-hover">
                    <thead>
                        <th>
                            <td>Name</td>
                            <td>Email</td>
                            <td>Action</td>
                        </th>
                    </thead>
                    <tbody>
                        @if (count($customers) > 0)
                        @foreach ($customers as $customer)
                        <tr>
                            <td>{{ $customer->id }}</td>
                            <td>{{ $customer->name }}</td>
                            <td>{{ $customer->email }}</td>
                            <td>
                                <a class="btn btn-primary" href="{{ url('admin/customers/detail/' . $customer->id)}}">
                                    Detail
                                </a>
                            </td>
                        </tr>
                        @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection