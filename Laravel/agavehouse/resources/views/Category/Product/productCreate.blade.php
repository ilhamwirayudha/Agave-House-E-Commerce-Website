@include('Layout.header')

<div class="container my-5">
    <h1 class="mb-4">Add New Product</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="name_product" class="form-label">Product Name</label>
            <input type="text" class="form-control @error('name_product') is-invalid @enderror" id="name_product"
                name="name_product" required>
            @error('name_product')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="price_product" class="form-label">Price</label>
            <input type="number" step="0.01" class="form-control @error('price_product') is-invalid @enderror"
                id="price_product" name="price_product" required>
            @error('price_product')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description_product_cart" class="form-label">Description</label>
            <textarea class="form-control @error('description_product_cart') is-invalid @enderror" id="description_product_cart"
                name="description_product_cart" rows="3"></textarea>
            @error('description_product_cart')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description_product_cart" class="form-label">Detail Description</label>
            <textarea class="form-control @error('description_product_detail') is-invalid @enderror" id="description_product_detail"
                name="description_product_detail" rows="3"></textarea>
            @error('description_product_detail')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="manufacture_date_product" class="form-label">Manufacture Date</label>
            <input type="date" class="form-control @error('manufacture_date_product') is-invalid @enderror"
                id="manufacture_date_product" name="manufacture_date_product" max="{{ date('Y-m-d') }}" required>

            @error('manufacture_date_product')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Product Image</label>
            <input type="file" class="form-control @error('image') is-invalid @enderror" id="image"
                name="image">
            @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">
            <i class="fas fa-plus"></i> Add Product
        </button>
    </form>
</div>

@include('Layout.footer')
