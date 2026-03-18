<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <div class="max-w-6xl mx-auto p-4">
        <h1 class="text-2xl font-bold mb-6 text-center">Products</h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            
            @foreach($products as $product)
                <div class="bg-white rounded-lg shadow p-4">
                    
                    <!-- Product Image -->
                    <img 
                        src="{{ $product['thumbnail'] }}" 
                        alt="{{ $product['title'] }}" 
                        class="h-40 w-full object-contain mb-4"
                    >

                    <!-- Product Title -->
                    <h2 class="text-lg font-semibold mb-2">
                        {{ $product['title'] }}
                    </h2>

                    <!-- Price -->
                    <p class="text-green-600 font-bold mb-2">
                        ${{ $product['price'] }}
                    </p>

                    <!-- Description -->
                    <p class="text-sm text-gray-600 mb-3">
                        {{ Str::limit($product['description'], 80) }}
                    </p>

                    <!-- Button -->
                    <button class="w-full bg-black text-white py-2 rounded hover:bg-gray-800">
                        View Details
                    </button>

                </div>
            @endforeach

        </div>
    </div>

</body>
</html>