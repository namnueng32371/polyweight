@extends('home.main')
@section('title', 'Edit User')

@section('content')
    <div class="px-4 pt-6">
        <div class="w-full grid-cols-1 gap-4 full xl:grid-cols-2 2xl:grid-cols-3">
            <div class="p-4 bg-white rounded-lg shadow sm:p-6 xl:p-8 2xl:col-span-2">
                <div class="mb-4">
                    <h3 class="text-xl font-bold text-gray-900">Edit User</h3>
                </div>

                <form method="POST" action="{{ route('users.update', $user->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- 🔹 รูปโปรไฟล์ -->
                    <div class="py-2">
                        <label for="profile_image" class="text-sm text-gray-600">Profile Image</label>
                        <input type="file" name="profile_image" id="profile_image" accept="image/*"
                            class="block w-full px-3 py-2 border-2 border-gray-300 rounded-lg"
                            onchange="previewImage(event)">
                        <div class="mt-2">
                            <!-- ตรวจสอบว่ามีรูปโปรไฟล์หรือไม่ ถ้ามีจะแสดง -->
                            <img id="profilePreview"
                                src="{{ $user->profile_image ? asset('storage/' . $user->profile_image) : '' }}"
                                class="w-24 h-24 rounded-full {{ $user->profile_image ? '' : 'hidden' }}">
                        </div>
                    </div>

                    <div class="py-2">
                        <label for="name" class="text-sm text-gray-600">Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                            class="block w-full px-3 py-2 border-2 border-gray-300 rounded-lg">
                    </div>

                    <div class="py-2">
                        <label for="username" class="text-sm text-gray-600">Username</label>
                        <input type="text" name="username" value="{{ old('username', $user->username) }}" required
                            class="block w-full px-3 py-2 border-2 border-gray-300 rounded-lg">
                    </div>

                    <div class="py-2">
                        <label for="employee_id" class="text-sm text-gray-600">Employee ID</label>
                        <input type="text" name="employee_id" value="{{ old('employee_id', $user->employee_id) }}"
                            required class="block w-full px-3 py-2 border-2 border-gray-300 rounded-lg">
                    </div>

                    <div class="py-2">
                        <label for="role" class="text-sm text-gray-600">Role</label>
                        <select name="role" required class="block w-full px-3 py-2 border-2 border-gray-300 rounded-lg">
                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>admin
                            </option>
                            <option value="employee" {{ old('role', $user->role) == 'employee' ? 'selected' : '' }}>employee
                            </option>
                        </select>
                    </div>

                    <button type="submit" class="px-6 py-2 mt-4 text-white bg-blue-600 rounded-lg">Save Changes</button>
                </form>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <script>
        function previewImage(event) {
            let reader = new FileReader();
            reader.onload = function() {
                let output = document.getElementById('profilePreview');
                output.src = reader.result;
                output.classList.remove('hidden');
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>

@endsection
