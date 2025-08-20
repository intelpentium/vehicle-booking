@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-semibold">Daftar Driver</h2>
        <a href="{{ route('drivers.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">+
            Tambah Driver</a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 border border-green-300 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full border">
            <thead class="bg-gray-100">
            <tr>
                <th class="p-2 text-left">Nama</th>
                <th class="p-2 text-left">Telepon</th>
                <th class="p-2 text-left">Nomor Lisensi</th>
                <th class="p-2 text-center">Action</th>
            </tr>
            </thead>
            <tbody>
            @forelse($drivers as $driver)
                <tr class="border-t">
                    <td class="p-2">{{ $driver->name }}</td>
                    <td class="p-2">{{ $driver->phone }}</td>
                    <td class="p-2">{{ $driver->license_number }}</td>
                    <td class="p-2 text-center">
                        <a class="text-blue-600" href="{{ route('drivers.edit',$driver) }}">Edit</a>
                        <form method="POST" action="{{ route('drivers.destroy',$driver) }}"
                              class="inline">@csrf @method('DELETE')
                            <button class="text-red-600 ml-2" onclick="return confirm('Delete?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="py-4 text-center text-gray-500">Belum ada driver</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $drivers->links() }}
    </div>
@endsection
