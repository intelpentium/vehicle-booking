@extends('layouts.app')

@section('content')
    <h2 class="text-2xl font-semibold mb-4">Edit Driver</h2>

    <form action="{{ route('drivers.update', $driver) }}" method="POST" class="bg-white p-6 rounded-lg shadow space-y-4">
        @csrf @method('PUT')
        <div>
            <label class="block font-medium">Nama</label>
            <input type="text" name="name" value="{{ old('name', $driver->name) }}" class="w-full border rounded p-2 focus:ring focus:ring-blue-200" required>
            @error('name') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
        </div>
        <div>
            <label class="block font-medium">Telepon</label>
            <input type="text" name="phone" value="{{ old('phone', $driver->phone) }}" class="w-full border rounded p-2 focus:ring focus:ring-blue-200">
            @error('phone') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
        </div>
        <div>
            <label class="block font-medium">Nomor Lisensi</label>
            <input type="text" name="license_number" value="{{ old('license_number', $driver->license_number) }}" class="w-full border rounded p-2 focus:ring focus:ring-blue-200" required>
            @error('license_number') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update</button>
            <a href="{{ route('drivers.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Kembali</a>
        </div>
    </form>
@endsection
