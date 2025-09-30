<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Products CRUD</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

  <div class="max-w-4xl mx-auto bg-white shadow-md rounded-lg p-6">
    <h1 class="text-2xl font-bold mb-4 text-blue-600">Product Management</h1>

    <!-- Add Product Form -->
    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="mb-6">
      @csrf
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <input type="text" name="productName" placeholder="Product Name"
               class="border p-2 rounded w-full" required>
        <input type="text" name="description" placeholder="Description"
               class="border p-2 rounded w-full">
        <input type="file" name="productImage" class="border p-2 rounded w-full">
      </div>
      <button type="submit"
              class="mt-4 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
        Add Product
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
              <!-- Update -->
              <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="flex space-x-2">
                @csrf
                @method('PUT')
                <input type="text" name="productName" value="{{ $product->productName }}" class="border p-1 rounded">
                <input type="text" name="description" value="{{ $product->description }}" class="border p-1 rounded">
                <input type="file" name="productImage" class="border p-1 rounded">
                <button class="bg-green-500 text-white px-2 py-1 rounded hover:bg-green-600">Update</button>
              </form>
              <!-- Delete -->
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
