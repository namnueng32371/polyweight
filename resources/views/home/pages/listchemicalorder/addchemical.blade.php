@extends('home.main')
@section('title', 'Add สูตร')

@section('content')
<div class="p-6 space-y-6">
    <div class="p-6 bg-white rounded-lg shadow">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-900">เพิ่มสูตรใหม่</h2>
            <nav class="mt-2 text-sm text-gray-600">
                <a href="{{ route('dashboard.index') }}" class="text-blue-500">หน้าแรก</a>
                <span class="mx-2">/</span>
                <a href="{{ route('listchemicalorder.index') }}" class="text-blue-500">รายการใบสั่งเตรียมสารเคมี</a>
                <span class="mx-2">/</span>
                <span>เพิ่มสูตรใหม่</span>
            </nav>
        </div>

        <form action="{{ route('chemical.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="" name="chemical_order_id" value="{{ $orderId }}">

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label class="block text-gray-700">รหัสสูตร</label>
                    <input type="text" name="code" class="w-full p-3 mt-1 border rounded-lg shadow-sm" required>
                </div>
                <div>
                    <label class="block text-gray-700">CLN.</label>
                    <input type="text" name="cln" class="w-full p-3 mt-1 border rounded-lg shadow-sm">
                </div>
                <div>
                    <label class="block text-gray-700">ช่องที่</label>
                    <input type="number" name="channel" class="w-full p-3 mt-1 border rounded-lg shadow-sm">
                </div>
                <div>
                    <label class="block text-gray-700">Batch</label>
                    <input type="text" name="batch" class="w-full p-3 mt-1 border rounded-lg shadow-sm">
                </div>
                <div>
                    <label class="block text-gray-700">Min</label>
                    <input type="number" step="0.01" name="min" class="w-full p-3 mt-1 border rounded-lg shadow-sm">
                </div>
                <div>
                    <label class="block text-gray-700">Mean</label>
                    <input type="number" step="0.01" name="mean" class="w-full p-3 mt-1 border rounded-lg shadow-sm">
                </div>
                <div>
                    <label class="block text-gray-700">Max</label>
                    <input type="number" step="0.01" name="max" class="w-full p-3 mt-1 border rounded-lg shadow-sm">
                </div>
                <div>
                    <label class="block text-gray-700">Std.Time (เช่น 0.5 = 12 ชั่วโมง)</label>
                    <input type="number" step="0.01" name="std_time" class="w-full p-3 mt-1 border rounded-lg shadow-sm">
                </div>
                <div>
                    <label class="block text-gray-700">Start Time (เช่น 0.25 = 6 ชั่วโมง)</label>
                    <input type="number" step="0.01" name="start_time" class="w-full p-3 mt-1 border rounded-lg shadow-sm">
                </div>
                <div>
                    <label class="block text-gray-700">End Time (เช่น 0.75 = 18 ชั่วโมง)</label>
                    <input type="number" step="0.01" name="end_time" class="w-full p-3 mt-1 border rounded-lg shadow-sm">
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <a href="{{ url()->previous() }}" class="px-4 py-2 mr-2 text-gray-700 border border-gray-300 rounded hover:bg-gray-100">ย้อนกลับ</a>
                <button type="submit" class="px-6 py-2 text-white bg-green-600 rounded hover:bg-green-700">บันทึก</button>
            </div>
        </form>
    </div>
</div>
@endsection
