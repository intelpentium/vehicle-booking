@extends('layouts.app')
@section('content')
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-xl font-semibold">Bookings</h1>
        @if(auth()->id() === 1)
            <a class="bg-blue-600 text-white px-3 py-2 rounded" href="{{ route('bookings.create') }}">New Booking</a>
        @endif
    </div>
    <div class="bg-white rounded shadow overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead>
            <tr class="bg-gray-50">
                <th class="p-2 text-left">Date</th>
                <th class="p-2 text-left">Vehicle</th>
                <th class="p-2 text-left">User</th>
                <th class="p-2 text-left">Status</th>
                <th class="p-2 text-center">Action</th>
            </tr>
            </thead>
            <tbody>
            @foreach($bookings as $b)
                <tr class="border-t">
                    <td class="p-2">{{ $b->booking_date }}</td>
                    <td class="p-2">{{ $b->vehicle->license_plate }}</td>
                    <td class="p-2">{{ $b->user->name }}</td>
                    <td class="p-2">{{ $b->status }}</td>
                    <td class="p-2 text-center"><a class="text-blue-600"
                                                   href="{{ route('bookings.show',$b) }}">Detail</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $bookings->links() }}</div>
@endsection
