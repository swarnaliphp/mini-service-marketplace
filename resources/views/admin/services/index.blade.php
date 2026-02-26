@extends('admin.layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h4>Services</h4>

    <a href="{{ route('admin.services.create') }}"
       class="btn btn-primary">
        Add Service
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<table class="table table-bordered text-center">
    <thead>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Title</th>
            <th>Category</th>
            <th>Price</th>
            <th>Status</th>
            <th width="180">Action</th>
        </tr>
    </thead>

    <tbody>
        @forelse($services as $service)
        <tr>
            <td>{{ $loop->iteration }}</td>

            <td>
                @if($service->image)
                    <img src="{{ asset('storage/'.$service->image) }}"
                         width="60">
                @endif
            </td>

            <td>{{ $service->title }}</td>
            <td>{{ $service->category->name }}</td>
            <td>₹ {{ $service->price }}</td>

            <td>
                <span class="badge bg-{{ $service->status == 'active' ? 'success' : 'secondary' }}">
                    {{ ucfirst($service->status) }}
                </span>
            </td>

            <td>
                <a href="{{ route('admin.services.edit', $service) }}"
                   class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('admin.services.destroy', $service) }}"
                      method="POST"
                      class="d-inline">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Are you sure?')">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7">No Services Found</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{ $services->links() }}

@endsection