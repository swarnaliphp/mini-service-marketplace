@extends('admin.layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h4>Edit Service</h4>

        <a href="{{ route('admin.services.index') }}"
           class="btn btn-secondary">
            Back
        </a>
    </div>

    <form action="{{ route('admin.services.update', $service) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <!-- Title -->
        <div class="mb-3">
            <label class="form-label">Service Title</label>
            <input type="text"
                   name="title"
                   value="{{ old('title', $service->title) }}"
                   class="form-control @error('title') is-invalid @enderror">

            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Category -->
        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category_id"
                    class="form-control @error('category_id') is-invalid @enderror">

                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ $service->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach

            </select>

            @error('category_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Description -->
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description"
                      rows="4"
                      class="form-control">{{ old('description', $service->description) }}</textarea>
        </div>

        <!-- Price -->
        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number"
                   step="0.01"
                   name="price"
                   value="{{ old('price', $service->price) }}"
                   class="form-control @error('price') is-invalid @enderror">

            @error('price')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Current Image -->
        @if($service->image)
            <div class="mb-3">
                <label class="form-label">Current Image</label><br>
                <img src="{{ asset('storage/'.$service->image) }}"
                     width="120"
                     class="mb-2">
            </div>
        @endif

        <!-- Upload New Image -->
        <div class="mb-3">
            <label class="form-label">Change Image</label>
            <input type="file"
                   name="image"
                   class="form-control">
        </div>

        <!-- Status -->
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="active"
                    {{ $service->status == 'active' ? 'selected' : '' }}>
                    Active
                </option>
                <option value="inactive"
                    {{ $service->status == 'inactive' ? 'selected' : '' }}>
                    Inactive
                </option>
            </select>
        </div>

        <!-- Submit -->
        <button type="submit" class="btn btn-primary">
            Update Service
        </button>

    </form>

</div>

@endsection