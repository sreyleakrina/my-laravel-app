@extends('layouts.app')

@section('content')
<div class="p-6 max-w-6xl mx-auto">

    <h1 class="text-3xl font-bold mb-6 text-gray-800">Employees</h1>

    <a href="{{ route('employees.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded-xl shadow hover:bg-blue-600 transition mb-4 inline-block">
        ➕ Add Employee
    </a>

    <div class="overflow-x-auto bg-white rounded-2xl shadow-xl p-4">
        <table class="min-w-full text-left">
            <thead>
                <tr class="border-b border-gray-200">
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Position</th>
                    <th class="px-4 py-2">Phone</th>
                    <th class="px-4 py-2">Email</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($employees as $emp)
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="px-4 py-2">{{ $emp->name }}</td>
                    <td class="px-4 py-2">{{ $emp->position->name ?? '' }}</td>
                    <td class="px-4 py-2">{{ $emp->phone }}</td>
                    <td class="px-4 py-2">{{ $emp->email }}</td>
                    <td class="px-4 py-2 flex gap-2">
                        <a href="{{ route('employees.edit', $emp->id) }}" class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600 transition">Edit</a>
                        <form action="{{ route('employees.destroy',$emp->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection
