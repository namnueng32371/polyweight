@extends('home.main')
@section('title', 'listchemicalorder')

@section('content')
<div class="px-4 pt-6">
    {{-- แจ้งเตือน --}}
    <div x-data="{ show: @json(session('success') || $errors->any()) }">
        @if (session('success'))
            <div x-show="show" x-transition.duration.300ms x-init="setTimeout(() => show = false, 3000)"
                class="fixed z-50 flex items-center p-4 text-green-700 bg-green-100 border border-green-400 rounded-lg shadow-lg top-5 right-5 w-80">
                <i class="mr-2 text-xl bi bi-check-circle"></i>
                <span>{{ session('success') }}</span>
                <button @click="show = false" class="ml-auto text-green-700">
                    <i class="text-lg bi bi-x"></i>
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div x-show="show" x-transition.duration.300ms x-init="setTimeout(() => show = false, 4000)"
                class="fixed z-50 flex items-center p-4 text-red-700 bg-red-100 border border-red-400 rounded-lg shadow-lg top-5 right-5 w-80">
                <i class="mr-2 text-xl bi bi-exclamation-circle"></i>
                <span>{{ $errors->first() }}</span>
                <button @click="show = false" class="ml-auto text-red-700">
                    <i class="text-lg bi bi-x"></i>
                </button>
            </div>
        @endif
    </div>

    <div class="max-w-full p-4 mx-auto bg-white rounded-lg shadow-lg sm:max-w-7xl">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-2xl font-bold text-gray-900 sm:text-3xl">📋 รายการใบสั่งเตรียมสารเคมี</h3>
            <nav class="text-gray-600">
                <a href="{{ route('dashboard.index') }}" class="hover:text-blue-500"><i class="bi bi-house-door-fill"></i></a>
                <span class="mx-2">/</span> รายการใบสั่งเตรียมสารเคมี
            </nav>
        </div>

        {{-- อัพโหลดไฟล์ --}}
        <div class="p-4 mb-6 bg-gray-100 rounded-lg">
            <form action="{{ route('chemical-order.upload') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-2 sm:flex-row">
                @csrf
                <input type="file" name="import_file" class="rounded-md file:px-8 file:py-4 file:bg-gray-300 file:border-none" required>
                <button type="submit" class="px-8 py-4 text-white bg-blue-500 rounded-md hover:opacity-75">📤 อัพโหลด</button>
            </form>
        </div>

        <div class="p-4 mb-2">
            <a href="{{ route('chemicalorder.create') }}"
               class="inline-block px-8 py-4 text-white bg-green-500 rounded-md hover:opacity-75">
                ➕ เพิ่มรายการ
            </a>
        </div>

        {{-- ตาราง --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border border-collapse border-gray-200 rounded-lg shadow-lg sm:text-base">
                <thead>
                    <tr class="text-left bg-gray-200">
                        <th class="p-4">ลำดับ</th>
                        <th class="p-4">🔢 เลขที่ใบสั่งเตรียมสารเคมี</th>
                        <th class="p-4">📅 วันที่</th>
                        <th class="p-4">🧪 ชื่อสารเคมี</th>
                        <!-- <th class="p-4">⏳ Plan Time</th>
                        <th class="p-4">🚀 Plan Start</th> -->
                        <th class="p-4">👤 ผู้เตรียม</th>
                        @if (auth()->user()->role === 'admin')
                            <th class="p-4">⚙️ Action</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($chemicalOrders as $key => $chemicalOrder)
                        <tr class="hover:bg-gray-100">
                            <td class="p-4">{{ $key + $chemicalOrders->firstItem() }}</td>
                            <td class="p-4">{{ $chemicalOrder->order_number }}</td>
                            <td class="p-4">
                                @php
                                    $dateValue = $chemicalOrder->order_date;
                                    if (is_numeric($dateValue)) {
                                        // ถ้าเป็น Excel serial number
                                        $formattedDate = \Carbon\Carbon::parse('1900-01-01')->addDays($dateValue - 2)->format('d/m/Y');
                                    } else {
                                        try {
                                            $formattedDate = \Carbon\Carbon::parse($dateValue)->format('d/m/Y');
                                        } catch (\Exception $e) {
                                            $formattedDate = '-';
                                        }
                                    }
                                @endphp
                                {{ $formattedDate }}
                            </td>
                            <td class="p-4">{{ $chemicalOrder->chemical_name }}</td>
                            <!-- <td class="p-4">
                                {{ is_numeric($chemicalOrder->plan_time) ? gmdate('H:i:s', (float)$chemicalOrder->plan_time * 24 * 60 * 60) : '-' }}
                            </td> -->

                            <!-- <td class="p-4">
                                {{ is_numeric($chemicalOrder->plan_start) ? gmdate('H:i:s', (float)$chemicalOrder->plan_start * 24 * 60 * 60) : '-' }}
                            </td> -->

                            <td class="p-4">{{ $chemicalOrder->prepared_by }}</td>
                            @if (auth()->user()->role === 'admin')
                                <td class="p-4">
                                    <a href="{{ route('chemical-orders.edit', $chemicalOrder->id) }}" class="text-blue-500 hover:underline">✏️ Edit</a>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="flex items-center justify-between mt-6">
            <p class="text-gray-500">
                Showing {{ $chemicalOrders->firstItem() }} to {{ $chemicalOrders->lastItem() }} of {{ $chemicalOrders->total() }} entries
            </p>
            <div class="flex space-x-2">
                @if ($chemicalOrders->onFirstPage())
                    <button class="px-4 py-2 text-gray-400 border border-gray-300 rounded-lg cursor-not-allowed" disabled>Previous</button>
                @else
                    <a href="{{ $chemicalOrders->previousPageUrl() }}" class="px-4 py-2 text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-100">Previous</a>
                @endif

                @if ($chemicalOrders->hasMorePages())
                    <a href="{{ $chemicalOrders->nextPageUrl() }}" class="px-4 py-2 text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-100">Next</a>
                @else
                    <button class="px-4 py-2 text-gray-400 border border-gray-300 rounded-lg cursor-not-allowed" disabled>Next</button>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
