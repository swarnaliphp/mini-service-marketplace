@extends('customer.layouts.app')

@section('content')

<!-- HERO SECTION -->
<div class="p-5 mb-5 rounded-4 text-white"
     style="background: linear-gradient(135deg, #667eea, #764ba2);">

    <div class="row align-items-center">
        <div class="col-md-8">
            <h1 class="fw-bold">Welcome to Minimart </h1>
            <p class="lead">
                Discover the best services across multiple categories.
            </p>
            <a href="#services" class="btn btn-light btn-lg mt-3">
                Explore Services
            </a>
        </div>
    </div>
</div>


<!-- CATEGORIES SECTION -->
<div id="categories" class="mb-5">
    <h3 class="fw-bold mb-4 text-center">Browse Categories</h3>

    <div class="row">
        @foreach($categories as $category)
            <div class="col-md-3 mb-4">

                <a href="{{ route('customer.category.services', $category->id) }}"
                   style="text-decoration: none;">

                    <div class="card text-center shadow-sm border-0 rounded-4 category-card h-100">
                        <div class="card-body p-4">

                            <h5 class="fw-semibold text-dark">
                                {{ $category->name }}
                            </h5>

                        </div>
                    </div>

                </a>

            </div>
        @endforeach
    </div>
</div>


<!-- SERVICES SECTION -->
{{-- <div id="services">
    <h3 class="fw-bold mb-4 text-center">Featured Services</h3>

    <div class="row">
        @foreach($services as $service)
            <div class="col-md-4 mb-4">
                <div class="card shadow border-0 rounded-4 service-card h-100">

                    @if($service->image)
                        <img src="{{ asset('storage/' . $service->image) }}"
                             class="card-img-top rounded-top-4"
                             style="height:200px; object-fit:cover;">
                    @endif

                    <div class="card-body">
                        <h5 class="fw-bold">{{ $service->title }}</h5>

                        <p class="text-muted small">
                            {{ $service->category->name }}
                        </p>

                        <p class="fw-semibold text-primary">
                            ₹ {{ $service->price }}
                        </p>

                        <a href="#"
                           class="btn btn-outline-primary w-100 rounded-pill">
                            View Details
                        </a>
                    </div>

                </div>
            </div>
        @endforeach
    </div>
</div> --}}


<!-- CUSTOM STYLES -->
<style>
    body {
        background-color: #f8f9fa;
    }

    .category-card {
        transition: 0.3s ease;
        background: linear-gradient(135deg, #ffecd2, #fcb69f);
    }

    .category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    .service-card {
        transition: 0.3s ease;
    }

    .service-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }
</style>

@endsection