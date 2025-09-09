@extends('welcome')

@section('content')
    <div class="flex-1 p-6 bg-gray-100 overflow-x-auto">
        <div class="mb-6">
            <a href="{{ route('categories.create') }}"
                class=" bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg text-lg inline-block text-center shadow-md transition-all duration-200">
                Add Category
            </a>
        </div>
        <table class="min-w-full bg-white border border-gray-200">
            <thead>
                <tr class="bg-gray-100 text-gray-700">
                    <th class="py-2 px-4 border-b ">#</th>
                    <th class="py-2 px-4 border-b">Name</th>
                    <th class="py-2 px-4 border-b">Description</th>
                    <th class="py-2 px-4 border-b">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td class="py-2 px-4 border-b text-center">{{ $loop->iteration }}</td>
                        <td class="py-2 px-4 border-b text-center">{{ $category->name }}</td>
                        <td class="py-2 px-4 border-b text-center">{{ $category->description }}</td>
                        <td class="py-2 px-4 border-b flex space-x-2 justify-center">
                            <a href="{{ route('categories.edit', $category->id) }}"
                                class="text-blue-600 hover:text-blue-800 font-semibold">Edit</a>
                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this category?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-2 px-4 text-center text-gray-500">No categories found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
@endsection
