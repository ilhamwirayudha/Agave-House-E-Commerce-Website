@include('Layout.header')
<div class="container-fluid" style="min-width:100%; margin:0 auto;">
    @yield('content')
</div>

@section('content')
    <div class="container mx-auto p-6 bg-gray-100 min-h-screen">
        <a href="{{ route('products') }}" class="text-blue-600 hover:underline mb-4 inline-block">← Back to
            Products</a>

        <div class="bg-white rounded-lg shadow p-6 max-w-3xl mx-auto">
            <h1 class="text-3xl font-bold mb-4">Agave House - {{ $product->name }}</h1>

            <div class="flex flex-col md:flex-row gap-6">
                <div class="flex-shrink-0 bg-green-100 rounded p-4 flex items-center justify-center">
                    <img src="${imageSrc}" alt="${name}" class="w-full h-full object-contain rounded-lg" />
                </div>

                <div>
                    <p class="mb-4 text-gray-700">{{ $product->description ?? 'No description available.' }}</p>
                    <p class="text-2xl font-semibold text-green-700 mb-6">Rp
                        {{ number_format($product->price, 0, ',', '.') }}</p>

                    <a href="{{ route('productEdit', $product->id) }}"
                        class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Edit Product</a>
                </div>

                <div class="mt-6 md:mt-0">
                    <h2 class="text-xl font-semibold mb-2">Upload New Image</h2>
                    <form action="{{ route('products.uploadImage', $product->id) }}" method="POST"
                        enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <input type="file" name="image" id="image" accept="image/*"
                            class="w-full border rounded px-3 py-2" />
                        <img id="imagePreview" src="" alt="Image preview"
                            class="mt-2 rounded border border-gray-300 hidden max-h-48" />
                        <button type="submit" class="bg-green-700 text-white px-4 py-2 rounded hover:bg-green-600">Upload
                            Image</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
