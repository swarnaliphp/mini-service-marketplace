@extends('admin.layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h4>Create Service</h4>

        <a href="{{ route('admin.services.index') }}"
           class="btn btn-secondary">
            Back
        </a>
    </div>

    <form action="{{ route('admin.services.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <!-- Title -->
        <div class="mb-3">
            <label class="form-label">Service Title</label>
            <input type="text"
                   name="title"
                   value="{{ old('title') }}"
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

                <option value="">Select Category</option>

                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                      class="form-control">{{ old('description') }}</textarea>
        </div>

        <!-- Price -->
        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number"
                   step="0.01"
                   name="price"
                   value="{{ old('price') }}"
                   class="form-control @error('price') is-invalid @enderror">

            @error('price')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Image -->
        <div class="mb-3">
            <label class="form-label">Service Image</label>
            <input type="file"
                   name="image"
                   class="form-control @error('image') is-invalid @enderror">

            @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Status -->
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status"
                    class="form-control @error('status') is-invalid @enderror">
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>

            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Submit -->
        <button type="submit" class="btn btn-success">
            Save Service
        </button>

    </form>

</div>

@endsection