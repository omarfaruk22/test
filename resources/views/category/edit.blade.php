@extends('welcome')
@section('content')
    <!-- Main content / Category Form -->
    <div class="flex-1 p-6 bg-gray-100">
        <div class="max-w-lg mx-auto bg-white p-6 rounded shadow">


            <form action="{{ route('categories.update', $catedit->id) }}" method="POST">
                @csrf
                @method('PUT')
                <!-- Category Name -->
                <div class="mb-4">
                    <label for="name" class="block text-gray-700 font-semibold mb-2">Category Name</label>
                    <input type="text" name="name" id="name" value="{{ $catedit->name }}"
                        class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Enter category name">
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <label for="description" class="block text-gray-700 font-semibold mb-2">Description</label>
                    <textarea name="description" id="description" rows="4"
                        class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Enter description">{!! $catedit->description !!}</textarea>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">
                    Update Category
                </button>
            </form>
        </div>
    </div>
@endsection
