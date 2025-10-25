@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
    <div class="container mt-5">
        <h2 class="mb-4">Add New Product</h2>

        <form action="{{ route('store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Product Name -->
            <div class="mb-3">
                <label for="name" class="form-label">Product Name</label>
                <input type="text" id="name" name="name" class="form-control" placeholder="Enter product name" required>
            </div>
            
            <select id="category_id" name="category_id" class="form-select" required>
                <option value="" disabled selected>Select a category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>


            <!-- Product Price / Title -->
            <div class="mb-3">
                <label for="titel" class="form-label">Price</label>
                <input type="number" id="titel" name="titel" class="form-control" placeholder="Enter product price"
                    required>
            </div>

            <!-- Product Description -->
            <div class="mb-3">
                <label for="body" class="form-label">Description</label>
                <textarea id="body" name="body" rows="5" class="form-control" placeholder="Write product description..."
                    required></textarea>
            </div>

            <!-- Product Image -->
            <div class="mb-3">
                <label for="image" class="form-label">Product Image</label>
                <input type="file" id="image" name="image" class="form-control">
            </div>

            <!-- Actions -->
            <button type="submit" class="btn btn-success">Save Product</button>
            <a href="{{ route('index') }}" class="btn btn-secondary">Cancel</a>
        </form>

    </div>

@endsection