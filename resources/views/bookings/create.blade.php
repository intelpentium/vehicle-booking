@extends('layouts.app')
@section('content')
<h1 class="text-xl font-semibold mb-4">Create Booking</h1>
<form method="POST" action="{{ route('bookings.store') }}" class="bg-white p-4 rounded shadow grid md:grid-cols-2 gap-4">
    @csrf
    <select class="border p-2 rounded" name="vehicle_id" required>
        <option value="">-- Vehicle --</option>
        @foreach($vehicles as $v)<option value="{{ $v->id }}">{{ $v->license_plate }} - {{ $v->brand }}</option>@endforeach
    </select>
    <select class="border p-2 rounded" name="driver_id">
        <option value="">-- Driver (optional) --</option>
        @foreach($drivers as $d)<option value="{{ $d->id }}">{{ $d->name }}</option>@endforeach
    </select>
    <input type="date" name="booking_date" class="border p-2 rounded" required>
    <input type="time" name="start_time" class="border p-2 rounded" required>
    <input type="time" name="end_time" class="border p-2 rounded" required>
    <input class="border p-2 rounded md:col-span-2" name="purpose" placeholder="Purpose" required>
    <input class="border p-2 rounded md:col-span-2" name="destination" placeholder="Destination" required>
    <button class="bg-blue-600 text-white px-3 py-2 rounded md:col-span-2">Submit</button>
</form>
@endsection
