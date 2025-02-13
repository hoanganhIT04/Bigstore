@extends('admin.master')

@section('content')
    <style>
        .table-list-prod {
            height: 500px;
            overflow: auto;
        }
    </style>
    <div class="content-wrapper row">
        <div class="col-md-4">
            <h1>Edit category</h1>
            @include('admin.layouts.errors')
            <form action="{{ url('/admin/categories/update/' . $category->id) }}" method="post">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <div class="form-group">
                    <label for="category_name">Category name (<span class="text-danger">*</span>)</label>
                    <input type="text" require class="form-control" id="category_name" name="name" value="{{ $category->name }}">
                </div>
                <div class="form-group">
                    <label for="sort">Sort (<span class="text-danger">*</span>)</label>
                    <input type="text" require class="form-control" id="sort" name="sort" value="{{ $category->sort }}">
                </div>
                <div class="form-group">
                    <label for="description">Description (<span class="text-danger">*</span>)</label>
                    <textarea name="description" class="form-control" id="description" cols="30" rows="10">{{ $category->description }}</textarea>
                </div>
                <div class="form-group float-right">
                    <input type="submit" value="Update" class="btn btn-primary">
                </div>
            </form>
        </div>
        <div class="col-md-8">
            <h1>List product</h1>
            <a href="{{ url('/admin/product/create') }}" class="btn btn-primary float-right">Add new</a>
            <div class="table-list-prod col-md-12">
                <table class="table table-bordered table-hover">
                    <thead>
                        <th>
                            <td>Name</td>
                            <td>Info</td>
                            <td>Action</td>
                        </th    >
                    </thead>
                    <tbody>
                        @if(count($products) > 0)
                        @foreach ($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->info }}</td>
                            <td style="display:flex">
                                <a href="{{ url('/admin/product/edit/' . $product->id) }}" class="btn btn-primary">Edit</a>
                                &nbsp;
                                <a href="{{ url('/admin/product/delete/' . $product->id) }}" class="btn btn-danger">Delete</a>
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
