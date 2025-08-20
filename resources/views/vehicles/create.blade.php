@extends('layouts.app')
@section('content')
<h1 class="text-xl font-semibold mb-4">Create Vehicle</h1>
<form method="POST" action="{{ route('vehicles.store') }}" class="bg-white p-4 rounded shadow grid md:grid-cols-2 gap-4">
    @csrf
    <input class="border p-2 rounded" name="license_plate" placeholder="License Plate" required>
    <input class="border p-2 rounded" name="brand" placeholder="Brand" required>

    <select class="border p-2 rounded" name="type_id" required>
        <option value="">-- Type --</option>
        @foreach($types as $t)<option value="{{ $t->id }}">{{ $t->name }}</option>@endforeach
    </select>
    <select class="border p-2 rounded" name="ownership_id" required>
        <option value="">-- Ownership --</option>
        @foreach($owners as $o)<option value="{{ $o->id }}">{{ $o->ownership_type }}</option>@endforeach
    </select>
    <select class="border p-2 rounded" name="location_id" required>
        <option value="">-- Location --</option>
        @foreach($locations as $l)<option value="{{ $l->id }}">{{ $l->name }}</option>@endforeach
    </select>
    <input class="border p-2 rounded" name="fuel_type" placeholder="Fuel Type" required>
    <select class="border p-2 rounded" name="status" required>
        <option value="available">available</option>
        <option value="booked">booked</option>
        <option value="maintenance">maintenance</option>
    </select>
    <button class="bg-blue-600 text-white px-3 py-2 rounded md:col-span-2">Save</button>
</form>
@endsection
