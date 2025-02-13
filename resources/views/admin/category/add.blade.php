@extends('admin.master')

@section('content')
    <div class="content-wrapper">
        <div class="col-md-12">
            <h1>Add new category</h1>
        </div>
        <div class="col-md-4">
            @include('admin.layouts.errors')
            <form action="{{ url('/admin/categories/store') }}" method="post">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <div class="form-group">
                    <label for="category_name">Category name (<span class="text-danger">*</span>)</label>
                    <input type="text" require class="form-control" id="category_name" name="name" placeholder="...">
                </div>
                <div class="form-group float-right">
                    <input type="submit" value="Store" class="btn btn-primary">
                </div>
            </form>
        </div>
    </div>
@endsection