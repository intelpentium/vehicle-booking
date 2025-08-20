@extends('layouts.app')

@section('content')
    <h2 class="text-2xl font-semibold mb-4">Tambah Driver</h2>

    <form action="{{ route('drivers.store') }}" method="POST" class="bg-white p-4 rounded shadow grid md:grid-cols-2 gap-4">
        @csrf
        <input class="border p-2 rounded md:col-span-2" name="name" placeholder="Nama" required>
        <input class="border p-2 rounded md:col-span-2" name="phone" placeholder="Telepon" required>
        <input class="border p-2 rounded md:col-span-2" name="license_number" placeholder="Nomor Lisensi" required>
        <button class="bg-blue-600 text-white px-3 py-2 rounded md:col-span-2">Submit</button>
    </form>
@endsection
