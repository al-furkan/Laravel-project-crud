<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laravel Products CRUD</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

<div class="max-w-5xl mx-auto bg-white shadow-md rounded-lg p-6">
    <h1 class="text-2xl font-bold mb-6 text-blue-600">Product Dashboard</h1>

    <!-- Success Message -->
    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Add Product Button -->
    <button onclick="document.getElementById('addForm').classList.toggle('hidden')"
            class="mb-4 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
        + Add Product
    </button>

    <!-- Add Product Form -->
    <form id="addForm" action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data"
          class="hidden bg-gray-50 border p-4 rounded mb-6">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <input type="text" name="productName" placeholder="Product Name"
                   class="border p-2 rounded w-full" required>
            <textarea name="description" placeholder="Description"
                      class="border p-2 rounded w-full"></textarea>
            <input type="file" name="productImage" class="border p-2 rounded w-full">
        </div>
        <button type="submit"
                class="mt-4 bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
            Save Product
        </button>
    </form>

    <!-- Products Table -->
    <table class="w-full border-collapse border border-gray-300">
        <thead>
            <tr class="bg-gray-200 text-left">
                <th class="border p-2">ID</th>
                <th class="border p-2">Image</th>
                <th class="border p-2">Name</th>
                <th class="border p-2">Description</th>
                <th class="border p-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
                <tr>
                    <td class="border p-2">{{ $product->id }}</td>
                    <td class="border p-2">
                        @if($product->productImage)
                            <img src="{{ asset('storage/'.$product->productImage) }}" alt="Product Image" class="h-12">
                        @endif
                    </td>
                    <td class="border p-2">{{ $product->productName }}</td>
                    <td class="border p-2">{{ $product->description }}</td>
                    <td class="border p-2 flex space-x-2">

                        <!-- Update Form -->
                        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="flex space-x-2">
                            @csrf
                            @method('PUT')
                            <input type="text" name="productName" value="{{ $product->productName }}" class="border p-1 rounded w-24">
                            <input type="text" name="description" value="{{ $product->description }}" class="border p-1 rounded w-32">
                            <input type="file" name="productImage" class="border p-1 rounded w-32">
                            <button class="bg-green-500 text-white px-2 py-1 rounded hover:bg-green-600">Update</button>
                        </form>

                        <!-- Delete Form -->
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600">Delete</button>
                        </form>

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

</body>
</html>
