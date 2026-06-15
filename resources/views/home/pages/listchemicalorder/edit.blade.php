@extends('home.main')
@section('title', 'Edit Chemical Order')
@php
    function formatInputValue($name, $value)
    {
        if (empty($value)) {
            return '';
        }

        if ($name === 'order_date') {
            try {
                return \Carbon\Carbon::parse($value)->format('Y-m-d');
            } catch (\Exception $e) {
                return '';
            }
        }

        if (in_array($name, ['plan_time', 'start_time'])) {
            if (is_numeric($value)) {
                $totalSeconds = round($value * 86400);
                $hours = floor($totalSeconds / 3600);
                $minutes = floor(($totalSeconds % 3600) / 60);
                return sprintf('%02d:%02d', $hours, $minutes);
            }

            try {
                return \Carbon\Carbon::createFromFormat('H:i:s', $value)->format('H:i');
            } catch (\Exception $e) {
                return $value;
            }
        }

        return $value;
    }
@endphp

@section('content')
    <div class="p-6 space-y-6">
        <div class="p-6 bg-white rounded-lg shadow">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-2xl font-bold text-gray-900">แก้ไขรายละเอียดใบสั่งเตรียม</h3>
                <nav class="text-sm text-gray-600">
                    <a href="{{ route('dashboard.index') }}" class="text-blue-500">หน้าแรก</a>
                    <span class="mx-2">/</span>
                    <a href="{{ route('listchemicalorder.index') }}" class="text-blue-500">รายการใบสั่งเตรียมสารเคมี</a>
                    <span class="mx-2">/</span>
                    <span>เลขที่ใบสั่งเตรียมสารเคมี : {{ $chemicalOrder->order_number }}</span>
                </nav>
            </div>
            <hr>
            <form action="{{ route('chemicalorder.update', $chemicalOrder->id) }}" method="POST" class="mt-4 space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                    {{-- เลขที่ใบสั่งเตรียมสารเคมี --}}
                    <div>
                        <label class="block text-lg font-medium text-gray-700">เลขที่ใบสั่งเตรียมสารเคมี</label>
                        <input type="text" name="order_number"
                            class="w-full p-4 mt-2 border rounded-lg shadow-sm focus:ring focus:ring-blue-300"
                            value="{{ old('order_number', $chemicalOrder->order_number ?? '') }}">
                    </div>

                    {{-- ชื่อสารเคมี --}}
                    <div>
                        <label class="block text-lg font-medium text-gray-700">ชื่อสารเคมี</label>
                        <input type="text" name="chemical_name"
                            class="w-full p-4 mt-2 border rounded-lg shadow-sm focus:ring focus:ring-blue-300"
                            value="{{ old('chemical_name', $chemicalOrder->chemical_name ?? '') }}">
                    </div>

                    {{-- วันที่ --}}
                    <div>
                        <label class="block text-lg font-medium text-gray-700">วันที่</label>
                        <input type="date" name="order_date"
                            class="w-full p-4 mt-2 border rounded-lg shadow-sm focus:ring focus:ring-blue-300"
                            value="{{ old('order_date', \Carbon\Carbon::parse($chemicalOrder->order_date)->format('Y-m-d')) }}">
                    </div>

                    {{-- จำนวนสูตรทั้งหมด --}}
                    <div>
                        <label class="block text-lg font-medium text-gray-700">จำนวนสูตรทั้งหมด</label>
                        <input type="number" name="quantity"
                            class="w-full p-4 mt-2 border rounded-lg shadow-sm focus:ring focus:ring-blue-300"
                            value="{{ old('quantity', $chemicalOrder->quantity ?? '') }}">
                    </div>

                    {{-- เวลาตามแผนที่กำหนด --}}
                    <div>
                        <label class="block text-lg font-medium text-gray-700">เวลาตามแผนที่กำหนด</label>
                        <input name="plan_time"
                            class="w-full p-4 mt-2 border rounded-lg shadow-sm focus:ring focus:ring-blue-300"
                            value="{{ gmdate('H:i:s', ($chemicalOrder->plan_time ?? 0) * 24 * 60 * 60) }}">
                    </div>

                    {{-- แผนเวลาที่เริ่มทำ --}}
                    <div>
                        <label class="block text-lg font-medium text-gray-700">แผนเวลาที่เริ่มทำ</label>
                        <input name="start_time"
                            class="w-full p-4 mt-2 border rounded-lg shadow-sm focus:ring focus:ring-blue-300"
                            value="{{ gmdate('H:i:s', ($chemicalOrder->plan_start ?? 0) * 24 * 60 * 60) }}">
                    </div>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-6 py-3 text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                        บันทึกการเปลี่ยนแปลง
                    </button>
                </div>
            </form>
        </div>

        <div class="p-6 bg-white rounded-lg shadow">
            <h3 class="mb-4 text-lg font-semibold text-gray-900">ตารางรายการชั่ง</h3>
            <div class="flex justify-end mb-4">
                <a href="{{ route('chemical.add', ['orderId' => $chemicalOrder->id]) }}"
                    class="px-4 py-2 text-white bg-green-600 rounded-lg hover:bg-green-700">
                    ➕ เพิ่มสูตร
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full border border-collapse border-gray-200 table-auto">
                    <thead class="bg-gray-100">
                        <tr class="text-left text-gray-600">
                            <th class="p-4 border">No.</th>
                            <th class="p-4 border">รหัสสูตร</th>
                            <th class="p-4 border">CLN.</th>
                            <th class="p-4 border">ช่องที่</th>
                            <th class="p-4 border">Batch</th>
                            <th class="p-4 border">Min</th>
                            <th class="p-4 border">Mean</th>
                            <th class="p-4 border">Max</th>
                            <th class="p-4 border">Std.Time</th>
                            <th class="p-4 border">Start</th>
                            <th class="p-4 border">End</th>
                            <th class="p-4 border">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            function convertDecimalToTime($decimal)
                            {
                                //dd($decimal);
                                // if ($decimal === null) {
                                //     return '-';
                                // }
                                //$decimal = (float) $decimal; // บังคับให้เป็น float
                                $totalSeconds = round($decimal * 24 * 60 * 60);
                                $hours = floor($totalSeconds / 3600);
                                $minutes = floor(($totalSeconds % 3600) / 60);
                                $seconds = $totalSeconds % 60;
                                return sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
                            }

                            // use PhpOffice\PhpSpreadsheet\Shared\Date;
                            // function convertDecimalToTime($decimal)
                            // {
                            //     // if ($decimal === null) {
                            //     //     return '-';
                            //     // }
                            //     $dateTime = Date::excelToDateTimeObject($decimal);
                            //     return $dateTime->format('H:i:s');
                            // }
                        @endphp

                        @foreach ($chemicallists as $index => $chemical)
                            <tr class="text-gray-700">
                                <td class="p-4 border">{{ $chemicallists->firstItem() + $index }}</td>
                                <td class="p-4 border">{{ $chemical->code }}</td>
                                <td class="p-4 border">{{ $chemical->cln }}</td>
                                <td class="p-4 border">{{ $chemical->channel }}</td>
                                <td class="p-4 border">{{ $chemical->batch }}</td>
                                <td class="p-4 border">{{ $chemical->min }}</td>
                                <td class="p-4 border">{{ $chemical->mean }}</td>
                                <td class="p-4 border">{{ $chemical->max }}</td>
                                <td class="p-4 border">{{ convertDecimalToTime($chemical->std_time) }}</td>
                                <td class="p-4 border">{{ convertDecimalToTime($chemical->start) }}</td>
                                <td class="p-4 border">{{ convertDecimalToTime($chemical->end) }}</td>

                                <td class="p-4 text-center border">
                                    <form action="{{ route('chemicalorder.delete', $chemical->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="flex items-center justify-between mt-6">
                <p class="text-gray-500">
                    Showing {{ $chemicallists->firstItem() }} to {{ $chemicallists->lastItem() }} of
                    {{ $chemicallists->total() }} entries
                </p>
                <div class="flex space-x-2">
                    @if ($chemicallists->onFirstPage())
                        <button class="px-4 py-2 text-gray-400 border border-gray-300 rounded-lg cursor-not-allowed"
                            disabled>Previous</button>
                    @else
                        <a href="{{ $chemicallists->previousPageUrl() }}"
                            class="px-4 py-2 text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-100">Previous</a>
                    @endif

                    @if ($chemicallists->hasMorePages())
                        <a href="{{ $chemicallists->nextPageUrl() }}"
                            class="px-4 py-2 text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-100">Next</a>
                    @else
                        <button class="px-4 py-2 text-gray-400 border border-gray-300 rounded-lg cursor-not-allowed"
                            disabled>Next</button>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
