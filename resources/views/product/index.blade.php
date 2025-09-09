@extends('welcome')

@section('content')
    <div class="flex-1 p-6 bg-gray-100 overflow-x-auto">
        <div class="mb-6">
            <a href="{{ route('products.create') }}"
                class=" bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg text-lg inline-block text-center shadow-md transition-all duration-200">
                Add Product
            </a>
        </div>
        <table class="min-w-full bg-white border border-gray-200">
            <thead>
                <tr class="bg-gray-100 text-gray-700">
                    <th class="py-2 px-4 border-b ">#</th>
                    <th class="py-2 px-4 border-b">Product Name</th>
                    <th class="py-2 px-4 border-b">Description</th>
                    <th class="py-2 px-4 border-b">Price</th>
                    <th class="py-2 px-4 border-b">Category</th>
                    <th class="py-2 px-4 border-b">Status</th>
                    <th class="py-2 px-4 border-b">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr class="hover:bg-gray-50">
                        <td class="py-2 px-4 border-b text-center">{{ $loop->iteration }}</td>
                        <td class="py-2 px-4 border-b text-center">{{ $product->name }}</td>
                        <td class="py-2 px-4 border-b text-center">{{ $product->description }}</td>
                        <td class="py-2 px-4 border-b text-center">${{ $product->price }}</td>
                        <td class="py-2 px-4 border-b text-center">
                            {{ $product->categories->pluck('name')->join(', ') }}
                        </td>
                        <td class="py-2 px-4 border-b  text-center">
                            @if ($product->status == 1)
                                <span class="text-green-600 font-semibold">Active</span>
                            @else
                                <span class="text-red-600 font-semibold">Inactive</span>
                            @endif
                        </td>
                        <td class="py-2 px-4 border-b flex space-x-2 justify-center">
                            <a href="{{ route('products.edit', $product->id) }}"
                                class="text-blue-600 hover:text-blue-800 font-semibold mr-4">Edit</a>
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline-block"
                                onsubmit="return confirm('Are you sure you want to delete this product?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>
@endsection
