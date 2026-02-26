@extends('admin.layouts.app')

@section('content')

<div class="container mt-4">

    <h4>Edit Category</h4>

    <form action="{{ route('admin.categories.update', $category) }}"
          method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Name</label>
            <input type="text"
                   name="name"
                   value="{{ $category->name }}"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="active"
                    {{ $category->status == 'active' ? 'selected' : '' }}>
                    Active
                </option>
                <option value="inactive"
                    {{ $category->status == 'inactive' ? 'selected' : '' }}>
                    Inactive
                </option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>

    </form>

</div>

@endsection