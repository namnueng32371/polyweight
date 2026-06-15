@extends('home.main')
@section('title', 'Edit Profile')

@section('content')
    <div class="max-w-4xl mx-auto mt-8">
        <div class="bg-white shadow-lg rounded-lg p-6">
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- รูปโปรไฟล์ -->
                <div class="mb-4 text-center">
                    <label for="profile_picture" class="block text-sm text-gray-600">รูปโปรไฟล์</label>
                    <div x-data="{ image: '{{ auth()->user()->profile_picture ? asset('storage/' . auth()->user()->profile_picture) : 'https://via.placeholder.com/150' }}', previewImage: '' }">
                        <div class="relative w-32 h-32 mx-auto mb-4">
                            <img :src="previewImage || image" alt="Profile Picture" class="w-32 h-32 rounded-full object-cover border-2 border-gray-300">
                        </div>
                        <input type="file" name="profile_picture" id="profile_picture" class="hidden" @change="previewImage = URL.createObjectURL($event.target.files[0])">
                        <label for="profile_picture" class="cursor-pointer text-blue-600 hover:underline">
                            เลือกรูปภาพ
                        </label>
                    </div>
                </div>

                <!-- รหัสพนักงาน -->
                <div class="mb-4">
                    <label for="employee_id" class="block text-sm text-gray-600">รหัสพนักงาน</label>
                    <input type="text" name="employee_id" id="employee_id" value="{{ auth()->user()->employee_id }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md" disabled>
                </div>

                <!-- ชื่อผู้ใช้ -->
                <div class="mb-4">
                    <label for="name" class="block text-sm text-gray-600">ชื่อผู้ใช้</label>
                    <input type="text" name="name" id="name" value="{{ auth()->user()->name }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md" required>
                </div>

                <!-- อีเมล์ -->
                <div class="mb-4">
                    <label for="email" class="block text-sm text-gray-600">อีเมล์</label>
                    <input type="email" name="email" id="email" value="{{ auth()->user()->email }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md" required>
                </div>

                <!-- ปุ่มยืนยันการแก้ไข -->
                <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-200">
                    อัพเดตโปรไฟล์
                </button>
            </form>
        </div>
    </div>
@endsection
