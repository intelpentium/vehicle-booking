@extends('layouts.app')
@section('content')
    <div class="bg-white p-4 rounded shadow">
        <h2 class="font-semibold mb-6">Booking #{{ $booking->id }}</h2>
        <div class="grid md:grid-cols-2 gap-3">
            <div><strong>Tanggal:</strong> {{ $booking->booking_date }}</div>
            <div><strong>Kendaraan:</strong> {{ $booking->vehicle->license_plate }}</div>
            <div><strong>Pemesan:</strong> {{ $booking->user->name }}</div>
            <div><strong>Status:</strong> {{ strtoupper($booking->status) }}</div>
        </div>

        <table class="min-w-full text-sm mt-6">
            <thead>
            <tr>
                <th class="p-2 text-left">Level</th>
                <th class="p-2 text-left">Approver</th>
                <th class="p-2 text-left">Status</th>
                <th class="p-2 text-center">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @foreach($booking->approvals as $ap)
                <tr class="border-t">
                    <td class="p-2">{{ $ap->level }}</td>
                    <td class="p-2">{{ $ap->approver->name }}</td>
                    <td class="p-2">{{ $ap->status }}</td>
                    <td class="p-2 text-center">
                        @if(auth()->id() === $ap->approver_id && $ap->status==='pending')
                            <form class="inline" method="POST" action="{{ route('bookings.approve',$booking) }}">@csrf
                                <button class="bg-green-600 text-white px-2 py-1 rounded" onclick="return confirm('Apakah Anda Yakin?')">Approve</button>
                            </form>
                            <form class="inline" method="POST" action="{{ route('bookings.reject',$booking) }}">@csrf
                                <button class="bg-red-600 text-white px-2 py-1 rounded" onclick="return confirm('Apakah Anda Yakin?')">Reject</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
