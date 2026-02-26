@extends('admin.layouts.app')

@section('content')

<h3 class="mb-4">All Bookings</h3>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-body">

        <table class="table table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Service</th>
                    <th>Customer</th>
                    <th>Booking Date</th>
                    <th>Status</th>
                    <th width="250">Action</th>
                </tr>
            </thead>
            <tbody>

                @forelse($bookings as $booking)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $booking->service->title }}</td>
                        <td>{{ $booking->customer->name }}</td>
                        <td>{{ $booking->booking_date }}</td>

                        <td>
                            @if($booking->status == 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @elseif($booking->status == 'approved')
                                <span class="badge bg-success">Approved</span>
                            @elseif($booking->status == 'rejected')
                                <span class="badge bg-danger">Rejected</span>
                            @else
                                <span class="badge bg-primary">Completed</span>
                            @endif
                        </td>

                        <td>

                            @if($booking->status == 'pending')

                                <a href="{{ route('admin.bookings.updateStatus', [$booking->id, 'approved']) }}"
                                   class="btn btn-success btn-sm">
                                    Approve
                                </a>

                                <a href="{{ route('admin.bookings.updateStatus', [$booking->id, 'rejected']) }}"
                                   class="btn btn-danger btn-sm">
                                    Reject
                                </a>

                            @elseif($booking->status == 'approved')

                                <a href="{{ route('admin.bookings.updateStatus', [$booking->id, 'completed']) }}"
                                   class="btn btn-primary btn-sm">
                                    Mark Completed
                                </a>

                            @else
                                —
                            @endif

                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            No bookings found.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>

    </div>
</div>

@endsection