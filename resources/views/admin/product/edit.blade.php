@extends('admin.master')

@section('content')
<style>
    .hidden {
        display: none;
    }
    #area_add_image {
        border: 2px solid black;
        height: 200px;
        border-radius: 5px;
        text-align: center;
    }
    #icon_plus {
        font-size: 50px;
        margin-top: 80px;
    }
    .image_item {
        height: 200px;
        border-radius: 5px;
        position: relative;
    }
    .image_item img {
        width: 100%;
        height: 200px;
    }
    .icon_remove_image {
        position: absolute;
        top: 5px;
        right: 15px;
        color: grey;
    }
</style>
    <div class="content-wrapper">
        <form action="{{ url('/admin/product/update/' . $product->id) }}" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <div class="col-md-12">
                <h1>Creater new product</h1>
            </div>
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name">Product name</label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ $product->name }}" placeholder="...">
                        </div>
                        <div class="form-group">
                            <label for="name">Product info</label>
                            <textarea name="info" id="info" cols="30" rows="5" class="form-control">{{ $product->info }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="name">Product description</label>
                            <textarea name="description" id="description" class="form-control" cols="30" rows="5" class="form-control">{{ $product->description }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="sort">Sort</label>
                            <input type="number" id="sort" name="sort" class="form-control" value="{{ $product->sort }}">
                        </div>
                        <div class="form-group">
                            <label for="qty">Product quantity</label>
                            <input type="number" id="qty" name="qty" class="form-control" value="{{ $product->qty }}">
                        </div>
                        <div class="form-group">
                            <label for="price">Price</label>
                            <input type="number" id="price" name="price" class="form-control" value="{{ $product->price }}">
                        </div>
                        <div class="form-group">
                            <label for="discount">Discount</label>
                            <input type="number" id="discount" name="discount" class="form-control" value="{{ $product->discount }}">
                        </div>
                        <div class="form-group">
                            <label for="category">Category</label>
                            <select name="category" class="form-control" id="category">
                                <option value="">-----------</option>
                                @if (count($category) > 0)
                                    @foreach($category as $item)
                                        <option @if ($product->category_id == $item->id) selected @endif value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="special_offer">Special offer</label>
                            <select name="special_offer" class="form-control" id="special_offer">
                                <option value="0">-----------</option>
                                <option @if ($product->special_offer == 1) selected @endif value="1">Special offer</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <input type="submit" class="btn btn-primary" value="Update">
                        </div>
                    </div>
                    <div class="col-md-6">
                    <strong>Social Links</strong>
                    <div class="col-md-12">
                        <div class="form-group">
                            <input type="text" name="facebook" class="form-control" placeholder="Facebook" value="@if(!is_null($socialLink) && !is_null($socialLink['facebook'])) {{ $socialLink['facebook'] }} @endif"> 
                        </div>
                        <div class="form-group">
                            <input type="text" name="x" class="form-control" placeholder="X" value="@if(!is_null($socialLink) && !is_null($socialLink['x'])) {{ $socialLink['x'] }} @endif"> 
                        </div>
                        <div class="form-group">
                            <input type="text" name="google_plus" class="form-control" placeholder="Google Plus" value="@if(!is_null($socialLink) && !is_null($socialLink['google_plus'])) {{ $socialLink['google_plus'] }} @endif"> 
                        </div>
                        <div class="form-group">
                            <input type="text" name="linkin" class="form-control" placeholder="Linkin" value="@if(!is_null($socialLink) && !is_null($socialLink['linkin'])) {{ $socialLink['linkin'] }} @endif"> 
                        </div>
                    </div>
        </form>
        <div class="col-md-12">
            <strong>Product Income</strong>
            <form action="{{ url('/admin/product/' . $product->id . '/add/income') }}" method="post">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <table class="table table-bordered table-hover">
                    <thead>
                        <th>
                            <td>Date</td>
                            <td>Qty</td>
                            <td>Cost</td>
                            <td>Per(%)</td>
                            <td>Action</td>
                        </th>
                    </thead>
                    <tbody>
                        <tr>
                            <td>+</td>
                            <td><input class="form-control" type="date" name="date" placeholder="YYYY-MM-DD"></td>
                            <td><input class="form-control" type="number" name="qty" placeholder="1"></td>
                            <td><input class="form-control" type="number" name="cost" placeholder="1"></td>
                            <td><input class="form-control" type="number" name="per" placeholder="1"></td>
                            <td><button type="submit" class="btn btn-primary" >Add</button></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>Date</td>
                            <td>Qty</td>
                            <td>Cost</td>
                            <td>Per(%)</td>
                            <td>Action</td>
                        </tr>
                    </tbody>
                </table>
            </form>
        </div>
        <div class="col-md-12 row">
            @if(count($images) > 0)
            @foreach ($images as $image)
            <div class="col-md-4 image_item">
                <img src="{{ asset('product_images/' . $image->image) }}" alt="">
                <a href="{{ url('/admin/product/remove-image/' . $image->id) }}">
                    <i class="fa fa-trash icon_remove_image"></i>
                </a>
            </div>
            @endforeach
            @endif
            <div class="col-md-4" id="area_add_image">
                <form action="{{ url('/admin/product/add-image/' . $product->id) }}" id="form-choose-image" enctype="multipart/form-data" method="post">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <label for="choose_image" title="Choose an image"><i id="icon_plus" class="fa fa-plus"></i></label>
                    <input type="file" name="image" value="" id="choose_image" class="hidden">
                </form>
            </div>
        </div>
    </div>
    </div>
</div>  
</div>
@endsection

@section('custom-js')
<script>
    $('#choose_image').on('change', function () {
        $('#form-choose-image').submit();
    });
</script>

@endsection