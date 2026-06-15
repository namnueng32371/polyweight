@extends('home.main')
@section('title', 'dashboard')

@section('content')
    <div class="p-6 space-y-6">
        <!-- Breadcrumb -->
        <div class="flex items-center justify-between">
            <h3 class="text-2xl font-bold text-gray-900">Dashboard</h3>
            <ol class="flex items-center space-x-2 text-sm font-medium text-gray-500">
                <li class="flex items-center">
                    <i class="bi bi-house-door-fill"></i>
                    <span class="mx-2">/</span>
                </li>
                <li><p class="text-gray-600">Dashboard</p></li>
            </ol>
        </div>
        <hr>

        <!-- Filter & Menu Section -->
<div class="flex flex-col items-start justify-between mb-6 space-y-4 md:flex-row md:space-y-0">
    <!-- Filter Section (Left) -->
    <div class="p-6 bg-white rounded-lg shadow">
        <form action="{{ route('dashboard.index') }}" method="GET" class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <!-- Start Date -->
            <div class="flex flex-col">
                <label for="start_date" class="text-sm font-semibold text-gray-700">📅 จากวันที่:</label>
                <input type="date" name="start_date" id="start_date" value="{{ request('start_date') }}"
                    class="w-full px-6 py-4 mt-1 text-gray-900 bg-gray-100 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:bg-white">
            </div>

            <!-- End Date -->
            <div class="flex flex-col">
                <label for="end_date" class="text-sm font-semibold text-gray-700">📅 ถึงวันที่:</label>
                <input type="date" name="end_date" id="end_date" value="{{ request('end_date') }}"
                    class="w-full px-6 py-4 mt-1 text-gray-900 bg-gray-100 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:bg-white">
            </div>

            <!-- Filter Button -->
            <div class="flex items-end">
                <button type="submit"
                    class="w-full px-6 py-4 text-white transition duration-300 bg-blue-500 rounded-lg hover:bg-blue-600 focus:ring-4 focus:ring-blue-300">
                    🔍 กรอง
                </button>
            </div>
        </form>
    </div>


    <!-- Menu Button (Right) -->
    <div class="relative">
        <button id="menuButton"
            class="px-6 py-4 text-lg font-semibold text-gray-600 bg-gray-200 rounded-lg hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400">
            &#9776; Fillter
        </button>
        <div id="dropdownMenu"
            class="absolute right-0 hidden w-56 p-2 mt-2 bg-white border border-gray-300 rounded-md shadow-md">
            @foreach ([
                'totalOrdersSection' => 'จำนวนใบสั่งเตรียมสารเคมีทั้งหมด',
                'successOrdersSection' => 'จำนวนใบสั่งเตรียมสารเคมีที่สำเร็จทั้งหมด',
                'pendingOrdersSection' => 'จำนวนใบสั่งเตรียมสารเคมีที่กำลังดำเนินการ',
                'preparedBySection' => 'รายชื่อผู้เตรียมสารเคมี',
                'chemicalNamesSection' => 'รายชื่อสารเคมี',
                'chemicalOrdersSection' => 'รายการใบสั่งเตรียมสารเคมี'
            ] as $id => $label)
                <label class="flex items-center px-6 py-4 space-x-2 rounded-md cursor-pointer hover:bg-gray-100">
                    <input type="checkbox" id="toggle{{ $id }}" checked class="text-blue-500 form-checkbox">
                    <span class="text-sm">{{ $label }}</span>
                </label>
            @endforeach
        </div>
    </div>
</div>



        <!-- Sections -->
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            @foreach ([
                'totalOrdersSection' => ['title' => 'จำนวนใบสั่งเตรียมสารเคมีทั้งหมด', 'count' => $totalOrders, 'color' => 'text-blue-500'],
                'successOrdersSection' => ['title' => 'จำนวนใบสั่งเตรียมสารเคมีที่สำเร็จทั้งหมด', 'count' => $successOrders, 'color' => 'text-green-500'],
                'pendingOrdersSection' => ['title' => 'จำนวนใบสั่งเตรียมสารเคมีที่กำลังดำเนินการ', 'count' => $pendingOrders, 'color' => 'text-yellow-500']
            ] as $id => $section)
                <div id="{{ $id }}" class="p-6 bg-white rounded-lg shadow">
                    <h3 class="text-lg font-semibold {{ $section['color'] }}">{{ $section['title'] }}</h3>
                    <span class="text-3xl font-bold text-gray-900">{{ $section['count'] }} ใบ</span>
                </div>
            @endforeach
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            @foreach ([
                'preparedBySection' => ['title' => 'รายชื่อผู้เตรียมสารเคมี', 'items' => $preparedByCounts, 'key' => 'prepared_by', 'count' => 'total'],
                'chemicalNamesSection' => ['title' => 'รายชื่อสารเคมีทั้งหมด', 'items' => $chemicalNames, 'key' => 'chemical_name'],
                'chemicalOrdersSection' => ['title' => 'รายการใบสั่งเตรียมสารเคมี', 'items' => $chemicalOrders, 'key' => 'order_number']
            ] as $id => $section)
                <div id="{{ $id }}" class="p-6 bg-white rounded-lg shadow">
                    <h3 class="mb-4 text-xl font-bold text-gray-900">{{ $section['title'] }}</h3>
                    <ul class="divide-y divide-gray-200">
                        @php $counter = 1; @endphp <!-- เพิ่มตัวแปร counter สำหรับนับเฉพาะรายการที่มีข้อมูล -->
                        @foreach ($section['items'] as $index => $item)
                            @if(!empty($item->{$section['key']})) <!-- เพิ่มเงื่อนไขนี้ -->
                                <li class="flex items-center justify-between py-3">
                                    <span class="text-sm font-medium text-gray-500">{{ $counter }}.</span> <!-- ใช้ counter แทน index -->
                                    <span class="text-sm font-medium text-gray-900">{{ $item->{$section['key']} }}</span>
                                    @if(isset($section['count']))
                                        <span class="text-sm font-semibold text-gray-900">{{ $item->{$section['count']} }} ใบ</span>
                                    @endif
                                </li>
                                @php $counter++; @endphp <!-- เพิ่ม counter ทุกครั้งที่แสดงรายการ -->
                            @endif
                        @endforeach
                    </ul>
                </div>


            @endforeach
        </div>
    </div>

    <script>
        document.getElementById('menuButton').addEventListener('click', function () {
            document.getElementById('dropdownMenu').classList.toggle('hidden');
        });

        document.querySelectorAll('#dropdownMenu input[type=checkbox]').forEach(checkbox => {
            checkbox.addEventListener('change', function () {
                document.getElementById(this.id.replace('toggle', '')).classList.toggle('hidden', !this.checked);
            });
        });
    </script>
@endsection
