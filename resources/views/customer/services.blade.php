@extends('customer.layouts.app')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">
        Services under "{{ $category->name }}"
    </h3>
</div>

<div class="row">
    @forelse($services as $service)

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 rounded-4 h-100">

                @if($service->image)
                    <img src="{{ asset('storage/'.$service->image) }}"
                         class="card-img-top"
                         style="height:200px; object-fit:cover;">
                @endif

                <div class="card-body">
                    <h5>{{ $service->title }}</h5>
                    <p class="text-muted small">
                        {{ Str::limit($service->description, 80) }}
                    </p>

                    <p class="fw-bold text-primary">
                        ₹ {{ $service->price }}
                    </p>

                    <form action="{{ route('customer.service.book', $service->id) }}"
                        method="POST">
                        @csrf

                        <input type="date"
                            name="booking_date"
                            class="form-control mb-2"
                            required>

                        <button class="btn btn-success w-100 rounded-pill">
                            Book Now
                        </button>
                    </form>
                </div>
            </div>
        </div>

    @empty
        <p>No services available in this category.</p>
    @endforelse
</div>

@endsection