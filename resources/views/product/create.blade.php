@extends('welcome')
@push('CSS')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush
@section('content')
    <!-- Main content / Category Form -->
    <div class="flex-1 p-6 bg-gray-100">
        <div class="max-w-lg mx-auto bg-white p-6 rounded shadow">


            <form action="{{ route('products.store') }}" method="POST">
                @csrf
                <input type="text" name="name" placeholder="Product Name" class="border p-2 rounded w-full mb-4">
                <textarea name="description" placeholder="Description" class="border p-2 rounded w-full mb-4"></textarea>
                <input type="number" name="price" placeholder="Price" class="border p-2 rounded w-full mb-4">

                <div class="mb-6">
                    <select name="categories[]" multiple class="select2 border p-2 rounded w-full"
                        style="padding-top: 0.6rem; padding-bottom: 0.6rem;">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <select name="status" class="border p-2 rounded w-full mb-4">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>

                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded w-full">
                    Add Product
                </button>
            </form>
        </div>
    </div>
@endsection
@push('JS')
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.select2').select2({
                placeholder: "Select categories",
                width: '100%'
            });
        });
    </script>
@endpush
