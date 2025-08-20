@extends('layouts.app')
@section('content')
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-xl font-semibold">Vehicles</h1>
        <a class="bg-blue-600 text-white px-3 py-2 rounded" href="{{ route('vehicles.create') }}">Create</a>
    </div>
    <div class="bg-white rounded shadow">
        <table class="min-w-full text-sm">
            <thead>
            <tr class="bg-gray-50">
                <th class="p-2 text-left">Plate</th>
                <th class="p-2 text-left">Brand</th>
                <th class="p-2 text-left">Type</th>
                <th class="p-2 text-left">Location</th>
                <th class="p-2 text-left">Status</th>
                <th class="p-2 text-center">Action</th>
            </tr>
            </thead>
            <tbody>
            @foreach($vehicles as $v)
                <tr class="border-t">
                    <td class="p-2">{{ $v->license_plate }}</td>
                    <td class="p-2">{{ $v->brand }}</td>
                    <td class="p-2">{{ $v->type->name ?? '-' }}</td>
                    <td class="p-2">{{ $v->location->name ?? '-' }}</td>
                    <td class="p-2">{{ $v->status }}</td>
                    <td class="p-2 text-center">
                        <a class="text-blue-600" href="{{ route('vehicles.edit',$v) }}">Edit</a>
                        <form method="POST" action="{{ route('vehicles.destroy',$v) }}"
                              class="inline">@csrf @method('DELETE')
                            <button class="text-red-600 ml-2" onclick="return confirm('Delete?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $vehicles->links() }}</div>
@endsection
