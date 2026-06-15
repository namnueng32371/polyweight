@extends('home.main')
@section('title', 'Create User')

@section('content')
<div class="max-w-3xl px-4 mx-auto mt-10">
    <div class="p-8 bg-white shadow-lg rounded-xl">
        <h2 class="mb-6 text-2xl font-bold text-center text-gray-900">Create New User</h2>

        <form method="POST" action="{{ route('users.store') }}" class="space-y-8">
            @csrf

            <!-- 🔹 ข้อมูลบัญชี -->
            <div class="p-6 bg-gray-100 rounded-lg shadow-sm">
                <h3 class="mb-4 text-lg font-semibold text-gray-700">ข้อมูลบัญชี</h3>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                            class="w-full px-4 py-3 mt-1 text-lg border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- Username -->
                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                        <input type="text" name="username" value="{{ old('username') }}" required
                            class="w-full px-4 py-3 mt-1 text-lg border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email (ไม่มีก็ได้)</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="w-full px-4 py-3 mt-1 text-lg border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- Employee ID -->
                    <div>
                        <label for="employee_id" class="block text-sm font-medium text-gray-700">Employee ID</label>
                        <input type="text" name="employee_id" value="{{ old('employee_id') }}" required
                            class="w-full px-4 py-3 mt-1 text-lg border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <!-- 🔹 ตั้งค่า Role และรหัสผ่าน -->
            <div class="p-6 bg-gray-100 rounded-lg shadow-sm">
                <h3 class="mb-4 text-lg font-semibold text-gray-700">ตั้งค่า Role และรหัสผ่าน</h3>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <!-- Role -->
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
                        <select name="role" required
                            class="w-full px-4 py-3 mt-1 text-lg border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="admin">Admin</option>
                            <option value="user">User</option>
                        </select>
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                        <input type="password" name="password" required
                            class="w-full px-4 py-3 mt-1 text-lg border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password</label>
                        <input type="password" name="password_confirmation" required
                            class="w-full px-4 py-3 mt-1 text-lg border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <!-- 🔹 ปุ่มส่งฟอร์ม -->
            <div class="text-center">
                <button type="submit"
                    class="w-full px-6 py-3 text-lg font-semibold text-white transition duration-300 bg-blue-600 rounded-lg shadow-md md:w-auto active:bg-blue-800 focus:ring-2 focus:ring-blue-500">
                    Create User
                </button>
            </div>
        </form>
    </div>

    <!-- 🔹 แสดง Error Messages -->
    @if ($errors->any())
        <div id="error-box" class="p-4 mt-6 text-red-700 bg-red-100 border border-red-400 rounded-lg shadow">
            <ul class="pl-5 space-y-1 list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>

        <script>
            // Scroll ไปที่กล่อง error อัตโนมัติเมื่อมีข้อผิดพลาด
            document.getElementById('error-box').scrollIntoView({ behavior: 'smooth', block: 'center' });
        </script>
    @endif
</div>
@endsection
