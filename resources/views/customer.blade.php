<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
</head>
<body>

    <h2>Add Product</h2>

    @if(session('success'))
        <p style="color: green">
            {{ session('success') }}
        </p>
    @endif

    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <div>
            <label>Product Name</label>
            <input type="text" name="name">
        </div>

        <br>

        <div>
            <label>Price</label>
            <input type="number" name="price">
        </div>

        <br>

        <div>
            <label>Quantity</label>
            <input type="number" name="qty">
        </div>

        <br>

        <div>
            <label>Category</label>

            <select name="category_id">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <button type="submit">
            Save Product
        </button>

    </form>

</body>
</html>