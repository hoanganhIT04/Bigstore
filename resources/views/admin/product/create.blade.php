@extends('admin.master')

@section('content')
    <div class="content-wrapper">
        <form action="{{ url('/admin/product/store') }}" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <div class="col-md-12">
                <h1>Creater new product</h1>
            </div>
            <div class="col-md-5">
                <div class="form-group">
                    <label for="name">Product name</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="...">
                </div>
                <div class="form-group">
                    <label for="name">Product info</label>
                    <textarea name="info" id="info" cols="30" rows="5" class="form-control"></textarea>
                </div>
                <div class="form-group">
                    <label for="name">Product description</label>
                    <textarea name="description" id="description" class="form-control" cols="30" rows="5" class="form-control"></textarea>
                </div>
                <div class="form-group">
                    <label for="sort">Sort</label>
                    <input type="number" id="sort" name="sort" class="form-control" value="1">
                </div>
                <div class="form-group">
                    <label for="qty">Product quantity</label>
                    <input type="number" id="qty" name="qty" class="form-control" value="1">
                </div>
                <div class="form-group">
                    <label for="price">Price</label>
                    <input type="number" id="price" name="price" class="form-control" value="1">
                </div>
                <div class="form-group">
                    <label for="discount">Discount</label>
                    <input type="number" id="discount" name="discount" class="form-control" value="0">
                </div>
                <div class="form-group">
                    <label for="category">Category</label>
                    <select name="category" class="form-control" id="category">
                        <option value="">-----------</option>
                        @if (count($category) > 0)
                            @foreach($category as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="form-group">
                    <label for="special_offer">Special offer</label>
                    <select name="special_offer" class="form-control" id="special_offer">
                        <option value="0">-----------</option>
                        <option value="1">Special offer</option>
                    </select>
                </div>
                <div class="form-group">
                    <input type="submit" class="btn btn-primary" value="Add new">
                </div>
            </div>
            <div class="col-md-6"></div>
        </form>        
    </div>
@endsection