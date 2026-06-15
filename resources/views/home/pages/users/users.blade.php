@extends('home.main')
@section('title', 'Users')

@section('content')
    <div class="max-w-6xl px-4 pt-6 mx-auto">
        <div class="flex justify-end mb-6">
            <a href="{{ route('users.create') }}"
                class="px-5 py-3 text-lg font-semibold text-white bg-blue-600 rounded-lg shadow-md hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                + Create New User
            </a>
        </div>

        <div class="p-6 bg-white shadow-lg rounded-xl">
            <h2 class="mb-4 text-2xl font-bold text-gray-900 sm:text-3xl">User List</h2>

            <div class="hidden md:block">
                <table class="w-full border border-collapse border-gray-200 rounded-lg">
                    <thead>
                        <tr class="text-left bg-gray-100">
                            <th class="p-4 border-b border-gray-200">No.</th>
                            <th class="p-4 border-b border-gray-200">Name</th>
                            <th class="p-4 border-b border-gray-200">Username</th>
                            <th class="p-4 border-b border-gray-200">Employee ID</th>
                            <th class="p-4 border-b border-gray-200">Role</th>
                            <th class="p-4 text-center border-b border-gray-200">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $index => $user)
                            <tr class="border-b border-gray-200 hover:bg-gray-50">
                                <td class="p-4">{{ $index + 1 }}</td>
                                <td class="p-4">{{ $user->name }}</td>
                                <td class="p-4">{{ $user->username }}</td>
                                <td class="p-4">{{ $user->employee_id }}</td>
                                <td class="p-4">{{ ucfirst($user->role) }}</td>
                                <td class="p-4 text-center">
                                    <a href="{{ route('users.edit', $user->id) }}"
                                        class="font-semibold text-blue-600 hover:underline">Edit</a> |
                                    <button
                                        onclick="showEmployeeCard({{ $user->id }}, '{{ $user->name }}', '{{ $user->employee_id }}')"
                                        class="font-semibold text-green-600 hover:underline">Print Card</button> |
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" id="deleteForm-{{ $user->id }}" style="display:none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                        <button onclick="openDeleteModal({{ $user->id }}, '{{ $user->name }}')"
                                            class="font-semibold text-red-600 hover:underline">Delete</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Confirm Delete -->
    <div id="confirmDeleteModal" class="fixed inset-0 flex items-center justify-center hidden bg-black bg-opacity-50">
        <div class="p-6 bg-white rounded-lg shadow-lg w-96">
            <h3 class="text-xl font-semibold text-gray-900" id="confirmDeleteMessage"></h3>
            <div class="mt-4 text-center">
                <button id="confirmDeleteButton"
                    class="px-4 py-2 text-white bg-red-600 rounded-lg hover:bg-red-700">Delete</button>
                <button onclick="closeDeleteModal()"
                    class="px-4 py-2 text-gray-700 bg-gray-300 rounded-lg hover:bg-gray-400">Cancel</button>
            </div>
        </div>
    </div>

    <!-- 🔹 Popup Modal สำหรับแสดงบัตรพนักงาน -->
    <div id="employeeCardModal" class="fixed inset-0 flex items-center justify-center hidden bg-black bg-opacity-50">
        <div class="p-6 bg-white rounded-lg shadow-lg w-96">
            <h3 class="text-lg font-bold text-gray-900">Employee Card</h3>
            <div class="mt-4 text-center" id="cardContent">
                <!-- รูปภาพพนักงาน -->
                <img id="employeePhoto" class="w-24 h-24 mx-auto rounded-full" src="" alt="Profile Photo" />

                <p id="employeeName" class="mt-2 text-lg font-semibold">{{ $user->name }}</p>
                <p id="employeeID" class="text-gray-700">{{ $user->employee_id }}</p>
                <svg id="barcode" class="mx-auto mt-4"></svg>
            </div>
            <div class="mt-4 text-center">
                <button onclick="printCard()" class="px-4 py-2 text-white bg-blue-500 rounded-lg">Print</button>
                <button onclick="closeModal()" class="px-4 py-2 text-white bg-red-500 rounded-lg">Close</button>
            </div>
        </div>
    </div>

@endsection
