@include('Layout.header')

<div class="container my-5">
    <h1>Edit Product</h1>
    <form action="{{ route('products.update', $product->id_product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name_product" class="form-label">Product Name</label>
            <input type="text" class="form-control" id="name_product" name="name_product"
                value="{{ old('name_product', $product->name_product) }}" required>
        </div>

        <div class="mb-3">
            <label for="price_product" class="form-label">Price</label>
            <input type="number" step="0.01" class="form-control" id="price_product" name="price_product"
                value="{{ old('price_product', $product->price_product) }}" required>
        </div>

        <div class="mb-3">
            <label for="description_product_cart" class="form-label">Description</label>
            <textarea class="form-control" id="description_product_cart" name="description_product_cart" rows="3">{{ old('description_product_cart', $product->description_product_cart) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Product Image</label>
            <input type="file" class="form-control" id="image" name="image">
            @if ($product->image_product)
                <div class="mt-2">
                    <img src="{{ asset('Photos/' . $product->image_product) }}" alt="Current Product Image"
                        style="max-height: 150px;">
                </div>
            @endif
        </div>

        <button type="submit" class="btn btn-primary">Update Product</button>
    </form>
</div>

@include('Layout.footer')
