@extends('layouts.app')

@section('title', 'About Us')

@push('styles')
<style>
.about-hero {
    background: url('https://images.pexels.com/photos/3182784/pexels-photo-3182784.jpeg?auto=compress&cs=tinysrgb&w=1600') center/cover no-repeat;
    color: #fff;
    padding: 120px 0;
    text-align: center;
    position: relative;
}
.about-hero::after {
    content: "";
    position: absolute;
    top:0; left:0; right:0; bottom:0;
    background: rgba(0,0,0,0.5);
}
.about-hero h1 {
    position: relative;
    font-size: 3rem;
    font-weight: bold;
}
.about-content {
    padding: 60px 0;
}
.about-content h2 {
    font-weight: bold;
    margin-bottom: 20px;
}
.about-content p {
    font-size: 1.1rem;
    line-height: 1.7;
}
.features {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    margin-top: 40px;
}
.feature-card {
    flex: 1 1 250px;
    background: #fff;
    border-radius: 12px;
    padding: 25px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: transform 0.2s;
}
.feature-card:hover {
    transform: translateY(-5px);
}
.feature-card i {
    font-size: 2.5rem;
    color: #1877f2;
    margin-bottom: 15px;
}
.feature-card h4 {
    font-weight: bold;
    margin-bottom: 10px;
}
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="about-hero">
    <div class="container position-relative">
        <h1>About Our Shop</h1>
        <p class="lead">We provide high-quality products with fast delivery and excellent customer service.</p>
    </div>
</section>

<!-- About Content -->
<section class="about-content">
    <div class="container">
        <div class="row align-items-center">
            <!-- صورة الفريق -->
            <div class="col-md-6 mb-4 mb-md-0">
                <img src="https://images.pexels.com/photos/3182784/pexels-photo-3182784.jpeg?auto=compress&cs=tinysrgb&w=800" 
                     alt="Our Team" class="img-fluid rounded shadow">
            </div>
            <div class="col-md-6">
                <h2>Who We Are</h2>
                <p>Our shop is dedicated to offering a wide range of high-quality products that meet the needs of our customers. 
                We believe in excellence, integrity, and building lasting relationships with our community. Every product we sell is carefully selected to ensure the highest standards.</p>

                <div class="features">
                    <div class="feature-card">
                        <i class="bi bi-truck"></i>
                        <h4>Fast Delivery</h4>
                        <p>Get your orders delivered quickly and safely to your doorstep.</p>
                    </div>
                    <div class="feature-card">
                        <i class="bi bi-shield-check"></i>
                        <h4>Quality Products</h4>
                        <p>All our products are carefully checked for top quality and reliability.</p>
                    </div>
                    <div class="feature-card">
                        <i class="bi bi-headset"></i>
                        <h4>24/7 Support</h4>
                        <p>Our team is available all day to answer your questions and assist you.</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
@endpush
