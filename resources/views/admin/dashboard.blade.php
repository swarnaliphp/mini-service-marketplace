@extends('admin.layouts.app')

@section('content')


<div class="mb-4">
     <h5>Welcome, {{ auth()->user()->name }}</h5>
</div>

<div class="card mt-3">
    <div class="card-body">
        <p>You have full control over services and bookings.</p>
    </div>
</div>



@endsection