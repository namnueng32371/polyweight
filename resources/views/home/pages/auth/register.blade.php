@extends('home.authen')
@section('title', 'register')

@section('content')

    <div class="min-h-full font-sans">
        <div class="max-w-sm px-6 mx-auto">
            <div class="relative flex flex-wrap">
                <div class="relative w-full">
                    <div class="mt-6">
                        <div class="text-center">
                            <img src="{{ asset('vendor/images/polymatelogo.webp') }}" alt="Polymate Logo">
                        </div>
                        <div class="mt-8 text-2xl text-center text-black">
                            สมัครสมาชิก
                        </div>

                        <form class="mt-8" method="POST" action="{{ route('register') }}">
                            @csrf
                            <div class="max-w-lg mx-auto">
                                <!-- รหัสพนักงาน -->
                                <div class="py-2">
                                    <span class="px-1 text-sm text-gray-600">รหัสพนักงาน</span>
                                    <input type="text" name="employee_id" placeholder="รหัสพนักงาน" required
                                           class="block w-full px-3 py-2 placeholder-gray-600 bg-white border-2 border-gray-300 rounded-lg shadow-md text-md focus:bg-white focus:border-gray-600 focus:outline-none">
                                </div>

                                <!-- ชื่อ-นามสกุล -->
                                <div class="py-2">
                                    <span class="px-1 text-sm text-gray-600">ชื่อ-นามสกุล</span>
                                    <input type="text" name="name" placeholder="ชื่อ-นามสกุล" required
                                           class="block w-full px-3 py-2 placeholder-gray-600 bg-white border-2 border-gray-300 rounded-lg shadow-md text-md focus:bg-white focus:border-gray-600 focus:outline-none">
                                </div>

                                <!-- ชื่อผู้ใช้ (Username) -->
                                <div class="py-2">
                                    <span class="px-1 text-sm text-gray-600">ชื่อผู้ใช้ (Username)</span>
                                    <input type="text" name="username" placeholder="ชื่อผู้ใช้" required
                                           class="block w-full px-3 py-2 placeholder-gray-600 bg-white border-2 border-gray-300 rounded-lg shadow-md text-md focus:bg-white focus:border-gray-600 focus:outline-none">
                                </div>

                                <!-- Email (เป็นทางเลือก) -->
                                <div class="py-2">
                                    <span class="px-1 text-sm text-gray-600">Email (ถ้ามี)</span>
                                    <input type="email" name="email" placeholder="อีเมล (ถ้ามี)"
                                           class="block w-full px-3 py-2 placeholder-gray-600 bg-white border-2 border-gray-300 rounded-lg shadow-md text-md focus:bg-white focus:border-gray-600 focus:outline-none">
                                </div>

                                <!-- Password -->
                                <div class="py-2" x-data="{ show: true }">
                                    <span class="px-1 text-sm text-gray-600">รหัสผ่าน</span>
                                    <div class="relative">
                                        <input placeholder="รหัสผ่าน" :type="show ? 'password' : 'text'" name="password" required
                                               class="block w-full px-3 py-2 placeholder-gray-600 bg-white border-2 border-gray-300 rounded-lg shadow-md text-md focus:bg-white focus:border-gray-600 focus:outline-none">
                                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 text-sm leading-5">
                                        </div>
                                    </div>
                                </div>

                                <!-- ยืนยัน Password -->
                                <div class="py-2">
                                    <span class="px-1 text-sm text-gray-600">ยืนยันรหัสผ่าน</span>
                                    <input type="password" name="password_confirmation" placeholder="ยืนยันรหัสผ่าน" required
                                           class="block w-full px-3 py-2 placeholder-gray-600 bg-white border-2 border-gray-300 rounded-lg shadow-md text-md focus:bg-white focus:border-gray-600 focus:outline-none">
                                </div>

                                <!-- ปุ่มสมัครสมาชิก -->
                                <button class="block w-full px-6 py-3 mt-3 text-lg font-semibold text-white bg-gray-800 rounded-lg shadow-xl hover:text-white hover:bg-black">
                                    สมัครสมาชิก
                                </button>
                            </div>
                        </form>


                        <div class="mt-4 text-center">
                            <label class="block my-4 font-bold text-gray-500">
                                <a href="{{ route('login') }}" class="tracking-tighter text-black border-b-2 border-gray-200 cursor-pointer hover:border-gray-400">
                                    <span>เข้าสู่ระบบ</span>
                                </a>
                            </label>
                        </div>

                        <!-- ปุ่มสแกนบัตรพนักงาน -->
                        <div class="mt-8 text-center">
                            <div class="text-sm text-gray-600">หรือ</div>
                            <button class="w-full px-6 py-3 mt-4 text-lg font-semibold text-gray-800 bg-white border-2 border-gray-300 rounded-lg shadow-md hover:bg-gray-100"
                                    onclick="scanEmployeeCard()">
                                สแกนบัตรพนักงาน
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function scanEmployeeCard() {
            alert('ระบบสแกนบัตรพนักงานกำลังพัฒนา...');
        }
    </script>

@endsection
