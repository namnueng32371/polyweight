@extends('home.authen')
@section('title', 'login')

@section('content')

    {{-- Popup --}}
    <div x-data="{
        username: '',
        password: '',
        errorMessage: '',
        showPopup: false,

        // ฟังก์ชันตรวจสอบฟอร์ม
        validateForm() {
            if (!this.username || !this.password) {
                this.errorMessage = 'กรุณาใส่ชื่อผู้ใช้หรือรหัสผ่านให้ครบ';
                this.showPopup = true;
                return false;
            }
            return true;
        }
    }" x-init="@if ($errors->has('auth')) errorMessage = 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้องกรุณาลองใหม่อีกครั้ง'; showPopup = true; @endif" class="min-h-full font-sans">

        <!-- Popup -->
        <div x-show="showPopup" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
    x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
            <div class="w-full max-w-sm p-6 mx-4 bg-white rounded-lg shadow-xl">
                <p x-text="errorMessage" class="mb-4 text-gray-700"></p>
                <button @click="showPopup = false"
                    class="w-full px-4 py-2 text-white bg-gray-800 rounded-lg hover:bg-gray-700">
                    ปิด
                </button>
            </div>
        </div>
        {{-- End Popup --}}

        <div class="min-h-full font-sans ">
            <div class="max-w-sm px-6 mx-auto">
                <div class="relative flex flex-wrap">
                    <div class="relative w-full">
                        <div class="mt-6">
                            <div class="">
                                <img src="{{ asset('vendor/images/polymatelogo.webp') }}" alt="Polymate Logo">
                            </div>
                            <div class="mt-8 text-2xl text-center text-black">
                                เข้าสู่ระบบ
                            </div>

                            <form method="POST" action="{{ route('login') }}"
                                @submit.prevent="if(validateForm()) $el.submit()">
                                @csrf
                                <div class="max-w-lg mx-auto">
                                    <div class="py-2">
                                        <input x-model="username" placeholder="ชื่อผู้ใช้" type="text" name="username"
                                            class="block w-full px-3 py-2 placeholder-gray-600 bg-white border-2 border-gray-300 rounded-lg shadow-md text-md focus:placeholder-gray-500 focus:bg-white focus:border-gray-600 focus:outline-none">
                                    </div>

                                    <div class="py-2" x-data="{ showPassword: false }">
                                        <div class="relative">
                                            <input x-model="password" placeholder="รหัสผ่าน"
                                                :type="showPassword ? 'text' : 'password'" name="password"
                                                class="block w-full px-3 py-2 placeholder-gray-600 bg-white border-2 border-gray-300 rounded-lg shadow-md text-md focus:placeholder-gray-500 focus:bg-white focus:border-gray-600 focus:outline-none">
                                            <button type="button" @click="showPassword = !showPassword"
                                                class="absolute text-gray-500 -translate-y-1/2 top-1/2 right-3">

                                            </button>
                                        </div>
                                    </div>

                                    <button type="submit"
                                        class="block w-full px-6 py-3 mt-3 text-lg font-semibold text-white bg-gray-800 rounded-lg shadow-xl hover:bg-black">
                                        Login
                                    </button>
                                </div>
                            </form>

                            <!-- ส่วนเพิ่มเติมสำหรับสแกนบัตรพนักงาน -->
                            <div class="mt-8 text-center">
                                <div class="text-sm text-gray-600">หรือ</div>
                                <button
                                    class="w-full px-6 py-3 mt-4 text-lg font-semibold text-gray-800 bg-white border-2 border-gray-300 rounded-lg shadow-md hover:bg-gray-100 focus:outline-none focus:border-gray-600"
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
                // เพิ่มโค้ดสำหรับการสแกนบัตรพนักงานที่นี่
                // เช่น เรียก API หรือเปิดกล้องสำหรับสแกนบัตร
                alert('ระบบสแกนบัตรพนักงานกำลังพัฒนา...');
            }
        </script>

    @endsection
