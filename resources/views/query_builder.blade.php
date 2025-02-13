<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="1">
        <thead>
            <td>#</td>
            <td>Name</td>
            <td>Sort</td>
            <td>Description</td>
            <td>Action</td>
        </thead>
        <tbody>
            @foreach($categories as $category)
            <form action="{{ url('/query-builder/update/' . $category->id) }}" method="post" enctype="multipart/form-data">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <tr>
                <td>{{ $category->id }}</td>
                <td>
                    <input type="text" name="name" value="{{ $category->name }}">
                </td>
                <td>
                    <input type="number" name="sort" value="{{ $category->sort }}">
                </td>
                <td>
                    <textarea name="description" id="" cols="30" rows="2">
                        {{ $category->description }}
                    </textarea>
                </td>
                <td>
                    <button type="submit">Update</button> | <a href="{{ url('/query-builder/delete/' . $category->id) }}">Delete</a>
                </td>
            </tr>
            </form>
            @endforeach
        </tbody>
    </table>
    <hr>
    <h1>List porduct</h1>
    <form action="{{ url('/query-builder') }}" method="get">
        <input type="hidden" name="_token" value="{{ csrf_token() }}">
        <!-- Ma san pham, ten, so luong, ten danh muc -->
        <input type="text" name="id" placeholder="Id of product">
        <input type="text" name="name" placeholder="Product name">
        <input type="text" name="qty" placeholder="Quantity">
        <input type="text" name="category_name" placeholder="Category name">
        <button type="submit">Search</button>
        <input type="submit" name="sort" value="ASC">
        <input type="submit" name="sort" value="DESC">
    </form>
    
    <table border="1">
        <thead>
            <tr>
                <td>#</td>
                <td>Product name</td>
                <td>Quantity</td>
                <td>Sort</td>
                <td>Description</td>
                <td>Category name</td>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->qty }}</td>
                <td>{{ $product->sort }}</td>
                <td>{{ $product->description }}</td>
                <td>{{ $product->category_name }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <hr>
    <h1>List Product using Eloquent</h1>
    <table border="1">
        <thead>
            <tr>
                <td>#</td>
                <td>id</td>
                <td>name</td>
                <td>Category name</td>
            </tr>
        </thead>
        <tbody>
            @foreach($eloquentProducts as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->qty }}</td>
                <td>{{ $product->category_name }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <hr>
    <h1>Lien ket 1-1</h1>
    <table border="1">
        <tr>
            <td>{{ $firstProduct->id }}</td>
            <td>{{ $firstProduct->name }}</td>
            <td>{{ $firstProduct->qty }}</td>
            <td>{{ $firstProduct->category->name }}</td>
        </tr>
    </table>
    <hr>
    <h1>Lien ke 1-n</h1>
    <table border="1">
        <thead>
            <tr>
                <td>#</td>
                <td>Category name</td>
                <td>List Product</td>
            </tr>
        </thead>
        <tbody>
            @foreach($relationCategory as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>{{ $category->name }}</td>
                <td>
                    <?php $listProductName = ''; $i = 1; ?>
                    @foreach($category->products as $product)
                        @if ($i == count($category->products))
                        <?php $listProductName .= $product->name; ?>
                        @else 
                        <?php $listProductName .= $product->name . ', '; $i++; ?>
                        @endif
                    @endforeach
                    {{ $listProductName }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <hr>
    <h1>Submit a file</h1>
    <form action="{{ url('/upload-file') }}" method="post" enctype="multipart/form-data">
        <input type="hidden" name="_token" value="{{ csrf_token() }}">
        <label for="file">Chon file o day!</label>
        <input type="file" name="file">
        <button type="submit">Gui file</button>
    </form>
</body>
</html>