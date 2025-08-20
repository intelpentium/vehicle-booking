@extends('layouts.app')
@section('content')
<h1 class="text-xl font-semibold mb-4">Edit Vehicle</h1>
<form method="POST" action="{{ route('vehicles.update',$vehicle) }}" class="bg-white p-4 rounded shadow grid md:grid-cols-2 gap-4">
    @csrf @method('PUT')
    <div class="p-2">Plate: <strong>{{ $vehicle->license_plate }}</strong></div>
    <input class="border p-2 rounded" name="brand" value="{{ $vehicle->brand }}" required>

    <select class="border p-2 rounded" name="type_id" required>
        @foreach($types as $t)<option value="{{ $t->id }}" @selected($vehicle->type_id==$t->id)>{{ $t->name }}</option>@endforeach
    </select>
    <select class="border p-2 rounded" name="ownership_id" required>
        @foreach($owners as $o)<option value="{{ $o->id }}" @selected($vehicle->ownership_id==$o->id)>{{ $o->ownership_type }}</option>@endforeach
    </select>
    <select class="border p-2 rounded" name="location_id" required>
        @foreach($locations as $l)<option value="{{ $l->id }}" @selected($vehicle->location_id==$l->id)>{{ $l->name }}</option>@endforeach
    </select>
    <input class="border p-2 rounded" name="fuel_type" value="{{ $vehicle->fuel_type }}" required>
    <select class="border p-2 rounded" name="status" required>
        @foreach(['available','booked','maintenance'] as $s)<option value="{{ $s }}" @selected($vehicle->status==$s)>{{ $s }}</option>@endforeach
    </select>
    <button class="bg-blue-600 text-white px-3 py-2 rounded md:col-span-2">Update</button>
</form>
@endsection
