@extends('layouts.app')

@section('title', 'All Products')

@push('styles')
    <style>
        .carousel-item img {
            height: 400px;
            object-fit: cover;
        }

        .categories {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 30px;
            margin: 40px 0;
        }

        .category-card {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background-color: #1877f2;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .category-card:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
        }

        .category-card i {
            font-size: 2rem;
            margin-bottom: 8px;
        }
    </style>
@endpush

@section('content')

    <!-- Slider -->
    <div id="productCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#productCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#productCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#productCarousel" data-bs-slide-to="2"></button>
        </div>

        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://images.pexels.com/photos/267394/pexels-photo-267394.jpeg?auto=compress&cs=tinysrgb&w=1600"
                    class="d-block w-100" style="height: 500px; object-fit: cover;">
            </div>
            <div class="carousel-item">
                <img src="https://images.pexels.com/photos/404280/pexels-photo-404280.jpeg?auto=compress&cs=tinysrgb&w=1600"
                    class="d-block w-100" style="height: 500px; object-fit: cover;">
            </div>
            <div class="carousel-item">
                <img src="https://images.pexels.com/photos/5082573/pexels-photo-5082573.jpeg?auto=compress&cs=tinysrgb&w=1600"
                    class="d-block w-100" style="height: 500px; object-fit: cover;">
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>


    <!-- الأقسام -->
    <div class="categories">
        <div class="category-card" onclick="filterCategory(0)">
            <i class="bi bi-grid"></i>
            All
        </div>
        @foreach($categories as $category)
            <div class="category-card" onclick="filterCategory({{ $category->id }})">
                <i class="bi bi-tags"></i>
                {{ $category->name }}
            </div>
        @endforeach
    </div>

    <!-- المنتجات -->
    <div class="container mt-4">
        <div class="row">
            @if(isset($posts) && $posts->count() > 0)
                @foreach($posts as $post)
                    <div class="col-md-4 mb-4 product-item" data-category="{{ $post->category_id }}">
                        <div class="card h-100 shadow-sm">
                            <img src="{{ $post->image ? asset('storage/' . $post->image) : asset('images/default.png') }}"
                                class="card-img-top" style="height: 200px; object-fit: cover;">

                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $post->name }}</h5>
                                <p class="card-text text-muted">{{ Str::limit($post->body, 70) }}</p>
                                <p class="card-text fw-bold text-success">${{ $post->titel }}</p>
                                <p class="card-text">
                                    <small class="text-muted">Category: {{ $post->category->name ?? 'N/A' }}</small>
                                </p>
                                <div class="mt-auto">
                                    <a href="{{ route('edit', $post->id) }}" class="btn btn-warning btn-sm">Edit</a>

                                    <form action="{{ route('destroy', $post->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>

                                    <a href="#" class="btn btn-outline-secondary btn-sm">View</a>
                                    <a href="#" class="btn btn-success btn-sm">Buy Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <p class="text-center mt-5 text-muted">No products available</p>
            @endif
        </div>
    </div>

@endsection

@push('scripts')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <script>
        var carousel = new bootstrap.Carousel(document.getElementById('productCarousel'), {
            interval: 3000,
            ride: 'carousel'
        });

        function filterCategory(id) {
            let products = document.querySelectorAll('.product-item');
            products.forEach(p => {
                if (p.getAttribute('data-category') == id || id == 0) {
                    p.style.display = 'block';
                } else {
                    p.style.display = 'none';
                }
            });
        }
    </script>
@endpush
