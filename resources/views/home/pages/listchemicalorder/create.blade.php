@extends('home.main')
@section('title', 'Add Chemical Order')

@section('content')
<div class="px-4 pt-6">
    <div class="max-w-2xl p-6 mx-auto bg-white rounded-lg shadow-lg">
        <h3 class="mb-4 text-2xl font-bold text-gray-900">➕ เพิ่มใบสั่งเตรียมสารเคมี</h3>
        @if (session('success'))
        <div class="p-4 mb-4 text-green-700 bg-green-100 border border-green-200 rounded">
            {{ session('success') }}
        </div>
    @endif

        <form action="{{ route('chemical-orders.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-gray-700">เลขที่ใบสั่งเตรียมสารเคมี</label>
                    <input type="text" name="order_number" class="w-full p-2 mt-1 border rounded-md" required>
                    @error('order_number')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">ชื่อสารเคมี</label>
                    <input type="text" name="chemical_name" class="w-full p-2 mt-1 border rounded-md" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">จำนวนสูตร</label>
                    <input type="number" name="quantity" class="w-full p-2 mt-1 border rounded-md" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Plan Time</label>
                    <input type="text" name="plan_time" id="plan_time" class="w-full p-2 mt-1 border rounded-md" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Plan Start</label>
                    <input type="text" name="plan_start" id="plan_start" class="w-full p-2 mt-1 border rounded-md" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">วันที่</label>
                    <input type="date" name="order_date" class="w-full p-2 mt-1 border rounded-md" required>
                </div>
                {{-- <div>
                    <label class="block text-sm font-medium text-gray-700">ผู้เตรียมสารเคมี (เว้นว่างได้)</label>
                    <input type="text" name="prepared_by" class="w-full p-2 mt-1 border rounded-md">
                </div> --}}

            </div>
            <input type="hidden" name="status" value="pending">
            <div class="mt-4">
                <button type="submit" class="px-6 py-3 text-white bg-blue-500 rounded-md hover:opacity-75">✅ บันทึก</button>
                <a href="{{ route('chemical-orders.index') }}" class="px-6 py-3 ml-2 text-gray-700 bg-gray-200 rounded-md hover:opacity-75">❌ ยกเลิก</a>
            </div>
        </form>
    </div>
</div>
@endsection
