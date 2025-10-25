@extends('layouts.app')

@section('title', 'Edit Product')
@push('styles')

    <style>
        body {
            background-color: #f5f6fa;
            font-family: Arial, sans-serif;
        }

        .edit-card {
            max-width: 600px;
            margin: 50px auto;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .form-label {
            font-weight: bold;
        }

        select.form-select {
            margin-bottom: 20px;
        }

        img.rounded {
            max-width: 150px;
            height: auto;
        }
    </style>
    @endpush

@section('content')

    <div class="container">
        <div class="edit-card">
            <h3 class="mb-4 text-center">Edit Product</h3>

            <form action="{{ route('update', $data->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <!-- Name -->
                <div class="mb-3">
                    <label for="name" class="form-label">Product Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ $data->name }}" required>
                </div>
                <!-- Price -->
                <div class="mb-3">
                    <label for="titel" class="form-label">Price</label>
                    <input type="number" name="titel" id="titel" class="form-control" value="{{ $data->titel }}"
                        required>
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label for="body" class="form-label">Description</label>
                    <textarea name="body" id="body" rows="4" class="form-control" required>{{ $data->body }}</textarea>
                </div>

                <!-- Image -->
                <div class="mb-3">
                    <label for="image" class="form-label">Product Image</label>
                    <input type="file" name="image" id="image" class="form-control">

                    @if($data->image)
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $data->image) }}" alt="Product Image" width="120"
                                class="rounded">
                        </div>
                    @endif
                </div>

                <!-- Actions -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('index') }}" class="btn btn-secondary">Back</a>
                    <button type="submit" class="btn btn-success">Update</button>
                </div>
            </form>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@endsection