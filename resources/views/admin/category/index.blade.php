@extends('admin.master')

@section('content')
    <div class="content-wrapper">
        <div class="col-md-12">
            <div class="col-md-12">
                <h1>Categories</h1>
                <a href="{{ url('/admin/categories/add') }}" class="btn btn-primary float-right">
                    Add new
                </a>
            </div>
            <table class="table table-bordered table-hover">
                <thead>
                    <th>
                        <td>Name</td>
                        <td>Action</td>
                    </th>
                </thead>
                <tbody>
                    @if (count($categories) > 0)
                        @foreach ($categories as $category)
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td>{{ $category->name }}</td>
                            <td>
                                <a href="{{ url('/admin/categories/edit/' . $category->id) }}" class="btn btn-warning">
                                    Edit 
                                </a>
                                <a href="{{ url('/admin/categories/delete/' . $category->id) }}" class="btn btn-danger">
                                    Delete 
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    @else
                    <p class="text-danger">Data not found</p>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@endsection